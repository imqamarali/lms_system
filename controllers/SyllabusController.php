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

class SyllabusController extends Controller
{
    public $school_id;
    public $role_id;
    public $session_id;
    const FEATURE_DASHBOARD = 9021;    // Syllabus Dashboard
    const FEATURE_CREATE_LESSON_PLAN = 9015;         // Create new lesson plan
    const FEATURE_MANAGE_LESSON_PLAN = 9016;       // Manage Lesson Plans
    const FEATURE_SYLLABUS_MAPPING = 9017;         // Syllabus Mapping
    const FEATURE_LESSON_RESOURCES = 9018;       // Lesson Resources
    const FEATURE_APPROVAL = 9019;       // Approval
    const FEATURE_PROGRESS_TRACKING = 9020;       // Progress Tracking


    // Module ID for Syllabus
    const MODULE_SYLLABUS = 29;
    public function init()
    {
        parent::init();
        $school_id = Yii::$app->Component->School_id();
        $role_id = Yii::$app->Component->CheckRole();
        $session_id = Yii::$app->Component->ActiveSession();
        $this->school_id = $school_id;
        $this->role_id = $role_id;
        $this->session_id = $session_id;

        // Initialize database tables if they don't exist
        $this->initializeDatabaseTables();
        $modules_features = array(
            array('id' => '9015', 'module_id' => '29', 'name' => 'Create Lesson Plan', 'description' => 'Create new lesson plan', 'order_by' => 'syllabus/create'),
            array('id' => '9016', 'module_id' => '29', 'name' => 'Manage Lesson Plans', 'description' => 'View and manage lesson plans', 'order_by' => 'syllabus/index'),
            array('id' => '9017', 'module_id' => '29', 'name' => 'Syllabus Mapping', 'description' => 'Map lesson plans to syllabus units', 'order_by' => 'syllabus/syllabus-map'),
            array('id' => '9018', 'module_id' => '29', 'name' => 'Lesson Resources', 'description' => 'Attach worksheets, videos, and materials', 'order_by' => 'syllabus/resources'),
            array('id' => '9019', 'module_id' => '29', 'name' => 'Approval', 'description' => 'Approve or reject lesson plans', 'order_by' => 'syllabus/approval'),
            array('id' => '9020', 'module_id' => '29', 'name' => 'Progress Tracking', 'description' => 'Track lesson completion status', 'order_by' => 'syllabus/progress'),
            array('id' => '9021', 'module_id' => '29', 'name' => 'Dashboard', 'description' => 'Dashboard for Syllabus Management', 'order_by' => 'syllabus/dashboard')
        );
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
        // Allow sample-data action without permission check (for development)
        if ($action->id === 'sample-data') {
            return parent::beforeAction($action);
        }

        // $this->enableCsrfValidation = false;
        // return parent::beforeAction($action);
        $actions = 'syllabus/' . $action->id;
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

    /**
     * Generate sample data for all syllabus tables
     * Access via: index.php?r=syllabus/sample-data
     */
    public function actionSampleData()
    {
        $db = Yii::$app->db;

        // Get current school and session
        $school_id = $this->school_id;
        $session_id = $this->session_id;
        $user_id = Yii::$app->session->get('user_array')['id'] ?? 1;

        if (!$school_id || !$session_id) {
            return "Error: School ID or Session ID not found. Please ensure you're logged in.";
        }

        // Get available classes and subjects
        $classes = $db->createCommand("SELECT id FROM classes WHERE school_id = :school_id LIMIT 5")
            ->bindValue(':school_id', $school_id)->queryColumn();
        $subjects = $db->createCommand("SELECT id FROM subjects WHERE school_id = :school_id LIMIT 5")
            ->bindValue(':school_id', $school_id)->queryColumn();
        $sections = $db->createCommand("SELECT id FROM sections WHERE school_id = :school_id LIMIT 3")
            ->bindValue(':school_id', $school_id)->queryColumn();

        if (empty($classes) || empty($subjects)) {
            return "Error: No classes or subjects found. Please create classes and subjects first.";
        }

        $output = [];
        $output[] = "Starting sample data insertion...";
        $output[] = "School ID: $school_id, Session ID: $session_id";
        $output[] = "";

        // 1. Insert Syllabus Mapping (25 records)
        $output[] = "1. Inserting Syllabus Mapping records...";
        $mappingTopics = [
            ['chapter' => 1, 'chapter_name' => 'Introduction to Algebra', 'topic' => 'Basic Algebraic Expressions', 'hours' => 4],
            ['chapter' => 1, 'chapter_name' => 'Introduction to Algebra', 'topic' => 'Solving Linear Equations', 'hours' => 6],
            ['chapter' => 2, 'chapter_name' => 'Quadratic Equations', 'topic' => 'Quadratic Formula', 'hours' => 5],
            ['chapter' => 2, 'chapter_name' => 'Quadratic Equations', 'topic' => 'Factoring Methods', 'hours' => 4],
            ['chapter' => 3, 'chapter_name' => 'Geometry Basics', 'topic' => 'Points, Lines, and Angles', 'hours' => 3],
            ['chapter' => 3, 'chapter_name' => 'Geometry Basics', 'topic' => 'Triangles and Properties', 'hours' => 5],
            ['chapter' => 4, 'chapter_name' => 'Trigonometry', 'topic' => 'Basic Trigonometric Ratios', 'hours' => 6],
            ['chapter' => 4, 'chapter_name' => 'Trigonometry', 'topic' => 'Applications of Trigonometry', 'hours' => 4],
            ['chapter' => 1, 'chapter_name' => 'Introduction to Literature', 'topic' => 'Literary Genres', 'hours' => 3],
            ['chapter' => 1, 'chapter_name' => 'Introduction to Literature', 'topic' => 'Poetry Analysis', 'hours' => 5],
            ['chapter' => 2, 'chapter_name' => 'Grammar Fundamentals', 'topic' => 'Parts of Speech', 'hours' => 4],
            ['chapter' => 2, 'chapter_name' => 'Grammar Fundamentals', 'topic' => 'Sentence Structure', 'hours' => 4],
            ['chapter' => 3, 'chapter_name' => 'Creative Writing', 'topic' => 'Narrative Writing', 'hours' => 6],
            ['chapter' => 3, 'chapter_name' => 'Creative Writing', 'topic' => 'Descriptive Writing', 'hours' => 5],
            ['chapter' => 1, 'chapter_name' => 'Matter and Its Properties', 'topic' => 'States of Matter', 'hours' => 3],
            ['chapter' => 1, 'chapter_name' => 'Matter and Its Properties', 'topic' => 'Physical and Chemical Changes', 'hours' => 4],
            ['chapter' => 2, 'chapter_name' => 'Atoms and Molecules', 'topic' => 'Atomic Structure', 'hours' => 5],
            ['chapter' => 2, 'chapter_name' => 'Atoms and Molecules', 'topic' => 'Chemical Bonding', 'hours' => 6],
            ['chapter' => 3, 'chapter_name' => 'Acids and Bases', 'topic' => 'Properties of Acids and Bases', 'hours' => 4],
            ['chapter' => 3, 'chapter_name' => 'Acids and Bases', 'topic' => 'pH Scale and Indicators', 'hours' => 3],
            ['chapter' => 1, 'chapter_name' => 'Ancient Civilizations', 'topic' => 'Mesopotamia', 'hours' => 4],
            ['chapter' => 1, 'chapter_name' => 'Ancient Civilizations', 'topic' => 'Egyptian Civilization', 'hours' => 4],
            ['chapter' => 2, 'chapter_name' => 'Medieval Period', 'topic' => 'Feudalism', 'hours' => 5],
            ['chapter' => 2, 'chapter_name' => 'Medieval Period', 'topic' => 'Renaissance', 'hours' => 5],
            ['chapter' => 3, 'chapter_name' => 'World Wars', 'topic' => 'World War I', 'hours' => 6],
        ];

        $mappingCount = 0;
        foreach ($classes as $classId) {
            foreach ($subjects as $subjectId) {
                $topicsPerSubject = array_slice($mappingTopics, 0, 5); // 5 topics per class-subject
                foreach ($topicsPerSubject as $idx => $topic) {
                    $db->createCommand()->insert('syllabus_mapping', [
                        'school_id' => $school_id,
                        'session_id' => $session_id,
                        'class_id' => $classId,
                        'subject_id' => $subjectId,
                        'chapter_number' => $topic['chapter'],
                        'chapter_name' => $topic['chapter_name'],
                        'topic_name' => $topic['topic'],
                        'estimated_hours' => $topic['hours'],
                        'start_month' => ($idx % 12) + 1,
                        'end_month' => (($idx % 12) + 2) > 12 ? 12 : (($idx % 12) + 2),
                        'description' => "Sample description for {$topic['topic']}",
                        'learning_outcomes' => "Students will understand {$topic['topic']} and apply concepts.",
                        'display_order' => $idx + 1,
                        'is_active' => 1,
                        'created_by' => $user_id,
                    ])->execute();
                    $mappingCount++;
                    if ($mappingCount >= 25) break 3;
                }
                if ($mappingCount >= 25) break 2;
            }
            if ($mappingCount >= 25) break;
        }
        $output[] = "   ✓ Inserted $mappingCount syllabus mapping records";

        // 2. Insert Lesson Plans (25 records with various statuses)
        $output[] = "";
        $output[] = "2. Inserting Lesson Plans...";
        $lessonStatuses = ['draft', 'pending', 'approved', 'completed'];
        $lessonTopics = [
            'Introduction to Variables',
            'Linear Equations in One Variable',
            'Quadratic Equations',
            'Polynomial Functions',
            'Exponential Functions',
            'Logarithmic Functions',
            'Basic Geometry',
            'Triangle Properties',
            'Circle Theorems',
            'Coordinate Geometry',
            'Reading Comprehension',
            'Essay Writing',
            'Grammar Rules',
            'Vocabulary Building',
            'Creative Writing',
            'Literary Analysis',
            'Poetry Interpretation',
            'Drama Study',
            'Chemical Reactions',
            'Periodic Table',
            'Atomic Structure',
            'Chemical Bonding',
            'World History Overview',
            'Ancient Civilizations',
            'Modern History'
        ];

        $lessonCount = 0;
        $lessonPlanIds = [];
        foreach ($classes as $classId) {
            foreach ($subjects as $subjectId) {
                $sectionId = !empty($sections) ? $sections[array_rand($sections)] : null;
                $status = $lessonStatuses[$lessonCount % count($lessonStatuses)];

                for ($i = 0; $i < 2; $i++) {
                    $topicIdx = ($lessonCount * 2 + $i) % count($lessonTopics);
                    $topicName = $lessonTopics[$topicIdx];

                    $lessonDate = date('Y-m-d', strtotime('+' . ($lessonCount * 3) . ' days'));

                    $db->createCommand()->insert('lesson_plans', [
                        'school_id' => $school_id,
                        'session_id' => $session_id,
                        'class_id' => $classId,
                        'section_id' => $sectionId,
                        'subject_id' => $subjectId,
                        'topic_name' => $topicName,
                        'sub_topic' => $i == 0 ? 'Part A' : 'Part B',
                        'lesson_date' => $lessonDate,
                        'duration' => 45 + ($lessonCount % 15),
                        'objectives' => "By the end of this lesson, students will be able to:\n1. Understand the concept of {$topicName}\n2. Apply the principles learned\n3. Solve related problems",
                        'teaching_method' => ['Lecture', 'Discussion', 'Practical', 'Group Work'][$lessonCount % 4],
                        'resources_required' => "Textbook, Whiteboard, Projector, Worksheets",
                        'lesson_content' => "This lesson covers {$topicName} in detail. We will explore various aspects and applications.",
                        'homework_assignment' => "Complete exercises 1-10 from chapter " . (($lessonCount % 5) + 1),
                        'assessment_method' => ['Quiz', 'Assignment', 'Project', 'Test'][$lessonCount % 4],
                        'remarks' => "Sample lesson plan for {$topicName}",
                        'status' => $status,
                        'created_by' => $user_id,
                        'approved_by' => $status == 'approved' || $status == 'completed' ? $user_id : null,
                        'approval_date' => ($status == 'approved' || $status == 'completed') ? date('Y-m-d H:i:s', strtotime('-' . ($lessonCount % 7) . ' days')) : null,
                    ])->execute();

                    $lessonPlanId = $db->getLastInsertID();
                    $lessonPlanIds[] = $lessonPlanId;
                    $lessonCount++;

                    if ($lessonCount >= 25) break 3;
                }
                if ($lessonCount >= 25) break 2;
            }
            if ($lessonCount >= 25) break;
        }
        $output[] = "   ✓ Inserted $lessonCount lesson plans";

        // 3. Insert Lesson Resources (25+ records)
        $output[] = "";
        $output[] = "3. Inserting Lesson Resources...";
        $resourceTypes = ['document', 'video', 'audio', 'link', 'image'];
        $resourceNames = [
            'Lesson Notes',
            'Video Tutorial',
            'Audio Lecture',
            'Practice Worksheet',
            'Reference Material',
            'Interactive Quiz',
            'Study Guide',
            'PowerPoint Presentation',
            'Lab Manual',
            'Supplementary Reading',
            'Online Resource',
            'Video Demonstration',
            'Audio Explanation',
            'PDF Document',
            'Image Gallery',
            'External Link',
            'YouTube Video',
            'Khan Academy Link',
            'Practice Problems',
            'Solution Guide'
        ];

        $resourceCount = 0;
        foreach ($lessonPlanIds as $lpId) {
            // Add 1-2 resources per lesson plan
            $numResources = ($resourceCount % 3) + 1;
            for ($r = 0; $r < $numResources; $r++) {
                $resourceType = $resourceTypes[$resourceCount % count($resourceTypes)];
                $resourceName = $resourceNames[$resourceCount % count($resourceNames)];

                $db->createCommand()->insert('lesson_resources', [
                    'lesson_plan_id' => $lpId,
                    'resource_name' => $resourceName . ' - ' . ($r + 1),
                    'resource_type' => $resourceType,
                    'file_path' => $resourceType != 'link' ? "syllabus/resources/{$lpId}/{$resourceName}.pdf" : null,
                    'external_link' => $resourceType == 'link' ? "https://example.com/resource/{$lpId}" : null,
                    'description' => "Sample {$resourceType} resource for lesson plan #{$lpId}",
                    'file_size' => $resourceType != 'link' ? rand(100000, 5000000) : null,
                    'uploaded_by' => $user_id,
                ])->execute();
                $resourceCount++;
            }
        }
        $output[] = "   ✓ Inserted $resourceCount lesson resources";

        // 4. Insert Lesson Progress (for approved/completed lessons)
        $output[] = "";
        $output[] = "4. Inserting Lesson Progress...";
        $progressStatuses = ['not_started', 'in_progress', 'completed', 'postponed'];
        $progressCount = 0;

        // Get approved/completed lesson plans
        $approvedLessons = $db->createCommand("
            SELECT id FROM lesson_plans 
            WHERE school_id = :school_id AND session_id = :session_id 
            AND status IN ('approved', 'completed')
            LIMIT 20
        ")->bindValue(':school_id', $school_id)
            ->bindValue(':session_id', $session_id)
            ->queryColumn();

        foreach ($approvedLessons as $lpId) {
            $status = $progressStatuses[$progressCount % count($progressStatuses)];
            $completion = $status == 'completed' ? rand(90, 100) : ($status == 'in_progress' ? rand(30, 80) : rand(0, 30));

            $db->createCommand()->insert('lesson_progress', [
                'lesson_plan_id' => $lpId,
                'completion_status' => $status,
                'completion_percentage' => $completion,
                'actual_date' => $status != 'not_started' ? date('Y-m-d', strtotime('-' . ($progressCount % 10) . ' days')) : null,
                'actual_duration' => $status != 'not_started' ? rand(40, 60) : null,
                'students_present' => $status != 'not_started' ? rand(20, 35) : null,
                'students_total' => $status != 'not_started' ? rand(30, 40) : null,
                'feedback' => $status == 'completed' ? "Lesson completed successfully. Students showed good understanding." : null,
                'challenges_faced' => $status == 'in_progress' ? "Some students need additional support with complex concepts." : null,
                'updated_by' => $user_id,
            ])->execute();
            $progressCount++;
        }
        $output[] = "   ✓ Inserted $progressCount lesson progress records";

        // 5. Insert Lesson Plan History (for some approved lessons that were edited)
        $output[] = "";
        $output[] = "5. Inserting Lesson Plan History...";
        $historyCount = 0;

        // Get some pending lessons to create history for (they were edited after approval)
        $lessonsForHistory = $db->createCommand("
            SELECT * FROM lesson_plans 
            WHERE school_id = :school_id AND session_id = :session_id 
            AND status = 'pending'
            LIMIT 5
        ")->bindValue(':school_id', $school_id)
            ->bindValue(':session_id', $session_id)
            ->queryAll();

        foreach ($lessonsForHistory as $lesson) {
            // Create history entry (previous approved version)
            $db->createCommand()->insert('lesson_plan_history', [
                'lesson_plan_id' => $lesson['id'],
                'version_number' => 1,
                'class_id' => $lesson['class_id'],
                'section_id' => $lesson['section_id'],
                'subject_id' => $lesson['subject_id'],
                'topic_name' => $lesson['topic_name'] . ' (Original)',
                'sub_topic' => $lesson['sub_topic'],
                'lesson_date' => $lesson['lesson_date'],
                'duration' => $lesson['duration'],
                'objectives' => $lesson['objectives'],
                'teaching_method' => $lesson['teaching_method'],
                'resources_required' => $lesson['resources_required'],
                'lesson_content' => $lesson['lesson_content'],
                'homework_assignment' => $lesson['homework_assignment'],
                'assessment_method' => $lesson['assessment_method'],
                'remarks' => $lesson['remarks'],
                'status' => 'approved',
                'changed_by' => $user_id,
                'change_reason' => 'Edited after approval - requires re-approval',
            ])->execute();
            $historyCount++;
        }
        $output[] = "   ✓ Inserted $historyCount lesson plan history records";

        $output[] = "";
        $output[] = "=========================================";
        $output[] = "Sample data insertion completed!";
        $output[] = "=========================================";
        $output[] = "";
        $output[] = "Summary:";
        $output[] = "- Syllabus Mappings: $mappingCount";
        $output[] = "- Lesson Plans: $lessonCount";
        $output[] = "- Lesson Resources: $resourceCount";
        $output[] = "- Lesson Progress: $progressCount";
        $output[] = "- Lesson Plan History: $historyCount";
        $output[] = "";
        $output[] = "You can now view the data in:";
        $output[] = "- Syllabus Mapping: index.php?r=syllabus/syllabus-map";
        $output[] = "- Lesson Plans: index.php?r=syllabus/index";
        $output[] = "- Resources: index.php?r=syllabus/resources";
        $output[] = "- Progress: index.php?r=syllabus/progress";
        $output[] = "- Approval: index.php?r=syllabus/approval";

        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => true, 'message' => implode("\n", $output)];
        }

        return "<pre>" . implode("\n", $output) . "</pre>";
    }
    private function check_permissions($id, $sub_id, $flag)
    {
        $permissions = Yii::$app->Component->CheckPermissions($id, $sub_id)[0];
        if ($flag == 'view') {
            if ($permissions['can_view'] == '0') {
                Yii::$app->session->setFlash('toast', 'You do not have Permission for this action');
                return $this->redirect(['site/index']);
            }
        } else if ($flag == 'add' || $flag == 'edit') {
            if ($permissions['can_edit'] == '0' || $permissions['can_add'] == '0') {
                Yii::$app->session->setFlash('toast', 'You do not have Permission for this action');
                return $this->redirect(['site/index']);
            }
        }

        return $permissions;
    }

    /**
     * Initialize database tables for Syllabus module
     * Creates required tables if they don't exist
     */
    private function initializeDatabaseTables()
    {
        $db = Yii::$app->db;

        try {
            // Check if lesson_plans table exists
            $lessonPlansExists = $db->createCommand("SHOW TABLES LIKE 'lesson_plans'")->queryScalar();

            if (!$lessonPlansExists) {
                // Create lesson_plans table
                $db->createCommand("
                    CREATE TABLE `lesson_plans` (
                        `id` int(11) NOT NULL AUTO_INCREMENT,
                        `school_id` int(11) NOT NULL,
                        `session_id` int(11) NOT NULL,
                        `class_id` int(11) NOT NULL,
                        `section_id` int(11) DEFAULT NULL,
                        `subject_id` int(11) NOT NULL,
                        `topic_name` varchar(255) NOT NULL,
                        `sub_topic` varchar(255) DEFAULT NULL,
                        `lesson_date` date DEFAULT NULL,
                        `duration` int(11) DEFAULT NULL COMMENT 'Duration in minutes',
                        `objectives` text,
                        `teaching_method` varchar(255) DEFAULT NULL,
                        `resources_required` text,
                        `lesson_content` text,
                        `homework_assignment` text,
                        `assessment_method` varchar(255) DEFAULT NULL,
                        `remarks` text,
                        `status` enum('draft','pending','approved','rejected','completed') DEFAULT 'draft',
                        `created_by` int(11) NOT NULL,
                        `approved_by` int(11) DEFAULT NULL,
                        `approval_date` datetime DEFAULT NULL,
                        `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
                        `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                        PRIMARY KEY (`id`),
                        KEY `idx_school_session` (`school_id`,`session_id`),
                        KEY `idx_class_section` (`class_id`,`section_id`),
                        KEY `idx_subject` (`subject_id`),
                        KEY `idx_status` (`status`)
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
                ")->execute();
            }

            // Check if lesson_resources table exists
            $resourcesExists = $db->createCommand("SHOW TABLES LIKE 'lesson_resources'")->queryScalar();

            if (!$resourcesExists) {
                // Create lesson_resources table
                $db->createCommand("
                    CREATE TABLE `lesson_resources` (
                        `id` int(11) NOT NULL AUTO_INCREMENT,
                        `lesson_plan_id` int(11) NOT NULL,
                        `resource_name` varchar(255) NOT NULL,
                        `resource_type` enum('document','video','audio','link','image','other') DEFAULT 'document',
                        `file_path` varchar(500) DEFAULT NULL,
                        `external_link` varchar(500) DEFAULT NULL,
                        `description` text,
                        `file_size` bigint(20) DEFAULT NULL COMMENT 'File size in bytes',
                        `uploaded_by` int(11) NOT NULL,
                        `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
                        PRIMARY KEY (`id`),
                        KEY `idx_lesson_plan` (`lesson_plan_id`),
                        KEY `idx_resource_type` (`resource_type`),
                        CONSTRAINT `fk_lesson_resources_lesson_plan` FOREIGN KEY (`lesson_plan_id`) REFERENCES `lesson_plans` (`id`) ON DELETE CASCADE
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
                ")->execute();
            }

            // Check if lesson_progress table exists
            $progressExists = $db->createCommand("SHOW TABLES LIKE 'lesson_progress'")->queryScalar();

            if (!$progressExists) {
                // Create lesson_progress table
                $db->createCommand("
                    CREATE TABLE `lesson_progress` (
                        `id` int(11) NOT NULL AUTO_INCREMENT,
                        `lesson_plan_id` int(11) NOT NULL,
                        `completion_status` enum('not_started','in_progress','completed','postponed') DEFAULT 'not_started',
                        `completion_percentage` decimal(5,2) DEFAULT 0.00,
                        `actual_date` date DEFAULT NULL,
                        `actual_duration` int(11) DEFAULT NULL COMMENT 'Actual duration in minutes',
                        `students_present` int(11) DEFAULT NULL,
                        `students_total` int(11) DEFAULT NULL,
                        `feedback` text,
                        `challenges_faced` text,
                        `updated_by` int(11) NOT NULL,
                        `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                        PRIMARY KEY (`id`),
                        KEY `idx_lesson_plan` (`lesson_plan_id`),
                        KEY `idx_completion_status` (`completion_status`),
                        CONSTRAINT `fk_lesson_progress_lesson_plan` FOREIGN KEY (`lesson_plan_id`) REFERENCES `lesson_plans` (`id`) ON DELETE CASCADE
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
                ")->execute();
            }

            // Check if syllabus_mapping table exists
            $mappingExists = $db->createCommand("SHOW TABLES LIKE 'syllabus_mapping'")->queryScalar();

            if (!$mappingExists) {
                // Create syllabus_mapping table
                $db->createCommand("
                    CREATE TABLE `syllabus_mapping` (
                        `id` int(11) NOT NULL AUTO_INCREMENT,
                        `school_id` int(11) NOT NULL,
                        `session_id` int(11) NOT NULL,
                        `class_id` int(11) NOT NULL,
                        `subject_id` int(11) NOT NULL,
                        `chapter_number` int(11) DEFAULT NULL,
                        `chapter_name` varchar(255) NOT NULL,
                        `topic_name` varchar(255) NOT NULL,
                        `estimated_hours` decimal(5,2) DEFAULT NULL,
                        `start_month` int(11) DEFAULT NULL COMMENT '1-12 representing months',
                        `end_month` int(11) DEFAULT NULL,
                        `description` text,
                        `learning_outcomes` text,
                        `display_order` int(11) DEFAULT 0,
                        `is_active` tinyint(1) DEFAULT 1,
                        `created_by` int(11) NOT NULL,
                        `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
                        `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                        PRIMARY KEY (`id`),
                        KEY `idx_school_session` (`school_id`,`session_id`),
                        KEY `idx_class_subject` (`class_id`,`subject_id`),
                        KEY `idx_active` (`is_active`)
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
                ")->execute();
            }

            // Check if lesson_plan_history table exists
            $historyExists = $db->createCommand("SHOW TABLES LIKE 'lesson_plan_history'")->queryScalar();

            if (!$historyExists) {
                // Create lesson_plan_history table
                $db->createCommand("
                    CREATE TABLE `lesson_plan_history` (
                        `id` int(11) NOT NULL AUTO_INCREMENT,
                        `lesson_plan_id` int(11) NOT NULL,
                        `version_number` int(11) NOT NULL DEFAULT 1,
                        `class_id` int(11) NOT NULL,
                        `section_id` int(11) DEFAULT NULL,
                        `subject_id` int(11) NOT NULL,
                        `topic_name` varchar(255) NOT NULL,
                        `sub_topic` varchar(255) DEFAULT NULL,
                        `lesson_date` date DEFAULT NULL,
                        `duration` int(11) DEFAULT NULL,
                        `objectives` text,
                        `teaching_method` varchar(255) DEFAULT NULL,
                        `resources_required` text,
                        `lesson_content` text,
                        `homework_assignment` text,
                        `assessment_method` varchar(255) DEFAULT NULL,
                        `remarks` text,
                        `status` enum('draft','pending','approved','rejected','completed') DEFAULT 'draft',
                        `changed_by` int(11) NOT NULL,
                        `change_reason` varchar(255) DEFAULT NULL,
                        `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
                        PRIMARY KEY (`id`),
                        KEY `idx_lesson_plan` (`lesson_plan_id`),
                        KEY `idx_version` (`version_number`),
                        CONSTRAINT `fk_lesson_plan_history_lesson_plan` FOREIGN KEY (`lesson_plan_id`) REFERENCES `lesson_plans` (`id`) ON DELETE CASCADE
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
                ")->execute();
            }
        } catch (\Exception $e) {
            Yii::error('Error initializing Syllabus database tables: ' . $e->getMessage());
            // Don't throw exception to avoid breaking the application
            // Tables might already exist or user might not have permissions
        }
    }
    public function actionDashboard()
    {
        $role_id = Yii::$app->Component->CheckRole();
        $permissions = $this->check_permissions(120, null, 'view');

        // Gather dashboard statistics
        $stats = $this->getDashboardStatistics();

        // Get quick action permissions for syllabus module
        $quick_action_permissions = Yii::$app->Permissions->getPermission(self::MODULE_SYLLABUS);

        return $this->render('dashboard', [
            'can' => $permissions,
            'stats' => $stats,
            'quick_action_permissions' => $quick_action_permissions,
        ]);
    }

    /**
     * Manage Lesson Plans - List all lesson plans
     */
    public function actionIndex()
    {
        $permissions = $this->check_permissions(120, null, 'view');
        $db = Yii::$app->db;

        // Get filter parameters
        $request = Yii::$app->request;
        $classId = is_array($request->get('class')) ? '' : (string)$request->get('class', '');
        $subjectId = is_array($request->get('subject')) ? '' : (string)$request->get('subject', '');
        $status = is_array($request->get('status')) ? '' : (string)$request->get('status', '');
        $search = is_array($request->get('search')) ? '' : (string)$request->get('search', '');
        $page = (int)$request->get('page', 1);
        $perPage = 20;

        // Build query with filters
        $where = '';
        $params = [
            ':school_id' => $this->school_id,
            ':session_id' => $this->session_id
        ];

        // Apply filters
        if (!empty($classId)) {
            $where .= " AND lp.class_id = :class_id";
            $params[':class_id'] = (int)$classId;
        }

        if (!empty($subjectId)) {
            $where .= " AND lp.subject_id = :subject_id";
            $params[':subject_id'] = (int)$subjectId;
        }

        if (!empty($status)) {
            $where .= " AND lp.status = :status";
            $params[':status'] = $status;
        }

        if (!empty($search)) {
            $where .= " AND (lp.topic_name LIKE :search OR lp.sub_topic LIKE :search OR lp.lesson_content LIKE :search)";
            $params[':search'] = '%' . $search . '%';
        }

        // Get total count
        $totalCountQuery = "
            SELECT COUNT(*) as total
            FROM lesson_plans lp
            WHERE lp.school_id = :school_id AND lp.session_id = :session_id $where
        ";
        $totalCount = $db->createCommand($totalCountQuery)->bindValues($params)->queryScalar();

        // Calculate pagination
        $totalPages = ceil($totalCount / $perPage);
        $offset = ($page - 1) * $perPage;

        // Get lesson plans with pagination
        $sql = "
            SELECT lp.*, 
                   c.class_name as class_name, 
                   s.section_name as section_name, 
                   sub.subject_name as subject_name,
                   CONCAT(u.first_name, ' ', u.last_name) as created_by_name,
                   lpr.completion_status,
                   lpr.completion_percentage
            FROM lesson_plans lp
            LEFT JOIN classes c ON lp.class_id = c.id
            LEFT JOIN sections s ON lp.section_id = s.id
            LEFT JOIN subjects sub ON lp.subject_id = sub.id
            LEFT JOIN system_users u ON lp.created_by = u.id
            LEFT JOIN lesson_progress lpr ON lp.id = lpr.lesson_plan_id
            WHERE lp.school_id = :school_id AND lp.session_id = :session_id $where
            ORDER BY lp.created_at DESC
            LIMIT :limit OFFSET :offset
        ";

        $params[':limit'] = $perPage;
        $params[':offset'] = $offset;

        $query = $db->createCommand($sql)->bindValues($params);
        $lessonPlans = $query->queryAll();

        // Get classes and subjects for filters
        $classes = $db->createCommand("SELECT * FROM classes WHERE school_id = :school_id ORDER BY class_name")
            ->bindValue(':school_id', $this->school_id)
            ->queryAll();
        $subjects = $db->createCommand("SELECT * FROM subjects WHERE school_id = :school_id ORDER BY subject_name")
            ->bindValue(':school_id', $this->school_id)
            ->queryAll();

        // Handle AJAX requests - return JSON
        if (Yii::$app->request->isAjax || Yii::$app->request->get('ajax') == '1') {
            Yii::$app->response->format = Response::FORMAT_JSON;

            // Render table body partial
            $tableBody = $this->renderPartial('_lesson_plans_table', [
                'lessonPlans' => $lessonPlans,
                'can' => $permissions,
            ]);

            return [
                'success' => true,
                'tableBody' => $tableBody,
                'pagination' => [
                    'currentPage' => $page,
                    'totalPages' => $totalPages,
                    'totalCount' => $totalCount,
                    'showingFrom' => $totalCount > 0 ? (($page - 1) * $perPage) + 1 : 0,
                    'showingTo' => min($page * $perPage, $totalCount),
                ]
            ];
        }

        return $this->render('index', [
            'can' => $permissions,
            'lessonPlans' => $lessonPlans,
            'classes' => $classes,
            'subjects' => $subjects,
            'filters' => [
                'class' => $classId,
                'subject' => $subjectId,
                'status' => $status,
                'search' => $search,
            ],
            'page' => $page,
            'totalPages' => $totalPages,
            'totalCount' => $totalCount,
        ]);
    }

    /**
     * Create new lesson plan
     */
    public function actionCreate($id = null)
    {
        $permissions = $this->check_permissions(120, null, $id ? 'edit' : 'add');
        $db = Yii::$app->db;
        $lessonPlan = null;

        // If editing, load existing lesson plan
        if ($id) {
            $lessonPlan = $db->createCommand("
                SELECT * FROM lesson_plans 
                WHERE id = :id AND school_id = :school_id AND session_id = :session_id
            ")->bindValue(':id', $id)
                ->bindValue(':school_id', $this->school_id)
                ->bindValue(':session_id', $this->session_id)
                ->queryOne();

            if (!$lessonPlan) {
                Yii::$app->session->setFlash('error', 'Lesson plan not found');
                return $this->redirect(['index']);
            }
        }

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();

            try {
                $data = [
                    'class_id' => $post['class_id'],
                    'section_id' => $post['section_id'] ?? null,
                    'subject_id' => $post['subject_id'],
                    'topic_name' => $post['topic_name'],
                    'sub_topic' => $post['sub_topic'] ?? null,
                    'lesson_date' => $post['lesson_date'] ?? null,
                    'duration' => $post['duration'] ?? null,
                    'objectives' => $post['objectives'] ?? null,
                    'teaching_method' => $post['teaching_method'] ?? null,
                    'resources_required' => $post['resources_required'] ?? null,
                    'lesson_content' => $post['lesson_content'] ?? null,
                    'homework_assignment' => $post['homework_assignment'] ?? null,
                    'assessment_method' => $post['assessment_method'] ?? null,
                    'remarks' => $post['remarks'] ?? null,
                    'status' => $post['status'] ?? 'draft',
                ];

                if ($id && $lessonPlan) {
                    // Check if lesson was approved - if so, save history and auto-submit for re-approval
                    $wasApproved = ($lessonPlan['status'] === 'approved');

                    if ($wasApproved) {
                        // Save current version to history before updating
                        $currentVersion = $db->createCommand("
                            SELECT COALESCE(MAX(version_number), 0) + 1 as next_version 
                            FROM lesson_plan_history 
                            WHERE lesson_plan_id = :id
                        ")->bindValue(':id', $id)->queryScalar();

                        $historyData = [
                            'lesson_plan_id' => $id,
                            'version_number' => $currentVersion,
                            'class_id' => $lessonPlan['class_id'],
                            'section_id' => $lessonPlan['section_id'],
                            'subject_id' => $lessonPlan['subject_id'],
                            'topic_name' => $lessonPlan['topic_name'],
                            'sub_topic' => $lessonPlan['sub_topic'],
                            'lesson_date' => $lessonPlan['lesson_date'],
                            'duration' => $lessonPlan['duration'],
                            'objectives' => $lessonPlan['objectives'],
                            'teaching_method' => $lessonPlan['teaching_method'],
                            'resources_required' => $lessonPlan['resources_required'],
                            'lesson_content' => $lessonPlan['lesson_content'],
                            'homework_assignment' => $lessonPlan['homework_assignment'],
                            'assessment_method' => $lessonPlan['assessment_method'],
                            'remarks' => $lessonPlan['remarks'],
                            'status' => $lessonPlan['status'],
                            'changed_by' => Yii::$app->session->get('user_array')['id'],
                            'change_reason' => 'Edited after approval - requires re-approval'
                        ];
                        $db->createCommand()->insert('lesson_plan_history', $historyData)->execute();

                        // Auto-submit for re-approval
                        $data['status'] = 'pending';
                        $data['approved_by'] = null;
                        $data['approval_date'] = null;
                    }

                    // Update existing
                    $db->createCommand()->update('lesson_plans', $data, [
                        'id' => $id,
                        'school_id' => $this->school_id,
                        'session_id' => $this->session_id
                    ])->execute();

                    $message = $wasApproved
                        ? 'Lesson plan updated and submitted for re-approval'
                        : 'Lesson plan updated successfully';
                    Yii::$app->session->setFlash('success', $message);
                } else {
                    // Create new
                    $data['school_id'] = $this->school_id;
                    $data['session_id'] = $this->session_id;
                    $data['created_by'] = Yii::$app->session->get('user_array')['id'];
                    $db->createCommand()->insert('lesson_plans', $data)->execute();
                    Yii::$app->session->setFlash('success', 'Lesson plan created successfully');
                }

                return $this->redirect(['index']);
            } catch (\Exception $e) {
                Yii::$app->session->setFlash('error', 'Failed to save lesson plan: ' . $e->getMessage());
            }
        }

        // Get classes, subjects for dropdown
        $classes = $db->createCommand("SELECT * FROM classes WHERE school_id = :school_id")
            ->bindValue(':school_id', $this->school_id)
            ->queryAll();
        $subjects = $db->createCommand("SELECT * FROM subjects WHERE school_id = :school_id")
            ->bindValue(':school_id', $this->school_id)
            ->queryAll();

        // Get sections if editing and class is selected
        $sections = [];
        if ($lessonPlan && $lessonPlan['class_id']) {
            $sections = $db->createCommand("
                SELECT s.id, s.section_name
                FROM class_sections cs
                INNER JOIN sections s ON s.id = cs.section_id
                WHERE cs.class_id = :class_id AND cs.school_id = :school_id
                ORDER BY s.section_name ASC
            ")->bindValue(':class_id', $lessonPlan['class_id'])
                ->bindValue(':school_id', $this->school_id)
                ->queryAll();
        }

        return $this->render('create', [
            'can' => $permissions,
            'classes' => $classes,
            'subjects' => $subjects,
            'sections' => $sections,
            'lessonPlan' => $lessonPlan,
        ]);
    }

    /**
     * Syllabus Mapping
     */
    public function actionSyllabusMap()
    {
        $permissions = $this->check_permissions(120, null, 'view');
        $db = Yii::$app->db;

        // Get filter parameters
        $request = Yii::$app->request;
        $classId = is_array($request->get('class')) ? '' : (string)$request->get('class', '');
        $subjectId = is_array($request->get('subject')) ? '' : (string)$request->get('subject', '');
        $search = is_array($request->get('search')) ? '' : (string)$request->get('search', '');
        $page = (int)$request->get('page', 1);
        $perPage = 20;

        // Build query with filters
        $where = " AND sm.is_active = 1";
        $params = [
            ':school_id' => $this->school_id,
            ':session_id' => $this->session_id
        ];

        // Apply filters
        if (!empty($classId)) {
            $where .= " AND sm.class_id = :class_id";
            $params[':class_id'] = (int)$classId;
        }

        if (!empty($subjectId)) {
            $where .= " AND sm.subject_id = :subject_id";
            $params[':subject_id'] = (int)$subjectId;
        }

        if (!empty($search)) {
            $where .= " AND (sm.topic_name LIKE :search OR sm.chapter_name LIKE :search)";
            $params[':search'] = '%' . $search . '%';
        }

        // Get total count
        $totalCountQuery = "
            SELECT COUNT(*) as total
            FROM syllabus_mapping sm
            WHERE sm.school_id = :school_id AND sm.session_id = :session_id $where
        ";
        $totalCount = $db->createCommand($totalCountQuery)->bindValues($params)->queryScalar();

        // Calculate pagination
        $totalPages = ceil($totalCount / $perPage);
        $offset = ($page - 1) * $perPage;

        // Get syllabus mappings with pagination
        $sql = "
            SELECT sm.*, 
                   c.class_name as class_name, 
                   sub.subject_name as subject_name
            FROM syllabus_mapping sm
            LEFT JOIN classes c ON sm.class_id = c.id
            LEFT JOIN subjects sub ON sm.subject_id = sub.id
            WHERE sm.school_id = :school_id AND sm.session_id = :session_id $where
            ORDER BY sm.class_id, sm.subject_id, sm.display_order
            LIMIT :limit OFFSET :offset
        ";

        $params[':limit'] = $perPage;
        $params[':offset'] = $offset;

        $mappings = $db->createCommand($sql)->bindValues($params)->queryAll();

        // Get classes and subjects for form
        $classes = $db->createCommand("SELECT * FROM classes WHERE school_id = :school_id ORDER BY class_name")
            ->bindValue(':school_id', $this->school_id)
            ->queryAll();
        $subjects = $db->createCommand("SELECT * FROM subjects WHERE school_id = :school_id ORDER BY subject_name")
            ->bindValue(':school_id', $this->school_id)
            ->queryAll();

        // Handle AJAX requests - return JSON
        if (Yii::$app->request->isAjax || Yii::$app->request->get('ajax') == '1') {
            Yii::$app->response->format = Response::FORMAT_JSON;

            // Render table body partial
            $tableBody = $this->renderPartial('_syllabus_map_table', [
                'mappings' => $mappings,
                'can' => $permissions,
            ]);

            return [
                'success' => true,
                'tableBody' => $tableBody,
                'pagination' => [
                    'currentPage' => $page,
                    'totalPages' => $totalPages,
                    'totalCount' => $totalCount,
                    'showingFrom' => $totalCount > 0 ? (($page - 1) * $perPage) + 1 : 0,
                    'showingTo' => min($page * $perPage, $totalCount),
                ]
            ];
        }

        return $this->render('syllabus-map', [
            'can' => $permissions,
            'mappings' => $mappings,
            'classes' => $classes,
            'subjects' => $subjects,
            'filters' => [
                'class' => $classId,
                'subject' => $subjectId,
                'search' => $search,
            ],
            'page' => $page,
            'totalPages' => $totalPages,
            'totalCount' => $totalCount,
        ]);
    }

    /**
     * Save syllabus mapping (create or update)
     */
    public function actionSaveMapping()
    {
        $permissions = $this->check_permissions(120, null, 'add');
        Yii::$app->response->format = Response::FORMAT_JSON;
        $db = Yii::$app->db;

        if (!Yii::$app->request->isPost) {
            return ['success' => false, 'message' => 'Invalid request method'];
        }

        $post = Yii::$app->request->post();
        $id = $post['id'] ?? null;

        try {
            $data = [
                'class_id' => $post['class_id'],
                'subject_id' => $post['subject_id'],
                'chapter_number' => $post['chapter_number'] ?? null,
                'chapter_name' => $post['chapter_name'],
                'topic_name' => $post['topic_name'],
                'estimated_hours' => $post['estimated_hours'] ?? null,
                'start_month' => $post['start_month'] ?? null,
                'end_month' => $post['end_month'] ?? null,
                'description' => $post['description'] ?? null,
                'learning_outcomes' => $post['learning_outcomes'] ?? null,
                'display_order' => $post['display_order'] ?? 0,
                'is_active' => $post['is_active'] ?? 1,
            ];

            if ($id) {
                // Update
                $db->createCommand()->update('syllabus_mapping', $data, [
                    'id' => $id,
                    'school_id' => $this->school_id,
                    'session_id' => $this->session_id
                ])->execute();
                return ['success' => true, 'message' => 'Mapping updated successfully'];
            } else {
                // Create
                $data['school_id'] = $this->school_id;
                $data['session_id'] = $this->session_id;
                $data['created_by'] = Yii::$app->session->get('user_array')['id'];
                $db->createCommand()->insert('syllabus_mapping', $data)->execute();
                return ['success' => true, 'message' => 'Mapping created successfully'];
            }
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Failed to save mapping: ' . $e->getMessage()];
        }
    }

    /**
     * Get mapping details
     */
    public function actionGetMapping($id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $db = Yii::$app->db;

        $mapping = $db->createCommand("
            SELECT * FROM syllabus_mapping 
            WHERE id = :id AND school_id = :school_id AND session_id = :session_id
        ")->bindValue(':id', $id)
            ->bindValue(':school_id', $this->school_id)
            ->bindValue(':session_id', $this->session_id)
            ->queryOne();

        if (!$mapping) {
            return ['success' => false, 'message' => 'Mapping not found'];
        }

        return ['success' => true, 'data' => $mapping];
    }

    /**
     * Delete syllabus mapping
     */
    public function actionDeleteMapping($id)
    {
        $permissions = $this->check_permissions(120, null, 'delete');
        Yii::$app->response->format = Response::FORMAT_JSON;
        $db = Yii::$app->db;

        try {
            $mapping = $db->createCommand("
                SELECT id FROM syllabus_mapping 
                WHERE id = :id AND school_id = :school_id AND session_id = :session_id
            ")->bindValue(':id', $id)
                ->bindValue(':school_id', $this->school_id)
                ->bindValue(':session_id', $this->session_id)
                ->queryOne();

            if (!$mapping) {
                return ['success' => false, 'message' => 'Mapping not found'];
            }

            // Soft delete by setting is_active = 0
            $db->createCommand()->update('syllabus_mapping', [
                'is_active' => 0
            ], ['id' => $id])->execute();

            return ['success' => true, 'message' => 'Mapping deleted successfully'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Failed to delete mapping: ' . $e->getMessage()];
        }
    }

    /**
     * Lesson Resources
     */
    public function actionResources()
    {
        $permissions = $this->check_permissions(120, null, 'view');
        $db = Yii::$app->db;

        // Get filter parameters
        $request = Yii::$app->request;
        $classId = is_array($request->get('class')) ? '' : (string)$request->get('class', '');
        $subjectId = is_array($request->get('subject')) ? '' : (string)$request->get('subject', '');
        $resourceType = is_array($request->get('resource_type')) ? '' : (string)$request->get('resource_type', '');
        $search = is_array($request->get('search')) ? '' : (string)$request->get('search', '');
        $page = (int)$request->get('page', 1);
        $perPage = 20;

        // Build query with filters
        $where = '';
        $params = [
            ':school_id' => $this->school_id,
            ':session_id' => $this->session_id
        ];

        // Apply filters
        if (!empty($classId)) {
            $where .= " AND lp.class_id = :class_id";
            $params[':class_id'] = (int)$classId;
        }

        if (!empty($subjectId)) {
            $where .= " AND lp.subject_id = :subject_id";
            $params[':subject_id'] = (int)$subjectId;
        }

        if (!empty($resourceType)) {
            $where .= " AND lr.resource_type = :resource_type";
            $params[':resource_type'] = $resourceType;
        }

        if (!empty($search)) {
            $where .= " AND (lr.resource_name LIKE :search OR lr.description LIKE :search)";
            $params[':search'] = '%' . $search . '%';
        }

        // Get total count
        $totalCountQuery = "
            SELECT COUNT(*) as total
            FROM lesson_resources lr
            INNER JOIN lesson_plans lp ON lr.lesson_plan_id = lp.id
            WHERE lp.school_id = :school_id AND lp.session_id = :session_id $where
        ";
        $totalCount = $db->createCommand($totalCountQuery)->bindValues($params)->queryScalar();

        // Calculate pagination
        $totalPages = ceil($totalCount / $perPage);
        $offset = ($page - 1) * $perPage;

        // Get all resources with pagination
        $sql = "
            SELECT lr.*, 
                   lp.topic_name,
                   c.class_name as class_name,
                   sub.subject_name as subject_name
            FROM lesson_resources lr
            INNER JOIN lesson_plans lp ON lr.lesson_plan_id = lp.id
            LEFT JOIN classes c ON lp.class_id = c.id
            LEFT JOIN subjects sub ON lp.subject_id = sub.id
            WHERE lp.school_id = :school_id AND lp.session_id = :session_id $where
            ORDER BY lr.created_at DESC
            LIMIT :limit OFFSET :offset
        ";

        $params[':limit'] = $perPage;
        $params[':offset'] = $offset;

        $resources = $db->createCommand($sql)->bindValues($params)->queryAll();

        // Get lesson plans for upload dropdown
        $lessonPlans = $db->createCommand("
            SELECT lp.id, lp.topic_name, c.class_name, sub.subject_name
            FROM lesson_plans lp
            LEFT JOIN classes c ON lp.class_id = c.id
            LEFT JOIN subjects sub ON lp.subject_id = sub.id
            WHERE lp.school_id = :school_id AND lp.session_id = :session_id
            ORDER BY lp.created_at DESC
        ")->bindValue(':school_id', $this->school_id)
            ->bindValue(':session_id', $this->session_id)
            ->queryAll();

        // Get classes and subjects for filters
        $classes = $db->createCommand("SELECT * FROM classes WHERE school_id = :school_id ORDER BY class_name")
            ->bindValue(':school_id', $this->school_id)
            ->queryAll();
        $subjects = $db->createCommand("SELECT * FROM subjects WHERE school_id = :school_id ORDER BY subject_name")
            ->bindValue(':school_id', $this->school_id)
            ->queryAll();

        // Handle AJAX requests - return JSON
        if (Yii::$app->request->isAjax || Yii::$app->request->get('ajax') == '1') {
            Yii::$app->response->format = Response::FORMAT_JSON;

            // Render table body partial
            $tableBody = $this->renderPartial('_resources_table', [
                'resources' => $resources,
                'can' => $permissions,
            ]);

            return [
                'success' => true,
                'tableBody' => $tableBody,
                'pagination' => [
                    'currentPage' => $page,
                    'totalPages' => $totalPages,
                    'totalCount' => $totalCount,
                    'showingFrom' => $totalCount > 0 ? (($page - 1) * $perPage) + 1 : 0,
                    'showingTo' => min($page * $perPage, $totalCount),
                ]
            ];
        }

        return $this->render('resources', [
            'can' => $permissions,
            'resources' => $resources,
            'lessonPlans' => $lessonPlans,
            'classes' => $classes,
            'subjects' => $subjects,
            'filters' => [
                'class' => $classId,
                'subject' => $subjectId,
                'resource_type' => $resourceType,
                'search' => $search,
            ],
            'page' => $page,
            'totalPages' => $totalPages,
            'totalCount' => $totalCount,
        ]);
    }

    /**
     * Upload resource
     */
    public function actionUploadResource()
    {
        $permissions = $this->check_permissions(120, null, 'add');
        Yii::$app->response->format = Response::FORMAT_JSON;
        $db = Yii::$app->db;

        if (!Yii::$app->request->isPost) {
            return ['success' => false, 'message' => 'Invalid request method'];
        }

        $post = Yii::$app->request->post();
        $lessonPlanId = $post['lesson_plan_id'] ?? null;
        $resourceName = $post['resource_name'] ?? null;
        $resourceType = $post['resource_type'] ?? 'document';
        $externalLink = $post['external_link'] ?? null;
        $description = $post['description'] ?? null;

        if (!$lessonPlanId || !$resourceName) {
            return ['success' => false, 'message' => 'Lesson plan and resource name are required'];
        }

        try {
            // Verify lesson plan exists
            $lessonPlan = $db->createCommand("
                SELECT id FROM lesson_plans 
                WHERE id = :id AND school_id = :school_id AND session_id = :session_id
            ")->bindValue(':id', $lessonPlanId)
                ->bindValue(':school_id', $this->school_id)
                ->bindValue(':session_id', $this->session_id)
                ->queryOne();

            if (!$lessonPlan) {
                return ['success' => false, 'message' => 'Lesson plan not found'];
            }

            $filePath = null;
            $fileSize = null;

            // Handle file upload
            $file = UploadedFile::getInstanceByName('file');
            if ($file) {
                $uploadDir = Yii::getAlias('@webroot/uploads/syllabus/resources/');
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }

                $fileName = time() . '_' . uniqid() . '.' . $file->extension;
                $filePath = 'uploads/syllabus/resources/' . $fileName;

                if ($file->saveAs(Yii::getAlias('@webroot/' . $filePath))) {
                    $fileSize = $file->size;
                } else {
                    return ['success' => false, 'message' => 'Failed to upload file'];
                }
            }

            // Insert resource
            $db->createCommand()->insert('lesson_resources', [
                'lesson_plan_id' => $lessonPlanId,
                'resource_name' => $resourceName,
                'resource_type' => $resourceType,
                'file_path' => $filePath,
                'external_link' => $externalLink,
                'description' => $description,
                'file_size' => $fileSize,
                'uploaded_by' => Yii::$app->session->get('user_array')['id'],
            ])->execute();

            return ['success' => true, 'message' => 'Resource uploaded successfully'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Failed to upload resource: ' . $e->getMessage()];
        }
    }

    /**
     * Delete resource
     */
    public function actionDeleteResource($id)
    {
        $permissions = $this->check_permissions(120, null, 'delete');
        Yii::$app->response->format = Response::FORMAT_JSON;
        $db = Yii::$app->db;

        try {
            $resource = $db->createCommand("
                SELECT lr.* FROM lesson_resources lr
                INNER JOIN lesson_plans lp ON lr.lesson_plan_id = lp.id
                WHERE lr.id = :id AND lp.school_id = :school_id AND lp.session_id = :session_id
            ")->bindValue(':id', $id)
                ->bindValue(':school_id', $this->school_id)
                ->bindValue(':session_id', $this->session_id)
                ->queryOne();

            if (!$resource) {
                return ['success' => false, 'message' => 'Resource not found'];
            }

            // Delete file if exists
            if ($resource['file_path']) {
                $filePath = Yii::getAlias('@webroot/' . $resource['file_path']);
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
            }

            $db->createCommand()->delete('lesson_resources', ['id' => $id])->execute();

            return ['success' => true, 'message' => 'Resource deleted successfully'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Failed to delete resource: ' . $e->getMessage()];
        }
    }

    /**
     * Download resource
     */
    public function actionDownloadResource($id)
    {
        $db = Yii::$app->db;

        $resource = $db->createCommand("
            SELECT lr.* FROM lesson_resources lr
            INNER JOIN lesson_plans lp ON lr.lesson_plan_id = lp.id
            WHERE lr.id = :id AND lp.school_id = :school_id AND lp.session_id = :session_id
        ")->bindValue(':id', $id)
            ->bindValue(':school_id', $this->school_id)
            ->bindValue(':session_id', $this->session_id)
            ->queryOne();

        if (!$resource || !$resource['file_path']) {
            Yii::$app->session->setFlash('error', 'Resource not found');
            return $this->redirect(['resources']);
        }

        $filePath = Yii::getAlias('@webroot/' . $resource['file_path']);
        if (!file_exists($filePath)) {
            Yii::$app->session->setFlash('error', 'File not found');
            return $this->redirect(['resources']);
        }

        return Yii::$app->response->sendFile($filePath, $resource['resource_name']);
    }

    /**
     * Approval - Review and approve/reject lesson plans
     */
    public function actionApproval()
    {
        $permissions = $this->check_permissions(120, null, 'edit');
        $db = Yii::$app->db;

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();
            $lessonId = $post['lesson_id'] ?? null;
            $action = $post['action'] ?? null; // 'approve' or 'reject'

            if (!$lessonId || !$action) {
                if (Yii::$app->request->isAjax) {
                    Yii::$app->response->format = Response::FORMAT_JSON;
                    return ['success' => false, 'message' => 'Invalid request'];
                }
                Yii::$app->session->setFlash('error', 'Invalid request');
                return $this->redirect(['approval']);
            }

            try {
                // Verify lesson exists and is pending
                $lesson = $db->createCommand("
                    SELECT id, status FROM lesson_plans 
                    WHERE id = :id AND school_id = :school_id AND session_id = :session_id 
                    AND status = 'pending'
                ")->bindValue(':id', $lessonId)
                    ->bindValue(':school_id', $this->school_id)
                    ->bindValue(':session_id', $this->session_id)
                    ->queryOne();

                if (!$lesson) {
                    if (Yii::$app->request->isAjax) {
                        Yii::$app->response->format = Response::FORMAT_JSON;
                        return ['success' => false, 'message' => 'Lesson plan not found or already processed'];
                    }
                    Yii::$app->session->setFlash('error', 'Lesson plan not found');
                    return $this->redirect(['approval']);
                }

                $status = ($action === 'approve') ? 'approved' : 'rejected';
                $db->createCommand()->update('lesson_plans', [
                    'status' => $status,
                    'approved_by' => Yii::$app->session->get('user_array')['id'],
                    'approval_date' => date('Y-m-d H:i:s'),
                ], ['id' => $lessonId])->execute();

                if (Yii::$app->request->isAjax) {
                    Yii::$app->response->format = Response::FORMAT_JSON;
                    return ['success' => true, 'message' => 'Lesson plan ' . $status . ' successfully'];
                }

                Yii::$app->session->setFlash('success', 'Lesson plan ' . $status . ' successfully');
                return $this->redirect(['approval']);
            } catch (\Exception $e) {
                if (Yii::$app->request->isAjax) {
                    Yii::$app->response->format = Response::FORMAT_JSON;
                    return ['success' => false, 'message' => 'Failed to update status: ' . $e->getMessage()];
                }
                Yii::$app->session->setFlash('error', 'Failed to update status: ' . $e->getMessage());
            }
        }

        // Get filter parameters
        $request = Yii::$app->request;
        $classId = is_array($request->get('class')) ? '' : (string)$request->get('class', '');
        $subjectId = is_array($request->get('subject')) ? '' : (string)$request->get('subject', '');
        $status = is_array($request->get('status')) ? '' : (string)$request->get('status', '');
        $search = is_array($request->get('search')) ? '' : (string)$request->get('search', '');
        $page = (int)$request->get('page', 1);
        $perPage = 20;

        // Build query with filters - show only pending for approval (not drafts)
        $where = " AND lp.status = 'pending'";
        $params = [
            ':school_id' => $this->school_id,
            ':session_id' => $this->session_id
        ];

        // Apply filters
        if (!empty($classId)) {
            $where .= " AND lp.class_id = :class_id";
            $params[':class_id'] = (int)$classId;
        }

        if (!empty($subjectId)) {
            $where .= " AND lp.subject_id = :subject_id";
            $params[':subject_id'] = (int)$subjectId;
        }

        if (!empty($search)) {
            $where .= " AND (lp.topic_name LIKE :search OR lp.sub_topic LIKE :search OR lp.lesson_content LIKE :search)";
            $params[':search'] = '%' . $search . '%';
        }

        // Get total count
        $totalCountQuery = "
            SELECT COUNT(*) as total
            FROM lesson_plans lp
            WHERE lp.school_id = :school_id AND lp.session_id = :session_id $where
        ";
        $totalCount = $db->createCommand($totalCountQuery)->bindValues($params)->queryScalar();

        // Calculate pagination
        $totalPages = ceil($totalCount / $perPage);
        $offset = ($page - 1) * $perPage;

        // Get pending lesson plans with pagination
        $sql = "
            SELECT lp.*, 
                   c.class_name as class_name, 
                   s.section_name as section_name, 
                   sub.subject_name as subject_name,
                   CONCAT(u.first_name, ' ', u.last_name) as created_by_name
            FROM lesson_plans lp
            LEFT JOIN classes c ON lp.class_id = c.id
            LEFT JOIN sections s ON lp.section_id = s.id
            LEFT JOIN subjects sub ON lp.subject_id = sub.id
            LEFT JOIN system_users u ON lp.created_by = u.id
            WHERE lp.school_id = :school_id AND lp.session_id = :session_id $where
            ORDER BY lp.created_at DESC
            LIMIT :limit OFFSET :offset
        ";

        $params[':limit'] = $perPage;
        $params[':offset'] = $offset;

        $pendingLessons = $db->createCommand($sql)->bindValues($params)->queryAll();

        // Get classes and subjects for filters
        $classes = $db->createCommand("SELECT * FROM classes WHERE school_id = :school_id ORDER BY class_name")
            ->bindValue(':school_id', $this->school_id)
            ->queryAll();
        $subjects = $db->createCommand("SELECT * FROM subjects WHERE school_id = :school_id ORDER BY subject_name")
            ->bindValue(':school_id', $this->school_id)
            ->queryAll();

        // Handle AJAX requests - return JSON
        if (Yii::$app->request->isAjax || Yii::$app->request->get('ajax') == '1') {
            Yii::$app->response->format = Response::FORMAT_JSON;

            // Render table body partial
            $tableBody = $this->renderPartial('_approval_table', [
                'pendingLessons' => $pendingLessons,
                'can' => $permissions,
            ]);

            return [
                'success' => true,
                'tableBody' => $tableBody,
                'pagination' => [
                    'currentPage' => $page,
                    'totalPages' => $totalPages,
                    'totalCount' => $totalCount,
                    'showingFrom' => $totalCount > 0 ? (($page - 1) * $perPage) + 1 : 0,
                    'showingTo' => min($page * $perPage, $totalCount),
                ]
            ];
        }

        return $this->render('approval', [
            'can' => $permissions,
            'pendingLessons' => $pendingLessons,
            'classes' => $classes,
            'subjects' => $subjects,
            'filters' => [
                'class' => $classId,
                'subject' => $subjectId,
                'search' => $search,
            ],
            'page' => $page,
            'totalPages' => $totalPages,
            'totalCount' => $totalCount,
        ]);
    }

    /**
     * View lesson plan details
     */
    public function actionView($id)
    {
        $permissions = $this->check_permissions(120, null, 'view');
        $db = Yii::$app->db;

        $lessonPlan = $db->createCommand("
            SELECT lp.*, 
                   c.class_name as class_name, 
                   s.section_name as section_name, 
                   sub.subject_name as subject_name,
                   CONCAT(u.first_name, ' ', u.last_name) as created_by_name,
                   CONCAT(ap.first_name, ' ', ap.last_name) as approved_by_name,
                   lpr.completion_status,
                   lpr.completion_percentage,
                   lpr.actual_date,
                   lpr.actual_duration,
                   lpr.students_present,
                   lpr.students_total,
                   lpr.feedback,
                   lpr.challenges_faced
            FROM lesson_plans lp
            LEFT JOIN classes c ON lp.class_id = c.id
            LEFT JOIN sections s ON lp.section_id = s.id
            LEFT JOIN subjects sub ON lp.subject_id = sub.id
            LEFT JOIN system_users u ON lp.created_by = u.id
            LEFT JOIN system_users ap ON lp.approved_by = ap.id
            LEFT JOIN lesson_progress lpr ON lp.id = lpr.lesson_plan_id
            WHERE lp.id = :id AND lp.school_id = :school_id AND lp.session_id = :session_id
        ")->bindValue(':id', $id)
            ->bindValue(':school_id', $this->school_id)
            ->bindValue(':session_id', $this->session_id)
            ->queryOne();

        if (!$lessonPlan) {
            Yii::$app->session->setFlash('error', 'Lesson plan not found');
            return $this->redirect(['index']);
        }

        // Get resources for this lesson
        $resources = $db->createCommand("
            SELECT * FROM lesson_resources 
            WHERE lesson_plan_id = :lesson_plan_id
            ORDER BY created_at DESC
        ")->bindValue(':lesson_plan_id', $id)
            ->queryAll();

        // Get history for this lesson plan with class and subject names
        $history = $db->createCommand("
            SELECT h.*, 
                   CONCAT(u.first_name, ' ', u.last_name) as changed_by_name,
                   c.class_name as class_name,
                   s.section_name as section_name,
                   sub.subject_name as subject_name
            FROM lesson_plan_history h
            LEFT JOIN system_users u ON h.changed_by = u.id
            LEFT JOIN classes c ON h.class_id = c.id
            LEFT JOIN sections s ON h.section_id = s.id
            LEFT JOIN subjects sub ON h.subject_id = sub.id
            WHERE h.lesson_plan_id = :lesson_plan_id
            ORDER BY h.version_number DESC, h.created_at DESC
        ")->bindValue(':lesson_plan_id', $id)
            ->queryAll();

        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'success' => true,
                'data' => $lessonPlan,
                'resources' => $resources,
                'history' => $history,
            ];
        }

        return $this->render('view', [
            'can' => $permissions,
            'lessonPlan' => $lessonPlan,
            'resources' => $resources,
            'history' => $history,
        ]);
    }

    /**
     * Delete lesson plan
     */
    public function actionDelete($id)
    {
        $permissions = $this->check_permissions(120, null, 'delete');
        $db = Yii::$app->db;

        try {
            $lessonPlan = $db->createCommand("
                SELECT id, topic_name FROM lesson_plans 
                WHERE id = :id AND school_id = :school_id AND session_id = :session_id
            ")->bindValue(':id', $id)
                ->bindValue(':school_id', $this->school_id)
                ->bindValue(':session_id', $this->session_id)
                ->queryOne();

            if (!$lessonPlan) {
                if (Yii::$app->request->isAjax) {
                    Yii::$app->response->format = Response::FORMAT_JSON;
                    return ['success' => false, 'message' => 'Lesson plan not found'];
                }
                Yii::$app->session->setFlash('error', 'Lesson plan not found');
                return $this->redirect(['index']);
            }

            // Delete resources first (foreign key constraint)
            $db->createCommand()->delete('lesson_resources', ['lesson_plan_id' => $id])->execute();
            $db->createCommand()->delete('lesson_progress', ['lesson_plan_id' => $id])->execute();
            $db->createCommand()->delete('lesson_plans', ['id' => $id])->execute();

            if (Yii::$app->request->isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => true, 'message' => 'Lesson plan deleted successfully'];
            }

            Yii::$app->session->setFlash('success', 'Lesson plan deleted successfully');
        } catch (\Exception $e) {
            if (Yii::$app->request->isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => false, 'message' => 'Failed to delete: ' . $e->getMessage()];
            }
            Yii::$app->session->setFlash('error', 'Failed to delete lesson plan: ' . $e->getMessage());
        }

        return $this->redirect(['index']);
    }

    /**
     * Update lesson progress
     */
    public function actionUpdateProgress()
    {
        $permissions = $this->check_permissions(120, null, 'edit');
        Yii::$app->response->format = Response::FORMAT_JSON;
        $db = Yii::$app->db;

        if (!Yii::$app->request->isPost) {
            return ['success' => false, 'message' => 'Invalid request method'];
        }

        $post = Yii::$app->request->post();
        $lessonId = $post['lesson_id'] ?? null;

        if (!$lessonId) {
            return ['success' => false, 'message' => 'Lesson ID is required'];
        }

        try {
            // Check if lesson exists and is approved
            $lesson = $db->createCommand("
                SELECT id FROM lesson_plans 
                WHERE id = :id AND school_id = :school_id AND session_id = :session_id AND status = 'approved'
            ")->bindValue(':id', $lessonId)
                ->bindValue(':school_id', $this->school_id)
                ->bindValue(':session_id', $this->session_id)
                ->queryOne();

            if (!$lesson) {
                return ['success' => false, 'message' => 'Approved lesson plan not found'];
            }

            // Check if progress record exists
            $existingProgress = $db->createCommand("
                SELECT id FROM lesson_progress WHERE lesson_plan_id = :lesson_plan_id
            ")->bindValue(':lesson_plan_id', $lessonId)
                ->queryOne();

            $progressData = [
                'completion_status' => $post['completion_status'] ?? 'not_started',
                'completion_percentage' => $post['completion_percentage'] ?? 0,
                'actual_date' => $post['actual_date'] ?? null,
                'actual_duration' => $post['actual_duration'] ?? null,
                'students_present' => $post['students_present'] ?? null,
                'students_total' => $post['students_total'] ?? null,
                'feedback' => $post['feedback'] ?? null,
                'challenges_faced' => $post['challenges_faced'] ?? null,
                'updated_by' => Yii::$app->session->get('user_array')['id'],
            ];

            if ($existingProgress) {
                $db->createCommand()->update('lesson_progress', $progressData, [
                    'lesson_plan_id' => $lessonId
                ])->execute();
            } else {
                $progressData['lesson_plan_id'] = $lessonId;
                $db->createCommand()->insert('lesson_progress', $progressData)->execute();
            }

            // Update lesson status to completed if 100%
            if (($progressData['completion_percentage'] ?? 0) >= 100) {
                $db->createCommand()->update('lesson_plans', [
                    'status' => 'completed'
                ], ['id' => $lessonId])->execute();
            }

            return ['success' => true, 'message' => 'Progress updated successfully'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Failed to update progress: ' . $e->getMessage()];
        }
    }

    /**
     * Progress Tracking
     */
    public function actionProgress()
    {
        $permissions = $this->check_permissions(120, null, 'view');
        $db = Yii::$app->db;

        // Get filter parameters
        $request = Yii::$app->request;
        $classId = is_array($request->get('class')) ? '' : (string)$request->get('class', '');
        $subjectId = is_array($request->get('subject')) ? '' : (string)$request->get('subject', '');
        $status = is_array($request->get('status')) ? '' : (string)$request->get('status', '');
        $search = is_array($request->get('search')) ? '' : (string)$request->get('search', '');
        $page = (int)$request->get('page', 1);
        $perPage = 20;

        // Build query with filters
        $where = " AND lp.status = 'approved'";
        $params = [
            ':school_id' => $this->school_id,
            ':session_id' => $this->session_id
        ];

        // Apply filters
        if (!empty($classId)) {
            $where .= " AND lp.class_id = :class_id";
            $params[':class_id'] = (int)$classId;
        }

        if (!empty($subjectId)) {
            $where .= " AND lp.subject_id = :subject_id";
            $params[':subject_id'] = (int)$subjectId;
        }

        if (!empty($status)) {
            $where .= " AND lpr.completion_status = :status";
            $params[':status'] = $status;
        }

        if (!empty($search)) {
            $where .= " AND (lp.topic_name LIKE :search OR lp.sub_topic LIKE :search)";
            $params[':search'] = '%' . $search . '%';
        }

        // Get total count
        $totalCountQuery = "
            SELECT COUNT(*) as total
            FROM lesson_plans lp
            LEFT JOIN lesson_progress lpr ON lp.id = lpr.lesson_plan_id
            WHERE lp.school_id = :school_id AND lp.session_id = :session_id $where
        ";
        $totalCount = $db->createCommand($totalCountQuery)->bindValues($params)->queryScalar();

        // Calculate pagination
        $totalPages = ceil($totalCount / $perPage);
        $offset = ($page - 1) * $perPage;

        // Get lesson plans with progress
        $sql = "
            SELECT lp.*, 
                   c.class_name as class_name, 
                   s.section_name as section_name, 
                   sub.subject_name as subject_name,
                   lpr.completion_status,
                   lpr.completion_percentage,
                   lpr.actual_date,
                   lpr.students_present,
                   lpr.students_total,
                   lpr.feedback
            FROM lesson_plans lp
            LEFT JOIN classes c ON lp.class_id = c.id
            LEFT JOIN sections s ON lp.section_id = s.id
            LEFT JOIN subjects sub ON lp.subject_id = sub.id
            LEFT JOIN lesson_progress lpr ON lp.id = lpr.lesson_plan_id
            WHERE lp.school_id = :school_id AND lp.session_id = :session_id $where
            ORDER BY lp.lesson_date ASC
            LIMIT :limit OFFSET :offset
        ";

        $params[':limit'] = $perPage;
        $params[':offset'] = $offset;

        $lessonProgress = $db->createCommand($sql)->bindValues($params)->queryAll();

        // Get classes and subjects for filters
        $classes = $db->createCommand("SELECT * FROM classes WHERE school_id = :school_id ORDER BY class_name")
            ->bindValue(':school_id', $this->school_id)
            ->queryAll();
        $subjects = $db->createCommand("SELECT * FROM subjects WHERE school_id = :school_id ORDER BY subject_name")
            ->bindValue(':school_id', $this->school_id)
            ->queryAll();

        // Handle AJAX requests - return JSON
        if (Yii::$app->request->isAjax || Yii::$app->request->get('ajax') == '1') {
            Yii::$app->response->format = Response::FORMAT_JSON;

            // Render table body partial
            $tableBody = $this->renderPartial('_progress_table', [
                'lessonProgress' => $lessonProgress,
                'can' => $permissions,
            ]);

            return [
                'success' => true,
                'tableBody' => $tableBody,
                'pagination' => [
                    'currentPage' => $page,
                    'totalPages' => $totalPages,
                    'totalCount' => $totalCount,
                    'showingFrom' => $totalCount > 0 ? (($page - 1) * $perPage) + 1 : 0,
                    'showingTo' => min($page * $perPage, $totalCount),
                ]
            ];
        }

        return $this->render('progress', [
            'can' => $permissions,
            'lessonProgress' => $lessonProgress,
            'classes' => $classes,
            'subjects' => $subjects,
            'filters' => [
                'class' => $classId,
                'subject' => $subjectId,
                'status' => $status,
                'search' => $search,
            ],
            'page' => $page,
            'totalPages' => $totalPages,
            'totalCount' => $totalCount,
        ]);
    }


    public function actionGetSubjects($class_id, $section_id = null)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $db = Yii::$app->db;

        try {
            // Get subject groups for this class
            $subjectGroups = $db->createCommand("
                SELECT subject_ids, section_ids 
                FROM subject_groups 
                WHERE class_id = :class_id 
                AND school_id = :school_id 
                AND session_id = :session_id
            ")->bindValue(':class_id', $class_id)
                ->bindValue(':school_id', $this->school_id)
                ->bindValue(':session_id', $this->session_id)
                ->queryAll();

            $allSubjectIds = [];

            foreach ($subjectGroups as $group) {
                // -----------------------------------------
                // Decode section_ids - handle DOUBLE-ENCODED JSON
                // -----------------------------------------
                $rawSectionIds = $group['section_ids'];
                $sectionIds = json_decode($rawSectionIds, true);

                // If still a string, decode again (double-encoded)
                if (is_string($sectionIds) && $sectionIds !== '') {
                    $decoded2 = json_decode($sectionIds, true);
                    if (is_array($decoded2)) {
                        $sectionIds = $decoded2;
                    }
                }

                if (!is_array($sectionIds)) {
                    $sectionIds = [];
                }

                // -----------------------------------------
                // Decode subject_ids - handle DOUBLE-ENCODED JSON
                // -----------------------------------------
                $rawSubjectIds = $group['subject_ids'];
                $groupSubjectIds = json_decode($rawSubjectIds, true);

                // If still a string, decode again (double-encoded)
                if (is_string($groupSubjectIds) && $groupSubjectIds !== '') {
                    $decoded2 = json_decode($groupSubjectIds, true);
                    if (is_array($decoded2)) {
                        $groupSubjectIds = $decoded2;
                    }
                }

                if (!is_array($groupSubjectIds)) {
                    $groupSubjectIds = [];
                }

                // Normalize section_id for comparison
                $sectionIdInt = $section_id ? (int)$section_id : null;

                // If no section specified or section matches, add subjects
                if (empty($sectionIdInt) || empty($sectionIds) || in_array($sectionIdInt, array_map('intval', $sectionIds))) {
                    $allSubjectIds = array_merge($allSubjectIds, $groupSubjectIds);
                }
            }

            // -----------------------------------------
            // Normalize IDs (same logic as ExaminationService)
            // -----------------------------------------
            $normalizedIds = array_values(array_filter(array_map(static function ($value) {
                if (is_int($value)) {
                    return $value > 0 ? $value : null;
                }
                if (is_string($value)) {
                    $value = trim($value);
                    if ($value === '') {
                        return null;
                    }
                    if (is_numeric($value)) {
                        $intValue = (int)$value;
                        return $intValue > 0 ? $intValue : null;
                    }
                }
                return null;
            }, $allSubjectIds), static function ($value) {
                return is_int($value) && $value > 0;
            }));

            $normalizedIds = array_unique($normalizedIds);

            if (empty($normalizedIds)) {
                // If no subject groups, get all subjects
                $subjects = $db->createCommand("
                    SELECT id, subject_name  as subject_name, subject_code 
                    FROM subjects 
                    WHERE school_id = :school_id 
                    ORDER BY subject_name ASC
                ")->bindValue(':school_id', $this->school_id)->queryAll();
            } else {
                // Prepare placeholders for safe query (same as ExaminationService)
                $placeholders = [];
                $params = [':school_id' => $this->school_id];
                foreach ($normalizedIds as $index => $id) {
                    $placeholder = ':subject_' . $index;
                    $placeholders[] = $placeholder;
                    $params[$placeholder] = $id;
                }

                $sql = "
                    SELECT id, subject_name as subject_name, subject_code 
                    FROM subjects 
                    WHERE school_id = :school_id 
                    AND id IN (" . implode(',', $placeholders) . ")
                    ORDER BY subject_name ASC
                ";

                $subjects = $db->createCommand($sql, $params)->queryAll();
            }

            return [
                'success' => true,
                'data' => $subjects,
            ];
        } catch (\Exception $e) {
            Yii::error('Failed to load subjects: ' . $e->getMessage(), __METHOD__);
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Get sections based on class
     * Uses the same logic as ExaminationService::getSections
     */
    public function actionGetSections($class_id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $db = Yii::$app->db;

        try {
            $sql = "
                SELECT s.id, s.section_name
                FROM class_sections cs
                INNER JOIN sections s ON s.id = cs.section_id
                WHERE cs.class_id = :class_id
                  AND (cs.is_active = 1 OR cs.is_active IS NULL)
                  AND cs.school_id = :school_id 
                  AND s.school_id = :school_id
                ORDER BY s.section_name ASC
            ";

            $sections = $db->createCommand($sql)->bindValues([
                ':class_id' => $class_id,
                ':school_id' => $this->school_id,
            ])->queryAll() ?: [];

            return [
                'success' => true,
                'data' => $sections,
            ];
        } catch (\Exception $e) {
            Yii::error('Failed to fetch sections: ' . $e->getMessage(), __METHOD__);
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Submit draft for approval
     */
    public function actionSubmitForApproval($id)
    {
        $permissions = $this->check_permissions(120, null, 'edit');
        Yii::$app->response->format = Response::FORMAT_JSON;
        $db = Yii::$app->db;

        try {
            // Verify lesson exists and is draft
            $lesson = $db->createCommand("
                SELECT id, status FROM lesson_plans 
                WHERE id = :id AND school_id = :school_id AND session_id = :session_id 
                AND status = 'draft'
            ")->bindValue(':id', $id)
                ->bindValue(':school_id', $this->school_id)
                ->bindValue(':session_id', $this->session_id)
                ->queryOne();

            if (!$lesson) {
                return ['success' => false, 'message' => 'Draft lesson plan not found or already submitted'];
            }

            // Update status to pending
            $db->createCommand()->update('lesson_plans', [
                'status' => 'pending'
            ], ['id' => $id])->execute();

            return ['success' => true, 'message' => 'Lesson plan submitted for approval successfully'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Failed to submit for approval: ' . $e->getMessage()];
        }
    }

    /**
     * Get dashboard statistics
     * @return array
     */
    private function getDashboardStatistics()
    {
        $db = Yii::$app->db;
        $stats = [];

        try {
            // Total Lesson Plans
            $stats['total_lessons'] = $db->createCommand("
                SELECT COUNT(*) FROM lesson_plans 
                WHERE school_id = :school_id AND session_id = :session_id
            ")->bindValue(':school_id', $this->school_id)
                ->bindValue(':session_id', $this->session_id)
                ->queryScalar() ?: 0;

            // Approved Lesson Plans
            $stats['approved_lessons'] = $db->createCommand("
                SELECT COUNT(*) FROM lesson_plans 
                WHERE school_id = :school_id AND session_id = :session_id 
                AND status = 'approved'
            ")->bindValue(':school_id', $this->school_id)
                ->bindValue(':session_id', $this->session_id)
                ->queryScalar() ?: 0;

            // Pending Approval
            $stats['pending_lessons'] = $db->createCommand("
                SELECT COUNT(*) FROM lesson_plans 
                WHERE school_id = :school_id AND session_id = :session_id 
                AND status = 'pending'
            ")->bindValue(':school_id', $this->school_id)
                ->bindValue(':session_id', $this->session_id)
                ->queryScalar() ?: 0;

            // Completed Lessons
            $stats['completed_lessons'] = $db->createCommand("
                SELECT COUNT(*) FROM lesson_plans lp
                INNER JOIN lesson_progress lpr ON lp.id = lpr.lesson_plan_id
                WHERE lp.school_id = :school_id AND lp.session_id = :session_id 
                AND lpr.completion_status = 'completed'
            ")->bindValue(':school_id', $this->school_id)
                ->bindValue(':session_id', $this->session_id)
                ->queryScalar() ?: 0;

            // Draft Lessons
            $stats['draft_lessons'] = $db->createCommand("
                SELECT COUNT(*) FROM lesson_plans 
                WHERE school_id = :school_id AND session_id = :session_id 
                AND status = 'draft'
            ")->bindValue(':school_id', $this->school_id)
                ->bindValue(':session_id', $this->session_id)
                ->queryScalar() ?: 0;

            // Total Resources
            $stats['total_resources'] = $db->createCommand("
                SELECT COUNT(*) FROM lesson_resources lr
                INNER JOIN lesson_plans lp ON lr.lesson_plan_id = lp.id
                WHERE lp.school_id = :school_id AND lp.session_id = :session_id
            ")->bindValue(':school_id', $this->school_id)
                ->bindValue(':session_id', $this->session_id)
                ->queryScalar() ?: 0;

            // Syllabus Maps (Total Mapped Topics)
            $stats['syllabus_maps'] = $db->createCommand("
                SELECT COUNT(*) FROM syllabus_mapping 
                WHERE school_id = :school_id AND session_id = :session_id AND is_active = 1
            ")->bindValue(':school_id', $this->school_id)
                ->bindValue(':session_id', $this->session_id)
                ->queryScalar() ?: 0;

            // Overall Progress Percentage
            // Calculate based on completed lessons vs total approved lessons
            $totalApprovedLessons = $db->createCommand("
                SELECT COUNT(*) FROM lesson_plans 
                WHERE school_id = :school_id AND session_id = :session_id 
                AND status IN ('approved', 'completed')
            ")->bindValue(':school_id', $this->school_id)
                ->bindValue(':session_id', $this->session_id)
                ->queryScalar() ?: 0;

            $completedLessons = $db->createCommand("
                SELECT COUNT(DISTINCT lp.id) FROM lesson_plans lp
                INNER JOIN lesson_progress lpr ON lp.id = lpr.lesson_plan_id
                WHERE lp.school_id = :school_id AND lp.session_id = :session_id 
                AND lpr.completion_status = 'completed'
            ")->bindValue(':school_id', $this->school_id)
                ->bindValue(':session_id', $this->session_id)
                ->queryScalar() ?: 0;

            if ($totalApprovedLessons > 0) {
                $stats['overall_progress'] = round(($completedLessons / $totalApprovedLessons) * 100, 1);
            } else {
                $stats['overall_progress'] = 0;
            }

            // Lessons by Status
            $stats['lessons_by_status'] = $db->createCommand("
                SELECT status, COUNT(*) as count 
                FROM lesson_plans 
                WHERE school_id = :school_id AND session_id = :session_id
                GROUP BY status
            ")->bindValue(':school_id', $this->school_id)
                ->bindValue(':session_id', $this->session_id)
                ->queryAll() ?: [];

            // Recent Lesson Plans
            $stats['recent_lessons'] = $db->createCommand("
                SELECT lp.*, 
                       c.class_name as class_name, 
                       s.section_name as section_name, 
                       sub.subject_name as subject_name,
                       CONCAT(u.first_name, ' ', u.last_name) as created_by_name
                FROM lesson_plans lp
                LEFT JOIN classes c ON lp.class_id = c.id
                LEFT JOIN sections s ON lp.section_id = s.id
                LEFT JOIN subjects sub ON lp.subject_id = sub.id
                LEFT JOIN system_users u ON lp.created_by = u.id
                WHERE lp.school_id = :school_id AND lp.session_id = :session_id
                ORDER BY lp.created_at DESC
                LIMIT 10
            ")->bindValue(':school_id', $this->school_id)
                ->bindValue(':session_id', $this->session_id)
                ->queryAll() ?: [];

            // Lessons by Subject
            $stats['lessons_by_subject'] = $db->createCommand("
                SELECT sub.subject_name as subject_name, COUNT(*) as count 
                FROM lesson_plans lp
                INNER JOIN subjects sub ON lp.subject_id = sub.id
                WHERE lp.school_id = :school_id AND lp.session_id = :session_id
                GROUP BY sub.subject_name
                ORDER BY count DESC
                LIMIT 10
            ")->bindValue(':school_id', $this->school_id)
                ->bindValue(':session_id', $this->session_id)
                ->queryAll() ?: [];

            // Progress Overview
            $stats['progress_overview'] = $db->createCommand("
                SELECT 
                    lpr.completion_status,
                    COUNT(*) as count
                FROM lesson_progress lpr
                INNER JOIN lesson_plans lp ON lpr.lesson_plan_id = lp.id
                WHERE lp.school_id = :school_id AND lp.session_id = :session_id
                GROUP BY lpr.completion_status
            ")->bindValue(':school_id', $this->school_id)
                ->bindValue(':session_id', $this->session_id)
                ->queryAll() ?: [];
        } catch (\Exception $e) {
            Yii::error('Error fetching dashboard statistics: ' . $e->getMessage());
        }

        return $stats;
    }


    public function actionSyllabusSampleData()
    {
        $db = Yii::$app->db;

        // Get current school and session
        $school_id = Yii::$app->Component->School_id();
        $session_id = Yii::$app->Component->ActiveSession();
        $user_id = Yii::$app->session->get('user_array')['id'] ?? 1;

        if (!$school_id || !$session_id) {
            return "Error: School ID or Session ID not found. Please ensure you're logged in.";
        }

        // Get available classes and subjects
        $classes = $db->createCommand("SELECT id FROM classes WHERE school_id = :school_id LIMIT 5")
            ->bindValue(':school_id', $school_id)->queryColumn();
        $subjects = $db->createCommand("SELECT id FROM subjects WHERE school_id = :school_id LIMIT 5")
            ->bindValue(':school_id', $school_id)->queryColumn();
        $sections = $db->createCommand("SELECT id FROM sections WHERE school_id = :school_id LIMIT 3")
            ->bindValue(':school_id', $school_id)->queryColumn();

        if (empty($classes) || empty($subjects)) {
            return "Error: No classes or subjects found. Please create classes and subjects first.";
        }

        $output = [];
        $output[] = "Starting sample data insertion...";
        $output[] = "School ID: $school_id, Session ID: $session_id";
        $output[] = "";

        // 1. Insert Syllabus Mapping (25 records)
        $output[] = "1. Inserting Syllabus Mapping records...";
        $mappingTopics = [
            ['chapter' => 1, 'chapter_name' => 'Introduction to Algebra', 'topic' => 'Basic Algebraic Expressions', 'hours' => 4],
            ['chapter' => 1, 'chapter_name' => 'Introduction to Algebra', 'topic' => 'Solving Linear Equations', 'hours' => 6],
            ['chapter' => 2, 'chapter_name' => 'Quadratic Equations', 'topic' => 'Quadratic Formula', 'hours' => 5],
            ['chapter' => 2, 'chapter_name' => 'Quadratic Equations', 'topic' => 'Factoring Methods', 'hours' => 4],
            ['chapter' => 3, 'chapter_name' => 'Geometry Basics', 'topic' => 'Points, Lines, and Angles', 'hours' => 3],
            ['chapter' => 3, 'chapter_name' => 'Geometry Basics', 'topic' => 'Triangles and Properties', 'hours' => 5],
            ['chapter' => 4, 'chapter_name' => 'Trigonometry', 'topic' => 'Basic Trigonometric Ratios', 'hours' => 6],
            ['chapter' => 4, 'chapter_name' => 'Trigonometry', 'topic' => 'Applications of Trigonometry', 'hours' => 4],
            ['chapter' => 1, 'chapter_name' => 'Introduction to Literature', 'topic' => 'Literary Genres', 'hours' => 3],
            ['chapter' => 1, 'chapter_name' => 'Introduction to Literature', 'topic' => 'Poetry Analysis', 'hours' => 5],
            ['chapter' => 2, 'chapter_name' => 'Grammar Fundamentals', 'topic' => 'Parts of Speech', 'hours' => 4],
            ['chapter' => 2, 'chapter_name' => 'Grammar Fundamentals', 'topic' => 'Sentence Structure', 'hours' => 4],
            ['chapter' => 3, 'chapter_name' => 'Creative Writing', 'topic' => 'Narrative Writing', 'hours' => 6],
            ['chapter' => 3, 'chapter_name' => 'Creative Writing', 'topic' => 'Descriptive Writing', 'hours' => 5],
            ['chapter' => 1, 'chapter_name' => 'Matter and Its Properties', 'topic' => 'States of Matter', 'hours' => 3],
            ['chapter' => 1, 'chapter_name' => 'Matter and Its Properties', 'topic' => 'Physical and Chemical Changes', 'hours' => 4],
            ['chapter' => 2, 'chapter_name' => 'Atoms and Molecules', 'topic' => 'Atomic Structure', 'hours' => 5],
            ['chapter' => 2, 'chapter_name' => 'Atoms and Molecules', 'topic' => 'Chemical Bonding', 'hours' => 6],
            ['chapter' => 3, 'chapter_name' => 'Acids and Bases', 'topic' => 'Properties of Acids and Bases', 'hours' => 4],
            ['chapter' => 3, 'chapter_name' => 'Acids and Bases', 'topic' => 'pH Scale and Indicators', 'hours' => 3],
            ['chapter' => 1, 'chapter_name' => 'Ancient Civilizations', 'topic' => 'Mesopotamia', 'hours' => 4],
            ['chapter' => 1, 'chapter_name' => 'Ancient Civilizations', 'topic' => 'Egyptian Civilization', 'hours' => 4],
            ['chapter' => 2, 'chapter_name' => 'Medieval Period', 'topic' => 'Feudalism', 'hours' => 5],
            ['chapter' => 2, 'chapter_name' => 'Medieval Period', 'topic' => 'Renaissance', 'hours' => 5],
            ['chapter' => 3, 'chapter_name' => 'World Wars', 'topic' => 'World War I', 'hours' => 6],
        ];

        $mappingCount = 0;
        foreach ($classes as $classId) {
            foreach ($subjects as $subjectId) {
                $topicsPerSubject = array_slice($mappingTopics, 0, 5); // 5 topics per class-subject
                foreach ($topicsPerSubject as $idx => $topic) {
                    $db->createCommand()->insert('syllabus_mapping', [
                        'school_id' => $school_id,
                        'session_id' => $session_id,
                        'class_id' => $classId,
                        'subject_id' => $subjectId,
                        'chapter_number' => $topic['chapter'],
                        'chapter_name' => $topic['chapter_name'],
                        'topic_name' => $topic['topic'],
                        'estimated_hours' => $topic['hours'],
                        'start_month' => ($idx % 12) + 1,
                        'end_month' => (($idx % 12) + 2) > 12 ? 12 : (($idx % 12) + 2),
                        'description' => "Sample description for {$topic['topic']}",
                        'learning_outcomes' => "Students will understand {$topic['topic']} and apply concepts.",
                        'display_order' => $idx + 1,
                        'is_active' => 1,
                        'created_by' => $user_id,
                    ])->execute();
                    $mappingCount++;
                    if ($mappingCount >= 25) break 3;
                }
                if ($mappingCount >= 25) break 2;
            }
            if ($mappingCount >= 25) break;
        }
        $output[] = "   ✓ Inserted $mappingCount syllabus mapping records";

        // 2. Insert Lesson Plans (25 records with various statuses)
        $output[] = "";
        $output[] = "2. Inserting Lesson Plans...";
        $lessonStatuses = ['draft', 'pending', 'approved', 'completed'];
        $lessonTopics = [
            'Introduction to Variables',
            'Linear Equations in One Variable',
            'Quadratic Equations',
            'Polynomial Functions',
            'Exponential Functions',
            'Logarithmic Functions',
            'Basic Geometry',
            'Triangle Properties',
            'Circle Theorems',
            'Coordinate Geometry',
            'Reading Comprehension',
            'Essay Writing',
            'Grammar Rules',
            'Vocabulary Building',
            'Creative Writing',
            'Literary Analysis',
            'Poetry Interpretation',
            'Drama Study',
            'Chemical Reactions',
            'Periodic Table',
            'Atomic Structure',
            'Chemical Bonding',
            'World History Overview',
            'Ancient Civilizations',
            'Modern History'
        ];

        $lessonCount = 0;
        $lessonPlanIds = [];
        foreach ($classes as $classId) {
            foreach ($subjects as $subjectId) {
                $sectionId = !empty($sections) ? $sections[array_rand($sections)] : null;
                $status = $lessonStatuses[$lessonCount % count($lessonStatuses)];

                for ($i = 0; $i < 2; $i++) {
                    $topicIdx = ($lessonCount * 2 + $i) % count($lessonTopics);
                    $topicName = $lessonTopics[$topicIdx];

                    $lessonDate = date('Y-m-d', strtotime('+' . ($lessonCount * 3) . ' days'));

                    $db->createCommand()->insert('lesson_plans', [
                        'school_id' => $school_id,
                        'session_id' => $session_id,
                        'class_id' => $classId,
                        'section_id' => $sectionId,
                        'subject_id' => $subjectId,
                        'topic_name' => $topicName,
                        'sub_topic' => $i == 0 ? 'Part A' : 'Part B',
                        'lesson_date' => $lessonDate,
                        'duration' => 45 + ($lessonCount % 15),
                        'objectives' => "By the end of this lesson, students will be able to:\n1. Understand the concept of {$topicName}\n2. Apply the principles learned\n3. Solve related problems",
                        'teaching_method' => ['Lecture', 'Discussion', 'Practical', 'Group Work'][$lessonCount % 4],
                        'resources_required' => "Textbook, Whiteboard, Projector, Worksheets",
                        'lesson_content' => "This lesson covers {$topicName} in detail. We will explore various aspects and applications.",
                        'homework_assignment' => "Complete exercises 1-10 from chapter " . (($lessonCount % 5) + 1),
                        'assessment_method' => ['Quiz', 'Assignment', 'Project', 'Test'][$lessonCount % 4],
                        'remarks' => "Sample lesson plan for {$topicName}",
                        'status' => $status,
                        'created_by' => $user_id,
                        'approved_by' => $status == 'approved' || $status == 'completed' ? $user_id : null,
                        'approval_date' => ($status == 'approved' || $status == 'completed') ? date('Y-m-d H:i:s', strtotime('-' . ($lessonCount % 7) . ' days')) : null,
                    ])->execute();

                    $lessonPlanId = $db->getLastInsertID();
                    $lessonPlanIds[] = $lessonPlanId;
                    $lessonCount++;

                    if ($lessonCount >= 25) break 3;
                }
                if ($lessonCount >= 25) break 2;
            }
            if ($lessonCount >= 25) break;
        }
        $output[] = "   ✓ Inserted $lessonCount lesson plans";

        // 3. Insert Lesson Resources (25+ records)
        $output[] = "";
        $output[] = "3. Inserting Lesson Resources...";
        $resourceTypes = ['document', 'video', 'audio', 'link', 'image'];
        $resourceNames = [
            'Lesson Notes',
            'Video Tutorial',
            'Audio Lecture',
            'Practice Worksheet',
            'Reference Material',
            'Interactive Quiz',
            'Study Guide',
            'PowerPoint Presentation',
            'Lab Manual',
            'Supplementary Reading',
            'Online Resource',
            'Video Demonstration',
            'Audio Explanation',
            'PDF Document',
            'Image Gallery',
            'External Link',
            'YouTube Video',
            'Khan Academy Link',
            'Practice Problems',
            'Solution Guide'
        ];

        $resourceCount = 0;
        foreach ($lessonPlanIds as $lpId) {
            // Add 1-2 resources per lesson plan
            $numResources = ($resourceCount % 3) + 1;
            for ($r = 0; $r < $numResources; $r++) {
                $resourceType = $resourceTypes[$resourceCount % count($resourceTypes)];
                $resourceName = $resourceNames[$resourceCount % count($resourceNames)];

                $db->createCommand()->insert('lesson_resources', [
                    'lesson_plan_id' => $lpId,
                    'resource_name' => $resourceName . ' - ' . ($r + 1),
                    'resource_type' => $resourceType,
                    'file_path' => $resourceType != 'link' ? "syllabus/resources/{$lpId}/{$resourceName}.pdf" : null,
                    'external_link' => $resourceType == 'link' ? "https://example.com/resource/{$lpId}" : null,
                    'description' => "Sample {$resourceType} resource for lesson plan #{$lpId}",
                    'file_size' => $resourceType != 'link' ? rand(100000, 5000000) : null,
                    'uploaded_by' => $user_id,
                ])->execute();
                $resourceCount++;
            }
        }
        $output[] = "   ✓ Inserted $resourceCount lesson resources";

        // 4. Insert Lesson Progress (for approved/completed lessons)
        $output[] = "";
        $output[] = "4. Inserting Lesson Progress...";
        $progressStatuses = ['not_started', 'in_progress', 'completed', 'postponed'];
        $progressCount = 0;

        // Get approved/completed lesson plans
        $approvedLessons = $db->createCommand("
            SELECT id FROM lesson_plans 
            WHERE school_id = :school_id AND session_id = :session_id 
            AND status IN ('approved', 'completed')
            LIMIT 20
        ")->bindValue(':school_id', $school_id)
            ->bindValue(':session_id', $session_id)
            ->queryColumn();

        foreach ($approvedLessons as $lpId) {
            $status = $progressStatuses[$progressCount % count($progressStatuses)];
            $completion = $status == 'completed' ? rand(90, 100) : ($status == 'in_progress' ? rand(30, 80) : rand(0, 30));

            $db->createCommand()->insert('lesson_progress', [
                'lesson_plan_id' => $lpId,
                'completion_status' => $status,
                'completion_percentage' => $completion,
                'actual_date' => $status != 'not_started' ? date('Y-m-d', strtotime('-' . ($progressCount % 10) . ' days')) : null,
                'actual_duration' => $status != 'not_started' ? rand(40, 60) : null,
                'students_present' => $status != 'not_started' ? rand(20, 35) : null,
                'students_total' => $status != 'not_started' ? rand(30, 40) : null,
                'feedback' => $status == 'completed' ? "Lesson completed successfully. Students showed good understanding." : null,
                'challenges_faced' => $status == 'in_progress' ? "Some students need additional support with complex concepts." : null,
                'updated_by' => $user_id,
            ])->execute();
            $progressCount++;
        }
        $output[] = "   ✓ Inserted $progressCount lesson progress records";

        // 5. Insert Lesson Plan History (for some approved lessons that were edited)
        $output[] = "";
        $output[] = "5. Inserting Lesson Plan History...";
        $historyCount = 0;

        // Get some approved lessons to create history for
        $lessonsForHistory = $db->createCommand("
            SELECT * FROM lesson_plans 
            WHERE school_id = :school_id AND session_id = :session_id 
            AND status = 'pending'
            LIMIT 5
        ")->bindValue(':school_id', $school_id)
            ->bindValue(':session_id', $session_id)
            ->queryAll();

        foreach ($lessonsForHistory as $lesson) {
            // Create history entry (previous approved version)
            $db->createCommand()->insert('lesson_plan_history', [
                'lesson_plan_id' => $lesson['id'],
                'version_number' => 1,
                'class_id' => $lesson['class_id'],
                'section_id' => $lesson['section_id'],
                'subject_id' => $lesson['subject_id'],
                'topic_name' => $lesson['topic_name'] . ' (Original)',
                'sub_topic' => $lesson['sub_topic'],
                'lesson_date' => $lesson['lesson_date'],
                'duration' => $lesson['duration'],
                'objectives' => $lesson['objectives'],
                'teaching_method' => $lesson['teaching_method'],
                'resources_required' => $lesson['resources_required'],
                'lesson_content' => $lesson['lesson_content'],
                'homework_assignment' => $lesson['homework_assignment'],
                'assessment_method' => $lesson['assessment_method'],
                'remarks' => $lesson['remarks'],
                'status' => 'approved',
                'changed_by' => $user_id,
                'change_reason' => 'Edited after approval - requires re-approval',
            ])->execute();
            $historyCount++;
        }
        $output[] = "   ✓ Inserted $historyCount lesson plan history records";

        $output[] = "";
        $output[] = "=========================================";
        $output[] = "Sample data insertion completed!";
        $output[] = "=========================================";
        $output[] = "";
        $output[] = "Summary:";
        $output[] = "- Syllabus Mappings: $mappingCount";
        $output[] = "- Lesson Plans: $lessonCount";
        $output[] = "- Lesson Resources: $resourceCount";
        $output[] = "- Lesson Progress: $progressCount";
        $output[] = "- Lesson Plan History: $historyCount";
        $output[] = "";
        $output[] = "You can now view the data in:";
        $output[] = "- Syllabus Mapping: index.php?r=syllabus/syllabus-map";
        $output[] = "- Lesson Plans: index.php?r=syllabus/index";
        $output[] = "- Resources: index.php?r=syllabus/resources";
        $output[] = "- Progress: index.php?r=syllabus/progress";
        $output[] = "- Approval: index.php?r=syllabus/approval";

        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => true, 'message' => implode("\n", $output)];
        }

        return "<pre>" . implode("\n", $output) . "</pre>";
    }

    /**
     * Get subjects by class_id from subject_groups table
     * Similar to ExaminationController's get-subject-group-subjects but filters by class_id
     */
    public function actionGetSubjectsByClass()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $class_id = Yii::$app->request->get('class_id') ?? Yii::$app->request->post('class_id') ?? null;

        if (!$class_id || $class_id === '') {
            return ['success' => false, 'message' => 'Class ID is required', 'data' => []];
        }

        $class_id = (int)$class_id;
        if ($class_id <= 0) {
            return ['success' => false, 'message' => 'Invalid class ID', 'data' => []];
        }

        try {
            // Get all subject groups for this class
            $subjectGroups = Yii::$app->db->createCommand("
                SELECT `subject_group_id`, `group_name`, `class_id`, `section_ids`, `subject_ids`, `session_id`, `comments`, `created_at`, `school_id`
                FROM `subject_groups`
                WHERE `class_id` = :class_id 
                AND `school_id` = :school_id
            ")->bindValues([
                ':class_id' => $class_id,
                ':school_id' => $this->school_id
            ])->queryAll();

            if (empty($subjectGroups)) {
                return ['success' => true, 'message' => 'No subjects found for this class', 'data' => []];
            }

            // Collect all unique subject IDs from all groups
            $allSubjectIds = [];
            foreach ($subjectGroups as $group) {
                if (empty($group['subject_ids'])) {
                    continue;
                }

                $raw = $group['subject_ids'];
                // Decode JSON (handle double-encoded JSON)
                $decoded = json_decode($raw, true);

                // If still a string, decode again
                if (is_string($decoded) && $decoded !== '') {
                    $decoded2 = json_decode($decoded, true);
                    if (is_array($decoded2)) {
                        $decoded = $decoded2;
                    }
                }

                if (is_array($decoded) && !empty($decoded)) {
                    // Normalize IDs
                    foreach ($decoded as $id) {
                        if (is_int($id) && $id > 0) {
                            $allSubjectIds[$id] = $id;
                        } elseif (is_string($id) && is_numeric($id)) {
                            $intId = (int)$id;
                            if ($intId > 0) {
                                $allSubjectIds[$intId] = $intId;
                            }
                        }
                    }
                }
            }

            if (empty($allSubjectIds)) {
                return ['success' => true, 'message' => 'No subjects found in subject groups', 'data' => []];
            }

            // Get subject details
            $subjectIds = array_values($allSubjectIds);
            $placeholders = [];
            $params = [':school_id' => $this->school_id];
            foreach ($subjectIds as $index => $id) {
                $placeholder = ':subject_' . $index;
                $placeholders[] = $placeholder;
                $params[$placeholder] = $id;
            }

            $subjects = Yii::$app->db->createCommand("
                SELECT id, subject_name, subject_code
                FROM subjects
                WHERE id IN (" . implode(',', $placeholders) . ")
                AND school_id = :school_id
                ORDER BY subject_name ASC
            ")->bindValues($params)->queryAll();

            return [
                'success' => true,
                'data' => $subjects
            ];
        } catch (\Throwable $e) {
            Yii::error('Failed to get subjects by class: ' . $e->getMessage(), __METHOD__);
            return [
                'success' => false,
                'message' => 'Unable to load subjects: ' . $e->getMessage(),
                'data' => []
            ];
        }
    }
}
