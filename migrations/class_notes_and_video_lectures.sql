-- =====================================================
-- Class Notes and Video Lectures Tables
-- =====================================================
-- Purpose: Store class notes files and video lectures for classes/sections
-- Date: 2025-11-05
-- =====================================================

-- Table: class_notes
-- Stores uploaded class notes files (PDF, DOC, PPT, images, etc.)
CREATE TABLE IF NOT EXISTS `class_notes` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `class_id` INT(11) NOT NULL COMMENT 'Reference to classes table',
    `section_id` INT(11) DEFAULT NULL COMMENT 'Optional section reference - NULL means for all sections',
    `title` VARCHAR(255) NOT NULL COMMENT 'Title/name of the note',
    `description` TEXT DEFAULT NULL COMMENT 'Optional description of the note',
    `file_name` VARCHAR(255) NOT NULL COMMENT 'Original filename',
    `file_path` VARCHAR(500) NOT NULL COMMENT 'Path to uploaded file',
    `file_size` INT(11) DEFAULT NULL COMMENT 'File size in bytes',
    `file_type` VARCHAR(50) DEFAULT NULL COMMENT 'File extension (pdf, doc, etc.)',
    `uploaded_by_id` INT(11) DEFAULT NULL COMMENT 'User ID who uploaded the note',
    `school_id` INT(11) NOT NULL COMMENT 'School reference',
    `session_id` INT(11) NOT NULL COMMENT 'Academic session reference',
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP COMMENT 'Upload timestamp',
    PRIMARY KEY (`id`),
    KEY `idx_class` (`class_id`),
    KEY `idx_section` (`section_id`),
    KEY `idx_school_session` (`school_id`, `session_id`),
    KEY `idx_uploaded_by` (`uploaded_by_id`),
    KEY `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Stores class notes and study materials uploaded by teachers';

-- Table: video_lectures
-- Stores video lectures (YouTube links, external links, or uploaded videos)
CREATE TABLE IF NOT EXISTS `video_lectures` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `class_id` INT(11) NOT NULL COMMENT 'Reference to classes table',
    `section_id` INT(11) DEFAULT NULL COMMENT 'Optional section reference - NULL means for all sections',
    `title` VARCHAR(255) NOT NULL COMMENT 'Video title',
    `description` TEXT DEFAULT NULL COMMENT 'Optional video description',
    `video_type` ENUM('youtube', 'external', 'upload') DEFAULT 'youtube' COMMENT 'Type of video source',
    `video_url` VARCHAR(500) NOT NULL COMMENT 'YouTube URL, external link, or path to uploaded video',
    `thumbnail_url` VARCHAR(500) DEFAULT NULL COMMENT 'Optional thumbnail image URL',
    `uploaded_by_id` INT(11) DEFAULT NULL COMMENT 'User ID who added the video',
    `school_id` INT(11) NOT NULL COMMENT 'School reference',
    `session_id` INT(11) NOT NULL COMMENT 'Academic session reference',
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP COMMENT 'Upload timestamp',
    PRIMARY KEY (`id`),
    KEY `idx_class` (`class_id`),
    KEY `idx_section` (`section_id`),
    KEY `idx_school_session` (`school_id`, `session_id`),
    KEY `idx_uploaded_by` (`uploaded_by_id`),
    KEY `idx_video_type` (`video_type`),
    KEY `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Stores video lectures for classes - YouTube links, external links, or uploaded videos';

-- =====================================================
-- Sample Data (Optional)
-- =====================================================
-- Uncomment to insert sample data for testing

-- INSERT INTO class_notes (class_id, section_id, title, description, file_name, file_path, file_size, file_type, uploaded_by_id, school_id, session_id)
-- VALUES 
-- (1, NULL, 'Mathematics Chapter 1 Notes', 'Introduction to Algebra', 'chapter1.pdf', '/class_notes/note_1_1234567890.pdf', 524288, 'pdf', 1, 1, 1),
-- (1, 1, 'Physics Lab Manual', 'Complete lab experiments guide', 'physics_lab.pdf', '/class_notes/note_1_1234567891.pdf', 1048576, 'pdf', 1, 1, 1);

-- INSERT INTO video_lectures (class_id, section_id, title, description, video_type, video_url, uploaded_by_id, school_id, session_id)
-- VALUES 
-- (1, NULL, 'Introduction to Calculus', 'Basic concepts and differentiation', 'youtube', 'https://www.youtube.com/watch?v=WUvTyaaNkzM', 1, 1, 1),
-- (1, 1, 'Physics - Newton Laws', 'Explanation of Newton three laws of motion', 'youtube', 'https://www.youtube.com/watch?v=kKKM8Y-u7ds', 1, 1, 1);

-- =====================================================
-- Notes:
-- =====================================================
-- 1. Both tables support section_id = NULL which means the resource is for the entire class
-- 2. File uploads go to /web/class_notes/ and /web/video_lectures/ directories
-- 3. The tables are automatically created by the controller if they don't exist
-- 4. File size is stored in bytes for class_notes
-- 5. Video lectures support three types: youtube, external, and upload
-- 6. All records are scoped by school_id and session_id for multi-tenancy

