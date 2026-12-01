<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use yii\web\NotFoundHttpException;
use yii\web\BadRequestHttpException;
use yii\filters\VerbFilter;
use app\components\ExaminationService;
use yii\web\UploadedFile;
use yii\helpers\FileHelper;

/**
 * ExaminationController
 *
 * Full-featured examinations module built to mirror the UX conventions of the Academic module.
 * Provides exam creation, scheduling, allocation, and result publication flows.
 */
class ExaminationController extends Controller
{
    public const MODULE_EXAMINATION = 126; // Custom module id for permissions

    public const FEATURE_DASHBOARD = 9001;
    public const FEATURE_EXAMS = 9002;
    public const FEATURE_SCHEDULING = 9003;
    public const FEATURE_RESULTS = 9004;
    public const FEATURE_CONFIGURATION = 9005;

    public $school_id;
    public $session_id;
    public $user_id;
    public $role_id;

    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete-exam' => ['post'],
                    'delete-paper' => ['post'],
                    'delete-result' => ['post'],
                    'save-exam' => ['post'],
                    'update-exam-status' => ['post'],
                    'save-paper' => ['post'],
                    'save-result' => ['post'],
                    'publish-results' => ['post'],
                    'revert-publish-results' => ['post'],
                    'save-exam-type' => ['post'],
                    'delete-exam-type' => ['post'],
                    'save-exam-pattern' => ['post'],
                    'delete-exam-pattern' => ['post'],
                    'save-grading-scheme' => ['post'],
                    'delete-grading-scheme' => ['post'],
                    'save-passing-criteria' => ['post'],
                    'delete-passing-criteria' => ['post'],
                    'seed-configuration' => ['post'],
                    'seed-run-statement' => ['post'],
                    'seed-exams' => ['post'],
                    'get-subject-group-subjects' => ['get'],
                    'results' => ['get', 'post'],
                    'evaluations' => ['post'],
                    'online-examination' => ['get', 'post'],
                    'offline-examination' => ['get', 'post'],
                    'upload-answer-sheet' => ['post'],
                    'rank' => ['get', 'post'],
                    'getexams' => ['get', 'post'],
                    'getexamclasses' => ['get', 'post'],
                ],
            ],
        ];
    }

    public function init()
    {
        parent::init();

        $component = Yii::$app->Component;
        $school = $component->School_id();
        if (is_object($school)) {
            $school = $school->school_id ?? $school->id ?? null;
        }
        $this->school_id = $school ? (int)$school : 0;

        $session = $component->ActiveSession();
        if (is_object($session)) {
            $session = $session->session_id ?? $session->id ?? null;
        }
        $this->session_id = $session ? (int)$session : 0;
        $this->user_id = Yii::$app->session->get('user_array')['id'] ?? null;
        $this->role_id = Yii::$app->session->get('user_array')['role_id'] ?? null;
    }

    public function beforeAction($action)
    {
        if (Yii::$app->session->has('user_array') === null) {
            return $this->redirect(['site/index']);
        }

        ExaminationService::ensureSchema($this->school_id);

        return parent::beforeAction($action);
    }

    protected function checkPermission($featureId, $action = 'can_view')
    {
        $permission = Yii::$app->Component->CheckPermissions(self::MODULE_EXAMINATION, $featureId)[0] ?? null;

        if (!$permission || ($permission[$action] ?? '0') === '0') {
            Yii::$app->session->setFlash('error', 'You do not have permission for this action');
            return false;
        }

        return $permission;
    }

    public function getViewPath()
    {
        return Yii::getAlias('@app/views/examination');
    }

    public function actionDashboard()
    {
        if (!$this->checkPermission(self::FEATURE_DASHBOARD)) {
            return $this->redirect(['site/index']);
        }

        $stats = ExaminationService::getDashboardStats($this->school_id, $this->session_id);
        $upcomingExams = ExaminationService::getUpcomingExams($this->school_id, $this->session_id, 3);
        $recentResults = ExaminationService::getRecentResults($this->school_id, $this->session_id, 5);

        // Get top performers for each exam
        $examPerformers = [];
        foreach ($upcomingExams as $exam) {
            if (!empty($exam['id'])) {
                $examPerformers[$exam['id']] = ExaminationService::getTopPerformersByExam(
                    $this->school_id,
                    $this->session_id,
                    (int)$exam['id'],
                    5
                );
            }
        }
        return $this->render('dashboard', [
            'stats' => $stats,
            'upcomingExams' => $upcomingExams,
            'recentResults' => $recentResults,
            'examPerformers' => $examPerformers,
        ]);
    }

    public function actionExams()
    {
        if (!$this->checkPermission(self::FEATURE_EXAMS)) {
            return $this->redirect(['examination/dashboard']);
        }

        $request = Yii::$app->request;
        $filters = [
            'status' => $request->get('status'),
            'class_id' => $request->get('class_id'),
            'keyword' => trim((string)$request->get('keyword', '')),
        ];

        $pageSizeOptions = [6, 12, 18, 24, 36];
        $defaultPageSize = 12;

        $exams = ExaminationService::getExams($this->school_id, $this->session_id);
        $classes = ExaminationService::getClasses($this->school_id);
        $subjects = ExaminationService::getSubjects($this->school_id);
        $teachers = ExaminationService::getTeachers($this->school_id);

        return $this->render('exams', [
            'exams' => $exams,
            'classes' => $classes,
            'subjects' => $subjects,
            'teachers' => $teachers,
            'subjectGroups' => ExaminationService::getSubjectGroups($this->school_id, $this->session_id),
            'filters' => $filters,
            'pageSizeOptions' => $pageSizeOptions,
            'defaultPageSize' => $defaultPageSize,
        ]);
    }

    public function actionResults()
    {
        if (!$this->checkPermission(self::FEATURE_RESULTS)) {
            return $this->redirect(['examination/dashboard']);
        }

        $exams = ExaminationService::getExams($this->school_id, $this->session_id);
        $classes = ExaminationService::getClasses($this->school_id);

        return $this->render('results', [
            'exams' => $exams,
            'classes' => $classes,
        ]);
    }

    public function actionEvaluations()
    {
        if (!$this->checkPermission(self::FEATURE_RESULTS)) {
            return $this->redirect(['examination/dashboard']);
        }

        $request = Yii::$app->request;
        if (!$request->isPost) {
            return $this->redirect(['examination/dashboard']);
        }
        $examId = (int)($request->post('exam_id', $request->get('exam_id', 0)));
        if ($examId <= 0) {
            Yii::$app->session->setFlash('error', 'Exam id is required for evaluations.');
            return $this->redirect(['examination/exams']);
        }

        $exam = ExaminationService::getExamById($this->school_id, $this->session_id, $examId);
        if (!$exam) {
            throw new NotFoundHttpException('Exam not found');
        }

        // Provide minimal lists for selects where useful
        $teachers = ExaminationService::getTeachers($this->school_id);

        return $this->render('evaluations', [
            'exam' => $exam,
            'teachers' => $teachers,
        ]);
    }

    public function actionConfiguration()
    {
        if (!$this->checkPermission(self::FEATURE_CONFIGURATION)) {
            return $this->redirect(['examination/dashboard']);
        }

        $configuration = ExaminationService::getExamConfiguration($this->school_id, $this->session_id);
        $classes = ExaminationService::getClasses($this->school_id);
        $subjects = ExaminationService::getSubjects($this->school_id);

        return $this->render('configuration', [
            'configuration' => $configuration,
            'classes' => $classes,
            'subjects' => $subjects,
            'examTypes' => ExaminationService::getExamTypes($this->school_id),
            'seedScripts' => ExaminationService::getSeedConfigurationScripts($this->school_id, $this->session_id, $this->user_id),
            'schoolId' => $this->school_id,
            'sessionId' => $this->session_id,
            'currentUserId' => $this->user_id,
        ]);
    }

    public function actionOnlineExamination()
    {
        if (!$this->checkPermission(self::FEATURE_EXAMS)) {
            return $this->redirect(['examination/dashboard']);
        }

        $exams = ExaminationService::getExams($this->school_id, $this->session_id);

        return $this->render('online-examination', [
            'exams' => $exams,
        ]);
    }

    public function actionOfflineExamination()
    {
        if (!$this->checkPermission(self::FEATURE_EXAMS)) {
            return $this->redirect(['examination/dashboard']);
        }

        $exams = ExaminationService::getExams($this->school_id, $this->session_id);
        $configuration = ExaminationService::getExamConfiguration($this->school_id, $this->session_id);

        return $this->render('offline-examination', [
            'exams' => $exams,
            'configuration' => $configuration,
        ]);
    }

    public function actionUploadAnswerSheet()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!$this->checkPermission(self::FEATURE_RESULTS, 'can_add')) {
            return ['success' => false, 'message' => 'Permission denied'];
        }

        $examId = (int)Yii::$app->request->post('exam_id', 0);
        $paperId = (int)Yii::$app->request->post('exam_paper_id', 0);
        $studentId = (string)Yii::$app->request->post('student_id', '');

        if ($examId <= 0 || $paperId <= 0 || $studentId === '') {
            return ['success' => false, 'message' => 'Exam, paper and student are required'];
        }

        $files = UploadedFile::getInstancesByName('answer_sheet');
        if (empty($files)) {
            $file = UploadedFile::getInstanceByName('answer_sheet');
            $files = $file ? [$file] : [];
        }
        if (empty($files)) {
            return ['success' => false, 'message' => 'No file uploaded'];
        }

        $allowedExtensions = ['pdf', 'jpg', 'jpeg', 'png'];
        $maxFileSize = 15 * 1024 * 1024;
        $saved = [];

        $targetDir = Yii::getAlias('@webroot/uploads/examination/answers/' . $paperId . '/' . $studentId);
        FileHelper::createDirectory($targetDir);

        foreach ($files as $file) {
            $ext = strtolower($file->getExtension());
            if (!in_array($ext, $allowedExtensions, true)) {
                return ['success' => false, 'message' => 'Only PDF/JPG/PNG allowed'];
            }
            if ($file->size > $maxFileSize) {
                return ['success' => false, 'message' => 'File too large (max 15MB)'];
            }
            $filename = uniqid('answer_', true) . '.' . $ext;
            $destination = $targetDir . DIRECTORY_SEPARATOR . $filename;
            if (!$file->saveAs($destination, false)) {
                return ['success' => false, 'message' => 'Failed to save file'];
            }
            $relative = 'uploads/examination/answers/' . $paperId . '/' . $studentId . '/' . $filename;
            $saved[] = [
                'name' => $file->baseName . '.' . $ext,
                'path' => $relative,
                'size' => $file->size,
                'uploaded_at' => date('c'),
            ];
        }

        return ['success' => true, 'message' => 'Answer sheet uploaded', 'files' => $saved];
    }

    public function actionGetExam($id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $exam = ExaminationService::getExamById($this->school_id, $this->session_id, $id);
        if (!$exam) {
            throw new NotFoundHttpException('Exam not found');
        }

        return ['success' => true, 'data' => $exam];
    }

    public function actionSaveExam()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $permissions = $this->checkPermission(self::FEATURE_EXAMS, 'can_add');
        if (!$permissions) {
            return ['success' => false, 'message' => 'Permission denied'];
        }

        $data = Yii::$app->request->post();

        try {
            $exam = ExaminationService::saveExam(
                $this->school_id,
                $this->session_id,
                $this->user_id,
                $data
            );

            return [
                'success' => true,
                'message' => 'Exam saved successfully',
                'data' => $exam,
            ];
        } catch (\Throwable $e) {
            Yii::error('Failed to save exam: ' . $e->getMessage(), __METHOD__);
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    public function actionUpdateExamStatus()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $permissions = $this->checkPermission(self::FEATURE_EXAMS, 'can_edit');
        if (!$permissions) {
            return ['success' => false, 'message' => 'Permission denied'];
        }

        $examId = (int)Yii::$app->request->post('exam_id', 0);
        $status = trim((string)Yii::$app->request->post('status', ''));

        if ($examId <= 0) {
            return ['success' => false, 'message' => 'Exam id is required'];
        }

        $allowed = ['draft', 'scheduled', 'ongoing', 'completed', 'evaluations', 'archived'];
        if (!in_array($status, $allowed, true)) {
            return ['success' => false, 'message' => 'Invalid status'];
        }

        try {
            $updated = ExaminationService::updateExamStatus($this->school_id, $this->session_id, $examId, $status, (int)$this->user_id);
            return ['success' => true, 'message' => 'Exam status updated', 'data' => ['exam_id' => $examId, 'status' => $status, 'updated' => $updated]];
        } catch (\Throwable $e) {
            Yii::error('Failed to update exam status: ' . $e->getMessage(), __METHOD__);
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    public function actionDeleteExam()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $permissions = $this->checkPermission(self::FEATURE_EXAMS, 'can_delete');
        if (!$permissions) {
            return ['success' => false, 'message' => 'Permission denied'];
        }

        $examId = Yii::$app->request->post('exam_id');
        if (!$examId) {
            throw new BadRequestHttpException('Exam id is required');
        }

        try {
            ExaminationService::deleteExam($this->school_id, $this->session_id, $examId);
            return ['success' => true, 'message' => 'Exam deleted successfully'];
        } catch (\Throwable $e) {
            Yii::error('Failed to delete exam: ' . $e->getMessage(), __METHOD__);
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    public function actionSavePaper()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!$this->checkPermission(self::FEATURE_SCHEDULING, 'can_add')) {
            return ['success' => false, 'message' => 'Permission denied'];
        }

        $request = Yii::$app->request;
        $data = $request->post();

        $examId = (int)($data['exam_id'] ?? 0);
        $paperId = isset($data['paper_id']) && $data['paper_id'] !== '' ? (int)$data['paper_id'] : null;

        if ($examId <= 0) {
            return ['success' => false, 'message' => 'Exam id is required'];
        }

        $existingJson = $data['existing_attachments'] ?? '[]';
        $existingAttachments = json_decode($existingJson, true);
        if (!is_array($existingAttachments)) {
            $existingAttachments = [];
        }
        $existingAttachments = $this->sanitizeAttachmentsPayload($existingAttachments);

        $uploadedFiles = [];
        foreach (['attachments', 'attachments[]'] as $fieldName) {
            $files = UploadedFile::getInstancesByName($fieldName);
            if (!empty($files)) {
                $uploadedFiles = $files;
                break;
            }
        }

        if (count($existingAttachments) + count($uploadedFiles) > 3) {
            return ['success' => false, 'message' => 'You can upload a maximum of 3 files per exam paper.'];
        }

        $isNewPaper = $paperId === null;
        if ($isNewPaper) {
            $initialPayload = $data;
            $initialPayload['paper_id'] = null;
            $initialPayload['attachments'] = [];

            $createdPaper = ExaminationService::saveExamPaper(
                $this->school_id,
                $this->session_id,
                $this->user_id,
                $initialPayload
            );

            $paperId = isset($createdPaper['id']) ? (int)$createdPaper['id'] : null;
            if (!$paperId) {
                return ['success' => false, 'message' => 'Unable to create exam paper'];
            }
            $data['paper_id'] = $paperId;
        } else {
            $data['paper_id'] = $paperId;
        }

        $data['section_id'] = isset($data['section_id']) && $data['section_id'] !== '' ? (int)$data['section_id'] : null;
        $data['subject_group_id'] = isset($data['subject_group_id']) && $data['subject_group_id'] !== '' ? (int)$data['subject_group_id'] : null;
        $data['invigilators'] = array_values(array_filter(array_map('intval', (array)($data['invigilators'] ?? []))));

        try {
            $finalAttachments = $this->rebuildPaperAttachments($paperId, $existingAttachments, $uploadedFiles);
        } catch (\Throwable $e) {
            Yii::error('Failed to rebuild attachments: ' . $e->getMessage(), __METHOD__);
            return ['success' => false, 'message' => 'Unable to process attachments: ' . $e->getMessage()];
        }

        $data['attachments'] = $finalAttachments;

        try {
            $paper = ExaminationService::saveExamPaper(
                $this->school_id,
                $this->session_id,
                $this->user_id,
                $data
            );

            if ($paper && isset($paper['id'])) {
                $paper = ExaminationService::getExamPaperById((int)$paper['id']) ?? $paper;
            }

            if (isset($paper['attachments'])) {
                $paper['attachments'] = $this->formatAttachmentsForResponse($paper['attachments']);
            } else {
                $paper['attachments'] = $this->formatAttachmentsForResponse($finalAttachments);
            }

            return [
                'success' => true,
                'message' => 'Exam paper saved successfully',
                'data' => $paper,
            ];
        } catch (\Throwable $e) {
            Yii::error('Failed to save exam paper: ' . $e->getMessage(), __METHOD__);
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    public function actionSchedulePaper($exam_id = null, $paper_id = null)
    {
        $request = Yii::$app->request;

        if ($exam_id === null) {
            $postedExamId = $request->post('exam_id', null);
            if ($postedExamId !== null && $postedExamId !== '') {
                $exam_id = (int)$postedExamId;
            }
        }

        if ($paper_id === null) {
            $postedPaperId = $request->post('paper_id', null);
            if ($postedPaperId !== null && $postedPaperId !== '') {
                $paper_id = (int)$postedPaperId;
            }
        }

        $permission = $this->checkPermission(self::FEATURE_SCHEDULING);
        if (!$permission) {
            return $this->redirect(['examination/exams']);
        }

        $exam = null;
        $paper = null;

        if ($paper_id !== null) {
            $paper = ExaminationService::getExamPaperById((int)$paper_id);
            if (!$paper || (int)$paper['school_id'] !== (int)$this->school_id || (int)$paper['session_id'] !== (int)$this->session_id) {
                throw new NotFoundHttpException('Exam paper not found');
            }
            $exam_id = $paper['exam_id'];
        }

        if ($exam_id !== null) {
            $exam = ExaminationService::getExamById($this->school_id, $this->session_id, (int)$exam_id);
            if (!$exam) {
                throw new NotFoundHttpException('Exam not found');
            }
        }

        $classes = ExaminationService::getClasses($this->school_id);
        $subjects = ExaminationService::getSubjects($this->school_id);
        $teachers = ExaminationService::getTeachers($this->school_id);
        $subjectGroups = ExaminationService::getSubjectGroups($this->school_id, $this->session_id);
        $sections = [];

        if ($paper && !empty($paper['class_id'])) {
            $sections = ExaminationService::getSections((int)$paper['class_id'], $this->school_id);
        }

        $examSummaries = array_map(static function ($examRow) {
            return [
                'id' => $examRow['id'],
                'name' => $examRow['name'],
                'status' => $examRow['status'],
                'start_date' => $examRow['start_date'] ?? null,
                'end_date' => $examRow['end_date'] ?? null,
                'total_papers' => $examRow['total_papers'] ?? 0,
            ];
        }, ExaminationService::getExams($this->school_id, $this->session_id));

        return $this->render('schedule-paper', [
            'exam' => $exam,
            'paper' => $paper,
            'classes' => $classes,
            'subjects' => $subjects,
            'teachers' => $teachers,
            'subjectGroups' => $subjectGroups,
            'sections' => $sections,
            'examSummaries' => $examSummaries,
        ]);
    }

    public function actionExamDetail($id = null)
    {
        if (!$this->checkPermission(self::FEATURE_EXAMS)) {
            return $this->redirect(['examination/dashboard']);
        }

        if ($id === null) {
            $postedExamId = Yii::$app->request->post('exam_id', null);
            if ($postedExamId !== null && $postedExamId !== '') {
                $id = (int)$postedExamId;
            }
        }

        if ($id === null) {
            throw new BadRequestHttpException('Exam id is required');
        }

        $examId = (int)$id;
        $exam = ExaminationService::getExamById($this->school_id, $this->session_id, $examId);
        // echo json_encode($exam);
        // exit;
        if (!$exam) {
            throw new NotFoundHttpException('Exam not found');
        }

        $papers = $exam['papers'] ?? [];

        usort($papers, static function ($a, $b) {
            $dateA = strtotime($a['exam_date'] ?? '') ?: 0;
            $dateB = strtotime($b['exam_date'] ?? '') ?: 0;
            if ($dateA === $dateB) {
                return strcmp((string)($a['subject_name'] ?? ''), (string)($b['subject_name'] ?? ''));
            }
            return $dateA <=> $dateB;
        });

        return $this->render('exam-detail', [
            'exam' => $exam,
            'papers' => $papers,
        ]);
    }

    public function actionGetSections($class_id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $sections = ExaminationService::getSections((int)$class_id, $this->school_id);

        return [
            'success' => true,
            'data' => $sections,
        ];
    }

    public function actionGetStudents($class_id, $section_id = null)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $students = ExaminationService::getStudentsForClass((int)$class_id, $section_id ? (int)$section_id : null, $this->school_id);

        return [
            'success' => true,
            'data' => $students,
        ];
    }

    public function actionGetSubjectGroupSubjects($group_id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $groupId = (int)$group_id;
        if ($groupId <= 0) {
            return ['success' => false, 'message' => 'Invalid subject group id'];
        }

        try {
            $subjects = ExaminationService::getSubjectGroupSubjects($this->school_id, $groupId);
            return [
                'success' => true,
                'data' => $subjects,
            ];
        } catch (\Throwable $e) {
            Yii::error('Failed to load subject group subjects: ' . $e->getMessage(), __METHOD__);

            return [
                'success' => false,
                'message' => 'Unable to load subjects for the selected group.',
            ];
        }
    }

    public function actionDeletePaper()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $permissions = $this->checkPermission(self::FEATURE_SCHEDULING, 'can_delete');
        if (!$permissions) {
            return ['success' => false, 'message' => 'Permission denied'];
        }

        $paperId = Yii::$app->request->post('paper_id');
        if (!$paperId) {
            throw new BadRequestHttpException('Exam paper id is required');
        }

        try {
            ExaminationService::deleteExamPaper($this->school_id, $this->session_id, $paperId);
            return ['success' => true, 'message' => 'Exam paper deleted successfully'];
        } catch (\Throwable $e) {
            Yii::error('Failed to delete exam paper: ' . $e->getMessage(), __METHOD__);
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    public function actionGetResults($exam_id = null)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $request = Yii::$app->request;
        $examId = $exam_id ?: ($request->get('exam_id') ? (int)$request->get('exam_id') : null);
        $paperId = $request->get('paper_id') ? (int)$request->get('paper_id') : null;
        $classId = $request->get('class_id') ? (int)$request->get('class_id') : null;
        $sectionId = $request->get('section_id') ? (int)$request->get('section_id') : null;
        $minPercentage = $request->get('min_percentage') !== null && $request->get('min_percentage') !== '' ? (float)$request->get('min_percentage') : null;
        $maxPercentage = $request->get('max_percentage') !== null && $request->get('max_percentage') !== '' ? (float)$request->get('max_percentage') : null;

        $results = ExaminationService::getExamResults(
            $this->school_id,
            $this->session_id,
            $examId,
            $paperId,
            $classId,
            $sectionId,
            $minPercentage,
            $maxPercentage
        );

        $positionHolders = ExaminationService::getPositionHolders(
            $this->school_id,
            $this->session_id,
            $examId,
            $paperId,
            $classId,
            $sectionId,
            10
        );

        return [
            'success' => true,
            'data' => $results,
            'positionHolders' => $positionHolders,
        ];
    }

    public function actionSaveResult()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $permissions = $this->checkPermission(self::FEATURE_RESULTS, 'can_add');
        if (!$permissions) {
            return ['success' => false, 'message' => 'Permission denied'];
        }

        $data = Yii::$app->request->post();

        try {
            $result = ExaminationService::saveExamResult(
                $this->school_id,
                $this->session_id,
                $this->user_id,
                $data
            );

            return [
                'success' => true,
                'message' => 'Result saved successfully',
                'data' => $result,
            ];
        } catch (\Throwable $e) {
            Yii::error('Failed to save result: ' . $e->getMessage(), __METHOD__);
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    public function actionDeleteResult()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $permissions = $this->checkPermission(self::FEATURE_RESULTS, 'can_delete');
        if (!$permissions) {
            return ['success' => false, 'message' => 'Permission denied'];
        }

        $resultId = Yii::$app->request->post('result_id');
        if (!$resultId) {
            throw new BadRequestHttpException('Result id is required');
        }

        try {
            ExaminationService::deleteExamResult($this->school_id, $this->session_id, $resultId);
            return ['success' => true, 'message' => 'Result deleted successfully'];
        } catch (\Throwable $e) {
            Yii::error('Failed to delete result: ' . $e->getMessage(), __METHOD__);
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    public function actionPublishResults()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $permissions = $this->checkPermission(self::FEATURE_RESULTS, 'can_edit');
        if (!$permissions) {
            return ['success' => false, 'message' => 'Permission denied'];
        }

        $examId = Yii::$app->request->post('exam_id');
        if (!$examId) {
            throw new BadRequestHttpException('Exam id is required');
        }

        try {
            ExaminationService::publishExamResults($this->school_id, $this->session_id, $examId, $this->user_id);
            return ['success' => true, 'message' => 'Results published successfully'];
        } catch (\Throwable $e) {
            Yii::error('Failed to publish results: ' . $e->getMessage(), __METHOD__);
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    public function actionRevertPublishResults()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $permissions = $this->checkPermission(self::FEATURE_RESULTS, 'can_edit');
        if (!$permissions) {
            return ['success' => false, 'message' => 'Permission denied'];
        }

        $examId = Yii::$app->request->post('exam_id');
        if (!$examId) {
            throw new BadRequestHttpException('Exam id is required');
        }

        try {
            ExaminationService::revertExamResults($this->school_id, $this->session_id, $examId, $this->user_id);
            return ['success' => true, 'message' => 'Results reverted successfully'];
        } catch (\Throwable $e) {
            Yii::error('Failed to revert published results: ' . $e->getMessage(), __METHOD__);
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    public function actionSaveExamType()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $data = Yii::$app->request->post();
        $isUpdate = !empty($data['id']);
        $requiredPermission = $isUpdate ? 'can_edit' : 'can_add';

        $permissions = $this->checkPermission(self::FEATURE_CONFIGURATION, $requiredPermission);
        if (!$permissions) {
            return ['success' => false, 'message' => 'Permission denied'];
        }

        try {
            $type = ExaminationService::saveExamType(
                $this->school_id,
                $this->user_id,
                $data
            );

            return ['success' => true, 'message' => 'Exam type saved successfully', 'data' => $type];
        } catch (\Throwable $e) {
            Yii::error('Failed to save exam type: ' . $e->getMessage(), __METHOD__);
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    public function actionDeleteExamType()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $permissions = $this->checkPermission(self::FEATURE_CONFIGURATION, 'can_delete');
        if (!$permissions) {
            return ['success' => false, 'message' => 'Permission denied'];
        }

        $typeId = (int)Yii::$app->request->post('id');
        if (!$typeId) {
            throw new BadRequestHttpException('Exam type id is required');
        }

        try {
            ExaminationService::deleteExamType($this->school_id, $typeId);
            return ['success' => true, 'message' => 'Exam type deleted successfully'];
        } catch (\Throwable $e) {
            Yii::error('Failed to delete exam type: ' . $e->getMessage(), __METHOD__);
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    public function actionSaveExamPattern()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $data = Yii::$app->request->post();
        $isUpdate = !empty($data['id']);
        $requiredPermission = $isUpdate ? 'can_edit' : 'can_add';

        $permissions = $this->checkPermission(self::FEATURE_CONFIGURATION, $requiredPermission);
        if (!$permissions) {
            return ['success' => false, 'message' => 'Permission denied'];
        }

        try {
            $pattern = ExaminationService::saveExamPattern(
                $this->school_id,
                $this->user_id,
                $data
            );

            return ['success' => true, 'message' => 'Exam pattern saved successfully', 'data' => $pattern];
        } catch (\Throwable $e) {
            Yii::error('Failed to save exam pattern: ' . $e->getMessage(), __METHOD__);
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    public function actionDeleteExamPattern()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $permissions = $this->checkPermission(self::FEATURE_CONFIGURATION, 'can_delete');
        if (!$permissions) {
            return ['success' => false, 'message' => 'Permission denied'];
        }

        $patternId = (int)Yii::$app->request->post('id');
        if (!$patternId) {
            throw new BadRequestHttpException('Exam pattern id is required');
        }

        try {
            ExaminationService::deleteExamPattern($this->school_id, $patternId);
            return ['success' => true, 'message' => 'Exam pattern deleted successfully'];
        } catch (\Throwable $e) {
            Yii::error('Failed to delete exam pattern: ' . $e->getMessage(), __METHOD__);
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    public function actionSaveGradingScheme()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $data = Yii::$app->request->post();
        $isUpdate = !empty($data['id']);
        $requiredPermission = $isUpdate ? 'can_edit' : 'can_add';

        $permissions = $this->checkPermission(self::FEATURE_CONFIGURATION, $requiredPermission);
        if (!$permissions) {
            return ['success' => false, 'message' => 'Permission denied'];
        }

        try {
            $scheme = ExaminationService::saveGradingScheme(
                $this->school_id,
                $this->user_id,
                $data
            );

            return ['success' => true, 'message' => 'Grading scheme saved successfully', 'data' => $scheme];
        } catch (\Throwable $e) {
            Yii::error('Failed to save grading scheme: ' . $e->getMessage(), __METHOD__);
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    public function actionDeleteGradingScheme()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $permissions = $this->checkPermission(self::FEATURE_CONFIGURATION, 'can_delete');
        if (!$permissions) {
            return ['success' => false, 'message' => 'Permission denied'];
        }

        $schemeId = (int)Yii::$app->request->post('id');
        if (!$schemeId) {
            throw new BadRequestHttpException('Grading scheme id is required');
        }

        try {
            ExaminationService::deleteGradingScheme($this->school_id, $schemeId);
            return ['success' => true, 'message' => 'Grading scheme deleted successfully'];
        } catch (\Throwable $e) {
            Yii::error('Failed to delete grading scheme: ' . $e->getMessage(), __METHOD__);
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    public function actionSavePassingCriteria()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $data = Yii::$app->request->post();
        $isUpdate = !empty($data['id']);
        $requiredPermission = $isUpdate ? 'can_edit' : 'can_add';

        $permissions = $this->checkPermission(self::FEATURE_CONFIGURATION, $requiredPermission);
        if (!$permissions) {
            return ['success' => false, 'message' => 'Permission denied'];
        }

        try {
            $criteria = ExaminationService::savePassingCriteria(
                $this->school_id,
                $this->user_id,
                $data
            );

            return ['success' => true, 'message' => 'Passing criteria saved successfully', 'data' => $criteria];
        } catch (\Throwable $e) {
            Yii::error('Failed to save passing criteria: ' . $e->getMessage(), __METHOD__);
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    public function actionDeletePassingCriteria()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $permissions = $this->checkPermission(self::FEATURE_CONFIGURATION, 'can_delete');
        if (!$permissions) {
            return ['success' => false, 'message' => 'Permission denied'];
        }

        $criteriaId = (int)Yii::$app->request->post('id');
        if (!$criteriaId) {
            throw new BadRequestHttpException('Passing criteria id is required');
        }

        try {
            ExaminationService::deletePassingCriteria($this->school_id, $criteriaId);
            return ['success' => true, 'message' => 'Passing criteria deleted successfully'];
        } catch (\Throwable $e) {
            Yii::error('Failed to delete passing criteria: ' . $e->getMessage(), __METHOD__);
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    public function actionSeedConfiguration()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $permissions = $this->checkPermission(self::FEATURE_CONFIGURATION, 'can_add');
        if (!$permissions) {
            return ['success' => false, 'message' => 'Permission denied'];
        }

        $seedKey = Yii::$app->request->post('seed_key');
        if (!$seedKey) {
            return ['success' => false, 'message' => 'Seed key is required'];
        }

        $scripts = ExaminationService::getSeedConfigurationScripts($this->school_id, $this->session_id, $this->user_id);
        if (!isset($scripts[$seedKey])) {
            return ['success' => false, 'message' => 'Invalid seed key'];
        }

        if (empty($scripts[$seedKey]['statements'])) {
            return ['success' => false, 'message' => 'This seed cannot be executed in the current context'];
        }

        $db = Yii::$app->db;
        $transaction = $db->beginTransaction();

        try {
            $affectedRows = 0;
            foreach ($scripts[$seedKey]['statements'] as $statement) {
                $sql = $statement['sql'] ?? null;
                if (!$sql) {
                    continue;
                }
                $params = $statement['params'] ?? [];
                $affectedRows += $db->createCommand($sql, $params)->execute();
            }

            $transaction->commit();

            return [
                'success' => true,
                'message' => $scripts[$seedKey]['label'] . ' applied successfully',
                'rowsAffected' => $affectedRows,
            ];
        } catch (\Throwable $e) {
            $transaction->rollBack();
            Yii::error('Failed to seed configuration: ' . $e->getMessage(), __METHOD__);

            return [
                'success' => false,
                'message' => 'Failed to seed configuration: ' . $e->getMessage(),
            ];
        }
    }

    public function actionSeedRunStatement()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $permissions = $this->checkPermission(self::FEATURE_CONFIGURATION, 'can_add');
        if (!$permissions) {
            return ['success' => false, 'message' => 'Permission denied'];
        }

        $seedKey = Yii::$app->request->post('seed_key', null);
        $statementIndexPost = Yii::$app->request->post('statement_index');

        if ($seedKey === null || $seedKey === '') {
            return ['success' => false, 'message' => 'Seed key is required'];
        }

        if (empty($statementIndexPost) || !is_numeric($statementIndexPost)) {
            return ['success' => false, 'message' => 'Statement index is required'];
        }

        $statementIndex = (int)Yii::$app->request->post('statement_index');

        $scripts = ExaminationService::getSeedConfigurationScripts($this->school_id, $this->session_id, $this->user_id);
        if (!isset($scripts[$seedKey])) {
            return ['success' => false, 'message' => 'Invalid seed key'];
        }

        $script = $scripts[$seedKey];
        $statements = $script['statements'] ?? [];

        if (empty($statements)) {
            return ['success' => false, 'message' => 'This seed cannot be executed in the current context'];
        }

        if (!isset($statements[$statementIndex])) {
            return ['success' => false, 'message' => 'Invalid statement index'];
        }

        if (empty($script['canRun'])) {
            return ['success' => false, 'message' => 'Prerequisites missing. Configure required data before running this seed.'];
        }

        $statement = $statements[$statementIndex];
        $sql = $statement['sql'] ?? null;

        if (!$sql) {
            return ['success' => false, 'message' => 'No SQL found for this statement'];
        }

        $db = Yii::$app->db;

        try {
            $rows = $db->createCommand($sql, $statement['params'] ?? [])->execute();

            return [
                'success' => true,
                'message' => ($script['label'] ?? 'Seed') . ' statement ' . ($statementIndex + 1) . ' executed successfully',
                'rowsAffected' => $rows,
            ];
        } catch (\Throwable $e) {
            Yii::error('Failed to execute seed statement: ' . $e->getMessage(), __METHOD__);

            return [
                'success' => false,
                'message' => 'Failed to run statement: ' . $e->getMessage(),
            ];
        }
    }

    public function actionSeedRunSql()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $permissions = $this->checkPermission(self::FEATURE_CONFIGURATION, 'can_add');
        if (!$permissions) {
            return ['success' => false, 'message' => 'Permission denied'];
        }

        $sql = trim((string)Yii::$app->request->post('sql', ''));
        if ($sql === '') {
            return ['success' => false, 'message' => 'SQL is required'];
        }

        $firstKeyword = strtolower(strtok($sql, " \t\n\r"));
        if (!in_array($firstKeyword, ['insert', 'update', 'replace'], true)) {
            return ['success' => false, 'message' => 'Only INSERT-like statements are allowed'];
        }

        $db = Yii::$app->db;

        try {
            $rows = $db->createCommand($sql)->execute();

            return [
                'success' => true,
                'message' => 'Statement executed successfully',
                'rowsAffected' => $rows,
            ];
        } catch (\Throwable $e) {
            Yii::error('Failed to execute seed SQL: ' . $e->getMessage(), __METHOD__);

            return [
                'success' => false,
                'message' => 'Failed to execute SQL: ' . $e->getMessage(),
            ];
        }
    }

    public function actionSeedExams()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $permissions = $this->checkPermission(self::FEATURE_EXAMS, 'can_add');
        if (!$permissions) {
            return ['success' => false, 'message' => 'Permission denied'];
        }

        try {
            $result = ExaminationService::seedSampleExams(
                $this->school_id,
                $this->session_id,
                $this->user_id ? (int)$this->user_id : 0
            );

            return [
                'success' => true,
                'message' => $result['message'] ?? 'Sample examinations added successfully.',
                'data' => [
                    'exams' => $result['exams'] ?? [],
                    'created' => $result['created'] ?? 0,
                ],
            ];
        } catch (\Throwable $e) {
            Yii::error('Failed to seed sample exams: ' . $e->getMessage(), __METHOD__);

            return [
                'success' => false,
                'message' => 'Failed to seed exams: ' . $e->getMessage(),
            ];
        }
    }

    private function sanitizeAttachmentsPayload(array $attachments): array
    {
        $sanitized = [];

        foreach ($attachments as $attachment) {
            if (!is_array($attachment) || empty($attachment['path'])) {
                continue;
            }

            $sanitized[] = [
                'name' => (string)($attachment['name'] ?? basename((string)$attachment['path'])),
                'path' => ltrim((string)$attachment['path'], '/'),
                'size' => isset($attachment['size']) ? (int)$attachment['size'] : null,
                'uploaded_at' => $attachment['uploaded_at'] ?? null,
            ];
        }

        return $sanitized;
    }

    private function cleanupUploadedAttachments(array $attachments): void
    {
        if (empty($attachments)) {
            return;
        }

        $webRoot = Yii::getAlias('@webroot');
        foreach ($attachments as $attachment) {
            if (empty($attachment['path'])) {
                continue;
            }
            $absolutePath = $webRoot . DIRECTORY_SEPARATOR . ltrim(str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $attachment['path']), DIRECTORY_SEPARATOR);
            if (is_file($absolutePath)) {
                @unlink($absolutePath);
            }
        }
    }

    private function rebuildPaperAttachments(int $paperId, array $existingAttachments, array $uploadedFiles): array
    {
        $targetDir = Yii::getAlias('@webroot/uploads/examination/papers/' . $paperId);
        $finalAttachments = [];
        $tempCopies = [];

        // Copy retained attachments to temporary files so we can safely rebuild the folder
        foreach ($existingAttachments as $attachment) {
            $absolutePath = $this->resolveAttachmentAbsolutePath($attachment['path'] ?? '');
            if (!$absolutePath || !is_file($absolutePath)) {
                continue;
            }

            $tempPath = tempnam(sys_get_temp_dir(), 'paper_att_');
            if (!$tempPath || !copy($absolutePath, $tempPath)) {
                if ($tempPath) {
                    @unlink($tempPath);
                }
                continue;
            }

            $tempCopies[] = [
                'temp' => $tempPath,
                'name' => (string)($attachment['name'] ?? basename($absolutePath)),
                'uploaded_at' => $attachment['uploaded_at'] ?? date('c'),
                'extension' => pathinfo($absolutePath, PATHINFO_EXTENSION),
            ];
        }

        if (is_dir($targetDir)) {
            FileHelper::removeDirectory($targetDir);
        }
        FileHelper::createDirectory($targetDir);

        try {
            // Restore retained attachments
            foreach ($tempCopies as $copy) {
                $extension = $copy['extension'] ? '.' . strtolower($copy['extension']) : '';
                $filename = uniqid('paper_' . $paperId . '_', true) . $extension;
                $destination = $targetDir . DIRECTORY_SEPARATOR . $filename;

                if (!rename($copy['temp'], $destination)) {
                    if (!copy($copy['temp'], $destination)) {
                        continue;
                    }
                    @unlink($copy['temp']);
                }

                $finalAttachments[] = [
                    'name' => $copy['name'],
                    'path' => 'uploads/examination/papers/' . $paperId . '/' . $filename,
                    'size' => filesize($destination) ?: null,
                    'uploaded_at' => $copy['uploaded_at'],
                ];
            }
        } finally {
            // Ensure any leftover temp files are removed
            foreach ($tempCopies as $copy) {
                if (!empty($copy['temp']) && is_file($copy['temp'])) {
                    @unlink($copy['temp']);
                }
            }
        }

        // Save new uploads inside the rebuilt directory
        foreach ($uploadedFiles as $file) {
            if (!$file instanceof UploadedFile) {
                continue;
            }

            $extension = strtolower($file->getExtension());
            $allowedExtensions = ['pdf', 'doc', 'docx'];
            if (!in_array($extension, $allowedExtensions, true)) {
                throw new BadRequestHttpException('Only PDF and Word documents are allowed (PDF, DOC, DOCX).');
            }

            $maxFileSize = 8 * 1024 * 1024;
            if ($file->size > $maxFileSize) {
                throw new BadRequestHttpException('Each file must be 8MB or smaller.');
            }

            $filename = uniqid('paper_' . $paperId . '_', true) . '.' . $extension;
            $destination = $targetDir . DIRECTORY_SEPARATOR . $filename;

            if (!$file->saveAs($destination, false)) {
                throw new \RuntimeException('Unable to upload file. Please try again.');
            }

            $finalAttachments[] = [
                'name' => $file->baseName . '.' . $extension,
                'path' => 'uploads/examination/papers/' . $paperId . '/' . $filename,
                'size' => $file->size,
                'uploaded_at' => date('c'),
            ];
        }

        return $finalAttachments;
    }

    private function resolveAttachmentAbsolutePath(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        $normalized = ltrim(str_replace(['\\'], '/', $path), '/');
        if ($normalized === '') {
            return null;
        }

        return Yii::getAlias('@webroot') . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $normalized);
    }

    private function formatAttachmentsForResponse(array $attachments): array
    {
        if (empty($attachments)) {
            return [];
        }

        $webRoot = Yii::getAlias('@webroot');
        $baseUrl = rtrim(Yii::$app->request->hostInfo . Yii::$app->request->baseUrl, '/');

        $normalized = [];
        foreach ($attachments as $attachment) {
            $relative = isset($attachment['path']) ? ltrim((string)$attachment['path'], '/') : '';
            if ($relative === '') {
                continue;
            }

            $absolutePath = $webRoot . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $relative);
            $fileExists = is_file($absolutePath);
            $size = null;

            if ($fileExists) {
                $fileSize = filesize($absolutePath);
                if ($fileSize !== false) {
                    $size = (int)$fileSize;
                }
            } elseif (!empty($attachment['size'])) {
                $size = (int)$attachment['size'];
            }

            $normalized[] = [
                'name' => (string)($attachment['name'] ?? basename($relative)),
                'path' => $relative,
                'url' => $fileExists ? $baseUrl . '/' . $relative : null,
                'size' => $size,
                'uploaded_at' => $attachment['uploaded_at'] ?? date('c'),
            ];
        }

        return $normalized;
    }

    public function actionGetExamCalendar($from = null, $to = null)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!$this->checkPermission(self::FEATURE_CONFIGURATION)) {
            return ['success' => false, 'message' => 'Permission denied'];
        }

        $events = ExaminationService::getExamCalendar($this->school_id, $this->session_id, $from, $to);
        return ['success' => true, 'data' => $events];
    }

    public function actionRank()
    {
        if (!$this->checkPermission(self::FEATURE_RESULTS)) {
            return $this->redirect(['examination/dashboard']);
        }

        $session_id = Yii::$app->Component->ActiveSession();

        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            // Support both old and new filter parameter names
            $exam_id = $postData['exam_id'] ?? $postData['resultsExamFilter'] ?? null;
            $paper_id = $postData['paper_id'] ?? $postData['resultsPaperFilter'] ?? null;
            $class = $postData['class'] ?? $postData['resultsClassFilter'] ?? null;
            $section = $postData['section'] ?? $postData['resultsSectionFilter'] ?? null;
            $min_percentage = $postData['resultsMinPercentage'] ?? null;
            $max_percentage = $postData['resultsMaxPercentage'] ?? null;

            $results = ExaminationService::getExamResults(
                $this->school_id,
                $this->session_id,
                $exam_id,
                $paper_id,
                $class,
                $section
            );

            // Transform results into the format expected by the view
            $exam_subjects = [];
            $students = [];
            $subjects_info = [];

            if (!empty($results) && $exam_id) {
                // Get unique subjects for this exam from results
                $subject_map = [];
                foreach ($results as $result) {
                    if (!empty($result['exam_paper_id']) && !empty($result['subject_name'])) {
                        $paper_id_key = $result['exam_paper_id'];
                        if (!isset($subject_map[$paper_id_key])) {
                            $subject_map[$paper_id_key] = [
                                'exam_subject_id' => $paper_id_key, // Using paper_id as subject_id for display
                                'subject_id' => $result['exam_paper_id'],
                                'subject_name' => $result['subject_name'],
                                'marks_max' => (float)($result['total_marks'] ?? 100),
                                'marks_min' => (float)(($result['total_marks'] ?? 100) * 0.33), // Default 33% passing
                            ];
                        }
                    }
                }

                // Get passing marks from exam_papers if available
                if (!empty($subject_map)) {
                    $paper_ids = array_keys($subject_map);
                    $papers_info = Yii::$app->db->createCommand("
                        SELECT id, passing_marks, total_marks
                        FROM exam_papers
                        WHERE id IN (" . implode(',', array_map('intval', $paper_ids)) . ")
                        AND school_id = :school_id
                    ")->bindValue(':school_id', $this->school_id)->queryAll();

                    foreach ($papers_info as $paper) {
                        if (isset($subject_map[$paper['id']])) {
                            $subject_map[$paper['id']]['marks_max'] = (float)($paper['total_marks'] ?? 100);
                            $subject_map[$paper['id']]['marks_min'] = (float)($paper['passing_marks'] ?? ($paper['total_marks'] * 0.33));
                        }
                    }
                }

                $exam_subjects = array_values($subject_map);

                // Get student details (roll_no) for all students
                $student_ids = array_unique(array_column($results, 'student_id'));
                $student_details = [];
                if (!empty($student_ids)) {
                    $student_details_query = Yii::$app->db->createCommand("
                        SELECT student_id, roll_no, admission_no
                        FROM students
                        WHERE student_id IN (" . implode(',', array_map('intval', $student_ids)) . ")
                        AND school_id = :school_id
                    ")->bindValue(':school_id', $this->school_id)->queryAll();

                    foreach ($student_details_query as $detail) {
                        $student_details[$detail['student_id']] = $detail;
                    }
                }

                // Group results by student
                $students_map = [];
                foreach ($results as $result) {
                    $student_id = $result['student_id'] ?? null;
                    if (!$student_id) continue;

                    if (!isset($students_map[$student_id])) {
                        $student_detail = $student_details[$student_id] ?? [];
                        $students_map[$student_id] = [
                            'student_id' => $student_id,
                            'admission_no' => $result['student_id_code'] ?? $student_detail['admission_no'] ?? '',
                            'roll_no' => $student_detail['roll_no'] ?? '',
                            'std_name' => $result['student_name'] ?? '',
                            'subjects' => []
                        ];
                    }

                    // Add subject result
                    $paper_id_key = $result['exam_paper_id'] ?? null;
                    if ($paper_id_key && isset($subject_map[$paper_id_key])) {
                        $students_map[$student_id]['subjects'][$paper_id_key] = [
                            'subject_name' => $result['subject_name'] ?? '',
                            'marks_max' => $subject_map[$paper_id_key]['marks_max'],
                            'marks_min' => $subject_map[$paper_id_key]['marks_min'],
                            'marks' => $result['is_absent'] ? null : ((float)($result['obtained_marks'] ?? 0)),
                            'attendance' => $result['is_absent'] ? 'Absent' : 'Present',
                            'comments' => $result['remarks'] ?? null,
                        ];
                    }
                }

                // Ensure all students have entries for all subjects (even if no marks)
                foreach ($students_map as $student_id => &$student) {
                    foreach ($exam_subjects as $subject) {
                        $subject_id = $subject['exam_subject_id'];
                        if (!isset($student['subjects'][$subject_id])) {
                            $student['subjects'][$subject_id] = [
                                'subject_name' => $subject['subject_name'],
                                'marks_max' => $subject['marks_max'],
                                'marks_min' => $subject['marks_min'],
                                'marks' => null,
                                'attendance' => null,
                                'comments' => null,
                            ];
                        }
                    }
                }
                unset($student);

                $students = array_values($students_map);
            }

            // Log activity
            Yii::$app->Component->Activitylog(
                'Viewed exam rank report',
                'view',
                $exam_id,
                'examination',
                [
                    'exam_id' => $exam_id,
                    'total_students' => count($students),
                    'total_subjects' => count($exam_subjects),
                    'filters_applied' => [
                        'exam_id' => $exam_id,
                        'paper_id' => $paper_id,
                        'class' => $class,
                        'section' => $section,
                        'min_percentage' => $min_percentage,
                        'max_percentage' => $max_percentage
                    ]
                ]
            );

            return $this->renderPartial('partial_views/_rank_view', [
                'exam_subjects' => $exam_subjects,
                'students' => $students,
                'subject_info' => $subjects_info,
                'filter' => [
                    "group" => null,
                    "exam" => $exam_id,
                    "class" => $class,
                    "section" => $section
                ]
            ]);
        }

        // Get exams from the old exam table (used by rank report)
        $exams = Yii::$app->db->createCommand("
            SELECT 
                exam_id as id,
                exam_id,
                name,
                exam_group_id
            FROM `exam`
            WHERE session_id = :session_id 
            AND school_id = :school_id
            ORDER BY name ASC
        ")->bindValues([
            ':session_id' => $session_id,
            ':school_id' => $this->school_id
        ])->queryAll();

        // Render the rank view from examination module
        return $this->render('rank', [
            'exams' => $exams
        ]);
    }

    public function actionGetexams()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!$this->checkPermission(self::FEATURE_RESULTS)) {
            return ['success' => false, 'message' => 'Permission denied'];
        }

        $exam_group_id = Yii::$app->request->post('exam_group_id') ?? Yii::$app->request->get('exam_group_id') ?? null;

        if ($exam_group_id) {
            $exams = Yii::$app->db->createCommand("
                SELECT * FROM `exam` 
                WHERE exam_group_id = :exam_group_id 
                AND school_id = :school_id
                ORDER BY name ASC
            ")->bindValues([
                ':exam_group_id' => $exam_group_id,
                ':school_id' => $this->school_id
            ])->queryAll();

            return ['success' => true, 'data' => $exams];
        }

        return ['success' => false, 'message' => 'Exam group ID is required', 'data' => []];
    }

    public function actionGetexamclasses()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!$this->checkPermission(self::FEATURE_RESULTS)) {
            return ['success' => false, 'message' => 'Permission denied'];
        }

        $exam_id = Yii::$app->request->get('exam_id') ?? Yii::$app->request->post('exam_id') ?? null;

        if (!$exam_id) {
            return ['success' => false, 'message' => 'Exam ID is required', 'data' => []];
        }

        // Get classes associated with this exam through exam papers
        $classes = Yii::$app->db->createCommand("
            SELECT DISTINCT c.id, c.class_name
            FROM exam_papers ep
            LEFT JOIN classes c ON ep.class_id = c.id
            WHERE ep.exam_id = :exam_id 
            AND ep.school_id = :school_id
            AND c.id IS NOT NULL
            ORDER BY c.class_name ASC
        ")->bindValues([
            ':exam_id' => $exam_id,
            ':school_id' => $this->school_id
        ])->queryAll();

        // If no classes found in new system, try old system (exam_student table)
        if (empty($classes)) {
            $classes = Yii::$app->db->createCommand("
                SELECT DISTINCT c.id, c.class_name
                FROM exam_student es
                LEFT JOIN students std ON es.student_id = std.student_id
                LEFT JOIN classes c ON std.class_id = c.id
                WHERE es.exam_id = :exam_id 
                AND es.school_id = :school_id
                AND c.id IS NOT NULL
                ORDER BY c.class_name ASC
            ")->bindValues([
                ':exam_id' => $exam_id,
                ':school_id' => $this->school_id
            ])->queryAll();
        }

        return ['success' => true, 'data' => $classes];
    }
}
