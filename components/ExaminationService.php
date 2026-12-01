<?php

namespace app\components;

use Yii;
use yii\db\Exception as DbException;
use yii\web\BadRequestHttpException;

class ExaminationService
{
    public const TABLE_EXAMS = 'exams';
    public const TABLE_EXAM_PAPERS = 'exam_papers';
    public const TABLE_EXAM_INVIGILATORS = 'exam_invigilators';
    public const TABLE_EXAM_ASSIGNMENTS = 'exam_student_assignments';
    public const TABLE_EXAM_RESULTS = 'exam_results';
    public const TABLE_EXAM_TYPES = 'exam_types';
    public const TABLE_EXAM_PATTERNS = 'exam_patterns';
    public const TABLE_EXAM_GRADING_SCHEMES = 'exam_grading_schemes';
    public const TABLE_EXAM_PASSING_CRITERIA = 'exam_passing_criteria';

    public static function ensureSchema(int $schoolId): void
    {
        $db = Yii::$app->db;

        $tables = [
            self::TABLE_EXAMS => "
                CREATE TABLE IF NOT EXISTS `exams` (
                    `id` INT(11) NOT NULL AUTO_INCREMENT,
                    `school_id` INT(11) NOT NULL,
                    `session_id` INT(11) NOT NULL,
                    `name` VARCHAR(255) NOT NULL,
                    `description` TEXT DEFAULT NULL,
                    `exam_type` VARCHAR(100) DEFAULT NULL,
                    `academic_term` VARCHAR(50) DEFAULT NULL,
                    `start_date` DATE DEFAULT NULL,
                    `end_date` DATE DEFAULT NULL,
                    `status` ENUM('draft','scheduled','ongoing','completed','archived') DEFAULT 'draft',
                    `total_papers` INT(11) DEFAULT 0,
                    `published_at` DATETIME DEFAULT NULL,
                    `created_by` INT(11) DEFAULT NULL,
                    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
                    `updated_by` INT(11) DEFAULT NULL,
                    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    PRIMARY KEY (`id`),
                    KEY `idx_school_session` (`school_id`,`session_id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
            ",
            self::TABLE_EXAM_PAPERS => "
                CREATE TABLE IF NOT EXISTS `exam_papers` (
                    `id` INT(11) NOT NULL AUTO_INCREMENT,
                    `exam_id` INT(11) NOT NULL,
                    `school_id` INT(11) NOT NULL,
                    `session_id` INT(11) NOT NULL,
                    `class_id` INT(11) NOT NULL,
                    `section_id` INT(11) DEFAULT NULL,
                    `subject_id` INT(11) NOT NULL,
                    `exam_date` DATE NOT NULL,
                    `start_time` TIME NOT NULL,
                    `end_time` TIME NOT NULL,
                    `room` VARCHAR(100) DEFAULT NULL,
                    `total_marks` DECIMAL(6,2) DEFAULT 100,
                    `passing_marks` DECIMAL(6,2) DEFAULT 33,
                    `syllabus` TEXT DEFAULT NULL,
                    `notes` TEXT DEFAULT NULL,
                    `created_by` INT(11) DEFAULT NULL,
                    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
                    `updated_by` INT(11) DEFAULT NULL,
                    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    PRIMARY KEY (`id`),
                    KEY `idx_exam` (`exam_id`),
                    KEY `idx_timetable` (`school_id`,`session_id`,`class_id`,`section_id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
            ",
            self::TABLE_EXAM_INVIGILATORS => "
                CREATE TABLE IF NOT EXISTS `exam_invigilators` (
                    `id` INT(11) NOT NULL AUTO_INCREMENT,
                    `exam_paper_id` INT(11) NOT NULL,
                    `teacher_id` INT(11) NOT NULL,
                    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
                    PRIMARY KEY (`id`),
                    KEY `idx_exam_paper` (`exam_paper_id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
            ",
            self::TABLE_EXAM_ASSIGNMENTS => "
                CREATE TABLE IF NOT EXISTS `exam_student_assignments` (
                    `id` INT(11) NOT NULL AUTO_INCREMENT,
                    `exam_paper_id` INT(11) NOT NULL,
                    `student_id` INT(11) NOT NULL,
                    `seat_number` VARCHAR(50) DEFAULT NULL,
                    `row_number` VARCHAR(20) DEFAULT NULL,
                    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
                    PRIMARY KEY (`id`),
                    UNIQUE KEY `unique_assignment` (`exam_paper_id`,`student_id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
            ",
            self::TABLE_EXAM_RESULTS => "
                CREATE TABLE IF NOT EXISTS `exam_results` (
                    `id` INT(11) NOT NULL AUTO_INCREMENT,
                    `exam_id` INT(11) NOT NULL,
                    `exam_paper_id` INT(11) DEFAULT NULL,
                    `school_id` INT(11) NOT NULL,
                    `session_id` INT(11) NOT NULL,
                    `student_id` INT(11) NOT NULL,
                    `obtained_marks` DECIMAL(6,2) DEFAULT NULL,
                    `grade` VARCHAR(5) DEFAULT NULL,
                    `remarks` VARCHAR(255) DEFAULT NULL,
                    `is_absent` TINYINT(1) DEFAULT 0,
                    `added_by` INT(11) DEFAULT NULL,
                    `added_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
                    `updated_by` INT(11) DEFAULT NULL,
                    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    PRIMARY KEY (`id`),
                    UNIQUE KEY `idx_unique_result` (`exam_id`,`exam_paper_id`,`student_id`),
                    KEY `idx_exam_student` (`exam_id`,`student_id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
            ",
            self::TABLE_EXAM_TYPES => "
                CREATE TABLE IF NOT EXISTS `exam_types` (
                    `id` INT(11) NOT NULL AUTO_INCREMENT,
                    `school_id` INT(11) NOT NULL,
                    `name` VARCHAR(120) NOT NULL,
                    `code` VARCHAR(50) DEFAULT NULL,
                    `color` VARCHAR(20) DEFAULT NULL,
                    `description` TEXT DEFAULT NULL,
                    `default_duration` INT(11) DEFAULT NULL,
                    `is_active` TINYINT(1) DEFAULT 1,
                    `created_by` INT(11) DEFAULT NULL,
                    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
                    `updated_by` INT(11) DEFAULT NULL,
                    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    PRIMARY KEY (`id`),
                    KEY `idx_school_type` (`school_id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
            ",
            self::TABLE_EXAM_PATTERNS => "
                CREATE TABLE IF NOT EXISTS `exam_patterns` (
                    `id` INT(11) NOT NULL AUTO_INCREMENT,
                    `school_id` INT(11) NOT NULL,
                    `exam_type_id` INT(11) DEFAULT NULL,
                    `name` VARCHAR(150) NOT NULL,
                    `description` TEXT DEFAULT NULL,
                    `total_marks` DECIMAL(6,2) DEFAULT NULL,
                    `total_duration` INT(11) DEFAULT NULL,
                    `sections_json` LONGTEXT DEFAULT NULL,
                    `is_active` TINYINT(1) DEFAULT 1,
                    `created_by` INT(11) DEFAULT NULL,
                    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
                    `updated_by` INT(11) DEFAULT NULL,
                    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    PRIMARY KEY (`id`),
                    KEY `idx_school_pattern` (`school_id`),
                    KEY `idx_exam_type_pattern` (`exam_type_id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
            ",
            self::TABLE_EXAM_GRADING_SCHEMES => "
                CREATE TABLE IF NOT EXISTS `exam_grading_schemes` (
                    `id` INT(11) NOT NULL AUTO_INCREMENT,
                    `school_id` INT(11) NOT NULL,
                    `name` VARCHAR(150) NOT NULL,
                    `description` TEXT DEFAULT NULL,
                    `base_type` ENUM('percentage','marks','gpa') DEFAULT 'percentage',
                    `is_default` TINYINT(1) DEFAULT 0,
                    `rules_json` LONGTEXT DEFAULT NULL,
                    `created_by` INT(11) DEFAULT NULL,
                    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
                    `updated_by` INT(11) DEFAULT NULL,
                    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    PRIMARY KEY (`id`),
                    KEY `idx_school_scheme` (`school_id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
            ",
            self::TABLE_EXAM_PASSING_CRITERIA => "
                CREATE TABLE IF NOT EXISTS `exam_passing_criteria` (
                    `id` INT(11) NOT NULL AUTO_INCREMENT,
                    `school_id` INT(11) NOT NULL,
                    `exam_type_id` INT(11) DEFAULT NULL,
                    `class_id` INT(11) DEFAULT NULL,
                    `subject_id` INT(11) DEFAULT NULL,
                    `min_marks` DECIMAL(6,2) DEFAULT NULL,
                    `min_percentage` DECIMAL(5,2) DEFAULT NULL,
                    `min_grade` VARCHAR(10) DEFAULT NULL,
                    `notes` TEXT DEFAULT NULL,
                    `created_by` INT(11) DEFAULT NULL,
                    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
                    `updated_by` INT(11) DEFAULT NULL,
                    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    PRIMARY KEY (`id`),
                    KEY `idx_school_criteria` (`school_id`),
                    KEY `idx_exam_type_criteria` (`exam_type_id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
            ",
        ];

        foreach ($tables as $name => $sql) {
            $exists = $db->createCommand("SHOW TABLES LIKE :table")
                ->bindValue(':table', $name)
                ->queryOne();

            if (!$exists) {
                $db->createCommand($sql)->execute();
            }
        }

        self::ensureColumnExists(self::TABLE_EXAM_TYPES, 'code', "ALTER TABLE `exam_types` ADD COLUMN `code` VARCHAR(50) DEFAULT NULL AFTER `name`");
        self::ensureColumnExists(self::TABLE_EXAM_TYPES, 'color', "ALTER TABLE `exam_types` ADD COLUMN `color` VARCHAR(20) DEFAULT NULL AFTER `code`");
        self::ensureColumnExists(self::TABLE_EXAM_TYPES, 'description', "ALTER TABLE `exam_types` ADD COLUMN `description` TEXT DEFAULT NULL AFTER `color`");
        self::ensureColumnExists(self::TABLE_EXAM_TYPES, 'default_duration', "ALTER TABLE `exam_types` ADD COLUMN `default_duration` INT(11) DEFAULT NULL AFTER `description`");
        self::ensureColumnExists(self::TABLE_EXAM_TYPES, 'is_active', "ALTER TABLE `exam_types` ADD COLUMN `is_active` TINYINT(1) DEFAULT 1 AFTER `default_duration`");
        self::ensureColumnExists(self::TABLE_EXAM_TYPES, 'created_by', "ALTER TABLE `exam_types` ADD COLUMN `created_by` INT(11) DEFAULT NULL AFTER `is_active`");
        self::ensureColumnExists(self::TABLE_EXAM_TYPES, 'created_at', "ALTER TABLE `exam_types` ADD COLUMN `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP AFTER `created_by`");
        self::ensureColumnExists(self::TABLE_EXAM_TYPES, 'updated_by', "ALTER TABLE `exam_types` ADD COLUMN `updated_by` INT(11) DEFAULT NULL AFTER `created_at`");
        self::ensureColumnExists(self::TABLE_EXAM_TYPES, 'updated_at', "ALTER TABLE `exam_types` ADD COLUMN `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER `updated_by`");
        self::ensureColumnExists(self::TABLE_EXAM_PAPERS, 'subject_group_id', "ALTER TABLE `exam_papers` ADD COLUMN `subject_group_id` INT(11) DEFAULT NULL AFTER `subject_id`");
        self::ensureColumnExists(self::TABLE_EXAM_PAPERS, 'attachments_json', "ALTER TABLE `exam_papers` ADD COLUMN `attachments_json` JSON NULL AFTER `notes`");

        self::ensureColumnExists(self::TABLE_EXAM_PATTERNS, 'school_id', "ALTER TABLE `exam_patterns` ADD COLUMN `school_id` INT(11) NOT NULL AFTER `id`");
        self::ensureColumnExists(self::TABLE_EXAM_PATTERNS, 'exam_type_id', "ALTER TABLE `exam_patterns` ADD COLUMN `exam_type_id` INT(11) DEFAULT NULL AFTER `school_id`");
        self::ensureColumnExists(self::TABLE_EXAM_PATTERNS, 'description', "ALTER TABLE `exam_patterns` ADD COLUMN `description` TEXT DEFAULT NULL AFTER `name`");
        self::ensureColumnExists(self::TABLE_EXAM_PATTERNS, 'total_marks', "ALTER TABLE `exam_patterns` ADD COLUMN `total_marks` DECIMAL(6,2) DEFAULT NULL AFTER `description`");
        self::ensureColumnExists(self::TABLE_EXAM_PATTERNS, 'total_duration', "ALTER TABLE `exam_patterns` ADD COLUMN `total_duration` INT(11) DEFAULT NULL AFTER `total_marks`");
        self::ensureColumnExists(self::TABLE_EXAM_PATTERNS, 'sections_json', "ALTER TABLE `exam_patterns` ADD COLUMN `sections_json` LONGTEXT DEFAULT NULL AFTER `total_duration`");
        self::ensureColumnExists(self::TABLE_EXAM_PATTERNS, 'is_active', "ALTER TABLE `exam_patterns` ADD COLUMN `is_active` TINYINT(1) DEFAULT 1 AFTER `sections_json`");
        self::ensureColumnExists(self::TABLE_EXAM_PATTERNS, 'created_by', "ALTER TABLE `exam_patterns` ADD COLUMN `created_by` INT(11) DEFAULT NULL AFTER `is_active`");
        self::ensureColumnExists(self::TABLE_EXAM_PATTERNS, 'created_at', "ALTER TABLE `exam_patterns` ADD COLUMN `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP AFTER `created_by`");
        self::ensureColumnExists(self::TABLE_EXAM_PATTERNS, 'updated_by', "ALTER TABLE `exam_patterns` ADD COLUMN `updated_by` INT(11) DEFAULT NULL AFTER `created_at`");
        self::ensureColumnExists(self::TABLE_EXAM_PATTERNS, 'updated_at', "ALTER TABLE `exam_patterns` ADD COLUMN `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER `updated_by`");

        self::ensureColumnExists(self::TABLE_EXAM_GRADING_SCHEMES, 'description', "ALTER TABLE `exam_grading_schemes` ADD COLUMN `description` TEXT DEFAULT NULL AFTER `name`");
        self::ensureColumnExists(self::TABLE_EXAM_GRADING_SCHEMES, 'base_type', "ALTER TABLE `exam_grading_schemes` ADD COLUMN `base_type` ENUM('percentage','marks','gpa') DEFAULT 'percentage' AFTER `description`");
        self::ensureColumnExists(self::TABLE_EXAM_GRADING_SCHEMES, 'is_default', "ALTER TABLE `exam_grading_schemes` ADD COLUMN `is_default` TINYINT(1) DEFAULT 0 AFTER `base_type`");
        self::ensureColumnExists(self::TABLE_EXAM_GRADING_SCHEMES, 'rules_json', "ALTER TABLE `exam_grading_schemes` ADD COLUMN `rules_json` LONGTEXT DEFAULT NULL AFTER `is_default`");
        self::ensureColumnExists(self::TABLE_EXAM_GRADING_SCHEMES, 'created_by', "ALTER TABLE `exam_grading_schemes` ADD COLUMN `created_by` INT(11) DEFAULT NULL AFTER `rules_json`");
        self::ensureColumnExists(self::TABLE_EXAM_GRADING_SCHEMES, 'created_at', "ALTER TABLE `exam_grading_schemes` ADD COLUMN `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP AFTER `created_by`");
        self::ensureColumnExists(self::TABLE_EXAM_GRADING_SCHEMES, 'updated_by', "ALTER TABLE `exam_grading_schemes` ADD COLUMN `updated_by` INT(11) DEFAULT NULL AFTER `created_at`");
        self::ensureColumnExists(self::TABLE_EXAM_GRADING_SCHEMES, 'updated_at', "ALTER TABLE `exam_grading_schemes` ADD COLUMN `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER `updated_by`");

        self::ensureColumnExists(self::TABLE_EXAM_PASSING_CRITERIA, 'exam_type_id', "ALTER TABLE `exam_passing_criteria` ADD COLUMN `exam_type_id` INT(11) DEFAULT NULL AFTER `school_id`");
        self::ensureColumnExists(self::TABLE_EXAM_PASSING_CRITERIA, 'class_id', "ALTER TABLE `exam_passing_criteria` ADD COLUMN `class_id` INT(11) DEFAULT NULL AFTER `exam_type_id`");
        self::ensureColumnExists(self::TABLE_EXAM_PASSING_CRITERIA, 'subject_id', "ALTER TABLE `exam_passing_criteria` ADD COLUMN `subject_id` INT(11) DEFAULT NULL AFTER `class_id`");
        self::ensureColumnExists(self::TABLE_EXAM_PASSING_CRITERIA, 'min_marks', "ALTER TABLE `exam_passing_criteria` ADD COLUMN `min_marks` DECIMAL(6,2) DEFAULT NULL AFTER `subject_id`");
        self::ensureColumnExists(self::TABLE_EXAM_PASSING_CRITERIA, 'min_percentage', "ALTER TABLE `exam_passing_criteria` ADD COLUMN `min_percentage` DECIMAL(5,2) DEFAULT NULL AFTER `min_marks`");
        self::ensureColumnExists(self::TABLE_EXAM_PASSING_CRITERIA, 'min_grade', "ALTER TABLE `exam_passing_criteria` ADD COLUMN `min_grade` VARCHAR(10) DEFAULT NULL AFTER `min_percentage`");
        self::ensureColumnExists(self::TABLE_EXAM_PASSING_CRITERIA, 'notes', "ALTER TABLE `exam_passing_criteria` ADD COLUMN `notes` TEXT DEFAULT NULL AFTER `min_grade`");
        self::ensureColumnExists(self::TABLE_EXAM_PASSING_CRITERIA, 'created_by', "ALTER TABLE `exam_passing_criteria` ADD COLUMN `created_by` INT(11) DEFAULT NULL AFTER `notes`");
        self::ensureColumnExists(self::TABLE_EXAM_PASSING_CRITERIA, 'created_at', "ALTER TABLE `exam_passing_criteria` ADD COLUMN `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP AFTER `created_by`");
        self::ensureColumnExists(self::TABLE_EXAM_PASSING_CRITERIA, 'updated_by', "ALTER TABLE `exam_passing_criteria` ADD COLUMN `updated_by` INT(11) DEFAULT NULL AFTER `created_at`");
        self::ensureColumnExists(self::TABLE_EXAM_PASSING_CRITERIA, 'updated_at', "ALTER TABLE `exam_passing_criteria` ADD COLUMN `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER `updated_by`");

        self::normalizeExamTypesTable();
    }

    public static function getSeedConfigurationScripts(int $schoolId, int $sessionId, ?int $userId = null): array
    {
        $db = Yii::$app->db;

        $createdBy = $userId ?: null;

        $classRow = $db->createCommand("
            SELECT id, class_name
            FROM classes
            WHERE school_id = :school_id
            ORDER BY id ASC
            LIMIT 1
        ")->bindValue(':school_id', $schoolId)->queryOne();

        $classId = $classRow['id'] ?? null;
        $classLabel = $classRow['class_name'] ?? null;

        $sectionRow = $classId ? $db->createCommand("
            SELECT id, section_name
            FROM sections
            WHERE class_id = :class_id
            ORDER BY id ASC
            LIMIT 1
        ")->bindValue(':class_id', $classId)->queryOne() : null;

        $sectionId = $sectionRow['id'] ?? null;

        $subjectRow = $db->createCommand("
            SELECT id, subject_name
            FROM subjects
            WHERE school_id = :school_id
            ORDER BY id ASC
            LIMIT 1
        ")->bindValue(':school_id', $schoolId)->queryOne();

        $subjectId = $subjectRow['id'] ?? null;
        $subjectLabel = $subjectRow['subject_name'] ?? null;

        $examTypesScripts = [
            [
                'sql' => "
INSERT INTO exam_types (school_id, name, code, color, description, default_duration, is_active, created_by)
SELECT :school_id, :name, :code, :color, :description, :default_duration, 1, :created_by
FROM DUAL
WHERE NOT EXISTS (
    SELECT 1 FROM exam_types WHERE school_id = :school_id AND code = :code
);",
                'params' => [
                    ':school_id' => $schoolId,
                    ':name' => 'Mid Term Assessment',
                    ':code' => 'MID',
                    ':color' => '#2563EB',
                    ':description' => 'Mid-year comprehensive assessment.',
                    ':default_duration' => 120,
                    ':created_by' => $createdBy,
                ],
            ],
            [
                'sql' => "
INSERT INTO exam_types (school_id, name, code, color, description, default_duration, is_active, created_by)
SELECT :school_id, :name, :code, :color, :description, :default_duration, 1, :created_by
FROM DUAL
WHERE NOT EXISTS (
    SELECT 1 FROM exam_types WHERE school_id = :school_id AND code = :code
);",
                'params' => [
                    ':school_id' => $schoolId,
                    ':name' => 'Final Examination',
                    ':code' => 'FIN',
                    ':color' => '#0EA5E9',
                    ':description' => 'End-of-year finals with theory and practicals.',
                    ':default_duration' => 180,
                    ':created_by' => $createdBy,
                ],
            ],
            [
                'sql' => "
INSERT INTO exam_types (school_id, name, code, color, description, default_duration, is_active, created_by)
SELECT :school_id, :name, :code, :color, :description, :default_duration, 1, :created_by
FROM DUAL
WHERE NOT EXISTS (
    SELECT 1 FROM exam_types WHERE school_id = :school_id AND code = :code
);",
                'params' => [
                    ':school_id' => $schoolId,
                    ':name' => 'Unit Test',
                    ':code' => 'UT',
                    ':color' => '#22C55E',
                    ':description' => 'Short-format unit completion check.',
                    ':default_duration' => 60,
                    ':created_by' => $createdBy,
                ],
            ],
        ];

        $standardPatternSections = json_encode([
            ['name' => 'Section A', 'type' => 'Objective', 'weightage' => 30, 'questions' => 30],
            ['name' => 'Section B', 'type' => 'Short Answer', 'weightage' => 40, 'questions' => 8],
            ['name' => 'Section C', 'type' => 'Essay', 'weightage' => 30, 'questions' => 2],
        ], JSON_UNESCAPED_UNICODE);

        $finalPatternSections = json_encode([
            ['name' => 'Part I', 'type' => 'MCQ', 'weightage' => 40, 'questions' => 40],
            ['name' => 'Part II', 'type' => 'Problem Solving', 'weightage' => 60, 'questions' => 6],
            ['name' => 'Part III', 'type' => 'Project Viva', 'weightage' => 50, 'questions' => 1],
        ], JSON_UNESCAPED_UNICODE);

        $examPatternScripts = [
            [
                'sql' => "
INSERT INTO exam_patterns (school_id, exam_type_id, name, description, total_marks, total_duration, sections_json, is_active, created_by)
SELECT :school_id,
       et.id,
       :name,
       :description,
       :total_marks,
       :total_duration,
       :sections_json,
       1,
       :created_by
FROM exam_types et
WHERE et.school_id = :school_id
  AND et.code = :exam_type_code
  AND NOT EXISTS (
      SELECT 1 FROM exam_patterns ep
      WHERE ep.school_id = :school_id
        AND ep.name = :name
  )
LIMIT 1;",
                'params' => [
                    ':school_id' => $schoolId,
                    ':name' => 'Standard Theory Pattern',
                    ':description' => 'Descriptive written exam with essays and short answers.',
                    ':total_marks' => 100,
                    ':total_duration' => 180,
                    ':sections_json' => $standardPatternSections,
                    ':created_by' => $createdBy,
                    ':exam_type_code' => 'MID',
                ],
            ],
            [
                'sql' => "
INSERT INTO exam_patterns (school_id, exam_type_id, name, description, total_marks, total_duration, sections_json, is_active, created_by)
SELECT :school_id,
       et.id,
       :name,
       :description,
       :total_marks,
       :total_duration,
       :sections_json,
       1,
       :created_by
FROM exam_types et
WHERE et.school_id = :school_id
  AND et.code = :exam_type_code
  AND NOT EXISTS (
      SELECT 1 FROM exam_patterns ep
      WHERE ep.school_id = :school_id
        AND ep.name = :name
  )
LIMIT 1;",
                'params' => [
                    ':school_id' => $schoolId,
                    ':name' => 'Comprehensive Final Pattern',
                    ':description' => 'Mixed format final examination.',
                    ':total_marks' => 150,
                    ':total_duration' => 210,
                    ':sections_json' => $finalPatternSections,
                    ':created_by' => $createdBy,
                    ':exam_type_code' => 'FIN',
                ],
            ],
        ];

        $gradingSchemeScripts = [
            [
                'sql' => "
INSERT INTO exam_grading_schemes (school_id, name, description, base_type, is_default, rules_json, created_by)
SELECT :school_id, :name, :description, :base_type, :is_default, :rules_json, :created_by
FROM DUAL
WHERE NOT EXISTS (
    SELECT 1 FROM exam_grading_schemes
    WHERE school_id = :school_id AND name = :name
);",
                'params' => [
                    ':school_id' => $schoolId,
                    ':name' => 'CBSE Grade Scale',
                    ':description' => 'Standard 9-point CBSE grading scale.',
                    ':base_type' => 'percentage',
                    ':is_default' => 1,
                    ':rules_json' => json_encode([
                        ['grade' => 'A1', 'min' => 91, 'max' => 100, 'grade_point' => 10],
                        ['grade' => 'A2', 'min' => 81, 'max' => 90, 'grade_point' => 9],
                        ['grade' => 'B1', 'min' => 71, 'max' => 80, 'grade_point' => 8],
                        ['grade' => 'B2', 'min' => 61, 'max' => 70, 'grade_point' => 7],
                        ['grade' => 'C1', 'min' => 51, 'max' => 60, 'grade_point' => 6],
                        ['grade' => 'C2', 'min' => 41, 'max' => 50, 'grade_point' => 5],
                        ['grade' => 'D', 'min' => 33, 'max' => 40, 'grade_point' => 4],
                        ['grade' => 'E', 'min' => 0, 'max' => 32, 'grade_point' => 0],
                    ], JSON_UNESCAPED_UNICODE),
                    ':created_by' => $createdBy,
                ],
            ],
            [
                'sql' => "
INSERT INTO exam_grading_schemes (school_id, name, description, base_type, is_default, rules_json, created_by)
SELECT :school_id, :name, :description, :base_type, :is_default, :rules_json, :created_by
FROM DUAL
WHERE NOT EXISTS (
    SELECT 1 FROM exam_grading_schemes
    WHERE school_id = :school_id AND name = :name
);",
                'params' => [
                    ':school_id' => $schoolId,
                    ':name' => 'GPA Conversion Scale',
                    ':description' => 'Maps percentage ranges to GPA for university reporting.',
                    ':base_type' => 'percentage',
                    ':is_default' => 0,
                    ':rules_json' => json_encode([
                        ['grade' => '4.0', 'min' => 85, 'max' => 100],
                        ['grade' => '3.5', 'min' => 75, 'max' => 84],
                        ['grade' => '3.0', 'min' => 65, 'max' => 74],
                        ['grade' => '2.5', 'min' => 55, 'max' => 64],
                        ['grade' => '2.0', 'min' => 45, 'max' => 54],
                        ['grade' => '1.5', 'min' => 35, 'max' => 44],
                        ['grade' => '0.0', 'min' => 0, 'max' => 34],
                    ], JSON_UNESCAPED_UNICODE),
                    ':created_by' => $createdBy,
                ],
            ],
        ];

        $passingCriteriaScripts = [
            [
                'sql' => "
INSERT INTO exam_passing_criteria (school_id, exam_type_id, class_id, subject_id, min_marks, min_percentage, min_grade, notes, created_by)
SELECT :school_id, et.id, NULL, NULL, :min_marks, :min_percentage, :min_grade, :notes, :created_by
FROM exam_types et
WHERE et.school_id = :school_id
  AND et.code = :exam_type_code
  AND NOT EXISTS (
      SELECT 1
      FROM exam_passing_criteria epc
      WHERE epc.school_id = :school_id
        AND epc.exam_type_id = et.id
        AND epc.class_id IS NULL
        AND (epc.subject_id IS NULL OR epc.subject_id = 0)
  )
LIMIT 1;",
                'params' => [
                    ':school_id' => $schoolId,
                    ':min_marks' => 35.00,
                    ':min_percentage' => 35.00,
                    ':min_grade' => 'D',
                    ':notes' => 'Minimum criteria for all classes during mid terms.',
                    ':created_by' => $createdBy,
                    ':exam_type_code' => 'MID',
                ],
            ],
        ];

        if ($classId && $subjectId) {
            $passingCriteriaScripts[] = [
                'sql' => "
INSERT INTO exam_passing_criteria (school_id, exam_type_id, class_id, subject_id, min_marks, min_percentage, min_grade, notes, created_by)
SELECT :school_id, et.id, :class_id, :subject_id, :min_marks, :min_percentage, :min_grade, :notes, :created_by
FROM exam_types et
WHERE et.school_id = :school_id
  AND et.code = :exam_type_code
  AND NOT EXISTS (
      SELECT 1
      FROM exam_passing_criteria epc
      WHERE epc.school_id = :school_id
        AND epc.exam_type_id = et.id
        AND epc.class_id = :class_id
        AND epc.subject_id = :subject_id
  )
LIMIT 1;",
                'params' => [
                    ':school_id' => $schoolId,
                    ':class_id' => $classId,
                    ':subject_id' => $subjectId,
                    ':min_marks' => 45.00,
                    ':min_percentage' => 45.00,
                    ':min_grade' => 'C2',
                    ':notes' => sprintf(
                        'Class-specific requirement%s for finals%s.',
                        $classLabel ? " for {$classLabel}" : '',
                        $subjectLabel ? " in {$subjectLabel}" : ''
                    ),
                    ':created_by' => $createdBy,
                    ':exam_type_code' => 'FIN',
                ],
            ];
        }

        $examCalendarScripts = [];
        $examCalendarDescription = 'Creates a sample scheduled exam and paper for the calendar.';

        $examCalendarScripts[] = [
            'sql' => "
INSERT INTO exams (school_id, session_id, name, description, exam_type, start_date, end_date, status, total_papers, created_by)
SELECT :school_id, :session_id, :name, :description, :exam_type, DATE_ADD(CURRENT_DATE(), INTERVAL 14 DAY), DATE_ADD(CURRENT_DATE(), INTERVAL 14 DAY), 'scheduled', 1, :created_by
FROM DUAL
WHERE NOT EXISTS (
    SELECT 1 FROM exams
    WHERE school_id = :school_id
      AND session_id = :session_id
      AND name = :name
);",
            'params' => [
                ':school_id' => $schoolId,
                ':session_id' => $sessionId,
                ':name' => 'Mid Term Mock Exam',
                ':description' => 'Seeded exam for calendar demonstration.',
                ':exam_type' => 'MID',
                ':created_by' => $createdBy,
            ],
        ];

        if ($classId && $subjectId) {
            $examCalendarScripts[] = [
                'sql' => "
INSERT INTO exam_papers (exam_id, school_id, session_id, class_id, section_id, subject_id, exam_date, start_time, end_time, room, total_marks, passing_marks, created_by)
SELECT e.id, :school_id, :session_id, :class_id, :section_id, :subject_id,
       DATE_ADD(CURRENT_DATE(), INTERVAL 14 DAY), '09:00:00', '12:00:00',
       :room, 100, 35, :created_by
FROM exams e
WHERE e.school_id = :school_id
  AND e.session_id = :session_id
  AND e.name = :exam_name
  AND NOT EXISTS (
      SELECT 1 FROM exam_papers ep
      WHERE ep.school_id = :school_id
        AND ep.session_id = :session_id
        AND ep.exam_id = e.id
        AND ep.subject_id = :subject_id
  )
LIMIT 1;",
                'params' => [
                    ':school_id' => $schoolId,
                    ':session_id' => $sessionId,
                    ':class_id' => $classId,
                    ':section_id' => $sectionId,
                    ':subject_id' => $subjectId,
                    ':room' => 'Main Hall',
                    ':created_by' => $createdBy,
                    ':exam_name' => 'Mid Term Mock Exam',
                ],
            ];
        } else {
            $examCalendarDescription .= ' (Requires at least one class and subject to create the exam paper.)';
        }

        $scripts = [
            'exam_types_starter' => [
                'label' => 'Exam Types Starter Pack',
                'description' => 'Creates Mid Term, Final, and Unit Test exam types if they do not already exist.',
                'statements' => $examTypesScripts,
            ],
            'exam_patterns_bundle' => [
                'label' => 'Default Exam Patterns',
                'description' => 'Adds baseline theory and final exam patterns linked to the exam types.',
                'statements' => $examPatternScripts,
            ],
            'grading_scheme_defaults' => [
                'label' => 'Default Grading Schemes',
                'description' => 'Installs two grading schemes: CBSE scale and GPA conversion.',
                'statements' => $gradingSchemeScripts,
            ],
            'passing_criteria_baseline' => [
                'label' => 'Baseline Passing Criteria',
                'description' => $classId && $subjectId
                    ? sprintf(
                        'Defines general and class-specific passing thresholds%s%s.',
                        $classLabel ? " for {$classLabel}" : '',
                        $subjectLabel ? " in {$subjectLabel}" : ''
                    )
                    : 'Defines a general school-wide passing threshold for Mid Term assessments.',
                'statements' => $passingCriteriaScripts,
            ],
            'exam_calendar_sample' => [
                'label' => 'Sample Exam Calendar Entry',
                'description' => $examCalendarDescription,
                'statements' => $examCalendarScripts,
            ],
        ];

        foreach ($scripts as $key => $definition) {
            $previews = [];
            $statementsPreview = [];
            foreach ($definition['statements'] as $statement) {
                $formatted = self::formatSqlPreview($statement['sql'], $statement['params'] ?? []);
                $previews[] = $formatted;
                $statementsPreview[] = $formatted;
            }
            $scripts[$key]['preview'] = trim(implode("\n\n", array_filter($previews)));
            $scripts[$key]['statementsPreview'] = $statementsPreview;
            $scripts[$key]['canRun'] = !empty($definition['statements']);
        }

        return $scripts;
    }

    public static function getDashboardStats(int $schoolId, int $sessionId): array
    {
        $db = Yii::$app->db;

        $stats = [
            'exams_total' => 0,
            'exams_scheduled' => 0,
            'exams_completed' => 0,
            'exams_evaluations' => 0,
            'results_published' => 0,
            'papers_today' => 0,
        ];

        try {
            $stats['exams_total'] = (int)$db->createCommand("
                SELECT COUNT(*) FROM exams
                WHERE school_id = :school_id AND session_id = :session_id
            ")->bindValues([':school_id' => $schoolId, ':session_id' => $sessionId])->queryScalar();

            $stats['exams_scheduled'] = (int)$db->createCommand("
                SELECT COUNT(*) FROM exams
                WHERE school_id = :school_id AND session_id = :session_id
                  AND status IN ('scheduled','ongoing')
            ")->bindValues([':school_id' => $schoolId, ':session_id' => $sessionId])->queryScalar();

            $stats['exams_completed'] = (int)$db->createCommand("
                SELECT COUNT(*) FROM exams
                WHERE school_id = :school_id AND session_id = :session_id
                  AND status = 'completed'
            ")->bindValues([':school_id' => $schoolId, ':session_id' => $sessionId])->queryScalar();

            $stats['exams_evaluations'] = (int)$db->createCommand("
                SELECT COUNT(*) FROM exams
                WHERE school_id = :school_id AND session_id = :session_id
                  AND status = 'evaluations'
            ")->bindValues([':school_id' => $schoolId, ':session_id' => $sessionId])->queryScalar();

            $stats['results_published'] = (int)$db->createCommand("
                SELECT COUNT(*) FROM exams
                WHERE school_id = :school_id AND session_id = :session_id
                  AND published_at IS NOT NULL
            ")->bindValues([':school_id' => $schoolId, ':session_id' => $sessionId])->queryScalar();

            $stats['papers_today'] = (int)$db->createCommand("
                SELECT COUNT(*) FROM exam_papers ep
                INNER JOIN exams e ON ep.exam_id = e.id
                WHERE e.school_id = :school_id
                  AND e.session_id = :session_id
                  AND ep.exam_date = CURRENT_DATE()
            ")->bindValues([':school_id' => $schoolId, ':session_id' => $sessionId])->queryScalar();
        } catch (\Exception $e) {
            Yii::error('Failed to compute exam stats: ' . $e->getMessage(), __METHOD__);
        }

        return $stats;
    }

    public static function getUpcomingExams(int $schoolId, int $sessionId, int $limit = 5): array
    {
        try {
            return Yii::$app->db->createCommand("
                SELECT e.*, COUNT(ep.id) AS paper_count,
                       MIN(ep.exam_date) AS next_paper_date
                FROM exams e
                LEFT JOIN exam_papers ep
                  ON e.id = ep.exam_id
                 AND ep.school_id = e.school_id
                 AND ep.session_id = e.session_id
                WHERE e.school_id = :school_id
                  AND e.session_id = :session_id
                  AND (ep.exam_date >= CURRENT_DATE() OR ep.exam_date IS NULL)
                GROUP BY e.id
                ORDER BY next_paper_date ASC
                LIMIT :limit
            ")->bindValues([
                ':school_id' => $schoolId,
                ':session_id' => $sessionId,
                ':limit' => $limit
            ])->queryAll();
        } catch (\Exception $e) {
            Yii::error('Failed to fetch upcoming exams: ' . $e->getMessage(), __METHOD__);
            return [];
        }
    }

    public static function getRecentResults(int $schoolId, int $sessionId, int $limit = 10): array
    {
        try {
            return Yii::$app->db->createCommand("
                SELECT er.*, e.name AS exam_name, ep.exam_date, ep.total_marks,
                       s.admission_no as student_id_code, s.class_id, s.section_id,
                       CONCAT(stu.first_name, ' ', stu.last_name) AS student_name,
                       sub.subject_name,
                       c.class_name, sec.section_name
                FROM exam_results er
                LEFT JOIN exams e ON er.exam_id = e.id
                LEFT JOIN exam_papers ep ON er.exam_paper_id = ep.id
                LEFT JOIN students s ON er.student_id = s.student_id
                LEFT JOIN system_users stu ON s.student_id = stu.referance AND stu.role_id=4
                LEFT JOIN subjects sub ON ep.subject_id = sub.id
                LEFT JOIN classes c ON s.class_id = c.id
                LEFT JOIN sections sec ON s.section_id = sec.id
                WHERE er.school_id = :school_id
                  AND er.session_id = :session_id
                ORDER BY er.added_at DESC
                LIMIT :limit
            ")->bindValues([
                ':school_id' => $schoolId,
                ':session_id' => $sessionId,
                ':limit' => $limit
            ])->queryAll();
        } catch (\Exception $e) {
            Yii::error('Failed to fetch recent results: ' . $e->getMessage(), __METHOD__);
            return [];
        }
    }

    public static function getTopPerformers(int $schoolId, int $sessionId, int $limit = 5): array
    {
        try {
            $performers = Yii::$app->db->createCommand("
                SELECT er.student_id,
                       CONCAT(su.first_name, ' ', su.last_name) AS student_name,
                       AVG(er.obtained_marks) AS avg_marks,
                       SUM(er.obtained_marks) AS total_obtained_marks,
                       SUM(ep.total_marks) AS total_max_marks,
                       COUNT(DISTINCT er.exam_id) AS exams_count,
                       COUNT(DISTINCT er.exam_paper_id) AS papers_count
                FROM exam_results er
                LEFT JOIN exam_papers ep ON er.exam_paper_id = ep.id
                INNER JOIN students st ON er.student_id = st.student_id
                INNER JOIN system_users su ON st.student_id = su.referance AND su.role_id=4
                WHERE er.school_id = :school_id
                  AND er.session_id = :session_id
                  AND er.obtained_marks IS NOT NULL
                GROUP BY er.student_id
                ORDER BY avg_marks DESC
                LIMIT :limit
            ")->bindValues([
                ':school_id' => $schoolId,
                ':session_id' => $sessionId,
                ':limit' => $limit
            ])->queryAll();

            // Calculate percentage for each performer
            foreach ($performers as &$performer) {
                $totalMax = (float)($performer['total_max_marks'] ?? 0);
                $totalObtained = (float)($performer['total_obtained_marks'] ?? 0);
                $performer['percentage'] = $totalMax > 0 ? round(($totalObtained / $totalMax) * 100, 2) : 0;
            }

            return $performers;
        } catch (\Exception $e) {
            Yii::error('Failed to fetch top performers: ' . $e->getMessage(), __METHOD__);
            return [];
        }
    }

    public static function getTopPerformersByExam(int $schoolId, int $sessionId, int $examId, int $limit = 5): array
    {
        try {
            $performers = Yii::$app->db->createCommand("
                SELECT er.student_id,
                       er.exam_paper_id,
                       ep.subject_id,
                       (SELECT s.subject_name FROM subjects s WHERE s.id = ep.subject_id) as subject_name,
                       CONCAT(su.first_name, ' ', su.last_name) AS student_name,
                       er.obtained_marks,
                       ep.total_marks AS max_marks,
                       (er.obtained_marks / ep.total_marks * 100) AS percentage
                FROM exam_results er
                LEFT JOIN exam_papers ep ON er.exam_paper_id = ep.id
                INNER JOIN students st ON er.student_id = st.student_id
                INNER JOIN system_users su ON st.student_id = su.referance AND su.role_id=4
                WHERE er.school_id = :school_id
                  AND er.session_id = :session_id
                  AND er.exam_id = :exam_id
                  AND er.obtained_marks IS NOT NULL
                  AND er.is_absent = 0
                ORDER BY er.obtained_marks DESC, percentage DESC
                LIMIT :limit
            ")->bindValues([
                ':school_id' => $schoolId,
                ':session_id' => $sessionId,
                ':exam_id' => $examId,
                ':limit' => $limit
            ])->queryAll();

            // Format the results
            foreach ($performers as &$performer) {
                $performer['obtained_marks'] = (float)($performer['obtained_marks'] ?? 0);
                $performer['max_marks'] = (float)($performer['max_marks'] ?? 0);
                $performer['percentage'] = (float)($performer['percentage'] ?? 0);
            }

            return $performers;
        } catch (\Exception $e) {
            Yii::error('Failed to fetch top performers by exam: ' . $e->getMessage(), __METHOD__);
            return [];
        }
    }

    public static function getExamTypes(int $schoolId): array
    {
        return Yii::$app->db->createCommand("
            SELECT * FROM exam_types
            WHERE school_id = :school_id
            ORDER BY is_active DESC, name ASC
        ")->bindValue(':school_id', $schoolId)->queryAll() ?: [];
    }

    public static function saveExamType(int $schoolId, ?int $userId, array $data): array
    {
        $db = Yii::$app->db;
        $typeId = $data['id'] ?? null;

        $payload = [
            'school_id' => $schoolId,
            'name' => trim((string)($data['name'] ?? '')),
            'code' => trim((string)($data['code'] ?? '')) ?: null,
            'color' => trim((string)($data['color'] ?? '')) ?: null,
            'description' => trim((string)($data['description'] ?? '')) ?: null,
            'default_duration' => $data['default_duration'] !== '' ? (int)$data['default_duration'] : null,
            'is_active' => !empty($data['is_active']) ? 1 : 0,
            'updated_by' => $userId,
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        if ($payload['name'] === '') {
            throw new BadRequestHttpException('Exam type name is required.');
        }

        if ($typeId) {
            $db->createCommand()->update(self::TABLE_EXAM_TYPES, $payload, [
                'id' => $typeId,
                'school_id' => $schoolId,
            ])->execute();
        } else {
            $payload['created_by'] = $userId;
            $payload['created_at'] = date('Y-m-d H:i:s');
            $db->createCommand()->insert(self::TABLE_EXAM_TYPES, $payload)->execute();
            $typeId = (int)$db->getLastInsertID();
        }

        return Yii::$app->db->createCommand("
            SELECT * FROM exam_types WHERE id = :id
        ")->bindValue(':id', $typeId)->queryOne() ?: [];
    }

    public static function deleteExamType(int $schoolId, int $typeId): void
    {
        Yii::$app->db->createCommand()->delete(self::TABLE_EXAM_TYPES, [
            'id' => $typeId,
            'school_id' => $schoolId,
        ])->execute();
    }

    public static function getExamPatterns(int $schoolId): array
    {
        $patterns = Yii::$app->db->createCommand("
            SELECT ep.*, et.name AS exam_type_name
            FROM exam_patterns ep
            LEFT JOIN exam_types et ON ep.exam_type_id = et.id
            WHERE ep.school_id = :school_id
            ORDER BY ep.created_at DESC
        ")->bindValue(':school_id', $schoolId)->queryAll() ?: [];

        foreach ($patterns as &$pattern) {
            $pattern['sections'] = self::decodeJson($pattern['sections_json']);
        }

        return $patterns;
    }

    public static function saveExamPattern(int $schoolId, ?int $userId, array $data): array
    {
        $db = Yii::$app->db;
        $patternId = $data['id'] ?? null;

        $sections = $data['sections'] ?? [];
        if (is_string($sections)) {
            $decoded = json_decode($sections, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $sections = $decoded;
            }
        }

        $payload = [
            'school_id' => $schoolId,
            'exam_type_id' => $data['exam_type_id'] ? (int)$data['exam_type_id'] : null,
            'name' => trim((string)($data['name'] ?? '')),
            'description' => trim((string)($data['description'] ?? '')) ?: null,
            'total_marks' => $data['total_marks'] !== '' ? (float)$data['total_marks'] : null,
            'total_duration' => $data['total_duration'] !== '' ? (int)$data['total_duration'] : null,
            'sections_json' =>
            $sections ? json_encode(array_values($sections), JSON_UNESCAPED_UNICODE) : null,
            'is_active' => !empty($data['is_active']) ? 1 : 0,
            'updated_by' => $userId,
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        if ($payload['name'] === '') {
            throw new BadRequestHttpException('Exam pattern name is required.');
        }

        if ($patternId) {
            $db->createCommand()->update(self::TABLE_EXAM_PATTERNS, $payload, [
                'id' => $patternId,
                'school_id' => $schoolId,
            ])->execute();
        } else {
            $payload['created_by'] = $userId;
            $payload['created_at'] = date('Y-m-d H:i:s');
            $db->createCommand()->insert(self::TABLE_EXAM_PATTERNS, $payload)->execute();
            $patternId = (int)$db->getLastInsertID();
        }

        $pattern = Yii::$app->db->createCommand("
            SELECT ep.*, et.name AS exam_type_name
            FROM exam_patterns ep
            LEFT JOIN exam_types et ON ep.exam_type_id = et.id
            WHERE ep.id = :id
        ")->bindValue(':id', $patternId)->queryOne() ?: [];

        if ($pattern) {
            $pattern['sections'] = self::decodeJson($pattern['sections_json']);
        }

        return $pattern;
    }

    public static function deleteExamPattern(int $schoolId, int $patternId): void
    {
        Yii::$app->db->createCommand()->delete(self::TABLE_EXAM_PATTERNS, [
            'id' => $patternId,
            'school_id' => $schoolId,
        ])->execute();
    }

    public static function getGradingSchemes(int $schoolId): array
    {
        $schemes = Yii::$app->db->createCommand("
            SELECT * FROM exam_grading_schemes
            WHERE school_id = :school_id
            ORDER BY is_default DESC, name ASC
        ")->bindValue(':school_id', $schoolId)->queryAll() ?: [];

        foreach ($schemes as &$scheme) {
            $scheme['rules'] = self::decodeJson($scheme['rules_json']);
        }

        return $schemes;
    }

    public static function saveGradingScheme(int $schoolId, ?int $userId, array $data): array
    {
        $db = Yii::$app->db;
        $schemeId = $data['id'] ?? null;

        $rules = $data['rules'] ?? [];
        if (is_string($rules)) {
            $decoded = json_decode($rules, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $rules = $decoded;
            }
        }

        $payload = [
            'school_id' => $schoolId,
            'name' => trim((string)($data['name'] ?? '')),
            'description' => trim((string)($data['description'] ?? '')) ?: null,
            'base_type' => in_array($data['base_type'] ?? 'percentage', ['percentage', 'marks', 'gpa'], true)
                ? $data['base_type'] : 'percentage',
            'is_default' => !empty($data['is_default']) ? 1 : 0,
            'rules_json' => $rules ? json_encode(array_values($rules), JSON_UNESCAPED_UNICODE) : null,
            'updated_by' => $userId,
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        if ($payload['name'] === '') {
            throw new BadRequestHttpException('Grading scheme name is required.');
        }

        if ($payload['is_default']) {
            $db->createCommand()->update(self::TABLE_EXAM_GRADING_SCHEMES, [
                'is_default' => 0,
            ], [
                'school_id' => $schoolId,
            ])->execute();
        }

        if ($schemeId) {
            $db->createCommand()->update(self::TABLE_EXAM_GRADING_SCHEMES, $payload, [
                'id' => $schemeId,
                'school_id' => $schoolId,
            ])->execute();
        } else {
            $payload['created_by'] = $userId;
            $payload['created_at'] = date('Y-m-d H:i:s');
            $db->createCommand()->insert(self::TABLE_EXAM_GRADING_SCHEMES, $payload)->execute();
            $schemeId = (int)$db->getLastInsertID();
        }

        $scheme = Yii::$app->db->createCommand("
            SELECT * FROM exam_grading_schemes WHERE id = :id
        ")->bindValue(':id', $schemeId)->queryOne() ?: [];

        if ($scheme) {
            $scheme['rules'] = self::decodeJson($scheme['rules_json']);
        }

        return $scheme;
    }

    public static function deleteGradingScheme(int $schoolId, int $schemeId): void
    {
        Yii::$app->db->createCommand()->delete(self::TABLE_EXAM_GRADING_SCHEMES, [
            'id' => $schemeId,
            'school_id' => $schoolId,
        ])->execute();
    }

    public static function getPassingCriteria(int $schoolId): array
    {
        return Yii::$app->db->createCommand("
            SELECT pc.*, et.name AS exam_type_name, c.class_name, sub.subject_name
            FROM exam_passing_criteria pc
            LEFT JOIN exam_types et ON pc.exam_type_id = et.id
            LEFT JOIN classes c ON pc.class_id = c.id
            LEFT JOIN subjects sub ON pc.subject_id = sub.id
            WHERE pc.school_id = :school_id
            ORDER BY pc.created_at DESC
        ")->bindValue(':school_id', $schoolId)->queryAll() ?: [];
    }

    public static function savePassingCriteria(int $schoolId, ?int $userId, array $data): array
    {
        $db = Yii::$app->db;
        $criteriaId = $data['id'] ?? null;

        $payload = [
            'school_id' => $schoolId,
            'exam_type_id' => $data['exam_type_id'] ? (int)$data['exam_type_id'] : null,
            'class_id' => $data['class_id'] ? (int)$data['class_id'] : null,
            'subject_id' => $data['subject_id'] ? (int)$data['subject_id'] : null,
            'min_marks' => $data['min_marks'] !== '' ? (float)$data['min_marks'] : null,
            'min_percentage' => $data['min_percentage'] !== '' ? (float)$data['min_percentage'] : null,
            'min_grade' => trim((string)($data['min_grade'] ?? '')) ?: null,
            'notes' => trim((string)($data['notes'] ?? '')) ?: null,
            'updated_by' => $userId,
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        if (!$payload['exam_type_id']) {
            throw new BadRequestHttpException('Exam type is required.');
        }

        if ($criteriaId) {
            $db->createCommand()->update(self::TABLE_EXAM_PASSING_CRITERIA, $payload, [
                'id' => $criteriaId,
                'school_id' => $schoolId,
            ])->execute();
        } else {
            $payload['created_by'] = $userId;
            $payload['created_at'] = date('Y-m-d H:i:s');
            $db->createCommand()->insert(self::TABLE_EXAM_PASSING_CRITERIA, $payload)->execute();
            $criteriaId = (int)$db->getLastInsertID();
        }

        return Yii::$app->db->createCommand("
            SELECT pc.*, et.name AS exam_type_name, c.class_name, sub.subject_name
            FROM exam_passing_criteria pc
            LEFT JOIN exam_types et ON pc.exam_type_id = et.id
            LEFT JOIN classes c ON pc.class_id = c.id
            LEFT JOIN subjects sub ON pc.subject_id = sub.id
            WHERE pc.id = :id
        ")->bindValue(':id', $criteriaId)->queryOne() ?: [];
    }

    public static function deletePassingCriteria(int $schoolId, int $criteriaId): void
    {
        Yii::$app->db->createCommand()->delete(self::TABLE_EXAM_PASSING_CRITERIA, [
            'id' => $criteriaId,
            'school_id' => $schoolId,
        ])->execute();
    }

    public static function getExamCalendar(int $schoolId, int $sessionId, ?string $from = null, ?string $to = null): array
    {
        $params = [
            ':school_id' => $schoolId,
            ':session_id' => $sessionId,
        ];

        $conditions = [
            'ep.school_id = :school_id',
            'ep.session_id = :session_id',
        ];

        if ($from) {
            $conditions[] = 'ep.exam_date >= :from';
            $params[':from'] = $from;
        }

        if ($to) {
            $conditions[] = 'ep.exam_date <= :to';
            $params[':to'] = $to;
        }

        $whereSql = implode(' AND ', $conditions);

        $events = Yii::$app->db->createCommand("
            SELECT ep.*, e.name AS exam_name, c.class_name, sec.section_name, sub.subject_name
            FROM exam_papers ep
            INNER JOIN exams e ON ep.exam_id = e.id
            LEFT JOIN classes c ON ep.class_id = c.id
            LEFT JOIN sections sec ON ep.section_id = sec.id
            LEFT JOIN subjects sub ON ep.subject_id = sub.id
            WHERE $whereSql
            ORDER BY ep.exam_date ASC, ep.start_time ASC
        ")->bindValues($params)->queryAll() ?: [];

        $results = [];
        foreach ($events as $event) {
            $results[] = [
                'id' => $event['id'],
                'exam_id' => $event['exam_id'],
                'title' => trim($event['subject_name'] ? "{$event['exam_name']} • {$event['subject_name']}" : $event['exam_name']),
                'date' => $event['exam_date'],
                'start_time' => $event['start_time'],
                'end_time' => $event['end_time'],
                'class' => $event['class_name'],
                'section' => $event['section_name'],
                'room' => $event['room'],
            ];
        }

        return $results;
    }

    public static function getExamConfiguration(int $schoolId, int $sessionId): array
    {
        return [
            'types' => self::getExamTypes($schoolId),
            'patterns' => self::getExamPatterns($schoolId),
            'grading_schemes' => self::getGradingSchemes($schoolId),
            'passing_criteria' => self::getPassingCriteria($schoolId),
            'calendar' => self::getExamCalendar($schoolId, $sessionId),
        ];
    }

    public static function getExams(int $schoolId, int $sessionId, array $filters = []): array
    {
        $result = self::searchExams($schoolId, $sessionId, $filters, null, null, false);
        return $result['items'];
    }

    public static function searchExams(
        int $schoolId,
        int $sessionId,
        array $filters = [],
        ?int $limit = null,
        ?int $offset = null,
        bool $includeTotal = true
    ): array {
        $db = Yii::$app->db;

        $where = [
            'e.school_id = :school_id',
            'e.session_id = :session_id',
        ];

        $params = [
            ':school_id' => $schoolId,
            ':session_id' => $sessionId,
        ];

        if (!empty($filters['status'])) {
            $where[] = 'e.status = :status';
            $params[':status'] = $filters['status'];
        }

        $keyword = trim((string)($filters['keyword'] ?? ''));
        if ($keyword !== '') {
            $where[] = '(e.name LIKE :keyword OR e.exam_type LIKE :keyword OR e.academic_term LIKE :keyword)';
            $params[':keyword'] = '%' . $keyword . '%';
        }

        if (!empty($filters['class_id'])) {
            $where[] = 'EXISTS (
                SELECT 1
                FROM exam_papers ep_filter
                WHERE ep_filter.exam_id = e.id
                  AND ep_filter.school_id = e.school_id
                  AND ep_filter.session_id = e.session_id
                  AND ep_filter.class_id = :class_id
            )';
            $params[':class_id'] = (int)$filters['class_id'];
        }

        $whereSql = implode(' AND ', $where);

        $total = null;
        if ($includeTotal) {
            $total = (int)$db->createCommand("
                SELECT COUNT(*)
                FROM exams e
                WHERE $whereSql
            ")->bindValues($params)->queryScalar();
        }

        $sql = "
            SELECT e.*,
                   COUNT(DISTINCT ep.id) AS total_papers,
                   COUNT(DISTINCT er.student_id) AS students_evaluated,
                   MIN(ep.exam_date) AS first_exam_date,
                   MAX(ep.exam_date) AS last_exam_date
            FROM exams e
            LEFT JOIN exam_papers ep
              ON e.id = ep.exam_id
             AND ep.school_id = e.school_id
             AND ep.session_id = e.session_id
            LEFT JOIN exam_results er
              ON e.id = er.exam_id
             AND er.school_id = e.school_id
             AND er.session_id = e.session_id
            WHERE $whereSql
            GROUP BY e.id
            ORDER BY e.created_at DESC
        ";

        if ($limit !== null) {
            $sql .= " LIMIT :limit";
        }

        if ($offset !== null) {
            if ($limit === null) {
                $sql .= " LIMIT 18446744073709551615";
            }
            $sql .= " OFFSET :offset";
        }

        $command = $db->createCommand($sql)->bindValues($params);

        if ($limit !== null) {
            $command->bindValue(':limit', (int)$limit, \PDO::PARAM_INT);
        }

        if ($offset !== null) {
            $command->bindValue(':offset', (int)$offset, \PDO::PARAM_INT);
        }

        $rows = $command->queryAll();

        foreach ($rows as &$exam) {
            $exam['papers'] = self::getExamPapers($schoolId, $sessionId, (int)$exam['id']);
        }
        unset($exam);

        return [
            'items' => $rows,
            'total' => $includeTotal ? $total : count($rows),
        ];
    }

    public static function seedSampleExams(int $schoolId, int $sessionId, ?int $userId = null): array
    {
        $db = Yii::$app->db;

        $existingCount = (int)$db->createCommand("
            SELECT COUNT(*) FROM exams
            WHERE school_id = :school_id AND session_id = :session_id
        ")->bindValues([
            ':school_id' => $schoolId,
            ':session_id' => $sessionId,
        ])->queryScalar();

        if ($existingCount > 0) {
            return [
                'message' => 'Existing exams found for this session. No sample records were added.',
                'created' => 0,
                'alreadySeeded' => true,
                'exams' => self::getExams($schoolId, $sessionId),
            ];
        }

        $actorId = (int)($userId ?? 0);
        $classes = self::getClasses($schoolId);
        $subjects = self::getSubjects($schoolId);
        $teachers = self::getTeachers($schoolId);

        $sectionsByClass = [];
        foreach ($classes as $class) {
            $classId = (int)$class['id'];
            if ($classId <= 0) {
                continue;
            }
            $sections = self::getSections($classId, $schoolId);
            if (!empty($sections)) {
                $sectionsByClass[$classId] = (int)$sections[0]['id'];
            }
        }

        $classPrimary = $classes[0] ?? null;
        $classSecondary = $classes[1] ?? $classPrimary;
        $subjectPrimary = $subjects[0] ?? null;
        $subjectSecondary = $subjects[1] ?? $subjectPrimary;
        $teacherIds = array_values(array_map('intval', array_column($teachers, 'id')));

        $today = new \DateTimeImmutable('now');
        $created = [];

        $examBlueprints = [
            [
                'name' => 'Mid Term Benchmark',
                'description' => 'Covers the mid-term syllabus for core subjects across grades.',
                'exam_type' => 'Mid Term',
                'academic_term' => $today->format('Y') . ' Term 1',
                'start_date' => $today->modify('+7 days')->format('Y-m-d'),
                'end_date' => $today->modify('+14 days')->format('Y-m-d'),
                'status' => 'scheduled',
                'papers' => [],
            ],
            [
                'name' => 'Final Comprehensive Assessment',
                'description' => 'End-of-year assessment with both theory and practical components.',
                'exam_type' => 'Final',
                'academic_term' => $today->format('Y') . ' Term 2',
                'start_date' => $today->modify('+45 days')->format('Y-m-d'),
                'end_date' => $today->modify('+52 days')->format('Y-m-d'),
                'status' => 'draft',
                'papers' => [],
            ],
        ];

        if ($classPrimary && $subjectPrimary) {
            $examBlueprints[0]['papers'][] = [
                'class_id' => (int)$classPrimary['id'],
                'section_id' => $sectionsByClass[(int)$classPrimary['id']] ?? null,
                'subject_id' => (int)$subjectPrimary['id'],
                'exam_date' => $today->modify('+9 days')->format('Y-m-d'),
                'start_time' => '09:00:00',
                'end_time' => '12:00:00',
                'room' => 'Auditorium A',
                'total_marks' => 100,
                'passing_marks' => 35,
                'invigilators' => array_slice($teacherIds, 0, 2),
                'syllabus' => 'Chapters 1-6 inclusive. Theory-focused paper.',
            ];
        }

        if ($classSecondary && $subjectSecondary) {
            $examBlueprints[1]['papers'][] = [
                'class_id' => (int)$classSecondary['id'],
                'section_id' => $sectionsByClass[(int)$classSecondary['id']] ?? null,
                'subject_id' => (int)$subjectSecondary['id'],
                'exam_date' => $today->modify('+47 days')->format('Y-m-d'),
                'start_time' => '10:00:00',
                'end_time' => '13:00:00',
                'room' => 'Science Lab 2',
                'total_marks' => 120,
                'passing_marks' => 42,
                'invigilators' => array_slice($teacherIds, 1, 2),
                'syllabus' => 'Comprehensive practical and theory assessment.',
            ];
        }

        $createdCount = 0;

        foreach ($examBlueprints as $blueprint) {
            try {
                $examData = $blueprint;
                $examData['papers'] = array_values(array_filter($blueprint['papers'] ?? [], static function ($paper) {
                    return !empty($paper['class_id']) && !empty($paper['subject_id']) && !empty($paper['exam_date']);
                }));

                $saved = self::saveExam(
                    $schoolId,
                    $sessionId,
                    $actorId,
                    $examData
                );

                if (!empty($saved)) {
                    $created[] = $saved;
                    $createdCount++;
                }
            } catch (\Throwable $e) {
                Yii::error('Failed to seed sample exam: ' . $e->getMessage(), __METHOD__);
            }
        }

        return [
            'message' => $createdCount > 0
                ? 'Sample examinations were created successfully.'
                : 'Unable to insert sample examinations. Please ensure prerequisite data exists.',
            'created' => $createdCount,
            'exams' => self::getExams($schoolId, $sessionId),
        ];
    }

    public static function getExamById(int $schoolId, int $sessionId, int $examId): ?array
    {
        $exam = Yii::$app->db->createCommand("
            SELECT * FROM exams
            WHERE school_id = :school_id
              AND session_id = :session_id
              AND id = :id
            LIMIT 1
        ")->bindValues([
            ':school_id' => $schoolId,
            ':session_id' => $sessionId,
            ':id' => $examId
        ])->queryOne();

        if (!$exam) {
            return null;
        }

        $exam['papers'] = self::getExamPapers($schoolId, $sessionId, $examId);

        return $exam;
    }

    public static function saveExam(int $schoolId, int $sessionId, int $userId, array $data): array
    {
        $db = Yii::$app->db;
        $transaction = $db->beginTransaction();

        try {
            $examId = $data['exam_id'] ?? null;
            $payload = [
                'school_id' => $schoolId,
                'session_id' => $sessionId,
                'name' => trim((string)($data['name'] ?? '')),
                'description' => trim((string)($data['description'] ?? '')),
                'exam_type' => trim((string)($data['exam_type'] ?? '')),
                'academic_term' => trim((string)($data['academic_term'] ?? '')),
                'start_date' => $data['start_date'] ?? null,
                'end_date' => $data['end_date'] ?? null,
                'status' => $data['status'] ?? 'draft',
                'updated_by' => $userId ?: null,
                'updated_at' => date('Y-m-d H:i:s'),
            ];

            if ($payload['name'] === '') {
                throw new BadRequestHttpException('Exam name is required.');
            }

            if ($examId) {
                $db->createCommand()->update(self::TABLE_EXAMS, $payload, [
                    'id' => $examId,
                    'school_id' => $schoolId,
                    'session_id' => $sessionId,
                ])->execute();
            } else {
                $payload['created_by'] = $userId ?: null;
                $payload['created_at'] = date('Y-m-d H:i:s');

                $db->createCommand()->insert(self::TABLE_EXAMS, $payload)->execute();
                $examId = (int)$db->getLastInsertID();
            }

            if (!empty($data['papers']) && is_array($data['papers'])) {
                foreach ($data['papers'] as $paperPayload) {
                    $paperPayload['exam_id'] = $examId;
                    self::saveExamPaper($schoolId, $sessionId, $userId, $paperPayload);
                }
            }

            $transaction->commit();

            return self::getExamById($schoolId, $sessionId, $examId) ?? [];
        } catch (\Throwable $e) {
            $transaction->rollBack();
            throw $e;
        }
    }

    public static function deleteExam(int $schoolId, int $sessionId, int $examId): void
    {
        Yii::$app->db->createCommand()->delete(self::TABLE_EXAMS, [
            'id' => $examId,
            'school_id' => $schoolId,
            'session_id' => $sessionId,
        ])->execute();
    }

    public static function getExamPapers(int $schoolId, int $sessionId, int $examId): array
    {
        try {
            $papers = Yii::$app->db->createCommand("
                SELECT ep.*, 
                       c.class_name,
                       sec.section_name,
                       sub.subject_name,
                       GROUP_CONCAT(DISTINCT CONCAT(inv.teacher_id)) AS invigilator_ids,
                       ep.attachments_json as attachments
                FROM exam_papers ep
                LEFT JOIN classes c ON ep.class_id = c.id
                LEFT JOIN sections sec ON ep.section_id = sec.id
                LEFT JOIN subjects sub ON ep.subject_id = sub.id
                LEFT JOIN exam_invigilators inv ON ep.id = inv.exam_paper_id
                WHERE ep.school_id = '$schoolId'
                  AND ep.session_id = '$sessionId'
                  AND ep.exam_id = '$examId'
                GROUP BY ep.id
                ORDER BY ep.exam_date ASC, ep.start_time ASC
            ")->queryAll() ?: [];
        } catch (\Exception $e) {
            Yii::error('Failed to fetch exam papers: ' . $e->getMessage(), __METHOD__);
            return [];
        }

        foreach ($papers as &$paper) {
            $paper['attachments'] = self::normalizeAttachments($paper['attachments_json'] ?? null);
            unset($paper['attachments_json']);
        }
        unset($paper);

        return $papers;
    }

    public static function saveExamPaper(int $schoolId, int $sessionId, int $userId, array $data): array
    {
        $db = Yii::$app->db;
        $transaction = $db->beginTransaction();

        try {
            $paperId = $data['paper_id'] ?? null;
            $examId = $data['exam_id'] ?? null;

            if (!$examId) {
                throw new BadRequestHttpException('Exam id is required for paper.');
            }

            $payload = [
                'exam_id' => $examId,
                'school_id' => $schoolId,
                'session_id' => $sessionId,
                'class_id' => (int)($data['class_id'] ?? 0),
                'section_id' => isset($data['section_id']) && $data['section_id'] !== '' ? (int)$data['section_id'] : null,
                'subject_id' => (int)($data['subject_id'] ?? 0),
                'subject_group_id' => !empty($data['subject_group_id']) ? (int)$data['subject_group_id'] : null,
                'exam_date' => $data['exam_date'] ?? null,
                'start_time' => $data['start_time'] ?? null,
                'end_time' => $data['end_time'] ?? null,
                'room' => trim((string)($data['room'] ?? '')),
                'total_marks' => $data['total_marks'] !== '' ? (float)$data['total_marks'] : 100,
                'passing_marks' => $data['passing_marks'] !== '' ? (float)$data['passing_marks'] : 33,
                'syllabus' => $data['syllabus'] ?? null,
                'notes' => $data['notes'] ?? null,
                'updated_by' => $userId ?: null,
                'updated_at' => date('Y-m-d H:i:s'),
            ];

            $attachments = [];
            if (!empty($data['attachments']) && is_array($data['attachments'])) {
                foreach ($data['attachments'] as $attachment) {
                    if (empty($attachment['path'])) {
                        continue;
                    }

                    $attachments[] = [
                        'name' => (string)($attachment['name'] ?? basename((string)$attachment['path'])),
                        'path' => ltrim((string)$attachment['path'], '/'),
                        'size' => isset($attachment['size']) ? (int)$attachment['size'] : null,
                        'uploaded_at' => $attachment['uploaded_at'] ?? date('c'),
                    ];
                }
            }

            $payload['attachments_json'] = $attachments ? json_encode($attachments, JSON_UNESCAPED_UNICODE) : null;

            if (!$payload['class_id'] || !$payload['subject_id'] || !$payload['exam_date']) {
                throw new BadRequestHttpException('Class, subject and exam date are required for exam paper.');
            }

            if ($paperId) {
                $db->createCommand()->update(self::TABLE_EXAM_PAPERS, $payload, [
                    'id' => $paperId,
                    'exam_id' => $examId,
                ])->execute();
            } else {
                $payload['created_by'] = $userId ?: null;
                $payload['created_at'] = date('Y-m-d H:i:s');

                $db->createCommand()->insert(self::TABLE_EXAM_PAPERS, $payload)->execute();
                $paperId = (int)$db->getLastInsertID();
            }

            $invigilators = $data['invigilators'] ?? [];
            $db->createCommand()->delete(self::TABLE_EXAM_INVIGILATORS, ['exam_paper_id' => $paperId])->execute();

            if (!empty($invigilators) && is_array($invigilators)) {
                foreach ($invigilators as $teacherId) {
                    if (!$teacherId) {
                        continue;
                    }
                    $db->createCommand()->insert(self::TABLE_EXAM_INVIGILATORS, [
                        'exam_paper_id' => $paperId,
                        'teacher_id' => (int)$teacherId,
                    ])->execute();
                }
            }

            $transaction->commit();

            return self::getExamPaperById($paperId) ?? [];
        } catch (\Throwable $e) {
            $transaction->rollBack();
            throw $e;
        }
    }

    public static function getExamPaperById(int $paperId): ?array
    {
        $paper = Yii::$app->db->createCommand("
            SELECT ep.*, c.class_name, sec.section_name, sub.subject_name
            FROM exam_papers ep
            LEFT JOIN classes c ON ep.class_id = c.id
            LEFT JOIN sections sec ON ep.section_id = sec.id
            LEFT JOIN subjects sub ON ep.subject_id = sub.id
            WHERE ep.id = :id
        ")->bindValue(':id', $paperId)->queryOne() ?: null;

        if (!$paper) {
            return null;
        }

        $paper['attachments'] = self::normalizeAttachments($paper['attachments_json'] ?? null);
        unset($paper['attachments_json']);

        return $paper;
    }

    public static function deleteExamPaper(int $schoolId, int $sessionId, int $paperId): void
    {
        $paper = self::getExamPaperById($paperId);
        if ($paper && !empty($paper['attachments'])) {
            self::deleteAttachmentsFromStorage($paper['attachments']);
        }

        Yii::$app->db->createCommand()->delete(self::TABLE_EXAM_PAPERS, [
            'id' => $paperId,
            'school_id' => $schoolId,
            'session_id' => $sessionId,
        ])->execute();
    }

    public static function getExamResults(int $schoolId, int $sessionId, ?int $examId = null, ?int $paperId = null, ?int $classId = null, ?int $sectionId = null, ?float $minPercentage = null, ?float $maxPercentage = null): array
    {
        $params = [
            ':school_id' => $schoolId,
            ':session_id' => $sessionId,
        ];

        $where = ['er.school_id = :school_id', 'er.session_id = :session_id'];

        if ($examId) {
            $where[] = 'er.exam_id = :exam_id';
            $params[':exam_id'] = $examId;
        }

        if ($paperId) {
            $where[] = 'er.exam_paper_id = :paper_id';
            $params[':paper_id'] = $paperId;
        }

        if ($classId) {
            $where[] = 'st.class_id = :class_id';
            $params[':class_id'] = $classId;
        }

        if ($sectionId) {
            $where[] = 'st.section_id = :section_id';
            $params[':section_id'] = $sectionId;
        }

        $whereSql = implode(' AND ', $where);

        try {
            $results = Yii::$app->db->createCommand("
                SELECT er.*, e.name AS exam_name, ep.exam_date, sub.subject_name,
                       CONCAT(su.first_name, ' ', su.last_name) AS student_name,
                       st.admission_no as student_id_code, st.class_id, st.section_id,
                       c.class_name, s.section_name,
                       ep.total_marks,
                       CASE 
                           WHEN er.is_absent = 1 THEN 0
                           WHEN ep.total_marks > 0 AND er.obtained_marks IS NOT NULL 
                           THEN (er.obtained_marks / ep.total_marks * 100)
                           ELSE NULL
                       END AS percentage
                FROM exam_results er
                INNER JOIN exams e ON er.exam_id = e.id
                LEFT JOIN exam_papers ep ON er.exam_paper_id = ep.id
                LEFT JOIN subjects sub ON ep.subject_id = sub.id
                INNER JOIN students st ON er.student_id = st.student_id
                INNER JOIN system_users su ON st.student_id = su.referance AND su.role_id=4
                LEFT JOIN classes c ON st.class_id = c.id
                LEFT JOIN sections s ON st.section_id = s.id
                WHERE $whereSql
                ORDER BY er.added_at DESC
            ")->bindValues($params)->queryAll() ?: [];

            // Filter by percentage range if provided
            if ($minPercentage !== null || $maxPercentage !== null) {
                $results = array_filter($results, function ($result) use ($minPercentage, $maxPercentage) {
                    $percentage = (float)($result['percentage'] ?? 0);
                    if ($minPercentage !== null && $percentage < $minPercentage) {
                        return false;
                    }
                    if ($maxPercentage !== null && $percentage > $maxPercentage) {
                        return false;
                    }
                    return true;
                });
            }

            return array_values($results);
        } catch (\Exception $e) {
            Yii::error('Failed to fetch exam results: ' . $e->getMessage(), __METHOD__);
            return [];
        }
    }

    public static function getPositionHolders(int $schoolId, int $sessionId, ?int $examId = null, ?int $paperId = null, ?int $classId = null, ?int $sectionId = null, int $limit = 10): array
    {
        $params = [
            ':school_id' => $schoolId,
            ':session_id' => $sessionId,
            ':limit' => $limit,
        ];

        $where = ['er.school_id = :school_id', 'er.session_id = :session_id', 'er.is_absent = 0', 'er.obtained_marks IS NOT NULL'];

        if ($examId) {
            $where[] = 'er.exam_id = :exam_id';
            $params[':exam_id'] = $examId;
        }

        if ($paperId) {
            $where[] = 'er.exam_paper_id = :paper_id';
            $params[':paper_id'] = $paperId;
        }

        if ($classId) {
            $where[] = 'st.class_id = :class_id';
            $params[':class_id'] = $classId;
        }

        if ($sectionId) {
            $where[] = 'st.section_id = :section_id';
            $params[':section_id'] = $sectionId;
        }

        $whereSql = implode(' AND ', $where);

        try {
            return Yii::$app->db->createCommand("
                SELECT er.*, e.name AS exam_name, ep.exam_date, sub.subject_name,
                       CONCAT(su.first_name, ' ', su.last_name) AS student_name,
                       st.admission_no as student_id_code, st.class_id, st.section_id,
                       c.class_name, s.section_name,
                       ep.total_marks,
                       er.obtained_marks,
                       CASE 
                           WHEN ep.total_marks > 0 AND er.obtained_marks IS NOT NULL 
                           THEN (er.obtained_marks / ep.total_marks * 100)
                           ELSE NULL
                       END AS percentage
                FROM exam_results er
                INNER JOIN exams e ON er.exam_id = e.id
                LEFT JOIN exam_papers ep ON er.exam_paper_id = ep.id
                LEFT JOIN subjects sub ON ep.subject_id = sub.id
                INNER JOIN students st ON er.student_id = st.student_id
                INNER JOIN system_users su ON st.student_id = su.referance AND su.role_id=4
                LEFT JOIN classes c ON st.class_id = c.id
                LEFT JOIN sections s ON st.section_id = s.id
                WHERE $whereSql
                ORDER BY er.obtained_marks DESC, percentage DESC
                LIMIT :limit
            ")->bindValues($params)->queryAll() ?: [];
        } catch (\Exception $e) {
            Yii::error('Failed to fetch position holders: ' . $e->getMessage(), __METHOD__);
            return [];
        }
    }

    public static function saveExamResult(int $schoolId, int $sessionId, int $userId, array $data): array
    {
        $db = Yii::$app->db;
        $transaction = $db->beginTransaction();

        try {
            $examId = (int)($data['exam_id'] ?? 0);
            $studentId = (int)($data['student_id'] ?? 0);
            $examPaperId = $data['exam_paper_id'] ?? null;

            if (!$examId || !$studentId) {
                throw new BadRequestHttpException('Exam and student are required');
            }

            $payload = [
                'exam_id' => $examId,
                'exam_paper_id' => $examPaperId ?: null,
                'school_id' => $schoolId,
                'session_id' => $sessionId,
                'student_id' => $studentId,
                'obtained_marks' => $data['obtained_marks'] ?? null,
                'grade' => $data['grade'] ?? null,
                'remarks' => $data['remarks'] ?? null,
                'is_absent' => !empty($data['is_absent']) ? 1 : 0,
                'updated_by' => $userId,
                'updated_at' => date('Y-m-d H:i:s'),
            ];

            $existing = $db->createCommand("
                SELECT id FROM exam_results
                WHERE exam_id = :exam_id
                  AND student_id = :student_id
                  AND (exam_paper_id = :paper_id OR (exam_paper_id IS NULL AND :paper_id IS NULL))
                LIMIT 1
            ")->bindValues([
                ':exam_id' => $examId,
                ':student_id' => $studentId,
                ':paper_id' => $examPaperId ?: null,
            ])->queryScalar();

            if ($existing) {
                $db->createCommand()->update(self::TABLE_EXAM_RESULTS, $payload, ['id' => (int)$existing])->execute();
                $resultId = (int)$existing;
            } else {
                $payload['added_by'] = $userId;
                $payload['added_at'] = date('Y-m-d H:i:s');
                $db->createCommand()->insert(self::TABLE_EXAM_RESULTS, $payload)->execute();
                $resultId = (int)$db->getLastInsertID();
            }

            $transaction->commit();

            return self::getExamResultById($resultId) ?? [];
        } catch (\Throwable $e) {
            $transaction->rollBack();
            throw $e;
        }
    }

    public static function getExamResultById(int $resultId): ?array
    {
        return Yii::$app->db->createCommand("
            SELECT * FROM exam_results WHERE id = :id
        ")->bindValue(':id', $resultId)->queryOne() ?: null;
    }

    public static function deleteExamResult(int $schoolId, int $sessionId, int $resultId): void
    {
        Yii::$app->db->createCommand()->delete(self::TABLE_EXAM_RESULTS, [
            'id' => $resultId,
            'school_id' => $schoolId,
            'session_id' => $sessionId,
        ])->execute();
    }

    public static function publishExamResults(int $schoolId, int $sessionId, int $examId, int $userId): void
    {
        Yii::$app->db->createCommand()->update(self::TABLE_EXAMS, [
            'published_at' => date('Y-m-d H:i:s'),
            'updated_by' => $userId,
            'updated_at' => date('Y-m-d H:i:s'),
            'status' => 'completed',
        ], [
            'id' => $examId,
            'school_id' => $schoolId,
            'session_id' => $sessionId,
        ])->execute();
    }

    public static function revertExamResults(int $schoolId, int $sessionId, int $examId, int $userId): void
    {
        Yii::$app->db->createCommand()->update(self::TABLE_EXAMS, [
            'published_at' => null,
            'updated_by' => $userId,
            'updated_at' => date('Y-m-d H:i:s'),
            'status' => 'scheduled',
        ], [
            'id' => $examId,
            'school_id' => $schoolId,
            'session_id' => $sessionId,
        ])->execute();
    }

    public static function updateExamStatus(int $schoolId, int $sessionId, int $examId, string $status, int $userId): bool
    {
        $allowed = ['draft', 'scheduled', 'ongoing', 'completed', 'evaluations', 'archived'];
        if (!in_array($status, $allowed, true)) {
            throw new \InvalidArgumentException('Invalid status');
        }

        $rows = Yii::$app->db->createCommand()->update(self::TABLE_EXAMS, [
            'status' => $status,
            'updated_by' => $userId,
            'updated_at' => date('Y-m-d H:i:s'),
        ], [
            'id' => $examId,
            'school_id' => $schoolId,
            'session_id' => $sessionId,
        ])->execute();

        return $rows > 0;
    }
    public static function getClasses(int $schoolId): array
    {
        try {
            return Yii::$app->db->createCommand("
                SELECT c.id,
                       c.class_name,
                       COALESCE((
                           SELECT COUNT(*)
                           FROM class_sections cs
                           WHERE cs.class_id = c.id
                             AND cs.school_id = :school_id
                             AND (cs.is_active = 1 OR cs.is_active IS NULL)
                       ), 0) AS total_sections
                FROM classes c
                WHERE c.school_id = :school_id
                ORDER BY c.class_name ASC
            ")->bindValues([
                ':school_id' => $schoolId,
            ])->queryAll() ?: [];
        } catch (\Exception $e) {
            Yii::error('Failed to fetch classes: ' . $e->getMessage(), __METHOD__);
            return [];
        }
    }

    public static function getSections(int $classId, ?int $schoolId = null): array
    {
        try {
            $sql = "
                SELECT s.id, s.section_name
                FROM class_sections cs
                INNER JOIN sections s ON s.id = cs.section_id
                WHERE cs.class_id = :class_id
                  AND (cs.is_active = 1 OR cs.is_active IS NULL)
            ";

            $params = [
                ':class_id' => $classId,
            ];

            if ($schoolId !== null) {
                $sql .= " AND cs.school_id = :school_id AND s.school_id = :school_id";
                $params[':school_id'] = $schoolId;
            }

            $sql .= " ORDER BY s.section_name ASC";

            return Yii::$app->db->createCommand($sql)->bindValues($params)->queryAll() ?: [];
        } catch (\Exception $e) {
            Yii::error('Failed to fetch sections: ' . $e->getMessage(), __METHOD__);
            return [];
        }
    }

    public static function getSubjects(int $schoolId): array
    {
        try {
            return Yii::$app->db->createCommand("
                SELECT id, subject_name FROM subjects
                WHERE school_id = :school_id
                ORDER BY subject_name ASC
            ")->bindValue(':school_id', $schoolId)->queryAll() ?: [];
        } catch (\Exception $e) {
            Yii::error('Failed to fetch subjects: ' . $e->getMessage(), __METHOD__);
            return [];
        }
    }

    public static function getSubjectGroupSubjects(int $schoolId, int $groupId): array
    {
        if ($groupId <= 0) {
            return [];
        }

        $db = Yii::$app->db;

        try {
            $group = $db->createCommand("
            SELECT subject_ids
            FROM subject_groups
            WHERE subject_group_id = :group_id
              AND school_id = :school_id
            LIMIT 1
        ")->bindValues([
                ':group_id' => $groupId,
                ':school_id' => $schoolId,
            ])->queryOne();

            if (!$group || empty($group['subject_ids'])) {
                return [];
            }

            // -----------------------------------------
            // FIX: Decode DOUBLE-ENCODED JSON
            // -----------------------------------------
            $raw = $group['subject_ids'];

            // First decode
            $decoded = json_decode($raw, true);

            // If still a string, decode again
            if (is_string($decoded) && $decoded !== '') {
                $decoded2 = json_decode($decoded, true);
                if (is_array($decoded2)) {
                    $decoded = $decoded2;
                }
            }

            if (!is_array($decoded) || empty($decoded)) {
                return [];
            }

            // Normalize IDs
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
            }, $decoded), static function ($value) {
                return is_int($value) && $value > 0;
            }));

            if (empty($normalizedIds)) {
                return [];
            }

            // Prepare placeholders
            $placeholders = [];
            $params = [':school_id' => $schoolId];
            foreach ($normalizedIds as $index => $id) {
                $placeholder = ':subject_' . $index;
                $placeholders[] = $placeholder;
                $params[$placeholder] = $id;
            }

            $sql = "
            SELECT id, subject_name
            FROM subjects
            WHERE school_id = :school_id
              AND id IN (" . implode(',', $placeholders) . ")
            ORDER BY subject_name ASC
        ";

            return $db->createCommand($sql, $params)->queryAll() ?: [];
        } catch (\Throwable $e) {
            Yii::error('Failed to fetch subjects for group: ' . $e->getMessage(), __METHOD__);
            return [];
        }
    }


    public static function getTeachers(int $schoolId): array
    {
        try {
            return Yii::$app->db->createCommand("
                SELECT id, CONCAT(first_name, ' ', last_name) AS teacher_name
                FROM system_users
                WHERE school_id = :school_id AND is_teacher = 1 AND is_deleted = 0
                ORDER BY first_name ASC
            ")->bindValue(':school_id', $schoolId)->queryAll() ?: [];
        } catch (\Exception $e) {
            Yii::error('Failed to fetch teachers: ' . $e->getMessage(), __METHOD__);
            return [];
        }
    }

    public static function getSubjectGroups(int $schoolId, ?int $sessionId = null): array
    {
        $params = [':school_id' => $schoolId];

        $sql = "
            SELECT subject_group_id AS id,
                   group_name,
                   class_id,
                   section_ids,
                   subject_ids,
                   session_id,
                   comments,
                   created_at
            FROM subject_groups
            WHERE school_id = :school_id
        ";

        if ($sessionId !== null) {
            $sql .= " AND (session_id = :session_id OR session_id IS NULL)";
            $params[':session_id'] = $sessionId;
        }

        $sql .= " ORDER BY created_at DESC";

        try {
            $groups = Yii::$app->db->createCommand($sql)->bindValues($params)->queryAll() ?: [];
        } catch (\Exception $e) {
            Yii::error('Failed to fetch subject groups: ' . $e->getMessage(), __METHOD__);
            return [];
        }

        foreach ($groups as &$group) {
            $group['section_ids'] = self::decodeJson($group['section_ids']);
            $group['subject_ids'] = self::decodeJson($group['subject_ids']);
        }
        unset($group);

        return $groups;
    }

    public static function getStudentsForClass(int $schoolId,int $classId, ?int $sectionId = null): array
    {
        try {
            $params = [
                ':class_id' => $classId,
                ':school_id' => $schoolId,
            ];

            $sectionWhere = '';
            if ($sectionId) {
                $sectionWhere = 'AND cs.section_id = :section_id';
                $params[':section_id'] = $sectionId;
            }

            return Yii::$app->db->createCommand("
                SELECT
                    st.student_id,
                    st.admission_no AS student_id_code,
                    CONCAT(st.first_name, ' ', st.last_name) AS student_name,
                    par.father_name,
                    st.dob,
                    c.class_name,
                    sec.section_name,
                    su.email
                FROM class_students cs
                INNER JOIN students st ON st.student_id = cs.student_id
                LEFT JOIN parents par ON par.student_id = st.student_id
                LEFT JOIN classes c ON c.id = cs.class_id
                LEFT JOIN sections sec ON sec.id = cs.section_id
                LEFT JOIN system_users su ON (st.student_id = su.referance AND su.role_id = 4)
                WHERE cs.class_id = :class_id
                  AND cs.school_id = :school_id
                  $sectionWhere
                  AND (st.disable_id IS NULL OR st.disable_id = '')
            ")->bindValues($params)->queryAll() ?: [];
        } catch (\Exception $e) {
            Yii::error('Failed to fetch students: ' . $e->getMessage(), __METHOD__);
            return [];
        }
    }

    public static function deleteAttachmentsFromStorage(array $attachments): void
    {
        if (empty($attachments)) {
            return;
        }

        $webRoot = Yii::getAlias('@webroot');

        foreach ($attachments as $attachment) {
            if (empty($attachment['path'])) {
                continue;
            }

            $relative = ltrim((string)$attachment['path'], '/');
            $absolutePath = $webRoot . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $relative);

            if (is_file($absolutePath)) {
                @unlink($absolutePath);
            }
        }
    }


    private static function normalizeAttachments($value): array
    {
        // Return empty array if value is null or empty
        if ($value === null || $value === '') {
            return [];
        }

        // Build base URL if request exists (console-safe)
        $baseUrl = null;
        if (Yii::$app->has('request')) {
            $request = Yii::$app->request;
            if (method_exists($request, 'getHostInfo')) {
                $baseUrl = rtrim($request->getHostInfo() . $request->getBaseUrl(), '/');
            }
        }

        $webRoot = rtrim(Yii::getAlias('@webroot'), DIRECTORY_SEPARATOR);
        $normalized = [];

        // Handle double-encoded JSON or single-encoded JSON
        $decoded = json_decode($value, true);
        if (is_string($decoded)) {
            // If still a string, decode again (double-encoded)
            $attachments = json_decode($decoded, true);
        } else {
            $attachments = $decoded;
        }

        // Ensure attachments is an array
        if (!is_array($attachments) || empty($attachments)) {
            return [];
        }

        foreach ($attachments as $attachment) {

            if (!is_array($attachment)) {
                continue;
            }

            // Clean and normalize the path
            $relative = isset($attachment['path'])
                ? ltrim((string)$attachment['path'], '/')
                : '';

            if ($relative === '') {
                continue;
            }

            // Absolute path
            $absolutePath = $webRoot . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $relative);
            $fileExists = is_file($absolutePath);

            // Auto-fix missing size
            if ($fileExists && empty($attachment['size'])) {
                $fileSize = filesize($absolutePath);
                if ($fileSize !== false) {
                    $attachment['size'] = (int)$fileSize;
                }
            }

            // Always store the cleaned relative path
            $attachment['path'] = $relative;

            // Set file URL
            $attachment['url'] = $fileExists
                ? ($baseUrl ? $baseUrl . '/' . $relative : '/' . $relative)
                : null;

            $normalized[] = $attachment;
        }

        return $normalized;
    }

    private static function decodeJson($value)
    {
        if (!$value) {
            return [];
        }

        if (is_array($value)) {
            return $value;
        }

        $decoded = json_decode((string)$value, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return [];
        }

        return $decoded ?: [];
    }

    private static function ensureColumnExists(string $table, string $column, string $alterSql): void
    {
        $db = Yii::$app->db;
        try {
            $exists = $db->createCommand("SHOW COLUMNS FROM `$table` LIKE :column")
                ->bindValue(':column', $column)
                ->queryOne();

            if (!$exists) {
                $db->createCommand($alterSql)->execute();
            }
        } catch (\Throwable $e) {
            Yii::error("Failed to ensure column {$column} on {$table}: " . $e->getMessage(), __METHOD__);
        }
    }

    private static function normalizeExamTypesTable(): void
    {
        $db = Yii::$app->db;

        try {
            $schema = $db->schema->getTableSchema(self::TABLE_EXAM_TYPES, true);
            if (!$schema) {
                return;
            }

            $column = $schema->getColumn('id');
            if (!$column) {
                foreach (['exam_type_id', 'type_id'] as $legacyColumn) {
                    if ($schema->getColumn($legacyColumn)) {
                        $db->createCommand("ALTER TABLE `exam_types` CHANGE `{$legacyColumn}` `id` INT(11) NOT NULL")->execute();
                        $schema = $db->schema->getTableSchema(self::TABLE_EXAM_TYPES, true);
                        $column = $schema->getColumn('id');
                        break;
                    }
                }
            }

            if (!$column) {
                $db->createCommand("ALTER TABLE `exam_types` ADD COLUMN `id` INT(11) NOT NULL FIRST")->execute();
                $schema = $db->schema->getTableSchema(self::TABLE_EXAM_TYPES, true);
                $column = $schema->getColumn('id');
            }

            if (!$column) {
                return;
            }

            if (!$column->isPrimaryKey) {
                if (!empty($schema->primaryKey)) {
                    $db->createCommand("ALTER TABLE `exam_types` DROP PRIMARY KEY")->execute();
                }
                $db->createCommand("ALTER TABLE `exam_types` ADD PRIMARY KEY (`id`)")->execute();
                $schema = $db->schema->getTableSchema(self::TABLE_EXAM_TYPES, true);
                $column = $schema->getColumn('id');
            }

            if (!$column->autoIncrement) {
                $db->createCommand("ALTER TABLE `exam_types` MODIFY `id` INT(11) NOT NULL AUTO_INCREMENT")->execute();
            }
        } catch (\Throwable $e) {
            Yii::error('Failed to normalize exam_types table: ' . $e->getMessage(), __METHOD__);
        }
    }

    private static function formatSqlPreview(string $sql, array $params): string
    {
        $preview = trim($sql);
        foreach ($params as $placeholder => $value) {
            if (!is_string($placeholder) || strpos($placeholder, ':') !== 0) {
                continue;
            }

            if ($value === null) {
                $replacement = 'NULL';
            } elseif (is_int($value) || is_float($value)) {
                $replacement = (string)$value;
            } else {
                $replacement = "'" . str_replace(["\\", "'"], ["\\\\", "\\'"], (string)$value) . "'";
            }

            $preview = str_replace($placeholder, $replacement, $preview);
        }

        return $preview;
    }
}
