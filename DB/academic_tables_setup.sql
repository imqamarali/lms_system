-- ===================================================================
-- ACADEMIC MODULE - DATABASE TABLES SETUP
-- ===================================================================
-- This script ensures all required tables exist for the Academic Module
-- Run this after academic_module_features.sql
-- ===================================================================

USE online_quran_academy;

-- ===================================================================
-- 1. CLASSES TABLE - Update to add missing columns
-- ===================================================================
ALTER TABLE `classes` 
ADD COLUMN IF NOT EXISTS `class_code` VARCHAR(20) DEFAULT NULL AFTER `class_name`,
ADD COLUMN IF NOT EXISTS `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER `description`,
ADD COLUMN IF NOT EXISTS `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER `created_at`;

-- ===================================================================
-- 2. SECTIONS TABLE - Update to add missing columns
-- ===================================================================
ALTER TABLE `sections` 
ADD COLUMN IF NOT EXISTS `class_id` INT(11) DEFAULT NULL AFTER `section_name`,
ADD COLUMN IF NOT EXISTS `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER `description`,
ADD COLUMN IF NOT EXISTS `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER `created_at`;

-- Add index for better performance
ALTER TABLE `sections` 
ADD INDEX IF NOT EXISTS `idx_class_id` (`class_id`),
ADD INDEX IF NOT EXISTS `idx_school_id` (`school_id`);

-- ===================================================================
-- 3. SUBJECTS TABLE - Update to add missing columns
-- ===================================================================
ALTER TABLE `subjects` 
ADD COLUMN IF NOT EXISTS `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER `school_id`,
ADD COLUMN IF NOT EXISTS `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER `created_at`;

-- Make session_id nullable for subjects that are general
ALTER TABLE `subjects` 
MODIFY COLUMN `session_id` INT(11) DEFAULT NULL;

-- Add indexes
ALTER TABLE `subjects`
ADD INDEX IF NOT EXISTS `idx_school_id` (`school_id`),
ADD INDEX IF NOT EXISTS `idx_session_id` (`session_id`);

-- ===================================================================
-- 4. TIMETABLES TABLE - Create if not exists
-- ===================================================================
CREATE TABLE IF NOT EXISTS `timetables` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `class_id` INT(11) NOT NULL,
  `section_id` INT(11) DEFAULT NULL,
  `subject_id` INT(11) NOT NULL,
  `teacher_id` INT(11) DEFAULT NULL,
  `day_of_week` ENUM('Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday') NOT NULL,
  `start_time` TIME NOT NULL,
  `end_time` TIME NOT NULL,
  `room_number` VARCHAR(50) DEFAULT NULL,
  `session_id` INT(11) NOT NULL,
  `school_id` INT(11) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_class_section` (`class_id`, `section_id`),
  INDEX `idx_teacher_id` (`teacher_id`),
  INDEX `idx_subject_id` (`subject_id`),
  INDEX `idx_session_id` (`session_id`),
  INDEX `idx_school_id` (`school_id`),
  INDEX `idx_day_of_week` (`day_of_week`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
COMMENT='Stores class timetable schedules';

-- ===================================================================
-- 5. STUDENT_PROMOTIONS TABLE - Create if not exists
-- ===================================================================
CREATE TABLE IF NOT EXISTS `student_promotions` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `student_id` INT(11) NOT NULL,
  `from_class_id` INT(11) NOT NULL,
  `from_section_id` INT(11) DEFAULT NULL,
  `to_class_id` INT(11) NOT NULL,
  `to_section_id` INT(11) DEFAULT NULL,
  `from_session_id` INT(11) NOT NULL,
  `to_session_id` INT(11) NOT NULL,
  `promotion_status` ENUM('promoted','demoted','retained') DEFAULT 'promoted',
  `remarks` TEXT DEFAULT NULL,
  `promoted_by` INT(11) DEFAULT NULL COMMENT 'User ID who performed the promotion',
  `promoted_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `school_id` INT(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX `idx_student_id` (`student_id`),
  INDEX `idx_from_class` (`from_class_id`),
  INDEX `idx_to_class` (`to_class_id`),
  INDEX `idx_session` (`from_session_id`, `to_session_id`),
  INDEX `idx_school_id` (`school_id`),
  INDEX `idx_promoted_at` (`promoted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
COMMENT='Tracks student promotions between classes and sessions';

-- ===================================================================
-- 6. ACTIVITY_LOGS TABLE - Create if not exists
-- ===================================================================
CREATE TABLE IF NOT EXISTS `activity_logs` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) DEFAULT NULL,
  `module` VARCHAR(50) DEFAULT NULL COMMENT 'Module name (academic, fee, students, etc)',
  `action_type` VARCHAR(50) DEFAULT NULL COMMENT 'create, update, delete, view',
  `description` TEXT DEFAULT NULL,
  `ref_id` INT(11) DEFAULT NULL COMMENT 'Reference ID (subject_id, class_id, etc)',
  `additional_data` JSON DEFAULT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `user_agent` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `school_id` INT(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX `idx_user_id` (`user_id`),
  INDEX `idx_module` (`module`),
  INDEX `idx_action_type` (`action_type`),
  INDEX `idx_school_id` (`school_id`),
  INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
COMMENT='Central activity logging table for all modules';

-- ===================================================================
-- 7. Update CLASS_TEACHERS table if needed
-- ===================================================================
ALTER TABLE `class_teachers`
MODIFY COLUMN `teacher_ids` TEXT DEFAULT NULL COMMENT 'Comma-separated teacher IDs or JSON array';

-- ===================================================================
-- 8. Update SUBJECT_GROUPS table - add indexes
-- ===================================================================
ALTER TABLE `subject_groups`
ADD INDEX IF NOT EXISTS `idx_class_id` (`class_id`),
ADD INDEX IF NOT EXISTS `idx_session_id` (`session_id`),
ADD INDEX IF NOT EXISTS `idx_school_id` (`school_id`);

-- ===================================================================
-- VERIFICATION QUERIES
-- ===================================================================
SELECT '========================================' AS '';
SELECT 'TABLE VERIFICATION RESULTS' AS '';
SELECT '========================================' AS '';

SELECT 'Checking Classes Table:' AS '';
SHOW COLUMNS FROM `classes`;

SELECT '' AS '';
SELECT 'Checking Sections Table:' AS '';
SHOW COLUMNS FROM `sections`;

SELECT '' AS '';
SELECT 'Checking Subjects Table:' AS '';
SHOW COLUMNS FROM `subjects`;

SELECT '' AS '';
SELECT 'Checking Timetables Table:' AS '';
SHOW COLUMNS FROM `timetables`;

SELECT '' AS '';
SELECT 'Checking Student Promotions Table:' AS '';
SHOW COLUMNS FROM `student_promotions`;

SELECT '' AS '';
SELECT 'Checking Activity Logs Table:' AS '';
SHOW COLUMNS FROM `activity_logs`;

SELECT '' AS '';
SELECT 'Checking Class Teachers Table:' AS '';
SHOW COLUMNS FROM `class_teachers`;

SELECT '' AS '';
SELECT 'Checking Subject Groups Table:' AS '';
SHOW COLUMNS FROM `subject_groups`;

-- ===================================================================
-- Success message
-- ===================================================================
SELECT '========================================' AS '';
SELECT 'Academic Module Tables successfully setup!' AS Status;
SELECT 'All required tables and columns are now in place.' AS Note;
SELECT '========================================' AS '';

