-- Migration: Add session-based leave limits for staff and students to leave_types table
-- Date: 2025-01-XX

-- Add max_days_staff column (leave days available for staff per session)
ALTER TABLE `leave_types` 
ADD COLUMN `max_days_staff` INT(11) NULL DEFAULT NULL AFTER `max_days`;

-- Add max_days_student column (leave days available for students per session)
ALTER TABLE `leave_types` 
ADD COLUMN `max_days_student` INT(11) NULL DEFAULT NULL AFTER `max_days_staff`;

-- Add index for better query performance
ALTER TABLE `leave_types` 
ADD INDEX `idx_school_status` (`school_id`, `status`);
