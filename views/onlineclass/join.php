<?php
/** @var array $meeting */
/** @var array $member */

use yii\helpers\Html;
$this->title = 'Join Meeting: ' . $meeting['title'];

$userId = Yii::$app->user->id;
$roomCode = $meeting['room_code'];
$meetingId = $meeting['id'];
$db = Yii::$app->db;

// Get participants directly in view
$participants = $db->createCommand("
    SELECT user_id, peer_id, can_speak, can_share_video 
    FROM meeting_members 
    WHERE meeting_id = :meeting_id AND is_allowed = 1
")->bindValue(':meeting_id', $meetingId)->queryAll();
?>

<h2><?= Html::encode($meeting['title']) ?></h2>
<p><?= Html::encode($meeting['description']) ?></p>

<video id="local-video" autoplay muted playsinline style="width: 300px; border: 2px solid green;"></video>
<div id="remote-videos" style="display: flex; flex-wrap: wrap;"></div>

<script src="https://unpkg.com/peerjs@1.4.7/dist/peerjs.min.js"></script>
<script>
const localVideo = document.getElementById('local-video');
const remoteContainer = document.getElementById('remote-videos');
let localStream;
const peers = {};
const roomCode = "<?= $roomCode ?>";
const userId = "<?= $userId ?>";

// Participants directly from PHP
const participants = <?= json_encode($participants) ?>;

// Initialize PeerJS
const peer = new Peer();

// Start camera if allowed
<?php if ($member['can_share_video']): ?>
navigator.mediaDevices.getUserMedia({ video: true, audio: <?= $member['can_speak'] ? 'true' : 'false' ?> })
    .then(stream => {
        localStream = stream;
        localVideo.srcObject = stream;
    })
    .catch(err => alert('Camera/Mic error: ' + err));
<?php endif; ?>

peer.on('open', function(peerId) {
    console.log('My Peer ID: ' + peerId);

    // Register peer ID via inline POST (same page)
    fetch('', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `room_code=${roomCode}&peer_id=${peerId}&action=register`
    });

    // Connect to other participants
    participants.forEach(p => {
        if (p.user_id != userId && p.peer_id && !(p.peer_id in peers)) {
            // Call the participant peer
            const call = peer.call(p.peer_id, localStream);
            
            // Handle the incoming stream when the other user connects
            call.on('stream', function(stream) {
                addRemoteVideo(p.peer_id, stream);
            });

            // Handle call closure
            call.on('close', function() {
                removeRemoteVideo(p.peer_id);
            });

            peers[p.peer_id] = call;
        }
    });
});

peer.on('call', function(call) {
    console.log("Incoming call from: " + call.peer);
    
    // Answer the call and provide the local stream
    call.answer(localStream);
    
    // When the remote user sends their stream, add it
    call.on('stream', function(stream) {
        addRemoteVideo(call.peer, stream);
    });

    call.on('close', function() {
        removeRemoteVideo(call.peer);
    });

    peers[call.peer] = call;
});

function addRemoteVideo(peerId, stream) {
    if (document.getElementById('remote-' + peerId)) return;

    const video = document.createElement('video');
    video.id = 'remote-' + peerId;
    video.srcObject = stream;
    video.autoplay = true;
    video.playsInline = true;
    video.style.width = '300px';
    video.style.border = '2px solid blue';
    
    remoteContainer.appendChild(video);
}

function removeRemoteVideo(peerId) {
    const video = document.getElementById('remote-' + peerId);
    if (video) {
        video.srcObject.getTracks().forEach(track => track.stop());
        video.remove();
    }
}
</script>

<?php
// Handle inline peer ID registration (on post)
if (Yii::$app->request->isPost && Yii::$app->request->post('action') === 'register') {
    $peerId = Yii::$app->request->post('peer_id');
    $roomCode = Yii::$app->request->post('room_code');

    $meeting = $db->createCommand("SELECT id FROM meetings WHERE room_code = :code")
        ->bindValue(':code', $roomCode)
        ->queryOne();

    if ($meeting) {
        $db->createCommand("
            UPDATE meeting_members 
            SET peer_id = :peer_id, joined_at = NOW() 
            WHERE meeting_id = :meeting_id AND user_id = :user_id
        ")->bindValues([
            ':peer_id' => $peerId,
            ':meeting_id' => $meeting['id'],
            ':user_id' => Yii::$app->user->id
        ])->execute();

        $db->createCommand("
            INSERT INTO meeting_logs (meeting_id, user_id, action, timestamp) 
            VALUES (:meeting_id, :user_id, 'joined', NOW())
        ")->bindValues([
            ':meeting_id' => $meeting['id'],
            ':user_id' => Yii::$app->user->id
        ])->execute();
    }

    Yii::$app->end(); // stop rendering rest of page
}
?>
