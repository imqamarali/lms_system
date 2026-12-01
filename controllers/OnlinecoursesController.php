<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;

class OnlinecoursesController extends Controller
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

        // Create tables if they don't exist
        $this->createTablesIfNotExist();
    }

    /**
     * Create database tables if they don't exist
     */
    private function createTablesIfNotExist()
    {
        $db = Yii::$app->db;

        try {
            // Create online_courses table
            $db->createCommand("
                CREATE TABLE IF NOT EXISTS `online_courses` (
                    `course_id` int(11) NOT NULL AUTO_INCREMENT,
                    `course_title` varchar(255) NOT NULL,
                    `course_code` varchar(50) DEFAULT NULL,
                    `description` text,
                    `instructor_id` int(11) DEFAULT NULL,
                    `category` varchar(100) DEFAULT NULL,
                    `level` enum('beginner','intermediate','advanced') DEFAULT 'beginner',
                    `duration_hours` decimal(10,2) DEFAULT NULL,
                    `price` decimal(10,2) DEFAULT 0.00,
                    `status` enum('active','inactive','draft') DEFAULT 'draft',
                    `access_type` enum('students','guests','both') DEFAULT 'students',
                    `is_paid` tinyint(1) DEFAULT 0,
                    `thumbnail` varchar(255) DEFAULT NULL,
                    `video_url` text,
                    `materials` text,
                    `school_id` int(11) NOT NULL,
                    `session_id` int(11) DEFAULT NULL,
                    `is_deleted` tinyint(1) DEFAULT 0,
                    `created_by` int(11) DEFAULT NULL,
                    `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
                    `updated_by` int(11) DEFAULT NULL,
                    `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    PRIMARY KEY (`course_id`),
                    KEY `school_id` (`school_id`),
                    KEY `session_id` (`session_id`),
                    KEY `instructor_id` (`instructor_id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
            ")->execute();

            // Create course_enrollments table
            $db->createCommand("
                CREATE TABLE IF NOT EXISTS `course_enrollments` (
                    `enrollment_id` int(11) NOT NULL AUTO_INCREMENT,
                    `course_id` int(11) NOT NULL,
                    `student_id` int(11) DEFAULT NULL,
                    `guest_email` varchar(255) DEFAULT NULL,
                    `guest_name` varchar(255) DEFAULT NULL,
                    `enrollment_type` enum('student','guest') DEFAULT 'student',
                    `enrollment_date` datetime DEFAULT CURRENT_TIMESTAMP,
                    `enrolled_at` datetime DEFAULT CURRENT_TIMESTAMP,
                    `completion_percentage` decimal(5,2) DEFAULT 0.00,
                    `status` enum('enrolled','completed','dropped','suspended') DEFAULT 'enrolled',
                    `subscription_status` enum('active','expired','cancelled') DEFAULT 'active',
                    `subscription_start` date DEFAULT NULL,
                    `subscription_end` date DEFAULT NULL,
                    `session_id` int(11) DEFAULT NULL,
                    `school_id` int(11) NOT NULL,
                    `created_by` int(11) DEFAULT NULL,
                    `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
                    `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    PRIMARY KEY (`enrollment_id`),
                    KEY `course_id` (`course_id`),
                    KEY `student_id` (`student_id`),
                    KEY `session_id` (`session_id`),
                    KEY `school_id` (`school_id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
            ")->execute();

            // Create course_modules table
            $db->createCommand("
                CREATE TABLE IF NOT EXISTS `course_modules` (
                    `module_id` int(11) NOT NULL AUTO_INCREMENT,
                    `course_id` int(11) NOT NULL,
                    `module_title` varchar(255) NOT NULL,
                    `module_description` text,
                    `module_order` int(11) DEFAULT 0,
                    `duration_minutes` int(11) DEFAULT NULL,
                    `video_url` text,
                    `materials` text,
                    `is_free` tinyint(1) DEFAULT 1,
                    `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
                    `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    PRIMARY KEY (`module_id`),
                    KEY `course_id` (`course_id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
            ")->execute();

            // Create course_progress table
            $db->createCommand("
                CREATE TABLE IF NOT EXISTS `course_progress` (
                    `progress_id` int(11) NOT NULL AUTO_INCREMENT,
                    `enrollment_id` int(11) NOT NULL,
                    `module_id` int(11) NOT NULL,
                    `completion_status` enum('not_started','in_progress','completed') DEFAULT 'not_started',
                    `progress_percentage` decimal(5,2) DEFAULT 0.00,
                    `last_accessed` datetime DEFAULT NULL,
                    `completed_at` datetime DEFAULT NULL,
                    `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
                    `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    PRIMARY KEY (`progress_id`),
                    KEY `enrollment_id` (`enrollment_id`),
                    KEY `module_id` (`module_id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
            ")->execute();

            // Create course_subscriptions table
            $db->createCommand("
                CREATE TABLE IF NOT EXISTS `course_subscriptions` (
                    `subscription_id` int(11) NOT NULL AUTO_INCREMENT,
                    `enrollment_id` int(11) NOT NULL,
                    `subscription_plan` enum('monthly','quarterly','yearly','lifetime') DEFAULT 'monthly',
                    `amount_paid` decimal(10,2) DEFAULT 0.00,
                    `payment_status` enum('pending','paid','failed','refunded') DEFAULT 'pending',
                    `payment_date` datetime DEFAULT NULL,
                    `payment_method` varchar(50) DEFAULT NULL,
                    `transaction_id` varchar(255) DEFAULT NULL,
                    `start_date` date NOT NULL,
                    `end_date` date NOT NULL,
                    `auto_renew` tinyint(1) DEFAULT 0,
                    `status` enum('active','expired','cancelled') DEFAULT 'active',
                    `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
                    `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    PRIMARY KEY (`subscription_id`),
                    KEY `enrollment_id` (`enrollment_id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
            ")->execute();
        } catch (\Exception $e) {
            Yii::error("Error creating online courses tables: " . $e->getMessage());
        }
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
        $actions = 'onlinecourses/' . $action->id;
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
     * Check if user has permission for specific action
     */
    private function checkPermission($module_id, $feature_id, $action = 'can_view')
    {
        $permissions = Yii::$app->Component->CheckPermissions($module_id, $feature_id)[0];

        if ($permissions[$action] == '0') {
            Yii::$app->session->setFlash('error', 'You do not have permission for this action');
            return false;
        }

        return $permissions;
    }

    /**
     * Log activity
     */
    private function logActivity($description, $action_type, $ref_id = null, $additional_data = [])
    {
        Yii::$app->Component->Activitylog(
            $description,
            $action_type,
            $ref_id,
            'onlinecourses',
            $additional_data
        );
    }

    // ========================================
    // DASHBOARD
    // ========================================

    public function actionIndex()
    {
        $permissions = $this->checkPermission(2, 8);
        if (!$permissions) {
            return $this->redirect(['site/index']);
        }

        // Get statistics
        $stats = [
            'total_courses' => Yii::$app->db->createCommand(
                "SELECT COUNT(*) 
                FROM online_courses 
                WHERE school_id = :school_id 
                AND (is_deleted = 0 OR is_deleted IS NULL)"
            )->bindValue(':school_id', $this->school_id)->queryScalar(),

            'active_courses' => Yii::$app->db->createCommand(
                "SELECT COUNT(*) 
                FROM online_courses 
                WHERE school_id = :school_id 
                AND status = 'active'
                AND (is_deleted = 0 OR is_deleted IS NULL)"
            )->bindValue(':school_id', $this->school_id)->queryScalar(),

            'total_enrollments' => Yii::$app->db->createCommand(
                "SELECT COUNT(*) 
                FROM course_enrollments ce
                INNER JOIN online_courses oc ON ce.course_id = oc.course_id
                WHERE oc.school_id = :school_id
                AND (ce.session_id = :session_id OR ce.enrollment_type = 'guest')"
            )->bindValues([
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ])->queryScalar(),

            'student_enrollments' => Yii::$app->db->createCommand(
                "SELECT COUNT(*) 
                FROM course_enrollments ce
                INNER JOIN online_courses oc ON ce.course_id = oc.course_id
                INNER JOIN students s ON ce.student_id = s.student_id
                WHERE oc.school_id = :school_id
                AND ce.session_id = :session_id
                AND ce.enrollment_type = 'student'
                AND s.disable_id IS NULL"
            )->bindValues([
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ])->queryScalar(),

            'guest_enrollments' => Yii::$app->db->createCommand(
                "SELECT COUNT(*) 
                FROM course_enrollments ce
                INNER JOIN online_courses oc ON ce.course_id = oc.course_id
                WHERE oc.school_id = :school_id
                AND ce.enrollment_type = 'guest'"
            )->bindValue(':school_id', $this->school_id)->queryScalar(),

            'active_students' => Yii::$app->db->createCommand(
                "SELECT COUNT(DISTINCT ce.student_id) 
                FROM course_enrollments ce
                INNER JOIN online_courses oc ON ce.course_id = oc.course_id
                INNER JOIN students s ON ce.student_id = s.student_id
                WHERE oc.school_id = :school_id
                AND ce.session_id = :session_id
                AND ce.enrollment_type = 'student'
                AND s.disable_id IS NULL"
            )->bindValues([
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ])->queryScalar(),
        ];

        // Get recent courses
        $recent_courses = Yii::$app->db->createCommand(
            "SELECT 
                oc.*,
                CONCAT(u.first_name, ' ', u.last_name) as instructor_name,
                COUNT(ce.enrollment_id) as enrollment_count
             FROM online_courses oc
             LEFT JOIN system_users u ON oc.instructor_id = u.id
             LEFT JOIN course_enrollments ce ON oc.course_id = ce.course_id
             WHERE oc.school_id = :school_id
             AND (oc.is_deleted = 0 OR oc.is_deleted IS NULL)
             GROUP BY oc.course_id
             ORDER BY oc.created_at DESC
             LIMIT 10"
        )->bindValue(':school_id', $this->school_id)->queryAll();

        // Log activity (only on first load, not on AJAX requests)
        if (!Yii::$app->request->isAjax) {
            $this->logActivity('Viewed online courses dashboard', 'view');
        }

        return $this->render('index', [
            'can' => $permissions,
            'stats' => $stats,
            'recent_courses' => $recent_courses,
        ]);
    }

    // ========================================
    // COURSES MANAGEMENT
    // ========================================

    /**
     * List all courses
     */
    public function actionCourses()
    {
        $permissions = $this->checkPermission(2, 8);
        if (!$permissions) {
            return $this->redirect(['onlinecourses/index']);
        }

        // Get total count for pagination
        $totalCount = Yii::$app->db->createCommand(
            "SELECT COUNT(*) 
             FROM online_courses 
             WHERE school_id = :school_id 
             AND (is_deleted = 0 OR is_deleted IS NULL)"
        )->bindValue(':school_id', $this->school_id)->queryScalar();

        // Setup pagination
        $pages = new \yii\data\Pagination([
            'totalCount' => $totalCount,
            'pageSize' => 10,
            'pageSizeParam' => false,
            'forcePageParam' => false
        ]);

        // Get courses with pagination
        $courses = Yii::$app->db->createCommand(
            "SELECT 
                oc.*,
                CONCAT(u.first_name, ' ', u.last_name) as instructor_name,
                COUNT(ce.enrollment_id) as enrollment_count
             FROM online_courses oc
             LEFT JOIN system_users u ON oc.instructor_id = u.id
             LEFT JOIN course_enrollments ce ON oc.course_id = ce.course_id
             WHERE oc.school_id = :school_id
             AND (oc.is_deleted = 0 OR oc.is_deleted IS NULL)
             GROUP BY oc.course_id
             ORDER BY oc.created_at DESC
             LIMIT :limit OFFSET :offset"
        )->bindValues([
            ':school_id' => $this->school_id,
            ':limit' => $pages->limit,
            ':offset' => $pages->offset
        ])->queryAll();

        return $this->render('courses', [
            'can' => $permissions,
            'courses' => $courses,
            'pages' => $pages,
        ]);
    }

    /**
     * View course enrollments
     */
    public function actionEnrollments()
    {
        $permissions = $this->checkPermission(2, 8);
        if (!$permissions) {
            return $this->redirect(['onlinecourses/index']);
        }

        $course_id = Yii::$app->request->get('course_id');

        // Get total count for pagination (both students and guests)
        $totalCountQuery = "SELECT COUNT(*) 
             FROM course_enrollments ce
             INNER JOIN online_courses oc ON ce.course_id = oc.course_id
             LEFT JOIN students s ON ce.student_id = s.student_id AND ce.enrollment_type = 'student'
             WHERE oc.school_id = :school_id
             AND (ce.session_id = :session_id OR ce.enrollment_type = 'guest')
             AND (s.disable_id IS NULL OR ce.enrollment_type = 'guest')";

        $bindParams = [
            ':school_id' => $this->school_id,
            ':session_id' => $this->session_id
        ];

        if ($course_id) {
            $totalCountQuery .= " AND ce.course_id = :course_id";
            $bindParams[':course_id'] = $course_id;
        }

        $totalCount = Yii::$app->db->createCommand($totalCountQuery)
            ->bindValues($bindParams)
            ->queryScalar();

        // Setup pagination
        $pages = new \yii\data\Pagination([
            'totalCount' => $totalCount,
            'pageSize' => 20,
            'pageSizeParam' => false,
            'forcePageParam' => false
        ]);

        // Get enrollments with pagination (both students and guests)
        $enrollmentsQuery = "SELECT 
                ce.*,
                oc.course_title,
                oc.course_code,
                oc.access_type,
                CASE 
                    WHEN ce.enrollment_type = 'student' THEN CONCAT(s.first_name, ' ', s.last_name)
                    ELSE ce.guest_name
                END as participant_name,
                CASE 
                    WHEN ce.enrollment_type = 'student' THEN s.admission_no
                    ELSE ce.guest_email
                END as identifier,
                c.class_name,
                sec.section_name,
                cs.subscription_plan,
                cs.payment_status,
                cs.auto_renew
             FROM course_enrollments ce
             INNER JOIN online_courses oc ON ce.course_id = oc.course_id
             LEFT JOIN students s ON ce.student_id = s.student_id AND ce.enrollment_type = 'student'
             LEFT JOIN classes c ON s.class_id = c.id
             LEFT JOIN sections sec ON s.section_id = sec.id
             LEFT JOIN course_subscriptions cs ON ce.enrollment_id = cs.enrollment_id AND cs.status = 'active'
             WHERE oc.school_id = :school_id
             AND (ce.session_id = :session_id OR ce.enrollment_type = 'guest')
             AND (s.disable_id IS NULL OR ce.enrollment_type = 'guest')";

        if ($course_id) {
            $enrollmentsQuery .= " AND ce.course_id = :course_id";
        }

        $enrollmentsQuery .= " ORDER BY ce.enrolled_at DESC
             LIMIT :limit OFFSET :offset";

        $bindParams[':limit'] = $pages->limit;
        $bindParams[':offset'] = $pages->offset;

        $enrollments = Yii::$app->db->createCommand($enrollmentsQuery)
            ->bindValues($bindParams)
            ->queryAll();

        // Get all courses for filter dropdown
        $courses = Yii::$app->db->createCommand(
            "SELECT course_id, course_title, course_code 
             FROM online_courses 
             WHERE school_id = :school_id
             AND (is_deleted = 0 OR is_deleted IS NULL)
             ORDER BY course_title ASC"
        )->bindValue(':school_id', $this->school_id)->queryAll();

        return $this->render('enrollments', [
            'can' => $permissions,
            'enrollments' => $enrollments,
            'pages' => $pages,
            'courses' => $courses,
            'selected_course_id' => $course_id,
        ]);
    }

    /**
     * Create or update course
     */
    public function actionSaveCourse()
    {
        $permissions = $this->checkPermission(2, 8);
        if (!$permissions || $permissions['can_edit'] == '0') {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        if (!Yii::$app->request->isPost) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Invalid request'];
        }

        $data = Yii::$app->request->post();

        // Validate required fields
        if (empty($data['course_title'])) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Course title is required'];
        }

        $transaction = Yii::$app->db->beginTransaction();

        try {
            $courseData = [
                'course_title' => trim($data['course_title']),
                'course_code' => !empty($data['course_code']) ? trim($data['course_code']) : null,
                'description' => !empty($data['description']) ? trim($data['description']) : null,
                'instructor_id' => !empty($data['instructor_id']) ? (int)$data['instructor_id'] : null,
                'category' => !empty($data['category']) ? trim($data['category']) : null,
                'level' => in_array($data['level'] ?? 'beginner', ['beginner', 'intermediate', 'advanced'])
                    ? $data['level'] : 'beginner',
                'duration_hours' => !empty($data['duration_hours']) ? (float)$data['duration_hours'] : null,
                'price' => !empty($data['price']) ? (float)$data['price'] : 0.00,
                'status' => in_array($data['status'] ?? 'draft', ['active', 'inactive', 'draft'])
                    ? $data['status'] : 'draft',
                'access_type' => in_array($data['access_type'] ?? 'students', ['students', 'guests', 'both'])
                    ? $data['access_type'] : 'students',
                'is_paid' => isset($data['is_paid']) && $data['is_paid'] ? 1 : 0,
                'thumbnail' => !empty($data['thumbnail']) ? trim($data['thumbnail']) : null,
                'video_url' => !empty($data['video_url']) ? trim($data['video_url']) : null,
                'materials' => !empty($data['materials']) ? trim($data['materials']) : null,
                'school_id' => $this->school_id,
                'session_id' => $this->session_id,
            ];

            if (!empty($data['course_id'])) {
                // Update existing course
                $courseData['updated_by'] = $this->user_id;
                Yii::$app->db->createCommand()->update('online_courses', $courseData, [
                    'course_id' => $data['course_id'],
                    'school_id' => $this->school_id
                ])->execute();

                $this->logActivity('Updated course: ' . $data['course_title'], 'update', $data['course_id']);
                $message = 'Course updated successfully';
            } else {
                // Create new course
                $courseData['created_by'] = $this->user_id;
                Yii::$app->db->createCommand()->insert('online_courses', $courseData)->execute();
                $courseId = Yii::$app->db->getLastInsertID();

                $this->logActivity('Created course: ' . $data['course_title'], 'create', $courseId);
                $message = 'Course created successfully';
            }

            $transaction->commit();

            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => true, 'message' => $message];
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Failed: ' . $e->getMessage()];
        }
    }

    /**
     * Enroll student in course
     */
    public function actionEnrollStudent()
    {
        $permissions = $this->checkPermission(2, 8);
        if (!$permissions || $permissions['can_add'] == '0') {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        if (!Yii::$app->request->isPost) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Invalid request'];
        }

        $data = Yii::$app->request->post();
        $transaction = Yii::$app->db->beginTransaction();

        try {
            $course_id = $data['course_id'];
            $student_ids = is_array($data['student_ids']) ? $data['student_ids'] : [$data['student_ids']];

            // Get course details
            $course = Yii::$app->db->createCommand(
                "SELECT * FROM online_courses 
                 WHERE course_id = :course_id 
                 AND school_id = :school_id"
            )->bindValues([
                ':course_id' => $course_id,
                ':school_id' => $this->school_id
            ])->queryOne();

            if (!$course) {
                throw new \Exception('Course not found');
            }

            $enrolled_count = 0;
            foreach ($student_ids as $student_id) {
                // Check if already enrolled
                $existing = Yii::$app->db->createCommand(
                    "SELECT * FROM course_enrollments 
                     WHERE course_id = :course_id 
                     AND student_id = :student_id 
                     AND session_id = :session_id"
                )->bindValues([
                    ':course_id' => $course_id,
                    ':student_id' => $student_id,
                    ':session_id' => $this->session_id
                ])->queryOne();

                if (!$existing) {
                    $enrollmentData = [
                        'course_id' => $course_id,
                        'student_id' => $student_id,
                        'enrollment_type' => 'student',
                        'status' => 'enrolled',
                        'subscription_status' => $course['is_paid'] ? 'active' : 'active',
                        'session_id' => $this->session_id,
                        'school_id' => $this->school_id,
                        'created_by' => $this->user_id,
                    ];

                    // If paid course, set subscription dates
                    if ($course['is_paid']) {
                        $subscriptionPlan = $data['subscription_plan'] ?? 'monthly';
                        $startDate = date('Y-m-d');
                        $endDate = $this->calculateSubscriptionEndDate($startDate, $subscriptionPlan);

                        $enrollmentData['subscription_start'] = $startDate;
                        $enrollmentData['subscription_end'] = $endDate;
                    }

                    Yii::$app->db->createCommand()->insert('course_enrollments', $enrollmentData)->execute();
                    $enrollmentId = Yii::$app->db->getLastInsertID();

                    // If paid, create subscription record
                    if ($course['is_paid']) {
                        Yii::$app->db->createCommand()->insert('course_subscriptions', [
                            'enrollment_id' => $enrollmentId,
                            'subscription_plan' => $subscriptionPlan,
                            'amount_paid' => $course['price'],
                            'payment_status' => 'paid',
                            'payment_date' => date('Y-m-d H:i:s'),
                            'start_date' => $startDate,
                            'end_date' => $endDate,
                            'auto_renew' => isset($data['auto_renew']) ? 1 : 0,
                            'status' => 'active',
                        ])->execute();
                    }

                    $enrolled_count++;
                }
            }

            $transaction->commit();
            $this->logActivity("Enrolled {$enrolled_count} student(s) in course", 'create', $course_id);

            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => true, 'message' => "Successfully enrolled {$enrolled_count} student(s)"];
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Failed: ' . $e->getMessage()];
        }
    }

    /**
     * Enroll guest in course
     */
    public function actionEnrollGuest()
    {
        $permissions = $this->checkPermission(2, 8);
        if (!$permissions || $permissions['can_add'] == '0') {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        if (!Yii::$app->request->isPost) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Invalid request'];
        }

        $data = Yii::$app->request->post();
        $transaction = Yii::$app->db->beginTransaction();

        try {
            $course_id = $data['course_id'];
            $guest_email = $data['guest_email'];
            $guest_name = $data['guest_name'];

            // Get course details
            $course = Yii::$app->db->createCommand(
                "SELECT * FROM online_courses 
                 WHERE course_id = :course_id 
                 AND school_id = :school_id"
            )->bindValues([
                ':course_id' => $course_id,
                ':school_id' => $this->school_id
            ])->queryOne();

            if (!$course) {
                throw new \Exception('Course not found');
            }

            // Check if guest already enrolled
            $existing = Yii::$app->db->createCommand(
                "SELECT * FROM course_enrollments 
                 WHERE course_id = :course_id 
                 AND guest_email = :guest_email 
                 AND enrollment_type = 'guest'"
            )->bindValues([
                ':course_id' => $course_id,
                ':guest_email' => $guest_email
            ])->queryOne();

            if ($existing) {
                throw new \Exception('Guest already enrolled in this course');
            }

            $enrollmentData = [
                'course_id' => $course_id,
                'guest_email' => $guest_email,
                'guest_name' => $guest_name,
                'enrollment_type' => 'guest',
                'status' => 'enrolled',
                'subscription_status' => $course['is_paid'] ? 'active' : 'active',
                'session_id' => $this->session_id,
                'school_id' => $this->school_id,
                'created_by' => $this->user_id,
            ];

            // If paid course, set subscription dates
            if ($course['is_paid']) {
                $subscriptionPlan = $data['subscription_plan'] ?? 'monthly';
                $startDate = date('Y-m-d');
                $endDate = $this->calculateSubscriptionEndDate($startDate, $subscriptionPlan);

                $enrollmentData['subscription_start'] = $startDate;
                $enrollmentData['subscription_end'] = $endDate;
            }

            Yii::$app->db->createCommand()->insert('course_enrollments', $enrollmentData)->execute();
            $enrollmentId = Yii::$app->db->getLastInsertID();

            // If paid, create subscription record
            if ($course['is_paid']) {
                Yii::$app->db->createCommand()->insert('course_subscriptions', [
                    'enrollment_id' => $enrollmentId,
                    'subscription_plan' => $subscriptionPlan,
                    'amount_paid' => $course['price'],
                    'payment_status' => 'paid',
                    'payment_date' => date('Y-m-d H:i:s'),
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                    'auto_renew' => isset($data['auto_renew']) ? 1 : 0,
                    'status' => 'active',
                ])->execute();
            }

            $transaction->commit();
            $this->logActivity("Enrolled guest: {$guest_email} in course", 'create', $course_id);

            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => true, 'message' => 'Guest enrolled successfully'];
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Failed: ' . $e->getMessage()];
        }
    }

    /**
     * Calculate subscription end date based on plan
     */
    private function calculateSubscriptionEndDate($startDate, $plan)
    {
        $start = new \DateTime($startDate);

        switch ($plan) {
            case 'monthly':
                $start->modify('+1 month');
                break;
            case 'quarterly':
                $start->modify('+3 months');
                break;
            case 'yearly':
                $start->modify('+1 year');
                break;
            case 'lifetime':
                $start->modify('+100 years'); // Effectively lifetime
                break;
            default:
                $start->modify('+1 month');
        }

        return $start->format('Y-m-d');
    }

    /**
     * Update subscription status
     */
    public function actionUpdateSubscription()
    {
        $permissions = $this->checkPermission(2, 8);
        if (!$permissions || $permissions['can_edit'] == '0') {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        if (!Yii::$app->request->isPost) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Invalid request'];
        }

        $data = Yii::$app->request->post();
        $transaction = Yii::$app->db->beginTransaction();

        try {
            $enrollment_id = $data['enrollment_id'];
            $action = $data['action']; // renew, cancel, extend

            $enrollment = Yii::$app->db->createCommand(
                "SELECT * FROM course_enrollments 
                 WHERE enrollment_id = :enrollment_id 
                 AND school_id = :school_id"
            )->bindValues([
                ':enrollment_id' => $enrollment_id,
                ':school_id' => $this->school_id
            ])->queryOne();

            if (!$enrollment) {
                throw new \Exception('Enrollment not found');
            }

            if ($action === 'renew') {
                $plan = $data['subscription_plan'] ?? 'monthly';
                $startDate = date('Y-m-d');
                $endDate = $this->calculateSubscriptionEndDate($startDate, $plan);

                // Update enrollment
                Yii::$app->db->createCommand()->update('course_enrollments', [
                    'subscription_start' => $startDate,
                    'subscription_end' => $endDate,
                    'subscription_status' => 'active',
                ], ['enrollment_id' => $enrollment_id])->execute();

                // Create new subscription record
                Yii::$app->db->createCommand()->insert('course_subscriptions', [
                    'enrollment_id' => $enrollment_id,
                    'subscription_plan' => $plan,
                    'amount_paid' => $data['amount_paid'] ?? 0,
                    'payment_status' => 'paid',
                    'payment_date' => date('Y-m-d H:i:s'),
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                    'auto_renew' => isset($data['auto_renew']) ? 1 : 0,
                    'status' => 'active',
                ])->execute();
            } elseif ($action === 'cancel') {
                Yii::$app->db->createCommand()->update('course_enrollments', [
                    'subscription_status' => 'cancelled',
                ], ['enrollment_id' => $enrollment_id])->execute();

                // Update active subscriptions
                Yii::$app->db->createCommand()->update('course_subscriptions', [
                    'status' => 'cancelled',
                ], [
                    'enrollment_id' => $enrollment_id,
                    'status' => 'active'
                ])->execute();
            } elseif ($action === 'extend') {
                $days = (int)($data['days'] ?? 30);
                $currentEnd = new \DateTime($enrollment['subscription_end']);
                $currentEnd->modify("+{$days} days");
                $newEndDate = $currentEnd->format('Y-m-d');

                Yii::$app->db->createCommand()->update('course_enrollments', [
                    'subscription_end' => $newEndDate,
                    'subscription_status' => 'active',
                ], ['enrollment_id' => $enrollment_id])->execute();
            }

            $transaction->commit();
            $this->logActivity("Updated subscription for enrollment: {$enrollment_id}", 'update', $enrollment_id);

            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => true, 'message' => 'Subscription updated successfully'];
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Failed: ' . $e->getMessage()];
        }
    }

    /**
     * Check and update expired subscriptions (cron job)
     */
    public function actionCheckExpiredSubscriptions()
    {
        try {
            $today = date('Y-m-d');

            // Update expired enrollments
            $expired = Yii::$app->db->createCommand(
                "UPDATE course_enrollments 
                 SET subscription_status = 'expired'
                 WHERE subscription_end < :today 
                 AND subscription_status = 'active'"
            )->bindValue(':today', $today)->execute();

            // Update expired subscription records
            Yii::$app->db->createCommand(
                "UPDATE course_subscriptions 
                 SET status = 'expired'
                 WHERE end_date < :today 
                 AND status = 'active'"
            )->bindValue(':today', $today)->execute();

            return ['success' => true, 'expired_count' => $expired];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Update course progress
     */
    public function actionUpdateProgress()
    {
        if (!Yii::$app->request->isPost) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Invalid request'];
        }

        $data = Yii::$app->request->post();
        $transaction = Yii::$app->db->beginTransaction();

        try {
            $enrollment_id = $data['enrollment_id'];
            $module_id = $data['module_id'];
            $progress_percentage = (float)($data['progress_percentage'] ?? 0);
            $completion_status = $data['completion_status'] ?? 'in_progress';

            // Update or create progress record
            $existing = Yii::$app->db->createCommand(
                "SELECT * FROM course_progress 
                 WHERE enrollment_id = :enrollment_id 
                 AND module_id = :module_id"
            )->bindValues([
                ':enrollment_id' => $enrollment_id,
                ':module_id' => $module_id
            ])->queryOne();

            $progressData = [
                'completion_status' => $completion_status,
                'progress_percentage' => $progress_percentage,
                'last_accessed' => date('Y-m-d H:i:s'),
            ];

            if ($completion_status === 'completed') {
                $progressData['completed_at'] = date('Y-m-d H:i:s');
            }

            if ($existing) {
                Yii::$app->db->createCommand()->update('course_progress', $progressData, [
                    'progress_id' => $existing['progress_id']
                ])->execute();
            } else {
                $progressData['enrollment_id'] = $enrollment_id;
                $progressData['module_id'] = $module_id;
                Yii::$app->db->createCommand()->insert('course_progress', $progressData)->execute();
            }

            // Update overall enrollment completion percentage
            $this->updateEnrollmentCompletion($enrollment_id);

            $transaction->commit();

            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => true, 'message' => 'Progress updated successfully'];
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Failed: ' . $e->getMessage()];
        }
    }

    /**
     * Update overall enrollment completion percentage
     */
    private function updateEnrollmentCompletion($enrollment_id)
    {
        // Get total modules for this course
        $enrollment = Yii::$app->db->createCommand(
            "SELECT ce.*, oc.course_id 
             FROM course_enrollments ce
             INNER JOIN online_courses oc ON ce.course_id = oc.course_id
             WHERE ce.enrollment_id = :enrollment_id"
        )->bindValue(':enrollment_id', $enrollment_id)->queryOne();

        if (!$enrollment) {
            return;
        }

        $totalModules = Yii::$app->db->createCommand(
            "SELECT COUNT(*) FROM course_modules 
             WHERE course_id = :course_id"
        )->bindValue(':course_id', $enrollment['course_id'])->queryScalar();

        if ($totalModules == 0) {
            return;
        }

        // Get completed modules
        $completedModules = Yii::$app->db->createCommand(
            "SELECT COUNT(*) FROM course_progress 
             WHERE enrollment_id = :enrollment_id 
             AND completion_status = 'completed'"
        )->bindValue(':enrollment_id', $enrollment_id)->queryScalar();

        $completionPercentage = ($completedModules / $totalModules) * 100;

        // Update enrollment
        Yii::$app->db->createCommand()->update('course_enrollments', [
            'completion_percentage' => $completionPercentage,
            'status' => $completionPercentage >= 100 ? 'completed' : 'enrolled',
        ], ['enrollment_id' => $enrollment_id])->execute();
    }

    /**
     * Get enrollment progress details
     */
    public function actionGetProgress()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $enrollment_id = Yii::$app->request->get('enrollment_id');
        if (!$enrollment_id) {
            return ['success' => false, 'message' => 'Enrollment ID required'];
        }

        try {
            // Get enrollment details
            $enrollment = Yii::$app->db->createCommand(
                "SELECT ce.*, oc.course_title, oc.course_id
                 FROM course_enrollments ce
                 INNER JOIN online_courses oc ON ce.course_id = oc.course_id
                 WHERE ce.enrollment_id = :enrollment_id
                 AND ce.school_id = :school_id"
            )->bindValues([
                ':enrollment_id' => $enrollment_id,
                ':school_id' => $this->school_id
            ])->queryOne();

            if (!$enrollment) {
                return ['success' => false, 'message' => 'Enrollment not found'];
            }

            // Get all modules for this course
            $modules = Yii::$app->db->createCommand(
                "SELECT * FROM course_modules 
                 WHERE course_id = :course_id 
                 ORDER BY module_order ASC"
            )->bindValue(':course_id', $enrollment['course_id'])->queryAll();

            // Get progress for each module
            foreach ($modules as &$module) {
                $progress = Yii::$app->db->createCommand(
                    "SELECT * FROM course_progress 
                     WHERE enrollment_id = :enrollment_id 
                     AND module_id = :module_id"
                )->bindValues([
                    ':enrollment_id' => $enrollment_id,
                    ':module_id' => $module['module_id']
                ])->queryOne();

                $module['progress'] = $progress ?: [
                    'completion_status' => 'not_started',
                    'progress_percentage' => 0,
                    'last_accessed' => null,
                    'completed_at' => null
                ];
            }

            return [
                'success' => true,
                'enrollment' => $enrollment,
                'modules' => $modules
            ];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Add or update course module
     */
    public function actionSaveModule()
    {
        $permissions = $this->checkPermission(2, 8);
        if (!$permissions || $permissions['can_edit'] == '0') {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        if (!Yii::$app->request->isPost) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Invalid request'];
        }

        $data = Yii::$app->request->post();
        $transaction = Yii::$app->db->beginTransaction();

        try {
            $moduleData = [
                'course_id' => $data['course_id'],
                'module_title' => $data['module_title'],
                'module_description' => $data['module_description'] ?? null,
                'module_order' => $data['module_order'] ?? 0,
                'duration_minutes' => $data['duration_minutes'] ?? null,
                'video_url' => $data['video_url'] ?? null,
                'materials' => $data['materials'] ?? null,
                'is_free' => isset($data['is_free']) ? 1 : 0,
            ];

            if (!empty($data['module_id'])) {
                // Update existing module
                Yii::$app->db->createCommand()->update('course_modules', $moduleData, [
                    'module_id' => $data['module_id']
                ])->execute();
                $message = 'Module updated successfully';
            } else {
                // Create new module
                Yii::$app->db->createCommand()->insert('course_modules', $moduleData)->execute();
                $moduleId = Yii::$app->db->getLastInsertID();
                $message = 'Module created successfully';
            }

            $transaction->commit();

            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => true, 'message' => $message];
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Failed: ' . $e->getMessage()];
        }
    }

    /**
     * Delete course module
     */
    public function actionDeleteModule()
    {
        $permissions = $this->checkPermission(2, 8);
        if (!$permissions || $permissions['can_delete'] == '0') {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        if (!Yii::$app->request->isPost) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Invalid request'];
        }

        $module_id = Yii::$app->request->post('module_id');
        if (!$module_id) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Module ID required'];
        }

        try {
            // Delete progress records first
            Yii::$app->db->createCommand()->delete('course_progress', [
                'module_id' => $module_id
            ])->execute();

            // Delete module
            Yii::$app->db->createCommand()->delete('course_modules', [
                'module_id' => $module_id
            ])->execute();

            $this->logActivity('Deleted course module', 'delete', $module_id);

            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => true, 'message' => 'Module deleted successfully'];
        } catch (\Exception $e) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Failed: ' . $e->getMessage()];
        }
    }

    /**
     * Get course details with modules
     */
    public function actionGetCourseDetails()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $course_id = Yii::$app->request->get('course_id');
        if (!$course_id) {
            return ['success' => false, 'message' => 'Course ID required'];
        }

        try {
            // Get course details
            $course = Yii::$app->db->createCommand(
                "SELECT oc.*, 
                        CONCAT(u.first_name, ' ', u.last_name) as instructor_name
                 FROM online_courses oc
                 LEFT JOIN system_users u ON oc.instructor_id = u.id
                 WHERE oc.course_id = :course_id
                 AND oc.school_id = :school_id"
            )->bindValues([
                ':course_id' => $course_id,
                ':school_id' => $this->school_id
            ])->queryOne();

            if (!$course) {
                return ['success' => false, 'message' => 'Course not found'];
            }

            // Get modules
            $modules = Yii::$app->db->createCommand(
                "SELECT * FROM course_modules 
                 WHERE course_id = :course_id 
                 ORDER BY module_order ASC"
            )->bindValue(':course_id', $course_id)->queryAll();

            // Get enrollment count
            $enrollmentCount = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM course_enrollments 
                 WHERE course_id = :course_id"
            )->bindValue(':course_id', $course_id)->queryScalar();

            return [
                'success' => true,
                'course' => $course,
                'modules' => $modules,
                'enrollment_count' => $enrollmentCount
            ];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Delete course enrollment
     */
    public function actionDeleteEnrollment()
    {
        $permissions = $this->checkPermission(2, 8);
        if (!$permissions || $permissions['can_delete'] == '0') {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Permission denied'];
        }

        if (!Yii::$app->request->isPost) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Invalid request'];
        }

        $enrollment_id = Yii::$app->request->post('enrollment_id');
        if (!$enrollment_id) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Enrollment ID required'];
        }

        $transaction = Yii::$app->db->beginTransaction();

        try {
            // Delete progress records
            Yii::$app->db->createCommand()->delete('course_progress', [
                'enrollment_id' => $enrollment_id
            ])->execute();

            // Delete subscriptions
            Yii::$app->db->createCommand()->delete('course_subscriptions', [
                'enrollment_id' => $enrollment_id
            ])->execute();

            // Delete enrollment
            Yii::$app->db->createCommand()->delete('course_enrollments', [
                'enrollment_id' => $enrollment_id,
                'school_id' => $this->school_id
            ])->execute();

            $transaction->commit();
            $this->logActivity('Deleted course enrollment', 'delete', $enrollment_id);

            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => true, 'message' => 'Enrollment deleted successfully'];
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Failed: ' . $e->getMessage()];
        }
    }
}
