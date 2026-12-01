-- Leave Approvals Tracking Table
-- This table tracks which approver has approved/rejected at which level

CREATE TABLE IF NOT EXISTS `leave_approvals` (
  `approval_id` int(11) NOT NULL AUTO_INCREMENT,
  `leave_id` int(11) NOT NULL,
  `approval_level` int(11) NOT NULL COMMENT 'Approval level (1, 2, 3, etc.)',
  `approver_type` enum('role','department') NOT NULL,
  `approver_id` int(11) NOT NULL,
  `approver_user_id` int(11) NOT NULL COMMENT 'The actual user who approved',
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `remarks` text DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `school_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`approval_id`),
  UNIQUE KEY `unique_leave_level_approver` (`leave_id`, `approval_level`, `approver_type`, `approver_id`),
  KEY `idx_leave_id` (`leave_id`),
  KEY `idx_approval_level` (`approval_level`),
  KEY `idx_school` (`school_id`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Leave approval tracking by level';

