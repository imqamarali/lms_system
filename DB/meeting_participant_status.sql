-- Create meeting_participant_status table for real-time participant status tracking
CREATE TABLE IF NOT EXISTS `meeting_participant_status` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `room_code` varchar(50) NOT NULL,
  `user_id` int(11) NOT NULL,
  `peer_id` varchar(100) NOT NULL,
  `user_name` varchar(255) NOT NULL,
  `video_enabled` tinyint(1) DEFAULT 1,
  `audio_enabled` tinyint(1) DEFAULT 1,
  `is_joined` tinyint(1) DEFAULT 0,
  `joined_at` datetime DEFAULT NULL,
  `last_activity` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_user_room` (`room_code`, `user_id`),
  KEY `idx_room_code` (`room_code`),
  KEY `idx_peer_id` (`peer_id`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_is_joined` (`is_joined`),
  KEY `idx_last_activity` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Add foreign key constraints (optional - uncomment if needed)
-- ALTER TABLE `meeting_participant_status`
--   ADD CONSTRAINT `fk_participant_status_user` 
--   FOREIGN KEY (`user_id`) REFERENCES `system_users` (`id`) ON DELETE CASCADE;

-- Update existing meeting_peers table to include status fields
ALTER TABLE `meeting_peers` 
ADD COLUMN IF NOT EXISTS `user_name` varchar(255) DEFAULT NULL AFTER `user_id`,
ADD COLUMN IF NOT EXISTS `video_enabled` tinyint(1) DEFAULT 1 AFTER `user_name`,
ADD COLUMN IF NOT EXISTS `audio_enabled` tinyint(1) DEFAULT 1 AFTER `video_enabled`,
ADD COLUMN IF NOT EXISTS `is_joined` tinyint(1) DEFAULT 1 AFTER `audio_enabled`,
ADD COLUMN IF NOT EXISTS `joined_at` datetime DEFAULT CURRENT_TIMESTAMP AFTER `is_joined`,
ADD COLUMN IF NOT EXISTS `last_activity` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER `joined_at`;

-- Add indexes for better performance
ALTER TABLE `meeting_peers` 
ADD INDEX IF NOT EXISTS `idx_video_enabled` (`video_enabled`),
ADD INDEX IF NOT EXISTS `idx_audio_enabled` (`audio_enabled`),
ADD INDEX IF NOT EXISTS `idx_is_joined` (`is_joined`),
ADD INDEX IF NOT EXISTS `idx_last_activity` (`last_activity`);

-- Create a view for easy participant status queries
CREATE OR REPLACE VIEW `meeting_participants_view` AS
SELECT 
    mp.id,
    mp.room_code,
    mp.user_id,
    mp.peer_id,
    mp.user_name,
    mp.video_enabled,
    mp.audio_enabled,
    mp.is_joined,
    mp.joined_at,
    mp.last_activity,
    mp.created_at,
    mm.meeting_id,
    mm.can_speak,
    mm.can_share_video,
    mm.can_share_screen,
    mm.is_allowed,
    u.email,
    u.first_name,
    u.last_name
FROM meeting_peers mp
LEFT JOIN meeting_members mm ON mp.user_id = mm.user_id AND mp.room_code = (
    SELECT room_code FROM meetings WHERE id = mm.meeting_id
)
LEFT JOIN system_users u ON mp.user_id = u.id;
