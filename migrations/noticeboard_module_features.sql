-- =============================================
-- Noticeboard Module & Features Setup
-- Description: Adds noticeboard module and features for permission system
-- Date: 2025-12-03
-- =============================================

-- Insert Noticeboard Module
INSERT INTO `modules` (`id`, `name`, `description`, `icon`, `is_active`, `created_at`) 
VALUES (13, 'Noticeboard', 'Manage school announcements and notices', 'fa-bullhorn', 1, NOW())
ON DUPLICATE KEY UPDATE 
    name = VALUES(name),
    description = VALUES(description),
    icon = VALUES(icon),
    is_active = VALUES(is_active);

-- Insert Noticeboard Features
INSERT INTO `modules_features` (`id`, `module_id`, `name`, `route`, `icon`, `sort_order`, `is_active`, `created_at`) VALUES
(1301, 13, 'Noticeboard Dashboard', 'noticeboard/dashboard', 'fa-dashboard', 1, 1, NOW()),
(1302, 13, 'View Notices', 'noticeboard/index', 'fa-list', 2, 1, NOW()),
(1303, 13, 'Create Notice', 'noticeboard/create', 'fa-plus', 3, 1, NOW()),
(1304, 13, 'Edit Notice', 'noticeboard/edit', 'fa-edit', 4, 1, NOW()),
(1305, 13, 'Delete Notice', 'noticeboard/delete', 'fa-trash', 5, 1, NOW()),
(1306, 13, 'Manage All Notices', 'noticeboard/manage', 'fa-cog', 6, 1, NOW())
ON DUPLICATE KEY UPDATE 
    name = VALUES(name),
    route = VALUES(route),
    icon = VALUES(icon),
    sort_order = VALUES(sort_order),
    is_active = VALUES(is_active);

-- Assign full permissions to Super Admin (role_id = 1) and Admin (role_id = 2)
INSERT INTO `role_permissions` (`role_id`, `module_id`, `feature_id`, `can_view`, `can_add`, `can_edit`, `can_delete`, `created_at`)
SELECT 1, 13, id, 1, 1, 1, 1, NOW() FROM `modules_features` WHERE module_id = 13
ON DUPLICATE KEY UPDATE can_view = 1, can_add = 1, can_edit = 1, can_delete = 1;

INSERT INTO `role_permissions` (`role_id`, `module_id`, `feature_id`, `can_view`, `can_add`, `can_edit`, `can_delete`, `created_at`)
SELECT 2, 13, id, 1, 1, 1, 1, NOW() FROM `modules_features` WHERE module_id = 13
ON DUPLICATE KEY UPDATE can_view = 1, can_add = 1, can_edit = 1, can_delete = 1;

-- Assign view and create permissions to Teachers (role_id = 3)
INSERT INTO `role_permissions` (`role_id`, `module_id`, `feature_id`, `can_view`, `can_add`, `can_edit`, `can_delete`, `created_at`)
SELECT 3, 13, id, 1, 
    CASE WHEN id = 1303 THEN 1 ELSE 0 END, -- Can create notices
    0, -- Cannot edit others' notices
    0, -- Cannot delete
    NOW() 
FROM `modules_features` WHERE module_id = 13
ON DUPLICATE KEY UPDATE can_view = 1, can_add = VALUES(can_add);

-- Assign view-only permissions to Students (role_id = 4)
INSERT INTO `role_permissions` (`role_id`, `module_id`, `feature_id`, `can_view`, `can_add`, `can_edit`, `can_delete`, `created_at`)
SELECT 4, 13, id, 1, 0, 0, 0, NOW() FROM `modules_features` WHERE module_id = 13
ON DUPLICATE KEY UPDATE can_view = 1, can_add = 0, can_edit = 0, can_delete = 0;

-- Assign view-only permissions to Parents (role_id = 5) if exists
INSERT INTO `role_permissions` (`role_id`, `module_id`, `feature_id`, `can_view`, `can_add`, `can_edit`, `can_delete`, `created_at`)
SELECT 5, 13, id, 1, 0, 0, 0, NOW() FROM `modules_features` WHERE module_id = 13
ON DUPLICATE KEY UPDATE can_view = 1, can_add = 0, can_edit = 0, can_delete = 0;

-- Module and features setup completed successfully

