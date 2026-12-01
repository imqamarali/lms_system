-- ============================================
-- Chat WhatsApp Integration Schema Update
-- ============================================
-- This adds WhatsApp integration fields to chat_messages table
-- Run this SQL script to enable WhatsApp integration
-- Safe to run multiple times - checks if columns exist first
-- ============================================

-- Add WhatsApp fields to chat_messages table (only if they don't exist)
SET @dbname = DATABASE();
SET @tablename = 'chat_messages';

-- Add whatsapp_sent column if it doesn't exist
SET @col_exists = 0;
SELECT COUNT(*) INTO @col_exists 
FROM information_schema.COLUMNS 
WHERE TABLE_SCHEMA = @dbname 
  AND TABLE_NAME = @tablename 
  AND COLUMN_NAME = 'whatsapp_sent';

SET @query = IF(@col_exists = 0,
    'ALTER TABLE `chat_messages` ADD COLUMN `whatsapp_sent` TINYINT(1) DEFAULT 0 COMMENT "Whether message was sent via WhatsApp" AFTER `message_type`',
    'SELECT "Column whatsapp_sent already exists" AS message');
PREPARE stmt FROM @query;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Add whatsapp_status column if it doesn't exist
SET @col_exists = 0;
SELECT COUNT(*) INTO @col_exists 
FROM information_schema.COLUMNS 
WHERE TABLE_SCHEMA = @dbname 
  AND TABLE_NAME = @tablename 
  AND COLUMN_NAME = 'whatsapp_status';

SET @query = IF(@col_exists = 0,
    'ALTER TABLE `chat_messages` ADD COLUMN `whatsapp_status` VARCHAR(20) NULL COMMENT "WhatsApp send status: sent, failed, no_phone, pending" AFTER `whatsapp_sent`',
    'SELECT "Column whatsapp_status already exists" AS message');
PREPARE stmt FROM @query;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Add whatsapp_message_id column if it doesn't exist
SET @col_exists = 0;
SELECT COUNT(*) INTO @col_exists 
FROM information_schema.COLUMNS 
WHERE TABLE_SCHEMA = @dbname 
  AND TABLE_NAME = @tablename 
  AND COLUMN_NAME = 'whatsapp_message_id';

SET @query = IF(@col_exists = 0,
    'ALTER TABLE `chat_messages` ADD COLUMN `whatsapp_message_id` VARCHAR(255) NULL COMMENT "WhatsApp message ID from API response" AFTER `whatsapp_status`',
    'SELECT "Column whatsapp_message_id already exists" AS message');
PREPARE stmt FROM @query;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Add indexes if they don't exist
SET @index_exists = 0;
SELECT COUNT(*) INTO @index_exists 
FROM information_schema.STATISTICS 
WHERE TABLE_SCHEMA = @dbname 
  AND TABLE_NAME = @tablename 
  AND INDEX_NAME = 'idx_whatsapp_sent';

SET @query = IF(@index_exists = 0,
    'ALTER TABLE `chat_messages` ADD INDEX `idx_whatsapp_sent` (`whatsapp_sent`)',
    'SELECT "Index idx_whatsapp_sent already exists" AS message');
PREPARE stmt FROM @query;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @index_exists = 0;
SELECT COUNT(*) INTO @index_exists 
FROM information_schema.STATISTICS 
WHERE TABLE_SCHEMA = @dbname 
  AND TABLE_NAME = @tablename 
  AND INDEX_NAME = 'idx_whatsapp_status';

SET @query = IF(@index_exists = 0,
    'ALTER TABLE `chat_messages` ADD INDEX `idx_whatsapp_status` (`whatsapp_status`)',
    'SELECT "Index idx_whatsapp_status already exists" AS message');
PREPARE stmt FROM @query;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Update existing messages (optional - sets all existing messages to not sent via WhatsApp)
UPDATE `chat_messages` SET `whatsapp_sent` = 0 WHERE `whatsapp_sent` IS NULL;

-- Success message
SELECT '✓ WhatsApp integration columns verified/added successfully!' AS Status;

-- ============================================
-- Example queries for WhatsApp integration
-- ============================================

/*
-- Get all messages sent via WhatsApp
SELECT * FROM chat_messages WHERE whatsapp_sent = 1;

-- Get WhatsApp delivery statistics
SELECT 
    whatsapp_status,
    COUNT(*) as count,
    DATE(created_at) as date
FROM chat_messages 
WHERE whatsapp_sent = 1
GROUP BY whatsapp_status, DATE(created_at)
ORDER BY date DESC;

-- Get failed WhatsApp messages
SELECT 
    m.*,
    CONCAT(su.first_name, ' ', su.last_name) as receiver_name,
    su.phone as receiver_phone
FROM chat_messages m
LEFT JOIN system_users su ON m.receiver_id = su.id
WHERE m.whatsapp_status = 'failed'
ORDER BY m.created_at DESC;

-- Count WhatsApp messages by user
SELECT 
    receiver_id,
    CONCAT(su.first_name, ' ', su.last_name) as receiver_name,
    COUNT(*) as whatsapp_messages,
    SUM(CASE WHEN whatsapp_status = 'sent' THEN 1 ELSE 0 END) as successful,
    SUM(CASE WHEN whatsapp_status = 'failed' THEN 1 ELSE 0 END) as failed
FROM chat_messages m
LEFT JOIN system_users su ON m.receiver_id = su.id
WHERE m.whatsapp_sent = 1
GROUP BY receiver_id, receiver_name
ORDER BY whatsapp_messages DESC;
*/

