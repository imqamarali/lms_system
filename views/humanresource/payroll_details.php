<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Human Resource</a>
                </li>
                <li><a href="index.php?r=humanresource/payroll">Payroll</a></li>
                <li class="active">Payroll Details</li>
            </ul>
        </div>

        <?php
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

        $status_colors = [
            'Draft' => 'label-warning',
            'Pending Approval' => 'label-info',
            'Approved' => 'label-success',
            'Paid' => 'label-primary',
            'Rejected' => 'label-danger',
            'Generated' => 'label-success'
        ];

        $month_name = $months[$payroll['month']] ?? '';
        $status_class = $status_colors[$payroll['status']] ?? 'label-default';
        ?>

        <div class="page-content">
            <div class="row">
                <div class="col-xs-12">
                    <!-- Staff Information Card -->
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat">
                            <h4 class="widget-title">
                                <i class="ace-icon fa fa-user"></i>
                                Staff Information
                            </h4>
                            <div class="widget-toolbar">
                                <span class="label <?= $status_class ?> label-lg">
                                    <?= htmlspecialchars($payroll['status']) ?>
                                </span>
                            </div>
                        </div>

                        <div class="widget-body">
                            <div class="widget-main">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <table class="table table-bordered">
                                            <tr>
                                                <th style="width: 40%; background: #f5f5f5;">Staff Name</th>
                                                <td>
                                                    <strong>
                                                        <a
                                                            href="index.php?r=humanresource/staff_profile&id=<?= $payroll['staff_id'] ?>">
                                                            <?= htmlspecialchars($payroll['staff_name']) ?>
                                                        </a>
                                                    </strong>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th style="background: #f5f5f5;">Email</th>
                                                <td><?= htmlspecialchars($payroll['email'] ?? 'N/A') ?></td>
                                            </tr>
                                            <tr>
                                                <th style="background: #f5f5f5;">Phone</th>
                                                <td><?= htmlspecialchars($payroll['phone'] ?? 'N/A') ?></td>
                                            </tr>
                                            <tr>
                                                <th style="background: #f5f5f5;">Role</th>
                                                <td><?= htmlspecialchars($payroll['role_name'] ?? 'N/A') ?></td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="col-sm-6">
                                        <table class="table table-bordered">
                                            <tr>
                                                <th style="width: 40%; background: #f5f5f5;">Department</th>
                                                <td><?= htmlspecialchars($payroll['department_name'] ?? 'N/A') ?></td>
                                            </tr>
                                            <tr>
                                                <th style="background: #f5f5f5;">Designation</th>
                                                <td><?= htmlspecialchars($payroll['designation_name'] ?? 'N/A') ?></td>
                                            </tr>
                                            <tr>
                                                <th style="background: #f5f5f5;">Contract Type</th>
                                                <td><?= htmlspecialchars($payroll['contract_type_name'] ?? 'N/A') ?>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th style="background: #f5f5f5;">Payroll Period</th>
                                                <td><strong><?= $month_name ?> <?= $payroll['year'] ?></strong></td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Payroll Breakdown -->
                    <div class="row">
                        <div class="col-sm-4">
                            <div class="widget-box">
                                <div class="widget-header widget-header-flat">
                                    <h4 class="widget-title">
                                        <i class="ace-icon fa fa-money green"></i>
                                        Earnings
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <table class="table table-striped">
                                            <tr>
                                                <th>Basic Salary</th>
                                                <td class="text-right"><strong>PKR
                                                        <?= number_format($payroll['basic_salary'] ?? 0, 2) ?></strong>
                                                </td>
                                            </tr>
                                            <?php if (!empty($allowances)): ?>
                                                <?php foreach ($allowances as $allowance): ?>
                                                    <tr>
                                                        <td><?= htmlspecialchars($allowance['type']) ?></td>
                                                        <td class="text-right">PKR <?= number_format($allowance['amount'], 2) ?>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                            <tr class="success">
                                                <th>Total Earnings</th>
                                                <th class="text-right">
                                                    PKR
                                                    <?= number_format(($payroll['basic_salary'] ?? 0) + ($payroll['total_allowance'] ?? 0), 2) ?>
                                                </th>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-4">
                            <div class="widget-box">
                                <div class="widget-header widget-header-flat">
                                    <h4 class="widget-title">
                                        <i class="ace-icon fa fa-minus-circle red"></i>
                                        Deductions
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <table class="table table-striped">
                                            <?php if (!empty($deductions)): ?>
                                                <?php foreach ($deductions as $deduction): ?>
                                                    <tr>
                                                        <td><?= htmlspecialchars($deduction['type']) ?></td>
                                                        <td class="text-right text-danger">PKR
                                                            <?= number_format($deduction['amount'], 2) ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="2" class="text-center text-muted">No deductions</td>
                                                </tr>
                                            <?php endif; ?>
                                            <?php if (($payroll['tax'] ?? 0) > 0): ?>
                                                <tr>
                                                    <td>Tax (<?= $payroll['tax'] ?>%)</td>
                                                    <td class="text-right text-danger">
                                                        PKR
                                                        <?= number_format($payroll['gross_salary'] * ($payroll['tax'] / 100), 2) ?>
                                                    </td>
                                                </tr>
                                            <?php endif; ?>
                                            <tr class="danger">
                                                <th>Total Deductions</th>
                                                <th class="text-right">
                                                    PKR <?= number_format($payroll['total_deduction'] ?? 0, 2) ?>
                                                </th>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-4">
                            <div class="widget-box">
                                <div class="widget-header widget-header-flat">
                                    <h4 class="widget-title">
                                        <i class="ace-icon fa fa-calculator blue"></i>
                                        Summary
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <table class="table table-striped">
                                            <tr>
                                                <th>Gross Salary</th>
                                                <td class="text-right"><strong>PKR
                                                        <?= number_format($payroll['gross_salary'] ?? 0, 2) ?></strong>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Total Deductions</td>
                                                <td class="text-right text-danger">- PKR
                                                    <?= number_format($payroll['total_deduction'] ?? 0, 2) ?></td>
                                            </tr>
                                            <tr>
                                                <td>Tax Amount</td>
                                                <td class="text-right text-danger">
                                                    - PKR
                                                    <?= number_format($payroll['gross_salary'] * (($payroll['tax'] ?? 0) / 100), 2) ?>
                                                </td>
                                            </tr>
                                            <tr class="info" style="font-size: 16px;">
                                                <th>Net Payable</th>
                                                <th class="text-right" style="color: #2c7c2e;">
                                                    PKR <?= number_format($payroll['net_salary'] ?? 0, 2) ?>
                                                </th>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Payroll History -->
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat">
                            <h4 class="widget-title">
                                <i class="ace-icon fa fa-history"></i>
                                Payroll History (Last 12 Months)
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main no-padding">
                                <table class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Period</th>
                                            <th>Basic Salary</th>
                                            <th>Gross Salary</th>
                                            <th>Net Salary</th>
                                            <th>Status</th>
                                            <th>Created At</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($history)): ?>
                                            <?php foreach ($history as $record): ?>
                                                <tr>
                                                    <td><strong><?= $months[$record['month']] ?> <?= $record['year'] ?></strong>
                                                    </td>
                                                    <td>PKR <?= number_format($record['basic_salary'] ?? 0, 2) ?></td>
                                                    <td>PKR <?= number_format($record['gross_salary'] ?? 0, 2) ?></td>
                                                    <td><strong style="color: #2c7c2e;">PKR
                                                            <?= number_format($record['net_salary'] ?? 0, 2) ?></strong></td>
                                                    <td>
                                                        <span
                                                            class="label <?= $status_colors[$record['status']] ?? 'label-default' ?>">
                                                            <?= htmlspecialchars($record['status']) ?>
                                                        </span>
                                                    </td>
                                                    <td><?= date('d M Y', strtotime($record['created_at'])) ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="6" class="text-center text-muted">No history available</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="form-actions center">
                        <a href="index.php?r=humanresource/payroll" class="btn btn-default">
                            <i class="ace-icon fa fa-arrow-left"></i>
                            Back to Payroll
                        </a>

                        <?php if (in_array($payroll['status'], ['Approved', 'Paid'])): ?>
                            <a href="index.php?r=humanresource/payslippdf&id=<?= $payroll['payroll_id'] ?>"
                                class="btn btn-danger" target="_blank">
                                <i class="ace-icon fa fa-file-pdf-o"></i>
                                Download Payslip
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>