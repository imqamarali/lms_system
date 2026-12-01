-- ============================================================
-- Activity Logs Enhancement
-- ============================================================
-- This script enhances the activitylogs table with additional
-- fields for better tracking and auditing
-- ============================================================

-- Check if the activitylogs table exists, if not create it
CREATE TABLE IF NOT EXISTS `activitylogs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `activity` text NOT NULL,
  `activitytype` varchar(100) DEFAULT NULL,
  `refid` varchar(100) DEFAULT NULL,
  `module` varchar(100) DEFAULT NULL,
  `uid` int(11) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `additional_data` text DEFAULT NULL,
  `date` date DEFAULT NULL,
  `datetime` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_uid` (`uid`),
  KEY `idx_date` (`date`),
  KEY `idx_datetime` (`datetime`),
  KEY `idx_module` (`module`),
  KEY `idx_activitytype` (`activitytype`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Add new columns if they don't exist (for existing installations)
ALTER TABLE `activitylogs` 
ADD COLUMN IF NOT EXISTS `module` varchar(100) DEFAULT NULL AFTER `refid`,
ADD COLUMN IF NOT EXISTS `ip_address` varchar(45) DEFAULT NULL AFTER `uid`,
ADD COLUMN IF NOT EXISTS `user_agent` text DEFAULT NULL AFTER `ip_address`,
ADD COLUMN IF NOT EXISTS `additional_data` text DEFAULT NULL AFTER `user_agent`,
ADD COLUMN IF NOT EXISTS `datetime` datetime DEFAULT NULL AFTER `date`;

-- Add indexes for better performance
ALTER TABLE `activitylogs`
ADD INDEX IF NOT EXISTS `idx_uid` (`uid`),
ADD INDEX IF NOT EXISTS `idx_date` (`date`),
ADD INDEX IF NOT EXISTS `idx_datetime` (`datetime`),
ADD INDEX IF NOT EXISTS `idx_module` (`module`),
ADD INDEX IF NOT EXISTS `idx_activitytype` (`activitytype`);

-- Update datetime column for existing records that don't have it
UPDATE `activitylogs` 
SET `datetime` = CONCAT(`date`, ' 00:00:00') 
WHERE `datetime` IS NULL AND `date` IS NOT NULL;

-- ============================================================
-- Sample Activity Types for Reference
-- ============================================================
-- login          - User login
-- logout         - User logout
-- login_failed   - Failed login attempt
-- create         - Create new record
-- update         - Update existing record
-- delete         - Delete record
-- view           - View/access resource
-- export         - Export data
-- import         - Import data
-- truncate       - Truncate system
-- restore        - Restore from backup
-- ============================================================

-- ============================================================
-- Sample Modules for Reference
-- ============================================================
-- authentication - Login/logout activities
-- students       - Student management
-- staff          - Staff management
-- fee            - Fee management
-- exam           - Examination activities
-- attendance     - Attendance tracking
-- system         - System-level actions
-- settings       - Configuration changes
-- documentation  - Document management
-- meetings       - Online meetings
-- support        - Support tickets
-- reporting      - Report generation
-- ============================================================

-- Insert sample activity logs (optional - for testing)
-- INSERT INTO `activitylogs` (`activity`, `activitytype`, `refid`, `module`, `uid`, `ip_address`, `user_agent`, `additional_data`, `date`, `datetime`) VALUES
-- ('System initialization completed', 'system', NULL, 'system', 0, '127.0.0.1', 'System', '{"version": "1.0"}', CURDATE(), NOW()),
-- ('Activity logs system installed', 'create', NULL, 'system', 1, '127.0.0.1', 'Mozilla/5.0', '{"installation": "success"}', CURDATE(), NOW());

-- ============================================================
-- Maintenance Queries
-- ============================================================

-- Query to view recent activity logs with user information
-- SELECT al.*, 
--        CONCAT(su.first_name, ' ', su.last_name) as user_name,
--        su.username,
--        r.name as role_name
-- FROM activitylogs al
-- LEFT JOIN system_users su ON al.uid = su.id
-- LEFT JOIN roles r ON su.role_id = r.id
-- ORDER BY al.datetime DESC
-- LIMIT 100;

-- Query to count activities by type
-- SELECT activitytype, COUNT(*) as count
-- FROM activitylogs
-- GROUP BY activitytype
-- ORDER BY count DESC;

-- Query to count activities by module
-- SELECT module, COUNT(*) as count
-- FROM activitylogs
-- WHERE module IS NOT NULL
-- GROUP BY module
-- ORDER BY count DESC;

-- Query to find most active users
-- SELECT al.uid, 
--        CONCAT(su.first_name, ' ', su.last_name) as user_name,
--        COUNT(*) as activity_count
-- FROM activitylogs al
-- LEFT JOIN system_users su ON al.uid = su.id
-- WHERE al.uid > 0
-- GROUP BY al.uid
-- ORDER BY activity_count DESC
-- LIMIT 10;

-- Query to delete logs older than 90 days
-- DELETE FROM activitylogs WHERE date < DATE_SUB(CURDATE(), INTERVAL 90 DAY);

-- ============================================================
-- IMPORTANT NOTES
-- ============================================================
-- 1. The activitylogs table can grow very large over time
-- 2. Consider implementing regular cleanup jobs (e.g., delete logs older than 90 days)
-- 3. Monitor table size and performance
-- 4. Consider archiving old logs instead of deleting them
-- 5. Regularly review and analyze activity patterns for security
-- ============================================================

SELECT 'Activity Logs Enhancement completed successfully!' as Status;

