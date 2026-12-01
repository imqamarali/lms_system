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

<!-- Meeting Controls Header -->
<div class="meeting-controls-header"
  style="background: #f8f9fa; padding: 10px 20px; margin-bottom: 20px; border-radius: 6px; border: 1px solid #e9ecef;">
  <div class="row">
    <div class="col-md-8">
      <div class="control-buttons" style="display: flex; gap: 8px; align-items: center;">
        <button id="muteMic" class="btn btn-sm btn-warning" <?= !$canSpeak ? 'disabled' : '' ?>
          title="Toggle Microphone">
          <i class="fa fa-microphone"></i> <span class="btn-text">Mic</span>
        </button>

        <button id="toggleVideo" class="btn btn-sm btn-success" <?= !$canShareVideo ? 'disabled' : '' ?>
          title="Toggle Camera">
          <i class="fa fa-video-camera"></i> <span class="btn-text">Video</span>
        </button>

        <button id="shareScreen" class="btn btn-sm btn-info" <?= !$canShareScreen ? 'disabled' : '' ?>
          title="Share Screen">
          <i class="fa fa-desktop"></i> <span class="btn-text">Share</span>
        </button>

        <button id="recordingToggleBtn" class="btn btn-sm btn-danger"
          title="<?= $isAdmin ? 'Start Recording' : 'Recording (Admin Only)' ?>"
          <?= !$isAdmin ? 'disabled' : '' ?>>
          <i class="fa fa-circle"></i> <span class="btn-text">Record</span>
        </button>

        <button id="participantsBtn" class="btn btn-sm btn-info" title="Show Participants">
          <i class="fa fa-users"></i> <span class="btn-text">Participants</span>
        </button>

        <button id="chatToggleMainBtn" class="btn btn-sm btn-success" title="Show Chat">
          <i class="fa fa-comments"></i> <span class="btn-text">Chat</span>
        </button>
      </div>
    </div>

    <div class="col-md-4 text-right">
      <div class="meeting-time-info" style="font-size: 12px; color: #6c757d;">
        <i class="fa fa-clock-o" style="margin-right: 4px;"></i>
        <span id="current-datetime"></span>
      </div>
    </div>
  </div>
</div>

<!-- Main Meeting Content Area -->
<div class="meeting-content" style="display: flex; gap: 20px; height: 600px;">
  <!-- Participants Panel -->
  <div id="participantsPanel" class="participants-panel"
    style="width: 300px; background: #ffffff; border-radius: 12px; box-shadow: 0 1px 3px rgba(60,64,67,0.3), 0 4px 8px 3px rgba(60,64,67,0.15); border: 1px solid #dadce0; display: flex; flex-direction: column; overflow: hidden;">
    <!-- Panel Header -->
    <div class="panel-header" style="padding: 16px 20px; border-bottom: 1px solid #e8eaed; background: #f8f9fa;">
      <div style="display: flex; align-items: center; justify-content: space-between;">
        <h3
          style="margin: 0; font-size: 16px; font-weight: 600; color: #202124; display: flex; align-items: center; gap: 8px;">
          <i class="fa fa-users" style="color: #1a73e8;"></i>
          Participants
        </h3>
        <div class="participant-count"
          style="background: #e3f2fd; color: #1976d2; padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: 600;">
          <?= count($meeting['members']) ?>
        </div>
      </div>
    </div>

    <!-- Participants List -->
    <div class="participants-list-container" style="flex: 1; overflow-y: auto; padding: 8px;">
      <?php foreach ($meeting['members'] as $member): ?>
        <?php
        $isHost = ($member['user_id'] == $meeting['host_id']);
        $isCurrentUser = ($member['user_id'] == $userId);

        // Generate avatar colors based on name
        $colors = ['#1a73e8', '#34a853', '#ea4335', '#fbbc04', '#9c27b0', '#ff5722'];
        $colorIndex = array_search($member['user_id'], array_column($meeting['members'], 'user_id')) % count($colors);
        $bgColor = $colors[$colorIndex];
        ?>
        <div class="participant-item"
          style="display: flex; align-items: center; padding: 12px 16px; border-radius: 8px; margin-bottom: 4px; transition: background-color 0.2s ease; cursor: pointer;"
          onmouseover="this.style.backgroundColor='#f8f9fa'"
          onmouseout="this.style.backgroundColor='transparent'">

          <!-- Avatar -->
          <div class="participant-avatar-large"
            style="width: 40px; height: 40px; background: <?= $bgColor ?>; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 12px; position: relative; flex-shrink: 0;">
            <span style="color: white; font-size: 16px; font-weight: 600;">
              <?= strtoupper(substr($member['name'], 0, 1)) ?>
            </span>

            <!-- Status indicators -->
            <?php if ($isHost): ?>
              <div
                style="position: absolute; bottom: -2px; right: -2px; width: 16px; height: 16px; background: #fbbc04; border-radius: 50%; border: 2px solid white; display: flex; align-items: center; justify-content: center; box-shadow: 0 1px 3px rgba(0,0,0,0.2);">
                <i class="fa fa-crown" style="font-size: 8px; color: white;"></i>
              </div>
            <?php endif; ?>

            <?php if ($isCurrentUser): ?>
              <div
                style="position: absolute; top: -2px; right: -2px; width: 16px; height: 16px; background: #34a853; border-radius: 50%; border: 2px solid white; display: flex; align-items: center; justify-content: center; box-shadow: 0 1px 3px rgba(0,0,0,0.2);">
                <i class="fa fa-check" style="font-size: 8px; color: white;"></i>
              </div>
            <?php endif; ?>

            <!-- Online status -->
            <div
              style="position: absolute; bottom: 2px; left: 2px; width: 10px; height: 10px; background: #34a853; border-radius: 50%; border: 2px solid white; box-shadow: 0 1px 2px rgba(0,0,0,0.2);">
            </div>
          </div>

          <!-- Participant Info -->
          <div class="participant-info" style="flex: 1; min-width: 0;">
            <div style="display: flex; align-items: center; gap: 6px; margin-bottom: 2px;">
              <span
                style="font-size: 14px; font-weight: 600; color: #202124; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                <?= Html::encode($member['name']) ?>
              </span>
              <?php if ($isHost): ?>
                <span
                  style="background: #fff3e0; color: #f57c00; padding: 2px 6px; border-radius: 4px; font-size: 10px; font-weight: 600;">
                  <i class="fa fa-crown" style="margin-right: 2px;"></i>Host
                </span>
              <?php endif; ?>
              <?php if ($isCurrentUser): ?>
                <span
                  style="background: #e8f5e8; color: #388e3c; padding: 2px 6px; border-radius: 4px; font-size: 10px; font-weight: 600;">
                  <i class="fa fa-check" style="margin-right: 2px;"></i>You
                </span>
              <?php endif; ?>
            </div>
            <div style="font-size: 12px; color: #5f6368; margin-bottom: 4px;">
              <?= Html::encode($member['role_name']) ?>
            </div>
            <div style="font-size: 11px; color: #5f6368;">
              <?= Html::encode($member['email']) ?>
            </div>
          </div>

          <!-- Permissions Icons -->
          <div class="permissions-icons"
            style="display: flex; flex-direction: column; gap: 4px; margin-left: 8px;">
            <div style="display: flex; align-items: center; gap: 4px;">
              <i class="fa fa-microphone"
                style="font-size: 12px; color: <?= $member['can_speak'] ? '#34a853' : '#ea4335' ?>;"
                title="Can speak"></i>
              <i class="fa fa-video-camera"
                style="font-size: 12px; color: <?= $member['can_share_video'] ? '#34a853' : '#ea4335' ?>;"
                title="Can share video"></i>
            </div>
            <div style="display: flex; align-items: center; gap: 4px;">
              <i class="fa fa-desktop"
                style="font-size: 12px; color: <?= $member['can_share_screen'] ? '#34a853' : '#ea4335' ?>;"
                title="Can share screen"></i>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Panel Footer -->
    <div class="panel-footer" style="padding: 12px 20px; border-top: 1px solid #e8eaed; background: #f8f9fa;">
      <div
        style="display: flex; align-items: center; justify-content: space-between; font-size: 12px; color: #5f6368;">
        <span>Total: <?= count($meeting['members']) ?> participants</span>
        <span id="online-count"><?= count($meeting['members']) ?> online</span>
      </div>
    </div>
  </div>

  <!-- Video Display Area -->
  <div class="video-container" style="flex: 1; display: flex; flex-direction: column;">
    <div id="mainScreen" class="main-screen"
      style="background: #000; border-radius: 12px; flex: 1; position: relative; overflow: hidden; box-shadow: 0 1px 3px rgba(60,64,67,0.3), 0 4px 8px 3px rgba(60,64,67,0.15); border: 1px solid #dadce0;">
      <div class="recording-info" id="recordingInfo"
        style="display:none; position: absolute; top: 10px; left: 10px; background: rgba(220, 53, 69, 0.9); color: white; padding: 5px 10px; border-radius: 4px; font-size: 12px; z-index: 1000;">
        <i class="fa fa-circle"></i> Recording... <span id="recordingDuration">00:00</span>
      </div>

      <div class="connection-status" id="connectionStatus"
        style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: white; text-align: center;">
        <i class="fa fa-circle-o-notch fa-spin" style="font-size: 24px; margin-bottom: 10px;"></i>
        <div>Connecting...</div>
      </div>

      <!-- Video Grid Container -->
      <div id="videoGrid" class="video-grid"
        style="display: none; width: 100%; height: 100%; padding: 10px; box-sizing: border-box;">
        <!-- Video elements will be dynamically added here -->
      </div>
    </div>
  </div>
</div>

<!-- Participant Tooltip -->
<div id="participant-tooltip" class="participant-tooltip"
  style="display: none; position: absolute; z-index: 10000; background: #ffffff; border-radius: 12px; box-shadow: 0 8px 32px rgba(0,0,0,0.12), 0 2px 8px rgba(0,0,0,0.08); border: 1px solid #e8eaed; padding: 16px; min-width: 280px; max-width: 320px; font-family: 'Google Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
  <div class="tooltip-header"
    style="display: flex; align-items: center; margin-bottom: 12px; padding-bottom: 12px; border-bottom: 1px solid #e8eaed;">
    <div class="tooltip-avatar"
      style="width: 48px; height: 48px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 12px; font-size: 18px; font-weight: 600; color: white; position: relative;">
      <span class="avatar-initial"></span>
      <div class="status-indicator"
        style="position: absolute; bottom: 2px; right: 2px; width: 12px; height: 12px; background: #34a853; border-radius: 50%; border: 2px solid white;">
      </div>
    </div>
    <div class="tooltip-info" style="flex: 1;">
      <div class="participant-name"
        style="font-size: 16px; font-weight: 600; color: #202124; margin-bottom: 2px;"></div>
      <div class="participant-role" style="font-size: 13px; color: #5f6368; margin-bottom: 4px;"></div>
      <div class="participant-email" style="font-size: 12px; color: #5f6368;"></div>
    </div>
  </div>

  <div class="tooltip-badges" style="display: flex; gap: 8px; margin-bottom: 12px;">
    <div class="badge host-badge"
      style="display: none; background: #fff3e0; color: #f57c00; padding: 4px 8px; border-radius: 6px; font-size: 11px; font-weight: 600;">
      <i class="fa fa-crown" style="margin-right: 4px;"></i>Host
    </div>
    <div class="badge you-badge"
      style="display: none; background: #e8f5e8; color: #388e3c; padding: 4px 8px; border-radius: 6px; font-size: 11px; font-weight: 600;">
      <i class="fa fa-check" style="margin-right: 4px;"></i>You
    </div>
  </div>

  <div class="tooltip-permissions" style="margin-bottom: 12px;">
    <div style="font-size: 12px; font-weight: 600; color: #202124; margin-bottom: 8px;">Permissions</div>
    <div class="permissions-list" style="display: flex; flex-direction: column; gap: 6px;">
      <div class="permission-item" style="display: flex; align-items: center; gap: 8px;">
        <i class="fa fa-microphone permission-icon" style="width: 16px; text-align: center;"></i>
        <span class="permission-text" style="font-size: 12px; color: #5f6368;">Can speak</span>
      </div>
      <div class="permission-item" style="display: flex; align-items: center; gap: 8px;">
        <i class="fa fa-video-camera permission-icon" style="width: 16px; text-align: center;"></i>
        <span class="permission-text" style="font-size: 12px; color: #5f6368;">Can share video</span>
      </div>
      <div class="permission-item" style="display: flex; align-items: center; gap: 8px;">
        <i class="fa fa-desktop permission-icon" style="width: 16px; text-align: center;"></i>
        <span class="permission-text" style="font-size: 12px; color: #5f6368;">Can share screen</span>
      </div>
    </div>
  </div>

  <div class="tooltip-footer"
    style="display: flex; justify-content: space-between; align-items: center; padding-top: 12px; border-top: 1px solid #e8eaed;">
    <div class="connection-status" style="display: flex; align-items: center; gap: 6px;">
      <div class="status-dot" style="width: 8px; height: 8px; background: #34a853; border-radius: 50%;"></div>
      <span style="font-size: 11px; color: #5f6368;">Online</span>
    </div>
    <div class="join-time" style="font-size: 11px; color: #5f6368;">
      Joined now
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

  .participants-list::-webkit-scrollbar {
    width: 4px;
  }

  .participants-list::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.1);
    border-radius: 2px;
  }

  .participants-list::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.3);
    border-radius: 2px;
  }

  .participants-list::-webkit-scrollbar-thumb:hover {
    background: rgba(255, 255, 255, 0.5);
  }

  .control-buttons .btn {
    font-size: 11px;
    padding: 6px 12px;
    border-radius: 4px;
    transition: all 0.2s ease;
  }

  .control-buttons .btn:hover:not(:disabled) {
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
  }

  .control-buttons .btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
  }

  @media (max-width: 768px) {
    .meeting-header .col-md-6 {
      margin-bottom: 15px;
    }

    .control-buttons {
      flex-wrap: wrap;
      gap: 4px;
    }

    .control-buttons .btn {
      font-size: 10px;
      padding: 4px 8px;
    }

    .btn-text {
      display: none;
    }
  }

  /* Participant Tooltip Styles */
  .participant-tooltip {
    opacity: 0;
    transform: translateY(10px) scale(0.95);
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    pointer-events: none;
  }

  .participant-tooltip.show {
    opacity: 1;
    transform: translateY(0) scale(1);
    pointer-events: auto;
  }

  .participant-tooltip::before {
    content: '';
    position: absolute;
    top: -8px;
    left: 50%;
    transform: translateX(-50%);
    width: 0;
    height: 0;
    border-left: 8px solid transparent;
    border-right: 8px solid transparent;
    border-bottom: 8px solid #ffffff;
    z-index: 1;
  }

  .participant-tooltip::after {
    content: '';
    position: absolute;
    top: -9px;
    left: 50%;
    transform: translateX(-50%);
    width: 0;
    height: 0;
    border-left: 9px solid transparent;
    border-right: 9px solid transparent;
    border-bottom: 9px solid #e8eaed;
    z-index: 0;
  }

  .permission-icon {
    transition: color 0.2s ease;
  }

  .permission-icon.allowed {
    color: #34a853;
  }

  .permission-icon.denied {
    color: #ea4335;
  }

  .badge {
    animation: fadeInUp 0.3s ease;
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

  /* Participants Panel Styles */
  .participants-panel {
    font-family: 'Google Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
  }

  .participants-list-container::-webkit-scrollbar {
    width: 6px;
  }

  .participants-list-container::-webkit-scrollbar-track {
    background: #f1f3f4;
    border-radius: 3px;
  }

  .participants-list-container::-webkit-scrollbar-thumb {
    background: #dadce0;
    border-radius: 3px;
  }

  .participants-list-container::-webkit-scrollbar-thumb:hover {
    background: #bdc1c6;
  }

  .participant-item {
    border: 1px solid transparent;
    transition: all 0.2s ease;
  }

  .participant-item:hover {
    border-color: #e8eaed;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
  }

  .participant-avatar-large {
    transition: transform 0.2s ease;
  }

  .participant-item:hover .participant-avatar-large {
    transform: scale(1.05);
  }

  .permissions-icons i {
    transition: color 0.2s ease;
  }

  /* Responsive Design */
  @media (max-width: 1024px) {
    .meeting-content {
      flex-direction: column;
      height: auto;
    }

    .participants-panel {
      width: 100%;
      height: 300px;
      order: 2;
    }

    .video-container {
      order: 1;
      height: 400px;
    }
  }

  @media (max-width: 768px) {
    .meeting-content {
      gap: 12px;
    }

    .participants-panel {
      height: 250px;
    }

    .video-container {
      height: 300px;
    }

    .participant-item {
      padding: 8px 12px;
    }

    .participant-avatar-large {
      width: 32px;
      height: 32px;
    }

    .participant-avatar-large span {
      font-size: 14px;
    }
  }
</style>

<script>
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

    document.getElementById('meeting-duration').textContent = duration;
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
    document.getElementById('current-datetime').textContent = now.toLocaleDateString('en-US', options);
  }

  // Start the timers
  durationInterval = setInterval(updateMeetingDuration, 1000);
  setInterval(updateCurrentDateTime, 1000);

  // Initial calls
  updateMeetingDuration();
  updateCurrentDateTime();

  // Update connection status
  function updateConnectionStatus(status) {
    const statusElement = document.getElementById('connection-status');
    const statusText = statusElement.querySelector('span');

    switch (status) {
      case 'connected':
        statusText.textContent = 'Connected';
        statusText.style.color = '#4CAF50';
        break;
      case 'connecting':
        statusText.textContent = 'Connecting...';
        statusText.style.color = '#FF9800';
        break;
      case 'disconnected':
        statusText.textContent = 'Disconnected';
        statusText.style.color = '#f44336';
        break;
    }
  }

  // Update audio/video status
  function updateAudioStatus(muted) {
    const audioStatus = document.getElementById('audio-status');
    audioStatus.textContent = muted ? 'Muted' : 'Unmuted';
    audioStatus.style.color = muted ? '#f44336' : '#4CAF50';
  }

  function updateVideoStatus(off) {
    const videoStatus = document.getElementById('video-status');
    videoStatus.textContent = off ? 'Off' : 'On';
    videoStatus.style.color = off ? '#f44336' : '#4CAF50';
  }

  // Initialize status
  updateConnectionStatus('connecting');
  updateAudioStatus(true);
  updateVideoStatus(true);

  // Participant tooltip functions
  function showParticipantTooltip(element, name, role, email, isHost, isCurrentUser, canSpeak, canShareVideo,
    canShareScreen) {
    const tooltip = document.getElementById('participant-tooltip');

    // Get element position
    const rect = element.getBoundingClientRect();
    const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
    const scrollLeft = window.pageXOffset || document.documentElement.scrollLeft;

    // Calculate tooltip position
    const tooltipX = rect.left + scrollLeft + (rect.width / 2) - 140; // Center tooltip
    const tooltipY = rect.top + scrollTop - 10; // Above the avatar

    // Update tooltip content
    const avatarInitial = tooltip.querySelector('.avatar-initial');
    const participantName = tooltip.querySelector('.participant-name');
    const participantRole = tooltip.querySelector('.participant-role');
    const participantEmail = tooltip.querySelector('.participant-email');
    const hostBadge = tooltip.querySelector('.host-badge');
    const youBadge = tooltip.querySelector('.you-badge');
    const permissionIcons = tooltip.querySelectorAll('.permission-icon');

    // Set avatar initial and background color
    avatarInitial.textContent = name.charAt(0).toUpperCase();
    const colors = ['#1a73e8', '#34a853', '#ea4335', '#fbbc04', '#9c27b0', '#ff5722'];
    const colorIndex = name.charCodeAt(0) % colors.length;
    tooltip.querySelector('.tooltip-avatar').style.background = colors[colorIndex];

    // Set participant info
    participantName.textContent = name;
    participantRole.textContent = role;
    participantEmail.textContent = email;

    // Show/hide badges
    hostBadge.style.display = isHost ? 'block' : 'none';
    youBadge.style.display = isCurrentUser ? 'block' : 'none';

    // Update permissions
    const permissions = [{
        icon: permissionIcons[0],
        allowed: canSpeak
      },
      {
        icon: permissionIcons[1],
        allowed: canShareVideo
      },
      {
        icon: permissionIcons[2],
        allowed: canShareScreen
      }
    ];

    permissions.forEach(permission => {
      if (permission.allowed) {
        permission.icon.classList.add('allowed');
        permission.icon.classList.remove('denied');
      } else {
        permission.icon.classList.add('denied');
        permission.icon.classList.remove('allowed');
      }
    });

    // Position and show tooltip
    tooltip.style.left = tooltipX + 'px';
    tooltip.style.top = tooltipY + 'px';
    tooltip.style.display = 'block';

    // Trigger animation
    setTimeout(() => {
      tooltip.classList.add('show');
    }, 10);
  }

  function hideParticipantTooltip() {
    const tooltip = document.getElementById('participant-tooltip');
    tooltip.classList.remove('show');

    setTimeout(() => {
      tooltip.style.display = 'none';
    }, 200);
  }

  // Hide tooltip when clicking outside
  document.addEventListener('click', function(event) {
    const tooltip = document.getElementById('participant-tooltip');
    const avatars = document.querySelectorAll('.participant-avatar');

    let isAvatar = false;
    avatars.forEach(avatar => {
      if (avatar.contains(event.target)) {
        isAvatar = true;
      }
    });

    if (!isAvatar && !tooltip.contains(event.target)) {
      hideParticipantTooltip();
    }
  });
</script>