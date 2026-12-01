<?php

use yii\widgets\LinkPager;

?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    .pagination-container {
        margin-top: 20px;
        margin-bottom: 20px;
    }

    .pagination {
        display: inline-block;
        padding-left: 0;
        margin: 0;
        border-radius: 4px;
    }

    .pagination>li {
        display: inline;
    }

    .pagination>li>a,
    .pagination>li>span {
        position: relative;
        float: left;
        padding: 6px 12px;
        line-height: 1.42857143;
        text-decoration: none;
        color: #337ab7;
        background-color: #fff;
        border: 1px solid #ddd;
        margin-left: -1px;
    }

    .pagination>li:first-child>a,
    .pagination>li:first-child>span {
        margin-left: 0;
        border-bottom-left-radius: 4px;
        border-top-left-radius: 4px;
    }

    .pagination>li:last-child>a,
    .pagination>li:last-child>span {
        border-bottom-right-radius: 4px;
        border-top-right-radius: 4px;
    }

    .pagination>li>a:hover,
    .pagination>li>span:hover,
    .pagination>li>a:focus,
    .pagination>li>span:focus {
        z-index: 2;
        color: #23527c;
        background-color: #eeeeee;
        border-color: #ddd;
    }

    .pagination>.active>a,
    .pagination>.active>span,
    .pagination>.active>a:hover,
    .pagination>.active>span:hover,
    .pagination>.active>a:focus,
    .pagination>.active>span:focus {
        z-index: 3;
        color: #fff;
        background-color: #337ab7;
        border-color: #337ab7;
        cursor: default;
    }

    .pagination>.disabled>span,
    .pagination>.disabled>span:hover,
    .pagination>.disabled>span:focus,
    .pagination>.disabled>a,
    .pagination>.disabled>a:hover,
    .pagination>.disabled>a:focus {
        color: #777777;
        background-color: #fff;
        border-color: #ddd;
        cursor: not-allowed;
    }

    .text-center {
        text-align: center;
    }

    /* Clickable Month Cards */
    .month-card-link {
        display: inline-block;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .month-card-link:hover {
        text-decoration: none;
    }

    .generated-month-card {
        display: inline-flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 14px 18px;
        border-radius: 10px;
        min-width: 130px;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 3px 6px rgba(0, 0, 0, 0.15);
        border: 2px solid transparent;
        position: relative;
        overflow: hidden;
    }

    .generated-month-card::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.1) 0%, rgba(255, 255, 255, 0) 100%);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .month-card-link:hover .generated-month-card {
        transform: translateY(-5px) scale(1.05);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.25);
    }

    .month-card-link:hover .generated-month-card::after {
        opacity: 1;
    }

    .generated-month-card i {
        font-size: 24px;
        margin-bottom: 6px;
    }

    .generated-month-card strong {
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 4px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .generated-month-card .month-count {
        font-size: 11px;
        opacity: 0.9;
        margin-top: 2px;
    }

    .generated-month-card .month-due {
        font-size: 13px;
        font-weight: 700;
        margin-top: 4px;
        padding: 3px 10px;
        background: rgba(255, 255, 255, 0.3);
        border-radius: 4px;
    }

    .generated-month-card .click-hint {
        font-size: 10px;
        margin-top: 6px;
        opacity: 0;
        transition: opacity 0.3s ease;
        font-weight: 600;
    }

    .month-card-link:hover .click-hint {
        opacity: 1;
    }

    /* Month Card Colors - Clickable */
    .month-card-link.month-primary .generated-month-card {
        background: linear-gradient(135deg, #4dabf7 0%, #339af0 100%);
        color: #fff;
        border-color: rgba(255, 255, 255, 0.4);
    }

    .month-card-link.month-success .generated-month-card {
        background: linear-gradient(135deg, #51cf66 0%, #37b24d 100%);
        color: #fff;
        border-color: rgba(255, 255, 255, 0.4);
    }

    .month-card-link.month-warning .generated-month-card {
        background: linear-gradient(135deg, #ffd93d 0%, #ffa726 100%);
        color: #fff;
        border-color: rgba(255, 255, 255, 0.4);
    }

    .month-card-link.month-danger .generated-month-card {
        background: linear-gradient(135deg, #ff6b6b 0%, #c92a2a 100%);
        color: #fff;
        border-color: rgba(255, 255, 255, 0.4);
    }

    .month-card-link:hover.month-primary .generated-month-card {
        background: linear-gradient(135deg, #339af0 0%, #1c7ed6 100%);
    }

    .month-card-link:hover.month-success .generated-month-card {
        background: linear-gradient(135deg, #40c057 0%, #2f9e44 100%);
    }

    .month-card-link:hover.month-warning .generated-month-card {
        background: linear-gradient(135deg, #ffc107 0%, #f57c00 100%);
    }

    .month-card-link:hover.month-danger .generated-month-card {
        background: linear-gradient(135deg, #e03131 0%, #a61e1e 100%);
    }

    /* Non-clickable Month Cards (Summary) */
    .month-card {
        display: inline-flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 12px 16px;
        border-radius: 8px;
        min-width: 120px;
        cursor: help;
        transition: all 0.3s ease;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        border: 2px solid transparent;
        opacity: 0.8;
    }

    .month-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 3px 6px rgba(0, 0, 0, 0.12);
        opacity: 1;
    }

    .month-card i {
        font-size: 20px;
        margin-bottom: 6px;
    }

    .month-card strong {
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 4px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .month-card .month-count {
        font-size: 11px;
        opacity: 0.9;
        margin-top: 2px;
    }

    .month-card .month-due {
        font-size: 12px;
        font-weight: 700;
        margin-top: 4px;
        padding: 2px 8px;
        background: rgba(255, 255, 255, 0.3);
        border-radius: 4px;
    }

    /* Month Status Colors */
    .month-success {
        background: linear-gradient(135deg, #51cf66 0%, #37b24d 100%);
        color: #fff;
        border-color: rgba(255, 255, 255, 0.3);
    }

    .month-success:hover {
        background: linear-gradient(135deg, #40c057 0%, #2f9e44 100%);
    }

    .month-warning {
        background: linear-gradient(135deg, #ffd93d 0%, #ffa726 100%);
        color: #fff;
        border-color: rgba(255, 255, 255, 0.3);
    }

    .month-warning:hover {
        background: linear-gradient(135deg, #ffc107 0%, #f57c00 100%);
    }

    .month-danger {
        background: linear-gradient(135deg, #ff6b6b 0%, #c92a2a 100%);
        color: #fff;
        border-color: rgba(255, 255, 255, 0.3);
    }

    .month-danger:hover {
        background: linear-gradient(135deg, #e03131 0%, #a61e1e 100%);
    }

    /* Widget header blue */
    .widget-header-blue {
        background-color: #4dabf7;
        color: #fff;
    }

    .widget-header-blue .widget-title {
        color: #fff;
    }

    .widget-header-blue .badge-info {
        background-color: rgba(255, 255, 255, 0.9);
        color: #4dabf7;
    }

    /* Pulse animation for newly generated months */
    @keyframes pulse-glow {
        0% {
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        50% {
            box-shadow: 0 4px 20px rgba(77, 171, 247, 0.5);
        }

        100% {
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
    }

    .month-card.pulse-animate {
        animation: pulse-glow 2s ease-in-out 3;
    }

    /* Fade in animation for month cards */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .month-card.fade-in {
        animation: fadeInUp 0.5s ease-out forwards;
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
                <li class="active">Fee Management Dashboard</li>
            </ul>

            <div class="nav-search" id="nav-search">
                <span class="input-icon">
                    <!-- <button type="button" class="btn btn-success btn-sm"
                        onclick="window.location.href='index.php?r=fee/collectfee'">
                        <span class="ace-icon fa fa-money icon-on-right bigger-110"></span>
                        Collect Fee
                    </button> -->
                </span>
            </div>
        </div>

        <div class="page-content">
            <div class="vspace-6-sm"></div>

            <!-- Quick Actions -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="widget-box">
                        <div class="widget-header">
                            <h4 class="widget-title lighter smaller">
                                <i class="ace-icon fa fa-bolt"></i>
                                Quick Actions
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-8">
                                <div class="btn-group" style="margin-bottom: 10px;">
                                    <?php
                                    $menus = Yii::$app->Permissions->getPermission(2);
                                    foreach ($menus as $menu) {
                                        if ($menu['id'] == 8) continue;
                                        echo '<a ' . $menu['link'] . ' class="' . $menu['classs'] . '">';
                                        echo '<i class="ace-icon fa ' . $menu['icon'] . '"></i>';
                                        echo $menu['name'];
                                        echo '</a>';
                                    }
                                    ?>



                                    <!-- <a href="index.php?r=fee/collectfee" class="btn btn-primary">
                                        <i class="ace-icon fa fa-money"></i>
                                        Collect Fee
                                    </a>

                                    <a href="index.php?r=fee/type" class="btn btn-info">
                                        <i class="ace-icon fa fa-list"></i>
                                        Fee Types
                                    </a> 
                                    
                                    <a href="index.php?r=fee/master" class="btn btn-warning">
                                        <i class="ace-icon fa fa-cogs"></i>
                                        Fee Master
                                    </a>

                                    <a href="index.php?r=fee/discount" class="btn btn-purple">
                                        <i class="ace-icon fa fa-percent"></i>
                                        Discounts
                                    </a>

                                    <a href="index.php?r=fee/reminders" class="btn btn-danger">
                                        <i class="ace-icon fa fa-bell"></i>
                                        Fee Reminders
                                    </a>

                                    <a href="index.php?r=fee/configure-class-fees" class="btn btn-inverse">
                                        <i class="ace-icon fa fa-calendar-plus-o"></i>
                                        Configure & Generate Fee
                                    </a>

                                    <button type="button" class="btn btn-warning" onclick="markOverdueFees()">
                                        <i class="ace-icon fa fa-exclamation-triangle"></i>
                                        Mark Overdue
                                    </button>

                                    <button type="button" class="btn btn-danger" onclick="truncateFees()">
                                        <i class="ace-icon fa fa-trash-o"></i>
                                        Truncate Fee Data
                                    </button>

                                    <button type="button" class="btn btn-grey" onclick="showFeeSettingsModal()">
                                        <i class="ace-icon fa fa-wrench"></i>
                                        Fee Settings
                                    </button> -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Statistics Cards -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="row">
                        <!-- Today's Collection -->
                        <div class="col-xs-12 col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header widget-header-flat widget-header-small">
                                    <h5 class="widget-title">
                                        <i class="ace-icon fa fa-money"></i>
                                        Today's Collection
                                    </h5>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main padding-6">
                                        <h3 class="green">
                                            Rs. <?= number_format($stats['today_collection'], 2) ?>
                                        </h3>
                                        <small class="grey">Collected today</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- This Month -->
                        <div class="col-xs-12 col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header widget-header-flat widget-header-small">
                                    <h5 class="widget-title">
                                        <i class="ace-icon fa fa-calendar"></i>
                                        This Month
                                    </h5>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main padding-6">
                                        <h3 class="blue">
                                            Rs. <?= number_format($stats['month_collection'], 2) ?>
                                        </h3>
                                        <small class="grey">Monthly collection</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Outstanding -->
                        <div class="col-xs-12 col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header widget-header-flat widget-header-small">
                                    <h5 class="widget-title">
                                        <i class="ace-icon fa fa-exclamation-triangle"></i>
                                        Outstanding
                                    </h5>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main padding-6">
                                        <h3 class="orange">
                                            Rs. <?= number_format($stats['total_outstanding'], 2) ?>
                                        </h3>
                                        <small class="grey">Total pending</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Defaulters -->
                        <div class="col-xs-12 col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header widget-header-flat widget-header-small">
                                    <h5 class="widget-title">
                                        <i class="ace-icon fa fa-users"></i>
                                        Defaulters
                                    </h5>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main padding-6">
                                        <h3 class="red">
                                            <?= $stats['defaulters_count'] ?>
                                        </h3>
                                        <small class="grey">Overdue students</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Fee Generated Months -->
            <?php
            // Get generated months from last generation OR from configured months
            $generatedMonthsList = [];

            if (!empty($last_generation) && !empty($last_generation['generated_months'])) {
                // Use from generation log
                $generatedMonthsList = explode(',', $last_generation['generated_months']);
            } elseif (!empty($configured_months)) {
                // Fallback: extract from configured months
                foreach ($configured_months as $cm) {
                    $generatedMonthsList[] = date('Y-m', strtotime($cm['month_date']));
                }
            }
            ?>

            <?php if (!empty($generatedMonthsList)): ?>
                <div class="row" style="margin-top: 15px;">
                    <div class="col-sm-12">
                        <h4 class="header blue bolder smaller">
                            <i class="ace-icon fa fa-calendar-check-o"></i>
                            Fee Generated for These Months (Click to Collect)
                        </h4>
                    </div>
                </div>

                <div class="row" style="margin-top: 10px;">
                    <?php if (!empty($last_generation)): ?>
                        <div class="alert alert-success generation-info"
                            style="margin-bottom: 15px; border-left: 4px solid #5cb85c;">
                            <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap;">
                                <div style="flex: 1; min-width: 300px;">
                                    <h4 style="margin: 0 0 8px 0; color: #3c763d;">
                                        <i class="fa fa-check-circle"></i>
                                        <strong>Last Fee Generation for Active Session</strong>
                                    </h4>
                                    <div style="font-size: 13px; color: #3c763d;">
                                        <i class="fa fa-calendar"></i>
                                        <strong>Period:</strong>
                                        <?php
                                        $months = ['', 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
                                        $startMonth = $months[$last_generation['start_month']];
                                        $endMonth = $months[$last_generation['end_month']];
                                        ?>
                                        <strong style="color: #2d6a3e;">
                                            <?= $startMonth ?> <?= $last_generation['start_year'] ?>
                                            <?php if (
                                                $last_generation['start_month'] != $last_generation['end_month'] ||
                                                $last_generation['start_year'] != $last_generation['end_year']
                                            ): ?>
                                                to <?= $endMonth ?> <?= $last_generation['end_year'] ?>
                                            <?php endif; ?>
                                        </strong>
                                        <span style="margin-left: 15px;">
                                            <i class="fa fa-users"></i>
                                            <strong><?= $last_generation['generated_count'] ?></strong> entries
                                            created
                                        </span>
                                        <?php if ($last_generation['skipped_count'] > 0): ?>
                                            <span style="margin-left: 15px;">
                                                <i class="fa fa-ban"></i>
                                                <strong><?= $last_generation['skipped_count'] ?></strong> skipped
                                                (duplicates)
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <?php if (!empty($last_generation['classes_processed'])): ?>
                                        <div style="font-size: 12px; color: #3c763d; margin-top: 5px;">
                                            <i class="fa fa-graduation-cap"></i>
                                            <strong>Classes:</strong>
                                            <?= htmlspecialchars($last_generation['classes_processed']) ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div style="text-align: right; color: #3c763d; font-size: 11px;">
                                    <i class="fa fa-clock-o"></i>
                                    <?= date('d M Y, h:i A', strtotime($last_generation['created_at'])) ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php
                    // Get generated months from last generation OR from configured months
                    $generatedMonthsList = [];

                    if (!empty($last_generation) && !empty($last_generation['generated_months'])) {
                        // Use from generation log
                        $generatedMonthsList = explode(',', $last_generation['generated_months']);
                    } elseif (!empty($configured_months)) {
                        // Fallback: extract from configured months
                        foreach ($configured_months as $cm) {
                            $generatedMonthsList[] = date('Y-m', strtotime($cm['month_date']));
                        }
                    }
                    ?>

                    <?php foreach ($generatedMonthsList as $genMonth):
                        $genMonth = trim($genMonth);
                        list($year, $monthNum) = explode('-', $genMonth);
                        $monthFullNames = ['', 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
                        $monthFullName = $monthFullNames[(int)$monthNum];

                        // Find matching configured month data
                        $monthData = null;
                        foreach ($configured_months as $cm) {
                            if ($cm['month_date'] === $genMonth . '-01') {
                                $monthData = $cm;
                                break;
                            }
                        }

                        $studentCount = $monthData['student_count'] ?? 0;
                        $totalDue = $monthData['total_due'] ?? 0;
                        $totalEntries = $monthData['total_entries'] ?? 0;
                        $status = $monthData['status'] ?? 'pending';

                        $collectUrl = 'index.php?r=fee/collectfee&fee_month=' . (int)$monthNum . '&fee_year=' . $year;
                    ?>
                        <div class="col-xs-12 col-sm-6 col-md-3">
                            <a href="<?= $collectUrl ?>" style="text-decoration: none;">
                                <div class="widget-box">
                                    <div class="widget-header widget-header-flat widget-header-small">
                                        <h5 class="widget-title">
                                            <i class="ace-icon fa fa-calendar"></i>
                                            <?= $monthFullName ?> <?= $year ?>
                                        </h5>
                                    </div>
                                    <div class="widget-body">
                                        <div class="widget-main padding-6">
                                            <h3
                                                class="<?= $status === 'overdue' ? 'red' : ($status === 'paid' ? 'green' : 'orange') ?>">
                                                <?= $studentCount ?>
                                            </h3>
                                            <small class="grey"><?= $totalEntries ?> entries | Rs.
                                                <?= number_format($totalDue / 1000, 1) ?>k due</small>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="row" style="margin-top: 10px;">
                    <div class="col-sm-12">
                        <div class="alert alert-warning">
                            <i class="fa fa-exclamation-triangle"></i>
                            <strong>No Fee Months Generated Yet</strong><br>
                            <small>Configure class fees and generate monthly fees to see them here.</small>
                            <br><br>
                            <a href="index.php?r=fee/configure-class-fees" class="btn btn-sm btn-primary">
                                <i class="fa fa-cogs"></i>
                                Configure & Generate Fees
                            </a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Recent Payments -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="widget-box">
                        <div class="widget-header">
                            <h4 class="widget-title lighter smaller">
                                <i class="ace-icon fa fa-history"></i>
                                Recent Payments
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-4">
                                <div style="position: relative;">
                                    <!-- Loading Spinner -->
                                    <div id="payments-spinner"
                                        style="display: none; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(255, 255, 255, 0.8); z-index: 10; text-align: center; padding-top: 100px;">
                                        <i class="ace-icon fa fa-spinner fa-spin blue" style="font-size: 48px;"></i>
                                    </div>

                                    <table class="table table-striped table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th>Receipt #</th>
                                                <th>Date</th>
                                                <th>Student</th>
                                                <th>Admission #</th>
                                                <th>Class</th>
                                                <th>Amount</th>
                                                <th>Mode</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody id="payments_body">
                                            <?php if (empty($recent_payments)): ?>
                                                <tr>
                                                    <td colspan="8" class="text-center">No recent payments found</td>
                                                </tr>
                                            <?php else: ?>
                                                <?php foreach ($recent_payments as $payment): ?>
                                                    <tr>
                                                        <td><?= $payment['receipt_number'] ?></td>
                                                        <td><?= date('d-M-Y', strtotime($payment['payment_date'])) ?></td>
                                                        <td><?= htmlspecialchars($payment['student_name']) ?></td>
                                                        <td><?= $payment['admission_no'] ?></td>
                                                        <td><?= htmlspecialchars($payment['class_name']) ?></td>
                                                        <td class="text-right">
                                                            <strong>Rs.
                                                                <?= number_format($payment['amount_paid'], 2) ?></strong>
                                                        </td>
                                                        <td>
                                                            <span
                                                                class="label label-info"><?= ucfirst($payment['payment_mode']) ?></span>
                                                        </td>
                                                        <td>
                                                            <span class="label label-success">Success</span>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Pagination -->
                                <div class="pagination-container text-center">
                                    <?= LinkPager::widget([
                                        'pagination' => $pages,
                                        'options' => ['class' => 'pagination justify-content-center'],
                                        'prevPageLabel' => '&laquo; Previous',
                                        'nextPageLabel' => 'Next &raquo;',
                                        'firstPageLabel' => 'First',
                                        'lastPageLabel' => 'Last',
                                        'maxButtonCount' => 5,
                                        'linkOptions' => ['class' => 'page-link'],
                                        'disabledPageCssClass' => 'disabled',
                                        'prevPageCssClass' => 'page-item',
                                        'nextPageCssClass' => 'page-item',
                                        'firstPageCssClass' => 'page-item',
                                        'lastPageCssClass' => 'page-item',
                                        'activePageCssClass' => 'active',
                                    ]); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div><!-- /.page-content -->
    </div>
</div>

<script>
    function showPaymentsSpinner() {
        $('#payments-spinner').show();
    }

    function hidePaymentsSpinner() {
        $('#payments-spinner').hide();
    }

    // Handle pagination clicks for recent payments
    $(document).on('click', '.pagination a', function(e) {
        e.preventDefault();
        var url = $(this).attr('href');

        showPaymentsSpinner();

        $.ajax({
            type: "GET",
            url: url,
            success: function(data) {
                var $response = $('<div>').html(data);
                var tableBody = $response.find('#payments_body').html();
                var pagination = $response.find('.pagination-container').html();

                hidePaymentsSpinner();

                if (tableBody) {
                    $('#payments_body').html(tableBody);

                    if (pagination) {
                        $('.pagination-container').html(pagination);
                    }

                    // Scroll to recent payments section
                    $('html, body').animate({
                        scrollTop: $(".widget-header:contains('Recent Payments')").closest(
                                '.widget-box').offset()
                            .top - 100
                    }, 300);
                }
            },
            error: function() {
                hidePaymentsSpinner();
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to load payments'
                });
            }
        });
    });

    function showGenerateFeesModal() {
        // Check if fee settings are configured
        $.ajax({
            url: 'index.php?r=fee/check-fee-settings',
            type: 'GET',
            success: function(response) {
                if (response.settings_configured) {
                    // Settings exist, show the class configuration modal
                    loadClassFeeConfigModal();
                } else {
                    // No settings, prompt to configure
                    Swal.fire({
                        title: 'Fee Settings Required!',
                        html: `
                        <div class="alert alert-warning" style="text-align: left; margin-bottom: 15px;">
                            <i class="fa fa-exclamation-triangle"></i>
                            <strong>Configure Fee Settings First!</strong><br><br>
                            You need to configure fee payment types and months before proceeding.
                        </div>
                        <div style="text-align: left;">
                            <strong>Steps:</strong><br>
                            1. Click <strong>Fee Settings</strong><br>
                            2. Configure each fee type (One-Time/Monthly)<br>
                            3. Select applicable months<br>
                            4. Save settings<br>
                            5. Then return here to configure classes
                        </div>
                    `,
                        width: 600,
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: '<i class="fa fa-wrench"></i> Open Fee Settings',
                        cancelButtonText: '<i class="fa fa-times"></i> Cancel',
                        icon: 'warning'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            showFeeSettingsModal();
                        }
                    });
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to check fee settings.'
                });
            }
        });
    }

    function loadClassFeeConfigModal() {
        Swal.fire({
            title: 'Loading...',
            text: 'Preparing fee configuration',
            allowOutsideClick: false,
            showConfirmButton: false,
            willOpen: () => {
                Swal.showLoading();
            }
        });

        $.ajax({
            url: 'index.php?r=fee/load-class-config',
            type: 'GET',
            success: function(response) {
                Swal.fire({
                    title: '<i class="fa fa-graduation-cap"></i> Configure Class Fees & Generate',
                    html: response,
                    width: '1200px',
                    showCancelButton: false,
                    showConfirmButton: false,
                    customClass: {
                        popup: 'class-config-modal'
                    },
                    heightAuto: false,
                    didOpen: () => {
                        // Initialize the modal interactions
                        initializeClassConfigModal();
                    }
                });
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to load class configuration.'
                });
            }
        });
    }

    function initializeClassConfigModal() {
        // Get data from hidden divs
        window.classConfigs = JSON.parse($('#class-configs-data').text() || '{}');
        window.feeTypes = JSON.parse($('#fee-types-data').text() || '[]');
        window.currentClassId = null;

        // Load the first class automatically
        var firstClass = $('#classTabs li:first');
        if (firstClass.length) {
            var classId = firstClass.data('class-id');
            var className = firstClass.find('a').data('class-name');
            if (classId && className) {
                selectClass(classId, className);
            }
        }
    }

    function selectClass(classId, className) {
        window.currentClassId = classId;

        // Show the actions bar
        $('#config-actions-bar').show();

        // Load configuration for this class
        loadClassConfiguration(classId, className);
    }

    function getDaySuffix(day) {
        if (day >= 11 && day <= 13) {
            return 'th';
        }
        switch (day % 10) {
            case 1:
                return 'st';
            case 2:
                return 'nd';
            case 3:
                return 'rd';
            default:
                return 'th';
        }
    }

    function loadClassConfiguration(classId, className) {
        var existingConfig = window.classConfigs[classId] || null;
        var feeTypes = window.feeTypes;

        var html = `
        <div class="config-header">
            <h4><i class="fa fa-cog"></i> Configure Fees for ${className}</h4>
        </div>

        <form id="classConfigForm" data-class-id="${classId}" data-class-name="${className}">
            <div style="margin-bottom: 8px;">
                <label style="font-weight: 600; font-size: 12px; margin-bottom: 8px; display: block;">
                    <i class="fa fa-tag"></i> Fee Types Configuration
                </label>
    `;

        feeTypes.forEach(function(type) {
            // Check if this fee type is already configured
            var existingType = null;
            if (existingConfig && existingConfig.fee_types) {
                existingType = existingConfig.fee_types.find(t => t.fee_type_id == type.fee_type_id);
            }

            var isEnabled = existingType !== null && existingType !== undefined;
            var paymentType = type.payment_type || 'one_time';
            var paymentBadge = paymentType === 'monthly' ?
                '<span class="label label-info fee-type-badge">Monthly</span>' :
                '<span class="label label-default fee-type-badge">One-Time</span>';

            html += `
            <div class="fee-type-row ${isEnabled ? 'enabled' : ''}" data-type-id="${type.fee_type_id}">
                <div class="fee-type-header">
                    <div class="fee-type-toggle">
                        <input type="checkbox" 
                               class="fee-type-checkbox" 
                               data-type-id="${type.fee_type_id}"
                               ${isEnabled ? 'checked' : ''}>
                        <span style="font-size: 12px;">${type.name}</span>
                        ${type.is_mandatory == 1 ? '<span class="label label-danger fee-type-badge">Required</span>' : ''}
                        ${paymentBadge}
                    </div>
                </div>
                <div class="fee-type-details" style="${isEnabled ? 'display: block;' : ''}">
                    <div class="form-row">
                        <div class="form-field">
                            <label>Amount (Rs.) <span style="color: red;">*</span></label>
                            <input type="number" 
                                   name="amount_${type.fee_type_id}" 
                                   class="form-control" 
                                   min="0" 
                                   step="0.01" 
                                   placeholder="0.00"
                                   value="${existingType ? existingType.amount : ''}">
                        </div>
                        <div class="form-field">
                            <label>Due Day of Month</label>
                            <input type="number" 
                                   name="due_day_${type.fee_type_id}" 
                                   class="form-control" 
                                   min="0" max="30"
                                   value="${existingType ? existingType.due_day || 0 : 0}">
                            <small style="display: block; margin-top: 2px; color: #666; font-size: 9px;">
                                Fee will be due on this day each month
                            </small>
                        </div>
                        <div class="form-field">
                            <label>Fine Type</label>
                            <select name="fine_type_${type.fee_type_id}" class="form-control">
                                <option value="none" ${!existingType || existingType.fine_type === 'none' ? 'selected' : ''}>No Fine</option>
                                <option value="fixed" ${existingType && existingType.fine_type === 'fixed' ? 'selected' : ''}>Fixed</option>
                                <option value="percentage" ${existingType && existingType.fine_type === 'percentage' ? 'selected' : ''}>Percentage</option>
                            </select>
                        </div>
                        <div class="form-field">
                            <label>Fine Value</label>
                            <input type="number" 
                                   name="fine_value_${type.fee_type_id}" 
                                   class="form-control" 
                                   min="0" 
                                   step="0.01"
                                   value="${existingType ? existingType.fine_value || 0 : 0}">
                        </div>
                        <div class="form-field">
                            <label>Grace Days</label>
                            <input type="number" 
                                   name="grace_days_${type.fee_type_id}" 
                                   class="form-control" 
                                   min="0"
                                   value="${existingType ? existingType.grace_period_days || 0 : 0}">
                        </div>
                    </div>
                </div>
            </div>
        `;
        });

        html += `
            </div>
            <div style="margin-top: 10px; padding: 8px 10px; background: #f8f9fa; border-radius: 4px; border: 1px solid #ddd;">
                <label style="margin: 0; display: flex; align-items: start; cursor: pointer;">
                    <input type="checkbox" id="auto_assign" name="auto_assign" value="1" checked style="margin-right: 8px; margin-top: 2px; width: 16px; height: 16px;">
                    <div>
                        <strong style="display: block; margin-bottom: 2px; font-size: 12px;">Auto-assign to students in this class</strong>
                        <small style="display: block; color: #666; font-size: 10px;">
                            Automatically create fee structure for all students currently enrolled in ${className}
                        </small>
                    </div>
                </label>
            </div>
        </form>
    `;

        // Update the correct tab pane
        $('#class-' + classId).html(html);

        // Initialize fee type toggles
        $('#class-' + classId + ' .fee-type-checkbox').on('change', function() {
            var row = $(this).closest('.fee-type-row');
            var details = row.find('.fee-type-details');

            if ($(this).is(':checked')) {
                row.addClass('enabled');
                details.slideDown();
                details.find('input[name^="amount_"]').attr('required', true);
            } else {
                row.removeClass('enabled');
                details.slideUp();
                details.find('input[name^="amount_"]').removeAttr('required');
            }
        });
    }

    function saveClassConfig() {
        var form = $('#classConfigForm');
        var classId = form.data('class-id');
        var className = form.data('class-name');

        // Collect fee types data
        var feeTypes = [];
        $('.fee-type-checkbox:checked').each(function() {
            var typeId = $(this).data('type-id');
            var amount = $('input[name="amount_' + typeId + '"]').val();

            if (amount && amount > 0) {
                feeTypes.push({
                    fee_type_id: typeId,
                    amount: amount,
                    due_day: $('select[name="due_day_' + typeId + '"]').val(),
                    fine_type: $('select[name="fine_type_' + typeId + '"]').val(),
                    fine_value: $('input[name="fine_value_' + typeId + '"]').val(),
                    grace_days: $('input[name="grace_days_' + typeId + '"]').val()
                });
            }
        });

        if (feeTypes.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'No Fee Types!',
                text: 'Please enable and configure at least one fee type.'
            });
            return;
        }

        Swal.fire({
            title: 'Saving...',
            text: 'Configuring fees for ' + className,
            allowOutsideClick: false,
            showConfirmButton: false,
            willOpen: () => {
                Swal.showLoading();
            }
        });

        $.ajax({
            url: 'index.php?r=fee/save-class-config',
            type: 'POST',
            data: {
                _csrf: '<?= Yii::$app->request->getCsrfToken() ?>',
                class_id: classId,
                class_name: className,
                fee_types: feeTypes,
                auto_assign: $('#auto_assign').is(':checked') ? 1 : 0
            },
            success: function(response) {
                if (response.success) {
                    // Mark tab as configured
                    var currentTab = $('#classTabs li[data-class-id="' + classId + '"]');
                    currentTab.find('.class-status-badge').html(
                        '<span class="label label-success label-sm"><i class="fa fa-check"></i></span>'
                    );

                    Swal.fire({
                        icon: 'success',
                        title: 'Saved!',
                        text: response.message,
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        // Reload the modal to show updated data
                        loadClassFeeConfigModal();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: response.message
                    });
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to save configuration'
                });
            }
        });
    }

    function proceedToGenerate() {
        // First save the current configuration
        var form = $('#classConfigForm');
        var classId = form.data('class-id');
        var className = form.data('class-name');

        // Collect fee types data
        var feeTypes = [];
        $('.fee-type-checkbox:checked').each(function() {
            var typeId = $(this).data('type-id');
            var amount = $('input[name="amount_' + typeId + '"]').val();

            if (amount && amount > 0) {
                feeTypes.push({
                    fee_type_id: typeId,
                    amount: amount,
                    due_day: $('select[name="due_day_' + typeId + '"]').val(),
                    fine_type: $('select[name="fine_type_' + typeId + '"]').val(),
                    fine_value: $('input[name="fine_value_' + typeId + '"]').val(),
                    grace_days: $('input[name="grace_days_' + typeId + '"]').val()
                });
            }
        });

        if (feeTypes.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'No Fee Types!',
                text: 'Please enable and configure at least one fee type before proceeding.'
            });
            return;
        }

        Swal.fire({
            title: 'Saving...',
            text: 'Saving configuration and preparing to generate',
            allowOutsideClick: false,
            showConfirmButton: false,
            willOpen: () => {
                Swal.showLoading();
            }
        });

        $.ajax({
            url: 'index.php?r=fee/save-class-config',
            type: 'POST',
            data: {
                _csrf: '<?= Yii::$app->request->getCsrfToken() ?>',
                class_id: classId,
                class_name: className,
                fee_types: feeTypes,
                auto_assign: $('#auto_assign').is(':checked') ? 1 : 0
            },
            success: function(response) {
                if (response.success) {
                    Swal.close();
                    // Show the generate fees form
                    showGenerateFeesForm();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: response.message
                    });
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to save configuration'
                });
            }
        });
    }

    function showGenerateFeesForm() {
        // Get current month and year
        const months = ['January', 'February', 'March', 'April', 'May', 'June',
            'July', 'August', 'September', 'October', 'November', 'December'
        ];
        const currentMonth = new Date().getMonth() + 1;
        const currentYear = new Date().getFullYear();

        // Build month options
        let startMonthOptions = '';
        let endMonthOptions = '';
        for (let i = 1; i <= 12; i++) {
            startMonthOptions += ` < option value = "${i}"
$ {
    i === currentMonth ? 'selected' : ''
} > $ {
    months[i - 1]
} < /option>`;
            endMonthOptions += `<option value="${i}" ${i === currentMonth ? 'selected' : ''}>${months[i-1]}</option>`;
        }

        // Build year options
        let yearOptions = '';
        for (let y = currentYear - 1; y <= currentYear + 1; y++) {
            yearOptions += `<option value="${y}" ${y === currentYear ? 'selected' : ''}>${y}</option>`;
        }

        Swal.fire({
            title: '<i class="fa fa-calendar-check-o"></i> Generate Fees',
            html: `
            <div class="alert alert-info" style="text-align: left; margin-bottom: 15px; font-size: 13px;">
                <i class="fa fa-info-circle"></i>
                <strong>About Fee Generation:</strong><br>
                This will create fee structures for all configured classes based on their fee types and payment schedules.
            </div>
            <div style="text-align: left;">
                <div class="row" style="margin-bottom: 15px;">
                    <div class="col-sm-6">
                        <label style="font-weight: 600;">Start Month <span style="color: red;">*</span></label>
                        <select id="start_month" class="form-control" style="padding: 8px;">${startMonthOptions}</select>
                    </div>
                    <div class="col-sm-6">
                        <label style="font-weight: 600;">Start Year <span style="color: red;">*</span></label>
                        <select id="start_year" class="form-control" style="padding: 8px;">${yearOptions}</select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-6">
                        <label style="font-weight: 600;">End Month <span style="color: red;">*</span></label>
                        <select id="end_month" class="form-control" style="padding: 8px;">${endMonthOptions}</select>
                    </div>
                    <div class="col-sm-6">
                        <label style="font-weight: 600;">End Year <span style="color: red;">*</span></label>
                        <select id="end_year" class="form-control" style="padding: 8px;">${yearOptions}</select>
                    </div>
                </div>
            </div>
            <div class="alert alert-warning" style="text-align: left; margin-top: 15px; font-size: 12px;">
                <i class="fa fa-exclamation-triangle"></i>
                <strong>Note:</strong> Duplicate entries (same student, same month) will be automatically skipped.
            </div>
        `,
            width: 650,
            showCancelButton: true,
            showDenyButton: true,
            confirmButtonColor: '#5cb85c',
            denyButtonColor: '#5bc0de',
            cancelButtonColor: '#d33',
            confirmButtonText: '<i class="fa fa-bolt"></i> Generate Now',
            denyButtonText: '<i class="fa fa-search"></i> Preview First',
            cancelButtonText: '<i class="fa fa-times"></i> Cancel',
            preConfirm: () => {
                return getDateRangeValues();
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // Direct generation
                generateFeesNow(result.value);
            } else if (result.isDenied) {
                // Show preview first
                const dateRange = getDateRangeValues();
                showGenerationPreview(dateRange);
            }
        });
    }

    function getDateRangeValues() {
        return {
            start_month: document.getElementById('start_month').value,
            start_year: document.getElementById('start_year').value,
            end_month: document.getElementById('end_month').value,
            end_year: document.getElementById('end_year').value
        };
    }

    function showGenerationPreview(dateRange) {
        Swal.fire({
            title: 'Loading Preview...',
            text: 'Calculating what will be generated',
            allowOutsideClick: false,
            showConfirmButton: false,
            willOpen: () => {
                Swal.showLoading();
            }
        });

        $.ajax({
            url: 'index.php?r=fee/preview-generation',
            type: 'POST',
            data: {
                _csrf: '<?= Yii::$app->request->getCsrfToken() ?>',
                ...dateRange
            },
            success: function(response) {
                if (response.success) {
                    let previewHtml = `
                    <div style="text-align: left; max-height: 500px; overflow-y: auto;">
                        <div class="alert alert-info" style="font-size: 13px; margin-bottom: 15px;">
                            <i class="fa fa-info-circle"></i>
                            <strong>Generation Summary</strong><br>
                            Total Fee Masters: <strong>${response.fee_masters_count}</strong><br>
                            Month(s) to Process: <strong>${response.months_count}</strong><br>
                            Total Fee Entries: <strong>${response.total_entries}</strong>
                        </div>
                `;

                    if (response.preview_data.length === 0) {
                        previewHtml += `
                        <div class="alert alert-warning">
                            <i class="fa fa-exclamation-triangle"></i>
                            <strong>No Configured Classes Found!</strong><br>
                            Please configure class fees first using the "Generate Fee" button 
                            (select classes and set fee types).
                        </div>
                    `;
                    } else {
                        previewHtml += '<div style="margin-top: 10px;">';
                        response.preview_data.forEach((item, index) => {
                            previewHtml += `
                            <div style="background: #f8f9fa; border: 1px solid #ddd; border-radius: 4px; 
                                        padding: 12px; margin-bottom: 10px;">
                                <div style="font-weight: 600; color: #667eea; margin-bottom: 8px;">
                                    <i class="fa fa-graduation-cap"></i> ${item.class_name}
                                </div>
                                <div style="font-size: 12px; color: #666;">
                                    <strong>Fee Group:</strong> ${item.fee_group}<br>
                                    <strong>Students:</strong> ${item.student_count}<br>
                                    <strong>Fee Types:</strong> ${item.fee_types_count}<br>
                                    <strong>Amount per Entry:</strong> Rs. ${item.monthly_amount.toFixed(2)}<br>
                                    <strong>Total Entries:</strong> ${item.total_entries}
                                </div>
                                <div style="margin-top: 8px; padding-top: 8px; border-top: 1px solid #ddd;">
                                    <small style="color: #888;">
                                        ${item.fee_types.map(ft => 
                                            `<span class="label label-${ft.type === 'monthly' ? 'info' : 'default'}" 
                                                   style="font-size: 10px; margin-right: 4px;">
                                                ${ft.name}: Rs. ${ft.amount}
                                            </span>`
                                        ).join('')}
                                    </small>
                                </div>
                            </div>
                        `;
                        });
                        previewHtml += '</div>';
                    }

                    previewHtml += '</div>';

                    Swal.fire({
                        title: '<i class="fa fa-eye"></i> Generation Preview',
                        html: previewHtml,
                        width: 750,
                        showCancelButton: response.preview_data.length > 0,
                        showConfirmButton: response.preview_data.length > 0,
                        confirmButtonColor: '#5cb85c',
                        cancelButtonColor: '#d33',
                        confirmButtonText: '<i class="fa fa-check"></i> Proceed with Generation',
                        cancelButtonText: '<i class="fa fa-times"></i> Cancel'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            generateFeesNow(dateRange);
                        }
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Preview Failed',
                        text: response.message
                    });
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Failed to load preview'
                });
            }
        });
    }

    function generateFeesNow(dateRange) {
        Swal.fire({
            title: 'Generating Fees...',
            html: `
            <div style="text-align: center; padding: 20px;">
                <i class="ace-icon fa fa-spinner fa-spin blue" style="font-size: 48px;"></i>
                <p style="margin-top: 15px; font-size: 14px;">
                    Creating fee structures...<br>
                    <small>This may take a moment. Please wait.</small>
                </p>
            </div>
        `,
            allowOutsideClick: false,
            showConfirmButton: false
        });

        // Create form and submit
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'index.php?r=fee/generate-monthly-fees';

        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_csrf';
        csrfInput.value = '<?= Yii::$app->request->getCsrfToken() ?>';
        form.appendChild(csrfInput);

        for (const [key, value] of Object.entries(dateRange)) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = key;
            input.value = value;
            form.appendChild(input);
        }

        document.body.appendChild(form);
        form.submit();
    }

    function markOverdueFees() {
        Swal.fire({
            title: 'Mark Overdue Fees?',
            text: 'This will mark all fees past their due date as overdue.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#f79263',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, Mark!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Processing...',
                    text: 'Marking overdue fees...',
                    icon: 'info',
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    willOpen: () => {
                        Swal.showLoading();
                    }
                });
                window.location.href = 'index.php?r=fee/mark-overdue-fees';
            }
        });
    }

    function truncateFees() {
        Swal.fire({
            title: 'Truncate ALL Fee Data?',
            html: '<strong style="color: red;">⚠️ EXTREME WARNING: This will permanently delete:</strong><br><br>' +
                '<strong>Fee Data:</strong><br>' +
                '• All fee structures<br>' +
                '• All fee payments<br>' +
                '• All fee reminders<br><br>' +
                '<strong>Fee Configuration:</strong><br>' +
                '• All fee masters<br>' +
                '<strong style="color: red; font-size: 16px;">⚠️ This will RESET the ENTIRE fee system!</strong><br>' +
                '<strong>This action CANNOT be undone!</strong>',
            icon: 'error',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, DELETE EVERYTHING!',
            cancelButtonText: 'Cancel',
            input: 'text',
            inputPlaceholder: 'Type "DELETE" to confirm',
            inputValidator: (value) => {
                if (value !== 'DELETE') {
                    return 'You must type DELETE to confirm!';
                }
            }
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Deleting...',
                    text: 'Removing all fee data...',
                    icon: 'info',
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    willOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Create form and submit with CSRF token
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'index.php?r=fee/truncate-fees';

                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_csrf';
                csrfInput.value = '<?= Yii::$app->request->getCsrfToken() ?>';
                form.appendChild(csrfInput);

                const confirmInput = document.createElement('input');
                confirmInput.type = 'hidden';
                confirmInput.name = 'confirm';
                confirmInput.value = 'DELETE';
                form.appendChild(confirmInput);

                document.body.appendChild(form);
                form.submit();
            }
        });
    }

    function showFeeSettingsModal() {
        Swal.fire({
            title: 'Loading Fee Settings...',
            text: 'Please wait',
            icon: 'info',
            allowOutsideClick: false,
            showConfirmButton: false,
            willOpen: () => {
                Swal.showLoading();
            }
        });

        $.ajax({
            url: 'index.php?r=fee/settings',
            type: 'GET',
            success: function(response) {
                Swal.fire({
                    title: '<i class="fa fa-wrench"></i> Fee Configuration Settings',
                    html: response,
                    width: '1100px',
                    showCancelButton: false,
                    showConfirmButton: false,
                    customClass: {
                        popup: 'fee-settings-modal'
                    },
                    heightAuto: false
                });
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to load fee settings.'
                });
            }
        });
    }

    // Check for flash messages
    <?php if (Yii::$app->session->hasFlash('success')): ?>
        <?php
        $successMsg = Yii::$app->session->getFlash('success');
        $isFeeGenerated = Yii::$app->session->hasFlash('fee_generated') ||
            (strpos($successMsg, 'generated') !== false || strpos($successMsg, 'Generated') !== false);
        ?>
        <?php if ($isFeeGenerated): ?>
            var successMessage = '<?= $successMsg ?>' +
                '<br><br><small style="color: #666;"><i class="fa fa-arrow-down"></i> Scroll down to view configured fee months</small>';
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                html: successMessage,
                timer: 4000,
                showConfirmButton: true,
                confirmButtonText: '<i class="fa fa-eye"></i> View Fee Months',
                confirmButtonColor: '#4dabf7'
            }).then((result) => {
                if (result.isConfirmed || result.isDismissed) {
                    var configuredSection = $('.widget-header-blue').closest('.widget-box');
                    if (configuredSection.length) {
                        $('html, body').animate({
                            scrollTop: configuredSection.offset().top - 80
                        }, 1000, 'swing');
                    }
                }
            });
        <?php else: ?>
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: '<?= $successMsg ?>',
                timer: 3000,
                showConfirmButton: false
            });
        <?php endif; ?>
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

    // Initialize tooltips for month cards
    $(document).ready(function() {
        $('[data-toggle="tooltip"]').tooltip({
            container: 'body',
            animation: true
        });

        // Check if fee was just generated (from flash message)
        <?php if (
            Yii::$app->session->hasFlash('success') &&
            (strpos(Yii::$app->session->getFlash('success'), 'generated') !== false ||
                strpos(Yii::$app->session->getFlash('success'), 'Generated') !== false)
        ): ?>
            // Add pulse animation to month cards
            $('.month-card').each(function(index) {
                var $card = $(this);
                $card.css('opacity', '0');
                setTimeout(function() {
                    $card.addClass('fade-in pulse-animate');
                }, index * 100);
            });
        <?php endif; ?>
    });
</script>