-- ========================================
-- FEE MANAGEMENT SYSTEM - TEST DATA
-- Version: 1.0
-- Date: 2025-10-24
-- ========================================
-- This file contains sample data for testing the fee management system
-- ========================================

-- Clear existing test data (optional - uncomment if needed)
-- DELETE FROM fee_payments WHERE payment_id > 0;
-- DELETE FROM fee_structure WHERE fee_structure_id > 0;
-- DELETE FROM fee_master_codes WHERE fee_master_codes_id > 0;
-- DELETE FROM fee_master WHERE fee_master_id > 0;
-- DELETE FROM fee_discount WHERE discount_id > 0;
-- DELETE FROM fee_group WHERE fee_group_id > 0;
-- DELETE FROM fee_type WHERE fee_type_id > 0;

-- ========================================
-- 1. FEE TYPES (8 types)
-- ========================================

INSERT INTO `fee_type` (`name`, `fee_code`, `description`, `is_mandatory`, `sort`, `is_active`, `created_by`) VALUES
('Tuition Fee', 'TUITION', 'Monthly tuition fee for all students', 1, 1, 1, 1),
('Admission Fee', 'ADMISSION', 'One-time admission fee', 1, 2, 1, 1),
('Transport Fee', 'TRANSPORT', 'Monthly transport charges', 0, 3, 1, 1),
('Exam Fee', 'EXAM', 'Examination charges per term', 1, 4, 1, 1),
('Library Fee', 'LIBRARY', 'Annual library usage fee', 0, 5, 1, 1),
('Sports Fee', 'SPORTS', 'Sports activities and equipment fee', 0, 6, 1, 1),
('Lab Fee', 'LAB', 'Science laboratory charges', 0, 7, 1, 1),
('Computer Fee', 'COMPUTER', 'Computer lab and IT charges', 0, 8, 1, 1),
('Annual Charges', 'ANNUAL', 'Annual development charges', 1, 9, 1, 1),
('Security Deposit', 'SECURITY', 'Refundable security deposit', 1, 10, 1, 1);

-- ========================================
-- 2. FEE GROUPS (6 groups for different classes)
-- ========================================

INSERT INTO `fee_group` (`name`, `description`, `session_id`, `is_active`, `created_by`) VALUES
('Class 1 - Monthly Fee', 'Complete monthly fee structure for Class 1 students', 1, 1, 1),
('Class 2 - Monthly Fee', 'Complete monthly fee structure for Class 2 students', 1, 1, 1),
('Class 3 - Monthly Fee', 'Complete monthly fee structure for Class 3 students', 1, 1, 1),
('Class 4 - Monthly Fee', 'Complete monthly fee structure for Class 4 students', 1, 1, 1),
('Class 5 - Monthly Fee', 'Complete monthly fee structure for Class 5 students', 1, 1, 1),
('Admission Fee - All Classes', 'One-time admission fee applicable to all new students', 1, 1, 1),
('Transport Fee - Optional', 'Optional transport fee for students using school transport', 1, 1, 1);

-- ========================================
-- 3. FEE DISCOUNTS (8 discount schemes)
-- ========================================

INSERT INTO `fee_discount` (`name`, `discount_code`, `discount_type`, `discount_value`, `description`, `session_id`, `is_active`, `created_by`) VALUES
('Early Bird Discount', 'EARLY10', 'percentage', 10.00, '10% discount for payment before 10th of the month', 1, 1, 1),
('Sibling Discount', 'SIBLING20', 'percentage', 20.00, '20% discount for second sibling onwards', 1, 1, 1),
('Merit Scholarship 50%', 'MERIT50', 'percentage', 50.00, '50% scholarship for merit students (80%+ marks)', 1, 1, 1),
('Merit Scholarship 30%', 'MERIT30', 'percentage', 30.00, '30% scholarship for good performers (70-80% marks)', 1, 1, 1),
('Fixed 500 Discount', 'FIXED500', 'fixed', 500.00, 'Rs. 500 flat discount', 1, 1, 1),
('Fixed 1000 Discount', 'FIXED1000', 'fixed', 1000.00, 'Rs. 1000 flat discount', 1, 1, 1),
('Staff Child Discount', 'STAFF50', 'percentage', 50.00, '50% discount for staff children', 1, 1, 1),
('Financial Aid', 'AID25', 'percentage', 25.00, '25% financial aid for needy students', 1, 1, 1);

-- ========================================
-- 4. FEE MASTERS (Create masters for each group)
-- ========================================

INSERT INTO `fee_master` (`fee_group_id`, `name`, `description`, `session_id`, `school_id`, `is_active`, `created_by`) VALUES
(1, 'Class 1 Fee Structure 2024-25', 'Complete fee structure for Class 1', 1, 1, 1, 1),
(2, 'Class 2 Fee Structure 2024-25', 'Complete fee structure for Class 2', 1, 1, 1, 1),
(3, 'Class 3 Fee Structure 2024-25', 'Complete fee structure for Class 3', 1, 1, 1, 1),
(4, 'Class 4 Fee Structure 2024-25', 'Complete fee structure for Class 4', 1, 1, 1, 1),
(5, 'Class 5 Fee Structure 2024-25', 'Complete fee structure for Class 5', 1, 1, 1, 1),
(6, 'Admission Fee Structure', 'One-time admission fee', 1, 1, 1, 1),
(7, 'Transport Fee Structure', 'Monthly transport charges', 1, 1, 1, 1);

-- ========================================
-- 5. FEE MASTER CODES (Add fee types to masters with amounts)
-- ========================================

-- Class 1 Fee Structure (Lower amounts)
INSERT INTO `fee_master_codes` (`fee_master_id`, `fee_type_id`, `amount`, `due_date`, `fine_type`, `fine_value`, `grace_period_days`) VALUES
-- Monthly fees
(1, 1, 3000.00, '2025-11-10', 'fixed', 50.00, 5), -- Tuition
(1, 4, 500.00, '2025-11-10', 'percentage', 2.00, 3), -- Exam
(1, 5, 200.00, '2025-11-10', 'none', 0.00, 0), -- Library
(1, 9, 1000.00, '2025-11-10', 'fixed', 30.00, 5); -- Annual

-- Class 2 Fee Structure
INSERT INTO `fee_master_codes` (`fee_master_id`, `fee_type_id`, `amount`, `due_date`, `fine_type`, `fine_value`, `grace_period_days`) VALUES
(2, 1, 3500.00, '2025-11-10', 'fixed', 50.00, 5), -- Tuition
(2, 4, 600.00, '2025-11-10', 'percentage', 2.00, 3), -- Exam
(2, 5, 250.00, '2025-11-10', 'none', 0.00, 0), -- Library
(2, 8, 300.00, '2025-11-10', 'none', 0.00, 0), -- Computer
(2, 9, 1200.00, '2025-11-10', 'fixed', 30.00, 5); -- Annual

-- Class 3 Fee Structure
INSERT INTO `fee_master_codes` (`fee_master_id`, `fee_type_id`, `amount`, `due_date`, `fine_type`, `fine_value`, `grace_period_days`) VALUES
(3, 1, 4000.00, '2025-11-10', 'fixed', 50.00, 5), -- Tuition
(3, 4, 700.00, '2025-11-10', 'percentage', 2.00, 3), -- Exam
(3, 5, 300.00, '2025-11-10', 'none', 0.00, 0), -- Library
(3, 7, 400.00, '2025-11-10', 'none', 0.00, 0), -- Lab
(3, 8, 400.00, '2025-11-10', 'none', 0.00, 0), -- Computer
(3, 9, 1500.00, '2025-11-10', 'fixed', 30.00, 5); -- Annual

-- Class 4 Fee Structure
INSERT INTO `fee_master_codes` (`fee_master_id`, `fee_type_id`, `amount`, `due_date`, `fine_type`, `fine_value`, `grace_period_days`) VALUES
(4, 1, 4500.00, '2025-11-10', 'fixed', 50.00, 5), -- Tuition
(4, 4, 800.00, '2025-11-10', 'percentage', 2.00, 3), -- Exam
(4, 5, 350.00, '2025-11-10', 'none', 0.00, 0), -- Library
(4, 6, 300.00, '2025-11-10', 'none', 0.00, 0), -- Sports
(4, 7, 500.00, '2025-11-10', 'none', 0.00, 0), -- Lab
(4, 8, 500.00, '2025-11-10', 'none', 0.00, 0), -- Computer
(4, 9, 1800.00, '2025-11-10', 'fixed', 30.00, 5); -- Annual

-- Class 5 Fee Structure
INSERT INTO `fee_master_codes` (`fee_master_id`, `fee_type_id`, `amount`, `due_date`, `fine_type`, `fine_value`, `grace_period_days`) VALUES
(5, 1, 5000.00, '2025-11-10', 'fixed', 50.00, 5), -- Tuition
(5, 4, 1000.00, '2025-11-10', 'percentage', 2.00, 3), -- Exam
(5, 5, 400.00, '2025-11-10', 'none', 0.00, 0), -- Library
(5, 6, 400.00, '2025-11-10', 'none', 0.00, 0), -- Sports
(5, 7, 600.00, '2025-11-10', 'none', 0.00, 0), -- Lab
(5, 8, 600.00, '2025-11-10', 'none', 0.00, 0), -- Computer
(5, 9, 2000.00, '2025-11-10', 'fixed', 30.00, 5); -- Annual

-- Admission Fee (One-time)
INSERT INTO `fee_master_codes` (`fee_master_id`, `fee_type_id`, `amount`, `due_date`, `fine_type`, `fine_value`, `grace_period_days`) VALUES
(6, 2, 10000.00, '2025-11-30', 'none', 0.00, 10), -- Admission
(6, 10, 5000.00, '2025-11-30', 'none', 0.00, 10); -- Security Deposit

-- Transport Fee (Optional)
INSERT INTO `fee_master_codes` (`fee_master_id`, `fee_type_id`, `amount`, `due_date`, `fine_type`, `fine_value`, `grace_period_days`) VALUES
(7, 3, 2000.00, '2025-11-10', 'fixed', 50.00, 5); -- Transport

-- ========================================
-- 6. SAMPLE FEE STRUCTURE (Assign to first 5 students)
-- Note: Adjust student_id values based on your students table
-- ========================================

-- Get first 5 students and assign Class 1 fees
-- You'll need to adjust these IDs based on your actual student IDs

-- Example for student_id 1-5 (Class 1 students)
INSERT INTO `fee_structure` (`student_id`, `fee_master_id`, `session_id`, `school_id`, `gross_amount`, `discount_id`, `discount_amount`, `waiver_amount`, `net_amount`, `paid_amount`, `fine_amount`, `balance_amount`, `payment_status`, `due_date`, `created_by`) VALUES
(1, 1, 1, 1, 4700.00, NULL, 0.00, 0.00, 4700.00, 0.00, 0.00, 4700.00, 'pending', '2025-11-10', 1),
(2, 1, 1, 1, 4700.00, 1, 470.00, 0.00, 4230.00, 0.00, 0.00, 4230.00, 'pending', '2025-11-10', 1), -- 10% early bird
(3, 1, 1, 1, 4700.00, 2, 940.00, 0.00, 3760.00, 0.00, 0.00, 3760.00, 'pending', '2025-11-10', 1), -- 20% sibling
(4, 1, 1, 1, 4700.00, NULL, 0.00, 0.00, 4700.00, 2000.00, 0.00, 2700.00, 'partial', '2025-11-10', 1), -- Partial payment
(5, 1, 1, 1, 4700.00, NULL, 0.00, 0.00, 4700.00, 4700.00, 0.00, 0.00, 'paid', '2025-11-10', 1); -- Fully paid

-- Example for student_id 6-10 (Class 2 students)
INSERT INTO `fee_structure` (`student_id`, `fee_master_id`, `session_id`, `school_id`, `gross_amount`, `discount_id`, `discount_amount`, `waiver_amount`, `net_amount`, `paid_amount`, `fine_amount`, `balance_amount`, `payment_status`, `due_date`, `created_by`) VALUES
(6, 2, 1, 1, 5850.00, NULL, 0.00, 0.00, 5850.00, 0.00, 0.00, 5850.00, 'pending', '2025-11-10', 1),
(7, 2, 1, 1, 5850.00, 3, 2925.00, 0.00, 2925.00, 0.00, 0.00, 2925.00, 'pending', '2025-11-10', 1), -- 50% merit
(8, 2, 1, 1, 5850.00, NULL, 0.00, 0.00, 5850.00, 3000.00, 0.00, 2850.00, 'partial', '2025-11-10', 1),
(9, 2, 1, 1, 5850.00, 5, 500.00, 0.00, 5350.00, 0.00, 0.00, 5350.00, 'pending', '2025-11-10', 1), -- Fixed 500
(10, 2, 1, 1, 5850.00, NULL, 0.00, 0.00, 5850.00, 5850.00, 0.00, 0.00, 'paid', '2025-11-10', 1);

-- ========================================
-- 7. SAMPLE PAYMENTS (For students who made payments)
-- ========================================

-- Payment for student_id 4 (partial payment)
INSERT INTO `fee_payments` (`receipt_number`, `student_id`, `fee_structure_id`, `payment_date`, `payment_time`, `amount_paid`, `discount_applied`, `fine_applied`, `balance_before`, `balance_after`, `payment_mode`, `remarks`, `session_id`, `school_id`, `status`, `created_by`) VALUES
('FEE-20251024-0001', 4, 4, '2025-10-20', '10:30:00', 2000.00, 0.00, 0.00, 4700.00, 2700.00, 'cash', 'Partial payment received', 1, 1, 'success', 1);

-- Payment for student_id 5 (full payment)
INSERT INTO `fee_payments` (`receipt_number`, `student_id`, `fee_structure_id`, `payment_date`, `payment_time`, `amount_paid`, `discount_applied`, `fine_applied`, `balance_before`, `balance_after`, `payment_mode`, `remarks`, `session_id`, `school_id`, `status`, `created_by`) VALUES
('FEE-20251024-0002', 5, 5, '2025-10-21', '11:15:00', 4700.00, 0.00, 0.00, 4700.00, 0.00, 'bank_transfer', 'Full payment via bank transfer', 1, 1, 'success', 1);

-- Payment for student_id 8 (partial payment)
INSERT INTO `fee_payments` (`receipt_number`, `student_id`, `fee_structure_id`, `payment_date`, `payment_time`, `amount_paid`, `discount_applied`, `fine_applied`, `balance_before`, `balance_after`, `payment_mode`, `remarks`, `session_id`, `school_id`, `status`, `created_by`) VALUES
('FEE-20251024-0003', 8, 8, '2025-10-22', '14:20:00', 3000.00, 0.00, 0.00, 5850.00, 2850.00, 'cheque', 'Cheque no. 123456', 1, 1, 'success', 1);

-- Payment for student_id 10 (full payment)
INSERT INTO `fee_payments` (`receipt_number`, `student_id`, `fee_structure_id`, `payment_date`, `payment_time`, `amount_paid`, `discount_applied`, `fine_applied`, `balance_before`, `balance_after`, `payment_mode`, `remarks`, `session_id`, `school_id`, `status`, `created_by`) VALUES
('FEE-20251024-0004', 10, 10, '2025-10-23', '09:45:00', 5850.00, 0.00, 0.00, 5850.00, 0.00, 'online', 'Online payment - Transaction ID: TXN123456', 1, 1, 'success', 1);

-- ========================================
-- 8. UPDATE STATISTICS
-- ========================================

-- Update last payment date for paid structures
UPDATE `fee_structure` SET `last_payment_date` = '2025-10-20' WHERE `fee_structure_id` = 4;
UPDATE `fee_structure` SET `last_payment_date` = '2025-10-21' WHERE `fee_structure_id` = 5;
UPDATE `fee_structure` SET `last_payment_date` = '2025-10-22' WHERE `fee_structure_id` = 8;
UPDATE `fee_structure` SET `last_payment_date` = '2025-10-23' WHERE `fee_structure_id` = 10;

-- ========================================
-- VERIFICATION QUERIES
-- ========================================

-- Run these to verify test data:

-- Check fee types
SELECT COUNT(*) as fee_types_count FROM fee_type WHERE is_active = 1;

-- Check fee groups
SELECT COUNT(*) as fee_groups_count FROM fee_group WHERE is_active = 1;

-- Check fee discounts
SELECT COUNT(*) as discounts_count FROM fee_discount WHERE is_active = 1;

-- Check fee masters
SELECT COUNT(*) as masters_count FROM fee_master WHERE is_active = 1;

-- Check fee master codes
SELECT COUNT(*) as master_codes_count FROM fee_master_codes WHERE is_deleted = 0;

-- Check fee structures
SELECT 
    COUNT(*) as total_structures,
    SUM(gross_amount) as total_gross,
    SUM(net_amount) as total_net,
    SUM(paid_amount) as total_paid,
    SUM(balance_amount) as total_balance
FROM fee_structure WHERE is_deleted = 0;

-- Check payments
SELECT 
    COUNT(*) as total_payments,
    SUM(amount_paid) as total_collected
FROM fee_payments WHERE status = 'success';

-- Check payment status distribution
SELECT 
    payment_status,
    COUNT(*) as count,
    SUM(balance_amount) as total_balance
FROM fee_structure 
WHERE is_deleted = 0
GROUP BY payment_status;

-- ========================================
-- TEST DATA SUMMARY
-- ========================================
-- 
-- Fee Types: 10
-- Fee Groups: 7
-- Fee Discounts: 8
-- Fee Masters: 7
-- Fee Master Codes: 29
-- Fee Structures: 10 (for students 1-10)
-- Payments: 4 (partial and full)
-- 
-- Payment Status Distribution:
-- - Pending: 6 students
-- - Partial: 2 students
-- - Paid: 2 students
-- 
-- Total Outstanding: Check verification queries
-- Total Collected: Check verification queries
-- 
-- ========================================
-- END OF TEST DATA
-- ========================================

