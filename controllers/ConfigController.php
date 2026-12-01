<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\ContactForm;
use yii\web\UploadedFile; // Import UploadedFile class


class ConfigController extends Controller
{
    public $school_id;

    public function init()
    {
        parent::init();
        $school_id = Yii::$app->Component->School_id();
        $this->school_id = $school_id;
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
            'toast' => [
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
        if (Yii::$app->session->has('user_array') == NULL)
            $this->redirect(['site/index']);
        else {
            $this->enableCsrfValidation = false;
            return parent::beforeAction($action);
        }
    }
    public function actionIndex()
    {
        $permissions = Yii::$app->Component->CheckPermissions(15)[0];

        if ($permissions['can_view'] == '0') {
            Yii::$app->session->setFlash('toast', 'You do not have Permission for this action');
            return $this->redirect(['site/index']);
        }

        $selected = $_REQUEST['flag'] ?? null;
        $schools = Yii::$app->db->createCommand('SELECT * FROM school')->queryAll();
        $session = Yii::$app->Component->Session();
        $roles = Yii::$app->Component->Roles();
        $role = Yii::$app->Component->CheckRole();

        $moduleList = [];
        if ($role == 4) {
            $moduleList = Yii::$app->Permissions->getTopbar();
        } else {
            $moduleList = Yii::$app->Permissions->getMenus();
        }

        // Get current school_id
        $current_school_id = $this->school_id;

        // Filter system settings by role and school_id
        // Show settings where school_id is NULL (global) OR matches current school
        $system_settings = Yii::$app->db->createCommand("
                SELECT sp.*, ss.name, ss.icon, ss.description, ss.href, ss.view
                FROM setting_permissions sp
                LEFT JOIN system_settings ss ON sp.setting_id = ss.id
                WHERE ss.active = 1 
                AND sp.role_id = :role_id 
                AND sp.can_view = 1
                AND (sp.school_id = :school_id)
            ")->bindValue(':role_id', $role)
            ->bindValue(':school_id', $current_school_id)
            ->queryAll();

        if (count($system_settings) > 0) {
            if (!$selected) {
                $selected = $system_settings[0]['href'];
            }


            return $this->render('index', [
                'menus' => $system_settings,
                'schools' => $schools,
                'session' => $session,
                'roles' => $roles,
                'modules' => $moduleList,
                'selected' => $selected,
            ]);
        }


        return $this->render('index', [
            'menus' => [],
            'schools' => $schools,
            'session' => $session,
            'roles' => $roles,
            'selected' => $selected
        ]);
    }
    public function actionGeneratelogins()
    {
        try {
            Yii::info('actionGeneratelogins called');

            // Check if user is Super Admin
            $current_user_role = Yii::$app->session->get('user_array')['role_id'] ?? null;
            Yii::info('Current user role: ' . $current_user_role);

            if ($current_user_role != 1) {
                Yii::$app->session->setFlash('error', 'Unauthorized access. Only Super Admin can generate logins.');
                return $this->redirect(['config/index']);
            }

            $transaction = Yii::$app->db->beginTransaction();
            $teachers_created = 0;
            $students_created = 0;
            $errors = [];

            Yii::info('Starting to fetch teachers and students without logins');

            // Get all teachers (staff) without system_users login
            $teachers = Yii::$app->db->createCommand("
                SELECT 
                    s.staff_id,
                    s.first_name,
                    s.last_name,
                    s.email,
                    s.phone,
                    s.dob,
                    s.gender,
                    s.role_id
                FROM staff s
                LEFT JOIN system_users su ON s.staff_id = su.referance 
                    AND su.role_id = s.role_id 
                    AND su.school_id = :school_id
                WHERE s.school_id = :school_id
                AND s.email IS NOT NULL
                AND s.email != ''
                AND su.id IS NULL
            ")->bindValue(':school_id', $this->school_id)->queryAll();

            Yii::info('Teachers found: ' . count($teachers));

            // Create logins for teachers
            foreach ($teachers as $teacher) {
                try {
                    Yii::$app->db->createCommand()->insert('system_users', [
                        'username' => $teacher['email'],
                        'password' => $teacher['email'],
                        'email' => $teacher['email'],
                        'first_name' => $teacher['first_name'],
                        'last_name' => $teacher['last_name'],
                        'phone' => $teacher['phone'],
                        'role_id' => $teacher['role_id'],
                        'referance' => $teacher['staff_id'],
                        'profile_picture' => 'assets/images/avatars/default-profile.jpg',
                        'date_of_birth' => $teacher['dob'],
                        'gender' => $teacher['gender'],
                        'school_id' => $this->school_id,
                        'created_at' => date('Y-m-d H:i:s')
                    ])->execute();
                    $teachers_created++;
                } catch (\Exception $e) {
                    $errors[] = "Teacher {$teacher['first_name']} {$teacher['last_name']}: " . $e->getMessage();
                }
            }

            // Get all students without system_users login
            $students = Yii::$app->db->createCommand("
                SELECT 
                    s.student_id,
                    s.first_name,
                    s.last_name,
                    s.email,
                    s.mobile_number,
                    s.dob,
                    s.gender
                FROM students s
                LEFT JOIN system_users su ON s.student_id = su.referance 
                    AND su.role_id = 4 
                    AND su.school_id = :school_id
                WHERE s.school_id = :school_id
                AND s.email IS NOT NULL
                AND s.email != ''
                AND su.id IS NULL
            ")->bindValue(':school_id', $this->school_id)->queryAll();

            Yii::info('Students found: ' . count($students));

            // Create logins for students
            foreach ($students as $student) {
                try {
                    Yii::$app->db->createCommand()->insert('system_users', [
                        'username' => $student['email'],
                        'password' => $student['email'],
                        'email' => $student['email'],
                        'first_name' => $student['first_name'],
                        'last_name' => $student['last_name'],
                        'phone' => $student['mobile_number'],
                        'role_id' => 4, // Student role
                        'referance' => $student['student_id'],
                        'profile_picture' => 'assets/images/avatars/default-profile.jpg',
                        'date_of_birth' => $student['dob'],
                        'gender' => $student['gender'],
                        'school_id' => $this->school_id,
                        'created_at' => date('Y-m-d H:i:s')
                    ])->execute();
                    $students_created++;
                } catch (\Exception $e) {
                    $errors[] = "Student {$student['first_name']} {$student['last_name']}: " . $e->getMessage();
                }
            }

            $transaction->commit();

            Yii::info("Logins created - Teachers: {$teachers_created}, Students: {$students_created}");

            // Build success message
            if ($teachers_created == 0 && $students_created == 0) {
                $successMsg = 'No new logins to create. All teachers and students already have system access.';
            } else {
                $successMsg = "✓ Logins generated successfully! Teachers: {$teachers_created}, Students: {$students_created}";
                if (!empty($errors)) {
                    $errorCount = count($errors);
                    $successMsg .= " | {$errorCount} error(s) occurred.";
                }

                // Log activity
                Yii::$app->Component->Activitylog(
                    'Generated system logins for teachers and students',
                    'create',
                    null,
                    'configuration',
                    [
                        'teachers_created' => $teachers_created,
                        'students_created' => $students_created,
                        'total_created' => $teachers_created + $students_created,
                        'errors_count' => count($errors)
                    ]
                );
            }

            Yii::$app->session->setFlash('success', $successMsg);

            // Log errors if any
            if (!empty($errors)) {
                Yii::warning('Generate Logins - Partial errors: ' . implode('; ', $errors));
            }

            return $this->redirect(['config/index']);
        } catch (\Exception $e) {
            if (isset($transaction)) {
                $transaction->rollBack();
            }
            Yii::error('Generate Logins Error: ' . $e->getMessage());
            Yii::$app->session->setFlash('error', 'Failed to generate logins: ' . $e->getMessage());
            return $this->redirect(['config/index']);
        }
    }

    public function actionProfile()
    {

        $where = " AND system_users.id = " . Yii::$app->session->get('user_array')['id'];
        $config = Yii::$app->db->createCommand(
            "SELECT system_users.*, roles.name as role_name, roles.id as role_id FROM `system_users`
                    LEFT JOIN roles on system_users.role_id=roles.id
                    WHERE 1=1 $where"
        )->queryOne();
        return $this->render('user_profile', [
            'user' => $config,

        ]);
    }
    public function actionUpdate()
    {
        $userId = Yii::$app->session->get('user_array')['id'];
        $where = " AND id = :userId";
        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();

            if (isset($_FILES['profile_file']) && $_FILES['profile_file']['error'] === UPLOAD_ERR_OK) {
                $file = $_FILES['profile_file'];

                // File details
                $fileName = $file['name'];
                $fileTmpPath = $file['tmp_name'];
                $fileSize = $file['size'];
                $fileType = $file['type'];

                // Validate file type
                $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
                if (!in_array(strtolower($fileType), $allowedTypes)) {
                    return json_encode([
                        'toast' => false,
                        'message' => 'Invalid file type. Only JPG, PNG, GIF, and WEBP images are allowed.'
                    ]);
                }

                // Get file extension
                $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

                // Create upload directory if it doesn't exist
                $uploadDir = Yii::getAlias('@webroot/documents/students/profiles/');
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }

                // Generate unique filename
                $newFileName = 'profile_' . $userId . '_' . time() . '_' . uniqid() . '.' . $fileExtension;
                $destination = $uploadDir . $newFileName;

                // Get old profile picture to delete
                $oldPicture = Yii::$app->db->createCommand("SELECT profile_picture FROM system_users WHERE id = :userId")
                    ->bindValue(':userId', $userId)
                    ->queryScalar();

                // Move uploaded file
                if (move_uploaded_file($fileTmpPath, $destination)) {
                    // Optimize image if it's too large (optional)
                    $this->optimizeImage($destination, $fileType, $fileSize);

                    // Delete old profile picture if exists
                    if ($oldPicture && $oldPicture !== 'assets/images/avatars/profile-pic.jpg') {
                        $oldPicturePath = Yii::getAlias('@webroot/' . $oldPicture);
                        if (file_exists($oldPicturePath)) {
                            @unlink($oldPicturePath);
                        }
                    }

                    // Update database
                    $updateCommand = Yii::$app->db->createCommand()->update('system_users', [
                        'profile_picture' => 'documents/students/profiles/' . $newFileName
                    ], 'id = :userId', [':userId' => $userId]);

                    if ($updateCommand->execute()) {
                        // Update session
                        $session = Yii::$app->session->get('user_array');
                        $session['profile_picture'] = 'documents/students/profiles/' . $newFileName;
                        Yii::$app->session->set('user_array', $session);

                        // Log activity
                        Yii::$app->Component->Activitylog(
                            'Updated profile picture',
                            'update',
                            $userId,
                            'configuration',
                            ['file_name' => $newFileName, 'file_size_kb' => number_format($fileSize / 1024, 2)]
                        );

                        return json_encode([
                            'toast' => true,
                            'message' => 'Profile picture uploaded successfully!',
                            'fileDetails' => [
                                'name' => $fileName,
                                'type' => $fileType,
                                'size' => number_format($fileSize / 1024, 2) . ' KB',
                                'stored_as' => $newFileName,
                            ]
                        ]);
                    } else {
                        return json_encode(['toast' => false, 'message' => 'Failed to update profile picture in database.']);
                    }
                } else {
                    $error = error_get_last();
                    return json_encode([
                        'toast' => false,
                        'message' => 'Failed to upload file. ' . ($error ? $error['message'] : 'Unknown error')
                    ]);
                }
            }

            $updateData = [];
            // Never accept role_id, school_id, status and similar columns from the browser.
            $editable = [
                'first_name', 'last_name', 'username', 'password', 'email', 'phone', 'address', 'country', 'city',
                'date_of_birth', 'gender', 'whatsapp', 'facebook', 'pinterest', 'instagram', 'about',
            ];
            foreach ($postData as $key => $value) {
                if (in_array($key, $editable, true)) {
                    $updateData[$key] = $value;
                }
            }

            if (!$updateData) {
                return json_encode(['toast' => false, 'message' => 'Nothing to update.']);
            }

            $updateCommand = Yii::$app->db->createCommand()->update('system_users', $updateData, 'id = :userId', [':userId' => $userId]);

            if ($updateCommand->execute()) {
                // Log activity
                Yii::$app->Component->Activitylog(
                    'Updated profile information',
                    'update',
                    $userId,
                    'configuration',
                    ['fields_updated' => array_keys($updateData)]
                );

                return json_encode(['toast' => true, 'message' => 'Profile updated successfully.']);
            } else {
                return json_encode(['toast' => false, 'message' => 'Failed to update profile.']);
            }
        }
        $config = Yii::$app->db->createCommand("SELECT * FROM `system_users` WHERE 1=1 $where")
            ->bindValue(':userId', $userId)
            ->queryOne();

        return $this->render('user_profile', [
            'user' => $config,
        ]);
    }
    public function actionSchool()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        if (Yii::$app->request->isPost) {
            try {
                // Retrieve POST data
                $school_id = Yii::$app->request->post('school_id');
                $school_name = Yii::$app->request->post('school_name');
                $email = Yii::$app->request->post('email');
                $phone = Yii::$app->request->post('phone');
                $address = Yii::$app->request->post('address');
                $url = Yii::$app->request->post('url');
                $date = Yii::$app->request->post('date');
                $head = Yii::$app->request->post('head');
                $type = Yii::$app->request->post('type');
                $students = Yii::$app->request->post('students');
                $accreditation = Yii::$app->request->post('accreditation');
                $motto = Yii::$app->request->post('motto');
                $navbar_color = Yii::$app->request->post('navbar_color', '#0f4c29');
                $logoPath = '';

                // Validate required fields
                if (empty($school_name)) {
                    return ['success' => false, 'message' => 'School name is required.'];
                }
                if (empty($email)) {
                    return ['success' => false, 'message' => 'Email is required.'];
                }
                if (empty($phone)) {
                    return ['success' => false, 'message' => 'Phone is required.'];
                }

                // Handle logo upload
                $logoFile = UploadedFile::getInstanceByName('logo');
                if (!$logoFile) {
                    // Try getting from logo_file field (from SweetAlert modal)
                    $logoFile = UploadedFile::getInstanceByName('logo_file');
                }

                if ($logoFile && !$logoFile->getHasError()) {
                    // Create directory if it doesn't exist
                    $uploadDir = Yii::getAlias('@webroot/images/school/');
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }

                    // Generate unique filename to avoid conflicts
                    $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $school_name) . '.' . $logoFile->extension;
                    $logoPath = 'images/school/' . $fileName;

                    // Save the file
                    $logoFile->saveAs($logoPath);
                }

                // Check if school_id is provided
                if ($school_id) {
                    // Prepare SQL statement to update the existing record
                    $sql = "UPDATE school SET
                school_name = :school_name,
                email = :email,
                phone = :phone,
                address = :address,
                url = :url,
                date_of_establishment = :date_of_establishment,
                principal_name = :principal_name,
                school_type = :school_type,
                number_of_students = :number_of_students,
                accreditation = :accreditation,
                motto = :motto,
                navbar_color = :navbar_color" .
                        ($logoPath ? ", logo = :logo" : "") . // Include logo if provided
                        " WHERE school_id = :school_id";
                } else {
                    // Prepare SQL statement to insert new record
                    $sql = "INSERT INTO school (school_name, email, phone, address, url, date_of_establishment, principal_name, school_type, number_of_students, accreditation, motto, navbar_color" .
                        ($logoPath ? ", logo" : "") . ") 
                VALUES (:school_name, :email, :phone, :address, :url, :date_of_establishment, :principal_name, :school_type, :number_of_students, :accreditation, :motto, :navbar_color" .
                        ($logoPath ? ", :logo" : "") . ")";
                }

                // Execute the SQL statement using Yii's command builder
                $command = Yii::$app->db->createCommand($sql);
                $command->bindValue(':school_name', $school_name);
                $command->bindValue(':email', $email);
                $command->bindValue(':phone', $phone);
                $command->bindValue(':address', $address);
                $command->bindValue(':url', $url);
                $command->bindValue(':date_of_establishment', $date);
                $command->bindValue(':principal_name', $head);
                $command->bindValue(':school_type', $type);
                $command->bindValue(':number_of_students', $students);
                $command->bindValue(':accreditation', $accreditation);
                $command->bindValue(':motto', $motto);
                $command->bindValue(':navbar_color', $navbar_color);

                if ($logoPath) {
                    $command->bindValue(':logo', $logoPath);
                }
                if ($school_id) {
                    $command->bindValue(':school_id', $school_id);
                }

                $command->execute();

                // Log activity
                $action = $school_id ? 'update' : 'create';
                $description = $school_id ? 'Updated school information: ' . $school_name : 'Created new school: ' . $school_name;
                Yii::$app->Component->Activitylog(
                    $description,
                    $action,
                    $school_id ?: Yii::$app->db->getLastInsertID(),
                    'configuration',
                    [
                        'school_name' => $school_name,
                        'email' => $email,
                        'phone' => $phone,
                        'navbar_color' => $navbar_color,
                        'logo_uploaded' => !empty($logoPath)
                    ]
                );

                return [
                    'success' => true,
                    'message' => $school_id ? 'School updated successfully.' : 'School created successfully.',
                    'logo_path' => $logoPath ?: null
                ];
            } catch (\Exception $e) {
                Yii::error('School action error: ' . $e->getMessage());
                return [
                    'success' => false,
                    'message' => 'Error: ' . $e->getMessage()
                ];
            }
        }

        return ['success' => false, 'message' => 'Invalid request'];
    }
    public function actionRole()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        if (Yii::$app->request->isPost) {
            try {
                // Collect the data from the form
                $role = Yii::$app->request->post();

                // Check if we have an ID for updating existing settings
                $id = Yii::$app->request->post('role_id');

                // Validate required fields
                if (empty($role['role_name'])) {
                    return ['success' => false, 'message' => 'Role name is required.'];
                }

                // Prepare the SQL statements
                if ($id) {
                    // Update existing settings
                    $sql = "UPDATE roles SET
                            name = :name,
                            description = :description,
                            active = :active
                        WHERE id = :id";

                    $params = [
                        ':name' => $role['role_name'],
                        ':description' => $role['role_description'] ?? '',
                        ':active' => isset($role['role_view1']) ? 1 : 0,  // Handles checkbox value
                        ':id' => $id,
                    ];

                    $command = Yii::$app->db->createCommand($sql);
                    $command->bindValues($params);

                    if ($command->execute()) {
                        // Log activity
                        Yii::$app->Component->Activitylog(
                            'Updated role: ' . $role['role_name'],
                            'update',
                            $id,
                            'configuration',
                            ['role_name' => $role['role_name'], 'active' => isset($role['role_view1']) ? 'Yes' : 'No']
                        );

                        return ['success' => true, 'message' => 'Role updated successfully.'];
                    } else {
                        return ['success' => false, 'message' => 'Failed to update role.'];
                    }
                } else {
                    // Insert the new role
                    $sql = "INSERT INTO roles (name, description) VALUES (:name, :description)";
                    $params = [
                        ':name' => $role['role_name'],
                        ':description' => $role['role_description'] ?? '',
                    ];
                    $command = Yii::$app->db->createCommand($sql);
                    $command->bindValues($params);

                    if ($command->execute()) {
                        // Get the last inserted role ID
                        $roleId = Yii::$app->db->getLastInsertID();

                        // Insert default permissions (all false)
                        $sqlPermissions = "INSERT INTO permissions (module_id, feature_id, role_id, can_view, can_add, can_edit, can_delete, created_at)
                        SELECT 
                            mf.module_id, 
                            mf.id AS feature_id, 
                            :role_id,     -- Use the new role's ID
                            0 AS can_view,  -- Set all permissions to false (0)
                            0 AS can_add,
                            0 AS can_edit,
                            0 AS can_delete,
                            NOW() AS created_at
                        FROM modules_features mf";

                        // Bind the role ID to the query
                        $paramsPermissions = [
                            ':role_id' => $roleId,
                        ];

                        // Execute the permissions query
                        $commandPermissions = Yii::$app->db->createCommand($sqlPermissions);
                        $commandPermissions->bindValues($paramsPermissions);

                        if ($commandPermissions->execute()) {
                            // Log activity
                            Yii::$app->Component->Activitylog(
                                'Created new role: ' . $role['role_name'],
                                'create',
                                $roleId,
                                'configuration',
                                ['role_name' => $role['role_name'], 'description' => $role['role_description'] ?? '']
                            );

                            return ['success' => true, 'message' => 'Role created successfully, and default permissions set.'];
                        } else {
                            return ['success' => false, 'message' => 'Role created but failed to set default permissions.'];
                        }
                    } else {
                        return ['success' => false, 'message' => 'Failed to save role.'];
                    }
                }
            } catch (\Exception $e) {
                Yii::error('Role action error: ' . $e->getMessage());
                return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
            }
        }

        return ['success' => false, 'message' => 'Invalid request'];
    }

    public function actionSession()
    {
        // Handle GET request - render the view
        if (Yii::$app->request->isGet) {
            $sessionData = Yii::$app->Component->Session();
            $session = array_values($sessionData);


            $permissions = Yii::$app->Component->CheckPermissions(128)[0];

            if ($permissions['can_view'] == '0') {
                Yii::$app->session->setFlash('toast', 'You do not have Permission for this action');
                return $this->redirect(['site/index']);
            }


            // Check if user has view permission
            if ($permissions['can_view'] == 0) {
                Yii::$app->session->setFlash('toast', 'You do not have Permission for this action');
                return $this->redirect(['config/index']);
            }

            return $this->render('session', [
                'session' => $session,
                'permissions' => $permissions
            ]);
        }

        // Handle POST request - create/update session
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        if (Yii::$app->request->isPost) {
            try {
                $session = Yii::$app->request->post();
                $session_id = Yii::$app->request->post('session_id');
                $school_id = $this->school_id;

                // Validate required fields
                if (empty($session['session_name'])) {
                    return ['success' => false, 'message' => 'Session name is required.'];
                }
                if (empty($session['date'])) {
                    return ['success' => false, 'message' => 'Start date is required.'];
                }
                if (empty($session['icon'])) {
                    return ['success' => false, 'message' => 'Icon is required.'];
                }

                // Prepare data
                $sessionData = [
                    'session_name' => $session['session_name'],
                    'icon' => $session['icon'],
                    'date' => $session['date'],
                    'end_date' => $session['end_date'] ?? null,
                    'is_active' => isset($session['active']) ? 1 : 0,
                    'view_permission' => isset($session['view']) ? 1 : 0,
                    'edit_permission' => isset($session['edit']) ? 1 : 0,
                    'update_permission' => isset($session['update']) ? 1 : 0,
                    'delete_permission' => isset($session['delete']) ? 1 : 0,
                    'school_id' => $school_id
                ];

                if ($session_id) {
                    // Update existing session
                    $command = Yii::$app->db->createCommand()
                        ->update('session', $sessionData, 'session_id = :id', [':id' => $session_id]);

                    if ($command->execute()) {
                        // Log activity
                        Yii::$app->Component->Activitylog(
                            'Updated session: ' . $session['session_name'],
                            'update',
                            $session_id,
                            'configuration',
                            ['session_name' => $session['session_name'], 'is_active' => $sessionData['is_active']]
                        );

                        return ['success' => true, 'message' => 'Session updated successfully.'];
                    } else {
                        return ['success' => false, 'message' => 'Failed to update session.'];
                    }
                } else {
                    // Insert new session
                    $command = Yii::$app->db->createCommand()
                        ->insert('session', $sessionData);

                    if ($command->execute()) {
                        $newSessionId = Yii::$app->db->getLastInsertID();

                        // Log activity
                        Yii::$app->Component->Activitylog(
                            'Created new session: ' . $session['session_name'],
                            'create',
                            $newSessionId,
                            'configuration',
                            ['session_name' => $session['session_name'], 'is_active' => $sessionData['is_active']]
                        );

                        return ['success' => true, 'message' => 'Session created successfully.'];
                    } else {
                        return ['success' => false, 'message' => 'Failed to create session.'];
                    }
                }
            } catch (\Exception $e) {
                Yii::error('Session action error: ' . $e->getMessage());
                return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
            }
        }

        return ['success' => false, 'message' => 'Invalid request'];
    }

    public function actionSystemSetting()
    {
        $role_id = Yii::$app->Component->CheckRole();


        if ($role_id != 1) {
            Yii::$app->session->setFlash('toast', 'You do not have permissions');
            return $this->redirect(['site/index']);
        }
    }
    public function actionSortmodule()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        if (Yii::$app->request->isPost) {
            $orderData = Yii::$app->request->post('order');
            // echo json_encode($orderData);
            // exit;

            if (!empty($orderData) && is_array($orderData)) {
                $db = Yii::$app->db;
                foreach ($orderData as $index => $item) {
                    if (isset($item['id'])) {
                        $db->createCommand()
                            ->update('modules', ['order_by' => $index + 1], ['id' => $item['id']])
                            ->execute();
                    }
                }
                return ['status' => 'success', 'message' => 'Module order updated successfully.'];
            }
        }

        return ['status' => 'error', 'message' => 'Invalid request.'];
    }
    public function actionSelectschool()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        if (Yii::$app->request->isPost) {
            try {
                $school_id = Yii::$app->request->post('school_id');
                $user_id = Yii::$app->session->get('user_array')['id'];

                if (empty($school_id) || empty($user_id)) {
                    return ['success' => false, 'message' => 'School ID and User ID are required.'];
                }

                // Update session
                Yii::$app->session->set('school_id', $school_id);

                // Update database
                $sql = "UPDATE system_users SET school_id = :school_id WHERE id = :id";
                $command = Yii::$app->db->createCommand($sql);
                $command->bindValue(':school_id', $school_id);
                $command->bindValue(':id', $user_id);

                if ($command->execute()) {
                    // Update session user_array with new school_id
                    $user_array = Yii::$app->session->get('user_array');
                    $user_array['school_id'] = $school_id;
                    Yii::$app->session->set('user_array', $user_array);

                    // Get school name for response
                    $school = Yii::$app->db->createCommand("SELECT school_name FROM school WHERE school_id = :id")
                        ->bindValue(':id', $school_id)
                        ->queryOne();

                    // Log activity
                    Yii::$app->Component->Activitylog(
                        'Selected school: ' . ($school['school_name'] ?? ''),
                        'update',
                        $user_id,
                        'configuration',
                        ['school_id' => $school_id]
                    );

                    return [
                        'success' => true,
                        'message' => 'School selected successfully.',
                        'school_name' => $school['school_name'] ?? ''
                    ];
                } else {
                    return ['success' => false, 'message' => 'Failed to update school.'];
                }
            } catch (\Exception $e) {
                Yii::error('Select school error: ' . $e->getMessage());
                return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
            }
        }

        return ['success' => false, 'message' => 'Invalid request'];
    }

    public function actionChangeschool()
    {
        $permissions = Yii::$app->Component->CheckSettingPermissions(9);
        if ($permissions['can_view'] == '0' && $permissions['can_edit'] == '0') {
            return $this->redirect(['site/index']);
        }


        if (Yii::$app->request->isPost) {
            $school_id = Yii::$app->request->post('school');
            $user_id = Yii::$app->session->get('user_array')['id'];
            if (!empty($school_id) && !empty($user_id)) {
                Yii::$app->session->set('school_id', $school_id);
                $sql = "UPDATE system_users SET
                            school_id = :school_id
                        WHERE id = :id";

                $params = [
                    ':school_id' => $school_id,
                    ':id' => $user_id,
                ];
                $command = Yii::$app->db->createCommand($sql);
                $command->bindValues($params);
                if ($command->execute()) {
                    // Update session user_array with new school_id
                    $user_array = Yii::$app->session->get('user_array');
                    $user_array['school_id'] = $school_id;
                    Yii::$app->session->set('user_array', $user_array);

                    // Log activity
                    Yii::$app->Component->Activitylog(
                        'Changed active school',
                        'update',
                        $user_id,
                        'configuration',
                        ['school_id' => $school_id]
                    );

                    Yii::$app->session->setFlash('toast', 'School updated successfully.');
                } else {
                    Yii::$app->session->setFlash('toast', 'Failed to update school.');
                }
            } else {
                Yii::$app->session->setFlash('toast', 'Please select a school.');
            }
        }
        return $this->redirect(['site/index']);
    }


    public function actionCleartables()
    {
        $school_id = $this->school_id;

        $exams = [
            "TRUNCATE `exam_marks`",
            "TRUNCATE `exam_remarks`",
            "TRUNCATE `exam_student`",
            "TRUNCATE `exam_subjects`",
            "TRUNCATE `exam`",
        ];
    }

    // ============ CLASSES CRUD OPERATIONS ============

    public function actionClasses()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        if (Yii::$app->request->isPost) {
            $class_id = Yii::$app->request->post('class_id');
            $class_name = Yii::$app->request->post('class_name');
            $total_seats = Yii::$app->request->post('total_seats');
            $assets = Yii::$app->request->post('assets');
            $description = Yii::$app->request->post('description');
            $school_id = $this->school_id;

            try {
                if ($class_id) {
                    // Update existing class
                    $sql = "UPDATE classes SET 
                            class_name = :class_name,
                            total_seats = :total_seats,
                            assets = :assets,
                            description = :description,
                            school_id = :school_id
                            WHERE id = :class_id";

                    $command = Yii::$app->db->createCommand($sql);
                    $command->bindValue(':class_id', $class_id);
                } else {
                    // Insert new class
                    $sql = "INSERT INTO classes (class_name, total_seats, assets, description, school_id) 
                            VALUES (:class_name, :total_seats, :assets, :description, :school_id)";

                    $command = Yii::$app->db->createCommand($sql);
                }

                $command->bindValue(':class_name', $class_name);
                $command->bindValue(':total_seats', $total_seats);
                $command->bindValue(':assets', $assets);
                $command->bindValue(':description', $description);
                $command->bindValue(':school_id', $school_id);

                if ($command->execute()) {
                    // Log activity
                    $action = $class_id ? 'update' : 'create';
                    $description = $class_id ? 'Updated class: ' . $class_name : 'Created new class: ' . $class_name;
                    $recordId = $class_id ? $class_id : Yii::$app->db->getLastInsertID();

                    Yii::$app->Component->Activitylog(
                        $description,
                        $action,
                        $recordId,
                        'configuration',
                        ['class_name' => $class_name, 'total_seats' => $total_seats]
                    );

                    return ['success' => true, 'message' => 'Class saved successfully'];
                }
            } catch (\Exception $e) {
                return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
            }
        }

        return ['success' => false, 'message' => 'Invalid request'];
    }

    public function actionDeleteclass()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        if (Yii::$app->request->isPost) {
            $class_id = Yii::$app->request->post('id');

            try {
                // Get class name before deletion
                $className = Yii::$app->db->createCommand("SELECT class_name FROM classes WHERE id = :id")
                    ->bindValue(':id', $class_id)
                    ->queryScalar();

                $command = Yii::$app->db->createCommand()
                    ->delete('classes', ['id' => $class_id])
                    ->execute();

                if ($command) {
                    // Log activity
                    Yii::$app->Component->Activitylog(
                        'Deleted class: ' . $className,
                        'delete',
                        $class_id,
                        'configuration',
                        ['class_name' => $className]
                    );

                    return ['success' => true, 'message' => 'Class deleted successfully'];
                }
            } catch (\Exception $e) {
                return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
            }
        }

        return ['success' => false, 'message' => 'Invalid request'];
    }

    // ============ SECTIONS CRUD OPERATIONS ============

    public function actionSections()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        if (Yii::$app->request->isPost) {
            $section_id = Yii::$app->request->post('section_id');
            $section_name = Yii::$app->request->post('section_name');
            $description = Yii::$app->request->post('description');
            $school_id = $this->school_id;

            try {
                if ($section_id) {
                    // Update existing section
                    $sql = "UPDATE sections SET 
                            section_name = :section_name,
                            description = :description,
                            school_id = :school_id
                            WHERE id = :section_id";

                    $command = Yii::$app->db->createCommand($sql);
                    $command->bindValue(':section_id', $section_id);
                } else {
                    // Insert new section
                    $sql = "INSERT INTO sections (section_name, description, school_id) 
                            VALUES (:section_name, :description, :school_id)";

                    $command = Yii::$app->db->createCommand($sql);
                }

                $command->bindValue(':section_name', $section_name);
                $command->bindValue(':description', $description);
                $command->bindValue(':school_id', $school_id);

                if ($command->execute()) {
                    // Log activity
                    $action = $section_id ? 'update' : 'create';
                    $desc = $section_id ? 'Updated section: ' . $section_name : 'Created new section: ' . $section_name;
                    $recordId = $section_id ? $section_id : Yii::$app->db->getLastInsertID();

                    Yii::$app->Component->Activitylog(
                        $desc,
                        $action,
                        $recordId,
                        'configuration',
                        ['section_name' => $section_name]
                    );

                    return ['success' => true, 'message' => 'Section saved successfully'];
                }
            } catch (\Exception $e) {
                return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
            }
        }

        return ['success' => false, 'message' => 'Invalid request'];
    }

    public function actionDeletesection()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        if (Yii::$app->request->isPost) {
            $section_id = Yii::$app->request->post('id');

            try {
                // Get section name before deletion
                $sectionName = Yii::$app->db->createCommand("SELECT section_name FROM sections WHERE id = :id")
                    ->bindValue(':id', $section_id)
                    ->queryScalar();

                $command = Yii::$app->db->createCommand()
                    ->delete('sections', ['id' => $section_id])
                    ->execute();

                if ($command) {
                    // Log activity
                    Yii::$app->Component->Activitylog(
                        'Deleted section: ' . $sectionName,
                        'delete',
                        $section_id,
                        'configuration',
                        ['section_name' => $sectionName]
                    );

                    return ['success' => true, 'message' => 'Section deleted successfully'];
                }
            } catch (\Exception $e) {
                return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
            }
        }

        return ['success' => false, 'message' => 'Invalid request'];
    }

    /**
     * Optimize uploaded image to reduce file size while maintaining quality
     * @param string $filePath Path to the image file
     * @param string $fileType MIME type of the image
     * @param int $fileSize Original file size in bytes
     * @return bool Success status
     */
    private function optimizeImage($filePath, $fileType, $fileSize)
    {
        try {
            // Only optimize if file is larger than 500KB
            if ($fileSize < 512000) {
                return true;
            }

            // Get image dimensions
            $imageInfo = getimagesize($filePath);
            if ($imageInfo === false) {
                return false;
            }

            list($width, $height) = $imageInfo;

            // Maximum dimensions for profile pictures
            $maxWidth = 800;
            $maxHeight = 800;

            // Calculate new dimensions maintaining aspect ratio
            $ratio = min($maxWidth / $width, $maxHeight / $height, 1);
            $newWidth = (int)($width * $ratio);
            $newHeight = (int)($height * $ratio);

            // Create image resource based on type
            $sourceImage = null;
            switch (strtolower($fileType)) {
                case 'image/jpeg':
                case 'image/jpg':
                    $sourceImage = @imagecreatefromjpeg($filePath);
                    break;
                case 'image/png':
                    $sourceImage = @imagecreatefrompng($filePath);
                    break;
                case 'image/gif':
                    $sourceImage = @imagecreatefromgif($filePath);
                    break;
                case 'image/webp':
                    $sourceImage = @imagecreatefromwebp($filePath);
                    break;
            }

            if ($sourceImage === false || $sourceImage === null) {
                return false;
            }

            // Only resize if image is larger than max dimensions
            if ($ratio < 1) {
                // Create new image with calculated dimensions
                $newImage = imagecreatetruecolor($newWidth, $newHeight);

                // Preserve transparency for PNG and GIF
                if ($fileType === 'image/png' || $fileType === 'image/gif') {
                    imagealphablending($newImage, false);
                    imagesavealpha($newImage, true);
                    $transparent = imagecolorallocatealpha($newImage, 255, 255, 255, 127);
                    imagefilledrectangle($newImage, 0, 0, $newWidth, $newHeight, $transparent);
                }

                // Resize the image
                imagecopyresampled($newImage, $sourceImage, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

                // Save optimized image
                switch (strtolower($fileType)) {
                    case 'image/jpeg':
                    case 'image/jpg':
                        imagejpeg($newImage, $filePath, 85); // 85% quality
                        break;
                    case 'image/png':
                        imagepng($newImage, $filePath, 8); // Compression level 8
                        break;
                    case 'image/gif':
                        imagegif($newImage, $filePath);
                        break;
                    case 'image/webp':
                        imagewebp($newImage, $filePath, 85); // 85% quality
                        break;
                }

                imagedestroy($newImage);
            }

            imagedestroy($sourceImage);

            // Set file permissions
            @chmod($filePath, 0644);

            return true;
        } catch (\Exception $e) {
            Yii::error('Image optimization failed: ' . $e->getMessage());
            return false;
        }
    }

    // ============ API INTEGRATIONS MANAGEMENT ============

    /**
     * Save API settings
     */
    public function actionSaveapisettings()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (Yii::$app->request->isPost) {
            try {
                $apiSettings = [
                    // Payment Gateways
                    'stripe_enabled' => Yii::$app->request->post('stripe_enabled') ? 1 : 0,
                    'stripe_publishable_key' => Yii::$app->request->post('stripe_publishable_key', ''),
                    'stripe_secret_key' => Yii::$app->request->post('stripe_secret_key', ''),
                    'stripe_webhook_secret' => Yii::$app->request->post('stripe_webhook_secret', ''),
                    'stripe_mode' => Yii::$app->request->post('stripe_mode', 'test'),

                    'easypaisa_enabled' => Yii::$app->request->post('easypaisa_enabled') ? 1 : 0,
                    'easypaisa_store_id' => Yii::$app->request->post('easypaisa_store_id', ''),
                    'easypaisa_api_key' => Yii::$app->request->post('easypaisa_api_key', ''),
                    'easypaisa_merchant_id' => Yii::$app->request->post('easypaisa_merchant_id', ''),
                    'easypaisa_hash_key' => Yii::$app->request->post('easypaisa_hash_key', ''),

                    'jazzcash_enabled' => Yii::$app->request->post('jazzcash_enabled') ? 1 : 0,
                    'jazzcash_merchant_id' => Yii::$app->request->post('jazzcash_merchant_id', ''),
                    'jazzcash_password' => Yii::$app->request->post('jazzcash_password', ''),
                    'jazzcash_integrity_salt' => Yii::$app->request->post('jazzcash_integrity_salt', ''),
                    'jazzcash_return_url' => Yii::$app->request->post('jazzcash_return_url', ''),

                    'meezan_enabled' => Yii::$app->request->post('meezan_enabled') ? 1 : 0,
                    'meezan_merchant_account' => Yii::$app->request->post('meezan_merchant_account', ''),
                    'meezan_merchant_key' => Yii::$app->request->post('meezan_merchant_key', ''),
                    'meezan_api_endpoint' => Yii::$app->request->post('meezan_api_endpoint', ''),
                    'meezan_callback_url' => Yii::$app->request->post('meezan_callback_url', ''),

                    // Communication APIs
                    'whatsapp_enabled' => Yii::$app->request->post('whatsapp_enabled') ? 1 : 0,
                    'whatsapp_api_url' => Yii::$app->request->post('whatsapp_api_url', ''),
                    'whatsapp_api_key' => Yii::$app->request->post('whatsapp_api_key', ''),
                    'whatsapp_phone_id' => Yii::$app->request->post('whatsapp_phone_id', ''),
                    'whatsapp_business_id' => Yii::$app->request->post('whatsapp_business_id', ''),
                    'whatsapp_webhook_token' => Yii::$app->request->post('whatsapp_webhook_token', ''),

                    'email_enabled' => Yii::$app->request->post('email_enabled') ? 1 : 0,
                    'email_provider' => Yii::$app->request->post('email_provider', 'smtp'),
                    'email_from' => Yii::$app->request->post('email_from', ''),
                    'email_smtp_host' => Yii::$app->request->post('email_smtp_host', ''),
                    'email_smtp_port' => Yii::$app->request->post('email_smtp_port', '587'),
                    'email_smtp_username' => Yii::$app->request->post('email_smtp_username', ''),
                    'email_smtp_password' => Yii::$app->request->post('email_smtp_password', ''),
                    'email_encryption' => Yii::$app->request->post('email_encryption', 'tls'),
                    'email_from_name' => Yii::$app->request->post('email_from_name', ''),

                    'sms_enabled' => Yii::$app->request->post('sms_enabled') ? 1 : 0,
                    'sms_provider' => Yii::$app->request->post('sms_provider', 'twilio'),
                    'sms_from' => Yii::$app->request->post('sms_from', ''),
                    'sms_account_sid' => Yii::$app->request->post('sms_account_sid', ''),
                    'sms_auth_token' => Yii::$app->request->post('sms_auth_token', ''),
                    'sms_api_endpoint' => Yii::$app->request->post('sms_api_endpoint', ''),
                ];

                $settingsJson = json_encode($apiSettings);

                // Check if settings exist
                $exists = Yii::$app->db->createCommand("SELECT id FROM api_settings LIMIT 1")->queryScalar();

                if ($exists) {
                    Yii::$app->db->createCommand()->update('api_settings', [
                        'settings_data' => $settingsJson,
                        'updated_at' => date('Y-m-d H:i:s')
                    ], ['id' => 1])->execute();

                    $action = 'update';
                    $description = 'Updated API settings';
                } else {
                    Yii::$app->db->createCommand()->insert('api_settings', [
                        'settings_data' => $settingsJson,
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s')
                    ])->execute();

                    $action = 'create';
                    $description = 'Created API settings';
                }

                // Get list of enabled APIs
                $enabledApis = [];
                foreach ($apiSettings as $key => $value) {
                    if (strpos($key, '_enabled') !== false && $value == 1) {
                        $enabledApis[] = str_replace('_enabled', '', $key);
                    }
                }

                // Log activity
                Yii::$app->Component->Activitylog(
                    $description,
                    $action,
                    1,
                    'configuration',
                    ['enabled_apis' => $enabledApis]
                );

                return ['success' => true, 'message' => 'API settings saved successfully'];
            } catch (\Exception $e) {
                return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
            }
        }

        return ['success' => false, 'message' => 'Invalid request'];
    }

    /**
     * Get API settings
     */
    public function actionGetapisettings()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        try {
            $settings = Yii::$app->db->createCommand("SELECT settings_data FROM api_settings WHERE id = 1")->queryScalar();

            if ($settings) {
                return ['success' => true, 'data' => json_decode($settings, true)];
            }

            return ['success' => true, 'data' => []];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }

    /**
     * Test API connection
     */
    public function actionTestapiconnection()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (Yii::$app->request->isPost) {
            $apiType = Yii::$app->request->post('api_type');

            try {
                $settings = Yii::$app->db->createCommand("SELECT settings_data FROM api_settings WHERE id = 1")->queryScalar();
                $apiSettings = $settings ? json_decode($settings, true) : [];

                switch ($apiType) {
                    case 'whatsapp':
                        return $this->testWhatsApp($apiSettings);
                    case 'stripe':
                        return $this->testStripe($apiSettings);
                    case 'email':
                        return $this->testEmail($apiSettings);
                    case 'sms':
                        return $this->testSms($apiSettings);
                    default:
                        return ['success' => false, 'message' => 'Unknown API type'];
                }
            } catch (\Exception $e) {
                return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
            }
        }

        return ['success' => false, 'message' => 'Invalid request'];
    }

    /**
     * Send WhatsApp message
     */
    public function actionSendwhatsapp()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (Yii::$app->request->isPost) {
            $phone = Yii::$app->request->post('phone');
            $message = Yii::$app->request->post('message');

            try {
                $settings = Yii::$app->db->createCommand("SELECT settings_data FROM api_settings WHERE id = 1")->queryScalar();
                $apiSettings = $settings ? json_decode($settings, true) : [];

                if (empty($apiSettings['whatsapp_enabled'])) {
                    return ['success' => false, 'message' => 'WhatsApp API is not enabled'];
                }

                $apiUrl = $apiSettings['whatsapp_api_url'];
                $apiKey = $apiSettings['whatsapp_api_key'];
                $endpoint = rtrim($apiUrl, '/') . '/api/send';

                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $endpoint);
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
                    'phone' => $phone,
                    'message' => $message,
                    'secret' => $apiKey
                ]));
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

                $response = curl_exec($ch);
                $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                curl_close($ch);

                if ($httpCode === 200) {
                    // Log activity
                    Yii::$app->Component->Activitylog(
                        'Sent WhatsApp message to ' . $phone,
                        'create',
                        null,
                        'configuration',
                        ['phone' => $phone, 'message_preview' => substr($message, 0, 50) . (strlen($message) > 50 ? '...' : '')]
                    );

                    return ['success' => true, 'message' => 'Message sent successfully', 'data' => json_decode($response, true)];
                }

                return ['success' => false, 'message' => 'Failed to send message', 'response' => $response];
            } catch (\Exception $e) {
                return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
            }
        }

        return ['success' => false, 'message' => 'Invalid request'];
    }

    private function testWhatsApp($settings)
    {
        if (empty($settings['whatsapp_enabled'])) {
            return ['success' => false, 'message' => 'WhatsApp API is not enabled'];
        }

        $apiUrl = $settings['whatsapp_api_url'] ?? '';
        $apiKey = $settings['whatsapp_api_key'] ?? '';

        if (empty($apiUrl) || empty($apiKey)) {
            return ['success' => false, 'message' => 'WhatsApp API credentials not configured'];
        }

        $endpoint = "https://api.net.pk/api/get/wa.sent?secret={$apiKey}&limit=1&page=1";

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $endpoint);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 200) {
            return ['success' => true, 'message' => 'WhatsApp API connection successful'];
        }

        return ['success' => false, 'message' => 'WhatsApp API connection failed'];
    }

    private function testStripe($settings)
    {
        if (empty($settings['stripe_enabled'])) {
            return ['success' => false, 'message' => 'Stripe is not enabled'];
        }

        if (empty($settings['stripe_secret_key'])) {
            return ['success' => false, 'message' => 'Stripe credentials not configured'];
        }

        return ['success' => true, 'message' => 'Stripe configuration valid'];
    }

    private function testEmail($settings)
    {
        if (empty($settings['email_enabled'])) {
            return ['success' => false, 'message' => 'Email is not enabled'];
        }

        if (empty($settings['email_smtp_host']) || empty($settings['email_smtp_username'])) {
            return ['success' => false, 'message' => 'Email credentials not configured'];
        }

        return ['success' => true, 'message' => 'Email configuration valid'];
    }

    private function testSms($settings)
    {
        if (empty($settings['sms_enabled'])) {
            return ['success' => false, 'message' => 'SMS is not enabled'];
        }

        if (empty($settings['sms_account_sid']) || empty($settings['sms_auth_token'])) {
            return ['success' => false, 'message' => 'SMS credentials not configured'];
        }

        return ['success' => true, 'message' => 'SMS configuration valid'];
    }

    public function actionPlotstatusreport()
    {
        // Get filter parameters from request
        $request = Yii::$app->request;
        $isAjax = $request->get('_ajax') == 1;

        // Initialize filters
        $filters = [
            'reg_no' => $request->get('reg_no', ''),
            'plot_no' => $request->get('plot_no', ''),
            'sector' => $request->get('sector', ''),
            'size' => $request->get('size', ''),
            'status' => $request->get('status', ''),
            'project' => $request->get('project', ''),
            'date_from' => $request->get('date_from', ''),
            'date_to' => $request->get('date_to', ''),
            'commercial' => $request->get('commercial', ''),
            'residential' => $request->get('residential', ''),
        ];

        // Build WHERE clause
        $where = " WHERE 1=1";
        $params = [];

        // Registration number filter
        if (!empty($filters['reg_no'])) {
            $where .= " AND p.reg_no LIKE :reg_no";
            $params[':reg_no'] = '%' . $filters['reg_no'] . '%';
        }

        // Plot number filter
        if (!empty($filters['plot_no'])) {
            $where .= " AND p.plot_no LIKE :plot_no";
            $params[':plot_no'] = '%' . $filters['plot_no'] . '%';
        }

        // Sector filter
        if (!empty($filters['sector'])) {
            $where .= " AND p.sector_id = :sector";
            $params[':sector'] = (int)$filters['sector'];
        }

        // Size filter
        if (!empty($filters['size'])) {
            $where .= " AND p.size_id = :size";
            $params[':size'] = (int)$filters['size'];
        }

        // Status filter
        if (!empty($filters['status'])) {
            $where .= " AND ps.status_name = :status";
            $params[':status'] = $filters['status'];
        }

        // Project filter
        if (!empty($filters['project'])) {
            $where .= " AND p.project_id = :project";
            $params[':project'] = (int)$filters['project'];
        }

        // Date from filter
        if (!empty($filters['date_from'])) {
            $where .= " AND DATE(ps.issue_date) >= :date_from";
            $params[':date_from'] = $filters['date_from'];
        }

        // Date to filter
        if (!empty($filters['date_to'])) {
            $where .= " AND DATE(ps.issue_date) <= :date_to";
            $params[':date_to'] = $filters['date_to'];
        }

        // Commercial and Residential filters
        $comResConditions = [];
        if (!empty($filters['commercial'])) {
            $comResConditions[] = "p.com_res = 'Commercial'";
        }
        if (!empty($filters['residential'])) {
            $comResConditions[] = "p.com_res = 'Residential'";
        }

        // If both are checked, use OR; if only one is checked, use that condition
        if (!empty($comResConditions)) {
            if (count($comResConditions) == 2) {
                // Both checked - show both Commercial and Residential
                $where .= " AND (p.com_res = 'Commercial' OR p.com_res = 'Residential')";
            } else {
                // Only one checked
                $where .= " AND " . $comResConditions[0];
            }
        }

        // Build the main query
        $sql = "SELECT 
                    p.reg_no,
                    p.plot_no,
                    p.com_res,
                    pr.project_name,
                    p.block_no,
                    sz.size_name,
                    ps.status_name,
                    ps.issue_date,
                    CONCAT(su.first_name, ' ', su.last_name) as issued_by_name
                FROM plots p
                LEFT JOIN plot_status ps ON p.id = ps.plot_id
                LEFT JOIN projects pr ON p.project_id = pr.id
                LEFT JOIN sizes sz ON p.size_id = sz.id
                LEFT JOIN system_users su ON ps.issued_by = su.id
                $where
                ORDER BY p.reg_no, p.plot_no";

        try {
            $results = Yii::$app->db->createCommand($sql)
                ->bindValues($params)
                ->queryAll();

            // If AJAX request, return JSON
            if ($isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'success' => true,
                    'data' => $results,
                    'total' => count($results)
                ];
            }

            // Get dropdown options for the view
            $sizeOptions = Yii::$app->db->createCommand("SELECT id, name FROM sizes ORDER BY name")->queryAll();
            $statusOptions = Yii::$app->db->createCommand("SELECT DISTINCT status_name as name FROM plot_status WHERE status_name IS NOT NULL AND status_name != '' ORDER BY status_name")->queryAll();
            $projects = Yii::$app->db->createCommand("SELECT id, project_name FROM projects ORDER BY project_name")->queryAll();

            // Render the view
            return $this->render('plotstatusreport', [
                'filters' => $filters,
                'results' => $results,
                'sizeOptions' => $sizeOptions,
                'statusOptions' => $statusOptions,
                'projects' => $projects,
            ]);
        } catch (\Exception $e) {
            Yii::error('Plot Status Report Error: ' . $e->getMessage());

            if ($isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'success' => false,
                    'error' => 'Error loading data: ' . $e->getMessage()
                ];
            }

            Yii::$app->session->setFlash('error', 'Error loading plot status report: ' . $e->getMessage());
            return $this->redirect(['config/index']);
        }
    }
}
