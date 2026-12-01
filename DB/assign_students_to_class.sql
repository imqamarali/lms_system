-- ============================================================================
-- ASSIGN 20 UNIQUE STUDENTS TO CLASS AND SECTION
-- ============================================================================
-- This script assigns 20 unique students to a specific class_id and section_id
-- It ensures:
-- 1. Students are not already assigned to this class/section
-- 2. Students are not already assigned to any class in the same session
-- 3. Only students from the same school_id and session_id are selected
-- 4. Proper distribution and assignment
-- ============================================================================

-- SET YOUR PARAMETERS HERE (UPDATE THESE VALUES)
SET @class_id = 1;          -- Change this to your desired class_id
SET @section_id = 1;        -- Change this to your desired section_id  
SET @school_id = 1;         -- Change this to your school_id
SET @session_id = 1;        -- Change this to your session_id
-- Note: Change LIMIT value directly in query (LIMIT cannot use variables)

-- ============================================================================
-- METHOD 1: Assign students that are NOT already in class_students 
--           for the same session (Recommended)
-- ============================================================================

INSERT INTO `class_students` (`student_id`, `class_id`, `section_id`, `school_id`, `session_id`, `assigned_at`)
SELECT 
    s.student_id,
    @class_id as class_id,
    @section_id as section_id,
    @school_id as school_id,
    @session_id as session_id,
    NOW() as assigned_at
FROM `students` s
WHERE s.school_id = @school_id
  AND s.session_id = @session_id
  AND s.disable_id IS NULL  -- Only active students
  AND s.student_id NOT IN (
      -- Exclude students already assigned in this session
      SELECT cs.student_id 
      FROM `class_students` cs
      WHERE cs.school_id = @school_id 
        AND cs.session_id = @session_id
  )
  AND s.student_id NOT IN (
      -- Double-check: exclude if already assigned to this exact class/section
      SELECT cs.student_id
      FROM `class_students` cs
      WHERE cs.class_id = @class_id
        AND cs.section_id = @section_id
        AND cs.school_id = @school_id
        AND cs.session_id = @session_id
  )
ORDER BY s.student_id ASC  -- Or use RAND() for random selection
LIMIT 20;  -- Change this number to assign more/fewer students

-- ============================================================================
-- METHOD 2: Assign students that exist in students table but NOT in 
--           class_students at all (More aggressive - allows reassignment)
-- ============================================================================

-- UNCOMMENT THIS METHOD IF YOU WANT TO USE IT INSTEAD:

/*
INSERT INTO `class_students` (`student_id`, `class_id`, `section_id`, `school_id`, `session_id`, `assigned_at`)
SELECT 
    s.student_id,
    @class_id as class_id,
    @section_id as section_id,
    @school_id as school_id,
    @session_id as session_id,
    NOW() as assigned_at
FROM `students` s
LEFT JOIN `class_students` cs ON (
    s.student_id = cs.student_id 
    AND cs.school_id = @school_id 
    AND cs.session_id = @session_id
)
WHERE s.school_id = @school_id
  AND s.session_id = @session_id
  AND s.disable_id IS NULL
  AND cs.student_id IS NULL  -- Student not in class_students for this session
ORDER BY s.student_id ASC
LIMIT 20;  -- Change this number to assign more/fewer students
*/

-- ============================================================================
-- METHOD 3: Assign students from specific class/section in students table
--           (Useful if students already have class_id/section_id set)
-- ============================================================================

-- UNCOMMENT THIS METHOD IF STUDENTS ALREADY HAVE class_id/section_id:

/*
INSERT INTO `class_students` (`student_id`, `class_id`, `section_id`, `school_id`, `session_id`, `assigned_at`)
SELECT 
    s.student_id,
    @class_id as class_id,
    @section_id as section_id,
    @school_id as school_id,
    @session_id as session_id,
    NOW() as assigned_at
FROM `students` s
WHERE s.school_id = @school_id
  AND s.session_id = @session_id
  AND s.class_id = @class_id
  AND s.section_id = @section_id
  AND s.disable_id IS NULL
  AND s.student_id NOT IN (
      SELECT cs.student_id
      FROM `class_students` cs
      WHERE cs.class_id = @class_id
        AND cs.section_id = @section_id
        AND cs.school_id = @school_id
        AND cs.session_id = @session_id
  )
ORDER BY s.student_id ASC
LIMIT 20;  -- Change this number to assign more/fewer students
*/

-- ============================================================================
-- VERIFICATION QUERIES
-- ============================================================================

-- Check how many students are now assigned to this class/section:
SELECT 
    COUNT(*) as total_assigned,
    class_id,
    section_id,
    school_id,
    session_id
FROM `class_students`
WHERE class_id = @class_id
  AND section_id = @section_id
  AND school_id = @school_id
  AND session_id = @session_id
GROUP BY class_id, section_id, school_id, session_id;

-- View the assigned students:
SELECT 
    cs.id,
    cs.student_id,
    s.admission_no,
    CONCAT(s.first_name, ' ', s.last_name) as student_name,
    s.roll_no,
    cs.class_id,
    c.class_name,
    cs.section_id,
    sec.section_name,
    cs.assigned_at
FROM `class_students` cs
LEFT JOIN `students` s ON cs.student_id = s.student_id
LEFT JOIN `classes` c ON cs.class_id = c.id
LEFT JOIN `sections` sec ON cs.section_id = sec.id
WHERE cs.class_id = @class_id
  AND cs.section_id = @section_id
  AND cs.school_id = @school_id
  AND cs.session_id = @session_id
ORDER BY s.roll_no ASC, s.admission_no ASC;

-- ============================================================================
-- QUICK REFERENCE: Check available students before assignment
-- ============================================================================

-- Count how many students are available for assignment:
SELECT 
    COUNT(*) as available_students
FROM `students` s
WHERE s.school_id = @school_id
  AND s.session_id = @session_id
  AND s.disable_id IS NULL
  AND s.student_id NOT IN (
      SELECT cs.student_id 
      FROM `class_students` cs
      WHERE cs.school_id = @school_id 
        AND cs.session_id = @session_id
  );

-- ============================================================================
-- NOTES:
-- ============================================================================
-- 1. The UNIQUE constraint on (student_id, school_id, session_id) ensures
--    a student can only be assigned once per session
-- 2. Update the variables at the top (@class_id, @section_id, etc.) before running
-- 3. LIMIT cannot use variables in MySQL - change the number directly (e.g., LIMIT 20)
-- 4. Method 1 is recommended as it respects the session-based assignment
-- 5. Use ORDER BY RAND() instead of ORDER BY s.student_id ASC for random selection
-- 6. Always verify the assignment with the verification queries above
-- ============================================================================

-- ============================================================================
-- ADVANCED: Using Prepared Statement for Dynamic LIMIT (Optional)
-- ============================================================================
/*
-- If you need to use a variable for LIMIT, use a prepared statement:

SET @class_id = 1;
SET @section_id = 1;
SET @school_id = 1;
SET @session_id = 1;
SET @student_count = 20;

SET @query = CONCAT('
    INSERT INTO `class_students` (`student_id`, `class_id`, `section_id`, `school_id`, `session_id`, `assigned_at`)
    SELECT 
        s.student_id,
        ', @class_id, ',
        ', @section_id, ',
        ', @school_id, ',
        ', @session_id, ',
        NOW()
    FROM `students` s
    WHERE s.school_id = ', @school_id, '
      AND s.session_id = ', @session_id, '
      AND s.disable_id IS NULL
      AND s.student_id NOT IN (
          SELECT cs.student_id 
          FROM `class_students` cs
          WHERE cs.school_id = ', @school_id, '
            AND cs.session_id = ', @session_id, '
      )
    ORDER BY s.student_id ASC
    LIMIT ', @student_count
);

PREPARE stmt FROM @query;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;
*/
-- ============================================================================

