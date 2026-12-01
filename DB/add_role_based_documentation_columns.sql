-- ============================================
-- Add Role-Based Documentation Support
-- ============================================
-- This script adds columns to support role-based document assignment
-- Run this to enable the new role-based documentation feature

-- Add columns to documentations table
ALTER TABLE `documentations` 
ADD COLUMN IF NOT EXISTS `document_type` ENUM('general', 'role_based') DEFAULT 'general' COMMENT 'Type of document: general or role_based',
ADD COLUMN IF NOT EXISTS `role_id` INT(11) DEFAULT NULL COMMENT 'Role ID for role-based documents',
ADD COLUMN IF NOT EXISTS `assigned_user_id` INT(11) DEFAULT NULL COMMENT 'User ID assigned to this document (for role-based)',
ADD COLUMN IF NOT EXISTS `visibility` ENUM('public', 'private') DEFAULT 'public' COMMENT 'Visibility: public (visible to all in role) or private (current user only)',
ADD INDEX idx_document_type (`document_type`),
ADD INDEX idx_role_id (`role_id`),
ADD INDEX idx_assigned_user_id (`assigned_user_id`),
ADD INDEX idx_document_visibility (`visibility`);

-- Add columns to documentation_folders table
ALTER TABLE `documentation_folders` 
ADD COLUMN IF NOT EXISTS `document_type` ENUM('general', 'role_based') DEFAULT 'general' COMMENT 'Type of folder: general or role_based',
ADD COLUMN IF NOT EXISTS `role_id` INT(11) DEFAULT NULL COMMENT 'Role ID for role-based folders',
ADD COLUMN IF NOT EXISTS `assigned_user_id` INT(11) DEFAULT NULL COMMENT 'User ID assigned to this folder (for role-based)',
ADD COLUMN IF NOT EXISTS `parent_id` INT(11) DEFAULT NULL COMMENT 'Parent folder ID for sub-folders',
ADD COLUMN IF NOT EXISTS `visibility` ENUM('public', 'private') DEFAULT 'public' COMMENT 'Visibility: public (visible to all in role) or private (current user only)',
ADD INDEX idx_folder_document_type (`document_type`),
ADD INDEX idx_folder_role_id (`role_id`),
ADD INDEX idx_folder_assigned_user_id (`assigned_user_id`),
ADD INDEX idx_folder_parent_id (`parent_id`),
ADD INDEX idx_folder_visibility (`visibility`);

-- Update existing records to be 'general' type
UPDATE `documentations` SET `document_type` = 'general' WHERE `document_type` IS NULL;
UPDATE `documentation_folders` SET `document_type` = 'general' WHERE `document_type` IS NULL;

-- Done!
SELECT 'Role-based documentation columns added successfully!' as message;

