-- Fee Generation Log Table
-- This table tracks all fee generation activities for each session
--
-- INSTRUCTIONS TO RUN:
-- 1. Open your MySQL/PHPMyAdmin
-- 2. Select your database
-- 3. Execute this entire SQL file
-- 4. Verify table created successfully
--
-- TO TEST THE FEATURE:
-- 1. Go to: index.php?r=fee/configure-class-fees
-- 2. Configure fee types for a class (e.g., Class 1)
-- 3. Click "Save & Generate Fees"
-- 4. Select month range (e.g., Oct 2025 to Dec 2025)
-- 5. Click "Preview Generation"
-- 6. Click "Proceed with Generation"
-- 7. You'll be redirected to dashboard
-- 8. You should see "Configured Fee Months" section with clickable month cards
-- 9. Click any month card to go to Collect Fee page filtered for that month

CREATE TABLE IF NOT EXISTS `fee_generation_log` (
  `generation_id` int(11) NOT NULL AUTO_INCREMENT,
  `session_id` int(11) NOT NULL,
  `school_id` int(11) NOT NULL,
  `start_month` int(2) NOT NULL,
  `start_year` int(4) NOT NULL,
  `end_month` int(2) NOT NULL,
  `end_year` int(4) NOT NULL,
  `generated_count` int(11) NOT NULL DEFAULT 0,
  `skipped_count` int(11) NOT NULL DEFAULT 0,
  `months_processed` int(3) NOT NULL DEFAULT 0,
  `classes_processed` TEXT DEFAULT NULL COMMENT 'Comma-separated list of classes',
  `generated_months` TEXT DEFAULT NULL COMMENT 'Comma-separated list of months in YYYY-MM format',
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`generation_id`),
  KEY `idx_session_id` (`session_id`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_created_at` (`created_at`),
  KEY `idx_session_created` (`session_id`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

