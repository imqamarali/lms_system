-- Fix emoji support in chat_messages table
-- This migration changes the charset to utf8mb4 to support emojis and special characters

-- First, change the table default charset
ALTER TABLE `chat_messages` 
    CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Ensure the message column specifically supports utf8mb4
ALTER TABLE `chat_messages` 
    MODIFY COLUMN `message` TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL;

-- Also update other text columns that might contain emojis
ALTER TABLE `chat_messages` 
    MODIFY COLUMN `file_path` VARCHAR(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
    MODIFY COLUMN `file_type` VARCHAR(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
    MODIFY COLUMN `message_type` VARCHAR(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'text',
    MODIFY COLUMN `whatsapp_status` VARCHAR(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL;

-- If conversations table exists, update it too
ALTER TABLE `conversations` 
    CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Update users table name columns if they might contain emojis
ALTER TABLE `users` 
    MODIFY COLUMN `name` VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL;

-- Verify the changes
SHOW FULL COLUMNS FROM `chat_messages` WHERE Field = 'message';

