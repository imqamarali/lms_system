-- ============================================================================
-- COMPLETE TIMETABLE SYSTEM INSTALLATION
-- ============================================================================
-- This script sets up EVERYTHING needed for the timetable system
-- Run this ONCE to set up all tables and sample data
-- ============================================================================

-- ============================================================================
-- STEP 1: Create time_periods table
-- ============================================================================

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

-- ============================================================================
-- STEP 2: Update timetables table structure
-- ============================================================================

-- Add time_period_id column
ALTER TABLE `timetables` 
ADD COLUMN IF NOT EXISTS `time_period_id` INT(11) NULL COMMENT 'FK to time_periods' AFTER `teacher_id`;

-- Add day_of_week column  
ALTER TABLE `timetables` 
ADD COLUMN IF NOT EXISTS `day_of_week` TINYINT(1) NULL COMMENT '1=Mon,2=Tue,3=Wed,4=Thu,5=Fri' AFTER `time_period_id`;

-- Add room_number column
ALTER TABLE `timetables` 
ADD COLUMN IF NOT EXISTS `room_number` VARCHAR(50) NULL COMMENT 'Classroom number' AFTER `day_of_week`;

-- Add notes column
ALTER TABLE `timetables` 
ADD COLUMN IF NOT EXISTS `notes` TEXT NULL COMMENT 'Special instructions' AFTER `room_number`;

-- Add indexes
ALTER TABLE `timetables`
ADD INDEX IF NOT EXISTS `idx_time_period` (`time_period_id`),
ADD INDEX IF NOT EXISTS `idx_day_of_week` (`day_of_week`);

-- ============================================================================
-- STEP 3: Create timetable_templates table
-- ============================================================================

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

-- ============================================================================
-- STEP 4: Insert DEFAULT Time Periods (for school_id=1, session_id=2025)
-- ============================================================================
-- Modify school_id and session_id as needed for your setup

-- Clear existing periods for this school/session to avoid duplicates
DELETE FROM `time_periods` WHERE `school_id` = 1 AND `session_id` = 2025;

-- Insert comprehensive daily schedule
INSERT INTO `time_periods` 
    (`period_name`, `start_time`, `end_time`, `period_order`, `is_break`, `school_id`, `session_id`) 
VALUES
    ('Assembly', '07:45:00', '08:00:00', 1, 0, 1, 2025),
    ('Period 1', '08:00:00', '08:45:00', 2, 0, 1, 2025),
    ('Period 2', '08:45:00', '09:30:00', 3, 0, 1, 2025),
    ('Period 3', '09:30:00', '10:15:00', 4, 0, 1, 2025),
    ('Short Break', '10:15:00', '10:30:00', 5, 1, 1, 2025),
    ('Period 4', '10:30:00', '11:15:00', 6, 0, 1, 2025),
    ('Period 5', '11:15:00', '12:00:00', 7, 0, 1, 2025),
    ('Lunch Break', '12:00:00', '12:45:00', 8, 1, 1, 2025),
    ('Period 6', '12:45:00', '01:30:00', 9, 0, 1, 2025),
    ('Period 7', '01:30:00', '02:15:00', 10, 0, 1, 2025),
    ('Period 8', '02:15:00', '03:00:00', 11, 0, 1, 2025);

-- ============================================================================
-- STEP 5: Insert SAMPLE Timetable Entries (Optional - for testing)
-- ============================================================================
-- This assumes you have:
-- - class_id = 1 (e.g., Class 10)
-- - section_id = 1 (e.g., Section A)
-- - subject_id = 1, 2, 3, etc. (Math, Science, English, etc.)
-- - teacher_id = 1, 2, 3, etc. (Your teachers)
-- Modify or comment out this section if not needed

-- Sample Monday Schedule for Class 1
INSERT INTO `timetables` 
    (`class_id`, `section_id`, `subject_id`, `teacher_id`, `time_period_id`, `day_of_week`, `room_number`, `school_id`, `session_id`)
VALUES
    -- Monday
    (1, NULL, 1, 1, 2, 1, '101', 1, 2025),  -- Period 1: Math
    (1, NULL, 2, 2, 3, 1, '101', 1, 2025),  -- Period 2: English
    (1, NULL, 3, 3, 4, 1, 'Lab 1', 1, 2025), -- Period 3: Science
    (1, NULL, 4, 4, 6, 1, '101', 1, 2025),  -- Period 4: Social Studies
    (1, NULL, 5, 5, 7, 1, 'Lab 2', 1, 2025), -- Period 5: Computer Science
    
    -- Tuesday
    (1, NULL, 2, 2, 2, 2, '101', 1, 2025),  -- Period 1: English
    (1, NULL, 1, 1, 3, 2, '101', 1, 2025),  -- Period 2: Math
    (1, NULL, 6, 6, 4, 2, 'Gym', 1, 2025),  -- Period 3: PE
    (1, NULL, 3, 3, 6, 2, 'Lab 1', 1, 2025), -- Period 4: Science
    
    -- Wednesday
    (1, NULL, 1, 1, 2, 3, '101', 1, 2025),  -- Period 1: Math
    (1, NULL, 4, 4, 3, 3, '101', 1, 2025),  -- Period 2: Social Studies
    (1, NULL, 2, 2, 4, 3, '101', 1, 2025),  -- Period 3: English
    
    -- Thursday
    (1, NULL, 3, 3, 2, 4, 'Lab 1', 1, 2025), -- Period 1: Science
    (1, NULL, 1, 1, 3, 4, '101', 1, 2025),  -- Period 2: Math
    (1, NULL, 5, 5, 4, 4, 'Lab 2', 1, 2025), -- Period 3: Computer
    
    -- Friday
    (1, NULL, 2, 2, 2, 5, '101', 1, 2025),  -- Period 1: English
    (1, NULL, 6, 6, 3, 5, 'Gym', 1, 2025),  -- Period 2: PE
    (1, NULL, 1, 1, 4, 5, '101', 1, 2025)   -- Period 3: Math
ON DUPLICATE KEY UPDATE updated_at = CURRENT_TIMESTAMP;

-- ============================================================================
-- VERIFICATION
-- ============================================================================

-- Check time_periods table
SELECT 'Time Periods:' as Info;
SELECT * FROM time_periods WHERE school_id = 1 AND session_id = 2025 ORDER BY period_order;

-- Check timetables table structure
SELECT 'Timetables Table Structure:' as Info;
DESCRIBE timetables;

-- Check sample timetable entries
SELECT 'Sample Timetable Entries:' as Info;
SELECT 
    tt.id,
    CASE tt.day_of_week
        WHEN 1 THEN 'Monday'
        WHEN 2 THEN 'Tuesday'
        WHEN 3 THEN 'Wednesday'
        WHEN 4 THEN 'Thursday'
        WHEN 5 THEN 'Friday'
        ELSE 'Weekend'
    END as Day,
    tp.period_name as Period,
    tp.start_time,
    tp.end_time,
    c.class_name as Class,
    IFNULL(s.section_name, 'All Sections') as Section,
    sub.subject_name as Subject,
    CONCAT(t.first_name, ' ', t.last_name) as Teacher,
    tt.room_number as Room
FROM timetables tt
LEFT JOIN time_periods tp ON tt.time_period_id = tp.id
LEFT JOIN classes c ON tt.class_id = c.id
LEFT JOIN sections s ON tt.section_id = s.id
LEFT JOIN subjects sub ON tt.subject_id = sub.id
LEFT JOIN system_users t ON tt.teacher_id = t.id
WHERE tt.school_id = 1 AND tt.session_id = 2025
ORDER BY tt.day_of_week, tp.period_order
LIMIT 20;

-- ============================================================================
-- SUCCESS MESSAGE
-- ============================================================================
SELECT '✅ TIMETABLE SYSTEM INSTALLATION COMPLETE!' as Status;
SELECT 'Now refresh your browser and go to Academic > Timetable' as NextStep;

