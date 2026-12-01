-- ===================================================================
-- CRM SETUP VERIFICATION SCRIPT
-- ===================================================================
-- Run this script to verify that CRM is properly set up
-- ===================================================================

USE online_quran_academy;

-- Check if CRM module exists
SELECT 
    CASE 
        WHEN COUNT(*) > 0 THEN '✓ CRM Module exists'
        ELSE '✗ CRM Module NOT found - Run crm_complete_setup.sql'
    END AS 'Module Status',
    COUNT(*) AS 'Count'
FROM modules 
WHERE id = 123;

-- Check if CRM features exist
SELECT 
    CASE 
        WHEN COUNT(*) >= 12 THEN CONCAT('✓ CRM Features exist (', COUNT(*), ' features)')
        ELSE CONCAT('✗ CRM Features incomplete (', COUNT(*), ' found, expected 12) - Run crm_complete_setup.sql')
    END AS 'Features Status',
    COUNT(*) AS 'Feature Count'
FROM modules_features 
WHERE module_id = 123;

-- List all CRM features
SELECT 
    id,
    name,
    link,
    is_active,
    CASE 
        WHEN is_active = 1 THEN 'Active'
        ELSE 'Inactive'
    END AS 'Status'
FROM modules_features 
WHERE module_id = 123
ORDER BY order_by;

-- Check if permissions are set up
SELECT 
    CASE 
        WHEN COUNT(*) > 0 THEN CONCAT('✓ Permissions exist (', COUNT(*), ' permission records)')
        ELSE '✗ Permissions NOT found - Run crm_complete_setup.sql or configure in System Settings'
    END AS 'Permissions Status',
    COUNT(*) AS 'Permission Count'
FROM permissions 
WHERE module_id = 123;

-- Check permissions by role
SELECT 
    r.name AS 'Role Name',
    COUNT(DISTINCT p.feature_id) AS 'Features with Permissions',
    SUM(CASE WHEN p.can_view = 1 THEN 1 ELSE 0 END) AS 'Can View',
    SUM(CASE WHEN p.can_add = 1 THEN 1 ELSE 0 END) AS 'Can Add',
    SUM(CASE WHEN p.can_edit = 1 THEN 1 ELSE 0 END) AS 'Can Edit',
    SUM(CASE WHEN p.can_delete = 1 THEN 1 ELSE 0 END) AS 'Can Delete'
FROM permissions p
LEFT JOIN roles r ON p.role_id = r.id
WHERE p.module_id = 123
GROUP BY r.id, r.name
ORDER BY r.id;

-- Check if CRM tables exist
SELECT 
    CASE 
        WHEN COUNT(*) >= 10 THEN CONCAT('✓ CRM Tables exist (', COUNT(*), ' tables)')
        ELSE CONCAT('✗ CRM Tables incomplete (', COUNT(*), ' found, expected 10+) - Run crm_database_schema.sql')
    END AS 'Tables Status',
    COUNT(*) AS 'Table Count'
FROM information_schema.tables 
WHERE table_schema = DATABASE() 
AND table_name LIKE 'crm_%';

-- List all CRM tables
SELECT 
    table_name AS 'Table Name',
    table_rows AS 'Row Count',
    ROUND(((data_length + index_length) / 1024 / 1024), 2) AS 'Size (MB)'
FROM information_schema.tables 
WHERE table_schema = DATABASE() 
AND table_name LIKE 'crm_%'
ORDER BY table_name;

-- Summary
SELECT 
    '=== CRM SETUP SUMMARY ===' AS 'Summary',
    '' AS 'Details';

SELECT 
    'Module' AS 'Component',
    CASE WHEN (SELECT COUNT(*) FROM modules WHERE id = 123) > 0 THEN 'OK' ELSE 'MISSING' END AS 'Status'
UNION ALL
SELECT 
    'Features',
    CASE WHEN (SELECT COUNT(*) FROM modules_features WHERE module_id = 123) >= 12 THEN 'OK' ELSE 'INCOMPLETE' END
UNION ALL
SELECT 
    'Permissions',
    CASE WHEN (SELECT COUNT(*) FROM permissions WHERE module_id = 123) > 0 THEN 'OK' ELSE 'MISSING' END
UNION ALL
SELECT 
    'Tables',
    CASE WHEN (SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name LIKE 'crm_%') >= 10 THEN 'OK' ELSE 'INCOMPLETE' END;

