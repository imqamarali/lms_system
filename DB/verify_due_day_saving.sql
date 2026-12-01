-- Verify Due Day is Saving Correctly
-- Run these queries after configuring class fees

-- ==================================================
-- STEP 1: Check fee_master_codes table for due_day values
-- ==================================================

SELECT 
    fmc.fee_master_codes_id,
    ft.name as fee_type_name,
    fmc.amount,
    fmc.due_day,
    fmc.fine_type,
    fmc.fine_value,
    fmc.grace_period_days,
    fg.name as fee_group_name
FROM fee_master_codes fmc
LEFT JOIN fee_type ft ON fmc.fee_type_id = ft.fee_type_id
LEFT JOIN fee_master fm ON fmc.fee_master_id = fm.fee_master_id
LEFT JOIN fee_group fg ON fm.fee_group_id = fg.fee_group_id
WHERE fmc.is_deleted = 0
AND fm.session_id = 1  -- Replace with your session_id
ORDER BY fg.name, ft.name;

-- Expected Output (after configuring Class 1):
-- fee_type_name | amount | due_day | fine_type | fine_value | fee_group_name
-- Tuition Fee   | 2000   | 5       | none      | 0          | Class 1 Fee Group
-- Transport     | 1000   | 10      | none      | 0          | Class 1 Fee Group
-- Books         | 500    | 15      | none      | 0          | Class 1 Fee Group


-- ==================================================
-- STEP 2: Check if due_day is properly applied to fee_structure
-- ==================================================

SELECT 
    fs.fee_structure_id,
    s.admission_no,
    CONCAT(s.first_name, ' ', s.last_name) as student_name,
    DATE_FORMAT(fs.fee_month, '%b %Y') as fee_month,
    fs.due_date,
    DAY(fs.due_date) as due_day_of_month,
    fs.gross_amount,
    fs.balance_amount,
    fs.payment_status
FROM fee_structure fs
LEFT JOIN students s ON fs.student_id = s.student_id
WHERE fs.session_id = 1
AND fs.fee_month IS NOT NULL
AND (fs.is_deleted = 0 OR fs.is_deleted IS NULL)
ORDER BY s.admission_no, fs.fee_month
LIMIT 20;

-- Expected: due_date should match the configured due_day
-- Example: If due_day = 5, then due_date should be 2025-10-05


-- ==================================================
-- STEP 3: Verify NULL vs Actual Values
-- ==================================================

SELECT 
    CASE 
        WHEN due_day IS NULL THEN 'NULL values'
        ELSE CONCAT('Day ', due_day)
    END as due_day_status,
    COUNT(*) as count
FROM fee_master_codes
WHERE is_deleted = 0
GROUP BY due_day
ORDER BY due_day;

-- Should show distribution of due days
-- Example:
-- NULL values | 3  (fee types with no due date)
-- Day 5       | 2  (fee types due on 5th)
-- Day 10      | 1  (fee types due on 10th)


-- ==================================================
-- TROUBLESHOOTING: Check column exists
-- ==================================================

SHOW COLUMNS FROM fee_master_codes LIKE 'due_day';

-- Expected Output:
-- Field   | Type    | Null | Key | Default | Extra
-- due_day | int(2)  | YES  |     | NULL    |

-- If no results, run: DB/fee_month_tracking_migration.sql

