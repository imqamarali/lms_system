-- Migration: Add approval columns to fee_payments table
-- Date: 2025-11-01
-- Description: Adds role-based approval functionality for online payments

-- Add approval_status column if it doesn't exist
ALTER TABLE `fee_payments` 
ADD COLUMN IF NOT EXISTS `approval_status` ENUM('pending_approval', 'approved', 'rejected') DEFAULT 'approved' COMMENT 'Payment approval status for online transactions';

-- Add approved_by column if it doesn't exist
ALTER TABLE `fee_payments` 
ADD COLUMN IF NOT EXISTS `approved_by` INT(11) NULL DEFAULT NULL COMMENT 'User ID who approved/rejected the payment';

-- Add approved_at column if it doesn't exist
ALTER TABLE `fee_payments` 
ADD COLUMN IF NOT EXISTS `approved_at` DATETIME NULL DEFAULT NULL COMMENT 'Timestamp when payment was approved/rejected';

-- Add index for faster queries on approval_status
ALTER TABLE `fee_payments` 
ADD INDEX IF NOT EXISTS `idx_approval_status` (`approval_status`);

-- Add index for faster queries on approved_by
ALTER TABLE `fee_payments` 
ADD INDEX IF NOT EXISTS `idx_approved_by` (`approved_by`);

-- Add foreign key for approved_by (if system_users table exists)
-- Uncomment if you want to enforce referential integrity
-- ALTER TABLE `fee_payments` 
-- ADD CONSTRAINT `fk_fee_payments_approved_by` 
-- FOREIGN KEY (`approved_by`) REFERENCES `system_users`(`id`) 
-- ON DELETE SET NULL ON UPDATE CASCADE;

-- Update existing records to have 'approved' status for backward compatibility
-- Only update records that don't have approval_status set
UPDATE `fee_payments` 
SET `approval_status` = 'approved' 
WHERE `approval_status` IS NULL 
AND `payment_mode` != 'online';

-- Set pending_approval for existing online card payments without status
UPDATE `fee_payments` 
SET `approval_status` = 'pending_approval' 
WHERE `approval_status` IS NULL 
AND `payment_mode` = 'online'
AND `gateway` IN ('stripe', 'meezan')
AND `status` = 'success';

-- Set approved for existing online mobile wallet payments
UPDATE `fee_payments` 
SET `approval_status` = 'approved' 
WHERE `approval_status` IS NULL 
AND `payment_mode` = 'online'
AND `gateway` IN ('easypaisa', 'jazzcash')
AND `status` = 'success';

