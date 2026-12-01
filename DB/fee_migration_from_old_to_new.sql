-- ========================================
-- FEE SYSTEM MIGRATION SCRIPT
-- From Old Structure to New Structure
-- Version: 2.0
-- Date: 2025-10-24
-- ========================================
-- IMPORTANT: BACKUP YOUR DATABASE BEFORE RUNNING THIS SCRIPT!
-- ========================================

-- Step 1: Add new columns to existing tables
-- ========================================

-- Update fee_type table
ALTER TABLE `fee_type` 
ADD COLUMN `is_mandatory` TINYINT(1) DEFAULT 1 AFTER `description`,
ADD COLUMN `is_active` TINYINT(1) DEFAULT 1 AFTER `sort`,
ADD COLUMN `created_by` INT NULL AFTER `is_active`,
ADD COLUMN `updated_by` INT NULL AFTER `created_by`,
ADD COLUMN `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER `updated_by`,
ADD COLUMN `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER `created_at`,
ADD INDEX `idx_active` (`is_active`),
ADD INDEX `idx_code` (`fee_code`);

-- Update fee_group table
ALTER TABLE `fee_group`
ADD COLUMN `is_active` TINYINT(1) DEFAULT 1 AFTER `description`,
ADD COLUMN `created_by` INT NULL AFTER `is_active`,
ADD COLUMN `updated_by` INT NULL AFTER `created_by`,
ADD COLUMN `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER `updated_by`,
ADD COLUMN `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER `created_at`,
ADD INDEX `idx_active` (`is_active`),
ADD INDEX `idx_session` (`session_id`);

-- Update fee_discount table
ALTER TABLE `fee_discount`
ADD COLUMN `valid_from` DATE NULL AFTER `session_id`,
ADD COLUMN `valid_to` DATE NULL AFTER `valid_from`,
ADD COLUMN `is_active` TINYINT(1) DEFAULT 1 AFTER `valid_to`,
ADD COLUMN `created_by` INT NULL AFTER `is_active`,
ADD COLUMN `updated_by` INT NULL AFTER `created_by`,
ADD COLUMN `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER `updated_by`,
ADD COLUMN `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER `created_at`,
ADD INDEX `idx_active` (`is_active`),
ADD INDEX `idx_session` (`session_id`),
ADD INDEX `idx_code` (`discount_code`);

-- Update fee_master table
ALTER TABLE `fee_master`
ADD COLUMN `name` VARCHAR(200) NULL AFTER `fee_group_id`,
ADD COLUMN `description` TEXT NULL AFTER `name`,
ADD COLUMN `is_active` TINYINT(1) DEFAULT 1 AFTER `school_id`,
ADD COLUMN `is_deleted` TINYINT(1) DEFAULT 0 AFTER `is_active`,
ADD COLUMN `created_by` INT NULL AFTER `is_deleted`,
ADD COLUMN `updated_by` INT NULL AFTER `created_by`,
ADD COLUMN `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER `updated_by`,
ADD COLUMN `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER `created_at`,
ADD INDEX `idx_active` (`is_active`),
ADD INDEX `idx_deleted` (`is_deleted`),
ADD INDEX `idx_session` (`session_id`),
ADD INDEX `idx_school` (`school_id`);

-- Update fee_master_codes table
ALTER TABLE `fee_master_codes`
ADD COLUMN `grace_period_days` INT DEFAULT 0 AFTER `fine_value`,
ADD COLUMN `is_active` TINYINT(1) DEFAULT 1 AFTER `grace_period_days`,
ADD COLUMN `is_deleted` TINYINT(1) DEFAULT 0 AFTER `is_active`,
ADD COLUMN `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER `is_deleted`,
ADD COLUMN `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER `created_at`,
ADD INDEX `idx_active` (`is_active`),
ADD INDEX `idx_deleted` (`is_deleted`);

-- Update fee_structure table - MAJOR CHANGES
ALTER TABLE `fee_structure`
ADD COLUMN `gross_amount` DECIMAL(10,2) DEFAULT 0 AFTER `school_id`,
ADD COLUMN `discount_id` INT NULL AFTER `gross_amount`,
ADD COLUMN `discount_amount` DECIMAL(10,2) DEFAULT 0 AFTER `discount_id`,
ADD COLUMN `waiver_amount` DECIMAL(10,2) DEFAULT 0 AFTER `discount_amount`,
ADD COLUMN `net_amount` DECIMAL(10,2) DEFAULT 0 AFTER `waiver_amount`,
ADD COLUMN `paid_amount` DECIMAL(10,2) DEFAULT 0 AFTER `net_amount`,
ADD COLUMN `fine_amount` DECIMAL(10,2) DEFAULT 0 AFTER `paid_amount`,
ADD COLUMN `balance_amount` DECIMAL(10,2) DEFAULT 0 AFTER `fine_amount`,
ADD COLUMN `installment_enabled` TINYINT(1) DEFAULT 0 AFTER `balance_amount`,
ADD COLUMN `installment_count` INT DEFAULT 1 AFTER `installment_enabled`,
ADD COLUMN `payment_status` ENUM('pending', 'partial', 'paid', 'overdue', 'waived') DEFAULT 'pending' AFTER `installment_count`,
ADD COLUMN `due_date` DATE NULL AFTER `payment_status`,
ADD COLUMN `last_payment_date` DATE NULL AFTER `due_date`,
ADD COLUMN `is_active` TINYINT(1) DEFAULT 1 AFTER `last_payment_date`,
ADD COLUMN `is_deleted` TINYINT(1) DEFAULT 0 AFTER `is_active`,
ADD COLUMN `created_by` INT NULL AFTER `is_deleted`,
ADD COLUMN `updated_by` INT NULL AFTER `created_by`,
ADD INDEX `idx_student` (`student_id`),
ADD INDEX `idx_session` (`session_id`),
ADD INDEX `idx_status` (`payment_status`),
ADD INDEX `idx_active` (`is_active`),
ADD INDEX `idx_deleted` (`is_deleted`);

-- Remove old columns from fee_structure if they exist
ALTER TABLE `fee_structure`
DROP COLUMN IF EXISTS `discount_type`,
DROP COLUMN IF EXISTS `value`,
DROP COLUMN IF EXISTS `total_received`,
DROP COLUMN IF EXISTS `received_percentage`;

-- Update fee_payments table
ALTER TABLE `fee_payments`
ADD COLUMN `receipt_number` VARCHAR(50) UNIQUE AFTER `payment_id`,
ADD COLUMN `transaction_id` VARCHAR(100) UNIQUE AFTER `receipt_number`,
ADD COLUMN `payment_time` TIME NULL AFTER `payment_date`,
ADD COLUMN `balance_before` DECIMAL(10,2) DEFAULT 0 AFTER `fine_applied`,
ADD COLUMN `balance_after` DECIMAL(10,2) DEFAULT 0 AFTER `balance_before`,
ADD COLUMN `cheque_number` VARCHAR(50) NULL AFTER `payment_mode`,
ADD COLUMN `bank_name` VARCHAR(100) NULL AFTER `cheque_number`,
ADD COLUMN `reference_number` VARCHAR(100) NULL AFTER `bank_name`,
ADD COLUMN `status` ENUM('success', 'pending', 'failed', 'reversed') DEFAULT 'success' AFTER `session_id`,
ADD COLUMN `reversed_at` TIMESTAMP NULL AFTER `status`,
ADD COLUMN `reversed_by` INT NULL AFTER `reversed_at`,
ADD COLUMN `reversal_reason` TEXT NULL AFTER `reversed_by`,
ADD COLUMN `created_by` INT NOT NULL AFTER `reversal_reason`,
ADD COLUMN `updated_by` INT NULL AFTER `created_by`,
ADD COLUMN `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER `updated_by`,
ADD COLUMN `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER `created_at`,
ADD INDEX `idx_student` (`student_id`),
ADD INDEX `idx_date` (`payment_date`),
ADD INDEX `idx_status` (`status`),
ADD INDEX `idx_session` (`session_id`),
ADD INDEX `idx_receipt` (`receipt_number`);

-- Rename column if it exists
ALTER TABLE `fee_payments` 
CHANGE COLUMN `payment_id` `payment_id` INT AUTO_INCREMENT;

-- Step 2: Migrate existing data
-- ========================================

-- Update receipt numbers for existing payments (if NULL)
UPDATE `fee_payments` 
SET `receipt_number` = CONCAT('FEE-', DATE_FORMAT(NOW(), '%Y%m%d'), '-', LPAD(payment_id, 6, '0'))
WHERE `receipt_number` IS NULL;

-- Set default created_by for existing records
UPDATE `fee_payments` 
SET `created_by` = 1 
WHERE `created_by` IS NULL OR `created_by` = 0;

-- Calculate gross_amount for existing fee_structure records
UPDATE `fee_structure` fs
SET fs.gross_amount = (
    SELECT SUM(fmc.amount)
    FROM fee_master_codes fmc
    WHERE fmc.fee_master_id = fs.fee_master_id
)
WHERE fs.gross_amount = 0;

-- Calculate net_amount (gross - discount - waiver)
UPDATE `fee_structure`
SET net_amount = gross_amount - discount_amount - waiver_amount
WHERE net_amount = 0;

-- Calculate paid_amount from payments
UPDATE `fee_structure` fs
SET fs.paid_amount = (
    SELECT COALESCE(SUM(fp.amount_paid), 0)
    FROM fee_payments fp
    WHERE fp.fee_structure_id = fs.fee_structure_id
    AND fp.status = 'success'
);

-- Calculate balance_amount
UPDATE `fee_structure`
SET balance_amount = net_amount - paid_amount + fine_amount;

-- Update payment_status based on balance
UPDATE `fee_structure`
SET payment_status = CASE
    WHEN balance_amount <= 0 THEN 'paid'
    WHEN paid_amount > 0 THEN 'partial'
    ELSE 'pending'
END;

-- Step 3: Create new tables
-- ========================================

-- Create fee_installments table
CREATE TABLE IF NOT EXISTS `fee_installments` (
  `installment_id` INT PRIMARY KEY AUTO_INCREMENT,
  `fee_structure_id` INT NOT NULL,
  `installment_number` INT NOT NULL,
  `installment_name` VARCHAR(100) NULL,
  `amount` DECIMAL(10,2) NOT NULL,
  `due_date` DATE NOT NULL,
  `paid_amount` DECIMAL(10,2) DEFAULT 0,
  `fine_amount` DECIMAL(10,2) DEFAULT 0,
  `paid_date` DATE NULL,
  `status` ENUM('pending', 'paid', 'partial', 'overdue') DEFAULT 'pending',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`fee_structure_id`) REFERENCES `fee_structure`(`fee_structure_id`) ON DELETE CASCADE,
  UNIQUE KEY `unique_structure_number` (`fee_structure_id`, `installment_number`),
  INDEX `idx_status` (`status`),
  INDEX `idx_due_date` (`due_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Create fee_waivers table
CREATE TABLE IF NOT EXISTS `fee_waivers` (
  `waiver_id` INT PRIMARY KEY AUTO_INCREMENT,
  `student_id` INT NOT NULL,
  `fee_structure_id` INT NOT NULL,
  `waiver_type` ENUM('full', 'partial', 'custom') DEFAULT 'partial',
  `waiver_amount` DECIMAL(10,2) NOT NULL,
  `waiver_percentage` DECIMAL(5,2) DEFAULT 0,
  `reason` TEXT NOT NULL,
  `remarks` TEXT NULL,
  `status` ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
  `requested_by` INT NOT NULL,
  `approved_by` INT NULL,
  `approved_date` DATE NULL,
  `rejection_reason` TEXT NULL,
  `valid_from` DATE NULL,
  `valid_to` DATE NULL,
  `session_id` INT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`fee_structure_id`) REFERENCES `fee_structure`(`fee_structure_id`) ON DELETE CASCADE,
  INDEX `idx_student` (`student_id`),
  INDEX `idx_status` (`status`),
  INDEX `idx_session` (`session_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Create fee_receipts table
CREATE TABLE IF NOT EXISTS `fee_receipts` (
  `receipt_id` INT PRIMARY KEY AUTO_INCREMENT,
  `receipt_number` VARCHAR(50) UNIQUE NOT NULL,
  `payment_id` INT NOT NULL,
  `student_id` INT NOT NULL,
  `receipt_data` JSON NULL,
  `generated_by` INT NOT NULL,
  `generated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `print_count` INT DEFAULT 0,
  `last_printed_at` TIMESTAMP NULL,
  FOREIGN KEY (`payment_id`) REFERENCES `fee_payments`(`payment_id`) ON DELETE RESTRICT,
  INDEX `idx_receipt_number` (`receipt_number`),
  INDEX `idx_student` (`student_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Create fee_reminders table
CREATE TABLE IF NOT EXISTS `fee_reminders` (
  `reminder_id` INT PRIMARY KEY AUTO_INCREMENT,
  `student_id` INT NOT NULL,
  `fee_structure_id` INT NOT NULL,
  `reminder_type` ENUM('sms', 'email', 'whatsapp', 'notification') NOT NULL,
  `reminder_category` ENUM('due_soon', 'overdue', 'final_notice') NOT NULL,
  `message` TEXT NOT NULL,
  `sent_to` VARCHAR(255) NOT NULL,
  `status` ENUM('pending', 'sent', 'failed', 'delivered') DEFAULT 'pending',
  `sent_at` TIMESTAMP NULL,
  `delivered_at` TIMESTAMP NULL,
  `error_message` TEXT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_student` (`student_id`),
  INDEX `idx_status` (`status`),
  INDEX `idx_type` (`reminder_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Create fee_carry_forward_log table
CREATE TABLE IF NOT EXISTS `fee_carry_forward_log` (
  `log_id` INT PRIMARY KEY AUTO_INCREMENT,
  `from_session_id` INT NOT NULL,
  `to_session_id` INT NOT NULL,
  `total_students` INT DEFAULT 0,
  `total_amount_carried` DECIMAL(10,2) DEFAULT 0,
  `status` ENUM('pending', 'processing', 'completed', 'failed') DEFAULT 'pending',
  `processed_by` INT NOT NULL,
  `started_at` TIMESTAMP NULL,
  `completed_at` TIMESTAMP NULL,
  `error_log` TEXT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_from_session` (`from_session_id`),
  INDEX `idx_to_session` (`to_session_id`),
  INDEX `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Step 4: Create views
-- ========================================

-- View: Student Outstanding Balance
CREATE OR REPLACE VIEW `view_student_outstanding` AS
SELECT 
    fs.student_id,
    CONCAT(s.first_name, ' ', s.last_name) as student_name,
    s.admission_no,
    c.class_name,
    sec.section_name,
    fs.fee_structure_id,
    fg.name as fee_group,
    fs.net_amount,
    fs.paid_amount,
    fs.balance_amount,
    fs.payment_status,
    fs.due_date,
    DATEDIFF(CURDATE(), fs.due_date) as days_overdue
FROM fee_structure fs
LEFT JOIN students s ON fs.student_id = s.student_id
LEFT JOIN classes c ON s.class_id = c.id
LEFT JOIN sections sec ON s.section_id = sec.id
LEFT JOIN fee_master fm ON fs.fee_master_id = fm.fee_master_id
LEFT JOIN fee_group fg ON fm.fee_group_id = fg.fee_group_id
WHERE fs.is_deleted = 0 
AND fs.payment_status != 'paid';

-- View: Daily Collection Summary
CREATE OR REPLACE VIEW `view_daily_collection` AS
SELECT 
    DATE(fp.payment_date) as collection_date,
    COUNT(DISTINCT fp.student_id) as total_students,
    COUNT(fp.payment_id) as total_transactions,
    SUM(fp.amount_paid) as total_collection,
    SUM(fp.fine_applied) as total_fines,
    SUM(fp.discount_applied) as total_discounts,
    fp.payment_mode,
    fp.session_id
FROM fee_payments fp
WHERE fp.status = 'success'
GROUP BY DATE(fp.payment_date), fp.payment_mode, fp.session_id;

-- Step 5: Add additional indexes for performance
-- ========================================
CREATE INDEX `idx_structure_student_session` ON `fee_structure`(`student_id`, `session_id`, `payment_status`);
CREATE INDEX `idx_payment_date_session` ON `fee_payments`(`payment_date`, `session_id`, `status`);
CREATE INDEX `idx_student_session_active` ON `fee_structure`(`student_id`, `session_id`, `is_active`, `is_deleted`);

-- ========================================
-- MIGRATION COMPLETED
-- ========================================
-- Please verify the data after migration
-- Run this query to check:
-- SELECT COUNT(*) as total_structures, 
--        SUM(gross_amount) as total_gross,
--        SUM(paid_amount) as total_paid,
--        SUM(balance_amount) as total_balance
-- FROM fee_structure WHERE is_deleted = 0;
-- ========================================

