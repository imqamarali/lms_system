<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    .footer {
        display: none;
    }

    /* WhatsApp-Style Chat Interface */
    .chat-container {
        display: flex;
        width: 100%;
        height: 100%;
        max-height: 100%;
        background: #f0f2f5;
        overflow: hidden;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        position: fixed;
    }

    /* Left Sidebar - Contacts List */
    .chat-sidebar {
        width: 340px;
        background: white;
        border-right: 1px solid #d1d7db;
        display: flex;
        flex-direction: column;
        position: relative;
        height: 100%;
        overflow: hidden;
    }

    .chat-sidebar-header {
        background: #00a884;
        color: white;
        padding: 10px 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: sticky;
        top: 0;
        flex-shrink: 0;
        z-index: 10;
        width: 100%;
        box-sizing: border-box;
    }

    .chat-sidebar-header h3 {
        margin: 0;
        font-size: 15px;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .header-actions {
        display: flex;
        gap: 12px;
        align-items: center;
    }

    .header-action {
        cursor: pointer;
        padding: 6px;
        border-radius: 50%;
        transition: background 0.2s;
        position: relative;
        font-size: 14px;
    }

    .header-action:hover {
        background: rgba(255, 255, 255, 0.1);
    }

    .chat-search {
        padding: 8px 12px;
        background: #f6f6f6;
        border-bottom: 1px solid #e0e0e0;
        position: sticky;
        top: 0;
        flex-shrink: 0;
        z-index: 10;
        width: 100%;
        box-sizing: border-box;
    }

    .search-container {
        position: relative;
        display: flex;
        align-items: center;
    }

    .search-container i {
        position: absolute;
        left: 12px;
        color: #667781;
        z-index: 1;
        font-size: 13px;
    }

    .chat-search input {
        width: 100%;
        padding: 6px 12px 6px 34px;
        border: none;
        border-radius: 8px;
        outline: none;
        font-size: 13px;
        background: white;
        border: 1px solid #e0e0e0;
    }

    .chat-contacts {
        flex: 1;
        overflow-y: auto;
        overflow-x: hidden;
        min-height: 0;
        position: relative;
    }

    .chat-contact {
        display: flex;
        padding: 10px 16px;
        cursor: pointer;
        border-bottom: 1px solid #f0f0f0;
        transition: background 0.15s;
        position: relative;
    }

    .chat-contact:hover {
        background: #f5f5f5;
    }

    .chat-contact.active {
        background: #e8f5e9;
    }

    .chat-contact-avatar {
        width: 46px;
        height: 46px;
        border-radius: 50%;
        background: #00a884;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        font-weight: 500;
        flex-shrink: 0;
        position: relative;
    }

    .chat-contact-avatar img {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        object-fit: cover;
    }

    .chat-contact-info {
        flex: 1;
        margin-left: 12px;
        min-width: 0;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .chat-contact-name {
        font-weight: 500;
        font-size: 14px;
        margin-bottom: 4px;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
    }

    .chat-contact-last-message {
        font-size: 12px;
        color: #667781;
        margin-bottom: 0;
        padding-right: 45px;
    }

    .chat-contact-last-message span {
        display: block;
    }

    .chat-contact-time {
        font-size: 11px;
        color: #667781;
        position: absolute;
        top: 10px;
        right: 16px;
        white-space: nowrap;
    }

    .online-indicator {
        width: 10px;
        height: 10px;
        background: #25d366;
        border-radius: 50%;
        border: 2px solid white;
        position: absolute;
        bottom: 0;
        right: 0;
    }

    .unread-badge {
        background: #25d366;
        color: white;
        border-radius: 10px;
        padding: 1px 6px;
        font-size: 11px;
        font-weight: 500;
        min-width: 18px;
        text-align: center;
    }

    /* Right Side - Chat Window */
    .chat-window {
        flex: 1;
        display: flex;
        flex-direction: column;
        background: #efeae2;
        position: relative;
        overflow: hidden;
        min-width: 0;
        height: 100%;
        width: 100%;
        box-sizing: border-box;
    }

    .chat-window-header {
        background: #00a884;
        color: white;
        padding: 8px 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        position: sticky;
        top: 0;
        z-index: 100;
        min-height: 59px;
        flex-shrink: 0;
    }

    .chat-window-header-info {
        display: flex;
        align-items: center;
        flex: 1;
        cursor: pointer;
        min-width: 0;
    }

    .chat-window-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: white;
        color: #00a884;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 500;
        margin-right: 12px;
        position: relative;
        font-size: 16px;
        flex-shrink: 0;
        cursor: pointer;
        transition: transform 0.2s;
    }

    .chat-window-avatar:hover {
        transform: scale(1.05);
    }

    .chat-window-avatar img {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        object-fit: cover;
    }

    .chat-window-name {
        font-size: 16px;
        font-weight: 500;
        margin-bottom: 2px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .chat-window-status {
        font-size: 13px;
        opacity: 0.85;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .chat-window-actions {
        display: flex;
        gap: 8px;
        align-items: center;
        flex-shrink: 0;
    }

    .chat-window-action {
        cursor: pointer;
        padding: 8px;
        border-radius: 50%;
        transition: background 0.15s;
        font-size: 19px;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .chat-window-action:hover {
        background: rgba(255, 255, 255, 0.15);
    }

    .chat-window-action:active {
        background: rgba(255, 255, 255, 0.25);
    }

    .chat-messages {
        overflow-y: auto;
        overflow-x: hidden;
        padding: 12px 16px;
        padding-bottom: 150px;
        /* Add padding for fixed input container (58px bottom position + 62px min-height + 20px padding + 10px extra space) */
        background-image: url('data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAoAAAAKCAYAAACNMs+9AAAAGXRFWHRTb2Z0d2FyZQBBZG9iZSBJbWFnZVJlYWR5ccllPAAAAyJpVFh0WE1MOmNvbS5hZG9iZS54bXAAAAAAADw/eHBhY2tldCBiZWdpbj0i77u/IiBpZD0iVzVNME1wQ2VoaUh6cmVTek5UY3prYzlkIj8+IDx4OnhtcG1ldGEgeG1sbnM6eD0iYWRvYmU6bnM6bWV0YS8iIHg6eG1wdGs9IkFkb2JlIFhNUCBDb3JlIDUuMy1jMDExIDY2LjE0NTY2MSwgMjAxMi8wMi8wNi0xNDo1NjoyNyAgICAgICAgIj4gPHJkZjpSREYgeG1sbnM6cmRmPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5LzAyLzIyLXJkZi1zeW50YXgtbnMjIj4gPHJkZjpEZXNjcmlwdGlvbiByZGY6YWJvdXQ9IiIgeG1sbnM6eG1wPSJodHRwOi8vbnMuYWRvYmUuY29tL3hhcC8xLjAvIiB4bWxuczp4bXBNTT0iaHR0cDovL25zLmFkb2JlLmNvbS94YXAvMS4wL21tLyIgeG1sbnM6c3RSZWY9Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC9zVHlwZS9SZXNvdXJjZVJlZiMiIHhtcDpDcmVhdG9yVG9vbD0iQWRvYmUgUGhvdG9zaG9wIENTNiAoTWFjaW50b3NoKSIgeG1wTU06SW5zdGFuY2VJRD0ieG1wLmlpZDpFMUIxNzQ5NjNERjMxMUUyQkVBNEE5QTdBN0U5RTBCOSIgeG1wTU06RG9jdW1lbnRJRD0ieG1wLmRpZDpFMUIxNzQ5NzNERjMxMUUyQkVBNEE5QTdBN0U5RTBCOSI+IDx4bXBNTTpEZXJpdmVkRnJvbSBzdFJlZjppbnN0YW5jZUlEPSJ4bXAuaWlkOkUxQjE3NDk0M0RGMzExRTJCRUE0QTlBN0E3RTlFMEI5IiBzdFJlZjpkb2N1bWVudElEPSJ4bXAuZGlkOkUxQjE3NDk1M0RGMzExRTJCRUE0QTlBN0U5RTBCOSI+IDwvcmRmOkRlc2NyaXB0aW9uPiA8L3JkZjpSREY+IDwveDp4bXBtZXRhPiA8P3hwYWNrZXQgZW5kPSJyIj8+uc7BpAAAADFJREFUeNpiZGBgqAdiRiAWAGJ+IG4GYiYGKgATjAfixv///wMxIxQzwTWS5RIAAQYAJcECHGikj2kAAAAASUVORK5CYII=');
        min-height: 0;
        width: 85%;
        box-sizing: border-box;
    }

    .chat-messages-content-wrapper {
        width: 100%;
        max-width: 1200px;
        margin: 0 auto;
        box-sizing: border-box;
    }

    .message-group {
        margin-bottom: 8px;
        display: flex;
        align-items: flex-end;
    }

    .message-group.sent {
        justify-content: flex-end;
    }

    .message-group.received {
        justify-content: flex-start;
    }

    .message {
        max-width: 65%;
        padding: 6px 10px;
        border-radius: 7px;
        position: relative;
        word-wrap: break-word;
        word-break: break-word;
        overflow-wrap: break-word;
        box-sizing: border-box;
    }

    .message.sent {
        background: #d9fdd3;
        border-top-right-radius: 0;
    }

    .message.received {
        background: white;
        border-top-left-radius: 0;
    }

    .message-text {
        font-size: 13px;
        color: #111;
        margin-bottom: 4px;
        line-height: 1.4;
    }

    .message img {
        border-radius: 8px;
        margin-bottom: 4px;
    }

    .message audio {
        width: 100%;
        max-width: 250px;
        height: 32px;
    }

    .message video {
        border-radius: 8px;
        margin-bottom: 4px;
    }

    .message a {
        color: inherit;
        text-decoration: none;
    }

    .message a:hover {
        text-decoration: none;
    }

    .message-time {
        font-size: 10px;
        color: #667781;
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 3px;
    }

    .message-status {
        font-size: 16px;
    }

    .message-status.read {
        color: #53bdeb;
    }

    .message-status.sent {
        color: #667781;
    }

    .whatsapp-indicator {
        display: inline-flex;
        align-items: center;
        gap: 3px;
        padding: 2px 6px;
        background: rgba(37, 211, 102, 0.1);
        border-radius: 10px;
        font-size: 9px;
        color: #25d366;
        margin-left: 5px;
        font-weight: 600;
    }

    .whatsapp-indicator.failed {
        background: rgba(255, 107, 107, 0.1);
        color: #ff6b6b;
    }

    .whatsapp-indicator i {
        font-size: 10px;
    }

    /* Chat Input */
    .chat-input-container {
        background: #f0f2f5;
        padding: 10px 16px;
        display: flex;
        flex-direction: row;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        min-height: 62px;
        position: absolute;
        bottom: 58px;
        left: 0;
        right: 0;
        width: 85%;
        box-sizing: border-box;
        border-top: 1px solid #e0e0e0;
        z-index: 200;
    }

    .chat-input-container-inner {
        width: 100%;
        max-width: 1200px;
        margin: 0 auto;
        display: flex;
        flex-direction: row;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        box-sizing: border-box;
    }

    .chat-input-wrapper {
        flex: 1;
        display: flex;
        flex-direction: row;
        align-items: center;
        background: white;
        border-radius: 21px;
        padding: 10px 15px;
        border: 1px solid #e0e0e0;
        min-height: 42px;
    }

    .chat-input {
        flex: 1;
        padding: 0;
        margin: 0;
        border: none;
        outline: none;
        font-size: 14.2px;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: transparent;
        resize: none;
        max-height: 120px;
        height: auto;
        line-height: 20px;
        overflow-y: hidden;
        word-wrap: break-word;
        white-space: pre-wrap;
    }

    .chat-input::-webkit-scrollbar {
        width: 6px;
    }

    .chat-input::-webkit-scrollbar-thumb {
        background: #c4c4c4;
        border-radius: 3px;
    }

    .chat-input::-webkit-scrollbar-track {
        background: transparent;
    }

    .chat-input-actions {
        display: flex;
        flex-direction: row;
        gap: 2px;
        align-items: center;
        flex-shrink: 0;
    }

    .chat-input-action {
        cursor: pointer;
        padding: 6px;
        border-radius: 50%;
        color: #54656f;
        transition: background 0.15s;
        font-size: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        flex-shrink: 0;
    }

    .chat-input-action:hover {
        background: #f0f0f0;
    }

    .chat-send-btn {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: #00a884;
        color: white;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.15s;
        font-size: 18px;
        flex-shrink: 0;
    }

    .chat-send-btn:hover {
        background: #008c6f;
    }

    .chat-send-btn:disabled {
        background: #ccc;
        cursor: not-allowed;
    }

    .empty-chat {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: 100%;
        color: #667781;
        text-align: center;
        padding: 20px;
    }

    .empty-chat i {
        font-size: 100px;
        color: #d1d7db;
        margin-bottom: 16px;
    }

    .empty-chat h2 {
        color: #41525d;
        font-weight: 300;
        font-size: 26px;
        margin-bottom: 8px;
    }

    .empty-chat p {
        font-size: 13px;
        color: #667781;
        max-width: 380px;
        line-height: 1.4;
    }

    /* Scrollbar */
    .chat-contacts::-webkit-scrollbar,
    .chat-messages::-webkit-scrollbar {
        width: 6px;
    }

    .chat-contacts::-webkit-scrollbar-thumb,
    .chat-messages::-webkit-scrollbar-thumb {
        background: #c4c4c4;
        border-radius: 3px;
    }

    .typing-indicator {
        display: none;
        font-size: 12px;
        color: #667781;
        font-style: italic;
        padding: 4px 16px;
        background: transparent;
    }

    /* Dropdown Menus */
    .dropdown {
        position: relative;
        display: inline-block;
    }

    .dropdown-content {
        display: none;
        position: absolute;
        background-color: white;
        min-width: 180px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        z-index: 1000;
        border-radius: 6px;
        overflow: hidden;
        right: 0;
        top: 100%;
        margin-top: 4px;
    }

    .dropdown-content.show {
        display: block;
    }

    .dropdown-item {
        padding: 10px 16px;
        cursor: pointer;
        border-bottom: 1px solid #f0f0f0;
        display: flex;
        align-items: center;
        gap: 10px;
        transition: background 0.15s;
        font-size: 13px;
        color: black;
    }

    .dropdown-item:hover {
        background: #f5f5f5;
    }

    .dropdown-item:last-child {
        border-bottom: none;
    }

    .dropdown-item i {
        width: 18px;
        text-align: center;
        font-size: 14px;
    }

    /* Adjust content area for chat */
    .page-content {
        padding: 0 !important;
        margin: 0 !important;
        width: 100%;
        height: 100%;
        position: relative;
    }

    /* Hide footer on mobile only */
    @media (max-width: 768px) {

        .footer,
        .main-footer,
        #footer {
            display: none !important;
        }
    }

    /* Fix chat container to full height */
    .main-content {
        width: 100%;

        overflow: hidden;
        position: relative;
    }

    .main-content-inner {
        width: 100%;
        height: 100%;
        overflow: hidden;
        position: relative;
    }

    @media (max-width: 768px) {
        .main-content {
            height: calc(100vh - 52px);
        }
    }

    /* Hidden file inputs */
    .hidden-file-input {
        display: none;
    }

    /* Voice recording indicator */
    .recording-indicator {
        display: none;
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: rgba(0, 0, 0, 0.9);
        color: white;
        padding: 30px 50px;
        border-radius: 15px;
        z-index: 10000;
        text-align: center;
    }

    .recording-indicator.active {
        display: block;
    }

    .recording-animation {
        width: 80px;
        height: 80px;
        background: #ff0000;
        border-radius: 50%;
        margin: 0 auto 15px;
        animation: pulse 1s infinite;
    }

    @keyframes pulse {

        0%,
        100% {
            transform: scale(1);
            opacity: 1;
        }

        50% {
            transform: scale(1.1);
            opacity: 0.8;
        }
    }

    .recording-time {
        font-size: 24px;
        font-weight: bold;
        margin: 10px 0;
    }

    .recording-controls {
        display: flex;
        gap: 15px;
        justify-content: center;
        margin-top: 20px;
    }

    .recording-btn {
        padding: 10px 20px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 14px;
        transition: background 0.2s;
    }

    .recording-btn.cancel {
        background: #666;
        color: white;
    }

    .recording-btn.send {
        background: #00a884;
        color: white;
    }

    .recording-btn:hover {
        opacity: 0.8;
    }

    /* Message Options */
    .message-options {
        position: absolute;
        top: -8px;
        right: -8px;
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        display: none;
        z-index: 100;
    }

    .message-options.show {
        display: flex;
        gap: 4px;
        padding: 4px;
    }

    .message-option {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: #f0f0f0;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.15s;
        font-size: 13px;
    }

    .message-option:hover {
        background: #e0e0e0;
    }

    /* Status Indicators */
    .status-online {
        color: #25d366;
    }

    .status-away {
        color: #ffb347;
    }

    .status-busy {
        color: #ff6b6b;
    }

    .status-offline {
        color: #999;
    }

    /* Typing Animation */
    .typing-dots {
        display: flex;
        gap: 3px;
        align-items: center;
    }

    .typing-dots span {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #667781;
        animation: typing 1.4s infinite ease-in-out;
    }

    .typing-dots span:nth-child(1) {
        animation-delay: -0.32s;
    }

    .typing-dots span:nth-child(2) {
        animation-delay: -0.16s;
    }

    @keyframes typing {

        0%,
        80%,
        100% {
            transform: scale(0.8);
            opacity: 0.5;
        }

        40% {
            transform: scale(1);
            opacity: 1;
        }
    }

    /* Mobile Back Button */
    .mobile-back-btn {
        display: none;
        cursor: pointer;
        padding: 8px 12px;
        margin-right: 8px;
        border-radius: 50%;
        transition: background 0.15s;
        font-size: 20px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
    }

    .mobile-back-btn:hover {
        background: rgba(255, 255, 255, 0.15);
    }

    .mobile-back-btn:active {
        background: rgba(255, 255, 255, 0.25);
    }

    /* Touch-friendly improvements */
    @media (max-width: 768px) {
        * {
            -webkit-tap-highlight-color: transparent;
        }

        .chat-contact {
            -webkit-tap-highlight-color: rgba(0, 168, 132, 0.1);
        }

        .chat-input-action,
        .chat-send-btn,
        .header-action,
        .chat-window-action {
            -webkit-tap-highlight-color: rgba(255, 255, 255, 0.2);
        }
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .chat-container {
            height: 100vh;
            flex-direction: column;
        }

        .chat-sidebar {
            width: 100%;
            height: 100%;
            position: relative;
            display: flex;
        }

        .chat-window {
            display: none;
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 1000;
            background: #efeae2;
        }

        .chat-window.active {
            display: flex;
        }

        .mobile-back-btn {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .chat-sidebar-header h3 {
            font-size: 14px;
        }

        .chat-contact {
            padding: 12px 14px;
        }

        .chat-contact-avatar {
            width: 42px;
            height: 42px;
            font-size: 16px;
        }

        .chat-contact-name {
            font-size: 13px;
        }

        .chat-contact-last-message {
            font-size: 11px;
        }

        .chat-window-header {
            padding: 10px 12px;
            min-height: 56px;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .mobile-back-btn {
            display: flex;
        }

        .chat-window-avatar {
            width: 34px;
            height: 34px;
            font-size: 14px;
        }

        .chat-window-name {
            font-size: 13px;
        }

        .chat-window-status {
            font-size: 11px;
        }

        .chat-messages {
            padding: 10px 12px;
            padding-bottom: 140px;
            /* Adjust for mobile input height and position */
        }


        .message {
            max-width: 80%;
            font-size: 12px;
        }

        .chat-input-container {
            padding: 8px 12px;
            min-height: 56px;
        }

        .chat-input-wrapper {
            padding: 8px 12px;
            min-height: 38px;
        }

        .chat-input {
            font-size: 13px;
        }

        .chat-send-btn {
            width: 38px;
            height: 38px;
            font-size: 16px;
        }

        .chat-input-action {
            width: 28px;
            height: 28px;
            font-size: 16px;
        }

        .header-action {
            padding: 8px;
            font-size: 16px;
        }

        .chat-window-action {
            padding: 8px;
            font-size: 16px;
        }

        .dropdown-content {
            min-width: 160px;
            right: 0;
        }

        .dropdown-item {
            padding: 12px 14px;
            font-size: 12px;
        }

        .role-chip {
            font-size: 0.7rem;
            padding: 1px 6px;
        }
    }

    @media (min-width: 769px) and (max-width: 1200px) {
        .chat-sidebar {
            width: 300px;
        }
    }
</style>

<div class="main-content">
    <div class="main-content-inner">


        <!-- Recording indicator -->
        <div class="recording-indicator" id="recordingIndicator">
            <div class="recording-animation"></div>
            <div>Recording Voice Message</div>
            <div class="recording-time" id="recordingTime">00:00</div>
            <div class="recording-controls">
                <button class="recording-btn cancel" onclick="cancelRecording()">
                    <i class="fa fa-times"></i> Cancel
                </button>
                <button class="recording-btn send" onclick="stopRecording()">
                    <i class="fa fa-check"></i> Send
                </button>
            </div>
        </div>

        <!-- Hidden file inputs -->
        <input style="display:none" type="file" id="imageInput" class="hidden-file-input" accept="image/*"
            onchange="handleFileSelect(this)">
        <input style="display:none" type="file" id="fileInput" class="hidden-file-input" accept="*/*"
            onchange="handleFileSelect(this)">
        <input style="display:none" type="file" id="cameraInput" class="hidden-file-input" accept="image/*"
            capture="camera" onchange="handleFileSelect(this)">

        <div class="page-content">
            <div class="chat-container">
                <!-- Left Sidebar - Contacts -->
                <div class="chat-sidebar">
                    <div class="chat-sidebar-header">
                        <h3><i class="fa fa-comments"></i> Messages</h3>
                        <div class="header-actions">
                            <div class="header-action" onclick="showNewChatModal()" title="New Chat">
                                <i class="fa fa-edit"></i>
                            </div>
                            <div class="header-action dropdown" onclick="toggleDropdown('headerMenu')" title="Menu">
                                <i class="fa fa-ellipsis-v"></i>
                                <div class="dropdown-content" id="headerMenu">
                                    <div class="dropdown-item" onclick="showSettings()">
                                        <i class="fa fa-cog"></i> Settings
                                    </div>
                                    <div class="dropdown-item" onclick="showArchivedChats()">
                                        <i class="fa fa-archive"></i> Archived Chats
                                    </div>
                                    <div class="dropdown-item" onclick="showStarredMessages()">
                                        <i class="fa fa-star"></i> Starred Messages
                                    </div>
                                    <div class="dropdown-item" onclick="logout()">
                                        <i class="fa fa-sign-out"></i> Logout
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="chat-search">
                        <div class="search-container">
                            <i class="fa fa-search"></i>
                            <input type="text" id="searchContacts" placeholder="Search or start new chat"
                                onkeyup="filterContacts()">
                        </div>
                    </div>

                    <div class="chat-contacts" id="contactsList">
                        <?php if (empty($users)): ?>
                            <div style="padding: 40px 20px; text-align: center; color: #667781;">
                                <i class="fa fa-users fa-3x" style="color: #d1d7db;"></i>
                                <p style="margin-top: 15px;">No contacts available</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($users as $user):
                                // Format last message
                                $lastMsg = $user['last_message'] ?? '';
                                $isYou = ($user['last_sender_id'] == $current_user_id);

                                // Extract file indicator if present
                                if (strpos($lastMsg, '[FILE:') !== false) {
                                    $msgParts = explode("\n", $lastMsg);
                                    $lastMsg = $msgParts[0]; // Get the message before [FILE:
                                }

                                // Truncate message if too long
                                if (strlen($lastMsg) > 30) {
                                    $lastMsg = substr($lastMsg, 0, 30) . '...';
                                }

                                // Add "You: " prefix if current user sent it
                                $displayMsg = $isYou ? 'You: ' . $lastMsg : $lastMsg;
                                $displayMsg = $displayMsg ?: 'No messages yet';

                                // Format time
                                $timeDisplay = '';
                                if ($user['last_message_time']) {
                                    $msgTime = strtotime($user['last_message_time']);
                                    $today = strtotime('today');
                                    $yesterday = strtotime('yesterday');

                                    if ($msgTime >= $today) {
                                        $timeDisplay = date('h:i A', $msgTime);
                                    } elseif ($msgTime >= $yesterday) {
                                        $timeDisplay = 'Yesterday';
                                    } else {
                                        $timeDisplay = date('M j', $msgTime);
                                    }
                                }

                                // Check if profile picture exists in directory
                                $profilePicExists = false;
                                if (!empty($user['profile_picture'])) {
                                    $filePath = Yii::getAlias('@webroot') . '/' . $user['profile_picture'];
                                    $profilePicExists = file_exists($filePath) && is_file($filePath);
                                }

                                // Get initials from name
                                $nameParts = explode(' ', trim($user['name']));
                                $initials = '';
                                if (count($nameParts) >= 2) {
                                    $initials = strtoupper(substr($nameParts[0], 0, 1) . substr($nameParts[1], 0, 1));
                                } else {
                                    $initials = strtoupper(substr($user['name'], 0, 2));
                                }
                            ?>
                                <div class="chat-contact" data-user-id="<?= $user['id'] ?>"
                                    data-profile-pic="<?= $profilePicExists ? Yii::$app->request->baseUrl . '/' . $user['profile_picture'] : '' ?>"
                                    onclick="openChat(<?= $user['id'] ?>, '<?= htmlspecialchars(addslashes($user['name'])) ?>', '<?= $profilePicExists ? htmlspecialchars(addslashes(Yii::$app->request->baseUrl . '/' . $user['profile_picture'])) : '' ?>')">
                                    <div style="position: relative;">
                                        <div class="chat-contact-avatar">
                                            <?php if ($profilePicExists): ?>
                                                <img src="<?= Yii::$app->request->baseUrl . '/' . $user['profile_picture'] ?>"
                                                    alt="<?= htmlspecialchars($user['name']) ?>"
                                                    onerror="this.style.display='none'; this.parentElement.innerHTML='<?= $initials ?>';">
                                            <?php else: ?>
                                                <?= $initials ?>
                                            <?php endif; ?>
                                        </div>
                                        <?php if ($user['is_online']): ?>
                                            <div class="online-indicator"></div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="chat-contact-info">
                                        <style>
                                            .role-chip {
                                                display: inline-block;
                                                background-color: #e0f2ff;
                                                color: #0077cc;
                                                padding: 2px 8px;
                                                margin-left: 6px;
                                                border-radius: 12px;
                                                font-size: 0.75rem;
                                                font-weight: 600;
                                                border: 1px solid #b8e1ff;
                                            }
                                        </style>
                                        <div class="chat-contact-name">
                                            <span>
                                                <?= htmlspecialchars($user['name']) ?>
                                                <span class="role-chip">
                                                    <?= htmlspecialchars($user['role_name']) ?>
                                                </span>
                                            </span>
                                        </div>

                                        <div class="chat-contact-last-message"
                                            style="display: flex; justify-content: space-between; align-items: center;">
                                            <span
                                                style="flex: 1; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                                <?= htmlspecialchars($displayMsg) ?>
                                            </span>
                                            <?php if ($user['unread_count'] > 0): ?>
                                                <span class="unread-badge"
                                                    style="margin-left: 8px;"><?= $user['unread_count'] ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <?php if ($timeDisplay): ?>
                                            <div class="chat-contact-time"><?= $timeDisplay ?></div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Right Side - Chat Window -->
                <div class="chat-window" id="chatWindow">
                    <div class="empty-chat">
                        <i class="fa fa-comments" style="color: #00a884;"></i>
                        <h2>Chat System</h2>
                        <p>Connect with your team instantly through our secure messaging platform.<br>
                            Send text messages, share files, voice notes, and stay connected in real-time.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    let currentChatUserId = null;
    let currentChatUserName = null;
    let currentChatUserProfile = null;
    let lastMessageId = 0;
    let messageCheckInterval = null;

    function filterContacts() {
        const searchTerm = document.getElementById('searchContacts').value.toLowerCase();
        const contacts = document.querySelectorAll('.chat-contact');

        contacts.forEach(contact => {
            const name = contact.querySelector('.chat-contact-name span').textContent.toLowerCase();
            if (name.includes(searchTerm)) {
                contact.style.display = 'flex';
            } else {
                contact.style.display = 'none';
            }
        });
    }

    function openChat(userId, userName, profilePic) {
        currentChatUserId = userId;
        currentChatUserName = userName;
        currentChatUserProfile = profilePic || '';
        lastMessageId = 0;

        // Prevent any scroll behavior - save current scroll position
        const sidebarContacts = document.querySelector('.chat-contacts');
        const sidebarScrollTop = sidebarContacts ? sidebarContacts.scrollTop : 0;

        // Mark contact as active
        document.querySelectorAll('.chat-contact').forEach(c => c.classList.remove('active'));
        const contactElement = document.querySelector(`[data-user-id="${userId}"]`);
        if (contactElement) {
            contactElement.classList.add('active');
        }

        // Restore sidebar scroll position to prevent jumping
        if (sidebarContacts) {
            setTimeout(() => {
                sidebarContacts.scrollTop = sidebarScrollTop;
            }, 0);
        }

        // On mobile, hide sidebar and show chat window
        if (window.innerWidth <= 768) {
            document.querySelector('.chat-sidebar').style.display = 'none';
            document.getElementById('chatWindow').classList.add('active');
        }

        // Load chat interface
        const chatWindow = document.getElementById('chatWindow');

        // Get initials from name
        const nameParts = userName.trim().split(' ');
        let initials = '';
        if (nameParts.length >= 2) {
            initials = (nameParts[0].charAt(0) + nameParts[1].charAt(0)).toUpperCase();
        } else {
            initials = userName.substring(0, 2).toUpperCase();
        }

        const avatarHtml = profilePic ?
            `<img src="${profilePic}" 
                  alt="${escapeHtml(userName)}" 
                  style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover;"
                  onerror="this.style.display='none'; this.parentElement.textContent='${initials}';">` :
            initials;

        chatWindow.innerHTML = `
        <div class="chat-window-header">
                <div class="chat-window-header-info">
                <div class="mobile-back-btn" onclick="closeChat()" title="Back to contacts">
                    <i class="fa fa-arrow-left"></i>
                </div>
                <div class="chat-window-avatar" onclick="viewContactInfo()">
                    ${avatarHtml}
                </div>
                <div style="flex: 1; min-width: 0;" onclick="viewContactInfo()">
                    <div class="chat-window-name">${escapeHtml(userName)}</div>
                    <div class="chat-window-status" id="userStatus">
                        <i class="fa fa-circle" style="font-size: 8px;"></i> Checking status...
                    </div>
                </div>
            </div>
            <div class="chat-window-actions">
                <div class="chat-window-action" onclick="searchInChat()" title="Search">
                    <i class="fa fa-search"></i>
                </div>
                <div class="chat-window-action dropdown" onclick="toggleDropdown('chatMenu')" title="Menu">
                    <i class="fa fa-ellipsis-v"></i>
                    <div class="dropdown-content" id="chatMenu">
                        <div class="dropdown-item" onclick="viewContactInfo()">
                            <i class="fa fa-user"></i> Contact Info
                        </div>
                        <div class="dropdown-item" onclick="searchInChat()">
                            <i class="fa fa-search"></i> Search Messages
                        </div>
                        <div class="dropdown-item" onclick="muteChat()">
                            <i class="fa fa-volume-off"></i> Mute
                        </div>
                        <div class="dropdown-item" onclick="clearChat()">
                            <i class="fa fa-trash"></i> Clear Chat
                        </div>
                        <div class="dropdown-item" onclick="deleteChat()">
                            <i class="fa fa-times"></i> Delete Chat
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="chat-messages" id="chatMessages">
            <div class="chat-messages-content-wrapper">
                <div style="text-align: center; padding: 20px;">
                    <i class="fa fa-spinner fa-spin fa-2x" style="color: #00a884;"></i>
                    <p style="margin-top: 10px; color: #667781;">Loading messages...</p>
                </div>
            </div>
        </div>
        
        <div class="typing-indicator" id="typingIndicator">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div class="typing-dots">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
                <span>${escapeHtml(userName)} is typing...</span>
            </div>
        </div>
        
        <div class="chat-input-container">
            <div class="chat-input-wrapper">
                <div class="chat-input-actions">
                    <div class="chat-input-action" onclick="attachFile()" title="Attach">
                        <i class="fa fa-paperclip"></i>
                    </div>
                    <div class="chat-input-action" onclick="showEmojiPicker()" title="Emoji">
                        <i class="fa fa-smile-o"></i>
                    </div>
                </div>
                <textarea class="chat-input" id="messageInput" placeholder="Type a message..." 
                         onkeypress="handleKeyPress(event)" oninput="autoResize(this)" rows="1"></textarea>
                <div class="chat-input-actions">
                    <div class="chat-input-action" onclick="recordVoice()" title="Voice Message">
                        <i class="fa fa-microphone"></i>
                    </div>
                </div>
            </div>
            <button class="chat-send-btn" id="sendBtn" onclick="sendMessage()">
                <i class="fa fa-send"></i>
            </button>
        </div>
    `;

        // Load messages
        loadMessages();

        // Start auto-refresh
        if (messageCheckInterval) {
            clearInterval(messageCheckInterval);
        }
        messageCheckInterval = setInterval(loadMessages, 2000);

        // Update user status
        updateUserStatus(userId);
        setInterval(() => updateUserStatus(userId), 10000);

        // Initialize textarea height
        setTimeout(() => {
            const textarea = document.getElementById('messageInput');
            if (textarea) {
                textarea.style.height = '20px';
                textarea.focus();
            }
        }, 100);
    }

    function loadMessages() {
        if (!currentChatUserId) return;

        $.ajax({
            url: 'index.php?r=chatting/get-messages',
            type: 'POST',
            data: {
                user_id: currentChatUserId,
                last_message_id: lastMessageId,
                _csrf: '<?= Yii::$app->request->getCsrfToken() ?>'
            },
            success: function(response) {
                if (response.success && response.messages.length > 0) {
                    const messagesContainer = document.getElementById('chatMessages');
                    let wrapper = messagesContainer.querySelector('.chat-messages-content-wrapper');

                    // Create wrapper if it doesn't exist
                    if (!wrapper) {
                        wrapper = document.createElement('div');
                        wrapper.className = 'chat-messages-content-wrapper';
                        messagesContainer.appendChild(wrapper);
                    }

                    const wasAtBottom = messagesContainer.scrollHeight - messagesContainer.scrollTop <=
                        messagesContainer.clientHeight + 100;

                    if (lastMessageId === 0) {
                        wrapper.innerHTML = '';
                    }

                    response.messages.forEach(msg => {
                        appendMessage(msg);
                        lastMessageId = Math.max(lastMessageId, msg.id);
                    });

                    if (wasAtBottom || lastMessageId === response.messages[0].id) {
                        scrollToBottom();
                    }
                } else if (lastMessageId === 0) {
                    const messagesContainer = document.getElementById('chatMessages');
                    let wrapper = messagesContainer.querySelector('.chat-messages-content-wrapper');
                    if (!wrapper) {
                        wrapper = document.createElement('div');
                        wrapper.className = 'chat-messages-content-wrapper';
                        messagesContainer.appendChild(wrapper);
                    }
                    wrapper.innerHTML = `
                    <div style="text-align: center; padding: 40px; color: #667781;">
                        <i class="fa fa-comment-o fa-3x" style="color: #d1d7db;"></i>
                        <p style="margin-top: 15px;">No messages yet. Start the conversation!</p>
                    </div>
                `;
                }
            },
            error: function() {
                console.error('Failed to load messages');
            }
        });
    }

    function appendMessage(msg) {
        const messagesContainer = document.getElementById('chatMessages');
        let wrapper = messagesContainer.querySelector('.chat-messages-content-wrapper');

        // Create wrapper if it doesn't exist
        if (!wrapper) {
            wrapper = document.createElement('div');
            wrapper.className = 'chat-messages-content-wrapper';
            messagesContainer.appendChild(wrapper);
        }

        // Check if message already exists to prevent duplicates
        if (document.querySelector(`[data-message-id="${msg.id}"]`)) {
            return; // Message already displayed, skip
        }

        const isSent = msg.sender_id == <?= $current_user_id ?>;

        // Clear "No messages yet" message if present
        if (wrapper.innerHTML.includes('No messages yet') || wrapper.innerHTML.includes('Loading messages')) {
            wrapper.innerHTML = '';
        }

        // Extract file URL if present
        let messageText = msg.message || '';
        let fileUrl = null;
        let fileType = msg.file_type || null;

        // Check if message contains file marker
        if (messageText.includes('[FILE:')) {
            const parts = messageText.split('[FILE:');
            messageText = parts[0].trim();
            if (parts[1]) {
                fileUrl = parts[1].replace(']', '').trim();
            }
        }

        const messageDiv = document.createElement('div');
        messageDiv.className = `message-group ${isSent ? 'sent' : 'received'}`;
        messageDiv.setAttribute('data-message-id', msg.id); // Add message ID for duplicate checking

        let contentHtml = '';

        // Display file based on type
        if (fileUrl) {
            if (fileType === 'image') {
                contentHtml = `
                <a href="${fileUrl}" target="_blank">
                    <img src="${fileUrl}" style="max-width: 250px; max-height: 250px; border-radius: 8px; display: block; cursor: pointer;" 
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                    <div style="display: none; padding: 10px; background: #f0f0f0; border-radius: 8px;">
                        <i class="fa fa-image" style="font-size: 24px;"></i>
                        <div style="margin-top: 5px; font-size: 11px;">Image</div>
                    </div>
                </a>
                ${messageText ? `<div style="margin-top: 5px;">${escapeHtml(messageText)}</div>` : ''}
            `;
            } else if (fileType === 'audio' || fileType === 'voice') {
                contentHtml = `
                <div style="background: #f0f0f0; padding: 10px; border-radius: 8px; display: flex; align-items: center; gap: 10px;">
                    <i class="fa fa-microphone" style="font-size: 20px; color: #00a884;"></i>
                    <audio controls style="max-width: 200px;">
                        <source src="${fileUrl}" type="audio/webm">
                        <source src="${fileUrl}" type="audio/mpeg">
                        Your browser does not support audio playback.
                    </audio>
                </div>
                ${messageText ? `<div style="margin-top: 5px;">${escapeHtml(messageText)}</div>` : ''}
            `;
            } else if (fileType === 'video') {
                contentHtml = `
                <video controls style="max-width: 250px; max-height: 250px; border-radius: 8px;">
                    <source src="${fileUrl}">
                    Your browser does not support video playback.
                </video>
                ${messageText ? `<div style="margin-top: 5px;">${escapeHtml(messageText)}</div>` : ''}
            `;
            } else {
                // Document or other file type
                const fileName = fileUrl.split('/').pop();
                const fileIcon = getFileIcon(fileType);
                contentHtml = `
                <a href="${fileUrl}" target="_blank" download style="text-decoration: none; color: inherit;">
                    <div style="background: #f0f0f0; padding: 12px; border-radius: 8px; display: flex; align-items: center; gap: 10px; min-width: 200px;">
                        <i class="${fileIcon}" style="font-size: 32px; color: #00a884;"></i>
                        <div style="flex: 1; overflow: hidden;">
                            <div style="font-weight: 500; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">${fileName}</div>
                            <div style="font-size: 11px; color: #666;">Click to download</div>
                        </div>
                        <i class="fa fa-download" style="color: #666;"></i>
                    </div>
                </a>
                ${messageText ? `<div style="margin-top: 5px;">${escapeHtml(messageText)}</div>` : ''}
            `;
            }
        } else {
            // Regular text message
            contentHtml = `<div class="message-text">${escapeHtml(messageText)}</div>`;
        }

        // WhatsApp indicator - only show if WhatsApp was enabled for this message
        let whatsappIndicator = '';
        if (isSent && (msg.whatsapp_sent == 1 || msg.whatsapp_status)) {
            if (msg.whatsapp_sent == 1) {
                // Successfully sent via WhatsApp
                whatsappIndicator =
                    `<span class="whatsapp-indicator" title="Also sent via WhatsApp"><i class="fa fa-check-circle"></i> WhatsApp</span>`;
            } else if (msg.whatsapp_status === 'failed' || msg.whatsapp_status === 'no_phone') {
                // Failed to send via WhatsApp (only show if API was enabled)
                const failReason = msg.whatsapp_status === 'no_phone' ? 'No phone number' : 'Failed to send via WhatsApp';
                whatsappIndicator =
                    `<span class="whatsapp-indicator failed" title="${failReason}"><i class="fa fa-times-circle"></i> WA Failed</span>`;
            }
        }

        messageDiv.innerHTML = `
        <div class="message ${isSent ? 'sent' : 'received'}">
            ${contentHtml}
            <div class="message-time">
                ${formatTime(msg.created_at)}
                ${isSent ? getStatusIcon(msg.is_read) : ''}
                ${whatsappIndicator}
            </div>
        </div>
    `;

        wrapper.appendChild(messageDiv);
    }

    function getFileIcon(fileType) {
        const icons = {
            'document': 'fa fa-file-text-o',
            'pdf': 'fa fa-file-pdf-o',
            'image': 'fa fa-file-image-o',
            'video': 'fa fa-file-video-o',
            'audio': 'fa fa-file-audio-o',
            'file': 'fa fa-file-o'
        };
        return icons[fileType] || 'fa fa-file-o';
    }

    function sendMessage() {
        const input = document.getElementById('messageInput');
        const message = input.value.trim();

        if (!message || !currentChatUserId) return;

        const sendBtn = document.getElementById('sendBtn');
        sendBtn.disabled = true;

        $.ajax({
            url: 'index.php?r=chatting/send-message',
            type: 'POST',
            data: {
                receiver_id: currentChatUserId,
                message: message,
                _csrf: '<?= Yii::$app->request->getCsrfToken() ?>'
            },
            success: function(response) {
                if (response.success) {
                    input.value = '';
                    input.style.height = '20px'; // Reset height after sending

                    // Append the message immediately (only once)
                    appendMessage(response.message);
                    lastMessageId = response.message.id;
                    scrollToBottom();

                    // Show notification only once based on WhatsApp status
                    if (response.whatsapp_enabled && response.whatsapp_sent) {
                        // Successfully sent via WhatsApp - show success toast
                        Swal.fire({
                            icon: 'success',
                            title: 'Sent!',
                            html: '<i class="fa fa-whatsapp" style="color: #25d366; font-size: 24px;"></i><br>Message sent via Chat & WhatsApp',
                            timer: 2000,
                            showConfirmButton: false,
                            toast: true,
                            position: 'top-end'
                        });
                    } else if (response.whatsapp_enabled && response.whatsapp_error) {
                        // Failed to send via WhatsApp - show warning
                        Swal.fire({
                            icon: 'warning',
                            title: 'Sent via Chat',
                            html: `<small style="color: #666;">WhatsApp: ${response.whatsapp_error}</small>`,
                            timer: 2500,
                            showConfirmButton: false,
                            toast: true,
                            position: 'top-end'
                        });
                    }
                    // If WhatsApp not enabled, no notification (silent success)
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.message || 'Failed to send message'
                    });
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Failed to send message'
                });
            },
            complete: function() {
                sendBtn.disabled = false;
                input.focus();
            }
        });
    }

    function handleKeyPress(event) {
        if (event.key === 'Enter' && !event.shiftKey) {
            event.preventDefault();
            sendMessage();
            // Reset height after sending
            setTimeout(() => {
                const textarea = document.getElementById('messageInput');
                if (textarea) {
                    textarea.style.height = '20px';
                }
            }, 50);
        }
    }

    function scrollToBottom() {
        const messagesContainer = document.getElementById('chatMessages');
        if (messagesContainer) {
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }
    }

    function updateUserStatus(userId) {
        $.ajax({
            url: 'index.php?r=chatting/get-user-status',
            type: 'POST',
            data: {
                user_id: userId,
                _csrf: '<?= Yii::$app->request->getCsrfToken() ?>'
            },
            success: function(response) {
                const statusEl = document.getElementById('userStatus');
                if (statusEl) {
                    if (response.is_online) {
                        statusEl.innerHTML =
                            '<i class="fa fa-circle" style="font-size: 8px; color: #25d366;"></i> Online';
                    } else if (response.last_seen) {
                        const lastSeen = formatLastSeen(response.last_seen);
                        statusEl.innerHTML = `Last seen: ${lastSeen}`;
                    } else {
                        statusEl.innerHTML = 'Offline';
                    }
                }
            }
        });
    }

    function formatTime(timestamp) {
        const date = new Date(timestamp);
        const now = new Date();
        const diff = (now - date) / 1000; // seconds

        if (diff < 60) return 'Just now';
        if (diff < 3600) return Math.floor(diff / 60) + ' min ago';

        const today = new Date().setHours(0, 0, 0, 0);
        const msgDate = new Date(timestamp).setHours(0, 0, 0, 0);

        if (msgDate === today) {
            return date.toLocaleTimeString('en-US', {
                hour: '2-digit',
                minute: '2-digit'
            });
        } else {
            return date.toLocaleDateString('en-US', {
                    month: 'short',
                    day: 'numeric'
                }) + ' ' +
                date.toLocaleTimeString('en-US', {
                    hour: '2-digit',
                    minute: '2-digit'
                });
        }
    }

    function formatLastSeen(timestamp) {
        const date = new Date(timestamp);
        const now = new Date();
        const diff = (now - date) / 1000;

        if (diff < 60) return 'just now';
        if (diff < 3600) return Math.floor(diff / 60) + ' minutes ago';
        if (diff < 86400) return Math.floor(diff / 3600) + ' hours ago';

        return date.toLocaleDateString('en-US', {
                month: 'short',
                day: 'numeric'
            }) + ' at ' +
            date.toLocaleTimeString('en-US', {
                hour: '2-digit',
                minute: '2-digit'
            });
    }

    function getStatusIcon(isRead) {
        if (isRead) {
            return '<span class="message-status read">✓✓</span>';
        } else {
            return '<span class="message-status sent">✓</span>';
        }
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // Update user to offline when leaving page
    window.addEventListener('beforeunload', function() {
        navigator.sendBeacon('index.php?r=chatting/set-offline', new FormData());
    });

    // Auto-focus message input when opening chat
    $(document).on('focus', '#messageInput', function() {
        scrollToBottom();
        if (this.style.height === '' || this.style.height === 'auto') {
            this.style.height = '20px';
        }
    });

    // WhatsApp-style additional functions
    function toggleDropdown(dropdownId) {
        // Close all other dropdowns
        document.querySelectorAll('.dropdown-content').forEach(dropdown => {
            if (dropdown.id !== dropdownId) {
                dropdown.classList.remove('show');
            }
        });

        // Toggle current dropdown
        const dropdown = document.getElementById(dropdownId);
        dropdown.classList.toggle('show');
    }

    function showNewChatModal() {
        Swal.fire({
            title: 'New Chat',
            html: `
            <div style="text-align: left;">
                <p>Select a contact to start a new chat:</p>
                <select id="newChatUser" class="swal2-input" style="width: 100%; margin: 10px 0;">
                    <option value="">Choose a contact...</option>
                    ${getAvailableContacts()}
                </select>
            </div>
        `,
            showCancelButton: true,
            confirmButtonText: 'Start Chat',
            cancelButtonText: 'Cancel',
            preConfirm: () => {
                const userId = document.getElementById('newChatUser').value;
                if (!userId) {
                    Swal.showValidationMessage('Please select a contact');
                    return false;
                }
                return userId;
            }
        }).then((result) => {
            if (result.isConfirmed) {
                const userId = result.value;
                const userName = document.getElementById('newChatUser').selectedOptions[0].text;
                const contact = document.querySelector(`[data-user-id="${userId}"]`);
                const profilePic = contact ? contact.getAttribute('data-profile-pic') : '';
                openChat(userId, userName, profilePic);
            }
        });
    }

    function getAvailableContacts() {
        const contacts = document.querySelectorAll('.chat-contact');
        let options = '';
        contacts.forEach(contact => {
            const userId = contact.getAttribute('data-user-id');
            const userName = contact.querySelector('.chat-contact-name span').textContent;
            options += `<option value="${userId}">${userName}</option>`;
        });
        return options;
    }

    function showSettings() {
        Swal.fire({
            title: 'Settings',
            html: `
            <div style="text-align: left;">
                <div style="margin: 15px 0;">
                    <label><i class="fa fa-bell"></i> Notifications</label>
                    <input type="checkbox" checked style="float: right;">
                </div>
                <div style="margin: 15px 0;">
                    <label><i class="fa fa-volume-up"></i> Sound</label>
                    <input type="checkbox" checked style="float: right;">
                </div>
                <div style="margin: 15px 0;">
                    <label><i class="fa fa-eye"></i> Read Receipts</label>
                    <input type="checkbox" checked style="float: right;">
                </div>
                <div style="margin: 15px 0;">
                    <label><i class="fa fa-clock-o"></i> Last Seen</label>
                    <input type="checkbox" checked style="float: right;">
                </div>
            </div>
        `,
            showCancelButton: true,
            confirmButtonText: 'Save',
            cancelButtonText: 'Cancel'
        });
    }

    function showArchivedChats() {
        Swal.fire({
            title: 'Archived Chats',
            text: 'No archived chats found',
            icon: 'info'
        });
    }

    function showStarredMessages() {
        Swal.fire({
            title: 'Starred Messages',
            text: 'No starred messages found',
            icon: 'info'
        });
    }

    function logout() {
        Swal.fire({
            title: 'Logout',
            text: 'Are you sure you want to logout?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, logout',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'index.php?r=site/logout';
            }
        });
    }

    function searchInChat() {
        Swal.fire({
            title: 'Search Messages',
            input: 'text',
            inputPlaceholder: 'Search in this chat...',
            showCancelButton: true,
            confirmButtonText: 'Search',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed && result.value) {
                // Implement search functionality
                Swal.fire('Search', `Searching for: "${result.value}"`, 'info');
            }
        });
    }

    function viewContactInfo() {
        if (!currentChatUserId) return;

        // Get initials from name
        const nameParts = currentChatUserName.trim().split(' ');
        let initials = '';
        if (nameParts.length >= 2) {
            initials = (nameParts[0].charAt(0) + nameParts[1].charAt(0)).toUpperCase();
        } else {
            initials = currentChatUserName.substring(0, 2).toUpperCase();
        }

        const avatarHtml = currentChatUserProfile ?
            `<img src="${currentChatUserProfile}" 
                  style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover;" 
                  alt="${currentChatUserName}"
                  onerror="this.style.display='none'; this.parentElement.textContent='${initials}';">` :
            initials;

        Swal.fire({
            title: 'Contact Info',
            html: `
            <div style="text-align: center;">
                <div style="width: 80px; height: 80px; border-radius: 50%; background: #00a884; color: white; display: flex; align-items: center; justify-content: center; font-size: 32px; font-weight: bold; margin: 0 auto 20px;">
                    ${avatarHtml}
                </div>
                <h3>${currentChatUserName}</h3>
                <p style="color: #667781;">User ID: ${currentChatUserId}</p>
                <div style="margin-top: 20px;">
                    <button class="btn btn-primary" onclick="Swal.close()">Close</button>
                </div>
            </div>
        `,
            showConfirmButton: false,
            showCancelButton: false
        });
    }

    function muteChat() {
        Swal.fire({
            title: 'Mute Chat',
            html: `
            <div style="text-align: left;">
                <p>Mute notifications for this chat:</p>
                <div style="margin: 10px 0;">
                    <input type="radio" name="mute" value="1hour" id="1hour">
                    <label for="1hour">1 hour</label>
                </div>
                <div style="margin: 10px 0;">
                    <input type="radio" name="mute" value="8hours" id="8hours">
                    <label for="8hours">8 hours</label>
                </div>
                <div style="margin: 10px 0;">
                    <input type="radio" name="mute" value="1week" id="1week">
                    <label for="1week">1 week</label>
                </div>
                <div style="margin: 10px 0;">
                    <input type="radio" name="mute" value="always" id="always">
                    <label for="always">Always</label>
                </div>
            </div>
        `,
            showCancelButton: true,
            confirmButtonText: 'Mute',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire('Muted', 'Chat notifications have been muted', 'success');
            }
        });
    }

    function clearChat() {
        Swal.fire({
            title: 'Clear Chat',
            text: 'Are you sure you want to clear all messages in this chat?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, clear',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#d33'
        }).then((result) => {
            if (result.isConfirmed) {
                // Implement clear chat functionality
                Swal.fire('Cleared', 'Chat has been cleared', 'success');
            }
        });
    }

    function deleteChat() {
        Swal.fire({
            title: 'Delete Chat',
            text: 'Are you sure you want to delete this chat? This action cannot be undone.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#d33'
        }).then((result) => {
            if (result.isConfirmed) {
                // Implement delete chat functionality
                Swal.fire('Deleted', 'Chat has been deleted', 'success');
            }
        });
    }

    function attachFile() {
        Swal.fire({
            title: 'Attach File',
            html: `
            <div style="text-align: center;">
                <div style="margin: 20px 0;">
                    <button class="btn btn-primary" onclick="selectFile('image')" style="margin: 10px; padding: 15px 25px;">
                        <i class="fa fa-image" style="font-size: 20px;"></i><br>Photo
                    </button>
                    <button class="btn btn-primary" onclick="selectFile('document')" style="margin: 10px; padding: 15px 25px;">
                        <i class="fa fa-file" style="font-size: 20px;"></i><br>Document
                    </button>
                </div>
                <div style="margin: 20px 0;">
                    <button class="btn btn-primary" onclick="selectFile('camera')" style="margin: 10px; padding: 15px 25px;">
                        <i class="fa fa-camera" style="font-size: 20px;"></i><br>Camera
                    </button>
                    <button class="btn btn-secondary" onclick="selectFile('location')" style="margin: 10px; padding: 15px 25px;">
                        <i class="fa fa-map-marker" style="font-size: 20px;"></i><br>Location
                    </button>
                </div>
            </div>
        `,
            showConfirmButton: false,
            showCancelButton: true,
            cancelButtonText: 'Cancel'
        });
    }

    function selectFile(type) {
        Swal.close();

        if (type === 'image') {
            document.getElementById('imageInput').click();
        } else if (type === 'document') {
            document.getElementById('fileInput').click();
        } else if (type === 'camera') {
            document.getElementById('cameraInput').click();
        } else if (type === 'location') {
            sendLocation();
        }
    }

    function handleFileSelect(input) {
        const file = input.files[0];
        if (!file) return;

        if (!currentChatUserId) {
            Swal.fire('Error', 'Please select a chat first', 'error');
            input.value = '';
            return;
        }

        // Preview the file
        const fileType = file.type.split('/')[0];
        let previewHtml = '';

        if (fileType === 'image') {
            const reader = new FileReader();
            reader.onload = function(e) {
                Swal.fire({
                    title: 'Send this image?',
                    html: `
                    <img src="${e.target.result}" 
                         style="max-width: 100%; max-height: 400px; border-radius: 8px;"
                         onerror="this.style.display='none'; this.insertAdjacentHTML('afterend', '<div style=\'color: red; margin-top: 10px;\'>⚠️ Failed to load image preview</div>');">
                    <div style="margin-top: 15px;">
                        <input type="text" id="imageCaption" class="swal2-input" placeholder="Add a caption (optional)" style="width: 90%;">
                    </div>
                `,
                    showCancelButton: true,
                    confirmButtonText: 'Send',
                    cancelButtonText: 'Cancel',
                    confirmButtonColor: '#00a884'
                }).then((result) => {
                    if (result.isConfirmed) {
                        const caption = document.getElementById('imageCaption').value;
                        uploadFile(file, caption);
                    }
                    input.value = '';
                });
            };
            reader.readAsDataURL(file);
        } else {
            Swal.fire({
                title: 'Send this file?',
                html: `
                <div style="padding: 20px; background: #f5f5f5; border-radius: 8px; margin: 10px 0;">
                    <i class="fa fa-file-o" style="font-size: 48px; color: #00a884;"></i>
                    <div style="margin-top: 10px; font-weight: bold;">${file.name}</div>
                    <div style="color: #666; font-size: 12px;">${(file.size / 1024).toFixed(2)} KB</div>
                </div>
                <div style="margin-top: 15px;">
                    <input type="text" id="fileCaption" class="swal2-input" placeholder="Add a message (optional)" style="width: 90%;">
                </div>
            `,
                showCancelButton: true,
                confirmButtonText: 'Send',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#00a884'
            }).then((result) => {
                if (result.isConfirmed) {
                    const caption = document.getElementById('fileCaption').value;
                    uploadFile(file, caption);
                }
                input.value = '';
            });
        }
    }

    function uploadFile(file, caption) {
        const formData = new FormData();
        formData.append('file', file);
        formData.append('receiver_id', currentChatUserId);
        formData.append('message', caption || '');
        formData.append('_csrf', '<?= Yii::$app->request->getCsrfToken() ?>');

        // Show loading
        Swal.fire({
            title: 'Uploading...',
            html: 'Please wait while we upload your file',
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        $.ajax({
            url: 'index.php?r=chatting/upload-file',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                Swal.close();
                // Handle both string and object responses
                if (typeof response === 'string') {
                    try {
                        response = JSON.parse(response);
                    } catch (e) {
                        console.error('Failed to parse response:', e);
                        Swal.fire('Error', 'Invalid response from server', 'error');
                        return;
                    }
                }

                if (response && response.success) {
                    // Append message only once
                    appendMessage(response.message);
                    lastMessageId = response.message.id;
                    scrollToBottom();

                    // Show appropriate notification
                    if (response.whatsapp_enabled && response.whatsapp_sent) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Sent!',
                            html: '<i class="fa fa-whatsapp" style="color: #25d366; font-size: 24px;"></i><br>File sent via Chat & WhatsApp',
                            timer: 2000,
                            showConfirmButton: false,
                            toast: true,
                            position: 'top-end'
                        });
                    } else {
                        Swal.fire({
                            icon: 'success',
                            title: 'Sent!',
                            text: 'File sent successfully',
                            timer: 2000,
                            showConfirmButton: false,
                            toast: true,
                            position: 'top-end'
                        });
                    }
                } else {
                    Swal.fire('Error', (response && response.message) || 'Failed to send file', 'error');
                }
            },
            error: function(xhr, status, error) {
                Swal.close();
                console.error('Upload error:', xhr, status, error);
                console.error('Response text:', xhr.responseText);
                console.error('Status code:', xhr.status);

                // Check if it's actually a successful response (200-299) that came through error handler
                if (xhr.status >= 200 && xhr.status < 300 && xhr.responseText) {
                    try {
                        const response = JSON.parse(xhr.responseText);
                        if (response.success === true && response.message) {
                            // File was actually uploaded successfully - handle it
                            appendMessage(response.message);
                            lastMessageId = response.message.id;
                            scrollToBottom();
                            Swal.fire({
                                icon: 'success',
                                title: 'Sent!',
                                text: 'File sent successfully',
                                timer: 2000,
                                showConfirmButton: false,
                                toast: true,
                                position: 'top-end'
                            });
                            return;
                        }
                    } catch (e) {
                        console.error('Failed to parse response:', e);
                    }
                }

                // Try to parse error response
                let errorMessage = 'Failed to upload file. Please try again.';
                if (xhr.responseText) {
                    try {
                        const response = JSON.parse(xhr.responseText);
                        if (response.message) {
                            errorMessage = response.message;
                        }
                    } catch (e) {
                        console.error('Failed to parse error response:', e);
                    }
                }
                Swal.fire('Error', errorMessage, 'error');
            }
        });
    }

    function sendLocation() {
        if (!navigator.geolocation) {
            Swal.fire('Error', 'Geolocation is not supported by your browser', 'error');
            return;
        }

        Swal.fire({
            title: 'Getting location...',
            html: 'Please wait',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        navigator.geolocation.getCurrentPosition(
            function(position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;

                Swal.fire({
                    title: 'Send your location?',
                    html: `
                    <div style="margin: 20px 0;">
                        <i class="fa fa-map-marker" style="font-size: 48px; color: #00a884;"></i>
                        <div style="margin-top: 10px; color: #666;">
                            Lat: ${lat.toFixed(6)}<br>
                            Lng: ${lng.toFixed(6)}
                        </div>
                    </div>
                `,
                    showCancelButton: true,
                    confirmButtonText: 'Send Location',
                    cancelButtonText: 'Cancel',
                    confirmButtonColor: '#00a884'
                }).then((result) => {
                    if (result.isConfirmed) {
                        const locationMessage = `📍 Location: https://www.google.com/maps?q=${lat},${lng}`;
                        document.getElementById('messageInput').value = locationMessage;
                        sendMessage();
                    }
                });
            },
            function(error) {
                Swal.fire('Error', 'Unable to get your location. Please enable location services.', 'error');
            }
        );
    }

    function showEmojiPicker() {
        const emojis = ['😀', '😂', '😍', '🤔', '👍', '👎', '❤️', '🎉', '🔥', '💯', '😢', '😡', '😴', '🤗', '👏', '🙏'];

        Swal.fire({
            title: 'Choose Emoji',
            html: `
            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; margin: 20px 0;">
                ${emojis.map(emoji => `<button class="emoji-btn" onclick="insertEmoji('${emoji}')" style="font-size: 24px; border: none; background: none; cursor: pointer; padding: 10px;">${emoji}</button>`).join('')}
            </div>
        `,
            showConfirmButton: false,
            showCancelButton: true,
            cancelButtonText: 'Close'
        });
    }

    function insertEmoji(emoji) {
        const input = document.getElementById('messageInput');
        if (input) {
            input.value += emoji;
            input.focus();
        }
        Swal.close();
    }

    let mediaRecorder = null;
    let audioChunks = [];
    let recordingInterval = null;
    let recordingSeconds = 0;

    function recordVoice() {
        if (!currentChatUserId) {
            Swal.fire('Error', 'Please select a chat first', 'error');
            return;
        }

        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            Swal.fire('Error', 'Voice recording is not supported by your browser', 'error');
            return;
        }

        navigator.mediaDevices.getUserMedia({
                audio: true
            })
            .then(stream => {
                startRecording(stream);
            })
            .catch(error => {
                Swal.fire('Error', 'Unable to access microphone. Please allow microphone access.', 'error');
            });
    }

    function startRecording(stream) {
        audioChunks = [];
        recordingSeconds = 0;

        mediaRecorder = new MediaRecorder(stream);

        mediaRecorder.ondataavailable = (event) => {
            audioChunks.push(event.data);
        };

        mediaRecorder.onstop = () => {
            const audioBlob = new Blob(audioChunks, {
                type: 'audio/webm'
            });
            stream.getTracks().forEach(track => track.stop());
            sendVoiceMessage(audioBlob);
        };

        mediaRecorder.start();

        // Show recording indicator
        document.getElementById('recordingIndicator').classList.add('active');

        // Update timer
        recordingInterval = setInterval(() => {
            recordingSeconds++;
            const minutes = Math.floor(recordingSeconds / 60);
            const seconds = recordingSeconds % 60;
            document.getElementById('recordingTime').textContent =
                `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        }, 1000);
    }

    function stopRecording() {
        if (mediaRecorder && mediaRecorder.state !== 'inactive') {
            mediaRecorder.stop();
            clearInterval(recordingInterval);
            document.getElementById('recordingIndicator').classList.remove('active');
        }
    }

    function cancelRecording() {
        if (mediaRecorder && mediaRecorder.state !== 'inactive') {
            mediaRecorder.stop();
            mediaRecorder.onstop = () => {
                mediaRecorder.stream.getTracks().forEach(track => track.stop());
            };
            audioChunks = [];
            clearInterval(recordingInterval);
            document.getElementById('recordingIndicator').classList.remove('active');
        }
    }

    function sendVoiceMessage(audioBlob) {
        const formData = new FormData();
        formData.append('voice', audioBlob, 'voice_message.webm');
        formData.append('receiver_id', currentChatUserId);
        formData.append('message', '🎤 Voice message');
        formData.append('_csrf', '<?= Yii::$app->request->getCsrfToken() ?>');

        // Show loading
        Swal.fire({
            title: 'Sending voice message...',
            html: 'Please wait',
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        $.ajax({
            url: 'index.php?r=chatting/upload-file',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                Swal.close();
                if (response.success) {
                    // Append message only once
                    appendMessage(response.message);
                    lastMessageId = response.message.id;
                    scrollToBottom();

                    // Show appropriate notification
                    if (response.whatsapp_enabled && response.whatsapp_sent) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Sent!',
                            html: '<i class="fa fa-whatsapp" style="color: #25d366; font-size: 24px;"></i><br>Voice message sent via Chat & WhatsApp',
                            timer: 2000,
                            showConfirmButton: false,
                            toast: true,
                            position: 'top-end'
                        });
                    } else {
                        Swal.fire({
                            icon: 'success',
                            title: 'Sent!',
                            text: 'Voice message sent successfully',
                            timer: 2000,
                            showConfirmButton: false,
                            toast: true,
                            position: 'top-end'
                        });
                    }
                } else {
                    Swal.fire('Error', response.message || 'Failed to send voice message', 'error');
                }
            },
            error: function() {
                Swal.close();
                Swal.fire('Error', 'Failed to send voice message. Please try again.', 'error');
            }
        });
    }

    function autoResize(textarea) {
        // Reset height to auto to get the correct scrollHeight
        textarea.style.height = '20px';

        // Calculate new height based on content
        let newHeight = textarea.scrollHeight;

        // Set max height (6 lines approximately)
        const maxHeight = 120;

        if (newHeight > maxHeight) {
            textarea.style.height = maxHeight + 'px';
            textarea.style.overflowY = 'auto';
        } else {
            textarea.style.height = newHeight + 'px';
            textarea.style.overflowY = 'hidden';
        }
    }

    // Close chat on mobile (back button functionality)
    function closeChat() {
        // Always work on mobile, but also allow on desktop if needed
        if (window.innerWidth <= 768) {
            // Show sidebar
            document.querySelector('.chat-sidebar').style.display = 'flex';

            // Hide chat window
            document.getElementById('chatWindow').classList.remove('active');

            // Reset current chat
            currentChatUserId = null;
            currentChatUserName = null;
            currentChatUserProfile = null;

            // Remove active state from contacts
            document.querySelectorAll('.chat-contact').forEach(c => c.classList.remove('active'));

            // Clear chat window and show empty state
            document.getElementById('chatWindow').innerHTML = `
                <div class="empty-chat">
                    <i class="fa fa-comments" style="color: #00a884;"></i>
                    <h2>Chat System</h2>
                    <p>Connect with your team instantly through our secure messaging platform.<br>
                        Send text messages, share files, voice notes, and stay connected in real-time.</p>
                </div>
            `;

            // Stop message polling
            if (messageCheckInterval) {
                clearInterval(messageCheckInterval);
                messageCheckInterval = null;
            }

            // Scroll to top of contacts list
            const contactsList = document.querySelector('.chat-contacts');
            if (contactsList) {
                contactsList.scrollTop = 0;
            }
        }
    }

    // Close dropdowns when clicking outside
    document.addEventListener('click', function(event) {
        if (!event.target.closest('.dropdown')) {
            document.querySelectorAll('.dropdown-content').forEach(dropdown => {
                dropdown.classList.remove('show');
            });
        }
    });

    // Handle window resize
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768) {
            // Desktop view - show both sidebar and chat window
            document.querySelector('.chat-sidebar').style.display = 'flex';
            if (currentChatUserId) {
                document.getElementById('chatWindow').classList.add('active');
            }
        } else {
            // Mobile view - show only one at a time
            if (currentChatUserId) {
                document.querySelector('.chat-sidebar').style.display = 'none';
                document.getElementById('chatWindow').classList.add('active');
            } else {
                document.querySelector('.chat-sidebar').style.display = 'flex';
                document.getElementById('chatWindow').classList.remove('active');
            }
        }
    });

    // Check for flash messages
    <?php if (Yii::$app->session->hasFlash('toast')): ?>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '<?= Yii::$app->session->getFlash('toast') ?>',
            timer: 3000,
            showConfirmButton: false
        });
    <?php endif; ?>

    // Initialize mobile view state
    $(document).ready(function() {
        // Set initial state for mobile
        if (window.innerWidth <= 768) {
            document.querySelector('.chat-sidebar').style.display = 'flex';
            document.getElementById('chatWindow').classList.remove('active');
        }
    });
</script>