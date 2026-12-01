-- Migration: Add Online Payments Module Permissions
-- Date: 2025-11-01
-- Description: Creates module and feature permissions for Online Payments (Module ID: 124)

-- Insert or Update Online Payments Module
INSERT INTO `modules` (`id`, `name`, `icon`, `link`, `sort`, `is_active`, `created_at`) 
VALUES (124, 'Online Payments', 'fa-credit-card', 'onlinepayments/admindashboard', 124, 1, NOW())
ON DUPLICATE KEY UPDATE 
    `name` = 'Online Payments',
    `icon` = 'fa-credit-card',
    `link` = 'onlinepayments/admindashboard';

-- Insert Features for Online Payments Module
INSERT INTO `features` (`module_id`, `name`, `link`, `icon`, `classs`, `sort`, `is_active`) VALUES
(124, 'Payment Dashboard', 'onlinepayments/dashboard', 'fa-dashboard', 'btn btn-sm btn-primary', 1, 1),
(124, 'Initiate Payment', 'onlinepayments/initiate', 'fa-plus-circle', 'btn btn-sm btn-success', 2, 1),
(124, 'Approve Payments', 'onlinepayments/approvepayment', 'fa-check-circle', 'btn btn-sm btn-success', 3, 1),
(124, 'Reject Payments', 'onlinepayments/rejectpayment', 'fa-times-circle', 'btn btn-sm btn-danger', 4, 1),
(124, 'Admin Dashboard', 'onlinepayments/admindashboard', 'fa-tachometer', 'btn btn-sm btn-info', 5, 1),
(124, 'Pending Approvals', 'onlinepayments/pendingapprovals', 'fa-clock-o', 'btn btn-sm btn-warning', 6, 1),
(124, 'Gateway Settings', 'onlinepayments/settings', 'fa-cogs', 'btn btn-sm btn-primary', 7, 1)
ON DUPLICATE KEY UPDATE 
    `name` = VALUES(`name`),
    `link` = VALUES(`link`),
    `icon` = VALUES(`icon`),
    `is_active` = VALUES(`is_active`);

-- Get all role IDs
-- For SuperAdmin (role_id = 1): Full access to all features
INSERT INTO `permissions` (`module_id`, `feature_id`, `role_id`, `can_view`, `can_add`, `can_edit`, `can_delete`, `is_active`, `created_at`)
SELECT 124, f.id, 1, 1, 1, 1, 1, 1, NOW()
FROM `features` f
WHERE f.module_id = 124
ON DUPLICATE KEY UPDATE 
    `can_view` = 1,
    `can_add` = 1,
    `can_edit` = 1,
    `can_delete` = 1,
    `is_active` = 1;

-- For Accountant/Finance role (role_id = 2 or adjust based on your system): Full access except delete
INSERT INTO `permissions` (`module_id`, `feature_id`, `role_id`, `can_view`, `can_add`, `can_edit`, `can_delete`, `is_active`, `created_at`)
SELECT 124, f.id, 2, 1, 1, 1, 0, 1, NOW()
FROM `features` f
WHERE f.module_id = 124
ON DUPLICATE KEY UPDATE 
    `can_view` = 1,
    `can_add` = 1,
    `can_edit` = 1,
    `can_delete` = 0,
    `is_active` = 1;

-- For Teacher role (role_id = 3): View only
INSERT INTO `permissions` (`module_id`, `feature_id`, `role_id`, `can_view`, `can_add`, `can_edit`, `can_delete`, `is_active`, `created_at`)
SELECT 124, f.id, 3, 1, 0, 0, 0, 1, NOW()
FROM `features` f
WHERE f.module_id = 124
ON DUPLICATE KEY UPDATE 
    `can_view` = 1,
    `can_add` = 0,
    `can_edit` = 0,
    `can_delete` = 0,
    `is_active` = 1;

-- For Student role (role_id = 4): View dashboard and initiate payment only
INSERT INTO `permissions` (`module_id`, `feature_id`, `role_id`, `can_view`, `can_add`, `can_edit`, `can_delete`, `is_active`, `created_at`)
SELECT 124, f.id, 4, 
    CASE WHEN f.id IN (1, 2) THEN 1 ELSE 0 END, -- View dashboard and initiate
    CASE WHEN f.id = 2 THEN 1 ELSE 0 END, -- Can initiate payment
    0, -- No edit
    0, -- No delete
    1, NOW()
FROM `features` f
WHERE f.module_id = 124
ON DUPLICATE KEY UPDATE 
    `can_view` = VALUES(`can_view`),
    `can_add` = VALUES(`can_add`),
    `can_edit` = 0,
    `can_delete` = 0,
    `is_active` = 1;

-- For Parent role (role_id = 5 if exists): View dashboard and initiate payment only
INSERT INTO `permissions` (`module_id`, `feature_id`, `role_id`, `can_view`, `can_add`, `can_edit`, `can_delete`, `is_active`, `created_at`)
SELECT 124, f.id, 5, 
    CASE WHEN f.id IN (1, 2) THEN 1 ELSE 0 END, -- View dashboard and initiate
    CASE WHEN f.id = 2 THEN 1 ELSE 0 END, -- Can initiate payment
    0, -- No edit
    0, -- No delete
    1, NOW()
FROM `features` f
WHERE f.module_id = 124
AND EXISTS (SELECT 1 FROM roles WHERE id = 5)
ON DUPLICATE KEY UPDATE 
    `can_view` = VALUES(`can_view`),
    `can_add` = VALUES(`can_add`),
    `can_edit` = 0,
    `can_delete` = 0,
    `is_active` = 1;

-- Summary of permissions setup:
-- Feature ID 1 (Dashboard): All roles can view (students see their own)
-- Feature ID 2 (Initiate): Students, Parents, Staff, Admin can initiate
-- Feature ID 3 (Approve): Only Admin and Accountant can approve
-- Feature ID 4 (Reject): Only Admin can reject
-- Feature ID 5 (Admin Dashboard): Only Admin can view comprehensive dashboard
-- Feature ID 6 (Pending Approvals): Admin and Accountant can view
-- Feature ID 7 (Gateway Settings): Only Admin can configure

