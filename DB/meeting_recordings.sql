-- Create meeting_recordings table
CREATE TABLE IF NOT EXISTS `meeting_recordings` (
  `id` varchar(36) NOT NULL,
  `meeting_id` varchar(36) NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `file_size` bigint(20) DEFAULT NULL,
  `duration` int(11) DEFAULT NULL COMMENT 'Duration in seconds',
  `recorded_by` int(11) NOT NULL,
  `recorded_at` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `meeting_id` (`meeting_id`),
  KEY `recorded_by` (`recorded_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Add indexes for better performance
ALTER TABLE `meeting_recordings` 
  ADD INDEX `idx_meeting_id` (`meeting_id`),
  ADD INDEX `idx_recorded_at` (`recorded_at`);

-- Optional: Add foreign key constraints (uncomment if needed)
-- ALTER TABLE `meeting_recordings`
--   ADD CONSTRAINT `fk_recording_meeting` 
--   FOREIGN KEY (`meeting_id`) REFERENCES `meetings` (`id`) ON DELETE CASCADE,
--   ADD CONSTRAINT `fk_recording_user` 
--   FOREIGN KEY (`recorded_by`) REFERENCES `system_users` (`id`) ON DELETE CASCADE;

