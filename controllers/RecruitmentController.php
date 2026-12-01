<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;

class RecruitmentController extends Controller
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
        $actions = 'recruitment/' . $action->id;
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

    // Recruitment Dashboard
    public function actionDashboard()
    {
        $session_id = Yii::$app->Component->ActiveSession();

        // Initialize statistics array
        $stats = [
            'total_vacancies' => 0,
            'active_vacancies' => 0,
            'closed_vacancies' => 0,
            'total_applicants' => 0,
            'pending_applicants' => 0,
            'shortlisted_applicants' => 0,
            'selected_applicants' => 0,
            'rejected_applicants' => 0,
            'total_shortlisted' => 0,
            'total_interviews' => 0,
            'upcoming_interviews' => 0,
            'completed_interviews' => 0,
            'pending_results' => 0,
            'selected_from_interviews' => 0,
            'rejected_from_interviews' => 0,
        ];

        try {
            // Vacancy Statistics
            $stats['total_vacancies'] = (int) Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM recruitment_vacancies 
                 WHERE school_id = :school_id AND is_deleted = 0"
            )->bindValue(':school_id', $this->school_id)->queryScalar();

            $stats['active_vacancies'] = (int) Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM recruitment_vacancies 
                 WHERE school_id = :school_id AND status = 'Active' AND is_deleted = 0"
            )->bindValue(':school_id', $this->school_id)->queryScalar();

            $stats['closed_vacancies'] = (int) Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM recruitment_vacancies 
                 WHERE school_id = :school_id AND status = 'Closed' AND is_deleted = 0"
            )->bindValue(':school_id', $this->school_id)->queryScalar();

            // Applicant Statistics
            $stats['total_applicants'] = (int) Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM recruitment_applicants 
                 WHERE school_id = :school_id AND is_deleted = 0"
            )->bindValue(':school_id', $this->school_id)->queryScalar();

            $stats['pending_applicants'] = (int) Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM recruitment_applicants 
                 WHERE school_id = :school_id AND application_status = 'Pending' AND is_deleted = 0"
            )->bindValue(':school_id', $this->school_id)->queryScalar();

            $stats['shortlisted_applicants'] = (int) Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM recruitment_applicants 
                 WHERE school_id = :school_id AND application_status = 'Shortlisted' AND is_deleted = 0"
            )->bindValue(':school_id', $this->school_id)->queryScalar();

            $stats['selected_applicants'] = (int) Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM recruitment_applicants 
                 WHERE school_id = :school_id AND application_status = 'Selected' AND is_deleted = 0"
            )->bindValue(':school_id', $this->school_id)->queryScalar();

            $stats['rejected_applicants'] = (int) Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM recruitment_applicants 
                 WHERE school_id = :school_id AND application_status = 'Rejected' AND is_deleted = 0"
            )->bindValue(':school_id', $this->school_id)->queryScalar();

            // Shortlisted Statistics
            $stats['total_shortlisted'] = (int) Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM recruitment_shortlisted 
                 WHERE school_id = :school_id AND is_deleted = 0"
            )->bindValue(':school_id', $this->school_id)->queryScalar();

            // Interview Statistics
            $stats['total_interviews'] = (int) Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM recruitment_interviews 
                 WHERE school_id = :school_id AND is_deleted = 0"
            )->bindValue(':school_id', $this->school_id)->queryScalar();

            $stats['upcoming_interviews'] = (int) Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM recruitment_interviews 
                 WHERE school_id = :school_id 
                 AND (interview_date > CURDATE() OR (interview_date = CURDATE() AND interview_time > CURTIME()))
                 AND result = 'Pending' AND is_deleted = 0"
            )->bindValue(':school_id', $this->school_id)->queryScalar();

            $stats['completed_interviews'] = (int) Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM recruitment_interviews 
                 WHERE school_id = :school_id 
                 AND (interview_date < CURDATE() OR (interview_date = CURDATE() AND interview_time < CURTIME()))
                 AND result != 'Pending' AND is_deleted = 0"
            )->bindValue(':school_id', $this->school_id)->queryScalar();

            $stats['pending_results'] = (int) Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM recruitment_interviews 
                 WHERE school_id = :school_id 
                 AND (interview_date < CURDATE() OR (interview_date = CURDATE() AND interview_time < CURTIME()))
                 AND result = 'Pending' AND is_deleted = 0"
            )->bindValue(':school_id', $this->school_id)->queryScalar();

            $stats['selected_from_interviews'] = (int) Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM recruitment_interviews 
                 WHERE school_id = :school_id AND result = 'Selected' AND is_deleted = 0"
            )->bindValue(':school_id', $this->school_id)->queryScalar();

            $stats['rejected_from_interviews'] = (int) Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM recruitment_interviews 
                 WHERE school_id = :school_id AND result = 'Rejected' AND is_deleted = 0"
            )->bindValue(':school_id', $this->school_id)->queryScalar();

            // Get recent vacancies
            $recent_vacancies = Yii::$app->db->createCommand("
                SELECT v.*, d.designation_name as designation_from_table,
                       CONCAT(su.first_name, ' ', su.last_name) as created_by_name
                FROM recruitment_vacancies v
                LEFT JOIN system_users su ON v.created_by = su.id
                LEFT JOIN designations d ON v.designation_id = d.designation_id
                WHERE v.school_id = :school_id AND v.is_deleted = 0
                ORDER BY v.created_at DESC
                LIMIT 5
            ")->bindValue(':school_id', $this->school_id)->queryAll();

            // Get recent applicants
            $recent_applicants = Yii::$app->db->createCommand("
                SELECT a.*, v.designation, v.subjects,
                       CONCAT(su.first_name, ' ', su.last_name) as created_by_name
                FROM recruitment_applicants a
                LEFT JOIN recruitment_vacancies v ON a.vacancy_id = v.vacancy_id AND v.is_deleted = 0
                LEFT JOIN system_users su ON a.created_by = su.id
                WHERE a.school_id = :school_id AND a.is_deleted = 0
                ORDER BY a.created_at DESC
                LIMIT 5
            ")->bindValue(':school_id', $this->school_id)->queryAll();

            // Get upcoming interviews
            $upcoming_interviews = Yii::$app->db->createCommand("
                SELECT i.*, 
                       CONCAT(a.first_name, ' ', a.last_name) as applicant_name,
                       a.email, a.phone,
                       v.designation, v.subjects,
                       CONCAT(su.first_name, ' ', su.last_name) as scheduled_by_name
                FROM recruitment_interviews i
                LEFT JOIN recruitment_applicants a ON i.applicant_id = a.applicant_id AND a.is_deleted = 0
                LEFT JOIN recruitment_vacancies v ON a.vacancy_id = v.vacancy_id AND v.is_deleted = 0
                LEFT JOIN system_users su ON i.scheduled_by = su.id
                WHERE i.school_id = :school_id 
                AND (i.interview_date > CURDATE() OR (i.interview_date = CURDATE() AND i.interview_time > CURTIME()))
                AND i.result = 'Pending' AND i.is_deleted = 0
                ORDER BY i.interview_date ASC, i.interview_time ASC
                LIMIT 5
            ")->bindValue(':school_id', $this->school_id)->queryAll();

            // Get applicants by status for chart
            $applicants_by_status = Yii::$app->db->createCommand("
                SELECT application_status, COUNT(*) as count
                FROM recruitment_applicants
                WHERE school_id = :school_id AND is_deleted = 0
                GROUP BY application_status
            ")->bindValue(':school_id', $this->school_id)->queryAll();

            // Get vacancies by status for chart
            $vacancies_by_status = Yii::$app->db->createCommand("
                SELECT status, COUNT(*) as count
                FROM recruitment_vacancies
                WHERE school_id = :school_id AND is_deleted = 0
                GROUP BY status
            ")->bindValue(':school_id', $this->school_id)->queryAll();
        } catch (\Exception $e) {
            Yii::$app->session->setFlash('toast', 'Error loading dashboard: ' . $e->getMessage());
        }

        return $this->render('dashboard', [
            'stats' => $stats,
            'recent_vacancies' => $recent_vacancies ?? [],
            'recent_applicants' => $recent_applicants ?? [],
            'upcoming_interviews' => $upcoming_interviews ?? [],
            'applicants_by_status' => $applicants_by_status ?? [],
            'vacancies_by_status' => $vacancies_by_status ?? [],
        ]);
    }

    // Vacancy Advertisement Actions
    public function actionVacancies()
    {
        $session_id = Yii::$app->Component->ActiveSession();

        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();

            // Handle search form submission (students/index style)
            if (isset($data['search_text']) || isset($data['designation_filter']) || isset($data['status_filter'])) {
                $where = "v.school_id = :school_id";
                $params = [':school_id' => $this->school_id];

                // Apply filters
                if (!empty($data['designation_filter'])) {
                    $where .= " AND v.designation_id = :designation_id";
                    $params[':designation_id'] = $data['designation_filter'];
                }

                if (!empty($data['status_filter'])) {
                    $where .= " AND v.status = :status";
                    $params[':status'] = $data['status_filter'];
                }

                if (!empty($data['search_text'])) {
                    $searchText = $data['search_text'];
                    $where .= " AND (v.designation LIKE :search OR v.subjects LIKE :search2 OR v.description LIKE :search3)";
                    $params[':search'] = "%$searchText%";
                    $params[':search2'] = "%$searchText%";
                    $params[':search3'] = "%$searchText%";
                }

                $vacancies = Yii::$app->db->createCommand("
                    SELECT v.*, d.designation_name as designation_from_table,
                           CONCAT(su.first_name, ' ', su.last_name) as created_by_name
                    FROM recruitment_vacancies v
                    LEFT JOIN system_users su ON v.created_by = su.id
                    LEFT JOIN designations d ON v.designation_id = d.designation_id
                    WHERE $where AND v.is_deleted = 0
                    ORDER BY v.created_at DESC
                ")->bindValues($params)->queryAll();

                // Get designations for dropdown
                $designations = Yii::$app->db->createCommand("
                    SELECT designation_id, designation_name 
                    FROM designations 
                    ORDER BY designation_name ASC
                ")->queryAll();

                // Get subjects for reference
                $subjects = Yii::$app->db->createCommand("
                    SELECT id, subject_name 
                    FROM subjects 
                    ORDER BY subject_name ASC
                ")->queryAll();

                return $this->render('vacancies', [
                    'vacancies' => $vacancies,
                    'designations' => $designations,
                    'subjects' => $subjects,
                ]);
            }

            $transaction = Yii::$app->db->beginTransaction();

            try {
                // Get designation name from designations table if designation_id provided
                $designation_name = $data['designation'] ?? '';
                $designation_id = null;

                if (!empty($data['designation_id'])) {
                    $designation_id = $data['designation_id'];
                    $designation_data = Yii::$app->db->createCommand("
                        SELECT designation_name FROM designations WHERE designation_id = :id
                    ")->bindValue(':id', $designation_id)->queryOne();

                    if ($designation_data) {
                        $designation_name = $designation_data['designation_name'];
                    }
                }

                // Validate required fields
                if (empty($designation_id)) {
                    throw new \Exception('Designation is required');
                }
                if (empty($data['subjects'])) {
                    throw new \Exception('Subjects are required');
                }
                if (empty($data['no_of_posts'])) {
                    throw new \Exception('Number of posts is required');
                }
                if (empty($data['status'])) {
                    throw new \Exception('Status is required');
                }
                if (empty($data['description'])) {
                    throw new \Exception('Description is required');
                }

                if (!empty($data['vacancy_id'])) {
                    // Update existing vacancy
                    Yii::$app->db->createCommand()->update('recruitment_vacancies', [
                        'designation_id' => $designation_id,
                        'designation' => $designation_name,
                        'subjects' => $data['subjects'],
                        'no_of_posts' => $data['no_of_posts'],
                        'status' => $data['status'],
                        'description' => $data['description'],
                        'updated_at' => date('Y-m-d H:i:s'),
                    ], ['vacancy_id' => $data['vacancy_id'], 'school_id' => $this->school_id])->execute();

                    $transaction->commit();

                    // Log activity
                    Yii::$app->Component->Activitylog(
                        'Updated vacancy: ' . $designation_name,
                        'update',
                        $data['vacancy_id'],
                        'recruitment',
                        ['designation' => $designation_name, 'no_of_posts' => $data['no_of_posts'], 'status' => $data['status']]
                    );

                    Yii::$app->session->setFlash('toast', 'Vacancy updated successfully!');
                } else {
                    // Insert new vacancy
                    Yii::$app->db->createCommand()->insert('recruitment_vacancies', [
                        'designation_id' => $designation_id,
                        'designation' => $designation_name,
                        'subjects' => $data['subjects'],
                        'no_of_posts' => $data['no_of_posts'],
                        'status' => $data['status'],
                        'description' => $data['description'],
                        'school_id' => $this->school_id,
                        'session_id' => $session_id,
                        'created_by' => Yii::$app->session->get('user_array')['id'],
                        'created_at' => date('Y-m-d H:i:s'),
                    ])->execute();

                    $vacancy_id = Yii::$app->db->getLastInsertID();

                    $transaction->commit();

                    // Log activity
                    Yii::$app->Component->Activitylog(
                        'Created new vacancy: ' . $designation_name,
                        'create',
                        $vacancy_id,
                        'recruitment',
                        ['designation' => $designation_name, 'no_of_posts' => $data['no_of_posts'], 'status' => $data['status']]
                    );

                    Yii::$app->session->setFlash('toast', 'Vacancy created successfully!');
                }

                return $this->redirect(['recruitment/vacancies']);
            } catch (\Exception $e) {
                $transaction->rollBack();
                Yii::$app->session->setFlash('toast', 'Error: ' . $e->getMessage());
                return $this->redirect(['recruitment/vacancies']);
            }
        }

        // Get all vacancies
        $vacancies = Yii::$app->db->createCommand("
            SELECT v.*, d.designation_name as designation_from_table,
                   CONCAT(su.first_name, ' ', su.last_name) as created_by_name
            FROM recruitment_vacancies v
            LEFT JOIN system_users su ON v.created_by = su.id
            LEFT JOIN designations d ON v.designation_id = d.designation_id
            WHERE v.school_id = :school_id AND v.is_deleted = 0
            ORDER BY v.created_at DESC
        ")->bindValue(':school_id', $this->school_id)->queryAll();

        // Get designations for dropdown
        $designations = Yii::$app->db->createCommand("
            SELECT designation_id, designation_name 
            FROM designations 
            ORDER BY designation_name ASC
        ")->queryAll();

        // Get subjects for reference
        $subjects = Yii::$app->db->createCommand("
            SELECT id, subject_name 
            FROM subjects 
            ORDER BY subject_name ASC
        ")->queryAll();

        return $this->render('vacancies', [
            'vacancies' => $vacancies,
            'designations' => $designations,
            'subjects' => $subjects,
        ]);
    }

    public function actionDeletevacancy()
    {
        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();
            $vacancy_id = $data['vacancy_id'];

            try {
                // Get vacancy details before deleting
                $vacancy = Yii::$app->db->createCommand(
                    "SELECT designation FROM recruitment_vacancies WHERE vacancy_id = :id AND school_id = :school_id AND is_deleted = 0"
                )->bindValues([':id' => $vacancy_id, ':school_id' => $this->school_id])->queryOne();

                // Soft delete - set is_deleted = 1
                Yii::$app->db->createCommand()->update('recruitment_vacancies', [
                    'is_deleted' => 1,
                    'updated_at' => date('Y-m-d H:i:s'),
                ], [
                    'vacancy_id' => $vacancy_id,
                    'school_id' => $this->school_id
                ])->execute();

                // Log activity
                if ($vacancy) {
                    Yii::$app->Component->Activitylog(
                        'Deleted vacancy: ' . $vacancy['designation'],
                        'delete',
                        $vacancy_id,
                        'recruitment',
                        ['designation' => $vacancy['designation']]
                    );
                }

                Yii::$app->session->setFlash('toast', 'Vacancy deleted successfully!');
            } catch (\Exception $e) {
                Yii::$app->session->setFlash('toast', 'Error: ' . $e->getMessage());
            }
        }

        return $this->redirect(['recruitment/vacancies']);
    }

    // Applicants Actions
    public function actionApplicants()
    {
        $session_id = Yii::$app->Component->ActiveSession();

        // Handle search form submission (students/index style)
        if (Yii::$app->request->isPost && (isset($_POST['search_text']) || isset($_POST['vacancy_filter']) || isset($_POST['status_filter']))) {
            $where = "a.school_id = :school_id";
            $params = [':school_id' => $this->school_id];

            // Apply filters
            if (!empty($_POST['vacancy_filter'])) {
                $where .= " AND a.vacancy_id = :vacancy_id";
                $params[':vacancy_id'] = $_POST['vacancy_filter'];
            }

            if (!empty($_POST['status_filter'])) {
                $where .= " AND a.application_status = :status";
                $params[':status'] = $_POST['status_filter'];
            }

            if (!empty($_POST['search_text'])) {
                $searchText = $_POST['search_text'];
                $where .= " AND (a.first_name LIKE :search OR a.last_name LIKE :search2 OR a.email LIKE :search3 OR a.phone LIKE :search4)";
                $params[':search'] = "%$searchText%";
                $params[':search2'] = "%$searchText%";
                $params[':search3'] = "%$searchText%";
                $params[':search4'] = "%$searchText%";
            }

            $applicants = Yii::$app->db->createCommand("
                SELECT a.*, v.designation, v.subjects,
                       CONCAT(su.first_name, ' ', su.last_name) as created_by_name
                FROM recruitment_applicants a
                LEFT JOIN recruitment_vacancies v ON a.vacancy_id = v.vacancy_id AND v.is_deleted = 0
                LEFT JOIN system_users su ON a.created_by = su.id
                WHERE $where AND a.is_deleted = 0
                ORDER BY a.created_at DESC
            ")->bindValues($params)->queryAll();

            // Get active vacancies for dropdown
            $vacancies = Yii::$app->db->createCommand("
                SELECT vacancy_id, designation, subjects, no_of_posts
                FROM recruitment_vacancies
                WHERE school_id = :school_id AND status = 'Active' AND is_deleted = 0
                ORDER BY designation ASC
            ")->bindValue(':school_id', $this->school_id)->queryAll();

            return $this->render('applicants', [
                'applicants' => $applicants,
                'vacancies' => $vacancies,
            ]);
        }

        // Get all applicants
        $applicants = Yii::$app->db->createCommand("
            SELECT a.*, v.designation, v.subjects,
                   CONCAT(su.first_name, ' ', su.last_name) as created_by_name
            FROM recruitment_applicants a
            LEFT JOIN recruitment_vacancies v ON a.vacancy_id = v.vacancy_id AND v.is_deleted = 0
            LEFT JOIN system_users su ON a.created_by = su.id
            WHERE a.school_id = :school_id AND a.is_deleted = 0
            ORDER BY a.created_at DESC
        ")->bindValue(':school_id', $this->school_id)->queryAll();

        // Get active vacancies for dropdown
        $vacancies = Yii::$app->db->createCommand("
            SELECT vacancy_id, designation, subjects, no_of_posts
            FROM recruitment_vacancies
            WHERE school_id = :school_id AND status = 'Active' AND is_deleted = 0
            ORDER BY designation ASC
        ")->bindValue(':school_id', $this->school_id)->queryAll();

        return $this->render('applicants', [
            'applicants' => $applicants,
            'vacancies' => $vacancies,
        ]);
    }

    public function actionAddapplicant()
    {
        $session_id = Yii::$app->Component->ActiveSession();
        $applicant_id = $_REQUEST['id'] ?? null;

        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();
            $transaction = Yii::$app->db->beginTransaction();

            try {
                if (!empty($data['applicant_id'])) {
                    // Update existing applicant
                    Yii::$app->db->createCommand()->update('recruitment_applicants', [
                        'vacancy_id' => $data['vacancy_id'],
                        'first_name' => $data['first_name'],
                        'last_name' => $data['last_name'],
                        'email' => $data['email'],
                        'phone' => $data['phone'],
                        'gender' => $data['gender'],
                        'dob' => $data['dob'],
                        'address' => $data['address'],
                        'qualification' => $data['qualification'],
                        'institution' => $data['institution'],
                        'passing_year' => $data['passing_year'],
                        'grade' => $data['grade'],
                        'experience_years' => $data['experience_years'],
                        'last_organization' => $data['last_organization'],
                        'last_designation' => $data['last_designation'],
                        'certifications' => $data['certifications'],
                        'application_status' => $data['application_status'],
                        'updated_at' => date('Y-m-d H:i:s'),
                    ], ['applicant_id' => $data['applicant_id'], 'school_id' => $this->school_id])->execute();

                    $applicant_id = $data['applicant_id'];

                    $transaction->commit();

                    // Log activity
                    $applicantName = $data['first_name'] . ' ' . $data['last_name'];
                    Yii::$app->Component->Activitylog(
                        'Updated applicant: ' . $applicantName,
                        'update',
                        $applicant_id,
                        'recruitment',
                        ['email' => $data['email'], 'status' => $data['application_status']]
                    );

                    Yii::$app->session->setFlash('toast', 'Applicant updated successfully!');
                } else {
                    // Insert new applicant
                    Yii::$app->db->createCommand()->insert('recruitment_applicants', [
                        'vacancy_id' => $data['vacancy_id'],
                        'first_name' => $data['first_name'],
                        'last_name' => $data['last_name'],
                        'email' => $data['email'],
                        'phone' => $data['phone'],
                        'gender' => $data['gender'],
                        'dob' => $data['dob'],
                        'address' => $data['address'],
                        'qualification' => $data['qualification'],
                        'institution' => $data['institution'],
                        'passing_year' => $data['passing_year'],
                        'grade' => $data['grade'],
                        'experience_years' => $data['experience_years'] ?? 0,
                        'last_organization' => $data['last_organization'] ?? '',
                        'last_designation' => $data['last_designation'] ?? '',
                        'certifications' => $data['certifications'] ?? '',
                        'application_status' => $data['application_status'] ?? 'Pending',
                        'school_id' => $this->school_id,
                        'session_id' => $session_id,
                        'created_by' => Yii::$app->session->get('user_array')['id'],
                        'created_at' => date('Y-m-d H:i:s'),
                    ])->execute();

                    $applicant_id = Yii::$app->db->getLastInsertID();

                    $transaction->commit();

                    // Log activity
                    $applicantName = $data['first_name'] . ' ' . $data['last_name'];
                    Yii::$app->Component->Activitylog(
                        'Added new applicant: ' . $applicantName,
                        'create',
                        $applicant_id,
                        'recruitment',
                        ['email' => $data['email'], 'qualification' => $data['qualification']]
                    );

                    Yii::$app->session->setFlash('toast', 'Applicant added successfully!');
                }

                // Handle file uploads
                $this->handleDocumentUploads($applicant_id);

                return $this->redirect(['recruitment/applicants']);
            } catch (\Exception $e) {
                $transaction->rollBack();
                Yii::$app->session->setFlash('toast', 'Error: ' . $e->getMessage());
                return $this->redirect(['recruitment/addapplicant']);
            }
        }

        // Load form data
        $vacancies = Yii::$app->db->createCommand("
            SELECT vacancy_id, designation, subjects, no_of_posts
            FROM recruitment_vacancies
            WHERE school_id = :school_id AND status = 'Active' AND is_deleted = 0
            ORDER BY designation ASC
        ")->bindValue(':school_id', $this->school_id)->queryAll();

        $applicant = null;
        if ($applicant_id) {
            $applicant = Yii::$app->db->createCommand("
                SELECT * FROM recruitment_applicants
                WHERE applicant_id = :applicant_id AND school_id = :school_id AND is_deleted = 0
            ")->bindValues([
                ':applicant_id' => $applicant_id,
                ':school_id' => $this->school_id
            ])->queryOne();

            // Get documents
            $documents = Yii::$app->db->createCommand("
                SELECT * FROM recruitment_documents
                WHERE applicant_id = :applicant_id AND school_id = :school_id AND is_deleted = 0
            ")->bindValues([
                ':applicant_id' => $applicant_id,
                ':school_id' => $this->school_id
            ])->queryAll();

            if ($applicant) {
                $applicant['documents'] = $documents;
            }
        }

        return $this->render('add_applicant', [
            'vacancies' => $vacancies,
            'applicant' => $applicant,
        ]);
    }

    private function handleDocumentUploads($applicant_id)
    {
        $uploadPath = Yii::getAlias('@webroot') . '/uploads/recruitment/';

        // Create directory if it doesn't exist
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }

        $files = $_FILES;
        if (!empty($files['resume']['name'])) {
            $resume = $files['resume'];
            $fileName = 'resume_' . $applicant_id . '_' . time() . '_' . basename($resume['name']);
            $targetPath = $uploadPath . $fileName;

            if (move_uploaded_file($resume['tmp_name'], $targetPath)) {
                // Save to database
                Yii::$app->db->createCommand()->insert('recruitment_documents', [
                    'applicant_id' => $applicant_id,
                    'document_type' => 'Resume',
                    'file_name' => $fileName,
                    'file_path' => 'uploads/recruitment/' . $fileName,
                    'school_id' => $this->school_id,
                    'uploaded_at' => date('Y-m-d H:i:s'),
                ])->execute();
            }
        }

        if (!empty($files['certificates']['name'][0])) {
            foreach ($files['certificates']['name'] as $key => $name) {
                if (!empty($name)) {
                    $fileName = 'cert_' . $applicant_id . '_' . time() . '_' . $key . '_' . basename($name);
                    $targetPath = $uploadPath . $fileName;

                    if (move_uploaded_file($files['certificates']['tmp_name'][$key], $targetPath)) {
                        Yii::$app->db->createCommand()->insert('recruitment_documents', [
                            'applicant_id' => $applicant_id,
                            'document_type' => 'Certificate',
                            'file_name' => $fileName,
                            'file_path' => 'uploads/recruitment/' . $fileName,
                            'school_id' => $this->school_id,
                            'uploaded_at' => date('Y-m-d H:i:s'),
                        ])->execute();
                    }
                }
            }
        }
    }

    public function actionDeleteapplicant()
    {
        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();
            $applicant_id = $data['applicant_id'];

            try {
                // Get applicant details before deleting
                $applicant = Yii::$app->db->createCommand(
                    "SELECT CONCAT(first_name, ' ', last_name) as name, email FROM recruitment_applicants WHERE applicant_id = :id AND school_id = :school_id AND is_deleted = 0"
                )->bindValues([':id' => $applicant_id, ':school_id' => $this->school_id])->queryOne();

                // Soft delete documents first
                Yii::$app->db->createCommand()->update('recruitment_documents', [
                    'is_deleted' => 1,
                ], [
                    'applicant_id' => $applicant_id,
                    'school_id' => $this->school_id
                ])->execute();

                // Soft delete applicant
                Yii::$app->db->createCommand()->update('recruitment_applicants', [
                    'is_deleted' => 1,
                    'updated_at' => date('Y-m-d H:i:s'),
                ], [
                    'applicant_id' => $applicant_id,
                    'school_id' => $this->school_id
                ])->execute();

                // Log activity
                if ($applicant) {
                    Yii::$app->Component->Activitylog(
                        'Deleted applicant: ' . $applicant['name'],
                        'delete',
                        $applicant_id,
                        'recruitment',
                        ['email' => $applicant['email']]
                    );
                }

                Yii::$app->session->setFlash('toast', 'Applicant deleted successfully!');
            } catch (\Exception $e) {
                Yii::$app->session->setFlash('toast', 'Error: ' . $e->getMessage());
            }
        }

        return $this->redirect(['recruitment/applicants']);
    }

    public function actionViewapplicant()
    {
        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();
            $applicant_id = $data['applicant_id'];

            // Get applicant details
            $applicant = Yii::$app->db->createCommand("
                SELECT a.*, v.designation, v.subjects,
                       CONCAT(su.first_name, ' ', su.last_name) as created_by_name
                FROM recruitment_applicants a
                LEFT JOIN recruitment_vacancies v ON a.vacancy_id = v.vacancy_id AND v.is_deleted = 0
                LEFT JOIN system_users su ON a.created_by = su.id
                WHERE a.applicant_id = :applicant_id AND a.school_id = :school_id AND a.is_deleted = 0
            ")->bindValues([
                ':applicant_id' => $applicant_id,
                ':school_id' => $this->school_id
            ])->queryOne();

            if (!$applicant) {
                return '<div class="alert alert-danger">Applicant not found.</div>';
            }

            // Get documents
            $documents = Yii::$app->db->createCommand("
                SELECT * FROM recruitment_documents
                WHERE applicant_id = :applicant_id AND school_id = :school_id AND is_deleted = 0
            ")->bindValues([
                ':applicant_id' => $applicant_id,
                ':school_id' => $this->school_id
            ])->queryAll();

            // Log activity
            $applicantName = $applicant['first_name'] . ' ' . $applicant['last_name'];
            Yii::$app->Component->Activitylog(
                'Viewed applicant details: ' . $applicantName,
                'view',
                $applicant_id,
                'recruitment',
                ['email' => $applicant['email'], 'designation' => $applicant['designation']]
            );

            return $this->renderPartial('view_applicant', [
                'applicant' => $applicant,
                'documents' => $documents,
            ]);
        }
    }

    // Shortlisted Candidates Actions
    public function actionShortlisted()
    {
        $session_id = Yii::$app->Component->ActiveSession();

        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();

            // Handle search form submission (students/index style)
            if (isset($data['search_text']) || isset($data['vacancy_filter'])) {
                $where = "s.school_id = :school_id";
                $params = [':school_id' => $this->school_id];

                if (!empty($data['vacancy_filter'])) {
                    $where .= " AND a.vacancy_id = :vacancy_id";
                    $params[':vacancy_id'] = $data['vacancy_filter'];
                }

                if (!empty($data['search_text'])) {
                    $searchText = $data['search_text'];
                    $where .= " AND (a.first_name LIKE :search OR a.last_name LIKE :search2 OR a.email LIKE :search3)";
                    $params[':search'] = "%$searchText%";
                    $params[':search2'] = "%$searchText%";
                    $params[':search3'] = "%$searchText%";
                }

                $shortlisted = Yii::$app->db->createCommand("
                    SELECT s.*, a.first_name, a.last_name, a.email, a.phone, a.qualification, 
                           a.experience_years, v.designation, v.subjects,
                           CONCAT(su.first_name, ' ', su.last_name) as shortlisted_by_name
                    FROM recruitment_shortlisted s
                    LEFT JOIN recruitment_applicants a ON s.applicant_id = a.applicant_id AND a.is_deleted = 0
                    LEFT JOIN recruitment_vacancies v ON a.vacancy_id = v.vacancy_id AND v.is_deleted = 0
                    LEFT JOIN system_users su ON s.shortlisted_by = su.id
                    WHERE $where AND s.is_deleted = 0
                    ORDER BY s.shortlisted_at DESC
                ")->bindValues($params)->queryAll();

                // Get pending applicants for shortlisting
                $pending_applicants = Yii::$app->db->createCommand("
                    SELECT a.*, v.designation, v.subjects
                    FROM recruitment_applicants a
                    LEFT JOIN recruitment_vacancies v ON a.vacancy_id = v.vacancy_id AND v.is_deleted = 0
                    WHERE a.school_id = :school_id 
                    AND a.application_status = 'Pending' AND a.is_deleted = 0
                    ORDER BY a.created_at DESC
                ")->bindValue(':school_id', $this->school_id)->queryAll();

                return $this->render('shortlisted', [
                    'shortlisted' => $shortlisted,
                    'pending_applicants' => $pending_applicants,
                ]);
            }

            if (isset($data['shortlist_applicant'])) {
                try {
                    // Get applicant details
                    $applicant = Yii::$app->db->createCommand(
                        "SELECT CONCAT(first_name, ' ', last_name) as name, email FROM recruitment_applicants WHERE applicant_id = :id AND school_id = :school_id"
                    )->bindValues([':id' => $data['applicant_id'], ':school_id' => $this->school_id])->queryOne();

                    // Update applicant status
                    Yii::$app->db->createCommand()->update('recruitment_applicants', [
                        'application_status' => 'Shortlisted',
                    ], [
                        'applicant_id' => $data['applicant_id'],
                        'school_id' => $this->school_id
                    ])->execute();

                    // Add to shortlist
                    Yii::$app->db->createCommand()->insert('recruitment_shortlisted', [
                        'applicant_id' => $data['applicant_id'],
                        'remarks' => $data['remarks'] ?? '',
                        'school_id' => $this->school_id,
                        'session_id' => $session_id,
                        'shortlisted_by' => Yii::$app->session->get('user_array')['id'],
                        'shortlisted_at' => date('Y-m-d H:i:s'),
                    ])->execute();

                    // Log activity
                    if ($applicant) {
                        Yii::$app->Component->Activitylog(
                            'Shortlisted candidate: ' . $applicant['name'],
                            'create',
                            $data['applicant_id'],
                            'recruitment',
                            ['email' => $applicant['email'], 'action' => 'shortlisted']
                        );
                    }

                    Yii::$app->session->setFlash('toast', 'Candidate shortlisted successfully!');
                } catch (\Exception $e) {
                    Yii::$app->session->setFlash('toast', 'Error: ' . $e->getMessage());
                }
            } elseif (isset($data['remove_shortlist'])) {
                try {
                    // Get applicant details
                    $applicant = Yii::$app->db->createCommand(
                        "SELECT CONCAT(first_name, ' ', last_name) as name, email FROM recruitment_applicants WHERE applicant_id = :id AND school_id = :school_id"
                    )->bindValues([':id' => $data['applicant_id'], ':school_id' => $this->school_id])->queryOne();

                    // Update applicant status
                    Yii::$app->db->createCommand()->update('recruitment_applicants', [
                        'application_status' => 'Pending',
                    ], [
                        'applicant_id' => $data['applicant_id'],
                        'school_id' => $this->school_id
                    ])->execute();

                    // Soft delete from shortlist
                    Yii::$app->db->createCommand()->update('recruitment_shortlisted', [
                        'is_deleted' => 1,
                    ], [
                        'applicant_id' => $data['applicant_id'],
                        'school_id' => $this->school_id
                    ])->execute();

                    // Log activity
                    if ($applicant) {
                        Yii::$app->Component->Activitylog(
                            'Removed candidate from shortlist: ' . $applicant['name'],
                            'delete',
                            $data['applicant_id'],
                            'recruitment',
                            ['email' => $applicant['email'], 'action' => 'removed_shortlist']
                        );
                    }

                    Yii::$app->session->setFlash('toast', 'Candidate removed from shortlist!');
                } catch (\Exception $e) {
                    Yii::$app->session->setFlash('toast', 'Error: ' . $e->getMessage());
                }
            }

            return $this->redirect(['recruitment/shortlisted']);
        }

        // Get shortlisted candidates
        $shortlisted = Yii::$app->db->createCommand("
            SELECT s.*, a.first_name, a.last_name, a.email, a.phone, a.qualification, 
                   a.experience_years, v.designation, v.subjects,
                   CONCAT(su.first_name, ' ', su.last_name) as shortlisted_by_name
            FROM recruitment_shortlisted s
            LEFT JOIN recruitment_applicants a ON s.applicant_id = a.applicant_id AND a.is_deleted = 0
            LEFT JOIN recruitment_vacancies v ON a.vacancy_id = v.vacancy_id AND v.is_deleted = 0
            LEFT JOIN system_users su ON s.shortlisted_by = su.id
            WHERE s.school_id = :school_id AND s.is_deleted = 0
            ORDER BY s.shortlisted_at DESC
        ")->bindValue(':school_id', $this->school_id)->queryAll();

        // Get pending applicants for shortlisting
        $pending_applicants = Yii::$app->db->createCommand("
            SELECT a.*, v.designation, v.subjects
            FROM recruitment_applicants a
            LEFT JOIN recruitment_vacancies v ON a.vacancy_id = v.vacancy_id AND v.is_deleted = 0
            WHERE a.school_id = :school_id 
            AND a.application_status = 'Pending' AND a.is_deleted = 0
            ORDER BY a.created_at DESC
        ")->bindValue(':school_id', $this->school_id)->queryAll();

        return $this->render('shortlisted', [
            'shortlisted' => $shortlisted,
            'pending_applicants' => $pending_applicants,
        ]);
    }

    // Interview & Selection Actions
    public function actionInterviews()
    {
        $session_id = Yii::$app->Component->ActiveSession();

        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();

            // Handle search form submission (students/index style)
            if (isset($data['search_text']) || isset($data['result_filter']) || isset($data['mode_filter']) || isset($data['date_from']) || isset($data['date_to'])) {
                $where = "i.school_id = :school_id";
                $params = [':school_id' => $this->school_id];

                if (!empty($data['result_filter'])) {
                    $where .= " AND i.result = :result";
                    $params[':result'] = $data['result_filter'];
                }

                if (!empty($data['mode_filter'])) {
                    $where .= " AND i.interview_mode = :mode";
                    $params[':mode'] = $data['mode_filter'];
                }

                if (!empty($data['date_from'])) {
                    $where .= " AND i.interview_date >= :date_from";
                    $params[':date_from'] = $data['date_from'];
                }

                if (!empty($data['date_to'])) {
                    $where .= " AND i.interview_date <= :date_to";
                    $params[':date_to'] = $data['date_to'];
                }

                if (!empty($data['search_text'])) {
                    $searchText = $data['search_text'];
                    $where .= " AND (a.first_name LIKE :search OR a.last_name LIKE :search2 OR a.email LIKE :search3 OR v.designation LIKE :search4)";
                    $params[':search'] = "%$searchText%";
                    $params[':search2'] = "%$searchText%";
                    $params[':search3'] = "%$searchText%";
                    $params[':search4'] = "%$searchText%";
                }

                $interviews = Yii::$app->db->createCommand("
                    SELECT i.*, 
                           CONCAT(a.first_name, ' ', a.last_name) as applicant_name,
                           a.email, a.phone, a.qualification,
                           v.designation, v.subjects,
                           CONCAT(su.first_name, ' ', su.last_name) as scheduled_by_name
                    FROM recruitment_interviews i
                    LEFT JOIN recruitment_applicants a ON i.applicant_id = a.applicant_id AND a.is_deleted = 0
                    LEFT JOIN recruitment_vacancies v ON a.vacancy_id = v.vacancy_id AND v.is_deleted = 0
                    LEFT JOIN system_users su ON i.scheduled_by = su.id
                    WHERE $where AND i.is_deleted = 0
                    ORDER BY i.interview_date DESC, i.interview_time DESC
                ")->bindValues($params)->queryAll();

                // Get shortlisted candidates for scheduling
                $shortlisted_candidates = Yii::$app->db->createCommand("
                    SELECT a.*, v.designation, v.subjects
                    FROM recruitment_applicants a
                    LEFT JOIN recruitment_vacancies v ON a.vacancy_id = v.vacancy_id AND v.is_deleted = 0
                    WHERE a.school_id = :school_id 
                    AND a.application_status = 'Shortlisted' AND a.is_deleted = 0
                    ORDER BY a.first_name ASC
                ")->bindValue(':school_id', $this->school_id)->queryAll();

                return $this->render('interviews', [
                    'interviews' => $interviews,
                    'shortlisted_candidates' => $shortlisted_candidates,
                ]);
            }

            $transaction = Yii::$app->db->beginTransaction();

            try {
                if (!empty($data['interview_id'])) {
                    // Get applicant details
                    $applicant = Yii::$app->db->createCommand(
                        "SELECT CONCAT(first_name, ' ', last_name) as name FROM recruitment_applicants WHERE applicant_id = :id AND school_id = :school_id"
                    )->bindValues([':id' => $data['applicant_id'], ':school_id' => $this->school_id])->queryOne();

                    // Update interview
                    Yii::$app->db->createCommand()->update('recruitment_interviews', [
                        'interview_date' => $data['interview_date'],
                        'interview_time' => $data['interview_time'],
                        'interview_mode' => $data['interview_mode'],
                        'location' => $data['location'] ?? '',
                        'panel_members' => $data['panel_members'] ?? '',
                        'technical_score' => $data['technical_score'] ?? null,
                        'communication_score' => $data['communication_score'] ?? null,
                        'overall_score' => $data['overall_score'] ?? null,
                        'feedback' => $data['feedback'] ?? '',
                        'result' => $data['result'],
                        'updated_at' => date('Y-m-d H:i:s'),
                    ], [
                        'interview_id' => $data['interview_id'],
                        'school_id' => $this->school_id
                    ])->execute();

                    // Update applicant status based on result
                    if (!empty($data['result'])) {
                        $status = ($data['result'] == 'Selected') ? 'Selected' : 'Rejected';
                        Yii::$app->db->createCommand()->update('recruitment_applicants', [
                            'application_status' => $status,
                        ], [
                            'applicant_id' => $data['applicant_id'],
                            'school_id' => $this->school_id
                        ])->execute();
                    }

                    $transaction->commit();

                    // Log activity
                    if ($applicant) {
                        Yii::$app->Component->Activitylog(
                            'Updated interview for: ' . $applicant['name'],
                            'update',
                            $data['interview_id'],
                            'recruitment',
                            ['result' => $data['result'], 'date' => $data['interview_date'], 'mode' => $data['interview_mode']]
                        );
                    }

                    Yii::$app->session->setFlash('toast', 'Interview updated successfully!');
                } else {
                    // Get applicant details
                    $applicant = Yii::$app->db->createCommand(
                        "SELECT CONCAT(first_name, ' ', last_name) as name FROM recruitment_applicants WHERE applicant_id = :id AND school_id = :school_id"
                    )->bindValues([':id' => $data['applicant_id'], ':school_id' => $this->school_id])->queryOne();

                    // Schedule new interview
                    Yii::$app->db->createCommand()->insert('recruitment_interviews', [
                        'applicant_id' => $data['applicant_id'],
                        'interview_date' => $data['interview_date'],
                        'interview_time' => $data['interview_time'],
                        'interview_mode' => $data['interview_mode'],
                        'location' => $data['location'] ?? '',
                        'panel_members' => $data['panel_members'] ?? '',
                        'result' => 'Pending',
                        'school_id' => $this->school_id,
                        'session_id' => $session_id,
                        'scheduled_by' => Yii::$app->session->get('user_array')['id'],
                        'created_at' => date('Y-m-d H:i:s'),
                    ])->execute();

                    $interview_id = Yii::$app->db->getLastInsertID();

                    $transaction->commit();

                    // Log activity
                    if ($applicant) {
                        Yii::$app->Component->Activitylog(
                            'Scheduled interview for: ' . $applicant['name'],
                            'create',
                            $interview_id,
                            'recruitment',
                            ['date' => $data['interview_date'], 'time' => $data['interview_time'], 'mode' => $data['interview_mode']]
                        );
                    }

                    Yii::$app->session->setFlash('toast', 'Interview scheduled successfully!');
                }

                return $this->redirect(['recruitment/interviews']);
            } catch (\Exception $e) {
                $transaction->rollBack();
                Yii::$app->session->setFlash('toast', 'Error: ' . $e->getMessage());
                return $this->redirect(['recruitment/interviews']);
            }
        }

        // Get all interviews
        $interviews = Yii::$app->db->createCommand("
            SELECT i.*, 
                   CONCAT(a.first_name, ' ', a.last_name) as applicant_name,
                   a.email, a.phone, a.qualification,
                   v.designation, v.subjects,
                   CONCAT(su.first_name, ' ', su.last_name) as scheduled_by_name
            FROM recruitment_interviews i
            LEFT JOIN recruitment_applicants a ON i.applicant_id = a.applicant_id AND a.is_deleted = 0
            LEFT JOIN recruitment_vacancies v ON a.vacancy_id = v.vacancy_id AND v.is_deleted = 0
            LEFT JOIN system_users su ON i.scheduled_by = su.id
            WHERE i.school_id = :school_id AND i.is_deleted = 0
            ORDER BY i.interview_date DESC, i.interview_time DESC
        ")->bindValue(':school_id', $this->school_id)->queryAll();

        // Get shortlisted candidates for scheduling
        $shortlisted_candidates = Yii::$app->db->createCommand("
            SELECT a.*, v.designation, v.subjects
            FROM recruitment_applicants a
            LEFT JOIN recruitment_vacancies v ON a.vacancy_id = v.vacancy_id AND v.is_deleted = 0
            WHERE a.school_id = :school_id 
            AND a.application_status = 'Shortlisted' AND a.is_deleted = 0
            ORDER BY a.first_name ASC
        ")->bindValue(':school_id', $this->school_id)->queryAll();

        return $this->render('interviews', [
            'interviews' => $interviews,
            'shortlisted_candidates' => $shortlisted_candidates,
        ]);
    }

    public function actionDeleteinterview()
    {
        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();
            $interview_id = $data['interview_id'];

            try {
                // Get interview details before deleting
                $interview = Yii::$app->db->createCommand("
                    SELECT i.interview_date, i.interview_time, 
                           CONCAT(a.first_name, ' ', a.last_name) as applicant_name
                    FROM recruitment_interviews i
                    LEFT JOIN recruitment_applicants a ON i.applicant_id = a.applicant_id AND a.is_deleted = 0
                    WHERE i.interview_id = :id AND i.school_id = :school_id AND i.is_deleted = 0
                ")->bindValues([':id' => $interview_id, ':school_id' => $this->school_id])->queryOne();

                // Soft delete - set is_deleted = 1
                Yii::$app->db->createCommand()->update('recruitment_interviews', [
                    'is_deleted' => 1,
                    'updated_at' => date('Y-m-d H:i:s'),
                ], [
                    'interview_id' => $interview_id,
                    'school_id' => $this->school_id
                ])->execute();

                // Log activity
                if ($interview) {
                    Yii::$app->Component->Activitylog(
                        'Deleted interview for: ' . $interview['applicant_name'],
                        'delete',
                        $interview_id,
                        'recruitment',
                        ['date' => $interview['interview_date'], 'time' => $interview['interview_time']]
                    );
                }

                Yii::$app->session->setFlash('toast', 'Interview deleted successfully!');
            } catch (\Exception $e) {
                Yii::$app->session->setFlash('toast', 'Error: ' . $e->getMessage());
            }
        }

        return $this->redirect(['recruitment/interviews']);
    }
}
