<?php

use yii\helpers\Html;
use yii\helpers\Url;

$baseURL = Yii::$app->request->hostInfo."/admin";

$this->registerCssFile('https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/css/bootstrap.min.css');
$this->registerJsFile('https://code.jquery.com/jquery-3.6.0.min.js');
$this->registerJsFile('https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/js/bootstrap.min.js');
?>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li><i class="ace-icon fa fa-home home-icon"></i> <a href="<?= Url::to(['site/index']) ?>">Home</a></li>
                <li><a href="<?= Url::to(['onlineclass/index']) ?>">Online Classes</a></li>
                <li class="active">Recordings</li>
            </ul>
        </div>

        <div class="page-content">
            <!-- Browser Compatibility Notice -->
            <div class="alert alert-warning" id="browserNotice" style="display:none;">
                <i class="fa fa-exclamation-triangle"></i>
                <strong>Browser Compatibility Notice:</strong>
                <span id="browserMessage"></span>
            </div>

            <!-- Compact Meeting Header -->
            <div class="meeting-header">
                <div class="meeting-header-content">
                    <div class="meeting-title">
                        <i class="fa fa-video-camera"></i>
                        <span><?= Html::encode($meeting['title']) ?></span>
                    </div>
                    <div class="meeting-info">
                        <div class="info-item">
                            <i class="fa fa-user"></i>
                            <span class="info-label">Host:</span>
                            <span class="info-value"><?= Html::encode($meeting['host_name']) ?></span>
                        </div>
                        <div class="info-item">
                            <i class="fa fa-key"></i>
                            <span class="info-label">Room:</span>
                            <span class="info-value"><?= Html::encode($meeting['room_code']) ?></span>
                        </div>
                        <div class="info-item">
                            <i class="fa fa-calendar"></i>
                            <span class="info-label">Date:</span>
                            <span
                                class="info-value"><?= date('M d, Y h:i A', strtotime($meeting['start_datetime'])) ?></span>
                        </div>
                        <div class="info-item">
                            <i class="fa fa-files-o"></i>
                            <span class="info-label">Recordings:</span>
                            <span class="info-value"><?= count($recordings) ?></span>
                        </div>
                    </div>
                    <div class="meeting-actions">
                        <a href="<?= Url::to(['onlineclass/index']) ?>" class="btn btn-sm btn-default">
                            <i class="fa fa-arrow-left"></i> Back
                        </a>
                        <?php if ($isAdmin): ?>
                            <button class="btn btn-sm btn-danger" onclick="showDeleteAllDialog()"
                                title="Delete All Recordings">
                                <i class="fa fa-trash"></i> Delete All
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Debug Info (Remove in production) -->
            <?php if (YII_DEBUG && false): ?>
                <div class="alert alert-warning">
                    <strong>Debug Info:</strong><br>
                    Meeting ID: <?= $meeting['id'] ?><br>
                    Recordings Count: <?= count($recordings) ?><br>
                    Base URL: <?= $baseURL ?><br>
                    <?php if (!empty($recordings)): ?>
                        First Recording Path: <?= $recordings[0]['file_path'] ?? 'N/A' ?><br>
                        First Recording Full URL: <?= $baseURL . $recordings[0]['file_path'] ?? 'N/A' ?><br>
                        <button class="btn btn-sm btn-info" onclick="testFirstRecording()">Test First Recording</button>
                        <button class="btn btn-sm btn-success" onclick="testComments()">Test Comments</button>
                        <button class="btn btn-sm btn-warning" onclick="testVideoPlayback()">Test Video Playback</button>
                        <button class="btn btn-sm btn-primary" onclick="showVideoDebugInfo()">Show Debug Info</button>
                        <button class="btn btn-sm btn-danger" onclick="testAggressiveLoading()">Test Aggressive Loading</button>
                        <button class="btn btn-sm btn-warning" onclick="testWebMRecording()">Test WebM Recording</button>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php if (empty($recordings)): ?>
                <div class="alert alert-info">
                    <i class="fa fa-info-circle"></i> No recordings found for this meeting.
                    <br><small>Meeting ID: <?= $meeting['id'] ?></small>
                </div>
            <?php else: ?>
                <!-- Split Layout: Left Sidebar + Right Video Area -->
                <div class="row recordings-layout">
                    <!-- Left Sidebar - Recordings Tree -->
                    <div class="col-md-4">
                        <div class="widget-box">
                            <div class="widget-header">
                                <h4 class="widget-title">
                                    <i class="fa fa-folder"></i> Recordings Library
                                </h4>
                            </div>
                            <div class="widget-body">
                                <div class="widget-main">
                                    <div class="recordings-tree">
                                        <?php
                                        // Group recordings by date
                                        $recordingsByDate = [];
                                        foreach ($recordings as $index => $recording) {
                                            $date = date('Y-m-d', strtotime($recording['recorded_at']));
                                            $recordingsByDate[$date][] = $recording;
                                        }

                                        // Sort dates in descending order
                                        krsort($recordingsByDate);
                                        ?>

                                        <?php foreach ($recordingsByDate as $date => $dayRecordings): ?>
                                            <?php
                                            $formattedDate = date('M d, Y', strtotime($date));
                                            $folderId = 'folder_' . str_replace('-', '_', $date);
                                            ?>
                                            <div class="folder-item">
                                                <div class="folder-header">
                                                    <div class="folder-main" onclick="toggleFolder('<?= $folderId ?>')">
                                                        <i class="fa fa-folder folder-icon"></i>
                                                        <i class="fa fa-chevron-right folder-arrow"></i>
                                                        <span class="folder-name"><?= $formattedDate ?></span>
                                                        <span class="folder-count">(<?= count($dayRecordings) ?>)</span>
                                                    </div>
                                                    <?php if ($isAdmin): ?>
                                                        <div class="folder-actions">
                                                            <button class="btn btn-xs btn-danger"
                                                                onclick="showDeleteDateDialog('<?= $date ?>', '<?= $formattedDate ?>', <?= count($dayRecordings) ?>)"
                                                                title="Delete all recordings for this date">
                                                                <i class="fa fa-trash"></i>
                                                            </button>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="folder-content" id="<?= $folderId ?>" style="display: none;">
                                                    <?php foreach ($dayRecordings as $recording): ?>
                                                        <?php
                                                        $fileSize = $recording['file_size'] ? round($recording['file_size'] / 1024 / 1024, 2) . ' MB' : 'Unknown';
                                                        $recordedTime = date('h:i A', strtotime($recording['recorded_at']));
                                                        $fileExtension = strtoupper(pathinfo($recording['file_name'], PATHINFO_EXTENSION));

                                                        // Get file icon based on extension
                                                        $fileIcon = 'fa-file-video-o';
                                                        if ($fileExtension === 'MP4') {
                                                            $fileIcon = 'fa-file-video-o';
                                                        } elseif ($fileExtension === 'WEBM') {
                                                            $fileIcon = 'fa-file-movie-o';
                                                        }
                                                        ?>
                                                        <div class="file-item">
                                                            <div class="file-main"
                                                                onclick="selectRecording('<?= $baseURL . $recording['file_path'] ?>', '<?= Html::encode($recording['file_name']) ?>', '<?= $recordedTime ?>', '<?= $fileSize ?>', '<?= Html::encode($recording['recorded_by_name'] ?: 'Unknown') ?>', '<?= $recording['id'] ?>')">
                                                                <i class="fa <?= $fileIcon ?> file-icon"></i>
                                                                <div class="file-info">
                                                                    <div class="file-name">
                                                                        <?= Html::encode($recording['file_name']) ?>
                                                                    </div>
                                                                    <div class="file-meta">
                                                                        <i class="fa fa-clock-o"></i> <?= $recordedTime ?> |
                                                                        <i class="fa fa-hdd-o"></i> <?= $fileSize ?> |
                                                                        <i class="fa fa-user"></i>
                                                                        <?= Html::encode($recording['recorded_by_name'] ?: 'Unknown') ?>
                                                                    </div>
                                                                </div>
                                                                <i class="fa fa-play file-play-icon"></i>
                                                            </div>
                                                            <?php if ($isAdmin): ?>
                                                                <div class="file-actions">
                                                                    <button class="btn btn-xs btn-danger"
                                                                        onclick="showDeleteSingleDialog('<?= $recording['id'] ?>', '<?= Html::encode($recording['file_name']) ?>')"
                                                                        title="Delete this recording">
                                                                        <i class="fa fa-trash"></i>
                                                                    </button>
                                                                </div>
                                                            <?php endif; ?>
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Area - Video Player -->
                    <div class="col-md-8">
                        <div class="widget-box">
                            <div class="widget-header">
                                <h4 class="widget-title">
                                    <i class="fa fa-play-circle"></i> <span id="currentVideoTitle">Select a Recording</span>
                                </h4>
                                <div class="widget-toolbar">
                                    <div class="transcription-controls" id="transcriptionControls" style="display: none;">
                                        <button class="btn btn-sm btn-secondary" onclick="clearTranscription()">
                                            <i class="fa fa-trash"></i> Clear
                                        </button>
                                        <button class="btn btn-sm btn-info" onclick="toggleTranscription()"
                                            id="toggleTranscriptionBtn">
                                            <i class="fa fa-pause"></i> Pause
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="widget-body">
                                <div class="widget-main">
                                    <div class="video-player-area" id="videoPlayerArea">
                                        <div class="no-video-selected" id="noVideoSelected">
                                            <div class="no-video-content">
                                                <i class="fa fa-video-camera fa-4x"></i>
                                                <h3>No Recording Selected</h3>
                                                <p>Choose a recording from the left panel to start playback</p>
                                            </div>
                                        </div>

                                        <div class="video-player-container" id="videoPlayerContainer"
                                            style="display: none;">


                                            <div class="video-transcription-layout">
                                                <div class="video-wrapper">
                                                    <video id="inlineVideoPlayer" width="100%" controls preload="metadata"
                                                        style="background: #000;">
                                                        <source id="inlineVideoSource" src="" type="">
                                                        Your browser does not support the video tag.
                                                    </video>
                                                    <div id="inlineVideoErrorMsg"
                                                        style="display:none; padding:40px; text-align:center; background:#f8d7da; color:#721c24; min-height: 300px; display: flex; flex-direction: column; justify-content: center;">
                                                        <i class="fa fa-exclamation-triangle fa-3x"
                                                            style="margin-bottom: 20px;"></i>
                                                        <h4><strong>Video playback not supported</strong></h4>
                                                        <p>Your browser may not support this video format.</p>
                                                        <div style="margin-top: 20px;">
                                                            <button class="btn btn-primary"
                                                                onclick="downloadCurrentVideo()">
                                                                <i class="fa fa-download"></i> Download Video
                                                            </button>
                                                            <button class="btn btn-info" onclick="openVideoInNewTab()"
                                                                style="margin-left: 10px;">
                                                                <i class="fa fa-external-link"></i> Open in New Tab
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="transcription-panel">
                                                    <div class="transcription-header">
                                                        <h5><i class="fa fa-comments"></i> Auto Transcription</h5>
                                                        <div class="transcription-status" id="transcriptionStatus">
                                                            <span class="status-indicator" id="statusIndicator"></span>
                                                            <span id="statusText">Ready</span>
                                                        </div>
                                                    </div>
                                                    <div class="transcription-content" id="transcriptionContent">
                                                        <div class="no-transcription">
                                                            <i class="fa fa-microphone fa-2x"></i>
                                                            <p>Transcription will start automatically when video plays</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Floating Comments Section -->
                                            <div class="floating-comments-container" id="floatingCommentsContainer"
                                                style="display: none;">
                                                <div class="floating-comments-panel" id="floatingCommentsPanel">
                                                    <div class="floating-comments-header">
                                                        <div class="drag-handle">
                                                            <i class="fa fa-arrows"></i>
                                                            <span class="comments-title"><i class="fa fa-comments"></i>
                                                                Comments</span>
                                                        </div>
                                                        <div class="floating-comments-controls">
                                                            <?php
                                                            ?>
                                                            <?php if ($isAdmin): ?>
                                                                <button class="btn btn-xs btn-primary"
                                                                    onclick="showAddCommentForm()" title="Add Comment">
                                                                    <i class="fa fa-plus"></i>
                                                                </button>
                                                            <?php endif; ?>
                                                            <button class="btn btn-xs btn-default"
                                                                onclick="toggleCommentsPanel()" title="Minimize/Maximize">
                                                                <i class="fa fa-minus" id="toggleIcon"></i>
                                                            </button>
                                                            <button class="btn btn-xs btn-default"
                                                                onclick="closeCommentsPanel()" title="Close">
                                                                <i class="fa fa-times"></i>
                                                            </button>
                                                        </div>
                                                    </div>

                                                    <div class="floating-comments-content" id="floatingCommentsContent">
                                                        <!-- Add Comment Form (Admin Only) -->
                                                        <?php if ($isAdmin): ?>
                                                            <div class="add-comment-form" id="addCommentForm"
                                                                style="display: none;">
                                                                <div class="comment-form-header">
                                                                    <h6>Add New Comment</h6>
                                                                    <button class="btn btn-xs btn-secondary"
                                                                        onclick="hideAddCommentForm()">
                                                                        <i class="fa fa-times"></i>
                                                                    </button>
                                                                </div>
                                                                <form id="commentForm" onsubmit="addComment(event)">
                                                                    <div class="form-group">
                                                                        <label>Comment Text:</label>
                                                                        <textarea class="form-control" id="commentText" rows="2"
                                                                            required></textarea>
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label>Color:</label>
                                                                        <select class="form-control" id="commentColor">
                                                                            <option value="default">Default (Blue)</option>
                                                                            <option value="success">Success (Green)</option>
                                                                            <option value="warning">Warning (Orange)</option>
                                                                            <option value="danger">Danger (Red)</option>
                                                                            <option value="info">Info (Light Blue)</option>
                                                                            <option value="purple">Purple</option>
                                                                            <option value="pink">Pink</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label>Timestamp (seconds):</label>
                                                                        <input type="number" class="form-control"
                                                                            id="commentTimestamp" min="0" step="1"
                                                                            placeholder="Leave empty for current time">
                                                                    </div>
                                                                    <div class="form-actions">
                                                                        <button type="submit" class="btn btn-primary btn-xs">
                                                                            <i class="fa fa-save"></i> Save
                                                                        </button>
                                                                        <button type="button" class="btn btn-secondary btn-xs"
                                                                            onclick="hideAddCommentForm()">
                                                                            Cancel
                                                                        </button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        <?php endif; ?>

                                                        <!-- Comments List -->
                                                        <div class="comments-list" id="commentsList">
                                                            <div class="no-comments">
                                                                <i class="fa fa-comment-o fa-2x"></i>
                                                                <p>No comments yet.
                                                                    <?= $isAdmin ? 'Add the first comment!' : 'Comments will appear here.' ?>
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Video Player Modal -->
<div class="modal fade" id="videoPlayerModal" tabindex="-1" role="dialog" aria-labelledby="videoPlayerModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="videoPlayerModalLabel">
                    <i class="fa fa-play-circle"></i> <span id="modalVideoTitle">Recording Player</span>
                </h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="padding: 0;">
                <div class="video-container">
                    <video id="modalVideoPlayer" width="100%" controls preload="metadata" style="background: #000;">
                        <source id="modalVideoSource" src="" type="">
                        Your browser does not support the video tag.
                    </video>
                    <div id="modalVideoErrorMsg"
                        style="display:none; padding:40px; text-align:center; background:#f8d7da; color:#721c24; min-height: 300px; display: flex; flex-direction: column; justify-content: center;">
                        <i class="fa fa-exclamation-triangle fa-3x" style="margin-bottom: 20px;"></i>
                        <h4><strong>Video playback not supported</strong></h4>
                        <p>Your browser may not support this video format.</p>
                        <div style="margin-top: 20px;">
                            <button class="btn btn-primary" onclick="downloadCurrentVideo()">
                                <i class="fa fa-download"></i> Download Video
                            </button>
                            <button class="btn btn-info" onclick="openVideoInNewTab()" style="margin-left: 10px;">
                                <i class="fa fa-external-link"></i> Open in New Tab
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <div class="row" style="width: 100%;">
                    <div class="col-md-6">
                        <small class="text-muted">
                            <i class="fa fa-info-circle"></i>
                            <span id="modalVideoInfo">Click play to start video</span>
                        </small>
                    </div>
                    <div class="col-md-6 text-right">
                        <button type="button" class="btn btn-secondary" onclick="closeModal()">
                            <i class="fa fa-times"></i> Close
                        </button>
                        <button type="button" class="btn btn-success" onclick="downloadCurrentVideo()">
                            <i class="fa fa-download"></i> Download
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    console.log('Recordings page loaded');
    console.log('Total recordings:', <?= count($recordings) ?>);

    // Define baseURL for JavaScript
    const baseURL = '<?= $baseURL ?>';
    console.log('Base URL:', baseURL);

    // Detect browser
    const isChrome = /Chrome/.test(navigator.userAgent) && /Google Inc/.test(navigator.vendor);
    const isFirefox = /Firefox/.test(navigator.userAgent);
    const isSafari = /Safari/.test(navigator.userAgent) && !/Chrome/.test(navigator.userAgent);
    const isEdge = /Edg/.test(navigator.userAgent);

    console.log('Browser:', isChrome ? 'Chrome' : isFirefox ? 'Firefox' : isSafari ? 'Safari' : isEdge ? 'Edge' : 'Other');

    // Show browser notice
    if (!isChrome && !isFirefox && !isEdge && !isSafari) {
        const notice = document.getElementById('browserNotice');
        if (notice) {
            notice.style.display = 'block';
            document.getElementById('browserMessage').innerHTML =
                'For best video playback experience, we recommend using <strong>Chrome</strong>, <strong>Firefox</strong>, <strong>Edge</strong>, or <strong>Safari</strong> browsers.';
        }
    }

    let currentVideoPath = '';
    let currentVideoFileName = '';
    let currentRecordingId = null;
    const csrfToken = '<?= Yii::$app->request->csrfToken ?>';
    const csrfParam = '<?= Yii::$app->request->csrfParam ?>';

    // Debug CSRF token
    console.log('CSRF Token:', csrfToken);
    console.log('CSRF Param:', csrfParam);

    // Transcription variables
    let recognition = null;
    let isTranscribing = false;
    let transcriptionText = '';
    let audioContext = null;
    let analyser = null;
    let microphone = null;

    // New functions for folder/file view
    function toggleFolder(folderId) {
        const folder = document.getElementById(folderId);
        const arrow = folder.previousElementSibling.querySelector('.folder-arrow');

        if (folder.style.display === 'none' || folder.style.display === '') {
            folder.style.display = 'block';
            arrow.classList.remove('fa-chevron-right');
            arrow.classList.add('fa-chevron-down');
        } else {
            folder.style.display = 'none';
            arrow.classList.remove('fa-chevron-down');
            arrow.classList.add('fa-chevron-right');
        }
    }

    function selectRecording(filePath, fileName, time, size, recordedBy, recordingId) {
        console.log('Selecting recording:', filePath, 'ID:', recordingId);

        // Update current video info
        currentVideoPath = filePath;
        currentVideoFileName = fileName;
        currentRecordingId = recordingId;

        // Update UI
        // Show video player, hide no-video message
        console.log('Hiding no-video message and showing video container...');
        document.getElementById('noVideoSelected').style.display = 'none';
        document.getElementById('videoPlayerContainer').style.display = 'block';

        // Debug: Check if elements exist
        console.log('No video selected element:', document.getElementById('noVideoSelected'));
        console.log('Video player container element:', document.getElementById('videoPlayerContainer'));

        // Show transcription controls
        document.getElementById('transcriptionControls').style.display = 'block';

        // Show floating comments panel
        document.getElementById('floatingCommentsContainer').style.display = 'block';

        // Remove active state from all file items
        document.querySelectorAll('.file-item').forEach(item => item.classList.remove('active'));

        // Add active state to clicked item
        event.currentTarget.classList.add('active');

        // Load video
        loadInlineVideo(filePath, fileName);

        // Clear any existing transcription
        clearTranscription();

        // Auto-start transcription
        setTimeout(() => {
            startAutoTranscription();
        }, 1000);

        // Load comments for this video
        console.log('Loading comments for recording ID:', currentRecordingId);
        console.log('Showing floating comments panel...');
        loadComments();
    }

    function loadInlineVideo(filePath, fileName) {
        console.log('=== LOADING INLINE VIDEO ===');
        console.log('File Path:', filePath);
        console.log('File Name:', fileName);

        const player = document.getElementById('inlineVideoPlayer');
        const source = document.getElementById('inlineVideoSource');
        const errorMsg = document.getElementById('inlineVideoErrorMsg');

        if (!player || !source) {
            console.error('Video player or source element not found!');
            return;
        }

        // Hide error message and show video player
        errorMsg.style.display = 'none';
        player.style.display = 'block';

        // Clear any existing error state and sources
        player.removeAttribute('error');
        player.pause();
        player.currentTime = 0;

        // Try multiple loading methods in sequence
        loadVideoAggressively(player, filePath, fileName);

        // Update title
        document.getElementById('currentVideoTitle').textContent = fileName;

        // Load the video
        player.load();

        // Event handlers
        player.onloadstart = function() {
            console.log('Video loading started');
        };

        player.onloadedmetadata = function() {
            console.log('✓ Video metadata loaded');
            console.log('Duration:', player.duration, 'seconds');
            console.log('Dimensions:', player.videoWidth + 'x' + player.videoHeight);
        };

        player.onloadeddata = function() {
            console.log('✓ Video data loaded');
            console.log('Video ready state:', player.readyState);
            console.log('Video network state:', player.networkState);
        };

        player.oncanplay = function() {
            console.log('✓ Video can start playing');
        };

        player.oncanplaythrough = function() {
            console.log('✓ Video can play through completely');
        };

        // Auto-start transcription when video starts playing
        player.onplay = function() {
            console.log('Video started playing - starting auto transcription');
            if (!isTranscribing) {
                startAutoTranscription();
            }
        };

        // Pause transcription when video is paused
        player.onpause = function() {
            console.log('Video paused - pausing transcription');
            if (isTranscribing) {
                pauseTranscription();
            }
        };

        player.onerror = function(e) {
            console.error('=== INLINE VIDEO ERROR ===');
            console.error('Error event:', e);
            console.error('Video error:', player.error);
            console.error('Video error code:', player.error ? player.error.code : 'no error code');
            console.error('Video error message:', player.error ? player.error.message : 'no error message');
            console.error('Video network state:', player.networkState);
            console.error('Video ready state:', player.readyState);
            console.error('Video src:', player.src);
            console.error('Video sources:', Array.from(player.querySelectorAll('source')).map(s => ({
                src: s.src,
                type: s.type
            })));
            console.error('Video currentSrc:', player.currentSrc);

            // Don't show error immediately - let the aggressive loading handle it
            console.log('Video error occurred, but aggressive loading will handle it');
        };

        // Test if the video file is accessible
        fetch(filePath, {
                method: 'HEAD'
            })
            .then(response => {
                console.log('File accessibility test:', response.status, response.statusText);
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }
                console.log('✓ Video file is accessible');
            })
            .catch(error => {
                console.error('✗ Video file accessibility test failed:', error);
                // Don't show error immediately, let the video element handle it
            });
    }

    function playVideo(filePath, fileName, recordingNumber) {
        console.log('=== LOADING MODAL VIDEO ===');
        console.log('Playing video:', filePath);
        console.log('File name:', fileName);
        console.log('Recording number:', recordingNumber);

        currentVideoPath = filePath;
        currentVideoFileName = fileName;

        // Update modal title
        document.getElementById('modalVideoTitle').textContent = 'Recording #' + recordingNumber + ' - ' + fileName;

        const player = document.getElementById('modalVideoPlayer');
        const source = document.getElementById('modalVideoSource');
        const errorMsg = document.getElementById('modalVideoErrorMsg');
        const modalInfo = document.getElementById('modalVideoInfo');

        if (!player || !source) {
            console.error('Modal video player or source element not found!');
            return;
        }

        // Hide error message and show video player
        errorMsg.style.display = 'none';
        player.style.display = 'block';

        // Clear any existing error state and sources
        player.removeAttribute('error');
        player.pause();
        player.currentTime = 0;

        // Try multiple loading methods in sequence
        loadVideoAggressively(player, filePath, fileName);

        // Show modal
        try {
            if (typeof $ !== 'undefined' && $.fn.modal) {
                $('#videoPlayerModal').modal('show');
            } else {
                // Fallback: show modal manually
                const modal = document.getElementById('videoPlayerModal');
                modal.style.display = 'block';
                modal.classList.add('show');
                document.body.classList.add('modal-open');

                // Add backdrop
                const backdrop = document.createElement('div');
                backdrop.className = 'modal-backdrop fade in';
                backdrop.id = 'modalBackdrop';
                document.body.appendChild(backdrop);
            }
        } catch (error) {
            console.error('Modal error:', error);
            // Fallback: show modal manually
            const modal = document.getElementById('videoPlayerModal');
            modal.style.display = 'block';
            modal.classList.add('show');
            document.body.classList.add('modal-open');
        }

        // Load the video
        player.load();

        // Event handlers
        player.onloadstart = function() {
            console.log('🔄 Modal video loading started');
            modalInfo.textContent = `Format: ${fileExtension.toUpperCase()} | Loading...`;
        };

        player.onloadedmetadata = function() {
            console.log('✓ Modal video metadata loaded');
            console.log('Duration:', player.duration, 'seconds');
            console.log('Dimensions:', player.videoWidth + 'x' + player.videoHeight);
            modalInfo.textContent =
                `Format: ${fileExtension.toUpperCase()} | Duration: ${Math.round(player.duration)}s | Ready to play`;
        };

        player.onloadeddata = function() {
            console.log('✓ Modal video data loaded');
            console.log('Video ready state:', player.readyState);
            console.log('Video network state:', player.networkState);
            modalInfo.textContent = `Format: ${fileExtension.toUpperCase()} | Click play to start`;
        };

        player.oncanplay = function() {
            console.log('✓ Modal video can start playing');
        };

        player.oncanplaythrough = function() {
            console.log('✓ Modal video can play through completely');
        };

        player.onerror = function(e) {
            console.error('=== MODAL VIDEO ERROR ===');
            console.error('Error event:', e);
            console.error('Video error:', player.error);
            console.error('Video network state:', player.networkState);
            console.error('Video ready state:', player.readyState);
            console.error('Video src:', player.src);
            console.error('Video currentSrc:', player.currentSrc);
            console.error('Video error code:', player.error ? player.error.code : 'no error object');

            // Show error message with download options
            player.style.display = 'none';
            errorMsg.style.display = 'flex';

            // Update error message content with better options
            errorMsg.innerHTML = `
                <i class="fa fa-exclamation-triangle fa-3x" style="margin-bottom: 20px; color: #ffc107;"></i>
                <h4><strong>Video Format Not Supported</strong></h4>
                <p>Your browser doesn't support this video format, but you can still access the file:</p>
                <div style="margin-top: 20px;">
                    <button class="btn btn-primary btn-lg" onclick="downloadCurrentVideo()" style="margin: 5px;">
                        <i class="fa fa-download"></i> Download Video
                    </button>
                    <button class="btn btn-info btn-lg" onclick="openVideoInNewTab()" style="margin: 5px;">
                        <i class="fa fa-external-link"></i> Open in New Tab
                    </button>
                </div>
                <div style="margin-top: 15px; font-size: 12px; color: #666;">
                    <p><strong>File:</strong> ${fileName}</p>
                    <p><strong>Format:</strong> ${filePath.split('.').pop().toUpperCase()}</p>
                </div>
            `;
        };

        // Test if the video file is accessible
        fetch(filePath, {
                method: 'HEAD'
            })
            .then(response => {
                console.log('Modal file accessibility test:', response.status, response.statusText);
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }
                console.log('✓ Modal video file is accessible');
            })
            .catch(error => {
                console.error('✗ Modal video file accessibility test failed:', error);
                // Don't show error immediately, let the video element handle it
            });

        // Highlight active card
        document.querySelectorAll('.recording-card').forEach(card => card.classList.remove('active'));
        if (event && event.target) {
            const card = event.target.closest('.recording-card');
            if (card) card.classList.add('active');
        }
    }

    function downloadCurrentVideo() {
        if (currentVideoPath) {
            const link = document.createElement('a');
            link.href = currentVideoPath;
            link.download = currentVideoFileName || currentVideoPath.split('/').pop();
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);

            Swal.fire({
                icon: 'success',
                title: 'Download Started',
                text: 'Your recording is downloading. Check your downloads folder.',
                timer: 2000,
                showConfirmButton: false
            });
        }
    }

    function openVideoInNewTab() {
        if (currentVideoPath) {
            window.open(currentVideoPath, '_blank');
        }
    }

    function testVideoFile() {
        if (!currentVideoPath) {
            alert('No video file selected');
            return;
        }

        console.log('=== TESTING VIDEO FILE ===');
        console.log('File path:', currentVideoPath);

        // Test if file is accessible via fetch
        fetch(currentVideoPath, {
                method: 'HEAD'
            })
            .then(response => {
                console.log('✓ File accessibility test:', response.status, response.statusText);
                console.log('Content-Type:', response.headers.get('content-type'));
                console.log('Content-Length:', response.headers.get('content-length'));

                if (response.ok) {
                    // Test video element creation
                    const testVideo = document.createElement('video');
                    testVideo.src = currentVideoPath;
                    testVideo.preload = 'metadata';
                    testVideo.muted = true; // Mute to avoid autoplay issues

                    testVideo.onloadedmetadata = function() {
                        console.log('✓ Video metadata loaded successfully');
                        console.log('Duration:', testVideo.duration, 'seconds');
                        console.log('Dimensions:', testVideo.videoWidth + 'x' + testVideo.videoHeight);

                        Swal.fire({
                            icon: 'success',
                            title: 'Video File Test',
                            html: `
                                <p><strong>✓ Video file is valid and accessible!</strong></p>
                                <p>Duration: ${Math.round(testVideo.duration)} seconds</p>
                                <p>Dimensions: ${testVideo.videoWidth}x${testVideo.videoHeight}</p>
                                <p>Format: ${currentVideoPath.split('.').pop().toUpperCase()}</p>
                            `,
                            timer: 5000,
                            showConfirmButton: false
                        });
                    };

                    testVideo.onerror = function() {
                        console.error('✗ Video element failed to load');
                        Swal.fire({
                            icon: 'error',
                            title: 'Video Test Failed',
                            text: 'Video file cannot be loaded by browser. Check file format and codec support.',
                            confirmButtonText: 'OK'
                        });
                    };

                    testVideo.load();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'File Not Accessible',
                        text: `HTTP Status: ${response.status} - ${response.statusText}`,
                        confirmButtonText: 'OK'
                    });
                }
            })
            .catch(error => {
                console.error('✗ File test failed:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Network Error',
                    text: `Cannot access video file: ${error.message}`,
                    confirmButtonText: 'OK'
                });
            });
    }

    // Auto Transcription Functions
    function startAutoTranscription() {
        console.log('Starting auto transcription...');

        // Check if Web Speech API is supported
        if (!('webkitSpeechRecognition' in window) && !('SpeechRecognition' in window)) {
            console.warn('Speech recognition is not supported in this browser');
            updateTranscriptionStatus('error', 'Speech recognition not supported');
            return;
        }

        try {
            // Initialize speech recognition
            const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
            recognition = new SpeechRecognition();

            // Configure recognition for better accuracy
            recognition.continuous = true;
            recognition.interimResults = true;
            recognition.lang = 'en-US';
            recognition.maxAlternatives = 1;

            // Update UI
            updateTranscriptionStatus('listening', 'Transcribing...');
            document.getElementById('toggleTranscriptionBtn').innerHTML = '<i class="fa fa-pause"></i> Pause';

            // Start listening to video audio
            startVideoAudioCapture();

            // Event handlers
            recognition.onstart = function() {
                console.log('Auto speech recognition started');
                isTranscribing = true;
            };

            recognition.onresult = function(event) {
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
                    transcriptionText += finalTranscript;
                    displayTranscription(finalTranscript, true);
                }

                if (interimTranscript) {
                    displayTranscription(interimTranscript, false);
                }
            };

            recognition.onerror = function(event) {
                console.error('Speech recognition error:', event.error);
                if (event.error === 'no-speech') {
                    // Restart if no speech detected
                    setTimeout(() => {
                        if (isTranscribing) {
                            recognition.start();
                        }
                    }, 1000);
                } else {
                    updateTranscriptionStatus('error', `Error: ${event.error}`);
                }
            };

            recognition.onend = function() {
                console.log('Speech recognition ended');
                if (isTranscribing) {
                    // Restart recognition automatically
                    setTimeout(() => {
                        if (isTranscribing) {
                            recognition.start();
                        }
                    }, 100);
                }
            };

            // Start recognition
            recognition.start();

        } catch (error) {
            console.error('Error starting auto transcription:', error);
            updateTranscriptionStatus('error', 'Failed to start transcription');
        }
    }

    function pauseTranscription() {
        console.log('Pausing transcription...');

        isTranscribing = false;

        if (recognition) {
            recognition.stop();
            recognition = null;
        }

        // Update UI
        updateTranscriptionStatus('ready', 'Paused');
        document.getElementById('toggleTranscriptionBtn').innerHTML = '<i class="fa fa-play"></i> Resume';
    }

    function toggleTranscription() {
        if (isTranscribing) {
            pauseTranscription();
        } else {
            startAutoTranscription();
        }
    }

    function clearTranscription() {
        transcriptionText = '';
        document.getElementById('transcriptionContent').innerHTML = `
            <div class="no-transcription">
                <i class="fa fa-microphone fa-2x"></i>
                <p>Transcription will start automatically when video plays</p>
            </div>
        `;
        updateTranscriptionStatus('ready', 'Ready');
        document.getElementById('toggleTranscriptionBtn').innerHTML = '<i class="fa fa-pause"></i> Pause';
    }

    function updateTranscriptionStatus(status, text) {
        const indicator = document.getElementById('statusIndicator');
        const statusText = document.getElementById('statusText');

        indicator.className = 'status-indicator ' + status;
        statusText.textContent = text;
    }

    function displayTranscription(text, isFinal) {
        const content = document.getElementById('transcriptionContent');

        // Remove no-transcription message if it exists
        const noTranscription = content.querySelector('.no-transcription');
        if (noTranscription) {
            noTranscription.remove();
        }

        // Create transcription container if it doesn't exist
        let transcriptContainer = content.querySelector('.transcript-container');
        if (!transcriptContainer) {
            transcriptContainer = document.createElement('div');
            transcriptContainer.className = 'transcript-container';
            content.appendChild(transcriptContainer);
        }

        // Add new transcript entry
        const transcriptEntry = document.createElement('div');
        transcriptEntry.className = `transcript-entry ${isFinal ? 'final' : 'interim'}`;
        transcriptEntry.textContent = text;

        if (isFinal) {
            transcriptContainer.appendChild(transcriptEntry);
        } else {
            // Update interim result
            let interimEntry = transcriptContainer.querySelector('.interim');
            if (interimEntry) {
                interimEntry.textContent = text;
            } else {
                transcriptContainer.appendChild(transcriptEntry);
            }
        }

        // Scroll to bottom
        transcriptContainer.scrollTop = transcriptContainer.scrollHeight;
    }

    function startVideoAudioCapture() {
        try {
            // Create audio context
            audioContext = new(window.AudioContext || window.webkitAudioContext)();

            // Get video element
            const video = document.getElementById('inlineVideoPlayer');

            // Create media element source
            const source = audioContext.createMediaElementSource(video);
            analyser = audioContext.createAnalyser();

            // Configure analyser for better audio processing
            analyser.fftSize = 2048;
            analyser.smoothingTimeConstant = 0.8;

            // Create gain node to control volume
            const gainNode = audioContext.createGain();
            gainNode.gain.value = 1.0; // Full volume

            // Connect audio nodes: source -> gain -> analyser -> destination
            source.connect(gainNode);
            gainNode.connect(analyser);
            analyser.connect(audioContext.destination);

            // Resume audio context if suspended
            if (audioContext.state === 'suspended') {
                audioContext.resume();
            }

            console.log('Video audio capture started with enhanced processing');

        } catch (error) {
            console.error('Error starting video audio capture:', error);
        }
    }

    function stopVideoAudioCapture() {
        if (audioContext && audioContext.state !== 'closed') {
            audioContext.close();
        }
        audioContext = null;
        analyser = null;
        console.log('Video audio capture stopped');
    }

    // Comment Functions
    function showAddCommentForm() {
        document.getElementById('addCommentForm').style.display = 'block';
        document.getElementById('commentText').focus();
    }

    function hideAddCommentForm() {
        document.getElementById('addCommentForm').style.display = 'none';
        document.getElementById('commentForm').reset();
    }

    function addComment(event) {
        event.preventDefault();

        if (!currentRecordingId) {
            alert('No recording selected');
            return;
        }

        const commentText = document.getElementById('commentText').value.trim();
        const commentColor = document.getElementById('commentColor').value;
        const timestamp = document.getElementById('commentTimestamp').value;

        if (!commentText) {
            alert('Please enter a comment');
            return;


        }

        // Get current video time if timestamp is empty
        const video = document.getElementById('inlineVideoPlayer');
        const currentTime = timestamp ? parseInt(timestamp) : Math.floor(video.currentTime || 0);

        // Show loading
        const submitBtn = event.target.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Saving...';
        submitBtn.disabled = true;

        // Send AJAX request to save comment
        console.log('Sending comment with CSRF token:', csrfToken);
        console.log('CSRF Param:', csrfParam);

        const formData = new FormData();
        formData.append('recording_id', currentRecordingId);
        formData.append('comment_text', commentText);
        formData.append('timestamp_seconds', currentTime);
        formData.append('color_scheme', commentColor);
        formData.append(csrfParam, csrfToken);

        fetch('<?= Url::to(['onlineclass/addcomment']) ?>', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                console.log('Add comment response status:', response.status);
                console.log('Add comment response headers:', response.headers);
                return response.json();
            })
            .then(data => {
                console.log('Add comment response data:', data);
                if (data.success) {
                    // Hide form and reset
                    hideAddCommentForm();

                    // Reload comments
                    loadComments();

                    // Show success message
                    Swal.fire({
                        icon: 'success',
                        title: 'Comment Added',
                        text: 'Your comment has been saved successfully',
                        timer: 2000,
                        showConfirmButton: false
                    });
                } else {
                    console.error('Add comment failed:', data.message);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to add comment: ' + data.message,
                        confirmButtonText: 'OK'
                    });
                }
            })
            .catch(error => {
                console.error('Error saving comment:', error);
                alert('Failed to save comment. Please check console for details.');
            })
            .finally(() => {
                // Reset button
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            });
    }

    function displayComment(comment) {
        const commentsList = document.getElementById('commentsList');

        // Remove no-comments message if it exists
        const noComments = commentsList.querySelector('.no-comments');
        if (noComments) {
            noComments.remove();
        }

        // Format timestamp
        const createdDate = new Date(comment.created_at);
        const timeString = createdDate.toLocaleTimeString();

        // Create comment element
        const commentElement = document.createElement('div');
        commentElement.className = `comment-item comment-${comment.color_scheme || 'default'}`;
        commentElement.innerHTML = `
        <div class="comment-header">
            <span class="comment-author">${comment.author_name || comment.author_username || 'Unknown'}</span>
            <span class="comment-time">${timeString}</span>
            <button class="btn btn-xs btn-danger delete-comment-btn" data-comment-id="${comment.id || 0}" title="Delete Comment">
                <i class="fa fa-trash"></i>
            </button>
        </div>
        <div class="comment-content">${comment.comment_text || ''}</div>
        <div class="comment-footer">
            <span class="comment-timestamp seek-to-time-btn" data-timestamp="${comment.timestamp_seconds || 0}">
                <i class="fa fa-clock-o"></i> ${formatTime(comment.timestamp_seconds || 0)}
            </span>
        </div>
    `;

        // Add to comments list
        commentsList.appendChild(commentElement);

        // Add event listeners for the new buttons
        const deleteBtn = commentElement.querySelector('.delete-comment-btn');
        const seekBtn = commentElement.querySelector('.seek-to-time-btn');

        if (deleteBtn) {
            deleteBtn.addEventListener('click', function() {
                const commentId = parseInt(this.getAttribute('data-comment-id'));
                if (commentId > 0) {
                    deleteComment(commentId);
                }
            });
        }

        if (seekBtn) {
            seekBtn.addEventListener('click', function() {
                const timestamp = parseFloat(this.getAttribute('data-timestamp'));
                if (!isNaN(timestamp) && timestamp >= 0) {
                    seekToTime(timestamp);
                }
            });
        }

        // Scroll to bottom
        commentsList.scrollTop = commentsList.scrollHeight;
    }

    function deleteComment(commentId) {
        Swal.fire({
            title: 'Delete Comment',
            text: 'Are you sure you want to delete this comment?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                // Send AJAX request to delete comment
                console.log('Deleting comment with CSRF token:', csrfToken);
                console.log('CSRF Param:', csrfParam);

                const deleteFormData = new FormData();
                deleteFormData.append('comment_id', commentId);
                deleteFormData.append(csrfParam, csrfToken);

                fetch('<?= Url::to(['onlineclass/deletecomment']) ?>', {
                        method: 'POST',
                        body: deleteFormData
                    })
                    .then(response => {
                        console.log('Delete comment response status:', response.status);
                        return response.json();
                    })
                    .then(data => {
                        console.log('Delete comment response data:', data);
                        if (data.success) {
                            // Remove from display
                            const commentElement = document.querySelector(
                                `[data-comment-id="${commentId}"]`).closest('.comment-item');
                            if (commentElement) {
                                commentElement.remove();
                            }

                            // Check if no comments left
                            const commentsList = document.getElementById('commentsList');
                            if (commentsList.children.length === 0) {
                                commentsList.innerHTML = `
                            <div class="no-comments">
                                <i class="fa fa-comment-o fa-2x"></i>
                                <p>No comments yet. Add the first comment!</p>
                            </div>
                        `;
                            }

                            Swal.fire('Deleted!', 'Comment has been deleted.', 'success');
                        } else {
                            console.error('Delete comment failed:', data.message);
                            Swal.fire('Error!', 'Failed to delete comment: ' + data.message, 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire('Error!', 'Failed to delete comment. Please try again.', 'error');
                    });
            }
        });
    }

    function seekToTime(seconds) {
        const video = document.getElementById('inlineVideoPlayer');
        if (video) {
            video.currentTime = seconds;
            video.play();
        }
    }

    function formatTime(seconds) {
        const mins = Math.floor(seconds / 60);
        const secs = Math.floor(seconds % 60);
        return `${mins}:${secs.toString().padStart(2, '0')}`;
    }


    function loadComments() {
        if (!currentRecordingId) {
            console.log('No recording ID available');
            return;
        }

        console.log('Loading comments for recording ID:', currentRecordingId);
        const commentsList = document.getElementById('commentsList');
        commentsList.innerHTML =
            '<div class="loading-comments"><i class="fa fa-spinner fa-spin"></i> Loading comments...</div>';

        // Send AJAX request to get comments
        const url = `index.php?r=onlineclass/getcomments&recording_id=${currentRecordingId}`;
        console.log('Fetching comments from URL:', url);

        fetch(url)
            .then(response => {
                console.log('Response status:', response.status);
                console.log('Response headers:', response.headers);
                return response.json();
            })
            .then(data => {
                console.log('Comments response data:', data);
                commentsList.innerHTML = '';

                if (data.success && data.comments && data.comments.length > 0) {
                    console.log('Found', data.comments.length, 'comments');
                    data.comments.forEach(comment => {
                        displayComment(comment);
                    });
                } else {
                    console.log('No comments found or error in response');
                    commentsList.innerHTML = `
                <div class="no-comments">
                    <i class="fa fa-comment-o fa-2x"></i>
                    <p>No comments yet. Add the first comment!</p>
                </div>
            `;
                }
            })
            .catch(error => {
                console.error('Error loading comments:', error);
                commentsList.innerHTML = `
            <div class="no-comments">
                <i class="fa fa-exclamation-triangle fa-2x"></i>
                <p>Failed to load comments. Please refresh the page.</p>
            </div>
        `;
            });
    }

    function testFirstRecording() {
        <?php if (!empty($recordings)): ?>
            const firstRecordingPath = '<?= $baseURL . $recordings[0]['file_path'] ?>';
            const fileName = '<?= $recordings[0]['file_name'] ?>';
            console.log('Testing first recording:', firstRecordingPath);
            currentVideoPath = firstRecordingPath;
            currentVideoFileName = fileName;
            testVideoFile();
        <?php endif; ?>
    }

    function testComments() {
        <?php if (!empty($recordings)): ?>
            currentRecordingId = '<?= $recordings[0]['id'] ?>';
            console.log('Testing comments with recording ID:', currentRecordingId);

            // Show floating comments panel first
            document.getElementById('floatingCommentsContainer').style.display = 'block';

            // Test loading comments
            loadComments();

            // Test adding a comment
            setTimeout(() => {
                console.log('Testing add comment...');
                const formData = new FormData();
                formData.append('recording_id', currentRecordingId);
                formData.append('comment_text', 'Test comment from JavaScript');
                formData.append('timestamp_seconds', 30);
                formData.append('color_scheme', 'success');
                formData.append(csrfParam, csrfToken);

                fetch('<?= Url::to(['onlineclass/addcomment']) ?>', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        console.log('Test add comment response:', data);
                        if (data.success) {
                            console.log('Test comment added successfully, reloading...');
                            loadComments();
                        }
                    })
                    .catch(error => {
                        console.error('Test add comment error:', error);
                    });
            }, 2000);

            Swal.fire({
                icon: 'info',
                title: 'Comments Test',
                text: 'Testing comments functionality. Check console for details.',
                timer: 5000,
                showConfirmButton: false
            });
        <?php endif; ?>
    }

    function testVideoPlayback() {
        <?php if (!empty($recordings)): ?>
            const testFilePath = '<?= $baseURL . $recordings[0]['file_path'] ?>';
            const testFileName = '<?= $recordings[0]['file_name'] ?>';
            const testRecordingId = '<?= $recordings[0]['id'] ?>';

            console.log('=== TESTING VIDEO PLAYBACK ===');
            console.log('Test file path:', testFilePath);
            console.log('Test file name:', testFileName);

            // Set current video info
            currentVideoPath = testFilePath;
            currentVideoFileName = testFileName;
            currentRecordingId = testRecordingId;

            // Show video player
            document.getElementById('noVideoSelected').style.display = 'none';
            document.getElementById('videoPlayerContainer').style.display = 'block';
            document.getElementById('transcriptionControls').style.display = 'block';
            document.getElementById('floatingCommentsContainer').style.display = 'block';

            // Load the video
            loadInlineVideo(testFilePath, testFileName);

            Swal.fire({
                icon: 'info',
                title: 'Video Playback Test',
                html: `
                    <div style="text-align: left;">
                        <p><strong>Testing video playback:</strong></p>
                        <p><strong>File:</strong> ${testFileName}</p>
                        <p><strong>Path:</strong> ${testFilePath}</p>
                        <p>Check console for detailed logs and any errors.</p>
                    </div>
                `,
                timer: 8000,
                showConfirmButton: false
            });
        <?php endif; ?>
    }

    function showVideoDebugInfo() {
        const videoSupport = testVideoSupport();
        const player = document.getElementById('inlineVideoPlayer');
        const modalPlayer = document.getElementById('modalVideoPlayer');

        let debugInfo = `
            <div style="text-align: left; font-family: monospace; font-size: 12px;">
                <h5>Video Debug Information</h5>
                <p><strong>Browser:</strong> ${navigator.userAgent}</p>
                <p><strong>Base URL:</strong> ${baseURL}</p>
                
                <h6>Video Support:</h6>
                <ul>
                    <li>MP4: ${videoSupport.hasMP4Support ? '✓' : '✗'}</li>
                    <li>WebM: ${videoSupport.hasWebMSupport ? '✓' : '✗'}</li>
                    <li>OGG: ${videoSupport.hasOGGSupport ? '✓' : '✗'}</li>
                </ul>
                
                <h6>Current Video State:</h6>
                <ul>
                    <li>Current Path: ${currentVideoPath || 'None'}</li>
                    <li>Current File: ${currentVideoFileName || 'None'}</li>
                    <li>Recording ID: ${currentRecordingId || 'None'}</li>
                </ul>
        `;

        if (player) {
            debugInfo += `
                <h6>Inline Player State:</h6>
                <ul>
                    <li>Ready State: ${player.readyState}</li>
                    <li>Network State: ${player.networkState}</li>
                    <li>Current Src: ${player.currentSrc || 'None'}</li>
                    <li>Duration: ${player.duration || 'Unknown'}</li>
                    <li>Error: ${player.error ? player.error.code : 'None'}</li>
                </ul>
            `;
        }

        if (modalPlayer) {
            debugInfo += `
                <h6>Modal Player State:</h6>
                <ul>
                    <li>Ready State: ${modalPlayer.readyState}</li>
                    <li>Network State: ${modalPlayer.networkState}</li>
                    <li>Current Src: ${modalPlayer.currentSrc || 'None'}</li>
                    <li>Duration: ${modalPlayer.duration || 'Unknown'}</li>
                    <li>Error: ${modalPlayer.error ? modalPlayer.error.code : 'None'}</li>
                </ul>
            `;
        }

        debugInfo += `</div>`;

        Swal.fire({
            title: 'Video Debug Information',
            html: debugInfo,
            width: '600px',
            confirmButtonText: 'OK'
        });
    }

    function testAggressiveLoading() {
        <?php if (!empty($recordings)): ?>
            const testFilePath = '<?= $baseURL . $recordings[0]['file_path'] ?>';
            const testFileName = '<?= $recordings[0]['file_name'] ?>';
            const testRecordingId = '<?= $recordings[0]['id'] ?>';

            console.log('=== TESTING AGGRESSIVE VIDEO LOADING ===');
            console.log('Test file path:', testFilePath);
            console.log('Test file name:', testFileName);

            // Set current video info
            currentVideoPath = testFilePath;
            currentVideoFileName = testFileName;
            currentRecordingId = testRecordingId;

            // Show video player
            document.getElementById('noVideoSelected').style.display = 'none';
            document.getElementById('videoPlayerContainer').style.display = 'block';
            document.getElementById('transcriptionControls').style.display = 'block';
            document.getElementById('floatingCommentsContainer').style.display = 'block';

            // Hide any existing error messages
            document.getElementById('inlineVideoErrorMsg').style.display = 'none';

            // Test the aggressive loading
            const player = document.getElementById('inlineVideoPlayer');
            if (player) {
                player.style.display = 'block';
                loadVideoAggressively(player, testFilePath, testFileName);
            }

            Swal.fire({
                icon: 'info',
                title: 'Aggressive Loading Test',
                html: `
                    <div style="text-align: left;">
                        <p><strong>Testing aggressive video loading:</strong></p>
                        <p><strong>File:</strong> ${testFileName}</p>
                        <p><strong>Path:</strong> ${testFilePath}</p>
                        <p>This will try multiple loading methods in sequence.</p>
                        <p>Check console for detailed progress logs.</p>
                    </div>
                `,
                timer: 10000,
                showConfirmButton: false
            });
        <?php endif; ?>
    }

    // Test WebM recording specifically
    function testWebMRecording() {
        console.log('=== TESTING WEBM RECORDING ===');

        <?php if (!empty($recordings)): ?>
            // Find the latest WebM recording
            const recordings = <?= json_encode($recordings) ?>;
            const webmRecordings = recordings.filter(r => r.file_name.endsWith('.webm'));

            if (webmRecordings.length === 0) {
                Swal.fire({
                    icon: 'error',
                    title: 'No WebM Recordings',
                    text: 'No WebM recordings available to test'
                });
                return;
            }

            const latestWebM = webmRecordings[0]; // Most recent
            const testFilePath = '<?= $baseURL ?>' + latestWebM.file_path;
            const testFileName = latestWebM.file_name;
            const testRecordingId = latestWebM.id;

            console.log('Testing WebM:', testFilePath);
            console.log('File size:', latestWebM.file_size, 'bytes');

            // Test WebM support first
            const webmSupport = {
                basic: MediaRecorder.isTypeSupported('video/webm'),
                vp8: MediaRecorder.isTypeSupported('video/webm;codecs=vp8'),
                vp9: MediaRecorder.isTypeSupported('video/webm;codecs=vp9'),
                vp9Opus: MediaRecorder.isTypeSupported('video/webm;codecs=vp9,opus')
            };

            console.log('WebM Support:', webmSupport);

            // Set current video info
            currentVideoPath = testFilePath;
            currentVideoFileName = testFileName;
            currentRecordingId = testRecordingId;

            // Show video player
            document.getElementById('noVideoSelected').style.display = 'none';
            document.getElementById('videoPlayerContainer').style.display = 'block';
            document.getElementById('transcriptionControls').style.display = 'block';
            document.getElementById('floatingCommentsContainer').style.display = 'block';

            // Test the aggressive loading
            const player = document.getElementById('inlineVideoPlayer');
            if (player) {
                player.style.display = 'block';
                loadVideoAggressively(player, testFilePath, testFileName);
            }

            Swal.fire({
                icon: 'info',
                title: 'WebM Recording Test',
                html: `
                <div style="text-align: left;">
                    <p><strong>Testing WebM Recording:</strong></p>
                    <p><strong>File:</strong> ${testFileName}</p>
                    <p><strong>Size:</strong> ${(latestWebM.file_size / 1024 / 1024).toFixed(2)} MB</p>
                    <p><strong>WebM Support:</strong></p>
                    <ul style="margin: 0; padding-left: 20px;">
                        <li>Basic: ${webmSupport.basic ? '✅' : '❌'}</li>
                        <li>VP8: ${webmSupport.vp8 ? '✅' : '❌'}</li>
                        <li>VP9: ${webmSupport.vp9 ? '✅' : '❌'}</li>
                        <li>VP9+Opus: ${webmSupport.vp9Opus ? '✅' : '❌'}</li>
                    </ul>
                    <p>Check console for detailed progress logs.</p>
                </div>
            `,
                timer: 8000,
                showConfirmButton: false
            });
        <?php endif; ?>
    }

    // Modal close function
    function closeModal() {
        const player = document.getElementById('modalVideoPlayer');
        const source = document.getElementById('modalVideoSource');

        if (player) {
            player.pause();
            player.currentTime = 0;
            player.removeAttribute('src');
        }

        if (source) {
            source.src = '';
            source.type = '';
        }

        // Reset modal state
        document.getElementById('modalVideoPlayer').style.display = 'block';
        document.getElementById('modalVideoErrorMsg').style.display = 'none';

        // Remove active state
        document.querySelectorAll('.recording-card').forEach(card => card.classList.remove('active'));

        currentVideoPath = '';
        currentVideoFileName = '';

        // Hide modal
        const modal = document.getElementById('videoPlayerModal');
        if (modal) {
            modal.style.display = 'none';
            modal.classList.remove('show');
        }
        document.body.classList.remove('modal-open');

        // Remove backdrop
        const backdrop = document.getElementById('modalBackdrop');
        if (backdrop) backdrop.remove();

        console.log('Video modal closed');
    }

    // Modal event handlers with fallback
    if (typeof $ !== 'undefined' && $.fn.modal) {
        $('#videoPlayerModal').on('hidden.bs.modal', closeModal);
    } else {
        // Fallback: manual close handling
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('close') || e.target.closest('.close')) {
                const modal = document.getElementById('videoPlayerModal');
                modal.style.display = 'none';
                modal.classList.remove('show');
                document.body.classList.remove('modal-open');

                // Remove backdrop
                const backdrop = document.getElementById('modalBackdrop');
                if (backdrop) backdrop.remove();

                closeModal();
            }
        });

        // Close on backdrop click
        document.addEventListener('click', function(e) {
            if (e.target.id === 'videoPlayerModal' || e.target.id === 'modalBackdrop') {
                const modal = document.getElementById('videoPlayerModal');
                modal.style.display = 'none';
                modal.classList.remove('show');
                document.body.classList.remove('modal-open');

                const backdrop = document.getElementById('modalBackdrop');
                if (backdrop) backdrop.remove();

                closeModal();
            }
        });
    }

    // Keyboard shortcuts for modal
    document.addEventListener('keydown', function(e) {
        const modal = document.getElementById('videoPlayerModal');
        const player = document.getElementById('modalVideoPlayer');
        const modalVisible = modal && (modal.classList.contains('show') || modal.style.display === 'block');

        if (modalVisible && player) {
            // Space = play/pause
            if (e.code === 'Space') {
                e.preventDefault();
                if (player.paused) {
                    player.play();
                } else {
                    player.pause();
                }
            }

            // Left Arrow = -5 seconds
            if (e.code === 'ArrowLeft') {
                e.preventDefault();
                player.currentTime = Math.max(0, player.currentTime - 5);
            }

            // Right Arrow = +5 seconds
            if (e.code === 'ArrowRight') {
                e.preventDefault();
                player.currentTime = Math.min(player.duration, player.currentTime + 5);
            }
        }
    });

    // Floating Comments Panel Functionality
    let isCommentsPanelDragging = false;
    let commentsPanelStartX = 0;
    let commentsPanelStartY = 0;
    let commentsPanelOffsetX = 0;
    let commentsPanelOffsetY = 0;
    let commentsPanelMinimized = false;

    // Initialize floating comments panel
    function initFloatingCommentsPanel() {
        const panel = document.getElementById('floatingCommentsPanel');
        const dragHandle = panel.querySelector('.drag-handle');
        const content = document.getElementById('floatingCommentsContent');

        if (!panel || !dragHandle) return;

        // Set initial position (bottom left)
        panel.style.position = 'fixed';
        panel.style.bottom = '20px';
        panel.style.left = '20px';
        panel.style.zIndex = '9999';

        // Make panel draggable
        dragHandle.addEventListener('mousedown', startDrag);
        document.addEventListener('mousemove', drag);
        document.addEventListener('mouseup', stopDrag);

        // Prevent text selection while dragging
        dragHandle.style.userSelect = 'none';
        dragHandle.style.cursor = 'move';
    }

    function startDrag(e) {
        if (e.target.closest('.floating-comments-controls')) return; // Don't drag when clicking controls

        isCommentsPanelDragging = true;
        const panel = document.getElementById('floatingCommentsPanel');

        const rect = panel.getBoundingClientRect();
        commentsPanelStartX = e.clientX;
        commentsPanelStartY = e.clientY;
        commentsPanelOffsetX = rect.left;
        commentsPanelOffsetY = rect.top;

        panel.style.transition = 'none';
        e.preventDefault();
    }

    function drag(e) {
        if (!isCommentsPanelDragging) return;

        const panel = document.getElementById('floatingCommentsPanel');
        const deltaX = e.clientX - commentsPanelStartX;
        const deltaY = e.clientY - commentsPanelStartY;

        let newX = commentsPanelOffsetX + deltaX;
        let newY = commentsPanelOffsetY + deltaY;

        // Keep panel within viewport bounds
        const panelRect = panel.getBoundingClientRect();
        const maxX = window.innerWidth - panelRect.width;
        const maxY = window.innerHeight - panelRect.height;

        newX = Math.max(0, Math.min(newX, maxX));
        newY = Math.max(0, Math.min(newY, maxY));

        panel.style.left = newX + 'px';
        panel.style.top = newY + 'px';
        panel.style.bottom = 'auto';
        panel.style.right = 'auto';
    }

    function stopDrag() {
        if (isCommentsPanelDragging) {
            isCommentsPanelDragging = false;
            const panel = document.getElementById('floatingCommentsPanel');
            panel.style.transition = '';
        }
    }

    function toggleCommentsPanel() {
        const content = document.getElementById('floatingCommentsContent');
        const toggleIcon = document.getElementById('toggleIcon');

        if (commentsPanelMinimized) {
            content.style.display = 'block';
            toggleIcon.className = 'fa fa-minus';
            commentsPanelMinimized = false;
        } else {
            content.style.display = 'none';
            toggleIcon.className = 'fa fa-plus';
            commentsPanelMinimized = true;
        }
    }

    function closeCommentsPanel() {
        const container = document.getElementById('floatingCommentsContainer');
        container.style.display = 'none';
    }

    // Initialize floating comments panel when page loads
    document.addEventListener('DOMContentLoaded', function() {
        initFloatingCommentsPanel();
    });

    // Also initialize if DOMContentLoaded already fired
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initFloatingCommentsPanel);
    } else {
        initFloatingCommentsPanel();
    }

    // Log available recordings for debugging
    console.log('Available recordings:');
    <?php foreach ($recordings as $index => $rec): ?>
        console.log('Recording #<?= $index + 1 ?>: <?= addslashes($baseURL . $rec['file_path']) ?>');
    <?php endforeach; ?>

    // Comprehensive codec testing
    function testVideoSupport() {
        const video = document.createElement('video');
        const tests = {
            'MP4 H.264 + AAC': video.canPlayType('video/mp4; codecs="avc1.42E01E, mp4a.40.2"'),
            'MP4 H.264': video.canPlayType('video/mp4; codecs="avc1.42E01E"'),
            'MP4 Basic': video.canPlayType('video/mp4'),
            'WebM VP8': video.canPlayType('video/webm; codecs="vp8, vorbis"'),
            'WebM VP9': video.canPlayType('video/webm; codecs="vp9, opus"'),
            'WebM Basic': video.canPlayType('video/webm'),
            'OGG Theora': video.canPlayType('video/ogg; codecs="theora, vorbis"')
        };

        console.log('Browser Video Support Test:');
        Object.entries(tests).forEach(([codec, support]) => {
            const status = support === 'probably' ? '✓ Full Support' :
                support === 'maybe' ? '⚠ Partial Support' :
                '✗ No Support';
            console.log(`${codec}: ${status}`);
        });

        const hasMP4Support = tests['MP4 H.264 + AAC'] !== '' || tests['MP4 H.264'] !== '' || tests['MP4 Basic'] !== '';
        const hasWebMSupport = tests['WebM VP8'] !== '' || tests['WebM VP9'] !== '' || tests['WebM Basic'] !== '';
        const hasOGGSupport = tests['OGG Theora'] !== '';

        console.log('Overall Support:', {
            MP4: hasMP4Support,
            WebM: hasWebMSupport,
            OGG: hasOGGSupport,
            Browser: navigator.userAgent
        });

        return {
            hasMP4Support,
            hasWebMSupport,
            hasOGGSupport,
            tests
        };
    }

    // Enhanced video loading with aggressive fallback support
    function loadVideoWithFallback(player, filePath, fileName) {
        const fileExtension = filePath.split('.').pop().toLowerCase();

        console.log('Loading video with aggressive fallback for:', filePath);

        // Clear existing sources and reset player
        const existingSources = player.querySelectorAll('source');
        existingSources.forEach(src => src.remove());
        player.removeAttribute('src');
        player.load(); // Reset the video element

        // Create comprehensive fallback sources - try everything
        const sources = [
            // First try with basic MIME types (most compatible)
            {
                src: filePath,
                type: 'video/mp4'
            },
            {
                src: filePath,
                type: 'video/webm'
            },
            {
                src: filePath,
                type: 'video/ogg'
            },
            {
                src: filePath,
                type: 'video/avi'
            },
            {
                src: filePath,
                type: 'video/quicktime'
            },

            // Try with common codec combinations
            {
                src: filePath,
                type: 'video/mp4; codecs="avc1.42E01E"'
            },
            {
                src: filePath,
                type: 'video/mp4; codecs="avc1.4D401E"'
            },
            {
                src: filePath,
                type: 'video/mp4; codecs="avc1.640028"'
            },
            {
                src: filePath,
                type: 'video/webm; codecs="vp8"'
            },
            {
                src: filePath,
                type: 'video/webm; codecs="vp9"'
            },
            {
                src: filePath,
                type: 'video/ogg; codecs="theora"'
            },

            // Try with audio codecs
            {
                src: filePath,
                type: 'video/mp4; codecs="avc1.42E01E, mp4a.40.2"'
            },
            {
                src: filePath,
                type: 'video/mp4; codecs="avc1.42E01E, mp4a.40.5"'
            },
            {
                src: filePath,
                type: 'video/webm; codecs="vp8, vorbis"'
            },
            {
                src: filePath,
                type: 'video/webm; codecs="vp9, opus"'
            },
            {
                src: filePath,
                type: 'video/webm;codecs=vp9,opus'
            },
            {
                src: filePath,
                type: 'video/ogg; codecs="theora, vorbis"'
            },

            // Final fallback - no type specified (let browser decide)
            {
                src: filePath,
                type: ''
            }
        ];

        console.log('Adding', sources.length, 'fallback sources');

        // Add all possible sources
        sources.forEach((source, index) => {
            const sourceElement = document.createElement('source');
            sourceElement.src = source.src;
            if (source.type) {
                sourceElement.type = source.type;
            }
            player.appendChild(sourceElement);
            console.log(`Added source ${index + 1}:`, source.src, source.type || 'no type');
        });

        // Set direct src as absolute final fallback
        player.src = filePath;

        // Force load the video
        player.load();

        return sources;
    }

    // Alternative video loading method - direct approach
    function loadVideoDirect(player, filePath, fileName) {
        console.log('Loading video directly without source elements:', filePath);

        // Clear all sources
        const existingSources = player.querySelectorAll('source');
        existingSources.forEach(src => src.remove());

        // Set video source directly
        player.src = filePath;
        player.load();

        return [{
            src: filePath,
            type: 'direct'
        }];
    }

    // Aggressive video loading - tries multiple methods until one works
    function loadVideoAggressively(player, filePath, fileName) {
        console.log('=== AGGRESSIVE VIDEO LOADING ===');
        console.log('File:', filePath);

        let attemptCount = 0;
        const maxAttempts = 3;

        function tryNextMethod() {
            attemptCount++;
            console.log(`Attempt ${attemptCount}/${maxAttempts}`);

            if (attemptCount === 1) {
                // Method 1: Try direct loading first (most compatible)
                console.log('Method 1: Direct loading');
                loadVideoDirect(player, filePath, fileName);

                // Check if it worked after a short delay
                setTimeout(() => {
                    if (player.error && player.error.code === 4) {
                        console.log('Direct loading failed, trying fallback sources...');
                        tryNextMethod();
                    } else if (player.readyState >= 1) {
                        console.log('✓ Direct loading successful');
                    } else {
                        console.log('Direct loading status unclear, trying next method...');
                        tryNextMethod();
                    }
                }, 2000);

            } else if (attemptCount === 2) {
                // Method 2: Try with basic MIME types only
                console.log('Method 2: Basic MIME types');
                loadVideoWithBasicTypes(player, filePath, fileName);

                setTimeout(() => {
                    if (player.error && player.error.code === 4) {
                        console.log('Basic MIME types failed, trying comprehensive fallback...');
                        tryNextMethod();
                    } else if (player.readyState >= 1) {
                        console.log('✓ Basic MIME types successful');
                    } else {
                        console.log('Basic MIME types status unclear, trying next method...');
                        tryNextMethod();
                    }
                }, 2000);

            } else if (attemptCount === 3) {
                // Method 3: Try comprehensive fallback
                console.log('Method 3: Comprehensive fallback');
                loadVideoWithFallback(player, filePath, fileName);

                setTimeout(() => {
                    if (player.error && player.error.code === 4) {
                        console.log('All methods failed - video format not supported');
                        showVideoNotSupportedError(player, filePath, fileName);
                    } else if (player.readyState >= 1) {
                        console.log('✓ Comprehensive fallback successful');
                    } else {
                        console.log('Comprehensive fallback status unclear');
                        showVideoNotSupportedError(player, filePath, fileName);
                    }
                }, 2000);
            }
        }

        // Start the aggressive loading process
        tryNextMethod();
    }

    // Load video with basic MIME types only
    function loadVideoWithBasicTypes(player, filePath, fileName) {
        console.log('Loading video with basic MIME types:', filePath);

        // Clear existing sources
        const existingSources = player.querySelectorAll('source');
        existingSources.forEach(src => src.remove());
        player.removeAttribute('src');
        player.load();

        // Try only basic MIME types
        const basicTypes = [{
                src: filePath,
                type: 'video/mp4'
            },
            {
                src: filePath,
                type: 'video/webm'
            },
            {
                src: filePath,
                type: 'video/webm;codecs=vp9,opus'
            },
            {
                src: filePath,
                type: 'video/ogg'
            },
            {
                src: filePath,
                type: ''
            } // No type specified
        ];

        basicTypes.forEach((source, index) => {
            const sourceElement = document.createElement('source');
            sourceElement.src = source.src;
            if (source.type) {
                sourceElement.type = source.type;
            }
            player.appendChild(sourceElement);
        });

        // Set direct src as fallback
        player.src = filePath;
        player.load();

        return basicTypes;
    }

    // Show error when video is not supported
    function showVideoNotSupportedError(player, filePath, fileName) {
        console.log('Showing video not supported error');

        // Hide the video player
        player.style.display = 'none';

        // Show error message with download option
        const errorMsg = document.getElementById('inlineVideoErrorMsg');
        if (errorMsg) {
            errorMsg.style.display = 'flex';
            errorMsg.innerHTML = `
                <div style="text-align: center; padding: 40px;">
                    <i class="fa fa-exclamation-triangle fa-3x" style="margin-bottom: 20px; color: #ffc107;"></i>
                    <h4><strong>Video Format Not Supported</strong></h4>
                    <p>Your browser doesn't support this video format, but you can still access the file:</p>
                    <div style="margin-top: 20px;">
                        <button class="btn btn-primary btn-lg" onclick="downloadCurrentVideo()" style="margin: 5px;">
                            <i class="fa fa-download"></i> Download Video
                        </button>
                        <button class="btn btn-info btn-lg" onclick="openVideoInNewTab()" style="margin: 5px;">
                            <i class="fa fa-external-link"></i> Open in New Tab
                        </button>
                        <button class="btn btn-secondary btn-lg" onclick="tryAlternativePlayer()" style="margin: 5px;">
                            <i class="fa fa-refresh"></i> Try Alternative Player
                        </button>
                    </div>
                    <div style="margin-top: 15px; font-size: 12px; color: #666;">
                        <p><strong>File:</strong> ${fileName}</p>
                        <p><strong>Format:</strong> ${filePath.split('.').pop().toUpperCase()}</p>
                    </div>
                </div>
            `;
        }
    }

    // Try alternative player (reload with different settings)
    function tryAlternativePlayer() {
        console.log('Trying alternative player approach');

        const player = document.getElementById('inlineVideoPlayer');
        if (player && currentVideoPath) {
            // Reset everything
            player.removeAttribute('src');
            player.load();

            // Try the most basic approach possible
            setTimeout(() => {
                player.src = currentVideoPath;
                player.load();

                // If still fails, show the error again
                setTimeout(() => {
                    if (player.error && player.error.code === 4) {
                        showVideoNotSupportedError(player, currentVideoPath, currentVideoFileName);
                    }
                }, 3000);
            }, 500);
        }
    }

    // Test support on page load (for debugging only)
    const videoSupport = testVideoSupport();
    console.log('Video support detected:', videoSupport);

    // Don't block video loading based on support detection
    // Let the aggressive loading handle format compatibility

    // Delete Recording Functions
    function showDeleteSingleDialog(recordingId, fileName) {
        Swal.fire({
            title: 'Delete Recording',
            html: `
                <div style="text-align: left;">
                    <p><strong>Are you sure you want to delete this recording?</strong></p>
                    <div style="background: #f8f9fa; padding: 10px; border-radius: 4px; margin: 10px 0;">
                        <strong>File:</strong> ${fileName}<br>
                        <strong>ID:</strong> ${recordingId}
                    </div>
                    <p style="color: #dc3545; font-size: 14px;">
                        <i class="fa fa-exclamation-triangle"></i> 
                        This action cannot be undone. The file will be permanently deleted from the server.
                    </p>
                </div>
            `,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fa fa-trash"></i> Yes, Delete It!',
            cancelButtonText: '<i class="fa fa-times"></i> Cancel',
            reverseButtons: true,
            focusCancel: true
        }).then((result) => {
            if (result.isConfirmed) {
                deleteSingleRecording(recordingId, fileName);
            }
        });
    }

    function showDeleteDateDialog(date, formattedDate, count) {
        Swal.fire({
            title: 'Delete All Recordings for Date',
            html: `
                <div style="text-align: left;">
                    <p><strong>Are you sure you want to delete all recordings for this date?</strong></p>
                    <div style="background: #f8f9fa; padding: 10px; border-radius: 4px; margin: 10px 0;">
                        <strong>Date:</strong> ${formattedDate}<br>
                        <strong>Recordings:</strong> ${count} files
                    </div>
                    <p style="color: #dc3545; font-size: 14px;">
                        <i class="fa fa-exclamation-triangle"></i> 
                        This action cannot be undone. All files will be permanently deleted from the server.
                    </p>
                </div>
            `,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fa fa-trash"></i> Yes, Delete All!',
            cancelButtonText: '<i class="fa fa-times"></i> Cancel',
            reverseButtons: true,
            focusCancel: true
        }).then((result) => {
            if (result.isConfirmed) {
                deleteRecordingsByDate(date, formattedDate, count);
            }
        });
    }

    function showDeleteAllDialog() {
        const totalRecordings = <?= count($recordings) ?>;

        Swal.fire({
            title: 'Delete All Recordings',
            html: `
                <div style="text-align: left;">
                    <p><strong>Are you sure you want to delete ALL recordings for this meeting?</strong></p>
                    <div style="background: #f8f9fa; padding: 10px; border-radius: 4px; margin: 10px 0;">
                        <strong>Meeting:</strong> <?= Html::encode($meeting['title']) ?><br>
                        <strong>Total Recordings:</strong> ${totalRecordings} files
                    </div>
                    <p style="color: #dc3545; font-size: 14px;">
                        <i class="fa fa-exclamation-triangle"></i> 
                        This action cannot be undone. ALL files will be permanently deleted from the server.
                    </p>
                </div>
            `,
            icon: 'error',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fa fa-trash"></i> Yes, Delete Everything!',
            cancelButtonText: '<i class="fa fa-times"></i> Cancel',
            reverseButtons: true,
            focusCancel: true
        }).then((result) => {
            if (result.isConfirmed) {
                deleteAllRecordings();
            }
        });
    }

    function deleteSingleRecording(recordingId, fileName) {
        // Show progress dialog
        Swal.fire({
            title: 'Deleting Recording...',
            html: `
                <div style="text-align: center;">
                    <div class="spinner-border text-danger" role="status" style="margin-bottom: 15px;">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <p>Deleting: <strong>${fileName}</strong></p>
                    <div class="progress" style="height: 6px; margin-top: 15px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-danger" 
                             role="progressbar" style="width: 0%" id="deleteProgress"></div>
                    </div>
                </div>
            `,
            allowOutsideClick: false,
            showConfirmButton: false,
            didOpen: () => {
                // Simulate progress
                let progress = 0;
                const progressInterval = setInterval(() => {
                    progress += Math.random() * 30;
                    if (progress > 90) progress = 90;
                    document.getElementById('deleteProgress').style.width = progress + '%';
                }, 200);

                // Store interval for cleanup
                Swal.getContainer().setAttribute('data-progress-interval', progressInterval);
            }
        });

        // Make AJAX call using jQuery
        $.ajax({
            url: 'index.php?r=onlineclass/deleterecording',
            type: 'POST',
            data: {
                recording_id: recordingId,
                '<?= Yii::$app->request->csrfParam ?>': '<?= Yii::$app->request->csrfToken ?>'
            },
            dataType: 'json',
            success: function(data) {
                // Complete progress
                document.getElementById('deleteProgress').style.width = '100%';

                // Clear progress interval
                const progressInterval = Swal.getContainer().getAttribute('data-progress-interval');
                if (progressInterval) {
                    clearInterval(parseInt(progressInterval));
                }

                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Recording Deleted!',
                        text: data.message,
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        // Redirect to same page with meeting_id parameter
                        window.location.href =
                            '<?= Url::to(['onlineclass/recordings', 'meeting_id' => $meeting['id']]) ?>';
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Deletion Failed',
                        text: data.message,
                        confirmButtonText: 'OK'
                    });
                }
            },
            error: function(xhr, status, error) {
                console.error('Error deleting recording:', error);

                // Clear progress interval
                const progressInterval = Swal.getContainer().getAttribute('data-progress-interval');
                if (progressInterval) {
                    clearInterval(parseInt(progressInterval));
                }

                Swal.fire({
                    icon: 'error',
                    title: 'Network Error',
                    text: 'Failed to delete recording. Please try again.',
                    confirmButtonText: 'OK'
                });
            }
        });
    }

    function deleteRecordingsByDate(date, formattedDate, count) {
        // Show progress dialog
        Swal.fire({
            title: 'Deleting Recordings...',
            html: `
                <div style="text-align: center;">
                    <div class="spinner-border text-danger" role="status" style="margin-bottom: 15px;">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <p>Deleting <strong>${count}</strong> recordings for <strong>${formattedDate}</strong></p>
                    <div class="progress" style="height: 6px; margin-top: 15px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-danger" 
                             role="progressbar" style="width: 0%" id="deleteProgress"></div>
                    </div>
                    <small id="deleteStatus" style="margin-top: 10px; display: block;">Starting deletion...</small>
                </div>
            `,
            allowOutsideClick: false,
            showConfirmButton: false,
            didOpen: () => {
                // Simulate progress
                let progress = 0;
                const progressInterval = setInterval(() => {
                    progress += Math.random() * 20;
                    if (progress > 85) progress = 85;
                    document.getElementById('deleteProgress').style.width = progress + '%';

                    const status = document.getElementById('deleteStatus');
                    if (progress < 30) {
                        status.textContent = 'Preparing files for deletion...';
                    } else if (progress < 60) {
                        status.textContent = 'Deleting files from server...';
                    } else if (progress < 85) {
                        status.textContent = 'Cleaning up database records...';
                    }
                }, 300);

                // Store interval for cleanup
                Swal.getContainer().setAttribute('data-progress-interval', progressInterval);
            }
        });

        // Make AJAX call using jQuery
        $.ajax({
            url: 'index.php?r=onlineclass/deleterecordingsbydate',
            type: 'POST',
            data: {
                meeting_id: '<?= $meeting['id'] ?>',
                date: date,
                '<?= Yii::$app->request->csrfParam ?>': '<?= Yii::$app->request->csrfToken ?>'
            },
            dataType: 'json',
            success: function(data) {
                // Complete progress
                document.getElementById('deleteProgress').style.width = '100%';
                document.getElementById('deleteStatus').textContent = 'Deletion completed!';

                // Clear progress interval
                const progressInterval = Swal.getContainer().getAttribute('data-progress-interval');
                if (progressInterval) {
                    clearInterval(parseInt(progressInterval));
                }

                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Recordings Deleted!',
                        html: `
                            <p>${data.message}</p>
                            <div style="background: #f8f9fa; padding: 10px; border-radius: 4px; margin-top: 10px; text-align: left;">
                                <strong>Deleted Files:</strong><br>
                                ${data.deleted_files.map(file => `• ${file}`).join('<br>')}
                            </div>
                        `,
                        timer: 3000,
                        showConfirmButton: false
                    }).then(() => {
                        // Redirect to same page with meeting_id parameter
                        window.location.href =
                            '<?= Url::to(['onlineclass/recordings', 'meeting_id' => $meeting['id']]) ?>';
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Deletion Failed',
                        text: data.message,
                        confirmButtonText: 'OK'
                    });
                }
            },
            error: function(xhr, status, error) {
                console.error('Error deleting recordings by date:', error);

                // Clear progress interval
                const progressInterval = Swal.getContainer().getAttribute('data-progress-interval');
                if (progressInterval) {
                    clearInterval(parseInt(progressInterval));
                }

                Swal.fire({
                    icon: 'error',
                    title: 'Network Error',
                    text: 'Failed to delete recordings. Please try again.',
                    confirmButtonText: 'OK'
                });
            }
        });
    }

    function deleteAllRecordings() {
        const totalRecordings = <?= count($recordings) ?>;

        // Show progress dialog
        Swal.fire({
            title: 'Deleting All Recordings...',
            html: `
                <div style="text-align: center;">
                    <div class="spinner-border text-danger" role="status" style="margin-bottom: 15px;">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <p>Deleting <strong>${totalRecordings}</strong> recordings for this meeting</p>
                    <div class="progress" style="height: 6px; margin-top: 15px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-danger" 
                             role="progressbar" style="width: 0%" id="deleteProgress"></div>
                    </div>
                    <small id="deleteStatus" style="margin-top: 10px; display: block;">Starting bulk deletion...</small>
                </div>
            `,
            allowOutsideClick: false,
            showConfirmButton: false,
            didOpen: () => {
                // Simulate progress
                let progress = 0;
                const progressInterval = setInterval(() => {
                    progress += Math.random() * 15;
                    if (progress > 80) progress = 80;
                    document.getElementById('deleteProgress').style.width = progress + '%';

                    const status = document.getElementById('deleteStatus');
                    if (progress < 25) {
                        status.textContent = 'Scanning recordings...';
                    } else if (progress < 50) {
                        status.textContent = 'Deleting files from server...';
                    } else if (progress < 75) {
                        status.textContent = 'Removing database records...';
                    } else {
                        status.textContent = 'Finalizing deletion...';
                    }
                }, 400);

                // Store interval for cleanup
                Swal.getContainer().setAttribute('data-progress-interval', progressInterval);
            }
        });

        // Make AJAX call using jQuery
        $.ajax({
            url: 'index.php?r=onlineclass/deleteallrecordings',
            type: 'POST',
            data: {
                meeting_id: '<?= $meeting['id'] ?>',
                '<?= Yii::$app->request->csrfParam ?>': '<?= Yii::$app->request->csrfToken ?>'
            },
            dataType: 'json',
            success: function(data) {
                // Complete progress
                document.getElementById('deleteProgress').style.width = '100%';
                document.getElementById('deleteStatus').textContent = 'All recordings deleted successfully!';

                // Clear progress interval
                const progressInterval = Swal.getContainer().getAttribute('data-progress-interval');
                if (progressInterval) {
                    clearInterval(parseInt(progressInterval));
                }

                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'All Recordings Deleted!',
                        html: `
                            <p>${data.message}</p>
                            <div style="background: #f8f9fa; padding: 10px; border-radius: 4px; margin-top: 10px; text-align: left;">
                                <strong>Deleted Files (${data.deleted_count}):</strong><br>
                                ${data.deleted_files.slice(0, 5).map(file => `• ${file}`).join('<br>')}
                                ${data.deleted_files.length > 5 ? `<br>... and ${data.deleted_files.length - 5} more files` : ''}
                            </div>
                        `,
                        timer: 4000,
                        showConfirmButton: false
                    }).then(() => {
                        // Redirect to same page with meeting_id parameter
                        window.location.href =
                            '<?= Url::to(['onlineclass/recordings', 'meeting_id' => $meeting['id']]) ?>';
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Deletion Failed',
                        text: data.message,
                        confirmButtonText: 'OK'
                    });
                }
            },
            error: function(xhr, status, error) {
                console.error('Error deleting all recordings:', error);

                // Clear progress interval
                const progressInterval = Swal.getContainer().getAttribute('data-progress-interval');
                if (progressInterval) {
                    clearInterval(parseInt(progressInterval));
                }

                Swal.fire({
                    icon: 'error',
                    title: 'Network Error',
                    text: 'Failed to delete recordings. Please try again.',
                    confirmButtonText: 'OK'
                });
            }
        });
    }
</script>

<style>
    .recordings-gallery {
        padding: 15px 0;
    }

    .recording-card {
        border: 2px solid #ddd;
        border-radius: 10px;
        overflow: hidden;
        transition: all 0.3s ease;
        background: white;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        margin-bottom: 20px;
        height: 100%;
    }

    .recording-card:hover {
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        transform: translateY(-4px);
        border-color: #5bc0de;

        padding: 10px;
    }

    .recording-card.active {
        border-color: #5cb85c;
        box-shadow: 0 0 0 3px rgba(92, 184, 92, 0.3);
    }

    .recording-thumbnail {
        position: relative;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        height: 200px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        overflow: hidden;
    }

    .recording-thumbnail>.fa {
        font-size: 80px;
        color: rgba(255, 255, 255, 0.9);
        transition: transform 0.3s ease;
    }

    .recording-thumbnail:hover>.fa {
        transform: scale(1.1);
    }

    .play-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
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
        font-size: 70px;
        color: white;
        animation: pulse-play 1.5s infinite;
    }

    @keyframes pulse-play {

        0%,
        100% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.1);
        }
    }

    .recording-number {
        position: absolute;
        top: 10px;
        left: 10px;
        background: rgba(0, 0, 0, 0.7);
        color: white;
        padding: 5px 15px;
        border-radius: 20px;
        font-weight: bold;
        font-size: 14px;
    }

    .recording-info {
        padding: 15px;
    }

    .recording-title {
        font-size: 18px;
        font-weight: bold;
        margin: 0 0 10px 0;
        color: #333;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .recording-meta {
        font-size: 13px;
        color: #666;
        margin-bottom: 15px;
        line-height: 1.8;
    }

    .recording-meta i {
        width: 20px;
        text-align: center;
        color: #5bc0de;
    }

    .recording-actions {
        display: flex;
        gap: 10px;
    }

    .recording-actions .btn {
        flex: 1;
    }

    /* Modal Styling */
    #videoPlayerModal .modal-dialog {
        max-width: 90vw;
        width: 90vw;
        margin: 30px auto;
    }

    #videoPlayerModal .modal-content {
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        border: none;
        overflow: hidden;
    }

    #videoPlayerModal .modal-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-bottom: none;
        padding: 20px 25px;
    }

    #videoPlayerModal .modal-header .close {
        color: white;
        opacity: 0.8;
        font-size: 28px;
        text-shadow: none;
    }

    #videoPlayerModal .modal-header .close:hover {
        opacity: 1;
    }

    #videoPlayerModal .modal-title {
        font-weight: 600;
        font-size: 18px;
    }

    #videoPlayerModal .modal-body {
        padding: 0;
        background: #000;
    }

    #videoPlayerModal .video-container {
        position: relative;
        background: #000;
        min-height: 400px;
    }

    #modalVideoPlayer {
        width: 100%;
        height: auto;
        min-height: 400px;
        max-height: 70vh;
        background: #000;
    }

    #modalVideoErrorMsg {
        background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
        color: #721c24;
        border-radius: 10px;
        margin: 20px;
    }

    #videoPlayerModal .modal-footer {
        background: #f8f9fa;
        border-top: 1px solid #dee2e6;
        padding: 15px 25px;
    }

    /* Modal Animation */
    #videoPlayerModal.fade .modal-dialog {
        transform: scale(0.8);
        transition: transform 0.3s ease-out;
    }

    #videoPlayerModal.show .modal-dialog {
        transform: scale(1);
    }

    /* Responsive Modal */
    @media (max-width: 768px) {
        #videoPlayerModal .modal-dialog {
            max-width: 95vw;
            width: 95vw;
            margin: 10px auto;
        }

        #modalVideoPlayer {
            min-height: 250px;
        }

        #videoPlayerModal .modal-header {
            padding: 15px 20px;
        }

        #videoPlayerModal .modal-footer {
            padding: 10px 20px;
        }
    }

    .widget-main {
        min-height: 50px;
    }

    /* Compact Meeting Header */
    .meeting-header {
        background: #669fc7;
        color: white;
        padding: 12px 16px;
        margin-bottom: 15px;
        border-radius: 0;
        border: 1px solid #d4d4d4;
    }

    .meeting-header-content {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
    }

    .meeting-title {
        display: flex;
        align-items: center;
        font-size: 16px;
        font-weight: normal;
        color: white;
    }

    .meeting-title i {
        margin-right: 8px;
        font-size: 18px;
    }

    .meeting-info {
        display: flex;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
    }

    .info-item {
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: 12px;
    }

    .info-item i {
        color: rgba(255, 255, 255, 0.8);
        width: 12px;
        text-align: center;
    }

    .info-label {
        color: rgba(255, 255, 255, 0.8);
        font-weight: normal;
    }

    .info-value {
        color: white;
        font-weight: normal;
    }

    .meeting-actions {
        display: flex;
        align-items: center;
    }

    .meeting-actions .btn {
        font-size: 12px;
        padding: 8px 16px;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.3);
        color: white;
        font-weight: 500;
        transition: all 0.3s ease;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .meeting-actions .btn:hover {
        background: rgba(255, 255, 255, 0.2);
        border-color: rgba(255, 255, 255, 0.5);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }

    .meeting-actions .btn:active {
        transform: translateY(0);
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .meeting-actions .btn-danger {
        background: linear-gradient(135deg, rgba(220, 53, 69, 0.8), rgba(200, 35, 51, 0.8));
        border-color: rgba(220, 53, 69, 0.6);
    }

    .meeting-actions .btn-danger:hover {
        background: linear-gradient(135deg, rgba(200, 35, 51, 0.9), rgba(189, 33, 48, 0.9));
        border-color: rgba(220, 53, 69, 0.8);
    }

    /* Windows-Style File Explorer */
    .recordings-layout {
        margin-top: 0;
        background: #f0f0f0;
        border: 1px solid #d4d4d4;
        border-radius: 0;
        padding: 0;
        height: calc(100vh - 200px);
        overflow: hidden;
    }

    .recordings-tree {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: white;
        border: none;
        border-radius: 0;
        padding: 0;
        border-right: 1px solid #d4d4d4;
    }

    .folder-item {
        margin-bottom: 0;
    }

    .folder-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 8px 12px;
        background: white;
        border: none;
        border-radius: 0;
        transition: background-color 0.2s ease;
        user-select: none;
        border-bottom: 1px solid #e5e5e5;
    }

    .folder-main {
        display: flex;
        align-items: center;
        cursor: pointer;
        flex: 1;
        border-radius: 4px;
        transition: all 0.3s ease;
    }

    .folder-main:hover {
        background: linear-gradient(135deg, #669fc7, #5a8bb8);
        color: white;
        transform: translateX(2px);
        box-shadow: 0 2px 8px rgba(102, 159, 199, 0.3);
        padding: 10px;
    }

    .folder-main:hover .folder-icon,
    .folder-main:hover .folder-arrow,
    .folder-main:hover .folder-name,
    .folder-main:hover .folder-count {
        color: white;
    }

    .folder-actions {
        display: flex;
        align-items: center;
        gap: 5px;
        margin-left: 10px;
    }

    .folder-actions .btn {
        opacity: 0.6;
        transition: all 0.3s ease;
        border-radius: 6px;
        padding: 4px 8px;
        font-size: 12px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        border: none;
    }

    .folder-actions .btn:hover {
        opacity: 1;
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        padding: 10px;
    }

    .folder-actions .btn:active {
        transform: translateY(0);
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .folder-icon {
        color: #669fc7;
        margin-right: 8px;
        font-size: 16px;
        transition: all 0.3s ease;
    }

    .folder-main:hover .folder-icon {
        transform: scale(1.1);
        color: white;
    }

    .folder-arrow {
        color: #666;
        margin-right: 8px;
        font-size: 12px;
        transition: all 0.3s ease;
        width: 12px;
    }

    .folder-main:hover .folder-arrow {
        color: white;
    }

    .folder-name {
        flex: 1;
        font-weight: normal;
        color: #333;
        font-size: 13px;
    }

    .folder-count {
        color: #666;
        font-size: 11px;
        background: #f0f0f0;
        padding: 2px 6px;
        border-radius: 2px;
        font-weight: normal;
    }

    .folder-content {
        margin-left: 20px;
        margin-top: 0;
        border-left: 2px solid #669fc7;
        padding-left: 16px;
        background: #f8f8f8;
        border-radius: 0;
        padding: 0;
    }

    .file-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 6px 12px;
        margin-bottom: 0;
        background: white;
        border: none;
        border-radius: 0;
        transition: background-color 0.2s ease;
        position: relative;
        border-bottom: 1px solid #e5e5e5;
    }

    .file-main {
        display: flex;
        align-items: center;
        cursor: pointer;
        flex: 1;
        border-radius: 4px;
        transition: all 0.3s ease;
    }

    .file-main:hover {
        background: linear-gradient(135deg, #669fc7, #5a8bb8);
        color: white;
        transform: translateX(2px);
        box-shadow: 0 2px 8px rgba(102, 159, 199, 0.3);
        padding: 10px;
    }

    .file-main:hover .file-icon,
    .file-main:hover .file-name,
    .file-main:hover .file-meta,
    .file-main:hover .file-play-icon {
        color: white;
    }

    .file-actions {
        display: flex;
        align-items: center;
        gap: 5px;
        margin-left: 10px;
    }

    .file-actions .btn {
        opacity: 0.6;
        transition: all 0.3s ease;
        border-radius: 6px;
        padding: 4px 8px;
        font-size: 12px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        border: none;
    }

    .file-actions .btn:hover {
        opacity: 1;
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        padding: 10px;
    }

    .file-actions .btn:active {
        transform: translateY(0);
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        padding: 10px;
    }

    .file-item.active {
        background: #669fc7;
        color: white;
    }

    .file-item.active .file-icon,
    .file-item.active .file-name,
    .file-item.active .file-meta,
    .file-item.active .file-play-icon {
        color: white;
    }

    .file-icon {
        color: #669fc7;
        margin-right: 12px;
        font-size: 16px;
        width: 20px;
        text-align: center;
        transition: all 0.3s ease;
    }

    .file-main:hover .file-icon {
        transform: scale(1.1);
        color: white;
        padding: 10px;
    }

    .file-info {
        flex: 1;
        min-width: 0;
    }

    .file-name {
        font-weight: normal;
        color: #333;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        margin-bottom: 2px;
        font-size: 12px;
    }

    .file-meta {
        font-size: 10px;
        color: #666;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .file-meta i {
        margin-right: 2px;
        color: #669fc7;
    }

    .file-play-icon {
        color: #669fc7;
        font-size: 14px;
        opacity: 0;
        transition: all 0.3s ease;
    }

    .file-main:hover .file-play-icon {
        opacity: 1;
        transform: scale(1.2);
        color: white;
    }

    /* Clean Video Player Area Styling */
    .video-player-area {
        min-height: 500px;
        background: #f0f0f0;
        border: none;
        border-radius: 0;
        position: relative;
        overflow: hidden;
    }

    .no-video-selected {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 500px;
        text-align: center;
        color: #333;
        position: relative;
        z-index: 2;
        background: white;
        border: 1px solid #d4d4d4;
    }

    .no-video-content i {
        color: #669fc7;
        margin-bottom: 20px;
    }

    .no-video-content h3 {
        margin-bottom: 10px;
        color: #333;
        font-weight: normal;
    }

    .no-video-content p {
        color: #666;
        font-size: 14px;
    }

    .video-player-container {
        padding: 0;
        position: relative;
        z-index: 2;
        background: white;
        border: 1px solid #d4d4d4;
        border-radius: 0;
        overflow: hidden;
    }

    .video-info-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 16px;
        background: #669fc7;
        border-bottom: 1px solid #d4d4d4;
        position: relative;
    }

    .video-info-left {
        flex: 1;
        min-width: 0;
    }

    .video-info-left strong {
        display: block;
        color: white;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        font-weight: normal;
        font-size: 14px;
        margin-bottom: 3px;
    }

    .video-info-left span {
        font-size: 11px;
        color: rgba(255, 255, 255, 0.8);
    }

    .video-wrapper {
        background: #000;
        position: relative;
        overflow: hidden;
    }

    #inlineVideoPlayer {
        width: 100%;
        height: auto;
        min-height: 350px;
        max-height: 75vh;
        background: #000;
        position: relative;
        z-index: 2;
        border-radius: 0;
    }

    /* Video Transcription Layout */
    .video-transcription-layout {
        display: flex;
        gap: 0;
        height: 520px;
        margin-top: 0;
        border: 1px solid #d4d4d4;
    }

    .video-wrapper {
        flex: 1;
        min-width: 0;
    }

    .transcription-panel {
        width: 300px;
        background: white;
        border: none;
        border-radius: 0;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        border-left: 1px solid #d4d4d4;
        position: relative;
    }

    .transcription-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 16px;
        background: #669fc7;
        border-bottom: 1px solid #d4d4d4;
        position: relative;
    }

    .transcription-header h5 {
        margin: 0;
        color: white;
        font-size: 13px;
        font-weight: normal;
    }

    .transcription-status {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .status-indicator {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #666;
    }

    .status-indicator.ready {
        background: #666;
    }

    .status-indicator.listening {
        background: white;
        animation: pulse-simple 1.5s infinite;
    }

    .status-indicator.error {
        background: #333;
    }

    @keyframes pulse-simple {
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

    #statusText {
        font-size: 11px;
        color: white;
        font-weight: normal;
    }

    .transcription-content {
        flex: 1;
        padding: 12px;
        overflow-y: auto;
        background: white;
        position: relative;
    }

    .transcription-content::-webkit-scrollbar {
        width: 12px;
    }

    .transcription-content::-webkit-scrollbar-track {
        background: #f0f0f0;
    }

    .transcription-content::-webkit-scrollbar-thumb {
        background: #669fc7;
        border: 2px solid #f0f0f0;
    }

    .transcription-content::-webkit-scrollbar-thumb:hover {
        background: #5a8bb8;
    }

    .no-transcription {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: 100%;
        text-align: center;
        color: #6c757d;
    }

    .no-transcription i {
        margin-bottom: 10px;
        color: #dee2e6;
    }

    .transcript-container {
        max-height: 100%;
        overflow-y: auto;
    }

    .transcript-entry {
        margin-bottom: 8px;
        padding: 8px 12px;
        border-radius: 0;
        font-size: 12px;
        line-height: 1.4;
        position: relative;
        transition: background-color 0.2s ease;
        border-left: 3px solid transparent;
    }

    .transcript-entry.final {
        background: #f8f8f8;
        color: #333;
        border-left-color: #669fc7;
    }

    .transcript-entry.interim {
        background: #f0f0f0;
        color: #666;
        border-left-color: #999;
        font-style: italic;
    }

    .transcript-entry:hover {
        background: #e8f4f8;
    }

    .transcription-controls {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .transcription-controls .btn {
        font-size: 11px;
        padding: 4px 8px;
        border-radius: 2px;
        font-weight: normal;
        transition: background-color 0.2s ease;
        border: 1px solid #d4d4d4;
    }

    .transcription-controls .btn:hover {
        background: #669fc7;
        color: white;
        border-color: #669fc7;
    }

    /* Floating Comments Section */
    .floating-comments-container {
        position: fixed;
        z-index: 9999;
        pointer-events: none;
    }

    .floating-comments-panel {
        background: white;
        border: 2px solid #669fc7;
        border-radius: 8px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        min-width: 320px;
        max-width: 400px;
        max-height: 500px;
        pointer-events: all;
        overflow: hidden;
        backdrop-filter: blur(10px);
        background: rgba(255, 255, 255, 0.95);
    }

    .floating-comments-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 12px;
        background: linear-gradient(135deg, #669fc7 0%, #5a8bb8 100%);
        border-bottom: 1px solid #d4d4d4;
        cursor: move;
        user-select: none;
    }

    .drag-handle {
        display: flex;
        align-items: center;
        flex: 1;
        color: white;
    }

    .drag-handle i.fa-arrows {
        margin-right: 8px;
        opacity: 0.7;
        font-size: 12px;
    }

    .comments-title {
        font-size: 13px;
        font-weight: 500;
        color: white;
    }

    .floating-comments-controls {
        display: flex;
        gap: 4px;
        align-items: center;
    }

    .floating-comments-controls .btn {
        font-size: 10px;
        padding: 2px 6px;
        border-radius: 3px;
        background: rgba(255, 255, 255, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.3);
        color: white;
        transition: all 0.2s ease;
    }

    .floating-comments-controls .btn:hover {
        background: rgba(255, 255, 255, 0.3);
        border-color: rgba(255, 255, 255, 0.5);
        color: white;
        transform: scale(1.05);
    }

    .floating-comments-content {
        max-height: 400px;
        overflow-y: auto;
        background: white;
    }

    .floating-comments-content::-webkit-scrollbar {
        width: 6px;
    }

    .floating-comments-content::-webkit-scrollbar-track {
        background: #f0f0f0;
    }

    .floating-comments-content::-webkit-scrollbar-thumb {
        background: #669fc7;
        border-radius: 3px;
    }

    .floating-comments-content::-webkit-scrollbar-thumb:hover {
        background: #5a8bb8;
    }

    /* Comments Section (Legacy - kept for compatibility) */
    .comments-section {
        background: white;
        border: 1px solid #d4d4d4;
        border-radius: 0;
        margin-top: 10px;
        overflow: hidden;
        display: none;
        /* Hide the old comments section */
    }

    .comments-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 12px;
        background: #669fc7;
        border-bottom: 1px solid #d4d4d4;
    }

    .comments-header h5 {
        margin: 0;
        color: white;
        font-size: 13px;
        font-weight: normal;
    }

    .comments-header .btn {
        font-size: 10px;
        padding: 3px 6px;
        border-radius: 2px;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.3);
        color: white;
    }

    .comments-header .btn:hover {
        background: rgba(255, 255, 255, 0.2);
        border-color: rgba(255, 255, 255, 0.5);
        color: white;
    }

    .add-comment-form {
        background: #f8f8f8;
        border-bottom: 1px solid #d4d4d4;
        padding: 12px;
    }

    .comment-form-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }

    .comment-form-header h6 {
        margin: 0;
        color: #333;
        font-size: 12px;
        font-weight: normal;
    }

    .comment-form-header .btn {
        font-size: 10px;
        padding: 2px 6px;
        border-radius: 2px;
    }

    .form-group {
        margin-bottom: 8px;
    }

    .form-group label {
        font-size: 11px;
        color: #333;
        margin-bottom: 3px;
        display: block;
        font-weight: normal;
    }

    .form-control {
        font-size: 11px;
        padding: 4px 6px;
        border: 1px solid #d4d4d4;
        border-radius: 2px;
        background: white;
    }

    .form-control:focus {
        border-color: #669fc7;
        outline: none;
        box-shadow: 0 0 0 1px #669fc7;
    }

    .form-actions {
        display: flex;
        gap: 6px;
        margin-top: 8px;
    }

    .form-actions .btn {
        font-size: 10px;
        padding: 4px 8px;
        border-radius: 2px;
    }

    .comments-list {
        max-height: 200px;
        overflow-y: auto;
        padding: 8px;
    }

    .comments-list::-webkit-scrollbar {
        width: 8px;
    }

    .comments-list::-webkit-scrollbar-track {
        background: #f0f0f0;
    }

    .comments-list::-webkit-scrollbar-thumb {
        background: #669fc7;
        border: 1px solid #f0f0f0;
    }

    .comments-list::-webkit-scrollbar-thumb:hover {
        background: #5a8bb8;
    }

    .no-comments {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 20px;
        text-align: center;
        color: #666;
    }

    .no-comments i {
        margin-bottom: 8px;
        color: #ccc;
    }

    .no-comments p {
        margin: 0;
        font-size: 11px;
    }

    .loading-comments {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        color: #669fc7;
        font-size: 11px;
    }

    .loading-comments i {
        margin-right: 8px;
    }

    .comment-item {
        margin-bottom: 8px;
        border: 1px solid #e5e5e5;
        border-radius: 0;
        background: white;
        overflow: hidden;
    }

    .comment-item.comment-default {
        border-left: 3px solid #669fc7;
    }

    .comment-item.comment-success {
        border-left: 3px solid #28a745;
    }

    .comment-item.comment-warning {
        border-left: 3px solid #ffc107;
    }

    .comment-item.comment-danger {
        border-left: 3px solid #dc3545;
    }

    .comment-item.comment-info {
        border-left: 3px solid #17a2b8;
    }

    .comment-item.comment-purple {
        border-left: 3px solid #6f42c1;
    }

    .comment-item.comment-pink {
        border-left: 3px solid #e83e8c;
    }

    .comment-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 6px 8px;
        background: #f8f8f8;
        border-bottom: 1px solid #e5e5e5;
    }

    .comment-author {
        font-size: 10px;
        color: #333;
        font-weight: normal;
    }

    .comment-time {
        font-size: 9px;
        color: #666;
    }

    .comment-header .btn {
        font-size: 8px;
        padding: 1px 4px;
        border-radius: 1px;
        background: #dc3545;
        border: none;
        color: white;
    }

    .comment-header .btn:hover {
        background: #c82333;
        color: white;
    }

    .comment-content {
        padding: 8px;
        font-size: 11px;
        line-height: 1.4;
        color: #333;
    }

    .comment-footer {
        padding: 4px 8px;
        background: #f8f8f8;
        border-top: 1px solid #e5e5e5;
    }

    .comment-timestamp {
        font-size: 9px;
        color: #669fc7;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 3px;
    }

    .comment-timestamp:hover {
        color: #5a8bb8;
        text-decoration: underline;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .meeting-header-content {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }

        .meeting-info {
            flex-wrap: wrap;
            gap: 10px;
        }

        .recordings-layout {
            height: auto;
        }

        .recordings-layout .col-md-4,
        .recordings-layout .col-md-8 {
            margin-bottom: 20px;
        }

        .video-info-bar {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }

        .file-item {
            padding: 8px 10px;
        }

        .folder-header {
            padding: 6px 10px;
        }

        .video-transcription-layout {
            flex-direction: column;
            height: auto;
        }

        .transcription-panel {
            width: 100%;
            height: 300px;
            margin-top: 15px;
        }

        .transcription-controls {
            flex-wrap: wrap;
            gap: 4px;
        }

        .transcription-controls .btn {
            font-size: 11px;
            padding: 3px 6px;
        }

        .comments-list {
            max-height: 150px;
        }

        .add-comment-form {
            padding: 8px;
        }

        .form-actions {
            flex-direction: column;
            gap: 4px;
        }

        /* Floating Comments Mobile */
        .floating-comments-panel {
            min-width: 280px;
            max-width: 90vw;
            max-height: 60vh;
        }

        .floating-comments-content {
            max-height: 300px;
        }

        .floating-comments-controls .btn {
            font-size: 11px;
            padding: 3px 6px;
        }
    }

    /* Responsive */
    @media (max-width: 768px) {
        .recording-card {
            margin-bottom: 20px;
        }

        .recording-thumbnail {
            height: 180px;
        }
    }

    /* Animation for cards */
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .recording-card {
        animation: slideIn 0.5s ease-out;
    }

    /* Stagger animation */
    <?php foreach ($recordings as $index => $recording): ?>.recording-card:nth-child(<?= $index + 1 ?>) {
        animation-delay: <?= $index * 0.1 ?>s;
    }

    <?php endforeach;
    ?>

    /* Enhanced Animations */
    .folder-item.expanded .folder-arrow {
        transform: rotate(90deg);
    }

    .folder-content {
        transition: all 0.3s ease;
        overflow: hidden;
    }

    .folder-content.show {
        animation: slideDown 0.3s ease-out;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            max-height: 0;
        }

        to {
            opacity: 1;
            max-height: 1000px;
        }
    }

    /* Enhanced Button Icons */
    .meeting-actions .btn i,
    .folder-actions .btn i,
    .file-actions .btn i {
        transition: all 0.3s ease;
    }

    .meeting-actions .btn:hover i,
    .folder-actions .btn:hover i,
    .file-actions .btn:hover i {
        transform: scale(1.1);
    }

    /* Subtle Pulse Animation for Active Items */
    .file-item.active {
        animation: subtlePulse 2s infinite;
    }

    @keyframes subtlePulse {

        0%,
        100% {
            box-shadow: 0 0 0 0 rgba(102, 159, 199, 0.4);
        }

        50% {
            box-shadow: 0 0 0 4px rgba(102, 159, 199, 0.1);
        }
    }

    /* Enhanced Hover Effects for Better UX */
    .folder-header:hover {
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    }

    .file-item:hover {
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    }

    /* Smooth Transitions for All Interactive Elements */
    .folder-name,
    .folder-count,
    .file-name,
    .file-meta {
        transition: all 0.3s ease;
    }

    /* Enhanced Focus States */
    .meeting-actions .btn:focus,
    .folder-actions .btn:focus,
    .file-actions .btn:focus {
        outline: none;
        box-shadow: 0 0 0 3px rgba(102, 159, 199, 0.3);
    }
</style>