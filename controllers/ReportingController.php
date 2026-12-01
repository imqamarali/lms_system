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

use app\components\ExaminationService;

class ReportingController extends Controller
{
    public $school_id;
    public $role_id;
    public $session_id;
    public function init()
    {
        parent::init();
        $school_id = Yii::$app->Component->School_id();
        $role_id = Yii::$app->Component->CheckRole();
        $session_id = Yii::$app->Component->ActiveSession();
        $this->school_id = $school_id;
        $this->role_id = $role_id;
        $this->session_id = $session_id;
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
        $actions = 'reporting/' . $action->id;
        if (Yii::$app->session->has('user_array') == NULL)
            $this->redirect(['site/index']);
        else if (Yii::$app->Permissions->checkMethod($actions)) {
            $this->enableCsrfValidation = false;
            return parent::beforeAction($action);
        } else {
            Yii::$app->session->setFlash('toast', 'Unauthorized access... Please contact support team.');
            $this->redirect(['site/index']);
        }
    }
    public function actionIndex()
    {
        $module_id = 116;
        $feature_id = null;

        $current_url = "http://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
        $parsed_url = parse_url($current_url);
        $query_string = isset($parsed_url['query']) ? $parsed_url['query'] : '';
        $query_parts = explode('&', $query_string);
        $last_part = end($query_parts);
        if (is_numeric($last_part) && (int)$last_part == $last_part) {
            $feature_id = $last_part;
        }

        $query = "SELECT permissions.*,modules_features.name,  modules_features.id as feature_id
                FROM `permissions` 
                LEFT JOIN modules_features on permissions.feature_id=modules_features.id
                WHERE permissions.module_id=$module_id and permissions.role_id=" . $this->role_id . " 
                AND permissions.can_view = 1 ORDER BY modules_features.order_by ASC";
        $features = Yii::$app->db->createCommand($query)->queryAll();

        if (count($features) == 0) {
            Yii::$app->session->setFlash('toast', 'Unauthorized access...');
            return $this->redirect(['site/index']);
        }

        return $this->render('index', ['feature_id' => $feature_id, 'features' => $features]);
    }
    public function actionGetreports()
    {
        // sleep(5); // Sleep for 5 seconds
        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();
            $type = $data['report_type'];
            $query = "SELECT r.* FROM `reports` r 
                    LEFT JOIN reports_permissions rp ON (r.id = rp.report_id AND rp.feature_id = $type)
                    WHERE r.active = 1 AND r.feature_id = $type AND rp.role_id=" . $this->role_id . " AND rp.can_view = 1";

            $reports = Yii::$app->db->createCommand($query)->queryAll();
            if (count($reports) > 0) {
                $html = '<ul class="reportlists">';
                foreach ($reports as $report) {
                    $link = $report['link'];
                    if (!$link) {
                        $link = "javascript:void(0)";
                    }
                    $html .= '<li class="col-lg-3 report-item">';
                    $html .= '<a  href="javascript:void(0);" onclick="loadPartialView(\'index.php?r=' . $link . '\'); highlightItem(this);">';
                    $html .= '<i class="fa fa-file-text-o"></i> ' . $report['name'];
                    $html .= '</a>';
                    $html .= '</li>';
                }
                $html .= '</ul>';
                return $html;
                // return json_encode($reports);
            } else {
                return '<div style="text-align:center;">No Report found</div>';
            }
        }

        return json_encode([]);
    }
    public function actionStudent_report()
    {
        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            $where = '';
            $params = [];
            $limit = 20;
            if (!empty($postData['display_pages'])) {
                $limit = (int)$postData['display_pages'];
            }
            $page = isset($postData['page']) ? (int)$postData['page'] : 1;
            $offset = ($page - 1) * $limit; // Offset for pagination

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

            // Query to get the student data with pagination
            $students = Yii::$app->db->createCommand(
                "SELECT DISTINCT std.student_id, std.admission_no, CONCAT(std.first_name, ' ', std.last_name) as std_name, 
                    std.roll_no, classes.id as class_id, classes.class_name,
                    sections.id as section_id, sections.section_name, par.father_name, std.dob,
                    std.gender, std_cat.name, std.mobile_number
                    FROM students std
                    LEFT JOIN parents par ON std.student_id = par.student_id
                    LEFT JOIN classes ON classes.id = std.class_id
                    LEFT JOIN sections ON sections.id = std.section_id
                    LEFT JOIN student_categories std_cat ON std_cat.id = std.category_id
                    WHERE std.disable_id IS NULL AND std.school_id = '" . $this->school_id . "'  $where
                    ORDER BY std.admission_no, std.roll_no
                    LIMIT $limit OFFSET $offset"
            )->bindValues($params)->queryAll();
            $totalStudents = Yii::$app->db->createCommand(
                "SELECT COUNT(DISTINCT std.student_id)
                    FROM students std
                    LEFT JOIN parents par ON std.student_id = par.student_id
                    LEFT JOIN classes ON classes.id = std.class_id
                    LEFT JOIN sections ON sections.id = std.section_id
                    LEFT JOIN student_categories std_cat ON std_cat.id = std.category_id
                    WHERE std.disable_id IS NULL AND std.school_id = '" . $this->school_id . "'  $where"
            )->bindValues($params)->queryScalar();

            $totalPages = ceil($totalStudents / $limit);

            // Log activity
            Yii::$app->Component->Activitylog(
                'Viewed student report',
                'view',
                null,
                'reporting',
                ['page' => $page, 'total_students' => $totalStudents, 'filters' => $postData]
            );

            return $this->renderPartial('students/partial_views/_student_report_data', [
                'students' => $students,
                'totalPages' => $totalPages,
                'currentPage' => $page
            ]);
        }



        $categories = Yii::$app->db->createCommand('SELECT * FROM `student_categories`')->queryAll();
        $students = [];
        return $this->renderPartial('students/student_report', [


            'categories' => $categories,
            'students' => $students
        ]);
    }
    public function actionStudent_history()
    {
        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            $where = '';
            $params = [];
            $limit = 20;
            if (!empty($postData['display_pages'])) {
                $limit = (int)$postData['display_pages'];
            }
            $page = isset($postData['page']) ? (int)$postData['page'] : 1;
            $offset = ($page - 1) * $limit;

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

            // Query to get students with their promotion history
            $students = Yii::$app->db->createCommand(
                "SELECT DISTINCT std.student_id, std.admission_no, CONCAT(std.first_name, ' ', std.last_name) as std_name, 
                    std.roll_no, classes.id as class_id, classes.class_name,
                    sections.id as section_id, sections.section_name, par.father_name, std.dob,
                    std.gender, std_cat.name, std.mobile_number
                    FROM students std
                    LEFT JOIN parents par ON std.student_id = par.student_id
                    LEFT JOIN classes ON classes.id = std.class_id
                    LEFT JOIN sections ON sections.id = std.section_id
                    LEFT JOIN student_categories std_cat ON std_cat.id = std.category_id
                    WHERE std.disable_id IS NULL AND std.school_id = '" . $this->school_id . "'  $where
                    ORDER BY std.admission_no, std.roll_no
                    LIMIT $limit OFFSET $offset"
            )->bindValues($params)->queryAll();

            // Get promotion history for each student
            foreach ($students as &$student) {
                $promotions = Yii::$app->db->createCommand("
                    SELECT sp.*, 
                        fc.class_name as from_class_name,
                        tc.class_name as to_class_name,
                        fs.section_name as from_section_name,
                        ts.section_name as to_section_name,
                        CONCAT(u.first_name, ' ', u.last_name) as promoted_by_name
                    FROM student_promotions sp
                    LEFT JOIN classes fc ON sp.from_class_id = fc.id
                    LEFT JOIN classes tc ON sp.to_class_id = tc.id
                    LEFT JOIN sections fs ON sp.from_section_id = fs.id
                    LEFT JOIN sections ts ON sp.to_section_id = ts.id
                    LEFT JOIN system_users u ON sp.promoted_by = u.id
                    WHERE sp.student_id = :student_id AND sp.school_id = :school_id
                    ORDER BY sp.promoted_at DESC
                ")->bindValues([
                    ':student_id' => $student['student_id'],
                    ':school_id' => $this->school_id
                ])->queryAll();
                $student['promotions'] = $promotions;
            }

            $totalStudents = Yii::$app->db->createCommand(
                "SELECT COUNT(DISTINCT std.student_id)
                    FROM students std
                    LEFT JOIN parents par ON std.student_id = par.student_id
                    LEFT JOIN classes ON classes.id = std.class_id
                    LEFT JOIN sections ON sections.id = std.section_id
                    LEFT JOIN student_categories std_cat ON std_cat.id = std.category_id
                    WHERE std.disable_id IS NULL AND std.school_id = '" . $this->school_id . "'  $where"
            )->bindValues($params)->queryScalar();

            $totalPages = ceil($totalStudents / $limit);

            // Log activity
            Yii::$app->Component->Activitylog(
                'Viewed student history report',
                'view',
                null,
                'reporting',
                ['page' => $page, 'total_students' => $totalStudents, 'filters' => $postData]
            );

            return $this->renderPartial('students/partial_views/_student_history_data', [
                'students' => $students,
                'totalPages' => $totalPages,
                'currentPage' => $page
            ]);
        }

        $categories = Yii::$app->db->createCommand('SELECT * FROM `student_categories`')->queryAll();
        $students = [];
        return $this->renderPartial('students/student_history', [
            'categories' => $categories,
            'students' => $students
        ]);
    }

    public function actionStudent_classsection()
    {
        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();

            $limit = 20;

            $page = isset($postData['page']) ? (int)$postData['page'] : 1;
            $offset = ($page - 1) * $limit;
            $school = Yii::$app->db->createCommand("SELECT * FROM school WHERE school_id = '" . $this->school_id . "'")->queryOne();
            $overall_stds = Yii::$app->db->createCommand("SELECT COUNT(student_id) as total FROM students WHERE school_id = '" . $this->school_id . "'")->queryOne();
            $classes = Yii::$app->db->createCommand("SELECT * FROM classes")->queryAll();
            $class_details = [];

            foreach ($classes as &$class) {
                $class_id = $class['id'];
                $students = Yii::$app->db->createCommand("SELECT COUNT(student_id) as total FROM students WHERE class_id = $class_id AND school_id = '" . $this->school_id . "'")->queryOne();
                $class_students = Yii::$app->db->createCommand("SELECT * FROM students WHERE class_id = $class_id AND school_id = '" . $this->school_id . "'")->queryAll();
                $sections_details = [];


                $sections_details = []; // To store the unique sections
                $added_section_ids = []; // To track the section IDs that have already been added

                foreach ($class_students as &$student) {
                    $section_id = $student['section_id'];
                    if (in_array($section_id, $added_section_ids)) {
                        continue;
                    }
                    $section = Yii::$app->db->createCommand("SELECT * FROM sections WHERE id = $section_id")->queryOne();
                    $section_students = Yii::$app->db->createCommand("SELECT COUNT(student_id) as total FROM students WHERE class_id = $class_id AND section_id = $section_id AND school_id = '" . $this->school_id . "'")->queryOne();
                    $sections_details[] = [
                        'section_name' => $section['section_name'],
                        'total_students' => $section_students['total']
                    ];
                    $added_section_ids[] = $section_id;
                }

                $class_details[] = [
                    'sr_no' => count($class_details) + 1,
                    'class_name' => $class['class_name'],
                    'total_students' => $students['total'],
                    'sections' => $sections_details
                ];
            }
            $info = [
                'school_name' => $school['school_name'],
                'overall_students' => $overall_stds['total'],
                'class_details' => $class_details
            ];
            // echo json_encode($info);exit;
            $totalStudents = $overall_stds['total'];
            $totalPages = ceil($totalStudents / $limit);

            // Log activity
            Yii::$app->Component->Activitylog(
                'Viewed class section report',
                'view',
                null,
                'reporting',
                ['total_students' => $totalStudents, 'total_classes' => count($class_details)]
            );

            return $this->renderPartial('students/partial_views/_class_section_report', [
                'info' => $info,
                'totalPages' => $totalPages,
                'currentPage' => $page
            ]);
        }


        $students = [];
        return $this->renderPartial('students/student_class_report', [
            'students' => $students
        ]);
    }
    public function actionLogindetails()
    {
        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            $where = '';
            $params = [];
            $limit = 20;
            if (!empty($postData['display_pages'])) {
                $limit = (int)$postData['display_pages'];
            }
            $page = isset($postData['page']) ? (int)$postData['page'] : 1;
            $offset = ($page - 1) * $limit;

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
                    std.gender, std_cat.name, std.mobile_number, su.username, su.password
                    FROM students std
                    LEFT JOIN parents par ON std.student_id = par.student_id
                    LEFT JOIN classes ON classes.id = std.class_id
                    LEFT JOIN sections ON sections.id = std.section_id
                    LEFT JOIN student_categories std_cat ON std_cat.id = std.category_id
                    LEFT JOIN system_users su ON (std.student_id = su.referance AND su.role_id= 4)
                    WHERE std.disable_id IS NULL AND std.school_id = '" . $this->school_id . "'  $where
                    ORDER BY std.admission_no, std.roll_no
                    LIMIT $limit OFFSET $offset"
            )->bindValues($params)->queryAll();
            $totalStudents = Yii::$app->db->createCommand(
                "SELECT COUNT(DISTINCT std.student_id)
                    FROM students std
                    LEFT JOIN parents par ON std.student_id = par.student_id
                    LEFT JOIN classes ON classes.id = std.class_id
                    LEFT JOIN sections ON sections.id = std.section_id
                    LEFT JOIN student_categories std_cat ON std_cat.id = std.category_id
                    WHERE std.disable_id IS NULL AND std.school_id = '" . $this->school_id . "'  $where"
            )->bindValues($params)->queryScalar();

            $totalPages = ceil($totalStudents / $limit);

            // Log activity
            Yii::$app->Component->Activitylog(
                'Viewed student login details report',
                'view',
                null,
                'reporting',
                ['page' => $page, 'total_students' => $totalStudents]
            );

            return $this->renderPartial('students/partial_views/_logindetails_data', [
                'students' => $students,
                'totalPages' => $totalPages,
                'currentPage' => $page
            ]);
        }



        $categories = Yii::$app->db->createCommand('SELECT * FROM `student_categories`')->queryAll();
        $students = [];
        return $this->renderPartial('students/login_details', [


            'categories' => $categories
        ]);
    }
    public function actionStudent_classsubject()
    {
        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();

            $school = Yii::$app->db->createCommand("SELECT * FROM school WHERE school_id = '" . $this->school_id . "'")->queryOne();
            $where = '1=1 ';
            if (!empty($postData['class'])) {
                $where .= " AND std.class_id = '" . $postData['class'] . "' ";
            }

            // [
            //     'class_name' => $class['class_name'],
            //     'sections' => [
            //         ['section_name' => $class['section_name']],
            //         ['section_name' => $class['section_name']],
            //         ['section_name' => $class['section_name']]
            //     ],
            //     'subjects' => [
            //         ['subject_name' => "Mathematics (202)",],
            //         ['subject_name' => "Mathematics (202)",],
            //         ['subject_name' => "Mathematics (202)",]
            //     ],

            //     'teachers' => [
            //         ["name" => "Teacher 1 (13123)"] 
            //     ],
            //     'timings' => [],
            // ];
            $class_details = [];

            $classes = Yii::$app->db->createCommand("SELECT 
                                    DISTINCT std.`class_id`, 
                                    std.`section_id`,
                                    c.class_name,
                                    std.`school_id`, 
                                    sec.section_name
                                FROM `students` std
                                LEFT JOIN classes c ON (std.class_id = c.id)
                                LEFT JOIN sections sec ON (std.section_id = sec.id)
                                WHERE $where AND std.school_id = '" . $this->school_id . "'
                                ORDER BY std.class_id, std.session_id")->queryAll();

            foreach ($classes as $class) {
                $class_id = $class['class_id'];
                $section_id = $class['section_id'];

                // Initialize the class details structure with unique class name
                if (!isset($class_details[$class_id])) {
                    $class_details[$class_id] = [
                        'class_name' => $class['class_name'],
                        'sections' => [],
                        'subjects' => [],
                        'teachers' => [],
                        'timings' => [],
                    ];
                }

                // Add section if it's not already added for the class
                $section_exists = false;
                foreach ($class_details[$class_id]['sections'] as $section) {
                    if ($section['section_name'] === $class['section_name']) {
                        $section_exists = true;
                        break;
                    }
                }
                if (!$section_exists) {
                    $class_details[$class_id]['sections'][] = ['section_name' => $class['section_name']];
                }

                // Get subject groups for this class
                $subject_groups = Yii::$app->db->createCommand(
                    "SELECT `subject_group_id`, `group_name`, 
                            `class_id`, `section_ids`, `subject_ids`, `session_id`,
                            `comments`, `created_at`, `school_id` 
                     FROM `subject_groups`
                     WHERE `class_id` = $class_id AND school_id = '" . $this->school_id . "'"
                )->queryAll();

                foreach ($subject_groups as $subject_group) {
                    // Decode section_ids and subject_ids
                    $section_ids = json_decode($subject_group['section_ids'], true);
                    $subject_ids = json_decode($subject_group['subject_ids'], true);

                    if (in_array($section_id, $section_ids)) {
                        foreach ($subject_ids as $subject_id) {
                            // Get subject name
                            $subject = Yii::$app->db->createCommand("SELECT id,  CONCAT(subject_name, ' (', subject_code , ')') as subject_name FROM subjects WHERE id = $subject_id")->queryOne();

                            // Add subject if not already added for the class
                            $subject_exists = false;
                            foreach ($class_details[$class_id]['subjects'] as $existing_subject) {
                                if ($existing_subject['subject_name'] === $subject['subject_name']) {
                                    $subject_exists = true;
                                    break;
                                }
                            }
                            if (!$subject_exists) {
                                $class_details[$class_id]['subjects'][] = ['subject_name' => $subject['subject_name']];
                            }

                            // Get teachers for this class and section
                            $class_teachers = Yii::$app->db->createCommand(
                                "SELECT `id`, `class_id`, `section_id`, `teacher_ids`, 
                                        `session_id`, `description`, `created_at`, `updated_at`, 
                                        `school_id` FROM `class_teachers` 
                                 WHERE `class_id` = $class_id AND `section_id` = $section_id AND school_id = '" . $this->school_id . "'"
                            )->queryOne();

                            if ($class_teachers) {
                                $teacher_ids = $class_teachers['teacher_ids'];
                                $teachers = Yii::$app->db->createCommand(
                                    "SELECT
                                        CONCAT(s.first_name, ' ', s.last_name , ' (', s.staff_id , ')') as name
                                        FROM staff s WHERE s.staff_id IN (" . $teacher_ids . ") AND school_id = '" . $this->school_id . "'"
                                )->queryAll();

                                // Add teachers if not already added
                                foreach ($teachers as $teacher) {
                                    $teacher_exists = false;
                                    foreach ($class_details[$class_id]['teachers'] as $existing_teacher) {
                                        if ($existing_teacher['name'] === $teacher['name']) {
                                            $teacher_exists = true;
                                            break;
                                        }
                                    }
                                    if (!$teacher_exists) {
                                        $class_details[$class_id]['teachers'][] = ['name' => $teacher['name']];
                                    }
                                }
                            }
                        }
                    }
                }
            }

            $class_details = array_values($class_details);


            $info = [
                'school_name' => $school['school_name'],
                'class_details' => $class_details
            ];

            // Log activity
            Yii::$app->Component->Activitylog(
                'Viewed class subject report',
                'view',
                null,
                'reporting',
                ['total_classes' => count($class_details)]
            );

            return $this->renderPartial('students/partial_views/_class_sectionsubject_report', [
                'info' => $info,
            ]);
        }


        $students = [];


        return $this->renderPartial('students/student_classsubject_report', [


            'students' => $students
        ]);
    }

    public function actionAttendance_report()
    {
        $session_id = Yii::$app->Component->ActiveSession();

        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();
            $colspans = $data['colspans'];
            $where = '';
            if (!empty($data['class'])) {
                $where .= " AND std.class_id = '" . $data['class'] . "' ";
            }
            if (!empty($data['section'])) {
                $where .= " AND std.section_id = '" . $data['section'] . "' ";
            }

            $year = $data['year'];
            $month = $data['month'];
            if (empty($year) || empty($month)) {
                return $this->renderPartial('attendance/nothingfound', ['colspans' => $colspans]);
            }
            $daysInMonth = (int)date('t', strtotime("$year-$month-01"));
            $sql = "SELECT std.student_id, std.admission_no, CONCAT(std.first_name, ' ', std.last_name) AS std_name, 
                        std.roll_no, std.dob, std.gender, std.mobile_number,
                        st.attendance_date, st.attendance_type, st.comments, st.created_at, st.updated_at
                    FROM `staff_attendance` st
                    LEFT JOIN students std ON (st.is_student = std.student_id)
                    WHERE st.staff_id IS NULL 
                        AND st.school_id = '" . $this->school_id . "' 
                        AND st.session_id = '" . $session_id . "' 
                        AND std.school_id = '" . $this->school_id . "' 
                        AND YEAR(st.attendance_date) = '" . $year . "' 
                        AND MONTH(st.attendance_date) = '" . $month . "'";

            $attendances = Yii::$app->db->createCommand($sql)->queryAll();

            $students = [];
            foreach ($attendances as $attendance) {
                $student_id = $attendance['student_id'];
                if (!isset($students[$student_id])) {
                    $students[$student_id] = [
                        'std_name' => $attendance['std_name'],
                        'attendance' => [],
                        'present' => 0,  // Present count
                        'late' => 0,  // Late count
                        'absent' => 0,  // Absent count
                        'half_day' => 0,  // Half-day count
                        'holiday' => 0,  // Holiday count
                    ];
                }

                $tooltip = 'Comments: { ' . $attendance['comments'] . '} | Created At: { ' . $attendance['created_at'] . '}';
                $day = (int)date('j', strtotime($attendance['attendance_date']));
                $attendanceType = $attendance['attendance_type'];
                if (in_array($attendanceType, ['present', 'late', 'absent', 'half_day', 'holiday'])) {
                    $students[$student_id]['attendance'][$day] = ['type' => $attendanceType, 'tooltip' => $tooltip];

                    $students[$student_id][$attendanceType] += 1;
                } else {
                    Yii::warning("Invalid attendance type: {$attendanceType} for student ID: {$student_id}");
                }
                // echo json_encode($attendanceType);exit;
            }
            if (empty($students)) {
                return $this->renderPartial('attendance/nothingfound', ['colspans' => $colspans]);
            }
            // echo json_encode($students);exit;

            // Log activity
            Yii::$app->Component->Activitylog(
                'Viewed student attendance report',
                'view',
                null,
                'reporting',
                ['year' => $year, 'month' => $month, 'total_students' => count($students)]
            );

            return $this->renderPartial('attendance/partial_views/_attendance_report_view', [
                'students' => $students,
                'colspans' => $colspans,
                'daysInMonth' => $daysInMonth
            ]);
        }

        $months = [];
        $years = [];

        $sql = "SELECT DISTINCT YEAR(attendance_date) AS year, 
                MONTH(attendance_date) AS month 
                FROM `staff_attendance` 
                WHERE is_student IS NOT NULL AND school_id = '" . $this->school_id . "'";
        $attendances = Yii::$app->db->createCommand($sql)->queryAll();
        foreach ($attendances as $row) {
            $year = $row['year'];
            $month = $row['month'];
            if (!in_array($year, $years)) {
                $years[] = $year;
            }
            $months[$year][] = $month;
        }
        rsort($years);
        return $this->renderPartial('attendance/attendance_report', [
            'months' => $months,
            'years' => $years
        ]);
    }
    public function actionAttendance_type_report()
    {

        $session_id = Yii::$app->Component->ActiveSession();

        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();
            $where = '';

            if (!empty($data['class'])) {
                $where .= " AND std.class_id = '" . $data['class'] . "' ";
            }
            if (!empty($data['section'])) {
                $where .= " AND std.section_id = '" . $data['section'] . "' ";
            }
            if ($where == '') {
                return $this->renderPartial('attendance/nothingfound', ['colspans' => 8, 'message' => 'Please Select Class...']);
            }
            if (!empty($data['attendance_type'])) {
                $where .= " AND st.attendance_type = '" . $data['attendance_type'] . "' ";
            }
            if (!empty($data['date_from']) && !empty($data['date_to'])) {
                $where .= " AND st.attendance_date BETWEEN '" . $data['date_from'] . "' AND '" . $data['date_to'] . "' ";
            }

            if (!empty($data['search_type'])) {
                $search_type = $data['search_type'];

                if ($search_type == 'today') {
                    $where .= " AND st.attendance_date = CURDATE() ";
                } elseif ($search_type == 'this_week') {
                    $where .= " AND YEARWEEK(st.attendance_date, 1) = YEARWEEK(CURDATE(), 1) ";
                } elseif ($search_type == 'last_week') {
                    $where .= " AND YEARWEEK(st.attendance_date, 1) = YEARWEEK(CURDATE(), 1) - 1 ";
                } elseif ($search_type == 'this_month') {
                    $where .= " AND MONTH(st.attendance_date) = MONTH(CURDATE()) AND YEAR(st.attendance_date) = YEAR(CURDATE()) ";
                } elseif ($search_type == 'last_month') {
                    $where .= " AND MONTH(st.attendance_date) = MONTH(CURDATE()) - 1 AND YEAR(st.attendance_date) = YEAR(CURDATE()) ";
                } elseif ($search_type == 'last_3_month') {
                    $where .= " AND st.attendance_date >= DATE_SUB(CURDATE(), INTERVAL 3 MONTH) ";
                } elseif ($search_type == 'last_6_month') {
                    $where .= " AND st.attendance_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH) ";
                } elseif ($search_type == 'last_12_month') {
                    $where .= " AND st.attendance_date >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH) ";
                } elseif ($search_type == 'this_year') {
                    $where .= " AND YEAR(st.attendance_date) = YEAR(CURDATE()) ";
                } elseif ($search_type == 'last_year') {
                    $where .= " AND YEAR(st.attendance_date) = YEAR(CURDATE()) - 1 ";
                }
            }

            // Query to fetch attendance data
            $sql = "SELECT std.student_id, std.admission_no, CONCAT(std.first_name, ' ', std.last_name) AS std_name, 
                        std.roll_no,std.mobile_number, std.dob,std.admission_date,
                        st.attendance_date, st.attendance_type, st.comments, st.created_at, st.updated_at
                    FROM `staff_attendance` st
                    LEFT JOIN students std ON (st.is_student = std.student_id)
                    WHERE st.staff_id IS NULL 
                        AND st.school_id = '" . $this->school_id . "' 
                        AND st.session_id = '" . $session_id . "' 
                        AND std.school_id = '" . $this->school_id . "' " . $where;

            $attendances = Yii::$app->db->createCommand($sql)->queryAll();
            $students = [];
            // <thead>
            //     <tr>
            //         <th>Sr No</th>
            //         <th>Admission No</th>
            //         <th>Roll No</th>
            //         <th>Student Name</th>
            //         <th>Phone Number</th>
            //         <th>DOB</th>
            //         <th>Admission Date</th>
            //         <th>Count</th>
            //     </tr>
            // </thead>
            foreach ($attendances as $attendance) {
                $student_id = $attendance['student_id'];
                if (!isset($students[$student_id])) {
                    $students[$student_id] = [
                        'student_id' => $attendance['student_id'],
                        'std_name' => $attendance['std_name'],
                        'admission_no' => $attendance['admission_no'],
                        'roll_no' => $attendance['roll_no'],
                        'mobile_number' => $attendance['mobile_number'],
                        'dob' => $attendance['dob'],
                        'admission_date' => $attendance['admission_date'],
                        'attendance_counts' => 0
                    ];
                }

                $students[$student_id]['attendance_counts'] += 1;
            }

            if (empty($students)) {
                return $this->renderPartial('attendance/nothingfound', ['colspans' => 8]);
            }

            // Log activity
            Yii::$app->Component->Activitylog(
                'Viewed attendance type report',
                'view',
                null,
                'reporting',
                ['total_students' => count($students), 'attendance_type' => $data['attendance_type'] ?? 'all']
            );

            return $this->renderPartial('attendance/partial_views/_attendance_type_report_view', [
                'students' => $students,
                'colspans' => 8,
            ]);
        }



        return $this->renderPartial('attendance/attendance_type_report', []);
    }
    public function actionDaily_attendance_report()
    {
        $session_id = Yii::$app->Component->ActiveSession();
        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            $day = $postData['day'];
            if (empty($day)) {
                return $this->renderPartial('attendance/nothingfound', ['colspans' => 12, 'message' => 'Day is Required...']);
            }
            $where = " AND st.attendance_date = '" . $day . "' ";

            $school = Yii::$app->db->createCommand("SELECT * FROM school WHERE school_id = '" . $this->school_id . "'")->queryOne();
            $class_details = [];
            $classes = Yii::$app->db->createCommand(
                "SELECT DISTINCT class_id, classes.class_name FROM students
                    LEFT JOIN classes ON (students.class_id = classes.id) 
                    WHERE students.school_id = '" . $this->school_id . "' ORDER BY class_id ASC"
            )->queryAll();


            foreach ($classes as $class) {
                $class_id = $class['class_id'];

                $sections = Yii::$app->db->createCommand(
                    "SELECT DISTINCT section_id, sections.section_name FROM students
                         LEFT JOIN sections ON (students.section_id = sections.id) 
                         WHERE students.school_id = '" . $this->school_id . "' ORDER BY section_id ASC"
                )->queryAll();

                foreach ($sections as &$section) {
                    $section_id = $section['section_id'];
                    $sql = "SELECT std.student_id, std.admission_no, CONCAT(std.first_name, ' ', std.last_name) AS std_name, 
                            std.roll_no,std.mobile_number, std.dob,std.admission_date,std.gender,
                            st.attendance_date, st.attendance_type, st.comments, st.created_at, st.updated_at
                        FROM `staff_attendance` st
                        LEFT JOIN students std ON (st.is_student = std.student_id)
                        WHERE st.staff_id IS NULL 
                            AND st.school_id = '" . $this->school_id . "' 
                            AND st.session_id = '" . $session_id . "' 
                            AND std.class_id = $class_id 
                            AND std.section_id = $section_id 
                            AND std.school_id = '" . $this->school_id . "' " . $where;
                    $attendances = Yii::$app->db->createCommand($sql)->queryAll();
                    $present_male = 0;
                    $present_female = 0;
                    $absent_male = 0;
                    $absent_female = 0;

                    foreach ($attendances as $attendance) {
                        $gender = $attendance['gender'];

                        if ($attendance['attendance_type'] == 'present' || $attendance['attendance_type'] == 'half_day') {
                            if ($gender == "Male") {
                                $present_male++;
                            } else if ($gender == "Female") {
                                $present_female++;
                            }
                        } else if ($attendance['attendance_type'] == 'absent' || $attendance['attendance_type'] == 'holiday') {
                            if ($gender == "Male") {
                                $absent_male++;
                            } else if ($gender == "Female") {
                                $absent_female++;
                            }
                        }
                    }
                    $students = Yii::$app->db->createCommand(
                        "SELECT COUNT(student_id) as total FROM students 
                        WHERE class_id = $class_id AND section_id = $section_id 
                        AND school_id = '" . $this->school_id . "'"
                    )->queryOne();
                    $total_students = count($attendances);
                    $count = $present_male + $present_female + $absent_male + $absent_female;
                    if ($count > 0) {
                        $present_total = $present_male + $present_female;
                        $present_percentage = ($total_students > 0) ? ($present_total / $total_students) * 100 : 0;
                        $absent_total = $absent_male + $absent_female;
                        $absent_percentage = ($total_students > 0) ? ($absent_total / $total_students) * 100 : 0;
                        $present_percentage = number_format($present_percentage, 2);
                        $absent_percentage = number_format($absent_percentage, 2);
                        $class_details[] = [
                            'class_details' => [
                                'name' => $class['class_name'],
                                'section' => $section['section_name'],
                                'students' => $total_students,
                            ],
                            'presents' => [
                                'male' => $present_male,
                                'female' => $present_female,
                                'total' => $present_total,
                            ],
                            'absents' => [
                                'male' => $absent_male,
                                'female' => $absent_female,
                                'total' => $absent_total,
                            ],
                            'present%' => $present_percentage,
                            'absent%' => $absent_percentage,
                        ];
                    }
                }
            }
            $info = [
                'school_name' => $school['school_name'],
                'class_details' => $class_details
            ];

            // Log activity
            Yii::$app->Component->Activitylog(
                'Viewed daily attendance report',
                'view',
                null,
                'reporting',
                ['day' => $day, 'total_classes' => count($class_details)]
            );

            return $this->renderPartial('attendance/partial_views/_daily_attendance_report_view', ['info' => $info]);
        }


        return $this->renderPartial('attendance/daily_attendance_report');
    }
    public function actionStaff_attendance_report()
    {

        $session_id = Yii::$app->Component->ActiveSession();

        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();
            $colspans = $data['colspans'];
            $where = '';
            if (!empty($data['role'])) {
                $where .= " AND st.role = '" . $data['role'] . "' ";
            }
            $year = $data['year'];
            $month = $data['month'];
            if (empty($year) || empty($month)) {
                return $this->renderPartial('attendance/nothingfound', ['colspans' => $colspans]);
            }
            $daysInMonth = (int)date('t', strtotime("$year-$month-01"));

            $sql = "SELECT 
                    s.staff_id, CONCAT(s.first_name, ' ', s.last_name) as staff_name,
                    r.name AS role, d.designation_name AS designation,
                    dept.department_name AS department, st.attendance_date, 
                    st.attendance_type, st.comments, st.created_at, st.updated_at 
                    FROM `staff_attendance` st 
                    LEFT JOIN staff s ON (st.staff_id = s.staff_id) 
                    LEFT JOIN roles r ON (s.role_id = r.id)
                    LEFT JOIN designations d ON (s.designation_id = d.designation_id)
                    LEFT JOIN departments dept ON (s.department_id = dept.department_id) 
                    WHERE st.staff_id IS NOT NULL
                        AND st.school_id = '" . $this->school_id . "' 
                        AND st.session_id = '" . $session_id . "' 
                        AND s.school_id = '" . $this->school_id . "'
                        AND YEAR(st.attendance_date) = '" . $year . "' 
                        AND MONTH(st.attendance_date) = '" . $month . "'
                    ";
            $attendances = Yii::$app->db->createCommand($sql)->queryAll();

            $students = [];
            foreach ($attendances as $attendance) {
                $student_id = $attendance['staff_id'];
                if (!isset($students[$student_id])) {
                    $students[$student_id] = [
                        'staff_name' => $attendance['staff_name'],
                        'attendance' => [],
                        'present' => 0,  // Present count
                        'late' => 0,  // Late count
                        'absent' => 0,  // Absent count
                        'half_day' => 0,  // Half-day count
                        'holiday' => 0,  // Holiday count
                    ];
                }

                $tooltip = 'Comments: { ' . $attendance['comments'] . '} | Created At: { ' . $attendance['created_at'] . '}';
                $day = (int)date('j', strtotime($attendance['attendance_date']));
                $attendanceType = $attendance['attendance_type'];
                if (in_array($attendanceType, ['present', 'late', 'absent', 'half_day', 'holiday'])) {
                    $students[$student_id]['attendance'][$day] = ['type' => $attendanceType, 'tooltip' => $tooltip];

                    $students[$student_id][$attendanceType] += 1;
                } else {
                    Yii::warning("Invalid attendance type: {$attendanceType} for Staff ID: {$student_id}");
                }
                // echo json_encode($attendanceType);exit;
            }
            if (empty($students)) {
                return $this->renderPartial('attendance/nothingfound', ['colspans' => $colspans]);
            }
            // echo json_encode($students);exit;

            // Log activity
            Yii::$app->Component->Activitylog(
                'Viewed staff attendance report',
                'view',
                null,
                'reporting',
                ['year' => $year, 'month' => $month, 'total_staff' => count($students)]
            );

            return $this->renderPartial('attendance/partial_views/_staff_attendance_report_view', [
                'students' => $students,
                'colspans' => $colspans,
                'daysInMonth' => $daysInMonth
            ]);
        }

        $months = [];
        $years = [];

        $sql = "SELECT DISTINCT YEAR(attendance_date) AS year, 
                MONTH(attendance_date) AS month FROM `staff_attendance` 
                WHERE staff_id IS NOT NULL AND  school_id = '" . $this->school_id . "'";
        $attendances = Yii::$app->db->createCommand($sql)->queryAll();
        foreach ($attendances as $row) {
            $year = $row['year'];
            $month = $row['month'];
            if (!in_array($year, $years)) {
                $years[] = $year;
            }
            $months[$year][] = $month;
        }
        rsort($years);
        $staff = Yii::$app->db->createCommand("SELECT * FROM `roles` WHERE id NOT IN (1,4)")->queryAll();
        return $this->renderPartial('attendance/staff_attendance_report', [
            'staff' => $staff,
            'months' => $months,
            'years' => $years
        ]);
    }

    public function actionRank()
    {
        $session_id = Yii::$app->Component->ActiveSession();
        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            $exam_group = $postData['exam_group'];
            $exam_id = $postData['exam_id'];
            $class = $postData['class'] ?? null;
            $section = $postData['section'] ?? null;

            $students = [];
            $exam_subjects = [];
            $exam_students = [];
            $subjects_info = array();
            if ($exam_group && $exam_id) {
                $where = "";
                if ($class) {
                    $where .= " AND std.class_id = $class";
                }
                if ($section) {
                    $where .= "  AND std.section_id = $section";
                }
                if ($exam_id) {
                    $where .= " AND es.exam_id = $exam_id";
                }


                $exam_subjects = Yii::$app->db->createCommand(
                    "SELECT es.exam_subject_id, es.exam_id, es.subject_id, s.subject_name, es.marks_max, es.marks_min
                        FROM `exam_subjects` es
                        LEFT JOIN subjects s ON (es.subject_id = s.id)
                        WHERE es.exam_id = '$exam_id'
                        AND es.school_id = '" . $this->school_id . "'
                        ORDER BY `exam_subject_id` ASC"
                )->queryAll();
                $exam_students = Yii::$app->db->createCommand(
                    "SELECT
                            std.student_id,
                            std.admission_no,
                            std.roll_no,
                            CONCAT(std.first_name, ' ', std.last_name) as std_name,
                            es.exam_id,
                            es.student_exam_id
                    FROM exam_student es
                    LEFT JOIN students std ON (es.student_id = std.student_id)
                    WHERE es.exam_id = '$exam_id'
                    AND es.school_id = '" . $this->school_id . "'
                    $where
                    GROUP BY std.student_id"
                )->queryAll();

                foreach ($exam_students as &$exam_std) {
                    $student_id = $exam_std['student_id'];
                    $student_exam_id = $exam_std['student_exam_id'];
                    $exam_std['subjects'] = [];
                    foreach ($exam_subjects as $exam_subj) {
                        $subject_id = $exam_subj['exam_subject_id'];
                        $marks = Yii::$app->db->createCommand(
                            "SELECT
                                    emar.exam_marks_id,
                                    emar.exam_id,
                                    emar.exam_subject_id,
                                    emar.attendance,
                                    emar.marks,
                                    emar.comments
                            FROM exam_marks emar
                            WHERE emar.student_exam_id = '$student_exam_id'
                            AND emar.exam_subject_id = '$subject_id'
                            AND emar.student_id = '$student_id'"
                        )->queryOne();
                        $exam_std['subjects'][$subject_id] = [
                            'subject_name' => $exam_subj['subject_name'],
                            'marks_max' => $exam_subj['marks_max'],
                            'marks_min' => $exam_subj['marks_min'],
                            'marks' => $marks ? $marks['marks'] : null,
                            'attendance' => $marks ? $marks['attendance'] : null,
                            'comments' => $marks ? $marks['comments'] : null,
                        ];
                    }
                }
            }

            // Log activity
            Yii::$app->Component->Activitylog(
                'Viewed exam rank report',
                'view',
                $exam_id,
                'reporting',
                [
                    'exam_id' => $exam_id,
                    'exam_group' => $exam_group,
                    'total_students' => count($exam_students),
                    'total_subjects' => count($exam_subjects)
                ]
            );

            return $this->renderPartial('examinations/partial_views/_rank_view', [
                'exam_subjects' => $exam_subjects,
                'students' => $exam_students,
                'subject_info' => $subjects_info,
                'filter' => [
                    "group" => $exam_group,
                    "exam" => $exam_id,
                    "class" => $class,
                    "section" => $section
                ]
            ]);
        }

        $exams = ExaminationService::getExams($this->school_id, $this->session_id);



        return $this->renderPartial('examinations/rank', [
            'exams' => $exams
        ]);
    }

    public function actionGetexams()
    {
        $exam_group_id = $_POST['exam_group_id'] ?? null;

        if ($exam_group_id) {
            $exams = Yii::$app->db->createCommand("SELECT * FROM `exam` WHERE exam_group_id = $exam_group_id AND school_id = '" . $this->school_id . "'")->queryAll();
            echo json_encode($exams);
        } else {
            echo json_encode([]);
        }
    }

    public function actionStaff_report()
    {
        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            $where = '';
            $params = [];
            $limit = 20;
            if (!empty($postData['display_pages'])) {
                $limit = (int)$postData['display_pages'];
            }
            $page = isset($postData['page']) ? (int)$postData['page'] : 1;
            $offset = ($page - 1) * $limit; // Offset for pagination

            if (!empty($postData['staff_id'])) {
                $where .= " AND s.staff_id = :staff_id";
                $params[':staff_id'] = $postData['staff_id'];
            }
            if (!empty($postData['name'])) {
                $where .= " AND (s.first_name LIKE :name OR s.last_name LIKE :name)";
                $params[':name'] = '%' . $postData['name'] . '%';
            }
            if (!empty($postData['email'])) {
                $where .= " AND s.email LIKE :email";
                $params[':email'] = '%' . $postData['email'] . '%';
            }
            if (!empty($postData['role'])) {
                $where .= " AND s.role_id = :role_id";
                $params[':role_id'] = $postData['role'];
            }
            if (!empty($postData['designation'])) {
                $where .= " AND s.designation_id = :designation_id";
                $params[':designation_id'] = $postData['designation'];
            }
            if (!empty($postData['department'])) {
                $where .= " AND s.department_id = :department_id";
                $params[':department_id'] = $postData['department'];
            }

            // Query to get the staff data with pagination
            $staff = Yii::$app->db->createCommand(
                "SELECT DISTINCT s.staff_id, CONCAT(s.first_name, ' ', s.last_name) as staff_name, 
                    s.father_name, s.email, s.phone, s.gender, s.dob, s.doj,
                    r.name AS role, r.id as role_id,
                    d.designation_name AS designation, d.designation_id,
                    dept.department_name AS department, dept.department_id,
                    s.qualification, s.experience
                    FROM staff s
                    LEFT JOIN roles r ON s.role_id = r.id
                    LEFT JOIN designations d ON s.designation_id = d.designation_id
                    LEFT JOIN departments dept ON s.department_id = dept.department_id
                    WHERE s.disable_id IS NULL AND s.school_id = '" . $this->school_id . "'  $where
                    ORDER BY s.staff_id
                    LIMIT $limit OFFSET $offset"
            )->bindValues($params)->queryAll();

            $totalStaff = Yii::$app->db->createCommand(
                "SELECT COUNT(DISTINCT s.staff_id)
                    FROM staff s
                    LEFT JOIN roles r ON s.role_id = r.id
                    LEFT JOIN designations d ON s.designation_id = d.designation_id
                    LEFT JOIN departments dept ON s.department_id = dept.department_id
                    WHERE s.disable_id IS NULL AND s.school_id = '" . $this->school_id . "'  $where"
            )->bindValues($params)->queryScalar();

            $totalPages = ceil($totalStaff / $limit);

            // Log activity
            Yii::$app->Component->Activitylog(
                'Viewed staff report',
                'view',
                null,
                'reporting',
                ['page' => $page, 'total_staff' => $totalStaff, 'filters' => $postData]
            );

            return $this->renderPartial('staff/partial_views/_staff_report_data', [
                'staff' => $staff,
                'totalPages' => $totalPages,
                'currentPage' => $page
            ]);
        }

        // Get roles, designations, and departments for filters
        $roles = Yii::$app->db->createCommand('SELECT * FROM `roles` WHERE id NOT IN (1,4)')->queryAll();
        $designations = Yii::$app->db->createCommand('SELECT * FROM `designations`')->queryAll();
        $departments = Yii::$app->db->createCommand('SELECT * FROM `departments`')->queryAll();
        $staff = [];

        return $this->renderPartial('staff/staff_report', [
            'roles' => $roles,
            'designations' => $designations,
            'departments' => $departments,
            'staff' => $staff
        ]);
    }

    public function actionPayroll()
    {
        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            $where = '';
            $params = [];
            $limit = 20;
            if (!empty($postData['display_pages'])) {
                $limit = (int)$postData['display_pages'];
            }
            $page = isset($postData['page']) ? (int)$postData['page'] : 1;
            $offset = ($page - 1) * $limit;

            if (!empty($postData['staff_id'])) {
                $where .= " AND s.staff_id = :staff_id";
                $params[':staff_id'] = $postData['staff_id'];
            }
            if (!empty($postData['name'])) {
                $where .= " AND (s.first_name LIKE :name OR s.last_name LIKE :name)";
                $params[':name'] = '%' . $postData['name'] . '%';
            }
            if (!empty($postData['role'])) {
                $where .= " AND s.role_id = :role_id";
                $params[':role_id'] = $postData['role'];
            }
            if (!empty($postData['designation'])) {
                $where .= " AND s.designation_id = :designation_id";
                $params[':designation_id'] = $postData['designation'];
            }
            if (!empty($postData['department'])) {
                $where .= " AND s.department_id = :department_id";
                $params[':department_id'] = $postData['department'];
            }
            if (!empty($postData['month'])) {
                $where .= " AND sp.month = :month";
                $params[':month'] = $postData['month'];
            }
            if (!empty($postData['year'])) {
                $where .= " AND sp.year = :year";
                $params[':year'] = $postData['year'];
            }
            if (!empty($postData['status'])) {
                $where .= " AND sp.status = :status";
                $params[':status'] = $postData['status'];
            }

            // Query to get the payroll data with pagination
            $payroll = Yii::$app->db->createCommand(
                "SELECT DISTINCT sp.payroll_id, sp.staff_id, sp.month, sp.year,
                    CONCAT(s.first_name, ' ', s.last_name) as staff_name,
                    s.email, s.phone,
                    r.name AS role, r.id as role_id,
                    d.designation_name AS designation, d.designation_id,
                    dept.department_name AS department, dept.department_id,
                    sp.basic_salary, sp.total_allowance, sp.total_deduction,
                    sp.gross_salary, sp.net_salary, sp.status,
                    DATE_FORMAT(STR_TO_DATE(CONCAT(sp.year, '-', LPAD(sp.month, 2, '0'), '-01'), '%Y-%m-%d'), '%M %Y') as payroll_period
                    FROM staff_payroll sp
                    LEFT JOIN staff s ON sp.staff_id = s.staff_id
                    LEFT JOIN roles r ON s.role_id = r.id
                    LEFT JOIN designations d ON s.designation_id = d.designation_id
                    LEFT JOIN departments dept ON s.department_id = dept.department_id
                    WHERE sp.school_id = '" . $this->school_id . "' $where
                    ORDER BY sp.year DESC, sp.month DESC, s.staff_id
                    LIMIT $limit OFFSET $offset"
            )->bindValues($params)->queryAll();

            $totalPayroll = Yii::$app->db->createCommand(
                "SELECT COUNT(DISTINCT sp.payroll_id)
                    FROM staff_payroll sp
                    LEFT JOIN staff s ON sp.staff_id = s.staff_id
                    LEFT JOIN roles r ON s.role_id = r.id
                    LEFT JOIN designations d ON s.designation_id = d.designation_id
                    LEFT JOIN departments dept ON s.department_id = dept.department_id
                    WHERE sp.school_id = '" . $this->school_id . "' $where"
            )->bindValues($params)->queryScalar();

            $totalPages = ceil($totalPayroll / $limit);

            // Log activity
            Yii::$app->Component->Activitylog(
                'Viewed payroll report',
                'view',
                null,
                'reporting',
                ['page' => $page, 'total_payroll' => $totalPayroll, 'filters' => $postData]
            );

            return $this->renderPartial('payroll/partial_views/_payroll_report_data', [
                'payroll' => $payroll,
                'totalPages' => $totalPages,
                'currentPage' => $page
            ]);
        }

        // Get filter options
        $roles = Yii::$app->db->createCommand('SELECT * FROM `roles` WHERE id NOT IN (1,4)')->queryAll();
        $designations = Yii::$app->db->createCommand('SELECT * FROM `designations`')->queryAll();
        $departments = Yii::$app->db->createCommand('SELECT * FROM `departments`')->queryAll();

        // Get available months and years from payroll data
        $periods = Yii::$app->db->createCommand(
            "SELECT DISTINCT month, year 
            FROM staff_payroll 
            WHERE school_id = '" . $this->school_id . "' 
            ORDER BY year DESC, month DESC"
        )->queryAll();

        return $this->renderPartial('payroll/payroll_report', [
            'roles' => $roles,
            'designations' => $designations,
            'departments' => $departments,
            'periods' => $periods
        ]);
    }

    public function actionOnlineclasses()
    {
        return $this->renderPartial('onlineclasses/index');
    }

    /**
     * Activity Logs Report - Main View
     */
    public function actionActivities()
    {
        return $this->renderPartial('activities/index');
    }

    /**
     * Activity Logs Report - Data (AJAX endpoint)
     * Returns partial view with activity logs data
     */
    public function actionActivities_data()
    {
        Yii::$app->response->format = Response::FORMAT_RAW;
        Yii::$app->response->headers->add('Content-Type', 'text/html; charset=utf-8');

        $request = Yii::$app->request;
        $db = Yii::$app->db;

        // Get filter parameters
        $userName = trim($request->post('user_name', ''));
        $userRole = trim($request->post('user_role', ''));
        $activityType = trim($request->post('activity_type', ''));
        $module = trim($request->post('module', ''));
        $ipAddress = trim($request->post('ip_address', ''));
        $searchType = trim($request->post('search_type', ''));
        $page = (int)$request->post('page', 1);
        $perPage = (int)$request->post('display_pages', 20);

        // Build where clauses
        $whereClauses = ['1=1'];
        $params = [];

        if ($userName) {
            $whereClauses[] = "CONCAT(u.first_name, ' ', u.last_name) LIKE :user_name";
            $params[':user_name'] = "%$userName%";
        }
        if ($userRole) {
            $whereClauses[] = "u.role_id = :role_id";
            $params[':role_id'] = $userRole;
        }
        if ($activityType) {
            $whereClauses[] = "al.activitytype = :activity_type";
            $params[':activity_type'] = $activityType;
        }
        if ($module) {
            $whereClauses[] = "al.module = :module";
            $params[':module'] = $module;
        }
        if ($ipAddress) {
            $whereClauses[] = "al.ip_address LIKE :ip_address";
            $params[':ip_address'] = "%$ipAddress%";
        }

        // Date range filters
        if ($searchType) {
            switch ($searchType) {
                case 'today':
                    $whereClauses[] = "DATE(al.datetime) = CURDATE()";
                    break;
                case 'this_week':
                    $whereClauses[] = "YEARWEEK(al.datetime, 1) = YEARWEEK(CURDATE(), 1)";
                    break;
                case 'last_week':
                    $whereClauses[] = "YEARWEEK(al.datetime, 1) = YEARWEEK(CURDATE(), 1) - 1";
                    break;
                case 'this_month':
                    $whereClauses[] = "MONTH(al.datetime) = MONTH(CURDATE()) AND YEAR(al.datetime) = YEAR(CURDATE())";
                    break;
                case 'last_month':
                    $whereClauses[] = "MONTH(al.datetime) = MONTH(CURDATE()) - 1 AND YEAR(al.datetime) = YEAR(CURDATE())";
                    break;
                case 'last_3_month':
                    $whereClauses[] = "al.datetime >= DATE_SUB(CURDATE(), INTERVAL 3 MONTH)";
                    break;
                case 'last_6_month':
                    $whereClauses[] = "al.datetime >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)";
                    break;
                case 'this_year':
                    $whereClauses[] = "YEAR(al.datetime) = YEAR(CURDATE())";
                    break;
                case 'last_year':
                    $whereClauses[] = "YEAR(al.datetime) = YEAR(CURDATE()) - 1";
                    break;
            }
        }

        // Filter by school_id
        $whereClauses[] = "(u.school_id = :school_id OR u.school_id IS NULL)";
        $params[':school_id'] = $this->school_id;

        $whereSql = implode(' AND ', $whereClauses);

        // Get total count
        $countSql = "
            SELECT COUNT(*) 
            FROM activitylogs al
            LEFT JOIN system_users u ON u.id = al.uid
            WHERE $whereSql
        ";
        $totalCount = $db->createCommand($countSql, $params)->queryScalar();

        // Calculate pagination
        $totalPages = ceil($totalCount / $perPage);
        $currentPage = max(1, min($page, max(1, $totalPages)));
        $offset = ($currentPage - 1) * $perPage;

        // Get activity logs
        $sql = "
            SELECT 
                al.id,
                al.uid as user_id,
                CONCAT(u.first_name, ' ', u.last_name) AS user_name,
                u.email AS user_email,
                r.name AS role_name,
                al.activitytype as activity_type,
                al.module,
                al.activity as description,
                al.ip_address,
                al.user_agent,
                al.datetime as created_at,
                al.refid as reference_id,
                al.additional_data
            FROM activitylogs al
            LEFT JOIN system_users u ON u.id = al.uid
            LEFT JOIN roles r ON r.id = u.role_id
            WHERE $whereSql
            ORDER BY al.datetime DESC
            LIMIT $perPage OFFSET $offset
        ";

        $activities = $db->createCommand($sql, $params)->queryAll();

        // Log this report viewing
        // Yii::$app->Component->Activitylog(
        //     'Viewed activity logs report',
        //     'view',
        //     null,
        //     'reporting',
        //     ['page' => $page, 'filters' => compact('userName', 'userRole', 'activityType', 'module', 'ipAddress', 'searchType')]
        // );

        return $this->renderPartial('activities/partial_views/_activities_report_data', [
            'activities' => $activities,
            'currentPage' => $currentPage,
            'totalPages' => $totalPages,
            'perPage' => $perPage,
            'totalCount' => $totalCount,
        ]);
    }

    /**
     * Online Classes Report - Data (AJAX endpoint)
     * Returns partial view with meetings data
     */
    public function actionOnlineclasses_data()
    {
        Yii::$app->response->format = Response::FORMAT_RAW;
        Yii::$app->response->headers->add('Content-Type', 'text/html; charset=utf-8');

        $request = Yii::$app->request;
        $db = Yii::$app->db;

        // Get filter parameters
        $meetingTitle = trim($request->post('meeting_title', ''));
        $hostName = trim($request->post('host_name', ''));
        $roomCode = trim($request->post('room_code', ''));
        $meetingStatus = trim($request->post('meeting_status', ''));
        $meetingType = trim($request->post('meeting_type', ''));
        $dateFrom = trim($request->post('date_from', ''));
        $dateTo = trim($request->post('date_to', ''));
        $page = (int)$request->post('page', 1);
        $perPage = (int)$request->post('display_pages', 20);

        // Build where clauses
        $whereClauses = ['1=1'];
        $params = [];

        if ($meetingTitle) {
            $whereClauses[] = "m.title LIKE :title";
            $params[':title'] = "%$meetingTitle%";
        }
        if ($hostName) {
            $whereClauses[] = "CONCAT(u.first_name, ' ', u.last_name) LIKE :host_name";
            $params[':host_name'] = "%$hostName%";
        }
        if ($roomCode) {
            $whereClauses[] = "m.room_code LIKE :room_code";
            $params[':room_code'] = "%$roomCode%";
        }
        if ($meetingStatus) {
            $whereClauses[] = "m.status = :status";
            $params[':status'] = $meetingStatus;
        }
        if ($meetingType) {
            $whereClauses[] = "m.meeting_type = :meeting_type";
            $params[':meeting_type'] = $meetingType;
        }
        if ($dateFrom) {
            $whereClauses[] = "DATE(m.start_datetime) >= :date_from";
            $params[':date_from'] = $dateFrom;
        }
        if ($dateTo) {
            $whereClauses[] = "DATE(m.start_datetime) <= :date_to";
            $params[':date_to'] = $dateTo;
        }

        $whereSql = implode(' AND ', $whereClauses);

        // Get total count
        $countSql = "
            SELECT COUNT(*) 
            FROM meetings m
            INNER JOIN system_users u ON u.id = m.host_id
            WHERE $whereSql
        ";
        $totalCount = $db->createCommand($countSql, $params)->queryScalar();

        // Calculate pagination
        $totalPages = ceil($totalCount / $perPage);
        $currentPage = max(1, min($page, $totalPages));
        $offset = ($currentPage - 1) * $perPage;

        // Get meetings with aggregate data
        $sql = "
            SELECT 
                m.id,
                m.title,
                m.room_code,
                m.start_datetime,
                m.end_datetime,
                m.status,
                m.meeting_type,
                CONCAT(u.first_name, ' ', u.last_name) AS host_name,
                u.email AS host_email,
                (SELECT COUNT(*) FROM meeting_members WHERE meeting_id = m.id) AS participant_count,
                (SELECT COUNT(*) FROM meeting_recordings WHERE meeting_id = m.id) AS recordings_count,
                TIMESTAMPDIFF(MINUTE, m.start_datetime, m.end_datetime) AS duration_minutes
            FROM meetings m
            INNER JOIN system_users u ON u.id = m.host_id
            WHERE $whereSql
            ORDER BY m.start_datetime DESC
            LIMIT $perPage OFFSET $offset
        ";

        $meetings = $db->createCommand($sql, $params)->queryAll();

        // Log activity
        Yii::$app->Component->Activitylog(
            'Viewed online classes report',
            'view',
            null,
            'reporting',
            ['page' => $page, 'total_meetings' => $totalCount, 'filters' => compact('meetingTitle', 'hostName', 'roomCode', 'meetingStatus', 'meetingType')]
        );

        return $this->renderPartial('onlineclasses/partial_views/_onlineclasses_report_data', [
            'meetings' => $meetings,
            'currentPage' => $currentPage,
            'totalPages' => $totalPages,
            'perPage' => $perPage,
        ]);
    }

    public function actionFee_details()
    {
        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            $where = '';
            $params = [];
            $limit = 20;
            if (!empty($postData['display_pages'])) {
                $limit = (int)$postData['display_pages'];
            }
            $page = isset($postData['page']) ? (int)$postData['page'] : 1;
            $offset = ($page - 1) * $limit;

            if (!empty($postData['admission_no'])) {
                $where .= " AND s.admission_no LIKE :admission_no";
                $params[':admission_no'] = '%' . $postData['admission_no'] . '%';
            }
            if (!empty($postData['month'])) {
                $where .= " AND MONTH(fp.payment_date) = :month";
                $params[':month'] = (int)$postData['month'];
            }
            if (!empty($postData['year'])) {
                $where .= " AND YEAR(fp.payment_date) = :year";
                $params[':year'] = (int)$postData['year'];
            }
            if (!empty($postData['class'])) {
                $where .= " AND s.class_id = :class_id";
                $params[':class_id'] = (int)$postData['class'];
            }
            if (!empty($postData['section'])) {
                $where .= " AND s.section_id = :section_id";
                $params[':section_id'] = (int)$postData['section'];
            }
            if (!empty($postData['payment_mode'])) {
                $where .= " AND fp.payment_mode = :payment_mode";
                $params[':payment_mode'] = $postData['payment_mode'];
            }

            // Query to get the fee payment data with pagination
            $payments = Yii::$app->db->createCommand(
                "SELECT fp.receipt_number, fp.payment_date,
                    CONCAT(s.first_name, ' ', s.last_name) as student_name,
                    s.admission_no,
                    c.class_name,
                    sec.section_name,
                    fg.name as fee_group_name,
                    fp.amount_paid, fp.fine_applied, fp.discount_applied,
                    fp.payment_mode, fp.remarks
                FROM fee_payments fp
                LEFT JOIN students s ON fp.student_id = s.student_id
                LEFT JOIN classes c ON s.class_id = c.id
                LEFT JOIN sections sec ON s.section_id = sec.id
                LEFT JOIN fee_structure fs ON fp.fee_structure_id = fs.fee_structure_id
                LEFT JOIN fee_master fm ON fs.fee_master_id = fm.fee_master_id
                LEFT JOIN fee_group fg ON fm.fee_group_id = fg.fee_group_id
                WHERE fp.status = 'success' AND fp.session_id = '" . $this->session_id . "' $where
                ORDER BY fp.payment_date DESC, fp.created_at DESC
                LIMIT $limit OFFSET $offset"
            )->bindValues($params)->queryAll();

            $totalPayments = Yii::$app->db->createCommand(
                "SELECT COUNT(*)
                FROM fee_payments fp
                LEFT JOIN students s ON fp.student_id = s.student_id
                WHERE fp.status = 'success' AND fp.session_id = '" . $this->session_id . "' $where"
            )->bindValues($params)->queryScalar();

            $totalPages = ceil($totalPayments / $limit);

            // Calculate summary statistics
            $summary = Yii::$app->db->createCommand(
                "SELECT 
                    COUNT(*) as total_payments,
                    COALESCE(SUM(fp.amount_paid), 0) as total_amount,
                    COALESCE(SUM(fp.fine_applied), 0) as total_fines,
                    COALESCE(SUM(fp.discount_applied), 0) as total_discounts
                FROM fee_payments fp
                LEFT JOIN students s ON fp.student_id = s.student_id
                WHERE fp.status = 'success' AND fp.session_id = '" . $this->session_id . "' $where"
            )->bindValues($params)->queryOne();

            // Log activity
            Yii::$app->Component->Activitylog(
                'Viewed fee payment details report',
                'view',
                null,
                'reporting',
                ['page' => $page, 'total_payments' => $totalPayments, 'filters' => $postData]
            );

            return $this->renderPartial('fee/partial_views/_fee_details_data', [
                'payments' => $payments,
                'totalPages' => $totalPages,
                'currentPage' => $page,
                'summary' => $summary
            ]);
        }

        // Initial load - return main view with filter options
        return $this->renderPartial('fee/fee_details');
    }
}