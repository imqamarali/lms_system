<?php

namespace app\controllers;

use Yii;
use app\components\MetaLeadsService;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;
use yii\data\Pagination;
use yii\web\BadRequestHttpException;
use yii\web\ForbiddenHttpException;
use yii\web\MethodNotAllowedHttpException;
use yii\helpers\Url;
use yii\db\Expression;

class CrmController extends Controller
{
    public $school_id;
    public $session_id;
    public $user_id;
    public $role_id;

    // ========================================
    // CRM FEATURE ID CONSTANTS (module_id=123)
    // ========================================
    // These constants map to modules_features table
    // Use these instead of hardcoded numbers for better maintainability

    const FEATURE_DASHBOARD = 1173;      // CRM Dashboard
    const FEATURE_LEADS = 1161;          // Leads Management
    const FEATURE_CONTACTS = 1162;       // Contacts Management
    const FEATURE_ACCOUNTS = 1163;       // Accounts Management
    const FEATURE_OPPORTUNITIES = 1164;  // Opportunities/Sales Pipeline
    const FEATURE_EMAILS = 1165;         // Email Campaigns
    const FEATURE_CAMPAIGNS = 1166;      // Marketing Campaigns
    const FEATURE_DOCUMENTS = 1167;      // Document Management
    const FEATURE_ACTIVITIES = 1169;     // Activities (Tasks, Calls, Meetings)
    const FEATURE_CASES = 1170;          // Support Cases
    const FEATURE_REPORTS = 1171;        // CRM Reports
    const FEATURE_FORECAST = 1172;       // Sales Forecast

    // Module ID for CRM
    const MODULE_CRM = 123;

    public function init()
    {
        parent::init();
        $this->school_id = Yii::$app->Component->School_id();
        $this->session_id = Yii::$app->Component->ActiveSession();
        $this->user_id = Yii::$app->session->get('user_array')['id'] ?? null;
        $this->role_id = Yii::$app->session->get('user_array')['role_id'] ?? null;
    }

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout'],
                'rules' => [
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                    'delete-lead' => ['post'],
                    'save-meta-config' => ['post'],
                    'delete-contact' => ['post'],
                    'delete-account' => ['post'],
                    'delete-opportunity' => ['post'],
                    'delete-activity' => ['post'],
                    'delete-case' => ['post'],
                ],
            ],
        ];
    }

    public function beforeAction($action)
    {
        if ($action->id === 'meta-webhook') {
            $this->enableCsrfValidation = false;
            return parent::beforeAction($action);
        }

        $actions = 'crm/' . $action->id;
        if (Yii::$app->session->has('user_array') == NULL) {
            $this->redirect(['site/index']);
            return false;
        }

        $this->enableCsrfValidation = true;
        return parent::beforeAction($action);
    }
  

    public $enableCsrfValidation = false; // Disable CSRF for webhooks

    public function actionMetaWebhook()
    {
        // ---------------- CONFIG ----------------
        $metaConfig = [
            'verify_token' => (require \Yii::getAlias('@app/config/secrets.php'))['metaVerifyToken'],
            'access_token' => (require \Yii::getAlias('@app/config/secrets.php'))['metaAccessToken'],
            'page_id' => '627600665372079',
            'school_id' => 1,
            'assigned_to' => 1,
            'created_by' => 1,
            'default_status' => 'new',
            'default_source' => 'meta_lead_ads',
            'default_lead_score' => 0,
        ];

        $request = Yii::$app->request;

        // ---------------- HANDLE VERIFICATION ----------------
        if ($request->isGet) {
            $mode = $request->get('hub_mode');
            $challenge = $request->get('hub_challenge');
            $token = $request->get('hub_verify_token');

            if ($mode === 'subscribe' && $token === $metaConfig['verify_token']) {
                Yii::$app->response->format = Response::FORMAT_RAW;
                return $challenge; // Meta expects this exact value
            }

            Yii::$app->response->statusCode = 403;
            return ['error' => 'Invalid verification token or mode'];
        }

        // ---------------- HANDLE POST (LEAD DELIVERY) ----------------
        if (!$request->isPost) {
            Yii::$app->response->statusCode = 405;
            return ['error' => 'Method not allowed'];
        }

        Yii::$app->response->format = Response::FORMAT_JSON;
        $rawBody = $request->getRawBody();
        $payload = json_decode($rawBody, true);

        if (!is_array($payload) || empty($payload['entry'])) {
            Yii::$app->response->statusCode = 400;
            return ['error' => 'Invalid webhook payload'];
        }

        $results = ['processed' => 0, 'inserted' => [], 'errors' => []];

        foreach ($payload['entry'] as $entryIndex => $entry) {
            $changes = $entry['changes'] ?? [];
            foreach ($changes as $changeIndex => $change) {
                if (($change['field'] ?? '') !== 'leadgen') continue;

                $value = $change['value'] ?? [];
                $leadgen_id = $value['leadgen_id'] ?? null;

                if (!$leadgen_id) {
                    $results['errors'][] = "Entry $entryIndex change $changeIndex missing leadgen_id";
                    continue;
                }

                // Fetch lead details from Graph API
                $leadData = $this->fetchMetaLead($leadgen_id, $metaConfig['access_token']);
                if (isset($leadData['error'])) {
                    $results['errors'][] = "Lead $leadgen_id API error: " . json_encode($leadData['error']);
                    continue;
                }

                $fields = [];
                foreach ($leadData['field_data'] ?? [] as $f) {
                    $fields[$f['name']] = $f['values'][0] ?? null;
                }

                try {
                    $leadId = $this->insertLeadIntoDb($leadgen_id, $fields, $metaConfig);
                    $results['processed']++;
                    $results['inserted'][] = $leadId;
                } catch (\Throwable $ex) {
                    $results['errors'][] = "Failed to save lead $leadgen_id: " . $ex->getMessage();
                }
            }
        }

        return $results;
    }

    private function fetchMetaLead($leadgen_id, $access_token)
    {
        $url = "https://graph.facebook.com/v24.0/{$leadgen_id}?access_token={$access_token}";
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        if (curl_errno($ch)) {
            curl_close($ch);
            return ['error' => 'cURL error: ' . curl_error($ch)];
        }
        curl_close($ch);
        return json_decode($response, true);
    }

    private function insertLeadIntoDb($leadgen_id, $fields, $config)
    {
        $db = Yii::$app->db;

        // Check if lead already exists
        $exists = (new \yii\db\Query())
            ->from('crm_leads')
            ->where(['external_id' => $leadgen_id])
            ->exists();
        if ($exists) return false;

        // Insert lead
        $db->createCommand()->insert('crm_leads', [
            'lead_code' => $leadgen_id,
            'first_name' => $fields['full_name'] ?? '',
            'last_name' => $fields['last_name'] ?? '',
            'email' => $fields['email'] ?? '',
            'phone' => $fields['phone_number'] ?? '',
            'company_name' => $fields['company'] ?? '',
            'job_title' => $fields['job_title'] ?? '',
            'lead_source' => $config['default_source'],
            'lead_status' => $config['default_status'],
            'lead_score' => $config['default_lead_score'],
            'assigned_to' => $config['assigned_to'],
            'external_source' => 'meta_lead_ads',
            'external_id' => $leadgen_id,
            'school_id' => $config['school_id'],
            'created_by' => $config['created_by'],
            'created_at' => new Expression('NOW()'),
        ])->execute();

        return $leadgen_id;
    }



    private function renderMetaWebhookError(
        int $statusCode,
        string $title,
        string $message,
        ?string $hint = null
    ) {
        $response = Yii::$app->response;
        $response->statusCode = $statusCode;
        $response->format = Response::FORMAT_HTML;

        return $this->renderPartial('meta-webhook-error', [
            'statusCode' => $statusCode,
            'title' => $title,
            'message' => $message,
            'hint' => $hint,
            'requestId' => Yii::$app->request->getCsrfToken(false) ?? uniqid('meta_', true),
        ]);
    }

    private function normalizeMetaLeadChange(array $value): array
    {
        $normalized = [
            'leadgen_id' => $value['leadgen_id'] ?? null,
            'form_id' => $value['form_id'] ?? null,
            'page_id' => $value['page_id'] ?? null,
            'created_time' => $value['created_time'] ?? null,
            'answers' => [],
            'raw' => $value,
        ];

        $fieldData = $value['lead_data']['field_data'] ?? ($value['field_data'] ?? []);
        if (is_array($fieldData)) {
            foreach ($fieldData as $field) {
                $name = strtolower($field['name'] ?? '');
                $values = $field['values'] ?? [];
                $fieldValue = is_array($values) ? ($values[0] ?? null) : $values;

                if ($name === '' || $fieldValue === null) {
                    continue;
                }

                $normalized['answers'][$name] = $fieldValue;

                switch ($name) {
                    case 'full_name':
                        $normalized['full_name'] = $fieldValue;
                        break;
                    case 'first_name':
                        $normalized['first_name'] = $fieldValue;
                        break;
                    case 'last_name':
                        $normalized['last_name'] = $fieldValue;
                        break;
                    case 'email':
                        $normalized['email'] = $fieldValue;
                        break;
                    case 'phone_number':
                    case 'phone':
                        $normalized['phone'] = $fieldValue;
                        break;
                    case 'city':
                        $normalized['city'] = $fieldValue;
                        break;
                    case 'state':
                    case 'state_province':
                        $normalized['state'] = $fieldValue;
                        break;
                    case 'country':
                        $normalized['country'] = $fieldValue;
                        break;
                    case 'zip_code':
                    case 'postal_code':
                        $normalized['zip_code'] = $fieldValue;
                        break;
                    case 'company_name':
                    case 'company':
                        $normalized['company_name'] = $fieldValue;
                        break;
                    case 'job_title':
                        $normalized['job_title'] = $fieldValue;
                        break;
                    case 'lead_source':
                        $normalized['lead_source'] = $fieldValue;
                        break;
                }
            }
        }

        if (empty($normalized['first_name']) && !empty($normalized['full_name'])) {
            $parts = preg_split('/\s+/', $normalized['full_name'], 2);
            $normalized['first_name'] = $parts[0] ?? null;
            $normalized['last_name'] = $parts[1] ?? null;
        }

        return $normalized;
    }

    private function insertMetaLead(array $normalized, array $metaConfig): ?int
    {
        $db = Yii::$app->db;

        $existingId = $db->createCommand(
            "SELECT lead_id FROM crm_leads 
             WHERE school_id = :school_id AND external_source = :source 
             AND external_id = :external_id AND is_deleted = 0"
        )->bindValues([
            ':school_id' => $metaConfig['school_id'],
            ':source' => $metaConfig['default_source'],
            ':external_id' => $normalized['leadgen_id'],
        ])->queryScalar();

        if ($existingId) {
            return null;
        }

        $leadCode = $this->generateCode('crm_leads', 'lead_code', 'LEAD');

        $db->createCommand()->insert('crm_leads', [
            'lead_code' => $leadCode,
            'first_name' => $normalized['first_name'] ?? null,
            'last_name' => $normalized['last_name'] ?? null,
            'email' => $normalized['email'] ?? null,
            'phone' => $normalized['phone'] ?? null,
            'company_name' => $normalized['company_name'] ?? null,
            'job_title' => $normalized['job_title'] ?? null,
            'lead_source' => $normalized['lead_source'] ?? $metaConfig['default_source'],
            'lead_status' => $metaConfig['default_status'],
            'lead_score' => $metaConfig['default_lead_score'],
            'country' => $normalized['country'] ?? null,
            'state' => $normalized['state'] ?? null,
            'city' => $normalized['city'] ?? null,
            'zip_code' => $normalized['zip_code'] ?? null,
            'description' => sprintf(
                'Meta Lead Ads form %s received at %s',
                $normalized['form_id'] ?? 'N/A',
                $normalized['created_time'] ? date('Y-m-d H:i:s', $normalized['created_time']) : date('Y-m-d H:i:s')
            ),
            'notes' => !empty($normalized['answers']) ? json_encode($normalized['answers'], JSON_UNESCAPED_UNICODE) : null,
            'external_source' => $metaConfig['default_source'],
            'external_id' => $normalized['leadgen_id'],
            'external_payload' => json_encode($normalized['raw'], JSON_UNESCAPED_UNICODE),
            'assigned_to' => $metaConfig['assigned_to'],
            'school_id' => $metaConfig['school_id'],
            'created_by' => $metaConfig['created_by'],
        ])->execute();

        $leadId = (int) Yii::$app->db->getLastInsertID();

        $this->logCrmActivity(
            sprintf('Created lead from Meta leadgen %s', $normalized['leadgen_id']),
            'create',
            $leadId,
            'crm_leads',
            ['source' => 'meta_webhook']
        );

        return $leadId;
    }

    // ========================================
    // HELPER METHODS
    // ========================================

    /**
     * Check if user has permission for specific CRM action
     */
    private function checkCrmPermission($feature_id, $action = 'can_view')
    {
        // Check if module exists
        $module = Yii::$app->db->createCommand(
            "SELECT * FROM modules WHERE id = :module_id"
        )->bindValue(':module_id', self::MODULE_CRM)->queryOne();

        if (!$module) {
            Yii::$app->session->setFlash('error', 'CRM Module is not set up. Please run the CRM setup script.');
            Yii::error('CRM Module (ID: ' . self::MODULE_CRM . ') not found in database', __METHOD__);
            return false;
        }

        // Check if feature exists
        if ($feature_id) {
            $feature = Yii::$app->db->createCommand(
                "SELECT * FROM modules_features WHERE id = :feature_id AND module_id = :module_id"
            )->bindValue(':feature_id', $feature_id)
                ->bindValue(':module_id', self::MODULE_CRM)
                ->queryOne();

            if (!$feature) {
                Yii::$app->session->setFlash('error', 'CRM Feature (ID: ' . $feature_id . ') is not set up. Please run the CRM setup script.');
                Yii::error('CRM Feature (ID: ' . $feature_id . ') not found in database', __METHOD__);
                return false;
            }
        }

        // Check permissions
        $permissions = Yii::$app->Component->CheckPermissions(self::MODULE_CRM, $feature_id)[0] ?? null;

        if (!$permissions) {
            Yii::$app->session->setFlash('error', 'Permissions are not set up for CRM. Please configure permissions in System Settings > Modules.');
            Yii::error('CRM Permissions not found for role_id: ' . $this->role_id . ', module_id: ' . self::MODULE_CRM . ', feature_id: ' . $feature_id, __METHOD__);
            return false;
        }

        if ($permissions[$action] == '0' || $permissions[$action] == 0) {
            Yii::$app->session->setFlash('error', 'You do not have permission for this action');
            return false;
        }

        return $permissions;
    }

    /**
     * Generate unique code for CRM entities
     * @param string $table Table name
     * @param string $column Column name
     * @param string $prefix Code prefix (default: 'CRM')
     * @return string Generated unique code
     */
    private function generateCode($table, $column, $prefix = 'CRM')
    {
        $date = date('Ymd');
        $random = str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
        $code = $prefix . '-' . $date . '-' . $random;

        // Check if code exists
        $exists = Yii::$app->db->createCommand(
            "SELECT COUNT(*) FROM {$table} WHERE {$column} = :code"
        )->bindValue(':code', $code)->queryScalar();

        // Regenerate if exists
        if ($exists) {
            return $this->generateCode($table, $column, $prefix);
        }

        return $code;
    }

    /**
     * Log CRM activity
     */
    private function logCrmActivity($activity, $type, $refId, $module = 'crm', $additionalData = [])
    {
        Yii::$app->Component->Activitylog(
            $activity,
            $type,
            $refId,
            $module,
            $additionalData
        );
    }

    // ========================================
    // DASHBOARD
    // ========================================

    public function actionDashboard()
    {
        // Check permission
        if (!$this->checkCrmPermission(self::FEATURE_DASHBOARD, 'can_view')) {
            return $this->redirect(['site/index']);
        }

        // Get dashboard statistics
        $stats = $this->getDashboardStats();

        // Get recent activities
        $recentActivities = $this->getRecentActivities(10);

        // Get leads by status
        $leadsByStatus = $this->getLeadsByStatus();

        // Get opportunities by stage
        $opportunitiesByStage = $this->getOpportunitiesByStage();

        // Get top accounts
        $topAccounts = $this->getTopAccounts(5);

        return $this->render('dashboard', [
            'stats' => $stats,
            'recentActivities' => $recentActivities,
            'leadsByStatus' => $leadsByStatus,
            'opportunitiesByStage' => $opportunitiesByStage,
            'topAccounts' => $topAccounts,
        ]);
    }

    private function getDashboardStats()
    {
        $stats = [];

        // Build base queries with permission filters

        // Total Leads (with permission filter)
        $leadsQuery = "SELECT COUNT(*) FROM crm_leads l WHERE l.school_id = :school_id AND l.is_deleted = 0";
        $leadsQuery = $this->applyRecordPermissionFilter($leadsQuery, 'leads', 'l');
        $stats['total_leads'] = Yii::$app->db->createCommand($leadsQuery)
            ->bindValue(':school_id', $this->school_id)->queryScalar();

        // New Leads (this month) (with permission filter)
        $newLeadsQuery = "SELECT COUNT(*) FROM crm_leads l 
             WHERE l.school_id = :school_id AND l.is_deleted = 0
             AND MONTH(l.created_at) = MONTH(CURRENT_DATE())
             AND YEAR(l.created_at) = YEAR(CURRENT_DATE())";
        $newLeadsQuery = $this->applyRecordPermissionFilter($newLeadsQuery, 'leads', 'l');
        $stats['new_leads'] = Yii::$app->db->createCommand($newLeadsQuery)
            ->bindValue(':school_id', $this->school_id)->queryScalar();

        // Total Contacts (with permission filter)
        $contactsQuery = "SELECT COUNT(*) FROM crm_contacts c WHERE c.school_id = :school_id AND c.is_deleted = 0";
        $contactsQuery = $this->applyRecordPermissionFilter($contactsQuery, 'contacts', 'c');
        $stats['total_contacts'] = Yii::$app->db->createCommand($contactsQuery)
            ->bindValue(':school_id', $this->school_id)->queryScalar();

        // Total Accounts (with permission filter)
        $accountsQuery = "SELECT COUNT(*) FROM crm_accounts a WHERE a.school_id = :school_id AND a.is_deleted = 0";
        $accountsQuery = $this->applyRecordPermissionFilter($accountsQuery, 'accounts', 'a');
        $stats['total_accounts'] = Yii::$app->db->createCommand($accountsQuery)
            ->bindValue(':school_id', $this->school_id)->queryScalar();

        // Total Opportunities (with permission filter)
        $oppQuery = "SELECT COUNT(*) FROM crm_opportunities o WHERE o.school_id = :school_id AND o.is_deleted = 0";
        $oppQuery = $this->applyRecordPermissionFilter($oppQuery, 'opportunities', 'o');
        $stats['total_opportunities'] = Yii::$app->db->createCommand($oppQuery)
            ->bindValue(':school_id', $this->school_id)->queryScalar();

        // Open Opportunities Value (with permission filter)
        $oppValueQuery = "SELECT COALESCE(SUM(o.amount), 0) FROM crm_opportunities o 
             WHERE o.school_id = :school_id AND o.is_deleted = 0
             AND o.stage NOT IN ('closed_won', 'closed_lost')";
        $oppValueQuery = $this->applyRecordPermissionFilter($oppValueQuery, 'opportunities', 'o');
        $stats['opportunities_value'] = Yii::$app->db->createCommand($oppValueQuery)
            ->bindValue(':school_id', $this->school_id)->queryScalar();

        // Won Opportunities (this month) (with permission filter)
        $wonOppQuery = "SELECT COUNT(*) FROM crm_opportunities o 
             WHERE o.school_id = :school_id AND o.is_deleted = 0
             AND o.stage = 'closed_won'
             AND MONTH(o.actual_close_date) = MONTH(CURRENT_DATE())
             AND YEAR(o.actual_close_date) = YEAR(CURRENT_DATE())";
        $wonOppQuery = $this->applyRecordPermissionFilter($wonOppQuery, 'opportunities', 'o');
        $stats['won_opportunities'] = Yii::$app->db->createCommand($wonOppQuery)
            ->bindValue(':school_id', $this->school_id)->queryScalar();

        // Active Cases (with permission filter)
        $casesQuery = "SELECT COUNT(*) FROM crm_cases c 
             WHERE c.school_id = :school_id AND c.is_deleted = 0
             AND c.case_status NOT IN ('resolved', 'closed')";
        $casesQuery = $this->applyRecordPermissionFilter($casesQuery, 'cases', 'c');
        $stats['active_cases'] = Yii::$app->db->createCommand($casesQuery)
            ->bindValue(':school_id', $this->school_id)->queryScalar();

        // Pending Activities (with permission filter)
        $pendingActQuery = "SELECT COUNT(*) FROM crm_activities a 
             WHERE a.school_id = :school_id AND a.is_deleted = 0
             AND a.status NOT IN ('completed', 'deferred')
             AND a.due_date >= CURDATE()";
        $pendingActQuery = $this->applyRecordPermissionFilter($pendingActQuery, 'activities', 'a');
        $stats['pending_activities'] = Yii::$app->db->createCommand($pendingActQuery)
            ->bindValue(':school_id', $this->school_id)->queryScalar();

        // Overdue Activities (with permission filter)
        $overdueActQuery = "SELECT COUNT(*) FROM crm_activities a 
             WHERE a.school_id = :school_id AND a.is_deleted = 0
             AND a.status NOT IN ('completed', 'deferred')
             AND a.due_date < CURDATE()";
        $overdueActQuery = $this->applyRecordPermissionFilter($overdueActQuery, 'activities', 'a');
        $stats['overdue_activities'] = Yii::$app->db->createCommand($overdueActQuery)
            ->bindValue(':school_id', $this->school_id)->queryScalar();

        return $stats;
    }

    private function getRecentActivities($limit = 10)
    {
        $query = "SELECT a.*, 
                    CONCAT(u.first_name, ' ', u.last_name) as assigned_user
             FROM crm_activities a
             LEFT JOIN system_users u ON a.assigned_to = u.id
             WHERE a.school_id = :school_id AND a.is_deleted = 0";

        // Apply permission filter
        $query = $this->applyRecordPermissionFilter($query, 'activities', 'a');
        $query .= " ORDER BY a.created_at DESC LIMIT :limit";

        return Yii::$app->db->createCommand($query)
            ->bindValue(':school_id', $this->school_id)
            ->bindValue(':limit', $limit)
            ->queryAll();
    }

    private function getLeadsByStatus()
    {
        $query = "SELECT l.lead_status, COUNT(*) as count
             FROM crm_leads l
             WHERE l.school_id = :school_id AND l.is_deleted = 0";

        // Apply permission filter
        $query = $this->applyRecordPermissionFilter($query, 'leads', 'l');
        $query .= " GROUP BY l.lead_status";

        return Yii::$app->db->createCommand($query)
            ->bindValue(':school_id', $this->school_id)->queryAll();
    }

    private function getOpportunitiesByStage()
    {
        $query = "SELECT o.stage, COUNT(*) as count, COALESCE(SUM(o.amount), 0) as total_value
             FROM crm_opportunities o
             WHERE o.school_id = :school_id AND o.is_deleted = 0";

        // Apply permission filter
        $query = $this->applyRecordPermissionFilter($query, 'opportunities', 'o');
        $query .= " GROUP BY o.stage
             ORDER BY FIELD(o.stage, 'prospecting', 'qualification', 'proposal', 'negotiation', 'closed_won', 'closed_lost')";

        return Yii::$app->db->createCommand($query)
            ->bindValue(':school_id', $this->school_id)->queryAll();
    }

    private function getTopAccounts($limit = 5)
    {
        $query = "SELECT a.*, 
                    COUNT(o.opportunity_id) as opportunities_count,
                    COALESCE(SUM(o.amount), 0) as total_value
             FROM crm_accounts a
             LEFT JOIN crm_opportunities o ON a.account_id = o.account_id AND o.is_deleted = 0
             WHERE a.school_id = :school_id AND a.is_deleted = 0";

        // Apply permission filter for accounts
        $query = $this->applyRecordPermissionFilter($query, 'accounts', 'a');
        $query .= " GROUP BY a.account_id
             ORDER BY total_value DESC
             LIMIT :limit";

        return Yii::$app->db->createCommand($query)
            ->bindValue(':school_id', $this->school_id)
            ->bindValue(':limit', $limit)
            ->queryAll();
    }

    // ========================================
    // LEADS MANAGEMENT
    // ========================================

    public function actionLeads()
    {
        // Check permission
        if (!$this->checkCrmPermission(self::FEATURE_LEADS, 'can_view')) {
            return $this->redirect(['crm/dashboard']);
        }

        $permissions = $this->checkCrmPermission(self::FEATURE_LEADS, 'can_view');

        // Get filter parameters from GET or POST (for AJAX)
        $request = Yii::$app->request;
        $status = $request->get('status', $request->post('status', ''));
        $search = $request->get('search', $request->post('search', ''));

        // Build query
        $query = "SELECT l.*, 
                         CONCAT(u.first_name, ' ', u.last_name) as assigned_user
                  FROM crm_leads l
                  LEFT JOIN system_users u ON l.assigned_to = u.id
                  WHERE l.school_id = :school_id AND l.is_deleted = 0";

        $params = [':school_id' => $this->school_id];

        // Apply record permission filter
        $query = $this->applyRecordPermissionFilter($query, 'leads', 'l');

        if ($status) {
            $query .= " AND l.lead_status = :status";
            $params[':status'] = $status;
        }

        if ($search) {
            $query .= " AND (l.first_name LIKE :search OR l.last_name LIKE :search 
                        OR l.email LIKE :search OR l.company_name LIKE :search)";
            $params[':search'] = "%{$search}%";
        }

        $query .= " ORDER BY l.created_at DESC";

        // Count total
        $countQuery = str_replace("SELECT l.*, CONCAT(u.first_name, ' ', u.last_name) as assigned_user", "SELECT COUNT(*)", $query);
        $totalCount = Yii::$app->db->createCommand($countQuery, $params)->queryScalar();

        // Pagination
        $pages = new Pagination(['totalCount' => $totalCount, 'pageSize' => 20]);
        $query .= " LIMIT {$pages->limit} OFFSET {$pages->offset}";

        $leads = Yii::$app->db->createCommand($query, $params)->queryAll();

        // Get users for modal dropdowns
        $users = $this->getActiveUsers();

        $metaSettings = MetaLeadsService::getSettingsForSchool($this->school_id);
        $metaIntegrationEnabled = !empty($metaSettings['facebook_leads_enabled']) && $metaSettings['facebook_leads_enabled'] == '1';
        $metaConfigDetails = MetaLeadsService::getConfigurationDetails($this->school_id);
        $metaConfigDetails['enabled'] = $metaIntegrationEnabled;
        $metaConfigDetails['webhook_url'] = Url::to(['crm/meta-webhook'], true);
        $metaConfigDetails['verify_token'] = $metaSettings['facebook_verify_token'] ?? '';

        return $this->render('leads', [
            'leads' => $leads,
            'pages' => $pages,
            'permissions' => $permissions,
            'status' => $status,
            'search' => $search,
            'users' => $users,
            'metaIntegrationEnabled' => $metaIntegrationEnabled,
            'metaConfigDetails' => $metaConfigDetails,
        ]);
    }

    public function actionSaveMetaConfig()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $permissions = $this->checkCrmPermission(self::FEATURE_LEADS, 'can_edit');
        if (!$permissions) {
            return ['success' => false, 'message' => 'You do not have permission to update Meta Lead settings'];
        }

        $request = Yii::$app->request;
        if (!$request->isPost) {
            return ['success' => false, 'message' => 'Invalid request method'];
        }

        $post = $request->post();

        $enabled = !empty($post['facebook_leads_enabled']) && $post['facebook_leads_enabled'] === '1' ? '1' : '0';

        $settings = [
            'facebook_leads_enabled' => $enabled,
            'facebook_verify_token' => trim((string) ($post['facebook_verify_token'] ?? '')),
            'facebook_page_id' => trim((string) ($post['facebook_page_id'] ?? '')),
            'facebook_app_id' => trim((string) ($post['facebook_app_id'] ?? '')),
            'facebook_app_secret' => trim((string) ($post['facebook_app_secret'] ?? '')),
            'facebook_access_token' => trim((string) ($post['facebook_access_token'] ?? '')),
            'facebook_api_version' => trim((string) ($post['facebook_api_version'] ?? 'v19.0')),
            'facebook_default_lead_status' => trim((string) ($post['facebook_default_lead_status'] ?? 'new')),
            'facebook_default_lead_source' => trim((string) ($post['facebook_default_lead_source'] ?? 'social_media')),
            'facebook_default_lead_score' => (string) max(0, min(100, (int) ($post['facebook_default_lead_score'] ?? 0))),
            'facebook_default_assigned_to' => trim((string) ($post['facebook_default_assigned_to'] ?? '')),
        ];

        if ($settings['facebook_verify_token'] === '') {
            return ['success' => false, 'message' => 'Verify token is required.'];
        }

        try {
            MetaLeadsService::saveSettingsForSchool($this->school_id, $settings);
        } catch (\Throwable $exception) {
            Yii::error('Failed to save Meta configuration: ' . $exception->getMessage(), __METHOD__);
            return ['success' => false, 'message' => 'Failed to save Meta configuration.'];
        }

        $details = MetaLeadsService::getConfigurationDetails($this->school_id);
        $details['enabled'] = $enabled === '1';
        $details['webhook_url'] = Url::to(['crm/meta-webhook'], true);
        $details['verify_token'] = $details['raw']['facebook_verify_token'] ?? '';

        return [
            'success' => true,
            'message' => 'Meta Lead settings updated successfully.',
            'data' => [
                'details' => $details,
            ],
        ];
    }

    public function actionAddLead()
    {
        // Check permission
        $permissions = $this->checkCrmPermission(self::FEATURE_LEADS, 'can_add');
        if (!$permissions) {
            return $this->redirect(['crm/leads']);
        }

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();

            try {
                // Generate lead code
                $leadCode = $this->generateCode('crm_leads', 'lead_code', 'LEAD');

                // Insert lead
                Yii::$app->db->createCommand()->insert('crm_leads', [
                    'lead_code' => $leadCode,
                    'first_name' => $post['first_name'],
                    'last_name' => $post['last_name'] ?? null,
                    'email' => $post['email'] ?? null,
                    'phone' => $post['phone'] ?? null,
                    'company_name' => $post['company_name'] ?? null,
                    'job_title' => $post['job_title'] ?? null,
                    'lead_source' => $post['lead_source'] ?? 'website',
                    'lead_status' => $post['lead_status'] ?? 'new',
                    'lead_score' => $post['lead_score'] ?? 0,
                    'industry' => $post['industry'] ?? null,
                    'country' => $post['country'] ?? null,
                    'state' => $post['state'] ?? null,
                    'city' => $post['city'] ?? null,
                    'address' => $post['address'] ?? null,
                    'zip_code' => $post['zip_code'] ?? null,
                    'website' => $post['website'] ?? null,
                    'annual_revenue' => $post['annual_revenue'] ?? null,
                    'employees_count' => $post['employees_count'] ?? null,
                    'description' => $post['description'] ?? null,
                    'notes' => $post['notes'] ?? null,
                    'assigned_to' => $post['assigned_to'] ?? $this->user_id,
                    'school_id' => $this->school_id,
                    'created_by' => $this->user_id,
                ])->execute();

                $leadId = Yii::$app->db->getLastInsertID();

                // Log activity
                $this->logCrmActivity(
                    "Created new lead: {$post['first_name']} " . ($post['last_name'] ?? ''),
                    'create',
                    $leadId,
                    'crm_leads',
                    ['lead_code' => $leadCode]
                );

                Yii::$app->session->setFlash('success', 'Lead created successfully!');
                return $this->redirect(['crm/leads']);
            } catch (\Exception $e) {
                Yii::error("Failed to create lead: " . $e->getMessage());
                Yii::$app->session->setFlash('error', 'Failed to create lead. Please try again.');
            }
        }

        // Get users for assignment
        $users = $this->getActiveUsers();

        return $this->render('add-lead', [
            'users' => $users,
        ]);
    }

    public function actionSyncMetaleads()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $permissions = $this->checkCrmPermission(self::FEATURE_LEADS, 'can_add');
        if (!$permissions) {
            return ['success' => false, 'message' => 'You do not have permission to sync leads'];
        }

        if (!Yii::$app->request->isPost) {
            return ['success' => false, 'message' => 'Invalid request method'];
        }

        $config = MetaLeadsService::getSettingsForSchool($this->school_id);

        if (empty($config) || empty($config['facebook_leads_enabled']) || $config['facebook_leads_enabled'] != '1') {
            return ['success' => false, 'message' => 'Meta Lead Ads integration is not enabled'];
        }

        // if (empty($config['facebook_page_id']) || empty($config['facebook_access_token'])) {
        //     return ['success' => false, 'message' => 'Meta configuration is incomplete. Please verify Page ID and Access Token.'];
        // }

        try {
            $result = MetaLeadsService::syncRecentLeads($config);
        } catch (\Throwable $exception) {
            Yii::error('Meta leads sync failed: ' . $exception->getMessage(), __METHOD__);
            return ['success' => false, 'message' => 'Failed to sync leads: ' . $exception->getMessage()];
        }

        if ($result['success']) {
            Yii::$app->Component->Activitylog(
                'Manually synced Meta leads',
                'create',
                null,
                'crm_leads',
                [
                    'summary' => $result['summary'],
                    'school_id' => $this->school_id,
                ]
            );
        }

        return $result;
    }

    public function actionEditLead($id)
    {
        // Check permission
        $permissions = $this->checkCrmPermission(self::FEATURE_LEADS, 'can_edit');
        if (!$permissions) {
            return $this->redirect(['crm/leads']);
        }

        // Get lead
        $lead = Yii::$app->db->createCommand(
            "SELECT * FROM crm_leads WHERE lead_id = :id AND school_id = :school_id AND is_deleted = 0"
        )->bindValue(':id', $id)
            ->bindValue(':school_id', $this->school_id)
            ->queryOne();

        if (!$lead) {
            throw new NotFoundHttpException('Lead not found');
        }

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();

            try {
                // Update lead
                Yii::$app->db->createCommand()->update('crm_leads', [
                    'first_name' => $post['first_name'],
                    'last_name' => $post['last_name'] ?? null,
                    'email' => $post['email'] ?? null,
                    'phone' => $post['phone'] ?? null,
                    'company_name' => $post['company_name'] ?? null,
                    'job_title' => $post['job_title'] ?? null,
                    'lead_source' => $post['lead_source'] ?? 'website',
                    'lead_status' => $post['lead_status'] ?? 'new',
                    'lead_score' => $post['lead_score'] ?? 0,
                    'industry' => $post['industry'] ?? null,
                    'country' => $post['country'] ?? null,
                    'state' => $post['state'] ?? null,
                    'city' => $post['city'] ?? null,
                    'address' => $post['address'] ?? null,
                    'zip_code' => $post['zip_code'] ?? null,
                    'website' => $post['website'] ?? null,
                    'annual_revenue' => $post['annual_revenue'] ?? null,
                    'employees_count' => $post['employees_count'] ?? null,
                    'description' => $post['description'] ?? null,
                    'notes' => $post['notes'] ?? null,
                    'assigned_to' => $post['assigned_to'] ?? null,
                    'updated_by' => $this->user_id,
                ], 'lead_id = :id', [':id' => $id])->execute();

                // Log activity
                $this->logCrmActivity(
                    "Updated lead: {$lead['lead_code']}",
                    'update',
                    $id,
                    'crm_leads'
                );

                Yii::$app->session->setFlash('success', 'Lead updated successfully!');
                return $this->redirect(['crm/leads']);
            } catch (\Exception $e) {
                Yii::error("Failed to update lead: " . $e->getMessage());
                Yii::$app->session->setFlash('error', 'Failed to update lead. Please try again.');
            }
        }

        // Get users for assignment
        $users = $this->getActiveUsers();

        return $this->render('edit-lead', [
            'lead' => $lead,
            'users' => $users,
        ]);
    }

    public function actionDeleteLead()
    {
        // Check permission
        $permissions = $this->checkCrmPermission(self::FEATURE_LEADS, 'can_delete');
        if (!$permissions) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        if (Yii::$app->request->isPost) {
            $id = Yii::$app->request->post('id');

            try {
                // Get lead info
                $lead = Yii::$app->db->createCommand(
                    "SELECT * FROM crm_leads WHERE lead_id = :id AND school_id = :school_id"
                )->bindValue(':id', $id)
                    ->bindValue(':school_id', $this->school_id)
                    ->queryOne();

                if (!$lead) {
                    throw new \Exception('Lead not found');
                }

                // Soft delete
                Yii::$app->db->createCommand()->update('crm_leads', [
                    'is_deleted' => 1,
                    'updated_by' => $this->user_id,
                ], 'lead_id = :id', [':id' => $id])->execute();

                // Log activity
                $this->logCrmActivity(
                    "Deleted lead: {$lead['lead_code']}",
                    'delete',
                    $id,
                    'crm_leads'
                );

                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => true, 'message' => 'Lead deleted successfully'];
            } catch (\Exception $e) {
                Yii::error("Failed to delete lead: " . $e->getMessage());
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => false, 'message' => 'Failed to delete lead'];
            }
        }
    }

    public function actionSaveLead()
    {
        // Check permission
        $permissions = $this->checkCrmPermission(self::FEATURE_LEADS, 'can_add');
        if (!$permissions) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();

            try {
                // Generate lead code
                $leadCode = $this->generateCode('crm_leads', 'lead_code', 'LEAD');

                // Insert lead
                Yii::$app->db->createCommand()->insert('crm_leads', [
                    'lead_code' => $leadCode,
                    'first_name' => $post['first_name'],
                    'last_name' => $post['last_name'] ?? null,
                    'email' => $post['email'] ?? null,
                    'phone' => $post['phone'] ?? null,
                    'company_name' => $post['company_name'] ?? null,
                    'job_title' => $post['job_title'] ?? null,
                    'lead_source' => $post['lead_source'] ?? 'website',
                    'lead_status' => $post['lead_status'] ?? 'new',
                    'lead_score' => $post['lead_score'] ?? 0,
                    'industry' => $post['industry'] ?? null,
                    'country' => $post['country'] ?? null,
                    'state' => $post['state'] ?? null,
                    'city' => $post['city'] ?? null,
                    'address' => $post['address'] ?? null,
                    'zip_code' => $post['zip_code'] ?? null,
                    'website' => $post['website'] ?? null,
                    'annual_revenue' => $post['annual_revenue'] ?? null,
                    'employees_count' => $post['employees_count'] ?? null,
                    'description' => $post['description'] ?? null,
                    'notes' => $post['notes'] ?? null,
                    'assigned_to' => $post['assigned_to'] ?? $this->user_id,
                    'school_id' => $this->school_id,
                    'created_by' => $this->user_id,
                ])->execute();

                $leadId = Yii::$app->db->getLastInsertID();

                // Log activity
                $this->logCrmActivity(
                    "Created new lead: {$post['first_name']} " . ($post['last_name'] ?? ''),
                    'create',
                    $leadId,
                    'crm_leads',
                    ['lead_code' => $leadCode]
                );

                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => true, 'message' => 'Lead created successfully!'];
            } catch (\Exception $e) {
                Yii::error("Failed to create lead: " . $e->getMessage());
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => false, 'message' => 'Failed to create lead. Please try again.'];
            }
        }
    }

    public function actionUpdateLead()
    {
        // Check permission
        $permissions = $this->checkCrmPermission(self::FEATURE_LEADS, 'can_edit');
        if (!$permissions) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();
            $id = $post['lead_id'];

            try {
                // Get lead for logging
                $lead = Yii::$app->db->createCommand(
                    "SELECT * FROM crm_leads WHERE lead_id = :id AND school_id = :school_id"
                )->bindValue(':id', $id)
                    ->bindValue(':school_id', $this->school_id)
                    ->queryOne();

                if (!$lead) {
                    throw new \Exception('Lead not found');
                }

                // Update lead
                Yii::$app->db->createCommand()->update('crm_leads', [
                    'first_name' => $post['first_name'],
                    'last_name' => $post['last_name'] ?? null,
                    'email' => $post['email'] ?? null,
                    'phone' => $post['phone'] ?? null,
                    'company_name' => $post['company_name'] ?? null,
                    'job_title' => $post['job_title'] ?? null,
                    'lead_source' => $post['lead_source'] ?? 'website',
                    'lead_status' => $post['lead_status'] ?? 'new',
                    'lead_score' => $post['lead_score'] ?? 0,
                    'industry' => $post['industry'] ?? null,
                    'country' => $post['country'] ?? null,
                    'state' => $post['state'] ?? null,
                    'city' => $post['city'] ?? null,
                    'address' => $post['address'] ?? null,
                    'zip_code' => $post['zip_code'] ?? null,
                    'website' => $post['website'] ?? null,
                    'annual_revenue' => $post['annual_revenue'] ?? null,
                    'employees_count' => $post['employees_count'] ?? null,
                    'description' => $post['description'] ?? null,
                    'notes' => $post['notes'] ?? null,
                    'assigned_to' => $post['assigned_to'] ?? null,
                    'updated_by' => $this->user_id,
                ], 'lead_id = :id', [':id' => $id])->execute();

                // Log activity
                $this->logCrmActivity(
                    "Updated lead: {$lead['lead_code']}",
                    'update',
                    $id,
                    'crm_leads'
                );

                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => true, 'message' => 'Lead updated successfully!'];
            } catch (\Exception $e) {
                Yii::error("Failed to update lead: " . $e->getMessage());
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => false, 'message' => 'Failed to update lead. Please try again.'];
            }
        }
    }

    public function actionGetLead()
    {
        // Check permission
        if (!$this->checkCrmPermission(self::FEATURE_LEADS, 'can_view')) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        $id = Yii::$app->request->get('id');

        try {
            $lead = Yii::$app->db->createCommand(
                "SELECT * FROM crm_leads WHERE lead_id = :id AND school_id = :school_id AND is_deleted = 0"
            )->bindValue(':id', $id)
                ->bindValue(':school_id', $this->school_id)
                ->queryOne();

            if (!$lead) {
                throw new \Exception('Lead not found');
            }

            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => true, 'data' => $lead];
        } catch (\Exception $e) {
            Yii::error("Failed to get lead: " . $e->getMessage());
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Failed to load lead'];
        }
    }

    private function getActiveUsers()
    {
        return Yii::$app->db->createCommand(
            "SELECT id, CONCAT(first_name, ' ', last_name) as name 
             FROM system_users 
             WHERE is_active = 1 AND is_deleted = 0
             ORDER BY first_name"
        )->queryAll();
    }

    // ========================================
    // CONTACTS MANAGEMENT
    // ========================================

    public function actionContacts()
    {
        // Check permission
        if (!$this->checkCrmPermission(self::FEATURE_CONTACTS, 'can_view')) {
            return $this->redirect(['crm/dashboard']);
        }

        $permissions = $this->checkCrmPermission(self::FEATURE_CONTACTS, 'can_view');

        // Get filter parameters from GET or POST (for AJAX)
        $request = Yii::$app->request;
        $search = $request->get('search', $request->post('search', ''));
        $type = $request->get('type', $request->post('type', ''));

        // Build query
        $query = "SELECT c.*, 
                         a.account_name,
                         CONCAT(u.first_name, ' ', u.last_name) as assigned_user
                  FROM crm_contacts c
                  LEFT JOIN crm_accounts a ON c.account_id = a.account_id
                  LEFT JOIN system_users u ON c.assigned_to = u.id
                  WHERE c.school_id = :school_id AND c.is_deleted = 0";

        $params = [':school_id' => $this->school_id];

        // Apply record permission filter
        $query = $this->applyRecordPermissionFilter($query, 'contacts', 'c');

        if ($type) {
            $query .= " AND c.contact_type = :type";
            $params[':type'] = $type;
        }

        if ($search) {
            $query .= " AND (c.first_name LIKE :search OR c.last_name LIKE :search 
                        OR c.email LIKE :search OR a.account_name LIKE :search)";
            $params[':search'] = "%{$search}%";
        }

        $query .= " ORDER BY c.created_at DESC";

        // Count total
        $countQuery = str_replace("SELECT c.*, a.account_name, CONCAT(u.first_name, ' ', u.last_name) as assigned_user", "SELECT COUNT(*)", $query);
        $totalCount = Yii::$app->db->createCommand($countQuery, $params)->queryScalar();

        // Pagination
        $pages = new Pagination(['totalCount' => $totalCount, 'pageSize' => 20]);
        $query .= " LIMIT {$pages->limit} OFFSET {$pages->offset}";

        $contacts = Yii::$app->db->createCommand($query, $params)->queryAll();

        // Get users and accounts for modal dropdowns
        $users = $this->getActiveUsers();
        $accounts = $this->getActiveAccounts();

        return $this->render('contacts', [
            'contacts' => $contacts,
            'pages' => $pages,
            'permissions' => $permissions,
            'type' => $type,
            'search' => $search,
            'users' => $users,
            'accounts' => $accounts,
        ]);
    }

    public function actionAddContact()
    {
        // Check permission
        $permissions = $this->checkCrmPermission(self::FEATURE_CONTACTS, 'can_add');
        if (!$permissions) {
            return $this->redirect(['crm/contacts']);
        }

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();

            try {
                // Generate contact code
                $contactCode = $this->generateCode('crm_contacts', 'contact_code', 'CONT');

                // Insert contact
                Yii::$app->db->createCommand()->insert('crm_contacts', [
                    'contact_code' => $contactCode,
                    'first_name' => $post['first_name'],
                    'last_name' => $post['last_name'] ?? null,
                    'email' => $post['email'] ?? null,
                    'phone' => $post['phone'] ?? null,
                    'mobile' => $post['mobile'] ?? null,
                    'job_title' => $post['job_title'] ?? null,
                    'department' => $post['department'] ?? null,
                    'account_id' => $post['account_id'] ?? null,
                    'contact_type' => $post['contact_type'] ?? 'customer',
                    'contact_status' => $post['contact_status'] ?? 'active',
                    'birth_date' => $post['birth_date'] ?? null,
                    'address' => $post['address'] ?? null,
                    'city' => $post['city'] ?? null,
                    'state' => $post['state'] ?? null,
                    'country' => $post['country'] ?? null,
                    'zip_code' => $post['zip_code'] ?? null,
                    'linkedin_url' => $post['linkedin_url'] ?? null,
                    'twitter_handle' => $post['twitter_handle'] ?? null,
                    'facebook_url' => $post['facebook_url'] ?? null,
                    'description' => $post['description'] ?? null,
                    'notes' => $post['notes'] ?? null,
                    'assigned_to' => $post['assigned_to'] ?? $this->user_id,
                    'lead_source' => $post['lead_source'] ?? null,
                    'school_id' => $this->school_id,
                    'created_by' => $this->user_id,
                ])->execute();

                $contactId = Yii::$app->db->getLastInsertID();

                // Log activity
                $this->logCrmActivity(
                    "Created new contact: {$post['first_name']} " . ($post['last_name'] ?? ''),
                    'create',
                    $contactId,
                    'crm_contacts',
                    ['contact_code' => $contactCode]
                );

                Yii::$app->session->setFlash('success', 'Contact created successfully!');
                return $this->redirect(['crm/contacts']);
            } catch (\Exception $e) {
                Yii::error("Failed to create contact: " . $e->getMessage());
                Yii::$app->session->setFlash('error', 'Failed to create contact. Please try again.');
            }
        }

        // Get users and accounts for dropdowns
        $users = $this->getActiveUsers();
        $accounts = $this->getActiveAccounts();

        return $this->render('add-contact', [
            'users' => $users,
            'accounts' => $accounts,
        ]);
    }

    public function actionEditContact($id)
    {
        // Check permission
        $permissions = $this->checkCrmPermission(self::FEATURE_CONTACTS, 'can_edit');
        if (!$permissions) {
            return $this->redirect(['crm/contacts']);
        }

        // Get contact
        $contact = Yii::$app->db->createCommand(
            "SELECT * FROM crm_contacts WHERE contact_id = :id AND school_id = :school_id AND is_deleted = 0"
        )->bindValue(':id', $id)
            ->bindValue(':school_id', $this->school_id)
            ->queryOne();

        if (!$contact) {
            throw new NotFoundHttpException('Contact not found');
        }

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();

            try {
                // Update contact
                Yii::$app->db->createCommand()->update('crm_contacts', [
                    'first_name' => $post['first_name'],
                    'last_name' => $post['last_name'] ?? null,
                    'email' => $post['email'] ?? null,
                    'phone' => $post['phone'] ?? null,
                    'mobile' => $post['mobile'] ?? null,
                    'job_title' => $post['job_title'] ?? null,
                    'department' => $post['department'] ?? null,
                    'account_id' => $post['account_id'] ?? null,
                    'contact_type' => $post['contact_type'] ?? 'customer',
                    'contact_status' => $post['contact_status'] ?? 'active',
                    'birth_date' => $post['birth_date'] ?? null,
                    'address' => $post['address'] ?? null,
                    'city' => $post['city'] ?? null,
                    'state' => $post['state'] ?? null,
                    'country' => $post['country'] ?? null,
                    'zip_code' => $post['zip_code'] ?? null,
                    'linkedin_url' => $post['linkedin_url'] ?? null,
                    'twitter_handle' => $post['twitter_handle'] ?? null,
                    'facebook_url' => $post['facebook_url'] ?? null,
                    'description' => $post['description'] ?? null,
                    'notes' => $post['notes'] ?? null,
                    'assigned_to' => $post['assigned_to'] ?? null,
                    'lead_source' => $post['lead_source'] ?? null,
                    'updated_by' => $this->user_id,
                ], 'contact_id = :id', [':id' => $id])->execute();

                // Log activity
                $this->logCrmActivity(
                    "Updated contact: {$contact['contact_code']}",
                    'update',
                    $id,
                    'crm_contacts'
                );

                Yii::$app->session->setFlash('success', 'Contact updated successfully!');
                return $this->redirect(['crm/contacts']);
            } catch (\Exception $e) {
                Yii::error("Failed to update contact: " . $e->getMessage());
                Yii::$app->session->setFlash('error', 'Failed to update contact. Please try again.');
            }
        }

        // Get users and accounts for dropdowns
        $users = $this->getActiveUsers();
        $accounts = $this->getActiveAccounts();

        return $this->render('edit-contact', [
            'contact' => $contact,
            'users' => $users,
            'accounts' => $accounts,
        ]);
    }

    public function actionDeleteContact()
    {
        // Check permission
        $permissions = $this->checkCrmPermission(self::FEATURE_CONTACTS, 'can_delete');
        if (!$permissions) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        if (Yii::$app->request->isPost) {
            $id = Yii::$app->request->post('id');

            try {
                // Get contact info
                $contact = Yii::$app->db->createCommand(
                    "SELECT * FROM crm_contacts WHERE contact_id = :id AND school_id = :school_id"
                )->bindValue(':id', $id)
                    ->bindValue(':school_id', $this->school_id)
                    ->queryOne();

                if (!$contact) {
                    throw new \Exception('Contact not found');
                }

                // Soft delete
                Yii::$app->db->createCommand()->update('crm_contacts', [
                    'is_deleted' => 1,
                    'updated_by' => $this->user_id,
                ], 'contact_id = :id', [':id' => $id])->execute();

                // Log activity
                $this->logCrmActivity(
                    "Deleted contact: {$contact['contact_code']}",
                    'delete',
                    $id,
                    'crm_contacts'
                );

                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => true, 'message' => 'Contact deleted successfully'];
            } catch (\Exception $e) {
                Yii::error("Failed to delete contact: " . $e->getMessage());
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => false, 'message' => 'Failed to delete contact'];
            }
        }
    }

    private function getActiveAccounts()
    {
        return Yii::$app->db->createCommand(
            "SELECT account_id, account_name 
             FROM crm_accounts 
             WHERE school_id = :school_id AND is_deleted = 0 AND account_status = 'active'
             ORDER BY account_name"
        )->bindValue(':school_id', $this->school_id)->queryAll();
    }

    public function actionSaveContact()
    {
        // Check permission
        $permissions = $this->checkCrmPermission(self::FEATURE_CONTACTS, 'can_add');
        if (!$permissions) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();

            try {
                // Generate contact code
                $contactCode = $this->generateCode('crm_contacts', 'contact_code', 'CONT');

                // Insert contact
                Yii::$app->db->createCommand()->insert('crm_contacts', [
                    'contact_code' => $contactCode,
                    'first_name' => $post['first_name'],
                    'last_name' => $post['last_name'] ?? null,
                    'email' => $post['email'] ?? null,
                    'phone' => $post['phone'] ?? null,
                    'mobile' => $post['mobile'] ?? null,
                    'job_title' => $post['job_title'] ?? null,
                    'department' => $post['department'] ?? null,
                    'account_id' => $post['account_id'] ?? null,
                    'contact_type' => $post['contact_type'] ?? 'customer',
                    'contact_status' => $post['contact_status'] ?? 'active',
                    'birth_date' => $post['birth_date'] ?? null,
                    'address' => $post['address'] ?? null,
                    'city' => $post['city'] ?? null,
                    'state' => $post['state'] ?? null,
                    'country' => $post['country'] ?? null,
                    'zip_code' => $post['zip_code'] ?? null,
                    'linkedin_url' => $post['linkedin_url'] ?? null,
                    'twitter_handle' => $post['twitter_handle'] ?? null,
                    'facebook_url' => $post['facebook_url'] ?? null,
                    'description' => $post['description'] ?? null,
                    'notes' => $post['notes'] ?? null,
                    'assigned_to' => $post['assigned_to'] ?? $this->user_id,
                    'lead_source' => $post['lead_source'] ?? null,
                    'school_id' => $this->school_id,
                    'created_by' => $this->user_id,
                ])->execute();

                $contactId = Yii::$app->db->getLastInsertID();

                // Log activity
                $this->logCrmActivity(
                    "Created new contact: {$post['first_name']} " . ($post['last_name'] ?? ''),
                    'create',
                    $contactId,
                    'crm_contacts',
                    ['contact_code' => $contactCode]
                );

                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => true, 'message' => 'Contact created successfully!'];
            } catch (\Exception $e) {
                Yii::error("Failed to create contact: " . $e->getMessage());
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => false, 'message' => 'Failed to create contact. Please try again.'];
            }
        }
    }

    public function actionUpdateContact()
    {
        // Check permission
        $permissions = $this->checkCrmPermission(self::FEATURE_CONTACTS, 'can_edit');
        if (!$permissions) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();
            $id = $post['contact_id'];

            try {
                // Get contact for logging
                $contact = Yii::$app->db->createCommand(
                    "SELECT * FROM crm_contacts WHERE contact_id = :id AND school_id = :school_id"
                )->bindValue(':id', $id)
                    ->bindValue(':school_id', $this->school_id)
                    ->queryOne();

                if (!$contact) {
                    throw new \Exception('Contact not found');
                }

                // Update contact
                Yii::$app->db->createCommand()->update('crm_contacts', [
                    'first_name' => $post['first_name'],
                    'last_name' => $post['last_name'] ?? null,
                    'email' => $post['email'] ?? null,
                    'phone' => $post['phone'] ?? null,
                    'mobile' => $post['mobile'] ?? null,
                    'job_title' => $post['job_title'] ?? null,
                    'department' => $post['department'] ?? null,
                    'account_id' => $post['account_id'] ?? null,
                    'contact_type' => $post['contact_type'] ?? 'customer',
                    'contact_status' => $post['contact_status'] ?? 'active',
                    'birth_date' => $post['birth_date'] ?? null,
                    'address' => $post['address'] ?? null,
                    'city' => $post['city'] ?? null,
                    'state' => $post['state'] ?? null,
                    'country' => $post['country'] ?? null,
                    'zip_code' => $post['zip_code'] ?? null,
                    'linkedin_url' => $post['linkedin_url'] ?? null,
                    'twitter_handle' => $post['twitter_handle'] ?? null,
                    'facebook_url' => $post['facebook_url'] ?? null,
                    'description' => $post['description'] ?? null,
                    'notes' => $post['notes'] ?? null,
                    'assigned_to' => $post['assigned_to'] ?? null,
                    'lead_source' => $post['lead_source'] ?? null,
                    'updated_by' => $this->user_id,
                ], 'contact_id = :id', [':id' => $id])->execute();

                // Log activity
                $this->logCrmActivity(
                    "Updated contact: {$contact['contact_code']}",
                    'update',
                    $id,
                    'crm_contacts'
                );

                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => true, 'message' => 'Contact updated successfully!'];
            } catch (\Exception $e) {
                Yii::error("Failed to update contact: " . $e->getMessage());
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => false, 'message' => 'Failed to update contact. Please try again.'];
            }
        }
    }

    public function actionGetContact()
    {
        // Check permission
        if (!$this->checkCrmPermission(self::FEATURE_CONTACTS, 'can_view')) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        $id = Yii::$app->request->get('id');

        try {
            $contact = Yii::$app->db->createCommand(
                "SELECT * FROM crm_contacts WHERE contact_id = :id AND school_id = :school_id AND is_deleted = 0"
            )->bindValue(':id', $id)
                ->bindValue(':school_id', $this->school_id)
                ->queryOne();

            if (!$contact) {
                throw new \Exception('Contact not found');
            }

            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => true, 'data' => $contact];
        } catch (\Exception $e) {
            Yii::error("Failed to get contact: " . $e->getMessage());
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Failed to load contact'];
        }
    }

    // ========================================
    // ACCOUNTS MANAGEMENT
    // ========================================

    public function actionAccounts()
    {
        // Check permission
        if (!$this->checkCrmPermission(self::FEATURE_ACCOUNTS, 'can_view')) {
            return $this->redirect(['crm/dashboard']);
        }

        $permissions = $this->checkCrmPermission(self::FEATURE_ACCOUNTS, 'can_view');

        // Get filter parameters from GET or POST (for AJAX)
        $request = Yii::$app->request;
        $search = $request->get('search', $request->post('search', ''));
        $type = $request->get('type', $request->post('type', ''));

        // Build query
        $query = "SELECT a.*, 
                         CONCAT(u.first_name, ' ', u.last_name) as assigned_user,
                         (SELECT COUNT(*) FROM crm_contacts c WHERE c.account_id = a.account_id AND c.is_deleted = 0) as contacts_count,
                         (SELECT COUNT(*) FROM crm_opportunities o WHERE o.account_id = a.account_id AND o.is_deleted = 0) as opportunities_count
                  FROM crm_accounts a
                  LEFT JOIN system_users u ON a.assigned_to = u.id
                  WHERE a.school_id = :school_id AND a.is_deleted = 0";

        $params = [':school_id' => $this->school_id];

        // Apply record permission filter
        $query = $this->applyRecordPermissionFilter($query, 'accounts', 'a');

        if ($type) {
            $query .= " AND a.account_type = :type";
            $params[':type'] = $type;
        }

        if ($search) {
            $query .= " AND (a.account_name LIKE :search OR a.email LIKE :search OR a.industry LIKE :search)";
            $params[':search'] = "%{$search}%";
        }

        $query .= " ORDER BY a.created_at DESC";

        // Count total
        $countQuery = "SELECT COUNT(*) FROM crm_accounts a WHERE a.school_id = :school_id AND a.is_deleted = 0";
        if ($type) {
            $countQuery .= " AND a.account_type = :type";
        }
        if ($search) {
            $countQuery .= " AND (a.account_name LIKE :search OR a.email LIKE :search OR a.industry LIKE :search)";
        }
        $totalCount = Yii::$app->db->createCommand($countQuery, $params)->queryScalar();

        // Pagination
        $pages = new Pagination(['totalCount' => $totalCount, 'pageSize' => 20]);
        $query .= " LIMIT {$pages->limit} OFFSET {$pages->offset}";

        $accounts = Yii::$app->db->createCommand($query, $params)->queryAll();

        // Get users for modal dropdowns
        $users = $this->getActiveUsers();

        return $this->render('accounts', [
            'accounts' => $accounts,
            'pages' => $pages,
            'permissions' => $permissions,
            'type' => $type,
            'search' => $search,
            'users' => $users,
        ]);
    }

    public function actionSaveAccount()
    {
        // Check permission
        $permissions = $this->checkCrmPermission(self::FEATURE_ACCOUNTS, 'can_add');
        if (!$permissions) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();

            try {
                // Generate account code
                $accountCode = $this->generateCode('crm_accounts', 'account_code', 'ACC');

                // Insert account
                Yii::$app->db->createCommand()->insert('crm_accounts', [
                    'account_code' => $accountCode,
                    'account_name' => $post['account_name'],
                    'account_type' => $post['account_type'] ?? 'customer',
                    'account_status' => $post['account_status'] ?? 'active',
                    'industry' => $post['industry'] ?? null,
                    'website' => $post['website'] ?? null,
                    'phone' => $post['phone'] ?? null,
                    'email' => $post['email'] ?? null,
                    'annual_revenue' => $post['annual_revenue'] ?? null,
                    'employees_count' => $post['employees_count'] ?? null,
                    'billing_address' => $post['billing_address'] ?? null,
                    'billing_city' => $post['billing_city'] ?? null,
                    'billing_state' => $post['billing_state'] ?? null,
                    'billing_country' => $post['billing_country'] ?? null,
                    'billing_zip_code' => $post['billing_zip_code'] ?? null,
                    'description' => $post['description'] ?? null,
                    'notes' => $post['notes'] ?? null,
                    'assigned_to' => $post['assigned_to'] ?? $this->user_id,
                    'school_id' => $this->school_id,
                    'created_by' => $this->user_id,
                ])->execute();

                $accountId = Yii::$app->db->getLastInsertID();

                // Log activity
                $this->logCrmActivity(
                    "Created new account: {$post['account_name']}",
                    'create',
                    $accountId,
                    'crm_accounts',
                    ['account_code' => $accountCode]
                );

                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => true, 'message' => 'Account created successfully!'];
            } catch (\Exception $e) {
                Yii::error("Failed to create account: " . $e->getMessage());
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => false, 'message' => 'Failed to create account. Please try again.'];
            }
        }
    }

    public function actionUpdateAccount()
    {
        // Check permission
        $permissions = $this->checkCrmPermission(self::FEATURE_ACCOUNTS, 'can_edit');
        if (!$permissions) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();
            $id = $post['account_id'];

            try {
                // Get account for logging
                $account = Yii::$app->db->createCommand(
                    "SELECT * FROM crm_accounts WHERE account_id = :id AND school_id = :school_id"
                )->bindValue(':id', $id)
                    ->bindValue(':school_id', $this->school_id)
                    ->queryOne();

                if (!$account) {
                    throw new \Exception('Account not found');
                }

                // Update account
                Yii::$app->db->createCommand()->update('crm_accounts', [
                    'account_name' => $post['account_name'],
                    'account_type' => $post['account_type'] ?? 'customer',
                    'account_status' => $post['account_status'] ?? 'active',
                    'industry' => $post['industry'] ?? null,
                    'website' => $post['website'] ?? null,
                    'phone' => $post['phone'] ?? null,
                    'email' => $post['email'] ?? null,
                    'annual_revenue' => $post['annual_revenue'] ?? null,
                    'employees_count' => $post['employees_count'] ?? null,
                    'billing_address' => $post['billing_address'] ?? null,
                    'billing_city' => $post['billing_city'] ?? null,
                    'billing_state' => $post['billing_state'] ?? null,
                    'billing_country' => $post['billing_country'] ?? null,
                    'billing_zip_code' => $post['billing_zip_code'] ?? null,
                    'description' => $post['description'] ?? null,
                    'notes' => $post['notes'] ?? null,
                    'assigned_to' => $post['assigned_to'] ?? null,
                    'updated_by' => $this->user_id,
                ], 'account_id = :id', [':id' => $id])->execute();

                // Log activity
                $this->logCrmActivity(
                    "Updated account: {$account['account_code']}",
                    'update',
                    $id,
                    'crm_accounts'
                );

                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => true, 'message' => 'Account updated successfully!'];
            } catch (\Exception $e) {
                Yii::error("Failed to update account: " . $e->getMessage());
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => false, 'message' => 'Failed to update account. Please try again.'];
            }
        }
    }

    public function actionGetAccount()
    {
        // Check permission
        if (!$this->checkCrmPermission(self::FEATURE_ACCOUNTS, 'can_view')) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        $id = Yii::$app->request->get('id');

        try {
            $account = Yii::$app->db->createCommand(
                "SELECT * FROM crm_accounts WHERE account_id = :id AND school_id = :school_id AND is_deleted = 0"
            )->bindValue(':id', $id)
                ->bindValue(':school_id', $this->school_id)
                ->queryOne();

            if (!$account) {
                throw new \Exception('Account not found');
            }

            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => true, 'data' => $account];
        } catch (\Exception $e) {
            Yii::error("Failed to get account: " . $e->getMessage());
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Failed to load account'];
        }
    }

    public function actionDeleteAccount()
    {
        // Check permission
        $permissions = $this->checkCrmPermission(self::FEATURE_ACCOUNTS, 'can_delete');
        if (!$permissions) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        if (Yii::$app->request->isPost) {
            $id = Yii::$app->request->post('id');

            try {
                // Get account info
                $account = Yii::$app->db->createCommand(
                    "SELECT * FROM crm_accounts WHERE account_id = :id AND school_id = :school_id"
                )->bindValue(':id', $id)
                    ->bindValue(':school_id', $this->school_id)
                    ->queryOne();

                if (!$account) {
                    throw new \Exception('Account not found');
                }

                // Soft delete
                Yii::$app->db->createCommand()->update('crm_accounts', [
                    'is_deleted' => 1,
                    'updated_by' => $this->user_id,
                ], 'account_id = :id', [':id' => $id])->execute();

                // Log activity
                $this->logCrmActivity(
                    "Deleted account: {$account['account_code']}",
                    'delete',
                    $id,
                    'crm_accounts'
                );

                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => true, 'message' => 'Account deleted successfully'];
            } catch (\Exception $e) {
                Yii::error("Failed to delete account: " . $e->getMessage());
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => false, 'message' => 'Failed to delete account'];
            }
        }
    }

    // ========================================
    // OPPORTUNITIES MANAGEMENT
    // ========================================

    public function actionOpportunities()
    {
        // Check permission
        if (!$this->checkCrmPermission(self::FEATURE_OPPORTUNITIES, 'can_view')) {
            return $this->redirect(['crm/dashboard']);
        }

        $permissions = $this->checkCrmPermission(self::FEATURE_OPPORTUNITIES, 'can_view');

        // Get filter parameters from GET or POST (for AJAX)
        $request = Yii::$app->request;
        $search = $request->get('search', $request->post('search', ''));
        $stage = $request->get('stage', $request->post('stage', ''));

        // Build query
        $query = "SELECT o.*, 
                         a.account_name,
                         CONCAT(c.first_name, ' ', COALESCE(c.last_name, '')) as contact_name,
                         CONCAT(u.first_name, ' ', u.last_name) as assigned_user
                  FROM crm_opportunities o
                  LEFT JOIN crm_accounts a ON o.account_id = a.account_id
                  LEFT JOIN crm_contacts c ON o.contact_id = c.contact_id
                  LEFT JOIN system_users u ON o.assigned_to = u.id
                  WHERE o.school_id = :school_id AND o.is_deleted = 0";

        $params = [':school_id' => $this->school_id];

        // Apply record permission filter
        $query = $this->applyRecordPermissionFilter($query, 'opportunities', 'o');

        if ($stage) {
            $query .= " AND o.stage = :stage";
            $params[':stage'] = $stage;
        }

        if ($search) {
            $query .= " AND (o.opportunity_name LIKE :search OR a.account_name LIKE :search)";
            $params[':search'] = "%{$search}%";
        }

        $query .= " ORDER BY o.created_at DESC";

        // Count total
        $countQuery = "SELECT COUNT(*) FROM crm_opportunities o 
                       LEFT JOIN crm_accounts a ON o.account_id = a.account_id
                       WHERE o.school_id = :school_id AND o.is_deleted = 0";
        if ($stage) {
            $countQuery .= " AND o.stage = :stage";
        }
        if ($search) {
            $countQuery .= " AND (o.opportunity_name LIKE :search OR a.account_name LIKE :search)";
        }
        $totalCount = Yii::$app->db->createCommand($countQuery, $params)->queryScalar();

        // Pagination
        $pages = new Pagination(['totalCount' => $totalCount, 'pageSize' => 20]);
        $query .= " LIMIT {$pages->limit} OFFSET {$pages->offset}";

        $opportunities = Yii::$app->db->createCommand($query, $params)->queryAll();

        // Get data for modal dropdowns
        $users = $this->getActiveUsers();
        $accounts = $this->getActiveAccounts();
        $contacts = $this->getActiveContacts();

        return $this->render('opportunities', [
            'opportunities' => $opportunities,
            'pages' => $pages,
            'permissions' => $permissions,
            'stage' => $stage,
            'search' => $search,
            'users' => $users,
            'accounts' => $accounts,
            'contacts' => $contacts,
        ]);
    }

    public function actionSaveOpportunity()
    {
        // Check permission
        $permissions = $this->checkCrmPermission(self::FEATURE_OPPORTUNITIES, 'can_add');
        if (!$permissions) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();

            try {
                // Generate opportunity code
                $oppCode = $this->generateCode('crm_opportunities', 'opportunity_code', 'OPP');

                // Insert opportunity
                Yii::$app->db->createCommand()->insert('crm_opportunities', [
                    'opportunity_code' => $oppCode,
                    'opportunity_name' => $post['opportunity_name'],
                    'account_id' => $post['account_id'] ?? null,
                    'contact_id' => $post['contact_id'] ?? null,
                    'amount' => $post['amount'] ?? null,
                    'expected_revenue' => $post['expected_revenue'] ?? null,
                    'stage' => $post['stage'] ?? 'prospecting',
                    'probability' => $post['probability'] ?? 0,
                    'expected_close_date' => $post['expected_close_date'] ?? null,
                    'lead_source' => $post['lead_source'] ?? null,
                    'next_step' => $post['next_step'] ?? null,
                    'opportunity_type' => $post['opportunity_type'] ?? 'new_business',
                    'description' => $post['description'] ?? null,
                    'notes' => $post['notes'] ?? null,
                    'assigned_to' => $post['assigned_to'] ?? $this->user_id,
                    'school_id' => $this->school_id,
                    'created_by' => $this->user_id,
                ])->execute();

                $oppId = Yii::$app->db->getLastInsertID();

                // Log activity
                $this->logCrmActivity(
                    "Created new opportunity: {$post['opportunity_name']}",
                    'create',
                    $oppId,
                    'crm_opportunities',
                    ['opportunity_code' => $oppCode]
                );

                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => true, 'message' => 'Opportunity created successfully!'];
            } catch (\Exception $e) {
                Yii::error("Failed to create opportunity: " . $e->getMessage());
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => false, 'message' => 'Failed to create opportunity. Please try again.'];
            }
        }
    }

    public function actionUpdateOpportunity()
    {
        // Check permission
        $permissions = $this->checkCrmPermission(self::FEATURE_OPPORTUNITIES, 'can_edit');
        if (!$permissions) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();
            $id = $post['opportunity_id'];

            try {
                // Get opportunity for logging
                $opportunity = Yii::$app->db->createCommand(
                    "SELECT * FROM crm_opportunities WHERE opportunity_id = :id AND school_id = :school_id"
                )->bindValue(':id', $id)
                    ->bindValue(':school_id', $this->school_id)
                    ->queryOne();

                if (!$opportunity) {
                    throw new \Exception('Opportunity not found');
                }

                // Update opportunity
                Yii::$app->db->createCommand()->update('crm_opportunities', [
                    'opportunity_name' => $post['opportunity_name'],
                    'account_id' => $post['account_id'] ?? null,
                    'contact_id' => $post['contact_id'] ?? null,
                    'amount' => $post['amount'] ?? null,
                    'expected_revenue' => $post['expected_revenue'] ?? null,
                    'stage' => $post['stage'] ?? 'prospecting',
                    'probability' => $post['probability'] ?? 0,
                    'expected_close_date' => $post['expected_close_date'] ?? null,
                    'lead_source' => $post['lead_source'] ?? null,
                    'next_step' => $post['next_step'] ?? null,
                    'opportunity_type' => $post['opportunity_type'] ?? 'new_business',
                    'description' => $post['description'] ?? null,
                    'notes' => $post['notes'] ?? null,
                    'assigned_to' => $post['assigned_to'] ?? null,
                    'updated_by' => $this->user_id,
                ], 'opportunity_id = :id', [':id' => $id])->execute();

                // Log activity
                $this->logCrmActivity(
                    "Updated opportunity: {$opportunity['opportunity_code']}",
                    'update',
                    $id,
                    'crm_opportunities'
                );

                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => true, 'message' => 'Opportunity updated successfully!'];
            } catch (\Exception $e) {
                Yii::error("Failed to update opportunity: " . $e->getMessage());
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => false, 'message' => 'Failed to update opportunity. Please try again.'];
            }
        }
    }

    public function actionGetOpportunity()
    {
        // Check permission
        if (!$this->checkCrmPermission(self::FEATURE_OPPORTUNITIES, 'can_view')) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        $id = Yii::$app->request->get('id');

        try {
            $opportunity = Yii::$app->db->createCommand(
                "SELECT * FROM crm_opportunities WHERE opportunity_id = :id AND school_id = :school_id AND is_deleted = 0"
            )->bindValue(':id', $id)
                ->bindValue(':school_id', $this->school_id)
                ->queryOne();

            if (!$opportunity) {
                throw new \Exception('Opportunity not found');
            }

            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => true, 'data' => $opportunity];
        } catch (\Exception $e) {
            Yii::error("Failed to get opportunity: " . $e->getMessage());
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Failed to load opportunity'];
        }
    }

    public function actionDeleteOpportunity()
    {
        // Check permission
        $permissions = $this->checkCrmPermission(self::FEATURE_OPPORTUNITIES, 'can_delete');
        if (!$permissions) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        if (Yii::$app->request->isPost) {
            $id = Yii::$app->request->post('id');

            try {
                // Get opportunity info
                $opportunity = Yii::$app->db->createCommand(
                    "SELECT * FROM crm_opportunities WHERE opportunity_id = :id AND school_id = :school_id"
                )->bindValue(':id', $id)
                    ->bindValue(':school_id', $this->school_id)
                    ->queryOne();

                if (!$opportunity) {
                    throw new \Exception('Opportunity not found');
                }

                // Soft delete
                Yii::$app->db->createCommand()->update('crm_opportunities', [
                    'is_deleted' => 1,
                    'updated_by' => $this->user_id,
                ], 'opportunity_id = :id', [':id' => $id])->execute();

                // Log activity
                $this->logCrmActivity(
                    "Deleted opportunity: {$opportunity['opportunity_code']}",
                    'delete',
                    $id,
                    'crm_opportunities'
                );

                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => true, 'message' => 'Opportunity deleted successfully'];
            } catch (\Exception $e) {
                Yii::error("Failed to delete opportunity: " . $e->getMessage());
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => false, 'message' => 'Failed to delete opportunity'];
            }
        }
    }

    private function getActiveContacts()
    {
        return Yii::$app->db->createCommand(
            "SELECT contact_id, CONCAT(first_name, ' ', COALESCE(last_name, '')) as name 
             FROM crm_contacts 
             WHERE school_id = :school_id AND is_deleted = 0 AND contact_status = 'active'
             ORDER BY first_name"
        )->bindValue(':school_id', $this->school_id)->queryAll();
    }

    // ========================================
    // ACTIVITIES MANAGEMENT
    // ========================================

    public function actionActivities()
    {
        // Check permission
        if (!$this->checkCrmPermission(self::FEATURE_ACTIVITIES, 'can_view')) {
            return $this->redirect(['crm/dashboard']);
        }

        $permissions = $this->checkCrmPermission(self::FEATURE_ACTIVITIES, 'can_view');

        // Get filter parameters from GET or POST (for AJAX)
        $request = Yii::$app->request;
        $search = $request->get('search', $request->post('search', ''));
        $type = $request->get('type', $request->post('type', ''));
        $status = $request->get('status', $request->post('status', ''));

        // Build query
        $query = "SELECT a.*, 
                         CONCAT(u.first_name, ' ', u.last_name) as assigned_user
                  FROM crm_activities a
                  LEFT JOIN system_users u ON a.assigned_to = u.id
                  WHERE a.school_id = :school_id AND a.is_deleted = 0";

        $params = [':school_id' => $this->school_id];

        // Apply record permission filter
        $query = $this->applyRecordPermissionFilter($query, 'activities', 'a');

        if ($type) {
            $query .= " AND a.activity_type = :type";
            $params[':type'] = $type;
        }

        if ($status) {
            $query .= " AND a.status = :status";
            $params[':status'] = $status;
        }

        if ($search) {
            $query .= " AND (a.subject LIKE :search OR a.description LIKE :search)";
            $params[':search'] = "%{$search}%";
        }

        $query .= " ORDER BY a.due_date DESC, a.created_at DESC";

        // Count total
        $countQuery = "SELECT COUNT(*) FROM crm_activities a WHERE a.school_id = :school_id AND a.is_deleted = 0";
        if ($type) {
            $countQuery .= " AND a.activity_type = :type";
        }
        if ($status) {
            $countQuery .= " AND a.status = :status";
        }
        if ($search) {
            $countQuery .= " AND (a.subject LIKE :search OR a.description LIKE :search)";
        }
        $totalCount = Yii::$app->db->createCommand($countQuery, $params)->queryScalar();

        // Pagination
        $pages = new Pagination(['totalCount' => $totalCount, 'pageSize' => 20]);
        $query .= " LIMIT {$pages->limit} OFFSET {$pages->offset}";

        $activities = Yii::$app->db->createCommand($query, $params)->queryAll();

        // Get data for modal dropdowns
        $users = $this->getActiveUsers();

        return $this->render('activities', [
            'activities' => $activities,
            'pages' => $pages,
            'permissions' => $permissions,
            'type' => $type,
            'status' => $status,
            'search' => $search,
            'users' => $users,
        ]);
    }

    public function actionSaveActivity()
    {
        // Check permission
        $permissions = $this->checkCrmPermission(self::FEATURE_ACTIVITIES, 'can_add');
        if (!$permissions) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();

            try {
                // Insert activity
                Yii::$app->db->createCommand()->insert('crm_activities', [
                    'activity_type' => $post['activity_type'] ?? 'task',
                    'subject' => $post['subject'],
                    'description' => $post['description'] ?? null,
                    'status' => $post['status'] ?? 'not_started',
                    'priority' => $post['priority'] ?? 'normal',
                    'due_date' => $post['due_date'] ?? null,
                    'duration' => $post['duration'] ?? null,
                    'location' => $post['location'] ?? null,
                    'related_to_type' => $post['related_to_type'] ?? null,
                    'related_to_id' => $post['related_to_id'] ?? null,
                    'assigned_to' => $post['assigned_to'] ?? $this->user_id,
                    'notes' => $post['notes'] ?? null,
                    'school_id' => $this->school_id,
                    'created_by' => $this->user_id,
                ])->execute();

                $activityId = Yii::$app->db->getLastInsertID();

                // Log activity
                $this->logCrmActivity(
                    "Created new {$post['activity_type']}: {$post['subject']}",
                    'create',
                    $activityId,
                    'crm_activities'
                );

                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => true, 'message' => 'Activity created successfully!'];
            } catch (\Exception $e) {
                Yii::error("Failed to create activity: " . $e->getMessage());
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => false, 'message' => 'Failed to create activity. Please try again.'];
            }
        }
    }

    public function actionUpdateActivity()
    {
        // Check permission
        $permissions = $this->checkCrmPermission(self::FEATURE_ACTIVITIES, 'can_edit');
        if (!$permissions) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();
            $id = $post['activity_id'];

            try {
                // Get activity for logging
                $activity = Yii::$app->db->createCommand(
                    "SELECT * FROM crm_activities WHERE activity_id = :id AND school_id = :school_id"
                )->bindValue(':id', $id)
                    ->bindValue(':school_id', $this->school_id)
                    ->queryOne();

                if (!$activity) {
                    throw new \Exception('Activity not found');
                }

                // Update activity
                Yii::$app->db->createCommand()->update('crm_activities', [
                    'activity_type' => $post['activity_type'] ?? 'task',
                    'subject' => $post['subject'],
                    'description' => $post['description'] ?? null,
                    'status' => $post['status'] ?? 'not_started',
                    'priority' => $post['priority'] ?? 'normal',
                    'due_date' => $post['due_date'] ?? null,
                    'duration' => $post['duration'] ?? null,
                    'location' => $post['location'] ?? null,
                    'related_to_type' => $post['related_to_type'] ?? null,
                    'related_to_id' => $post['related_to_id'] ?? null,
                    'assigned_to' => $post['assigned_to'] ?? null,
                    'notes' => $post['notes'] ?? null,
                    'updated_by' => $this->user_id,
                ], 'activity_id = :id', [':id' => $id])->execute();

                // Log activity
                $this->logCrmActivity(
                    "Updated activity: {$activity['subject']}",
                    'update',
                    $id,
                    'crm_activities'
                );

                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => true, 'message' => 'Activity updated successfully!'];
            } catch (\Exception $e) {
                Yii::error("Failed to update activity: " . $e->getMessage());
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => false, 'message' => 'Failed to update activity. Please try again.'];
            }
        }
    }

    public function actionGetActivity()
    {
        // Check permission
        if (!$this->checkCrmPermission(self::FEATURE_ACTIVITIES, 'can_view')) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        $id = Yii::$app->request->get('id');

        try {
            $activity = Yii::$app->db->createCommand(
                "SELECT * FROM crm_activities WHERE activity_id = :id AND school_id = :school_id AND is_deleted = 0"
            )->bindValue(':id', $id)
                ->bindValue(':school_id', $this->school_id)
                ->queryOne();

            if (!$activity) {
                throw new \Exception('Activity not found');
            }

            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => true, 'data' => $activity];
        } catch (\Exception $e) {
            Yii::error("Failed to get activity: " . $e->getMessage());
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Failed to load activity'];
        }
    }

    public function actionDeleteActivity()
    {
        // Check permission
        $permissions = $this->checkCrmPermission(self::FEATURE_ACTIVITIES, 'can_delete');
        if (!$permissions) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        if (Yii::$app->request->isPost) {
            $id = Yii::$app->request->post('id');

            try {
                // Get activity info
                $activity = Yii::$app->db->createCommand(
                    "SELECT * FROM crm_activities WHERE activity_id = :id AND school_id = :school_id"
                )->bindValue(':id', $id)
                    ->bindValue(':school_id', $this->school_id)
                    ->queryOne();

                if (!$activity) {
                    throw new \Exception('Activity not found');
                }

                // Soft delete
                Yii::$app->db->createCommand()->update('crm_activities', [
                    'is_deleted' => 1,
                    'updated_by' => $this->user_id,
                ], 'activity_id = :id', [':id' => $id])->execute();

                // Log activity
                $this->logCrmActivity(
                    "Deleted activity: {$activity['subject']}",
                    'delete',
                    $id,
                    'crm_activities'
                );

                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => true, 'message' => 'Activity deleted successfully'];
            } catch (\Exception $e) {
                Yii::error("Failed to delete activity: " . $e->getMessage());
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => false, 'message' => 'Failed to delete activity'];
            }
        }
    }

    // ========================================
    // SALES PIPELINE (KANBAN VIEW)
    // ========================================

    public function actionPipeline()
    {
        // Check permission
        if (!$this->checkCrmPermission(self::FEATURE_OPPORTUNITIES, 'can_view')) {
            return $this->redirect(['crm/dashboard']);
        }

        $permissions = $this->checkCrmPermission(self::FEATURE_OPPORTUNITIES, 'can_view');

        // Get dynamic stages from database
        $stages = $this->getPipelineStages();

        // Get all opportunities grouped by stage (with permission filter)
        $oppQuery = "SELECT o.*, 
                    a.account_name,
                    CONCAT(c.first_name, ' ', COALESCE(c.last_name, '')) as contact_name,
                    CONCAT(u.first_name, ' ', u.last_name) as assigned_user
             FROM crm_opportunities o
             LEFT JOIN crm_accounts a ON o.account_id = a.account_id
             LEFT JOIN crm_contacts c ON o.contact_id = c.contact_id
             LEFT JOIN system_users u ON o.assigned_to = u.id
             WHERE o.school_id = :school_id AND o.is_deleted = 0";

        // Apply permission filter
        $oppQuery = $this->applyRecordPermissionFilter($oppQuery, 'opportunities', 'o');
        $oppQuery .= " ORDER BY o.probability DESC, o.amount DESC";

        $opportunities = Yii::$app->db->createCommand($oppQuery)
            ->bindValue(':school_id', $this->school_id)->queryAll();

        // Initialize pipeline and stats arrays dynamically
        $pipeline = [];
        $stageStats = [];

        foreach ($stages as $stage) {
            $code = $stage['stage_code'];
            $pipeline[$code] = [];
            $stageStats[$code] = ['count' => 0, 'value' => 0, 'info' => $stage];
        }

        // Group opportunities by stage
        foreach ($opportunities as $opp) {
            $stage = $opp['stage'];
            if (isset($pipeline[$stage])) {
                $pipeline[$stage][] = $opp;
                $stageStats[$stage]['count']++;
                $stageStats[$stage]['value'] += $opp['amount'] ?? 0;
            }
        }

        return $this->render('pipeline', [
            'pipeline' => $pipeline,
            'stageStats' => $stageStats,
            'stages' => $stages,
            'permissions' => $permissions,
        ]);
    }

    private function getPipelineStages()
    {
        try {
            return Yii::$app->db->createCommand(
                "SELECT * FROM crm_pipeline_stages 
                 WHERE (school_id = :school_id OR school_id IS NULL) 
                 ORDER BY stage_order ASC"
            )->bindValue(':school_id', $this->school_id)->queryAll();
        } catch (\Exception $e) {
            // Fallback to default stages if table doesn't exist
            return [
                ['stage_id' => 1, 'stage_name' => 'Prospecting', 'stage_code' => 'prospecting', 'stage_color' => '#6c757d', 'stage_icon' => 'fa-search', 'stage_order' => 1],
                ['stage_id' => 2, 'stage_name' => 'Qualification', 'stage_code' => 'qualification', 'stage_color' => '#17a2b8', 'stage_icon' => 'fa-filter', 'stage_order' => 2],
                ['stage_id' => 3, 'stage_name' => 'Proposal', 'stage_code' => 'proposal', 'stage_color' => '#ffc107', 'stage_icon' => 'fa-file-text', 'stage_order' => 3],
                ['stage_id' => 4, 'stage_name' => 'Negotiation', 'stage_code' => 'negotiation', 'stage_color' => '#6f42c1', 'stage_icon' => 'fa-handshake-o', 'stage_order' => 4],
                ['stage_id' => 5, 'stage_name' => 'Closed Won', 'stage_code' => 'closed_won', 'stage_color' => '#28a745', 'stage_icon' => 'fa-trophy', 'stage_order' => 5],
                ['stage_id' => 6, 'stage_name' => 'Closed Lost', 'stage_code' => 'closed_lost', 'stage_color' => '#dc3545', 'stage_icon' => 'fa-times-circle', 'stage_order' => 6],
            ];
        }
    }

    public function actionUpdateStage()
    {
        // Check permission
        $permissions = $this->checkCrmPermission(self::FEATURE_OPPORTUNITIES, 'can_edit');
        if (!$permissions) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();
            $id = $post['opportunity_id'];
            $newStage = $post['stage'];

            try {
                // Get opportunity
                $opportunity = Yii::$app->db->createCommand(
                    "SELECT * FROM crm_opportunities WHERE opportunity_id = :id AND school_id = :school_id"
                )->bindValue(':id', $id)
                    ->bindValue(':school_id', $this->school_id)
                    ->queryOne();

                if (!$opportunity) {
                    throw new \Exception('Opportunity not found');
                }

                $oldStage = $opportunity['stage'];

                // Update stage
                Yii::$app->db->createCommand()->update('crm_opportunities', [
                    'stage' => $newStage,
                    'updated_by' => $this->user_id,
                ], 'opportunity_id = :id', [':id' => $id])->execute();

                // Log activity
                $this->logCrmActivity(
                    "Moved opportunity '{$opportunity['opportunity_name']}' from {$oldStage} to {$newStage}",
                    'update',
                    $id,
                    'crm_opportunities',
                    ['old_stage' => $oldStage, 'new_stage' => $newStage]
                );

                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => true, 'message' => 'Stage updated successfully'];
            } catch (\Exception $e) {
                Yii::error("Failed to update stage: " . $e->getMessage());
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => false, 'message' => 'Failed to update stage'];
            }
        }
    }

    // ========================================
    // PIPELINE STAGES MANAGEMENT
    // ========================================

    public function actionGetStages()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        try {
            $stages = $this->getPipelineStages();
            return ['success' => true, 'stages' => $stages];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Failed to load stages'];
        }
    }

    public function actionSaveStage()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isPost) {
            return ['success' => false, 'message' => 'Invalid request'];
        }

        $post = Yii::$app->request->post();

        try {
            // Validate
            if (empty($post['stage_name']) || empty($post['stage_code'])) {
                return ['success' => false, 'message' => 'Stage name and code are required'];
            }

            // Insert new stage
            Yii::$app->db->createCommand()->insert('crm_pipeline_stages', [
                'stage_name' => $post['stage_name'],
                'stage_code' => strtolower(str_replace(' ', '_', $post['stage_code'])),
                'stage_color' => $post['stage_color'] ?? '#6c757d',
                'stage_icon' => $post['stage_icon'] ?? 'fa-circle',
                'stage_order' => $post['stage_order'] ?? 99,
                'description' => $post['description'] ?? null,
                'is_system' => 0,
                'school_id' => $this->school_id,
                'created_by' => $this->user_id,
            ])->execute();

            return ['success' => true, 'message' => 'Stage created successfully'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Failed to create stage: ' . $e->getMessage()];
        }
    }

    public function actionUpdatePipelineStage()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isPost) {
            return ['success' => false, 'message' => 'Invalid request'];
        }

        $post = Yii::$app->request->post();
        $id = $post['stage_id'] ?? null;

        try {
            if (!$id) {
                return ['success' => false, 'message' => 'Stage ID is required'];
            }

            Yii::$app->db->createCommand()->update('crm_pipeline_stages', [
                'stage_name' => $post['stage_name'],
                'color' => $post['stage_color'] ?? '#6c757d',
                'stage_icon' => $post['stage_icon'] ?? 'fa-circle',
                'stage_order' => $post['stage_order'] ?? 0,
                'description' => $post['description'] ?? null,
                'updated_by' => $this->user_id,
            ], 'stage_id = :id', [':id' => $id])->execute();

            return ['success' => true, 'message' => 'Stage updated successfully'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Failed to update stage' . $e->getMessage()];
        }
    }

    public function actionDeletePipelineStage()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isPost) {
            return ['success' => false, 'message' => 'Invalid request'];
        }

        $id = Yii::$app->request->post('stage_id');

        try {
            // Check if it's a system stage
            $stage = Yii::$app->db->createCommand(
                "SELECT * FROM crm_pipeline_stages WHERE stage_id = :id"
            )->bindValue(':id', $id)->queryOne();

            if (!$stage) {
                return ['success' => false, 'message' => 'Stage not found'];
            }

            if ($stage['is_system'] == 1) {
                return ['success' => false, 'message' => 'Cannot delete system stages'];
            }

            // Soft delete
            Yii::$app->db->createCommand()->update('crm_pipeline_stages', [
                'is_active' => 0,
                'updated_by' => $this->user_id,
            ], 'stage_id = :id', [':id' => $id])->execute();

            return ['success' => true, 'message' => 'Stage deleted successfully'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Failed to delete stage'];
        }
    }

    // ========================================
    // CASES MANAGEMENT
    // ========================================

    public function actionCases()
    {
        // Check permission
        if (!$this->checkCrmPermission(self::FEATURE_CASES, 'can_view')) {
            return $this->redirect(['crm/dashboard']);
        }

        $permissions = $this->checkCrmPermission(self::FEATURE_CASES, 'can_view');

        // Get filter parameters from GET or POST (for AJAX)
        $request = Yii::$app->request;
        $search = $request->get('search', $request->post('search', ''));
        $status = $request->get('status', $request->post('status', ''));
        $priority = $request->get('priority', $request->post('priority', ''));

        // Build query
        $query = "SELECT c.*, 
                         a.account_name,
                         CONCAT(ct.first_name, ' ', COALESCE(ct.last_name, '')) as contact_name,
                         CONCAT(u.first_name, ' ', u.last_name) as assigned_user
                  FROM crm_cases c
                  LEFT JOIN crm_accounts a ON c.account_id = a.account_id
                  LEFT JOIN crm_contacts ct ON c.contact_id = ct.contact_id
                  LEFT JOIN system_users u ON c.assigned_to = u.id
                  WHERE c.school_id = :school_id AND c.is_deleted = 0";

        $params = [':school_id' => $this->school_id];

        // Apply record permission filter
        $query = $this->applyRecordPermissionFilter($query, 'cases', 'c');

        if ($status) {
            $query .= " AND c.case_status = :status";
            $params[':status'] = $status;
        }

        if ($priority) {
            $query .= " AND c.priority = :priority";
            $params[':priority'] = $priority;
        }

        if ($search) {
            $query .= " AND (c.case_number LIKE :search OR c.description LIKE :search 
                        OR a.account_name LIKE :search)";
            $params[':search'] = "%{$search}%";
        }

        $query .= " ORDER BY c.priority DESC, c.created_at DESC";

        // Count total
        $countQuery = "SELECT COUNT(*) FROM crm_cases c 
                       LEFT JOIN crm_accounts a ON c.account_id = a.account_id
                       WHERE c.school_id = :school_id AND c.is_deleted = 0";
        if ($status) {
            $countQuery .= " AND c.case_status = :status";
        }
        if ($priority) {
            $countQuery .= " AND c.priority = :priority";
        }
        if ($search) {
            $countQuery .= " AND (c.case_number LIKE :search OR c.description LIKE :search OR a.account_name LIKE :search)";
        }
        $totalCount = Yii::$app->db->createCommand($countQuery, $params)->queryScalar();

        // Pagination
        $pages = new Pagination(['totalCount' => $totalCount, 'pageSize' => 20]);
        $query .= " LIMIT {$pages->limit} OFFSET {$pages->offset}";

        $cases = Yii::$app->db->createCommand($query, $params)->queryAll();

        // Get data for modal dropdowns
        $users = $this->getActiveUsers();
        $accounts = $this->getActiveAccounts();
        $contacts = $this->getActiveContacts();

        return $this->render('cases', [
            'cases' => $cases,
            'pages' => $pages,
            'permissions' => $permissions,
            'status' => $status,
            'priority' => $priority,
            'search' => $search,
            'users' => $users,
            'accounts' => $accounts,
            'contacts' => $contacts,
        ]);
    }

    public function actionSaveCase()
    {
        // Check permission
        $permissions = $this->checkCrmPermission(self::FEATURE_CASES, 'can_add');
        if (!$permissions) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();

            try {
                // Validate required fields
                if (empty($post['case_number'])) {
                    Yii::$app->response->format = Response::FORMAT_JSON;
                    return ['success' => false, 'message' => 'Case title is required'];
                }

                // Insert case
                Yii::$app->db->createCommand()->insert('crm_cases', [
                    'case_number' => $post['case_number'],
                    'case_type' => $post['case_type'] ?? 'support',
                    'case_status' => $post['case_status'] ?? 'open',
                    'priority' => $post['priority'] ?? 'medium',
                    'description' => $post['description'] ?? null,
                    'account_id' => $post['account_id'] ?? null,
                    'contact_id' => $post['contact_id'] ?? null,
                    'assigned_to' => $post['assigned_to'] ?? $this->user_id,
                    'resolution' => $post['resolution'] ?? null,
                    'notes' => $post['notes'] ?? null,
                    'school_id' => $this->school_id,
                    'created_by' => $this->user_id,
                ])->execute();

                $caseId = Yii::$app->db->getLastInsertID();

                // Log activity
                $this->logCrmActivity(
                    "Created new case: {$post['case_number']}",
                    'create',
                    $caseId,
                    'crm_cases'
                );

                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => true, 'message' => 'Case created successfully!'];
            } catch (\Exception $e) {
                Yii::error("Failed to create case: " . $e->getMessage());
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => false, 'message' => 'Failed to create case. Please try again.'];
            }
        }

        Yii::$app->response->format = Response::FORMAT_JSON;
        return ['success' => false, 'message' => 'Invalid request method'];
    }

    public function actionUpdateCase()
    {
        // Check permission
        $permissions = $this->checkCrmPermission(self::FEATURE_CASES, 'can_edit');
        if (!$permissions) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();

            try {
                // Validate required fields
                if (empty($post['case_id'])) {
                    Yii::$app->response->format = Response::FORMAT_JSON;
                    return ['success' => false, 'message' => 'Case ID is required'];
                }

                if (empty($post['case_number'])) {
                    Yii::$app->response->format = Response::FORMAT_JSON;
                    return ['success' => false, 'message' => 'Case title is required'];
                }

                $id = $post['case_id'];

                // Get case for logging
                $case = Yii::$app->db->createCommand(
                    "SELECT * FROM crm_cases WHERE case_id = :id AND school_id = :school_id"
                )->bindValue(':id', $id)
                    ->bindValue(':school_id', $this->school_id)
                    ->queryOne();

                if (!$case) {
                    throw new \Exception('Case not found');
                }

                // Update case
                Yii::$app->db->createCommand()->update('crm_cases', [
                    'case_number' => $post['case_number'],
                    'case_type' => $post['case_type'] ?? 'support',
                    'case_status' => $post['case_status'] ?? 'open',
                    'priority' => $post['priority'] ?? 'medium',
                    'description' => $post['description'] ?? null,
                    'account_id' => $post['account_id'] ?? null,
                    'contact_id' => $post['contact_id'] ?? null,
                    'assigned_to' => $post['assigned_to'] ?? null,
                    'resolution' => $post['resolution'] ?? null,
                    'notes' => $post['notes'] ?? null,
                    'updated_by' => $this->user_id,
                ], 'case_id = :id', [':id' => $id])->execute();

                // Log activity
                $this->logCrmActivity(
                    "Updated case: {$case['case_number']}",
                    'update',
                    $id,
                    'crm_cases'
                );

                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => true, 'message' => 'Case updated successfully!'];
            } catch (\Exception $e) {
                Yii::error("Failed to update case: " . $e->getMessage());
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => false, 'message' => 'Failed to update case. Please try again.' . $e->getMessage()];
            }
        }

        Yii::$app->response->format = Response::FORMAT_JSON;
        return ['success' => false, 'message' => 'Invalid request method'];
    }

    public function actionGetCase()
    {
        // Check permission
        if (!$this->checkCrmPermission(self::FEATURE_CASES, 'can_view')) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        $id = Yii::$app->request->get('id');

        try {
            $case = Yii::$app->db->createCommand(
                "SELECT * FROM crm_cases WHERE case_id = :id AND school_id = :school_id AND is_deleted = 0"
            )->bindValue(':id', $id)
                ->bindValue(':school_id', $this->school_id)
                ->queryOne();

            if (!$case) {
                throw new \Exception('Case not found');
            }

            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => true, 'data' => $case];
        } catch (\Exception $e) {
            Yii::error("Failed to get case: " . $e->getMessage());
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Failed to load case'];
        }
    }

    public function actionDeleteCase()
    {
        // Check permission
        $permissions = $this->checkCrmPermission(self::FEATURE_CASES, 'can_delete');
        if (!$permissions) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        if (Yii::$app->request->isPost) {
            $id = Yii::$app->request->post('id');

            try {
                // Get case info
                $case = Yii::$app->db->createCommand(
                    "SELECT * FROM crm_cases WHERE case_id = :id AND school_id = :school_id"
                )->bindValue(':id', $id)
                    ->bindValue(':school_id', $this->school_id)
                    ->queryOne();

                if (!$case) {
                    throw new \Exception('Case not found');
                }

                // Soft delete
                Yii::$app->db->createCommand()->update('crm_cases', [
                    'is_deleted' => 1,
                    'updated_by' => $this->user_id,
                ], 'case_id = :id', [':id' => $id])->execute();

                // Log activity
                $this->logCrmActivity(
                    "Deleted case: {$case['case_number']}",
                    'delete',
                    $id,
                    'crm_cases'
                );

                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => true, 'message' => 'Case deleted successfully'];
            } catch (\Exception $e) {
                Yii::error("Failed to delete case: " . $e->getMessage());
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => false, 'message' => 'Failed to delete case'];
            }
        }
    }

    public function actionResolveCase()
    {
        // Check permission
        $permissions = $this->checkCrmPermission(self::FEATURE_CASES, 'can_edit');
        if (!$permissions) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();

            try {
                // Validate required fields
                if (empty($post['case_id'])) {
                    Yii::$app->response->format = Response::FORMAT_JSON;
                    return ['success' => false, 'message' => 'Case ID is required'];
                }

                if (empty($post['resolution'])) {
                    Yii::$app->response->format = Response::FORMAT_JSON;
                    return ['success' => false, 'message' => 'Resolution is required'];
                }

                $id = $post['case_id'];
                $resolution = $post['resolution'];

                // Get case for logging
                $case = Yii::$app->db->createCommand(
                    "SELECT * FROM crm_cases WHERE case_id = :id AND school_id = :school_id"
                )->bindValue(':id', $id)
                    ->bindValue(':school_id', $this->school_id)
                    ->queryOne();

                if (!$case) {
                    throw new \Exception('Case not found');
                }

                // Update case status to resolved
                Yii::$app->db->createCommand()->update('crm_cases', [
                    'case_status' => 'resolved',
                    'resolution' => $resolution,
                    'resolved_at' => date('Y-m-d H:i:s'),
                    'updated_by' => $this->user_id,
                ], 'case_id = :id', [':id' => $id])->execute();

                // Log activity
                $this->logCrmActivity(
                    "Resolved case: {$case['case_number']}",
                    'update',
                    $id,
                    'crm_cases',
                    ['resolution' => $resolution]
                );

                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => true, 'message' => 'Case resolved successfully!'];
            } catch (\Exception $e) {
                Yii::error("Failed to resolve case: " . $e->getMessage());
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => false, 'message' => 'Failed to resolve case'];
            }
        }

        Yii::$app->response->format = Response::FORMAT_JSON;
        return ['success' => false, 'message' => 'Invalid request method'];
    }

    // ========================================
    // CRM REPORTS
    // ========================================

    public function actionReports()
    {
        // Check permission for reports feature
        if (!$this->checkCrmPermission(self::FEATURE_REPORTS, 'can_view')) {
            return $this->redirect(['crm/dashboard']);
        }

        $module_id = self::MODULE_CRM;
        $feature_id = null;

        $current_url = "http://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
        $parsed_url = parse_url($current_url);
        $query_string = isset($parsed_url['query']) ? $parsed_url['query'] : '';
        $query_parts = explode('&', $query_string);
        $last_part = end($query_parts);
        if (is_numeric($last_part) && (int)$last_part == $last_part) {
            $feature_id = $last_part;
        }

        // Get available CRM report features
        $query = "SELECT permissions.*, modules_features.name, modules_features.id as feature_id
                FROM `permissions` 
                LEFT JOIN modules_features on permissions.feature_id=modules_features.id
                WHERE permissions.module_id=$module_id 
                AND permissions.role_id=" . $this->role_id . " 
                AND permissions.can_view = 1 
                AND modules_features.name LIKE '%Report%'
                ORDER BY modules_features.order_by ASC";
        $features = Yii::$app->db->createCommand($query)->queryAll();

        if (count($features) == 0) {
            Yii::$app->session->setFlash('error', 'No reports available');
            return $this->redirect(['crm/dashboard']);
        }

        return $this->render('reports', [
            'feature_id' => $feature_id,
            'features' => $features
        ]);
    }

    public function actionGetcrmreports()
    {
        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();
            $type = $data['report_type'];

            // CRM Reports List
            $reports = [
                'leads' => [
                    ['name' => 'Leads Summary Report', 'link' => 'crm/leads-summary-report'],
                    ['name' => 'Leads by Status', 'link' => 'crm/leads-by-status-report'],
                    ['name' => 'Leads by Source', 'link' => 'crm/leads-by-source-report'],
                    ['name' => 'Lead Conversion Report', 'link' => 'crm/lead-conversion-report'],
                ],
                'contacts' => [
                    ['name' => 'Contacts Summary Report', 'link' => 'crm/contacts-summary-report'],
                    ['name' => 'Contacts by Type', 'link' => 'crm/contacts-by-type-report'],
                    ['name' => 'Contacts by Account', 'link' => 'crm/contacts-by-account-report'],
                ],
                'accounts' => [
                    ['name' => 'Accounts Summary Report', 'link' => 'crm/accounts-summary-report'],
                    ['name' => 'Accounts by Type', 'link' => 'crm/accounts-by-type-report'],
                    ['name' => 'Accounts by Revenue', 'link' => 'crm/accounts-by-revenue-report'],
                ],
                'opportunities' => [
                    ['name' => 'Opportunities Summary Report', 'link' => 'crm/opportunities-summary-report'],
                    ['name' => 'Opportunities by Stage', 'link' => 'crm/opportunities-by-stage-report'],
                    ['name' => 'Sales Forecast Report', 'link' => 'crm/sales-forecast-report'],
                    ['name' => 'Won vs Lost Report', 'link' => 'crm/won-lost-report'],
                ],
                'activities' => [
                    ['name' => 'Activities Summary Report', 'link' => 'crm/activities-summary-report'],
                    ['name' => 'Activities by Type', 'link' => 'crm/activities-by-type-report'],
                    ['name' => 'Activities by Status', 'link' => 'crm/activities-by-status-report'],
                    ['name' => 'Overdue Activities Report', 'link' => 'crm/overdue-activities-report'],
                ],
                'cases' => [
                    ['name' => 'Cases Summary Report', 'link' => 'crm/cases-summary-report'],
                    ['name' => 'Cases by Status', 'link' => 'crm/cases-by-status-report'],
                    ['name' => 'Cases by Priority', 'link' => 'crm/cases-by-priority-report'],
                    ['name' => 'Resolved Cases Report', 'link' => 'crm/resolved-cases-report'],
                ],
                'campaigns' => [
                    ['name' => 'Campaigns Summary Report', 'link' => 'crm/campaigns-summary-report'],
                    ['name' => 'Campaign ROI Report', 'link' => 'crm/campaign-roi-report'],
                    ['name' => 'Campaign Performance Report', 'link' => 'crm/campaign-performance-report'],
                ],
            ];

            $reportType = $type;
            $availableReports = $reports[$reportType] ?? [];

            if (count($availableReports) > 0) {
                $html = '<ul class="reportlists">';
                foreach ($availableReports as $report) {
                    $html .= '<li class="col-lg-3 report-item">';
                    $html .= '<a href="javascript:void(0);" onclick="loadPartialView(\'index.php?r=' . $report['link'] . '\'); highlightItem(this);">';
                    $html .= '<i class="fa fa-file-text-o"></i> ' . $report['name'];
                    $html .= '</a>';
                    $html .= '</li>';
                }
                $html .= '</ul>';
                return $html;
            } else {
                return '<div style="text-align:center;">No Report found</div>';
            }
        }

        return json_encode([]);
    }

    // ========================================
    // LEADS REPORTS
    // ========================================

    public function actionLeadsSummaryReport()
    {
        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            $where = '';
            $params = [':school_id' => $this->school_id];
            $limit = 20;

            if (!empty($postData['display_pages'])) {
                $limit = (int)$postData['display_pages'];
            }
            $page = isset($postData['page']) ? (int)$postData['page'] : 1;
            $offset = ($page - 1) * $limit;

            if (!empty($postData['status'])) {
                $where .= " AND l.lead_status = :status";
                $params[':status'] = $postData['status'];
            }
            if (!empty($postData['source'])) {
                $where .= " AND l.lead_source = :source";
                $params[':source'] = $postData['source'];
            }
            if (!empty($postData['date_from'])) {
                $where .= " AND DATE(l.created_at) >= :date_from";
                $params[':date_from'] = $postData['date_from'];
            }
            if (!empty($postData['date_to'])) {
                $where .= " AND DATE(l.created_at) <= :date_to";
                $params[':date_to'] = $postData['date_to'];
            }

            $leads = Yii::$app->db->createCommand(
                "SELECT l.lead_id, l.lead_code, CONCAT(l.first_name, ' ', l.last_name) as name,
                        l.email, l.phone, l.company_name, l.lead_status, l.lead_source,
                        l.lead_score, l.created_at, 
                        CONCAT(u.first_name, ' ', u.last_name) as assigned_user
                FROM crm_leads l
                LEFT JOIN system_users u ON l.assigned_to = u.id
                WHERE l.school_id = :school_id AND l.is_deleted = 0 $where
                ORDER BY l.created_at DESC
                LIMIT $limit OFFSET $offset"
            )->bindValues($params)->queryAll();

            $totalLeads = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM crm_leads l
                WHERE l.school_id = :school_id AND l.is_deleted = 0 $where"
            )->bindValues($params)->queryScalar();

            $totalPages = ceil($totalLeads / $limit);

            // Log activity
            $this->logCrmActivity(
                'Viewed leads summary report',
                'view',
                null,
                'crm_reports',
                ['page' => $page, 'total_leads' => $totalLeads]
            );

            return $this->renderPartial('reports/partial_views/_leads_summary_data', [
                'leads' => $leads,
                'totalPages' => $totalPages,
                'currentPage' => $page
            ]);
        }

        return $this->renderPartial('reports/leads_summary');
    }

    public function actionLeadsByStatusReport()
    {
        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            $where = '';
            $params = [':school_id' => $this->school_id];
            $limit = 20;

            if (!empty($postData['display_pages'])) {
                $limit = (int)$postData['display_pages'];
            }
            $page = isset($postData['page']) ? (int)$postData['page'] : 1;
            $offset = ($page - 1) * $limit;

            if (!empty($postData['date_from'])) {
                $where .= " AND DATE(l.created_at) >= :date_from";
                $params[':date_from'] = $postData['date_from'];
            }
            if (!empty($postData['date_to'])) {
                $where .= " AND DATE(l.created_at) <= :date_to";
                $params[':date_to'] = $postData['date_to'];
            }

            $leadsData = Yii::$app->db->createCommand(
                "SELECT l.lead_status, COUNT(*) as count,
                        GROUP_CONCAT(CONCAT(l.first_name, ' ', l.last_name) SEPARATOR ', ') as lead_names
                FROM crm_leads l
                WHERE l.school_id = :school_id AND l.is_deleted = 0 $where
                GROUP BY l.lead_status
                ORDER BY count DESC"
            )->bindValues($params)->queryAll();

            $totalLeads = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM crm_leads l
                WHERE l.school_id = :school_id AND l.is_deleted = 0 $where"
            )->bindValues($params)->queryScalar();

            return $this->renderPartial('reports/partial_views/_leads_by_status_data', [
                'leadsData' => $leadsData,
                'totalLeads' => $totalLeads
            ]);
        }

        return $this->renderPartial('reports/leads_by_status');
    }

    public function actionLeadsBySourceReport()
    {
        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            $where = '';
            $params = [':school_id' => $this->school_id];

            if (!empty($postData['date_from'])) {
                $where .= " AND DATE(l.created_at) >= :date_from";
                $params[':date_from'] = $postData['date_from'];
            }
            if (!empty($postData['date_to'])) {
                $where .= " AND DATE(l.created_at) <= :date_to";
                $params[':date_to'] = $postData['date_to'];
            }

            $leadsData = Yii::$app->db->createCommand(
                "SELECT l.lead_source, COUNT(*) as count,
                        ROUND(AVG(l.lead_score), 2) as avg_score
                FROM crm_leads l
                WHERE l.school_id = :school_id AND l.is_deleted = 0 $where
                GROUP BY l.lead_source
                ORDER BY count DESC"
            )->bindValues($params)->queryAll();

            $totalLeads = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM crm_leads l
                WHERE l.school_id = :school_id AND l.is_deleted = 0 $where"
            )->bindValues($params)->queryScalar();

            return $this->renderPartial('reports/partial_views/_leads_by_source_data', [
                'leadsData' => $leadsData,
                'totalLeads' => $totalLeads
            ]);
        }

        return $this->renderPartial('reports/leads_by_source');
    }

    public function actionLeadConversionReport()
    {
        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            $where = '';
            $params = [':school_id' => $this->school_id];

            if (!empty($postData['date_from'])) {
                $where .= " AND DATE(l.created_at) >= :date_from";
                $params[':date_from'] = $postData['date_from'];
            }
            if (!empty($postData['date_to'])) {
                $where .= " AND DATE(l.created_at) <= :date_to";
                $params[':date_to'] = $postData['date_to'];
            }

            $conversionData = Yii::$app->db->createCommand(
                "SELECT 
                    l.lead_status,
                    COUNT(*) as total_leads,
                    SUM(CASE WHEN l.lead_status = 'converted' THEN 1 ELSE 0 END) as converted_count,
                    ROUND((SUM(CASE WHEN l.lead_status = 'converted' THEN 1 ELSE 0 END) / COUNT(*)) * 100, 2) as conversion_rate
                FROM crm_leads l
                WHERE l.school_id = :school_id AND l.is_deleted = 0 $where
                GROUP BY l.lead_status"
            )->bindValues($params)->queryAll();

            return $this->renderPartial('reports/partial_views/_lead_conversion_data', [
                'conversionData' => $conversionData
            ]);
        }

        return $this->renderPartial('reports/lead_conversion');
    }

    // ========================================
    // CONTACTS REPORTS
    // ========================================

    public function actionContactsSummaryReport()
    {
        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            $where = '';
            $params = [':school_id' => $this->school_id];
            $limit = 20;

            if (!empty($postData['display_pages'])) {
                $limit = (int)$postData['display_pages'];
            }
            $page = isset($postData['page']) ? (int)$postData['page'] : 1;
            $offset = ($page - 1) * $limit;

            if (!empty($postData['type'])) {
                $where .= " AND c.contact_type = :type";
                $params[':type'] = $postData['type'];
            }
            if (!empty($postData['date_from'])) {
                $where .= " AND DATE(c.created_at) >= :date_from";
                $params[':date_from'] = $postData['date_from'];
            }
            if (!empty($postData['date_to'])) {
                $where .= " AND DATE(c.created_at) <= :date_to";
                $params[':date_to'] = $postData['date_to'];
            }

            $contacts = Yii::$app->db->createCommand(
                "SELECT c.contact_id, c.contact_code, CONCAT(c.first_name, ' ', c.last_name) as name,
                        c.email, c.phone, c.job_title, c.contact_type, c.contact_status,
                        a.account_name, c.created_at,
                        CONCAT(u.first_name, ' ', u.last_name) as assigned_user
                FROM crm_contacts c
                LEFT JOIN crm_accounts a ON c.account_id = a.account_id
                LEFT JOIN system_users u ON c.assigned_to = u.id
                WHERE c.school_id = :school_id AND c.is_deleted = 0 $where
                ORDER BY c.created_at DESC
                LIMIT $limit OFFSET $offset"
            )->bindValues($params)->queryAll();

            $totalContacts = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM crm_contacts c
                WHERE c.school_id = :school_id AND c.is_deleted = 0 $where"
            )->bindValues($params)->queryScalar();

            $totalPages = ceil($totalContacts / $limit);

            return $this->renderPartial('reports/partial_views/_contacts_summary_data', [
                'contacts' => $contacts,
                'totalPages' => $totalPages,
                'currentPage' => $page
            ]);
        }

        return $this->renderPartial('reports/contacts_summary');
    }

    public function actionContactsByTypeReport()
    {
        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            $where = '';
            $params = [':school_id' => $this->school_id];

            if (!empty($postData['date_from'])) {
                $where .= " AND DATE(c.created_at) >= :date_from";
                $params[':date_from'] = $postData['date_from'];
            }
            if (!empty($postData['date_to'])) {
                $where .= " AND DATE(c.created_at) <= :date_to";
                $params[':date_to'] = $postData['date_to'];
            }

            $contactsData = Yii::$app->db->createCommand(
                "SELECT c.contact_type, COUNT(*) as count,
                        COUNT(DISTINCT c.account_id) as unique_accounts
                FROM crm_contacts c
                WHERE c.school_id = :school_id AND c.is_deleted = 0 $where
                GROUP BY c.contact_type
                ORDER BY count DESC"
            )->bindValues($params)->queryAll();

            return $this->renderPartial('reports/partial_views/_contacts_by_type_data', [
                'contactsData' => $contactsData
            ]);
        }

        return $this->renderPartial('reports/contacts_by_type');
    }

    public function actionContactsByAccountReport()
    {
        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            $where = '';
            $params = [':school_id' => $this->school_id];
            $limit = 20;

            if (!empty($postData['display_pages'])) {
                $limit = (int)$postData['display_pages'];
            }
            $page = isset($postData['page']) ? (int)$postData['page'] : 1;
            $offset = ($page - 1) * $limit;

            $contactsData = Yii::$app->db->createCommand(
                "SELECT a.account_name, a.account_code, COUNT(c.contact_id) as contact_count
                FROM crm_accounts a
                LEFT JOIN crm_contacts c ON a.account_id = c.account_id AND c.is_deleted = 0
                WHERE a.school_id = :school_id AND a.is_deleted = 0
                GROUP BY a.account_id
                ORDER BY contact_count DESC
                LIMIT $limit OFFSET $offset"
            )->bindValues($params)->queryAll();

            $totalAccounts = Yii::$app->db->createCommand(
                "SELECT COUNT(DISTINCT a.account_id) FROM crm_accounts a
                WHERE a.school_id = :school_id AND a.is_deleted = 0"
            )->bindValues($params)->queryScalar();

            $totalPages = ceil($totalAccounts / $limit);

            return $this->renderPartial('reports/partial_views/_contacts_by_account_data', [
                'contactsData' => $contactsData,
                'totalPages' => $totalPages,
                'currentPage' => $page
            ]);
        }

        return $this->renderPartial('reports/contacts_by_account');
    }

    // ========================================
    // ACCOUNTS REPORTS
    // ========================================

    public function actionAccountsSummaryReport()
    {
        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            $where = '';
            $params = [':school_id' => $this->school_id];
            $limit = 20;

            if (!empty($postData['display_pages'])) {
                $limit = (int)$postData['display_pages'];
            }
            $page = isset($postData['page']) ? (int)$postData['page'] : 1;
            $offset = ($page - 1) * $limit;

            if (!empty($postData['type'])) {
                $where .= " AND a.account_type = :type";
                $params[':type'] = $postData['type'];
            }
            if (!empty($postData['date_from'])) {
                $where .= " AND DATE(a.created_at) >= :date_from";
                $params[':date_from'] = $postData['date_from'];
            }
            if (!empty($postData['date_to'])) {
                $where .= " AND DATE(a.created_at) <= :date_to";
                $params[':date_to'] = $postData['date_to'];
            }

            $accounts = Yii::$app->db->createCommand(
                "SELECT a.account_id, a.account_code, a.account_name, a.account_type,
                        a.industry, a.annual_revenue, a.employees_count,
                        COUNT(DISTINCT c.contact_id) as contacts_count,
                        COUNT(DISTINCT o.opportunity_id) as opportunities_count,
                        COALESCE(SUM(o.amount), 0) as total_opportunity_value,
                        CONCAT(u.first_name, ' ', u.last_name) as assigned_user
                FROM crm_accounts a
                LEFT JOIN crm_contacts c ON a.account_id = c.account_id AND c.is_deleted = 0
                LEFT JOIN crm_opportunities o ON a.account_id = o.account_id AND o.is_deleted = 0
                LEFT JOIN system_users u ON a.assigned_to = u.id
                WHERE a.school_id = :school_id AND a.is_deleted = 0 $where
                GROUP BY a.account_id
                ORDER BY total_opportunity_value DESC
                LIMIT $limit OFFSET $offset"
            )->bindValues($params)->queryAll();

            $totalAccounts = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM crm_accounts a
                WHERE a.school_id = :school_id AND a.is_deleted = 0 $where"
            )->bindValues($params)->queryScalar();

            $totalPages = ceil($totalAccounts / $limit);

            return $this->renderPartial('reports/partial_views/_accounts_summary_data', [
                'accounts' => $accounts,
                'totalPages' => $totalPages,
                'currentPage' => $page
            ]);
        }

        return $this->renderPartial('reports/accounts_summary');
    }

    public function actionAccountsByTypeReport()
    {
        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            $where = '';
            $params = [':school_id' => $this->school_id];

            if (!empty($postData['date_from'])) {
                $where .= " AND DATE(a.created_at) >= :date_from";
                $params[':date_from'] = $postData['date_from'];
            }
            if (!empty($postData['date_to'])) {
                $where .= " AND DATE(a.created_at) <= :date_to";
                $params[':date_to'] = $postData['date_to'];
            }

            $accountsData = Yii::$app->db->createCommand(
                "SELECT a.account_type, COUNT(*) as count,
                        COALESCE(SUM(a.annual_revenue), 0) as total_revenue
                FROM crm_accounts a
                WHERE a.school_id = :school_id AND a.is_deleted = 0 $where
                GROUP BY a.account_type
                ORDER BY count DESC"
            )->bindValues($params)->queryAll();

            return $this->renderPartial('reports/partial_views/_accounts_by_type_data', [
                'accountsData' => $accountsData
            ]);
        }

        return $this->renderPartial('reports/accounts_by_type');
    }

    public function actionAccountsByRevenueReport()
    {
        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            $where = '';
            $params = [':school_id' => $this->school_id];
            $limit = 20;

            if (!empty($postData['display_pages'])) {
                $limit = (int)$postData['display_pages'];
            }
            $page = isset($postData['page']) ? (int)$postData['page'] : 1;
            $offset = ($page - 1) * $limit;

            $accounts = Yii::$app->db->createCommand(
                "SELECT a.account_code, a.account_name, a.annual_revenue,
                        COUNT(DISTINCT o.opportunity_id) as opportunities_count,
                        COALESCE(SUM(CASE WHEN o.stage = 'closed_won' THEN o.amount ELSE 0 END), 0) as won_revenue
                FROM crm_accounts a
                LEFT JOIN crm_opportunities o ON a.account_id = o.account_id AND o.is_deleted = 0
                WHERE a.school_id = :school_id AND a.is_deleted = 0
                GROUP BY a.account_id
                ORDER BY won_revenue DESC
                LIMIT $limit OFFSET $offset"
            )->bindValues($params)->queryAll();

            $totalAccounts = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM crm_accounts a
                WHERE a.school_id = :school_id AND a.is_deleted = 0"
            )->bindValues($params)->queryScalar();

            $totalPages = ceil($totalAccounts / $limit);

            return $this->renderPartial('reports/partial_views/_accounts_by_revenue_data', [
                'accounts' => $accounts,
                'totalPages' => $totalPages,
                'currentPage' => $page
            ]);
        }

        return $this->renderPartial('reports/accounts_by_revenue');
    }

    // ========================================
    // OPPORTUNITIES REPORTS
    // ========================================

    public function actionOpportunitiesSummaryReport()
    {
        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            $where = '';
            $params = [':school_id' => $this->school_id];
            $limit = 20;

            if (!empty($postData['display_pages'])) {
                $limit = (int)$postData['display_pages'];
            }
            $page = isset($postData['page']) ? (int)$postData['page'] : 1;
            $offset = ($page - 1) * $limit;

            if (!empty($postData['stage'])) {
                $where .= " AND o.stage = :stage";
                $params[':stage'] = $postData['stage'];
            }
            if (!empty($postData['date_from'])) {
                $where .= " AND DATE(o.created_at) >= :date_from";
                $params[':date_from'] = $postData['date_from'];
            }
            if (!empty($postData['date_to'])) {
                $where .= " AND DATE(o.created_at) <= :date_to";
                $params[':date_to'] = $postData['date_to'];
            }

            $opportunities = Yii::$app->db->createCommand(
                "SELECT o.opportunity_id, o.opportunity_code, o.opportunity_name,
                        o.amount, o.probability, o.stage, o.expected_close_date,
                        a.account_name,
                        CONCAT(c.first_name, ' ', c.last_name) as contact_name,
                        CONCAT(u.first_name, ' ', u.last_name) as assigned_user
                FROM crm_opportunities o
                LEFT JOIN crm_accounts a ON o.account_id = a.account_id
                LEFT JOIN crm_contacts c ON o.contact_id = c.contact_id
                LEFT JOIN system_users u ON o.assigned_to = u.id
                WHERE o.school_id = :school_id AND o.is_deleted = 0 $where
                ORDER BY o.amount DESC
                LIMIT $limit OFFSET $offset"
            )->bindValues($params)->queryAll();

            $totalOpportunities = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM crm_opportunities o
                WHERE o.school_id = :school_id AND o.is_deleted = 0 $where"
            )->bindValues($params)->queryScalar();

            $totalPages = ceil($totalOpportunities / $limit);

            return $this->renderPartial('reports/partial_views/_opportunities_summary_data', [
                'opportunities' => $opportunities,
                'totalPages' => $totalPages,
                'currentPage' => $page
            ]);
        }

        return $this->renderPartial('reports/opportunities_summary');
    }

    public function actionOpportunitiesByStageReport()
    {
        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            $where = '';
            $params = [':school_id' => $this->school_id];

            if (!empty($postData['date_from'])) {
                $where .= " AND DATE(o.created_at) >= :date_from";
                $params[':date_from'] = $postData['date_from'];
            }
            if (!empty($postData['date_to'])) {
                $where .= " AND DATE(o.created_at) <= :date_to";
                $params[':date_to'] = $postData['date_to'];
            }

            $stageData = Yii::$app->db->createCommand(
                "SELECT o.stage, COUNT(*) as count,
                        COALESCE(SUM(o.amount), 0) as total_value,
                        ROUND(AVG(o.probability), 2) as avg_probability
                FROM crm_opportunities o
                WHERE o.school_id = :school_id AND o.is_deleted = 0 $where
                GROUP BY o.stage
                ORDER BY FIELD(o.stage, 'prospecting', 'qualification', 'proposal', 'negotiation', 'closed_won', 'closed_lost')"
            )->bindValues($params)->queryAll();

            return $this->renderPartial('reports/partial_views/_opportunities_by_stage_data', [
                'stageData' => $stageData
            ]);
        }

        return $this->renderPartial('reports/opportunities_by_stage');
    }

    public function actionSalesForecastReport()
    {
        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            $where = '';
            $params = [':school_id' => $this->school_id];

            $period = $postData['period'] ?? 'this_month';

            switch ($period) {
                case 'this_month':
                    $where .= " AND MONTH(o.expected_close_date) = MONTH(CURDATE()) AND YEAR(o.expected_close_date) = YEAR(CURDATE())";
                    break;
                case 'next_month':
                    $where .= " AND MONTH(o.expected_close_date) = MONTH(DATE_ADD(CURDATE(), INTERVAL 1 MONTH))";
                    break;
                case 'this_quarter':
                    $where .= " AND QUARTER(o.expected_close_date) = QUARTER(CURDATE()) AND YEAR(o.expected_close_date) = YEAR(CURDATE())";
                    break;
            }

            $forecastData = Yii::$app->db->createCommand(
                "SELECT o.stage, COUNT(*) as count,
                        COALESCE(SUM(o.amount), 0) as total_amount,
                        COALESCE(SUM(o.amount * o.probability / 100), 0) as weighted_amount
                FROM crm_opportunities o
                WHERE o.school_id = :school_id AND o.is_deleted = 0 
                AND o.stage NOT IN ('closed_won', 'closed_lost') $where
                GROUP BY o.stage"
            )->bindValues($params)->queryAll();

            return $this->renderPartial('reports/partial_views/_sales_forecast_data', [
                'forecastData' => $forecastData,
                'period' => $period
            ]);
        }

        return $this->renderPartial('reports/sales_forecast');
    }

    public function actionWonLostReport()
    {
        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            $where = '';
            $params = [':school_id' => $this->school_id];

            if (!empty($postData['date_from'])) {
                $where .= " AND DATE(o.created_at) >= :date_from";
                $params[':date_from'] = $postData['date_from'];
            }
            if (!empty($postData['date_to'])) {
                $where .= " AND DATE(o.created_at) <= :date_to";
                $params[':date_to'] = $postData['date_to'];
            }

            $wonLostData = Yii::$app->db->createCommand(
                "SELECT 
                    SUM(CASE WHEN o.stage = 'closed_won' THEN 1 ELSE 0 END) as won_count,
                    SUM(CASE WHEN o.stage = 'closed_lost' THEN 1 ELSE 0 END) as lost_count,
                    COALESCE(SUM(CASE WHEN o.stage = 'closed_won' THEN o.amount ELSE 0 END), 0) as won_revenue,
                    COALESCE(SUM(CASE WHEN o.stage = 'closed_lost' THEN o.amount ELSE 0 END), 0) as lost_revenue
                FROM crm_opportunities o
                WHERE o.school_id = :school_id AND o.is_deleted = 0 $where"
            )->bindValues($params)->queryOne();

            return $this->renderPartial('reports/partial_views/_won_lost_data', [
                'wonLostData' => $wonLostData
            ]);
        }

        return $this->renderPartial('reports/won_lost');
    }

    // ========================================
    // CRM RECORD PERMISSIONS MANAGEMENT
    // ========================================

    public function actionGetRecordPermissions()
    {
        // Only SuperAdmin can access
        if ($this->user_id != 1) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        try {
            // Get all roles
            $roles = Yii::$app->db->createCommand(
                "SELECT id as role_id, name as role_name FROM roles WHERE id > 0 ORDER BY id ASC"
            )->queryAll();

            // Define CRM record types
            $recordTypes = [
                ['type' => 'leads', 'name' => 'Leads', 'icon' => 'fa-users', 'color' => '#4dabf7'],
                ['type' => 'contacts', 'name' => 'Contacts', 'icon' => 'fa-address-book', 'color' => '#51cf66'],
                ['type' => 'accounts', 'name' => 'Accounts', 'icon' => 'fa-building', 'color' => '#ffa726'],
                ['type' => 'opportunities', 'name' => 'Opportunities', 'icon' => 'fa-handshake-o', 'color' => '#9b59b6'],
                ['type' => 'activities', 'name' => 'Activities', 'icon' => 'fa-tasks', 'color' => '#3498db'],
                ['type' => 'cases', 'name' => 'Cases', 'icon' => 'fa-ticket', 'color' => '#e74c3c'],
                ['type' => 'campaigns', 'name' => 'Campaigns', 'icon' => 'fa-bullhorn', 'color' => '#ff6b6b'],
                ['type' => 'emails', 'name' => 'Emails', 'icon' => 'fa-envelope', 'color' => '#17a2b8'],
                ['type' => 'documents', 'name' => 'Documents', 'icon' => 'fa-file-text', 'color' => '#6c757d'],
            ];

            // Get current permissions from database
            $dbPermissions = Yii::$app->db->createCommand(
                "SELECT role_id, record_type, permission_level 
                 FROM crm_record_permissions"
            )->queryAll();

            // Convert to key-value format for easy lookup
            $permissions = [];
            foreach ($dbPermissions as $perm) {
                $key = $perm['record_type'] . '_' . $perm['role_id'];
                $permissions[$key] = $perm['permission_level'];
            }

            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'success' => true,
                'roles' => $roles,
                'record_types' => $recordTypes,
                'permissions' => $permissions
            ];
        } catch (\Exception $e) {
            Yii::error("Failed to get CRM permissions: " . $e->getMessage());
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'success' => false,
                'message' => 'Failed to load permissions: ' . $e->getMessage()
            ];
        }
    }

    public function actionSaveRecordPermissions()
    {
        // Only SuperAdmin can access
        if ($this->user_id != 1) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        if (!Yii::$app->request->isPost) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Invalid request method'];
        }

        try {
            $permissionsJson = Yii::$app->request->post('permissions');
            $permissions = json_decode($permissionsJson, true);

            if (!$permissions || !is_array($permissions)) {
                throw new \Exception('Invalid permissions data');
            }

            $connection = Yii::$app->db;
            $transaction = $connection->beginTransaction();

            try {
                // Update or insert each permission
                foreach ($permissions as $perm) {
                    $recordType = $perm['record_type'];
                    $roleId = $perm['role_id'];
                    $permissionLevel = $perm['permission_level'];

                    // Check if permission exists
                    $exists = $connection->createCommand(
                        "SELECT permission_id FROM crm_record_permissions 
                         WHERE role_id = :role_id AND record_type = :record_type 
                         AND (school_id IS NULL OR school_id = :school_id)"
                    )->bindValue(':role_id', $roleId)
                        ->bindValue(':record_type', $recordType)
                        ->bindValue(':school_id', $this->school_id)
                        ->queryScalar();

                    if ($exists) {
                        // Update existing permission
                        $connection->createCommand()->update('crm_record_permissions', [
                            'permission_level' => $permissionLevel,
                            'updated_by' => $this->user_id,
                        ], 'permission_id = :id', [':id' => $exists])->execute();
                    } else {
                        // Insert new permission
                        $connection->createCommand()->insert('crm_record_permissions', [
                            'role_id' => $roleId,
                            'record_type' => $recordType,
                            'permission_level' => $permissionLevel,
                            'school_id' => $this->school_id,
                            'created_by' => $this->user_id,
                        ])->execute();
                    }
                }

                $transaction->commit();

                // Log activity
                $this->logCrmActivity(
                    "Updated CRM record permissions",
                    'update',
                    null,
                    'crm_permissions',
                    ['total_updated' => count($permissions)]
                );

                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'success' => true,
                    'message' => 'Permissions saved successfully! (' . count($permissions) . ' records updated)'
                ];
            } catch (\Exception $e) {
                $transaction->rollBack();
                throw $e;
            }
        } catch (\Exception $e) {
            Yii::error("Failed to save CRM permissions: " . $e->getMessage());
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'success' => false,
                'message' => 'Failed to save permissions: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get record permission level for current user and record type
     */
    private function getRecordPermission($recordType)
    {
        try {
            $permission = Yii::$app->db->createCommand(
                "SELECT permission_level FROM crm_record_permissions 
                 WHERE role_id = :role_id AND record_type = :record_type
                 AND (school_id IS NULL OR school_id = :school_id)
                 LIMIT 1"
            )->bindValue(':role_id', $this->role_id)
                ->bindValue(':record_type', $recordType)
                ->bindValue(':school_id', $this->school_id)
                ->queryScalar();

            return $permission ?: 'own'; // Default to 'own' if not found
        } catch (\Exception $e) {
            // If table doesn't exist, return 'own' as default
            return 'own';
        }
    }

    /**
     * Apply record permission filter to query
     */
    private function applyRecordPermissionFilter($query, $recordType, $tablealias = 'l')
    {
        // SuperAdmin sees all
        if ($this->user_id == 1) {
            return $query;
        }

        $permissionLevel = $this->getRecordPermission($recordType);

        switch ($permissionLevel) {
            case 'none':
                // No access - return impossible condition
                $query .= " AND 1 = 0";
                break;

            case 'own':
                // Only records assigned to current user
                $query .= " AND {$tablealias}.assigned_to = {$this->user_id}";
                break;

            case 'team':
                // Records assigned to current user or their team members
                // Get team member IDs (same department or reporting structure)
                $teamMembers = $this->getTeamMemberIds();
                $teamIds = implode(',', array_merge([$this->user_id], $teamMembers));
                $query .= " AND {$tablealias}.assigned_to IN ({$teamIds})";
                break;

            case 'all':
                // All records in school - no additional filter
                break;

            default:
                // Default to own
                $query .= " AND {$tablealias}.assigned_to = {$this->user_id}";
                break;
        }

        return $query;
    }

    /**
     * Get team member IDs for current user
     */
    private function getTeamMemberIds()
    {
        try {
            // Get users in same department or reporting to same manager
            $teamMembers = Yii::$app->db->createCommand(
                "SELECT id FROM system_users 
                 WHERE (department_id = (SELECT department_id FROM system_users WHERE id = :user_id)
                    OR manager_id = (SELECT manager_id FROM system_users WHERE id = :user_id2))
                 AND id != :user_id3
                 AND is_active = 1 AND is_deleted = 0"
            )->bindValue(':user_id', $this->user_id)
                ->bindValue(':user_id2', $this->user_id)
                ->bindValue(':user_id3', $this->user_id)
                ->queryColumn();

            return $teamMembers ?: [];
        } catch (\Exception $e) {
            return [];
        }
    }

    // ========================================
    // SALES FORECAST
    // ========================================

    public function actionForecast()
    {
        // Check permission
        if (!$this->checkCrmPermission(self::FEATURE_FORECAST, 'can_view')) {
            return $this->redirect(['crm/dashboard']);
        }

        $permissions = $this->checkCrmPermission(self::FEATURE_FORECAST, 'can_view');

        // Get filter parameters from GET or POST (for AJAX)
        $request = Yii::$app->request;
        $search = $request->get('search', $request->post('search', ''));
        $stage = $request->get('stage', $request->post('stage', ''));
        $period = $request->get('period', $request->post('period', 'this_month'));

        // Build date filter based on period
        $dateFilter = '';
        switch ($period) {
            case 'this_week':
                $dateFilter = " AND YEARWEEK(o.expected_close_date, 1) = YEARWEEK(CURDATE(), 1)";
                break;
            case 'this_month':
                $dateFilter = " AND MONTH(o.expected_close_date) = MONTH(CURDATE()) AND YEAR(o.expected_close_date) = YEAR(CURDATE())";
                break;
            case 'next_month':
                $dateFilter = " AND MONTH(o.expected_close_date) = MONTH(DATE_ADD(CURDATE(), INTERVAL 1 MONTH)) AND YEAR(o.expected_close_date) = YEAR(DATE_ADD(CURDATE(), INTERVAL 1 MONTH))";
                break;
            case 'this_quarter':
                $dateFilter = " AND QUARTER(o.expected_close_date) = QUARTER(CURDATE()) AND YEAR(o.expected_close_date) = YEAR(CURDATE())";
                break;
            case 'next_quarter':
                $dateFilter = " AND QUARTER(o.expected_close_date) = QUARTER(DATE_ADD(CURDATE(), INTERVAL 3 MONTH)) AND YEAR(o.expected_close_date) = YEAR(DATE_ADD(CURDATE(), INTERVAL 3 MONTH))";
                break;
            case 'this_year':
                $dateFilter = " AND YEAR(o.expected_close_date) = YEAR(CURDATE())";
                break;
            default:
                $dateFilter = " AND MONTH(o.expected_close_date) = MONTH(CURDATE()) AND YEAR(o.expected_close_date) = YEAR(CURDATE())";
        }

        // Build query
        $query = "SELECT o.*, 
                         a.account_name,
                         CONCAT(c.first_name, ' ', COALESCE(c.last_name, '')) as contact_name,
                         CONCAT(u.first_name, ' ', u.last_name) as assigned_user,
                         (o.amount * o.probability / 100) as weighted_amount
                  FROM crm_opportunities o
                  LEFT JOIN crm_accounts a ON o.account_id = a.account_id
                  LEFT JOIN crm_contacts c ON o.contact_id = c.contact_id
                  LEFT JOIN system_users u ON o.assigned_to = u.id
                  WHERE o.school_id = :school_id AND o.is_deleted = 0
                  AND o.stage NOT IN ('closed_won', 'closed_lost')";

        $params = [':school_id' => $this->school_id];

        // Add date filter
        $query .= $dateFilter;

        if ($stage) {
            $query .= " AND o.stage = :stage";
            $params[':stage'] = $stage;
        }

        if ($search) {
            $query .= " AND (o.opportunity_name LIKE :search OR a.account_name LIKE :search)";
            $params[':search'] = "%{$search}%";
        }

        $query .= " ORDER BY o.expected_close_date ASC, o.probability DESC";

        // Count total
        $countQuery = "SELECT COUNT(*) FROM crm_opportunities o 
                       LEFT JOIN crm_accounts a ON o.account_id = a.account_id
                       WHERE o.school_id = :school_id AND o.is_deleted = 0
                       AND o.stage NOT IN ('closed_won', 'closed_lost')";
        $countQuery .= $dateFilter;
        if ($stage) {
            $countQuery .= " AND o.stage = :stage";
        }
        if ($search) {
            $countQuery .= " AND (o.opportunity_name LIKE :search OR a.account_name LIKE :search)";
        }
        $totalCount = Yii::$app->db->createCommand($countQuery, $params)->queryScalar();

        // Pagination
        $pages = new Pagination(['totalCount' => $totalCount, 'pageSize' => 20]);
        $query .= " LIMIT {$pages->limit} OFFSET {$pages->offset}";

        $opportunities = Yii::$app->db->createCommand($query, $params)->queryAll();

        // Calculate forecast statistics
        $totalAmount = 0;
        $weightedAmount = 0;
        $bestCase = 0;
        $worstCase = 0;
        $stageBreakdown = [
            'prospecting' => ['count' => 0, 'amount' => 0, 'weighted' => 0],
            'qualification' => ['count' => 0, 'amount' => 0, 'weighted' => 0],
            'proposal' => ['count' => 0, 'amount' => 0, 'weighted' => 0],
            'negotiation' => ['count' => 0, 'amount' => 0, 'weighted' => 0],
        ];

        foreach ($opportunities as $opp) {
            $amount = $opp['amount'] ?? 0;
            $probability = $opp['probability'] ?? 0;
            $weighted = $amount * ($probability / 100);

            $totalAmount += $amount;
            $weightedAmount += $weighted;

            if ($probability >= 75) {
                $bestCase += $amount;
            }
            if ($probability >= 25) {
                $worstCase += $amount;
            }

            if (isset($stageBreakdown[$opp['stage']])) {
                $stageBreakdown[$opp['stage']]['count']++;
                $stageBreakdown[$opp['stage']]['amount'] += $amount;
                $stageBreakdown[$opp['stage']]['weighted'] += $weighted;
            }
        }

        return $this->render('forecast', [
            'opportunities' => $opportunities,
            'pages' => $pages,
            'permissions' => $permissions,
            'stage' => $stage,
            'search' => $search,
            'period' => $period,
            'totalAmount' => $totalAmount,
            'weightedAmount' => $weightedAmount,
            'bestCase' => $bestCase,
            'worstCase' => $worstCase,
            'stageBreakdown' => $stageBreakdown,
        ]);
    }

    // ========================================
    // EMAIL CAMPAIGNS
    // ========================================

    public function actionEmails()
    {
        // Check permission
        if (!$this->checkCrmPermission(self::FEATURE_EMAILS, 'can_view')) {
            return $this->redirect(['crm/dashboard']);
        }

        $permissions = $this->checkCrmPermission(self::FEATURE_EMAILS, 'can_view');

        // Get filter parameters from GET or POST (for AJAX)
        $request = Yii::$app->request;
        $search = $request->get('search', $request->post('search', ''));
        $status = $request->get('status', $request->post('status', ''));
        $type = $request->get('type', $request->post('type', ''));

        // Build query - Note: Using a simple structure since crm_emails table might not exist
        // We'll create a basic email tracking structure
        $query = "SELECT e.*, 
                         CONCAT(u.first_name, ' ', u.last_name) as sent_by_user,
                         (SELECT COUNT(*) FROM crm_email_recipients er WHERE er.email_id = e.email_id) as recipient_count
                  FROM crm_emails e
                  LEFT JOIN system_users u ON e.sent_by = u.id
                  WHERE e.school_id = :school_id AND e.is_deleted = 0";

        $params = [':school_id' => $this->school_id];

        // Apply record permission filter (using sent_by instead of assigned_to for emails)
        if ($this->user_id != 1) {
            $permissionLevel = $this->getRecordPermission('emails');
            if ($permissionLevel == 'own') {
                $query .= " AND e.sent_by = {$this->user_id}";
            } elseif ($permissionLevel == 'team') {
                $teamMembers = $this->getTeamMemberIds();
                $teamIds = implode(',', array_merge([$this->user_id], $teamMembers));
                $query .= " AND e.sent_by IN ({$teamIds})";
            } elseif ($permissionLevel == 'none') {
                $query .= " AND 1 = 0";
            }
        }

        if ($status) {
            $query .= " AND e.status = :status";
            $params[':status'] = $status;
        }

        if ($type) {
            $query .= " AND e.email_type = :type";
            $params[':type'] = $type;
        }

        if ($search) {
            $query .= " AND (e.subject LIKE :search OR e.email_body LIKE :search)";
            $params[':search'] = "%{$search}%";
        }

        $query .= " ORDER BY e.created_at DESC";

        // Count total
        $countQuery = "SELECT COUNT(*) FROM crm_emails e WHERE e.school_id = :school_id AND e.is_deleted = 0";
        if ($status) {
            $countQuery .= " AND e.status = :status";
        }
        if ($type) {
            $countQuery .= " AND e.email_type = :type";
        }
        if ($search) {
            $countQuery .= " AND (e.subject LIKE :search OR e.email_body LIKE :search)";
        }
        $totalCount = Yii::$app->db->createCommand($countQuery, $params)->queryScalar();

        // Pagination
        $pages = new Pagination(['totalCount' => $totalCount, 'pageSize' => 20]);
        $query .= " LIMIT {$pages->limit} OFFSET {$pages->offset}";

        $emails = Yii::$app->db->createCommand($query, $params)->queryAll();

        // Get users for modal dropdowns
        $users = $this->getActiveUsers();

        return $this->render('emails', [
            'emails' => $emails,
            'pages' => $pages,
            'permissions' => $permissions,
            'status' => $status,
            'type' => $type,
            'search' => $search,
            'users' => $users,
        ]);
    }

    public function actionSaveEmail()
    {
        // Check permission
        $permissions = $this->checkCrmPermission(self::FEATURE_EMAILS, 'can_add');
        if (!$permissions) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();

            try {
                // Validate required fields
                if (empty($post['subject'])) {
                    Yii::$app->response->format = Response::FORMAT_JSON;
                    return ['success' => false, 'message' => 'Email subject is required'];
                }

                // Insert email
                Yii::$app->db->createCommand()->insert('crm_emails', [
                    'subject' => $post['subject'],
                    'email_body' => $post['email_body'] ?? null,
                    'email_type' => $post['email_type'] ?? 'campaign',
                    'status' => $post['status'] ?? 'draft',
                    'recipient_type' => $post['recipient_type'] ?? 'leads',
                    'scheduled_at' => $post['scheduled_at'] ?? null,
                    'template_id' => $post['template_id'] ?? null,
                    'sent_by' => $this->user_id,
                    'school_id' => $this->school_id,
                    'created_by' => $this->user_id,
                ])->execute();

                $emailId = Yii::$app->db->getLastInsertID();

                // Log activity
                $this->logCrmActivity(
                    "Created new email: {$post['subject']}",
                    'create',
                    $emailId,
                    'crm_emails'
                );

                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => true, 'message' => 'Email created successfully!'];
            } catch (\Exception $e) {
                Yii::error("Failed to create email: " . $e->getMessage());
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => false, 'message' => 'Failed to create email. Please try again.'];
            }
        }

        Yii::$app->response->format = Response::FORMAT_JSON;
        return ['success' => false, 'message' => 'Invalid request method'];
    }

    public function actionUpdateEmail()
    {
        // Check permission
        $permissions = $this->checkCrmPermission(self::FEATURE_EMAILS, 'can_edit');
        if (!$permissions) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();

            try {
                // Validate required fields
                if (empty($post['email_id'])) {
                    Yii::$app->response->format = Response::FORMAT_JSON;
                    return ['success' => false, 'message' => 'Email ID is required'];
                }

                if (empty($post['subject'])) {
                    Yii::$app->response->format = Response::FORMAT_JSON;
                    return ['success' => false, 'message' => 'Email subject is required'];
                }

                $id = $post['email_id'];

                // Get email for logging
                $email = Yii::$app->db->createCommand(
                    "SELECT * FROM crm_emails WHERE email_id = :id AND school_id = :school_id"
                )->bindValue(':id', $id)
                    ->bindValue(':school_id', $this->school_id)
                    ->queryOne();

                if (!$email) {
                    throw new \Exception('Email not found');
                }

                // Update email
                Yii::$app->db->createCommand()->update('crm_emails', [
                    'subject' => $post['subject'],
                    'email_body' => $post['email_body'] ?? null,
                    'email_type' => $post['email_type'] ?? 'campaign',
                    'status' => $post['status'] ?? 'draft',
                    'recipient_type' => $post['recipient_type'] ?? 'leads',
                    'scheduled_at' => $post['scheduled_at'] ?? null,
                    'template_id' => $post['template_id'] ?? null,
                    'updated_by' => $this->user_id,
                ], 'email_id = :id', [':id' => $id])->execute();

                // Log activity
                $this->logCrmActivity(
                    "Updated email: {$email['subject']}",
                    'update',
                    $id,
                    'crm_emails'
                );

                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => true, 'message' => 'Email updated successfully!'];
            } catch (\Exception $e) {
                Yii::error("Failed to update email: " . $e->getMessage());
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => false, 'message' => 'Failed to update email. Please try again.'];
            }
        }

        Yii::$app->response->format = Response::FORMAT_JSON;
        return ['success' => false, 'message' => 'Invalid request method'];
    }

    public function actionGetEmail()
    {
        // Check permission
        if (!$this->checkCrmPermission(self::FEATURE_EMAILS, 'can_view')) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        $id = Yii::$app->request->get('id');

        try {
            $email = Yii::$app->db->createCommand(
                "SELECT * FROM crm_emails WHERE email_id = :id AND school_id = :school_id AND is_deleted = 0"
            )->bindValue(':id', $id)
                ->bindValue(':school_id', $this->school_id)
                ->queryOne();

            if (!$email) {
                throw new \Exception('Email not found');
            }

            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => true, 'data' => $email];
        } catch (\Exception $e) {
            Yii::error("Failed to get email: " . $e->getMessage());
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Failed to load email'];
        }
    }

    public function actionDeleteEmail()
    {
        // Check permission
        $permissions = $this->checkCrmPermission(self::FEATURE_EMAILS, 'can_delete');
        if (!$permissions) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        if (Yii::$app->request->isPost) {
            $id = Yii::$app->request->post('id');

            try {
                // Get email info
                $email = Yii::$app->db->createCommand(
                    "SELECT * FROM crm_emails WHERE email_id = :id AND school_id = :school_id"
                )->bindValue(':id', $id)
                    ->bindValue(':school_id', $this->school_id)
                    ->queryOne();

                if (!$email) {
                    throw new \Exception('Email not found');
                }

                // Soft delete
                Yii::$app->db->createCommand()->update('crm_emails', [
                    'is_deleted' => 1,
                    'updated_by' => $this->user_id,
                ], 'email_id = :id', [':id' => $id])->execute();

                // Log activity
                $this->logCrmActivity(
                    "Deleted email: {$email['subject']}",
                    'delete',
                    $id,
                    'crm_emails'
                );

                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => true, 'message' => 'Email deleted successfully'];
            } catch (\Exception $e) {
                Yii::error("Failed to delete email: " . $e->getMessage());
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => false, 'message' => 'Failed to delete email'];
            }
        }
    }

    public function actionSendEmail()
    {
        // Check permission
        $permissions = $this->checkCrmPermission(self::FEATURE_EMAILS, 'can_edit');
        if (!$permissions) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();

            try {
                // Validate required fields
                if (empty($post['email_id'])) {
                    Yii::$app->response->format = Response::FORMAT_JSON;
                    return ['success' => false, 'message' => 'Email ID is required'];
                }

                $id = $post['email_id'];

                // Get email
                $email = Yii::$app->db->createCommand(
                    "SELECT * FROM crm_emails WHERE email_id = :id AND school_id = :school_id"
                )->bindValue(':id', $id)
                    ->bindValue(':school_id', $this->school_id)
                    ->queryOne();

                if (!$email) {
                    throw new \Exception('Email not found');
                }

                // Update email status to sent
                Yii::$app->db->createCommand()->update('crm_emails', [
                    'status' => 'sent',
                    'sent_at' => date('Y-m-d H:i:s'),
                    'updated_by' => $this->user_id,
                ], 'email_id = :id', [':id' => $id])->execute();

                // Log activity
                $this->logCrmActivity(
                    "Sent email: {$email['subject']}",
                    'update',
                    $id,
                    'crm_emails',
                    ['status' => 'sent']
                );

                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => true, 'message' => 'Email sent successfully!'];
            } catch (\Exception $e) {
                Yii::error("Failed to send email: " . $e->getMessage());
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => false, 'message' => 'Failed to send email'];
            }
        }

        Yii::$app->response->format = Response::FORMAT_JSON;
        return ['success' => false, 'message' => 'Invalid request method'];
    }

    // ========================================
    // CAMPAIGNS MANAGEMENT
    // ========================================

    public function actionCampaigns()
    {
        // Check permission
        if (!$this->checkCrmPermission(self::FEATURE_CAMPAIGNS, 'can_view')) {
            return $this->redirect(['crm/dashboard']);
        }

        $permissions = $this->checkCrmPermission(self::FEATURE_CAMPAIGNS, 'can_view');

        // Get filter parameters from GET or POST (for AJAX)
        $request = Yii::$app->request;
        $search = $request->get('search', $request->post('search', ''));
        $status = $request->get('status', $request->post('status', ''));
        $type = $request->get('type', $request->post('type', ''));

        // Build query
        $query = "SELECT c.*, 
                         CONCAT(u.first_name, ' ', u.last_name) as assigned_user,
                         (SELECT COUNT(*) FROM crm_campaign_members cm WHERE cm.campaign_id = c.campaign_id) as members_count
                  FROM crm_campaigns c
                  LEFT JOIN system_users u ON c.assigned_to = u.id
                  WHERE c.school_id = :school_id AND c.is_deleted = 0";

        $params = [':school_id' => $this->school_id];

        // Apply record permission filter
        $query = $this->applyRecordPermissionFilter($query, 'campaigns', 'c');

        if ($status) {
            $query .= " AND c.campaign_status = :status";
            $params[':status'] = $status;
        }

        if ($type) {
            $query .= " AND c.campaign_type = :type";
            $params[':type'] = $type;
        }

        if ($search) {
            $query .= " AND (c.campaign_name LIKE :search OR c.campaign_code LIKE :search OR c.description LIKE :search)";
            $params[':search'] = "%{$search}%";
        }

        $query .= " ORDER BY c.created_at DESC";

        // Count total
        $countQuery = "SELECT COUNT(*) FROM crm_campaigns c WHERE c.school_id = :school_id AND c.is_deleted = 0";
        if ($status) {
            $countQuery .= " AND c.campaign_status = :status";
        }
        if ($type) {
            $countQuery .= " AND c.campaign_type = :type";
        }
        if ($search) {
            $countQuery .= " AND (c.campaign_name LIKE :search OR c.campaign_code LIKE :search OR c.description LIKE :search)";
        }
        $totalCount = Yii::$app->db->createCommand($countQuery, $params)->queryScalar();

        // Pagination
        $pages = new Pagination(['totalCount' => $totalCount, 'pageSize' => 20]);
        $query .= " LIMIT {$pages->limit} OFFSET {$pages->offset}";

        $campaigns = Yii::$app->db->createCommand($query, $params)->queryAll();

        // Get users for modal dropdowns
        $users = $this->getActiveUsers();

        return $this->render('campaigns', [
            'campaigns' => $campaigns,
            'pages' => $pages,
            'permissions' => $permissions,
            'status' => $status,
            'type' => $type,
            'search' => $search,
            'users' => $users,
        ]);
    }

    public function actionSaveCampaign()
    {
        // Check permission
        $permissions = $this->checkCrmPermission(self::FEATURE_CAMPAIGNS, 'can_add');
        if (!$permissions) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();

            try {
                // Validate required fields
                if (empty($post['campaign_name'])) {
                    Yii::$app->response->format = Response::FORMAT_JSON;
                    return ['success' => false, 'message' => 'Campaign name is required'];
                }

                // Generate campaign code
                $campaignCode = $this->generateCode('crm_campaigns', 'campaign_code', 'CAMP');

                // Insert campaign
                Yii::$app->db->createCommand()->insert('crm_campaigns', [
                    'campaign_code' => $campaignCode,
                    'campaign_name' => $post['campaign_name'],
                    'campaign_type' => $post['campaign_type'] ?? 'email',
                    'campaign_status' => $post['campaign_status'] ?? 'planning',
                    'start_date' => $post['start_date'] ?? null,
                    'end_date' => $post['end_date'] ?? null,
                    'budget' => $post['budget'] ?? null,
                    'expected_revenue' => $post['expected_revenue'] ?? null,
                    'target_audience' => $post['target_audience'] ?? null,
                    'description' => $post['description'] ?? null,
                    'objectives' => $post['objectives'] ?? null,
                    'assigned_to' => $post['assigned_to'] ?? $this->user_id,
                    'notes' => $post['notes'] ?? null,
                    'school_id' => $this->school_id,
                    'created_by' => $this->user_id,
                ])->execute();

                $campaignId = Yii::$app->db->getLastInsertID();

                // Log activity
                $this->logCrmActivity(
                    "Created new campaign: {$post['campaign_name']}",
                    'create',
                    $campaignId,
                    'crm_campaigns',
                    ['campaign_code' => $campaignCode]
                );

                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => true, 'message' => 'Campaign created successfully!'];
            } catch (\Exception $e) {
                Yii::error("Failed to create campaign: " . $e->getMessage());
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => false, 'message' => 'Failed to create campaign. Please try again.'];
            }
        }

        Yii::$app->response->format = Response::FORMAT_JSON;
        return ['success' => false, 'message' => 'Invalid request method'];
    }

    public function actionUpdateCampaign()
    {
        // Check permission
        $permissions = $this->checkCrmPermission(self::FEATURE_CAMPAIGNS, 'can_edit');
        if (!$permissions) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();

            try {
                // Validate required fields
                if (empty($post['campaign_id'])) {
                    Yii::$app->response->format = Response::FORMAT_JSON;
                    return ['success' => false, 'message' => 'Campaign ID is required'];
                }

                if (empty($post['campaign_name'])) {
                    Yii::$app->response->format = Response::FORMAT_JSON;
                    return ['success' => false, 'message' => 'Campaign name is required'];
                }

                $id = $post['campaign_id'];

                // Get campaign for logging
                $campaign = Yii::$app->db->createCommand(
                    "SELECT * FROM crm_campaigns WHERE campaign_id = :id AND school_id = :school_id"
                )->bindValue(':id', $id)
                    ->bindValue(':school_id', $this->school_id)
                    ->queryOne();

                if (!$campaign) {
                    throw new \Exception('Campaign not found');
                }

                // Update campaign
                Yii::$app->db->createCommand()->update('crm_campaigns', [
                    'campaign_name' => $post['campaign_name'],
                    'campaign_type' => $post['campaign_type'] ?? 'email',
                    'campaign_status' => $post['campaign_status'] ?? 'planning',
                    'start_date' => $post['start_date'] ?? null,
                    'end_date' => $post['end_date'] ?? null,
                    'budget' => $post['budget'] ?? null,
                    'actual_cost' => $post['actual_cost'] ?? null,
                    'expected_revenue' => $post['expected_revenue'] ?? null,
                    'actual_revenue' => $post['actual_revenue'] ?? null,
                    'target_audience' => $post['target_audience'] ?? null,
                    'description' => $post['description'] ?? null,
                    'objectives' => $post['objectives'] ?? null,
                    'assigned_to' => $post['assigned_to'] ?? null,
                    'notes' => $post['notes'] ?? null,
                    'updated_by' => $this->user_id,
                ], 'campaign_id = :id', [':id' => $id])->execute();

                // Log activity
                $this->logCrmActivity(
                    "Updated campaign: {$campaign['campaign_code']}",
                    'update',
                    $id,
                    'crm_campaigns'
                );

                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => true, 'message' => 'Campaign updated successfully!'];
            } catch (\Exception $e) {
                Yii::error("Failed to update campaign: " . $e->getMessage());
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => false, 'message' => 'Failed to update campaign. Please try again.'];
            }
        }

        Yii::$app->response->format = Response::FORMAT_JSON;
        return ['success' => false, 'message' => 'Invalid request method'];
    }

    public function actionGetCampaign()
    {
        // Check permission
        if (!$this->checkCrmPermission(self::FEATURE_CAMPAIGNS, 'can_view')) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        $id = Yii::$app->request->get('id');

        try {
            $campaign = Yii::$app->db->createCommand(
                "SELECT * FROM crm_campaigns WHERE campaign_id = :id AND school_id = :school_id AND is_deleted = 0"
            )->bindValue(':id', $id)
                ->bindValue(':school_id', $this->school_id)
                ->queryOne();

            if (!$campaign) {
                throw new \Exception('Campaign not found');
            }

            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => true, 'data' => $campaign];
        } catch (\Exception $e) {
            Yii::error("Failed to get campaign: " . $e->getMessage());
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Failed to load campaign'];
        }
    }

    public function actionDeleteCampaign()
    {
        // Check permission
        $permissions = $this->checkCrmPermission(self::FEATURE_CAMPAIGNS, 'can_delete');
        if (!$permissions) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        if (Yii::$app->request->isPost) {
            $id = Yii::$app->request->post('id');

            try {
                // Get campaign info
                $campaign = Yii::$app->db->createCommand(
                    "SELECT * FROM crm_campaigns WHERE campaign_id = :id AND school_id = :school_id"
                )->bindValue(':id', $id)
                    ->bindValue(':school_id', $this->school_id)
                    ->queryOne();

                if (!$campaign) {
                    throw new \Exception('Campaign not found');
                }

                // Soft delete
                Yii::$app->db->createCommand()->update('crm_campaigns', [
                    'is_deleted' => 1,
                    'updated_by' => $this->user_id,
                ], 'campaign_id = :id', [':id' => $id])->execute();

                // Log activity
                $this->logCrmActivity(
                    "Deleted campaign: {$campaign['campaign_code']}",
                    'delete',
                    $id,
                    'crm_campaigns'
                );

                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => true, 'message' => 'Campaign deleted successfully'];
            } catch (\Exception $e) {
                Yii::error("Failed to delete campaign: " . $e->getMessage());
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => false, 'message' => 'Failed to delete campaign'];
            }
        }
    }

    // ========================================
    // DOCUMENTS MANAGEMENT
    // ========================================

    public function actionDocuments()
    {
        // Check permission
        if (!$this->checkCrmPermission(self::FEATURE_DOCUMENTS, 'can_view')) {
            return $this->redirect(['crm/dashboard']);
        }

        $permissions = $this->checkCrmPermission(self::FEATURE_DOCUMENTS, 'can_view');

        // Get filter parameters from GET or POST (for AJAX)
        $request = Yii::$app->request;
        $search = $request->get('search', $request->post('search', ''));
        $category = $request->get('category', $request->post('category', ''));
        $type = $request->get('type', $request->post('type', ''));

        // Build query
        $query = "SELECT d.*, 
                         CONCAT(u.first_name, ' ', u.last_name) as uploaded_by_user
                  FROM crm_documents d
                  LEFT JOIN system_users u ON d.uploaded_by = u.id
                  WHERE d.school_id = :school_id AND d.is_deleted = 0";

        $params = [':school_id' => $this->school_id];

        // Apply record permission filter (using uploaded_by instead of assigned_to for documents)
        if ($this->user_id != 1) {
            $permissionLevel = $this->getRecordPermission('documents');
            if ($permissionLevel == 'own') {
                $query .= " AND d.uploaded_by = {$this->user_id}";
            } elseif ($permissionLevel == 'team') {
                $teamMembers = $this->getTeamMemberIds();
                $teamIds = implode(',', array_merge([$this->user_id], $teamMembers));
                $query .= " AND d.uploaded_by IN ({$teamIds})";
            } elseif ($permissionLevel == 'none') {
                $query .= " AND 1 = 0";
            }
        }

        if ($category) {
            $query .= " AND d.category = :category";
            $params[':category'] = $category;
        }

        if ($type) {
            $query .= " AND d.related_to_type = :type";
            $params[':type'] = $type;
        }

        if ($search) {
            $query .= " AND (d.document_name LIKE :search OR d.description LIKE :search OR d.file_name LIKE :search)";
            $params[':search'] = "%{$search}%";
        }

        $query .= " ORDER BY d.created_at DESC";

        // Count total
        $countQuery = "SELECT COUNT(*) FROM crm_documents d WHERE d.school_id = :school_id AND d.is_deleted = 0";
        if ($category) {
            $countQuery .= " AND d.category = :category";
        }
        if ($type) {
            $countQuery .= " AND d.related_to_type = :type";
        }
        if ($search) {
            $countQuery .= " AND (d.document_name LIKE :search OR d.description LIKE :search OR d.file_name LIKE :search)";
        }
        $totalCount = Yii::$app->db->createCommand($countQuery, $params)->queryScalar();

        // Pagination
        $pages = new Pagination(['totalCount' => $totalCount, 'pageSize' => 20]);
        $query .= " LIMIT {$pages->limit} OFFSET {$pages->offset}";

        $documents = Yii::$app->db->createCommand($query, $params)->queryAll();

        // Get users for modal dropdowns
        $users = $this->getActiveUsers();

        return $this->render('documents', [
            'documents' => $documents,
            'pages' => $pages,
            'permissions' => $permissions,
            'category' => $category,
            'type' => $type,
            'search' => $search,
            'users' => $users,
        ]);
    }

    public function actionSaveDocument()
    {
        // Check permission
        $permissions = $this->checkCrmPermission(self::FEATURE_DOCUMENTS, 'can_add');
        if (!$permissions) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();

            try {
                // Validate required fields
                if (empty($post['document_name'])) {
                    Yii::$app->response->format = Response::FORMAT_JSON;
                    return ['success' => false, 'message' => 'Document name is required'];
                }

                // Handle file upload
                $file = UploadedFile::getInstanceByName('document_file');
                $fileName = null;
                $filePath = null;
                $fileSize = null;

                if ($file) {
                    $uploadDir = Yii::getAlias('@webroot/documents/crm/');
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0777, true);
                    }

                    $fileName = time() . '_' . $file->baseName . '.' . $file->extension;
                    $filePath = 'documents/crm/' . $fileName;
                    $fileSize = $file->size;

                    if (!$file->saveAs($uploadDir . $fileName)) {
                        throw new \Exception('Failed to upload file');
                    }
                }

                // Insert document
                Yii::$app->db->createCommand()->insert('crm_documents', [
                    'document_name' => $post['document_name'],
                    'description' => $post['description'] ?? null,
                    'category' => $post['category'] ?? 'general',
                    'file_name' => $fileName,
                    'file_path' => $filePath,
                    'file_size' => $fileSize,
                    'file_type' => $file ? $file->extension : null,
                    'related_to_type' => $post['related_to_type'] ?? null,
                    'related_to_id' => $post['related_to_id'] ?? null,
                    'is_public' => $post['is_public'] ?? 0,
                    'uploaded_by' => $this->user_id,
                    'school_id' => $this->school_id,
                    'created_by' => $this->user_id,
                ])->execute();

                $documentId = Yii::$app->db->getLastInsertID();

                // Log activity
                $this->logCrmActivity(
                    "Uploaded new document: {$post['document_name']}",
                    'create',
                    $documentId,
                    'crm_documents'
                );

                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => true, 'message' => 'Document uploaded successfully!'];
            } catch (\Exception $e) {
                Yii::error("Failed to upload document: " . $e->getMessage());
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => false, 'message' => 'Failed to upload document. Please try again.'];
            }
        }

        Yii::$app->response->format = Response::FORMAT_JSON;
        return ['success' => false, 'message' => 'Invalid request method'];
    }

    public function actionUpdateDocument()
    {
        // Check permission
        $permissions = $this->checkCrmPermission(self::FEATURE_DOCUMENTS, 'can_edit');
        if (!$permissions) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();

            try {
                // Validate required fields
                if (empty($post['document_id'])) {
                    Yii::$app->response->format = Response::FORMAT_JSON;
                    return ['success' => false, 'message' => 'Document ID is required'];
                }

                if (empty($post['document_name'])) {
                    Yii::$app->response->format = Response::FORMAT_JSON;
                    return ['success' => false, 'message' => 'Document name is required'];
                }

                $id = $post['document_id'];

                // Get document for logging
                $document = Yii::$app->db->createCommand(
                    "SELECT * FROM crm_documents WHERE document_id = :id AND school_id = :school_id"
                )->bindValue(':id', $id)
                    ->bindValue(':school_id', $this->school_id)
                    ->queryOne();

                if (!$document) {
                    throw new \Exception('Document not found');
                }

                // Update document
                Yii::$app->db->createCommand()->update('crm_documents', [
                    'document_name' => $post['document_name'],
                    'description' => $post['description'] ?? null,
                    'category' => $post['category'] ?? 'general',
                    'related_to_type' => $post['related_to_type'] ?? null,
                    'related_to_id' => $post['related_to_id'] ?? null,
                    'is_public' => $post['is_public'] ?? 0,
                    'updated_by' => $this->user_id,
                ], 'document_id = :id', [':id' => $id])->execute();

                // Log activity
                $this->logCrmActivity(
                    "Updated document: {$document['document_name']}",
                    'update',
                    $id,
                    'crm_documents'
                );

                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => true, 'message' => 'Document updated successfully!'];
            } catch (\Exception $e) {
                Yii::error("Failed to update document: " . $e->getMessage());
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => false, 'message' => 'Failed to update document. Please try again.'];
            }
        }

        Yii::$app->response->format = Response::FORMAT_JSON;
        return ['success' => false, 'message' => 'Invalid request method'];
    }

    public function actionGetDocument()
    {
        // Check permission
        if (!$this->checkCrmPermission(self::FEATURE_DOCUMENTS, 'can_view')) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        $id = Yii::$app->request->get('id');

        try {
            $document = Yii::$app->db->createCommand(
                "SELECT * FROM crm_documents WHERE document_id = :id AND school_id = :school_id AND is_deleted = 0"
            )->bindValue(':id', $id)
                ->bindValue(':school_id', $this->school_id)
                ->queryOne();

            if (!$document) {
                throw new \Exception('Document not found');
            }

            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => true, 'data' => $document];
        } catch (\Exception $e) {
            Yii::error("Failed to get document: " . $e->getMessage());
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Failed to load document'];
        }
    }

    public function actionDeleteDocument()
    {
        // Check permission
        $permissions = $this->checkCrmPermission(self::FEATURE_DOCUMENTS, 'can_delete');
        if (!$permissions) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        if (Yii::$app->request->isPost) {
            $id = Yii::$app->request->post('id');

            try {
                // Get document info
                $document = Yii::$app->db->createCommand(
                    "SELECT * FROM crm_documents WHERE document_id = :id AND school_id = :school_id"
                )->bindValue(':id', $id)
                    ->bindValue(':school_id', $this->school_id)
                    ->queryOne();

                if (!$document) {
                    throw new \Exception('Document not found');
                }

                // Soft delete
                Yii::$app->db->createCommand()->update('crm_documents', [
                    'is_deleted' => 1,
                    'updated_by' => $this->user_id,
                ], 'document_id = :id', [':id' => $id])->execute();

                // Log activity
                $this->logCrmActivity(
                    "Deleted document: {$document['document_name']}",
                    'delete',
                    $id,
                    'crm_documents'
                );

                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => true, 'message' => 'Document deleted successfully'];
            } catch (\Exception $e) {
                Yii::error("Failed to delete document: " . $e->getMessage());
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => false, 'message' => 'Failed to delete document'];
            }
        }
    }

    public function actionDownloadDocument($id)
    {
        // Check permission
        if (!$this->checkCrmPermission(self::FEATURE_DOCUMENTS, 'can_view')) {
            Yii::$app->session->setFlash('error', 'Permission denied');
            return $this->redirect(['crm/documents']);
        }

        try {
            $document = Yii::$app->db->createCommand(
                "SELECT * FROM crm_documents WHERE document_id = :id AND school_id = :school_id AND is_deleted = 0"
            )->bindValue(':id', $id)
                ->bindValue(':school_id', $this->school_id)
                ->queryOne();

            if (!$document || !$document['file_path']) {
                throw new \Exception('Document not found');
            }

            $filePath = Yii::getAlias('@webroot') . '/' . $document['file_path'];

            if (!file_exists($filePath)) {
                throw new \Exception('File not found');
            }

            // Update download count
            Yii::$app->db->createCommand()->update('crm_documents', [
                'download_count' => $document['download_count'] + 1,
            ], 'document_id = :id', [':id' => $id])->execute();

            // Log activity
            $this->logCrmActivity(
                "Downloaded document: {$document['document_name']}",
                'view',
                $id,
                'crm_documents'
            );

            return Yii::$app->response->sendFile($filePath, $document['file_name']);
        } catch (\Exception $e) {
            Yii::error("Failed to download document: " . $e->getMessage());
            Yii::$app->session->setFlash('error', 'Failed to download document');
            return $this->redirect(['crm/documents']);
        }
    }

    // ========================================
    // ACTIVITIES REPORTS
    // ========================================

    public function actionActivitiesSummaryReport()
    {
        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            $where = '';
            $params = [':school_id' => $this->school_id];
            $limit = 20;

            if (!empty($postData['display_pages'])) {
                $limit = (int)$postData['display_pages'];
            }
            $page = isset($postData['page']) ? (int)$postData['page'] : 1;
            $offset = ($page - 1) * $limit;

            if (!empty($postData['type'])) {
                $where .= " AND a.activity_type = :type";
                $params[':type'] = $postData['type'];
            }
            if (!empty($postData['status'])) {
                $where .= " AND a.status = :status";
                $params[':status'] = $postData['status'];
            }
            if (!empty($postData['date_from'])) {
                $where .= " AND DATE(a.due_date) >= :date_from";
                $params[':date_from'] = $postData['date_from'];
            }
            if (!empty($postData['date_to'])) {
                $where .= " AND DATE(a.due_date) <= :date_to";
                $params[':date_to'] = $postData['date_to'];
            }

            $activities = Yii::$app->db->createCommand(
                "SELECT a.activity_id, a.subject, a.activity_type, a.status, a.priority,
                        a.due_date, a.related_to_type, a.related_to_id,
                        CONCAT(u.first_name, ' ', u.last_name) as assigned_user
                FROM crm_activities a
                LEFT JOIN system_users u ON a.assigned_to = u.id
                WHERE a.school_id = :school_id AND a.is_deleted = 0 $where
                ORDER BY a.due_date DESC
                LIMIT $limit OFFSET $offset"
            )->bindValues($params)->queryAll();

            $totalActivities = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM crm_activities a
                WHERE a.school_id = :school_id AND a.is_deleted = 0 $where"
            )->bindValues($params)->queryScalar();

            $totalPages = ceil($totalActivities / $limit);

            return $this->renderPartial('reports/partial_views/_activities_summary_data', [
                'activities' => $activities,
                'totalPages' => $totalPages,
                'currentPage' => $page
            ]);
        }

        return $this->renderPartial('reports/activities_summary');
    }

    public function actionActivitiesByTypeReport()
    {
        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            $where = '';
            $params = [':school_id' => $this->school_id];

            if (!empty($postData['date_from'])) {
                $where .= " AND DATE(a.created_at) >= :date_from";
                $params[':date_from'] = $postData['date_from'];
            }
            if (!empty($postData['date_to'])) {
                $where .= " AND DATE(a.created_at) <= :date_to";
                $params[':date_to'] = $postData['date_to'];
            }

            $activitiesData = Yii::$app->db->createCommand(
                "SELECT a.activity_type, COUNT(*) as count,
                        SUM(CASE WHEN a.status = 'completed' THEN 1 ELSE 0 END) as completed_count
                FROM crm_activities a
                WHERE a.school_id = :school_id AND a.is_deleted = 0 $where
                GROUP BY a.activity_type
                ORDER BY count DESC"
            )->bindValues($params)->queryAll();

            return $this->renderPartial('reports/partial_views/_activities_by_type_data', [
                'activitiesData' => $activitiesData
            ]);
        }

        return $this->renderPartial('reports/activities_by_type');
    }

    public function actionActivitiesByStatusReport()
    {
        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            $where = '';
            $params = [':school_id' => $this->school_id];

            $activitiesData = Yii::$app->db->createCommand(
                "SELECT a.status, COUNT(*) as count
                FROM crm_activities a
                WHERE a.school_id = :school_id AND a.is_deleted = 0
                GROUP BY a.status
                ORDER BY count DESC"
            )->bindValues($params)->queryAll();

            return $this->renderPartial('reports/partial_views/_activities_by_status_data', [
                'activitiesData' => $activitiesData
            ]);
        }

        return $this->renderPartial('reports/activities_by_status');
    }

    public function actionOverdueActivitiesReport()
    {
        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            $limit = 20;

            if (!empty($postData['display_pages'])) {
                $limit = (int)$postData['display_pages'];
            }
            $page = isset($postData['page']) ? (int)$postData['page'] : 1;
            $offset = ($page - 1) * $limit;

            $activities = Yii::$app->db->createCommand(
                "SELECT a.activity_id, a.subject, a.activity_type, a.status, a.priority,
                        a.due_date, DATEDIFF(CURDATE(), a.due_date) as days_overdue,
                        CONCAT(u.first_name, ' ', u.last_name) as assigned_user
                FROM crm_activities a
                LEFT JOIN system_users u ON a.assigned_to = u.id
                WHERE a.school_id = :school_id AND a.is_deleted = 0
                AND a.status NOT IN ('completed', 'deferred')
                AND a.due_date < CURDATE()
                ORDER BY a.due_date ASC
                LIMIT $limit OFFSET $offset"
            )->bindValue(':school_id', $this->school_id)->queryAll();

            $totalActivities = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM crm_activities a
                WHERE a.school_id = :school_id AND a.is_deleted = 0
                AND a.status NOT IN ('completed', 'deferred')
                AND a.due_date < CURDATE()"
            )->bindValue(':school_id', $this->school_id)->queryScalar();

            $totalPages = ceil($totalActivities / $limit);

            return $this->renderPartial('reports/partial_views/_overdue_activities_data', [
                'activities' => $activities,
                'totalPages' => $totalPages,
                'currentPage' => $page
            ]);
        }

        return $this->renderPartial('reports/overdue_activities');
    }

    // ========================================
    // CASES REPORTS
    // ========================================

    public function actionCasesSummaryReport()
    {
        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            $where = '';
            $params = [':school_id' => $this->school_id];
            $limit = 20;

            if (!empty($postData['display_pages'])) {
                $limit = (int)$postData['display_pages'];
            }
            $page = isset($postData['page']) ? (int)$postData['page'] : 1;
            $offset = ($page - 1) * $limit;

            if (!empty($postData['status'])) {
                $where .= " AND c.case_status = :status";
                $params[':status'] = $postData['status'];
            }
            if (!empty($postData['priority'])) {
                $where .= " AND c.priority = :priority";
                $params[':priority'] = $postData['priority'];
            }
            if (!empty($postData['date_from'])) {
                $where .= " AND DATE(c.created_at) >= :date_from";
                $params[':date_from'] = $postData['date_from'];
            }
            if (!empty($postData['date_to'])) {
                $where .= " AND DATE(c.created_at) <= :date_to";
                $params[':date_to'] = $postData['date_to'];
            }

            $cases = Yii::$app->db->createCommand(
                "SELECT c.case_id, c.case_number, c.case_type, c.case_status, c.priority,
                        a.account_name, CONCAT(ct.first_name, ' ', ct.last_name) as contact_name,
                        CONCAT(u.first_name, ' ', u.last_name) as assigned_user,
                        c.created_at, c.resolved_at
                FROM crm_cases c
                LEFT JOIN crm_accounts a ON c.account_id = a.account_id
                LEFT JOIN crm_contacts ct ON c.contact_id = ct.contact_id
                LEFT JOIN system_users u ON c.assigned_to = u.id
                WHERE c.school_id = :school_id AND c.is_deleted = 0 $where
                ORDER BY c.priority DESC, c.created_at DESC
                LIMIT $limit OFFSET $offset"
            )->bindValues($params)->queryAll();

            $totalCases = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM crm_cases c
                WHERE c.school_id = :school_id AND c.is_deleted = 0 $where"
            )->bindValues($params)->queryScalar();

            $totalPages = ceil($totalCases / $limit);

            return $this->renderPartial('reports/partial_views/_cases_summary_data', [
                'cases' => $cases,
                'totalPages' => $totalPages,
                'currentPage' => $page
            ]);
        }

        return $this->renderPartial('reports/cases_summary');
    }

    public function actionCasesByStatusReport()
    {
        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            $where = '';
            $params = [':school_id' => $this->school_id];

            if (!empty($postData['date_from'])) {
                $where .= " AND DATE(c.created_at) >= :date_from";
                $params[':date_from'] = $postData['date_from'];
            }
            if (!empty($postData['date_to'])) {
                $where .= " AND DATE(c.created_at) <= :date_to";
                $params[':date_to'] = $postData['date_to'];
            }

            $casesData = Yii::$app->db->createCommand(
                "SELECT c.case_status, COUNT(*) as count
                FROM crm_cases c
                WHERE c.school_id = :school_id AND c.is_deleted = 0 $where
                GROUP BY c.case_status
                ORDER BY count DESC"
            )->bindValues($params)->queryAll();

            return $this->renderPartial('reports/partial_views/_cases_by_status_data', [
                'casesData' => $casesData
            ]);
        }

        return $this->renderPartial('reports/cases_by_status');
    }

    public function actionCasesByPriorityReport()
    {
        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            $where = '';
            $params = [':school_id' => $this->school_id];

            $casesData = Yii::$app->db->createCommand(
                "SELECT c.priority, COUNT(*) as count,
                        SUM(CASE WHEN c.case_status = 'resolved' THEN 1 ELSE 0 END) as resolved_count
                FROM crm_cases c
                WHERE c.school_id = :school_id AND c.is_deleted = 0
                GROUP BY c.priority
                ORDER BY FIELD(c.priority, 'urgent', 'high', 'medium', 'low')"
            )->bindValues($params)->queryAll();

            return $this->renderPartial('reports/partial_views/_cases_by_priority_data', [
                'casesData' => $casesData
            ]);
        }

        return $this->renderPartial('reports/cases_by_priority');
    }

    public function actionResolvedCasesReport()
    {
        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            $where = " AND c.case_status = 'resolved'";
            $params = [':school_id' => $this->school_id];
            $limit = 20;

            if (!empty($postData['display_pages'])) {
                $limit = (int)$postData['display_pages'];
            }
            $page = isset($postData['page']) ? (int)$postData['page'] : 1;
            $offset = ($page - 1) * $limit;

            if (!empty($postData['date_from'])) {
                $where .= " AND DATE(c.resolved_at) >= :date_from";
                $params[':date_from'] = $postData['date_from'];
            }
            if (!empty($postData['date_to'])) {
                $where .= " AND DATE(c.resolved_at) <= :date_to";
                $params[':date_to'] = $postData['date_to'];
            }

            $cases = Yii::$app->db->createCommand(
                "SELECT c.case_id, c.case_number, c.case_type, c.priority,
                        c.created_at, c.resolved_at,
                        DATEDIFF(c.resolved_at, c.created_at) as resolution_days,
                        a.account_name,
                        CONCAT(u.first_name, ' ', u.last_name) as assigned_user
                FROM crm_cases c
                LEFT JOIN crm_accounts a ON c.account_id = a.account_id
                LEFT JOIN system_users u ON c.assigned_to = u.id
                WHERE c.school_id = :school_id AND c.is_deleted = 0 $where
                ORDER BY c.resolved_at DESC
                LIMIT $limit OFFSET $offset"
            )->bindValues($params)->queryAll();

            $totalCases = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM crm_cases c
                WHERE c.school_id = :school_id AND c.is_deleted = 0 $where"
            )->bindValues($params)->queryScalar();

            $totalPages = ceil($totalCases / $limit);

            return $this->renderPartial('reports/partial_views/_resolved_cases_data', [
                'cases' => $cases,
                'totalPages' => $totalPages,
                'currentPage' => $page
            ]);
        }

        return $this->renderPartial('reports/resolved_cases');
    }

    // ========================================
    // CAMPAIGNS REPORTS
    // ========================================

    public function actionCampaignsSummaryReport()
    {
        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            $where = '';
            $params = [':school_id' => $this->school_id];
            $limit = 20;

            if (!empty($postData['display_pages'])) {
                $limit = (int)$postData['display_pages'];
            }
            $page = isset($postData['page']) ? (int)$postData['page'] : 1;
            $offset = ($page - 1) * $limit;

            if (!empty($postData['type'])) {
                $where .= " AND c.campaign_type = :type";
                $params[':type'] = $postData['type'];
            }
            if (!empty($postData['status'])) {
                $where .= " AND c.campaign_status = :status";
                $params[':status'] = $postData['status'];
            }
            if (!empty($postData['date_from'])) {
                $where .= " AND DATE(c.start_date) >= :date_from";
                $params[':date_from'] = $postData['date_from'];
            }
            if (!empty($postData['date_to'])) {
                $where .= " AND DATE(c.end_date) <= :date_to";
                $params[':date_to'] = $postData['date_to'];
            }

            $campaigns = Yii::$app->db->createCommand(
                "SELECT c.campaign_id, c.campaign_code, c.campaign_name, c.campaign_type,
                        c.campaign_status, c.budget, c.actual_cost, c.expected_revenue,
                        c.actual_revenue, c.roi, c.conversion_rate,
                        c.start_date, c.end_date,
                        CONCAT(u.first_name, ' ', u.last_name) as assigned_user
                FROM crm_campaigns c
                LEFT JOIN system_users u ON c.assigned_to = u.id
                WHERE c.school_id = :school_id AND c.is_deleted = 0 $where
                ORDER BY c.roi DESC
                LIMIT $limit OFFSET $offset"
            )->bindValues($params)->queryAll();

            $totalCampaigns = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM crm_campaigns c
                WHERE c.school_id = :school_id AND c.is_deleted = 0 $where"
            )->bindValues($params)->queryScalar();

            $totalPages = ceil($totalCampaigns / $limit);

            return $this->renderPartial('reports/partial_views/_campaigns_summary_data', [
                'campaigns' => $campaigns,
                'totalPages' => $totalPages,
                'currentPage' => $page
            ]);
        }

        return $this->renderPartial('reports/campaigns_summary');
    }

    public function actionCampaignRoiReport()
    {
        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            $where = '';
            $params = [':school_id' => $this->school_id];

            $campaignsData = Yii::$app->db->createCommand(
                "SELECT c.campaign_name, c.campaign_code, c.budget, c.actual_cost,
                        c.expected_revenue, c.actual_revenue, c.roi,
                        CASE 
                            WHEN c.actual_cost > 0 THEN ROUND(((c.actual_revenue - c.actual_cost) / c.actual_cost) * 100, 2)
                            ELSE 0
                        END as calculated_roi
                FROM crm_campaigns c
                WHERE c.school_id = :school_id AND c.is_deleted = 0
                AND c.actual_cost > 0
                ORDER BY calculated_roi DESC"
            )->bindValues($params)->queryAll();

            return $this->renderPartial('reports/partial_views/_campaign_roi_data', [
                'campaignsData' => $campaignsData
            ]);
        }

        return $this->renderPartial('reports/campaign_roi');
    }

    public function actionCampaignPerformanceReport()
    {
        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            $where = '';
            $params = [':school_id' => $this->school_id];
            $limit = 20;

            if (!empty($postData['display_pages'])) {
                $limit = (int)$postData['display_pages'];
            }
            $page = isset($postData['page']) ? (int)$postData['page'] : 1;
            $offset = ($page - 1) * $limit;

            $campaigns = Yii::$app->db->createCommand(
                "SELECT c.campaign_id, c.campaign_code, c.campaign_name,
                        c.total_leads, c.total_responses, c.conversion_rate,
                        (SELECT COUNT(*) FROM crm_campaign_members cm WHERE cm.campaign_id = c.campaign_id) as total_members
                FROM crm_campaigns c
                WHERE c.school_id = :school_id AND c.is_deleted = 0
                ORDER BY c.conversion_rate DESC
                LIMIT $limit OFFSET $offset"
            )->bindValues($params)->queryAll();

            $totalCampaigns = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM crm_campaigns c
                WHERE c.school_id = :school_id AND c.is_deleted = 0"
            )->bindValues($params)->queryScalar();

            $totalPages = ceil($totalCampaigns / $limit);

            return $this->renderPartial('reports/partial_views/_campaign_performance_data', [
                'campaigns' => $campaigns,
                'totalPages' => $totalPages,
                'currentPage' => $page
            ]);
        }

        return $this->renderPartial('reports/campaign_performance');
    }
}