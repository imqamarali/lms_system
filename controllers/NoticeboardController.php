<?php

namespace app\controllers;

date_default_timezone_set('Asia/Karachi');

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;
use yii\data\Pagination;

class NoticeboardController extends Controller
{
    public $school_id;
    public $session_id;
    public $user_id;
    public $role_id;

    // ========================================
    // NOTICEBOARD FEATURE ID CONSTANTS
    // ========================================
    const FEATURE_DASHBOARD = 9009;    // Noticeboard Dashboard
    const FEATURE_VIEW = 9010;         // View Notices
    const FEATURE_CREATE = 9011;       // Create Notice
    const FEATURE_EDIT = 9012;         // Edit Notice
    const FEATURE_DELETE = 9013;       // Delete Notice
    const FEATURE_MANAGE = 9014;       // Manage All Notices

    // Module ID for Noticeboard
    const MODULE_NOTICEBOARD = 127;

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
                    'delete' => ['post'],
                ],
            ],
        ];
    }

    public function beforeAction($action)
    {
        // Build action path for permission check
        $actionPath = 'noticeboard/' . $action->id;

        // Check if user is logged in
        if (Yii::$app->session->has('user_array') == NULL) {
            Yii::$app->session->setFlash('toast', 'Please login to access this page');
            $this->redirect(['site/index']);
            return false;
        }

        // Check if user has permission for this action
        if (Yii::$app->Permissions->checkMethod($actionPath)) {
            $this->enableCsrfValidation = false;
            return parent::beforeAction($action);
        } else {
            // User is logged in but doesn't have permission
            Yii::$app->session->setFlash('toast', 'You do not have permission to access this feature');
            $this->redirect(['site/index']);
            return false;
        }
    }

    // ========================================
    // HELPER METHODS
    // ========================================

    /**
     * Check if user has permission for specific Noticeboard action
     */
    private function checkNoticeboardPermission($feature_id, $action = 'can_view')
    {
        $permissions = Yii::$app->Component->CheckPermissions(self::MODULE_NOTICEBOARD, $feature_id)[0] ?? null;

        if (!$permissions) {
            return false;
        }

        return $permissions[$action] == '1';
    }

    /**
     * Log noticeboard activity
     */
    private function logActivity($description, $action_type, $ref_id = null, $additional_data = [])
    {
        Yii::$app->Component->Activitylog(
            $description,
            $action_type,
            $ref_id,
            'noticeboard',
            $additional_data
        );
    }

    // ========================================
    // DASHBOARD
    // ========================================

    /**
     * Noticeboard Dashboard
     */
    public function actionDashboard()
    {
        // Check permissions for dashboard feature
        if (!$this->checkNoticeboardPermission(self::FEATURE_DASHBOARD, 'can_view')) {
            Yii::$app->session->setFlash('toast', 'You do not have permission to access Noticeboard Dashboard');
            return $this->redirect(['site/index']);
        }

        // Check if user is Admin (role_id = 1) or Super Admin (role_id = 2)
        $isAdmin = in_array($this->role_id, [1, 2]);

        // Check if user is Teacher (role_id = 3)
        $isTeacher = ($this->role_id == 3);

        // Check if user is Student (role_id = 4)
        $isStudent = ($this->role_id == 4);

        // Get statistics based on role
        try {
            $stats = $this->getRoleBasedNoticeStats($isAdmin, $isTeacher, $isStudent);
        } catch (\Exception $e) {
            Yii::error("Error fetching noticeboard statistics: " . $e->getMessage(), __METHOD__);
            $stats = [
                'total_active' => 0,
                'total_urgent' => 0,
                'total_scheduled' => 0,
                'total_expired' => 0,
                'total_views' => 0,
                'my_notices' => 0,
            ];
        }

        // Get recent notices (role-based)
        $recentNotices = $this->getRecentNotices($isAdmin, $isTeacher, $isStudent);

        // Get category distribution
        $categoryDistribution = $this->getCategoryDistribution();

        // Get permissions for dashboard
        $permissions = Yii::$app->Component->CheckPermissions(self::MODULE_NOTICEBOARD, self::FEATURE_DASHBOARD)[0];

        // Log activity
        $this->logActivity('Viewed noticeboard dashboard', 'view', null, [
            'total_active' => $stats['total_active'],
            'total_urgent' => $stats['total_urgent'],
            'role_id' => $this->role_id
        ]);

        return $this->render('dashboard', [
            'can' => $permissions,
            'stats' => $stats,
            'recentNotices' => $recentNotices,
            'categoryDistribution' => $categoryDistribution,
            'isAdmin' => $isAdmin,
            'isTeacher' => $isTeacher,
            'isStudent' => $isStudent
        ]);
    }

    /**
     * Get role-based notice statistics
     */
    private function getRoleBasedNoticeStats($isAdmin, $isTeacher, $isStudent)
    {
        $stats = [];

        if ($isAdmin) {
            // Admin sees all school notices
            $stats['total_active'] = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM noticeboard 
                 WHERE school_id = :school_id 
                 AND is_deleted = 0 
                 AND is_active = 1 
                 AND start_date <= CURDATE() 
                 AND (end_date IS NULL OR end_date >= CURDATE())"
            )->bindValue(':school_id', $this->school_id)->queryScalar() ?: 0;

            $stats['total_urgent'] = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM noticeboard 
                 WHERE school_id = :school_id 
                 AND is_deleted = 0 
                 AND is_active = 1 
                 AND priority = 'urgent'
                 AND start_date <= CURDATE() 
                 AND (end_date IS NULL OR end_date >= CURDATE())"
            )->bindValue(':school_id', $this->school_id)->queryScalar() ?: 0;

            $stats['total_scheduled'] = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM noticeboard 
                 WHERE school_id = :school_id 
                 AND is_deleted = 0 
                 AND start_date > CURDATE()"
            )->bindValue(':school_id', $this->school_id)->queryScalar() ?: 0;

            $stats['total_expired'] = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM noticeboard 
                 WHERE school_id = :school_id 
                 AND is_deleted = 0 
                 AND end_date IS NOT NULL 
                 AND end_date < CURDATE()"
            )->bindValue(':school_id', $this->school_id)->queryScalar() ?: 0;

            $stats['total_views'] = Yii::$app->db->createCommand(
                "SELECT SUM(views_count) FROM noticeboard 
                 WHERE school_id = :school_id 
                 AND is_deleted = 0"
            )->bindValue(':school_id', $this->school_id)->queryScalar() ?: 0;

            $stats['my_notices'] = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM noticeboard 
                 WHERE school_id = :school_id 
                 AND created_by = :user_id 
                 AND is_deleted = 0"
            )->bindValues([
                ':school_id' => $this->school_id,
                ':user_id' => $this->user_id
            ])->queryScalar() ?: 0;
        } elseif ($isTeacher) {
            // Teacher sees notices targeted to them
            $stats['total_active'] = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM noticeboard 
                 WHERE school_id = :school_id 
                 AND is_deleted = 0 
                 AND is_active = 1 
                 AND (target_audience IN ('all', 'teachers'))
                 AND start_date <= CURDATE() 
                 AND (end_date IS NULL OR end_date >= CURDATE())"
            )->bindValue(':school_id', $this->school_id)->queryScalar() ?: 0;

            $stats['total_urgent'] = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM noticeboard 
                 WHERE school_id = :school_id 
                 AND is_deleted = 0 
                 AND is_active = 1 
                 AND priority = 'urgent'
                 AND (target_audience IN ('all', 'teachers'))
                 AND start_date <= CURDATE() 
                 AND (end_date IS NULL OR end_date >= CURDATE())"
            )->bindValue(':school_id', $this->school_id)->queryScalar() ?: 0;

            $stats['total_scheduled'] = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM noticeboard 
                 WHERE school_id = :school_id 
                 AND is_deleted = 0 
                 AND (target_audience IN ('all', 'teachers'))
                 AND start_date > CURDATE()"
            )->bindValue(':school_id', $this->school_id)->queryScalar() ?: 0;

            $stats['total_expired'] = 0;

            $stats['total_views'] = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM noticeboard_views 
                 WHERE school_id = :school_id 
                 AND user_id = :user_id"
            )->bindValues([
                ':school_id' => $this->school_id,
                ':user_id' => $this->user_id
            ])->queryScalar() ?: 0;

            $stats['my_notices'] = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM noticeboard 
                 WHERE school_id = :school_id 
                 AND created_by = :user_id 
                 AND is_deleted = 0"
            )->bindValues([
                ':school_id' => $this->school_id,
                ':user_id' => $this->user_id
            ])->queryScalar() ?: 0;
        } elseif ($isStudent) {
            // Student sees notices targeted to them or their class
            $stats['total_active'] = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM noticeboard 
                 WHERE school_id = :school_id 
                 AND is_deleted = 0 
                 AND is_active = 1 
                 AND (target_audience IN ('all', 'students'))
                 AND start_date <= CURDATE() 
                 AND (end_date IS NULL OR end_date >= CURDATE())"
            )->bindValue(':school_id', $this->school_id)->queryScalar() ?: 0;

            $stats['total_urgent'] = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM noticeboard 
                 WHERE school_id = :school_id 
                 AND is_deleted = 0 
                 AND is_active = 1 
                 AND priority = 'urgent'
                 AND (target_audience IN ('all', 'students'))
                 AND start_date <= CURDATE() 
                 AND (end_date IS NULL OR end_date >= CURDATE())"
            )->bindValue(':school_id', $this->school_id)->queryScalar() ?: 0;

            $stats['total_scheduled'] = 0;
            $stats['total_expired'] = 0;

            $stats['total_views'] = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM noticeboard_views 
                 WHERE school_id = :school_id 
                 AND user_id = :user_id"
            )->bindValues([
                ':school_id' => $this->school_id,
                ':user_id' => $this->user_id
            ])->queryScalar() ?: 0;

            $stats['my_notices'] = 0;
        } else {
            // Other roles
            $stats['total_active'] = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM noticeboard 
                 WHERE school_id = :school_id 
                 AND is_deleted = 0 
                 AND is_active = 1 
                 AND target_audience = 'all'
                 AND start_date <= CURDATE() 
                 AND (end_date IS NULL OR end_date >= CURDATE())"
            )->bindValue(':school_id', $this->school_id)->queryScalar() ?: 0;

            $stats['total_urgent'] = 0;
            $stats['total_scheduled'] = 0;
            $stats['total_expired'] = 0;
            $stats['total_views'] = 0;
            $stats['my_notices'] = 0;
        }

        return $stats;
    }

    /**
     * Get recent notices based on role
     */
    private function getRecentNotices($isAdmin, $isTeacher, $isStudent)
    {
        try {
            $limit = $isAdmin ? 10 : 5;

            if ($isAdmin) {
                return Yii::$app->db->createCommand("
                    SELECT 
                        n.*,
                        CONCAT(u.first_name, ' ', u.last_name) as created_by_name
                    FROM noticeboard n
                    LEFT JOIN system_users u ON n.created_by = u.id
                    WHERE n.school_id = :school_id
                    AND n.is_deleted = 0
                    ORDER BY n.created_at DESC
                    LIMIT :limit
                ")->bindValues([
                    ':school_id' => $this->school_id,
                    ':limit' => $limit
                ])->queryAll();
            } elseif ($isTeacher) {
                return Yii::$app->db->createCommand("
                    SELECT 
                        n.*,
                        CONCAT(u.first_name, ' ', u.last_name) as created_by_name
                    FROM noticeboard n
                    LEFT JOIN system_users u ON n.created_by = u.id
                    WHERE n.school_id = :school_id
                    AND n.is_deleted = 0
                    AND n.is_active = 1
                    AND (n.target_audience IN ('all', 'teachers'))
                    ORDER BY n.is_pinned DESC, n.priority DESC, n.created_at DESC
                    LIMIT :limit
                ")->bindValues([
                    ':school_id' => $this->school_id,
                    ':limit' => $limit
                ])->queryAll();
            } elseif ($isStudent) {
                return Yii::$app->db->createCommand("
                    SELECT 
                        n.*,
                        CONCAT(u.first_name, ' ', u.last_name) as created_by_name
                    FROM noticeboard n
                    LEFT JOIN system_users u ON n.created_by = u.id
                    WHERE n.school_id = :school_id
                    AND n.is_deleted = 0
                    AND n.is_active = 1
                    AND (n.target_audience IN ('all', 'students'))
                    AND n.start_date <= CURDATE()
                    AND (n.end_date IS NULL OR n.end_date >= CURDATE())
                    ORDER BY n.is_pinned DESC, n.priority DESC, n.created_at DESC
                    LIMIT :limit
                ")->bindValues([
                    ':school_id' => $this->school_id,
                    ':limit' => $limit
                ])->queryAll();
            } else {
                return Yii::$app->db->createCommand("
                    SELECT 
                        n.*,
                        CONCAT(u.first_name, ' ', u.last_name) as created_by_name
                    FROM noticeboard n
                    LEFT JOIN system_users u ON n.created_by = u.id
                    WHERE n.school_id = :school_id
                    AND n.is_deleted = 0
                    AND n.is_active = 1
                    AND n.target_audience = 'all'
                    ORDER BY n.is_pinned DESC, n.created_at DESC
                    LIMIT :limit
                ")->bindValues([
                    ':school_id' => $this->school_id,
                    ':limit' => $limit
                ])->queryAll();
            }
        } catch (\Exception $e) {
            Yii::error("Error fetching recent notices: " . $e->getMessage(), __METHOD__);
            return [];
        }
    }

    /**
     * Get category distribution
     */
    private function getCategoryDistribution()
    {
        try {
            return Yii::$app->db->createCommand("
                SELECT 
                    category,
                    COUNT(*) as count
                FROM noticeboard
                WHERE school_id = :school_id
                AND is_deleted = 0
                AND is_active = 1
                AND start_date <= CURDATE()
                AND (end_date IS NULL OR end_date >= CURDATE())
                GROUP BY category
                ORDER BY count DESC
            ")->bindValue(':school_id', $this->school_id)->queryAll();
        } catch (\Exception $e) {
            Yii::error("Error fetching category distribution: " . $e->getMessage(), __METHOD__);
            return [];
        }
    }

    // ========================================
    // NOTICES LISTING
    // ========================================

    /**
     * Display list of all notices
     */
    public function actionIndex()
    {
        if (!$this->checkNoticeboardPermission(self::FEATURE_VIEW, 'can_view')) {
            Yii::$app->session->setFlash('toast', 'You do not have permission to view noticeboard');
            return $this->redirect(['site/index']);
        }

        $permissions = Yii::$app->Component->CheckPermissions(self::MODULE_NOTICEBOARD, self::FEATURE_VIEW)[0];

        // Get filter parameters
        $category = Yii::$app->request->get('category', 'all');
        $priority = Yii::$app->request->get('priority', 'all');
        $search = Yii::$app->request->get('search', '');
        $status = Yii::$app->request->get('status', 'active');

        // Build query
        $query = "SELECT n.*, 
                         CONCAT(u.first_name, ' ', u.last_name) as created_by_name,
                         (SELECT COUNT(*) FROM noticeboard_views WHERE noticeboard_id = n.id) as total_views
                  FROM noticeboard n
                  LEFT JOIN system_users u ON n.created_by = u.id
                  WHERE n.school_id = :school_id 
                  AND n.is_deleted = 0";

        $params = [':school_id' => $this->school_id];

        // Apply filters
        if ($category !== 'all') {
            $query .= " AND n.category = :category";
            $params[':category'] = $category;
        }

        if ($priority !== 'all') {
            $query .= " AND n.priority = :priority";
            $params[':priority'] = $priority;
        }

        if ($status === 'active') {
            $query .= " AND n.is_active = 1 AND n.start_date <= CURDATE() AND (n.end_date IS NULL OR n.end_date >= CURDATE())";
        } elseif ($status === 'expired') {
            $query .= " AND n.end_date IS NOT NULL AND n.end_date < CURDATE()";
        } elseif ($status === 'scheduled') {
            $query .= " AND n.start_date > CURDATE()";
        } elseif ($status === 'inactive') {
            $query .= " AND n.is_active = 0";
        }

        if (!empty($search)) {
            $query .= " AND (n.title LIKE :search OR n.description LIKE :search)";
            $params[':search'] = '%' . $search . '%';
        }

        $query .= " ORDER BY n.is_pinned DESC, n.priority DESC, n.created_at DESC";

        // Get total count for pagination
        $countQuery = "SELECT COUNT(*) FROM noticeboard n WHERE n.school_id = :school_id AND n.is_deleted = 0";
        if ($category !== 'all') $countQuery .= " AND n.category = '$category'";
        if ($priority !== 'all') $countQuery .= " AND n.priority = '$priority'";

        $totalCount = Yii::$app->db->createCommand($countQuery)
            ->bindValue(':school_id', $this->school_id)
            ->queryScalar();

        // Pagination
        $pagination = new Pagination([
            'totalCount' => $totalCount,
            'pageSize' => 10,
        ]);

        $query .= " LIMIT " . $pagination->limit . " OFFSET " . $pagination->offset;

        $notices = Yii::$app->db->createCommand($query)
            ->bindValues($params)
            ->queryAll();

        // Get statistics (using simple stats for index page)
        $stats = [
            'total_active' => Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM noticeboard 
                 WHERE school_id = :school_id AND is_deleted = 0 AND is_active = 1 
                 AND start_date <= CURDATE() AND (end_date IS NULL OR end_date >= CURDATE())"
            )->bindValue(':school_id', $this->school_id)->queryScalar() ?: 0,

            'urgent' => Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM noticeboard 
                 WHERE school_id = :school_id AND is_deleted = 0 AND is_active = 1 
                 AND priority = 'urgent' AND start_date <= CURDATE() 
                 AND (end_date IS NULL OR end_date >= CURDATE())"
            )->bindValue(':school_id', $this->school_id)->queryScalar() ?: 0,

            'scheduled' => Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM noticeboard 
                 WHERE school_id = :school_id AND is_deleted = 0 AND start_date > CURDATE()"
            )->bindValue(':school_id', $this->school_id)->queryScalar() ?: 0,

            'total_views' => Yii::$app->db->createCommand(
                "SELECT SUM(views_count) FROM noticeboard 
                 WHERE school_id = :school_id AND is_deleted = 0"
            )->bindValue(':school_id', $this->school_id)->queryScalar() ?: 0,
        ];

        // Activity log
        $this->logActivity(
            'Viewed noticeboard list',
            'view',
            null,
            ['filters' => compact('category', 'priority', 'status', 'search')]
        );

        return $this->render('index', [
            'notices' => $notices,
            'pagination' => $pagination,
            'permissions' => $permissions,
            'stats' => $stats,
            'category' => $category,
            'priority' => $priority,
            'search' => $search,
            'status' => $status,
        ]);
    }

    /**
     * View single notice
     */
    public function actionView($id)
    {
        if (!$this->checkNoticeboardPermission(self::FEATURE_VIEW, 'can_view')) {
            Yii::$app->session->setFlash('toast', 'You do not have permission to view notices');
            return $this->redirect(['site/index']);
        }

        $permissions = Yii::$app->Component->CheckPermissions(self::MODULE_NOTICEBOARD, self::FEATURE_VIEW)[0];
        $notice = Yii::$app->db->createCommand(
            "SELECT n.*, 
                    CONCAT(u.first_name, ' ', u.last_name) as created_by_name,
                    u.role_id as creator_role
             FROM noticeboard n
             LEFT JOIN system_users u ON n.created_by = u.id
             WHERE n.id = :id 
             AND n.school_id = :school_id 
             AND n.is_deleted = 0"
        )->bindValues([
            ':id' => $id,
            ':school_id' => $this->school_id
        ])->queryOne();

        if (!$notice) {
            throw new NotFoundHttpException('The requested notice does not exist.');
        }

        // Track view
        $this->trackNoticeView($id);

        // Update views count
        Yii::$app->db->createCommand()
            ->update('noticeboard', [
                'views_count' => $notice['views_count'] + 1
            ], ['id' => $id])
            ->execute();

        // Get target classes and sections if applicable
        $targetClasses = [];
        $targetSections = [];

        if ($notice['target_audience'] === 'specific') {
            if (!empty($notice['target_class_ids'])) {
                $classIds = explode(',', $notice['target_class_ids']);
                $targetClasses = Yii::$app->db->createCommand(
                    "SELECT * FROM classes WHERE id IN (" . implode(',', array_map('intval', $classIds)) . ")"
                )->queryAll();
            }

            if (!empty($notice['target_section_ids'])) {
                $sectionIds = explode(',', $notice['target_section_ids']);
                $targetSections = Yii::$app->db->createCommand(
                    "SELECT * FROM sections WHERE id IN (" . implode(',', array_map('intval', $sectionIds)) . ")"
                )->queryAll();
            }
        }

        // Activity log
        $this->logActivity(
            'Viewed notice: ' . $notice['title'],
            'view',
            $id,
            ['title' => $notice['title'], 'category' => $notice['category']]
        );

        return $this->render('view', [
            'notice' => $notice,
            'permissions' => $permissions,
            'targetClasses' => $targetClasses,
            'targetSections' => $targetSections,
        ]);
    }

    /**
     * Create new notice
     */
    public function actionCreate()
    {
        if (!$this->checkNoticeboardPermission(self::FEATURE_CREATE, 'can_add')) {
            Yii::$app->session->setFlash('toast', 'You do not have permission to create notices');
            return $this->redirect(['noticeboard/dashboard']);
        }

        $permissions = Yii::$app->Component->CheckPermissions(self::MODULE_NOTICEBOARD, self::FEATURE_CREATE)[0];

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();

            // Validation
            $errors = [];
            if (empty($post['title'])) {
                $errors[] = 'Title is required';
            }
            if (empty($post['description'])) {
                $errors[] = 'Description is required';
            }
            if (empty($post['start_date'])) {
                $errors[] = 'Start date is required';
            }

            if (empty($errors)) {
                $transaction = Yii::$app->db->beginTransaction();
                try {
                    // Handle file upload
                    $attachmentPath = null;
                    $attachmentName = null;
                    $file = UploadedFile::getInstanceByName('attachment');

                    if ($file) {
                        $uploadDir = Yii::getAlias('@app/web/uploads/noticeboard/');
                        if (!is_dir($uploadDir)) {
                            mkdir($uploadDir, 0777, true);
                        }

                        $fileName = time() . '_' . $file->baseName . '.' . $file->extension;
                        $filePath = $uploadDir . $fileName;

                        if ($file->saveAs($filePath)) {
                            $attachmentPath = 'uploads/noticeboard/' . $fileName;
                            $attachmentName = $file->name;
                        }
                    }

                    // Prepare target IDs
                    $targetClassIds = null;
                    $targetSectionIds = null;

                    if ($post['target_audience'] === 'specific') {
                        if (!empty($post['target_classes'])) {
                            $targetClassIds = implode(',', $post['target_classes']);
                        }
                        if (!empty($post['target_sections'])) {
                            $targetSectionIds = implode(',', $post['target_sections']);
                        }
                    }

                    // Insert notice
                    Yii::$app->db->createCommand()->insert('noticeboard', [
                        'school_id' => $this->school_id,
                        'title' => $post['title'],
                        'description' => $post['description'],
                        'category' => $post['category'],
                        'priority' => $post['priority'],
                        'target_audience' => $post['target_audience'],
                        'target_class_ids' => $targetClassIds,
                        'target_section_ids' => $targetSectionIds,
                        'start_date' => $post['start_date'],
                        'end_date' => !empty($post['end_date']) ? $post['end_date'] : null,
                        'attachment_path' => $attachmentPath,
                        'attachment_name' => $attachmentName,
                        'is_active' => isset($post['is_active']) ? 1 : 0,
                        'is_pinned' => isset($post['is_pinned']) ? 1 : 0,
                        'created_by' => $this->user_id,
                    ])->execute();

                    $noticeId = Yii::$app->db->getLastInsertID();

                    // Create notifications for target audience
                    $this->createNotifications($noticeId, $post['target_audience'], $targetClassIds, $targetSectionIds);

                    $transaction->commit();

                    // Activity log
                    $this->logActivity(
                        'Created new notice: ' . $post['title'],
                        'create',
                        $noticeId,
                        [
                            'title' => $post['title'],
                            'category' => $post['category'],
                            'priority' => $post['priority'],
                            'target_audience' => $post['target_audience']
                        ]
                    );

                    Yii::$app->session->setFlash('success', 'Notice created successfully!');
                    return $this->redirect(['view', 'id' => $noticeId]);
                } catch (\Exception $e) {
                    $transaction->rollBack();
                    Yii::$app->session->setFlash('error', 'Error creating notice: ' . $e->getMessage());
                }
            } else {
                foreach ($errors as $error) {
                    Yii::$app->session->setFlash('error', $error);
                }
            }
        }

        // Get classes and sections for targeting
        $classes = Yii::$app->db->createCommand(
            "SELECT * FROM classes WHERE school_id = :school_id  ORDER BY class_name"
        )->bindValue(':school_id', $this->school_id)->queryAll();

        $sections = Yii::$app->db->createCommand(
            "SELECT * FROM sections WHERE school_id = :school_id  ORDER BY section_name"
        )->bindValue(':school_id', $this->school_id)->queryAll();

        return $this->render('create', [
            'permissions' => $permissions,
            'classes' => $classes,
            'sections' => $sections,
        ]);
    }

    /**
     * Edit existing notice
     */
    public function actionEdit($id)
    {
        if (!$this->checkNoticeboardPermission(self::FEATURE_EDIT, 'can_edit')) {
            Yii::$app->session->setFlash('toast', 'You do not have permission to edit notices');
            return $this->redirect(['noticeboard/dashboard']);
        }

        $permissions = Yii::$app->Component->CheckPermissions(self::MODULE_NOTICEBOARD, self::FEATURE_EDIT)[0];

        $notice = Yii::$app->db->createCommand(
            "SELECT * FROM noticeboard 
             WHERE id = :id 
             AND school_id = :school_id 
             AND is_deleted = 0"
        )->bindValues([
            ':id' => $id,
            ':school_id' => $this->school_id
        ])->queryOne();

        if (!$notice) {
            throw new NotFoundHttpException('The requested notice does not exist.');
        }

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();

            // Validation
            $errors = [];
            if (empty($post['title'])) {
                $errors[] = 'Title is required';
            }
            if (empty($post['description'])) {
                $errors[] = 'Description is required';
            }

            if (empty($errors)) {
                $transaction = Yii::$app->db->beginTransaction();
                try {
                    // Handle file upload
                    $attachmentPath = $notice['attachment_path'];
                    $attachmentName = $notice['attachment_name'];
                    $file = UploadedFile::getInstanceByName('attachment');

                    if ($file) {
                        // Delete old file if exists
                        if ($attachmentPath && file_exists(Yii::getAlias('@app/web/' . $attachmentPath))) {
                            unlink(Yii::getAlias('@app/web/' . $attachmentPath));
                        }

                        $uploadDir = Yii::getAlias('@app/web/uploads/noticeboard/');
                        if (!is_dir($uploadDir)) {
                            mkdir($uploadDir, 0777, true);
                        }

                        $fileName = time() . '_' . $file->baseName . '.' . $file->extension;
                        $filePath = $uploadDir . $fileName;

                        if ($file->saveAs($filePath)) {
                            $attachmentPath = 'uploads/noticeboard/' . $fileName;
                            $attachmentName = $file->name;
                        }
                    }

                    // Handle attachment removal
                    if (isset($post['remove_attachment']) && $post['remove_attachment'] == 1) {
                        if ($attachmentPath && file_exists(Yii::getAlias('@app/web/' . $attachmentPath))) {
                            unlink(Yii::getAlias('@app/web/' . $attachmentPath));
                        }
                        $attachmentPath = null;
                        $attachmentName = null;
                    }

                    // Prepare target IDs
                    $targetClassIds = null;
                    $targetSectionIds = null;

                    if ($post['target_audience'] === 'specific') {
                        if (!empty($post['target_classes'])) {
                            $targetClassIds = implode(',', $post['target_classes']);
                        }
                        if (!empty($post['target_sections'])) {
                            $targetSectionIds = implode(',', $post['target_sections']);
                        }
                    }

                    // Update notice
                    Yii::$app->db->createCommand()->update('noticeboard', [
                        'title' => $post['title'],
                        'description' => $post['description'],
                        'category' => $post['category'],
                        'priority' => $post['priority'],
                        'target_audience' => $post['target_audience'],
                        'target_class_ids' => $targetClassIds,
                        'target_section_ids' => $targetSectionIds,
                        'start_date' => $post['start_date'],
                        'end_date' => !empty($post['end_date']) ? $post['end_date'] : null,
                        'attachment_path' => $attachmentPath,
                        'attachment_name' => $attachmentName,
                        'is_active' => isset($post['is_active']) ? 1 : 0,
                        'is_pinned' => isset($post['is_pinned']) ? 1 : 0,
                    ], ['id' => $id])->execute();

                    $transaction->commit();

                    // Activity log
                    $this->logActivity(
                        'Updated notice: ' . $post['title'],
                        'update',
                        $id,
                        [
                            'title' => $post['title'],
                            'category' => $post['category'],
                            'priority' => $post['priority']
                        ]
                    );

                    Yii::$app->session->setFlash('success', 'Notice updated successfully!');
                    return $this->redirect(['view', 'id' => $id]);
                } catch (\Exception $e) {
                    $transaction->rollBack();
                    Yii::$app->session->setFlash('error', 'Error updating notice: ' . $e->getMessage());
                }
            } else {
                foreach ($errors as $error) {
                    Yii::$app->session->setFlash('error', $error);
                }
            }
        }

        // Get classes and sections for targeting
        $classes = Yii::$app->db->createCommand(
            "SELECT * FROM classes WHERE school_id = :school_id  ORDER BY class_name"
        )->bindValue(':school_id', $this->school_id)->queryAll();

        $sections = Yii::$app->db->createCommand(
            "SELECT * FROM sections WHERE school_id = :school_id  ORDER BY section_name"
        )->bindValue(':school_id', $this->school_id)->queryAll();

        return $this->render('edit', [
            'notice' => $notice,
            'permissions' => $permissions,
            'classes' => $classes,
            'sections' => $sections,
        ]);
    }

    /**
     * Delete notice
     */
    public function actionDelete($id)
    {
        if (!$this->checkNoticeboardPermission(self::FEATURE_DELETE, 'can_delete')) {
            Yii::$app->session->setFlash('toast', 'You do not have permission to delete notices');
            return $this->redirect(['noticeboard/dashboard']);
        }

        $permissions = Yii::$app->Component->CheckPermissions(self::MODULE_NOTICEBOARD, self::FEATURE_DELETE)[0];

        $notice = Yii::$app->db->createCommand(
            "SELECT * FROM noticeboard 
             WHERE id = :id 
             AND school_id = :school_id 
             AND is_deleted = 0"
        )->bindValues([
            ':id' => $id,
            ':school_id' => $this->school_id
        ])->queryOne();

        if (!$notice) {
            throw new NotFoundHttpException('The requested notice does not exist.');
        }

        // Soft delete
        Yii::$app->db->createCommand()
            ->update('noticeboard', [
                'is_deleted' => 1,
                'is_active' => 0
            ], ['id' => $id])
            ->execute();

        // Activity log
        $this->logActivity(
            'Deleted notice: ' . $notice['title'],
            'delete',
            $id,
            [
                'title' => $notice['title'],
                'category' => $notice['category']
            ]
        );

        Yii::$app->session->setFlash('success', 'Notice deleted successfully!');
        return $this->redirect(['index']);
    }

    /**
     * Toggle pin status
     */
    public function actionTogglePin($id)
    {
        $notice = Yii::$app->db->createCommand(
            "SELECT * FROM noticeboard 
             WHERE id = :id 
             AND school_id = :school_id 
             AND is_deleted = 0"
        )->bindValues([
            ':id' => $id,
            ':school_id' => $this->school_id
        ])->queryOne();

        if ($notice) {
            $newPinStatus = $notice['is_pinned'] ? 0 : 1;

            Yii::$app->db->createCommand()
                ->update('noticeboard', [
                    'is_pinned' => $newPinStatus
                ], ['id' => $id])
                ->execute();

            // Activity log
            $this->logActivity(
                ($newPinStatus ? 'Pinned' : 'Unpinned') . ' notice: ' . $notice['title'],
                'update',
                $id,
                ['title' => $notice['title'], 'is_pinned' => $newPinStatus]
            );

            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => true, 'is_pinned' => $newPinStatus];
        }

        Yii::$app->response->format = Response::FORMAT_JSON;
        return ['success' => false, 'message' => 'Notice not found'];
    }

    /**
     * Toggle active status
     */
    public function actionToggleStatus($id)
    {
        $notice = Yii::$app->db->createCommand(
            "SELECT * FROM noticeboard 
             WHERE id = :id 
             AND school_id = :school_id 
             AND is_deleted = 0"
        )->bindValues([
            ':id' => $id,
            ':school_id' => $this->school_id
        ])->queryOne();

        if ($notice) {
            $newStatus = $notice['is_active'] ? 0 : 1;

            Yii::$app->db->createCommand()
                ->update('noticeboard', [
                    'is_active' => $newStatus
                ], ['id' => $id])
                ->execute();

            // Activity log
            $this->logActivity(
                ($newStatus ? 'Activated' : 'Deactivated') . ' notice: ' . $notice['title'],
                'update',
                $id,
                ['title' => $notice['title'], 'is_active' => $newStatus]
            );

            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => true, 'is_active' => $newStatus];
        }

        Yii::$app->response->format = Response::FORMAT_JSON;
        return ['success' => false, 'message' => 'Notice not found'];
    }


    /**
     * Track notice view
     */
    private function trackNoticeView($noticeId)
    {
        $userId = $this->user_id;
        $userType = $this->determineUserType();
        $ipAddress = Yii::$app->request->userIP;

        // Check if already viewed today
        $viewed = Yii::$app->db->createCommand(
            "SELECT id FROM noticeboard_views 
             WHERE noticeboard_id = :notice_id 
             AND user_id = :user_id 
             AND DATE(viewed_at) = CURDATE()"
        )->bindValues([
            ':notice_id' => $noticeId,
            ':user_id' => $userId
        ])->queryOne();

        if (!$viewed) {
            Yii::$app->db->createCommand()->insert('noticeboard_views', [
                'noticeboard_id' => $noticeId,
                'school_id' => $this->school_id,
                'user_id' => $userId,
                'user_type' => $userType,
                'ip_address' => $ipAddress,
            ])->execute();
        }
    }

    /**
     * Create notifications for target audience
     */
    private function createNotifications($noticeId, $targetAudience, $targetClassIds = null, $targetSectionIds = null)
    {
        // This is a placeholder - implement based on your user structure
        // You would query students/teachers/staff based on target audience
        // and insert records into noticeboard_notifications table

        // Example implementation:
        /*
        $users = []; // Get users based on target audience
        
        foreach ($users as $user) {
            Yii::$app->db->createCommand()->insert('noticeboard_notifications', [
                'noticeboard_id' => $noticeId,
                'school_id' => $this->school_id,
                'user_id' => $user['id'],
                'user_type' => $user['type'], // student, teacher, staff, parent, admin
                'is_read' => 0,
                'is_sent' => 0,
            ])->execute();
        }
        */
    }

    /**
     * Determine user type from role
     */
    private function determineUserType()
    {
        $roleId = $this->role_id;

        // Adjust these role IDs based on your system
        if ($roleId == 1 || $roleId == 2) {
            return 'admin';
        } elseif ($roleId == 3) {
            return 'teacher';
        } elseif ($roleId == 4) {
            return 'student';
        } elseif ($roleId == 5) {
            return 'parent';
        } else {
            return 'staff';
        }
    }
}