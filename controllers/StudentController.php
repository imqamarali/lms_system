<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;

class StudentController extends Controller
{
    public $school_id;
    protected $current_permissions = null; // Store current action permissions

    public function init()
    {
        parent::init();
        $school_id = Yii::$app->Component->School_id();
        $this->school_id = $school_id;
        $modules = array(
            array('id' => '97', 'name' => 'Dashboard', 'icon' => 'fa fa-television', 'description' => 'Dashboard module', 'link' => 'student/dashboard', 'active' => '1', 'order_by' => '1', 'created_at' => '2025-03-15 09:22:01', 'school_id' => '1', 'type' => '2'),
            array('id' => '98', 'name' => 'My Profile', 'icon' => 'fa fa-user-plus ftlayer', 'description' => 'Student profile details', 'link' => 'student/profile', 'active' => '1', 'order_by' => '2', 'created_at' => '2025-03-15 09:22:01', 'school_id' => '1', 'type' => '2'),
            array('id' => '99', 'name' => 'Fees', 'icon' => 'fa fa-money ftlayer', 'description' => 'Student fees information', 'link' => 'student/fee', 'active' => '1', 'order_by' => '8', 'created_at' => '2025-03-15 09:22:01', 'school_id' => '1', 'type' => '2'),
            array('id' => '100', 'name' => 'Documents', 'icon' => 'fa fa-file-video-o ftlayer', 'description' => 'Mange Documents of Student', 'link' => 'student/documents', 'active' => '1', 'order_by' => '9', 'created_at' => '2025-03-15 09:22:01', 'school_id' => '1', 'type' => '2'),
            array('id' => '101', 'name' => 'Zoom Classes', 'icon' => 'ace-icon fa fa-folder fa-download ftlayer', 'description' => 'Join Zoom classes', 'link' => 'student/zoom', 'active' => '1', 'order_by' => '10', 'created_at' => '2025-03-15 09:22:01', 'school_id' => '1', 'type' => '2'),
            array('id' => '102', 'name' => 'Gmeet Classes', 'icon' => 'fa fa-video-camera ftlayer', 'description' => 'Join Google Meet classes', 'link' => 'student/meet', 'active' => '1', 'order_by' => '11', 'created_at' => '2025-03-15 09:22:01', 'school_id' => '1', 'type' => '2'),
            array('id' => '103', 'name' => 'Class Timetable', 'icon' => 'fa fa-calendar-plus-o ftlayer', 'description' => 'View class timetable', 'link' => 'student/timetable', 'active' => '1', 'order_by' => '4', 'created_at' => '2025-03-15 09:22:01', 'school_id' => '1', 'type' => '2'),
            array('id' => '104', 'name' => 'Syllabus', 'icon' => 'fa fa-list-ol ftlayer', 'description' => 'Syllabus completion status', 'link' => 'student/syllabus', 'active' => '1', 'order_by' => '12', 'created_at' => '2025-03-15 09:22:01', 'school_id' => '1', 'type' => '2'),
            array('id' => '106', 'name' => 'Online Exam', 'icon' => 'fa fa-rss ftlayer', 'description' => 'Take online exams', 'link' => 'student/onlineexam', 'active' => '1', 'order_by' => '7', 'created_at' => '2025-03-15 09:22:01', 'school_id' => '1', 'type' => '2'),
            array('id' => '107', 'name' => 'Apply Leave', 'icon' => 'fa fa-check-square ftlayer', 'description' => 'Leave application form', 'link' => 'student/apply-leave', 'active' => '1', 'order_by' => '15', 'created_at' => '2025-03-15 09:22:01', 'school_id' => '1', 'type' => '2'),
            array('id' => '108', 'name' => 'Chats', 'icon' => 'fa fa-comments-o', 'description' => 'Manage Internal Chattings', 'link' => 'student/chats', 'active' => '1', 'order_by' => '5', 'created_at' => '2025-03-15 09:22:01', 'school_id' => '1', 'type' => '2'),
            array('id' => '109', 'name' => 'Download Center', 'icon' => 'fa fa-download ftlayer', 'description' => 'Download study content', 'link' => 'student/download', 'active' => '1', 'order_by' => '4', 'created_at' => '2025-03-15 09:22:01', 'school_id' => '1', 'type' => '2'),
            array('id' => '110', 'name' => 'My Attendance', 'icon' => 'fa fa-calendar-check-o ftlayer', 'description' => 'View attendance', 'link' => 'student/attendance', 'active' => '1', 'order_by' => '5', 'created_at' => '2025-03-15 09:22:01', 'school_id' => '1', 'type' => '2'),
            array('id' => '111', 'name' => 'Exams', 'icon' => 'fa fa-map-o ftlayer', 'description' => 'Internal exam module', 'link' => 'student/exams', 'active' => '1', 'order_by' => '6', 'created_at' => '2025-03-15 09:22:01', 'school_id' => '1', 'type' => '2'),
            array('id' => '112', 'name' => 'Notice Board', 'icon' => 'fa fa-envelope ftlayer', 'description' => 'View notices and announcements', 'link' => 'student/notices', 'active' => '1', 'order_by' => '3', 'created_at' => '2025-03-15 09:22:01', 'school_id' => '1', 'type' => '2'),
            array('id' => '113', 'name' => 'Teachers Reviews', 'icon' => 'fa fa-user-secret ftlayer', 'description' => 'Teacher feedback and reviews', 'link' => 'student/remarks', 'active' => '1', 'order_by' => '13', 'created_at' => '2025-03-15 09:22:01', 'school_id' => '1', 'type' => '2'),
            array('id' => '114', 'name' => 'Library Visit', 'icon' => 'fa fa-book ftlayer', 'description' => 'Library books and issued items', 'link' => 'student/library', 'active' => '1', 'order_by' => '14', 'created_at' => '2025-03-15 09:22:01', 'school_id' => '1', 'type' => '2')
        );
    }

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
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
        // Check if user is logged in
        if (Yii::$app->session->has('user_array') == NULL) {
            $this->redirect(['site/index']);
            return false;
        }

        // Check if user is a student (role_id = 4)
        $user_role_id = Yii::$app->session->get('user_array')['role_id'] ?? null;
        if ($user_role_id != 4) {
            Yii::$app->session->setFlash('error', 'Access denied. Student access only.');
            $this->redirect(['site/index']);
            return false;
        }

        // Check permissions for the action
        $action_id = $action->id;

        // Skip permission check for certain actions (like payment callbacks)
        $no_permission_actions = ['payment-callback', 'paymentcallback', 'stripe-payment-return', 'stripepaymentreturn'];
        $normalized_action_id = strtolower(preg_replace('/(?<!^)[A-Z]/', '-$0', $action_id));
        if (in_array($normalized_action_id, $no_permission_actions) || in_array($action_id, $no_permission_actions)) {
            $this->enableCsrfValidation = false;
            return parent::beforeAction($action);
        }

        $permission_type = $this->getPermissionTypeForAction($action_id);

        if ($permission_type) {
            $module_id = $this->getModuleIdForAction($action_id);
            if ($module_id) {
                $permissions = $this->check_permissions($module_id, $permission_type, $action_id);
                if ($permissions === false) {
                    return false; // Permission check failed, redirect already handled
                }
                // Store current permissions for this action
                $this->current_permissions = $permissions;
            } else {
                // Module not found - log this as well
                $this->logRestrictedAccess(0, $permission_type, $action_id, null, 'Module not found in database');
            }
        }

        $this->enableCsrfValidation = false;
        return parent::beforeAction($action);
    }

    /**
     * Check permissions for a module
     * @param int $module_id The module ID
     * @param string $flag The permission type: 'view', 'add', 'edit', 'delete'
     * @param string $action_id The action ID for logging
     * @return array|false Returns permissions array or false if access denied
     */
    private function check_permissions($module_id, $flag = 'view', $action_id = '')
    {
        $user_array = Yii::$app->session->get('user_array');
        $user_id = $user_array['id'] ?? null;
        $student_id = null;

        // Get student_id for logging
        if ($user_id) {
            try {
                $studentData = Yii::$app->db->createCommand(
                    "SELECT referance as student_id FROM system_users 
                     WHERE id = :user_id AND role_id = 4 LIMIT 1"
                )->bindValue(':user_id', $user_id)->queryOne();
                $student_id = $studentData['student_id'] ?? null;
            } catch (\Exception $e) {
                // Continue without student_id
            }
        }

        $permissions = Yii::$app->Component->CheckStudentPermissions($module_id);

        if (empty($permissions)) {
            // Log restricted access attempt
            $this->logRestrictedAccess($module_id, $flag, $action_id, $student_id, 'No permissions found for module');

            Yii::$app->session->setFlash('toast', 'You do not have permission for this module.');
            $this->redirect(['site/index']);
            return false;
        }

        $permission_denied = false;
        $denied_reason = '';

        if ($flag == 'view') {
            if ($permissions['can_view'] == '0' || $permissions['can_view'] == 0) {
                $permission_denied = true;
                $denied_reason = 'View permission denied';
            }
        } else if ($flag == 'add') {
            if ($permissions['can_add'] == '0' || $permissions['can_add'] == 0) {
                $permission_denied = true;
                $denied_reason = 'Add permission denied';
            }
        } else if ($flag == 'edit') {
            if ($permissions['can_edit'] == '0' || $permissions['can_edit'] == 0) {
                $permission_denied = true;
                $denied_reason = 'Edit permission denied';
            }
        } else if ($flag == 'delete') {
            if ($permissions['can_delete'] == '0' || $permissions['can_delete'] == 0) {
                $permission_denied = true;
                $denied_reason = 'Delete permission denied';
            }
        }

        if ($permission_denied) {
            // Log restricted access attempt
            $this->logRestrictedAccess($module_id, $flag, $action_id, $student_id, $denied_reason);

            $messages = [
                'view' => 'You do not have permission to view this module.',
                'add' => 'You do not have permission to add records.',
                'edit' => 'You do not have permission to edit records.',
                'delete' => 'You do not have permission to delete records.'
            ];

            Yii::$app->session->setFlash('toast', $messages[$flag] ?? 'You do not have permission for this action.');
            $this->redirect(['site/index']);
            return false;
        }

        // Store permissions in session for later use
        Yii::$app->session->set('current_module_permissions_' . $module_id, $permissions);

        return $permissions;
    }

    /**
     * Log restricted access attempts
     * @param int $module_id The module ID
     * @param string $permission_type The permission type that was denied
     * @param string $action_id The action ID
     * @param int|null $student_id The student ID
     * @param string $reason The reason for denial
     */
    private function logRestrictedAccess($module_id, $permission_type, $action_id, $student_id = null, $reason = '')
    {
        try {
            // Get module name
            $module = Yii::$app->db->createCommand(
                "SELECT name FROM modules WHERE id = :module_id LIMIT 1"
            )->bindValue(':module_id', $module_id)->queryOne();

            $module_name = $module['name'] ?? 'Unknown Module';

            // Log to activity log
            Yii::$app->Component->Activitylog(
                "Restricted access attempt: {$module_name} ({$permission_type}) - {$reason}",
                'restricted',
                $student_id,
                'student',
                [
                    'module_id' => $module_id,
                    'module_name' => $module_name,
                    'permission_type' => $permission_type,
                    'action_id' => $action_id,
                    'reason' => $reason,
                    'ip_address' => Yii::$app->request->userIP ?? 'unknown',
                    'user_agent' => Yii::$app->request->userAgent ?? 'unknown'
                ]
            );
        } catch (\Exception $e) {
            Yii::error('Error logging restricted access: ' . $e->getMessage());
        }
    }

    /**
     * Get module ID for a given action
     * @param string $action_id The action ID (in camelCase format from Yii2)
     * @return int|null The module ID or null if not found
     */
    private function getModuleIdForAction($action_id)
    {
        // Convert camelCase to kebab-case for consistency
        $normalized_id = strtolower(preg_replace('/(?<!^)[A-Z]/', '-$0', $action_id));

        // Map actions to their module links (handle both camelCase and kebab-case)
        $action_to_link = [
            'dashboard' => 'student/dashboard',
            'profile' => 'student/profile',
            'fee' => 'student/fee',
            'online-payment' => 'student/fee', // Online payment uses fee module
            'onlinepayment' => 'student/fee', // Handle camelCase
            'process-online-payment' => 'student/fee', // Process payment uses fee module
            'processonlinepayment' => 'student/fee', // Handle camelCase
            'process-stripe-payment' => 'student/fee', // Stripe payment uses fee module
            'processtripepayment' => 'student/fee', // Handle camelCase
            'payment-callback' => 'student/fee', // Payment callback uses fee module
            'paymentcallback' => 'student/fee', // Handle camelCase
            'courses' => 'student/courses',
            'zoom' => 'student/zoom',
            'meet' => 'student/meet',
            'timetable' => 'student/timetable',
            'syllabus' => 'student/syllabus',
            'onlineexam' => 'student/onlineexam',
            'apply-leave' => 'student/apply-leave',
            'applyleave' => 'student/apply-leave', // Handle camelCase
            'visitors' => 'student/visitors',
            'download' => 'student/download',
            'attendance' => 'student/attendance',
            'exams' => 'student/exams',
            'notification' => 'student/notification',
            'remarks' => 'student/remarks',
            'library' => 'student/library',
            'documents' => 'student/documents', // Documents module
            'student-documents' => 'student/documents', // Handle kebab-case
            'update-profile' => 'student/profile', // Update profile uses profile module
            'updateprofile' => 'student/profile', // Handle camelCase version
            'update-credentials' => 'student/profile', // Update login credentials uses profile module
            'updatecredentials' => 'student/profile', // Handle camelCase version
        ];

        // Try normalized ID first, then original ID
        $link = $action_to_link[$normalized_id] ?? $action_to_link[$action_id] ?? null;
        if (!$link) {
            return null;
        }

        // Get module ID from database
        try {
            $module = Yii::$app->db->createCommand(
                "SELECT id FROM modules WHERE link = :link AND type = 2 LIMIT 1"
            )->bindValue(':link', $link)->queryOne();

            return $module ? (int)$module['id'] : null;
        } catch (\Exception $e) {
            Yii::error('Error getting module ID: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Get permission type needed for an action
     * @param string $action_id The action ID (in camelCase format from Yii2)
     * @return string|null The permission type: 'view', 'add', 'edit', 'delete', or null
     */
    private function getPermissionTypeForAction($action_id)
    {
        // Convert camelCase to kebab-case for consistency
        $normalized_id = strtolower(preg_replace('/(?<!^)[A-Z]/', '-$0', $action_id));

        // Actions that require view permission
        $view_actions = [
            'dashboard',
            'profile',
            'fee',
            'courses',
            'zoom',
            'meet',
            'timetable',
            'syllabus',
            'onlineexam',
            'apply-leave',
            'visitors',
            'download',
            'attendance',
            'exams',
            'notification',
            'remarks',
            'library',
            'documents',
            'student-documents' // Handle kebab-case
        ];

        // Actions that require add permission
        $add_actions = [
            'apply-leave' // Applying leave requires add permission
        ];

        // Actions that require edit permission
        $edit_actions = [
            'update-profile', // Updating profile requires edit permission
            'updateprofile', // Handle camelCase version
            'update-credentials', // Updating login credentials requires edit permission
            'updatecredentials', // Handle camelCase version
            'online-payment', // Online payment requires edit permission
            'onlinepayment', // Handle camelCase
            'process-online-payment', // Process payment requires edit permission
            'processonlinepayment', // Handle camelCase
            'process-stripe-payment', // Stripe payment requires edit permission
            'processtripepayment' // Handle camelCase
        ];

        // Actions that require delete permission
        $delete_actions = [
            // Add delete actions here if any
        ];

        // Check normalized ID first, then original ID
        $check_id = $normalized_id;
        if (in_array($check_id, $delete_actions) || in_array($action_id, $delete_actions)) {
            return 'delete';
        } elseif (in_array($check_id, $edit_actions) || in_array($action_id, $edit_actions)) {
            return 'edit';
        } elseif (in_array($check_id, $add_actions) || in_array($action_id, $add_actions)) {
            return 'add';
        } elseif (in_array($check_id, $view_actions) || in_array($action_id, $view_actions)) {
            return 'view';
        }

        return null; // No permission check needed
    }

    /**
     * Get permissions for a module (for passing to views)
     * @param string $action_id The action ID
     * @return array Permissions array with can_view, can_add, can_edit, can_delete
     */
    protected function getPermissionsForView($action_id)
    {
        // First try to use stored permissions from beforeAction
        if ($this->current_permissions !== null) {
            return [
                'can_view' => (int)($this->current_permissions['can_view'] ?? 0),
                'can_add' => (int)($this->current_permissions['can_add'] ?? 0),
                'can_edit' => (int)($this->current_permissions['can_edit'] ?? 0),
                'can_delete' => (int)($this->current_permissions['can_delete'] ?? 0),
            ];
        }

        // Fallback: fetch permissions directly
        $module_id = $this->getModuleIdForAction($action_id);
        if ($module_id) {
            $permissions = Yii::$app->Component->CheckStudentPermissions($module_id);
            if ($permissions) {
                return [
                    'can_view' => (int)$permissions['can_view'],
                    'can_add' => (int)$permissions['can_add'],
                    'can_edit' => (int)$permissions['can_edit'],
                    'can_delete' => (int)$permissions['can_delete'],
                ];
            }
        }

        // Default: no permissions
        return [
            'can_view' => 0,
            'can_add' => 0,
            'can_edit' => 0,
            'can_delete' => 0,
        ];
    }

    /**
     * Get current permissions for the current action
     * @return array|null Permissions array or null if not set
     */
    protected function getCurrentPermissions()
    {
        return $this->current_permissions;
    }

    /**
     * Check if current action has a specific permission
     * Uses module-based permission queries from Components::CheckPermissions
     * as a fallback when current_permissions are not yet loaded.
     *
     * @param string $permission_type 'view', 'add', 'edit', 'delete'
     * @return bool
     */
    protected function hasPermission($permission_type)
    {
        // If permissions for this request haven't been loaded (e.g. edit-profile),
        // resolve and load them now using the same module/permissions tables.
        if ($this->current_permissions === null) {
            try {
                // Get current action id (e.g. 'edit-profile')
                $action_id = $this->action ? $this->action->id : Yii::$app->controller->action->id;

                // Normalize to kebab-case (same as getPermissionTypeForAction)
                $normalized_id = strtolower(preg_replace('/(?<!^)[A-Z]/', '-$0', $action_id));

                // For edit-style actions like 'edit-profile', use the base view action
                // so that we can reuse the module mapping for 'profile'
                if (strpos($normalized_id, 'edit-') === 0) {
                    $base_action_id = substr($normalized_id, 5); // 'edit-profile' -> 'profile'
                } else {
                    $base_action_id = $normalized_id;
                }

                // Get module id for this (base) action
                $module_id = $this->getModuleIdForAction($base_action_id);

                if ($module_id) {
                    // Use shared Components::CheckPermissions query (Components.php 555-579)
                    $permissions_list = Yii::$app->Component->CheckPermissions($module_id, null);

                    if (!empty($permissions_list) && is_array($permissions_list)) {
                        // Take the first row for this module/role
                        $this->current_permissions = $permissions_list[0];
                    }
                }
            } catch (\Throwable $e) {
                Yii::error('Error resolving permissions in hasPermission: ' . $e->getMessage());
            }
        }

        if (empty($this->current_permissions)) {
            return false;
        }

        $permission_key = 'can_' . $permission_type;
        return !empty($this->current_permissions[$permission_key]) &&
            ($this->current_permissions[$permission_key] == 1 || $this->current_permissions[$permission_key] === '1');
    }

    /**
     * Student Dashboard
     */
    public function actionDashboard()
    {
        // Log activity
        Yii::$app->Component->Activitylog(
            'Viewed student dashboard',
            'view',
            null,
            'student',
            ['module' => 'dashboard']
        );

        $user_array = Yii::$app->session->get('user_array');
        $user_id = $user_array['id'] ?? null;
        $student_data = null;
        $stats = [];

        // Get student data from system_users reference
        if ($user_id) {
            try {
                $student_data = Yii::$app->db->createCommand(
                    "SELECT s.*, c.class_name, sec.section_name, sch.school_name
                     FROM students s
                     LEFT JOIN classes c ON s.class_id = c.id
                     LEFT JOIN sections sec ON s.section_id = sec.id
                     LEFT JOIN school sch ON s.school_id = sch.school_id
                     WHERE s.student_id = (
                         SELECT referance FROM system_users WHERE id = :user_id
                     ) AND s.school_id = :school_id"
                )->bindValues([
                    ':user_id' => $user_id,
                    ':school_id' => $this->school_id
                ])->queryOne();

                if ($student_data) {
                    $student_id = $student_data['student_id'];
                    $class_id = $student_data['class_id'];
                    $section_id = $student_data['section_id'];

                    // Get student statistics
                    $stats['attendance_percentage'] = $this->getAttendancePercentage($student_id);
                    $stats['pending_fees'] = $this->getPendingFees($student_id);
                    $stats['upcoming_exams'] = $this->getUpcomingExams($student_id);
                    $stats['assignments'] = $this->getPendingAssignments($student_id);
                    $stats['notices'] = $this->getRecentNotices();

                    // Get timetable data
                    $today_timetable = $this->getTodayTimetable($class_id, $section_id);
                    $upcoming_classes = $this->getUpcomingClasses($class_id, $section_id);
                } else {
                    $today_timetable = [];
                    $upcoming_classes = [];
                }
            } catch (\Exception $e) {
                Yii::error('Error fetching student data: ' . $e->getMessage());
                $today_timetable = [];
                $upcoming_classes = [];
            }
        } else {
            $today_timetable = [];
            $upcoming_classes = [];
        }

        $permissions = Yii::$app->Component->CheckPermissions(100, null)[0];

        return $this->render('dashboard', [
            'student_data' => $student_data,
            'stats' => $stats,
            'user_array' => $user_array,
            'today_timetable' => $today_timetable ?? [],
            'upcoming_classes' => $upcoming_classes ?? [],
            'permissions' => $permissions
        ]);
    }

    /**
     * Get attendance percentage for student
     */
    private function getAttendancePercentage($student_id)
    {
        try {
            $total = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM attendance 
                 WHERE student_id = :student_id 
                 AND school_id = :school_id"
            )->bindValues([
                ':student_id' => $student_id,
                ':school_id' => $this->school_id
            ])->queryScalar();

            $present = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM attendance 
                 WHERE student_id = :student_id 
                 AND status = 'Present'
                 AND school_id = :school_id"
            )->bindValues([
                ':student_id' => $student_id,
                ':school_id' => $this->school_id
            ])->queryScalar();

            return $total > 0 ? round(($present / $total) * 100, 1) : 0;
        } catch (\Exception $e) {
            return 0;
        }
    }

    /**
     * Get pending fees amount
     */
    private function getPendingFees($student_id)
    {
        try {
            return Yii::$app->db->createCommand(
                "SELECT COALESCE(SUM(amount_due - amount_paid), 0) 
                 FROM fee_payments 
                 WHERE student_id = :student_id 
                 AND status != 'paid'
                 AND school_id = :school_id"
            )->bindValues([
                ':student_id' => $student_id,
                ':school_id' => $this->school_id
            ])->queryScalar();
        } catch (\Exception $e) {
            return 0;
        }
    }

    /**
     * Get upcoming exams count
     */
    private function getUpcomingExams($student_id)
    {
        try {
            return Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM exam 
                 WHERE exam_date >= CURDATE()
                 AND school_id = :school_id"
            )->bindValue(':school_id', $this->school_id)->queryScalar();
        } catch (\Exception $e) {
            return 0;
        }
    }

    /**
     * Get pending assignments count
     */
    private function getPendingAssignments($student_id)
    {
        try {
            return Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM homework 
                 WHERE student_id = :student_id 
                 AND status != 'completed'
                 AND school_id = :school_id"
            )->bindValues([
                ':student_id' => $student_id,
                ':school_id' => $this->school_id
            ])->queryScalar();
        } catch (\Exception $e) {
            return 0;
        }
    }

    /**
     * Get recent notices count
     */
    private function getRecentNotices()
    {
        try {
            return Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM notices 
                 WHERE is_active = 1 
                 AND (target_audience = 'all' OR target_audience = 'students')
                 AND school_id = :school_id
                 AND created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)"
            )->bindValue(':school_id', $this->school_id)->queryScalar();
        } catch (\Exception $e) {
            return 0;
        }
    }

    /**
     * Get today's timetable for student
     */
    private function getTodayTimetable($class_id, $section_id)
    {
        try {
            $day_of_week = date('N'); // 1=Monday, 7=Sunday
            $session_id = Yii::$app->Component->ActiveSession();

            $timetable = Yii::$app->db->createCommand(
                "SELECT t.*, 
                        sub.subject_name,
                        tp.period_name,
                        tp.start_time,
                        tp.end_time,
                        tp.period_order,
                        CONCAT(st.first_name, ' ', st.last_name) as teacher_name,
                        st.staff_id as teacher_id
                 FROM timetables t
                 LEFT JOIN subjects sub ON t.subject_id = sub.id
                 LEFT JOIN time_periods tp ON t.time_period_id = tp.id
                 LEFT JOIN staff st ON t.teacher_id = st.staff_id
                 WHERE t.class_id = :class_id
                 AND (t.section_id = :section_id OR t.section_id IS NULL)
                 AND t.day_of_week = :day_of_week
                 AND t.school_id = :school_id
                 AND t.session_id = :session_id
                 ORDER BY tp.period_order ASC"
            )->bindValues([
                ':class_id' => $class_id,
                ':section_id' => $section_id,
                ':day_of_week' => $day_of_week,
                ':school_id' => $this->school_id,
                ':session_id' => $session_id
            ])->queryAll();

            return $timetable;
        } catch (\Exception $e) {
            Yii::error('Error fetching today timetable: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Get upcoming classes for today and next few days
     */
    private function getUpcomingClasses($class_id, $section_id)
    {
        try {
            $current_day = date('N'); // 1=Monday, 7=Sunday
            $current_time = date('H:i:s');
            $session_id = Yii::$app->Component->ActiveSession();

            // Get classes for today (remaining) and next 2 days
            $upcoming = [];
            $day_names = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

            for ($day_offset = 0; $day_offset <= 2; $day_offset++) {
                // Calculate day of week (1-7, wrapping around)
                $day_of_week = $current_day + $day_offset;
                if ($day_of_week > 7) {
                    $day_of_week = $day_of_week - 7;
                }

                $bindValues = [
                    ':class_id' => $class_id,
                    ':section_id' => $section_id,
                    ':day_of_week' => $day_of_week,
                    ':school_id' => $this->school_id,
                    ':session_id' => $session_id
                ];

                $sql = "SELECT t.*, 
                            sub.subject_name,
                            tp.period_name,
                            tp.start_time,
                            tp.end_time,
                            tp.period_order,
                            CONCAT(st.first_name, ' ', st.last_name) as teacher_name,
                            t.room_number
                     FROM timetables t
                     LEFT JOIN subjects sub ON t.subject_id = sub.id
                     LEFT JOIN time_periods tp ON t.time_period_id = tp.id
                     LEFT JOIN staff st ON t.teacher_id = st.staff_id
                     WHERE t.class_id = :class_id
                     AND (t.section_id = :section_id OR t.section_id IS NULL)
                     AND t.day_of_week = :day_of_week
                     AND t.school_id = :school_id
                     AND t.session_id = :session_id";

                // For today, only get future classes
                if ($day_offset == 0) {
                    $sql .= " AND tp.start_time >= :current_time";
                    $bindValues[':current_time'] = $current_time;
                }

                $sql .= " ORDER BY tp.period_order ASC LIMIT 5";

                $classes = Yii::$app->db->createCommand($sql)->bindValues($bindValues)->queryAll();

                foreach ($classes as $class) {
                    $class['day_name'] = $day_names[$day_of_week - 1];
                    $class['day_offset'] = $day_offset;
                    $upcoming[] = $class;
                }
            }

            // Sort by day and time, then limit to 5
            usort($upcoming, function ($a, $b) {
                if ($a['day_offset'] != $b['day_offset']) {
                    return $a['day_offset'] - $b['day_offset'];
                }
                return strcmp($a['start_time'], $b['start_time']);
            });

            return array_slice($upcoming, 0, 5); // Return max 5 upcoming classes
        } catch (\Exception $e) {
            Yii::error('Error fetching upcoming classes: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Student Profile
     */
    public function actionProfile()
    {
        $user_array = Yii::$app->session->get('user_array');
        $user_id = $user_array['id'] ?? null;
        $session_id = Yii::$app->Component->ActiveSession();
        $student = null;
        $attendance_percentage = 0;
        $attendance_summary = [];
        $weekly_attendance = [];
        $weekly_timetable = [];
        $fee_summary = [];
        $recent_payments = [];

        // Get student data
        if ($user_id) {
            try {
                // Get student_id from system_users.referance
                $studentData = Yii::$app->db->createCommand(
                    "SELECT referance as student_id FROM system_users 
                     WHERE id = :user_id 
                     AND role_id = 4
                     LIMIT 1"
                )->bindValue(':user_id', $user_id)->queryOne();

                if ($studentData && !empty($studentData['student_id'])) {
                    $id = $studentData['student_id'];

                    // Fetch complete student profile
                    $student = Yii::$app->db->createCommand("
                        SELECT 
                            std.student_id,
                            std.admission_no,
                            std.roll_no,
                            CONCAT(std.first_name, ' ', std.last_name) as student_name,
                            std.first_name,
                            std.last_name,
                            std.email,
                            std.gender,
                            std.dob,
                            std.admission_date as date_of_admission,
                            std.mobile_number,
                            std.disable_id,
                            std.class_id,
                            std.section_id,
                            sess.session_name,
                            c.class_name,
                            s.section_name,
                            sc.name as category_name,
                            par.father_name,
                            par.mother_name,
                            par.father_phone,
                            par.mother_phone,
                            par.father_occupation,
                            par.mother_occupation,
                            std.photo_path
                        FROM students std
                        LEFT JOIN session sess ON std.session_id = sess.session_id
                        LEFT JOIN parents par ON std.student_id = par.student_id
                        LEFT JOIN classes c ON std.class_id = c.id
                        LEFT JOIN sections s ON std.section_id = s.id
                        LEFT JOIN student_categories sc ON std.category_id = sc.id
                        WHERE std.student_id = :student_id AND std.school_id = :school_id
                    ")->bindValues([
                        ':student_id' => $id,
                        ':school_id' => $this->school_id
                    ])->queryOne();

                    if ($student) {
                        // Check if student is disabled
                        $disabled_student = Yii::$app->db->createCommand(
                            "SELECT * FROM disabled_students 
                             WHERE student_id = :student_id 
                             AND session_id = :session_id 
                             AND school_id = :school_id
                             AND active_time IS NULL"
                        )->bindValues([
                            ':student_id' => $id,
                            ':session_id' => $session_id,
                            ':school_id' => $this->school_id
                        ])->queryOne();

                        $student['is_disabled'] = !empty($disabled_student);
                        $student['disabled_info'] = $disabled_student;

                        // Get attendance summary (last 30 days)
                        $attendance_summary = Yii::$app->db->createCommand("
                            SELECT 
                                COUNT(*) as total_days,
                                SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present,
                                SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) as absent,
                                SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) as late
                            FROM attendance
                            WHERE student_id = :student_id 
                            AND session_id = :session_id
                            AND school_id = :school_id
                            AND attendance_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
                        ")->bindValues([
                            ':student_id' => $id,
                            ':session_id' => $session_id,
                            ':school_id' => $this->school_id
                        ])->queryOne();

                        // Calculate attendance percentage
                        if ($attendance_summary && $attendance_summary['total_days'] > 0) {
                            $attendance_percentage = round(($attendance_summary['present'] / $attendance_summary['total_days']) * 100, 1);
                        }

                        // Get detailed weekly attendance
                        $weekStart = date('Y-m-d', strtotime('monday this week'));
                        $weekEnd = date('Y-m-d', strtotime('sunday this week'));

                        try {
                            $weekly_attendance = Yii::$app->db->createCommand("
                                SELECT 
                                    a.attendance_date,
                                    a.status,
                                    a.remarks,
                                    a.period_id,
                                    tp.period_name,
                                    tp.start_time,
                                    tp.end_time,
                                    CONCAT(su.first_name, ' ', su.last_name) as marked_by_name
                                FROM attendance a
                                LEFT JOIN time_periods tp ON a.period_id = tp.id
                                LEFT JOIN system_users su ON a.marked_by = su.id
                                WHERE a.student_id = :student_id
                                AND a.school_id = :school_id
                                AND a.session_id = :session_id
                                AND a.attendance_date BETWEEN :week_start AND :week_end
                                ORDER BY a.attendance_date ASC, tp.period_order ASC
                            ")->bindValues([
                                ':student_id' => $id,
                                ':school_id' => $this->school_id,
                                ':session_id' => $session_id,
                                ':week_start' => $weekStart,
                                ':week_end' => $weekEnd
                            ])->queryAll();
                        } catch (\Exception $e) {
                            $weekly_attendance = [];
                        }

                        // Get student's weekly timetable
                        try {
                            $weekly_timetable = Yii::$app->db->createCommand("
                                SELECT 
                                    tt.*,
                                    tp.period_name,
                                    tp.start_time,
                                    tp.end_time,
                                    tp.period_order,
                                    tp.period_type,
                                    sub.subject_name,
                                    sub.subject_code,
                                    CONCAT(t.first_name, ' ', t.last_name) as teacher_name,
                                    c.class_name,
                                    s.section_name
                                FROM timetables tt
                                INNER JOIN time_periods tp ON tt.time_period_id = tp.id
                                INNER JOIN subjects sub ON tt.subject_id = sub.id
                                INNER JOIN system_users t ON tt.teacher_id = t.id
                                INNER JOIN classes c ON tt.class_id = c.id
                                LEFT JOIN sections s ON tt.section_id = s.id
                                WHERE tt.class_id = :class_id
                                AND (tt.section_id = :section_id OR tt.section_id IS NULL)
                                AND tt.school_id = :school_id
                                AND tt.session_id = :session_id
                                ORDER BY tt.day_of_week ASC, tp.period_order ASC
                            ")->bindValues([
                                ':class_id' => $student['class_id'] ?? 0,
                                ':section_id' => $student['section_id'] ?? 0,
                                ':school_id' => $this->school_id,
                                ':session_id' => $session_id
                            ])->queryAll();
                        } catch (\Exception $e) {
                            $weekly_timetable = [];
                        }

                        // Get detailed fee summary
                        try {
                            $fee_summary = Yii::$app->db->createCommand("
                                SELECT 
                                    COALESCE(SUM(fs.gross_amount), 0) as total_fee,
                                    COALESCE(SUM(fs.paid_amount), 0) as total_paid,
                                    COALESCE(SUM(fs.balance_amount), 0) as total_balance,
                                    COALESCE(SUM(fs.discount_amount), 0) as total_discount,
                                    COALESCE(SUM(fs.fine_amount), 0) as total_fine,
                                    COUNT(DISTINCT fs.fee_structure_id) as total_structures,
                                    SUM(CASE WHEN fs.payment_status = 'paid' THEN 1 ELSE 0 END) as paid_count,
                                    SUM(CASE WHEN fs.payment_status = 'pending' THEN 1 ELSE 0 END) as pending_count,
                                    SUM(CASE WHEN fs.payment_status = 'partial' THEN 1 ELSE 0 END) as partial_count,
                                    SUM(CASE WHEN fs.payment_status = 'overdue' THEN 1 ELSE 0 END) as overdue_count
                                FROM fee_structure fs
                                WHERE fs.student_id = :student_id 
                                AND fs.session_id = :session_id
                                AND (fs.is_deleted = 0 OR fs.is_deleted IS NULL)
                            ")->bindValues([
                                ':student_id' => $id,
                                ':session_id' => $session_id
                            ])->queryOne();
                        } catch (\Exception $e) {
                            $fee_summary = ['total_fee' => 0, 'total_paid' => 0, 'total_balance' => 0, 'total_discount' => 0, 'total_fine' => 0];
                        }

                        // Get recent fee payments (last 5)
                        try {
                            $recent_payments = Yii::$app->db->createCommand("
                                SELECT 
                                    fp.payment_id,
                                    fp.receipt_number,
                                    fp.amount_paid,
                                    fp.payment_date,
                                    fp.payment_mode,
                                    fp.fine_applied,
                                    fp.discount_applied,
                                    fp.status
                                FROM fee_payments fp
                                WHERE fp.student_id = :student_id 
                                AND fp.session_id = :session_id
                                AND fp.status = 'success'
                                ORDER BY fp.payment_date DESC, fp.created_at DESC
                                LIMIT 5
                            ")->bindValues([
                                ':student_id' => $id,
                                ':session_id' => $session_id
                            ])->queryAll();
                        } catch (\Exception $e) {
                            $recent_payments = [];
                        }
                    }
                }
            } catch (\Exception $e) {
                Yii::error('Error fetching student profile: ' . $e->getMessage());
            }
        }

        // Log activity
        Yii::$app->Component->Activitylog(
            'Viewed student profile',
            'view',
            $student['student_id'] ?? null,
            'student',
            ['module' => 'profile']
        );

        return $this->render('profile', [
            'student' => $student,
            'attendance_summary' => $attendance_summary,
            'attendance_percentage' => $attendance_percentage,
            'weekly_attendance' => $weekly_attendance,
            'weekly_timetable' => $weekly_timetable,
            'fee_summary' => $fee_summary,
            'recent_payments' => $recent_payments,
            'isStudentRole' => true,
            'can_disable' => false,
            'selected' => 'home',
            'permissions' => $this->getPermissionsForView('profile')
        ]);
    }

    /**
     * Edit Student Profile Form
     */
    public function actionEditProfile()
    {
        // Additional check: ensure edit permission is granted
        if (!$this->hasPermission('edit')) {
            Yii::$app->session->setFlash('error', 'You do not have permission to edit your profile.');
            return $this->redirect(['student/profile']);
        }

        $user_array = Yii::$app->session->get('user_array');
        $user_id = $user_array['id'] ?? null;
        $student = null;

        // Get student data
        if ($user_id) {
            try {
                // Get student_id from system_users.referance
                $studentData = Yii::$app->db->createCommand(
                    "SELECT referance as student_id FROM system_users 
                     WHERE id = :user_id 
                     AND role_id = 4
                     LIMIT 1"
                )->bindValue(':user_id', $user_id)->queryOne();

                if ($studentData && !empty($studentData['student_id'])) {
                    $student_id = $studentData['student_id'];

                    // Fetch complete student profile
                    $student = Yii::$app->db->createCommand("
                        SELECT 
                            std.student_id,
                            std.admission_no,
                            std.roll_no,
                            std.first_name,
                            std.last_name,
                            std.email,
                            std.gender,
                            std.dob,
                            std.admission_date as date_of_admission,
                            std.mobile_number,
                            std.class_id,
                            std.section_id,
                            std.category_id,
                            std.religion,
                            std.caste,
                            std.height,
                            std.weight,
                            std.blood_group_id,
                            std.photo_path,
                            par.father_name,
                            par.mother_name,
                            par.father_phone,
                            par.mother_phone,
                            par.father_occupation,
                            par.mother_occupation
                        FROM students std
                        LEFT JOIN parents par ON std.student_id = par.student_id
                        WHERE std.student_id = :student_id AND std.school_id = :school_id
                    ")->bindValues([
                        ':student_id' => $student_id,
                        ':school_id' => $this->school_id
                    ])->queryOne();
                }
            } catch (\Exception $e) {
                Yii::error('Error fetching student data for edit: ' . $e->getMessage());
            }
        }

        if (!$student) {
            Yii::$app->session->setFlash('error', 'Student record not found.');
            return $this->redirect(['student/profile']);
        }

        // Get dropdown data
        $blood_groups = Yii::$app->db->createCommand('SELECT * FROM blood_groups')->queryAll();
        $student_categories = Yii::$app->db->createCommand('SELECT * FROM student_categories')->queryAll();

        // Log activity
        Yii::$app->Component->Activitylog(
            'Viewed edit profile form',
            'view',
            $student['student_id'],
            'student',
            ['module' => 'profile', 'action' => 'edit_form']
        );

        return $this->render('edit_profile', [
            'student' => $student,
            'blood_groups' => $blood_groups,
            'student_categories' => $student_categories,
            'permissions' => $this->getPermissionsForView('profile')
        ]);
    }

    /**
     * Update Student Profile
     * Handles both profile picture uploads and full profile updates
     */
    public function actionUpdateProfile()
    {
        // Check if this is a profile picture upload (has profile_picture file and no other form data)
        if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
            $postData = Yii::$app->request->post();
            // If only profile_picture is being uploaded (no other form fields), handle as picture upload
            if (empty($postData['first_name']) && empty($postData['email']) && empty($postData['mobile_number'])) {
                Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                return $this->updateProfilePicture();
            }
        }

        // Handle full profile update (form submission)
        // Check if this is an AJAX request
        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        }

        $user_array = Yii::$app->session->get('user_array');
        $user_id = $user_array['id'] ?? null;

        if (!$user_id) {
            if (Yii::$app->request->isAjax) {
                return [
                    'success' => false,
                    'message' => 'User not authenticated'
                ];
            }
            Yii::$app->session->setFlash('error', 'User not authenticated');
            return $this->redirect(['student/profile']);
        }

        try {
            // Get student_id from system_users.referance
            $studentData = Yii::$app->db->createCommand(
                "SELECT referance as student_id FROM system_users 
                 WHERE id = :user_id 
                 AND role_id = 4
                 LIMIT 1"
            )->bindValue(':user_id', $user_id)->queryOne();

            if (!$studentData || empty($studentData['student_id'])) {
                if (Yii::$app->request->isAjax) {
                    return [
                        'success' => false,
                        'message' => 'Student record not found'
                    ];
                }
                Yii::$app->session->setFlash('error', 'Student record not found');
                return $this->redirect(['student/profile']);
            }

            $student_id = $studentData['student_id'];
            $data = Yii::$app->request->post();

            $transaction = Yii::$app->db->beginTransaction();
            try {
                // Update students table
                $studentUpdate = [
                    'first_name' => $data['first_name'] ?? null,
                    'last_name' => $data['last_name'] ?? null,
                    'email' => $data['email'] ?? null,
                    'mobile_number' => $data['mobile_number'] ?? null,
                    'gender' => $data['gender'] ?? null,
                    'dob' => $data['dob'] ?? null,
                    'religion' => $data['religion'] ?? null,
                    'caste' => $data['caste'] ?? null,
                    'height' => $data['height'] ?? null,
                    'weight' => $data['weight'] ?? null,
                    'blood_group_id' => !empty($data['blood_group_id']) ? $data['blood_group_id'] : null,
                    'category_id' => !empty($data['category_id']) ? $data['category_id'] : null,
                ];

                // Remove null values
                $studentUpdate = array_filter($studentUpdate, function ($value) {
                    return $value !== null && $value !== '';
                });

                if (!empty($studentUpdate)) {
                    Yii::$app->db->createCommand()
                        ->update('students', $studentUpdate, [
                            'student_id' => $student_id,
                            'school_id' => $this->school_id
                        ])
                        ->execute();
                }

                // Update parents table
                $parentUpdate = [
                    'father_name' => $data['father_name'] ?? null,
                    'mother_name' => $data['mother_name'] ?? null,
                    'father_phone' => $data['father_phone'] ?? null,
                    'mother_phone' => $data['mother_phone'] ?? null,
                    'father_occupation' => $data['father_occupation'] ?? null,
                    'mother_occupation' => $data['mother_occupation'] ?? null
                ];

                // Remove null values
                $parentUpdate = array_filter($parentUpdate, function ($value) {
                    return $value !== null && $value !== '';
                });

                if (!empty($parentUpdate)) {
                    // Check if parent record exists
                    $parentExists = Yii::$app->db->createCommand(
                        "SELECT parent_id FROM parents WHERE student_id = :student_id LIMIT 1"
                    )->bindValue(':student_id', $student_id)->queryOne();

                    if ($parentExists) {
                        Yii::$app->db->createCommand()
                            ->update('parents', $parentUpdate, ['student_id' => $student_id])
                            ->execute();
                    } else {
                        $parentUpdate['student_id'] = $student_id;
                        Yii::$app->db->createCommand()
                            ->insert('parents', $parentUpdate)
                            ->execute();
                    }
                }

                $transaction->commit();

                // Log activity
                Yii::$app->Component->Activitylog(
                    'Updated student profile',
                    'update',
                    $student_id,
                    'student',
                    ['module' => 'profile', 'fields_updated' => array_keys(array_merge($studentUpdate, $parentUpdate))]
                );

                if (Yii::$app->request->isAjax) {
                    return [
                        'success' => true,
                        'message' => 'Profile updated successfully!'
                    ];
                }

                Yii::$app->session->setFlash('success', 'Profile updated successfully!');
                return $this->redirect(['student/profile']);
            } catch (\Exception $e) {
                $transaction->rollBack();
                throw $e;
            }
        } catch (\Exception $e) {
            Yii::error('Error updating student profile: ' . $e->getMessage());
            $errorMessage = 'An error occurred while updating profile: ' . $e->getMessage();

            if (Yii::$app->request->isAjax) {
                return [
                    'success' => false,
                    'message' => $errorMessage
                ];
            }

            Yii::$app->session->setFlash('error', $errorMessage);
            return $this->redirect(['student/edit-profile']);
        }
    }

    /**
     * Update student login credentials (username & password)
     * Accessible from student/profile and secured by profile edit permissions.
     */
    public function actionUpdateCredentials()
    {
        // Ensure POST request
        if (!Yii::$app->request->isPost) {
            if (Yii::$app->request->isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'success' => false,
                    'message' => 'Invalid request method.'
                ];
            }
            Yii::$app->session->setFlash('error', 'Invalid request method.');
            return $this->redirect(['student/profile']);
        }

        // For AJAX requests, return JSON
        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
        }

        $user_array = Yii::$app->session->get('user_array');
        $user_id = $user_array['id'] ?? null;

        if (!$user_id) {
            $message = 'User not authenticated.';
            if (Yii::$app->request->isAjax) {
                return [
                    'success' => false,
                    'message' => $message
                ];
            }
            Yii::$app->session->setFlash('error', $message);
            return $this->redirect(['student/profile']);
        }

        // Collect input
        $username = trim(Yii::$app->request->post('username', ''));
        $current_password = Yii::$app->request->post('current_password', '');
        $new_password = Yii::$app->request->post('new_password', '');
        $confirm_password = Yii::$app->request->post('confirm_password', '');

        // Basic validations
        if ($username === '' || $current_password === '' || $new_password === '' || $confirm_password === '') {
            $message = 'All fields are required.';
            if (Yii::$app->request->isAjax) {
                return [
                    'success' => false,
                    'message' => $message
                ];
            }
            Yii::$app->session->setFlash('error', $message);
            return $this->redirect(['student/profile']);
        }

        if ($new_password !== $confirm_password) {
            $message = 'New password and confirmation do not match.';
            if (Yii::$app->request->isAjax) {
                return [
                    'success' => false,
                    'message' => $message
                ];
            }
            Yii::$app->session->setFlash('error', $message);
            return $this->redirect(['student/profile']);
        }

        try {
            // Fetch current user from system_users
            $userRow = Yii::$app->db->createCommand(
                "SELECT id, username, password, referance, role_id 
                 FROM system_users 
                 WHERE id = :id AND role_id = 4 
                 LIMIT 1"
            )->bindValue(':id', $user_id)->queryOne();

            if (!$userRow) {
                $message = 'User account not found.';
                if (Yii::$app->request->isAjax) {
                    return [
                        'success' => false,
                        'message' => $message
                    ];
                }
                Yii::$app->session->setFlash('error', $message);
                return $this->redirect(['student/profile']);
            }

            // Verify current password (plain-text comparison as used in User::validatePassword)
            if ($userRow['password'] !== $current_password) {
                $message = 'Current password is incorrect.';
                if (Yii::$app->request->isAjax) {
                    return [
                        'success' => false,
                        'message' => $message
                    ];
                }
                Yii::$app->session->setFlash('error', $message);
                return $this->redirect(['student/profile']);
            }

            // Ensure username is unique (excluding current user)
            $existing = Yii::$app->db->createCommand(
                "SELECT COUNT(*) AS total FROM system_users 
                 WHERE username = :username AND id != :id"
            )->bindValues([
                ':username' => $username,
                ':id' => $user_id
            ])->queryOne();

            if (!empty($existing['total']) && (int)$existing['total'] > 0) {
                $message = 'This username is already taken. Please choose another one.';
                if (Yii::$app->request->isAjax) {
                    return [
                        'success' => false,
                        'message' => $message
                    ];
                }
                Yii::$app->session->setFlash('error', $message);
                return $this->redirect(['student/profile']);
            }

            // Update credentials
            Yii::$app->db->createCommand()
                ->update('system_users', [
                    'username' => $username,
                    'password' => $new_password,
                ], [
                    'id' => $user_id
                ])->execute();

            // Update session data
            $user_array['username'] = $username;
            $user_array['password'] = $new_password;
            Yii::$app->session->set('user_array', $user_array);

            // Log activity
            Yii::$app->Component->Activitylog(
                'Updated own login credentials',
                'update',
                $userRow['referance'] ?? $user_id,
                'authentication',
                [
                    'username' => $username,
                    'role_id' => $userRow['role_id'] ?? 4
                ]
            );

            $successMessage = 'Login credentials updated successfully.';

            if (Yii::$app->request->isAjax) {
                return [
                    'success' => true,
                    'message' => $successMessage
                ];
            }

            Yii::$app->session->setFlash('success', $successMessage);
            return $this->redirect(['student/profile']);
        } catch (\Exception $e) {
            Yii::error('Error updating login credentials: ' . $e->getMessage());
            $message = 'An error occurred while updating login credentials: ' . $e->getMessage();

            if (Yii::$app->request->isAjax) {
                return [
                    'success' => false,
                    'message' => $message
                ];
            }

            Yii::$app->session->setFlash('error', $message);
            return $this->redirect(['student/profile']);
        }
    }

    /**
     * Update Profile Picture Only (AJAX)
     */
    private function updateProfilePicture()
    {
        $user_array = Yii::$app->session->get('user_array');
        $user_id = $user_array['id'] ?? null;

        if (!$user_id) {
            return [
                'success' => false,
                'message' => 'User not authenticated'
            ];
        }

        try {
            // Get student_id from system_users.referance
            $studentData = Yii::$app->db->createCommand(
                "SELECT referance as student_id FROM system_users 
                 WHERE id = :user_id 
                 AND role_id = 4
                 LIMIT 1"
            )->bindValue(':user_id', $user_id)->queryOne();

            if (!$studentData || empty($studentData['student_id'])) {
                return [
                    'success' => false,
                    'message' => 'Student record not found'
                ];
            }

            $student_id = $studentData['student_id'];

            // Check if profile picture is uploaded
            if (!isset($_FILES['profile_picture']) || $_FILES['profile_picture']['error'] !== UPLOAD_ERR_OK) {
                return [
                    'success' => false,
                    'message' => 'Please select a profile picture to upload'
                ];
            }

            // Handle profile picture upload
            {
                $file = $_FILES['profile_picture'];

                // Validate file type
                $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
                $fileType = mime_content_type($file['tmp_name']);

                if (!in_array(strtolower($fileType), $allowedTypes)) {
                    return [
                        'success' => false,
                        'message' => 'Invalid file type. Only JPG, PNG, GIF, and WEBP images are allowed.'
                    ];
                }

                // Validate file size (max 5MB)
                if ($file['size'] > 5 * 1024 * 1024) {
                    return [
                        'success' => false,
                        'message' => 'File size exceeds 5MB limit'
                    ];
                }

                // Get file extension
                $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

                // Create upload directory if it doesn't exist
                $uploadDir = Yii::getAlias('@webroot/documents/students/profiles/');
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }

                // Generate unique filename
                $fileName = 'student_' . $student_id . '_' . time() . '.' . $fileExtension;
                $filePath = $uploadDir . $fileName;

                // Move uploaded file
                if (move_uploaded_file($file['tmp_name'], $filePath)) {
                    $profilePicturePath = 'documents/students/profiles/' . $fileName;

                    // Update students table
                    Yii::$app->db->createCommand()
                        ->update('students', [
                            'photo_path' => $profilePicturePath
                        ], [
                            'student_id' => $student_id,
                            'school_id' => $this->school_id
                        ])
                        ->execute();

                    // Also update system_users profile_picture
                    Yii::$app->db->createCommand()
                        ->update('system_users', [
                            'profile_picture' => $profilePicturePath
                        ], ['id' => $user_id])
                        ->execute();

                    // Log activity
                    Yii::$app->Component->Activitylog(
                        'Updated student profile picture',
                        'update',
                        $student_id,
                        'student',
                        ['module' => 'profile', 'action' => 'update_picture']
                    );

                    return [
                        'success' => true,
                        'message' => 'Profile picture updated successfully!',
                        'profile_picture' => $profilePicturePath
                    ];
                } else {
                    return [
                        'success' => false,
                        'message' => 'Failed to upload profile picture'
                    ];
                }
            }
        } catch (\Exception $e) {
            Yii::error('Error updating student profile: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'An error occurred while updating profile: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get fee summary for student
     */
    private function getFeeSummary($student_id)
    {
        try {
            $summary = Yii::$app->db->createCommand(
                "SELECT 
                    COALESCE(SUM(amount_due), 0) as total_due,
                    COALESCE(SUM(amount_paid), 0) as total_paid,
                    COALESCE(SUM(amount_due - amount_paid), 0) as total_balance
                 FROM fee_payments 
                 WHERE student_id = :student_id 
                 AND school_id = :school_id"
            )->bindValues([
                ':student_id' => $student_id,
                ':school_id' => $this->school_id
            ])->queryOne();

            return $summary ?: ['total_due' => 0, 'total_paid' => 0, 'total_balance' => 0];
        } catch (\Exception $e) {
            return ['total_due' => 0, 'total_paid' => 0, 'total_balance' => 0];
        }
    }

    /**
     * Student Fees
     */
    public function actionFee()
    {
        $user_array = Yii::$app->session->get('user_array');
        $user_id = $user_array['id'] ?? null;
        $session_id = Yii::$app->Component->ActiveSession();
        $student_id = null;
        $fee_summary = [];
        $fee_structure = [];
        $fee_payments = [];
        $student_data = null;

        // Get filter parameters
        $filterMonth = Yii::$app->request->get('filter_month');
        $filterStatus = Yii::$app->request->get('filter_status');

        // Get student_id from system_users.referance
        if ($user_id) {
            try {
                $studentData = Yii::$app->db->createCommand(
                    "SELECT referance as student_id FROM system_users 
                     WHERE id = :user_id 
                     AND role_id = 4
                     LIMIT 1"
                )->bindValue(':user_id', $user_id)->queryOne();

                if ($studentData && !empty($studentData['student_id'])) {
                    $student_id = $studentData['student_id'];

                    // Get student basic info
                    $student_data = Yii::$app->db->createCommand(
                        "SELECT s.student_id, s.admission_no, CONCAT(s.first_name, ' ', s.last_name) as student_name,
                                c.class_name, sec.section_name
                         FROM students s
                         LEFT JOIN classes c ON s.class_id = c.id
                         LEFT JOIN sections sec ON s.section_id = sec.id
                         WHERE s.student_id = :student_id AND s.school_id = :school_id"
                    )->bindValues([
                        ':student_id' => $student_id,
                        ':school_id' => $this->school_id
                    ])->queryOne();

                    // Get fee summary
                    try {
                        $fee_summary = Yii::$app->db->createCommand("
                            SELECT 
                                COALESCE(SUM(fs.gross_amount), 0) as total_fee,
                                COALESCE(SUM(fs.paid_amount), 0) as total_paid,
                                COALESCE(SUM(fs.balance_amount), 0) as total_balance,
                                COALESCE(SUM(fs.discount_amount), 0) as total_discount,
                                COALESCE(SUM(fs.fine_amount), 0) as total_fine,
                                COUNT(DISTINCT fs.fee_structure_id) as total_structures,
                                SUM(CASE WHEN fs.payment_status = 'paid' THEN 1 ELSE 0 END) as paid_count,
                                SUM(CASE WHEN fs.payment_status = 'pending' THEN 1 ELSE 0 END) as pending_count,
                                SUM(CASE WHEN fs.payment_status = 'partial' THEN 1 ELSE 0 END) as partial_count,
                                SUM(CASE WHEN fs.payment_status = 'overdue' THEN 1 ELSE 0 END) as overdue_count
                            FROM fee_structure fs
                            WHERE fs.student_id = :student_id 
                            AND fs.session_id = :session_id
                            AND (fs.is_deleted = 0 OR fs.is_deleted IS NULL)
                        ")->bindValues([
                            ':student_id' => $student_id,
                            ':session_id' => $session_id
                        ])->queryOne();
                    } catch (\Exception $e) {
                        $fee_summary = ['total_fee' => 0, 'total_paid' => 0, 'total_balance' => 0, 'total_discount' => 0, 'total_fine' => 0];
                    }

                    // Get detailed fee structure similar to feedetails
                    try {
                        // Build query with filters
                        $query = "
                            SELECT 
                                fs.*,
                                fg.name as fee_group_name
                            FROM fee_structure fs
                            LEFT JOIN fee_master fm ON fs.fee_master_id = fm.fee_master_id
                            LEFT JOIN fee_group fg ON fm.fee_group_id = fg.fee_group_id
                            WHERE fs.student_id = :student_id 
                            AND fs.session_id = :session_id
                            AND (fs.is_deleted = 0 OR fs.is_deleted IS NULL)";

                        $params = [
                            ':student_id' => $student_id,
                            ':session_id' => $session_id
                        ];

                        // Apply month filter
                        if (!empty($filterMonth)) {
                            $query .= " AND DATE_FORMAT(fs.fee_month, '%Y-%m') = :filter_month";
                            $params[':filter_month'] = $filterMonth;
                        }

                        // Apply status filter
                        if (!empty($filterStatus)) {
                            if ($filterStatus === 'paid') {
                                $query .= " AND fs.payment_status = 'paid'";
                            } elseif ($filterStatus === 'unpaid') {
                                $query .= " AND fs.payment_status != 'paid'";
                            } elseif ($filterStatus === 'overdue') {
                                $query .= " AND fs.payment_status = 'overdue'";
                            }
                        }

                        $query .= " ORDER BY 
                                CASE WHEN fs.balance_amount > 0 THEN 0 ELSE 1 END,
                                fs.fee_month ASC,
                                fs.payment_status DESC";

                        $fee_structure = Yii::$app->db->createCommand($query)
                            ->bindValues($params)
                            ->queryAll();

                        // Process each fee structure
                        foreach ($fee_structure as &$structure) {
                            // Set default values
                            $structure['discount_amount'] = $structure['discount_amount'] ?? 0;
                            $structure['fine_amount'] = $structure['fine_amount'] ?? 0;
                            $structure['waiver_amount'] = $structure['waiver_amount'] ?? 0;
                            $structure['paid_amount'] = $structure['paid_amount'] ?? 0;

                            // Get actual paid amount from payments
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

                            $structure['paid_amount'] = (float)$actualPaidAmount;
                            $structure['fine_amount'] = (float)$actualFineAmount;

                            // Get fee codes
                            $structure['fee_codes'] = Yii::$app->db->createCommand(
                                "SELECT fmc.*, ft.name as fee_type_name, ft.fee_code
                                 FROM fee_master_codes fmc
                                 LEFT JOIN fee_type ft ON fmc.fee_type_id = ft.fee_type_id
                                 WHERE fmc.fee_master_id = :master_id 
                                 AND (fmc.is_deleted = 0 OR fmc.is_deleted IS NULL)"
                            )->bindValue(':master_id', $structure['fee_master_id'])->queryAll();

                            // Calculate overdue fine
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

                            // Get payment details
                            if ($structure['payment_status'] === 'paid' || $structure['payment_status'] === 'partial') {
                                $structure['payment_details'] = Yii::$app->db->createCommand(
                                    "SELECT 
                                        payment_id,
                                        receipt_number,
                                        amount_paid,
                                        discount_applied,
                                        fine_applied,
                                        payment_mode,
                                        payment_date,
                                        remarks,
                                        created_at,
                                        COALESCE(approval_status, 'approved') as approval_status
                                     FROM fee_payments
                                     WHERE fee_structure_id = :structure_id
                                     AND status = 'success'
                                     ORDER BY payment_date ASC, created_at ASC"
                                )->bindValue(':structure_id', $structure['fee_structure_id'])->queryAll();

                                $structure['latest_payment'] = !empty($structure['payment_details'])
                                    ? end($structure['payment_details'])
                                    : null;
                            } else {
                                $structure['payment_details'] = null;
                                $structure['latest_payment'] = null;
                            }

                            // Recalculate balance
                            $calculatedFineForBalance = $structure['totalOverdueForStructure'] ?? 0;
                            $structure['balance_amount'] = ($structure['net_amount'] + $calculatedFineForBalance) - $structure['paid_amount'];
                            $structure['balance_amount'] = max(0, $structure['balance_amount']);

                            // Update payment status
                            if ($structure['balance_amount'] <= 0 && $structure['paid_amount'] >= $structure['net_amount']) {
                                $structure['payment_status'] = 'paid';
                            } elseif ($structure['paid_amount'] > 0 && $structure['balance_amount'] > 0) {
                                $structure['payment_status'] = 'partial';
                            } elseif ($structure['balance_amount'] > 0) {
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
                    } catch (\Exception $e) {
                        Yii::error('Error fetching fee structure: ' . $e->getMessage());
                        $fee_structure = [];
                    }

                    // Get recent fee payments with proper fee structure and fee type info
                    try {
                        $tableSchema = Yii::$app->db->getTableSchema('fee_structure');
                        $hasFeeMonth = isset($tableSchema->columns['fee_month']);
                        $feeMonthColumn = $hasFeeMonth ? 'fs.fee_month' : 'DATE_FORMAT(fs.created_at, "%Y-%m-01")';

                        $fee_payments = Yii::$app->db->createCommand("
                            SELECT 
                                fp.payment_id,
                                fp.receipt_number,
                                fp.amount_paid,
                                fp.payment_date,
                                fp.payment_mode,
                                fp.transaction_id,
                                fp.fine_applied,
                                fp.discount_applied,
                                fs.balance_amount as balance_due,
                                fp.remarks,
                                fp.status,
                                fp.fee_structure_id,
                                fs.fee_month as fee_month,
                                ft.fee_code,
                                ft.name as fee_type_name,
                                fg.name as fee_group_name,
                                fs.gross_amount,
                                fs.paid_amount,
                                fs.balance_amount
                            FROM fee_payments fp
                            LEFT JOIN fee_structure fs ON fp.fee_structure_id = fs.fee_structure_id
                            LEFT JOIN fee_master_codes fmc ON fp.fee_master_codes_id = fmc.fee_master_codes_id
                            LEFT JOIN fee_type ft ON fmc.fee_type_id = ft.fee_type_id
                            LEFT JOIN fee_master fm ON fmc.fee_master_id = fm.fee_master_id
                            LEFT JOIN fee_group fg ON fm.fee_group_id = fg.fee_group_id
                            WHERE fp.student_id = :student_id 
                            AND fp.session_id = :session_id
                            AND fp.status = 'success'
                            ORDER BY fp.payment_date DESC, fp.created_at DESC
                            LIMIT 50
                        ")->bindValues([
                            ':student_id' => $student_id,
                            ':session_id' => $session_id
                        ])->queryAll();
                    } catch (\Exception $e) {
                        Yii::error('Error fetching fee payments: ' . $e->getMessage());
                        $fee_payments = [];
                    }
                }
            } catch (\Exception $e) {
                Yii::error('Error fetching student fee data: ' . $e->getMessage());
            }
        }

        // Log activity
        Yii::$app->Component->Activitylog(
            'Viewed student fees',
            'view',
            $student_id,
            'student',
            ['module' => 'fee']
        );

        return $this->render('fee', [
            'student_data' => $student_data,
            'fee_summary' => $fee_summary,
            'fee_structure' => $fee_structure,
            'fee_payments' => $fee_payments,
            'session_id' => $session_id,
            'permissions' => $this->getPermissionsForView('fee')
        ]);
    }

    /**
     * Online Payment - Handle POST request to get gateways or display payment page
     */
    public function actionOnlinePayment()
    {
        // Check edit permission for fee module
        if (!$this->hasPermission('edit')) {
            if (Yii::$app->request->isAjax || Yii::$app->request->isPost) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => false, 'message' => 'You do not have permission to make online payments.'];
            }
            Yii::$app->session->setFlash('error', 'You do not have permission to make online payments.');
            return $this->redirect(['student/fee']);
        }

        $user_array = Yii::$app->session->get('user_array');
        $user_id = $user_array['id'] ?? null;
        $session_id = Yii::$app->Component->ActiveSession();

        // Handle POST request to get payment gateways
        if (Yii::$app->request->isPost && !Yii::$app->request->post('gateway')) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            $fee_structure_id = Yii::$app->request->post('fee_structure_id');

            if (!$fee_structure_id) {
                return ['success' => false, 'message' => 'Invalid fee structure ID.'];
            }

            // Get student_id
            $student_id = null;
            if ($user_id) {
                try {
                    $studentData = Yii::$app->db->createCommand(
                        "SELECT referance as student_id FROM system_users 
                         WHERE id = :user_id AND role_id = 4 LIMIT 1"
                    )->bindValue(':user_id', $user_id)->queryOne();
                    $student_id = $studentData['student_id'] ?? null;
                } catch (\Exception $e) {
                    Yii::error('Error fetching student ID: ' . $e->getMessage());
                }
            }

            if (!$student_id) {
                return ['success' => false, 'message' => 'Student record not found.'];
            }

            // Get configured payment gateways from OnlinepaymentsController
            $gateways = $this->getConfiguredPaymentGateways();

            if (empty($gateways)) {
                return [
                    'success' => false,
                    'message' => 'No payment gateways are configured. Please contact administrator.',
                    'gateways' => []
                ];
            }

            return [
                'success' => true,
                'gateways' => $gateways,
                'message' => 'Payment gateways loaded successfully'
            ];
        }

        // Handle GET or POST with gateway selected - show payment page
        $fee_structure_id = Yii::$app->request->get('fee_structure_id') ?? Yii::$app->request->post('fee_structure_id');
        $gateway = Yii::$app->request->get('gateway') ?? Yii::$app->request->post('gateway');

        if (!$fee_structure_id) {
            Yii::$app->session->setFlash('error', 'Invalid fee structure ID.');
            return $this->redirect(['student/fee']);
        }

        if (!$gateway) {
            Yii::$app->session->setFlash('error', 'Payment gateway not selected.');
            return $this->redirect(['student/fee']);
        }

        // Get student_id
        $student_id = null;
        if ($user_id) {
            try {
                $studentData = Yii::$app->db->createCommand(
                    "SELECT referance as student_id FROM system_users 
                     WHERE id = :user_id AND role_id = 4 LIMIT 1"
                )->bindValue(':user_id', $user_id)->queryOne();
                $student_id = $studentData['student_id'] ?? null;
            } catch (\Exception $e) {
                Yii::error('Error fetching student ID: ' . $e->getMessage());
            }
        }

        if (!$student_id) {
            Yii::$app->session->setFlash('error', 'Student record not found.');
            return $this->redirect(['student/fee']);
        }

        // Get fee structure details
        $fee_structure = Yii::$app->db->createCommand(
            "SELECT fs.*, fg.name as fee_group_name
             FROM fee_structure fs
             LEFT JOIN fee_master fm ON fs.fee_master_id = fm.fee_master_id
             LEFT JOIN fee_group fg ON fm.fee_group_id = fg.fee_group_id
             WHERE fs.fee_structure_id = :fee_structure_id
             AND fs.student_id = :student_id
             AND fs.session_id = :session_id
             AND (fs.is_deleted = 0 OR fs.is_deleted IS NULL)"
        )->bindValues([
            ':fee_structure_id' => $fee_structure_id,
            ':student_id' => $student_id,
            ':session_id' => $session_id
        ])->queryOne();

        if (!$fee_structure) {
            Yii::$app->session->setFlash('error', 'Fee structure not found.');
            return $this->redirect(['student/fee']);
        }

        // Get student data
        $student_data = Yii::$app->db->createCommand(
            "SELECT s.student_id, s.admission_no, CONCAT(s.first_name, ' ', s.last_name) as student_name,
                    c.class_name, sec.section_name, s.email, s.mobile_number
             FROM students s
             LEFT JOIN classes c ON s.class_id = c.id
             LEFT JOIN sections sec ON s.section_id = sec.id
             WHERE s.student_id = :student_id AND s.school_id = :school_id"
        )->bindValues([
            ':student_id' => $student_id,
            ':school_id' => $this->school_id
        ])->queryOne();

        // Calculate total amount (balance + overdue fine)
        // Use POST data if available, otherwise calculate from fee structure
        $balance_amount = floatval(Yii::$app->request->post('balance_amount') ?? $fee_structure['balance_amount'] ?? 0);
        $totalOverdueForStructure = floatval(Yii::$app->request->post('overdue_fine') ?? 0);

        // If overdue fine not in POST, calculate it
        if ($totalOverdueForStructure == 0) {
            // Calculate overdue fine similar to fee.php
            $due_date = $fee_structure['due_date'] ?? null;
            if (!empty($due_date) && $fee_structure['balance_amount'] > 0) {
                // Get fee codes to calculate fine
                $fee_codes = Yii::$app->db->createCommand(
                    "SELECT fmc.*, ft.name as fee_type_name, ft.fee_code
                     FROM fee_master_codes fmc
                     LEFT JOIN fee_type ft ON fmc.fee_type_id = ft.fee_type_id
                     WHERE fmc.fee_master_id = :master_id 
                     AND (fmc.is_deleted = 0 OR fmc.is_deleted IS NULL)"
                )->bindValue(':master_id', $fee_structure['fee_master_id'])->queryAll();

                $dueDate = new \DateTime($due_date);
                $today = new \DateTime();

                foreach ($fee_codes as $code) {
                    if ($code['fine_type'] !== 'none') {
                        $gracePeriod = (int)($code['grace_period_days'] ?? 0);
                        $effectiveDueDate = clone $dueDate;
                        $effectiveDueDate->modify("+{$gracePeriod} days");

                        if ($today > $effectiveDueDate) {
                            $daysOverdue = $today->diff($effectiveDueDate)->days;

                            if ($code['fine_type'] === 'percentage') {
                                $perDayCharge = ($code['amount'] * $code['fine_value'] / 100);
                                $totalOverdueForStructure += $perDayCharge * $daysOverdue;
                            } else {
                                $perDayCharge = $code['fine_value'];
                                $totalOverdueForStructure += $perDayCharge * $daysOverdue;
                            }
                        }
                    }
                }
            }
        }

        $total_payable = floatval(Yii::$app->request->post('total_payable') ?? ($balance_amount + $totalOverdueForStructure));

        // Get selected gateway details
        $gateways = $this->getConfiguredPaymentGateways();
        $selected_gateway = null;
        foreach ($gateways as $gw) {
            if ($gw['id'] === $gateway) {
                $selected_gateway = $gw;
                break;
            }
        }

        if (!$selected_gateway) {
            Yii::$app->session->setFlash('error', 'Selected payment gateway is not available.');
            return $this->redirect(['student/fee']);
        }

        // Log activity
        Yii::$app->Component->Activitylog(
            'Viewed online payment page',
            'view',
            $student_id,
            'student',
            ['module' => 'fee', 'fee_structure_id' => $fee_structure_id, 'gateway' => $gateway]
        );

        return $this->render('online_payment', [
            'fee_structure' => $fee_structure,
            'student_data' => $student_data,
            'total_payable' => $total_payable,
            'balance_amount' => $balance_amount,
            'totalOverdueForStructure' => $totalOverdueForStructure,
            'gateway' => $gateway,
            'selected_gateway' => $selected_gateway,
            'permissions' => $this->getPermissionsForView('fee')
        ]);
    }

    /**
     * Process Online Payment
     */
    public function actionProcessOnlinePayment()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        // Check edit permission for fee module
        // if (!$this->hasPermission('edit')) {
        //     return [
        //         'success' => false,
        //         'message' => 'You do not have permission to make online payments.'
        //     ];
        // }

        $user_array = Yii::$app->session->get('user_array');
        $user_id = $user_array['id'] ?? null;
        $session_id = Yii::$app->Component->ActiveSession();
        $data = Yii::$app->request->post();

        $fee_structure_id = $data['fee_structure_id'] ?? null;
        $payment_method = $data['payment_method'] ?? null;
        $amount = floatval($data['amount'] ?? 0);

        if (!$fee_structure_id || !$payment_method || $amount <= 0) {
            return [
                'success' => false,
                'message' => 'Invalid payment details.'
            ];
        }

        // Get student_id
        $student_id = null;
        if ($user_id) {
            try {
                $studentData = Yii::$app->db->createCommand(
                    "SELECT referance as student_id FROM system_users 
                     WHERE id = :user_id AND role_id = 4 LIMIT 1"
                )->bindValue(':user_id', $user_id)->queryOne();
                $student_id = $studentData['student_id'] ?? null;
            } catch (\Exception $e) {
                Yii::error('Error fetching student ID: ' . $e->getMessage());
            }
        }

        if (!$student_id) {
            return [
                'success' => false,
                'message' => 'Student record not found.'
            ];
        }

        // Verify fee structure belongs to student
        $fee_structure = Yii::$app->db->createCommand(
            "SELECT * FROM fee_structure
             WHERE fee_structure_id = :fee_structure_id
             AND student_id = :student_id
             AND session_id = :session_id
             AND (is_deleted = 0 OR is_deleted IS NULL)"
        )->bindValues([
            ':fee_structure_id' => $fee_structure_id,
            ':student_id' => $student_id,
            ':session_id' => $session_id
        ])->queryOne();

        if (!$fee_structure) {
            return [
                'success' => false,
                'message' => 'Fee structure not found or access denied.'
            ];
        }

        // Generate unique transaction ID
        $transaction_id = 'TXN' . time() . rand(1000, 9999);

        try {
            // Create payment record with pending status
            $payment_id = Yii::$app->db->createCommand()->insert('fee_payments', [
                'student_id' => $student_id,
                'fee_structure_id' => $fee_structure_id,
                'session_id' => $session_id,
                'amount_paid' => $amount,
                'payment_mode' => 'online',
                'gateway' => $payment_method,
                'transaction_id' => $transaction_id,
                'payment_date' => date('Y-m-d'),
                'status' => 'pending',
                'created_at' => date('Y-m-d H:i:s'),
                'school_id' => $this->school_id
            ])->execute();

            if ($payment_id) {
                $payment_id = Yii::$app->db->getLastInsertID();
            }

            // Log activity
            Yii::$app->Component->Activitylog(
                'Initiated online payment',
                'add',
                $student_id,
                'student',
                [
                    'module' => 'fee',
                    'fee_structure_id' => $fee_structure_id,
                    'payment_method' => $payment_method,
                    'amount' => $amount,
                    'transaction_id' => $transaction_id
                ]
            );

            // Generate payment gateway redirect URL based on method
            $redirect_url = $this->generatePaymentGatewayUrl($payment_method, $payment_id, $amount, $transaction_id, $fee_structure);

            return [
                'success' => true,
                'message' => 'Redirecting to payment gateway...',
                'redirect_url' => $redirect_url,
                'transaction_id' => $transaction_id
            ];
        } catch (\Exception $e) {
            Yii::error('Error processing online payment: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to process payment. Please try again.'
            ];
        }
    }

    /**
     * Process Stripe payment with card details
     * Note: Requires Stripe PHP SDK - Install via composer: composer require stripe/stripe-php
     */
    public function actionProcessStripePayment()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        if (!Yii::$app->request->isPost) {
            return [
                'success' => false,
                'message' => 'Invalid request method.'
            ];
        }

        $user_array = Yii::$app->session->get('user_array');
        $user_id = $user_array['id'] ?? null;
        $session_id = Yii::$app->Component->ActiveSession();

        // Get student_id
        $studentData = Yii::$app->db->createCommand(
            "SELECT referance as student_id FROM system_users 
             WHERE id = :user_id AND role_id = 4 LIMIT 1"
        )->bindValue(':user_id', $user_id)->queryOne();

        if (!$studentData) {
            return [
                'success' => false,
                'message' => 'Student not found.'
            ];
        }

        $student_id = $studentData['student_id'];
        $fee_structure_id = Yii::$app->request->post('fee_structure_id');
        $amount = floatval(Yii::$app->request->post('amount'));
        $gateway = Yii::$app->request->post('gateway');
        $payment_method_id = Yii::$app->request->post('payment_method_id');
        $card_holder_name = Yii::$app->request->post('card_holder_name');
        $card_email = Yii::$app->request->post('card_email');

        if (!$fee_structure_id || !$amount || !$gateway || !$payment_method_id) {
            return [
                'success' => false,
                'message' => 'Missing required payment information.'
            ];
        }

        // Get Stripe configuration
        $gatewaySettings = $this->getGatewaySettings($gateway);

        if (!$gatewaySettings || empty($gatewaySettings['secret_key'])) {
            return [
                'success' => false,
                'message' => 'Payment gateway is not properly configured.'
            ];
        }

        $stripeSecretKey = $gatewaySettings['secret_key'];

        try {
            // Generate return URL for payment completion/3D Secure
            $base_url = Yii::$app->request->hostInfo . Yii::$app->request->baseUrl;
            $return_url = $base_url . '/index.php?r=student/stripe-payment-return';

            // Use direct API call via cURL (no SDK required)
            $paymentIntent = $this->createStripePaymentIntent($stripeSecretKey, [
                'amount' => (int)($amount * 100), // Convert to cents
                'currency' => $gatewaySettings['currency'] ?? 'usd',
                'payment_method' => $payment_method_id,
                'confirmation_method' => 'manual',
                'confirm' => true,
                'return_url' => $return_url,
                'description' => 'Fee Payment - Structure ID: ' . $fee_structure_id,
                'metadata' => [
                    'student_id' => $student_id,
                    'fee_structure_id' => $fee_structure_id,
                    'school_id' => $this->school_id
                ],
                'receipt_email' => $card_email
            ]);

            if (!$paymentIntent || isset($paymentIntent['error'])) {
                $errorMsg = isset($paymentIntent['error']['message']) ? $paymentIntent['error']['message'] : 'Unknown error occurred';
                Yii::error('Stripe payment intent creation failed: ' . $errorMsg);
                return [
                    'success' => false,
                    'message' => 'Payment processing failed: ' . $errorMsg
                ];
            }

            // Generate transaction ID
            $transaction_id = 'STRIPE_' . time() . rand(1000, 9999);

            // Check payment status
            $intentStatus = $paymentIntent['status'] ?? null;

            if ($intentStatus === 'requires_action' || $intentStatus === 'requires_source_action') {
                // 3D Secure authentication required
                return [
                    'success' => true,
                    'requires_action' => true,
                    'client_secret' => $paymentIntent['client_secret'] ?? null,
                    'message' => 'Additional authentication required.'
                ];
            } elseif ($intentStatus === 'succeeded') {
                // Payment successful - record in database
                $receipt_number = 'RCP' . time() . rand(100, 999);
                $stripeTransactionId = $paymentIntent['id'] ?? $transaction_id;

                Yii::$app->db->createCommand()->insert('fee_payments', [
                    'student_id' => $student_id,
                    'fee_structure_id' => $fee_structure_id,
                    'session_id' => $session_id,
                    'amount_paid' => $amount,
                    'payment_mode' => 'online',
                    'gateway' => 'stripe',
                    'transaction_id' => $stripeTransactionId,
                    'receipt_number' => $receipt_number,
                    'payment_date' => date('Y-m-d'),
                    'status' => 'success',
                    'created_at' => date('Y-m-d H:i:s'),
                    'school_id' => $this->school_id,
                    'remarks' => 'Stripe payment - ' . $card_holder_name
                ])->execute();

                // Update fee structure paid amount
                Yii::$app->db->createCommand(
                    "UPDATE fee_structure 
                     SET paid_amount = paid_amount + :amount,
                         balance_amount = balance_amount - :amount,
                         payment_status = CASE 
                             WHEN balance_amount - :amount <= 0 THEN 'paid'
                             ELSE payment_status 
                         END,
                         updated_at = :updated_at
                     WHERE fee_structure_id = :fee_structure_id"
                )->bindValues([
                    ':amount' => $amount,
                    ':fee_structure_id' => $fee_structure_id,
                    ':updated_at' => date('Y-m-d H:i:s')
                ])->execute();

                // Log successful payment
                Yii::$app->Component->Activitylog(
                    'Stripe payment completed',
                    'add',
                    $student_id,
                    'student',
                    [
                        'module' => 'fee',
                        'fee_structure_id' => $fee_structure_id,
                        'amount' => $amount,
                        'transaction_id' => $stripeTransactionId,
                        'receipt_number' => $receipt_number
                    ]
                );

                return [
                    'success' => true,
                    'message' => 'Payment completed successfully!',
                    'receipt_number' => $receipt_number,
                    'transaction_id' => $stripeTransactionId,
                    'redirect_url' => \yii\helpers\Url::to(['student/fee', 'payment' => 'success'])
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Payment was not completed. Status: ' . ($intentStatus ?? 'unknown')
                ];
            }
        } catch (\Exception $e) {
            // Log the error
            Yii::error('Stripe payment error: ' . $e->getMessage());

            return [
                'success' => false,
                'message' => 'Payment processing failed: ' . $e->getMessage()
            ];
        }
    }
    /**
     * Generate payment gateway URL
     */
    private function generatePaymentGatewayUrl($payment_method, $payment_id, $amount, $transaction_id, $fee_structure)
    {
        $base_url = Yii::$app->request->hostInfo . Yii::$app->request->baseUrl;

        // Return URL for payment callback
        $return_url = $base_url . '/student/payment-callback?payment_id=' . $payment_id . '&transaction_id=' . $transaction_id;
        $cancel_url = $base_url . '/student/fee';

        switch ($payment_method) {
            case 'razorpay':
                // Razorpay integration - redirect to Razorpay checkout
                return $base_url . '/student/razorpay-checkout?payment_id=' . $payment_id . '&amount=' . $amount . '&transaction_id=' . $transaction_id;

            case 'paypal':
                // PayPal integration - redirect to PayPal checkout
                return $base_url . '/student/paypal-checkout?payment_id=' . $payment_id . '&amount=' . $amount . '&transaction_id=' . $transaction_id;

            case 'stripe':
                // Stripe integration - redirect to Stripe checkout
                return $base_url . '/student/stripe-checkout?payment_id=' . $payment_id . '&amount=' . $amount . '&transaction_id=' . $transaction_id;

            default:
                return $cancel_url;
        }
    }

    /**
     * Stripe Payment Return - Handle redirect after 3D Secure or other authentication
     */
    public function actionStripePaymentReturn()
    {
        $payment_intent = Yii::$app->request->get('payment_intent');
        $payment_intent_client_secret = Yii::$app->request->get('payment_intent_client_secret');
        $redirect_status = Yii::$app->request->get('redirect_status');

        if (!$payment_intent) {
            Yii::$app->session->setFlash('error', 'Invalid payment return.');
            return $this->redirect(['student/fee']);
        }

        // Get payment record by looking up the Stripe payment intent ID
        $payment = Yii::$app->db->createCommand(
            "SELECT * FROM fee_payments 
             WHERE transaction_id LIKE :payment_intent
             ORDER BY created_at DESC LIMIT 1"
        )->bindValue(':payment_intent', '%' . $payment_intent . '%')->queryOne();

        if (!$payment) {
            // Try to find by session
            $user_array = Yii::$app->session->get('user_array');
            $user_id = $user_array['id'] ?? null;

            if ($user_id) {
                $studentData = Yii::$app->db->createCommand(
                    "SELECT referance as student_id FROM system_users 
                     WHERE id = :user_id AND role_id = 4 LIMIT 1"
                )->bindValue(':user_id', $user_id)->queryOne();

                $student_id = $studentData['student_id'] ?? null;

                if ($student_id) {
                    // Try to get the most recent pending Stripe payment
                    $payment = Yii::$app->db->createCommand(
                        "SELECT * FROM fee_payments 
                         WHERE student_id = :student_id 
                         AND gateway = 'stripe'
                         AND status = 'pending'
                         ORDER BY created_at DESC LIMIT 1"
                    )->bindValue(':student_id', $student_id)->queryOne();
                }
            }
        }

        if (!$payment) {
            Yii::$app->session->setFlash('error', 'Payment record not found.');
            return $this->redirect(['student/fee']);
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            if ($redirect_status === 'succeeded') {
                // Payment successful - update records
                Yii::$app->db->createCommand()
                    ->update('fee_payments', [
                        'status' => 'success',
                        'approval_status' => 'approved',
                        'transaction_id' => $payment_intent,
                        'remarks' => 'Stripe payment completed with 3D Secure'
                    ], [
                        'payment_id' => $payment['payment_id']
                    ])
                    ->execute();

                // Update fee structure
                $fee_structure_id = $payment['fee_structure_id'];
                $amount_paid = floatval($payment['amount_paid']);

                $fee_structure = Yii::$app->db->createCommand(
                    "SELECT * FROM fee_structure WHERE fee_structure_id = :fee_structure_id"
                )->bindValue(':fee_structure_id', $fee_structure_id)->queryOne();

                if ($fee_structure) {
                    $new_paid_amount = floatval($fee_structure['paid_amount'] ?? 0) + $amount_paid;
                    $new_balance = floatval($fee_structure['net_amount'] ?? 0) - $new_paid_amount;
                    $new_balance = max(0, $new_balance);

                    $payment_status = 'partial';
                    if ($new_balance <= 0) {
                        $payment_status = 'paid';
                    }

                    Yii::$app->db->createCommand()
                        ->update('fee_structure', [
                            'paid_amount' => $new_paid_amount,
                            'balance_amount' => $new_balance,
                            'payment_status' => $payment_status
                        ], [
                            'fee_structure_id' => $fee_structure_id
                        ])
                        ->execute();
                }

                $transaction->commit();

                // Log activity
                Yii::$app->Component->Activitylog(
                    'Stripe payment completed (3D Secure)',
                    'update',
                    $payment['student_id'],
                    'student',
                    [
                        'module' => 'fee',
                        'payment_id' => $payment['payment_id'],
                        'payment_intent' => $payment_intent,
                        'amount' => $amount_paid
                    ]
                );

                Yii::$app->session->setFlash('success', 'Payment completed successfully!');
            } else {
                // Payment failed
                Yii::$app->db->createCommand()
                    ->update('fee_payments', [
                        'status' => 'failed',
                        'remarks' => 'Stripe payment failed: ' . $redirect_status
                    ], [
                        'payment_id' => $payment['payment_id']
                    ])
                    ->execute();

                $transaction->commit();

                // Log activity
                Yii::$app->Component->Activitylog(
                    'Stripe payment failed',
                    'update',
                    $payment['student_id'],
                    'student',
                    [
                        'module' => 'fee',
                        'payment_id' => $payment['payment_id'],
                        'status' => $redirect_status
                    ]
                );

                Yii::$app->session->setFlash('error', 'Payment failed. Please try again.');
            }
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error('Error processing Stripe payment return: ' . $e->getMessage());
            Yii::$app->session->setFlash('error', 'Error processing payment. Please contact support.');
        }

        return $this->redirect(['student/fee']);
    }

    /**
     * Payment Callback - Handle payment gateway response
     */
    public function actionPaymentCallback()
    {
        $payment_id = Yii::$app->request->get('payment_id');
        $transaction_id = Yii::$app->request->get('transaction_id');
        $status = Yii::$app->request->get('status', 'failed');
        $gateway_response = Yii::$app->request->get();

        if (!$payment_id || !$transaction_id) {
            Yii::$app->session->setFlash('error', 'Invalid payment callback.');
            return $this->redirect(['student/fee']);
        }

        $user_array = Yii::$app->session->get('user_array');
        $user_id = $user_array['id'] ?? null;
        $session_id = Yii::$app->Component->ActiveSession();

        // Get student_id
        $student_id = null;
        if ($user_id) {
            try {
                $studentData = Yii::$app->db->createCommand(
                    "SELECT referance as student_id FROM system_users 
                     WHERE id = :user_id AND role_id = 4 LIMIT 1"
                )->bindValue(':user_id', $user_id)->queryOne();
                $student_id = $studentData['student_id'] ?? null;
            } catch (\Exception $e) {
                Yii::error('Error fetching student ID: ' . $e->getMessage());
            }
        }

        // Get payment record
        $payment = Yii::$app->db->createCommand(
            "SELECT * FROM fee_payments 
             WHERE payment_id = :payment_id 
             AND transaction_id = :transaction_id
             AND student_id = :student_id"
        )->bindValues([
            ':payment_id' => $payment_id,
            ':transaction_id' => $transaction_id,
            ':student_id' => $student_id
        ])->queryOne();

        if (!$payment) {
            Yii::$app->session->setFlash('error', 'Payment record not found.');
            return $this->redirect(['student/fee']);
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            if ($status === 'success' || $status === 'completed') {
                // Update payment status
                $updateData = [
                    'status' => 'success',
                    'approval_status' => 'approved'
                ];

                // Add gateway response if column exists, otherwise add to remarks
                $tableSchema = Yii::$app->db->getTableSchema('fee_payments');
                if ($tableSchema && isset($tableSchema->columns['gateway_response'])) {
                    $updateData['gateway_response'] = json_encode($gateway_response);
                } else {
                    $updateData['remarks'] = 'Gateway Response: ' . json_encode($gateway_response);
                }

                if ($tableSchema && isset($tableSchema->columns['updated_at'])) {
                    $updateData['updated_at'] = date('Y-m-d H:i:s');
                }

                Yii::$app->db->createCommand()
                    ->update('fee_payments', $updateData, [
                        'payment_id' => $payment_id
                    ])
                    ->execute();

                // Update fee structure
                $fee_structure_id = $payment['fee_structure_id'];
                $amount_paid = floatval($payment['amount_paid']);

                // Get current fee structure
                $fee_structure = Yii::$app->db->createCommand(
                    "SELECT * FROM fee_structure WHERE fee_structure_id = :fee_structure_id"
                )->bindValue(':fee_structure_id', $fee_structure_id)->queryOne();

                if ($fee_structure) {
                    $new_paid_amount = floatval($fee_structure['paid_amount'] ?? 0) + $amount_paid;
                    $new_balance = floatval($fee_structure['net_amount'] ?? 0) - $new_paid_amount;
                    $new_balance = max(0, $new_balance);

                    $payment_status = 'partial';
                    if ($new_balance <= 0) {
                        $payment_status = 'paid';
                    }

                    Yii::$app->db->createCommand()
                        ->update('fee_structure', [
                            'paid_amount' => $new_paid_amount,
                            'balance_amount' => $new_balance,
                            'payment_status' => $payment_status
                        ], [
                            'fee_structure_id' => $fee_structure_id
                        ])
                        ->execute();
                }

                $transaction->commit();

                // Log activity
                Yii::$app->Component->Activitylog(
                    'Online payment completed successfully',
                    'update',
                    $student_id,
                    'student',
                    [
                        'module' => 'fee',
                        'payment_id' => $payment_id,
                        'transaction_id' => $transaction_id,
                        'amount' => $amount_paid
                    ]
                );

                Yii::$app->session->setFlash('success', 'Payment completed successfully!');
            } else {
                // Payment failed
                $updateData = [
                    'status' => 'failed'
                ];

                // Add gateway response if column exists, otherwise add to remarks
                $tableSchema = Yii::$app->db->getTableSchema('fee_payments');
                if ($tableSchema && isset($tableSchema->columns['gateway_response'])) {
                    $updateData['gateway_response'] = json_encode($gateway_response);
                } else {
                    $updateData['remarks'] = 'Gateway Response: ' . json_encode($gateway_response);
                }

                if ($tableSchema && isset($tableSchema->columns['updated_at'])) {
                    $updateData['updated_at'] = date('Y-m-d H:i:s');
                }

                Yii::$app->db->createCommand()
                    ->update('fee_payments', $updateData, [
                        'payment_id' => $payment_id
                    ])
                    ->execute();

                $transaction->commit();

                // Log activity
                Yii::$app->Component->Activitylog(
                    'Online payment failed',
                    'update',
                    $student_id,
                    'student',
                    [
                        'module' => 'fee',
                        'payment_id' => $payment_id,
                        'transaction_id' => $transaction_id,
                        'status' => $status
                    ]
                );

                Yii::$app->session->setFlash('error', 'Payment failed. Please try again.');
            }
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error('Error processing payment callback: ' . $e->getMessage());
            Yii::$app->session->setFlash('error', 'Error processing payment. Please contact support.');
        }

        return $this->redirect(['student/fee']);
    }

    /**
     * Online Courses
     */
    public function actionCourses()
    {
        Yii::$app->Component->Activitylog(
            'Viewed online courses',
            'view',
            Yii::$app->session->get('user_array')['referance'] ?? null,
            'student',
            ['module' => 'courses']
        );

        return $this->render('courses');
    }

    /**
     * Zoom Classes
     */
    public function actionZoom()
    {
        Yii::$app->Component->Activitylog(
            'Viewed Zoom classes',
            'view',
            Yii::$app->session->get('user_array')['referance'] ?? null,
            'student',
            ['module' => 'zoom']
        );

        return $this->render('zoom');
    }

    /**
     * Google Meet Classes
     */
    public function actionMeet()
    {
        Yii::$app->Component->Activitylog(
            'Viewed Google Meet classes',
            'view',
            Yii::$app->session->get('user_array')['referance'] ?? null,
            'student',
            ['module' => 'meet']
        );

        return $this->render('meet');
    }

    /**
     * Class Timetable
     */
    public function actionTimetable()
    {
        $user_array = Yii::$app->session->get('user_array');
        $user_id = $user_array['id'] ?? null;
        $student_data = null;
        $weekly_timetable = [];
        $session_id = Yii::$app->Component->ActiveSession();

        // Get student data
        if ($user_id) {
            try {
                $student_data = Yii::$app->db->createCommand(
                    "SELECT s.*, c.class_name, sec.section_name, sch.school_name
                     FROM students s
                     LEFT JOIN classes c ON s.class_id = c.id
                     LEFT JOIN sections sec ON s.section_id = sec.id
                     LEFT JOIN school sch ON s.school_id = sch.school_id
                     WHERE s.student_id = (
                         SELECT referance FROM system_users WHERE id = :user_id
                     ) AND s.school_id = :school_id"
                )->bindValues([
                    ':user_id' => $user_id,
                    ':school_id' => $this->school_id
                ])->queryOne();

                if ($student_data && $session_id) {
                    $class_id = $student_data['class_id'];
                    $section_id = $student_data['section_id'];

                    // Get full weekly timetable
                    try {
                        $weekly_timetable = Yii::$app->db->createCommand("
                            SELECT 
                                tt.*,
                                tp.period_name,
                                tp.start_time,
                                tp.end_time,
                                tp.period_order,
                                tp.period_type,
                                sub.subject_name,
                                sub.subject_code,
                                CONCAT(st.first_name, ' ', st.last_name) as teacher_name,
                                st.staff_id as teacher_id,
                                c.class_name,
                                s.section_name,
                                tt.room_number
                            FROM timetables tt
                            INNER JOIN time_periods tp ON tt.time_period_id = tp.id
                            INNER JOIN subjects sub ON tt.subject_id = sub.id
                            LEFT JOIN staff st ON tt.teacher_id = st.staff_id
                            INNER JOIN classes c ON tt.class_id = c.id
                            LEFT JOIN sections s ON tt.section_id = s.id
                            WHERE tt.class_id = :class_id
                            AND (tt.section_id = :section_id OR tt.section_id IS NULL)
                            AND tt.school_id = :school_id
                            AND tt.session_id = :session_id
                            ORDER BY tt.day_of_week ASC, tp.period_order ASC
                        ")->bindValues([
                            ':class_id' => $class_id,
                            ':section_id' => $section_id,
                            ':school_id' => $this->school_id,
                            ':session_id' => $session_id
                        ])->queryAll();
                    } catch (\Exception $e) {
                        Yii::error('Error fetching weekly timetable: ' . $e->getMessage());
                        $weekly_timetable = [];
                    }
                }
            } catch (\Exception $e) {
                Yii::error('Error fetching student data for timetable: ' . $e->getMessage());
            }
        }

        // Log activity
        Yii::$app->Component->Activitylog(
            'Viewed full timetable',
            'view',
            $student_data['student_id'] ?? null,
            'student',
            ['module' => 'timetable']
        );

        return $this->render('timetable', [
            'student_data' => $student_data,
            'weekly_timetable' => $weekly_timetable,
            'permissions' => $this->getPermissionsForView('timetable')
        ]);
    }

    /**
     * Syllabus
     */
    public function actionSyllabus()
    {
        Yii::$app->Component->Activitylog(
            'Viewed syllabus',
            'view',
            Yii::$app->session->get('user_array')['referance'] ?? null,
            'student',
            ['module' => 'syllabus']
        );

        $user_id = Yii::$app->session->get('user_array')['id'] ?? null;
        $session_id = Yii::$app->Component->ActiveSession();

        // Get student data
        $student = null;
        $class_id = null;
        $section_id = null;

        if ($user_id) {
            $student = Yii::$app->db->createCommand(
                "SELECT s.*, c.class_name, c.class_code, sec.section_name
                 FROM students s
                 LEFT JOIN classes c ON s.class_id = c.id
                 LEFT JOIN sections sec ON s.section_id = sec.id
                 WHERE s.student_id = (
                     SELECT referance FROM system_users WHERE id = :user_id
                 ) AND s.school_id = :school_id"
            )->bindValues([
                ':user_id' => $user_id,
                ':school_id' => $this->school_id
            ])->queryOne();

            if ($student) {
                $class_id = $student['class_id'];
                $section_id = $student['section_id'];
            }
        }

        if (!$class_id) {
            Yii::$app->session->setFlash('error', 'Class information not found. Please contact administrator.');
            return $this->render('syllabus', [
                'class' => null,
                'subjectsData' => [],
                'subjects' => [],
                'selectedSubjectId' => null,
                'stats' => ['total' => 0, 'pending' => 0, 'approved' => 0, 'completed' => 0]
            ]);
        }

        // Get subjects for this class (from subject_groups)
        $subjects = Yii::$app->db->createCommand("
            SELECT DISTINCT s.id, s.subject_name, s.subject_code
            FROM subject_groups sg
            INNER JOIN subjects s ON FIND_IN_SET(s.id, REPLACE(REPLACE(REPLACE(sg.subject_ids, '[', ''), ']', ''), '\"', ''))
            WHERE sg.class_id = :class_id 
            AND sg.school_id = :school_id 
            AND sg.session_id = :session_id
            ORDER BY s.subject_name ASC
        ")->bindValues([
            ':class_id' => $class_id,
            ':school_id' => $this->school_id,
            ':session_id' => $session_id
        ])->queryAll();

        // Get lesson plans for this class
        $lessonPlans = Yii::$app->db->createCommand("
            SELECT 
                lp.*,
                s.subject_name,
                s.subject_code,
                sec.section_name,
                u.username as created_by_name,
                (SELECT COUNT(*) FROM lesson_resources lr WHERE lr.lesson_plan_id = lp.id) as resource_count,
                (SELECT completion_status FROM lesson_progress lpr WHERE lpr.lesson_plan_id = lp.id ORDER BY lpr.id DESC LIMIT 1) as progress_status,
                (SELECT completion_percentage FROM lesson_progress lpr WHERE lpr.lesson_plan_id = lp.id ORDER BY lpr.id DESC LIMIT 1) as completion_percentage
            FROM lesson_plans lp
            LEFT JOIN subjects s ON lp.subject_id = s.id
            LEFT JOIN sections sec ON lp.section_id = sec.id
            LEFT JOIN system_users u ON lp.created_by = u.id
            WHERE lp.class_id = :class_id 
            AND lp.school_id = :school_id 
            AND lp.session_id = :session_id
            ORDER BY lp.created_at DESC
        ")->bindValues([
            ':class_id' => $class_id,
            ':school_id' => $this->school_id,
            ':session_id' => $session_id
        ])->queryAll();

        // Get syllabus mapping for this class
        $syllabusMapping = Yii::$app->db->createCommand("
            SELECT 
                sm.*,
                s.subject_name,
                s.subject_code
            FROM syllabus_mapping sm
            LEFT JOIN subjects s ON sm.subject_id = s.id
            WHERE sm.class_id = :class_id 
            AND sm.school_id = :school_id 
            AND sm.session_id = :session_id
            AND sm.is_active = 1
            ORDER BY sm.subject_id, sm.display_order, sm.chapter_number, sm.topic_name
        ")->bindValues([
            ':class_id' => $class_id,
            ':school_id' => $this->school_id,
            ':session_id' => $session_id
        ])->queryAll();

        // Get statistics
        $stats = [
            'total' => count($lessonPlans),
            'draft' => 0,
            'pending' => 0,
            'approved' => 0,
            'completed' => 0
        ];

        foreach ($lessonPlans as $plan) {
            $status = $plan['status'] ?? 'draft';
            if (isset($stats[$status])) {
                $stats[$status]++;
            }
        }

        // Organize data by subject
        $subjectsData = [];
        foreach ($subjects as $subject) {
            $subjectsData[$subject['id']] = [
                'subject' => $subject,
                'lessonPlans' => [],
                'syllabusMapping' => []
            ];
        }

        // Group lesson plans by subject
        foreach ($lessonPlans as $plan) {
            $planSubjectId = $plan['subject_id'] ?? 0;
            if (isset($subjectsData[$planSubjectId])) {
                $subjectsData[$planSubjectId]['lessonPlans'][] = $plan;
            }
        }

        // Group syllabus mapping by subject
        foreach ($syllabusMapping as $mapping) {
            $mappingSubjectId = $mapping['subject_id'] ?? 0;
            if (isset($subjectsData[$mappingSubjectId])) {
                $subjectsData[$mappingSubjectId]['syllabusMapping'][] = $mapping;
            }
        }

        return $this->render('syllabus', [
            'class' => $student ? [
                'id' => $class_id,
                'class_name' => $student['class_name'],
                'class_code' => $student['class_code'] ?? null
            ] : null,
            'subjectsData' => $subjectsData,
            'subjects' => $subjects,
            'selectedSubjectId' => null,
            'stats' => $stats
        ]);
    }

    /**
     * Online Exam
     */
    public function actionOnlineexam()
    {
        Yii::$app->Component->Activitylog(
            'Viewed online exams',
            'view',
            Yii::$app->session->get('user_array')['referance'] ?? null,
            'student',
            ['module' => 'onlineexam']
        );

        return $this->render('onlineexam');
    }

    /**
     * Apply Leave
     * Route: student/apply-leave (note: module link should use apply-leave, not apply_leave)
     */
    public function actionApplyLeave()
    {
        $user_array = Yii::$app->session->get('user_array');
        $student_id = $user_array['referance'] ?? null;

        if (!$student_id) {
            Yii::$app->session->setFlash('toast', 'Student information not found.');
            return $this->redirect(['student/dashboard']);
        }

        // Get student information
        $student = Yii::$app->db->createCommand("
            SELECT student_id, first_name, last_name, admission_no
            FROM students
            WHERE student_id = :student_id AND school_id = :school_id
        ")->bindValues([
            ':student_id' => $student_id,
            ':school_id' => $this->school_id
        ])->queryOne();

        if (!$student) {
            Yii::$app->session->setFlash('toast', 'Student not found.');
            return $this->redirect(['student/dashboard']);
        }

        // Get leave types available for students
        $leave_types = Yii::$app->db->createCommand("
            SELECT * FROM leave_types 
            WHERE school_id = :school_id 
            AND status = 1
            ORDER BY name ASC
        ")->bindValue(':school_id', $this->school_id)->queryAll();

        // Get total count for pagination
        $total_leaves = Yii::$app->db->createCommand("
            SELECT COUNT(*) 
            FROM leaves l
            WHERE l.applicant_id = :student_id
            AND l.applicant_type = 'student'
            AND l.school_id = :school_id
        ")->bindValues([
            ':student_id' => $student_id,
            ':school_id' => $this->school_id
        ])->queryScalar();

        // Pagination settings
        $page_size = 10;
        $current_page = Yii::$app->request->get('page', 1);
        $offset = ($current_page - 1) * $page_size;
        $total_pages = ceil($total_leaves / $page_size);

        // Get previous leaves for this student with pagination
        $previous_leaves = Yii::$app->db->createCommand("
            SELECT 
                l.*,
                lt.name as leave_type_name,
                DATEDIFF(l.end_date, l.start_date) + 1 as days
            FROM leaves l
            LEFT JOIN leave_types lt ON l.leave_type_id = lt.leave_type_id
            WHERE l.applicant_id = :student_id
            AND l.applicant_type = 'student'
            AND l.school_id = :school_id
            ORDER BY l.created_at DESC
            LIMIT :limit OFFSET :offset
        ")->bindValues([
            ':student_id' => $student_id,
            ':school_id' => $this->school_id,
            ':limit' => $page_size,
            ':offset' => $offset
        ])->queryAll();

        // Get session ID
        $session_id = Yii::$app->Component->ActiveSession();

        Yii::$app->Component->Activitylog(
            'Viewed apply leave',
            'view',
            $student_id,
            'student',
            ['module' => 'apply_leave']
        );

        return $this->render('apply_leave', [
            'student' => $student,
            'leave_types' => $leave_types,
            'previous_leaves' => $previous_leaves,
            'session_id' => $session_id,
            'current_page' => $current_page,
            'total_pages' => $total_pages,
            'total_leaves' => $total_leaves
        ]);
    }

    /**
     * Save student leave application - AJAX endpoint
     */
    public function actionSaveStudentLeave()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isPost) {
            return ['success' => false, 'message' => 'Invalid request method'];
        }

        $user_array = Yii::$app->session->get('user_array');
        $student_id = $user_array['referance'] ?? null;

        if (!$student_id) {
            return ['success' => false, 'message' => 'Student information not found'];
        }

        $data = Yii::$app->request->post();
        $leave_id = isset($data['leave_id']) && $data['leave_id'] ? intval($data['leave_id']) : null;
        $isEdit = $leave_id !== null;

        $session_id = Yii::$app->Component->ActiveSession();
        $transaction = Yii::$app->db->beginTransaction();

        try {
            $leave_type_id = filter_var($data['leave_type_id'] ?? 0, FILTER_VALIDATE_INT);
            $start_date = trim($data['start_date'] ?? '');
            $end_date = trim($data['end_date'] ?? '');
            $reason = trim($data['reason'] ?? '');

            // Validation
            if (!$leave_type_id) {
                return ['success' => false, 'message' => 'Leave Type is required'];
            }

            if (empty($start_date) || empty($end_date)) {
                return ['success' => false, 'message' => 'Start date and End date are required'];
            }

            // Convert dates
            $start_date_formatted = date('Y-m-d', strtotime($start_date));
            $end_date_formatted = date('Y-m-d', strtotime($end_date));

            if ($start_date_formatted > $end_date_formatted) {
                return ['success' => false, 'message' => 'Start date cannot be after end date'];
            }

            // Validate that dates are not in the past
            if ($start_date_formatted < date('Y-m-d')) {
                return ['success' => false, 'message' => 'Start date cannot be in the past'];
            }

            if (empty($reason)) {
                return ['success' => false, 'message' => 'Reason is required'];
            }

            if ($isEdit) {
                // Check if leave exists and belongs to this student
                $existing_leave = Yii::$app->db->createCommand("
                    SELECT * FROM leaves 
                    WHERE leave_id = :leave_id 
                    AND applicant_id = :student_id
                    AND applicant_type = 'student'
                    AND school_id = :school_id
                ")->bindValues([
                    ':leave_id' => $leave_id,
                    ':student_id' => $student_id,
                    ':school_id' => $this->school_id
                ])->queryOne();

                if (!$existing_leave) {
                    return ['success' => false, 'message' => 'Leave not found or access denied'];
                }

                if ($existing_leave['status'] != 'pending') {
                    return ['success' => false, 'message' => 'Only pending leaves can be edited'];
                }

                // Update leave application
                Yii::$app->db->createCommand()->update('leaves', [
                    'leave_type_id' => $leave_type_id,
                    'applicant_role' => '4',
                    'start_date' => $start_date_formatted,
                    'end_date' => $end_date_formatted,
                    'reason' => $reason,
                    'updated_at' => date('Y-m-d H:i:s')
                ], [
                    'leave_id' => $leave_id,
                    'school_id' => $this->school_id
                ])->execute();

                $transaction->commit();

                // Log activity
                Yii::$app->Component->Activitylog(
                    'Updated leave application',
                    'update',
                    $leave_id,
                    'leave',
                    [
                        'applicant_id' => $student_id,
                        'applicant_type' => 'student',
                        'leave_type_id' => $leave_type_id
                    ]
                );

                return [
                    'success' => true,
                    'message' => 'Leave application updated successfully!',
                    'leave_id' => $leave_id
                ];
            } else {
                // Insert leave application
                Yii::$app->db->createCommand()->insert('leaves', [
                    'applicant_id' => $student_id,
                    'applicant_type' => 'student',
                    'applicant_role' => '4',
                    'leave_type_id' => $leave_type_id,
                    'start_date' => $start_date_formatted,
                    'end_date' => $end_date_formatted,
                    'reason' => $reason,
                    'status' => 'pending',
                    'session_id' => $session_id,
                    'school_id' => $this->school_id,
                    'submitted_by' => $user_array['id'],
                    'created_at' => date('Y-m-d H:i:s')
                ])->execute();

                $leave_id = Yii::$app->db->getLastInsertID();
                $transaction->commit();

                // Log activity
                Yii::$app->Component->Activitylog(
                    'Created leave application',
                    'create',
                    $leave_id,
                    'leave',
                    [
                        'applicant_id' => $student_id,
                        'applicant_type' => 'student',
                        'leave_type_id' => $leave_type_id
                    ]
                );

                return [
                    'success' => true,
                    'message' => 'Leave application submitted successfully!',
                    'leave_id' => $leave_id
                ];
            }
        } catch (\Exception $e) {
            $transaction->rollBack();
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get availed leaves for current student - AJAX endpoint
     */
    public function actionGetStudentAvailedLeaves()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isPost) {
            return ['success' => false, 'message' => 'Invalid request method'];
        }

        try {
            $user_array = Yii::$app->session->get('user_array');
            $student_id = $user_array['referance'] ?? null;

            if (!$student_id) {
                return ['success' => false, 'message' => 'Student information not found'];
            }

            $data = Yii::$app->request->post();
            $leave_type_id = filter_var($data['leave_type_id'] ?? 0, FILTER_VALIDATE_INT);

            if (!$leave_type_id) {
                return ['success' => false, 'message' => 'Leave type ID is required'];
            }

            // Get availed leaves for the student and leave type
            $leaves = Yii::$app->db->createCommand("
                SELECT 
                    leave_id,
                    start_date,
                    end_date,
                    reason,
                    status,
                    created_at,
                    DATEDIFF(end_date, start_date) + 1 as days
                FROM leaves
                WHERE applicant_id = :student_id
                AND applicant_type = 'student'
                AND leave_type_id = :leave_type_id
                AND school_id = :school_id
                ORDER BY start_date DESC
                LIMIT 50
            ")->bindValues([
                ':student_id' => $student_id,
                ':leave_type_id' => $leave_type_id,
                ':school_id' => $this->school_id
            ])->queryAll();

            return [
                'success' => true,
                'leaves' => $leaves
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Visitor Book
     */
    public function actionVisitors()
    {
        Yii::$app->Component->Activitylog(
            'Viewed visitor book',
            'view',
            Yii::$app->session->get('user_array')['referance'] ?? null,
            'student',
            ['module' => 'visitors']
        );

        return $this->render('visitors');
    }

    /**
     * Download Center
     */
    public function actionDownload()
    {
        Yii::$app->Component->Activitylog(
            'Viewed download center',
            'view',
            Yii::$app->session->get('user_array')['referance'] ?? null,
            'student',
            ['module' => 'download']
        );

        return $this->render('download');
    }

    /**
     * My Attendance
     */
    public function actionAttendance()
    {
        Yii::$app->Component->Activitylog(
            'Viewed attendance',
            'view',
            Yii::$app->session->get('user_array')['referance'] ?? null,
            'student',
            ['module' => 'attendance']
        );

        $user_id = Yii::$app->session->get('user_array')['id'] ?? null;
        $session_id = Yii::$app->Component->ActiveSession();

        // Get student data
        $student = null;
        $student_id = null;

        if ($user_id) {
            $student = Yii::$app->db->createCommand(
                "SELECT s.*, c.class_name, sec.section_name
                 FROM students s
                 LEFT JOIN classes c ON s.class_id = c.id
                 LEFT JOIN sections sec ON s.section_id = sec.id
                 WHERE s.student_id = (
                     SELECT referance FROM system_users WHERE id = :user_id
                 ) AND s.school_id = :school_id"
            )->bindValues([
                ':user_id' => $user_id,
                ':school_id' => $this->school_id
            ])->queryOne();

            if ($student) {
                $student_id = $student['student_id'];
            }
        }

        // Get selected month/year from request or use current
        $selectedYear = Yii::$app->request->get('year', date('Y'));
        $selectedMonth = Yii::$app->request->get('month', date('m'));

        // Get attendance data for selected month
        $monthlyAttendance = [];
        $monthlyStats = [
            'total' => 0,
            'present' => 0,
            'absent' => 0,
            'late' => 0,
            'half_day' => 0,
            'holiday' => 0,
            'percentage' => 0
        ];

        if ($student_id) {
            $daysInMonth = (int)date('t', strtotime("$selectedYear-$selectedMonth-01"));

            // Get all attendance records for the month
            $attendanceRecords = Yii::$app->db->createCommand("
                SELECT 
                    DATE(attendance_date) as date,
                    status,
                    remarks
                FROM attendance
                WHERE student_id = :student_id
                AND school_id = :school_id
                AND session_id = :session_id
                AND YEAR(attendance_date) = :year
                AND MONTH(attendance_date) = :month
                ORDER BY attendance_date ASC
            ")->bindValues([
                ':student_id' => $student_id,
                ':school_id' => $this->school_id,
                ':session_id' => $session_id,
                ':year' => $selectedYear,
                ':month' => $selectedMonth
            ])->queryAll();

            // Organize by date
            foreach ($attendanceRecords as $record) {
                $date = $record['date'];
                $status = strtolower($record['status'] ?? 'absent');
                $monthlyAttendance[$date] = [
                    'status' => $status,
                    'remarks' => $record['remarks'] ?? ''
                ];

                // Count stats
                $monthlyStats['total']++;
                if (isset($monthlyStats[$status])) {
                    $monthlyStats[$status]++;
                }
            }

            // Calculate percentage (present / (present + absent + late + half_day))
            $workingDays = $monthlyStats['present'] + $monthlyStats['absent'] + $monthlyStats['late'] + $monthlyStats['half_day'];
            if ($workingDays > 0) {
                $monthlyStats['percentage'] = round(($monthlyStats['present'] / $workingDays) * 100, 1);
            }
        }

        // Get overall attendance statistics (all time)
        $overallStats = [
            'total' => 0,
            'present' => 0,
            'absent' => 0,
            'late' => 0,
            'half_day' => 0,
            'percentage' => 0
        ];

        if ($student_id) {
            $overallData = Yii::$app->db->createCommand("
                SELECT 
                    status,
                    COUNT(*) as count
                FROM attendance
                WHERE student_id = :student_id
                AND school_id = :school_id
                AND session_id = :session_id
                GROUP BY status
            ")->bindValues([
                ':student_id' => $student_id,
                ':school_id' => $this->school_id,
                ':session_id' => $session_id
            ])->queryAll();

            foreach ($overallData as $row) {
                $status = strtolower($row['status']);
                $count = (int)$row['count'];
                $overallStats['total'] += $count;
                if (isset($overallStats[$status])) {
                    $overallStats[$status] = $count;
                }
            }

            $workingDays = $overallStats['present'] + $overallStats['absent'] + $overallStats['late'] + $overallStats['half_day'];
            if ($workingDays > 0) {
                $overallStats['percentage'] = round(($overallStats['present'] / $workingDays) * 100, 1);
            }
        }

        // Get monthly attendance summary for chart (last 6 months)
        $monthlySummary = [];
        for ($i = 5; $i >= 0; $i--) {
            $monthDate = date('Y-m', strtotime("-$i months"));
            $year = date('Y', strtotime("-$i months"));
            $month = date('m', strtotime("-$i months"));
            $monthName = date('M Y', strtotime("-$i months"));

            if ($student_id) {
                $monthData = Yii::$app->db->createCommand("
                    SELECT 
                        status,
                        COUNT(*) as count
                    FROM attendance
                    WHERE student_id = :student_id
                    AND school_id = :school_id
                    AND session_id = :session_id
                    AND YEAR(attendance_date) = :year
                    AND MONTH(attendance_date) = :month
                    GROUP BY status
                ")->bindValues([
                    ':student_id' => $student_id,
                    ':school_id' => $this->school_id,
                    ':session_id' => $session_id,
                    ':year' => $year,
                    ':month' => $month
                ])->queryAll();

                $present = 0;
                $absent = 0;
                $late = 0;
                $halfDay = 0;

                foreach ($monthData as $row) {
                    $status = strtolower($row['status']);
                    $count = (int)$row['count'];
                    if ($status == 'present') $present = $count;
                    elseif ($status == 'absent') $absent = $count;
                    elseif ($status == 'late') $late = $count;
                    elseif ($status == 'half_day') $halfDay = $count;
                }

                $total = $present + $absent + $late + $halfDay;
                $percentage = $total > 0 ? round(($present / $total) * 100, 1) : 0;

                $monthlySummary[] = [
                    'month' => $monthName,
                    'present' => $present,
                    'absent' => $absent,
                    'late' => $late,
                    'half_day' => $halfDay,
                    'total' => $total,
                    'percentage' => $percentage
                ];
            }
        }

        // Handle AJAX request
        if (Yii::$app->request->get('ajax') == '1') {
            $firstDay = date('w', strtotime("$selectedYear-$selectedMonth-01"));
            $monthName = date('F Y', strtotime("$selectedYear-$selectedMonth-01"));

            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return [
                'success' => true,
                'data' => [
                    'monthlyStats' => $monthlyStats,
                    'overallStats' => $overallStats,
                    'monthlyAttendance' => $monthlyAttendance,
                    'monthlySummary' => $monthlySummary,
                    'year' => $selectedYear,
                    'month' => $selectedMonth,
                    'monthName' => $monthName,
                    'firstDay' => $firstDay,
                    'daysInMonth' => isset($daysInMonth) ? $daysInMonth : date('t', strtotime("$selectedYear-$selectedMonth-01"))
                ]
            ];
        }

        return $this->render('attendance', [
            'student' => $student,
            'selectedYear' => $selectedYear,
            'selectedMonth' => $selectedMonth,
            'monthlyAttendance' => $monthlyAttendance,
            'monthlyStats' => $monthlyStats,
            'overallStats' => $overallStats,
            'monthlySummary' => $monthlySummary,
            'daysInMonth' => isset($daysInMonth) ? $daysInMonth : date('t', strtotime("$selectedYear-$selectedMonth-01"))
        ]);
    }

    /**
     * Exams
     */
    public function actionExams()
    {
        Yii::$app->Component->Activitylog(
            'Viewed exams',
            'view',
            Yii::$app->session->get('user_array')['referance'] ?? null,
            'student',
            ['module' => 'exams']
        );

        $user_array = Yii::$app->session->get('user_array');
        $user_id = $user_array['id'] ?? null;
        $student_data = null;
        $exams = [];
        $exam_schedules = [];
        $exam_results = [];

        // Get student data
        if ($user_id) {
            try {
                $student_data = Yii::$app->db->createCommand(
                    "SELECT s.*, c.class_name, sec.section_name, sch.school_name
                     FROM students s
                     LEFT JOIN classes c ON s.class_id = c.id
                     LEFT JOIN sections sec ON s.section_id = sec.id
                     LEFT JOIN school sch ON s.school_id = sch.school_id
                     WHERE s.student_id = (
                         SELECT referance FROM system_users WHERE id = :user_id
                     ) AND s.school_id = :school_id"
                )->bindValues([
                    ':user_id' => $user_id,
                    ':school_id' => $this->school_id
                ])->queryOne();

                if ($student_data) {
                    $student_id = $student_data['student_id'];
                    $class_id = $student_data['class_id'];
                    $section_id = $student_data['section_id'];
                    $session_id = $student_data['session_id'] ?? null;

                    // Get published exams where exam_papers exist for student's class and section
                    // Using new exam system (exams table with exam_papers)
                    $exams = Yii::$app->db->createCommand(
                        "SELECT DISTINCT e.id as exam_id, e.name as exam_name, e.description, 
                                e.status, e.published_at, e.created_at,
                                e.exam_type, e.academic_term,
                                CASE WHEN e.published_at IS NOT NULL THEN 1 ELSE 0 END as publish_result
                         FROM exams e
                         INNER JOIN exam_papers ep ON e.id = ep.exam_id
                         WHERE ep.class_id = :class_id
                         AND (ep.section_id = :section_id OR ep.section_id IS NULL)
                         AND e.session_id = :session_id
                         AND e.school_id = :school_id
                         AND ep.school_id = :school_id
                         AND ep.session_id = :session_id
                         ORDER BY e.created_at DESC"
                    )->bindValues([
                        ':class_id' => $class_id,
                        ':section_id' => $section_id,
                        ':session_id' => $session_id,
                        ':school_id' => $this->school_id
                    ])->queryAll();

                    // Get exam schedules (papers) for each exam
                    $exam_schedules = [];
                    foreach ($exams as $exam) {
                        $schedules = Yii::$app->db->createCommand(
                            "SELECT ep.id as exam_paper_id, ep.exam_date, ep.start_time, 
                                    ep.end_time, ep.room, ep.total_marks, ep.passing_marks,
                                    s.subject_name, s.subject_code, s.id as subject_id,
                                    TIMESTAMPDIFF(MINUTE, ep.start_time, ep.end_time) as duration_minutes
                             FROM exam_papers ep
                             INNER JOIN subjects s ON ep.subject_id = s.id
                             WHERE ep.exam_id = :exam_id
                             AND ep.class_id = :class_id
                             AND (ep.section_id = :section_id OR ep.section_id IS NULL)
                             AND ep.school_id = :school_id
                             AND ep.session_id = :session_id
                             ORDER BY ep.exam_date ASC, ep.start_time ASC"
                        )->bindValues([
                            ':exam_id' => $exam['exam_id'],
                            ':class_id' => $class_id,
                            ':section_id' => $section_id,
                            ':session_id' => $session_id,
                            ':school_id' => $this->school_id
                        ])->queryAll();
                        $exam_schedules[$exam['exam_id']] = $schedules;
                    }

                    // Get exam results (always fetch, but check if published)
                    foreach ($exams as $exam) {
                        $isPublished = !empty($exam['published_at']);

                        // Check if there are any results for this exam
                        $results = Yii::$app->db->createCommand(
                            "SELECT er.id as result_id, er.exam_paper_id, 
                                    er.obtained_marks, er.grade, er.remarks, er.is_absent,
                                    ep.total_marks, ep.passing_marks, ep.exam_date,
                                    s.subject_name, s.subject_code, s.id as subject_id
                             FROM exam_results er
                             INNER JOIN exam_papers ep ON er.exam_paper_id = ep.id
                             INNER JOIN subjects s ON ep.subject_id = s.id
                             WHERE er.exam_id = :exam_id
                             AND er.student_id = :student_id
                             AND er.school_id = :school_id
                             AND er.session_id = :session_id
                             ORDER BY ep.exam_date ASC, ep.start_time ASC"
                        )->bindValues([
                            ':exam_id' => $exam['exam_id'],
                            ':student_id' => $student_id,
                            ':session_id' => $session_id,
                            ':school_id' => $this->school_id
                        ])->queryAll();

                        // Only process and show results if published
                        if ($isPublished && !empty($results)) {
                            // Calculate grades for each result based on percentage
                            foreach ($results as &$result) {
                                $marks = (float)($result['obtained_marks'] ?? 0);
                                $marks_max = (float)($result['total_marks'] ?? 0);
                                $marks_min = (float)($result['passing_marks'] ?? 0);

                                // Map to expected format
                                $result['marks'] = $result['is_absent'] ? null : $marks;
                                $result['marks_max'] = $marks_max;
                                $result['marks_min'] = $marks_min;
                                $result['grade_name'] = $result['grade'] ?? null;

                                if ($marks_max > 0 && $marks > 0 && !$result['is_absent']) {
                                    $percentage = ($marks / $marks_max) * 100;

                                    // Get grade based on percentage if not already set
                                    if (empty($result['grade_name'])) {
                                        $grade = Yii::$app->db->createCommand(
                                            "SELECT grade_name, grade_point 
                                             FROM exam_grades 
                                             WHERE :percentage >= percent_from 
                                             AND :percentage <= percent_upto
                                             AND session_id = :session_id
                                             AND school_id = :school_id
                                             ORDER BY percent_from DESC
                                             LIMIT 1"
                                        )->bindValues([
                                            ':percentage' => $percentage,
                                            ':session_id' => $session_id,
                                            ':school_id' => $this->school_id
                                        ])->queryOne();

                                        $result['grade_name'] = $grade['grade_name'] ?? null;
                                    }
                                }
                            }
                            unset($result);
                        }

                        // Store results with published status
                        $exam_results[$exam['exam_id']] = [
                            'results' => $isPublished ? $results : [],
                            'is_published' => $isPublished,
                            'has_results' => !empty($results)
                        ];
                    }
                }
            } catch (\Exception $e) {
                Yii::error('Error fetching exam data: ' . $e->getMessage());
                echo 'Error fetching exam data: ' . $e->getMessage();
                exit;
            }
        }

        return $this->render('exams', [
            'student_data' => $student_data,
            'exams' => $exams,
            'exam_schedules' => $exam_schedules,
            'exam_results' => $exam_results
        ]);
    }

    /**
     * Notice Board / Notifications
     */
    public function actionNotification()
    {
        $user_array = Yii::$app->session->get('user_array');
        $user_id = $user_array['id'] ?? null;
        $student_data = null;
        $notices = [];
        $stats = [
            'total' => 0,
            'urgent' => 0,
            'pinned' => 0,
            'unread' => 0
        ];

        // Get student data
        if ($user_id) {
            try {
                $student_data = Yii::$app->db->createCommand(
                    "SELECT s.*, c.class_name, sec.section_name
                     FROM students s
                     LEFT JOIN classes c ON s.class_id = c.id
                     LEFT JOIN sections sec ON s.section_id = sec.id
                     WHERE s.student_id = (
                         SELECT referance FROM system_users WHERE id = :user_id
                     ) AND s.school_id = :school_id"
                )->bindValues([
                    ':user_id' => $user_id,
                    ':school_id' => $this->school_id
                ])->queryOne();

                if ($student_data) {
                    $student_id = $student_data['student_id'];
                    $class_id = $student_data['class_id'];
                    $section_id = $student_data['section_id'];

                    // Fetch notices targeted for this student from noticeboard table
                    $notices = Yii::$app->db->createCommand(
                        "SELECT n.*, 
                                CONCAT(su.first_name, ' ', su.last_name) as created_by_name,
                                CASE 
                                    WHEN nv.id IS NOT NULL THEN 1 
                                    ELSE 0 
                                END as is_read
                         FROM noticeboard n
                         LEFT JOIN system_users su ON n.created_by = su.id
                         LEFT JOIN noticeboard_views nv ON n.id = nv.noticeboard_id 
                                  AND nv.user_id = (SELECT id FROM system_users WHERE referance = :student_id AND role_id = 4 LIMIT 1)
                         WHERE n.is_active = 1
                         AND n.is_deleted = 0
                         AND n.school_id = :school_id
                         AND (
                             n.target_audience = 'all' 
                             OR n.target_audience = 'students'
                             OR (
                                 n.target_audience = 'specific' 
                                 AND (
                                     FIND_IN_SET(:class_id, n.target_class_ids) > 0
                                     OR FIND_IN_SET(:section_id, n.target_section_ids) > 0
                                 )
                             )
                         )
                         AND n.start_date <= CURDATE()
                         AND (n.end_date IS NULL OR n.end_date >= CURDATE())
                         ORDER BY n.is_pinned DESC, 
                                  FIELD(n.priority, 'urgent', 'important', 'normal'),
                                  n.created_at DESC"
                    )->bindValues([
                        ':student_id' => $student_id,
                        ':school_id' => $this->school_id,
                        ':class_id' => $class_id,
                        ':section_id' => $section_id
                    ])->queryAll();

                    // Calculate stats
                    $stats['total'] = count($notices);
                    foreach ($notices as $notice) {
                        if ($notice['priority'] == 'urgent') {
                            $stats['urgent']++;
                        }
                        if ($notice['is_pinned']) {
                            $stats['pinned']++;
                        }
                        if (!$notice['is_read']) {
                            $stats['unread']++;
                        }
                    }
                }
            } catch (\Exception $e) {
                echo 'Error fetching student notices: ' . $e->getMessage();
                exit;
            }
        }

        Yii::$app->Component->Activitylog(
            'Viewed notifications',
            'view',
            $student_data['student_id'] ?? null,
            'student',
            ['module' => 'notification', 'notices_count' => count($notices)]
        );

        return $this->render('notification', [
            'student_data' => $student_data,
            'notices' => $notices,
            'stats' => $stats,
            'permissions' => $this->getPermissionsForView('notification')
        ]);
    }

    /**
     * Student Notices (Alias for actionNotification)
     * Accessible via: student/notices
     */
    public function actionNotices()
    {
        // Simply call actionNotification() to reuse the same logic
        return $this->actionNotification();
    }

    /**
     * Mark Notice as Read (AJAX)
     */
    public function actionMarkNoticeRead()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isPost) {
            return ['success' => false, 'message' => 'Invalid request'];
        }

        $notice_id = Yii::$app->request->post('notice_id');
        $user_array = Yii::$app->session->get('user_array');
        $user_id = $user_array['id'] ?? null;

        if (!$notice_id || !$user_id) {
            return ['success' => false, 'message' => 'Missing parameters'];
        }

        try {
            // Get student_id
            $studentData = Yii::$app->db->createCommand(
                "SELECT referance as student_id FROM system_users 
                 WHERE id = :user_id AND role_id = 4 LIMIT 1"
            )->bindValue(':user_id', $user_id)->queryOne();

            if (!$studentData) {
                return ['success' => false, 'message' => 'Student not found'];
            }

            $student_id = $studentData['student_id'];

            // Check if already marked as read (using user_id from system_users)
            $systemUserId = Yii::$app->db->createCommand(
                "SELECT id FROM system_users WHERE referance = :student_id AND role_id = 4 LIMIT 1"
            )->bindValue(':student_id', $student_id)->queryScalar();

            if (!$systemUserId) {
                return ['success' => false, 'message' => 'User not found'];
            }

            $exists = Yii::$app->db->createCommand(
                "SELECT id FROM noticeboard_views 
                 WHERE noticeboard_id = :notice_id AND user_id = :user_id LIMIT 1"
            )->bindValues([
                ':notice_id' => $notice_id,
                ':user_id' => $systemUserId
            ])->queryOne();

            if (!$exists) {
                // Determine user type
                $userType = 'student';

                // Insert view record
                Yii::$app->db->createCommand()->insert('noticeboard_views', [
                    'noticeboard_id' => $notice_id,
                    'school_id' => $this->school_id,
                    'user_id' => $systemUserId,
                    'user_type' => $userType,
                    'ip_address' => Yii::$app->request->userIP,
                    'viewed_at' => date('Y-m-d H:i:s')
                ])->execute();

                // Update views count in noticeboard table
                Yii::$app->db->createCommand(
                    "UPDATE noticeboard SET views_count = views_count + 1 WHERE id = :notice_id"
                )->bindValue(':notice_id', $notice_id)->execute();
            }

            return ['success' => true, 'message' => 'Marked as read'];
        } catch (\Exception $e) {
            Yii::error('Error marking notice as read: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }

    /**
     * Teachers Reviews / Remarks
     */
    public function actionRemarks()
    {
        Yii::$app->Component->Activitylog(
            'Viewed teacher remarks',
            'view',
            Yii::$app->session->get('user_array')['referance'] ?? null,
            'student',
            ['module' => 'remarks']
        );

        return $this->render('remarks');
    }

    /**
     * Library Visit
     */
    public function actionLibrary()
    {
        Yii::$app->Component->Activitylog(
            'Viewed library visit',
            'view',
            Yii::$app->session->get('user_array')['referance'] ?? null,
            'student',
            ['module' => 'library']
        );

        return $this->render('library');
    }

    /**
     * Get configured payment gateways from OnlinepaymentsController
     */
    private function getConfiguredPaymentGateways()
    {
        try {
            // Use the same method as OnlinepaymentsController
            $settings = Yii::$app->db->createCommand(
                "SELECT setting_key, setting_value FROM api_settings WHERE school_id = :school_id"
            )->bindValue(':school_id', $this->school_id)->queryAll();

            $gateways = [];
            $enabled_gateways = [];

            if (empty($settings)) {
                return [];
            }

            foreach ($settings as $setting) {
                $key = $setting['setting_key'] ?? '';
                $value = $setting['setting_value'] ?? '';

                // Check which gateways are enabled
                if ($key == 'stripe_enabled' && $value == '1') {
                    $enabled_gateways['stripe'] = true;
                } elseif ($key == 'easypaisa_enabled' && $value == '1') {
                    $enabled_gateways['easypaisa'] = true;
                } elseif ($key == 'jazzcash_enabled' && $value == '1') {
                    $enabled_gateways['jazzcash'] = true;
                } elseif ($key == 'meezan_enabled' && $value == '1') {
                    $enabled_gateways['meezan'] = true;
                }
            }

            // Build gateway list with details
            if (isset($enabled_gateways['stripe'])) {
                // Get Stripe public key for frontend
                $stripePublicKey = '';
                foreach ($settings as $setting) {
                    if ($setting['setting_key'] === 'stripe_publishable_key') {
                        $stripePublicKey = $setting['setting_value'];
                        break;
                    }
                }

                $gateways[] = [
                    'id' => 'stripe',
                    'name' => 'Stripe',
                    'gateway_type' => 'stripe',
                    'icon' => 'fa-cc-stripe',
                    'color' => '#635bff',
                    'description' => 'Pay with Credit/Debit Card',
                    'public_key' => $stripePublicKey
                ];
            }

            if (isset($enabled_gateways['easypaisa'])) {
                $gateways[] = [
                    'id' => 'easypaisa',
                    'name' => 'EasyPaisa',
                    'gateway_type' => 'easypaisa',
                    'icon' => 'fa-mobile',
                    'color' => '#00a651',
                    'description' => 'Pay via EasyPaisa Mobile Account'
                ];
            }

            if (isset($enabled_gateways['jazzcash'])) {
                $gateways[] = [
                    'id' => 'jazzcash',
                    'name' => 'JazzCash',
                    'gateway_type' => 'jazzcash',
                    'icon' => 'fa-mobile-phone',
                    'color' => '#ff6600',
                    'description' => 'Pay via JazzCash Mobile Wallet'
                ];
            }

            if (isset($enabled_gateways['meezan'])) {
                $gateways[] = [
                    'id' => 'meezan',
                    'name' => 'Meezan Bank',
                    'gateway_type' => 'meezan',
                    'icon' => 'fa-bank',
                    'color' => '#004b87',
                    'description' => 'Pay via Meezan Bank Gateway'
                ];
            }

            return $gateways;
        } catch (\Exception $e) {
            Yii::error("Error fetching payment gateways: " . $e->getMessage(), __METHOD__);
            return [];
        }
    }

    /**
     * Create Stripe Payment Intent using direct API call (no SDK required)
     * @param string $secretKey Stripe secret key
     * @param array $params Payment intent parameters
     * @return array|null Payment intent response or null on failure
     */
    private function createStripePaymentIntent($secretKey, $params)
    {
        try {
            $url = 'https://api.stripe.com/v1/payment_intents';

            // Convert nested arrays to Stripe format and handle boolean values
            $postData = [];
            foreach ($params as $key => $value) {
                if (is_array($value)) {
                    foreach ($value as $subKey => $subValue) {
                        // Convert boolean values to strings for Stripe API
                        if (is_bool($subValue)) {
                            $subValue = $subValue ? 'true' : 'false';
                        }
                        $postData["{$key}[{$subKey}]"] = $subValue;
                    }
                } else {
                    // Convert boolean values to strings for Stripe API
                    if (is_bool($value)) {
                        $value = $value ? 'true' : 'false';
                    }
                    $postData[$key] = $value;
                }
            }

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Authorization: Bearer ' . $secretKey,
                'Content-Type: application/x-www-form-urlencoded'
            ]);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlError = curl_error($ch);
            curl_close($ch);

            if ($curlError) {
                Yii::error('Stripe cURL error: ' . $curlError);
                return ['error' => ['message' => 'Connection error: ' . $curlError]];
            }

            $result = json_decode($response, true);

            if ($httpCode !== 200) {
                Yii::error('Stripe API error (HTTP ' . $httpCode . '): ' . $response);
                return $result ?? ['error' => ['message' => 'API request failed']];
            }

            return $result;
        } catch (\Exception $e) {
            Yii::error('Stripe payment intent creation exception: ' . $e->getMessage());
            return ['error' => ['message' => $e->getMessage()]];
        }
    }

    /**
     * Get gateway settings for a specific payment gateway
     * @param string $gateway The gateway identifier (stripe, easypaisa, jazzcash, meezan)
     * @return array|null Gateway settings or null if not found/not configured
     */
    private function getGatewaySettings($gateway)
    {
        try {
            $prefix = $gateway . '_';
            $settings = [];

            $results = Yii::$app->db->createCommand(
                "SELECT setting_key, setting_value FROM api_settings 
                 WHERE school_id = :school_id AND setting_key LIKE :prefix"
            )->bindValues([
                ':school_id' => $this->school_id,
                ':prefix' => $prefix . '%'
            ])->queryAll();

            if (empty($results)) {
                return null;
            }

            foreach ($results as $row) {
                $key = str_replace($prefix, '', $row['setting_key']);
                $settings[$key] = $row['setting_value'];
            }

            // Check if gateway is enabled
            if (empty($settings['enabled']) || $settings['enabled'] != '1') {
                return null;
            }

            // Map common keys based on gateway type
            switch ($gateway) {
                case 'stripe':
                    return [
                        'enabled' => $settings['enabled'] ?? '0',
                        'publishable_key' => $settings['publishable_key'] ?? '',
                        'secret_key' => $settings['secret_key'] ?? '',
                        'currency' => $settings['currency'] ?? 'usd',
                        'mode' => $settings['mode'] ?? 'test'
                    ];
                case 'easypaisa':
                    return [
                        'enabled' => $settings['enabled'] ?? '0',
                        'merchant_id' => $settings['merchant_id'] ?? '',
                        'merchant_key' => $settings['merchant_key'] ?? '',
                        'api_url' => $settings['api_url'] ?? ''
                    ];
                case 'jazzcash':
                    return [
                        'enabled' => $settings['enabled'] ?? '0',
                        'merchant_id' => $settings['merchant_id'] ?? '',
                        'password' => $settings['password'] ?? '',
                        'salt' => $settings['salt'] ?? '',
                        'api_url' => $settings['api_url'] ?? ''
                    ];
                case 'meezan':
                    return [
                        'enabled' => $settings['enabled'] ?? '0',
                        'merchant_id' => $settings['merchant_id'] ?? '',
                        'merchant_key' => $settings['merchant_key'] ?? '',
                        'api_url' => $settings['api_url'] ?? ''
                    ];
                default:
                    return $settings;
            }
        } catch (\Exception $e) {
            Yii::error("Error fetching gateway settings for {$gateway}: " . $e->getMessage(), __METHOD__);
            return null;
        }
    }

    /**
     * Test Gateway Status (AJAX)
     */
    public function actionTestGateway()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        // Check edit permission for fee module
        // if (!$this->hasPermission('edit')) {
        //     return ['success' => false, 'message' => 'You do not have permission to make online payments.'];
        // }

        if (!Yii::$app->request->isPost) {
            return ['success' => false, 'message' => 'Invalid request method'];
        }

        $gateway = Yii::$app->request->post('gateway');

        if (!$gateway) {
            return ['success' => false, 'message' => 'Gateway not specified'];
        }

        // Get gateway settings
        $prefix = $gateway . '_';
        $settings = [];

        try {
            $results = Yii::$app->db->createCommand(
                "SELECT setting_key, setting_value FROM api_settings 
                 WHERE school_id = :school_id AND setting_key LIKE :prefix"
            )->bindValues([
                ':school_id' => $this->school_id,
                ':prefix' => $prefix . '%'
            ])->queryAll();

            foreach ($results as $row) {
                $key = str_replace($prefix, '', $row['setting_key']);
                $settings[$key] = $row['setting_value'];
            }

            // Check if gateway is enabled
            if (empty($settings['enabled']) || $settings['enabled'] != '1') {
                return ['success' => false, 'message' => 'Gateway is not enabled'];
            }

            // Check required settings based on gateway
            $isValid = false;
            switch ($gateway) {
                case 'stripe':
                    $isValid = !empty($settings['publishable_key']) && !empty($settings['secret_key']);
                    break;
                case 'easypaisa':
                    $isValid = !empty($settings['merchant_id']) && !empty($settings['merchant_key']);
                    break;
                case 'jazzcash':
                    $isValid = !empty($settings['merchant_id']) && !empty($settings['password']);
                    break;
                case 'meezan':
                    $isValid = !empty($settings['merchant_id']) && !empty($settings['merchant_key']);
                    break;
                default:
                    return ['success' => false, 'message' => 'Unknown gateway'];
            }

            if (!$isValid) {
                return ['success' => false, 'message' => 'Gateway is not properly configured'];
            }

            return ['success' => true, 'message' => 'Gateway is ready'];
        } catch (\Exception $e) {
            Yii::error("Error testing gateway: " . $e->getMessage(), __METHOD__);
            return ['success' => false, 'message' => 'Error testing gateway: ' . $e->getMessage()];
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
        // Log to activity log
        Yii::$app->Component->Activitylog(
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

    /**
     * Student Chats - Students can only reply to messages sent to them
     */
    public function actionChats()
    {
        $current_user_id = Yii::$app->session->get('user_array')['id'] ?? null;

        if (!$current_user_id) {
            Yii::$app->session->setFlash('error', 'Please login to continue.');
            return $this->redirect(['site/index']);
        }

        // Update user status to online
        $this->updateUserStatus(true);

        // Get users who have sent messages to this student
        $users = $this->getUsersWhoMessagedStudent($current_user_id);

        return $this->render('chats', [
            'users' => $users,
            'current_user_id' => $current_user_id,
        ]);
    }

    /**
     * Get users who have sent messages to the student
     * Students can only see and reply to people who messaged them first
     */
    private function getUsersWhoMessagedStudent($student_id)
    {
        $query = "
            SELECT DISTINCT su.id, 
                   CONCAT(su.first_name, ' ', su.last_name) as name,
                   su.profile_picture, 
                   su.role_id,
                   r.name as role_name,
                   cus.is_online, 
                   cus.last_seen,
                   (SELECT COUNT(*) FROM chat_messages 
                    WHERE receiver_id = :student_id 
                    AND sender_id = su.id 
                    AND is_read = 0 
                    AND is_deleted_by_receiver = 0) as unread_count,
                   (SELECT cm.message 
                    FROM chat_messages cm 
                    WHERE cm.receiver_id = :student_id 
                    AND cm.sender_id = su.id
                    ORDER BY cm.created_at DESC 
                    LIMIT 1) as last_message,
                   (SELECT cm.created_at 
                    FROM chat_messages cm 
                    WHERE cm.receiver_id = :student_id 
                    AND cm.sender_id = su.id
                    ORDER BY cm.created_at DESC 
                    LIMIT 1) as last_message_time
            FROM system_users su
            INNER JOIN chat_messages cm ON cm.sender_id = su.id AND cm.receiver_id = :student_id
            LEFT JOIN chat_user_status cus ON su.id = cus.user_id
            LEFT JOIN roles r ON su.role_id = r.id
            WHERE su.school_id = :school_id 
            AND su.status = 'Active'
            AND su.id != :student_id
            GROUP BY su.id
            ORDER BY last_message_time DESC, cus.is_online DESC
        ";

        return Yii::$app->db->createCommand($query)->bindValues([
            ':student_id' => $student_id,
            ':school_id' => $this->school_id
        ])->queryAll();
    }

    /**
     * Helper: Update user online status
     */
    private function updateUserStatus($is_online = true)
    {
        $current_user_id = Yii::$app->session->get('user_array')['id'] ?? null;
        if (!$current_user_id) return;

        $existing = Yii::$app->db->createCommand("
            SELECT id FROM chat_user_status 
            WHERE user_id = :user_id AND school_id = :school_id
        ")->bindValues([
            ':user_id' => $current_user_id,
            ':school_id' => $this->school_id
        ])->queryScalar();

        if ($existing) {
            Yii::$app->db->createCommand()->update('chat_user_status', [
                'is_online' => $is_online ? 1 : 0,
                'last_seen' => date('Y-m-d H:i:s')
            ], ['id' => $existing])->execute();
        } else {
            Yii::$app->db->createCommand()->insert('chat_user_status', [
                'user_id' => $current_user_id,
                'is_online' => $is_online ? 1 : 0,
                'last_seen' => date('Y-m-d H:i:s'),
                'school_id' => $this->school_id
            ])->execute();
        }
    }

    /**
     * Get conversation messages - Student can only see messages from users who messaged them
     */
    public function actionGetMessages()
    {
        if (Yii::$app->request->isPost) {
            $current_user_id = Yii::$app->session->get('user_array')['id'] ?? null;
            $data = Yii::$app->request->post();
            $other_user_id = $data['user_id'];
            $last_message_id = $data['last_message_id'] ?? 0;

            // Verify that the other user has sent messages to this student
            $hasReceivedMessage = Yii::$app->db->createCommand("
                SELECT COUNT(*) FROM chat_messages
                WHERE sender_id = :sender_id AND receiver_id = :receiver_id
            ")->bindValues([
                ':sender_id' => $other_user_id,
                ':receiver_id' => $current_user_id
            ])->queryScalar();

            if (!$hasReceivedMessage) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => false, 'message' => 'No conversation found'];
            }

            // Get or create conversation
            $conversation = $this->getOrCreateConversation($current_user_id, $other_user_id);

            // Get messages
            $messages = Yii::$app->db->createCommand("
                SELECT m.*,
                    CONCAT(su.first_name, ' ', su.last_name) as sender_name,
                    su.profile_picture as sender_photo
                FROM chat_messages m
                LEFT JOIN system_users su ON m.sender_id = su.id
                WHERE m.conversation_id = :conversation_id
                AND m.id > :last_message_id
                AND ((m.sender_id = :current_user AND m.is_deleted_by_sender = 0)
                    OR (m.receiver_id = :current_user AND m.is_deleted_by_receiver = 0))
                ORDER BY m.created_at ASC
            ")->bindValues([
                ':conversation_id' => $conversation['id'],
                ':last_message_id' => $last_message_id,
                ':current_user' => $current_user_id
            ])->queryAll();

            // Mark messages as read
            if (!empty($messages)) {
                Yii::$app->db->createCommand()->update('chat_messages', [
                    'is_read' => 1,
                    'read_at' => date('Y-m-d H:i:s')
                ], [
                    'conversation_id' => $conversation['id'],
                    'receiver_id' => $current_user_id,
                    'is_read' => 0
                ])->execute();
            }

            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'success' => true,
                'messages' => $messages,
                'conversation_id' => $conversation['id']
            ];
        }
    }

    /**
     * Send reply message - Student can only reply to users who messaged them
     */
    public function actionSendMessage()
    {
        if (Yii::$app->request->isPost) {
            $current_user_id = Yii::$app->session->get('user_array')['id'] ?? null;
            $data = Yii::$app->request->post();
            $receiver_id = $data['receiver_id'];
            $message = trim($data['message']);

            if (empty($message)) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => false, 'message' => 'Message cannot be empty'];
            }

            // Verify that the receiver has sent messages to this student
            $hasReceivedMessage = Yii::$app->db->createCommand("
                SELECT COUNT(*) FROM chat_messages
                WHERE sender_id = :sender_id AND receiver_id = :receiver_id
            ")->bindValues([
                ':sender_id' => $receiver_id,
                ':receiver_id' => $current_user_id
            ])->queryScalar();

            if (!$hasReceivedMessage) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => false, 'message' => 'You can only reply to users who have messaged you'];
            }

            $transaction = Yii::$app->db->beginTransaction();

            try {
                // Get or create conversation
                $conversation = $this->getOrCreateConversation($current_user_id, $receiver_id);

                // Insert message
                Yii::$app->db->createCommand()->insert('chat_messages', [
                    'conversation_id' => $conversation['id'],
                    'sender_id' => $current_user_id,
                    'receiver_id' => $receiver_id,
                    'message' => $message,
                    'message_type' => 'text',
                    'school_id' => $this->school_id,
                    'created_at' => date('Y-m-d H:i:s'),
                ])->execute();

                $message_id = Yii::$app->db->getLastInsertID();

                // Update conversation last message
                Yii::$app->db->createCommand()->update('chat_conversations', [
                    'last_message_id' => $message_id,
                    'last_message_time' => date('Y-m-d H:i:s')
                ], ['id' => $conversation['id']])->execute();

                $transaction->commit();

                // Get the inserted message
                $insertedMessage = Yii::$app->db->createCommand("
                    SELECT m.*, CONCAT(su.first_name, ' ', su.last_name) as sender_name
                    FROM chat_messages m
                    LEFT JOIN system_users su ON m.sender_id = su.id
                    WHERE m.id = :id
                ")->bindValue(':id', $message_id)->queryOne();

                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'success' => true,
                    'message' => $insertedMessage
                ];
            } catch (\Exception $e) {
                $transaction->rollBack();
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => false, 'message' => $e->getMessage()];
            }
        }
    }

    /**
     * Helper: Get or create conversation between two users
     */
    private function getOrCreateConversation($user1_id, $user2_id)
    {
        // Ensure consistent ordering (lower ID first)
        if ($user1_id > $user2_id) {
            $temp = $user1_id;
            $user1_id = $user2_id;
            $user2_id = $temp;
        }

        $conversation = Yii::$app->db->createCommand("
            SELECT * FROM chat_conversations
            WHERE user1_id = :user1 AND user2_id = :user2 AND school_id = :school_id
        ")->bindValues([
            ':user1' => $user1_id,
            ':user2' => $user2_id,
            ':school_id' => $this->school_id
        ])->queryOne();

        if (!$conversation) {
            Yii::$app->db->createCommand()->insert('chat_conversations', [
                'user1_id' => $user1_id,
                'user2_id' => $user2_id,
                'school_id' => $this->school_id,
                'created_at' => date('Y-m-d H:i:s'),
            ])->execute();

            $conversation = Yii::$app->db->createCommand("
                SELECT * FROM chat_conversations
                WHERE user1_id = :user1 AND user2_id = :user2 AND school_id = :school_id
            ")->bindValues([
                ':user1' => $user1_id,
                ':user2' => $user2_id,
                ':school_id' => $this->school_id
            ])->queryOne();
        }

        return $conversation;
    }

    /**
     * Get unread message count for student
     */
    public function actionGetUnreadCount()
    {
        $current_user_id = Yii::$app->session->get('user_array')['id'] ?? null;

        if (!$current_user_id) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'count' => 0];
        }

        $count = Yii::$app->db->createCommand("
            SELECT COUNT(*) FROM chat_messages
            WHERE receiver_id = :current_user
            AND is_read = 0
            AND is_deleted_by_receiver = 0
        ")->bindValue(':current_user', $current_user_id)->queryScalar();

        Yii::$app->response->format = Response::FORMAT_JSON;
        return [
            'success' => true,
            'count' => (int)$count
        ];
    }

    /**
     * Upload file attachment for chat
     */
    public function actionUploadFile()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (Yii::$app->request->isPost) {
            $current_user_id = Yii::$app->session->get('user_array')['id'] ?? null;
            if (!$current_user_id) {
                return ['success' => false, 'message' => 'User not logged in'];
            }

            $data = Yii::$app->request->post();
            $receiver_id = $data['receiver_id'] ?? null;
            $message = $data['message'] ?? '';

            if (!$receiver_id) {
                return ['success' => false, 'message' => 'Receiver ID is required'];
            }

            // Verify that the receiver has sent messages to this student
            $hasReceivedMessage = Yii::$app->db->createCommand("
                SELECT COUNT(*) FROM chat_messages
                WHERE sender_id = :sender_id AND receiver_id = :receiver_id
            ")->bindValues([
                ':sender_id' => $receiver_id,
                ':receiver_id' => $current_user_id
            ])->queryScalar();

            if (!$hasReceivedMessage) {
                return ['success' => false, 'message' => 'You can only reply to users who have messaged you'];
            }

            // Create uploads directory if it doesn't exist
            $uploadDir = Yii::getAlias('@webroot/uploads/chat_files');
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            // Handle file upload
            $file = UploadedFile::getInstanceByName('file');
            $isVoiceMessage = false;
            if (!$file) {
                // Try voice upload
                $file = UploadedFile::getInstanceByName('voice');
                $isVoiceMessage = ($file !== null);
            }

            if ($file) {
                // Generate unique filename
                $filename = time() . '_' . uniqid() . '.' . $file->extension;
                $filePath = $uploadDir . '/' . $filename;

                // Save file
                if ($file->saveAs($filePath)) {
                    $fileUrl = Yii::$app->request->baseUrl . '/uploads/chat_files/' . $filename;

                    // Determine file type
                    $fileType = $isVoiceMessage ? 'voice' : $this->getFileTypeForChat($file->extension);

                    // Create message with file attachment
                    $messageText = $message ?: $this->getFileMessageForChat($fileType, $file->name);
                    $fullMessage = $messageText . "\n[FILE:" . $fileUrl . "]";

                    $transaction = Yii::$app->db->beginTransaction();

                    try {
                        // Get or create conversation
                        $conversation = $this->getOrCreateConversation($current_user_id, $receiver_id);

                        // Insert message
                        Yii::$app->db->createCommand()->insert('chat_messages', [
                            'conversation_id' => $conversation['id'],
                            'sender_id' => $current_user_id,
                            'receiver_id' => $receiver_id,
                            'message' => $fullMessage,
                            'file_url' => $fileUrl,
                            'file_type' => $fileType,
                            'message_type' => ($fileType === 'voice' || $fileType === 'audio') ? 'voice' : ($fileType === 'image' ? 'image' : 'file'),
                            'is_read' => 0,
                            'school_id' => $this->school_id,
                            'created_at' => date('Y-m-d H:i:s'),
                        ])->execute();

                        $message_id = Yii::$app->db->getLastInsertID();

                        // Update conversation last message
                        Yii::$app->db->createCommand()->update('chat_conversations', [
                            'last_message_id' => $message_id,
                            'last_message_time' => date('Y-m-d H:i:s')
                        ], ['id' => $conversation['id']])->execute();

                        $transaction->commit();

                        // Get the inserted message
                        $insertedMessage = Yii::$app->db->createCommand("
                            SELECT m.*, CONCAT(su.first_name, ' ', su.last_name) as sender_name
                            FROM chat_messages m
                            LEFT JOIN system_users su ON m.sender_id = su.id
                            WHERE m.id = :id
                        ")->bindValue(':id', $message_id)->queryOne();

                        return [
                            'success' => true,
                            'message' => $insertedMessage
                        ];
                    } catch (\Exception $e) {
                        $transaction->rollBack();
                        return ['success' => false, 'message' => $e->getMessage()];
                    }
                } else {
                    return ['success' => false, 'message' => 'Failed to save file'];
                }
            } else {
                return ['success' => false, 'message' => 'No file uploaded'];
            }
        }

        return ['success' => false, 'message' => 'Invalid request'];
    }

    // Helper: Get file type based on extension for chat
    private function getFileTypeForChat($extension)
    {
        $extension = strtolower($extension);

        $imageExt = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp', 'svg'];
        $videoExt = ['mp4', 'avi', 'mov', 'wmv', 'flv', 'webm'];
        $audioExt = ['mp3', 'wav', 'ogg', 'webm', 'm4a'];

        if (in_array($extension, $imageExt)) return 'image';
        if (in_array($extension, $videoExt)) return 'video';
        if (in_array($extension, $audioExt)) return 'audio';

        return 'file';
    }

    // Helper: Get message text based on file type for chat
    private function getFileMessageForChat($fileType, $fileName)
    {
        switch ($fileType) {
            case 'image':
                return '📷 Photo';
            case 'video':
                return '🎥 Video';
            case 'audio':
            case 'voice':
                return '🎤 Voice message';
            default:
                return '📎 ' . $fileName;
        }
    }


    /**
     * Student documents view - Shows only public files/folders and files assigned to student
     * Route: student/documents
     */
    public function actionDocuments()
    {
        // Get current user info
        $current_user = Yii::$app->session->get('user_array');
        $current_user_id = $current_user['id'] ?? null;
        $current_user_role_id = $current_user['role_id'] ?? null;

        if (!$current_user_id || $current_user_role_id != 4) {
            Yii::$app->session->setFlash('toast', 'Access denied. This page is for students only.');
            return $this->redirect(['site/index']);
        }

        // Log activity
        Yii::$app->Component->Activitylog(
            'Viewed student documents',
            'view',
            $current_user['referance'] ?? null,
            'student',
            ['module' => 'documents']
        );

        // Check if student has an assigned folder (role-based folder assigned to this user)
        $assignedFolder = Yii::$app->db->createCommand(
            "SELECT * FROM documentation_folders 
             WHERE school_id = :school_id 
             AND document_type = 'role_based' 
             AND assigned_user_id = :current_user_id 
             AND (parent_id IS NULL OR parent_id = 0)
             ORDER BY created_at DESC 
             LIMIT 1"
        )->bindValues([
            ':school_id' => $this->school_id,
            ':current_user_id' => $current_user_id
        ])->queryOne();

        // If student has an assigned folder, automatically open it
        $folder_id = Yii::$app->request->get('folder_id', null);
        if (!$folder_id && $assignedFolder) {
            $folder_id = $assignedFolder['id'];
        }

        // Get search and filter parameters
        $search = Yii::$app->request->get('search', '');
        $selectedDocType = Yii::$app->request->get('doc_type', '');
        $dateFrom = Yii::$app->request->get('date_from', '');
        $dateTo = Yii::$app->request->get('date_to', '');

        // Get folders - only show sub-folders if we're inside a folder
        $folders = [];
        if ($folder_id) {
            // Get sub-folders of the current folder
            $folderQuery = "
                SELECT f.*, 
                    COUNT(DISTINCT d.id) as doc_count,
                    SUM(d.file_size) as total_size
                FROM documentation_folders f
                LEFT JOIN documentations d ON f.id = d.folder_id 
                    AND d.school_id = :school_id
                    AND (
                        (d.document_type = 'general' AND (d.visibility = 'public' OR d.visibility IS NULL))
                        OR (d.document_type = 'general' AND d.visibility = 'private' AND d.created_by = :current_user_id)
                        OR (d.document_type = 'role_based' AND d.visibility = 'public' AND d.role_id = :current_user_role_id)
                        OR (d.document_type = 'role_based' AND d.visibility = 'private' AND d.assigned_user_id = :current_user_id)
                        OR (d.document_type IS NULL AND (d.visibility = 'public' OR d.visibility IS NULL))
                    )
                WHERE f.school_id = :school_id
                AND f.parent_id = :folder_id
                AND (
                    (f.document_type = 'general' AND (f.visibility = 'public' OR f.visibility IS NULL))
                    OR (f.document_type = 'general' AND f.visibility = 'private' AND f.created_by = :current_user_id)
                    OR (f.document_type = 'role_based' AND f.visibility = 'public' AND f.role_id = :current_user_role_id)
                    OR (f.document_type = 'role_based' AND f.visibility = 'private' AND f.assigned_user_id = :current_user_id)
                    OR (f.document_type IS NULL AND (f.visibility = 'public' OR f.visibility IS NULL))
                )
                GROUP BY f.id ORDER BY f.created_at DESC";

            $folderParams = [
                ':school_id' => $this->school_id,
                ':current_user_id' => $current_user_id,
                ':current_user_role_id' => $current_user_role_id,
                ':folder_id' => $folder_id
            ];

            $folders = Yii::$app->db->createCommand($folderQuery)->bindValues($folderParams)->queryAll();
        }

        // Build query for documents - only public or assigned to this student
        $query = "SELECT d.*, 
                         CONCAT(u.first_name, ' ', u.last_name) as uploaded_by_name
                  FROM documentations d
                  LEFT JOIN system_users u ON d.created_by = u.id
                  WHERE d.school_id = :school_id";

        $params = [':school_id' => $this->school_id];

        // Filter documents: only public or assigned to this student
        $documentConditions = [
            "(d.document_type = 'general' AND (d.visibility = 'public' OR d.visibility IS NULL))",
            "(d.document_type = 'general' AND d.visibility = 'private' AND d.created_by = :current_user_id)",
            "(d.document_type = 'role_based' AND d.visibility = 'public' AND d.role_id = :current_user_role_id)",
            "(d.document_type = 'role_based' AND d.visibility = 'private' AND d.assigned_user_id = :current_user_id)",
            "(d.document_type IS NULL AND (d.visibility = 'public' OR d.visibility IS NULL))"
        ];

        $query .= " AND (" . implode(' OR ', $documentConditions) . ")";
        $params[':current_user_id'] = $current_user_id;
        $params[':current_user_role_id'] = $current_user_role_id;

        // Folder filter
        if ($folder_id) {
            $query .= " AND d.folder_id = :folder_id";
            $params[':folder_id'] = $folder_id;
        } else {
            $query .= " AND (d.folder_id IS NULL OR d.folder_id = 0)";
        }

        // Search filter
        if (!empty($search)) {
            $query .= " AND (d.title LIKE :search OR d.description LIKE :search)";
            $params[':search'] = '%' . $search . '%';
        }

        // File type filter
        if (!empty($selectedDocType)) {
            $query .= " AND d.file_type = :file_type";
            $params[':file_type'] = $selectedDocType;
        }

        // Date range filters
        if (!empty($dateFrom)) {
            $query .= " AND DATE(d.created_at) >= :date_from";
            $params[':date_from'] = $dateFrom;
        }
        if (!empty($dateTo)) {
            $query .= " AND DATE(d.created_at) <= :date_to";
            $params[':date_to'] = $dateTo;
        }

        $query .= " ORDER BY d.created_at DESC";
        $documents = Yii::$app->db->createCommand($query)->bindValues($params)->queryAll();

        // Get current folder info
        $currentFolder = null;
        if ($folder_id) {
            $currentFolder = Yii::$app->db->createCommand(
                "SELECT * FROM documentation_folders WHERE id = :id AND school_id = :school_id"
            )->bindValues([':id' => $folder_id, ':school_id' => $this->school_id])->queryOne();
        }

        // Get document types for filter
        $docTypes = Yii::$app->db->createCommand(
            "SELECT DISTINCT file_type as doc_type, COUNT(*) as count 
             FROM documentations 
             WHERE school_id = :school_id AND file_type IS NOT NULL 
             GROUP BY file_type 
             ORDER BY file_type ASC"
        )->bindValue(':school_id', $this->school_id)->queryAll();

        $peermissions = $this->getPermissionsForView('documents');
        return $this->render('documents', [
            'folders' => $folders,
            'documents' => $documents,
            'currentFolder' => $currentFolder,
            'docTypes' => $docTypes,
            'search' => $search,
            'selectedDocType' => $selectedDocType,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'current_user_id' => $current_user_id,
            'assignedFolder' => $assignedFolder,
            'permissions' => $peermissions
        ]);
    }

    /**
     * Download document - Student access only
     * Route: student/download-document
     */
    public function actionDownloadDocument()
    {
        $id = Yii::$app->request->get('id');
        $current_user = Yii::$app->session->get('user_array');
        $current_user_id = $current_user['id'] ?? null;
        $current_user_role_id = $current_user['role_id'] ?? null;

        if (!$current_user_id || $current_user_role_id != 4) {
            Yii::$app->session->setFlash('toast', 'Access denied. This page is for students only.');
            return $this->redirect(['site/index']);
        }

        if (!$id) {
            Yii::$app->session->setFlash('toast', 'Document ID is required!');
            return $this->redirect(['student/documents']);
        }

        // Get document and verify student has access
        $document = Yii::$app->db->createCommand(
            'SELECT * FROM documentations WHERE id = :id AND school_id = :school_id'
        )->bindValues([':id' => $id, ':school_id' => $this->school_id])->queryOne();

        if (!$document) {
            Yii::$app->session->setFlash('toast', 'Document not found!');
            return $this->redirect(['student/documents']);
        }

        // Check if student has access to this document
        $hasAccess = false;
        $document_type = $document['document_type'] ?? 'general';
        $visibility = $document['visibility'] ?? 'public';

        if ($document_type === 'general' || $document_type === null) {
            // General documents: public or created by student
            if ($visibility === 'public' || $visibility === null || $document['created_by'] == $current_user_id) {
                $hasAccess = true;
            }
        } elseif ($document_type === 'role_based') {
            // Role-based documents: public for same role or assigned to student
            if ($visibility === 'public' && $document['role_id'] == $current_user_role_id) {
                $hasAccess = true;
            } elseif ($visibility === 'private' && $document['assigned_user_id'] == $current_user_id) {
                $hasAccess = true;
            }
        }

        if (!$hasAccess) {
            Yii::$app->session->setFlash('toast', 'You do not have permission to access this document!');
            return $this->redirect(['student/documents']);
        }

        $filePath = Yii::getAlias('@webroot') . '/school_documentation/' . $document['file'];

        if (!file_exists($filePath)) {
            Yii::$app->session->setFlash('toast', 'File not found!');
            return $this->redirect(['student/documents']);
        }

        // Log activity
        Yii::$app->Component->Activitylog(
            'Downloaded document: ' . $document['title'],
            'download',
            $current_user['referance'] ?? null,
            'student',
            ['module' => 'documents', 'document_id' => $id]
        );

        // Send file for download
        return Yii::$app->response->sendFile($filePath, $document['title'] . '.' . ($document['file_type'] ?? 'pdf'));
    }
}
