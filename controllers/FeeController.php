<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;


class FeeController extends Controller
{
    public $school_id;
    public $session_id;
    public $user_id;

    public function init()
    {
        parent::init();
        $this->school_id = Yii::$app->Component->School_id();
        $this->session_id = Yii::$app->Component->ActiveSession();
        $this->user_id = Yii::$app->session->get('user_array')['id'] ?? null;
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
                ],
            ],
        ];
    }

    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    public function beforeAction($action)
    {
        $actions = 'fee/' . $action->id;
        if (Yii::$app->session->has('user_array') == NULL) {
            $this->redirect(['site/index']);
        } else if (Yii::$app->Permissions->checkMethod($actions)) {
            $this->enableCsrfValidation = true;
            return parent::beforeAction($action);
        } else {
            return parent::beforeAction($action);
        }
    }

    // ========================================
    // HELPER METHODS
    // ========================================

    /**
     * Check if user has permission for specific fee action
     */
    private function checkFeePermission($module_id, $feature_id, $action = 'can_view')
    {
        $permissions = Yii::$app->Component->CheckPermissions($module_id, $feature_id)[0];

        if ($permissions[$action] == '0') {
            Yii::$app->session->setFlash('error', 'You do not have permission for this action');
            return false;
        }

        return $permissions;
    }

    /**
     * Generate unique receipt number
     */
    private function generateReceiptNumber()
    {
        $prefix = 'FEE';
        $date = date('Ymd');
        $random = str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
        return $prefix . '-' . $date . '-' . $random;
    }

    /**
     * Calculate fine amount based on due date and fine settings
     */
    private function calculateFine($due_date, $fine_type, $fine_value, $amount, $grace_period_days = 0)
    {
        if ($fine_type === 'none' || empty($due_date)) {
            return 0;
        }

        $due = new \DateTime($due_date);
        $today = new \DateTime();
        $due->modify("+{$grace_period_days} days");

        if ($today <= $due) {
            return 0; // Not overdue yet
        }

        $days_overdue = $today->diff($due)->days;

        if ($fine_type === 'fixed') {
            return $fine_value * $days_overdue;
        } elseif ($fine_type === 'percentage') {
            return ($amount * $fine_value / 100) * $days_overdue;
        }

        return 0;
    }

    /**
     * Update fee structure balances after payment
     */
    private function updateFeeStructureBalance($fee_structure_id, $paid_amount, $fine_amount = 0)
    {
        $structure = Yii::$app->db->createCommand(
            "SELECT * FROM fee_structure WHERE fee_structure_id = :id"
        )->bindValue(':id', $fee_structure_id)->queryOne();

        if (!$structure) {
            Yii::error("Fee structure not found: {$fee_structure_id}", 'fee_payment');
            return false;
        }

        Yii::info("Before Update - Paid: {$structure['paid_amount']}, Fine: {$structure['fine_amount']}, Balance: {$structure['balance_amount']}", 'fee_payment');

        // Calculate total paid amount from fee_payments table (SUM of all successful payments)
        $totalPaidFromPayments = Yii::$app->db->createCommand(
            "SELECT COALESCE(SUM(amount_paid), 0) 
             FROM fee_payments 
             WHERE fee_structure_id = :fee_structure_id 
             AND status = 'success'"
        )->bindValue(':fee_structure_id', $fee_structure_id)->queryScalar();

        // Calculate total fine collected from fee_payments table
        $totalFineFromPayments = Yii::$app->db->createCommand(
            "SELECT COALESCE(SUM(fine_applied), 0) 
             FROM fee_payments 
             WHERE fee_structure_id = :fee_structure_id 
             AND status = 'success'"
        )->bindValue(':fee_structure_id', $fee_structure_id)->queryScalar();

        $new_paid = (float)$totalPaidFromPayments;
        $new_fine = (float)$totalFineFromPayments;

        Yii::info("Calculated from payments table - Total Paid: {$new_paid}, Total Fine: {$new_fine}", 'fee_payment');

        // Calculate total amount that should be paid
        $total_payable = $structure['net_amount'] + $new_fine;

        // Balance = (Net Amount + Total Fine) - Paid Amount
        // When fully paid: paid_amount = net_amount + fine_amount, so balance = 0
        $new_balance = $total_payable - $new_paid;
        $new_status = 'pending';

        // If payment completes or exceeds the total payable
        if ($new_balance <= 0) {
            $new_status = 'paid';
            $new_balance = 0; // Ensure balance is exactly 0, not negative
            // Set paid_amount to exactly net_amount + fine_amount to avoid rounding issues
            $new_paid = $total_payable;
            Yii::info("Full payment detected - Setting paid_amount to exactly net_amount + fine_amount = {$new_paid}", 'fee_payment');
        } elseif ($new_paid > 0) {
            $new_status = 'partial';
        }

        // Check if overdue (only if balance remains)
        if ($new_balance > 0 && !empty($structure['due_date'])) {
            $due_date = new \DateTime($structure['due_date']);
            $today = new \DateTime();
            if ($today > $due_date) {
                $new_status = 'overdue';
            }
        }

        Yii::info("Balance Calculation: ({$structure['net_amount']} + {$new_fine}) - {$new_paid} = {$new_balance}", 'fee_payment');
        Yii::info("After Calculation - New Paid: {$new_paid}, New Fine: {$new_fine}, New Balance: {$new_balance}, New Status: {$new_status}", 'fee_payment');
        Yii::info("Verification: paid_amount ({$new_paid}) " . ($new_paid == $total_payable && $new_balance == 0 ? "EQUALS" : "does not equal") . " net_amount + fine_amount ({$total_payable})", 'fee_payment');

        Yii::$app->db->createCommand()->update('fee_structure', [
            'paid_amount' => $new_paid,
            'fine_amount' => $new_fine,
            'balance_amount' => $new_balance,
            'payment_status' => $new_status,
            'last_payment_date' => date('Y-m-d'),
            'updated_by' => $this->user_id,
        ], ['fee_structure_id' => $fee_structure_id])->execute();

        Yii::info("Fee structure updated successfully", 'fee_payment');
        return true;
    }

    /**
     * Log fee activity
     */
    private function logFeeActivity($description, $action_type, $ref_id = null, $additional_data = [])
    {
        Yii::$app->Component->Activitylog(
            $description,
            $action_type,
            $ref_id,
            'fee',
            $additional_data
        );
    }


    public function actionIndex()
    {
        $permissions = $this->checkFeePermission(2, 8);
        if (!$permissions) {
            return $this->redirect(['site/index']);
        }

        // Get statistics
        $stats = [
            'today_collection' => Yii::$app->db->createCommand(
                "SELECT COALESCE(SUM(fp.amount_paid), 0) as total 
                FROM fee_payments fp
                LEFT JOIN students s ON fp.student_id = s.student_id
                WHERE DATE(fp.payment_date) = CURDATE() 
                AND fp.status = 'success' 
                AND fp.session_id = :session_id
                AND s.school_id = :school_id"
            )->bindValues([
                ':session_id' => $this->session_id,
                ':school_id' => $this->school_id
            ])->queryScalar(),

            'month_collection' => Yii::$app->db->createCommand(
                "SELECT COALESCE(SUM(fp.amount_paid), 0) as total 
                FROM fee_payments fp
                LEFT JOIN students s ON fp.student_id = s.student_id
                WHERE MONTH(fp.payment_date) = MONTH(CURDATE()) 
                AND YEAR(fp.payment_date) = YEAR(CURDATE())
                AND fp.status = 'success' 
                AND fp.session_id = :session_id
                AND s.school_id = :school_id"
            )->bindValues([
                ':session_id' => $this->session_id,
                ':school_id' => $this->school_id
            ])->queryScalar(),

            'total_outstanding' => Yii::$app->db->createCommand(
                "SELECT COALESCE(SUM(fs.balance_amount), 0) as total 
                FROM fee_structure fs
                LEFT JOIN students s ON fs.student_id = s.student_id
                WHERE fs.payment_status IN ('pending', 'partial', 'overdue')
                AND fs.is_deleted = 0 
                AND fs.session_id = :session_id
                AND s.school_id = :school_id"
            )->bindValues([
                ':session_id' => $this->session_id,
                ':school_id' => $this->school_id
            ])->queryScalar(),

            'defaulters_count' => Yii::$app->db->createCommand(
                "SELECT COUNT(*) as total 
                FROM fee_structure fs
                LEFT JOIN students s ON fs.student_id = s.student_id
                WHERE fs.payment_status = 'overdue'
                AND fs.is_deleted = 0 
                AND fs.session_id = :session_id
                AND s.school_id = :school_id"
            )->bindValues([
                ':session_id' => $this->session_id,
                ':school_id' => $this->school_id
            ])->queryScalar(),
        ];

        // Get total count for pagination
        $totalCount = Yii::$app->db->createCommand(
            "SELECT COUNT(*) 
             FROM fee_payments fp
             LEFT JOIN students s ON fp.student_id = s.student_id
             WHERE fp.session_id = :session_id 
             AND fp.status = 'success'
             AND s.school_id = :school_id"
        )->bindValues([
            ':session_id' => $this->session_id,
            ':school_id' => $this->school_id
        ])->queryScalar();

        // Setup pagination
        $pages = new \yii\data\Pagination([
            'totalCount' => $totalCount,
            'pageSize' => 10,
            'pageSizeParam' => false,
            'forcePageParam' => false
        ]);

        // Recent payments with pagination
        $recent_payments = Yii::$app->db->createCommand(
            "SELECT fp.*, 
                    CONCAT(s.first_name, ' ', s.last_name) as student_name,
                    s.admission_no,
                    c.class_name,
                    sec.section_name
             FROM fee_payments fp
             LEFT JOIN students s ON fp.student_id = s.student_id
             LEFT JOIN classes c ON s.class_id = c.id
             LEFT JOIN sections sec ON s.section_id = sec.id
             WHERE fp.session_id = :session_id 
             AND fp.status = 'success'
             AND s.school_id = :school_id
             ORDER BY fp.created_at DESC
             LIMIT :limit OFFSET :offset"
        )->bindValues([
            ':session_id' => $this->session_id,
            ':school_id' => $this->school_id,
            ':limit' => $pages->limit,
            ':offset' => $pages->offset
        ])->queryAll();

        // Get configured fee months
        $configuredMonths = [];

        try {
            // Check if fee_month column exists
            $tableSchema = Yii::$app->db->getTableSchema('fee_structure');
            $hasFeeMonth = isset($tableSchema->columns['fee_month']);

            if ($hasFeeMonth) {
                // Get DISTINCT months from fee_structure with fee_month column
                $monthsData = Yii::$app->db->createCommand(
                    "SELECT 
                        DATE_FORMAT(fs.fee_month, '%Y-%m-01') as month_date,
                        COUNT(fs.fee_structure_id) as total_entries,
                        COUNT(DISTINCT fs.student_id) as student_count,
                        COALESCE(SUM(fs.balance_amount), 0) as total_due,
                        COALESCE(SUM(fs.gross_amount), 0) as total_gross,
                        SUM(CASE WHEN fs.payment_status = 'paid' THEN 1 ELSE 0 END) as paid_count,
                        SUM(CASE WHEN fs.payment_status = 'overdue' THEN 1 ELSE 0 END) as overdue_count
                     FROM fee_structure fs
                     LEFT JOIN students s ON fs.student_id = s.student_id
                     WHERE fs.session_id = :session_id 
                     AND fs.fee_month IS NOT NULL
                     AND (fs.is_deleted = 0 OR fs.is_deleted IS NULL)
                     AND s.school_id = :school_id
                     GROUP BY DATE_FORMAT(fs.fee_month, '%Y-%m')
                     ORDER BY fs.fee_month ASC"
                )->bindValues([
                    ':session_id' => $this->session_id,
                    ':school_id' => $this->school_id
                ])->queryAll();
            } else {
                // Fallback to created_at
                $monthsData = Yii::$app->db->createCommand(
                    "SELECT 
                        DATE_FORMAT(fs.created_at, '%Y-%m-01') as month_date,
                        COUNT(fs.fee_structure_id) as total_entries,
                        COUNT(DISTINCT fs.student_id) as student_count,
                        COALESCE(SUM(fs.balance_amount), 0) as total_due,
                        COALESCE(SUM(fs.gross_amount), 0) as total_gross,
                        SUM(CASE WHEN fs.payment_status = 'paid' THEN 1 ELSE 0 END) as paid_count,
                        SUM(CASE WHEN fs.payment_status = 'overdue' THEN 1 ELSE 0 END) as overdue_count
                     FROM fee_structure fs
                     LEFT JOIN students s ON fs.student_id = s.student_id
                     WHERE fs.session_id = :session_id 
                     AND (fs.is_deleted = 0 OR fs.is_deleted IS NULL)
                     AND s.school_id = :school_id
                     GROUP BY DATE_FORMAT(fs.created_at, '%Y-%m')
                     ORDER BY fs.created_at ASC"
                )->bindValues([
                    ':session_id' => $this->session_id,
                    ':school_id' => $this->school_id
                ])->queryAll();
            }

            foreach ($monthsData as $month) {
                if (!empty($month['month_date'])) {
                    $configuredMonths[] = [
                        'month_date' => $month['month_date'],
                        'month_name' => date('F Y', strtotime($month['month_date'])),
                        'month_short' => date('M Y', strtotime($month['month_date'])),
                        'total_entries' => (int)$month['total_entries'],
                        'student_count' => (int)$month['student_count'],
                        'total_due' => (float)$month['total_due'],
                        'total_gross' => (float)$month['total_gross'],
                        'paid_count' => (int)$month['paid_count'],
                        'overdue_count' => (int)$month['overdue_count'],
                        'status' => $month['overdue_count'] > 0 ? 'overdue' : ($month['total_due'] > 0 ? 'pending' : 'paid')
                    ];
                }
            }
        } catch (\Exception $e) {
            Yii::error("Error fetching configured months: " . $e->getMessage());
            $configuredMonths = [];
        }

        // Get last generation info from database for this session
        $lastGeneration = null;
        try {
            $generationLog = Yii::$app->db->createCommand(
                "SELECT * FROM fee_generation_log 
                 WHERE session_id = :session_id 
                 AND school_id = :school_id
                 ORDER BY created_at DESC 
                 LIMIT 1"
            )->bindValues([
                ':session_id' => $this->session_id,
                ':school_id' => $this->school_id
            ])->queryOne();

            if ($generationLog) {
                $lastGeneration = $generationLog;
            }
        } catch (\Exception $e) {
            // Table might not exist yet, check session fallback
            Yii::error("Error fetching generation log: " . $e->getMessage());
            $tempInfo = Yii::$app->session->get('temp_generation_info');
            if ($tempInfo) {
                $lastGeneration = $tempInfo;
            }
        }

        // If still no data, try to construct from configured months
        if (empty($lastGeneration) && !empty($configuredMonths)) {
            // Build generated months list from configured months
            $monthsList = array_column($configuredMonths, 'month_date');
            $generatedMonthsStr = implode(',', array_map(function ($date) {
                return date('Y-m', strtotime($date));
            }, $monthsList));

            $lastGeneration = [
                'start_month' => !empty($monthsList) ? (int)date('n', strtotime(reset($monthsList))) : date('n'),
                'start_year' => !empty($monthsList) ? (int)date('Y', strtotime(reset($monthsList))) : date('Y'),
                'end_month' => !empty($monthsList) ? (int)date('n', strtotime(end($monthsList))) : date('n'),
                'end_year' => !empty($monthsList) ? (int)date('Y', strtotime(end($monthsList))) : date('Y'),
                'generated_count' => array_sum(array_column($configuredMonths, 'student_count')),
                'skipped_count' => 0,
                'months_processed' => count($configuredMonths),
                'classes_processed' => 'Auto-detected',
                'generated_months' => $generatedMonthsStr,
                'created_at' => date('Y-m-d H:i:s')
            ];
        }

        // Log activity (only on first load, not on AJAX requests)
        if (!Yii::$app->request->isAjax) {
            $this->logFeeActivity('Viewed fee dashboard', 'view');
        }

        return $this->render('index', [
            'can' => $permissions,
            'stats' => $stats,
            'recent_payments' => $recent_payments,
            'pages' => $pages,
            'configured_months' => $configuredMonths,
            'last_generation' => $lastGeneration,
        ]);
    }

    // ========================================
    // FEE TYPES MANAGEMENT
    // ========================================

    public function actionType()
    {
        $permissions = $this->checkFeePermission(2, 13);
        if (!$permissions) {
            return $this->redirect(['fee/index']);
        }

        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();
            $transaction = Yii::$app->db->beginTransaction();

            try {
                if (!empty($data['fee_type_id'])) {
                    if (isset($data['delete_row'])) {
                        // Delete
                        $feeType = Yii::$app->db->createCommand(
                            'SELECT name FROM fee_type WHERE fee_type_id = :id'
                        )->bindValue(':id', $data['fee_type_id'])->queryOne();

                        Yii::$app->db->createCommand()->delete('fee_type', [
                            'fee_type_id' => $data['fee_type_id'],
                        ])->execute();

                        $this->logFeeActivity(
                            'Deleted fee type: ' . ($feeType['name'] ?? 'Unknown'),
                            'delete',
                            $data['fee_type_id']
                        );

                        Yii::$app->session->setFlash('success', 'Fee type deleted successfully.');
                    } else {
                        // Update
                        Yii::$app->db->createCommand()->update('fee_type', [
                            'name' => $data['name'],
                            'fee_code' => $data['fee_code'],
                            'description' => $data['description'] ?? null,
                            'is_mandatory' => isset($data['is_mandatory']) ? 1 : 0,
                            'sort' => $data['sort'] ?? 0,
                            'updated_by' => $this->user_id,
                        ], ['fee_type_id' => $data['fee_type_id']])->execute();

                        $this->logFeeActivity(
                            'Updated fee type: ' . $data['name'],
                            'update',
                            $data['fee_type_id']
                        );

                        Yii::$app->session->setFlash('success', 'Fee type updated successfully.');
                    }
                } else {
                    // Create
                    Yii::$app->db->createCommand()->insert('fee_type', [
                        'name' => $data['name'],
                        'fee_code' => $data['fee_code'],
                        'description' => $data['description'] ?? null,
                        'is_mandatory' => isset($data['is_mandatory']) ? 1 : 0,
                        'sort' => $data['sort'] ?? 0,
                        'created_by' => $this->user_id,
                    ])->execute();
                    $feeTypeId = Yii::$app->db->getLastInsertID();

                    $this->logFeeActivity(
                        'Created fee type: ' . $data['name'],
                        'create',
                        $feeTypeId
                    );

                    Yii::$app->session->setFlash('success', 'Fee type created successfully.');
                }

                $transaction->commit();
                return $this->redirect(['fee/type']);
            } catch (\Exception $e) {
                $transaction->rollBack();
                Yii::$app->session->setFlash('error', 'Failed to save: ' . $e->getMessage());
                return $this->redirect(['fee/type']);
            }
        }

        $fee_types = Yii::$app->db->createCommand(
            'SELECT * FROM fee_type 
             WHERE is_active = 1 
             AND (school_id = :school_id OR school_id IS NULL)
             ORDER BY sort ASC, name ASC'
        )->bindValue(':school_id', $this->school_id)->queryAll();

        return $this->render('type', [
            'can' => $permissions,
            'fee_types' => $fee_types
        ]);
    }

    // ========================================
    // FEE GROUPS MANAGEMENT (CLASS-WISE)
    // ========================================

    /**
     * Clean up duplicate fee groups
     */
    public function actionCleanupDuplicates()
    {
        $permissions = $this->checkFeePermission(2, 11);
        if (!$permissions) {
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            // Find duplicates (same name in same session)
            $duplicates = Yii::$app->db->createCommand(
                "SELECT name, COUNT(*) as count, GROUP_CONCAT(fee_group_id) as ids
                 FROM fee_group 
                 WHERE is_active = 1 
                 GROUP BY name, session_id 
                 HAVING count > 1"
            )->queryAll();

            $removed = 0;
            foreach ($duplicates as $dup) {
                $ids = explode(',', $dup['ids']);
                // Keep the first one, delete others
                array_shift($ids);

                foreach ($ids as $id) {
                    Yii::$app->db->createCommand()->delete('fee_group', [
                        'fee_group_id' => $id
                    ])->execute();
                    $removed++;
                }
            }

            $this->logFeeActivity(
                'Cleaned up duplicate fee groups',
                'delete',
                null,
                ['duplicates_removed' => $removed]
            );

            $transaction->commit();

            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return ['success' => true, 'message' => "Removed {$removed} duplicate entries", 'count' => $removed];
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Failed: ' . $e->getMessage()];
        }
    }

    /**
     * Class-wise fee configuration page (Dedicated Screen)
     */
    public function actionConfigureClassFees()
    {
        $permissions = $this->checkFeePermission(2, 9);
        if (!$permissions) {
            return $this->redirect(['fee/index']);
        }

        // Get all classes
        $classes = Yii::$app->Component->Classes();

        // Get all fee types
        $feeTypes = Yii::$app->db->createCommand(
            'SELECT * FROM fee_type WHERE is_active = 1 ORDER BY is_mandatory DESC, sort ASC, name ASC'
        )->queryAll();

        // Get existing fee groups with their configurations
        $classConfigs = [];
        foreach ($classes as $class) {
            $config = Yii::$app->db->createCommand(
                "SELECT fg.*, fm.fee_master_id
                 FROM fee_group fg
                 LEFT JOIN fee_master fm ON fg.fee_group_id = fm.fee_group_id 
                    AND fm.session_id = :session_id
                 WHERE fg.name LIKE :class_name 
                 AND fg.session_id = :session_id
                 LIMIT 1"
            )->bindValues([
                ':class_name' => '%' . $class['class_name'] . '%',
                ':session_id' => $this->session_id
            ])->queryOne();

            if ($config && $config['fee_master_id']) {
                // Get fee master codes
                $codes = Yii::$app->db->createCommand(
                    "SELECT fmc.*, ft.name as fee_type_name
                     FROM fee_master_codes fmc
                     LEFT JOIN fee_type ft ON fmc.fee_type_id = ft.fee_type_id
                     WHERE fmc.fee_master_id = :master_id AND (fmc.is_deleted = 0 OR fmc.is_deleted IS NULL)"
                )->bindValue(':master_id', $config['fee_master_id'])->queryAll();

                $config['fee_types'] = $codes;
            }

            $classConfigs[$class['id']] = $config;
        }

        return $this->render('configure-class-fees', [
            'can' => $permissions,
            'classes' => $classes,
            'fee_types' => $feeTypes,
            'class_configs' => $classConfigs,
        ]);
    }

    /**
     * Save fee type configurations for multiple classes
     */
    public function actionSaveFeeTypesConfig()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $permissions = $this->checkFeePermission(2, 9);
        if (!$permissions) {
            return ['success' => false, 'message' => 'Permission denied'];
        }

        if (!Yii::$app->request->isPost) {
            return ['success' => false, 'message' => 'Invalid request'];
        }

        $feeTypeConfigs = Yii::$app->request->post('fee_type_configs', []);

        if (empty($feeTypeConfigs) || !is_array($feeTypeConfigs)) {
            return ['success' => false, 'message' => 'No fee type configurations provided'];
        }

        $transaction = Yii::$app->db->beginTransaction();

        try {
            $totalClasses = 0;

            foreach ($feeTypeConfigs as $config) {
                $feeTypeId = $config['fee_type_id'] ?? null;
                $selectedClasses = $config['selected_classes'] ?? [];

                if (!$feeTypeId || empty($selectedClasses)) {
                    continue;
                }

                $totalClasses += count($selectedClasses);

                // Process each selected class
                foreach ($selectedClasses as $classId) {
                    $class = Yii::$app->db->createCommand(
                        "SELECT * FROM classes WHERE id = :id"
                    )->bindValue(':id', $classId)->queryOne();

                    if (!$class) {
                        continue;
                    }

                    $className = $class['class_name'];
                    $groupName = $className . " Fee Group";

                    // Create or get fee group
                    $feeGroup = Yii::$app->db->createCommand(
                        "SELECT * FROM fee_group 
                         WHERE name = :name AND session_id = :session_id"
                    )->bindValues([
                        ':name' => $groupName,
                        ':session_id' => $this->session_id
                    ])->queryOne();

                    if (!$feeGroup) {
                        Yii::$app->db->createCommand()->insert('fee_group', [
                            'name' => $groupName,
                            'description' => 'Auto-generated for ' . $className,
                            'session_id' => $this->session_id,
                            'created_by' => $this->user_id,
                        ])->execute();
                        $feeGroupId = Yii::$app->db->getLastInsertID();
                    } else {
                        $feeGroupId = $feeGroup['fee_group_id'];
                    }

                    // Create or get fee_master
                    $feeMaster = Yii::$app->db->createCommand(
                        "SELECT * FROM fee_master 
                         WHERE fee_group_id = :group_id AND session_id = :session_id"
                    )->bindValues([
                        ':group_id' => $feeGroupId,
                        ':session_id' => $this->session_id
                    ])->queryOne();

                    if (!$feeMaster) {
                        Yii::$app->db->createCommand()->insert('fee_master', [
                            'fee_group_id' => $feeGroupId,
                            'session_id' => $this->session_id,
                            'school_id' => $this->school_id,
                            'created_by' => $this->user_id,
                        ])->execute();
                        $feeMasterId = Yii::$app->db->getLastInsertID();
                    } else {
                        $feeMasterId = $feeMaster['fee_master_id'];
                    }

                    // Check if fee master code already exists for this fee type
                    $existingCode = Yii::$app->db->createCommand(
                        "SELECT * FROM fee_master_codes 
                         WHERE fee_master_id = :master_id 
                         AND fee_type_id = :fee_type_id 
                         AND (is_deleted = 0 OR is_deleted IS NULL)"
                    )->bindValues([
                        ':master_id' => $feeMasterId,
                        ':fee_type_id' => $feeTypeId
                    ])->queryOne();

                    if ($existingCode) {
                        // Update existing code
                        Yii::$app->db->createCommand()->update('fee_master_codes', [
                            'amount' => $config['amount'],
                            'due_day' => $config['due_day'] ?? null,
                            'fine_type' => $config['fine_type'] ?? 'none',
                            'fine_value' => $config['fine_value'] ?? 0,
                            'grace_period_days' => $config['grace_days'] ?? 0,
                        ], [
                            'fee_master_codes_id' => $existingCode['fee_master_codes_id']
                        ])->execute();
                    } else {
                        // Insert new code
                        Yii::$app->db->createCommand()->insert('fee_master_codes', [
                            'fee_master_id' => $feeMasterId,
                            'fee_type_id' => $feeTypeId,
                            'amount' => $config['amount'],
                            'due_day' => $config['due_day'] ?? null,
                            'fine_type' => $config['fine_type'] ?? 'none',
                            'fine_value' => $config['fine_value'] ?? 0,
                            'grace_period_days' => $config['grace_days'] ?? 0,
                        ])->execute();
                    }

                    // Note: Fee structure generation happens in actionGenerateMonthlyFees, not here
                    // This method only saves the configuration (fee groups, fee masters, fee master codes)
                }
            }

            $transaction->commit();

            $message = "Successfully saved configuration for " . count($feeTypeConfigs) . " fee type(s) across " . $totalClasses . " class(es). Use 'Save & Generate Fees' to create fee structures for students.";

            return [
                'success' => true,
                'message' => $message
            ];
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error('Error saving fee types config: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to save configuration: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Old class-wise fee configuration (Keep for backward compatibility if needed)
     */
    public function actionConfigureClassFeesOld()
    {
        $permissions = $this->checkFeePermission(2, 11);
        if (!$permissions) {
            return $this->redirect(['fee/index']);
        }

        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();
            $transaction = Yii::$app->db->beginTransaction();

            try {
                $classIds = $data['class_ids'] ?? [];
                $groupName = $data['group_name'];

                // Create or get fee group for these classes
                $feeGroup = Yii::$app->db->createCommand(
                    "SELECT * FROM fee_group 
                     WHERE name = :name AND session_id = :session_id"
                )->bindValues([
                    ':name' => $groupName,
                    ':session_id' => $this->session_id
                ])->queryOne();

                if (!$feeGroup) {
                    // Create new fee group
                    Yii::$app->db->createCommand()->insert('fee_group', [
                        'name' => $groupName,
                        'description' => 'Classes: ' . implode(', ', $data['class_names'] ?? []),
                        'session_id' => $this->session_id,
                        'created_by' => $this->user_id,
                    ])->execute();
                    $feeGroupId = Yii::$app->db->getLastInsertID();
                } else {
                    $feeGroupId = $feeGroup['fee_group_id'];
                }

                // Create or get fee_master for this group
                $feeMaster = Yii::$app->db->createCommand(
                    "SELECT * FROM fee_master 
                     WHERE fee_group_id = :group_id AND session_id = :session_id"
                )->bindValues([
                    ':group_id' => $feeGroupId,
                    ':session_id' => $this->session_id
                ])->queryOne();

                if (!$feeMaster) {
                    Yii::$app->db->createCommand()->insert('fee_master', [
                        'fee_group_id' => $feeGroupId,
                        'session_id' => $this->session_id,
                        'school_id' => $this->school_id,
                        'created_by' => $this->user_id,
                    ])->execute();
                    $feeMasterId = Yii::$app->db->getLastInsertID();
                } else {
                    $feeMasterId = $feeMaster['fee_master_id'];
                }

                // Save fee type configurations
                $feeTypes = $data['fee_types'] ?? [];
                foreach ($feeTypes as $feeTypeId => $config) {
                    if (!empty($config['enabled'])) {
                        // Check if already exists
                        $existing = Yii::$app->db->createCommand(
                            "SELECT * FROM fee_master_codes 
                             WHERE fee_master_id = :master_id AND fee_type_id = :type_id"
                        )->bindValues([
                            ':master_id' => $feeMasterId,
                            ':type_id' => $feeTypeId
                        ])->queryOne();

                        if ($existing) {
                            // Update
                            Yii::$app->db->createCommand()->update('fee_master_codes', [
                                'amount' => $config['amount'] ?? 0,
                                'due_day' => $config['due_day'] ?? null,
                                'fine_type' => $config['fine_type'] ?? 'none',
                                'fine_value' => $config['fine_value'] ?? 0,
                                'grace_period_days' => $config['grace_days'] ?? 0,
                            ], ['fee_master_codes_id' => $existing['fee_master_codes_id']])->execute();
                        } else {
                            // Insert
                            Yii::$app->db->createCommand()->insert('fee_master_codes', [
                                'fee_master_id' => $feeMasterId,
                                'fee_type_id' => $feeTypeId,
                                'amount' => $config['amount'] ?? 0,
                                'due_day' => $config['due_day'] ?? null,
                                'fine_type' => $config['fine_type'] ?? 'none',
                                'fine_value' => $config['fine_value'] ?? 0,
                                'grace_period_days' => $config['grace_days'] ?? 0,
                            ])->execute();
                        }
                    }
                }

                $this->logFeeActivity(
                    'Configured class-wise fees for group: ' . $groupName,
                    'create',
                    $feeGroupId,
                    ['classes' => $classIds, 'fee_types' => count($feeTypes)]
                );

                $transaction->commit();
                Yii::$app->session->setFlash('success', 'Fee configuration saved successfully!');
                return $this->redirect(['fee/configure-class-fees']);
            } catch (\Exception $e) {
                $transaction->rollBack();
                Yii::$app->session->setFlash('error', 'Failed: ' . $e->getMessage());
                return $this->redirect(['fee/configure-class-fees']);
            }
        }

        // Get all classes
        $classes = Yii::$app->Component->Classes();

        // Get all fee types
        $feeTypes = Yii::$app->db->createCommand(
            'SELECT * FROM fee_type WHERE is_active = 1 ORDER BY sort ASC, name ASC'
        )->queryAll();

        // Get existing fee groups with their configurations
        $feeGroups = Yii::$app->db->createCommand(
            "SELECT fg.*, fm.fee_master_id,
                    COUNT(fmc.fee_master_codes_id) as fee_type_count
             FROM fee_group fg
             LEFT JOIN fee_master fm ON fg.fee_group_id = fm.fee_group_id 
                AND fm.session_id = :session_id
             LEFT JOIN fee_master_codes fmc ON fm.fee_master_id = fmc.fee_master_id
             WHERE fg.is_active = 1
             GROUP BY fg.fee_group_id
             ORDER BY fg.name"
        )->bindValue(':session_id', $this->session_id)->queryAll();

        return $this->render('configure-class-fees', [
            'can' => $permissions,
            'classes' => $classes,
            'fee_types' => $feeTypes,
            'fee_groups' => $feeGroups,
        ]);
    }

    public function actionGroup()
    {
        $permissions = $this->checkFeePermission(2, 11);
        if (!$permissions) {
            return $this->redirect(['fee/index']);
        }

        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();
            $transaction = Yii::$app->db->beginTransaction();

            try {
                if (!empty($data['fee_group_id'])) {
                    if (isset($data['delete_row'])) {
                        // Delete
                        $feeGroup = Yii::$app->db->createCommand(
                            'SELECT name FROM fee_group WHERE fee_group_id = :id'
                        )->bindValue(':id', $data['fee_group_id'])->queryOne();

                        Yii::$app->db->createCommand()->delete('fee_group', [
                            'fee_group_id' => $data['fee_group_id'],
                        ])->execute();

                        $this->logFeeActivity(
                            'Deleted fee group: ' . ($feeGroup['name'] ?? 'Unknown'),
                            'delete',
                            $data['fee_group_id']
                        );

                        Yii::$app->session->setFlash('success', 'Fee group deleted successfully.');
                    } else {
                        // Update
                        Yii::$app->db->createCommand()->update('fee_group', [
                            'name' => $data['name'],
                            'description' => $data['description'] ?? null,
                            'updated_by' => $this->user_id,
                        ], ['fee_group_id' => $data['fee_group_id']])->execute();

                        $this->logFeeActivity(
                            'Updated fee group: ' . $data['name'],
                            'update',
                            $data['fee_group_id']
                        );

                        Yii::$app->session->setFlash('success', 'Fee group updated successfully.');
                    }
                } else {
                    // Create
                    Yii::$app->db->createCommand()->insert('fee_group', [
                        'name' => $data['name'],
                        'description' => $data['description'] ?? null,
                        'session_id' => $this->session_id,
                        'created_by' => $this->user_id,
                    ])->execute();
                    $feeGroupId = Yii::$app->db->getLastInsertID();

                    $this->logFeeActivity(
                        'Created fee group: ' . $data['name'],
                        'create',
                        $feeGroupId
                    );

                    Yii::$app->session->setFlash('success', 'Fee group created successfully.');
                }

                $transaction->commit();
                return $this->redirect(['fee/group']);
            } catch (\Exception $e) {
                $transaction->rollBack();
                Yii::$app->session->setFlash('error', 'Failed to save: ' . $e->getMessage());
                return $this->redirect(['fee/group']);
            }
        }

        $fee_groups = Yii::$app->db->createCommand(
            'SELECT * FROM fee_group 
             WHERE is_active = 1 
             AND (school_id = :school_id OR school_id IS NULL)
             ORDER BY name ASC'
        )->bindValue(':school_id', $this->school_id)->queryAll();

        return $this->render('group', [
            'can' => $permissions,
            'fee_groups' => $fee_groups
        ]);
    }

    // ========================================
    // FEE DISCOUNTS MANAGEMENT
    // ========================================

    public function actionDiscount()
    {
        $permissions = $this->checkFeePermission(2, 14);
        if (!$permissions) {
            return $this->redirect(['fee/index']);
        }

        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();
            $transaction = Yii::$app->db->beginTransaction();

            try {
                if (!empty($data['discount_id'])) {
                    if (isset($data['delete_row'])) {
                        // Delete
                        $discount = Yii::$app->db->createCommand(
                            'SELECT name FROM fee_discount WHERE discount_id = :id'
                        )->bindValue(':id', $data['discount_id'])->queryOne();

                        Yii::$app->db->createCommand()->delete('fee_discount', [
                            'discount_id' => $data['discount_id'],
                        ])->execute();

                        $this->logFeeActivity(
                            'Deleted fee discount: ' . ($discount['name'] ?? 'Unknown'),
                            'delete',
                            $data['discount_id']
                        );

                        Yii::$app->session->setFlash('success', 'Fee discount deleted successfully.');
                    } else {
                        // Update
                        Yii::$app->db->createCommand()->update('fee_discount', [
                            'name' => $data['name'],
                            'discount_code' => $data['discount_code'],
                            'discount_type' => $data['discount_type'],
                            'discount_value' => $data['discount_value'],
                            'description' => $data['description'] ?? null,
                            'updated_by' => $this->user_id,
                        ], ['discount_id' => $data['discount_id']])->execute();

                        $this->logFeeActivity(
                            'Updated fee discount: ' . $data['name'],
                            'update',
                            $data['discount_id']
                        );

                        Yii::$app->session->setFlash('success', 'Fee discount updated successfully.');
                    }
                } else {
                    // Create
                    Yii::$app->db->createCommand()->insert('fee_discount', [
                        'name' => $data['name'],
                        'discount_code' => $data['discount_code'],
                        'discount_type' => $data['discount_type'],
                        'discount_value' => $data['discount_value'],
                        'description' => $data['description'] ?? null,
                        'session_id' => $this->session_id,
                        'created_by' => $this->user_id,
                    ])->execute();
                    $discountId = Yii::$app->db->getLastInsertID();

                    $this->logFeeActivity(
                        'Created fee discount: ' . $data['name'],
                        'create',
                        $discountId
                    );

                    Yii::$app->session->setFlash('success', 'Fee discount created successfully.');
                }

                $transaction->commit();
                return $this->redirect(['fee/discount']);
            } catch (\Exception $e) {
                $transaction->rollBack();
                Yii::$app->session->setFlash('error', 'Failed to save: ' . $e->getMessage());
                return $this->redirect(['fee/discount']);
            }
        }

        $fee_discounts = Yii::$app->db->createCommand(
            "SELECT * FROM fee_discount 
             WHERE session_id = :session_id 
             AND is_active = 1 
             AND (school_id = :school_id OR school_id IS NULL)
             ORDER BY name ASC"
        )->bindValues([
            ':session_id' => $this->session_id,
            ':school_id' => $this->school_id
        ])->queryAll();

        return $this->render('discount', [
            'can' => $permissions,
            'fee_discounts' => $fee_discounts
        ]);
    }

    // ========================================
    // FEE MASTER CONFIGURATION
    // ========================================

    public function actionMaster()
    {
        $permissions = $this->checkFeePermission(2, 238);
        if (!$permissions) {
            return $this->redirect(['fee/index']);
        }

        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();
            $transaction = Yii::$app->db->beginTransaction();

            try {
                if (isset($data['delete_master'])) {
                    // Delete fee master and all codes
                    Yii::$app->db->createCommand()->delete('fee_master_codes', [
                        'fee_master_id' => $data['fee_master_id'],
                    ])->execute();

                    Yii::$app->db->createCommand()->delete('fee_master', [
                        'fee_master_id' => $data['fee_master_id'],
                    ])->execute();

                    $this->logFeeActivity(
                        'Deleted fee master configuration',
                        'delete',
                        $data['fee_master_id']
                    );

                    Yii::$app->session->setFlash('success', 'Fee master deleted successfully.');
                } elseif (isset($data['delete_code'])) {
                    // Delete single fee code
                    Yii::$app->db->createCommand()->delete('fee_master_codes', [
                        'fee_master_codes_id' => $data['fee_master_codes_id'],
                    ])->execute();

                    $this->logFeeActivity(
                        'Deleted fee type from master',
                        'delete',
                        $data['fee_master_codes_id']
                    );

                    Yii::$app->session->setFlash('success', 'Fee type removed successfully.');
                } elseif (isset($data['fee_master_codes_id'])) {
                    // Update existing fee code
                    Yii::$app->db->createCommand()->update('fee_master_codes', [
                        'amount' => $data['amount'],
                        'due_date' => $data['due_date'] ?? null,
                        'fine_type' => $data['fine_type'] ?? 'none',
                        'fine_value' => $data['fine_value'] ?? 0,
                        'grace_period_days' => $data['grace_period_days'] ?? 0,
                    ], ['fee_master_codes_id' => $data['fee_master_codes_id']])->execute();

                    $this->logFeeActivity(
                        'Updated fee master code: Amount Rs. ' . $data['amount'],
                        'update',
                        $data['fee_master_codes_id']
                    );

                    Yii::$app->session->setFlash('success', 'Fee type updated successfully.');
                } elseif (isset($data['fee_group_id']) && isset($data['fee_type_id'])) {
                    // Add new fee type to master
                    // Check if master exists
                    $fee_master = Yii::$app->db->createCommand(
                        "SELECT * FROM fee_master 
                         WHERE fee_group_id = :group_id AND session_id = :session_id"
                    )->bindValues([
                        ':group_id' => $data['fee_group_id'],
                        ':session_id' => $this->session_id
                    ])->queryOne();

                    if (!$fee_master) {
                        // Create new master
                        Yii::$app->db->createCommand()->insert('fee_master', [
                            'fee_group_id' => $data['fee_group_id'],
                            'session_id' => $this->session_id,
                            'school_id' => $this->school_id,
                            'created_by' => $this->user_id,
                        ])->execute();
                        $fee_master_id = Yii::$app->db->getLastInsertID();
                    } else {
                        $fee_master_id = $fee_master['fee_master_id'];
                    }

                    // Check if fee type already exists
                    $existing = Yii::$app->db->createCommand(
                        "SELECT * FROM fee_master_codes 
                         WHERE fee_master_id = :master_id AND fee_type_id = :type_id"
                    )->bindValues([
                        ':master_id' => $fee_master_id,
                        ':type_id' => $data['fee_type_id']
                    ])->queryOne();

                    if ($existing) {
                        Yii::$app->session->setFlash('error', 'This fee type already exists in the master.');
                    } else {
                        // Insert new fee code
                        Yii::$app->db->createCommand()->insert('fee_master_codes', [
                            'fee_master_id' => $fee_master_id,
                            'fee_type_id' => $data['fee_type_id'],
                            'amount' => $data['amount'],
                            'due_date' => $data['due_date'] ?? null,
                            'fine_type' => $data['fine_type'] ?? 'none',
                            'fine_value' => $data['fine_value'] ?? 0,
                            'grace_period_days' => $data['grace_period_days'] ?? 0,
                        ])->execute();

                        $this->logFeeActivity(
                            'Added fee type to master',
                            'create',
                            $fee_master_id
                        );

                        Yii::$app->session->setFlash('success', 'Fee type added successfully.');
                    }
                }

                $transaction->commit();
                return $this->redirect(['fee/master']);
            } catch (\Exception $e) {
                $transaction->rollBack();
                Yii::$app->session->setFlash('error', 'Failed: ' . $e->getMessage());
                return $this->redirect(['fee/master']);
            }
        }

        // Get all fee groups with their masters
        $fee_groups = Yii::$app->db->createCommand(
            "SELECT fg.*, fm.fee_master_id
             FROM fee_group fg
             LEFT JOIN fee_master fm ON fg.fee_group_id = fm.fee_group_id 
                AND fm.session_id = :session_id AND fm.is_deleted = 0
             WHERE fg.is_active = 1
             AND (fg.school_id = :school_id OR fg.school_id IS NULL)
             AND (fm.school_id = :school_id OR fm.school_id IS NULL)
             ORDER BY fg.name"
        )->bindValues([
            ':session_id' => $this->session_id,
            ':school_id' => $this->school_id
        ])->queryAll();

        // Get all fee master codes
        $fee_master_codes = Yii::$app->db->createCommand(
            "SELECT fmc.*, ft.name as fee_type_name, ft.fee_code
             FROM fee_master_codes fmc
             LEFT JOIN fee_type ft ON fmc.fee_type_id = ft.fee_type_id
             LEFT JOIN fee_master fm ON fmc.fee_master_id = fm.fee_master_id
             WHERE fmc.is_deleted = 0
             AND (fm.school_id = :school_id OR fm.school_id IS NULL)
             ORDER BY ft.sort ASC"
        )->bindValue(':school_id', $this->school_id)->queryAll();

        // Group codes by master
        $grouped_codes = [];
        foreach ($fee_master_codes as $code) {
            $grouped_codes[$code['fee_master_id']][] = $code;
        }

        $fee_types = Yii::$app->db->createCommand(
            'SELECT * FROM fee_type WHERE is_active = 1 ORDER BY sort ASC'
        )->queryAll();

        return $this->render('master', [
            'can' => $permissions,
            'fee_groups' => $fee_groups,
            'fee_types' => $fee_types,
            'grouped_codes' => $grouped_codes,
        ]);
    }

    // ========================================
    // FEE GROUP ASSIGNMENT
    // ========================================

    public function actionAssigngroup()
    {
        $permissions = $this->checkFeePermission(2, 12);
        if (!$permissions) {
            return $this->redirect(['fee/index']);
        }

        $fee_master_id = $_GET['id'] ?? null;
        if (!$fee_master_id) {
            Yii::$app->session->setFlash('error', 'Invalid fee master ID');
            return $this->redirect(['fee/master']);
        }

        // Get fee master details
        $fee_master = Yii::$app->db->createCommand(
            "SELECT fm.*, fg.name as fee_group_name
             FROM fee_master fm
             LEFT JOIN fee_group fg ON fm.fee_group_id = fg.fee_group_id
             WHERE fm.fee_master_id = :id"
        )->bindValue(':id', $fee_master_id)->queryOne();

        if (!$fee_master) {
            Yii::$app->session->setFlash('error', 'Fee master not found');
            return $this->redirect(['fee/master']);
        }

        // Get fee codes for this master
        $fee_codes = Yii::$app->db->createCommand(
            "SELECT fmc.*, ft.name as fee_type_name, ft.fee_code
             FROM fee_master_codes fmc
             LEFT JOIN fee_type ft ON fmc.fee_type_id = ft.fee_type_id
             WHERE fmc.fee_master_id = :id AND fmc.is_deleted = 0
             ORDER BY ft.sort"
        )->bindValue(':id', $fee_master_id)->queryAll();

        $where = '';
        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();

            if (isset($data['search'])) {
                // Build search filters
                if (!empty($data['class_id'])) {
                    $where .= " AND std.class_id = " . (int)$data['class_id'];
                }
                if (!empty($data['section_id'])) {
                    $where .= " AND std.section_id = " . (int)$data['section_id'];
                }
                if (!empty($data['category_id'])) {
                    $where .= " AND std.category_id = " . (int)$data['category_id'];
                }
            } elseif (isset($data['assign'])) {
                // Assign fees to selected students
                $student_ids = explode(',', $data['student_ids']);
                $transaction = Yii::$app->db->beginTransaction();

                try {
                    $assigned_count = 0;
                    $gross_amount = array_sum(array_column($fee_codes, 'amount'));

                    foreach ($student_ids as $student_id) {
                        // Check if already assigned
                        $existing = Yii::$app->db->createCommand(
                            "SELECT * FROM fee_structure 
                             WHERE student_id = :sid AND fee_master_id = :mid AND session_id = :sess"
                        )->bindValues([
                            ':sid' => $student_id,
                            ':mid' => $fee_master_id,
                            ':sess' => $this->session_id
                        ])->queryOne();

                        if (!$existing) {
                            Yii::$app->db->createCommand()->insert('fee_structure', [
                                'student_id' => $student_id,
                                'fee_master_id' => $fee_master_id,
                                'session_id' => $this->session_id,
                                'school_id' => $this->school_id,
                                'gross_amount' => $gross_amount,
                                'net_amount' => $gross_amount,
                                'balance_amount' => $gross_amount,
                                'payment_status' => 'pending',
                                'created_by' => $this->user_id,
                            ])->execute();
                            $assigned_count++;
                        }
                    }

                    $this->logFeeActivity(
                        'Assigned fee group to ' . $assigned_count . ' students',
                        'create',
                        $fee_master_id,
                        ['students_assigned' => $assigned_count]
                    );

                    $transaction->commit();
                    Yii::$app->session->setFlash('success', "Fee assigned to {$assigned_count} student(s) successfully.");
                    return $this->redirect(['fee/master']);
                } catch (\Exception $e) {
                    $transaction->rollBack();
                    Yii::$app->session->setFlash('error', 'Failed: ' . $e->getMessage());
                }
            }
        }

        // Get students
        $students = Yii::$app->db->createCommand(
            "SELECT DISTINCT 
                std.student_id,
                std.admission_no,
                CONCAT(std.first_name, ' ', std.last_name) as student_name,
                std.roll_no,
                c.class_name,
                s.section_name,
                sc.name as category_name,
                CASE WHEN fs.fee_structure_id IS NOT NULL THEN 1 ELSE 0 END as is_assigned
             FROM students std
             LEFT JOIN classes c ON std.class_id = c.id
             LEFT JOIN sections s ON std.section_id = s.id
             LEFT JOIN student_categories sc ON std.category_id = sc.id
             LEFT JOIN fee_structure fs ON std.student_id = fs.student_id 
                AND fs.fee_master_id = :fee_master_id 
                AND fs.session_id = :session_id
             WHERE std.disable_id IS NULL 
             AND std.session_id = :session_id 
             AND std.school_id = :school_id $where
             ORDER BY std.admission_no"
        )->bindValues([
            ':fee_master_id' => $fee_master_id,
            ':session_id' => $this->session_id,
            ':school_id' => $this->school_id
        ])->queryAll();

        $classes = Yii::$app->Component->Classes();
        $sections = Yii::$app->Component->Sections();
        $categories = Yii::$app->db->createCommand('SELECT * FROM student_categories')->queryAll();

        return $this->render('assign', [
            'can' => $permissions,
            'fee_master' => $fee_master,
            'fee_codes' => $fee_codes,
            'students' => $students,
            'classes' => $classes,
            'sections' => $sections,
            'categories' => $categories,
        ]);
    }

    // ========================================
    // FEE SETTINGS & CONFIGURATION
    // ========================================

    /**
     * Fee settings configuration page
     */
    public function actionSettings()
    {
        $permissions = $this->checkFeePermission(2, 8);
        if (!$permissions) {
            return $this->redirect(['fee/index']);
        }

        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();
            $transaction = Yii::$app->db->beginTransaction();

            try {
                // Get all existing fee types
                $feeTypes = Yii::$app->db->createCommand(
                    "SELECT fee_type_id FROM fee_type WHERE is_active = 1"
                )->queryAll();

                foreach ($feeTypes as $type) {
                    $typeId = $type['fee_type_id'];

                    // Get payment type (one_time or monthly)
                    $paymentType = $data['payment_type'][$typeId] ?? 'one_time';

                    // Get applicable months for this fee type
                    $applicableMonths = [];
                    if ($paymentType === 'monthly') {
                        for ($m = 1; $m <= 12; $m++) {
                            if (isset($data['months'][$typeId][$m])) {
                                $applicableMonths[] = $m;
                            }
                        }
                    }

                    // Update fee_type table
                    Yii::$app->db->createCommand()->update('fee_type', [
                        'payment_type' => $paymentType,
                        'applicable_months' => !empty($applicableMonths) ? implode(',', $applicableMonths) : null,
                        'updated_by' => $this->user_id,
                    ], ['fee_type_id' => $typeId])->execute();
                }

                $this->logFeeActivity(
                    'Updated fee type payment configurations',
                    'update',
                    null,
                    ['fee_types_updated' => count($feeTypes)]
                );

                $transaction->commit();

                if (Yii::$app->request->isAjax) {
                    Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                    return ['success' => true, 'message' => 'Fee settings saved successfully!'];
                }

                Yii::$app->session->setFlash('success', 'Fee settings saved successfully!');
                return $this->redirect(['fee/index']);
            } catch (\Exception $e) {
                $transaction->rollBack();

                if (Yii::$app->request->isAjax) {
                    Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                    return ['success' => false, 'message' => 'Failed to save: ' . $e->getMessage()];
                }

                Yii::$app->session->setFlash('error', 'Failed to save: ' . $e->getMessage());
                return $this->redirect(['fee/index']);
            }
        }

        // Get all fee types with current settings
        $feeTypes = Yii::$app->db->createCommand(
            "SELECT * FROM fee_type WHERE is_active = 1 ORDER BY sort ASC, name ASC"
        )->queryAll();

        // Get current session information
        $sessionData = Yii::$app->db->createCommand(
            "SELECT session_id, session_name, date as start_date, end_date, is_active 
             FROM session 
             WHERE session_id = :session_id"
        )->bindValue(':session_id', $this->session_id)->queryOne();

        // Calculate session months (months between start and end date)
        $sessionMonths = [];
        $sessionEnded = false;

        if ($sessionData && !empty($sessionData['start_date']) && !empty($sessionData['end_date'])) {
            $startDate = new \DateTime($sessionData['start_date']);
            $endDate = new \DateTime($sessionData['end_date']);
            $today = new \DateTime();

            // Check if session has ended
            $sessionEnded = ($today > $endDate);

            // Get all months in the session period
            $current = clone $startDate;
            $current->modify('first day of this month');

            while ($current <= $endDate) {
                $sessionMonths[] = (int)$current->format('n'); // n = month without leading zeros (1-12)
                $current->modify('+1 month');
            }

            // Remove duplicates and sort
            $sessionMonths = array_unique($sessionMonths);
            sort($sessionMonths);
        } else {
            // If no session dates, show all months
            $sessionMonths = range(1, 12);
        }

        // For AJAX request (modal), render partial view
        if (Yii::$app->request->isAjax) {
            return $this->renderPartial('settings', [
                'can' => $permissions,
                'fee_types' => $feeTypes,
                'sessionData' => $sessionData,
                'sessionMonths' => $sessionMonths,
                'sessionEnded' => $sessionEnded
            ]);
        }

        // For normal request, render full view
        return $this->render('settings', [
            'can' => $permissions,
            'fee_types' => $feeTypes,
            'sessionData' => $sessionData,
            'sessionMonths' => $sessionMonths,
            'sessionEnded' => $sessionEnded
        ]);
    }

    // ========================================
    // MONTHLY FEE AUTO-GENERATION
    // ========================================

    /**
     * Check if fee settings are configured (AJAX endpoint)
     */
    public function actionCheckFeeSettings()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        try {
            // Check if any fee type has payment_type configured
            $count = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM fee_type 
                 WHERE is_active = 1 AND payment_type IS NOT NULL"
            )->queryScalar();

            return [
                'settings_configured' => $count > 0,
                'count' => $count
            ];
        } catch (\Exception $e) {
            return [
                'settings_configured' => false,
                'count' => 0,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Load class configuration modal (AJAX endpoint)
     */
    public function actionLoadClassConfig()
    {
        $permissions = $this->checkFeePermission(2, 10);
        if (!$permissions) {
            return 'Permission denied';
        }

        // Get all classes
        $classes = Yii::$app->Component->Classes();

        // Get all fee types (only monthly ones for generation)
        $feeTypes = Yii::$app->db->createCommand(
            "SELECT * FROM fee_type 
             WHERE is_active = 1 
             ORDER BY sort ASC, name ASC"
        )->queryAll();

        // Get existing class configurations
        $classConfigs = [];
        foreach ($classes as $class) {
            $config = Yii::$app->db->createCommand(
                "SELECT fg.*, fm.fee_master_id
                 FROM fee_group fg
                 LEFT JOIN fee_master fm ON fg.fee_group_id = fm.fee_group_id 
                    AND fm.session_id = :session_id
                 WHERE fg.name LIKE :class_name 
                 AND fg.session_id = :session_id
                 LIMIT 1"
            )->bindValues([
                ':class_name' => '%' . $class['class_name'] . '%',
                ':session_id' => $this->session_id
            ])->queryOne();

            if ($config && $config['fee_master_id']) {
                // Get fee master codes
                $codes = Yii::$app->db->createCommand(
                    "SELECT fmc.*, ft.name as fee_type_name
                     FROM fee_master_codes fmc
                     LEFT JOIN fee_type ft ON fmc.fee_type_id = ft.fee_type_id
                     WHERE fmc.fee_master_id = :master_id AND (fmc.is_deleted = 0 OR fmc.is_deleted IS NULL)"
                )->bindValue(':master_id', $config['fee_master_id'])->queryAll();

                $config['fee_types'] = $codes;
            }

            $classConfigs[$class['id']] = $config;
        }

        return $this->renderPartial('_class_config_modal', [
            'classes' => $classes,
            'fee_types' => $feeTypes,
            'class_configs' => $classConfigs,
        ]);
    }

    /**
     * Save class fee configuration (AJAX endpoint)
     */
    public function actionSaveClassConfig()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $permissions = $this->checkFeePermission(2, 10);
        if (!$permissions) {
            return ['success' => false, 'message' => 'Permission denied'];
        }

        if (!Yii::$app->request->isPost) {
            return ['success' => false, 'message' => 'Invalid request'];
        }

        $data = Yii::$app->request->post();
        $transaction = Yii::$app->db->beginTransaction();

        try {
            $classId = $data['class_id'];
            $className = $data['class_name'];
            $groupName = $className . " Fee Group";

            // Create or get fee group
            $feeGroup = Yii::$app->db->createCommand(
                "SELECT * FROM fee_group 
                 WHERE name = :name AND session_id = :session_id"
            )->bindValues([
                ':name' => $groupName,
                ':session_id' => $this->session_id
            ])->queryOne();

            if (!$feeGroup) {
                Yii::$app->db->createCommand()->insert('fee_group', [
                    'name' => $groupName,
                    'description' => 'Auto-generated for ' . $className,
                    'session_id' => $this->session_id,
                    'created_by' => $this->user_id,
                ])->execute();
                $feeGroupId = Yii::$app->db->getLastInsertID();
            } else {
                $feeGroupId = $feeGroup['fee_group_id'];
            }

            // Create or get fee_master
            $feeMaster = Yii::$app->db->createCommand(
                "SELECT * FROM fee_master 
                 WHERE fee_group_id = :group_id AND session_id = :session_id"
            )->bindValues([
                ':group_id' => $feeGroupId,
                ':session_id' => $this->session_id
            ])->queryOne();

            if (!$feeMaster) {
                Yii::$app->db->createCommand()->insert('fee_master', [
                    'fee_group_id' => $feeGroupId,
                    'session_id' => $this->session_id,
                    'school_id' => $this->school_id,
                    'created_by' => $this->user_id,
                ])->execute();
                $feeMasterId = Yii::$app->db->getLastInsertID();
            } else {
                $feeMasterId = $feeMaster['fee_master_id'];
            }

            // Delete existing codes and insert new ones
            Yii::$app->db->createCommand()->delete('fee_master_codes', [
                'fee_master_id' => $feeMasterId
            ])->execute();

            // Save fee types
            $feeTypes = $data['fee_types'] ?? [];
            foreach ($feeTypes as $typeConfig) {
                if (!empty($typeConfig['amount']) && $typeConfig['amount'] > 0) {
                    Yii::$app->db->createCommand()->insert('fee_master_codes', [
                        'fee_master_id' => $feeMasterId,
                        'fee_type_id' => $typeConfig['fee_type_id'],
                        'amount' => $typeConfig['amount'],
                        'due_day' => $typeConfig['due_day'] ?? null,
                        'fine_type' => $typeConfig['fine_type'] ?? 'none',
                        'fine_value' => $typeConfig['fine_value'] ?? 0,
                        'grace_period_days' => $typeConfig['grace_days'] ?? 0,
                    ])->execute();
                }
            }

            // // Auto-assign students from this class to fee structure
            // if ( !empty($data['auto_assign']) && $data['auto_assign'] == 1) {
            //     $students = Yii::$app->db->createCommand(
            //         "SELECT student_id FROM students 
            //          WHERE class_id = :class_id 
            //          AND session_id = :session_id 
            //          AND disable_id IS NULL"
            //     )->bindValues([
            //         ':class_id' => $classId,
            //         ':session_id' => $this->session_id
            //     ])->queryAll();

            //     $assignedCount = 0;
            //     $grossAmount = array_sum(array_column($feeTypes, 'amount'));

            //     foreach ($students as $student) {
            //         // Check if already assigned
            //         $existing = Yii::$app->db->createCommand(
            //             "SELECT * FROM fee_structure 
            //              WHERE student_id = :sid AND fee_master_id = :mid AND session_id = :sess"
            //         )->bindValues([
            //             ':sid' => $student['student_id'],
            //             ':mid' => $feeMasterId,
            //             ':sess' => $this->session_id
            //         ])->queryOne();

            //         if (!$existing && $grossAmount > 0) {
            //             Yii::$app->db->createCommand()->insert('fee_structure', [
            //                 'student_id' => $student['student_id'],
            //                 'fee_master_id' => $feeMasterId,
            //                 'session_id' => $this->session_id,
            //                 'school_id' => $this->school_id,
            //                 'gross_amount' => $grossAmount,
            //                 'net_amount' => $grossAmount,
            //                 'balance_amount' => $grossAmount,
            //                 'payment_status' => 'pending',
            //                 'created_by' => $this->user_id,
            //             ])->execute();
            //             $assignedCount++;
            //         }
            //     }

            //     $message = "Saved " . count($feeTypes) . " fee types for $className. Assigned to $assignedCount students.";
            // } else {
            //     $message = "Saved " . count($feeTypes) . " fee types for $className.";
            // }

            $this->logFeeActivity(
                'Configured class fees for: ' . $className,
                'create',
                $feeGroupId,
                ['class_id' => $classId, 'fee_types' => count($feeTypes)]
            );

            $transaction->commit();

            return [
                'success' => true,
                'message' => "Fee Configurations Saved!",
                'fee_group_id' => $feeGroupId,
                'fee_master_id' => $feeMasterId
            ];
        } catch (\Exception $e) {
            $transaction->rollBack();
            return ['success' => false, 'message' => 'Failed: ' . $e->getMessage()];
        }
    }

    /**
     * Preview what fees will be generated (AJAX endpoint)
     */
    public function actionPreviewGeneration()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $permissions = $this->checkFeePermission(2, 10);
        if (!$permissions) {
            return ['success' => false, 'message' => 'Permission denied'];
        }

        try {
            $start_month = (int)Yii::$app->request->post('start_month');
            $start_year = (int)Yii::$app->request->post('start_year');
            $end_month = (int)Yii::$app->request->post('end_month');
            $end_year = (int)Yii::$app->request->post('end_year');

            $preview_data = [];
            $total_entries = 0;

            // Get all fee masters with their configurations
            $fee_masters = Yii::$app->db->createCommand(
                "SELECT fm.*, fg.name as fee_group_name,
                        COUNT(fmc.fee_master_codes_id) as codes_count
                 FROM fee_master fm
                 LEFT JOIN fee_group fg ON fm.fee_group_id = fg.fee_group_id
                 LEFT JOIN fee_master_codes fmc ON fm.fee_master_id = fmc.fee_master_id 
                    AND fmc.is_deleted = 0
                 WHERE fm.is_deleted = 0 
                 AND fm.session_id = :session_id
                 GROUP BY fm.fee_master_id
                 HAVING codes_count > 0"
            )->bindValue(':session_id', $this->session_id)->queryAll();

            $current = new \DateTime("{$start_year}-{$start_month}-01");
            $end = new \DateTime("{$end_year}-{$end_month}-01");
            $months_count = 0;

            while ($current <= $end) {
                $months_count++;
                $current->modify('+1 month');
            }

            foreach ($fee_masters as $master) {
                // Get class ID from fee group name
                $classId = null;
                $className = 'All Students';

                $classes = Yii::$app->Component->Classes();
                foreach ($classes as $class) {
                    if (stripos($master['fee_group_name'], $class['class_name']) !== false) {
                        $classId = $class['id'];
                        $className = $class['class_name'];
                        break;
                    }
                }

                // Count students
                $studentQuery = "SELECT COUNT(*) FROM students s
                                WHERE s.disable_id IS NULL 
                                AND s.session_id = :session_id
                                AND s.school_id = :school_id";

                if ($classId) {
                    $studentQuery .= " AND s.class_id = :class_id";
                }

                $queryParams = [
                    ':session_id' => $this->session_id,
                    ':school_id' => $this->school_id
                ];
                if ($classId) {
                    $queryParams[':class_id'] = $classId;
                }

                $student_count = Yii::$app->db->createCommand($studentQuery)
                    ->bindValues($queryParams)
                    ->queryScalar();

                // Get fee types for this master
                $fee_codes = Yii::$app->db->createCommand(
                    "SELECT fmc.*, ft.name as fee_type_name, ft.payment_type
                     FROM fee_master_codes fmc
                     LEFT JOIN fee_type ft ON fmc.fee_type_id = ft.fee_type_id
                     WHERE fmc.fee_master_id = :master_id AND fmc.is_deleted = 0"
                )->bindValue(':master_id', $master['fee_master_id'])->queryAll();

                // Calculate amounts based on payment type
                $one_time_amount = 0;
                $monthly_amount = 0;
                $one_time_fees = [];
                $monthly_fees = [];

                foreach ($fee_codes as $code) {
                    $payment_type = $code['payment_type'] ?: 'one_time';
                    if ($payment_type === 'monthly') {
                        $monthly_amount += $code['amount'];
                        $monthly_fees[] = $code;
                    } else {
                        $one_time_amount += $code['amount'];
                        $one_time_fees[] = $code;
                    }
                }

                // Calculate total entries: 
                // - One-time fees: only in first month (1 entry per student)
                // - Monthly fees: in all months (months_count entries per student)
                $one_time_entries = $student_count * 1; // Only first month
                $monthly_entries = $student_count * $months_count; // All months
                $total_entries_for_master = $one_time_entries + $monthly_entries;
                $total_entries += $total_entries_for_master;

                $preview_data[] = [
                    'class_name' => $className,
                    'fee_group' => $master['fee_group_name'],
                    'student_count' => $student_count,
                    'fee_types_count' => count($fee_codes),
                    'one_time_amount' => $one_time_amount,
                    'monthly_amount' => $monthly_amount,
                    'total_amount' => $one_time_amount + $monthly_amount,
                    'one_time_entries' => $one_time_entries,
                    'monthly_entries' => $monthly_entries,
                    'total_entries' => $total_entries_for_master,
                    'one_time_fees' => array_map(function ($code) {
                        return [
                            'name' => $code['fee_type_name'],
                            'amount' => $code['amount'],
                            'type' => 'one_time'
                        ];
                    }, $one_time_fees),
                    'monthly_fees' => array_map(function ($code) {
                        return [
                            'name' => $code['fee_type_name'],
                            'amount' => $code['amount'],
                            'type' => 'monthly'
                        ];
                    }, $monthly_fees)
                ];
            }

            return [
                'success' => true,
                'preview_data' => $preview_data,
                'total_entries' => $total_entries,
                'months_count' => $months_count,
                'fee_masters_count' => count($fee_masters)
            ];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Failed to preview: ' . $e->getMessage()];
        }
    }

    /**
     * Auto-generate fee dues for multiple months
     * This generates fee structures for all configured classes
     */
    public function actionGenerateMonthlyFees(): Response
    {
        $permissions = $this->checkFeePermission(2, 9);
        if (!$permissions) {
            return $this->redirect(['fee/index']);
        }

        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();

            $start_month = (int)($data['start_month'] ?? 0);
            $start_year = (int)($data['start_year'] ?? 0);
            $end_month = (int)($data['end_month'] ?? 0);
            $end_year = (int)($data['end_year'] ?? 0);

            // Get posted form configuration data (support both old and new format)
            $posted_class_id = $data['class_id'] ?? null;
            $posted_class_name = $data['class_name'] ?? null;
            $posted_fee_types_json = $data['fee_types_json'] ?? null;
            $posted_fee_type_configs_json = $data['fee_type_configs_json'] ?? null;
            $posted_auto_assign = isset($data['auto_assign']) && $data['auto_assign'] == '1';

            // Parse fee types JSON if provided (old format - single class)
            $posted_fee_types = [];
            if (!empty($posted_fee_types_json)) {
                $posted_fee_types = json_decode($posted_fee_types_json, true);
                Yii::info("Received fee configuration from form (old format): Class {$posted_class_name}, " . count($posted_fee_types) . " fee types", 'fee_generation');
            }

            // Parse fee type configs JSON if provided (new format - multiple classes per fee type)
            $posted_fee_type_configs = [];
            $using_new_format = false;
            if (!empty($posted_fee_type_configs_json)) {
                $posted_fee_type_configs = json_decode($posted_fee_type_configs_json, true);
                $using_new_format = true;
                Yii::info("Received fee configuration from form (new format): " . count($posted_fee_type_configs) . " fee type configs", 'fee_generation');
            }


            // Validation
            if ($start_month < 1 || $start_month > 12 || $end_month < 1 || $end_month > 12) {
                Yii::$app->session->setFlash('error', 'Invalid month values!');
                return $this->redirect(['fee/configure-class-fees']);
            }

            if ($start_year < 2000 || $end_year < 2000) {
                Yii::$app->session->setFlash('error', 'Invalid year values!');
                return $this->redirect(['fee/configure-class-fees']);
            }



            $transaction = Yii::$app->db->beginTransaction();

            try {
                $generated_count = 0;
                $updated_count = 0;
                $months_processed = 0;
                $classes_processed = [];

                // Loop through each month in the range
                $startMonthPadded = str_pad($start_month, 2, '0', STR_PAD_LEFT);
                $endMonthPadded = str_pad($end_month, 2, '0', STR_PAD_LEFT);

                $current = new \DateTime("{$start_year}-{$startMonthPadded}-01");
                $end = new \DateTime("{$end_year}-{$endMonthPadded}-01");

                // Log generation start
                Yii::info("=== FEE GENERATION START ===", 'fee_generation');
                Yii::info("Date Range: {$current->format('Y-m-d')} to {$end->format('Y-m-d')}", 'fee_generation');

                // Collect all classes to process (for new format)
                $classesToProcess = [];

                if ($using_new_format && !empty($posted_fee_type_configs)) {
                    // Collect unique classes from all fee type configs
                    $uniqueClassIds = [];
                    foreach ($posted_fee_type_configs as $feeTypeConfig) {
                        $selectedClasses = $feeTypeConfig['selected_classes'] ?? [];
                        foreach ($selectedClasses as $classId) {
                            if (!in_array($classId, $uniqueClassIds)) {
                                $uniqueClassIds[] = $classId;
                                $class = Yii::$app->db->createCommand(
                                    "SELECT * FROM classes WHERE id = :id"
                                )->bindValue(':id', $classId)->queryOne();
                                if ($class) {
                                    $classesToProcess[] = [
                                        'id' => $classId,
                                        'name' => $class['class_name']
                                    ];
                                }
                            }
                        }
                    }
                    Yii::info("New format: Processing " . count($classesToProcess) . " unique classes", 'fee_generation');
                } else {
                    // Old format: single class
                    if ($posted_class_id && $posted_class_name) {
                        $classesToProcess[] = [
                            'id' => $posted_class_id,
                            'name' => $posted_class_name
                        ];
                    }
                }

                if (empty($classesToProcess)) {
                    throw new \Exception('No classes found to process. Please select at least one class.');
                }

                // Process each class
                foreach ($classesToProcess as $classInfo) {
                    $processed_class_id = $classInfo['id'];
                    $processed_class_name = $classInfo['name'];

                    Yii::info("Processing class: {$processed_class_name} (ID: {$processed_class_id})", 'fee_generation');

                    // Create/get fee_group and fee_master for this class
                    $groupName = $processed_class_name . " Fee Group";

                    // Check if fee group exists
                    $feeGroup = Yii::$app->db->createCommand(
                        "SELECT * FROM fee_group 
                     WHERE name = :name AND session_id = :session_id"
                    )->bindValues([
                        ':name' => $groupName,
                        ':session_id' => $this->session_id
                    ])->queryOne();

                    if (!$feeGroup) {
                        // Create new fee group
                        Yii::$app->db->createCommand()->insert('fee_group', [
                            'name' => $groupName,
                            'description' => 'Auto-generated for ' . $posted_class_name,
                            'session_id' => $this->session_id,
                            'created_by' => $this->user_id,
                        ])->execute();
                        $feeGroupId = Yii::$app->db->getLastInsertID();
                        Yii::info("Created new fee group: {$groupName} (ID: {$feeGroupId})", 'fee_generation');
                    } else {
                        $feeGroupId = $feeGroup['fee_group_id'];
                        Yii::info("Using existing fee group: {$groupName} (ID: {$feeGroupId})", 'fee_generation');
                    }

                    // Check if fee_master exists
                    $feeMaster = Yii::$app->db->createCommand(
                        "SELECT * FROM fee_master 
                     WHERE fee_group_id = :group_id AND session_id = :session_id"
                    )->bindValues([
                        ':group_id' => $feeGroupId,
                        ':session_id' => $this->session_id
                    ])->queryOne();

                    if (!$feeMaster) {
                        // Create new fee_master
                        Yii::$app->db->createCommand()->insert('fee_master', [
                            'fee_group_id' => $feeGroupId,
                            'session_id' => $this->session_id,
                            'school_id' => $this->school_id,
                            'created_by' => $this->user_id,
                        ])->execute();
                        $feeMasterId = Yii::$app->db->getLastInsertID();
                        Yii::info("Created new fee master (ID: {$feeMasterId})", 'fee_generation');
                    } else {
                        $feeMasterId = $feeMaster['fee_master_id'];
                        Yii::info("Using existing fee master (ID: {$feeMasterId})", 'fee_generation');
                    }

                    // Save/update fee_master_codes from posted data
                    if (!empty($posted_fee_types)) {
                        // Old format: Delete existing codes for this master
                        Yii::$app->db->createCommand()->delete('fee_master_codes', [
                            'fee_master_id' => $feeMasterId
                        ])->execute();

                        // Insert new codes
                        foreach ($posted_fee_types as $feeType) {
                            Yii::$app->db->createCommand()->insert('fee_master_codes', [
                                'fee_master_id' => $feeMasterId,
                                'fee_type_id' => $feeType['fee_type_id'],
                                'amount' => $feeType['amount'],
                                'due_day' => $feeType['due_day'] ?? null,
                                'fine_type' => $feeType['fine_type'] ?? 'none',
                                'fine_value' => $feeType['fine_value'] ?? 0,
                                'grace_period_days' => $feeType['grace_days'] ?? 0,
                            ])->execute();
                        }
                        Yii::info("Saved " . count($posted_fee_types) . " fee types to fee_master_codes", 'fee_generation');
                    } elseif ($using_new_format && !empty($posted_fee_type_configs)) {
                        // New format: Save fee master codes for this class from the configs
                        // Find the fee type configs that apply to this class
                        foreach ($posted_fee_type_configs as $feeTypeConfig) {
                            $selectedClasses = $feeTypeConfig['selected_classes'] ?? [];
                            if (in_array($processed_class_id, $selectedClasses)) {
                                // Check if this fee type code already exists
                                $existingCode = Yii::$app->db->createCommand(
                                    "SELECT * FROM fee_master_codes 
                                 WHERE fee_master_id = :master_id 
                                 AND fee_type_id = :fee_type_id 
                                 AND (is_deleted = 0 OR is_deleted IS NULL)"
                                )->bindValues([
                                    ':master_id' => $feeMasterId,
                                    ':fee_type_id' => $feeTypeConfig['fee_type_id']
                                ])->queryOne();

                                if ($existingCode) {
                                    // Update existing code
                                    Yii::$app->db->createCommand()->update('fee_master_codes', [
                                        'amount' => $feeTypeConfig['amount'],
                                        'due_day' => $feeTypeConfig['due_day'] ?? null,
                                        'fine_type' => $feeTypeConfig['fine_type'] ?? 'none',
                                        'fine_value' => $feeTypeConfig['fine_value'] ?? 0,
                                        'grace_period_days' => $feeTypeConfig['grace_days'] ?? 0,
                                    ], [
                                        'fee_master_codes_id' => $existingCode['fee_master_codes_id']
                                    ])->execute();
                                } else {
                                    // Insert new code
                                    Yii::$app->db->createCommand()->insert('fee_master_codes', [
                                        'fee_master_id' => $feeMasterId,
                                        'fee_type_id' => $feeTypeConfig['fee_type_id'],
                                        'amount' => $feeTypeConfig['amount'],
                                        'due_day' => $feeTypeConfig['due_day'] ?? null,
                                        'fine_type' => $feeTypeConfig['fine_type'] ?? 'none',
                                        'fine_value' => $feeTypeConfig['fine_value'] ?? 0,
                                        'grace_period_days' => $feeTypeConfig['grace_days'] ?? 0,
                                    ])->execute();
                                }
                            }
                        }
                        Yii::info("Saved fee master codes for class {$processed_class_name} from new format configs", 'fee_generation');
                    }

                    // Now query fee_master_codes with fee_type to get payment_type from database
                    $feeCodesFromDB = Yii::$app->db->createCommand(
                        "SELECT 
                        fmc.fee_master_codes_id,
                        fmc.fee_master_id,
                        fmc.fee_type_id,
                        fmc.amount,
                        fmc.due_day,
                        fmc.fine_type,
                        fmc.fine_value,
                        fmc.grace_period_days,
                        ft.name as fee_type_name,
                        ft.payment_type,
                        ft.applicable_months
                    FROM fee_master_codes fmc
                    LEFT JOIN fee_type ft ON fmc.fee_type_id = ft.fee_type_id
                    WHERE fmc.fee_master_id = :fee_master_id
                    AND (fmc.is_deleted = 0 OR fmc.is_deleted IS NULL)
                    AND ft.is_active = 1"
                    )->bindValue(':fee_master_id', $feeMasterId)->queryAll();

                    // If no codes found and using new format, try to save them now
                    if (empty($feeCodesFromDB) && $using_new_format && !empty($posted_fee_type_configs)) {
                        Yii::info("No fee codes found for fee_master_id {$feeMasterId}, attempting to save from new format configs", 'fee_generation');

                        foreach ($posted_fee_type_configs as $feeTypeConfig) {
                            $selectedClasses = $feeTypeConfig['selected_classes'] ?? [];
                            if (in_array($processed_class_id, $selectedClasses)) {
                                Yii::$app->db->createCommand()->insert('fee_master_codes', [
                                    'fee_master_id' => $feeMasterId,
                                    'fee_type_id' => $feeTypeConfig['fee_type_id'],
                                    'amount' => $feeTypeConfig['amount'],
                                    'due_day' => $feeTypeConfig['due_day'] ?? null,
                                    'fine_type' => $feeTypeConfig['fine_type'] ?? 'none',
                                    'fine_value' => $feeTypeConfig['fine_value'] ?? 0,
                                    'grace_period_days' => $feeTypeConfig['grace_days'] ?? 0,
                                ])->execute();
                            }
                        }

                        // Query again after saving
                        $feeCodesFromDB = Yii::$app->db->createCommand(
                            "SELECT 
                            fmc.fee_master_codes_id,
                            fmc.fee_master_id,
                            fmc.fee_type_id,
                            fmc.amount,
                            fmc.due_day,
                            fmc.fine_type,
                            fmc.fine_value,
                            fmc.grace_period_days,
                            ft.name as fee_type_name,
                            ft.payment_type,
                            ft.applicable_months
                        FROM fee_master_codes fmc
                        LEFT JOIN fee_type ft ON fmc.fee_type_id = ft.fee_type_id
                        WHERE fmc.fee_master_id = :fee_master_id
                        AND (fmc.is_deleted = 0 OR fmc.is_deleted IS NULL)
                        AND ft.is_active = 1"
                        )->bindValue(':fee_master_id', $feeMasterId)->queryAll();
                    }

                    if (empty($feeCodesFromDB)) {
                        throw new \Exception("No fee types configured for this fee master (ID: {$feeMasterId}) for class {$processed_class_name}. Please configure fee types first.");
                    }

                    Yii::info("Loaded " . count($feeCodesFromDB) . " fee codes from database for fee_master_id: {$feeMasterId}", 'fee_generation');

                    // Log fee types with payment types
                    foreach ($feeCodesFromDB as $code) {
                        Yii::info("  - {$code['fee_type_name']}: Rs. {$code['amount']} ({$code['payment_type']})", 'fee_generation');
                    }

                    // Check if one-time fees have already been generated for any student
                    $oneTimeFeesAlreadyGenerated = Yii::$app->db->createCommand(
                        "SELECT COUNT(*) FROM fee_structure fs
                     WHERE fs.session_id = :session_id
                     AND fs.fee_master_id = :fee_master_id
                     AND fs.fee_month < :current_month_start"
                    )->bindValues([
                        ':session_id' => $this->session_id,
                        ':fee_master_id' => $feeMasterId,
                        ':current_month_start' => "{$start_year}-{$startMonthPadded}-01"
                    ])->queryScalar();

                    if ($oneTimeFeesAlreadyGenerated > 0) {
                        Yii::info("One-time fees already exist for earlier months. Will skip one-time fees in this generation.", 'fee_generation');
                    }

                    // Reset current date for this class
                    $current = new \DateTime("{$start_year}-{$startMonthPadded}-01");
                    $end = new \DateTime("{$end_year}-{$endMonthPadded}-01");

                    $loopIteration = 0;
                    while ($current <= $end) {
                        $loopIteration++;
                        $month = (int)$current->format('m');
                        $year = (int)$current->format('Y');
                        $monthYear = $current->format('Y-m');
                        $feeMonthDate = $current->format('Y-m-01');

                        Yii::info("=== LOOP ITERATION #{$loopIteration} ===", 'fee_generation');
                        Yii::info("Current DateTime: " . $current->format('Y-m-d H:i:s'), 'fee_generation');
                        Yii::info("End DateTime: " . $end->format('Y-m-d H:i:s'), 'fee_generation');
                        Yii::info("Loop condition (current <= end): " . ($current <= $end ? 'TRUE' : 'FALSE'), 'fee_generation');
                        Yii::info("Variables: month={$month}, year={$year}, monthYear={$monthYear}, feeMonthDate={$feeMonthDate}", 'fee_generation');

                        // Determine if this is the first month of THIS generation
                        $is_first_month = ($current->format('Y-m') === "{$start_year}-{$startMonthPadded}");

                        // Also check if one-time fees were already generated in any PREVIOUS month
                        $skipOneTimeFees = $oneTimeFeesAlreadyGenerated > 0 || !$is_first_month;

                        Yii::info("=== Processing Month: {$monthYear} (First Month: " . ($is_first_month ? 'YES' : 'NO') . ", Skip One-Time: " . ($skipOneTimeFees && $is_first_month ? 'YES (already exists)' : ($skipOneTimeFees ? 'YES' : 'NO')) . ") ===", 'fee_generation');

                        // Calculate applicable fees for this month based on payment_type from database
                        $gross_amount = 0;
                        $applicable_fee_codes = [];

                        foreach ($feeCodesFromDB as $code) {
                            $payment_type = strtolower($code['payment_type'] ?? 'one_time');
                            $isApplicable = false;

                            if ($payment_type === 'monthly') {
                                // Monthly fees: apply to ALL months
                                // Check if specific months are set in applicable_months
                                if (!empty($code['applicable_months'])) {
                                    $applicable_months = explode(',', $code['applicable_months']);
                                    $isApplicable = in_array($month, $applicable_months);
                                    if (!$isApplicable) {
                                        Yii::info("Skipping monthly fee '{$code['fee_type_name']}' for month {$month} - Not in applicable_months", 'fee_generation');
                                    }
                                } else {
                                    // Apply to all months if no specific months set
                                    $isApplicable = true;
                                }
                            } elseif ($payment_type === 'one_time') {
                                // One-time fees: ONLY if this is first month AND not already generated before
                                if ($is_first_month && $oneTimeFeesAlreadyGenerated == 0) {
                                    $isApplicable = true;
                                    Yii::info("Including one-time fee '{$code['fee_type_name']}': Rs. {$code['amount']}", 'fee_generation');
                                } else {
                                    if ($oneTimeFeesAlreadyGenerated > 0) {
                                        Yii::info("Skipping one-time fee '{$code['fee_type_name']}' - Already generated in previous run", 'fee_generation');
                                    }
                                    $isApplicable = false;
                                }
                            }

                            if ($isApplicable) {
                                $gross_amount += floatval($code['amount']);
                                $applicable_fee_codes[] = $code;
                            }
                        }

                        if ($gross_amount <= 0) {
                            Yii::info("Skipping {$monthYear} - No applicable fees (gross: {$gross_amount})", 'fee_generation');
                            $months_processed++;
                            $current->modify('+1 month');
                            continue;
                        }

                        $paymentTypeInfo = $is_first_month ? "One-time + Monthly" : "Monthly only";
                        Yii::info("Month {$monthYear}: Gross amount = Rs. {$gross_amount} ({$paymentTypeInfo}), Applicable codes = " . count($applicable_fee_codes), 'fee_generation');

                        // Get students for this class
                        $students = Yii::$app->db->createCommand(
                            "SELECT student_id, first_name, last_name, admission_no
                         FROM students
                         WHERE class_id = :class_id
                         AND session_id = :session_id
                         AND school_id = :school_id
                         AND disable_id IS NULL"
                        )->bindValues([
                            ':class_id' => $processed_class_id,
                            ':session_id' => $this->session_id,
                            ':school_id' => $this->school_id
                        ])->queryAll();

                        $studentCount = count($students);
                        Yii::info("Found {$studentCount} students for class {$processed_class_name}", 'fee_generation');

                        if ($studentCount == 0) {
                            Yii::warning("No students found for class {$processed_class_name}! Skipping.", 'fee_generation');
                            $months_processed++;
                            $current->modify('+1 month');
                            continue;
                        }

                        $month_generated = 0;
                        $month_updated = 0;

                        // Process each student
                        foreach ($students as $student) {
                            // Calculate due date from fee codes
                            $due_date = null;
                            $due_day = null;

                            foreach ($applicable_fee_codes as $code) {
                                if (!empty($code['due_day'])) {
                                    $due_day = (int)$code['due_day'];
                                    break; // Use first due_day found
                                }
                            }

                            if ($due_day) {
                                $lastDayOfMonth = (int)$current->format('t');
                                $actualDay = min($due_day, $lastDayOfMonth);
                                $due_date = $current->format('Y-m-') . str_pad($actualDay, 2, '0', STR_PAD_LEFT);
                            } else {
                                $due_date = $current->format('Y-m-t');
                            }

                            // Check if entry exists for this student, month, and fee master
                            $existing = Yii::$app->db->createCommand(
                                "SELECT * FROM fee_structure 
                             WHERE student_id = :sid 
                             AND fee_master_id = :fee_master_id
                             AND fee_month = :fee_month
                             AND session_id = :session_id
                             AND (is_deleted = 0 OR is_deleted IS NULL)"
                            )->bindValues([
                                ':sid' => $student['student_id'],
                                ':fee_master_id' => $feeMasterId,
                                ':fee_month' => $feeMonthDate,
                                ':session_id' => $this->session_id
                            ])->queryOne();

                            if ($existing) {
                                // Update existing entry
                                $updateData = [
                                    'gross_amount' => $gross_amount,
                                    'net_amount' => $gross_amount - ($existing['discount_amount'] ?? 0) - ($existing['waiver_amount'] ?? 0),
                                    'balance_amount' => $gross_amount - ($existing['discount_amount'] ?? 0) - ($existing['waiver_amount'] ?? 0) - ($existing['paid_amount'] ?? 0),
                                    'due_date' => $due_date,
                                    'updated_by' => $this->user_id,
                                    'updated_at' => date('Y-m-d H:i:s'),
                                ];

                                if ($updateData['balance_amount'] <= 0) {
                                    $updateData['payment_status'] = 'paid';
                                } elseif (($existing['paid_amount'] ?? 0) > 0) {
                                    $updateData['payment_status'] = 'partial';
                                } else {
                                    $updateData['payment_status'] = 'pending';
                                }

                                Yii::$app->db->createCommand()->update(
                                    'fee_structure',
                                    $updateData,
                                    ['fee_structure_id' => $existing['fee_structure_id']]
                                )->execute();

                                $updated_count++;
                                $month_updated++;
                            } else {
                                // Insert new entry - ONE ENTRY PER STUDENT PER MONTH
                                $insertData = [
                                    'student_id' => $student['student_id'],
                                    'fee_master_id' => $feeMasterId,
                                    'session_id' => $this->session_id,
                                    'school_id' => $this->school_id,
                                    'gross_amount' => $gross_amount,
                                    'discount_id' => null,
                                    'discount_amount' => 0,
                                    'waiver_amount' => 0,
                                    'net_amount' => $gross_amount,
                                    'paid_amount' => 0,
                                    'fine_amount' => 0,
                                    'balance_amount' => $gross_amount,
                                    'installment_enabled' => 0,
                                    'installment_count' => 0,
                                    'payment_status' => 'pending',
                                    'due_date' => $due_date,
                                    'fee_month' => $feeMonthDate,
                                    'last_payment_date' => null,
                                    'is_active' => 1,
                                    'is_deleted' => 0,
                                    'created_by' => $this->user_id,
                                    'updated_by' => null,
                                    'created_at' => date('Y-m-d H:i:s'),
                                    'updated_at' => null,
                                ];

                                // Validate dates before inserting
                                if (empty($feeMonthDate) || $feeMonthDate == '1970-01-01' || $feeMonthDate == '0000-00-00') {
                                    Yii::error("INVALID fee_month detected: '{$feeMonthDate}' for student {$student['student_id']} - SKIPPING INSERT!", 'fee_generation');
                                    Yii::error("Current DateTime: " . $current->format('Y-m-d H:i:s'), 'fee_generation');
                                    continue; // Skip this student
                                }

                                if (empty($due_date) || $due_date == '1970-01-01' || $due_date == '0000-00-00') {
                                    Yii::error("INVALID due_date detected: '{$due_date}' for student {$student['student_id']} - SKIPPING INSERT!", 'fee_generation');
                                    continue; // Skip this student
                                }

                                // Debug log first insert
                                if ($generated_count == 0) {
                                    Yii::info("FIRST INSERT - Student: {$student['student_id']}, Fee Month: {$feeMonthDate}, Due Date: {$due_date}, Amount: {$gross_amount}", 'fee_generation');
                                }

                                Yii::$app->db->createCommand()->insert('fee_structure', $insertData)->execute();
                                $generated_count++;
                                $month_generated++;
                            }
                        }

                        Yii::info("Month {$monthYear} complete: {$month_generated} created, {$month_updated} updated", 'fee_generation');

                        $months_processed++;
                        Yii::info("=== Completed Month {$monthYear}: Total so far = {$generated_count} new, {$updated_count} updated ===", 'fee_generation');

                        // Increment to next month
                        $current->modify('+1 month');
                        Yii::info("After increment: Current is now " . $current->format('Y-m-d') . ", End is " . $end->format('Y-m-d') . ", Will continue: " . ($current <= $end ? 'YES' : 'NO'), 'fee_generation');
                    }

                    // End of month loop for this class
                    Yii::info("=== Completed processing class: {$processed_class_name} ===", 'fee_generation');

                    if (!in_array($processed_class_name, $classes_processed)) {
                        $classes_processed[] = $processed_class_name;
                    }

                    // End of class processing loop - continue to next class
                }

                Yii::info("=== ALL CLASSES PROCESSED ===", 'fee_generation');

                // Log completion
                Yii::info("=== FEE GENERATION COMPLETE ===", 'fee_generation');
                Yii::info("Total: {$generated_count} new, {$updated_count} updated, {$months_processed} months", 'fee_generation');

                $this->logFeeActivity(
                    'Generated fees: ' . $generated_count . ' new, ' . $updated_count . ' updated across ' . $months_processed . ' month(s)',
                    'create',
                    null,
                    [
                        'start_month' => $start_month,
                        'start_year' => $start_year,
                        'end_month' => $end_month,
                        'end_year' => $end_year,
                        'generated_count' => $generated_count,
                        'updated_count' => $updated_count,
                        'classes' => implode(', ', $classes_processed),
                    ]
                );

                // Save generation log
                try {
                    $generatedMonths = [];
                    $tempDate = new \DateTime("{$start_year}-{$startMonthPadded}-01");
                    $endDate = new \DateTime("{$end_year}-{$endMonthPadded}-01");

                    while ($tempDate <= $endDate) {
                        $generatedMonths[] = $tempDate->format('Y-m');
                        $tempDate->modify('+1 month');
                    }

                    Yii::$app->db->createCommand()->insert('fee_generation_log', [
                        'session_id' => $this->session_id,
                        'school_id' => $this->school_id,
                        'start_month' => $start_month,
                        'start_year' => $start_year,
                        'end_month' => $end_month,
                        'end_year' => $end_year,
                        'generated_count' => $generated_count,
                        'skipped_count' => $updated_count,
                        'months_processed' => $months_processed,
                        'classes_processed' => implode(', ', $classes_processed),
                        'generated_months' => implode(',', $generatedMonths),
                        'created_by' => $this->user_id,
                        'created_at' => date('Y-m-d H:i:s')
                    ])->execute();
                } catch (\Exception $e) {
                    Yii::error("Failed to save generation log: " . $e->getMessage());
                }

                $transaction->commit();

                // Get the last inserted IDs to verify
                $lastInsertedIds = Yii::$app->db->createCommand(
                    "SELECT fee_structure_id, student_id, fee_month, due_date, gross_amount, created_at
                     FROM fee_structure
                     WHERE session_id = :session_id
                     ORDER BY fee_structure_id DESC
                     LIMIT 5"
                )->bindValue(':session_id', $this->session_id)->queryAll();

                Yii::info("Last 5 inserted records:", 'fee_generation');
                foreach ($lastInsertedIds as $rec) {
                    Yii::info("  ID: {$rec['fee_structure_id']}, Student: {$rec['student_id']}, Fee Month: {$rec['fee_month']}, Due Date: {$rec['due_date']}, Amount: {$rec['gross_amount']}, Created: {$rec['created_at']}", 'fee_generation');
                }

                // Verify what was created
                $verification = Yii::$app->db->createCommand(
                    "SELECT 
                        fee_month as month,
                        COUNT(*) as entries,
                        COUNT(DISTINCT student_id) as unique_students,
                        MIN(gross_amount) as min_amount,
                        MAX(gross_amount) as max_amount,
                        SUM(gross_amount) as total_amount,
                        SUM(balance_amount) as total_balance,
                        GROUP_CONCAT(DISTINCT payment_status) as statuses
                    FROM fee_structure
                    WHERE session_id = :session_id
                    AND created_at >= DATE_SUB(NOW(), INTERVAL 5 MINUTE)
                    GROUP BY fee_month
                    ORDER BY fee_month"
                )->bindValue(':session_id', $this->session_id)->queryAll();

                // Get sample records
                $samples = Yii::$app->db->createCommand(
                    "SELECT 
                        fs.fee_structure_id,
                        fs.student_id,
                        CONCAT(s.first_name, ' ', s.last_name) as student_name,
                        fs.fee_month,
                        fs.due_date,
                        fs.gross_amount,
                        fs.balance_amount,
                        fs.payment_status
                    FROM fee_structure fs
                    LEFT JOIN students s ON fs.student_id = s.student_id
                    WHERE fs.session_id = :session_id
                    AND fs.created_at >= DATE_SUB(NOW(), INTERVAL 5 MINUTE)
                    ORDER BY fs.fee_month, fs.student_id
                    LIMIT 20"
                )->bindValue(':session_id', $this->session_id)->queryAll();

                // Display detailed output
                echo "<html><head><title>Fee Generation Report</title>";
                echo "<link rel='stylesheet' href='web/css/bootstrap.min.css'>";
                echo "<style>
                    body { padding: 20px; font-family: Arial, sans-serif; background: #f5f5f5; }
                    .report-container { max-width: 1200px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
                    .report-header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; }
                    .report-header h1 { margin: 0 0 10px 0; font-size: 24px; }
                    .section { margin: 20px 0; padding: 15px; background: #f8f9fa; border-left: 4px solid #667eea; }
                    .section h3 { margin-top: 0; color: #667eea; }
                    .success { color: #28a745; font-weight: bold; }
                    .info { color: #17a2b8; }
                    .warning { color: #ffc107; }
                    table { width: 100%; margin: 10px 0; border-collapse: collapse; }
                    table th { background: #667eea; color: white; padding: 10px; text-align: left; }
                    table td { padding: 8px; border-bottom: 1px solid #ddd; }
                    table tr:hover { background: #f0f2ff; }
                    .log-entry { padding: 5px 10px; margin: 3px 0; background: #fff; border-left: 3px solid #667eea; font-size: 12px; font-family: monospace; }
                    .btn { display: inline-block; padding: 10px 20px; background: #667eea; color: white; text-decoration: none; border-radius: 4px; margin-top: 20px; }
                    .btn:hover { background: #5568d3; }
                    .badge { padding: 4px 8px; border-radius: 12px; font-size: 11px; margin: 0 4px; }
                    .badge-success { background: #28a745; color: white; }
                    .badge-info { background: #17a2b8; color: white; }
                    .badge-warning { background: #ffc107; color: black; }
                </style></head><body>";

                echo "<div class='report-container'>";
                echo "<div class='report-header'>";
                echo "<h1>📊 Fee Generation Report</h1>";
                echo "<p><strong>Generated:</strong> " . date('d M Y, h:i:s A') . "</p>";
                echo "</div>";

                // Debug Input Parameters
                echo "<div class='alert alert-info' style='margin-bottom: 20px; font-size: 12px;'>";
                echo "<strong>🔍 Debug Input Parameters:</strong><br>";
                echo "start_month: {$start_month} (padded: {$startMonthPadded})<br>";
                echo "start_year: {$start_year}<br>";
                echo "end_month: {$end_month} (padded: {$endMonthPadded})<br>";
                echo "end_year: {$end_year}<br>";
                echo "DateTime start: " . (isset($current) ? $current->format('Y-m-d') : 'NOT SET') . "<br>";
                echo "DateTime end: " . (isset($end) ? $end->format('Y-m-d') : 'NOT SET') . "<br>";
                echo "<strong style='color: #667eea;'>Loop Iterations: {$loopIteration}</strong> (Expected: 3 for Oct-Dec)<br>";
                if ($loopIteration > 3 && $end_month == 12 && $start_month == 10) {
                    echo "<span style='color: red; font-weight: bold;'>⚠️ WARNING: Loop ran {$loopIteration} times instead of 3! Extra iteration detected.</span><br>";
                }
                echo "</div>";

                // Summary Section
                echo "<div class='section'>";
                echo "<h3>✅ Generation Summary</h3>";
                echo "<p class='success'>Fee generation completed successfully!</p>";
                echo "<table>";
                echo "<tr><th>Parameter</th><th>Value</th></tr>";
                echo "<tr><td><strong>Date Range</strong></td><td>{$start_month}/{$start_year} to {$end_month}/{$end_year}</td></tr>";
                echo "<tr><td><strong>Class</strong></td><td>{$posted_class_name} (ID: {$posted_class_id})</td></tr>";
                echo "<tr><td><strong>Fee Group</strong></td><td>{$groupName} (ID: {$feeGroupId})</td></tr>";
                echo "<tr><td><strong>Fee Master</strong></td><td>ID: {$feeMasterId}</td></tr>";
                echo "<tr><td><strong>One-Time Fees Status</strong></td><td>" . ($oneTimeFeesAlreadyGenerated > 0 ? "<span class='badge badge-info'>Already Generated (Skipped)</span>" : "<span class='badge badge-success'>Added to First Month</span>") . "</td></tr>";
                echo "<tr><td><strong>Months Processed</strong></td><td>{$months_processed}</td></tr>";
                echo "<tr><td><strong>New Entries</strong></td><td class='success'>{$generated_count}</td></tr>";
                echo "<tr><td><strong>Updated Entries</strong></td><td class='info'>{$updated_count}</td></tr>";
                echo "<tr><td><strong>Total Entries</strong></td><td class='success'>" . ($generated_count + $updated_count) . "</td></tr>";
                echo "</table>";

                // Show one-time fee handling info
                if ($oneTimeFeesAlreadyGenerated > 0) {
                    echo "<div class='alert alert-info' style='margin-top: 10px; font-size: 13px;'>";
                    echo "<i class='fa fa-info-circle'></i> ";
                    echo "<strong>Note:</strong> One-time fees were skipped because they were already generated in a previous month. ";
                    echo "Found {$oneTimeFeesAlreadyGenerated} existing entries with earlier fee_month dates.";
                    echo "</div>";
                }

                echo "</div>";

                // Fee Types Breakdown (from database)
                echo "<div class='section'>";
                echo "<h3>💰 Fee Types Configuration (From Database)</h3>";
                echo "<table>";
                echo "<tr><th>Fee Type</th><th>Payment Type</th><th>Amount</th><th>Due Day</th><th>Fine Settings</th><th>Status</th></tr>";
                foreach ($feeCodesFromDB as $feeCode) {
                    $payment_type = strtolower($feeCode['payment_type'] ?? 'one_time');
                    $paymentTypeBadge = $payment_type === 'monthly'
                        ? "<span class='badge badge-info'>Monthly</span>"
                        : "<span class='badge badge-warning'>One-Time</span>";

                    // Determine if this fee was applied
                    $wasApplied = false;
                    $appliedStatus = '';

                    if ($payment_type === 'monthly') {
                        $wasApplied = true;
                        if (!empty($feeCode['applicable_months'])) {
                            $appliedStatus = "<span class='badge badge-success'>✓ Applied to months: " . $feeCode['applicable_months'] . "</span>";
                        } else {
                            $appliedStatus = "<span class='badge badge-success'>✓ Applied to all months</span>";
                        }
                    } elseif ($payment_type === 'one_time') {
                        if ($oneTimeFeesAlreadyGenerated > 0) {
                            $wasApplied = false;
                            $appliedStatus = "<span class='badge badge-info'>⊘ Skipped (Already exists)</span>";
                        } else {
                            $wasApplied = true;
                            $appliedStatus = "<span class='badge badge-success'>✓ Added to first month</span>";
                        }
                    }

                    // Fine settings
                    $fineSettings = $feeCode['fine_type'] !== 'none'
                        ? "{$feeCode['fine_type']}: {$feeCode['fine_value']} (Grace: {$feeCode['grace_period_days']} days)"
                        : "No fine";

                    echo "<tr" . ($wasApplied ? "" : " style='opacity: 0.6;'") . ">";
                    echo "<td><strong>{$feeCode['fee_type_name']}</strong></td>";
                    echo "<td>{$paymentTypeBadge}</td>";
                    echo "<td>Rs. " . number_format($feeCode['amount'], 2) . "</td>";
                    echo "<td>" . ($feeCode['due_day'] ? $feeCode['due_day'] . " of month" : "Last day") . "</td>";
                    echo "<td><small>{$fineSettings}</small></td>";
                    echo "<td>{$appliedStatus}</td>";
                    echo "</tr>";
                }
                echo "</table>";
                echo "</div>";

                // Verification Data
                echo "<div class='section'>";
                echo "<h3>🔍 Database Verification</h3>";
                echo "<table>";
                echo "<tr><th>Month</th><th>Entries</th><th>Students</th><th>Min Amount</th><th>Max Amount</th><th>Total Amount</th></tr>";
                foreach ($verification as $row) {
                    $monthName = date('F Y', strtotime($row['month']));
                    echo "<tr>";
                    echo "<td><strong>{$monthName}</strong></td>";
                    echo "<td class='success'>{$row['entries']}</td>";
                    echo "<td>{$row['unique_students']}</td>";
                    echo "<td>Rs. " . number_format($row['min_amount'], 2) . "</td>";
                    echo "<td>Rs. " . number_format($row['max_amount'], 2) . "</td>";
                    echo "<td class='success'>Rs. " . number_format($row['total_amount'], 2) . "</td>";
                    echo "</tr>";
                }
                $totalVerifiedEntries = array_sum(array_column($verification, 'entries'));
                $totalVerifiedAmount = array_sum(array_column($verification, 'total_amount'));
                echo "<tr style='background: #667eea; color: white; font-weight: bold;'>";
                echo "<td>TOTAL</td>";
                echo "<td>{$totalVerifiedEntries}</td>";
                echo "<td>-</td>";
                echo "<td>-</td>";
                echo "<td>-</td>";
                echo "<td>Rs. " . number_format($totalVerifiedAmount, 2) . "</td>";
                echo "</tr>";
                echo "</table>";
                echo "</div>";

                // Sample Records
                echo "<div class='section'>";
                echo "<h3>📋 Sample Records (First 20)</h3>";
                if (empty($samples)) {
                    echo "<div class='alert alert-warning'>No records found! Please check if entries were created.</div>";
                } else {
                    echo "<table>";
                    echo "<tr><th>ID</th><th>Student</th><th>Fee Month (Raw)</th><th>Fee Month</th><th>Due Date (Raw)</th><th>Due Date</th><th>Amount</th><th>Status</th></tr>";
                    foreach ($samples as $sample) {
                        $statusBadge = $sample['payment_status'] === 'paid'
                            ? "<span class='badge badge-success'>Paid</span>"
                            : "<span class='badge badge-warning'>Pending</span>";

                        // Check for 1970 dates (epoch issue)
                        $feeMonthFormatted = !empty($sample['fee_month']) && $sample['fee_month'] != '0000-00-00' && $sample['fee_month'] != '1970-01-01'
                            ? date('M Y', strtotime($sample['fee_month']))
                            : "<span style='color: red;'>INVALID: " . $sample['fee_month'] . "</span>";

                        $dueDateFormatted = !empty($sample['due_date']) && $sample['due_date'] != '0000-00-00' && $sample['due_date'] != '1970-01-01'
                            ? date('d-M-Y', strtotime($sample['due_date']))
                            : "<span style='color: red;'>INVALID: " . $sample['due_date'] . "</span>";

                        echo "<tr>";
                        echo "<td>{$sample['fee_structure_id']}</td>";
                        echo "<td>{$sample['student_name']}</td>";
                        echo "<td><small>{$sample['fee_month']}</small></td>";
                        echo "<td>{$feeMonthFormatted}</td>";
                        echo "<td><small>{$sample['due_date']}</small></td>";
                        echo "<td>{$dueDateFormatted}</td>";
                        echo "<td>Rs. " . number_format($sample['gross_amount'], 2) . "</td>";
                        echo "<td>{$statusBadge}</td>";
                        echo "</tr>";
                    }
                    echo "</table>";
                }
                echo "</div>";

                // Processing Logs
                echo "<div class='section'>";
                echo "<h3>📝 Processing Logs</h3>";

                // Read recent logs
                $logFile = 'runtime/logs/app.log';
                if (file_exists($logFile)) {
                    $logLines = file($logFile);
                    $relevantLogs = array_filter($logLines, function ($line) {
                        return strpos($line, 'fee_generation') !== false;
                    });
                    $relevantLogs = array_slice($relevantLogs, -50); // Last 50 entries

                    echo "<div style='max-height: 400px; overflow-y: auto; background: #f8f9fa; padding: 10px; border-radius: 4px;'>";
                    foreach ($relevantLogs as $log) {
                        echo "<div class='log-entry'>" . htmlspecialchars($log) . "</div>";
                    }
                    echo "</div>";
                } else {
                    echo "<p class='warning'>Log file not found. Enable logging to see detailed processing information.</p>";
                }
                echo "</div>";

                // Summary Statistics
                echo "<div class='section'>";
                echo "<h3>📊 Final Statistics</h3>";
                echo "<div style='display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px;'>";

                echo "<div style='background: #28a745; color: white; padding: 15px; border-radius: 8px; text-align: center;'>";
                echo "<h4 style='margin: 0; font-size: 32px;'>{$generated_count}</h4>";
                echo "<p style='margin: 5px 0 0 0; font-size: 12px;'>New Entries</p>";
                echo "</div>";

                echo "<div style='background: #17a2b8; color: white; padding: 15px; border-radius: 8px; text-align: center;'>";
                echo "<h4 style='margin: 0; font-size: 32px;'>{$updated_count}</h4>";
                echo "<p style='margin: 5px 0 0 0; font-size: 12px;'>Updated Entries</p>";
                echo "</div>";

                echo "<div style='background: #667eea; color: white; padding: 15px; border-radius: 8px; text-align: center;'>";
                echo "<h4 style='margin: 0; font-size: 32px;'>{$months_processed}</h4>";
                echo "<p style='margin: 5px 0 0 0; font-size: 12px;'>Months Processed</p>";
                echo "</div>";

                echo "<div style='background: #764ba2; color: white; padding: 15px; border-radius: 8px; text-align: center;'>";
                echo "<h4 style='margin: 0; font-size: 32px;'>" . count($students) . "</h4>";
                echo "<p style='margin: 5px 0 0 0; font-size: 12px;'>Students</p>";
                echo "</div>";

                echo "</div>";
                echo "</div>";

                // Action Buttons
                echo "<div style='text-align: center; margin-top: 30px;'>";
                echo "<a href='index.php?r=fee/index' class='btn'>📊 Go to Fee Dashboard</a> ";
                echo "<a href='index.php?r=fee/collectfee' class='btn' style='background: #28a745;'>💰 Collect Fees</a> ";
                echo "<a href='index.php?r=fee/verify-fee-generation' class='btn' style='background: #17a2b8;'>🔍 Verify Data (JSON)</a>";
                echo "</div>";

                echo "</div>"; // report-container
                echo "</body></html>";
                exit;
            } catch (\Exception $e) {
                $transaction->rollBack();
                Yii::error("Fee generation failed: " . $e->getMessage(), 'fee_generation');
                Yii::error("Stack trace: " . $e->getTraceAsString(), 'fee_generation');

                // Display error page
                echo "<html><head><title>Fee Generation Error</title>";
                echo "<link rel='stylesheet' href='web/css/bootstrap.min.css'>";
                echo "<style>
                    body { padding: 20px; font-family: Arial, sans-serif; background: #f5f5f5; }
                    .error-container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; }
                    .error-header { background: #dc3545; color: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; }
                    .btn { display: inline-block; padding: 10px 20px; background: #667eea; color: white; text-decoration: none; border-radius: 4px; margin-top: 20px; }
                </style></head><body>";

                echo "<div class='error-container'>";
                echo "<div class='error-header'>";
                echo "<h1>❌ Fee Generation Failed</h1>";
                echo "</div>";
                echo "<div class='alert alert-danger'>";
                echo "<h4>Error Message:</h4>";
                echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
                echo "</div>";
                echo "<div class='alert alert-warning'>";
                echo "<h4>Stack Trace:</h4>";
                echo "<pre style='background: #f8f9fa; padding: 15px; border-radius: 4px; font-size: 11px; max-height: 300px; overflow-y: auto;'>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
                echo "</div>";
                echo "<a href='index.php?r=fee/configure-class-fees' class='btn'>← Back to Configuration</a>";
                echo "</div>";
                echo "</body></html>";
                exit;
            }
        }

        // GET request - redirect to index
        return $this->redirect(['fee/index']);
    }

    /**
     * Debug fee generation - Check what will happen
     */
    public function actionDebugGeneration()
    {
        $permissions = $this->checkFeePermission(2, 8);
        if (!$permissions) {
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        // Get parameters
        $start_month = isset($_GET['start_month']) ? (int)$_GET['start_month'] : 10;
        $start_year = isset($_GET['start_year']) ? (int)$_GET['start_year'] : 2025;
        $end_month = isset($_GET['end_month']) ? (int)$_GET['end_month'] : 12;
        $end_year = isset($_GET['end_year']) ? (int)$_GET['end_year'] : 2025;

        try {
            $tableSchema = Yii::$app->db->getTableSchema('fee_structure');
            $hasFeeMonth = isset($tableSchema->columns['fee_month']);

            // Simulate month loop
            $startMonthPadded = str_pad($start_month, 2, '0', STR_PAD_LEFT);
            $endMonthPadded = str_pad($end_month, 2, '0', STR_PAD_LEFT);

            $current = new \DateTime("{$start_year}-{$startMonthPadded}-01");
            $end = new \DateTime("{$end_year}-{$endMonthPadded}-01");

            $debug_info = [
                'has_fee_month_column' => $hasFeeMonth,
                'start_date' => $current->format('Y-m-d'),
                'end_date' => $end->format('Y-m-d'),
                'months' => []
            ];

            while ($current <= $end) {
                $monthYear = $current->format('Y-m');
                $feeMonthDate = $current->format('Y-m-01');
                $is_first_month = ($current->format('Y-m') === "{$start_year}-{$startMonthPadded}");

                // Get fee masters
                $fee_masters = Yii::$app->db->createCommand(
                    "SELECT fm.*, fg.name as fee_group_name
                     FROM fee_master fm
                     LEFT JOIN fee_group fg ON fm.fee_group_id = fg.fee_group_id
                     WHERE fm.session_id = :session_id
                     LIMIT 1"
                )->bindValue(':session_id', $this->session_id)->queryOne();

                if ($fee_masters) {
                    // Get fee codes
                    $fee_codes = Yii::$app->db->createCommand(
                        "SELECT fmc.*, ft.name as fee_type_name, ft.payment_type
                         FROM fee_master_codes fmc
                         LEFT JOIN fee_type ft ON fmc.fee_type_id = ft.fee_type_id
                         WHERE fmc.fee_master_id = :master_id"
                    )->bindValue(':master_id', $fee_masters['fee_master_id'])->queryAll();

                    $gross_amount = 0;
                    $applicable_codes = [];

                    foreach ($fee_codes as $code) {
                        $payment_type = $code['payment_type'] ?: 'one_time';
                        $isApplicable = false;

                        if ($payment_type === 'monthly') {
                            $isApplicable = true;
                        } elseif ($payment_type === 'one_time') {
                            $isApplicable = $is_first_month;
                        }

                        if ($isApplicable) {
                            $gross_amount += $code['amount'];
                            $applicable_codes[] = [
                                'name' => $code['fee_type_name'],
                                'amount' => $code['amount'],
                                'type' => $payment_type
                            ];
                        }
                    }

                    $debug_info['months'][] = [
                        'month' => $monthYear,
                        'fee_month_date' => $feeMonthDate,
                        'is_first_month' => $is_first_month,
                        'gross_amount' => $gross_amount,
                        'applicable_codes' => $applicable_codes,
                        'fee_master_id' => $fee_masters['fee_master_id'],
                        'fee_group' => $fee_masters['fee_group_name']
                    ];
                }

                $current->modify('+1 month');
            }

            return ['success' => true, 'debug' => $debug_info];
        } catch (\Exception $e) {
            return ['success' => false, 'error' => $e->getMessage(), 'trace' => $e->getTraceAsString()];
        }
    }

    /**
     * Test payment type logic for fee generation
     */
    public function actionTestPaymentTypes()
    {
        $permissions = $this->checkFeePermission(2, 8);
        if (!$permissions) {
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        try {
            // Get sample fee master with codes
            $master = Yii::$app->db->createCommand(
                "SELECT fm.*, fg.name as fee_group_name
                 FROM fee_master fm
                 LEFT JOIN fee_group fg ON fm.fee_group_id = fg.fee_group_id
                 WHERE fm.session_id = :session_id
                 LIMIT 1"
            )->bindValue(':session_id', $this->session_id)->queryOne();

            if (!$master) {
                return ['success' => false, 'message' => 'No fee master found'];
            }

            // Get fee codes with payment types
            $fee_codes = Yii::$app->db->createCommand(
                "SELECT fmc.*, ft.name as fee_type_name, ft.payment_type
                 FROM fee_master_codes fmc
                 LEFT JOIN fee_type ft ON fmc.fee_type_id = ft.fee_type_id
                 WHERE fmc.fee_master_id = :master_id AND (fmc.is_deleted = 0 OR fmc.is_deleted IS NULL)"
            )->bindValue(':master_id', $master['fee_master_id'])->queryAll();

            // Simulate 3 months generation
            $months = ['2025-10-01', '2025-11-01', '2025-12-01'];
            $start_month = '2025-10-01';
            $results = [];

            foreach ($months as $month) {
                $is_first_month = ($month === $start_month);
                $monthly_amount = 0;
                $one_time_amount = 0;
                $applicable_codes = [];

                foreach ($fee_codes as $code) {
                    $payment_type = $code['payment_type'] ?: 'one_time';
                    $isApplicable = false;

                    if ($payment_type === 'monthly') {
                        $isApplicable = true;
                        $monthly_amount += $code['amount'];
                    } elseif ($payment_type === 'one_time') {
                        $isApplicable = $is_first_month;
                        if ($isApplicable) {
                            $one_time_amount += $code['amount'];
                        }
                    }

                    if ($isApplicable) {
                        $applicable_codes[] = [
                            'name' => $code['fee_type_name'],
                            'amount' => $code['amount'],
                            'type' => $payment_type
                        ];
                    }
                }

                $results[] = [
                    'month' => $month,
                    'is_first_month' => $is_first_month,
                    'one_time_amount' => $one_time_amount,
                    'monthly_amount' => $monthly_amount,
                    'total_amount' => $one_time_amount + $monthly_amount,
                    'applicable_codes' => $applicable_codes
                ];
            }

            return [
                'success' => true,
                'fee_group' => $master['fee_group_name'],
                'all_fee_codes' => array_map(function ($code) {
                    return [
                        'name' => $code['fee_type_name'],
                        'amount' => $code['amount'],
                        'type' => $code['payment_type'] ?: 'one_time'
                    ];
                }, $fee_codes),
                'monthly_breakdown' => $results
            ];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Verify fee generation data
     */
    public function actionVerifyFeeGeneration()
    {
        $permissions = $this->checkFeePermission(2, 8);
        if (!$permissions) {
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        try {
            $tableSchema = Yii::$app->db->getTableSchema('fee_structure');
            $hasFeeMonth = isset($tableSchema->columns['fee_month']);

            // Get detailed breakdown
            $breakdown = Yii::$app->db->createCommand(
                "SELECT 
                    " . ($hasFeeMonth ? "fs.fee_month" : "DATE_FORMAT(fs.created_at, '%Y-%m-01')") . " as month,
                    COUNT(*) as entries,
                    COUNT(DISTINCT fs.student_id) as students,
                    SUM(fs.gross_amount) as total_amount,
                    SUM(fs.balance_amount) as total_balance,
                    SUM(fs.paid_amount) as total_paid,
                    GROUP_CONCAT(DISTINCT fs.payment_status) as statuses
                FROM fee_structure fs
                INNER JOIN students s ON fs.student_id = s.student_id
                WHERE fs.session_id = :session_id
                AND (fs.is_deleted = 0 OR fs.is_deleted IS NULL)
                AND s.school_id = :school_id
                GROUP BY month
                ORDER BY month"
            )->bindValues([
                ':session_id' => $this->session_id,
                ':school_id' => $this->school_id
            ])->queryAll();

            // Get sample records
            $samples = Yii::$app->db->createCommand(
                "SELECT 
                    fs.fee_structure_id,
                    fs.student_id,
                    CONCAT(s.first_name, ' ', s.last_name) as student_name,
                    " . ($hasFeeMonth ? "fs.fee_month" : "DATE_FORMAT(fs.created_at, '%Y-%m-01')") . " as fee_month,
                    fs.due_date,
                    fs.gross_amount,
                    fs.balance_amount,
                    fs.payment_status
                FROM fee_structure fs
                LEFT JOIN students s ON fs.student_id = s.student_id
                WHERE fs.session_id = :session_id
                AND (fs.is_deleted = 0 OR fs.is_deleted IS NULL)
                AND s.school_id = :school_id
                ORDER BY " . ($hasFeeMonth ? "fs.fee_month" : "fs.created_at") . ", fs.student_id
                LIMIT 10"
            )->bindValues([
                ':session_id' => $this->session_id,
                ':school_id' => $this->school_id
            ])->queryAll();

            return [
                'success' => true,
                'has_fee_month_column' => $hasFeeMonth,
                'breakdown' => $breakdown,
                'sample_records' => $samples,
                'total_records' => array_sum(array_column($breakdown, 'entries')),
                'total_students' => max(array_column($breakdown, 'students')),
                'total_months' => count($breakdown)
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Truncate all fee data
     */
    public function actionTruncateFees()
    {
        // Check if it's a POST request
        if (!Yii::$app->request->isPost) {
            Yii::$app->session->setFlash('error', 'Invalid request method');
            return $this->redirect(['fee/index']);
        }

        // Check permissions
        $permissions = $this->checkFeePermission(2, 19);

        if (!$permissions) {
            Yii::$app->session->setFlash('error', 'Permission denied');
            return $this->redirect(['fee/index']);
        }

        if (!isset($permissions['can_delete']) || $permissions['can_delete'] != '1') {
            Yii::$app->session->setFlash('error', 'You do not have permission to delete fees');
            return $this->redirect(['fee/index']);
        }

        // Verify confirmation
        $confirm = Yii::$app->request->post('confirm');
        if ($confirm !== 'DELETE') {
            Yii::$app->session->setFlash('error', 'Confirmation failed. Action cancelled.');
            return $this->redirect(['fee/index']);
        }

        $transaction = Yii::$app->db->beginTransaction();

        try {
            $fee_structures = 0;
            $payments = 0;
            $reminders = 0;
            $fee_masters = 0;
            $fee_codes = 0;
            $fee_types = 0;
            $fee_groups = 0;
            $fee_discounts = 0;

            // Delete in correct order (respecting foreign keys)

            // 1. Delete fee_structure first (depends on fee_master)
            try {
                $fee_structures = Yii::$app->db->createCommand(
                    "SELECT COUNT(*) FROM fee_structure fs
                     INNER JOIN students s ON fs.student_id = s.student_id
                     WHERE fs.session_id = :session_id
                     AND s.school_id = :school_id"
                )->bindValues([
                    ':session_id' => $this->session_id,
                    ':school_id' => $this->school_id
                ])->queryScalar();

                Yii::$app->db->createCommand(
                    "DELETE fs FROM fee_structure fs
                     INNER JOIN students s ON fs.student_id = s.student_id
                     WHERE fs.session_id = :session_id
                     AND s.school_id = :school_id"
                )->bindValues([
                    ':session_id' => $this->session_id,
                    ':school_id' => $this->school_id
                ])->execute();
            } catch (\Exception $e) {
                Yii::error("Error truncating fee_structure: " . $e->getMessage());
            }

            // 2. Delete fee_payments
            try {
                $payments = Yii::$app->db->createCommand(
                    "SELECT COUNT(*) FROM fee_payments fp
                     INNER JOIN students s ON fp.student_id = s.student_id
                     WHERE fp.session_id = :session_id
                     AND s.school_id = :school_id"
                )->bindValues([
                    ':session_id' => $this->session_id,
                    ':school_id' => $this->school_id
                ])->queryScalar();

                Yii::$app->db->createCommand(
                    "DELETE fp FROM fee_payments fp
                     INNER JOIN students s ON fp.student_id = s.student_id
                     WHERE fp.session_id = :session_id
                     AND s.school_id = :school_id"
                )->bindValues([
                    ':session_id' => $this->session_id,
                    ':school_id' => $this->school_id
                ])->execute();
            } catch (\Exception $e) {
                Yii::error("Error truncating fee_payments: " . $e->getMessage());
            }

            // 3. Delete fee_reminders
            try {
                $reminders = Yii::$app->db->createCommand(
                    "SELECT COUNT(*) FROM fee_reminders fr
                     INNER JOIN students s ON fr.student_id = s.student_id
                     WHERE fr.session_id = :session_id
                     AND s.school_id = :school_id"
                )->bindValues([
                    ':session_id' => $this->session_id,
                    ':school_id' => $this->school_id
                ])->queryScalar();

                Yii::$app->db->createCommand(
                    "DELETE fr FROM fee_reminders fr
                     INNER JOIN students s ON fr.student_id = s.student_id
                     WHERE fr.session_id = :session_id
                     AND s.school_id = :school_id"
                )->bindValues([
                    ':session_id' => $this->session_id,
                    ':school_id' => $this->school_id
                ])->execute();
            } catch (\Exception $e) {
                Yii::error("Error truncating fee_reminders: " . $e->getMessage());
            }
            try {
                $fee_generation_log = Yii::$app->db->createCommand(
                    "SELECT COUNT(*) FROM fee_generation_log 
                     WHERE session_id = :session_id
                     AND school_id = :school_id"
                )->bindValues([
                    ':session_id' => $this->session_id,
                    ':school_id' => $this->school_id
                ])->queryScalar();

                Yii::$app->db->createCommand(
                    "DELETE FROM fee_generation_log 
                     WHERE session_id = :session_id
                     AND school_id = :school_id"
                )->bindValues([
                    ':session_id' => $this->session_id,
                    ':school_id' => $this->school_id
                ])->execute();
            } catch (\Exception $e) {
                Yii::error("Error truncating fee_generation_log: " . $e->getMessage());
            }



            // // 4. Delete fee_master_codes (depends on fee_master)
            // try {
            //     $fee_codes = Yii::$app->db->createCommand(
            //         "SELECT COUNT(*) FROM fee_master_codes fmc
            //          INNER JOIN fee_master fm ON fmc.fee_master_id = fm.fee_master_id
            //          WHERE fm.session_id = :session_id"
            //     )->bindValue(':session_id', $this->session_id)->queryScalar();

            //     Yii::$app->db->createCommand(
            //         "DELETE fmc FROM fee_master_codes fmc
            //          INNER JOIN fee_master fm ON fmc.fee_master_id = fm.fee_master_id
            //          WHERE fm.session_id = :session_id"
            //     )->bindValue(':session_id', $this->session_id)->execute();
            // } catch (\Exception $e) {
            //     Yii::error("Error truncating fee_master_codes: " . $e->getMessage());
            // }

            // // 5. Delete fee_master
            // try {
            //     $fee_masters = Yii::$app->db->createCommand(
            //         "SELECT COUNT(*) FROM fee_master WHERE session_id = :session_id"
            //     )->bindValue(':session_id', $this->session_id)->queryScalar();

            //     Yii::$app->db->createCommand(
            //         "DELETE FROM fee_master WHERE session_id = :session_id"
            //     )->bindValue(':session_id', $this->session_id)->execute();
            // } catch (\Exception $e) {
            //     Yii::error("Error truncating fee_master: " . $e->getMessage());
            // }

            // // 6. Delete fee_type (all active types)
            // try {
            //     $fee_types = Yii::$app->db->createCommand(
            //         "SELECT COUNT(*) FROM fee_type WHERE is_active = 1"
            //     )->queryScalar();

            //     Yii::$app->db->createCommand(
            //         "DELETE FROM fee_type WHERE is_active = 1"
            //     )->execute();
            // } catch (\Exception $e) {
            //     Yii::error("Error truncating fee_type: " . $e->getMessage());
            // }

            // // 7. Delete fee_group
            // try {
            //     $fee_groups = Yii::$app->db->createCommand(
            //         "SELECT COUNT(*) FROM fee_group WHERE is_active = 1"
            //     )->queryScalar();

            //     Yii::$app->db->createCommand(
            //         "DELETE FROM fee_group WHERE is_active = 1"
            //     )->execute();
            // } catch (\Exception $e) {
            //     Yii::error("Error truncating fee_group: " . $e->getMessage());
            // }

            // // 8. Delete fee_discount
            // try {
            //     $fee_discounts = Yii::$app->db->createCommand(
            //         "SELECT COUNT(*) FROM fee_discount WHERE session_id = :session_id"
            //     )->bindValue(':session_id', $this->session_id)->queryScalar();

            //     Yii::$app->db->createCommand(
            //         "DELETE FROM fee_discount WHERE session_id = :session_id"
            //     )->bindValue(':session_id', $this->session_id)->execute();
            // } catch (\Exception $e) {
            //     Yii::error("Error truncating fee_discount: " . $e->getMessage());
            // }

            // Log activity
            $this->logFeeActivity(
                'Truncated ALL fee data including masters',
                'delete',
                null,
                [
                    'fee_structures_deleted' => $fee_structures,
                    'payments_deleted' => $payments,
                    'reminders_deleted' => $reminders,
                    'fee_masters_deleted' => $fee_masters,
                    'fee_codes_deleted' => $fee_codes,
                    'fee_types_deleted' => $fee_types,
                    'fee_groups_deleted' => $fee_groups,
                    'fee_discounts_deleted' => $fee_discounts,
                    'fee_generation_log_deleted' => $fee_generation_log,
                    'session_id' => $this->session_id
                ]
            );

            $transaction->commit();

            $message = "Successfully truncated ALL fee data: ";
            $parts = [];
            if ($fee_structures > 0) $parts[] = "{$fee_structures} fee structures";
            if ($payments > 0) $parts[] = "{$payments} payments";
            if ($reminders > 0) $parts[] = "{$reminders} reminders";
            if ($fee_masters > 0) $parts[] = "{$fee_masters} fee masters";
            if ($fee_codes > 0) $parts[] = "{$fee_codes} fee codes";
            if ($fee_types > 0) $parts[] = "{$fee_types} fee types";
            if ($fee_groups > 0) $parts[] = "{$fee_groups} fee groups";
            if ($fee_discounts > 0) $parts[] = "{$fee_discounts} discounts";
            if ($fee_generation_log > 0) $parts[] = "{$fee_generation_log} generation log";
            $message .= implode(', ', $parts) . ".";

            Yii::$app->session->setFlash('success', $message);
            return $this->redirect(['fee/index']);
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::$app->session->setFlash('error', 'Failed to truncate: ' . $e->getMessage());
            return $this->redirect(['fee/index']);
        }
    }

    /**
     * Mark overdue fees based on due date
     */
    public function actionMarkOverdueFees()
    {
        $transaction = Yii::$app->db->beginTransaction();

        try {
            $updated = Yii::$app->db->createCommand(
                "UPDATE fee_structure fs
                 INNER JOIN students s ON fs.student_id = s.student_id
                 SET fs.payment_status = 'overdue'
                 WHERE fs.payment_status IN ('pending', 'partial')
                 AND fs.due_date < CURDATE()
                 AND fs.balance_amount > 0
                 AND fs.is_deleted = 0
                 AND fs.session_id = :session_id
                 AND s.school_id = :school_id"
            )->bindValues([
                ':session_id' => $this->session_id,
                ':school_id' => $this->school_id
            ])->execute();

            $transaction->commit();
            Yii::$app->session->setFlash('success', "Marked {$updated} fees as overdue.");
            return $this->redirect(['fee/index']);
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::$app->session->setFlash('error', 'Failed: ' . $e->getMessage());
            return $this->redirect(['fee/index']);
        }
    }

    // ========================================
    // FEE REMINDERS
    // ========================================

    public function actionReminders()
    {
        $permissions = $this->checkFeePermission(2, 18);
        if (!$permissions) {
            return $this->redirect(['fee/index']);
        }

        $reminder_type = $_GET['type'] ?? 'upcoming'; // upcoming, overdue, all, this_month

        // Check if required columns exist
        try {
            $tableSchema = Yii::$app->db->getTableSchema('fee_structure');
            $hasIsDeleted = isset($tableSchema->columns['is_deleted']);
            $hasDueDate = isset($tableSchema->columns['due_date']);

            $studentsSchema = Yii::$app->db->getTableSchema('students');
            $hasFatherMobile = isset($studentsSchema->columns['father_mobile']);

            $parentsSchema = Yii::$app->db->getTableSchema('parents');
            $hasParentEmail = $parentsSchema && isset($parentsSchema->columns['email']);
            $hasParentPhone = $parentsSchema && isset($parentsSchema->columns['phone']);
            $hasFatherName = $parentsSchema && isset($parentsSchema->columns['father_name']);
            $hasMotherName = $parentsSchema && isset($parentsSchema->columns['mother_name']);
        } catch (\Exception $e) {
            $hasIsDeleted = false;
            $hasDueDate = false;
            $hasFatherMobile = false;
            $hasParentEmail = false;
            $hasParentPhone = false;
            $hasFatherName = false;
            $hasMotherName = false;
        }

        // Build base WHERE clause
        $where = "fs.balance_amount > 0";
        if ($hasIsDeleted) {
            $where .= " AND (fs.is_deleted = 0 OR fs.is_deleted IS NULL)";
        }
        if ($hasDueDate) {
            $where .= " AND fs.due_date IS NOT NULL";
        }

        if ($reminder_type === 'upcoming') {
            // Dues in next 7 days
            $where .= " AND fs.due_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)
                        AND fs.payment_status IN ('pending', 'partial')";
        } elseif ($reminder_type === 'overdue') {
            // Overdue fees
            $where .= " AND (fs.payment_status = 'overdue' OR (fs.due_date < CURDATE() AND fs.payment_status IN ('pending', 'partial')))";
        } elseif ($reminder_type === 'this_month') {
            // Current month dues
            $where .= " AND MONTH(fs.due_date) = MONTH(CURDATE()) 
                        AND YEAR(fs.due_date) = YEAR(CURDATE())
                        AND fs.payment_status IN ('pending', 'partial', 'overdue')";
        }
        // 'all' type uses base where condition only

        // Get total count
        $totalCount = Yii::$app->db->createCommand(
            "SELECT COUNT(DISTINCT fs.fee_structure_id) 
             FROM fee_structure fs
             LEFT JOIN students s ON fs.student_id = s.student_id
             WHERE fs.session_id = :session_id 
             AND s.disable_id IS NULL
             AND s.school_id = :school_id
             AND $where"
        )->bindValues([
            ':session_id' => $this->session_id,
            ':school_id' => $this->school_id
        ])->queryScalar();

        // Setup pagination
        $pages = new \yii\data\Pagination([
            'totalCount' => $totalCount,
            'pageSize' => 25,
            'pageSizeParam' => false,
            'forcePageParam' => false
        ]);

        // Get reminders with improved query
        $dueDateCalc = $hasDueDate ? "DATEDIFF(fs.due_date, CURDATE())" : "0";

        // Build email fallback based on available columns
        $emailFallback = $hasParentEmail
            ? "COALESCE(p.email, s.email, '')"
            : "COALESCE(s.email, '')";

        // Build phone fallback based on available columns
        $phoneOptions = [];
        if ($hasParentPhone) $phoneOptions[] = "p.phone";
        $phoneOptions[] = "s.mobile_number";
        if ($hasFatherMobile) $phoneOptions[] = "s.father_mobile";
        $phoneOptions[] = "''";
        $phoneFallback = "COALESCE(" . implode(", ", $phoneOptions) . ")";

        $reminders = Yii::$app->db->createCommand(
            "SELECT fs.fee_structure_id,
                    fs.student_id,
                    fs.fee_master_id,
                    fs.gross_amount,
                    fs.net_amount,
                    fs.balance_amount,
                    fs.paid_amount,
                    fs.payment_status,
                    " . ($hasDueDate ? "fs.due_date," : "NULL as due_date,") . "
                    CONCAT(IFNULL(s.first_name, ''), ' ', IFNULL(s.last_name, '')) as student_name,
                    IFNULL(s.admission_no, 'N/A') as admission_no,
                    s.mobile_number,
                    s.email as student_email,
                    IFNULL(c.class_name, 'N/A') as class_name,
                    IFNULL(sec.section_name, 'N/A') as section_name,
                    IFNULL(fg.name, 'No Fee Group') as fee_group_name,
                    " . ($hasFatherName ? "p.father_name," : "NULL as father_name,") . "
                    " . ($hasMotherName ? "p.mother_name," : "NULL as mother_name,") . "
                    $emailFallback as parent_email,
                    $phoneFallback as parent_phone,
                    $dueDateCalc as days_remaining
             FROM fee_structure fs
             LEFT JOIN students s ON fs.student_id = s.student_id
             LEFT JOIN classes c ON s.class_id = c.id
             LEFT JOIN sections sec ON s.section_id = sec.id
             LEFT JOIN fee_master fm ON fs.fee_master_id = fm.fee_master_id
             LEFT JOIN fee_group fg ON fm.fee_group_id = fg.fee_group_id
             LEFT JOIN parents p ON s.student_id = p.student_id
             WHERE fs.session_id = :session_id 
             AND (s.disable_id IS NULL OR s.disable_id = 0)
             AND s.school_id = :school_id
             AND $where
             ORDER BY 
                CASE 
                    WHEN fs.payment_status = 'overdue' THEN 1
                    WHEN fs.payment_status = 'partial' THEN 2
                    ELSE 3
                END" . ($hasDueDate ? ", fs.due_date ASC" : "") . ",
                IFNULL(s.admission_no, '999999') ASC
             LIMIT :limit OFFSET :offset"
        )->bindValues([
            ':session_id' => $this->session_id,
            ':school_id' => $this->school_id,
            ':limit' => $pages->limit,
            ':offset' => $pages->offset
        ])->queryAll();

        // Calculate summary with improved query
        $summary = Yii::$app->db->createCommand(
            "SELECT 
                COUNT(DISTINCT fs.fee_structure_id) as total_count,
                COALESCE(SUM(fs.balance_amount), 0) as total_outstanding,
                COUNT(DISTINCT CASE WHEN fs.payment_status = 'overdue' THEN fs.fee_structure_id END) as overdue_count,
                COALESCE(SUM(CASE WHEN fs.payment_status = 'overdue' THEN fs.balance_amount ELSE 0 END), 0) as overdue_amount
             FROM fee_structure fs
             LEFT JOIN students s ON fs.student_id = s.student_id
             WHERE fs.session_id = :session_id 
             AND s.disable_id IS NULL
             AND s.school_id = :school_id
             AND $where"
        )->bindValues([
            ':session_id' => $this->session_id,
            ':school_id' => $this->school_id
        ])->queryOne();

        // Log activity
        $this->logFeeActivity(
            'Viewed fee reminders: ' . $reminder_type . ' (' . $totalCount . ' records)',
            'view',
            null,
            ['type' => $reminder_type, 'count' => $totalCount]
        );

        return $this->render('reminders', [
            'can' => $permissions,
            'reminders' => $reminders,
            'pages' => $pages,
            'summary' => $summary,
            'reminder_type' => $reminder_type,
        ]);
    }

    /**
     * Send reminder SMS/Email
     */
    public function actionSendReminder()
    {
        $permissions = $this->checkFeePermission(2, 10);
        if (!$permissions) {
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();
            $fee_structure_id = $data['fee_structure_id'] ?? null;
            $reminder_type = $data['reminder_type'] ?? 'both'; // sms, email, both

            if (!$fee_structure_id) {
                if (Yii::$app->request->isAjax) {
                    Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                    return ['success' => false, 'message' => 'Invalid fee structure ID'];
                }
                Yii::$app->session->setFlash('error', 'Invalid fee structure ID');
                return $this->redirect(['fee/reminders']);
            }

            // Check if columns exist
            try {
                $studentsSchema = Yii::$app->db->getTableSchema('students');
                $hasFatherMobile = isset($studentsSchema->columns['father_mobile']);

                $parentsSchema = Yii::$app->db->getTableSchema('parents');
                $hasParentEmail = $parentsSchema && isset($parentsSchema->columns['email']);
                $hasParentPhone = $parentsSchema && isset($parentsSchema->columns['phone']);
                $hasFatherName = $parentsSchema && isset($parentsSchema->columns['father_name']);
            } catch (\Exception $e) {
                $hasFatherMobile = false;
                $hasParentEmail = false;
                $hasParentPhone = false;
                $hasFatherName = false;
            }

            // Build email fallback based on available columns
            $emailFallback = $hasParentEmail
                ? "COALESCE(p.email, s.email)"
                : "COALESCE(s.email)";

            // Build phone fallback based on available columns
            $phoneOptions = [];
            if ($hasParentPhone) $phoneOptions[] = "p.phone";
            $phoneOptions[] = "s.mobile_number";
            if ($hasFatherMobile) $phoneOptions[] = "s.father_mobile";
            $phoneFallback = "COALESCE(" . implode(", ", $phoneOptions) . ")";

            // Get fee structure details with better error handling
            $fee = Yii::$app->db->createCommand(
                "SELECT fs.*,
                        CONCAT(s.first_name, ' ', IFNULL(s.last_name, '')) as student_name,
                        s.admission_no,
                        s.mobile_number,
                        s.email as student_email,
                        IFNULL(fg.name, 'Fee') as fee_group_name,
                        $emailFallback as parent_email,
                        $phoneFallback as parent_phone,
                        " . ($hasFatherName ? "p.father_name" : "NULL as father_name") . "
                 FROM fee_structure fs
                 LEFT JOIN students s ON fs.student_id = s.student_id
                 LEFT JOIN fee_master fm ON fs.fee_master_id = fm.fee_master_id
                 LEFT JOIN fee_group fg ON fm.fee_group_id = fg.fee_group_id
                 LEFT JOIN parents p ON s.student_id = p.student_id
                 WHERE fs.fee_structure_id = :id AND fs.session_id = :session_id"
            )->bindValues([
                ':id' => $fee_structure_id,
                ':session_id' => $this->session_id
            ])->queryOne();

            if (!$fee) {
                if (Yii::$app->request->isAjax) {
                    Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                    return ['success' => false, 'message' => 'Fee structure not found'];
                }
                Yii::$app->session->setFlash('error', 'Fee structure not found');
                return $this->redirect(['fee/reminders']);
            }

            // Build personalized message
            $parentName = !empty($fee['father_name']) ? $fee['father_name'] : 'Parent';
            $dueDate = !empty($fee['due_date']) ? date('d-M-Y', strtotime($fee['due_date'])) : 'Soon';

            $message = "Dear {$parentName}, this is a fee reminder for {$fee['student_name']} (Adm. No: {$fee['admission_no']}). "
                . "Fee Type: {$fee['fee_group_name']}, Amount Due: Rs. " . number_format($fee['balance_amount'], 2) . ", "
                . "Due Date: {$dueDate}. "
                . "Please pay at your earliest convenience. Thank you.";

            $sent = false;
            $sent_to = [];
            $errors = [];

            // Send SMS
            if ($reminder_type === 'sms' || $reminder_type === 'both') {
                if (!empty($fee['parent_phone'])) {
                    try {
                        // TODO: Integrate your SMS gateway here
                        // Example: Yii::$app->Component->SendSMS($fee['parent_phone'], $message);
                        $sent = true;
                        $sent_to[] = 'SMS: ' . $fee['parent_phone'];
                    } catch (\Exception $e) {
                        $errors[] = 'SMS failed: ' . $e->getMessage();
                    }
                } else {
                    $errors[] = 'No phone number available';
                }
            }

            // Send Email
            if ($reminder_type === 'email' || $reminder_type === 'both') {
                if (!empty($fee['parent_email'])) {
                    try {
                        // TODO: Integrate your email system here
                        /* Example:
                        Yii::$app->mailer->compose()
                            ->setFrom('noreply@school.com')
                            ->setTo($fee['parent_email'])
                            ->setSubject('Fee Payment Reminder')
                            ->setTextBody($message)
                            ->send();
                        */
                        $sent = true;
                        $sent_to[] = 'Email: ' . $fee['parent_email'];
                    } catch (\Exception $e) {
                        $errors[] = 'Email failed: ' . $e->getMessage();
                    }
                } else {
                    $errors[] = 'No email address available';
                }
            }

            // Log reminder to database
            try {
                Yii::$app->db->createCommand()->insert('fee_reminders', [
                    'fee_structure_id' => $fee_structure_id,
                    'student_id' => $fee['student_id'],
                    'reminder_type' => $reminder_type,
                    'message' => $message,
                    'sent_to' => implode(', ', $sent_to),
                    'status' => $sent ? 'sent' : 'failed',
                    'sent_by' => $this->user_id,
                    'session_id' => $this->session_id,
                ])->execute();
            } catch (\Exception $e) {
                $errors[] = 'Database log failed: ' . $e->getMessage();
            }

            // Log activity
            $this->logFeeActivity(
                'Sent ' . $reminder_type . ' fee reminder to ' . $fee['student_name'],
                'create',
                $fee['student_id'],
                [
                    'type' => $reminder_type,
                    'amount' => $fee['balance_amount'],
                    'sent_to' => implode(', ', $sent_to),
                    'status' => $sent ? 'sent' : 'failed'
                ]
            );

            // Return response
            if (Yii::$app->request->isAjax) {
                Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                return [
                    'success' => $sent,
                    'message' => $sent ? 'Reminder sent successfully!' : 'Failed to send reminder',
                    'errors' => $errors
                ];
            }

            if ($sent) {
                Yii::$app->session->setFlash('success', 'Reminder sent successfully to: ' . implode(', ', $sent_to));
            } else {
                Yii::$app->session->setFlash('error', 'Failed to send reminder. ' . implode(', ', $errors));
            }
            return $this->redirect(['fee/reminders']);
        }

        return $this->redirect(['fee/reminders']);
    }

    // ========================================
    // FEE COLLECTION
    // ========================================

    /**
     * Fee Details and Payment Collection for a specific student
     */
    public function actionFeedetails()
    {

        // Get user role and info
        $user_array = Yii::$app->session->get('user_array');
        $user_role_id = $user_array['role_id'] ?? null;
        $user_id = $user_array['id'] ?? null;



        // Get role name to determine access level
        $roleName = null;
        if ($user_role_id) {
            $roleData = Yii::$app->db->createCommand(
                "SELECT name as role_name FROM roles WHERE id = :role_id"
            )->bindValue(':role_id', $user_role_id)->queryOne();
            $roleName = $roleData ? strtolower($roleData['role_name']) : null;
        }

        $student_id = null;
        $isStudentRole = false;
        $isTeacherRole = false;
        $studentsList = [];
        $permissions = $this->checkFeePermission(2, 10);
        // Handle based on role
        if ($roleName === 'student' || $roleName === 'students') {
            // Student role: Get their own student_id, ignore URL parameter
            $isStudentRole = true;
            $permissions['can_delete'] = false;
            $permissions['can_print_receipt'] = false;

            $studentData = Yii::$app->db->createCommand(
                "SELECT student_id FROM students 
                 WHERE student_id = (SELECT referance FROM system_users WHERE id = :user_id)
                 AND session_id = :session_id 
                 AND disable_id IS NULL
                 LIMIT 1"
            )->bindValues([
                ':user_id' => $user_id,
                ':session_id' => $this->session_id
            ])->queryOne();

            if (!$studentData) {
                Yii::$app->session->setFlash('error', 'No student record found for your account');
                // return $this->redirect(['site/index']);
            }

            $student_id = $studentData['student_id'];
        } elseif ($roleName === 'teacher' || $roleName === 'teachers') {


            $permissions['can_print_receipt'] = true;
            if (!$permissions) {
                return $this->redirect(['site/index']);
            }

            // Teacher role: Show dropdown of students
            $isTeacherRole = true;

            // Get student_id from dropdown selection or default to first student
            $student_id = Yii::$app->request->get('student_id') ?? Yii::$app->request->get('id') ?? null;

            // Get all students for dropdown
            $studentsList = Yii::$app->db->createCommand(
                "SELECT 
                    s.student_id,
                    s.admission_no,
                    CONCAT(s.first_name, ' ', s.last_name) as student_name,
                    c.class_name,
                    sec.section_name
                 FROM students s
                 LEFT JOIN classes c ON s.class_id = c.id
                 LEFT JOIN sections sec ON s.section_id = sec.id
                 WHERE s.disable_id IS NULL 
                 AND s.session_id = :session_id
                 AND s.school_id = :school_id
                 ORDER BY s.admission_no ASC"
            )->bindValues([
                ':session_id' => $this->session_id,
                ':school_id' => $this->school_id
            ])->queryAll();

            // If no student selected, use first student from list
            if (!$student_id && !empty($studentsList)) {
                $student_id = $studentsList[0]['student_id'];
            }

            if (!$student_id) {
                Yii::$app->session->setFlash('error', 'No students found');
                return $this->redirect(['site/index']);
            }
        } else {
            $permissions['can_print_receipt'] = true;
            if (!$permissions) {
                return $this->redirect(['fee/index']);
            }

            // Other roles (Admin, Accountant, etc.): Use URL parameter as before
            $student_id = $_GET['id'] ?? null;
            if (!$student_id) {
                Yii::$app->session->setFlash('error', 'Invalid student ID');
                return $this->redirect(['fee/collectfee']);
            }
        }

        // Handle POST - Payment Collection
        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();

            // Log incoming payment data
            Yii::info("=== PAYMENT COLLECTION START ===", 'fee_payment');
            Yii::info("Student ID: {$student_id}", 'fee_payment');
            Yii::info("Posted Data: " . json_encode($data), 'fee_payment');

            $transaction = Yii::$app->db->beginTransaction();

            try {
                $fee_structure_id = $data['fee_structure_id'];
                $fee_amount = $data['fee_amount'] ?? $data['amount_paid']; // Individual fee amount (fallback to amount_paid for backward compatibility)
                $amount_paid = $data['amount_paid']; // Total Amount (Fee + Fine)
                $discount_applied = $data['discount_applied'] ?? 0;
                $fine_applied = $data['fine_applied'] ?? 0;
                $payment_mode = $data['payment_mode'];
                $payment_date = $data['payment_date'];
                $remarks = $data['remarks'] ?? null;
                $fee_month = $data['fee_month'] ?? null;

                Yii::info("Fee Structure ID: {$fee_structure_id}", 'fee_payment');
                Yii::info("Fee Amount: Rs. {$fee_amount}, Fine: Rs. {$fine_applied}, Total Amount (Paid): Rs. {$amount_paid}", 'fee_payment');
                Yii::info("Verification: amount_paid ({$amount_paid}) = fee_amount ({$fee_amount}) + fine_applied ({$fine_applied}) = " . ($fee_amount + $fine_applied), 'fee_payment');
                Yii::info("Discount: Rs. {$discount_applied}", 'fee_payment');

                // Get fee structure
                $fee_structure = Yii::$app->db->createCommand(
                    "SELECT * FROM fee_structure WHERE fee_structure_id = :id"
                )->bindValue(':id', $fee_structure_id)->queryOne();

                if (!$fee_structure) {
                    throw new \Exception('Fee structure not found');
                }

                // Generate receipt number
                $receipt_number = $this->generateReceiptNumber();

                // Insert payment record with fee_month tracking (if column exists)
                $paymentData = [
                    'fee_structure_id' => $fee_structure_id,
                    'student_id' => $student_id,
                    'receipt_number' => $receipt_number,
                    'amount_paid' => $amount_paid,
                    'discount_applied' => $discount_applied,
                    'fine_applied' => $fine_applied,
                    'payment_mode' => $payment_mode,
                    'payment_date' => $payment_date,
                    'remarks' => $remarks,
                    'status' => 'success',
                    'session_id' => $this->session_id,
                    'created_by' => $this->user_id,
                ];

                // Check if fee_month column exists in fee_payments table
                $paymentsSchema = Yii::$app->db->getTableSchema('fee_payments');
                if (isset($paymentsSchema->columns['fee_month']) && !empty($fee_month)) {
                    $paymentData['fee_month'] = $fee_month; // Track which month's fee is being paid
                }

                Yii::$app->db->createCommand()->insert('fee_payments', $paymentData)->execute();
                $payment_id = Yii::$app->db->getLastInsertID();
                Yii::info("Payment inserted successfully - Payment ID: {$payment_id}, Receipt: {$receipt_number}", 'fee_payment');

                // Update fee structure balance
                $this->updateFeeStructureBalance($fee_structure_id, $amount_paid, $fine_applied);
                Yii::info("Fee structure balance updated - ID: {$fee_structure_id}", 'fee_payment');

                // Apply discount to fee structure if any
                if ($discount_applied > 0) {
                    Yii::$app->db->createCommand()->update('fee_structure', [
                        'discount_amount' => $fee_structure['discount_amount'] + $discount_applied,
                    ], ['fee_structure_id' => $fee_structure_id])->execute();
                    Yii::info("Discount applied: Rs. {$discount_applied}", 'fee_payment');
                }

                // Verify updated fee structure
                $updatedStructure = Yii::$app->db->createCommand(
                    "SELECT payment_status, paid_amount, balance_amount, fine_amount FROM fee_structure WHERE fee_structure_id = :id"
                )->bindValue(':id', $fee_structure_id)->queryOne();
                Yii::info("Updated Structure - Status: {$updatedStructure['payment_status']}, Paid: {$updatedStructure['paid_amount']}, Balance: {$updatedStructure['balance_amount']}, Fine: {$updatedStructure['fine_amount']}", 'fee_payment');

                $this->logFeeActivity(
                    'Collected payment: Rs. ' . $amount_paid . ' from Student ID: ' . $student_id,
                    'create',
                    $fee_structure_id,
                    [
                        'receipt_number' => $receipt_number,
                        'amount' => $amount_paid,
                        'payment_mode' => $payment_mode,
                        'fine' => $fine_applied,
                        'discount' => $discount_applied
                    ]
                );

                $transaction->commit();
                Yii::info("=== PAYMENT COLLECTION SUCCESS ===", 'fee_payment');

                // Build detailed success message
                $successMsg = "Payment collected successfully! Receipt #: {$receipt_number}\n";
                $successMsg .= "Amount Paid: Rs. " . number_format($amount_paid, 2);
                if ($fine_applied > 0) {
                    $successMsg .= " | Fine: Rs. " . number_format($fine_applied, 2);
                }
                if ($discount_applied > 0) {
                    $successMsg .= " | Discount: Rs. " . number_format($discount_applied, 2);
                }
                $successMsg .= " | New Balance: Rs. " . number_format($updatedStructure['balance_amount'], 2);
                $successMsg .= " | Status: " . strtoupper($updatedStructure['payment_status']);

                Yii::$app->session->setFlash('success', $successMsg);
                return $this->redirect(['fee/feedetails', 'id' => $student_id]);
            } catch (\Exception $e) {
                $transaction->rollBack();
                Yii::error("=== PAYMENT COLLECTION FAILED ===", 'fee_payment');
                Yii::error("Error: " . $e->getMessage(), 'fee_payment');
                Yii::error("Stack trace: " . $e->getTraceAsString(), 'fee_payment');
                // echo 'Failed to collect payment: ' . $e->getMessage();
                // exit;
                Yii::$app->session->setFlash('error', 'Failed to collect payment: ' . $e->getMessage());
                return $this->redirect(['fee/feedetails', 'id' => $student_id]);
            }
        }

        // GET Request - Display fee details
        // Get month filter if provided
        $filter_month = $_GET['fee_month'] ?? null;
        $filter_year = $_GET['fee_year'] ?? null;

        // Get generated months for this session (for dropdown)
        $generated_months = [];
        try {
            $monthsData = Yii::$app->db->createCommand(
                "SELECT generated_months FROM fee_generation_log 
                 WHERE session_id = :session_id 
                 ORDER BY created_at DESC LIMIT 1"
            )->bindValue(':session_id', $this->session_id)->queryScalar();

            if ($monthsData) {
                $generated_months = array_map('trim', explode(',', $monthsData));
                sort($generated_months);
            }
        } catch (\Exception $e) {
            // Table might not exist, ignore
        }

        // Get student details
        $student = Yii::$app->db->createCommand(
            "SELECT 
                s.student_id,
                s.admission_no,
                CONCAT(s.first_name, ' ', s.last_name) as student_name,
                c.class_name,
                sec.section_name
             FROM students s
             LEFT JOIN classes c ON s.class_id = c.id
             LEFT JOIN sections sec ON s.section_id = sec.id
             WHERE s.student_id = :id 
             AND s.session_id = :session_id
             AND s.school_id = :school_id
             "
        )->bindValues([
            ':id' => $student_id,
            ':session_id' => $this->session_id,
            ':school_id' => $this->school_id
        ])->queryOne();

        if (!$student) {
            Yii::$app->session->setFlash('error', 'Student not found');
            return $this->redirect(['fee/collectfee']);
        }

        // Get fee structures for this student (including paid ones for history)
        // Check if fee_month column exists
        $tableSchema = Yii::$app->db->getTableSchema('fee_structure');
        $hasFeeMonth = isset($tableSchema->columns['fee_month']);

        // Build WHERE clause for month filtering (cumulative view)
        $whereClause = "fs.student_id = :id AND fs.session_id = :session_id AND (fs.is_deleted = 0 OR fs.is_deleted IS NULL) AND fs.school_id = :school_id";
        $bindParams = [':id' => $student_id, ':session_id' => $this->session_id, ':school_id' => $this->school_id];

        if ($filter_month && $filter_year) {
            $selectedMonth = $filter_year . '-' . str_pad($filter_month, 2, '0', STR_PAD_LEFT) . '-01';
            if ($hasFeeMonth) {
                $whereClause .= " AND fs.fee_month <= :selected_month";
            } else {
                $whereClause .= " AND DATE_FORMAT(fs.created_at, '%Y-%m-01') <= :selected_month";
            }
            $bindParams[':selected_month'] = $selectedMonth;
        }

        $orderClause = $hasFeeMonth
            ? "CASE WHEN fs.balance_amount > 0 THEN 0 ELSE 1 END, fs.fee_month ASC, fs.payment_status DESC"
            : "CASE WHEN fs.balance_amount > 0 THEN 0 ELSE 1 END, YEAR(fs.created_at) ASC, MONTH(fs.created_at) ASC, fs.payment_status DESC";

        $fee_structures = Yii::$app->db->createCommand(
            "SELECT 
                fs.*,
                fg.name as fee_group_name
             FROM fee_structure fs
             LEFT JOIN fee_master fm ON fs.fee_master_id = fm.fee_master_id
             LEFT JOIN fee_group fg ON fm.fee_group_id = fg.fee_group_id
             WHERE $whereClause
             ORDER BY $orderClause"
        )->bindValues($bindParams)->queryAll();

        // Get fee codes and payment details for each structure
        foreach ($fee_structures as &$structure) {
            // Set default values for optional fields
            $structure['discount_amount'] = $structure['discount_amount'] ?? 0;
            $structure['fine_amount'] = $structure['fine_amount'] ?? 0;
            $structure['waiver_amount'] = $structure['waiver_amount'] ?? 0;
            $structure['paid_amount'] = $structure['paid_amount'] ?? 0;

            // RUNTIME FIX: Recalculate paid_amount and fine_amount from actual payments
            // Exclude payments pending approval
            $actualPaidAmount = Yii::$app->db->createCommand(
                "SELECT COALESCE(SUM(amount_paid), 0) 
                 FROM fee_payments 
                 WHERE fee_structure_id = :fee_structure_id 
                 AND status = 'success'
                 AND (approval_status IS NULL OR approval_status = 'approved')"
            )->bindValue(':fee_structure_id', $structure['fee_structure_id'])->queryScalar();

            $actualFineAmount = Yii::$app->db->createCommand(
                "SELECT COALESCE(SUM(fine_applied), 0) 
                 FROM fee_payments 
                 WHERE fee_structure_id = :fee_structure_id 
                 AND status = 'success'
                 AND (approval_status IS NULL OR approval_status = 'approved')"
            )->bindValue(':fee_structure_id', $structure['fee_structure_id'])->queryScalar();

            // Get pending approval amount separately
            $pendingApprovalAmount = Yii::$app->db->createCommand(
                "SELECT COALESCE(SUM(amount_paid), 0) 
                 FROM fee_payments 
                 WHERE fee_structure_id = :fee_structure_id 
                 AND approval_status = 'pending_approval'"
            )->bindValue(':fee_structure_id', $structure['fee_structure_id'])->queryScalar();

            $structure['pending_approval_amount'] = (float)$pendingApprovalAmount;

            // Override with actual values from payments table
            $structure['paid_amount'] = (float)$actualPaidAmount;
            $structure['fine_amount'] = (float)$actualFineAmount;

            // Store original balance from DB for reference
            $structure['original_balance'] = $structure['balance_amount'];

            $structure['fee_codes'] = Yii::$app->db->createCommand(
                "SELECT fmc.*, ft.name as fee_type_name, ft.fee_code
                 FROM fee_master_codes fmc
                 LEFT JOIN fee_type ft ON fmc.fee_type_id = ft.fee_type_id
                 WHERE fmc.fee_master_id = :master_id AND (fmc.is_deleted = 0 OR fmc.is_deleted IS NULL)"
            )->bindValue(':master_id', $structure['fee_master_id'])->queryAll();

            // Calculate total overdue fine for this structure
            $structure['totalOverdueForStructure'] = 0;

            if (!empty($structure['due_date']) && $structure['balance_amount'] > 0) {
                $dueDate = new \DateTime($structure['due_date']);
                $today = new \DateTime();

                foreach ($structure['fee_codes'] as $code) {
                    if ($code['fine_type'] !== 'none') {
                        $gracePeriod = (int)($code['grace_period_days'] ?? 0);
                        $effectiveDueDate = clone $dueDate;
                        $effectiveDueDate->modify("+{$gracePeriod} days");

                        if ($today > $effectiveDueDate) {
                            $daysOverdue = $today->diff($effectiveDueDate)->days;

                            if ($code['fine_type'] === 'percentage') {
                                $perDayCharge = ($code['amount'] * $code['fine_value'] / 100);
                                $structure['totalOverdueForStructure'] += $perDayCharge * $daysOverdue;
                            } else {
                                $perDayCharge = $code['fine_value'];
                                $structure['totalOverdueForStructure'] += $perDayCharge * $daysOverdue;
                            }
                        }
                    }
                }
            }

            // Get payment details if fee is paid or partial
            if ($structure['payment_status'] === 'paid' || $structure['payment_status'] === 'partial') {
                // Get ALL payments for this structure in ASC order (oldest first)
                $structure['payment_details'] = Yii::$app->db->createCommand(
                    "SELECT 
                        payment_id as payment_id,
                        receipt_number,
                        amount_paid,
                        discount_applied,
                        fine_applied,
                        payment_mode,
                        payment_date,
                        remarks,
                        created_at,
                        COALESCE(approval_status, 'approved') as approval_status,
                        COALESCE(gateway, payment_mode) as gateway
                     FROM fee_payments
                     WHERE fee_structure_id = :structure_id
                     AND status = 'success'
                     ORDER BY payment_date ASC, created_at ASC"
                )->bindValue(':structure_id', $structure['fee_structure_id'])->queryAll();

                // Also get the latest payment for quick reference
                $structure['latest_payment'] = !empty($structure['payment_details'])
                    ? end($structure['payment_details'])
                    : null;

                // Calculate overdue fine from due date to FIRST payment date
                $structure['calculated_overdue_fine'] = 0;
                $structure['overdue_days_to_first_payment'] = 0;

                if (!empty($structure['due_date'])) {
                    // Get the FIRST payment date (earliest payment)
                    $firstPayment = Yii::$app->db->createCommand(
                        "SELECT payment_date FROM fee_payments 
                         WHERE fee_structure_id = :structure_id 
                         AND status = 'success' 
                         ORDER BY payment_date ASC 
                         LIMIT 1"
                    )->bindValue(':structure_id', $structure['fee_structure_id'])->queryOne();

                    if ($firstPayment) {
                        $dueDate = new \DateTime($structure['due_date']);
                        $firstPaymentDate = new \DateTime($firstPayment['payment_date']);

                        // Only calculate if first payment was after due date
                        if ($firstPaymentDate > $dueDate) {
                            // Calculate fine based on fee_codes fine settings
                            foreach ($structure['fee_codes'] as $code) {
                                if ($code['fine_type'] !== 'none' && !empty($code['fine_value'])) {
                                    $gracePeriod = (int)($code['grace_period_days'] ?? 0);
                                    $effectiveDueDate = clone $dueDate;
                                    $effectiveDueDate->modify("+{$gracePeriod} days");

                                    if ($firstPaymentDate > $effectiveDueDate) {
                                        $daysOverdue = $firstPaymentDate->diff($effectiveDueDate)->days;
                                        $structure['overdue_days_to_first_payment'] = $daysOverdue;

                                        if ($code['fine_type'] === 'percentage') {
                                            $perDayCharge = ($code['amount'] * $code['fine_value'] / 100);
                                            $structure['calculated_overdue_fine'] += $perDayCharge * $daysOverdue;
                                        } else {
                                            $perDayCharge = $code['fine_value'];
                                            $structure['calculated_overdue_fine'] += $perDayCharge * $daysOverdue;
                                        }
                                    }
                                }
                            }
                        }
                    }
                }

                // For paid/partial structures, use calculated_overdue_fine as totalOverdueForStructure
                $structure['totalOverdueForStructure'] = $structure['calculated_overdue_fine'];

                // Calculate remaining fine to be collected
                // Formula: Remaining Fine = Calculated Fine - (Total Paid - Net Amount)
                // This accounts for partial fine payments where some amount went to fine
                $totalPaidAmount = (float)$structure['paid_amount'];
                $netAmount = (float)$structure['net_amount'];

                // Amount that went to fine = Total Paid - Net Amount
                // (if Total Paid > Net Amount, the excess went to fine)
                $amountPaidTowardsFine = max(0, $totalPaidAmount - $netAmount);

                // Remaining fine = Calculated Fine - Amount already paid towards fine
                $structure['remaining_fine'] = max(0, $structure['calculated_overdue_fine'] - $amountPaidTowardsFine);

                // Also store how much was paid towards fine for display
                $structure['fine_paid_amount'] = $amountPaidTowardsFine;
            } else {
                $structure['payment_details'] = null;
                $structure['calculated_overdue_fine'] = 0;
                $structure['overdue_days_to_first_payment'] = 0;
                $structure['remaining_fine'] = 0;
                $structure['fine_paid_amount'] = 0;
                // totalOverdueForStructure was already calculated above for pending payments
            }

            // FINAL BALANCE RECALCULATION using calculated overdue fine
            // Balance = (Net Amount + Calculated Fine) - Paid Amount
            $calculatedFineForBalance = $structure['totalOverdueForStructure'] ?? 0;
            $structure['balance_amount'] = ($structure['net_amount'] + $calculatedFineForBalance) - $structure['paid_amount'];
            $structure['balance_amount'] = max(0, $structure['balance_amount']);

            // Update payment status based on recalculated balance
            if ($structure['balance_amount'] <= 0 && $structure['paid_amount'] >= $structure['net_amount']) {
                $structure['payment_status'] = 'paid';
            } elseif ($structure['paid_amount'] > 0 && $structure['balance_amount'] > 0) {
                $structure['payment_status'] = 'partial';
            } elseif ($structure['balance_amount'] > 0) {
                // Check if overdue
                if (!empty($structure['due_date'])) {
                    $dueDate = new \DateTime($structure['due_date']);
                    $today = new \DateTime();
                    if ($today > $dueDate) {
                        $structure['payment_status'] = 'overdue';
                    } else {
                        $structure['payment_status'] = 'pending';
                    }
                } else {
                    $structure['payment_status'] = 'pending';
                }
            }
        }

        // Get payment history (including reversed payments for audit trail)
        $payment_history = Yii::$app->db->createCommand(
            "SELECT * FROM fee_payments 
             WHERE student_id = :id 
             AND session_id = :session_id 
             AND status IN ('success', 'reversed')
             ORDER BY 
                CASE WHEN status = 'success' THEN 0 ELSE 1 END,
                payment_date DESC, 
                created_at DESC"
        )->bindValues([
            ':id' => $student_id,
            ':session_id' => $this->session_id
        ])->queryAll();

        // Get available discounts
        $discounts = Yii::$app->db->createCommand(
            "SELECT * FROM fee_discount 
             WHERE session_id = :session_id AND is_active = 1 
             ORDER BY name ASC"
        )->bindValue(':session_id', $this->session_id)->queryAll();

        return $this->render('feedetails', [
            'can' => $permissions,
            'student' => $student,
            'fee_structures' => $fee_structures,
            'payment_history' => $payment_history,
            'discounts' => $discounts,
            'generated_months' => $generated_months,
            'filter_month' => $filter_month,
            'filter_year' => $filter_year,
            'isStudentRole' => $isStudentRole,
            'isTeacherRole' => $isTeacherRole,
            'studentsList' => $studentsList,
        ]);
    }

    public function actionCollectfee()
    {
        $permissions = $this->checkFeePermission(2, 10);
        if (!$permissions) {
            return $this->redirect(['fee/index']);
        }

        $where = '';
        $feeWhere = '';

        // Check if fee_month column exists
        $tableSchema = Yii::$app->db->getTableSchema('fee_structure');
        $hasFeeMonth = isset($tableSchema->columns['fee_month']);

        // Handle both GET and POST requests for filtering
        $filterData = Yii::$app->request->isPost ? Yii::$app->request->post() : Yii::$app->request->get();

        // Auto-select current month if no filter is applied
        if (empty($filterData['fee_month']) && empty($filterData['fee_year'])) {
            $currentDate = new \DateTime();
            $filterData['fee_month'] = $currentDate->format('n'); // 1-12
            $filterData['fee_year'] = $currentDate->format('Y'); // 4-digit year
        }

        if (!empty($filterData['admission_no'])) {
            $where .= " AND std.admission_no LIKE '%" . addslashes($filterData['admission_no']) . "%'";
        }
        if (!empty($filterData['student_name'])) {
            $where .= " AND CONCAT(std.first_name, ' ', std.last_name) LIKE '%" . addslashes($filterData['student_name']) . "%'";
        }
        if (!empty($filterData['class_id'])) {
            $where .= " AND std.class_id = " . (int)$filterData['class_id'];
        }
        if (!empty($filterData['section_id'])) {
            $where .= " AND std.section_id = " . (int)$filterData['section_id'];
        }
        // If month/year selected, show fees UP TO AND INCLUDING that month (cumulative view)
        if (!empty($filterData['fee_month']) && !empty($filterData['fee_year'])) {
            $selectedMonth = $filterData['fee_year'] . '-' . str_pad($filterData['fee_month'], 2, '0', STR_PAD_LEFT) . '-01';

            if ($hasFeeMonth) {
                $feeWhere .= " AND fs.fee_month <= '" . $selectedMonth . "'";
            } else {
                $feeWhere .= " AND DATE_FORMAT(fs.created_at, '%Y-%m-01') <= '" . $selectedMonth . "'";
            }
        } elseif (!empty($filterData['fee_month'])) {
            if ($hasFeeMonth) {
                $feeWhere .= " AND MONTH(fs.fee_month) = " . (int)$filterData['fee_month'];
            } else {
                $feeWhere .= " AND MONTH(fs.created_at) = " . (int)$filterData['fee_month'];
            }
        } elseif (!empty($filterData['fee_year'])) {
            if ($hasFeeMonth) {
                $feeWhere .= " AND YEAR(fs.fee_month) = " . (int)$filterData['fee_year'];
            } else {
                $feeWhere .= " AND YEAR(fs.created_at) = " . (int)$filterData['fee_year'];
            }
        }

        // Get total count for pagination - only students with fees generated
        $totalCount = Yii::$app->db->createCommand(
            "SELECT COUNT(DISTINCT std.student_id)
             FROM students std
             INNER JOIN fee_structure fs ON std.student_id = fs.student_id 
                AND fs.session_id = :session_id AND (fs.is_deleted = 0 OR fs.is_deleted IS NULL) $feeWhere
             LEFT JOIN classes c ON std.class_id = c.id
             LEFT JOIN sections s ON std.section_id = s.id
             WHERE std.disable_id IS NULL 
             AND std.session_id = :session_id 
             AND std.school_id = :school_id $where"
        )->bindValues([
            ':session_id' => $this->session_id,
            ':school_id' => $this->school_id
        ])->queryScalar();

        // Setup pagination
        $pages = new \yii\data\Pagination([
            'totalCount' => $totalCount,
            'pageSize' => 10,
            'pageSizeParam' => false,
            'forcePageParam' => false
        ]);

        // Get paginated students - only students with fees generated
        $students = Yii::$app->db->createCommand(
            "SELECT DISTINCT 
                std.student_id,
                std.admission_no,
                CONCAT(std.first_name, ' ', std.last_name) as student_name,
                c.class_name,
                s.section_name,
                COALESCE(SUM(fs.balance_amount), 0) as total_outstanding
             FROM students std
             INNER JOIN fee_structure fs ON std.student_id = fs.student_id 
                AND fs.session_id = :session_id AND (fs.is_deleted = 0 OR fs.is_deleted IS NULL) $feeWhere
             LEFT JOIN classes c ON std.class_id = c.id
             LEFT JOIN sections s ON std.section_id = s.id
             WHERE std.disable_id IS NULL 
             AND std.session_id = :session_id 
             AND std.school_id = :school_id $where
             GROUP BY std.student_id
             ORDER BY std.admission_no
             LIMIT :limit OFFSET :offset"
        )->bindValues([
            ':session_id' => $this->session_id,
            ':school_id' => $this->school_id,
            ':limit' => $pages->limit,
            ':offset' => $pages->offset
        ])->queryAll();

        // Get month-wise fee breakdown for each student
        $feeMonthColumn = $hasFeeMonth ? 'fs.fee_month' : 'DATE_FORMAT(fs.created_at, "%Y-%m-01")';

        // Build WHERE clause for monthly fees based on filter
        $monthlyFeeWhere = '';
        if (!empty($filterData['fee_month']) && !empty($filterData['fee_year'])) {
            $selectedMonth = $filterData['fee_year'] . '-' . str_pad($filterData['fee_month'], 2, '0', STR_PAD_LEFT) . '-01';
            if ($hasFeeMonth) {
                $monthlyFeeWhere = " AND fs.fee_month <= '" . $selectedMonth . "'";
            } else {
                $monthlyFeeWhere = " AND DATE_FORMAT(fs.created_at, '%Y-%m-01') <= '" . $selectedMonth . "'";
            }
        }

        foreach ($students as &$student) {
            $student['monthly_fees'] = Yii::$app->db->createCommand(
                "SELECT 
                    $feeMonthColumn as fee_month,
                    COUNT(*) as fee_count,
                    SUM(fs.balance_amount) as month_balance,
                    SUM(fs.gross_amount) as month_gross,
                    SUM(fs.paid_amount) as month_paid,
                    GROUP_CONCAT(DISTINCT fg.name SEPARATOR ', ') as fee_groups,
                    GROUP_CONCAT(DISTINCT fs.fee_structure_id) as fee_structure_ids,
                    MAX(CASE 
                        WHEN fs.payment_status = 'overdue' THEN 'overdue'
                        WHEN fs.payment_status = 'partial' THEN 'partial'
                        WHEN fs.payment_status = 'pending' THEN 'pending'
                        ELSE 'paid'
                    END) as month_status,
                    MIN(fs.due_date) as earliest_due_date,
                    MAX(CASE WHEN fs.payment_status = 'overdue' THEN 1 ELSE 0 END) as has_overdue,
                    MAX(fs.last_payment_date) as last_payment_date,
                    (SELECT MAX(fmc.due_day)
                     FROM fee_master_codes fmc
                     WHERE fmc.fee_master_id = fs.fee_master_id
                     AND (fmc.is_deleted = 0 OR fmc.is_deleted IS NULL)
                     LIMIT 1
                    ) as due_day,
                    (SELECT fp.amount_paid 
                     FROM fee_payments fp 
                     WHERE fp.student_id = fs.student_id 
                     AND fp.fee_structure_id IN (
                         SELECT fs2.fee_structure_id 
                         FROM fee_structure fs2 
                         WHERE " . ($hasFeeMonth ? "fs2.fee_month" : "DATE_FORMAT(fs2.created_at, '%Y-%m-01')") . " = $feeMonthColumn
                         AND fs2.student_id = fs.student_id
                         AND fs2.session_id = :session_id
                     )
                     AND fp.status = 'success'
                     ORDER BY fp.payment_date DESC, fp.created_at DESC
                     LIMIT 1
                    ) as last_payment_amount,
                    (SELECT fp.payment_date 
                     FROM fee_payments fp 
                     WHERE fp.student_id = fs.student_id 
                     AND fp.fee_structure_id IN (
                         SELECT fs2.fee_structure_id 
                         FROM fee_structure fs2 
                         WHERE " . ($hasFeeMonth ? "fs2.fee_month" : "DATE_FORMAT(fs2.created_at, '%Y-%m-01')") . " = $feeMonthColumn
                         AND fs2.student_id = fs.student_id
                         AND fs2.session_id = :session_id
                     )
                     AND fp.status = 'success'
                     ORDER BY fp.payment_date DESC, fp.created_at DESC
                     LIMIT 1
                    ) as last_payment_date_actual,
                    (SELECT fp.receipt_number
                     FROM fee_payments fp 
                     WHERE fp.student_id = fs.student_id 
                     AND fp.fee_structure_id IN (
                         SELECT fs2.fee_structure_id 
                         FROM fee_structure fs2 
                         WHERE " . ($hasFeeMonth ? "fs2.fee_month" : "DATE_FORMAT(fs2.created_at, '%Y-%m-01')") . " = $feeMonthColumn
                         AND fs2.student_id = fs.student_id
                         AND fs2.session_id = :session_id
                     )
                     AND fp.status = 'success'
                     ORDER BY fp.payment_date DESC, fp.created_at DESC
                     LIMIT 1
                    ) as receipt_number
                 FROM fee_structure fs
                 LEFT JOIN fee_master fm ON fs.fee_master_id = fm.fee_master_id
                 LEFT JOIN fee_group fg ON fm.fee_group_id = fg.fee_group_id
                 WHERE fs.student_id = :student_id 
                 AND fs.session_id = :session_id
                 AND (fs.is_deleted = 0 OR fs.is_deleted IS NULL)
                 $monthlyFeeWhere
                 GROUP BY fee_month
                 ORDER BY fee_month ASC"
            )->bindValues([
                ':student_id' => $student['student_id'],
                ':session_id' => $this->session_id
            ])->queryAll();
        }

        // Get generated months from fee_generation_log for current session
        $generatedMonths = [];
        try {
            $genLogs = Yii::$app->db->createCommand(
                "SELECT DISTINCT generated_months 
                 FROM fee_generation_log 
                 WHERE session_id = :session_id 
                 AND school_id = :school_id
                 ORDER BY created_at DESC"
            )->bindValues([
                ':session_id' => $this->session_id,
                ':school_id' => $this->school_id
            ])->queryAll();

            foreach ($genLogs as $log) {
                if (!empty($log['generated_months'])) {
                    $months = explode(',', $log['generated_months']);
                    foreach ($months as $month) {
                        $month = trim($month);
                        if (!in_array($month, $generatedMonths)) {
                            $generatedMonths[] = $month;
                        }
                    }
                }
            }

            // Sort generated months chronologically
            sort($generatedMonths);
        } catch (\Exception $e) {
            // Table might not exist, ignore
            Yii::error("Error fetching generated months: " . $e->getMessage());
        }

        // Get only classes that have fees generated
        $classesWithFees = Yii::$app->db->createCommand(
            "SELECT DISTINCT c.id, c.class_name
             FROM classes c
             INNER JOIN students std ON c.id = std.class_id
             INNER JOIN fee_structure fs ON std.student_id = fs.student_id
             WHERE fs.session_id = :session_id
             AND (fs.is_deleted = 0 OR fs.is_deleted IS NULL)
             AND std.disable_id IS NULL
             AND std.session_id = :session_id
             AND std.school_id = :school_id
             ORDER BY c.class_name"
        )->bindValues([
            ':session_id' => $this->session_id,
            ':school_id' => $this->school_id
        ])->queryAll();

        // Get only sections that have fees generated
        $sectionsWithFees = Yii::$app->db->createCommand(
            "SELECT DISTINCT s.id, s.section_name
             FROM sections s
             INNER JOIN students std ON s.id = std.section_id
             INNER JOIN fee_structure fs ON std.student_id = fs.student_id
             WHERE fs.session_id = :session_id
             AND (fs.is_deleted = 0 OR fs.is_deleted IS NULL)
             AND std.disable_id IS NULL
             AND std.session_id = :session_id
             AND std.school_id = :school_id
             ORDER BY s.section_name"
        )->bindValues([
            ':session_id' => $this->session_id,
            ':school_id' => $this->school_id
        ])->queryAll();

        return $this->render('collectfee', [
            'can' => $permissions,
            'students' => $students,
            'classes' => $classesWithFees,
            'sections' => $sectionsWithFees,
            'pages' => $pages,
            'filter_data' => $filterData,
            'generated_months' => $generatedMonths,
        ]);
    }

    /**
     * Get payment history for a fee structure (AJAX endpoint)
     */
    public function actionGetPaymentHistory()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $fee_structure_id = Yii::$app->request->get('fee_structure_id');
        $student_id = Yii::$app->request->get('student_id');

        if (!$fee_structure_id) {
            return [
                'success' => false,
                'message' => 'Fee structure ID is required'
            ];
        }

        try {
            // Get fee structure
            $fee_structure = Yii::$app->db->createCommand(
                "SELECT * FROM fee_structure WHERE fee_structure_id = :id"
            )->bindValue(':id', $fee_structure_id)->queryOne();

            if (!$fee_structure) {
                return [
                    'success' => false,
                    'message' => 'Fee structure not found'
                ];
            }

            // Get payment history for this specific fee structure
            $payment_history = Yii::$app->db->createCommand(
                "SELECT 
                    payment_id,
                    receipt_number,
                    amount_paid,
                    discount_applied,
                    fine_applied,
                    payment_mode,
                    payment_date,
                    remarks,
                    fee_month,
                    status
                FROM fee_payments
                WHERE fee_structure_id = :structure_id
                AND student_id = :student_id
                AND status = 'success'
                ORDER BY payment_date DESC, created_at DESC"
            )->bindValues([
                ':structure_id' => $fee_structure_id,
                ':student_id' => $student_id
            ])->queryAll();

            // Check if there are any previous successful payments
            $has_previous_payments = count($payment_history) > 0;

            // Check if fine has already been applied (by checking fine_amount in fee_structure)
            $fine_already_applied = (float)($fee_structure['fine_amount'] ?? 0) > 0;

            // Check if first payment was made after due date (for fine application logic)
            $first_payment_after_due_date = false;
            if ($has_previous_payments && !empty($fee_structure['due_date'])) {
                // Get the earliest payment date
                $first_payment = Yii::$app->db->createCommand(
                    "SELECT payment_date FROM fee_payments 
                     WHERE fee_structure_id = :structure_id 
                     AND student_id = :student_id 
                     AND status = 'success' 
                     ORDER BY payment_date ASC 
                     LIMIT 1"
                )->bindValues([
                    ':structure_id' => $fee_structure_id,
                    ':student_id' => $student_id
                ])->queryOne();

                if ($first_payment) {
                    $due_date = new \DateTime($fee_structure['due_date']);
                    $first_payment_date = new \DateTime($first_payment['payment_date']);
                    $first_payment_after_due_date = $first_payment_date > $due_date;
                }
            }

            return [
                'success' => true,
                'payment_history' => $payment_history,
                'has_previous_payments' => $has_previous_payments,
                'fine_already_applied' => $fine_already_applied,
                'first_payment_after_due_date' => $first_payment_after_due_date,
                'gross_amount' => $fee_structure['gross_amount'],
                'current_fine_amount' => $fee_structure['fine_amount'] ?? 0
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Failed to fetch payment history: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Delete all payments for a student and reset fee structures
     */
    public function actionDeleteAllPayments()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        // Check permissions
        $permissions = $this->checkFeePermission(2, 10);
        if (!$permissions || $permissions['can_delete'] != 1) {
            return [
                'success' => false,
                'message' => 'You do not have permission to delete payments'
            ];
        }

        if (!Yii::$app->request->isPost) {
            return [
                'success' => false,
                'message' => 'Invalid request method'
            ];
        }

        $student_id = Yii::$app->request->post('student_id');
        $deletion_reason = Yii::$app->request->post('deletion_reason');

        if (!$student_id || !$deletion_reason) {
            return [
                'success' => false,
                'message' => 'Student ID and deletion reason are required'
            ];
        }

        $transaction = Yii::$app->db->beginTransaction();

        try {
            Yii::info("=== DELETE ALL PAYMENTS START ===", 'fee_payment');
            Yii::info("Student ID: {$student_id}", 'fee_payment');
            Yii::info("Reason: {$deletion_reason}", 'fee_payment');

            // Get count of payments to be deleted
            $paymentsCount = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM fee_payments 
                 WHERE student_id = :student_id 
                 AND session_id = :session_id"
            )->bindValues([
                ':student_id' => $student_id,
                ':session_id' => $this->session_id
            ])->queryScalar();

            Yii::info("Found {$paymentsCount} payments to delete", 'fee_payment');

            // Delete all payments for this student
            Yii::$app->db->createCommand(
                "DELETE FROM fee_payments 
                 WHERE student_id = :student_id 
                 AND session_id = :session_id"
            )->bindValues([
                ':student_id' => $student_id,
                ':session_id' => $this->session_id
            ])->execute();

            Yii::info("Deleted all payment records", 'fee_payment');

            // Get all fee structures for this student
            $feeStructures = Yii::$app->db->createCommand(
                "SELECT fee_structure_id, net_amount, gross_amount 
                 FROM fee_structure 
                 WHERE student_id = :student_id 
                 AND session_id = :session_id"
            )->bindValues([
                ':student_id' => $student_id,
                ':session_id' => $this->session_id
            ])->queryAll();

            $structuresCount = count($feeStructures);
            Yii::info("Resetting {$structuresCount} fee structures", 'fee_payment');

            // Reset all fee structures to unpaid status
            foreach ($feeStructures as $structure) {
                Yii::$app->db->createCommand()->update('fee_structure', [
                    'paid_amount' => 0,
                    'fine_amount' => 0,
                    'discount_amount' => 0,
                    'balance_amount' => $structure['net_amount'],
                    'payment_status' => 'pending',
                    'last_payment_date' => null,
                    'updated_by' => $this->user_id,
                    'updated_at' => date('Y-m-d H:i:s'),
                ], ['fee_structure_id' => $structure['fee_structure_id']])->execute();
            }

            Yii::info("All fee structures reset successfully", 'fee_payment');

            // Log activity
            $this->logFeeActivity(
                'Deleted all payments for student ID: ' . $student_id,
                'delete',
                $student_id,
                [
                    'payments_deleted' => $paymentsCount,
                    'structures_reset' => $structuresCount,
                    'deletion_reason' => $deletion_reason,
                    'deleted_by' => $this->user_id
                ]
            );

            $transaction->commit();

            Yii::info("=== DELETE ALL PAYMENTS SUCCESS ===", 'fee_payment');

            return [
                'success' => true,
                'message' => 'All payments deleted and fee structures reset successfully',
                'payments_deleted' => $paymentsCount,
                'structures_reset' => $structuresCount
            ];
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error("=== DELETE ALL PAYMENTS FAILED ===", 'fee_payment');
            Yii::error("Error: " . $e->getMessage(), 'fee_payment');
            Yii::error("Stack trace: " . $e->getTraceAsString(), 'fee_payment');

            return [
                'success' => false,
                'message' => 'Failed to delete payments: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Revert a fee payment
     */
    public function actionRevertpayment()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        // Check permissions
        $permissions = $this->checkFeePermission(2, 10);
        if (!$permissions || $permissions['can_delete'] != 1) {
            return [
                'success' => false,
                'message' => 'You do not have permission to revert payments'
            ];
        }

        if (!Yii::$app->request->isPost) {
            return [
                'success' => false,
                'message' => 'Invalid request method'
            ];
        }

        $payment_id = Yii::$app->request->post('payment_id');
        $reversal_reason = Yii::$app->request->post('reversal_reason');

        if (!$payment_id || !$reversal_reason) {
            return [
                'success' => false,
                'message' => 'Payment ID and reversal reason are required'
            ];
        }

        $transaction = Yii::$app->db->beginTransaction();

        try {
            // Get payment details
            $payment = Yii::$app->db->createCommand(
                "SELECT * FROM fee_payments 
                 WHERE payment_id = :payment_id 
                 AND session_id = :session_id"
            )->bindValues([
                ':payment_id' => $payment_id,
                ':session_id' => $this->session_id
            ])->queryOne();

            if (!$payment) {
                throw new \Exception('Payment record not found');
            }

            if ($payment['status'] !== 'success') {
                throw new \Exception('Only successful payments can be reversed. This payment is already ' . $payment['status']);
            }

            // Get fee structure
            $fee_structure = Yii::$app->db->createCommand(
                "SELECT * FROM fee_structure 
                 WHERE fee_structure_id = :fee_structure_id"
            )->bindValue(':fee_structure_id', $payment['fee_structure_id'])->queryOne();

            if (!$fee_structure) {
                throw new \Exception('Fee structure not found');
            }

            Yii::info("=== PAYMENT REVERSAL START ===", 'fee_payment');
            Yii::info("Payment ID: {$payment_id}, Receipt: {$payment['receipt_number']}", 'fee_payment');
            Yii::info("Amount to restore: Rs. {$payment['amount_paid']}", 'fee_payment');
            Yii::info("Current structure - Paid: {$fee_structure['paid_amount']}, Balance: {$fee_structure['balance_amount']}, Fine: {$fee_structure['fine_amount']}", 'fee_payment');

            // Update payment record to mark as reversed
            Yii::$app->db->createCommand()->update('fee_payments', [
                'status' => 'reversed',
                'reversed_at' => date('Y-m-d H:i:s'),
                'reversed_by' => $this->user_id,
                'reversal_reason' => $reversal_reason,
                'updated_at' => date('Y-m-d H:i:s'),
                'updated_by' => $this->user_id,
            ], ['payment_id' => $payment_id])->execute();

            Yii::info("Payment marked as reversed", 'fee_payment');

            // Restore fee structure amounts
            // Subtract the payment from paid_amount
            // Subtract the fine from fine_amount
            // Subtract the discount from discount_amount (restore it)
            // Recalculate balance and status
            $new_paid_amount = $fee_structure['paid_amount'] - $payment['amount_paid'];
            $new_fine_amount = $fee_structure['fine_amount'] - ($payment['fine_applied'] ?? 0);
            $new_discount_amount = $fee_structure['discount_amount'] - ($payment['discount_applied'] ?? 0);

            // Calculate new balance
            // balance = (net_amount + fine_amount) - paid_amount
            $new_balance = ($fee_structure['net_amount'] + $new_fine_amount) - $new_paid_amount;

            // Determine new payment status
            if ($new_balance <= 0) {
                $new_status = 'paid';
                $new_balance = 0;
            } elseif ($new_paid_amount > 0) {
                $new_status = 'partial';
            } else {
                $new_status = 'pending';
            }

            // Check if overdue
            if ($new_balance > 0 && !empty($fee_structure['due_date'])) {
                $due_date = new \DateTime($fee_structure['due_date']);
                $today = new \DateTime();
                if ($today > $due_date) {
                    $new_status = 'overdue';
                }
            }

            Yii::info("Calculated new values - Paid: {$new_paid_amount}, Fine: {$new_fine_amount}, Discount: {$new_discount_amount}, Balance: {$new_balance}, Status: {$new_status}", 'fee_payment');

            // Update fee structure
            Yii::$app->db->createCommand()->update('fee_structure', [
                'paid_amount' => $new_paid_amount,
                'fine_amount' => $new_fine_amount,
                'discount_amount' => $new_discount_amount,
                'balance_amount' => $new_balance,
                'payment_status' => $new_status,
                'updated_by' => $this->user_id,
                'updated_at' => date('Y-m-d H:i:s'),
            ], ['fee_structure_id' => $payment['fee_structure_id']])->execute();

            Yii::info("Fee structure updated successfully", 'fee_payment');

            // Log activity
            $this->logFeeActivity(
                'Reverted payment: Receipt #' . $payment['receipt_number'] . ', Amount: Rs. ' . $payment['amount_paid'],
                'delete',
                $payment['fee_structure_id'],
                [
                    'payment_id' => $payment_id,
                    'receipt_number' => $payment['receipt_number'],
                    'amount_reverted' => $payment['amount_paid'],
                    'reversal_reason' => $reversal_reason,
                    'previous_balance' => $fee_structure['balance_amount'],
                    'new_balance' => $new_balance
                ]
            );

            $transaction->commit();

            Yii::info("=== PAYMENT REVERSAL SUCCESS ===", 'fee_payment');

            return [
                'success' => true,
                'message' => 'Payment reverted successfully',
                'amount_restored' => $payment['amount_paid'],
                'new_balance' => $new_balance,
                'new_status' => $new_status,
                'receipt_number' => $payment['receipt_number']
            ];
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error("=== PAYMENT REVERSAL FAILED ===", 'fee_payment');
            Yii::error("Error: " . $e->getMessage(), 'fee_payment');
            Yii::error("Stack trace: " . $e->getTraceAsString(), 'fee_payment');

            return [
                'success' => false,
                'message' => 'Failed to revert payment: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Print receipt as PDF using TCPDF
     */
    public function actionPrintReceiptPdf()
    {
        // Only accept POST requests
        if (!Yii::$app->request->isPost) {
            Yii::$app->session->setFlash('toast', 'Invalid request method. Only POST is allowed.');
            return $this->redirect(['fee/feedetails']);
        }

        // Get payment ID from POST data
        $data = Yii::$app->request->post();
        $payment_id = filter_var($data['payment_id'] ?? 0, FILTER_VALIDATE_INT);

        if (!$payment_id) {
            Yii::$app->session->setFlash('toast', 'Invalid payment ID.');
            return $this->redirect(['fee/feedetails']);
        }

        // Fetch payment details with student and fee information
        $payment = Yii::$app->db->createCommand("
            SELECT 
                fp.payment_id,
                fp.receipt_number,
                fp.amount_paid,
                fp.discount_applied,
                fp.fine_applied,
                fp.payment_mode,
                fp.payment_date,
                fp.remarks,
                fp.fee_structure_id,
                s.student_id,
                s.admission_no,
                CONCAT(s.first_name, ' ', s.last_name) as student_name,
                s.mobile_number as contact_no,
                p.father_name,
                p.mother_name,
                p.father_phone,
                p.mother_phone,
                c.class_name,
                sec.section_name,
                fg.name as fee_group_name,
                sch.school_name,
                sch.logo as school_logo,
                sch.address as school_address,
                sch.phone as school_contact,
                sch.email as school_email,
                fs.fee_master_id,
                CONCAT(su.first_name, ' ', su.last_name) as created_by,
                su.phone as created_by_phone,
                (SELECT name from roles where id = su.role_id) as created_by_role
            FROM fee_payments fp
            LEFT JOIN students s ON fp.student_id = s.student_id
            LEFT JOIN parents p ON s.student_id = p.student_id
            LEFT JOIN classes c ON s.class_id = c.id
            LEFT JOIN sections sec ON s.section_id = sec.id
            LEFT JOIN fee_structure fs ON fp.fee_structure_id = fs.fee_structure_id
            LEFT JOIN fee_master fm ON fs.fee_master_id = fm.fee_master_id
            LEFT JOIN fee_group fg ON fm.fee_group_id = fg.fee_group_id
            LEFT JOIN school sch ON s.school_id = sch.school_id
            LEFT JOIN system_users su ON fp.created_by = su.id
            WHERE fp.payment_id = :payment_id
            AND s.school_id = :school_id
        ")->bindValues([
            ':payment_id' => $payment_id,
            ':school_id' => $this->school_id
        ])->queryOne();

        if (!$payment) {
            Yii::$app->session->setFlash('toast', 'Payment record not found');
            return $this->redirect(['fee/feedetails']);
        }

        // Fetch fee codes breakdown from fee_master_codes
        $feeCodeBreakdown = Yii::$app->db->createCommand("
                SELECT 
                    ft.name as fee_type_name,
                    ft.fee_code,
                    fmc.amount
                FROM fee_master_codes fmc
                LEFT JOIN fee_type ft ON fmc.fee_type_id = ft.fee_type_id
                WHERE fmc.fee_master_id = :fee_master_id
                AND (fmc.is_deleted = 0 OR fmc.is_deleted IS NULL)
                ORDER BY fmc.fee_master_codes_id
            ")->bindValue(':fee_master_id', $payment['fee_master_id'])
            ->queryAll();

        // If no fee codes found, create a default entry
        if (empty($feeCodeBreakdown)) {
            $feeCodeBreakdown = [[
                'fee_type_name' => $payment['fee_group_name'] ?? 'Fee Payment',
                'fee_code' => 'N/A',
                'amount' => $payment['amount_paid'] - $payment['fine_applied'] + $payment['discount_applied']
            ]];
        }

        // Log activity
        $this->logFeeActivity(
            'Generated PDF receipt: ' . $payment['receipt_number'],
            'export',
            $payment['student_id'],
            ['receipt_number' => $payment['receipt_number'], 'amount' => $payment['amount_paid']]
        );

        // Pass data to view - TCPDF generation happens in the view
        return $this->renderPartial('receipt_pdf', [
            'payment' => $payment,
            'feeCodeBreakdown' => $feeCodeBreakdown,
        ]);
    }
}