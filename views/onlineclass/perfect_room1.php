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
/* --- Updated Video Grid and Container Styling --- */

.video-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 12px;
    margin-top: 20px;
}

.video-container {
    position: relative;
    cursor: pointer;
    border: 2px solid #ddd;
    border-radius: 12px;
    overflow: hidden;
    background: #000;
    aspect-ratio: 16 / 9;  /* Keep a consistent video aspect ratio */
    transition: transform 0.3s ease, border-color 0.3s ease;
    box-shadow: 0 2px 6px rgba(0,0,0,0.15);
}

.video-container video {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    border-radius: 12px;
}

.video-container:hover {
    border-color: #3c8dbc;  /* Highlight border on hover */
    box-shadow: 0 4px 12px rgba(60, 141, 188, 0.5);
}

.video-container.active {
    z-index: 20;
    transform: scale(1.25);
    border-color: #007bff;
    box-shadow: 0 6px 18px rgba(0, 123, 255, 0.7);
    grid-column: span 2;  /* Make active video span two columns for emphasis */
}

.video-container .overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    padding: 6px 10px;
    background: rgba(0, 0, 0, 0.6);
    color: white;
    font-size: 0.85rem;
    font-weight: 600;
    display: flex;
    justify-content: space-between;
    align-items: center;
    opacity: 0;
    transition: opacity 0.25s ease;
    border-bottom-left-radius: 12px;
    border-bottom-right-radius: 12px;
}

.video-container:hover .overlay,
.video-container.active .overlay {
    opacity: 1;
}

.video-container .overlay button {
    background: #d9534f;
    border: none;
    color: #fff;
    font-size: 0.75rem;
    padding: 4px 8px;
    border-radius: 4px;
    cursor: pointer;
    transition: background 0.2s ease;
}

.video-container .overlay button:hover {
    background: #c9302c;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .video-grid {
        grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
        gap: 8px;
    }

    .video-container.active {
        transform: scale(1.15);
        grid-column: span 1;
    }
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
                    <?php if ($meeting['host_id'] == $userId): ?>
                        <button id="muteAll" class="btn btn-danger">
                            <i class="fa fa-volume-off"></i> Mute All
                        </button>
                    <?php endif; ?>
                </div>

                <div id="videoGrid" class="video-grid">
                    <div class="video-container active" id="video_local">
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
$isHost = $meeting['host_id'] == $userId ? 'true' : 'false';
?>
<script src="https://cdn.jsdelivr.net/npm/peerjs@1.3.1/dist/peerjs.min.js"></script>
<script>
const csrfToken = '<?= $csrfToken ?>';
const room = "<?= $roomCode ?>";
const isHost = <?= $isHost ?>;
const canShareVideo = <?= $canShareVideo ? 'true' : 'false' ?>;
const canSpeak = <?= $canSpeak ? 'true' : 'false' ?>;
const canShareScreen = <?= $canShareScreen ? 'true' : 'false' ?>;

const localVideo = document.getElementById('localVideo');
const videoGrid = document.getElementById('videoGrid');

let localStream;
let pollingInterval;
const connectedPeers = new Map();

const peer = new Peer({
    config: {
        iceServers: [{ urls: 'stun:stun.l.google.com:19302' }]
    }
});

peer.on('open', id => {
    fetch('index.php?r=onlineclass/registerpeer', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrfToken },
        body: JSON.stringify({ room: room, peer_id: id }),
        credentials: 'same-origin'
    });
});

peer.on('call', call => {
    call.answer(localStream);
    call.on('stream', stream => {
        addRemoteVideo(call.peer, stream);
    });
    call.on('close', () => removeVideo(call.peer));
});

function fetchPeersAndConnect(myId) {
    fetch(`index.php?r=onlineclass/peers&room=${room}`, {
        headers: { 'X-CSRF-Token': csrfToken },
        credentials: 'same-origin'
    })
    .then(res => res.json())
    .then(peers => {
        peers.filter(pid => pid !== myId && !connectedPeers.has(pid)).forEach(pid => {
            const call = peer.call(pid, localStream);
            connectedPeers.set(pid, call);
            call.on('stream', stream => addRemoteVideo(pid, stream));
            call.on('close', () => removeVideo(pid));
        });
    });
}

function addRemoteVideo(peerId, stream) {
    if (document.getElementById(`video_${peerId}`)) return;

    const container = document.createElement('div');
    container.className = 'video-container';
    container.id = `video_${peerId}`;

    const video = document.createElement('video');
    video.srcObject = stream;
    video.autoplay = true;
    video.playsInline = true;

    video.onpause = () => removeVideo(peerId);
    video.onended = () => removeVideo(peerId);

    const overlay = document.createElement('div');
    overlay.className = 'overlay';
    overlay.innerHTML = isHost ? `Participant <button onclick="removeParticipant('${peerId}')" class='btn btn-xs btn-danger'>Remove</button>` : 'Participant';

    container.appendChild(video);
    container.appendChild(overlay);
    videoGrid.appendChild(container);

    attachZoomEvents();
}

function removeVideo(peerId) {
    const container = document.getElementById(`video_${peerId}`);
    if (container) container.remove();
    connectedPeers.delete(peerId);
}

function attachZoomEvents() {
    const all = document.querySelectorAll('.video-container');
    all.forEach(el => {
        el.onclick = () => {
            all.forEach(v => v.classList.remove('active'));
            el.classList.add('active');
        };
    });
}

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

document.getElementById('muteMic').addEventListener('click', () => {
    if (!localStream) return;
    const track = localStream.getAudioTracks()[0];
    if (track) track.enabled = !track.enabled;
});

document.getElementById('shareScreen')?.addEventListener('click', async () => {
    try {
        const screenStream = await navigator.mediaDevices.getDisplayMedia({ video: true });
        const screenTrack = screenStream.getVideoTracks()[0];

        localVideo.srcObject = screenStream;

        screenTrack.onended = async () => {
            const newStream = await navigator.mediaDevices.getUserMedia({ video: true, audio: canSpeak });
            localVideo.srcObject = newStream;
            localStream = newStream;
        };
    } catch (err) {
        console.error("Screen share error", err);
    }
});

// Host-only: mute all
document.getElementById('muteAll')?.addEventListener('click', () => {
    fetch('index.php?r=onlineclass/muteall', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrfToken },
        body: JSON.stringify({ room }),
        credentials: 'same-origin'
    }).then(() => {
        alert("All participants muted.");
    });
});

// Host-only: remove participant
function removeParticipant(peerId) {
    if (!confirm("Are you sure you want to remove this participant?")) return;

    fetch('index.php?r=onlineclass/removeparticipant', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrfToken },
        body: JSON.stringify({ room, peer_id: peerId }),
        credentials: 'same-origin'
    }).then(() => {
        removeVideo(peerId);
    });
}
</script>
