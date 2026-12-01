-- =============================================
-- Noticeboard System Migration
-- Description: Creates tables for noticeboard functionality
-- Author: System Generated
-- Date: 2025-12-03
-- =============================================

-- Create noticeboard table
CREATE TABLE IF NOT EXISTS `noticeboard` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `school_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `category` enum('academic','events','exams','reminders','general','holiday','policy','homework') NOT NULL DEFAULT 'general',
  `priority` enum('normal','urgent','important') NOT NULL DEFAULT 'normal',
  `target_audience` enum('all','students','teachers','staff','parents','specific') NOT NULL DEFAULT 'all',
  `target_class_ids` varchar(255) DEFAULT NULL COMMENT 'Comma-separated class IDs for specific targeting',
  `target_section_ids` varchar(255) DEFAULT NULL COMMENT 'Comma-separated section IDs for specific targeting',
  `attachment_path` varchar(500) DEFAULT NULL,
  `attachment_name` varchar(255) DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `is_pinned` tinyint(1) NOT NULL DEFAULT 0,
  `views_count` int(11) NOT NULL DEFAULT 0,
  `created_by` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_category` (`category`),
  KEY `idx_priority` (`priority`),
  KEY `idx_target_audience` (`target_audience`),
  KEY `idx_dates` (`start_date`,`end_date`),
  KEY `idx_active` (`is_active`,`is_deleted`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create noticeboard views tracking table
CREATE TABLE IF NOT EXISTS `noticeboard_views` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `noticeboard_id` int(11) NOT NULL,
  `school_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `user_type` enum('student','teacher','staff','parent','admin') NOT NULL,
  `viewed_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ip_address` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_noticeboard_id` (`noticeboard_id`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_user` (`user_id`,`user_type`),
  FOREIGN KEY (`noticeboard_id`) REFERENCES `noticeboard` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create noticeboard notifications table (for push notifications)
CREATE TABLE IF NOT EXISTS `noticeboard_notifications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `noticeboard_id` int(11) NOT NULL,
  `school_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `user_type` enum('student','teacher','staff','parent','admin') NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `is_sent` tinyint(1) NOT NULL DEFAULT 0,
  `sent_at` datetime DEFAULT NULL,
  `read_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_noticeboard_id` (`noticeboard_id`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_user` (`user_id`,`user_type`,`is_read`),
  FOREIGN KEY (`noticeboard_id`) REFERENCES `noticeboard` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert permissions for noticeboard module
INSERT INTO `permissions` (`id`, `module`, `action`, `description`, `created_at`) VALUES
(NULL, 'noticeboard', 'view', 'View Noticeboard', NOW()),
(NULL, 'noticeboard', 'create', 'Create Notice', NOW()),
(NULL, 'noticeboard', 'edit', 'Edit Notice', NOW()),
(NULL, 'noticeboard', 'delete', 'Delete Notice', NOW()),
(NULL, 'noticeboard', 'manage', 'Manage All Notices', NOW())
ON DUPLICATE KEY UPDATE description=VALUES(description);

-- Create indexes for better performance
ALTER TABLE `noticeboard` 
  ADD INDEX `idx_created_by` (`created_by`),
  ADD INDEX `idx_is_pinned` (`is_pinned`,`is_active`);

-- Add sample data (optional - uncomment if needed)
-- Note: This will insert sample notices for the first active school in your database
-- If you want to specify a different school_id, replace @school_id with your school_id value

-- Set school_id variable from the first active school (or change to specific school_id)
SET @school_id = (SELECT school_id FROM school WHERE (is_deleted = 0 OR is_deleted IS NULL) LIMIT 1);
SET @admin_user = (SELECT id FROM system_users WHERE role_id IN (1, 2) LIMIT 1);

-- Uncomment below to insert sample data
/*
INSERT INTO `noticeboard` 
(`school_id`, `title`, `description`, `category`, `priority`, `target_audience`, `start_date`, `created_by`) 
VALUES 
(@school_id, 'Welcome to New Academic Session', 'We are pleased to announce the beginning of the new academic session. All students are requested to attend the orientation program on the first day. Please ensure you have all required materials and documents.', 'academic', 'important', 'all', CURDATE(), @admin_user),
(@school_id, 'Mid-Term Examinations Schedule', 'The mid-term examinations will be conducted from next week. Please check your class schedule for detailed timings. Students are advised to prepare well and arrive 15 minutes before the exam time.', 'exams', 'urgent', 'students', CURDATE(), @admin_user),
(@school_id, 'Parent-Teacher Meeting', 'Monthly parent-teacher meeting scheduled for next Friday at 4:00 PM. Your presence is highly appreciated to discuss your child''s academic progress and performance.', 'events', 'normal', 'parents', CURDATE(), @admin_user),
(@school_id, 'School Holiday Notice', 'School will remain closed on Monday for a national holiday. Classes will resume on Tuesday as per normal schedule.', 'holiday', 'normal', 'all', CURDATE(), @admin_user),
(@school_id, 'Mathematics Homework Reminder', 'Students of Grade 8 are reminded to submit their mathematics homework by Friday. Late submissions will not be accepted.', 'homework', 'important', 'students', CURDATE(), @admin_user);
*/

-- Alternative: If you want to insert for a specific school_id, use this instead:
-- Replace YOUR_SCHOOL_ID and YOUR_ADMIN_USER_ID with actual values
/*
INSERT INTO `noticeboard` 
(`school_id`, `title`, `description`, `category`, `priority`, `target_audience`, `start_date`, `created_by`) 
VALUES 
(YOUR_SCHOOL_ID, 'Welcome to New Academic Session', 'We are pleased to announce the beginning of the new academic session.', 'academic', 'important', 'all', CURDATE(), YOUR_ADMIN_USER_ID);
*/

-- Migration completed successfully

