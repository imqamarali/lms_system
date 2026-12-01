-- ============================================================================
-- TIMETABLE TABLE MIGRATION - Add Missing Columns
-- ============================================================================
-- This migration updates the existing timetables table to support the new
-- timetable management system with time periods
-- ============================================================================

-- First, let's check the current structure (run DESCRIBE timetables; to see current columns)

-- Add time_period_id column if it doesn't exist
-- This links to the time_periods table for better period management
ALTER TABLE `timetables` 
ADD COLUMN IF NOT EXISTS `time_period_id` INT(11) NULL COMMENT 'FK to time_periods table' AFTER `teacher_id`;

-- Add day_of_week column if it doesn't exist
-- 1=Monday, 2=Tuesday, 3=Wednesday, 4=Thursday, 5=Friday, 6=Saturday, 7=Sunday
ALTER TABLE `timetables` 
ADD COLUMN IF NOT EXISTS `day_of_week` TINYINT(1) NULL COMMENT '1=Mon, 2=Tue, ... 7=Sun' AFTER `time_period_id`;

-- Add room_number column if it doesn't exist
ALTER TABLE `timetables` 
ADD COLUMN IF NOT EXISTS `room_number` VARCHAR(50) NULL COMMENT 'Classroom/Lab number' AFTER `day_of_week`;

-- Add notes column if it doesn't exist
ALTER TABLE `timetables` 
ADD COLUMN IF NOT EXISTS `notes` TEXT NULL COMMENT 'Special instructions' AFTER `room_number`;

-- Add indexes for better performance
ALTER TABLE `timetables`
ADD INDEX IF NOT EXISTS `idx_time_period` (`time_period_id`),
ADD INDEX IF NOT EXISTS `idx_day_of_week` (`day_of_week`),
ADD INDEX IF NOT EXISTS `idx_day_period` (`day_of_week`, `time_period_id`);

-- Drop the old unique constraint if it exists (it might have different columns)
-- ALTER TABLE `timetables` DROP INDEX IF EXISTS `unique_schedule`;

-- Add new unique constraint for the complete schedule
-- This prevents double-booking the same class/section at the same time
ALTER TABLE `timetables`
ADD UNIQUE INDEX IF NOT EXISTS `unique_schedule_slot` (`class_id`, `section_id`, `time_period_id`, `day_of_week`, `session_id`);

-- ============================================================================
-- VERIFY THE CHANGES
-- ============================================================================

-- Check the updated table structure
DESCRIBE `timetables`;

-- Show all indexes
SHOW INDEX FROM `timetables`;

-- ============================================================================
-- NOTES
-- ============================================================================
-- After running this migration:
-- 1. Existing timetable entries will have NULL values for new columns
-- 2. You'll need to update old entries or create new ones with proper time_period_id and day_of_week
-- 3. Make sure to run DB/timetable_system.sql to create the time_periods table first
-- ============================================================================

