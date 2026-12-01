<?php

use yii\helpers\Html;
use yii\helpers\HtmlPurifier;

?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- STYLES -->
<style>
.meeting-summary {
    background: #f9f9f9;
    padding: 15px;
    margin-bottom: 15px;
    border-left: 5px solid #00a65a;
}

.participant-list {
    max-height: 80vh;
    overflow-y: auto;
}

.participant-card {
    background: #fff;
    margin-bottom: 10px;
    padding: 10px;
    border-radius: 4px;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
}

.crossed-out {
    text-decoration: line-through;
    opacity: 0.6;
}

.equal-height-box {
    display: flex;
    flex-direction: column;
    height: 100%;
}

.panel-body {
    flex-grow: 1;
}

/* New main screen container */
.main-screen {
    position: relative;
    border: 2px solid #3b87ae;
    border-radius: 0px;
    box-shadow: 0 0px 0px rgb(59 135 174);
    background: #000;
    padding: 16px;
    min-height: 400px;
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    justify-content: center;
    align-items: center;
}

/* participant videos inside main screen */
.main-screen .video-container {
    width: 200px;
    height: 150px;
    position: relative;
    cursor: pointer;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.6);
    background: black;
    transition: transform 0.3s ease, z-index 0.3s ease;
    flex-shrink: 0;
}

.main-screen .video-container video {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.main-screen .video-container .overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.4);
    color: white;
    display: flex;
    justify-content: center;
    align-items: center;
    opacity: 0;
    transition: opacity 0.3s;
    font-weight: bold;
    font-size: 1.1em;
    user-select: none;
}

.main-screen .video-container:hover .overlay {
    opacity: 1;
}

.main-screen .video-container.active {
    z-index: 40;
    transform: scale(4);
    box-shadow: 0 0 20px rgba(0, 166, 90, 0.9);
}

/* Recording info box draggable */
.recording-info {
    position: absolute;
    top: 15px;
    left: 15px;
    background-color: rgba(0, 0, 0, 0.85);
    color: white;
    padding: 10px 15px;
    border-radius: 6px;
    z-index: 9999;
    cursor: move;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.7);
    user-select: none;
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: bold;
}

.recording-info i.fa-circle {
    color: #e53935;
    animation: pulse 1.5s infinite;
}

@keyframes pulse {

    0%,
    100% {
        opacity: 1;
    }

    50% {
        opacity: 0.4;
    }
}

/* Buttons container inside main screen */
.main-screen .btn-toolbar {
    position: absolute;
    bottom: 15px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    justify-content: center;
    z-index: 15;
}

.btn i {
    margin-right: 5px;
}
</style>
<style>
.video-container {
    position: relative;
    display: inline-block;
    margin: 5px;
    border: 1px solid #ccc;
    border-radius: 5px;
    overflow: hidden;
}

.video-container video {
    width: 250px;
    height: 180px;
    object-fit: cover;
}

.overlay.top-right {
    position: absolute;
    top: 5px;
    right: 5px;
    display: flex;
    gap: 5px;
    align-items: center;
    background: rgba(0, 0, 0, 0.5);
    padding: 3px 8px;
    border-radius: 4px;
    color: white;
    font-size: 13px;
}

.remove-video {
    background: none;
    border: none;
    color: #fff;
    font-weight: bold;
    cursor: pointer;
    padding: 0;
    margin: 0;
}

.remove-video:hover {
    color: red;
}
</style>

<!-- MEETING INFO -->
<div class="row">
    <div class="col-md-3">
        <div class="meeting-summary panel panel-default equal-height-box" style="height:150px">
            <div class="panel-heading">
                <i class="fa fa-users"></i> <?= Html::encode($this->title) ?>
            </div>
            <div class="panel-body small">
                <p>
                    <strong>Description:</strong> <?= HtmlPurifier::process($meeting['description']) ?><br>
                    <strong>Time:</strong> <?= Yii::$app->formatter->asDatetime($meeting['start_datetime']) ?> -
                    <?= Yii::$app->formatter->asTime($meeting['end_datetime']) ?><br>
                    <strong>Status:</strong>
                    <span
                        class="label label-<?= $meeting['status'] === 'ongoing' ? 'success' : ($meeting['status'] === 'scheduled' ? 'warning' : 'default') ?>">
                        <?= ucfirst($meeting['status']) ?>
                    </span><br>
                    <strong>Room Code:</strong> <code><?= Html::encode($meeting['room_code']) ?></code>
                </p>
            </div>
        </div>
    </div>

    <!-- PARTICIPANTS TABLE -->
    <div class="col-md-9">
        <div class="meeting-summary panel panel-default equal-height-box" style="height:150px;padding:0px;">
            <div class="panel-body participant-list" style="padding: 8px;">
                <?php if (!empty($meeting['members'])): ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover no_items">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Permissions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($meeting['members'] as $member): ?>
                            <?php $highlight = ($member['user_id'] == $userId) ? 'background: #eee' : ''; ?>
                            <tr style="<?= $highlight ?>">
                                <td>
                                    <strong><?= Html::encode($member['name']) ?></strong>
                                    <?php if ($member['user_id'] == $meeting['host_id']): ?>
                                    <span class="label label-success">Host</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= Html::encode($member['email']) ?></td>
                                <td><span
                                        class="label label-info"><?= Html::encode($member['permission_label']) ?></span>
                                </td>
                                <td>
                                    <i
                                        class="fa fa-microphone <?= $member['can_speak'] ? 'text-success' : 'text-danger crossed-out' ?>"></i>
                                    <span
                                        class="<?= $member['can_speak'] ? 'text-success' : 'text-danger' ?>">Speak</span>
                                    &nbsp;

                                    <i
                                        class="fa fa-video-camera <?= $member['can_share_video'] ? 'text-success' : 'text-danger crossed-out' ?>"></i>
                                    <span
                                        class="<?= $member['can_share_video'] ? 'text-success' : 'text-danger' ?>">Video</span>
                                    &nbsp;

                                    <i
                                        class="fa fa-desktop <?= $member['can_share_screen'] ? 'text-success' : 'text-danger crossed-out' ?>"></i>
                                    <span
                                        class="<?= $member['can_share_screen'] ? 'text-success' : 'text-danger' ?>">Screen</span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <p class="text-muted text-center">No participants found.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
    .zoom-controls {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        justify-content: center;
        margin-top: 20px;
    }

    .zoom-controls .zoom-btn {
        position: relative;
        border: none;
        border-radius: 6px;
        padding: 10px 16px;
        font-size: 15px;
        font-weight: 500;
        color: #fff;
        cursor: pointer;
        transition: background-color 0.2s ease, box-shadow 0.2s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-width: 50px;
    }

    .zoom-controls .zoom-btn i {
        font-size: 18px;
    }

    .zoom-controls .btn-label {
        display: none;
        white-space: nowrap;
    }

    .zoom-controls .zoom-btn:hover .btn-label {
        display: inline;
    }

    .zoom-controls .btn-warning {
        background-color: #f0ad4e;
    }

    .zoom-controls .btn-warning:hover {
        background-color: #ec971f;
    }

    .zoom-controls .btn-info {
        background-color: #5bc0de;
    }

    .zoom-controls .btn-info:hover {
        background-color: #31b0d5;
    }

    .zoom-controls .btn-danger {
        background-color: #d9534f;
    }

    .zoom-controls .btn-danger:hover {
        background-color: #c9302c;
    }

    .zoom-controls .btn-secondary {
        background-color: #6c757d;
    }

    .zoom-controls .btn-secondary:hover {
        background-color: #5a6268;
    }

    .zoom-controls .zoom-btn:disabled,
    .zoom-controls .zoom-btn[disabled] {
        background-color: #cccccc;
        cursor: not-allowed;
        color: #666;
        opacity: 0.7;
    }
</style>

