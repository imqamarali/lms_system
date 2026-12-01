<?php

use yii\widgets\LinkPager;

?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    .table>thead>tr>th {
        background-color: #f5f5f5;
        font-weight: 600;
        border-bottom: 2px solid #ddd;
    }

    .red {
        color: #d15b47;
    }

    .green {
        color: #82af6f;
    }

    #students-table tbody tr:hover {
        background-color: #f9f9f9;
    }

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

    /* Month badge styling - Simple Colored Text */
    .month-badge {
        display: inline-block;
        padding: 2px 0;
        margin: 0 8px 2px 0;
        cursor: help;
        transition: all 0.2s ease;
        background: transparent;
        font-weight: 600;
        font-size: 13px;
        border-bottom: 2px solid transparent;
    }

    .month-badge:hover {
        transform: translateY(-1px);
        border-bottom-color: currentColor;
    }

    .month-badge i {
        margin-right: 4px;
        font-size: 14px;
    }

    .month-badge strong {
        font-weight: 700;
        font-size: 13px;
    }

    .month-badge .amount {
        font-weight: 700;
        margin-left: 4px;
        font-size: 13px;
    }

    .month-badge .status-text {
        font-size: 11px;
        opacity: 0.8;
        margin-left: 3px;
        font-style: italic;
    }

    /* Month status colors - Vibrant Text Colors */
    .month-badge.label-danger {
        color: #dc2626;
    }

    .month-badge.label-danger:hover {
        color: #b91c1c;
    }

    .month-badge.label-warning {
        color: #ea580c;
    }

    .month-badge.label-warning:hover {
        color: #c2410c;
    }

    .month-badge.label-info {
        color: #2563eb;
    }

    .month-badge.label-info:hover {
        color: #1d4ed8;
    }

    .month-badge.label-success {
        color: #16a34a;
    }

    .month-badge.label-success:hover {
        color: #15803d;
    }

    /* Due Months Column Container */
    .due-months-container {
        display: flex;
        flex-wrap: wrap;
        gap: 2px;
        padding: 2px;
        align-items: center;
        line-height: 1.8;
    }

    /* Responsive design for badges */
    @media (max-width: 768px) {
        .month-badge {
            font-size: 11px;
        }

        .month-badge i {
            font-size: 12px;
        }
    }

    /* Tooltip styling - Enhanced for HTML content */
    .tooltip-inner {
        background-color: #1e293b;
        color: #fff;
        padding: 12px 16px;
        border-radius: 8px;
        font-size: 12px;
        max-width: 380px;
        min-width: 250px;
        text-align: left;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5);
        border: 1px solid rgba(255, 255, 255, 0.1);
        line-height: 1.6;
    }

    .tooltip-inner strong {
        color: #fff;
        font-weight: 600;
    }

    .tooltip-inner i {
        margin-right: 6px;
        width: 14px;
        display: inline-block;
    }

    .tooltip.top .tooltip-arrow {
        border-top-color: #1e293b;
    }

    .tooltip.bottom .tooltip-arrow {
        border-bottom-color: #1e293b;
    }

    .tooltip.left .tooltip-arrow {
        border-left-color: #1e293b;
    }

    .tooltip.right .tooltip-arrow {
        border-right-color: #1e293b;
    }

    /* Ensure tooltips appear above everything */
    .tooltip {
        z-index: 10000 !important;
    }

    /* Highlight effect on table row hover */
    #students-table tbody tr:hover .month-badge {
        opacity: 1;
        font-weight: 700;
    }

    /* Fee Month Dropdown Styling */
    #fee_month_year {
        background: linear-gradient(to right, #fff 0%, #e3f2fd 100%);
        transition: all 0.3s ease;
    }

    #fee_month_year:focus {
        border-color: #4dabf7;
        box-shadow: 0 0 8px rgba(77, 171, 247, 0.3);
        background: #fff;
    }

    #fee_month_year option {
        padding: 8px;
        font-weight: 600;
    }

    #fee_month_year option:not(:first-child) {
        color: #4dabf7;
    }

    #fee_month_year option:first-child {
        color: #999;
        font-style: italic;
    }
</style>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php?r=fee/index">Fee Management</a>
                </li>
                <li class="active">Collect Fee</li>
            </ul>

            <div class="nav-search" id="nav-search">
                <span class="input-icon">
                    <button type="button" class="btn btn-primary btn-sm"
                        onclick="window.location.href='index.php?r=fee/index'">
                        <span class="ace-icon fa fa-arrow-left icon-on-right bigger-110"></span>
                        Back to Dashboard
                    </button>
                </span>
            </div>
        </div>

        <div class="page-content">
            <?php if (!empty($filter_data['fee_month']) && !empty($filter_data['fee_year'])): ?>
                <div class="alert alert-info"
                    style="margin-bottom: 15px; border-left: 4px solid #4dabf7; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                    <button type="button" class="close"
                        onclick="window.location.href='index.php?r=fee/collectfee'">&times;</button>
                    <h4 style="margin-top: 0; color: #31708f;">
                        <i class="fa fa-filter"></i>
                        <strong>Cumulative Fee View Active</strong>
                    </h4>
                    <div style="font-size: 14px; color: #31708f;">
                        <?php
                        $monthNames = ['', 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
                        $selectedMonth = $monthNames[$filter_data['fee_month']];
                        ?>
                        <i class="fa fa-calendar-check-o"></i>
                        Showing all fees up to and including:
                        <strong
                            style="color: #31708f; font-size: 16px; background: rgba(49, 112, 143, 0.1); padding: 4px 12px; border-radius: 4px;">
                            <?= $selectedMonth ?> <?= $filter_data['fee_year'] ?>
                        </strong>
                        <br>
                        <small style="margin-top: 5px; display: block;">
                            <i class="fa fa-info-circle"></i>
                            Includes all pending fees from previous months
                        </small>
                        <a href="index.php?r=fee/collectfee" class="btn btn-xs btn-warning" style="margin-top: 8px;">
                            <i class="fa fa-times-circle"></i> Clear Filter & Show All
                        </a>
                    </div>
                </div>
            <?php endif; ?>

            <form id="searchForm">
                <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />
                <fieldset>
                    <div class="row" style="display: flex; align-items: center;">
                        <div class="col-sm-2">
                            <label>Admission No</label>
                            <input type="text" class="form-control" name="admission_no" placeholder="Enter Admission No"
                                value="<?= $_POST['admission_no'] ?? '' ?>" />
                        </div>
                        <div class="col-sm-2">
                            <label>Student Name</label>
                            <input type="text" class="form-control" name="student_name" placeholder="Enter Student Name"
                                value="<?= $_POST['student_name'] ?? '' ?>" />
                        </div>
                        <div class="col-sm-2">
                            <label>Class</label>
                            <select class="form-control" name="class_id">
                                <option value="">All Classes</option>
                                <?php foreach ($classes as $class): ?>
                                    <option value="<?= htmlspecialchars($class['id']) ?>"
                                        <?= isset($_POST['class_id']) && $_POST['class_id'] == $class['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($class['class_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-sm-2">
                            <label>Section</label>
                            <select class="form-control" name="section_id">
                                <option value="">All Sections</option>
                                <?php foreach ($sections as $section): ?>
                                    <option value="<?= htmlspecialchars($section['id']) ?>"
                                        <?= isset($_POST['section_id']) && $_POST['section_id'] == $section['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($section['section_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-sm-3">
                            <label>
                                <i class="fa fa-calendar"></i> Month
                                <span class="label label-info" style="font-size: 9px; margin-left: 5px;">
                                    <i class="fa fa-bolt"></i> Generated Only
                                </span>
                                <?php if (!empty($filter_data['fee_month']) && !empty($filter_data['fee_year'])): ?>
                                    <?php
                                    $fullMonthNames = ['', 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
                                    $selectedMonthName = $fullMonthNames[$filter_data['fee_month']];
                                    ?>
                                    <span class="label label-success"
                                        style="font-size: 10px; margin-left: 5px; padding: 3px 8px;">
                                        <i class="fa fa-check-circle"></i> <?= $selectedMonthName ?>
                                        <?= $filter_data['fee_year'] ?>
                                    </span>
                                <?php endif; ?>
                            </label>
                            <select class="form-control" name="fee_month_year" id="fee_month_year"
                                onchange="updateHiddenFields(this.value)"
                                style="font-weight: 600; color: #4dabf7; border: 2px solid #e3f2fd;">

                                <?php if (!empty($generated_months)): ?>
                                    <?php
                                    $monthNames = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

                                    // Build current filter value from fee_month and fee_year
                                    $currentFilter = '';
                                    if (!empty($filter_data['fee_month']) && !empty($filter_data['fee_year'])) {
                                        $currentFilter = $filter_data['fee_year'] . '-' . str_pad($filter_data['fee_month'], 2, '0', STR_PAD_LEFT);
                                    }

                                    foreach ($generated_months as $genMonth):
                                        list($year, $month) = explode('-', $genMonth);
                                        $monthNum = (int)$month;
                                        $displayName = $monthNames[$monthNum] . '-' . $year;
                                        $isSelected = ($currentFilter === $genMonth);
                                    ?>
                                        <option value="<?= $genMonth ?>" <?= $isSelected ? 'selected' : '' ?>>
                                            <?= $displayName ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <option value="" disabled>No months generated yet</option>
                                <?php endif; ?>

                            </select>
                            <!-- Hidden fields for backward compatibility -->
                            <input type="hidden" name="fee_month" id="hidden_fee_month"
                                value="<?= $filter_data['fee_month'] ?? '' ?>">
                            <input type="hidden" name="fee_year" id="hidden_fee_year"
                                value="<?= $filter_data['fee_year'] ?? '' ?>">
                        </div>
                        <div class="col-sm-2" style="display:flex;flex-direction: column;">
                            <label style="color: transparent">Search</label>
                            <button type="button" class="btn btn-primary btn-sm" onclick="submitForm();showSpinner()">
                                <span class="ace-icon fa fa-search icon-on-right bigger-110"></span>
                                Search
                            </button>
                        </div>
                        <div class="col-sm-2" style="display:flex;flex-direction: column;">
                            <label style="color: transparent">Reset</label>
                            <button type="button" class="btn btn-default btn-sm"
                                onclick="window.location.href='index.php?r=fee/collectfee'">
                                <span class="ace-icon fa fa-refresh icon-on-right bigger-110"></span>
                                Reset
                            </button>
                        </div>
                    </div>
                </fieldset>
            </form>
            <div class="hr hr-18 dotted hr-double"></div>

            <div class="row">
                <div class="col-xs-12">
                    <div style="position: relative;">

                        <!-- Table Overlay with Spinner -->
                        <div id="table-spinner"
                            style="display: none; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(255, 255, 255, 0.8); z-index: 10; text-align: center; padding-top: 150px;">
                            <i class="ace-icon fa fa-spinner fa-spin blue" style="font-size: 48px;"></i>
                        </div>

                        <table id="students-table" class="table table-striped table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>Admission #</th>
                                    <th>Student Name</th>
                                    <th>Class</th>
                                    <th>Section</th>
                                    <th>Due Months</th>
                                    <th class="text-right">Outstanding</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="students_body">
                                <?php if (empty($students)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center">No students found.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($students as $student): ?>
                                        <tr>
                                            <td><strong><?= htmlspecialchars($student['admission_no']) ?></strong></td>
                                            <td><?= htmlspecialchars($student['student_name']) ?></td>
                                            <td><?= htmlspecialchars($student['class_name'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($student['section_name'] ?? '') ?></td>
                                            <td>
                                                <?php
                                                // Filter to show only UNPAID months (balance > 0)
                                                $unpaidMonths = array_filter($student['monthly_fees'], function ($fee) {
                                                    // Cast to float to handle string comparisons
                                                    $balance = floatval($fee['month_balance']);
                                                    return $balance > 0;
                                                });

                                                // Debug output available in browser console
                                                ?>
                                                <?php if (!empty($unpaidMonths)): ?>
                                                    <div class="due-months-container">
                                                        <?php foreach ($unpaidMonths as $monthFee):
                                                            // All months here are UNPAID (balance > 0)
                                                            // Determine badge color and icon based on status
                                                            $statusClass = 'label-warning';
                                                            $icon = 'fa-calendar';
                                                            $statusText = '';

                                                            // Set status based on payment status
                                                            if ($monthFee['month_status'] === 'overdue' || $monthFee['has_overdue']) {
                                                                $statusClass = 'label-danger';
                                                                $icon = 'fa-exclamation-triangle';
                                                                $statusText = 'Overdue';
                                                            } elseif ($monthFee['month_status'] === 'partial') {
                                                                $statusClass = 'label-info';
                                                                $icon = 'fa-info-circle';
                                                                $statusText = 'Partial';
                                                            } elseif ($monthFee['month_status'] === 'pending') {
                                                                $statusClass = 'label-warning';
                                                                $icon = 'fa-clock-o';
                                                                $statusText = 'Pending';
                                                            }

                                                            // Display the balance due amount
                                                            $displayAmount = 'Rs. ' . number_format($monthFee['month_balance'], 0);

                                                            // Format month name and year
                                                            $monthName = date('M', strtotime($monthFee['fee_month']));
                                                            $year = date('Y', strtotime($monthFee['fee_month']));
                                                            $fullMonthName = date('F', strtotime($monthFee['fee_month']));

                                                            // Calculate proper due date: Fee Month + Due Day
                                                            $calculatedDueDate = '';
                                                            if (!empty($monthFee['due_day']) && $monthFee['due_day'] > 0) {
                                                                // Get the fee month date
                                                                $feeMonthDate = new DateTime($monthFee['fee_month']);
                                                                $dueDay = (int)$monthFee['due_day'];

                                                                // Get last day of the month
                                                                $lastDayOfMonth = (int)$feeMonthDate->format('t');

                                                                // Use the due_day or last day if due_day exceeds it
                                                                $actualDay = min($dueDay, $lastDayOfMonth);

                                                                // Set the day
                                                                $feeMonthDate->setDate(
                                                                    $feeMonthDate->format('Y'),
                                                                    $feeMonthDate->format('m'),
                                                                    $actualDay
                                                                );

                                                                $calculatedDueDate = $feeMonthDate->format('d-M-Y');
                                                            } elseif (!empty($monthFee['earliest_due_date'])) {
                                                                // Fallback to database due_date
                                                                $calculatedDueDate = date('d-M-Y', strtotime($monthFee['earliest_due_date']));
                                                            }

                                                            // Create enhanced tooltip for UNPAID months
                                                            $statusColor = $monthFee['month_status'] === 'overdue' ? '#ef4444' : ($monthFee['month_status'] === 'partial' ? '#3b82f6' : '#f59e0b');
                                                            $statusLabel = ucfirst($monthFee['month_status']);

                                                            $tooltip = '<div style="text-align: left; line-height: 1.6;">';
                                                            $tooltip .= '<strong style="font-size: 13px; color: #fff; display: block; margin-bottom: 6px; border-bottom: 1px solid rgba(255,255,255,0.3); padding-bottom: 4px;">';
                                                            $tooltip .= '📅 ' . $fullMonthName . ' ' . $year . ' Fee</strong>';

                                                            if (!empty($monthFee['fee_groups'])) {
                                                                $tooltip .= '<div style="margin-bottom: 4px;"><i class="fa fa-tag"></i> <strong>Fee Type:</strong> ' . htmlspecialchars($monthFee['fee_groups']) . '</div>';
                                                            }

                                                            $tooltip .= '<div style="margin-bottom: 4px;"><i class="fa fa-exclamation-circle" style="color: ' . $statusColor . ';"></i> <strong>Status:</strong> <span style="color: ' . $statusColor . ';">' . $statusLabel . '</span></div>';
                                                            $tooltip .= '<div style="margin-bottom: 4px;"><i class="fa fa-money"></i> <strong>Total Fee:</strong> Rs. ' . number_format($monthFee['month_gross'], 2) . '</div>';

                                                            if ($monthFee['month_paid'] > 0) {
                                                                $tooltip .= '<div style="margin-bottom: 4px;"><i class="fa fa-check"></i> <strong>Already Paid:</strong> <span style="color: #4ade80;">Rs. ' . number_format($monthFee['month_paid'], 2) . '</span></div>';
                                                            }

                                                            $tooltip .= '<div style="margin-bottom: 6px;"><i class="fa fa-warning"></i> <strong>Amount Due:</strong> <span style="color: #fbbf24; font-weight: bold; font-size: 14px;">Rs. ' . number_format($monthFee['month_balance'], 2) . '</span></div>';

                                                            if (!empty($calculatedDueDate)) {
                                                                $isDuePassed = !empty($monthFee['earliest_due_date']) && strtotime($monthFee['earliest_due_date']) < time();
                                                                $dueDateColor = $isDuePassed ? '#ef4444' : '#60a5fa';
                                                                $tooltip .= '<div style="margin-bottom: 4px; border-top: 1px solid rgba(255,255,255,0.2); padding-top: 4px;"><i class="fa fa-calendar-times-o" style="color: ' . $dueDateColor . ';"></i> <strong>Due Date:</strong> <span style="color: ' . $dueDateColor . '; font-weight: bold;">' . $calculatedDueDate . '</span></div>';

                                                                if ($isDuePassed) {
                                                                    $daysPassed = floor((time() - strtotime($monthFee['earliest_due_date'])) / (60 * 60 * 24));
                                                                    $tooltip .= '<div style="color: #ef4444; font-size: 11px; font-weight: bold;"><i class="fa fa-clock-o"></i> ⚠️ ' . $daysPassed . ' days overdue!</div>';
                                                                }
                                                            }

                                                            $tooltip .= '</div>';
                                                        ?>
                                                            <span class="month-badge <?= $statusClass ?>"
                                                                title="<?= htmlspecialchars($tooltip) ?>" data-toggle="tooltip"
                                                                data-placement="top" data-html="true">
                                                                <i class="fa <?= $icon ?>"></i>
                                                                <strong><?= $monthName ?>-<?= $year ?>:</strong>
                                                                <span class="amount"><?= $displayAmount ?></span>
                                                                <?php if (!empty($calculatedDueDate)): ?>
                                                                    <br><small style="font-size: 10px; opacity: 0.8;">
                                                                        Due: <?= $calculatedDueDate ?>
                                                                    </small>
                                                                <?php endif; ?>
                                                            </span>
                                                        <?php endforeach; ?>
                                                    </div>
                                                <?php else: ?>
                                                    <span class="month-badge label-success">
                                                        <i class="fa fa-check-circle"></i>
                                                        <strong>All Paid</strong>
                                                        <span class="status-text">(No Dues)</span>
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-right">
                                                <strong class="<?= $student['total_outstanding'] > 0 ? 'red' : 'green' ?>">
                                                    Rs. <?= number_format($student['total_outstanding'], 2) ?>
                                                </strong>
                                            </td>
                                            <td>
                                                <a href="index.php?r=fee/feedetails&id=<?= $student['student_id'] ?>"
                                                    class="btn btn-primary btn-xs">
                                                    <i class="ace-icon fa fa-money"></i>
                                                    Collect Fee
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="pagination-container text-center mt-3">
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

<script>
    // Update hidden month and year fields from combined dropdown
    function updateHiddenFields(value) {
        if (value) {
            var parts = value.split('-');
            var year = parts[0];
            var month = parseInt(parts[1], 10);

            document.getElementById('hidden_fee_month').value = month;
            document.getElementById('hidden_fee_year').value = year;

            // Highlight dropdown when a month is selected
            $('#fee_month_year').css({
                'background-color': '#e8f5e9',
                'border-color': '#4caf50',
                'font-weight': '700',
                'color': '#2e7d32'
            });
        } else {
            document.getElementById('hidden_fee_month').value = '';
            document.getElementById('hidden_fee_year').value = '';

            // Reset dropdown styling when cleared
            $('#fee_month_year').css({
                'background-color': '',
                'border-color': '#e3f2fd',
                'font-weight': '600',
                'color': '#4dabf7'
            });
        }
    }

    function submitForm() {
        var form = document.getElementById('searchForm');

        // Store current dropdown value before submit
        var currentDropdownValue = $('#fee_month_year').val();

        $.ajax({
            type: "POST",
            url: 'index.php?r=fee/collectfee',
            data: $(form).serialize(),
            success: function(data) {
                var $response = $('<div>').html(data);
                var tableBody = $response.find('#students_body').html();
                var pagination = $response.find('.pagination-container').html();

                hideSpinner();

                if (tableBody) {
                    $('#students_body').html(tableBody);

                    // Update pagination if exists
                    if (pagination) {
                        $('.pagination-container').html(pagination);
                    } else {
                        $('.pagination-container').html('');
                    }

                    // Restore dropdown value after AJAX update
                    if (currentDropdownValue) {
                        $('#fee_month_year').val(currentDropdownValue);
                        $('#fee_month_year').css({
                            'background-color': '#e8f5e9',
                            'border-color': '#4caf50',
                            'font-weight': '700',
                            'color': '#2e7d32'
                        });
                    } else {
                        $('#fee_month_year').val('');
                    }

                    // Re-initialize tooltips for new content
                    setTimeout(function() {
                        $('[data-toggle="tooltip"]').tooltip('dispose');
                        $('[data-toggle="tooltip"]').tooltip({
                            html: true,
                            container: 'body',
                            animation: true,
                            delay: {
                                show: 300,
                                hide: 100
                            }
                        });
                    }, 100);
                } else {
                    hideSpinner();
                    location.reload();
                }
            },
            error: function() {
                hideSpinner();
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to load students'
                });
            }
        });
    }

    function showSpinner() {
        $('#table-spinner').show();
    }

    function hideSpinner() {
        $('#table-spinner').hide();
    }

    // Handle pagination clicks
    $(document).on('click', '.pagination a', function(e) {
        e.preventDefault();
        var url = $(this).attr('href');

        showSpinner();

        $.ajax({
            type: "GET",
            url: url,
            success: function(data) {
                var $response = $('<div>').html(data);
                var tableBody = $response.find('#students_body').html();
                var pagination = $response.find('.pagination-container').html();

                hideSpinner();

                if (tableBody) {
                    $('#students_body').html(tableBody);

                    if (pagination) {
                        $('.pagination-container').html(pagination);
                    }

                    // Re-initialize tooltips for new content
                    setTimeout(function() {
                        $('[data-toggle="tooltip"]').tooltip('dispose');
                        $('[data-toggle="tooltip"]').tooltip({
                            html: true,
                            container: 'body',
                            animation: true,
                            delay: {
                                show: 300,
                                hide: 100
                            }
                        });
                    }, 100);

                    // Scroll to top of table
                    $('html, body').animate({
                        scrollTop: $("#students-table").offset().top - 100
                    }, 300);
                }
            },
            error: function() {
                hideSpinner();
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to load page'
                });
            }
        });
    });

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

    // Initialize tooltips for month badges with HTML support
    $(document).ready(function() {
        // Enable Bootstrap tooltips with HTML enabled
        $('[data-toggle="tooltip"]').tooltip({
            html: true,
            container: 'body',
            animation: true,
            delay: {
                show: 300,
                hide: 100
            }
        });

        // Re-initialize tooltips after AJAX updates
        $(document).ajaxComplete(function() {
            // Destroy old tooltips first
            $('[data-toggle="tooltip"]').tooltip('dispose');
            // Re-initialize with HTML support
            $('[data-toggle="tooltip"]').tooltip({
                html: true,
                container: 'body',
                animation: true,
                delay: {
                    show: 300,
                    hide: 100
                }
            });
        });

        // Initialize dropdown from filter data on page load
        var filterMonth = '<?= $filter_data['fee_month'] ?? '' ?>';
        var filterYear = '<?= $filter_data['fee_year'] ?? '' ?>';

        console.log('Page Load - Filter Data:', {
            fee_month: filterMonth,
            fee_year: filterYear,
            dropdown_value: $('#fee_month_year').val()
        });

        <?php if (!empty($filter_data['fee_month']) && !empty($filter_data['fee_year'])): ?>
            // Set the dropdown value from existing filter
            var monthYear =
                '<?= $filter_data['fee_year'] ?>-<?= str_pad($filter_data['fee_month'], 2, "0", STR_PAD_LEFT) ?>';

            console.log('Setting dropdown to existing filter:', monthYear);

            // Force set the dropdown value
            setTimeout(function() {
                $('#fee_month_year').val(monthYear);

                // Verify it was set
                var actualValue = $('#fee_month_year').val();
                console.log('Dropdown value after setting:', actualValue);

                if (actualValue === monthYear) {
                    // Update hidden fields
                    document.getElementById('hidden_fee_month').value = '<?= $filter_data['fee_month'] ?>';
                    document.getElementById('hidden_fee_year').value = '<?= $filter_data['fee_year'] ?>';

                    // Highlight the selected dropdown
                    $('#fee_month_year').css({
                        'background-color': '#e8f5e9',
                        'border-color': '#4caf50',
                        'font-weight': '700',
                        'color': '#2e7d32'
                    });
                } else {
                    console.error('Failed to set dropdown value!', {
                        expected: monthYear,
                        actual: actualValue
                    });
                }
            }, 100);
        <?php else: ?>
            // Auto-select current month and apply search
            setTimeout(function() {
                var currentDate = new Date();
                var currentYear = currentDate.getFullYear();
                var currentMonth = currentDate.getMonth() + 1; // JavaScript months are 0-based
                var currentMonthYear = currentYear + '-' + String(currentMonth).padStart(2, '0');

                console.log('Auto-selecting current month:', currentMonthYear);

                // Check if current month exists in generated months
                var monthExists = false;
                $('#fee_month_year option').each(function() {
                    if ($(this).val() === currentMonthYear) {
                        monthExists = true;
                        return false; // break
                    }
                });

                if (monthExists) {
                    // Set dropdown to current month
                    $('#fee_month_year').val(currentMonthYear);

                    // Update hidden fields
                    document.getElementById('hidden_fee_month').value = currentMonth;
                    document.getElementById('hidden_fee_year').value = currentYear;

                    // Highlight the selected dropdown
                    $('#fee_month_year').css({
                        'background-color': '#e8f5e9',
                        'border-color': '#4caf50',
                        'font-weight': '700',
                        'color': '#2e7d32'
                    });

                    console.log('Current month selected, applying search...');

                    // Automatically apply search
                    submitForm();
                } else {
                    console.log('Current month not found in generated months, showing all data');
                    // Reset dropdown styling when no filter
                    $('#fee_month_year').val('');
                    $('#fee_month_year').css({
                        'background-color': '',
                        'border-color': '#e3f2fd',
                        'font-weight': '600',
                        'color': '#4dabf7'
                    });
                }
            }, 200);
        <?php endif; ?>
    });
</script>