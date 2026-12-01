-- Fix for print_designs table constraint issue
-- The design_data column has a JSON validation constraint but we're storing HTML
-- This script removes the constraint and sets appropriate data type

-- Step 1: Drop the JSON validation constraint
ALTER TABLE `print_designs` 
DROP CONSTRAINT IF EXISTS `print_designs_chk_1`;

-- Step 2: Modify the column to remove any implicit JSON validation
ALTER TABLE `print_designs` 
MODIFY COLUMN `design_data` LONGTEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'HTML/JSON data of the design';

-- Verify the change
SHOW CREATE TABLE `print_designs`;

SELECT 'Constraint removed successfully! You can now insert HTML designs.' AS Status;

