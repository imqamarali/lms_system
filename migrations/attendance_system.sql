-- =====================================================
-- ATTENDANCE SYSTEM - DATABASE SCHEMA
-- =====================================================
DROP TABLE IF EXISTS `attendance`;
DROP TABLE IF EXISTS `attendance_statistics`;
DROP TABLE IF EXISTS `attendance_settings`;

-- Create attendance table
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
    KEY `idx_school_session` (`school_id`, `session_id`),
    KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- For existing attendance tables, add period_id column if it doesn't exist
-- Run this separately if table already exists:
-- ALTER TABLE `attendance` ADD COLUMN `period_id` INT(11) DEFAULT NULL COMMENT 'Time period ID when attendance was marked' AFTER `section_id`;
-- ALTER TABLE `attendance` ADD KEY `idx_period` (`period_id`);
-- ALTER TABLE `attendance` DROP INDEX `unique_attendance`;
-- ALTER TABLE `attendance` ADD UNIQUE KEY `unique_attendance` (`student_id`, `attendance_date`, `period_id`, `school_id`, `session_id`);

-- Create attendance statistics table (for quick reporting)
CREATE TABLE IF NOT EXISTS `attendance_statistics` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `student_id` INT(11) NOT NULL,
    `class_id` INT(11) NOT NULL,
    `section_id` INT(11) DEFAULT NULL,
    `month` INT(2) NOT NULL,
    `year` INT(4) NOT NULL,
    `total_days` INT(3) DEFAULT 0,
    `present_days` INT(3) DEFAULT 0,
    `absent_days` INT(3) DEFAULT 0,
    `late_days` INT(3) DEFAULT 0,
    `excused_days` INT(3) DEFAULT 0,
    `attendance_percentage` DECIMAL(5,2) DEFAULT 0.00,
    `school_id` INT(11) NOT NULL,
    `session_id` INT(11) NOT NULL,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `unique_student_month` (`student_id`, `class_id`, `month`, `year`, `school_id`, `session_id`),
    KEY `idx_student` (`student_id`),
    KEY `idx_class_section` (`class_id`, `section_id`),
    KEY `idx_month_year` (`month`, `year`),
    KEY `idx_school_session` (`school_id`, `session_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create attendance settings table
CREATE TABLE IF NOT EXISTS `attendance_settings` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `school_id` INT(11) NOT NULL,
    `working_days` VARCHAR(50) DEFAULT '1,2,3,4,5,6', -- 1=Mon, 7=Sun
    `attendance_required` TINYINT(1) DEFAULT 1,
    `late_threshold_minutes` INT(3) DEFAULT 15,
    `minimum_attendance_percentage` DECIMAL(5,2) DEFAULT 75.00,
    `notify_on_absent` TINYINT(1) DEFAULT 1,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `unique_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default attendance settings
INSERT INTO `attendance_settings` (`school_id`, `working_days`, `attendance_required`, `late_threshold_minutes`, `minimum_attendance_percentage`, `notify_on_absent`)
SELECT DISTINCT school_id, '1,2,3,4,5,6', 1, 15, 75.00, 1
FROM system_users
WHERE school_id IS NOT NULL
ON DUPLICATE KEY UPDATE updated_at = CURRENT_TIMESTAMP;

-- =====================================================
-- INDEXES FOR PERFORMANCE
-- =====================================================

-- Add indexes for faster queries
ALTER TABLE `attendance`
    ADD INDEX `idx_date_class` (`attendance_date`, `class_id`),
    ADD INDEX `idx_date_range` (`attendance_date`, `school_id`, `session_id`);

-- =====================================================
-- SAMPLE DATA (Optional - for testing)
-- =====================================================

-- Uncomment below to insert sample attendance data
/*
INSERT INTO `attendance` (`student_id`, `class_id`, `section_id`, `attendance_date`, `status`, `school_id`, `session_id`, `marked_by`)
SELECT 
    s.student_id,
    s.class_id,
    s.section_id,
    CURDATE() - INTERVAL (FLOOR(RAND() * 7)) DAY as attendance_date,
    ELT(FLOOR(1 + RAND() * 4), 'present', 'absent', 'late', 'excused') as status,
    s.school_id,
    s.session_id,
    1 as marked_by
FROM students s
WHERE s.disable_id IS NULL
LIMIT 100;
*/

