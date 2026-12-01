-- ============================================================================
-- TIMETABLE SYSTEM V2 - Complete Database Schema
-- ============================================================================
-- This drops old tables and creates new optimized structure
-- ============================================================================

-- DROP OLD TABLES (BE CAREFUL - THIS DELETES DATA!)
DROP TABLE IF EXISTS `timetable_templates`;
DROP TABLE IF EXISTS `teacher_availability`;
DROP TABLE IF EXISTS `timetables`;
DROP TABLE IF EXISTS `time_periods`;

-- ============================================================================
-- TIMETABLE SETTINGS TABLE
-- ============================================================================
CREATE TABLE `timetable_settings` (
  `id` INT(11) AUTO_INCREMENT PRIMARY KEY,
  `class_id` INT(11) DEFAULT NULL COMMENT 'NULL = global settings',
  `section_id` INT(11) DEFAULT NULL COMMENT 'NULL = class-level settings',
  `days_per_week` TINYINT(1) DEFAULT 5 COMMENT 'Working days (5 or 6)',
  `school_start_time` TIME DEFAULT '08:00:00',
  `school_end_time` TIME DEFAULT '15:00:00',
  `period_duration` INT(11) DEFAULT 45 COMMENT 'Minutes per period',
  `assembly_time` TIME DEFAULT '07:45:00',
  `assembly_duration` INT(11) DEFAULT 15 COMMENT 'Minutes',
  `lunch_break_time` TIME DEFAULT '12:00:00',
  `lunch_break_duration` INT(11) DEFAULT 45 COMMENT 'Minutes',
  `periods_before_lunch` INT(11) DEFAULT 5,
  `short_break_time` TIME DEFAULT '00:00:00' COMMENT 'Deprecated - not used',
  `short_break_duration` INT(11) DEFAULT 0 COMMENT 'Deprecated - not used',
  `periods_before_short_break` INT(11) DEFAULT 0 COMMENT 'Deprecated - not used',
  `school_id` INT(11) NOT NULL,
  `session_id` INT(11) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `unique_settings` (`class_id`, `section_id`, `school_id`, `session_id`),
  INDEX `idx_school_session` (`school_id`, `session_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Timetable generation settings';

-- ============================================================================
-- TIME PERIODS TABLE (Auto-generated from settings)
-- ============================================================================
CREATE TABLE `time_periods` (
  `id` INT(11) AUTO_INCREMENT PRIMARY KEY,
  `period_name` VARCHAR(100) NOT NULL,
  `start_time` TIME NOT NULL,
  `end_time` TIME NOT NULL,
  `period_order` INT(11) NOT NULL,
  `period_type` ENUM('assembly','class','lunch_break') DEFAULT 'class' COMMENT 'short_break removed - only lunch break used',
  `class_id` INT(11) DEFAULT NULL COMMENT 'NULL = applies to all classes',
  `section_id` INT(11) DEFAULT NULL COMMENT 'NULL = applies to all sections',
  `school_id` INT(11) NOT NULL,
  `session_id` INT(11) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_school_session` (`school_id`, `session_id`),
  INDEX `idx_class_section` (`class_id`, `section_id`),
  INDEX `idx_period_order` (`period_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Time periods generated from settings';

-- ============================================================================
-- TIMETABLES TABLE (Generated and manual entries)
-- ============================================================================
CREATE TABLE `timetables` (
  `id` INT(11) AUTO_INCREMENT PRIMARY KEY,
  `class_id` INT(11) NOT NULL,
  `section_id` INT(11) DEFAULT NULL,
  `subject_id` INT(11) NOT NULL,
  `teacher_id` INT(11) NOT NULL,
  `time_period_id` INT(11) NOT NULL,
  `day_of_week` TINYINT(1) NOT NULL COMMENT '1=Mon, 2=Tue, ... 6=Sat',
  `room_number` VARCHAR(50) DEFAULT NULL,
  `notes` TEXT DEFAULT NULL,
  `is_generated` TINYINT(1) DEFAULT 0 COMMENT '1=auto-generated, 0=manual',
  `school_id` INT(11) NOT NULL,
  `session_id` INT(11) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `unique_slot` (`class_id`, `section_id`, `time_period_id`, `day_of_week`, `session_id`),
  INDEX `idx_class_section` (`class_id`, `section_id`),
  INDEX `idx_teacher` (`teacher_id`),
  INDEX `idx_subject` (`subject_id`),
  INDEX `idx_school_session` (`school_id`, `session_id`),
  INDEX `idx_day_period` (`day_of_week`, `time_period_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Timetable entries';

-- ============================================================================
-- TIMETABLE GENERATION LOG
-- ============================================================================
CREATE TABLE `timetable_generation_log` (
  `id` INT(11) AUTO_INCREMENT PRIMARY KEY,
  `class_id` INT(11) NOT NULL,
  `section_id` INT(11) DEFAULT NULL,
  `total_periods` INT(11) NOT NULL,
  `filled_periods` INT(11) NOT NULL,
  `generation_status` ENUM('success','partial','failed') DEFAULT 'success',
  `generation_notes` TEXT DEFAULT NULL,
  `generated_by` INT(11) NOT NULL,
  `school_id` INT(11) NOT NULL,
  `session_id` INT(11) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_class_section` (`class_id`, `section_id`),
  INDEX `idx_school_session` (`school_id`, `session_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Track timetable generation history';

-- ============================================================================
-- VERIFICATION
-- ============================================================================
SELECT '✅ New timetable tables created successfully!' as Status;
SHOW TABLES LIKE '%timetable%';
SHOW TABLES LIKE '%time_%';

