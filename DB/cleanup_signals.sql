-- ============================================================================
-- WebRTC Signals Cleanup Query
-- ============================================================================
-- Run this periodically to clean up old signaling data (older than 5 minutes)
-- You can add this to a cron job or run manually
-- ============================================================================

DELETE FROM `webrtc_signals` 
WHERE `created_at` < DATE_SUB(NOW(), INTERVAL 5 MINUTE);

-- Show how many signals were deleted
SELECT ROW_COUNT() as deleted_signals;

-- Show remaining signals count
SELECT COUNT(*) as remaining_signals FROM webrtc_signals;

