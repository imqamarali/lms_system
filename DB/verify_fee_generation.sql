-- Fee Generation Verification Queries
-- Run these queries after generating fees to verify the results

-- ==================================================
-- STEP 1: Verify Total Entries
-- ==================================================
-- Expected: (Number of Months × Number of Students)
-- Example: 4 months × 20 students = 80 entries

SELECT COUNT(*) as total_entries,
       COUNT(DISTINCT student_id) as unique_students,
       COUNT(DISTINCT fee_month) as unique_months
FROM fee_structure
WHERE session_id = 1  -- Replace with your session_id
AND (is_deleted = 0 OR is_deleted IS NULL);

-- Expected Output:
-- total_entries | unique_students | unique_months
-- 80            | 20              | 4


-- ==================================================
-- STEP 2: Count Entries by Month
-- ==================================================
-- Each month should have same number of students

SELECT 
    DATE_FORMAT(fee_month, '%b %Y') as month_name,
    fee_month,
    COUNT(*) as entries_count,
    COUNT(DISTINCT student_id) as student_count,
    SUM(gross_amount) as total_gross,
    SUM(balance_amount) as total_due,
    SUM(paid_amount) as total_paid
FROM fee_structure
WHERE session_id = 1
AND fee_month IS NOT NULL
AND (is_deleted = 0 OR is_deleted IS NULL)
GROUP BY fee_month
ORDER BY fee_month ASC;

-- Expected Output (for 20 students, Rs. 3,500 each):
-- month_name | fee_month  | entries | students | total_gross | total_due | total_paid
-- Oct 2025   | 2025-10-01 | 20      | 20       | 70,000      | 70,000    | 0
-- Nov 2025   | 2025-11-01 | 20      | 20       | 70,000      | 70,000    | 0
-- Dec 2025   | 2025-12-01 | 20      | 20       | 70,000      | 70,000    | 0
-- Jan 2026   | 2026-01-01 | 20      | 20       | 70,000      | 70,000    | 0


-- ==================================================
-- STEP 3: Check Individual Student Entries
-- ==================================================
-- Each student should have one entry per month

SELECT 
    s.admission_no,
    CONCAT(s.first_name, ' ', s.last_name) as student_name,
    DATE_FORMAT(fs.fee_month, '%b %Y') as fee_month_name,
    fs.gross_amount,
    fs.balance_amount,
    fs.payment_status,
    fs.due_date
FROM fee_structure fs
LEFT JOIN students s ON fs.student_id = s.student_id
WHERE fs.student_id = 1  -- Check first student
AND fs.session_id = 1
AND (fs.is_deleted = 0 OR fs.is_deleted IS NULL)
ORDER BY fs.fee_month;

-- Expected: 4 rows (one per month)


-- ==================================================
-- STEP 4: Verify Generation Log
-- ==================================================

SELECT 
    generation_id,
    CONCAT(
        CASE start_month
            WHEN 1 THEN 'Jan' WHEN 2 THEN 'Feb' WHEN 3 THEN 'Mar'
            WHEN 4 THEN 'Apr' WHEN 5 THEN 'May' WHEN 6 THEN 'Jun'
            WHEN 7 THEN 'Jul' WHEN 8 THEN 'Aug' WHEN 9 THEN 'Sep'
            WHEN 10 THEN 'Oct' WHEN 11 THEN 'Nov' WHEN 12 THEN 'Dec'
        END, ' ', start_year,
        ' to ',
        CASE end_month
            WHEN 1 THEN 'Jan' WHEN 2 THEN 'Feb' WHEN 3 THEN 'Mar'
            WHEN 4 THEN 'Apr' WHEN 5 THEN 'May' WHEN 6 THEN 'Jun'
            WHEN 7 THEN 'Jul' WHEN 8 THEN 'Aug' WHEN 9 THEN 'Sep'
            WHEN 10 THEN 'Oct' WHEN 11 THEN 'Nov' WHEN 12 THEN 'Dec'
        END, ' ', end_year
    ) as period,
    generated_count as new_entries,
    skipped_count as updated_entries,
    months_processed,
    classes_processed,
    generated_months,
    created_at
FROM fee_generation_log
WHERE session_id = 1
ORDER BY created_at DESC;

-- Expected (first run):
-- period               | new_entries | updated | months | generated_months
-- Oct 2025 to Jan 2026 | 80          | 0       | 4      | 2025-10,2025-11,2025-12,2026-01


-- ==================================================
-- STEP 5: Student-wise Summary
-- ==================================================
-- Verify each student has correct number of entries

SELECT 
    student_id,
    COUNT(*) as total_entries,
    COUNT(DISTINCT fee_month) as distinct_months,
    SUM(gross_amount) as total_gross,
    SUM(balance_amount) as total_due
FROM fee_structure
WHERE session_id = 1
AND (is_deleted = 0 OR is_deleted IS NULL)
GROUP BY student_id
ORDER BY student_id;

-- Expected: Each student should have:
-- total_entries: 4 (one per month)
-- distinct_months: 4
-- total_gross: 14,000 (4 months × 3,500)
-- total_due: 14,000 (if nothing paid yet)


-- ==================================================
-- TROUBLESHOOTING QUERIES
-- ==================================================

-- Check if fee_month column exists
SHOW COLUMNS FROM fee_structure LIKE 'fee_month';
-- Should return: fee_month | date | YES | NULL

-- Check for NULL fee_month values
SELECT COUNT(*) as null_fee_months
FROM fee_structure
WHERE fee_month IS NULL
AND session_id = 1;
-- Should return: 0 (all entries should have fee_month)

-- Find duplicate entries (should be none)
SELECT 
    student_id,
    fee_master_id,
    fee_month,
    COUNT(*) as duplicate_count
FROM fee_structure
WHERE session_id = 1
AND (is_deleted = 0 OR is_deleted IS NULL)
GROUP BY student_id, fee_master_id, fee_month
HAVING duplicate_count > 1;
-- Should return: Empty (no duplicates)

-- Check payment status distribution
SELECT 
    payment_status,
    COUNT(*) as count
FROM fee_structure
WHERE session_id = 1
AND (is_deleted = 0 OR is_deleted IS NULL)
GROUP BY payment_status;
-- Expected (new generation):
-- payment_status | count
-- pending        | 80

