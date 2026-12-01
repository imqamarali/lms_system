-- Table for storing school documentation
CREATE TABLE IF NOT EXISTS `documentations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `doc_type` varchar(100) DEFAULT NULL COMMENT 'Technical Proposal, Financial Proposal, MOU, etc.',
  `applied_from` varchar(255) DEFAULT NULL COMMENT 'Source/Origin of document',
  `description` text,
  `file` varchar(255) NOT NULL,
  `print_design_id` int(11) DEFAULT NULL COMMENT 'FK to print_designs table',
  `school_id` int(11) NOT NULL,
  `session_id` int(11) NOT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `school_id` (`school_id`),
  KEY `session_id` (`session_id`),
  KEY `print_design_id` (`print_design_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

