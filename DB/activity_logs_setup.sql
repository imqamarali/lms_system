-- ============================================
-- Activity Logs System Setup
-- ============================================
-- This script creates the activity_logs table for tracking all system activities
-- 
-- Features:
-- - Track user activities (create, update, delete, view, login, logout, etc.)
-- - Module-based activity logging
-- - IP address and user agent tracking
-- - Reference linking to related records
-- - School-based multi-tenancy support
-- 
-- Usage:
-- 1. Run this SQL in your MySQL database
-- 2. The system will automatically log activities when configured
-- 
-- Author: System Administrator
-- Date: 2025-10-23
-- ============================================

-- Create activity_logs table
CREATE TABLE IF NOT EXISTS `activity_logs` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) DEFAULT NULL COMMENT 'User who performed the activity',
  `activity_type` VARCHAR(50) NOT NULL COMMENT 'Type: create, update, delete, view, login, logout, export, import',
  `module` VARCHAR(100) NOT NULL COMMENT 'Module name: students, staff, attendance, etc.',
  `action` VARCHAR(255) DEFAULT NULL COMMENT 'Specific action performed',
  `description` TEXT DEFAULT NULL COMMENT 'Detailed description of the activity',
  `reference_id` INT(11) DEFAULT NULL COMMENT 'ID of the related record',
  `reference_type` VARCHAR(100) DEFAULT NULL COMMENT 'Type of related record: student, staff, etc.',
  `ip_address` VARCHAR(45) DEFAULT NULL COMMENT 'IP address of the user',
  `user_agent` TEXT DEFAULT NULL COMMENT 'Browser user agent',
  `request_url` VARCHAR(500) DEFAULT NULL COMMENT 'Request URL',
  `request_method` VARCHAR(10) DEFAULT NULL COMMENT 'HTTP method: GET, POST, etc.',
  `school_id` INT(11) NOT NULL COMMENT 'School ID for multi-tenancy',
  `session_id` INT(11) DEFAULT NULL COMMENT 'Academic session ID',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_activity_type` (`activity_type`),
  KEY `idx_module` (`module`),
  KEY `idx_reference` (`reference_type`, `reference_id`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_created_at` (`created_at`),
  KEY `idx_ip_address` (`ip_address`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='System activity logs for audit trail';

-- Insert sample data for testing (optional)
INSERT INTO `activity_logs` (`user_id`, `activity_type`, `module`, `action`, `description`, `reference_id`, `reference_type`, `ip_address`, `user_agent`, `request_url`, `request_method`, `school_id`, `session_id`, `created_at`) VALUES
(1, 'login', 'system', 'User Login', 'Administrator logged into the system', NULL, NULL, '127.0.0.1', 'Mozilla/5.0', '/admin/index.php?r=site/login', 'POST', 1, 1, NOW()),
(1, 'create', 'students', 'Add Student', 'Created new student: Ahmed Khan (ADM2025001)', 1, 'student', '127.0.0.1', 'Mozilla/5.0', '/admin/index.php?r=students/savestudent', 'POST', 1, 1, DATE_SUB(NOW(), INTERVAL 5 MINUTE)),
(1, 'update', 'students', 'Update Student', 'Updated student information for Ahmed Khan (ADM2025001)', 1, 'student', '127.0.0.1', 'Mozilla/5.0', '/admin/index.php?r=students/savestudent', 'POST', 1, 1, DATE_SUB(NOW(), INTERVAL 3 MINUTE)),
(1, 'view', 'reporting', 'View Report', 'Viewed student attendance report', NULL, NULL, '127.0.0.1', 'Mozilla/5.0', '/admin/index.php?r=reporting/attendance_report', 'POST', 1, 1, DATE_SUB(NOW(), INTERVAL 2 MINUTE)),
(1, 'export', 'reporting', 'Export Data', 'Exported student list report', NULL, NULL, '127.0.0.1', 'Mozilla/5.0', '/admin/index.php?r=students/export', 'GET', 1, 1, DATE_SUB(NOW(), INTERVAL 1 MINUTE));

-- ============================================
-- Activity Log Helper Views (Optional)
-- ============================================

-- View for recent activities
CREATE OR REPLACE VIEW `v_recent_activities` AS
SELECT 
    al.id,
    al.user_id,
    CONCAT(u.first_name, ' ', u.last_name) AS user_name,
    u.email AS user_email,
    r.name AS role_name,
    al.activity_type,
    al.module,
    al.action,
    al.description,
    al.ip_address,
    al.created_at
FROM activity_logs al
LEFT JOIN system_users u ON u.id = al.user_id
LEFT JOIN roles r ON r.id = u.role_id
ORDER BY al.created_at DESC
LIMIT 100;

-- View for activity summary by user
CREATE OR REPLACE VIEW `v_user_activity_summary` AS
SELECT 
    u.id AS user_id,
    CONCAT(u.first_name, ' ', u.last_name) AS user_name,
    r.name AS role_name,
    COUNT(*) AS total_activities,
    COUNT(CASE WHEN al.activity_type = 'create' THEN 1 END) AS create_count,
    COUNT(CASE WHEN al.activity_type = 'update' THEN 1 END) AS update_count,
    COUNT(CASE WHEN al.activity_type = 'delete' THEN 1 END) AS delete_count,
    COUNT(CASE WHEN al.activity_type = 'view' THEN 1 END) AS view_count,
    MAX(al.created_at) AS last_activity
FROM activity_logs al
LEFT JOIN system_users u ON u.id = al.user_id
LEFT JOIN roles r ON r.id = u.role_id
GROUP BY u.id, user_name, r.name;

-- View for activity summary by module
CREATE OR REPLACE VIEW `v_module_activity_summary` AS
SELECT 
    al.module,
    COUNT(*) AS total_activities,
    COUNT(CASE WHEN al.activity_type = 'create' THEN 1 END) AS create_count,
    COUNT(CASE WHEN al.activity_type = 'update' THEN 1 END) AS update_count,
    COUNT(CASE WHEN al.activity_type = 'delete' THEN 1 END) AS delete_count,
    COUNT(CASE WHEN al.activity_type = 'view' THEN 1 END) AS view_count,
    COUNT(DISTINCT al.user_id) AS unique_users,
    MAX(al.created_at) AS last_activity
FROM activity_logs al
GROUP BY al.module;

-- ============================================
-- Cleanup Query (Optional - Run periodically)
-- ============================================
-- Delete activity logs older than 1 year
-- DELETE FROM activity_logs WHERE created_at < DATE_SUB(NOW(), INTERVAL 1 YEAR);

-- ============================================
-- Success Message
-- ============================================
SELECT 'Activity Logs System setup completed successfully!' AS Status;

