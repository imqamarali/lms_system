<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

<style>
.payment-gateway-card {
    background: white;
    border: 2px solid #e0e0e0;
    border-radius: 4px;
    padding: 20px;
    text-align: center;
    cursor: pointer;
    transition: all 0.2s ease;
    height: 100%;
    margin-bottom: 15px;
}

.payment-gateway-card:hover {
    border-color: #428bca;
    box-shadow: 0 2px 8px rgba(66, 139, 202, 0.3);
}

.payment-gateway-card.selected {
    border-color: #87b87f;
    background: #f0f9f0;
    box-shadow: 0 2px 8px rgba(135, 184, 127, 0.3);
}

.gateway-icon {
    font-size: 48px;
    margin-bottom: 10px;
}

.gateway-name {
    font-size: 16px;
    font-weight: 600;
    margin: 8px 0;
}

.gateway-description {
    font-size: 12px;
    color: #666;
}

.fee-checkbox {
    transform: scale(1.2);
    margin-right: 10px;
}

.total-box {
    background: #f5f5f5;
    border: 2px solid #87b87f;
    border-radius: 4px;
    padding: 20px;
    text-align: center;
    margin-top: 20px;
}

.total-label {
    font-size: 13px;
    color: #666;
    margin-bottom: 8px;
}

.total-amount {
    font-size: 32px;
    font-weight: 700;
    color: #87b87f;
    margin-bottom: 15px;
}

    /* Fee status row colors */
    .table tbody tr.success {
        background-color: #dff0d8 !important;
    }

    .table tbody tr.danger {
        background-color: #f2dede !important;
    }

    .table tbody tr.info {
        background-color: #d9edf7 !important;
    }

    .table tbody tr.success:hover,
    .table tbody tr.danger:hover,
    .table tbody tr.info:hover {
        opacity: 0.9;
    }
</style>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Home</a>
                </li>
                <?php if (!$isStudentRole): ?>
                <li><a href="index.php?r=students/index">Students</a></li>
                <?php endif; ?>
                <li class="active">Online Payment</li>
            </ul>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-xs-12">
                    <!-- Student Information Card -->
                    <div class="widget-box" style="margin-bottom: 15px;">
                        <div class="widget-header widget-header-flat">
                            <h4 class="widget-title">
                                <i class="ace-icon fa fa-user blue"></i>
                                Student Information
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-8">
                                <div class="row">
                                    <div class="col-sm-3">
                                        <p><i class="ace-icon fa fa-user blue"></i> <strong>Name:</strong>
                                            <?= htmlspecialchars($student['student_name']) ?></p>
                                    </div>
                                    <div class="col-sm-2">
                                        <p><i class="ace-icon fa fa-id-card green"></i> <strong>Admission:</strong>
                                            <?= htmlspecialchars($student['admission_no']) ?></p>
                                    </div>
                                    <div class="col-sm-2">
                                        <p><i class="ace-icon fa fa-hashtag orange"></i> <strong>Roll:</strong>
                                            <?= htmlspecialchars($student['roll_no']) ?></p>
                                    </div>
                                    <div class="col-sm-2">
                                        <p><i class="ace-icon fa fa-graduation-cap purple"></i> <strong>Class:</strong>
                                            <?= htmlspecialchars($student['class_name']) ?>
                                            (<?= htmlspecialchars($student['section_name']) ?>)</p>
                                    </div>
                                    <div class="col-sm-3">
                                        <p><i class="ace-icon fa fa-phone red"></i> <strong>Mobile:</strong>
                                            <?= htmlspecialchars($student['mobile_number'] ?? 'N/A') ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Statistics Cards Row -->
                    <div class="row">
                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-calculator blue"></i>
                                        Total Fee
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-blue">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-calculator"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span class="infobox-data-number">Rs.
                                                    <?= number_format($fee_summary['total_fee'] ?? 0, 0) ?></span>
                                                <div class="infobox-content">Total assigned</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-check-circle green"></i>
                                        Total Paid
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-green">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-check-circle"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span class="infobox-data-number">Rs.
                                                    <?= number_format($fee_summary['total_paid'] ?? 0, 0) ?></span>
                                                <div class="infobox-content">Amount paid</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-money orange"></i>
                                        Balance Due
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-orange">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-money"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span class="infobox-data-number">Rs.
                                                    <?= number_format($fee_summary['total_balance'] ?? 0, 0) ?></span>
                                                <div class="infobox-content">Pending payment</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-gift purple"></i>
                                        Discount
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-purple">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-gift"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span class="infobox-data-number">Rs.
                                                    <?= number_format($fee_summary['total_discount'] ?? 0, 0) ?></span>
                                                <div class="infobox-content">Total discount</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="hr hr-18 dotted hr-double"></div>

                    <!-- Payment Gateway Info (Hidden - Will show in modal) -->
                    <div id="payment-gateways-data" style="display: none;">
                        <?= json_encode($payment_gateways) ?>
                    </div>

                    <!-- Pending Approvals Section -->
                    <?php if (!empty($pending_approvals)): ?>
                        <div class="alert alert-warning" style="margin-bottom: 20px;">
                            <h4 class="alert-heading">
                                <i class="ace-icon fa fa-clock-o"></i>
                                <strong>Payments Pending Approval (<?= count($pending_approvals) ?>)</strong>
                            </h4>
                            <hr>
                            <p>The following payments have been made via card but are awaiting administrator approval before
                                being reflected in your fee records.</p>

                            <div class="table-responsive" style="margin-top: 15px;">
                                <table class="table table-bordered" style="background: white;">
                                    <thead>
                                        <tr>
                                            <th>Receipt #</th>
                                            <th>Date</th>
                                            <th>Amount</th>
                                            <th>Gateway</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($pending_approvals as $pending): ?>
                                            <tr>
                                                <td><strong><?= htmlspecialchars($pending['receipt_number']) ?></strong></td>
                                                <td><?= date('d-M-Y H:i', strtotime($pending['created_at'])) ?></td>
                                                <td><strong>Rs. <?= number_format($pending['amount_paid'], 2) ?></strong></td>
                                                <td>
                                                    <span class="label label-info">
                                                        <?= strtoupper($pending['gateway']) ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="label label-warning label-lg">
                                                        <i class="ace-icon fa fa-clock-o"></i>
                                                        Pending Approval
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>

                            <p style="margin-top: 10px; margin-bottom: 0;">
                                <i class="ace-icon fa fa-info-circle"></i>
                                <small><strong>Note:</strong> These payments will be reflected in your fee records once
                                    approved by the administrator.</small>
                            </p>
                        </div>
                    <?php endif; ?>

                    <div class="hr hr-18 dotted hr-double"></div>

                    <!-- All Fees (Paid, Pending, and Upcoming) -->
                    <?php if (!empty($all_fees)): ?>
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat">
                            <h4 class="widget-title">
                                <i class="ace-icon fa fa-list-alt orange"></i>
                                    Fee Schedule - All Months
                            </h4>
                                <?php if (!empty($pending_fees)): ?>
                            <div class="widget-toolbar">
                                <label style="margin-right: 10px;">
                                    <input type="checkbox" class="ace" id="selectAllFees"
                                        onchange="toggleAllFees(this)">
                                            <span class="lbl"> Select All Unpaid</span>
                                </label>
                                    </div>
                                <?php endif; ?>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-12">
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                    <th width="50">Select</th>
                                                <th>Fee Type</th>
                                                <th>Month/Period</th>
                                                <th>Due Date</th>
                                                    <th class="text-right">Gross Amount</th>
                                                    <th class="text-right">Paid</th>
                                                    <th class="text-right">Balance</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                                <?php foreach ($all_fees as $fee):
                                                    $isPaid = $fee['balance_amount'] <= 0;
                                                    $isOverdue = ($fee['days_overdue'] ?? 0) > 0 && !$isPaid;
                                                    $isUpcoming = $fee['fee_status'] === 'upcoming';
                                                    $rowClass = $isPaid ? 'success' : ($isOverdue ? 'danger' : ($isUpcoming ? 'info' : ''));
                                                ?>
                                                    <tr class="<?= $rowClass ?>">
                                                        <td>
                                                            <?php if (!$isPaid): ?>
                                                    <label>
                                                        <input type="checkbox" class="ace fee-checkbox"
                                                            data-fee-id="<?= $fee['fee_structure_id'] ?>"
                                                            data-amount="<?= $fee['balance_amount'] ?>">
                                                        <span class="lbl"></span>
                                                    </label>
                                                            <?php else: ?>
                                                                <i class="ace-icon fa fa-check-circle green"></i>
                                                            <?php endif; ?>
                                                </td>
                                                <td>
                                                    <strong><?= htmlspecialchars($fee['fee_type']) ?></strong>
                                                </td>
                                                        <td>
                                                            <strong><?= htmlspecialchars($fee['fee_month'] ?? 'N/A') ?></strong>
                                                        </td>
                                                <td>
                                                            <?php if (!empty($fee['due_date']) && $fee['due_date'] !== '0000-00-00'): ?>
                                                    <?= date('d-M-Y', strtotime($fee['due_date'])) ?>
                                                    <?php else: ?>
                                                    -
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-right">
                                                            <strong>Rs. <?= number_format($fee['gross_amount'], 2) ?></strong>
                                                        </td>
                                                        <td class="text-right">
                                                            <span class="text-success">Rs.
                                                                <?= number_format($fee['paid_amount'], 2) ?></span>
                                                        </td>
                                                        <td class="text-right">
                                                            <strong class="<?= $isPaid ? 'text-success' : 'text-danger' ?>">
                                                                Rs. <?= number_format($fee['balance_amount'], 2) ?>
                                                            </strong>
                                                </td>
                                                <td>
                                                            <?php if ($isPaid): ?>
                                                                <span class="label label-success">
                                                                    <i class="fa fa-check-circle"></i> Paid
                                                                </span>
                                                            <?php elseif ($isOverdue): ?>
                                                    <span class="label label-danger">
                                                                    <i class="fa fa-exclamation-circle"></i> Overdue
                                                                    (<?= $fee['days_overdue'] ?> days)
                                                                </span>
                                                            <?php elseif ($isUpcoming): ?>
                                                                <span class="label label-info">
                                                                    <i class="fa fa-clock-o"></i> Upcoming
                                                    </span>
                                                    <?php else: ?>
                                                                <span class="label label-warning">
                                                                    <i class="fa fa-clock-o"></i> Pending
                                                                </span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Total and Payment Button -->
                                    <?php if (!empty($pending_fees)): ?>
                                <div class="total-box">
                                    <div class="total-label">Selected Amount to Pay</div>
                                    <div class="total-amount" id="totalAmount">Rs. 0.00</div>
                                    <button class="btn btn-success btn-lg"
                                        onclick="checkPaymentIntegrationAndProceed()">
                                        <i class="fa fa-lock"></i> Pay Online
                                    </button>
                                        </div>
                                    <?php else: ?>
                                        <div class="alert alert-success"
                                            style="text-align: center; margin-top: 20px; padding: 20px;">
                                            <i class="ace-icon fa fa-check-circle"
                                                style="font-size: 48px; color: #87b87f; margin-bottom: 10px;"></i>
                                            <h4 style="color: #87b87f; margin: 0;">All Current Fees Paid!</h4>
                                            <p style="margin: 5px 0 0 0;">You have no pending fee payments at this time.</p>
                                        </div>
                                    <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php else: ?>
                        <div class="alert alert-info" style="text-align: center; padding: 40px;">
                            <i class="ace-icon fa fa-info-circle"
                                style="font-size: 64px; color: #5bc0de; margin-bottom: 20px;"></i>
                            <h3 style="color: #5bc0de;">No Fee Structure Found</h3>
                            <p>No fee structure has been assigned for this session yet.</p>
                    </div>
                    <?php endif; ?>

                    <!-- Recent Transactions -->
                    <?php if (!empty($recent_transactions)): ?>
                    <div class="hr hr-18 dotted hr-double"></div>

                    <div class="widget-box">
                        <div class="widget-header widget-header-flat">
                            <h4 class="widget-title">
                                <i class="ace-icon fa fa-history purple"></i>
                                Recent Transactions
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-4">
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th>Receipt #</th>
                                                <th>Date</th>
                                                <th class="text-right">Amount</th>
                                                <th>Gateway</th>
                                                <th>Transaction ID</th>
                                                <th>Status</th>
                                                    <th>Approval</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($recent_transactions as $txn): ?>
                                            <tr>
                                                <td><strong><?= htmlspecialchars($txn['receipt_number'] ?? 'N/A') ?></strong>
                                                </td>
                                                <td><?= date('d-M-Y', strtotime($txn['payment_date'])) ?></td>
                                                <td class="text-right"><strong>Rs.
                                                        <?= number_format($txn['amount_paid'], 2) ?></strong></td>
                                                <td>
                                                    <span class="label label-info">
                                                        <?= ucfirst($txn['gateway'] ?? $txn['payment_mode']) ?>
                                                    </span>
                                                </td>
                                                <td><small><?= htmlspecialchars($txn['transaction_id'] ?? 'N/A') ?></small>
                                                </td>
                                                <td>
                                                    <?php
                                                            $statusClass = $txn['status'] === 'success' ? 'success' : ($txn['status'] === 'pending' ? 'warning' : 'danger');
                                                            ?>
                                                    <span class="label label-<?= $statusClass ?>">
                                                        <?= ucfirst($txn['status']) ?>
                                                    </span>
                                                </td>
                                                        <td>
                                                            <?php
                                                            $approval = $txn['approval_status'] ?? 'approved';
                                                            if ($approval === 'pending_approval'):
                                                            ?>
                                                                <span class="label label-warning">
                                                                    <i class="ace-icon fa fa-clock-o"></i>
                                                                    Pending
                                                                </span>
                                                            <?php elseif ($approval === 'approved'): ?>
                                                                <span class="label label-success">
                                                                    <i class="ace-icon fa fa-check"></i>
                                                                    Approved
                                                                </span>
                                                            <?php elseif ($approval === 'rejected'): ?>
                                                                <span class="label label-danger">
                                                                    <i class="ace-icon fa fa-times"></i>
                                                                    Rejected
                                                                </span>
                                                            <?php else: ?>
                                                                <span class="label label-default">N/A</span>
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
                    <?php endif; ?>
                </div>
            </div>
        </div><!-- /.page-content -->
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
const csrfToken = '<?= Yii::$app->request->csrfToken ?>';
let selectedGateway = null;
let selectedFees = [];
let totalAmount = 0;
let availableGateways = [];

// Load payment gateways data
$(document).ready(function() {
    // Parse payment gateways from hidden div
    try {
        const gatewaysData = $('#payment-gateways-data').text().trim();
        availableGateways = gatewaysData ? JSON.parse(gatewaysData) : [];
    } catch (e) {
        console.error('Failed to parse payment gateways:', e);
        availableGateways = [];
    }

    // Update total amount when fees are selected
    $('.fee-checkbox').on('change', function() {
        calculateTotal();
    });
});

// Toggle all fees
function toggleAllFees(checkbox) {
    $('.fee-checkbox').prop('checked', checkbox.checked).trigger('change');
}

function calculateTotal() {
    totalAmount = 0;
    selectedFees = [];

    $('.fee-checkbox:checked').each(function() {
        const feeId = $(this).data('fee-id');
        const amount = parseFloat($(this).data('amount'));

        selectedFees.push(feeId);
        totalAmount += amount;
    });

    $('#totalAmount').text('Rs. ' + totalAmount.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ","));
}

// Check if payment is integrated and proceed
function checkPaymentIntegrationAndProceed() {
    // First validate fees selection
    if (selectedFees.length === 0) {
        Swal.fire({
            icon: 'warning',
            title: 'Select Fees',
            text: 'Please select at least one fee to pay before proceeding',
            confirmButtonColor: '#87b87f',
            confirmButtonText: 'OK'
        });
        return;
    }

    if (totalAmount <= 0) {
        Swal.fire({
            icon: 'warning',
            title: 'Invalid Amount',
            text: 'Payment amount must be greater than zero',
            confirmButtonColor: '#87b87f',
            confirmButtonText: 'OK'
        });
        return;
    }

    // Check if online payment is integrated
    if (!availableGateways || availableGateways.length === 0) {
        Swal.fire({
            icon: 'error',
            title: 'Online Payment Not Integrated',
            html: `
                <div style="padding: 20px; text-align: center;">
                    <div style="font-size: 64px; color: #d9534f; margin-bottom: 20px;">
                        <i class="fa fa-exclamation-circle"></i>
                    </div>
                    <p style="font-size: 16px; color: #333; margin-bottom: 15px;">
                        Online payment gateway is not configured in the system.
                    </p>
                    <p style="font-size: 14px; color: #666; margin-bottom: 20px;">
                        To enable online payments, you need to configure at least one payment gateway (Stripe, EasyPaisa, JazzCash, or Meezan Bank).
                    </p>
                    <div style="background: #fff3cd; padding: 12px; border-radius: 6px; border-left: 4px solid #ffc107; text-align: left;">
                        <i class="fa fa-info-circle" style="color: #856404;"></i>
                        <span style="font-size: 13px; color: #856404; margin-left: 5px;">
                            For now, please use offline payment methods or contact the administrator.
                        </span>
                    </div>
                </div>
            `,
            width: '600px',
            showCancelButton: true,
            confirmButtonText: '<i class="fa fa-cog"></i> Configure Payment Gateway',
            cancelButtonText: '<i class="fa fa-times"></i> Close',
            confirmButtonColor: '#87b87f',
            cancelButtonColor: '#6c757d',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                // window.location.href = 'index.php?r=config/index';
            }
        });
        return;
    }

    // If payment is integrated, show payment method modal
    showPaymentMethodModal();
}

// Show Payment Method Selection Modal
function showPaymentMethodModal() {
    // Build gateway selection HTML
    let gatewaysHtml =
        '<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px; padding: 20px 10px;">';

    availableGateways.forEach(function(gateway) {
        gatewaysHtml += `
            <div class="swal-gateway-card" onclick="selectGatewayInModal('${gateway.id}')" data-gateway-id="${gateway.id}" style="
                border: 2px solid #e0e0e0;
                border-radius: 8px;
                padding: 20px;
                text-align: center;
                cursor: pointer;
                transition: all 0.3s ease;
                background: white;
            ">
                <div style="font-size: 48px; color: ${gateway.color}; margin-bottom: 10px;">
                    <i class="fa ${gateway.icon}"></i>
                </div>
                <div style="font-weight: 600; font-size: 14px; margin-bottom: 5px; color: #333;">
                    ${gateway.name}
                </div>
                <div style="font-size: 11px; color: #666;">
                    ${gateway.description}
                </div>
            </div>
        `;
    });

    gatewaysHtml += '</div>';
    gatewaysHtml +=
        '<div style="text-align: center; margin-top: 15px; padding: 15px; background: #f8f9fa; border-radius: 6px;">';
    gatewaysHtml += '<div style="font-size: 13px; color: #666; margin-bottom: 8px;">Amount to Pay</div>';
    gatewaysHtml += '<div style="font-size: 28px; font-weight: 700; color: #87b87f;">Rs. ' + totalAmount.toFixed(2)
        .replace(/\B(?=(\d{3})+(?!\d))/g, ",") + '</div>';
    gatewaysHtml += '<div style="font-size: 12px; color: #666; margin-top: 5px;">' + selectedFees.length +
        ' fee(s) selected</div>';
    gatewaysHtml += '</div>';

    Swal.fire({
        title: '<i class="fa fa-credit-card"></i> Select Payment Method',
        html: gatewaysHtml,
        width: '700px',
        showConfirmButton: false,
        showCloseButton: true,
        customClass: {
            popup: 'swal-payment-modal'
        },
        didOpen: () => {
            // Add hover effects
            const cards = document.querySelectorAll('.swal-gateway-card');
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.borderColor = '#87b87f';
                    this.style.boxShadow = '0 4px 12px rgba(135, 184, 127, 0.3)';
                    this.style.transform = 'translateY(-3px)';
                });
                card.addEventListener('mouseleave', function() {
                    if (!this.classList.contains('selected')) {
                        this.style.borderColor = '#e0e0e0';
                        this.style.boxShadow = 'none';
                        this.style.transform = 'translateY(0)';
                    }
                });
            });
        }
    });
}

// Select gateway in modal
function selectGatewayInModal(gatewayId) {
    selectedGateway = gatewayId;

    // Find gateway details
    const gateway = availableGateways.find(g => g.id === gatewayId);

    if (!gateway) {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Selected payment gateway is invalid',
            confirmButtonColor: '#d9534f'
        });
        return;
    }

    // Show confirmation
    Swal.fire({
        title: 'Confirm Payment',
        html: `
            <div style="text-align: center; padding: 20px;">
                <div style="font-size: 64px; color: ${gateway.color}; margin-bottom: 15px;">
                    <i class="fa ${gateway.icon}"></i>
                </div>
                <h3 style="margin-bottom: 20px; color: #333;">${gateway.name}</h3>
                <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
                    <div style="font-size: 13px; color: #666; margin-bottom: 8px;">Total Payment Amount</div>
                    <div style="font-size: 32px; font-weight: 700; color: #87b87f;">Rs. ${totalAmount.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",")}</div>
                    <div style="font-size: 12px; color: #666; margin-top: 8px;">${selectedFees.length} fee(s) selected</div>
                </div>
                <div style="text-align: left; background: #fff3cd; padding: 12px; border-radius: 6px; border-left: 4px solid #ffc107;">
                    <i class="fa fa-lock" style="color: #856404;"></i>
                    <span style="font-size: 12px; color: #856404; margin-left: 5px;">You will be redirected to ${gateway.name} secure payment gateway</span>
                </div>
            </div>
        `,
        icon: null,
        showCancelButton: true,
        confirmButtonText: '<i class="fa fa-arrow-right"></i> Proceed to Payment',
        cancelButtonText: '<i class="fa fa-arrow-left"></i> Back',
        confirmButtonColor: '#87b87f',
        cancelButtonColor: '#6c757d',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            processPayment();
        } else if (result.dismiss === Swal.DismissReason.cancel) {
            // Go back to gateway selection
            showPaymentMethodModal();
        }
    });
}

function processPayment() {
    Swal.fire({
        title: 'Processing Payment...',
        html: '<div style="padding: 20px;"><i class="fa fa-spinner fa-spin" style="font-size: 48px; color: #87b87f;"></i><br><br>Please wait while we securely process your payment</div>',
        allowOutsideClick: false,
        allowEscapeKey: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    $.ajax({
        url: 'index.php?r=onlinepayments/initiate',
        type: 'POST',
        data: {
            student_id: <?= $student['student_id'] ?>,
            gateway: selectedGateway,
            amount: totalAmount,
            selected_fees: selectedFees
        },
        dataType: 'json',
        success: function(response) {
            if (response.success && response.redirect_url) {
                Swal.fire({
                    icon: 'success',
                    title: 'Redirecting...',
                    text: 'Taking you to the payment gateway',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = response.redirect_url;
                });
            } else {
                // Check if need to redirect to config
                if (response.redirect_config) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gateway Not Configured',
                        html: response.message + '<br><br>Would you like to configure it now?',
                        showCancelButton: true,
                        confirmButtonText: '<i class="fa fa-cog"></i> Go to Configuration',
                        cancelButtonText: 'Cancel',
                        confirmButtonColor: '#d9534f',
                        cancelButtonColor: '#6c757d'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = 'index.php?r=onlinepayments/settings';
                        }
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Payment Failed',
                        text: response.message || 'Unable to initiate payment. Please try again.',
                        confirmButtonColor: '#d9534f'
                    });
                }
            }
        },
        error: function(xhr, status, error) {
            Swal.fire({
                icon: 'error',
                title: 'Connection Error',
                text: 'An error occurred while processing your request. Please try again later.',
                confirmButtonColor: '#d9534f'
            });
        }
    });
}

// Check for flash messages
<?php if (Yii::$app->session->hasFlash('toast')): ?>
Swal.fire({
    icon: 'info',
    title: 'Notification',
    text: '<?= Yii::$app->session->getFlash('toast') ?>',
    timer: 3000,
    showConfirmButton: false,
    confirmButtonColor: '#87b87f'
});
<?php endif; ?>

<?php if (Yii::$app->session->hasFlash('success')): ?>
Swal.fire({
    icon: 'success',
    title: '<i class="fa fa-check-circle"></i> Success!',
    html: '<p style="font-size: 16px;"><?= Yii::$app->session->getFlash('success') ?></p>',
    confirmButtonText: '<i class="fa fa-thumbs-up"></i> Great!',
    confirmButtonColor: '#28a745',
    showClass: {
        popup: 'animate__animated animate__bounceIn'
    }
});
<?php endif; ?>

<?php if (Yii::$app->session->hasFlash('error')): ?>
Swal.fire({
    icon: 'error',
    title: '<i class="fa fa-exclamation-circle"></i> Error',
    html: '<p style="font-size: 15px;"><?= Yii::$app->session->getFlash('error') ?></p>',
    confirmButtonText: 'OK',
    confirmButtonColor: '#d9534f'
});
<?php endif; ?>

<?php if (Yii::$app->session->hasFlash('warning')): ?>
Swal.fire({
    icon: 'warning',
    title: '<i class="fa fa-exclamation-triangle"></i> Warning',
    html: '<p style="font-size: 15px;"><?= Yii::$app->session->getFlash('warning') ?></p>',
    confirmButtonText: 'OK',
    confirmButtonColor: '#ffc107'
});
<?php endif; ?>
</script>