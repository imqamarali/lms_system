<?php

use yii\helpers\Html;

$this->title = 'Meeting Room - ' . Html::encode($meeting['title']);

$canSpeak = false;
$canShareVideo = false;
$canShareScreen = false;
$myName = $_SESSION['user_array']['first_name'] . ' ' . $_SESSION['user_array']['last_name'];
$userId = Yii::$app->user->id;

// Check if user is admin (role_id = 1 or role_type = 'admin')
$userRole = $_SESSION['user_array']['role_id'] ?? null;

$isAdmin = ($userRole == 1); // Assuming role_id 1 is admin
$isHost = ($meeting['host_id'] == $userId);

$roomCode = Html::encode($meeting['room_code']);
$meetingId = Html::encode($meeting['id']);
$csrfToken = Yii::$app->request->getCsrfToken();

foreach ($meeting['members'] as $m) {
    if ($m['user_id'] == $userId) {
        $canSpeak = $m['can_speak'] == "1";
        $canShareVideo = $m['can_share_video'] == "1";
        $canShareScreen = $m['can_share_screen'] == "1";
        break;
    }
}
?>

<!-- Include Meeting Header Partial -->
<?= $this->render('_meeting_header', [
    'meeting' => $meeting,
    'userId' => $userId,
    'isAdmin' => $isAdmin,
    'isHost' => $isHost,
    'roomCode' => $roomCode,
    'meetingId' => $meetingId,
    'csrfToken' => $csrfToken,
    'canSpeak' => $canSpeak,
    'canShareVideo' => $canShareVideo,
    'canShareScreen' => $canShareScreen,
    'myName' => $myName
]) ?>





<!-- Main Meeting Content Area -->
<div class="meeting-content" style="display: flex; gap: 20px; height: 600px;">
    <!-- Notification Container -->
    <div id="notificationContainer"
        style="position: fixed; top: 20px; right: 20px; z-index: 10000; display: flex; flex-direction: column; gap: 8px;">
        <!-- Notifications will be dynamically added here -->
    </div>

    <!-- Chat Panel -->
    <div id="chatPanel" class="chat-panel"
        style="width: 100%; max-width: 800px; margin: 0 auto; background: #ffffff; border-radius: 12px; box-shadow: 0 1px 3px rgba(60,64,67,0.3), 0 4px 8px 3px rgba(60,64,67,0.15); border: 1px solid #dadce0; display: flex; flex-direction: column; overflow: hidden;">
        <!-- Chat Header -->
        <div class="chat-header" style="padding: 16px 20px; border-bottom: 1px solid #e8eaed; background: #f8f9fa;">
            <div style="display: flex; align-items: center; justify-content: space-between;">
                <h3
                    style="margin: 0; font-size: 16px; font-weight: 600; color: #202124; display: flex; align-items: center; gap: 8px;">
                    <i class="fa fa-comments" style="color: #1a73e8;"></i>
                    Chat
                </h3>
            </div>
        </div>

        <!-- Chat Messages -->
        <div id="chatMessages" class="chat-messages"
            style="flex: 1; overflow-y: auto; padding: 12px; display: flex; flex-direction: column; gap: 8px; min-height: 400px;">
            <!-- Messages will be dynamically added here -->
        </div>

        <!-- Chat Input -->
        <div class="chat-input-container"
            style="padding: 16px 20px; border-top: 1px solid #e8eaed; background: #f8f9fa;">
            <div style="display: flex; gap: 8px; align-items: flex-end;">
                <div style="flex: 1; position: relative;">
                    <textarea id="chatInput" placeholder="Type a message..." maxlength="1000"
                        style="width: 100%; min-height: 40px; max-height: 120px; padding: 8px 12px 24px 12px; border: 1px solid #dadce0; border-radius: 20px; resize: none; font-family: inherit; font-size: 14px; outline: none; transition: border-color 0.2s ease;"
                        onkeypress="handleChatKeyPress(event)"
                        oninput="autoResizeTextarea(this); updateCharCount(this)"></textarea>
                    <div id="charCount"
                        style="position: absolute; bottom: 4px; right: 12px; font-size: 10px; color: #5f6368;">0/1000
                    </div>
                </div>
                <button id="sendChatBtn" onclick="sendChatMessage()"
                    style="width: 40px; height: 40px; background: #1a73e8; color: white; border: none; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: background-color 0.2s ease;"
                    onmouseover="this.style.backgroundColor='#1557b0'"
                    onmouseout="this.style.backgroundColor='#1a73e8'">
                    <i class="fa fa-paper-plane" style="font-size: 14px;"></i>
                </button>
            </div>
        </div>
    </div>
</div>


<style>
    .meeting-header {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .meeting-header .fa {
        opacity: 0.8;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(4px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Chat Panel Styles */
    .chat-panel {
        font-family: 'Google Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }

    .chat-messages::-webkit-scrollbar {
        width: 6px;
    }

    .chat-messages::-webkit-scrollbar-track {
        background: #f1f3f4;
        border-radius: 3px;
    }

    .chat-messages::-webkit-scrollbar-thumb {
        background: #dadce0;
        border-radius: 3px;
    }

    .chat-messages::-webkit-scrollbar-thumb:hover {
        background: #bdc1c6;
    }

    #chatInput:focus {
        border-color: #1a73e8;
        box-shadow: 0 0 0 2px rgba(26, 115, 232, 0.2);
    }

    /* Smooth transitions for new messages only */
    .chat-message {
        transition: opacity 0.2s ease-in;
    }

    /* Notification Animations */
    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }

        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }

        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .meeting-content {
            padding: 10px;
        }

        .chat-panel {
            max-width: 100% !important;
        }
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    (function() {
        'use strict';

        // Wrap everything in try-catch to prevent external script errors from breaking chat
        try {
            // Meeting variables
            let roomCode = '<?= $meeting['room_code'] ?>';
            let meetingId = '<?= $meetingId ?>';
            let userId = <?= $userId ?>;
            let userName = '<?= Html::encode($myName) ?>';

            // Meeting duration counter
            let meetingStartTime = new Date();
            let durationInterval;

            function updateMeetingDuration() {
                const now = new Date();
                const diff = now - meetingStartTime;
                const hours = Math.floor(diff / 3600000);
                const minutes = Math.floor((diff % 3600000) / 60000);
                const seconds = Math.floor((diff % 60000) / 1000);

                const duration = String(hours).padStart(2, '0') + ':' +
                    String(minutes).padStart(2, '0') + ':' +
                    String(seconds).padStart(2, '0');

                const durationElement = document.getElementById('meeting-duration');
                if (durationElement) {
                    durationElement.textContent = duration;
                }
            }

            function updateCurrentDateTime() {
                const now = new Date();
                const options = {
                    year: 'numeric',
                    month: 'short',
                    day: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit'
                };
                const datetimeElement = document.getElementById('current-datetime');
                if (datetimeElement) {
                    datetimeElement.textContent = now.toLocaleDateString('en-US', options);
                }
            }

            // Start the timers
            durationInterval = setInterval(updateMeetingDuration, 1000);
            setInterval(updateCurrentDateTime, 1000);

            // Initial calls
            updateMeetingDuration();
            updateCurrentDateTime();

            // Notification functions (expose globally)
            window.showNotification = function(message, type = 'info', duration = 3000) {
                const notificationContainer = document.getElementById('notificationContainer');
                if (!notificationContainer) return;

                const notification = document.createElement('div');
                notification.style.cssText = `
            background: ${type === 'join' ? '#e8f5e8' : type === 'leave' ? '#ffebee' : type === 'error' ? '#ffebee' : '#e3f2fd'};
            color: ${type === 'join' ? '#2e7d32' : type === 'leave' ? '#c62828' : type === 'error' ? '#c62828' : '#1976d2'};
            padding: 12px 16px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
            border-left: 4px solid ${type === 'join' ? '#4caf50' : type === 'leave' ? '#f44336' : type === 'error' ? '#f44336' : '#2196f3'};
            font-size: 14px;
            font-weight: 500;
            max-width: 300px;
            animation: slideInRight 0.3s ease;
            position: relative;
        `;

                const icon = type === 'join' ? 'fa-user-plus' : type === 'leave' ? 'fa-user-minus' : type ===
                    'error' ? 'fa-exclamation-circle' : 'fa-info-circle';
                notification.innerHTML = `
            <i class="fa ${icon}" style="margin-right: 8px;"></i>
            ${message}
        `;

                notificationContainer.appendChild(notification);

                // Auto remove after duration
                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.style.animation = 'slideOutRight 0.3s ease';
                        setTimeout(() => {
                            if (notification.parentNode) {
                                notification.parentNode.removeChild(notification);
                            }
                        }, 300);
                    }
                }, duration);
            };

            // Chat Functions
            let lastMessageId = 0;
            let chatInterval;
            let displayedMessageIds = new Set(); // Track displayed messages to prevent duplicates
            let isFetchingMessages = false; // Prevent concurrent fetches
            const MAX_MESSAGES = 100; // Limit messages for performance

            // Expose functions globally for HTML onclick/oninput handlers
            window.sendChatMessage = function() {
                const chatInput = document.getElementById('chatInput');
                if (!chatInput) return;

                const message = chatInput.value.trim();
                if (message === '' || message.length > 1000) return; // Add max length validation

                // Get current user info
                const userArray = <?= json_encode(Yii::$app->session->get('user_array')) ?>;
                const userName = userArray ? (userArray.first_name + ' ' + userArray.last_name) : 'Unknown User';
                const userId = userArray ? userArray.id : 0;

                // Show loading state
                const sendBtn = document.getElementById('sendChatBtn');
                if (!sendBtn) return;

                const originalContent = sendBtn.innerHTML;
                sendBtn.innerHTML = '<i class="fa fa-spinner fa-spin" style="font-size: 14px;"></i>';
                sendBtn.disabled = true;
                chatInput.disabled = true;

                // Send message via AJAX
                fetch('index.php?r=onlineclass/sendmessage', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({
                            room: '<?= $meeting['room_code'] ?>',
                            user_id: userId,
                            user_name: userName,
                            message: message
                        })
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            chatInput.value = '';
                            window.autoResizeTextarea(chatInput);
                            // Only add if not already displayed (prevent duplicate)
                            if (data.message && data.message.id && !displayedMessageIds.has(data.message.id)) {
                                addChatMessage(data.message);
                            }
                        } else {
                            console.error('Error sending message:', data.message);
                            window.showNotification('Failed to send message', 'error', 2000);
                        }
                    })
                    .catch(error => {
                        console.error('Error sending message:', error);
                        window.showNotification('Failed to send message. Please try again.', 'error', 2000);
                    })
                    .finally(() => {
                        // Restore button state
                        sendBtn.innerHTML = originalContent;
                        sendBtn.disabled = false;
                        chatInput.disabled = false;
                        chatInput.focus();
                    });
            }

            function addChatMessage(messageData) {
                const chatMessages = document.getElementById('chatMessages');
                if (!chatMessages || !messageData || !messageData.id) return;

                // Prevent duplicate messages
                if (displayedMessageIds.has(messageData.id)) {
                    return;
                }

                // Add to displayed set
                displayedMessageIds.add(messageData.id);

                // Limit total messages for performance
                if (chatMessages.children.length >= MAX_MESSAGES) {
                    const firstMessage = chatMessages.firstElementChild;
                    if (firstMessage) {
                        const firstMsgId = parseInt(firstMessage.getAttribute('data-message-id'));
                        if (firstMsgId) {
                            displayedMessageIds.delete(firstMsgId);
                        }
                        firstMessage.remove();
                    }
                }

                const messageDiv = document.createElement('div');
                messageDiv.className = 'chat-message';
                messageDiv.setAttribute('data-message-id', messageData.id);
                messageDiv.style.cssText = 'display: flex; gap: 8px; margin-bottom: 8px;';

                const isCurrentUser = messageData.user_id == <?= $userId ?>;

                // Generate avatar color based on user name
                const colors = ['#1a73e8', '#34a853', '#ea4335', '#fbbc04', '#9c27b0', '#ff5722'];
                const colorIndex = messageData.user_name.charCodeAt(0) % colors.length;
                const avatarColor = colors[colorIndex];

                // Format timestamp
                const timestamp = new Date(messageData.timestamp);
                const timeString = timestamp.toLocaleTimeString('en-US', {
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: true
                });

                // Escape HTML to prevent XSS
                const escapedMessage = messageData.message.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g,
                        '&gt;')
                    .replace(/"/g, '&quot;').replace(/'/g, '&#039;');
                const escapedName = messageData.user_name.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g,
                    '&gt;');

                messageDiv.innerHTML = `
        <div style="width: 32px; height: 32px; background: ${avatarColor}; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <span style="color: white; font-size: 12px; font-weight: 600;">${escapedName.charAt(0).toUpperCase()}</span>
        </div>
        <div style="flex: 1; min-width: 0;">
            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 2px;">
                <span style="font-size: 13px; font-weight: 600; color: #202124;">${escapedName}</span>
                <span style="font-size: 11px; color: #5f6368;">${timeString}</span>
                ${isCurrentUser ? '<span style="background: #e8f5e8; color: #388e3c; padding: 1px 4px; border-radius: 3px; font-size: 9px; font-weight: 600;">You</span>' : ''}
            </div>
            <div style="font-size: 14px; color: #202124; word-wrap: break-word; line-height: 1.4; white-space: pre-wrap;">${escapedMessage}</div>
        </div>
    `;

                // Use smooth scroll for better UX
                const shouldScroll = chatMessages.scrollHeight - chatMessages.scrollTop - chatMessages.clientHeight <
                    100;

                chatMessages.appendChild(messageDiv);

                if (shouldScroll) {
                    requestAnimationFrame(() => {
                        chatMessages.scrollTop = chatMessages.scrollHeight;
                    });
                }
            }

            function loadChatMessages() {
                if (isFetchingMessages) return; // Prevent concurrent fetches
                isFetchingMessages = true;

                const url =
                    'index.php?r=onlineclass/getmessages&room=<?= Html::encode($meeting['room_code']) ?>&load_all=true';

                fetch(url, {
                        method: 'GET',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            const chatMessages = document.getElementById('chatMessages');
                            if (chatMessages && data.messages && Array.isArray(data.messages)) {
                                // Clear existing messages and set
                                chatMessages.innerHTML = '';
                                displayedMessageIds.clear();

                                // Use DocumentFragment for better performance
                                const fragment = document.createDocumentFragment();
                                const tempContainer = document.createElement('div');

                                // Limit to last MAX_MESSAGES
                                const messagesToDisplay = data.messages.slice(-MAX_MESSAGES);

                                messagesToDisplay.forEach(message => {
                                    if (message && message.id) {
                                        // Create message element without adding to DOM yet
                                        const messageDiv = createMessageElement(message);
                                        if (messageDiv) {
                                            fragment.appendChild(messageDiv);
                                            displayedMessageIds.add(message.id);
                                        }
                                    }
                                });

                                // Add all messages at once
                                chatMessages.appendChild(fragment);

                                if (messagesToDisplay.length > 0) {
                                    lastMessageId = messagesToDisplay[messagesToDisplay.length - 1].id;
                                }

                                // Scroll to bottom
                                requestAnimationFrame(() => {
                                    chatMessages.scrollTop = chatMessages.scrollHeight;
                                });
                            }
                        }
                    })
                    .catch(error => {
                        console.error('Error loading messages:', error);
                    })
                    .finally(() => {
                        isFetchingMessages = false;
                    });
            }

            function checkNewMessages() {
                if (isFetchingMessages) return; // Prevent concurrent fetches
                isFetchingMessages = true;

                const url =
                    `index.php?r=onlineclass/getmessages&room=<?= Html::encode($meeting['room_code']) ?>&last_message_id=${lastMessageId}`;

                fetch(url, {
                        method: 'GET',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success && data.messages && data.messages.length > 0) {
                            // Filter out already displayed messages
                            const newMessages = data.messages.filter(msg => msg && msg.id && !displayedMessageIds
                                .has(msg.id));

                            if (newMessages.length > 0) {
                                newMessages.forEach(message => {
                                    addChatMessage(message);
                                });
                                lastMessageId = data.messages[data.messages.length - 1].id;
                            }
                        }
                    })
                    .catch(error => {
                        // Silently fail for polling errors to avoid console spam
                        if (error.message !== 'Network response was not ok') {
                            console.error('Error checking new messages:', error);
                        }
                    })
                    .finally(() => {
                        isFetchingMessages = false;
                    });
            }

            // Helper function to create message element without adding to DOM
            function createMessageElement(messageData) {
                if (!messageData || !messageData.id) return null;

                const messageDiv = document.createElement('div');
                messageDiv.className = 'chat-message';
                messageDiv.setAttribute('data-message-id', messageData.id);
                messageDiv.style.cssText = 'display: flex; gap: 8px; margin-bottom: 8px;';

                const isCurrentUser = messageData.user_id == <?= $userId ?>;

                // Generate avatar color based on user name
                const colors = ['#1a73e8', '#34a853', '#ea4335', '#fbbc04', '#9c27b0', '#ff5722'];
                const colorIndex = messageData.user_name.charCodeAt(0) % colors.length;
                const avatarColor = colors[colorIndex];

                // Format timestamp
                const timestamp = new Date(messageData.timestamp);
                const timeString = timestamp.toLocaleTimeString('en-US', {
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: true
                });

                // Escape HTML to prevent XSS
                const escapedMessage = messageData.message.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g,
                        '&gt;')
                    .replace(/"/g, '&quot;').replace(/'/g, '&#039;');
                const escapedName = messageData.user_name.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g,
                    '&gt;');

                messageDiv.innerHTML = `
        <div style="width: 32px; height: 32px; background: ${avatarColor}; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <span style="color: white; font-size: 12px; font-weight: 600;">${escapedName.charAt(0).toUpperCase()}</span>
        </div>
        <div style="flex: 1; min-width: 0;">
            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 2px;">
                <span style="font-size: 13px; font-weight: 600; color: #202124;">${escapedName}</span>
                <span style="font-size: 11px; color: #5f6368;">${timeString}</span>
                ${isCurrentUser ? '<span style="background: #e8f5e8; color: #388e3c; padding: 1px 4px; border-radius: 3px; font-size: 9px; font-weight: 600;">You</span>' : ''}
            </div>
            <div style="font-size: 14px; color: #202124; word-wrap: break-word; line-height: 1.4; white-space: pre-wrap;">${escapedMessage}</div>
        </div>
    `;

                return messageDiv;
            }

            window.handleChatKeyPress = function(event) {
                if (event && event.key === 'Enter' && !event.shiftKey) {
                    event.preventDefault();
                    window.sendChatMessage();
                }
            };

            window.autoResizeTextarea = function(textarea) {
                if (!textarea) return;
                try {
                    textarea.style.height = 'auto';
                    textarea.style.height = Math.min(textarea.scrollHeight, 120) + 'px';
                } catch (e) {
                    console.warn('Error resizing textarea:', e);
                }
            };

            window.updateCharCount = function(textarea) {
                if (!textarea) return;

                const charCount = document.getElementById('charCount');
                if (charCount) {
                    try {
                        const length = textarea.value.length;
                        charCount.textContent = `${length}/1000`;

                        // Change color as approaching limit
                        if (length > 900) {
                            charCount.style.color = '#ea4335';
                        } else if (length > 800) {
                            charCount.style.color = '#fbbc04';
                        } else {
                            charCount.style.color = '#5f6368';
                        }
                    } catch (e) {
                        console.warn('Error updating char count:', e);
                    }
                }
            };

            // Initialize chat when page loads
            (function initializeChat() {
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', startChat);
                } else {
                    // DOM is already loaded
                    startChat();
                }

                function startChat() {
                    // Verify chat elements exist
                    const chatMessages = document.getElementById('chatMessages');
                    const chatInput = document.getElementById('chatInput');

                    if (!chatMessages || !chatInput) {
                        console.warn('Chat elements not found, retrying...');
                        setTimeout(startChat, 100);
                        return;
                    }

                    // Load initial messages
                    loadChatMessages();

                    // Start checking for new messages every 3 seconds
                    chatInterval = setInterval(checkNewMessages, 3000);

                    console.log('Chat system initialized - optimized mode');
                }
            })();

            // Pause polling when page is hidden to save resources (only if supported)
            if (typeof document.hidden !== 'undefined') {
                document.addEventListener('visibilitychange', function() {
                    if (document.hidden) {
                        // Page is hidden, stop polling
                        if (chatInterval) {
                            clearInterval(chatInterval);
                            chatInterval = null;
                        }
                    } else {
                        // Page is visible again, resume polling
                        if (!chatInterval) {
                            // Check for new messages immediately
                            checkNewMessages();
                            // Resume interval
                            chatInterval = setInterval(checkNewMessages, 3000);
                        }
                    }
                });
            }

            // Clean up interval when page unloads
            if (typeof window !== 'undefined') {
                window.addEventListener('beforeunload', function() {
                    if (chatInterval) {
                        clearInterval(chatInterval);
                        chatInterval = null;
                    }
                });
            }

        } catch (error) {
            console.error('Chat initialization error:', error);
            // Try to show a user-friendly message
            setTimeout(function() {
                const chatMessages = document.getElementById('chatMessages');
                if (chatMessages && chatMessages.children.length === 0) {
                    chatMessages.innerHTML =
                        '<div style="padding: 20px; text-align: center; color: #ea4335;">Chat system encountered an error. Please refresh the page.</div>';
                }
            }, 1000);
        }
    })();
</script>