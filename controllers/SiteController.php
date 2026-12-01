<?php

namespace app\controllers;

use Yii;
use yii\web\BadRequestHttpException;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\ContactForm;
use app\models\User;


class SiteController extends Controller
{
    // public $school_id;
    // public function init()
    // {
    //     parent::init();
    //     $school_id = Yii::$app->Component->School_id();
    //     $this->school_id = $school_id;
    // }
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
    public function actionIndex()
    {
        // If user is already logged in, show the appropriate dashboard
        if (Yii::$app->session->has('user_array') && Yii::$app->user->id !== null) {
            $role_id = Yii::$app->Component->CheckRole();

            // Redirect students to student dashboard
            if ($role_id == 4) {
                return $this->redirect(['student/dashboard']);
            }

            // Main dashboard (stats loaded via AJAX)
            return $this->render('index', [
                'checkPermission' => [$this, 'checkDashboardPermission']
            ]);
        }

        // If a POST accidentally hits index (old form action), send it to the proper login route
        if (Yii::$app->request->isPost) {
            return $this->redirect(['site/login']);
        }

        // Not logged in - send user to marketing home page
        return $this->redirect(['site/home']);
    }

    public function actionLinks()
    {
        $school_id = Yii::$app->Component->School_id();

        // Handle AJAX requests
        if (Yii::$app->request->isAjax || Yii::$app->request->isPost) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            $action = Yii::$app->request->post('action') ?? Yii::$app->request->get('action');

            // Get all roles
            if ($action == 'get_roles') {
                $roles = Yii::$app->db->createCommand("SELECT * FROM roles WHERE id != 4 ORDER BY id ASC")->queryAll();
                return ['success' => true, 'data' => $roles];
            }

            // Add Module
            if ($action == 'add_module') {
                return $this->addModule(Yii::$app->request->post(), $school_id);
            }

            // Add Feature
            if ($action == 'add_feature') {
                return $this->addFeature(Yii::$app->request->post(), $school_id);
            }

            // Delete Module
            if ($action == 'delete_module') {
                return $this->deleteModule(Yii::$app->request->post('module_id'), $school_id);
            }

            // Delete Feature
            if ($action == 'delete_feature') {
                return $this->deleteFeature(Yii::$app->request->post('feature_id'), $school_id);
            }
        }

        $moduleList = Yii::$app->Permissions->getMenus();

        // Get all roles for permissions
        $roles = Yii::$app->db->createCommand("SELECT * FROM roles WHERE id != 4 ORDER BY id ASC")->queryAll();

        return $this->render('links', [
            'modules' => $moduleList,
            'roles' => $roles,
            'schoolId' => $school_id
        ]);
    }

    /**
     * Add new module
     */
    private function addModule($data, $school_id)
    {
        $transaction = Yii::$app->db->beginTransaction();

        try {
            // Insert module
            $moduleData = [
                'name' => $data['module_name'],
                'icon' => $data['module_icon'] ?? 'fa fa-cube',
                'description' => $data['module_description'] ?? null,
                'link' => $data['module_link'] ?? '',
                'active' => 1,
                'order_by' => (int)($data['module_order'] ?? 99),
                'school_id' => $school_id,
                'type' => 1 // Sidebar
            ];

            Yii::$app->db->createCommand()->insert('modules', $moduleData)->execute();
            $moduleId = Yii::$app->db->getLastInsertID();

            // Create permissions for each role
            $rolePermissions = $data['role_permissions'] ?? [];

            foreach ($rolePermissions as $roleId => $perms) {
                if (!empty($perms['enabled'])) {
                    Yii::$app->db->createCommand()->insert('permissions', [
                        'module_id' => $moduleId,
                        'feature_id' => null,
                        'role_id' => $roleId,
                        'is_active' => 1,
                        'can_view' => !empty($perms['can_view']) ? 1 : 0,
                        'can_add' => !empty($perms['can_add']) ? 1 : 0,
                        'can_edit' => !empty($perms['can_edit']) ? 1 : 0,
                        'can_delete' => !empty($perms['can_delete']) ? 1 : 0,
                        'school_id' => $school_id
                    ])->execute();
                }
            }

            $transaction->commit();

            return [
                'success' => true,
                'message' => 'Module created successfully with permissions',
                'module_id' => $moduleId
            ];
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error("Failed to add module: " . $e->getMessage(), __METHOD__);
            return [
                'success' => false,
                'message' => 'Failed to add module: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Add new feature/sub-module
     */
    private function addFeature($data, $school_id)
    {
        $transaction = Yii::$app->db->beginTransaction();

        try {
            // Insert feature
            $featureData = [
                'module_id' => $data['module_id'],
                'icon' => $data['feature_icon'] ?? 'fa fa-circle-o',
                'name' => $data['feature_name'],
                'description' => $data['feature_description'] ?? null,
                'link' => $data['feature_link'] ?? null,
                'order_by' => (int)($data['feature_order'] ?? 99),
                'school_id' => $school_id,
                'is_active' => 1
            ];

            Yii::$app->db->createCommand()->insert('modules_features', $featureData)->execute();
            $featureId = Yii::$app->db->getLastInsertID();

            // Create permissions for each role
            $rolePermissions = $data['role_permissions'] ?? [];

            foreach ($rolePermissions as $roleId => $perms) {
                if (!empty($perms['enabled'])) {
                    Yii::$app->db->createCommand()->insert('permissions', [
                        'module_id' => $data['module_id'],
                        'feature_id' => $featureId,
                        'role_id' => $roleId,
                        'is_active' => 1,
                        'can_view' => !empty($perms['can_view']) ? 1 : 0,
                        'can_add' => !empty($perms['can_add']) ? 1 : 0,
                        'can_edit' => !empty($perms['can_edit']) ? 1 : 0,
                        'can_delete' => !empty($perms['can_delete']) ? 1 : 0,
                        'school_id' => $school_id
                    ])->execute();
                }
            }

            $transaction->commit();

            return [
                'success' => true,
                'message' => 'Feature created successfully with permissions',
                'feature_id' => $featureId
            ];
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error("Failed to add feature: " . $e->getMessage(), __METHOD__);
            return [
                'success' => false,
                'message' => 'Failed to add feature: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Delete module
     */
    private function deleteModule($moduleId, $school_id)
    {
        $transaction = Yii::$app->db->beginTransaction();

        try {
            // Check if module has features
            $featuresCount = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM modules_features WHERE module_id = :module_id"
            )->bindValue(':module_id', $moduleId)->queryScalar();

            if ($featuresCount > 0) {
                return [
                    'success' => false,
                    'message' => 'Cannot delete module. It has ' . $featuresCount . ' sub-modules. Please delete them first.'
                ];
            }

            // Delete permissions
            Yii::$app->db->createCommand()->delete('permissions', [
                'module_id' => $moduleId,
                'school_id' => $school_id
            ])->execute();

            // Delete module
            Yii::$app->db->createCommand()->delete('modules', [
                'id' => $moduleId,
                'school_id' => $school_id
            ])->execute();

            $transaction->commit();

            return [
                'success' => true,
                'message' => 'Module deleted successfully'
            ];
        } catch (\Exception $e) {
            $transaction->rollBack();
            return [
                'success' => false,
                'message' => 'Failed to delete module: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Delete feature
     */
    private function deleteFeature($featureId, $school_id)
    {
        $transaction = Yii::$app->db->beginTransaction();

        try {
            // Delete permissions
            Yii::$app->db->createCommand()->delete('permissions', [
                'feature_id' => $featureId,
                'school_id' => $school_id
            ])->execute();

            // Delete feature
            Yii::$app->db->createCommand()->delete('modules_features', [
                'id' => $featureId,
                'school_id' => $school_id
            ])->execute();

            $transaction->commit();

            return [
                'success' => true,
                'message' => 'Feature deleted successfully'
            ];
        } catch (\Exception $e) {
            $transaction->rollBack();
            return [
                'success' => false,
                'message' => 'Failed to delete feature: ' . $e->getMessage()
            ];
        }
    }

    public function actionLogout()
    {
        // Log logout before clearing session
        $userId = Yii::$app->session->get('user_array')['id'] ?? null;
        $username = Yii::$app->session->get('user_array')['username'] ?? 'Unknown';

        if ($userId) {
            Yii::$app->Component->Activitylog(
                'User logged out',
                'logout',
                $userId,
                'authentication',
                ['username' => $username]
            );
        }

        $this->layout = false;
        Yii::$app->user->logout();
        Yii::$app->session->remove('user_array'); // Clear any custom session data
        return $this->goHome();
    }

    public function actionLogin()
    {
        // If user is already logged in, send them straight to their dashboard
        if (Yii::$app->session->has('user_array') && Yii::$app->user->id !== null) {
            $role_id = Yii::$app->Component->CheckRole();

            if ($role_id == 4) {
                return $this->redirect(['student/dashboard']);
            }

            return $this->redirect(['site/index']);
        }

        $model = new LoginForm();

        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            $user = Yii::$app->user->identity;

            // Ensure role is active
            $is_active = Yii::$app->db->createCommand(
                "SELECT * FROM `roles` WHERE id=:role_id AND active=1"
            )->bindValue(':role_id', $user->role_id)->queryOne();

            if (!$is_active) {
                // Log failed login attempt (inactive role)
                Yii::$app->Component->Activitylog(
                    'Failed login attempt - Inactive role',
                    'login_failed',
                    $user->id,
                    'authentication',
                    ['username' => $user->username, 'reason' => 'inactive_role']
                );

                Yii::$app->user->logout();
                Yii::$app->session->setFlash('error', 'Your role is inactive. Please contact administrator.');

                return $this->redirect(['site/login']);
            }

            // Populate custom session data
            $session = Yii::$app->session;
            $session->open();
            $session['user_array'] = [
                'id' => $user->id,
                'referance' => $user->referance,
                'username' => $user->username,
                'password' => $user->password,
                'email' => $user->email,
                'first_name' => $user->first_name,
                'last_name' => $user->last_name,
                'phone' => $user->phone,
                'role_id' => $user->role_id,
                'profile_picture' => $user->profile_picture,
                'address' => $user->address,
                'date_of_birth' => $user->date_of_birth,
                'created_at' => $user->created_at,
                'gender' => $user->gender,
                'last_login' => $user->last_login,
                'school_id' => $user->school_id
            ];

            // Log successful login
            Yii::$app->Component->Activitylog(
                'User logged in successfully',
                'login',
                $user->id,
                'authentication',
                ['username' => $user->username, 'role_id' => $user->role_id]
            );

            // Redirect students to student dashboard
            if ($user->role_id == 4) {
                return $this->redirect(['student/dashboard']);
            }

            // Other roles -> main dashboard
            return $this->redirect(['site/index']);
        }

        // First load or failed validation
        $model->password = '';
        $this->layout = false;
        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * Marketing home page - displayed when user is not logged in
     */
    public function actionHome()
    {
        // If user has active session, redirect to dashboard
        if (Yii::$app->session->has('user_array') && !empty(Yii::$app->session->get('user_array'))) {
            return $this->redirect(['site/index']);
        }

        // Set Ace Admin themed layout
        $this->layout = 'ace-main';

        return $this->render('home');
    }

    /**
     * Student Dashboard - Redirects to StudentController
     */
    public function actionStudent()
    {
        // Check if user is logged in
        if (!Yii::$app->session->has('user_array')) {
            return $this->redirect(['site/index']);
        }

        // Check if user is a student
        $user_role_id = Yii::$app->session->get('user_array')['role_id'] ?? null;
        if ($user_role_id == 4) {
            return $this->redirect(['student/dashboard']);
        }

        // If not a student, redirect to main dashboard
        return $this->redirect(['site/index']);
    }

    public function actionIcons()
    {
        return $this->render('icons');
    }

    public function actionSearchstd()
    {
        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();
            $search = $data['search'];
            $students = Yii::$app->db->createCommand("SELECT CONCAT(first_name, ' ', last_name, '(',admission_no,')') as std_name FROM `students` WHERE admission_no = '$search' OR roll_no = '$search' or first_name LIKE '%$search%'")->queryAll();
            echo json_encode($students);
            exit;
        }
        echo json_encode([]);
        exit;
    }

    public function actionGetstats()
    {
        $school_id = Yii::$app->Component->School_id();
        $students = Yii::$app->db->createCommand("SELECT COUNT(*) as total FROM students WHERE school_id = $school_id")->queryOne();
        $courses = Yii::$app->Component->Subjects();
        $academics = Yii::$app->db->createCommand("SELECT COUNT(*) as total FROM subjects --  WHERE school_id = $school_id")->queryOne();
        $teachers = Yii::$app->db->createCommand("SELECT COUNT(*) as total FROM staff WHERE role_id = 3 AND school_id = $school_id")->queryOne();
        $completed_courses = Yii::$app->db->createCommand("SELECT COUNT(*) as total FROM subjects -- WHERE school_id = $school_id")->queryOne();
        $exams = Yii::$app->db->createCommand("SELECT COUNT(*) as total FROM exam WHERE school_id = $school_id")->queryOne();
        $documents = Yii::$app->db->createCommand("SELECT COUNT(*) as total FROM `documentations` WHERE school_id = $school_id")->queryOne();


        return json_encode([
            'students' => $students['total'],
            'courses' => count($courses),
            'documents' => $documents['total'],
            'teachers' => $teachers['total'],
            'completed_courses' => 0,
            'exams' => $exams['total'],
        ]);
    }

    public function actionGetsections()
    {
        $class_id = Yii::$app->request->get('class_id');
        if ($class_id) {
            $sections = Yii::$app->db->createCommand(
                "SELECT DISTINCT section_id as id, sections.section_name
                    FROM students 
                    LEFT JOIN sections ON (students.section_id = sections.id)
                    WHERE students.class_id = :class_id
                    ORDER BY students.section_id ASC"
            )->bindValue(':class_id', $class_id)->queryAll();
            return json_encode($sections);
        }
        return json_encode([]);
    }
    public function actionGetstudents()
    {
        $class_id = Yii::$app->request->get('class_id');
        $section_id = Yii::$app->request->get('section_id');
        if ($class_id && $section_id) {
            $students = Yii::$app->db->createCommand(
                "SELECT student_id as id, 
                    CONCAT(admission_no,':', roll_no,' | ', first_name,' ', last_name) as name 
                FROM `students`
                WHERE class_id = :class_id AND section_id = :section_id
                ORDER by first_name, last_name ASC;"
            )->bindValue(':class_id', $class_id)
                ->bindValue(':section_id', $section_id)
                ->queryAll();
            return json_encode($students);
        }
        return json_encode([]);
    }

    public function actionTruncatesystem()
    {
        // Only allow super admin (role_id = 1) to access this
        $role_id = Yii::$app->Component->CheckRole();
        if ($role_id != 1) {
            Yii::$app->session->setFlash('toast', 'Unauthorized access. Only Super Admin can truncate the system.');
            return $this->redirect(['site/index']);
        }

        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();

            if (isset($data['confirm_truncate']) && $data['confirm_truncate'] === 'YES_TRUNCATE_ALL') {
                $transaction = Yii::$app->db->beginTransaction();

                try {
                    // Save super admin details before truncation
                    $superAdmin = Yii::$app->db->createCommand(
                        "SELECT * FROM system_users WHERE role_id = 1 ORDER BY id ASC LIMIT 1"
                    )->queryOne();

                    if (!$superAdmin) {
                        throw new \Exception('Super Admin not found. Truncation aborted for safety.');
                    }

                    // Create database backup before truncation
                    $backupResult = $this->createDatabaseBackup();
                    if (!$backupResult['success']) {
                        throw new \Exception('Failed to create backup: ' . $backupResult['message']);
                    }

                    // Disable foreign key checks
                    Yii::$app->db->createCommand("SET FOREIGN_KEY_CHECKS = 0")->execute();

                    // Define table truncation order (child tables first, then parent tables)
                    $tablesToTruncate = [
                        // Child tables first (those with foreign keys)
                        'exam_marks',
                        'exam_student',
                        'exam_subjects',
                        'fee_payments',
                        'fee_master_codes',
                        'fee_structure',
                        'payroll_allowances',
                        'payroll_deductions',
                        'staff_payroll',
                        'staff_attendance',
                        'leaves',
                        'documents',
                        'disabled_students',
                        'disabled_staff',
                        'student_incidents',
                        'meeting_recordings',
                        'meeting_participants',

                        // Parent tables
                        'students',
                        'parents',
                        'guardians',
                        'miscellaneous',
                        'staff',
                        'payroll',
                        'bank_details',
                        'social_links',
                        'exam',
                        'fee_master',
                        'fee_group',
                        'meetings',
                        'incidents',
                        'documentations',
                        'tickets',
                        'ticket_replies',

                        // Academic structure
                        'classes',
                        'sections',
                        'subjects',

                        // Keep system_users separate for super admin handling
                    ];

                    // Truncate all tables
                    foreach ($tablesToTruncate as $table) {
                        try {
                            Yii::$app->db->createCommand("TRUNCATE TABLE `$table`")->execute();
                        } catch (\Exception $e) {
                            // Table might not exist, continue
                            Yii::error("Failed to truncate table $table: " . $e->getMessage());
                        }
                    }

                    // Truncate system_users but keep super admin
                    Yii::$app->db->createCommand("DELETE FROM system_users WHERE role_id != 1")->execute();
                    Yii::$app->db->createCommand("ALTER TABLE system_users AUTO_INCREMENT = 2")->execute();

                    // Re-enable foreign key checks
                    Yii::$app->db->createCommand("SET FOREIGN_KEY_CHECKS = 1")->execute();

                    $transaction->commit();

                    // Log system truncation
                    Yii::$app->Component->Activitylog(
                        'System truncated successfully',
                        'truncate',
                        null,
                        'system',
                        [
                            'backup_filename' => $backupResult['filename'],
                            'tables_truncated' => count($tablesToTruncate),
                            'admin_preserved' => $superAdmin['username']
                        ]
                    );

                    // Return success for AJAX
                    if (Yii::$app->request->isAjax) {
                        Yii::$app->response->format = \yii\web\Response::FORMAT_RAW;
                        return 'System truncated successfully! Backup saved at: ' . $backupResult['filename'];
                    }

                    Yii::$app->session->setFlash('toast', 'System truncated successfully! Backup: ' . $backupResult['filename']);
                    return $this->redirect(['site/index']);
                } catch (\Exception $e) {
                    $transaction->rollBack();

                    // Re-enable foreign key checks even on error
                    try {
                        Yii::$app->db->createCommand("SET FOREIGN_KEY_CHECKS = 1")->execute();
                    } catch (\Exception $e2) {
                        // Ignore
                    }

                    // Return error for AJAX
                    if (Yii::$app->request->isAjax) {
                        Yii::$app->response->format = \yii\web\Response::FORMAT_RAW;
                        Yii::$app->response->statusCode = 400;
                        return 'Failed to truncate system: ' . $e->getMessage();
                    }

                    Yii::$app->session->setFlash('toast', 'Failed to truncate system: ' . $e->getMessage());
                    return $this->redirect(['site/index']);
                }
            } else {
                Yii::$app->session->setFlash('toast', 'Invalid confirmation code. Truncation aborted.');
                return $this->redirect(['site/index']);
            }
        }

        // Render the truncate system page
        return $this->render('truncate_system');
    }

    /**
     * Create database backup
     * @return array ['success' => bool, 'filename' => string, 'message' => string]
     */
    private function createDatabaseBackup()
    {
        try {
            // Get database configuration
            $db = Yii::$app->db;
            $dsn = $db->dsn;

            // Parse DSN to get database name and host
            preg_match('/dbname=([^;]+)/', $dsn, $dbNameMatch);
            preg_match('/host=([^;]+)/', $dsn, $hostMatch);

            $dbName = $dbNameMatch[1] ?? '';
            $host = $hostMatch[1] ?? 'localhost';
            $username = $db->username;
            $password = $db->password;

            if (empty($dbName)) {
                return ['success' => false, 'message' => 'Database name not found in configuration'];
            }

            // Create backup directory if it doesn't exist
            $backupDir = Yii::getAlias('@webroot/database_backups');
            if (!is_dir($backupDir)) {
                mkdir($backupDir, 0755, true);
            }

            // Generate backup filename with timestamp
            $timestamp = date('Y-m-d_H-i-s');
            $backupFilename = "backup_{$timestamp}.sql";
            $backupPath = $backupDir . '/' . $backupFilename;

            // Use mysqldump to create a complete backup with structure and data
            $command = "mysqldump -h " . escapeshellarg($host) .
                " -u " . escapeshellarg($username) .
                " -p" . escapeshellarg($password) .
                " --add-drop-table" .
                " --complete-insert" .
                " --extended-insert" .
                " --single-transaction" .
                " " . escapeshellarg($dbName) .
                " > " . escapeshellarg($backupPath) . " 2>&1";

            exec($command, $output, $returnCode);

            if ($returnCode !== 0) {
                // If backup failed, clean up the file
                if (file_exists($backupPath)) {
                    unlink($backupPath);
                }
                return [
                    'success' => false,
                    'message' => 'mysqldump failed. Error: ' . implode("\n", $output)
                ];
            }

            // Verify that the backup file was created and has content
            if (!file_exists($backupPath) || filesize($backupPath) == 0) {
                return [
                    'success' => false,
                    'message' => 'Backup file was not created or is empty'
                ];
            }

            return [
                'success' => true,
                'filename' => $backupFilename,
                'path' => $backupPath,
                'message' => 'Backup created successfully'
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * List all available database backups
     * Returns JSON response with backup files in descending order
     */
    public function actionListbackups()
    {
        // Only allow super admin (role_id = 1) to access this
        $role_id = Yii::$app->Component->CheckRole();
        if ($role_id != 1) {
            return $this->asJson([
                'success' => false,
                'message' => 'Unauthorized access. Only Super Admin can list backups.'
            ]);
        }

        try {
            $backupDir = Yii::getAlias('@webroot/database_backups');

            // Check if backup directory exists
            if (!is_dir($backupDir)) {
                return $this->asJson([
                    'success' => true,
                    'backups' => []
                ]);
            }

            // Get all SQL files
            $files = glob($backupDir . '/*.sql');

            // Sort by modification time in descending order (newest first)
            usort($files, function ($a, $b) {
                return filemtime($b) - filemtime($a);
            });

            $backups = [];
            foreach ($files as $file) {
                $filename = basename($file);
                $timestamp = date('Y-m-d H:i:s', filemtime($file));
                $size = filesize($file);
                $sizeFormatted = $this->formatBytes($size);

                $backups[] = [
                    'filename' => $filename,
                    'timestamp' => $timestamp,
                    'size' => $sizeFormatted,
                    'raw_timestamp' => filemtime($file)
                ];
            }

            return $this->asJson([
                'success' => true,
                'backups' => $backups
            ]);
        } catch (\Exception $e) {
            return $this->asJson([
                'success' => false,
                'message' => 'Error listing backups: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Restore database from a backup file
     * Before restoring, creates a backup of current database
     */
    public function actionRestorebackup()
    {
        // Only allow super admin (role_id = 1) to access this
        $role_id = Yii::$app->Component->CheckRole();
        if ($role_id != 1) {
            return $this->asJson([
                'success' => false,
                'message' => 'Unauthorized access. Only Super Admin can restore backups.'
            ]);
        }

        if (!Yii::$app->request->isPost) {
            return $this->asJson([
                'success' => false,
                'message' => 'Invalid request method.'
            ]);
        }

        $filename = Yii::$app->request->post('filename');

        if (empty($filename)) {
            return $this->asJson([
                'success' => false,
                'message' => 'Backup filename is required.'
            ]);
        }

        // Sanitize filename to prevent directory traversal
        $filename = basename($filename);
        $backupDir = Yii::getAlias('@webroot/database_backups');
        $backupPath = $backupDir . '/' . $filename;

        // Check if backup file exists
        if (!file_exists($backupPath)) {
            return $this->asJson([
                'success' => false,
                'message' => 'Backup file not found.'
            ]);
        }

        // Check if file is actually an SQL file
        if (pathinfo($backupPath, PATHINFO_EXTENSION) !== 'sql') {
            return $this->asJson([
                'success' => false,
                'message' => 'Invalid backup file type.'
            ]);
        }

        try {
            // Step 1: Create a backup of current database before restoring
            $currentBackupResult = $this->createDatabaseBackup();

            if (!$currentBackupResult['success']) {
                throw new \Exception('Failed to create pre-restore backup: ' . $currentBackupResult['message']);
            }

            // Step 2: Get database connection details
            $db = Yii::$app->db;
            $dsn = $db->dsn;

            preg_match('/host=([^;]+)/', $dsn, $hostMatch);
            preg_match('/dbname=([^;]+)/', $dsn, $dbMatch);

            $host = $hostMatch[1] ?? 'localhost';
            $dbname = $dbMatch[1] ?? '';
            $username = $db->username;
            $password = $db->password;

            if (empty($dbname)) {
                throw new \Exception('Database name not found in configuration.');
            }

            // Step 3: Drop all tables and recreate database (clean slate)
            $dropCommand = "mysql -h " . escapeshellarg($host) .
                " -u " . escapeshellarg($username) .
                " -p" . escapeshellarg($password) .
                " -e " . escapeshellarg("DROP DATABASE IF EXISTS `{$dbname}`; CREATE DATABASE `{$dbname}`;") . " 2>&1";

            exec($dropCommand, $dropOutput, $dropReturnCode);

            if ($dropReturnCode !== 0) {
                $errorMsg = implode("\n", $dropOutput);
                throw new \Exception('Failed to prepare database for restore. Error: ' . $errorMsg);
            }

            // Step 4: Import the backup file using mysql command
            $importCommand = "mysql -h " . escapeshellarg($host) .
                " -u " . escapeshellarg($username) .
                " -p" . escapeshellarg($password) .
                " " . escapeshellarg($dbname) .
                " < " . escapeshellarg($backupPath) . " 2>&1";

            exec($importCommand, $importOutput, $importReturnCode);

            if ($importReturnCode !== 0) {
                $errorMsg = implode("\n", $importOutput);
                throw new \Exception('Failed to import backup. Error: ' . $errorMsg);
            }

            // Log database restore
            Yii::$app->Component->Activitylog(
                'Database restored from backup',
                'restore',
                null,
                'system',
                [
                    'restored_from' => $filename,
                    'backup_created' => $currentBackupResult['filename']
                ]
            );

            return $this->asJson([
                'success' => true,
                'message' => 'Database restored successfully.',
                'backup_filename' => $currentBackupResult['filename'],
                'restored_from' => $filename
            ]);
        } catch (\Exception $e) {
            return $this->asJson([
                'success' => false,
                'message' => 'Restore failed: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Format bytes to human readable format
     */
    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, $precision) . ' ' . $units[$i];
    }

    /**
     * Display activity logs with filtering and pagination
     */
    public function actionActivitylogs()
    {
        // Only allow admin users to view activity logs
        $role_id = Yii::$app->Component->CheckRole();
        if ($role_id != 1 && $role_id != 2) {
            Yii::$app->session->setFlash('toast', 'Unauthorized access. Only Admin users can view activity logs.');
            return $this->redirect(['site/index']);
        }

        // Get filters from request
        $filters = [];
        $page = Yii::$app->request->get('page', 1);
        $perPage = Yii::$app->request->get('per_page', 50);

        if (Yii::$app->request->get('user_id')) {
            $filters['user_id'] = Yii::$app->request->get('user_id');
        }

        if (Yii::$app->request->get('module')) {
            $filters['module'] = Yii::$app->request->get('module');
        }

        if (Yii::$app->request->get('activitytype')) {
            $filters['activitytype'] = Yii::$app->request->get('activitytype');
        }

        if (Yii::$app->request->get('date_from')) {
            $filters['date_from'] = Yii::$app->request->get('date_from');
        }

        if (Yii::$app->request->get('date_to')) {
            $filters['date_to'] = Yii::$app->request->get('date_to');
        }

        if (Yii::$app->request->get('search')) {
            $filters['search'] = Yii::$app->request->get('search');
        }

        // Calculate offset
        $offset = ($page - 1) * $perPage;

        // Get activity logs
        $logs = Yii::$app->Component->GetActivityLogs($filters, $perPage, $offset);
        $totalLogs = Yii::$app->Component->GetActivityLogsCount($filters);
        $totalPages = ceil($totalLogs / $perPage);

        // Get all users for filter dropdown
        $school_id = Yii::$app->Component->School_id();
        $users = Yii::$app->db->createCommand(
            "SELECT id, CONCAT(first_name, ' ', last_name) as name, username 
             FROM system_users 
             WHERE school_id = :school_id 
             ORDER BY first_name, last_name"
        )->bindValue(':school_id', $school_id)->queryAll();

        // Get distinct modules
        $modules = Yii::$app->db->createCommand(
            "SELECT DISTINCT module FROM activitylogs WHERE module IS NOT NULL ORDER BY module"
        )->queryAll();

        // Get distinct activity types
        $activityTypes = Yii::$app->db->createCommand(
            "SELECT DISTINCT activitytype FROM activitylogs WHERE activitytype IS NOT NULL ORDER BY activitytype"
        )->queryAll();

        // Log this view access
        Yii::$app->Component->Activitylog(
            'Viewed activity logs',
            'view',
            null,
            'system',
            ['filters' => $filters, 'page' => $page]
        );

        return $this->render('activitylogs', [
            'logs' => $logs,
            'users' => $users,
            'modules' => $modules,
            'activityTypes' => $activityTypes,
            'filters' => $filters,
            'page' => $page,
            'perPage' => $perPage,
            'totalLogs' => $totalLogs,
            'totalPages' => $totalPages,
        ]);
    }

    /**
     * Export activity logs to CSV
     */
    public function actionExportlogs()
    {
        // Only allow admin users to export activity logs
        $role_id = Yii::$app->Component->CheckRole();
        if ($role_id != 1 && $role_id != 2) {
            Yii::$app->session->setFlash('toast', 'Unauthorized access. Only Admin users can export activity logs.');
            return $this->redirect(['site/index']);
        }

        // Get filters from request
        $filters = [];

        if (Yii::$app->request->get('user_id')) {
            $filters['user_id'] = Yii::$app->request->get('user_id');
        }

        if (Yii::$app->request->get('module')) {
            $filters['module'] = Yii::$app->request->get('module');
        }

        if (Yii::$app->request->get('activitytype')) {
            $filters['activitytype'] = Yii::$app->request->get('activitytype');
        }

        if (Yii::$app->request->get('date_from')) {
            $filters['date_from'] = Yii::$app->request->get('date_from');
        }

        if (Yii::$app->request->get('date_to')) {
            $filters['date_to'] = Yii::$app->request->get('date_to');
        }

        if (Yii::$app->request->get('search')) {
            $filters['search'] = Yii::$app->request->get('search');
        }

        // Get all logs matching filters (no limit)
        $logs = Yii::$app->Component->GetActivityLogs($filters, 10000, 0);

        // Log export action
        Yii::$app->Component->Activitylog(
            'Exported activity logs to CSV',
            'export',
            null,
            'system',
            ['filters' => $filters, 'records_exported' => count($logs)]
        );

        // Set headers for CSV download
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=activity_logs_' . date('Y-m-d_H-i-s') . '.csv');

        // Open output stream
        $output = fopen('php://output', 'w');

        // Add BOM for Excel UTF-8 support
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

        // Add CSV headers
        fputcsv($output, [
            'ID',
            'Date & Time',
            'User',
            'Role',
            'Activity',
            'Activity Type',
            'Module',
            'Reference ID',
            'IP Address',
            'Additional Data'
        ]);

        // Add data rows
        foreach ($logs as $log) {
            fputcsv($output, [
                $log['id'],
                $log['datetime'],
                $log['user_name'] ?? 'System',
                $log['role_name'] ?? 'N/A',
                $log['activity'],
                $log['activitytype'],
                $log['module'] ?? 'N/A',
                $log['refid'] ?? 'N/A',
                $log['ip_address'] ?? 'N/A',
                $log['additional_data'] ?? 'N/A'
            ]);
        }

        fclose($output);
        exit;
    }

    /**
     * Delete old activity logs (cleanup)
     */
    public function actionDeleteoldlogs()
    {
        // Only allow super admin to delete logs
        $role_id = Yii::$app->Component->CheckRole();
        if ($role_id != 1) {
            return $this->asJson([
                'success' => false,
                'message' => 'Unauthorized access. Only Super Admin can delete activity logs.'
            ]);
        }

        if (!Yii::$app->request->isPost) {
            return $this->asJson([
                'success' => false,
                'message' => 'Invalid request method.'
            ]);
        }

        $days = Yii::$app->request->post('days', 90);

        try {
            // Calculate date threshold
            $dateThreshold = date('Y-m-d', strtotime("-{$days} days"));

            // Count logs to be deleted
            $count = Yii::$app->db->createCommand(
                "SELECT COUNT(*) as total FROM activitylogs WHERE date < :date_threshold"
            )->bindValue(':date_threshold', $dateThreshold)->queryScalar();

            // Delete old logs
            Yii::$app->db->createCommand(
                "DELETE FROM activitylogs WHERE date < :date_threshold"
            )->bindValue(':date_threshold', $dateThreshold)->execute();

            // Log this action
            Yii::$app->Component->Activitylog(
                "Deleted activity logs older than {$days} days",
                'delete',
                null,
                'system',
                ['days' => $days, 'records_deleted' => $count, 'date_threshold' => $dateThreshold]
            );

            return $this->asJson([
                'success' => true,
                'message' => "Successfully deleted {$count} activity log(s) older than {$days} days."
            ]);
        } catch (\Exception $e) {
            return $this->asJson([
                'success' => false,
                'message' => 'Failed to delete logs: ' . $e->getMessage()
            ]);
        }
    }

    // ========================================
    // DASHBOARD PERMISSIONS MANAGEMENT
    // ========================================

    /**
     * Get dashboard permissions for all roles (AJAX)
     */
    public function actionGetDashboardPermissions()
    {
        // Only SuperAdmin can access
        if (Yii::$app->session->get('user_array')['id'] != 1) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        try {
            // Get all roles
            $roles = Yii::$app->db->createCommand(
                "SELECT id as role_id, name as role_name FROM roles WHERE id > 0 ORDER BY id ASC"
            )->queryAll();

            // Define dashboard stat types - All possible dashboard elements
            $statTypes = [
                // Statistics Cards
                ['type' => 'students', 'label' => '👥 Total Students', 'category' => 'Statistics'],
                ['type' => 'teachers', 'label' => '👨‍🏫 Teachers', 'category' => 'Statistics'],
                ['type' => 'classes', 'label' => '🏫 Classes', 'category' => 'Statistics'],
                ['type' => 'exams', 'label' => '📝 Exams', 'category' => 'Statistics'],
                ['type' => 'fees_today', 'label' => '💰 Today\'s Collection', 'category' => 'Statistics'],
                ['type' => 'fees_month', 'label' => '📊 Monthly Collection', 'category' => 'Statistics'],
                ['type' => 'outstanding', 'label' => '⚠️ Outstanding Fees', 'category' => 'Statistics'],
                ['type' => 'meetings', 'label' => '📹 Meetings', 'category' => 'Statistics'],
                ['type' => 'tickets', 'label' => '🎫 Support Tickets', 'category' => 'Statistics'],
                ['type' => 'subjects', 'label' => '📚 Subjects', 'category' => 'Statistics'],
                ['type' => 'documents', 'label' => '📁 Documents', 'category' => 'Statistics'],
                ['type' => 'attendance', 'label' => '✅ Attendance', 'category' => 'Statistics'],

                // Dashboard Widgets
                ['type' => 'quick_actions', 'label' => '⚡ Quick Actions Widget', 'category' => 'Widgets'],
                ['type' => 'class_charts', 'label' => '📊 Class & Department Charts', 'category' => 'Widgets'],
                ['type' => 'recent_students', 'label' => '📋 Recent Admissions Widget', 'category' => 'Widgets'],
                ['type' => 'upcoming_exams', 'label' => '📅 Upcoming Exams Widget', 'category' => 'Widgets'],
                ['type' => 'meetings_list', 'label' => '🎥 Meetings List Widget', 'category' => 'Widgets'],
                ['type' => 'tickets_list', 'label' => '🎫 Tickets List Widget', 'category' => 'Widgets'],
                ['type' => 'reports', 'label' => '📄 Quick Reports Widget', 'category' => 'Widgets'],
                ['type' => 'attendance_snapshot', 'label' => '📈 Attendance Snapshot Widget', 'category' => 'Widgets'],
                ['type' => 'fee_overview', 'label' => '💳 Fee Overview Widget', 'category' => 'Widgets'],
                ['type' => 'recent_payments', 'label' => '💵 Recent Fee Payments Widget', 'category' => 'Widgets'],
                ['type' => 'system_info', 'label' => 'ℹ️ System Info Widget', 'category' => 'Widgets'],
            ];

            // Get existing permissions
            $permissionsData = Yii::$app->db->createCommand(
                "SELECT role_id, stat_type, is_visible 
                 FROM dashboard_permissions"
            )->queryAll();

            // Convert to associative array for easy lookup
            $permissions = [];
            foreach ($permissionsData as $perm) {
                $key = $perm['role_id'] . '_' . $perm['stat_type'];
                $permissions[$key] = (int)$perm['is_visible'];
            }

            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'success' => true,
                'roles' => $roles,
                'stat_types' => $statTypes,
                'permissions' => $permissions
            ];
        } catch (\Exception $e) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Save dashboard permissions (AJAX)
     */
    public function actionSaveDashboardPermissions()
    {
        // Only SuperAdmin can access
        if (Yii::$app->session->get('user_array')['id'] != 1) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        if (!Yii::$app->request->isPost) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Invalid request method'];
        }

        try {
            $rawBody = Yii::$app->request->getRawBody();
            $data = json_decode($rawBody, true);

            if (!isset($data['permissions']) || !is_array($data['permissions'])) {
                throw new \Exception('Invalid permissions data');
            }

            $permissions = $data['permissions'];
            $selectedRoles = $data['selected_roles'] ?? [];
            $updated = 0;
            $inserted = 0;
            $transaction = Yii::$app->db->beginTransaction();

            try {
                foreach ($permissions as $perm) {
                    $roleId = $perm['role_id'];
                    $statType = $perm['stat_type'];
                    $isVisible = $perm['is_visible'];

                    // Only process if role is in selected roles (if provided)
                    if (!empty($selectedRoles) && !in_array($roleId, $selectedRoles)) {
                        continue;
                    }

                    // Upsert permission
                    $existing = Yii::$app->db->createCommand(
                        "SELECT permission_id FROM dashboard_permissions 
                         WHERE role_id = :role_id AND stat_type = :stat_type"
                    )->bindValues([
                        ':role_id' => $roleId,
                        ':stat_type' => $statType
                    ])->queryOne();

                    if ($existing) {
                        Yii::$app->db->createCommand()->update('dashboard_permissions', [
                            'is_visible' => $isVisible,
                            'updated_by' => Yii::$app->session->get('user_array')['id'],
                            'updated_at' => date('Y-m-d H:i:s')
                        ], [
                            'permission_id' => $existing['permission_id']
                        ])->execute();
                        $updated++;
                    } else {
                        Yii::$app->db->createCommand()->insert('dashboard_permissions', [
                            'role_id' => $roleId,
                            'stat_type' => $statType,
                            'is_visible' => $isVisible,
                            'created_by' => Yii::$app->session->get('user_array')['id'],
                            'created_at' => date('Y-m-d H:i:s')
                        ])->execute();
                        $inserted++;
                    }
                }

                $transaction->commit();

                // Log activity
                $userId = Yii::$app->session->get('user_array')['id'] ?? null;
                if ($userId) {
                    Yii::$app->Component->Activitylog(
                        'Updated dashboard permissions',
                        'update',
                        null,
                        'dashboard',
                        [
                            'roles_updated' => count($selectedRoles),
                            'permissions_updated' => $updated,
                            'permissions_inserted' => $inserted,
                            'total_changes' => count($permissions)
                        ]
                    );
                }

                Yii::$app->response->format = Response::FORMAT_JSON;
                $message = "Successfully updated {$updated} permission(s)";
                if ($inserted > 0) {
                    $message .= " and created {$inserted} new permission(s)";
                }
                $message .= "!";

                return [
                    'success' => true,
                    'message' => $message,
                    'updated_count' => $updated,
                    'inserted_count' => $inserted,
                    'total_changes' => count($permissions)
                ];
            } catch (\Exception $e) {
                $transaction->rollBack();
                throw $e;
            }
        } catch (\Exception $e) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            Yii::error("Dashboard permissions save failed: " . $e->getMessage(), __METHOD__);
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Get dashboard statistics via AJAX (optimized queries)
     */
    public function actionGetDashboardStats()
    {
        if (!Yii::$app->session->has('user_array')) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Not authenticated'];
        }

        $school_id = Yii::$app->Component->School_id();
        $role_id = Yii::$app->session->get('user_array')['role_id'] ?? 0;
        $user_id = Yii::$app->user->id ?? 0;

        // Initialize stats array
        $stats = [
            'teachers' => 0,
            'total_students' => 0,
            'active_students' => 0,
            'male_students' => 0,
            'female_students' => 0,
            'new_admissions_month' => 0,
            'total_classes' => 0,
            'total_sections' => 0,
            'total_subjects' => 0,
            'total_exams' => 0,
            'upcoming_exams' => 0,
            'total_fee_collected_today' => 0,
            'total_fee_collected_month' => 0,
            'total_outstanding' => 0,
            'pending_fee_amount' => 0,
            'overdue_fee_amount' => 0,
            'defaulters_count' => 0,
            'total_meetings' => 0,
            'upcoming_meetings' => 0,
            'attendance_today' => 0,
            'total_documents' => 0,
            'my_tickets' => 0,
            'open_tickets' => 0,
            'total_timetables' => 0,
            'total_leaves' => 0,
            'total_lesson_plans' => 0,
            'daily_attendance_percentage' => 0
        ];

        try {
            // Optimized query: Get student stats in one query
            $studentStats = Yii::$app->db->createCommand(
                "SELECT 
                    COUNT(*) as total_students,
                    SUM(CASE WHEN disable_id IS NULL OR disable_id = '' THEN 1 ELSE 0 END) as active_students,
                    SUM(CASE WHEN LOWER(gender) IN ('male', 'm') THEN 1 ELSE 0 END) as male_students,
                    SUM(CASE WHEN LOWER(gender) IN ('female', 'f') THEN 1 ELSE 0 END) as female_students,
                    SUM(CASE WHEN MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE()) THEN 1 ELSE 0 END) as new_admissions_month
                FROM students 
                WHERE school_id = :school_id"
            )->bindValue(':school_id', $school_id)->queryOne();

            if ($studentStats) {
                $stats['total_students'] = (int)($studentStats['total_students'] ?? 0);
                $stats['active_students'] = (int)($studentStats['active_students'] ?? 0);
                $stats['male_students'] = (int)($studentStats['male_students'] ?? 0);
                $stats['female_students'] = (int)($studentStats['female_students'] ?? 0);
                $stats['new_admissions_month'] = (int)($studentStats['new_admissions_month'] ?? 0);
            }

            // Teachers count
            $stats['teachers'] = (int) Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM staff 
                 WHERE school_id = :school_id AND (disable_id IS NULL OR disable_id = '')"
            )->bindValue(':school_id', $school_id)->queryScalar();

            // Classes and sections count
            $stats['total_classes'] = (int) Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM classes WHERE school_id = :school_id"
            )->bindValue(':school_id', $school_id)->queryScalar();

            $stats['total_sections'] = (int) Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM sections WHERE school_id = :school_id"
            )->bindValue(':school_id', $school_id)->queryScalar();

            // Subjects count (with fallback)
            try {
                $stats['total_subjects'] = (int) Yii::$app->db->createCommand(
                    "SELECT COUNT(*) FROM subjects WHERE school_id = :school_id"
                )->bindValue(':school_id', $school_id)->queryScalar();
            } catch (\Exception $e) {
                $stats['total_subjects'] = (int) Yii::$app->db->createCommand(
                    "SELECT COUNT(*) FROM subjects"
                )->queryScalar();
            }

            // Exams count (optimized)
            $examStats = Yii::$app->db->createCommand(
                "SELECT 
                    COUNT(*) as total_exams,
                    SUM(CASE WHEN start_date >= CURDATE() THEN 1 ELSE 0 END) as upcoming_exams
                FROM exams 
                WHERE school_id = :school_id"
            )->bindValue(':school_id', $school_id)->queryOne();

            if ($examStats) {
                $stats['total_exams'] = (int)($examStats['total_exams'] ?? 0);
                $stats['upcoming_exams'] = (int)($examStats['upcoming_exams'] ?? 0);
            }

            // Fee collection stats (optimized - single query for today and month)
            $feeStats = Yii::$app->db->createCommand(
                "SELECT 
                    COALESCE(SUM(CASE WHEN DATE(payment_date) = CURDATE() AND status = 'success' THEN amount_paid ELSE 0 END), 0) as today_collection,
                    COALESCE(SUM(CASE WHEN MONTH(payment_date) = MONTH(CURDATE()) AND YEAR(payment_date) = YEAR(CURDATE()) AND status = 'success' THEN amount_paid ELSE 0 END), 0) as month_collection
                FROM fee_payments 
                WHERE school_id = :school_id"
            )->bindValue(':school_id', $school_id)->queryOne();

            if ($feeStats) {
                $stats['total_fee_collected_today'] = (float)($feeStats['today_collection'] ?? 0);
                $stats['total_fee_collected_month'] = (float)($feeStats['month_collection'] ?? 0);
            }

            // Outstanding fees (optimized)
            $outstandingRow = Yii::$app->db->createCommand(
                "SELECT 
                    COALESCE(SUM(balance_amount), 0) as total_balance,
                    COALESCE(SUM(CASE WHEN payment_status = 'pending' THEN balance_amount ELSE 0 END), 0) as pending_amount,
                    COALESCE(SUM(CASE WHEN payment_status = 'overdue' THEN balance_amount ELSE 0 END), 0) as overdue_amount
                FROM fee_structure 
                WHERE school_id = :school_id AND payment_status IN ('pending', 'partial', 'overdue')"
            )->bindValue(':school_id', $school_id)->queryOne();

            if ($outstandingRow) {
                $stats['total_outstanding'] = (float)($outstandingRow['total_balance'] ?? 0);
                $stats['pending_fee_amount'] = (float)($outstandingRow['pending_amount'] ?? 0);
                $stats['overdue_fee_amount'] = (float)($outstandingRow['overdue_amount'] ?? 0);
            }

            $stats['defaulters_count'] = (int) Yii::$app->db->createCommand(
                "SELECT COUNT(DISTINCT student_id) FROM fee_structure 
                 WHERE payment_status = 'overdue' AND school_id = :school_id"
            )->bindValue(':school_id', $school_id)->queryScalar();

            // Meetings count (optimized)
            $meetingStats = Yii::$app->db->createCommand(
                "SELECT 
                    COUNT(*) as total_meetings,
                    SUM(CASE WHEN m.start_datetime >= NOW() THEN 1 ELSE 0 END) as upcoming_meetings
                FROM meetings m
                LEFT JOIN meeting_members mm ON m.id = mm.meeting_id
                WHERE mm.user_id = :user_id AND mm.is_allowed = 1 AND m.school_id = :school_id"
            )->bindValues([
                ':user_id' => $user_id,
                ':school_id' => $school_id
            ])->queryOne();

            if ($meetingStats) {
                $stats['total_meetings'] = (int)($meetingStats['total_meetings'] ?? 0);
                $stats['upcoming_meetings'] = (int)($meetingStats['upcoming_meetings'] ?? 0);
            }

            // Attendance today
            $stats['attendance_today'] = (int) Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM staff_attendance 
                 WHERE DATE(attendance_date) = CURDATE() 
                 AND attendance_type = 'present' AND school_id = :school_id"
            )->bindValue(':school_id', $school_id)->queryScalar();

            // Documents count
            $stats['total_documents'] = (int) Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM documentations WHERE school_id = :school_id"
            )->bindValue(':school_id', $school_id)->queryScalar();

            // Tickets count (optimized - single query)
            $ticketStats = Yii::$app->db->createCommand(
                "SELECT 
                    COUNT(*) as my_tickets,
                    SUM(CASE WHEN status IN ('Open', 'Pending') THEN 1 ELSE 0 END) as open_tickets
                FROM tickets 
                WHERE school_id = :school_id AND (created_by = :user_id OR assigned_to = :user_id)"
            )->bindValues([
                ':school_id' => $school_id,
                ':user_id' => $user_id
            ])->queryOne();

            if ($ticketStats) {
                $stats['my_tickets'] = (int)($ticketStats['my_tickets'] ?? 0);
                $stats['open_tickets'] = (int)($ticketStats['open_tickets'] ?? 0);
            }

            // Timetables count
            try {
                $stats['total_timetables'] = (int) Yii::$app->db->createCommand(
                    "SELECT COUNT(*) FROM timetables WHERE school_id = :school_id"
                )->bindValue(':school_id', $school_id)->queryScalar();
            } catch (\Exception $e) {
                $stats['total_timetables'] = 0;
            }

            // Leaves count
            try {
                $stats['total_leaves'] = (int) Yii::$app->db->createCommand(
                    "SELECT COUNT(*) FROM leaves WHERE school_id = :school_id"
                )->bindValue(':school_id', $school_id)->queryScalar();
            } catch (\Exception $e) {
                $stats['total_leaves'] = 0;
            }

            // Lesson Plans count
            try {
                $stats['total_lesson_plans'] = (int) Yii::$app->db->createCommand(
                    "SELECT COUNT(*) FROM lesson_plans WHERE school_id = :school_id"
                )->bindValue(':school_id', $school_id)->queryScalar();
            } catch (\Exception $e) {
                $stats['total_lesson_plans'] = 0;
            }

            // Daily attendance percentage
            try {
                $attendanceStats = Yii::$app->db->createCommand(
                    "SELECT 
                        COUNT(DISTINCT student_id) as total_students,
                        COUNT(DISTINCT CASE WHEN attendance_status = 'present' THEN student_id END) as present_today
                    FROM student_attendance 
                    WHERE school_id = :school_id 
                    AND DATE(attendance_date) = CURDATE()"
                )->bindValue(':school_id', $school_id)->queryOne();

                if ($attendanceStats && $attendanceStats['total_students'] > 0) {
                    $stats['daily_attendance_percentage'] = round(($attendanceStats['present_today'] / $attendanceStats['total_students']) * 100, 1);
                } else {
                    $stats['daily_attendance_percentage'] = 0;
                }
            } catch (\Exception $e) {
                $stats['daily_attendance_percentage'] = 0;
            }

            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'success' => true,
                'stats' => $stats
            ];
        } catch (\Exception $e) {
            Yii::error("Dashboard stats query failed: " . $e->getMessage());
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'success' => false,
                'message' => "Dashboard stats query failed: " . $e->getMessage(),
                'stats' => $stats
            ];
        }
    }

    /**
     * Get dashboard charts data via AJAX
     */
    public function actionGetDashboardCharts()
    {
        if (!Yii::$app->session->has('user_array')) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Not authenticated'];
        }

        $school_id = Yii::$app->Component->School_id();
        $role_id = Yii::$app->session->get('user_array')['role_id'] ?? 0;
        $user_id = Yii::$app->user->id ?? 0;
        $session_id = Yii::$app->Component->ActiveSession();

        $isAdmin = ($role_id == 1);
        $isTeacher = ($role_id == 3);
        $isStudent = ($role_id == 4);

        try {
            // Get Class Distribution
            $classDistribution = $this->getClassDistribution($school_id, $session_id, $isAdmin, $isTeacher, $isStudent, $user_id);

            // Get Teacher Workload
            $teacherWorkload = $this->getTeacherWorkload($school_id, $session_id, $isAdmin, $isTeacher, $isStudent, $user_id);

            // Get Lesson Plans Progress by Class
            $progressByClass = $this->getLessonProgressByClass($school_id, $session_id);

            // Get Lesson Plans Stats
            $lessonPlansStats = $this->getLessonPlansStats($school_id, $session_id);

            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'success' => true,
                'classDistribution' => $classDistribution,
                'teacherWorkload' => $teacherWorkload,
                'progressByClass' => $progressByClass,
                'lessonPlansStats' => $lessonPlansStats
            ];
        } catch (\Exception $e) {
            Yii::error("Dashboard charts query failed: " . $e->getMessage());
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'success' => false,
                'message' => 'Failed to load charts data',
                'classDistribution' => [],
                'teacherWorkload' => [],
                'progressByClass' => [],
                'lessonPlansStats' => [
                    'classes_with_lesson_plans' => 0,
                    'pending_approvals' => 0,
                    'overall_progress' => 0
                ]
            ];
        }
    }

    /**
     * Get class-wise student distribution
     */
    private function getClassDistribution($school_id, $session_id, $isAdmin = true, $isTeacher = false, $isStudent = false, $user_id = 0)
    {
        try {
            if ($isAdmin) {
                return Yii::$app->db->createCommand("
                    SELECT 
                        c.id as class_id,
                        c.class_name,
                        c.class_code,
                        COUNT(DISTINCT s.student_id) as student_count
                    FROM classes c
                    LEFT JOIN students s ON c.id = s.class_id AND s.disable_id IS NULL
                    WHERE c.school_id = :school_id
                    GROUP BY c.id, c.class_name, c.class_code
                    ORDER BY 
                        CASE 
                            WHEN c.class_name REGEXP '^Class [0-9]+$' THEN CAST(SUBSTRING(c.class_name, 7) AS UNSIGNED)
                            ELSE 9999 
                        END ASC,
                        c.class_name ASC
                ")->bindValue(':school_id', $school_id)->queryAll();
            } elseif ($isTeacher) {
                return Yii::$app->db->createCommand("
                    SELECT 
                        c.id as class_id,
                        c.class_name,
                        c.class_code,
                        COUNT(DISTINCT s.student_id) as student_count
                    FROM classes c
                    INNER JOIN timetables t ON c.id = t.class_id
                    LEFT JOIN students s ON c.id = s.class_id AND s.disable_id IS NULL
                    WHERE c.school_id = :school_id
                    AND t.teacher_id = :user_id
                    AND t.session_id = :session_id
                    GROUP BY c.id, c.class_name, c.class_code
                    ORDER BY 
                        CASE 
                            WHEN c.class_name REGEXP '^Class [0-9]+$' THEN CAST(SUBSTRING(c.class_name, 7) AS UNSIGNED)
                            ELSE 9999 
                        END ASC,
                        c.class_name ASC
                ")->bindValues([
                    ':school_id' => $school_id,
                    ':user_id' => $user_id,
                    ':session_id' => $session_id
                ])->queryAll();
            } else {
                return Yii::$app->db->createCommand("
                    SELECT 
                        c.id as class_id,
                        c.class_name,
                        c.class_code,
                        COUNT(DISTINCT s.student_id) as student_count
                    FROM classes c
                    LEFT JOIN students s ON c.id = s.class_id AND s.disable_id IS NULL
                    WHERE c.school_id = :school_id
                    GROUP BY c.id, c.class_name, c.class_code
                    ORDER BY 
                        CASE 
                            WHEN c.class_name REGEXP '^Class [0-9]+$' THEN CAST(SUBSTRING(c.class_name, 7) AS UNSIGNED)
                            ELSE 9999 
                        END ASC,
                        c.class_name ASC
                ")->bindValue(':school_id', $school_id)->queryAll();
            }
        } catch (\Exception $e) {
            return [];
        }
    }

    /**
     * Get teacher workload statistics
     */
    private function getTeacherWorkload($school_id, $session_id, $isAdmin = true, $isTeacher = false, $isStudent = false, $user_id = 0)
    {
        try {
            if ($isAdmin) {
                return Yii::$app->db->createCommand("
                    SELECT 
                        CONCAT(su.first_name, ' ', su.last_name) as teacher_name,
                        COUNT(DISTINCT tt.id) as timetable_periods
                    FROM system_users su
                    LEFT JOIN timetables tt ON su.id = tt.teacher_id AND tt.session_id = :session_id
                    WHERE su.role_id = 3
                    AND su.school_id = :school_id
                    GROUP BY su.id
                    HAVING timetable_periods > 0
                    ORDER BY timetable_periods DESC
                    LIMIT 10
                ")->bindValues([
                    ':school_id' => $school_id,
                    ':session_id' => $session_id
                ])->queryAll();
            } elseif ($isTeacher) {
                return Yii::$app->db->createCommand("
                    SELECT 
                        CONCAT(su.first_name, ' ', su.last_name) as teacher_name,
                        COUNT(DISTINCT tt.id) as timetable_periods
                    FROM system_users su
                    LEFT JOIN timetables tt ON su.id = tt.teacher_id AND tt.session_id = :session_id
                    WHERE su.role_id = 3
                    AND su.school_id = :school_id
                    AND su.id = :user_id
                    GROUP BY su.id
                    HAVING timetable_periods > 0
                    ORDER BY timetable_periods DESC
                ")->bindValues([
                    ':school_id' => $school_id,
                    ':session_id' => $session_id,
                    ':user_id' => $user_id
                ])->queryAll();
            } else {
                return Yii::$app->db->createCommand("
                    SELECT 
                        CONCAT(su.first_name, ' ', su.last_name) as teacher_name,
                        COUNT(DISTINCT tt.id) as timetable_periods
                    FROM system_users su
                    LEFT JOIN timetables tt ON su.id = tt.teacher_id AND tt.session_id = :session_id
                    WHERE su.role_id = 3
                    AND su.school_id = :school_id
                    GROUP BY su.id
                    HAVING timetable_periods > 0
                    ORDER BY timetable_periods DESC
                    LIMIT 10
                ")->bindValues([
                    ':school_id' => $school_id,
                    ':session_id' => $session_id
                ])->queryAll();
            }
        } catch (\Exception $e) {
            return [];
        }
    }

    /**
     * Get lesson plans progress by class
     */
    private function getLessonProgressByClass($school_id, $session_id)
    {
        try {
            return Yii::$app->db->createCommand(
                "SELECT 
                    c.id as class_id,
                    c.class_name,
                    COUNT(DISTINCT lp.id) as total_lessons,
                    COUNT(DISTINCT CASE WHEN lpr.completion_status = 'completed' THEN lp.id END) as completed_lessons
                FROM classes c
                LEFT JOIN lesson_plans lp ON c.id = lp.class_id AND lp.school_id = :school_id AND lp.session_id = :session_id AND lp.status IN ('approved', 'completed')
                LEFT JOIN lesson_progress lpr ON lp.id = lpr.lesson_plan_id
                WHERE c.school_id = :school_id
                GROUP BY c.id, c.class_name
                HAVING total_lessons > 0
                ORDER BY c.class_name ASC"
            )->bindValues([
                ':school_id' => $school_id,
                ':session_id' => $session_id
            ])->queryAll() ?: [];
        } catch (\Exception $e) {
            return [];
        }
    }

    /**
     * Get lesson plans statistics
     */
    private function getLessonPlansStats($school_id, $session_id)
    {
        try {
            $stats = [
                'classes_with_lesson_plans' => 0,
                'pending_approvals' => 0,
                'overall_progress' => 0
            ];

            // Classes with lesson plans
            $stats['classes_with_lesson_plans'] = (int) Yii::$app->db->createCommand(
                "SELECT COUNT(DISTINCT class_id) FROM lesson_plans 
                 WHERE school_id = :school_id AND session_id = :session_id"
            )->bindValues([
                ':school_id' => $school_id,
                ':session_id' => $session_id
            ])->queryScalar() ?: 0;

            // Pending approvals
            $stats['pending_approvals'] = (int) Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM lesson_plans 
                 WHERE school_id = :school_id AND session_id = :session_id AND status = 'pending'"
            )->bindValues([
                ':school_id' => $school_id,
                ':session_id' => $session_id
            ])->queryScalar() ?: 0;

            // Overall progress - Calculate based on completed lessons vs total approved lessons
            $totalApprovedLessons = (int) Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM lesson_plans 
                 WHERE school_id = :school_id AND session_id = :session_id 
                 AND status IN ('approved', 'completed')"
            )->bindValues([
                ':school_id' => $school_id,
                ':session_id' => $session_id
            ])->queryScalar() ?: 0;

            $completedLessons = (int) Yii::$app->db->createCommand(
                "SELECT COUNT(DISTINCT lp.id) FROM lesson_plans lp
                 INNER JOIN lesson_progress lpr ON lp.id = lpr.lesson_plan_id
                 WHERE lp.school_id = :school_id AND lp.session_id = :session_id 
                 AND lpr.completion_status = 'completed'"
            )->bindValues([
                ':school_id' => $school_id,
                ':session_id' => $session_id
            ])->queryScalar() ?: 0;

            if ($totalApprovedLessons > 0) {
                $stats['overall_progress'] = round(($completedLessons / $totalApprovedLessons) * 100, 1);
            } else {
                $stats['overall_progress'] = 0;
            }

            return $stats;
        } catch (\Exception $e) {
            return [
                'classes_with_lesson_plans' => 0,
                'pending_approvals' => 0,
                'overall_progress' => 0
            ];
        }
    }

    /**
     * Check if a specific dashboard stat is visible for current user's role
     */
    public function checkDashboardPermission($statType)
    {
        $roleId = Yii::$app->session->get('user_array')['role_id'] ?? 0;

        // SuperAdmin always sees everything
        if ($roleId == 1) {
            return true;
        }

        try {
            $permission = Yii::$app->db->createCommand(
                "SELECT is_visible FROM dashboard_permissions 
                 WHERE role_id = :role_id AND stat_type = :stat_type
                 LIMIT 1"
            )->bindValues([
                ':role_id' => $roleId,
                ':stat_type' => $statType
            ])->queryScalar();

            // If no permission record exists, default to visible
            return $permission !== false ? (bool)$permission : true;
        } catch (\Exception $e) {
            // If table doesn't exist, default to visible
            return true;
        }
    }
}