-- Recruitment Module Database Setup
-- This script creates all necessary tables for the Recruitment Management System

-- Table: recruitment_vacancies
-- Stores vacancy advertisements
CREATE TABLE IF NOT EXISTS `recruitment_vacancies` (
  `vacancy_id` int(11) NOT NULL AUTO_INCREMENT,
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
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: recruitment_applicants
-- Stores applicant information with all details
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
-- Stores uploaded documents for applicants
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
-- Stores shortlisted candidates information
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
-- Stores interview scheduling and results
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

-- Sample Data (Optional - for testing)
-- Uncomment the following lines if you want to add sample data

-- INSERT INTO `recruitment_vacancies` (`designation`, `subjects`, `no_of_posts`, `status`, `description`, `school_id`, `created_at`) VALUES
-- ('Mathematics Teacher', 'Mathematics, Algebra, Calculus', 2, 'Active', 'We are looking for experienced Mathematics teachers with strong subject knowledge.', 1, NOW()),
-- ('Science Teacher', 'Physics, Chemistry, Biology', 1, 'Active', 'Required: MSc in Science with minimum 3 years teaching experience.', 1, NOW()),
-- ('English Teacher', 'English Language, Literature', 1, 'Active', 'Looking for qualified English teacher with excellent communication skills.', 1, NOW());

-- Grant necessary permissions (if needed)
-- GRANT SELECT, INSERT, UPDATE, DELETE ON recruitment_vacancies TO 'your_user'@'localhost';
-- GRANT SELECT, INSERT, UPDATE, DELETE ON recruitment_applicants TO 'your_user'@'localhost';
-- GRANT SELECT, INSERT, UPDATE, DELETE ON recruitment_documents TO 'your_user'@'localhost';
-- GRANT SELECT, INSERT, UPDATE, DELETE ON recruitment_shortlisted TO 'your_user'@'localhost';
-- GRANT SELECT, INSERT, UPDATE, DELETE ON recruitment_interviews TO 'your_user'@'localhost';

-- End of Recruitment Module Setup

