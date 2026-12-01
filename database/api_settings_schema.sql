-- ============================================
-- API Settings Database Schema
-- ============================================
-- This schema creates tables to store API integration settings
-- Run this SQL script in your database to set up the required tables
-- ============================================

-- Table to store all API settings as JSON (Recommended approach)
CREATE TABLE IF NOT EXISTS `api_settings` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `settings_data` LONGTEXT NOT NULL COMMENT 'JSON encoded API settings',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Stores all API integration settings';

-- Insert default empty settings
INSERT INTO `api_settings` (`id`, `settings_data`, `created_at`, `updated_at`) 
VALUES (1, '{}', NOW(), NOW())
ON DUPLICATE KEY UPDATE `settings_data` = `settings_data`;

-- ============================================
-- Alternative Approach: Individual Settings Table
-- ============================================
-- Uncomment below if you prefer to store each setting individually
-- This provides more flexibility for querying specific settings

/*
CREATE TABLE IF NOT EXISTS `api_settings_individual` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `setting_key` VARCHAR(100) NOT NULL UNIQUE,
    `setting_value` TEXT,
    `setting_type` ENUM('text', 'password', 'url', 'number', 'boolean') DEFAULT 'text',
    `is_encrypted` TINYINT(1) DEFAULT 0,
    `category` VARCHAR(50) COMMENT 'payment, communication, etc',
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_setting_key` (`setting_key`),
    KEY `idx_category` (`category`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
*/

-- ============================================
-- Activity Logs Table (Optional but recommended)
-- ============================================
CREATE TABLE IF NOT EXISTS `activity_logs` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `user_id` INT(11) DEFAULT NULL,
    `action` VARCHAR(100) NOT NULL,
    `description` TEXT,
    `ip_address` VARCHAR(45),
    `user_agent` VARCHAR(255),
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_user_id` (`user_id`),
    KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Logs all system activities';

-- ============================================
-- API Test Results Table (Optional)
-- ============================================
CREATE TABLE IF NOT EXISTS `api_test_results` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `api_name` VARCHAR(50) NOT NULL,
    `test_status` ENUM('success', 'failed', 'pending') DEFAULT 'pending',
    `response_time` INT(11) COMMENT 'Response time in milliseconds',
    `error_message` TEXT,
    `tested_by` INT(11),
    `tested_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_api_name` (`api_name`),
    KEY `idx_tested_at` (`tested_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Stores API connection test results';

-- ============================================
-- Sample Data for Testing (Optional)
-- ============================================
/*
INSERT INTO `api_settings` (`id`, `settings_data`) VALUES 
(1, '{
    "stripe_enabled": 0,
    "stripe_publishable_key": "",
    "stripe_secret_key": "",
    "whatsapp_enabled": 0,
    "whatsapp_api_url": "https://api.net.pk/dashboard/",
    "whatsapp_api_key": "",
    "email_enabled": 0,
    "sms_enabled": 0
}')
ON DUPLICATE KEY UPDATE `settings_data` = VALUES(`settings_data`);
*/

-- ============================================
-- Views for Easy Access (Optional)
-- ============================================
/*
CREATE OR REPLACE VIEW `v_enabled_apis` AS
SELECT 
    JSON_EXTRACT(settings_data, '$.stripe_enabled') as stripe_enabled,
    JSON_EXTRACT(settings_data, '$.easypaisa_enabled') as easypaisa_enabled,
    JSON_EXTRACT(settings_data, '$.jazzcash_enabled') as jazzcash_enabled,
    JSON_EXTRACT(settings_data, '$.meezan_enabled') as meezan_enabled,
    JSON_EXTRACT(settings_data, '$.whatsapp_enabled') as whatsapp_enabled,
    JSON_EXTRACT(settings_data, '$.email_enabled') as email_enabled,
    JSON_EXTRACT(settings_data, '$.sms_enabled') as sms_enabled,
    updated_at
FROM api_settings
WHERE id = 1;
*/

-- ============================================
-- Indexes for Performance
-- ============================================
-- Already included in table definitions above

-- ============================================
-- Permissions (Adjust based on your user system)
-- ============================================
-- Grant appropriate permissions to your application user
-- Example:
-- GRANT SELECT, INSERT, UPDATE ON api_settings TO 'your_app_user'@'localhost';
-- GRANT INSERT ON activity_logs TO 'your_app_user'@'localhost';

