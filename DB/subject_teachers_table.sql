-- =====================================================
-- Subject Teachers Assignment Table
-- =====================================================
-- This table stores the relationship between subjects and teachers
-- allowing multiple teachers to be assigned to a subject
-- =====================================================

CREATE TABLE IF NOT EXISTS `subject_teachers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `subject_id` int(11) NOT NULL COMMENT 'Foreign key to subjects table',
  `teacher_id` int(11) NOT NULL COMMENT 'Foreign key to system_users table (role_id=3)',
  `school_id` int(11) NOT NULL COMMENT 'Foreign key to schools table',
  `assigned_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'When the teacher was assigned',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_subject_id` (`subject_id`),
  KEY `idx_teacher_id` (`teacher_id`),
  KEY `idx_school_id` (`school_id`),
  UNIQUE KEY `unique_subject_teacher_school` (`subject_id`, `teacher_id`, `school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Stores subject-teacher assignments';

-- =====================================================
-- Sample Data (Optional - for testing)
-- =====================================================
-- INSERT INTO `subject_teachers` (`subject_id`, `teacher_id`, `school_id`) VALUES
-- (1, 5, 1),  -- Math assigned to Teacher ID 5
-- (1, 6, 1),  -- Math also assigned to Teacher ID 6
-- (2, 5, 1);  -- Science assigned to Teacher ID 5

-- =====================================================
-- Usage Instructions
-- =====================================================
-- 1. Run this SQL in your phpMyAdmin or MySQL client
-- 2. The table will be created with proper indexes
-- 3. The unique constraint ensures no duplicate assignments
-- 4. Multiple teachers can be assigned to the same subject
-- 5. One teacher can be assigned to multiple subjects
-- =====================================================

