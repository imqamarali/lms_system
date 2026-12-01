<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use yii\web\NotFoundHttpException;

class AcademicController extends Controller
{
    public $school_id;
    public $session_id;
    public $user_id;
    public $role_id;

    // ========================================
    // ACADEMIC FEATURE ID CONSTANTS (module_id=7)
    // ========================================
    // These constants map to modules_features table
    // Use these instead of hardcoded numbers for better maintainability
    // Based on DB/academic_module_features.sql

    const FEATURE_DASHBOARD = 1181;           // Academic Dashboard (academic/dashboard)
    const FEATURE_TIMETABLE = 1185;           // Class Timetable (academics/timetable)
    const FEATURE_SUBJECTS = 1182;            // Subjects Management (academic/subjects)
    const FEATURE_CLASSES = 1183;             // Classes Management (academic/classes)
    const FEATURE_ATTENDANCE_DASHBOARD = 2;   // Attendance Dashboard (academic/attendance_dashboard)
    const FEATURE_SECTIONS = 1184;            // Sections Management (academic/sections)
    const FEATURE_PROMOTE_STUDENTS = 1189;    // Promote Students (academics/promotestudents)
    const FEATURE_CLASS_TEACHERS = 1186;      // Assign Class Teacher (academics/assignclassteacher)
    const FEATURE_TEACHERS_TIMETABLE = 1187;  // Teachers Timetable (academic/teacherstimetable)
    const FEATURE_SUBJECT_GROUP = 1188;       // Subject Groups (academics/subjectgroup)

    // Module ID for Academic
    const MODULE_ACADEMIC = 7;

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
                    'delete-course' => ['post'],
                    'delete-class' => ['post'],
                    'delete-section' => ['post'],
                    'delete-subject' => ['post'],
                ],
            ],
        ];
    }

    public function beforeAction($action)
    {
        // Build action path for permission check
        $actionPath = 'academic/' . $action->id;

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
     * Check if user has permission for specific Academic action
     */
    private function checkAcademicPermission($feature_id, $action = 'can_view')
    {
        $permissions = Yii::$app->Component->CheckPermissions(self::MODULE_ACADEMIC, $feature_id)[0] ?? null;
        if (!$permissions) {
            return false;
        }

        return $permissions[$action] == '1';
    }

    /**
     * Log academic activity
     */
    private function logActivity($description, $action_type, $ref_id = null, $additional_data = [])
    {
        Yii::$app->Component->Activitylog(
            $description,
            $action_type,
            $ref_id,
            'academic',
            $additional_data
        );
    }

    // ========================================
    // REPORTS
    // ========================================

    /**
     * Academic Reports - Main Reports Page
     */
    public function actionReports()
    {
        // Use Academic Dashboard feature for reports permission
        if (!$this->checkAcademicPermission(self::FEATURE_DASHBOARD, 'can_view')) {
            Yii::$app->session->setFlash('toast', 'You do not have permission to access Academic Reports');
            return $this->redirect(['site/index']);
        }

        // Log activity
        $this->logActivity('Viewed academic reports page', 'view', null, [
            'school_id' => $this->school_id,
            'session_id' => $this->session_id
        ]);

        return $this->render('reports');
    }

    /**
     * Load Report - Main AJAX handler for loading individual reports
     */
    public function actionLoadReport()
    {
        if (!Yii::$app->request->isPost) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Invalid request'];
        }

        Yii::$app->response->format = Response::FORMAT_RAW;
        $reportId = Yii::$app->request->post('report_id');
        $page = Yii::$app->request->post('page', 1);
        $filters = Yii::$app->request->post('filters', []);

        switch ($reportId) {
            case 'classes':
                return $this->renderClassesReport($page, $filters);
            case 'subjects':
                return $this->renderSubjectsReport($page, $filters);
            case 'timetable':
                return $this->renderTimetableReport($page, $filters);
            case 'teachers':
                return $this->renderTeachersReport($page, $filters);
            case 'students':
                return $this->renderStudentsReport($page, $filters);
            case 'sections':
                return $this->renderSectionsReport($page, $filters);
            case 'class-teachers':
                return $this->renderClassTeachersReport($page, $filters);
            case 'subject-groups':
                return $this->renderSubjectGroupsReport($page, $filters);
            case 'attendance':
                return $this->renderAttendanceReport($page, $filters);
            default:
                return '<div class="alert alert-warning">Report not found</div>';
        }
    }

    /**
     * Get available academic reports for a specific feature
     */
    private function getAcademicReportsForFeature($feature_id)
    {
        // Define academic reports structure
        $academicReports = [
            self::FEATURE_DASHBOARD => [
                ['id' => 1, 'name' => 'Academic Overview Report', 'link' => 'academic/academic-overview-report', 'active' => 1],
                ['id' => 2, 'name' => 'Classes Summary Report', 'link' => 'academic/classes-summary-report', 'active' => 1],
                ['id' => 3, 'name' => 'Student Distribution Report', 'link' => 'academic/student-distribution-report', 'active' => 1],
            ],
            self::FEATURE_TIMETABLE => [
                ['id' => 4, 'name' => 'Class Timetable Report', 'link' => 'academic/class-timetable-report', 'active' => 1],
                ['id' => 5, 'name' => 'Teacher Workload Report', 'link' => 'academic/teacher-workload-report', 'active' => 1],
                ['id' => 6, 'name' => 'Period Utilization Report', 'link' => 'academic/period-utilization-report', 'active' => 1],
                ['id' => 7, 'name' => 'Today\'s Schedule Report', 'link' => 'academic/todays-schedule-report', 'active' => 1],
            ],
            self::FEATURE_SUBJECTS => [
                ['id' => 8, 'name' => 'Subjects List Report', 'link' => 'academic/subjects-list-report', 'active' => 1],
                ['id' => 9, 'name' => 'Subject-Teacher Assignment Report', 'link' => 'academic/subject-teacher-report', 'active' => 1],
            ],
            self::FEATURE_CLASSES => [
                ['id' => 10, 'name' => 'Classes & Sections Report', 'link' => 'academic/classes-sections-report', 'active' => 1],
                ['id' => 11, 'name' => 'Class Capacity Report', 'link' => 'academic/class-capacity-report', 'active' => 1],
            ],
            self::FEATURE_SECTIONS => [
                ['id' => 12, 'name' => 'Sections Report', 'link' => 'academic/sections-report', 'active' => 1],
            ],
            self::FEATURE_CLASS_TEACHERS => [
                ['id' => 13, 'name' => 'Class Teacher Assignments Report', 'link' => 'academic/class-teacher-assignments-report', 'active' => 1],
            ],
            self::FEATURE_SUBJECT_GROUP => [
                ['id' => 14, 'name' => 'Subject Groups Report', 'link' => 'academic/subject-groups-report', 'active' => 1],
            ],
            self::FEATURE_PROMOTE_STUDENTS => [
                ['id' => 15, 'name' => 'Student Promotions Report', 'link' => 'academic/student-promotions-report', 'active' => 1],
            ],
        ];

        return $academicReports[$feature_id] ?? [];
    }

    // ========================================
    // REPORT ACTIONS
    // ========================================

    /**
     * Academic Overview Report
     */
    public function actionAcademicOverviewReport()
    {
        Yii::$app->response->format = Response::FORMAT_RAW;

        // Get comprehensive academic statistics
        $stats = [
            'total_classes' => Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM classes WHERE school_id = :school_id"
            )->bindValue(':school_id', $this->school_id)->queryScalar() ?: 0,

            'total_sections' => Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM sections WHERE school_id = :school_id"
            )->bindValue(':school_id', $this->school_id)->queryScalar() ?: 0,

            'total_subjects' => Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM subjects WHERE school_id = :school_id"
            )->bindValue(':school_id', $this->school_id)->queryScalar() ?: 0,

            'total_students' => Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM students WHERE school_id = :school_id AND session_id = :session_id AND disable_id IS NULL"
            )->bindValues([':school_id' => $this->school_id, ':session_id' => $this->session_id])->queryScalar() ?: 0,

            'total_teachers' => Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM system_users WHERE role_id = 3 AND school_id = :school_id"
            )->bindValue(':school_id', $this->school_id)->queryScalar() ?: 0,

            'total_timetables' => Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM timetables WHERE school_id = :school_id AND session_id = :session_id"
            )->bindValues([':school_id' => $this->school_id, ':session_id' => $this->session_id])->queryScalar() ?: 0,
        ];

        return $this->renderPartial('reports/academic-overview', ['stats' => $stats]);
    }

    /**
     * Classes Summary Report
     */
    public function actionClassesSummaryReport()
    {
        Yii::$app->response->format = Response::FORMAT_RAW;

        $classes = $this->getClassesWithDetails();

        return $this->renderPartial('reports/classes-summary', ['classes' => $classes]);
    }

    /**
     * Student Distribution Report
     */
    public function actionStudentDistributionReport()
    {
        Yii::$app->response->format = Response::FORMAT_RAW;

        $distribution = Yii::$app->db->createCommand("
            SELECT 
                c.id as class_id,
                c.class_name,
                c.class_code,
                s.id as section_id,
                s.section_name,
                COUNT(DISTINCT st.student_id) as student_count,
                c.total_seats
            FROM classes c
            LEFT JOIN class_sections cs ON c.id = cs.class_id AND cs.is_active = 1
            LEFT JOIN sections s ON cs.section_id = s.id
            LEFT JOIN students st ON c.id = st.class_id AND (s.id = st.section_id OR st.section_id IS NULL) AND st.disable_id IS NULL
            WHERE c.school_id = :school_id
            GROUP BY c.id, s.id
            ORDER BY c.class_name ASC, s.section_name ASC
        ")->bindValue(':school_id', $this->school_id)->queryAll();

        return $this->renderPartial('reports/student-distribution', ['distribution' => $distribution]);
    }

    /**
     * Class Timetable Report
     */
    public function actionClassTimetableReport()
    {
        Yii::$app->response->format = Response::FORMAT_RAW;

        $classes = Yii::$app->Component->Classes();

        return $this->renderPartial('reports/class-timetable', ['classes' => $classes]);
    }

    /**
     * Teacher Workload Report
     */
    public function actionTeacherWorkloadReport()
    {
        Yii::$app->response->format = Response::FORMAT_RAW;

        $workload = Yii::$app->db->createCommand("
            SELECT 
                su.id as teacher_id,
                CONCAT(su.first_name, ' ', su.last_name) as teacher_name,
                su.email,
                COUNT(DISTINCT tt.id) as total_periods,
                COUNT(DISTINCT tt.class_id) as classes_teaching,
                COUNT(DISTINCT tt.subject_id) as subjects_teaching,
                GROUP_CONCAT(DISTINCT c.class_name ORDER BY c.class_name SEPARATOR ', ') as class_names
            FROM system_users su
            LEFT JOIN timetables tt ON su.id = tt.teacher_id AND tt.session_id = :session_id
            LEFT JOIN classes c ON tt.class_id = c.id
            WHERE su.role_id = 3 AND su.school_id = :school_id
            GROUP BY su.id
            ORDER BY total_periods DESC, su.first_name ASC
        ")->bindValues([
            ':school_id' => $this->school_id,
            ':session_id' => $this->session_id
        ])->queryAll();

        return $this->renderPartial('reports/teacher-workload', ['workload' => $workload]);
    }

    /**
     * Period Utilization Report
     */
    public function actionPeriodUtilizationReport()
    {
        Yii::$app->response->format = Response::FORMAT_RAW;

        $utilization = Yii::$app->db->createCommand("
            SELECT 
                tp.id,
                tp.period_name,
                tp.start_time,
                tp.end_time,
                tp.period_order,
                COUNT(DISTINCT tt.id) as total_assignments,
                COUNT(DISTINCT tt.class_id) as classes_using,
                COUNT(DISTINCT tt.teacher_id) as teachers_involved
            FROM time_periods tp
            LEFT JOIN timetables tt ON tp.id = tt.time_period_id AND tt.session_id = :session_id
            WHERE tp.school_id = :school_id 
            AND tp.session_id = :session_id
            AND tp.class_id IS NULL AND tp.section_id IS NULL
            GROUP BY tp.id
            ORDER BY tp.period_order ASC
        ")->bindValues([
            ':school_id' => $this->school_id,
            ':session_id' => $this->session_id
        ])->queryAll();

        return $this->renderPartial('reports/period-utilization', ['utilization' => $utilization]);
    }

    /**
     * Today's Schedule Report
     */
    public function actionTodaysScheduleReport()
    {
        Yii::$app->response->format = Response::FORMAT_RAW;

        $today = date('N'); // Day of week (1-7)

        $schedule = Yii::$app->db->createCommand("
            SELECT 
                tt.*,
                c.class_name,
                s.section_name,
                sub.subject_name,
                CONCAT(t.first_name, ' ', t.last_name) as teacher_name,
                tp.period_name,
                tp.start_time,
                tp.end_time,
                tp.period_order
            FROM timetables tt
            INNER JOIN classes c ON tt.class_id = c.id
            LEFT JOIN sections s ON tt.section_id = s.id
            INNER JOIN subjects sub ON tt.subject_id = sub.id
            INNER JOIN system_users t ON tt.teacher_id = t.id
            INNER JOIN time_periods tp ON tt.time_period_id = tp.id
            WHERE tt.day_of_week = :today
            AND tt.school_id = :school_id
            AND tt.session_id = :session_id
            ORDER BY tp.period_order ASC, c.class_name ASC
        ")->bindValues([
            ':today' => $today,
            ':school_id' => $this->school_id,
            ':session_id' => $this->session_id
        ])->queryAll();

        return $this->renderPartial('reports/todays-schedule', ['schedule' => $schedule, 'today' => $today]);
    }

    /**
     * Subjects List Report
     */
    public function actionSubjectsListReport()
    {
        Yii::$app->response->format = Response::FORMAT_RAW;

        $subjects = $this->getSubjectsWithDetails();

        return $this->renderPartial('reports/subjects-list', ['subjects' => $subjects]);
    }

    /**
     * Subject-Teacher Assignment Report
     */
    public function actionSubjectTeacherReport()
    {
        Yii::$app->response->format = Response::FORMAT_RAW;

        $assignments = Yii::$app->db->createCommand("
            SELECT 
                sub.id,
                sub.subject_name,
                sub.subject_code,
                GROUP_CONCAT(DISTINCT CONCAT(su.first_name, ' ', su.last_name) ORDER BY su.first_name SEPARATOR ', ') as teachers,
                COUNT(DISTINCT st.teacher_id) as teacher_count
            FROM subjects sub
            LEFT JOIN subject_teachers st ON sub.id = st.subject_id
            LEFT JOIN system_users su ON st.teacher_id = su.id
            WHERE sub.school_id = :school_id
            GROUP BY sub.id
            ORDER BY sub.subject_name ASC
        ")->bindValue(':school_id', $this->school_id)->queryAll();

        return $this->renderPartial('reports/subject-teacher', ['assignments' => $assignments]);
    }

    /**
     * Classes & Sections Report
     */
    public function actionClassesSectionsReport()
    {
        Yii::$app->response->format = Response::FORMAT_RAW;

        $data = Yii::$app->db->createCommand("
            SELECT 
                c.id as class_id,
                c.class_name,
                c.class_code,
                s.id as section_id,
                s.section_name,
                COUNT(DISTINCT st.student_id) as student_count
            FROM classes c
            LEFT JOIN class_sections cs ON c.id = cs.class_id AND cs.is_active = 1
            LEFT JOIN sections s ON cs.section_id = s.id
            LEFT JOIN students st ON c.id = st.class_id AND s.id = st.section_id AND st.disable_id IS NULL
            WHERE c.school_id = :school_id
            ORDER BY c.class_name ASC, s.section_name ASC
        ")->bindValue(':school_id', $this->school_id)->queryAll();

        return $this->renderPartial('reports/classes-sections', ['data' => $data]);
    }

    // ========================================
    // INDIVIDUAL REPORT RENDERERS WITH PAGINATION
    // ========================================

    /**
     * Render Classes Report with Filters and Pagination
     */
    private function renderClassesReport($page = 1, $filters = [])
    {
        $perPage = 10;
        $offset = ($page - 1) * $perPage;

        // Build WHERE clause based on filters
        $where = "WHERE c.school_id = :school_id";
        $params = [':school_id' => $this->school_id];

        if (!empty($filters['class_name'])) {
            $where .= " AND c.class_name LIKE :class_name";
            $params[':class_name'] = '%' . $filters['class_name'] . '%';
        }

        if (!empty($filters['has_sections'])) {
            if ($filters['has_sections'] == 'yes') {
                $where .= " AND (SELECT COUNT(*) FROM class_sections cs WHERE cs.class_id = c.id AND cs.is_active = 1) > 0";
            } else {
                $where .= " AND (SELECT COUNT(*) FROM class_sections cs WHERE cs.class_id = c.id AND cs.is_active = 1) = 0";
            }
        }

        // Get total count for pagination
        $totalCount = Yii::$app->db->createCommand("
            SELECT COUNT(*) FROM classes c $where
        ")->bindValues($params)->queryScalar();

        $totalPages = ceil($totalCount / $perPage);

        // Get paginated data
        $classes = Yii::$app->db->createCommand("
            SELECT 
                c.*,
                COUNT(DISTINCT cs.section_id) as section_count,
                COUNT(DISTINCT st.student_id) as student_count,
                COUNT(DISTINCT tt.id) as timetable_count
            FROM classes c
            LEFT JOIN class_sections cs ON c.id = cs.class_id AND cs.is_active = 1
            LEFT JOIN students st ON c.id = st.class_id AND st.disable_id IS NULL
            LEFT JOIN timetables tt ON c.id = tt.class_id AND tt.session_id = :session_id
            $where
            GROUP BY c.id
            ORDER BY c.class_name ASC
            LIMIT $perPage OFFSET $offset
        ")->bindValues(array_merge($params, [':session_id' => $this->session_id]))->queryAll();

        return $this->renderPartial('reports/classes-report', [
            'classes' => $classes,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalCount' => $totalCount,
            'filters' => $filters
        ]);
    }

    /**
     * Render Subjects Report with Filters and Pagination
     */
    private function renderSubjectsReport($page = 1, $filters = [])
    {
        $perPage = 10;
        $offset = ($page - 1) * $perPage;

        // Build WHERE clause
        $where = "WHERE s.school_id = :school_id";
        $params = [':school_id' => $this->school_id];

        if (!empty($filters['subject_name'])) {
            $where .= " AND s.subject_name LIKE :subject_name";
            $params[':subject_name'] = '%' . $filters['subject_name'] . '%';
        }

        if (!empty($filters['has_teachers'])) {
            if ($filters['has_teachers'] == 'yes') {
                $where .= " AND (SELECT COUNT(*) FROM subject_teachers st WHERE st.subject_id = s.id) > 0";
            } else {
                $where .= " AND (SELECT COUNT(*) FROM subject_teachers st WHERE st.subject_id = s.id) = 0";
            }
        }

        // Get total count
        $totalCount = Yii::$app->db->createCommand("
            SELECT COUNT(*) FROM subjects s $where
        ")->bindValues($params)->queryScalar();

        $totalPages = ceil($totalCount / $perPage);

        // Get data
        $subjects = Yii::$app->db->createCommand("
            SELECT 
                s.*,
                COUNT(DISTINCT tt.id) as timetable_count,
                COUNT(DISTINCT st.teacher_id) as teacher_count,
                GROUP_CONCAT(DISTINCT CONCAT(su.first_name, ' ', su.last_name) SEPARATOR ', ') as teachers
            FROM subjects s
            LEFT JOIN timetables tt ON s.id = tt.subject_id AND tt.session_id = :session_id
            LEFT JOIN subject_teachers st ON s.id = st.subject_id
            LEFT JOIN system_users su ON st.teacher_id = su.id
            $where
            GROUP BY s.id
            ORDER BY s.subject_name ASC
            LIMIT $perPage OFFSET $offset
        ")->bindValues(array_merge($params, [':session_id' => $this->session_id]))->queryAll();

        return $this->renderPartial('reports/subjects-report', [
            'subjects' => $subjects,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalCount' => $totalCount,
            'filters' => $filters
        ]);
    }

    /**
     * Render Teachers Report with Filters and Pagination
     */
    private function renderTeachersReport($page = 1, $filters = [])
    {
        $perPage = 10;
        $offset = ($page - 1) * $perPage;

        $where = "WHERE su.role_id = 3 AND su.school_id = :school_id";
        $params = [':school_id' => $this->school_id];

        if (!empty($filters['teacher_name'])) {
            $where .= " AND (su.first_name LIKE :name OR su.last_name LIKE :name)";
            $params[':name'] = '%' . $filters['teacher_name'] . '%';
        }

        // Get total count
        $totalCount = Yii::$app->db->createCommand("
            SELECT COUNT(*) FROM system_users su $where
        ")->bindValues($params)->queryScalar();

        $totalPages = ceil($totalCount / $perPage);

        // Get data
        $teachers = Yii::$app->db->createCommand("
            SELECT 
                su.id,
                CONCAT(su.first_name, ' ', su.last_name) as teacher_name,
                su.email,
                su.phone,
                COUNT(DISTINCT tt.id) as total_periods,
                COUNT(DISTINCT tt.class_id) as classes_count,
                COUNT(DISTINCT tt.subject_id) as subjects_count,
                GROUP_CONCAT(DISTINCT c.class_name ORDER BY c.class_name SEPARATOR ', ') as class_names
            FROM system_users su
            LEFT JOIN timetables tt ON su.id = tt.teacher_id AND tt.session_id = :session_id
            LEFT JOIN classes c ON tt.class_id = c.id
            $where
            GROUP BY su.id
            ORDER BY su.first_name ASC
            LIMIT $perPage OFFSET $offset
        ")->bindValues(array_merge($params, [':session_id' => $this->session_id]))->queryAll();

        return $this->renderPartial('reports/teachers-report', [
            'teachers' => $teachers,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalCount' => $totalCount,
            'filters' => $filters
        ]);
    }

    /**
     * Render Students Report with Filters and Pagination
     */
    private function renderStudentsReport($page = 1, $filters = [])
    {
        $perPage = 15;
        $offset = ($page - 1) * $perPage;

        $where = "WHERE s.school_id = :school_id AND s.session_id = :session_id AND s.disable_id IS NULL";
        $params = [':school_id' => $this->school_id, ':session_id' => $this->session_id];

        if (!empty($filters['class_id'])) {
            $where .= " AND s.class_id = :class_id";
            $params[':class_id'] = $filters['class_id'];
        }

        if (!empty($filters['section_id'])) {
            $where .= " AND s.section_id = :section_id";
            $params[':section_id'] = $filters['section_id'];
        }

        if (!empty($filters['student_name'])) {
            $where .= " AND (s.first_name LIKE :name OR s.last_name LIKE :name)";
            $params[':name'] = '%' . $filters['student_name'] . '%';
        }

        // Get total count
        $totalCount = Yii::$app->db->createCommand("
            SELECT COUNT(*) FROM students s $where
        ")->bindValues($params)->queryScalar();

        $totalPages = ceil($totalCount / $perPage);

        // Get data
        $students = Yii::$app->db->createCommand("
            SELECT 
                s.*,
                c.class_name,
                sec.section_name,
                CONCAT(s.first_name, ' ', s.last_name) as full_name
            FROM students s
            LEFT JOIN classes c ON s.class_id = c.id
            LEFT JOIN sections sec ON s.section_id = sec.id
            $where
            ORDER BY c.class_name ASC, sec.section_name ASC, s.roll_no ASC, s.first_name ASC
            LIMIT $perPage OFFSET $offset
        ")->bindValues($params)->queryAll();

        // Get classes for filter dropdown
        $classes = Yii::$app->Component->Classes();

        return $this->renderPartial('reports/students-report', [
            'students' => $students,
            'classes' => $classes,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalCount' => $totalCount,
            'filters' => $filters
        ]);
    }

    /**
     * Render Timetable Report with Filters and Pagination
     */
    private function renderTimetableReport($page = 1, $filters = [])
    {
        $perPage = 20;
        $offset = ($page - 1) * $perPage;

        $where = "WHERE tt.school_id = :school_id AND tt.session_id = :session_id";
        $params = [':school_id' => $this->school_id, ':session_id' => $this->session_id];

        if (!empty($filters['class_id'])) {
            $where .= " AND tt.class_id = :class_id";
            $params[':class_id'] = $filters['class_id'];
        }

        if (!empty($filters['section_id'])) {
            $where .= " AND tt.section_id = :section_id";
            $params[':section_id'] = $filters['section_id'];
        }

        if (!empty($filters['day_of_week'])) {
            $where .= " AND tt.day_of_week = :day";
            $params[':day'] = $filters['day_of_week'];
        }

        if (!empty($filters['teacher_id'])) {
            $where .= " AND tt.teacher_id = :teacher_id";
            $params[':teacher_id'] = $filters['teacher_id'];
        }

        // Get total count
        $totalCount = Yii::$app->db->createCommand("
            SELECT COUNT(*) FROM timetables tt $where
        ")->bindValues($params)->queryScalar();

        $totalPages = ceil($totalCount / $perPage);

        // Get data
        $timetable = Yii::$app->db->createCommand("
            SELECT 
                tt.*,
                c.class_name,
                s.section_name,
                sub.subject_name,
                CONCAT(t.first_name, ' ', t.last_name) as teacher_name,
                tp.period_name,
                tp.start_time,
                tp.end_time,
                tp.period_order
            FROM timetables tt
            INNER JOIN classes c ON tt.class_id = c.id
            LEFT JOIN sections s ON tt.section_id = s.id
            INNER JOIN subjects sub ON tt.subject_id = sub.id
            INNER JOIN system_users t ON tt.teacher_id = t.id
            INNER JOIN time_periods tp ON tt.time_period_id = tp.id
            $where
            ORDER BY c.class_name ASC, tt.day_of_week ASC, tp.period_order ASC
            LIMIT $perPage OFFSET $offset
        ")->bindValues($params)->queryAll();

        // Get filter options
        $classes = Yii::$app->Component->Classes();
        $teachers = $this->getAvailableTeachers();

        return $this->renderPartial('reports/timetable-report', [
            'timetable' => $timetable,
            'classes' => $classes,
            'teachers' => $teachers,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalCount' => $totalCount,
            'filters' => $filters
        ]);
    }

    /**
     * Render Sections Report with Filters and Pagination
     */
    private function renderSectionsReport($page = 1, $filters = [])
    {
        $perPage = 10;
        $offset = ($page - 1) * $perPage;

        $where = "WHERE s.school_id = :school_id";
        $params = [':school_id' => $this->school_id];

        if (!empty($filters['section_name'])) {
            $where .= " AND s.section_name LIKE :section_name";
            $params[':section_name'] = '%' . $filters['section_name'] . '%';
        }

        // Get total count
        $totalCount = Yii::$app->db->createCommand("
            SELECT COUNT(*) FROM sections s $where
        ")->bindValues($params)->queryScalar();

        $totalPages = ceil($totalCount / $perPage);

        // Get data
        $sections = Yii::$app->db->createCommand("
            SELECT 
                s.*,
                COUNT(DISTINCT st.student_id) as student_count,
                COUNT(DISTINCT cs.class_id) as assigned_class_count
            FROM sections s
            LEFT JOIN class_sections cs ON s.id = cs.section_id AND cs.is_active = 1
            LEFT JOIN students st ON s.id = st.section_id AND st.disable_id IS NULL
            $where
            GROUP BY s.id
            ORDER BY s.section_name ASC
            LIMIT $perPage OFFSET $offset
        ")->bindValues($params)->queryAll();

        return $this->renderPartial('reports/sections-report', [
            'sections' => $sections,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalCount' => $totalCount,
            'filters' => $filters
        ]);
    }

    /**
     * Render Class Teachers Report with Filters and Pagination
     */
    private function renderClassTeachersReport($page = 1, $filters = [])
    {
        $perPage = 10;
        $offset = ($page - 1) * $perPage;

        $where = "WHERE ct.school_id = :school_id AND ct.session_id = :session_id";
        $params = [':school_id' => $this->school_id, ':session_id' => $this->session_id];

        if (!empty($filters['class_id'])) {
            $where .= " AND ct.class_id = :class_id";
            $params[':class_id'] = $filters['class_id'];
        }

        // Get total count
        $totalCount = Yii::$app->db->createCommand("
            SELECT COUNT(*) FROM class_teachers ct $where
        ")->bindValues($params)->queryScalar();

        $totalPages = ceil($totalCount / $perPage);

        // Get data
        $assignments = Yii::$app->db->createCommand("
            SELECT 
                ct.*,
                c.class_name,
                s.section_name,
                CONCAT(su.first_name, ' ', su.last_name) as teacher_name,
                su.email
            FROM class_teachers ct
            LEFT JOIN classes c ON ct.class_id = c.id
            LEFT JOIN sections s ON ct.section_id = s.id
            LEFT JOIN system_users su ON su.id = CAST(ct.teacher_ids AS UNSIGNED)
            $where
            ORDER BY c.class_name ASC, s.section_name ASC
            LIMIT $perPage OFFSET $offset
        ")->bindValues($params)->queryAll();

        $classes = Yii::$app->Component->Classes();

        return $this->renderPartial('reports/class-teachers-report', [
            'assignments' => $assignments,
            'classes' => $classes,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalCount' => $totalCount,
            'filters' => $filters
        ]);
    }

    /**
     * Render Subject Groups Report with Filters and Pagination
     */
    private function renderSubjectGroupsReport($page = 1, $filters = [])
    {
        $perPage = 10;
        $offset = ($page - 1) * $perPage;

        $where = "WHERE sg.school_id = :school_id AND sg.session_id = :session_id";
        $params = [':school_id' => $this->school_id, ':session_id' => $this->session_id];

        if (!empty($filters['class_id'])) {
            $where .= " AND sg.class_id = :class_id";
            $params[':class_id'] = $filters['class_id'];
        }

        // Get total count
        $totalCount = Yii::$app->db->createCommand("
            SELECT COUNT(*) FROM subject_groups sg $where
        ")->bindValues($params)->queryScalar();

        $totalPages = ceil($totalCount / $perPage);

        // Get data
        $groups = $this->getSubjectGroupsWithDetails();

        // Apply pagination manually since getSubjectGroupsWithDetails doesn't support it
        $groups = array_slice($groups, $offset, $perPage);

        $classes = Yii::$app->Component->Classes();

        return $this->renderPartial('reports/subject-groups-report', [
            'groups' => $groups,
            'classes' => $classes,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalCount' => $totalCount,
            'filters' => $filters
        ]);
    }

    /**
     * Render Attendance Report with Filters and Pagination
     */
    private function renderAttendanceReport($page = 1, $filters = [])
    {
        $perPage = 15;
        $offset = ($page - 1) * $perPage;

        // Check if attendance table exists
        $tableExists = Yii::$app->db->createCommand("SHOW TABLES LIKE 'attendance'")->queryOne();

        if (!$tableExists) {
            return $this->renderPartial('reports/attendance-report', [
                'attendance' => [],
                'classes' => [],
                'currentPage' => 1,
                'totalPages' => 0,
                'totalCount' => 0,
                'filters' => [],
                'noTable' => true
            ]);
        }

        $where = "WHERE a.school_id = :school_id AND a.session_id = :session_id";
        $params = [':school_id' => $this->school_id, ':session_id' => $this->session_id];

        if (!empty($filters['class_id'])) {
            $where .= " AND a.class_id = :class_id";
            $params[':class_id'] = $filters['class_id'];
        }

        if (!empty($filters['date_from'])) {
            $where .= " AND a.attendance_date >= :date_from";
            $params[':date_from'] = $filters['date_from'];
        }

        if (!empty($filters['date_to'])) {
            $where .= " AND a.attendance_date <= :date_to";
            $params[':date_to'] = $filters['date_to'];
        }

        if (!empty($filters['status'])) {
            $where .= " AND a.status = :status";
            $params[':status'] = $filters['status'];
        }

        // Get total count
        $totalCount = Yii::$app->db->createCommand("
            SELECT COUNT(DISTINCT a.student_id, a.attendance_date) FROM attendance a $where
        ")->bindValues($params)->queryScalar();

        $totalPages = ceil($totalCount / $perPage);

        // Get data
        $attendance = Yii::$app->db->createCommand("
            SELECT 
                a.*,
                CONCAT(s.first_name, ' ', s.last_name) as student_name,
                c.class_name,
                sec.section_name,
                COUNT(CASE WHEN a.status = 'present' THEN 1 END) as present_count,
                COUNT(CASE WHEN a.status = 'absent' THEN 1 END) as absent_count
            FROM attendance a
            INNER JOIN students s ON a.student_id = s.student_id
            LEFT JOIN classes c ON a.class_id = c.id
            LEFT JOIN sections sec ON a.section_id = sec.id
            $where
            GROUP BY a.student_id, a.attendance_date
            ORDER BY a.attendance_date DESC, student_name ASC
            LIMIT $perPage OFFSET $offset
        ")->bindValues($params)->queryAll();

        $classes = Yii::$app->Component->Classes();

        return $this->renderPartial('reports/attendance-report', [
            'attendance' => $attendance,
            'classes' => $classes,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalCount' => $totalCount,
            'filters' => $filters,
            'noTable' => false
        ]);
    }

    // ========================================
    // DASHBOARD
    // ========================================

    /**
     * Academic Dashboard
     */
    public function actionDashboard()
    {
        // Check permissions for dashboard feature
        if (!$this->checkAcademicPermission(self::FEATURE_DASHBOARD, 'can_view')) {
            Yii::$app->session->setFlash('toast', 'You do not have permission to access Academic Dashboard');
            return $this->redirect(['site/index']);
        }

        // Handle truncate academic records request
        if (Yii::$app->request->isPost && Yii::$app->request->post('action') == 'truncate_academic_records') {
            return $this->truncateAcademicRecords();
        }

        // Check if user is Admin (role_id = 1) or Super Admin (role_id = 2)
        $isAdmin = in_array($this->role_id, [1, 2]);

        // Check if user is Teacher (role_id = 3)
        $isTeacher = ($this->role_id == 3);

        // Check if user is Student (role_id = 4)
        $isStudent = ($this->role_id == 4);

        // Get statistics based on role
        try {
            $stats = $this->getRoleBasedStatistics($isAdmin, $isTeacher, $isStudent);
        } catch (\Exception $e) {
            Yii::error("Error fetching academic statistics: " . $e->getMessage(), __METHOD__);
            $stats = [
                'total_classes' => 0,
                'total_sections' => 0,
                'total_subjects' => 0,
                'active_teachers' => 0,
                'total_students' => 0,
                'total_timetables' => 0,
                'total_subject_groups' => 0,
                'this_month_promoted' => 0,
                'classes_with_lesson_plans' => 0,
                'pending_approvals' => 0,
                'overall_progress' => 0,
                'progress_by_class' => [],
            ];
        }

        // Get recent activities (role-based)
        $recentActivities = $this->getRecentAcademicActivities($isAdmin, $isTeacher, $isStudent);

        // Get class distribution (role-based)
        $classDistribution = $this->getClassDistribution($isAdmin, $isTeacher, $isStudent);

        // Get teacher workload (role-based)
        $teacherWorkload = $this->getTeacherWorkload($isAdmin, $isTeacher, $isStudent);

        // Get permissions for dashboard
        $permissions = Yii::$app->Component->CheckPermissions(self::MODULE_ACADEMIC, self::FEATURE_DASHBOARD)[0];

        // Log activity
        $this->logActivity('Viewed academic dashboard', 'view', null, [
            'total_subjects' => $stats['total_subjects'],
            'total_classes' => $stats['total_classes'],
            'total_sections' => $stats['total_sections'],
            'role_id' => $this->role_id
        ]);

        return $this->render('dashboard', [
            'can' => $permissions,
            'stats' => $stats,
            'recentActivities' => $recentActivities,
            'classDistribution' => $classDistribution,
            'teacherWorkload' => $teacherWorkload,
            'isAdmin' => $isAdmin,
            'isTeacher' => $isTeacher,
            'isStudent' => $isStudent
        ]);
    }

    /**
     * Get role-based statistics
     */
    private function getRoleBasedStatistics($isAdmin, $isTeacher, $isStudent = false)
    {
        $stats = [];

        if ($isAdmin) {
            // Admin sees all school data
            $stats['total_classes'] = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM classes WHERE school_id = :school_id"
            )->bindValue(':school_id', $this->school_id)->queryScalar() ?: 0;

            $stats['total_sections'] = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM sections WHERE school_id = :school_id"
            )->bindValue(':school_id', $this->school_id)->queryScalar() ?: 0;

            $stats['total_subjects'] = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM subjects WHERE school_id = :school_id"
            )->bindValue(':school_id', $this->school_id)->queryScalar() ?: 0;

            $stats['active_teachers'] = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM system_users WHERE role_id = 3 AND school_id = :school_id"
            )->bindValue(':school_id', $this->school_id)->queryScalar() ?: 0;

            $stats['total_students'] = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM students WHERE disable_id IS NULL AND school_id = :school_id AND session_id = :session_id"
            )->bindValues([
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ])->queryScalar() ?: 0;

            $stats['total_timetables'] = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM timetables WHERE school_id = :school_id AND session_id = :session_id"
            )->bindValues([
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ])->queryScalar() ?: 0;

            $stats['total_subject_groups'] = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM subject_groups WHERE school_id = :school_id"
            )->bindValue(':school_id', $this->school_id)->queryScalar() ?: 0;

            $stats['this_month_promoted'] = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM student_promotions 
                 WHERE school_id = :school_id 
                 AND MONTH(promoted_at) = MONTH(CURDATE())
                 AND YEAR(promoted_at) = YEAR(CURDATE())"
            )->bindValue(':school_id', $this->school_id)->queryScalar() ?: 0;

            // Lesson Plans Statistics
            // Classes with lesson plans
            $stats['classes_with_lesson_plans'] = Yii::$app->db->createCommand(
                "SELECT COUNT(DISTINCT class_id) FROM lesson_plans 
                 WHERE school_id = :school_id AND session_id = :session_id"
            )->bindValues([
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ])->queryScalar() ?: 0;

            // Pending approvals
            $stats['pending_approvals'] = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM lesson_plans 
                 WHERE school_id = :school_id AND session_id = :session_id AND status = 'pending'"
            )->bindValues([
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ])->queryScalar() ?: 0;

            // Overall progress - Calculate based on completed lessons vs total approved lessons
            $totalApprovedLessons = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM lesson_plans 
                 WHERE school_id = :school_id AND session_id = :session_id 
                 AND status IN ('approved', 'completed')"
            )->bindValues([
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ])->queryScalar() ?: 0;

            $completedLessons = Yii::$app->db->createCommand(
                "SELECT COUNT(DISTINCT lp.id) FROM lesson_plans lp
                 INNER JOIN lesson_progress lpr ON lp.id = lpr.lesson_plan_id
                 WHERE lp.school_id = :school_id AND lp.session_id = :session_id 
                 AND lpr.completion_status = 'completed'"
            )->bindValues([
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ])->queryScalar() ?: 0;

            if ($totalApprovedLessons > 0) {
                $stats['overall_progress'] = round(($completedLessons / $totalApprovedLessons) * 100, 1);
            } else {
                $stats['overall_progress'] = 0;
            }

            // Progress by class for graph
            $stats['progress_by_class'] = Yii::$app->db->createCommand(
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
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ])->queryAll() ?: [];
        } elseif ($isTeacher) {
            // Teacher sees only their assigned data

            // Classes they teach (from timetables)
            $stats['total_classes'] = Yii::$app->db->createCommand(
                "SELECT COUNT(DISTINCT class_id) FROM timetables 
                 WHERE teacher_id = :user_id AND school_id = :school_id AND session_id = :session_id"
            )->bindValues([
                ':user_id' => $this->user_id,
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ])->queryScalar() ?: 0;

            // Sections they teach
            $stats['total_sections'] = Yii::$app->db->createCommand(
                "SELECT COUNT(DISTINCT section_id) FROM timetables 
                 WHERE teacher_id = :user_id AND school_id = :school_id AND session_id = :session_id 
                 AND section_id IS NOT NULL"
            )->bindValues([
                ':user_id' => $this->user_id,
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ])->queryScalar() ?: 0;

            // Subjects they teach
            $stats['total_subjects'] = Yii::$app->db->createCommand(
                "SELECT COUNT(DISTINCT subject_id) FROM timetables 
                 WHERE teacher_id = :user_id AND school_id = :school_id AND session_id = :session_id"
            )->bindValues([
                ':user_id' => $this->user_id,
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ])->queryScalar() ?: 0;

            // Other teachers (visible to all)
            $stats['active_teachers'] = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM system_users WHERE role_id = 3 AND school_id = :school_id"
            )->bindValue(':school_id', $this->school_id)->queryScalar() ?: 0;

            // Students in their classes/sections
            $stats['total_students'] = Yii::$app->db->createCommand(
                "SELECT COUNT(DISTINCT s.student_id) FROM students s
                 INNER JOIN timetables t ON (s.class_id = t.class_id AND (s.section_id = t.section_id OR t.section_id IS NULL))
                 WHERE t.teacher_id = :user_id AND s.disable_id IS NULL 
                 AND s.school_id = :school_id AND s.session_id = :session_id
                 AND t.session_id = :session_id"
            )->bindValues([
                ':user_id' => $this->user_id,
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ])->queryScalar() ?: 0;

            // Their timetable entries
            $stats['total_timetables'] = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM timetables 
                 WHERE teacher_id = :user_id AND school_id = :school_id AND session_id = :session_id"
            )->bindValues([
                ':user_id' => $this->user_id,
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ])->queryScalar() ?: 0;

            // Subject groups for their classes
            $stats['total_subject_groups'] = Yii::$app->db->createCommand(
                "SELECT COUNT(DISTINCT sg.subject_group_id) FROM subject_groups sg
                 INNER JOIN timetables t ON sg.class_id = t.class_id
                 WHERE t.teacher_id = :user_id AND sg.school_id = :school_id AND sg.session_id = :session_id"
            )->bindValues([
                ':user_id' => $this->user_id,
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ])->queryScalar() ?: 0;

            // Promotions in their classes
            $stats['this_month_promoted'] = Yii::$app->db->createCommand(
                "SELECT COUNT(DISTINCT sp.id) FROM student_promotions sp
                 INNER JOIN timetables t ON (sp.from_class_id = t.class_id OR sp.to_class_id = t.class_id)
                 WHERE t.teacher_id = :user_id AND sp.school_id = :school_id 
                 AND MONTH(sp.promoted_at) = MONTH(CURDATE())
                 AND YEAR(sp.promoted_at) = YEAR(CURDATE())"
            )->bindValues([
                ':user_id' => $this->user_id,
                ':school_id' => $this->school_id
            ])->queryScalar() ?: 0;

            // Lesson Plans Statistics for Teacher
            // Classes with lesson plans (teacher's classes)
            $stats['classes_with_lesson_plans'] = Yii::$app->db->createCommand(
                "SELECT COUNT(DISTINCT lp.class_id) FROM lesson_plans lp
                 INNER JOIN timetables t ON lp.class_id = t.class_id
                 WHERE t.teacher_id = :user_id AND lp.school_id = :school_id AND lp.session_id = :session_id
                 AND t.school_id = :school_id AND t.session_id = :session_id"
            )->bindValues([
                ':user_id' => $this->user_id,
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ])->queryScalar() ?: 0;

            // Pending approvals (teacher's lesson plans)
            $stats['pending_approvals'] = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM lesson_plans 
                 WHERE created_by = :user_id AND school_id = :school_id AND session_id = :session_id AND status = 'pending'"
            )->bindValues([
                ':user_id' => $this->user_id,
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ])->queryScalar() ?: 0;

            // Overall progress for teacher
            $totalApprovedLessons = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM lesson_plans 
                 WHERE created_by = :user_id AND school_id = :school_id AND session_id = :session_id 
                 AND status IN ('approved', 'completed')"
            )->bindValues([
                ':user_id' => $this->user_id,
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ])->queryScalar() ?: 0;

            $completedLessons = Yii::$app->db->createCommand(
                "SELECT COUNT(DISTINCT lp.id) FROM lesson_plans lp
                 INNER JOIN lesson_progress lpr ON lp.id = lpr.lesson_plan_id
                 WHERE lp.created_by = :user_id AND lp.school_id = :school_id AND lp.session_id = :session_id 
                 AND lpr.completion_status = 'completed'"
            )->bindValues([
                ':user_id' => $this->user_id,
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ])->queryScalar() ?: 0;

            if ($totalApprovedLessons > 0) {
                $stats['overall_progress'] = round(($completedLessons / $totalApprovedLessons) * 100, 1);
            } else {
                $stats['overall_progress'] = 0;
            }

            // Progress by class for teacher
            $stats['progress_by_class'] = Yii::$app->db->createCommand(
                "SELECT 
                    c.id as class_id,
                    c.class_name,
                    COUNT(DISTINCT lp.id) as total_lessons,
                    COUNT(DISTINCT CASE WHEN lpr.completion_status = 'completed' THEN lp.id END) as completed_lessons
                FROM timetables t
                INNER JOIN classes c ON t.class_id = c.id
                LEFT JOIN lesson_plans lp ON c.id = lp.class_id AND lp.created_by = :user_id AND lp.school_id = :school_id AND lp.session_id = :session_id AND lp.status IN ('approved', 'completed')
                LEFT JOIN lesson_progress lpr ON lp.id = lpr.lesson_plan_id
                WHERE t.teacher_id = :user_id AND t.school_id = :school_id AND t.session_id = :session_id
                GROUP BY c.id, c.class_name
                HAVING total_lessons > 0
                ORDER BY c.class_name ASC"
            )->bindValues([
                ':user_id' => $this->user_id,
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ])->queryAll() ?: [];
        } elseif ($isStudent) {
            // Student sees only their own data

            // Get student's record from system_users referance field
            $studentData = Yii::$app->db->createCommand(
                "SELECT s.class_id, s.section_id, s.student_id 
                 FROM students s
                 INNER JOIN system_users su ON s.student_id = su.referance
                 WHERE su.id = :user_id AND su.role_id = 4
                 AND s.school_id = :school_id AND s.session_id = :session_id
                 AND s.disable_id IS NULL
                 LIMIT 1"
            )->bindValues([
                ':user_id' => $this->user_id,
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ])->queryOne();

            if ($studentData) {
                // Their class (1 or 0)
                $stats['total_classes'] = $studentData['class_id'] ? 1 : 0;

                // Their section (1 or 0)
                $stats['total_sections'] = $studentData['section_id'] ? 1 : 0;

                // Subjects in their class (from timetables)
                $stats['total_subjects'] = Yii::$app->db->createCommand(
                    "SELECT COUNT(DISTINCT subject_id) FROM timetables 
                     WHERE class_id = :class_id 
                     AND (section_id = :section_id OR section_id IS NULL)
                     AND school_id = :school_id AND session_id = :session_id"
                )->bindValues([
                    ':class_id' => $studentData['class_id'],
                    ':section_id' => $studentData['section_id'],
                    ':school_id' => $this->school_id,
                    ':session_id' => $this->session_id
                ])->queryScalar() ?: 0;

                // Teachers teaching their class
                $stats['active_teachers'] = Yii::$app->db->createCommand(
                    "SELECT COUNT(DISTINCT teacher_id) FROM timetables 
                     WHERE class_id = :class_id 
                     AND (section_id = :section_id OR section_id IS NULL)
                     AND school_id = :school_id AND session_id = :session_id"
                )->bindValues([
                    ':class_id' => $studentData['class_id'],
                    ':section_id' => $studentData['section_id'],
                    ':school_id' => $this->school_id,
                    ':session_id' => $this->session_id
                ])->queryScalar() ?: 0;

                // Classmates in their class/section
                $stats['total_students'] = Yii::$app->db->createCommand(
                    "SELECT COUNT(*) FROM students 
                     WHERE class_id = :class_id 
                     AND (section_id = :section_id OR (:section_id IS NULL AND section_id IS NULL))
                     AND disable_id IS NULL 
                     AND school_id = :school_id AND session_id = :session_id"
                )->bindValues([
                    ':class_id' => $studentData['class_id'],
                    ':section_id' => $studentData['section_id'],
                    ':school_id' => $this->school_id,
                    ':session_id' => $this->session_id
                ])->queryScalar() ?: 0;

                // Their class timetable entries
                $stats['total_timetables'] = Yii::$app->db->createCommand(
                    "SELECT COUNT(*) FROM timetables 
                     WHERE class_id = :class_id 
                     AND (section_id = :section_id OR section_id IS NULL)
                     AND school_id = :school_id AND session_id = :session_id"
                )->bindValues([
                    ':class_id' => $studentData['class_id'],
                    ':section_id' => $studentData['section_id'],
                    ':school_id' => $this->school_id,
                    ':session_id' => $this->session_id
                ])->queryScalar() ?: 0;

                // Subject groups for their class
                $stats['total_subject_groups'] = Yii::$app->db->createCommand(
                    "SELECT COUNT(*) FROM subject_groups 
                     WHERE class_id = :class_id AND school_id = :school_id AND session_id = :session_id"
                )->bindValues([
                    ':class_id' => $studentData['class_id'],
                    ':school_id' => $this->school_id,
                    ':session_id' => $this->session_id
                ])->queryScalar() ?: 0;

                // Student promotions (0 for current data)
                $stats['this_month_promoted'] = 0;

                // Lesson Plans Statistics for Student
                $stats['classes_with_lesson_plans'] = $studentData['class_id'] ? 1 : 0;

                $stats['pending_approvals'] = 0; // Students don't see pending approvals

                // Overall progress for student's class
                $totalApprovedLessons = Yii::$app->db->createCommand(
                    "SELECT COUNT(*) FROM lesson_plans 
                     WHERE class_id = :class_id 
                     AND (section_id = :section_id OR section_id IS NULL)
                     AND school_id = :school_id AND session_id = :session_id 
                     AND status IN ('approved', 'completed')"
                )->bindValues([
                    ':class_id' => $studentData['class_id'],
                    ':section_id' => $studentData['section_id'],
                    ':school_id' => $this->school_id,
                    ':session_id' => $this->session_id
                ])->queryScalar() ?: 0;

                $completedLessons = Yii::$app->db->createCommand(
                    "SELECT COUNT(DISTINCT lp.id) FROM lesson_plans lp
                     INNER JOIN lesson_progress lpr ON lp.id = lpr.lesson_plan_id
                     WHERE lp.class_id = :class_id 
                     AND (lp.section_id = :section_id OR lp.section_id IS NULL)
                     AND lp.school_id = :school_id AND lp.session_id = :session_id 
                     AND lpr.completion_status = 'completed'"
                )->bindValues([
                    ':class_id' => $studentData['class_id'],
                    ':section_id' => $studentData['section_id'],
                    ':school_id' => $this->school_id,
                    ':session_id' => $this->session_id
                ])->queryScalar() ?: 0;

                if ($totalApprovedLessons > 0) {
                    $stats['overall_progress'] = round(($completedLessons / $totalApprovedLessons) * 100, 1);
                } else {
                    $stats['overall_progress'] = 0;
                }

                // Progress by class for student (just their class)
                $stats['progress_by_class'] = Yii::$app->db->createCommand(
                    "SELECT 
                        c.id as class_id,
                        c.class_name,
                        COUNT(DISTINCT lp.id) as total_lessons,
                        COUNT(DISTINCT CASE WHEN lpr.completion_status = 'completed' THEN lp.id END) as completed_lessons
                    FROM classes c
                    LEFT JOIN lesson_plans lp ON c.id = lp.class_id AND lp.class_id = :class_id 
                        AND (lp.section_id = :section_id OR lp.section_id IS NULL)
                        AND lp.school_id = :school_id AND lp.session_id = :session_id 
                        AND lp.status IN ('approved', 'completed')
                    LEFT JOIN lesson_progress lpr ON lp.id = lpr.lesson_plan_id
                    WHERE c.id = :class_id AND c.school_id = :school_id
                    GROUP BY c.id, c.class_name"
                )->bindValues([
                    ':class_id' => $studentData['class_id'],
                    ':section_id' => $studentData['section_id'],
                    ':school_id' => $this->school_id,
                    ':session_id' => $this->session_id
                ])->queryAll() ?: [];
            } else {
                // Student not found or not enrolled
                $stats = [
                    'total_classes' => 0,
                    'total_sections' => 0,
                    'total_subjects' => 0,
                    'active_teachers' => 0,
                    'total_students' => 0,
                    'total_timetables' => 0,
                    'total_subject_groups' => 0,
                    'this_month_promoted' => 0,
                    'classes_with_lesson_plans' => 0,
                    'pending_approvals' => 0,
                    'overall_progress' => 0,
                    'progress_by_class' => [],
                ];
            }
        } else {
            // Other roles - show limited data or all data based on requirements
            // Default to showing all school data for now
            $stats['total_classes'] = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM classes WHERE school_id = :school_id"
            )->bindValue(':school_id', $this->school_id)->queryScalar() ?: 0;

            $stats['total_sections'] = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM sections WHERE school_id = :school_id"
            )->bindValue(':school_id', $this->school_id)->queryScalar() ?: 0;

            $stats['total_subjects'] = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM subjects WHERE school_id = :school_id"
            )->bindValue(':school_id', $this->school_id)->queryScalar() ?: 0;

            $stats['active_teachers'] = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM system_users WHERE role_id = 3 AND school_id = :school_id"
            )->bindValue(':school_id', $this->school_id)->queryScalar() ?: 0;

            $stats['total_students'] = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM students WHERE disable_id IS NULL AND school_id = :school_id AND session_id = :session_id"
            )->bindValues([
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ])->queryScalar() ?: 0;

            $stats['total_timetables'] = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM timetables WHERE school_id = :school_id AND session_id = :session_id"
            )->bindValues([
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ])->queryScalar() ?: 0;

            $stats['total_subject_groups'] = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM subject_groups WHERE school_id = :school_id"
            )->bindValue(':school_id', $this->school_id)->queryScalar() ?: 0;

            $stats['this_month_promoted'] = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM student_promotions 
                 WHERE school_id = :school_id 
                 AND MONTH(promoted_at) = MONTH(CURDATE())
                 AND YEAR(promoted_at) = YEAR(CURDATE())"
            )->bindValue(':school_id', $this->school_id)->queryScalar() ?: 0;
        }

        return $stats;
    }

    /**
     * Get recent academic activities (role-based)
     */
    private function getRecentAcademicActivities($isAdmin = true, $isTeacher = false, $isStudent = false)
    {
        try {
            // Try activity_logs first, fall back to activitylogs if not found
            $tableCheck = Yii::$app->db->createCommand("SHOW TABLES LIKE 'activity_logs'")->queryOne();
            $tableName = $tableCheck ? 'activity_logs' : 'activitylogs';

            if ($isAdmin) {
                // Admin sees all activities
                return Yii::$app->db->createCommand("
                    SELECT 
                        al.*,
                        CONCAT(su.first_name, ' ', su.last_name) as user_name
                    FROM {$tableName} al
                    LEFT JOIN system_users su ON al.user_id = su.id
                    WHERE al.module = 'academic' 
                    AND al.school_id = :school_id
                    ORDER BY al.created_at DESC
                    LIMIT 10
                ")->bindValue(':school_id', $this->school_id)->queryAll();
            } elseif ($isTeacher) {
                // Teacher sees only their own activities
                return Yii::$app->db->createCommand("
                    SELECT 
                        al.*,
                        CONCAT(su.first_name, ' ', su.last_name) as user_name
                    FROM {$tableName} al
                    LEFT JOIN system_users su ON al.user_id = su.id
                    WHERE al.module = 'academic' 
                    AND al.school_id = :school_id
                    AND al.user_id = :user_id
                    ORDER BY al.created_at DESC
                    LIMIT 10
                ")->bindValues([
                    ':school_id' => $this->school_id,
                    ':user_id' => $this->user_id
                ])->queryAll();
            } elseif ($isStudent) {
                // Students see activities related to their class
                return Yii::$app->db->createCommand("
                    SELECT 
                        al.*,
                        CONCAT(su.first_name, ' ', su.last_name) as user_name
                    FROM {$tableName} al
                    LEFT JOIN system_users su ON al.user_id = su.id
                    WHERE al.module = 'academic' 
                    AND al.school_id = :school_id
                    ORDER BY al.created_at DESC
                    LIMIT 5
                ")->bindValue(':school_id', $this->school_id)->queryAll();
            } else {
                // Other roles see all activities (or customize as needed)
                return Yii::$app->db->createCommand("
                    SELECT 
                        al.*,
                        CONCAT(su.first_name, ' ', su.last_name) as user_name
                    FROM {$tableName} al
                    LEFT JOIN system_users su ON al.user_id = su.id
                    WHERE al.module = 'academic' 
                    AND al.school_id = :school_id
                    ORDER BY al.created_at DESC
                    LIMIT 10
                ")->bindValue(':school_id', $this->school_id)->queryAll();
            }
        } catch (\Exception $e) {
            Yii::error("Error fetching recent activities: " . $e->getMessage(), __METHOD__);
            return [];
        }
    }

    /**
     * Get class-wise student distribution (role-based)
     */
    private function getClassDistribution($isAdmin = true, $isTeacher = false, $isStudent = false)
    {
        try {
            if ($isAdmin) {
                // Admin sees all classes
                return Yii::$app->db->createCommand("
                    SELECT 
                        c.id as class_id,
                        c.class_name,
                        c.class_code,
                        c.total_seats,
                        c.description,
                        COUNT(DISTINCT s.student_id) as student_count,
                        COUNT(DISTINCT cs.section_id) as section_count
                    FROM classes c
                    LEFT JOIN students s ON c.id = s.class_id AND s.disable_id IS NULL
                    LEFT JOIN class_sections cs ON c.id = cs.class_id AND cs.is_active = 1
                    WHERE c.school_id = :school_id
                    GROUP BY c.id, c.class_name, c.class_code, c.total_seats, c.description
                    ORDER BY 
                        CASE 
                            WHEN c.class_name REGEXP '^Class [0-9]+$' THEN CAST(SUBSTRING(c.class_name, 7) AS UNSIGNED)
                            ELSE 9999 
                        END ASC,
                        c.class_name ASC
                ")->bindValue(':school_id', $this->school_id)->queryAll();
            } elseif ($isTeacher) {
                // Teacher sees only classes they teach
                return Yii::$app->db->createCommand("
                    SELECT 
                        c.id as class_id,
                        c.class_name,
                        c.class_code,
                        c.total_seats,
                        c.description,
                        COUNT(DISTINCT s.student_id) as student_count,
                        COUNT(DISTINCT cs.section_id) as section_count
                    FROM classes c
                    INNER JOIN timetables t ON c.id = t.class_id
                    LEFT JOIN students s ON c.id = s.class_id AND s.disable_id IS NULL
                    LEFT JOIN class_sections cs ON c.id = cs.class_id AND cs.is_active = 1
                    WHERE c.school_id = :school_id
                    AND t.teacher_id = :user_id
                    AND t.session_id = :session_id
                    GROUP BY c.id, c.class_name, c.class_code, c.total_seats, c.description
                    ORDER BY 
                        CASE 
                            WHEN c.class_name REGEXP '^Class [0-9]+$' THEN CAST(SUBSTRING(c.class_name, 7) AS UNSIGNED)
                            ELSE 9999 
                        END ASC,
                        c.class_name ASC
                ")->bindValues([
                    ':school_id' => $this->school_id,
                    ':user_id' => $this->user_id,
                    ':session_id' => $this->session_id
                ])->queryAll();
            } elseif ($isStudent) {
                // Student sees only their class
                return Yii::$app->db->createCommand("
                    SELECT 
                        c.id as class_id,
                        c.class_name,
                        c.class_code,
                        c.total_seats,
                        c.description,
                        COUNT(DISTINCT s.student_id) as student_count,
                        COUNT(DISTINCT cs.section_id) as section_count
                    FROM classes c
                    INNER JOIN students st ON c.id = st.class_id
                    INNER JOIN system_users su ON st.student_id = su.referance
                    LEFT JOIN students s ON c.id = s.class_id AND s.disable_id IS NULL
                    LEFT JOIN class_sections cs ON c.id = cs.class_id AND cs.is_active = 1
                    WHERE c.school_id = :school_id
                    AND su.id = :user_id AND su.role_id = 4
                    AND st.disable_id IS NULL
                    GROUP BY c.id, c.class_name, c.class_code, c.total_seats, c.description
                    ORDER BY 
                        CASE 
                            WHEN c.class_name REGEXP '^Class [0-9]+$' THEN CAST(SUBSTRING(c.class_name, 7) AS UNSIGNED)
                            ELSE 9999 
                        END ASC,
                        c.class_name ASC
                ")->bindValues([
                    ':school_id' => $this->school_id,
                    ':user_id' => $this->user_id
                ])->queryAll();
            } else {
                // Other roles see all classes
                return Yii::$app->db->createCommand("
                    SELECT 
                        c.id as class_id,
                        c.class_name,
                        c.class_code,
                        c.total_seats,
                        c.description,
                        COUNT(DISTINCT s.student_id) as student_count,
                        COUNT(DISTINCT cs.section_id) as section_count
                    FROM classes c
                    LEFT JOIN students s ON c.id = s.class_id AND s.disable_id IS NULL
                    LEFT JOIN class_sections cs ON c.id = cs.class_id AND cs.is_active = 1
                    WHERE c.school_id = :school_id
                    GROUP BY c.id, c.class_name, c.class_code, c.total_seats, c.description
                    ORDER BY 
                        CASE 
                            WHEN c.class_name REGEXP '^Class [0-9]+$' THEN CAST(SUBSTRING(c.class_name, 7) AS UNSIGNED)
                            ELSE 9999 
                        END ASC,
                        c.class_name ASC
                ")->bindValue(':school_id', $this->school_id)->queryAll();
            }
        } catch (\Exception $e) {
            return [];
        }
    }

    /**
     * Get teacher workload statistics (role-based)
     */
    private function getTeacherWorkload($isAdmin = true, $isTeacher = false, $isStudent = false)
    {
        try {
            if ($isAdmin) {
                // Admin sees all teachers' workload
                return Yii::$app->db->createCommand("
                    SELECT 
                        CONCAT(su.first_name, ' ', su.last_name) as teacher_name,
                        COUNT(DISTINCT tt.id) as timetable_periods,
                        COUNT(DISTINCT tt.class_id) as classes_teaching
                    FROM system_users su
                    LEFT JOIN timetables tt ON su.id = tt.teacher_id AND tt.session_id = :session_id
                    WHERE su.role_id = 3
                    AND su.school_id = :school_id
                    GROUP BY su.id
                    HAVING timetable_periods > 0
                    ORDER BY timetable_periods DESC
                    LIMIT 10
                ")->bindValues([
                    ':school_id' => $this->school_id,
                    ':session_id' => $this->session_id
                ])->queryAll();
            } elseif ($isTeacher) {
                // Teacher sees only their own workload
                return Yii::$app->db->createCommand("
                    SELECT 
                        CONCAT(su.first_name, ' ', su.last_name) as teacher_name,
                        COUNT(DISTINCT tt.id) as timetable_periods,
                        COUNT(DISTINCT tt.class_id) as classes_teaching
                    FROM system_users su
                    LEFT JOIN timetables tt ON su.id = tt.teacher_id AND tt.session_id = :session_id
                    WHERE su.role_id = 3
                    AND su.school_id = :school_id
                    AND su.id = :user_id
                    GROUP BY su.id
                    HAVING timetable_periods > 0
                    ORDER BY timetable_periods DESC
                ")->bindValues([
                    ':school_id' => $this->school_id,
                    ':session_id' => $this->session_id,
                    ':user_id' => $this->user_id
                ])->queryAll();
            } elseif ($isStudent) {
                // Student sees teachers teaching their class
                $studentData = Yii::$app->db->createCommand(
                    "SELECT s.class_id, s.section_id 
                     FROM students s
                     INNER JOIN system_users su ON s.student_id = su.referance
                     WHERE su.id = :user_id AND su.role_id = 4
                     AND s.school_id = :school_id AND s.session_id = :session_id
                     AND s.disable_id IS NULL
                     LIMIT 1"
                )->bindValues([
                    ':user_id' => $this->user_id,
                    ':school_id' => $this->school_id,
                    ':session_id' => $this->session_id
                ])->queryOne();

                if ($studentData) {
                    return Yii::$app->db->createCommand("
                        SELECT 
                            CONCAT(su.first_name, ' ', su.last_name) as teacher_name,
                            COUNT(DISTINCT tt.id) as timetable_periods,
                            COUNT(DISTINCT tt.subject_id) as classes_teaching
                        FROM system_users su
                        INNER JOIN timetables tt ON su.id = tt.teacher_id 
                        WHERE tt.class_id = :class_id
                        AND (tt.section_id = :section_id OR tt.section_id IS NULL)
                        AND tt.session_id = :session_id
                        AND su.role_id = 3
                        AND su.school_id = :school_id
                        GROUP BY su.id
                        HAVING timetable_periods > 0
                        ORDER BY timetable_periods DESC
                    ")->bindValues([
                        ':class_id' => $studentData['class_id'],
                        ':section_id' => $studentData['section_id'],
                        ':school_id' => $this->school_id,
                        ':session_id' => $this->session_id
                    ])->queryAll();
                } else {
                    return [];
                }
            } else {
                // Other roles see all teachers' workload
                return Yii::$app->db->createCommand("
                    SELECT 
                        CONCAT(su.first_name, ' ', su.last_name) as teacher_name,
                        COUNT(DISTINCT tt.id) as timetable_periods,
                        COUNT(DISTINCT tt.class_id) as classes_teaching
                    FROM system_users su
                    LEFT JOIN timetables tt ON su.id = tt.teacher_id AND tt.session_id = :session_id
                    WHERE su.role_id = 3
                    AND su.school_id = :school_id
                    GROUP BY su.id
                    HAVING timetable_periods > 0
                    ORDER BY timetable_periods DESC
                    LIMIT 10
                ")->bindValues([
                    ':school_id' => $this->school_id,
                    ':session_id' => $this->session_id
                ])->queryAll();
            }
        } catch (\Exception $e) {
            Yii::error("Error fetching teacher workload: " . $e->getMessage(), __METHOD__);
            return [];
        }
    }

    /**
     * Truncate Academic Records - Delete all academic data for the school
     * This includes: Classes, Sections, Timetables, Time Periods, Class Teachers, Subject Groups
     */
    private function truncateAcademicRecords()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        // Check if user has delete permission
        $permissions = Yii::$app->Component->CheckPermissions(self::MODULE_ACADEMIC, self::FEATURE_DASHBOARD)[0] ?? null;

        if (!$permissions || $permissions['can_delete'] != '1') {
            return [
                'success' => false,
                'message' => 'You do not have permission to truncate academic records'
            ];
        }

        $transaction = Yii::$app->db->beginTransaction();

        try {
            $deletedCounts = [];

            // 1. Delete Timetable entries (has foreign keys to time_periods, classes, sections)
            $deletedCounts['timetables'] = Yii::$app->db->createCommand()
                ->delete('timetables', [
                    'school_id' => $this->school_id,
                    'session_id' => $this->session_id
                ])->execute();

            // 2. Delete Time Periods
            $deletedCounts['time_periods'] = Yii::$app->db->createCommand()
                ->delete('time_periods', [
                    'school_id' => $this->school_id,
                    'session_id' => $this->session_id
                ])->execute();

            // 3. Delete Timetable Settings
            $deletedCounts['timetable_settings'] = Yii::$app->db->createCommand()
                ->delete('timetable_settings', [
                    'school_id' => $this->school_id,
                    'session_id' => $this->session_id
                ])->execute();

            // 4. Delete Class Teachers
            $deletedCounts['class_teachers'] = Yii::$app->db->createCommand()
                ->delete('class_teachers', [
                    'school_id' => $this->school_id,
                    'session_id' => $this->session_id
                ])->execute();

            // 5. Delete Subject Groups
            $deletedCounts['subject_groups'] = Yii::$app->db->createCommand()
                ->delete('subject_groups', [
                    'school_id' => $this->school_id,
                    'session_id' => $this->session_id
                ])->execute();

            // 6. Delete Class-Section Mappings
            $deletedCounts['class_sections'] = Yii::$app->db->createCommand()
                ->delete('class_sections', [
                    'school_id' => $this->school_id
                ])->execute();

            // 7. Delete Sections
            $deletedCounts['sections'] = Yii::$app->db->createCommand()
                ->delete('sections', [
                    'school_id' => $this->school_id
                ])->execute();

            // 8. Delete Classes (after all dependencies are deleted)
            $deletedCounts['classes'] = Yii::$app->db->createCommand()
                ->delete('classes', [
                    'school_id' => $this->school_id
                ])->execute();

            $transaction->commit();

            // Calculate totals
            $totalDeleted = array_sum($deletedCounts);

            // Enhanced logging with detailed breakdown
            $this->logActivity(
                'Truncated ALL academic records - CRITICAL ACTION: Deleted ' . $totalDeleted . ' total records (' .
                    $deletedCounts['classes'] . ' classes, ' .
                    $deletedCounts['sections'] . ' sections, ' .
                    $deletedCounts['timetables'] . ' timetable entries, ' .
                    $deletedCounts['subject_groups'] . ' subject groups, ' .
                    $deletedCounts['class_teachers'] . ' class teacher assignments)',
                'delete',
                null,
                [
                    'action' => 'TRUNCATE_ACADEMIC_RECORDS',
                    'total_deleted' => $totalDeleted,
                    'classes_deleted' => $deletedCounts['classes'],
                    'sections_deleted' => $deletedCounts['sections'],
                    'class_sections_deleted' => $deletedCounts['class_sections'],
                    'timetables_deleted' => $deletedCounts['timetables'],
                    'time_periods_deleted' => $deletedCounts['time_periods'],
                    'class_teachers_deleted' => $deletedCounts['class_teachers'],
                    'subject_groups_deleted' => $deletedCounts['subject_groups'],
                    'timetable_settings_deleted' => $deletedCounts['timetable_settings'],
                    'session_id' => $this->session_id,
                    'performed_by_user_id' => $this->user_id,
                    'performed_by_role_id' => $this->role_id
                ]
            );

            return [
                'success' => true,
                'message' => "Academic records truncated successfully!",
                'details' => [
                    'classes' => $deletedCounts['classes'],
                    'sections' => $deletedCounts['sections'],
                    'class_sections' => $deletedCounts['class_sections'],
                    'timetables' => $deletedCounts['timetables'],
                    'time_periods' => $deletedCounts['time_periods'],
                    'class_teachers' => $deletedCounts['class_teachers'],
                    'subject_groups' => $deletedCounts['subject_groups'],
                    'timetable_settings' => $deletedCounts['timetable_settings'],
                    'total' => $totalDeleted
                ]
            ];
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error("Error truncating academic records: " . $e->getMessage(), __METHOD__);

            return [
                'success' => false,
                'message' => 'Failed to truncate academic records: ' . $e->getMessage()
            ];
        }
    }

    // ========================================
    // SUBJECTS MANAGEMENT
    // ========================================

    /**
     * Subjects List and Management
     */
    public function actionSubjects()
    {
        if (!$this->checkAcademicPermission(self::FEATURE_SUBJECTS, 'can_view')) {
            Yii::$app->session->setFlash('toast', 'You do not have permission to access subjects');
            return $this->redirect(['site/index']);
        }

        $permissions = Yii::$app->Component->CheckPermissions(self::MODULE_ACADEMIC, self::FEATURE_SUBJECTS)[0];

        // Handle AJAX request for JSON data
        if (Yii::$app->request->isAjax && Yii::$app->request->get('json') == '1') {
            Yii::$app->response->format = Response::FORMAT_JSON;

            // Get teachers list
            if (Yii::$app->request->get('action') == 'get_teachers') {
                return $this->getAvailableTeachersForSubjects();
            }

            // Get assigned teachers for a subject
            if (Yii::$app->request->get('action') == 'get_subject_teachers') {
                $subjectId = Yii::$app->request->get('subject_id');
                return $this->getSubjectTeachers($subjectId);
            }

            $subjects = $this->getSubjectsWithDetails();
            return ['success' => true, 'data' => $subjects];
        }

        // Handle POST requests
        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();

            // Assign teachers to subject
            if (isset($data['action']) && $data['action'] == 'assign_teachers' && $permissions['can_edit'] == '1') {
                return $this->assignTeachersToSubject($data);
            }

            // Delete subject
            if (isset($data['delete_subject']) && $permissions['can_delete'] == '1') {
                return $this->deleteSubject($data['subject_id']);
            }

            // Save/Update subject
            if (isset($data['subject_name']) && ($permissions['can_add'] == '1' || $permissions['can_edit'] == '1')) {
                return $this->saveSubject($data, $permissions);
            }
        }

        // Get all subjects
        $subjects = $this->getSubjectsWithDetails();

        return $this->render('subjects', [
            'can' => $permissions,
            'subjects' => $subjects
        ]);
    }

    /**
     * Get subjects with details
     */
    private function getSubjectsWithDetails()
    {
        try {
            $subjects = Yii::$app->db->createCommand("
                SELECT 
                    s.*,
                    COUNT(DISTINCT tt.id) as timetable_count,
                    COUNT(DISTINCT st.teacher_id) as teacher_count
                FROM subjects s
                LEFT JOIN timetables tt ON s.id = tt.subject_id
                LEFT JOIN subject_teachers st ON s.id = st.subject_id AND st.school_id = s.school_id
                WHERE s.school_id = :school_id
                GROUP BY s.id
                ORDER BY timetable_count DESC, teacher_count DESC, s.subject_name ASC
            ")->bindValue(':school_id', $this->school_id)->queryAll();

            // Get assigned teachers for each subject
            foreach ($subjects as &$subject) {
                $teachers = Yii::$app->db->createCommand("
                    SELECT 
                        st.id as assignment_id,
                        st.teacher_id,
                        CONCAT(su.first_name, ' ', su.last_name) as teacher_name,
                        su.email
                    FROM subject_teachers st
                    INNER JOIN system_users su ON st.teacher_id = su.id
                    WHERE st.subject_id = :subject_id AND st.school_id = :school_id
                    ORDER BY su.first_name ASC
                ")->bindValues([
                    ':subject_id' => $subject['id'],
                    ':school_id' => $this->school_id
                ])->queryAll();

                $subject['assigned_teachers'] = $teachers;
            }

            return $subjects;
        } catch (\Exception $e) {
            Yii::error("Error fetching subjects: " . $e->getMessage(), __METHOD__);
            return [];
        }
    }

    /**
     * Get subjects filtered by class and section from subject groups
     */

    private function getSubjectsForClassSection($classId)
    {
        try {
            if (empty($classId)) {
                return ['success' => true, 'data' => []];
            }

            // 1. Get subject_groups records
            $subjectGroups = Yii::$app->db->createCommand("
            SELECT subject_ids
            FROM subject_groups
            WHERE class_id = :class_id
              AND session_id = :session_id
              AND school_id = :school_id
        ")->bindValues([
                ':class_id'   => $classId,
                ':session_id' => $this->session_id,
                ':school_id'  => $this->school_id
            ])->queryAll();

            // 2. Extract all subject IDs
            $subjectIds = [];
            foreach ($subjectGroups as $group) {

                // decode: example "[5,1,46,45]"
                $subjectIds[] = json_decode($group['subject_ids'], true);
            }
            // Remove duplicates
            $subjectIds = array_unique($subjectIds);

            if (empty($subjectIds)) {
                return ['success' => true, 'data' => []];
            }

            $placeholderStr = implode(',', $subjectIds);
            $placeholderStr = str_replace(['[', ']'], '', $placeholderStr);

            // 4. Fetch final subject details
            $subjects = Yii::$app->db->createCommand("
            SELECT 
                s.*,
                COUNT(DISTINCT tt.id) AS timetable_count,
                COUNT(DISTINCT st.teacher_id) AS teacher_count
            FROM subjects s
            LEFT JOIN timetables tt ON s.id = tt.subject_id
            LEFT JOIN subject_teachers st 
                ON s.id = st.subject_id AND st.school_id = s.school_id
            WHERE s.school_id = '" . $this->school_id . "'
              AND s.id IN ($placeholderStr)
            GROUP BY s.id
            ORDER BY s.subject_name ASC
        ")->queryAll();

            return [
                'success' => true,
                'data' => $subjects
            ];
        } catch (\Exception $e) {
            Yii::error("Error fetching subjects: " . $e->getMessage(), __METHOD__);
            return [
                'success' => false,
                'message' => 'Failed to load subjects',
                'data' => []
            ];
        }
    }

    /**
     * Save or update subject
     */
    private function saveSubject($data, $permissions)
    {
        // Check if this is an AJAX request
        $isAjax = Yii::$app->request->isAjax;

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $subjectData = [
                'subject_name' => $data['subject_name'],
                'subject_code' => $data['subject_code'] ?? null,
                'description' => $data['description'] ?? null,
                'school_id' => $this->school_id
            ];

            $isUpdate = isset($data['subject_id']) && !empty($data['subject_id']);

            if ($isUpdate && $permissions['can_edit'] == '1') {
                Yii::$app->db->createCommand()->update('subjects', $subjectData, [
                    'id' => $data['subject_id']
                ])->execute();

                $subject_id = $data['subject_id'];
                $message = 'Subject updated successfully';
                $action = 'update';
            } elseif (!$isUpdate && $permissions['can_add'] == '1') {
                Yii::$app->db->createCommand()->insert('subjects', $subjectData)->execute();
                $subject_id = Yii::$app->db->getLastInsertID();
                $message = 'Subject created successfully';
                $action = 'create';
            } else {
                throw new \Exception('Permission denied');
            }

            $transaction->commit();

            // Enhanced logging
            $this->logActivity(
                ($isUpdate ? 'Updated existing subject' : 'Created new subject') . ': "' . $data['subject_name'] . '"' .
                    ($data['subject_code'] ? ' (Code: ' . $data['subject_code'] . ')' : ''),
                $action,
                $subject_id,
                [
                    'subject_id' => $subject_id,
                    'subject_name' => $data['subject_name'],
                    'subject_code' => $data['subject_code'] ?? null,
                    'description' => $data['description'] ?? null
                ]
            );

            if ($isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'success' => true,
                    'message' => $message,
                    'subject_id' => $subject_id
                ];
            } else {
                Yii::$app->session->setFlash('success', $message);
                return $this->redirect(['academic/subjects']);
            }
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error("Failed to save subject: " . $e->getMessage(), __METHOD__);

            if ($isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'success' => false,
                    'message' => 'Failed to save subject: ' . $e->getMessage()
                ];
            } else {
                Yii::$app->session->setFlash('error', 'Failed to save subject: ' . $e->getMessage());
                return $this->redirect(['academic/subjects']);
            }
        }
    }

    /**
     * Delete subject
     */
    private function deleteSubject($subject_id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        try {
            // Get subject details before deletion for logging
            $subject = Yii::$app->db->createCommand(
                "SELECT * FROM subjects WHERE id = :id AND school_id = :school_id"
            )->bindValues([
                ':id' => $subject_id,
                ':school_id' => $this->school_id
            ])->queryOne();

            if (!$subject) {
                return ['success' => false, 'message' => 'Subject not found'];
            }

            //Check if subject is used in timetable
            $timetableCount = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM timetables WHERE subject_id = :id"
            )->bindValue(':id', $subject_id)->queryScalar();

            if ($timetableCount > 0) {
                return [
                    'success' => false,
                    'message' => 'Cannot delete subject. It is used in ' . $timetableCount . ' timetable entries.'
                ];
            }

            Yii::$app->db->createCommand()->delete('subjects', [
                'id' => $subject_id,
                'school_id' => $this->school_id
            ])->execute();

            // Enhanced logging
            $this->logActivity(
                'Deleted subject: "' . $subject['subject_name'] . '"' .
                    ($subject['subject_code'] ? ' (Code: ' . $subject['subject_code'] . ')' : ''),
                'delete',
                $subject_id,
                [
                    'subject_id' => $subject_id,
                    'subject_name' => $subject['subject_name'],
                    'subject_code' => $subject['subject_code']
                ]
            );

            return [
                'success' => true,
                'message' => 'Subject deleted successfully'
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Failed to delete subject: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get available teachers for subjects
     */
    private function getAvailableTeachersForSubjects()
    {
        try {
            $teachers = Yii::$app->db->createCommand("
                SELECT 
                    id,
                    CONCAT(first_name, ' ', last_name) as teacher_name,
                    first_name,
                    last_name,
                    email
                FROM system_users
                WHERE role_id = 3
                AND school_id = :school_id
                ORDER BY first_name ASC, last_name ASC
            ")->bindValue(':school_id', $this->school_id)->queryAll();

            return ['success' => true, 'data' => $teachers];
        } catch (\Exception $e) {
            Yii::error("Error fetching teachers: " . $e->getMessage(), __METHOD__);
            return ['success' => false, 'message' => 'Failed to load teachers'];
        }
    }

    /**
     * Get teachers assigned to a specific subject
     */
    private function getSubjectTeachers($subjectId)
    {
        try {
            $teachers = Yii::$app->db->createCommand("
                SELECT 
                    st.id,
                    st.teacher_id,
                    CONCAT(su.first_name, ' ', su.last_name) as teacher_name,
                    su.email
                FROM subject_teachers st
                INNER JOIN system_users su ON st.teacher_id = su.id
                WHERE st.subject_id = :subject_id 
                AND st.school_id = :school_id
                ORDER BY su.first_name ASC
            ")->bindValues([
                ':subject_id' => $subjectId,
                ':school_id' => $this->school_id
            ])->queryAll();

            return ['success' => true, 'data' => $teachers];
        } catch (\Exception $e) {
            Yii::error("Error fetching subject teachers: " . $e->getMessage(), __METHOD__);
            return ['success' => false, 'message' => 'Failed to load assigned teachers'];
        }
    }

    /**
     * Assign teachers to subject
     */
    private function assignTeachersToSubject($data)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $transaction = Yii::$app->db->beginTransaction();

        try {
            $subjectId = $data['subject_id'];
            $teacherIds = $data['teacher_ids'] ?? [];

            // First, delete existing assignments
            Yii::$app->db->createCommand()->delete('subject_teachers', [
                'subject_id' => $subjectId,
                'school_id' => $this->school_id
            ])->execute();

            // Insert new assignments
            $insertedCount = 0;
            if (!empty($teacherIds) && is_array($teacherIds)) {
                foreach ($teacherIds as $teacherId) {
                    Yii::$app->db->createCommand()->insert('subject_teachers', [
                        'subject_id' => $subjectId,
                        'teacher_id' => $teacherId,
                        'school_id' => $this->school_id,
                        'assigned_at' => date('Y-m-d H:i:s')
                    ])->execute();
                    $insertedCount++;
                }
            }

            $transaction->commit();

            // Get subject name for logging
            $subjectName = Yii::$app->db->createCommand(
                "SELECT subject_name FROM subjects WHERE id = :id"
            )->bindValue(':id', $subjectId)->queryScalar();

            // Enhanced logging
            $this->logActivity(
                'Assigned ' . $insertedCount . ' teacher(s) to subject: "' . $subjectName . '" (Subject ID: ' . $subjectId . ')',
                'update',
                $subjectId,
                [
                    'subject_id' => $subjectId,
                    'subject_name' => $subjectName,
                    'teacher_count' => $insertedCount,
                    'teacher_ids' => $teacherIds
                ]
            );

            return [
                'success' => true,
                'message' => 'Teachers assigned successfully. ' . $insertedCount . ' teacher(s) assigned.'
            ];
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error("Failed to assign teachers: " . $e->getMessage(), __METHOD__);
            return [
                'success' => false,
                'message' => 'Failed to assign teachers: ' . $e->getMessage()
            ];
        }
    }

    // ========================================
    // CLASSES MANAGEMENT  
    // ========================================

    /**
     * Classes List and Management
     */
    public function actionClasses()
    {
        if (!$this->checkAcademicPermission(self::FEATURE_CLASSES, 'can_view')) {
            Yii::$app->session->setFlash('toast', 'You do not have permission to access classes');
            return $this->redirect(['site/index']);
        }

        $permissions = Yii::$app->Component->CheckPermissions(self::MODULE_ACADEMIC, self::FEATURE_CLASSES)[0];

        // Handle AJAX requests
        if (Yii::$app->request->isAjax && Yii::$app->request->get('json') == '1') {
            Yii::$app->response->format = Response::FORMAT_JSON;

            // Get assigned sections for a class
            if (Yii::$app->request->get('action') == 'get_class_sections') {
                $classId = Yii::$app->request->get('class_id');
                return $this->getClassSections($classId);
            }
        }

        // Handle POST requests
        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();

            // Assign sections to class
            if (isset($data['action']) && $data['action'] == 'assign_sections' && $permissions['can_edit'] == '1') {
                return $this->assignSectionsToClass($data);
            }

            //Delete class  
            if (isset($data['delete_class']) && $permissions['can_delete'] == '1') {
                return $this->deleteClass($data['class_id']);
            }

            // Save/Update class
            if (isset($data['class_name']) && ($permissions['can_add'] == '1' || $permissions['can_edit'] == '1')) {
                return $this->saveClass($data, $permissions);
            }
        }

        // Get all classes with student count
        $classes = $this->getClassesWithDetails();

        // Get all sections for the classes view
        $sections = $this->getSectionsWithDetails();

        return $this->render('classes', [
            'can' => $permissions,
            'classes' => $classes,
            'sections' => $sections
        ]);
    }

    /**
     * Promote Students to Next Class
     */
    public function actionPromotestudents()
    {
        if (!$this->checkAcademicPermission(self::FEATURE_PROMOTE_STUDENTS, 'can_view')) {
            Yii::$app->session->setFlash('toast', 'You do not have permission to access promote students');
            return $this->redirect(['site/index']);
        }

        $permissions = Yii::$app->Component->CheckPermissions(self::MODULE_ACADEMIC, self::FEATURE_PROMOTE_STUDENTS)[0];
        $request = Yii::$app->request;

        // Get filter parameters
        $fromClass = $request->get('from_class', '');
        $fromSection = $request->get('from_section', '');
        $toClass = $request->get('to_class', '');
        $toSection = $request->get('to_section', '');

        // Get all classes ordered by order_by or id
        $classes = Yii::$app->db->createCommand("
            SELECT id, class_name
            FROM classes
            WHERE school_id = :school_id
            ORDER BY id ASC
        ")->bindValue(':school_id', $this->school_id)->queryAll();

        // Get sections
        $sections = Yii::$app->Component->Sections();

        // Get students from selected class/section
        $students = [];
        if (!empty($fromClass)) {
            $where = "s.class_id = :class_id AND s.school_id = :school_id AND s.session_id = :session_id AND s.disable_id IS NULL";
            $params = [
                ':class_id' => (int)$fromClass,
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ];

            if (!empty($fromSection)) {
                $where .= " AND s.section_id = :section_id";
                $params[':section_id'] = (int)$fromSection;
            }

            $students = Yii::$app->db->createCommand("
                SELECT s.student_id, s.admission_no, s.roll_no,
                    CONCAT(s.first_name, ' ', s.last_name) as student_name,
                    s.class_id, s.section_id,
                    c.class_name, sec.section_name
                FROM students s
                LEFT JOIN classes c ON s.class_id = c.id
                LEFT JOIN sections sec ON s.section_id = sec.id
                WHERE $where
                ORDER BY s.roll_no, s.admission_no
            ")->bindValues($params)->queryAll();
        }

        // Handle AJAX request for loading students
        if ($request->isAjax && $request->get('ajax') == '1') {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'success' => true,
                'data' => $students
            ];
        }

        // Handle AJAX request for saving promotion
        if ($request->isPost && $request->post('action') == 'promote_students' && $permissions['can_edit'] == '1') {
            return $this->savePromotion($request->post());
        }

        // Handle AJAX request for getting all classes
        if ($request->isAjax && $request->get('get_classes') == '1') {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return $this->getAllClasses();
        }

        return $this->render('promotestudents', [
            'can' => $permissions,
            'classes' => $classes,
            'sections' => $sections,
            'students' => $students,
            'fromClass' => $fromClass,
            'fromSection' => $fromSection,
            'toClass' => $toClass,
            'toSection' => $toSection
        ]);
    }

    /**
     * Get all classes (for manual selection)
     */
    private function getAllClasses()
    {
        $classes = Yii::$app->db->createCommand("
            SELECT id, class_name
            FROM classes
            WHERE school_id = :school_id
            ORDER BY id ASC
        ")->bindValue(':school_id', $this->school_id)->queryAll();

        return ['success' => true, 'data' => $classes];
    }

    /**
     * Validate if target class is next class (not previous)
     */
    private function validateNextClass($fromClassId, $toClassId)
    {
        // Get class IDs to check order
        $fromClass = Yii::$app->db->createCommand("
            SELECT id FROM classes
            WHERE id = :id AND school_id = :school_id
        ")->bindValues([
            ':id' => $fromClassId,
            ':school_id' => $this->school_id
        ])->queryOne();

        $toClass = Yii::$app->db->createCommand("
            SELECT id FROM classes
            WHERE id = :id AND school_id = :school_id
        ")->bindValues([
            ':id' => $toClassId,
            ':school_id' => $this->school_id
        ])->queryOne();

        if (!$fromClass || !$toClass) {
            return false;
        }

        // Validate that to_class_id > from_class_id (next class only)
        return (int)$toClassId > (int)$fromClassId;
    }

    /**
     * Save student promotion
     */
    private function savePromotion($data)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        try {
            $studentIds = $data['student_ids'] ?? [];
            $toClassId = (int)($data['to_class_id'] ?? 0);
            $toSectionId = (int)($data['to_section_id'] ?? 0);
            $newSessionId = $this->session_id; // Use current session or next session

            if (empty($studentIds) || !$toClassId) {
                return ['success' => false, 'message' => 'Please select students and target class'];
            }

            // Validate target class is next class
            $fromClassId = null;
            $fromSectionId = null;
            $studentIdsList = implode(',', array_map('intval', $studentIds));
            $students = Yii::$app->db->createCommand("
                SELECT DISTINCT class_id, section_id
                FROM students
                WHERE student_id IN ($studentIdsList)
                AND school_id = :school_id
            ")->bindValue(':school_id', $this->school_id)->queryAll();

            if (count($students) > 1) {
                return ['success' => false, 'message' => 'All students must be from the same class'];
            }

            $fromClassId = $students[0]['class_id'];
            $fromSectionId = $students[0]['section_id'];

            // Validate that target class is next class (not previous)
            if (!$this->validateNextClass($fromClassId, $toClassId)) {
                return ['success' => false, 'message' => 'Students can only be promoted to next class, not previous or same class'];
            }

            $transaction = Yii::$app->db->beginTransaction();
            $promotedCount = 0;

            foreach ($studentIds as $studentId) {
                // Get current student data before update
                $currentStudent = Yii::$app->db->createCommand("
                    SELECT section_id, session_id 
                    FROM students 
                    WHERE student_id = :student_id AND school_id = :school_id
                ")->bindValues([
                    ':student_id' => (int)$studentId,
                    ':school_id' => $this->school_id
                ])->queryOne();

                $currentSectionId = $currentStudent['section_id'] ?? null;
                $fromSessionId = $currentStudent['session_id'] ?? $this->session_id;

                // Update student class and section
                Yii::$app->db->createCommand()->update('students', [
                    'class_id' => $toClassId,
                    'section_id' => $toSectionId ?: null,
                    'session_id' => $newSessionId,
                    'updated_at' => date('Y-m-d H:i:s')
                ], [
                    'student_id' => (int)$studentId,
                    'school_id' => $this->school_id
                ])->execute();

                // Log promotion
                Yii::$app->db->createCommand()->insert('student_promotions', [
                    'student_id' => (int)$studentId,
                    'from_class_id' => $fromClassId,
                    'to_class_id' => $toClassId,
                    'from_section_id' => $currentSectionId,
                    'to_section_id' => $toSectionId ?: null,
                    'from_session_id' => $fromSessionId,
                    'to_session_id' => $newSessionId,
                    'school_id' => $this->school_id,
                    'promoted_by' => $this->user_id,
                    'promoted_at' => date('Y-m-d H:i:s')
                ])->execute();

                $promotedCount++;
            }

            $transaction->commit();

            // Log activity
            $this->logActivity(
                "Promoted $promotedCount students from class ID $fromClassId to class ID $toClassId",
                'update',
                null,
                ['promoted_count' => $promotedCount, 'from_class' => $fromClassId, 'to_class' => $toClassId]
            );

            return [
                'success' => true,
                'message' => "Successfully promoted $promotedCount student(s)"
            ];
        } catch (\Exception $e) {
            if (isset($transaction)) {
                $transaction->rollBack();
            }
            return ['success' => false, 'message' => 'Error promoting students: ' . $e->getMessage()];
        }
    }

    /**
     * Display lesson plans for a specific class
     */
    public function actionAttendanceDashboard()
    {
        if (!$this->checkAcademicPermission(self::FEATURE_ATTENDANCE_DASHBOARD, 'can_view')) {
            Yii::$app->session->setFlash('toast', 'You do not have permission to access attendance dashboard');
            return $this->redirect(['site/index']);
        }
        // Get filter parameters
        $request = Yii::$app->request;
        $selectedClass = $request->get('class', '');
        $startDate = $request->get('start_date', date('Y-m-01')); // First day of current month
        $endDate = $request->get('end_date', date('Y-m-t')); // Last day of current month

        // Get all classes
        $classes = Yii::$app->Component->Classes();

        // Build WHERE clause for class filter
        $classWhere = '';
        $params = [
            ':school_id' => $this->school_id,
            ':session_id' => $this->session_id,
            ':start_date' => $startDate,
            ':end_date' => $endDate
        ];

        if (!empty($selectedClass)) {
            $classWhere = " AND c.id = :class_id";
            $params[':class_id'] = (int)$selectedClass;
        }

        // Get overall statistics
        $overallStatsParams = [
            ':school_id' => $this->school_id,
            ':session_id' => $this->session_id,
            ':start_date' => $startDate,
            ':end_date' => $endDate
        ];

        // Add class filter to overall stats if selected
        if (!empty($selectedClass)) {
            $overallStatsParams[':class_id'] = (int)$selectedClass;
        }

        $overallStatsQuery = "
            SELECT 
                COUNT(DISTINCT a.student_id) as total_students_with_attendance,
                SUM(CASE WHEN a.status = 'present' THEN 1 ELSE 0 END) as total_present,
                SUM(CASE WHEN a.status = 'absent' THEN 1 ELSE 0 END) as total_absent,
                SUM(CASE WHEN a.status = 'late' THEN 1 ELSE 0 END) as total_late,
                SUM(CASE WHEN a.status = 'half_day' THEN 1 ELSE 0 END) as total_half_day,
                COUNT(*) as total_records
            FROM attendance a
            WHERE a.school_id = :school_id
            AND a.session_id = :session_id
            AND a.attendance_date BETWEEN :start_date AND :end_date
        ";

        if (!empty($selectedClass)) {
            $overallStatsQuery .= " AND a.class_id = :class_id";
        }

        $overallStats = Yii::$app->db->createCommand($overallStatsQuery)
            ->bindValues($overallStatsParams)->queryOne();

        // Get total enrolled students
        $totalEnrolledParams = [
            ':school_id' => $this->school_id,
            ':session_id' => $this->session_id
        ];

        $totalEnrolledQuery = "
            SELECT COUNT(DISTINCT student_id) as total
            FROM students
            WHERE school_id = :school_id
            AND session_id = :session_id
            AND disable_id IS NULL
        ";

        if (!empty($selectedClass)) {
            $totalEnrolledQuery .= " AND class_id = :class_id";
            $totalEnrolledParams[':class_id'] = (int)$selectedClass;
        }

        $totalEnrolled = Yii::$app->db->createCommand($totalEnrolledQuery)
            ->bindValues($totalEnrolledParams)->queryScalar();

        // Calculate overall percentage
        $totalDays = $overallStats['total_present'] + $overallStats['total_absent'] + $overallStats['total_late'] + $overallStats['total_half_day'];
        $overallPercentage = $totalDays > 0 ? round(($overallStats['total_present'] / $totalDays) * 100, 2) : 0;

        // Get class-wise statistics
        $classStats = Yii::$app->db->createCommand("
            SELECT 
                c.id as class_id,
                c.class_name,
                COUNT(DISTINCT s.student_id) as total_students,
                COUNT(DISTINCT a.student_id) as students_with_attendance,
                SUM(CASE WHEN a.status = 'present' THEN 1 ELSE 0 END) as present_count,
                SUM(CASE WHEN a.status = 'absent' THEN 1 ELSE 0 END) as absent_count,
                SUM(CASE WHEN a.status = 'late' THEN 1 ELSE 0 END) as late_count,
                SUM(CASE WHEN a.status = 'half_day' THEN 1 ELSE 0 END) as half_day_count,
                COUNT(a.id) as total_attendance_records
            FROM classes c
            LEFT JOIN students s ON s.class_id = c.id AND s.school_id = :school_id AND s.session_id = :session_id AND s.disable_id IS NULL
            LEFT JOIN attendance a ON a.class_id = c.id 
                AND a.school_id = :school_id 
                AND a.session_id = :session_id
                AND a.attendance_date BETWEEN :start_date AND :end_date
            WHERE c.school_id = :school_id $classWhere
            GROUP BY c.id, c.class_name
            HAVING total_students > 0
            ORDER BY c.class_name
        ")->bindValues($params)->queryAll();

        // Calculate percentages for each class
        foreach ($classStats as &$stat) {
            $classTotal = $stat['present_count'] + $stat['absent_count'] + $stat['late_count'] + $stat['half_day_count'];
            $stat['attendance_percentage'] = $classTotal > 0 ? round(($stat['present_count'] / $classTotal) * 100, 2) : 0;
            $stat['attendance_rate'] = $stat['total_students'] > 0 ? round(($stat['students_with_attendance'] / $stat['total_students']) * 100, 2) : 0;
        }

        // Get daily attendance trend (last 30 days)
        $dailyTrend = Yii::$app->db->createCommand("
            SELECT 
                DATE(a.attendance_date) as date,
                COUNT(DISTINCT a.student_id) as students_present,
                SUM(CASE WHEN a.status = 'present' THEN 1 ELSE 0 END) as present_count,
                SUM(CASE WHEN a.status = 'absent' THEN 1 ELSE 0 END) as absent_count
            FROM attendance a
            WHERE a.school_id = :school_id
            AND a.session_id = :session_id
            AND a.attendance_date BETWEEN DATE_SUB(:end_date, INTERVAL 30 DAY) AND :end_date
            GROUP BY DATE(a.attendance_date)
            ORDER BY date ASC
        ")->bindValues([
            ':school_id' => $this->school_id,
            ':session_id' => $this->session_id,
            ':end_date' => $endDate
        ])->queryAll();

        // Handle AJAX requests
        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'success' => true,
                'data' => [
                    'overallStats' => [
                        'total_enrolled' => $totalEnrolled,
                        'total_present' => $overallStats['total_present'],
                        'total_absent' => $overallStats['total_absent'],
                        'total_late' => $overallStats['total_late'],
                        'total_half_day' => $overallStats['total_half_day'],
                        'overall_percentage' => $overallPercentage
                    ],
                    'classStats' => $classStats,
                    'dailyTrend' => $dailyTrend
                ]
            ];
        }

        // Log activity
        $this->logActivity(
            'Viewed attendance dashboard',
            'view',
            null,
            ['date_range' => "$startDate to $endDate", 'class_filter' => $selectedClass]
        );

        return $this->render('attendance_dashboard', [
            'classes' => $classes,
            'selectedClass' => $selectedClass,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'overallStats' => [
                'total_enrolled' => $totalEnrolled,
                'total_present' => $overallStats['total_present'],
                'total_absent' => $overallStats['total_absent'],
                'total_late' => $overallStats['total_late'],
                'total_half_day' => $overallStats['total_half_day'],
                'overall_percentage' => $overallPercentage
            ],
            'classStats' => $classStats,
            'dailyTrend' => $dailyTrend
        ]);
    }

    public function actionClassLessonPlans()
    {
        if (!$this->checkAcademicPermission(self::FEATURE_CLASSES, 'can_view')) {
            Yii::$app->session->setFlash('toast', 'You do not have permission to access this page');
            return $this->redirect(['site/index']);
        }

        $classId = Yii::$app->request->post('class_id');
        $subjectId = Yii::$app->request->post('subject_id'); // For filtering

        if (!$classId) {
            Yii::$app->session->setFlash('error', 'Class ID is required');
            return $this->redirect(['academic/classes']);
        }

        // Get class details
        $class = Yii::$app->db->createCommand("
            SELECT * FROM classes 
            WHERE id = :class_id AND school_id = :school_id
        ")->bindValues([
            ':class_id' => $classId,
            ':school_id' => $this->school_id
        ])->queryOne();

        if (!$class) {
            Yii::$app->session->setFlash('error', 'Class not found');
            return $this->redirect(['academic/classes']);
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
            ':class_id' => $classId,
            ':school_id' => $this->school_id,
            ':session_id' => $this->session_id
        ])->queryAll();

        // Build WHERE clause for subject filter
        $whereClause = "lp.class_id = :class_id AND lp.school_id = :school_id AND lp.session_id = :session_id";
        $params = [
            ':class_id' => $classId,
            ':school_id' => $this->school_id,
            ':session_id' => $this->session_id
        ];

        if ($subjectId && $subjectId > 0) {
            $whereClause .= " AND lp.subject_id = :subject_id";
            $params[':subject_id'] = $subjectId;
        }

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
            WHERE $whereClause
            ORDER BY lp.created_at DESC
        ")->bindValues($params)->queryAll();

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
            " . ($subjectId && $subjectId > 0 ? "AND sm.subject_id = :subject_id" : "") . "
            ORDER BY sm.subject_id, sm.display_order, sm.chapter_number, sm.topic_name
        ")->bindValues($params)->queryAll();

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

        return $this->render('class-lesson-plans', [
            'class' => $class,
            'subjectsData' => $subjectsData,
            'subjects' => $subjects,
            'selectedSubjectId' => $subjectId,
            'stats' => $stats
        ]);
    }

    /**
     * Get classes with details
     */
    private function getClassesWithDetails()
    {
        try {
            $classes = Yii::$app->db->createCommand("
                SELECT 
                    c.*,
                    COUNT(DISTINCT cs.section_id) as section_count,
                    COUNT(DISTINCT st.student_id) as student_count,
                    COUNT(DISTINCT ct.id) as teacher_count
                FROM classes c
                LEFT JOIN class_sections cs ON c.id = cs.class_id AND cs.is_active = 1
                LEFT JOIN students st ON c.id = st.class_id AND st.disable_id IS NULL
                LEFT JOIN class_teachers ct ON c.id = ct.class_id
                WHERE c.school_id = :school_id
                GROUP BY c.id
                ORDER BY 
                    CASE 
                        WHEN c.class_name REGEXP '^Class [0-9]+$' THEN CAST(SUBSTRING(c.class_name, 7) AS UNSIGNED)
                        ELSE 9999 
                    END ASC,
                    c.class_name ASC
            ")->bindValue(':school_id', $this->school_id)->queryAll();

            // Get assigned sections for each class
            foreach ($classes as &$class) {
                $sections = Yii::$app->db->createCommand("
                    SELECT 
                        s.id,
                        s.section_name,
                        s.description,
                        COUNT(DISTINCT st.student_id) as student_count
                    FROM class_sections cs
                    INNER JOIN sections s ON cs.section_id = s.id
                    LEFT JOIN students st ON st.section_id = s.id AND st.class_id = :class_id AND st.disable_id IS NULL
                    WHERE cs.class_id = :class_id
                    AND cs.school_id = :school_id
                    AND cs.is_active = 1
                    GROUP BY s.id
                    ORDER BY 
                        CASE 
                            WHEN LENGTH(s.section_name) = 1 THEN s.section_name
                            ELSE CONCAT('ZZZ', s.section_name)
                        END ASC
                ")->bindValues([
                    ':class_id' => $class['id'],
                    ':school_id' => $this->school_id
                ])->queryAll();

                $class['assigned_sections'] = $sections;
            }

            return $classes;
        } catch (\Exception $e) {
            Yii::error("Error fetching classes: " . $e->getMessage(), __METHOD__);
            return [];
        }
    }

    /**
     * Save or update class
     */
    private function saveClass($data, $permissions)
    {
        // Check if this is an AJAX request
        $isAjax = Yii::$app->request->isAjax;

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $classData = [
                'class_name' => $data['class_name'],
                'class_code' => $data['class_code'] ?? null,
                'total_seats' => $data['total_seats'] ?? null,
                'description' => $data['description'] ?? null,
                'school_id' => $this->school_id
            ];

            $isUpdate = isset($data['class_id']) && !empty($data['class_id']);

            if ($isUpdate && $permissions['can_edit'] == '1') {
                Yii::$app->db->createCommand()->update('classes', $classData, [
                    'id' => $data['class_id']
                ])->execute();

                $class_id = $data['class_id'];
                $message = 'Class updated successfully';
                $action = 'update';
            } elseif (!$isUpdate && $permissions['can_add'] == '1') {
                Yii::$app->db->createCommand()->insert('classes', $classData)->execute();
                $class_id = Yii::$app->db->getLastInsertID();
                $message = 'Class created successfully';
                $action = 'create';
            } else {
                throw new \Exception('Permission denied');
            }

            $transaction->commit();

            // Enhanced logging
            $this->logActivity(
                ($isUpdate ? 'Updated existing class' : 'Created new class') . ': "' . $data['class_name'] . '"' .
                    ($data['class_code'] ? ' (Code: ' . $data['class_code'] . ')' : '') .
                    ($data['total_seats'] ? ' - Capacity: ' . $data['total_seats'] . ' seats' : ''),
                $action,
                $class_id,
                [
                    'class_id' => $class_id,
                    'class_name' => $data['class_name'],
                    'class_code' => $data['class_code'] ?? null,
                    'total_seats' => $data['total_seats'] ?? null,
                    'description' => $data['description'] ?? null
                ]
            );

            if ($isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'success' => true,
                    'message' => $message,
                    'class_id' => $class_id
                ];
            } else {
                Yii::$app->session->setFlash('success', $message);
                return $this->redirect(['academic/classes']);
            }
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error("Failed to save class: " . $e->getMessage(), __METHOD__);

            if ($isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'success' => false,
                    'message' => 'Failed to save class: ' . $e->getMessage()
                ];
            } else {
                Yii::$app->session->setFlash('error', 'Failed to save class: ' . $e->getMessage());
                return $this->redirect(['academic/classes']);
            }
        }
    }

    /**
     * Get assigned sections for a specific class
     */
    private function getClassSections($classId)
    {
        try {
            $sections = Yii::$app->db->createCommand("
                SELECT 
                    s.id,
                    s.section_name,
                    s.description,
                    cs.id as mapping_id,
                    cs.is_active,
                    COUNT(DISTINCT st.student_id) as student_count
                FROM class_sections cs
                INNER JOIN sections s ON cs.section_id = s.id
                LEFT JOIN students st ON st.section_id = s.id AND st.class_id = :class_id AND st.disable_id IS NULL
                WHERE cs.class_id = :class_id
                AND cs.school_id = :school_id
                AND cs.is_active = 1
                GROUP BY s.id, cs.id
                ORDER BY 
                    CASE 
                        WHEN LENGTH(s.section_name) = 1 THEN s.section_name
                        ELSE CONCAT('ZZZ', s.section_name)
                    END ASC
            ")->bindValues([
                ':class_id' => $classId,
                ':school_id' => $this->school_id
            ])->queryAll();

            return ['success' => true, 'data' => $sections];
        } catch (\Exception $e) {
            Yii::error("Error fetching class sections: " . $e->getMessage(), __METHOD__);
            return ['success' => false, 'message' => 'Failed to load class sections'];
        }
    }

    /**
     * Assign sections to a class
     */
    private function assignSectionsToClass($data)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $transaction = Yii::$app->db->beginTransaction();

        try {
            $classId = $data['class_id'];
            $sectionIds = $data['section_ids'] ?? [];

            if (!is_array($sectionIds)) {
                $sectionIds = [];
            }

            // Delete existing assignments
            Yii::$app->db->createCommand()->delete('class_sections', [
                'class_id' => $classId,
                'school_id' => $this->school_id
            ])->execute();

            // Insert new assignments
            $assignedCount = 0;
            foreach ($sectionIds as $sectionId) {
                Yii::$app->db->createCommand()->insert('class_sections', [
                    'class_id' => $classId,
                    'section_id' => $sectionId,
                    'is_active' => 1,
                    'school_id' => $this->school_id
                ])->execute();
                $assignedCount++;
            }

            $transaction->commit();

            // Get class name for logging
            $className = Yii::$app->db->createCommand(
                "SELECT class_name FROM classes WHERE id = :id"
            )->bindValue(':id', $classId)->queryScalar();

            // Get section names for logging
            $sectionNames = [];
            if (!empty($sectionIds)) {
                $sectionNames = Yii::$app->db->createCommand(
                    "SELECT section_name FROM sections WHERE id IN (" . implode(',', array_map('intval', $sectionIds)) . ")"
                )->queryColumn();
            }

            // Enhanced logging
            $this->logActivity(
                'Assigned ' . $assignedCount . ' section(s) to class: "' . $className . '" (Class ID: ' . $classId . ')' .
                    ($assignedCount > 0 ? ' - Sections: ' . implode(', ', $sectionNames) : ''),
                'update',
                $classId,
                [
                    'class_id' => $classId,
                    'class_name' => $className,
                    'section_count' => $assignedCount,
                    'section_ids' => $sectionIds,
                    'section_names' => $sectionNames
                ]
            );

            return [
                'success' => true,
                'message' => 'Sections assigned successfully. ' . $assignedCount . ' section(s) assigned.'
            ];
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error("Failed to assign sections: " . $e->getMessage(), __METHOD__);
            return [
                'success' => false,
                'message' => 'Failed to assign sections: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Delete class
     */
    private function deleteClass($class_id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        try {
            // Get class details before deletion for logging
            $class = Yii::$app->db->createCommand(
                "SELECT * FROM classes WHERE id = :id AND school_id = :school_id"
            )->bindValues([
                ':id' => $class_id,
                ':school_id' => $this->school_id
            ])->queryOne();

            if (!$class) {
                return ['success' => false, 'message' => 'Class not found'];
            }

            // Check if class has students
            $studentCount = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM students WHERE class_id = :id AND disable_id IS NULL"
            )->bindValue(':id', $class_id)->queryScalar();

            if ($studentCount > 0) {
                return [
                    'success' => false,
                    'message' => 'Cannot delete class. It has ' . $studentCount . ' active student(s). Please reassign students first.'
                ];
            }

            // Count sections to be deleted
            $sectionCount = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM class_sections WHERE class_id = :id AND school_id = :school_id"
            )->bindValues([
                ':id' => $class_id,
                ':school_id' => $this->school_id
            ])->queryScalar();

            // Delete class-section mappings first
            Yii::$app->db->createCommand()->delete('class_sections', [
                'class_id' => $class_id,
                'school_id' => $this->school_id
            ])->execute();

            // Delete the class
            Yii::$app->db->createCommand()->delete('classes', [
                'id' => $class_id,
                'school_id' => $this->school_id
            ])->execute();

            // Enhanced logging
            $this->logActivity(
                'Deleted class: "' . $class['class_name'] . '"' .
                    ($class['class_code'] ? ' (Code: ' . $class['class_code'] . ')' : '') .
                    ($sectionCount > 0 ? ' - Removed ' . $sectionCount . ' section mappings' : ''),
                'delete',
                $class_id,
                [
                    'class_id' => $class_id,
                    'class_name' => $class['class_name'],
                    'class_code' => $class['class_code'],
                    'sections_removed' => $sectionCount
                ]
            );

            return [
                'success' => true,
                'message' => 'Class deleted successfully'
            ];
        } catch (\Exception $e) {
            Yii::error("Failed to delete class: " . $e->getMessage(), __METHOD__);
            return [
                'success' => false,
                'message' => 'Failed to delete class: ' . $e->getMessage()
            ];
        }
    }

    // ========================================
    // SECTIONS MANAGEMENT
    // ========================================

    /**
     * Sections List and Management
     */
    public function actionSections()
    {
        if (!$this->checkAcademicPermission(self::FEATURE_SECTIONS, 'can_view')) {
            Yii::$app->session->setFlash('toast', 'You do not have permission to access sections');
            return $this->redirect(['site/index']);
        }

        $permissions = Yii::$app->Component->CheckPermissions(self::MODULE_ACADEMIC, self::FEATURE_SECTIONS)[0];

        // Handle AJAX request for JSON data
        if (Yii::$app->request->isAjax && Yii::$app->request->get('json') == '1') {
            Yii::$app->response->format = Response::FORMAT_JSON;
            $classId = Yii::$app->request->get('class_id');
            if ($classId) {
                $sections = $this->getSectionsByClass($classId);
            } else {
                $sections = $this->getSectionsWithDetails();
            }
            return ['success' => true, 'data' => $sections];
        }

        // Handle POST requests
        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();

            // Delete section
            if (isset($data['delete_section']) && $permissions['can_delete'] == '1') {
                return $this->deleteSection($data['section_id']);
            }

            // Save/Update section
            if (isset($data['section_name']) && ($permissions['can_add'] == '1' || $permissions['can_edit'] == '1')) {
                return $this->saveSection($data, $permissions);
            }
        }

        // Get all sections
        $sections = $this->getSectionsWithDetails();
        $classes = Yii::$app->Component->Classes();

        return $this->render('sections', [
            'can' => $permissions,
            'sections' => $sections,
            'classes' => $classes
        ]);
    }

    /**
     * Get sections with details
     */
    private function getSectionsWithDetails()
    {
        try {
            $sections = Yii::$app->db->createCommand("
                SELECT 
                    s.*,
                    COUNT(DISTINCT st.student_id) as student_count,
                    COUNT(DISTINCT cs.class_id) as assigned_class_count
                FROM sections s
                LEFT JOIN class_sections cs ON s.id = cs.section_id AND cs.is_active = 1
                LEFT JOIN students st ON s.id = st.section_id AND st.disable_id IS NULL
                WHERE s.school_id = :school_id
                GROUP BY s.id
                ORDER BY 
                    CASE 
                        WHEN LENGTH(s.section_name) = 1 THEN s.section_name
                        ELSE CONCAT('ZZZ', s.section_name)
                    END ASC
            ")->bindValue(':school_id', $this->school_id)->queryAll();

            // Get assigned classes for each section
            foreach ($sections as &$section) {
                $classes = Yii::$app->db->createCommand("
                    SELECT 
                        c.id,
                        c.class_name,
                        c.class_code
                    FROM class_sections cs
                    INNER JOIN classes c ON cs.class_id = c.id
                    WHERE cs.section_id = :section_id
                    AND cs.school_id = :school_id
                    AND cs.is_active = 1
                    ORDER BY 
                        CASE 
                            WHEN c.class_name REGEXP '^Class [0-9]+$' THEN CAST(SUBSTRING(c.class_name, 7) AS UNSIGNED)
                            ELSE 9999 
                        END ASC,
                        c.class_name ASC
                ")->bindValues([
                    ':section_id' => $section['id'],
                    ':school_id' => $this->school_id
                ])->queryAll();

                $section['assigned_classes'] = $classes;
            }

            return $sections;
        } catch (\Exception $e) {
            Yii::error("Error fetching sections: " . $e->getMessage(), __METHOD__);
            return [];
        }
    }

    /**
     * Get sections by class ID (from mapping table)
     */
    private function getSectionsByClass($classId)
    {
        try {
            return Yii::$app->db->createCommand("
                SELECT 
                    s.*,
                    COUNT(DISTINCT st.student_id) as student_count
                FROM class_sections cs
                INNER JOIN sections s ON cs.section_id = s.id
                LEFT JOIN students st ON s.id = st.section_id AND st.class_id = :class_id AND st.disable_id IS NULL
                WHERE cs.school_id = :school_id
                AND cs.class_id = :class_id
                AND cs.is_active = 1
                GROUP BY s.id
                ORDER BY 
                    CASE 
                        WHEN LENGTH(s.section_name) = 1 THEN s.section_name
                        ELSE CONCAT('ZZZ', s.section_name)
                    END ASC
            ")->bindValues([
                ':school_id' => $this->school_id,
                ':class_id' => $classId
            ])->queryAll();
        } catch (\Exception $e) {
            Yii::error("Error fetching sections by class: " . $e->getMessage(), __METHOD__);
            return [];
        }
    }

    /**
     * Save or update section
     */
    private function saveSection($data, $permissions)
    {
        // Check if this is an AJAX request
        $isAjax = Yii::$app->request->isAjax;

        $transaction = Yii::$app->db->beginTransaction();
        try {
            // Handle class_id - allow NULL for global sections
            $classId = isset($data['class_id']) && !empty($data['class_id']) ? $data['class_id'] : null;

            $sectionData = [
                'section_name' => $data['section_name'],
                'class_id' => $classId,
                'description' => $data['description'] ?? null,
                'school_id' => $this->school_id
            ];

            $isUpdate = isset($data['section_id']) && !empty($data['section_id']);

            if ($isUpdate && $permissions['can_edit'] == '1') {
                Yii::$app->db->createCommand()->update('sections', $sectionData, [
                    'id' => $data['section_id']
                ])->execute();

                $section_id = $data['section_id'];
                $message = 'Section updated successfully';
                $action = 'update';
            } elseif (!$isUpdate && $permissions['can_add'] == '1') {
                Yii::$app->db->createCommand()->insert('sections', $sectionData)->execute();
                $section_id = Yii::$app->db->getLastInsertID();
                $message = 'Section created successfully';
                $action = 'create';
            } else {
                throw new \Exception('Permission denied');
            }

            $transaction->commit();

            // Enhanced logging
            $sectionType = $classId ? 'class-specific' : 'global';
            $className = '';
            if ($classId) {
                $className = Yii::$app->db->createCommand(
                    "SELECT class_name FROM classes WHERE id = :id"
                )->bindValue(':id', $classId)->queryScalar();
            }

            $this->logActivity(
                ($isUpdate ? 'Updated existing section' : 'Created new section') . ': "' . $data['section_name'] . '"' .
                    ($className ? ' for class "' . $className . '"' : ' (Global section)') .
                    ($data['description'] ? ' - ' . $data['description'] : ''),
                $action,
                $section_id,
                [
                    'section_id' => $section_id,
                    'section_name' => $data['section_name'],
                    'class_id' => $classId,
                    'class_name' => $className,
                    'section_type' => $sectionType,
                    'description' => $data['description'] ?? null
                ]
            );

            if ($isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'success' => true,
                    'message' => $message,
                    'section_id' => $section_id
                ];
            } else {
                Yii::$app->session->setFlash('success', $message);
                return $this->redirect(['academic/sections']);
            }
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error("Failed to save section: " . $e->getMessage(), __METHOD__);

            if ($isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'success' => false,
                    'message' => 'Failed to save section: ' . $e->getMessage()
                ];
            } else {
                Yii::$app->session->setFlash('error', 'Failed to save section: ' . $e->getMessage());
                return $this->redirect(['academic/sections']);
            }
        }
    }

    /**
     * Delete section
     */
    private function deleteSection($section_id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        try {
            // Get section details before deletion for logging
            $section = Yii::$app->db->createCommand(
                "SELECT * FROM sections WHERE id = :id AND school_id = :school_id"
            )->bindValues([
                ':id' => $section_id,
                ':school_id' => $this->school_id
            ])->queryOne();

            if (!$section) {
                return ['success' => false, 'message' => 'Section not found'];
            }

            // Check if section has students
            $studentCount = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM students WHERE section_id = :id AND disable_id IS NULL"
            )->bindValue(':id', $section_id)->queryScalar();

            if ($studentCount > 0) {
                return [
                    'success' => false,
                    'message' => 'Cannot delete section. It has ' . $studentCount . ' active student(s).'
                ];
            }

            Yii::$app->db->createCommand()->delete('sections', [
                'id' => $section_id,
                'school_id' => $this->school_id
            ])->execute();

            // Enhanced logging
            $this->logActivity(
                'Deleted section: "' . $section['section_name'] . '"' .
                    ($section['description'] ? ' - ' . $section['description'] : ''),
                'delete',
                $section_id,
                [
                    'section_id' => $section_id,
                    'section_name' => $section['section_name'],
                    'class_id' => $section['class_id'],
                    'description' => $section['description']
                ]
            );

            return [
                'success' => true,
                'message' => 'Section deleted successfully'
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Failed to delete section: ' . $e->getMessage()
            ];
        }
    }

    // ========================================
    // ASSIGN CLASS TEACHER MANAGEMENT
    // ========================================

    /**
     * Assign Class Teacher
     */
    public function actionAssignclassteacher()
    {
        if (!$this->checkAcademicPermission(self::FEATURE_CLASS_TEACHERS, 'can_view')) {
            Yii::$app->session->setFlash('toast', 'You do not have permission to access class teacher assignments');
            return $this->redirect(['site/index']);
        }

        $permissions = Yii::$app->Component->CheckPermissions(self::MODULE_ACADEMIC, self::FEATURE_CLASS_TEACHERS)[0];

        // Handle AJAX request for JSON data
        if (Yii::$app->request->isAjax && Yii::$app->request->get('json') == '1') {
            Yii::$app->response->format = Response::FORMAT_JSON;

            // Return teachers list
            if (Yii::$app->request->get('teachers')) {
                $teachers = $this->getAvailableTeachers();
                return ['success' => true, 'data' => $teachers];
            }

            // Return sections for a specific class
            if (Yii::$app->request->get('class_sections')) {
                $classId = Yii::$app->request->get('class_id');
                $sections = $this->getSectionsByClass($classId);
                return ['success' => true, 'data' => $sections];
            }

            // Return assignments list
            $assignments = $this->getClassTeacherAssignments();
            return ['success' => true, 'data' => $assignments];
        }

        // Handle POST requests
        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();

            // Delete assignment
            if (isset($data['delete_assignment']) && $permissions['can_delete'] == '1') {
                return $this->deleteClassTeacherAssignment($data['assignment_id']);
            }

            // Save/Update assignment
            if (isset($data['class_id']) && isset($data['teacher_id']) && ($permissions['can_add'] == '1' || $permissions['can_edit'] == '1')) {
                return $this->saveClassTeacherAssignment($data, $permissions);
            }
        }

        return $this->redirect(['academic/dashboard']);
    }

    /**
     * Get class teacher assignments with details
     */
    private function getClassTeacherAssignments()
    {
        try {
            return Yii::$app->db->createCommand("
                SELECT 
                    ct.*,
                    c.class_name,
                    s.section_name,
                    CONCAT(su.first_name, ' ', su.last_name) as teacher_name,
                    ct.teacher_ids as teacher_id
                FROM class_teachers ct
                LEFT JOIN classes c ON ct.class_id = c.id
                LEFT JOIN sections s ON ct.section_id = s.id
                LEFT JOIN system_users su ON su.id = CAST(ct.teacher_ids AS UNSIGNED)
                WHERE ct.school_id = :school_id
                AND ct.session_id = :session_id
                ORDER BY c.class_name ASC, s.section_name ASC
            ")->bindValues([
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ])->queryAll();
        } catch (\Exception $e) {
            Yii::error("Error fetching class teacher assignments: " . $e->getMessage(), __METHOD__);
            return [];
        }
    }

    /**
     * Get available teachers
     */
    private function getAvailableTeachers()
    {
        try {
            return Yii::$app->db->createCommand("
                SELECT 
                    id,
                    CONCAT(first_name, ' ', last_name) as teacher_name,
                    email
                FROM system_users
                WHERE role_id = 3
                AND school_id = :school_id
                ORDER BY first_name ASC, last_name ASC
            ")->bindValue(':school_id', $this->school_id)->queryAll();
        } catch (\Exception $e) {
            Yii::error("Error fetching teachers: " . $e->getMessage(), __METHOD__);
            return [];
        }
    }

    /**
     * Save or update class teacher assignment
     */
    private function saveClassTeacherAssignment($data, $permissions)
    {
        $isAjax = Yii::$app->request->isAjax;
        $transaction = Yii::$app->db->beginTransaction();

        try {
            $assignmentData = [
                'class_id' => $data['class_id'],
                'section_id' => $data['section_id'] ?? null,
                'teacher_ids' => $data['teacher_id'], // Store as teacher_ids (can be single ID or comma-separated)
                'description' => $data['description'] ?? null,
                'session_id' => $this->session_id,
                'school_id' => $this->school_id
            ];

            $isUpdate = isset($data['assignment_id']) && !empty($data['assignment_id']);

            if ($isUpdate && $permissions['can_edit'] == '1') {
                Yii::$app->db->createCommand()->update('class_teachers', $assignmentData, [
                    'id' => $data['assignment_id']
                ])->execute();

                $assignment_id = $data['assignment_id'];
                $message = 'Class teacher assignment updated successfully';
                $action = 'update';
            } elseif (!$isUpdate && $permissions['can_add'] == '1') {
                Yii::$app->db->createCommand()->insert('class_teachers', $assignmentData)->execute();
                $assignment_id = Yii::$app->db->getLastInsertID();
                $message = 'Class teacher assigned successfully';
                $action = 'create';
            } else {
                throw new \Exception('Permission denied');
            }

            $transaction->commit();

            // Log activity
            $this->logActivity(
                ($isUpdate ? 'Updated' : 'Created') . ' class teacher assignment',
                $action,
                $assignment_id,
                ['class_id' => $data['class_id'], 'teacher_id' => $data['teacher_id']]
            );

            if ($isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'success' => true,
                    'message' => $message,
                    'assignment_id' => $assignment_id
                ];
            } else {
                Yii::$app->session->setFlash('success', $message);
                return $this->redirect(['academic/assignclassteacher']);
            }
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error("Failed to save class teacher assignment: " . $e->getMessage(), __METHOD__);

            if ($isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'success' => false,
                    'message' => 'Failed to save assignment: ' . $e->getMessage()
                ];
            } else {
                Yii::$app->session->setFlash('error', 'Failed to save assignment: ' . $e->getMessage());
                return $this->redirect(['academic/assignclassteacher']);
            }
        }
    }

    /**
     * Delete class teacher assignment
     */
    private function deleteClassTeacherAssignment($assignment_id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        try {
            Yii::$app->db->createCommand()->delete('class_teachers', [
                'id' => $assignment_id,
                'school_id' => $this->school_id
            ])->execute();

            // Log activity
            $this->logActivity('Deleted class teacher assignment', 'delete', $assignment_id);

            return [
                'success' => true,
                'message' => 'Assignment deleted successfully'
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Failed to delete assignment: ' . $e->getMessage()
            ];
        }
    }

    // ========================================
    // SUBJECT GROUPS MANAGEMENT
    // ========================================

    /**
     * Subject Groups Management
     */
    public function actionSubjectgroup()
    {
        if (!$this->checkAcademicPermission(self::FEATURE_SUBJECT_GROUP, 'can_view')) {
            Yii::$app->session->setFlash('toast', 'You do not have permission to access subject groups');
            return $this->redirect(['site/index']);
        }

        $permissions = Yii::$app->Component->CheckPermissions(self::MODULE_ACADEMIC, self::FEATURE_SUBJECT_GROUP)[0];

        // Handle AJAX request for JSON data
        if (Yii::$app->request->isAjax && Yii::$app->request->get('json') == '1') {
            Yii::$app->response->format = Response::FORMAT_JSON;

            // Return subjects list for selection
            if (Yii::$app->request->get('all_subjects')) {
                $subjects = $this->getSubjectsWithDetails();
                return ['success' => true, 'data' => $subjects];
            }

            // Return subject groups list
            $groups = $this->getSubjectGroupsWithDetails();
            return ['success' => true, 'data' => $groups];
        }

        // Handle POST requests
        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();

            // Delete subject group
            if (isset($data['delete_group']) && $permissions['can_delete'] == '1') {
                return $this->deleteSubjectGroup($data['group_id']);
            }

            // Save/Update subject group
            if (isset($data['group_name']) && ($permissions['can_add'] == '1' || $permissions['can_edit'] == '1')) {
                return $this->saveSubjectGroup($data, $permissions);
            }
        }

        return $this->redirect(['academic/dashboard']);
    }

    /**
     * Get subject groups with details
     */

    private function getSubjectGroupsWithDetails()
    {
        try {
            $groups = Yii::$app->db->createCommand("
                SELECT 
                    sg.*,
                    c.class_name
                FROM subject_groups sg
                LEFT JOIN classes c ON sg.class_id = c.id
                WHERE sg.school_id = :school_id
                AND sg.session_id = :session_id
                ORDER BY c.class_name ASC, sg.group_name ASC
            ")->bindValues([
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ])->queryAll();

            foreach ($groups as &$group) {

                // Helper function for parsing IDs
                $parseIds = function ($raw) {
                    if (empty($raw)) return [];

                    // Trim spaces and quotes
                    $raw = trim($raw, " \t\n\r\0\x0B\"'");

                    // Try decode once
                    $decoded = json_decode($raw, true);

                    if (json_last_error() === JSON_ERROR_NONE) {
                        if (is_array($decoded)) {
                            return array_values(array_filter(array_map('intval', $decoded)));
                        }
                        if (is_string($decoded)) {
                            // JSON decoded string (like "7,5,8")
                            return array_values(array_filter(array_map('intval', explode(',', $decoded))));
                        }
                    }

                    // Try decode again in case of double-encoded string
                    $decoded = json_decode(stripslashes($raw), true);
                    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                        return array_values(array_filter(array_map('intval', $decoded)));
                    }

                    // Fallback: comma-separated string
                    return array_values(array_filter(array_map('intval', explode(',', $raw))));
                };

                // --- SUBJECT IDS ---
                $subjectIds = $parseIds($group['subject_ids'] ?? '');
                $group['subject_ids_array'] = $subjectIds;

                if (!empty($subjectIds)) {
                    $subjectNames = Yii::$app->db->createCommand("
                    SELECT subject_name 
                    FROM subjects 
                    WHERE id IN (" . implode(',', $subjectIds) . ") 
                    AND school_id = :school_id 
                    ORDER BY subject_name ASC
                        ")->bindValue(':school_id', $this->school_id)->queryColumn();

                    $group['subject_names'] = !empty($subjectNames) ? implode(', ', $subjectNames) : 'No subjects';
                    $group['subject_count'] = count($subjectNames);
                } else {
                    $group['subject_names'] = 'No subjects';
                    $group['subject_count'] = 0;
                }

                // --- SECTION IDS ---
                $sectionIds = $parseIds($group['section_ids'] ?? '');
                $group['section_ids_array'] = $sectionIds;

                if (!empty($sectionIds)) {
                    $sectionNames = Yii::$app->db->createCommand("
                    SELECT section_name 
                    FROM sections 
                    WHERE id IN (" . implode(',', $sectionIds) . ") 
                    AND school_id = :school_id 
                    ORDER BY 
                        CASE 
                            WHEN LENGTH(section_name) = 1 THEN section_name
                            ELSE CONCAT('ZZZ', section_name)
                        END ASC
                        ")->bindValue(':school_id', $this->school_id)->queryColumn();

                    $group['section_names'] = !empty($sectionNames) ? implode(', ', $sectionNames) : 'All Sections';
                } else {
                    $group['section_names'] = 'All Sections';
                }
            }

            return $groups;
        } catch (\Exception $e) {
            Yii::error("Error fetching subject groups: " . $e->getMessage(), __METHOD__);
            return [];
        }
    }


    /**
     * Save or update subject group
     */
    private function saveSubjectGroup($data, $permissions)
    {
        $isAjax = Yii::$app->request->isAjax;
        $transaction = Yii::$app->db->beginTransaction();

        try {
            // Debug: Log all POST data
            Yii::info("Raw POST data: " . json_encode(Yii::$app->request->post()), __METHOD__);

            // Get subject IDs - Try multiple ways to retrieve the array
            $subjectIds = Yii::$app->request->post('subject_ids', []);

            // If empty, check if data was sent in the main $data parameter
            if (empty($subjectIds) && isset($data['subject_ids'])) {
                if (is_string($data['subject_ids'])) {
                    // Try to parse as JSON
                    $decoded = json_decode($data['subject_ids'], true);
                    if (json_last_error() === JSON_ERROR_NONE) {
                        $subjectIds = $decoded;
                    }
                } elseif (is_array($data['subject_ids'])) {
                    $subjectIds = $data['subject_ids'];
                }
            }

            // Ensure it's an array and has integer values
            if (!is_array($subjectIds)) {
                $subjectIds = [];
            }
            $subjectIds = array_values(array_filter(array_map('intval', $subjectIds)));

            // Get section IDs - Try multiple ways
            $sectionIds = Yii::$app->request->post('section_ids', []);

            if (empty($sectionIds) && isset($data['section_ids'])) {
                if (is_string($data['section_ids'])) {
                    $decoded = json_decode($data['section_ids'], true);
                    if (json_last_error() === JSON_ERROR_NONE) {
                        $sectionIds = $decoded;
                    }
                } elseif (is_array($data['section_ids'])) {
                    $sectionIds = $data['section_ids'];
                }
            }

            // Ensure it's an array and has integer values
            if (!is_array($sectionIds)) {
                $sectionIds = [];
            }
            $sectionIds = array_values(array_filter(array_map('intval', $sectionIds)));

            // Log what we're saving
            Yii::info("Saving subject group: " . $data['group_name'] . " - Subject IDs count: " . count($subjectIds) . " - IDs: " . json_encode($subjectIds), __METHOD__);

            // Validate at least one subject is selected
            if (empty($subjectIds)) {
                Yii::error("No subjects received. Raw POST: " . json_encode(Yii::$app->request->post()), __METHOD__);
                throw new \Exception('Please select at least one subject');
            }

            $groupData = [
                'group_name' => $data['group_name'],
                'class_id' => $data['class_id'],
                'section_ids' => json_encode($sectionIds, JSON_NUMERIC_CHECK), // Save as integers
                'subject_ids' => json_encode($subjectIds, JSON_NUMERIC_CHECK), // Save as integers
                'comments' => $data['comments'] ?? null,
                'session_id' => $this->session_id,
                'school_id' => $this->school_id
            ];

            Yii::info("About to save groupData: " . json_encode($groupData), __METHOD__);
            Yii::info("subject_ids will be saved as: " . json_encode($subjectIds, JSON_NUMERIC_CHECK), __METHOD__);

            $isUpdate = isset($data['group_id']) && !empty($data['group_id']);

            if ($isUpdate && $permissions['can_edit'] == '1') {
                Yii::$app->db->createCommand()->update('subject_groups', $groupData, [
                    'subject_group_id' => $data['group_id']
                ])->execute();

                $group_id = $data['group_id'];
                $message = 'Subject group updated successfully';
                $action = 'update';
            } elseif (!$isUpdate && $permissions['can_add'] == '1') {
                Yii::$app->db->createCommand()->insert('subject_groups', $groupData)->execute();
                $group_id = Yii::$app->db->getLastInsertID();
                $message = 'Subject group created successfully';
                $action = 'create';
            } else {
                throw new \Exception('Permission denied');
            }

            $transaction->commit();

            // Log activity
            $this->logActivity(
                ($isUpdate ? 'Updated' : 'Created') . ' subject group: ' . $data['group_name'],
                $action,
                $group_id,
                ['group_name' => $data['group_name'], 'class_id' => $data['class_id']]
            );

            if ($isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'success' => true,
                    'message' => $message,
                    'group_id' => $group_id
                ];
            } else {
                Yii::$app->session->setFlash('success', $message);
                return $this->redirect(['academic/subjectgroup']);
            }
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error("Failed to save subject group: " . $e->getMessage(), __METHOD__);

            if ($isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'success' => false,
                    'message' => 'Failed to save subject group: ' . $e->getMessage(),
                    'debug' => [
                        'post_data' => Yii::$app->request->post(),
                        'error' => $e->getMessage()
                    ]
                ];
            } else {
                Yii::$app->session->setFlash('error', 'Failed to save subject group: ' . $e->getMessage());
                return $this->redirect(['academic/subjectgroup']);
            }
        }
    }

    /**
     * Delete subject group
     */
    private function deleteSubjectGroup($group_id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        try {
            Yii::$app->db->createCommand()->delete('subject_groups', [
                'subject_group_id' => $group_id,
                'school_id' => $this->school_id
            ])->execute();

            // Log activity
            $this->logActivity('Deleted subject group', 'delete', $group_id);

            return [
                'success' => true,
                'message' => 'Subject group deleted successfully'
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Failed to delete subject group: ' . $e->getMessage()
            ];
        }
    }

    // ========================================
    // STUDENT ASSIGNMENT TO CLASSES
    // ========================================

    /**
     * Assign Students to Classes and Sections
     */
    public function actionAssignStudents()
    {
        if (!$this->checkAcademicPermission(self::FEATURE_CLASSES, 'can_view')) {
            Yii::$app->session->setFlash('toast', 'You do not have permission to access student assignments');
            return $this->redirect(['site/index']);
        }

        $permissions = Yii::$app->Component->CheckPermissions(self::MODULE_ACADEMIC, self::FEATURE_CLASSES)[0];

        // Handle AJAX requests
        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            // Get unassigned students
            if (Yii::$app->request->get('action') == 'get_unassigned_students') {
                return $this->getUnassignedStudents();
            }

            // Get assigned students for a class/section
            if (Yii::$app->request->get('action') == 'get_assigned_students') {
                $classId = Yii::$app->request->get('class_id');
                $sectionId = Yii::$app->request->get('section_id');
                return $this->getAssignedStudents($classId, $sectionId);
            }
        }

        // Handle POST requests
        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();

            // Assign students to class/section
            if (isset($data['action']) && $data['action'] == 'assign_students' && $permissions['can_edit'] == '1') {
                return $this->assignStudentsToClass($data);
            }

            // Remove student from class/section
            if (isset($data['action']) && $data['action'] == 'remove_student' && $permissions['can_delete'] == '1') {
                return $this->removeStudentFromClass($data['student_id']);
            }
        }

        // Get all classes
        $classes = Yii::$app->Component->Classes();

        return $this->render('assign-students', [
            'can' => $permissions,
            'classes' => $classes,
            'schoolId' => $this->school_id,
            'sessionId' => $this->session_id
        ]);
    }

    /**
     * Get unassigned students
     */
    private function getUnassignedStudents()
    {
        try {
            $students = Yii::$app->db->createCommand("
                SELECT 
                    s.student_id,
                    s.first_name,
                    s.last_name,
                    s.email,
                    s.admission_no,
                    s.roll_no
                FROM students s
                WHERE s.school_id = :school_id
                AND s.session_id = :session_id
                AND s.disable_id IS NULL
                AND NOT EXISTS (
                    SELECT 1 FROM class_students cs
                    WHERE cs.student_id = s.student_id
                    AND cs.school_id = :school_id
                    AND cs.session_id = :session_id
                )
                ORDER BY s.first_name ASC, s.last_name ASC
            ")->bindValues([
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ])->queryAll();

            return ['success' => true, 'data' => $students];
        } catch (\Exception $e) {
            Yii::error("Error fetching unassigned students: " . $e->getMessage(), __METHOD__);
            return ['success' => false, 'message' => 'Failed to load students' . $e->getMessage()];
        }
    }

    /**
     * Get assigned students for a class/section
     */
    private function getAssignedStudents($classId, $sectionId = null)
    {
        try {
            $sql = "
                SELECT 
                    cs.id as assignment_id,
                    s.student_id,
                    s.first_name,
                    s.last_name,
                    s.email,
                    s.admission_no,
                    s.roll_no,
                    c.class_name,
                    sec.section_name,
                    cs.assigned_at
                FROM class_students cs
                INNER JOIN students s ON cs.student_id = s.student_id
                INNER JOIN classes c ON cs.class_id = c.id
                LEFT JOIN sections sec ON cs.section_id = sec.id
                WHERE cs.class_id = :class_id
                AND cs.school_id = :school_id
                AND cs.session_id = :session_id
                AND s.disable_id IS NULL
            ";

            $params = [
                ':class_id' => $classId,
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ];

            if ($sectionId !== null && $sectionId !== '') {
                $sql .= " AND cs.section_id = :section_id";
                $params[':section_id'] = $sectionId;
            }

            $sql .= " ORDER BY s.first_name ASC, s.last_name ASC";

            $students = Yii::$app->db->createCommand($sql)->bindValues($params)->queryAll();

            return ['success' => true, 'data' => $students];
        } catch (\Exception $e) {
            Yii::error("Error fetching assigned students: " . $e->getMessage(), __METHOD__);
            return ['success' => false, 'message' => 'Failed to load students' . $e->getMessage()];
        }
    }

    /**
     * Assign students to class/section
     */
    private function assignStudentsToClass($data)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $transaction = Yii::$app->db->beginTransaction();

        try {
            $classId = $data['class_id'];
            $sectionId = !empty($data['section_id']) ? $data['section_id'] : null;
            $studentIds = $data['student_ids'] ?? [];

            if (empty($classId) || empty($studentIds)) {
                throw new \Exception('Class and students are required');
            }

            $assignedCount = 0;

            foreach ($studentIds as $studentId) {
                // Check if already assigned
                $exists = Yii::$app->db->createCommand("
                    SELECT id FROM class_students 
                    WHERE student_id = :student_id 
                    AND school_id = :school_id 
                    AND session_id = :session_id
                ")->bindValues([
                    ':student_id' => $studentId,
                    ':school_id' => $this->school_id,
                    ':session_id' => $this->session_id
                ])->queryScalar();

                if ($exists) {
                    // Update existing assignment
                    Yii::$app->db->createCommand()->update('class_students', [
                        'class_id' => $classId,
                        'section_id' => $sectionId
                    ], ['id' => $exists])->execute();
                } else {
                    // Create new assignment
                    Yii::$app->db->createCommand()->insert('class_students', [
                        'student_id' => $studentId,
                        'class_id' => $classId,
                        'section_id' => $sectionId,
                        'school_id' => $this->school_id,
                        'session_id' => $this->session_id,
                        'assigned_at' => date('Y-m-d H:i:s')
                    ])->execute();
                }

                // Update students table
                Yii::$app->db->createCommand()->update('students', [
                    'class_id' => $classId,
                    'section_id' => $sectionId
                ], [
                    'student_id' => $studentId,
                    'school_id' => $this->school_id
                ])->execute();

                $assignedCount++;
            }

            $transaction->commit();

            $this->logActivity(
                "Assigned {$assignedCount} student(s) to class",
                'create',
                $classId,
                ['student_count' => $assignedCount]
            );

            return [
                'success' => true,
                'message' => "{$assignedCount} student(s) assigned successfully"
            ];
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error("Failed to assign students: " . $e->getMessage(), __METHOD__);
            return [
                'success' => false,
                'message' => 'Failed to assign students: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Remove student from class/section
     */
    private function removeStudentFromClass($studentId)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $transaction = Yii::$app->db->beginTransaction();

        try {
            // Delete from class_students
            Yii::$app->db->createCommand()->delete('class_students', [
                'student_id' => $studentId,
                'school_id' => $this->school_id,
                'session_id' => $this->session_id
            ])->execute();

            // Update students table to remove class/section
            Yii::$app->db->createCommand()->update('students', [
                'class_id' => null,
                'section_id' => null
            ], [
                'student_id' => $studentId,
                'school_id' => $this->school_id
            ])->execute();

            $transaction->commit();

            $this->logActivity('Removed student from class', 'delete', $studentId);

            return [
                'success' => true,
                'message' => 'Student removed from class successfully'
            ];
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error("Failed to remove student: " . $e->getMessage(), __METHOD__);
            return [
                'success' => false,
                'message' => 'Failed to remove student: ' . $e->getMessage()
            ];
        }
    }

    // ========================================
    // TIMETABLE MANAGEMENT
    // ========================================

    /**
     * Timetable Management - Create and Manage Class Schedules
     */
    public function actionTimetable()
    {
        if (!$this->checkAcademicPermission(self::FEATURE_TIMETABLE, 'can_view')) {
            Yii::$app->session->setFlash('toast', 'You do not have permission to access timetable');
            return $this->redirect(['site/index']);
        }

        $permissions = Yii::$app->Component->CheckPermissions(self::MODULE_ACADEMIC, self::FEATURE_TIMETABLE)[0];

        // Handle AJAX requests
        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            // Get timetable settings
            if (Yii::$app->request->get('action') == 'get_settings') {
                $classId = Yii::$app->request->get('class_id');
                $sectionId = Yii::$app->request->get('section_id');
                return $this->getTimetableSettings($classId, $sectionId);
            }

            // Get time periods
            if (Yii::$app->request->get('action') == 'get_periods') {
                return $this->getTimePeriods();
            }

            // Get timetable for specific class/section
            if (Yii::$app->request->get('action') == 'get_timetable') {
                $classId = Yii::$app->request->get('class_id');
                $sectionId = Yii::$app->request->get('section_id');
                return $this->getTimetableData($classId, $sectionId);
            }

            // Get available teachers for a time slot
            if (Yii::$app->request->get('action') == 'get_available_teachers') {
                $dayOfWeek = Yii::$app->request->get('day');
                $periodId = Yii::$app->request->get('period_id');
                return $this->getAvailableTeachersForSlot($dayOfWeek, $periodId);
            }

            // Get teachers for a specific subject
            if (Yii::$app->request->get('action') == 'get_subject_teachers_for_slot') {
                $subjectId = Yii::$app->request->get('subject_id');
                $dayOfWeek = Yii::$app->request->get('day');
                $periodId = Yii::$app->request->get('period_id');
                return $this->getTeachersForSubject($subjectId, $dayOfWeek, $periodId);
            }

            // Get all assignments for a specific slot
            if (Yii::$app->request->get('action') == 'get_slot_assignments') {
                $dayOfWeek = Yii::$app->request->get('day');
                $periodId = Yii::$app->request->get('period_id');
                return $this->getSlotAssignments($dayOfWeek, $periodId);
            }

            // Get subjects filtered by class and section from subject groups
            if (Yii::$app->request->get('action') == 'get_subjects_for_class_section') {
                $classId = Yii::$app->request->get('class_id');
                return $this->getSubjectsForClassSection($classId);
            }

            // Get teacher conflicts (teaching multiple classes at same time)
            if (Yii::$app->request->get('action') == 'get_teacher_slot_conflicts') {
                $teacherId = Yii::$app->request->get('teacher_id');
                $dayOfWeek = Yii::$app->request->get('day');
                $periodId = Yii::$app->request->get('period_id');
                return $this->getTeacherSlotConflicts($teacherId, $dayOfWeek, $periodId);
            }

            // Magic Timetable - Preview/Generate
            if (Yii::$app->request->get('action') == 'magic_timetable') {
                return $this->generateMagicTimetablePreview();
            }

            // Get available teachers for a subject (for slot editing)
            if (Yii::$app->request->get('action') == 'get_subject_teachers') {
                $subjectId = Yii::$app->request->get('subject_id');
                return $this->getTeachersForSubject($subjectId);
            }
        }

        // Handle POST requests
        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();

            // Save timetable settings
            if (isset($data['action']) && $data['action'] == 'save_settings' && ($permissions['can_add'] == '1' || $permissions['can_edit'] == '1')) {
                return $this->saveTimetableSettings($data);
            }

            // Generate timetable automatically
            if (isset($data['action']) && $data['action'] == 'generate_timetable' && $permissions['can_add'] == '1') {
                return $this->generateTimetable($data);
            }

            // Save timetable entry
            if (isset($data['action']) && $data['action'] == 'save_entry' && ($permissions['can_add'] == '1' || $permissions['can_edit'] == '1')) {
                return $this->saveTimetableEntry($data);
            }

            // Delete timetable entry
            if (isset($data['action']) && $data['action'] == 'delete_entry' && $permissions['can_delete'] == '1') {
                return $this->deleteTimetableEntry($data['entry_id']);
            }

            // Save time period
            if (isset($data['action']) && $data['action'] == 'save_period' && ($permissions['can_add'] == '1' || $permissions['can_edit'] == '1')) {
                return $this->saveTimePeriod($data);
            }

            // Delete time period
            if (isset($data['action']) && $data['action'] == 'delete_period' && $permissions['can_delete'] == '1') {
                return $this->deleteTimePeriod($data['period_id']);
            }

            // Copy timetable to another class/section
            if (isset($data['action']) && $data['action'] == 'copy_timetable' && $permissions['can_add'] == '1') {
                return $this->copyTimetable($data);
            }

            // Clear timetable entries
            if (isset($data['action']) && $data['action'] == 'clear_timetable' && $permissions['can_delete'] == '1') {
                return $this->clearTimetable($data);
            }

            // Save Magic Timetable
            if (isset($data['action']) && $data['action'] == 'save_magic_timetable' && $permissions['can_add'] == '1') {
                return $this->saveMagicTimetable($data);
            }

            // Truncate all timetable data
            if (isset($data['action']) && $data['action'] == 'truncate_all_timetable' && $permissions['can_delete'] == '1') {
                return $this->truncateAllTimetableData();
            }

            // If we reach here with a POST request containing an action, return permission error
            if (isset($data['action'])) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'success' => false,
                    'message' => 'You do not have permission to perform this action or invalid action specified'
                ];
            }
        }

        // Get data for the view
        $classes = Yii::$app->Component->Classes();
        $subjects = $this->getSubjectsWithDetails();
        $teachers = $this->getAvailableTeachers();
        $timePeriods = $this->getTimePeriods();

        // Get session name
        $sessionName = Yii::$app->db->createCommand(
            "SELECT session_name  FROM session WHERE session_id = :session_id"
        )->bindValue(':session_id', $this->session_id)->queryScalar();

        return $this->render('timetable', [
            'can' => $permissions,
            'classes' => $classes,
            'subjects' => $subjects,
            'teachers' => $teachers,
            'timePeriods' => $timePeriods,
            'schoolId' => $this->school_id,
            'sessionId' => $this->session_id,
            'sessionName' => $sessionName ?: 'Current Session'
        ]);
    }

    /**
     * Get time periods for the school (Global periods only)
     */
    private function getTimePeriods()
    {
        try {
            // Get GLOBAL periods only (class_id and section_id are NULL)
            $sql = "SELECT * FROM time_periods 
                    WHERE school_id = :school_id 
                    AND session_id = :session_id 
                    AND class_id IS NULL 
                    AND section_id IS NULL 
                    ORDER BY period_order ASC";

            $periods = Yii::$app->db->createCommand($sql)->bindValues([
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ])->queryAll();

            return ['success' => true, 'data' => $periods];
        } catch (\Exception $e) {
            Yii::error("Error fetching time periods: " . $e->getMessage(), __METHOD__);
            return ['success' => false, 'message' => 'Failed to load time periods'];
        }
    }

    /**
     * Get timetable data for specific class and section
     */
    private function getTimetableData($classId, $sectionId = null)
    {
        try {
            // If sectionId is empty string, treat as null (All Sections)
            if ($sectionId === '' || $sectionId === '0') {
                $sectionId = null;
            }

            $sql = "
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
                    t.first_name as teacher_first_name,
                    t.last_name as teacher_last_name,
                    t.email as teacher_email,
                    c.class_name,
                    s.section_name
                FROM timetables tt
                INNER JOIN time_periods tp ON tt.time_period_id = tp.id
                INNER JOIN subjects sub ON tt.subject_id = sub.id
                INNER JOIN system_users t ON tt.teacher_id = t.id
                INNER JOIN classes c ON tt.class_id = c.id
                LEFT JOIN sections s ON tt.section_id = s.id
                WHERE tt.class_id = :class_id 
                AND tt.school_id = :school_id
                AND tt.session_id = :session_id
            ";

            $params = [
                ':class_id' => $classId,
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ];

            if ($sectionId !== null) {
                $sql .= " AND tt.section_id = :section_id";
                $params[':section_id'] = $sectionId;
            }
            // If sectionId is null, show all entries for the class (both NULL and specific sections)

            $sql .= " ORDER BY tt.day_of_week ASC, tp.period_order ASC";

            $timetable = Yii::$app->db->createCommand($sql)->bindValues($params)->queryAll();

            return ['success' => true, 'data' => $timetable];
        } catch (\Exception $e) {
            Yii::error("Error fetching timetable: " . $e->getMessage(), __METHOD__);
            return [
                'success' => false,
                'message' => 'Failed to load timetable: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get available teachers (not already assigned) for a specific time slot
     */
    private function getAvailableTeachersForSlot($dayOfWeek, $periodId)
    {
        try {
            $teachers = Yii::$app->db->createCommand("
                SELECT 
                    su.id,
                    CONCAT(su.first_name, ' ', su.last_name) as teacher_name,
                    su.email
                FROM system_users su
                WHERE su.role_id = 3
                AND su.school_id = :school_id
                AND su.id NOT IN (
                    SELECT teacher_id FROM timetables 
                    WHERE day_of_week = :day_of_week 
                    AND time_period_id = :period_id
                    AND school_id = :school_id
                    AND session_id = :session_id
                )
                ORDER BY su.first_name ASC, su.last_name ASC
            ")->bindValues([
                ':school_id' => $this->school_id,
                ':day_of_week' => $dayOfWeek,
                ':period_id' => $periodId,
                ':session_id' => $this->session_id
            ])->queryAll();

            return ['success' => true, 'data' => $teachers];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Failed to load available teachers'];
        }
    }

    /**
     * Get teachers assigned to a specific subject with their current assignments for a time slot
     */
    private function getTeachersForSubject($subjectId, $dayOfWeek = null, $periodId = null)
    {
        try {
            // Get teachers assigned to this subject
            $teachers = Yii::$app->db->createCommand("
                SELECT 
                    st.teacher_id as id,
                    CONCAT(su.first_name, ' ', su.last_name) as teacher_name,
                    su.email,
                    su.first_name,
                    su.last_name
                FROM subject_teachers st
                INNER JOIN system_users su ON st.teacher_id = su.id
                WHERE st.subject_id = :subject_id 
                AND st.school_id = :school_id
                AND su.role_id = 3
                ORDER BY su.first_name ASC, su.last_name ASC
            ")->bindValues([
                ':subject_id' => $subjectId,
                ':school_id' => $this->school_id
            ])->queryAll();

            // If day and period provided, check for conflicts
            if ($dayOfWeek !== null && $periodId !== null) {
                foreach ($teachers as &$teacher) {
                    $conflict = Yii::$app->db->createCommand("
                        SELECT 
                            tt.id,
                            c.class_name,
                            s.section_name,
                            sub.subject_name
                        FROM timetables tt
                        INNER JOIN classes c ON tt.class_id = c.id
                        LEFT JOIN sections s ON tt.section_id = s.id
                        INNER JOIN subjects sub ON tt.subject_id = sub.id
                        WHERE tt.teacher_id = :teacher_id
                        AND tt.day_of_week = :day_of_week
                        AND tt.time_period_id = :period_id
                        AND tt.school_id = :school_id
                        AND tt.session_id = :session_id
                        LIMIT 1
                    ")->bindValues([
                        ':teacher_id' => $teacher['id'],
                        ':day_of_week' => $dayOfWeek,
                        ':period_id' => $periodId,
                        ':school_id' => $this->school_id,
                        ':session_id' => $this->session_id
                    ])->queryOne();

                    $teacher['has_conflict'] = !empty($conflict);
                    $teacher['conflict_details'] = $conflict ?: null;
                }
            }

            return ['success' => true, 'data' => $teachers];
        } catch (\Exception $e) {
            Yii::error("Error fetching teachers for subject: " . $e->getMessage(), __METHOD__);
            return ['success' => false, 'message' => 'Failed to load teachers for subject'];
        }
    }

    /**
     * Get all timetable assignments for a specific day/period across all classes
     */
    private function getSlotAssignments($dayOfWeek, $periodId)
    {
        try {
            $assignments = Yii::$app->db->createCommand("
                SELECT 
                    tt.id,
                    tt.class_id,
                    tt.section_id,
                    c.class_name,
                    s.section_name,
                    sub.subject_name,
                    sub.subject_code,
                    CONCAT(t.first_name, ' ', t.last_name) as teacher_name,
                    tt.room_number
                FROM timetables tt
                INNER JOIN classes c ON tt.class_id = c.id
                LEFT JOIN sections s ON tt.section_id = s.id
                INNER JOIN subjects sub ON tt.subject_id = sub.id
                INNER JOIN system_users t ON tt.teacher_id = t.id
                WHERE tt.day_of_week = :day_of_week
                AND tt.time_period_id = :period_id
                AND tt.school_id = :school_id
                AND tt.session_id = :session_id
                ORDER BY c.class_name ASC, s.section_name ASC
            ")->bindValues([
                ':day_of_week' => $dayOfWeek,
                ':period_id' => $periodId,
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ])->queryAll();

            return ['success' => true, 'data' => $assignments];
        } catch (\Exception $e) {
            Yii::error("Error fetching slot assignments: " . $e->getMessage(), __METHOD__);
            return ['success' => false, 'message' => 'Failed to load slot assignments'];
        }
    }

    /**
     * Get all classes a teacher is teaching at a specific time slot (for conflict detection)
     */
    private function getTeacherSlotConflicts($teacherId, $dayOfWeek, $periodId)
    {
        try {
            $conflicts = Yii::$app->db->createCommand("
                SELECT 
                    tt.id,
                    tt.class_id,
                    tt.section_id,
                    c.class_name,
                    s.section_name,
                    sub.subject_name,
                    sub.subject_code,
                    tt.room_number,
                    CONCAT(t.first_name, ' ', t.last_name) as teacher_name,
                    t.email as teacher_email
                FROM timetables tt
                INNER JOIN classes c ON tt.class_id = c.id
                LEFT JOIN sections s ON tt.section_id = s.id
                INNER JOIN subjects sub ON tt.subject_id = sub.id
                INNER JOIN system_users t ON tt.teacher_id = t.id
                WHERE tt.teacher_id = :teacher_id
                AND tt.day_of_week = :day_of_week
                AND tt.time_period_id = :period_id
                AND tt.school_id = :school_id
                AND tt.session_id = :session_id
                ORDER BY c.class_name ASC, s.section_name ASC
            ")->bindValues([
                ':teacher_id' => $teacherId,
                ':day_of_week' => $dayOfWeek,
                ':period_id' => $periodId,
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ])->queryAll();

            return ['success' => true, 'data' => $conflicts, 'has_conflicts' => count($conflicts) > 1];
        } catch (\Exception $e) {
            Yii::error("Error fetching teacher conflicts: " . $e->getMessage(), __METHOD__);
            return ['success' => false, 'message' => 'Failed to load teacher conflicts'];
        }
    }

    /**
     * Save timetable entry (handles single day or multiple days)
     */
    private function saveTimetableEntry($data)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $transaction = Yii::$app->db->beginTransaction();

        try {
            // Handle both single day and multiple days
            $daysToProcess = [];

            if (isset($data['days_of_week']) && is_array($data['days_of_week'])) {
                // Multiple days selected
                $daysToProcess = $data['days_of_week'];
            } elseif (isset($data['day_of_week'])) {
                // Single day (backward compatibility)
                $daysToProcess = [(int)$data['day_of_week']];
            } else {
                throw new \Exception('No days specified');
            }

            $savedCount = 0;
            $updatedCount = 0;
            $skippedCount = 0;
            $conflicts = [];

            foreach ($daysToProcess as $dayOfWeek) {
                $dayOfWeek = (int)$dayOfWeek;

                // Check for teacher conflicts with detailed information
                $conflictDetails = Yii::$app->db->createCommand("
                    SELECT 
                        tt.id,
                        c.class_name,
                        s.section_name,
                        sub.subject_name,
                        CONCAT(t.first_name, ' ', t.last_name) as teacher_name,
                        tp.period_name,
                        tp.start_time,
                        tp.end_time
                    FROM timetables tt
                    INNER JOIN classes c ON tt.class_id = c.id
                    LEFT JOIN sections s ON tt.section_id = s.id
                    INNER JOIN subjects sub ON tt.subject_id = sub.id
                    INNER JOIN system_users t ON tt.teacher_id = t.id
                    INNER JOIN time_periods tp ON tt.time_period_id = tp.id
                    WHERE tt.teacher_id = :teacher_id 
                    AND tt.day_of_week = :day_of_week 
                    AND tt.time_period_id = :period_id
                    AND tt.school_id = :school_id
                    AND tt.session_id = :session_id
                    AND tt.id != :exclude_id
                    LIMIT 1
                ")->bindValues([
                    ':teacher_id' => $data['teacher_id'],
                    ':day_of_week' => $dayOfWeek,
                    ':period_id' => $data['time_period_id'],
                    ':school_id' => $this->school_id,
                    ':session_id' => $this->session_id,
                    ':exclude_id' => $data['entry_id'] ?? 0
                ])->queryOne();

                if ($conflictDetails) {
                    $dayName = ['', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'][$dayOfWeek] ?? "Day {$dayOfWeek}";
                    $sectionInfo = $conflictDetails['section_name'] ? " - Section {$conflictDetails['section_name']}" : "";
                    $timeInfo = substr($conflictDetails['start_time'], 0, 5) . " - " . substr($conflictDetails['end_time'], 0, 5);

                    $conflicts[] = "{$conflictDetails['teacher_name']} is already teaching {$conflictDetails['class_name']}{$sectionInfo} ({$conflictDetails['subject_name']}) on {$dayName} at {$timeInfo}";
                    $skippedCount++;
                    continue;
                }

                $entryData = [
                    'class_id' => (int)$data['class_id'],
                    'section_id' => !empty($data['section_id']) ? (int)$data['section_id'] : null,
                    'subject_id' => (int)$data['subject_id'],
                    'teacher_id' => (int)$data['teacher_id'],
                    'time_period_id' => (int)$data['time_period_id'],
                    'day_of_week' => $dayOfWeek,
                    'room_number' => !empty($data['room_number']) ? $data['room_number'] : null,
                    'notes' => !empty($data['notes']) ? $data['notes'] : null,
                    'is_generated' => 0,
                    'school_id' => $this->school_id,
                    'session_id' => $this->session_id
                ];

                Yii::info("Saving timetable entry for day {$dayOfWeek}: " . json_encode($entryData), __METHOD__);

                if (isset($data['entry_id']) && !empty($data['entry_id'])) {
                    // Update existing entry by ID (only works for single day)
                    Yii::$app->db->createCommand()->update('timetables', $entryData, [
                        'id' => $data['entry_id']
                    ])->execute();
                    $updatedCount++;
                } else {
                    // Check if entry already exists at this slot
                    $sql = "SELECT id FROM timetables WHERE class_id = :class_id 
                            AND time_period_id = :time_period_id 
                            AND day_of_week = :day_of_week
                            AND school_id = :school_id 
                            AND session_id = :session_id";

                    $params = [
                        ':class_id' => $entryData['class_id'],
                        ':time_period_id' => $entryData['time_period_id'],
                        ':day_of_week' => $dayOfWeek,
                        ':school_id' => $this->school_id,
                        ':session_id' => $this->session_id
                    ];

                    if ($entryData['section_id']) {
                        $sql .= " AND section_id = :section_id";
                        $params[':section_id'] = $entryData['section_id'];
                    } else {
                        $sql .= " AND section_id IS NULL";
                    }

                    $sql .= " LIMIT 1";

                    $existingEntry = Yii::$app->db->createCommand($sql)->bindValues($params)->queryScalar();

                    if ($existingEntry) {
                        // Update existing entry
                        Yii::$app->db->createCommand()->update('timetables', $entryData, [
                            'id' => $existingEntry
                        ])->execute();
                        $updatedCount++;
                    } else {
                        // Create new entry
                        Yii::$app->db->createCommand()->insert('timetables', $entryData)->execute();
                        $savedCount++;
                    }
                }
            }

            $transaction->commit();

            $totalProcessed = $savedCount + $updatedCount;

            if ($totalProcessed === 0) {
                // All entries were skipped due to conflicts
                $conflictMessage = 'No entries could be saved due to teacher conflicts:<br><br>';
                $conflictMessage .= '<ul style="text-align: left; margin: 10px 0;">';
                foreach ($conflicts as $conflict) {
                    $conflictMessage .= '<li>' . $conflict . '</li>';
                }
                $conflictMessage .= '</ul>';

                return [
                    'success' => false,
                    'message' => $conflictMessage,
                    'conflicts' => $conflicts
                ];
            }

            $message = 'Timetable entry saved successfully';
            if ($totalProcessed > 1) {
                $message = "{$savedCount} new entries created, {$updatedCount} entries updated";
            } elseif ($updatedCount > 0) {
                $message = 'Timetable entry updated successfully';
            }

            if (!empty($conflicts)) {
                $message .= ". {$skippedCount} skipped due to conflicts.";
            }

            return [
                'success' => true,
                'message' => $message,
                'data' => [
                    'saved_count' => $savedCount,
                    'updated_count' => $updatedCount,
                    'skipped_count' => $skippedCount,
                    'conflicts' => $conflicts
                ]
            ];
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error("Failed to save timetable entry: " . $e->getMessage(), __METHOD__);

            // Check if it's a duplicate key error
            if (strpos($e->getMessage(), 'Duplicate entry') !== false || strpos($e->getMessage(), 'unique_slot') !== false) {
                return [
                    'success' => false,
                    'message' => 'This time slot is already taken. Please choose a different time slot.'
                ];
            }

            return [
                'success' => false,
                'message' => 'Failed to save timetable entry: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Delete timetable entry
     */
    private function deleteTimetableEntry($entryId)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        try {
            Yii::$app->db->createCommand()->delete('timetables', [
                'id' => $entryId,
                'school_id' => $this->school_id
            ])->execute();

            return [
                'success' => true,
                'message' => 'Timetable entry deleted successfully'
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Failed to delete entry: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Save time period (always as GLOBAL period)
     */
    private function saveTimePeriod($data)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $transaction = Yii::$app->db->beginTransaction();

        try {
            // Always save as GLOBAL period (class_id and section_id are NULL)
            $periodData = [
                'period_name' => $data['period_name'],
                'start_time' => $data['start_time'],
                'end_time' => $data['end_time'],
                'period_order' => $data['period_order'],
                'period_type' => $data['period_type'] ?? 'class',
                'class_id' => null,      // GLOBAL PERIOD
                'section_id' => null,    // GLOBAL PERIOD
                'school_id' => $this->school_id,
                'session_id' => $this->session_id
            ];

            if (isset($data['period_id']) && !empty($data['period_id'])) {
                Yii::$app->db->createCommand()->update('time_periods', $periodData, [
                    'id' => $data['period_id']
                ])->execute();
                $message = 'Global time period updated successfully';
            } else {
                Yii::$app->db->createCommand()->insert('time_periods', $periodData)->execute();
                $message = 'Global time period created successfully';
            }

            $transaction->commit();

            return [
                'success' => true,
                'message' => $message
            ];
        } catch (\Exception $e) {
            $transaction->rollBack();
            return [
                'success' => false,
                'message' => 'Failed to save time period: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Delete time period
     */
    private function deleteTimePeriod($periodId)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        try {
            // Check if period is used in any timetable
            $usageCount = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM timetables WHERE time_period_id = :id"
            )->bindValue(':id', $periodId)->queryScalar();

            if ($usageCount > 0) {
                return [
                    'success' => false,
                    'message' => 'Cannot delete period. It is used in ' . $usageCount . ' timetable entries.'
                ];
            }

            Yii::$app->db->createCommand()->delete('time_periods', [
                'id' => $periodId,
                'school_id' => $this->school_id
            ])->execute();

            return [
                'success' => true,
                'message' => 'Time period deleted successfully'
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Failed to delete period: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Copy timetable from one class/section to another
     */
    private function copyTimetable($data)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $transaction = Yii::$app->db->beginTransaction();

        try {
            // Get source timetable
            $sourceTimetable = Yii::$app->db->createCommand("
                SELECT * FROM timetables 
                WHERE class_id = :class_id 
                AND section_id " . ($data['source_section_id'] ? "= :section_id" : "IS NULL") . "
                AND school_id = :school_id
                AND session_id = :session_id
            ")->bindValues([
                ':class_id' => $data['source_class_id'],
                ':section_id' => $data['source_section_id'] ?? null,
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ])->queryAll();

            if (empty($sourceTimetable)) {
                return [
                    'success' => false,
                    'message' => 'Source timetable is empty'
                ];
            }

            // Delete existing target timetable if overwrite is enabled
            if (isset($data['overwrite']) && $data['overwrite']) {
                Yii::$app->db->createCommand()->delete('timetables', [
                    'class_id' => $data['target_class_id'],
                    'section_id' => $data['target_section_id'] ?: null,
                    'school_id' => $this->school_id,
                    'session_id' => $this->session_id
                ])->execute();
            }

            // Copy entries
            $copiedCount = 0;
            foreach ($sourceTimetable as $entry) {
                $newEntry = [
                    'class_id' => $data['target_class_id'],
                    'section_id' => $data['target_section_id'] ?: null,
                    'subject_id' => $entry['subject_id'],
                    'teacher_id' => $entry['teacher_id'],
                    'time_period_id' => $entry['time_period_id'],
                    'day_of_week' => $entry['day_of_week'],
                    'room_number' => $entry['room_number'],
                    'notes' => $entry['notes'],
                    'school_id' => $this->school_id,
                    'session_id' => $this->session_id
                ];

                try {
                    Yii::$app->db->createCommand()->insert('timetables', $newEntry)->execute();
                    $copiedCount++;
                } catch (\Exception $e) {
                    // Skip if duplicate entry
                    continue;
                }
            }

            $transaction->commit();

            return [
                'success' => true,
                'message' => "Timetable copied successfully. {$copiedCount} entries copied."
            ];
        } catch (\Exception $e) {
            $transaction->rollBack();
            return [
                'success' => false,
                'message' => 'Failed to copy timetable: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Clear timetable entries ONLY (not periods - periods are global)
     */
    private function clearTimetable($data)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $transaction = Yii::$app->db->beginTransaction();

        try {
            $classId = $data['class_id'];
            $sectionId = !empty($data['section_id']) ? $data['section_id'] : null;

            if (empty($classId)) {
                throw new \Exception('Class ID is required');
            }

            // Build delete condition for timetable entries only
            $condition = [
                'class_id' => $classId,
                'school_id' => $this->school_id,
                'session_id' => $this->session_id
            ];

            if ($sectionId !== null) {
                $condition['section_id'] = $sectionId;
            }

            // Count timetable entries before deletion
            $countSql = "SELECT COUNT(*) FROM timetables WHERE class_id = :class_id AND school_id = :school_id AND session_id = :session_id";
            $countParams = [
                ':class_id' => $classId,
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ];

            if ($sectionId !== null) {
                $countSql .= " AND section_id = :section_id";
                $countParams[':section_id'] = $sectionId;
            }

            $deletedEntriesCount = Yii::$app->db->createCommand($countSql)->bindValues($countParams)->queryScalar();

            // Delete timetable entries only (NOT periods - periods are global)
            Yii::$app->db->createCommand()->delete('timetables', $condition)->execute();

            $transaction->commit();

            // Log activity
            $this->logActivity(
                'Cleared timetable entries for class ID: ' . $classId . ($sectionId ? ' (Section: ' . $sectionId . ')' : ''),
                'delete',
                $classId,
                [
                    'deleted_entries' => $deletedEntriesCount
                ]
            );

            return [
                'success' => true,
                'message' => 'Timetable cleared successfully. ' . $deletedEntriesCount . ' entry(ies) removed. (Time periods are kept as they are shared across all classes)'
            ];
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error("Failed to clear timetable: " . $e->getMessage(), __METHOD__);
            return [
                'success' => false,
                'message' => 'Failed to clear timetable: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Truncate all timetable data for the school
     */
    private function truncateAllTimetableData()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $transaction = Yii::$app->db->beginTransaction();

        try {
            $deletedCounts = [];

            // 1. Delete all timetable entries
            $deletedCounts['timetables'] = Yii::$app->db->createCommand()
                ->delete('timetables', [
                    'school_id' => $this->school_id,
                    'session_id' => $this->session_id
                ])->execute();

            // 2. Delete all time periods
            $deletedCounts['periods'] = Yii::$app->db->createCommand()
                ->delete('time_periods', [
                    'school_id' => $this->school_id,
                    'session_id' => $this->session_id
                ])->execute();

            // 3. Delete all timetable settings
            $deletedCounts['settings'] = Yii::$app->db->createCommand()
                ->delete('timetable_settings', [
                    'school_id' => $this->school_id,
                    'session_id' => $this->session_id
                ])->execute();

            $transaction->commit();

            // Log activity
            $this->logActivity(
                'Truncated all timetable data',
                'delete',
                null,
                [
                    'deleted_counts' => $deletedCounts,
                    'session_id' => $this->session_id
                ]
            );

            return [
                'success' => true,
                'message' => 'All timetable data truncated successfully',
                'details' => [
                    'timetables' => $deletedCounts['timetables'],
                    'periods' => $deletedCounts['periods'],
                    'settings' => $deletedCounts['settings']
                ]
            ];
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error("Failed to truncate timetable data: " . $e->getMessage(), __METHOD__);
            return [
                'success' => false,
                'message' => 'Failed to truncate timetable data: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get timetable settings for class/section
     */
    private function getTimetableSettings($classId = null, $sectionId = null)
    {
        try {
            // Build query to get most specific settings available
            // Priority: section-specific > class-specific > global
            $sql = "SELECT * FROM timetable_settings 
                    WHERE school_id = :school_id AND session_id = :session_id ";

            $params = [
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ];

            if ($sectionId) {
                $sql .= " AND class_id = :class_id AND section_id = :section_id";
                $params[':class_id'] = $classId;
                $params[':section_id'] = $sectionId;
            } elseif ($classId) {
                $sql .= " AND class_id = :class_id AND section_id IS NULL";
                $params[':class_id'] = $classId;
            } else {
                $sql .= " AND class_id IS NULL AND section_id IS NULL";
            }

            $sql .= " LIMIT 1";

            $settings = Yii::$app->db->createCommand($sql)->bindValues($params)->queryOne();

            // If no specific settings, get global defaults
            if (!$settings) {
                $settings = Yii::$app->db->createCommand(
                    "SELECT * FROM timetable_settings 
                     WHERE school_id = :school_id AND session_id = :session_id 
                     AND class_id IS NULL AND section_id IS NULL LIMIT 1"
                )->bindValues([
                    ':school_id' => $this->school_id,
                    ':session_id' => $this->session_id
                ])->queryOne();
            }

            // Return default values if no settings exist
            if (!$settings) {
                $settings = [
                    'days_per_week' => 6,                    // 6 days (Mon-Sat)
                    'school_start_time' => '08:30:00',       // 08:30 AM
                    'school_end_time' => '14:00:00',         // 02:00 PM
                    'period_duration' => 45,                 // 45 minutes
                    'assembly_time' => '08:15:00',           // 08:15 AM
                    'assembly_duration' => 15,                // 0 minutes (no assembly by default)
                    'lunch_break_time' => '12:30:00',        // 01:15 PM (13:15)
                    'lunch_break_duration' => 15,            // 15 minutes
                    'periods_before_lunch' => 5,             // 5 periods
                    'short_break_time' => '00:00:00',
                    'short_break_duration' => 0,
                    'periods_before_short_break' => 0
                ];
            }

            return ['success' => true, 'data' => $settings];
        } catch (\Exception $e) {
            Yii::error("Error fetching timetable settings: " . $e->getMessage(), __METHOD__);
            return ['success' => false, 'message' => 'Failed to load settings'];
        }
    }

    /**
     * Save timetable settings
     */
    private function saveTimetableSettings($data)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $transaction = Yii::$app->db->beginTransaction();

        try {
            // Validate required fields
            if (
                empty($data['days_per_week']) || empty($data['school_start_time']) ||
                empty($data['school_end_time']) || empty($data['period_duration'])
            ) {
                throw new \Exception('Please fill all required fields');
            }

            // Ensure proper format for time fields
            if (!empty($data['school_start_time']) && strlen($data['school_start_time']) == 5) {
                $data['school_start_time'] .= ':00';
            }
            if (!empty($data['school_end_time']) && strlen($data['school_end_time']) == 5) {
                $data['school_end_time'] .= ':00';
            }
            if (!empty($data['assembly_time']) && strlen($data['assembly_time']) == 5) {
                $data['assembly_time'] .= ':00';
            }
            if (!empty($data['lunch_break_time']) && strlen($data['lunch_break_time']) == 5) {
                $data['lunch_break_time'] .= ':00';
            }

            $settingsData = [
                'class_id' => !empty($data['class_id']) ? $data['class_id'] : null,
                'section_id' => !empty($data['section_id']) ? $data['section_id'] : null,
                'days_per_week' => (int)$data['days_per_week'],
                'school_start_time' => $data['school_start_time'],
                'school_end_time' => $data['school_end_time'],
                'period_duration' => (int)$data['period_duration'],
                'assembly_time' => $data['assembly_time'] ?: '07:45:00',
                'assembly_duration' => (int)($data['assembly_duration'] ?: 15),
                'lunch_break_time' => $data['lunch_break_time'] ?: '12:00:00',
                'lunch_break_duration' => (int)($data['lunch_break_duration'] ?: 45),
                'periods_before_lunch' => (int)($data['periods_before_lunch'] ?: 5),
                'short_break_time' => '00:00:00',
                'short_break_duration' => 0,
                'periods_before_short_break' => 0,
                'school_id' => $this->school_id,
                'session_id' => $this->session_id
            ];

            // Check if settings exist
            $sql = "SELECT id FROM timetable_settings 
                    WHERE school_id = :school_id AND session_id = :session_id ";

            $params = [
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ];

            if ($data['class_id']) {
                $sql .= " AND class_id = :class_id";
                $params[':class_id'] = $data['class_id'];
            } else {
                $sql .= " AND class_id IS NULL";
            }

            if ($data['section_id']) {
                $sql .= " AND section_id = :section_id";
                $params[':section_id'] = $data['section_id'];
            } else {
                $sql .= " AND section_id IS NULL";
            }

            $existing = Yii::$app->db->createCommand($sql)->bindValues($params)->queryScalar();

            if ($existing) {
                Yii::$app->db->createCommand()->update('timetable_settings', $settingsData, ['id' => $existing])->execute();
                $message = 'Settings updated successfully';
            } else {
                Yii::$app->db->createCommand()->insert('timetable_settings', $settingsData)->execute();
                $message = 'Settings saved successfully';
            }

            $transaction->commit();

            return ['success' => true, 'message' => $message];
        } catch (\Exception $e) {
            $transaction->rollBack();
            return ['success' => false, 'message' => 'Failed to save settings: ' . $e->getMessage()];
        }
    }

    /**
     * Generate timetable - Only creates GLOBAL time periods (not class-specific)
     */
    private function generateTimetable($data)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $transaction = Yii::$app->db->beginTransaction();

        try {
            // No need for class_id - we're creating global periods
            // Get settings (use global settings)
            $settingsResponse = $this->getTimetableSettings(null, null);
            if (!$settingsResponse['success']) {
                throw new \Exception('No settings found. Please configure settings first.');
            }
            $settings = $settingsResponse['data'];

            // Validate settings
            if (
                empty($settings['period_duration']) || empty($settings['school_start_time']) ||
                empty($settings['school_end_time']) || empty($settings['periods_before_lunch'])
            ) {
                throw new \Exception('Invalid settings. Please reconfigure settings.');
            }

            // Check if global periods already exist
            $existingPeriods = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM time_periods 
                 WHERE school_id = :school_id 
                 AND session_id = :session_id 
                 AND class_id IS NULL 
                 AND section_id IS NULL"
            )->bindValues([
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ])->queryScalar();

            if ($existingPeriods > 0) {
                return [
                    'success' => false,
                    'message' => "Global time periods already exist ({$existingPeriods} periods). Please delete them first if you want to regenerate."
                ];
            }

            // Generate GLOBAL time periods based on settings
            $periods = $this->generateTimePeriodsFromSettings($settings);

            if (empty($periods)) {
                throw new \Exception('Failed to generate time periods');
            }

            $transaction->commit();

            // Count periods by type
            $classPeriods = count(array_filter($periods, function ($p) {
                return $p['period_type'] === 'class';
            }));

            return [
                'success' => true,
                'message' => "Global time periods generated successfully! {$classPeriods} class periods created. These periods can now be used by all classes and sections.",
                'data' => [
                    'total_periods' => count($periods),
                    'class_periods' => $classPeriods
                ]
            ];
        } catch (\Exception $e) {
            $transaction->rollBack();
            return ['success' => false, 'message' => 'Failed to generate time periods: ' . $e->getMessage()];
        }
    }

    /**
     * Generate GLOBAL time periods from settings (used by all classes/sections)
     */
    private function generateTimePeriodsFromSettings($settings)
    {
        try {
            // NOTE: We do NOT delete existing periods here - check is done before calling this function

            $periods = [];
            $order = 1;

            // Start from school start time (or assembly time if assembly is configured)
            $assemblyDuration = (int)($settings['assembly_duration'] ?? 0);

            if ($assemblyDuration > 0) {
                $currentTime = $settings['assembly_time'];

                // Assembly Period
                Yii::$app->db->createCommand()->insert('time_periods', [
                    'period_name' => 'Assembly',
                    'start_time' => $currentTime,
                    'end_time' => $this->addMinutes($currentTime, $assemblyDuration),
                    'period_order' => $order++,
                    'period_type' => 'assembly',
                    'class_id' => null,      // GLOBAL PERIOD
                    'section_id' => null,    // GLOBAL PERIOD
                    'school_id' => $this->school_id,
                    'session_id' => $this->session_id
                ])->execute();

                $currentTime = $this->addMinutes($currentTime, $assemblyDuration);
            } else {
                // Start directly from school start time
                $currentTime = $settings['school_start_time'];
            }

            // Calculate number of periods
            $periodDuration = (int)$settings['period_duration'];
            $periodsBeforeLunch = (int)$settings['periods_before_lunch'];

            // Periods before lunch
            for ($i = 1; $i <= $periodsBeforeLunch; $i++) {
                Yii::$app->db->createCommand()->insert('time_periods', [
                    'period_name' => "Period $i",
                    'start_time' => $currentTime,
                    'end_time' => $this->addMinutes($currentTime, $periodDuration),
                    'period_order' => $order++,
                    'period_type' => 'class',
                    'class_id' => null,      // GLOBAL PERIOD
                    'section_id' => null,    // GLOBAL PERIOD
                    'school_id' => $this->school_id,
                    'session_id' => $this->session_id
                ])->execute();
                $currentTime = $this->addMinutes($currentTime, $periodDuration);
            }

            // Lunch break
            Yii::$app->db->createCommand()->insert('time_periods', [
                'period_name' => 'Lunch Break',
                'start_time' => $currentTime,
                'end_time' => $this->addMinutes($currentTime, $settings['lunch_break_duration']),
                'period_order' => $order++,
                'period_type' => 'lunch_break',
                'class_id' => null,      // GLOBAL PERIOD
                'section_id' => null,    // GLOBAL PERIOD
                'school_id' => $this->school_id,
                'session_id' => $this->session_id
            ])->execute();
            $currentTime = $this->addMinutes($currentTime, $settings['lunch_break_duration']);

            // Remaining periods until school end time
            $endTime = strtotime($settings['school_end_time']);
            $currentTimeStamp = strtotime($currentTime);
            $periodNum = $periodsBeforeLunch + 1;

            while ($currentTimeStamp + ($periodDuration * 60) <= $endTime) {
                Yii::$app->db->createCommand()->insert('time_periods', [
                    'period_name' => "Period $periodNum",
                    'start_time' => $currentTime,
                    'end_time' => $this->addMinutes($currentTime, $periodDuration),
                    'period_order' => $order++,
                    'period_type' => 'class',
                    'class_id' => null,      // GLOBAL PERIOD
                    'section_id' => null,    // GLOBAL PERIOD
                    'school_id' => $this->school_id,
                    'session_id' => $this->session_id
                ])->execute();
                $currentTime = $this->addMinutes($currentTime, $periodDuration);
                $currentTimeStamp = strtotime($currentTime);
                $periodNum++;
            }

            // Return generated GLOBAL periods
            $sql = "SELECT * FROM time_periods 
                    WHERE school_id = :school_id 
                    AND session_id = :session_id 
                    AND class_id IS NULL 
                    AND section_id IS NULL 
                    ORDER BY period_order ASC";

            return Yii::$app->db->createCommand($sql)->bindValues([
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ])->queryAll();
        } catch (\Exception $e) {
            Yii::error("Error generating time periods: " . $e->getMessage(), __METHOD__);
            return [];
        }
    }
    /**
     * Helper: Add minutes to time
     */
    private function addMinutes($time, $minutes)
    {
        return date('H:i:s', strtotime($time) + ($minutes * 60));
    }

    // ========================================
    // OVERALL TIMETABLE
    // ========================================

    /**
     * Overall Timetable - Shows all periods with complete information across all classes
     */
    public function actionOverallTimetable()
    {
        if (!$this->checkAcademicPermission(self::FEATURE_TIMETABLE, 'can_view')) {
            Yii::$app->session->setFlash('toast', 'You do not have permission to access timetable');
            return $this->redirect(['site/index']);
        }

        $permissions = Yii::$app->Component->CheckPermissions(self::MODULE_ACADEMIC, self::FEATURE_TIMETABLE)[0];

        // Handle AJAX request for overall data
        if (Yii::$app->request->isAjax && Yii::$app->request->get('action') == 'get_overall_timetable') {
            Yii::$app->response->format = Response::FORMAT_JSON;
            $periodId = Yii::$app->request->get('period_id');
            $dayOfWeek = Yii::$app->request->get('day_of_week');
            return $this->getOverallTimetableData($periodId, $dayOfWeek);
        }

        // Get all periods
        $periodsResponse = $this->getTimePeriods();
        $periods = $periodsResponse['success'] ? $periodsResponse['data'] : [];

        // Get session name
        $sessionName = Yii::$app->db->createCommand(
            "SELECT session_name FROM session WHERE session_id = :session_id"
        )->bindValue(':session_id', $this->session_id)->queryScalar();

        return $this->render('overall-timetable', [
            'can' => $permissions,
            'periods' => $periods,
            'sessionName' => $sessionName ?: 'Current Session',
            'schoolId' => $this->school_id,
            'sessionId' => $this->session_id
        ]);
    }

    /**
     * Get overall timetable data for all classes, sections, and periods
     */
    private function getOverallTimetableData($periodId = null, $dayOfWeek = null)
    {
        try {
            $sql = "
                SELECT 
                    tt.*,
                    c.class_name,
                    c.class_code,
                    s.section_name,
                    s.id as section_id,
                    sub.subject_name,
                    sub.subject_code,
                    CONCAT(t.first_name, ' ', t.last_name) as teacher_name,
                    t.email as teacher_email,
                    tp.period_name,
                    tp.start_time,
                    tp.end_time,
                    tp.period_order,
                    tp.period_type,
                    tp.id as period_id
                FROM timetables tt
                INNER JOIN classes c ON tt.class_id = c.id
                LEFT JOIN sections s ON tt.section_id = s.id
                INNER JOIN subjects sub ON tt.subject_id = sub.id
                INNER JOIN system_users t ON tt.teacher_id = t.id
                INNER JOIN time_periods tp ON tt.time_period_id = tp.id
                WHERE tt.school_id = :school_id
                AND tt.session_id = :session_id
            ";

            $params = [
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ];

            if ($periodId !== null && $periodId !== '') {
                $sql .= " AND tt.time_period_id = :period_id";
                $params[':period_id'] = $periodId;
            }

            if ($dayOfWeek !== null && $dayOfWeek !== '') {
                $sql .= " AND tt.day_of_week = :day_of_week";
                $params[':day_of_week'] = $dayOfWeek;
            }

            $sql .= " ORDER BY tp.period_order ASC, c.class_name ASC, s.section_name ASC";

            $assignments = Yii::$app->db->createCommand($sql)->bindValues($params)->queryAll();

            // Group by period
            $groupedData = [];
            foreach ($assignments as $assignment) {
                $periodId = $assignment['period_id'];
                $periodOrder = $assignment['period_order'];

                if (!isset($groupedData[$periodId])) {
                    $groupedData[$periodId] = [
                        'period_id' => $periodId,
                        'period_name' => $assignment['period_name'],
                        'period_order' => $assignment['period_order'],
                        'period_type' => $assignment['period_type'],
                        'start_time' => $assignment['start_time'],
                        'end_time' => $assignment['end_time'],
                        'assignments' => []
                    ];
                }

                $groupedData[$periodId]['assignments'][] = [
                    'id' => $assignment['id'],
                    'class_name' => $assignment['class_name'],
                    'class_code' => $assignment['class_code'],
                    'section_name' => $assignment['section_name'] ?: 'All Sections',
                    'subject_name' => $assignment['subject_name'],
                    'subject_code' => $assignment['subject_code'],
                    'teacher_name' => $assignment['teacher_name'],
                    'teacher_email' => $assignment['teacher_email'],
                    'room_number' => $assignment['room_number'],
                    'day_of_week' => $assignment['day_of_week']
                ];
            }

            // Sort by period order
            uasort($groupedData, function ($a, $b) {
                return $a['period_order'] - $b['period_order'];
            });

            return [
                'success' => true,
                'data' => [
                    'periods' => array_values($groupedData),
                    'total_assignments' => count($assignments),
                    'period_id' => $periodId,
                    'day_of_week' => $dayOfWeek
                ]
            ];
        } catch (\Exception $e) {
            Yii::error("Error fetching overall timetable: " . $e->getMessage(), __METHOD__);
            return [
                'success' => false,
                'message' => 'Failed to load overall timetable: ' . $e->getMessage()
            ];
        }
    }

    // ========================================
    // TODAY'S TIMETABLE
    // ========================================

    /**
     * Today's Timetable - Shows all classes' timetables for today
     */
    public function actionTodaysTimetable()
    {
        if (!$this->checkAcademicPermission(self::FEATURE_TIMETABLE, 'can_view')) {
            Yii::$app->session->setFlash('toast', 'You do not have permission to access timetable');
            return $this->redirect(['site/index']);
        }

        $permissions = Yii::$app->Component->CheckPermissions(self::MODULE_ACADEMIC, self::FEATURE_TIMETABLE)[0];

        // Get current day of week (1 = Monday, 7 = Sunday)
        $todayDayOfWeek = date('N'); // ISO-8601 numeric representation of day (1-7)

        // Handle AJAX request for today's data
        if (Yii::$app->request->isAjax && Yii::$app->request->get('action') == 'get_todays_timetable') {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return $this->getTodaysTimetableData($todayDayOfWeek);
        }

        // Handle AJAX request for checking drag conflicts
        if (Yii::$app->request->isAjax && Yii::$app->request->get('action') == 'check_drag_conflicts') {
            Yii::$app->response->format = Response::FORMAT_JSON;
            $sourceEntryId = Yii::$app->request->get('source_entry_id');
            $targetPeriodOrder = Yii::$app->request->get('target_period_order');
            return $this->checkDragConflicts($sourceEntryId, $targetPeriodOrder);
        }

        // Handle POST request for swapping periods
        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();

            if (isset($data['action']) && $data['action'] == 'swap_periods' && $permissions['can_edit'] == '1') {
                return $this->swapTimetablePeriods($data);
            }
        }

        // Get all periods
        $periodsResponse = $this->getTimePeriods();
        $periods = $periodsResponse['success'] ? $periodsResponse['data'] : [];

        // Get session name
        $sessionName = Yii::$app->db->createCommand(
            "SELECT session_name FROM session WHERE session_id = :session_id"
        )->bindValue(':session_id', $this->session_id)->queryScalar();

        // Get today's day name
        $dayNames = ['', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        $todayName = $dayNames[$todayDayOfWeek] ?? 'Today';

        return $this->render('todays-timetable', [
            'can' => $permissions,
            'periods' => $periods,
            'sessionName' => $sessionName ?: 'Current Session',
            'schoolId' => $this->school_id,
            'sessionId' => $this->session_id,
            'todayDayOfWeek' => $todayDayOfWeek,
            'todayName' => $todayName
        ]);
    }

    /**
     * Check conflicts when dragging a period to a target period
     */
    private function checkDragConflicts($sourceEntryId, $targetPeriodOrder)
    {
        try {
            // Get source entry details
            $sourceEntry = Yii::$app->db->createCommand(
                "SELECT tt.*, tp.period_order as source_period_order, tp.id as time_period_id
                 FROM timetables tt
                 INNER JOIN time_periods tp ON tt.time_period_id = tp.id
                 WHERE tt.id = :id AND tt.school_id = :school_id AND tt.session_id = :session_id"
            )->bindValues([
                ':id' => $sourceEntryId,
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ])->queryOne();

            if (!$sourceEntry) {
                return ['success' => false, 'message' => 'Source entry not found'];
            }

            // Get target period ID
            $targetPeriod = Yii::$app->db->createCommand(
                "SELECT id FROM time_periods 
                 WHERE period_order = :order AND school_id = :school_id AND session_id = :session_id
                 AND class_id IS NULL AND section_id IS NULL
                 LIMIT 1"
            )->bindValues([
                ':order' => $targetPeriodOrder,
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ])->queryOne();

            if (!$targetPeriod) {
                return ['success' => false, 'message' => 'Target period not found'];
            }

            // Check if target slot has an entry (for swapping)
            $targetEntry = Yii::$app->db->createCommand(
                "SELECT tt.*, tp.period_order as target_period_order
                 FROM timetables tt
                 INNER JOIN time_periods tp ON tt.time_period_id = tp.id
                 WHERE tt.day_of_week = :day_of_week
                 AND tt.time_period_id = :target_period_id
                 AND tt.class_id = :class_id
                 AND (tt.section_id = :section_id OR (tt.section_id IS NULL AND :section_id IS NULL))
                 AND tt.school_id = :school_id
                 AND tt.session_id = :session_id
                 LIMIT 1"
            )->bindValues([
                ':day_of_week' => $sourceEntry['day_of_week'],
                ':target_period_id' => $targetPeriod['id'],
                ':class_id' => $sourceEntry['class_id'],
                ':section_id' => $sourceEntry['section_id'],
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ])->queryOne();

            $conflicts = [];

            if ($targetEntry) {
                // SWAP SCENARIO: Check if swapping would cause conflicts

                // Check 1: Would source teacher conflict at target period?
                $sourceTeacherConflict = Yii::$app->db->createCommand(
                    "SELECT tt.*, c.class_name, s.section_name, sub.subject_name
                     FROM timetables tt
                     INNER JOIN classes c ON tt.class_id = c.id
                     LEFT JOIN sections s ON tt.section_id = s.id
                     INNER JOIN subjects sub ON tt.subject_id = sub.id
                     WHERE tt.teacher_id = :teacher_id
                     AND tt.day_of_week = :day_of_week
                     AND tt.time_period_id = :period_id
                     AND tt.id != :source_entry_id
                     AND tt.id != :target_entry_id
                     AND tt.school_id = :school_id
                     AND tt.session_id = :session_id
                     LIMIT 1"
                )->bindValues([
                    ':teacher_id' => $sourceEntry['teacher_id'],
                    ':day_of_week' => $sourceEntry['day_of_week'],
                    ':period_id' => $targetPeriod['id'],
                    ':source_entry_id' => $sourceEntryId,
                    ':target_entry_id' => $targetEntry['id'],
                    ':school_id' => $this->school_id,
                    ':session_id' => $this->session_id
                ])->queryOne();

                if ($sourceTeacherConflict) {
                    $conflicts[] = [
                        'type' => 'source_teacher',
                        'message' => "Source teacher would conflict at target period",
                        'details' => $sourceTeacherConflict
                    ];
                }

                // Check 2: Would target teacher conflict at source period?
                $targetTeacherConflict = Yii::$app->db->createCommand(
                    "SELECT tt.*, c.class_name, s.section_name, sub.subject_name
                     FROM timetables tt
                     INNER JOIN classes c ON tt.class_id = c.id
                     LEFT JOIN sections s ON tt.section_id = s.id
                     INNER JOIN subjects sub ON tt.subject_id = sub.id
                     WHERE tt.teacher_id = :teacher_id
                     AND tt.day_of_week = :day_of_week
                     AND tt.time_period_id = :period_id
                     AND tt.id != :source_entry_id
                     AND tt.id != :target_entry_id
                     AND tt.school_id = :school_id
                     AND tt.session_id = :session_id
                     LIMIT 1"
                )->bindValues([
                    ':teacher_id' => $targetEntry['teacher_id'],
                    ':day_of_week' => $sourceEntry['day_of_week'],
                    ':period_id' => $sourceEntry['time_period_id'],
                    ':source_entry_id' => $sourceEntryId,
                    ':target_entry_id' => $targetEntry['id'],
                    ':school_id' => $this->school_id,
                    ':session_id' => $this->session_id
                ])->queryOne();

                if ($targetTeacherConflict) {
                    $conflicts[] = [
                        'type' => 'target_teacher',
                        'message' => "Target teacher would conflict at source period",
                        'details' => $targetTeacherConflict
                    ];
                }
            } else {
                // MOVE SCENARIO: Check if moving would cause conflicts

                // Check: Would source teacher conflict at target period?
                $sourceTeacherConflict = Yii::$app->db->createCommand(
                    "SELECT tt.*, c.class_name, s.section_name, sub.subject_name
                     FROM timetables tt
                     INNER JOIN classes c ON tt.class_id = c.id
                     LEFT JOIN sections s ON tt.section_id = s.id
                     INNER JOIN subjects sub ON tt.subject_id = sub.id
                     WHERE tt.teacher_id = :teacher_id
                     AND tt.day_of_week = :day_of_week
                     AND tt.time_period_id = :period_id
                     AND tt.id != :source_entry_id
                     AND tt.school_id = :school_id
                     AND tt.session_id = :session_id
                     LIMIT 1"
                )->bindValues([
                    ':teacher_id' => $sourceEntry['teacher_id'],
                    ':day_of_week' => $sourceEntry['day_of_week'],
                    ':period_id' => $targetPeriod['id'],
                    ':source_entry_id' => $sourceEntryId,
                    ':school_id' => $this->school_id,
                    ':session_id' => $this->session_id
                ])->queryOne();

                if ($sourceTeacherConflict) {
                    $conflicts[] = [
                        'type' => 'source_teacher',
                        'message' => "Teacher would conflict at target period",
                        'details' => $sourceTeacherConflict
                    ];
                }
            }

            return [
                'success' => true,
                'has_conflicts' => count($conflicts) > 0,
                'conflicts' => $conflicts,
                'target_has_entry' => !empty($targetEntry)
            ];
        } catch (\Exception $e) {
            Yii::error("Error checking drag conflicts: " . $e->getMessage(), __METHOD__);
            return [
                'success' => false,
                'message' => 'Failed to check conflicts: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Swap or move timetable periods within same class-section
     */
    private function swapTimetablePeriods($data)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $transaction = Yii::$app->db->beginTransaction();

        try {
            $sourceEntryId = $data['source_entry_id'];
            $targetEntryId = $data['target_entry_id'] ?? null;
            $targetPeriodOrder = $data['target_period_order'];

            if (!$sourceEntryId || !$targetPeriodOrder) {
                throw new \Exception('Missing required parameters');
            }

            // Get source entry details
            $sourceEntry = Yii::$app->db->createCommand(
                "SELECT tt.*, tp.period_order, tp.id as time_period_id, tp.period_name
                FROM timetables tt
                INNER JOIN time_periods tp ON tt.time_period_id = tp.id
                WHERE tt.id = :id AND tt.school_id = :school_id"
            )->bindValues([
                ':id' => $sourceEntryId,
                ':school_id' => $this->school_id
            ])->queryOne();

            if (!$sourceEntry) {
                throw new \Exception('Source entry not found');
            }

            // Get target period ID
            $targetPeriod = Yii::$app->db->createCommand(
                "SELECT id, period_name FROM time_periods 
                 WHERE period_order = :order AND school_id = :school_id AND session_id = :session_id
                 AND class_id IS NULL AND section_id IS NULL
                 LIMIT 1"
            )->bindValues([
                ':order' => $targetPeriodOrder,
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ])->queryOne();

            if (!$targetPeriod) {
                throw new \Exception('Target period not found');
            }

            if ($targetEntryId) {
                // SWAP: Two entries exist - swap their periods
                $targetEntry = Yii::$app->db->createCommand(
                    "SELECT tt.*, tp.period_order, tp.id as original_period_id, tp.period_name as target_period_name
                     FROM timetables tt
                     INNER JOIN time_periods tp ON tt.time_period_id = tp.id
                     WHERE tt.id = :id AND tt.school_id = :school_id"
                )->bindValues([
                    ':id' => $targetEntryId,
                    ':school_id' => $this->school_id
                ])->queryOne();

                if (!$targetEntry) {
                    throw new \Exception('Target entry not found');
                }

                // Validate that both entries are in the same class, section, and day
                if (
                    $sourceEntry['class_id'] != $targetEntry['class_id'] ||
                    $sourceEntry['section_id'] != $targetEntry['section_id'] ||
                    $sourceEntry['day_of_week'] != $targetEntry['day_of_week']
                ) {
                    throw new \Exception('Can only swap periods within the same class, section, and day');
                }

                // Check if there are any OTHER entries (beyond the two we're swapping) at the target periods
                // We need to exclude BOTH source and target from the check
                $conflictCheck = Yii::$app->db->createCommand(
                    "SELECT COUNT(*) FROM timetables 
                     WHERE school_id = :school_id 
                     AND session_id = :session_id
                     AND class_id = :class_id
                     AND (section_id = :section_id OR (section_id IS NULL AND :section_id IS NULL))
                     AND day_of_week = :day_of_week
                     AND id NOT IN (:source_id, :target_id)
                     AND (
                        time_period_id = :source_period_id
                        OR time_period_id = :target_period_id
                     )"
                )->bindValues([
                    ':school_id' => $this->school_id,
                    ':session_id' => $this->session_id,
                    ':class_id' => $sourceEntry['class_id'],
                    ':section_id' => $sourceEntry['section_id'],
                    ':day_of_week' => $sourceEntry['day_of_week'],
                    ':source_period_id' => $sourceEntry['time_period_id'],
                    ':target_period_id' => $targetEntry['original_period_id'],
                    ':source_id' => $sourceEntryId,
                    ':target_id' => $targetEntryId
                ])->queryScalar();

                if ($conflictCheck > 0) {
                    // Get details of the conflicting entry for better error message
                    $conflictDetails = Yii::$app->db->createCommand(
                        "SELECT tt.id, sub.subject_name, CONCAT(u.first_name, ' ', u.last_name) as teacher_name, tp.period_name
                         FROM timetables tt
                         INNER JOIN subjects sub ON tt.subject_id = sub.id
                         INNER JOIN system_users u ON tt.teacher_id = u.id
                         INNER JOIN time_periods tp ON tt.time_period_id = tp.id
                         WHERE tt.school_id = :school_id 
                         AND tt.session_id = :session_id
                         AND tt.class_id = :class_id
                         AND (tt.section_id = :section_id OR (tt.section_id IS NULL AND :section_id IS NULL))
                         AND tt.day_of_week = :day_of_week
                         AND tt.id NOT IN (:source_id, :target_id)
                         AND (
                             tt.time_period_id = :source_period_id
                             OR tt.time_period_id = :target_period_id
                         )
                         LIMIT 1"
                    )->bindValues([
                        ':school_id' => $this->school_id,
                        ':session_id' => $this->session_id,
                        ':class_id' => $sourceEntry['class_id'],
                        ':section_id' => $sourceEntry['section_id'],
                        ':day_of_week' => $sourceEntry['day_of_week'],
                        ':source_period_id' => $sourceEntry['time_period_id'],
                        ':target_period_id' => $targetEntry['original_period_id'],
                        ':source_id' => $sourceEntryId,
                        ':target_id' => $targetEntryId
                    ])->queryOne();

                    $errorMsg = 'Cannot swap: A third entry already exists at one of the periods';
                    if ($conflictDetails) {
                        $errorMsg .= " - {$conflictDetails['subject_name']} ({$conflictDetails['teacher_name']}) is at {$conflictDetails['period_name']}. You have duplicate entries in your database.";
                    }
                    throw new \Exception($errorMsg);
                }

                // To avoid unique constraint violation during swap, use a 3-step process with temporary period
                // Step 1: Find an existing period that's NOT used by this class/section/day (as temporary holder)
                $tempPeriod = Yii::$app->db->createCommand(
                    "SELECT tp.id 
                     FROM time_periods tp
                     WHERE tp.school_id = :school_id 
                     AND tp.session_id = :session_id
                     AND tp.id NOT IN (:source_period_id, :target_period_id)
                     AND NOT EXISTS (
                         SELECT 1 
                         FROM timetables tt
                         WHERE tt.school_id = :school_id 
                         AND tt.session_id = :session_id
                         AND tt.class_id = :class_id
                         AND (tt.section_id = :section_id OR (tt.section_id IS NULL AND :section_id IS NULL))
                         AND tt.day_of_week = :day_of_week
                         AND tt.time_period_id = tp.id
                     )
                     ORDER BY tp.period_order DESC
                     LIMIT 1"
                )->bindValues([
                    ':school_id' => $this->school_id,
                    ':session_id' => $this->session_id,
                    ':class_id' => $sourceEntry['class_id'],
                    ':section_id' => $sourceEntry['section_id'],
                    ':day_of_week' => $sourceEntry['day_of_week'],
                    ':source_period_id' => $sourceEntry['time_period_id'],
                    ':target_period_id' => $targetEntry['original_period_id']
                ])->queryScalar();

                if (!$tempPeriod) {
                    throw new \Exception('Cannot swap: All periods are occupied for this class/section/day. Please free up at least one period slot first.');
                }

                // Step 2: Move source entry to temporary period (frees up source's period)
                Yii::$app->db->createCommand()->update('timetables', [
                    'time_period_id' => $tempPeriod
                ], ['id' => $sourceEntryId])->execute();

                // Step 3: Move target entry to source's original period (now safe)
                Yii::$app->db->createCommand()->update('timetables', [
                    'time_period_id' => $sourceEntry['time_period_id']
                ], ['id' => $targetEntryId])->execute();

                // Step 4: Move source entry from temp to target's original period
                Yii::$app->db->createCommand()->update('timetables', [
                    'time_period_id' => $targetEntry['original_period_id']
                ], ['id' => $sourceEntryId])->execute();

                $message = "Periods swapped successfully! {$sourceEntry['period_name']} ↔ {$targetEntry['target_period_name']}";
                $action_type = 'swap';
            } else {
                // MOVE: Target is empty - check if really empty before moving
                $existingAtTarget = Yii::$app->db->createCommand(
                    "SELECT COUNT(*) FROM timetables 
                     WHERE school_id = :school_id 
                     AND session_id = :session_id
                     AND class_id = :class_id
                     AND (section_id = :section_id OR (section_id IS NULL AND :section_id IS NULL))
                     AND day_of_week = :day_of_week
                     AND time_period_id = :target_period_id
                     AND id != :source_id"
                )->bindValues([
                    ':school_id' => $this->school_id,
                    ':session_id' => $this->session_id,
                    ':class_id' => $sourceEntry['class_id'],
                    ':section_id' => $sourceEntry['section_id'],
                    ':day_of_week' => $sourceEntry['day_of_week'],
                    ':target_period_id' => $targetPeriod['id'],
                    ':source_id' => $sourceEntryId
                ])->queryScalar();

                if ($existingAtTarget > 0) {
                    throw new \Exception('Cannot move: Target period slot is already occupied by another entry');
                }

                // Safe to move
                Yii::$app->db->createCommand()->update('timetables', [
                    'time_period_id' => $targetPeriod['id']
                ], ['id' => $sourceEntryId])->execute();

                $message = "Period moved successfully to {$targetPeriod['period_name']}";
                $action_type = 'move';
            }

            $transaction->commit();

            // Log activity
            $this->logActivity(
                ucfirst($action_type) . ' timetable period',
                'update',
                $sourceEntryId,
                [
                    'action' => $action_type,
                    'source_entry_id' => $sourceEntryId,
                    'target_entry_id' => $targetEntryId,
                    'target_period_order' => $targetPeriodOrder
                ]
            );

            return [
                'success' => true,
                'message' => $message
            ];
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error("Failed to swap periods: " . $e->getMessage(), __METHOD__);
            return [
                'success' => false,
                'message' => 'Failed to update periods: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get today's timetable data for all classes and sections
     */
    private function getTodaysTimetableData($dayOfWeek)
    {
        try {
            // Get all timetable entries for today
            $sql = "
                SELECT 
                    tt.*,
                    c.class_name,
                    c.class_code,
                    s.section_name,
                    s.id as section_id,
                    sub.subject_name,
                    sub.subject_code,
                    CONCAT(t.first_name, ' ', t.last_name) as teacher_name,
                    t.email as teacher_email,
                    tp.period_name,
                    tp.start_time,
                    tp.end_time,
                    tp.period_order
                FROM timetables tt
                INNER JOIN classes c ON tt.class_id = c.id
                LEFT JOIN sections s ON tt.section_id = s.id
                INNER JOIN subjects sub ON tt.subject_id = sub.id
                INNER JOIN system_users t ON tt.teacher_id = t.id
                INNER JOIN time_periods tp ON tt.time_period_id = tp.id
                WHERE tt.day_of_week = :day_of_week
                AND tt.school_id = :school_id
                AND tt.session_id = :session_id
                ORDER BY c.class_name ASC, s.section_name ASC, tp.period_order ASC
            ";

            $assignments = Yii::$app->db->createCommand($sql)->bindValues([
                ':day_of_week' => $dayOfWeek,
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ])->queryAll();

            // Group by class and section
            $groupedData = [];
            foreach ($assignments as $assignment) {
                $classId = $assignment['class_id'];
                $sectionId = $assignment['section_id'] ?: 'no_section';
                $sectionName = $assignment['section_name'] ?: 'All Sections';

                if (!isset($groupedData[$classId])) {
                    $groupedData[$classId] = [
                        'class_id' => $classId,
                        'class_name' => $assignment['class_name'],
                        'class_code' => $assignment['class_code'],
                        'sections' => []
                    ];
                }

                if (!isset($groupedData[$classId]['sections'][$sectionId])) {
                    $groupedData[$classId]['sections'][$sectionId] = [
                        'section_id' => $assignment['section_id'],
                        'section_name' => $sectionName,
                        'assignments' => []
                    ];
                }

                $groupedData[$classId]['sections'][$sectionId]['assignments'][] = [
                    'id' => $assignment['id'],
                    'period_name' => $assignment['period_name'],
                    'period_order' => $assignment['period_order'],
                    'start_time' => $assignment['start_time'],
                    'end_time' => $assignment['end_time'],
                    'subject_name' => $assignment['subject_name'],
                    'subject_code' => $assignment['subject_code'],
                    'teacher_name' => $assignment['teacher_name'],
                    'teacher_email' => $assignment['teacher_email'],
                    'room_number' => $assignment['room_number'],
                    'notes' => $assignment['notes']
                ];
            }

            return [
                'success' => true,
                'data' => [
                    'grouped_data' => array_values($groupedData),
                    'total_assignments' => count($assignments),
                    'day_of_week' => $dayOfWeek
                ]
            ];
        } catch (\Exception $e) {
            Yii::error("Error fetching today's timetable: " . $e->getMessage(), __METHOD__);
            return [
                'success' => false,
                'message' => 'Failed to load today\'s timetable: ' . $e->getMessage()
            ];
        }
    }

    // ========================================
    // PERIOD WISE REPORT
    // ========================================

    /**
     * Period Wise Report - Shows how a specific period is utilized across all classes
     */
    public function actionPeriodWiseReport()
    {
        if (!$this->checkAcademicPermission(self::FEATURE_TIMETABLE, 'can_view')) {
            Yii::$app->session->setFlash('toast', 'You do not have permission to access timetable reports');
            return $this->redirect(['site/index']);
        }

        $permissions = Yii::$app->Component->CheckPermissions(self::MODULE_ACADEMIC, self::FEATURE_TIMETABLE)[0];

        // Handle AJAX request for period data
        if (Yii::$app->request->isAjax && Yii::$app->request->get('action') == 'get_period_report') {
            Yii::$app->response->format = Response::FORMAT_JSON;
            $periodId = Yii::$app->request->get('period_id');
            $dayOfWeek = Yii::$app->request->get('day_of_week');

            if (!$periodId) {
                return ['success' => false, 'message' => 'Period ID is required'];
            }

            return $this->getPeriodWiseReportData($periodId, $dayOfWeek);
        }

        // Get all periods
        $periodsResponse = $this->getTimePeriods();
        $periods = $periodsResponse['success'] ? $periodsResponse['data'] : [];

        // Get all classes
        $classes = Yii::$app->Component->Classes();

        // Get session name
        $sessionName = Yii::$app->db->createCommand(
            "SELECT session_name FROM session WHERE session_id = :session_id"
        )->bindValue(':session_id', $this->session_id)->queryScalar();

        return $this->render('period-wise-report', [
            'can' => $permissions,
            'periods' => $periods,
            'classes' => $classes,
            'sessionName' => $sessionName ?: 'Current Session',
            'schoolId' => $this->school_id,
            'sessionId' => $this->session_id
        ]);
    }

    /**
     * Get period-wise report data for all classes and sections
     */
    private function getPeriodWiseReportData($periodId, $dayOfWeek = null)
    {
        try {
            // Get period details
            $period = Yii::$app->db->createCommand(
                "SELECT * FROM time_periods WHERE id = :id AND school_id = :school_id"
            )->bindValues([
                ':id' => $periodId,
                ':school_id' => $this->school_id
            ])->queryOne();

            if (!$period) {
                return ['success' => false, 'message' => 'Period not found'];
            }

            // Build query based on whether day filter is applied
            $sql = "
                SELECT 
                    tt.*,
                    c.class_name,
                    c.class_code,
                    s.section_name,
                    s.id as section_id,
                    sub.subject_name,
                    sub.subject_code,
                    CONCAT(t.first_name, ' ', t.last_name) as teacher_name,
                    t.email as teacher_email,
                    tt.day_of_week
                FROM timetables tt
                INNER JOIN classes c ON tt.class_id = c.id
                LEFT JOIN sections s ON tt.section_id = s.id
                INNER JOIN subjects sub ON tt.subject_id = sub.id
                INNER JOIN system_users t ON tt.teacher_id = t.id
                WHERE tt.time_period_id = :period_id
                AND tt.school_id = :school_id
                AND tt.session_id = :session_id
            ";

            $params = [
                ':period_id' => $periodId,
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ];

            if ($dayOfWeek !== null && $dayOfWeek !== '') {
                $sql .= " AND tt.day_of_week = :day_of_week";
                $params[':day_of_week'] = $dayOfWeek;
            }

            $sql .= " ORDER BY c.class_name ASC, s.section_name ASC, tt.day_of_week ASC";

            $assignments = Yii::$app->db->createCommand($sql)->bindValues($params)->queryAll();

            // Group by class and section
            $groupedData = [];
            foreach ($assignments as $assignment) {
                $classId = $assignment['class_id'];
                $sectionId = $assignment['section_id'] ?: 'no_section';
                $sectionName = $assignment['section_name'] ?: 'All Sections';

                if (!isset($groupedData[$classId])) {
                    $groupedData[$classId] = [
                        'class_id' => $classId,
                        'class_name' => $assignment['class_name'],
                        'class_code' => $assignment['class_code'],
                        'sections' => []
                    ];
                }

                if (!isset($groupedData[$classId]['sections'][$sectionId])) {
                    $groupedData[$classId]['sections'][$sectionId] = [
                        'section_id' => $assignment['section_id'],
                        'section_name' => $sectionName,
                        'assignments' => []
                    ];
                }

                $groupedData[$classId]['sections'][$sectionId]['assignments'][] = [
                    'id' => $assignment['id'],
                    'day_of_week' => $assignment['day_of_week'],
                    'subject_name' => $assignment['subject_name'],
                    'subject_code' => $assignment['subject_code'],
                    'teacher_name' => $assignment['teacher_name'],
                    'teacher_email' => $assignment['teacher_email'],
                    'room_number' => $assignment['room_number'],
                    'notes' => $assignment['notes']
                ];
            }

            return [
                'success' => true,
                'data' => [
                    'period' => $period,
                    'grouped_data' => array_values($groupedData),
                    'total_assignments' => count($assignments)
                ]
            ];
        } catch (\Exception $e) {
            Yii::error("Error fetching period-wise report: " . $e->getMessage(), __METHOD__);
            return [
                'success' => false,
                'message' => 'Failed to load period report: ' . $e->getMessage()
            ];
        }
    }

    // ========================================
    // CLASS DETAILS VIEW
    // ========================================

    /**
     * Class Details - Comprehensive view of class information, students, subjects, timetable
     * POST only - Accepts class_id and optional section_id via POST to avoid URL exposure
     */
    public function actionClassDetails()
    {
        if (!$this->checkAcademicPermission(self::FEATURE_TEACHERS_TIMETABLE, 'can_view')) {
            Yii::$app->session->setFlash('toast', 'You do not have permission to view class details');
            return $this->redirect(['site/index']);
        }

        $permissions = Yii::$app->Component->CheckPermissions(self::MODULE_ACADEMIC, self::FEATURE_TEACHERS_TIMETABLE)[0];

        // Only accept POST requests for security
        if (!Yii::$app->request->isPost) {
            Yii::$app->session->setFlash('error', 'Invalid request method. Please use the timetable interface.');
            return $this->redirect(['academic/dashboard']);
        }

        // Get class and section from POST request
        $classId = Yii::$app->request->post('class_id');
        $sectionId = Yii::$app->request->post('section_id');

        // Get timetable context (period, subject, teacher info) if provided
        $timetableContext = [
            'entry_id' => Yii::$app->request->post('entry_id'),
            'subject' => Yii::$app->request->post('context_subject'),
            'teacher' => Yii::$app->request->post('context_teacher'),
            'period' => Yii::$app->request->post('context_period'),
            'start_time' => Yii::$app->request->post('context_start_time'),
            'end_time' => Yii::$app->request->post('context_end_time'),
            'day' => Yii::$app->request->post('context_day')
        ];

        if (!$classId || empty($classId)) {
            Yii::$app->session->setFlash('error', 'Class ID is required');
            return $this->redirect(['academic/dashboard']);
        }

        // Validate class belongs to this school
        $classExists = Yii::$app->db->createCommand(
            "SELECT id FROM classes WHERE id = :class_id AND school_id = :school_id"
        )->bindValues([
            ':class_id' => $classId,
            ':school_id' => $this->school_id
        ])->queryScalar();

        if (!$classExists) {
            Yii::$app->session->setFlash('error', 'Class not found or access denied');
            return $this->redirect(['academic/dashboard']);
        }

        // Validate section if provided
        if ($sectionId && !empty($sectionId)) {
            $sectionExists = Yii::$app->db->createCommand(
                "SELECT id FROM sections WHERE id = :section_id AND school_id = :school_id"
            )->bindValues([
                ':section_id' => $sectionId,
                ':school_id' => $this->school_id
            ])->queryScalar();

            if (!$sectionExists) {
                Yii::$app->session->setFlash('error', 'Section not found or access denied');
                return $this->redirect(['academic/dashboard']);
            }
        }

        // Handle AJAX actions
        if (Yii::$app->request->isPost && Yii::$app->request->post('action')) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            $action = Yii::$app->request->post('action');

            switch ($action) {
                case 'get_class_notes':
                    return $this->getClassNotes($classId, $sectionId);

                case 'upload_class_note':
                    if ($permissions['can_add'] != '1') {
                        return ['success' => false, 'message' => 'Permission denied'];
                    }
                    return $this->uploadClassNote($classId, $sectionId);

                case 'delete_class_note':
                    if ($permissions['can_delete'] != '1') {
                        return ['success' => false, 'message' => 'Permission denied'];
                    }
                    return $this->deleteClassNote(Yii::$app->request->post('note_id'));

                case 'get_video_lectures':
                    return $this->getVideoLectures($classId, $sectionId);

                case 'add_video_lecture':
                    if ($permissions['can_add'] != '1') {
                        return ['success' => false, 'message' => 'Permission denied'];
                    }
                    return $this->addVideoLecture($classId, $sectionId);

                case 'delete_video':
                    if ($permissions['can_delete'] != '1') {
                        return ['success' => false, 'message' => 'Permission denied'];
                    }
                    return $this->deleteVideoLecture(Yii::$app->request->post('video_id'));

                case 'get_weekly_attendance':
                    $weekStart = Yii::$app->request->post('week_start');
                    return $this->getWeeklyAttendance($classId, $sectionId, $weekStart);

                case 'mark_attendance':
                    if ($permissions['can_add'] != '1' && $permissions['can_edit'] != '1') {
                        return ['success' => false, 'message' => 'Permission denied'];
                    }
                    return $this->markAttendance();

                case 'mark_bulk_attendance':
                    if ($permissions['can_add'] != '1' && $permissions['can_edit'] != '1') {
                        return ['success' => false, 'message' => 'Permission denied'];
                    }
                    return $this->markBulkAttendance();

                default:
                    return ['success' => false, 'message' => 'Invalid action'];
            }
        }

        // Get class details
        $classDetails = $this->getClassDetailsData($classId, $sectionId);

        if (!$classDetails) {
            Yii::$app->session->setFlash('error', 'Class not found');
            return $this->redirect(['academic/dashboard']);
        }

        // Log viewing class details with timetable context
        $logDescription = 'Viewed class details for "' . $classDetails['class_name'] . '"' .
            ($sectionId && isset($classDetails['section_details']) ? ' - Section ' . $classDetails['section_details']['section_name'] : '');

        if (!empty($timetableContext['subject'])) {
            $logDescription .= ' | From timetable: ' . $timetableContext['subject'] .
                ' (' . $timetableContext['period'] . ' - ' .
                substr($timetableContext['start_time'], 0, 5) . '-' .
                substr($timetableContext['end_time'], 0, 5) . ')';
        }

        $this->logActivity(
            $logDescription,
            'view',
            $classId,
            array_merge([
                'class_id' => $classId,
                'section_id' => $sectionId,
                'student_count' => $classDetails['student_count'],
                'timetable_count' => $classDetails['timetable_count']
            ], !empty($timetableContext['subject']) ? [
                'timetable_context' => [
                    'entry_id' => $timetableContext['entry_id'],
                    'subject' => $timetableContext['subject'],
                    'teacher' => $timetableContext['teacher'],
                    'period' => $timetableContext['period'],
                    'time' => substr($timetableContext['start_time'], 0, 5) . '-' . substr($timetableContext['end_time'], 0, 5),
                    'day' => $timetableContext['day']
                ]
            ] : [])
        );

        // Get students in this class/section
        $students = $this->getClassStudents($classId, $sectionId);

        // Get subjects for this class
        $subjects = $this->getClassSubjects($classId, $sectionId);

        // Get timetable for this class/section
        $timetable = $this->getClassTimetableDetails($classId, $sectionId);

        // Get teachers for this class
        $teachers = $this->getClassTeachers($classId, $sectionId);

        // Get session name
        $sessionName = Yii::$app->db->createCommand(
            "SELECT session_name FROM session WHERE session_id = :session_id"
        )->bindValue(':session_id', $this->session_id)->queryScalar();

        return $this->render('class-details', [
            'can' => $permissions,
            'classDetails' => $classDetails,
            'students' => $students,
            'subjects' => $subjects,
            'timetable' => $timetable,
            'teachers' => $teachers,
            'sessionName' => $sessionName ?: 'Current Session',
            'schoolId' => $this->school_id,
            'sessionId' => $this->session_id,
            'timetableContext' => $timetableContext
        ]);
    }

    /**
     * Get class details data
     */
    private function getClassDetailsData($classId, $sectionId = null)
    {
        try {
            $classData = Yii::$app->db->createCommand("
                SELECT 
                    c.*,
                    COUNT(DISTINCT s.student_id) as student_count,
                    COUNT(DISTINCT tt.id) as timetable_count
                FROM classes c
                LEFT JOIN students s ON c.id = s.class_id AND s.disable_id IS NULL 
                    AND s.session_id = :session_id
                    " . ($sectionId ? "AND s.section_id = :section_id" : "") . "
                LEFT JOIN timetables tt ON c.id = tt.class_id AND tt.session_id = :session_id
                    " . ($sectionId ? "AND tt.section_id = :section_id" : "") . "
                WHERE c.id = :class_id AND c.school_id = :school_id
                GROUP BY c.id
            ")->bindValues(array_merge(
                [
                    ':class_id' => $classId,
                    ':school_id' => $this->school_id,
                    ':session_id' => $this->session_id
                ],
                $sectionId ? [':section_id' => $sectionId] : []
            ))->queryOne();

            if ($classData && $sectionId) {
                // Get section details
                $sectionData = Yii::$app->db->createCommand("
                    SELECT * FROM sections WHERE id = :section_id AND school_id = :school_id
                ")->bindValues([
                    ':section_id' => $sectionId,
                    ':school_id' => $this->school_id
                ])->queryOne();

                $classData['section_details'] = $sectionData;
            }

            return $classData;
        } catch (\Exception $e) {
            Yii::error("Error fetching class details: " . $e->getMessage(), __METHOD__);
            return null;
        }
    }

    /**
     * Get students in a class/section
     */
    private function getClassStudents($classId, $sectionId = null)
    {
        try {
            $sql = "
                SELECT 
                    s.*,
                    CONCAT(s.first_name, ' ', s.last_name) as full_name
                FROM students s
                WHERE s.class_id = :class_id
                AND s.school_id = :school_id
                AND s.session_id = :session_id
                AND s.disable_id IS NULL
            ";

            $params = [
                ':class_id' => $classId,
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ];

            if ($sectionId) {
                $sql .= " AND s.section_id = :section_id";
                $params[':section_id'] = $sectionId;
            }

            $sql .= " ORDER BY s.roll_no ASC, s.first_name ASC, s.last_name ASC";

            return Yii::$app->db->createCommand($sql)->bindValues($params)->queryAll();
        } catch (\Exception $e) {
            Yii::error("Error fetching class students: " . $e->getMessage(), __METHOD__);
            return [];
        }
    }

    /**
     * Get subjects for a class (from timetables)
     */
    private function getClassSubjects($classId, $sectionId = null)
    {
        try {
            $sql = "
                SELECT DISTINCT
                    sub.id,
                    sub.subject_name,
                    sub.subject_code,
                    sub.description,
                    COUNT(DISTINCT tt.id) as period_count,
                    GROUP_CONCAT(DISTINCT CONCAT(su.first_name, ' ', su.last_name) SEPARATOR ', ') as teachers
                FROM timetables tt
                INNER JOIN subjects sub ON tt.subject_id = sub.id
                LEFT JOIN system_users su ON tt.teacher_id = su.id
                WHERE tt.class_id = :class_id
                AND tt.school_id = :school_id
                AND tt.session_id = :session_id
            ";

            $params = [
                ':class_id' => $classId,
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ];

            if ($sectionId) {
                $sql .= " AND (tt.section_id = :section_id OR tt.section_id IS NULL)";
                $params[':section_id'] = $sectionId;
            }

            $sql .= " GROUP BY sub.id ORDER BY sub.subject_name ASC";

            return Yii::$app->db->createCommand($sql)->bindValues($params)->queryAll();
        } catch (\Exception $e) {
            Yii::error("Error fetching class subjects: " . $e->getMessage(), __METHOD__);
            return [];
        }
    }

    /**
     * Get complete timetable for a class/section
     */
    private function getClassTimetableDetails($classId, $sectionId = null)
    {
        try {
            $sql = "
                SELECT 
                    tt.*,
                    tp.period_name,
                    tp.start_time,
                    tp.end_time,
                    tp.period_order,
                    sub.subject_name,
                    sub.subject_code,
                    CONCAT(t.first_name, ' ', t.last_name) as teacher_name
                FROM timetables tt
                INNER JOIN time_periods tp ON tt.time_period_id = tp.id
                INNER JOIN subjects sub ON tt.subject_id = sub.id
                INNER JOIN system_users t ON tt.teacher_id = t.id
                WHERE tt.class_id = :class_id
                AND tt.school_id = :school_id
                AND tt.session_id = :session_id
            ";

            $params = [
                ':class_id' => $classId,
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ];

            if ($sectionId) {
                $sql .= " AND (tt.section_id = :section_id OR tt.section_id IS NULL)";
                $params[':section_id'] = $sectionId;
            }

            $sql .= " ORDER BY tt.day_of_week ASC, tp.period_order ASC";

            return Yii::$app->db->createCommand($sql)->bindValues($params)->queryAll();
        } catch (\Exception $e) {
            Yii::error("Error fetching class timetable: " . $e->getMessage(), __METHOD__);
            return [];
        }
    }

    /**
     * Get teachers for a class
     */
    private function getClassTeachers($classId, $sectionId = null)
    {
        try {
            $sql = "
                SELECT DISTINCT
                    su.id,
                    CONCAT(su.first_name, ' ', su.last_name) as teacher_name,
                    su.email,
                    su.phone,
                    COUNT(DISTINCT tt.id) as period_count,
                    GROUP_CONCAT(DISTINCT sub.subject_name SEPARATOR ', ') as subjects_teaching
                FROM timetables tt
                INNER JOIN system_users su ON tt.teacher_id = su.id
                LEFT JOIN subjects sub ON tt.subject_id = sub.id
                WHERE tt.class_id = :class_id
                AND tt.school_id = :school_id
                AND tt.session_id = :session_id
            ";

            $params = [
                ':class_id' => $classId,
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ];

            if ($sectionId) {
                $sql .= " AND (tt.section_id = :section_id OR tt.section_id IS NULL)";
                $params[':section_id'] = $sectionId;
            }

            $sql .= " GROUP BY su.id ORDER BY su.first_name ASC, su.last_name ASC";

            return Yii::$app->db->createCommand($sql)->bindValues($params)->queryAll();
        } catch (\Exception $e) {
            Yii::error("Error fetching class teachers: " . $e->getMessage(), __METHOD__);
            return [];
        }
    }

    // ========================================
    // MAGIC TIMETABLE GENERATION
    // ========================================

    /**
     * Get class teacher for a specific class-section
     */
    private function getClassTeacherForSection($classId, $sectionId)
    {
        try {
            $teacher = Yii::$app->db->createCommand("
                SELECT 
                    ct.teacher_ids,
                    CONCAT(su.first_name, ' ', su.last_name) as teacher_name,
                    su.id as teacher_id,
                    su.email as teacher_email
                FROM class_teachers ct
                LEFT JOIN system_users su ON su.id = CAST(SUBSTRING_INDEX(ct.teacher_ids, ',', 1) AS UNSIGNED)
                WHERE ct.class_id = :class_id 
                AND ct.section_id = :section_id
                AND ct.school_id = :school_id
                AND ct.session_id = :session_id
                LIMIT 1
            ")->bindValues([
                ':class_id' => $classId,
                ':section_id' => $sectionId,
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ])->queryOne();

            return $teacher ?: null;
        } catch (\Exception $e) {
            Yii::error("Error fetching class teacher: " . $e->getMessage(), __METHOD__);
            return null;
        }
    }

    /**
     * Generate Magic Timetable Preview - Creates timetable structure for all classes and sections
     */
    private function generateMagicTimetablePreview()
    {
        try {
            // Get all classes with their assigned sections
            $classes = $this->getClassesWithDetails();

            // Get all time periods (use first class's periods as template)
            $periods = Yii::$app->db->createCommand("
                SELECT DISTINCT tp.*
                FROM time_periods tp
                WHERE tp.school_id = :school_id
                AND tp.session_id = :session_id
                AND tp.period_type = 'class'
                ORDER BY tp.period_order ASC
            ")->bindValues([
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ])->queryAll();

            if (empty($periods)) {
                return [
                    'success' => false,
                    'message' => 'No time periods found. Please configure time periods first.'
                ];
            }

            // Get all class teachers
            $classTeachers = Yii::$app->db->createCommand("
                SELECT 
                    ct.class_id,
                    ct.section_id,
                    ct.teacher_ids,
                    CONCAT(su.first_name, ' ', su.last_name) as teacher_name,
                    su.id as teacher_id,
                    su.email as teacher_email,
                    c.class_name,
                    s.section_name
                FROM class_teachers ct
                LEFT JOIN classes c ON ct.class_id = c.id
                LEFT JOIN sections s ON ct.section_id = s.id
                LEFT JOIN system_users su ON su.id = CAST(SUBSTRING_INDEX(ct.teacher_ids, ',', 1) AS UNSIGNED)
                WHERE ct.school_id = :school_id
                AND ct.session_id = :session_id
            ")->bindValues([
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ])->queryAll();

            // Build class teacher lookup
            $teacherLookup = [];
            foreach ($classTeachers as $ct) {
                $key = $ct['class_id'] . '_' . $ct['section_id'];
                $teacherLookup[$key] = $ct;
            }

            // Get all subjects and their assigned teachers
            $subjects = $this->getSubjectsWithDetails();

            // Build timetable structure
            $daysOfWeek = [
                1 => 'Monday',
                2 => 'Tuesday',
                3 => 'Wednesday',
                4 => 'Thursday',
                5 => 'Friday',
                6 => 'Saturday',
                7 => 'Sunday'
            ];

            $timetable = [];
            $classSectionList = [];

            // Build class-section list
            foreach ($classes as $class) {
                if (isset($class['assigned_sections']) && !empty($class['assigned_sections'])) {
                    foreach ($class['assigned_sections'] as $section) {
                        $classSectionList[] = [
                            'class_id' => $class['id'],
                            'class_name' => $class['class_name'],
                            'section_id' => $section['id'],
                            'section_name' => $section['section_name'],
                            'key' => $class['id'] . '_' . $section['id']
                        ];
                    }
                }
            }

            // Initialize timetable structure
            foreach ($classSectionList as $cs) {
                $classSectionKey = $cs['key'];
                $timetable[$classSectionKey] = [
                    'class_id' => $cs['class_id'],
                    'class_name' => $cs['class_name'],
                    'section_id' => $cs['section_id'],
                    'section_name' => $cs['section_name'],
                    'slots' => []
                ];

                foreach ($daysOfWeek as $dayNum => $dayName) {
                    foreach ($periods as $period) {
                        $slotKey = $dayNum . '_' . $period['id'];

                        // First period always by class teacher
                        $slotData = [
                            'day_of_week' => $dayNum,
                            'day_name' => $dayName,
                            'period_id' => $period['id'],
                            'period_name' => $period['period_name'],
                            'start_time' => $period['start_time'],
                            'end_time' => $period['end_time'],
                            'teacher_id' => null,
                            'teacher_name' => null,
                            'teacher_email' => null,
                            'subject_id' => null,
                            'subject_name' => null,
                            'room_number' => null,
                            'notes' => null,
                            'is_class_teacher' => false
                        ];

                        // If first period (period_order = 1 or lowest order), assign class teacher
                        $firstPeriodOrder = min(array_column($periods, 'period_order'));
                        if ($period['period_order'] == $firstPeriodOrder) {
                            $teacherKey = $cs['class_id'] . '_' . $cs['section_id'];
                            if (isset($teacherLookup[$teacherKey])) {
                                $slotData['teacher_id'] = $teacherLookup[$teacherKey]['teacher_id'];
                                $slotData['teacher_name'] = $teacherLookup[$teacherKey]['teacher_name'];
                                $slotData['teacher_email'] = $teacherLookup[$teacherKey]['teacher_email'];
                                $slotData['is_class_teacher'] = true;
                                $slotData['notes'] = 'Class Teacher Period';
                            }
                        }

                        $timetable[$classSectionKey]['slots'][$slotKey] = $slotData;
                    }
                }
            }

            // Auto-assign teachers to remaining periods (avoiding conflicts)
            $this->autoAssignTeachersToSlots($timetable, $periods, $subjects, $daysOfWeek, $teacherLookup);


            return [
                'success' => true,
                'data' => [
                    'timetable' => $timetable,
                    'periods' => $periods,
                    'days' => $daysOfWeek,
                    'classes' => array_values($classSectionList),
                    'subjects' => $subjects
                ]
            ];
        } catch (\Exception $e) {
            Yii::error("Error generating magic timetable: " . $e->getMessage(), __METHOD__);
            return [
                'success' => false,
                'message' => 'Failed to generate timetable: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Auto-assign teachers to slots (avoiding conflicts)
     */
    private function autoAssignTeachersToSlots(&$timetable, $periods, $subjects, $daysOfWeek, $teacherLookup)
    {
        // Build a simple conflict tracker: [day_period => [teacher_id => true]]
        $teacherBusy = [];

        // First, mark all first-period class teachers as busy
        $firstPeriodOrder = min(array_column($periods, 'period_order'));
        $firstPeriod = null;
        foreach ($periods as $p) {
            if ($p['period_order'] == $firstPeriodOrder) {
                $firstPeriod = $p;
                break;
            }
        }

        if ($firstPeriod) {
            foreach ($daysOfWeek as $dayNum => $dayName) {
                $slotKey = $dayNum . '_' . $firstPeriod['id'];
                $teacherBusy[$slotKey] = [];

                foreach ($timetable as $csKey => $csData) {
                    $slot = $csData['slots'][$slotKey] ?? null;
                    if ($slot && $slot['teacher_id']) {
                        $teacherBusy[$slotKey][$slot['teacher_id']] = true;
                    }
                }
            }
        }

        // Get all available teachers from all subjects
        $allTeachers = [];
        foreach ($subjects as $subject) {
            if (isset($subject['assigned_teachers']) && !empty($subject['assigned_teachers'])) {
                foreach ($subject['assigned_teachers'] as $teacher) {
                    $teacherId = $teacher['teacher_id'];
                    if (!isset($allTeachers[$teacherId])) {
                        $allTeachers[$teacherId] = [
                            'teacher_id' => $teacherId,
                            'teacher_name' => $teacher['teacher_name'],
                            'teacher_email' => $teacher['email'] ?? '',
                            'subjects' => []
                        ];
                    }
                    $allTeachers[$teacherId]['subjects'][] = [
                        'subject_id' => $subject['id'],
                        'subject_name' => $subject['subject_name']
                    ];
                }
            }
        }

        $teachersList = array_values($allTeachers);
        $teacherCount = count($teachersList);

        if ($teacherCount == 0) {
            return; // No teachers to assign
        }

        // Auto-assign to non-first periods
        $teacherIndex = 0;
        foreach ($daysOfWeek as $dayNum => $dayName) {
            foreach ($periods as $period) {
                // Skip first period (already assigned to class teachers)
                if ($period['period_order'] == $firstPeriodOrder) {
                    continue;
                }

                $slotKey = $dayNum . '_' . $period['id'];
                if (!isset($teacherBusy[$slotKey])) {
                    $teacherBusy[$slotKey] = [];
                }

                // Assign teachers to each class-section
                foreach ($timetable as $csKey => &$csData) {
                    $slot = &$csData['slots'][$slotKey];

                    // Skip if already assigned
                    if ($slot['teacher_id']) {
                        $teacherBusy[$slotKey][$slot['teacher_id']] = true;
                        continue;
                    }

                    // Find an available teacher (not busy in this slot)
                    $assigned = false;
                    $attempts = 0;
                    while (!$assigned && $attempts < $teacherCount) {
                        $teacher = $teachersList[$teacherIndex % $teacherCount];
                        $teacherId = $teacher['teacher_id'];

                        // Check if teacher is not busy in this slot
                        if (!isset($teacherBusy[$slotKey][$teacherId])) {
                            // Assign this teacher
                            $slot['teacher_id'] = $teacherId;
                            $slot['teacher_name'] = $teacher['teacher_name'];
                            $slot['teacher_email'] = $teacher['teacher_email'];

                            // Assign first subject they teach
                            if (!empty($teacher['subjects'])) {
                                $subj = $teacher['subjects'][0];
                                $slot['subject_id'] = $subj['subject_id'];
                                $slot['subject_name'] = $subj['subject_name'];
                            }

                            $slot['notes'] = 'Auto-Assigned';

                            // Mark teacher as busy for this slot
                            $teacherBusy[$slotKey][$teacherId] = true;
                            $assigned = true;
                        }

                        $teacherIndex++;
                        $attempts++;
                    }
                }
            }
        }
    }

    /**
     * Save Magic Timetable to database
     */
    private function saveMagicTimetable($data)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $transaction = Yii::$app->db->beginTransaction();

        try {
            $timetableData = json_decode($data['timetable_data'], true);

            if (empty($timetableData)) {
                throw new \Exception('No timetable data provided');
            }

            $savedCount = 0;
            $updatedCount = 0;
            $errors = [];

            foreach ($timetableData as $classSectionKey => $csData) {
                $classId = $csData['class_id'];
                $sectionId = $csData['section_id'];

                foreach ($csData['slots'] as $slotKey => $slot) {
                    // Skip empty slots
                    if (empty($slot['teacher_id']) || empty($slot['subject_id'])) {
                        continue;
                    }

                    // Check for conflicts
                    $conflict = Yii::$app->db->createCommand("
                        SELECT COUNT(*) FROM timetables 
                        WHERE teacher_id = :teacher_id 
                        AND day_of_week = :day_of_week 
                        AND time_period_id = :period_id
                        AND school_id = :school_id
                        AND session_id = :session_id
                        AND id != COALESCE(:exclude_id, 0)
                    ")->bindValues([
                        ':teacher_id' => $slot['teacher_id'],
                        ':day_of_week' => $slot['day_of_week'],
                        ':period_id' => $slot['period_id'],
                        ':school_id' => $this->school_id,
                        ':session_id' => $this->session_id,
                        ':exclude_id' => $slot['entry_id'] ?? 0
                    ])->queryScalar();

                    if ($conflict > 0) {
                        $errors[] = "Conflict detected for {$slot['teacher_name']} on {$slot['day_name']} - {$slot['period_name']}";
                        continue;
                    }

                    $entryData = [
                        'class_id' => (int)$classId,
                        'section_id' => (int)$sectionId,
                        'subject_id' => (int)$slot['subject_id'],
                        'teacher_id' => (int)$slot['teacher_id'],
                        'time_period_id' => (int)$slot['period_id'],
                        'day_of_week' => (int)$slot['day_of_week'],
                        'room_number' => !empty($slot['room_number']) ? $slot['room_number'] : null,
                        'notes' => !empty($slot['notes']) ? $slot['notes'] : null,
                        'is_generated' => 1,
                        'school_id' => $this->school_id,
                        'session_id' => $this->session_id
                    ];

                    // Check if entry exists
                    $existing = Yii::$app->db->createCommand("
                        SELECT id FROM timetables
                        WHERE class_id = :class_id
                        AND section_id = :section_id
                        AND day_of_week = :day_of_week
                        AND time_period_id = :period_id
                        AND school_id = :school_id
                        AND session_id = :session_id
                        LIMIT 1
                    ")->bindValues([
                        ':class_id' => $classId,
                        ':section_id' => $sectionId,
                        ':day_of_week' => $slot['day_of_week'],
                        ':period_id' => $slot['period_id'],
                        ':school_id' => $this->school_id,
                        ':session_id' => $this->session_id
                    ])->queryScalar();

                    if ($existing) {
                        // Update existing
                        Yii::$app->db->createCommand()->update('timetables', $entryData, [
                            'id' => $existing
                        ])->execute();
                        $updatedCount++;
                    } else {
                        // Insert new
                        Yii::$app->db->createCommand()->insert('timetables', $entryData)->execute();
                        $savedCount++;
                    }
                }
            }

            $transaction->commit();

            // Log activity
            $this->logActivity(
                'Generated Magic Timetable: ' . $savedCount . ' new entries, ' . $updatedCount . ' updated',
                'create',
                null,
                [
                    'saved' => $savedCount,
                    'updated' => $updatedCount,
                    'errors' => count($errors)
                ]
            );

            $message = "Timetable saved successfully! {$savedCount} new entries, {$updatedCount} updated.";
            if (!empty($errors)) {
                $message .= " " . count($errors) . " conflicts skipped.";
            }

            return [
                'success' => true,
                'message' => $message,
                'details' => [
                    'saved' => $savedCount,
                    'updated' => $updatedCount,
                    'errors' => $errors
                ]
            ];
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error("Failed to save magic timetable: " . $e->getMessage(), __METHOD__);
            return [
                'success' => false,
                'message' => 'Failed to save timetable: ' . $e->getMessage()
            ];
        }
    }

    // ========================================
    // TEACHERS TIMETABLE
    // ========================================

    /**
     * Teachers Timetable - Display timetable teacher-wise
     */
    public function actionTeacherstimetable()
    {
        if (!$this->checkAcademicPermission(self::FEATURE_TEACHERS_TIMETABLE, 'can_view')) {
            Yii::$app->session->setFlash('toast', 'You do not have permission to access teacher timetables');
            return $this->redirect(['site/index']);
        }

        $permissions = Yii::$app->Component->CheckPermissions(self::MODULE_ACADEMIC, self::FEATURE_TEACHERS_TIMETABLE)[0];

        // Handle AJAX request for loading teacher timetable data
        if (Yii::$app->request->isPost && Yii::$app->request->post('ajax_load') == '1') {
            Yii::$app->response->format = Response::FORMAT_JSON;

            $teacherId = Yii::$app->request->post('get_teacher_timetable');

            if (!$teacherId) {
                return [
                    'success' => false,
                    'message' => 'Teacher ID is required'
                ];
            }

            // Get teacher timetable data
            $timetableResponse = $this->getTeacherTimetableData($teacherId);

            if ($timetableResponse['success']) {
                // Get all periods
                $periodsResponse = $this->getTimePeriods();
                $periods = $periodsResponse['success'] ? $periodsResponse['data'] : [];

                return [
                    'success' => true,
                    'teacher' => $timetableResponse['teacher'],
                    'data' => $timetableResponse['data'],
                    'stats' => $timetableResponse['stats'],
                    'periods' => $periods
                ];
            } else {
                return $timetableResponse;
            }
        }

        // Get current logged-in user info
        $currentUserId = Yii::$app->session->get('user_array')['id'] ?? null;
        $currentUserRole = Yii::$app->session->get('user_array')['role_id'] ?? null;

        // Determine if current user is a teacher
        $isTeacher = ($currentUserRole == 3);
        $selectedTeacherId = null;

        // If user is a teacher, auto-select their ID
        if ($isTeacher) {
            $selectedTeacherId = $currentUserId;
        }

        // Get all teachers who have timetable entries
        $teachersWithTimetable = $this->getTeachersWithTimetable();

        // Get session name
        $sessionName = Yii::$app->db->createCommand(
            "SELECT session_name FROM session WHERE session_id = :session_id"
        )->bindValue(':session_id', $this->session_id)->queryScalar();

        return $this->render('teacherstimetable', [
            'can' => $permissions,
            'teachersWithTimetable' => $teachersWithTimetable,
            'selectedTeacherId' => $selectedTeacherId,
            'isCurrentUserTeacher' => $isTeacher,
            'sessionName' => $sessionName ?: 'Current Session',
            'schoolId' => $this->school_id,
            'sessionId' => $this->session_id
        ]);
    }

    /**
     * Get teachers who have timetable entries
     */
    private function getTeachersWithTimetable()
    {
        try {
            return Yii::$app->db->createCommand("
                SELECT DISTINCT
                    su.id as teacher_id,
                    CONCAT(su.first_name, ' ', su.last_name) as teacher_name,
                    su.email,
                    su.phone,
                    COUNT(DISTINCT tt.id) as total_periods,
                    COUNT(DISTINCT tt.class_id) as classes_count,
                    COUNT(DISTINCT tt.subject_id) as subjects_count
                FROM system_users su
                INNER JOIN timetables tt ON su.id = tt.teacher_id
                WHERE tt.school_id = :school_id
                AND tt.session_id = :session_id
                AND su.role_id = 3
                GROUP BY su.id
                ORDER BY su.first_name ASC, su.last_name ASC
            ")->bindValues([
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ])->queryAll();
        } catch (\Exception $e) {
            Yii::error("Error fetching teachers with timetable: " . $e->getMessage(), __METHOD__);
            return [];
        }
    }

    /**
     * Get complete timetable data for a specific teacher
     */
    private function getTeacherTimetableData($teacherId)
    {
        try {
            // Get teacher info
            $teacher = Yii::$app->db->createCommand("
                SELECT 
                    id,
                    CONCAT(first_name, ' ', last_name) as teacher_name,
                    first_name,
                    last_name,
                    email,
                    phone
                FROM system_users
                WHERE id = :teacher_id 
                AND role_id = 3
                AND school_id = :school_id
            ")->bindValues([
                ':teacher_id' => $teacherId,
                ':school_id' => $this->school_id
            ])->queryOne();

            if (!$teacher) {
                return ['success' => false, 'message' => 'Teacher not found'];
            }

            // Get all timetable entries for this teacher
            $timetableEntries = Yii::$app->db->createCommand("
                SELECT 
                    tt.*,
                    c.class_name,
                    s.section_name,
                    sub.subject_name,
                    sub.subject_code,
                    tp.period_name,
                    tp.start_time,
                    tp.end_time,
                    tp.period_order,
                    tp.period_type
                FROM timetables tt
                INNER JOIN classes c ON tt.class_id = c.id
                LEFT JOIN sections s ON tt.section_id = s.id
                INNER JOIN subjects sub ON tt.subject_id = sub.id
                INNER JOIN time_periods tp ON tt.time_period_id = tp.id
                WHERE tt.teacher_id = :teacher_id
                AND tt.school_id = :school_id
                AND tt.session_id = :session_id
                ORDER BY tt.day_of_week ASC, tp.period_order ASC
            ")->bindValues([
                ':teacher_id' => $teacherId,
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ])->queryAll();

            // Calculate statistics
            $stats = [
                'total_periods' => count($timetableEntries),
                'classes_count' => count(array_unique(array_column($timetableEntries, 'class_id'))),
                'subjects_count' => count(array_unique(array_column($timetableEntries, 'subject_id'))),
                'periods_per_day' => []
            ];

            // Count periods per day
            for ($day = 1; $day <= 7; $day++) {
                $dayEntries = array_filter($timetableEntries, function ($entry) use ($day) {
                    return $entry['day_of_week'] == $day;
                });
                $stats['periods_per_day'][$day] = count($dayEntries);
            }

            return [
                'success' => true,
                'teacher' => $teacher,
                'data' => $timetableEntries,
                'stats' => $stats
            ];
        } catch (\Exception $e) {
            Yii::error("Error fetching teacher timetable: " . $e->getMessage(), __METHOD__);
            return [
                'success' => false,
                'message' => 'Failed to load teacher timetable: ' . $e->getMessage()
            ];
        }
    }

    // ========================================
    // ATTENDANCE MANAGEMENT
    // ========================================

    /**
     * Get weekly attendance for a class/section
     */
    private function getWeeklyAttendance($classId, $sectionId = null, $weekStartDate = null)
    {
        try {
            // Ensure attendance table exists
            $this->ensureAttendanceTableExists();

            // Default to current week if no date provided
            if (!$weekStartDate) {
                $weekStartDate = date('Y-m-d', strtotime('monday this week'));
            }

            // Calculate week end date (6 days after start, assuming Mon-Sat)
            $weekEndDate = date('Y-m-d', strtotime($weekStartDate . ' +6 days'));

            // Get all students in this class/section
            $students = $this->getClassStudents($classId, $sectionId);

            // Get attendance records for this week
            $sql = "
                SELECT 
                    a.*,
                    CONCAT(s.first_name, ' ', s.last_name) as student_name,
                    CONCAT(m.first_name, ' ', m.last_name) as marked_by_name,
                    tp.period_name,
                    tp.start_time,
                    tp.end_time
                FROM attendance a
                INNER JOIN students s ON a.student_id = s.student_id
                LEFT JOIN system_users m ON a.marked_by = m.id
                LEFT JOIN time_periods tp ON a.period_id = tp.id
                WHERE a.class_id = :class_id
                AND a.school_id = :school_id
                AND a.session_id = :session_id
                AND a.attendance_date BETWEEN :start_date AND :end_date
            ";

            $params = [
                ':class_id' => $classId,
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id,
                ':start_date' => $weekStartDate,
                ':end_date' => $weekEndDate
            ];

            if ($sectionId) {
                $sql .= " AND (a.section_id = :section_id OR a.section_id IS NULL)";
                $params[':section_id'] = $sectionId;
            }

            $sql .= " ORDER BY a.attendance_date ASC, tp.period_order ASC";

            $attendanceRecords = Yii::$app->db->createCommand($sql)->bindValues($params)->queryAll();

            // Build attendance matrix (can have multiple entries per student per day if period-based)
            $attendanceMatrix = [];
            foreach ($attendanceRecords as $record) {
                $key = $record['student_id'] . '_' . $record['attendance_date'];

                // If period_id exists, create a detailed matrix
                if ($record['period_id']) {
                    if (!isset($attendanceMatrix[$key])) {
                        $attendanceMatrix[$key] = [];
                    }
                    $attendanceMatrix[$key][] = $record;
                } else {
                    // Daily attendance (no period)
                    $attendanceMatrix[$key] = $record;
                }
            }

            // Build week dates array
            $weekDates = [];
            for ($i = 0; $i < 7; $i++) {
                $weekDates[] = date('Y-m-d', strtotime($weekStartDate . " +{$i} days"));
            }

            return [
                'success' => true,
                'students' => $students,
                'attendance_matrix' => $attendanceMatrix,
                'week_dates' => $weekDates,
                'week_start' => $weekStartDate,
                'week_end' => $weekEndDate
            ];
        } catch (\Exception $e) {
            Yii::error("Error fetching weekly attendance: " . $e->getMessage(), __METHOD__);
            return ['success' => false, 'message' => 'Failed to load attendance'];
        }
    }

    /**
     * Mark or update attendance
     */
    private function markAttendance()
    {
        $transaction = Yii::$app->db->beginTransaction();

        try {
            // Ensure attendance table exists
            $this->ensureAttendanceTableExists();

            $studentId = Yii::$app->request->post('student_id');
            $classId = Yii::$app->request->post('class_id');
            $sectionId = Yii::$app->request->post('section_id');
            $periodId = Yii::$app->request->post('period_id'); // NEW: Period ID
            $attendanceDate = Yii::$app->request->post('attendance_date');
            $status = Yii::$app->request->post('status', 'present');
            $remarks = Yii::$app->request->post('remarks');

            if (!$studentId || !$classId || !$attendanceDate) {
                throw new \Exception('Student ID, Class ID, and Date are required');
            }

            // Validate status
            $validStatuses = ['present', 'absent', 'late', 'excused'];
            if (!in_array($status, $validStatuses)) {
                throw new \Exception('Invalid status');
            }

            // Check if attendance already exists for this student, date, and period
            $checkSql = "SELECT id FROM attendance 
                 WHERE student_id = :student_id 
                 AND attendance_date = :date
                 AND school_id = :school_id 
                 AND session_id = :session_id";

            $checkParams = [
                ':student_id' => $studentId,
                ':date' => $attendanceDate,
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ];

            // Add period condition to check
            if ($periodId) {
                $checkSql .= " AND period_id = :period_id";
                $checkParams[':period_id'] = $periodId;
            } else {
                $checkSql .= " AND period_id IS NULL";
            }

            $existingId = Yii::$app->db->createCommand($checkSql)->bindValues($checkParams)->queryScalar();

            $attendanceData = [
                'student_id' => $studentId,
                'class_id' => $classId,
                'section_id' => $sectionId,
                'period_id' => $periodId, // NEW: Store period ID
                'attendance_date' => $attendanceDate,
                'status' => $status,
                'remarks' => $remarks,
                'marked_by' => $this->user_id,
                'school_id' => $this->school_id,
                'session_id' => $this->session_id
            ];

            if ($existingId) {
                // Update existing record
                unset($attendanceData['created_at']);
                Yii::$app->db->createCommand()->update('attendance', $attendanceData, [
                    'id' => $existingId
                ])->execute();
                $message = 'Attendance updated successfully';
                $action = 'update';
            } else {
                // Insert new record
                Yii::$app->db->createCommand()->insert('attendance', $attendanceData)->execute();
                $existingId = Yii::$app->db->getLastInsertID();
                $message = 'Attendance marked successfully';
                $action = 'create';
            }

            $transaction->commit();

            // Get student name and period name for logging
            $studentName = Yii::$app->db->createCommand(
                "SELECT CONCAT(first_name, ' ', last_name) FROM students WHERE student_id = :id"
            )->bindValue(':id', $studentId)->queryScalar();

            $periodName = '';
            if ($periodId) {
                $periodName = Yii::$app->db->createCommand(
                    "SELECT period_name FROM time_periods WHERE id = :id"
                )->bindValue(':id', $periodId)->queryScalar();
            }

            // Enhanced logging with period info
            $logDescription = ($action === 'update' ? 'Updated' : 'Marked') . ' attendance for student "' . $studentName . '" on ' . $attendanceDate;
            if ($periodName) {
                $logDescription .= ' during ' . $periodName;
            }
            $logDescription .= ' as ' . strtoupper($status);

            $this->logActivity(
                $logDescription,
                $action,
                $existingId,
                [
                    'student_id' => $studentId,
                    'student_name' => $studentName,
                    'class_id' => $classId,
                    'section_id' => $sectionId,
                    'period_id' => $periodId,
                    'period_name' => $periodName,
                    'date' => $attendanceDate,
                    'status' => $status,
                    'remarks' => $remarks
                ]
            );

            return [
                'success' => true,
                'message' => $message
            ];
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error("Failed to mark attendance: " . $e->getMessage(), __METHOD__);
            return [
                'success' => false,
                'message' => 'Failed to mark attendance: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Mark bulk attendance (for entire class on a date)
     */
    private function markBulkAttendance()
    {
        $transaction = Yii::$app->db->beginTransaction();

        try {
            // Ensure attendance table exists
            $this->ensureAttendanceTableExists();

            $classId = Yii::$app->request->post('class_id');
            $sectionId = Yii::$app->request->post('section_id');
            $periodId = Yii::$app->request->post('period_id'); // NEW: Period ID
            $attendanceDate = Yii::$app->request->post('attendance_date');
            $attendanceData = Yii::$app->request->post('attendance'); // Array of student_id => status

            if (!$classId || !$attendanceDate || !is_array($attendanceData)) {
                throw new \Exception('Invalid data');
            }

            $markedCount = 0;
            $updatedCount = 0;

            foreach ($attendanceData as $studentId => $status) {
                // Validate status
                $validStatuses = ['present', 'absent', 'late', 'excused'];
                if (!in_array($status, $validStatuses)) {
                    continue;
                }

                // Check if exists for this student, date, and period
                $checkSql = "SELECT id FROM attendance 
                     WHERE student_id = :student_id 
                     AND attendance_date = :date
                     AND school_id = :school_id 
                     AND session_id = :session_id";

                $checkParams = [
                    ':student_id' => $studentId,
                    ':date' => $attendanceDate,
                    ':school_id' => $this->school_id,
                    ':session_id' => $this->session_id
                ];

                // Add period condition
                if ($periodId) {
                    $checkSql .= " AND period_id = :period_id";
                    $checkParams[':period_id'] = $periodId;
                } else {
                    $checkSql .= " AND period_id IS NULL";
                }

                $existingId = Yii::$app->db->createCommand($checkSql)->bindValues($checkParams)->queryScalar();

                $data = [
                    'student_id' => $studentId,
                    'class_id' => $classId,
                    'section_id' => $sectionId,
                    'period_id' => $periodId, // NEW: Store period ID
                    'attendance_date' => $attendanceDate,
                    'status' => $status,
                    'marked_by' => $this->user_id,
                    'school_id' => $this->school_id,
                    'session_id' => $this->session_id
                ];

                if ($existingId) {
                    Yii::$app->db->createCommand()->update('attendance', $data, ['id' => $existingId])->execute();
                    $updatedCount++;
                } else {
                    Yii::$app->db->createCommand()->insert('attendance', $data)->execute();
                    $markedCount++;
                }
            }

            $transaction->commit();

            // Get class name and period name for logging
            $className = Yii::$app->db->createCommand(
                "SELECT class_name FROM classes WHERE id = :id"
            )->bindValue(':id', $classId)->queryScalar();

            $periodName = '';
            if ($periodId) {
                $periodName = Yii::$app->db->createCommand(
                    "SELECT period_name FROM time_periods WHERE id = :id"
                )->bindValue(':id', $periodId)->queryScalar();
            }

            // Enhanced logging with period info
            $logDescription = 'Bulk attendance marked for class "' . $className . '" on ' . $attendanceDate;
            if ($periodName) {
                $logDescription .= ' during ' . $periodName;
            }
            $logDescription .= ' (' . $markedCount . ' new, ' . $updatedCount . ' updated)';

            $this->logActivity(
                $logDescription,
                'create',
                null,
                [
                    'class_id' => $classId,
                    'section_id' => $sectionId,
                    'period_id' => $periodId,
                    'period_name' => $periodName,
                    'date' => $attendanceDate,
                    'total_marked' => $markedCount + $updatedCount,
                    'new_records' => $markedCount,
                    'updated_records' => $updatedCount
                ]
            );

            return [
                'success' => true,
                'message' => "Attendance saved! {$markedCount} new records, {$updatedCount} updated."
            ];
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error("Failed to mark bulk attendance: " . $e->getMessage(), __METHOD__);
            return [
                'success' => false,
                'message' => 'Failed to save attendance: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get attendance statistics for a student
     */
    private function getStudentAttendanceStats($studentId, $startDate = null, $endDate = null)
    {
        try {
            if (!$startDate) {
                $startDate = date('Y-m-01'); // First day of current month
            }
            if (!$endDate) {
                $endDate = date('Y-m-t'); // Last day of current month
            }

            $stats = Yii::$app->db->createCommand("
                SELECT 
                    COUNT(*) as total_days,
                    SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present_days,
                    SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) as absent_days,
                    SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) as late_days,
                    SUM(CASE WHEN status = 'excused' THEN 1 ELSE 0 END) as excused_days,
                    ROUND((SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) / COUNT(*)) * 100, 2) as attendance_percentage
                FROM attendance
                WHERE student_id = :student_id
                AND school_id = :school_id
                AND session_id = :session_id
                AND attendance_date BETWEEN :start_date AND :end_date
            ")->bindValues([
                ':student_id' => $studentId,
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id,
                ':start_date' => $startDate,
                ':end_date' => $endDate
            ])->queryOne();

            return ['success' => true, 'data' => $stats ?: []];
        } catch (\Exception $e) {
            Yii::error("Error fetching attendance stats: " . $e->getMessage(), __METHOD__);
            return ['success' => false, 'message' => 'Failed to load stats'];
        }
    }

    /**
     * Ensure attendance table exists with period_id support
     */
    private function ensureAttendanceTableExists()
    {
        try {
            $tableExists = Yii::$app->db->createCommand("SHOW TABLES LIKE 'attendance'")->queryOne();

            if (!$tableExists) {
                Yii::$app->db->createCommand("
                    CREATE TABLE IF NOT EXISTS `attendance` (
                        `id` INT(11) NOT NULL AUTO_INCREMENT,
                        `student_id` INT(11) NOT NULL,
                        `class_id` INT(11) NOT NULL,
                        `section_id` INT(11) DEFAULT NULL,
                        `period_id` INT(11) DEFAULT NULL COMMENT 'Time period ID when attendance was marked',
                        `attendance_date` DATE NOT NULL,
                        `status` ENUM('present', 'absent', 'late', 'excused') DEFAULT 'present',
                        `remarks` TEXT DEFAULT NULL,
                        `marked_by` INT(11) DEFAULT NULL,
                        `school_id` INT(11) NOT NULL,
                        `session_id` INT(11) NOT NULL,
                        `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
                        `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                        PRIMARY KEY (`id`),
                        UNIQUE KEY `unique_attendance` (`student_id`, `attendance_date`, `period_id`, `school_id`, `session_id`),
                        KEY `idx_student` (`student_id`),
                        KEY `idx_class_section` (`class_id`, `section_id`),
                        KEY `idx_period` (`period_id`),
                        KEY `idx_date` (`attendance_date`),
                        KEY `idx_school_session` (`school_id`, `session_id`)
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
                ")->execute();
            } else {
                // Check if period_id column exists, if not add it
                $columnExists = Yii::$app->db->createCommand("SHOW COLUMNS FROM attendance LIKE 'period_id'")->queryOne();

                if (!$columnExists) {
                    // Add period_id column
                    Yii::$app->db->createCommand("
                        ALTER TABLE `attendance` 
                        ADD COLUMN `period_id` INT(11) DEFAULT NULL COMMENT 'Time period ID when attendance was marked' AFTER `section_id`
                    ")->execute();

                    // Add index
                    Yii::$app->db->createCommand("
                        ALTER TABLE `attendance` ADD KEY `idx_period` (`period_id`)
                    ")->execute();

                    // Update unique constraint to include period_id
                    try {
                        Yii::$app->db->createCommand("ALTER TABLE `attendance` DROP INDEX `unique_attendance`")->execute();
                    } catch (\Exception $e) {
                        // Index might not exist, continue
                    }

                    Yii::$app->db->createCommand("
                        ALTER TABLE `attendance` 
                        ADD UNIQUE KEY `unique_attendance` (`student_id`, `attendance_date`, `period_id`, `school_id`, `session_id`)
                    ")->execute();
                }
            }
        } catch (\Exception $e) {
            Yii::error("Error creating/updating attendance table: " . $e->getMessage(), __METHOD__);
        }
    }

    // ========================================
    // CLASS NOTES MANAGEMENT
    // ========================================

    /**
     * Get class notes for a specific class/section
     */
    private function getClassNotes($classId, $sectionId = null)
    {
        try {
            // Check if table exists
            $tableExists = Yii::$app->db->createCommand("SHOW TABLES LIKE 'class_notes'")->queryOne();
            if (!$tableExists) {
                return ['success' => true, 'data' => []];
            }

            $sql = "
                SELECT 
                    cn.*,
                    CONCAT(su.first_name, ' ', su.last_name) AS uploaded_by,
                    DATE_FORMAT(cn.created_at, '%b %d, %Y') AS created_at,
                    subj.subject_name,
                    tp.period_name,
                    tp.start_time,
                    tp.end_time
                FROM class_notes cn
                LEFT JOIN system_users su ON cn.uploaded_by_id = su.id
                LEFT JOIN subjects subj ON cn.subject_id = subj.id
                LEFT JOIN time_periods tp ON cn.time_period_id = tp.id
                WHERE cn.class_id = :class_id
                AND cn.school_id = :school_id
                AND cn.session_id = :session_id
            ";

            $params = [
                ':class_id' => $classId,
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ];

            if ($sectionId) {
                $sql .= " AND (cn.section_id = :section_id OR cn.section_id IS NULL)";
                $params[':section_id'] = $sectionId;
            }

            $sql .= " ORDER BY cn.created_at DESC";

            $notes = Yii::$app->db->createCommand($sql)->bindValues($params)->queryAll();

            $dayNames = [
                0 => 'Sunday',
                1 => 'Monday',
                2 => 'Tuesday',
                3 => 'Wednesday',
                4 => 'Thursday',
                5 => 'Friday',
                6 => 'Saturday'
            ];

            foreach ($notes as &$note) {
                $note['subject_label'] = $note['subject_name'] ?? 'General';
                $note['day_label'] = $note['day_of_week'] !== null && isset($dayNames[(int) $note['day_of_week']])
                    ? $dayNames[(int) $note['day_of_week']]
                    : null;

                if (!empty($note['start_time']) && !empty($note['end_time'])) {
                    $note['period_window'] = date('g:i A', strtotime($note['start_time'])) . ' - ' .
                        date('g:i A', strtotime($note['end_time']));
                } else {
                    $note['period_window'] = null;
                }
            }
            unset($note);

            return ['success' => true, 'data' => $notes];
        } catch (\Exception $e) {
            Yii::error("Error fetching class notes: " . $e->getMessage(), __METHOD__);
            return ['success' => false, 'message' => 'Failed to load notes'];
        }
    }

    /**
     * Upload class note file
     */
    private function uploadClassNote($classId, $sectionId = null)
    {
        $transaction = Yii::$app->db->beginTransaction();

        try {
            // Check if table exists, create if not
            $this->ensureClassNotesTableExists();

            $title = Yii::$app->request->post('title');
            $description = Yii::$app->request->post('description');
            $subjectId = Yii::$app->request->post('subject_id');
            $timetableEntryId = Yii::$app->request->post('timetable_entry_id');
            $timePeriodId = Yii::$app->request->post('time_period_id');
            $dayOfWeek = Yii::$app->request->post('day_of_week');
            $file = $_FILES['file'] ?? null;

            if (!$title || !$file) {
                throw new \Exception('Title and file are required');
            }

            // Validate file
            $allowedExtensions = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'jpg', 'jpeg', 'png', 'gif'];
            $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

            if (!in_array($fileExtension, $allowedExtensions)) {
                throw new \Exception('Invalid file type. Allowed: PDF, DOC, DOCX, PPT, PPTX, Images');
            }

            if ($file['size'] > 10 * 1024 * 1024) {
                throw new \Exception('File size must be less than 10MB');
            }

            // Create upload directory if not exists
            $uploadDir = Yii::getAlias('@webroot') . '/class_notes/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            // Generate unique filename
            $fileName = 'note_' . $classId . '_' . time() . '_' . uniqid() . '.' . $fileExtension;
            $filePath = $uploadDir . $fileName;
            $fileUrl = Yii::getAlias('@web') . '/class_notes/' . $fileName;

            // Move uploaded file
            if (!move_uploaded_file($file['tmp_name'], $filePath)) {
                throw new \Exception('Failed to upload file');
            }

            $subjectId = $subjectId !== null && $subjectId !== '' ? (int) $subjectId : null;
            $timetableEntryId = $timetableEntryId !== null && $timetableEntryId !== '' ? (int) $timetableEntryId : null;
            $timePeriodId = $timePeriodId !== null && $timePeriodId !== '' ? (int) $timePeriodId : null;
            $dayOfWeek = $dayOfWeek !== null && $dayOfWeek !== '' ? (int) $dayOfWeek : null;

            if ($timetableEntryId) {
                $entry = Yii::$app->db->createCommand(
                    "SELECT subject_id, time_period_id, day_of_week 
                     FROM timetables 
                     WHERE id = :id AND school_id = :school_id AND session_id = :session_id"
                )->bindValues([
                    ':id' => $timetableEntryId,
                    ':school_id' => $this->school_id,
                    ':session_id' => $this->session_id
                ])->queryOne();

                if ($entry) {
                    if (!$subjectId && !empty($entry['subject_id'])) {
                        $subjectId = (int) $entry['subject_id'];
                    }
                    if (!$timePeriodId && !empty($entry['time_period_id'])) {
                        $timePeriodId = (int) $entry['time_period_id'];
                    }
                    if ($dayOfWeek === null && $entry['day_of_week'] !== null) {
                        $dayOfWeek = (int) $entry['day_of_week'];
                    }
                }
            }

            // Save to database
            Yii::$app->db->createCommand()->insert('class_notes', [
                'class_id' => $classId,
                'section_id' => $sectionId,
                'subject_id' => $subjectId,
                'timetable_entry_id' => $timetableEntryId,
                'time_period_id' => $timePeriodId,
                'day_of_week' => $dayOfWeek,
                'title' => $title,
                'description' => $description,
                'file_name' => $file['name'],
                'file_path' => $fileUrl,
                'file_size' => $file['size'],
                'file_type' => $fileExtension,
                'uploaded_by_id' => $this->user_id,
                'school_id' => $this->school_id,
                'session_id' => $this->session_id,
                'created_at' => date('Y-m-d H:i:s')
            ])->execute();

            $noteId = Yii::$app->db->getLastInsertID();

            $transaction->commit();

            // Enhanced logging
            $logExtra = [
                'class_id' => $classId,
                'section_id' => $sectionId,
                'title' => $title,
                'file_name' => $file['name'],
                'file_size' => $file['size'],
                'file_type' => $fileExtension
            ];

            if ($subjectId) {
                $logExtra['subject_id'] = $subjectId;
            }
            if ($timetableEntryId) {
                $logExtra['timetable_entry_id'] = $timetableEntryId;
            }
            if ($timePeriodId) {
                $logExtra['time_period_id'] = $timePeriodId;
            }
            if ($dayOfWeek !== null) {
                $logExtra['day_of_week'] = $dayOfWeek;
            }

            $this->logActivity(
                'Uploaded class note: "' . $title . '" for class ID ' . $classId .
                    ($sectionId ? ' (Section ID: ' . $sectionId . ')' : ''),
                'create',
                $noteId,
                $logExtra
            );

            return [
                'success' => true,
                'message' => 'Class note uploaded successfully',
                'note_id' => $noteId
            ];
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error("Failed to upload class note: " . $e->getMessage(), __METHOD__);
            return [
                'success' => false,
                'message' => 'Failed to upload: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Delete class note
     */
    private function deleteClassNote($noteId)
    {
        try {
            // Get note details before deletion
            $note = Yii::$app->db->createCommand(
                "SELECT * FROM class_notes WHERE id = :id AND school_id = :school_id"
            )->bindValues([
                ':id' => $noteId,
                ':school_id' => $this->school_id
            ])->queryOne();

            if (!$note) {
                return ['success' => false, 'message' => 'Note not found'];
            }

            // Delete file from server
            $filePath = Yii::getAlias('@webroot') . str_replace(Yii::getAlias('@web'), '', $note['file_path']);
            if (file_exists($filePath)) {
                unlink($filePath);
            }

            // Delete from database
            Yii::$app->db->createCommand()->delete('class_notes', [
                'id' => $noteId,
                'school_id' => $this->school_id
            ])->execute();

            // Enhanced logging
            $logExtra = [
                'class_id' => $note['class_id'],
                'section_id' => $note['section_id'],
                'title' => $note['title'],
                'file_name' => $note['file_name']
            ];

            if (!empty($note['subject_id'])) {
                $logExtra['subject_id'] = $note['subject_id'];
            }
            if (!empty($note['timetable_entry_id'])) {
                $logExtra['timetable_entry_id'] = $note['timetable_entry_id'];
            }
            if (!empty($note['time_period_id'])) {
                $logExtra['time_period_id'] = $note['time_period_id'];
            }
            if ($note['day_of_week'] !== null) {
                $logExtra['day_of_week'] = $note['day_of_week'];
            }

            $this->logActivity(
                'Deleted class note: "' . $note['title'] . '" from class ID ' . $note['class_id'] .
                    ($note['section_id'] ? ' (Section ID: ' . $note['section_id'] . ')' : ''),
                'delete',
                $noteId,
                $logExtra
            );

            return ['success' => true, 'message' => 'Note deleted successfully'];
        } catch (\Exception $e) {
            Yii::error("Failed to delete class note: " . $e->getMessage(), __METHOD__);
            return ['success' => false, 'message' => 'Failed to delete: ' . $e->getMessage()];
        }
    }

    /**
     * Ensure class_notes table exists
     */
    private function ensureClassNotesTableExists()
    {
        try {
            $tableExists = Yii::$app->db->createCommand("SHOW TABLES LIKE 'class_notes'")->queryOne();

            if (!$tableExists) {
                Yii::$app->db->createCommand("
                    CREATE TABLE IF NOT EXISTS `class_notes` (
                        `id` INT(11) NOT NULL AUTO_INCREMENT,
                        `class_id` INT(11) NOT NULL,
                        `section_id` INT(11) DEFAULT NULL,
                        `subject_id` INT(11) DEFAULT NULL,
                        `timetable_entry_id` INT(11) DEFAULT NULL,
                        `time_period_id` INT(11) DEFAULT NULL,
                        `day_of_week` TINYINT(1) DEFAULT NULL,
                        `title` VARCHAR(255) NOT NULL,
                        `description` TEXT DEFAULT NULL,
                        `file_name` VARCHAR(255) NOT NULL,
                        `file_path` VARCHAR(500) NOT NULL,
                        `file_size` INT(11) DEFAULT NULL,
                        `file_type` VARCHAR(50) DEFAULT NULL,
                        `uploaded_by_id` INT(11) DEFAULT NULL,
                        `school_id` INT(11) NOT NULL,
                        `session_id` INT(11) NOT NULL,
                        `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
                        PRIMARY KEY (`id`),
                        KEY `idx_class` (`class_id`),
                        KEY `idx_section` (`section_id`),
                        KEY `idx_subject` (`subject_id`),
                        KEY `idx_time_period` (`time_period_id`),
                        KEY `idx_timetable_entry` (`timetable_entry_id`),
                        KEY `idx_school_session` (`school_id`, `session_id`)
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
                ")->execute();
            } else {
                $columns = Yii::$app->db->createCommand("SHOW COLUMNS FROM `class_notes`")->queryAll();
                $columnNames = array_column($columns, 'Field');

                if (!in_array('subject_id', $columnNames, true)) {
                    Yii::$app->db->createCommand("ALTER TABLE `class_notes` ADD COLUMN `subject_id` INT(11) DEFAULT NULL AFTER `section_id`")->execute();
                    Yii::$app->db->createCommand("ALTER TABLE `class_notes` ADD KEY `idx_subject` (`subject_id`)")->execute();
                }

                if (!in_array('timetable_entry_id', $columnNames, true)) {
                    Yii::$app->db->createCommand("ALTER TABLE `class_notes` ADD COLUMN `timetable_entry_id` INT(11) DEFAULT NULL AFTER `subject_id`")->execute();
                    Yii::$app->db->createCommand("ALTER TABLE `class_notes` ADD KEY `idx_timetable_entry` (`timetable_entry_id`)")->execute();
                }

                if (!in_array('time_period_id', $columnNames, true)) {
                    Yii::$app->db->createCommand("ALTER TABLE `class_notes` ADD COLUMN `time_period_id` INT(11) DEFAULT NULL AFTER `timetable_entry_id`")->execute();
                    Yii::$app->db->createCommand("ALTER TABLE `class_notes` ADD KEY `idx_time_period` (`time_period_id`)")->execute();
                }

                if (!in_array('day_of_week', $columnNames, true)) {
                    Yii::$app->db->createCommand("ALTER TABLE `class_notes` ADD COLUMN `day_of_week` TINYINT(1) DEFAULT NULL AFTER `time_period_id`")->execute();
                }
            }
        } catch (\Exception $e) {
            Yii::error("Error creating/updating class_notes table: " . $e->getMessage(), __METHOD__);
        }
    }

    // ========================================
    // VIDEO LECTURES MANAGEMENT
    // ========================================

    /**
     * Get video lectures for a specific class/section
     */
    private function getVideoLectures($classId, $sectionId = null)
    {
        try {
            // Check if table exists
            $tableExists = Yii::$app->db->createCommand("SHOW TABLES LIKE 'video_lectures'")->queryOne();
            if (!$tableExists) {
                return ['success' => true, 'data' => []];
            }

            $sql = "
                SELECT 
                    vl.*,
                    CONCAT(su.first_name, ' ', su.last_name) AS uploaded_by,
                    DATE_FORMAT(vl.created_at, '%b %d, %Y') AS created_at,
                    subj.subject_name,
                    tp.period_name,
                    tp.start_time,
                    tp.end_time
                FROM video_lectures vl
                LEFT JOIN system_users su ON vl.uploaded_by_id = su.id
                LEFT JOIN subjects subj ON vl.subject_id = subj.id
                LEFT JOIN time_periods tp ON vl.time_period_id = tp.id
                WHERE vl.class_id = :class_id
                AND vl.school_id = :school_id
                AND vl.session_id = :session_id
            ";

            $params = [
                ':class_id' => $classId,
                ':school_id' => $this->school_id,
                ':session_id' => $this->session_id
            ];

            if ($sectionId) {
                $sql .= " AND (vl.section_id = :section_id OR vl.section_id IS NULL)";
                $params[':section_id'] = $sectionId;
            }

            $sql .= " ORDER BY vl.created_at DESC";

            $videos = Yii::$app->db->createCommand($sql)->bindValues($params)->queryAll();

            $dayNames = [
                0 => 'Sunday',
                1 => 'Monday',
                2 => 'Tuesday',
                3 => 'Wednesday',
                4 => 'Thursday',
                5 => 'Friday',
                6 => 'Saturday'
            ];

            foreach ($videos as &$video) {
                $video['subject_label'] = $video['subject_name'] ?? 'General';
                $video['day_label'] = $video['day_of_week'] !== null && isset($dayNames[(int) $video['day_of_week']])
                    ? $dayNames[(int) $video['day_of_week']]
                    : null;

                if (!empty($video['start_time']) && !empty($video['end_time'])) {
                    $video['period_window'] = date('g:i A', strtotime($video['start_time'])) . ' - ' .
                        date('g:i A', strtotime($video['end_time']));
                } else {
                    $video['period_window'] = null;
                }
            }
            unset($video);

            return ['success' => true, 'data' => $videos];
        } catch (\Exception $e) {
            Yii::error("Error fetching video lectures: " . $e->getMessage(), __METHOD__);
            return ['success' => false, 'message' => 'Failed to load videos'];
        }
    }

    /**
     * Add video lecture (upload or link)
     */
    private function addVideoLecture($classId, $sectionId = null)
    {
        $transaction = Yii::$app->db->beginTransaction();

        try {
            // Check if table exists, create if not
            $this->ensureVideoLecturesTableExists();

            $title = Yii::$app->request->post('title');
            $description = Yii::$app->request->post('description');
            $videoType = Yii::$app->request->post('video_type'); // 'youtube', 'external', or 'upload'
            $videoUrl = Yii::$app->request->post('video_url');
            $subjectId = Yii::$app->request->post('subject_id');
            $timetableEntryId = Yii::$app->request->post('timetable_entry_id');
            $timePeriodId = Yii::$app->request->post('time_period_id');
            $dayOfWeek = Yii::$app->request->post('day_of_week');
            $file = $_FILES['video_file'] ?? null;

            if (!$title) {
                throw new \Exception('Title is required');
            }

            $finalUrl = '';
            $thumbnailUrl = null;

            if ($videoType === 'upload') {
                if (!$file) {
                    throw new \Exception('Video file is required');
                }

                // Validate file
                if ($file['size'] > 50 * 1024 * 1024) {
                    throw new \Exception('File size must be less than 50MB');
                }

                // Create upload directory
                $uploadDir = Yii::getAlias('@webroot') . '/video_lectures/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }

                // Generate unique filename
                $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                $fileName = 'video_' . $classId . '_' . time() . '_' . uniqid() . '.' . $fileExtension;
                $filePath = $uploadDir . $fileName;
                $finalUrl = Yii::getAlias('@web') . '/video_lectures/' . $fileName;

                // Move uploaded file
                if (!move_uploaded_file($file['tmp_name'], $filePath)) {
                    throw new \Exception('Failed to upload video file');
                }
            } else {
                // YouTube or external link
                $finalUrl = $videoUrl;
                if (!$finalUrl) {
                    throw new \Exception('Video URL is required');
                }
            }

            $subjectId = $subjectId !== null && $subjectId !== '' ? (int) $subjectId : null;
            $timetableEntryId = $timetableEntryId !== null && $timetableEntryId !== '' ? (int) $timetableEntryId : null;
            $timePeriodId = $timePeriodId !== null && $timePeriodId !== '' ? (int) $timePeriodId : null;
            $dayOfWeek = $dayOfWeek !== null && $dayOfWeek !== '' ? (int) $dayOfWeek : null;

            if ($timetableEntryId) {
                $entry = Yii::$app->db->createCommand(
                    "SELECT subject_id, time_period_id, day_of_week 
                     FROM timetables 
                     WHERE id = :id AND school_id = :school_id AND session_id = :session_id"
                )->bindValues([
                    ':id' => $timetableEntryId,
                    ':school_id' => $this->school_id,
                    ':session_id' => $this->session_id
                ])->queryOne();

                if ($entry) {
                    if (!$subjectId && !empty($entry['subject_id'])) {
                        $subjectId = (int) $entry['subject_id'];
                    }
                    if (!$timePeriodId && !empty($entry['time_period_id'])) {
                        $timePeriodId = (int) $entry['time_period_id'];
                    }
                    if ($dayOfWeek === null && $entry['day_of_week'] !== null) {
                        $dayOfWeek = (int) $entry['day_of_week'];
                    }
                }
            }

            // Save to database
            Yii::$app->db->createCommand()->insert('video_lectures', [
                'class_id' => $classId,
                'section_id' => $sectionId,
                'subject_id' => $subjectId,
                'timetable_entry_id' => $timetableEntryId,
                'time_period_id' => $timePeriodId,
                'day_of_week' => $dayOfWeek,
                'title' => $title,
                'description' => $description,
                'video_type' => $videoType,
                'video_url' => $finalUrl,
                'thumbnail_url' => $thumbnailUrl,
                'uploaded_by_id' => $this->user_id,
                'school_id' => $this->school_id,
                'session_id' => $this->session_id,
                'created_at' => date('Y-m-d H:i:s')
            ])->execute();

            $videoId = Yii::$app->db->getLastInsertID();

            $transaction->commit();

            // Enhanced logging
            $logExtra = [
                'class_id' => $classId,
                'section_id' => $sectionId,
                'title' => $title,
                'video_type' => $videoType,
                'video_url' => $finalUrl
            ];

            if ($subjectId) {
                $logExtra['subject_id'] = $subjectId;
            }
            if ($timetableEntryId) {
                $logExtra['timetable_entry_id'] = $timetableEntryId;
            }
            if ($timePeriodId) {
                $logExtra['time_period_id'] = $timePeriodId;
            }
            if ($dayOfWeek !== null) {
                $logExtra['day_of_week'] = $dayOfWeek;
            }

            $this->logActivity(
                'Added video lecture: "' . $title . '" (' . $videoType . ') for class ID ' . $classId .
                    ($sectionId ? ' (Section ID: ' . $sectionId . ')' : ''),
                'create',
                $videoId,
                $logExtra
            );

            return [
                'success' => true,
                'message' => 'Video lecture added successfully',
                'video_id' => $videoId
            ];
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error("Failed to add video lecture: " . $e->getMessage(), __METHOD__);
            return [
                'success' => false,
                'message' => 'Failed to add video: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Delete video lecture
     */
    private function deleteVideoLecture($videoId)
    {
        try {
            // Get video details before deletion
            $video = Yii::$app->db->createCommand(
                "SELECT * FROM video_lectures WHERE id = :id AND school_id = :school_id"
            )->bindValues([
                ':id' => $videoId,
                ':school_id' => $this->school_id
            ])->queryOne();

            if (!$video) {
                return ['success' => false, 'message' => 'Video not found'];
            }

            // Delete file from server if it's an uploaded video
            if ($video['video_type'] === 'upload') {
                $filePath = Yii::getAlias('@webroot') . str_replace(Yii::getAlias('@web'), '', $video['video_url']);
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
            }

            // Delete from database
            Yii::$app->db->createCommand()->delete('video_lectures', [
                'id' => $videoId,
                'school_id' => $this->school_id
            ])->execute();

            // Enhanced logging
            $logExtra = [
                'class_id' => $video['class_id'],
                'section_id' => $video['section_id'],
                'title' => $video['title'],
                'video_type' => $video['video_type']
            ];

            if (!empty($video['subject_id'])) {
                $logExtra['subject_id'] = $video['subject_id'];
            }
            if (!empty($video['timetable_entry_id'])) {
                $logExtra['timetable_entry_id'] = $video['timetable_entry_id'];
            }
            if (!empty($video['time_period_id'])) {
                $logExtra['time_period_id'] = $video['time_period_id'];
            }
            if ($video['day_of_week'] !== null) {
                $logExtra['day_of_week'] = $video['day_of_week'];
            }

            $this->logActivity(
                'Deleted video lecture: "' . $video['title'] . '" (' . $video['video_type'] . ') from class ID ' . $video['class_id'] .
                    ($video['section_id'] ? ' (Section ID: ' . $video['section_id'] . ')' : ''),
                'delete',
                $videoId,
                $logExtra
            );

            return ['success' => true, 'message' => 'Video deleted successfully'];
        } catch (\Exception $e) {
            Yii::error("Failed to delete video lecture: " . $e->getMessage(), __METHOD__);
            return ['success' => false, 'message' => 'Failed to delete: ' . $e->getMessage()];
        }
    }

    /**
     * Ensure video_lectures table exists
     */
    private function ensureVideoLecturesTableExists()
    {
        try {
            $tableExists = Yii::$app->db->createCommand("SHOW TABLES LIKE 'video_lectures'")->queryOne();

            if (!$tableExists) {
                Yii::$app->db->createCommand("
                    CREATE TABLE IF NOT EXISTS `video_lectures` (
                        `id` INT(11) NOT NULL AUTO_INCREMENT,
                        `class_id` INT(11) NOT NULL,
                        `section_id` INT(11) DEFAULT NULL,
                        `subject_id` INT(11) DEFAULT NULL,
                        `timetable_entry_id` INT(11) DEFAULT NULL,
                        `time_period_id` INT(11) DEFAULT NULL,
                        `day_of_week` TINYINT(1) DEFAULT NULL,
                        `title` VARCHAR(255) NOT NULL,
                        `description` TEXT DEFAULT NULL,
                        `video_type` ENUM('youtube', 'external', 'upload') DEFAULT 'youtube',
                        `video_url` VARCHAR(500) NOT NULL,
                        `thumbnail_url` VARCHAR(500) DEFAULT NULL,
                        `uploaded_by_id` INT(11) DEFAULT NULL,
                        `school_id` INT(11) NOT NULL,
                        `session_id` INT(11) NOT NULL,
                        `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
                        PRIMARY KEY (`id`),
                        KEY `idx_class` (`class_id`),
                        KEY `idx_section` (`section_id`),
                        KEY `idx_subject` (`subject_id`),
                        KEY `idx_time_period` (`time_period_id`),
                        KEY `idx_timetable_entry` (`timetable_entry_id`),
                        KEY `idx_school_session` (`school_id`, `session_id`)
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
                ")->execute();
            } else {
                $columns = Yii::$app->db->createCommand("SHOW COLUMNS FROM `video_lectures`")->queryAll();
                $columnNames = array_column($columns, 'Field');

                if (!in_array('subject_id', $columnNames, true)) {
                    Yii::$app->db->createCommand("ALTER TABLE `video_lectures` ADD COLUMN `subject_id` INT(11) DEFAULT NULL AFTER `section_id`")->execute();
                    Yii::$app->db->createCommand("ALTER TABLE `video_lectures` ADD KEY `idx_subject` (`subject_id`)")->execute();
                }

                if (!in_array('timetable_entry_id', $columnNames, true)) {
                    Yii::$app->db->createCommand("ALTER TABLE `video_lectures` ADD COLUMN `timetable_entry_id` INT(11) DEFAULT NULL AFTER `subject_id`")->execute();
                    Yii::$app->db->createCommand("ALTER TABLE `video_lectures` ADD KEY `idx_timetable_entry` (`timetable_entry_id`)")->execute();
                }

                if (!in_array('time_period_id', $columnNames, true)) {
                    Yii::$app->db->createCommand("ALTER TABLE `video_lectures` ADD COLUMN `time_period_id` INT(11) DEFAULT NULL AFTER `timetable_entry_id`")->execute();
                    Yii::$app->db->createCommand("ALTER TABLE `video_lectures` ADD KEY `idx_time_period` (`time_period_id`)")->execute();
                }

                if (!in_array('day_of_week', $columnNames, true)) {
                    Yii::$app->db->createCommand("ALTER TABLE `video_lectures` ADD COLUMN `day_of_week` TINYINT(1) DEFAULT NULL AFTER `time_period_id`")->execute();
                }
            }
        } catch (\Exception $e) {
            Yii::error("Error creating/updating video_lectures table: " . $e->getMessage(), __METHOD__);
        }
    }
}