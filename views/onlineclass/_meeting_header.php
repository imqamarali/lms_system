<?php

use yii\helpers\Html;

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

<!-- Meeting Header with Details and Participants -->
<div class="">
    <!-- Meeting Settings Info Banner (Dismissible) -->
    <?php
    $meetingSettingsInfo = $settings ?? [];
    $hasActiveSettings = false;
    $settingsMessages = [];

    if (($meetingSettingsInfo['waiting_room'] ?? 0) == 1) {
        $settingsMessages[] = '<i class="fa fa-shield"></i> Waiting room is active';
        $hasActiveSettings = true;
    }
    if (($meetingSettingsInfo['auto_record'] ?? 0) == 1) {
        $settingsMessages[] = '<i class="fa fa-circle text-danger"></i> Meeting will be auto-recorded';
        $hasActiveSettings = true;
    }
    if (($meetingSettingsInfo['mute_on_entry'] ?? 0) == 1 && !$isHost) {
        $settingsMessages[] = '<i class="fa fa-microphone-slash"></i> Participants join muted';
        $hasActiveSettings = true;
    }
    if (($meetingSettingsInfo['disable_video_on_entry'] ?? 0) == 1 && !$isHost) {
        $settingsMessages[] = '<i class="fa fa-video-slash"></i> Video disabled on entry';
        $hasActiveSettings = true;
    }
    if (($meetingSettingsInfo['enable_chat'] ?? 1) == 0) {
        $settingsMessages[] = '<i class="fa fa-comment-slash"></i> Chat is disabled';
        $hasActiveSettings = true;
    }
    if (($meetingSettingsInfo['require_password'] ?? 0) == 1) {
        $settingsMessages[] = '<i class="fa fa-lock"></i> Password protected';
        $hasActiveSettings = true;
    }

    if ($hasActiveSettings):
    ?>
        <div id="settingsInfoBanner"
            style="margin-bottom: 16px; padding: 12px 20px; background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%); border-left: 4px solid #1976d2; border-radius: 8px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
            <div style="display: flex; align-items: center; gap: 12px; flex: 1;">
                <div
                    style="width: 32px; height: 32px; background: #1976d2; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    <i class="fa fa-info-circle" style="color: white; font-size: 14px;"></i>
                </div>
                <div style="flex: 1;">
                    <strong style="color: #0d47a1; font-size: 13px; display: block; margin-bottom: 4px;">Active Meeting
                        Policies</strong>
                    <div style="font-size: 12px; color: #1565c0; display: flex; flex-wrap: wrap; gap: 12px;">
                        <?= implode(' <span style="color: #90caf9;">•</span> ', $settingsMessages) ?>
                    </div>
                </div>
            </div>
            <button onclick="document.getElementById('settingsInfoBanner').style.display='none'"
                style="background: none; border: none; color: #1976d2; cursor: pointer; padding: 4px 8px; font-size: 18px; opacity: 0.7; transition: opacity 0.2s;"
                onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.7'" title="Dismiss">
                <i class="fa fa-times"></i>
            </button>
        </div>
    <?php endif; ?>

    <!-- Meeting Details Row -->
    <div class="meeting-details-row"
        style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; position: relative; z-index: 2;">
        <div class="meeting-info" style="display: flex; align-items: center;  padding: 12px 20px; border-radius: 12px;">
            <div style="display: flex; align-items: center; gap: 8px; margin-right: 16px;">
                <div
                    style="width: 32px; height: 32px; background: #e3f2fd; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                    <i class="fa fa-calendar" style="color: #1976d2; font-size: 14px;"></i>
                </div>

                <div>
                    <div style="font-size: 13px; font-weight: 500; color: #202124;">
                        <?= date('M d, Y', strtotime($meeting['start_datetime'])) ?></div>
                    <div style="font-size: 11px; color: #5f6368;">Date</div>
                </div>
            </div>

            <div style="display: flex; align-items: center; gap: 8px; margin-right: 16px;">
                <div
                    style="width: 32px; height: 32px; background: #e8f5e8; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                    <i class="fa fa-clock-o" style="color: #388e3c; font-size: 14px;"></i>
                </div>
                <div>
                    <div style="font-size: 13px; font-weight: 500; color: #202124;">
                        <?= date('h:i A', strtotime($meeting['start_datetime'])) ?> -
                        <?= date('h:i A', strtotime($meeting['end_datetime'])) ?></div>
                    <div style="font-size: 11px; color: #5f6368;">Time</div>
                </div>
            </div>

            <div style="display: flex; align-items: center; gap: 8px; margin-right: 16px;">
                <div
                    style="width: 32px; height: 32px; background: #fff3e0; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                    <i class="fa fa-user" style="color: #f57c00; font-size: 14px;"></i>
                </div>
                <div>
                    <div style="font-size: 13px; font-weight: 500; color: #202124;">
                        <?= Html::encode($meeting['host_name']) ?></div>
                    <div style="font-size: 11px; color: #5f6368;">Host</div>
                </div>
            </div>

            <div style="display: flex; align-items: center; gap: 8px;">
                <div
                    style="width: 32px; height: 32px; background: #fce4ec; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                    <i class="fa fa-key" style="color: #c2185b; font-size: 14px;"></i>
                </div>
                <div>
                    <div
                        style="font-size: 13px; font-weight: 600; color: #202124; font-family: 'SF Mono', 'Monaco', 'Inconsolata', 'Roboto Mono', monospace; letter-spacing: 0.5px;">
                        <?= $roomCode ?></div>
                    <div style="font-size: 11px; color: #5f6368;">Room Code</div>
                </div>
            </div>

            <!-- Active Settings Badges -->
            <?php
            $activeSettings = [];
            if (($meetingSettings['waiting_room'] ?? 0) == 1) $activeSettings[] = ['icon' => 'fa-shield', 'text' => 'Waiting Room', 'color' => '#9c27b0'];
            if (($meetingSettings['auto_record'] ?? 0) == 1) $activeSettings[] = ['icon' => 'fa-circle', 'text' => 'Auto-Record', 'color' => '#ea4335'];
            if (($meetingSettings['require_password'] ?? 0) == 1) $activeSettings[] = ['icon' => 'fa-lock', 'text' => 'Password', 'color' => '#f57c00'];
            if (($meetingSettings['mute_on_entry'] ?? 0) == 1) $activeSettings[] = ['icon' => 'fa-microphone-slash', 'text' => 'Mute Entry', 'color' => '#5f6368'];

            if (!empty($activeSettings)):
            ?>
                <div style="display: flex; align-items: center; gap: 6px; margin-left: 12px; flex-wrap: wrap;">
                    <?php foreach ($activeSettings as $setting): ?>
                        <span
                            style="display: inline-flex; align-items: center; gap: 4px; padding: 4px 8px; background: <?= $setting['color'] ?>; color: white; border-radius: 12px; font-size: 10px; font-weight: 600; box-shadow: 0 1px 3px rgba(0,0,0,0.2);">
                            <i class="fa <?= $setting['icon'] ?>" style="font-size: 9px;"></i>
                            <?= $setting['text'] ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Meeting Controls Row -->
        <div class="meeting-controls"
            style="display: flex; align-items: center; justify-content: center; gap: 16px; padding: 16px 24px;">
            <!-- Mic Control -->
            <?php
            $micIcon = $canSpeak ? 'fa-microphone' : 'fa-microphone-slash';
            $micBg = $canSpeak ? '#34a853' : '#ea4335';
            ?>
            <button id="micBtn" class="control-btn" onclick="toggleMicrophone()"
                style="width: 48px; height: 48px; border-radius: 50%; border: none; background: <?= $micBg ?>; color: white; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.2s ease; box-shadow: 0 2px 8px rgba(52,168,83,0.3);"
                onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'"
                title="<?= $canSpeak ? 'Mute' : 'Unmute' ?>">
                <i class="fa <?= $micIcon ?>" style="font-size: 18px;"></i>
            </button>

            <!-- Video Control -->
            <?php
            $videoIcon = $canShareVideo ? 'fa-video-camera' : 'fa-video-slash';
            $videoBg = $canShareVideo ? '#34a853' : '#ea4335';
            ?>
            <button id="videoBtn" class="control-btn" onclick="toggleVideo()"
                style="width: 48px; height: 48px; border-radius: 50%; border: none; background: <?= $videoBg ?>; color: white; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.2s ease; box-shadow: 0 2px 8px rgba(52,168,83,0.3);"
                onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'"
                title="<?= $canShareVideo ? 'Turn Off Video' : 'Turn On Video' ?>">
                <i class="fa <?= $videoIcon ?>" style="font-size: 18px;"></i>
            </button>

            <!-- Screen Share Control (conditionally shown based on settings) -->
            <?php
            $meetingSettings = $settings ?? [];
            $allowScreenShare = ($meetingSettings['allow_screen_share'] ?? 1) == 1;
            $chatEnabled = ($meetingSettings['enable_chat'] ?? 1) == 1;
            $recordingMode = $meetingSettings['recording_mode'] ?? 'manual';

            if ($allowScreenShare && $canShareScreen):
            ?>
                <button id="shareBtn" class="control-btn" onclick="toggleScreenShare()"
                    style="width: 48px; height: 48px; border-radius: 50%; border: none; background: #5f6368; color: white; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.2s ease; box-shadow: 0 2px 8px rgba(95,99,104,0.3);"
                    onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'"
                    title="Share Screen">
                    <i class="fa fa-desktop" style="font-size: 18px;"></i>
                </button>
            <?php endif; ?>

            <!-- Recording Control (Host/Admin only, based on recording mode) -->
            <?php if ($isHost && $recordingMode !== 'disabled'): ?>
                <button id="recordBtn" class="control-btn"
                    onclick="if(confirm('Stop recording and save?')) stopRecording();"
                    style="width: 48px; height: 48px; border-radius: 50%; border: none; background: #ea4335; color: white; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.2s ease; box-shadow: 0 2px 8px rgba(234,67,53,0.3);"
                    onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'"
                    title="Stop Recording">
                    <i class="fa fa-stop" style="font-size: 18px;"></i>
                </button>
            <?php endif; ?>

            <!-- Test Recording System Button (Admin only) -->
            <?php if ($isAdmin): ?>
                <button id="testRecordingBtn" class="control-btn" onclick="testRecordingSystem()"
                    title="Test Recording System"
                    style="width: 48px; height: 48px; border-radius: 50%; border: none; background: #1976d2; color: white; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.2s ease; box-shadow: 0 2px 8px rgba(25,118,210,0.3);"
                    onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                    <i class="fa fa-video-camera" style="font-size: 16px;"></i>
                </button>
            <?php endif; ?>

            <!-- Chat Control (conditionally shown based on settings) -->
            <?php if ($chatEnabled): ?>
                <button id="chatBtn" class="control-btn" onclick="toggleChatPanel()"
                    style="width: 48px; height: 48px; border-radius: 50%; border: none; background: #1a73e8; color: white; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.2s ease; box-shadow: 0 2px 8px rgba(26,115,232,0.3);"
                    onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'"
                    title="Toggle Chat">
                    <i class="fa fa-comments" style="font-size: 18px;"></i>
                </button>
            <?php endif; ?>

            <!-- Transcription Control -->
            <button id="transcriptionBtn" class="control-btn" onclick="toggleTranscriptionPanel()"
                style="width: 48px; height: 48px; border-radius: 50%; border: none; background: #ea4335; color: white; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.2s ease; box-shadow: 0 2px 8px rgba(234,67,53,0.3);"
                onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'"
                title="Stop Transcription & Save">
                <i class="fa fa-stop" style="font-size: 18px;"></i>
            </button>

            <!-- Leave Meeting -->
            <button id="leaveBtn" class="control-btn" onclick="leaveMeeting()"
                style="width: 48px; height: 48px; border-radius: 50%; border: none; background: #ea4335; color: white; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.2s ease; box-shadow: 0 2px 8px rgba(234,67,53,0.3);"
                onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                <i class="fa fa-phone" style="font-size: 18px; transform: rotate(135deg);"></i>
            </button>
        </div>

        <!-- Participants Row with Overlapping Circles -->
        <div class="participants-row" style="display: flex; align-items: center;padding: 12px 20px;">
            <div style="display: flex; align-items: center; gap: 8px; margin-right: 16px;">
                <div
                    style="width: 32px; height: 32px; background: #e3f2fd; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                    <i class="fa fa-users" style="color: #1976d2; font-size: 14px;"></i>
                </div>
                <div>
                    <div style="font-size: 13px; font-weight: 500; color: #202124;"><?= count($meeting['members']) ?>
                        participants</div>
                    <div style="font-size: 11px; color: #5f6368;">In meeting</div>
                </div>
            </div>

            <div class="participants-avatars" style="display: flex; align-items: center;">
                <?php
                $displayCount = min(6, count($meeting['members'])); // Show max 6 avatars
                $remainingCount = count($meeting['members']) - $displayCount;

                for ($i = 0; $i < $displayCount; $i++):
                    $member = $meeting['members'][$i];
                    $isHost = ($member['user_id'] == $meeting['host_id']);
                    $isCurrentUser = ($member['user_id'] == $userId);

                    // Google Meet style colors
                    $colors = ['#1a73e8', '#34a853', '#ea4335', '#fbbc04', '#9c27b0', '#ff5722'];
                    $colorIndex = $i % count($colors);
                    $bgColor = $colors[$colorIndex];
                ?>
                    <div class="participant-avatar"
                        style="width: 40px; height: 40px; background: <?= $bgColor ?>; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-left: -8px; border: 3px solid #ffffff; position: relative; cursor: pointer; transition: all 0.2s ease; z-index: <?= $displayCount - $i ?>; box-shadow: 0 2px 8px rgba(0,0,0,0.15);"
                        onmouseover="showParticipantTooltip(this, '<?= Html::encode($member['name']) ?>', '<?= Html::encode($member['role_name']) ?>', '<?= Html::encode($member['email']) ?>', <?= $isHost ? 'true' : 'false' ?>, <?= $isCurrentUser ? 'true' : 'false' ?>, <?= $member['can_speak'] ? 'true' : 'false' ?>, <?= $member['can_share_video'] ? 'true' : 'false' ?>, <?= $member['can_share_screen'] ? 'true' : 'false' ?>); this.style.transform='scale(1.1) translateY(-2px)'; this.style.boxShadow='0 4px 16px rgba(0,0,0,0.2)'; this.style.zIndex='1000';"
                        onmouseout="hideParticipantTooltip(); this.style.transform='scale(1) translateY(0)'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.15)'; this.style.zIndex='<?= $displayCount - $i ?>';">

                        <span style="color: white; font-size: 14px; font-weight: 500;">
                            <?= strtoupper(substr($member['name'], 0, 1)) ?>
                        </span>

                        <!-- Host indicator -->
                        <?php if ($isHost): ?>
                            <div
                                style="position: absolute; bottom: -2px; right: -2px; width: 14px; height: 14px; background: #fbbc04; border-radius: 50%; border: 2px solid white; display: flex; align-items: center; justify-content: center; box-shadow: 0 1px 3px rgba(0,0,0,0.2);">
                                <i class="fa fa-crown" style="font-size: 7px; color: white;"></i>
                            </div>
                        <?php endif; ?>

                        <!-- Current user indicator -->
                        <?php if ($isCurrentUser): ?>
                            <div
                                style="position: absolute; top: -2px; right: -2px; width: 14px; height: 14px; background: #34a853; border-radius: 50%; border: 2px solid white; display: flex; align-items: center; justify-content: center; box-shadow: 0 1px 3px rgba(0,0,0,0.2);">
                                <i class="fa fa-check" style="font-size: 7px; color: white;"></i>
                            </div>
                        <?php endif; ?>

                        <!-- Online status indicator -->
                        <div
                            style="position: absolute; bottom: 2px; left: 2px; width: 8px; height: 8px; background: #34a853; border-radius: 50%; border: 2px solid white; box-shadow: 0 1px 2px rgba(0,0,0,0.2);">
                        </div>
                    </div>
                <?php endfor; ?>

                <!-- Show remaining count if there are more participants -->
                <?php if ($remainingCount > 0): ?>
                    <div class="remaining-count"
                        style="width: 40px; height: 40px; background: #e8eaed; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-left: -8px; border: 3px solid #ffffff; font-size: 12px; font-weight: 500; color: #5f6368; cursor: pointer; transition: all 0.2s ease;"
                        title="<?= $remainingCount ?> more participants"
                        onmouseover="this.style.background='#dadce0'; this.style.transform='scale(1.1)';"
                        onmouseout="this.style.background='#e8eaed'; this.style.transform='scale(1)';">
                        +<?= $remainingCount ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>

<style>
    @keyframes pulse {
        0% {
            opacity: 1;
        }

        50% {
            opacity: 0.5;
        }

        100% {
            opacity: 1;
        }
    }

    .meeting-header {
        font-family: 'Google Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
        background: #ffffff;
        color: #202124;
        padding: 20px 24px;
        margin-bottom: 20px;
        border-radius: 16px;
        box-shadow: 0 1px 3px rgba(60, 64, 67, 0.3), 0 4px 8px 3px rgba(60, 64, 67, 0.15);
        border: 1px solid #dadce0;
        position: relative;
        overflow: hidden;
    }

    .meeting-header .fa {
        filter: none;
    }

    .participant-avatar {
        will-change: transform;
    }

    .participant-avatar:hover {
        z-index: 1000 !important;
    }

    .meeting-details-row {
        flex-wrap: wrap;
        gap: 16px;
    }

    .meeting-info {
        flex: 1;
        min-width: 300px;
    }

    .participants-row {
        flex: 0 0 auto;
    }

    @media (max-width: 1024px) {
        .meeting-details-row {
            flex-direction: column;
            align-items: stretch;
        }

        .meeting-info {
            min-width: auto;
        }

        .participants-row {
            justify-content: center;
        }
    }

    @media (max-width: 768px) {
        .meeting-header {
            padding: 16px 20px;
        }

        .meeting-title-row h2 {
            font-size: 20px;
        }

        .meeting-info {
            flex-direction: column;
            gap: 16px;
        }

        .meeting-info>div {
            justify-content: flex-start;
        }

        .quick-stats-row {
            flex-wrap: wrap;
            gap: 12px;
            justify-content: center;
        }

        .participants-avatars {
            flex-wrap: wrap;
            gap: 8px;
        }

        .participant-avatar {
            margin-left: 0;
        }
    }

    @media (max-width: 480px) {
        .meeting-header {
            padding: 12px 16px;
        }

        .meeting-title-row h2 {
            font-size: 18px;
        }

        .meeting-info>div {
            flex-direction: column;
            align-items: flex-start;
            gap: 4px;
        }

        .quick-stats-row {
            flex-direction: column;
            gap: 8px;
        }
    }
</style>