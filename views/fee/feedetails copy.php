<!-- SweetAlert2 -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php?r=fee/index">Fee Management</a>
                </li>
                <li><a href="index.php?r=fee/collectfee">Collect Fee</a></li>
                <li class="active">Fee Details</li>
            </ul>

            <div class="nav-search" id="nav-search">
                <span class="input-icon">
                    <button type="button" class="btn btn-info btn-sm"
                        onclick="window.location.href='index.php?r=fee/collectfee'">
                        <span class="ace-icon fa fa-arrow-left icon-on-right bigger-110"></span>
                        Back to Students
                    </button>
                </span>
            </div>
        </div>

        <div class="page-content">
            <div class="vspace-6-sm"></div>

            <!-- Month Filter -->
            <?php if (!empty($generated_months)): ?>
                <div class="row" style="margin-bottom: 15px;">
                    <div class="col-sm-12">
                        <div class="alert alert-info" style="padding: 10px 15px; border-left: 4px solid #4dabf7;">
                            <div
                                style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap;">
                                <div style="flex: 1; min-width: 300px;">
                                    <h5 style="margin: 0 0 8px 0; color: #31708f;">
                                        <i class="fa fa-calendar-check-o"></i>
                                        <strong>View Cumulative Fees by Month</strong>
                                    </h5>
                                    <p style="margin: 0; font-size: 12px; color: #31708f;">
                                        Select a month to view all pending fees up to and including that month
                                    </p>
                                </div>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <select id="monthFilter" class="form-control" style="width: 200px; height: 34px;">
                                        <option value="">All Months</option>
                                        <?php foreach ($generated_months as $genMonth):
                                            $genMonth = trim($genMonth);
                                            list($year, $monthNum) = explode('-', $genMonth);
                                            $monthNames = ['', 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
                                            $monthName = $monthNames[(int)$monthNum];
                                            $selected = ($filter_month == $monthNum && $filter_year == $year) ? 'selected' : '';
                                            $value = $year . '-' . str_pad($monthNum, 2, '0', STR_PAD_LEFT);
                                        ?>
                                            <option value="<?= $value ?>" <?= $selected ?>><?= $monthName ?> <?= $year ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="button" id="clearFilterBtn" class="btn btn-sm btn-warning"
                                        style="display: none;">
                                        <i class="fa fa-times"></i> Clear
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <div class="row" id="filterMessageContainer" style="margin-bottom: 15px; display: none;">
                <div class="col-sm-12">
                    <!-- Filter message will be dynamically inserted here -->
                </div>
            </div>

            <div class="col-sm-12">
                <!-- Student Info -->
                <div class="row">
                    <div class="col-sm-12">
                        <div class="widget-box">
                            <div class="widget-header widget-header-flat">
                                <h4 class="widget-title lighter">
                                    <i class="ace-icon fa fa-user"></i>
                                    Student Information
                                </h4>
                            </div>
                            <div class="widget-body">
                                <div class="widget-main padding-8">
                                    <div class="row">
                                        <div class="col-sm-3">
                                            <strong>Admission No:</strong><br>
                                            <?= $student['admission_no'] ?>
                                        </div>
                                        <div class="col-sm-3">
                                            <strong>Student Name:</strong><br>
                                            <?= htmlspecialchars($student['student_name']) ?>
                                        </div>
                                        <div class="col-sm-2">
                                            <strong>Class:</strong><br>
                                            <?= $student['class_name'] ?>
                                        </div>
                                        <div class="col-sm-2">
                                            <strong>Section:</strong><br>
                                            <?= $student['section_name'] ?>
                                        </div>
                                        <div class="col-sm-2">
                                            <strong>Father Name:</strong><br>
                                            <?= htmlspecialchars($student['father_name'] ?? '-') ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Fee Structures -->
                <div class="row">
                    <div class="col-sm-12">
                        <?php if (empty($fee_structures)): ?>
                            <div class="alert alert-warning">
                                <i class="ace-icon fa fa-exclamation-triangle"></i>
                                No pending fees found for this student.
                            </div>
                        <?php else: ?>
                            <?php foreach ($fee_structures as $structure): ?>
                                <?php
                                $feeMonthValue = $structure['fee_month'] ?? $structure['created_at'] ?? '';
                                $dataMonth = '';
                                if (!empty($feeMonthValue)) {
                                    $dataMonth = date('Y-m', strtotime($feeMonthValue));
                                }
                                ?>
                                <div class="widget-box fee-structure-item" style="margin-bottom: 20px;"
                                    data-fee-month="<?= $dataMonth ?>">
                                    <div class="widget-header widget-header-flat"
                                        style="<?= ($structure['payment_status'] === 'paid' && $structure['balance_amount'] == 0) ? 'background: linear-gradient(135deg, #28a745 0%, #20c997 100%);' : '' ?>">
                                        <h4 class="widget-title lighter"
                                            style="<?= ($structure['payment_status'] === 'paid' && $structure['balance_amount'] == 0) ? 'color: white;' : '' ?>">
                                            <i class="ace-icon fa fa-list"></i>
                                            <?= htmlspecialchars($structure['fee_group_name']) ?>
                                            <?php
                                            $status_class = 'label-warning';
                                            if ($structure['payment_status'] === 'paid') $status_class = 'label-success';
                                            elseif ($structure['payment_status'] === 'overdue') $status_class = 'label-danger';
                                            elseif ($structure['payment_status'] === 'partial') $status_class = 'label-info';
                                            ?>
                                            <span
                                                class="label <?= $status_class ?>"><?= ucfirst($structure['payment_status']) ?></span>
                                            <?php
                                            $feeMonth = $structure['fee_month'] ?? $structure['created_at'] ?? null;
                                            if (!empty($feeMonth)):
                                            ?>
                                                <span class="label label-primary" style="margin-left: 5px;">
                                                    <i class="fa fa-calendar"></i>
                                                    <?= date('M Y', strtotime($feeMonth)) ?>
                                                </span>
                                            <?php endif; ?>

                                            <?php if ($structure['payment_status'] === 'paid' && $structure['balance_amount'] == 0 && !empty($structure['payment_details'])): ?>
                                                <span class="pull-right"
                                                    style="font-size: 12px; margin-right: 10px; <?= ($structure['payment_status'] === 'paid' && $structure['balance_amount'] == 0) ? 'color: white;' : '' ?>">
                                                    <button type="button" class="btn btn-xs btn-white" style="margin-right: 10px;"
                                                        onclick="printReceipt(<?= $structure['payment_details']['payment_id'] ?? 0 ?>)">
                                                        <i class="fa fa-print"></i> Print
                                                    </button>
                                                    <i class="fa fa-check-circle"></i>
                                                    <strong>Receipt:</strong>
                                                    <?= htmlspecialchars($structure['payment_details']['receipt_number']) ?>
                                                    &nbsp;|&nbsp;
                                                    <i class="fa fa-calendar"></i>
                                                    <strong>Paid:</strong>
                                                    <?= date('d-M-Y', strtotime($structure['payment_details']['payment_date'])) ?>
                                                    &nbsp;|&nbsp;
                                                    <i class="fa fa-money"></i>
                                                    <strong>Rs.</strong>
                                                    <?= number_format($structure['payment_details']['amount_paid'], 2) ?>
                                                </span>
                                            <?php endif; ?>
                                        </h4>
                                    </div>
                                    <div class="widget-body">
                                        <div class="widget-main padding-8">

                                            <div class="row">
                                                <div class="col-sm-8">
                                                    <table class="table table-bordered no-items">
                                                        <thead>
                                                            <tr>
                                                                <th>Fee Type</th>
                                                                <th>Code</th>
                                                                <th class="text-right">Amount</th>
                                                                <th>Due Date</th>
                                                                <th>Fine</th>
                                                                <th class="text-right">Overdue</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            $totalOverdueForStructure = 0;
                                                            foreach ($structure['fee_codes'] as $code):
                                                                // Calculate overdue amount for this fee code (per day)
                                                                $overdueAmount = 0;
                                                                $daysOverdue = 0;
                                                                $perDayCharge = 0;

                                                                if (!empty($structure['due_date']) && $code['fine_type'] !== 'none') {
                                                                    $dueDate = new DateTime($structure['due_date']);
                                                                    $today = new DateTime();
                                                                    $gracePeriod = (int)($code['grace_period_days'] ?? 0);

                                                                    // Add grace period to due date
                                                                    $dueDate->modify("+{$gracePeriod} days");

                                                                    if ($today > $dueDate && $structure['balance_amount'] > 0) {
                                                                        $daysOverdue = $today->diff($dueDate)->days;

                                                                        // Calculate per-day charge based on fine type
                                                                        if ($code['fine_type'] === 'percentage') {
                                                                            // Percentage: (amount × percentage / 100) per day
                                                                            $perDayCharge = ($code['amount'] * $code['fine_value'] / 100);
                                                                            $overdueAmount = $perDayCharge * $daysOverdue;
                                                                        } else {
                                                                            // Fixed/Amount: fixed value per day
                                                                            $perDayCharge = $code['fine_value'];
                                                                            $overdueAmount = $perDayCharge * $daysOverdue;
                                                                        }
                                                                    }
                                                                }

                                                                $totalOverdueForStructure += $overdueAmount;
                                                            ?>
                                                                <tr>
                                                                    <td><?= htmlspecialchars($code['fee_type_name']) ?></td>
                                                                    <td><span class="badge"><?= $code['fee_code'] ?></span></td>
                                                                    <td class="text-right">Rs.
                                                                        <?= number_format($code['amount'], 2) ?></td>
                                                                    <td>
                                                                        <?php if (!empty($code['due_day'])): ?>
                                                                            <?php
                                                                            $dueDay = (int)$code['due_day'];
                                                                            $currentDay = (int)date('j'); // Day of month without leading zeros
                                                                            $currentMonth = date('Y-m');
                                                                            $lastDayOfMonth = (int)date('t');

                                                                            // Adjust if due_day exceeds last day of current month
                                                                            $actualDueDay = min($dueDay, $lastDayOfMonth);

                                                                            // Check if overdue (current day passed the due day this month)
                                                                            $isOverdue = ($currentDay > $actualDueDay);

                                                                            // Get suffix
                                                                            $suffix = 'th';
                                                                            if ($dueDay % 10 == 1 && $dueDay != 11) $suffix = 'st';
                                                                            elseif ($dueDay % 10 == 2 && $dueDay != 12) $suffix = 'nd';
                                                                            elseif ($dueDay % 10 == 3 && $dueDay != 13) $suffix = 'rd';
                                                                            ?>
                                                                            <?= $dueDay ?><?= $suffix ?> of Month
                                                                            <?php if ($isOverdue): ?>
                                                                                <span class="label label-danger">Overdue</span>
                                                                            <?php endif; ?>
                                                                        <?php else: ?>
                                                                            -
                                                                        <?php endif; ?>
                                                                    </td>
                                                                    <td>
                                                                        <?php if ($code['fine_type'] !== 'none'): ?>
                                                                            <?= $code['fine_value'] ?>
                                                                            <?= $code['fine_type'] === 'percentage' ? '%' : 'Rs.' ?>/day
                                                                        <?php else: ?>
                                                                            -
                                                                        <?php endif; ?>
                                                                    </td>
                                                                    <td class="text-right">
                                                                        <?php if ($overdueAmount > 0): ?>
                                                                            <span class="text-danger" style="font-weight: bold;">
                                                                                Rs. <?= number_format($overdueAmount, 2) ?>
                                                                            </span>
                                                                            <br>
                                                                            <small class="text-muted">
                                                                                (Rs. <?= number_format($perDayCharge, 2) ?>/day ×
                                                                                <?= $daysOverdue ?> days)
                                                                            </small>
                                                                        <?php else: ?>
                                                                            <span class="text-success">-</span>
                                                                        <?php endif; ?>
                                                                    </td>
                                                                </tr>
                                                            <?php endforeach; ?>
                                                        </tbody>
                                                    </table>
                                                    <?php if ($structure['payment_status'] === 'paid' && $structure['balance_amount'] == 0 && !empty($structure['payment_details'])): ?>
                                                        <div class="alert alert-success"
                                                            style="margin-bottom: 15px; padding: 15px; border-left: 5px solid #28a745; background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);">
                                                            <div class="row">
                                                                <div class="col-sm-12">
                                                                    <h5
                                                                        style="margin: 0 0 12px 0; color: #155724; font-weight: 700;">
                                                                        <i class="fa fa-check-circle-o"
                                                                            style="font-size: 18px;"></i>
                                                                        Payment Completed Successfully
                                                                    </h5>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-sm-3">
                                                                    <div
                                                                        style="padding: 8px; background: white; border-radius: 4px; margin-bottom: 8px;">
                                                                        <small
                                                                            style="color: #6c757d; font-size: 10px; text-transform: uppercase;">Receipt
                                                                            Number</small>
                                                                        <div
                                                                            style="font-weight: 700; color: #28a745; font-size: 14px;">
                                                                            <i class="fa fa-file-text-o"></i>
                                                                            <?= htmlspecialchars($structure['payment_details']['receipt_number']) ?>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-2">
                                                                    <div
                                                                        style="padding: 8px; background: white; border-radius: 4px; margin-bottom: 8px;">
                                                                        <small
                                                                            style="color: #6c757d; font-size: 10px; text-transform: uppercase;">Amount
                                                                            Paid</small>
                                                                        <div
                                                                            style="font-weight: 700; color: #155724; font-size: 14px;">
                                                                            <i class="fa fa-money"></i> Rs.
                                                                            <?= number_format($structure['payment_details']['amount_paid'], 2) ?>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <?php if ($structure['payment_details']['fine_applied'] > 0): ?>
                                                                    <div class="col-sm-2">
                                                                        <div
                                                                            style="padding: 8px; background: white; border-radius: 4px; margin-bottom: 8px;">
                                                                            <small
                                                                                style="color: #6c757d; font-size: 10px; text-transform: uppercase;">Fine
                                                                                Paid</small>
                                                                            <div
                                                                                style="font-weight: 700; color: #856404; font-size: 14px;">
                                                                                <i class="fa fa-exclamation-triangle"></i> Rs.
                                                                                <?= number_format($structure['payment_details']['fine_applied'], 2) ?>
                                                                            </div>
                                                                            <?php
                                                                            // Calculate overdue days if fine was applied
                                                                            if (!empty($structure['due_date'])) {
                                                                                $dueDate = new DateTime($structure['due_date']);
                                                                                $paymentDate = new DateTime($structure['payment_details']['payment_date']);
                                                                                if ($paymentDate > $dueDate) {
                                                                                    $daysOverdue = $paymentDate->diff($dueDate)->days;
                                                                                    echo '<small style="color: #856404; font-size: 10px;"><i class="fa fa-clock-o"></i> ' . $daysOverdue . ' days overdue</small>';
                                                                                }
                                                                            }
                                                                            ?>
                                                                        </div>
                                                                    </div>
                                                                <?php endif; ?>
                                                                <div class="col-sm-2">
                                                                    <div
                                                                        style="padding: 8px; background: white; border-radius: 4px; margin-bottom: 8px;">
                                                                        <small
                                                                            style="color: #6c757d; font-size: 10px; text-transform: uppercase;">Payment
                                                                            Date</small>
                                                                        <div
                                                                            style="font-weight: 700; color: #155724; font-size: 14px;">
                                                                            <i class="fa fa-calendar"></i>
                                                                            <?= date('d-M-Y', strtotime($structure['payment_details']['payment_date'])) ?>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-2">
                                                                    <div
                                                                        style="padding: 8px; background: white; border-radius: 4px; margin-bottom: 8px;">
                                                                        <small
                                                                            style="color: #6c757d; font-size: 10px; text-transform: uppercase;">Payment
                                                                            Mode</small>
                                                                        <div
                                                                            style="font-weight: 700; color: #155724; font-size: 14px;">
                                                                            <i class="fa fa-credit-card"></i>
                                                                            <?= ucfirst($structure['payment_details']['payment_mode']) ?>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <?php if ($structure['payment_details']['discount_applied'] > 0): ?>
                                                                    <div class="col-sm-2">
                                                                        <div
                                                                            style="padding: 8px; background: white; border-radius: 4px; margin-bottom: 8px;">
                                                                            <small
                                                                                style="color: #6c757d; font-size: 10px; text-transform: uppercase;">Discount
                                                                                Applied</small>
                                                                            <div
                                                                                style="font-weight: 700; color: #0c5460; font-size: 14px;">
                                                                                <i class="fa fa-tag"></i> Rs.
                                                                                <?= number_format($structure['payment_details']['discount_applied'], 2) ?>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                <?php endif; ?>
                                                                <?php if (!empty($structure['payment_details']['remarks'])): ?>
                                                                    <div class="col-sm-12">
                                                                        <div
                                                                            style="padding: 8px; background: white; border-radius: 4px; margin-top: 5px;">
                                                                            <small
                                                                                style="color: #6c757d; font-size: 10px; text-transform: uppercase;">Remarks</small>
                                                                            <div
                                                                                style="font-style: italic; color: #495057; font-size: 13px;">
                                                                                <i class="fa fa-comment-o"></i>
                                                                                <?= htmlspecialchars($structure['payment_details']['remarks']) ?>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="col-sm-4">
                                                    <div class="alert alert-info">
                                                        <h5>Fee Summary</h5>
                                                        <table class="table table-condensed" style="margin-bottom: 0;">
                                                            <tr>
                                                                <td>Gross Amount:</td>
                                                                <td class="text-right"><strong>Rs.
                                                                        <?= number_format($structure['gross_amount'], 2) ?></strong>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>Discount:</td>
                                                                <td class="text-right text-success">- Rs.
                                                                    <?= number_format($structure['discount_amount'], 2) ?></td>
                                                            </tr>
                                                            <?php if (isset($structure['waiver_amount']) && $structure['waiver_amount'] > 0): ?>
                                                                <tr>
                                                                    <td>Waiver:</td>
                                                                    <td class="text-right text-success">- Rs.
                                                                        <?= number_format($structure['waiver_amount'], 2) ?></td>
                                                                </tr>
                                                            <?php endif; ?>
                                                            <tr class="info">
                                                                <td><strong>Net Amount:</strong></td>
                                                                <td class="text-right"><strong>Rs.
                                                                        <?= number_format($structure['net_amount'], 2) ?></strong>
                                                                </td>
                                                            </tr>
                                                            <tr class="success">
                                                                <td>Paid:</td>
                                                                <td class="text-right"><strong>Rs.
                                                                        <?= number_format($structure['paid_amount'], 2) ?></strong>
                                                                </td>
                                                            </tr>
                                                            <tr class="warning">
                                                                <td>Fine:</td>
                                                                <td class="text-right"><strong>Rs.
                                                                        <?= number_format($structure['fine_amount'], 2) ?></strong>
                                                                </td>
                                                            </tr>
                                                            <tr class="danger">
                                                                <td>Overdue Amount:</td>
                                                                <td class="text-right">
                                                                    <strong style="color: #d9534f;">
                                                                        Rs. <?= number_format($totalOverdueForStructure, 2) ?>
                                                                    </strong>
                                                                    <?php if ($totalOverdueForStructure > 0): ?>
                                                                        <br>
                                                                        <small class="text-muted">
                                                                            <i class="fa fa-clock-o"></i> Per-day charges
                                                                            accumulated
                                                                        </small>
                                                                    <?php endif; ?>
                                                                </td>
                                                            </tr>
                                                            <tr class="info">
                                                                <td><strong>Net Amount (After Fine):</strong></td>
                                                                <td class="text-right"><strong>Rs.
                                                                        <?= number_format($structure['net_amount'] + $structure['fine_amount'], 2) ?></strong>
                                                                </td>
                                                            </tr>
                                                            <tr class="danger">
                                                                <td><strong>Balance Due:</strong></td>
                                                                <td class="text-right"><strong>Rs.
                                                                        <?= number_format($structure['balance_amount'], 2) ?></strong>
                                                                </td>
                                                            </tr>
                                                            <?php if ($totalOverdueForStructure > 0): ?>
                                                                <tr class="active">
                                                                    <td><strong>Total Payable (with Overdue):</strong></td>
                                                                    <td class="text-right">
                                                                        <strong style="color: #d9534f; font-size: 16px;">
                                                                            Rs.
                                                                            <?= number_format($structure['balance_amount'] + $totalOverdueForStructure, 2) ?>
                                                                        </strong>
                                                                    </td>
                                                                </tr>
                                                            <?php endif; ?>
                                                        </table>
                                                    </div>

                                                    <?php if (!empty($structure['payment_details'])): ?>
                                                        <div class="alert alert-success" style="margin-top: 15px; padding: 12px;">
                                                            <h5 style="margin: 0 0 10px 0; color: #3c763d;">
                                                                <i class="fa fa-check-circle"></i> Last Payment Details
                                                            </h5>
                                                            <table class="table table-condensed"
                                                                style="margin-bottom: 0; font-size: 12px;">
                                                                <tr>
                                                                    <td style="width: 45%; border: none; padding: 4px 0;">
                                                                        <strong>Receipt #:</strong>
                                                                    </td>
                                                                    <td style="border: none; padding: 4px 0;">
                                                                        <span class="label label-success">
                                                                            <?= htmlspecialchars($structure['payment_details']['receipt_number']) ?>
                                                                        </span>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="border: none; padding: 4px 0;">
                                                                        <strong>Amount Paid:</strong>
                                                                    </td>
                                                                    <td style="border: none; padding: 4px 0;">
                                                                        Rs.
                                                                        <?= number_format($structure['payment_details']['amount_paid'], 2) ?>
                                                                    </td>
                                                                </tr>
                                                                <?php if ($structure['payment_details']['fine_applied'] > 0): ?>
                                                                    <tr>
                                                                        <td style="border: none; padding: 4px 0;">
                                                                            <strong>Fine Paid:</strong>
                                                                        </td>
                                                                        <td style="border: none; padding: 4px 0;">
                                                                            Rs.
                                                                            <?= number_format($structure['payment_details']['fine_applied'], 2) ?>
                                                                        </td>
                                                                    </tr>
                                                                <?php endif; ?>
                                                                <?php if ($structure['payment_details']['discount_applied'] > 0): ?>
                                                                    <tr>
                                                                        <td style="border: none; padding: 4px 0;">
                                                                            <strong>Discount:</strong>
                                                                        </td>
                                                                        <td style="border: none; padding: 4px 0; color: #3c763d;">
                                                                            - Rs.
                                                                            <?= number_format($structure['payment_details']['discount_applied'], 2) ?>
                                                                        </td>
                                                                    </tr>
                                                                <?php endif; ?>
                                                                <tr>
                                                                    <td style="border: none; padding: 4px 0;">
                                                                        <strong>Payment Date:</strong>
                                                                    </td>
                                                                    <td style="border: none; padding: 4px 0;">
                                                                        <?= date('d-M-Y', strtotime($structure['payment_details']['payment_date'])) ?>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="border: none; padding: 4px 0;">
                                                                        <strong>Payment Mode:</strong>
                                                                    </td>
                                                                    <td style="border: none; padding: 4px 0;">
                                                                        <span class="label label-info">
                                                                            <?= ucfirst($structure['payment_details']['payment_mode']) ?>
                                                                        </span>
                                                                    </td>
                                                                </tr>
                                                                <?php if (!empty($structure['payment_details']['remarks'])): ?>
                                                                    <tr>
                                                                        <td style="border: none; padding: 4px 0;">
                                                                            <strong>Remarks:</strong>
                                                                        </td>
                                                                        <td style="border: none; padding: 4px 0; font-style: italic;">
                                                                            <?= htmlspecialchars($structure['payment_details']['remarks']) ?>
                                                                        </td>
                                                                    </tr>
                                                                <?php endif; ?>
                                                            </table>
                                                        </div>
                                                    <?php endif; ?>
                                                    <?php if ($structure['balance_amount'] > 0): ?>
                                                        <?php
                                                        $feeMonthValue = $structure['fee_month'] ?? $structure['created_at'] ?? '';
                                                        ?>
                                                        <button type="button" class="btn btn-success btn-block"
                                                            onclick="showPaymentModal(<?= $structure['fee_structure_id'] ?>, <?= $structure['balance_amount'] ?>, '<?= $feeMonthValue ?>', '<?= htmlspecialchars($structure['fee_group_name']) ?>', <?= $totalOverdueForStructure ?>, <?= $student['student_id'] ?>)">
                                                            <i class="ace-icon fa fa-money"></i>
                                                            Collect Payment
                                                        </button>
                                                        <?php if ($totalOverdueForStructure > 0): ?>
                                                            <div class="alert alert-warning"
                                                                style="margin-top: 10px; padding: 8px; font-size: 12px;">
                                                                <i class="fa fa-warning"></i>
                                                                <strong>Note:</strong> Rs.
                                                                <?= number_format($totalOverdueForStructure, 2) ?> overdue charge will
                                                                be auto-added.
                                                            </div>
                                                        <?php endif; ?>
                                                    <?php else: ?>
                                                        <div class="alert alert-success"
                                                            style="margin: 0; padding: 10px; text-align: center;">
                                                            <i class="fa fa-check-circle"></i>
                                                            <strong>Fully Paid</strong>
                                                        </div>
                                                        <?php if (!empty($structure['payment_details'])): ?>
                                                            <button type="button" class="btn btn-primary btn-block"
                                                                style="margin-top: 10px;"
                                                                onclick="printReceipt(<?= $structure['payment_details']['payment_id'] ?? 0 ?>)">
                                                                <i class="fa fa-print"></i> Print Receipt
                                                            </button>
                                                        <?php endif; ?>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Payment History -->
                <?php if (!empty($payment_history)): ?>
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="widget-box">
                                <div class="widget-header">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-history"></i>
                                        Payment History
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main padding-4">
                                        <table class="table table-striped table-bordered no-item">
                                            <thead>
                                                <tr>
                                                    <th>Receipt #</th>
                                                    <th>Fee Month</th>
                                                    <th>Payment Date</th>
                                                    <th class="text-right">Amount</th>
                                                    <th>Mode</th>
                                                    <th>Discount</th>
                                                    <th>Fine</th>
                                                    <th>Status</th>
                                                    <th>Remarks</th>
                                                    <th class="text-center">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($payment_history as $payment): ?>
                                                    <tr
                                                        <?= ($payment['status'] == 'reversed') ? 'style="opacity: 0.6; background: #f9f9f9;"' : '' ?>>
                                                        <td>
                                                            <strong><?= $payment['receipt_number'] ?></strong>
                                                            <?php if ($payment['status'] == 'reversed'): ?>
                                                                <br><span class="label label-danger" style="font-size: 10px;">
                                                                    <i class="fa fa-undo"></i> REVERSED
                                                                </span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <?php if (!empty($payment['fee_month'])): ?>
                                                                <span class="label label-primary">
                                                                    <i class="fa fa-calendar"></i>
                                                                    <?= date('M Y', strtotime($payment['fee_month'])) ?>
                                                                </span>
                                                            <?php else: ?>
                                                                -
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <?= date('d-M-Y', strtotime($payment['payment_date'])) ?>
                                                            <?php if ($payment['status'] == 'reversed' && !empty($payment['reversed_at'])): ?>
                                                                <br><small style="color: #d9534f;">
                                                                    <i class="fa fa-clock-o"></i> Reversed:
                                                                    <?= date('d-M-Y', strtotime($payment['reversed_at'])) ?>
                                                                </small>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td class="text-right">
                                                            <span
                                                                <?= ($payment['status'] == 'reversed') ? 'style="text-decoration: line-through; color: #999;"' : '' ?>>
                                                                Rs. <?= number_format($payment['amount_paid'], 2) ?>
                                                            </span>
                                                        </td>
                                                        <td><span
                                                                class="label <?= ($payment['status'] == 'reversed') ? 'label-default' : 'label-info' ?>"><?= ucfirst($payment['payment_mode']) ?></span>
                                                        </td>
                                                        <td>Rs. <?= number_format($payment['discount_applied'] ?? 0, 2) ?></td>
                                                        <td>Rs. <?= number_format($payment['fine_applied'] ?? 0, 2) ?></td>
                                                        <td>
                                                            <?php if ($payment['status'] == 'reversed'): ?>
                                                                <span class="label label-danger">Reversed</span>
                                                                <?php if (!empty($payment['reversal_reason'])): ?>
                                                                    <br><small style="color: #666; font-style: italic;">
                                                                        <?= htmlspecialchars($payment['reversal_reason']) ?>
                                                                    </small>
                                                                <?php endif; ?>
                                                            <?php else: ?>
                                                                <span class="label label-success">Success</span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td><?= htmlspecialchars($payment['remarks'] ?? '-') ?></td>
                                                        <td class="text-center">
                                                            <?php if ($payment['status'] == 'success' && $can['can_delete'] == 1): ?>
                                                                <button type="button" class="btn btn-xs btn-danger"
                                                                    onclick="revertPayment(<?= $payment['payment_id'] ?>, '<?= addslashes($payment['receipt_number']) ?>', <?= $payment['amount_paid'] ?>, <?= $student['student_id'] ?>)"
                                                                    title="Revert this payment">
                                                                    <i class="fa fa-undo"></i> Revert
                                                                </button>
                                                            <?php elseif ($payment['status'] == 'reversed'): ?>
                                                                <span class="text-muted" style="font-size: 11px;">
                                                                    <i class="fa fa-ban"></i> Reversed
                                                                </span>
                                                            <?php endif; ?>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Payment Modal Styles -->
<style>
    .payment-modal-content {
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
        border-radius: 8px;
        border: none;
    }

    .payment-modal-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 8px 8px 0 0;
        padding: 20px 25px;
        border: none;
    }

    .payment-modal-header .close {
        color: white;
        opacity: 0.8;
        font-size: 28px;
        font-weight: 300;
        text-shadow: none;
    }

    .payment-modal-header .close:hover {
        opacity: 1;
    }

    .payment-modal-header h4 {
        margin: 0;
        font-size: 24px;
        font-weight: 600;
    }

    .payment-modal-body {
        padding: 30px;
        background: #f8f9fa;
        overflow-y: visible;
    }

    .payment-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
        margin-bottom: 20px;
    }

    .payment-grid-full {
        grid-column: 1 / -1;
    }

    .payment-form-group {
        background: white;
        border-radius: 6px;
        padding: 15px;
        border: 1px solid #e9ecef;
        transition: all 0.3s ease;
    }

    .payment-form-group:hover {
        border-color: #667eea;
        box-shadow: 0 2px 8px rgba(102, 126, 234, 0.15);
    }

    .payment-form-group label {
        display: block;
        font-weight: 600;
        font-size: 13px;
        color: #495057;
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .payment-form-group label i {
        margin-right: 5px;
        color: #667eea;
    }

    .payment-form-group .form-control {
        border: 1px solid #dee2e6;
        border-radius: 4px;
        padding: 10px 12px;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .payment-form-group .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.15);
    }

    .payment-form-group .help-text {
        display: block;
        font-size: 11px;
        color: #6c757d;
        margin-top: 5px;
    }

    .summary-card {
        background: linear-gradient(135deg, #667eea15 0%, #764ba215 100%);
        border: 2px solid #667eea;
        border-radius: 8px;
        padding: 20px;
        margin-top: 20px;
    }

    .summary-card-title {
        font-size: 15px;
        font-weight: 700;
        color: #667eea;
        margin-bottom: 15px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        border-bottom: 1px dashed #dee2e6;
    }

    .summary-row:last-child {
        border-bottom: none;
        font-weight: 700;
        font-size: 18px;
        color: #667eea;
        padding-top: 15px;
        margin-top: 10px;
        border-top: 2px solid #667eea;
    }

    .summary-label {
        font-weight: 600;
        color: #495057;
        font-size: 14px;
    }

    .summary-value {
        font-weight: 700;
        font-size: 16px;
    }

    .alert-payment-info {
        background: linear-gradient(135deg, #e3f2fd 0%, #f3e5f5 100%);
        border-left: 4px solid #667eea;
        border-radius: 4px;
        padding: 12px 15px;
        margin-bottom: 20px;
        font-size: 13px;
    }

    .modal-footer-custom {
        padding: 20px 30px;
        background: white;
        border-radius: 0 0 8px 8px;
        border-top: 2px solid #e9ecef;
    }

    .btn-payment-submit {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 12px 35px;
        font-size: 16px;
        font-weight: 600;
        border-radius: 5px;
        transition: all 0.3s ease;
    }

    .btn-payment-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        color: white;
    }

    .btn-payment-cancel {
        padding: 12px 35px;
        font-size: 16px;
        border-radius: 5px;
        border: 2px solid #6c757d;
        background: white;
        color: #6c757d;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-payment-cancel:hover {
        background: #6c757d;
        color: white;
    }

    /* Modal Dialog Size */
    #paymentModal .modal-dialog {
        max-width: 750px;
    }

    /* Remove any default scrolling */
    #paymentModal .modal-body {
        overflow-x: hidden;
        overflow-y: visible;
    }

    /* Input focus effects */
    .payment-form-group input[type="number"]:focus,
    .payment-form-group input[type="date"]:focus,
    .payment-form-group select:focus,
    .payment-form-group textarea:focus {
        outline: none;
    }

    /* Required field indicator */
    .payment-form-group label .text-danger {
        font-size: 14px;
        margin-left: 3px;
    }

    /* Help text styling */
    .payment-form-group .help-text strong {
        font-weight: 700;
    }
</style>

<!-- Payment Modal removed - using SweetAlert2 instead -->

<script>
    let currentBalance = 0;
    let currentOverdue = 0;

    function showPaymentModal(feeStructureId, balance, feeMonth, feeGroupName, overdueAmount, studentId) {
        // Format fee month display
        let feeMonthDisplay = feeGroupName;
        if (feeMonth) {
            const monthNames = ['January', 'February', 'March', 'April', 'May', 'June',
                'July', 'August', 'September', 'October', 'November', 'December'
            ];
            const date = new Date(feeMonth);
            const monthYear = monthNames[date.getMonth()] + ' ' + date.getFullYear();
            feeMonthDisplay = feeGroupName + ' - ' + monthYear;
        }

        // Generate discount options
        const discountOptions = `
            <option value="">No Discount</option>
            <?php foreach ($discounts as $discount): ?>
            <option value="<?= $discount['discount_id'] ?>" 
                    data-type="<?= $discount['discount_type'] ?>" 
                    data-value="<?= $discount['discount_value'] ?>">
                <?= htmlspecialchars($discount['name']) ?> - 
                <?= $discount['discount_type'] === 'percentage' ? $discount['discount_value'] . '%' : 'Rs. ' . number_format($discount['discount_value'], 2) ?>
            </option>
            <?php endforeach; ?>
        `;

        Swal.fire({
            title: '<i class="fa fa-money"></i> Collect Payment',
            html: `
                <style>
                    .swal-payment-grid {
                        display: grid;
                        grid-template-columns: repeat(4, 1fr);
                        gap: 12px;
                        text-align: left;
                        margin-bottom: 15px;
                    }
                    .swal-payment-full {
                        grid-column: 1 / -1;
                    }
                    .swal-form-group {
                        margin-bottom: 0;
                    }
                    .swal-form-group label {
                        display: block;
                        font-weight: 600;
                        font-size: 11px;
                        margin-bottom: 4px;
                        color: #333;
                    }
                    .swal-form-group label span {
                        color: red;
                    }
                    .swal-form-group input,
                    .swal-form-group select,
                    .swal-form-group textarea {
                        width: 100%;
                        padding: 6px 8px;
                        border: 1px solid #ddd;
                        border-radius: 4px;
                        font-size: 13px;
                    }
                    .swal-form-group input:focus,
                    .swal-form-group select:focus,
                    .swal-form-group textarea:focus {
                        outline: none;
                        border-color: #667eea;
                    }
                    .swal-form-group small {
                        display: block;
                        font-size: 10px;
                        color: #666;
                        margin-top: 2px;
                    }
                    .swal-summary {
                        background: #f8f9fa;
                        padding: 12px;
                        border-radius: 6px;
                        margin-top: 10px;
                    }
                    .swal-summary-title {
                        font-weight: 700;
                        font-size: 13px;
                        margin-bottom: 8px;
                        color: #333;
                        text-align: left;
                    }
                    .swal-summary-row {
                        display: flex;
                        justify-content: space-between;
                        padding: 4px 0;
                        border-bottom: 1px dashed #ddd;
                        font-size: 13px;
                    }
                    .swal-summary-row:last-child {
                        border-bottom: none;
                        border-top: 2px solid #333;
                        padding-top: 8px;
                        margin-top: 4px;
                        font-weight: 700;
                        font-size: 15px;
                    }
                    .swal-summary-label {
                        font-weight: 600;
                        color: #666;
                    }
                    .swal-summary-value {
                        font-weight: 700;
                    }
                    .swal-verification-box {
                        background: #e8f5e9;
                        border: 2px solid #4caf50;
                        border-radius: 6px;
                        padding: 10px;
                        margin-top: 8px;
                        text-align: center;
                    }
                    .swal-verification-box.partial {
                        background: #fff3e0;
                        border-color: #ff9800;
                    }
                    .swal-verification-title {
                        font-size: 11px;
                        color: #666;
                        margin-bottom: 4px;
                    }
                    .swal-verification-amount {
                        font-size: 18px;
                        font-weight: 700;
                        color: #4caf50;
                    }
                    .swal-verification-amount.partial {
                        color: #ff9800;
                    }
                    .swal2-html-container {
                        max-height: none !important;
                        overflow: visible !important;
                    }
                    .swal2-popup {
                        overflow: visible !important;
                    }
                </style>
                
                <div style="background: #e3f2fd; padding: 8px 10px; border-radius: 4px; margin-bottom: 12px; text-align: left; font-size: 13px;">
                    <i class="fa fa-info-circle"></i>
                    <strong>Fee For:</strong> ${feeMonthDisplay}
                    ${overdueAmount > 0 ? '<span style="color: #d9534f; margin-left: 10px;"><i class="fa fa-warning"></i> Overdue: Rs. ' + overdueAmount.toFixed(2) + '</span>' : ''}
                </div>

                <div class="swal-payment-grid">
                    <div class="swal-form-group">
                        <label>Payment Date <span>*</span></label>
                        <input type="date" id="swal_payment_date" value="<?= date('Y-m-d') ?>" required>
                                        </div>
                    <div class="swal-form-group">
                        <label>Payment Mode <span>*</span></label>
                        <select id="swal_payment_mode" required style="height: 32px;">
                            <option value="cash">Cash</option>
                            <option value="cheque">Cheque</option>
                            <option value="bank_transfer">Bank Transfer</option>
                            <option value="online">Online Payment</option>
                            <option value="card">Card</option>
                        </select>
                                        </div>
                    <div class="swal-form-group">
                        <label>Fee Amount <span>*</span></label>
                        <input type="number" id="swal_fee_amount" value="${balance.toFixed(2)}" step="0.01" min="1" required>
                        <small>Balance: Rs. ${balance.toFixed(2)}</small>
                                        </div>
                    <div class="swal-form-group">
                        <label>Fine Amount</label>
                        <input type="number" id="swal_fine_applied" value="${overdueAmount.toFixed(2)}" step="0.01" min="0">
                        <small>Overdue/late fine</small>
                                        </div>
                    <div class="swal-form-group">
                        <label style="color: #667eea;">Total Amount (Paid) <span>*</span></label>
                        <input type="number" id="swal_amount_paid" value="${(balance + overdueAmount).toFixed(2)}" step="0.01" min="1" readonly style="background: #f0f4ff; font-weight: 700; color: #667eea; border: 2px solid #667eea;">
                        <small style="color: #667eea;"><i class="fa fa-info-circle"></i> Fee + Fine (Auto-calculated)</small>
                                        </div>
                    <div class="swal-form-group">
                        <label>Discount</label>
                        <select id="swal_discount_selector" style="height: 32px;">
                            ${discountOptions}
                        </select>
                    </div>
                    <div class="swal-form-group">
                        <label>Discount Amount</label>
                        <input type="number" id="swal_discount_applied" value="0" step="0.01" min="0" readonly>
                        <small>Calculated amount</small>
                    </div>
                    <div class="swal-form-group swal-payment-full">
                        <label>Remarks (Optional)</label>
                        <textarea id="swal_remarks" rows="2" placeholder="Enter transaction reference..." style="resize: none;"></textarea>
                    </div>
                </div>

                <div class="swal-summary">
                    <div class="swal-summary-title">
                        <i class="fa fa-calculator"></i> Payment Summary
                    </div>
                    <div class="swal-summary-row">
                        <span class="swal-summary-label">Fee Amount:</span>
                        <span class="swal-summary-value" id="swal_original_balance">Rs. ${balance.toFixed(2)}</span>
                    </div>
                    <div class="swal-summary-row">
                        <span class="swal-summary-label">Discount (-):</span>
                        <span class="swal-summary-value" id="swal_discount_display">Rs. 0.00</span>
                    </div>
                    <div class="swal-summary-row">
                        <span class="swal-summary-label">Fine (+):</span>
                        <span class="swal-summary-value" id="swal_fine_display">Rs. ${overdueAmount.toFixed(2)}</span>
                    </div>
                    <div class="swal-summary-row">
                        <span class="swal-summary-label">Net Payable:</span>
                        <span class="swal-summary-value" id="swal_net_payable">Rs. ${(balance + overdueAmount).toFixed(2)}</span>
                    </div>
                </div>
                
                <div id="swal_verification_box" class="swal-verification-box">
                    <div class="swal-verification-title">Expected Balance After Payment</div>
                    <div class="swal-verification-amount" id="swal_expected_balance">Rs. 0.00</div>
                    <small id="swal_payment_status" style="font-size: 11px; color: #666;">
                        <i class="fa fa-check-circle"></i> FULLY PAID
                    </small>
                </div>
            `,
            width: 1200,
            showCancelButton: true,
            confirmButtonText: '<i class="fa fa-check-circle"></i> Collect Payment',
            cancelButtonText: '<i class="fa fa-times"></i> Cancel',
            confirmButtonColor: '#5cb85c',
            cancelButtonColor: '#d33',
            didOpen: () => {
                // Store original balance and total payable
                const originalBalance = balance;
                const totalPayable = balance + overdueAmount;

                // Add event listeners for real-time calculations
                // Listen to Fee Amount and Fine Amount changes
                $('#swal_fee_amount, #swal_fine_applied, #swal_discount_applied').on('input', function() {
                    const feeAmount = parseFloat($('#swal_fee_amount').val()) || 0;
                    const fine = parseFloat($('#swal_fine_applied').val()) || 0;
                    const discount = parseFloat($('#swal_discount_applied').val()) || 0;

                    // Calculate Total Amount (Fee + Fine) - This is paid_amount
                    const totalAmount = feeAmount + fine;
                    $('#swal_amount_paid').val(totalAmount.toFixed(2));

                    // Calculate Net Payable after discount
                    const netPayable = Math.max(0, totalAmount - discount);

                    // Calculate expected balance after payment
                    // Current Balance + Fine - Fee Amount Paying
                    const expectedBalance = Math.max(0, (originalBalance + fine) - totalAmount);

                    $('#swal_original_balance').text('Rs. ' + feeAmount.toFixed(2));
                    $('#swal_discount_display').text('Rs. ' + discount.toFixed(2));
                    $('#swal_fine_display').text('Rs. ' + fine.toFixed(2));
                    $('#swal_net_payable').text('Rs. ' + netPayable.toFixed(2));

                    // Update expected balance display
                    $('#swal_expected_balance').text('Rs. ' + expectedBalance.toFixed(2));

                    // Update verification box styling and status
                    const verificationBox = $('#swal_verification_box');
                    const expectedBalanceElem = $('#swal_expected_balance');
                    const statusElem = $('#swal_payment_status');

                    if (expectedBalance <= 0) {
                        verificationBox.removeClass('partial').css('background', '#e8f5e9').css(
                            'border-color', '#4caf50');
                        expectedBalanceElem.removeClass('partial').css('color', '#4caf50');
                        statusElem.html(
                            '<i class="fa fa-check-circle"></i> FULLY PAID - paid_amount (Rs. ' +
                            totalAmount.toFixed(2) + ') = net_amount + fine_amount'
                        );
                    } else {
                        verificationBox.addClass('partial').css('background', '#fff3e0').css(
                            'border-color', '#ff9800');
                        expectedBalanceElem.addClass('partial').css('color', '#ff9800');
                        statusElem.html('<i class="fa fa-info-circle"></i> PARTIAL PAYMENT - Rs. ' +
                            expectedBalance.toFixed(2) + ' balance remaining');
                    }
                });

                // Trigger initial calculation
                $('#swal_fee_amount').trigger('input');

                // Discount selector change handler
                $('#swal_discount_selector').on('change', function() {
                    const selectedOption = $(this).find('option:selected');
                    const discountType = selectedOption.data('type');
                    const discountValue = parseFloat(selectedOption.data('value')) || 0;
                    const feeAmount = parseFloat($('#swal_fee_amount').val()) || 0;
                    const fine = parseFloat($('#swal_fine_applied').val()) || 0;
                    const totalAmount = feeAmount + fine;

                    if (discountType && discountValue > 0) {
                        let calculatedDiscount = 0;
                        if (discountType === 'percentage') {
                            // Apply discount to total amount (fee + fine)
                            calculatedDiscount = (totalAmount * discountValue) / 100;
                        } else {
                            calculatedDiscount = discountValue;
                        }
                        calculatedDiscount = Math.min(calculatedDiscount, totalAmount);
                        $('#swal_discount_applied').val(calculatedDiscount.toFixed(2));
                    } else {
                        $('#swal_discount_applied').val(0);
                    }
                    // Trigger recalculation of balance and net payable
                    $('#swal_fee_amount').trigger('input');
                });

                // Double-click to edit discount
                $('#swal_discount_applied').on('dblclick', function() {
                    $(this).prop('readonly', false).focus();
                    $('#swal_discount_selector').val('');
                });

                // Also recalculate on manual discount edit
                $('#swal_discount_applied').on('blur', function() {
                    $('#swal_fee_amount').trigger('input');
                });
            },
            preConfirm: () => {
                const feeAmount = parseFloat($('#swal_fee_amount').val()) || 0;
                const fine = parseFloat($('#swal_fine_applied').val()) || 0;
                const totalAmount = parseFloat($('#swal_amount_paid').val()) || 0; // Total Amount (Fee + Fine)
                const discount = parseFloat($('#swal_discount_applied').val()) || 0;
                const paymentDate = $('#swal_payment_date').val();
                const paymentMode = $('#swal_payment_mode').val();
                const remarks = $('#swal_remarks').val();

                // Validations
                if (feeAmount <= 0) {
                    Swal.showValidationMessage('Fee amount must be greater than zero!');
                    return false;
                }

                if (totalAmount <= 0) {
                    Swal.showValidationMessage('Total amount must be greater than zero!');
                    return false;
                }

                if (discount > totalAmount) {
                    Swal.showValidationMessage('Discount cannot exceed total amount (fee + fine)!');
                    return false;
                }

                if (!paymentDate) {
                    Swal.showValidationMessage('Payment date is required!');
                    return false;
                }

                return {
                    fee_structure_id: feeStructureId,
                    fee_month: feeMonth,
                    fee_amount: feeAmount, // Individual fee amount
                    amount_paid: totalAmount, // Total Amount (Fee + Fine) - This goes to paid_amount column
                    fine_applied: fine,
                    discount_applied: discount,
                    payment_date: paymentDate,
                    payment_mode: paymentMode,
                    remarks: remarks
                };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // Show confirmation with payment details
                const data = result.value;
                const netPayable = data.amount_paid - data.discount_applied; // Total Amount - Discount

                Swal.fire({
                    title: 'Confirm Payment',
                    html: `
                        <div style="text-align: left; padding: 10px;">
                            <table style="width: 100%; font-size: 14px;">
                                <tr><td><strong>Payment Date:</strong></td><td>${data.payment_date}</td></tr>
                                <tr><td><strong>Payment Mode:</strong></td><td>${data.payment_mode.toUpperCase()}</td></tr>
                                <tr><td><strong>Fee Amount:</strong></td><td>Rs. ${data.fee_amount.toFixed(2)}</td></tr>
                                ${data.fine_applied > 0 ? `<tr><td><strong>Fine (+):</strong></td><td>Rs. ${data.fine_applied.toFixed(2)}</td></tr>` : ''}
                                <tr style="background: #f0f4ff;"><td><strong>Total Amount:</strong></td><td><strong>Rs. ${data.amount_paid.toFixed(2)}</strong></td></tr>
                                ${data.discount_applied > 0 ? `<tr><td><strong>Discount (-):</strong></td><td>Rs. ${data.discount_applied.toFixed(2)}</td></tr>` : ''}
                                <tr style="border-top: 2px solid #333; font-weight: bold;">
                                    <td><strong>Net Payable:</strong></td>
                                    <td><strong>Rs. ${netPayable.toFixed(2)}</strong></td>
                                </tr>
                            </table>
                        </div>
                    `,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: '<i class="fa fa-check"></i> Confirm & Process',
                    cancelButtonText: '<i class="fa fa-arrow-left"></i> Go Back',
                    confirmButtonColor: '#5cb85c',
                    cancelButtonColor: '#6c757d',
                }).then((confirmResult) => {
                    if (confirmResult.isConfirmed) {
                        // Show processing indicator
                        Swal.fire({
                            title: 'Processing Payment...',
                            html: '<i class="fa fa-spinner fa-spin" style="font-size: 48px;"></i><br><br>Please wait while we process your payment',
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            showConfirmButton: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });

                        // Submit payment via form
                        const form = $('<form>', {
                            'method': 'POST',
                            'action': 'index.php?r=fee/feedetails&id=' + studentId
                        });

                        // Add all form fields
                        form.append($('<input>', {
                            'type': 'hidden',
                            'name': '_csrf',
                            'value': '<?= Yii::$app->request->getCsrfToken() ?>'
                        }));
                        form.append($('<input>', {
                            'type': 'hidden',
                            'name': 'fee_structure_id',
                            'value': data.fee_structure_id
                        }));
                        form.append($('<input>', {
                            'type': 'hidden',
                            'name': 'fee_month',
                            'value': data.fee_month
                        }));
                        form.append($('<input>', {
                            'type': 'hidden',
                            'name': 'fee_amount',
                            'value': data.fee_amount
                        }));
                        form.append($('<input>', {
                            'type': 'hidden',
                            'name': 'amount_paid',
                            'value': data.amount_paid
                        }));
                        form.append($('<input>', {
                            'type': 'hidden',
                            'name': 'fine_applied',
                            'value': data.fine_applied
                        }));
                        form.append($('<input>', {
                            'type': 'hidden',
                            'name': 'discount_applied',
                            'value': data.discount_applied
                        }));
                        form.append($('<input>', {
                            'type': 'hidden',
                            'name': 'payment_date',
                            'value': data.payment_date
                        }));
                        form.append($('<input>', {
                            'type': 'hidden',
                            'name': 'payment_mode',
                            'value': data.payment_mode
                        }));
                        form.append($('<input>', {
                            'type': 'hidden',
                            'name': 'remarks',
                            'value': data.remarks
                        }));

                        // Append to body and submit
                        $('body').append(form);

                        console.log('Payment Form Data:', {
                            fee_structure_id: data.fee_structure_id,
                            fee_amount: data.fee_amount,
                            amount_paid: data.amount_paid,
                            fine_applied: data.fine_applied,
                            discount_applied: data.discount_applied,
                            payment_date: data.payment_date,
                            payment_mode: data.payment_mode,
                            fee_month: data.fee_month,
                            remarks: data.remarks,
                            note: 'amount_paid = fee_amount + fine_applied = ' + data.amount_paid
                        });

                        form.submit();
                    }
                });
            }
        });
    }
    $(document).ready(function() {
        // Month filter handler - without page refresh
        $('#monthFilter').on('change', function() {
            const selectedValue = $(this).val();
            const studentId = <?= $student['student_id'] ?>;

            if (selectedValue) {
                const [year, month] = selectedValue.split('-');
                filterFeeStructures(selectedValue);
                updateFilterMessage(selectedValue, true);
            } else {
                // Show all fee structures
                $('.fee-structure-item').show();
                updateFilterMessage('', false);
            }
        });

        // Function to filter fee structures
        function filterFeeStructures(selectedMonth) {
            if (!selectedMonth) {
                $('.fee-structure-item').show();
                return;
            }

            const [selectedYear, selectedMonthNum] = selectedMonth.split('-');

            $('.fee-structure-item').each(function() {
                const feeMonth = $(this).data('fee-month');

                if (!feeMonth) {
                    $(this).hide();
                    return;
                }

                const [feeYear, feeMonthNum] = feeMonth.split('-');

                // Show if fee month is less than or equal to selected month (cumulative)
                if (feeYear < selectedYear ||
                    (feeYear == selectedYear && feeMonthNum <= selectedMonthNum)) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        }

        // Function to update filter message
        function updateFilterMessage(selectedMonth, show) {
            const filterMessageContainer = $('#filterMessageContainer');
            const clearBtn = $('#clearFilterBtn');

            if (show && selectedMonth) {
                const [year, month] = selectedMonth.split('-');
                const monthNames = ['', 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August',
                    'September', 'October', 'November', 'December'
                ];
                const selectedMonthName = monthNames[parseInt(month)];

                filterMessageContainer.html(`
                    <div class="col-sm-12">
                        <div class="alert alert-success" style="padding: 12px 15px; border-left: 4px solid #5cb85c;">
                            <i class="fa fa-filter"></i>
                            <strong>Cumulative View Active:</strong> Showing all fees up to and including
                            <strong style="font-size: 15px;">${selectedMonthName} ${year}</strong>
                            <br>
                            <small><i class="fa fa-info-circle"></i> This includes all pending fees from previous months</small>
                        </div>
                    </div>
                `).show();
                clearBtn.show();
            } else {
                filterMessageContainer.hide();
                clearBtn.hide();
            }
        }

        // Clear filter button handler
        $(document).on('click', '#clearFilterBtn', function(e) {
            e.preventDefault();
            $('#monthFilter').val('').trigger('change');
        });

        // Initialize: Check if there's a filter applied on page load
        const initialFilter = $('#monthFilter').val();
        if (initialFilter) {
            filterFeeStructures(initialFilter);
            updateFilterMessage(initialFilter, true);
        }
    });

    // Print receipt function with preview
    function printReceipt(paymentId) {
        if (!paymentId || paymentId === 0) {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Invalid payment ID',
                timer: 2000
            });
            return;
        }

        // Show loading
        Swal.fire({
            title: 'Loading Receipt Preview...',
            html: '<i class="fa fa-spinner fa-spin" style="font-size: 48px;"></i><br><br>Please wait',
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        // Fetch receipt HTML via AJAX
        $.ajax({
            url: `index.php?r=fee/printreceipt&payment_id=${paymentId}`,
            type: 'GET',
            success: function(receiptHtml) {
                // Create modal panel HTML
                const modalHtml = `
                    <!-- Overlay -->
                    <div id="receiptModalOverlay" style="
                        position: fixed;
                        top: 0;
                        left: 0;
                        width: 100%;
                        height: 100%;
                        background: rgba(0, 0, 0, 0.5);
                        z-index: 9998;
                        opacity: 0;
                        transition: opacity 0.3s ease;
                    "></div>
                    
                    <!-- Modal Panel -->
                    <div id="receiptModal" style="
                        position: fixed;
                        top: 50%;
                        left: 50%;
                        transform: translate(-50%, -50%) scale(0.8);
                        width: 50%;
                        height: 85vh;
                        background: white;
                        z-index: 9999;
                        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
                        border-radius: 8px;
                        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                        display: flex;
                        flex-direction: column;
                    ">
                        <!-- Header -->
                        <div style="
                            color: black;
                            padding: 15px 20px;
                            display: flex;
                            justify-content: space-between;
                            align-items: center;
                            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
                            flex-shrink: 0;
                            border-radius: 8px 8px 0 0;
                        ">
                            <h3 style="margin: 0; font-size: 18px; font-weight: bold;">
                                <i class="fa fa-file-text-o"></i> Fee Receipt Preview
                            </h3>
                            <button onclick="closeModalReceipt()" style="
                                background: transparent;
                                border: none;
                                color: white;
                                font-size: 24px;
                                cursor: pointer;
                                padding: 0;
                                width: 30px;
                                height: 30px;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                border-radius: 50%;
                                transition: background 0.2s;
                            " onmouseover="this.style.background='rgba(255,255,255,0.2)'" 
                               onmouseout="this.style.background='transparent'">
                                <i class="fa fa-times"></i>
                            </button>
                        </div>
                        
                        <!-- Receipt Content Area -->
                        <div id="receiptContentArea" style="
                            flex: 1;
                            overflow: hidden;
                            background: #f0f0f0;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            padding: 0;
                        ">
                            <div id="receiptPreview" style="
                                width: 100%;
                                height: 100%;
                                overflow: hidden;
                                background: white;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                            ">
                                ${receiptHtml}
                            </div>
                        </div>
                        
                        <!-- Action Buttons -->
                        <div style="
                            padding: 15px 20px;
                            background: white;
                            border-top: 1px solid #e0e0e0;
                            display: flex;
                            gap: 10px;
                            justify-content: center;
                            flex-shrink: 0;
                            border-radius: 0 0 8px 8px;
                        ">
                            <button onclick="printModalReceipt(${paymentId})" style="
                                background: #2c5aa0;
                                color: white;
                                border: none;
                                padding: 12px 30px;
                                border-radius: 5px;
                                font-size: 14px;
                                font-weight: bold;
                                cursor: pointer;
                                transition: all 0.3s;
                                box-shadow: 0 2px 5px rgba(44, 90, 160, 0.3);
                            " onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 8px rgba(44, 90, 160, 0.4)'"
                               onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 5px rgba(44, 90, 160, 0.3)'">
                                <i class="fa fa-download"></i> Download PDF
                            </button>
                            <button onclick="printReceiptContent()" style="
                                background: #28a745;
                                color: white;
                                border: none;
                                padding: 12px 30px;
                                border-radius: 5px;
                                font-size: 14px;
                                font-weight: bold;
                                cursor: pointer;
                                transition: all 0.3s;
                                box-shadow: 0 2px 5px rgba(40, 167, 69, 0.3);
                            " onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 8px rgba(40, 167, 69, 0.4)'"
                               onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 5px rgba(40, 167, 69, 0.3)'">
                                <i class="fa fa-print"></i> Print
                            </button>
                        </div>
                    </div>
                    
                    <style>
                        #receiptPreview .print-buttons {
                            display: none !important;
                        }
                        
                        #receiptPreview .receipt-container {
                            border: none !important;
                            margin: 0 !important;
                            padding: 0 !important;
                            transform-origin: center center;
                            max-width: 100% !important;
                        }
                        
                        #receiptPreview .watermark {
                            opacity: 0.03 !important;
                        }
                    </style>
                `;

                // Append to body
                $('body').append(modalHtml);

                // Remove print buttons
                $('#receiptPreview .print-buttons').remove();

                // Animate overlay fade in
                setTimeout(() => {
                    $('#receiptModalOverlay').css('opacity', '1');
                }, 10);

                // Animate modal scale in
                setTimeout(() => {
                    $('#receiptModal').css('transform', 'translate(-50%, -50%) scale(1)');
                }, 10);

                // Scale receipt to fit without scrolling
                setTimeout(() => {
                    scaleReceiptToFit();
                }, 500);

                // Auto-hide loading message
                Swal.close();

                // Close on overlay click
                $('#receiptModalOverlay').on('click', function() {
                    closeModalReceipt();
                });
            },
            error: function(xhr, status, error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to load receipt. Please try again.',
                    timer: 3000
                });
                console.error('Receipt load error:', error);
            }
        });
    }

    // Scale receipt to fit sidebar without scrolling
    function scaleReceiptToFit() {
        const receiptPreview = document.getElementById('receiptPreview');
        const receiptContainer = receiptPreview ? receiptPreview.querySelector('.receipt-container') : null;

        if (receiptContainer) {
            const containerWidth = receiptPreview.clientWidth;
            const containerHeight = receiptPreview.clientHeight;
            const contentWidth = receiptContainer.scrollWidth;
            const contentHeight = receiptContainer.scrollHeight;

            // Calculate scale to fit both width and height
            const scaleWidth = containerWidth / contentWidth;
            const scaleHeight = containerHeight / contentHeight;
            const scale = Math.min(scaleWidth, scaleHeight, 1) * 0.95;

            // Apply scale
            receiptContainer.style.transform = `scale(${scale})`;
            receiptContainer.style.transformOrigin = 'center center';
        }
    }

    // Close modal receipt
    function closeModalReceipt() {
        $('#receiptModal').css('transform', 'translate(-50%, -50%) scale(0.8)');
        $('#receiptModalOverlay').css('opacity', '0');

        setTimeout(() => {
            $('#receiptModalOverlay').remove();
            $('#receiptModal').remove();
        }, 300);
    }

    // Download PDF from modal
    function printModalReceipt(paymentId) {
        // Close modal first
        closeModalReceipt();

        // Show preparing message
        Swal.fire({
            title: 'Opening Receipt...',
            html: '<i class="fa fa-spinner fa-spin" style="font-size: 48px;"></i><br><br>Preparing your receipt for download',
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            timer: 1000,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        // Open receipt in new tab for PDF download
        setTimeout(() => {
            const printWindow = window.open(
                `index.php?r=fee/printreceipt&payment_id=${paymentId}`,
                '_blank',
                'width=900,height=700'
            );

            if (printWindow) {
                // Wait for window to load, then trigger print dialog
                printWindow.onload = function() {
                    setTimeout(() => {
                        printWindow.print();
                    }, 500);
                };
            }

            Swal.close();

            // Show instruction
            Swal.fire({
                icon: 'info',
                title: 'Ready to Download',
                html: '<strong>To save as PDF:</strong><br>1. Print dialog will open automatically<br>2. Select "Save as PDF" as destination<br>3. Click Save',
                timer: 5000,
                showConfirmButton: true,
                confirmButtonText: 'Got it!'
            });
        }, 1000);
    }

    // Print receipt content from modal/sidebar
    function printReceiptContent() {
        const receiptPreview = document.getElementById('receiptPreview');
        if (!receiptPreview) return;

        const printContent = receiptPreview.innerHTML;

        // Create a hidden iframe for printing
        const printFrame = document.createElement('iframe');
        printFrame.style.position = 'absolute';
        printFrame.style.width = '0';
        printFrame.style.height = '0';
        printFrame.style.border = 'none';

        document.body.appendChild(printFrame);

        // Write content to iframe
        const frameDoc = printFrame.contentWindow || printFrame.contentDocument;
        const doc = frameDoc.document || frameDoc;

        doc.open();
        doc.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <meta charset="UTF-8">
                <title>Print Receipt</title>
                <style>
                    body {
                        margin: 0;
                        padding: 10mm;
                        font-family: Arial, sans-serif;
                    }
                    .print-buttons {
                        display: none !important;
                    }
                    .watermark {
                        display: block !important;
                        opacity: 0.05 !important;
                    }
                    .receipt-container {
                        transform: none !important;
                        padding: 15px !important;
                    }
                    @media print {
                        body {
                            margin: 0;
                            padding: 10mm;
                        }
                        @page {
                            size: A4;
                            margin: 10mm;
                        }
                    }
                </style>
            </head>
            <body>
                ${printContent}
            </body>
            </html>
        `);
        doc.close();

        // Wait for content to load, then print
        setTimeout(() => {
            printFrame.contentWindow.focus();
            printFrame.contentWindow.print();

            // Remove iframe after printing
            setTimeout(() => {
                document.body.removeChild(printFrame);
            }, 1000);
        }, 500);
    }

    // Check for flash messages
    <?php if (Yii::$app->session->hasFlash('success')): ?>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '<?= Yii::$app->session->getFlash('success') ?>',
            timer: 3000,
            showConfirmButton: false
        });
    <?php endif; ?>

    <?php if (Yii::$app->session->hasFlash('error')): ?>
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: '<?= Yii::$app->session->getFlash('error') ?>',
            timer: 3000,
            showConfirmButton: false
        });
    <?php endif; ?>

    // Revert Payment Function
    function revertPayment(paymentId, receiptNumber, amountPaid, studentId) {
        Swal.fire({
            title: '<i class="fa fa-exclamation-triangle" style="color: #d9534f;"></i> Revert Payment?',
            html: `
                <div style="text-align: left; padding: 10px;">
                    <p><strong>Receipt Number:</strong> ${receiptNumber}</p>
                    <p><strong>Amount:</strong> Rs. ${parseFloat(amountPaid).toFixed(2)}</p>
                    <hr style="margin: 15px 0;">
                    <p style="color: #d9534f; font-weight: bold;">
                        <i class="fa fa-warning"></i> Warning: This action will:
                    </p>
                    <ul style="text-align: left; color: #666; font-size: 13px;">
                        <li>Mark this payment as reversed</li>
                        <li>Restore the balance in fee structure</li>
                        <li>Revert all amount adjustments</li>
                        <li>This action cannot be undone</li>
                    </ul>
                    <hr style="margin: 15px 0;">
                    <label for="reversal_reason" style="display: block; font-weight: bold; margin-bottom: 8px;">
                        <i class="fa fa-comment"></i> Reason for Reversal <span style="color: red;">*</span>
                    </label>
                    <textarea id="reversal_reason" class="swal2-input" 
                        placeholder="Enter detailed reason for reverting this payment..." 
                        rows="4" 
                        style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; resize: vertical; font-size: 13px;"></textarea>
                </div>
            `,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: '<i class="fa fa-undo"></i> Yes, Revert Payment',
            cancelButtonText: '<i class="fa fa-times"></i> Cancel',
            confirmButtonColor: '#d9534f',
            cancelButtonColor: '#6c757d',
            width: 600,
            preConfirm: () => {
                const reason = document.getElementById('reversal_reason').value.trim();

                if (!reason) {
                    Swal.showValidationMessage('Please provide a reason for reversal');
                    return false;
                }

                if (reason.length < 10) {
                    Swal.showValidationMessage('Reason must be at least 10 characters long');
                    return false;
                }

                return {
                    reason: reason
                };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // Show processing message
                Swal.fire({
                    title: 'Processing Reversal...',
                    html: '<i class="fa fa-spinner fa-spin" style="font-size: 48px;"></i><br><br>Please wait while we revert the payment',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Submit reversal via AJAX
                $.ajax({
                    url: 'index.php?r=fee/revertpayment',
                    type: 'POST',
                    data: {
                        payment_id: paymentId,
                        reversal_reason: result.value.reason,
                        _csrf: '<?= Yii::$app->request->getCsrfToken() ?>'
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Payment Reverted!',
                                html: `
                                    <div style="text-align: left; padding: 10px;">
                                        <p><strong>Receipt:</strong> ${receiptNumber}</p>
                                        <p><strong>Amount Restored:</strong> Rs. ${parseFloat(response.amount_restored || amountPaid).toFixed(2)}</p>
                                        <p><strong>New Balance:</strong> Rs. ${parseFloat(response.new_balance || 0).toFixed(2)}</p>
                                        <hr>
                                        <p style="color: #28a745;"><i class="fa fa-check-circle"></i> ${response.message}</p>
                                    </div>
                                `,
                                confirmButtonColor: '#28a745',
                                confirmButtonText: 'OK'
                            }).then(() => {
                                // Reload page to show updated data
                                window.location.href = 'index.php?r=fee/feedetails&id=' +
                                    studentId;
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Reversal Failed',
                                text: response.message ||
                                    'Failed to revert payment. Please try again.',
                                confirmButtonColor: '#d9534f'
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'An error occurred while reverting the payment. Please try again.',
                            confirmButtonColor: '#d9534f'
                        });
                        console.error('Reversal error:', error);
                    }
                });
            }
        });
    }
</script>