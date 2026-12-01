-- Quick Fix for Emoji Support
-- Run this SQL script immediately to fix the emoji issue

USE `online_quran_academy`;

-- Fix chat_messages table
ALTER TABLE `chat_messages` 
    CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

ALTER TABLE `chat_messages` 
    MODIFY COLUMN `message` TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL;

-- Done!
SELECT 'Emoji support has been enabled! You can now use emojis in chat messages 😀🎉' AS Status;
