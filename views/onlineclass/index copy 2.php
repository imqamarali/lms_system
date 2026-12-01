<?php

use yii\widgets\LinkPager;
?>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li><i class="ace-icon fa fa-home home-icon"></i> <a href="index.php">Online Classes</a></li>
                <li class="active">Scheduled Meetings</li>
            </ul>
        </div>

        <div class="page-content">
            <form id="searchForm" method="post" style="display: flex; flex-wrap: wrap;"
                onsubmit="event.preventDefault(); searchMeetings();">
                <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />
                <input type="hidden" name="for" value="search" />
                <div class="widget-toolbar" style="padding: 8px 10px">
                    <input type="text" class="form-control" name="host_name" placeholder="Enter Host Name" />
                </div>
                <div class="widget-toolbar" style="padding: 8px 10px">
                    <input type="text" class="form-control" name="meeting_code" placeholder="Enter Meeting Code" />
                </div>
                <div class="widget-toolbar" style="padding: 8px 10px">
                    <input type="text" class="form-control" name="member_name" placeholder="Enter Member Name" />
                </div>
                <div class="widget-toolbar" style="padding: 8px 10px">
                    <input type="date" class="form-control" name="date" placeholder="Select Date" />
                </div>
                <div class="widget-toolbar" style="padding: 8px 10px">
                    <button type="submit" class="ace-icon fa fa-search icon-on-right bigger-110"
                        style="cursor: pointer; background: transparent; border: none;"></button>
                </div>
            </form>

            <script>
            function searchMeetings() {
                $.ajax({
                    url: 'index.php?r=onlineclass/index',
                    type: 'POST',
                    data: $('#searchForm').serialize(),
                    beforeSend: function() {
                        $('#meet_body').html(
                            '<tr><td colspan="9" class="text-center">Loading...</td></tr>');
                    },
                    success: function(data) {
                        // Ensure the response is HTML and contains #meet_body
                        const newBody = $(data).find('#meet_body').html();
                        if (newBody) {
                            $('#meet_body').html(newBody);
                        } else {
                            $('#meet_body').html(
                                '<tr><td colspan="9" class="text-center">No results found.</td></tr>');
                        }
                    },
                    error: function() {
                        $('#meet_body').html(
                            '<tr><td colspan="9" class="text-center">Search failed. Please try again.</td></tr>'
                        );
                    }
                });
            }
            </script>


            <div class="clearfix mt-3"></div>

            <div class="widget-box">
                <div class="widget-header">
                    <h4 class="widget-title lighter smaller">Scheduled Meetings</h4>
                    <div class="widget-toolbar" style="padding: 8px 10px">
                        <span class="input-icon">
                            <a href="index.php?r=onlineclass/new_meeting">New Meeting <i
                                    class="ace-icon fa fa-arrow-right icon-on-right bigger-110"></i></a>
                        </span>
                    </div>
                </div>

                <div class="inbox-container">
                    <!-- <div class="inbox-header">
                        <div class="inbox-header-row">
                            <div class="inbox-col-checkbox" style="width: 40px;">
                                <input type="checkbox" id="selectAll" onchange="toggleSelectAll()">
                            </div>
                            <div class="inbox-col-subject" style="width: 20%;">
                                <strong>Meeting Title</strong>
                            </div>
                            <div class="inbox-col-members" style="width: 25%;">
                                <strong>Members</strong>
                            </div>
                            <div class="inbox-col-time" style="width: 15%;">
                                <strong>Schedule</strong>
                            </div>
                            <div class="inbox-col-status" style="width: 8%;">
                                <strong>Status</strong>
                            </div>
                            <div class="inbox-col-actions" style="width: 15%;">
                                <strong>Actions</strong>
                            </div>
                        </div>
                    </div> -->
                    <div class="inbox-body">
                        <div id="meet_body">
                            <?php if (!empty($meetings)): ?>
                            <?php foreach ($meetings as $index => $meeting): ?>
                            <?php
                                    date_default_timezone_set('Asia/Karachi');
                                    $start = strtotime($meeting['start_datetime']);
                                    $end = strtotime($meeting['end_datetime']);
                                    $start_format = date('M d, h:i A', $start);
                                    $end_format = date('h:i A', $end);
                                    ?>
                            <div class="inbox-item" data-meeting-id="<?= $meeting['id'] ?>">
                                <div class="inbox-item-row">
                                    <div class="inbox-col-checkbox">
                                        <input type="checkbox" class="meeting-checkbox" value="<?= $meeting['id'] ?>">
                                    </div>
                                    <div class="inbox-col-subject">
                                        <div class="inbox-item-title">
                                            <strong><?= htmlspecialchars($meeting['title'] ?? 'Untitled Meeting') ?></strong>
                                        </div>
                                        <div class="inbox-item-preview">
                                            <span class="meeting-code">Room: <?= $meeting['room_code'] ?></span>
                                            <?php if ($meeting['recordings_count'] > 0): ?>
                                            <span class="recording-count">
                                                <i class="fa fa-film"></i> <?= $meeting['recordings_count'] ?>
                                                recording<?= $meeting['recordings_count'] > 1 ? 's' : '' ?>
                                            </span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="inbox-item-meta">
                                            <?php
                                                    $meetingType = $meeting['meeting_type'] ?? 'single';
                                                    $typeLabels = [
                                                        'single' => '<span class="type-badge single">Single</span>',
                                                        'daily' => '<span class="type-badge daily">Daily</span>',
                                                        'weekly' => '<span class="type-badge weekly">Weekly</span>'
                                                    ];
                                                    echo $typeLabels[$meetingType] ?? '<span class="type-badge single">Single</span>';
                                                    ?>
                                            <?php if (($meeting['auto_start'] ?? 0) == 1): ?>
                                            <span class="auto-start-badge">
                                                <i class="fa fa-play"></i> Auto
                                            </span>
                                            <?php endif; ?>
                                        </div>

                                        <div class="inbox-item-preview">
                                            <span class="recording-count">
                                                <i class="fa fa-user"></i>
                                                <?= htmlspecialchars($meeting['host_name']) ?>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="inbox-col-members">
                                        <?php if (!empty($meeting['members'])): ?>
                                        <div class="members-column">
                                            <div class="members-sub-columns">
                                                <?php foreach ($meeting['members'] as $member): ?>
                                                <div class="member-row-small">
                                                    <div class="member-info-small">
                                                        <div class="member-name-small">
                                                            <?= htmlspecialchars($member['name']) ?>&nbsp;&nbsp;&nbsp;<span
                                                                style="color: green">
                                                                (<?= htmlspecialchars($member['role_name']) ?>)</span>
                                                        </div>

                                                    </div>
                                                    <div class="member-access-small">
                                                        <div class="access-controls-small">
                                                            <label class="access-toggle-small" title="Audio">
                                                                <input type="checkbox" class="permission-checkbox"
                                                                    data-id="<?= $meeting['id'] ?>"
                                                                    data-permission="can_speak"
                                                                    <?= $member['can_speak'] ? 'checked' : '' ?>
                                                                    data-member-id="<?= $member['id'] ?>">
                                                                <span class="toggle-label-small">🎤</span>
                                                            </label>
                                                            <label class="access-toggle-small" title="Video">
                                                                <input type="checkbox" class="permission-checkbox"
                                                                    data-id="<?= $meeting['id'] ?>"
                                                                    data-permission="can_share_video"
                                                                    <?= $member['can_share_video'] ? 'checked' : '' ?>
                                                                    data-member-id="<?= $member['id'] ?>">
                                                                <span class="toggle-label-small">📹</span>
                                                            </label>
                                                            <label class="access-toggle-small" title="Screen">
                                                                <input type="checkbox" class="permission-checkbox"
                                                                    data-id="<?= $meeting['id'] ?>"
                                                                    data-permission="can_share_screen"
                                                                    <?= $member['can_share_screen'] ? 'checked' : '' ?>
                                                                    data-member-id="<?= $member['id'] ?>">
                                                                <span class="toggle-label-small">🖥️</span>
                                                            </label>
                                                            <label class="access-toggle-small" title="Allowed">
                                                                <input type="checkbox" class="permission-checkbox"
                                                                    data-id="<?= $meeting['id'] ?>"
                                                                    data-permission="is_allowed"
                                                                    <?= $member['is_allowed'] ? 'checked' : '' ?>
                                                                    data-member-id="<?= $member['id'] ?>">
                                                                <span class="toggle-label-small">✅</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                        <?php else: ?>
                                        <div class="no-members">
                                            <span class="text-muted">No members</span>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="inbox-col-time">
                                        <div class="schedule-info">
                                            <div class="schedule-date"><?= $start_format ?></div>
                                            <div class="schedule-time"><?= $end_format ?></div>
                                            <div class="countdown" data-start="<?= $start ?>" data-end="<?= $end ?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="inbox-col-status">
                                        <?php
                                                $status = $meeting['status'] ?? 'scheduled';
                                                $statusLabels = [
                                                    'scheduled' => '<span class="status-badge scheduled">Scheduled</span>',
                                                    'ongoing' => '<span class="status-badge ongoing">Live</span>',
                                                    'ended' => '<span class="status-badge ended">Ended</span>',
                                                    'canceled' => '<span class="status-badge cancelled">Cancelled</span>'
                                                ];
                                                echo $statusLabels[$status] ?? '<span class="status-badge scheduled">Scheduled</span>';
                                                ?>
                                    </div>
                                    <div class="inbox-col-actions">
                                        <div class="action-buttons">
                                            <button class="action-btn edit-btn"
                                                onclick="submitPostRequest('<?= $meeting['id'] ?>')"
                                                title="Edit Meeting">
                                                <i class="fa fa-pencil"></i>
                                            </button>
                                            <button class="action-btn join-btn"
                                                onclick="submitJoinRequest('<?= $meeting['id'] ?>')"
                                                title="Join Meeting">
                                                <i class="fa fa-video-camera"></i>
                                            </button>
                                            <button class="action-btn recordings-btn" title="View Recordings">
                                                <a
                                                    href="index.php?r=onlineclass/recordings&meeting_id=<?= $meeting['id'] ?>">
                                                    <i class="fa fa-film"></i>
                                                </a>
                                            </button>
                                            <div class="dropdown">
                                                <button class="action-btn more-btn dropdown-toggle"
                                                    data-toggle="dropdown" title="More Options">
                                                    <i class="fa fa-ellipsis-v"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-right">
                                                    <?php if ($meeting['status'] !== 'canceled' && $meeting['status'] !== 'ended'): ?>
                                                    <li>
                                                        <a href="javascript:void(0);"
                                                            onclick="cancelMeeting('<?= $meeting['id'] ?>')">
                                                            <i class="fa fa-times text-danger"></i> Cancel Meeting
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:void(0);"
                                                            onclick="showRescheduleDialog('<?= $meeting['id'] ?>')">
                                                            <i class="fa fa-calendar text-warning"></i> Reschedule
                                                        </a>
                                                    </li>
                                                    <?php endif; ?>

                                                    <?php if (($meeting['auto_start'] ?? 0) == 0 && $meeting['status'] === 'scheduled'): ?>
                                                    <li>
                                                        <a href="javascript:void(0);"
                                                            onclick="toggleAutoStart('<?= $meeting['id'] ?>', 1)">
                                                            <i class="fa fa-play text-success"></i> Enable Auto Start
                                                        </a>
                                                    </li>
                                                    <?php elseif (($meeting['auto_start'] ?? 0) == 1 && $meeting['status'] === 'scheduled'): ?>
                                                    <li>
                                                        <a href="javascript:void(0);"
                                                            onclick="toggleAutoStart('<?= $meeting['id'] ?>', 0)">
                                                            <i class="fa fa-hand-paper-o text-warning"></i> Disable Auto
                                                            Start
                                                        </a>
                                                    </li>
                                                    <?php endif; ?>

                                                    <li class="divider"></li>
                                                    <li>
                                                        <a href="javascript:void(0);"
                                                            onclick="viewMeetingHistory('<?= $meeting['id'] ?>')">
                                                            <i class="fa fa-history text-info"></i> View History
                                                        </a>
                                                    </li>

                                                    <?php if (!empty($meeting['cancellation_reason'])): ?>
                                                    <li>
                                                        <a href="javascript:void(0);"
                                                            onclick="showCancellationReason('<?= $meeting['cancellation_reason'] ?>')">
                                                            <i class="fa fa-info-circle text-info"></i> Cancellation
                                                            Reason
                                                        </a>
                                                    </li>
                                                    <?php endif; ?>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                            <?php else: ?>
                            <div class="inbox-empty">
                                <div class="empty-state">
                                    <i class="fa fa-inbox fa-3x"></i>
                                    <h3>No meetings found</h3>
                                    <p>Create your first meeting to get started</p>
                                    <a href="index.php?r=onlineclass/new_meeting" class="btn btn-primary">
                                        <i class="fa fa-plus"></i> Create Meeting
                                    </a>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-3">
                    <?= LinkPager::widget([
                        'pagination' => $pages,
                        'options' => ['class' => 'pagination justify-content-center'],
                        'linkOptions' => ['class' => 'page-link'],
                        'activePageCssClass' => 'active',
                    ]); ?>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).on('change', '.permission-checkbox', function() {
    var permission = $(this).data('permission');
    var memberId = $(this).data('member-id');
    var meetingId = $(this).data('id');
    var isChecked = $(this).prop('checked') ? 1 : 0;

    $.ajax({
        url: 'index.php?r=onlineclass/changepermission',
        type: 'POST',
        data: {
            _csrf: '<?= Yii::$app->request->getCsrfToken() ?>',
            id: meetingId,
            member_id: memberId,
            permission: permission,
            value: isChecked
        },
        success: function(response) {
            if (response.status !== 'success') {
                alert('Failed to update permission.');
            }
        },
        error: function() {
            alert('Error occurred while updating permission.');
        }
    });
});

function submitPostRequest(meetingId) {
    var form = document.createElement('form');
    form.method = 'POST';
    form.action = 'index.php?r=onlineclass/new_meeting';

    form.innerHTML = `
            <input type="hidden" name="show_edit" value="yes_doit">
            <input type="hidden" name="id" value="${meetingId}">
            <input type="hidden" name="_csrf" value="<?= Yii::$app->request->csrfToken ?>">
        `;

    document.body.appendChild(form);
    form.submit();
}

function submitJoinRequest(meetingId) {
    var form = document.createElement('form');
    form.method = 'POST';
    form.action = 'index.php?r=onlineclass/room';

    form.innerHTML = `
            <input type="hidden" name="id" value="${meetingId}">
            <input type="hidden" name="for" value="joining">
            <input type="hidden" name="_csrf" value="<?= Yii::$app->request->csrfToken ?>">
        `;

    document.body.appendChild(form);
    form.submit();
}

function updateCountdown() {
    const countdowns = document.querySelectorAll('.countdown');
    const now = Math.floor(Date.now() / 1000);

    countdowns.forEach(el => {
        const start = parseInt(el.dataset.start);
        const end = parseInt(el.dataset.end);
        let diff = 0;
        let label = '';

        if (now < start) {
            diff = start - now;
            label = 'Starts in ';
            el.style.color = 'orange';
        } else if (now >= start && now <= end) {
            diff = end - now;
            label = 'Ends in ';
            el.style.color = (diff < 1800) ? 'red' : 'blue';
        } else {
            el.textContent = 'Meeting Ended';
            el.style.color = 'gray';
            return;
        }

        const days = Math.floor(diff / 86400);
        diff %= 86400;
        const hours = Math.floor(diff / 3600);
        diff %= 3600;
        const minutes = Math.floor(diff / 60);
        const seconds = diff % 60;

        const timeStr =
            (days ? days + 'd ' : '') +
            (hours ? hours + 'h ' : '') +
            (minutes ? minutes + 'm ' : '') +
            seconds + 's';

        el.textContent = label + timeStr;
    });
}

setInterval(updateCountdown, 1000);
updateCountdown();

// View Recordings Function
function viewRecordings(meetingId, meetingTitle) {
    $.ajax({
        url: 'index.php?r=onlineclass/getrecordings',
        type: 'GET',
        data: {
            meeting_id: meetingId
        },
        dataType: 'json',
        beforeSend: function() {
            $('#recordingsModalTitle').text('Loading recordings...');
            $('#recordingsGallery').html(
                '<div class="text-center"><i class="fa fa-spinner fa-spin fa-3x"></i><p>Loading recordings...</p></div>'
            );
            $('#recordingsModal').modal('show');
        },
        success: function(response) {
            if (response.success && response.recordings) {
                $('#recordingsModalTitle').text('Recordings - ' + meetingTitle);

                if (response.recordings.length > 0) {
                    let html = '<div class="row recordings-gallery">';

                    response.recordings.forEach((recording, index) => {
                        const fileSize = formatFileSize(recording.file_size);
                        const recordedDate = new Date(recording.recorded_at).toLocaleString();

                        html += `
                                <div class="col-md-6 col-lg-4 mb-4">
                                    <div class="recording-card">
                                        <div class="recording-thumbnail" onclick="playRecording('${recording.file_path}', '${recording.file_name}')">
                                            <i class="fa fa-play-circle-o"></i>
                                            <div class="play-overlay">
                                                <i class="fa fa-play"></i>
                                            </div>
                                        </div>
                                        <div class="recording-info">
                                            <h5 class="recording-title" title="${recording.file_name}">
                                                Recording #${index + 1}
                                            </h5>
                                            <p class="recording-meta">
                                                <i class="fa fa-calendar"></i> ${recordedDate}<br>
                                                <i class="fa fa-user"></i> ${recording.recorded_by_name || 'Unknown'}<br>
                                                <i class="fa fa-file"></i> ${fileSize}
                                            </p>
                                            <div class="recording-actions">
                                                <button class="btn btn-sm btn-primary" onclick="playRecording('${recording.file_path}', '${recording.file_name}')">
                                                    <i class="fa fa-play"></i> Play
                                                </button>
                                                <a href="${recording.file_path}" download="${recording.file_name}" class="btn btn-sm btn-success">
                                                    <i class="fa fa-download"></i> Download
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            `;
                    });

                    html += '</div>';
                    $('#recordingsGallery').html(html);
                } else {
                    $('#recordingsGallery').html(
                        '<div class="alert alert-info"><i class="fa fa-info-circle"></i> No recordings found for this meeting.</div>'
                    );
                }
            } else {
                $('#recordingsGallery').html(
                    '<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> Failed to load recordings.</div>'
                );
            }
        },
        error: function() {
            $('#recordingsGallery').html(
                '<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> Error loading recordings.</div>'
            );
        }
    });
}

function playRecording(filePath, fileName) {
    $('#videoPlayerTitle').text(fileName);
    $('#videoPlayer source').attr('src', filePath);
    $('#videoPlayer')[0].load();
    $('#videoPlayerModal').modal('show');
}

function formatFileSize(bytes) {
    if (!bytes) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
}
</script>

<!-- Recordings Gallery Modal -->
<div class="modal fade" id="recordingsModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" style="max-width: 90%;">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title" id="recordingsModalTitle">Recordings</h4>
            </div>
            <div class="modal-body">
                <div id="recordingsGallery"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Video Player Modal -->
<div class="modal fade" id="videoPlayerModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title" id="videoPlayerTitle">Recording Player</h4>
            </div>
            <div class="modal-body">
                <video id="videoPlayer" width="100%" controls controlsList="nodownload">
                    <source src="" type="video/mp4">
                    <source src="" type="video/webm">
                    Your browser does not support the video tag.
                </video>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<style>
.recordings-gallery {
    padding: 15px;
}

.recording-card {
    border: 1px solid #ddd;
    border-radius: 8px;
    overflow: hidden;
    transition: all 0.3s ease;
    background: white;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.recording-card:hover {
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    transform: translateY(-2px);
}

.recording-thumbnail {
    position: relative;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    height: 180px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
}

.recording-thumbnail>.fa {
    font-size: 80px;
    color: rgba(255, 255, 255, 0.8);
}

.play-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.4);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.recording-thumbnail:hover .play-overlay {
    opacity: 1;
}

.play-overlay .fa {
    font-size: 60px;
    color: white;
}

.recording-info {
    padding: 15px;
}

.recording-title {
    font-size: 16px;
    font-weight: bold;
    margin: 0 0 10px 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.recording-meta {
    font-size: 13px;
    color: #666;
    margin-bottom: 10px;
    line-height: 1.8;
}

.recording-meta i {
    width: 20px;
    text-align: center;
}

.recording-actions {
    display: flex;
    gap: 8px;
}

.recording-actions .btn {
    flex: 1;
}

#videoPlayer {
    background: #000;
    border-radius: 4px;
}

#videoPlayerModal .modal-body {
    padding: 0;
}

#videoPlayerModal video {
    display: block;
}

/* Enhanced meeting management styles */
.btn-group .dropdown-menu {
    min-width: 200px;
}

.dropdown-menu li a {
    padding: 8px 16px;
    display: block;
    text-decoration: none;
}

.dropdown-menu li a:hover {
    background-color: #f5f5f5;
}

.label {
    display: inline-block;
    padding: 4px 8px;
    font-size: 11px;
    font-weight: bold;
    line-height: 1;
    text-align: center;
    white-space: nowrap;
    vertical-align: baseline;
    border-radius: 3px;
}

.label-info {
    background-color: #5bc0de;
    color: white;
}

.label-success {
    background-color: #5cb85c;
    color: white;
}

.label-warning {
    background-color: #f0ad4e;
    color: white;
}

.label-danger {
    background-color: #d9534f;
    color: white;
}

.label-default {
    background-color: #777;
    color: white;
}

/* Cool Modern UI Styles */
.inbox-container {
    background: #fafbfc;
    border: 1px solid #e1e5e9;
    border-radius: 12px;
    overflow: hidden;
    margin: 20px 0;
}

.inbox-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 0;
    border-bottom: none;
    position: relative;
}

.inbox-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.9) 0%, rgba(118, 75, 162, 0.9) 100%);
    backdrop-filter: blur(10px);
}

.inbox-header-row {
    display: flex;
    align-items: center;
    padding: 15px 20px;
    font-weight: 600;
    font-size: 14px;
    position: relative;
    z-index: 1;
}

.inbox-body {
    max-height: 600px;
    overflow-y: auto;
    background: #fff;
}

.inbox-item {
    border-bottom: 1px solid #f1f3f4;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    cursor: pointer;
    background: #fff;
    position: relative;
}

.inbox-item:hover {
    background: linear-gradient(135deg, #f8f9ff 0%, #f0f4ff 100%);
    border-left: 4px solid #667eea;
}

.inbox-item::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 0;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    transition: width 0.3s ease;
}

.inbox-item:hover::before {
    width: 4px;
}

.inbox-item:last-child {
    border-bottom: none;
}

.inbox-item-row {
    display: flex;
    align-items: center;
    padding: 8px 16px;
    min-height: 50px;
}

.inbox-col-checkbox {
    width: 40px;
    text-align: center;
}

.inbox-col-subject {
    flex: 1;
    min-width: 0;
    padding-right: 15px;
}

.inbox-col-from {
    width: 15%;
    padding-right: 15px;
}

.inbox-col-time {
    width: 20%;
    padding-right: 15px;
}

.inbox-col-status {
    width: 10%;
    padding-right: 15px;
    text-align: center;
}

.inbox-col-members {
    width: 25%;
    padding-right: 15px;
}

.inbox-col-actions {
    width: 15%;
    text-align: right;
}

.inbox-item-title {
    font-size: 14px;
    font-weight: 600;
    color: #333;
    margin-bottom: 3px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    line-height: 1.3;
}

.inbox-item-preview {
    font-size: 10px;
    color: #666;
    margin-bottom: 4px;
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    line-height: 1.2;
}

.meeting-code {
    background: #e3f2fd;
    color: #1976d2;
    padding: 1px 5px;
    border-radius: 3px;
    font-size: 9px;
    font-weight: 500;
    line-height: 1.4;
}

.member-count {
    background: #f3e5f5;
    color: #7b1fa2;
    padding: 1px 5px;
    border-radius: 3px;
    font-size: 9px;
    font-weight: 500;
    line-height: 1.4;
}

.recording-count {
    background: #e8f5e8;
    color: #388e3c;
    padding: 1px 5px;
    border-radius: 3px;
    font-size: 9px;
    font-weight: 500;
    line-height: 1.4;
}

.inbox-item-meta {
    display: flex;
    gap: 6px;
    align-items: center;
}


/* Host Chip Styles */
.host-chip {
    background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
    border: 1px solid #bbdefb;
    border-radius: 16px;
    padding: 4px 10px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
    display: inline-block;
}

.host-chip:hover {
    background: linear-gradient(135deg, #1976d2 0%, #1565c0 100%);
    border-color: #1976d2;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(25, 118, 210, 0.3);
}

.host-chip::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s ease;
}

.host-chip:hover::before {
    left: 100%;
}

.host-chip-content {
    display: flex;
    align-items: center;
    gap: 6px;
    position: relative;
    z-index: 1;
}

.host-avatar {
    width: 20px;
    height: 20px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 9px;
    font-weight: bold;
    flex-shrink: 0;
}

.host-chip:hover .host-avatar {
    background: rgba(255, 255, 255, 0.2);
    color: white;
}

.host-details {
    display: flex;
    flex-direction: column;
    min-width: 0;
}

.host-name-chip {
    font-weight: 600;
    color: #1976d2;
    font-size: 11px;
    line-height: 1.2;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    transition: color 0.3s ease;
}

.host-chip:hover .host-name-chip {
    color: white;
}

.host-title-chip {
    font-weight: 500;
    color: #1565c0;
    font-size: 8px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    line-height: 1;
    transition: color 0.3s ease;
}

.host-chip:hover .host-title-chip {
    color: rgba(255, 255, 255, 0.8);
}

.schedule-info {
    text-align: left;
}

.schedule-date {
    font-weight: 600;
    color: #333;
    font-size: 11px;
    margin-bottom: 2px;
    line-height: 1.2;
}

.schedule-time {
    font-size: 10px;
    color: #666;
    margin-bottom: 3px;
    line-height: 1.2;
}


.status-badge.ongoing {
    background: linear-gradient(135deg, #4caf50 0%, #45a049 100%);
    color: white;
    position: relative;
    overflow: hidden;
}

.status-badge.ongoing::after {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    animation: shimmer 3s infinite;
}

.status-badge.ended {
    background: #f5f5f5;
    color: #666;
}

.status-badge.cancelled {
    background: #ffebee;
    color: #d32f2f;
}

@keyframes shimmer {
    0% {
        left: -100%;
    }

    100% {
        left: 100%;
    }
}

.action-buttons {
    display: flex;
    gap: 4px;
    justify-content: flex-end;
}

.inbox-empty {
    padding: 60px 20px;
    text-align: center;
}

.empty-state {
    color: #666;
}

.empty-state i {
    color: #ddd;
    margin-bottom: 20px;
}

.empty-state h3 {
    margin: 15px 0 10px 0;
    color: #333;
}

.empty-state p {
    margin-bottom: 20px;
    color: #666;
}

/* Responsive Design */
@media (max-width: 768px) {

    .inbox-header-row,
    .inbox-item-row {
        flex-direction: column;
        align-items: flex-start;
        padding: 15px;
    }

    .inbox-col-checkbox,
    .inbox-col-subject,
    .inbox-col-from,
    .inbox-col-members,
    .inbox-col-time,
    .inbox-col-status,
    .inbox-col-actions {
        width: 100%;
        margin-bottom: 8px;
    }

    .host-chip {
        padding: 4px 8px;
        border-radius: 16px;
    }

    .host-chip-content {
        gap: 6px;
    }

    .host-avatar {
        width: 20px;
        height: 20px;
        font-size: 9px;
    }

    .host-name-chip {
        font-size: 11px;
    }

    .host-title-chip {
        font-size: 8px;
    }

    .action-buttons {
        justify-content: flex-start;
    }

    .inbox-item-preview {
        flex-direction: column;
        gap: 4px;
    }
}

/* Checkbox Styling */
.meeting-checkbox {
    transform: scale(1.2);
    cursor: pointer;
}

/* Custom Scrollbar */
.inbox-body::-webkit-scrollbar {
    width: 6px;
}

.inbox-body::-webkit-scrollbar-track {
    background: #f1f1f1;
}

.inbox-body::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 3px;
}

.inbox-body::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}

/* Cool Member Display Styles */
.members-section {
    margin-top: 12px;
    padding: 12px;
    background: linear-gradient(135deg, #f8f9ff 0%, #f0f4ff 100%);
    border-radius: 8px;
    border: 1px solid #e3e8ff;
}

.members-header {
    margin-bottom: 8px;
}

.members-count {
    font-size: 11px;
    font-weight: 600;
    color: #667eea;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.members-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 8px;
}

.member-card {
    background: #fff;
    border: 1px solid #e1e5e9;
    border-radius: 6px;
    padding: 8px;
    transition: all 0.2s ease;
    position: relative;
    overflow: hidden;
}

.member-card:hover {
    border-color: #667eea;
    transform: translateY(-1px);
}

.member-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 3px;
    height: 100%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    opacity: 0;
    transition: opacity 0.2s ease;
}

.member-card:hover::before {
    opacity: 1;
}

.member-info {
    margin-bottom: 6px;
}

.member-name {
    font-size: 12px;
    font-weight: 600;
    color: #333;
    margin-bottom: 2px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.member-role {
    font-size: 10px;
    color: #666;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    font-weight: 500;
}

.access-controls {
    display: flex;
    gap: 4px;
    flex-wrap: wrap;
}

.access-toggle {
    position: relative;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 28px;
    height: 28px;
    border-radius: 6px;
    transition: all 0.2s ease;
    background: #f5f5f5;
    border: 1px solid #e1e5e9;
}

.access-toggle:hover {
    background: #e8f0fe;
    border-color: #667eea;
}

.access-toggle input[type="checkbox"] {
    position: absolute;
    opacity: 0;
    width: 100%;
    height: 100%;
    margin: 0;
    cursor: pointer;
}

.toggle-label {
    font-size: 12px;
    transition: all 0.2s ease;
    user-select: none;
}

.access-toggle input[type="checkbox"]:checked+.toggle-label {
    transform: scale(1.2);
}

.access-toggle input[type="checkbox"]:checked {
    background: #667eea;
}

.access-toggle:has(input[type="checkbox"]:checked) {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-color: #667eea;
    box-shadow: 0 2px 4px rgba(102, 126, 234, 0.3);
}

.access-toggle:has(input[type="checkbox"]:checked) .toggle-label {
    filter: brightness(0) invert(1);
}

/* Enhanced Action Buttons */
.action-btn {
    width: 28px;
    height: 28px;
    border: none;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    font-size: 11px;
    position: relative;
    overflow: hidden;
}

.action-btn::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    background: rgba(255, 255, 255, 0.3);
    border-radius: 50%;
    transform: translate(-50%, -50%);
    transition: all 0.3s ease;
}

.action-btn:hover::before {
    width: 100%;
    height: 100%;
}

.edit-btn {
    background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
    color: #1976d2;
    border: 1px solid #bbdefb;
}

.edit-btn:hover {
    background: linear-gradient(135deg, #1976d2 0%, #1565c0 100%);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(25, 118, 210, 0.4);
}

.join-btn {
    background: linear-gradient(135deg, #e8f5e8 0%, #c8e6c9 100%);
    color: #388e3c;
    border: 1px solid #c8e6c9;
}

.join-btn:hover {
    background: linear-gradient(135deg, #388e3c 0%, #2e7d32 100%);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(56, 142, 60, 0.4);
}

.recordings-btn {
    background: linear-gradient(135deg, #fff3e0 0%, #ffcc02 100%);
    color: #f57c00;
    border: 1px solid #ffcc02;
}

.recordings-btn:hover {
    background: linear-gradient(135deg, #f57c00 0%, #ef6c00 100%);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(245, 124, 0, 0.4);
}

.more-btn {
    background: linear-gradient(135deg, #f5f5f5 0%, #e0e0e0 100%);
    color: #666;
    border: 1px solid #e0e0e0;
}

.more-btn:hover {
    background: linear-gradient(135deg, #666 0%, #424242 100%);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(102, 102, 102, 0.4);
}

/* Cool Badge Styles */
.type-badge {
    padding: 2px 6px;
    border-radius: 10px;
    font-size: 8px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    border: 1px solid transparent;
    transition: all 0.2s ease;
    line-height: 1.3;
}

.type-badge.single {
    background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
    color: #1976d2;
    border-color: #bbdefb;
}

.type-badge.daily {
    background: linear-gradient(135deg, #e8f5e8 0%, #c8e6c9 100%);
    color: #388e3c;
    border-color: #c8e6c9;
}

.type-badge.weekly {
    background: linear-gradient(135deg, #fff3e0 0%, #ffcc02 100%);
    color: #f57c00;
    border-color: #ffcc02;
}

.auto-start-badge {
    background: linear-gradient(135deg, #e8f5e8 0%, #c8e6c9 100%);
    color: #388e3c;
    padding: 2px 5px;
    border-radius: 8px;
    font-size: 8px;
    font-weight: 600;
    border: 1px solid #c8e6c9;
    line-height: 1.3;
}

/* Enhanced Status Badges */
.status-badge {
    padding: 3px 10px;
    border-radius: 14px;
    font-size: 9px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    display: inline-block;
    border: 1px solid transparent;
    transition: all 0.2s ease;
    line-height: 1.3;
}

.status-badge.scheduled {
    background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
    color: #1976d2;
    border-color: #bbdefb;
}

.status-badge.ended {
    background: linear-gradient(135deg, #f5f5f5 0%, #e0e0e0 100%);
    color: #666;
    border-color: #e0e0e0;
}

.status-badge.cancelled {
    background: linear-gradient(135deg, #ffebee 0%, #ffcdd2 100%);
    color: #d32f2f;
    border-color: #ffcdd2;
}

/* Small Members Column Styles */
.members-column {
    border-radius: 6px;
}

.members-header-small {
    margin-bottom: 4px;
    text-align: center;
}

.members-count-small {
    font-size: 8px;
    font-weight: 700;
    color: #667eea;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    background: rgba(102, 126, 234, 0.1);
    padding: 1px 5px;
    border-radius: 8px;
    display: inline-block;
}

.members-sub-columns {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.member-row-small {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #fff;
    border: 1px solid #e1e5e9;
    border-radius: 4px;
    padding: 3px 5px;
    transition: all 0.2s ease;
}

.member-row-small:hover {
    border-color: #667eea;
    background: #f8f9ff;
}

.member-info-small {
    flex: 1;
    min-width: 0;
}

.member-name-small {
    font-size: 9px;
    font-weight: 600;
    color: #333;
    margin-bottom: 1px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    line-height: 1.2;
}

.member-role-small {
    font-size: 7px;
    color: #666;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    font-weight: 500;
    line-height: 1.1;
}

.member-access-small {
    flex-shrink: 0;
    margin-left: 4px;
}

.access-controls-small {
    display: flex;
    gap: 2px;
}

.access-toggle-small {
    position: relative;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 18px;
    height: 18px;
    border-radius: 3px;
    transition: all 0.2s ease;
    background: #f5f5f5;
    border: 1px solid #e1e5e9;
}

.access-toggle-small:hover {
    background: #e8f0fe;
    border-color: #667eea;
}

.access-toggle-small input[type="checkbox"] {
    position: absolute;
    opacity: 0;
    width: 100%;
    height: 100%;
    margin: 0;
    cursor: pointer;
}

.toggle-label-small {
    font-size: 7px;
    transition: all 0.2s ease;
    user-select: none;
    line-height: 1;
}

.access-toggle-small input[type="checkbox"]:checked+.toggle-label-small {
    transform: scale(1.1);
}

.access-toggle-small:has(input[type="checkbox"]:checked) {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-color: #667eea;
    box-shadow: 0 1px 3px rgba(102, 126, 234, 0.3);
}

.access-toggle-small:has(input[type="checkbox"]:checked) .toggle-label-small {
    filter: brightness(0) invert(1);
}

.no-members {
    text-align: center;
    padding: 8px;
    color: #999;
    font-size: 10px;
    font-style: italic;
}

/* Responsive adjustments for members column */
@media (max-width: 1200px) {
    .inbox-col-members {
        width: 30%;
    }

    .members-sub-columns {
        gap: 3px;
    }

    .member-row-small {
        padding: 3px 4px;
    }

    .access-toggle-small {
        width: 18px;
        height: 18px;
    }

    .toggle-label-small {
        font-size: 7px;
    }
}

@media (max-width: 768px) {
    .inbox-col-members {
        width: 100%;
        margin-bottom: 8px;
    }

    .members-column {
        margin: 8px 0;
    }

    .member-row-small {
        flex-direction: column;
        align-items: flex-start;
        gap: 4px;
    }

    .member-access-small {
        margin-left: 0;
        align-self: flex-end;
    }
}
</style>

<script>
// Enhanced meeting management functions
function showRescheduleDialog(meetingId) {
    var newDate = prompt('Enter new date (YYYY-MM-DD):');
    if (newDate && newDate.trim()) {
        // Validate date format
        var dateRegex = /^\d{4}-\d{2}-\d{2}$/;
        if (!dateRegex.test(newDate)) {
            alert('Please enter date in YYYY-MM-DD format');
            return;
        }

        // Validate future date
        var selectedDate = new Date(newDate);
        var today = new Date();
        today.setHours(0, 0, 0, 0);

        if (selectedDate < today) {
            alert('Cannot reschedule to a past date');
            return;
        }

        rescheduleMeeting(meetingId, newDate);
    }
}

function toggleAutoStart(meetingId, enable) {
    var action = enable ? 'enable' : 'disable';
    if (confirm('Are you sure you want to ' + action + ' auto-start for this meeting?')) {
        $.ajax({
            url: 'index.php?r=onlineclass/toggleautostart',
            method: 'POST',
            data: {
                meeting_id: meetingId,
                auto_start: enable,
                _csrf: '<?= Yii::$app->request->csrfToken ?>'
            },
            success: function(response) {
                if (response.success) {
                    alert('Auto-start ' + action + 'd successfully!');
                    location.reload();
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function() {
                alert('Error updating auto-start setting. Please try again.');
            }
        });
    }
}

function viewMeetingHistory(meetingId) {
    $.ajax({
        url: 'index.php?r=onlineclass/meetinghistory',
        method: 'GET',
        data: {
            meeting_id: meetingId
        },
        success: function(response) {
            if (response.success) {
                var historyHtml = '<div class="meeting-history"><h4>Meeting History</h4>';
                if (response.history && response.history.length > 0) {
                    historyHtml += '<ul class="list-group">';
                    response.history.forEach(function(log) {
                        historyHtml += '<li class="list-group-item">';
                        historyHtml += '<strong>' + log.action + '</strong> - ';
                        historyHtml += log.reason + '<br>';
                        historyHtml += '<small class="text-muted">' + log.created_at +
                            '</small>';
                        historyHtml += '</li>';
                    });
                    historyHtml += '</ul>';
                } else {
                    historyHtml += '<p>No history available for this meeting.</p>';
                }
                historyHtml += '</div>';

                // Show in modal
                $('#recordingsModalTitle').text('Meeting History');
                $('#recordingsGallery').html(historyHtml);
                $('#recordingsModal').modal('show');
            } else {
                alert('Error loading meeting history: ' + response.message);
            }
        },
        error: function() {
            alert('Error loading meeting history. Please try again.');
        }
    });
}

function showCancellationReason(reason) {
    alert('Cancellation Reason:\n\n' + reason);
}

// Override the existing cancelMeeting function from new_meeting.php
function cancelMeeting(meetingId) {
    var reason = prompt('Please enter the reason for cancelling this meeting:');
    if (reason && reason.trim()) {
        $.ajax({
            url: 'index.php?r=onlineclass/cancelmeeting',
            method: 'POST',
            data: {
                meeting_id: meetingId,
                cancellation_reason: reason.trim(),
                _csrf: '<?= Yii::$app->request->csrfToken ?>'
            },
            success: function(response) {
                if (response.success) {
                    alert('Meeting cancelled successfully!');
                    location.reload();
                } else {
                    alert('Error cancelling meeting: ' + response.message);
                }
            },
            error: function() {
                alert('Error cancelling meeting. Please try again.');
            }
        });
    }
}

// Override the existing rescheduleMeeting function from new_meeting.php
function rescheduleMeeting(meetingId, newDate) {
    if (confirm('Are you sure you want to reschedule this meeting to ' + newDate + '?')) {
        $.ajax({
            url: 'index.php?r=onlineclass/reschedulemeeting',
            method: 'POST',
            data: {
                meeting_id: meetingId,
                new_date: newDate,
                _csrf: '<?= Yii::$app->request->csrfToken ?>'
            },
            success: function(response) {
                if (response.success) {
                    alert('Meeting rescheduled successfully!');
                    location.reload();
                } else {
                    alert('Error rescheduling meeting: ' + response.message);
                }
            },
            error: function() {
                alert('Error rescheduling meeting. Please try again.');
            }
        });
    }
}

// Auto-refresh countdown timers
setInterval(function() {
    $('.countdown').each(function() {
        var $this = $(this);
        var start = parseInt($this.data('start'));
        var end = parseInt($this.data('end'));
        var now = Math.floor(Date.now() / 1000);

        var status = '';
        if (now < start) {
            var diff = start - now;
            var hours = Math.floor(diff / 3600);
            var minutes = Math.floor((diff % 3600) / 60);
            var seconds = diff % 60;
            status = '<span class="status-badge scheduled">Starts in: ' +
                String(hours).padStart(2, '0') + ':' +
                String(minutes).padStart(2, '0') + ':' +
                String(seconds).padStart(2, '0') + '</span>';
        } else if (now >= start && now < end) {
            var diff = end - now;
            var hours = Math.floor(diff / 3600);
            var minutes = Math.floor((diff % 3600) / 60);
            var seconds = diff % 60;
            status = '<span class="status-badge ongoing">Ends in: ' +
                String(hours).padStart(2, '0') + ':' +
                String(minutes).padStart(2, '0') + ':' +
                String(seconds).padStart(2, '0') + '</span>';
        } else {
            status = '<span class="status-badge ended">Meeting Ended</span>';
        }

        $this.html(status);
    });
}, 1000);

// Select all functionality
function toggleSelectAll() {
    var selectAll = document.getElementById('selectAll');
    var checkboxes = document.querySelectorAll('.meeting-checkbox');

    checkboxes.forEach(function(checkbox) {
        checkbox.checked = selectAll.checked;
    });
}

// Individual checkbox change handler
$(document).on('change', '.meeting-checkbox', function() {
    var totalCheckboxes = $('.meeting-checkbox').length;
    var checkedCheckboxes = $('.meeting-checkbox:checked').length;

    $('#selectAll').prop('checked', totalCheckboxes === checkedCheckboxes);
});

// Enhanced inbox item interactions
$(document).on('click', '.inbox-item', function(e) {
    // Don't trigger if clicking on buttons or checkboxes
    if (!$(e.target).closest('.action-btn, .meeting-checkbox, .dropdown').length) {
        var meetingId = $(this).data('meeting-id');
        // You can add a detail view or other action here
        console.log('Meeting clicked:', meetingId);
    }
});
</script>