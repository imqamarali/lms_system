-- QUICK TEST: Run this immediately after fee generation
-- Replace session_id = 1 with your actual session ID

-- ==================================================
-- QUICK VIEW: What was generated?
-- ==================================================

SELECT 
    '=== GENERATION SUMMARY ===' as info,
    COUNT(*) as total_records,
    COUNT(DISTINCT student_id) as unique_students,
    COUNT(DISTINCT fee_month) as unique_months,
    MIN(fee_month) as first_month,
    MAX(fee_month) as last_month
FROM fee_structure
WHERE session_id = 1
AND (is_deleted = 0 OR is_deleted IS NULL);

-- Expected for Oct 2025 - Jan 2026 with 20 students:
-- total_records: 80
-- unique_students: 20
-- unique_months: 4
-- first_month: 2025-10-01
-- last_month: 2026-01-01

-- ==================================================
-- MONTH-WISE BREAKDOWN
-- ==================================================

SELECT 
    DATE_FORMAT(fee_month, '%b %Y') as month,
    COUNT(*) as records,
    COUNT(DISTINCT student_id) as students,
    SUM(gross_amount) as total_amount,
    MIN(due_date) as earliest_due,
    MAX(due_date) as latest_due
FROM fee_structure
WHERE session_id = 1
AND (is_deleted = 0 OR is_deleted IS NULL)
GROUP BY fee_month
ORDER BY fee_month;

-- Expected for each month:
-- records: 20 (if 20 students)
-- students: 20
-- total_amount: 70,000 (if Rs. 3,500 per student)

-- ==================================================
-- SAMPLE: First 10 Records
-- ==================================================

SELECT 
    fee_structure_id,
    student_id,
    DATE_FORMAT(fee_month, '%b %Y') as month,
    gross_amount,
    balance_amount,
    due_date,
    payment_status
FROM fee_structure
WHERE session_id = 1
AND (is_deleted = 0 OR is_deleted IS NULL)
ORDER BY fee_month, student_id
LIMIT 10;

-- Should show different months for same students

-- ==================================================
-- CHECK: One Student's Complete Fee Record
-- ==================================================

SELECT 
    fs.fee_structure_id,
    DATE_FORMAT(fs.fee_month, '%b %Y') as fee_for_month,
    fs.gross_amount,
    fs.balance_amount,
    DATE_FORMAT(fs.due_date, '%d %b %Y') as due_on,
    fs.payment_status,
    fg.name as fee_group
FROM fee_structure fs
LEFT JOIN fee_master fm ON fs.fee_master_id = fm.fee_master_id
LEFT JOIN fee_group fg ON fm.fee_group_id = fg.fee_group_id
WHERE fs.student_id = (
    SELECT student_id FROM students 
    WHERE session_id = 1 
    AND disable_id IS NULL 
    LIMIT 1
)
AND fs.session_id = 1
AND (fs.is_deleted = 0 OR fs.is_deleted IS NULL)
ORDER BY fs.fee_month;

-- Expected: 4 rows (one for each month)
-- fee_for_month | gross_amount | balance_amount | due_on      | payment_status
-- Oct 2025      | 3500         | 3500           | 05 Oct 2025 | pending
-- Nov 2025      | 3500         | 3500           | 05 Nov 2025 | pending
-- Dec 2025      | 3500         | 3500           | 05 Dec 2025 | pending
-- Jan 2026      | 3500         | 3500           | 05 Jan 2026 | pending

-- ==================================================
-- VERIFY: No Missing fee_month Values
-- ==================================================

SELECT 
    CASE 
        WHEN fee_month IS NULL THEN '❌ NULL fee_month (BAD!)'
        ELSE '✅ fee_month populated'
    END as status,
    COUNT(*) as count
FROM fee_structure
WHERE session_id = 1
AND (is_deleted = 0 OR is_deleted IS NULL)
GROUP BY (fee_month IS NULL);

-- Expected:
-- ✅ fee_month populated | 80

-- ==================================================
-- VERIFY: All Required Columns Populated
-- ==================================================

SELECT 
    COUNT(*) as total_records,
    SUM(CASE WHEN fee_month IS NULL THEN 1 ELSE 0 END) as null_fee_month,
    SUM(CASE WHEN gross_amount IS NULL THEN 1 ELSE 0 END) as null_gross,
    SUM(CASE WHEN balance_amount IS NULL THEN 1 ELSE 0 END) as null_balance,
    SUM(CASE WHEN payment_status IS NULL THEN 1 ELSE 0 END) as null_status,
    SUM(CASE WHEN due_date IS NULL THEN 1 ELSE 0 END) as null_due_date
FROM fee_structure
WHERE session_id = 1
AND (is_deleted = 0 OR is_deleted IS NULL);

-- All null counts should be 0 (except possibly due_date if not configured)

