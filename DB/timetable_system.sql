-- ============================================================================
-- TIMETABLE MANAGEMENT SYSTEM - Database Schema
-- ============================================================================
-- This script creates all necessary tables for comprehensive timetable management
-- ============================================================================

-- Create time_periods table for defining school periods/slots
CREATE TABLE IF NOT EXISTS `time_periods` (
    `id` INT(11) AUTO_INCREMENT PRIMARY KEY,
    `period_name` VARCHAR(100) NOT NULL COMMENT 'e.g., Period 1, Morning Assembly',
    `start_time` TIME NOT NULL,
    `end_time` TIME NOT NULL,
    `period_order` INT(11) NOT NULL COMMENT 'Display order (1, 2, 3...)',
    `is_break` TINYINT(1) DEFAULT 0 COMMENT '1 for breaks/lunch, 0 for class periods',
    `school_id` INT(11) NOT NULL,
    `session_id` INT(11) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_school_session` (`school_id`, `session_id`),
    INDEX `idx_period_order` (`period_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Defines time periods/slots for the school day';

-- Create or Update timetables table for daily schedule
CREATE TABLE IF NOT EXISTS `timetables` (
    `id` INT(11) AUTO_INCREMENT PRIMARY KEY,
    `class_id` INT(11) NOT NULL,
    `section_id` INT(11) DEFAULT NULL COMMENT 'NULL means applies to all sections',
    `subject_id` INT(11) NOT NULL,
    `teacher_id` INT(11) NOT NULL,
    `time_period_id` INT(11) NOT NULL COMMENT 'FK to time_periods',
    `day_of_week` TINYINT(1) NOT NULL COMMENT '1=Monday, 2=Tuesday, ... 5=Friday, 6=Saturday',
    `room_number` VARCHAR(50) DEFAULT NULL COMMENT 'Classroom/Lab number',
    `notes` TEXT DEFAULT NULL COMMENT 'Special instructions',
    `school_id` INT(11) NOT NULL,
    `session_id` INT(11) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `unique_schedule` (`class_id`, `section_id`, `time_period_id`, `day_of_week`, `session_id`),
    INDEX `idx_class_section` (`class_id`, `section_id`),
    INDEX `idx_teacher` (`teacher_id`),
    INDEX `idx_subject` (`subject_id`),
    INDEX `idx_school_session` (`school_id`, `session_id`),
    INDEX `idx_day_period` (`day_of_week`, `time_period_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Main timetable entries with schedules';

-- Create timetable_templates table for saving reusable templates
CREATE TABLE IF NOT EXISTS `timetable_templates` (
    `id` INT(11) AUTO_INCREMENT PRIMARY KEY,
    `template_name` VARCHAR(255) NOT NULL,
    `class_id` INT(11) NOT NULL,
    `section_id` INT(11) DEFAULT NULL,
    `template_data` LONGTEXT NOT NULL COMMENT 'JSON data of complete timetable',
    `school_id` INT(11) NOT NULL,
    `session_id` INT(11) NOT NULL,
    `created_by` INT(11) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_class` (`class_id`),
    INDEX `idx_school_session` (`school_id`, `session_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Reusable timetable templates';

-- Create teacher_availability table (optional - for conflict checking)
CREATE TABLE IF NOT EXISTS `teacher_availability` (
    `id` INT(11) AUTO_INCREMENT PRIMARY KEY,
    `teacher_id` INT(11) NOT NULL,
    `day_of_week` TINYINT(1) NOT NULL,
    `start_time` TIME NOT NULL,
    `end_time` TIME NOT NULL,
    `is_available` TINYINT(1) DEFAULT 1 COMMENT '1=Available, 0=Not Available',
    `school_id` INT(11) NOT NULL,
    `session_id` INT(11) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_teacher` (`teacher_id`),
    INDEX `idx_day` (`day_of_week`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Teacher availability for scheduling';

-- Insert default time periods (example - modify as needed)
INSERT INTO `time_periods` (`period_name`, `start_time`, `end_time`, `period_order`, `is_break`, `school_id`, `session_id`) VALUES
('Period 1', '08:00:00', '08:45:00', 1, 0, 1, 2025),
('Period 2', '08:45:00', '09:30:00', 2, 0, 1, 2025),
('Period 3', '09:30:00', '10:15:00', 3, 0, 1, 2025),
('Break', '10:15:00', '10:30:00', 4, 1, 1, 2025),
('Period 4', '10:30:00', '11:15:00', 5, 0, 1, 2025),
('Period 5', '11:15:00', '12:00:00', 6, 0, 1, 2025),
('Lunch Break', '12:00:00', '12:45:00', 7, 1, 1, 2025),
('Period 6', '12:45:00', '01:30:00', 8, 0, 1, 2025),
('Period 7', '01:30:00', '02:15:00', 9, 0, 1, 2025),
('Period 8', '02:15:00', '03:00:00', 10, 0, 1, 2025)
ON DUPLICATE KEY UPDATE updated_at = CURRENT_TIMESTAMP;

-- ============================================================================
-- Verification & Utility Queries
-- ============================================================================

-- Verify tables were created
SELECT 
    TABLE_NAME, 
    TABLE_ROWS, 
    CREATE_TIME
FROM 
    information_schema.TABLES 
WHERE 
    TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME IN ('time_periods', 'timetables', 'timetable_templates', 'teacher_availability')
ORDER BY 
    TABLE_NAME;

-- ============================================================================
-- Sample Query: View Complete Timetable for a Class
-- ============================================================================
/*
SELECT 
    tt.id,
    tt.day_of_week,
    CASE tt.day_of_week
        WHEN 1 THEN 'Monday'
        WHEN 2 THEN 'Tuesday'
        WHEN 3 THEN 'Wednesday'
        WHEN 4 THEN 'Thursday'
        WHEN 5 THEN 'Friday'
        WHEN 6 THEN 'Saturday'
        WHEN 7 THEN 'Sunday'
    END as day_name,
    tp.period_name,
    tp.start_time,
    tp.end_time,
    c.class_name,
    s.section_name,
    sub.subject_name,
    CONCAT(t.first_name, ' ', t.last_name) as teacher_name,
    tt.room_number,
    tt.notes
FROM timetables tt
INNER JOIN time_periods tp ON tt.time_period_id = tp.id
INNER JOIN classes c ON tt.class_id = c.id
LEFT JOIN sections s ON tt.section_id = s.id
INNER JOIN subjects sub ON tt.subject_id = sub.id
INNER JOIN system_users t ON tt.teacher_id = t.id
WHERE tt.class_id = 1 
  AND tt.school_id = 1
  AND tt.session_id = 2025
ORDER BY tt.day_of_week, tp.period_order;
*/

-- ============================================================================
-- END OF TIMETABLE SYSTEM SCHEMA
-- ============================================================================

