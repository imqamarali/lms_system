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

                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Meeting</th>
                                <th>Host</th>
                                <th>Meeting Code</th>
                                <th style="text-align:center; width: 15%">Timing Details</th>
                                <th>Type</th>
                                <th>Auto Start</th>
                                <th>Members</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Recordings</th>
                                <th>Actions</th>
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
                                        <td><?= $index + 1 ?></td>
                                        <td><?= $meeting['title'] ?? '' ?></td>
                                        <td><?= $meeting['host_name'] ?></td>
                                        <td><?= $meeting['room_code'] ?></td>
                                        <td style="text-align: center">
                                            <span class="countdown" data-start="<?= $start ?>" data-end="<?= $end ?>"></span>
                                            <ul style="margin: 5px 0; padding-left: 18px;">
                                                <li style="font-weight: bolder"><span><?= $start_format ?></span></li>
                                                <li style="font-weight: bolder"><span><?= $end_format ?></span></li>
                                            </ul>
                                        </td>
                                        <td style="text-align: center">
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
                                        <td style="text-align: center">
                                            <?php if (($meeting['auto_start'] ?? 0) == 1): ?>
                                                <span class="label label-success"><i class="fa fa-play"></i> Auto</span>
                                            <?php else: ?>
                                                <span class="label label-default"><i class="fa fa-hand-paper-o"></i> Manual</span>
                                            <?php endif; ?>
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
                                        <td><?= date('Y-m-d h:i A', strtotime($meeting['start_datetime'])) ?></td>
                                        <td>
                                            <?php
                                            $status = $meeting['status'] ?? 'scheduled';
                                            $statusLabels = [
                                                'scheduled' => '<span class="label label-info">Scheduled</span>',
                                                'ongoing' => '<span class="label label-success">Ongoing</span>',
                                                'ended' => '<span class="label label-default">Ended</span>',
                                                'canceled' => '<span class="label label-danger">Cancelled</span>'
                                            ];
                                            echo $statusLabels[$status] ?? '<span class="label label-default">Unknown</span>';
                                            ?>
                                        </td>
                                        <td style="text-align: center">
                                            <?php if ($meeting['recordings_count'] > 0): ?>
                                                <a href="index.php?r=onlineclass/recordings&meeting_id=<?= $meeting['id'] ?>"
                                                    class="btn btn-sm btn-info" title="View Recordings">
                                                    <i class="fa fa-film"></i> <?= $meeting['recordings_count'] ?>
                                                    Recording<?= $meeting['recordings_count'] > 1 ? 's' : '' ?>
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted"><i class="fa fa-film"></i> No recordings</span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="text-align: center">
                                            <div class="btn-group" role="group">
                                                <!-- Edit Meeting -->
                                                <a href="javascript:void(0);" class="btn btn-xs btn-primary"
                                                    title="Edit Meeting" onclick="submitPostRequest('<?= $meeting['id'] ?>')">
                                                    <i class="fa fa-pencil"></i>
                                                </a>

                                                <!-- Join Meeting -->
                                                <a href="javascript:void(0);" class="btn btn-xs btn-success"
                                                    title="Join Meeting" onclick="submitJoinRequest('<?= $meeting['id'] ?>')">
                                                    <i class="fa fa-video-camera"></i>
                                                </a>

                                                <!-- Meeting Management Dropdown -->
                                                <div class="btn-group" role="group">
                                                    <button type="button" class="btn btn-xs btn-default dropdown-toggle"
                                                        data-toggle="dropdown">
                                                        <i class="fa fa-cog"></i> <span class="caret"></span>
                                                    </button>
                                                    <ul class="dropdown-menu">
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
                                    <td colspan="10" class="text-center"><?php include('nothingfound.php') ?></td>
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
</script>