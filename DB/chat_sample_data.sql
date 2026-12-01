-- =====================================================
-- Sample Chat Data for Testing
-- Run this to create some sample conversations and messages
-- =====================================================

-- Create sample conversation between user 1 and user 2
INSERT INTO chat_conversations (user1_id, user2_id, school_id, last_message_time)
SELECT 1, 2, 1, NOW()
WHERE NOT EXISTS (
    SELECT 1 FROM chat_conversations 
    WHERE user1_id = 1 AND user2_id = 2 AND school_id = 1
);

-- Get the conversation ID
SET @conv_id = (SELECT id FROM chat_conversations WHERE user1_id = 1 AND user2_id = 2 AND school_id = 1 LIMIT 1);

-- Insert sample messages
INSERT INTO chat_messages (conversation_id, sender_id, receiver_id, message, message_type, is_read, school_id, created_at)
SELECT @conv_id, 1, 2, 'Hello! How are you today?', 'text', 1, 1, DATE_SUB(NOW(), INTERVAL 5 MINUTE)
WHERE @conv_id IS NOT NULL;

INSERT INTO chat_messages (conversation_id, sender_id, receiver_id, message, message_type, is_read, school_id, created_at)
SELECT @conv_id, 2, 1, 'Hi! I am doing great, thanks for asking!', 'text', 1, 1, DATE_SUB(NOW(), INTERVAL 4 MINUTE)
WHERE @conv_id IS NOT NULL;

INSERT INTO chat_messages (conversation_id, sender_id, receiver_id, message, message_type, is_read, school_id, created_at)
SELECT @conv_id, 1, 2, 'That\'s wonderful to hear!', 'text', 1, 1, DATE_SUB(NOW(), INTERVAL 3 MINUTE)
WHERE @conv_id IS NOT NULL;

INSERT INTO chat_messages (conversation_id, sender_id, receiver_id, message, message_type, is_read, school_id, created_at)
SELECT @conv_id, 2, 1, 'How can I help you today?', 'text', 0, 1, DATE_SUB(NOW(), INTERVAL 1 MINUTE)
WHERE @conv_id IS NOT NULL;

-- Update conversation last message
UPDATE chat_conversations 
SET last_message_id = (SELECT MAX(id) FROM chat_messages WHERE conversation_id = @conv_id),
    last_message_time = NOW()
WHERE id = @conv_id;

-- Set user statuses
INSERT INTO chat_user_status (user_id, is_online, last_seen, school_id)
VALUES 
    (1, 1, NOW(), 1),
    (2, 0, DATE_SUB(NOW(), INTERVAL 10 MINUTE), 1)
ON DUPLICATE KEY UPDATE 
    is_online = VALUES(is_online),
    last_seen = VALUES(last_seen);

SELECT 'Sample chat data created successfully!' as Status;
SELECT CONCAT('Created conversation with ', COUNT(*), ' messages') as Result 
FROM chat_messages WHERE conversation_id = @conv_id;

