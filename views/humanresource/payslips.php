<?php

use yii\helpers\Html;

$months = [
    1 => 'January',
    2 => 'February',
    3 => 'March',
    4 => 'April',
    5 => 'May',
    6 => 'June',
    7 => 'July',
    8 => 'August',
    9 => 'September',
    10 => 'October',
    11 => 'November',
    12 => 'December'
];

$selected_month = $filter['month'] ?? '';
$selected_year = $filter['year'] ?? '';
$selected_role = $filter['role_id'] ?? '';
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    .payslip-card {
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 15px;
        transition: all 0.3s;
        background: white;
    }

    .payslip-card:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        border-color: #17a2b8;
        transform: translateY(-2px);
    }

    .status-badge {
        padding: 4px 12px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 600;
    }

    .status-approved {
        background: #d4edda;
        color: #155724;
    }

    .status-paid {
        background: #d1ecf1;
        color: #0c5460;
    }
</style>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php?r=site/index">Home</a>
                </li>
                <li>
                    <a href="index.php?r=humanresource/index">Human Resource</a>
                </li>
                <li>
                    <a href="index.php?r=humanresource/payroll">Payroll</a>
                </li>
                <li class="active">Payslips</li>
            </ul>
        </div>

        <div class="page-content">
            <div class="page-header">
                <h1>
                    <i class="ace-icon fa fa-file-pdf-o"></i>
                    Payslips
                    <?php if (!empty($filter)): ?>
                        <small>
                            <i class="ace-icon fa fa-angle-double-right"></i>
                            <?= $months[$selected_month] ?? '' ?> <?= $selected_year ?>
                        </small>
                    <?php endif; ?>
                </h1>
            </div>

            <div class="row">
                <div class="col-xs-12">
                    <!-- Filter Form -->
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat">
                            <h4 class="widget-title">
                                <i class="ace-icon fa fa-filter"></i>
                                Filter Payslips
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main">
                                <form method="POST" action="index.php?r=humanresource/payslips">
                                    <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>">
                                    <input type="hidden" name="incoming" value="true">

                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>User Role</label>
                                                <select class="form-control" name="role_id" required>
                                                    <option value="">Select Role</option>
                                                    <?php foreach ($roles as $role): ?>
                                                        <option value="<?= $role['id'] ?>"
                                                            <?= ($role['id'] == $selected_role) ? 'selected' : '' ?>>
                                                            <?= htmlspecialchars($role['name']) ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Year</label>
                                                <select class="form-control" name="year" required>
                                                    <option value="">Select Year</option>
                                                    <?php
                                                    $currentYear = date('Y');
                                                    for ($year = $currentYear - 5; $year <= $currentYear + 5; $year++): ?>
                                                        <option value="<?= $year ?>"
                                                            <?= ($year == $selected_year) ? 'selected' : '' ?>>
                                                            <?= $year ?>
                                                        </option>
                                                    <?php endfor; ?>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Month</label>
                                                <select class="form-control" name="month" required>
                                                    <option value="">Select Month</option>
                                                    <?php foreach ($months as $key => $month): ?>
                                                        <option value="<?= $key ?>"
                                                            <?= ($key == $selected_month) ? 'selected' : '' ?>>
                                                            <?= $month ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>&nbsp;</label>
                                                <button type="submit" class="btn btn-info btn-block">
                                                    <i class="ace-icon fa fa-search"></i>
                                                    Search Payslips
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Payslips List -->
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h4 class="widget-title">
                                <i class="ace-icon fa fa-list"></i>
                                Available Payslips
                                <?php if (!empty($payslips)): ?>
                                    <span class="badge badge-info"><?= count($payslips) ?> Found</span>
                                <?php endif; ?>
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-12">
                                <?php if (empty($payslips)): ?>
                                    <div class="alert alert-info text-center" style="padding: 40px;">
                                        <i class="ace-icon fa fa-search fa-3x"
                                            style="color: #ccc; margin-bottom: 15px;"></i>
                                        <h4 style="color: #999;">No Payslips Found</h4>
                                        <p>
                                            <?php if (empty($filter)): ?>
                                                Select filters above and search to view available payslips.
                                            <?php else: ?>
                                                No approved or paid payrolls found for the selected filters.
                                            <?php endif; ?>
                                        </p>
                                    </div>
                                <?php else: ?>
                                    <div class="row">
                                        <?php foreach ($payslips as $index => $payslip): ?>
                                            <div class="col-md-6">
                                                <div class="payslip-card">
                                                    <div class="row">
                                                        <div class="col-sm-8">
                                                            <h5 style="margin-top: 0; margin-bottom: 10px; font-weight: 600;">
                                                                <i class="fa fa-user text-primary"></i>
                                                                <?= htmlspecialchars($payslip['staff_name']) ?>
                                                            </h5>
                                                            <p style="margin-bottom: 5px; font-size: 12px; color: #666;">
                                                                <i class="fa fa-briefcase"></i>
                                                                <?= htmlspecialchars($payslip['designation_name'] ?? 'N/A') ?>
                                                                <span class="text-muted">|</span>
                                                                <?= htmlspecialchars($payslip['department_name'] ?? 'N/A') ?>
                                                            </p>
                                                            <p style="margin-bottom: 5px; font-size: 12px; color: #666;">
                                                                <i class="fa fa-calendar"></i>
                                                                <?= $months[$payslip['month']] ?? '' ?> <?= $payslip['year'] ?>
                                                            </p>
                                                            <div style="margin-top: 10px;">
                                                                <span
                                                                    class="status-badge status-<?= strtolower($payslip['status']) ?>">
                                                                    <?php if ($payslip['status'] === 'Paid'): ?>
                                                                        <i class="fa fa-check-circle"></i>
                                                                    <?php else: ?>
                                                                        <i class="fa fa-check"></i>
                                                                    <?php endif; ?>
                                                                    <?= htmlspecialchars($payslip['status']) ?>
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-4 text-right">
                                                            <div style="margin-bottom: 10px;">
                                                                <div style="font-size: 11px; color: #999;">Net Salary</div>
                                                                <div style="font-size: 18px; font-weight: 700; color: #28a745;">
                                                                    PKR <?= number_format($payslip['net_salary'], 2) ?>
                                                                </div>
                                                            </div>
                                                            <a href="index.php?r=humanresource/payslippdf&id=<?= $payslip['payroll_id'] ?>"
                                                                target="_blank" class="btn btn-sm btn-info btn-block"
                                                                title="Download Payslip">
                                                                <i class="fa fa-file-pdf-o"></i> Download PDF
                                                            </a>
                                                            <a href="index.php?r=humanresource/payrolldetails&id=<?= $payslip['payroll_id'] ?>"
                                                                class="btn btn-sm btn-white btn-block" style="margin-top: 5px;"
                                                                title="View Details">
                                                                <i class="fa fa-eye"></i> View Details
                                                            </a>
                                                        </div>
                                                    </div>

                                                    <!-- Quick Summary -->
                                                    <div
                                                        style="margin-top: 10px; padding-top: 10px; border-top: 1px solid #eee;">
                                                        <div class="row" style="font-size: 11px;">
                                                            <div class="col-xs-4 text-center">
                                                                <div class="text-muted">Basic</div>
                                                                <div style="font-weight: 600;">
                                                                    <?= number_format($payslip['basic_salary'] ?? 0) ?>
                                                                </div>
                                                            </div>
                                                            <div class="col-xs-4 text-center"
                                                                style="border-left: 1px solid #eee;">
                                                                <div class="text-success">Allowances</div>
                                                                <div style="font-weight: 600; color: #28a745;">
                                                                    +<?= number_format($payslip['total_allowance'] ?? 0) ?>
                                                                </div>
                                                            </div>
                                                            <div class="col-xs-4 text-center"
                                                                style="border-left: 1px solid #eee;">
                                                                <div class="text-danger">Deductions</div>
                                                                <div style="font-weight: 600; color: #dc3545;">
                                                                    -<?= number_format($payslip['total_deduction'] ?? 0) ?>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>

                                    <!-- Summary Statistics -->
                                    <div class="alert alert-success" style="margin-top: 20px;">
                                        <div class="row">
                                            <div class="col-md-4 text-center">
                                                <h4 style="margin: 0; color: #155724;">
                                                    <i class="fa fa-users"></i> <?= count($payslips) ?>
                                                </h4>
                                                <small>Total Payslips</small>
                                            </div>
                                            <div class="col-md-4 text-center" style="border-left: 1px solid #c3e6cb;">
                                                <h4 style="margin: 0; color: #155724;">
                                                    <i class="fa fa-check-circle"></i>
                                                    <?= count(array_filter($payslips, fn($p) => $p['status'] === 'Approved')) ?>
                                                </h4>
                                                <small>Approved</small>
                                            </div>
                                            <div class="col-md-4 text-center" style="border-left: 1px solid #c3e6cb;">
                                                <h4 style="margin: 0; color: #155724;">
                                                    <i class="fa fa-money"></i>
                                                    <?= count(array_filter($payslips, fn($p) => $p['status'] === 'Paid')) ?>
                                                </h4>
                                                <small>Paid</small>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <!-- Back Button -->
                                <div class="text-center" style="margin-top: 20px;">
                                    <a href="index.php?r=humanresource/payroll" class="btn btn-default">
                                        <i class="ace-icon fa fa-arrow-left"></i>
                                        Back to Payroll Dashboard
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Download all payslips as ZIP (future enhancement)
    function downloadAllPayslips() {
        Swal.fire({
            icon: 'info',
            title: 'Coming Soon',
            text: 'Bulk download feature will be available in the next update.'
        });
    }
</script>