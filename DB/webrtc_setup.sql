-- ============================================================================
-- WebRTC Meeting System - Database Setup
-- ============================================================================
-- This script sets up the necessary database tables for the WebRTC meeting system
-- Run this script to enable proper video/audio conferencing functionality
-- ============================================================================

-- Create WebRTC signaling table for peer-to-peer connection negotiation
CREATE TABLE IF NOT EXISTS `webrtc_signals` (
    `id` INT(11) AUTO_INCREMENT PRIMARY KEY,
    `room_code` VARCHAR(50) NOT NULL,
    `from_peer_id` VARCHAR(100) NOT NULL,
    `to_peer_id` VARCHAR(100) NOT NULL,
    `signal_type` ENUM('offer', 'answer', 'ice-candidate') NOT NULL,
    `signal_data` TEXT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `read` TINYINT(1) DEFAULT 0,
    INDEX `idx_room_to_peer` (`room_code`, `to_peer_id`, `read`),
    INDEX `idx_created_at` (`created_at`),
    INDEX `idx_from_peer` (`from_peer_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Stores WebRTC signaling data for peer connections';

-- Update meeting_peers table to support enhanced features
ALTER TABLE `meeting_peers` 
ADD COLUMN IF NOT EXISTS `user_name` VARCHAR(255) DEFAULT NULL AFTER `user_id`,
ADD COLUMN IF NOT EXISTS `video_enabled` TINYINT(1) DEFAULT 1 AFTER `user_name`,
ADD COLUMN IF NOT EXISTS `audio_enabled` TINYINT(1) DEFAULT 1 AFTER `video_enabled`,
ADD COLUMN IF NOT EXISTS `is_joined` TINYINT(1) DEFAULT 0 AFTER `audio_enabled`,
ADD COLUMN IF NOT EXISTS `joined_at` TIMESTAMP NULL AFTER `is_joined`,
ADD COLUMN IF NOT EXISTS `last_activity` TIMESTAMP NULL AFTER `joined_at`;

-- Add indexes for better performance
ALTER TABLE `meeting_peers`
ADD INDEX IF NOT EXISTS `idx_is_joined` (`is_joined`),
ADD INDEX IF NOT EXISTS `idx_last_activity` (`last_activity`);

-- Update meetings table if needed (additional enhancements)
ALTER TABLE `meetings`
MODIFY COLUMN `id` VARCHAR(36) NOT NULL COMMENT 'UUID for meeting',
ADD INDEX IF NOT EXISTS `idx_status` (`status`),
ADD INDEX IF NOT EXISTS `idx_start_datetime` (`start_datetime`);

-- Update meeting_members table for better peer tracking
ALTER TABLE `meeting_members`
MODIFY COLUMN `id` VARCHAR(36) NOT NULL COMMENT 'UUID for member',
MODIFY COLUMN `meeting_id` VARCHAR(36) NOT NULL COMMENT 'UUID of meeting';

-- Create a cleanup stored procedure for old signals
DELIMITER $$

CREATE PROCEDURE IF NOT EXISTS `cleanup_old_webrtc_signals`()
BEGIN
    -- Delete signals older than 5 minutes
    DELETE FROM `webrtc_signals` 
    WHERE `created_at` < DATE_SUB(NOW(), INTERVAL 5 MINUTE);
    
    SELECT ROW_COUNT() as deleted_signals;
END$$

DELIMITER ;

-- Create event scheduler to run cleanup every 5 minutes (optional)
-- Uncomment below if you want automatic cleanup
/*
SET GLOBAL event_scheduler = ON;

CREATE EVENT IF NOT EXISTS `webrtc_signal_cleanup_event`
ON SCHEDULE EVERY 5 MINUTE
DO CALL cleanup_old_webrtc_signals();
*/

-- ============================================================================
-- Data Integrity Checks
-- ============================================================================

-- Ensure meeting_logs table exists
CREATE TABLE IF NOT EXISTS `meeting_logs` (
    `id` INT(11) AUTO_INCREMENT PRIMARY KEY,
    `room_code` VARCHAR(50) NOT NULL,
    `user_id` INT(11) DEFAULT NULL,
    `peer_id` VARCHAR(100) DEFAULT NULL,
    `join_time` TIMESTAMP NULL,
    `leave_time` TIMESTAMP NULL,
    `action` VARCHAR(50) DEFAULT NULL,
    `reason` TEXT DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_room_code` (`room_code`),
    INDEX `idx_user_id` (`user_id`),
    INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================================
-- Verification Queries
-- ============================================================================

-- Verify tables are created
SELECT 
    'webrtc_signals' as table_name,
    COUNT(*) as row_count 
FROM webrtc_signals
UNION ALL
SELECT 
    'meeting_peers' as table_name,
    COUNT(*) as row_count 
FROM meeting_peers
UNION ALL
SELECT 
    'meetings' as table_name,
    COUNT(*) as row_count 
FROM meetings
UNION ALL
SELECT 
    'meeting_members' as table_name,
    COUNT(*) as row_count 
FROM meeting_members;

-- Show table structures for verification
SHOW CREATE TABLE webrtc_signals;
SHOW CREATE TABLE meeting_peers;

-- ============================================================================
-- System Information
-- ============================================================================

SELECT 
    'WebRTC Meeting System Setup Complete' as status,
    NOW() as completed_at,
    DATABASE() as database_name;

-- ============================================================================
-- Notes:
-- ============================================================================
-- 
-- 1. The webrtc_signals table stores temporary signaling data for WebRTC connections
-- 2. Signals are automatically cleaned up after 5 minutes
-- 3. meeting_peers tracks active participants and their media state
-- 4. The system supports both STUN for NAT traversal (configured in JavaScript)
-- 5. For production, consider adding TURN servers for better connectivity
--
-- STUN/TURN Configuration:
-- - STUN servers are configured in web/js/webrtc-meeting.js
-- - Default: Google's public STUN servers
-- - For production, add your own TURN servers for better reliability
--
-- Performance Tips:
-- - Run the cleanup_old_webrtc_signals procedure periodically
-- - Monitor the meeting_peers table for stale connections
-- - Consider adding database partitioning for large-scale deployments
--
-- ============================================================================

COMMIT;

