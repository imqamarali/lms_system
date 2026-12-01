-- =====================================================
-- Print Design System Verification Script
-- =====================================================
-- Run this to verify your print design system is set up correctly
-- =====================================================

SELECT '======================================' AS '';
SELECT '  PRINT DESIGN SYSTEM VERIFICATION  ' AS '';
SELECT '======================================' AS '';
SELECT '' AS '';

-- 1. Check if tables exist
SELECT '1. CHECKING TABLES...' AS '';
SELECT '' AS '';

SELECT 
    CASE 
        WHEN COUNT(*) > 0 THEN '✓ print_designs table exists'
        ELSE '✗ print_designs table MISSING - Run complete_print_system_setup.sql'
    END AS Status
FROM information_schema.tables 
WHERE table_schema = DATABASE() 
AND table_name = 'print_designs';

SELECT 
    CASE 
        WHEN COUNT(*) > 0 THEN '✓ documentations table exists'
        ELSE '✗ documentations table MISSING - Run complete_print_system_setup.sql'
    END AS Status
FROM information_schema.tables 
WHERE table_schema = DATABASE() 
AND table_name = 'documentations';

SELECT '' AS '';

-- 2. Check table structures
SELECT '2. VERIFYING TABLE STRUCTURES...' AS '';
SELECT '' AS '';

-- Check print_designs columns
SELECT 
    CASE 
        WHEN COUNT(*) > 0 THEN '✓ print_designs.design_data column exists'
        ELSE '✗ print_designs.design_data column MISSING'
    END AS Status
FROM information_schema.columns
WHERE table_schema = DATABASE()
AND table_name = 'print_designs'
AND column_name = 'design_data';

-- Check documentations columns
SELECT 
    CASE 
        WHEN COUNT(*) > 0 THEN '✓ documentations.print_design_id column exists'
        ELSE '✗ documentations.print_design_id column MISSING'
    END AS Status
FROM information_schema.columns
WHERE table_schema = DATABASE()
AND table_name = 'documentations'
AND column_name = 'print_design_id';

SELECT '' AS '';

-- 3. Check data
SELECT '3. CHECKING DATA...' AS '';
SELECT '' AS '';

SELECT 
    CONCAT('✓ ', COUNT(*), ' print design(s) found') AS Status
FROM print_designs;

SELECT 
    CONCAT('✓ ', COUNT(*), ' document(s) found') AS Status
FROM documentations;

SELECT 
    CONCAT('✓ ', COUNT(*), ' document(s) with print designs assigned') AS Status
FROM documentations
WHERE print_design_id IS NOT NULL;

SELECT '' AS '';

-- 4. Show available print designs
SELECT '4. AVAILABLE PRINT DESIGNS:' AS '';
SELECT '' AS '';

SELECT 
    id,
    title,
    description,
    LEFT(design_data, 50) as design_preview,
    created_at
FROM print_designs
ORDER BY created_at DESC;

SELECT '' AS '';

-- 5. Show documents with print designs
SELECT '5. DOCUMENTS WITH PRINT DESIGNS:' AS '';
SELECT '' AS '';

SELECT 
    d.id,
    d.title as document_title,
    d.doc_type,
    pd.title as print_design_title,
    d.created_at
FROM documentations d
LEFT JOIN print_designs pd ON d.print_design_id = pd.id
WHERE d.print_design_id IS NOT NULL
ORDER BY d.created_at DESC;

SELECT '' AS '';

-- 6. Test query for student printing (if students table exists)
SELECT '6. TESTING STUDENT DATA QUERY:' AS '';
SELECT '' AS '';

SELECT 
    CASE 
        WHEN COUNT(*) > 0 THEN CONCAT('✓ ', COUNT(*), ' student(s) found - Ready for printing')
        ELSE '⚠ No students found - Add students to test printing'
    END AS Status
FROM information_schema.tables 
WHERE table_schema = DATABASE() 
AND table_name = 'students';

-- Show sample student if exists
SELECT 
    student_id,
    std_name as student_name,
    admission_no,
    roll_no,
    father_name,
    'Ready to print' as status
FROM students
LIMIT 1;

SELECT '' AS '';

-- 7. Verification summary
SELECT '7. SYSTEM STATUS SUMMARY:' AS '';
SELECT '' AS '';

SELECT 
    'Print Designs System' as Component,
    CASE 
        WHEN (SELECT COUNT(*) FROM print_designs) > 0 
        AND (SELECT COUNT(*) FROM documentations WHERE print_design_id IS NOT NULL) > 0
        THEN '✓ READY'
        WHEN (SELECT COUNT(*) FROM print_designs) > 0
        THEN '⚠ Designs exist but no documents assigned'
        ELSE '✗ NOT READY - Run setup SQL'
    END AS Status;

SELECT '' AS '';
SELECT '======================================' AS '';
SELECT '  VERIFICATION COMPLETE  ' AS '';
SELECT '======================================' AS '';
SELECT '' AS '';

-- Recommendations
SELECT 'RECOMMENDATIONS:' AS '';
SELECT '' AS '';

SELECT 
    CASE 
        WHEN (SELECT COUNT(*) FROM print_designs) = 0
        THEN '1. Run: source /path/to/complete_print_system_setup.sql'
        WHEN (SELECT COUNT(*) FROM documentations WHERE print_design_id IS NOT NULL) = 0
        THEN '2. Go to Documentation Library and assign print designs to documents'
        ELSE '✓ System is ready! Go to Students page and click print icon'
    END AS NextStep;

SELECT '' AS '';

