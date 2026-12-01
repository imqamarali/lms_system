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
$month_name = $months[$filter['attendance_month']] ?? '';
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<style>
.attendance-badge {
    display: inline-block;
    padding: 1px 4px;
    border-radius: 2px;
    font-size: 9px;
    font-weight: 600;
    margin: 1px;
}

.badge-present {
    background: #d4edda;
    color: #155724;
}

.badge-absent {
    background: #f8d7da;
    color: #721c24;
}

.badge-late {
    background: #fff3cd;
    color: #856404;
}

.badge-half {
    background: #cce5ff;
    color: #004085;
}

/* Reduce padding for table cells */
#payroll-table td {
    padding: 4px 6px !important;
}

#payroll-table th {
    padding: 6px 8px !important;
}
</style>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php?r=humanresource/index">Human Resource</a>
                </li>
                <li>
                    <a href="index.php?r=humanresource/payroll">Payroll</a>
                </li>
                <li class="active">Generate Payroll</li>
            </ul>

            <div class="nav-search" id="nav-search">
                <span class="input-icon">
                    <button type="button" class="btn btn-sm btn-white btn-success" onclick="showPayrollConfigModal()">
                        <i class="fa fa-cog"></i> Payroll Settings
                    </button>
                </span>
            </div>
        </div>

        <div class="page-content">
            <!-- Header Info -->
            <div class="widget-box">
                <div class="widget-header widget-header-blue widget-header-flat">
                    <h4 class="widget-title lighter">
                        <i class="ace-icon fa fa-calculator"></i>
                        Bulk Payroll Generation - <?= $month_name ?> <?= $filter['attendance_year'] ?>
                    </h4>
                    <div class="widget-toolbar">
                        <?php if (!empty($has_any_payrolls)): ?>
                        <button type="button" class="btn btn-sm btn-white btn-success" id="sendForApprovalBtn"
                            onclick="sendDepartmentPayrollForApproval()" style="margin-right: 5px;"
                            title="Send All Department Payrolls for Approval">
                            <i class="ace-icon fa fa-paper-plane"></i> Send for Approval
                        </button>
                        <?php endif; ?>
                        <?php if (!empty($is_department_locked)): ?>
                        <button type="button" class="btn btn-sm btn-white btn-danger" id="unlockDepartmentBtn"
                            onclick="unlockDepartmentPayroll()" style="margin-right: 5px;"
                            title="Unlock Department Payroll for Editing">
                            <i class="ace-icon fa fa-unlock"></i> Unlock Department
                        </button>
                        <?php endif; ?>
                        <a href="index.php?r=humanresource/payroll" class="btn btn-sm btn-white btn-info">
                            <i class="ace-icon fa fa-arrow-left"></i>
                            Back to Payroll
                        </a>
                    </div>
                </div>

                <div class="widget-body">
                    <div class="widget-main">
                        <?php if (empty($staff_list)): ?>
                        <div class="alert alert-warning">
                            <i class="ace-icon fa fa-exclamation-triangle"></i>
                            No staff members found for payroll generation. All staff may already have payroll generated
                            for this period.
                        </div>
                        <div class="text-center" style="margin-top: 20px;">
                            <a href="index.php?r=humanresource/payroll" class="btn btn-primary">
                                <i class="fa fa-arrow-left"></i> Back to Payroll Dashboard
                            </a>
                        </div>
                        <?php else: ?>

                        <!-- Configuration Info Alert -->
                        <div class="alert alert-info" style="margin-bottom: 15px;">
                            <strong><i class="fa fa-info-circle"></i> Active Settings:</strong>
                            <?php if ($config['include_attendance']): ?>
                            <span class="label label-success">Attendance Enabled</span>
                            <?php endif; ?>
                            <?php if ($config['include_allowances']): ?>
                            <span class="label label-info">Allowances Enabled</span>
                            <?php endif; ?>
                            <?php if ($config['include_deductions']): ?>
                            <span class="label label-warning">Deductions Enabled</span>
                            <?php endif; ?>
                            <?php if ($config['include_tax']): ?>
                            <span class="label label-danger">Tax Calculation Enabled</span>
                            <?php endif; ?>
                            |
                            <span class="text-muted">Per Day Divisor: <?= $config['per_day_salary_divisor'] ?></span>
                        </div>

                        <form id="payroll-generation-form" method="POST"
                            action="index.php?r=humanresource/savepayrollbulk">
                            <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>">
                            <input type="hidden" name="month" value="<?= $filter['attendance_month'] ?>">
                            <input type="hidden" name="year" value="<?= $filter['attendance_year'] ?>">

                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover" id="payroll-table"
                                    style="font-size: 12px;">
                                    <thead style="background: #f5f5f5;">
                                        <tr>
                                            <th width="2%" rowspan="2" style="vertical-align: middle; font-size: 11px;">
                                                #</th>
                                            <th width="12%" rowspan="2"
                                                style="vertical-align: middle; font-size: 11px;">Staff Name</th>
                                            <th width="8%" rowspan="2" style="vertical-align: middle; font-size: 11px;">
                                                Designation</th>
                                            <?php if ($config['include_attendance']): ?>
                                            <th width="6%" rowspan="2" style="vertical-align: middle; font-size: 11px;">
                                                Attendance</th>
                                            <?php endif; ?>
                                            <th width="8%" rowspan="2" style="vertical-align: middle; font-size: 11px;">
                                                Basic Salary</th>

                                            <?php if ($config['include_allowances']): ?>
                                            <th colspan="3"
                                                style="background: #d4edda; border: 2px solid #28a745; text-align: center; font-size: 12px;">
                                                <i class="fa fa-plus-circle text-success"></i> Allowances
                                            </th>
                                            <?php endif; ?>

                                            <?php if ($config['include_deductions']): ?>
                                            <?php
                                                    $deduction_count = count($deduction_types) + ($config['include_attendance'] ? 1 : 0);
                                                    ?>
                                            <th colspan="<?= $deduction_count ?>"
                                                style="background: #f8d7da; border: 2px solid #dc3545; text-align: center; font-size: 12px;">
                                                <i class="fa fa-minus-circle text-danger"></i> Deductions
                                            </th>
                                            <?php endif; ?>

                                            <th width="8%" rowspan="2"
                                                style="vertical-align: middle; background: #e8f5e9; font-size: 11px;">
                                                Gross Salary</th>
                                            <th width="8%" rowspan="2"
                                                style="vertical-align: middle; background: #fff3e0; font-size: 11px;">
                                                Net Salary</th>
                                        </tr>
                                        <tr>
                                            <?php if ($config['include_allowances']): ?>
                                            <th style="background: #e8f5e9; font-size: 10px; padding: 4px;">
                                                HRA<br><small style="font-size: 9px;">(5,000)</small></th>
                                            <th style="background: #e8f5e9; font-size: 10px; padding: 4px;">
                                                Medical<br><small style="font-size: 9px;">(2,000)</small></th>
                                            <th style="background: #e8f5e9; font-size: 10px; padding: 4px;">
                                                Transport<br><small style="font-size: 9px;">(1,500)</small></th>
                                            <?php endif; ?>

                                            <?php if ($config['include_deductions']): ?>
                                            <?php if ($config['include_attendance']): ?>
                                            <th style="background: #fef5f5; font-size: 10px; padding: 4px;">
                                                Attendance<br><small style="font-size: 9px;">(Auto)</small></th>
                                            <?php endif; ?>
                                            <?php foreach ($deduction_types as $deduction): ?>
                                            <th style="background: #fef5f5; font-size: 10px; padding: 4px;">
                                                <?= htmlspecialchars($deduction['type_name']) ?><br>
                                                <small
                                                    style="font-size: 9px;">(<?= number_format($deduction['default_amount']) ?>)</small>
                                            </th>
                                            <?php endforeach; ?>
                                            <?php endif; ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($staff_list as $index => $staff):
                                                $attendance = $staff['attendance'] ?? null;
                                                $per_day_amount = ($staff['basic_salary'] ?? 0) / $config['per_day_salary_divisor'];

                                                // Check if payroll exists for this staff
                                                $has_existing_payroll = !empty($staff['existing_payroll']);
                                                $existing_payroll = $staff['existing_payroll'] ?? null;

                                                // Extract saved allowances
                                                $saved_hra = 0;
                                                $saved_medical = 0;
                                                $saved_transport = 0;
                                                if ($has_existing_payroll && !empty($existing_payroll['allowances'])) {
                                                    foreach ($existing_payroll['allowances'] as $allowance) {
                                                        $type = strtolower($allowance['type']);
                                                        if (strpos($type, 'house rent') !== false || strpos($type, 'hra') !== false) {
                                                            $saved_hra = $allowance['amount'];
                                                        } elseif (strpos($type, 'medical') !== false) {
                                                            $saved_medical = $allowance['amount'];
                                                        } elseif (strpos($type, 'transport') !== false) {
                                                            $saved_transport = $allowance['amount'];
                                                        }
                                                    }
                                                }

                                                // Extract saved deductions by type
                                                $saved_deductions = [];
                                                if ($has_existing_payroll && !empty($existing_payroll['deductions'])) {
                                                    foreach ($existing_payroll['deductions'] as $deduction) {
                                                        $deduction_slug = strtolower(str_replace(' ', '_', $deduction['type']));
                                                        $saved_deductions[$deduction_slug] = $deduction['amount'];
                                                    }
                                                }

                                                // Calculate attendance deductions
                                                $attendance_deduction = 0;
                                                if ($config['include_attendance'] && $attendance) {
                                                    if ($config['deduct_for_absent']) {
                                                        $attendance_deduction += ($attendance['absent'] ?? 0) * $per_day_amount;
                                                    }
                                                    if ($config['deduct_for_half_day']) {
                                                        $half_day_deduction = ($attendance['half_day'] ?? 0) * $per_day_amount * ($config['half_day_deduction_percentage'] / 100);
                                                        $attendance_deduction += $half_day_deduction;
                                                    }
                                                }

                                                // Use saved values if payroll exists, otherwise use defaults
                                                $gross_salary = $has_existing_payroll ? ($existing_payroll['gross_salary'] ?? $staff['basic_salary']) : $staff['basic_salary'];
                                                $net_salary = $has_existing_payroll ? ($existing_payroll['net_salary'] ?? ($staff['basic_salary'] - $attendance_deduction)) : ($staff['basic_salary'] - $attendance_deduction);

                                                // Determine if fields should be readonly
                                                $readonly_attr = ($is_department_locked && !empty($is_department_locked)) ? 'readonly' : '';
                                                $readonly_style = ($is_department_locked && !empty($is_department_locked)) ? 'background-color: #f5f5f5; cursor: not-allowed;' : '';
                                            ?>
                                        <tr data-index="<?= $index ?>" style="font-size: 11px;">
                                            <td class="center" style="font-size: 11px;"><?= $index + 1 ?></td>
                                            <td style="font-size: 11px;">
                                                <strong
                                                    style="font-size: 12px;"><?= htmlspecialchars($staff['staff_name']) ?></strong>
                                                <br><small style="font-size: 10px;"
                                                    class="text-muted"><?= htmlspecialchars($staff['role_name']) ?></small>
                                                <input type="hidden" name="staff[<?= $index ?>][staff_id]"
                                                    value="<?= $staff['staff_id'] ?>">
                                            </td>
                                            <td style="font-size: 10px;">
                                                <small><?= htmlspecialchars($staff['designation_name'] ?? 'N/A') ?></small>
                                            </td>

                                            <?php if ($config['include_attendance']): ?>
                                            <td class="text-center">
                                                <?php if ($attendance && $attendance['total_days'] > 0): ?>
                                                <span class="attendance-badge badge-present" title="Present">
                                                    P: <?= $attendance['present'] ?? 0 ?>
                                                </span>
                                                <span class="attendance-badge badge-absent" title="Absent">
                                                    A: <?= $attendance['absent'] ?? 0 ?>
                                                </span>
                                                <?php if (($attendance['late'] ?? 0) > 0): ?>
                                                <span class="attendance-badge badge-late" title="Late">
                                                    L: <?= $attendance['late'] ?>
                                                </span>
                                                <?php endif; ?>
                                                <?php if (($attendance['half_day'] ?? 0) > 0): ?>
                                                <span class="attendance-badge badge-half" title="Half Day">
                                                    H: <?= $attendance['half_day'] ?>
                                                </span>
                                                <?php endif; ?>
                                                <input type="hidden" name="staff[<?= $index ?>][attendance_deduction]"
                                                    value="<?= number_format($attendance_deduction, 2) ?>"
                                                    class="attendance-deduction">
                                                <?php else: ?>
                                                <span class="text-muted">No Data</span>
                                                <?php endif; ?>
                                            </td>
                                            <?php endif; ?>

                                            <td>
                                                <input type="number" class="form-control input-sm basic-salary"
                                                    name="staff[<?= $index ?>][basic_salary]"
                                                    value="<?= $staff['basic_salary'] ?? 0 ?>" step="0.01"
                                                    data-row="<?= $index ?>" onchange="calculateRow(<?= $index ?>)"
                                                    readonly
                                                    style="background-color: #f5f5f5; font-weight: 500; font-size: 11px; padding: 4px 6px;">
                                            </td>

                                            <?php if ($config['include_allowances']): ?>
                                            <!-- HRA Column -->
                                            <td>
                                                <input type="number" class="form-control input-sm allowance-field"
                                                    name="staff[<?= $index ?>][allowance_hra]"
                                                    value="<?= $saved_hra > 0 ? $saved_hra : 5000 ?>" step="100" min="0"
                                                    data-row="<?= $index ?>" data-type="House Rent Allowance (HRA)"
                                                    onchange="calculateRow(<?= $index ?>)" <?= $readonly_attr ?>
                                                    style="background-color: #f0f9f4; font-weight: 500; font-size: 11px; padding: 4px 6px; <?= $readonly_style ?>">
                                            </td>

                                            <!-- Medical Column -->
                                            <td>
                                                <input type="number" class="form-control input-sm allowance-field"
                                                    name="staff[<?= $index ?>][allowance_medical]"
                                                    value="<?= $saved_medical > 0 ? $saved_medical : 2000 ?>" step="100"
                                                    min="0" data-row="<?= $index ?>" data-type="Medical Allowance"
                                                    onchange="calculateRow(<?= $index ?>)" <?= $readonly_attr ?>
                                                    style="background-color: #f0f9f4; font-weight: 500; font-size: 11px; padding: 4px 6px; <?= $readonly_style ?>">
                                            </td>

                                            <!-- Transport Column -->
                                            <td>
                                                <input type="number" class="form-control input-sm allowance-field"
                                                    name="staff[<?= $index ?>][allowance_transport]"
                                                    value="<?= $saved_transport > 0 ? $saved_transport : 1500 ?>"
                                                    step="100" min="0" data-row="<?= $index ?>"
                                                    data-type="Transport Allowance"
                                                    onchange="calculateRow(<?= $index ?>)" <?= $readonly_attr ?>
                                                    style="background-color: #f0f9f4; font-weight: 500; font-size: 11px; padding: 4px 6px; <?= $readonly_style ?>">
                                            </td>
                                            <?php endif; ?>

                                            <?php if ($config['include_deductions']): ?>
                                            <?php if ($config['include_attendance']): ?>
                                            <!-- Attendance Deduction Column -->
                                            <td>
                                                <input type="number"
                                                    class="form-control input-sm deduction-field attendance-deduction-field"
                                                    name="staff[<?= $index ?>][deduction_attendance]"
                                                    value="<?= number_format($attendance_deduction, 2) ?>" step="0.01"
                                                    readonly data-row="<?= $index ?>" data-type="Attendance Deduction"
                                                    style="background-color: #fff5f5; font-weight: 500; color: #dc3545; font-size: 11px; padding: 4px 6px;">
                                                <input type="hidden" class="attendance-deduction"
                                                    value="<?= number_format($attendance_deduction, 2) ?>">
                                            </td>
                                            <?php endif; ?>

                                            <?php foreach ($deduction_types as $deduction):
                                                            $deduction_slug = strtolower(str_replace(' ', '_', $deduction['type_name']));
                                                            $saved_deduction_value = isset($saved_deductions[$deduction_slug]) ? $saved_deductions[$deduction_slug] : $deduction['default_amount'];
                                                        ?>
                                            <td>
                                                <input type="number" class="form-control input-sm deduction-field"
                                                    name="staff[<?= $index ?>][deduction_<?= $deduction_slug ?>]"
                                                    value="<?= $saved_deduction_value ?>" step="100" min="0"
                                                    data-row="<?= $index ?>"
                                                    data-type="<?= htmlspecialchars($deduction['type_name']) ?>"
                                                    onchange="calculateRow(<?= $index ?>)" <?= $readonly_attr ?>
                                                    style="background-color: #fff5f5; font-weight: 500; color: #dc3545; font-size: 11px; padding: 4px 6px; <?= $readonly_style ?>">
                                            </td>
                                            <?php endforeach; ?>
                                            <?php endif; ?>

                                            <td>
                                                <input type="number" class="form-control input-sm gross-salary"
                                                    name="staff[<?= $index ?>][gross_salary]"
                                                    value="<?= number_format($gross_salary, 2) ?>" step="0.01" readonly
                                                    style="background-color: #e8f5e9; font-weight: 600; font-size: 11px; padding: 4px 6px;">
                                            </td>
                                            <td>
                                                <input type="number" class="form-control input-sm net-salary"
                                                    name="staff[<?= $index ?>][net_salary]"
                                                    value="<?= number_format($net_salary, 2) ?>" step="0.01" readonly
                                                    style="background-color: #fff3e0; font-weight: 600; color: #2c7c2e; font-size: 11px; padding: 4px 6px;">
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                    <tfoot style="background-color: #f5f5f5; font-weight: bold; font-size: 12px;">
                                        <tr>
                                            <td colspan="<?= $config['include_attendance'] ? 4 : 3 ?>"
                                                class="text-right" style="vertical-align: middle; font-size: 11px;">
                                                TOTALS:</td>
                                            <td id="total-basic" style="background: #f5f5f5; font-size: 11px;">0.00</td>

                                            <?php if ($config['include_allowances']): ?>
                                            <td colspan="3" id="total-allowances"
                                                style="background: #e8f5e9; color: #28a745; text-align: center; font-size: 12px; font-weight: 700;">
                                                0.00
                                            </td>
                                            <?php endif; ?>

                                            <?php if ($config['include_deductions']): ?>
                                            <td colspan="<?= count($deduction_types) + ($config['include_attendance'] ? 1 : 0) ?>"
                                                id="total-deductions"
                                                style="background: #fef5f5; color: #dc3545; text-align: center; font-size: 12px; font-weight: 700;">
                                                0.00
                                            </td>
                                            <?php endif; ?>

                                            <td id="total-gross"
                                                style="background: #e8f5e9; font-size: 12px; font-weight: 700;">0.00
                                            </td>
                                            <td id="total-net"
                                                style="background: #fff3e0; color: #2c7c2e; font-size: 13px; font-weight: 700;">
                                                0.00</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                            <div class="form-actions center" style="margin-top: 20px;">
                                <button type="submit" class="btn btn-success btn-lg">
                                    <i class="ace-icon fa fa-check"></i>
                                    Generate Payroll for All (<?= count($staff_list) ?> Staff)
                                </button>
                                <a href="index.php?r=humanresource/payroll" class="btn btn-default btn-lg">
                                    <i class="ace-icon fa fa-times"></i>
                                    Cancel
                                </a>
                            </div>
                        </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const payrollConfig = <?= json_encode($config) ?>;
const allowanceTypes = <?= json_encode($allowance_types ?? []) ?>;
const deductionTypes = <?= json_encode($deduction_types ?? []) ?>;
const staffAllowances = {}; // Store allowances per staff
const staffDeductions = {}; // Store deductions per staff

// Calculate salary for a specific row
function calculateRow(index) {
    const basicSalary = parseFloat($(`input[name="staff[${index}][basic_salary]"]`).val()) || 0;

    // Sum all allowance fields dynamically
    let totalAllowances = 0;
    $(`tr[data-index="${index}"] .allowance-field`).each(function() {
        totalAllowances += parseFloat($(this).val()) || 0;
    });

    // Sum all deduction fields dynamically
    let totalDeductions = 0;
    $(`tr[data-index="${index}"] .deduction-field`).each(function() {
        totalDeductions += parseFloat($(this).val()) || 0;
    });

    // Gross Salary = Basic Salary + Allowances
    const grossSalary = basicSalary + totalAllowances;

    // Net Salary = Gross Salary - Deductions
    const netSalary = grossSalary - totalDeductions;

    // Update the row
    $(`input[name="staff[${index}][gross_salary]"]`).val(grossSalary.toFixed(2));
    $(`input[name="staff[${index}][net_salary]"]`).val(netSalary.toFixed(2));

    // Recalculate totals
    calculateTotals();
}

// Calculate all totals
function calculateTotals() {
    let totalBasic = 0;
    let totalAllowances = 0;
    let totalDeductions = 0;
    let totalGross = 0;
    let totalNet = 0;

    // Sum basic salaries
    $('.basic-salary').each(function() {
        totalBasic += parseFloat($(this).val()) || 0;
    });

    // Sum all allowance fields
    $('.allowance-field').each(function() {
        totalAllowances += parseFloat($(this).val()) || 0;
    });

    // Sum all deduction fields
    $('.deduction-field').each(function() {
        totalDeductions += parseFloat($(this).val()) || 0;
    });

    // Sum gross and net salaries
    $('.gross-salary').each(function() {
        totalGross += parseFloat($(this).val()) || 0;
    });

    $('.net-salary').each(function() {
        totalNet += parseFloat($(this).val()) || 0;
    });

    // Update totals display
    $('#total-basic').text('PKR ' + totalBasic.toFixed(2));
    if (payrollConfig.include_allowances) $('#total-allowances').text('PKR ' + totalAllowances.toFixed(2));
    if (payrollConfig.include_deductions) $('#total-deductions').text('PKR ' + totalDeductions.toFixed(2));
    $('#total-gross').text('PKR ' + totalGross.toFixed(2));
    $('#total-net').text('PKR ' + totalNet.toFixed(2));
}

// Manage Allowances for a Staff Member
function manageAllowances(staffIndex) {
    const staffId = $(`input[name="staff[${staffIndex}][staff_id]"]`).val();

    // Initialize if not exists
    if (!staffAllowances[staffIndex]) {
        staffAllowances[staffIndex] = [];
    }

    let allowancesHTML = '';
    allowanceTypes.forEach((type, idx) => {
        const existing = staffAllowances[staffIndex].find(a => a.type === type.type_name);
        // Use existing amount if set, otherwise use default amount from type
        const amount = existing ? existing.amount : (type.default_amount || 0);
        const isActive = amount > 0;

        allowancesHTML += `
            <div class="form-group" style="margin-bottom: 15px; padding: 12px; border: 1px solid ${isActive ? '#28a745' : '#ddd'}; border-radius: 5px; background: ${isActive ? '#f0f9f4' : '#f9f9f9'};">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 5px;">
                    <label style="font-weight: bold; margin: 0; color: ${isActive ? '#28a745' : '#333'};">
                        ${type.type_name}
                        ${isActive ? '<span class="badge" style="background: #28a745; color: white; font-size: 10px; margin-left: 5px;">ACTIVE</span>' : ''}
                    </label>
                    ${amount > 0 ? `
                        <button type="button" class="btn btn-xs btn-danger" onclick="document.getElementById('allowance_${staffIndex}_${idx}').value=0; this.closest('.form-group').style.borderColor='#ddd'; this.closest('.form-group').style.background='#f9f9f9';" style="padding: 2px 8px;">
                            <i class="fa fa-times"></i> Remove
                        </button>
                    ` : ''}
                </div>
                <input type="number" id="allowance_${staffIndex}_${idx}" class="form-control" 
                       value="${amount}" step="100" min="0" placeholder="0 (Enter amount to add)"
                       onchange="this.closest('.form-group').style.borderColor=this.value>0?'#28a745':'#ddd'; this.closest('.form-group').style.background=this.value>0?'#f0f9f4':'#f9f9f9';">
                <small class="text-muted">${type.description || 'Default: PKR ' + (type.default_amount || 0)}</small>
            </div>
        `;
    });

    Swal.fire({
        title: '<strong>Manage Allowances</strong>',
        html: `
            <div style="text-align: left; max-height: 450px; overflow-y: auto; padding-right: 5px;">
                <div class="alert alert-info" style="font-size: 13px; padding: 10px; margin-bottom: 15px;">
                    <i class="fa fa-info-circle"></i> <strong>Tip:</strong> Default values are pre-filled. Modify amounts as needed, set to 0 or click Remove to exclude.
                </div>
                ${allowancesHTML}
            </div>
        `,
        width: '650px',
        showCancelButton: true,
        confirmButtonText: '<i class="fa fa-save"></i> Save Allowances',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#28a745',
        preConfirm: () => {
            const allowances = [];
            let total = 0;

            allowanceTypes.forEach((type, idx) => {
                const amount = parseFloat($(`#allowance_${staffIndex}_${idx}`).val()) || 0;
                if (amount > 0) {
                    allowances.push({
                        type: type.type_name,
                        amount: amount
                    });
                    total += amount;
                }
            });

            return {
                allowances,
                total
            };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            staffAllowances[staffIndex] = result.value.allowances;
            $(`input[name="staff[${staffIndex}][allowances]"]`).val(result.value.total.toFixed(2));

            // Update display
            let displayHTML = '';
            result.value.allowances.forEach(a => {
                displayHTML +=
                    `<span class="text-success"><i class="fa fa-check"></i> ${a.type}: PKR ${a.amount}</span><br>`;
            });
            $(`#allowances-display-${staffIndex}`).html(displayHTML || '<span class="text-muted">None</span>');

            calculateRow(staffIndex);
        }
    });
}

// Manage Deductions for a Staff Member
function manageDeductions(staffIndex) {
    const staffId = $(`input[name="staff[${staffIndex}][staff_id]"]`).val();
    const attendanceDeduction = parseFloat($('.attendance-deduction').eq(staffIndex).val()) || 0;

    // Initialize if not exists
    if (!staffDeductions[staffIndex]) {
        staffDeductions[staffIndex] = [];
    }

    let deductionsHTML = '';

    // Show attendance deduction if exists
    if (attendanceDeduction > 0) {
        deductionsHTML += `
            <div class="alert alert-warning" style="padding: 8px; margin-bottom: 15px; font-size: 13px;">
                <i class="fa fa-calendar-times-o"></i> <strong>Attendance Deduction:</strong> PKR ${attendanceDeduction.toFixed(2)}
                <br><small>This is calculated based on absences and half-days</small>
            </div>
        `;
    }

    deductionTypes.forEach((type, idx) => {
        const existing = staffDeductions[staffIndex].find(d => d.type === type.type_name);
        // Use existing amount if set, otherwise use default amount from type
        const amount = existing ? existing.amount : (type.default_amount || 0);
        const isActive = amount > 0;

        deductionsHTML += `
            <div class="form-group" style="margin-bottom: 15px; padding: 12px; border: 1px solid ${isActive ? '#dc3545' : '#ddd'}; border-radius: 5px; background: ${isActive ? '#fef5f5' : '#f9f9f9'};">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 5px;">
                    <label style="font-weight: bold; margin: 0; color: ${isActive ? '#dc3545' : '#333'};">
                        ${type.type_name}
                        ${isActive ? '<span class="badge" style="background: #dc3545; color: white; font-size: 10px; margin-left: 5px;">ACTIVE</span>' : ''}
                    </label>
                    ${amount > 0 ? `
                        <button type="button" class="btn btn-xs btn-danger" onclick="document.getElementById('deduction_${staffIndex}_${idx}').value=0; this.closest('.form-group').style.borderColor='#ddd'; this.closest('.form-group').style.background='#f9f9f9';" style="padding: 2px 8px;">
                            <i class="fa fa-times"></i> Remove
                        </button>
                    ` : ''}
                </div>
                <input type="number" id="deduction_${staffIndex}_${idx}" class="form-control" 
                       value="${amount}" step="100" min="0" placeholder="0 (Enter amount to add)"
                       onchange="this.closest('.form-group').style.borderColor=this.value>0?'#dc3545':'#ddd'; this.closest('.form-group').style.background=this.value>0?'#fef5f5':'#f9f9f9';">
                <small class="text-muted">${type.description || 'Default: PKR ' + (type.default_amount || 0)}</small>
            </div>
        `;
    });

    Swal.fire({
        title: '<strong>Manage Deductions</strong>',
        html: `
            <div style="text-align: left; max-height: 450px; overflow-y: auto; padding-right: 5px;">
                <div class="alert alert-info" style="font-size: 13px; padding: 10px; margin-bottom: 15px;">
                    <i class="fa fa-info-circle"></i> <strong>Tip:</strong> Default values are pre-filled. Modify amounts as needed, set to 0 or click Remove to exclude.
                </div>
                ${deductionsHTML}
            </div>
        `,
        width: '650px',
        showCancelButton: true,
        confirmButtonText: '<i class="fa fa-save"></i> Save Deductions',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#dc3545',
        preConfirm: () => {
            const deductions = [];
            let total = attendanceDeduction; // Start with attendance deduction

            deductionTypes.forEach((type, idx) => {
                const amount = parseFloat($(`#deduction_${staffIndex}_${idx}`).val()) || 0;
                if (amount > 0) {
                    deductions.push({
                        type: type.type_name,
                        amount: amount
                    });
                    total += amount;
                }
            });

            return {
                deductions,
                total
            };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            staffDeductions[staffIndex] = result.value.deductions;
            $(`input[name="staff[${staffIndex}][deductions]"]`).val(result.value.total.toFixed(2));

            // Update display
            let displayHTML = '';
            if (attendanceDeduction > 0) {
                displayHTML +=
                    `<span class="text-danger"><i class="fa fa-calendar-times-o"></i> Attendance: PKR ${attendanceDeduction.toFixed(2)}</span><br>`;
            }
            result.value.deductions.forEach(d => {
                displayHTML +=
                    `<span class="text-danger"><i class="fa fa-minus"></i> ${d.type}: PKR ${d.amount}</span><br>`;
            });
            $(`#deductions-display-${staffIndex}`).html(displayHTML || '<span class="text-muted">None</span>');

            calculateRow(staffIndex);
        }
    });
}

// Form submission
$('#payroll-generation-form').on('submit', function(e) {
    e.preventDefault();

    Swal.fire({
        title: 'Generate Payroll?',
        html: `This will generate payroll for <strong><?= count($staff_list) ?> staff members</strong>.<br><br>Continue?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#87B87F',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, Generate!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Show loading
            Swal.fire({
                title: 'Processing...',
                html: '<i class="fa fa-spinner fa-spin fa-3x"></i><br><br>Generating payroll, please wait...',
                allowOutsideClick: false,
                showConfirmButton: false
            });

            // Submit form via AJAX
            $.ajax({
                url: 'index.php?r=humanresource/savepayrollbulk',
                type: 'POST',
                data: $('#payroll-generation-form').serialize(),
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response,
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = 'index.php?r=humanresource/payroll';
                    });
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: xhr.responseText || 'Failed to generate payroll'
                    });
                }
            });
        }
    });

    return false;
});

// Show Payroll Configuration Modal
function showPayrollConfigModal() {
    Swal.fire({
        title: '<strong><i class="fa fa-cog blue"></i> Payroll Configuration</strong>',
        html: `
            <div style="text-align: left;">
                <h5 style="color: #2c7c2e; border-bottom: 2px solid #2c7c2e; padding-bottom: 5px;">
                    <i class="fa fa-check-square-o"></i> Include in Payroll
                </h5>
                <div style="padding: 10px 0;">
                    <label style="display: block; margin-bottom: 8px;">
                        <input type="checkbox" id="cfg_allowances" ${payrollConfig.include_allowances ? 'checked' : ''}> 
                        <strong>Include Allowances</strong>
                        <small class="text-muted">(HRA, Medical, Transport, etc.)</small>
                    </label>
                    <label style="display: block; margin-bottom: 8px;">
                        <input type="checkbox" id="cfg_deductions" ${payrollConfig.include_deductions ? 'checked' : ''}> 
                        <strong>Include Deductions</strong>
                        <small class="text-muted">(PF, Tax, Loans, etc.)</small>
                    </label>
                    <label style="display: block; margin-bottom: 8px;">
                        <input type="checkbox" id="cfg_attendance" ${payrollConfig.include_attendance ? 'checked' : ''}> 
                        <strong>Include Attendance</strong>
                        <small class="text-muted">(Deduct for absences)</small>
                    </label>
                    <label style="display: block; margin-bottom: 8px;">
                        <input type="checkbox" id="cfg_leaves" ${payrollConfig.include_leaves ? 'checked' : ''}> 
                        <strong>Include Leaves</strong>
                        <small class="text-muted">(Deduct for unpaid leaves)</small>
                    </label>
                    <label style="display: block; margin-bottom: 8px;">
                        <input type="checkbox" id="cfg_tax" ${payrollConfig.include_tax ? 'checked' : ''}> 
                        <strong>Include Tax Calculation</strong>
                        <small class="text-muted">(Based on salary slabs)</small>
                    </label>
                </div>

                <h5 style="color: #d32f2f; border-bottom: 2px solid #d32f2f; padding-bottom: 5px; margin-top: 20px;">
                    <i class="fa fa-calendar-times-o"></i> Attendance Deductions
                </h5>
                <div style="padding: 10px 0;">
                    <label style="display: block; margin-bottom: 8px;">
                        <input type="checkbox" id="cfg_deduct_absent" ${payrollConfig.deduct_for_absent ? 'checked' : ''}> 
                        <strong>Deduct for Absent Days</strong>
                    </label>
                    <label style="display: block; margin-bottom: 8px;">
                        <input type="checkbox" id="cfg_deduct_late" ${payrollConfig.deduct_for_late ? 'checked' : ''}> 
                        <strong>Deduct for Late Arrivals</strong>
                    </label>
                    <label style="display: block; margin-bottom: 8px;">
                        <input type="checkbox" id="cfg_deduct_half_day" ${payrollConfig.deduct_for_half_day ? 'checked' : ''}> 
                        <strong>Deduct for Half Days</strong>
                    </label>
                </div>

                <h5 style="color: #2196F3; border-bottom: 2px solid #2196F3; padding-bottom: 5px; margin-top: 20px;">
                    <i class="fa fa-calculator"></i> Calculation Settings
                </h5>
                <div class="row" style="padding: 10px 0;">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label><strong>Per Day Salary Divisor:</strong></label>
                            <input type="number" id="cfg_divisor" class="form-control" value="${payrollConfig.per_day_salary_divisor}" min="1" max="31">
                            <small class="text-muted">Monthly salary ÷ X = Per day amount</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label><strong>Half Day Deduction %:</strong></label>
                            <input type="number" id="cfg_half_day_percent" class="form-control" value="${payrollConfig.half_day_deduction_percentage}" min="0" max="100" step="0.1">
                            <small class="text-muted">Percentage of per-day amount</small>
                        </div>
                    </div>
                </div>

                <div class="alert alert-info" style="font-size: 12px; margin-top: 15px; margin-bottom: 0;">
                    <i class="fa fa-info-circle"></i> <strong>Note:</strong> These settings affect how payroll is calculated. Changes apply to future payroll generations.
                </div>
            </div>
        `,
        width: '700px',
        showCancelButton: true,
        confirmButtonText: '<i class="fa fa-save"></i> Save Configuration',
        cancelButtonText: 'Close',
        preConfirm: () => {
            return {
                include_allowances: $('#cfg_allowances').is(':checked') ? 1 : 0,
                include_deductions: $('#cfg_deductions').is(':checked') ? 1 : 0,
                include_attendance: $('#cfg_attendance').is(':checked') ? 1 : 0,
                include_leaves: $('#cfg_leaves').is(':checked') ? 1 : 0,
                include_tax: $('#cfg_tax').is(':checked') ? 1 : 0,
                deduct_for_absent: $('#cfg_deduct_absent').is(':checked') ? 1 : 0,
                deduct_for_late: $('#cfg_deduct_late').is(':checked') ? 1 : 0,
                deduct_for_half_day: $('#cfg_deduct_half_day').is(':checked') ? 1 : 0,
                per_day_salary_divisor: $('#cfg_divisor').val(),
                half_day_deduction_percentage: $('#cfg_half_day_percent').val()
            };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: 'index.php?r=humanresource/savepayrollconfig',
                type: 'POST',
                data: {
                    _csrf: '<?= Yii::$app->request->getCsrfToken() ?>',
                    ...result.value
                },
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: 'Configuration saved! Please reload the page to apply changes.',
                        confirmButtonText: 'Reload Page'
                    }).then(() => {
                        location.reload();
                    });
                },
                error: function(xhr) {
                    Swal.fire('Error!', xhr.responseText || 'Failed to save configuration',
                        'error');
                }
            });
        }
    });
}

// Initialize calculations for all staff on page load
function initializeCalculations() {
    <?php if (!empty($staff_list)): ?>
    <?php foreach ($staff_list as $index => $staff): ?>
    // Calculate salary for each staff member based on pre-filled values
    calculateRow(<?= $index ?>);
    <?php endforeach; ?>
    <?php endif; ?>
}

// Calculate totals on page load
$(document).ready(function() {
    // Initialize all calculations
    initializeCalculations();

    // Calculate totals
    calculateTotals();

    // Show success message about pre-filled values
    <?php if ($config['include_allowances'] || ($config['include_deductions'] && !empty($deduction_types))): ?>
    Swal.fire({
        icon: 'success',
        title: 'Default Values Applied',
        html: '<strong>Pre-filled allowances & deductions:</strong><br>' +
            '<?php if ($config['include_allowances']): ?>' +
            '<span style="color: #28a745;">✓ HRA: PKR 5,000</span><br>' +
            '<span style="color: #28a745;">✓ Medical: PKR 2,000</span><br>' +
            '<span style="color: #28a745;">✓ Transport: PKR 1,500</span><br>' +
            '<?php endif; ?>' +
            '<?php if ($config['include_deductions'] && !empty($deduction_types)): ?>' +
            '<small><br>+ Default deductions</small>' +
            '<?php endif; ?>' +
            '<br><br><small>Edit values directly in the table cells</small>',
        timer: 4000,
        timerProgressBar: true,
        showConfirmButton: false,
        toast: true,
        position: 'top-end'
    });
    <?php endif; ?>
});

// Unlock Department Payroll for Editing
function unlockDepartmentPayroll() {
    Swal.fire({
        title: 'Unlock Department Payroll',
        text: 'Are you sure you want to unlock this department\'s payroll for editing? You will need to provide a reason.',
        icon: 'question',
        input: 'textarea',
        inputLabel: 'Reason for Unlock (Required)',
        inputPlaceholder: 'Enter reason for unlocking payroll...',
        inputAttributes: {
            'aria-label': 'Enter reason for unlocking payroll'
        },
        showCancelButton: true,
        confirmButtonText: '<i class="fa fa-unlock"></i> Unlock',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#ffc107',
        inputValidator: (value) => {
            if (!value || value.trim().length < 10) {
                return 'Please provide a reason (at least 10 characters)';
            }
        },
        showLoaderOnConfirm: true,
        preConfirm: (reason) => {
            return $.ajax({
                url: 'index.php?r=humanresource/unlockpayroll',
                type: 'POST',
                dataType: 'json',
                data: {
                    _csrf: '<?= Yii::$app->request->getCsrfToken() ?>',
                    department_id: <?= $filter['department_id'] ?? 0 ?>,
                    month: <?= $filter['attendance_month'] ?? 0 ?>,
                    year: <?= $filter['attendance_year'] ?? 0 ?>,
                    reason: reason
                }
            }).then(function(response) {
                // Parse response if it's a string
                if (typeof response === 'string') {
                    try {
                        response = JSON.parse(response);
                    } catch (e) {
                        // If parsing fails, treat as error message
                        throw new Error(response);
                    }
                }

                if (typeof response === 'object' && response.success === false) {
                    throw new Error(response.message || 'Failed to unlock payroll');
                }

                // Ensure response has success property
                if (typeof response === 'object' && !response.hasOwnProperty('success')) {
                    response.success = true;
                }

                return response;
            }).catch(function(xhr) {
                const errorMsg = (xhr.responseJSON && xhr.responseJSON.message) ||
                    xhr.responseText ||
                    'Failed to unlock payroll';
                Swal.showValidationMessage(errorMsg);
            });
        },
        allowOutsideClick: () => !Swal.isLoading()
    }).then((result) => {
        if (result.isConfirmed) {
            const response = result.value;

            // Build success message with summary
            let successMessage = response.message || 'Department payroll unlocked successfully.';
            let htmlMessage = '<p>' + successMessage + '</p>';

            if (response.total_employees && response.total_basic_salary !== undefined && response
                .total_net_salary !== undefined) {
                htmlMessage +=
                    '<hr style="margin: 10px 0;"><strong>Summary:</strong><ul style="text-align: left; margin-top: 10px;">';
                htmlMessage += '<li>Total Employees: <strong>' + response.total_employees + '</strong></li>';
                htmlMessage += '<li>Total Basic Salary: <strong>PKR ' + parseFloat(response.total_basic_salary)
                    .toLocaleString('en-US', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    }) + '</strong></li>';
                htmlMessage += '<li>Total Net Salary: <strong>PKR ' + parseFloat(response.total_net_salary)
                    .toLocaleString('en-US', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    }) + '</strong></li>';
                htmlMessage += '</ul>';
            }

            Swal.fire({
                icon: 'success',
                title: 'Unlocked!',
                html: htmlMessage,
                timer: 4000,
                showConfirmButton: true,
                confirmButtonText: 'OK'
            }).then(() => {
                // Unlock all fields without refreshing page
                unlockAllFields();
            });
        }
    });
}

// Send all department payrolls for approval
function sendDepartmentPayrollForApproval() {
    Swal.fire({
        title: 'Send All Payrolls for Approval?',
        text: 'Are you sure you want to send all Draft payrolls in this department for approval? This will update all employee payroll statuses to "Pending Approval".',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, Send for Approval',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#28a745',
        showLoaderOnConfirm: true,
        preConfirm: () => {
            return $.ajax({
                url: 'index.php?r=humanresource/updatepayrollstatus',
                type: 'POST',
                dataType: 'text',
                data: {
                    _csrf: '<?= Yii::$app->request->getCsrfToken() ?>',
                    department_id: <?= $filter['department_id'] ?? 0 ?>,
                    month: <?= $filter['attendance_month'] ?? 0 ?>,
                    year: <?= $filter['attendance_year'] ?? 0 ?>,
                    status: 'Pending Approval',
                    remarks: 'Bulk send for approval from Generate Payroll page'
                }
            }).then(function(response) {
                return response;
            }).catch(function(xhr) {
                const errorMsg = xhr.responseText || 'Failed to send payrolls for approval';
                Swal.showValidationMessage(errorMsg);
            });
        },
        allowOutsideClick: () => !Swal.isLoading()
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: result.value || 'All payrolls sent for approval successfully!',
                timer: 3000,
                showConfirmButton: true
            }).then(() => {
                // Reload page to refresh with updated statuses
                location.reload();
            });
        }
    });
}

// Function to unlock all allowance and deduction fields
function unlockAllFields() {
    // Remove readonly attribute from all allowance fields
    const allowanceFields = document.querySelectorAll('.allowance-field');
    allowanceFields.forEach(function(field) {
        field.removeAttribute('readonly');
        field.style.backgroundColor = '#f0f9f4';
        field.style.cursor = 'text';
    });

    // Remove readonly attribute from all deduction fields (except attendance which should stay readonly)
    const deductionFields = document.querySelectorAll('.deduction-field:not(.attendance-deduction-field)');
    deductionFields.forEach(function(field) {
        field.removeAttribute('readonly');
        field.style.backgroundColor = '#fff5f5';
        field.style.cursor = 'text';
    });

    // Hide the unlock button
    const unlockBtn = document.getElementById('unlockDepartmentBtn');
    if (unlockBtn) {
        unlockBtn.style.display = 'none';
    }

    // Show a notification that fields are now editable
    Swal.fire({
        icon: 'info',
        title: 'Fields Unlocked',
        text: 'All allowance and deduction fields are now editable. You can make changes and save.',
        timer: 2000,
        showConfirmButton: false,
        toast: true,
        position: 'top-end'
    });
}
</script>