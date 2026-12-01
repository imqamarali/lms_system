-- ============================================================================
-- QUICK ASSIGN: 20 Students to Class and Section
-- ============================================================================
-- Instructions: 
-- 1. Update @class_id, @section_id, @school_id, @session_id below
-- 2. Run this query
-- 3. Check results with verification query at bottom
-- ============================================================================

-- ⚙️ CONFIGURE THESE VALUES:
SET @class_id = 1;       -- Your class ID
SET @section_id = 1;     -- Your section ID
SET @school_id = 1;      -- Your school ID
SET @session_id = 1;     -- Your session ID

-- ============================================================================
-- MAIN INSERT QUERY (Assigns 20 unique students)
-- ============================================================================

INSERT INTO `class_students` (`student_id`, `class_id`, `section_id`, `school_id`, `session_id`, `assigned_at`)
SELECT 
    s.student_id,
    @class_id,
    @section_id,
    @school_id,
    @session_id,
    NOW()
FROM `students` s
WHERE s.school_id = @school_id
  AND s.session_id = @session_id
  AND s.disable_id IS NULL
  AND s.student_id NOT IN (
      SELECT cs.student_id 
      FROM `class_students` cs
      WHERE cs.school_id = @school_id 
        AND cs.session_id = @session_id
  )
ORDER BY s.student_id ASC
LIMIT 20;

-- ============================================================================
-- ✅ VERIFICATION: Check assigned students
-- ============================================================================

SELECT 
    COUNT(*) as total_assigned,
    'Class ' || @class_id || ' - Section ' || @section_id as assignment
FROM `class_students`
WHERE class_id = @class_id
  AND section_id = @section_id
  AND school_id = @school_id
  AND session_id = @session_id;

-- ============================================================================
-- 📋 VIEW DETAILED LIST OF ASSIGNED STUDENTS
-- ============================================================================

SELECT 
    cs.student_id,
    s.admission_no,
    CONCAT(s.first_name, ' ', COALESCE(s.last_name, '')) as student_name,
    s.roll_no,
    cs.class_id,
    cs.section_id,
    cs.assigned_at
FROM `class_students` cs
INNER JOIN `students` s ON cs.student_id = s.student_id
WHERE cs.class_id = @class_id
  AND cs.section_id = @section_id
  AND cs.school_id = @school_id
  AND cs.session_id = @session_id
ORDER BY s.roll_no ASC, s.admission_no ASC;

