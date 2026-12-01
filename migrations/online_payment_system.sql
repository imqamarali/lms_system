-- Online Payment System Tables

-- Create online_payment_transactions table
CREATE TABLE IF NOT EXISTS `online_payment_transactions` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `student_id` INT(11) NOT NULL,
  `amount` DECIMAL(10,2) NOT NULL DEFAULT '0.00',
  `gateway` VARCHAR(50) NOT NULL,
  `status` ENUM('pending','processing','completed','failed','refunded') NOT NULL DEFAULT 'pending',
  `transaction_reference` VARCHAR(255) NULL,
  `gateway_transaction_id` VARCHAR(255) NULL,
  `gateway_response` TEXT NULL,
  `selected_fees` TEXT NULL COMMENT 'JSON array of selected fee structure IDs',
  `payment_method_details` TEXT NULL COMMENT 'JSON data from gateway',
  `ip_address` VARCHAR(45) NULL,
  `user_agent` VARCHAR(255) NULL,
  `school_id` INT(11) NOT NULL,
  `session_id` INT(11) NOT NULL,
  `created_at` DATETIME NOT NULL,
  `created_by` INT(11) NULL,
  `completed_at` DATETIME NULL,
  `updated_at` DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_student` (`student_id`),
  KEY `idx_status` (`status`),
  KEY `idx_gateway` (`gateway`),
  KEY `idx_school` (`school_id`),
  KEY `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Add gateway column to fee_payments table if not exists
-- Check and add gateway column
SET @column_exists = (
    SELECT COUNT(*) 
    FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'fee_payments' 
    AND COLUMN_NAME = 'gateway'
);

SET @sql_gateway = IF(@column_exists = 0, 
    'ALTER TABLE `fee_payments` ADD COLUMN `gateway` VARCHAR(50) NULL AFTER `payment_mode`', 
    'SELECT "Column gateway already exists" AS Info'
);
PREPARE stmt FROM @sql_gateway;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Check if transaction_id column already exists before adding
SET @column_exists_txn = (
    SELECT COUNT(*) 
    FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'fee_payments' 
    AND COLUMN_NAME = 'transaction_id'
);

-- Only add transaction_id if it doesn't exist (it exists in schema but might be different type)
-- The schema already has transaction_id VARCHAR(100) UNIQUE, so we skip if exists

-- Create indexes for better performance if they don't exist
SET @index_exists_gateway = (
    SELECT COUNT(*) 
    FROM INFORMATION_SCHEMA.STATISTICS 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'fee_payments' 
    AND INDEX_NAME = 'idx_gateway'
);

SET @sql_idx_gateway = IF(@index_exists_gateway = 0, 
    'ALTER TABLE `fee_payments` ADD INDEX `idx_gateway` (`gateway`)', 
    'SELECT "Index idx_gateway already exists" AS Info'
);
PREPARE stmt FROM @sql_idx_gateway;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Insert sample API settings structure (if table doesn't exist, skip this)
CREATE TABLE IF NOT EXISTS `api_settings` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `setting_key` VARCHAR(100) NOT NULL,
  `setting_value` TEXT NULL,
  `school_id` INT(11) NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_setting` (`setting_key`, `school_id`),
  KEY `idx_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- VERIFICATION QUERIES
-- ========================================

-- Verify online_payment_transactions table
SELECT 'online_payment_transactions table status:' as 'Check',
       IF(COUNT(*) > 0, 'EXISTS', 'NOT FOUND') as 'Status'
FROM INFORMATION_SCHEMA.TABLES 
WHERE TABLE_SCHEMA = DATABASE() 
AND TABLE_NAME = 'online_payment_transactions';

-- Verify api_settings table
SELECT 'api_settings table status:' as 'Check',
       IF(COUNT(*) > 0, 'EXISTS', 'NOT FOUND') as 'Status'
FROM INFORMATION_SCHEMA.TABLES 
WHERE TABLE_SCHEMA = DATABASE() 
AND TABLE_NAME = 'api_settings';

-- Verify gateway column in fee_payments
SELECT 'fee_payments.gateway column:' as 'Check',
       IF(COUNT(*) > 0, 'EXISTS', 'NOT FOUND') as 'Status'
FROM INFORMATION_SCHEMA.COLUMNS 
WHERE TABLE_SCHEMA = DATABASE() 
AND TABLE_NAME = 'fee_payments' 
AND COLUMN_NAME = 'gateway';

-- Show online_payment_transactions structure
SELECT COLUMN_NAME, COLUMN_TYPE, IS_NULLABLE, COLUMN_KEY, COLUMN_DEFAULT
FROM INFORMATION_SCHEMA.COLUMNS
WHERE TABLE_SCHEMA = DATABASE() 
AND TABLE_NAME = 'online_payment_transactions'
ORDER BY ORDINAL_POSITION;

