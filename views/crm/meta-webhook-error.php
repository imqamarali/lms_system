<?php

/**
 * @var int $statusCode
 * @var string $title
 * @var string $message
 * @var string|null $hint
 * @var string $requestId
 */

use yii\helpers\Url;

$callbackUrl = Url::to(['crm/meta-webhook'], true);
$sampleToken = (require \Yii::getAlias('@app/config/secrets.php'))['metaVerifyToken'];
$sampleChallenge = '123456';
?>
<style>
    body {
        font-family: Arial, Helvetica, sans-serif;
        background: #f7f9fc;
        color: #1f2933;
        margin: 0;
        padding: 40px 15px;
    }

    .container {
        max-width: 680px;
        margin: 0 auto;
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08);
        padding: 32px;
        border: 1px solid #e5e7eb;
    }

    h1 {
        font-size: 22px;
        margin: 0 0 12px;
        color: #0b4892;
    }

    .status {
        display: inline-block;
        background: #0b4892;
        color: #fff;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 12px;
        margin-bottom: 18px;
    }

    p {
        line-height: 1.6;
        margin: 0 0 14px;
    }

    .hint {
        background: #f0f4ff;
        border-left: 4px solid #0b4892;
        padding: 12px 14px;
        border-radius: 6px;
        margin-top: 12px;
        color: #0b4892;
        font-size: 14px;
    }

    .meta {
        margin-top: 20px;
        font-size: 12px;
        color: #6b7280;
    }

    code {
        background: #f3f4f6;
        border-radius: 4px;
        padding: 2px 4px;
        font-size: 13px;
    }
</style>

<div class="container">
    <span class="status">HTTP <?= (int) $statusCode ?></span>
    <h1><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h1>
    <p><?= nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8')) ?></p>
    <?php if (!empty($hint)): ?>
        <div class="hint">
            <?= nl2br(htmlspecialchars($hint, ENT_QUOTES, 'UTF-8')) ?>
        </div>
    <?php endif; ?>
    <div class="hint" style="margin-top:18px;">
        <strong>Manual verification test:</strong><br>
        <code>curl -G '<?= htmlspecialchars($callbackUrl, ENT_QUOTES, 'UTF-8') ?>' \
            --data-urlencode 'hub.mode=subscribe' \
            --data-urlencode 'hub.verify_token=<?= htmlspecialchars($sampleToken, ENT_QUOTES, 'UTF-8') ?>' \
            --data-urlencode 'hub.challenge=<?= htmlspecialchars($sampleChallenge, ENT_QUOTES, 'UTF-8') ?>'</code>
        <p style="margin-top:8px;">Replace <code><?= htmlspecialchars($sampleToken, ENT_QUOTES, 'UTF-8') ?></code> with
            the verify token saved in <em>Configuration → API Integrations → Meta Leads</em>. A successful call echoes
            the challenge string.</p>
    </div>
    <div class="meta">
        Request reference: <code><?= htmlspecialchars($requestId, ENT_QUOTES, 'UTF-8') ?></code>
    </div>
</div>