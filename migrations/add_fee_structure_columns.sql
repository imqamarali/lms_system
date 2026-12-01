-- Add missing columns to fee_structure table if they don't exist

-- Add is_deleted column
ALTER TABLE `fee_structure` 
ADD COLUMN IF NOT EXISTS `is_deleted` TINYINT(1) DEFAULT 0 AFTER `updated_by`;

-- Add due_date column
ALTER TABLE `fee_structure` 
ADD COLUMN IF NOT EXISTS `due_date` DATE NULL AFTER `payment_status`;

-- Add created_at column
ALTER TABLE `fee_structure` 
ADD COLUMN IF NOT EXISTS `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER `due_date`;

-- Add updated_at column  
ALTER TABLE `fee_structure` 
ADD COLUMN IF NOT EXISTS `updated_at` TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP AFTER `created_at`;

-- Add indexes for better performance
CREATE INDEX IF NOT EXISTS `idx_session_balance` ON `fee_structure`(`session_id`, `balance_amount`);
CREATE INDEX IF NOT EXISTS `idx_payment_status` ON `fee_structure`(`payment_status`);
CREATE INDEX IF NOT EXISTS `idx_due_date` ON `fee_structure`(`due_date`);
CREATE INDEX IF NOT EXISTS `idx_is_deleted` ON `fee_structure`(`is_deleted`);

-- Update existing NULL values
UPDATE `fee_structure` SET `is_deleted` = 0 WHERE `is_deleted` IS NULL;

-- For MySQL versions that don't support IF NOT EXISTS, use this instead:
-- Run this query first to check what columns exist:
-- SHOW COLUMNS FROM fee_structure;

-- Then manually run only the ones that don't exist:
/*
ALTER TABLE `fee_structure` ADD COLUMN `is_deleted` TINYINT(1) DEFAULT 0;
ALTER TABLE `fee_structure` ADD COLUMN `due_date` DATE NULL;
ALTER TABLE `fee_structure` ADD COLUMN `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP;
ALTER TABLE `fee_structure` ADD COLUMN `updated_at` TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP;

CREATE INDEX `idx_session_balance` ON `fee_structure`(`session_id`, `balance_amount`);
CREATE INDEX `idx_payment_status` ON `fee_structure`(`payment_status`);
CREATE INDEX `idx_due_date` ON `fee_structure`(`due_date`);
CREATE INDEX `idx_is_deleted` ON `fee_structure`(`is_deleted`);
*/

