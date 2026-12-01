    -- ============================================================================
    -- 🚀 RUN THIS FIRST - Timetable System Installation
    -- ============================================================================
    -- INSTRUCTIONS:
    -- 1. Open phpMyAdmin
    -- 2. Select your school database
    -- 3. Click "SQL" tab
    -- 4. Copy and paste this ENTIRE file
    -- 5. Click "Go" button
    -- 6. Wait for "SUCCESS" message
    -- 7. Refresh your browser
    -- ============================================================================

    -- Step 1: Create time_periods table
    CREATE TABLE IF NOT EXISTS `time_periods` (
        `id` INT(11) AUTO_INCREMENT PRIMARY KEY,
        `period_name` VARCHAR(100) NOT NULL,
        `start_time` TIME NOT NULL,
        `end_time` TIME NOT NULL,
        `period_order` INT(11) NOT NULL,
        `is_break` TINYINT(1) DEFAULT 0,
        `school_id` INT(11) NOT NULL,
        `session_id` INT(11) NOT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX `idx_school_session` (`school_id`, `session_id`),
        INDEX `idx_period_order` (`period_order`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    -- Step 2: Update timetables table - Add missing columns
    ALTER TABLE `timetables` 
    ADD COLUMN IF NOT EXISTS `time_period_id` INT(11) NULL AFTER `teacher_id`,
    ADD COLUMN IF NOT EXISTS `day_of_week` TINYINT(1) NULL AFTER `time_period_id`,
    ADD COLUMN IF NOT EXISTS `room_number` VARCHAR(50) NULL AFTER `day_of_week`,
    ADD COLUMN IF NOT EXISTS `notes` TEXT NULL AFTER `room_number`;

    -- Step 3: Add indexes for better performance
    ALTER TABLE `timetables`
    ADD INDEX IF NOT EXISTS `idx_time_period` (`time_period_id`),
    ADD INDEX IF NOT EXISTS `idx_day_of_week` (`day_of_week`);

    -- Step 4: Create timetable_templates table (for future use)
    CREATE TABLE IF NOT EXISTS `timetable_templates` (
        `id` INT(11) AUTO_INCREMENT PRIMARY KEY,
        `template_name` VARCHAR(255) NOT NULL,
        `class_id` INT(11) NOT NULL,
        `section_id` INT(11) DEFAULT NULL,
        `template_data` LONGTEXT NOT NULL,
        `school_id` INT(11) NOT NULL,
        `session_id` INT(11) NOT NULL,
        `created_by` INT(11) NOT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX `idx_class` (`class_id`),
        INDEX `idx_school_session` (`school_id`, `session_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    -- ============================================================================
    -- ✅ INSTALLATION COMPLETE!
    -- ============================================================================

    SELECT '✅ Tables created/updated successfully!' as Status;
    SELECT 'Next: Go to Academic > Timetable and click "Manage Periods" button' as NextStep;
    SELECT 'Then click "Quick Setup" to create default time periods' as FinalStep;

