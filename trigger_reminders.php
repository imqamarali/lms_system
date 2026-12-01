<?php
require __DIR__ . '/db.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if (!isset($conn) || !($conn instanceof mysqli)) {
    throw new RuntimeException('Database connection `$conn` not initialized in db.php');
}

$conn->set_charset('utf8mb4');

function json_response(array $payload): void
{
    header('Content-Type: application/json');
    echo json_encode($payload);
}

function is_valid_email(?string $email): bool
{
    if ($email === null) {
        return false;
    }

    $email = trim($email);

    return $email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL);
}

function normalize_phone(?string $phone): ?string
{
    if ($phone === null) {
        return null;
    }

    $digits = preg_replace('/\D+/', '', $phone);

    if ($digits === '') {
        return null;
    }

    if (strlen($digits) < 10) {
        return null;
    }

    $lastTen = substr($digits, -10);

    return '92' . $lastTen;
}

function log_message(mysqli $conn, string $title, int $mid, int $memid, string $contact, string $status): void
{
    $stmt = $conn->prepare(
        "INSERT INTO sent_msg_email (title, mid, memid, phone_email, date, status) VALUES (?, ?, ?, ?, CURDATE(), ?)"
    );
    if ($stmt === false) {
        return;
    }

    $stmt->bind_param(
        'siiss',
        $title,
        $mid,
        $memid,
        $contact,
        $status
    );

    $stmt->execute();
    $stmt->close();
}

function Broadcast_email(
    string $to_mail,
    string $to_name,
    string $subject,
    string $body,
    string $message = '',
    int $memberId = 0,
    int $membershipId = 0
): array {
    global $conn;

    $endpoint = 'https://faisaltown.com.pk:443/email_helper/index.php';

    $postData = [
        'send_mail' => true,
        'to_mail'   => $to_mail,
        'to_name'   => $to_name,
        'subject'   => $subject,
        'body'      => $body,
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $endpoint);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_VERBOSE, true);

    ob_start();
    $response = curl_exec($ch);
    $debugOutput = ob_get_clean();
    $error = curl_error($ch);
    curl_close($ch);

    $logBody = $message !== '' ? $message : $body;

    $logFile = __DIR__ . '/runtime/email_api_debug.log';
    @file_put_contents(
        $logFile,
        sprintf(
            "=== CURL RESPONSE ===\n%s\n=== CURL DEBUG ===\n%s\n=== ERROR ===\n%s\n\n",
            (string) $response,
            (string) $debugOutput,
            (string) $error
        ),
        FILE_APPEND
    );

    if ($error !== '') {
        log_message($conn, $logBody . ' cURL Error: ' . $error, $memberId, $membershipId, $to_mail, 'Failed');

        return [
            'status'  => 'error',
            'message' => 'cURL Error: ' . $error,
        ];
    }

    $cleaned = trim((string) $response);
    $decoded = json_decode($cleaned, true);

    if ($cleaned !== '' && (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded))) {
        log_message($conn, $logBody, $memberId, $membershipId, $to_mail, 'Sent');

        return [
            'status'  => 'success',
            'message' => 'Email assumed sent based on non-empty response.',
        ];
    }

    log_message($conn, $logBody, $memberId, $membershipId, $to_mail, 'Sent');

    return is_array($decoded) ? $decoded : ['status' => 'success'];
}

function Send_text_msg(string $mobile, string $message, int $membershipId = 0, int $memberId = 0): bool
{
    global $conn;

    $normalized = normalize_phone($mobile);

    if ($normalized === null) {
        return false;
    }

    try {
        $client = new SoapClient(
            'https://cbs.zong.com.pk/reachcwsv2/corporatesms.svc?wsdl',
            [
                'trace'      => 1,
                'exceptions' => true,
            ]
        );

        $result = $client->QuickSMS([
            'obj_QuickSMS' => [
                'loginId'            => (require __DIR__ . '/config/secrets.php')['smsLoginId'],
                'loginPassword'      => (require __DIR__ . '/config/secrets.php')['smsLoginPassword'],
                'Destination'        => $normalized,
                'Mask'               => 'Faisal Town',
                'Message'            => $message,
                'UniCode'            => '0',
                'ShortCodePrefered'  => 'n',
            ],
        ]);
    } catch (Throwable $e) {
        log_message($conn, $message . ' Soap Error: ' . $e->getMessage(), $memberId, $membershipId, $normalized, 'Failed');

        return false;
    }

    $resultSms = $result->QuickSMSResult ?? '';
    $parts = explode(' ', (string) $resultSms);
    $first = $parts[0] ?? '';
    $second = $parts[1] ?? '';

    $status = ($first === 'Submitted' && $second === 'Successfully') ? 'Sent' : 'Not Sent';
    log_message($conn, $message, $memberId, $membershipId, $normalized, $status);

    return $status === 'Sent';
}

function createEmailTemplate(
    string $memberName,
    string $plotNo,
    string $dateDue,
    string $amount,
    ?int $membershipId = null
): string {
    $key = 'm5xR9vT2eC6uH8pJzQ1sL0dA3gF7wBXi';
    $iv = openssl_random_pseudo_bytes(16);
    $encryptedId = $membershipId !== null
        ? openssl_encrypt((string) $membershipId, 'AES-256-CBC', $key, 0, $iv)
        : false;

    $encodedId = $encryptedId !== false ? rawurlencode(base64_encode($encryptedId)) : '';
    $encodedIv = rawurlencode(base64_encode($iv));

    $safeName = htmlspecialchars($memberName, ENT_QUOTES, 'UTF-8');
    $safePlot = htmlspecialchars($plotNo, ENT_QUOTES, 'UTF-8');
    $safeDate = $dateDue !== '' ? date('F j, Y', strtotime($dateDue)) : '';
    $safeAmount = htmlspecialchars($amount, ENT_QUOTES, 'UTF-8');

    $statementLink = '';
    if ($membershipId !== null && $encryptedId !== false) {
        $statementLink = sprintf(
            '<div class="cta-section" style="margin-top: 15px;">
                <a href="https://mis.faisaltown.com.pk/faisal_town/web/tcpdf/print/allotmentdetails_new.php?eid=%s&iv=%s" class="cta-button">
                    🖨️ Account Statement
                </a>
            </div>',
            $encodedId,
            $encodedIv
        );
    }

    return '
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Payment Reminder - Faisal Town</title>
        <style>
            body {
                margin: 0;
                padding: 0;
                font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
                background-color: #f4f6f9;
                line-height: 1.6;
            }
            .email-container {
                max-width: 600px;
                margin: 0 auto;
                background-color: #ffffff;
                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            }
            .header {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                padding: 30px 20px;
                text-align: center;
            }
            .header h1 {
                margin: 0;
                font-size: 28px;
                font-weight: 300;
            }
            .content {
                padding: 40px 30px;
            }
            .greeting {
                font-size: 18px;
                color: #2c3e50;
                margin-bottom: 20px;
            }
            .message {
                font-size: 16px;
                color: #34495e;
                margin-bottom: 30px;
            }
            .payment-details {
                background-color: #f8f9fa;
                border-left: 4px solid #667eea;
                padding: 25px;
                margin: 25px 0;
                border-radius: 0 8px 8px 0;
            }
            .payment-details h3 {
                margin: 0 0 15px 0;
                color: #2c3e50;
                font-size: 18px;
            }
            .detail-row {
                display: flex;
                justify-content: space-between;
                padding: 8px 0;
                border-bottom: 1px solid #e9ecef;
            }
            .detail-row:last-child {
                border-bottom: none;
                font-weight: bold;
                font-size: 18px;
                color: #e74c3c;
                margin-top: 10px;
                padding-top: 15px;
            }
            .detail-label {
                color: #6c757d;
                font-weight: 500;
            }
            .detail-value {
                color: #2c3e50;
                font-weight: 600;
            }
            .cta-section {
                text-align: center;
                margin: 35px 0;
            }
            .cta-button {
                display: inline-block;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                padding: 15px 30px;
                text-decoration: none;
                border-radius: 25px;
                font-weight: 600;
                font-size: 16px;
                box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
                transition: transform 0.2s ease;
            }
            .cta-button:hover {
                transform: translateY(-2px);
                box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
            }
            .warning-box {
                background-color: #fff3cd;
                border: 1px solid #ffeaa7;
                border-radius: 8px;
                padding: 20px;
                margin: 25px 0;
            }
            .warning-box h4 {
                margin: 0 0 10px 0;
                color: #856404;
                font-size: 16px;
            }
            .warning-box p {
                margin: 0;
                color: #856404;
                font-size: 14px;
            }
            .divider {
                height: 1px;
                background: linear-gradient(to right, transparent, #667eea, transparent);
                margin: 30px 0;
            }
            @media (max-width: 600px) {
                .email-container {
                    margin: 0;
                    box-shadow: none;
                }
                .content {
                    padding: 20px 15px;
                }
                .header {
                    padding: 20px 15px;
                }
                .header h1 {
                    font-size: 24px;
                }
                .payment-details {
                    padding: 15px;
                }
                .detail-row {
                    flex-direction: column;
                    gap: 5px;
                }
                .cta-button {
                    padding: 12px 25px;
                    font-size: 14px;
                }
            }
        </style>
    </head>
    <body>
        <div class="email-container">
            <div class="header">
                <h1>Faisal Town</h1>
            </div>

            <div class="content">
                <div class="greeting">
                    Dear <strong>' . $safeName . '</strong>,
                </div>

                <div class="message">
                    We hope this message finds you well. This is a friendly reminder regarding your upcoming payment for your property at Faisal Town.
                </div>

                <div class="payment-details">
                    <h3>📋 Payment Details</h3>
                    <div class="detail-row">
                        <span class="detail-label">Registration Number:</span>
                        <span class="detail-value">' . $safePlot . '</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Due Date:</span>
                        <span class="detail-value">' . $safeDate . '</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Due Installments:</span>
                        <span class="detail-value">Rs. ' . $safeAmount . '/-</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Other Charges:</span>
                        <span class="detail-value">Pending</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Total Due Amount:</span>
                        <span class="detail-value">Rs. ' . $safeAmount . '/-</span>
                    </div>
                </div>

                ' . $statementLink . '

                <div class="warning-box">
                    <h4>⚠️ Important Notice</h4>
                    <p>Please ensure your payment is made on time to avoid any late fees or penalties. Timely payments help us maintain the high standards of our community.</p>
                </div>

                <div class="cta-section">
                    <a href="https://faisaltown.com.pk/portal/members_portal/index.php" class="cta-button">
                        💳 Pay Now via Member Portal
                    </a>
                </div>

                <div class="divider"></div>

                <div class="message">
                    <p>If you have already made the payment, please ignore this reminder. For any queries or assistance, please don\'t hesitate to contact our customer service team.</p>

                    <p>Thank you for being a valued member of the Faisal Town community.</p>
                </div>
            </div>
        </div>
    </body>
    </html>';
}

try {
    $batchesResult = $conn->query(
        "SELECT id, day, batch_type, enable_email, enable_sms FROM batch_reminders WHERE DATE(created_at) = CURDATE() ORDER BY id ASC"
    );

    if ($batchesResult->num_rows === 0) {
        json_response([
            'status'  => 'ok',
            'message' => 'No batches created today.',
            'batches' => [],
        ]);
        exit;
    }

    $summary = [];

    while ($batch = $batchesResult->fetch_assoc()) {
        $batchId    = (int) $batch['id'];
        $sendEmail  = (int) $batch['enable_email'] === 1;
        $sendSms    = (int) $batch['enable_sms'] === 1;

        if (!$sendEmail && !$sendSms) {
            $summary[] = [
                'batch_id'       => $batchId,
                'batch_type'     => $batch['batch_type'],
                'day'            => (int) $batch['day'],
                'processed'      => 0,
                'emails_sent'    => 0,
                'sms_sent'       => 0,
                'status'         => 'Skipped (notifications disabled)',
            ];
            continue;
        }

        $membershipsResult = $conn->query(
            "SELECT 
                id,
                membership_id,
                member_id,
                member_name,
                phone,
                email,
                plotno,
                message_body,
                email_sent,
                sms_sent
            FROM batch_memberships
            WHERE batch_reminder_id = {$batchId}
              AND (
                    (" . ($sendEmail ? 'email_sent = 0' : 'FALSE') . ")
                 OR (" . ($sendSms ? 'sms_sent = 0' : 'FALSE') . ")
              )"
        );

        $processed = 0;
        $emailSentCount = 0;
        $smsSentCount = 0;

        while ($membership = $membershipsResult->fetch_assoc()) {
            $processed++;

            $batchMembershipId = (int) $membership['id'];
            $membershipId      = (int) $membership['membership_id'];
            $memberId          = (int) $membership['member_id'];
            $memberName        = $membership['member_name'] ?? 'Member';
            $messageBody       = $membership['message_body'] ?? '';

            $updates = [];
            $binds = [];

            if ($sendSms && (int) $membership['sms_sent'] === 0) {
                $phone = $membership['phone'] ?? '';

                if ($phone !== '') {
                    $sent = Send_text_msg($phone, $messageBody, $membershipId, $memberId);

                    if ($sent) {
                        $updates[] = 'sms_sent = 1';
                        $updates[] = 'sms_sent_at = NOW()';
                        $smsSentCount++;
                    }
                }
            }

            if ($sendEmail && (int) $membership['email_sent'] === 0) {
                $email = $membership['email'] ?? '';

                if (is_valid_email($email)) {
                    $subject = sprintf('Payment Reminder - %s', $membership['plotno'] ?? 'Membership');
                    $emailResult = Broadcast_email(
                        $email,
                        $memberName,
                        $subject,
                        $messageBody,
                        $messageBody,
                        $memberId,
                        $membershipId
                    );

                    if (($emailResult['status'] ?? '') === 'success') {
                        $updates[] = 'email_sent = 1';
                        $updates[] = 'email_sent_at = NOW()';
                        $emailSentCount++;
                    }
                }
            }

            if ($updates) {
                $conn->query(
                    "UPDATE batch_memberships SET " . implode(', ', $updates) . ", updated_at = NOW() WHERE id = {$batchMembershipId}"
                );
            }
        }

        $membershipsResult->free();

        $totalCountRow = $conn->query(
            "SELECT 
                COUNT(*) AS total,
                SUM(CASE WHEN " . ($sendEmail ? 'email_sent = 1' : '1') . " AND " . ($sendSms ? 'sms_sent = 1' : '1') . " THEN 1 ELSE 0 END) AS completed
             FROM batch_memberships
             WHERE batch_reminder_id = {$batchId}"
        )->fetch_assoc();

        $totalCount     = (int) ($totalCountRow['total'] ?? 0);
        $completedCount = (int) ($totalCountRow['completed'] ?? 0);

        $newStatus = ($totalCount > 0 && $completedCount === $totalCount) ? 'Completed' : 'Processing';

        $conn->query(
            "UPDATE batch_reminders SET status = '{$conn->real_escape_string($newStatus)}', updated_at = NOW() WHERE id = {$batchId}"
        );

        $summary[] = [
            'batch_id'       => $batchId,
            'batch_type'     => $batch['batch_type'],
            'day'            => (int) $batch['day'],
            'processed'      => $processed,
            'emails_sent'    => $emailSentCount,
            'sms_sent'       => $smsSentCount,
            'status'         => $newStatus,
            'total_records'  => $totalCount,
            'completed'      => $completedCount,
        ];
    }

    json_response([
        'status'  => 'ok',
        'message' => 'Trigger reminders processed.',
        'batches' => $summary,
    ]);
} catch (Throwable $e) {
    http_response_code(500);
    json_response([
        'status'  => 'error',
        'message' => $e->getMessage(),
    ]);
}
