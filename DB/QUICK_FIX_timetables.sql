-- ============================================================================
-- QUICK FIX: Update Timetables Table Structure
-- ============================================================================
-- Run this in phpMyAdmin or MySQL to add missing columns immediately
-- ============================================================================

-- Add time_period_id column
ALTER TABLE `timetables` 
ADD COLUMN `time_period_id` INT(11) NULL COMMENT 'FK to time_periods' AFTER `teacher_id`;

-- Add day_of_week column  
ALTER TABLE `timetables` 
ADD COLUMN `day_of_week` TINYINT(1) NULL COMMENT '1=Mon,2=Tue,3=Wed,4=Thu,5=Fri' AFTER `time_period_id`;

-- Add room_number column
ALTER TABLE `timetables` 
ADD COLUMN `room_number` VARCHAR(50) NULL COMMENT 'Classroom number' AFTER `day_of_week`;

-- Add notes column
ALTER TABLE `timetables` 
ADD COLUMN `notes` TEXT NULL COMMENT 'Special instructions' AFTER `room_number`;

-- Add indexes
ALTER TABLE `timetables`
ADD INDEX `idx_time_period` (`time_period_id`),
ADD INDEX `idx_day_of_week` (`day_of_week`);

-- Verify columns were added
DESCRIBE `timetables`;

SELECT 'SUCCESS: Timetables table updated!' as Status;

