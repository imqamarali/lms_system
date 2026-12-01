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

    // Apply meeting settings
    $meetingSettings = $settings ?? [];
    $muteOnEntry = ($meetingSettings['mute_on_entry'] ?? 0) == 1;
    $disableVideoOnEntry = ($meetingSettings['disable_video_on_entry'] ?? 0) == 1;
    $waitingRoomEnabled = ($meetingSettings['waiting_room'] ?? 0) == 1;
    $chatEnabled = ($meetingSettings['enable_chat'] ?? 1) == 1;
    $allowScreenShare = ($meetingSettings['allow_screen_share'] ?? 1) == 1;
    $screenSharePermission = $meetingSettings['screen_share_permission'] ?? 'all';
    $maxParticipants = $meetingSettings['max_participants'] ?? 100;
    $autoRecord = ($meetingSettings['auto_record'] ?? 0) == 1;
    $recordingMode = $meetingSettings['recording_mode'] ?? 'manual';
    $requirePassword = ($meetingSettings['require_password'] ?? 0) == 1;
    $meetingPassword = $meetingSettings['meeting_password'] ?? null;

    // Override initial states based on settings
    if (!$isHost && $muteOnEntry) {
        $canSpeak = false; // Mute non-host participants on entry
    }

    if (!$isHost && $disableVideoOnEntry) {
        $canShareVideo = false; // Disable video for non-host participants on entry
    }

    // Determine screen share permission based on role
    $canShareScreenBySetting = true;
    if (!$allowScreenShare) {
        $canShareScreenBySetting = false;
    } elseif ($screenSharePermission === 'host_only') {
        $canShareScreenBySetting = $isHost;
    } elseif ($screenSharePermission === 'host_and_teachers') {
        $canShareScreenBySetting = ($isHost || $userRole == 2); // role_id 2 = Teacher
    }

    // Combine individual permissions with settings-based permissions
    $canShareScreen = $canShareScreen && $canShareScreenBySetting;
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
        'myName' => $myName,
        'settings' => $meetingSettings
    ]) ?>





    <!-- Main Meeting Content Area -->
    <div class="meeting-content"
        style="display: flex; gap: 20px; height: calc(100vh - 300px); min-height: 500px; position: relative;">
        <!-- Notification Container -->
        <div id="notificationContainer"
            style="position: fixed; top: 20px; right: 20px; z-index: 10000; display: flex; flex-direction: column; gap: 8px;">
            <!-- Notifications will be dynamically added here -->
        </div>

        <!-- Video Grid Area -->
        <div id="videoArea" class="video-area"
            style="flex: 1; background: #202124; border-radius: 12px; position: relative; overflow: hidden; box-shadow: 0 1px 3px rgba(60,64,67,0.3), 0 4px 8px 3px rgba(60,64,67,0.15);">

            <!-- Joined Participants Overlay - Top Left -->
            <div id="joinedParticipantsOverlay" class="joined-participants-overlay"
                style="position: absolute; top: 16px; left: 16px; z-index: 1000; background: rgba(255,255,255,0.95); backdrop-filter: blur(10px); border-radius: 12px; padding: 12px 16px; box-shadow: 0 4px 16px rgba(0,0,0,0.15); border: 1px solid #e8eaed; min-width: 200px;">
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px;">
                    <div
                        style="width: 24px; height: 24px; background: #e3f2fd; border-radius: 6px; display: flex; align-items: center; justify-content: center;">
                        <i class="fa fa-users" style="color: #1976d2; font-size: 12px;"></i>
                    </div>
                    <span style="font-size: 13px; font-weight: 600; color: #202124;">Joined Participants</span>
                    <span id="joinedCount"
                        style="font-size: 11px; color: #5f6368; background: #e8eaed; padding: 2px 8px; border-radius: 10px; margin-left: auto;">0</span>
                </div>
                <div id="joinedAvatarsContainer" class="joined-avatars"
                    style="display: flex; flex-wrap: wrap; gap: 8px; align-items: center;">
                    <!-- Joined participants will be dynamically added here -->
                    <div id="noParticipants" style="font-size: 12px; color: #5f6368; font-style: italic;">
                        Waiting for participants...
                    </div>
                </div>
            </div>

            <!-- Video Grid Container -->
            <div id="videoGrid" class="video-grid"
                style="width: 100%; height: 100%; display: grid; gap: 8px; padding: 8px; box-sizing: border-box;">
                <!-- Video streams will be added here dynamically -->
            </div>

            <!-- Connection Status -->
            <div id="connectionStatus" class="connection-status"
                style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center; color: white; display: none;">
                <i class="fa fa-circle-o-notch fa-spin" style="font-size: 48px; margin-bottom: 16px;"></i>
                <div style="font-size: 18px; font-weight: 500;">Connecting to meeting...</div>
                <div style="font-size: 14px; color: #9aa0a6; margin-top: 8px;">Please wait</div>
            </div>

            <!-- Recording Indicator -->
            <div id="recordingIndicator" class="recording-indicator"
                style="display: none; position: absolute; top: 16px; right: 16px; z-index: 1001; background: rgba(234, 67, 53, 0.95); color: white; padding: 10px 18px; border-radius: 24px; font-size: 14px; font-weight: 600; box-shadow: 0 4px 16px rgba(234,67,53,0.5); animation: pulse 2s ease-in-out infinite; align-items: center; gap: 8px;">
                <i class="fa fa-circle"
                    style="color: white; font-size: 10px; animation: blink 1s ease-in-out infinite;"></i>
                <span style="letter-spacing: 0.5px;">REC</span>
                <span id="recordingTimer"
                    style="font-family: 'SF Mono', Monaco, monospace; font-weight: 500;">00:00</span>
            </div>

            <!-- Waiting Room Overlay -->
            <div id="waitingRoom" class="waiting-room-overlay"
                style="display: none; position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.95); z-index: 2000; flex-direction: column; align-items: center; justify-content: center; color: white;">
                <div class="waiting-spinner" style="margin-bottom: 24px;">
                    <i class="fa fa-circle-o-notch fa-spin" style="font-size: 64px; color: #fbbc04;"></i>
                </div>
                <h2 style="font-size: 28px; font-weight: 600; margin-bottom: 16px; text-align: center;">Waiting for Host
                </h2>
                <p style="font-size: 18px; color: #9aa0a6; margin-bottom: 8px; text-align: center;">The meeting will
                    start when the host joins</p>
                <p style="font-size: 14px; color: #5f6368; text-align: center; margin-top: 24px;">
                    <i class="fa fa-users" style="margin-right: 8px;"></i>Please wait, you'll be admitted automatically
                </p>
            </div>

            <!-- Password Protection Overlay -->
            <div id="passwordOverlay" class="password-overlay"
                style="display: none; position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(135deg, rgba(26,115,232,0.95) 0%, rgba(103,58,183,0.95) 100%); z-index: 3000; flex-direction: column; align-items: center; justify-content: center; color: white;">
                <div
                    style="background: white; padding: 40px; border-radius: 16px; box-shadow: 0 8px 32px rgba(0,0,0,0.3); max-width: 450px; width: 90%; text-align: center;">
                    <div
                        style="width: 64px; height: 64px; background: linear-gradient(135deg, #1a73e8 0%, #673ab7 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px;">
                        <i class="fa fa-lock" style="font-size: 28px; color: white;"></i>
                    </div>
                    <h2 style="font-size: 24px; font-weight: 600; margin-bottom: 12px; color: #202124;">Password
                        Protected</h2>
                    <p style="font-size: 14px; color: #5f6368; margin-bottom: 24px;">This meeting requires a password to
                        join</p>

                    <div style="margin-bottom: 20px;">
                        <input type="password" id="meetingPasswordInput" placeholder="Enter meeting password"
                            style="width: 100%; padding: 14px 16px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 16px; outline: none; transition: border-color 0.2s; box-sizing: border-box;"
                            onkeypress="if(event.key==='Enter') verifyMeetingPassword()"
                            onfocus="this.style.borderColor='#1a73e8'" onblur="this.style.borderColor='#e0e0e0'">
                        <div id="passwordError"
                            style="display: none; color: #ea4335; font-size: 13px; margin-top: 8px; text-align: left;">
                            <i class="fa fa-exclamation-circle"></i> <span id="passwordErrorText"></span>
                        </div>
                    </div>

                    <button id="verifyPasswordBtn" onclick="verifyMeetingPassword()"
                        style="width: 100%; padding: 14px; background: linear-gradient(135deg, #1a73e8 0%, #673ab7 100%); color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; transition: all 0.2s; box-shadow: 0 2px 8px rgba(26,115,232,0.3);"
                        onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(26,115,232,0.4)'"
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(26,115,232,0.3)'">
                        <i class="fa fa-unlock-alt"></i> Join Meeting
                    </button>

                    <a href="index.php?r=onlineclass/index"
                        style="display: inline-block; margin-top: 16px; color: #5f6368; font-size: 14px; text-decoration: none; transition: color 0.2s;"
                        onmouseover="this.style.color='#202124'" onmouseout="this.style.color='#5f6368'">
                        <i class="fa fa-arrow-left"></i> Back to Meetings
                    </a>
                </div>
            </div>
        </div>

        <!-- Chat Panel -->
        <div id="chatPanel" class="chat-panel"
            style="display:none; width: 350px; background: #ffffff; border-radius: 12px; box-shadow: 0 1px 3px rgba(60,64,67,0.3), 0 4px 8px 3px rgba(60,64,67,0.15); border: 1px solid #dadce0; display: <?= $chatEnabled ? 'flex' : 'none' ?>; flex-direction: column; overflow: hidden; transition: all 0.3s ease;">
            <!-- Chat Header -->
            <div class="chat-header"
                style="padding: 16px 20px; border-bottom: 1px solid #e8eaed; background: linear-gradient(135deg, #1a73e8 0%, #4285f4 100%);">
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <h3
                        style="margin: 0; font-size: 16px; font-weight: 600; color: white; display: flex; align-items: center; gap: 8px;">
                        <i class="fa fa-comments" style="color: white;"></i>
                        Meeting Chat
                    </h3>
                    <button onclick="toggleChatPanel()"
                        style="background: rgba(255,255,255,0.2); border: none; cursor: pointer; padding: 6px 10px; color: white; transition: all 0.2s; border-radius: 4px; font-size: 11px; font-weight: 500;"
                        onmouseover="this.style.backgroundColor='rgba(255,255,255,0.3)'"
                        onmouseout="this.style.backgroundColor='rgba(255,255,255,0.2)'">
                        <i class="fa fa-times" style="font-size: 12px;"></i>
                    </button>
                </div>
            </div>

            <!-- Chat Messages -->
            <div id="chatMessages" class="chat-messages"
                style="flex: 1; overflow-y: auto; padding: 16px 20px; display: flex; flex-direction: column; gap: 4px; min-height: 300px; background: white;">
                <!-- Messages will be dynamically added here -->
            </div>

            <!-- Chat Input -->
            <div class="chat-input-container"
                style="padding: 16px 20px; border-top: 1px solid #e8eaed; background: #f8f9fa;">
                <div style="display: flex; gap: 8px; align-items: flex-end;">
                    <div style="flex: 1; position: relative;">
                        <textarea id="chatInput" placeholder="Type a message..." rows="1"
                            style="width: 100%; padding: 10px 12px; border: 1px solid #dadce0; border-radius: 8px; font-size: 14px; resize: none; font-family: inherit; box-sizing: border-box; max-height: 120px; transition: border-color 0.2s;"
                            onkeypress="handleChatKeyPress(event)"
                            oninput="autoResizeTextarea(this); updateCharCount(this);"></textarea>
                        <div style="display: flex; justify-content: space-between; margin-top: 4px; padding: 0 2px;">
                            <span id="charCount" style="font-size: 11px; color: #5f6368;">0/1000</span>
                        </div>
                    </div>
                    <button id="sendChatBtn" onclick="sendChatMessage()"
                        style="padding: 10px 16px; background: #1a73e8; color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 14px; font-weight: 500; transition: all 0.2s; box-shadow: 0 1px 3px rgba(0,0,0,0.2); min-width: 70px;"
                        onmouseover="this.style.backgroundColor='#1557b0'"
                        onmouseout="this.style.backgroundColor='#1a73e8'">
                        <i class="fa fa-paper-plane"></i> Send
                    </button>
                </div>
            </div>
        </div>

        <!-- Transcription Panel -->
        <div id="transcriptionPanel" class="transcription-panel"
            style="width: 350px; background: #ffffff; border-radius: 12px; box-shadow: 0 1px 3px rgba(60,64,67,0.3), 0 4px 8px 3px rgba(60,64,67,0.15); border: 1px solid #dadce0; display: none; flex-direction: column; overflow: hidden; transition: all 0.3s ease;">
            <!-- Transcription Header -->
            <div class="transcription-header"
                style="padding: 16px 20px; border-bottom: 1px solid #e8eaed; background: linear-gradient(135deg, #1a73e8 0%, #4285f4 100%);">
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <h3
                        style="margin: 0; font-size: 16px; font-weight: 600; color: white; display: flex; align-items: center; gap: 8px;">
                        <i class="fa fa-microphone" style="color: white;"></i>
                        Auto Transcription
                    </h3>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <div class="transcription-status" id="transcriptionStatus"
                            style="display: flex; align-items: center; gap: 6px;">
                            <span class="status-indicator" id="statusIndicator"
                                style="width: 10px; height: 10px; border-radius: 50%; background: #ccc;"></span>
                            <span id="statusText" style="font-size: 11px; color: white; font-weight: 500;">Ready</span>
                        </div>
                        <button onclick="toggleTranscriptionPanel()"
                            style="background: rgba(255,255,255,0.2); border: none; cursor: pointer; padding: 6px 10px; color: white; transition: all 0.2s; border-radius: 4px; font-size: 11px; font-weight: 500;"
                            onmouseover="this.style.backgroundColor='rgba(255,255,255,0.3)'"
                            onmouseout="this.style.backgroundColor='rgba(255,255,255,0.2)'">
                            <i class="fa fa-times" style="font-size: 12px;"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Transcription Controls -->
            <div class="transcription-controls-bar"
                style="padding: 12px 20px; border-bottom: 1px solid #e8eaed; background: #f8f9fa;">
                <div style="display: flex; gap: 8px; align-items: center; justify-content: space-between;">
                    <div style="display: flex; gap: 8px;">
                        <button id="toggleTranscriptionBtn" onclick="toggleMeetingTranscription()"
                            style="padding: 8px 16px; background: #34a853; color: white; border: none; border-radius: 20px; cursor: pointer; font-size: 12px; font-weight: 500; transition: all 0.2s; box-shadow: 0 1px 3px rgba(0,0,0,0.2);"
                            onmouseover="this.style.backgroundColor='#2d9248'"
                            onmouseout="this.style.backgroundColor='#34a853'">
                            <i class="fa fa-play"></i> Start
                        </button>
                        <button onclick="clearMeetingTranscription()"
                            style="padding: 8px 16px; background: #ea4335; color: white; border: none; border-radius: 20px; cursor: pointer; font-size: 12px; font-weight: 500; transition: all 0.2s; box-shadow: 0 1px 3px rgba(0,0,0,0.2);"
                            onmouseover="this.style.backgroundColor='#d33828'"
                            onmouseout="this.style.backgroundColor='#ea4335'">
                            <i class="fa fa-trash"></i> Clear
                        </button>
                    </div>
                    <button onclick="saveTranscription()"
                        style="padding: 8px 16px; background: #1a73e8; color: white; border: none; border-radius: 20px; cursor: pointer; font-size: 12px; font-weight: 500; transition: all 0.2s; box-shadow: 0 1px 3px rgba(0,0,0,0.2);"
                        onmouseover="this.style.backgroundColor='#1557b0'"
                        onmouseout="this.style.backgroundColor='#1a73e8'">
                        <i class="fa fa-save"></i> Save
                    </button>
                </div>
            </div>

            <!-- Transcription Content -->
            <div id="transcriptionContent" class="transcription-content"
                style="flex: 1; overflow-y: auto; padding: 16px 20px; display: flex; flex-direction: column; gap: 8px; min-height: 400px; background: white;">
                <div class="no-transcription"
                    style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%; text-align: center; color: #5f6368;">
                    <i class="fa fa-microphone fa-3x" style="margin-bottom: 16px; color: #dadce0;"></i>
                    <p style="margin: 0; font-size: 14px; font-weight: 500;">Meeting transcription is ready</p>
                    <p style="margin: 8px 0 0 0; font-size: 12px; color: #9aa0a6;">Click "Start" to begin transcribing
                    </p>
                </div>
            </div>

            <!-- Transcription Footer Info -->
            <div class="transcription-footer"
                style="padding: 12px 20px; border-top: 1px solid #e8eaed; background: #f8f9fa;">
                <div
                    style="display: flex; align-items: center; justify-content: space-between; font-size: 11px; color: #5f6368;">
                    <span><i class="fa fa-info-circle"></i> Auto-saves every 30s</span>
                    <span id="transcriptionWordCount">0 words</span>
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

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.7;
            }
        }

        @keyframes blink {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.3;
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

        /* Video Grid Styles */
        .video-grid {
            display: grid;
            grid-auto-rows: 1fr;
            gap: 12px;
            padding: 12px;
            align-items: stretch;
        }

        /* Default grid layout */
        .video-grid {
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        }

        /* Specific layouts for different participant counts */
        .video-grid[data-participants="1"] {
            grid-template-columns: 1fr !important;
            grid-template-rows: 1fr;
        }

        .video-grid[data-participants="2"] {
            grid-template-columns: repeat(2, 1fr) !important;
            grid-template-rows: 1fr;
        }

        .video-grid[data-participants="3"],
        .video-grid[data-participants="4"] {
            grid-template-columns: repeat(2, 1fr) !important;
            grid-template-rows: repeat(2, 1fr);
        }

        .video-grid[data-participants="5"],
        .video-grid[data-participants="6"] {
            grid-template-columns: repeat(3, 1fr) !important;
            grid-template-rows: repeat(2, 1fr);
        }

        .video-grid[data-participants="7"],
        .video-grid[data-participants="8"],
        .video-grid[data-participants="9"] {
            grid-template-columns: repeat(3, 1fr) !important;
            grid-template-rows: repeat(3, 1fr);
        }

        .video-grid[data-participants="10"],
        .video-grid[data-participants="11"],
        .video-grid[data-participants="12"] {
            grid-template-columns: repeat(4, 1fr) !important;
            grid-template-rows: repeat(3, 1fr);
        }

        .video-grid[data-participants="13"],
        .video-grid[data-participants="14"],
        .video-grid[data-participants="15"],
        .video-grid[data-participants="16"] {
            grid-template-columns: repeat(4, 1fr) !important;
            grid-template-rows: repeat(4, 1fr);
        }

        .video-container-item {
            position: relative;
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
            border-radius: 12px;
            overflow: hidden;
            min-height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .video-container-item:hover {
            transform: scale(1.02);
            box-shadow: 0 4px 16px rgba(26, 115, 232, 0.3);
            z-index: 10;
        }

        .video-container-item video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            background: #000;
        }

        .video-container-item.screen-share video {
            object-fit: contain;
        }

        .participant-name-overlay {
            position: absolute;
            bottom: 8px;
            left: 8px;
            background: rgba(0, 0, 0, 0.7);
            color: white;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 13px;
            font-weight: 500;
            z-index: 10;
            backdrop-filter: blur(4px);
        }

        .video-status-indicators {
            position: absolute;
            top: 8px;
            right: 8px;
            display: flex;
            gap: 4px;
            z-index: 10;
        }

        .status-icon {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(52, 168, 83, 0.9);
            backdrop-filter: blur(4px);
        }

        .status-icon.audio-off,
        .status-icon.video-off {
            background: rgba(234, 67, 53, 0.9);
        }

        .status-icon i {
            font-size: 12px;
            color: white;
        }

        .participant-avatar-placeholder {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            font-weight: 600;
            color: white;
        }

        /* Joined Participants Styles */
        .joined-participants-overlay {
            font-family: 'Google Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            animation: fadeInDown 0.3s ease;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .joined-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #ffffff;
            position: relative;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            will-change: transform;
        }

        .joined-avatar:hover {
            transform: scale(1.15);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            z-index: 1000 !important;
        }

        .joined-avatar span {
            color: white;
            font-size: 13px;
            font-weight: 600;
        }

        .joined-avatar .status-dot {
            position: absolute;
            bottom: 0;
            right: 0;
            width: 10px;
            height: 10px;
            background: #34a853;
            border-radius: 50%;
            border: 2px solid white;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
        }

        .joined-avatar .host-badge {
            position: absolute;
            top: -2px;
            right: -2px;
            width: 14px;
            height: 14px;
            background: #fbbc04;
            border-radius: 50%;
            border: 2px solid white;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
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
        @media (max-width: 1024px) {
            .meeting-content {
                flex-direction: column !important;
                height: auto !important;
            }

            .video-area {
                min-height: 400px;
            }

            .chat-panel {
                width: 100% !important;
                max-height: 400px;
            }

            .joined-participants-overlay {
                top: 8px !important;
                left: 8px !important;
                padding: 8px 12px !important;
                min-width: 150px !important;
            }

            .video-grid {
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)) !important;
            }
        }

        @media (max-width: 768px) {
            .meeting-content {
                padding: 10px;
                flex-direction: column !important;
            }

            .video-area {
                min-height: 300px;
            }

            .chat-panel {
                max-width: 100% !important;
                width: 100% !important;
            }

            .video-container-item {
                min-height: 150px;
            }

            .participant-avatar-placeholder {
                width: 80px !important;
                height: 80px !important;
                font-size: 32px !important;
            }

            .joined-avatar {
                width: 28px !important;
                height: 28px !important;
            }

            .joined-avatar span {
                font-size: 11px !important;
            }
        }

        /* Chat panel collapsed */
        #chatPanel.collapsed {
            width: 0 !important;
            padding: 0 !important;
            opacity: 0;
            overflow: hidden;
        }

        /* Password input shake animation */
        @keyframes shake {

            0%,
            100% {
                transform: translateX(0);
            }

            10%,
            30%,
            50%,
            70%,
            90% {
                transform: translateX(-10px);
            }

            20%,
            40%,
            60%,
            80% {
                transform: translateX(10px);
            }
        }

        /* Password overlay animation */
        #passwordOverlay {
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/peerjs@1.5.2/dist/peerjs.min.js"></script>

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

                // Meeting settings (loaded from database)
                const MEETING_SETTINGS = {
                    muteOnEntry: <?= $muteOnEntry ? 'true' : 'false' ?>,
                    disableVideoOnEntry: <?= $disableVideoOnEntry ? 'true' : 'false' ?>,
                    waitingRoomEnabled: <?= $waitingRoomEnabled ? 'true' : 'false' ?>,
                    chatEnabled: <?= $chatEnabled ? 'true' : 'false' ?>,
                    allowScreenShare: <?= $allowScreenShare ? 'true' : 'false' ?>,
                    screenSharePermission: '<?= $screenSharePermission ?>',
                    maxParticipants: <?= $maxParticipants ?>,
                    autoRecord: <?= $autoRecord ? 'true' : 'false' ?>,
                    recordingMode: '<?= $recordingMode ?>',
                    requirePassword: <?= $requirePassword ? 'true' : 'false' ?>,
                    meetingPassword: <?= $meetingPassword ? "'" . Html::encode($meetingPassword) . "'" : 'null' ?>
                };

                console.log('📋 Meeting Settings Loaded:', MEETING_SETTINGS);

                // Password verification status
                let isPasswordVerified = <?= $requirePassword ? 'false' : 'true' ?>; // Skip if no password required
                let hostHasLeft = false; // Track if host has left the meeting

                // Password verification function
                window.verifyMeetingPassword = async function() {
                    const passwordInput = document.getElementById('meetingPasswordInput');
                    const verifyBtn = document.getElementById('verifyPasswordBtn');
                    const errorDiv = document.getElementById('passwordError');
                    const errorText = document.getElementById('passwordErrorText');

                    if (!passwordInput || !verifyBtn) return;

                    const password = passwordInput.value.trim();

                    if (!password) {
                        errorText.textContent = 'Please enter the meeting password';
                        errorDiv.style.display = 'block';
                        passwordInput.focus();
                        return;
                    }

                    // Show loading state
                    const originalText = verifyBtn.innerHTML;
                    verifyBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Verifying...';
                    verifyBtn.disabled = true;
                    errorDiv.style.display = 'none';

                    try {
                        const response = await fetch('index.php?r=onlineclass/verifypassword', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/x-www-form-urlencoded',
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            body: new URLSearchParams({
                                meeting_id: meetingId,
                                password: password,
                                _csrf: '<?= $csrfToken ?>'
                            })
                        });

                        const data = await response.json();

                        if (data.success) {
                            isPasswordVerified = true;
                            console.log('✅ Password verified successfully');

                            // Hide password overlay with animation
                            const overlay = document.getElementById('passwordOverlay');
                            if (overlay) {
                                overlay.style.opacity = '0';
                                overlay.style.transition = 'opacity 0.3s ease';
                                setTimeout(() => {
                                    overlay.style.display = 'none';
                                }, 300);
                            }

                            // Show success notification
                            window.showNotification('Password verified - joining meeting...', 'info', 2000);

                            // Initialize WebRTC now
                            setTimeout(() => {
                                initializeWebRTC();
                            }, 500);

                        } else {
                            // Show error
                            errorText.textContent = data.message || 'Incorrect password';
                            errorDiv.style.display = 'block';
                            passwordInput.value = '';
                            passwordInput.focus();

                            // Shake animation
                            passwordInput.style.animation = 'shake 0.5s';
                            setTimeout(() => {
                                passwordInput.style.animation = '';
                            }, 500);
                        }

                    } catch (error) {
                        console.error('Error verifying password:', error);
                        errorText.textContent = 'Error verifying password. Please try again.';
                        errorDiv.style.display = 'block';
                    } finally {
                        verifyBtn.innerHTML = originalText;
                        verifyBtn.disabled = false;
                    }
                };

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
                    // Check if chat is enabled
                    if (!MEETING_SETTINGS.chatEnabled) {
                        window.showNotification('Chat is disabled for this meeting', 'error', 2000);
                        return;
                    }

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
                    // Skip chat initialization if chat is disabled
                    if (!MEETING_SETTINGS.chatEnabled) {
                        console.log('💬 Chat is disabled for this meeting - skipping initialization');
                        return;
                    }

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

                // ========== WebRTC Functionality ==========

                // WebRTC Variables
                let webrtcMeeting = null;
                let joinedParticipants = new Map(); // Store joined participants
                let participantStreams = new Map(); // Store participant video streams
                let activeCalls = new Map(); // Store active peer calls
                let waitingParticipants = new Map(); // Store waiting participants
                let isWebRTCInitialized = false;
                let participantCheckInterval = null;
                let currentPeerId = 'peer_' + userId + '_' + Date.now(); // Consistent peer ID for this session
                let localStream = null;
                let screenStream = null;

                // Apply settings: Initial mic/video state based on meeting settings
                let isMicOn = <?= $canSpeak ? 'true' : 'false' ?>; // Respect mute_on_entry setting
                let isVideoOn = <?= $canShareVideo ? 'true' : 'false' ?>; // Respect disable_video_on_entry setting
                let isScreenSharing = false;
                let peer = null; // PeerJS instance

                // Recording Variables
                let isRecording = false;
                let mediaRecorder = null;
                let recordedChunks = [];
                let recordingStartTime = null;
                let recordingInterval = null;
                let isHost = <?= $isHost ? 'true' : 'false' ?>;

                // Configuration: Use waiting room setting from database
                const ENABLE_WAITING_ROOM = MEETING_SETTINGS.waitingRoomEnabled;

                // Participant colors (same as meeting header)
                const participantColors = ['#1a73e8', '#34a853', '#ea4335', '#fbbc04', '#9c27b0', '#ff5722'];

                // Initialize WebRTC
                async function initializeWebRTC() {
                    if (isWebRTCInitialized) return;

                    // Check password verification if required
                    if (MEETING_SETTINGS.requirePassword && !isPasswordVerified && !isHost) {
                        console.log('🔒 Password required - showing password overlay');
                        const passwordOverlay = document.getElementById('passwordOverlay');
                        if (passwordOverlay) {
                            passwordOverlay.style.display = 'flex';
                            // Focus on password input
                            setTimeout(() => {
                                const passwordInput = document.getElementById('meetingPasswordInput');
                                if (passwordInput) passwordInput.focus();
                            }, 300);
                        }
                        return; // Stop initialization until password is verified
                    }

                    try {
                        console.log('🚀 Initializing WebRTC system with PeerJS...');

                        // Show connection status
                        showConnectionStatus(true);

                        // Get local media stream (camera and microphone)
                        await getLocalMediaStream();

                        // Initialize PeerJS
                        await initializePeerJS();

                        // Register current user as active participant
                        await registerCurrentUser();

                        // Mark current user as joined immediately
                        addJoinedParticipant({
                            id: userId,
                            name: userName,
                            isHost: <?= $isHost ? 'true' : 'false' ?>,
                            isCurrentUser: true,
                            videoEnabled: isVideoOn,
                            audioEnabled: isMicOn,
                            peerId: currentPeerId
                        }, true); // silent = true

                        // Add local video to grid immediately
                        console.log('Adding local video to grid...');
                        addVideoToGrid(userId, userName, localStream, true, isMicOn, isVideoOn);

                        // Start checking for other participants
                        participantCheckInterval = setInterval(checkParticipantStatus, 3000);

                        // Start heartbeat to keep user active
                        startHeartbeat();

                        // Initial check for other participants (and connect to them)
                        await checkParticipantStatus();

                        // Make sure video grid is visible
                        const videoGrid = document.getElementById('videoGrid');
                        if (videoGrid) {
                            videoGrid.style.display = 'grid';
                            console.log(`📺 Video grid visible with ${videoGrid.children.length} videos`);
                        }

                        // Hide connection status
                        showConnectionStatus(false);

                        isWebRTCInitialized = true;
                        console.log('✅ WebRTC initialized successfully');
                        console.log(`👥 Total participants: ${joinedParticipants.size}`);

                        // Auto-start recording based on settings
                        if (isHost && MEETING_SETTINGS.autoRecord && MEETING_SETTINGS.recordingMode !== 'disabled') {
                            console.log('🎬 Host detected - Auto-recording enabled in settings');
                            console.log('   Starting recording in 3 seconds...');
                            setTimeout(() => {
                                startRecording().catch(err => {
                                    console.log('Recording not started (user may have cancelled):', err
                                        .message);
                                });
                            }, 3000);
                        } else if (isHost && MEETING_SETTINGS.recordingMode === 'disabled') {
                            console.log('⚠️ Recording is disabled for this meeting (recording_mode = disabled)');
                        } else if (ENABLE_WAITING_ROOM) {
                            // Non-host: Check if host has joined (waiting room enabled)
                            console.log('🔍 Waiting room enabled - checking if host has joined...');
                            checkRecordingStatus();
                        } else {
                            console.log('⚠️ Waiting room disabled - allowing immediate join');
                        }

                        window.showNotification('Connected to meeting', 'info', 2000);

                        // Show comprehensive welcome message with active settings
                        setTimeout(() => {
                            let settingsInfo = [];
                            let settingsDetails = [];

                            // Collect active settings info
                            if (MEETING_SETTINGS.muteOnEntry && !isHost) {
                                settingsInfo.push('🔇 Muted on entry');
                                settingsDetails.push('You joined with microphone muted');
                            }
                            if (MEETING_SETTINGS.disableVideoOnEntry && !isHost) {
                                settingsInfo.push('📴 Video disabled');
                                settingsDetails.push('Camera is off by default');
                            }
                            if (MEETING_SETTINGS.waitingRoomEnabled && !isHost) {
                                settingsInfo.push('🚪 Waiting room');
                                settingsDetails.push('You may need to wait for host approval');
                            }
                            if (MEETING_SETTINGS.recordingMode === 'auto' || MEETING_SETTINGS.autoRecord) {
                                settingsInfo.push('🎬 Auto-recording');
                                settingsDetails.push('This meeting will be automatically recorded');
                            } else if (MEETING_SETTINGS.recordingMode === 'disabled') {
                                settingsDetails.push('Recording is disabled for this meeting');
                            }
                            if (!MEETING_SETTINGS.chatEnabled) {
                                settingsInfo.push('💬 No chat');
                                settingsDetails.push('Chat feature is disabled');
                            }
                            if (!MEETING_SETTINGS.allowScreenShare) {
                                settingsDetails.push('Screen sharing is disabled');
                            } else if (MEETING_SETTINGS.screenSharePermission === 'host_only') {
                                settingsDetails.push('Only host can share screen');
                            } else if (MEETING_SETTINGS.screenSharePermission === 'host_and_teachers') {
                                settingsDetails.push('Only host and teachers can share screen');
                            }
                            if (MEETING_SETTINGS.maxParticipants < 100) {
                                settingsDetails.push(
                                    `Max ${MEETING_SETTINGS.maxParticipants} participants allowed`);
                            }

                            // Log all active settings
                            if (settingsInfo.length > 0) {
                                console.log('ℹ️ Active meeting settings:', settingsInfo.join(', '));
                            }
                            if (settingsDetails.length > 0) {
                                console.log('📋 Meeting policies:', settingsDetails.join(' | '));
                            }

                            // Show SweetAlert with settings summary for non-host users
                            if (!isHost && settingsDetails.length > 0 && typeof Swal !== 'undefined') {
                                Swal.fire({
                                    icon: 'info',
                                    title: 'Meeting Policies',
                                    html: '<div style="text-align: left; font-size: 14px;"><ul style="margin: 10px 0; padding-left: 20px;">' +
                                        settingsDetails.map(s => '<li style="margin: 5px 0;">' + s +
                                            '</li>').join('') +
                                        '</ul></div>',
                                    timer: 6000,
                                    timerProgressBar: true,
                                    showConfirmButton: true,
                                    confirmButtonText: 'Got it!',
                                    position: 'top-end',
                                    toast: false,
                                    width: '400px'
                                });
                            }
                        }, 3000);

                    } catch (error) {
                        console.error('❌ WebRTC initialization error:', error);
                        showConnectionStatus(false);
                        window.showNotification('Failed to connect: ' + error.message, 'error', 4000);
                    }
                }

                // Check if recording has started (for non-host participants)
                async function checkRecordingStatus() {
                    try {
                        console.log('🔍 Checking if host has joined for room:', roomCode);

                        const response = await fetch(`index.php?r=onlineclass/checkrecordingstatus&room=${roomCode}`, {
                            method: 'GET',
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        });

                        if (response.ok) {
                            const data = await response.json();
                            console.log('📡 Host status response:', data);

                            if (data.success && !data.host_joined) {
                                // Show waiting room - host hasn't joined yet
                                showWaitingRoom(true);
                                console.log('⏳ Host not present yet - showing waiting room...');

                                // Poll for host status
                                const checkInterval = setInterval(async () => {
                                    console.log('🔄 Polling for host presence...');

                                    try {
                                        const resp = await fetch(
                                            `index.php?r=onlineclass/checkrecordingstatus&room=${roomCode}`
                                        );
                                        const result = await resp.json();
                                        console.log('  Poll result:', result);

                                        if (result.success && result.host_joined) {
                                            clearInterval(checkInterval);
                                            showWaitingRoom(false);
                                            console.log('✅ Host has joined - entering meeting now');
                                            window.showNotification('Host has joined - entering meeting',
                                                'info', 2000);
                                        }
                                    } catch (err) {
                                        console.warn('  Poll error:', err);
                                    }
                                }, 2000);
                            } else if (data.success && data.host_joined) {
                                console.log('✅ Host already present - joining immediately');
                            }
                        } else {
                            console.warn('Failed to check host status:', response.status);
                        }
                    } catch (error) {
                        console.warn('Error checking host status:', error);
                    }
                }

                // Show/hide waiting room
                function showWaitingRoom(show) {
                    const waitingRoom = document.getElementById('waitingRoom');
                    if (waitingRoom) {
                        waitingRoom.style.display = show ? 'flex' : 'none';
                    }
                }

                // Initialize PeerJS connection
                async function initializePeerJS() {
                    return new Promise((resolve, reject) => {
                        try {
                            console.log('🔗 Initializing PeerJS with ID:', currentPeerId);

                            peer = new Peer(currentPeerId, {
                                debug: 2, // Enable logging
                                config: {
                                    iceServers: [{
                                            urls: 'stun:stun.l.google.com:19302'
                                        },
                                        {
                                            urls: 'stun:stun1.l.google.com:19302'
                                        }
                                    ]
                                }
                            });

                            peer.on('open', (id) => {
                                console.log('✅ PeerJS connection opened with ID:', id);
                                resolve();
                            });

                            peer.on('error', (error) => {
                                console.error('❌ PeerJS error:', error);
                                // Don't reject, just log - we can still work
                            });

                            // Handle incoming calls
                            peer.on('call', (call) => {
                                console.log('📞 Incoming call from:', call.peer);

                                // Answer the call with our local stream
                                const streamToSend = isScreenSharing ? screenStream : localStream;
                                call.answer(streamToSend);

                                // Store the call
                                activeCalls.set(call.peer, call);

                                // When we receive their stream
                                call.on('stream', (remoteStream) => {
                                    console.log('📺 Received stream from:', call.peer);

                                    // Find participant by peer ID
                                    const participant = findParticipantByPeerId(call.peer);
                                    if (participant) {
                                        // Store the stream
                                        participantStreams.set(participant.id, remoteStream);

                                        // Display their video with actual stream
                                        addVideoToGrid(participant.id, participant.name,
                                            remoteStream, false, participant.audioEnabled,
                                            participant.videoEnabled);

                                        window.showNotification(
                                            `Now viewing ${participant.name}'s video`,
                                            'info', 2000);
                                    }
                                });

                                call.on('close', () => {
                                    console.log('Call closed from:', call.peer);
                                    activeCalls.delete(call.peer);
                                });
                            });

                            // Timeout if connection doesn't open
                            setTimeout(() => {
                                if (!peer || !peer.id) {
                                    console.warn('⚠️ PeerJS connection timeout');
                                }
                                resolve(); // Resolve anyway to continue
                            }, 5000);

                        } catch (error) {
                            console.error('❌ PeerJS initialization error:', error);
                            resolve(); // Continue anyway
                        }
                    });
                }

                // Find participant by peer ID
                function findParticipantByPeerId(peerId) {
                    for (const [id, participant] of joinedParticipants.entries()) {
                        if (participant.peerId === peerId) {
                            return {
                                id,
                                ...participant
                            };
                        }
                    }
                    return null;
                }

                // Call a remote participant
                async function callParticipant(participant) {
                    if (!peer || !participant.peerId || participant.isCurrentUser) {
                        return;
                    }

                    // Don't call if already connected
                    if (activeCalls.has(participant.peerId)) {
                        console.log(`Already connected to ${participant.name}`);
                        return;
                    }

                    try {
                        console.log(`📞 Calling ${participant.name} (Peer: ${participant.peerId})...`);

                        const streamToSend = isScreenSharing ? screenStream : localStream;
                        const call = peer.call(participant.peerId, streamToSend);

                        if (!call) {
                            console.warn(`Failed to initiate call to ${participant.name}`);
                            return;
                        }

                        // Store the call
                        activeCalls.set(participant.peerId, call);

                        // When we receive their stream
                        call.on('stream', (remoteStream) => {
                            console.log(`✅ Received video stream from ${participant.name}`);

                            // Store the stream
                            participantStreams.set(participant.id, remoteStream);

                            // Display their actual video stream
                            addVideoToGrid(participant.id, participant.name, remoteStream, false, participant
                                .audioEnabled, participant.videoEnabled);

                            window.showNotification(`Now viewing ${participant.name}'s video`, 'info', 2000);
                        });

                        call.on('close', () => {
                            console.log(`Call closed with ${participant.name}`);
                            activeCalls.delete(participant.peerId);
                            participantStreams.delete(participant.id);
                        });

                        call.on('error', (error) => {
                            console.error(`Call error with ${participant.name}:`, error);
                            activeCalls.delete(participant.peerId);
                        });

                    } catch (error) {
                        console.error(`Error calling ${participant.name}:`, error);
                    }
                }

                // Get local media stream
                async function getLocalMediaStream() {
                    try {
                        console.log('📹 Requesting camera and microphone access...');

                        localStream = await navigator.mediaDevices.getUserMedia({
                            video: {
                                width: {
                                    ideal: 1280,
                                    max: 1920
                                },
                                height: {
                                    ideal: 720,
                                    max: 1080
                                },
                                frameRate: {
                                    ideal: 30
                                }
                            },
                            audio: {
                                echoCancellation: true,
                                noiseSuppression: true,
                                autoGainControl: true
                            }
                        });

                        console.log('✅ Local media stream obtained');
                        return localStream;

                    } catch (error) {
                        console.error('❌ Error getting local media:', error);

                        if (error.name === 'NotAllowedError') {
                            throw new Error('Camera/microphone permission denied');
                        } else if (error.name === 'NotFoundError') {
                            throw new Error('No camera/microphone found');
                        } else {
                            throw new Error('Failed to access media devices');
                        }
                    }
                }

                // Show/hide connection status
                function showConnectionStatus(show) {
                    const status = document.getElementById('connectionStatus');
                    if (status) {
                        status.style.display = show ? 'block' : 'none';
                    }
                }

                // Add video to grid
                function addVideoToGrid(participantId, participantName, stream, isLocal = false, audioOn = true, videoOn =
                    true) {
                    const videoGrid = document.getElementById('videoGrid');
                    if (!videoGrid) {
                        console.warn('⚠️ Video grid not found');
                        return;
                    }

                    // Remove existing video for this participant
                    const existingVideo = document.getElementById(`video-${participantId}`);
                    if (existingVideo) {
                        existingVideo.remove();
                        console.log(`🔄 Replacing video for ${participantName}`);
                    }

                    // Create video container
                    const videoContainer = document.createElement('div');
                    videoContainer.id = `video-${participantId}`;
                    videoContainer.className = 'video-container-item';
                    videoContainer.setAttribute('data-participant-id', participantId);

                    // Generate color for avatar placeholder
                    const colorIndex = (typeof participantName === 'string' ? participantName.charCodeAt(0) :
                        participantId) % participantColors.length;
                    const bgColor = participantColors[colorIndex];

                    // Create video element or avatar placeholder
                    let videoElement = '';
                    if (stream && videoOn) {
                        videoElement =
                            `<video id="stream-${participantId}" autoplay ${isLocal ? 'muted' : ''} playsinline style="width: 100%; height: 100%; object-fit: cover; background: #000;"></video>`;
                    } else {
                        // Show avatar placeholder when no stream or video is off
                        videoElement = `
                    <div class="participant-avatar-placeholder" style="background: ${bgColor};">
                        <span>${participantName.charAt(0).toUpperCase()}</span>
                    </div>
                `;
                    }

                    const escapedName = (participantName || 'Unknown').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(
                        />/g, '&gt;');

                    videoContainer.innerHTML = `
                ${videoElement}
                <div class="participant-name-overlay">
                    ${escapedName}${isLocal ? ' (You)' : ''}
                </div>
                <div class="video-status-indicators">
                    ${!audioOn ? '<div class="status-icon audio-off" title="Microphone muted"><i class="fa fa-microphone-slash"></i></div>' : ''}
                    ${!videoOn ? '<div class="status-icon video-off" title="Camera off"><i class="fa fa-video-slash"></i></div>' : ''}
                </div>
            `;

                    videoGrid.appendChild(videoContainer);

                    // Attach stream to video element
                    if (stream && videoOn) {
                        requestAnimationFrame(() => {
                            const video = document.getElementById(`stream-${participantId}`);
                            if (video) {
                                video.srcObject = stream;
                                video.play().catch(e => console.warn('Error playing video:', e));
                            }
                        });
                    }

                    // Update grid layout
                    updateVideoGridLayout();

                    console.log(
                        `✅ Added video for ${escapedName} (ID: ${participantId}, isLocal: ${isLocal}, stream: ${!!stream}, audio: ${audioOn}, video: ${videoOn})`
                    );
                }

                // Remove video from grid
                function removeVideoFromGrid(participantId) {
                    const videoContainer = document.getElementById(`video-${participantId}`);
                    if (videoContainer) {
                        videoContainer.remove();
                        updateVideoGridLayout();
                        console.log(`🗑️ Removed video for participant ${participantId}`);
                    }
                }

                // Update video grid layout based on participant count
                function updateVideoGridLayout() {
                    const videoGrid = document.getElementById('videoGrid');
                    if (!videoGrid) return;

                    const count = videoGrid.children.length;
                    videoGrid.setAttribute('data-participants', count);

                    console.log(`📊 Video grid updated: ${count} participants`);
                }

                // Register current user as active participant
                async function registerCurrentUser() {
                    try {
                        const response = await fetch('index.php?r=onlineclass/registerpeer', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            body: JSON.stringify({
                                room: roomCode,
                                peer_id: currentPeerId,
                                user_id: userId,
                                video_enabled: 1,
                                audio_enabled: 1
                            })
                        });

                        if (response.ok) {
                            const data = await response.json();
                            if (data.status === 'ok') {
                                console.log('✅ User registered as active participant');
                            }
                        }
                    } catch (error) {
                        console.warn('Failed to register user:', error);
                    }
                }

                // Heartbeat to keep user status active
                let heartbeatInterval = null;

                function startHeartbeat() {
                    // Update activity every 10 seconds
                    heartbeatInterval = setInterval(async () => {
                        try {
                            await fetch('index.php?r=onlineclass/updateparticipantstatus', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest'
                                },
                                body: JSON.stringify({
                                    room: roomCode,
                                    peer_id: currentPeerId,
                                    videoEnabled: true,
                                    audioEnabled: true
                                })
                            });
                        } catch (error) {
                            console.warn('Heartbeat failed:', error);
                        }
                    }, 10000);
                }

                // Check which participants have joined
                async function checkParticipantStatus() {
                    try {
                        const response = await fetch(`index.php?r=onlineclass/getparticipantstatus&room=${roomCode}`, {
                            method: 'GET',
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        });

                        if (response.ok) {
                            const data = await response.json();
                            console.log('📡 Participant status response:', data);

                            if (data.success && data.participants) {
                                // Check max participants limit
                                if (data.participants.length >= MEETING_SETTINGS.maxParticipants) {
                                    console.warn(
                                        `⚠️ Meeting is at maximum capacity (${MEETING_SETTINGS.maxParticipants} participants)`
                                    );
                                    window.showNotification(
                                        `Meeting is full (max ${MEETING_SETTINGS.maxParticipants} participants)`,
                                        'error', 5000);
                                }

                                // Check if host has left (for non-host participants)
                                if (!isHost && !hostHasLeft) {
                                    const hostParticipant = data.participants.find(p => p.isHost === true);

                                    if (!hostParticipant) {
                                        // Host has left the meeting
                                        hostHasLeft = true;
                                        console.log('🚨 HOST HAS LEFT THE MEETING - Ending for all participants');

                                        // Stop checking for participants
                                        if (participantCheckInterval) {
                                            clearInterval(participantCheckInterval);
                                            participantCheckInterval = null;
                                        }

                                        // Show alert and end meeting
                                        Swal.fire({
                                            icon: 'warning',
                                            title: 'Meeting Ended',
                                            html: '<p><strong>The host has left the meeting</strong></p><p>The meeting will now end for all participants.</p>',
                                            timer: 4000,
                                            timerProgressBar: true,
                                            showConfirmButton: false,
                                            allowOutsideClick: false,
                                            allowEscapeKey: false
                                        }).then(() => {
                                            endMeetingForAll();
                                        });

                                        return; // Stop further processing
                                    }
                                }

                                console.log(`  Found ${data.participants.length} active participants:`, data
                                    .participants.map(p => p.name));
                                updateJoinedParticipants(data.participants);
                            } else {
                                console.warn('  No participants data or request failed');
                            }
                        } else {
                            console.warn(`  Request failed with status: ${response.status}`);
                        }
                    } catch (error) {
                        console.warn('Error checking participant status:', error);
                    }
                }

                // Update joined participants list
                function updateJoinedParticipants(participants) {
                    if (!Array.isArray(participants)) {
                        console.warn('⚠️ Invalid participants data');
                        return;
                    }

                    console.log(`🔄 Updating participants list with ${participants.length} participants from server`);

                    // Track who was here before
                    const previousParticipants = new Set(joinedParticipants.keys());

                    // Build new set of participant IDs from server
                    const newParticipantIds = new Set();

                    // Process all participants from server
                    participants.forEach(participant => {
                        if (participant && participant.id) {
                            newParticipantIds.add(participant.id);

                            const isNew = !previousParticipants.has(participant.id);
                            const isCurrentUser = participant.id === userId;

                            // Add or update participant
                            addJoinedParticipant({
                                ...participant,
                                isCurrentUser: isCurrentUser
                            }, !isNew); // silent = true if not new

                            if (isNew) {
                                console.log(`  ➕ New participant: ${participant.name} (ID: ${participant.id})`);
                            }
                        }
                    });

                    // Find participants who left (excluding current user)
                    previousParticipants.forEach(id => {
                        if (id !== userId && !newParticipantIds.has(id)) {
                            const participant = joinedParticipants.get(id);
                            if (participant) {
                                console.log(`  ➖ Participant left: ${participant.name} (ID: ${id})`);
                                removeJoinedParticipant(id, participant.name);
                            }
                        }
                    });

                    // Update UI
                    renderJoinedParticipants();
                    renderAllVideos();

                    console.log(`✅ Participant list updated. Total: ${joinedParticipants.size}`);
                }

                // Add a joined participant
                function addJoinedParticipant(participant, silent = false) {
                    if (!participant || !participant.id) return;

                    const isAlreadyJoined = joinedParticipants.has(participant.id);

                    const participantData = {
                        id: participant.id,
                        name: participant.name || 'Unknown',
                        isHost: participant.isHost || false,
                        isCurrentUser: participant.isCurrentUser || false,
                        videoEnabled: participant.videoEnabled !== undefined ? participant.videoEnabled : true,
                        audioEnabled: participant.audioEnabled !== undefined ? participant.audioEnabled : true,
                        peerId: participant.peerId || null,
                        joinedAt: participant.joinedAt || Date.now()
                    };

                    joinedParticipants.set(participant.id, participantData);

                    renderJoinedParticipants();

                    // Show notification for new participant (not for updates or silent mode)
                    if (!isAlreadyJoined && !participant.isCurrentUser && !silent) {
                        window.showNotification(`${participant.name} joined the meeting`, 'join', 3000);

                        // Call the new participant to establish video connection
                        if (peer && participant.peerId && !participant.isCurrentUser) {
                            console.log(`🔗 New participant detected, initiating call to ${participant.name}`);
                            setTimeout(() => callParticipant(participantData), 1000); // Small delay to ensure peer is ready
                        }
                    }
                }

                // Remove a participant
                function removeJoinedParticipant(participantId, participantName) {
                    if (joinedParticipants.has(participantId)) {
                        const participant = joinedParticipants.get(participantId);

                        // Close peer connection if exists
                        if (participant.peerId && activeCalls.has(participant.peerId)) {
                            const call = activeCalls.get(participant.peerId);
                            call.close();
                            activeCalls.delete(participant.peerId);
                            console.log(`🔌 Closed peer connection with ${participantName}`);
                        }

                        // Clean up
                        joinedParticipants.delete(participantId);
                        participantStreams.delete(participantId);
                        renderJoinedParticipants();
                        removeVideoFromGrid(participantId);

                        if (participantName && participantId !== userId) {
                            window.showNotification(`${participantName} left the meeting`, 'leave', 3000);
                        }
                    }
                }

                // Render all participant videos (only add new ones, don't replace existing)
                function renderAllVideos() {
                    const videoGrid = document.getElementById('videoGrid');
                    if (!videoGrid) {
                        console.warn('⚠️ Video grid not found in renderAllVideos');
                        return;
                    }

                    console.log(`🎬 Rendering videos for ${joinedParticipants.size} participants`);

                    // Get all current video IDs using data attribute
                    const existingVideoIds = new Set();
                    videoGrid.querySelectorAll('[data-participant-id]').forEach(elem => {
                        const id = parseInt(elem.getAttribute('data-participant-id'));
                        if (!isNaN(id)) existingVideoIds.add(id);
                    });

                    console.log(`  📹 Existing videos for IDs: [${Array.from(existingVideoIds).join(', ')}]`);

                    // Add videos for all joined participants
                    joinedParticipants.forEach((participant, participantId) => {
                        console.log(
                            `  👤 Processing: ${participant.name} (ID: ${participantId}, exists: ${existingVideoIds.has(participantId)})`
                        );

                        // Check if video already exists
                        if (existingVideoIds.has(participantId)) {
                            // DON'T RECREATE - only update status indicators
                            if (participant.isCurrentUser) {
                                // For current user, update status based on current mic/video state
                                updateVideoStatus(participantId, isMicOn, isVideoOn);
                            } else {
                                // For remote users, update based on their server status
                                updateVideoStatus(participantId, participant.audioEnabled, participant
                                    .videoEnabled);
                            }
                            console.log(`  ⏭️  Skipped (already exists) - just updated status`);
                            return;
                        }

                        // Video doesn't exist - CREATE NEW
                        console.log(`  ➕ Creating NEW video container`);

                        if (participant.isCurrentUser) {
                            // Current user - use actual stream (local or screen)
                            const streamToUse = isScreenSharing ? screenStream : localStream;
                            addVideoToGrid(participantId, participant.name, streamToUse, true, isMicOn, isVideoOn);
                        } else {
                            // Remote participant - check if we have their stream
                            const remoteStream = participantStreams.get(participantId);
                            if (remoteStream) {
                                // We have their stream - show actual video
                                console.log(`  🎥 Using stored stream for ${participant.name}`);
                                addVideoToGrid(participantId, participant.name, remoteStream, false, participant
                                    .audioEnabled, participant.videoEnabled);
                            } else {
                                // No stream yet - show avatar placeholder and try to call them
                                console.log(`  👤 No stream yet, showing avatar for ${participant.name}`);
                                addVideoToGrid(participantId, participant.name, null, false, participant
                                    .audioEnabled, participant.videoEnabled);

                                // Try to establish connection if we have their peer ID
                                if (peer && participant.peerId && !activeCalls.has(participant.peerId)) {
                                    console.log(
                                        `  📞 Attempting to call ${participant.name} (PeerID: ${participant.peerId})...`
                                    );
                                    setTimeout(() => callParticipant(participant), 1000);
                                } else if (!participant.peerId) {
                                    console.warn(
                                        `  ⚠️ No peerId for ${participant.name} - cannot establish connection`);
                                }
                            }
                        }
                    });

                    // Remove videos for participants who left
                    existingVideoIds.forEach(id => {
                        if (!joinedParticipants.has(id)) {
                            console.log(`  ❌ Removing video for departed participant ID: ${id}`);
                            removeVideoFromGrid(id);
                        }
                    });

                    console.log(
                        `✅ Video grid complete: ${videoGrid.children.length} videos | ${joinedParticipants.size} participants`
                    );
                }

                // Update video status indicators
                function updateVideoStatus(participantId, audioOn, videoOn) {
                    const videoContainer = document.getElementById(`video-${participantId}`);
                    if (!videoContainer) return;

                    const statusIndicators = videoContainer.querySelector('.video-status-indicators');
                    if (statusIndicators) {
                        statusIndicators.innerHTML = `
                    ${!audioOn ? '<div class="status-icon audio-off"><i class="fa fa-microphone-slash"></i></div>' : ''}
                    ${!videoOn ? '<div class="status-icon video-off"><i class="fa fa-video-slash"></i></div>' : ''}
                `;
                    }
                }

                // Render joined participants UI
                function renderJoinedParticipants() {
                    const container = document.getElementById('joinedAvatarsContainer');
                    const countElement = document.getElementById('joinedCount');

                    if (!container || !countElement) return;

                    const count = joinedParticipants.size;
                    countElement.textContent = count;

                    if (count === 0) {
                        container.innerHTML =
                            '<div id="noParticipants" style="font-size: 12px; color: #5f6368; font-style: italic;">Waiting for participants...</div>';
                        return;
                    }

                    // Clear container
                    container.innerHTML = '';

                    // Render up to 8 participants
                    const participantsArray = Array.from(joinedParticipants.values());
                    const displayCount = Math.min(8, count);

                    for (let i = 0; i < displayCount; i++) {
                        const participant = participantsArray[i];
                        const colorIndex = i % participantColors.length;
                        const bgColor = participantColors[colorIndex];

                        const avatarDiv = document.createElement('div');
                        avatarDiv.className = 'joined-avatar';
                        avatarDiv.style.background = bgColor;
                        avatarDiv.title =
                            `${participant.name}${participant.isHost ? ' (Host)' : ''}${participant.isCurrentUser ? ' (You)' : ''}`;

                        // Initial letter
                        const initial = participant.name.charAt(0).toUpperCase();
                        avatarDiv.innerHTML = `
                    <span>${initial}</span>
                    <div class="status-dot"></div>
                    ${participant.isHost ? '<div class="host-badge"><i class="fa fa-crown" style="font-size: 7px; color: white;"></i></div>' : ''}
                `;

                        container.appendChild(avatarDiv);
                    }

                    // Show remaining count if more than display limit
                    if (count > displayCount) {
                        const remainingDiv = document.createElement('div');
                        remainingDiv.style.cssText = `
                    width: 36px;
                    height: 36px;
                    background: #e8eaed;
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 11px;
                    font-weight: 600;
                    color: #5f6368;
                    cursor: pointer;
                    border: 2px solid #ffffff;
                    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
                `;
                        remainingDiv.textContent = `+${count - displayCount}`;
                        remainingDiv.title = `${count - displayCount} more participants`;
                        container.appendChild(remainingDiv);
                    }
                }

                // WebRTC Control Functions (exposed globally for buttons)
                window.toggleMicrophone = function() {
                    const micBtn = document.getElementById('micBtn');
                    if (!micBtn) return;

                    const icon = micBtn.querySelector('i');
                    isMicOn = !isMicOn;

                    // Toggle audio track
                    if (localStream) {
                        localStream.getAudioTracks().forEach(track => {
                            track.enabled = isMicOn;
                        });
                    }

                    // Update UI
                    if (isMicOn) {
                        icon.className = 'fa fa-microphone';
                        micBtn.style.background = '#34a853';
                        console.log('🎤 Microphone unmuted');
                    } else {
                        icon.className = 'fa fa-microphone-slash';
                        micBtn.style.background = '#ea4335';
                        console.log('🔇 Microphone muted');
                    }

                    // Update local video status indicators
                    updateLocalVideoStatus();
                };

                window.toggleVideo = async function() {
                    const videoBtn = document.getElementById('videoBtn');
                    if (!videoBtn) return;

                    const icon = videoBtn.querySelector('i');
                    isVideoOn = !isVideoOn;

                    // Toggle video track
                    if (localStream) {
                        localStream.getVideoTracks().forEach(track => {
                            track.enabled = isVideoOn;
                        });
                    }

                    // Update UI
                    if (isVideoOn) {
                        icon.className = 'fa fa-video-camera';
                        videoBtn.style.background = '#34a853';
                        console.log('📹 Video turned on');
                    } else {
                        icon.className = 'fa fa-video-slash';
                        videoBtn.style.background = '#ea4335';
                        console.log('📴 Video turned off');
                    }

                    // Update video display without recreating container
                    const videoContainer = document.getElementById(`video-${userId}`);
                    if (videoContainer) {
                        const colorIndex = userName.charCodeAt(0) % participantColors.length;
                        const bgColor = participantColors[colorIndex];

                        if (isVideoOn && localStream && !isScreenSharing) {
                            // Show video stream
                            const existingContent = videoContainer.querySelector('video') || videoContainer
                                .querySelector('.participant-avatar-placeholder');
                            if (existingContent && !existingContent.tagName || existingContent.tagName !==
                                'VIDEO') {
                                existingContent.outerHTML =
                                    `<video id="stream-${userId}" autoplay muted playsinline style="width: 100%; height: 100%; object-fit: cover; background: #000;"></video>`;

                                const video = document.getElementById(`stream-${userId}`);
                                if (video) {
                                    video.srcObject = localStream;
                                    video.play().catch(e => console.warn('Error playing video:', e));
                                }
                            }
                        } else if (!isVideoOn) {
                            // Show avatar placeholder
                            const existingContent = videoContainer.querySelector('video') || videoContainer
                                .querySelector('.participant-avatar-placeholder');
                            if (existingContent && existingContent.tagName === 'VIDEO') {
                                existingContent.outerHTML = `
                                <div class="participant-avatar-placeholder" style="background: ${bgColor};">
                                    <span>${userName.charAt(0).toUpperCase()}</span>
                                </div>
                            `;
                            }
                        }

                        // Update status indicators
                        updateLocalVideoStatus();
                    }
                };

                window.toggleScreenShare = async function() {
                    const shareBtn = document.getElementById('shareBtn');
                    if (!shareBtn) return;

                    // Check if screen sharing is allowed by settings
                    if (!MEETING_SETTINGS.allowScreenShare) {
                        window.showNotification('Screen sharing is disabled for this meeting', 'error', 3000);
                        return;
                    }

                    // Check screen share permission based on role
                    const canUserShareScreen = <?= $canShareScreen ? 'true' : 'false' ?>;
                    if (!canUserShareScreen) {
                        let permissionMsg = 'You do not have permission to share screen';
                        if (MEETING_SETTINGS.screenSharePermission === 'host_only') {
                            permissionMsg = 'Only the host can share screen';
                        } else if (MEETING_SETTINGS.screenSharePermission === 'host_and_teachers') {
                            permissionMsg = 'Only host and teachers can share screen';
                        }
                        window.showNotification(permissionMsg, 'error', 3000);
                        return;
                    }

                    const icon = shareBtn.querySelector('i');

                    if (!isScreenSharing) {
                        try {
                            console.log('🖥️ Starting screen share...');

                            // Get screen stream
                            screenStream = await navigator.mediaDevices.getDisplayMedia({
                                video: {
                                    width: {
                                        ideal: 1920
                                    },
                                    height: {
                                        ideal: 1080
                                    },
                                    frameRate: {
                                        ideal: 30
                                    },
                                    cursor: 'always'
                                },
                                audio: {
                                    echoCancellation: false,
                                    noiseSuppression: false,
                                    autoGainControl: false
                                }
                            });

                            isScreenSharing = true;
                            icon.className = 'fa fa-stop';
                            shareBtn.style.background = '#ea4335';

                            // Update existing video container instead of recreating
                            const videoContainer = document.getElementById(`video-${userId}`);
                            if (videoContainer) {
                                videoContainer.classList.add('screen-share');

                                // Update video element stream
                                const video = document.getElementById(`stream-${userId}`);
                                if (video) {
                                    video.srcObject = screenStream;
                                    video.style.objectFit = 'contain'; // Contain for screen
                                    video.play().catch(e => console.warn('Error playing screen:', e));
                                }

                                // Update name overlay
                                const nameOverlay = videoContainer.querySelector('.participant-name-overlay');
                                if (nameOverlay) {
                                    nameOverlay.innerHTML =
                                        `<i class="fa fa-desktop" style="margin-right: 4px;"></i>${userName} (You) - Screen Sharing`;
                                }
                            }

                            // Replace stream for all active peer connections
                            console.log(`📡 Broadcasting screen to ${activeCalls.size} connected peers...`);
                            activeCalls.forEach((call, peerId) => {
                                try {
                                    // Get the peer connection and replace track
                                    const peerConnection = call.peerConnection;
                                    if (peerConnection) {
                                        const screenTrack = screenStream.getVideoTracks()[0];
                                        const sender = peerConnection.getSenders().find(s => s.track && s
                                            .track.kind === 'video');
                                        if (sender && screenTrack) {
                                            sender.replaceTrack(screenTrack).then(() => {
                                                console.log(
                                                    `  ✅ Broadcasted screen to peer: ${peerId}`);
                                            }).catch(e => {
                                                console.warn(
                                                    `  ⚠️ Failed to broadcast to ${peerId}:`, e);
                                            });
                                        }
                                    }
                                } catch (error) {
                                    console.warn(`  ⚠️ Failed to replace track for peer ${peerId}:`, error);
                                }
                            });

                            console.log('✅ Screen sharing started and broadcast to all participants');
                            window.showNotification('Now sharing your screen with everyone', 'info', 2000);

                            // Handle when user stops sharing via browser UI
                            screenStream.getVideoTracks()[0].onended = () => {
                                stopScreenShare();
                            };

                        } catch (error) {
                            console.error('❌ Screen share error:', error);

                            if (error.name === 'NotAllowedError') {
                                window.showNotification('Screen share permission denied', 'error', 3000);
                            } else {
                                window.showNotification('Failed to start screen share', 'error', 3000);
                            }
                        }
                    } else {
                        stopScreenShare();
                    }
                };

                async function stopScreenShare() {
                    console.log('🛑 Stopping screen share...');

                    if (screenStream) {
                        screenStream.getTracks().forEach(track => {
                            track.stop();
                            console.log(`  Stopped screen ${track.kind} track`);
                        });
                        screenStream = null;
                    }

                    isScreenSharing = false;
                    const shareBtn = document.getElementById('shareBtn');
                    if (shareBtn) {
                        const icon = shareBtn.querySelector('i');
                        icon.className = 'fa fa-desktop';
                        shareBtn.style.background = '#5f6368';
                    }

                    // Restore camera video without recreating container
                    const videoContainer = document.getElementById(`video-${userId}`);
                    if (videoContainer) {
                        videoContainer.classList.remove('screen-share');

                        // Update video element stream back to camera
                        const video = document.getElementById(`stream-${userId}`);
                        if (video && isVideoOn && localStream) {
                            video.srcObject = localStream;
                            video.style.objectFit = 'cover'; // Cover for camera
                            video.play().catch(e => console.warn('Error playing camera:', e));
                        } else if (!isVideoOn || !localStream) {
                            // Replace with avatar if video is off or no stream
                            const colorIndex = userName.charCodeAt(0) % participantColors.length;
                            const bgColor = participantColors[colorIndex];

                            const videoContent = videoContainer.querySelector('video') || videoContainer.querySelector(
                                '.participant-avatar-placeholder');
                            if (videoContent) {
                                videoContent.outerHTML = `
                                <div class="participant-avatar-placeholder" style="background: ${bgColor};">
                                    <span>${userName.charAt(0).toUpperCase()}</span>
                                </div>
                            `;
                            }
                        }

                        // Restore normal name
                        const nameOverlay = videoContainer.querySelector('.participant-name-overlay');
                        if (nameOverlay) {
                            nameOverlay.textContent = userName + ' (You)';
                        }
                    }

                    console.log('✅ Screen sharing stopped - camera restored');
                    window.showNotification('Screen sharing stopped', 'info', 2000);
                }

                // Update local video status indicators
                function updateLocalVideoStatus() {
                    const videoContainer = document.getElementById(`video-${userId}`);
                    if (!videoContainer) return;

                    const statusIndicators = videoContainer.querySelector('.video-status-indicators');
                    if (statusIndicators) {
                        statusIndicators.innerHTML = `
                    ${!isMicOn ? '<div class="status-icon audio-off"><i class="fa fa-microphone-slash"></i></div>' : ''}
                    ${!isVideoOn ? '<div class="status-icon video-off"><i class="fa fa-video-slash"></i></div>' : ''}
                `;
                    }
                }

                window.toggleRecording = async function() {
                    if (isRecording) {
                        await stopRecording();
                    } else {
                        await startRecording();
                    }
                };

                // Start recording the meeting
                async function startRecording() {
                    if (isRecording) return;

                    // Check recording mode permission
                    if (MEETING_SETTINGS.recordingMode === 'disabled') {
                        window.showNotification('Recording is disabled for this meeting', 'error', 3000);
                        return;
                    }

                    // Only host can start recording unless auto mode
                    if (!isHost && MEETING_SETTINGS.recordingMode !== 'auto') {
                        window.showNotification('Only the host can start recording', 'error', 3000);
                        return;
                    }

                    try {
                        console.log('🎬 Starting meeting recording...');

                        const videoArea = document.getElementById('videoArea');
                        if (!videoArea) {
                            throw new Error('Video area not found');
                        }

                        // Get the display media (capture the video area)
                        const displayStream = await navigator.mediaDevices.getDisplayMedia({
                            video: {
                                width: {
                                    ideal: 1920
                                },
                                height: {
                                    ideal: 1080
                                },
                                frameRate: {
                                    ideal: 30
                                }
                            },
                            audio: true
                        });

                        // Determine MIME type
                        let mimeType = 'video/webm;codecs=vp9,opus';
                        if (!MediaRecorder.isTypeSupported(mimeType)) {
                            mimeType = 'video/webm;codecs=vp8,opus';
                        }
                        if (!MediaRecorder.isTypeSupported(mimeType)) {
                            mimeType = 'video/webm';
                        }

                        console.log('📹 Recording with MIME type:', mimeType);

                        // Create MediaRecorder
                        mediaRecorder = new MediaRecorder(displayStream, {
                            mimeType: mimeType,
                            videoBitsPerSecond: 2500000,
                            audioBitsPerSecond: 128000
                        });

                        recordedChunks = [];

                        mediaRecorder.ondataavailable = (event) => {
                            if (event.data && event.data.size > 0) {
                                recordedChunks.push(event.data);
                                console.log(
                                    `📦 Recorded chunk: ${event.data.size} bytes (Total: ${recordedChunks.length} chunks)`
                                );
                            }
                        };

                        mediaRecorder.onstop = async () => {
                            console.log('🛑 Recording stopped');
                            await saveRecording();
                        };

                        mediaRecorder.onerror = (error) => {
                            console.error('❌ MediaRecorder error:', error);
                            stopRecording();
                        };

                        // Start recording
                        mediaRecorder.start(1000); // Collect data every second
                        isRecording = true;
                        recordingStartTime = new Date();

                        // Notify server that recording started
                        await fetch('index.php?r=onlineclass/startrecording', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            body: JSON.stringify({
                                room: roomCode
                            })
                        });

                        // Update UI
                        const recordBtn = document.getElementById('recordBtn');
                        if (recordBtn) {
                            const icon = recordBtn.querySelector('i');
                            icon.className = 'fa fa-stop';
                            recordBtn.style.background = '#ea4335';
                        }

                        // Show recording indicator
                        const indicator = document.getElementById('recordingIndicator');
                        if (indicator) {
                            indicator.style.display = 'flex';
                        }

                        // Start timer
                        startRecordingTimer();

                        // Handle when user stops sharing via browser UI
                        displayStream.getVideoTracks()[0].onended = () => {
                            stopRecording();
                        };

                        console.log('✅ Recording started successfully');

                        // Show alert to all participants
                        Swal.fire({
                            icon: 'info',
                            title: 'Recording Started',
                            html: '<p><strong>This meeting is being recorded</strong></p><p>All video and audio will be saved</p>',
                            timer: 4000,
                            showConfirmButton: false,
                            toast: false,
                            position: 'center'
                        });

                        window.showNotification('Meeting recording started', 'info', 3000);

                    } catch (error) {
                        console.error('❌ Failed to start recording:', error);

                        if (error.name === 'NotAllowedError') {
                            Swal.fire({
                                icon: 'error',
                                title: 'Permission Denied',
                                text: 'Please allow screen capture to record the meeting',
                                confirmButtonText: 'OK'
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Recording Failed',
                                text: error.message || 'Failed to start recording. Please try again.',
                                confirmButtonText: 'OK'
                            });
                        }
                    }
                }

                // Stop recording
                async function stopRecording() {
                    if (!isRecording) return;

                    console.log('🛑 Stopping recording...');

                    // Stop media recorder
                    if (mediaRecorder && mediaRecorder.state !== 'inactive') {
                        mediaRecorder.stop();
                    }

                    isRecording = false;

                    // Update UI
                    const recordBtn = document.getElementById('recordBtn');
                    if (recordBtn) {
                        const icon = recordBtn.querySelector('i');
                        icon.className = 'fa fa-circle';
                        recordBtn.style.background = '#5f6368';
                    }

                    // Hide recording indicator
                    const indicator = document.getElementById('recordingIndicator');
                    if (indicator) {
                        indicator.style.display = 'none';
                    }

                    // Stop timer
                    stopRecordingTimer();

                    window.showNotification('Recording stopped - saving...', 'info', 2000);
                }

                // Save recording to server
                async function saveRecording() {
                    try {
                        console.log('💾 Saving recording...');
                        console.log(`Total chunks: ${recordedChunks.length}`);

                        if (recordedChunks.length === 0) {
                            throw new Error('No recording data collected');
                        }

                        // Create blob from chunks
                        const mimeType = mediaRecorder?.mimeType || 'video/webm';
                        const blob = new Blob(recordedChunks, {
                            type: mimeType
                        });

                        console.log(`📦 Recording blob created: ${(blob.size / 1024 / 1024).toFixed(2)} MB`);

                        if (blob.size === 0) {
                            throw new Error('Recording file is empty');
                        }

                        // Generate filename
                        const extension = mimeType.includes('webm') ? 'webm' : 'mp4';
                        const fileName = `meeting_${roomCode}_${Date.now()}.${extension}`;

                        // Create form data
                        const formData = new FormData();
                        formData.append('recording', blob, fileName);
                        formData.append('room', roomCode);
                        formData.append('meeting_id', meetingId);
                        formData.append('recorded_by', userId);
                        formData.append('file_type', mimeType);
                        formData.append('file_size', blob.size);

                        // Show upload progress
                        Swal.fire({
                            title: 'Uploading Recording...',
                            html: '<div style="padding: 20px;"><i class="fa fa-spinner fa-spin fa-3x"></i></div>',
                            showConfirmButton: false,
                            allowOutsideClick: false
                        });

                        // Upload to server
                        const response = await fetch('index.php?r=onlineclass/uploadrecording', {
                            method: 'POST',
                            body: formData
                        });

                        const result = await response.json();

                        if (result.success) {
                            console.log('✅ Recording saved successfully');

                            Swal.fire({
                                icon: 'success',
                                title: 'Recording Saved!',
                                html: `
                            <div style="text-align: left;">
                                <p><strong>File:</strong> ${fileName}</p>
                                <p><strong>Size:</strong> ${(blob.size / 1024 / 1024).toFixed(2)} MB</p>
                                <p><strong>Duration:</strong> ${getRecordingDuration()}</p>
                            </div>
                        `,
                                confirmButtonText: 'OK'
                            });

                            window.showNotification('Recording saved successfully', 'info', 2000);
                        } else {
                            throw new Error(result.error || 'Upload failed');
                        }

                    } catch (error) {
                        console.error('❌ Failed to save recording:', error);

                        Swal.fire({
                            icon: 'error',
                            title: 'Save Failed',
                            text: error.message || 'Failed to save recording. Please try again.',
                            confirmButtonText: 'OK'
                        });
                    }
                }

                // Start recording timer
                function startRecordingTimer() {
                    recordingInterval = setInterval(() => {
                        if (!recordingStartTime) return;

                        const now = new Date();
                        const diff = now - recordingStartTime;
                        const minutes = Math.floor(diff / 60000);
                        const seconds = Math.floor((diff % 60000) / 1000);

                        const timerElement = document.getElementById('recordingTimer');
                        if (timerElement) {
                            timerElement.textContent =
                                `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
                        }
                    }, 1000);
                }

                // Stop recording timer
                function stopRecordingTimer() {
                    if (recordingInterval) {
                        clearInterval(recordingInterval);
                        recordingInterval = null;
                    }
                }

                // Get recording duration string
                function getRecordingDuration() {
                    if (!recordingStartTime) return '00:00';

                    const endTime = new Date();
                    const diff = endTime - recordingStartTime;
                    const hours = Math.floor(diff / 3600000);
                    const minutes = Math.floor((diff % 3600000) / 60000);
                    const seconds = Math.floor((diff % 60000) / 1000);

                    if (hours > 0) {
                        return `${hours}:${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
                    }
                    return `${minutes}:${String(seconds).padStart(2, '0')}`;
                }

                window.toggleChatPanel = function() {
                    toggleChatVisibility();
                };

                window.toggleChatVisibility = function() {
                    const chatPanel = document.getElementById('chatPanel');
                    const chatBtn = document.getElementById('chatBtn');

                    if (!chatPanel) return;

                    if (chatPanel.style.display === 'none') {
                        chatPanel.style.display = 'flex';
                        if (chatBtn) {
                            chatBtn.style.background = '#1a73e8';
                        }
                        console.log('💬 Chat panel shown');
                    } else {
                        chatPanel.style.display = 'none';
                        if (chatBtn) {
                            chatBtn.style.background = '#5f6368';
                        }
                        console.log('✖️ Chat panel hidden');
                    }
                };

                window.leaveMeeting = async function() {
                    const confirmMessage = isRecording && isHost ?
                        'You are currently recording. Leaving will stop and save the recording. Continue?' :
                        'Are you sure you want to leave the meeting?';

                    if (!confirm(confirmMessage)) {
                        return;
                    }

                    try {
                        // Stop recording if active (will auto-save)
                        if (isRecording) {
                            console.log('📹 Stopping and saving recording before leaving...');
                            await stopRecording();
                            // Wait for save to complete
                            await new Promise(resolve => setTimeout(resolve, 2000));
                        }

                        // Close all peer connections
                        console.log(`🔌 Closing ${activeCalls.size} peer connections...`);
                        activeCalls.forEach((call, peerId) => {
                            call.close();
                        });
                        activeCalls.clear();

                        // Destroy peer instance
                        if (peer) {
                            peer.destroy();
                            peer = null;
                            console.log('🔌 PeerJS instance destroyed');
                        }

                        // Stop all media streams
                        if (localStream) {
                            localStream.getTracks().forEach(track => {
                                track.stop();
                                console.log(`🛑 Stopped ${track.kind} track`);
                            });
                            localStream = null;
                        }

                        if (screenStream) {
                            screenStream.getTracks().forEach(track => track.stop());
                            screenStream = null;
                        }

                        // Clean up intervals
                        if (participantCheckInterval) {
                            clearInterval(participantCheckInterval);
                            participantCheckInterval = null;
                        }
                        if (heartbeatInterval) {
                            clearInterval(heartbeatInterval);
                            heartbeatInterval = null;
                        }

                        // Remove user from meeting_peers (notify server)
                        await fetch('index.php?r=onlineclass/removeparticipant', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            body: JSON.stringify({
                                room: roomCode,
                                peer_id: currentPeerId
                            })
                        });

                        console.log('✅ Left meeting successfully');

                    } catch (error) {
                        console.error('❌ Error leaving meeting:', error);
                    } finally {
                        // Redirect to index page
                        window.location.href = 'index.php?r=onlineclass/index';
                    }
                };

                window.testRecordingSystem = function() {
                    console.log('=== 🔍 SYSTEM STATUS ===');
                    console.log('Joined Participants:', joinedParticipants.size);
                    joinedParticipants.forEach((p, id) => {
                        console.log(
                            `  - ${p.name} (ID: ${id}, PeerID: ${p.peerId}, isCurrentUser: ${p.isCurrentUser}, video: ${p.videoEnabled}, audio: ${p.audioEnabled})`
                        );
                    });

                    const videoGrid = document.getElementById('videoGrid');
                    console.log('Video Grid Elements:', videoGrid?.children.length || 0);

                    if (videoGrid) {
                        videoGrid.querySelectorAll('[data-participant-id]').forEach((elem, index) => {
                            const id = elem.getAttribute('data-participant-id');
                            const name = elem.querySelector('.participant-name-overlay')?.textContent;
                            const hasStream = !!elem.querySelector('video')?.srcObject;
                            console.log(
                                `  Video ${index + 1}: ID=${id}, Name="${name}", hasStream=${hasStream}`);
                        });
                    }

                    console.log('Local Stream:', !!localStream);
                    console.log('Screen Stream:', !!screenStream);
                    console.log('WebRTC Initialized:', isWebRTCInitialized);
                    console.log('Peer Initialized:', !!peer, peer ? `(ID: ${peer.id})` : '');
                    console.log('Active Calls:', activeCalls.size);
                    activeCalls.forEach((call, peerId) => {
                        console.log(`  - Connection to: ${peerId}`);
                    });
                    console.log('Participant Streams:', participantStreams.size);
                    participantStreams.forEach((stream, id) => {
                        console.log(`  - Stream from ID: ${id}`);
                    });
                    console.log('Mic On:', isMicOn, '| Video On:', isVideoOn, '| Screen Sharing:', isScreenSharing);
                    console.log('====================');

                    // Trigger a manual check
                    console.log('🔄 Triggering manual participant check...');
                    checkParticipantStatus();

                    window.showNotification(
                        `Status: ${joinedParticipants.size} participants, ${activeCalls.size} connections, ${videoGrid?.children.length || 0} videos`,
                        'info', 3000);
                };

                // Helper function to force render all videos
                window.forceRenderVideos = function() {
                    console.log('🔄 Force rendering all videos...');
                    renderAllVideos();
                    window.showNotification('Videos re-rendered', 'info', 2000);
                };

                // ========== AUTO TRANSCRIPTION FUNCTIONALITY ==========

                let transcriptionActive = false;
                let recognition = null;
                let transcriptionText = [];
                let autoSaveInterval = null;
                let lastSavedContent = '';

                // Initialize Speech Recognition
                function initializeSpeechRecognition() {
                    try {
                        // Check browser support
                        const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;

                        if (!SpeechRecognition) {
                            console.warn('⚠️ Speech Recognition not supported in this browser');
                            return null;
                        }

                        recognition = new SpeechRecognition();
                        recognition.continuous = true;
                        recognition.interimResults = true;
                        recognition.lang = 'en-US';
                        recognition.maxAlternatives = 1;

                        recognition.onstart = () => {
                            console.log('🎤 Transcription started');
                            updateTranscriptionStatus('listening', 'Listening...');
                        };

                        recognition.onend = () => {
                            console.log('🛑 Transcription ended');
                            if (transcriptionActive) {
                                // Restart if still active (handles auto-stop)
                                try {
                                    recognition.start();
                                } catch (e) {
                                    console.warn('Transcription restart failed:', e);
                                }
                            } else {
                                updateTranscriptionStatus('stopped', 'Stopped');
                            }
                        };

                        recognition.onerror = (event) => {
                            console.error('Transcription error:', event.error);
                            if (event.error === 'no-speech') {
                                console.log('No speech detected, continuing...');
                            } else if (event.error === 'not-allowed') {
                                updateTranscriptionStatus('error', 'Mic denied');
                                transcriptionActive = false;
                                window.showNotification('Microphone access denied for transcription', 'error', 3000);
                            } else {
                                updateTranscriptionStatus('error', 'Error');
                            }
                        };

                        recognition.onresult = (event) => {
                            let interimTranscript = '';
                            let finalTranscript = '';

                            for (let i = event.resultIndex; i < event.results.length; i++) {
                                const transcript = event.results[i][0].transcript;
                                if (event.results[i].isFinal) {
                                    finalTranscript += transcript + ' ';
                                } else {
                                    interimTranscript += transcript;
                                }
                            }

                            if (finalTranscript) {
                                addTranscriptionEntry(finalTranscript.trim());
                            }

                            // Update interim results
                            updateInterimTranscript(interimTranscript);
                        };

                        return recognition;
                    } catch (error) {
                        console.error('Failed to initialize speech recognition:', error);
                        return null;
                    }
                }

                // Toggle transcription on/off
                window.toggleMeetingTranscription = function() {
                    if (!transcriptionActive) {
                        startTranscription();
                    } else {
                        stopTranscription();
                    }
                };

                // Start transcription
                function startTranscription() {
                    if (transcriptionActive) return;

                    // Initialize recognition if needed
                    if (!recognition) {
                        recognition = initializeSpeechRecognition();
                        if (!recognition) {
                            window.showNotification('Speech recognition not supported in this browser', 'error', 4000);
                            return;
                        }
                    }

                    try {
                        recognition.start();
                        transcriptionActive = true;

                        // Update UI
                        const toggleBtn = document.getElementById('toggleTranscriptionBtn');
                        if (toggleBtn) {
                            toggleBtn.innerHTML = '<i class="fa fa-pause"></i> Pause';
                            toggleBtn.style.backgroundColor = '#ea4335';
                        }

                        // Clear "no transcription" message
                        const noTranscription = document.querySelector('.no-transcription');
                        if (noTranscription) {
                            noTranscription.style.display = 'none';
                        }

                        // Start auto-save (every 30 seconds)
                        startAutoSave();

                        console.log('✅ Transcription started');
                        window.showNotification('Transcription started', 'info', 2000);

                    } catch (error) {
                        console.error('Failed to start transcription:', error);
                        window.showNotification('Failed to start transcription: ' + error.message, 'error', 3000);
                    }
                }

                // Stop transcription
                function stopTranscription() {
                    if (!transcriptionActive) return;

                    transcriptionActive = false;

                    if (recognition) {
                        try {
                            recognition.stop();
                        } catch (e) {
                            console.warn('Error stopping recognition:', e);
                        }
                    }

                    // Update UI
                    const toggleBtn = document.getElementById('toggleTranscriptionBtn');
                    if (toggleBtn) {
                        toggleBtn.innerHTML = '<i class="fa fa-play"></i> Start';
                        toggleBtn.style.backgroundColor = '#34a853';
                    }

                    // Stop auto-save
                    stopAutoSave();

                    // Update status
                    updateTranscriptionStatus('stopped', 'Ready');

                    console.log('🛑 Transcription stopped');
                    window.showNotification('Transcription paused', 'info', 2000);
                }

                // Add transcription entry
                function addTranscriptionEntry(text) {
                    if (!text || !text.trim()) return;

                    const timestamp = new Date();
                    const entry = {
                        text: text.trim(),
                        timestamp: timestamp.toLocaleTimeString('en-US', {
                            hour: '2-digit',
                            minute: '2-digit',
                            second: '2-digit'
                        }),
                        speaker: userName || 'Unknown'
                    };

                    transcriptionText.push(entry);

                    // Display in UI
                    displayTranscriptionEntry(entry);

                    // Update word count
                    updateWordCount();

                    console.log('📝 Transcription:', text.trim());
                }

                // Display transcription entry in UI
                function displayTranscriptionEntry(entry) {
                    const container = document.getElementById('transcriptionContent');
                    if (!container) return;

                    const entryDiv = document.createElement('div');
                    entryDiv.className = 'transcription-entry';
                    entryDiv.style.cssText =
                        'margin-bottom: 12px; padding: 12px; background: #f8f9fa; border-radius: 8px; border-left: 3px solid #1a73e8;';

                    const headerDiv = document.createElement('div');
                    headerDiv.style.cssText =
                        'display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px;';
                    headerDiv.innerHTML = `
                <span style="font-size: 12px; font-weight: 600; color: #1a73e8;">${entry.speaker}</span>
                <span style="font-size: 11px; color: #5f6368;">${entry.timestamp}</span>
            `;

                    const textDiv = document.createElement('div');
                    textDiv.style.cssText = 'font-size: 14px; color: #202124; line-height: 1.5;';
                    textDiv.textContent = entry.text;

                    entryDiv.appendChild(headerDiv);
                    entryDiv.appendChild(textDiv);
                    container.appendChild(entryDiv);

                    // Auto-scroll to bottom
                    container.scrollTop = container.scrollHeight;
                }

                // Update interim transcript (temporary, not saved)
                function updateInterimTranscript(text) {
                    const container = document.getElementById('transcriptionContent');
                    if (!container) return;

                    // Remove previous interim
                    const existingInterim = container.querySelector('.interim-transcript');
                    if (existingInterim) {
                        existingInterim.remove();
                    }

                    if (text && text.trim()) {
                        const interimDiv = document.createElement('div');
                        interimDiv.className = 'interim-transcript';
                        interimDiv.style.cssText =
                            'padding: 8px; font-size: 13px; color: #5f6368; font-style: italic; background: #e8f0fe; border-radius: 6px; margin-top: 8px;';
                        interimDiv.textContent = text;
                        container.appendChild(interimDiv);
                        container.scrollTop = container.scrollHeight;
                    }
                }

                // Update transcription status indicator
                function updateTranscriptionStatus(status, text) {
                    const indicator = document.getElementById('statusIndicator');
                    const statusText = document.getElementById('statusText');

                    if (!indicator || !statusText) return;

                    switch (status) {
                        case 'listening':
                            indicator.style.background = '#34a853';
                            indicator.style.animation = 'pulse 2s ease-in-out infinite';
                            break;
                        case 'stopped':
                            indicator.style.background = '#ccc';
                            indicator.style.animation = 'none';
                            break;
                        case 'error':
                            indicator.style.background = '#ea4335';
                            indicator.style.animation = 'none';
                            break;
                        default:
                            indicator.style.background = '#fbbc04';
                    }

                    statusText.textContent = text;
                }

                // Clear transcription
                window.clearMeetingTranscription = function() {
                    if (transcriptionText.length === 0) {
                        window.showNotification('No transcription to clear', 'info', 2000);
                        return;
                    }

                    if (!confirm('Are you sure you want to clear all transcription? This cannot be undone.')) {
                        return;
                    }

                    transcriptionText = [];
                    const container = document.getElementById('transcriptionContent');
                    if (container) {
                        container.innerHTML = `
                    <div class="no-transcription" style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%; text-align: center; color: #5f6368;">
                        <i class="fa fa-microphone fa-3x" style="margin-bottom: 16px; color: #dadce0;"></i>
                        <p style="margin: 0; font-size: 14px; font-weight: 500;">Meeting transcription is ready</p>
                        <p style="margin: 8px 0 0 0; font-size: 12px; color: #9aa0a6;">Click "Start" to begin transcribing</p>
                    </div>
                `;
                    }

                    updateWordCount();
                    console.log('🗑️ Transcription cleared');
                    window.showNotification('Transcription cleared', 'info', 2000);
                };

                // Save transcription
                window.saveTranscription = async function() {
                    if (transcriptionText.length === 0) {
                        window.showNotification('No transcription to save', 'info', 2000);
                        return;
                    }

                    try {
                        const content = generateTranscriptionText();

                        // Create blob and download
                        const blob = new Blob([content], {
                            type: 'text/plain'
                        });
                        const url = URL.createObjectURL(blob);
                        const a = document.createElement('a');
                        a.href = url;
                        a.download = `meeting_transcription_${roomCode}_${Date.now()}.txt`;
                        document.body.appendChild(a);
                        a.click();
                        document.body.removeChild(a);
                        URL.revokeObjectURL(url);

                        console.log('💾 Transcription saved');
                        window.showNotification('Transcription downloaded', 'info', 2000);

                    } catch (error) {
                        console.error('Failed to save transcription:', error);
                        window.showNotification('Failed to save transcription', 'error', 3000);
                    }
                };

                // Generate transcription text
                function generateTranscriptionText() {
                    let text = `Meeting Transcription\n`;
                    text += `Meeting: <?= Html::encode($meeting['title']) ?>\n`;
                    text += `Date: ${new Date().toLocaleString()}\n`;
                    text += `Room Code: ${roomCode}\n`;
                    text += `\n${'='.repeat(60)}\n\n`;

                    transcriptionText.forEach(entry => {
                        text += `[${entry.timestamp}] ${entry.speaker}:\n`;
                        text += `${entry.text}\n\n`;
                    });

                    return text;
                }

                // Update word count
                function updateWordCount() {
                    const wordCountElement = document.getElementById('transcriptionWordCount');
                    if (!wordCountElement) return;

                    const totalWords = transcriptionText.reduce((sum, entry) => {
                        return sum + entry.text.split(/\s+/).filter(w => w.length > 0).length;
                    }, 0);

                    wordCountElement.textContent = `${totalWords} words`;
                }

                // Auto-save functionality
                function startAutoSave() {
                    if (autoSaveInterval) return;

                    autoSaveInterval = setInterval(() => {
                        const currentContent = generateTranscriptionText();
                        if (currentContent !== lastSavedContent) {
                            // Save to localStorage as backup
                            try {
                                localStorage.setItem(`transcription_${roomCode}`, JSON.stringify({
                                    content: currentContent,
                                    timestamp: Date.now(),
                                    entries: transcriptionText
                                }));
                                lastSavedContent = currentContent;
                                console.log('💾 Auto-saved transcription to localStorage');
                            } catch (e) {
                                console.warn('Auto-save failed:', e);
                            }
                        }
                    }, 30000); // Every 30 seconds

                    console.log('✅ Auto-save enabled (every 30s)');
                }

                function stopAutoSave() {
                    if (autoSaveInterval) {
                        clearInterval(autoSaveInterval);
                        autoSaveInterval = null;
                        console.log('🛑 Auto-save stopped');
                    }
                }

                // Toggle transcription panel visibility
                window.toggleTranscriptionPanel = function() {
                    const panel = document.getElementById('transcriptionPanel');
                    const btn = document.getElementById('transcriptionBtn');
                    if (!panel) return;

                    if (panel.style.display === 'none' || !panel.style.display) {
                        // Show transcription panel
                        panel.style.display = 'flex';
                        if (btn) {
                            btn.style.background = '#1a73e8';
                        }
                        console.log('📋 Transcription panel shown');
                        window.showNotification('Transcription panel opened', 'info', 2000);
                    } else {
                        // Hide transcription panel
                        panel.style.display = 'none';
                        if (btn) {
                            btn.style.background = '#5f6368';
                        }
                        console.log('✖️ Transcription panel hidden');
                    }
                };

                // Try to restore previous transcription on load
                try {
                    const savedData = localStorage.getItem(`transcription_${roomCode}`);
                    if (savedData) {
                        const data = JSON.parse(savedData);
                        // Check if saved within last 24 hours
                        if (Date.now() - data.timestamp < 24 * 60 * 60 * 1000) {
                            if (confirm('Found previous transcription from this meeting. Would you like to restore it?')) {
                                transcriptionText = data.entries || [];
                                const container = document.getElementById('transcriptionContent');
                                if (container) {
                                    container.innerHTML = '';
                                    transcriptionText.forEach(entry => displayTranscriptionEntry(entry));
                                    updateWordCount();
                                }
                                console.log('✅ Restored previous transcription');
                                window.showNotification('Previous transcription restored', 'info', 3000);
                            }
                        }
                    }
                } catch (e) {
                    console.warn('Failed to restore transcription:', e);
                }

                // Clean up transcription on page unload
                window.addEventListener('beforeunload', () => {
                    if (transcriptionActive && recognition) {
                        recognition.stop();
                    }
                    stopAutoSave();
                });

                // ========== END AUTO TRANSCRIPTION ==========

                // Initialize WebRTC when chat is ready
                setTimeout(initializeWebRTC, 1000);

                // Check meeting end time and auto-stop recording
                const meetingEndTime = new Date('<?= $meeting['end_datetime'] ?>').getTime();
                const checkMeetingEnd = setInterval(() => {
                    const now = new Date().getTime();
                    if (now >= meetingEndTime && isRecording) {
                        console.log('⏰ Meeting time ended - stopping recording...');
                        stopRecording();
                        clearInterval(checkMeetingEnd);

                        // Show notification
                        Swal.fire({
                            icon: 'info',
                            title: 'Meeting Time Ended',
                            text: 'The scheduled meeting time has ended. Recording has been saved.',
                            confirmButtonText: 'OK',
                            timer: 5000
                        });
                    }
                }, 30000); // Check every 30 seconds

                // Clean up on page unload
                window.addEventListener('beforeunload', async function(e) {
                    // Stop recording if active (save attempt)
                    if (isRecording && mediaRecorder && mediaRecorder.state === 'recording') {
                        console.log('⚠️ Page unload during recording - attempting to save...');
                        mediaRecorder.stop();
                        // Note: Browser may not wait for async save, but we try
                    }

                    // Close all peer connections
                    activeCalls.forEach((call) => {
                        try {
                            call.close();
                        } catch (e) {}
                    });

                    // Destroy peer
                    if (peer) {
                        try {
                            peer.destroy();
                        } catch (e) {}
                    }

                    // Stop all media streams
                    if (localStream) {
                        localStream.getTracks().forEach(track => track.stop());
                    }
                    if (screenStream) {
                        screenStream.getTracks().forEach(track => track.stop());
                    }

                    // Clean up intervals
                    if (participantCheckInterval) {
                        clearInterval(participantCheckInterval);
                    }
                    if (heartbeatInterval) {
                        clearInterval(heartbeatInterval);
                    }
                    if (recordingInterval) {
                        clearInterval(recordingInterval);
                    }

                    // Try to remove user from participants (best effort)
                    try {
                        const formData = new FormData();
                        formData.append('room', roomCode);
                        formData.append('peer_id', currentPeerId);
                        navigator.sendBeacon('index.php?r=onlineclass/removeparticipant', formData);
                    } catch (error) {
                        console.warn('Failed to send leave beacon:', error);
                    }
                });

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