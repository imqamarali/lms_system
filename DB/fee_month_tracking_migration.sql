-- =============================================================================
-- SQL Migration: Add Month Tracking to Fee System
-- =============================================================================
-- 
-- ⚠️ IMPORTANT: YOU MUST RUN THIS MIGRATION FIRST!
-- 
-- HOW TO RUN:
-- Option 1 (PHPMyAdmin):
--   1. Open PHPMyAdmin
--   2. Select your database
--   3. Click "Import" tab
--   4. Choose this file
--   5. Click "Go"
--
-- Option 2 (MySQL Command Line):
--   mysql -u root -p your_database_name < DB/fee_month_tracking_migration.sql
--
-- Option 3 (Copy & Paste):
--   1. Open PHPMyAdmin
--   2. Select your database
--   3. Click "SQL" tab
--   4. Copy and paste this ENTIRE file
--   5. Click "Go"
-- 
-- =============================================================================

-- 1. Add fee_month column to fee_structure table (to track which month the fee is for)
ALTER TABLE `fee_structure` 
ADD COLUMN IF NOT EXISTS `fee_month` DATE NULL COMMENT 'Month for which this fee is applicable' AFTER `due_date`;

-- 2. Add fee_month column to fee_payments table (to track which month's fee was paid)
ALTER TABLE `fee_payments` 
ADD COLUMN IF NOT EXISTS `fee_month` DATE NULL COMMENT 'Month for which fee was paid' AFTER `payment_date`;

-- 3. Add due_day column to fee_master_codes table (to store day of month for due date)
ALTER TABLE `fee_master_codes` 
ADD COLUMN IF NOT EXISTS `due_day` INT(2) NULL COMMENT 'Day of month when fee is due (1-31)' AFTER `amount`;

-- 4. Update existing fee_structure records to populate fee_month from created_at
UPDATE `fee_structure` 
SET `fee_month` = DATE_FORMAT(created_at, '%Y-%m-01') 
WHERE `fee_month` IS NULL;

-- 5. Update existing fee_payments records to populate fee_month from payment_date
UPDATE `fee_payments` fp
LEFT JOIN `fee_structure` fs ON fp.fee_structure_id = fs.fee_structure_id
SET fp.`fee_month` = fs.`fee_month`
WHERE fp.`fee_month` IS NULL AND fs.`fee_month` IS NOT NULL;

-- 6. Add indexes for better query performance (check if exists first)
-- Note: Some MySQL versions don't support IF NOT EXISTS for indexes
-- If you get an error here, the index might already exist - that's OK, skip it

ALTER TABLE `fee_structure` 
ADD INDEX IF NOT EXISTS `idx_fee_month` (`fee_month`);

ALTER TABLE `fee_payments` 
ADD INDEX IF NOT EXISTS `idx_payment_fee_month` (`fee_month`);

-- ==============================================================================
-- ✅ MIGRATION COMPLETE!
-- ==============================================================================
-- 
-- Your fee system now supports month-wise tracking.
-- 
-- NEXT STEPS:
-- 1. Go to: index.php?r=fee/configure-class-fees
-- 2. Configure fee types for a class
-- 3. Click "Save & Generate Fees"
-- 4. Select month range (e.g., Oct 2025 to Jan 2026)
-- 5. Generate fees
-- 6. Verify: You should see 4 clickable month cards on the dashboard
--
-- To verify the migration was successful, run:
-- DESCRIBE fee_structure;
-- (You should see the fee_month column)
-- ==============================================================================

