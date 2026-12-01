-- CRM Record Permissions Table
-- This table controls record-level access for CRM modules based on roles
-- Permission levels: none, own (only assigned), team (team members), all (everyone in school)

CREATE TABLE IF NOT EXISTS `crm_record_permissions` (
    `permission_id` INT(11) AUTO_INCREMENT PRIMARY KEY,
    `role_id` INT(11) NOT NULL,
    `record_type` VARCHAR(50) NOT NULL COMMENT 'leads, contacts, accounts, opportunities, activities, cases, campaigns, emails, documents',
    `permission_level` ENUM('none', 'own', 'team', 'all') DEFAULT 'own' COMMENT 'none=no access, own=only assigned, team=team records, all=all records',
    `school_id` INT(11) DEFAULT NULL,
    `created_by` INT(11) DEFAULT NULL,
    `updated_by` INT(11) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `unique_role_record` (`role_id`, `record_type`, `school_id`),
    INDEX `idx_role_id` (`role_id`),
    INDEX `idx_record_type` (`record_type`),
    INDEX `idx_school_id` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='CRM Record-Level Permissions';

-- Insert default permissions for all roles (own = only assigned records by default)
-- This ensures backward compatibility with existing system
INSERT IGNORE INTO `crm_record_permissions` (`role_id`, `record_type`, `permission_level`, `school_id`) 
SELECT 
    r.id as role_id,
    rt.record_type,
    CASE 
        WHEN r.id = 1 THEN 'all'  -- SuperAdmin sees all
        ELSE 'own'  -- Others see only their assigned records
    END as permission_level,
    NULL as school_id
FROM 
    (SELECT id FROM role WHERE id > 0) r
CROSS JOIN 
    (
        SELECT 'leads' as record_type UNION ALL
        SELECT 'contacts' UNION ALL
        SELECT 'accounts' UNION ALL
        SELECT 'opportunities' UNION ALL
        SELECT 'activities' UNION ALL
        SELECT 'cases' UNION ALL
        SELECT 'campaigns' UNION ALL
        SELECT 'emails' UNION ALL
        SELECT 'documents'
    ) rt;

