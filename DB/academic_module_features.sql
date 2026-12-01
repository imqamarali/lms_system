-- ===================================================================
-- ACADEMIC MODULE FEATURES SETUP
-- ===================================================================
-- This script adds comprehensive module features for Academic System (module_id = 7)
-- Following the same pattern as CRM System (module_id = 123)
-- 
-- Usage:
-- mysql -u root online_quran_academy < academic_module_features.sql
-- ===================================================================

USE online_quran_academy;

-- Add Academic Module Features
-- Note: Starting from id 1181 to match the database and AcademicController.php constants

INSERT INTO `modules_features` (`id`, `module_id`, `icon`, `name`, `description`, `link`, `order_by`, `created_at`, `school_id`, `is_active`) VALUES
-- Dashboard
(1181, 7, 'fa fa-dashboard', 'Academic Dashboard', 'View academic overview and statistics', 'academic/dashboard', 1, NOW(), NULL, 1),

-- Subjects Management
(1182, 7, 'fa fa-book', 'Subjects', 'Manage subjects and curriculum', 'academic/subjects', 2, NOW(), NULL, 1),

-- Classes Management
(1183, 7, 'fa fa-building', 'Classes', 'Manage classes and grades', 'academic/classes', 3, NOW(), NULL, 1),

-- Sections Management
(1184, 7, 'fa fa-th', 'Sections', 'Manage class sections', 'academic/sections', 4, NOW(), NULL, 1),

-- Timetable Management
(1185, 7, 'fa fa-calendar', 'Timetable', 'Manage class timetables', 'academic/timetable', 5, NOW(), NULL, 1),

-- Assign Class Teacher
(1186, 7, 'fa fa-user-plus', 'Assign Class Teacher', 'Assign teachers to classes', 'academic/assignclassteacher', 6, NOW(), NULL, 1),

-- Teachers Timetable
(1187, 7, 'fa fa-clock-o', 'Teacher Timetable', 'View and manage teacher schedules', 'academic/teachertimetable', 7, NOW(), NULL, 1),

-- Subject Groups
(1188, 7, 'fa fa-object-group', 'Subject Groups', 'Manage subject groupings', 'academic/subjectgroup', 8, NOW(), NULL, 1),

-- Promote Students
(1189, 7, 'fa fa-level-up', 'Promote Students', 'Promote students to next class', 'academic/promotestudents', 9, NOW(), NULL, 1),

-- Academic Reports
(1190, 7, 'fa fa-bar-chart', 'Academic Reports', 'View academic performance reports', 'academic/reports', 10, NOW(), NULL, 1);

-- ===================================================================
-- Now create permissions for all existing roles
-- ===================================================================

-- Get all role IDs and create permissions
-- First, let's create permissions for the admin role (id = 1) with full access

INSERT INTO `permissions` (`role_id`, `module_id`, `feature_id`, `can_add`, `can_view`, `can_edit`, `can_delete`, `school_id`)
SELECT 
    1 as role_id,
    7 as module_id,
    mf.id as feature_id,
    1 as can_add,
    1 as can_view,
    1 as can_edit,
    1 as can_delete,
    1 as school_id
FROM modules_features mf
WHERE mf.module_id = 7
AND NOT EXISTS (
    SELECT 1 FROM permissions p 
    WHERE p.module_id = 7 
    AND p.feature_id = mf.id 
    AND p.role_id = 1
);

-- Create permissions for other roles with view-only access
-- You can adjust these permissions later through the admin panel
INSERT INTO `permissions` (`role_id`, `module_id`, `feature_id`, `can_add`, `can_view`, `can_edit`, `can_delete`, `school_id`)
SELECT 
    r.id as role_id,
    7 as module_id,
    mf.id as feature_id,
    0 as can_add,
    0 as can_view,
    0 as can_edit,
    0 as can_delete,
    1 as school_id
FROM roles r
CROSS JOIN modules_features mf
WHERE mf.module_id = 7
AND r.id != 1
AND NOT EXISTS (
    SELECT 1 FROM permissions p 
    WHERE p.module_id = 7 
    AND p.feature_id = mf.id 
    AND p.role_id = r.id
);

-- ===================================================================
-- Verification Queries
-- ===================================================================
SELECT '========================================' AS '';
SELECT 'VERIFICATION RESULTS' AS '';
SELECT '========================================' AS '';

SELECT 'Academic Module Features:' AS '';
SELECT 
    mf.id, 
    mf.name, 
    mf.description, 
    mf.link,
    mf.order_by,
    mf.is_active
FROM modules_features mf
WHERE mf.module_id = 7
ORDER BY mf.order_by;

SELECT '' AS '';
SELECT 'Total Academic Features:' AS '';
SELECT COUNT(*) AS Total FROM modules_features WHERE module_id = 7;

SELECT '' AS '';
SELECT 'Permissions Created:' AS '';
SELECT 
    r.name as role_name,
    COUNT(p.id) as permissions_count
FROM roles r
LEFT JOIN permissions p ON p.role_id = r.id AND p.module_id = 7
GROUP BY r.id, r.name
ORDER BY r.id;

SELECT '' AS '';
SELECT 'Admin Role Permissions (Full Details):' AS '';
SELECT 
    mf.name as feature_name,
    p.can_add,
    p.can_view,
    p.can_edit,
    p.can_delete
FROM permissions p
JOIN modules_features mf ON mf.id = p.feature_id
WHERE p.module_id = 7 AND p.role_id = 1
ORDER BY mf.order_by;

-- ===================================================================
-- Success message
-- ===================================================================
SELECT '========================================' AS '';
SELECT 'Academic Module Features successfully added!' AS Status;
SELECT 'Please refresh your admin panel to see the changes.' AS Note;
SELECT '========================================' AS '';

