-- Add is_deleted column to recruitment tables for soft delete functionality
-- Run this SQL to add the is_deleted column to all recruitment tables

-- Add is_deleted to recruitment_vacancies
ALTER TABLE `recruitment_vacancies` 
ADD COLUMN `is_deleted` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '0=Active, 1=Deleted' AFTER `updated_at`;

-- Add is_deleted to recruitment_applicants
ALTER TABLE `recruitment_applicants` 
ADD COLUMN `is_deleted` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '0=Active, 1=Deleted' AFTER `updated_at`;

-- Add is_deleted to recruitment_documents
ALTER TABLE `recruitment_documents` 
ADD COLUMN `is_deleted` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '0=Active, 1=Deleted' AFTER `uploaded_at`;

-- Add is_deleted to recruitment_shortlisted
ALTER TABLE `recruitment_shortlisted` 
ADD COLUMN `is_deleted` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '0=Active, 1=Deleted' AFTER `shortlisted_at`;

-- Add is_deleted to recruitment_interviews
ALTER TABLE `recruitment_interviews` 
ADD COLUMN `is_deleted` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '0=Active, 1=Deleted' AFTER `updated_at`;

-- Add index for better query performance
ALTER TABLE `recruitment_vacancies` ADD INDEX `idx_is_deleted` (`is_deleted`);
ALTER TABLE `recruitment_applicants` ADD INDEX `idx_is_deleted` (`is_deleted`);
ALTER TABLE `recruitment_documents` ADD INDEX `idx_is_deleted` (`is_deleted`);
ALTER TABLE `recruitment_shortlisted` ADD INDEX `idx_is_deleted` (`is_deleted`);
ALTER TABLE `recruitment_interviews` ADD INDEX `idx_is_deleted` (`is_deleted`);

