-- =====================================================
-- Payment Gateway API Settings Table Setup
-- =====================================================
-- This script drops and recreates the api_settings table
-- for payment gateway management
-- =====================================================

-- Drop existing table if exists
DROP TABLE IF EXISTS `api_settings`;

-- Create new api_settings table
CREATE TABLE `api_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `school_id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_school_setting` (`school_id`, `setting_key`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_setting_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- Insert Default Test Payment Gateway Credentials
-- =====================================================
-- Change @school_id to your actual school_id before running
-- =====================================================

SET @school_id = 1; -- CHANGE THIS TO YOUR SCHOOL ID
SET @created_at = NOW();
SET @created_by = 1; -- Admin user ID

-- Stripe Payment Gateway
INSERT INTO `api_settings` (`school_id`, `setting_key`, `setting_value`, `created_at`, `created_by`) VALUES
(@school_id, 'stripe_enabled', '1', @created_at, @created_by),
(@school_id, 'stripe_publishable_key', 'YOUR_STRIPE_PUBLISHABLE_KEY', @created_at, @created_by),
(@school_id, 'stripe_secret_key', 'YOUR_STRIPE_SECRET_KEY', @created_at, @created_by),
(@school_id, 'stripe_webhook_secret', 'whsec_test_A1b2C3d4E5f6G7h8I9j0K1l2M3n4O5p6', @created_at, @created_by),
(@school_id, 'stripe_mode', 'test', @created_at, @created_by);

-- EasyPaisa Payment Gateway
INSERT INTO `api_settings` (`school_id`, `setting_key`, `setting_value`, `created_at`, `created_by`) VALUES
(@school_id, 'easypaisa_enabled', '1', @created_at, @created_by),
(@school_id, 'easypaisa_store_id', 'EP_TEST_STORE_12345', @created_at, @created_by),
(@school_id, 'easypaisa_api_key', 'EP_TEST_API_KEY_abc123def456ghi789', @created_at, @created_by),
(@school_id, 'easypaisa_merchant_id', 'EP_MERCHANT_TEST_67890', @created_at, @created_by),
(@school_id, 'easypaisa_hash_key', 'EP_HASH_KEY_xyz789abc456def123', @created_at, @created_by);

-- JazzCash Payment Gateway
INSERT INTO `api_settings` (`school_id`, `setting_key`, `setting_value`, `created_at`, `created_by`) VALUES
(@school_id, 'jazzcash_enabled', '1', @created_at, @created_by),
(@school_id, 'jazzcash_merchant_id', 'JC_TEST_MERCHANT_99887', @created_at, @created_by),
(@school_id, 'jazzcash_password', 'JC_Test_Pass_2024', @created_at, @created_by),
(@school_id, 'jazzcash_integrity_salt', 'JC_SALT_xyz123abc456def789ghi012', @created_at, @created_by),
(@school_id, 'jazzcash_return_url', 'https://yourschool.com/index.php?r=onlinepayments/callback', @created_at, @created_by);

-- Meezan Bank Payment Gateway
INSERT INTO `api_settings` (`school_id`, `setting_key`, `setting_value`, `created_at`, `created_by`) VALUES
(@school_id, 'meezan_enabled', '1', @created_at, @created_by),
(@school_id, 'meezan_merchant_account', 'MB_TEST_ACCOUNT_55443', @created_at, @created_by),
(@school_id, 'meezan_merchant_key', 'MB_KEY_test789xyz456abc123def', @created_at, @created_by),
(@school_id, 'meezan_api_endpoint', 'https://sandbox.meezanbank.com/api/v1', @created_at, @created_by),
(@school_id, 'meezan_callback_url', 'https://yourschool.com/index.php?r=onlinepayments/callback', @created_at, @created_by);

-- =====================================================
-- Verify Installation
-- =====================================================
-- Run this to verify:
-- SELECT * FROM api_settings WHERE school_id = 1 ORDER BY setting_key;

-- =====================================================
-- Notes:
-- =====================================================
-- 1. Update @school_id variable before running
-- 2. All payment gateways are enabled by default
-- 3. These are TEST credentials only
-- 4. Unique constraint prevents duplicate school_id + setting_key
-- =====================================================

