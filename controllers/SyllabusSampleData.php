<?php

/**
 * Sample Data Generator for Syllabus Module
 * 
 * This script inserts sample data into all syllabus-related tables:
 * - syllabus_mapping (20+ records)
 * - lesson_plans (20+ records)
 * - lesson_resources (20+ records)
 * - lesson_progress (20+ records)
 * - lesson_plan_history (sample records for edited lessons)
 * 
 * HOW THE SYSTEM WORKS:
 * 
 * 1. SYLLABUS MAPPING (syllabus/syllabus-map):
 *    - Defines the curriculum structure (chapters/topics for each class-subject combination)
 *    - Teachers can reference this when creating lesson plans
 *    - Maps: Class + Subject -> Chapter -> Topic -> Estimated Hours
 * 
 * 2. LESSON PLANS (syllabus/index):
 *    - Actual lesson plans created by teachers
 *    - Based on syllabus mapping or custom topics
 *    - Status flow: draft -> pending -> approved -> completed
 *    - Can be edited after approval (creates history, requires re-approval)
 * 
 * 3. LESSON RESOURCES (syllabus/resources):
 *    - Files, videos, links attached to lesson plans
 *    - Types: document, video, audio, link, image, other
 * 
 * 4. LESSON PROGRESS (syllabus/progress):
 *    - Tracks actual completion of approved lessons
 *    - Records: completion %, attendance, feedback, challenges
 * 
 * 5. LESSON PLAN HISTORY (automatic):
 *    - Created automatically when approved lessons are edited
 *    - Shows version history with change tracking
 * 
 * USAGE:
 * Run this script once to populate sample data:
 * php SyllabusSampleData.php
 * OR access via web: index.php?r=syllabus/sample-data
 */

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;

class SyllabusSampleData extends Controller
{
    public function actionIndex()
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
}
