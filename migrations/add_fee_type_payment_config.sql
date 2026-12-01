-- =============================================
-- Fee Type Payment Configuration Enhancement
-- =============================================
-- This migration adds payment type and applicable months configuration to fee_type table
-- Created: 2025-10-25
-- =============================================

-- Add payment_type column to fee_type table
ALTER TABLE `fee_type` 
ADD COLUMN `payment_type` ENUM('one_time', 'monthly') DEFAULT 'one_time' 
COMMENT 'Payment schedule: one_time=once per session, monthly=recurring monthly' 
AFTER `is_mandatory`;

-- Add applicable_months column to fee_type table
ALTER TABLE `fee_type` 
ADD COLUMN `applicable_months` VARCHAR(50) NULL DEFAULT NULL 
COMMENT 'Comma-separated month numbers (1-12) for monthly payment types' 
AFTER `payment_type`;

-- Update existing fee types to default values
UPDATE `fee_type` 
SET `payment_type` = 'one_time', 
    `applicable_months` = NULL 
WHERE `payment_type` IS NULL;

-- =============================================
-- USAGE EXAMPLES:
-- =============================================

-- Example 1: Set Tuition Fee as monthly for all 12 months
-- UPDATE fee_type 
-- SET payment_type = 'monthly', applicable_months = '1,2,3,4,5,6,7,8,9,10,11,12' 
-- WHERE name = 'Tuition Fee';

-- Example 2: Set Transport Fee as monthly for academic months only (April to March)
-- UPDATE fee_type 
-- SET payment_type = 'monthly', applicable_months = '4,5,6,7,8,9,10,11,12,1,2,3' 
-- WHERE name = 'Transport Fee';

-- Example 3: Set Admission Fee as one-time payment
-- UPDATE fee_type 
-- SET payment_type = 'one_time', applicable_months = NULL 
-- WHERE name = 'Admission Fee';

-- Example 4: Set Examination Fee as specific months (May, October, March)
-- UPDATE fee_type 
-- SET payment_type = 'monthly', applicable_months = '5,10,3' 
-- WHERE name = 'Examination Fee';

-- =============================================
-- VERIFICATION QUERIES:
-- =============================================

-- Check all fee types with their payment configuration
SELECT 
    fee_type_id,
    name,
    fee_code,
    payment_type,
    applicable_months,
    is_mandatory,
    created_at
FROM fee_type 
WHERE is_active = 1
ORDER BY sort ASC, name ASC;

-- =============================================
-- NOTES:
-- =============================================
-- 1. payment_type options:
--    - 'one_time': Fee is charged once per session (e.g., Admission, Annual Charges)
--    - 'monthly': Fee is charged on selected months (e.g., Tuition, Transport)
--
-- 2. applicable_months format:
--    - Comma-separated list of month numbers (1-12)
--    - Example: '1,2,3' for January, February, March
--    - NULL for one_time payment types
--    - Can be any combination of months
--
-- 3. This allows flexible fee scheduling:
--    - One-time fees: Admission, Registration, Annual Charges
--    - Monthly fees: Tuition, Transport, Hostel
--    - Quarterly fees: Using months 4,7,10,1
--    - Exam fees: Using months 5,10,3
--
-- 4. The 'Generate Monthly Fees' action will use these settings
--    to automatically create fee structures for students based on
--    the configured months for each fee type.

