-- Dashboard Permissions Table
-- This table controls which dashboard statistics/widgets each role can view
-- Permission levels: hidden (0), visible (1)

CREATE TABLE IF NOT EXISTS `dashboard_permissions` (
    `permission_id` INT(11) AUTO_INCREMENT PRIMARY KEY,
    `role_id` INT(11) NOT NULL,
    `stat_type` VARCHAR(50) NOT NULL COMMENT 'students, teachers, classes, exams, fees_today, fees_month, outstanding, meetings, tickets, subjects, documents, attendance, recent_students, upcoming_exams, meetings_list, tickets_list, reports',
    `is_visible` TINYINT(1) DEFAULT 1 COMMENT '0=hidden, 1=visible',
    `school_id` INT(11) DEFAULT NULL,
    `created_by` INT(11) DEFAULT NULL,
    `updated_by` INT(11) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `unique_role_stat` (`role_id`, `stat_type`, `school_id`),
    INDEX `idx_role_id` (`role_id`),
    INDEX `idx_school_id` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Dashboard visibility permissions for roles';

-- Default permissions: All visible for all roles
-- SuperAdmin (role_id = 1) sees everything by default
-- Other roles can be customized
INSERT IGNORE INTO `dashboard_permissions` (`role_id`, `stat_type`, `is_visible`, `school_id`) VALUES
-- Role 1 (SuperAdmin) - All visible
(1, 'students', 1, NULL),
(1, 'teachers', 1, NULL),
(1, 'classes', 1, NULL),
(1, 'exams', 1, NULL),
(1, 'fees_today', 1, NULL),
(1, 'fees_month', 1, NULL),
(1, 'outstanding', 1, NULL),
(1, 'meetings', 1, NULL),
(1, 'tickets', 1, NULL),
(1, 'subjects', 1, NULL),
(1, 'documents', 1, NULL),
(1, 'attendance', 1, NULL),
(1, 'recent_students', 1, NULL),
(1, 'upcoming_exams', 1, NULL),
(1, 'meetings_list', 1, NULL),
(1, 'tickets_list', 1, NULL),
(1, 'reports', 1, NULL);

