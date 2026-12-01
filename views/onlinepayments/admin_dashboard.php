<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Online Payments - Admin Dashboard';
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Home</a>
                </li>
                <li class="active">Online Payments Dashboard</li>
            </ul>

            <div class="nav-search" id="nav-search">
                <span class="input-icon">
                    <a href="<?= Url::to(['onlinepayments/pendingapprovals']) ?>" class="btn btn-warning btn-sm">
                        <span class="ace-icon fa fa-clock-o icon-on-left"></span>
                        Pending Approvals (<?= $stats['pending_approvals_count'] ?>)
                    </a>
                    <button onclick="showGatewaySettingsModal()" class="btn btn-info btn-sm" style="margin-left: 5px;">
                        <span class="ace-icon fa fa-cogs icon-on-left"></span>
                        Gateway Settings
                    </button>
                </span>
            </div>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-xs-12">
                    <!-- Quick Filters -->
                    <div class="widget-box" style="margin-bottom: 20px;">
                        <div class="widget-header widget-header-flat">
                            <h4 class="widget-title">
                                <i class="ace-icon fa fa-filter orange"></i>
                                Filter Transactions
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-8">
                                <form id="filter-form" class="form-inline">
                                    <div class="form-group" style="margin-right: 10px;">
                                        <label class="control-label" style="margin-right: 5px;">Date From:</label>
                                        <input type="date" id="filter-date-from" name="date_from"
                                            class="form-control input-sm"
                                            value="<?= Html::encode($filter_date_from) ?>">
                                    </div>
                                    <div class="form-group" style="margin-right: 10px;">
                                        <label class="control-label" style="margin-right: 5px;">Date To:</label>
                                        <input type="date" id="filter-date-to" name="date_to"
                                            class="form-control input-sm" value="<?= Html::encode($filter_date_to) ?>">
                                    </div>
                                    <div class="form-group" style="margin-right: 10px;">
                                        <label class="control-label" style="margin-right: 5px;">Status:</label>
                                        <select id="filter-status" name="status" class="form-control input-sm">
                                            <option value="all" <?= $filter_status === 'all' ? 'selected' : '' ?>>All
                                            </option>
                                            <option value="completed"
                                                <?= $filter_status === 'completed' ? 'selected' : '' ?>>Completed
                                            </option>
                                            <option value="pending"
                                                <?= $filter_status === 'pending' ? 'selected' : '' ?>>Pending</option>
                                            <option value="failed" <?= $filter_status === 'failed' ? 'selected' : '' ?>>
                                                Failed</option>
                                        </select>
                                    </div>
                                    <div class="form-group" style="margin-right: 10px;">
                                        <label class="control-label" style="margin-right: 5px;">Gateway:</label>
                                        <select id="filter-gateway" name="gateway" class="form-control input-sm">
                                            <option value="all" <?= $filter_gateway === 'all' ? 'selected' : '' ?>>All
                                            </option>
                                            <option value="stripe"
                                                <?= $filter_gateway === 'stripe' ? 'selected' : '' ?>>Stripe</option>
                                            <option value="easypaisa"
                                                <?= $filter_gateway === 'easypaisa' ? 'selected' : '' ?>>EasyPaisa
                                            </option>
                                            <option value="jazzcash"
                                                <?= $filter_gateway === 'jazzcash' ? 'selected' : '' ?>>JazzCash
                                            </option>
                                            <option value="meezan"
                                                <?= $filter_gateway === 'meezan' ? 'selected' : '' ?>>Meezan</option>
                                        </select>
                                    </div>
                                    <button type="button" onclick="resetFilters()" class="btn btn-warning btn-sm">
                                        <i class="ace-icon fa fa-refresh"></i> Reset Filters
                                    </button>
                                    <span class="text-muted" style="margin-left: 10px; font-size: 12px;">
                                        <i class="fa fa-info-circle"></i> Filters apply automatically
                                    </span>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Statistics Cards Row 1 -->
                    <div class="row">
                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-exchange blue"></i>
                                        Total Transactions
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-blue">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-exchange"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span
                                                    class="infobox-data-number"><?= number_format($stats['total_transactions']) ?></span>
                                                <div class="infobox-content">All time</div>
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
                                        Completed
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-green">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-check-circle"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span
                                                    class="infobox-data-number"><?= number_format($stats['completed_transactions']) ?></span>
                                                <div class="infobox-content">
                                                    <span class="green">Rs.
                                                        <?= number_format($stats['total_amount'], 0) ?></span>
                                                </div>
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
                                        <i class="ace-icon fa fa-clock-o orange"></i>
                                        Pending
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-orange">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-clock-o"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span
                                                    class="infobox-data-number"><?= number_format($stats['pending_transactions']) ?></span>
                                                <div class="infobox-content">In process</div>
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
                                        <i class="ace-icon fa fa-times-circle red"></i>
                                        Failed
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-red">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-times-circle"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span
                                                    class="infobox-data-number"><?= number_format($stats['failed_transactions']) ?></span>
                                                <div class="infobox-content">Unsuccessful</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Statistics Cards Row 2 -->
                    <div class="row">
                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-hourglass-half orange"></i>
                                        Pending Approval
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-orange">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-hourglass-half"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span
                                                    class="infobox-data-number"><?= number_format($stats['pending_approvals_count']) ?></span>
                                                <div class="infobox-content">
                                                    Rs. <?= number_format($stats['pending_approvals_amount'], 0) ?>
                                                </div>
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
                                        <i class="ace-icon fa fa-check green"></i>
                                        Approved Amount
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-green">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-check"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span class="infobox-data-number">Rs.
                                                    <?= number_format($stats['approved_amount'], 0) ?></span>
                                                <div class="infobox-content">Total approved</div>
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
                                        <i class="ace-icon fa fa-ban red"></i>
                                        Rejected Amount
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-red">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-ban"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span class="infobox-data-number">Rs.
                                                    <?= number_format($stats['rejected_amount'], 0) ?></span>
                                                <div class="infobox-content">Total rejected</div>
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
                                        <i class="ace-icon fa fa-credit-card purple"></i>
                                        Gateways Active
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-purple">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-credit-card"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span
                                                    class="infobox-data-number"><?= count($configured_gateways) ?></span>
                                                <div class="infobox-content">
                                                    <a href="<?= Url::to(['onlinepayments/settings']) ?>">Configure</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="hr hr-18 dotted hr-double"></div>

                    <!-- Charts Row -->
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="widget-box">
                                <div class="widget-header">
                                    <h4 class="widget-title">
                                        <i class="ace-icon fa fa-bar-chart"></i>
                                        Gateway Statistics
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main padding-8">
                                        <?php if (!empty($gateway_stats)): ?>
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th>Gateway</th>
                                                            <th class="text-center">Total</th>
                                                            <th class="text-center">Completed</th>
                                                            <th class="text-center">Failed</th>
                                                            <th class="text-right">Amount</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($gateway_stats as $stat): ?>
                                                            <tr>
                                                                <td><strong><?= strtoupper(Html::encode($stat['gateway'])) ?></strong>
                                                                </td>
                                                                <td class="text-center">
                                                                    <?= number_format($stat['transaction_count']) ?></td>
                                                                <td class="text-center">
                                                                    <span
                                                                        class="badge badge-success"><?= number_format($stat['completed_count']) ?></span>
                                                                </td>
                                                                <td class="text-center">
                                                                    <span
                                                                        class="badge badge-danger"><?= number_format($stat['failed_count']) ?></span>
                                                                </td>
                                                                <td class="text-right"><strong class="green">Rs.
                                                                        <?= number_format($stat['total_amount'], 2) ?></strong>
                                                                </td>
                                                            </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        <?php else: ?>
                                            <div class="alert alert-info">
                                                <i class="ace-icon fa fa-info-circle"></i>
                                                No transaction data available yet.
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="widget-box">
                                <div class="widget-header">
                                    <h4 class="widget-title">
                                        <i class="ace-icon fa fa-cogs"></i>
                                        Configured Gateways
                                    </h4>
                                    <div class="widget-toolbar">
                                        <button onclick="showGatewaySettingsModal()" class="btn btn-xs btn-info">
                                            <i class="ace-icon fa fa-cogs"></i> Configure
                                        </button>
                                    </div>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main padding-6">
                                        <?php if (!empty($configured_gateways)): ?>
                                            <div class="itemdiv dialogdiv">
                                                <?php foreach ($configured_gateways as $gateway): ?>
                                                    <div class="body">
                                                        <div class="name">
                                                            <i class="fa <?= $gateway['icon'] ?>"
                                                                style="color: <?= $gateway['color'] ?>;"></i>
                                                            <a href="#"><?= Html::encode($gateway['name']) ?></a>
                                                        </div>
                                                        <div class="text">
                                                            <small class="grey">
                                                                <?= Html::encode($gateway['description']) ?>
                                                                <span class="label label-success label-sm">Active</span>
                                                            </small>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php else: ?>
                                            <div class="alert alert-warning">
                                                <i class="ace-icon fa fa-exclamation-triangle"></i>
                                                No payment gateways configured. <a
                                                    href="<?= Url::to(['onlinepayments/settings']) ?>">Configure Now</a>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="hr hr-18 dotted hr-double"></div>

                    <!-- All Transactions Table -->
                    <div class="row">
                        <div class="col-xs-12">
                            <div class="widget-box">
                                <div class="widget-header">
                                    <h4 class="widget-title">
                                        <i class="ace-icon fa fa-list"></i>
                                        All Online Payment Transactions (Last 50)
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main padding-4">
                                        <?php if (!empty($all_transactions)): ?>
                                            <div class="table-responsive">
                                                <table id="transactions-table"
                                                    class="table table-striped table-bordered table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Date/Time</th>
                                                            <th>Student</th>
                                                            <th>Class</th>
                                                            <th>Gateway</th>
                                                            <th class="text-right">Amount</th>
                                                            <th>Transaction ID</th>
                                                            <th>Status</th>
                                                            <th>Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php $index = 1; ?>
                                                        <?php foreach ($all_transactions as $txn): ?>
                                                            <tr>
                                                                <td><?= $index++ ?></td>
                                                                <td>
                                                                    <small>
                                                                        <?= date('M d, Y', strtotime($txn['created_at'])) ?><br>
                                                                        <?= date('h:i A', strtotime($txn['created_at'])) ?>
                                                                    </small>
                                                                </td>
                                                                <td>
                                                                    <strong><?= Html::encode($txn['student_name']) ?></strong><br>
                                                                    <small class="grey">Adm:
                                                                        <?= Html::encode($txn['admission_no']) ?></small>
                                                                </td>
                                                                <td><small><?= Html::encode($txn['class_name']) ?> -
                                                                        <?= Html::encode($txn['section_name']) ?></small></td>
                                                                <td>
                                                                    <span
                                                                        class="label label-info"><?= strtoupper(Html::encode($txn['gateway'])) ?></span>
                                                                </td>
                                                                <td class="text-right"><strong>Rs.
                                                                        <?= number_format($txn['amount'], 2) ?></strong></td>
                                                                <td><small><?= Html::encode($txn['gateway_transaction_id'] ?? 'N/A') ?></small>
                                                                </td>
                                                                <td>
                                                                    <?php
                                                                    $statusClass = 'default';
                                                                    if ($txn['status'] === 'completed') $statusClass = 'success';
                                                                    elseif ($txn['status'] === 'pending') $statusClass = 'warning';
                                                                    elseif ($txn['status'] === 'failed') $statusClass = 'danger';
                                                                    ?>
                                                                    <span class="label label-<?= $statusClass ?>">
                                                                        <?= ucfirst(Html::encode($txn['status'])) ?>
                                                                    </span>
                                                                </td>
                                                                <td>
                                                                    <a href="<?= Url::to(['onlinepayments/dashboard', 'student_id' => $txn['student_id']]) ?>"
                                                                        class="btn btn-xs btn-info" target="_blank"
                                                                        title="View Student">
                                                                        <i class="ace-icon fa fa-eye"></i>
                                                                    </a>
                                                                </td>
                                                            </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        <?php else: ?>
                                            <div class="alert alert-info">
                                                <i class="ace-icon fa fa-info-circle"></i>
                                                No transactions found matching the filters.
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="hr hr-18 dotted hr-double"></div>

                    <!-- Recent Payments and Pending Approvals -->
                    <div class="row">
                        <div class="col-sm-8">
                            <div class="widget-box">
                                <div class="widget-header">
                                    <h4 class="widget-title">
                                        <i class="ace-icon fa fa-check-circle"></i>
                                        Recent Successful Payments (Last 20)
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main padding-4">
                                        <?php if (!empty($recent_payments)): ?>
                                            <div class="table-responsive">
                                                <table class="table table-striped table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th>Date</th>
                                                            <th>Student</th>
                                                            <th>Receipt #</th>
                                                            <th class="text-right">Amount</th>
                                                            <th>Gateway</th>
                                                            <th>Approval</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($recent_payments as $payment): ?>
                                                            <tr>
                                                                <td><small><?= date('M d, Y', strtotime($payment['payment_date'])) ?></small>
                                                                </td>
                                                                <td>
                                                                    <strong><?= Html::encode($payment['student_name']) ?></strong><br>
                                                                    <small
                                                                        class="grey"><?= Html::encode($payment['admission_no']) ?></small>
                                                                </td>
                                                                <td><small><?= Html::encode($payment['receipt_number']) ?></small>
                                                                </td>
                                                                <td class="text-right"><strong class="green">Rs.
                                                                        <?= number_format($payment['amount_paid'], 2) ?></strong>
                                                                </td>
                                                                <td><span
                                                                        class="label label-info"><?= strtoupper(Html::encode($payment['gateway'])) ?></span>
                                                                </td>
                                                                <td>
                                                                    <?php if ($payment['approval_status'] === 'approved'): ?>
                                                                        <span class="label label-success"><i
                                                                                class="ace-icon fa fa-check"></i> Approved</span>
                                                                    <?php elseif ($payment['approval_status'] === 'pending_approval'): ?>
                                                                        <span class="label label-warning"><i
                                                                                class="ace-icon fa fa-clock-o"></i> Pending</span>
                                                                    <?php else: ?>
                                                                        <span class="label label-default">N/A</span>
                                                                    <?php endif; ?>
                                                                </td>
                                                            </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        <?php else: ?>
                                            <p class="text-center" style="padding: 20px;">No recent payments found</p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-4">
                            <div class="widget-box">
                                <div class="widget-header">
                                    <h4 class="widget-title">
                                        <i class="ace-icon fa fa-clock-o"></i>
                                        Pending Approvals
                                    </h4>
                                    <div class="widget-toolbar">
                                        <a href="<?= Url::to(['onlinepayments/pendingapprovals']) ?>"
                                            class="btn btn-xs btn-warning">
                                            View All
                                        </a>
                                    </div>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main padding-6">
                                        <?php if (!empty($pending_approvals)): ?>
                                            <div class="itemdiv dialogdiv">
                                                <?php foreach (array_slice($pending_approvals, 0, 10) as $approval): ?>
                                                    <div class="body">
                                                        <div class="name">
                                                            <i class="ace-icon fa fa-user blue"></i>
                                                            <a href="#"><?= Html::encode($approval['student_name']) ?></a>
                                                        </div>
                                                        <div class="text">
                                                            <small class="grey">
                                                                Rs. <?= number_format($approval['amount_paid'], 2) ?> •
                                                                <?= strtoupper(Html::encode($approval['gateway'])) ?> •
                                                                <?= date('M d, H:i', strtotime($approval['created_at'])) ?>
                                                            </small>
                                                        </div>
                                                        <div class="tools">
                                                            <button class="btn btn-xs btn-success approve-btn-quick"
                                                                data-payment-id="<?= $approval['payment_id'] ?>"
                                                                title="Approve">
                                                                <i class="ace-icon fa fa-check"></i>
                                                            </button>
                                                            <button class="btn btn-xs btn-danger reject-btn-quick"
                                                                data-payment-id="<?= $approval['payment_id'] ?>" title="Reject">
                                                                <i class="ace-icon fa fa-times"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                            <?php if (count($pending_approvals) > 10): ?>
                                                <div class="text-center" style="padding-top: 10px;">
                                                    <a href="<?= Url::to(['onlinepayments/pendingapprovals']) ?>"
                                                        class="btn btn-xs btn-warning">
                                                        View All <?= count($pending_approvals) ?> Pending
                                                    </a>
                                                </div>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <p class="text-center" style="padding: 20px;">
                                                <i class="ace-icon fa fa-check-circle green bigger-150"></i><br>
                                                No pending approvals
                                            </p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- /.page-content -->
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    // Apply Filters via AJAX
    function applyFilters() {
        const dateFrom = $('#filter-date-from').val();
        const dateTo = $('#filter-date-to').val();
        const status = $('#filter-status').val();
        const gateway = $('#filter-gateway').val();

        // Show loading indicator
        Swal.fire({
            title: 'Applying Filters...',
            html: '<i class="fa fa-spinner fa-spin fa-2x" style="color: #2196f3;"></i>',
            showConfirmButton: false,
            allowOutsideClick: false
        });

        // Fetch filtered data
        $.ajax({
            url: '<?= Url::to(['onlinepayments/filter-transactions']) ?>',
            type: 'GET',
            data: {
                date_from: dateFrom,
                date_to: dateTo,
                status: status,
                gateway: gateway
            },
            dataType: 'json',
            success: function(response) {
                Swal.close();

                if (response.success) {
                    // Update transactions table
                    updateTransactionsTable(response.transactions);

                    // Show success message
                    showToast('success',
                        `Filters applied - ${response.transactions.length} transactions found`);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.message || 'Failed to apply filters',
                        confirmButtonColor: '#d33'
                    });
                }
            },
            error: function() {
                Swal.close();
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Failed to apply filters. Please try again.',
                    confirmButtonColor: '#d33'
                });
            }
        });
    }

    function resetFilters() {
        $('#filter-date-from').val('<?= date('Y-m-01') ?>');
        $('#filter-date-to').val('<?= date('Y-m-d') ?>');
        $('#filter-status').val('all');
        $('#filter-gateway').val('all');
        applyFilters();
    }

    function updateTransactionsTable(transactions) {
        const tbody = $('#transactions-table tbody');
        tbody.empty();

        if (transactions.length === 0) {
            tbody.append(`
            <tr>
                <td colspan="10" class="text-center" style="padding: 40px;">
                    <i class="ace-icon fa fa-info-circle fa-3x" style="color: #5bc0de; margin-bottom: 15px;"></i>
                    <h4 style="color: #5bc0de;">No Transactions Found</h4>
                    <p style="color: #666;">Try adjusting your filters to see more results.</p>
                </td>
            </tr>
        `);
            return;
        }

        transactions.forEach((txn, index) => {
            let statusClass = 'default';
            if (txn.status === 'completed') statusClass = 'success';
            else if (txn.status === 'pending') statusClass = 'warning';
            else if (txn.status === 'failed') statusClass = 'danger';

            const row = `
            <tr>
                <td>${index + 1}</td>
                <td>
                    <small>${formatDate(txn.created_at)}<br>
                    ${formatTime(txn.created_at)}</small>
                </td>
                <td>
                    <strong>${escapeHtml(txn.student_name)}</strong><br>
                    <small class="grey">Adm: ${escapeHtml(txn.admission_no)}</small>
                </td>
                <td><small>${escapeHtml(txn.class_name)} - ${escapeHtml(txn.section_name)}</small></td>
                <td>
                    <span class="label label-info">${txn.gateway.toUpperCase()}</span>
                </td>
                <td class="text-right"><strong>Rs. ${formatNumber(txn.amount)}</strong></td>
                <td><small>${escapeHtml(txn.gateway_transaction_id || 'N/A')}</small></td>
                <td>
                    <span class="label label-${statusClass}">
                        ${txn.status.charAt(0).toUpperCase() + txn.status.slice(1)}
                    </span>
                </td>
                <td>
                    <a href="index.php?r=onlinepayments/dashboard&student_id=${txn.student_id}" 
                       class="btn btn-xs btn-info" target="_blank" title="View Student">
                        <i class="ace-icon fa fa-eye"></i>
                    </a>
                </td>
            </tr>
        `;
            tbody.append(row);
        });
    }

    // Helper functions
    function formatDate(dateStr) {
        const date = new Date(dateStr);
        return date.toLocaleDateString('en-US', {
            month: 'short',
            day: 'numeric',
            year: 'numeric'
        });
    }

    function formatTime(dateStr) {
        const date = new Date(dateStr);
        return date.toLocaleTimeString('en-US', {
            hour: '2-digit',
            minute: '2-digit',
            hour12: true
        });
    }

    function formatNumber(num) {
        return parseFloat(num).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    }

    function escapeHtml(text) {
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return String(text).replace(/[&<>"']/g, m => map[m]);
    }

    function showToast(type, message) {
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
        });

        Toast.fire({
            icon: type,
            title: message
        });
    }

    $(document).ready(function() {
        // Auto-apply filters on change
        $('#filter-date-from, #filter-date-to, #filter-status, #filter-gateway').on('change', function() {
            applyFilters();
        });

        // Quick Approve
        $('.approve-btn-quick').click(function() {
            const paymentId = $(this).data('payment-id');
            const $btn = $(this);

            Swal.fire({
                title: 'Approve Payment?',
                text: 'Are you sure you want to approve this payment?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: '<i class="fa fa-check"></i> Yes, Approve',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#87B87F',
                cancelButtonColor: '#6c757d'
            }).then((result) => {
                if (result.isConfirmed) {
                    $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i>');

                    $.ajax({
                        url: '<?= Url::to(['onlinepayments/approvepayment']) ?>',
                        type: 'POST',
                        data: {
                            payment_id: paymentId
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Approved!',
                                    text: response.message,
                                    timer: 2000,
                                    showConfirmButton: false
                                }).then(() => {
                                    location.reload();
                                });
                            } else {
                                Swal.fire('Error', response.message, 'error');
                                $btn.prop('disabled', false).html(
                                    '<i class="ace-icon fa fa-check"></i>');
                            }
                        },
                        error: function() {
                            Swal.fire('Error',
                                'An error occurred while approving the payment',
                                'error');
                            $btn.prop('disabled', false).html(
                                '<i class="ace-icon fa fa-check"></i>');
                        }
                    });
                }
            });
        });

        // Quick Reject
        $('.reject-btn-quick').click(function() {
            const paymentId = $(this).data('payment-id');
            const $btn = $(this);

            Swal.fire({
                title: 'Reject Payment',
                text: 'Enter rejection reason:',
                input: 'text',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: '<i class="fa fa-times"></i> Reject Payment',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#d9534f',
                cancelButtonColor: '#6c757d',
                inputValidator: (value) => {
                    if (!value) {
                        return 'You need to provide a reason!'
                    }
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i>');

                    $.ajax({
                        url: '<?= Url::to(['onlinepayments/rejectpayment']) ?>',
                        type: 'POST',
                        data: {
                            payment_id: paymentId,
                            reason: result.value
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Rejected!',
                                    text: response.message,
                                    timer: 2000,
                                    showConfirmButton: false
                                }).then(() => {
                                    location.reload();
                                });
                            } else {
                                Swal.fire('Error', response.message, 'error');
                                $btn.prop('disabled', false).html(
                                    '<i class="ace-icon fa fa-times"></i>');
                            }
                        },
                        error: function() {
                            Swal.fire('Error',
                                'An error occurred while rejecting the payment',
                                'error');
                            $btn.prop('disabled', false).html(
                                '<i class="ace-icon fa fa-times"></i>');
                        }
                    });
                }
            });
        });
    });

    // Show Gateway Settings Modal
    function showGatewaySettingsModal() {
        Swal.fire({
            title: 'Loading Settings...',
            html: '<i class="fa fa-spinner fa-spin fa-3x"></i>',
            showConfirmButton: false,
            allowOutsideClick: false
        });

        $.ajax({
            url: '<?= Url::to(['onlinepayments/getgatewaysettings']) ?>',
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    displayGatewaySettingsModal(response.structured);
                } else {
                    Swal.fire('Error', response.message || 'Failed to load settings', 'error');
                }
            },
            error: function() {
                Swal.fire('Error', 'Failed to load gateway settings', 'error');
            }
        });
    }

    function displayGatewaySettingsModal(settings) {
        const modalHtml = `
        <div style="max-height: 70vh; overflow-y: auto; text-align: left;">
            <!-- Stripe Settings -->
            <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 15px; border-left: 4px solid #635bff;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                    <h4 style="margin: 0; color: #635bff;">
                        <i class="fa fa-cc-stripe"></i> Stripe
                    </h4>
                    <label class="switch" style="margin: 0;">
                        <input type="checkbox" id="stripe_enabled" ${settings.stripe.enabled === '1' ? 'checked' : ''}>
                        <span class="slider"></span>
                    </label>
                </div>
                <div class="form-group">
                    <label style="font-size: 12px;"><strong>Publishable Key:</strong></label>
                    <input type="text" id="stripe_publishable_key" value="${settings.stripe.publishable_key}" 
                           class="form-control input-sm" placeholder="pk_live_...">
                </div>
                <div class="form-group">
                    <label style="font-size: 12px;"><strong>Secret Key:</strong></label>
                    <input type="password" id="stripe_secret_key" value="${settings.stripe.secret_key}" 
                           class="form-control input-sm" placeholder="sk_live_...">
                </div>
                <div class="form-group">
                    <label style="font-size: 12px;"><strong>Webhook Secret:</strong></label>
                    <input type="password" id="stripe_webhook_secret" value="${settings.stripe.webhook_secret}" 
                           class="form-control input-sm" placeholder="whsec_...">
                </div>
            </div>

            <!-- EasyPaisa Settings -->
            <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 15px; border-left: 4px solid #00a651;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                    <h4 style="margin: 0; color: #00a651;">
                        <i class="fa fa-mobile"></i> EasyPaisa
                    </h4>
                    <label class="switch" style="margin: 0;">
                        <input type="checkbox" id="easypaisa_enabled" ${settings.easypaisa.enabled === '1' ? 'checked' : ''}>
                        <span class="slider"></span>
                    </label>
                </div>
                <div class="form-group">
                    <label style="font-size: 12px;"><strong>Merchant ID:</strong></label>
                    <input type="text" id="easypaisa_merchant_id" value="${settings.easypaisa.merchant_id}" 
                           class="form-control input-sm" placeholder="Enter Merchant ID">
                </div>
                <div class="form-group">
                    <label style="font-size: 12px;"><strong>Merchant Key:</strong></label>
                    <input type="password" id="easypaisa_merchant_key" value="${settings.easypaisa.merchant_key}" 
                           class="form-control input-sm" placeholder="Enter Merchant Key">
                </div>
                <div class="form-group">
                    <label style="font-size: 12px;"><strong>Store ID:</strong></label>
                    <input type="text" id="easypaisa_store_id" value="${settings.easypaisa.store_id}" 
                           class="form-control input-sm" placeholder="Enter Store ID">
                </div>
            </div>

            <!-- JazzCash Settings -->
            <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 15px; border-left: 4px solid #ff6600;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                    <h4 style="margin: 0; color: #ff6600;">
                        <i class="fa fa-mobile-phone"></i> JazzCash
                    </h4>
                    <label class="switch" style="margin: 0;">
                        <input type="checkbox" id="jazzcash_enabled" ${settings.jazzcash.enabled === '1' ? 'checked' : ''}>
                        <span class="slider"></span>
                    </label>
                </div>
                <div class="form-group">
                    <label style="font-size: 12px;"><strong>Merchant ID:</strong></label>
                    <input type="text" id="jazzcash_merchant_id" value="${settings.jazzcash.merchant_id}" 
                           class="form-control input-sm" placeholder="Enter Merchant ID">
                </div>
                <div class="form-group">
                    <label style="font-size: 12px;"><strong>Password:</strong></label>
                    <input type="password" id="jazzcash_password" value="${settings.jazzcash.password}" 
                           class="form-control input-sm" placeholder="Enter Password">
                </div>
                <div class="form-group">
                    <label style="font-size: 12px;"><strong>Salt/Hash Key:</strong></label>
                    <input type="password" id="jazzcash_salt" value="${settings.jazzcash.salt}" 
                           class="form-control input-sm" placeholder="Enter Salt Key">
                </div>
            </div>

            <!-- Meezan Bank Settings -->
            <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 15px; border-left: 4px solid #004b87;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                    <h4 style="margin: 0; color: #004b87;">
                        <i class="fa fa-bank"></i> Meezan Bank
                    </h4>
                    <label class="switch" style="margin: 0;">
                        <input type="checkbox" id="meezan_enabled" ${settings.meezan.enabled === '1' ? 'checked' : ''}>
                        <span class="slider"></span>
                    </label>
                </div>
                <div class="form-group">
                    <label style="font-size: 12px;"><strong>Merchant ID:</strong></label>
                    <input type="text" id="meezan_merchant_id" value="${settings.meezan.merchant_id}" 
                           class="form-control input-sm" placeholder="Enter Merchant ID">
                </div>
                <div class="form-group">
                    <label style="font-size: 12px;"><strong>Merchant Key:</strong></label>
                    <input type="password" id="meezan_merchant_key" value="${settings.meezan.merchant_key}" 
                           class="form-control input-sm" placeholder="Enter Merchant Key">
                </div>
                <div class="form-group">
                    <label style="font-size: 12px;"><strong>Terminal ID:</strong></label>
                    <input type="text" id="meezan_terminal_id" value="${settings.meezan.terminal_id}" 
                           class="form-control input-sm" placeholder="Enter Terminal ID">
                </div>
            </div>

            <!-- Info Note -->
            <div style="background: #fff3cd; padding: 12px; border-radius: 6px; border-left: 4px solid #ffc107; margin-top: 15px;">
                <i class="fa fa-info-circle" style="color: #856404;"></i>
                <span style="font-size: 12px; color: #856404; margin-left: 5px;">
                    <strong>Note:</strong> Sensitive information is encrypted and stored securely.
                </span>
            </div>
        </div>
    `;

        Swal.fire({
            title: '<i class="fa fa-cogs" style="color: #2196f3;"></i> Payment Gateway Settings',
            html: modalHtml,
            width: '800px',
            showCancelButton: true,
            confirmButtonText: '<i class="fa fa-save"></i> Save Settings',
            cancelButtonText: '<i class="fa fa-times"></i> Cancel',
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            preConfirm: () => {
                return {
                    stripe_enabled: document.getElementById('stripe_enabled').checked ? '1' : '0',
                    stripe_publishable_key: document.getElementById('stripe_publishable_key').value,
                    stripe_secret_key: document.getElementById('stripe_secret_key').value,
                    stripe_webhook_secret: document.getElementById('stripe_webhook_secret').value,
                    easypaisa_enabled: document.getElementById('easypaisa_enabled').checked ? '1' : '0',
                    easypaisa_merchant_id: document.getElementById('easypaisa_merchant_id').value,
                    easypaisa_merchant_key: document.getElementById('easypaisa_merchant_key').value,
                    easypaisa_store_id: document.getElementById('easypaisa_store_id').value,
                    jazzcash_enabled: document.getElementById('jazzcash_enabled').checked ? '1' : '0',
                    jazzcash_merchant_id: document.getElementById('jazzcash_merchant_id').value,
                    jazzcash_password: document.getElementById('jazzcash_password').value,
                    jazzcash_salt: document.getElementById('jazzcash_salt').value,
                    meezan_enabled: document.getElementById('meezan_enabled').checked ? '1' : '0',
                    meezan_merchant_id: document.getElementById('meezan_merchant_id').value,
                    meezan_merchant_key: document.getElementById('meezan_merchant_key').value,
                    meezan_terminal_id: document.getElementById('meezan_terminal_id').value
                };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                saveGatewaySettings(result.value);
            }
        });
    }

    function saveGatewaySettings(settingsData) {
        Swal.fire({
            title: 'Saving...',
            html: '<i class="fa fa-spinner fa-spin fa-3x"></i>',
            showConfirmButton: false,
            allowOutsideClick: false
        });

        $.ajax({
            url: '<?= Url::to(['onlinepayments/savegatewaysettings']) ?>',
            type: 'POST',
            data: settingsData,
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.message,
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('Error', response.message || 'Failed to save settings', 'error');
                }
            },
            error: function() {
                Swal.fire('Error', 'Failed to save gateway settings', 'error');
            }
        });
    }

    // Flash messages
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

    <?php if (Yii::$app->session->hasFlash('toast')): ?>
        Swal.fire({
            icon: 'info',
            title: 'Notice',
            text: '<?= Yii::$app->session->getFlash('toast') ?>',
            timer: 3000,
            showConfirmButton: false
        });
    <?php endif; ?>
</script>

<style>
    /* Toggle Switch Styles */
    .switch {
        position: relative;
        display: inline-block;
        width: 50px;
        height: 24px;
    }

    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        transition: .4s;
        border-radius: 24px;
    }

    .slider:before {
        position: absolute;
        content: "";
        height: 18px;
        width: 18px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        transition: .4s;
        border-radius: 50%;
    }

    input:checked+.slider {
        background-color: #28a745;
    }

    input:checked+.slider:before {
        transform: translateX(26px);
    }

    /* Form group spacing in modal */
    .swal2-html-container .form-group {
        margin-bottom: 12px;
    }

    .swal2-html-container .form-group:last-child {
        margin-bottom: 0;
    }

    .swal2-html-container label {
        display: block;
        margin-bottom: 5px;
    }
</style>