-- ============================================
-- Documentation System Enhancement Migration
-- ============================================
-- This script adds missing columns and improves the documentation system
-- Run this ONLY if columns don't exist

-- Add missing columns to documentations table
ALTER TABLE `documentations` 
ADD COLUMN IF NOT EXISTS `file_size` BIGINT DEFAULT 0 COMMENT 'File size in bytes',
ADD COLUMN IF NOT EXISTS `file_type` VARCHAR(10) DEFAULT NULL COMMENT 'File extension',
ADD COLUMN IF NOT EXISTS `updated_at` DATETIME DEFAULT NULL COMMENT 'Last update timestamp',
ADD COLUMN IF NOT EXISTS `updated_by` INT DEFAULT NULL COMMENT 'User who last updated',
ADD COLUMN IF NOT EXISTS `created_by` INT DEFAULT NULL COMMENT 'User who created the document',
ADD INDEX idx_school_session (`school_id`, `session_id`),
ADD INDEX idx_doc_type (`doc_type`),
ADD INDEX idx_created_at (`created_at`);

-- Add missing columns to print_designs table
ALTER TABLE `print_designs` 
ADD COLUMN IF NOT EXISTS `updated_at` DATETIME DEFAULT NULL COMMENT 'Last update timestamp',
ADD COLUMN IF NOT EXISTS `updated_by` INT DEFAULT NULL COMMENT 'User who last updated',
ADD INDEX idx_school_session (`school_id`, `session_id`),
ADD INDEX idx_title (`title`);

-- Create document_logs table for audit trail (optional but recommended)
CREATE TABLE IF NOT EXISTS `document_logs` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `document_id` INT NOT NULL,
  `action` VARCHAR(50) NOT NULL COMMENT 'created, updated, deleted, downloaded, printed',
  `user_id` INT DEFAULT NULL,
  `school_id` INT NOT NULL,
  `details` TEXT DEFAULT NULL COMMENT 'JSON data with change details',
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_document (`document_id`),
  INDEX idx_action (`action`),
  INDEX idx_created_at (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Update existing records to set file_size and file_type (if possible)
-- Note: This is a best-effort update for existing records
UPDATE `documentations` 
SET `file_type` = SUBSTRING_INDEX(`file`, '.', -1)
WHERE `file_type` IS NULL AND `file` IS NOT NULL;

-- Add some default document types if table is empty
-- INSERT IGNORE INTO `doc_types` (`name`, `description`) VALUES
-- ('Technical Proposal', 'Technical proposal documents'),
-- ('Financial Proposal', 'Financial proposal documents'),
-- ('MOU', 'Memorandum of Understanding'),
-- ('Letter', 'Official letters'),
-- ('Email', 'Email correspondence'),
-- ('Offer Letter', 'Job or admission offer letters'),
-- ('EOI', 'Expression of Interest');

-- Performance optimization
OPTIMIZE TABLE `documentations`;
OPTIMIZE TABLE `print_designs`;

-- Done!
SELECT 'Documentation system enhancement completed!' as message;

