<?php
require __DIR__ . '/db.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if (!isset($conn) || !($conn instanceof mysqli)) {
    throw new RuntimeException('Database connection `$conn` not initialized in db.php');
}

$conn->set_charset('utf8mb4');

$batch_reminders = [
    0  => 'today',
    3  => '3 day',
    10 => '10 day',
];

function normalize_amount($amount): string
{
    if ($amount === null || $amount === '') {
        return '0.00';
    }

    $numeric = preg_replace('/[^\d.]/', '', (string) $amount);
    if ($numeric === '' || $numeric === '.') {
        return '0.00';
    }

    return number_format((float) $numeric, 2, '.', '');
}

function format_amount_for_message($amount): string
{
    $normalized = normalize_amount($amount);

    return number_format((float) $normalized, 0, '.', ',');
}

function build_reminder_message(array $membership): string
{
    $name     = $membership['member_name'] ?? 'Member';
    $plot     = $membership['plotno'] ?? 'N/A';
    $dueDate  = $membership['next_due_date'] ?? 'N/A';
    $amount   = format_amount_for_message($membership['total_overdue'] ?? null);

    return sprintf(
        'Dear %s, Your payment for Reg. No. %s is due by %s. Amount: Rs. %s/-. Pay now: https://faisaltown.com.pk/portal/members_portal/index.php',
        $name !== '' ? $name : 'Member',
        $plot !== '' ? $plot : 'N/A',
        $dueDate !== '' ? $dueDate : 'N/A',
        $amount
    );
}

function escape_or_null(mysqli $conn, $value): string
{
    if ($value === null) {
        return 'NULL';
    }

    if (is_string($value)) {
        $value = trim($value);
    }

    if ($value === '') {
        return 'NULL';
    }

    return "'" . $conn->real_escape_string((string) $value) . "'";
}

function build_case(mysqli $conn, string $column, array $values, string $type): ?string
{
    if (!$values) {
        return null;
    }

    $cases = [];

    foreach ($values as $id => $value) {
        $id = (int) $id;
        switch ($type) {
            case 'int':
                $cases[] = "WHEN {$id} THEN " . (int) $value;
                break;
            case 'string':
                $cases[] = "WHEN {$id} THEN '" . $conn->real_escape_string((string) $value) . "'";
                break;
            case 'nullable_string':
                if ($value === null || $value === '') {
                    $cases[] = "WHEN {$id} THEN NULL";
                } else {
                    $cases[] = "WHEN {$id} THEN '" . $conn->real_escape_string((string) $value) . "'";
                }
                break;
            default:
                throw new InvalidArgumentException("Unsupported case expression type `{$type}`.");
        }
    }

    if (!$cases) {
        return null;
    }

    return "`{$column}` = CASE id " . implode(' ', $cases) . " ELSE `{$column}` END";
}

try {
    $conn->begin_transaction();

    $main_sql =  "SELECT 
					mp.id AS membership_id,
					mp.plotno,
					acc.name AS account,
					m.id AS member_id,
					m.name AS member_name,
					m.phone,
					m.email,
					m.cnic,
					COALESCE(SUM(CASE 
						WHEN pp_plan.paid < pp_plan.amount 
						AND pp_plan.date <= DATE_ADD(CURDATE(), INTERVAL 10 DAY)
						THEN (pp_plan.amount - pp_plan.paid) 
						ELSE 0 
					END), 0) AS total_overdue,
					MIN(CASE 
						WHEN pp_plan.paid < pp_plan.amount 
							AND pp_plan.date > CURDATE() 
							AND pp_plan.date <= DATE_ADD(CURDATE(), INTERVAL 10 DAY)
						THEN pp_plan.date 
						ELSE NULL 
					END) AS next_due_date,
					DATEDIFF(
						MIN(CASE 
							WHEN pp_plan.paid < pp_plan.amount 
								AND pp_plan.date > CURDATE() 
								THEN pp_plan.date 
								ELSE NULL 
						END),
						CURDATE()
					) AS diff_from
				FROM memberplot mp
				LEFT JOIN members m ON m.id = mp.member_id
				LEFT JOIN accounts acc ON mp.id = acc.ref AND acc.type = 1
				LEFT JOIN payment_plan pp_plan 
					ON acc.id = pp_plan.referanceid 
					AND pp_plan.pfor = 2 
					AND pp_plan.paid < pp_plan.amount
				WHERE mp.status = 'Approved'
				AND acc.type = 1
				AND mp.payment_type != 'Lumpsum'
				GROUP BY mp.id, mp.plotno, acc.name, acc.code, m.id, m.name, m.phone, m.email, m.cnic
				HAVING total_overdue > 0 AND diff_from IN (0,3,10)
				";

    $memberships_result = $conn->query($main_sql);
    $memberships        = $memberships_result->fetch_all(MYSQLI_ASSOC);

    $memberships_by_day = [];
    foreach ($memberships as $membership) {
        $dayDiff = (int) ($membership['diff_from'] ?? -1);

        if (!array_key_exists($dayDiff, $batch_reminders)) {
            continue;
        }

        $memberships_by_day[$dayDiff][] = $membership;
    }

    if (!$memberships_by_day) {
        $conn->commit();

        echo json_encode([
            'status'  => 'ok',
            'message' => 'No memberships found for the configured reminder windows.',
            'batches' => [],
        ]);
        exit;
    }

    $processed_batches = [];

    foreach ($memberships_by_day as $day => $members) {
        $batchType = $batch_reminders[$day];

        $batchRow = $conn->query(
            "SELECT id, message_body FROM batch_reminders WHERE day = {$day} AND DATE(created_at) = CURDATE() ORDER BY id DESC LIMIT 1"
        )->fetch_assoc();

        if ($batchRow) {
            $batchId             = (int) $batchRow['id'];
            $batchMessageTemplate = $batchRow['message_body'];
        } else {
            $templateRow = $conn->query(
                "SELECT message_body FROM batch_reminders WHERE day = {$day} ORDER BY id DESC LIMIT 1"
            )->fetch_assoc();

            $batchMessageTemplate = $templateRow['message_body'] ?? 'Dear Member, Your payment is due soon. Please ensure timely settlement.';

            $escapedBatchType     = $conn->real_escape_string($batchType);
            $escapedTemplate      = $conn->real_escape_string($batchMessageTemplate);

            $conn->query(
                "INSERT INTO batch_reminders (day, total_memberships, batch_type, status, enable_email, enable_sms, message_body, created_at, updated_at, created_by)
                 VALUES ({$day}, 0, '{$escapedBatchType}', 'Pending', 1, 1, '{$escapedTemplate}', NOW(), NOW(), NULL)"
            );

            $batchId = (int) $conn->insert_id;
        }

        $membershipIds = array_map('intval', array_column($members, 'membership_id'));
        $uniqueIds     = array_values(array_unique(array_filter($membershipIds)));

        if (!$uniqueIds) {
            $processed_batches[] = [
                'day'       => $day,
                'batch_id'  => $batchId,
                'inserted'  => 0,
                'updated'   => 0,
                'total'     => (int) $conn->query("SELECT COUNT(*) AS cnt FROM batch_memberships WHERE batch_reminder_id = {$batchId}")->fetch_assoc()['cnt'],
                'batchType' => $batchType,
            ];
            continue;
        }

        $idListSql = implode(',', $uniqueIds);

        $existingResult = $conn->query(
            "SELECT id, membership_id FROM batch_memberships WHERE batch_reminder_id = {$batchId} AND membership_id IN ({$idListSql})"
        );

        $existingMap = [];
        while ($row = $existingResult->fetch_assoc()) {
            $existingMap[(int) $row['membership_id']] = (int) $row['id'];
        }

        $insertValues   = [];
        $updatePayloads = [
            'member_id'     => [],
            'member_name'   => [],
            'phone'         => [],
            'email'         => [],
            'cnic'          => [],
            'plotno'        => [],
            'total_overdue' => [],
            'next_due_date' => [],
            'due_days'      => [],
            'message_body'  => [],
        ];

        $updateIds = [];

        foreach ($members as $member) {
            $membershipId = (int) $member['membership_id'];

            if ($membershipId === 0) {
                continue;
            }

            $memberId      = (int) ($member['member_id'] ?? 0);
            $memberName    = $member['member_name'] ?? null;
            $phone         = $member['phone'] ?? null;
            $email         = $member['email'] ?? null;
            $cnic          = $member['cnic'] ?? null;
            $plot          = $member['plotno'] ?? null;
            $nextDueDate   = $member['next_due_date'] ?? null;
            $dueDays       = (int) ($member['diff_from'] ?? $day);
            $normalizedAmt = normalize_amount($member['total_overdue'] ?? null);
            $messageBody   = build_reminder_message($member);

            if (isset($existingMap[$membershipId])) {
                $rowId = $existingMap[$membershipId];

                $updatePayloads['member_id'][$rowId]     = $memberId;
                $updatePayloads['member_name'][$rowId]   = $memberName;
                $updatePayloads['phone'][$rowId]         = $phone;
                $updatePayloads['email'][$rowId]         = $email;
                $updatePayloads['cnic'][$rowId]          = $cnic;
                $updatePayloads['plotno'][$rowId]        = $plot;
                $updatePayloads['total_overdue'][$rowId] = $normalizedAmt;
                $updatePayloads['next_due_date'][$rowId] = $nextDueDate;
                $updatePayloads['due_days'][$rowId]      = $dueDays;
                $updatePayloads['message_body'][$rowId]  = $messageBody;

                $updateIds[] = $rowId;
            } else {
                $insertValues[] = sprintf(
                    "(%d, %d, %d, %s, %s, %s, %s, %s, %s, %s, %d, %s, 'pending', 0, 0, NULL, NULL, 0, NOW(), NOW())",
                    $batchId,
                    $membershipId,
                    $memberId,
                    escape_or_null($conn, $memberName),
                    escape_or_null($conn, $phone),
                    escape_or_null($conn, $email),
                    escape_or_null($conn, $cnic),
                    escape_or_null($conn, $plot),
                    escape_or_null($conn, $normalizedAmt),
                    escape_or_null($conn, $nextDueDate),
                    $dueDays,
                    escape_or_null($conn, $messageBody)
                );
            }
        }

        $insertCount = 0;
        if ($insertValues) {
            $insertSql = "INSERT INTO batch_memberships (batch_reminder_id, membership_id, member_id, member_name, phone, email, cnic, plotno, total_overdue, next_due_date, due_days, message_body, status, email_sent, sms_sent, email_sent_at, sms_sent_at, retry_count, created_at, updated_at)
                          VALUES " . implode(',', $insertValues);
            $conn->query($insertSql);
            $insertCount = $conn->affected_rows;
        }

        $updateCount      = 0;
        $updateIdsUnique  = array_values(array_unique($updateIds));

        if ($updateIdsUnique) {
            $updateExpressions = array_filter([
                build_case($conn, 'member_id', $updatePayloads['member_id'], 'int'),
                build_case($conn, 'member_name', $updatePayloads['member_name'], 'nullable_string'),
                build_case($conn, 'phone', $updatePayloads['phone'], 'nullable_string'),
                build_case($conn, 'email', $updatePayloads['email'], 'nullable_string'),
                build_case($conn, 'cnic', $updatePayloads['cnic'], 'nullable_string'),
                build_case($conn, 'plotno', $updatePayloads['plotno'], 'nullable_string'),
                build_case($conn, 'total_overdue', $updatePayloads['total_overdue'], 'string'),
                build_case($conn, 'next_due_date', $updatePayloads['next_due_date'], 'nullable_string'),
                build_case($conn, 'due_days', $updatePayloads['due_days'], 'int'),
                build_case($conn, 'message_body', $updatePayloads['message_body'], 'string'),
            ]);

            if ($updateExpressions) {
                $updateSql = "UPDATE batch_memberships SET "
                    . implode(', ', $updateExpressions)
                    . ", updated_at = NOW() WHERE id IN (" . implode(',', $updateIdsUnique) . ")";

                $conn->query($updateSql);
                $updateCount = $conn->affected_rows;
            }
        }

        $totalResult   = $conn->query("SELECT COUNT(*) AS cnt FROM batch_memberships WHERE batch_reminder_id = {$batchId}");
        $totalCount    = (int) $totalResult->fetch_assoc()['cnt'];

        $conn->query("UPDATE batch_reminders SET total_memberships = {$totalCount}, updated_at = NOW() WHERE id = {$batchId}");

        $processed_batches[] = [
            'day'       => $day,
            'batch_id'  => $batchId,
            'inserted'  => $insertCount,
            'updated'   => $updateCount,
            'total'     => $totalCount,
            'batchType' => $batchType,
        ];
    }

    $conn->commit();

    echo json_encode([
        'status'  => 'ok',
        'message' => 'Batch reminders processed successfully.',
        'batches' => $processed_batches,
    ]);
} catch (Throwable $e) {
    if ($conn instanceof mysqli && $conn->errno === 0) {
        $conn->rollback();
    }

    http_response_code(500);
    echo json_encode([
        'status'  => 'error',
        'message' => $e->getMessage(),
    ]);
}
