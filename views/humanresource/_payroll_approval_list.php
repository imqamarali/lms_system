<?php
// Define months array if not already defined
if (!isset($months)) {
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
}

$status_colors = [
    'Pending Approval' => 'label-info',
    'Approved' => 'label-success',
    'Rejected' => 'label-danger',
    'Draft' => 'label-warning',
    'Paid' => 'label-primary'
];

// Function to check if user can approve this payroll
function canApprovePayroll($payroll, $has_all_departments, $allowed_department_ids)
{
    // If user has all departments permission, they can approve any payroll
    if ($has_all_departments) {
        return true;
    }

    // Check if payroll's department is in allowed departments
    $payroll_dept_id = $payroll['department_id'] ?? null;
    if ($payroll_dept_id && in_array($payroll_dept_id, $allowed_department_ids)) {
        return true;
    }

    return false;
}
?>

<div id="payrollListContainer">
    <?php if (empty($payrolls)): ?>
    <div class="text-center" style="padding: 40px;">
        <i class="ace-icon fa fa-inbox fa-3x" style="color: #ccc; margin-bottom: 15px;"></i>
        <h4 style="color: #999;">No Payrolls Found</h4>
        <p>No payrolls match your search criteria or you don't have any pending approvals.</p>
    </div>
    <?php else: ?>
    <table class="table table-striped table-bordered table-hover" id="payrollApprovalTable">
        <thead>
            <tr>
                <th class="center" style="width: 30px;">
                    <input type="checkbox" id="selectAllPayrolls" title="Select All">
                </th>
                <th class="center">#</th>
                <th>Staff Name</th>
                <th>Role</th>
                <th>Department</th>
                <th>Designation</th>
                <th class="center">Month/Year</th>
                <th class="center">Basic Salary</th>
                <th class="center">Allowances</th>
                <th class="center">Deductions</th>
                <th class="center">Gross Salary</th>
                <th class="center">Net Salary</th>
                <th class="center">Status</th>
                <th class="center">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
                $index = 1;
                foreach ($payrolls as $payroll):
                    $status_class = $status_colors[$payroll['status']] ?? 'label-default';

                    // Calculate total allowances and deductions
                    $total_allowances = 0;
                    $allowances_list = [];
                    if (!empty($payroll['allowances'])) {
                        foreach ($payroll['allowances'] as $allowance) {
                            $total_allowances += floatval($allowance['amount'] ?? 0);
                            $allowances_list[] = htmlspecialchars($allowance['type']) . ': PKR ' . number_format($allowance['amount'] ?? 0, 2);
                        }
                    }

                    $total_deductions = 0;
                    $deductions_list = [];
                    if (!empty($payroll['deductions'])) {
                        foreach ($payroll['deductions'] as $deduction) {
                            $total_deductions += floatval($deduction['amount'] ?? 0);
                            $deductions_list[] = htmlspecialchars($deduction['type']) . ': PKR ' . number_format($deduction['amount'] ?? 0, 2);
                        }
                    }

                    // Check if row can be selected (only Pending Approval status)
                    $can_select = ($payroll['status'] == 'Pending Approval');
                    $row_class = $can_select ? 'payroll-row-selectable' : '';
                    $row_data = $can_select ? 'data-payroll-id="' . $payroll['payroll_id'] . '"' : '';
                ?>
            <tr class="payroll-row <?= $row_class ?>" <?= $row_data ?>
                style="<?= $can_select ? 'cursor: pointer;' : '' ?>"
                onclick="<?= $can_select ? 'togglePayrollSelection(this, ' . $payroll['payroll_id'] . ')' : '' ?>">
                <td class="center" onclick="event.stopPropagation();">
                    <?php if ($can_select): ?>
                    <input type="checkbox" class="payroll-checkbox" value="<?= $payroll['payroll_id'] ?>"
                        onclick="event.stopPropagation(); togglePayrollSelection(this, <?= $payroll['payroll_id'] ?>)">
                    <?php else: ?>
                    <span class="text-muted">-</span>
                    <?php endif; ?>
                </td>
                <td class="center"><?= $index++ ?></td>
                <td>
                    <strong><?= htmlspecialchars($payroll['staff_name']) ?></strong>
                    <br>
                    <small class="text-muted"><?= htmlspecialchars($payroll['email'] ?? '') ?></small>
                </td>
                <td><?= htmlspecialchars($payroll['role_name'] ?? 'N/A') ?></td>
                <td><?= htmlspecialchars($payroll['department_name'] ?? 'N/A') ?></td>
                <td><?= htmlspecialchars($payroll['designation_name'] ?? 'N/A') ?></td>
                <td class="center">
                    <strong><?= $months[$payroll['month']] ?? $payroll['month'] ?></strong>
                    <br>
                    <small><?= $payroll['year'] ?></small>
                </td>
                <td class="center">
                    <strong>PKR <?= number_format($payroll['basic_salary'] ?? 0, 2) ?></strong>
                </td>
                <td class="center">
                    <strong style="color: #28a745;">PKR <?= number_format($total_allowances, 2) ?></strong>
                    <?php if (!empty($allowances_list)): ?>
                    <br>
                    <small class="text-muted" style="font-size: 10px;">
                        <?= implode('<br>', array_slice($allowances_list, 0, 2)) ?>
                        <?php if (count($allowances_list) > 2): ?>
                        <br><em>+<?= count($allowances_list) - 2 ?> more</em>
                        <?php endif; ?>
                    </small>
                    <?php else: ?>
                    <br><small class="text-muted">No allowances</small>
                    <?php endif; ?>
                </td>
                <td class="center">
                    <strong style="color: #dc3545;">PKR <?= number_format($total_deductions, 2) ?></strong>
                    <?php if (!empty($deductions_list)): ?>
                    <br>
                    <small class="text-muted" style="font-size: 10px;">
                        <?= implode('<br>', array_slice($deductions_list, 0, 2)) ?>
                        <?php if (count($deductions_list) > 2): ?>
                        <br><em>+<?= count($deductions_list) - 2 ?> more</em>
                        <?php endif; ?>
                    </small>
                    <?php else: ?>
                    <br><small class="text-muted">No deductions</small>
                    <?php endif; ?>
                </td>
                <td class="center">
                    <strong>PKR <?= number_format($payroll['gross_salary'] ?? 0, 2) ?></strong>
                </td>
                <td class="center">
                    <strong style="color: #2c7c2e;">PKR <?= number_format($payroll['net_salary'] ?? 0, 2) ?></strong>
                </td>
                <td class="center">
                    <span class="label <?= $status_class ?>">
                        <?= htmlspecialchars($payroll['status']) ?>
                    </span>
                </td>
                <td class="center" onclick="event.stopPropagation();">
                    <div class="btn-group">
                        <a href="index.php?r=humanresource/payrolldetails&id=<?= $payroll['payroll_id'] ?>"
                            class="btn btn-xs btn-info" title="View Details" onclick="event.stopPropagation();">
                            <i class="ace-icon fa fa-eye"></i>
                        </a>
                        <?php
                                // Check if user can approve this payroll
                                $has_all_depts = isset($has_all_departments) ? $has_all_departments : false;
                                $allowed_dept_ids = isset($allowed_department_ids) ? $allowed_department_ids : [];
                                $can_approve = canApprovePayroll($payroll, $has_all_depts, $allowed_dept_ids);

                                if ($payroll['status'] == 'Pending Approval' && isset($can['can_edit']) && $can['can_edit'] == '1' && $can_approve):
                                ?>
                        <button type="button"
                            onclick="event.stopPropagation(); approvePayroll(<?= $payroll['payroll_id'] ?>, 'Approved')"
                            class="btn btn-xs btn-success" title="Approve">
                            <i class="ace-icon fa fa-check"></i> Approve
                        </button>
                        <button type="button"
                            onclick="event.stopPropagation(); approvePayroll(<?= $payroll['payroll_id'] ?>, 'Rejected')"
                            class="btn btn-xs btn-danger" title="Reject">
                            <i class="ace-icon fa fa-times"></i> Reject
                        </button>
                        <?php elseif ($payroll['status'] == 'Pending Approval' && !$can_approve): ?>
                        <span class="label label-warning"
                            title="You don't have permission to approve payrolls for this department">
                            <i class="ace-icon fa fa-lock"></i> No Permission
                        </span>
                        <?php elseif ($payroll['status'] == 'Approved'): ?>
                        <span class="label label-success">
                            <i class="ace-icon fa fa-check-circle"></i> Approved
                        </span>
                        <?php elseif ($payroll['status'] == 'Rejected'): ?>
                        <span class="label label-danger">
                            <i class="ace-icon fa fa-times-circle"></i> Rejected
                        </span>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>