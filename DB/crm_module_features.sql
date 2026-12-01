-- ===================================================================
-- CRM MODULE FEATURES SETUP
-- ===================================================================
-- This script adds comprehensive module features for CRM System (module_id = 123)
-- 
-- Usage:
-- mysql -u root online_quran_academy < crm_module_features.sql
-- ===================================================================

USE online_quran_academy;

-- Add CRM Module Features
-- Note: id 1161 (Leads) already exists, so we start from 1162

INSERT INTO `modules_features` (`id`, `module_id`, `icon`, `name`, `description`, `link`, `order_by`, `created_at`, `school_id`, `is_active`) VALUES
-- Contacts Management
(1162, 123, 'fa fa-address-book', 'Contacts', 'Manage customer contacts and profiles', 'crm/contacts', 2, NOW(), 1, 1),

-- Accounts/Companies Management
(1163, 123, 'fa fa-building', 'Accounts', 'Manage customer accounts and organizations', 'crm/accounts', 3, NOW(), 1, 1),

-- Opportunities/Deals
(1164, 123, 'fa fa-handshake-o', 'Opportunities', 'Track sales opportunities and deals', 'crm/opportunities', 4, NOW(), 1, 1),

-- Activities (Tasks, Calls, Meetings)
(1165, 123, 'fa fa-tasks', 'Activities', 'Manage tasks, calls, meetings and events', 'crm/activities', 5, NOW(), 1, 1),

-- Pipeline Management
(1166, 123, 'fa fa-filter', 'Sales Pipeline', 'View and manage sales pipeline stages', 'crm/pipeline', 6, NOW(), 1, 1),

-- Cases/Support Tickets
(1167, 123, 'fa fa-ticket', 'Cases', 'Manage customer support cases and tickets', 'crm/cases', 7, NOW(), 1, 1),

-- Reports & Analytics
(1168, 123, 'fa fa-bar-chart', 'CRM Reports', 'View CRM analytics and reports', 'crm/reports', 8, NOW(), 1, 1),

-- Sales Forecasting
(1169, 123, 'fa fa-line-chart', 'Sales Forecast', 'Forecast and analyze sales trends', 'crm/forecast', 9, NOW(), 1, 1),

-- Email Management
(1170, 123, 'fa fa-envelope-o', 'Email Integration', 'Manage email communications with customers', 'crm/emails', 10, NOW(), 1, 1),

-- Campaigns
(1171, 123, 'fa fa-bullhorn', 'Marketing Campaigns', 'Create and manage marketing campaigns', 'crm/campaigns', 11, NOW(), 1, 1),

-- Documents
(1172, 123, 'fa fa-file-text-o', 'Documents', 'Manage CRM documents and files', 'crm/documents', 12, NOW(), 1, 1),

-- Dashboard
(1173, 123, 'fa fa-dashboard', 'CRM Dashboard', 'CRM overview and key metrics', 'crm/dashboard', 1, NOW(), 1, 1);

-- ===================================================================
-- Verification Query
-- ===================================================================
-- SELECT 
--     mf.id, 
--     mf.name, 
--     mf.description, 
--     mf.link,
--     mf.order_by
-- FROM modules_features mf
-- WHERE mf.module_id = 123
-- ORDER BY mf.order_by;
-- ===================================================================

-- Success message
SELECT 'CRM Module Features successfully added!' AS Status;
SELECT COUNT(*) AS 'Total CRM Features' FROM modules_features WHERE module_id = 123;

