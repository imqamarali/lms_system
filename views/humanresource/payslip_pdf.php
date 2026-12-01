<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Payslip - <?= htmlspecialchars($payroll['staff_name']) ?> - <?= $months[$payroll['month']] ?>
        <?= $payroll['year'] ?></title>
    <style>
        @media print {
            .no-print {
                display: none;
            }

            body {
                margin: 0;
                padding: 15px;
            }
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }

        .payslip-container {
            border: 2px solid #333;
            padding: 20px;
            background: #fff;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0 0 5px 0;
            font-size: 24px;
            color: #2c7c2e;
        }

        .header h2 {
            margin: 0 0 10px 0;
            font-size: 18px;
            color: #555;
        }

        .header p {
            margin: 3px 0;
            font-size: 11px;
            color: #666;
        }

        .payslip-title {
            background: #2c7c2e;
            color: white;
            padding: 10px;
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            margin: 20px 0;
        }

        .info-section {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }

        .info-row {
            display: table-row;
        }

        .info-label {
            display: table-cell;
            width: 30%;
            padding: 8px;
            background: #f5f5f5;
            border: 1px solid #ddd;
            font-weight: bold;
        }

        .info-value {
            display: table-cell;
            padding: 8px;
            border: 1px solid #ddd;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        table th {
            background: #f5f5f5;
            padding: 10px;
            text-align: left;
            border: 1px solid #ddd;
            font-weight: bold;
        }

        table td {
            padding: 8px;
            border: 1px solid #ddd;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .total-row {
            background: #e8f5e9;
            font-weight: bold;
        }

        .net-salary-box {
            background: #2c7c2e;
            color: white;
            padding: 15px;
            margin: 20px 0;
            text-align: center;
        }

        .net-salary-box h3 {
            margin: 0 0 10px 0;
            font-size: 16px;
        }

        .net-salary-amount {
            font-size: 28px;
            font-weight: bold;
        }

        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
        }

        .signature-section {
            display: flex;
            justify-content: space-between;
            margin-top: 60px;
        }

        .signature-box {
            width: 45%;
            text-align: center;
        }

        .signature-line {
            border-top: 1px solid #333;
            margin-top: 50px;
            padding-top: 5px;
        }

        .print-button {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 10px 20px;
            background: #2c7c2e;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }

        .print-button:hover {
            background: #1e5a1f;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 3px;
            font-weight: bold;
            font-size: 11px;
        }

        .status-approved {
            background: #4caf50;
            color: white;
        }

        .status-paid {
            background: #2196f3;
            color: white;
        }
    </style>
</head>

<body>
    <button class="print-button no-print" onclick="window.print()">
        🖨️ Print / Save as PDF
    </button>

    <div class="payslip-container">
        <!-- Header -->
        <div class="header">
            <h1><?= htmlspecialchars($school['school_name'] ?? 'School Management System') ?></h1>
            <h2>SALARY SLIP</h2>
            <?php if (isset($school['address'])): ?>
                <p><?= htmlspecialchars($school['address']) ?></p>
            <?php endif; ?>
            <?php if (isset($school['phone'])): ?>
                <p>Phone: <?= htmlspecialchars($school['phone']) ?> | Email: <?= htmlspecialchars($school['email'] ?? '') ?>
                </p>
            <?php endif; ?>
        </div>

        <div class="payslip-title">
            PAY PERIOD: <?= strtoupper($months[$payroll['month']]) ?> <?= $payroll['year'] ?>
            <span class="status-badge status-<?= strtolower($payroll['status']) ?>">
                <?= strtoupper(htmlspecialchars($payroll['status'])) ?>
            </span>
        </div>

        <!-- Employee Information -->
        <div class="info-section">
            <div class="info-row">
                <div class="info-label">Employee Name:</div>
                <div class="info-value"><strong><?= htmlspecialchars($payroll['staff_name']) ?></strong></div>
                <div class="info-label">Employee ID:</div>
                <div class="info-value"><?= htmlspecialchars($payroll['staff_id']) ?></div>
            </div>
        </div>

        <div class="info-section">
            <div class="info-row">
                <div class="info-label">Designation:</div>
                <div class="info-value"><?= htmlspecialchars($payroll['designation_name'] ?? 'N/A') ?></div>
                <div class="info-label">Department:</div>
                <div class="info-value"><?= htmlspecialchars($payroll['department_name'] ?? 'N/A') ?></div>
            </div>
        </div>

        <div class="info-section">
            <div class="info-row">
                <div class="info-label">Date of Joining:</div>
                <div class="info-value"><?= date('d M Y', strtotime($payroll['doj'])) ?></div>
                <div class="info-label">Payment Date:</div>
                <div class="info-value"><?= date('d M Y') ?></div>
            </div>
        </div>

        <!-- Earnings and Deductions -->
        <table style="margin-top: 30px;">
            <thead>
                <tr>
                    <th colspan="2">EARNINGS</th>
                    <th colspan="2">DEDUCTIONS</th>
                </tr>
                <tr>
                    <th>Description</th>
                    <th class="text-right">Amount (PKR)</th>
                    <th>Description</th>
                    <th class="text-right">Amount (PKR)</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $max_rows = max(count($allowances) + 1, count($deductions) + (($payroll['tax'] ?? 0) > 0 ? 1 : 0));
                $earning_total = ($payroll['basic_salary'] ?? 0) + ($payroll['total_allowance'] ?? 0);
                $deduction_total = $payroll['total_deduction'] ?? 0;
                $tax_amount = $payroll['gross_salary'] * (($payroll['tax'] ?? 0) / 100);
                ?>

                <!-- Basic Salary Row -->
                <tr>
                    <td>Basic Salary</td>
                    <td class="text-right"><strong><?= number_format($payroll['basic_salary'] ?? 0, 2) ?></strong></td>
                    <?php if (!empty($deductions)): ?>
                        <td><?= htmlspecialchars($deductions[0]['type']) ?></td>
                        <td class="text-right"><?= number_format($deductions[0]['amount'], 2) ?></td>
                    <?php else: ?>
                        <td>-</td>
                        <td class="text-right">-</td>
                    <?php endif; ?>
                </tr>

                <!-- Allowances and Deductions -->
                <?php
                $allowance_idx = 0;
                $deduction_idx = 1;
                $current_row = 1;

                while ($current_row < $max_rows):
                    echo '<tr>';

                    // Allowance column
                    if ($allowance_idx < count($allowances)) {
                        echo '<td>' . htmlspecialchars($allowances[$allowance_idx]['type']) . '</td>';
                        echo '<td class="text-right">' . number_format($allowances[$allowance_idx]['amount'], 2) . '</td>';
                        $allowance_idx++;
                    } else {
                        echo '<td>-</td><td class="text-right">-</td>';
                    }

                    // Deduction column
                    if ($deduction_idx < count($deductions)) {
                        echo '<td>' . htmlspecialchars($deductions[$deduction_idx]['type']) . '</td>';
                        echo '<td class="text-right">' . number_format($deductions[$deduction_idx]['amount'], 2) . '</td>';
                        $deduction_idx++;
                    } elseif (($payroll['tax'] ?? 0) > 0 && $current_row == ($max_rows - 1)) {
                        echo '<td>Tax (' . $payroll['tax'] . '%)</td>';
                        echo '<td class="text-right">' . number_format($tax_amount, 2) . '</td>';
                    } else {
                        echo '<td>-</td><td class="text-right">-</td>';
                    }

                    echo '</tr>';
                    $current_row++;
                endwhile;
                ?>

                <!-- Totals Row -->
                <tr class="total-row">
                    <td><strong>TOTAL EARNINGS</strong></td>
                    <td class="text-right"><strong>PKR <?= number_format($earning_total, 2) ?></strong></td>
                    <td><strong>TOTAL DEDUCTIONS</strong></td>
                    <td class="text-right"><strong>PKR <?= number_format($deduction_total + $tax_amount, 2) ?></strong>
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- Salary Summary -->
        <table>
            <tr>
                <td style="width: 70%; font-weight: bold;">Gross Salary</td>
                <td class="text-right"><strong>PKR <?= number_format($payroll['gross_salary'] ?? 0, 2) ?></strong></td>
            </tr>
            <tr>
                <td style="font-weight: bold;">Total Deductions</td>
                <td class="text-right" style="color: #d32f2f;"><strong>- PKR
                        <?= number_format($deduction_total + $tax_amount, 2) ?></strong></td>
            </tr>
        </table>

        <!-- Net Salary Box -->
        <div class="net-salary-box">
            <h3>NET PAYABLE AMOUNT</h3>
            <div class="net-salary-amount">PKR <?= number_format($payroll['net_salary'] ?? 0, 2) ?></div>
            <p style="margin-top: 10px; font-size: 12px;">
                (<?= ucwords(\NumberFormatter::create('en', \NumberFormatter::SPELLOUT)->format($payroll['net_salary'] ?? 0)) ?>
                Rupees Only)
            </p>
        </div>

        <!-- Footer Note -->
        <div class="footer">
            <p style="font-size: 11px; color: #666; text-align: center;">
                <strong>Note:</strong> This is a computer-generated payslip and does not require a signature.
                For any queries, please contact the HR department.
            </p>

            <div class="signature-section">
                <div class="signature-box">
                    <div class="signature-line">Employee Signature</div>
                </div>
                <div class="signature-box">
                    <div class="signature-line">Authorized Signatory</div>
                </div>
            </div>

            <p style="margin-top: 30px; font-size: 10px; color: #999; text-align: center;">
                Generated on: <?= date('d F Y, h:i A') ?> | Payslip ID: <?= $payroll['payroll_id'] ?>
            </p>
        </div>
    </div>

    <script>
        // Auto-print when page loads (optional)
        // window.onload = function() { window.print(); }
    </script>
</body>

</html>