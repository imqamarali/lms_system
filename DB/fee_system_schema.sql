-- ========================================
-- FEE MANAGEMENT SYSTEM - COMPLETE SCHEMA
-- Version: 2.0
-- Created: 2025-10-24
-- ========================================

-- Drop existing tables if recreating (use with caution in production)
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `fee_receipts`;
DROP TABLE IF EXISTS `fee_waivers`;
DROP TABLE IF EXISTS `fee_installments`;
DROP TABLE IF EXISTS `fee_payments`;
DROP TABLE IF EXISTS `fee_structure`;
DROP TABLE IF EXISTS `fee_master_codes`;
DROP TABLE IF EXISTS `fee_master`;
DROP TABLE IF EXISTS `fee_discount`;
DROP TABLE IF EXISTS `fee_group`;
DROP TABLE IF EXISTS `fee_type`;
SET FOREIGN_KEY_CHECKS = 1;

-- ========================================
-- 1. FEE TYPES TABLE
-- Defines different types of fees (Tuition, Transport, etc.)
-- ========================================
CREATE TABLE IF NOT EXISTS `fee_type` (
  `fee_type_id` INT PRIMARY KEY AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `fee_code` VARCHAR(50) UNIQUE NOT NULL,
  `description` TEXT NULL,
  `is_mandatory` TINYINT(1) DEFAULT 1 COMMENT '1=Mandatory, 0=Optional',
  `sort` INT DEFAULT 0,
  `is_active` TINYINT(1) DEFAULT 1,
  `created_by` INT NULL,
  `updated_by` INT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_active` (`is_active`),
  INDEX `idx_code` (`fee_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ========================================
-- 2. FEE GROUPS TABLE
-- Groups of fees (e.g., "Class 1 Fees", "Monthly Fees")
-- ========================================
CREATE TABLE IF NOT EXISTS `fee_group` (
  `fee_group_id` INT PRIMARY KEY AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `description` TEXT NULL,
  `session_id` INT NULL,
  `is_active` TINYINT(1) DEFAULT 1,
  `created_by` INT NULL,
  `updated_by` INT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_active` (`is_active`),
  INDEX `idx_session` (`session_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ========================================
-- 3. FEE DISCOUNT TABLE
-- Discount configurations
-- ========================================
CREATE TABLE IF NOT EXISTS `fee_discount` (
  `discount_id` INT PRIMARY KEY AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `discount_code` VARCHAR(50) UNIQUE NOT NULL,
  `discount_type` ENUM('percentage', 'fixed') DEFAULT 'percentage',
  `discount_value` DECIMAL(10,2) NOT NULL,
  `description` TEXT NULL,
  `session_id` INT NULL,
  `valid_from` DATE NULL,
  `valid_to` DATE NULL,
  `is_active` TINYINT(1) DEFAULT 1,
  `created_by` INT NULL,
  `updated_by` INT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_active` (`is_active`),
  INDEX `idx_session` (`session_id`),
  INDEX `idx_code` (`discount_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ========================================
-- 4. FEE MASTER TABLE
-- Master fee configuration linking group to session
-- ========================================
CREATE TABLE IF NOT EXISTS `fee_master` (
  `fee_master_id` INT PRIMARY KEY AUTO_INCREMENT,
  `fee_group_id` INT NOT NULL,
  `name` VARCHAR(200) NULL,
  `description` TEXT NULL,
  `session_id` INT NOT NULL,
  `school_id` INT NULL,
  `is_active` TINYINT(1) DEFAULT 1,
  `is_deleted` TINYINT(1) DEFAULT 0,
  `created_by` INT NULL,
  `updated_by` INT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`fee_group_id`) REFERENCES `fee_group`(`fee_group_id`) ON DELETE RESTRICT,
  INDEX `idx_active` (`is_active`),
  INDEX `idx_deleted` (`is_deleted`),
  INDEX `idx_session` (`session_id`),
  INDEX `idx_school` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ========================================
-- 5. FEE MASTER CODES TABLE
-- Individual fee types within a master (with amounts)
-- ========================================
CREATE TABLE IF NOT EXISTS `fee_master_codes` (
  `fee_master_codes_id` INT PRIMARY KEY AUTO_INCREMENT,
  `fee_master_id` INT NOT NULL,
  `fee_type_id` INT NOT NULL,
  `amount` DECIMAL(10,2) NOT NULL DEFAULT 0,
  `due_date` DATE NULL,
  `fine_type` ENUM('none', 'percentage', 'fixed') DEFAULT 'none',
  `fine_value` DECIMAL(10,2) DEFAULT 0,
  `grace_period_days` INT DEFAULT 0 COMMENT 'Days before fine applies',
  `is_active` TINYINT(1) DEFAULT 1,
  `is_deleted` TINYINT(1) DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`fee_master_id`) REFERENCES `fee_master`(`fee_master_id`) ON DELETE CASCADE,
  FOREIGN KEY (`fee_type_id`) REFERENCES `fee_type`(`fee_type_id`) ON DELETE RESTRICT,
  UNIQUE KEY `unique_master_type` (`fee_master_id`, `fee_type_id`),
  INDEX `idx_active` (`is_active`),
  INDEX `idx_deleted` (`is_deleted`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ========================================
-- 6. FEE STRUCTURE TABLE (Updated)
-- Student-specific fee assignment with calculated amounts
-- ========================================
CREATE TABLE IF NOT EXISTS `fee_structure` (
  `fee_structure_id` INT PRIMARY KEY AUTO_INCREMENT,
  `student_id` INT NOT NULL,
  `fee_master_id` INT NOT NULL,
  `session_id` INT NOT NULL,
  `school_id` INT NULL,
  
  -- Amount Calculations
  `gross_amount` DECIMAL(10,2) DEFAULT 0 COMMENT 'Total before discount',
  `discount_id` INT NULL,
  `discount_amount` DECIMAL(10,2) DEFAULT 0,
  `waiver_amount` DECIMAL(10,2) DEFAULT 0,
  `net_amount` DECIMAL(10,2) DEFAULT 0 COMMENT 'Amount to be paid',
  
  -- Payment Tracking
  `paid_amount` DECIMAL(10,2) DEFAULT 0,
  `fine_amount` DECIMAL(10,2) DEFAULT 0,
  `balance_amount` DECIMAL(10,2) DEFAULT 0,
  
  -- Installment Settings
  `installment_enabled` TINYINT(1) DEFAULT 0,
  `installment_count` INT DEFAULT 1,
  
  -- Status
  `payment_status` ENUM('pending', 'partial', 'paid', 'overdue', 'waived') DEFAULT 'pending',
  `due_date` DATE NULL,
  `last_payment_date` DATE NULL,
  
  -- Audit
  `is_active` TINYINT(1) DEFAULT 1,
  `is_deleted` TINYINT(1) DEFAULT 0,
  `created_by` INT NULL,
  `updated_by` INT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  
  FOREIGN KEY (`fee_master_id`) REFERENCES `fee_master`(`fee_master_id`) ON DELETE RESTRICT,
  FOREIGN KEY (`discount_id`) REFERENCES `fee_discount`(`discount_id`) ON DELETE SET NULL,
  UNIQUE KEY `unique_student_master_session` (`student_id`, `fee_master_id`, `session_id`),
  INDEX `idx_student` (`student_id`),
  INDEX `idx_session` (`session_id`),
  INDEX `idx_status` (`payment_status`),
  INDEX `idx_active` (`is_active`),
  INDEX `idx_deleted` (`is_deleted`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ========================================
-- 7. FEE INSTALLMENTS TABLE (NEW)
-- Break payments into installments
-- ========================================
CREATE TABLE IF NOT EXISTS `fee_installments` (
  `installment_id` INT PRIMARY KEY AUTO_INCREMENT,
  `fee_structure_id` INT NOT NULL,
  `installment_number` INT NOT NULL,
  `installment_name` VARCHAR(100) NULL COMMENT 'e.g., "First Installment"',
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

-- ========================================
-- 8. FEE PAYMENTS TABLE (Updated)
-- Payment transactions with detailed tracking
-- ========================================
CREATE TABLE IF NOT EXISTS `fee_payments` (
  `payment_id` INT PRIMARY KEY AUTO_INCREMENT,
  `receipt_number` VARCHAR(50) UNIQUE NOT NULL,
  `transaction_id` VARCHAR(100) UNIQUE NULL,
  
  -- Reference
  `student_id` INT NOT NULL,
  `fee_structure_id` INT NOT NULL,
  `fee_master_codes_id` INT NULL COMMENT 'Specific fee type paid',
  `installment_id` INT NULL COMMENT 'If paying installment',
  
  -- Payment Details
  `payment_date` DATE NOT NULL,
  `payment_time` TIME NULL,
  `amount_paid` DECIMAL(10,2) NOT NULL,
  `discount_applied` DECIMAL(10,2) DEFAULT 0,
  `fine_applied` DECIMAL(10,2) DEFAULT 0,
  
  -- Balance Tracking
  `balance_before` DECIMAL(10,2) DEFAULT 0,
  `balance_after` DECIMAL(10,2) DEFAULT 0,
  
  -- Payment Method
  `payment_mode` ENUM('cash', 'cheque', 'bank_transfer', 'online', 'card', 'other') DEFAULT 'cash',
  `cheque_number` VARCHAR(50) NULL,
  `bank_name` VARCHAR(100) NULL,
  `reference_number` VARCHAR(100) NULL,
  
  -- Additional Info
  `remarks` TEXT NULL,
  `session_id` INT NOT NULL,
  `school_id` INT NULL,
  
  -- Status
  `status` ENUM('success', 'pending', 'failed', 'reversed') DEFAULT 'success',
  `reversed_at` TIMESTAMP NULL,
  `reversed_by` INT NULL,
  `reversal_reason` TEXT NULL,
  
  -- Audit
  `created_by` INT NOT NULL,
  `updated_by` INT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  
  FOREIGN KEY (`fee_structure_id`) REFERENCES `fee_structure`(`fee_structure_id`) ON DELETE RESTRICT,
  FOREIGN KEY (`fee_master_codes_id`) REFERENCES `fee_master_codes`(`fee_master_codes_id`) ON DELETE SET NULL,
  FOREIGN KEY (`installment_id`) REFERENCES `fee_installments`(`installment_id`) ON DELETE SET NULL,
  INDEX `idx_student` (`student_id`),
  INDEX `idx_date` (`payment_date`),
  INDEX `idx_status` (`status`),
  INDEX `idx_session` (`session_id`),
  INDEX `idx_receipt` (`receipt_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ========================================
-- 9. FEE WAIVERS TABLE (NEW)
-- Special discounts/waivers for individual students
-- ========================================
CREATE TABLE IF NOT EXISTS `fee_waivers` (
  `waiver_id` INT PRIMARY KEY AUTO_INCREMENT,
  `student_id` INT NOT NULL,
  `fee_structure_id` INT NOT NULL,
  `waiver_type` ENUM('full', 'partial', 'custom') DEFAULT 'partial',
  `waiver_amount` DECIMAL(10,2) NOT NULL,
  `waiver_percentage` DECIMAL(5,2) DEFAULT 0,
  `reason` TEXT NOT NULL,
  `remarks` TEXT NULL,
  
  -- Approval
  `status` ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
  `requested_by` INT NOT NULL,
  `approved_by` INT NULL,
  `approved_date` DATE NULL,
  `rejection_reason` TEXT NULL,
  
  -- Validity
  `valid_from` DATE NULL,
  `valid_to` DATE NULL,
  `session_id` INT NOT NULL,
  
  -- Audit
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  
  FOREIGN KEY (`fee_structure_id`) REFERENCES `fee_structure`(`fee_structure_id`) ON DELETE CASCADE,
  INDEX `idx_student` (`student_id`),
  INDEX `idx_status` (`status`),
  INDEX `idx_session` (`session_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ========================================
-- 10. FEE RECEIPTS TABLE (NEW)
-- Generated receipts for payments
-- ========================================
CREATE TABLE IF NOT EXISTS `fee_receipts` (
  `receipt_id` INT PRIMARY KEY AUTO_INCREMENT,
  `receipt_number` VARCHAR(50) UNIQUE NOT NULL,
  `payment_id` INT NOT NULL,
  `student_id` INT NOT NULL,
  `receipt_data` JSON NULL COMMENT 'Complete receipt information',
  `generated_by` INT NOT NULL,
  `generated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `print_count` INT DEFAULT 0,
  `last_printed_at` TIMESTAMP NULL,
  FOREIGN KEY (`payment_id`) REFERENCES `fee_payments`(`payment_id`) ON DELETE RESTRICT,
  INDEX `idx_receipt_number` (`receipt_number`),
  INDEX `idx_student` (`student_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ========================================
-- 11. FEE REMINDERS TABLE (NEW)
-- Track payment reminders sent
-- ========================================
CREATE TABLE IF NOT EXISTS `fee_reminders` (
  `reminder_id` INT PRIMARY KEY AUTO_INCREMENT,
  `student_id` INT NOT NULL,
  `fee_structure_id` INT NOT NULL,
  `reminder_type` ENUM('sms', 'email', 'whatsapp', 'notification') NOT NULL,
  `reminder_category` ENUM('due_soon', 'overdue', 'final_notice') NOT NULL,
  `message` TEXT NOT NULL,
  `sent_to` VARCHAR(255) NOT NULL COMMENT 'Phone/Email',
  `status` ENUM('pending', 'sent', 'failed', 'delivered') DEFAULT 'pending',
  `sent_at` TIMESTAMP NULL,
  `delivered_at` TIMESTAMP NULL,
  `error_message` TEXT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_student` (`student_id`),
  INDEX `idx_status` (`status`),
  INDEX `idx_type` (`reminder_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ========================================
-- 12. FEE CARRY FORWARD LOG (NEW)
-- Track fee carry forward operations
-- ========================================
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

-- ========================================
-- SAMPLE DATA FOR TESTING
-- ========================================

-- Fee Types
INSERT INTO `fee_type` (`name`, `fee_code`, `description`, `is_mandatory`, `sort`) VALUES
('Tuition Fee', 'TUITION', 'Monthly tuition fee', 1, 1),
('Admission Fee', 'ADMISSION', 'One-time admission fee', 1, 2),
('Transport Fee', 'TRANSPORT', 'Monthly transport charges', 0, 3),
('Exam Fee', 'EXAM', 'Examination charges', 1, 4),
('Library Fee', 'LIBRARY', 'Library usage charges', 0, 5),
('Sports Fee', 'SPORTS', 'Sports activities fee', 0, 6),
('Lab Fee', 'LAB', 'Laboratory charges', 0, 7),
('Computer Fee', 'COMPUTER', 'Computer lab charges', 0, 8);

-- Fee Groups
INSERT INTO `fee_group` (`name`, `description`) VALUES
('Class 1 - Monthly Fee', 'Monthly fee structure for Class 1'),
('Class 2 - Monthly Fee', 'Monthly fee structure for Class 2'),
('Admission Fee - All Classes', 'One-time admission fee for all classes');

-- Fee Discounts
INSERT INTO `fee_discount` (`name`, `discount_code`, `discount_type`, `discount_value`, `description`) VALUES
('Early Bird Discount', 'EARLY10', 'percentage', 10.00, '10% discount for early payment'),
('Sibling Discount', 'SIBLING20', 'percentage', 20.00, '20% discount for siblings'),
('Merit Scholarship', 'MERIT50', 'percentage', 50.00, '50% scholarship for merit students'),
('Fixed 500 Off', 'FIXED500', 'fixed', 500.00, 'Rs. 500 discount');

-- ========================================
-- USEFUL VIEWS FOR REPORTING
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

-- ========================================
-- INDEXES FOR PERFORMANCE
-- ========================================

-- Additional composite indexes
CREATE INDEX `idx_structure_student_session` ON `fee_structure`(`student_id`, `session_id`, `payment_status`);
CREATE INDEX `idx_payment_date_session` ON `fee_payments`(`payment_date`, `session_id`, `status`);
CREATE INDEX `idx_student_session_active` ON `fee_structure`(`student_id`, `session_id`, `is_active`, `is_deleted`);

-- ========================================
-- END OF SCHEMA
-- ========================================

