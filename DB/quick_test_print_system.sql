-- Quick Test Query for Print System
-- Run this to check if your system is ready

-- Test 1: Check if tables exist
SELECT 'TEST 1: Checking Tables' as Test;
SELECT 
    CASE 
        WHEN COUNT(*) = 2 THEN '✓ PASS: Both tables exist'
        ELSE '✗ FAIL: Missing tables'
    END as Result
FROM information_schema.tables 
WHERE table_schema = DATABASE() 
AND table_name IN ('print_designs', 'documentations');

-- Test 2: Check print_designs table structure
SELECT 'TEST 2: Checking print_designs columns' as Test;
SELECT 
    CASE 
        WHEN COUNT(*) > 0 THEN '✓ PASS: design_data column exists'
        ELSE '✗ FAIL: design_data column missing'
    END as Result
FROM information_schema.columns
WHERE table_schema = DATABASE()
AND table_name = 'print_designs'
AND column_name = 'design_data';

-- Test 3: Check documentations table structure
SELECT 'TEST 3: Checking documentations columns' as Test;
SELECT 
    CASE 
        WHEN COUNT(*) > 0 THEN '✓ PASS: print_design_id column exists'
        ELSE '✗ FAIL: print_design_id column missing'
    END as Result
FROM information_schema.columns
WHERE table_schema = DATABASE()
AND table_name = 'documentations'
AND column_name = 'print_design_id';

-- Test 4: Check if there are any print designs
SELECT 'TEST 4: Checking print designs data' as Test;
SELECT 
    CONCAT('Found: ', COUNT(*), ' print design(s)') as Result
FROM print_designs;

-- Test 5: Check if there are documents with print designs
SELECT 'TEST 5: Checking documents with designs' as Test;
SELECT 
    CONCAT('Found: ', COUNT(*), ' document(s) with print designs assigned') as Result
FROM documentations
WHERE print_design_id IS NOT NULL;

-- Test 6: Show available documents for printing
SELECT 'TEST 6: Available Documents for Printing' as Test;
SELECT 
    d.id as doc_id,
    d.title as document_title,
    d.doc_type,
    pd.id as design_id,
    pd.title as design_title,
    LENGTH(pd.design_data) as design_size
FROM documentations d
LEFT JOIN print_designs pd ON d.print_design_id = pd.id
WHERE d.print_design_id IS NOT NULL
LIMIT 5;

-- Test 7: Show sample student (if exists)
SELECT 'TEST 7: Sample Student Data' as Test;
SELECT 
    student_id,
    std_name as name,
    admission_no,
    roll_no,
    father_name,
    'Ready to test' as status
FROM students
LIMIT 1;

-- Test 8: Simulate the actual query used by actionPrintStudent
SELECT 'TEST 8: Simulating Print Query' as Test;
SELECT 
    d.id,
    d.title,
    d.doc_type,
    pd.design_data as content,
    pd.title as design_title,
    CASE 
        WHEN pd.design_data IS NOT NULL THEN '✓ Has content'
        ELSE '✗ No content'
    END as has_content
FROM documentations d
LEFT JOIN print_designs pd ON d.print_design_id = pd.id
WHERE d.id = 3  -- Change this to your doc_id
LIMIT 1;

-- Summary
SELECT '=== SUMMARY ===' as '';
SELECT 
    CASE 
        WHEN (SELECT COUNT(*) FROM print_designs) > 0 
        AND (SELECT COUNT(*) FROM documentations WHERE print_design_id IS NOT NULL) > 0
        AND (SELECT COUNT(*) FROM students) > 0
        THEN '✓✓✓ SYSTEM READY TO TEST ✓✓✓'
        ELSE '⚠ SYSTEM NOT READY - Check results above'
    END AS Status;

SELECT '
TO TEST:
1. Go to: index.php?r=students/index
2. Click green print icon on any student
3. Select a document from the dropdown
4. Click Print button
5. Should open print preview with student data
' as Instructions;

