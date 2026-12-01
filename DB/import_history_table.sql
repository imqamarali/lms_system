-- import_history table
-- Tracks all import operations and their status

CREATE TABLE IF NOT EXISTS `import_history` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `import_type` varchar(50) NOT NULL COMMENT 'students, staff, classes, sections',
  `filename` varchar(255) NOT NULL COMMENT 'Original filename',
  `file_path` varchar(500) DEFAULT NULL COMMENT 'Path to saved import file',
  `total_records` int(11) DEFAULT 0,
  `records_imported` int(11) DEFAULT 0,
  `records_failed` int(11) DEFAULT 0,
  `status` enum('pending','processing','completed','failed','cancelled') DEFAULT 'pending',
  `error_log` text DEFAULT NULL,
  `uploaded_by` int(11) NOT NULL,
  `school_id` int(11) NOT NULL,
  `session_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `started_at` datetime DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_session_id` (`session_id`),
  KEY `idx_import_type` (`import_type`),
  KEY `idx_status` (`status`),
  KEY `idx_uploaded_by` (`uploaded_by`),
  KEY `idx_created_at` (`created_at`),
  KEY `idx_school_status` (`school_id`, `status`),
  KEY `idx_school_type` (`school_id`, `import_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ALTER TABLE statements for existing tables
-- Run these if the table already exists

-- Add 'cancelled' status to enum
ALTER TABLE `import_history` 
MODIFY COLUMN `status` enum('pending','processing','completed','failed','cancelled') DEFAULT 'pending';

-- Add updated_at timestamp column
ALTER TABLE `import_history` 
ADD COLUMN `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP AFTER `completed_at`;

-- Add additional indexes for better query performance
ALTER TABLE `import_history` 
ADD INDEX `idx_created_at` (`created_at`),
ADD INDEX `idx_school_status` (`school_id`, `status`),
ADD INDEX `idx_school_type` (`school_id`, `import_type`);

