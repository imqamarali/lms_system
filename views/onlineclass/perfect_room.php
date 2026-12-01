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
        box-shadow: 0 1px 2px rgba(0,0,0,0.05);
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

    /* Video Grid */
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
                    <strong>Time:</strong> <?= Yii::$app->formatter->asDatetime($meeting['start_datetime']) ?> - <?= Yii::$app->formatter->asTime($meeting['end_datetime']) ?><br>
                    <strong>Status:</strong>
                    <span class="label label-<?= $meeting['status'] === 'ongoing' ? 'success' : ($meeting['status'] === 'scheduled' ? 'warning' : 'default') ?>">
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
                                <tr><th>Name</th><th>Email</th><th>Role</th><th>Permissions</th></tr>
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
                                        <td><span class="label label-info"><?= Html::encode($member['permission_label']) ?></span></td>
                                        <td>
                                            <i class="fa fa-microphone <?= $member['can_speak'] ? 'text-success' : 'text-danger crossed-out' ?>"></i>
                                            <span class="<?= $member['can_speak'] ? 'text-success' : 'text-danger' ?>">Speak</span> &nbsp;

                                            <i class="fa fa-video-camera <?= $member['can_share_video'] ? 'text-success' : 'text-danger crossed-out' ?>"></i>
                                            <span class="<?= $member['can_share_video'] ? 'text-success' : 'text-danger' ?>">Video</span> &nbsp;

                                            <i class="fa fa-desktop <?= $member['can_share_screen'] ? 'text-success' : 'text-danger crossed-out' ?>"></i>
                                            <span class="<?= $member['can_share_screen'] ? 'text-success' : 'text-danger' ?>">Screen</span>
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
            <div class="panel-body">
                <div class="text-center" style="margin-bottom: 15px;">
                    <button id="startVideo" class="btn btn-success" <?= !$canShareVideo ? 'disabled' : '' ?>>
                        <i class="fa fa-video-camera"></i> Start Video
                    </button>
                    <button id="muteMic" class="btn btn-warning" <?= !$canSpeak ? 'disabled' : '' ?>>
                        <i class="fa fa-microphone"></i> Toggle Mic
                    </button>
                    <button id="shareScreen" class="btn btn-info" <?= !$canShareScreen ? 'disabled' : '' ?>>
                        <i class="fa fa-desktop"></i> Share Screen
                    </button>
                </div>

                <!-- Video Grid -->
                <div id="videoGrid" class="video-grid">
                    <!-- Local video container -->
                    <div class="video-container" id="myVideoContainer">
                        <video id="localVideo" autoplay muted playsinline></video>
                        <div class="overlay">You</div>
                    </div>
                </div>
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

const localVideo = document.getElementById('localVideo');
const videoGrid = document.getElementById('videoGrid');
let localStream;
let pollingInterval;
const connectedPeers = new Set();

const peer = new Peer({
    config: {
        iceServers: [{ urls: 'stun:stun.l.google.com:19302' }]
    }
});

// Register peer
peer.on('open', (id) => {
    fetch('index.php?r=onlineclass/registerpeer', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-Token': csrfToken
        },
        body: JSON.stringify({ room: room, peer_id: id }),
        credentials: 'same-origin'
    });
});

// Answer incoming calls
peer.on('call', (call) => {
    call.answer(localStream);
    call.on('stream', (remoteStream) => {
        addRemoteVideo(call.peer, remoteStream);
    });
});

function fetchPeersAndConnect(myId) {
    fetch('index.php?r=onlineclass/peers&room=' + encodeURIComponent(room), {
        method: 'GET',
        headers: { 'X-CSRF-Token': csrfToken },
        credentials: 'same-origin'
    })
    .then(res => res.json())
    .then(peers => {
        peers.filter(p => p !== myId && !connectedPeers.has(p)).forEach(otherPeer => {
            const call = peer.call(otherPeer, localStream);
            connectedPeers.add(otherPeer);
            call.on('stream', stream => {
                addRemoteVideo(otherPeer, stream);
            });
            call.on('close', () => {
                removeVideo(otherPeer);
                connectedPeers.delete(otherPeer);
            });
        });
    });
}

// Add a remote video element dynamically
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
    const element = document.getElementById('video_' + peerId);
    if (element) element.remove();
}

// Zoom functionality
function attachZoomEvents() {
    const allVideos = document.querySelectorAll('.video-container');
    allVideos.forEach(vc => {
        vc.onclick = () => {
            allVideos.forEach(v => v.classList.remove('active'));
            vc.classList.add('active');
        };
    });
}

// Toggle mic
document.getElementById('muteMic').addEventListener('click', () => {
    if (!canSpeak || !localStream) return;
    const track = localStream.getAudioTracks()[0];
    if (track) track.enabled = !track.enabled;
});

// Start video
document.getElementById('startVideo').addEventListener('click', async () => {
    try {
        localStream = await navigator.mediaDevices.getUserMedia({
            video: { width: { max: 640 }, height: { max: 360 } },
            audio: canSpeak
        });

        localVideo.srcObject = localStream;

        if (!pollingInterval) {
            pollingInterval = setInterval(() => {
                if (peer.id) fetchPeersAndConnect(peer.id);
            }, 3000);
        }
    } catch (err) {
        alert("Camera/mic access denied: " + err.message);
    }
});

// Share screen
document.getElementById('shareScreen').addEventListener('click', async () => {
    if (!canShareScreen) return;
    try {
        const screenStream = await navigator.mediaDevices.getDisplayMedia({ video: true });
        const screenTrack = screenStream.getVideoTracks()[0];

        const sender = peer.connections?.[Object.keys(peer.connections)[0]]?.[0]?.peerConnection
            .getSenders().find(s => s.track.kind === 'video');

        if (sender) {
            sender.replaceTrack(screenTrack);
        }

        localVideo.srcObject = screenStream;

        screenTrack.onended = async () => {
            if (canShareVideo) {
                const newStream = await navigator.mediaDevices.getUserMedia({ video: true, audio: canSpeak });
                localStream = newStream;
                localVideo.srcObject = newStream;
                if (sender) sender.replaceTrack(newStream.getVideoTracks()[0]);
            }
        };
    } catch (err) {
        console.error('Screen share error:', err);
    }
});
</script>
