-- ========================================
-- FEE MANAGEMENT SYSTEM - CLEAN TEST DATA INSERT
-- This script adds test data without conflicts
-- ========================================

-- Add additional fee types (2 more)
INSERT IGNORE INTO `fee_type` (`name`, `fee_code`, `description`, `is_mandatory`, `sort`, `is_active`, `created_by`) VALUES
('Annual Charges', 'ANNUAL', 'Annual development charges', 1, 9, 1, 1),
('Security Deposit', 'SECURITY', 'Refundable security deposit', 1, 10, 1, 1);

-- Add additional discounts (4 more)
INSERT IGNORE INTO `fee_discount` (`name`, `discount_code`, `discount_type`, `discount_value`, `description`, `session_id`, `is_active`, `created_by`) VALUES
('Merit Scholarship 30%', 'MERIT30', 'percentage', 30.00, '30% scholarship for good performers (70-80% marks)', 1, 1, 1),
('Fixed 1000 Discount', 'FIXED1000', 'fixed', 1000.00, 'Rs. 1000 flat discount', 1, 1, 1),
('Staff Child Discount', 'STAFF50', 'percentage', 50.00, '50% discount for staff children', 1, 1, 1),
('Financial Aid', 'AID25', 'percentage', 25.00, '25% financial aid for needy students', 1, 1, 1);

-- Add new fee groups for current session (using INSERT IGNORE to avoid duplicates)
INSERT IGNORE INTO `fee_group` (`name`, `description`, `session_id`, `is_active`, `created_by`) VALUES
('Class 1 - Monthly Fee 2024-25', 'Complete monthly fee structure for Class 1 students', 1, 1, 1),
('Class 2 - Monthly Fee 2024-25', 'Complete monthly fee structure for Class 2 students', 1, 1, 1),
('Class 3 - Monthly Fee 2024-25', 'Complete monthly fee structure for Class 3 students', 1, 1, 1),
('Transport Fee - Optional', 'Optional transport fee for students using school transport', 1, 1, 1);

-- Get IDs for fee types (we'll use these in fee_master_codes)
SET @tuition_id = (SELECT fee_type_id FROM fee_type WHERE fee_code = 'TUITION' LIMIT 1);
SET @admission_id = (SELECT fee_type_id FROM fee_type WHERE fee_code = 'ADMISSION' LIMIT 1);
SET @transport_id = (SELECT fee_type_id FROM fee_type WHERE fee_code = 'TRANSPORT' LIMIT 1);
SET @exam_id = (SELECT fee_type_id FROM fee_type WHERE fee_code = 'EXAM' LIMIT 1);
SET @library_id = (SELECT fee_type_id FROM fee_type WHERE fee_code = 'LIBRARY' LIMIT 1);
SET @sports_id = (SELECT fee_type_id FROM fee_type WHERE fee_code = 'SPORTS' LIMIT 1);
SET @lab_id = (SELECT fee_type_id FROM fee_type WHERE fee_code = 'LAB' LIMIT 1);
SET @computer_id = (SELECT fee_type_id FROM fee_type WHERE fee_code = 'COMPUTER' LIMIT 1);
SET @annual_id = (SELECT fee_type_id FROM fee_type WHERE fee_code = 'ANNUAL' LIMIT 1);
SET @security_id = (SELECT fee_type_id FROM fee_type WHERE fee_code = 'SECURITY' LIMIT 1);

-- Create fee masters for the new groups (only if not exists)
INSERT INTO `fee_master` (`fee_group_id`, `name`, `description`, `session_id`, `school_id`, `is_active`, `created_by`)
SELECT fg.fee_group_id, 
       CONCAT(fg.name, ' - Structure'), 
       fg.description,
       1, 1, 1, 1
FROM fee_group fg
WHERE (fg.name LIKE '%2024-25%' OR fg.name LIKE '%Optional%')
AND NOT EXISTS (
    SELECT 1 FROM fee_master fm 
    WHERE fm.fee_group_id = fg.fee_group_id AND fm.session_id = 1
);

-- Get the fee master IDs
SET @class1_master = (SELECT fm.fee_master_id FROM fee_master fm 
                      INNER JOIN fee_group fg ON fm.fee_group_id = fg.fee_group_id 
                      WHERE fg.name LIKE '%Class 1%2024-25%' LIMIT 1);

SET @class2_master = (SELECT fm.fee_master_id FROM fee_master fm 
                      INNER JOIN fee_group fg ON fm.fee_group_id = fg.fee_group_id 
                      WHERE fg.name LIKE '%Class 2%2024-25%' LIMIT 1);

SET @class3_master = (SELECT fm.fee_master_id FROM fee_master fm 
                      INNER JOIN fee_group fg ON fm.fee_group_id = fg.fee_group_id 
                      WHERE fg.name LIKE '%Class 3%2024-25%' LIMIT 1);

SET @transport_master = (SELECT fm.fee_master_id FROM fee_master fm 
                        INNER JOIN fee_group fg ON fm.fee_group_id = fg.fee_group_id 
                        WHERE fg.name LIKE '%Transport%Optional%' LIMIT 1);

-- Add fee master codes for Class 1 (Total: Rs. 4,700)
INSERT IGNORE INTO `fee_master_codes` (`fee_master_id`, `fee_type_id`, `amount`, `due_date`, `fine_type`, `fine_value`, `grace_period_days`) VALUES
(@class1_master, @tuition_id, 3000.00, '2025-11-10', 'fixed', 50.00, 5),
(@class1_master, @exam_id, 500.00, '2025-11-10', 'percentage', 2.00, 3),
(@class1_master, @library_id, 200.00, '2025-11-10', 'none', 0.00, 0),
(@class1_master, @annual_id, 1000.00, '2025-11-10', 'fixed', 30.00, 5);

-- Add fee master codes for Class 2 (Total: Rs. 5,850)
INSERT IGNORE INTO `fee_master_codes` (`fee_master_id`, `fee_type_id`, `amount`, `due_date`, `fine_type`, `fine_value`, `grace_period_days`) VALUES
(@class2_master, @tuition_id, 3500.00, '2025-11-10', 'fixed', 50.00, 5),
(@class2_master, @exam_id, 600.00, '2025-11-10', 'percentage', 2.00, 3),
(@class2_master, @library_id, 250.00, '2025-11-10', 'none', 0.00, 0),
(@class2_master, @computer_id, 300.00, '2025-11-10', 'none', 0.00, 0),
(@class2_master, @annual_id, 1200.00, '2025-11-10', 'fixed', 30.00, 5);

-- Add fee master codes for Class 3 (Total: Rs. 7,300)
INSERT IGNORE INTO `fee_master_codes` (`fee_master_id`, `fee_type_id`, `amount`, `due_date`, `fine_type`, `fine_value`, `grace_period_days`) VALUES
(@class3_master, @tuition_id, 4000.00, '2025-11-10', 'fixed', 50.00, 5),
(@class3_master, @exam_id, 700.00, '2025-11-10', 'percentage', 2.00, 3),
(@class3_master, @library_id, 300.00, '2025-11-10', 'none', 0.00, 0),
(@class3_master, @lab_id, 400.00, '2025-11-10', 'none', 0.00, 0),
(@class3_master, @computer_id, 400.00, '2025-11-10', 'none', 0.00, 0),
(@class3_master, @annual_id, 1500.00, '2025-11-10', 'fixed', 30.00, 5);

-- Add transport fee
INSERT IGNORE INTO `fee_master_codes` (`fee_master_id`, `fee_type_id`, `amount`, `due_date`, `fine_type`, `fine_value`, `grace_period_days`) VALUES
(@transport_master, @transport_id, 2000.00, '2025-11-10', 'fixed', 50.00, 5);

-- Get first 10 student IDs
SET @student1 = (SELECT student_id FROM students ORDER BY student_id LIMIT 1 OFFSET 0);
SET @student2 = (SELECT student_id FROM students ORDER BY student_id LIMIT 1 OFFSET 1);
SET @student3 = (SELECT student_id FROM students ORDER BY student_id LIMIT 1 OFFSET 2);
SET @student4 = (SELECT student_id FROM students ORDER BY student_id LIMIT 1 OFFSET 3);
SET @student5 = (SELECT student_id FROM students ORDER BY student_id LIMIT 1 OFFSET 4);
SET @student6 = (SELECT student_id FROM students ORDER BY student_id LIMIT 1 OFFSET 5);
SET @student7 = (SELECT student_id FROM students ORDER BY student_id LIMIT 1 OFFSET 6);
SET @student8 = (SELECT student_id FROM students ORDER BY student_id LIMIT 1 OFFSET 7);
SET @student9 = (SELECT student_id FROM students ORDER BY student_id LIMIT 1 OFFSET 8);
SET @student10 = (SELECT student_id FROM students ORDER BY student_id LIMIT 1 OFFSET 9);

-- Get discount IDs
SET @discount_early = (SELECT discount_id FROM fee_discount WHERE discount_code = 'EARLY10' LIMIT 1);
SET @discount_sibling = (SELECT discount_id FROM fee_discount WHERE discount_code = 'SIBLING20' LIMIT 1);
SET @discount_merit50 = (SELECT discount_id FROM fee_discount WHERE discount_code = 'MERIT50' LIMIT 1);
SET @discount_fixed500 = (SELECT discount_id FROM fee_discount WHERE discount_code = 'FIXED500' LIMIT 1);

-- Add fee structures for Class 1 students (first 5 students)
INSERT IGNORE INTO `fee_structure` (`student_id`, `fee_master_id`, `session_id`, `school_id`, `gross_amount`, `discount_id`, `discount_amount`, `waiver_amount`, `net_amount`, `paid_amount`, `fine_amount`, `balance_amount`, `payment_status`, `due_date`, `created_by`)
VALUES
(@student1, @class1_master, 1, 1, 4700.00, NULL, 0.00, 0.00, 4700.00, 0.00, 0.00, 4700.00, 'pending', '2025-11-10', 1),
(@student2, @class1_master, 1, 1, 4700.00, @discount_early, 470.00, 0.00, 4230.00, 0.00, 0.00, 4230.00, 'pending', '2025-11-10', 1),
(@student3, @class1_master, 1, 1, 4700.00, @discount_sibling, 940.00, 0.00, 3760.00, 0.00, 0.00, 3760.00, 'pending', '2025-11-10', 1),
(@student4, @class1_master, 1, 1, 4700.00, NULL, 0.00, 0.00, 4700.00, 2000.00, 0.00, 2700.00, 'partial', '2025-11-10', 1),
(@student5, @class1_master, 1, 1, 4700.00, NULL, 0.00, 0.00, 4700.00, 4700.00, 0.00, 0.00, 'paid', '2025-11-10', 1);

-- Add fee structures for Class 2 students (next 5 students)
INSERT IGNORE INTO `fee_structure` (`student_id`, `fee_master_id`, `session_id`, `school_id`, `gross_amount`, `discount_id`, `discount_amount`, `waiver_amount`, `net_amount`, `paid_amount`, `fine_amount`, `balance_amount`, `payment_status`, `due_date`, `created_by`)
VALUES
(@student6, @class2_master, 1, 1, 5850.00, NULL, 0.00, 0.00, 5850.00, 0.00, 0.00, 5850.00, 'pending', '2025-11-10', 1),
(@student7, @class2_master, 1, 1, 5850.00, @discount_merit50, 2925.00, 0.00, 2925.00, 0.00, 0.00, 2925.00, 'pending', '2025-11-10', 1),
(@student8, @class2_master, 1, 1, 5850.00, NULL, 0.00, 0.00, 5850.00, 3000.00, 0.00, 2850.00, 'partial', '2025-11-10', 1),
(@student9, @class2_master, 1, 1, 5850.00, @discount_fixed500, 500.00, 0.00, 5350.00, 0.00, 0.00, 5350.00, 'pending', '2025-11-10', 1),
(@student10, @class2_master, 1, 1, 5850.00, NULL, 0.00, 0.00, 5850.00, 5850.00, 0.00, 0.00, 'paid', '2025-11-10', 1);

-- Add sample payments
INSERT IGNORE INTO `fee_payments` (`receipt_number`, `student_id`, `fee_structure_id`, `payment_date`, `payment_time`, `amount_paid`, `discount_applied`, `fine_applied`, `balance_before`, `balance_after`, `payment_mode`, `remarks`, `session_id`, `school_id`, `status`, `created_by`)
SELECT 
    'FEE-20251024-0001',
    @student4,
    fs.fee_structure_id,
    '2025-10-20',
    '10:30:00',
    2000.00,
    0.00,
    0.00,
    4700.00,
    2700.00,
    'cash',
    'Partial payment received',
    1, 1, 'success', 1
FROM fee_structure fs WHERE fs.student_id = @student4 LIMIT 1;

INSERT IGNORE INTO `fee_payments` (`receipt_number`, `student_id`, `fee_structure_id`, `payment_date`, `payment_time`, `amount_paid`, `discount_applied`, `fine_applied`, `balance_before`, `balance_after`, `payment_mode`, `remarks`, `session_id`, `school_id`, `status`, `created_by`)
SELECT 
    'FEE-20251024-0002',
    @student5,
    fs.fee_structure_id,
    '2025-10-21',
    '11:15:00',
    4700.00,
    0.00,
    0.00,
    4700.00,
    0.00,
    'bank_transfer',
    'Full payment via bank transfer',
    1, 1, 'success', 1
FROM fee_structure fs WHERE fs.student_id = @student5 LIMIT 1;

INSERT IGNORE INTO `fee_payments` (`receipt_number`, `student_id`, `fee_structure_id`, `payment_date`, `payment_time`, `amount_paid`, `discount_applied`, `fine_applied`, `balance_before`, `balance_after`, `payment_mode`, `remarks`, `session_id`, `school_id`, `status`, `created_by`)
SELECT 
    'FEE-20251024-0003',
    @student8,
    fs.fee_structure_id,
    '2025-10-22',
    '14:20:00',
    3000.00,
    0.00,
    0.00,
    5850.00,
    2850.00,
    'cheque',
    'Cheque no. 123456',
    1, 1, 'success', 1
FROM fee_structure fs WHERE fs.student_id = @student8 LIMIT 1;

INSERT IGNORE INTO `fee_payments` (`receipt_number`, `student_id`, `fee_structure_id`, `payment_date`, `payment_time`, `amount_paid`, `discount_applied`, `fine_applied`, `balance_before`, `balance_after`, `payment_mode`, `remarks`, `session_id`, `school_id`, `status`, `created_by`)
SELECT 
    'FEE-20251024-0004',
    @student10,
    fs.fee_structure_id,
    '2025-10-23',
    '09:45:00',
    5850.00,
    0.00,
    0.00,
    5850.00,
    0.00,
    'online',
    'Online payment - Transaction ID: TXN123456',
    1, 1, 'success', 1
FROM fee_structure fs WHERE fs.student_id = @student10 LIMIT 1;

-- Update last payment dates
UPDATE fee_structure fs
INNER JOIN students s ON fs.student_id = s.student_id
SET fs.last_payment_date = '2025-10-20'
WHERE s.student_id = @student4;

UPDATE fee_structure fs
INNER JOIN students s ON fs.student_id = s.student_id
SET fs.last_payment_date = '2025-10-21'
WHERE s.student_id = @student5;

UPDATE fee_structure fs
INNER JOIN students s ON fs.student_id = s.student_id
SET fs.last_payment_date = '2025-10-22'
WHERE s.student_id = @student8;

UPDATE fee_structure fs
INNER JOIN students s ON fs.student_id = s.student_id
SET fs.last_payment_date = '2025-10-23'
WHERE s.student_id = @student10;

-- ========================================
-- VERIFICATION
-- ========================================

SELECT '=== FEE TYPES ===' as info;
SELECT fee_type_id, name, fee_code FROM fee_type ORDER BY sort;

SELECT '=== FEE GROUPS ===' as info;
SELECT fee_group_id, name FROM fee_group WHERE is_active = 1 ORDER BY fee_group_id;

SELECT '=== FEE DISCOUNTS ===' as info;
SELECT discount_id, name, discount_code, discount_type, discount_value FROM fee_discount WHERE is_active = 1;

SELECT '=== FEE MASTERS ===' as info;
SELECT fm.fee_master_id, fg.name as fee_group_name FROM fee_master fm
INNER JOIN fee_group fg ON fm.fee_group_id = fg.fee_group_id
WHERE fm.is_deleted = 0;

SELECT '=== FEE STRUCTURES ===' as info;
SELECT 
    COUNT(*) as total_structures,
    SUM(gross_amount) as total_gross,
    SUM(net_amount) as total_net,
    SUM(paid_amount) as total_paid,
    SUM(balance_amount) as total_balance
FROM fee_structure WHERE is_deleted = 0;

SELECT '=== PAYMENT STATUS ===' as info;
SELECT 
    payment_status,
    COUNT(*) as count,
    SUM(balance_amount) as total_balance
FROM fee_structure 
WHERE is_deleted = 0
GROUP BY payment_status;

SELECT '=== PAYMENTS ===' as info;
SELECT 
    COUNT(*) as total_payments,
    SUM(amount_paid) as total_collected
FROM fee_payments WHERE status = 'success';

SELECT 'TEST DATA LOADED SUCCESSFULLY!' as status;

