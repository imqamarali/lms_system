-- Migration: Add check_in_time and check_out_time columns to staff_attendance table
-- Date: 2025-01-XX

-- Add check_in_time column (TIME type to store time only)
ALTER TABLE `staff_attendance` 
ADD COLUMN `check_in_time` TIME NULL DEFAULT NULL AFTER `attendance_type`;

-- Add check_out_time column (TIME type to store time only)
ALTER TABLE `staff_attendance` 
ADD COLUMN `check_out_time` TIME NULL DEFAULT NULL AFTER `check_in_time`;

-- Add index for better query performance on date and staff_id
ALTER TABLE `staff_attendance` 
ADD INDEX `idx_staff_date` (`staff_id`, `attendance_date`, `school_id`);

