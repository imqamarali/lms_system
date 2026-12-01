-- =============================================
-- CRM Emails and Campaigns Installation Script
-- This script will create all required tables
-- =============================================

-- Drop tables if they exist (in correct order due to foreign keys)
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `crm_email_recipients`;
DROP TABLE IF EXISTS `crm_campaign_members`;
DROP TABLE IF EXISTS `crm_emails`;
DROP TABLE IF EXISTS `crm_campaigns`;
DROP TABLE IF EXISTS `crm_email_templates`;
SET FOREIGN_KEY_CHECKS = 1;

-- Table: crm_emails
CREATE TABLE `crm_emails` (
  `email_id` int(11) NOT NULL AUTO_INCREMENT,
  `subject` varchar(255) NOT NULL,
  `email_body` text,
  `email_type` enum('campaign','newsletter','notification','promotional','transactional') DEFAULT 'campaign',
  `status` enum('draft','scheduled','sent','failed','cancelled') DEFAULT 'draft',
  `recipient_type` enum('leads','contacts','accounts','opportunities','custom') DEFAULT 'leads',
  `scheduled_at` datetime DEFAULT NULL,
  `sent_at` datetime DEFAULT NULL,
  `template_id` int(11) DEFAULT NULL,
  `sent_by` int(11) DEFAULT NULL,
  `total_recipients` int(11) DEFAULT 0,
  `total_sent` int(11) DEFAULT 0,
  `total_delivered` int(11) DEFAULT 0,
  `total_opened` int(11) DEFAULT 0,
  `total_clicked` int(11) DEFAULT 0,
  `total_bounced` int(11) DEFAULT 0,
  `total_unsubscribed` int(11) DEFAULT 0,
  `school_id` int(11) NOT NULL,
  `is_deleted` tinyint(1) DEFAULT 0,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`email_id`),
  KEY `school_id` (`school_id`),
  KEY `sent_by` (`sent_by`),
  KEY `status` (`status`),
  KEY `email_type` (`email_type`),
  KEY `created_at` (`created_at`),
  KEY `idx_school_status` (`school_id`, `status`, `is_deleted`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: crm_email_recipients
CREATE TABLE `crm_email_recipients` (
  `recipient_id` int(11) NOT NULL AUTO_INCREMENT,
  `email_id` int(11) NOT NULL,
  `recipient_email` varchar(255) NOT NULL,
  `recipient_name` varchar(255) DEFAULT NULL,
  `recipient_type` enum('lead','contact','account','custom') DEFAULT 'lead',
  `recipient_entity_id` int(11) DEFAULT NULL,
  `status` enum('pending','sent','delivered','opened','clicked','bounced','failed','unsubscribed') DEFAULT 'pending',
  `sent_at` datetime DEFAULT NULL,
  `delivered_at` datetime DEFAULT NULL,
  `opened_at` datetime DEFAULT NULL,
  `clicked_at` datetime DEFAULT NULL,
  `bounced_at` datetime DEFAULT NULL,
  `unsubscribed_at` datetime DEFAULT NULL,
  `error_message` text,
  `school_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`recipient_id`),
  KEY `email_id` (`email_id`),
  KEY `recipient_email` (`recipient_email`),
  KEY `status` (`status`),
  KEY `school_id` (`school_id`),
  CONSTRAINT `fk_email_recipients_email` FOREIGN KEY (`email_id`) REFERENCES `crm_emails` (`email_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: crm_campaigns
CREATE TABLE `crm_campaigns` (
  `campaign_id` int(11) NOT NULL AUTO_INCREMENT,
  `campaign_code` varchar(50) NOT NULL,
  `campaign_name` varchar(255) NOT NULL,
  `campaign_type` enum('email','sms','social','direct_mail','telemarketing','webinar','event','other') DEFAULT 'email',
  `campaign_status` enum('planning','active','paused','completed','cancelled') DEFAULT 'planning',
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `budget` decimal(15,2) DEFAULT NULL,
  `actual_cost` decimal(15,2) DEFAULT NULL,
  `expected_revenue` decimal(15,2) DEFAULT NULL,
  `actual_revenue` decimal(15,2) DEFAULT NULL,
  `target_audience` varchar(255) DEFAULT NULL,
  `description` text,
  `objectives` text,
  `total_leads` int(11) DEFAULT 0,
  `total_contacts` int(11) DEFAULT 0,
  `total_opportunities` int(11) DEFAULT 0,
  `total_responses` int(11) DEFAULT 0,
  `conversion_rate` decimal(5,2) DEFAULT 0.00,
  `roi` decimal(10,2) DEFAULT 0.00,
  `assigned_to` int(11) DEFAULT NULL,
  `notes` text,
  `school_id` int(11) NOT NULL,
  `is_deleted` tinyint(1) DEFAULT 0,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`campaign_id`),
  UNIQUE KEY `campaign_code` (`campaign_code`),
  KEY `school_id` (`school_id`),
  KEY `assigned_to` (`assigned_to`),
  KEY `campaign_status` (`campaign_status`),
  KEY `campaign_type` (`campaign_type`),
  KEY `start_date` (`start_date`),
  KEY `end_date` (`end_date`),
  KEY `idx_school_status` (`school_id`, `campaign_status`, `is_deleted`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: crm_campaign_members
CREATE TABLE `crm_campaign_members` (
  `member_id` int(11) NOT NULL AUTO_INCREMENT,
  `campaign_id` int(11) NOT NULL,
  `member_type` enum('lead','contact','account') NOT NULL,
  `member_entity_id` int(11) NOT NULL,
  `member_status` enum('sent','responded','opened','clicked','bounced','unsubscribed') DEFAULT 'sent',
  `response_date` datetime DEFAULT NULL,
  `conversion_status` enum('not_converted','converted','opportunity_created','won','lost') DEFAULT 'not_converted',
  `notes` text,
  `school_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`member_id`),
  KEY `campaign_id` (`campaign_id`),
  KEY `member_type_entity` (`member_type`, `member_entity_id`),
  KEY `member_status` (`member_status`),
  KEY `school_id` (`school_id`),
  KEY `idx_campaign_member` (`campaign_id`, `member_type`, `member_entity_id`),
  CONSTRAINT `fk_campaign_members_campaign` FOREIGN KEY (`campaign_id`) REFERENCES `crm_campaigns` (`campaign_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: crm_email_templates
CREATE TABLE `crm_email_templates` (
  `template_id` int(11) NOT NULL AUTO_INCREMENT,
  `template_name` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `body` text NOT NULL,
  `template_type` enum('welcome','follow_up','newsletter','promotional','notification','custom') DEFAULT 'custom',
  `is_active` tinyint(1) DEFAULT 1,
  `school_id` int(11) NOT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`template_id`),
  KEY `school_id` (`school_id`),
  KEY `template_type` (`template_type`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample email templates
INSERT INTO `crm_email_templates` (`template_name`, `subject`, `body`, `template_type`, `school_id`, `created_by`) VALUES
('Welcome Email', 'Welcome to {{SCHOOL_NAME}}!', '<p>Dear {{FIRST_NAME}},</p><p>Welcome to our community! We are excited to have you with us.</p><p>Best regards,<br>{{SCHOOL_NAME}} Team</p>', 'welcome', 1, 1),
('Follow Up Email', 'Thank you for your interest in {{SCHOOL_NAME}}', '<p>Dear {{FIRST_NAME}},</p><p>Thank you for showing interest in our programs. We would love to discuss how we can help you achieve your goals.</p><p>Please feel free to contact us at any time.</p><p>Best regards,<br>{{SCHOOL_NAME}} Team</p>', 'follow_up', 1, 1),
('Newsletter Template', 'Monthly Newsletter - {{MONTH}}', '<p>Dear {{FIRST_NAME}},</p><p>Here are the latest updates from {{SCHOOL_NAME}}:</p><p>[NEWSLETTER CONTENT HERE]</p><p>Best regards,<br>{{SCHOOL_NAME}} Team</p>', 'newsletter', 1, 1);

-- =============================================
-- Success Message
-- =============================================
SELECT 'CRM Emails and Campaigns tables created successfully!' as Status;

