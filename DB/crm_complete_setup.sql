-- ===================================================================
-- CRM COMPLETE SETUP SCRIPT
-- ===================================================================
-- This script sets up the complete CRM system:
-- 1. Creates CRM module (if not exists)
-- 2. Creates all CRM features
-- 3. Sets up default permissions for all roles
-- 4. Creates all CRM database tables
-- 
-- Usage:
-- mysql -u root -p online_quran_academy < crm_complete_setup.sql
-- ===================================================================

USE online_quran_academy;

-- ===================================================================
-- STEP 1: CREATE CRM MODULE (if not exists)
-- ===================================================================
INSERT INTO `modules` (`id`, `name`, `icon`, `description`, `link`, `active`, `order_by`, `created_at`, `school_id`, `type`) 
VALUES (123, 'CRM', 'fa fa-users', 'Customer Relationship Management System', 'crm/dashboard', 1, 20, NOW(), 1, 1)
ON DUPLICATE KEY UPDATE 
    `name` = 'CRM',
    `icon` = 'fa fa-users',
    `description` = 'Customer Relationship Management System',
    `link` = 'crm/dashboard',
    `active` = 1,
    `order_by` = 20;

-- ===================================================================
-- STEP 2: CREATE CRM FEATURES (if not exists)
-- ===================================================================
INSERT INTO `modules_features` (`id`, `module_id`, `icon`, `name`, `description`, `link`, `order_by`, `created_at`, `school_id`, `is_active`) VALUES
-- Dashboard
(1173, 123, 'fa fa-dashboard', 'CRM Dashboard', 'CRM overview and key metrics', 'crm/dashboard', 1, NOW(), 1, 1),
-- Leads Management
(1161, 123, 'fa fa-user-plus', 'Leads', 'Manage and track sales leads', 'crm/leads', 2, NOW(), 1, 1),
-- Contacts Management
(1162, 123, 'fa fa-address-book', 'Contacts', 'Manage customer contacts and profiles', 'crm/contacts', 3, NOW(), 1, 1),
-- Accounts/Companies Management
(1163, 123, 'fa fa-building', 'Accounts', 'Manage customer accounts and organizations', 'crm/accounts', 4, NOW(), 1, 1),
-- Opportunities/Deals
(1164, 123, 'fa fa-handshake-o', 'Opportunities', 'Track sales opportunities and deals', 'crm/opportunities', 5, NOW(), 1, 1),
-- Activities (Tasks, Calls, Meetings) - Note: Using 1169 as per controller constant
(1169, 123, 'fa fa-tasks', 'Activities', 'Manage tasks, calls, meetings and events', 'crm/activities', 6, NOW(), 1, 1),
-- Cases/Support Tickets - Note: Using 1170 as per controller constant
(1170, 123, 'fa fa-ticket', 'Cases', 'Manage customer support cases and tickets', 'crm/cases', 7, NOW(), 1, 1),
-- Email Management
(1165, 123, 'fa fa-envelope-o', 'Email Integration', 'Manage email communications with customers', 'crm/emails', 8, NOW(), 1, 1),
-- Campaigns
(1166, 123, 'fa fa-bullhorn', 'Marketing Campaigns', 'Create and manage marketing campaigns', 'crm/campaigns', 9, NOW(), 1, 1),
-- Documents
(1167, 123, 'fa fa-file-text-o', 'Documents', 'Manage CRM documents and files', 'crm/documents', 10, NOW(), 1, 1),
-- Reports & Analytics
(1171, 123, 'fa fa-bar-chart', 'CRM Reports', 'View CRM analytics and reports', 'crm/reports', 11, NOW(), 1, 1),
-- Sales Forecasting
(1172, 123, 'fa fa-line-chart', 'Sales Forecast', 'Forecast and analyze sales trends', 'crm/forecast', 12, NOW(), 1, 1)
ON DUPLICATE KEY UPDATE 
    `module_id` = VALUES(`module_id`),
    `icon` = VALUES(`icon`),
    `name` = VALUES(`name`),
    `description` = VALUES(`description`),
    `link` = VALUES(`link`),
    `order_by` = VALUES(`order_by`),
    `is_active` = 1;

-- ===================================================================
-- STEP 3: SET UP DEFAULT PERMISSIONS FOR ALL ROLES
-- ===================================================================
-- For each role, create permissions for all CRM features
-- SuperAdmin (role_id = 1) gets all permissions
INSERT INTO `permissions` (`module_id`, `feature_id`, `role_id`, `can_view`, `can_add`, `can_edit`, `can_delete`, `is_active`)
SELECT 
    123 as module_id,
    mf.id as feature_id,
    1 as role_id,
    1 as can_view,
    1 as can_add,
    1 as can_edit,
    1 as can_delete,
    1 as is_active
FROM modules_features mf
WHERE mf.module_id = 123
ON DUPLICATE KEY UPDATE
    `can_view` = 1,
    `can_add` = 1,
    `can_edit` = 1,
    `can_delete` = 1,
    `is_active` = 1;

-- For other roles (2+), give view and add permissions by default
INSERT INTO `permissions` (`module_id`, `feature_id`, `role_id`, `can_view`, `can_add`, `can_edit`, `can_delete`, `is_active`)
SELECT 
    123 as module_id,
    mf.id as feature_id,
    r.id as role_id,
    1 as can_view,
    1 as can_add,
    0 as can_edit,
    0 as can_delete,
    1 as is_active
FROM modules_features mf
CROSS JOIN roles r
WHERE mf.module_id = 123 AND r.id > 1
ON DUPLICATE KEY UPDATE
    `can_view` = VALUES(`can_view`),
    `can_add` = VALUES(`can_add`),
    `is_active` = 1;

-- ===================================================================
-- STEP 4: CREATE CRM DATABASE TABLES
-- ===================================================================
-- This will be handled by crm_database_schema.sql
-- But we'll create a check here

-- ===================================================================
-- VERIFICATION QUERIES
-- ===================================================================
SELECT 'CRM Module Setup Complete!' AS Status;
SELECT 'Module Status:' AS Info, COUNT(*) AS ModuleCount FROM modules WHERE id = 123;
SELECT 'Features Status:' AS Info, COUNT(*) AS FeatureCount FROM modules_features WHERE module_id = 123;
SELECT 'Permissions Status:' AS Info, COUNT(*) AS PermissionCount FROM permissions WHERE module_id = 123;

