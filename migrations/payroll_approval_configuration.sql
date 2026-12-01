-- Payroll Approval Configuration Table
-- This table stores approval workflow settings for payroll by department

CREATE TABLE IF NOT EXISTS `payroll_approval_config` (
  `config_id` int(11) NOT NULL AUTO_INCREMENT,
  `department_id` int(11) NOT NULL,
  `approver_role_id` int(11) NOT NULL,
  `multi_level_approval` tinyint(1) DEFAULT 0 COMMENT '1 = Requires 2 approvers, 0 = Single approver',
  `auto_approve_days` int(11) DEFAULT 0 COMMENT 'Auto-approve after N days, 0 = disabled',
  `is_active` tinyint(1) DEFAULT 1,
  `school_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`config_id`),
  UNIQUE KEY `unique_dept_school` (`department_id`, `school_id`),
  KEY `idx_department` (`department_id`),
  KEY `idx_school` (`school_id`),
  KEY `idx_approver_role` (`approver_role_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Payroll approval workflow configuration';

-- Sample data (optional)
-- INSERT INTO `payroll_approval_config` 
-- (`department_id`, `approver_role_id`, `multi_level_approval`, `auto_approve_days`, `school_id`) 
-- VALUES 
-- (1, 1, 0, 0, 1),  -- Super Admin can approve Math Dept payroll
-- (2, 2, 1, 7, 1);  -- Admin requires multi-level approval for Science Dept, auto-approve after 7 days

