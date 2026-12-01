<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;

class HumanresourceController extends Controller
{

    public $school_id;
    public function init()
    {
        parent::init();
        $school_id = Yii::$app->Component->School_id();
        $this->school_id = $school_id;
        /* `webixpkc_lms_system`.`modules_features` */
        $modules_features = array(
            array('id' => '169', 'module_id' => '18',  'name' => 'Staff', 'description' => 'Manage staff records.', 'link' => 'humanresource/index', 'order_by' => '1', 'created_at' => '2024-10-19 10:21:23', 'school_id' => '1', 'is_active' => '1'),
            array('id' => '170', 'module_id' => '18',  'name' => 'Disable Staff', 'description' => 'Disable staff accounts.', 'link' => NULL, 'order_by' => NULL, 'created_at' => '2024-10-19 10:21:23', 'school_id' => '1', 'is_active' => '0'),
            array('id' => '171', 'module_id' => '18',  'name' => 'Staff Attendance', 'description' => 'Manage staff attendance records.', 'link' => 'humanresource/attendance', 'order_by' => '2', 'created_at' => '2024-10-19 10:21:23', 'school_id' => '1', 'is_active' => '1'),
            array('id' => '172', 'module_id' => '18',  'name' => 'Staff Payroll', 'description' => 'Manage payroll for staff.', 'link' => 'humanresource/payroll', 'order_by' => '3', 'created_at' => '2024-10-19 10:21:23', 'school_id' => '1', 'is_active' => '1'),
            array('id' => '173', 'module_id' => '18',  'name' => 'Approve Leave Request', 'description' => 'Approve staff leave requests.', 'link' => 'humanresource/leaverequests', 'order_by' => '5', 'created_at' => '2024-10-19 10:21:23', 'school_id' => '1', 'is_active' => '1'),
            array('id' => '174', 'module_id' => '18',  'name' => 'Apply Leave', 'description' => 'Allow staff to apply for leave.', 'link' => 'humanresource/newleave', 'order_by' => '4', 'created_at' => '2024-10-19 10:21:23', 'school_id' => '1', 'is_active' => '1'),
            array('id' => '175', 'module_id' => '18',  'name' => 'Leave Types', 'description' => 'Manage types of leave available.', 'link' => 'humanresource/leavetypes', 'order_by' => '6', 'created_at' => '2024-10-19 10:21:23', 'school_id' => '1', 'is_active' => '1'),
            array('id' => '176', 'module_id' => '18',  'name' => 'Department', 'description' => 'Manage departments within the organization.', 'link' => NULL, 'order_by' => '7', 'created_at' => '2024-10-19 10:21:23', 'school_id' => '1', 'is_active' => '1'),
            array('id' => '177', 'module_id' => '18',  'name' => 'Designation', 'description' => 'Manage designations of staff.', 'link' => NULL, 'order_by' => '8', 'created_at' => '2024-10-19 10:21:23', 'school_id' => '1', 'is_active' => '1'),
            array('id' => '180', 'module_id' => '18',  'name' => 'Teachers Rating', 'description' => 'Manage ratings for teachers.', 'link' => NULL, 'order_by' => '9', 'created_at' => '2024-10-19 10:21:23', 'school_id' => '1', 'is_active' => '1'),
            array('id' => '9007', 'module_id' => '18', 'name' => 'Leave Approvals', 'description' => 'Set Approvals for leaves', 'link' => 'humanresource/leaveapprovals', 'order_by' => '4', 'created_at' => '2024-10-19 10:21:23', 'school_id' => '1', 'is_active' => '1'),
            array('id' => '9008', 'module_id' => '18', 'name' => 'Leaves', 'description' => 'Overall Leaves', 'link' => 'humanresource/leaves', 'order_by' => '4', 'created_at' => '2024-10-19 10:21:23', 'school_id' => '1', 'is_active' => '1')
        );

        // Store modules_features for use in methods
        $this->modules_features = $modules_features;
    }

    /**
     * Get feature ID by name from modules_features array
     * @param string $feature_name The name of the feature
     * @return int|null The feature ID or null if not found
     */
    private function getFeatureId($feature_name)
    {
        foreach ($this->modules_features as $feature) {
            if ($feature['name'] === $feature_name && $feature['module_id'] == '18') {
                return (int)$feature['id'];
            }
        }
        return null;
    }

    private $modules_features;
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

        $actions = 'humanresource/' . $action->id;
        if (Yii::$app->session->has('user_array') == NULL)
            $this->redirect(['site/index']);
        else if (Yii::$app->Permissions->checkMethod($actions)) {
            $this->enableCsrfValidation = true;
            return parent::beforeAction($action);
        } else {
            Yii::$app->session->setFlash('toast', 'Unauthorized access... Please contact support team.');
            $this->redirect(['site/index']);
        }
    }
    public function actionIndex()
    {
        $feature_id = $this->getFeatureId('Staff');
        $permissions = Yii::$app->Component->CheckPermissions(18, $feature_id)[0];
        if ($permissions['can_view'] == '0') {
            return $this->redirect(['humanresource/dashboard']);
        }
        $session_id = Yii::$app->Component->ActiveSession();

        // Get roles, designations, departments for filters (client-side filtering)
        $roles = Yii::$app->db->createCommand("SELECT * FROM roles WHERE id != 4")->queryAll();
        $designations = Yii::$app->db->createCommand("SELECT * FROM designations")->queryAll();
        $departments = Yii::$app->db->createCommand("SELECT * FROM departments")->queryAll();

        // Get staff counts for summary
        $overall_staff = Yii::$app->db->createCommand("SELECT COUNT(*) as roles FROM staff WHERE role_id IS NOT NULL AND school_id = '" . $this->school_id . "'")->queryOne()['roles'];
        $super_admin = Yii::$app->db->createCommand("SELECT COUNT(*) as roles FROM staff WHERE role_id = 1 AND school_id = '" . $this->school_id . "'")->queryOne()['roles'];
        $admin = Yii::$app->db->createCommand("SELECT COUNT(*) as roles FROM staff WHERE role_id = 2 AND school_id = '" . $this->school_id . "'")->queryOne()['roles'];
        $teacher = Yii::$app->db->createCommand("SELECT COUNT(*) as roles FROM staff WHERE role_id = 3 AND school_id = '" . $this->school_id . "'")->queryOne()['roles'];

        $sql = "SELECT
                    s.staff_id,
                    CONCAT(s.first_name, ' ', s.last_name) as staff_name,
                    s.father_name,s.mother_name,s.email,s.gender,s.dob,s.doj,s.phone,
                    s.marital_status,s.current_address,
                    s.permanent_address,s.pan,s.qualification,s.experience,s.note,s.role_id,
                    s.designation_id,s.designation_id,s.marital_status,r.name AS role,
                    d.designation_name AS designation,dept.department_name AS department,
                    p.payroll_id,p.basic_salary,p.contract_type,p.work_shift,p.work_location,
                    bd.bank_id,bd.account_title,bd.account_no,bd.bank_name,bd.fsc_code,bd.bank_branch,
                    sl.social_id,sl.facebook_url,sl.x_url,sl.linkedin_url,sl.instagram_url
                    FROM staff s
                    LEFT JOIN roles r ON s.role_id = r.id
                    LEFT JOIN designations d ON s.designation_id = d.designation_id
                    LEFT JOIN departments dept ON s.department_id = dept.department_id
                    LEFT JOIN payroll p ON s.staff_id = p.staff_id
                    LEFT JOIN bank_details bd ON s.staff_id = bd.staff_id
                    LEFT JOIN social_links sl ON s.staff_id = sl.staff_id
                    WHERE s.school_id = '" . $this->school_id . "'
                    ORDER BY s.staff_id DESC";
        $staff_list = Yii::$app->db->createCommand($sql)->queryAll();

        return $this->render('index', [
            'staff_list' => $staff_list,
            'can' => $permissions,
            'roles' => $roles,
            'designations' => $designations,
            'departments' => $departments,
            'info' => [
                'overall_staff' => $overall_staff,
                'super_admin' => $super_admin,
                'admin' => $admin,
                'teacher' => $teacher
            ]
        ]);
    }

    public function actionDashboard()
    {
        $feature_id = $this->getFeatureId('Staff');
        $permissions = Yii::$app->Component->CheckPermissions(18, $feature_id)[0];
        if ($permissions['can_view'] == '0') {
            return $this->redirect(['site/index']);
        }
        $session_id = Yii::$app->Component->ActiveSession();

        if ($permissions['can_view'] == '0') {
            return $this->redirect(['site/index']);
        }

        try {
            // Staff Statistics
            $total_staff = Yii::$app->db->createCommand("
                SELECT COUNT(*) FROM staff 
                WHERE school_id = :school_id AND role_id IS NOT NULL
            ")->bindValue(':school_id', $this->school_id)->queryScalar();

            $active_staff = Yii::$app->db->createCommand("
                SELECT COUNT(*) FROM staff 
                WHERE school_id = :school_id 
                AND (disable_id IS NULL OR disable_id = '')
                AND role_id IS NOT NULL
            ")->bindValue(':school_id', $this->school_id)->queryScalar();

            $disabled_staff = Yii::$app->db->createCommand("
                SELECT COUNT(*) FROM staff 
                WHERE school_id = :school_id 
                AND disable_id IS NOT NULL 
                AND disable_id != ''
            ")->bindValue(':school_id', $this->school_id)->queryScalar();

            // Staff by Role
            $staff_by_role = Yii::$app->db->createCommand("
                SELECT r.id, r.name, COUNT(s.staff_id) as count
                FROM roles r
                LEFT JOIN staff s ON s.role_id = r.id 
                    AND s.school_id = :school_id 
                    AND (s.disable_id IS NULL OR s.disable_id = '')
                WHERE r.id != 4
                GROUP BY r.id, r.name
                ORDER BY r.id
            ")->bindValue(':school_id', $this->school_id)->queryAll();

            // Leave Statistics
            $pending_leaves = Yii::$app->db->createCommand("
                SELECT COUNT(*) FROM leaves 
                WHERE status = 'pending' 
                AND school_id = :school_id
            ")->bindValue(':school_id', $this->school_id)->queryScalar();

            $approved_leaves_today = Yii::$app->db->createCommand("
                SELECT COUNT(*) FROM leaves 
                WHERE status = 'approved' 
                AND DATE(created_at) = CURDATE()
                AND school_id = :school_id
            ")->bindValue(':school_id', $this->school_id)->queryScalar();

            $total_leaves_this_month = Yii::$app->db->createCommand("
                SELECT COUNT(*) FROM leaves 
                WHERE MONTH(created_at) = MONTH(CURDATE())
                AND YEAR(created_at) = YEAR(CURDATE())
                AND school_id = :school_id
            ")->bindValue(':school_id', $this->school_id)->queryScalar();

            // Attendance Statistics (Today)
            $today = date('Y-m-d');
            $attendance_today = Yii::$app->db->createCommand("
                SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN attendance_type = 'present' THEN 1 ELSE 0 END) as present,
                    SUM(CASE WHEN attendance_type = 'absent' THEN 1 ELSE 0 END) as absent,
                    SUM(CASE WHEN attendance_type = 'late' THEN 1 ELSE 0 END) as late,
                    SUM(CASE WHEN attendance_type = 'half_day' THEN 1 ELSE 0 END) as half_day
                FROM staff_attendance
                WHERE attendance_date = :date
                AND staff_id IS NOT NULL
                AND school_id = :school_id
            ")->bindValues([
                ':date' => $today,
                ':school_id' => $this->school_id
            ])->queryOne();

            // Attendance Statistics (This Month)
            $current_month = date('m');
            $current_year = date('Y');
            $attendance_month = Yii::$app->db->createCommand("
                SELECT 
                    COUNT(DISTINCT staff_id) as total_staff,
                    SUM(CASE WHEN attendance_type = 'present' THEN 1 ELSE 0 END) as present_days,
                    SUM(CASE WHEN attendance_type = 'absent' THEN 1 ELSE 0 END) as absent_days
                FROM staff_attendance
                WHERE MONTH(attendance_date) = :month
                AND YEAR(attendance_date) = :year
                AND staff_id IS NOT NULL
                AND school_id = :school_id
            ")->bindValues([
                ':month' => $current_month,
                ':year' => $current_year,
                ':school_id' => $this->school_id
            ])->queryOne();

            // Payroll Statistics
            $payroll_stats = Yii::$app->db->createCommand("
                SELECT 
                    COUNT(*) as total_payrolls,
                    SUM(CASE WHEN status = 'Draft' THEN 1 ELSE 0 END) as draft,
                    SUM(CASE WHEN status = 'Pending Approval' THEN 1 ELSE 0 END) as pending,
                    SUM(CASE WHEN status = 'Approved' THEN 1 ELSE 0 END) as approved,
                    SUM(CASE WHEN status = 'Paid' THEN 1 ELSE 0 END) as paid,
                    COALESCE(SUM(net_salary), 0) as total_payroll_amount
                FROM staff_payroll
                WHERE month = :month
                AND year = :year
                AND school_id = :school_id
            ")->bindValues([
                ':month' => $current_month,
                ':year' => $current_year,
                ':school_id' => $this->school_id
            ])->queryOne();

            // Department Statistics
            $department_stats = Yii::$app->db->createCommand("
                SELECT 
                    d.department_id,
                    d.department_name,
                    COUNT(s.staff_id) as staff_count
                FROM departments d
                LEFT JOIN staff s ON s.department_id = d.department_id 
                    AND s.school_id = :school_id 
                    AND (s.disable_id IS NULL OR s.disable_id = '')
                GROUP BY d.department_id, d.department_name
                HAVING staff_count > 0
                ORDER BY staff_count DESC
                LIMIT 5
            ")->bindValue(':school_id', $this->school_id)->queryAll();

            // Recent Hires (Last 30 days)
            $recent_hires = Yii::$app->db->createCommand("
                SELECT 
                    s.staff_id,
                    CONCAT(s.first_name, ' ', s.last_name) as staff_name,
                    s.doj,
                    r.name as role_name,
                    d.department_name
                FROM staff s
                LEFT JOIN roles r ON s.role_id = r.id
                LEFT JOIN departments d ON s.department_id = d.department_id
                WHERE s.school_id = :school_id
                AND s.doj >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
                ORDER BY s.doj DESC
                LIMIT 10
            ")->bindValue(':school_id', $this->school_id)->queryAll();

            // Upcoming Birthdays (Next 30 days)
            $upcoming_birthdays = Yii::$app->db->createCommand("
                SELECT 
                    s.staff_id,
                    CONCAT(s.first_name, ' ', s.last_name) as staff_name,
                    s.dob,
                    r.name as role_name,
                    DATEDIFF(
                        DATE_ADD(s.dob, INTERVAL YEAR(CURDATE()) - YEAR(s.dob) YEAR),
                        CURDATE()
                    ) as days_until
                FROM staff s
                LEFT JOIN roles r ON s.role_id = r.id
                WHERE s.school_id = :school_id
                AND s.dob IS NOT NULL
                AND (s.disable_id IS NULL OR s.disable_id = '')
                HAVING days_until BETWEEN 0 AND 30
                ORDER BY days_until ASC
                LIMIT 10
            ")->bindValue(':school_id', $this->school_id)->queryAll();

            // Recent Leave Requests
            $recent_leaves = Yii::$app->db->createCommand("
                SELECT 
                    l.leave_id,
                    l.status,
                    l.start_date,
                    l.end_date,
                    CONCAT(s.first_name, ' ', s.last_name) as staff_name,
                    lt.name as leave_type
                FROM leaves l
                LEFT JOIN staff s ON l.applicant_id = s.staff_id AND l.applicant_type = 'staff'
                LEFT JOIN leave_types lt ON l.leave_type_id = lt.leave_type_id
                WHERE l.school_id = :school_id
                AND l.applicant_type = 'staff'
                ORDER BY l.created_at DESC
                LIMIT 10
            ")->bindValue(':school_id', $this->school_id)->queryAll();

            // Get HRM module permissions for quick actions
            $quick_action_permissions = Yii::$app->Permissions->getPermission(18); // HRM module_id = 18

            // Prepare stats array
            $stats = [
                'total_staff' => $total_staff,
                'active_staff' => $active_staff,
                'disabled_staff' => $disabled_staff,
                'staff_by_role' => $staff_by_role,
                'pending_leaves' => $pending_leaves,
                'approved_leaves_today' => $approved_leaves_today,
                'total_leaves_this_month' => $total_leaves_this_month,
                'attendance_today' => $attendance_today,
                'attendance_month' => $attendance_month,
                'payroll_stats' => $payroll_stats,
                'department_stats' => $department_stats,
                'recent_hires' => $recent_hires,
                'upcoming_birthdays' => $upcoming_birthdays,
                'recent_leaves' => $recent_leaves
            ];

            return $this->render('dashboard', [
                'can' => $permissions,
                'stats' => $stats,
                'quick_action_permissions' => $quick_action_permissions,
                'session_id' => $session_id
            ]);
        } catch (\Exception $e) {
            Yii::$app->session->setFlash('toast', 'Error loading dashboard: ' . $e->getMessage());
            return $this->redirect(['humanresource/index']);
        }
    }


    public function actionStaff()
    {
        try {
            $feature_id = $this->getFeatureId('Staff');
            $permissions = Yii::$app->Component->CheckPermissions(18, $feature_id)[0];
            if ($permissions['can_view'] == '0') {
                return $this->redirect(['humanresource/dashboard']);
            }
        } catch (\Exception $e) {
            Yii::$app->session->setFlash('toast', 'Permission check failed: ' . $e->getMessage());
            return $this->redirect(['site/index']);
        }

        $staff_id = $_REQUEST['id'] ?? null;

        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();
            $transaction = Yii::$app->db->beginTransaction();
            try {
                if (!empty($data['staff_id'])) {
                    // Update existing staff record
                    Yii::$app->db->createCommand()->update('staff', [
                        'role_id' => $data['role'],
                        'first_name' => $data['first_name'],
                        'last_name' => $data['last_name'] ?? '',
                        'father_name' => $data['father_name'] ?? '',
                        'mother_name' => $data['mother_name'] ?? '',
                        'email' => $data['email'],
                        'gender' => $data['gender'],
                        'dob' => $data['dob'],
                        'doj' => $data['doj'] ?? date('Y-m-d'),
                        'phone' => $data['phone'],
                        'current_address' => $data['current_address'] ?? '',
                        'qualification' => $data['qualification'] ?? '',
                        'experience' => $data['experience'] ?? '',
                        'basic_salary' => $data['basic_salary'] ?? 0,
                        'designation_id' => $data['designation'] ?? null,
                        'department_id' => $data['department'] ?? null,
                    ], ['staff_id' => $data['staff_id'], 'school_id' => $this->school_id])->execute();

                    // Update or Insert payroll record
                    if (!empty($data['payroll_id'])) {
                        Yii::$app->db->createCommand()->update('payroll', [
                            'basic_salary' => $data['basic_salary'] ?? 0,
                            'contract_type' => $data['contract_type'] ?? null,
                        ], ['payroll_id' => $data['payroll_id'], 'school_id' => $this->school_id])->execute();
                    } else {
                        Yii::$app->db->createCommand()->insert('payroll', [
                            'staff_id' => $data['staff_id'],
                            'basic_salary' => $data['basic_salary'] ?? 0,
                            'contract_type' => $data['contract_type'] ?? null,
                            'school_id' => $this->school_id,
                            'created_at' => date('Y-m-d H:i:s'),
                        ])->execute();
                    }

                    // Update or Insert bank details
                    $existingBank = Yii::$app->db->createCommand(
                        "SELECT bank_id FROM bank_details WHERE staff_id = :staff_id AND school_id = :school_id"
                    )->bindValues([
                        ':staff_id' => $data['staff_id'],
                        ':school_id' => $this->school_id
                    ])->queryOne();

                    if ($existingBank) {
                        // Update existing bank details
                        Yii::$app->db->createCommand()->update('bank_details', [
                            'account_title' => $data['account_title'] ?? '',
                            'account_no' => $data['account_no'] ?? '',
                            'bank_name' => $data['bank_name'] ?? '',
                            'fsc_code' => $data['fsc_code'] ?? '',
                            'bank_branch' => $data['bank_branch'] ?? '',
                            'updated_at' => date('Y-m-d H:i:s'),
                        ], ['bank_id' => $existingBank['bank_id'], 'school_id' => $this->school_id])->execute();
                    } else {
                        // Insert new bank details
                        Yii::$app->db->createCommand()->insert('bank_details', [
                            'staff_id' => $data['staff_id'],
                            'account_title' => $data['account_title'] ?? ($data['first_name'] . ' ' . ($data['last_name'] ?? '')),
                            'account_no' => $data['account_no'] ?? '',
                            'bank_name' => $data['bank_name'] ?? '',
                            'fsc_code' => $data['fsc_code'] ?? '',
                            'bank_branch' => $data['bank_branch'] ?? '',
                            'school_id' => $this->school_id,
                            'created_at' => date('Y-m-d H:i:s'),
                        ])->execute();
                    }

                    $transaction->commit();

                    // Log activity
                    $staffName = $data['first_name'] . ' ' . ($data['last_name'] ?? '');
                    Yii::$app->Component->Activitylog(
                        'Updated staff member: ' . $staffName,
                        'update',
                        $data['staff_id'],
                        'staff',
                        [
                            'email' => $data['email'],
                            'role_id' => $data['role'],
                            'designation_id' => $data['designation'] ?? null,
                            'department_id' => $data['department'] ?? null
                        ]
                    );

                    if (Yii::$app->request->isAjax) {
                        Yii::$app->response->format = \yii\web\Response::FORMAT_RAW;
                        return 'Staff information updated successfully!';
                    }

                    Yii::$app->session->setFlash('toast', 'Staff updated successfully!');
                    return $this->redirect(['humanresource/index']);
                } else {
                    // Insert new staff record
                    Yii::$app->db->createCommand()->insert('staff', [
                        'role_id' => $data['role'],
                        'first_name' => $data['first_name'],
                        'last_name' => $data['last_name'] ?? '',
                        'father_name' => $data['father_name'] ?? '',
                        'mother_name' => $data['mother_name'] ?? '',
                        'email' => $data['email'],
                        'gender' => $data['gender'],
                        'dob' => $data['dob'],
                        'doj' => $data['doj'] ?? date('Y-m-d'),
                        'phone' => $data['phone'],
                        'current_address' => $data['current_address'] ?? '',
                        'qualification' => $data['qualification'] ?? '',
                        'experience' => $data['experience'] ?? '',
                        'basic_salary' => $data['basic_salary'] ?? 0,
                        'designation_id' => $data['designation'] ?? null,
                        'department_id' => $data['department'] ?? null,
                        'school_id' => $this->school_id,
                        'created_at' => date('Y-m-d H:i:s'),
                    ])->execute();

                    $staff_id = Yii::$app->db->getLastInsertID();

                    // Insert payroll record
                    Yii::$app->db->createCommand()->insert('payroll', [
                        'staff_id' => $staff_id,
                        'basic_salary' => $data['basic_salary'] ?? 0,
                        'contract_type' => $data['contract_type'] ?? null,
                        'school_id' => $this->school_id,
                        'created_at' => date('Y-m-d H:i:s'),
                    ])->execute();

                    // Insert bank details with form data or defaults
                    Yii::$app->db->createCommand()->insert('bank_details', [
                        'staff_id' => $staff_id,
                        'account_title' => $data['account_title'] ?? ($data['first_name'] . ' ' . ($data['last_name'] ?? '')),
                        'account_no' => $data['account_no'] ?? '',
                        'bank_name' => $data['bank_name'] ?? '',
                        'fsc_code' => $data['fsc_code'] ?? '',
                        'bank_branch' => $data['bank_branch'] ?? '',
                        'school_id' => $this->school_id,
                        'created_at' => date('Y-m-d H:i:s'),
                    ])->execute();
                    // Insert social links with default values
                    Yii::$app->db->createCommand()->insert('social_links', [
                        'staff_id' => $staff_id,
                        'facebook_url' => '',
                        'x_url' => '',
                        'linkedin_url' => '',
                        'instagram_url' => '',
                        'school_id' => $this->school_id,
                        'created_at' => date('Y-m-d H:i:s'),
                    ])->execute();

                    $transaction->commit();

                    // Log activity
                    $staffName = $data['first_name'] . ' ' . ($data['last_name'] ?? '');
                    Yii::$app->Component->Activitylog(
                        'Created new staff member: ' . $staffName,
                        'create',
                        $staff_id,
                        'staff',
                        [
                            'email' => $data['email'],
                            'role_id' => $data['role'],
                            'staff_id' => $staff_id,
                            'designation_id' => $data['designation'] ?? null,
                            'department_id' => $data['department'] ?? null
                        ]
                    );

                    if (Yii::$app->request->isAjax) {
                        Yii::$app->response->format = \yii\web\Response::FORMAT_RAW;
                        return 'New staff member saved successfully!';
                    }

                    Yii::$app->session->setFlash('toast', 'New staff saved successfully!');
                    return $this->redirect(['humanresource/index']);
                }
            } catch (\Exception $e) {
                $transaction->rollBack();

                if (Yii::$app->request->isAjax) {
                    Yii::$app->response->format = \yii\web\Response::FORMAT_RAW;
                    Yii::$app->response->statusCode = 400;
                    return 'Failed to save staff information: ' . $e->getMessage();
                }

                Yii::$app->session->setFlash('toast', 'Error: ' . $e->getMessage());
                return $this->redirect(['humanresource/staff']);
            }
        }

        // Load form data
        try {
            $roles = Yii::$app->db->createCommand("SELECT * FROM roles WHERE id!=4")->queryAll();
        } catch (\Exception $e) {
            $roles = [];
        }

        try {
            $contract_types = Yii::$app->db->createCommand("SELECT * FROM contract_types")->queryAll();
        } catch (\Exception $e) {
            $contract_types = [];
        }

        try {
            $designations = Yii::$app->db->createCommand("SELECT * FROM designations")->queryAll();
        } catch (\Exception $e) {
            $designations = [];
        }

        try {
            $departments = Yii::$app->db->createCommand("SELECT * FROM departments")->queryAll();
        } catch (\Exception $e) {
            $departments = [];
        }

        $staff = null;
        if ($staff_id) {
            $staff = Yii::$app->db->createCommand("
                SELECT 
                    s.staff_id, s.first_name, s.last_name, s.father_name, s.mother_name,
                    s.email, s.gender, s.dob, s.doj, s.phone, s.current_address,
                    s.qualification, s.experience, s.basic_salary, s.role_id,
                    s.designation_id, s.department_id,
                    p.payroll_id, p.contract_type,
                    bd.bank_id, bd.account_title, bd.account_no, bd.bank_name, 
                    bd.fsc_code, bd.bank_branch
                FROM staff s
                LEFT JOIN payroll p ON s.staff_id = p.staff_id AND p.school_id = :school_id
                LEFT JOIN bank_details bd ON s.staff_id = bd.staff_id AND bd.school_id = :school_id
                WHERE s.staff_id = :staff_id AND s.school_id = :school_id
            ")->bindValues([
                ':staff_id' => $staff_id,
                ':school_id' => $this->school_id
            ])->queryOne();
        } else {
            $result = Yii::$app->db->createCommand(
                "SELECT COALESCE(MAX(staff_id), 0) + 1 as new_id FROM staff WHERE school_id = :school_id"
            )->bindValue(':school_id', $this->school_id)->queryOne();
            $staff_id = $result['new_id'] ?? 1;
        }

        return $this->render('new_staff', [
            'roles' => $roles,
            'contract_types' => $contract_types,
            'staff' => $staff,
            'staff_id' => $staff_id,
            'designations' => $designations,
            'departments' => $departments
        ]);
    }
    public function actionCreatelogin()
    {
        $id = $_REQUEST['id'];
        $params = ['humanresource/staff_profile', 'id' => $id];

        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            $staffData = json_decode($postData['staff'], true);

            $dataa = [
                'username' => $postData['username'],
                'password' => $postData['password'],
                'email' => $staffData['email'],
                'first_name' => $staffData['first_name'],
                'last_name' => $staffData['last_name'],
                'phone' => $staffData['phone'],
                'role_id' => $staffData['role_id'],
                'referance' => $staffData['staff_id'],
                'profile_picture' => "assets/images/avatars/default-profile.jpg",
                'address' => $staffData['permanent_address'] ?? '',
                'country' => "Pakistan",
                'date_of_birth' => $staffData['dob'],
                'gender' => $staffData['gender'],
                'whatsapp' => $staffData['phone'],
                'facebook' => $staffData['facebook_url'] ?? '',
                'instagram' => $staffData['instagram_url'] ?? '',
                'pinterest' => $staffData['linkedin_url'] ?? '',
                'school_id' => $this->school_id
            ];
            $transaction = Yii::$app->db->beginTransaction();
            // try {
            $check = Yii::$app->db->createCommand(
                "SELECT COUNT(*) as total FROM `system_users`
                WHERE `referance`='" . $dataa['referance'] . "' AND role_id = 3 "
            )->queryOne()['total'];
            if ($check > 0) {
                Yii::$app->db->createCommand()->update(
                    'system_users',
                    $dataa,
                    ['id' => $dataa['referance']]
                )->execute();
                $transaction->commit();
                Yii::$app->session->setFlash('toast', 'Logins Saved successfully!');
                return $this->redirect($params);
            } else {
                Yii::$app->db->createCommand()->insert(
                    'system_users',
                    $dataa
                )->execute();
                $transaction->commit();
                Yii::$app->session->setFlash('toast', 'New Logins Saved successfully!');
                return $this->redirect($params);
            }
            // } catch (\Exception $e) {
            //     $transaction->rollBack();
            //     Yii::$app->session->setFlash('toast', 'Internal Exception: ' . $e->getMessage());
            //     return $this->redirect($params);
            // }
        } else {
            Yii::$app->session->setFlash('toast', 'Invalid Action');
            return $this->redirect($params);
        }
    }
    public function actionUpdatebankdetails()
    {
        if (!Yii::$app->request->isPost) {
            Yii::$app->session->setFlash('toast', 'Invalid request method');
            return $this->redirect(['humanresource/index']);
        }

        $data = Yii::$app->request->post();
        $staff_id = $data['staff_id'] ?? null;

        if (!$staff_id) {
            Yii::$app->session->setFlash('toast', 'Staff ID is required');
            return $this->redirect(['humanresource/index']);
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $bankData = [
                'staff_id' => $staff_id,
                'account_title' => $data['account_title'] ?? '',
                'account_no' => $data['account_no'] ?? '',
                'bank_name' => $data['bank_name'] ?? '',
                'fsc_code' => $data['fsc_code'] ?? '',
                'bank_branch' => $data['bank_branch'] ?? '',
                'school_id' => $this->school_id,
                'updated_at' => date('Y-m-d H:i:s'),
            ];

            if (!empty($data['bank_id'])) {
                // Update existing bank details
                Yii::$app->db->createCommand()->update(
                    'bank_details',
                    $bankData,
                    ['bank_id' => $data['bank_id'], 'school_id' => $this->school_id]
                )->execute();

                // Log activity
                Yii::$app->Component->Activitylog(
                    'Updated staff bank details',
                    'update',
                    $staff_id,
                    'staff',
                    ['bank_name' => $data['bank_name'], 'account_no' => $data['account_no']]
                );
            } else {
                // Insert new bank details
                $bankData['created_at'] = date('Y-m-d H:i:s');
                Yii::$app->db->createCommand()->insert('bank_details', $bankData)->execute();

                // Log activity
                Yii::$app->Component->Activitylog(
                    'Created staff bank details',
                    'create',
                    $staff_id,
                    'staff',
                    ['bank_name' => $data['bank_name'], 'account_no' => $data['account_no']]
                );
            }

            $transaction->commit();
            Yii::$app->session->setFlash('toast', 'Bank details updated successfully!');
            return $this->redirect(['humanresource/staff_profile', 'id' => $staff_id]);
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::$app->session->setFlash('toast', 'Failed to update bank details: ' . $e->getMessage());
            return $this->redirect(['humanresource/staff_profile', 'id' => $staff_id]);
        }
    }

    public function actionStaff_profile($id)
    {
        $role_id = Yii::$app->Component->CheckRole();
        $feature_id = $this->getFeatureId('Staff');
        $permissions = Yii::$app->Component->CheckPermissions(18, $feature_id)[0];
        if ($permissions['can_view'] == '0') {
            return $this->redirect(['humanresource/dashboard']);
        }
        $session_id = Yii::$app->Component->ActiveSession();

        if ($permissions['can_view'] == '0') {
            return $this->redirect(['humanresource/dashboard']);
        }


        $session = Yii::$app->db->createCommand('SELECT * FROM session WHERE is_active=1')->queryOne();
        //SELECT `bank_id`, `staff_id`, `account_title`, `account_no`, `bank_name`, `fsc_code`, `bank_branch`, `created_at`, `updated_at`, `school_id` FROM `bank_details` WHERE 1
        // Simplified and optimized staff query with bank details 
        $staff = Yii::$app->db->createCommand("
            SELECT
                s.staff_id,
                CONCAT(s.first_name, ' ', s.last_name) as staff_name,
                s.first_name,
                s.last_name,
                s.father_name,
                s.mother_name,
                s.email,
                s.gender,
                s.dob,
                s.doj,
                s.phone,
                s.current_address,
                s.qualification,
                s.experience,
                s.basic_salary,
                s.role_id,
                s.disable_id,
                r.name AS role,
                d.designation_name AS designation,
                dept.department_name AS department,
                p.payroll_id,
                p.contract_type,
                ct.type_name as contract_type_name,
                bd.bank_id,
                bd.account_title,
                bd.account_no,
                bd.bank_name,
                bd.fsc_code,
                bd.bank_branch
            FROM staff s
            LEFT JOIN roles r ON s.role_id = r.id
            LEFT JOIN designations d ON s.designation_id = d.designation_id
            LEFT JOIN departments dept ON s.department_id = dept.department_id
            LEFT JOIN payroll p ON s.staff_id = p.staff_id AND p.school_id = :school_id
            LEFT JOIN contract_types ct ON p.contract_type = ct.contract_id
            LEFT JOIN bank_details bd ON s.staff_id = bd.staff_id AND bd.school_id = :school_id
            WHERE s.staff_id = :staff_id AND s.school_id = :school_id
        ")->bindValues(
            [
                ':staff_id' => $id,
                ':school_id' => $this->school_id
            ]
        )->queryOne();

        if (!$staff) {
            Yii::$app->session->setFlash('toast', 'Staff not found');
            return $this->redirect(['humanresource/index']);
        }

        // Check if staff is disabled
        $disabled_staff = Yii::$app->db->createCommand(
            "SELECT * FROM disabled_staff 
             WHERE staff_id = :staff_id 
             AND session_id = :session_id 
             AND school_id = :school_id
             AND active_time IS NULL"
        )->bindValues([
            ':staff_id' => $id,
            ':session_id' => $session_id,
            ':school_id' => $this->school_id
        ])->queryOne();

        $staff['is_disabled'] = !empty($disabled_staff);
        $staff['disabled_info'] = $disabled_staff;

        // Permission to disable/enable
        $can_disable = ($role_id == 1);

        // Get selected tab
        $selected = $_REQUEST['flag'] ?? 'home';

        // Get leave summary (simplified)
        $leave_summary = Yii::$app->db->createCommand("
            SELECT 
                COUNT(*) as total_leaves,
                SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
                SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected
            FROM leaves
            WHERE applicant_id = :staff_id 
            AND applicant_type = 'staff'
            AND school_id = :school_id
        ")->bindValues([
            ':staff_id' => $id,
            ':school_id' => $this->school_id
        ])->queryOne();

        // Get attendance summary (last 30 days)
        $attendance_summary = Yii::$app->db->createCommand("
            SELECT 
                COUNT(*) as total_days,
                SUM(CASE WHEN attendance_type = 'present' THEN 1 ELSE 0 END) as present,
                SUM(CASE WHEN attendance_type = 'absent' THEN 1 ELSE 0 END) as absent,
                SUM(CASE WHEN attendance_type = 'late' THEN 1 ELSE 0 END) as late
            FROM staff_attendance
            WHERE staff_id = :staff_id 
            AND session_id = :session_id
            AND school_id = :school_id
            AND attendance_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
        ")->bindValues([
            ':staff_id' => $id,
            ':session_id' => $session_id,
            ':school_id' => $this->school_id
        ])->queryOne();

        // Log activity
        Yii::$app->Component->Activitylog(
            'Viewed staff profile: ' . $staff['staff_name'],
            'view',
            $id,
            'staff',
            ['staff_id' => $id]
        );

        return $this->render('staff_profile', [
            'can' => $permissions,
            'can_disable' => $can_disable,
            'selected' => $selected,
            'staff' => $staff,
            'session' => $session,
            'leave_summary' => $leave_summary,
            'attendance_summary' => $attendance_summary
        ]);
    }
    public function actionAddleave()
    {
        $feature_id = $this->getFeatureId('Apply Leave');
        $permissions = Yii::$app->Component->CheckPermissions(18, $feature_id)[0];
        if ($permissions['can_view'] == '0') {
            return $this->redirect(['humanresource/dashboard']);
        }
        $session_id = Yii::$app->Component->ActiveSession();

        $id = $_REQUEST['id'];
        $params = ['humanresource/staff_profile', 'id' => $id];

        if (!empty($_REQUEST['flag'])) {
            $params['flag'] = $_REQUEST['flag'];
        }
        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();
            // echo json_encode($data);
            // exit;
            //  {"leave_id":"","apply_date":"09-01-2025","leave_type":"3",
            //   "leave_from_date":"09-01-2025","leave_to_date":"09-01-2025","reason":"Test...!"}}

            $transaction = Yii::$app->db->beginTransaction();
            try {
                if (!empty($data['leave_id'])) {

                    // `leave_id`, `applicant_id`, `applicant_type`, `leave_type_id`, `start_date`,
                    // `end_date`, `reason`, `status`, `session_id`
                    Yii::$app->db->createCommand()->update('leaves', [
                        'applicant_id' => $id,
                        'applicant_type' => 'staff',
                        'leave_type_id' => $data['leave_type'],
                        'start_date' => date('Y-m-d', strtotime($data['leave_from_date'])),
                        'end_date' => date('Y-m-d', strtotime($data['leave_to_date'])),
                        'reason' => $data['reason'],
                        'session_id' => $session_id,
                        'school_id' => $this->school_id,
                        'submitted_by' => Yii::$app->session->get('user_array')['id'],
                    ], ['leave_id' => $data['leave_id']])->execute();
                    $transaction->commit();

                    // Log activity
                    Yii::$app->Component->Activitylog(
                        'Updated staff leave request',
                        'update',
                        $id,
                        'staff',
                        ['leave_id' => $data['leave_id'], 'leave_type' => $data['leave_type']]
                    );

                    Yii::$app->session->setFlash('toast', 'Leave updated successfully!');
                    return $this->redirect($params);
                } else {
                    Yii::$app->db->createCommand()->insert('leaves', [
                        'applicant_id' => $id,
                        'applicant_type' => 'staff',
                        'leave_type_id' => $data['leave_type'],
                        'start_date' => date('Y-m-d', strtotime($data['leave_from_date'])),
                        'end_date' => date('Y-m-d', strtotime($data['leave_to_date'])),
                        'reason' => $data['reason'],
                        'session_id' => $session_id,
                        'school_id' => $this->school_id,
                        'submitted_by' => Yii::$app->session->get('user_array')['id'],
                    ])->execute();
                    $leaveId = Yii::$app->db->getLastInsertID();

                    $transaction->commit();

                    // Log activity
                    Yii::$app->Component->Activitylog(
                        'Created staff leave request',
                        'create',
                        $id,
                        'staff',
                        [
                            'leave_id' => $leaveId,
                            'leave_type' => $data['leave_type'],
                            'start_date' => $data['leave_from_date'],
                            'end_date' => $data['leave_to_date']
                        ]
                    );

                    Yii::$app->session->setFlash('toast', 'Leave added successfully!');
                    return $this->redirect($params);
                }
            } catch (\Exception $e) {
                $transaction->rollBack();
                Yii::$app->session->setFlash('toast', 'Internal Exception: ' . $e->getMessage());
                return $this->redirect($params);
            }
        }
    }

    public function actionLeaverequests()
    {
        $feature_id = $this->getFeatureId('Approve Leave Request');
        $permissions = Yii::$app->Component->CheckPermissions(18, $feature_id)[0];
        if ($permissions['can_view'] == '0') {
            return $this->redirect(['humanresource/dashboard']);
        }

        $user_array = Yii::$app->session->get('user_array');
        $current_user_id = $user_array['id'] ?? null;
        $current_user_role_id = $user_array['role_id'] ?? null;

        // Get current user's department if they are staff
        $current_user_department_id = null;
        if ($current_user_role_id && $current_user_role_id != 4) {
            $staff_info = Yii::$app->db->createCommand("
                SELECT department_id FROM staff 
                WHERE staff_id IN (
                    SELECT staff_id FROM system_users WHERE id = :user_id
                ) AND school_id = :school_id
            ")->bindValues([
                ':user_id' => $current_user_id,
                ':school_id' => $this->school_id
            ])->queryScalar();
            $current_user_department_id = $staff_info;
        }

        // Get search and filter parameters (from GET or POST)
        $request = Yii::$app->request;

        // Handle approve/reject action first
        if ($request->isPost && $request->post('leave_request_id')) {
            $leave_request_id = filter_var($request->post('leave_request_id'), FILTER_VALIDATE_INT);
            $status = trim($request->post('status', ''));
            $detailremark = trim($request->post('detailremark', ''));

            if ($leave_request_id && in_array($status, ['approved', 'rejected'])) {
                $transaction = Yii::$app->db->beginTransaction();
                try {
                    // Update leave status
                    Yii::$app->db->createCommand()->update('leaves', [
                        'status' => $status,
                        'update_status' => $detailremark,
                        'entertain_by' => $current_user_id,
                        'updated_at' => date('Y-m-d H:i:s')
                    ], [
                        'leave_id' => $leave_request_id,
                        'school_id' => $this->school_id
                    ])->execute();

                    $transaction->commit();

                    // Return JSON for AJAX requests
                    if ($request->isAjax) {
                        Yii::$app->response->format = Response::FORMAT_JSON;
                        return [
                            'success' => true,
                            'message' => 'Leave request ' . $status . ' successfully!'
                        ];
                    }

                    Yii::$app->session->setFlash('toast', 'Leave request ' . $status . ' successfully!');
                    return $this->redirect(['humanresource/leaverequests']);
                } catch (\Exception $e) {
                    $transaction->rollBack();
                    if ($request->isAjax) {
                        Yii::$app->response->format = Response::FORMAT_JSON;
                        return [
                            'success' => false,
                            'message' => 'Error: ' . $e->getMessage()
                        ];
                    }
                    Yii::$app->session->setFlash('toast', 'Error: ' . $e->getMessage());
                    return $this->redirect(['humanresource/leaverequests']);
                }
            }
        }

        $search = is_array($request->get('search')) ? '' : (string)$request->get('search', '');
        $status_filter = is_array($request->get('status')) ? '' : (string)$request->get('status', '');
        $leave_type_filter = is_array($request->get('leave_type')) ? '' : (string)$request->get('leave_type', '');

        // Also check POST parameters for AJAX requests
        if ($request->isPost) {
            $postSearch = $request->post('search', '');
            $postStatus = $request->post('status', '');
            $postLeaveType = $request->post('leave_type', '');

            if ($postSearch !== '') $search = (string)$postSearch;
            if ($postStatus !== '') $status_filter = (string)$postStatus;
            if ($postLeaveType !== '') $leave_type_filter = (string)$postLeaveType;
        }

        // First, calculate overall statistics from ALL leaves (without filters)
        $statsQuery = "
            SELECT 
                l.status
            FROM leaves l
            WHERE l.school_id = :school_id
            AND l.applicant_role IS NOT NULL
        ";

        $allLeavesForStats = Yii::$app->db->createCommand($statsQuery)->bindValue(':school_id', $this->school_id)->queryAll();

        // Calculate statistics from ALL leaves (unfiltered)
        $stats = [
            'total_requests' => 0,
            'pending_approval' => 0,
            'approved' => 0,
            'rejected' => 0
        ];

        foreach ($allLeavesForStats as $leave) {
            $leave_status = strtolower($leave['status'] ?? 'pending');

            // Count total requests
            $stats['total_requests']++;

            // Count by status
            if ($leave_status == 'pending') {
                $stats['pending_approval']++;
            } elseif ($leave_status == 'approved') {
                $stats['approved']++;
            } elseif ($leave_status == 'rejected') {
                $stats['rejected']++;
            }
        }

        // Build query for leave requests (with filters applied)
        // Use applicant_role from leaves table
        $query = "
            SELECT DISTINCT
                l.*,
                lt.name as leave_type,
                CONCAT(COALESCE(staff.first_name, stf.first_name, ''), ' ', COALESCE(staff.last_name, stf.last_name, '')) as applicant_name1,
                CONCAT(COALESCE(staff.first_name, stf.first_name, ''), ' ', COALESCE(staff.last_name, stf.last_name, '')) as applicant_name2,
                l.applicant_role as applicant_role_id,
                staff.department_id as applicant_department_id,
                r.name as applicant_role_name,
                d.department_name as applicant_department_name,
                CONCAT(su.first_name, ' ', su.last_name) as submitted_by,
                DATEDIFF(l.end_date, l.start_date) + 1 as days
            FROM leaves l
            LEFT JOIN leave_types lt ON l.leave_type_id = lt.leave_type_id
            LEFT JOIN system_users su ON su.id = l.submitted_by
            LEFT JOIN staff ON (staff.staff_id = l.applicant_id AND l.applicant_type = 'staff')
            LEFT JOIN roles r ON l.applicant_role = r.id
            LEFT JOIN departments d ON staff.department_id = d.department_id
            LEFT JOIN students stf ON (stf.student_id = l.applicant_id AND l.applicant_type = 'student')
            WHERE l.school_id = :school_id
            AND l.applicant_role IS NOT NULL
        ";

        $params = [
            ':school_id' => $this->school_id
        ];

        // Apply search filter
        if (!empty($search)) {
            $query .= " AND (
                CONCAT(COALESCE(staff.first_name, stf.first_name, ''), ' ', COALESCE(staff.last_name, stf.last_name, '')) LIKE :search
                OR lt.name LIKE :search
                OR l.reason LIKE :search
            )";
            $params[':search'] = '%' . $search . '%';
        }

        // Apply status filter (pending, approved, rejected)
        if ($status_filter == 'pending') {
            // Show only pending leaves
            $query .= " AND l.status = 'pending'";
        } elseif ($status_filter == 'approved') {
            // Show only approved leaves
            $query .= " AND l.status = 'approved'";
        } elseif ($status_filter == 'rejected') {
            // Show only rejected leaves
            $query .= " AND l.status = 'rejected'";
        }
        // If status_filter is empty (All Status), show ALL leaves - no status filter applied

        // Apply leave type filter
        if (!empty($leave_type_filter)) {
            $query .= " AND l.leave_type_id = :leave_type";
            $params[':leave_type'] = $leave_type_filter;
        }

        $query .= " ORDER BY l.created_at DESC";

        $leaves = Yii::$app->db->createCommand($query)->bindValues($params)->queryAll();

        // Process each leave to add approval information
        foreach ($leaves as &$leave) {
            $leave_status = $leave['status'] ?? 'pending';
            $entertain_by = $leave['entertain_by'] ?? null;
            $applicant_role_id = $leave['applicant_role_id'] ?? null;
            $days = $leave['days'] ?? 0;

            // Determine if leave is approved (status = 'approved' AND entertain_by IS NOT NULL)
            $is_approved = ($leave_status == 'approved' && $entertain_by !== null);
            $is_rejected = ($leave_status == 'rejected');
            $is_pending = ($leave_status == 'pending' && $entertain_by === null);

            // Calculate approval summary
            $approved_levels = $is_approved ? 1 : 0;
            $rejected_levels = $is_rejected ? 1 : 0;
            $pending_levels = $is_pending ? 1 : 0;
            $total_levels = 1; // Single approval level

            $leave['approval_summary'] = [
                'total_levels' => $total_levels,
                'approved_levels' => $approved_levels,
                'rejected_levels' => $rejected_levels,
                'pending_levels' => $pending_levels
            ];

            // Check if current user can approve based on leave_approval_config
            $can_approve = false;
            $approval_config = null;

            if ($leave_status == 'pending' && $applicant_role_id && $current_user_role_id) {
                // Check if there's a matching approval config
                // Check for role-based approver
                $approval_config = Yii::$app->db->createCommand("
                    SELECT 
                        lac.*,
                        r.name as approver_role_name,
                        d.department_name as approver_department_name
                    FROM leave_approval_config lac
                    LEFT JOIN roles r ON (lac.approver_type = 'role' AND lac.approver_id = r.id)
                    LEFT JOIN departments d ON (lac.approver_type = 'department' AND lac.approver_id = d.department_id)
                    WHERE lac.applicant_role_id = :applicant_role_id
                    AND lac.approver_type = 'role'
                    AND lac.approver_id = :approver_role_id
                    AND lac.approval_level = 1
                    AND lac.school_id = :school_id
                    AND lac.is_active = 1
                    AND (lac.applicant_department_id IS NULL OR lac.applicant_department_id = :applicant_dept_id)
                    AND lac.min_days <= :days
                    AND (lac.max_days IS NULL OR lac.max_days >= :days)
                    LIMIT 1
                ")->bindValues([
                    ':applicant_role_id' => $applicant_role_id,
                    ':approver_role_id' => $current_user_role_id,
                    ':school_id' => $this->school_id,
                    ':applicant_dept_id' => $leave['applicant_department_id'] ?? null,
                    ':days' => $days
                ])->queryOne();

                if ($approval_config) {
                    $can_approve = true;
                }
            }

            $previous_approval_pending = false; // Single approval level, no previous approvals

            $leave['can_approve'] = $can_approve;
            $leave['previous_approval_pending'] = $previous_approval_pending;

            // Store approval config for display
            if ($approval_config) {
                $leave['approval_configs'] = [$approval_config];
            } else {
                $leave['approval_configs'] = [];
            }
            $leave['approval_statuses'] = []; // Empty since we're using simple approval
        }
        unset($leave); // Break reference

        // Handle single leave detail request (for viewLeave function)
        $leave_id_param = $request->get('leave_id');
        $json_param = $request->get('json');
        if ($leave_id_param && $json_param == '1') {
            // Find the specific leave
            $leave_detail = null;
            foreach ($leaves as $l) {
                if ($l['leave_id'] == $leave_id_param) {
                    $leave_detail = $l;
                    break;
                }
            }

            if ($leave_detail) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'success' => true,
                    'leave' => $leave_detail
                ];
            } else {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'success' => false,
                    'message' => 'Leave request not found'
                ];
            }
        }

        // Get leave types for filter
        $leave_types = Yii::$app->db->createCommand("
            SELECT * FROM leave_types 
            WHERE status = 1 
            ORDER BY name ASC
        ")->queryAll();

        // If AJAX request or POST request with search parameters (but not leave approval), return JSON
        $isSearchRequest = $request->isPost &&
            $request->post('leave_request_id') === null && // Not a leave approval request
            ($request->post('search') !== null ||
                $request->post('status') !== null ||
                $request->post('leave_type') !== null);

        if (Yii::$app->request->isAjax || $isSearchRequest) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'success' => true,
                'leaves' => $leaves,
                'stats' => $stats
            ];
        }

        return $this->render('leaverequests', [
            'leaves' => $leaves,
            'stats' => $stats,
            'leave_types' => $leave_types,
            'search' => $search,
            'status_filter' => $status_filter,
            'leave_type_filter' => $leave_type_filter
        ]);
    }





    public function actionDisablestaff()
    {
        $session_id = Yii::$app->Component->ActiveSession();

        if ($session_id == -1) {
            Yii::$app->session->setFlash('toast', 'Unauthorized access.');
            return $this->redirect(['humanresource/index']);
        }

        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();

            $transaction = Yii::$app->db->beginTransaction();
            try {
                if (isset($data['disable'])) {
                    Yii::$app->db->createCommand()
                        ->insert('disabled_staff', [
                            'staff_id' => $data['staff_id'],
                            'dated' => $data['disable_datetime'],
                            'disable_reason' => $data['disable_reason'],
                            'comments' => $data['disable_comments'],
                            'session_id' => $session_id,
                            'school_id' => $this->school_id
                        ])
                        ->execute();

                    $disable_id = Yii::$app->db->getLastInsertID();
                    Yii::$app->db->createCommand()
                        ->update('staff', ['disable_id' => $disable_id], ['staff_id' => $data['staff_id']])
                        ->execute();

                    $transaction->commit();
                    Yii::$app->session->setFlash('toast', 'Staff disabled successfully!');
                    return $this->redirect(['humanresource/index']);
                } else if (isset($data['enable'])) {
                    //{"student_id":"1","enable":"1","disable_datetime":"2024-11-13T22:06","enable_comments":"ok"}
                    Yii::$app->db->createCommand()
                        ->update(
                            'disabled_staff',
                            [
                                'active_comments' => $data['enable_comments'],
                                'active_time' => $data['enable_datetime'],
                                'school_id' => $this->school_id
                            ],
                            [
                                'disable_id' => $data['disable_id'],
                                'session_id' => $session_id,
                                'school_id' => $this->school_id
                            ]
                        )
                        ->execute();

                    $disable_id = Yii::$app->db->getLastInsertID();
                    Yii::$app->db->createCommand()
                        ->update('staff', ['disable_id' => null], ['staff_id' => $data['staff_id']])
                        ->execute();

                    $transaction->commit();
                    Yii::$app->session->setFlash('toast', 'Staff enabled successfully!');
                    return $this->redirect(['humanresource/index']);
                }
            } catch (\Exception $e) {
                $transaction->rollBack();
                Yii::$app->session->setFlash('toast', 'Failed to disable Staff: ' . $e->getMessage());
                return $this->redirect(['humanresource/index']);
            }
        } else {
            return $this->redirect(['humanresource/index']);
        }
    }
    public function actionAttendance()
    {
        $feature_id = $this->getFeatureId('Staff Attendance');
        $permissions = Yii::$app->Component->CheckPermissions(18, $feature_id)[0];
        if ($permissions['can_view'] == '0') {
            return $this->redirect(['humanresource/dashboard']);
        }
        $session_id = Yii::$app->Component->ActiveSession();
        if ($permissions['can_view'] == '0') {
            Yii::$app->session->setFlash('toast', 'Unauthorized access.');
            return $this->redirect(['students/index']);
        }

        $filter = [];
        $staff_list = [];

        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();

            if (isset($data['incoming'])) {
                // Search/filter staff attendance
                $user_role = filter_var($data['user_role'] ?? 0, FILTER_VALIDATE_INT);
                $department_id = filter_var($data['department_id'] ?? 0, FILTER_VALIDATE_INT);
                $date = date('Y-m-d', strtotime($data['attendance_date'] ?? date('Y-m-d')));

                if (!$user_role) {
                    if (Yii::$app->request->isAjax) {
                        Yii::$app->response->format = Response::FORMAT_HTML;
                        return '<div class="alert alert-danger">Please select a role.</div>';
                    }
                    Yii::$app->session->setFlash('toast', 'Please select a role.');
                    return $this->redirect(['humanresource/attendance']);
                }

                // Build query with filters
                $sql = "SELECT 
                            s.staff_id, 
                            CONCAT(s.first_name,' ',s.last_name) as staff_name,
                            dep.department_id,
                            dep.department_name, 
                            s.doj
                        FROM staff s
                        LEFT JOIN departments dep ON s.department_id = dep.department_id
                        WHERE s.role_id = :role_id
                        AND s.school_id = :school_id
                        AND (s.disable_id IS NULL OR s.disable_id = '')";

                $params = [
                    ':role_id' => $user_role,
                    ':school_id' => $this->school_id
                ];

                // Add department filter if selected
                if ($department_id > 0) {
                    $sql .= " AND s.department_id = :department_id";
                    $params[':department_id'] = $department_id;
                }

                $sql .= " ORDER BY dep.department_name, s.first_name ASC";

                $staff_list = Yii::$app->db->createCommand($sql)->bindValues($params)->queryAll();

                // Get existing attendance records for the selected date
                foreach ($staff_list as $key => &$staff) {
                    $staff_att = Yii::$app->db->createCommand(
                        "SELECT * FROM staff_attendance st_att 
                        WHERE st_att.staff_id > 0 
                        AND st_att.staff_id = :staff_id
                        AND st_att.attendance_date = :attendance_date
                        AND st_att.school_id = :school_id
                        LIMIT 1"
                    )->bindValues([
                        ':staff_id' => $staff['staff_id'],
                        ':attendance_date' => $date,
                        ':school_id' => $this->school_id
                    ])->queryOne();

                    if ($staff_att) {
                        $staff['attendance_id'] = $staff_att['attendance_id'];
                        $staff['attendance_type'] = $staff_att['attendance_type'];
                        $staff['attendance_date'] = $staff_att['attendance_date'];
                        $staff['check_in_time'] = $staff_att['check_in_time'] ?? '';
                        $staff['check_out_time'] = $staff_att['check_out_time'] ?? '';
                        $staff['comments'] = $staff_att['comments'] ?? '';
                    } else {
                        $staff['attendance_id'] = null;
                        $staff['attendance_type'] = 'present';
                        $staff['attendance_date'] = $date;
                        $staff['check_in_time'] = '';
                        $staff['check_out_time'] = '';
                        $staff['comments'] = '';
                    }
                }

                $filter['user_role'] = $user_role;
                $filter['department_id'] = $department_id;
                $filter['date'] = $date;

                // If AJAX request, return only the table container HTML
                if (Yii::$app->request->isAjax) {
                    return $this->renderPartial('_attendance_table', [
                        'can' => $permissions,
                        'staff_list' => $staff_list,
                        'filter' => $filter,
                        'date' => $date
                    ]);
                }
            } else if (isset($data['save_data'])) {
                // Save attendance data
                $transaction = Yii::$app->db->beginTransaction();
                try {
                    $total = filter_var($data['total'] ?? 0, FILTER_VALIDATE_INT);
                    $date = date('Y-m-d', strtotime($data['date'] ?? date('Y-m-d')));
                    $user_role = filter_var($data['user_role'] ?? 0, FILTER_VALIDATE_INT);
                    $department_id = filter_var($data['department_id'] ?? 0, FILTER_VALIDATE_INT);

                    if ($total <= 0) {
                        throw new \Exception('No staff members to save attendance for.');
                    }

                    $saved_count = 0;
                    $updated_count = 0;

                    for ($i = 1; $i <= $total; $i++) {
                        $staff_id = filter_var($data['staff_id' . $i] ?? 0, FILTER_VALIDATE_INT);
                        $attendance_id = filter_var($data['attendance_id' . $i] ?? 0, FILTER_VALIDATE_INT);
                        $attendance_type = $data['attendencetype' . $i] ?? 'present';
                        $check_in_time = trim($data['check_in_time' . $i] ?? '');
                        $check_out_time = trim($data['check_out_time' . $i] ?? '');
                        $comments = trim($data['comments' . $i] ?? '');

                        if (!$staff_id) {
                            continue;
                        }

                        // Validate attendance type
                        $allowed_types = ['present', 'late', 'absent', 'half_day', 'holiday'];
                        if (!in_array($attendance_type, $allowed_types)) {
                            $attendance_type = 'present';
                        }

                        // Convert time format if needed (HH:MM or HH:MM:SS)
                        $check_in = null;
                        $check_out = null;

                        if (!empty($check_in_time)) {
                            // Convert to TIME format (HH:MM:SS)
                            $check_in = date('H:i:s', strtotime($check_in_time));
                        }

                        if (!empty($check_out_time)) {
                            // Convert to TIME format (HH:MM:SS)
                            $check_out = date('H:i:s', strtotime($check_out_time));
                        }

                        $attendance_data = [
                            'staff_id' => $staff_id,
                            'attendance_date' => $date,
                            'attendance_type' => $attendance_type,
                            'check_in_time' => $check_in,
                            'check_out_time' => $check_out,
                            'comments' => $comments,
                            'session_id' => $session_id,
                            'school_id' => $this->school_id
                        ];

                        if ($attendance_id > 0) {
                            // Update existing attendance
                            Yii::$app->db->createCommand()->update(
                                'staff_attendance',
                                $attendance_data,
                                ['attendance_id' => $attendance_id, 'school_id' => $this->school_id]
                            )->execute();
                            $updated_count++;
                        } else {
                            // Insert new attendance
                            Yii::$app->db->createCommand()->insert('staff_attendance', $attendance_data)->execute();
                            $saved_count++;
                        }
                    }

                    $transaction->commit();

                    // Log activity
                    Yii::$app->Component->Activitylog(
                        'Marked staff attendance',
                        'create',
                        null,
                        'attendance',
                        [
                            'date' => $date,
                            'role' => $user_role,
                            'department' => $department_id,
                            'total_staff' => $total,
                            'saved' => $saved_count,
                            'updated' => $updated_count
                        ]
                    );

                    $message = "Attendance saved successfully! (Saved: {$saved_count}, Updated: {$updated_count})";

                    // If AJAX request, return JSON response
                    if (Yii::$app->request->isAjax) {
                        Yii::$app->response->format = Response::FORMAT_JSON;
                        return [
                            'success' => true,
                            'message' => $message,
                            'saved_count' => $saved_count,
                            'updated_count' => $updated_count
                        ];
                    }

                    Yii::$app->session->setFlash('toast', $message);
                    return $this->redirect(['humanresource/attendance']);
                } catch (\Exception $e) {
                    $transaction->rollBack();
                    $errorMessage = 'Error saving attendance: ' . $e->getMessage();

                    // If AJAX request, return JSON response
                    if (Yii::$app->request->isAjax) {
                        Yii::$app->response->format = Response::FORMAT_JSON;
                        Yii::$app->response->statusCode = 400;
                        return [
                            'success' => false,
                            'message' => $errorMessage,
                            'error' => $e->getMessage()
                        ];
                    }

                    Yii::$app->session->setFlash('toast', $errorMessage);
                    return $this->redirect(['humanresource/attendance']);
                }
            }
        }

        $roles = Yii::$app->db->createCommand('SELECT * FROM roles WHERE id != 4')->queryAll();
        $designation = Yii::$app->db->createCommand('SELECT * FROM designations')->queryAll();
        $department = Yii::$app->db->createCommand('SELECT * FROM departments')->queryAll();

        return $this->render('attendance', [
            'can' => $permissions,
            'roles' => $roles,
            'designations' => $designation,
            'departments' => $department,
            'staff_list' => $staff_list,
            'filter' => $filter
        ]);
    }
    public function actionPayroll()
    {
        $feature_id = $this->getFeatureId('Staff Payroll');
        $permissions = Yii::$app->Component->CheckPermissions(18, $feature_id)[0];
        if ($permissions['can_view'] == '0') {
            return $this->redirect(['humanresource/dashboard']);
        }
        $session_id = Yii::$app->Component->ActiveSession();

        if ($permissions['can_view'] == '0') {
            Yii::$app->session->setFlash('toast', 'Unauthorized access.');
            return $this->redirect(['site/index']);
        }

        $filter = [];
        $staff_list = [];

        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();

            if (isset($data['incoming'])) {
                // Validate inputs
                $user_role = filter_var($data['user_role'] ?? 0, FILTER_VALIDATE_INT);
                $year = filter_var($data['attendance_year'] ?? 0, FILTER_VALIDATE_INT);
                $month = filter_var($data['attendance_month'] ?? 0, FILTER_VALIDATE_INT);

                if (!$user_role || !$year || !$month) {
                    if (Yii::$app->request->isAjax) {
                        Yii::$app->response->format = Response::FORMAT_RAW;
                        Yii::$app->response->statusCode = 400;
                        return 'Invalid parameters provided';
                    }
                    Yii::$app->session->setFlash('toast', 'Invalid parameters');
                    return $this->redirect(['humanresource/payroll']);
                }

                // Get all enabled staff for the selected role with payroll status
                $staff_list = Yii::$app->db->createCommand("
                    SELECT 
                        s.staff_id, 
                        CONCAT(s.first_name, ' ', s.last_name) as staff_name,
                        s.email,
                        s.phone,
                        s.basic_salary,
                        r.name as role_name, 
                        dep.department_name, 
                        des.designation_name,
                        p.payroll_id,
                        p.basic_salary as payroll_basic_salary,
                        ct.type_name as contract_type_name,
                        sp.payroll_id as staff_payroll_id,
                        sp.status as payroll_status,
                        sp.net_salary,
                        sp.gross_salary,
                        sp.created_at as payroll_created_at,
                        sp.updated_at as payroll_updated_at,
                        CASE 
                            WHEN sp.payroll_id IS NOT NULL THEN sp.status
                            ELSE 'Not Generated'
                        END as status
                    FROM staff s
                    LEFT JOIN roles r ON r.id = s.role_id
                    LEFT JOIN departments dep ON s.department_id = dep.department_id
                    LEFT JOIN designations des ON s.designation_id = des.designation_id
                    LEFT JOIN payroll p ON p.staff_id = s.staff_id AND p.school_id = :school_id
                    LEFT JOIN contract_types ct ON ct.contract_id = p.contract_type
                    LEFT JOIN staff_payroll sp ON sp.staff_id = s.staff_id 
                        AND sp.month = :month 
                        AND sp.year = :year 
                        AND sp.school_id = :school_id
                    WHERE s.role_id = :role_id
                    AND s.school_id = :school_id
                    AND (s.disable_id IS NULL OR s.disable_id = '')
                    ORDER BY s.first_name ASC
                ")->bindValues([
                    ':role_id' => $user_role,
                    ':month' => $month,
                    ':year' => $year,
                    ':school_id' => $this->school_id
                ])->queryAll();

                $filter['user_role'] = $user_role;
                $filter['attendance_month'] = $month;
                $filter['attendance_year'] = $year;

                // Log activity
                Yii::$app->Component->Activitylog(
                    'Viewed payroll for role: ' . $user_role . ', Month: ' . $month . ', Year: ' . $year,
                    'view',
                    null,
                    'payroll',
                    ['role' => $user_role, 'month' => $month, 'year' => $year]
                );

                // If AJAX request, return HTML for table rows
                if (Yii::$app->request->isAjax) {
                    Yii::$app->response->format = Response::FORMAT_RAW;
                    return $this->renderPartial('_payroll_list', [
                        'staff_list' => $staff_list,
                        'filter' => $filter,
                        'permissions' => $permissions
                    ]);
                }
            }
        }

        // Get payroll statistics for dashboard
        $stats = $this->getPayrollStatistics();

        $roles = Yii::$app->db->createCommand("SELECT * FROM roles WHERE id != 4")->queryAll();
        $designation = Yii::$app->db->createCommand("SELECT * FROM designations")->queryAll();
        $department = Yii::$app->db->createCommand("SELECT * FROM departments")->queryAll();

        return $this->render('payroll', [
            'can' => $permissions,
            'roles' => $roles,
            'designations' => $designation,
            'departments' => $department,
            'staff_list' => $staff_list,
            'filter' => $filter,
            'stats' => $stats
        ]);
    }

    /**
     * Get comprehensive payroll statistics
     */
    private function getPayrollStatistics()
    {
        $current_month = date('m');
        $current_year = date('Y');

        // Total staff count
        $total_staff = Yii::$app->db->createCommand("
            SELECT COUNT(*) FROM staff 
            WHERE school_id = :school_id 
            AND (disable_id IS NULL OR disable_id = '')
        ")->bindValue(':school_id', $this->school_id)->queryScalar();

        // Current month payrolls
        $current_month_payrolls = Yii::$app->db->createCommand("
            SELECT COUNT(*) FROM staff_payroll 
            WHERE school_id = :school_id 
            AND month = :month 
            AND year = :year
        ")->bindValues([
            ':school_id' => $this->school_id,
            ':month' => $current_month,
            ':year' => $current_year
        ])->queryScalar();

        // Payroll by status
        $draft = Yii::$app->db->createCommand("
            SELECT COUNT(*) FROM staff_payroll 
            WHERE school_id = :school_id AND status = 'Draft'
        ")->bindValue(':school_id', $this->school_id)->queryScalar();

        $pending = Yii::$app->db->createCommand("
            SELECT COUNT(*) FROM staff_payroll 
            WHERE school_id = :school_id AND status = 'Pending Approval'
        ")->bindValue(':school_id', $this->school_id)->queryScalar();

        $approved = Yii::$app->db->createCommand("
            SELECT COUNT(*) FROM staff_payroll 
            WHERE school_id = :school_id AND status = 'Approved'
        ")->bindValue(':school_id', $this->school_id)->queryScalar();

        $paid = Yii::$app->db->createCommand("
            SELECT COUNT(*) FROM staff_payroll 
            WHERE school_id = :school_id AND status = 'Paid'
        ")->bindValue(':school_id', $this->school_id)->queryScalar();

        // Total payroll amount this month
        $total_payroll_amount = Yii::$app->db->createCommand("
            SELECT COALESCE(SUM(net_salary), 0) FROM staff_payroll 
            WHERE school_id = :school_id 
            AND month = :month 
            AND year = :year
        ")->bindValues([
            ':school_id' => $this->school_id,
            ':month' => $current_month,
            ':year' => $current_year
        ])->queryScalar();

        // Last generated payroll
        $last_payroll = Yii::$app->db->createCommand("
            SELECT created_at FROM staff_payroll 
            WHERE school_id = :school_id 
            ORDER BY created_at DESC 
            LIMIT 1
        ")->bindValue(':school_id', $this->school_id)->queryOne();

        // Allowances count
        $total_allowances = Yii::$app->db->createCommand("
            SELECT COUNT(DISTINCT type) FROM payroll_allowances 
            WHERE school_id = :school_id
        ")->bindValue(':school_id', $this->school_id)->queryScalar();

        // Deductions count
        $total_deductions = Yii::$app->db->createCommand("
            SELECT COUNT(DISTINCT type) FROM payroll_deductions 
            WHERE school_id = :school_id
        ")->bindValue(':school_id', $this->school_id)->queryScalar();

        return [
            'total_staff' => $total_staff,
            'current_month_payrolls' => $current_month_payrolls,
            'pending_generation' => $total_staff - $current_month_payrolls,
            'draft' => $draft,
            'pending_approval' => $pending,
            'approved' => $approved,
            'paid' => $paid,
            'total_payroll_amount' => $total_payroll_amount,
            'last_generated' => $last_payroll['created_at'] ?? null,
            'total_allowances' => $total_allowances,
            'total_deductions' => $total_deductions,
            'current_month' => $current_month,
            'current_year' => $current_year
        ];
    }
    public function actionGeneratepayroll()
    {
        $feature_id = $this->getFeatureId('Staff Payroll');
        $permissions = Yii::$app->Component->CheckPermissions(18, $feature_id)[0];
        if ($permissions['can_view'] == '0') {
            return $this->redirect(['humanresource/dashboard']);
        }
        $session_id = Yii::$app->Component->ActiveSession();

        if ($permissions['can_view'] == '0') {
            Yii::$app->session->setFlash('toast', 'Unauthorized access.');
            return $this->redirect(['site/index']);
        }

        $filter = [];
        $staff_list = [];

        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();

            if (isset($data['incoming'])) {
                $department_id = filter_var($data['department_id'] ?? 0, FILTER_VALIDATE_INT);
                $year = filter_var($data['attendanceYear'] ?? 0, FILTER_VALIDATE_INT);
                $month = filter_var($data['attendanceMonth'] ?? 0, FILTER_VALIDATE_INT);

                if (!$department_id || !$year || !$month) {
                    Yii::$app->session->setFlash('toast', 'Invalid parameters');
                    return $this->redirect(['humanresource/payroll']);
                }

                // Get payroll configuration settings
                $config = Yii::$app->db->createCommand("
                    SELECT * FROM payroll_configuration 
                    WHERE school_id = :school_id
                ")->bindValue(':school_id', $this->school_id)->queryOne();

                // Use defaults if no config exists
                if (!$config) {
                    $config = [
                        'include_allowances' => 1,
                        'include_deductions' => 1,
                        'include_attendance' => 1,
                        'include_leaves' => 1,
                        'deduct_for_absent' => 1,
                        'deduct_for_half_day' => 1,
                        'per_day_salary_divisor' => 30,
                        'half_day_deduction_percentage' => 50,
                        'working_days_per_month' => 26
                    ];
                }

                // Get all enabled staff for the selected department (INCLUDING those with payroll already generated)
                $staff_list = Yii::$app->db->createCommand("
                    SELECT 
                        s.staff_id, 
                        CONCAT(s.first_name, ' ', s.last_name) as staff_name,
                        s.email,
                        s.phone,
                        s.basic_salary,
                        r.name as role_name,
                        dep.department_name, 
                        des.designation_name,
                        p.payroll_id,
                        sp.payroll_id as existing_payroll_id,
                        sp.status as payroll_status
                    FROM staff s
                    LEFT JOIN roles r ON r.id = s.role_id
                    LEFT JOIN departments dep ON s.department_id = dep.department_id
                    LEFT JOIN designations des ON s.designation_id = des.designation_id
                    LEFT JOIN payroll p ON p.staff_id = s.staff_id AND p.school_id = :school_id
                    LEFT JOIN staff_payroll sp ON sp.staff_id = s.staff_id 
                        AND sp.month = :month 
                        AND sp.year = :year 
                        AND sp.school_id = :school_id
                    WHERE s.department_id = :department_id
                    AND s.school_id = :school_id
                    AND (s.disable_id IS NULL OR s.disable_id = '')
                    AND s.basic_salary>0
                    ORDER BY s.first_name ASC
                ")->bindValues([
                    ':department_id' => $department_id,
                    ':month' => $month,
                    ':year' => $year,
                    ':school_id' => $this->school_id
                ])->queryAll();

                // Get attendance data for each staff member if enabled
                if ($config['include_attendance']) {
                    $first_day = date('Y-m-01', strtotime("$year-$month-01"));
                    $last_day = date('Y-m-t', strtotime("$year-$month-01"));

                    foreach ($staff_list as &$staff) {
                        $attendance = Yii::$app->db->createCommand("
                            SELECT 
                                COUNT(*) as total_days,
                                SUM(CASE WHEN attendance_type = 'present' THEN 1 ELSE 0 END) as present,
                                SUM(CASE WHEN attendance_type = 'late' THEN 1 ELSE 0 END) as late,
                                SUM(CASE WHEN attendance_type = 'absent' THEN 1 ELSE 0 END) as absent,
                                SUM(CASE WHEN attendance_type = 'half_day' THEN 1 ELSE 0 END) as half_day,
                                SUM(CASE WHEN attendance_type = 'holiday' THEN 1 ELSE 0 END) as holiday
                            FROM staff_attendance
                            WHERE staff_id = :staff_id 
                            AND session_id = :session_id
                            AND school_id = :school_id
                            AND attendance_date BETWEEN :start_date AND :end_date
                        ")->bindValues([
                            ':staff_id' => $staff['staff_id'],
                            ':session_id' => $session_id,
                            ':school_id' => $this->school_id,
                            ':start_date' => $first_day,
                            ':end_date' => $last_day
                        ])->queryOne();

                        $staff['attendance'] = $attendance;
                    }
                }

                // Load existing payroll data for each staff member (if exists)
                foreach ($staff_list as &$staff) {
                    if (!empty($staff['existing_payroll_id'])) {
                        // Payroll exists - load full details with allowances and deductions
                        $payroll_id = $staff['existing_payroll_id'];

                        // Get allowances
                        $allowances = Yii::$app->db->createCommand("
                            SELECT * FROM payroll_allowances 
                            WHERE payroll_id = :payroll_id 
                            AND school_id = :school_id
                        ")->bindValues([
                            ':payroll_id' => $payroll_id,
                            ':school_id' => $this->school_id
                        ])->queryAll();

                        // Get deductions
                        $deductions = Yii::$app->db->createCommand("
                            SELECT * FROM payroll_deductions 
                            WHERE payroll_id = :payroll_id 
                            AND school_id = :school_id
                        ")->bindValues([
                            ':payroll_id' => $payroll_id,
                            ':school_id' => $this->school_id
                        ])->queryAll();

                        // Get full payroll details
                        $payroll_details = Yii::$app->db->createCommand("
                            SELECT * FROM staff_payroll 
                            WHERE payroll_id = :payroll_id 
                            AND school_id = :school_id
                        ")->bindValues([
                            ':payroll_id' => $payroll_id,
                            ':school_id' => $this->school_id
                        ])->queryOne();

                        $staff['existing_payroll'] = $payroll_details;
                        $staff['existing_payroll']['allowances'] = $allowances;
                        $staff['existing_payroll']['deductions'] = $deductions;
                    }
                }

                // Check if all staff have payroll (department is "locked")
                $total_staff = count($staff_list);
                $staff_with_payroll = 0;
                $has_any_payrolls = false;
                foreach ($staff_list as $staff) {
                    if (!empty($staff['existing_payroll_id'])) {
                        $staff_with_payroll++;
                        $has_any_payrolls = true;
                    }
                }
                $is_department_locked = ($total_staff > 0 && $staff_with_payroll === $total_staff);

                // Get allowance types if enabled
                $allowance_types = [];
                if ($config['include_allowances']) {
                    $allowance_types = Yii::$app->db->createCommand("
                        SELECT * FROM payroll_allowance_types 
                        WHERE school_id = :school_id AND is_active = 1
                        ORDER BY type_name ASC
                    ")->bindValue(':school_id', $this->school_id)->queryAll();
                }

                // Get deduction types if enabled
                $deduction_types = [];
                if ($config['include_deductions']) {
                    $deduction_types = Yii::$app->db->createCommand("
                        SELECT * FROM payroll_deduction_types 
                        WHERE school_id = :school_id AND is_active = 1
                        ORDER BY type_name ASC
                    ")->bindValue(':school_id', $this->school_id)->queryAll();
                }

                // Get department name for display and logging
                $department = Yii::$app->db->createCommand("
                    SELECT department_name FROM departments 
                    WHERE department_id = :department_id
                ")->bindValue(':department_id', $department_id)->queryScalar();

                $filter['department_id'] = $department_id;
                $filter['department_name'] = $department ?? 'Unknown';
                $filter['attendance_month'] = $month;
                $filter['attendance_year'] = $year;

                // Log activity
                Yii::$app->Component->Activitylog(
                    'Opened generate payroll for department: ' . ($department ?? 'Unknown'),
                    'view',
                    null,
                    'payroll',
                    ['department_id' => $department_id, 'department_name' => $department, 'month' => $month, 'year' => $year, 'staff_count' => count($staff_list)]
                );

                return $this->render('generate_payroll_form', [
                    'can' => $permissions,
                    'staff_list' => $staff_list,
                    'filter' => $filter,
                    'config' => $config,
                    'allowance_types' => $allowance_types,
                    'deduction_types' => $deduction_types,
                    'session_id' => $session_id,
                    'is_department_locked' => $is_department_locked,
                    'has_any_payrolls' => $has_any_payrolls
                ]);
            } else if (isset($data['save_payroll'])) {

                $transaction = Yii::$app->db->beginTransaction();

                try {
                    // Extract data
                    $staffPayrollId = $data['staff_payroll_id']; // If record already exists
                    $totalAllowance = $data['total_allowance'];
                    $totalDeduction = $data['total_deduction'];
                    $grossSalary = $data['gross_salary'];
                    $basic = $data['basic'];
                    $tax = $data['tax'];
                    $netSalary = $data['net_salary'];

                    $staffRole = $data['staff_payroll'];
                    $staffsId = $data['staffs_id'];
                    $month = $data['month'];
                    $year = $data['year'];
                    $status = $data['status'];

                    if ($staffPayrollId) {
                        // Update existing payroll
                        Yii::$app->db->createCommand()->update('staff_payroll', [
                            'staff_payroll_id' => $staffRole,
                            'staff_id' => $staffsId,
                            'month' => $month,
                            'year' => $year,
                            'basic_salary' => $basic,
                            'total_allowance' => $totalAllowance,
                            'total_deduction' => $totalDeduction,
                            'gross_salary' => $grossSalary,
                            'tax' => $tax,
                            'net_salary' => $netSalary,
                            'status' => $status,
                            'session_id' => $session_id,
                            'school_id' => $this->school_id,
                            'updated_at' => date('Y-m-d H:i:s'),
                        ], ['payroll_id' => $staffPayrollId])->execute();
                    } else {
                        // Insert new payroll
                        Yii::$app->db->createCommand()->insert('staff_payroll', [
                            'staff_payroll_id' => $staffRole,
                            'staff_id' => $staffsId,
                            'month' => $month,
                            'year' => $year,
                            'basic_salary' => $basic,
                            'total_allowance' => $totalAllowance,
                            'total_deduction' => $totalDeduction,
                            'gross_salary' => $grossSalary,
                            'tax' => $tax,
                            'net_salary' => $netSalary,
                            'status' => $status,
                            'session_id' => $session_id,
                            'school_id' => $this->school_id,
                            'created_at' => date('Y-m-d H:i:s'),
                        ])->execute();
                        $staffPayrollId = Yii::$app->db->getLastInsertID();
                    }

                    // Delete existing allowances and deductions to avoid duplicates
                    // We'll rebuild them from the form data
                    Yii::$app->db->createCommand()->delete('payroll_allowances', [
                        'payroll_id' => $staffPayrollId,
                        'school_id' => $this->school_id
                    ])->execute();

                    Yii::$app->db->createCommand()->delete('payroll_deductions', [
                        'payroll_id' => $staffPayrollId,
                        'school_id' => $this->school_id
                    ])->execute();

                    // Save allowances
                    $allowance_count = isset($data['allowance_count']) ? intval($data['allowance_count']) : 0;
                    $allowance_counter = 0;
                    $saved_allowance_ids = [];

                    while ($allowance_counter < $allowance_count) {
                        $allowance_id = isset($data['allowance_prev_id' . $allowance_counter]) ? $data['allowance_prev_id' . $allowance_counter] : '';
                        $allowance_type = isset($data['allowance_type' . $allowance_counter]) ? trim($data['allowance_type' . $allowance_counter]) : '';
                        $allowance_amount = isset($data['allowance_amount' . $allowance_counter]) ? floatval($data['allowance_amount' . $allowance_counter]) : 0;

                        if (!empty($allowance_type) && $allowance_amount > 0) {
                            Yii::$app->db->createCommand()->insert('payroll_allowances', [
                                'payroll_id' => $staffPayrollId,
                                'type' => $allowance_type,
                                'amount' => $allowance_amount,
                                'school_id' => $this->school_id,
                            ])->execute();

                            if (!empty($allowance_id)) {
                                $saved_allowance_ids[] = $allowance_id;
                            }
                        }
                        $allowance_counter++;
                    }

                    // Save deductions
                    $deduction_count = isset($data['deduction_count']) ? intval($data['deduction_count']) : 0;
                    if (empty($deduction_count)) {
                        // Try alternative spelling
                        $deduction_count = isset($data['decuction_count']) ? intval($data['decuction_count']) : 0;
                    }

                    $deduction_counter = 0;
                    $saved_deduction_ids = [];

                    while ($deduction_counter < $deduction_count) {
                        $deduction_id = isset($data['deduction_prev_id' . $deduction_counter]) ? $data['deduction_prev_id' . $deduction_counter] : '';
                        $deduction_type = isset($data['deduction_type' . $deduction_counter]) ? trim($data['deduction_type' . $deduction_counter]) : '';
                        $deduction_amount = isset($data['deduction_amount' . $deduction_counter]) ? floatval($data['deduction_amount' . $deduction_counter]) : 0;

                        if (!empty($deduction_type) && $deduction_amount > 0) {
                            Yii::$app->db->createCommand()->insert('payroll_deductions', [
                                'payroll_id' => $staffPayrollId,
                                'type' => $deduction_type,
                                'amount' => $deduction_amount,
                                'school_id' => $this->school_id,
                            ])->execute();

                            if (!empty($deduction_id)) {
                                $saved_deduction_ids[] = $deduction_id;
                            }
                        }
                        $deduction_counter++;
                    }

                    $transaction->commit();

                    // Get staff name for logging
                    $staff = Yii::$app->db->createCommand("
                        SELECT CONCAT(first_name, ' ', last_name) as staff_name 
                        FROM staff 
                        WHERE staff_id = :staff_id AND school_id = :school_id
                    ")->bindValues([
                        ':staff_id' => $staffsId,
                        ':school_id' => $this->school_id
                    ])->queryScalar();

                    // Determine if this was an update or create
                    $wasUpdate = !empty($data['staff_payroll_id']);
                    $payrollIdForLog = $wasUpdate ? $data['staff_payroll_id'] : $staffPayrollId;

                    // Log activity
                    Yii::$app->Component->Activitylog(
                        ($wasUpdate ? 'Updated' : 'Created') . ' payroll for: ' . ($staff ?? 'Staff ID: ' . $staffsId) . ' (Month: ' . $month . '/' . $year . ')',
                        $wasUpdate ? 'update' : 'create',
                        $payrollIdForLog,
                        'payroll',
                        [
                            'staff_id' => $staffsId,
                            'month' => $month,
                            'year' => $year,
                            'basic_salary' => $basic,
                            'total_allowance' => $totalAllowance,
                            'total_deduction' => $totalDeduction,
                            'gross_salary' => $grossSalary,
                            'net_salary' => $netSalary,
                            'allowances_count' => $allowance_count,
                            'deductions_count' => $deduction_count,
                            'status' => $status
                        ]
                    );

                    // Set flash message for the session
                    Yii::$app->session->setFlash('toast', 'Payroll saved successfully!');
                    return $this->redirect(['humanresource/generatepayroll']);
                } catch (\Exception $e) {
                    $transaction->rollBack();
                    Yii::error('Error saving payroll: ' . $e->getMessage());
                    Yii::$app->session->setFlash('toast', 'Internal Exception: ' . $e->getMessage());
                    return $this->redirect(['humanresource/generatepayroll']);
                }
            }
        }


        $designation = Yii::$app->db->createCommand('SELECT * FROM designations')->queryAll();
        $department = Yii::$app->db->createCommand('SELECT * FROM departments')->queryAll();

        $roles = Yii::$app->db->createCommand('SELECT * FROM roles WHERE id!=4')->queryAll();
        $staff_list = [];

        foreach ($roles as $role) {
            $info['id']  = $role['id'];
            $info['name'] = $role['name'];
            $sql = "SELECT s.staff_id, CONCAT(s.first_name,' ',s.last_name) as staff_name, s.email, 
                        r.name as role_name, dep.department_name, des.designation_name, s.phone,
                        p.payroll_id,p.epfno, p.basic_salary, ct.type_name
                        FROM staff s LEFT JOIN payroll p ON (p.staff_id = s.staff_id) 
                        LEFT JOIN contract_types ct ON (ct.contract_id = p.contract_type) 
                        LEFT JOIN departments dep on (s.department_id=dep.department_id) 
                        LEFT JOIN roles r ON (r.id = s.role_id) 
                        LEFT JOIN designations des ON (des.designation_id = s.designation_id) 
                        WHERE (s.role_id='" . $role['id'] . "') 
                        AND s.school_id = '" . $this->school_id . "'";
            $staff_info  = Yii::$app->db->createCommand($sql)->queryAll();
            foreach ($staff_info as &$staff) {
                $id = $staff['staff_id'];
                $staff_payroll = Yii::$app->db->createCommand(
                    "SELECT p.*
                            FROM staff_payroll p
                            WHERE p.staff_id = $id
                            AND p.session_id = $session_id
                            ORDER BY p.created_at DESC"
                )->queryOne();
                if ($staff_payroll) {
                    $payroll_id = $staff_payroll['payroll_id'];
                    $payroll_allowances =
                        Yii::$app->db->createCommand(
                            "SELECT * FROM `payroll_allowances` WHERE payroll_id = $payroll_id"
                        )->queryAll();
                    $staff_payroll['payroll_allowances'] = $payroll_allowances;
                    $payroll_deductions =
                        Yii::$app->db->createCommand(
                            "SELECT * FROM `payroll_deductions` WHERE payroll_id = $payroll_id"
                        )->queryAll();
                    $staff_payroll['payroll_deductions'] = $payroll_deductions;
                    $staff['staff_payroll'] = $staff_payroll;
                }
            }
            $info['users'] = $staff_info;
            $staff_list[] = $info;
        }
        // echo json_encode($staff_list[3]);
        // exit;




        return $this->render('generatepayroll', [
            'can' => $permissions,
            'roles' => $roles,
            'designations' => $designation,
            'departments' => $department,
            'staff_list' => $staff_list,
            'filter' => $filter
        ]);
    }
    public function actionSavepayrollbulk()
    {
        Yii::$app->response->format = Response::FORMAT_RAW;

        if (!Yii::$app->request->isPost) {
            Yii::$app->response->statusCode = 400;
            return 'Invalid request method';
        }

        $feature_id = $this->getFeatureId('Staff Payroll');
        $permissions = Yii::$app->Component->CheckPermissions(18, $feature_id)[0];
        if ($permissions['can_view'] == '0') {
            return $this->redirect(['humanresource/dashboard']);
        }
        $session_id = Yii::$app->Component->ActiveSession();

        if ($permissions['can_add'] == '0') {
            Yii::$app->response->statusCode = 403;
            return 'Unauthorized access';
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $data = Yii::$app->request->post();

            // Validate inputs
            $month = filter_var($data['month'] ?? 0, FILTER_VALIDATE_INT);
            $year = filter_var($data['year'] ?? 0, FILTER_VALIDATE_INT);
            $staffData = $data['staff'] ?? [];

            if (!$month || !$year || empty($staffData)) {
                Yii::$app->response->statusCode = 400;
                return 'Invalid data provided';
            }

            $created_count = 0;
            $updated_count = 0;
            $errors = [];

            foreach ($staffData as $staff) {
                try {
                    $basic_salary = floatval($staff['basic_salary'] ?? 0);
                    $gross_salary = floatval($staff['gross_salary'] ?? 0);
                    $net_salary = floatval($staff['net_salary'] ?? 0);
                    $staff_id = filter_var($staff['staff_id'] ?? 0, FILTER_VALIDATE_INT);

                    if (!$staff_id) {
                        continue;
                    }

                    // Collect individual allowances from form
                    $allowancesList = [];
                    $totalAllowances = 0;

                    // HRA, Medical, Transport
                    if (isset($staff['allowance_hra']) && $staff['allowance_hra'] > 0) {
                        $allowancesList[] = ['type' => 'House Rent Allowance (HRA)', 'amount' => floatval($staff['allowance_hra'])];
                        $totalAllowances += floatval($staff['allowance_hra']);
                    }
                    if (isset($staff['allowance_medical']) && $staff['allowance_medical'] > 0) {
                        $allowancesList[] = ['type' => 'Medical Allowance', 'amount' => floatval($staff['allowance_medical'])];
                        $totalAllowances += floatval($staff['allowance_medical']);
                    }
                    if (isset($staff['allowance_transport']) && $staff['allowance_transport'] > 0) {
                        $allowancesList[] = ['type' => 'Transport Allowance', 'amount' => floatval($staff['allowance_transport'])];
                        $totalAllowances += floatval($staff['allowance_transport']);
                    }

                    // Collect individual deductions from form
                    $deductionsList = [];
                    $totalDeductions = 0;

                    // Loop through all staff fields to find deduction_* fields
                    foreach ($staff as $key => $value) {
                        if (strpos($key, 'deduction_') === 0 && $value > 0) {
                            // Convert slug to readable name
                            $deductionName = str_replace('_', ' ', substr($key, 10)); // Remove 'deduction_' prefix
                            $deductionName = ucwords($deductionName); // Capitalize words

                            $deductionsList[] = ['type' => $deductionName, 'amount' => floatval($value)];
                            $totalDeductions += floatval($value);
                        }
                    }

                    // Step 1: Check if record exists in payroll table, if not create it
                    $payroll_master_id = Yii::$app->db->createCommand("
                        SELECT payroll_id FROM payroll 
                        WHERE staff_id = :staff_id 
                        AND school_id = :school_id
                    ")->bindValues([
                        ':staff_id' => $staff_id,
                        ':school_id' => $this->school_id
                    ])->queryScalar();

                    if (!$payroll_master_id) {
                        // Insert into payroll table if not exists
                        Yii::$app->db->createCommand()->insert('payroll', [
                            'staff_id' => $staff_id,
                            'basic_salary' => $basic_salary,
                            'school_id' => $this->school_id,
                            'created_at' => date('Y-m-d H:i:s')
                        ])->execute();

                        $payroll_master_id = Yii::$app->db->getLastInsertID();
                    }

                    // Step 2: Check if staff_payroll record exists for this month/year
                    $existing_staff_payroll = Yii::$app->db->createCommand("
                        SELECT payroll_id FROM staff_payroll 
                        WHERE staff_id = :staff_id 
                        AND month = :month 
                        AND year = :year 
                        AND school_id = :school_id
                    ")->bindValues([
                        ':staff_id' => $staff_id,
                        ':month' => $month,
                        ':year' => $year,
                        ':school_id' => $this->school_id
                    ])->queryScalar();

                    // Prepare staff_payroll data
                    $staffPayrollData = [
                        'staff_payroll_id' => $payroll_master_id,
                        'staff_id' => $staff_id,
                        'month' => $month,
                        'year' => $year,
                        'basic_salary' => $basic_salary,
                        'total_allowance' => $totalAllowances,
                        'total_deduction' => $totalDeductions,
                        'gross_salary' => $gross_salary,
                        'net_salary' => $net_salary,
                        'status' => 'Draft',
                        'session_id' => $session_id,
                        'school_id' => $this->school_id
                    ];

                    $payroll_id_to_use = null;

                    if ($existing_staff_payroll) {
                        // Update existing staff_payroll record
                        Yii::$app->db->createCommand()->update(
                            'staff_payroll',
                            $staffPayrollData,
                            ['payroll_id' => $existing_staff_payroll]
                        )->execute();
                        $payroll_id_to_use = $existing_staff_payroll;
                        $updated_count++;

                        // Delete old allowances and deductions before inserting new ones
                        Yii::$app->db->createCommand()->delete('payroll_allowances', [
                            'payroll_id' => $existing_staff_payroll,
                            'school_id' => $this->school_id
                        ])->execute();

                        Yii::$app->db->createCommand()->delete('payroll_deductions', [
                            'payroll_id' => $existing_staff_payroll,
                            'school_id' => $this->school_id
                        ])->execute();

                        // Log activity
                        Yii::$app->Component->Activitylog(
                            'Updated bulk payroll for staff ID: ' . $staff_id,
                            'update',
                            $existing_staff_payroll,
                            'payroll',
                            ['month' => $month, 'year' => $year, 'net_salary' => $net_salary]
                        );
                    } else {
                        // Insert new staff_payroll record
                        $staffPayrollData['created_at'] = date('Y-m-d H:i:s');
                        Yii::$app->db->createCommand()->insert('staff_payroll', $staffPayrollData)->execute();
                        $payroll_id_to_use = Yii::$app->db->getLastInsertID();
                        $created_count++;

                        // Log activity
                        Yii::$app->Component->Activitylog(
                            'Created bulk payroll for staff ID: ' . $staff_id,
                            'create',
                            $payroll_id_to_use,
                            'payroll',
                            ['month' => $month, 'year' => $year, 'net_salary' => $net_salary]
                        );
                    }

                    // Step 3: Insert individual allowances
                    foreach ($allowancesList as $allowance) {
                        Yii::$app->db->createCommand()->insert('payroll_allowances', [
                            'payroll_id' => $payroll_id_to_use,
                            'type' => $allowance['type'],
                            'amount' => $allowance['amount'],
                            'school_id' => $this->school_id
                        ])->execute();
                    }

                    // Step 4: Insert individual deductions
                    foreach ($deductionsList as $deduction) {
                        Yii::$app->db->createCommand()->insert('payroll_deductions', [
                            'payroll_id' => $payroll_id_to_use,
                            'type' => $deduction['type'],
                            'amount' => $deduction['amount'],
                            'school_id' => $this->school_id
                        ])->execute();
                    }
                } catch (\Exception $e) {
                    $errors[] = 'Staff ' . ($staff['staff_id'] ?? 'unknown') . ': ' . $e->getMessage();
                }
            }

            $transaction->commit();

            $message = "Payroll generated successfully! Created: {$created_count}, Updated: {$updated_count}";
            if (!empty($errors)) {
                $message .= " | Errors: " . implode(', ', array_slice($errors, 0, 3));
            }

            return $message;
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error('Bulk Payroll Generation Error: ' . $e->getMessage());
            Yii::$app->response->statusCode = 500;
            return 'Failed to generate payroll: ' . $e->getMessage();
        }
    }

    /**
     * Update payroll status (Draft, Pending Approval, Approved, Paid, Rejected)
     */
    public function actionUpdatepayrollstatus()
    {
        Yii::$app->response->format = Response::FORMAT_RAW;

        if (!Yii::$app->request->isPost) {
            Yii::$app->response->statusCode = 400;
            return 'Invalid request method';
        }

        $feature_id = $this->getFeatureId('Staff Payroll');
        $permissions = Yii::$app->Component->CheckPermissions(18, $feature_id)[0];
        if ($permissions['can_view'] == '0') {
            return $this->redirect(['humanresource/dashboard']);
        }
        if ($permissions['can_edit'] == '0') {
            Yii::$app->response->statusCode = 403;
            return 'Unauthorized access';
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $data = Yii::$app->request->post();

            $payroll_id = filter_var($data['payroll_id'] ?? 0, FILTER_VALIDATE_INT);
            $department_id = filter_var($data['department_id'] ?? 0, FILTER_VALIDATE_INT);
            $month = filter_var($data['month'] ?? 0, FILTER_VALIDATE_INT);
            $year = filter_var($data['year'] ?? 0, FILTER_VALIDATE_INT);
            $status = $data['status'] ?? '';
            $remarks = $data['remarks'] ?? '';

            // Validate status
            $allowed_statuses = ['Draft', 'Pending Approval', 'Approved', 'Paid', 'Rejected'];
            if (!in_array($status, $allowed_statuses)) {
                Yii::$app->response->statusCode = 400;
                return 'Invalid status';
            }

            // Check if this is a bulk department update
            if ($department_id > 0 && $month > 0 && $year > 0 && $status === 'Pending Approval') {
                // Bulk update for department
                if (!$month || !$year) {
                    Yii::$app->response->statusCode = 400;
                    return 'Invalid parameters: Month and Year are required';
                }

                // Get all Draft payrolls for the department
                $payrolls = Yii::$app->db->createCommand("
                    SELECT sp.*, CONCAT(s.first_name, ' ', s.last_name) as staff_name, s.department_id
                    FROM staff_payroll sp
                    JOIN staff s ON sp.staff_id = s.staff_id
                    WHERE s.department_id = :department_id
                    AND sp.month = :month
                    AND sp.year = :year
                    AND sp.status = 'Draft'
                    AND sp.school_id = :school_id
                ")->bindValues([
                    ':department_id' => $department_id,
                    ':month' => $month,
                    ':year' => $year,
                    ':school_id' => $this->school_id
                ])->queryAll();

                if (empty($payrolls)) {
                    Yii::$app->response->statusCode = 400;
                    return 'No Draft payrolls found for the selected department and period. All payrolls may already be sent for approval.';
                }

                // Get department name
                $department = Yii::$app->db->createCommand("
                    SELECT department_name FROM departments WHERE department_id = :id
                ")->bindValue(':id', $department_id)->queryScalar();

                // Update all payrolls to Pending Approval
                $updated_count = 0;
                foreach ($payrolls as $payroll) {
                    Yii::$app->db->createCommand()->update('staff_payroll', [
                        'status' => 'Pending Approval',
                        'updated_at' => date('Y-m-d H:i:s')
                    ], [
                        'payroll_id' => $payroll['payroll_id'],
                        'school_id' => $this->school_id
                    ])->execute();
                    $updated_count++;

                    // Log individual update
                    Yii::$app->Component->Activitylog(
                        'Sent payroll for approval: ' . $payroll['staff_name'] . ' (Dept: ' . ($department ?? 'Unknown') . ', Month: ' . $month . '/' . $year . ')',
                        'update',
                        $payroll['payroll_id'],
                        'payroll',
                        [
                            'action' => 'send_for_approval',
                            'department_id' => $department_id,
                            'department_name' => $department,
                            'staff_id' => $payroll['staff_id'],
                            'month' => $month,
                            'year' => $year,
                            'previous_status' => 'Draft',
                            'new_status' => 'Pending Approval',
                            'remarks' => $remarks
                        ]
                    );
                }

                // Log department summary
                Yii::$app->Component->Activitylog(
                    'Sent ' . $updated_count . ' payroll(s) for approval: ' . ($department ?? 'Unknown') . ' (Month: ' . $month . '/' . $year . ')',
                    'update',
                    null,
                    'payroll',
                    [
                        'action' => 'bulk_send_for_approval',
                        'department_id' => $department_id,
                        'department_name' => $department,
                        'month' => $month,
                        'year' => $year,
                        'updated_count' => $updated_count,
                        'remarks' => $remarks
                    ]
                );

                $transaction->commit();

                return 'Successfully sent ' . $updated_count . ' payroll(s) for approval!';
            }

            // Individual payroll update (existing logic)
            if (!$payroll_id) {
                Yii::$app->response->statusCode = 400;
                return 'Invalid payroll ID or missing department/month/year for bulk update';
            }

            // Get payroll details with staff and department info
            $payroll = Yii::$app->db->createCommand("
                SELECT sp.*, s.department_id, s.role_id as staff_role_id
                FROM staff_payroll sp
                JOIN staff s ON sp.staff_id = s.staff_id
                WHERE sp.payroll_id = :payroll_id 
                AND sp.school_id = :school_id
            ")->bindValues([
                ':payroll_id' => $payroll_id,
                ':school_id' => $this->school_id
            ])->queryOne();

            if (!$payroll) {
                Yii::$app->response->statusCode = 404;
                return 'Payroll not found';
            }

            // Check approval permissions for status changes that require approval
            if (in_array($status, ['Approved', 'Rejected'])) {
                // Get current user's role
                $user_array = Yii::$app->session->get('user_array');
                $current_user_role = $user_array['role_id'] ?? null;

                if (!$current_user_role) {
                    Yii::$app->response->statusCode = 403;
                    return 'User role not found. Please login again.';
                }

                // Check if there's an approval configuration for this department or all departments
                $approval_config = Yii::$app->db->createCommand("
                    SELECT * FROM payroll_approval_config 
                    WHERE is_active = 1
                    AND approver_role_id = :role_id
                    AND school_id = :school_id
                    AND (
                        department_id = 0 
                        OR department_id = :department_id
                    )
                    ORDER BY department_id DESC
                    LIMIT 1
                ")->bindValues([
                    ':role_id' => $current_user_role,
                    ':department_id' => $payroll['department_id'],
                    ':school_id' => $this->school_id
                ])->queryOne();

                if (!$approval_config) {
                    Yii::$app->response->statusCode = 403;
                    return 'You do not have permission to approve/reject payroll. Please configure approval settings first.';
                }

                // Check if payroll is in Pending Approval status
                if ($payroll['status'] != 'Pending Approval') {
                    Yii::$app->response->statusCode = 400;
                    return 'Only payrolls with "Pending Approval" status can be approved or rejected.';
                }
            }

            // Restrict status changes: Only allow Draft -> Pending Approval
            if ($status !== $payroll['status']) {
                // Status is changing - validate the transition
                if ($payroll['status'] !== 'Draft' || $status !== 'Pending Approval') {
                    Yii::$app->response->statusCode = 400;
                    return 'You can only change status from Draft to Pending Approval. Current status: ' . $payroll['status'];
                }
            }

            // Update payroll status
            Yii::$app->db->createCommand()->update('staff_payroll', [
                'status' => $status,
                'updated_at' => date('Y-m-d H:i:s')
            ], [
                'payroll_id' => $payroll_id,
                'school_id' => $this->school_id
            ])->execute();

            $transaction->commit();

            // Log activity
            Yii::$app->Component->Activitylog(
                'Updated payroll status to: ' . $status,
                'update',
                $payroll_id,
                'payroll',
                ['status' => $status, 'remarks' => $remarks]
            );

            return 'Payroll status updated to ' . $status . ' successfully!';
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error('Update Payroll Status Error: ' . $e->getMessage());
            Yii::$app->response->statusCode = 500;
            return 'Failed to update payroll status: ' . $e->getMessage();
        }
    }

    /**
     * Bulk update payroll status (Approve/Reject multiple payrolls)
     */
    public function actionBulkupdatepayrollstatus()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isPost) {
            return ['success' => false, 'message' => 'Invalid request method'];
        }

        $feature_id = $this->getFeatureId('Staff Payroll');
        $permissions = Yii::$app->Component->CheckPermissions(18, $feature_id)[0];
        if ($permissions['can_view'] == '0') {
            return $this->redirect(['humanresource/dashboard']);
        }
        if ($permissions['can_edit'] == '0') {
            return ['success' => false, 'message' => 'Unauthorized access'];
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $data = Yii::$app->request->post();

            $payroll_ids = $data['payroll_ids'] ?? [];
            $status = $data['status'] ?? '';
            $remarks = trim($data['remarks'] ?? '');

            // Validate inputs
            if (empty($payroll_ids) || !is_array($payroll_ids)) {
                return ['success' => false, 'message' => 'Invalid payroll IDs provided'];
            }

            $allowed_statuses = ['Approved', 'Rejected'];
            if (!in_array($status, $allowed_statuses)) {
                return ['success' => false, 'message' => 'Invalid status. Only Approved or Rejected are allowed.'];
            }

            // Get current user's role for permission check
            $user_array = Yii::$app->session->get('user_array');
            $current_user_role = $user_array['role_id'] ?? null;

            if (!$current_user_role) {
                return ['success' => false, 'message' => 'User role not found. Please login again.'];
            }

            // Get all payrolls with their department info
            $placeholders = [];
            $params = [':school_id' => $this->school_id];
            foreach ($payroll_ids as $idx => $id) {
                $placeholder = ':id' . $idx;
                $placeholders[] = $placeholder;
                $params[$placeholder] = filter_var($id, FILTER_VALIDATE_INT);
            }

            $payrolls = Yii::$app->db->createCommand("
                SELECT sp.*, s.department_id, s.role_id as staff_role_id,
                       CONCAT(s.first_name, ' ', s.last_name) as staff_name
                FROM staff_payroll sp
                JOIN staff s ON sp.staff_id = s.staff_id
                WHERE sp.payroll_id IN (" . implode(',', $placeholders) . ")
                AND sp.school_id = :school_id
                AND sp.status = 'Pending Approval'
            ")->bindValues($params)->queryAll();

            if (empty($payrolls)) {
                return ['success' => false, 'message' => 'No payrolls found with "Pending Approval" status'];
            }

            // Group payrolls by department for permission checking
            $departments = array_unique(array_column($payrolls, 'department_id'));
            $updated_count = 0;
            $skipped_count = 0;
            $errors = [];

            foreach ($payrolls as $payroll) {
                // Check approval permissions for each payroll's department
                $approval_config = Yii::$app->db->createCommand("
                    SELECT * FROM payroll_approval_config 
                    WHERE is_active = 1
                    AND approver_role_id = :role_id
                    AND school_id = :school_id
                    AND (
                        department_id = 0 
                        OR department_id = :department_id
                    )
                    ORDER BY department_id DESC
                    LIMIT 1
                ")->bindValues([
                    ':role_id' => $current_user_role,
                    ':department_id' => $payroll['department_id'],
                    ':school_id' => $this->school_id
                ])->queryOne();

                if (!$approval_config) {
                    $skipped_count++;
                    $errors[] = 'No permission for: ' . $payroll['staff_name'];
                    continue;
                }

                // Update payroll status
                Yii::$app->db->createCommand()->update('staff_payroll', [
                    'status' => $status,
                    'updated_at' => date('Y-m-d H:i:s')
                ], [
                    'payroll_id' => $payroll['payroll_id'],
                    'school_id' => $this->school_id
                ])->execute();

                $updated_count++;

                // Log individual update
                Yii::$app->Component->Activitylog(
                    'Bulk ' . ($status === 'Approved' ? 'approved' : 'rejected') . ' payroll: ' . $payroll['staff_name'],
                    'update',
                    $payroll['payroll_id'],
                    'payroll',
                    [
                        'action' => 'bulk_' . strtolower($status),
                        'staff_id' => $payroll['staff_id'],
                        'department_id' => $payroll['department_id'],
                        'status' => $status,
                        'remarks' => $remarks
                    ]
                );
            }

            $transaction->commit();

            // Log summary activity
            Yii::$app->Component->Activitylog(
                'Bulk ' . ($status === 'Approved' ? 'approved' : 'rejected') . ' ' . $updated_count . ' payroll(s)',
                'update',
                null,
                'payroll',
                [
                    'action' => 'bulk_' . strtolower($status),
                    'updated_count' => $updated_count,
                    'skipped_count' => $skipped_count,
                    'status' => $status,
                    'remarks' => $remarks
                ]
            );

            $message = 'Successfully ' . ($status === 'Approved' ? 'approved' : 'rejected') . ' ' . $updated_count . ' payroll(s)!';
            if ($skipped_count > 0) {
                $message .= ' (' . $skipped_count . ' skipped due to permission issues)';
            }

            return [
                'success' => true,
                'message' => $message,
                'updated_count' => $updated_count,
                'skipped_count' => $skipped_count
            ];
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error('Bulk Update Payroll Status Error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to update payroll statuses: ' . $e->getMessage()];
        }
    }

    /**
     * Unlock payroll for editing
     */
    public function actionUnlockpayroll()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isPost) {
            return ['success' => false, 'message' => 'Invalid request method'];
        }

        $feature_id = $this->getFeatureId('Staff Payroll');
        $permissions = Yii::$app->Component->CheckPermissions(18, $feature_id)[0];
        if ($permissions['can_view'] == '0') {
            return $this->redirect(['humanresource/dashboard']);
        }
        if ($permissions['can_edit'] == '0') {
            return ['success' => false, 'message' => 'Unauthorized access - Edit permission required'];
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $data = Yii::$app->request->post();

            $payroll_id = filter_var($data['payroll_id'] ?? 0, FILTER_VALIDATE_INT);
            $staff_id = filter_var($data['staff_id'] ?? 0, FILTER_VALIDATE_INT);
            $department_id = filter_var($data['department_id'] ?? 0, FILTER_VALIDATE_INT);
            $month = filter_var($data['month'] ?? 0, FILTER_VALIDATE_INT);
            $year = filter_var($data['year'] ?? 0, FILTER_VALIDATE_INT);
            $reason = trim($data['reason'] ?? '');

            if (empty($reason) || strlen($reason) < 10) {
                return ['success' => false, 'message' => 'Reason for unlock is required (minimum 10 characters)'];
            }

            // Get current user info
            $user_array = Yii::$app->session->get('user_array');
            $current_user_id = $user_array['id'] ?? null;
            $current_user_name = ($user_array['first_name'] ?? '') . ' ' . ($user_array['last_name'] ?? '');

            // Check if this is department-level unlock
            if ($department_id > 0 && $month > 0 && $year > 0) {
                // Department-level unlock - unlock all payrolls in the department for the month/year
                if (!$month || !$year) {
                    return ['success' => false, 'message' => 'Invalid parameters: Month and Year are required'];
                }

                // Get all payrolls for the department
                $payrolls = Yii::$app->db->createCommand("
                    SELECT sp.*, CONCAT(s.first_name, ' ', s.last_name) as staff_name, s.department_id
                    FROM staff_payroll sp
                    JOIN staff s ON sp.staff_id = s.staff_id
                    WHERE s.department_id = :department_id
                    AND sp.month = :month
                    AND sp.year = :year
                    AND sp.school_id = :school_id
                ")->bindValues([
                    ':department_id' => $department_id,
                    ':month' => $month,
                    ':year' => $year,
                    ':school_id' => $this->school_id
                ])->queryAll();

                if (empty($payrolls)) {
                    return ['success' => false, 'message' => 'No payrolls found for the selected department and period'];
                }

                // Get department name
                $department = Yii::$app->db->createCommand("
                    SELECT department_name FROM departments WHERE department_id = :id
                ")->bindValue(':id', $department_id)->queryScalar();

                // Calculate department totals
                $total_employees = count($payrolls);
                $total_basic_salary = 0;
                $total_net_salary = 0;

                foreach ($payrolls as $payroll) {
                    $total_basic_salary += floatval($payroll['basic_salary'] ?? 0);
                    $total_net_salary += floatval($payroll['net_salary'] ?? 0);
                }

                // Log the unlock action with department summary
                $log_message = sprintf(
                    'Unlocked department payroll for editing: %s (Month: %d/%d) - Total Employees: %d, Total Basic Salary: %s, Total Net Salary: %s',
                    $department ?? 'Unknown',
                    $month,
                    $year,
                    $total_employees,
                    number_format($total_basic_salary, 2),
                    number_format($total_net_salary, 2)
                );

                // Log individual payroll unlocks
                foreach ($payrolls as $payroll) {
                    Yii::$app->Component->Activitylog(
                        'Unlocked department payroll for editing: ' . $payroll['staff_name'] . ' (Dept: ' . ($department ?? 'Unknown') . ', Month: ' . $month . '/' . $year . ')',
                        'update',
                        $payroll['payroll_id'],
                        'payroll',
                        [
                            'action' => 'unlock_department',
                            'department_id' => $department_id,
                            'department_name' => $department,
                            'staff_id' => $payroll['staff_id'],
                            'month' => $month,
                            'year' => $year,
                            'reason' => $reason,
                            'unlocked_by' => $current_user_id,
                            'unlocked_by_name' => $current_user_name,
                            'previous_status' => $payroll['status']
                        ]
                    );
                }

                // Log department summary
                Yii::$app->Component->Activitylog(
                    $log_message,
                    'update',
                    null,
                    'payroll',
                    [
                        'action' => 'unlock_department_summary',
                        'department_id' => $department_id,
                        'department_name' => $department,
                        'month' => $month,
                        'year' => $year,
                        'total_employees' => $total_employees,
                        'total_basic_salary' => $total_basic_salary,
                        'total_net_salary' => $total_net_salary,
                        'reason' => $reason,
                        'unlocked_by' => $current_user_id,
                        'unlocked_by_name' => $current_user_name
                    ]
                );

                $transaction->commit();

                return [
                    'success' => true,
                    'message' => 'Department payroll unlocked successfully. ' . $total_employees . ' payroll record(s) are now editable.',
                    'unlocked' => true,
                    'department_id' => $department_id,
                    'month' => $month,
                    'year' => $year,
                    'total_employees' => $total_employees,
                    'total_basic_salary' => $total_basic_salary,
                    'total_net_salary' => $total_net_salary
                ];
            } else {
                // Individual payroll unlock
                if (!$payroll_id || !$staff_id || !$month || !$year) {
                    return ['success' => false, 'message' => 'Invalid parameters provided'];
                }

                // Verify payroll exists
                $payroll = Yii::$app->db->createCommand("
                    SELECT sp.*, CONCAT(s.first_name, ' ', s.last_name) as staff_name
                    FROM staff_payroll sp
                    JOIN staff s ON sp.staff_id = s.staff_id
                    WHERE sp.payroll_id = :payroll_id 
                    AND sp.staff_id = :staff_id
                    AND sp.month = :month
                    AND sp.year = :year
                    AND sp.school_id = :school_id
                ")->bindValues([
                    ':payroll_id' => $payroll_id,
                    ':staff_id' => $staff_id,
                    ':month' => $month,
                    ':year' => $year,
                    ':school_id' => $this->school_id
                ])->queryOne();

                if (!$payroll) {
                    return ['success' => false, 'message' => 'Payroll not found'];
                }

                // Log the unlock action
                Yii::$app->Component->Activitylog(
                    'Unlocked payroll for editing: ' . $payroll['staff_name'] . ' (Month: ' . $month . '/' . $year . ')',
                    'update',
                    $payroll_id,
                    'payroll',
                    [
                        'action' => 'unlock',
                        'staff_id' => $staff_id,
                        'month' => $month,
                        'year' => $year,
                        'reason' => $reason,
                        'unlocked_by' => $current_user_id,
                        'unlocked_by_name' => $current_user_name,
                        'previous_status' => $payroll['status']
                    ]
                );

                $transaction->commit();

                return [
                    'success' => true,
                    'message' => 'Payroll unlocked successfully. You can now edit the payroll details.'
                ];
            }
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error('Unlock Payroll Error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to unlock payroll: ' . $e->getMessage()];
        }
    }

    /**
     * Delete payroll record
     */
    public function actionDeletepayroll()
    {
        Yii::$app->response->format = Response::FORMAT_RAW;

        if (!Yii::$app->request->isPost) {
            Yii::$app->response->statusCode = 400;
            return 'Invalid request method';
        }

        $feature_id = $this->getFeatureId('Staff Payroll');
        $permissions = Yii::$app->Component->CheckPermissions(18, $feature_id)[0];
        if ($permissions['can_view'] == '0') {
            return $this->redirect(['humanresource/dashboard']);
        }
        if ($permissions['can_delete'] == '0') {
            Yii::$app->response->statusCode = 403;
            return 'Unauthorized access';
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $data = Yii::$app->request->post();
            $payroll_id = filter_var($data['payroll_id'] ?? 0, FILTER_VALIDATE_INT);

            if (!$payroll_id) {
                Yii::$app->response->statusCode = 400;
                return 'Invalid payroll ID';
            }

            // Get payroll info for logging
            $payroll = Yii::$app->db->createCommand("
                SELECT * FROM staff_payroll 
                WHERE payroll_id = :payroll_id 
                AND school_id = :school_id
            ")->bindValues([
                ':payroll_id' => $payroll_id,
                ':school_id' => $this->school_id
            ])->queryOne();

            if (!$payroll) {
                Yii::$app->response->statusCode = 404;
                return 'Payroll record not found';
            }

            // Check if payroll is already paid
            if ($payroll['status'] === 'Paid') {
                Yii::$app->response->statusCode = 400;
                return 'Cannot delete paid payroll';
            }

            // Delete related allowances and deductions
            Yii::$app->db->createCommand()->delete('payroll_allowances', [
                'payroll_id' => $payroll_id,
                'school_id' => $this->school_id
            ])->execute();

            Yii::$app->db->createCommand()->delete('payroll_deductions', [
                'payroll_id' => $payroll_id,
                'school_id' => $this->school_id
            ])->execute();

            // Delete payroll record
            Yii::$app->db->createCommand()->delete('staff_payroll', [
                'payroll_id' => $payroll_id,
                'school_id' => $this->school_id
            ])->execute();

            $transaction->commit();

            // Log activity
            Yii::$app->Component->Activitylog(
                'Deleted payroll for staff ID: ' . $payroll['staff_id'],
                'delete',
                $payroll_id,
                'payroll',
                ['month' => $payroll['month'], 'year' => $payroll['year']]
            );

            return 'Payroll deleted successfully!';
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error('Delete Payroll Error: ' . $e->getMessage());
            Yii::$app->response->statusCode = 500;
            return 'Failed to delete payroll: ' . $e->getMessage();
        }
    }

    /**
     * View payroll details and history
     */
    public function actionPayrolldetails($id)
    {
        $feature_id = $this->getFeatureId('Staff Payroll');
        $permissions = Yii::$app->Component->CheckPermissions(18, $feature_id)[0];
        if ($permissions['can_view'] == '0') {
            return $this->redirect(['humanresource/dashboard']);
        }

        // Get payroll details
        $payroll = Yii::$app->db->createCommand("
            SELECT 
                sp.*,
                CONCAT(s.first_name, ' ', s.last_name) as staff_name,
                s.email,
                s.phone,
                r.name as role_name,
                dep.department_name,
                des.designation_name,
                ct.type_name as contract_type_name
            FROM staff_payroll sp
            JOIN staff s ON sp.staff_id = s.staff_id
            LEFT JOIN roles r ON s.role_id = r.id
            LEFT JOIN departments dep ON s.department_id = dep.department_id
            LEFT JOIN designations des ON s.designation_id = des.designation_id
            LEFT JOIN payroll p ON p.staff_id = s.staff_id
            LEFT JOIN contract_types ct ON ct.contract_id = p.contract_type
            WHERE sp.payroll_id = :payroll_id 
            AND sp.school_id = :school_id
        ")->bindValues([
            ':payroll_id' => $id,
            ':school_id' => $this->school_id
        ])->queryOne();

        if (!$payroll) {
            Yii::$app->session->setFlash('toast', 'Payroll not found');
            return $this->redirect(['humanresource/payroll']);
        }

        // Get allowances
        $allowances = Yii::$app->db->createCommand("
            SELECT * FROM payroll_allowances 
            WHERE payroll_id = :payroll_id 
            AND school_id = :school_id
        ")->bindValues([
            ':payroll_id' => $id,
            ':school_id' => $this->school_id
        ])->queryAll();

        // Get deductions
        $deductions = Yii::$app->db->createCommand("
            SELECT * FROM payroll_deductions 
            WHERE payroll_id = :payroll_id 
            AND school_id = :school_id
        ")->bindValues([
            ':payroll_id' => $id,
            ':school_id' => $this->school_id
        ])->queryAll();

        // Get payroll history for this staff
        $history = Yii::$app->db->createCommand("
            SELECT * FROM staff_payroll 
            WHERE staff_id = :staff_id 
            AND school_id = :school_id
            ORDER BY year DESC, month DESC
            LIMIT 12
        ")->bindValues([
            ':staff_id' => $payroll['staff_id'],
            ':school_id' => $this->school_id
        ])->queryAll();

        return $this->render('payroll_details', [
            'can' => $permissions,
            'payroll' => $payroll,
            'allowances' => $allowances,
            'deductions' => $deductions,
            'history' => $history
        ]);
    }

    /**
     * Get payroll settings including tax slabs, allowances, and deductions
     */
    public function actionGetpayrollsettings()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $feature_id = $this->getFeatureId('Staff Payroll');
        $permissions = Yii::$app->Component->CheckPermissions(18, $feature_id)[0];
        if ($permissions['can_view'] == '0') {
            return $this->redirect(['humanresource/dashboard']);
        }

        try {
            // Get tax slabs
            $tax_slabs = Yii::$app->db->createCommand("
                SELECT * FROM payroll_tax_slabs 
                WHERE school_id = :school_id 
                ORDER BY min_salary ASC
            ")->bindValue(':school_id', $this->school_id)->queryAll();

            // Get allowance types from dedicated table
            $allowance_types = Yii::$app->db->createCommand("
                SELECT * FROM payroll_allowance_types 
                WHERE school_id = :school_id 
                AND is_active = 1
                ORDER BY type_name ASC
            ")->bindValue(':school_id', $this->school_id)->queryAll();

            // Get usage statistics for each allowance type
            $allowances = [];
            foreach ($allowance_types as $type) {
                $usage = Yii::$app->db->createCommand("
                    SELECT COUNT(*) as usage_count, AVG(amount) as avg_amount
                    FROM payroll_allowances 
                    WHERE type = :type 
                    AND school_id = :school_id
                ")->bindValues([
                    ':type' => $type['type_name'],
                    ':school_id' => $this->school_id
                ])->queryOne();

                $allowances[] = [
                    'id' => $type['id'],
                    'type' => $type['type_name'],
                    'description' => $type['description'],
                    'default_amount' => $type['default_amount'],
                    'usage_count' => $usage['usage_count'] ?? 0,
                    'avg_amount' => $usage['avg_amount'] ?? $type['default_amount']
                ];
            }

            // Get deduction types from dedicated table
            $deduction_types = Yii::$app->db->createCommand("
                SELECT * FROM payroll_deduction_types 
                WHERE school_id = :school_id 
                AND is_active = 1
                ORDER BY type_name ASC
            ")->bindValue(':school_id', $this->school_id)->queryAll();

            // Get usage statistics for each deduction type
            $deductions = [];
            foreach ($deduction_types as $type) {
                $usage = Yii::$app->db->createCommand("
                    SELECT COUNT(*) as usage_count, AVG(amount) as avg_amount
                    FROM payroll_deductions 
                    WHERE type = :type 
                    AND school_id = :school_id
                ")->bindValues([
                    ':type' => $type['type_name'],
                    ':school_id' => $this->school_id
                ])->queryOne();

                $deductions[] = [
                    'id' => $type['id'],
                    'type' => $type['type_name'],
                    'description' => $type['description'],
                    'default_amount' => $type['default_amount'],
                    'usage_count' => $usage['usage_count'] ?? 0,
                    'avg_amount' => $usage['avg_amount'] ?? $type['default_amount']
                ];
            }

            return [
                'success' => true,
                'tax_slabs' => $tax_slabs,
                'allowances' => $allowances,
                'deductions' => $deductions
            ];
        } catch (\Exception $e) {
            Yii::error('Get Payroll Settings Error: ' . $e->getMessage());
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Save tax slab configuration
     */
    public function actionSavetaxslab()
    {
        Yii::$app->response->format = Response::FORMAT_RAW;

        if (!Yii::$app->request->isPost) {
            Yii::$app->response->statusCode = 400;
            return 'Invalid request method';
        }

        $feature_id = $this->getFeatureId('Staff Payroll');
        $permissions = Yii::$app->Component->CheckPermissions(18, $feature_id)[0];
        if ($permissions['can_view'] == '0') {
            return $this->redirect(['humanresource/dashboard']);
        }
        if ($permissions['can_add'] == '0' && $permissions['can_edit'] == '0') {
            Yii::$app->response->statusCode = 403;
            return 'Unauthorized access';
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $data = Yii::$app->request->post();

            $slab_id = filter_var($data['slab_id'] ?? 0, FILTER_VALIDATE_INT);
            $min_salary = filter_var($data['min_salary'] ?? 0, FILTER_VALIDATE_FLOAT);
            $max_salary = filter_var($data['max_salary'] ?? 0, FILTER_VALIDATE_FLOAT);
            $tax_percentage = filter_var($data['tax_percentage'] ?? 0, FILTER_VALIDATE_FLOAT);

            if ($min_salary < 0 || $max_salary <= 0 || $tax_percentage < 0 || $min_salary >= $max_salary) {
                Yii::$app->response->statusCode = 400;
                return 'Invalid salary range or tax percentage';
            }

            // Check for overlapping ranges
            $overlap = Yii::$app->db->createCommand("
                SELECT COUNT(*) FROM payroll_tax_slabs 
                WHERE school_id = :school_id 
                AND slab_id != :slab_id
                AND (
                    (:min_salary BETWEEN min_salary AND max_salary)
                    OR (:max_salary BETWEEN min_salary AND max_salary)
                    OR (min_salary BETWEEN :min_salary AND :max_salary)
                )
            ")->bindValues([
                ':school_id' => $this->school_id,
                ':slab_id' => $slab_id,
                ':min_salary' => $min_salary,
                ':max_salary' => $max_salary
            ])->queryScalar();

            if ($overlap > 0) {
                Yii::$app->response->statusCode = 400;
                return 'Salary range overlaps with existing tax slab';
            }

            if ($slab_id > 0) {
                // Update existing slab
                Yii::$app->db->createCommand()->update('payroll_tax_slabs', [
                    'min_salary' => $min_salary,
                    'max_salary' => $max_salary,
                    'tax_percentage' => $tax_percentage,
                    'updated_at' => date('Y-m-d H:i:s')
                ], [
                    'slab_id' => $slab_id,
                    'school_id' => $this->school_id
                ])->execute();

                $message = 'Tax slab updated successfully!';
            } else {
                // Create new slab
                Yii::$app->db->createCommand()->insert('payroll_tax_slabs', [
                    'min_salary' => $min_salary,
                    'max_salary' => $max_salary,
                    'tax_percentage' => $tax_percentage,
                    'school_id' => $this->school_id,
                    'created_at' => date('Y-m-d H:i:s')
                ])->execute();

                $message = 'Tax slab created successfully!';
            }

            $transaction->commit();

            // Log activity
            Yii::$app->Component->Activitylog(
                'Tax slab configuration saved',
                $slab_id > 0 ? 'update' : 'create',
                $slab_id > 0 ? $slab_id : Yii::$app->db->getLastInsertID(),
                'payroll_settings',
                ['min' => $min_salary, 'max' => $max_salary, 'tax' => $tax_percentage]
            );

            return $message;
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error('Save Tax Slab Error: ' . $e->getMessage());
            Yii::$app->response->statusCode = 500;
            return 'Failed to save tax slab: ' . $e->getMessage();
        }
    }

    /**
     * Delete tax slab
     */
    public function actionDeletetaxslab()
    {
        Yii::$app->response->format = Response::FORMAT_RAW;

        if (!Yii::$app->request->isPost) {
            Yii::$app->response->statusCode = 400;
            return 'Invalid request method';
        }

        $feature_id = $this->getFeatureId('Staff Payroll');
        $permissions = Yii::$app->Component->CheckPermissions(18, $feature_id)[0];
        if ($permissions['can_view'] == '0') {
            return $this->redirect(['humanresource/dashboard']);
        }
        if ($permissions['can_delete'] == '0') {
            Yii::$app->response->statusCode = 403;
            return 'Unauthorized access';
        }

        try {
            $data = Yii::$app->request->post();
            $slab_id = filter_var($data['slab_id'] ?? 0, FILTER_VALIDATE_INT);

            if (!$slab_id) {
                Yii::$app->response->statusCode = 400;
                return 'Invalid slab ID';
            }

            Yii::$app->db->createCommand()->delete('payroll_tax_slabs', [
                'slab_id' => $slab_id,
                'school_id' => $this->school_id
            ])->execute();

            // Log activity
            Yii::$app->Component->Activitylog(
                'Deleted tax slab',
                'delete',
                $slab_id,
                'payroll_settings',
                []
            );

            return 'Tax slab deleted successfully!';
        } catch (\Exception $e) {
            Yii::error('Delete Tax Slab Error: ' . $e->getMessage());
            Yii::$app->response->statusCode = 500;
            return 'Failed to delete tax slab: ' . $e->getMessage();
        }
    }

    /**
     * Save allowance type
     */
    public function actionSaveallowancetype()
    {
        Yii::$app->response->format = Response::FORMAT_RAW;

        if (!Yii::$app->request->isPost) {
            Yii::$app->response->statusCode = 400;
            return 'Invalid request method';
        }

        $feature_id = $this->getFeatureId('Staff Payroll');
        $permissions = Yii::$app->Component->CheckPermissions(18, $feature_id)[0];
        if ($permissions['can_view'] == '0') {
            return $this->redirect(['humanresource/dashboard']);
        }
        if ($permissions['can_add'] == '0') {
            Yii::$app->response->statusCode = 403;
            return 'Unauthorized access';
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $data = Yii::$app->request->post();
            $type_name = trim($data['type_name'] ?? '');
            $description = trim($data['description'] ?? '');
            $default_amount = filter_var($data['default_amount'] ?? 0, FILTER_VALIDATE_FLOAT);

            if (empty($type_name)) {
                Yii::$app->response->statusCode = 400;
                return 'Allowance name is required';
            }

            // Check if type already exists for this school
            $exists = Yii::$app->db->createCommand("
                SELECT id FROM payroll_allowance_types 
                WHERE type_name = :type_name 
                AND school_id = :school_id
            ")->bindValues([
                ':type_name' => $type_name,
                ':school_id' => $this->school_id
            ])->queryScalar();

            if ($exists) {
                Yii::$app->response->statusCode = 400;
                return 'Allowance type "' . htmlspecialchars($type_name) . '" already exists!';
            }

            // Insert new allowance type
            Yii::$app->db->createCommand()->insert('payroll_allowance_types', [
                'type_name' => $type_name,
                'description' => $description,
                'default_amount' => $default_amount,
                'is_active' => 1,
                'school_id' => $this->school_id,
                'created_at' => date('Y-m-d H:i:s')
            ])->execute();

            $transaction->commit();

            // Log activity
            Yii::$app->Component->Activitylog(
                'Created allowance type: ' . $type_name,
                'create',
                Yii::$app->db->getLastInsertID(),
                'payroll_settings',
                ['type' => $type_name, 'default_amount' => $default_amount]
            );

            return 'Allowance type "' . htmlspecialchars($type_name) . '" saved successfully!';
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error('Save Allowance Type Error: ' . $e->getMessage());
            Yii::$app->response->statusCode = 500;
            return 'Failed to save allowance type: ' . $e->getMessage();
        }
    }

    /**
     * Update allowance type
     */
    public function actionUpdateallowancetype()
    {
        Yii::$app->response->format = Response::FORMAT_RAW;

        if (!Yii::$app->request->isPost) {
            Yii::$app->response->statusCode = 400;
            return 'Invalid request method';
        }

        $feature_id = $this->getFeatureId('Staff Payroll');
        $permissions = Yii::$app->Component->CheckPermissions(18, $feature_id)[0];
        if ($permissions['can_view'] == '0') {
            return $this->redirect(['humanresource/dashboard']);
        }
        if ($permissions['can_edit'] == '0') {
            Yii::$app->response->statusCode = 403;
            return 'Unauthorized access';
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $data = Yii::$app->request->post();
            $id = filter_var($data['id'] ?? 0, FILTER_VALIDATE_INT);
            $type_name = trim($data['type_name'] ?? '');
            $description = trim($data['description'] ?? '');
            $default_amount = filter_var($data['default_amount'] ?? 0, FILTER_VALIDATE_FLOAT);

            if (!$id || empty($type_name)) {
                Yii::$app->response->statusCode = 400;
                return 'ID and allowance name are required';
            }

            // Get old type name for updating payroll records
            $old_type = Yii::$app->db->createCommand("
                SELECT type_name FROM payroll_allowance_types 
                WHERE id = :id AND school_id = :school_id
            ")->bindValues([
                ':id' => $id,
                ':school_id' => $this->school_id
            ])->queryOne();

            if (!$old_type) {
                Yii::$app->response->statusCode = 404;
                return 'Allowance type not found';
            }

            // Check if new name conflicts with another type
            if ($old_type['type_name'] !== $type_name) {
                $exists = Yii::$app->db->createCommand("
                    SELECT id FROM payroll_allowance_types 
                    WHERE type_name = :type_name 
                    AND school_id = :school_id 
                    AND id != :id
                ")->bindValues([
                    ':type_name' => $type_name,
                    ':school_id' => $this->school_id,
                    ':id' => $id
                ])->queryScalar();

                if ($exists) {
                    Yii::$app->response->statusCode = 400;
                    return 'Allowance type "' . htmlspecialchars($type_name) . '" already exists!';
                }

                // Update all payroll_allowances records with old type name
                Yii::$app->db->createCommand()->update(
                    'payroll_allowances',
                    ['type' => $type_name],
                    ['type' => $old_type['type_name'], 'school_id' => $this->school_id]
                )->execute();
            }

            // Update the allowance type
            Yii::$app->db->createCommand()->update('payroll_allowance_types', [
                'type_name' => $type_name,
                'description' => $description,
                'default_amount' => $default_amount,
                'updated_at' => date('Y-m-d H:i:s')
            ], [
                'id' => $id,
                'school_id' => $this->school_id
            ])->execute();

            $transaction->commit();

            // Log activity
            Yii::$app->Component->Activitylog(
                'Updated allowance type: ' . $type_name,
                'update',
                $id,
                'payroll_settings',
                ['old_type' => $old_type['type_name'], 'new_type' => $type_name, 'default_amount' => $default_amount]
            );

            return 'Allowance type updated successfully!';
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error('Update Allowance Type Error: ' . $e->getMessage());
            Yii::$app->response->statusCode = 500;
            return 'Failed to update allowance type: ' . $e->getMessage();
        }
    }

    /**
     * Delete allowance type (removes type and all instances)
     */
    public function actionDeleteallowancetype()
    {
        Yii::$app->response->format = Response::FORMAT_RAW;

        if (!Yii::$app->request->isPost) {
            Yii::$app->response->statusCode = 400;
            return 'Invalid request method';
        }

        $feature_id = $this->getFeatureId('Staff Payroll');
        $permissions = Yii::$app->Component->CheckPermissions(18, $feature_id)[0];
        if ($permissions['can_view'] == '0') {
            return $this->redirect(['humanresource/dashboard']);
        }
        if ($permissions['can_delete'] == '0') {
            Yii::$app->response->statusCode = 403;
            return 'Unauthorized access';
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $data = Yii::$app->request->post();
            $type_name = trim($data['type_name'] ?? '');

            if (empty($type_name)) {
                Yii::$app->response->statusCode = 400;
                return 'Allowance type is required';
            }

            // First, delete all allowance instances using this type
            $deleted_instances = Yii::$app->db->createCommand()->delete('payroll_allowances', [
                'type' => $type_name,
                'school_id' => $this->school_id
            ])->execute();

            // Then, delete the allowance type definition
            $deleted_type = Yii::$app->db->createCommand()->delete('payroll_allowance_types', [
                'type_name' => $type_name,
                'school_id' => $this->school_id
            ])->execute();

            $transaction->commit();

            if ($deleted_type > 0 || $deleted_instances > 0) {
                // Log activity
                Yii::$app->Component->Activitylog(
                    'Deleted allowance type: ' . $type_name,
                    'delete',
                    null,
                    'payroll_settings',
                    ['type' => $type_name, 'instances_removed' => $deleted_instances]
                );

                $message = 'Allowance type deleted successfully!';
                if ($deleted_instances > 0) {
                    $message .= ' (' . $deleted_instances . ' payroll records updated)';
                }
                return $message;
            } else {
                return 'Allowance type not found';
            }
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error('Delete Allowance Type Error: ' . $e->getMessage());
            Yii::$app->response->statusCode = 500;
            return 'Failed to delete allowance type: ' . $e->getMessage();
        }
    }

    /**
     * Save deduction type
     */
    public function actionSavedeductiontype()
    {
        Yii::$app->response->format = Response::FORMAT_RAW;

        if (!Yii::$app->request->isPost) {
            Yii::$app->response->statusCode = 400;
            return 'Invalid request method';
        }

        $feature_id = $this->getFeatureId('Staff Payroll');
        $permissions = Yii::$app->Component->CheckPermissions(18, $feature_id)[0];
        if ($permissions['can_view'] == '0') {
            return $this->redirect(['humanresource/dashboard']);
        }
        if ($permissions['can_add'] == '0') {
            Yii::$app->response->statusCode = 403;
            return 'Unauthorized access';
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $data = Yii::$app->request->post();
            $type_name = trim($data['type_name'] ?? '');
            $description = trim($data['description'] ?? '');
            $default_amount = filter_var($data['default_amount'] ?? 0, FILTER_VALIDATE_FLOAT);

            if (empty($type_name)) {
                Yii::$app->response->statusCode = 400;
                return 'Deduction name is required';
            }

            // Check if type already exists for this school
            $exists = Yii::$app->db->createCommand("
                SELECT id FROM payroll_deduction_types 
                WHERE type_name = :type_name 
                AND school_id = :school_id
            ")->bindValues([
                ':type_name' => $type_name,
                ':school_id' => $this->school_id
            ])->queryScalar();

            if ($exists) {
                Yii::$app->response->statusCode = 400;
                return 'Deduction type "' . htmlspecialchars($type_name) . '" already exists!';
            }

            // Insert new deduction type
            Yii::$app->db->createCommand()->insert('payroll_deduction_types', [
                'type_name' => $type_name,
                'description' => $description,
                'default_amount' => $default_amount,
                'is_active' => 1,
                'school_id' => $this->school_id,
                'created_at' => date('Y-m-d H:i:s')
            ])->execute();

            $transaction->commit();

            // Log activity
            Yii::$app->Component->Activitylog(
                'Created deduction type: ' . $type_name,
                'create',
                Yii::$app->db->getLastInsertID(),
                'payroll_settings',
                ['type' => $type_name, 'default_amount' => $default_amount]
            );

            return 'Deduction type "' . htmlspecialchars($type_name) . '" saved successfully!';
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error('Save Deduction Type Error: ' . $e->getMessage());
            Yii::$app->response->statusCode = 500;
            return 'Failed to save deduction type: ' . $e->getMessage();
        }
    }

    /**
     * Update deduction type
     */
    public function actionUpdatedeductiontype()
    {
        Yii::$app->response->format = Response::FORMAT_RAW;

        if (!Yii::$app->request->isPost) {
            Yii::$app->response->statusCode = 400;
            return 'Invalid request method';
        }

        $feature_id = $this->getFeatureId('Staff Payroll');
        $permissions = Yii::$app->Component->CheckPermissions(18, $feature_id)[0];
        if ($permissions['can_view'] == '0') {
            return $this->redirect(['humanresource/dashboard']);
        }
        if ($permissions['can_edit'] == '0') {
            Yii::$app->response->statusCode = 403;
            return 'Unauthorized access';
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $data = Yii::$app->request->post();
            $id = filter_var($data['id'] ?? 0, FILTER_VALIDATE_INT);
            $type_name = trim($data['type_name'] ?? '');
            $description = trim($data['description'] ?? '');
            $default_amount = filter_var($data['default_amount'] ?? 0, FILTER_VALIDATE_FLOAT);

            if (!$id || empty($type_name)) {
                Yii::$app->response->statusCode = 400;
                return 'ID and deduction name are required';
            }

            // Get old type name for updating payroll records
            $old_type = Yii::$app->db->createCommand("
                SELECT type_name FROM payroll_deduction_types 
                WHERE id = :id AND school_id = :school_id
            ")->bindValues([
                ':id' => $id,
                ':school_id' => $this->school_id
            ])->queryOne();

            if (!$old_type) {
                Yii::$app->response->statusCode = 404;
                return 'Deduction type not found';
            }

            // Check if new name conflicts with another type
            if ($old_type['type_name'] !== $type_name) {
                $exists = Yii::$app->db->createCommand("
                    SELECT id FROM payroll_deduction_types 
                    WHERE type_name = :type_name 
                    AND school_id = :school_id 
                    AND id != :id
                ")->bindValues([
                    ':type_name' => $type_name,
                    ':school_id' => $this->school_id,
                    ':id' => $id
                ])->queryScalar();

                if ($exists) {
                    Yii::$app->response->statusCode = 400;
                    return 'Deduction type "' . htmlspecialchars($type_name) . '" already exists!';
                }

                // Update all payroll_deductions records with old type name
                Yii::$app->db->createCommand()->update(
                    'payroll_deductions',
                    ['type' => $type_name],
                    ['type' => $old_type['type_name'], 'school_id' => $this->school_id]
                )->execute();
            }

            // Update the deduction type
            Yii::$app->db->createCommand()->update('payroll_deduction_types', [
                'type_name' => $type_name,
                'description' => $description,
                'default_amount' => $default_amount,
                'updated_at' => date('Y-m-d H:i:s')
            ], [
                'id' => $id,
                'school_id' => $this->school_id
            ])->execute();

            $transaction->commit();

            // Log activity
            Yii::$app->Component->Activitylog(
                'Updated deduction type: ' . $type_name,
                'update',
                $id,
                'payroll_settings',
                ['old_type' => $old_type['type_name'], 'new_type' => $type_name, 'default_amount' => $default_amount]
            );

            return 'Deduction type updated successfully!';
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error('Update Deduction Type Error: ' . $e->getMessage());
            Yii::$app->response->statusCode = 500;
            return 'Failed to update deduction type: ' . $e->getMessage();
        }
    }

    /**
     * Delete deduction type (removes type and all instances)
     */
    public function actionDeletedeductiontype()
    {
        Yii::$app->response->format = Response::FORMAT_RAW;

        if (!Yii::$app->request->isPost) {
            Yii::$app->response->statusCode = 400;
            return 'Invalid request method';
        }

        $feature_id = $this->getFeatureId('Staff Payroll');
        $permissions = Yii::$app->Component->CheckPermissions(18, $feature_id)[0];
        if ($permissions['can_view'] == '0') {
            return $this->redirect(['humanresource/dashboard']);
        }
        if ($permissions['can_delete'] == '0') {
            Yii::$app->response->statusCode = 403;
            return 'Unauthorized access';
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $data = Yii::$app->request->post();
            $type_name = trim($data['type_name'] ?? '');

            if (empty($type_name)) {
                Yii::$app->response->statusCode = 400;
                return 'Deduction type is required';
            }

            // First, delete all deduction instances using this type
            $deleted_instances = Yii::$app->db->createCommand()->delete('payroll_deductions', [
                'type' => $type_name,
                'school_id' => $this->school_id
            ])->execute();

            // Then, delete the deduction type definition
            $deleted_type = Yii::$app->db->createCommand()->delete('payroll_deduction_types', [
                'type_name' => $type_name,
                'school_id' => $this->school_id
            ])->execute();

            $transaction->commit();

            if ($deleted_type > 0 || $deleted_instances > 0) {
                // Log activity
                Yii::$app->Component->Activitylog(
                    'Deleted deduction type: ' . $type_name,
                    'delete',
                    null,
                    'payroll_settings',
                    ['type' => $type_name, 'instances_removed' => $deleted_instances]
                );

                $message = 'Deduction type deleted successfully!';
                if ($deleted_instances > 0) {
                    $message .= ' (' . $deleted_instances . ' payroll records updated)';
                }
                return $message;
            } else {
                return 'Deduction type not found';
            }
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error('Delete Deduction Type Error: ' . $e->getMessage());
            Yii::$app->response->statusCode = 500;
            return 'Failed to delete deduction type: ' . $e->getMessage();
        }
    }

    /**
     * Save payroll configuration settings
     */
    public function actionSavepayrollconfig()
    {
        Yii::$app->response->format = Response::FORMAT_RAW;

        if (!Yii::$app->request->isPost) {
            Yii::$app->response->statusCode = 400;
            return 'Invalid request method';
        }

        $feature_id = $this->getFeatureId('Staff Payroll');
        $permissions = Yii::$app->Component->CheckPermissions(18, $feature_id)[0];
        if ($permissions['can_view'] == '0') {
            return $this->redirect(['humanresource/dashboard']);
        }
        if ($permissions['can_edit'] == '0') {
            Yii::$app->response->statusCode = 403;
            return 'Unauthorized access';
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $data = Yii::$app->request->post();

            $configData = [
                'include_allowances' => filter_var($data['include_allowances'] ?? 1, FILTER_VALIDATE_INT),
                'include_deductions' => filter_var($data['include_deductions'] ?? 1, FILTER_VALIDATE_INT),
                'include_attendance' => filter_var($data['include_attendance'] ?? 1, FILTER_VALIDATE_INT),
                'include_leaves' => filter_var($data['include_leaves'] ?? 1, FILTER_VALIDATE_INT),
                'include_tax' => filter_var($data['include_tax'] ?? 1, FILTER_VALIDATE_INT),
                'deduct_for_absent' => filter_var($data['deduct_for_absent'] ?? 1, FILTER_VALIDATE_INT),
                'deduct_for_late' => filter_var($data['deduct_for_late'] ?? 0, FILTER_VALIDATE_INT),
                'deduct_for_half_day' => filter_var($data['deduct_for_half_day'] ?? 1, FILTER_VALIDATE_INT),
                'per_day_salary_divisor' => filter_var($data['per_day_salary_divisor'] ?? 30, FILTER_VALIDATE_INT),
                'half_day_deduction_percentage' => filter_var($data['half_day_deduction_percentage'] ?? 50, FILTER_VALIDATE_FLOAT),
                'updated_at' => date('Y-m-d H:i:s')
            ];

            // Check if configuration exists
            $exists = Yii::$app->db->createCommand("
                SELECT id FROM payroll_configuration 
                WHERE school_id = :school_id
            ")->bindValue(':school_id', $this->school_id)->queryScalar();

            if ($exists) {
                // Update existing configuration
                Yii::$app->db->createCommand()->update(
                    'payroll_configuration',
                    $configData,
                    ['school_id' => $this->school_id]
                )->execute();
            } else {
                // Insert new configuration
                $configData['school_id'] = $this->school_id;
                $configData['created_at'] = date('Y-m-d H:i:s');
                Yii::$app->db->createCommand()->insert('payroll_configuration', $configData)->execute();
            }

            $transaction->commit();

            // Log activity
            Yii::$app->Component->Activitylog(
                'Updated payroll configuration',
                'update',
                $exists,
                'payroll_settings',
                $configData
            );

            return 'Payroll configuration saved successfully!';
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error('Save Payroll Config Error: ' . $e->getMessage());
            Yii::$app->response->statusCode = 500;
            return 'Failed to save configuration: ' . $e->getMessage();
        }
    }

    /**
     * Calculate tax based on yearly salary and dynamic tax slabs
     */
    public function actionCalculatetax()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isPost) {
            return ['error' => 'Invalid request method'];
        }

        try {
            $data = Yii::$app->request->post();
            $yearly_salary = filter_var($data['yearly_salary'] ?? 0, FILTER_VALIDATE_FLOAT);

            if ($yearly_salary <= 0) {
                return ['error' => 'Invalid salary amount'];
            }

            // Get applicable tax slab
            $tax_slab = Yii::$app->db->createCommand("
                SELECT * FROM payroll_tax_slabs 
                WHERE school_id = :school_id 
                AND :salary BETWEEN min_salary AND max_salary
                ORDER BY min_salary ASC
                LIMIT 1
            ")->bindValues([
                ':school_id' => $this->school_id,
                ':salary' => $yearly_salary
            ])->queryOne();

            if ($tax_slab) {
                $tax_percentage = $tax_slab['tax_percentage'];
                $tax_amount = ($yearly_salary * $tax_percentage) / 100;

                return [
                    'success' => true,
                    'tax_percentage' => $tax_percentage,
                    'tax_amount' => $tax_amount,
                    'slab_range' => number_format($tax_slab['min_salary']) . ' - ' . number_format($tax_slab['max_salary']),
                    'net_salary' => $yearly_salary - $tax_amount
                ];
            } else {
                return [
                    'success' => true,
                    'tax_percentage' => 0,
                    'tax_amount' => 0,
                    'slab_range' => 'No tax slab configured',
                    'net_salary' => $yearly_salary
                ];
            }
        } catch (\Exception $e) {
            Yii::error('Calculate Tax Error: ' . $e->getMessage());
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Get payroll by staff_id, month, and year
     */
    public function actionGetpayrollbymonthyear()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isPost) {
            return ['success' => false, 'error' => 'Invalid request method'];
        }

        $feature_id = $this->getFeatureId('Staff Payroll');
        $permissions = Yii::$app->Component->CheckPermissions(18, $feature_id)[0];
        if ($permissions['can_view'] == '0') {
            return $this->redirect(['humanresource/dashboard']);
        }

        try {
            $data = Yii::$app->request->post();
            $staff_id = filter_var($data['staff_id'] ?? 0, FILTER_VALIDATE_INT);
            $month = filter_var($data['month'] ?? 0, FILTER_VALIDATE_INT);
            $year = filter_var($data['year'] ?? 0, FILTER_VALIDATE_INT);

            if (!$staff_id || !$month || !$year) {
                return ['success' => false, 'error' => 'Invalid parameters'];
            }

            // Get payroll details
            $payroll = Yii::$app->db->createCommand("
                SELECT * FROM staff_payroll 
                WHERE staff_id = :staff_id 
                AND month = :month 
                AND year = :year 
                AND school_id = :school_id
            ")->bindValues([
                ':staff_id' => $staff_id,
                ':month' => $month,
                ':year' => $year,
                ':school_id' => $this->school_id
            ])->queryOne();

            if (!$payroll) {
                return ['success' => false, 'payroll' => null];
            }

            // Get allowances
            $allowances = Yii::$app->db->createCommand("
                SELECT * FROM payroll_allowances 
                WHERE payroll_id = :payroll_id 
                AND school_id = :school_id
            ")->bindValues([
                ':payroll_id' => $payroll['payroll_id'],
                ':school_id' => $this->school_id
            ])->queryAll();

            // Get deductions
            $deductions = Yii::$app->db->createCommand("
                SELECT * FROM payroll_deductions 
                WHERE payroll_id = :payroll_id 
                AND school_id = :school_id
            ")->bindValues([
                ':payroll_id' => $payroll['payroll_id'],
                ':school_id' => $this->school_id
            ])->queryAll();

            $payroll['payroll_allowances'] = $allowances;
            $payroll['payroll_deductions'] = $deductions;

            return [
                'success' => true,
                'payroll' => $payroll
            ];
        } catch (\Exception $e) {
            Yii::error('Get Payroll by Month/Year Error: ' . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Generate and download payslip PDF
     */
    public function actionPayslippdf($id)
    {
        $feature_id = $this->getFeatureId('Staff Payroll');
        $permissions = Yii::$app->Component->CheckPermissions(18, $feature_id)[0];
        if ($permissions['can_view'] == '0') {
            return $this->redirect(['humanresource/dashboard']);
        }

        // Get payroll details
        $payroll = Yii::$app->db->createCommand("
            SELECT 
                sp.*,
                CONCAT(s.first_name, ' ', s.last_name) as staff_name,
                s.email,
                s.phone,
                s.doj,
                r.name as role_name,
                dep.department_name,
                des.designation_name,
                ct.type_name as contract_type_name
            FROM staff_payroll sp
            JOIN staff s ON sp.staff_id = s.staff_id
            LEFT JOIN roles r ON s.role_id = r.id
            LEFT JOIN departments dep ON s.department_id = dep.department_id
            LEFT JOIN designations des ON s.designation_id = des.designation_id
            LEFT JOIN payroll p ON p.staff_id = s.staff_id
            LEFT JOIN contract_types ct ON ct.contract_id = p.contract_type
            WHERE sp.payroll_id = :payroll_id 
            AND sp.school_id = :school_id
        ")->bindValues([
            ':payroll_id' => $id,
            ':school_id' => $this->school_id
        ])->queryOne();

        if (!$payroll) {
            Yii::$app->session->setFlash('toast', 'Payroll not found');
            return $this->redirect(['humanresource/payroll']);
        }

        // Check if payroll is approved or paid
        if (!in_array($payroll['status'], ['Approved', 'Paid'])) {
            Yii::$app->session->setFlash('toast', 'Payslip can only be generated for Approved or Paid payrolls');
            return $this->redirect(['humanresource/payrolldetails', 'id' => $id]);
        }

        // Get allowances
        $allowances = Yii::$app->db->createCommand("
            SELECT * FROM payroll_allowances 
            WHERE payroll_id = :payroll_id 
            AND school_id = :school_id
        ")->bindValues([
            ':payroll_id' => $id,
            ':school_id' => $this->school_id
        ])->queryAll();

        // Get deductions
        $deductions = Yii::$app->db->createCommand("
            SELECT * FROM payroll_deductions 
            WHERE payroll_id = :payroll_id 
            AND school_id = :school_id
        ")->bindValues([
            ':payroll_id' => $id,
            ':school_id' => $this->school_id
        ])->queryAll();

        // Get school information
        $school = Yii::$app->db->createCommand("
            SELECT * FROM school 
            WHERE school_id = :school_id
        ")->bindValue(':school_id', $this->school_id)->queryOne();

        // Fallback if school not found
        if (!$school) {
            $school = [
                'school_name' => 'School Management System',
                'address' => '',
                'phone' => '',
                'email' => ''
            ];
        }

        $months = [
            1 => 'January',
            2 => 'February',
            3 => 'March',
            4 => 'April',
            5 => 'May',
            6 => 'June',
            7 => 'July',
            8 => 'August',
            9 => 'September',
            10 => 'October',
            11 => 'November',
            12 => 'December'
        ];

        // Generate HTML for PDF
        $html = $this->renderPartial('payslip_pdf', [
            'payroll' => $payroll,
            'allowances' => $allowances,
            'deductions' => $deductions,
            'school' => $school,
            'months' => $months
        ]);

        // Use TCPDF or similar library if available
        // For now, we'll return HTML that can be printed
        Yii::$app->response->format = Response::FORMAT_RAW;
        Yii::$app->response->headers->add('Content-Type', 'text/html; charset=utf-8');

        // Log activity
        Yii::$app->Component->Activitylog(
            'Downloaded payslip for ' . $payroll['staff_name'],
            'view',
            $id,
            'payroll',
            ['month' => $payroll['month'], 'year' => $payroll['year']]
        );

        return $html;
    }

    /**
     * Get all generated payrolls for the school
     */
    public function actionGetallpayrolls()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $feature_id = $this->getFeatureId('Staff Payroll');
        $permissions = Yii::$app->Component->CheckPermissions(18, $feature_id)[0];
        if ($permissions['can_view'] == '0') {
            return $this->redirect(['humanresource/dashboard']);
        }

        try {
            $payrolls = Yii::$app->db->createCommand("
                SELECT 
                    sp.*,
                    CONCAT(s.first_name, ' ', s.last_name) as staff_name,
                    s.email,
                    s.phone,
                    r.name as role_name,
                    dep.department_name,
                    des.designation_name
                FROM staff_payroll sp
                JOIN staff s ON sp.staff_id = s.staff_id
                LEFT JOIN roles r ON s.role_id = r.id
                LEFT JOIN departments dep ON s.department_id = dep.department_id
                LEFT JOIN designations des ON s.designation_id = des.designation_id
                WHERE sp.school_id = :school_id
                ORDER BY sp.created_at DESC, sp.year DESC, sp.month DESC
            ")->bindValue(':school_id', $this->school_id)->queryAll();

            return [
                'success' => true,
                'payrolls' => $payrolls
            ];
        } catch (\Exception $e) {
            Yii::error('Get All Payrolls Error: ' . $e->getMessage());
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Save payroll approval configuration
     */
    public function actionSavepayrollapprovalconfig()
    {
        Yii::$app->response->format = Response::FORMAT_RAW;

        if (!Yii::$app->request->isPost) {
            Yii::$app->response->statusCode = 400;
            return 'Invalid request method';
        }

        $feature_id = $this->getFeatureId('Staff Payroll');
        $permissions = Yii::$app->Component->CheckPermissions(18, $feature_id)[0];
        if ($permissions['can_view'] == '0') {
            return $this->redirect(['humanresource/dashboard']);
        }
        if ($permissions['can_edit'] == '0') {
            Yii::$app->response->statusCode = 403;
            return 'Unauthorized access - Edit permission required';
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $data = Yii::$app->request->post();

            $department_id = filter_var($data['department_id'] ?? 0, FILTER_VALIDATE_INT);
            $approver_role_id = filter_var($data['approver_role_id'] ?? 0, FILTER_VALIDATE_INT);
            $multi_level_approval = filter_var($data['multi_level_approval'] ?? 0, FILTER_VALIDATE_INT);
            $auto_approve_days = filter_var($data['auto_approve_days'] ?? 0, FILTER_VALIDATE_INT);

            // Allow department_id = 0 for "All Departments"
            if ($department_id === false || !$approver_role_id) {
                Yii::$app->response->statusCode = 400;
                return 'Department and Approver Role are required';
            }

            // Get department and role names for logging
            if ($department_id == 0) {
                $department = 'All Departments';
            } else {
                $department = Yii::$app->db->createCommand("
                    SELECT department_name FROM departments WHERE department_id = :id
                ")->bindValue(':id', $department_id)->queryScalar();
            }

            $role = Yii::$app->db->createCommand("
                SELECT name FROM roles WHERE id = :id
            ")->bindValue(':id', $approver_role_id)->queryScalar();

            // Check for existing records that might conflict with unique constraint
            // The unique constraint appears to be on (department_id, school_id) or (department_id, approver_role_id)
            // So we need to check and remove any conflicting records first

            // First, check if there's an existing record with same department_id and school_id
            // (regardless of approver_role_id, as the unique constraint might be on dept+school)
            $existing_by_dept = Yii::$app->db->createCommand("
                SELECT config_id FROM payroll_approval_config 
                WHERE department_id = :department_id 
                AND school_id = :school_id
            ")->bindValues([
                ':department_id' => $department_id,
                ':school_id' => $this->school_id
            ])->queryAll();

            // Also check for same department_id and approver_role_id (in case unique is on dept+role)
            $existing_by_role = Yii::$app->db->createCommand("
                SELECT config_id FROM payroll_approval_config 
                WHERE department_id = :department_id 
                AND approver_role_id = :approver_role_id
                AND school_id = :school_id
            ")->bindValues([
                ':department_id' => $department_id,
                ':approver_role_id' => $approver_role_id,
                ':school_id' => $this->school_id
            ])->queryScalar();

            // Remove all conflicting records to avoid unique constraint violation
            $deleted_count = 0;
            if (!empty($existing_by_dept)) {
                $config_ids = array_column($existing_by_dept, 'config_id');
                $deleted_count = Yii::$app->db->createCommand()->delete(
                    'payroll_approval_config',
                    ['config_id' => $config_ids]
                )->execute();
            }

            // Prepare new configuration data
            $configData = [
                'department_id' => $department_id,
                'approver_role_id' => $approver_role_id,
                'multi_level_approval' => $multi_level_approval,
                'auto_approve_days' => $auto_approve_days,
                'is_active' => 1,
                'school_id' => $this->school_id,
                'created_at' => date('Y-m-d H:i:s')
            ];

            // Insert new configuration
            Yii::$app->db->createCommand()->insert('payroll_approval_config', $configData)->execute();
            $new_config_id = Yii::$app->db->getLastInsertID();

            $transaction->commit();

            // Determine action type for logging
            $action = (!empty($existing_by_role)) ? 'update' : 'create';
            $message = $action == 'update'
                ? 'Approval configuration updated successfully!'
                : 'Approval configuration created successfully!';

            // Log activity
            Yii::$app->Component->Activitylog(
                $action == 'create' ? 'Created payroll approval config for: ' . $department : 'Updated payroll approval config for: ' . $department,
                $action,
                $new_config_id,
                'payroll_config',
                [
                    'department_id' => $department_id,
                    'department_name' => $department,
                    'approver_role_id' => $approver_role_id,
                    'approver_role_name' => $role,
                    'multi_level' => $multi_level_approval,
                    'auto_approve_days' => $auto_approve_days,
                    'deleted_old_configs' => $deleted_count
                ]
            );

            return $message;
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error('Save Approval Config Error: ' . $e->getMessage());
            Yii::$app->response->statusCode = 500;
            return 'Failed to save configuration: ' . $e->getMessage();
        }
    }

    /**
     * Get available years and months where payroll exists
     */
    public function actionGetpayrollperiods()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $feature_id = $this->getFeatureId('Staff Payroll');
        $permissions = Yii::$app->Component->CheckPermissions(18, $feature_id)[0];
        if ($permissions['can_view'] == '0') {
            return $this->redirect(['humanresource/dashboard']);
        }

        try {
            // Get distinct years and months where payroll exists
            $periods = Yii::$app->db->createCommand("
                SELECT DISTINCT year, month
                FROM staff_payroll
                WHERE school_id = :school_id
                ORDER BY year DESC, month DESC
            ")->bindValue(':school_id', $this->school_id)->queryAll();

            // Get unique years
            $years = array_unique(array_column($periods, 'year'));

            // Group months by year
            $monthsByYear = [];
            foreach ($periods as $period) {
                $year = $period['year'];
                $month = $period['month'];
                if (!isset($monthsByYear[$year])) {
                    $monthsByYear[$year] = [];
                }
                $monthsByYear[$year][] = $month;
            }

            return [
                'success' => true,
                'years' => array_values($years),
                'months_by_year' => $monthsByYear
            ];
        } catch (\Exception $e) {
            Yii::error('Get Payroll Periods Error: ' . $e->getMessage());
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Revert (delete) all payroll records for a specific month
     */
    public function actionRevertpayroll()
    {
        Yii::$app->response->format = Response::FORMAT_RAW;

        if (!Yii::$app->request->isPost) {
            Yii::$app->response->statusCode = 400;
            return 'Invalid request method';
        }

        $feature_id = $this->getFeatureId('Staff Payroll');
        $permissions = Yii::$app->Component->CheckPermissions(18, $feature_id)[0];
        if ($permissions['can_view'] == '0') {
            return $this->redirect(['humanresource/dashboard']);
        }
        if ($permissions['can_delete'] == '0') {
            Yii::$app->response->statusCode = 403;
            return 'Unauthorized access - Delete permission required';
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $data = Yii::$app->request->post();

            $department_id = filter_var($data['department_id'] ?? 0, FILTER_VALIDATE_INT);
            $year = filter_var($data['year'] ?? 0, FILTER_VALIDATE_INT);
            $month = filter_var($data['month'] ?? 0, FILTER_VALIDATE_INT);
            $reason = trim($data['reason'] ?? '');

            if (!$department_id || !$year || !$month || empty($reason)) {
                Yii::$app->response->statusCode = 400;
                return 'Invalid parameters. Department, Year, Month, and Reason are required.';
            }

            // Get department name for logging
            $departmentName = Yii::$app->db->createCommand("
                SELECT department_name FROM departments WHERE department_id = :id
            ")->bindValue(':id', $department_id)->queryScalar();

            // Get all payroll records for the selected filters
            $payrolls = Yii::$app->db->createCommand("
                SELECT sp.payroll_id, sp.status, sp.staff_id, 
                       CONCAT(s.first_name, ' ', s.last_name) as staff_name
                FROM staff_payroll sp
                JOIN staff s ON sp.staff_id = s.staff_id
                WHERE s.department_id = :department_id
                AND sp.month = :month
                AND sp.year = :year
                AND sp.school_id = :school_id
            ")->bindValues([
                ':department_id' => $department_id,
                ':month' => $month,
                ':year' => $year,
                ':school_id' => $this->school_id
            ])->queryAll();

            if (empty($payrolls)) {
                Yii::$app->response->statusCode = 404;
                return 'No payroll records found for the selected filters';
            }

            // Check if any payroll is Approved or Paid (cannot be reverted)
            $protectedStatuses = ['Approved', 'Paid'];
            $protectedCount = 0;
            $deletableCount = 0;

            foreach ($payrolls as $payroll) {
                if (in_array($payroll['status'], $protectedStatuses)) {
                    $protectedCount++;
                } else {
                    $deletableCount++;
                }
            }

            if ($protectedCount > 0 && $deletableCount == 0) {
                Yii::$app->response->statusCode = 400;
                return "Cannot revert: All {$protectedCount} payroll(s) are Approved or Paid. Only Draft and Rejected payrolls can be reverted.";
            }

            // Delete payroll records and their associations
            $deleted_count = 0;
            $skipped_count = 0;
            $deleted_allowances = 0;
            $deleted_deductions = 0;

            foreach ($payrolls as $payroll) {
                // Skip Approved and Paid payrolls
                if (in_array($payroll['status'], $protectedStatuses)) {
                    $skipped_count++;
                    continue;
                }

                $payroll_id = $payroll['payroll_id'];

                // Delete related allowances
                $deleted_allowances += Yii::$app->db->createCommand()->delete('payroll_allowances', [
                    'payroll_id' => $payroll_id,
                    'school_id' => $this->school_id
                ])->execute();

                // Delete related deductions
                $deleted_deductions += Yii::$app->db->createCommand()->delete('payroll_deductions', [
                    'payroll_id' => $payroll_id,
                    'school_id' => $this->school_id
                ])->execute();

                // Delete payroll record
                Yii::$app->db->createCommand()->delete('staff_payroll', [
                    'payroll_id' => $payroll_id,
                    'school_id' => $this->school_id
                ])->execute();

                $deleted_count++;

                // Log individual deletion
                Yii::$app->Component->Activitylog(
                    'Reverted payroll for: ' . $payroll['staff_name'],
                    'delete',
                    $payroll_id,
                    'payroll',
                    [
                        'staff_id' => $payroll['staff_id'],
                        'month' => $month,
                        'year' => $year,
                        'status' => $payroll['status'],
                        'reason' => $reason
                    ]
                );
            }

            $transaction->commit();

            // Log summary activity
            $monthNames = [
                1 => 'January',
                2 => 'February',
                3 => 'March',
                4 => 'April',
                5 => 'May',
                6 => 'June',
                7 => 'July',
                8 => 'August',
                9 => 'September',
                10 => 'October',
                11 => 'November',
                12 => 'December'
            ];
            $monthName = $monthNames[$month] ?? $month;

            Yii::$app->Component->Activitylog(
                "Bulk payroll revert: {$monthName} {$year} - " . ($departmentName ?? 'Unknown Dept'),
                'delete',
                null,
                'payroll',
                [
                    'department_id' => $department_id,
                    'department_name' => $departmentName,
                    'month' => $month,
                    'year' => $year,
                    'deleted_count' => $deleted_count,
                    'skipped_count' => $skipped_count,
                    'deleted_allowances' => $deleted_allowances,
                    'deleted_deductions' => $deleted_deductions,
                    'reason' => $reason
                ]
            );

            $message = "Successfully reverted {$deleted_count} payroll record(s)";
            if ($skipped_count > 0) {
                $message .= " ({$skipped_count} Approved/Paid payroll(s) were skipped)";
            }
            $message .= ". Removed {$deleted_allowances} allowances and {$deleted_deductions} deductions.";

            return $message;
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error('Revert Payroll Error: ' . $e->getMessage());
            Yii::$app->response->statusCode = 500;
            return 'Failed to revert payroll: ' . $e->getMessage();
        }
    }

    /**
     * View and download payslips for approved/paid payrolls
     */
    public function actionPayslips()
    {
        $feature_id = $this->getFeatureId('Staff Payroll');
        $permissions = Yii::$app->Component->CheckPermissions(18, $feature_id)[0];
        if ($permissions['can_view'] == '0') {
            return $this->redirect(['humanresource/dashboard']);
        }
        $session_id = Yii::$app->Component->ActiveSession();

        if ($permissions['can_view'] == '0') {
            Yii::$app->session->setFlash('toast', 'Unauthorized access.');
            return $this->redirect(['site/index']);
        }

        $filter = [];
        $payslips = [];

        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();

            if (isset($data['incoming'])) {
                $role_id = filter_var($data['role_id'] ?? 0, FILTER_VALIDATE_INT);
                $year = filter_var($data['year'] ?? 0, FILTER_VALIDATE_INT);
                $month = filter_var($data['month'] ?? 0, FILTER_VALIDATE_INT);

                if (!$role_id || !$year || !$month) {
                    Yii::$app->session->setFlash('toast', 'Invalid parameters');
                    return $this->redirect(['humanresource/payroll']);
                }

                // Get all approved and paid payrolls for the selected filters
                $payslips = Yii::$app->db->createCommand("
                    SELECT 
                        sp.*,
                        CONCAT(s.first_name, ' ', s.last_name) as staff_name,
                        s.email,
                        s.phone,
                        r.name as role_name,
                        dep.department_name,
                        des.designation_name,
                        ct.type_name as contract_type_name
                    FROM staff_payroll sp
                    JOIN staff s ON sp.staff_id = s.staff_id
                    LEFT JOIN roles r ON s.role_id = r.id
                    LEFT JOIN departments dep ON s.department_id = dep.department_id
                    LEFT JOIN designations des ON s.designation_id = des.designation_id
                    LEFT JOIN payroll p ON p.staff_id = s.staff_id
                    LEFT JOIN contract_types ct ON ct.contract_id = p.contract_type
                    WHERE s.role_id = :role_id
                    AND sp.month = :month
                    AND sp.year = :year
                    AND sp.school_id = :school_id
                    AND sp.status IN ('Approved', 'Paid')
                    ORDER BY s.first_name ASC
                ")->bindValues([
                    ':role_id' => $role_id,
                    ':month' => $month,
                    ':year' => $year,
                    ':school_id' => $this->school_id
                ])->queryAll();

                $filter['role_id'] = $role_id;
                $filter['month'] = $month;
                $filter['year'] = $year;

                // Log activity
                Yii::$app->Component->Activitylog(
                    'Viewed payslips for role: ' . $role_id . ', Month: ' . $month . ', Year: ' . $year,
                    'view',
                    null,
                    'payroll',
                    ['role' => $role_id, 'month' => $month, 'year' => $year]
                );
            }
        }

        $roles = Yii::$app->db->createCommand("SELECT * FROM roles WHERE id != 4")->queryAll();

        return $this->render('payslips', [
            'can' => $permissions,
            'roles' => $roles,
            'payslips' => $payslips,
            'filter' => $filter
        ]);
    }

    /**
     * Print payroll details with status watermark (POST only)
     */
    public function actionPrintpayroll()
    {
        // Only accept POST requests
        if (!Yii::$app->request->isPost) {
            Yii::$app->session->setFlash('toast', 'Invalid request method. Only POST is allowed.');
            return $this->redirect(['humanresource/payroll']);
        }

        $feature_id = $this->getFeatureId('Staff Payroll');
        $permissions = Yii::$app->Component->CheckPermissions(18, $feature_id)[0];
        if ($permissions['can_view'] == '0') {
            return $this->redirect(['humanresource/dashboard']);
        }

        // Get payroll ID from POST data
        $data = Yii::$app->request->post();
        $id = filter_var($data['payroll_id'] ?? 0, FILTER_VALIDATE_INT);

        if (!$id) {
            Yii::$app->session->setFlash('toast', 'Invalid payroll ID.');
            return $this->redirect(['humanresource/payroll']);
        }

        // Validate referrer (optional security check)
        $referer = Yii::$app->request->getReferrer();
        if ($referer && strpos($referer, 'humanresource/payroll') === false) {
            Yii::$app->session->setFlash('toast', 'Invalid request source.');
            return $this->redirect(['humanresource/payroll']);
        }

        // Get payroll details
        $payroll = Yii::$app->db->createCommand("
            SELECT 
                sp.*,
                CONCAT(s.first_name, ' ', s.last_name) as staff_name,
                s.email,
                s.phone,
                s.doj,
                r.name as role_name,
                dep.department_name,
                des.designation_name,
                ct.type_name as contract_type_name
            FROM staff_payroll sp
            JOIN staff s ON sp.staff_id = s.staff_id
            LEFT JOIN roles r ON s.role_id = r.id
            LEFT JOIN departments dep ON s.department_id = dep.department_id
            LEFT JOIN designations des ON s.designation_id = des.designation_id
            LEFT JOIN payroll p ON p.staff_id = s.staff_id
            LEFT JOIN contract_types ct ON ct.contract_id = p.contract_type
            WHERE sp.payroll_id = :payroll_id 
            AND sp.school_id = :school_id
        ")->bindValues([
            ':payroll_id' => $id,
            ':school_id' => $this->school_id
        ])->queryOne();

        if (!$payroll) {
            Yii::$app->session->setFlash('toast', 'Payroll not found');
            return $this->redirect(['humanresource/payroll']);
        }

        // Get allowances
        $allowances = Yii::$app->db->createCommand("
            SELECT * FROM payroll_allowances 
            WHERE payroll_id = :payroll_id 
            AND school_id = :school_id
            ORDER BY allowance_id ASC
        ")->bindValues([
            ':payroll_id' => $id,
            ':school_id' => $this->school_id
        ])->queryAll();

        // Get deductions
        $deductions = Yii::$app->db->createCommand("
            SELECT * FROM payroll_deductions 
            WHERE payroll_id = :payroll_id 
            AND school_id = :school_id
            ORDER BY deduction_id ASC
        ")->bindValues([
            ':payroll_id' => $id,
            ':school_id' => $this->school_id
        ])->queryAll();

        // If no individual allowances/deductions found but totals exist, create fallback entries
        if (empty($allowances) && $payroll['total_allowance'] > 0) {
            $allowances = [
                ['type' => 'Total Allowances', 'amount' => $payroll['total_allowance']]
            ];
        }

        if (empty($deductions) && $payroll['total_deduction'] > 0) {
            $deductions = [
                ['type' => 'Total Deductions', 'amount' => $payroll['total_deduction']]
            ];
        }

        // Get school information
        $school = Yii::$app->db->createCommand("
            SELECT * FROM school 
            WHERE school_id = :school_id
        ")->bindValue(':school_id', $this->school_id)->queryOne();

        // Fallback if school not found
        if (!$school) {
            $school = [
                'school_name' => 'School Management System',
                'address' => '',
                'phone' => '',
                'email' => ''
            ];
        }

        $months = [
            1 => 'January',
            2 => 'February',
            3 => 'March',
            4 => 'April',
            5 => 'May',
            6 => 'June',
            7 => 'July',
            8 => 'August',
            9 => 'September',
            10 => 'October',
            11 => 'November',
            12 => 'December'
        ];

        // Generate HTML for print/PDF
        $html = $this->renderPartial('print_payroll', [
            'payroll' => $payroll,
            'allowances' => $allowances,
            'deductions' => $deductions,
            'school' => $school,
            'months' => $months
        ]);

        // Log activity
        Yii::$app->Component->Activitylog(
            'Printed payroll for ' . $payroll['staff_name'],
            'view',
            $id,
            'payroll',
            ['month' => $payroll['month'], 'year' => $payroll['year']]
        );

        Yii::$app->response->format = Response::FORMAT_RAW;
        Yii::$app->response->headers->add('Content-Type', 'text/html; charset=utf-8');
        return $html;
    }

    public function actionStudentattendance()
    {
        $permissions = Yii::$app->Component->CheckPermissions(5, 26)[0];
        $session_id = Yii::$app->Component->ActiveSession();
        if ($permissions['can_view'] == '0') {
            Yii::$app->session->setFlash('toast', 'Unauthorized access.');
            return $this->redirect(['students/index']);
        }


        $filter = [];
        $students = [];

        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();

            // {"incoming":"true","user_role":"1","attendance_date":"13-01-2025","for":"search"}
            if (isset($data['incoming'])) {
                $where = '';
                // Add filters based on posted data
                if (!empty($postData['admission_no'])) {
                    $where .= " AND std.admission_no = '" . addslashes($data['admission_no']) . "'";
                }
                if (!empty($postData['roll_no'])) {
                    $where .= " AND std.roll_no = '" . addslashes($data['roll_no']) . "'";
                }
                if (!empty($postData['name'])) {
                    $name = addslashes($data['name']);
                    $where .= " AND (std.first_name LIKE '%$name%' OR std.last_name LIKE '%$name%')";
                }
                if (!empty($postData['class'])) {
                    $where .= " AND classes.id = " . (int) $data['class'];
                }
                if (!empty($postData['section'])) {
                    $where .= " AND sections.id = " . (int) $data['section'];
                }
                $date =  date('Y-m-d', strtotime($data['attendance_date']));
                $students = Yii::$app->db->createCommand(
                    "SELECT DISTINCT 
                        std.student_id, 
                        std.admission_no,  
                        std.roll_no, 
                        CONCAT(std.first_name, ' ', std.last_name) as std_name,
                        par.father_name, 
                        std.gender, 
                        std_cat.name as name
                    FROM students std
                    LEFT JOIN parents par ON std.student_id = par.student_id
                    LEFT JOIN classes ON classes.id = std.class_id
                    LEFT JOIN sections ON sections.id = std.section_id
                    LEFT JOIN student_categories std_cat ON std_cat.id = std.category_id
                    WHERE std.disable_id IS NULL $where AND std.session_id = $session_id AND
                        std.school_id = '" . $this->school_id . "' AND
                        par.school_id = '" . $this->school_id . "'
                    ORDER BY std.admission_no, std.roll_no "
                )->queryAll();


                foreach ($students as $key => &$student) {

                    $staff_att  = Yii::$app->db->createCommand(
                        "SELECT * FROM staff_attendance st_att 
                            WHERE st_att.is_student = '" . $student['student_id'] . "'
                            AND st_att.attendance_date = '" . $date . "' AND st_att.staff_id IS NULL
                            AND st_att.school_id = '" . $this->school_id . "'"
                    )->queryOne();
                    // echo "SELECT * FROM staff_attendance st_att 
                    //         WHERE st_att.is_student = '" . $student['student_id'] . "'
                    //         AND st_att.attendance_date = '" . $date . "' AND st_att.staff_id IS NULL";
                    // exit;

                    if ($staff_att) {
                        $student['attendance_id'] = $staff_att['attendance_id'];
                        $student['attendance_type'] = $staff_att['attendance_type'];
                        $student['attendance_date'] = $staff_att['attendance_date'];
                        $student['comments'] = $staff_att['comments'];
                    }
                }

                $filter['date'] = $date;
            } else if (isset($data['save_data'])) {

                $transaction = Yii::$app->db->beginTransaction();
                try {
                    $total = $data['total'];
                    $date =  date('Y-m-d', strtotime($data['date']));
                    $user_role = $data['user_role'];
                    $filter['user_role'] = $user_role;
                    $filter['date'] = $data['date'];
                    // {"date":"14-01-2025","save_data":"true","user_role":"",
                    //  "staff_id1":"1","attendencetype1":"present","comments1":"On Time!",
                    //  "staff_id2":"5","attendencetype2":"present","comments2":"On Time!!","total":"2"}

                    for ($i = 1; $i <= $total; $i++) {
                        $student_id = $data['student_id' . $i];
                        $attendance_id = $data['attendance_id' . $i];
                        $attendencetype = $data['attendencetype' . $i];
                        $comments = $data['comments' . $i];
                        if ($attendance_id) {
                            Yii::$app->db->createCommand()->update('staff_attendance', [
                                'attendance_date' => $date, //2025-01-14
                                'attendance_type' => $attendencetype,
                                'is_student' => $student_id,
                                'comments' => $comments,
                                'session_id' => $session_id,
                                'school_id' => $this->school_id
                            ], ['attendance_id' => $attendance_id])->execute();
                        } else {
                            Yii::$app->db->createCommand()->insert('staff_attendance', [
                                'attendance_date' => $date, //2025-01-14
                                'attendance_type' => $attendencetype,
                                'is_student' => $student_id,
                                'comments' => $comments,
                                'session_id' => $session_id,
                                'school_id' => $this->school_id
                            ])->execute();
                        }
                    }
                    $transaction->commit();
                    Yii::$app->session->setFlash('toast', 'Attendance added successfully!');
                    return $this->redirect(['humanresource/studentattendance']);
                    // echo json_encode($data);
                    // exit;
                } catch (\Exception $e) {
                    $transaction->rollBack();
                    Yii::$app->session->setFlash('toast', 'Internal Exception: ' . $e->getMessage());
                    return $this->redirect(['humanresource/studentattendance']);
                }
            }
        }



        $session = Yii::$app->db->createCommand("SELECT * FROM session WHERE session_id = $session_id ")->queryOne();
        $classes = Yii::$app->Component->Classes();
        $sections = Yii::$app->Component->Sections();
        $student_categories = Yii::$app->db->createCommand("SELECT * FROM `student_categories`")->queryAll();


        return $this->render('studentattendance', [
            'can' => $permissions,
            'classes' => $classes,
            'sections' => $sections,
            'student_categories' => $student_categories,
            'students' => $students,
            'filter' => $filter
        ]);
    }
    /**
     * Payroll Approval Page - View and approve pending payrolls
     */
    public function actionPayrollapproval()
    {
        $feature_id = $this->getFeatureId('Staff Payroll');
        $permissions = Yii::$app->Component->CheckPermissions(18, $feature_id)[0];
        if ($permissions['can_view'] == '0') {
            return $this->redirect(['humanresource/dashboard']);
        }
        $session_id = Yii::$app->Component->ActiveSession();

        if ($permissions['can_view'] == '0') {
            Yii::$app->session->setFlash('toast', 'Unauthorized access.');
            return $this->redirect(['site/index']);
        }

        // Get current user's role
        $user_array = Yii::$app->session->get('user_array');
        $current_user_role = $user_array['role_id'] ?? null;

        if (!$current_user_role) {
            Yii::$app->session->setFlash('toast', 'User role not found. Please login again.');
            return $this->redirect(['site/index']);
        }

        // Get approval configurations for current user's role
        $approval_configs = Yii::$app->db->createCommand("
            SELECT pac.*, d.department_name, r.name as role_name
            FROM payroll_approval_config pac
            LEFT JOIN departments d ON pac.department_id = d.department_id
            LEFT JOIN roles r ON pac.approver_role_id = r.id
            WHERE pac.is_active = 1
            AND pac.approver_role_id = :role_id
            AND pac.school_id = :school_id
            ORDER BY pac.department_id ASC
        ")->bindValues([
            ':role_id' => $current_user_role,
            ':school_id' => $this->school_id
        ])->queryAll();

        // Get departments that user can approve (from configs)
        $allowed_department_ids = [];
        $has_all_departments = false;
        foreach ($approval_configs as $config) {
            if ($config['department_id'] == 0) {
                $has_all_departments = true;
                break;
            } else {
                $allowed_department_ids[] = $config['department_id'];
            }
        }

        $filter = [];
        $payrolls = [];

        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();

            if (isset($data['incoming'])) {
                $role_id = filter_var($data['role_id'] ?? 0, FILTER_VALIDATE_INT);
                $department_id = filter_var($data['department_id'] ?? 0, FILTER_VALIDATE_INT);
                $year = filter_var($data['year'] ?? 0, FILTER_VALIDATE_INT);
                $month = filter_var($data['month'] ?? 0, FILTER_VALIDATE_INT);
                $status = $data['status'] ?? 'Pending Approval';

                if (!$year || !$month) {
                    Yii::$app->session->setFlash('toast', 'Please select Year and Month');
                    return $this->redirect(['humanresource/payrollapproval']);
                }

                // Build department filter based on approval configs
                $dept_where = '';
                $dept_params = [];
                if (!$has_all_departments && !empty($allowed_department_ids)) {
                    $dept_placeholders = [];
                    foreach ($allowed_department_ids as $idx => $dept_id) {
                        $placeholder = ':dept_' . $idx;
                        $dept_placeholders[] = $placeholder;
                        $dept_params[$placeholder] = $dept_id;
                    }
                    $dept_where = " AND s.department_id IN (" . implode(',', $dept_placeholders) . ")";
                }

                // Build query for payrolls - show only Pending Approval, Approved, and Rejected statuses
                $sql = "
                    SELECT 
                        sp.*,
                        CONCAT(s.first_name, ' ', s.last_name) as staff_name,
                        s.email,
                        s.phone,
                        s.department_id,
                        r.name as role_name,
                        dep.department_name,
                        des.designation_name,
                        ct.type_name as contract_type_name
                    FROM staff_payroll sp
                    JOIN staff s ON sp.staff_id = s.staff_id
                    LEFT JOIN roles r ON s.role_id = r.id
                    LEFT JOIN departments dep ON s.department_id = dep.department_id
                    LEFT JOIN designations des ON s.designation_id = des.designation_id
                    LEFT JOIN payroll p ON p.staff_id = s.staff_id
                    LEFT JOIN contract_types ct ON ct.contract_id = p.contract_type
                    WHERE sp.school_id = :school_id
                    AND sp.month = :month
                    AND sp.year = :year
                    AND sp.status IN ('Pending Approval', 'Approved', 'Rejected')
                ";
                $params = [
                    ':school_id' => $this->school_id,
                    ':month' => $month,
                    ':year' => $year
                ];

                if ($role_id) {
                    $sql .= " AND s.role_id = :role_id";
                    $params[':role_id'] = $role_id;
                }
                if ($department_id) {
                    $sql .= " AND s.department_id = :department_id";
                    $params[':department_id'] = $department_id;
                }

                $sql .= $dept_where;
                $params = array_merge($params, $dept_params);
                $sql .= " ORDER BY s.first_name ASC";

                $payrolls = Yii::$app->db->createCommand($sql)->bindValues($params)->queryAll();

                // Get allowances and deductions for each payroll
                foreach ($payrolls as &$payroll) {
                    $payroll['allowances'] = Yii::$app->db->createCommand("
                        SELECT * FROM payroll_allowances 
                        WHERE payroll_id = :payroll_id 
                        AND school_id = :school_id
                    ")->bindValues([
                        ':payroll_id' => $payroll['payroll_id'],
                        ':school_id' => $this->school_id
                    ])->queryAll();

                    $payroll['deductions'] = Yii::$app->db->createCommand("
                        SELECT * FROM payroll_deductions 
                        WHERE payroll_id = :payroll_id 
                        AND school_id = :school_id
                    ")->bindValues([
                        ':payroll_id' => $payroll['payroll_id'],
                        ':school_id' => $this->school_id
                    ])->queryAll();
                }

                $filter = [
                    'role_id' => $role_id,
                    'department_id' => $department_id,
                    'month' => $month,
                    'year' => $year,
                    'status' => 'Pending Approval, Approved, Rejected'
                ];
            }
        }

        // Get roles (only those user can approve based on config)
        $roles = [];
        if ($has_all_departments) {
            $roles = Yii::$app->db->createCommand("SELECT * FROM roles WHERE id != 4")->queryAll();
        } else {
            // Get roles from staff in allowed departments
            if (!empty($allowed_department_ids)) {
                $dept_placeholders = [];
                $dept_params = [];
                foreach ($allowed_department_ids as $idx => $dept_id) {
                    $placeholder = ':dept_role_' . $idx;
                    $dept_placeholders[] = $placeholder;
                    $dept_params[$placeholder] = $dept_id;
                }
                $roles = Yii::$app->db->createCommand("
                    SELECT DISTINCT r.*
                    FROM roles r
                    JOIN staff s ON s.role_id = r.id
                    WHERE s.department_id IN (" . implode(',', $dept_placeholders) . ")
                    AND s.school_id = :school_id
                    AND r.id != 4
                ")->bindValues(array_merge($dept_params, [':school_id' => $this->school_id]))->queryAll();
            }
        }

        // Get departments (only those user can approve)
        $departments = [];
        if ($has_all_departments) {
            $departments = Yii::$app->db->createCommand("SELECT * FROM departments")->queryAll();
        } else {
            if (!empty($allowed_department_ids)) {
                $dept_placeholders = [];
                $dept_params = [];
                foreach ($allowed_department_ids as $idx => $dept_id) {
                    $placeholder = ':dept_list_' . $idx;
                    $dept_placeholders[] = $placeholder;
                    $dept_params[$placeholder] = $dept_id;
                }
                $departments = Yii::$app->db->createCommand("
                    SELECT * FROM departments 
                    WHERE department_id IN (" . implode(',', $dept_placeholders) . ")
                ")->bindValues($dept_params)->queryAll();
            }
        }

        // Log activity
        Yii::$app->Component->Activitylog(
            'Viewed payroll approval page',
            'view',
            null,
            'payroll',
            ['user_role' => $current_user_role]
        );

        // If AJAX request, return only the payroll list partial
        if (Yii::$app->request->isAjax) {
            return $this->renderPartial('_payroll_approval_list', [
                'can' => $permissions,
                'payrolls' => $payrolls,
                'months' => [
                    1 => 'January',
                    2 => 'February',
                    3 => 'March',
                    4 => 'April',
                    5 => 'May',
                    6 => 'June',
                    7 => 'July',
                    8 => 'August',
                    9 => 'September',
                    10 => 'October',
                    11 => 'November',
                    12 => 'December'
                ],
                'approval_configs' => $approval_configs,
                'has_all_departments' => $has_all_departments,
                'allowed_department_ids' => $allowed_department_ids
            ]);
        }

        return $this->render('payroll_approval', [
            'can' => $permissions,
            'payrolls' => $payrolls,
            'filter' => $filter,
            'roles' => $roles,
            'departments' => $departments,
            'approval_configs' => $approval_configs,
            'has_all_departments' => $has_all_departments,
            'allowed_department_ids' => $allowed_department_ids
        ]);
    }

    public function actionAttendancereport()
    {
        $permissions = Yii::$app->Component->CheckPermissions(5, 27)[0];
        $session_id = Yii::$app->Component->ActiveSession();
        if ($permissions['can_view'] == '0') {
            Yii::$app->session->setFlash('toast', 'Unauthorized access.');
            return $this->redirect(['students/index']);
        }
        $user_list = [];
        $filter = [];
        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();

            // {"incoming":"true","user_role":"4","class":"1","section":"1","attendance_date":"2025-02-02","for":"search"}
            if (isset($postData['incoming'])) {
                $where = '';
                $role = $postData['user_role'];
                $class = $postData['class'] ?? '';
                $section = $postData['section'] ?? '';
                $date = date('Y-m-d', strtotime($postData['attendance_date']));

                $role_name = Yii::$app->db->createCommand("SELECT * FROM `roles` where id= $role AND school_id = '" . $this->school_id . "'")->queryOne();
                $role_name = $role_name['name'];
                if ($role == 4) {

                    $where = " AND std.class_id = $class AND std.section_id = $section ";
                    $user_list = Yii::$app->db->createCommand(
                        "SELECT DISTINCT 
                                std.student_id AS user_id,
                                std.admission_no,  
                                std.roll_no, 
                                CONCAT(std.first_name, ' ', std.last_name, ' (', classes.class_name, ' ', sections.section_name, ')') AS name,
                                '$role' AS role_id,
                                '$role_name' AS role_name,
                                st_att.attendance_id,
                                st_att.attendance_type,
                                st_att.attendance_date,
                                st_att.comments
                            FROM students std
                            LEFT JOIN classes ON classes.id = std.class_id
                            LEFT JOIN sections ON sections.id = std.section_id
                            LEFT JOIN student_categories std_cat ON std_cat.id = std.category_id
                            LEFT JOIN staff_attendance st_att 
                                ON (st_att.is_student = std.student_id 
                                AND st_att.attendance_date = '$date'
                                AND st_att.staff_id IS NULL)
                            WHERE std.disable_id IS NULL $where 
                            AND std.session_id = $session_id
                            AND std.school_id = '" . $this->school_id . "'
                            AND st_att.school_id = '" . $this->school_id . "'
                            ORDER BY std.admission_no, std.roll_no"
                    )->queryAll();

                    $filter['user_role'] = $role;
                    $filter['class'] = $class;
                    $filter['section'] = $section;
                    $filter['date'] = $date;
                } else {
                    $user_role = $postData['user_role'];
                    $date =  date('Y-m-d', strtotime($postData['attendance_date']));
                    $sql = "SELECT s.staff_id as user_id,
                     CONCAT(s.first_name,' ',s.last_name) as name,
                        dep.department_name, s.doj,
                        '$role' AS role_id,
                        '$role_name' AS role_name
                        FROM staff s
                        LEFT JOIN departments dep on (s.department_id=dep.department_id) 
                        WHERE (s.role_id=$user_role)
                            AND s.school_id = '" . $this->school_id . "'";
                    $user_list  = Yii::$app->db->createCommand($sql)->queryAll();

                    foreach ($user_list as $key => &$staff) {

                        $staff_att  = Yii::$app->db->createCommand(
                            "SELECT * FROM staff_attendance st_att 
                        WHERE st_att.staff_id>0 AND st_att.staff_id = '" . $staff['user_id'] . "'
                        AND st_att.attendance_date = '" . $date . "' 
                        AND st_att.school_id = '" . $this->school_id . "'
                        "
                        )->queryOne();
                        if ($staff_att) {
                            $staff['attendance_type'] = $staff_att['attendance_type'];
                            $staff['attendance_date'] = $staff_att['attendance_date'];
                            $staff['comments'] = $staff_att['comments'];
                        }
                    }

                    $filter['user_role'] = $user_role;
                    $filter['date'] = $date;


                    $filter['user_role'] = $user_role;
                    $filter['date'] = $date;
                }
            }
        }

        $session = Yii::$app->db->createCommand("SELECT * FROM session WHERE session_id = $session_id ")->queryOne();
        $roles = Yii::$app->db->createCommand("SELECT * FROM roles")->queryAll();
        $designation = Yii::$app->db->createCommand("SELECT * FROM designations")->queryAll();
        $department = Yii::$app->db->createCommand("SELECT * FROM departments")->queryAll();
        $classes = Yii::$app->Component->Classes();
        $sections = Yii::$app->Component->Sections();
        $student_categories = Yii::$app->db->createCommand("SELECT * FROM `student_categories`")->queryAll();





        return $this->render('attendancereport', [
            'can' => $permissions,
            'session' => $session,
            'classes' => $classes,
            'sections' => $sections,
            'student_categories' => $student_categories,
            'roles' => $roles,
            'designations' => $designation,
            'departments' => $department,
            'user_list' => $user_list,
            'filter' => $filter
        ]);
    }

    /**
     * Leave Types Management
     */
    public function actionLeavetypes()
    {
        $feature_id = $this->getFeatureId('Apply Leave');
        $permissions = Yii::$app->Component->CheckPermissions(18, $feature_id)[0];
        if ($permissions['can_view'] == '0') {
            return $this->redirect(['humanresource/dashboard']);
        }
        $session_id = Yii::$app->Component->ActiveSession();

        if ($permissions['can_view'] == '0') {
            Yii::$app->session->setFlash('toast', 'Unauthorized access.');
            return $this->redirect(['site/index']);
        }

        // Get all leave types for this school
        $leave_types = Yii::$app->db->createCommand("
            SELECT * FROM leave_types 
            WHERE school_id = :school_id 
            ORDER BY created_at DESC
        ")->bindValue(':school_id', $this->school_id)->queryAll();

        return $this->render('leavetypes', [
            'can' => $permissions,
            'leave_types' => $leave_types,
            'session_id' => $session_id
        ]);
    }

    /**
     * Save or Update Leave Type (AJAX)
     */
    public function actionSaveleavetype()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $feature_id = $this->getFeatureId('Apply Leave');
        $permissions = Yii::$app->Component->CheckPermissions(18, $feature_id)[0];
        if ($permissions['can_view'] == '0') {
            return $this->redirect(['humanresource/dashboard']);
        }

        if (!Yii::$app->request->isPost) {
            return ['success' => false, 'message' => 'Invalid request method'];
        }

        if ($permissions['can_add'] == '0' && $permissions['can_edit'] == '0') {
            return ['success' => false, 'message' => 'Unauthorized access'];
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $data = Yii::$app->request->post();
            $leave_type_id = filter_var($data['leave_type_id'] ?? 0, FILTER_VALIDATE_INT);

            $name = trim($data['name'] ?? '');
            $code = trim($data['code'] ?? '');
            $description = trim($data['description'] ?? '');
            $max_days = filter_var($data['max_days'] ?? 0, FILTER_VALIDATE_INT);
            $max_days_staff = filter_var($data['max_days_staff'] ?? null, FILTER_VALIDATE_INT);
            $max_days_student = filter_var($data['max_days_student'] ?? null, FILTER_VALIDATE_INT);
            $carry_forward = filter_var($data['carry_forward'] ?? 0, FILTER_VALIDATE_INT);
            $status = filter_var($data['status'] ?? 1, FILTER_VALIDATE_INT);
            $widget_color = trim($data['widget_color'] ?? 'blue');

            if (empty($name) || empty($code)) {
                return ['success' => false, 'message' => 'Name and Code are required'];
            }

            $leave_type_data = [
                'name' => $name,
                'code' => strtoupper($code),
                'description' => $description,
                'max_days' => $max_days,
                'max_days_staff' => $max_days_staff > 0 ? $max_days_staff : null,
                'max_days_student' => $max_days_student > 0 ? $max_days_student : null,
                'carry_forward' => $carry_forward,
                'status' => $status,
                'widget_color' => $widget_color,
                'school_id' => $this->school_id
            ];

            if ($leave_type_id > 0) {
                // Update existing
                Yii::$app->db->createCommand()->update(
                    'leave_types',
                    $leave_type_data,
                    ['leave_type_id' => $leave_type_id, 'school_id' => $this->school_id]
                )->execute();
                $message = 'Leave type updated successfully!';
                $action = 'update';
            } else {
                // Insert new
                $leave_type_data['created_at'] = date('Y-m-d H:i:s');
                Yii::$app->db->createCommand()->insert('leave_types', $leave_type_data)->execute();
                $leave_type_id = Yii::$app->db->getLastInsertID();
                $message = 'Leave type created successfully!';
                $action = 'create';
            }

            $transaction->commit();

            // Log activity
            Yii::$app->Component->Activitylog(
                ($action == 'create' ? 'Created' : 'Updated') . ' leave type: ' . $name,
                $action,
                $leave_type_id,
                'leave_type',
                ['name' => $name, 'code' => $code]
            );

            return [
                'success' => true,
                'message' => $message,
                'leave_type_id' => $leave_type_id
            ];
        } catch (\Exception $e) {
            $transaction->rollBack();
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * New Leave Application Page - For both staff and students
     */
    public function actionNewleave()
    {
        $feature_id = $this->getFeatureId('Apply Leave');
        $permissions = Yii::$app->Component->CheckPermissions(18, $feature_id)[0];
        if ($permissions['can_view'] == '0') {
            return $this->redirect(['humanresource/dashboard']);
        }
        $session_id = Yii::$app->Component->ActiveSession();

        if ($permissions['can_view'] == '0') {
            Yii::$app->session->setFlash('toast', 'Unauthorized access.');
            return $this->redirect(['site/index']);
        }

        // Check if editing existing leave
        $leave_id = Yii::$app->request->get('leave_id');
        $leave = null;
        $isEdit = false;

        if ($leave_id) {
            if ($permissions['can_edit'] == '0') {
                Yii::$app->session->setFlash('toast', 'Unauthorized access - Edit permission required.');
                return $this->redirect(['humanresource/leaves']);
            }

            $leave = Yii::$app->db->createCommand("
                SELECT 
                    l.*,
                    lt.name as leave_type_name,
                    CONCAT(COALESCE(staff.first_name, stf.first_name, ''), ' ', COALESCE(staff.last_name, stf.last_name, '')) as applicant_name,
                    COALESCE(staff.staff_id, stf.student_id) as applicant_id,
                    COALESCE(staff.role_id, 0) as applicant_role_id,
                    l.applicant_type
                FROM leaves l
                LEFT JOIN leave_types lt ON l.leave_type_id = lt.leave_type_id
                LEFT JOIN staff ON (staff.staff_id = l.applicant_id AND l.applicant_type = 'staff')
                LEFT JOIN students stf ON (stf.student_id = l.applicant_id AND l.applicant_type = 'student')
                WHERE l.leave_id = :leave_id AND l.school_id = :school_id
            ")->bindValues([
                ':leave_id' => $leave_id,
                ':school_id' => $this->school_id
            ])->queryOne();

            if (!$leave) {
                Yii::$app->session->setFlash('toast', 'Leave not found.');
                return $this->redirect(['humanresource/leaves']);
            }

            // Check if leave can be edited (only pending leaves)
            if ($leave['status'] != 'pending') {
                Yii::$app->session->setFlash('toast', 'Only pending leaves can be edited.');
                return $this->redirect(['humanresource/leaves']);
            }

            $isEdit = true;
        }

        // Get leave types
        $leave_types = Yii::$app->db->createCommand("
            SELECT * FROM leave_types 
            WHERE school_id = :school_id 
            AND status = 1
            ORDER BY name ASC
        ")->bindValue(':school_id', $this->school_id)->queryAll();

        // Get roles for filtering
        $roles = Yii::$app->db->createCommand("SELECT * FROM roles WHERE active = 1")->queryAll();

        return $this->render('newleave', [
            'can' => $permissions,
            'leave_types' => $leave_types,
            'roles' => $roles,
            'session_id' => $session_id,
            'leave' => $leave,
            'isEdit' => $isEdit
        ]);
    }

    /**
     * Get applicants (staff or students) by role - AJAX endpoint
     */
    public function actionGetapplicants()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isPost) {
            return ['success' => false, 'message' => 'Invalid request method'];
        }

        try {
            $data = Yii::$app->request->post();
            $role_id = filter_var($data['role_id'] ?? 0, FILTER_VALIDATE_INT);

            if (!$role_id) {
                return ['success' => false, 'message' => 'Invalid role ID'];
            }

            $applicants = [];

            if ($role_id == 4) {
                // Students - Limit to 500 to prevent timeout
                $applicants = Yii::$app->db->createCommand("
                    SELECT 
                        student_id as id,
                        CONCAT(first_name, ' ', last_name, ' (', admission_no, ')') as name,
                        'student' as type
                    FROM students
                    WHERE school_id = :school_id
                    AND disable_id IS NULL
                    ORDER BY first_name ASC
                    LIMIT 500
                ")->bindValue(':school_id', $this->school_id)->queryAll();
            } else {
                // Staff - Limit to 500 to prevent timeout
                $applicants = Yii::$app->db->createCommand("
                    SELECT 
                        s.staff_id as id,
                        CONCAT(s.first_name, ' ', s.last_name, ' (', COALESCE(d.designation_name, ''), ')') as name,
                        'staff' as type
                    FROM staff s
                    LEFT JOIN designations d ON s.designation_id = d.designation_id
                    WHERE s.role_id = :role_id
                    AND s.school_id = :school_id
                    AND (s.disable_id IS NULL OR s.disable_id = '')
                    ORDER BY s.first_name ASC
                    LIMIT 500
                ")->bindValues([
                    ':role_id' => $role_id,
                    ':school_id' => $this->school_id
                ])->queryAll();
            }

            return [
                'success' => true,
                'applicants' => $applicants
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Save new leave application - AJAX endpoint
     */
    public function actionSaveleaveapplication()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $feature_id = $this->getFeatureId('Apply Leave');
        $permissions = Yii::$app->Component->CheckPermissions(18, $feature_id)[0];
        if ($permissions['can_view'] == '0') {
            return $this->redirect(['humanresource/dashboard']);
        }

        if (!Yii::$app->request->isPost) {
            return ['success' => false, 'message' => 'Invalid request method'];
        }

        $data = Yii::$app->request->post();
        $leave_id = isset($data['leave_id']) && $data['leave_id'] ? intval($data['leave_id']) : null;
        $isEdit = $leave_id !== null;

        // Check permissions
        if ($isEdit) {
            if ($permissions['can_edit'] == '0') {
                return ['success' => false, 'message' => 'Unauthorized access - Edit permission required'];
            }
        } else {
            if ($permissions['can_add'] == '0') {
                return ['success' => false, 'message' => 'Unauthorized access - Add permission required'];
            }
        }

        $session_id = Yii::$app->Component->ActiveSession();
        $transaction = Yii::$app->db->beginTransaction();

        try {
            $role_id = filter_var($data['role_id'] ?? 0, FILTER_VALIDATE_INT);
            $applicant_id = filter_var($data['applicant_id'] ?? 0, FILTER_VALIDATE_INT);
            $applicant_type = trim($data['applicant_type'] ?? '');
            $leave_type_id = filter_var($data['leave_type_id'] ?? 0, FILTER_VALIDATE_INT);
            $start_date = trim($data['start_date'] ?? '');
            $end_date = trim($data['end_date'] ?? '');
            $reason = trim($data['reason'] ?? '');

            // Validation
            if (!$role_id) {
                return ['success' => false, 'message' => 'Role Type is required'];
            }

            if (!$applicant_id || !$leave_type_id) {
                return ['success' => false, 'message' => 'Applicant and Leave Type are required'];
            }

            if (!in_array($applicant_type, ['staff', 'student'])) {
                return ['success' => false, 'message' => 'Invalid applicant type'];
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

            if ($isEdit) {
                // Check if leave exists and is pending
                $existing_leave = Yii::$app->db->createCommand("
                    SELECT * FROM leaves 
                    WHERE leave_id = :leave_id AND school_id = :school_id
                ")->bindValues([
                    ':leave_id' => $leave_id,
                    ':school_id' => $this->school_id
                ])->queryOne();

                if (!$existing_leave) {
                    return ['success' => false, 'message' => 'Leave not found'];
                }

                if ($existing_leave['status'] != 'pending') {
                    return ['success' => false, 'message' => 'Only pending leaves can be edited'];
                }

                // Update leave application
                $updateData = [
                    'applicant_id' => $applicant_id,
                    'applicant_type' => $applicant_type,
                    'leave_type_id' => $leave_type_id,
                    'start_date' => $start_date_formatted,
                    'end_date' => $end_date_formatted,
                    'reason' => $reason,
                    'updated_at' => date('Y-m-d H:i:s')
                ];

                // Add applicant_role if role_id is provided
                if ($role_id) {
                    $updateData['applicant_role'] = $role_id;
                }

                Yii::$app->db->createCommand()->update('leaves', $updateData, [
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
                        'applicant_id' => $applicant_id,
                        'applicant_type' => $applicant_type,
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
                $insertData = [
                    'applicant_id' => $applicant_id,
                    'applicant_type' => $applicant_type,
                    'leave_type_id' => $leave_type_id,
                    'start_date' => $start_date_formatted,
                    'end_date' => $end_date_formatted,
                    'reason' => $reason,
                    'status' => 'pending',
                    'session_id' => $session_id,
                    'school_id' => $this->school_id,
                    'submitted_by' => Yii::$app->session->get('user_array')['id'],
                    'created_at' => date('Y-m-d H:i:s')
                ];

                // Add applicant_role if role_id is provided
                if ($role_id) {
                    $insertData['applicant_role'] = $role_id;
                }

                Yii::$app->db->createCommand()->insert('leaves', $insertData)->execute();

                $leave_id = Yii::$app->db->getLastInsertID();
                $transaction->commit();

                // Log activity
                Yii::$app->Component->Activitylog(
                    'Created leave application',
                    'create',
                    $leave_id,
                    'leave',
                    [
                        'applicant_id' => $applicant_id,
                        'applicant_type' => $applicant_type,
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
     * Delete Leave Type (AJAX)
     */
    public function actionDeleteleavetype()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $feature_id = $this->getFeatureId('Apply Leave');
        $permissions = Yii::$app->Component->CheckPermissions(18, $feature_id)[0];
        if ($permissions['can_view'] == '0') {
            return $this->redirect(['humanresource/dashboard']);
        }

        if (!Yii::$app->request->isPost) {
            return ['success' => false, 'message' => 'Invalid request method'];
        }

        if ($permissions['can_delete'] == '0') {
            return ['success' => false, 'message' => 'Unauthorized access'];
        }

        try {
            $data = Yii::$app->request->post();
            $leave_type_id = filter_var($data['leave_type_id'] ?? 0, FILTER_VALIDATE_INT);

            if (!$leave_type_id) {
                return ['success' => false, 'message' => 'Invalid leave type ID'];
            }

            // Check if leave type is being used
            $usage_count = Yii::$app->db->createCommand("
                SELECT COUNT(*) FROM leaves 
                WHERE leave_type_id = :leave_type_id 
                AND school_id = :school_id
            ")->bindValues([
                ':leave_type_id' => $leave_type_id,
                ':school_id' => $this->school_id
            ])->queryScalar();

            if ($usage_count > 0) {
                return [
                    'success' => false,
                    'message' => "Cannot delete: This leave type is being used by {$usage_count} leave request(s). Please delete those requests first."
                ];
            }

            // Get leave type name for logging
            $leave_type = Yii::$app->db->createCommand("
                SELECT name FROM leave_types 
                WHERE leave_type_id = :leave_type_id 
                AND school_id = :school_id
            ")->bindValues([
                ':leave_type_id' => $leave_type_id,
                ':school_id' => $this->school_id
            ])->queryOne();

            if (!$leave_type) {
                return ['success' => false, 'message' => 'Leave type not found'];
            }

            // Delete leave type
            Yii::$app->db->createCommand()->delete('leave_types', [
                'leave_type_id' => $leave_type_id,
                'school_id' => $this->school_id
            ])->execute();

            // Log activity
            Yii::$app->Component->Activitylog(
                'Deleted leave type: ' . $leave_type['name'],
                'delete',
                $leave_type_id,
                'leave_type',
                ['name' => $leave_type['name']]
            );

            return [
                'success' => true,
                'message' => 'Leave type deleted successfully!'
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get availed leaves for an applicant by leave type - AJAX endpoint
     */
    public function actionGetavailedleaves()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isPost) {
            return ['success' => false, 'message' => 'Invalid request method'];
        }

        try {
            $data = Yii::$app->request->post();
            $applicant_id = filter_var($data['applicant_id'] ?? 0, FILTER_VALIDATE_INT);
            $applicant_type = trim($data['applicant_type'] ?? '');
            $leave_type_id = filter_var($data['leave_type_id'] ?? 0, FILTER_VALIDATE_INT);

            if (!$applicant_id || !$applicant_type || !$leave_type_id) {
                return ['success' => false, 'message' => 'Invalid parameters'];
            }

            if (!in_array($applicant_type, ['staff', 'student'])) {
                return ['success' => false, 'message' => 'Invalid applicant type'];
            }

            // Get availed leaves for the applicant and leave type
            $leaves = Yii::$app->db->createCommand("
                SELECT 
                    leave_id,
                    start_date,
                    end_date,
                    reason,
                    status,
                    created_at
                FROM leaves
                WHERE applicant_id = :applicant_id
                AND applicant_type = :applicant_type
                AND leave_type_id = :leave_type_id
                AND school_id = :school_id
                ORDER BY start_date DESC
                LIMIT 50
            ")->bindValues([
                ':applicant_id' => $applicant_id,
                ':applicant_type' => $applicant_type,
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
     * Leave Approvals Configuration Page
     * Set which roles or departments can approve leaves for specific roles
     */
    public function actionLeaveapprovals()
    {
        $feature_id = $this->getFeatureId('Apply Leave');
        $permissions = Yii::$app->Component->CheckPermissions(18, $feature_id)[0];
        if ($permissions['can_view'] == '0') {
            return $this->redirect(['humanresource/dashboard']);
        }
        $session_id = Yii::$app->Component->ActiveSession();

        if ($permissions['can_view'] == '0') {
            Yii::$app->session->setFlash('toast', 'Unauthorized access.');
            return $this->redirect(['site/index']);
        }

        // Get all roles (excluding student role)
        $roles = Yii::$app->db->createCommand("
            SELECT * FROM roles 
            WHERE active = 1
            ORDER BY name ASC
        ")->queryAll();

        // Get all departments
        $departments = Yii::$app->db->createCommand("
            SELECT * FROM departments 
            WHERE school_id = :school_id
            ORDER BY department_name ASC
        ")->bindValue(':school_id', $this->school_id)->queryAll();

        // Get existing approval configurations
        $approval_configs = Yii::$app->db->createCommand("
            SELECT 
                lac.*,
                r1.name as applicant_role_name,
                r2.name as approver_role_name,
                d.department_name as approver_department_name,
                d_applicant.department_name as applicant_department_name
            FROM leave_approval_config lac
            LEFT JOIN roles r1 ON lac.applicant_role_id = r1.id
            LEFT JOIN roles r2 ON lac.approver_type = 'role' AND lac.approver_id = r2.id
            LEFT JOIN departments d ON lac.approver_type = 'department' AND lac.approver_id = d.department_id
            LEFT JOIN departments d_applicant ON lac.applicant_department_id = d_applicant.department_id
            WHERE lac.school_id = :school_id
            AND lac.is_active = 1
            ORDER BY r1.name ASC, d_applicant.department_name ASC, lac.approval_level ASC, lac.approver_type ASC, lac.approver_id ASC
        ")->bindValue(':school_id', $this->school_id)->queryAll();

        // Group configurations by applicant role, department, and approval level for easier display
        $grouped_configs = [];
        foreach ($approval_configs as $config) {
            $applicant_role_id = $config['applicant_role_id'];
            $applicant_department_id = $config['applicant_department_id'] ?? 0;
            $approval_level = $config['approval_level'] ?? 1;

            // Create a unique key for role + department combination
            $group_key = $applicant_role_id . '_' . $applicant_department_id;

            if (!isset($grouped_configs[$group_key])) {
                $grouped_configs[$group_key] = [
                    'role_name' => $config['applicant_role_name'],
                    'role_id' => $applicant_role_id,
                    'department_id' => $applicant_department_id,
                    'department_name' => $config['applicant_department_name'] ?? 'All Departments',
                    'approvers' => []
                ];
            }

            // Group by approval level
            if (!isset($grouped_configs[$group_key]['approvers'][$approval_level])) {
                $grouped_configs[$group_key]['approvers'][$approval_level] = [];
            }

            $grouped_configs[$group_key]['approvers'][$approval_level][] = $config;
        }

        // Log activity
        Yii::$app->Component->Activitylog(
            'Viewed leave approval configuration page',
            'view',
            null,
            'leave_approval',
            []
        );

        return $this->render('leaveapprovals', [
            'can' => $permissions,
            'roles' => $roles,
            'departments' => $departments,
            'approval_configs' => $approval_configs,
            'grouped_configs' => $grouped_configs,
            'session_id' => $session_id
        ]);
    }

    /**
     * Save Leave Approval Configuration - AJAX endpoint
     */
    public function actionSaveleaveapprovalconfig()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isPost) {
            return ['success' => false, 'message' => 'Invalid request method'];
        }

        $feature_id = $this->getFeatureId('Apply Leave');
        $permissions = Yii::$app->Component->CheckPermissions(18, $feature_id)[0];
        if ($permissions['can_view'] == '0') {
            return $this->redirect(['humanresource/dashboard']);
        }
        if ($permissions['can_edit'] == '0') {
            return ['success' => false, 'message' => 'Unauthorized access - Edit permission required'];
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $data = Yii::$app->request->post();

            $applicant_role_id = filter_var($data['applicant_role_id'] ?? 0, FILTER_VALIDATE_INT);
            $applicant_department_id = isset($data['applicant_department_id']) && $data['applicant_department_id'] !== '' && $data['applicant_department_id'] !== '0'
                ? filter_var($data['applicant_department_id'], FILTER_VALIDATE_INT) : null;
            $approver_type = trim($data['approver_type'] ?? '');
            $approver_id = filter_var($data['approver_id'] ?? 0, FILTER_VALIDATE_INT);
            $min_days = filter_var($data['min_days'] ?? 1, FILTER_VALIDATE_INT);
            $max_days = isset($data['max_days']) && $data['max_days'] !== '' ? filter_var($data['max_days'], FILTER_VALIDATE_INT) : null;
            $approval_level = filter_var($data['approval_level'] ?? 1, FILTER_VALIDATE_INT);

            // Validation
            if (!$applicant_role_id || !$approver_type || !$approver_id) {
                return ['success' => false, 'message' => 'All required fields must be filled'];
            }

            if ($min_days < 1) {
                return ['success' => false, 'message' => 'Minimum days must be at least 1'];
            }

            if ($max_days !== null && $max_days < $min_days) {
                return ['success' => false, 'message' => 'Maximum days cannot be less than minimum days'];
            }

            if ($approval_level < 1) {
                return ['success' => false, 'message' => 'Approval level must be at least 1'];
            }

            if (!in_array($approver_type, ['role', 'department'])) {
                return ['success' => false, 'message' => 'Invalid approver type'];
            }

            // Validate that applicant_role_id and approver_id exist
            $applicant_role = Yii::$app->db->createCommand("
                SELECT name FROM roles WHERE id = :id AND active = 1
            ")->bindValue(':id', $applicant_role_id)->queryOne();

            if (!$applicant_role) {
                return ['success' => false, 'message' => 'Invalid applicant role'];
            }

            if ($approver_type == 'role') {
                $approver = Yii::$app->db->createCommand("
                    SELECT name FROM roles WHERE id = :id AND active = 1
                ")->bindValue(':id', $approver_id)->queryOne();
                $approver_name = $approver ? $approver['name'] : 'Unknown Role';
            } else {
                $approver = Yii::$app->db->createCommand("
                    SELECT department_name FROM departments 
                    WHERE department_id = :id AND school_id = :school_id
                ")->bindValues([
                    ':id' => $approver_id,
                    ':school_id' => $this->school_id
                ])->queryOne();
                $approver_name = $approver ? $approver['department_name'] : 'Unknown Department';
            }

            if (!$approver) {
                return ['success' => false, 'message' => 'Invalid approver'];
            }

            // Check if exact configuration already exists (same applicant role, department, approver, level, and day range)
            if ($applicant_department_id === null) {
                $existing = Yii::$app->db->createCommand("
                    SELECT config_id FROM leave_approval_config 
                    WHERE applicant_role_id = :applicant_role_id
                    AND applicant_department_id IS NULL
                    AND approver_type = :approver_type
                    AND approver_id = :approver_id
                    AND approval_level = :approval_level
                    AND min_days = :min_days
                    AND (max_days = :max_days OR (max_days IS NULL AND :max_days IS NULL))
                    AND school_id = :school_id
                ")->bindValues([
                    ':applicant_role_id' => $applicant_role_id,
                    ':approver_type' => $approver_type,
                    ':approver_id' => $approver_id,
                    ':approval_level' => $approval_level,
                    ':min_days' => $min_days,
                    ':max_days' => $max_days,
                    ':school_id' => $this->school_id
                ])->queryOne();
            } else {
                $existing = Yii::$app->db->createCommand("
                    SELECT config_id FROM leave_approval_config 
                    WHERE applicant_role_id = :applicant_role_id
                    AND applicant_department_id = :applicant_department_id
                    AND approver_type = :approver_type
                    AND approver_id = :approver_id
                    AND approval_level = :approval_level
                    AND min_days = :min_days
                    AND (max_days = :max_days OR (max_days IS NULL AND :max_days IS NULL))
                    AND school_id = :school_id
                ")->bindValues([
                    ':applicant_role_id' => $applicant_role_id,
                    ':applicant_department_id' => $applicant_department_id,
                    ':approver_type' => $approver_type,
                    ':approver_id' => $approver_id,
                    ':approval_level' => $approval_level,
                    ':min_days' => $min_days,
                    ':max_days' => $max_days,
                    ':school_id' => $this->school_id
                ])->queryOne();
            }

            if ($existing) {
                // Update existing configuration
                Yii::$app->db->createCommand()->update('leave_approval_config', [
                    'applicant_department_id' => $applicant_department_id,
                    'min_days' => $min_days,
                    'max_days' => $max_days,
                    'is_active' => 1,
                    'updated_at' => date('Y-m-d H:i:s')
                ], [
                    'config_id' => $existing['config_id']
                ])->execute();

                $config_id = $existing['config_id'];
                $action = 'update';
            } else {
                // Insert new configuration
                Yii::$app->db->createCommand()->insert('leave_approval_config', [
                    'applicant_role_id' => $applicant_role_id,
                    'applicant_department_id' => $applicant_department_id,
                    'approver_type' => $approver_type,
                    'approver_id' => $approver_id,
                    'min_days' => $min_days,
                    'max_days' => $max_days,
                    'approval_level' => $approval_level,
                    'is_active' => 1,
                    'school_id' => $this->school_id,
                    'created_at' => date('Y-m-d H:i:s')
                ])->execute();

                $config_id = Yii::$app->db->getLastInsertID();
                $action = 'create';
            }

            $transaction->commit();

            // Log activity
            Yii::$app->Component->Activitylog(
                ($action == 'create' ? 'Created' : 'Updated') . ' leave approval config: ' .
                    $applicant_role['name'] . ' -> ' . $approver_name,
                $action,
                $config_id,
                'leave_approval_config',
                [
                    'applicant_role_id' => $applicant_role_id,
                    'applicant_role_name' => $applicant_role['name'],
                    'applicant_department_id' => $applicant_department_id,
                    'approver_type' => $approver_type,
                    'approver_id' => $approver_id,
                    'approver_name' => $approver_name,
                    'min_days' => $min_days,
                    'max_days' => $max_days,
                    'approval_level' => $approval_level
                ]
            );

            return [
                'success' => true,
                'message' => ($action == 'create' ? 'Configuration created' : 'Configuration updated') . ' successfully!',
                'config_id' => $config_id
            ];
        } catch (\Exception $e) {
            $transaction->rollBack();
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Delete Leave Approval Configuration - AJAX endpoint
     */
    public function actionDeleteleaveapprovalconfig()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isPost) {
            return ['success' => false, 'message' => 'Invalid request method'];
        }

        $feature_id = $this->getFeatureId('Apply Leave');
        $permissions = Yii::$app->Component->CheckPermissions(18, $feature_id)[0];
        if ($permissions['can_view'] == '0') {
            return $this->redirect(['humanresource/dashboard']);
        }
        if ($permissions['can_delete'] == '0') {
            return ['success' => false, 'message' => 'Unauthorized access - Delete permission required'];
        }

        try {
            $data = Yii::$app->request->post();
            $config_id = filter_var($data['config_id'] ?? 0, FILTER_VALIDATE_INT);

            if (!$config_id) {
                return ['success' => false, 'message' => 'Invalid configuration ID'];
            }

            // Get config details for logging
            $config = Yii::$app->db->createCommand("
                SELECT 
                    lac.*,
                    r1.name as applicant_role_name,
                    r2.name as approver_role_name,
                    d.department_name as approver_department_name,
                    d_applicant.department_name as applicant_department_name
                FROM leave_approval_config lac
                LEFT JOIN roles r1 ON lac.applicant_role_id = r1.id
                LEFT JOIN roles r2 ON lac.approver_type = 'role' AND lac.approver_id = r2.id
                LEFT JOIN departments d ON lac.approver_type = 'department' AND lac.approver_id = d.department_id
                LEFT JOIN departments d_applicant ON lac.applicant_department_id = d_applicant.department_id
                WHERE lac.config_id = :config_id
                AND lac.school_id = :school_id
            ")->bindValues([
                ':config_id' => $config_id,
                ':school_id' => $this->school_id
            ])->queryOne();

            if (!$config) {
                return ['success' => false, 'message' => 'Configuration not found'];
            }

            // Soft delete (set is_active = 0) or hard delete
            Yii::$app->db->createCommand()->delete('leave_approval_config', [
                'config_id' => $config_id,
                'school_id' => $this->school_id
            ])->execute();

            $approver_name = $config['approver_type'] == 'role'
                ? $config['approver_role_name']
                : $config['approver_department_name'];

            // Log activity
            Yii::$app->Component->Activitylog(
                'Deleted leave approval config: ' . $config['applicant_role_name'] . ' -> ' . $approver_name,
                'delete',
                $config_id,
                'leave_approval_config',
                [
                    'applicant_role_id' => $config['applicant_role_id'],
                    'applicant_role_name' => $config['applicant_role_name'],
                    'approver_type' => $config['approver_type'],
                    'approver_id' => $config['approver_id'],
                    'approver_name' => $approver_name
                ]
            );

            return [
                'success' => true,
                'message' => 'Configuration deleted successfully!'
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get System Users by Role and/or Department - AJAX endpoint
     */
    public function actionGetsystemusers()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isPost) {
            return ['success' => false, 'message' => 'Invalid request method'];
        }

        try {
            $data = Yii::$app->request->post();
            $role_id = isset($data['role_id']) && $data['role_id'] !== '' ? filter_var($data['role_id'], FILTER_VALIDATE_INT) : null;
            $department_id = isset($data['department_id']) && $data['department_id'] !== '' && $data['department_id'] !== '0'
                ? filter_var($data['department_id'], FILTER_VALIDATE_INT) : null;
            $exclude_user_id = isset($data['exclude_user_id']) && $data['exclude_user_id'] !== ''
                ? filter_var($data['exclude_user_id'], FILTER_VALIDATE_INT) : null;

            $where = "su.school_id = :school_id AND su.active = 1";
            $params = [':school_id' => $this->school_id];

            if ($role_id) {
                $where .= " AND su.role_id = :role_id";
                $params[':role_id'] = $role_id;
            }

            if ($department_id) {
                $where .= " AND su.department_id = :department_id";
                $params[':department_id'] = $department_id;
            }

            if ($exclude_user_id) {
                $where .= " AND su.id != :exclude_user_id";
                $params[':exclude_user_id'] = $exclude_user_id;
            }

            $users = Yii::$app->db->createCommand("
                SELECT 
                    su.id,
                    CONCAT(su.first_name, ' ', su.last_name) as full_name,
                    su.email,
                    su.role_id,
                    su.department_id,
                    r.name as role_name,
                    d.department_name
                FROM system_users su
                LEFT JOIN roles r ON su.role_id = r.id
                LEFT JOIN departments d ON su.department_id = d.department_id
                WHERE $where
                ORDER BY su.first_name ASC, su.last_name ASC
            ")->bindValues($params)->queryAll();

            return [
                'success' => true,
                'users' => $users
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get Pending Leave Approvals for Current User - AJAX endpoint
     */
    public function actionGetpendingleaveapprovals()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        try {
            $user_array = Yii::$app->session->get('user_array');
            $current_user_id = $user_array['id'] ?? null;
            $current_user_role_id = $user_array['role_id'] ?? null;

            if (!$current_user_id || !$current_user_role_id) {
                return [
                    'success' => true,
                    'count' => 0,
                    'approvals' => []
                ];
            }

            // Get current user's department if they are staff
            $current_user_department_id = null;
            if ($current_user_role_id && $current_user_role_id != 4) {
                $staff_info = Yii::$app->db->createCommand("
                    SELECT department_id FROM staff 
                    WHERE staff_id IN (
                        SELECT staff_id FROM system_users WHERE id = :user_id
                    ) AND school_id = :school_id
                ")->bindValues([
                    ':user_id' => $current_user_id,
                    ':school_id' => $this->school_id
                ])->queryScalar();
                $current_user_department_id = $staff_info;
            }

            // Get pending leaves that need approval from current user
            // First, get all leaves that match the approver's role/department
            $pending_leaves = Yii::$app->db->createCommand("
                SELECT DISTINCT
                    l.leave_id,
                    l.start_date,
                    l.end_date,
                    l.reason,
                    l.status,
                    l.created_at,
                    lt.name as leave_type,
                    CONCAT(COALESCE(s.first_name, ''), ' ', COALESCE(s.last_name, '')) as applicant_name,
                    s.role_id as applicant_role_id,
                    s.department_id as applicant_department_id,
                    lac.approval_level,
                    la.approval_id,
                    la.status as approval_status,
                    DATEDIFF(l.end_date, l.start_date) + 1 as days
                FROM leaves l
                INNER JOIN leave_types lt ON l.leave_type_id = lt.leave_type_id
                LEFT JOIN staff s ON l.applicant_id = s.staff_id AND l.applicant_type = 'staff'
                INNER JOIN leave_approval_config lac ON (
                    lac.applicant_role_id = s.role_id
                    AND (lac.applicant_department_id = s.department_id OR (lac.applicant_department_id IS NULL AND s.department_id IS NULL))
                    AND lac.school_id = :school_id
                    AND lac.is_active = 1
                    AND lac.approver_type = :approver_type
                    AND lac.approver_id = :approver_id
                    AND DATEDIFF(l.end_date, l.start_date) + 1 >= lac.min_days
                    AND (lac.max_days IS NULL OR DATEDIFF(l.end_date, l.start_date) + 1 <= lac.max_days)
                )
                LEFT JOIN leave_approvals la ON (
                    la.leave_id = l.leave_id
                    AND la.approval_level = lac.approval_level
                    AND la.approver_type = lac.approver_type
                    AND la.approver_id = lac.approver_id
                    AND la.school_id = :school_id
                )
                WHERE l.school_id = :school_id
                AND l.status = 'pending'
                AND s.role_id IS NOT NULL
                AND (
                    la.approval_id IS NULL 
                    OR (la.status IS NULL OR la.status = 'pending')
                )
                ORDER BY l.created_at DESC
                LIMIT 10
            ")->bindValues([
                ':school_id' => $this->school_id,
                ':approver_type' => ($current_user_department_id ? 'department' : 'role'),
                ':approver_id' => ($current_user_department_id ? $current_user_department_id : $current_user_role_id)
            ])->queryAll();

            return [
                'success' => true,
                'count' => count($pending_leaves),
                'approvals' => $pending_leaves
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
                'count' => 0,
                'approvals' => []
            ];
        }
    }

    /**
     * Save Leave Approval - AJAX endpoint
     */
    public function actionSaveleaveapproval()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isPost) {
            return ['success' => false, 'message' => 'Invalid request method'];
        }

        $feature_id = $this->getFeatureId('Approve Leave Request');
        $permissions = Yii::$app->Component->CheckPermissions(18, $feature_id)[0];
        if ($permissions['can_view'] == '0') {
            return $this->redirect(['humanresource/dashboard']);
        }
        if ($permissions['can_edit'] == '0') {
            return ['success' => false, 'message' => 'Unauthorized access - Edit permission required'];
        }

        try {
            $user_array = Yii::$app->session->get('user_array');
            $current_user_id = $user_array['id'] ?? null;
            $current_user_role_id = $user_array['role_id'] ?? null;

            if (!$current_user_id || !$current_user_role_id) {
                return ['success' => false, 'message' => 'User session not found'];
            }

            $data = Yii::$app->request->post();
            $leave_id = filter_var($data['leave_id'] ?? 0, FILTER_VALIDATE_INT);
            $approval_level = filter_var($data['approval_level'] ?? 0, FILTER_VALIDATE_INT);
            $status = trim($data['status'] ?? '');
            $note = trim($data['note'] ?? '');

            if (!$leave_id || !$approval_level || !in_array($status, ['approved', 'rejected'])) {
                return ['success' => false, 'message' => 'Invalid parameters'];
            }

            // Get leave details
            $leave = Yii::$app->db->createCommand("
                SELECT l.*, s.role_id as applicant_role_id, s.department_id as applicant_department_id
                FROM leaves l
                LEFT JOIN staff s ON l.applicant_id = s.staff_id AND l.applicant_type = 'staff'
                WHERE l.leave_id = :leave_id AND l.school_id = :school_id
            ")->bindValues([
                ':leave_id' => $leave_id,
                ':school_id' => $this->school_id
            ])->queryOne();

            if (!$leave) {
                return ['success' => false, 'message' => 'Leave request not found'];
            }

            if ($leave['status'] != 'pending') {
                return ['success' => false, 'message' => 'Leave request is no longer pending'];
            }

            // Get approval config for this level
            $startDate = new \DateTime($leave['start_date']);
            $endDate = new \DateTime($leave['end_date']);
            $days = $startDate->diff($endDate)->days + 1;

            // Get current user's department
            $current_user_department_id = null;
            if ($current_user_role_id && $current_user_role_id != 4) {
                $staff_info = Yii::$app->db->createCommand("
                    SELECT department_id FROM staff 
                    WHERE staff_id IN (
                        SELECT staff_id FROM system_users WHERE id = :user_id
                    ) AND school_id = :school_id
                ")->bindValues([
                    ':user_id' => $current_user_id,
                    ':school_id' => $this->school_id
                ])->queryScalar();
                $current_user_department_id = $staff_info;
            }

            // Get approval config
            // If applicant_department_id is NULL in config, it applies to all departments
            // If applicant_department_id is set, it only applies to that specific department
            $approval_config = Yii::$app->db->createCommand("
                SELECT * FROM leave_approval_config
                WHERE applicant_role_id = :role_id
                AND (applicant_department_id IS NULL OR applicant_department_id = :dept_id)
                AND approval_level = :level
                AND school_id = :school_id
                AND is_active = 1
                AND min_days <= :days
                AND (max_days IS NULL OR max_days >= :days)
                AND (
                    (approver_type = 'role' AND approver_id = :user_role_id)
                    OR (approver_type = 'department' AND approver_id = :user_dept_id)
                )
            ")->bindValues([
                ':role_id' => $leave['applicant_role_id'],
                ':dept_id' => $leave['applicant_department_id'],
                ':level' => $approval_level,
                ':school_id' => $this->school_id,
                ':days' => $days,
                ':user_role_id' => $current_user_role_id,
                ':user_dept_id' => $current_user_department_id
            ])->queryOne();

            if (!$approval_config) {
                return ['success' => false, 'message' => 'Approval configuration not found or you do not have permission to approve this level'];
            }

            // Check if previous levels are approved
            // For each previous level, check if ANY approver at that level has approved
            if ($approval_level > 1) {
                // Get all previous level configs
                $previous_configs = Yii::$app->db->createCommand("
                    SELECT * FROM leave_approval_config
                    WHERE applicant_role_id = :role_id
                    AND (applicant_department_id IS NULL OR applicant_department_id = :dept_id)
                    AND approval_level < :level
                    AND school_id = :school_id
                    AND is_active = 1
                    AND min_days <= :days
                    AND (max_days IS NULL OR max_days >= :days)
                ")->bindValues([
                    ':role_id' => $leave['applicant_role_id'],
                    ':dept_id' => $leave['applicant_department_id'],
                    ':level' => $approval_level,
                    ':school_id' => $this->school_id,
                    ':days' => $days
                ])->queryAll();

                // Get all previous level approvals
                $previous_approvals = Yii::$app->db->createCommand("
                    SELECT * FROM leave_approvals
                    WHERE leave_id = :leave_id
                    AND approval_level < :level
                    AND status = 'approved'
                    AND school_id = :school_id
                ")->bindValues([
                    ':leave_id' => $leave_id,
                    ':level' => $approval_level,
                    ':school_id' => $this->school_id
                ])->queryAll();

                // Group previous configs by level
                $levels_needed = [];
                foreach ($previous_configs as $prev_config) {
                    $level = $prev_config['approval_level'];
                    if (!isset($levels_needed[$level])) {
                        $levels_needed[$level] = [];
                    }
                    $levels_needed[$level][] = $prev_config;
                }

                // Check each previous level - at least one approver at each level must have approved
                foreach ($levels_needed as $level => $configs) {
                    $level_approved = false;
                    foreach ($previous_approvals as $approval) {
                        if ($approval['approval_level'] == $level) {
                            $level_approved = true;
                            break;
                        }
                    }
                    if (!$level_approved) {
                        return ['success' => false, 'message' => 'Previous approval level ' . $level . ' must be completed first'];
                    }
                }
            }

            $transaction = Yii::$app->db->beginTransaction();
            try {
                // Check if approval already exists
                $existing_approval = Yii::$app->db->createCommand("
                    SELECT * FROM leave_approvals
                    WHERE leave_id = :leave_id
                    AND approval_level = :level
                    AND approver_type = :type
                    AND approver_id = :id
                    AND school_id = :school_id
                ")->bindValues([
                    ':leave_id' => $leave_id,
                    ':level' => $approval_level,
                    ':type' => $approval_config['approver_type'],
                    ':id' => $approval_config['approver_id'],
                    ':school_id' => $this->school_id
                ])->queryOne();

                if ($existing_approval) {
                    // Update existing approval
                    Yii::$app->db->createCommand()->update('leave_approvals', [
                        'status' => $status,
                        'remarks' => $note,
                        'approver_user_id' => $current_user_id,
                        'approved_at' => date('Y-m-d H:i:s')
                    ], [
                        'approval_id' => $existing_approval['approval_id']
                    ])->execute();
                } else {
                    // Insert new approval
                    Yii::$app->db->createCommand()->insert('leave_approvals', [
                        'leave_id' => $leave_id,
                        'approval_level' => $approval_level,
                        'approver_type' => $approval_config['approver_type'],
                        'approver_id' => $approval_config['approver_id'],
                        'approver_user_id' => $current_user_id,
                        'status' => $status,
                        'remarks' => $note,
                        'approved_at' => ($status != 'pending' ? date('Y-m-d H:i:s') : null),
                        'school_id' => $this->school_id
                    ])->execute();
                }

                // If rejected, update leave status to rejected
                if ($status == 'rejected') {
                    Yii::$app->db->createCommand()->update('leaves', [
                        'status' => 'rejected',
                        'update_status' => $note
                    ], [
                        'leave_id' => $leave_id,
                        'school_id' => $this->school_id
                    ])->execute();
                } else {
                    // Check if all required approvals are done
                    $max_level = Yii::$app->db->createCommand("
                        SELECT MAX(approval_level) as max_level
                        FROM leave_approval_config
                        WHERE applicant_role_id = :role_id
                        AND (applicant_department_id IS NULL OR applicant_department_id = :dept_id)
                        AND school_id = :school_id
                        AND is_active = 1
                        AND min_days <= :days
                        AND (max_days IS NULL OR max_days >= :days)
                    ")->bindValues([
                        ':role_id' => $leave['applicant_role_id'],
                        ':dept_id' => $leave['applicant_department_id'],
                        ':school_id' => $this->school_id,
                        ':days' => $days
                    ])->queryScalar();

                    // Check if this was the last level that needed approval
                    // Get all config levels to check
                    $all_config_levels = Yii::$app->db->createCommand("
                        SELECT DISTINCT approval_level
                        FROM leave_approval_config
                        WHERE applicant_role_id = :role_id
                        AND (applicant_department_id IS NULL OR applicant_department_id = :dept_id)
                        AND school_id = :school_id
                        AND is_active = 1
                        AND min_days <= :days
                        AND (max_days IS NULL OR max_days >= :days)
                        ORDER BY approval_level ASC
                    ")->bindValues([
                        ':role_id' => $leave['applicant_role_id'],
                        ':dept_id' => $leave['applicant_department_id'],
                        ':school_id' => $this->school_id,
                        ':days' => $days
                    ])->queryColumn();

                    if (!empty($all_config_levels) && $approval_level >= max($all_config_levels)) {
                        // Check if all levels have at least one approved status
                        $all_approved = true;
                        foreach ($all_config_levels as $level) {
                            $level_approval = Yii::$app->db->createCommand("
                                SELECT * FROM leave_approvals
                                WHERE leave_id = :leave_id
                                AND approval_level = :level
                                AND status = 'approved'
                                AND school_id = :school_id
                                LIMIT 1
                            ")->bindValues([
                                ':leave_id' => $leave_id,
                                ':level' => $level,
                                ':school_id' => $this->school_id
                            ])->queryOne();

                            if (!$level_approval) {
                                $all_approved = false;
                                break;
                            }
                        }

                        if ($all_approved) {
                            // Update leave status to approved
                            Yii::$app->db->createCommand()->update('leaves', [
                                'status' => 'approved',
                                'update_status' => 'All approvals completed'
                            ], [
                                'leave_id' => $leave_id,
                                'school_id' => $this->school_id
                            ])->execute();
                        }
                    }
                }

                $transaction->commit();

                // Log activity
                Yii::$app->Component->Activitylog(
                    'Leave approval ' . $status . ' for leave ID: ' . $leave_id . ' at level ' . $approval_level,
                    'update',
                    $leave_id,
                    'leave_approvals',
                    [
                        'leave_id' => $leave_id,
                        'approval_level' => $approval_level,
                        'status' => $status,
                        'note' => $note
                    ]
                );

                return [
                    'success' => true,
                    'message' => 'Leave request ' . $status . ' successfully!'
                ];
            } catch (\Exception $e) {
                $transaction->rollBack();
                Yii::error('Save Leave Approval Error: ' . $e->getMessage());
                return [
                    'success' => false,
                    'message' => 'Error: ' . $e->getMessage()
                ];
            }
        } catch (\Exception $e) {
            Yii::error('Save Leave Approval Error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Display All Leaves - Similar to CRM Leads view
     */
    public function actionLeaves()
    {
        $feature_id = $this->getFeatureId('Leaves');
        $permissions = Yii::$app->Component->CheckPermissions(18, $feature_id)[0];
        if ($permissions['can_view'] == '0') {
            return $this->redirect(['humanresource/dashboard']);
        }
        $user_array = Yii::$app->session->get('user_array');
        $current_user_id = $user_array['id'] ?? null;
        $current_user_role_id = $user_array['role_id'] ?? null;

        // Get search and filter parameters
        $search = is_array(Yii::$app->request->get('search')) ? '' : (string)Yii::$app->request->get('search', '');
        $status = is_array(Yii::$app->request->get('status')) ? '' : (string)Yii::$app->request->get('status', '');
        $leave_type = is_array(Yii::$app->request->get('leave_type')) ? '' : (string)Yii::$app->request->get('leave_type', '');
        $page = (int)Yii::$app->request->get('page', 1);
        $perPage = 20;

        // Build query for leaves
        $query = "
            SELECT 
                l.*,
                lt.name as leave_type_name,
                CONCAT(su.first_name, ' ', su.last_name) as submitted_by_name,
                CONCAT(COALESCE(staff.first_name, stf.first_name, ''), ' ', COALESCE(staff.last_name, stf.last_name, '')) as applicant_name,
                COALESCE(staff.staff_id, stf.student_id) as applicant_id,
                su.role_id as applicant_role_id,
                staff.department_id as applicant_department_id,
                r.name as role_name,
                d.department_name,
                DATEDIFF(l.end_date, l.start_date) + 1 as days
            FROM leaves l
            LEFT JOIN leave_types lt ON l.leave_type_id = lt.leave_type_id
            LEFT JOIN system_users su ON su.id = l.submitted_by
            LEFT JOIN staff ON (staff.staff_id = l.applicant_id AND l.applicant_type = 'staff')
            LEFT JOIN students stf ON (stf.student_id = l.applicant_id AND l.applicant_type = 'student')
            LEFT JOIN roles r ON staff.role_id = r.id
            LEFT JOIN departments d ON staff.department_id = d.department_id
            WHERE l.school_id = :school_id
        ";

        $params = [':school_id' => $this->school_id];

        // Apply search filter
        if (!empty($search)) {
            $query .= " AND (
                CONCAT(COALESCE(staff.first_name, stf.first_name, ''), ' ', COALESCE(staff.last_name, stf.last_name, '')) LIKE :search
                OR lt.name LIKE :search
                OR l.reason LIKE :search
                OR CONCAT(su.first_name, ' ', su.last_name) LIKE :search
            )";
            $params[':search'] = '%' . $search . '%';
        }

        // Apply status filter
        if (!empty($status)) {
            $query .= " AND l.status = :status";
            $params[':status'] = $status;
        }

        // Apply leave type filter
        if (!empty($leave_type)) {
            $query .= " AND l.leave_type_id = :leave_type";
            $params[':leave_type'] = $leave_type;
        }

        // Get total count with a simpler query
        $countQuery = "
            SELECT COUNT(DISTINCT l.leave_id)
            FROM leaves l
            LEFT JOIN leave_types lt ON l.leave_type_id = lt.leave_type_id
            LEFT JOIN system_users su ON su.id = l.submitted_by
            LEFT JOIN staff ON (staff.staff_id = l.applicant_id AND l.applicant_type = 'staff')
            LEFT JOIN students stf ON (stf.student_id = l.applicant_id AND l.applicant_type = 'student')
            WHERE l.school_id = :school_id
        ";

        $countParams = [':school_id' => $this->school_id];

        // Apply same filters to count query
        if (!empty($search)) {
            $countQuery .= " AND (
                CONCAT(COALESCE(staff.first_name, stf.first_name, ''), ' ', COALESCE(staff.last_name, stf.last_name, '')) LIKE :search
                OR lt.name LIKE :search
                OR l.reason LIKE :search
                OR CONCAT(su.first_name, ' ', su.last_name) LIKE :search
            )";
            $countParams[':search'] = '%' . $search . '%';
        }

        if (!empty($status)) {
            $countQuery .= " AND l.status = :status";
            $countParams[':status'] = $status;
        }

        if (!empty($leave_type)) {
            $countQuery .= " AND l.leave_type_id = :leave_type";
            $countParams[':leave_type'] = $leave_type;
        }

        $totalCount = Yii::$app->db->createCommand($countQuery)->bindValues($countParams)->queryScalar();

        $query .= " ORDER BY l.created_at DESC";

        // Apply pagination
        $offset = ($page - 1) * $perPage;
        $query .= " LIMIT " . intval($perPage) . " OFFSET " . intval($offset);

        $leaves = Yii::$app->db->createCommand($query)->bindValues($params)->queryAll();
        $totalPages = ceil($totalCount / $perPage);

        // Fetch approval information for each leave (same logic as actionLeaves)
        foreach ($leaves as &$leave) {
            $leave_id = $leave['leave_id'];
            $days = $leave['days'] ?? 0;
            $applicant_role_id = $leave['applicant_role_id'] ?? null;
            $applicant_department_id = $leave['applicant_department_id'] ?? null;

            // Get approval configs for this leave
            $approval_configs = [];
            $approval_statuses = [];
            $pending_approval_roles = [];


            if ($applicant_role_id && $days > 0) {
                // Build query for approval configs - handle NULL department_id properly
                $configQuery = "
                        SELECT lac.*, r.name as approver_role_name, d.department_name as approver_department_name
                        FROM leave_approval_config lac
                        LEFT JOIN roles r ON (lac.approver_type = 'role' AND lac.approver_id = r.id)
                        LEFT JOIN departments d ON (lac.approver_type = 'department' AND lac.approver_id = d.department_id)
                        WHERE lac.applicant_role_id = :role_id
                        AND lac.school_id = :school_id
                        AND lac.is_active = 1
                        AND lac.min_days <= :days
                        AND (lac.max_days IS NULL OR lac.max_days >= :days)
                    ";

                $configParams = [
                    ':role_id' => $applicant_role_id,
                    ':school_id' => $this->school_id,
                    ':days' => $days
                ];

                // Handle department matching - NULL means "all departments"
                if ($applicant_department_id === null) {
                    $configQuery .= " AND lac.applicant_department_id IS NULL";
                } else {
                    $configQuery .= " AND (lac.applicant_department_id = :dept_id OR lac.applicant_department_id IS NULL)";
                    $configParams[':dept_id'] = $applicant_department_id;
                }

                $configQuery .= " ORDER BY lac.approval_level ASC LIMIT 1";

                $approval_configs = Yii::$app->db->createCommand($configQuery)->bindValues($configParams)->queryAll();
                // echo json_encode($approval_configs);
                // exit;
                // Ensure only one approval config (matching leaveapprovals structure)
                if (count($approval_configs) > 1) {
                    // Keep only the first one (approval_level = 1)
                    $approval_configs = [reset($approval_configs)];
                }

                // Get approval statuses
                $approval_statuses = Yii::$app->db->createCommand("
                        SELECT la.*, r.name as approver_role_name, d.department_name as approver_department_name
                        FROM leave_approvals la
                        LEFT JOIN roles r ON (la.approver_type = 'role' AND la.approver_id = r.id)
                        LEFT JOIN departments d ON (la.approver_type = 'department' AND la.approver_id = d.department_id)
                        WHERE la.leave_id = :leave_id
                        AND la.school_id = :school_id
                        ORDER BY la.approval_level ASC
                    ")->bindValues([
                    ':leave_id' => $leave_id,
                    ':school_id' => $this->school_id
                ])->queryAll();

                // Determine pending approval roles - simplified for single approval
                if (!empty($approval_configs)) {
                    // Since we only have one approval config now, get the first one
                    $config = reset($approval_configs);
                    $approval_level = $config['approval_level'] ?? 1;

                    // Check if this approval has been approved or rejected
                    $level_approved = false;
                    $level_rejected = false;

                    foreach ($approval_statuses as $status) {
                        if ($status['approval_level'] == $approval_level) {
                            if ($status['status'] == 'approved') {
                                $level_approved = true;
                                break;
                            } elseif ($status['status'] == 'rejected') {
                                $level_rejected = true;
                                break;
                            }
                        }
                    }

                    // If not approved and not rejected, it's pending - add approver role to pending list
                    if (!$level_approved && !$level_rejected) {
                        if ($config['approver_type'] == 'role' && !empty($config['approver_role_name'])) {
                            $pending_approval_roles[] = $config['approver_role_name'];
                        }
                    }
                }
            }

            $leave['approval_configs'] = $approval_configs;
            $leave['approval_statuses'] = $approval_statuses;
            $leave['pending_approval_roles'] = $pending_approval_roles;

            // Calculate approval summary - simplified for single approval
            $total_levels = !empty($approval_configs) ? 1 : 0;
            $approved_levels = 0;
            $rejected_levels = 0;
            $pending_levels = 0;

            if ($total_levels > 0 && !empty($approval_configs)) {
                // Get the approval level (should be 1 for single approval)
                $config = reset($approval_configs);
                $approval_level = $config['approval_level'] ?? 1;

                $level_approved = false;
                $level_rejected = false;

                // Check approval statuses for this level
                foreach ($approval_statuses as $status) {
                    if ($status['approval_level'] == $approval_level) {
                        if ($status['status'] == 'approved') {
                            $level_approved = true;
                            $approved_levels = 1;
                            break;
                        } elseif ($status['status'] == 'rejected') {
                            $level_rejected = true;
                            $rejected_levels = 1;
                            break;
                        }
                    }
                }

                // If neither approved nor rejected, it's pending
                if (!$level_approved && !$level_rejected) {
                    $pending_levels = 1;
                }
            }

            $leave['approval_summary'] = [
                'total_levels' => $total_levels,
                'approved_levels' => $approved_levels,
                'rejected_levels' => $rejected_levels,
                'pending_levels' => $pending_levels
            ];
        }
        unset($leave); // Break reference

        // Calculate statistics
        $statsQuery = "
            SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
                SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved,
                SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected,
                SUM(CASE WHEN status = 'on hold' THEN 1 ELSE 0 END) as on_hold
            FROM leaves
            WHERE school_id = :school_id
        ";
        $stats = Yii::$app->db->createCommand($statsQuery)->bindValue(':school_id', $this->school_id)->queryOne();

        // Get leave types for filter
        $leave_types = Yii::$app->db->createCommand("SELECT * FROM leave_types WHERE status=1 ORDER BY name ASC")->queryAll();

        return $this->render('leaves', [
            'can' => $permissions,
            'leaves' => $leaves,
            'leave_types' => $leave_types,
            'stats' => $stats,
            'search' => $search,
            'status' => $status,
            'leave_type' => $leave_type,
            'page' => $page,
            'totalPages' => $totalPages,
            'totalCount' => $totalCount
        ]);
    }

    /**
     * Search Leaves - AJAX endpoint
     */
    public function actionSearchleaves()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isPost) {
            return ['success' => false, 'message' => 'Invalid request method'];
        }

        try {
            $data = Yii::$app->request->post();
            $search = trim($data['search'] ?? '');
            $status = trim($data['status'] ?? '');
            $leave_type = isset($data['leave_type']) && $data['leave_type'] !== '' ? intval($data['leave_type']) : null;
            $page = isset($data['page']) ? intval($data['page']) : 1;
            $perPage = 20;

            // Build query (same as actionLeaves)
            $query = "
                SELECT 
                    l.*,
                    lt.name as leave_type_name,
                    CONCAT(su.first_name, ' ', su.last_name) as submitted_by_name,
                    CONCAT(COALESCE(staff.first_name, stf.first_name, ''), ' ', COALESCE(staff.last_name, stf.last_name, '')) as applicant_name,
                    COALESCE(staff.staff_id, stf.student_id) as applicant_id,
                    staff.role_id as applicant_role_id,
                    staff.department_id as applicant_department_id,
                    r.name as role_name,
                    d.department_name,
                    DATEDIFF(l.end_date, l.start_date) + 1 as days
                FROM leaves l
                LEFT JOIN leave_types lt ON l.leave_type_id = lt.leave_type_id
                LEFT JOIN system_users su ON su.id = l.submitted_by
                LEFT JOIN staff ON (staff.staff_id = l.applicant_id AND l.applicant_type = 'staff')
                LEFT JOIN students stf ON (stf.student_id = l.applicant_id AND l.applicant_type = 'student')
                LEFT JOIN roles r ON staff.role_id = r.id
                LEFT JOIN departments d ON staff.department_id = d.department_id
                WHERE l.school_id = :school_id
            ";

            $params = [':school_id' => $this->school_id];

            if (!empty($search)) {
                $query .= " AND (
                    CONCAT(COALESCE(staff.first_name, stf.first_name, ''), ' ', COALESCE(staff.last_name, stf.last_name, '')) LIKE :search
                    OR lt.name LIKE :search
                    OR l.reason LIKE :search
                    OR CONCAT(su.first_name, ' ', su.last_name) LIKE :search
                )";
                $params[':search'] = '%' . $search . '%';
            }

            if (!empty($status)) {
                $query .= " AND l.status = :status";
                $params[':status'] = $status;
            }

            if ($leave_type) {
                $query .= " AND l.leave_type_id = :leave_type";
                $params[':leave_type'] = $leave_type;
            }

            // Get total count
            $countQuery = "
                SELECT COUNT(DISTINCT l.leave_id)
                FROM leaves l
                LEFT JOIN leave_types lt ON l.leave_type_id = lt.leave_type_id
                LEFT JOIN system_users su ON su.id = l.submitted_by
                LEFT JOIN staff ON (staff.staff_id = l.applicant_id AND l.applicant_type = 'staff')
                LEFT JOIN students stf ON (stf.student_id = l.applicant_id AND l.applicant_type = 'student')
                WHERE l.school_id = :school_id
            ";
            $countParams = [':school_id' => $this->school_id];

            if (!empty($search)) {
                $countQuery .= " AND (
                    CONCAT(COALESCE(staff.first_name, stf.first_name, ''), ' ', COALESCE(staff.last_name, stf.last_name, '')) LIKE :search
                    OR lt.name LIKE :search
                    OR l.reason LIKE :search
                    OR CONCAT(su.first_name, ' ', su.last_name) LIKE :search
                )";
                $countParams[':search'] = '%' . $search . '%';
            }

            if (!empty($status)) {
                $countQuery .= " AND l.status = :status";
                $countParams[':status'] = $status;
            }

            if ($leave_type) {
                $countQuery .= " AND l.leave_type_id = :leave_type";
                $countParams[':leave_type'] = $leave_type;
            }

            $totalCount = Yii::$app->db->createCommand($countQuery)->bindValues($countParams)->queryScalar();

            $query .= " ORDER BY l.created_at DESC";
            $offset = ($page - 1) * $perPage;
            $query .= " LIMIT " . intval($perPage) . " OFFSET " . intval($offset);

            $leaves = Yii::$app->db->createCommand($query)->bindValues($params)->queryAll();
            $totalPages = ceil($totalCount / $perPage);

            // Add approval information to each leave
            foreach ($leaves as &$leave) {
                $leave_id = $leave['leave_id'];
                $days = $leave['days'] ?? 0;
                $applicant_role_id = $leave['applicant_role_id'] ?? null;
                $applicant_department_id = $leave['applicant_department_id'] ?? null;

                $approval_configs = [];
                $approval_statuses = [];
                $pending_approval_roles = [];

                if ($applicant_role_id && $days > 0) {
                    // Fetch approval configs
                    $configQuery = "
                        SELECT lac.*, r.name as approver_role_name, d.department_name as approver_department_name
                        FROM leave_approval_config lac
                        LEFT JOIN roles r ON (lac.approver_type = 'role' AND lac.approver_id = r.id)
                        LEFT JOIN departments d ON (lac.approver_type = 'department' AND lac.approver_id = d.department_id)
                        WHERE lac.applicant_role_id = :role_id
                        AND lac.school_id = :school_id
                        AND lac.is_active = 1
                        AND lac.min_days <= :days
                        AND (lac.max_days IS NULL OR lac.max_days >= :days)
                    ";

                    $configParams = [
                        ':role_id' => $applicant_role_id,
                        ':school_id' => $this->school_id,
                        ':days' => $days
                    ];

                    if ($applicant_department_id === null) {
                        $configQuery .= " AND lac.applicant_department_id IS NULL";
                    } else {
                        $configQuery .= " AND (lac.applicant_department_id = :dept_id OR lac.applicant_department_id IS NULL)";
                        $configParams[':dept_id'] = $applicant_department_id;
                    }

                    $configQuery .= " ORDER BY lac.approval_level ASC LIMIT 1";
                    $approval_configs = Yii::$app->db->createCommand($configQuery)->bindValues($configParams)->queryAll();

                    // Ensure only one approval config (matching leaveapprovals structure)
                    if (count($approval_configs) > 1) {
                        // Keep only the first one (approval_level = 1)
                        $approval_configs = [reset($approval_configs)];
                    }

                    // Fetch approval statuses
                    $approval_statuses = Yii::$app->db->createCommand("
                        SELECT la.*, r.name as approver_role_name, d.department_name as approver_department_name
                        FROM leave_approvals la
                        LEFT JOIN roles r ON (la.approver_type = 'role' AND la.approver_id = r.id)
                        LEFT JOIN departments d ON (la.approver_type = 'department' AND la.approver_id = d.department_id)
                        WHERE la.leave_id = :leave_id
                        AND la.school_id = :school_id
                        ORDER BY la.approval_level ASC
                    ")->bindValues([
                        ':leave_id' => $leave_id,
                        ':school_id' => $this->school_id
                    ])->queryAll();
                }

                // Determine pending approval roles - simplified for single approval
                if (!empty($approval_configs)) {
                    // Since we only have one approval config now, get the first one
                    $config = reset($approval_configs);
                    $approval_level = $config['approval_level'] ?? 1;

                    // Check if this approval has been approved or rejected
                    $level_approved = false;
                    $level_rejected = false;

                    foreach ($approval_statuses as $status) {
                        if ($status['approval_level'] == $approval_level) {
                            if ($status['status'] == 'approved') {
                                $level_approved = true;
                                break;
                            } elseif ($status['status'] == 'rejected') {
                                $level_rejected = true;
                                break;
                            }
                        }
                    }

                    // If not approved and not rejected, it's pending - add approver role to pending list
                    if (!$level_approved && !$level_rejected) {
                        if ($config['approver_type'] == 'role' && !empty($config['approver_role_name'])) {
                            $pending_approval_roles[] = $config['approver_role_name'];
                        }
                    }
                }

                $leave['approval_configs'] = $approval_configs;
                $leave['approval_statuses'] = $approval_statuses;
                $leave['pending_approval_roles'] = $pending_approval_roles;

                // Calculate approval summary - simplified for single approval
                $total_levels = !empty($approval_configs) ? 1 : 0;
                $approved_levels = 0;
                $rejected_levels = 0;
                $pending_levels = 0;

                if ($total_levels > 0 && !empty($approval_configs)) {
                    // Get the approval level (should be 1 for single approval)
                    $config = reset($approval_configs);
                    $approval_level = $config['approval_level'] ?? 1;

                    $level_approved = false;
                    $level_rejected = false;

                    // Check approval statuses for this level
                    foreach ($approval_statuses as $status) {
                        if ($status['approval_level'] == $approval_level) {
                            if ($status['status'] == 'approved') {
                                $level_approved = true;
                                $approved_levels = 1;
                                break;
                            } elseif ($status['status'] == 'rejected') {
                                $level_rejected = true;
                                $rejected_levels = 1;
                                break;
                            }
                        }
                    }

                    // If neither approved nor rejected, it's pending
                    if (!$level_approved && !$level_rejected) {
                        $pending_levels = 1;
                    }
                }

                $leave['approval_summary'] = [
                    'total_levels' => $total_levels,
                    'approved_levels' => $approved_levels,
                    'rejected_levels' => $rejected_levels,
                    'pending_levels' => $pending_levels
                ];
            }
            unset($leave);

            return [
                'success' => true,
                'leaves' => $leaves,
                'page' => $page,
                'totalPages' => $totalPages,
                'totalCount' => $totalCount
            ];
        } catch (\Exception $e) {
            Yii::error('Search Leaves Error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get Leave Details - AJAX endpoint
     */
    public function actionGetleavedetails()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isPost) {
            return ['success' => false, 'message' => 'Invalid request method'];
        }

        try {
            $data = Yii::$app->request->post();
            $leave_id = isset($data['leave_id']) ? intval($data['leave_id']) : 0;

            if (!$leave_id) {
                return ['success' => false, 'message' => 'Invalid leave ID'];
            }

            $leave = Yii::$app->db->createCommand("
                SELECT 
                    l.*,
                    lt.name as leave_type_name,
                    CONCAT(su.first_name, ' ', su.last_name) as submitted_by_name,
                    CONCAT(COALESCE(staff.first_name, stf.first_name, ''), ' ', COALESCE(staff.last_name, stf.last_name, '')) as applicant_name,
                    COALESCE(staff.staff_id, stf.student_id) as applicant_id,
                    staff.role_id as applicant_role_id,
                    staff.department_id as applicant_department_id,
                    r.name as role_name,
                    d.department_name,
                    DATEDIFF(l.end_date, l.start_date) + 1 as days
                FROM leaves l
                LEFT JOIN leave_types lt ON l.leave_type_id = lt.leave_type_id
                LEFT JOIN system_users su ON su.id = l.submitted_by
                LEFT JOIN staff ON (staff.staff_id = l.applicant_id AND l.applicant_type = 'staff')
                LEFT JOIN students stf ON (stf.student_id = l.applicant_id AND l.applicant_type = 'student')
                LEFT JOIN roles r ON staff.role_id = r.id
                LEFT JOIN departments d ON staff.department_id = d.department_id
                WHERE l.leave_id = :leave_id AND l.school_id = :school_id
            ")->bindValues([
                ':leave_id' => $leave_id,
                ':school_id' => $this->school_id
            ])->queryOne();

            if (!$leave) {
                return ['success' => false, 'message' => 'Leave not found'];
            }

            return [
                'success' => true,
                'leave' => $leave
            ];
        } catch (\Exception $e) {
            Yii::error('Get Leave Details Error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Delete Leave - AJAX endpoint
     */
    public function actionDeleteleave()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isPost) {
            return ['success' => false, 'message' => 'Invalid request method'];
        }

        $feature_id = $this->getFeatureId('Approve Leave Request');
        $permissions = Yii::$app->Component->CheckPermissions(18, $feature_id)[0];
        if ($permissions['can_view'] == '0') {
            return $this->redirect(['humanresource/dashboard']);
        }
        if ($permissions['can_delete'] == '0') {
            return ['success' => false, 'message' => 'Unauthorized access - Delete permission required'];
        }

        try {
            $data = Yii::$app->request->post();
            $leave_id = isset($data['leave_id']) ? intval($data['leave_id']) : 0;

            if (!$leave_id) {
                return ['success' => false, 'message' => 'Invalid leave ID'];
            }

            // Check if leave exists
            $leave = Yii::$app->db->createCommand("
                SELECT * FROM leaves 
                WHERE leave_id = :leave_id AND school_id = :school_id
            ")->bindValues([
                ':leave_id' => $leave_id,
                ':school_id' => $this->school_id
            ])->queryOne();

            if (!$leave) {
                return ['success' => false, 'message' => 'Leave not found'];
            }

            $transaction = Yii::$app->db->beginTransaction();
            try {
                // Delete related approvals
                Yii::$app->db->createCommand()->delete('leave_approvals', [
                    'leave_id' => $leave_id,
                    'school_id' => $this->school_id
                ])->execute();

                // Delete leave
                Yii::$app->db->createCommand()->delete('leaves', [
                    'leave_id' => $leave_id,
                    'school_id' => $this->school_id
                ])->execute();

                $transaction->commit();

                // Log activity
                Yii::$app->Component->Activitylog(
                    'Deleted leave ID: ' . $leave_id,
                    'delete',
                    $leave_id,
                    'leaves',
                    ['leave_id' => $leave_id]
                );

                return [
                    'success' => true,
                    'message' => 'Leave deleted successfully!'
                ];
            } catch (\Exception $e) {
                $transaction->rollBack();
                throw $e;
            }
        } catch (\Exception $e) {
            Yii::error('Delete Leave Error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }
}
