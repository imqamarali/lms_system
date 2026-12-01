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
                            '<tr><td colspan="8" class="text-center">Loading...</td></tr>');
                    },
                    success: function(data) {
                        // Ensure the response is HTML and contains #meet_body
                        const newBody = $(data).find('#meet_body').html();
                        if (newBody) {
                            $('#meet_body').html(newBody);
                        } else {
                            $('#meet_body').html(
                                '<tr><td colspan="8" class="text-center">No results found.</td></tr>');
                        }
                    },
                    error: function() {
                        $('#meet_body').html(
                            '<tr><td colspan="8" class="text-center">Search failed. Please try again.</td></tr>'
                        );
                    }
                });
            }
            </script>


            <div class="clearfix mt-3"></div>

            <div class="widget-box">
                <div class="widget-header">
                    <h4 class="widget-title lighter smaller">Scheduled Meetings</h4>
                    <?php if ($can['can_add'] === '1'): ?>
                    <div class="widget-toolbar" style="padding: 8px 10px">
                        <span class="input-icon">
                            <a href="javascript:void(0);" id="globalSettingsBtn"
                                onclick="openGlobalMeetingSettings(); return false;"
                                style="margin-right: 15px; color: #9b59b6; text-decoration: none; cursor: pointer;"
                                title="Default Meeting Settings">
                                <i class="ace-icon fa fa-cog bigger-110"></i> Settings
                            </a>
                            <a href="index.php?r=onlineclass/new_meeting">New Meeting <i
                                    class="ace-icon fa fa-arrow-right icon-on-right bigger-110"></i></a>
                        </span>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th style="width: 3%">#</th>
                                <th style="width: 20%">Meeting Info</th>
                                <th style="width: 12%">Timing Details</th>
                                <th style="width: 8%">Type</th>
                                <th style="width: 38%">Members & Permissions</th>
                                <th style="width: 8%">Date</th>
                                <th style="width: 11%">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="meet_body">
                            <?php if (!empty($meetings)): ?>
                            <?php foreach ($meetings as $index => $meeting): ?>
                            <?php
                                    date_default_timezone_set('Asia/Karachi');
                                    $start = strtotime($meeting['start_datetime']);
                                    $end = strtotime($meeting['end_datetime']);
                                    $start_format = date('Y-m-d h:i A', $start);
                                    $end_format = date('Y-m-d h:i A', $end);
                                    ?>
                            <tr>
                                <td style="text-align: center; vertical-align: middle;"><?= $index + 1 ?></td>
                                <td>
                                    <div style="margin-bottom: 8px;">
                                        <strong style="font-size: 14px; color: #2c3e50;">
                                            <i class="fa fa-video-camera text-primary"></i>
                                            <?= htmlspecialchars($meeting['title'] ?? 'Untitled Meeting') ?>
                                        </strong>
                                    </div>
                                    <div style="margin-bottom: 5px;">
                                        <span class="label label-info" style="font-size: 11px;">
                                            <i class="fa fa-key"></i> <?= $meeting['room_code'] ?>
                                        </span>
                                    </div>
                                    <div>
                                        <small style="color: #7f8c8d;">
                                            <i class="fa fa-user"></i> <strong>Host:</strong>
                                            <?= htmlspecialchars($meeting['host_name']) ?>
                                        </small>
                                    </div>
                                    <?php if (($meeting['auto_start'] ?? 0) == 1): ?>
                                    <div style="margin-top: 4px;">
                                        <span class="label label-success" style="font-size: 10px;">
                                            <i class="fa fa-play"></i> Auto Start
                                        </span>
                                    </div>
                                    <?php endif; ?>
                                </td>
                                <td style="text-align: center; vertical-align: middle;">
                                    <div class="countdown" data-start="<?= $start ?>" data-end="<?= $end ?>"
                                        style="margin-bottom: 8px; font-weight: bold;"></div>
                                    <div style="font-size: 11px; color: #34495e;">
                                        <div style="margin-bottom: 3px;">
                                            <i class="fa fa-clock-o text-success"></i> <?= $start_format ?>
                                        </div>
                                        <div>
                                            <i class="fa fa-clock-o text-danger"></i> <?= $end_format ?>
                                        </div>
                                    </div>
                                </td>
                                <td style="text-align: center; vertical-align: middle;">
                                    <?php
                                            $meetingType = $meeting['meeting_type'] ?? 'single';
                                            $typeLabels = [
                                                'single' => '<span class="label label-info">Single</span>',
                                                'daily' => '<span class="label label-success">Daily</span>',
                                                'weekly' => '<span class="label label-warning">Weekly</span>'
                                            ];
                                            echo $typeLabels[$meetingType] ?? '<span class="label label-default">Single</span>';
                                            ?>
                                </td>

                                <td>
                                    <?php if (!empty($meeting['members'])): ?>
                                    <ul style="margin: 5px 0; padding-left: 18px;">
                                        <?php foreach ($meeting['members'] as $member): ?>
                                        <li>
                                            <strong><?= $member['name'] ?></strong> (<?= $member['role_name'] ?>)<br>
                                            <small>
                                                Can Speak:
                                                <input type="checkbox" class="permission-checkbox"
                                                    data-id="<?= $meeting['id'] ?>" data-permission="can_speak"
                                                    <?= $member['can_speak'] ? 'checked' : '' ?>
                                                    data-member-id="<?= $member['id'] ?>" /> |
                                                Share Video:
                                                <input type="checkbox" class="permission-checkbox"
                                                    data-id="<?= $meeting['id'] ?>" data-permission="can_share_video"
                                                    <?= $member['can_share_video'] ? 'checked' : '' ?>
                                                    data-member-id="<?= $member['id'] ?>" /> |
                                                Share Screen:
                                                <input type="checkbox" class="permission-checkbox"
                                                    data-id="<?= $meeting['id'] ?>" data-permission="can_share_screen"
                                                    <?= $member['can_share_screen'] ? 'checked' : '' ?>
                                                    data-member-id="<?= $member['id'] ?>" />|
                                                Is Allowed:
                                                <input type="checkbox" class="permission-checkbox"
                                                    data-id="<?= $meeting['id'] ?>" data-permission="is_allowed"
                                                    <?= $member['is_allowed'] ? 'checked' : '' ?>
                                                    data-member-id="<?= $member['id'] ?>" />
                                            </small>
                                        </li>
                                        <?php endforeach; ?>
                                    </ul>
                                    <?php else: ?>
                                    <span class="text-muted">No members</span>
                                    <?php endif; ?>
                                </td>
                                <td style="text-align: center; vertical-align: middle;">
                                    <small
                                        style="color: #7f8c8d;"><?= date('M d, Y', strtotime($meeting['start_datetime'])) ?></small>
                                </td>
                                <td style="text-align: center; vertical-align: middle;">
                                    <div
                                        style="display: flex; gap: 12px; justify-content: center; align-items: center; flex-wrap: wrap;">


                                        <!-- Edit Meeting -->
                                        <a href="javascript:void(0);" title="Edit Meeting"
                                            onclick="submitPostRequest('<?= $meeting['id'] ?>')"
                                            style="color: #3498db; font-size: 18px; transition: all 0.3s ease; text-decoration: none;"
                                            onmouseover="this.style.color='#2980b9'; this.style.transform='scale(1.2)'"
                                            onmouseout="this.style.color='#3498db'; this.style.transform='scale(1)'">
                                            <i class="fa fa-pencil-square-o"></i>
                                        </a>

                                        <!-- Join Meeting (only during meeting time) -->
                                        <?php
                                                $currentTime = time();
                                                $canJoin = ($currentTime >= $start && $currentTime <= $end);
                                                ?>
                                        <?php if (!$canJoin): ?>
                                        <a href="javascript:void(0);" title="Join Meeting (Live Now)"
                                            onclick="submitJoinRequest('<?= $meeting['id'] ?>')"
                                            style="color: #27ae60; font-size: 18px; transition: all 0.3s ease; text-decoration: none; position: relative;"
                                            onmouseover="this.style.color='#229954'; this.style.transform='scale(1.2)'"
                                            onmouseout="this.style.color='#27ae60'; this.style.transform='scale(1)'">
                                            <i class="fa fa-video-camera"></i>
                                            <span
                                                style="position: absolute; top: -4px; right: -4px; background: #27ae60; border-radius: 50%; width: 8px; height: 8px; animation: pulse-dot 2s infinite;"></span>
                                        </a>
                                        <?php else: ?>
                                        <span title="Meeting not started yet"
                                            style="color: #bdc3c7; font-size: 18px; cursor: not-allowed; opacity: 0.5;">
                                            <i class="fa fa-video-camera"></i>
                                        </span>
                                        <?php endif; ?>

                                        <!-- Recordings -->
                                        <?php if ($meeting['recordings_count'] > 0): ?>
                                        <a href="index.php?r=onlineclass/recordings&meeting_id=<?= $meeting['id'] ?>"
                                            title="View <?= $meeting['recordings_count'] ?> Recording(s)"
                                            style="color: #e67e22; font-size: 18px; transition: all 0.3s ease; text-decoration: none; position: relative;"
                                            onmouseover="this.style.color='#d35400'; this.style.transform='scale(1.2)'"
                                            onmouseout="this.style.color='#e67e22'; this.style.transform='scale(1)'">
                                            <i class="fa fa-film"></i>
                                            <span
                                                style="position: absolute; top: -8px; right: -8px; background: #e74c3c; color: #fff; border-radius: 50%; width: 16px; height: 16px; font-size: 9px; display: flex; align-items: center; justify-content: center; font-weight: bold;">
                                                <?= $meeting['recordings_count'] ?>
                                            </span>
                                        </a>
                                        <?php endif; ?>

                                        <!-- Meeting Management Dropdown -->
                                        <div class="dropdown" style="display: inline-block;">
                                            <a href="javascript:void(0);" data-toggle="dropdown" title="More Options"
                                                style="color: #95a5a6; font-size: 18px; transition: all 0.3s ease; text-decoration: none; cursor: pointer;"
                                                onmouseover="this.style.color='#7f8c8d'; this.style.transform='scale(1.2)'"
                                                onmouseout="this.style.color='#95a5a6'; this.style.transform='scale(1)'">
                                                <i class="fa fa-ellipsis-v"></i>
                                            </a>
                                            <ul class="dropdown-menu dropdown-menu-right" style="right: 0; left: auto;">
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
                                                        <i class="fa fa-info-circle text-info"></i> Cancellation Reason
                                                    </a>
                                                </li>
                                                <?php endif; ?>
                                            </ul>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center">
                                    <div style="padding: 40px; text-align: center;">
                                        <i class="fa fa-calendar-times-o"
                                            style="font-size: 48px; color: #bdc3c7; margin-bottom: 15px;"></i>
                                        <h4 style="color: #7f8c8d;">No meetings found</h4>
                                        <p style="color: #95a5a6;">There are no scheduled meetings at the moment.</p>
                                    </div>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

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

// Store previous values to prevent unnecessary updates
const countdownCache = new Map();

function updateCountdown() {
    const countdowns = document.querySelectorAll('.countdown');
    const now = Math.floor(Date.now() / 1000);

    countdowns.forEach((el, index) => {
        const start = parseInt(el.dataset.start);
        const end = parseInt(el.dataset.end);
        const cacheKey = `countdown-${index}`;

        let diff = 0;
        let label = '';
        let currentColor = '';
        let status = '';

        if (now < start) {
            diff = start - now;
            label = 'Starts in ';
            currentColor = '#f39c12';
            status = 'upcoming';
        } else if (now >= start && now <= end) {
            diff = end - now;
            label = 'Ends in ';
            currentColor = '#3498db';
            status = 'ongoing';
        } else {
            status = 'ended';
            const cachedData = countdownCache.get(cacheKey);
            if (!cachedData || cachedData.status !== 'ended') {
                el.textContent = 'Meeting Ended';
                el.style.color = '#95a5a6';
                el.style.fontWeight = 'normal';
                countdownCache.set(cacheKey, {
                    status: 'ended'
                });
            }
            return;
        }

        const days = Math.floor(diff / 86400);
        diff %= 86400;
        const hours = Math.floor(diff / 3600);
        diff %= 3600;
        const minutes = Math.floor(diff / 60);
        const seconds = diff % 60;

        // Build time string with better formatting
        let timeStr = '';
        if (days > 0) {
            timeStr = `${days}d ${hours}h ${minutes}m`;
        } else if (hours > 0) {
            timeStr = `${hours}h ${minutes}m ${seconds}s`;
        } else if (minutes > 0) {
            timeStr = `${minutes}m ${seconds}s`;
        } else {
            timeStr = `${seconds}s`;
        }

        const newText = label + timeStr;

        // Get cached data
        const cachedData = countdownCache.get(cacheKey);

        // Only update DOM if text actually changed
        if (!cachedData || cachedData.text !== newText) {
            // Use textContent instead of innerHTML for better performance
            el.textContent = newText;
            el.style.color = currentColor;
            el.style.fontWeight = 'bold';
            el.style.transition = 'none'; // Disable transitions to prevent blinking

            countdownCache.set(cacheKey, {
                text: newText,
                color: currentColor,
                status: status
            });
        }
    });
}

setInterval(updateCountdown, 1000);
updateCountdown();
</script>

<style>
/* Prevent countdown timer blinking */
.countdown {
    display: inline-block;
    min-width: 120px;
    text-align: center;
    font-variant-numeric: tabular-nums;
    letter-spacing: 0.5px;
    will-change: contents;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
}

/* Disable any transitions on countdown elements */
.countdown,
.countdown * {
    transition: none !important;
    animation: none !important;
}

/* Ensure consistent rendering */
td .countdown {
    backface-visibility: hidden;
    transform: translateZ(0);
}
</style>

<script>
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

<!-- Meeting Settings Modal -->
<div class="modal fade" id="meetingSettingsModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" style="width: 95%; max-width: 1200px;">
        <div class="modal-content">
            <div class="modal-header"
                style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 12px 20px;">
                <button type="button" class="close" data-dismiss="modal" style="color: white;">&times;</button>
                <h4 class="modal-title" style="margin: 0;">
                    <i class="fa fa-cog"></i> Meeting Settings
                </h4>
            </div>
            <div class="modal-body" style="padding: 15px 20px;">
                <!-- Global Settings Info Banner -->
                <div id="globalSettingsBanner"
                    style="display: none; margin-bottom: 15px; padding: 12px 15px; background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%); border-left: 4px solid #4caf50; border-radius: 5px;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <i class="fa fa-globe" style="font-size: 24px; color: #2e7d32;"></i>
                        <div>
                            <strong style="color: #1b5e20; font-size: 14px;">Global Default Settings</strong>
                            <p style="margin: 3px 0 0 0; font-size: 12px; color: #388e3c;">These settings will
                                automatically apply to all new meetings you create. Existing meetings remain unchanged.
                            </p>
                        </div>
                    </div>
                </div>

                <form id="meetingSettingsForm">
                    <input type="hidden" id="settings_meeting_id" name="meeting_id">
                    <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>">

                    <div class="row">
                        <!-- Left Column -->
                        <div class="col-md-6">
                            <!-- Meeting Platform -->
                            <div class="settings-section-compact">
                                <h5 class="settings-title-compact">
                                    <i class="fa fa-video-camera text-primary"></i> Meeting Platform
                                </h5>
                                <label class="radio-inline" style="margin-right: 15px;">
                                    <input type="radio" name="meeting_platform" value="system" checked>
                                    <i class="fa fa-desktop"></i> System
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="meeting_platform" value="zoom">
                                    <i class="fa fa-external-link"></i> Zoom
                                </label>
                                <div id="zoomSettingsSection"
                                    style="display:none; margin-top: 8px; padding: 10px; background: #f8f9fa; border-radius: 3px;">
                                    <input type="text" class="form-control input-sm" name="zoom_meeting_id"
                                        placeholder="Zoom Meeting ID" style="margin-bottom: 5px;">
                                    <input type="url" class="form-control input-sm" name="zoom_meeting_link"
                                        placeholder="Zoom Link" style="margin-bottom: 5px;">
                                    <input type="text" class="form-control input-sm" name="zoom_passcode"
                                        placeholder="Passcode (Optional)">
                                </div>
                            </div>

                            <!-- Recording Settings -->
                            <div class="settings-section-compact">
                                <h5 class="settings-title-compact">
                                    <i class="fa fa-circle text-danger"></i> Recording
                                </h5>
                                <div class="checkbox-compact">
                                    <label><input type="checkbox" name="auto_record" value="1"> Auto-Record on
                                        Start</label>
                                </div>
                                <select class="form-control input-sm" name="recording_mode" style="margin-top: 5px;">
                                    <option value="manual">Manual</option>
                                    <option value="auto">Automatic</option>
                                    <option value="disabled">Disabled</option>
                                </select>
                            </div>

                            <!-- Participant Settings -->
                            <div class="settings-section-compact">
                                <h5 class="settings-title-compact">
                                    <i class="fa fa-users text-success"></i> Participants
                                </h5>
                                <div class="checkbox-compact">
                                    <label><input type="checkbox" name="waiting_room" value="1"> Waiting Room</label>
                                </div>
                                <div class="checkbox-compact">
                                    <label><input type="checkbox" name="mute_on_entry" value="1"> Mute on Entry</label>
                                </div>
                                <div class="checkbox-compact">
                                    <label><input type="checkbox" name="disable_video_on_entry" value="1"> Video Off on
                                        Entry</label>
                                </div>
                            </div>

                            <!-- Sharing Settings -->
                            <div class="settings-section-compact">
                                <h5 class="settings-title-compact">
                                    <i class="fa fa-share-alt text-warning"></i> Screen Sharing
                                </h5>
                                <div class="checkbox-compact">
                                    <label><input type="checkbox" name="allow_screen_share" value="1" checked> Allow
                                        Screen Share</label>
                                </div>
                                <select class="form-control input-sm" name="screen_share_permission"
                                    style="margin-top: 5px;">
                                    <option value="all">All Participants</option>
                                    <option value="host_only">Host Only</option>
                                    <option value="host_and_teachers">Host & Teachers</option>
                                </select>
                            </div>
                        </div>

                        <!-- Right Column -->
                        <div class="col-md-6">
                            <!-- Security Settings -->
                            <div class="settings-section-compact">
                                <h5 class="settings-title-compact">
                                    <i class="fa fa-lock text-info"></i> Security
                                </h5>
                                <div class="checkbox-compact">
                                    <label><input type="checkbox" name="require_password" value="1"> Require
                                        Password</label>
                                </div>
                                <div id="meetingPasswordField" style="display:none; margin-top: 5px;">
                                    <input type="text" class="form-control input-sm" name="meeting_password"
                                        placeholder="Enter password">
                                </div>
                                <div class="checkbox-compact" style="margin-top: 5px;">
                                    <label><input type="checkbox" name="enable_chat" value="1" checked> Enable
                                        Chat</label>
                                </div>
                            </div>

                            <!-- Additional Settings -->
                            <div class="settings-section-compact">
                                <h5 class="settings-title-compact">
                                    <i class="fa fa-sliders text-secondary"></i> Advanced
                                </h5>
                                <div class="checkbox-compact">
                                    <label><input type="checkbox" name="enable_breakout_rooms" value="1"> Breakout
                                        Rooms</label>
                                </div>
                                <div class="checkbox-compact">
                                    <label><input type="checkbox" name="enable_polls" value="1"> Polls</label>
                                </div>
                                <div style="margin-top: 8px;">
                                    <label style="font-size: 12px; margin-bottom: 3px;">Max Participants</label>
                                    <input type="number" class="form-control input-sm" name="max_participants"
                                        value="100" min="2" max="1000">
                                </div>
                            </div>

                            <!-- Quick Info Box -->
                            <div
                                style="margin-top: 15px; padding: 12px; background: #e8f4f8; border-left: 3px solid #3498db; border-radius: 3px;">
                                <strong style="font-size: 13px; color: #2c3e50;"><i class="fa fa-info-circle"></i> Quick
                                    Tips</strong>
                                <ul style="font-size: 11px; margin: 8px 0 0 0; padding-left: 18px; color: #555;">
                                    <li>Waiting Room adds security</li>
                                    <li>Auto-record captures entire meeting</li>
                                    <li>Mute on entry reduces noise</li>
                                    <li>Password protects your meeting</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer" style="background: #f8f9fa; padding: 10px 20px;">
                <div id="saveScope" style="flex: 1; text-align: left; font-size: 12px; color: #5f6368;">
                    <!-- Will show: "Saving globally" or "Saving for this meeting" -->
                </div>
                <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">
                    <i class="fa fa-times"></i> Cancel
                </button>
                <button type="button" class="btn btn-primary btn-sm" onclick="saveMeetingSettings()">
                    <i class="fa fa-save"></i> <span id="saveButtonText">Save Settings</span>
                </button>
            </div>
        </div>
    </div>
</div>

<style>
/* Modal fallback styles for when Bootstrap JS is not available */
.modal.in,
.modal[style*="display: block"] {
    display: block !important;
}

.modal-backdrop {
    position: fixed;
    top: 0;
    right: 0;
    bottom: 0;
    left: 0;
    z-index: 1040;
    background-color: #000;
}

.modal-backdrop.fade {
    opacity: 0;
}

.modal-backdrop.in {
    opacity: 0.5;
}

body.modal-open {
    overflow: hidden;
}

/* Compact Settings Modal Styles */
.settings-section-compact {
    margin-bottom: 15px;
    padding-bottom: 12px;
    border-bottom: 1px solid #e9ecef;
}

.settings-section-compact:last-child {
    border-bottom: none;
}

.settings-title-compact {
    font-size: 14px;
    font-weight: 600;
    color: #2c3e50;
    margin: 0 0 8px 0;
    padding-bottom: 5px;
    border-bottom: 2px solid #e9ecef;
}

.checkbox-compact {
    margin: 5px 0;
}

.checkbox-compact label {
    font-size: 13px;
    font-weight: normal;
    margin-bottom: 0;
    cursor: pointer;
}

.checkbox-compact input[type="checkbox"] {
    margin-right: 5px;
}

#meetingSettingsModal .form-control.input-sm {
    height: 30px;
    font-size: 13px;
    padding: 5px 10px;
}

#meetingSettingsModal .radio-inline {
    font-size: 13px;
    font-weight: 500;
    margin-right: 10px;
}

#meetingSettingsModal .row {
    margin-left: -10px;
    margin-right: -10px;
}

#meetingSettingsModal .col-md-6 {
    padding-left: 10px;
    padding-right: 10px;
}

/* Modal footer styling */
#meetingSettingsModal .modal-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

#saveScope {
    font-weight: 500;
}

#saveScope i {
    margin-right: 5px;
    color: #3498db;
}

/* Global settings banner animation */
#globalSettingsBanner {
    animation: slideInDown 0.4s ease;
}

@keyframes slideInDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Responsive adjustments */
@media (max-width: 768px) {
    #meetingSettingsModal .modal-dialog {
        width: 95% !important;
        margin: 10px auto;
    }

    #meetingSettingsModal .col-md-6 {
        width: 100%;
    }

    #saveScope {
        display: none;
        /* Hide scope text on mobile */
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
                        historyHtml += '<small class="text-muted">' + log.created_at + '</small>';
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
            status = '<span class="label label-info">Starts in: ' +
                String(hours).padStart(2, '0') + ':' +
                String(minutes).padStart(2, '0') + ':' +
                String(seconds).padStart(2, '0') + '</span>';
        } else if (now >= start && now < end) {
            var diff = end - now;
            var hours = Math.floor(diff / 3600);
            var minutes = Math.floor((diff % 3600) / 60);
            var seconds = diff % 60;
            status = '<span class="label label-success">Ends in: ' +
                String(hours).padStart(2, '0') + ':' +
                String(minutes).padStart(2, '0') + ':' +
                String(seconds).padStart(2, '0') + '</span>';
        } else {
            status = '<span class="label label-default">Meeting Ended</span>';
        }

        $this.html(status);
    });
}, 1000);

// Helper function to show modal (Bootstrap 3/4 compatible)
function showModal(modalId) {
    var $modal = $('#' + modalId);

    // Try Bootstrap modal method
    if (typeof $modal.modal === 'function') {
        $modal.modal('show');
    } else if (typeof $.fn.modal === 'function') {
        $.fn.modal.call($modal, 'show');
    } else {
        // Fallback: Manual modal display
        $modal.addClass('in').css('display', 'block');
        $('body').addClass('modal-open');
        // Add backdrop
        if ($('.modal-backdrop').length === 0) {
            $('<div class="modal-backdrop fade in"></div>').appendTo('body');
        }
    }
}

// Helper function to hide modal
function hideModal(modalId) {
    var $modal = $('#' + modalId);

    if (typeof $modal.modal === 'function') {
        $modal.modal('hide');
    } else if (typeof $.fn.modal === 'function') {
        $.fn.modal.call($modal, 'hide');
    } else {
        // Fallback: Manual modal hide
        $modal.removeClass('in').css('display', 'none');
        $('body').removeClass('modal-open');
        $('.modal-backdrop').remove();
    }
}

// Meeting Settings Functions
function openGlobalMeetingSettings() {
    console.log('openGlobalMeetingSettings called');

    // Open settings modal without a specific meeting ID (for global default settings)
    $('#settings_meeting_id').val('global');

    // Reset form
    try {
        $('#meetingSettingsForm')[0].reset();
    } catch (e) {
        console.log('Form reset error:', e);
    }

    // Set default values
    $('input[name="meeting_platform"][value="system"]').prop('checked', true);
    $('input[name="allow_screen_share"]').prop('checked', true);
    $('input[name="enable_chat"]').prop('checked', true);
    $('input[name="max_participants"]').val(100);
    $('#zoomSettingsSection').hide();
    $('#meetingPasswordField').hide();

    // Update modal title
    $('#meetingSettingsModal .modal-title').html(
        '<i class="fa fa-cog"></i> Global Default Settings <span class="label label-success" style="font-size: 11px; margin-left: 10px;">Apply to All New Meetings</span>'
    );

    // Update footer text
    $('#saveScope').html('<i class="fa fa-globe"></i> These settings will apply to all new meetings by default');
    $('#saveButtonText').text('Save Global Defaults');

    // Show global settings banner
    $('#globalSettingsBanner').slideDown();

    // Load existing global settings
    $.ajax({
        url: 'index.php?r=onlineclass/getglobalsettings',
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        success: function(response) {
            if (response.success && response.settings) {
                console.log('Loaded global settings:', response.settings);
                populateSettingsForm(response.settings);
            } else {
                console.log('No global settings found, using defaults');
            }
        },
        error: function() {
            console.log('Error loading global settings, using defaults');
        }
    });

    // Show modal
    console.log('Showing modal...');
    showModal('meetingSettingsModal');
}

function openMeetingSettings(meetingId) {
    console.log('openMeetingSettings called for meeting:', meetingId);
    $('#settings_meeting_id').val(meetingId);

    // Reset modal title
    $('#meetingSettingsModal .modal-title').html('<i class="fa fa-cog"></i> Meeting Settings');

    // Update footer text
    $('#saveScope').html('<i class="fa fa-calendar"></i> These settings will apply only to this specific meeting');
    $('#saveButtonText').text('Save Settings');

    // Hide global settings banner
    $('#globalSettingsBanner').hide();

    showModal('meetingSettingsModal');

    // Load existing settings
    $.ajax({
        url: 'index.php?r=onlineclass/getsettings',
        method: 'GET',
        data: {
            meeting_id: meetingId
        },
        beforeSend: function() {
            $('#meetingSettingsForm').find('input, select').prop('disabled', true);
        },
        success: function(response) {
            $('#meetingSettingsForm').find('input, select').prop('disabled', false);

            if (response.success && response.settings) {
                populateSettingsForm(response.settings);
            } else {
                // Use default values (already set in HTML)
                console.log('No existing settings found, using defaults');
            }
        },
        error: function() {
            $('#meetingSettingsForm').find('input, select').prop('disabled', false);
            console.error('Error loading settings');
        }
    });
}

function populateSettingsForm(settings) {
    // Meeting Platform
    $('input[name="meeting_platform"][value="' + (settings.meeting_platform || 'system') + '"]').prop('checked', true);
    if (settings.meeting_platform === 'zoom') {
        $('#zoomSettingsSection').show();
    }
    $('input[name="zoom_meeting_id"]').val(settings.zoom_meeting_id || '');
    $('input[name="zoom_meeting_link"]').val(settings.zoom_meeting_link || '');
    $('input[name="zoom_passcode"]').val(settings.zoom_passcode || '');

    // Recording Settings
    $('input[name="auto_record"]').prop('checked', settings.auto_record == 1);
    $('select[name="recording_mode"]').val(settings.recording_mode || 'manual');

    // Participant Settings
    $('input[name="waiting_room"]').prop('checked', settings.waiting_room == 1);
    $('input[name="mute_on_entry"]').prop('checked', settings.mute_on_entry == 1);
    $('input[name="disable_video_on_entry"]').prop('checked', settings.disable_video_on_entry == 1);

    // Sharing Settings
    $('input[name="allow_screen_share"]').prop('checked', settings.allow_screen_share == 1);
    $('select[name="screen_share_permission"]').val(settings.screen_share_permission || 'all');

    // Security Settings
    $('input[name="require_password"]').prop('checked', settings.require_password == 1);
    if (settings.require_password == 1) {
        $('#meetingPasswordField').show();
    }
    $('input[name="meeting_password"]').val(settings.meeting_password || '');
    $('input[name="enable_chat"]').prop('checked', settings.enable_chat == 1);

    // Additional Settings
    $('input[name="enable_breakout_rooms"]').prop('checked', settings.enable_breakout_rooms == 1);
    $('input[name="enable_polls"]').prop('checked', settings.enable_polls == 1);
    $('input[name="max_participants"]').val(settings.max_participants || 100);
}

function saveMeetingSettings() {
    var meetingId = $('#settings_meeting_id').val();

    if (!meetingId || meetingId.trim() === '') {
        alert('Error: No meeting or global settings context.');
        return;
    }

    var formData = $('#meetingSettingsForm').serialize();

    // Determine if saving globally or for specific meeting
    var isGlobal = (meetingId === 'global');
    var url = isGlobal ? 'index.php?r=onlineclass/saveglobalsettings' : 'index.php?r=onlineclass/updatesettings';
    var successMessage = isGlobal ?
        'Global default settings saved! These will apply to all new meetings.' :
        'Meeting settings saved successfully!';

    $.ajax({
        url: url,
        method: 'POST',
        data: formData,
        beforeSend: function() {
            $('#meetingSettingsModal .btn-primary').prop('disabled', true).html(
                '<i class="fa fa-spinner fa-spin"></i> Saving...');
        },
        success: function(response) {
            if (response.success) {
                // Show success message with SweetAlert if available, otherwise use alert
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Settings Saved!',
                        text: successMessage,
                        timer: 3000,
                        showConfirmButton: true
                    }).then(() => {
                        hideModal('meetingSettingsModal');
                        if (!isGlobal) {
                            location.reload();
                        }
                    });
                } else {

                    hideModal('meetingSettingsModal');
                    // if (!isGlobal) {
                    //     location.reload();
                    // }
                }
            } else {
                alert('Error: ' + response.message);
            }
        },
        error: function() {
            alert('Error saving settings. Please try again.');
        },
        complete: function() {
            $('#meetingSettingsModal .btn-primary').prop('disabled', false).html(
                '<i class="fa fa-save"></i> Save Settings');
        }
    });
}

// Make functions globally accessible
window.showModal = showModal;
window.hideModal = hideModal;
window.openGlobalMeetingSettings = openGlobalMeetingSettings;
window.openMeetingSettings = openMeetingSettings;
window.saveMeetingSettings = saveMeetingSettings;
window.populateSettingsForm = populateSettingsForm;

// Event handlers for settings modal
$(document).ready(function() {
    console.log('Document ready - initializing meeting settings handlers');

    // Backup click handler for global settings button
    $('#globalSettingsBtn').on('click', function(e) {
        e.preventDefault();
        console.log('Button clicked via jQuery handler');
        openGlobalMeetingSettings();
        return false;
    });

    // Handle close buttons for all modals
    $(document).on('click', '[data-dismiss="modal"]', function() {
        var modalId = $(this).closest('.modal').attr('id');
        if (modalId) {
            hideModal(modalId);
        }
    });

    // Handle backdrop click to close modal
    $(document).on('click', '.modal', function(e) {
        if ($(e.target).hasClass('modal')) {
            var modalId = $(this).attr('id');
            if (modalId) {
                hideModal(modalId);
            }
        }
    });

    // Handle ESC key to close modal
    $(document).on('keydown', function(e) {
        if (e.keyCode === 27) { // ESC key
            $('.modal.in, .modal[style*="display: block"]').each(function() {
                var modalId = $(this).attr('id');
                if (modalId) {
                    hideModal(modalId);
                }
            });
        }
    });

    // Toggle Zoom settings section
    $('input[name="meeting_platform"]').change(function() {
        if ($(this).val() === 'zoom') {
            $('#zoomSettingsSection').slideDown();
        } else {
            $('#zoomSettingsSection').slideUp();
        }
    });

    // Toggle meeting password field
    $('input[name="require_password"]').change(function() {
        if ($(this).is(':checked')) {
            $('#meetingPasswordField').slideDown();
        } else {
            $('#meetingPasswordField').slideUp();
        }
    });

    // Test if modal exists
    console.log('Modal element exists:', $('#meetingSettingsModal').length > 0);
    console.log('Settings button exists:', $('#globalSettingsBtn').length > 0);
    console.log('Functions accessible:', typeof window.openGlobalMeetingSettings);
    console.log('Bootstrap modal available:', typeof $.fn.modal);
});
</script>