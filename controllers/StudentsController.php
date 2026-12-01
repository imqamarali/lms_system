<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;
use yii\data\Pagination;

class StudentsController extends Controller
{
    public $school_id;

    const MODULE_STUDENTS = 7;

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

        // if (Yii::$app->Permission->getPermission())
        //     return parent::beforeAction($action);
        // else
        //     $this->redirect(['site/permission']);
        // $this->enableCsrfValidation = false;
        // return parent::beforeAction($action);

        if (Yii::$app->session->has('user_array') == NULL)
            $this->redirect(['site/index']);
        else {
            $this->enableCsrfValidation = false;
            return parent::beforeAction($action);
        }
    }
    public function actionIndex()
    {

        $permissions = Yii::$app->Component->CheckPermissions(self::MODULE_STUDENTS, 1)[0];
        $session_id = Yii::$app->Component->ActiveSession();
        if ($permissions['can_view'] == '0') {
            Yii::$app->session->setFlash('toast', 'You do not have permissions for this action');
            return $this->redirect(['site/index']);
        }
        $session = Yii::$app->db->createCommand("SELECT * FROM session WHERE session_id = $session_id ")->queryOne();
        $classes = Yii::$app->Component->Classes();
        $sections = Yii::$app->Component->Sections();
        $student_categories = Yii::$app->db->createCommand('SELECT * FROM `student_categories`')->queryAll();
        $blood_groups = Yii::$app->db->createCommand('SELECT * FROM `blood_groups`')->queryAll();

        // Get search and filter parameters (from both GET and POST)
        $request = Yii::$app->request;
        $admission_no = is_array($request->get('admission_no')) ? '' : (string)$request->get('admission_no', '');
        $roll_no = is_array($request->get('roll_no')) ? '' : (string)$request->get('roll_no', '');
        $name = is_array($request->get('name')) ? '' : (string)$request->get('name', '');
        $class = is_array($request->get('class')) ? '' : (string)$request->get('class', '');
        $section = is_array($request->get('section')) ? '' : (string)$request->get('section', '');
        $category = is_array($request->get('category')) ? '' : (string)$request->get('category', '');
        $page = (int)$request->get('page', 1);
        $perPage = 20;

        // Also check POST data for backward compatibility
        if ($request->isPost) {
            $postData = $request->post();
            $admission_no = !empty($postData['admission_no']) ? (string)$postData['admission_no'] : $admission_no;
            $roll_no = !empty($postData['roll_no']) ? (string)$postData['roll_no'] : $roll_no;
            $name = !empty($postData['name']) ? (string)$postData['name'] : $name;
            $class = !empty($postData['class']) ? (string)$postData['class'] : $class;
            $section = !empty($postData['section']) ? (string)$postData['section'] : $section;
            $category = !empty($postData['category']) ? (string)$postData['category'] : $category;
        }

        $where = '';
        $params = [':school_id' => $this->school_id];

        // Build WHERE clause with parameterized queries
        if (!empty($admission_no)) {
            $where .= " AND std.admission_no = :admission_no";
            $params[':admission_no'] = $admission_no;
        }
        if (!empty($roll_no)) {
            $where .= " AND std.roll_no = :roll_no";
            $params[':roll_no'] = $roll_no;
        }
        if (!empty($name)) {
            $where .= " AND (std.first_name LIKE :name OR std.last_name LIKE :name)";
            $params[':name'] = '%' . $name . '%';
        }
        if (!empty($class)) {
            $where .= " AND classes.id = :class_id";
            $params[':class_id'] = (int)$class;
        }
        if (!empty($section)) {
            $where .= " AND sections.id = :section_id";
            $params[':section_id'] = (int)$section;
        }
        if (!empty($category)) {
            $where .= " AND std.category_id = :category_id";
            $params[':category_id'] = (int)$category;
        }

        // Get total count
        $totalCountQuery = "
            SELECT COUNT(DISTINCT std.student_id) as total
            FROM students std
            LEFT JOIN parents par ON std.student_id = par.student_id
            LEFT JOIN classes ON classes.id = std.class_id
            LEFT JOIN sections ON sections.id = std.section_id
            LEFT JOIN student_categories std_cat ON std_cat.id = std.category_id
            WHERE std.disable_id IS NULL $where AND std.school_id = :school_id
        ";
        $totalCount = Yii::$app->db->createCommand($totalCountQuery)->bindValues($params)->queryScalar();

        // Calculate pagination
        $totalPages = ceil($totalCount / $perPage);
        $offset = ($page - 1) * $perPage;

        // Get students with pagination
        $studentsQuery = "
            SELECT DISTINCT
                std.student_id,
                std.admission_no,
                CONCAT(std.first_name, ' ', std.last_name) as std_name,
                std.roll_no,
                classes.id as class_id,
                classes.class_name,
                sections.id as section_id,
                sections.section_name,
                par.father_name,
                std.dob,
                std.gender,
                std_cat.name as name,
                std.mobile_number
            FROM students std
            LEFT JOIN parents par ON std.student_id = par.student_id
            LEFT JOIN classes ON classes.id = std.class_id
            LEFT JOIN sections ON sections.id = std.section_id
            LEFT JOIN student_categories std_cat ON std_cat.id = std.category_id
            WHERE std.disable_id IS NULL $where AND std.school_id = :school_id
            ORDER BY std.admission_no, std.roll_no
            LIMIT :limit OFFSET :offset
        ";
        $params[':limit'] = $perPage;
        $params[':offset'] = $offset;
        $students = Yii::$app->db->createCommand($studentsQuery)->bindValues($params)->queryAll();

        // Create pagination object for view
        $pages = new Pagination(['totalCount' => $totalCount, 'pageSize' => $perPage, 'page' => $page - 1]);


        // Handle AJAX requests - return HTML fragment
        if (Yii::$app->request->isAjax || Yii::$app->request->get('ajax') == '1') {
            // Return HTML fragment with table body and pagination info
            $tableHtml = $this->renderPartial('_students_table', [
                'students' => $students,
                'can' => $permissions,
                'page' => $page,
                'totalPages' => $totalPages,
                'totalCount' => $totalCount
            ]);

            // Return JSON with HTML and pagination data
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'success' => true,
                'tableBody' => $tableHtml,
                'pagination' => [
                    'currentPage' => $page,
                    'totalPages' => $totalPages,
                    'totalCount' => $totalCount,
                    'showingFrom' => $totalCount > 0 ? (($page - 1) * 20) + 1 : 0,
                    'showingTo' => min($page * 20, $totalCount)
                ]
            ];
        }

        return $this->render('index', [
            'can' => $permissions,
            'students' => $students,
            'classes' => $classes,
            'session' => $session,
            'sections' => $sections,
            'student_categories' => $student_categories,
            'blood_groups' => $blood_groups,
            'pages' => $pages,
            'page' => $page,
            'totalPages' => $totalPages,
            'totalCount' => $totalCount,
            'admission_no' => $admission_no,
            'roll_no' => $roll_no,
            'name' => $name,
            'class' => $class,
            'section' => $section,
            'category' => $category,
        ]);
    }

    public function actionAttendance()
    {
        $permissions = Yii::$app->Component->CheckPermissions(self::MODULE_STUDENTS, 3)[0];
        $session_id = Yii::$app->Component->ActiveSession();
        if ($permissions['can_view'] == '0') {
            Yii::$app->session->setFlash('toast', 'You do not have permissions for this action');
            return $this->redirect(['site/index']);
        }

        $classes = Yii::$app->Component->Classes();
        $sections = Yii::$app->Component->Sections();

        // Get search and filter parameters
        $request = Yii::$app->request;
        $admission_no = is_array($request->get('admission_no')) ? '' : (string)$request->get('admission_no', '');
        $roll_no = is_array($request->get('roll_no')) ? '' : (string)$request->get('roll_no', '');
        $name = is_array($request->get('name')) ? '' : (string)$request->get('name', '');
        $class = is_array($request->get('class')) ? '' : (string)$request->get('class', '');
        $section = is_array($request->get('section')) ? '' : (string)$request->get('section', '');
        $attendance_date = $request->get('attendance_date', date('Y-m-d'));

        $where = '';
        $params = [':school_id' => $this->school_id, ':session_id' => $session_id];

        // Build WHERE clause
        if (!empty($admission_no)) {
            $where .= " AND std.admission_no = :admission_no";
            $params[':admission_no'] = $admission_no;
        }
        if (!empty($roll_no)) {
            $where .= " AND std.roll_no = :roll_no";
            $params[':roll_no'] = $roll_no;
        }
        if (!empty($name)) {
            $where .= " AND (std.first_name LIKE :name OR std.last_name LIKE :name)";
            $params[':name'] = '%' . $name . '%';
        }
        if (!empty($class)) {
            $where .= " AND classes.id = :class_id";
            $params[':class_id'] = (int)$class;
        }
        if (!empty($section)) {
            $where .= " AND sections.id = :section_id";
            $params[':section_id'] = (int)$section;
        }

        // Get students list
        $studentsQuery = "
            SELECT DISTINCT
                std.student_id,
                std.admission_no,
                CONCAT(std.first_name, ' ', std.last_name) as std_name,
                std.roll_no,
                classes.id as class_id,
                classes.class_name,
                sections.id as section_id,
                sections.section_name
            FROM students std
            LEFT JOIN classes ON classes.id = std.class_id
            LEFT JOIN sections ON sections.id = std.section_id
            WHERE std.disable_id IS NULL $where 
            AND std.school_id = :school_id
            AND std.session_id = :session_id
            ORDER BY std.roll_no, std.admission_no
        ";
        $students = Yii::$app->db->createCommand($studentsQuery)->bindValues($params)->queryAll();

        // Get existing attendance for the selected date
        $existingAttendance = [];
        if (!empty($attendance_date)) {
            $attendanceQuery = "
                SELECT student_id, status, remarks, period_id
                FROM attendance
                WHERE attendance_date = :attendance_date
                AND school_id = :school_id
                AND session_id = :session_id
            ";
            $attendanceRecords = Yii::$app->db->createCommand($attendanceQuery)->bindValues([
                ':attendance_date' => $attendance_date,
                ':school_id' => $this->school_id,
                ':session_id' => $session_id
            ])->queryAll();

            foreach ($attendanceRecords as $record) {
                $existingAttendance[$record['student_id']] = [
                    'status' => $record['status'],
                    'remarks' => $record['remarks'],
                    'period_id' => $record['period_id']
                ];
            }
        }

        // Handle AJAX requests for filtering
        if (Yii::$app->request->isAjax && $request->get('ajax') == '1') {
            Yii::$app->response->format = Response::FORMAT_JSON;
            $tableHtml = $this->renderPartial('_attendance_table', [
                'students' => $students,
                'existingAttendance' => $existingAttendance,
                'attendance_date' => $attendance_date,
                'can' => $permissions
            ]);
            return [
                'success' => true,
                'tableBody' => $tableHtml
            ];
        }

        return $this->render('attendance', [
            'can' => $permissions,
            'students' => $students,
            'classes' => $classes,
            'sections' => $sections,
            'admission_no' => $admission_no,
            'roll_no' => $roll_no,
            'name' => $name,
            'class' => $class,
            'section' => $section,
            'attendance_date' => $attendance_date,
            'existingAttendance' => $existingAttendance,
        ]);
    }

    public function actionSaveAttendance()
    {
        $permissions = Yii::$app->Component->CheckPermissions(self::MODULE_STUDENTS, 1)[0];
        if ($permissions['can_edit'] == '0') {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'success' => false,
                'message' => 'You do not have permissions for this action'
            ];
        }

        $request = Yii::$app->request;
        $session_id = Yii::$app->Component->ActiveSession();
        $user_id = Yii::$app->session->get('user_array')['id'] ?? null;
        $attendance_date = $request->post('attendance_date', date('Y-m-d'));
        $attendance_data = $request->post('attendance', []);
        $remarks_data = $request->post('remarks', []);

        if (empty($attendance_date) || empty($attendance_data)) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'success' => false,
                'message' => 'Attendance date and data are required'
            ];
        }

        try {
            $transaction = Yii::$app->db->beginTransaction();
            $savedCount = 0;
            $updatedCount = 0;

            foreach ($attendance_data as $student_id => $status) {
                // Get student details
                $student = Yii::$app->db->createCommand("
                    SELECT student_id, class_id, section_id
                    FROM students
                    WHERE student_id = :student_id AND school_id = :school_id
                ")->bindValues([
                    ':student_id' => $student_id,
                    ':school_id' => $this->school_id
                ])->queryOne();

                if (!$student) {
                    continue;
                }

                // Check if attendance already exists
                $existing = Yii::$app->db->createCommand("
                    SELECT id FROM attendance
                    WHERE student_id = :student_id
                    AND attendance_date = :attendance_date
                    AND school_id = :school_id
                    AND session_id = :session_id
                    LIMIT 1
                ")->bindValues([
                    ':student_id' => $student_id,
                    ':attendance_date' => $attendance_date,
                    ':school_id' => $this->school_id,
                    ':session_id' => $session_id
                ])->queryOne();

                $remarks = $remarks_data[$student_id] ?? '';

                if ($existing) {
                    // Update existing attendance
                    Yii::$app->db->createCommand()->update('attendance', [
                        'status' => $status,
                        'remarks' => $remarks,
                        'marked_by' => $user_id,
                        'updated_at' => date('Y-m-d H:i:s')
                    ], [
                        'id' => $existing['id']
                    ])->execute();
                    $updatedCount++;
                } else {
                    // Insert new attendance
                    Yii::$app->db->createCommand()->insert('attendance', [
                        'student_id' => $student_id,
                        'class_id' => $student['class_id'],
                        'section_id' => $student['section_id'],
                        'period_id' => null, // Can be set if needed
                        'attendance_date' => $attendance_date,
                        'status' => $status,
                        'remarks' => $remarks,
                        'marked_by' => $user_id,
                        'school_id' => $this->school_id,
                        'session_id' => $session_id,
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s')
                    ])->execute();
                    $savedCount++;
                }
            }

            $transaction->commit();

            // Log activity
            Yii::$app->Component->Activitylog(
                'Marked student attendance',
                'create',
                null,
                'attendance',
                [
                    'date' => $attendance_date,
                    'saved' => $savedCount,
                    'updated' => $updatedCount
                ]
            );

            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'success' => true,
                'message' => "Attendance saved successfully! ($savedCount new, $updatedCount updated)"
            ];
        } catch (\Exception $e) {
            if (isset($transaction)) {
                $transaction->rollBack();
            }
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'success' => false,
                'message' => 'Error saving attendance: ' . $e->getMessage()
            ];
        }
    }
    public function actionCreatelogin()
    {
        $params = ['students/index'];

        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            $staffData = json_decode($postData['staff'], true);
            $dataa = [
                'username' => $postData['username'] ?? null,
                'password' => $postData['password'] ?? null,
                'email' => $staffData['email'] ?? null,
                'first_name' => $staffData['first_name'] ?? null,
                'last_name' => $staffData['last_name'] ?? null,
                'phone' => $staffData['mobile_number'] ?? null, // mapped from staffData
                'role_id' =>  4, // assuming 4 = student role, adjust as needed
                'referance' => $staffData['student_id'] ?? null, // linking to student ID
                'profile_picture' => "assets/images/avatars/default-profile.jpg",
                'address' => $staffData['guardian_address'] ?? null,
                'country' => "Pakistan",
                'date_of_birth' => $staffData['dob'] ?? null,
                'gender' => $staffData['gender'] ?? null,
                'whatsapp' => $staffData['mobile_number'] ?? null,
                'facebook' => $staffData['facebook_url'] ?? null,
                'instagram' => $staffData['instagram_url'] ?? null,
                'pinterest' => $staffData['linkedin_url'] ?? null,
                'school_id' => $this->school_id
            ];
            $transaction = Yii::$app->db->beginTransaction();
            try {
                $check = Yii::$app->db->createCommand(
                    "SELECT COUNT(*) as total FROM `system_users`
                WHERE `referance`='" . $dataa['referance'] . "' AND role_id = 4 "
                )->queryOne()['total'];
                if ($check > 0) {
                    Yii::$app->db->createCommand()->update(
                        'system_users',
                        $dataa,
                        ['referance' => $dataa['referance']]
                    )->execute();
                    $transaction->commit();

                    // Log activity
                    Yii::$app->Component->Activitylog(
                        'Updated student login credentials',
                        'update',
                        $dataa['referance'],
                        'students',
                        ['username' => $dataa['username'], 'student_id' => $dataa['referance']]
                    );

                    Yii::$app->session->setFlash('toast', 'Logins Saved successfully!');
                    return $this->redirect($params);
                } else {
                    Yii::$app->db->createCommand()->insert(
                        'system_users',
                        $dataa
                    )->execute();
                    $transaction->commit();

                    // Log activity
                    Yii::$app->Component->Activitylog(
                        'Created student login credentials',
                        'create',
                        $dataa['referance'],
                        'students',
                        ['username' => $dataa['username'], 'student_id' => $dataa['referance']]
                    );

                    Yii::$app->session->setFlash('toast', 'New Logins Saved successfully!');
                    return $this->redirect($params);
                }
            } catch (\Exception $e) {
                $transaction->rollBack();
                Yii::$app->session->setFlash('toast', 'Internal Exception: ' . $e->getMessage());
                return $this->redirect($params);
            }
        } else {
            Yii::$app->session->setFlash('toast', 'Invalid Action');
            return $this->redirect($params);
        }
    }
    public function actionStudent()
    {

        $session_id = Yii::$app->Component->ActiveSession();
        $user_id = Yii::$app->session->get('user_array')['id'];

        if ($session_id == -1) {
            Yii::$app->session->setFlash('toast', 'No Active Session Found...');
            return $this->redirect(['students/index']);
        }

        $sessions = Yii::$app->db->createCommand('SELECT * FROM session')->queryAll();
        $classes = Yii::$app->Component->Classes();
        $sections = Yii::$app->Component->Sections();
        $student_categories = Yii::$app->db->createCommand('SELECT * FROM `student_categories`')->queryAll();
        $blood_groups = Yii::$app->db->createCommand('SELECT * FROM `blood_groups`')->queryAll();
        $student = null;
        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();

            // Log request for debugging
            if (YII_DEBUG) {
                Yii::info('Student Save Request - IsAjax: ' . (Yii::$app->request->isAjax ? 'YES' : 'NO'), __METHOD__);
                Yii::info('Student ID: ' . ($data['student_id'] ?? 'NEW'), __METHOD__);
            }

            //{"edit_row":"true","id":"1"}
            //{"delete_row":"true","id":"1"}
            $transaction = Yii::$app->db->beginTransaction();
            try {
                if (isset($data['edit_row']) && isset($data['id'])) {
                    $id = $data['id'];
                    $student = Yii::$app->db->createCommand(
                        "SELECT *
                        FROM students std
                        LEFT JOIN parents par ON std.student_id = par.student_id
                        LEFT JOIN classes ON classes.id = std.class_id
                        LEFT JOIN sections ON sections.id = std.section_id
                        LEFT JOIN student_categories std_cat ON std_cat.id = std.category_id
                        LEFT JOIN miscellaneous on miscellaneous.student_id = std.student_id
                        LEFT JOIN guardians on guardians.student_id = std.student_id
                        WHERE std.student_id = $id AND std.school_id = '" . $this->school_id . "'
                        ORDER BY std.admission_no, std.roll_no"
                    )->queryOne();
                    $documents = Yii::$app->db->createCommand(
                        "SELECT * From documents WHERE student_id = '" . $student['student_id'] . "'  AND school_id = '" . $this->school_id . "'"
                    )->queryAll();
                    $student['documents'] = $documents;
                    return $this->render('new_admission', [
                        'classes' => $classes,
                        'session' => $sessions,
                        'sections' => $sections,
                        'student_categories' => $student_categories,
                        'blood_groups' => $blood_groups,
                        'student' => $student
                    ]);
                } elseif (isset($data['delete_row']) && isset($data['id'])) {
                    Yii::$app->db->createCommand()
                        ->insert('disabled_students', [
                            'student_id' => $data['id'],
                            'dated' => date('Y-m-d'),
                            'disable_reason' => "Student Deleted For Now...",
                            'comments' => 'Deleted By ' . $user_id,
                            'session_id' => $session_id,
                        ])
                        ->execute();

                    $disable_id = Yii::$app->db->getLastInsertID();
                    Yii::$app->db->createCommand()
                        ->update('students', ['disable_id' => $disable_id], ['student_id' => $data['id']])
                        ->execute();

                    $transaction->commit();

                    // Log activity
                    Yii::$app->Component->Activitylog(
                        'Disabled/Deleted student',
                        'delete',
                        $data['id'],
                        'students',
                        ['student_id' => $data['id'], 'disable_id' => $disable_id]
                    );

                    Yii::$app->session->setFlash('toast', 'Student disabled/Deleted successfully!');
                    return $this->redirect(['students/index']);
                } elseif (isset($data['edit_row']) || isset($data['delete_row'])) {
                    // Skip - handled above
                } else {
                    // Check if this is an update or insert
                    if (!empty($data['student_id'])) {
                        // UPDATE existing student
                        Yii::$app->db->createCommand()->update('students', [
                            'admission_no' => $data['admission_no'] ?? null,
                            'roll_no' => $data['roll_no'] ?? null,
                            'class_id' => $data['class'] ?? null,
                            'section_id' => $data['section'] ?? null,
                            'first_name' => $data['firstname'] ?? null,
                            'last_name' => $data['lastname'] ?? null,
                            'gender' => $data['gender'] ?? null,
                            'dob' => $data['dob'] ?? null,
                            'religion' => $data['religion'] ?? null,
                            'caste' => $data['caste'] ?? null,
                            'mobile_number' => $data['mobileno'] ?? null,
                            'email' => $data['email'] ?? null,
                            'admission_date' => $data['admission_date'] ?? date('Y-m-d'),
                            'blood_group_id' => $data['blood_group'] ?? null,
                            'house_id' => $data['school_house_id'] ?? null,
                            'height' => $data['height'] ?? null,
                            'weight' => $data['weight'] ?? null,
                            'measurement_date' => $data['measurement_date'] ?? null,
                            'medical_history' => $data['medical_history'] ?? null,
                            'category_id' => $data['category'] ?? null,
                            'session_id' => $session_id ?? null,
                            'school_id' => $this->school_id
                        ], ['student_id' => $data['student_id']])->execute();
                    } else {
                        // Insert new student record
                        Yii::$app->db->createCommand()->insert('students', [
                            'admission_no' => $data['admission_no'] ?? null,
                            'roll_no' => $data['roll_no'] ?? null,
                            'class_id' => $data['class'] ?? null,
                            'section_id' => $data['section'] ?? null,
                            'first_name' => $data['firstname'] ?? null,
                            'last_name' => $data['lastname'] ?? null,
                            'gender' => $data['gender'] ?? null,
                            'dob' => $data['dob'] ?? null,
                            'religion' => $data['religion'] ?? null,
                            'caste' => $data['caste'] ?? null,
                            'mobile_number' => $data['mobileno'] ?? null,
                            'email' => $data['email'] ?? null,
                            'admission_date' => $data['admission_date'] ?? date('Y-m-d'),
                            'blood_group_id' => $data['blood_group'] ?? null,
                            'house_id' => $data['school_house_id'] ?? null,
                            'height' => $data['height'] ?? null,
                            'weight' => $data['weight'] ?? null,
                            'measurement_date' => $data['measurement_date'] ?? null,
                            'medical_history' => $data['medical_history'] ?? null,
                            'category_id' => $data['category'] ?? null,
                            'session_id' => $session_id ?? null,
                            'school_id' => $this->school_id,
                            'created_at' => date('Y-m-d H:i:s'),
                        ])->execute();
                        $data['student_id'] = Yii::$app->db->getLastInsertID();

                        $dataa = [
                            'username' => $data['roll_no'] ?? $data['admission_no'],
                            'password' => $data['roll_no'] ?? $data['admission_no'],
                            'email' => $data['email'] ?? null,
                            'first_name' => $data['firstname'] ?? null,
                            'last_name' => $data['lastname'] ?? null,
                            'phone' => $data['mobileno'] ?? null,
                            'role_id' => 4,
                            'profile_picture' => "assets/images/avatars/default-profile.jpg",
                            'address' => $data['guardian_address'] ?? null,
                            'country' => "Pakistan",
                            'date_of_birth' => $data['dob'] ?? null,
                            'gender' => $data['gender'] ?? null,
                            'whatsapp' => $data['mobileno'] ?? null,
                            'facebook' => null,
                            'instagram' => null,
                            'pinterest' => null,
                            'school_id' => $this->school_id,
                            'referance' => Yii::$app->db->getLastInsertID()
                        ];
                        Yii::$app->db->createCommand()->insert(
                            'system_users',
                            $dataa
                        )->execute();
                    }

                    // Insert or Update Parent data
                    if (!empty($data['parent_id'])) {
                        Yii::$app->db->createCommand()->update('parents', [
                            'student_id' => $data['student_id'],
                            'father_name' => $data['father_name'] ?? null,
                            'father_phone' => $data['father_phone'] ?? null,
                            'father_occupation' => $data['father_occupation'] ?? null,
                            'mother_name' => $data['mother_name'] ?? null,
                            'mother_phone' => $data['mother_phone'] ?? null,
                            'mother_occupation' => $data['mother_occupation'] ?? null,
                            'school_id' => $this->school_id,
                        ], ['parent_id' => $data['parent_id']])->execute();
                    } else {
                        Yii::$app->db->createCommand()->insert('parents', [
                            'student_id' => $data['student_id'],
                            'father_name' => $data['father_name'] ?? null,
                            'father_phone' => $data['father_phone'] ?? null,
                            'father_occupation' => $data['father_occupation'] ?? null,
                            'mother_name' => $data['mother_name'] ?? null,
                            'mother_phone' => $data['mother_phone'] ?? null,
                            'mother_occupation' => $data['mother_occupation'] ?? null,
                            'school_id' => $this->school_id,
                        ])->execute();
                    }

                    // Insert or Update Guardian data
                    if (!empty($data['guardian_id'])) {
                        Yii::$app->db->createCommand()->update('guardians', [
                            'student_id' => $data['student_id'],
                            'guardian_name' => $data['guardian_name'] ?? $data['father_name'] ?? null,
                            'guardian_is' => $data['guardian_is'] ?? 'Father',
                            'relation' => $data['guardian_relation'] ?? 'Father',
                            'guardian_phone' => $data['guardian_phone'] ?? $data['father_phone'] ?? null,
                            'guardian_occupation' => $data['guardian_occupation'] ?? null,
                            'guardian_email' => $data['guardian_email'] ?? null,
                            'guardian_address' => $data['guardian_address'] ?? null,
                            'school_id' => $this->school_id,
                        ], ['guardian_id' => $data['guardian_id']])->execute();
                    } else {
                        Yii::$app->db->createCommand()->insert('guardians', [
                            'student_id' => $data['student_id'],
                            'guardian_name' => $data['guardian_name'] ?? $data['father_name'] ?? null,
                            'guardian_is' => $data['guardian_is'] ?? 'Father',
                            'relation' => $data['guardian_relation'] ?? 'Father',
                            'guardian_phone' => $data['guardian_phone'] ?? $data['father_phone'] ?? null,
                            'guardian_occupation' => $data['guardian_occupation'] ?? null,
                            'guardian_email' => $data['guardian_email'] ?? null,
                            'guardian_address' => $data['guardian_address'] ?? null,
                            'school_id' => $this->school_id,
                        ])->execute();
                    }

                    // Insert or Update Miscellaneous data
                    if (!empty($data['miscellaneous_id'])) {
                        Yii::$app->db->createCommand()->update('miscellaneous', [
                            'student_id' => $data['student_id'],
                            'bank_account_number' => $data['bank_account_number'] ?? null,
                            'bank_name' => $data['bank_name'] ?? null,
                            'ifsc_code' => $data['ifsc_code'] ?? null,
                            'national_id_number' => $data['national_id_number'] ?? null,
                            'local_id_number' => $data['local_id_number'] ?? null,
                            'rte' => $data['rte'] ?? 0,
                            'previous_school' => $data['previous_school'] ?? null,
                            'additional_note' => $data['additional_note'] ?? null,
                            'school_id' => $this->school_id,
                        ], ['miscellaneous_id' => $data['miscellaneous_id']])->execute();
                    } else {
                        Yii::$app->db->createCommand()->insert('miscellaneous', [
                            'student_id' => $data['student_id'],
                            'bank_account_number' => $data['bank_account_number'] ?? null,
                            'bank_name' => $data['bank_name'] ?? null,
                            'ifsc_code' => $data['ifsc_code'] ?? null,
                            'national_id_number' => $data['national_id_number'] ?? null,
                            'local_id_number' => $data['local_id_number'] ?? null,
                            'rte' => $data['rte'] ?? 0,
                            'previous_school' => $data['previous_school'] ?? null,
                            'additional_note' => $data['additional_note'] ?? null,
                            'school_id' => $this->school_id,
                            'created_at' => date('Y-m-d H:i:s'),
                        ])->execute();
                    }
                }
                $transaction->commit();

                // Return plain text for AJAX requests
                if (Yii::$app->request->isAjax) {
                    Yii::$app->response->format = \yii\web\Response::FORMAT_RAW;
                    $isUpdate = !empty($data['student_id']);
                    return $isUpdate ? 'Student information updated successfully!' : 'Student information saved successfully!';
                }

                Yii::$app->session->setFlash('toast', 'Student information saved successfully!');
                return $this->redirect(['students/index']);
            } catch (\Exception $e) {
                $transaction->rollBack();

                // Return error message for AJAX requests
                if (Yii::$app->request->isAjax) {
                    Yii::$app->response->format = \yii\web\Response::FORMAT_RAW;
                    Yii::$app->response->statusCode = 400;
                    return 'Failed to save student information: ' . $e->getMessage();
                }

                Yii::$app->session->setFlash('toast', 'Failed to save student information: ' . $e->getMessage());
                return $this->redirect(['students/index']);
            }
        }

        return $this->render('new_admission', [
            'classes' => $classes,
            'session' => $sessions,
            'sections' => $sections,
            'student_categories' => $student_categories,
            'blood_groups' => $blood_groups,
            'student' => $student // For GET REQUEST
        ]);
    }
    public function actionSavestudent()
    {
        if (!Yii::$app->request->isPost) {
            Yii::$app->response->statusCode = 400;
            return 'Invalid request method';
        }

        $session_id = Yii::$app->Component->ActiveSession();

        if ($session_id == -1) {
            if (Yii::$app->request->isAjax) {
                Yii::$app->response->format = \yii\web\Response::FORMAT_RAW;
                Yii::$app->response->statusCode = 400;
                return 'No Active Session Found';
            }
            Yii::$app->session->setFlash('toast', 'No Active Session Found...');
            return $this->redirect(['students/index']);
        }

        $data = Yii::$app->request->post();

        // Debug logging
        if (YII_DEBUG) {
            Yii::info('POST Data: ' . json_encode($data), __METHOD__);
            Yii::info('Student ID: ' . ($data['student_id'] ?? 'EMPTY'), __METHOD__);
            Yii::info('Is Update: ' . (!empty($data['student_id']) ? 'YES' : 'NO'), __METHOD__);
        }

        // Additional debug for AJAX requests
        if (Yii::$app->request->isAjax) {
            error_log('AJAX Request - Student ID: ' . ($data['student_id'] ?? 'EMPTY'));
            error_log('AJAX Request - Is Update: ' . (!empty($data['student_id']) ? 'YES' : 'NO'));
        }

        $transaction = Yii::$app->db->beginTransaction();

        try {
            $isUpdate = !empty($data['student_id']) && $data['student_id'] != '';

            // Additional check: if we have an admission_no, check if student already exists
            if (!$isUpdate && !empty($data['admission_no'])) {
                $existingStudent = Yii::$app->db->createCommand(
                    "SELECT student_id FROM students WHERE admission_no = :admission_no AND school_id = :school_id"
                )->bindValues([
                    ':admission_no' => $data['admission_no'],
                    ':school_id' => $this->school_id
                ])->queryOne();

                if ($existingStudent) {
                    // This is actually an update, not an insert
                    $isUpdate = true;
                    $data['student_id'] = $existingStudent['student_id'];

                    if (YII_DEBUG) {
                        Yii::info('Auto-detected UPDATE mode for existing student ID: ' . $existingStudent['student_id'], __METHOD__);
                    }
                }
            }

            if ($isUpdate) {
                // Check if admission_no already exists for another student
                $existingStudent = Yii::$app->db->createCommand(
                    "SELECT student_id FROM students WHERE admission_no = :admission_no AND student_id != :student_id AND school_id = :school_id"
                )->bindValues([
                    ':admission_no' => $data['admission_no'],
                    ':student_id' => $data['student_id'],
                    ':school_id' => $this->school_id
                ])->queryOne();

                if ($existingStudent) {
                    throw new \Exception("Admission number '{$data['admission_no']}' already exists for another student.");
                }

                // UPDATE existing student
                Yii::$app->db->createCommand()->update('students', [
                    'admission_no' => $data['admission_no'] ?? null,
                    'roll_no' => $data['roll_no'] ?? null,
                    'class_id' => $data['class'] ?? null,
                    'section_id' => $data['section'] ?? null,
                    'first_name' => $data['firstname'] ?? null,
                    'last_name' => $data['lastname'] ?? null,
                    'gender' => $data['gender'] ?? null,
                    'dob' => $data['dob'] ?? null,
                    'religion' => $data['religion'] ?? null,
                    'caste' => $data['caste'] ?? null,
                    'mobile_number' => $data['mobileno'] ?? null,
                    'email' => $data['email'] ?? null,
                    'admission_date' => $data['admission_date'] ?? date('Y-m-d'),
                    'blood_group_id' => $data['blood_group'] ?? null,
                    'height' => $data['height'] ?? null,
                    'weight' => $data['weight'] ?? null,
                    'measurement_date' => $data['measurement_date'] ?? null,
                    'medical_history' => $data['medical_history'] ?? null,
                    'category_id' => $data['category'] ?? null,
                    'session_id' => $session_id,
                    'school_id' => $this->school_id
                ], ['student_id' => $data['student_id']])->execute();
            } else {
                // Check if admission_no already exists for new student
                $existingStudent = Yii::$app->db->createCommand(
                    "SELECT student_id FROM students WHERE admission_no = :admission_no AND school_id = :school_id"
                )->bindValues([
                    ':admission_no' => $data['admission_no'],
                    ':school_id' => $this->school_id
                ])->queryOne();

                if ($existingStudent) {
                    throw new \Exception("Admission number '{$data['admission_no']}' already exists. Please use a different admission number.");
                }

                // INSERT new student
                Yii::$app->db->createCommand()->insert('students', [
                    'admission_no' => $data['admission_no'] ?? null,
                    'roll_no' => $data['roll_no'] ?? null,
                    'class_id' => $data['class'] ?? null,
                    'section_id' => $data['section'] ?? null,
                    'first_name' => $data['firstname'] ?? null,
                    'last_name' => $data['lastname'] ?? null,
                    'gender' => $data['gender'] ?? null,
                    'dob' => $data['dob'] ?? null,
                    'religion' => $data['religion'] ?? null,
                    'caste' => $data['caste'] ?? null,
                    'mobile_number' => $data['mobileno'] ?? null,
                    'email' => $data['email'] ?? null,
                    'admission_date' => $data['admission_date'] ?? date('Y-m-d'),
                    'blood_group_id' => $data['blood_group'] ?? null,
                    'height' => $data['height'] ?? null,
                    'weight' => $data['weight'] ?? null,
                    'measurement_date' => $data['measurement_date'] ?? null,
                    'medical_history' => $data['medical_history'] ?? null,
                    'category_id' => $data['category'] ?? null,
                    'session_id' => $session_id,
                    'school_id' => $this->school_id,
                    'created_at' => date('Y-m-d H:i:s'),
                ])->execute();

                $data['student_id'] = Yii::$app->db->getLastInsertID();

                // Create system user for new student
                $userData = [
                    'username' => $data['roll_no'] ?? $data['admission_no'],
                    'password' => $data['roll_no'] ?? $data['admission_no'],
                    'email' => $data['email'] ?? null,
                    'first_name' => $data['firstname'] ?? null,
                    'last_name' => $data['lastname'] ?? null,
                    'phone' => $data['mobileno'] ?? null,
                    'role_id' => 4,
                    'profile_picture' => "assets/images/avatars/default-profile.jpg",
                    'address' => $data['guardian_address'] ?? null,
                    'country' => "Pakistan",
                    'date_of_birth' => $data['dob'] ?? null,
                    'gender' => $data['gender'] ?? null,
                    'whatsapp' => $data['mobileno'] ?? null,
                    'school_id' => $this->school_id,
                    'referance' => $data['student_id']
                ];
                Yii::$app->db->createCommand()->insert('system_users', $userData)->execute();
            }

            // Insert or Update Parent data
            if (!empty($data['parent_id'])) {
                Yii::$app->db->createCommand()->update('parents', [
                    'student_id' => $data['student_id'],
                    'father_name' => $data['father_name'] ?? null,
                    'father_phone' => $data['father_phone'] ?? null,
                    'father_occupation' => $data['father_occupation'] ?? null,
                    'mother_name' => $data['mother_name'] ?? null,
                    'mother_phone' => $data['mother_phone'] ?? null,
                    'mother_occupation' => $data['mother_occupation'] ?? null,
                    'school_id' => $this->school_id,
                ], ['parent_id' => $data['parent_id']])->execute();
            } else {
                Yii::$app->db->createCommand()->insert('parents', [
                    'student_id' => $data['student_id'],
                    'father_name' => $data['father_name'] ?? null,
                    'father_phone' => $data['father_phone'] ?? null,
                    'father_occupation' => $data['father_occupation'] ?? null,
                    'mother_name' => $data['mother_name'] ?? null,
                    'mother_phone' => $data['mother_phone'] ?? null,
                    'mother_occupation' => $data['mother_occupation'] ?? null,
                    'school_id' => $this->school_id,
                ])->execute();
            }

            // Insert or Update Guardian data
            if (!empty($data['guardian_id'])) {
                Yii::$app->db->createCommand()->update('guardians', [
                    'student_id' => $data['student_id'],
                    'guardian_name' => $data['guardian_name'] ?? $data['father_name'] ?? null,
                    'guardian_is' => $data['guardian_is'] ?? 'Father',
                    'relation' => $data['guardian_relation'] ?? 'Father',
                    'guardian_phone' => $data['guardian_phone'] ?? $data['father_phone'] ?? null,
                    'guardian_occupation' => $data['guardian_occupation'] ?? null,
                    'guardian_email' => $data['guardian_email'] ?? null,
                    'guardian_address' => $data['guardian_address'] ?? null,
                    'school_id' => $this->school_id,
                ], ['guardian_id' => $data['guardian_id']])->execute();
            } else {
                Yii::$app->db->createCommand()->insert('guardians', [
                    'student_id' => $data['student_id'],
                    'guardian_name' => $data['guardian_name'] ?? $data['father_name'] ?? null,
                    'guardian_is' => $data['guardian_is'] ?? 'Father',
                    'relation' => $data['guardian_relation'] ?? 'Father',
                    'guardian_phone' => $data['guardian_phone'] ?? $data['father_phone'] ?? null,
                    'guardian_occupation' => $data['guardian_occupation'] ?? null,
                    'guardian_email' => $data['guardian_email'] ?? null,
                    'guardian_address' => $data['guardian_address'] ?? null,
                    'school_id' => $this->school_id,
                ])->execute();
            }

            // Insert or Update Miscellaneous data
            if (!empty($data['miscellaneous_id'])) {
                Yii::$app->db->createCommand()->update('miscellaneous', [
                    'student_id' => $data['student_id'],
                    'bank_account_number' => $data['bank_account_number'] ?? null,
                    'bank_name' => $data['bank_name'] ?? null,
                    'ifsc_code' => $data['ifsc_code'] ?? null,
                    'national_id_number' => $data['national_id_number'] ?? null,
                    'local_id_number' => $data['local_id_number'] ?? null,
                    'rte' => $data['rte'] ?? 0,
                    'previous_school' => $data['previous_school'] ?? null,
                    'additional_note' => $data['additional_note'] ?? null,
                    'school_id' => $this->school_id,
                ], ['miscellaneous_id' => $data['miscellaneous_id']])->execute();
            } else {
                Yii::$app->db->createCommand()->insert('miscellaneous', [
                    'student_id' => $data['student_id'],
                    'bank_account_number' => $data['bank_account_number'] ?? null,
                    'bank_name' => $data['bank_name'] ?? null,
                    'ifsc_code' => $data['ifsc_code'] ?? null,
                    'national_id_number' => $data['national_id_number'] ?? null,
                    'local_id_number' => $data['local_id_number'] ?? null,
                    'rte' => $data['rte'] ?? 0,
                    'previous_school' => $data['previous_school'] ?? null,
                    'additional_note' => $data['additional_note'] ?? null,
                    'school_id' => $this->school_id,
                    'created_at' => date('Y-m-d H:i:s'),
                ])->execute();
            }

            $transaction->commit();

            // Log activity
            $studentName = ($data['firstname'] ?? '') . ' ' . ($data['lastname'] ?? '');
            if ($isUpdate) {
                Yii::$app->Component->Activitylog(
                    "Updated student: {$studentName}",
                    'update',
                    $data['student_id'],
                    'students',
                    ['admission_no' => $data['admission_no'] ?? '', 'roll_no' => $data['roll_no'] ?? '']
                );
            } else {
                Yii::$app->Component->Activitylog(
                    "Created new student: {$studentName}",
                    'create',
                    $data['student_id'],
                    'students',
                    ['admission_no' => $data['admission_no'] ?? '', 'roll_no' => $data['roll_no'] ?? '']
                );
            }

            // Return response for AJAX
            if (Yii::$app->request->isAjax) {
                Yii::$app->response->format = \yii\web\Response::FORMAT_RAW;
                return $isUpdate ? 'Student information updated successfully!' : 'Student information saved successfully!';
            }

            Yii::$app->session->setFlash('toast', 'Student information saved successfully!');
            return $this->redirect(['students/index']);
        } catch (\Exception $e) {
            $transaction->rollBack();

            // Return error for AJAX
            if (Yii::$app->request->isAjax) {
                Yii::$app->response->format = \yii\web\Response::FORMAT_RAW;
                Yii::$app->response->statusCode = 400;
                return 'Failed to save student information: ' . $e->getMessage();
            }

            Yii::$app->session->setFlash('toast', 'Failed to save student: ' . $e->getMessage());
            return $this->redirect(['students/index']);
        }
    }

    public function actionDisabled()
    {
        $permissions = Yii::$app->Component->CheckPermissions(self::MODULE_STUDENTS, 5)[0]; //Student Module_id and Sub Module Id
        // id  module_id feature_id role_id is_active  can_view can_add can_edit can_delete created_at name

        $classes = Yii::$app->Component->Classes();
        $sections = Yii::$app->Component->Sections();
        $student_categories = Yii::$app->db->createCommand('SELECT * FROM `student_categories`')->queryAll();
        $blood_groups = Yii::$app->db->createCommand('SELECT * FROM `blood_groups`')->queryAll();

        $where = '';
        $params = [];

        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();

            if (!empty($postData['admission_no'])) {
                $where .= " AND std.admission_no = :admission_no";
                $params[':admission_no'] = $postData['admission_no'];
            }
            if (!empty($postData['roll_no'])) {
                $where .= " AND std.roll_no = :roll_no";
                $params[':roll_no'] = $postData['roll_no'];
            }
            if (!empty($postData['name'])) {
                $where .= " AND (std.first_name LIKE :name OR std.last_name LIKE :name)";
                $params[':name'] = '%' . $postData['name'] . '%';
            }
            if (!empty($postData['class'])) {
                $where .= " AND classes.id = :class_id";
                $params[':class_id'] = $postData['class'];
            }
            if (!empty($postData['section'])) {
                $where .= " AND sections.id = :section_id";
                $params[':section_id'] = $postData['section'];
            }


            $students = Yii::$app->db->createCommand(
                "SELECT DISTINCT std.student_id, std.admission_no, CONCAT(std.first_name, ' ', std.last_name) as std_name, 
                    std.roll_no, classes.id as class_id, classes.class_name,
                    sections.id as section_id, sections.section_name, par.father_name, std.dob,
                    std.gender, std_cat.name, std.mobile_number, ds.disable_id, ds.dated, ds.disable_reason, ds.comments
                    FROM students std
                    LEFT JOIN parents par ON std.student_id = par.student_id
                    LEFT JOIN classes ON classes.id = std.class_id
                    LEFT JOIN sections ON sections.id = std.section_id
                    LEFT JOIN student_categories std_cat ON std_cat.id = std.category_id
                    LEFT JOIN disabled_students ds on std.disable_id = ds.disable_id
                    WHERE std.disable_id IS NOT  NULL AND std.school_id = '" . $this->school_id . "'  $where
                    ORDER BY std.admission_no, std.roll_no"
            )->bindValues($params)->queryAll();
            $index = 1;
            if (empty($students)) {
                echo '<tr style="text-align:center"><td colspan="11">No Record found...</td></tr>';
                exit;
            }
            // Log activity
            Yii::$app->Component->Activitylog(
                'Viewed disabled students list',
                'view',
                null,
                'students',
                ['total_disabled' => count($students), 'filters' => $postData]
            );

            foreach ($students as $student) {
                echo '
                    <tr>
                        <td class="center">' . $index++ . '
                        </td>
                        <td>' . $student['admission_no'] . '</td>
                        <td><a href="index.php?r=students/details&id=' . $student['student_id'] . '">' . $student['std_name'] . '</a>
                        </td>
                        <td>' . $student['roll_no'] . '</td>
                        <td><a href="index.php?r=academics/index&flag=classes">' . $student['class_name'] . '</a>
                            (<a href="index.php?r=academics/index&flag=sections">' . $student['section_name'] . '</a>)
                        </td>
                        <td>' . $student['father_name'] . '</td>
                        <td>' . $student['dob'] . '</td>
                        <td>' . $student['gender'] . '</td>
                        <td>' . $student['name'] . '</td>
                        <td>' . $student['mobile_number'] . '</td>';
                if ($permissions['can_edit'] == 1) {
                    echo ' <td>
                            <div class="hidden-sm hidden-xs action-buttons">
                                <a class="green"href="index.php?r=students/student&id=' . $student['student_id'] . '">
                                    <i class="ace-icon fa fa-pencil bigger-130"></i>
                                </a>
                            </div>
                        </td>';
                }

                echo '</tr>';
            }
            exit;
        }

        $students = Yii::$app->db->createCommand(
            "SELECT DISTINCT std.student_id, std.admission_no, CONCAT(std.first_name, ' ', std.last_name) as std_name, 
                    std.roll_no, classes.id as class_id, classes.class_name,
                    sections.id as section_id, sections.section_name, par.father_name, std.dob, 
                    std.gender, std_cat.name, std.mobile_number, ds.disable_id, ds.dated, ds.disable_reason, ds.comments
                    FROM students std
                    LEFT JOIN parents par ON std.student_id = par.student_id
                    LEFT JOIN classes ON classes.id = std.class_id
                    LEFT JOIN sections ON sections.id = std.section_id
                    LEFT JOIN student_categories std_cat ON std_cat.id = std.category_id
                    LEFT JOIN disabled_students ds on std.disable_id = ds.disable_id
                    WHERE std.disable_id IS NOT null AND std.school_id = '" . $this->school_id . "'
                    ORDER BY std.admission_no, std.roll_no"
        )->queryAll();

        return $this->render('disabledstudents', [
            'can' => $permissions,
            'students' => $students,
            'classes' => $classes,
            'sections' => $sections,
            'student_categories' => $student_categories,
            'blood_groups' => $blood_groups
        ]);
    }
    public function actionStudents_profile()
    {
        $role_id = Yii::$app->Component->CheckRole();
        $permissions = Yii::$app->Component->CheckPermissions(self::MODULE_STUDENTS, 1)[0];
        $session_id = Yii::$app->Component->ActiveSession();

        if ($permissions['can_view'] == '0') {
            Yii::$app->session->setFlash('toast', 'You do not have permissions for this action');
            return $this->redirect(['site/index']);
        }

        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();

            if (isset($data['view_profile']) && isset($data['student_id'])) {
                $id = $data['student_id'];

                // Simplified and optimized student query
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
                    sess.session_name,
                    c.class_name,
                    s.section_name,
                    sc.name as category_name,
                    par.father_name,
                    par.mother_name,
                    par.father_phone,
                    par.mother_phone,
                    par.father_occupation,
                    par.mother_occupation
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

                if (!$student) {
                    Yii::$app->session->setFlash('toast', 'Student not found');
                    return $this->redirect(['students/index']);
                }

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

                // Permission to disable/enable
                $can_disable = ($role_id == 1);

                // Get selected tab
                $selected = $_REQUEST['flag'] ?? 'home';

                // Log activity
                Yii::$app->Component->Activitylog(
                    'Viewed student profile: ' . $student['student_name'],
                    'view',
                    $id,
                    'students',
                    ['admission_no' => $student['admission_no'], 'tab' => $selected]
                );

                // Get attendance summary (last 30 days)
                $attendance_summary = Yii::$app->db->createCommand("
                SELECT 
                    COUNT(*) as total_days,
                    SUM(CASE WHEN attendance_type = 'present' THEN 1 ELSE 0 END) as present,
                    SUM(CASE WHEN attendance_type = 'absent' THEN 1 ELSE 0 END) as absent,
                    SUM(CASE WHEN attendance_type = 'late' THEN 1 ELSE 0 END) as late
                FROM staff_attendance
                WHERE is_student = :student_id 
                AND session_id = :session_id
                AND school_id = :school_id
                AND attendance_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
            ")->bindValues([
                    ':student_id' => $id,
                    ':session_id' => $session_id,
                    ':school_id' => $this->school_id
                ])->queryOne();

                // Get detailed weekly attendance (current week - Monday to Sunday)
                $weekStart = date('Y-m-d', strtotime('monday this week'));
                $weekEnd = date('Y-m-d', strtotime('sunday this week'));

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

                // Get student's weekly timetable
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

                // Calculate attendance percentage
                $attendance_percentage = 0;
                if ($attendance_summary && $attendance_summary['total_days'] > 0) {
                    $attendance_percentage = round(($attendance_summary['present'] / $attendance_summary['total_days']) * 100, 1);
                }

                // Get detailed fee summary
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

                // Get recent fee payments (last 5)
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

                return $this->render('student_profile', [
                    'can' => $permissions,
                    'can_disable' => $can_disable,
                    'selected' => $selected,
                    'student' => $student,
                    'attendance_summary' => $attendance_summary,
                    'attendance_percentage' => $attendance_percentage,
                    'weekly_attendance' => $weekly_attendance,
                    'weekly_timetable' => $weekly_timetable,
                    'fee_summary' => $fee_summary,
                    'recent_payments' => $recent_payments,
                    'isStudentRole' => false
                ]);
            } else {

                Yii::$app->session->setFlash('toast', 'Unauthorized Access');
                return $this->redirect(['students/index']);
            }
        } else {

            Yii::$app->session->setFlash('toast', 'You do not have permissions for this action');
            return $this->redirect(['students/index']);
        }
    }

    /**
     * My Profile - Student's own profile page (GET request for student role only)
     */
    public function actionMyprofile()
    {
        try {
            $role_id = Yii::$app->Component->CheckRole();
            $permissions = Yii::$app->Component->CheckPermissions(105)[0];
            $session_id = Yii::$app->Component->ActiveSession();

            if ($permissions['can_view'] == '0') {
                echo '<div style="padding: 20px; background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 4px; margin: 20px;">';
                echo '<h3>Permission Denied</h3>';
                echo '<p>You do not have permissions to view this page.</p>';
                echo '<a href="index.php?r=site/index" style="color: #004085;">Go to Dashboard</a>';
                echo '</div>';
                return;
            }

            // Get user info from session
            $user_array = Yii::$app->session->get('user_array');
            $user_id = $user_array['id'] ?? null;
            $user_role_id = $user_array['role_id'] ?? null;

            // Get role name to verify student role
            $roleName = null;
            if ($user_role_id) {
                $roleData = Yii::$app->db->createCommand(
                    "SELECT name as role_name FROM roles WHERE id = :role_id"
                )->bindValue(':role_id', $user_role_id)->queryOne();
                $roleName = $roleData ? strtolower($roleData['role_name']) : null;
            }

            $isStudentRole = ($roleName === 'student' || $roleName === 'students');

            if (!$isStudentRole) {
                echo '<div style="padding: 20px; background: #fff3cd; color: #856404; border: 1px solid #ffc107; border-radius: 4px; margin: 20px;">';
                echo '<h3>Access Restricted</h3>';
                echo '<p>This page is only for students. Please use the regular profile view.</p>';
                echo '<p><strong>Your Role:</strong> ' . htmlspecialchars($roleName ?? 'Unknown') . '</p>';
                echo '<a href="index.php?r=students/index" style="color: #004085;">Go to Students</a>';
                echo '</div>';
                return;
            }

            // Get student_id from system_users.referance
            $studentData = Yii::$app->db->createCommand(
                "SELECT referance as student_id FROM system_users 
                 WHERE id = :user_id 
                 AND role_id = :role_id
                 LIMIT 1"
            )->bindValues([
                ':user_id' => $user_id,
                ':role_id' => $user_role_id
            ])->queryOne();

            if (!$studentData || empty($studentData['student_id'])) {
                echo '<div style="padding: 20px; background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 4px; margin: 20px;">';
                echo '<h3>Student Record Not Found</h3>';
                echo '<p>No student record found for your account. Please contact administrator.</p>';
                echo '<p><strong>User ID:</strong> ' . htmlspecialchars($user_id) . '</p>';
                echo '<p><strong>Role ID:</strong> ' . htmlspecialchars($user_role_id) . '</p>';
                echo '<a href="index.php?r=site/index" style="color: #004085;">Go to Dashboard</a>';
                echo '</div>';
                return;
            }

            $id = $studentData['student_id'];

            // Fetch student profile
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
                sess.session_name,
                c.class_name,
                s.section_name,
                sc.name as category_name,
                par.father_name,
                par.mother_name,
                par.father_phone,
                par.mother_phone,
                par.father_occupation,
                par.mother_occupation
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

            if (!$student) {
                echo '<div style="padding: 20px; background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 4px; margin: 20px;">';
                echo '<h3>Student Record Not Found</h3>';
                echo '<p>Student record not found in database.</p>';
                echo '<p><strong>Student ID:</strong> ' . htmlspecialchars($id) . '</p>';
                echo '<a href="index.php?r=site/index" style="color: #004085;">Go to Dashboard</a>';
                echo '</div>';
                return;
            }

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

            // Students cannot disable themselves
            $can_disable = false;

            // Get selected tab
            $selected = $_REQUEST['flag'] ?? 'home';

            // Log activity
            Yii::$app->Component->Activitylog(
                'Student viewed own profile: ' . $student['student_name'],
                'view',
                $id,
                'students',
                ['admission_no' => $student['admission_no'], 'tab' => $selected, 'is_own_profile' => true]
            );

            // Get attendance summary (last 30 days)
            $attendance_summary = Yii::$app->db->createCommand("
                SELECT 
                    COUNT(*) as total_days,
                    SUM(CASE WHEN attendance_type = 'present' THEN 1 ELSE 0 END) as present,
                    SUM(CASE WHEN attendance_type = 'absent' THEN 1 ELSE 0 END) as absent,
                    SUM(CASE WHEN attendance_type = 'late' THEN 1 ELSE 0 END) as late
                FROM staff_attendance
                WHERE is_student = :student_id 
                AND session_id = :session_id
                AND school_id = :school_id
                AND attendance_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
            ")->bindValues([
                ':student_id' => $id,
                ':session_id' => $session_id,
                ':school_id' => $this->school_id
            ])->queryOne();

            // Get detailed weekly attendance (current week - Monday to Sunday)
            $weekStart = date('Y-m-d', strtotime('monday this week'));
            $weekEnd = date('Y-m-d', strtotime('sunday this week'));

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

            // Get student's weekly timetable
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

            // Calculate attendance percentage
            $attendance_percentage = 0;
            if ($attendance_summary && $attendance_summary['total_days'] > 0) {
                $attendance_percentage = round(($attendance_summary['present'] / $attendance_summary['total_days']) * 100, 1);
            }

            // Get detailed fee summary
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

            // Get recent fee payments (last 5)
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

            return $this->render('student_profile', [
                'can' => $permissions,
                'can_disable' => $can_disable,
                'selected' => $selected,
                'student' => $student,
                'attendance_summary' => $attendance_summary,
                'attendance_percentage' => $attendance_percentage,
                'weekly_attendance' => $weekly_attendance,
                'weekly_timetable' => $weekly_timetable,
                'fee_summary' => $fee_summary,
                'recent_payments' => $recent_payments,
                'isStudentRole' => true
            ]);
        } catch (\Exception $e) {
            // Display error directly for debugging
            echo '<html><head><title>My Profile - Error</title>';
            echo '<link rel="stylesheet" href="web/css/bootstrap.min.css">';
            echo '<style>
                body { padding: 20px; font-family: Arial, sans-serif; background: #f5f5f5; }
                .error-container { max-width: 900px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
                .error-header { background: #dc3545; color: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; }
                .error-header h1 { margin: 0; font-size: 24px; }
                .error-details { background: #f8d7da; border-left: 4px solid #dc3545; padding: 15px; margin: 15px 0; }
                .debug-info { background: #f8f9fa; padding: 15px; border-radius: 4px; margin: 15px 0; font-family: monospace; font-size: 12px; }
                .btn { display: inline-block; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 4px; margin: 5px; }
                .btn:hover { background: #0056b3; }
                .btn-danger { background: #dc3545; }
                .btn-danger:hover { background: #c82333; }
            </style></head><body>';

            echo '<div class="error-container">';
            echo '<div class="error-header">';
            echo '<h1><i class="fa fa-exclamation-triangle"></i> My Profile - Error Occurred</h1>';
            echo '<p style="margin: 5px 0 0 0;">An error occurred while loading your profile</p>';
            echo '</div>';

            echo '<div class="error-details">';
            echo '<h4 style="margin-top: 0;">Error Message:</h4>';
            echo '<p><strong>' . htmlspecialchars($e->getMessage()) . '</strong></p>';
            echo '</div>';

            echo '<div class="debug-info">';
            echo '<h4>Debug Information:</h4>';
            echo '<p><strong>File:</strong> ' . htmlspecialchars($e->getFile()) . '</p>';
            echo '<p><strong>Line:</strong> ' . htmlspecialchars($e->getLine()) . '</p>';
            echo '<p><strong>Time:</strong> ' . date('Y-m-d H:i:s') . '</p>';
            echo '<p><strong>User ID:</strong> ' . htmlspecialchars($user_id ?? 'N/A') . '</p>';
            echo '<p><strong>Role ID:</strong> ' . htmlspecialchars($user_role_id ?? 'N/A') . '</p>';
            echo '<p><strong>Role Name:</strong> ' . htmlspecialchars($roleName ?? 'N/A') . '</p>';
            echo '<p><strong>School ID:</strong> ' . htmlspecialchars($this->school_id ?? 'N/A') . '</p>';
            echo '<p><strong>Session ID:</strong> ' . htmlspecialchars($session_id ?? 'N/A') . '</p>';
            echo '</div>';

            echo '<div class="debug-info">';
            echo '<h4>Stack Trace:</h4>';
            echo '<pre style="background: white; padding: 15px; border-radius: 4px; max-height: 400px; overflow-y: auto; font-size: 11px;">';
            echo htmlspecialchars($e->getTraceAsString());
            echo '</pre>';
            echo '</div>';

            echo '<div style="text-align: center; margin-top: 20px;">';
            echo '<a href="index.php?r=site/index" class="btn">Go to Dashboard</a>';
            echo '<a href="javascript:history.back()" class="btn btn-danger">Go Back</a>';
            echo '</div>';

            echo '</div>';
            echo '</body></html>';

            // Log error
            Yii::error('My Profile Error: ' . $e->getMessage(), __METHOD__);
            Yii::error('Stack Trace: ' . $e->getTraceAsString(), __METHOD__);

            return;
        }
    }
    public function actionDisablestudent()
    {
        $session_id = Yii::$app->Component->ActiveSession();

        if ($session_id == -1) {
            Yii::$app->session->setFlash('toast', 'No Active Session Found...');
            return $this->redirect(['students/index']);
        }

        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();

            $transaction = Yii::$app->db->beginTransaction();
            try {
                if (isset($data['disable'])) {

                    //{"student_id":"2","disable":"2","disable_reason":"Test","disable_datetime":"2024-11-13T22:05","disable_comments":"initial test"}
                    Yii::$app->db->createCommand()
                        ->insert('disabled_students', [
                            'student_id' => $data['student_id'],
                            'dated' => $data['disable_datetime'],
                            'disable_reason' => $data['disable_reason'],
                            'comments' => $data['disable_comments'],
                            'school_id' => $this->school_id,
                            'session_id' => $session_id,
                        ])
                        ->execute();

                    $disable_id = Yii::$app->db->getLastInsertID();
                    Yii::$app->db->createCommand()
                        ->update('students', ['disable_id' => $disable_id], ['student_id' => $data['student_id']])
                        ->execute();

                    $transaction->commit();

                    // Log activity
                    Yii::$app->Component->Activitylog(
                        'Disabled student',
                        'update',
                        $data['student_id'],
                        'students',
                        ['disable_reason' => $data['disable_reason'], 'comments' => $data['disable_comments']]
                    );

                    Yii::$app->session->setFlash('toast', 'Student disabled successfully!');
                    return $this->redirect(['students/index']);
                }
                if (isset($data['enable'])) {
                    //{"student_id":"1","enable":"1","disable_datetime":"2024-11-13T22:06","enable_comments":"ok"}
                    Yii::$app->db->createCommand()
                        ->update(
                            'disabled_students',
                            [
                                'active_comments' => $data['enable_comments'],
                                'active_time' => $data['enable_datetime']
                            ],
                            [
                                'disable_id' => $data['disable_id'],
                                'session_id' => $session_id,
                                'school_id' => $this->school_id,
                            ]
                        )
                        ->execute();

                    $disable_id = Yii::$app->db->getLastInsertID();
                    Yii::$app->db->createCommand()
                        ->update('students', ['disable_id' => null], ['student_id' => $data['student_id']])
                        ->execute();

                    $transaction->commit();

                    // Log activity
                    Yii::$app->Component->Activitylog(
                        'Enabled student',
                        'update',
                        $data['student_id'],
                        'students',
                        ['enable_comments' => $data['enable_comments']]
                    );

                    Yii::$app->session->setFlash('toast', 'Student enabled successfully!');
                    return $this->redirect(['students/index']);
                }
            } catch (\Exception $e) {
                $transaction->rollBack();
                Yii::$app->session->setFlash('toast', 'Failed to disable student: ' . $e->getMessage());
                return $this->redirect(['students/index']);
            }
        } else {
            return $this->redirect(['students/index']);
        }
    }
    public function actionUpload_documents($id)
    {
        $session_id = Yii::$app->Component->ActiveSession();
        $document_path = Yii::$app->Component->SaveingPath('student', 'document');
        $flag = 'documents';
        $student_id = $id;

        if ($session_id == -1) {
            Yii::$app->session->setFlash('toast', 'No Active Session Found...');
            return $this->redirect(['students/students_profile', 'id' => $student_id, 'flag' => $flag]);
        }

        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();
            $transaction = Yii::$app->db->beginTransaction();

            try {
                for ($i = 1; $i <= 4; $i++) {
                    $documentTitle = $data["document_{$i}_title"] ?? null;
                    $documentFile = UploadedFile::getInstanceByName("document_{$i}_file");

                    if ($documentTitle) {
                        $existingDocument = Yii::$app->db->createCommand(
                            "SELECT id, file FROM documents
                                    WHERE student_id = :student_id
                                    AND title = :title AND session_id = :session_id
                                    AND school_id = :school_id"
                        )
                            ->bindValue(':student_id', $student_id)
                            ->bindValue(':title', $documentTitle)
                            ->bindValue(':session_id', $session_id)
                            ->bindValue(':school_id', $this->school_id)
                            ->queryOne();

                        if ($existingDocument) {
                            $documentFilePath = $existingDocument['file'];
                            if ($documentFile) {
                                $documentFilePath =  uniqid() . '.' . $documentFile->extension;
                                $documentFile->saveAs($document_path . $documentFilePath);
                            }

                            Yii::$app->db->createCommand()->update('documents', [
                                'file' => $documentFilePath,
                                'updated_at' => date('Y-m-d H:i:s'),
                            ], 'id = :id', [':id' => $existingDocument['id']])->execute();
                        } else {
                            if ($documentFile) {
                                $documentFilePath =  uniqid() . '.' . $documentFile->extension;
                                $documentFile->saveAs($document_path . $documentFilePath);
                            }

                            Yii::$app->db->createCommand()->insert('documents', [
                                'student_id' => $student_id,
                                'title' => $documentTitle,
                                'file' => $documentFilePath,
                                'session_id' => $session_id,
                                'school_id' => $this->school_id,
                                'created_at' => date('Y-m-d H:i:s'),
                            ])->execute();
                        }
                    }
                }
                $transaction->commit();

                // Log activity
                Yii::$app->Component->Activitylog(
                    'Uploaded student documents',
                    'create',
                    $student_id,
                    'students',
                    ['student_id' => $student_id, 'document_count' => 4]
                );

                Yii::$app->session->setFlash('toast', 'Student documents saved successfully!');
                return $this->redirect(['students/students_profile', 'id' => $student_id, 'flag' => $flag]);
            } catch (\Exception $e) {
                $transaction->rollBack();
                Yii::$app->session->setFlash('toast', 'Failed to save student documents: ' . $e->getMessage());
                return $this->redirect(['students/students_profile', 'id' => $student_id, 'flag' => $flag]);
            }
        }
    }
    public function actionImport()
    {

        $session_id = Yii::$app->Component->ActiveSession();

        if ($session_id == -1) {
            Yii::$app->session->setFlash('toast', 'No Active Session Found...');
            return $this->redirect(['students/index']);
        }
        $permissions = Yii::$app->Component->CheckPermissions(self::MODULE_STUDENTS, 2)[0];

        if ($permissions['can_view'] == '0') {
            Yii::$app->session->setFlash('toast', 'You do not have Permission for this action');
            return $this->redirect(['site/index']);
        }
        $classes = Yii::$app->db->createCommand("SELECT * FROM classes where school_id = '" . $this->school_id . "'")->queryAll();
        $sections = Yii::$app->db->createCommand("SELECT * FROM sections where school_id = '" . $this->school_id . "'")->queryAll();

        if (Yii::$app->request->isPost) {

            $post = Yii::$app->request->post();

            Yii::$app->response->format = Response::FORMAT_JSON;

            if (isset($_FILES['importfile']['tmp_name']) && $_FILES['importfile']['type'] === 'text/csv') {
                $handle = fopen($_FILES['importfile']['tmp_name'], "r");
                $dataRows = [];
                $headers = fgetcsv($handle, 1000, ",");

                // Prepare data array from CSV
                while (($row = fgetcsv($handle, 1000, ",")) !== false) {
                    $dataRows[] = array_combine($headers, $row);
                }
                fclose($handle);
                $transaction = Yii::$app->db->beginTransaction();
                try {
                    foreach ($dataRows as $data) {
                        $data['date_of_birth'] = isset($data['date_of_birth']) ? date('Y-m-d', strtotime($data['date_of_birth'])) : null;
                        $data['measurement_date'] = isset($data['measurement_date']) ? date('Y-m-d', strtotime($data['measurement_date'])) : null;

                        $category = Yii::$app->db->createCommand('SELECT * FROM `student_categories` WHERE name = "' . $data['category'] . '"')->queryOne();
                        $group = Yii::$app->db->createCommand('SELECT * FROM `blood_groups` WHERE name = "' . $data['blood_group'] . '"')->queryOne();


                        // Check if student already exists based on admission_no
                        $student = (new \yii\db\Query())
                            ->select('student_id')
                            ->from('students')
                            ->where(['admission_no' => $data['admission_no']])
                            ->one();

                        // Map CSV data to database fields for students, parents, and other related tables
                        $studentData = [
                            'admission_no' => $data['admission_no'],
                            'roll_no' => $data['roll_no'],
                            'class_id' => $post['class_id'] ?? null,
                            'section_id' => $post['section_id'] ?? null,
                            'first_name' => $data['first_name'],
                            'last_name' => $data['last_name'],
                            'gender' => $data['gender'],
                            'dob' => $data['date_of_birth'],
                            'religion' => $data['religion'],
                            'caste' => $data['caste'],
                            'mobile_number' => $data['mobile_no'],
                            'email' => $data['email'],
                            'admission_date' => $data['admission_date'],
                            'blood_group_id' => $group['id'] ?? null,
                            'house_id' => $data['student_house'],
                            'height' => $data['height'],
                            'weight' => $data['weight'],
                            'category_id' => $category['id'] ?? null,
                            'session_id' => $session_id ?? null,
                            'school_id' => $this->school_id
                        ];

                        if ($student) {
                            // Update existing student record
                            Yii::$app->db->createCommand()->update('students', $studentData, ['student_id' => $student['student_id']])->execute();
                            $student_id = $student['student_id'];
                        } else {
                            // Insert new student record
                            Yii::$app->db->createCommand()->insert('students', $studentData)->execute();
                            $student_id = Yii::$app->db->getLastInsertID();
                        }

                        // Prepare and insert/update related parent, guardian, and miscellaneous data
                        $parentData = [
                            'student_id' => $student_id,
                            'father_name' => $data['father_name'],
                            'father_phone' => $data['father_phone'],
                            'father_occupation' => $data['father_occupation'],
                            'mother_name' => $data['mother_name'],
                            'mother_phone' => $data['mother_phone'],
                            'mother_occupation' => $data['mother_occupation'],
                            'school_id' => $this->school_id
                        ];

                        Yii::$app->db->createCommand()->upsert('parents', $parentData)->execute();

                        $guardianData = [
                            'student_id' => $student_id,
                            'guardian_name' => $data['guardian_name'],
                            'guardian_is' => $data['guardian_is'],
                            'relation' => $data['guardian_relation'],
                            'guardian_phone' => $data['guardian_phone'],
                            'guardian_occupation' => $data['guardian_occupation'],
                            'guardian_email' => $data['guardian_email'],
                            'guardian_address' => $data['guardian_address'],
                            'school_id' => $this->school_id
                        ];

                        Yii::$app->db->createCommand()->upsert('guardians', $guardianData)->execute();

                        $miscellaneousData = [
                            'student_id' => $student_id,
                            'bank_account_number' => $data['bank_account_no'],
                            'bank_name' => $data['bank_name'],
                            'ifsc_code' => $data['ifsc_code'],
                            'national_id_number' => $data['national_identification_no'],
                            'local_id_number' => $data['local_identification_no'],
                            'rte' => $data['rte'] ?? 0,
                            'previous_school' => $data['previous_school'],
                            'additional_note' => $data['note'],
                            'school_id' => $this->school_id
                        ];

                        Yii::$app->db->createCommand()->upsert('miscellaneous', $miscellaneousData)->execute();
                    }

                    $transaction->commit();

                    // Log activity
                    Yii::$app->Component->Activitylog(
                        'Imported students from CSV',
                        'import',
                        null,
                        'students',
                        ['students_imported' => count($dataRows), 'class_id' => $post['class_id'], 'section_id' => $post['section_id']]
                    );

                    return $this->redirect(['students/index']);
                } catch (\Exception $e) {
                    $transaction->rollBack();
                    return ['status' => 'toast', 'message' => 'Failed to import data: ' . $e->getMessage()];
                }
            } else {
                return ['status' => 'toast', 'message' => 'Invalid file type or upload failed'];
            }
        }

        return $this->render('std_import', [
            'can' => $permissions,
            'classes' => $classes,
            'sections' => $sections
        ]);
    }
    public function actionDownloadcsv()
    {
        // Log activity
        Yii::$app->Component->Activitylog(
            'Downloaded student CSV template',
            'export',
            null,
            'students',
            ['template_type' => 'import_template', 'records' => 100]
        );

        ob_start();
        Yii::$app->response->format = Response::FORMAT_RAW;
        $headers = Yii::$app->response->headers;
        $headers->add('Content-Type', 'text/csv; charset=UTF-8');
        $headers->add('Content-Disposition', 'attachment;filename="pakistani_student_data.csv"');
        $headers->add('Cache-Control', 'max-age=0');

        // Sample data with default values
        $sampleData = [
            "admission_no" => "PK1000",
            "roll_no" => "300",
            "first_name" => "Ahmad",
            "middlename" => "",
            "last_name" => "Ali",
            "gender" => "Male",
            "date_of_birth" => date("Y-m-d", strtotime("-10 years")), // default DOB
            "category" => "General",
            "religion" => "Islam",
            "caste" => "Malik",
            "mobile_no" => "03001234567",
            "email" => "ahmad.ali@gmail.com",
            "admission_date" => date("Y-m-d"), // current date for admission
            "blood_group" => rand(1, 8), // blood group in range 1-8
            "student_house" => "Iqbal",
            "height" => "4'5\"",
            "weight" => "40 kg",
            "measurement_date" => date("Y-m-d", strtotime("-1 year")), // measurement date one year ago
            "father_name" => "Mohammad Ali",
            "father_phone" => "03111234567",
            "father_occupation" => "Engineer",
            "mother_name" => "Ayesha Ali",
            "mother_phone" => "03211234567",
            "mother_occupation" => "Teacher",
            "guardian_is" => "Father",
            "guardian_name" => "Mohammad Ali",
            "guardian_relation" => "Father",
            "guardian_email" => "mohammad.ali@gmail.com",
            "guardian_phone" => "03111234567",
            "guardian_occupation" => "Engineer",
            "guardian_address" => "Rawalpindi, Punjab",
            "current_address" => "Islamabad, Punjab",
            "permanent_address" => "Rawalpindi, Punjab",
            "bank_account_no" => "1234567890",
            "bank_name" => "HBL",
            "ifsc_code" => "HBL0012345",
            "national_identification_no" => "35201-1234567-8",
            "local_identification_no" => "PK1234567890",
            "rte" => "Yes",
            "previous_school" => "Beaconhouse School",
            "note" => "N/A"
        ];

        // Generate multiple rows with real-time data variations
        $studentData = [];
        $cities = ["Rawalpindi", "Islamabad"];
        $firstNames = ["Ahmad", "Adeel", "Zara", "Fatima", "Usman", "Sara"];
        $lastNames = ["Ali", "Khan", "Malik", "Qureshi", "Shaikh", "Butt"];

        for ($i = 0; $i < 100; $i++) {
            $city = $cities[$i % 2];
            $studentData[] = array_merge($sampleData, [
                'admission_no' => "PK" . (1000 + $i),
                'roll_no' => 300 + $i,
                'first_name' => $firstNames[$i % 6],
                'last_name' => $lastNames[$i % 6],
                'mobile_no' => "0300" . str_pad(rand(1000000, 9999999), 7, '0', STR_PAD_LEFT),
                'email' => strtolower($firstNames[$i % 6]) . $i . "@gmail.com",
                'date_of_birth' => date("Y-m-d", strtotime("-" . rand(6, 18) . " years")),
                'admission_date' => date("Y-m-d", strtotime("-" . rand(0, 3) . " years")),
                'measurement_date' => date("Y-m-d", strtotime("-" . rand(1, 2) . " years")),
                'blood_group' => rand(1, 8),
                'father_phone' => "0311" . str_pad(rand(1000000, 9999999), 7, '0', STR_PAD_LEFT),
                'mother_phone' => "0321" . str_pad(rand(1000000, 9999999), 7, '0', STR_PAD_LEFT),
                'guardian_phone' => "0311" . str_pad(rand(1000000, 9999999), 7, '0', STR_PAD_LEFT),
                'national_identification_no' => "35201-" . str_pad(rand(1000000, 9999999), 7, '0', STR_PAD_LEFT) . "-8",
                'guardian_address' => "$city, Punjab",
                'current_address' => "$city, Punjab",
                'permanent_address' => "$city, Punjab"
            ]);
        }

        // Open output for writing CSV
        $output = fopen('php://output', 'w');
        fputcsv($output, array_keys($sampleData)); // Write headers
        foreach ($studentData as $data) {
            fputcsv($output, $data); // Write each row
        }

        fclose($output);
        return ob_get_clean();
    }
    public function actionCategories()
    {
        $permissions = Yii::$app->Component->CheckPermissions(1, 3)[0]; //Student Module_id and Sub Module Id
        // id  module_id feature_id role_id is_active  can_view can_add can_edit can_delete created_at name

        $student_categories = Yii::$app->db->createCommand('SELECT * FROM `student_categories`')->queryAll();

        $where = '';
        $params = [
            ':def' => 1,
        ];

        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            // echo json_encode($postData);
            // exit;
            try {
                $transaction    = Yii::$app->db->beginTransaction();


                if (isset($postData['delete_row'])) {

                    if (isset($postData['id']) && !empty($postData['id'])) {
                        $id = $postData['id'];

                        // Get category name before deleting
                        $category = Yii::$app->db->createCommand('SELECT name FROM student_categories WHERE id = :id')
                            ->bindValue(':id', $id)->queryOne();

                        Yii::$app->db->createCommand()->delete('student_categories', ['id' => $id])->execute();
                        $transaction->commit();

                        // Log activity
                        Yii::$app->Component->Activitylog(
                            'Deleted student category: ' . ($category['name'] ?? 'Unknown'),
                            'delete',
                            $id,
                            'students',
                            ['category_id' => $id]
                        );

                        Yii::$app->session->setFlash('toast', 'Deleted successfully.');
                        return $this->redirect(['students/categories']);
                    }
                } elseif (isset($postData['category_name'])) {

                    $purposeData = [
                        'name' => $postData['category_name'],
                        'description' => $postData['category_description'],
                        'school_id' => $this->school_id
                    ];
                    $isUpdate = isset($postData['category_id']) && !empty($postData['category_id']);

                    if ($isUpdate) {
                        Yii::$app->db->createCommand()->update('student_categories', $purposeData, ['id' => $postData['category_id']])->execute();

                        // Log activity
                        Yii::$app->Component->Activitylog(
                            'Updated student category: ' . $postData['category_name'],
                            'update',
                            $postData['category_id'],
                            'students',
                            ['category_name' => $postData['category_name']]
                        );
                    } else {
                        Yii::$app->db->createCommand()->insert('student_categories', $purposeData)->execute();
                        $categoryId = Yii::$app->db->getLastInsertID();

                        // Log activity
                        Yii::$app->Component->Activitylog(
                            'Created student category: ' . $postData['category_name'],
                            'create',
                            $categoryId,
                            'students',
                            ['category_name' => $postData['category_name']]
                        );
                    }
                }

                Yii::$app->session->setFlash('toast', 'Setup Saved');
                $transaction->commit();

                return $this->redirect(['students/categories']);
            } catch (\Exception $e) {
                $transaction->rollBack();
                Yii::$app->session->setFlash('toast', 'Failed to save record: ' . $e->getMessage());
                return $this->redirect(['students/categories']);
            }
        }

        return $this->render('categories', [
            'can' => $permissions,
            'student_categories' => $student_categories,
        ]);
    }

    public function actionGetPrintDesigns()
    {
        if (Yii::$app->request->isPost) {
            // Get all documents with print designs from documentation library
            $designs = Yii::$app->db->createCommand("
                SELECT d.id, d.title, d.doc_type, pd.title as design_title
                FROM documentations d
                LEFT JOIN print_designs pd ON d.print_design_id = pd.id
                WHERE d.school_id = :school_id 
                AND d.print_design_id IS NOT NULL
                ORDER BY d.title ASC
            ")->bindValue(':school_id', $this->school_id)->queryAll();

            Yii::$app->response->format = Response::FORMAT_JSON;
            return json_encode($designs);
        }
    }

    public function actionPrintStudent()
    {
        try {
            $student_id = Yii::$app->request->get('student_id');
            $doc_id = Yii::$app->request->get('design_id'); // This is actually document ID

            // Validate parameters
            if (!$student_id || !$doc_id) {
                return $this->renderError('Missing required parameters: student_id or design_id');
            }

            // Get student details
            $student = Yii::$app->db->createCommand("
                SELECT s.*, 
                       c.class_name, 
                       sec.section_name,
                       CONCAT(c.class_name, ' - ', sec.section_name) as class_section,
                       COALESCE( CONCAT(s.first_name, ' ', s.last_name), 'Unknown') as std_name
                FROM students s
                LEFT JOIN classes c ON s.class_id = c.id
                LEFT JOIN sections sec ON s.section_id = sec.id
                WHERE s.student_id = :student_id AND s.school_id = :school_id
            ")->bindValues([
                ':student_id' => $student_id,
                ':school_id' => $this->school_id
            ])->queryOne();

            if (!$student) {
                return $this->renderError("Student not found with ID: {$student_id} for school: {$this->school_id}");
            }

            // Debug: Log what columns we got
            if (YII_DEBUG) {
                Yii::info('Student columns: ' . implode(', ', array_keys($student)), __METHOD__);
            }

            // Get document from documentation library
            $document = Yii::$app->db->createCommand("
                SELECT d.*, pd.design_data as content, pd.title as design_title
                FROM documentations d
                LEFT JOIN print_designs pd ON d.print_design_id = pd.id
                WHERE d.id = :id AND d.school_id = :school_id
            ")->bindValues([
                ':id' => $doc_id,
                ':school_id' => $this->school_id
            ])->queryOne();

            if (!$document) {
                return $this->renderError("Document not found with ID: {$doc_id} for school: {$this->school_id}");
            }

            if (!$document['print_design_id']) {
                return $this->renderError("Document '{$document['title']}' does not have a print design assigned. Please assign a print design in Documentation Library.");
            }

            if (empty($document['content'])) {
                return $this->renderError("Print design has no content. Please edit the design in Documentation Library.");
            }

            // Prepare data for template replacement with student data
            // Note: Documentation system uses {{placeholder}} format (double curly braces)
            $replacements = [
                '{{student_name}}' => $this->getStudentField($student, ['std_name', 'student_name', 'name'], 'N/A'),
                '{{admission_no}}' => $this->getStudentField($student, ['admission_no', 'admission_number'], ''),
                '{{roll_no}}' => $this->getStudentField($student, ['roll_no', 'roll_number'], ''),
                '{{class}}' => $student['class_section'] ?? $this->getStudentField($student, ['class_name'], ''),
                '{{father_name}}' => $this->getStudentField($student, ['father_name', 'guardian_name'], ''),
                '{{mother_name}}' => $this->getStudentField($student, ['mother_name'], ''),
                '{{dob}}' => $this->getStudentField($student, ['dob', 'date_of_birth'], ''),
                '{{gender}}' => $this->getStudentField($student, ['gender'], ''),
                '{{mobile_number}}' => $this->getStudentField($student, ['mobile_number', 'phone', 'contact_number'], ''),
                '{{email}}' => $this->getStudentField($student, ['email', 'email_address'], ''),
                '{{address}}' => $this->getStudentField($student, ['current_address', 'address', 'permanent_address'], ''),
                '{{date}}' => date('F d, Y'),
                '{{current_date}}' => date('F d, Y'),
                '{{current_time}}' => date('h:i A'),
            ];

            // Replace placeholders in design content (JSON format)
            $designData = $document['content'];
            foreach ($replacements as $placeholder => $value) {
                $designData = str_replace($placeholder, $value, $designData);
            }

            // Store processed design data back
            $document['design_data'] = $designData;

            // Log activity
            Yii::$app->Component->Activitylog(
                'Printed student document: ' . ($document['title'] ?? 'Unknown'),
                'export',
                $student_id,
                'students',
                [
                    'student_name' => $student['std_name'] ?? 'Unknown',
                    'admission_no' => $student['admission_no'] ?? '',
                    'document_title' => $document['title'] ?? '',
                    'design_title' => $document['design_title'] ?? ''
                ]
            );

            // Render the print view
            return $this->renderPartial('print_student', [
                'document' => $document,
                'student' => $student
            ]);
        } catch (\Exception $e) {
            // Log the error
            Yii::error('Print Student Error: ' . $e->getMessage(), __METHOD__);
            return $this->renderError('An error occurred: ' . $e->getMessage());
        }
    }

    /**
     * Helper method to safely get student field with fallback options
     */
    private function getStudentField($student, $fieldNames, $default = '')
    {
        foreach ($fieldNames as $fieldName) {
            if (isset($student[$fieldName]) && !empty($student[$fieldName])) {
                return $student[$fieldName];
            }
        }
        return $default;
    }

    private function renderError($message)
    {
        return '<!DOCTYPE html>
        <html>
        <head>
            <title>Print Error</title>
            <style>
                body { font-family: Arial, sans-serif; padding: 40px; background: #f5f5f5; }
                .error-container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
                .error-icon { color: #d9534f; font-size: 48px; text-align: center; margin-bottom: 20px; }
                h2 { color: #d9534f; margin: 0 0 15px 0; }
                p { color: #666; line-height: 1.6; }
                .btn { display: inline-block; padding: 10px 20px; background: #337ab7; color: white; text-decoration: none; border-radius: 4px; margin-top: 20px; }
                .btn:hover { background: #286090; }
                .debug-info { background: #f8f9fa; padding: 15px; border-left: 4px solid #d9534f; margin-top: 20px; font-size: 13px; }
            </style>
        </head>
        <body>
            <div class="error-container">
                <div class="error-icon">⚠</div>
                <h2>Unable to Print Document</h2>
                <p>' . htmlspecialchars($message) . '</p>
                <div class="debug-info">
                    <strong>Debug Information:</strong><br>
                    Time: ' . date('Y-m-d H:i:s') . '<br>
                    Request URL: ' . htmlspecialchars(Yii::$app->request->url) . '<br>
                    School ID: ' . $this->school_id . '
                </div>
                <a href="javascript:window.close()" class="btn">Close Window</a>
                <a href="index.php?r=students/index" class="btn">Back to Students</a>
            </div>
        </body>
        </html>';
    }

    /**
     * Generate PDF for student profile
     */
    public function actionPrintStudentPdf()
    {
        // Clear any output buffer to prevent TCPDF errors
        if (ob_get_length()) {
            ob_end_clean();
        }

        // Start output buffering
        ob_start();

        try {
            // Accept POST request only for security
            if (!Yii::$app->request->isPost) {
                throw new \Exception('Invalid request method. Please use POST.');
            }

            $student_id = Yii::$app->request->post('student_id');
            $session_id = Yii::$app->Component->ActiveSession();

            if (!$student_id) {
                throw new \Exception('Student ID is required');
            }

            // Get comprehensive student details
            $student = Yii::$app->db->createCommand("
                SELECT 
                    s.*,
                    CONCAT(s.first_name, ' ', s.last_name) as full_name,
                    c.class_name,
                    sec.section_name,
                    CONCAT(c.class_name, ' - ', sec.section_name) as class_section,
                    sc.name as category_name,
                    bg.name as blood_group_name,
                    p.father_name,
                    p.father_phone,
                    p.father_occupation,
                    p.mother_name,
                    p.mother_phone,
                    p.mother_occupation,
                    g.guardian_name,
                    g.guardian_phone,
                    g.guardian_email,
                    g.guardian_address,
                    g.relation as guardian_relation,
                    m.bank_account_number,
                    m.bank_name,
                    m.ifsc_code,
                    m.national_id_number,
                    m.local_id_number,
                    m.previous_school,
                    m.additional_note,
                    sess.session_name
                FROM students s
                LEFT JOIN classes c ON s.class_id = c.id
                LEFT JOIN sections sec ON s.section_id = sec.id
                LEFT JOIN student_categories sc ON s.category_id = sc.id
                LEFT JOIN blood_groups bg ON s.blood_group_id = bg.id
                LEFT JOIN parents p ON s.student_id = p.student_id
                LEFT JOIN guardians g ON s.student_id = g.student_id
                LEFT JOIN miscellaneous m ON s.student_id = m.student_id
                LEFT JOIN session sess ON s.session_id = sess.session_id
                WHERE s.student_id = :student_id AND s.school_id = :school_id
            ")->bindValues([
                ':student_id' => $student_id,
                ':school_id' => $this->school_id
            ])->queryOne();

            if (!$student) {
                throw new \Exception('Student not found');
            }

            // Get fee summary for the student
            $fee_summary = Yii::$app->db->createCommand("
                SELECT 
                    COALESCE(SUM(fs.gross_amount), 0) as total_fee,
                    COALESCE(SUM(fs.paid_amount), 0) as total_paid,
                    COALESCE(SUM(fs.balance_amount), 0) as total_balance,
                    COALESCE(SUM(fs.discount_amount), 0) as total_discount,
                    COALESCE(SUM(fs.fine_amount), 0) as total_fine
                FROM fee_structure fs
                WHERE fs.student_id = :student_id 
                AND fs.session_id = :session_id
                AND (fs.is_deleted = 0 OR fs.is_deleted IS NULL)
            ")->bindValues([
                ':student_id' => $student_id,
                ':session_id' => $session_id
            ])->queryOne();

            // Get school information (with fallback)
            $school = [];
            try {
                $school = Yii::$app->db->createCommand(
                    "SELECT * FROM schools WHERE school_id = :school_id"
                )->bindValue(':school_id', $this->school_id)->queryOne();
            } catch (\Exception $e) {
                // Fallback: Try config table or use default
                Yii::warning('Schools table not accessible, using fallback: ' . $e->getMessage(), __METHOD__);
                $school = [
                    'school_name' => 'School Management System',
                    'address' => '',
                    'phone' => '',
                    'email' => ''
                ];
            }

            // Create custom PDF class with header and footer
            $pdf = new class($school, $student) extends \TCPDF {
                private $schoolData;
                private $studentData;

                public function __construct($school, $student)
                {
                    parent::__construct(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
                    $this->schoolData = $school;
                    $this->studentData = $student;
                }

                // Page header
                public function Header()
                {
                    $this->SetY(5);

                    // School Name (Left)
                    $this->SetFont('helvetica', 'B', 14);
                    $this->SetTextColor(51, 51, 51);
                    $this->SetXY(10, 8);
                    $this->Cell(120, 7, strtoupper($this->schoolData['school_name'] ?? 'SCHOOL MANAGEMENT SYSTEM'), 0, 0, 'L');

                    // Logo placeholder (Right)
                    $this->SetFont('helvetica', '', 8);
                    $this->SetXY(130, 8);
                    $this->Cell(60, 7, 'LOGO', 0, 0, 'R');

                    // Motto/Tagline
                    $this->SetFont('helvetica', 'I', 7);
                    $this->SetTextColor(100, 100, 100);
                    $this->SetXY(10, 15);
                    $this->Cell(190, 4, ($this->schoolData['motto'] ?? 'Excellence in Education'), 0, 0, 'C');

                    // Horizontal line below header
                    $this->SetLineStyle(array('width' => 0.5, 'color' => array(102, 126, 234)));
                    $this->Line(10, 20, 200, 20);

                    // Document title
                    $this->SetFont('helvetica', 'B', 10);
                    $this->SetTextColor(102, 126, 234);
                    $this->SetXY(10, 22);
                    $this->Cell(190, 5, 'STUDENT PROFILE REPORT', 0, 0, 'C');

                    // Bottom line
                    $this->SetLineStyle(array('width' => 0.3, 'color' => array(200, 200, 200)));
                    $this->Line(10, 28, 200, 28);
                }

                // Page footer
                public function Footer()
                {
                    $this->SetY(-15);

                    // Top line
                    $this->SetLineStyle(array('width' => 0.3, 'color' => array(200, 200, 200)));
                    $this->Line(10, $this->GetY(), 200, $this->GetY());

                    $this->SetY(-12);
                    $this->SetFont('helvetica', '', 7);
                    $this->SetTextColor(100, 100, 100);

                    // Footer text
                    $footerText = 'Generated: ' . date('d M Y, h:i A') . ' | ' .
                        ($this->schoolData['school_name'] ?? 'School') . ' | ' .
                        'Admission No: ' . ($this->studentData['admission_no'] ?? 'N/A');
                    $this->Cell(0, 5, $footerText, 0, 0, 'C');

                    // Page number (right aligned)
                    $this->SetXY(-30, -12);
                    $this->Cell(20, 5, 'Page ' . $this->getAliasNumPage() . '/' . $this->getAliasNbPages(), 0, 0, 'R');
                }
            };

            // Set document information
            $pdf->SetCreator('School Management System');
            $pdf->SetAuthor($school['school_name'] ?? 'School');
            $pdf->SetTitle('Student Profile - ' . $student['full_name']);
            $pdf->SetSubject('Student Information');

            // Set default monospaced font
            $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

            // Set margins for header/footer and content
            $pdf->SetMargins(10, 35, 10); // left, top, right
            $pdf->SetHeaderMargin(5);
            $pdf->SetFooterMargin(10);
            $pdf->SetAutoPageBreak(TRUE, 15); // Enable with bottom margin

            // Set image scale factor
            $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

            // Add a page
            $pdf->AddPage();

            // Add page border
            $pdf->SetLineStyle(array('width' => 0.8, 'color' => array(102, 126, 234)));
            $pdf->Rect(8, 30, 194, 257, 'D');

            // Set font for content
            $pdf->SetFont('helvetica', '', 8);

            // Build HTML content for PDF
            $html = $this->generateStudentPdfContent($student, $school, $fee_summary);

            // Print text using writeHTMLCell()
            $pdf->writeHTML($html, true, false, true, false, '');

            // Log activity
            Yii::$app->Component->Activitylog(
                'Generated PDF for student: ' . $student['full_name'],
                'export',
                $student_id,
                'students',
                [
                    'student_name' => $student['full_name'],
                    'admission_no' => $student['admission_no']
                ]
            );

            // Clean output buffer before PDF output
            ob_end_clean();

            // Close and output PDF document
            $filename = 'Student_Profile_' . $student['admission_no'] . '_' . date('Ymd') . '.pdf';
            $pdf->Output($filename, 'I'); // 'I' = inline display in browser

            // Exit to prevent any additional output
            Yii::$app->end();
        } catch (\Exception $e) {
            // Clean output buffer
            if (ob_get_length()) {
                ob_end_clean();
            }

            Yii::error('PDF Generation Error: ' . $e->getMessage(), __METHOD__);

            // Output error page
            echo '<!DOCTYPE html>
            <html>
            <head>
                <title>PDF Generation Error</title>
                <style>
                    body { font-family: Arial, sans-serif; padding: 40px; text-align: center; background: #f5f5f5; }
                    .error-box { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
                    h2 { color: #d9534f; margin-top: 0; }
                    .btn { display: inline-block; padding: 10px 20px; background: #337ab7; color: white; text-decoration: none; border-radius: 4px; margin: 5px; }
                </style>
            </head>
            <body>
                <div class="error-box">
                    <i style="font-size: 48px; color: #d9534f;">⚠</i>
                    <h2>PDF Generation Failed</h2>
                    <p>' . htmlspecialchars($e->getMessage()) . '</p>
                    <p><a href="javascript:window.close()" class="btn">Close Window</a></p>
                </div>
            </body>
            </html>';
            Yii::$app->end();
        }
    }

    /**
     * Generate HTML content for student PDF (Compact Table-Based Professional Design)
     */
    private function generateStudentPdfContent($student, $school, $fee_summary = [])
    {
        // Calculate age
        $age = 'N/A';
        $ageNum = 0;
        if (!empty($student['dob'])) {
            $dob = new \DateTime($student['dob']);
            $now = new \DateTime();
            $ageNum = $dob->diff($now)->y;
            $age = $ageNum . ' years';
        }

        // Get fee data
        $total_fee = $fee_summary['total_fee'] ?? 0;
        $total_paid = $fee_summary['total_paid'] ?? 0;
        $total_balance = $fee_summary['total_balance'] ?? 0;
        $total_discount = $fee_summary['total_discount'] ?? 0;

        $html = '
        <style>
            body { 
                font-family: "helvetica", "Arial", sans-serif; 
                color: #333; 
                background: #ffffff;
                font-size: 7.5px;
                line-height: 1.3;
            }
            
            /* Student Info Banner */
            .student-banner {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                padding: 8px 12px;
                margin: 2px 2px 8px 2px;
                color: white;
                border-radius: 4px;
            }
            .student-name-large {
                font-size: 13px;
                font-weight: bold;
                margin: 0;
                letter-spacing: 0.5px;
            }
            .student-meta {
                font-size: 7px;
                margin-top: 3px;
                opacity: 0.95;
            }
            
            /* Section Headers */
            .section-header {
                font-size: 8.5px;
                font-weight: bold;
                color: #ffffff;
                background: #667eea;
                padding: 4px 8px;
                margin: 8px 2px 3px 2px;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }
            
            /* Professional Tables */
            .info-table {
                width: 100%;
                border-collapse: collapse;
                margin: 3px 2px 6px 2px;
                font-size: 7px;
            }
            .info-table th {
                background: #f0f3ff;
                color: #667eea;
                font-weight: bold;
                padding: 4px 6px;
                text-align: left;
                border: 0.5px solid #d0d9f0;
                font-size: 7.5px;
            }
            .info-table td {
                padding: 3px 6px;
                border: 0.5px solid #e0e6ed;
                color: #333;
                line-height: 1.4;
            }
            .info-table td.label {
                background: #f8f9fa;
                font-weight: 600;
                width: 28%;
                color: #555;
            }
            .info-table td.value {
                width: 72%;
            }
            .info-table tr:nth-child(even) td {
                background: #fafbfc;
            }
            
            /* Two Column Table */
            .table-2col {
                width: 100%;
                border-collapse: collapse;
                margin: 3px 2px 6px 2px;
                font-size: 7px;
            }
            .table-2col td {
                padding: 3px 5px;
                border: 0.5px solid #e0e6ed;
                line-height: 1.4;
            }
            .table-2col td.label {
                background: #f8f9fa;
                font-weight: 600;
                width: 20%;
                color: #555;
            }
            .table-2col td.value {
                width: 30%;
            }
            
            /* Fee Table */
            .fee-table {
                width: 100%;
                border-collapse: collapse;
                margin: 3px 2px 6px 2px;
                font-size: 7.5px;
            }
            .fee-table td {
                padding: 4px 8px;
                border: 0.5px solid #d0d9f0;
            }
            .fee-table td.fee-label {
                background: #f0f3ff;
                font-weight: 600;
                color: #667eea;
                width: 40%;
            }
            .fee-table td.fee-value {
                background: #ffffff;
                font-weight: bold;
                width: 60%;
            }
            .fee-table tr.total-row td {
                background: #667eea;
                color: white;
                font-weight: bold;
                font-size: 8px;
            }
            
            /* Photo Box */
            .photo-box {
                float: right;
                width: 70px;
                height: 85px;
                border: 2px solid #667eea;
                background: #f8f9fa;
                text-align: center;
                padding: 28px 5px;
                margin: -65px 5px 5px 10px;
                border-radius: 4px;
                font-size: 7px;
                color: #999;
                font-weight: bold;
            }
            
            /* Status Badge */
            .status-badge {
                display: inline-block;
                padding: 2px 8px;
                border-radius: 10px;
                font-size: 7px;
                font-weight: bold;
                text-transform: uppercase;
            }
            .badge-paid {
                background: #d4edda;
                color: #155724;
            }
            .badge-pending {
                background: #f8d7da;
                color: #721c24;
            }
            
            /* Signature Section */
            .signature-table {
                width: 100%;
                margin-top: 12px;
                border-collapse: collapse;
            }
            .signature-table td {
                text-align: center;
                padding: 2px;
                vertical-align: bottom;
            }
            .sig-line {
                border-top: 1px solid #333;
                margin: 30px 8px 3px 8px;
            }
            .sig-label {
                font-size: 7px;
                font-weight: bold;
                color: #555;
            }
            
            /* Compact spacing */
            .no-space { margin: 0; padding: 0; }
        </style>';

        // Student Name Banner with Photo
        $html .= '
        <div class="student-banner">
            <div class="photo-box">PHOTO</div>
            <div class="student-name-large">' . strtoupper(htmlspecialchars($student['full_name'] ?? 'STUDENT NAME')) . '</div>
            <div class="student-meta">
                Admission No: <strong>' . htmlspecialchars($student['admission_no'] ?? 'N/A') . '</strong> | 
                Roll No: <strong>' . htmlspecialchars($student['roll_no'] ?? 'N/A') . '</strong> | 
                Class: <strong>' . htmlspecialchars($student['class_section'] ?? 'N/A') . '</strong> | 
                Session: <strong>' . htmlspecialchars($student['session_name'] ?? 'N/A') . '</strong>
            </div>
        </div>';

        // PERSONAL INFORMATION - Compact Two Column Table
        $html .= '
        <div class="section-header">📋 PERSONAL INFORMATION</div>
        <table class="table-2col">
            <tr>
                <td class="label">Full Name</td>
                <td class="value">' . htmlspecialchars($student['full_name'] ?? 'N/A') . '</td>
                <td class="label">Gender</td>
                <td class="value">' . htmlspecialchars($student['gender'] ?? 'N/A') . '</td>
            </tr>
            <tr>
                <td class="label">Date of Birth</td>
                <td class="value">' . htmlspecialchars($student['dob'] ? date('d M Y', strtotime($student['dob'])) : 'N/A') . ' (' . $age . ')</td>
                <td class="label">Blood Group</td>
                <td class="value">' . htmlspecialchars($student['blood_group_name'] ?? 'N/A') . '</td>
            </tr>
            <tr>
                <td class="label">Mobile Number</td>
                <td class="value">' . htmlspecialchars($student['mobile_number'] ?? 'N/A') . '</td>
                <td class="label">Email Address</td>
                <td class="value">' . htmlspecialchars($student['email'] ?? 'N/A') . '</td>
            </tr>
            <tr>
                <td class="label">Religion</td>
                <td class="value">' . htmlspecialchars($student['religion'] ?? 'N/A') . '</td>
                <td class="label">Caste</td>
                <td class="value">' . htmlspecialchars($student['caste'] ?? 'N/A') . '</td>
            </tr>
            <tr>
                <td class="label">Category</td>
                <td class="value">' . htmlspecialchars($student['category_name'] ?? 'N/A') . '</td>
                <td class="label">Nationality</td>
                <td class="value">Pakistani</td>
            </tr>
            <tr>
                <td class="label">Address</td>
                <td class="value" colspan="3">' . htmlspecialchars($student['guardian_address'] ?? 'N/A') . '</td>
            </tr>
        </table>';

        // PARENT INFORMATION - Compact Table
        $html .= '
        <div class="section-header">👨‍👩‍👦 PARENT INFORMATION</div>
        <table class="table-2col">
            <tr>
                <td class="label">Father Name</td>
                <td class="value">' . htmlspecialchars($student['father_name'] ?? 'N/A') . '</td>
                <td class="label">Mother Name</td>
                <td class="value">' . htmlspecialchars($student['mother_name'] ?? 'N/A') . '</td>
            </tr>
            <tr>
                <td class="label">Father Phone</td>
                <td class="value">' . htmlspecialchars($student['father_phone'] ?? 'N/A') . '</td>
                <td class="label">Mother Phone</td>
                <td class="value">' . htmlspecialchars($student['mother_phone'] ?? 'N/A') . '</td>
            </tr>
            <tr>
                <td class="label">Father Occupation</td>
                <td class="value">' . htmlspecialchars($student['father_occupation'] ?? 'N/A') . '</td>
                <td class="label">Mother Occupation</td>
                <td class="value">' . htmlspecialchars($student['mother_occupation'] ?? 'N/A') . '</td>
            </tr>
        </table>';

        // GUARDIAN INFORMATION - Compact Table
        $html .= '
        <div class="section-header">🛡️ GUARDIAN INFORMATION</div>
        <table class="table-2col">
            <tr>
                <td class="label">Guardian Name</td>
                <td class="value">' . htmlspecialchars($student['guardian_name'] ?? 'N/A') . '</td>
                <td class="label">Relation</td>
                <td class="value">' . htmlspecialchars($student['guardian_relation'] ?? 'N/A') . '</td>
            </tr>
            <tr>
                <td class="label">Guardian Phone</td>
                <td class="value">' . htmlspecialchars($student['guardian_phone'] ?? 'N/A') . '</td>
                <td class="label">Guardian Email</td>
                <td class="value">' . htmlspecialchars($student['guardian_email'] ?? 'N/A') . '</td>
            </tr>
        </table>';

        // FEE INFORMATION - Professional Fee Table
        $paymentStatus = $total_balance > 0 ? 'Pending' : 'Paid';
        $statusBadgeClass = $total_balance > 0 ? 'badge-pending' : 'badge-paid';

        $html .= '
        <div class="section-header">💰 FEE SUMMARY</div>
        <table class="fee-table">
            <tr>
                <td class="fee-label">Total Fee Amount</td>
                <td class="fee-value">Rs. ' . number_format($total_fee, 2) . '</td>
            </tr>
            <tr>
                <td class="fee-label">Total Paid Amount</td>
                <td class="fee-value" style="color: #28a745;">Rs. ' . number_format($total_paid, 2) . '</td>
            </tr>
            <tr>
                <td class="fee-label">Discount Applied</td>
                <td class="fee-value" style="color: #17a2b8;">Rs. ' . number_format($total_discount, 2) . '</td>
            </tr>
            <tr class="total-row">
                <td>Outstanding Balance</td>
                <td>Rs. ' . number_format($total_balance, 2) . ' <span class="status-badge ' . $statusBadgeClass . '">' . $paymentStatus . '</span></td>
            </tr>
        </table>';

        // Additional Information (if exists)
        if (
            $student['bank_account_number'] || $student['national_id_number'] || $student['local_id_number'] ||
            $student['previous_school'] || $student['additional_note']
        ) {
            $html .= '
            <div class="section-header">📋 ADDITIONAL INFORMATION</div>
            <table class="table-2col">';

            if ($student['previous_school']) {
                $html .= '
                <tr>
                    <td class="label">Previous School</td>
                    <td class="value" colspan="3">' . htmlspecialchars($student['previous_school']) . '</td>
                </tr>';
            }

            if ($student['bank_account_number'] || $student['bank_name'] || $student['ifsc_code']) {
                $html .= '
                <tr>
                    <td class="label">Bank Name</td>
                    <td class="value">' . htmlspecialchars($student['bank_name'] ?? 'N/A') . '</td>
                    <td class="label">Account Number</td>
                    <td class="value">' . htmlspecialchars($student['bank_account_number'] ?? 'N/A') . '</td>
                </tr>';

                if ($student['ifsc_code']) {
                    $html .= '
                    <tr>
                        <td class="label">IFSC Code</td>
                        <td class="value" colspan="3">' . htmlspecialchars($student['ifsc_code']) . '</td>
                    </tr>';
                }
            }

            if ($student['national_id_number'] || $student['local_id_number']) {
                $html .= '
                <tr>
                    <td class="label">National ID</td>
                    <td class="value">' . htmlspecialchars($student['national_id_number'] ?? 'N/A') . '</td>
                    <td class="label">Local ID</td>
                    <td class="value">' . htmlspecialchars($student['local_id_number'] ?? 'N/A') . '</td>
                </tr>';
            }

            if ($student['additional_note']) {
                $html .= '
                <tr>
                    <td class="label">Additional Notes</td>
                    <td class="value" colspan="3">' . htmlspecialchars($student['additional_note']) . '</td>
                </tr>';
            }

            $html .= '
            </table>';
        }

        // Signature Section
        $html .= '
        <table class="signature-table">
            <tr>
                <td style="width: 33%;">
                    <div class="sig-line"></div>
                    <div class="sig-label">Principal Signature</div>
                </td>
                <td style="width: 34%;">
                    <div class="sig-line"></div>
                    <div class="sig-label">Class Teacher Signature</div>
                </td>
                <td style="width: 33%;">
                    <div class="sig-line"></div>
                    <div class="sig-label">Parent/Guardian Signature</div>
                </td>
            </tr>
        </table>';

        return $html;
    }

    /**
     * Generate Student ID Card PDF - Horizontal Card Design
     */
    public function actionPrintStudentCard()
    {
        // Clear any output buffer
        if (ob_get_length()) {
            ob_end_clean();
        }

        // Start output buffering
        ob_start();

        try {
            // Accept POST request only
            if (!Yii::$app->request->isPost) {
                throw new \Exception('Invalid request method. Please use POST.');
            }

            $student_id = Yii::$app->request->post('student_id');
            $session_id = Yii::$app->Component->ActiveSession();

            if (!$student_id) {
                throw new \Exception('Student ID is required');
            }

            // Get student details
            $student = Yii::$app->db->createCommand("
                SELECT 
                    s.*,
                    CONCAT(s.first_name, ' ', s.last_name) as full_name,
                    c.class_name,
                    sec.section_name,
                    bg.name as blood_group_name
                FROM students s
                LEFT JOIN classes c ON s.class_id = c.id
                LEFT JOIN sections sec ON s.section_id = sec.id
                LEFT JOIN blood_groups bg ON s.blood_group_id = bg.id
                WHERE s.student_id = :student_id AND s.school_id = :school_id
            ")->bindValues([
                ':student_id' => $student_id,
                ':school_id' => $this->school_id
            ])->queryOne();

            if (!$student) {
                throw new \Exception('Student not found');
            }

            // Get school information
            $school = [];
            try {
                $school = Yii::$app->db->createCommand(
                    "SELECT * FROM schools WHERE school_id = :school_id"
                )->bindValue(':school_id', $this->school_id)->queryOne();
            } catch (\Exception $e) {
                $school = [
                    'school_name' => 'School Management System',
                    'address' => '',
                    'phone' => '',
                    'email' => ''
                ];
            }

            // Create PDF in landscape mode for ID card (larger size - A6 landscape)
            $pdf = new \TCPDF('L', 'mm', array(148, 105), true, 'UTF-8', false); // A6 landscape (larger card)

            // Set document information
            $pdf->SetCreator('School Management System');
            $pdf->SetAuthor($school['school_name'] ?? 'School');
            $pdf->SetTitle('Student ID Card - ' . $student['full_name']);

            // Remove default header and footer
            $pdf->setPrintHeader(false);
            $pdf->setPrintFooter(false);

            // Set margins to 0 for full card design
            $pdf->SetMargins(0, 0, 0);
            $pdf->SetAutoPageBreak(false);

            // Add a page
            $pdf->AddPage();

            // Draw the student card using TCPDF drawing methods
            $this->drawStudentCard($pdf, $student, $school);

            // Log activity
            Yii::$app->Component->Activitylog(
                'Generated Student ID Card: ' . $student['full_name'],
                'export',
                $student_id,
                'students',
                [
                    'student_name' => $student['full_name'],
                    'admission_no' => $student['admission_no']
                ]
            );

            // Clean output buffer
            ob_end_clean();

            // Output PDF
            $filename = 'Student_Card_' . $student['admission_no'] . '_' . date('Ymd') . '.pdf';
            $pdf->Output($filename, 'I');

            Yii::$app->end();
        } catch (\Exception $e) {
            if (ob_get_length()) {
                ob_end_clean();
            }

            Yii::error('Student Card PDF Error: ' . $e->getMessage(), __METHOD__);

            echo '<!DOCTYPE html>
            <html>
            <head>
                <title>Student Card Error</title>
                <style>
                    body { font-family: Arial, sans-serif; padding: 40px; text-align: center; background: #f5f5f5; }
                    .error-box { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
                    h2 { color: #d9534f; margin-top: 0; }
                    .btn { display: inline-block; padding: 10px 20px; background: #337ab7; color: white; text-decoration: none; border-radius: 4px; margin: 5px; }
                </style>
            </head>
            <body>
                <div class="error-box">
                    <i style="font-size: 48px; color: #d9534f;">⚠</i>
                    <h2>Student Card Generation Failed</h2>
                    <p>' . htmlspecialchars($e->getMessage()) . '</p>
                    <p><a href="javascript:window.close()" class="btn">Close Window</a></p>
                </div>
            </body>
            </html>';
            Yii::$app->end();
        }
    }

    /**
     * Generate HTML for Student ID Card (Horizontal Design) - Using TCPDF Drawing Methods
     */
    private function generateStudentCardHtml($student, $school)
    {
        // This method is not used anymore - using direct drawing instead
        return '';
    }

    /**
     * Draw Student ID Card using TCPDF methods directly (Larger Size)
     */
    private function drawStudentCard($pdf, $student, $school)
    {
        $schoolName = $school['school_name'] ?? 'School Management System';
        $studentName = $student['full_name'] ?? 'Student Name';
        $admissionNo = $student['admission_no'] ?? 'N/A';
        $dob = $student['dob'] ? date('d/m/Y', strtotime($student['dob'])) : 'N/A';
        $class = ($student['class_name'] ?? 'N/A') . ' - ' . ($student['section_name'] ?? '');

        // Card dimensions in mm (A6 landscape - almost double the credit card size)
        $cardWidth = 148;
        $cardHeight = 105;

        // Section heights
        $topHeight = $cardHeight * 0.30;      // 30%
        $middleHeight = $cardHeight * 0.40;   // 40%
        $bottomHeight = $cardHeight * 0.30;   // 30%

        // TOP BLUE SECTION - Gradient background
        // Blue gradient (darker to lighter) - use 2mm strips for smoother gradient
        for ($i = 0; $i < $cardWidth; $i += 2) {
            $ratio = $i / $cardWidth;
            $r = 30 + ($ratio * 29);  // 30 to 59
            $g = 58 + ($ratio * 72);  // 58 to 130
            $b = 138 + ($ratio * 108); // 138 to 246
            $pdf->SetFillColor($r, $g, $b);
            $pdf->Rect($i, 0, 2, $topHeight, 'F');
        }

        // School icon and name
        $pdf->SetTextColor(255, 255, 255);

        // School icon box (larger and proportional)
        $pdf->SetFillColor(100, 130, 200); // Light blue
        $pdf->RoundedRect(6, 4, 16, 16, 3, '1111', 'F');

        // School icon emoji
        $pdf->SetFont('dejavusans', '', 24);
        $pdf->SetXY(6, 5);
        $pdf->Cell(16, 16, '🏫', 0, 0, 'C');

        // School name
        $pdf->SetFont('helvetica', 'B', 18);
        $pdf->SetXY(25, 7);
        $pdf->Cell(70, 8, $schoolName, 0, 0, 'L');

        $pdf->SetFont('helvetica', '', 12);
        $pdf->SetXY(25, 15);
        $pdf->Cell(70, 6, 'Elementary School', 0, 0, 'L');

        // Card title (right side)
        $pdf->SetFont('helvetica', 'B', 22);
        $pdf->SetXY(95, 10);
        $pdf->Cell(48, 12, 'Student ID Card', 0, 0, 'R');

        // MIDDLE WHITE SECTION
        $middleY = $topHeight;
        $pdf->SetFillColor(255, 255, 255);
        $pdf->Rect(0, $middleY, $cardWidth, $middleHeight, 'F');

        // Photo circle (larger and proportional)
        $photoX = 10;
        $photoY = $middleY + 7;
        $photoRadius = 14;
        $photoCenterX = $photoX + $photoRadius;
        $photoCenterY = $photoY + $photoRadius;

        // Draw circle for photo using Ellipse
        $pdf->SetFillColor(243, 244, 246); // Light gray background
        $pdf->Ellipse($photoCenterX, $photoCenterY, $photoRadius, $photoRadius, 0, 0, 360, 'F');

        // Circle border
        $pdf->SetDrawColor(229, 231, 235);
        $pdf->SetLineWidth(0.8);
        $pdf->Ellipse($photoCenterX, $photoCenterY, $photoRadius, $photoRadius, 0, 0, 360, 'D');

        // Photo icon
        $pdf->SetTextColor(156, 163, 175);
        $pdf->SetFont('dejavusans', '', 28);
        $pdf->SetXY($photoX, $photoY + 6);
        $pdf->Cell($photoRadius * 2, $photoRadius * 2, '📷', 0, 0, 'C');

        // Student details (right of photo) - larger fonts and better spacing
        $detailsX = 42;
        $detailsY = $middleY + 8;

        $pdf->SetTextColor(107, 114, 128); // Gray for labels
        $pdf->SetFont('helvetica', 'B', 11);

        $labelWidth = 30;
        $valueX = $detailsX + $labelWidth;

        // Name
        $pdf->SetXY($detailsX, $detailsY);
        $pdf->Cell($labelWidth, 6, 'Name', 0, 0, 'L');
        $pdf->SetTextColor(17, 24, 39);
        $pdf->SetFont('helvetica', '', 11);
        $pdf->SetXY($valueX, $detailsY);
        $pdf->Cell(80, 6, ': ' . $studentName, 0, 0, 'L');

        // Student ID
        $detailsY += 8;
        $pdf->SetTextColor(107, 114, 128);
        $pdf->SetFont('helvetica', 'B', 11);
        $pdf->SetXY($detailsX, $detailsY);
        $pdf->Cell($labelWidth, 6, 'Student ID', 0, 0, 'L');
        $pdf->SetTextColor(17, 24, 39);
        $pdf->SetFont('helvetica', '', 11);
        $pdf->SetXY($valueX, $detailsY);
        $pdf->Cell(80, 6, ': ' . $admissionNo, 0, 0, 'L');

        // D.O.B
        $detailsY += 8;
        $pdf->SetTextColor(107, 114, 128);
        $pdf->SetFont('helvetica', 'B', 11);
        $pdf->SetXY($detailsX, $detailsY);
        $pdf->Cell($labelWidth, 6, 'D.O.B', 0, 0, 'L');
        $pdf->SetTextColor(17, 24, 39);
        $pdf->SetFont('helvetica', '', 11);
        $pdf->SetXY($valueX, $detailsY);
        $pdf->Cell(80, 6, ': ' . $dob, 0, 0, 'L');

        // Class
        $detailsY += 8;
        $pdf->SetTextColor(107, 114, 128);
        $pdf->SetFont('helvetica', 'B', 11);
        $pdf->SetXY($detailsX, $detailsY);
        $pdf->Cell($labelWidth, 6, 'Class', 0, 0, 'L');
        $pdf->SetTextColor(17, 24, 39);
        $pdf->SetFont('helvetica', '', 11);
        $pdf->SetXY($valueX, $detailsY);
        $pdf->Cell(80, 6, ': ' . $class, 0, 0, 'L');

        // Barcode at bottom of middle section (larger)
        $barcodeY = $middleY + $middleHeight - 11;
        $barcodeX = ($cardWidth - 90) / 2;

        // Draw barcode using TCPDF's 1D barcode
        $pdf->write1DBarcode($admissionNo, 'C128', $barcodeX, $barcodeY, 90, 10, 0.4, array('border' => false, 'padding' => 0));

        // BOTTOM GREEN SECTION - Gradient background
        $bottomY = $topHeight + $middleHeight;

        // Green gradient (lighter to darker) - use 2mm strips
        for ($i = 0; $i < $cardWidth; $i += 2) {
            $ratio = $i / $cardWidth;
            $r = 134 - ($ratio * 112); // 134 to 22
            $g = 239 - ($ratio * 75);  // 239 to 164
            $b = 172 - ($ratio * 98);  // 172 to 74
            $pdf->SetFillColor($r, $g, $b);
            $pdf->Rect($i, $bottomY, 2, $bottomHeight, 'F');
        }

        // Add border around entire card
        $pdf->SetDrawColor(100, 120, 180);
        $pdf->SetLineWidth(0.5);
        $pdf->Rect(0, 0, $cardWidth, $cardHeight, 'D');
    }

    public function actionStudent_history()
    {
        $permissions = Yii::$app->Component->CheckPermissions(self::MODULE_STUDENTS, 1)[0];
        $session_id = Yii::$app->Component->ActiveSession();

        if ($permissions['can_view'] == '0') {
            Yii::$app->session->setFlash('toast', 'You do not have permissions for this action');
            return $this->redirect(['site/index']);
        }

        $request = Yii::$app->request;
        $student_id = (int)$request->get('student_id', 0);

        if (!$student_id) {
            Yii::$app->session->setFlash('toast', 'Student ID is required');
            return $this->redirect(['students/index']);
        }

        // Get student details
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
                std.admission_date,
                std.mobile_number,
                c.class_name,
                s.section_name,
                sc.name as category_name,
                par.father_name,
                par.mother_name,
                par.father_phone,
                par.mother_phone
            FROM students std
            LEFT JOIN classes c ON std.class_id = c.id
            LEFT JOIN sections s ON std.section_id = s.id
            LEFT JOIN student_categories sc ON std.category_id = sc.id
            LEFT JOIN parents par ON std.student_id = par.student_id
            WHERE std.student_id = :student_id AND std.school_id = :school_id
        ")->bindValues([
            ':student_id' => $student_id,
            ':school_id' => $this->school_id
        ])->queryOne();

        if (!$student) {
            Yii::$app->session->setFlash('toast', 'Student not found');
            return $this->redirect(['students/index']);
        }

        // Get promotion history
        $promotions = Yii::$app->db->createCommand("
            SELECT sp.*, 
                fc.class_name as from_class_name,
                tc.class_name as to_class_name,
                fs.section_name as from_section_name,
                ts.section_name as to_section_name,
                CONCAT(u.first_name, ' ', u.last_name) as promoted_by_name,
                fsess.session_name as from_session_name,
                tsess.session_name as to_session_name
            FROM student_promotions sp
            LEFT JOIN classes fc ON sp.from_class_id = fc.id
            LEFT JOIN classes tc ON sp.to_class_id = tc.id
            LEFT JOIN sections fs ON sp.from_section_id = fs.id
            LEFT JOIN sections ts ON sp.to_section_id = ts.id
            LEFT JOIN system_users u ON sp.promoted_by = u.id
            LEFT JOIN session fsess ON sp.from_session_id = fsess.session_id
            LEFT JOIN session tsess ON sp.to_session_id = tsess.session_id
            WHERE sp.student_id = :student_id AND sp.school_id = :school_id
            ORDER BY sp.promoted_at DESC
        ")->bindValues([
            ':student_id' => $student_id,
            ':school_id' => $this->school_id
        ])->queryAll();

        // Log activity
        Yii::$app->Component->Activitylog(
            'Viewed student history: ' . $student['student_name'],
            'view',
            $student_id,
            'students',
            ['admission_no' => $student['admission_no']]
        );

        return $this->render('student_history', [
            'student' => $student,
            'promotions' => $promotions
        ]);
    }
}
