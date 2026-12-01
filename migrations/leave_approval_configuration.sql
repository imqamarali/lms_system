-- Leave Approval Configuration Table
-- This table stores approval workflow settings for leave applications by role or department
DROP table `leave_approval_config`;
CREATE TABLE IF NOT EXISTS `leave_approval_config` (
  `config_id` int(11) NOT NULL AUTO_INCREMENT,
  `applicant_role_id` int(11) NOT NULL COMMENT 'The role that applies for leave',
  `applicant_department_id` int(11) DEFAULT NULL COMMENT 'The department that applies for leave (NULL = all departments)',
  `approver_type` enum('role','department') NOT NULL COMMENT 'Type of approver: role or department',
  `approver_id` int(11) NOT NULL COMMENT 'ID of the role or department that can approve',
  `min_days` int(11) DEFAULT 0 COMMENT 'Minimum days for this approval level (0 = all leaves)',
  `max_days` int(11) DEFAULT NULL COMMENT 'Maximum days for this approval level (NULL = no limit)',
  `approval_level` int(11) DEFAULT 1 COMMENT 'Approval level/order (1 = first, 2 = second, etc.)',
  `is_active` tinyint(1) DEFAULT 1,
  `school_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`config_id`),
  UNIQUE KEY `unique_applicant_approver_level` (`applicant_role_id`, `applicant_department_id`, `approver_type`, `approver_id`, `approval_level`, `school_id`),
  KEY `idx_applicant_role` (`applicant_role_id`),
  KEY `idx_applicant_department` (`applicant_department_id`),
  KEY `idx_approver` (`approver_type`, `approver_id`),
  KEY `idx_school` (`school_id`),
  KEY `idx_approval_level` (`approval_level`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Leave approval workflow configuration';

-- Sample data (optional)
-- INSERT INTO `leave_approval_config` 
-- (`applicant_role_id`, `approver_type`, `approver_id`, `school_id`) 
-- VALUES 
-- (3, 'role', 1, 1),  -- Teacher leaves approved by Super Admin
-- (3, 'department', 1, 1);  -- Teacher leaves also approved by Academic Department

