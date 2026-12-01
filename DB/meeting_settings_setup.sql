-- =====================================================
-- Meeting Settings Table Setup
-- =====================================================
-- This table manages settings for meetings including:
-- - Meeting platform (System WebRTC or Zoom)
-- - Recording settings
-- - Participant controls
-- - Security settings
-- - Additional features
-- =====================================================

-- Create meeting_settings table
CREATE TABLE IF NOT EXISTS `meeting_settings` (
    `id` VARCHAR(36) PRIMARY KEY COMMENT 'Unique identifier for settings',
    `meeting_id` VARCHAR(36) NOT NULL COMMENT 'Foreign key to meetings table',
    
    -- Platform Settings
    `meeting_platform` ENUM('system', 'zoom') DEFAULT 'system' COMMENT 'Meeting platform: system (WebRTC) or zoom',
    `zoom_meeting_id` VARCHAR(255) DEFAULT NULL COMMENT 'Zoom meeting ID if using Zoom',
    `zoom_meeting_link` VARCHAR(500) DEFAULT NULL COMMENT 'Full Zoom meeting URL',
    `zoom_passcode` VARCHAR(100) DEFAULT NULL COMMENT 'Zoom meeting passcode',
    
    -- Recording Settings
    `auto_record` TINYINT(1) DEFAULT 0 COMMENT 'Auto-start recording when host joins',
    `recording_mode` ENUM('manual', 'auto', 'disabled') DEFAULT 'manual' COMMENT 'Recording mode control',
    
    -- Participant Settings
    `waiting_room` TINYINT(1) DEFAULT 0 COMMENT 'Enable waiting room for participants',
    `mute_on_entry` TINYINT(1) DEFAULT 0 COMMENT 'Mute participants when they join',
    `disable_video_on_entry` TINYINT(1) DEFAULT 0 COMMENT 'Turn off video when participants join',
    
    -- Sharing Settings
    `allow_screen_share` TINYINT(1) DEFAULT 1 COMMENT 'Allow screen sharing in meeting',
    `screen_share_permission` ENUM('all', 'host_only', 'host_and_teachers') DEFAULT 'all' COMMENT 'Who can share screen',
    
    -- Security Settings
    `require_password` TINYINT(1) DEFAULT 0 COMMENT 'Require password to join meeting',
    `meeting_password` VARCHAR(100) DEFAULT NULL COMMENT 'Meeting password if required',
    `enable_chat` TINYINT(1) DEFAULT 1 COMMENT 'Enable chat functionality',
    
    -- Additional Features
    `enable_breakout_rooms` TINYINT(1) DEFAULT 0 COMMENT 'Enable breakout rooms feature',
    `enable_polls` TINYINT(1) DEFAULT 0 COMMENT 'Enable polls feature',
    `max_participants` INT DEFAULT 100 COMMENT 'Maximum number of participants allowed',
    
    -- Timestamps
    `created_at` DATETIME NOT NULL COMMENT 'When settings were created',
    `updated_at` DATETIME NOT NULL COMMENT 'When settings were last updated',
    
    -- Indexes
    UNIQUE KEY `unique_meeting` (`meeting_id`),
    INDEX `idx_meeting_platform` (`meeting_platform`),
    INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Stores meeting settings and configurations';

-- =====================================================
-- Usage Examples
-- =====================================================

-- Example 1: Insert default settings for a meeting
-- INSERT INTO meeting_settings (id, meeting_id, meeting_platform, auto_record, enable_chat, max_participants, created_at, updated_at)
-- VALUES (UUID(), 'your-meeting-id', 'system', 0, 1, 100, NOW(), NOW());

-- Example 2: Update settings for a meeting
-- UPDATE meeting_settings 
-- SET auto_record = 1, 
--     recording_mode = 'auto',
--     mute_on_entry = 1,
--     updated_at = NOW()
-- WHERE meeting_id = 'your-meeting-id';

-- Example 3: Get settings for a specific meeting
-- SELECT * FROM meeting_settings WHERE meeting_id = 'your-meeting-id';

-- Example 4: Get all meetings using Zoom platform
-- SELECT ms.*, m.title, m.start_datetime 
-- FROM meeting_settings ms
-- JOIN meetings m ON m.id = ms.meeting_id
-- WHERE ms.meeting_platform = 'zoom';

-- =====================================================
-- Default Settings Values
-- =====================================================
-- meeting_platform: 'system' (Built-in WebRTC)
-- auto_record: 0 (disabled)
-- recording_mode: 'manual'
-- waiting_room: 0 (disabled)
-- mute_on_entry: 0 (disabled)
-- disable_video_on_entry: 0 (disabled)
-- allow_screen_share: 1 (enabled)
-- screen_share_permission: 'all'
-- require_password: 0 (disabled)
-- enable_chat: 1 (enabled)
-- enable_breakout_rooms: 0 (disabled)
-- enable_polls: 0 (disabled)
-- max_participants: 100
-- =====================================================

-- =====================================================
-- Maintenance Queries
-- =====================================================

-- Clean up settings for deleted meetings
-- DELETE FROM meeting_settings 
-- WHERE meeting_id NOT IN (SELECT id FROM meetings);

-- Reset all meetings to system platform
-- UPDATE meeting_settings SET meeting_platform = 'system', updated_at = NOW();

-- Enable auto-recording for all future meetings
-- UPDATE meeting_settings ms
-- JOIN meetings m ON m.id = ms.meeting_id
-- SET ms.auto_record = 1, ms.updated_at = NOW()
-- WHERE m.start_datetime > NOW();

-- =====================================================
-- Table Information
-- =====================================================
-- Created: 2025-10-21
-- Auto-creates: Yes (via controller)
-- Dependencies: meetings table
-- =====================================================

