-- ========================================================================
-- ⚠️⚠️⚠️ RUN THIS MIGRATION FIRST! ⚠️⚠️⚠️
-- ========================================================================
--
-- This adds the fee_month column which is REQUIRED for month-wise fees
-- Without this, you'll only get 20 records instead of 80 (for 4 months)
--
-- HOW TO RUN IN PHPMYADMIN:
-- 1. Open PHPMyAdmin
-- 2. Select your database (the one with fee_structure table)
-- 3. Click "SQL" tab at the top
-- 4. Copy ALL the SQL below (from ALTER TABLE to the end)
-- 5. Paste in the SQL window
-- 6. Click "Go" button
-- 7. You should see "3 rows affected" or similar success message
--
-- ========================================================================

-- Add fee_month column to fee_structure
ALTER TABLE `fee_structure` 
ADD `fee_month` DATE NULL AFTER `due_date`;

-- Add fee_month column to fee_payments
ALTER TABLE `fee_payments` 
ADD `fee_month` DATE NULL AFTER `payment_date`;

-- Add due_day column to fee_master_codes
ALTER TABLE `fee_master_codes` 
ADD `due_day` INT(2) NULL AFTER `amount`;

-- ========================================================================
-- ✅ DONE! Now you can generate month-wise fees
-- ========================================================================
--
-- To verify the columns were added successfully, run this query:
--
-- DESCRIBE fee_structure;
--
-- You should see "fee_month" in the list of columns
--
-- ========================================================================

