<?php

use yii\helpers\Html;
use yii\helpers\HtmlPurifier;

$this->title = 'Meeting Room - ' . Html::encode($meeting['title']);

$canSpeak = false;
$canShareVideo = false;
$canShareScreen = false;
$userId = Yii::$app->user->id;

foreach ($meeting['members'] as $m) {
    if ($m['user_id'] == $userId) {
        $canSpeak = $m['can_speak'] == "1";
        $canShareVideo = $m['can_share_video'] == "1";
        $canShareScreen = $m['can_share_screen'] == "1";
        break;
    }
}
?>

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

    .video-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 10px;
        margin-top: 20px;
    }

    .video-container {
        position: relative;
        cursor: pointer;
        border: 1px solid #ccc;
        border-radius: 8px;
        overflow: hidden;
        transition: transform 0.3s ease, z-index 0.3s ease;
        background: black;
    }

    .video-container video {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .video-container .overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        color: white;
        display: flex;
        justify-content: center;
        align-items: center;
        opacity: 0;
        transition: opacity 0.3s;
    }

    .video-container:hover .overlay {
        opacity: 1;
    }

    .video-container.active {
        z-index: 10;
        transform: scale(1.2);
        box-shadow: 0 0 20px rgba(0, 166, 90, 0.7);
    }

    .btn i {
        margin-right: 5px;
    }

    .recording-info {
        position: fixed;
        top: 20px;
        left: 20px;
        background-color: rgba(0, 0, 0, 0.75);
        color: white;
        padding: 10px 15px;
        border-radius: 5px;
        z-index: 9999;
        cursor: move;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
        user-select: none;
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

<!-- LIVE VIDEO UI -->
<div class="row" style="margin-top: 25px;">
    <div class="col-md-12">
        <div class="panel panel-info equal-height-box">
            <div class="panel-heading">
                <i class="fa fa-video-camera"></i> Live Meeting Interface
            </div>
            <div class="panel-body" style="position: relative;">

                <div class="recording-info" id="recordingInfo" style="display:none;">
                    <i class="fa fa-circle text-danger"></i> Recording... <span id="recordingDuration">00:00</span>
                </div>

                <!-- Action Buttons -->
                <div class="text-center btn-toolbar"
                    style="gap: 10px; margin-bottom: 20px; flex-wrap: wrap; justify-content: center;">

                    <button id="muteMic" class="btn btn-warning" <?= !$canSpeak ? 'disabled' : '' ?>>
                        <i class="fa fa-microphone-slash"></i> Toggle Mic
                    </button>

                    <button id="shareScreen" class="btn btn-info" <?= !$canShareScreen ? 'disabled' : '' ?>>
                        <i class="fa fa-share-square"></i> Share Screen
                    </button>

                    <button id="startRecordingBtn" class="btn btn-danger">
                        <i class="fa fa-circle"></i> Record
                    </button>

                    <button id="stopRecordingBtn" class="btn btn-secondary" disabled>
                        <i class="fa fa-stop-circle"></i> Stop
                    </button>
                </div>

                <!-- Video Grid -->
                <div id="videoGrid" class="video-grid"></div>
            </div>
        </div>
    </div>
</div>

<?php
$roomCode = Html::encode($meeting['room_code']);
$csrfToken = Yii::$app->request->getCsrfToken();
?>

<script src="https://cdn.jsdelivr.net/npm/peerjs@1.3.1/dist/peerjs.min.js"></script>
<script>
    const csrfToken = '<?= $csrfToken ?>';
    const room = "<?= $roomCode ?>";
    const canShareVideo = <?= $canShareVideo ? 'true' : 'false' ?>;
    const canSpeak = <?= $canSpeak ? 'true' : 'false' ?>;
    const canShareScreen = <?= $canShareScreen ? 'true' : 'false' ?>;

    let localStream;
    let mediaRecorder;
    let recordedChunks = [];
    let recordingStartTime;
    let recordingInterval;
    let pollingInterval;
    let peerId;
    const connectedPeers = new Set();
    const videoGrid = document.getElementById('videoGrid');

    const peer = new Peer({
        config: {
            iceServers: [{
                urls: 'stun:stun.l.google.com:19302'
            }]
        }
    });

    peer.on('open', (id) => {
        peerId = id;
        fetch('index.php?r=onlineclass/registerpeer', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': csrfToken
            },
            body: JSON.stringify({
                room: room,
                peer_id: id
            }),
            credentials: 'same-origin'
        });
    });

    peer.on('call', (call) => {
        call.answer(localStream);
        call.on('stream', (remoteStream) => {
            addRemoteVideo(call.peer, remoteStream);
        });
    });

    function fetchPeersAndConnect() {
        fetch('index.php?r=onlineclass/peers&room=' + encodeURIComponent(room), {
                method: 'GET',
                headers: {
                    'X-CSRF-Token': csrfToken
                },
                credentials: 'same-origin'
            })
            .then(res => res.json())
            .then(peers => {
                peers.filter(p => p !== peerId && !connectedPeers.has(p)).forEach(otherPeer => {
                    const call = peer.call(otherPeer, localStream);
                    connectedPeers.add(otherPeer);
                    call.on('stream', stream => addRemoteVideo(otherPeer, stream));
                    call.on('close', () => {
                        removeVideo(otherPeer);
                        connectedPeers.delete(otherPeer);
                    });
                });
            });
    }

    function addRemoteVideo(peerId, stream) {
        if (document.getElementById('video_' + peerId)) return;
        const container = document.createElement('div');
        container.classList.add('video-container');
        container.id = 'video_' + peerId;

        const video = document.createElement('video');
        video.srcObject = stream;
        video.autoplay = true;
        video.playsInline = true;

        const overlay = document.createElement('div');
        overlay.className = 'overlay';
        overlay.innerText = 'Participant';

        container.appendChild(video);
        container.appendChild(overlay);
        videoGrid.appendChild(container);

        attachZoomEvents();
    }

    function removeVideo(peerId) {
        const el = document.getElementById('video_' + peerId);
        if (el) el.remove();
    }

    function attachZoomEvents() {
        document.querySelectorAll('.video-container').forEach(vc => {
            vc.onclick = (e) => {
                e.stopPropagation();
                document.querySelectorAll('.video-container').forEach(v => v.classList.remove('active'));
                vc.classList.add('active');
            };
        });
    }

    document.addEventListener('click', () => {
        document.querySelectorAll('.video-container.active').forEach(el => el.classList.remove('active'));
    });

    document.getElementById('muteMic').addEventListener('click', () => {
        if (!canSpeak || !localStream) return;
        const track = localStream.getAudioTracks()[0];
        if (track) track.enabled = !track.enabled;
    });

    document.getElementById('shareScreen').addEventListener('click', async () => {
        if (!canShareScreen) return;
        try {
            const screenStream = await navigator.mediaDevices.getDisplayMedia({
                video: true
            });
            const screenTrack = screenStream.getVideoTracks()[0];

            for (const connections of Object.values(peer.connections)) {
                connections.forEach(conn => {
                    const sender = conn.peerConnection.getSenders().find(s => s.track.kind === 'video');
                    if (sender) sender.replaceTrack(screenTrack);
                });
            }

            screenTrack.onended = async () => {
                if (canShareVideo) {
                    const newStream = await navigator.mediaDevices.getUserMedia({
                        video: true,
                        audio: canSpeak
                    });
                    localStream = newStream;
                    updateLocalVideo(newStream);
                }
            };

            updateLocalVideo(screenStream);
        } catch (err) {
            console.error('Screen share error:', err);
        }
    });

    function updateLocalVideo(stream) {
        let myContainer = document.getElementById('video_' + peerId);
        if (!myContainer) {
            myContainer = document.createElement('div');
            myContainer.classList.add('video-container');
            myContainer.id = 'video_' + peerId;

            const overlay = document.createElement('div');
            overlay.className = 'overlay';
            overlay.innerText = 'You';
            myContainer.appendChild(overlay);
            videoGrid.appendChild(myContainer);
        }
        let video = myContainer.querySelector('video');
        if (!video) {
            video = document.createElement('video');
            video.autoplay = true;
            video.muted = true;
            video.playsInline = true;
            myContainer.insertBefore(video, myContainer.firstChild);
        }
        video.srcObject = stream;
        attachZoomEvents();
    }

    async function startVideo() {
        try {
            localStream = await navigator.mediaDevices.getUserMedia({
                video: {
                    width: {
                        max: 640
                    },
                    height: {
                        max: 360
                    }
                },
                audio: canSpeak
            });
            updateLocalVideo(localStream);
            if (!pollingInterval) {
                pollingInterval = setInterval(fetchPeersAndConnect, 3000);
            }
        } catch (err) {
            alert("Camera/mic access denied: " + err.message);
        }
    }

    // Auto-start video on page load
    window.addEventListener('load', startVideo);

    // --- RECORDING ---
    document.getElementById('startRecordingBtn').onclick = function() {
        if (!localStream) {
            alert("Start your video first.");
            return;
        }
        recordedChunks = [];
        mediaRecorder = new MediaRecorder(localStream);
        mediaRecorder.ondataavailable = e => {
            if (e.data.size > 0) recordedChunks.push(e.data);
        };
        mediaRecorder.onstop = uploadRecording;
        mediaRecorder.start();
        recordingStartTime = Date.now();
        document.getElementById('recordingInfo').style.display = 'block';
        recordingInterval = setInterval(updateRecordingDuration, 1000);
        this.disabled = true;
        document.getElementById('stopRecordingBtn').disabled = false;
    };

    document.getElementById('stopRecordingBtn').onclick = function() {
        if (mediaRecorder && mediaRecorder.state !== 'inactive') {
            mediaRecorder.stop();
            clearInterval(recordingInterval);
            document.getElementById('recordingInfo').style.display = 'none';
            this.disabled = true;
            document.getElementById('startRecordingBtn').disabled = false;
        }
    };

    function updateRecordingDuration() {
        const seconds = Math.floor((Date.now() - recordingStartTime) / 1000);
        const m = String(Math.floor(seconds / 60)).padStart(2, '0');
        const s = String(seconds % 60).padStart(2, '0');
        document.getElementById('recordingDuration').textContent = `${m}:${s}`;
    }

    function uploadRecording() {
        const blob = new Blob(recordedChunks, {
            type: 'video/mp4'
        });
        const formData = new FormData();
        formData.append('recording', blob, 'meeting_' + Date.now() + '.mp4');
        formData.append('_csrf', csrfToken);
        formData.append('room', room);

        fetch('index.php?r=onlineclass/uploadrecording', {
                method: 'POST',
                body: formData,
                credentials: 'same-origin'
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert("Recording uploaded successfully.");
                } else {
                    alert("Upload failed: " + (data.error || "Unknown error"));
                }
            })
            .catch(err => alert("Upload error: " + err.message));
    }
</script>
<script>
    function makeElementDraggable(el) {
        let offsetX = 0,
            offsetY = 0,
            startX = 0,
            startY = 0;

        el.onmousedown = function(e) {
            e.preventDefault();
            startX = e.clientX;
            startY = e.clientY;
            document.onmouseup = closeDragElement;
            document.onmousemove = elementDrag;
        };

        function elementDrag(e) {
            offsetX = startX - e.clientX;
            offsetY = startY - e.clientY;
            startX = e.clientX;
            startY = e.clientY;
            el.style.top = (el.offsetTop - offsetY) + "px";
            el.style.left = (el.offsetLeft - offsetX) + "px";
        }

        function closeDragElement() {
            document.onmouseup = null;
            document.onmousemove = null;
        }
    }

    makeElementDraggable(document.getElementById("recordingInfo"));
</script>