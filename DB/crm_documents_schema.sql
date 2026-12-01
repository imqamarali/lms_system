-- =============================================
-- CRM Documents Table Schema
-- =============================================

-- Drop table if exists
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `crm_documents`;
SET FOREIGN_KEY_CHECKS = 1;

-- Table: crm_documents
CREATE TABLE `crm_documents` (
  `document_id` int(11) NOT NULL AUTO_INCREMENT,
  `document_name` varchar(255) NOT NULL,
  `description` text,
  `category` enum('contract','proposal','invoice','report','presentation','agreement','policy','manual','brochure','certificate','letter','other','general') DEFAULT 'general',
  `file_name` varchar(255) DEFAULT NULL,
  `file_path` varchar(500) DEFAULT NULL,
  `file_size` bigint(20) DEFAULT NULL COMMENT 'File size in bytes',
  `file_type` varchar(50) DEFAULT NULL COMMENT 'File extension',
  `related_to_type` enum('lead','contact','account','opportunity','campaign','case') DEFAULT NULL,
  `related_to_id` int(11) DEFAULT NULL,
  `is_public` tinyint(1) DEFAULT 0 COMMENT '1=public, 0=private',
  `download_count` int(11) DEFAULT 0,
  `uploaded_by` int(11) DEFAULT NULL,
  `version` varchar(50) DEFAULT '1.0',
  `tags` varchar(500) DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `school_id` int(11) NOT NULL,
  `is_deleted` tinyint(1) DEFAULT 0,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`document_id`),
  KEY `school_id` (`school_id`),
  KEY `uploaded_by` (`uploaded_by`),
  KEY `category` (`category`),
  KEY `related_to` (`related_to_type`, `related_to_id`),
  KEY `is_public` (`is_public`),
  KEY `idx_school_category` (`school_id`, `category`, `is_deleted`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample documents
INSERT INTO `crm_documents` (`document_name`, `description`, `category`, `file_name`, `file_path`, `file_size`, `file_type`, `related_to_type`, `is_public`, `uploaded_by`, `school_id`, `created_by`) VALUES
('CRM Implementation Guide', 'Complete guide for implementing CRM system in educational institutions', 'manual', 'crm_guide.pdf', 'documents/crm/crm_guide.pdf', 2548965, 'pdf', NULL, 1, 1, 1, 1),
('Student Enrollment Contract', 'Standard enrollment agreement for new students', 'contract', 'enrollment_contract.pdf', 'documents/crm/enrollment_contract.pdf', 458762, 'pdf', NULL, 0, 1, 1, 1),
('Marketing Brochure 2025', 'Marketing materials for spring enrollment campaign', 'brochure', 'brochure_2025.pdf', 'documents/crm/brochure_2025.pdf', 3256874, 'pdf', 'campaign', 1, 1, 1, 1),
('Q1 Performance Report', 'First quarter performance and analytics report', 'report', 'q1_report.pdf', 'documents/crm/q1_report.pdf', 1547896, 'pdf', NULL, 0, 1, 1, 1),
('Teacher Qualification Certificate', 'Standard qualification certificate template', 'certificate', 'teacher_cert.docx', 'documents/crm/teacher_cert.docx', 125478, 'docx', NULL, 0, 1, 1, 1),
('Privacy Policy Document', 'Updated privacy policy for students and parents', 'policy', 'privacy_policy.pdf', 'documents/crm/privacy_policy.pdf', 654321, 'pdf', NULL, 1, 1, 1, 1),
('Sales Proposal Template', 'Standard proposal template for corporate clients', 'proposal', 'proposal_template.docx', 'documents/crm/proposal_template.docx', 325698, 'docx', NULL, 0, 1, 1, 1),
('Course Completion Certificate', 'Template for course completion certificates', 'certificate', 'completion_cert.pdf', 'documents/crm/completion_cert.pdf', 256987, 'pdf', NULL, 1, 1, 1, 1);

-- =============================================
-- Success Message
-- =============================================
SELECT 
    COUNT(*) as 'Total Documents',
    SUM(CASE WHEN is_public = 1 THEN 1 ELSE 0 END) as 'Public Documents',
    SUM(CASE WHEN is_public = 0 THEN 1 ELSE 0 END) as 'Private Documents'
FROM crm_documents;

SELECT 'CRM Documents table created successfully!' as Status;

