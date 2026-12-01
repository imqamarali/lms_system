-- ===================================================================
-- RECRUITMENT MODULE - MENU AND PERMISSIONS SETUP
-- ===================================================================
-- This SQL file adds the Recruitment module menu items to the sidebar
-- and sets up proper permissions for the recruitment functionality.
-- 
-- Execute this file AFTER running recruitment_setup.sql
-- ===================================================================

-- Note: Adjust the module_id and parent_id values based on your existing
-- menu structure. The values used here are examples.

-- Step 1: Add Recruitment Module to Main Menu
-- Assuming the next available module_id is 25 (check your permissions table first)
INSERT INTO `permissions` (`module_id`, `parent_id`, `title`, `link`, `icon`, `show`, `position`, `created_at`)
VALUES 
(25, 0, 'Recruitment', '#', 'fa fa-users', 1, 9, NOW());

-- Step 2: Add Recruitment Sub-menu Items
-- Get the ID of the Recruitment module we just created
SET @recruitment_module_id = LAST_INSERT_ID();

-- Vacancy Advertisement
INSERT INTO `permissions` (`module_id`, `parent_id`, `title`, `link`, `icon`, `show`, `position`, `created_at`)
VALUES 
(26, @recruitment_module_id, 'Vacancy Advertisement', 'recruitment/vacancies', 'fa fa-newspaper-o', 1, 1, NOW());

-- Applicants
INSERT INTO `permissions` (`module_id`, `parent_id`, `title`, `link`, `icon`, `show`, `position`, `created_at`)
VALUES 
(27, @recruitment_module_id, 'Applicants', 'recruitment/applicants', 'fa fa-file-text', 1, 2, NOW());

-- Shortlisted Candidates
INSERT INTO `permissions` (`module_id`, `parent_id`, `title`, `link`, `icon`, `show`, `position`, `created_at`)
VALUES 
(28, @recruitment_module_id, 'Shortlisted Candidates', 'recruitment/shortlisted', 'fa fa-check-square-o', 1, 3, NOW());

-- Interview & Selection
INSERT INTO `permissions` (`module_id`, `parent_id`, `title`, `link`, `icon`, `show`, `position`, `created_at`)
VALUES 
(29, @recruitment_module_id, 'Interview & Selection', 'recruitment/interviews', 'fa fa-calendar', 1, 4, NOW());

-- ===================================================================
-- ALTERNATIVE METHOD (if your permissions table structure is different)
-- ===================================================================
-- If the above doesn't work, you may need to manually check your
-- permissions table structure and adjust accordingly.
-- 
-- Common table structures:
-- 1. Check if you have 'permissions' or 'menu_items' table
-- 2. Check column names (might be different)
-- 3. Check if you need to also insert into role_permissions table
-- 
-- Example query to check your structure:
-- SHOW CREATE TABLE permissions;
-- SELECT * FROM permissions LIMIT 5;
-- ===================================================================

-- ===================================================================
-- GRANT PERMISSIONS TO ROLES
-- ===================================================================
-- Grant permissions to specific roles (adjust role_ids as needed)
-- Common role_ids:
-- 1 = Super Admin
-- 2 = Admin
-- 3 = Teacher
-- 4 = Student

-- Grant all recruitment permissions to Super Admin (role_id = 1)
-- If you have a role_permissions table:
/*
INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_add`, `can_edit`, `can_delete`)
SELECT 1 as role_id, module_id, 1, 1, 1, 1
FROM permissions
WHERE module_id BETWEEN 25 AND 29;

-- Grant limited permissions to Admin (role_id = 2)
INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_add`, `can_edit`, `can_delete`)
SELECT 2 as role_id, module_id, 1, 1, 1, 0
FROM permissions
WHERE module_id BETWEEN 25 AND 29;
*/

-- ===================================================================
-- VERIFICATION QUERIES
-- ===================================================================
-- Run these queries to verify the setup:

-- 1. Check if Recruitment module was added
-- SELECT * FROM permissions WHERE title = 'Recruitment';

-- 2. Check all recruitment menu items
-- SELECT * FROM permissions WHERE module_id BETWEEN 25 AND 29 ORDER BY parent_id, position;

-- 3. Check permissions (if applicable)
-- SELECT * FROM role_permissions WHERE module_id BETWEEN 25 AND 29;

-- ===================================================================
-- CLEANUP (if you need to remove the menu items)
-- ===================================================================
-- CAUTION: Only run this if you want to completely remove the recruitment module

-- DELETE FROM permissions WHERE module_id BETWEEN 25 AND 29;
-- DELETE FROM role_permissions WHERE module_id BETWEEN 25 AND 29;

-- ===================================================================
-- END OF MENU SETUP
-- ===================================================================

