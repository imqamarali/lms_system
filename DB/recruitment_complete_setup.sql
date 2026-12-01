-- ============================================================================
-- RECRUITMENT MODULE - COMPLETE DATABASE SETUP
-- ============================================================================
-- This script creates all necessary tables and data for the Recruitment Module
-- Including: modules, module_features, permissions integration
-- ============================================================================

-- ============================================================================
-- STEP 1: CREATE CORE TABLES (IF NOT EXISTS)
-- ============================================================================

-- Create modules table
CREATE TABLE IF NOT EXISTS `modules` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `icon` varchar(100) DEFAULT NULL,
  `description` text,
  `link` varchar(255) DEFAULT NULL,
  `active` tinyint(1) DEFAULT 1,
  `order_by` int(11) DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `school_id` int(11) DEFAULT 1,
  `type` tinyint(1) DEFAULT 1 COMMENT '1=Admin, 2=Student, 3=Teacher',
  PRIMARY KEY (`id`),
  KEY `idx_active` (`active`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_type` (`type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Create modules_features table (submodules)
CREATE TABLE IF NOT EXISTS `modules_features` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `module_id` int(11) NOT NULL,
  `icon` varchar(100) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `description` text,
  `link` varchar(255) DEFAULT NULL,
  `order_by` int(11) DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `school_id` int(11) DEFAULT 1,
  `is_active` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `idx_module_id` (`module_id`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_is_active` (`is_active`),
  CONSTRAINT `fk_features_module` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Create permissions table
CREATE TABLE IF NOT EXISTS `permissions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `module_id` int(11) NOT NULL,
  `feature_id` int(11) DEFAULT NULL,
  `role_id` int(11) NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `can_view` tinyint(1) DEFAULT 0,
  `can_add` tinyint(1) DEFAULT 0,
  `can_edit` tinyint(1) DEFAULT 0,
  `can_delete` tinyint(1) DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `school_id` int(11) DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `idx_module_id` (`module_id`),
  KEY `idx_feature_id` (`feature_id`),
  KEY `idx_role_id` (`role_id`),
  KEY `idx_school_id` (`school_id`),
  CONSTRAINT `fk_permissions_module` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_permissions_feature` FOREIGN KEY (`feature_id`) REFERENCES `modules_features` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================================
-- STEP 2: CREATE RECRUITMENT SPECIFIC TABLES
-- ============================================================================

-- Table: recruitment_vacancies
CREATE TABLE IF NOT EXISTS `recruitment_vacancies` (
  `vacancy_id` int(11) NOT NULL AUTO_INCREMENT,
  `designation_id` int(11) DEFAULT NULL COMMENT 'FK to designations table',
  `designation` varchar(255) NOT NULL,
  `subjects` varchar(500) NOT NULL,
  `no_of_posts` int(11) NOT NULL DEFAULT 1,
  `status` enum('Active','Closed') NOT NULL DEFAULT 'Active',
  `description` text,
  `school_id` int(11) NOT NULL,
  `session_id` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`vacancy_id`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_status` (`status`),
  KEY `idx_designation_id` (`designation_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: recruitment_applicants
CREATE TABLE IF NOT EXISTS `recruitment_applicants` (
  `applicant_id` int(11) NOT NULL AUTO_INCREMENT,
  `vacancy_id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `gender` enum('Male','Female','Other') NOT NULL,
  `dob` date NOT NULL,
  `address` text,
  `qualification` varchar(255) NOT NULL,
  `institution` varchar(255) NOT NULL,
  `passing_year` int(11) NOT NULL,
  `grade` varchar(50) NOT NULL,
  `experience_years` decimal(5,2) DEFAULT 0.00,
  `last_organization` varchar(255) DEFAULT NULL,
  `last_designation` varchar(255) DEFAULT NULL,
  `certifications` text,
  `application_status` enum('Pending','Shortlisted','Selected','Rejected') NOT NULL DEFAULT 'Pending',
  `school_id` int(11) NOT NULL,
  `session_id` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`applicant_id`),
  KEY `idx_vacancy_id` (`vacancy_id`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_email` (`email`),
  KEY `idx_status` (`application_status`),
  CONSTRAINT `fk_applicant_vacancy` FOREIGN KEY (`vacancy_id`) REFERENCES `recruitment_vacancies` (`vacancy_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: recruitment_documents
CREATE TABLE IF NOT EXISTS `recruitment_documents` (
  `document_id` int(11) NOT NULL AUTO_INCREMENT,
  `applicant_id` int(11) NOT NULL,
  `document_type` enum('Resume','Certificate','Other') NOT NULL DEFAULT 'Other',
  `file_name` varchar(255) NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `school_id` int(11) NOT NULL,
  `uploaded_at` datetime DEFAULT NULL,
  PRIMARY KEY (`document_id`),
  KEY `idx_applicant_id` (`applicant_id`),
  KEY `idx_school_id` (`school_id`),
  CONSTRAINT `fk_document_applicant` FOREIGN KEY (`applicant_id`) REFERENCES `recruitment_applicants` (`applicant_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: recruitment_shortlisted
CREATE TABLE IF NOT EXISTS `recruitment_shortlisted` (
  `shortlist_id` int(11) NOT NULL AUTO_INCREMENT,
  `applicant_id` int(11) NOT NULL,
  `remarks` text,
  `school_id` int(11) NOT NULL,
  `session_id` int(11) DEFAULT NULL,
  `shortlisted_by` int(11) DEFAULT NULL,
  `shortlisted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`shortlist_id`),
  KEY `idx_applicant_id` (`applicant_id`),
  KEY `idx_school_id` (`school_id`),
  CONSTRAINT `fk_shortlist_applicant` FOREIGN KEY (`applicant_id`) REFERENCES `recruitment_applicants` (`applicant_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: recruitment_interviews
CREATE TABLE IF NOT EXISTS `recruitment_interviews` (
  `interview_id` int(11) NOT NULL AUTO_INCREMENT,
  `applicant_id` int(11) NOT NULL,
  `interview_date` date NOT NULL,
  `interview_time` time NOT NULL,
  `interview_mode` enum('In-Person','Online','Phone') NOT NULL DEFAULT 'In-Person',
  `location` varchar(500) DEFAULT NULL,
  `panel_members` text,
  `technical_score` decimal(5,2) DEFAULT NULL,
  `communication_score` decimal(5,2) DEFAULT NULL,
  `overall_score` decimal(5,2) DEFAULT NULL,
  `feedback` text,
  `result` enum('Pending','Selected','Rejected') NOT NULL DEFAULT 'Pending',
  `school_id` int(11) NOT NULL,
  `session_id` int(11) DEFAULT NULL,
  `scheduled_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`interview_id`),
  KEY `idx_applicant_id` (`applicant_id`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_interview_date` (`interview_date`),
  KEY `idx_result` (`result`),
  CONSTRAINT `fk_interview_applicant` FOREIGN KEY (`applicant_id`) REFERENCES `recruitment_applicants` (`applicant_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================================
-- STEP 3: INSERT MODULE DATA
-- ============================================================================

-- Insert main Recruitment module
INSERT INTO `modules` (`name`, `icon`, `description`, `link`, `active`, `order_by`, `created_at`, `school_id`, `type`) 
VALUES ('Recruitment', 'fa fa-users', 'Recruitment and Hiring Management System', 'recruitment/vacancies', 1, 25, NOW(), 1, 1);

-- Get the module_id we just created
SET @recruitment_module_id = LAST_INSERT_ID();

-- ============================================================================
-- STEP 4: INSERT MODULE FEATURES (SUBMODULES)
-- ============================================================================

INSERT INTO `modules_features` (`module_id`, `icon`, `name`, `description`, `link`, `order_by`, `created_at`, `school_id`, `is_active`) 
VALUES 
(@recruitment_module_id, 'fa fa-newspaper-o', 'Vacancy Advertisement', 'Manage job vacancy postings and advertisements', 'recruitment/vacancies', 1, NOW(), 1, 1),
(@recruitment_module_id, 'fa fa-file-text', 'Applicants', 'Manage job applicants and their details', 'recruitment/applicants', 2, NOW(), 1, 1),
(@recruitment_module_id, 'fa fa-plus-square', 'Add Applicant', 'Add new job applicant', 'recruitment/addapplicant', 3, NOW(), 1, 1),
(@recruitment_module_id, 'fa fa-check-square-o', 'Shortlisted Candidates', 'View and manage shortlisted candidates', 'recruitment/shortlisted', 4, NOW(), 1, 1),
(@recruitment_module_id, 'fa fa-calendar', 'Interview & Selection', 'Schedule interviews and record selection results', 'recruitment/interviews', 5, NOW(), 1, 1);

-- Get feature IDs
SET @feature_vacancies_id = LAST_INSERT_ID();
SET @feature_applicants_id = @feature_vacancies_id + 1;
SET @feature_add_applicant_id = @feature_vacancies_id + 2;
SET @feature_shortlisted_id = @feature_vacancies_id + 3;
SET @feature_interviews_id = @feature_vacancies_id + 4;

-- ============================================================================
-- STEP 5: INSERT PERMISSIONS FOR ROLE_ID = 1 (Super Admin)
-- ============================================================================

-- Permission for main Recruitment module
INSERT INTO `permissions` (`module_id`, `feature_id`, `role_id`, `is_active`, `can_view`, `can_add`, `can_edit`, `can_delete`, `created_at`, `school_id`)
VALUES (@recruitment_module_id, NULL, 1, 1, 1, 1, 1, 1, NOW(), 1);

-- Permissions for Vacancy Advertisement
INSERT INTO `permissions` (`module_id`, `feature_id`, `role_id`, `is_active`, `can_view`, `can_add`, `can_edit`, `can_delete`, `created_at`, `school_id`)
VALUES (@recruitment_module_id, @feature_vacancies_id, 1, 1, 1, 1, 1, 1, NOW(), 1);

-- Permissions for Applicants
INSERT INTO `permissions` (`module_id`, `feature_id`, `role_id`, `is_active`, `can_view`, `can_add`, `can_edit`, `can_delete`, `created_at`, `school_id`)
VALUES (@recruitment_module_id, @feature_applicants_id, 1, 1, 1, 1, 1, 1, NOW(), 1);

-- Permissions for Add Applicant
INSERT INTO `permissions` (`module_id`, `feature_id`, `role_id`, `is_active`, `can_view`, `can_add`, `can_edit`, `can_delete`, `created_at`, `school_id`)
VALUES (@recruitment_module_id, @feature_add_applicant_id, 1, 1, 1, 1, 1, 1, NOW(), 1);

-- Permissions for Shortlisted Candidates
INSERT INTO `permissions` (`module_id`, `feature_id`, `role_id`, `is_active`, `can_view`, `can_add`, `can_edit`, `can_delete`, `created_at`, `school_id`)
VALUES (@recruitment_module_id, @feature_shortlisted_id, 1, 1, 1, 1, 1, 1, NOW(), 1);

-- Permissions for Interview & Selection
INSERT INTO `permissions` (`module_id`, `feature_id`, `role_id`, `is_active`, `can_view`, `can_add`, `can_edit`, `can_delete`, `created_at`, `school_id`)
VALUES (@recruitment_module_id, @feature_interviews_id, 1, 1, 1, 1, 1, 1, NOW(), 1);

-- ============================================================================
-- STEP 6: INTEGRATION WITH EXISTING TABLES (OPTIONAL SAMPLE DATA)
-- ============================================================================

-- This section demonstrates how to use existing subjects and designations
-- Uncomment and modify as needed for your environment

/*
-- Sample: Create vacancies using existing designations
INSERT INTO `recruitment_vacancies` (`designation_id`, `designation`, `subjects`, `no_of_posts`, `status`, `description`, `school_id`, `created_at`)
SELECT 
    d.designation_id,
    d.designation_name,
    'Mathematics, Physics, Chemistry',
    1,
    'Active',
    CONCAT('We are hiring for ', d.designation_name, ' position'),
    1,
    NOW()
FROM `designations` d
WHERE d.designation_name IN ('Teacher', 'Head Teacher', 'Assistant Teacher')
LIMIT 3;

-- Sample: Link vacancies with actual subjects from subjects table
-- This creates a view that combines vacancy with actual subjects
CREATE OR REPLACE VIEW `recruitment_vacancy_subjects` AS
SELECT 
    rv.vacancy_id,
    rv.designation,
    rv.no_of_posts,
    rv.status,
    GROUP_CONCAT(s.subject_name SEPARATOR ', ') as subject_list
FROM recruitment_vacancies rv
CROSS JOIN subjects s
WHERE s.is_active = 1
GROUP BY rv.vacancy_id;
*/

-- ============================================================================
-- STEP 7: HELPER VIEWS FOR REPORTING
-- ============================================================================

-- View: Active Vacancies with Application Count
CREATE OR REPLACE VIEW `recruitment_active_vacancies_summary` AS
SELECT 
    v.vacancy_id,
    v.designation,
    v.subjects,
    v.no_of_posts,
    v.status,
    COUNT(DISTINCT a.applicant_id) as total_applications,
    COUNT(DISTINCT CASE WHEN a.application_status = 'Pending' THEN a.applicant_id END) as pending_applications,
    COUNT(DISTINCT CASE WHEN a.application_status = 'Shortlisted' THEN a.applicant_id END) as shortlisted_applications,
    COUNT(DISTINCT CASE WHEN a.application_status = 'Selected' THEN a.applicant_id END) as selected_applications,
    v.created_at
FROM recruitment_vacancies v
LEFT JOIN recruitment_applicants a ON v.vacancy_id = a.vacancy_id
WHERE v.status = 'Active'
GROUP BY v.vacancy_id;

-- View: Upcoming Interviews
CREATE OR REPLACE VIEW `recruitment_upcoming_interviews` AS
SELECT 
    i.interview_id,
    i.interview_date,
    i.interview_time,
    i.interview_mode,
    i.location,
    CONCAT(a.first_name, ' ', a.last_name) as applicant_name,
    a.email,
    a.phone,
    v.designation,
    i.result,
    CONCAT(su.first_name, ' ', su.last_name) as scheduled_by_name
FROM recruitment_interviews i
LEFT JOIN recruitment_applicants a ON i.applicant_id = a.applicant_id
LEFT JOIN recruitment_vacancies v ON a.vacancy_id = v.vacancy_id
LEFT JOIN system_users su ON i.scheduled_by = su.id
WHERE i.interview_date >= CURDATE()
AND i.result = 'Pending'
ORDER BY i.interview_date ASC, i.interview_time ASC;

-- ============================================================================
-- STEP 8: SAMPLE TRIGGER FOR AUDIT LOGGING
-- ============================================================================

-- Trigger to auto-update timestamps
DELIMITER $$

CREATE TRIGGER IF NOT EXISTS `recruitment_applicants_before_update`
BEFORE UPDATE ON `recruitment_applicants`
FOR EACH ROW
BEGIN
    SET NEW.updated_at = NOW();
END$$

CREATE TRIGGER IF NOT EXISTS `recruitment_vacancies_before_update`
BEFORE UPDATE ON `recruitment_vacancies`
FOR EACH ROW
BEGIN
    SET NEW.updated_at = NOW();
END$$

CREATE TRIGGER IF NOT EXISTS `recruitment_interviews_before_update`
BEFORE UPDATE ON `recruitment_interviews`
FOR EACH ROW
BEGIN
    SET NEW.updated_at = NOW();
END$$

DELIMITER ;

-- ============================================================================
-- STEP 9: VERIFICATION QUERIES
-- ============================================================================

-- Verify module was created
SELECT 'Recruitment Module Created:' as status, id, name, link FROM modules WHERE name = 'Recruitment';

-- Verify features were created
SELECT 'Recruitment Features Created:' as status, id, name, link FROM modules_features WHERE module_id = @recruitment_module_id;

-- Verify permissions were created for role_id = 1
SELECT 'Permissions for Super Admin:' as status, p.id, m.name as module_name, mf.name as feature_name, 
       p.can_view, p.can_add, p.can_edit, p.can_delete
FROM permissions p
LEFT JOIN modules m ON p.module_id = m.id
LEFT JOIN modules_features mf ON p.feature_id = mf.id
WHERE p.module_id = @recruitment_module_id AND p.role_id = 1;

-- Verify recruitment tables
SHOW TABLES LIKE 'recruitment_%';

-- ============================================================================
-- STEP 10: OPTIONAL - ADDITIONAL PERMISSIONS FOR OTHER ROLES
-- ============================================================================

-- Uncomment to add permissions for other roles

-- Role 2: Admin (limited delete permissions)
/*
INSERT INTO `permissions` (`module_id`, `feature_id`, `role_id`, `is_active`, `can_view`, `can_add`, `can_edit`, `can_delete`, `created_at`, `school_id`)
SELECT @recruitment_module_id, id, 2, 1, 1, 1, 1, 0, NOW(), 1
FROM modules_features 
WHERE module_id = @recruitment_module_id;
*/

-- Role 3: Teacher (view only)
/*
INSERT INTO `permissions` (`module_id`, `feature_id`, `role_id`, `is_active`, `can_view`, `can_add`, `can_edit`, `can_delete`, `created_at`, `school_id`)
SELECT @recruitment_module_id, id, 3, 1, 1, 0, 0, 0, NOW(), 1
FROM modules_features 
WHERE module_id = @recruitment_module_id;
*/

-- ============================================================================
-- CLEANUP COMMANDS (USE WITH CAUTION)
-- ============================================================================
-- Only run these if you need to completely remove the recruitment module

/*
-- Remove all recruitment data
DELETE FROM permissions WHERE module_id = @recruitment_module_id;
DELETE FROM modules_features WHERE module_id = @recruitment_module_id;
DELETE FROM modules WHERE id = @recruitment_module_id;

-- Remove recruitment tables
DROP TABLE IF EXISTS recruitment_interviews;
DROP TABLE IF EXISTS recruitment_shortlisted;
DROP TABLE IF EXISTS recruitment_documents;
DROP TABLE IF EXISTS recruitment_applicants;
DROP TABLE IF EXISTS recruitment_vacancies;

-- Remove views
DROP VIEW IF EXISTS recruitment_active_vacancies_summary;
DROP VIEW IF EXISTS recruitment_upcoming_interviews;

-- Remove triggers
DROP TRIGGER IF EXISTS recruitment_applicants_before_update;
DROP TRIGGER IF EXISTS recruitment_vacancies_before_update;
DROP TRIGGER IF EXISTS recruitment_interviews_before_update;
*/

-- ============================================================================
-- END OF RECRUITMENT MODULE SETUP
-- ============================================================================

SELECT '========================================' as '';
SELECT 'RECRUITMENT MODULE SETUP COMPLETED!' as '';
SELECT '========================================' as '';
SELECT 'Next Steps:' as '';
SELECT '1. Verify the module appears in your admin panel' as '';
SELECT '2. Create upload directory: mkdir -p web/uploads/recruitment' as '';
SELECT '3. Set permissions: chmod 777 web/uploads/recruitment' as '';
SELECT '4. Access the module at: index.php?r=recruitment/vacancies' as '';
SELECT '========================================' as '';

