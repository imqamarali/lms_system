-- ============================================================================
-- CRM Pipeline Stages - Dynamic Stage Management
-- ============================================================================
-- Creates table for managing custom sales pipeline stages
-- ============================================================================

CREATE TABLE IF NOT EXISTS `crm_pipeline_stages` (
  `stage_id` INT(11) NOT NULL AUTO_INCREMENT,
  `stage_name` VARCHAR(100) NOT NULL,
  `stage_code` VARCHAR(50) NOT NULL,
  `stage_color` VARCHAR(20) DEFAULT '#6c757d',
  `stage_icon` VARCHAR(50) DEFAULT 'fa-circle',
  `stage_order` INT(11) DEFAULT 0,
  `is_active` TINYINT(1) DEFAULT 1,
  `is_system` TINYINT(1) DEFAULT 0 COMMENT '1 = System stage (cannot delete), 0 = Custom',
  `description` TEXT DEFAULT NULL,
  `school_id` INT(11) DEFAULT NULL,
  `created_by` INT(11) DEFAULT NULL,
  `updated_by` INT(11) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`stage_id`),
  UNIQUE KEY `unique_stage_code_school` (`stage_code`, `school_id`),
  KEY `idx_school_active` (`school_id`, `is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Stores custom pipeline stages for CRM';

-- Insert default system stages
INSERT INTO `crm_pipeline_stages` (`stage_name`, `stage_code`, `stage_color`, `stage_icon`, `stage_order`, `is_system`, `school_id`) VALUES
('Prospecting', 'prospecting', '#6c757d', 'fa-search', 1, 1, NULL),
('Qualification', 'qualification', '#17a2b8', 'fa-filter', 2, 1, NULL),
('Proposal', 'proposal', '#ffc107', 'fa-file-text', 3, 1, NULL),
('Negotiation', 'negotiation', '#6f42c1', 'fa-handshake-o', 4, 1, NULL),
('Closed Won', 'closed_won', '#28a745', 'fa-trophy', 5, 1, NULL),
('Closed Lost', 'closed_lost', '#dc3545', 'fa-times-circle', 6, 1, NULL);

