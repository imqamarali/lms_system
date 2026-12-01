-- ===================================================================
-- CRM SYSTEM DATABASE SCHEMA
-- ===================================================================
-- Complete database structure for CRM Module
-- Created: October 29, 2025
-- ===================================================================

USE online_quran_academy;

-- ===================================================================
-- 1. CRM LEADS TABLE
-- ===================================================================
DROP TABLE IF EXISTS `crm_leads`;
CREATE TABLE `crm_leads` (
  `lead_id` int(11) NOT NULL AUTO_INCREMENT,
  `lead_code` varchar(50) NOT NULL COMMENT 'Unique lead identifier',
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `company_name` varchar(255) DEFAULT NULL,
  `job_title` varchar(100) DEFAULT NULL,
  `lead_source` enum('website','referral','social_media','email_campaign','cold_call','event','advertisement','other') DEFAULT 'website',
  `lead_status` enum('new','contacted','qualified','unqualified','converted','lost') DEFAULT 'new',
  `lead_score` int(11) DEFAULT 0 COMMENT 'Lead scoring 0-100',
  `industry` varchar(100) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `zip_code` varchar(20) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `annual_revenue` decimal(15,2) DEFAULT NULL,
  `employees_count` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `external_source` varchar(100) DEFAULT NULL COMMENT 'Integration source e.g. facebook_lead_ads',
  `external_id` varchar(100) DEFAULT NULL COMMENT 'External lead identifier',
  `external_payload` longtext DEFAULT NULL COMMENT 'Raw payload from external source',
  `assigned_to` int(11) DEFAULT NULL COMMENT 'User ID of assigned sales rep',
  `converted_to_contact_id` int(11) DEFAULT NULL,
  `converted_to_account_id` int(11) DEFAULT NULL,
  `converted_to_opportunity_id` int(11) DEFAULT NULL,
  `converted_date` datetime DEFAULT NULL,
  `school_id` int(11) NOT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`lead_id`),
  UNIQUE KEY `lead_code` (`lead_code`),
  UNIQUE KEY `idx_crm_leads_external_source_id` (`external_source`,`external_id`),
  KEY `idx_lead_status` (`lead_status`),
  KEY `idx_assigned_to` (`assigned_to`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ===================================================================
-- 2. CRM CONTACTS TABLE
-- ===================================================================
DROP TABLE IF EXISTS `crm_contacts`;
CREATE TABLE `crm_contacts` (
  `contact_id` int(11) NOT NULL AUTO_INCREMENT,
  `contact_code` varchar(50) NOT NULL COMMENT 'Unique contact identifier',
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `mobile` varchar(20) DEFAULT NULL,
  `job_title` varchar(100) DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `account_id` int(11) DEFAULT NULL COMMENT 'Related company/account',
  `contact_type` enum('customer','prospect','partner','vendor','other') DEFAULT 'customer',
  `contact_status` enum('active','inactive','lost') DEFAULT 'active',
  `birth_date` date DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `zip_code` varchar(20) DEFAULT NULL,
  `linkedin_url` varchar(255) DEFAULT NULL,
  `twitter_handle` varchar(100) DEFAULT NULL,
  `facebook_url` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `assigned_to` int(11) DEFAULT NULL,
  `lead_source` varchar(100) DEFAULT NULL,
  `school_id` int(11) NOT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`contact_id`),
  UNIQUE KEY `contact_code` (`contact_code`),
  KEY `idx_account_id` (`account_id`),
  KEY `idx_assigned_to` (`assigned_to`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ===================================================================
-- 3. CRM ACCOUNTS TABLE (Companies/Organizations)
-- ===================================================================
DROP TABLE IF EXISTS `crm_accounts`;
CREATE TABLE `crm_accounts` (
  `account_id` int(11) NOT NULL AUTO_INCREMENT,
  `account_code` varchar(50) NOT NULL COMMENT 'Unique account identifier',
  `account_name` varchar(255) NOT NULL,
  `account_type` enum('customer','prospect','partner','competitor','vendor','other') DEFAULT 'customer',
  `account_status` enum('active','inactive','lost') DEFAULT 'active',
  `industry` varchar(100) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `fax` varchar(20) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `annual_revenue` decimal(15,2) DEFAULT NULL,
  `employees_count` int(11) DEFAULT NULL,
  `billing_address` text DEFAULT NULL,
  `billing_city` varchar(100) DEFAULT NULL,
  `billing_state` varchar(100) DEFAULT NULL,
  `billing_country` varchar(100) DEFAULT NULL,
  `billing_zip_code` varchar(20) DEFAULT NULL,
  `shipping_address` text DEFAULT NULL,
  `shipping_city` varchar(100) DEFAULT NULL,
  `shipping_state` varchar(100) DEFAULT NULL,
  `shipping_country` varchar(100) DEFAULT NULL,
  `shipping_zip_code` varchar(20) DEFAULT NULL,
  `parent_account_id` int(11) DEFAULT NULL COMMENT 'Parent company',
  `description` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `assigned_to` int(11) DEFAULT NULL,
  `school_id` int(11) NOT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`account_id`),
  UNIQUE KEY `account_code` (`account_code`),
  KEY `idx_account_type` (`account_type`),
  KEY `idx_assigned_to` (`assigned_to`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_parent_account` (`parent_account_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ===================================================================
-- 4. CRM OPPORTUNITIES TABLE (Deals/Sales Pipeline)
-- ===================================================================
DROP TABLE IF EXISTS `crm_opportunities`;
CREATE TABLE `crm_opportunities` (
  `opportunity_id` int(11) NOT NULL AUTO_INCREMENT,
  `opportunity_code` varchar(50) NOT NULL COMMENT 'Unique opportunity identifier',
  `opportunity_name` varchar(255) NOT NULL,
  `account_id` int(11) DEFAULT NULL,
  `contact_id` int(11) DEFAULT NULL,
  `amount` decimal(15,2) DEFAULT NULL,
  `expected_revenue` decimal(15,2) DEFAULT NULL,
  `stage` enum('prospecting','qualification','proposal','negotiation','closed_won','closed_lost') DEFAULT 'prospecting',
  `probability` int(11) DEFAULT 0 COMMENT 'Win probability 0-100%',
  `expected_close_date` date DEFAULT NULL,
  `actual_close_date` date DEFAULT NULL,
  `lead_source` varchar(100) DEFAULT NULL,
  `next_step` text DEFAULT NULL,
  `opportunity_type` enum('new_business','existing_business','renewal') DEFAULT 'new_business',
  `campaign_id` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `assigned_to` int(11) DEFAULT NULL,
  `loss_reason` text DEFAULT NULL,
  `school_id` int(11) NOT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`opportunity_id`),
  UNIQUE KEY `opportunity_code` (`opportunity_code`),
  KEY `idx_stage` (`stage`),
  KEY `idx_account_id` (`account_id`),
  KEY `idx_assigned_to` (`assigned_to`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_expected_close_date` (`expected_close_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ===================================================================
-- 5. CRM ACTIVITIES TABLE (Tasks, Calls, Meetings, Emails)
-- ===================================================================
DROP TABLE IF EXISTS `crm_activities`;
CREATE TABLE `crm_activities` (
  `activity_id` int(11) NOT NULL AUTO_INCREMENT,
  `activity_type` enum('task','call','meeting','email','note') NOT NULL,
  `subject` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('not_started','in_progress','completed','deferred','waiting') DEFAULT 'not_started',
  `priority` enum('low','normal','high','urgent') DEFAULT 'normal',
  `due_date` datetime DEFAULT NULL,
  `completed_date` datetime DEFAULT NULL,
  `duration` int(11) DEFAULT NULL COMMENT 'Duration in minutes',
  `location` varchar(255) DEFAULT NULL,
  `related_to_type` enum('lead','contact','account','opportunity','case') DEFAULT NULL,
  `related_to_id` int(11) DEFAULT NULL,
  `assigned_to` int(11) DEFAULT NULL,
  `reminder_date` datetime DEFAULT NULL,
  `reminder_sent` tinyint(1) DEFAULT 0,
  `notes` text DEFAULT NULL,
  `school_id` int(11) NOT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`activity_id`),
  KEY `idx_activity_type` (`activity_type`),
  KEY `idx_status` (`status`),
  KEY `idx_assigned_to` (`assigned_to`),
  KEY `idx_due_date` (`due_date`),
  KEY `idx_related` (`related_to_type`,`related_to_id`),
  KEY `idx_school_id` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ===================================================================
-- 6. CRM CASES TABLE (Support Tickets)
-- ===================================================================
DROP TABLE IF EXISTS `crm_cases`;
CREATE TABLE `crm_cases` (
  `case_id` int(11) NOT NULL AUTO_INCREMENT,
  `case_number` varchar(50) NOT NULL COMMENT 'Unique case identifier',
  `subject` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `case_type` enum('question','problem','feature_request','complaint','other') DEFAULT 'question',
  `case_status` enum('new','in_progress','waiting_info','escalated','resolved','closed') DEFAULT 'new',
  `priority` enum('low','normal','high','critical') DEFAULT 'normal',
  `contact_id` int(11) DEFAULT NULL,
  `account_id` int(11) DEFAULT NULL,
  `assigned_to` int(11) DEFAULT NULL,
  `escalated_to` int(11) DEFAULT NULL,
  `opened_date` datetime NOT NULL DEFAULT current_timestamp(),
  `closed_date` datetime DEFAULT NULL,
  `resolution` text DEFAULT NULL,
  `resolution_time_hours` decimal(10,2) DEFAULT NULL,
  `customer_satisfaction` int(11) DEFAULT NULL COMMENT 'Rating 1-5',
  `school_id` int(11) NOT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`case_id`),
  UNIQUE KEY `case_number` (`case_number`),
  KEY `idx_case_status` (`case_status`),
  KEY `idx_priority` (`priority`),
  KEY `idx_contact_id` (`contact_id`),
  KEY `idx_assigned_to` (`assigned_to`),
  KEY `idx_school_id` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ===================================================================
-- 7. CRM CAMPAIGNS TABLE
-- ===================================================================
DROP TABLE IF EXISTS `crm_campaigns`;
CREATE TABLE `crm_campaigns` (
  `campaign_id` int(11) NOT NULL AUTO_INCREMENT,
  `campaign_code` varchar(50) NOT NULL,
  `campaign_name` varchar(255) NOT NULL,
  `campaign_type` enum('email','social_media','webinar','event','telemarketing','direct_mail','advertisement','other') DEFAULT 'email',
  `campaign_status` enum('planning','active','completed','cancelled') DEFAULT 'planning',
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `budget` decimal(15,2) DEFAULT NULL,
  `actual_cost` decimal(15,2) DEFAULT NULL,
  `expected_revenue` decimal(15,2) DEFAULT NULL,
  `expected_response` int(11) DEFAULT NULL COMMENT 'Expected response count',
  `actual_response` int(11) DEFAULT 0,
  `target_audience` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `assigned_to` int(11) DEFAULT NULL,
  `school_id` int(11) NOT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`campaign_id`),
  UNIQUE KEY `campaign_code` (`campaign_code`),
  KEY `idx_campaign_status` (`campaign_status`),
  KEY `idx_school_id` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ===================================================================
-- 8. CRM DOCUMENTS TABLE
-- ===================================================================
DROP TABLE IF EXISTS `crm_documents`;
CREATE TABLE `crm_documents` (
  `document_id` int(11) NOT NULL AUTO_INCREMENT,
  `document_name` varchar(255) NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `file_size` bigint(20) DEFAULT NULL COMMENT 'Size in bytes',
  `file_type` varchar(100) DEFAULT NULL,
  `document_type` enum('contract','proposal','invoice','report','presentation','other') DEFAULT 'other',
  `related_to_type` enum('lead','contact','account','opportunity','case','campaign') DEFAULT NULL,
  `related_to_id` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `version` varchar(20) DEFAULT '1.0',
  `is_public` tinyint(1) DEFAULT 0,
  `school_id` int(11) NOT NULL,
  `uploaded_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`document_id`),
  KEY `idx_related` (`related_to_type`,`related_to_id`),
  KEY `idx_school_id` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ===================================================================
-- 9. CRM PIPELINE STAGES TABLE
-- ===================================================================
DROP TABLE IF EXISTS `crm_pipeline_stages`;
CREATE TABLE `crm_pipeline_stages` (
  `stage_id` int(11) NOT NULL AUTO_INCREMENT,
  `stage_name` varchar(100) NOT NULL,
  `stage_order` int(11) NOT NULL,
  `probability` int(11) DEFAULT 0 COMMENT 'Default win probability for this stage',
  `is_closed` tinyint(1) DEFAULT 0,
  `is_won` tinyint(1) DEFAULT 0,
  `color` varchar(7) DEFAULT '#3498db',
  `school_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`stage_id`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_stage_order` (`stage_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Insert default pipeline stages
INSERT INTO `crm_pipeline_stages` (`stage_name`, `stage_order`, `probability`, `is_closed`, `is_won`, `color`, `school_id`) VALUES
('Prospecting', 1, 10, 0, 0, '#9b59b6', 1),
('Qualification', 2, 25, 0, 0, '#3498db', 1),
('Proposal', 3, 50, 0, 0, '#f39c12', 1),
('Negotiation', 4, 75, 0, 0, '#e67e22', 1),
('Closed Won', 5, 100, 1, 1, '#27ae60', 1),
('Closed Lost', 6, 0, 1, 0, '#e74c3c', 1);

-- ===================================================================
-- 10. CRM NOTES TABLE (for all entities)
-- ===================================================================
DROP TABLE IF EXISTS `crm_notes`;
CREATE TABLE `crm_notes` (
  `note_id` int(11) NOT NULL AUTO_INCREMENT,
  `related_to_type` enum('lead','contact','account','opportunity','case','campaign') NOT NULL,
  `related_to_id` int(11) NOT NULL,
  `note_title` varchar(255) DEFAULT NULL,
  `note_content` text NOT NULL,
  `is_private` tinyint(1) DEFAULT 0,
  `school_id` int(11) NOT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`note_id`),
  KEY `idx_related` (`related_to_type`,`related_to_id`),
  KEY `idx_school_id` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ===================================================================
-- SUCCESS MESSAGE
-- ===================================================================
SELECT 'CRM Database Schema Created Successfully!' AS Status;
SELECT 
    'Tables Created:' AS Info,
    COUNT(*) AS TableCount
FROM information_schema.tables 
WHERE table_schema = 'online_quran_academy' 
AND table_name LIKE 'crm_%';

