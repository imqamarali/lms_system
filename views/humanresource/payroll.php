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
$selected_role = $filter['user_role'] ?? '';
$date = $filter['date'] ?? date('Y-m-d');
$selected_year = $filter['attendance_year'] ?? date('Y');
$selected_month = $filter['attendance_month'] ?? date('m');
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
.infobox {
    display: inline-block;
    border: 1px solid #E3E3E3;
    padding: 8px 10px 9px;
    text-align: center;
    background-color: #FFF;
    min-width: 80px;
}

.infobox-icon {
    display: inline-block;
    vertical-align: middle;
    margin-right: 8px;
}

.infobox-data {
    display: inline-block;
    vertical-align: middle;
}

.infobox-data-number {
    display: block;
    font-size: 26px;
    margin: 2px 0 4px;
    font-weight: bold;
}

.infobox-blue {
    border-color: #6FB3E0;
    background-color: #EBF5FB;
}

.infobox-green {
    border-color: #8FBC8F;
    background-color: #E8F5E8;
}

.infobox-orange {
    border-color: #F79263;
    background-color: #FFF4E6;
}

.infobox-red {
    border-color: #D15B47;
    background-color: #FEF0EE;
}

.infobox-purple {
    border-color: #9B59B6;
    background-color: #F4ECF7;
}
</style>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Human Resource</a>
                </li>
                <li class="active">Payroll Dashboard</li>
            </ul>

            <div class="nav-search" id="nav-search">
                <span class="input-icon">
                    <?php if ($can['can_edit'] == '1'): ?>
                    <button type="button" class="btn btn-warning btn-sm" onclick="showPayrollApprovalConfig()"
                        style="margin-right: 5px;">
                        <span class="ace-icon fa fa-check-circle icon-on-left"></span>
                        Payroll Approval
                    </button>
                    <?php endif; ?>
                    <button type="button" class="btn btn-info btn-sm" onclick="showPayrollGuide()">
                        <span class="ace-icon fa fa-question-circle icon-on-left"></span>
                        How Payroll Works?
                    </button>
                </span>
            </div>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-xs-12">
                    <!-- Payroll Quick Actions -->
                    <div class="widget-box" style="margin-bottom: 20px;">
                        <div class="widget-header widget-header-small widget-header-flat">
                            <h4 class="widget-title">
                                <i class="ace-icon fa fa-bolt orange"></i>
                                Payroll Quick Actions
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-8">
                                <div class="btn-group">
                                    <?php if ($can['can_add'] == '1'): ?>
                                    <button type="button" class="btn btn-sm btn-white btn-success"
                                        onclick="showAddAllowanceModal()">
                                        <i class="ace-icon fa fa-plus-circle"></i> Add Allowance
                                    </button>
                                    <button type="button" class="btn btn-sm btn-white btn-danger"
                                        onclick="showAddDeductionModal()">
                                        <i class="ace-icon fa fa-minus-circle"></i> Add Deduction
                                    </button>
                                    <button type="button" class="btn btn-sm btn-white btn-primary"
                                        onclick="showPayrollSettingsModal()">
                                        <i class="ace-icon fa fa-cog"></i> Payroll Settings
                                    </button>
                                    <button type="button" class="btn btn-sm btn-white btn-warning"
                                        onclick="openGeneratePayrollPage()">
                                        <i class="ace-icon fa fa-calculator"></i> Generate Payroll
                                    </button>
                                    <?php endif; ?>
                                    <button type="button" class="btn btn-sm btn-white btn-info"
                                        onclick="showPayslipsModal()">
                                        <i class="ace-icon fa fa-file-pdf-o"></i> View Payslips
                                    </button>
                                    <?php if ($can['can_edit'] == '1'): ?>
                                    <button type="button" class="btn btn-sm btn-white btn-success"
                                        onclick="openPayrollApprovalPage()">
                                        <i class="ace-icon fa fa-check-circle"></i> Payroll Approval
                                    </button>
                                    <?php endif; ?>
                                    <?php if ($can['can_delete'] == '1'): ?>
                                    <button type="button" class="btn btn-sm btn-white btn-danger"
                                        onclick="showRevertPayrollModal()">
                                        <i class="ace-icon fa fa-undo"></i> Revert Payroll
                                    </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Statistics Cards Row 1 -->
                    <div class="row">
                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header widget-header-small">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-users blue"></i>
                                        Total Staff
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-blue">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-users fa-2x blue"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span
                                                    class="infobox-data-number"><?= $stats['total_staff'] ?? 0 ?></span>
                                                <div class="infobox-content">Active Staff</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header widget-header-small">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-check-circle green"></i>
                                        Current Month
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-green">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-calendar fa-2x green"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span
                                                    class="infobox-data-number"><?= $stats['current_month_payrolls'] ?? 0 ?></span>
                                                <div class="infobox-content">Generated</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header widget-header-small">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-clock-o orange"></i>
                                        Pending
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-orange">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-hourglass-half fa-2x orange"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span
                                                    class="infobox-data-number"><?= $stats['pending_generation'] ?? 0 ?></span>
                                                <div class="infobox-content">Not Generated</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header widget-header-small">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-money green"></i>
                                        Total Amount
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-purple">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-money fa-2x purple"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span class="infobox-data-number" style="font-size: 18px;">PKR
                                                    <?= number_format($stats['total_payroll_amount'] ?? 0, 0) ?></span>
                                                <div class="infobox-content">This Month</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Statistics Cards Row 2 - Status Breakdown -->
                    <div class="row">
                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header widget-header-small">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-pencil"></i>
                                        Draft
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox" style="border-color: #FFC107; background-color: #FFF8E1;">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-pencil fa-2x" style="color: #FFC107;"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span class="infobox-data-number"><?= $stats['draft'] ?? 0 ?></span>
                                                <div class="infobox-content">Draft</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header widget-header-small">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-clock-o"></i>
                                        Pending Approval
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox" style="border-color: #2196F3; background-color: #E3F2FD;">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-clock-o fa-2x" style="color: #2196F3;"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span
                                                    class="infobox-data-number"><?= $stats['pending_approval'] ?? 0 ?></span>
                                                <div class="infobox-content">Pending</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header widget-header-small">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-check-circle"></i>
                                        Approved
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-green">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-check-circle fa-2x green"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span class="infobox-data-number"><?= $stats['approved'] ?? 0 ?></span>
                                                <div class="infobox-content">Approved</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header widget-header-small">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-money"></i>
                                        Paid
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox" style="border-color: #4CAF50; background-color: #E8F5E9;">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-money fa-2x" style="color: #4CAF50;"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span class="infobox-data-number"><?= $stats['paid'] ?? 0 ?></span>
                                                <div class="infobox-content">Paid</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Last Generated Info -->
                    <?php if ($stats['last_generated']): ?>
                    <div class="alert alert-success">
                        <i class="ace-icon fa fa-check"></i>
                        <strong>Last Payroll Generated:</strong>
                        <?= date('d M Y, h:i A', strtotime($stats['last_generated'])) ?>
                    </div>
                    <?php endif; ?>

                    <!-- Filter Payroll Records -->
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat">
                            <h4 class="widget-title">
                                <i class="ace-icon fa fa-filter"></i>
                                Filter Payroll Records
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main" style="padding: 15px;">
                                <div class="row">
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Staff Name</label>
                                            <input type="text" id="filter-staff-name" class="form-control input-sm"
                                                placeholder="Search by name...">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Department</label>
                                            <select id="filter-department" class="form-control input-sm">
                                                <option value="">All Departments</option>
                                                <?php foreach ($departments as $dept): ?>
                                                <option value="<?= htmlspecialchars($dept['department_name']) ?>">
                                                    <?= htmlspecialchars($dept['department_name']) ?>
                                                </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Month</label>
                                            <select id="filter-month" class="form-control input-sm">
                                                <option value="">Loading...</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Year</label>
                                            <select id="filter-year" class="form-control input-sm">
                                                <option value="">Loading...</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Status</label>
                                            <select id="filter-status" class="form-control input-sm">
                                                <option value="">All Status</option>
                                                <option value="Draft">Draft</option>
                                                <option value="Pending Approval">Pending Approval</option>
                                                <option value="Approved">Approved</option>
                                                <option value="Paid">Paid</option>
                                                <option value="Rejected">Rejected</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>&nbsp;</label>
                                            <button type="button" class="btn btn-primary btn-sm btn-block"
                                                onclick="applyPayrollFilters()">
                                                <i class="ace-icon fa fa-filter"></i> Filter
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Generated Payrolls Table -->
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat">
                            <h5 class="widget-title">
                                <i class="ace-icon fa fa-table"></i>
                                Generated Payrolls
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main no-padding">
                                <table class="table table-bordered table-hover" id="generated-payrolls-table">
                                    <thead>
                                        <tr>
                                            <th width="3%">#</th>
                                            <th width="15%">Staff Name</th>
                                            <th width="10%">Department</th>
                                            <th width="12%">Designation</th>
                                            <th width="8%">Month/Year</th>
                                            <th width="10%">Basic Salary</th>
                                            <th width="8%">Allowances</th>
                                            <th width="8%">Deductions</th>
                                            <th width="10%">Net Salary</th>
                                            <th width="10%">Status</th>
                                            <th width="6%">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="generated-payrolls-tbody">
                                        <tr>
                                            <td colspan="11" class="text-center" style="padding: 40px;">
                                                <i class="ace-icon fa fa-spinner fa-spin fa-3x blue"></i>
                                                <h4 style="margin-top: 15px; color: #999;">Loading payrolls...</h4>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript for Payroll Dashboard -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
// Search Payroll
function searchPayroll() {
    const role = $('#role').val();
    const year = $('#attendanceYear').val();
    const month = $('#attendanceMonth').val();

    if (!role || !year || !month) {
        Swal.fire({
            icon: 'warning',
            title: 'Missing Information',
            text: 'Please select Role, Year, and Month'
        });
        return false;
    }

    // Show loading
    $('#payroll-tbody').html(`
        <tr>
            <td colspan="9" class="text-center" style="padding: 40px;">
                <i class="ace-icon fa fa-spinner fa-spin fa-3x blue"></i>
                <h4 style="margin-top: 15px;">Loading payroll data...</h4>
            </td>
        </tr>
    `);

    $.ajax({
        url: 'index.php?r=humanresource/payroll',
        type: 'POST',
        data: {
            _csrf: '<?= Yii::$app->request->getCsrfToken() ?>',
            incoming: 'true',
            user_role: role,
            attendance_year: year,
            attendance_month: month
        },
        success: function(response) {
            $('#payroll-tbody').html(response);
        },
        error: function(xhr, status, error) {
            console.error('Error:', error);
            $('#payroll-tbody').html(`
                <tr>
                    <td colspan="9" class="text-center" style="padding: 40px;">
                        <i class="ace-icon fa fa-exclamation-triangle fa-3x red"></i>
                        <h4 style="margin-top: 15px; color: #d15b47;">Error Loading Data</h4>
                        <p>${xhr.responseText || error}</p>
                    </td>
                </tr>
            `);
            $('#generate-payroll-btn-container').hide();
        }
    });

    return false;
}

// Open Payroll Approval Page (from Quick Action button)
function openPayrollApprovalPage() {
    window.location.href = 'index.php?r=humanresource/payrollapproval';
}

// Open Generate Payroll Page (from Quick Action button)
function openGeneratePayrollPage() {
    // Check if filters are already selected
    const currentDept = $('#filter-department').val();
    const currentYear = $('#filter-year').val();
    const currentMonth = $('#filter-month').val();

    // If all filters are selected, submit directly
    if (currentDept && currentYear && currentMonth) {
        submitGeneratePayrollForm(currentDept, currentYear, currentMonth);
        return;
    }

    // Build departments dropdown HTML
    let deptOptions = '<option value="">Select Department</option>';
    <?php foreach ($departments as $dept): ?>
    deptOptions +=
        '<option value="<?= htmlspecialchars($dept['department_id']) ?>"><?= htmlspecialchars($dept['department_name']) ?></option>';
    <?php endforeach; ?>

    // Build year dropdown HTML
    let yearOptions = '<option value="">Select Year</option>';
    <?php
        $currentYear = date('Y');
        for ($year = $currentYear; $year <= $currentYear + 1; $year++): ?>
    yearOptions +=
        '<option value="<?= $year ?>"><?= $year ?></option>';
    <?php endfor; ?>

    // Build month dropdown HTML
    let monthOptions = '<option value="">Select Month</option>';
    <?php foreach ($months as $key => $month): ?>
    monthOptions +=
        '<option value="<?= $key ?>"><?= htmlspecialchars($month) ?></option>';
    <?php endforeach; ?>

    // Show SweetAlert modal with form
    Swal.fire({
        title: 'Select Filters First',
        html: `
                <form id="filterForm">
                    <div class="form-group" style="text-align: left; margin-bottom: 15px;">
                        <label for="swal_dept" style="font-weight: bold; margin-bottom: 5px; display: block;">Department <span style="color: red;">*</span></label>
                        <select class="form-control" id="swal_dept" name="department_id" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                            ${deptOptions}
                        </select>
                    </div>
                    <div class="form-group" style="text-align: left; margin-bottom: 15px;">
                        <label for="swal_year" style="font-weight: bold; margin-bottom: 5px; display: block;">Year <span style="color: red;">*</span></label>
                        <select class="form-control" id="swal_year" name="attendanceYear" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                            ${yearOptions}
                        </select>
                    </div>
                    <div class="form-group" style="text-align: left; margin-bottom: 15px;">
                        <label for="swal_month" style="font-weight: bold; margin-bottom: 5px; display: block;">Month <span style="color: red;">*</span></label>
                        <select class="form-control" id="swal_month" name="attendanceMonth" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                            ${monthOptions}
                        </select>
                    </div>
                </form>
            `,
        icon: 'info',
        showCancelButton: true,
        confirmButtonText: 'Generate Payroll',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        width: '500px',
        didOpen: () => {
            // Set current values if they exist
            if (currentDept) {
                document.getElementById('swal_dept').value = currentDept;
            }
            if (currentYear) {
                document.getElementById('swal_year').value = currentYear;
            }
            if (currentMonth) {
                document.getElementById('swal_month').value = currentMonth;
            }
        },
        preConfirm: () => {
            const dept = document.getElementById('swal_dept').value;
            const year = document.getElementById('swal_year').value;
            const month = document.getElementById('swal_month').value;

            if (!dept || !year || !month) {
                Swal.showValidationMessage(
                    'Please select all required fields (Department, Year, and Month)');
                return false;
            }

            return {
                department: dept,
                year: year,
                month: month
            };
        }
    }).then((result) => {
        if (result.isConfirmed && result.value) {
            submitGeneratePayrollForm(result.value.department, result.value.year, result.value.month);
        }
    });
}

// Submit form to generate payroll page
function submitGeneratePayrollForm(department, year, month) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'index.php?r=humanresource/generatepayroll';

    const csrfInput = document.createElement('input');
    csrfInput.type = 'hidden';
    csrfInput.name = '_csrf';
    csrfInput.value = '<?= Yii::$app->request->getCsrfToken() ?>';
    form.appendChild(csrfInput);

    const deptInput = document.createElement('input');
    deptInput.type = 'hidden';
    deptInput.name = 'department_id';
    deptInput.value = department;
    form.appendChild(deptInput);

    const yearInput = document.createElement('input');
    yearInput.type = 'hidden';
    yearInput.name = 'attendanceYear';
    yearInput.value = year;
    form.appendChild(yearInput);

    const monthInput = document.createElement('input');
    monthInput.type = 'hidden';
    monthInput.name = 'attendanceMonth';
    monthInput.value = month;
    form.appendChild(monthInput);

    const incomingInput = document.createElement('input');
    incomingInput.type = 'hidden';
    incomingInput.name = 'incoming';
    incomingInput.value = 'true';
    form.appendChild(incomingInput);

    document.body.appendChild(form);
    form.submit();
}

// Generate Payroll for Individual Staff (Not used in current implementation)
function submitForm(staff_id) {
    const role = $('#role').val();
    const year = $('#attendanceYear').val();
    const month = $('#attendanceMonth').val();

    if (!role || !year || !month) {
        Swal.fire({
            icon: 'warning',
            title: 'Missing Information',
            text: 'Please select Role, Year, and Month first'
        });
        return;
    }

    var form = document.createElement('form');
    form.method = 'POST';
    form.action = 'index.php?r=humanresource/generatepayroll';

    var csrfTokenInput = document.createElement('input');
    csrfTokenInput.type = 'hidden';
    csrfTokenInput.name = '_csrf';
    csrfTokenInput.value = '<?= Yii::$app->request->getCsrfToken() ?>';
    form.appendChild(csrfTokenInput);

    var role_id = document.createElement('input');
    role_id.type = 'hidden';
    role_id.name = 'role_id';
    role_id.value = role;
    form.appendChild(role_id);

    var year_input = document.createElement('input');
    year_input.type = 'hidden';
    year_input.name = 'attendanceYear';
    year_input.value = year;
    form.appendChild(year_input);

    var month_input = document.createElement('input');
    month_input.type = 'hidden';
    month_input.name = 'attendanceMonth';
    month_input.value = month;
    form.appendChild(month_input);

    var incoming = document.createElement('input');
    incoming.type = 'hidden';
    incoming.name = 'incoming';
    incoming.value = 'true';
    form.appendChild(incoming);

    var staffIdInput = document.createElement('input');
    staffIdInput.type = 'hidden';
    staffIdInput.name = 'staff_id';
    staffIdInput.value = staff_id;
    form.appendChild(staffIdInput);

    document.body.appendChild(form);
    form.submit();
}

// Generate Payroll for All Staff
function generatePayrollForAll() {
    const role = $('#role').val();
    const year = $('#attendanceYear').val();
    const month = $('#attendanceMonth').val();

    if (!role || !year || !month) {
        Swal.fire({
            icon: 'warning',
            title: 'Missing Information',
            text: 'Please select Role, Year, and Month first'
        });
        return false;
    }

    const hasPending = $('#payroll-tbody').find(
        '.label-warning:contains("Not Generated"), .label-default:contains("Not Generated")').length > 0;

    if (!hasPending) {
        Swal.fire({
            icon: 'info',
            title: 'No Pending Payrolls',
            text: 'All staff already have payroll generated for this month.'
        });
        return false;
    }

    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'index.php?r=humanresource/generatepayroll';

    const csrfInput = document.createElement('input');
    csrfInput.type = 'hidden';
    csrfInput.name = '_csrf';
    csrfInput.value = '<?= Yii::$app->request->getCsrfToken() ?>';
    form.appendChild(csrfInput);

    const roleInput = document.createElement('input');
    roleInput.type = 'hidden';
    roleInput.name = 'role_id';
    roleInput.value = role;
    form.appendChild(roleInput);

    const yearInput = document.createElement('input');
    yearInput.type = 'hidden';
    yearInput.name = 'attendanceYear';
    yearInput.value = year;
    form.appendChild(yearInput);

    const monthInput = document.createElement('input');
    monthInput.type = 'hidden';
    monthInput.name = 'attendanceMonth';
    monthInput.value = month;
    form.appendChild(monthInput);

    const incomingInput = document.createElement('input');
    incomingInput.type = 'hidden';
    incomingInput.name = 'incoming';
    incomingInput.value = 'true';
    form.appendChild(incomingInput);

    document.body.appendChild(form);
    form.submit();
}

// Show Payroll Approval Configuration Modal
function showPayrollApprovalConfig() {
    Swal.fire({
        title: '<strong><i class="fa fa-check-circle orange"></i> Payroll Approval Configuration</strong>',
        html: `
                <div style="text-align: left;">
                    <p style="color: #666; font-size: 13px; margin-bottom: 20px;">
                        Configure which roles can approve payroll for specific departments and months.
                    </p>
                    
                    <div class="alert alert-info" style="font-size: 12px; margin-bottom: 20px;">
                        <i class="fa fa-info-circle"></i> <strong>Approval Workflow:</strong>
                        <ul style="margin: 10px 0 0 20px;">
                            <li>Draft payroll can be submitted for approval</li>
                            <li>Designated roles can approve/reject based on configuration</li>
                            <li>Approved payroll can be marked as Paid</li>
                            <li>Select "All Departments" to apply configuration to all departments</li>
                            <li>Specific department configurations override "All Departments"</li>
                        </ul>
                    </div>

                    <form id="approvalConfigForm">
                        <div class="form-group" style="margin-bottom: 15px;">
                            <label style="font-weight: bold;">Department: <span class="text-danger">*</span></label>
                            <select class="form-control" id="approval_department" required>
                                <option value="">Select Department</option>
                                <option value="0">All Departments</option>
                                <?php foreach ($departments as $dept): ?>
                                    <option value="<?= htmlspecialchars($dept['department_id']) ?>">
                                        <?= htmlspecialchars($dept['department_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <small class="text-muted">Select "All Departments" to apply this approval configuration to all departments</small>
                        </div>

                        <div class="form-group" style="margin-bottom: 15px;">
                            <label style="font-weight: bold;">Approver Role: <span class="text-danger">*</span></label>
                            <select class="form-control" id="approval_role" required>
                                <option value="">Select Role</option>
                                <?php foreach ($roles as $role): ?>
                                    <option value="<?= htmlspecialchars($role['id']) ?>">
                                        <?= htmlspecialchars($role['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <small class="text-muted">This role will be able to approve payroll for the selected department</small>
                        </div>

                        <div class="form-group" style="margin-bottom: 15px;">
                            <label style="font-weight: bold;">Requires Multi-Level Approval:</label>
                            <div class="checkbox">
                                <label>
                                    <input type="checkbox" id="multi_level_approval" value="1">
                                    Enable multi-level approval (requires 2 approvers)
                                </label>
                            </div>
                        </div>

                        <div class="form-group" style="margin-bottom: 15px;">
                            <label style="font-weight: bold;">Auto-approve after:</label>
                            <input type="number" class="form-control" id="auto_approve_days" 
                                   placeholder="Number of days (optional)" min="1" max="30">
                            <small class="text-muted">Leave empty to disable auto-approval</small>
                        </div>
                    </form>

                    <div class="alert alert-warning" style="font-size: 11px; margin-top: 20px; margin-bottom: 0;">
                        <i class="fa fa-info-circle"></i> <strong>Note:</strong> These settings apply to future payroll generations for this department.
                    </div>
                </div>
            `,
        width: '650px',
        showCancelButton: true,
        confirmButtonText: '<i class="fa fa-save"></i> Save Configuration',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#28a745',
        preConfirm: () => {
            const dept = document.getElementById('approval_department').value;
            const role = document.getElementById('approval_role').value;
            const multiLevel = document.getElementById('multi_level_approval').checked;
            const autoDays = document.getElementById('auto_approve_days').value;

            if (dept === '' || !role) {
                Swal.showValidationMessage('Please select Department and Approver Role');
                return false;
            }

            return {
                department_id: dept === '0' ? 0 : dept,
                approver_role_id: role,
                multi_level_approval: multiLevel ? 1 : 0,
                auto_approve_days: autoDays || 0
            };
        }
    }).then((result) => {
        if (result.isConfirmed && result.value) {
            saveApprovalConfig(result.value);
        }
    });
}

// Save approval configuration
function saveApprovalConfig(data) {
    $.ajax({
        url: 'index.php?r=humanresource/savepayrollapprovalconfig',
        type: 'POST',
        data: {
            _csrf: '<?= Yii::$app->request->getCsrfToken() ?>',
            department_id: data.department_id,
            approver_role_id: data.approver_role_id,
            multi_level_approval: data.multi_level_approval,
            auto_approve_days: data.auto_approve_days
        },
        success: function(response) {
            Swal.fire({
                icon: 'success',
                title: 'Configuration Saved!',
                text: response,
                timer: 2000
            });
        },
        error: function(xhr) {
            Swal.fire('Error!', xhr.responseText || 'Failed to save configuration', 'error');
        }
    });
}

// Show Payroll Guide Modal
function showPayrollGuide() {
    Swal.fire({
        title: '<strong>How Payroll Works?</strong>',
        icon: 'info',
        html: `
            <div style="text-align: left; max-height: 500px; overflow-y: auto;">
                <h4><i class="fa fa-info-circle blue"></i> Payroll Management System</h4>
                <p>The payroll system helps you manage staff salaries, allowances, and deductions efficiently.</p>
                
                <h5><i class="fa fa-list-ol"></i> Payroll Workflow:</h5>
                <ol>
                    <li><strong>Generate Payroll:</strong> Create monthly payroll for staff with basic salary, allowances, and deductions</li>
                    <li><strong>Draft Status:</strong> Initial state - payroll can be edited</li>
                    <li><strong>Submit for Approval:</strong> Move payroll to pending approval status</li>
                    <li><strong>Approve/Reject:</strong> Management reviews and approves or rejects</li>
                    <li><strong>Mark as Paid:</strong> Once paid, generate payslip for records</li>
                </ol>
                
                <h5><i class="fa fa-calculator"></i> Salary Calculation:</h5>
                <ul>
                    <li><strong>Gross Salary =</strong> Basic Salary + Total Allowances - Total Deductions</li>
                    <li><strong>Net Salary =</strong> Gross Salary - (Gross Salary × Tax%)</li>
                </ul>
                
                <h5><i class="fa fa-plus-circle green"></i> Allowances:</h5>
                <p>Additional payments like House Rent Allowance (HRA), Medical Allowance, Transport Allowance, etc.</p>
                
                <h5><i class="fa fa-minus-circle red"></i> Deductions:</h5>
                <p>Amounts subtracted from salary like Provident Fund (PF), Professional Tax, Loan Deductions, etc.</p>
                
                <h5><i class="fa fa-file-pdf-o"></i> Payslips:</h5>
                <p>Detailed salary statement available for download once payroll is approved or paid.</p>
                
                <h5><i class="fa fa-shield"></i> Permissions:</h5>
                <ul>
                    <li><strong>View:</strong> See payroll records</li>
                    <li><strong>Add:</strong> Create new payroll, allowances, deductions</li>
                    <li><strong>Edit:</strong> Modify draft/rejected payrolls, update status</li>
                    <li><strong>Delete:</strong> Remove payroll records (not paid ones)</li>
                </ul>
            </div>
        `,
        width: '700px',
        confirmButtonText: 'Got it!',
        confirmButtonColor: '#3085d6'
    });
}

// Show Dedicated Add Allowance Screen
function showAddAllowanceModal() {
    // Show loading
    Swal.fire({
        title: 'Loading Allowances...',
        html: '<i class="fa fa-spinner fa-spin fa-3x"></i>',
        showConfirmButton: false,
        allowOutsideClick: false
    });

    // Fetch existing allowances to display
    $.ajax({
        url: 'index.php?r=humanresource/getpayrollsettings',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.error) {
                Swal.fire('Error!', response.error, 'error');
                return;
            }
            displayAddAllowanceScreen(response.allowances || []);
        },
        error: function(xhr, status, error) {
            Swal.fire('Error!', 'Failed to load allowances: ' + error, 'error');
        }
    });
}

// Display Add Allowance Screen with List
function displayAddAllowanceScreen(allowances) {
    let allowancesListHTML = '';
    if (allowances && allowances.length > 0) {
        allowances.forEach(allowance => {
            const allowanceData = JSON.stringify({
                id: allowance.id,
                type: allowance.type,
                description: allowance.description || '',
                default_amount: allowance.default_amount || 0
            }).replace(/"/g, '&quot;');

            allowancesListHTML += `
                    <tr>
                        <td>
                            <strong>${escapeHtml(allowance.type)}</strong>
                            ${allowance.description ? '<br><small class="text-muted">' + escapeHtml(allowance.description) + '</small>' : ''}
                        </td>
                        <td><span class="label label-info">${allowance.usage_count} payrolls</span></td>
                        <td><strong>PKR ${formatNumber(Math.round(allowance.avg_amount))}</strong></td>
                        <td class="text-center">
                            <button type="button" class="btn btn-xs btn-warning" onclick='editAllowanceType(${allowanceData})'>
                                <i class="fa fa-edit"></i>
                            </button>
                            <button type="button" class="btn btn-xs btn-danger" onclick="deleteAllowanceTypeFromAddScreen('${escapeHtml(allowance.type)}')">
                                <i class="fa fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
        });
    } else {
        allowancesListHTML =
            '<tr><td colspan="4" class="text-center text-muted" style="padding: 20px;"><i class="fa fa-info-circle"></i> No allowances added yet. Add your first allowance type above!</td></tr>';
    }

    Swal.fire({
        title: '<strong><i class="fa fa-plus-circle green"></i> Manage Allowances</strong>',
        html: `
                <div style="text-align: left;">
                    <div style="background: #e8f5e9; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                        <h4 style="margin: 0 0 10px 0; color: #2c7c2e;">
                            <i class="fa fa-plus"></i> Add New Allowance Type
                        </h4>
                        <p style="margin: 0 0 15px 0; font-size: 13px; color: #666;">
                            Create reusable allowance types for payroll generation.
                        </p>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group" style="margin-bottom: 10px;">
                                    <label style="font-weight: bold;">Type Name: <span class="text-danger">*</span></label>
                                    <input type="text" id="new_allowance_name" class="form-control" placeholder="e.g., House Rent Allowance" style="font-size: 14px;">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group" style="margin-bottom: 10px;">
                                    <label style="font-weight: bold;">Default Amount (PKR):</label>
                                    <input type="number" id="new_allowance_amount" class="form-control" placeholder="e.g., 5000" step="100" min="0" style="font-size: 14px;">
                                </div>
                            </div>
                        </div>
                        <div class="form-group" style="margin-bottom: 10px;">
                            <label style="font-weight: bold;">Description (Optional):</label>
                            <input type="text" id="new_allowance_description" class="form-control" placeholder="Brief description..." style="font-size: 13px;">
                        </div>
                        <button type="button" class="btn btn-success btn-sm" onclick="saveNewAllowanceType()" style="margin-top: 5px;">
                            <i class="fa fa-plus"></i> Add Allowance Type
                        </button>
                    </div>

                    <h4 style="color: #2196F3; border-bottom: 2px solid #2196F3; padding-bottom: 5px; margin-top: 25px;">
                        <i class="fa fa-list"></i> Existing Allowance Types
                    </h4>
                    <p style="color: #666; font-size: 12px; margin-bottom: 15px;">
                        Click <i class="fa fa-edit orange"></i> to edit or <i class="fa fa-trash red"></i> to delete
                    </p>
                    
                    <div style="max-height: 300px; overflow-y: auto;">
                        <table class="table table-bordered table-striped" style="font-size: 13px; margin-bottom: 0;">
                            <thead style="background: #f5f5f5;">
                                <tr>
                                    <th>Type Name</th>
                                    <th style="width: 100px;">Usage</th>
                                    <th style="width: 120px;">Avg Amount</th>
                                    <th style="width: 100px;" class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${allowancesListHTML}
                            </tbody>
                        </table>
                    </div>

                    <div class="alert alert-warning" style="font-size: 11px; margin-top: 15px; margin-bottom: 0;">
                        <i class="fa fa-warning"></i> <strong>Warning:</strong> Deleting will remove from ALL payroll records!
                    </div>
                </div>
            `,
        width: '850px',
        showConfirmButton: true,
        confirmButtonText: '<i class="fa fa-check"></i> Close',
        confirmButtonColor: '#3085d6'
    });
}

// Save New Allowance Type from Add Screen
function saveNewAllowanceType() {
    const typeName = document.getElementById('new_allowance_name').value.trim();
    const defaultAmount = document.getElementById('new_allowance_amount').value;
    const description = document.getElementById('new_allowance_description').value.trim();

    if (!typeName) {
        Swal.fire({
            icon: 'warning',
            title: 'Missing Information',
            text: 'Please enter an allowance type name'
        });
        return;
    }

    $.ajax({
        url: 'index.php?r=humanresource/saveallowancetype',
        type: 'POST',
        data: {
            _csrf: '<?= Yii::$app->request->getCsrfToken() ?>',
            type_name: typeName,
            description: description,
            default_amount: defaultAmount || 0
        },
        success: function(response) {
            document.getElementById('new_allowance_name').value = '';
            document.getElementById('new_allowance_amount').value = '';
            document.getElementById('new_allowance_description').value = '';
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: response,
                timer: 1500,
                showConfirmButton: false
            }).then(() => {
                showAddAllowanceModal(); // Reload the screen
            });
        },
        error: function(xhr) {
            Swal.fire('Error!', xhr.responseText || 'Failed to add allowance type', 'error');
        }
    });
}

// Edit Allowance Type
function editAllowanceType(allowance) {
    Swal.fire({
        title: '<strong>Edit Allowance Type</strong>',
        html: `
                <div style="text-align: left;">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label style="font-weight: bold;">Type Name: <span class="text-danger">*</span></label>
                                <input type="text" id="edit_allowance_name" class="form-control" value="${escapeHtml(allowance.type)}" style="font-size: 14px;">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label style="font-weight: bold;">Default Amount (PKR):</label>
                                <input type="number" id="edit_allowance_amount" class="form-control" value="${allowance.default_amount || 0}" step="100" min="0" style="font-size: 14px;">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label style="font-weight: bold;">Description:</label>
                                <input type="text" id="edit_allowance_description" class="form-control" value="${escapeHtml(allowance.description || '')}" style="font-size: 13px;">
                            </div>
                        </div>
                    </div>
                    <p style="color: #666; font-size: 12px; margin-top: 10px;">
                        <i class="fa fa-info-circle"></i> Changing the type name will update all existing payroll records using this type.
                    </p>
                </div>
            `,
        showCancelButton: true,
        confirmButtonText: 'Update Allowance',
        cancelButtonText: 'Cancel',
        preConfirm: () => {
            const newTypeName = document.getElementById('edit_allowance_name').value.trim();
            const newAmount = document.getElementById('edit_allowance_amount').value;
            const newDescription = document.getElementById('edit_allowance_description').value.trim();

            if (!newTypeName) {
                Swal.showValidationMessage('Type name is required');
                return false;
            }

            return {
                id: allowance.id,
                type_name: newTypeName,
                default_amount: newAmount || 0,
                description: newDescription
            };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: 'index.php?r=humanresource/updateallowancetype',
                type: 'POST',
                data: {
                    _csrf: '<?= Yii::$app->request->getCsrfToken() ?>',
                    id: result.value.id,
                    type_name: result.value.type_name,
                    description: result.value.description,
                    default_amount: result.value.default_amount
                },
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        showAddAllowanceModal(); // Reload
                    });
                },
                error: function(xhr) {
                    Swal.fire('Error!', xhr.responseText || 'Failed to update allowance type',
                        'error');
                }
            });
        }
    });
}

// Delete Allowance from Add Screen
function deleteAllowanceTypeFromAddScreen(typeName) {
    Swal.fire({
        title: 'Delete Allowance Type?',
        html: `This will remove <strong>"${typeName}"</strong> from all payroll records!<br><br>Are you sure?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: 'index.php?r=humanresource/deleteallowancetype',
                type: 'POST',
                data: {
                    _csrf: '<?= Yii::$app->request->getCsrfToken() ?>',
                    type_name: typeName
                },
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Deleted!',
                        text: response,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        showAddAllowanceModal(); // Reload the screen
                    });
                },
                error: function(xhr) {
                    Swal.fire('Error!', xhr.responseText || 'Failed to delete allowance type',
                        'error');
                }
            });
        }
    });
}

// Show Dedicated Add Deduction Screen
function showAddDeductionModal() {
    // Show loading
    Swal.fire({
        title: 'Loading Deductions...',
        html: '<i class="fa fa-spinner fa-spin fa-3x"></i>',
        showConfirmButton: false,
        allowOutsideClick: false
    });

    // Fetch existing deductions to display
    $.ajax({
        url: 'index.php?r=humanresource/getpayrollsettings',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.error) {
                Swal.fire('Error!', response.error, 'error');
                return;
            }
            displayAddDeductionScreen(response.deductions || []);
        },
        error: function(xhr, status, error) {
            Swal.fire('Error!', 'Failed to load deductions: ' + error, 'error');
        }
    });
}

// Display Add Deduction Screen with List
function displayAddDeductionScreen(deductions) {
    let deductionsListHTML = '';
    if (deductions && deductions.length > 0) {
        deductions.forEach(deduction => {
            const deductionData = JSON.stringify({
                id: deduction.id,
                type: deduction.type,
                description: deduction.description || '',
                default_amount: deduction.default_amount || 0
            }).replace(/"/g, '&quot;');

            deductionsListHTML += `
                    <tr>
                        <td>
                            <strong>${escapeHtml(deduction.type)}</strong>
                            ${deduction.description ? '<br><small class="text-muted">' + escapeHtml(deduction.description) + '</small>' : ''}
                        </td>
                        <td><span class="label label-warning">${deduction.usage_count} payrolls</span></td>
                        <td><strong>PKR ${formatNumber(Math.round(deduction.avg_amount))}</strong></td>
                        <td class="text-center">
                            <button type="button" class="btn btn-xs btn-warning" onclick='editDeductionType(${deductionData})'>
                                <i class="fa fa-edit"></i>
                            </button>
                            <button type="button" class="btn btn-xs btn-danger" onclick="deleteDeductionTypeFromAddScreen('${escapeHtml(deduction.type)}')">
                                <i class="fa fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
        });
    } else {
        deductionsListHTML =
            '<tr><td colspan="4" class="text-center text-muted" style="padding: 20px;"><i class="fa fa-info-circle"></i> No deductions added yet. Add your first deduction type above!</td></tr>';
    }

    Swal.fire({
        title: '<strong><i class="fa fa-minus-circle red"></i> Manage Deductions</strong>',
        html: `
                <div style="text-align: left;">
                    <div style="background: #ffebee; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                        <h4 style="margin: 0 0 10px 0; color: #d32f2f;">
                            <i class="fa fa-minus"></i> Add New Deduction Type
                        </h4>
                        <p style="margin: 0 0 15px 0; font-size: 13px; color: #666;">
                            Create reusable deduction types for payroll generation.
                        </p>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group" style="margin-bottom: 10px;">
                                    <label style="font-weight: bold;">Type Name: <span class="text-danger">*</span></label>
                                    <input type="text" id="new_deduction_name" class="form-control" placeholder="e.g., Provident Fund" style="font-size: 14px;">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group" style="margin-bottom: 10px;">
                                    <label style="font-weight: bold;">Default Amount (PKR):</label>
                                    <input type="number" id="new_deduction_amount" class="form-control" placeholder="e.g., 2000" step="100" min="0" style="font-size: 14px;">
                                </div>
                            </div>
                        </div>
                        <div class="form-group" style="margin-bottom: 10px;">
                            <label style="font-weight: bold;">Description (Optional):</label>
                            <input type="text" id="new_deduction_description" class="form-control" placeholder="Brief description..." style="font-size: 13px;">
                        </div>
                        <button type="button" class="btn btn-danger btn-sm" onclick="saveNewDeductionType()" style="margin-top: 5px;">
                            <i class="fa fa-plus"></i> Add Deduction Type
                        </button>
                    </div>

                    <h4 style="color: #d32f2f; border-bottom: 2px solid #d32f2f; padding-bottom: 5px; margin-top: 25px;">
                        <i class="fa fa-list"></i> Existing Deduction Types
                    </h4>
                    <p style="color: #666; font-size: 12px; margin-bottom: 15px;">
                        Click <i class="fa fa-edit orange"></i> to edit or <i class="fa fa-trash red"></i> to delete
                    </p>
                    
                    <div style="max-height: 300px; overflow-y: auto;">
                        <table class="table table-bordered table-striped" style="font-size: 13px; margin-bottom: 0;">
                            <thead style="background: #f5f5f5;">
                                <tr>
                                    <th>Type Name</th>
                                    <th style="width: 100px;">Usage</th>
                                    <th style="width: 120px;">Avg Amount</th>
                                    <th style="width: 100px;" class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${deductionsListHTML}
                            </tbody>
                        </table>
                    </div>

                    <div class="alert alert-danger" style="font-size: 11px; margin-top: 15px; margin-bottom: 0;">
                        <i class="fa fa-warning"></i> <strong>Warning:</strong> Deleting will remove from ALL payroll records!
                    </div>
                </div>
            `,
        width: '850px',
        showConfirmButton: true,
        confirmButtonText: '<i class="fa fa-check"></i> Close',
        confirmButtonColor: '#3085d6'
    });
}

// Save New Deduction Type from Add Screen
function saveNewDeductionType() {
    const typeName = document.getElementById('new_deduction_name').value.trim();
    const defaultAmount = document.getElementById('new_deduction_amount').value;
    const description = document.getElementById('new_deduction_description').value.trim();

    if (!typeName) {
        Swal.fire({
            icon: 'warning',
            title: 'Missing Information',
            text: 'Please enter a deduction type name'
        });
        return;
    }

    $.ajax({
        url: 'index.php?r=humanresource/savedeductiontype',
        type: 'POST',
        data: {
            _csrf: '<?= Yii::$app->request->getCsrfToken() ?>',
            type_name: typeName,
            description: description,
            default_amount: defaultAmount || 0
        },
        success: function(response) {
            document.getElementById('new_deduction_name').value = '';
            document.getElementById('new_deduction_amount').value = '';
            document.getElementById('new_deduction_description').value = '';
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: response,
                timer: 1500,
                showConfirmButton: false
            }).then(() => {
                showAddDeductionModal(); // Reload the screen
            });
        },
        error: function(xhr) {
            Swal.fire('Error!', xhr.responseText || 'Failed to add deduction type', 'error');
        }
    });
}

// Edit Deduction Type
function editDeductionType(deduction) {
    Swal.fire({
        title: '<strong>Edit Deduction Type</strong>',
        html: `
                <div style="text-align: left;">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label style="font-weight: bold;">Type Name: <span class="text-danger">*</span></label>
                                <input type="text" id="edit_deduction_name" class="form-control" value="${escapeHtml(deduction.type)}" style="font-size: 14px;">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label style="font-weight: bold;">Default Amount (PKR):</label>
                                <input type="number" id="edit_deduction_amount" class="form-control" value="${deduction.default_amount || 0}" step="100" min="0" style="font-size: 14px;">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label style="font-weight: bold;">Description:</label>
                                <input type="text" id="edit_deduction_description" class="form-control" value="${escapeHtml(deduction.description || '')}" style="font-size: 13px;">
                            </div>
                        </div>
                    </div>
                    <p style="color: #666; font-size: 12px; margin-top: 10px;">
                        <i class="fa fa-info-circle"></i> Changing the type name will update all existing payroll records using this type.
                    </p>
                </div>
            `,
        showCancelButton: true,
        confirmButtonText: 'Update Deduction',
        cancelButtonText: 'Cancel',
        preConfirm: () => {
            const newTypeName = document.getElementById('edit_deduction_name').value.trim();
            const newAmount = document.getElementById('edit_deduction_amount').value;
            const newDescription = document.getElementById('edit_deduction_description').value.trim();

            if (!newTypeName) {
                Swal.showValidationMessage('Type name is required');
                return false;
            }

            return {
                id: deduction.id,
                type_name: newTypeName,
                default_amount: newAmount || 0,
                description: newDescription
            };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: 'index.php?r=humanresource/updatedeductiontype',
                type: 'POST',
                data: {
                    _csrf: '<?= Yii::$app->request->getCsrfToken() ?>',
                    id: result.value.id,
                    type_name: result.value.type_name,
                    description: result.value.description,
                    default_amount: result.value.default_amount
                },
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        showAddDeductionModal(); // Reload
                    });
                },
                error: function(xhr) {
                    Swal.fire('Error!', xhr.responseText || 'Failed to update deduction type',
                        'error');
                }
            });
        }
    });
}

// Delete Deduction from Add Screen
function deleteDeductionTypeFromAddScreen(typeName) {
    Swal.fire({
        title: 'Delete Deduction Type?',
        html: `This will remove <strong>"${typeName}"</strong> from all payroll records!<br><br>Are you sure?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: 'index.php?r=humanresource/deletedeductiontype',
                type: 'POST',
                data: {
                    _csrf: '<?= Yii::$app->request->getCsrfToken() ?>',
                    type_name: typeName
                },
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Deleted!',
                        text: response,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        showAddDeductionModal(); // Reload the screen
                    });
                },
                error: function(xhr) {
                    Swal.fire('Error!', xhr.responseText || 'Failed to delete deduction type',
                        'error');
                }
            });
        }
    });
}

// Show Comprehensive Payroll Settings Modal
function showPayrollSettingsModal() {
    // Show loading
    Swal.fire({
        title: 'Loading Settings...',
        html: '<i class="fa fa-spinner fa-spin fa-3x"></i>',
        showConfirmButton: false,
        allowOutsideClick: false
    });

    // Fetch current settings
    $.ajax({
        url: 'index.php?r=humanresource/getpayrollsettings',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.error) {
                Swal.fire('Error!', response.error, 'error');
                return;
            }

            displayPayrollSettingsModal(response.tax_slabs, response.allowances, response.deductions);
        },
        error: function(xhr, status, error) {
            Swal.fire('Error!', 'Failed to load settings: ' + error, 'error');
        }
    });
}

// Display Payroll Settings Modal - Tax Slabs + View Lists Only
function displayPayrollSettingsModal(taxSlabs, allowances, deductions) {
    let taxSlabsHTML = '';
    if (taxSlabs && taxSlabs.length > 0) {
        taxSlabs.forEach(slab => {
            taxSlabsHTML += `
                <tr>
                    <td>PKR ${formatNumber(slab.min_salary)} - ${formatNumber(slab.max_salary)}</td>
                    <td><strong>${slab.tax_percentage}%</strong></td>
                    <td class="text-center">
                        <button type="button" class="btn btn-xs btn-warning" onclick="editTaxSlab(${slab.slab_id}, ${slab.min_salary}, ${slab.max_salary}, ${slab.tax_percentage})">
                            <i class="fa fa-edit"></i> Edit
                        </button>
                        <button type="button" class="btn btn-xs btn-danger" onclick="deleteTaxSlab(${slab.slab_id})">
                            <i class="fa fa-trash"></i> Delete
                        </button>
                    </td>
                </tr>
            `;
        });
    } else {
        taxSlabsHTML =
            '<tr><td colspan="3" class="text-center text-muted" style="padding: 20px;"><i class="fa fa-info-circle"></i> No tax slabs configured. Add your first tax slab above!</td></tr>';
    }

    let allowancesHTML = '';
    if (allowances && allowances.length > 0) {
        allowances.forEach(allowance => {
            allowancesHTML += `
                <tr>
                    <td><strong>${escapeHtml(allowance.type)}</strong></td>
                    <td><span class="label label-info">${allowance.usage_count} payrolls</span></td>
                    <td><strong>PKR ${formatNumber(Math.round(allowance.avg_amount))}</strong></td>
                </tr>
            `;
        });
    } else {
        allowancesHTML =
            '<tr><td colspan="3" class="text-center text-muted" style="padding: 20px;"><i class="fa fa-info-circle"></i> No allowances in use. Use "Add Allowance" button to add types.</td></tr>';
    }

    let deductionsHTML = '';
    if (deductions && deductions.length > 0) {
        deductions.forEach(deduction => {
            deductionsHTML += `
                <tr>
                    <td><strong>${escapeHtml(deduction.type)}</strong></td>
                    <td><span class="label label-warning">${deduction.usage_count} payrolls</span></td>
                    <td><strong>PKR ${formatNumber(Math.round(deduction.avg_amount))}</strong></td>
                </tr>
            `;
        });
    } else {
        deductionsHTML =
            '<tr><td colspan="3" class="text-center text-muted" style="padding: 20px;"><i class="fa fa-info-circle"></i> No deductions in use. Use "Add Deduction" button to add types.</td></tr>';
    }

    Swal.fire({
        title: '<strong><i class="fa fa-cog blue"></i> Payroll Settings</strong>',
        html: `
            <div style="text-align: left; max-height: 600px; overflow-y: auto;">
                <!-- Tax Slabs Section -->
                <div style="margin-bottom: 25px;">
                    <h4 style="color: #2c7c2e; border-bottom: 2px solid #2c7c2e; padding-bottom: 5px;">
                        <i class="fa fa-percent"></i> Yearly Salary Tax Slabs
                    </h4>
                    <p style="color: #666; font-size: 13px; margin-bottom: 15px;">
                        Configure dynamic tax percentages based on yearly salary ranges. Tax is auto-calculated when generating payroll.
                    </p>
                    <button type="button" class="btn btn-sm btn-success" onclick="addNewTaxSlab()" style="margin-bottom: 10px;">
                        <i class="fa fa-plus"></i> Add New Tax Slab
                    </button>
                    <table class="table table-bordered table-striped" style="font-size: 13px;">
                        <thead style="background: #f5f5f5;">
                            <tr>
                                <th>Salary Range (Yearly)</th>
                                <th style="width: 100px;">Tax %</th>
                                <th style="width: 180px;" class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${taxSlabsHTML}
                        </tbody>
                    </table>
                </div>

                <!-- Allowances Overview (View Only) -->
                <div style="margin-bottom: 25px;">
                    <h4 style="color: #2196F3; border-bottom: 2px solid #2196F3; padding-bottom: 5px;">
                        <i class="fa fa-eye"></i> Allowances Overview
                    </h4>
                    <p style="color: #666; font-size: 13px; margin-bottom: 15px;">
                        Current allowance types in use. Use "Add Allowance" quick action to manage.
                    </p>
                    <table class="table table-bordered table-striped" style="font-size: 13px;">
                        <thead style="background: #f5f5f5;">
                            <tr>
                                <th>Type Name</th>
                                <th style="width: 120px;">Usage</th>
                                <th style="width: 130px;">Avg Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${allowancesHTML}
                        </tbody>
                    </table>
                </div>

                <!-- Deductions Overview (View Only) -->
                <div style="margin-bottom: 15px;">
                    <h4 style="color: #d32f2f; border-bottom: 2px solid #d32f2f; padding-bottom: 5px;">
                        <i class="fa fa-eye"></i> Deductions Overview
                    </h4>
                    <p style="color: #666; font-size: 13px; margin-bottom: 15px;">
                        Current deduction types in use. Use "Add Deduction" quick action to manage.
                    </p>
                    <table class="table table-bordered table-striped" style="font-size: 13px;">
                        <thead style="background: #f5f5f5;">
                            <tr>
                                <th>Type Name</th>
                                <th style="width: 120px;">Usage</th>
                                <th style="width: 130px;">Avg Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${deductionsHTML}
                        </tbody>
                    </table>
                </div>

                <div class="alert alert-info" style="font-size: 12px; margin-top: 20px; margin-bottom: 0;">
                    <i class="fa fa-info-circle"></i> <strong>Note:</strong> 
                    Tax is calculated automatically based on yearly salary (monthly × 12). 
                    Use "Add Allowance" and "Add Deduction" buttons in Quick Actions to manage types.
                </div>
            </div>
        `,
        width: '900px',
        showConfirmButton: true,
        confirmButtonText: '<i class="fa fa-check"></i> Close',
        confirmButtonColor: '#3085d6',
        showClass: {
            popup: 'animate__animated animate__fadeIn'
        }
    });
}

// Add New Tax Slab
function addNewTaxSlab() {
    Swal.fire({
        title: '<strong>Add Tax Slab</strong>',
        html: `
            <div style="text-align: left;">
                <div class="form-group">
                    <label>Minimum Salary (Yearly):</label>
                    <input type="number" id="min_salary" class="form-control" placeholder="e.g., 0" step="1000" min="0">
                </div>
                <div class="form-group">
                    <label>Maximum Salary (Yearly):</label>
                    <input type="number" id="max_salary" class="form-control" placeholder="e.g., 600000" step="1000" min="1">
                </div>
                <div class="form-group">
                    <label>Tax Percentage (%):</label>
                    <input type="number" id="tax_percentage" class="form-control" placeholder="e.g., 2" step="0.1" min="0" max="100">
                </div>
                <p style="color: #666; font-size: 12px;">
                    <i class="fa fa-info-circle"></i> Example: PKR 0 - 600,000 at 2% tax
                </p>
            </div>
        `,
        showCancelButton: true,
        confirmButtonText: 'Save Tax Slab',
        cancelButtonText: 'Cancel',
        preConfirm: () => {
            const min = parseFloat(document.getElementById('min_salary').value);
            const max = parseFloat(document.getElementById('max_salary').value);
            const tax = parseFloat(document.getElementById('tax_percentage').value);

            if (isNaN(min) || isNaN(max) || isNaN(tax)) {
                Swal.showValidationMessage('Please fill all fields with valid numbers');
                return false;
            }
            if (min >= max) {
                Swal.showValidationMessage('Maximum salary must be greater than minimum salary');
                return false;
            }
            if (tax < 0 || tax > 100) {
                Swal.showValidationMessage('Tax percentage must be between 0 and 100');
                return false;
            }

            return {
                min_salary: min,
                max_salary: max,
                tax_percentage: tax,
                slab_id: 0
            };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            saveTaxSlab(result.value);
        }
    });
}

// Edit Tax Slab
function editTaxSlab(slabId, minSalary, maxSalary, taxPercentage) {
    Swal.fire({
        title: '<strong>Edit Tax Slab</strong>',
        html: `
            <div style="text-align: left;">
                <div class="form-group">
                    <label>Minimum Salary (Yearly):</label>
                    <input type="number" id="min_salary" class="form-control" value="${minSalary}" step="1000" min="0">
                </div>
                <div class="form-group">
                    <label>Maximum Salary (Yearly):</label>
                    <input type="number" id="max_salary" class="form-control" value="${maxSalary}" step="1000" min="1">
                </div>
                <div class="form-group">
                    <label>Tax Percentage (%):</label>
                    <input type="number" id="tax_percentage" class="form-control" value="${taxPercentage}" step="0.1" min="0" max="100">
                </div>
            </div>
        `,
        showCancelButton: true,
        confirmButtonText: 'Update Tax Slab',
        cancelButtonText: 'Cancel',
        preConfirm: () => {
            const min = parseFloat(document.getElementById('min_salary').value);
            const max = parseFloat(document.getElementById('max_salary').value);
            const tax = parseFloat(document.getElementById('tax_percentage').value);

            if (isNaN(min) || isNaN(max) || isNaN(tax)) {
                Swal.showValidationMessage('Please fill all fields with valid numbers');
                return false;
            }
            if (min >= max) {
                Swal.showValidationMessage('Maximum salary must be greater than minimum salary');
                return false;
            }

            return {
                min_salary: min,
                max_salary: max,
                tax_percentage: tax,
                slab_id: slabId
            };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            saveTaxSlab(result.value);
        }
    });
}

// Save Tax Slab (Create or Update)
function saveTaxSlab(data) {
    $.ajax({
        url: 'index.php?r=humanresource/savetaxslab',
        type: 'POST',
        data: {
            _csrf: '<?= Yii::$app->request->getCsrfToken() ?>',
            slab_id: data.slab_id,
            min_salary: data.min_salary,
            max_salary: data.max_salary,
            tax_percentage: data.tax_percentage
        },
        success: function(response) {
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: response,
                timer: 2000
            }).then(() => {
                showPayrollSettingsModal(); // Reload settings
            });
        },
        error: function(xhr) {
            Swal.fire('Error!', xhr.responseText || 'Failed to save tax slab', 'error');
        }
    });
}

// Delete Tax Slab
function deleteTaxSlab(slabId) {
    Swal.fire({
        title: 'Are you sure?',
        text: "This will delete the tax slab permanently!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: 'index.php?r=humanresource/deletetaxslab',
                type: 'POST',
                data: {
                    _csrf: '<?= Yii::$app->request->getCsrfToken() ?>',
                    slab_id: slabId
                },
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Deleted!',
                        text: response,
                        timer: 2000
                    }).then(() => {
                        showPayrollSettingsModal(); // Reload settings
                    });
                },
                error: function(xhr) {
                    Swal.fire('Error!', xhr.responseText || 'Failed to delete tax slab', 'error');
                }
            });
        }
    });
}


// Utility function to format numbers with commas
function formatNumber(num) {
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}

// Utility function to escape HTML
function escapeHtml(text) {
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return text.replace(/[&<>"']/g, m => map[m]);
}

// Show Payslips Modal
function showPayslipsModal() {
    // Check if filters are already selected
    const currentRole = $('#role').val();
    const currentYear = $('#attendanceYear').val();
    const currentMonth = $('#attendanceMonth').val();

    // If all filters are selected, submit directly
    if (currentRole && currentYear && currentMonth) {
        submitPayslipsForm(currentRole, currentYear, currentMonth);
        return;
    }

    // Build roles dropdown HTML
    let rolesOptions = '<option value="">Select Role</option>';
    <?php foreach ($roles as $role): ?>
    rolesOptions +=
        '<option value="<?= htmlspecialchars($role['id']) ?>"<?= ($role['id'] == $selected_role) ? ' selected' : '' ?>><?= htmlspecialchars($role['name']) ?></option>';
    <?php endforeach; ?>

    // Build year dropdown HTML
    let yearOptions = '<option value="">Select Year</option>';
    <?php
        $currentYear = date('Y');
        for ($year = $currentYear; $year <= $currentYear + 1; $year++): ?>
    yearOptions +=
        '<option value="<?= $year ?>"<?= ($year == $selected_year) ? ' selected' : '' ?>><?= $year ?></option>';
    <?php endfor; ?>

    // Build month dropdown HTML
    let monthOptions = '<option value="">Select Month</option>';
    <?php foreach ($months as $key => $month): ?>
    monthOptions +=
        '<option value="<?= $key ?>"<?= ($key == $selected_month) ? ' selected' : '' ?>><?= htmlspecialchars($month) ?></option>';
    <?php endforeach; ?>

    // Show SweetAlert modal with form
    Swal.fire({
        title: 'Select Filters for Payslips',
        html: `
                <form id="payslipsFilterForm">
                    <div class="form-group" style="text-align: left; margin-bottom: 15px;">
                        <label for="payslip_role" style="font-weight: bold; margin-bottom: 5px; display: block;">User Role <span style="color: red;">*</span></label>
                        <select class="form-control" id="payslip_role" name="role_id" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                            ${rolesOptions}
                        </select>
                    </div>
                    <div class="form-group" style="text-align: left; margin-bottom: 15px;">
                        <label for="payslip_year" style="font-weight: bold; margin-bottom: 5px; display: block;">Year <span style="color: red;">*</span></label>
                        <select class="form-control" id="payslip_year" name="attendanceYear" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                            ${yearOptions}
                        </select>
                    </div>
                    <div class="form-group" style="text-align: left; margin-bottom: 15px;">
                        <label for="payslip_month" style="font-weight: bold; margin-bottom: 5px; display: block;">Month <span style="color: red;">*</span></label>
                        <select class="form-control" id="payslip_month" name="attendanceMonth" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                            ${monthOptions}
                        </select>
                    </div>
                    <div class="alert alert-info" style="margin-top: 15px; font-size: 12px; text-align: left;">
                        <i class="fa fa-info-circle"></i> Only <strong>Approved</strong> and <strong>Paid</strong> payrolls will be available for download.
                    </div>
                </form>
            `,
        icon: 'info',
        showCancelButton: true,
        confirmButtonText: '<i class="fa fa-file-pdf-o"></i> View Payslips',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#17a2b8',
        cancelButtonColor: '#6c757d',
        width: '500px',
        didOpen: () => {
            // Set current values if they exist
            if (currentRole) {
                document.getElementById('payslip_role').value = currentRole;
            }
            if (currentYear) {
                document.getElementById('payslip_year').value = currentYear;
            }
            if (currentMonth) {
                document.getElementById('payslip_month').value = currentMonth;
            }
        },
        preConfirm: () => {
            const role = document.getElementById('payslip_role').value;
            const year = document.getElementById('payslip_year').value;
            const month = document.getElementById('payslip_month').value;

            if (!role || !year || !month) {
                Swal.showValidationMessage('Please select all required fields (Role, Year, and Month)');
                return false;
            }

            return {
                role: role,
                year: year,
                month: month
            };
        }
    }).then((result) => {
        if (result.isConfirmed && result.value) {
            submitPayslipsForm(result.value.role, result.value.year, result.value.month);
        }
    });
}

// Submit form to payslips page
function submitPayslipsForm(role, year, month) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'index.php?r=humanresource/payslips';

    const csrfInput = document.createElement('input');
    csrfInput.type = 'hidden';
    csrfInput.name = '_csrf';
    csrfInput.value = '<?= Yii::$app->request->getCsrfToken() ?>';
    form.appendChild(csrfInput);

    const roleInput = document.createElement('input');
    roleInput.type = 'hidden';
    roleInput.name = 'role_id';
    roleInput.value = role;
    form.appendChild(roleInput);

    const yearInput = document.createElement('input');
    yearInput.type = 'hidden';
    yearInput.name = 'year';
    yearInput.value = year;
    form.appendChild(yearInput);

    const monthInput = document.createElement('input');
    monthInput.type = 'hidden';
    monthInput.name = 'month';
    monthInput.value = month;
    form.appendChild(monthInput);

    const incomingInput = document.createElement('input');
    incomingInput.type = 'hidden';
    incomingInput.name = 'incoming';
    incomingInput.value = 'true';
    form.appendChild(incomingInput);

    document.body.appendChild(form);
    form.submit();
}

// Global variables for payroll periods
let availablePayrollYears = [];
let availablePayrollMonthsByYear = {};

// Load Generated Payrolls and Periods on page load
$(document).ready(function() {
    loadPayrollPeriods();
    loadGeneratedPayrolls();
});

// Load available payroll periods for filter dropdowns
function loadPayrollPeriods() {
    $.ajax({
        url: 'index.php?r=humanresource/getpayrollperiods',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                availablePayrollYears = response.years || [];
                availablePayrollMonthsByYear = response.months_by_year || {};

                // Populate year dropdown
                populateYearFilter(availablePayrollYears);

                // Populate month dropdown with all available months
                populateMonthFilter();
            } else {
                console.error('Failed to load payroll periods:', response.error);
                // Set default empty state
                $('#filter-year').html('<option value="">No data</option>');
                $('#filter-month').html('<option value="">No data</option>');
            }
        },
        error: function(xhr, status, error) {
            console.error('Error loading payroll periods:', error);
            $('#filter-year').html('<option value="">All Years</option>');
            $('#filter-month').html('<option value="">All Months</option>');
        }
    });
}

// Populate year filter dropdown
function populateYearFilter(years) {
    let yearOptions = '<option value="">All Years</option>';

    if (years && years.length > 0) {
        years.forEach(year => {
            yearOptions += `<option value="${year}">${year}</option>`;
        });
    }

    $('#filter-year').html(yearOptions);
}

// Populate month filter dropdown
function populateMonthFilter(selectedYear = null) {
    const monthNames = {
        1: 'January',
        2: 'February',
        3: 'March',
        4: 'April',
        5: 'May',
        6: 'June',
        7: 'July',
        8: 'August',
        9: 'September',
        10: 'October',
        11: 'November',
        12: 'December'
    };

    let monthOptions = '<option value="">All Months</option>';

    if (selectedYear && availablePayrollMonthsByYear[selectedYear]) {
        // Show only months for selected year
        availablePayrollMonthsByYear[selectedYear].forEach(month => {
            monthOptions += `<option value="${month}">${monthNames[month]}</option>`;
        });
    } else if (!selectedYear) {
        // Show all unique months across all years
        let allMonths = new Set();
        Object.values(availablePayrollMonthsByYear).forEach(months => {
            months.forEach(month => allMonths.add(month));
        });

        // Sort months
        Array.from(allMonths).sort((a, b) => a - b).forEach(month => {
            monthOptions += `<option value="${month}">${monthNames[month]}</option>`;
        });
    }

    $('#filter-month').html(monthOptions);
}

// Add event listener for year filter change
$('#filter-year').on('change', function() {
    const selectedYear = $(this).val();
    populateMonthFilter(selectedYear);
});

// Load all generated payrolls via AJAX
function loadGeneratedPayrolls() {
    $('#generated-payrolls-tbody').html(`
        <tr>
            <td colspan="11" class="text-center" style="padding: 40px;">
                <i class="ace-icon fa fa-spinner fa-spin fa-3x blue"></i>
                <h4 style="margin-top: 15px; color: #999;">Loading payrolls...</h4>
            </td>
        </tr>
    `);

    $.ajax({
        url: 'index.php?r=humanresource/getallpayrolls',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.error) {
                $('#generated-payrolls-tbody').html(`
                    <tr>
                        <td colspan="11" class="text-center" style="padding: 40px;">
                            <i class="ace-icon fa fa-exclamation-triangle fa-3x red"></i>
                            <h4 style="margin-top: 15px; color: #d15b47;">Error</h4>
                            <p>${response.error}</p>
                        </td>
                    </tr>
                `);
                return;
            }

            displayGeneratedPayrolls(response.payrolls || []);
        },
        error: function(xhr, status, error) {
            $('#generated-payrolls-tbody').html(`
                <tr>
                    <td colspan="11" class="text-center" style="padding: 40px;">
                        <i class="ace-icon fa fa-exclamation-triangle fa-3x red"></i>
                        <h4 style="margin-top: 15px; color: #d15b47;">Failed to Load</h4>
                        <p>${xhr.responseText || error}</p>
                    </td>
                </tr>
            `);
        }
    });
}

// Display Generated Payrolls in table
let allPayrolls = []; // Store all payrolls for filtering

function displayGeneratedPayrolls(payrolls) {
    allPayrolls = payrolls; // Store for filtering

    if (!payrolls || payrolls.length === 0) {
        $('#generated-payrolls-tbody').html(`
            <tr>
                <td colspan="11" class="text-center" style="padding: 40px;">
                    <i class="ace-icon fa fa-inbox fa-3x" style="color: #ccc;"></i>
                    <h4 style="margin-top: 15px; color: #999;">No Payrolls Generated Yet</h4>
                    <p>Start by generating payroll from the "Generate Payroll" button above.</p>
                </td>
            </tr>
        `);
        return;
    }

    let html = '';
    payrolls.forEach((payroll, index) => {
        const statusClass = getStatusClass(payroll.status);
        const statusColor = getStatusColor(payroll.status);

        html += `
            <tr data-payroll-id="${payroll.payroll_id}" 
                data-staff-name="${payroll.staff_name.toLowerCase()}"
                data-department="${payroll.department_name ? payroll.department_name.toLowerCase() : ''}"
                data-month="${payroll.month}"
                data-year="${payroll.year}"
                data-status="${payroll.status.toLowerCase()}">
                <td class="center">${index + 1}</td>
                <td>
                    <strong>${escapeHtml(payroll.staff_name)}</strong>
                    <br><small class="text-muted">${escapeHtml(payroll.email || '')}</small>
                </td>
                <td><span class="label label-info">${escapeHtml(payroll.department_name || 'N/A')}</span></td>
                <td><small>${escapeHtml(payroll.designation_name || 'N/A')}</small></td>
                <td class="center">
                    <strong>${getMonthName(payroll.month)} ${payroll.year}</strong>
                </td>
                <td class="text-right"><strong>PKR ${formatNumber(payroll.basic_salary || 0)}</strong></td>
                <td class="text-right text-success"><strong>+${formatNumber(payroll.total_allowance || 0)}</strong></td>
                <td class="text-right text-danger"><strong>-${formatNumber(payroll.total_deduction || 0)}</strong></td>
                <td class="text-right" style="font-weight: 700; color: #2c7c2e;">
                    <strong>PKR ${formatNumber(payroll.net_salary || 0)}</strong>
                </td>
                <td class="center">
                    <span class="label ${statusClass}">${escapeHtml(payroll.status)}</span>
                </td>
                <td class="center">
                    <div class="btn-group">
                        <button type="button" class="btn btn-xs btn-info" onclick="printPayrollDetails(${payroll.payroll_id})" title="Print/PDF">
                            <i class="fa fa-print"></i>
                        </button>
                        <a href="index.php?r=humanresource/payrolldetails&id=${payroll.payroll_id}" 
                           class="btn btn-xs btn-primary" title="View Details">
                            <i class="fa fa-eye"></i>
                        </a>
                    </div>
                </td>
            </tr>
        `;
    });

    $('#generated-payrolls-tbody').html(html);
}

// Apply filters to generated payrolls table
function applyPayrollFilters() {
    const nameFilter = $('#filter-staff-name').val().toLowerCase();
    const departmentFilter = $('#filter-department').val().toLowerCase();
    const monthFilter = $('#filter-month').val();
    const yearFilter = $('#filter-year').val();
    const statusFilter = $('#filter-status').val().toLowerCase();

    let filteredPayrolls = allPayrolls;

    // Apply filters
    if (nameFilter) {
        filteredPayrolls = filteredPayrolls.filter(p => p.staff_name.toLowerCase().includes(nameFilter));
    }
    if (departmentFilter) {
        filteredPayrolls = filteredPayrolls.filter(p => p.department_name.toLowerCase() === departmentFilter);
    }
    if (monthFilter) {
        filteredPayrolls = filteredPayrolls.filter(p => p.month == monthFilter);
    }
    if (yearFilter) {
        filteredPayrolls = filteredPayrolls.filter(p => p.year == yearFilter);
    }
    if (statusFilter) {
        filteredPayrolls = filteredPayrolls.filter(p => p.status.toLowerCase() === statusFilter);
    }

    displayGeneratedPayrolls(filteredPayrolls);
}

// Get status label class
function getStatusClass(status) {
    const statusMap = {
        'Draft': 'label-warning',
        'Pending Approval': 'label-info',
        'Approved': 'label-success',
        'Paid': 'label-primary',
        'Rejected': 'label-danger'
    };
    return statusMap[status] || 'label-default';
}

// Get status color
function getStatusColor(status) {
    const colorMap = {
        'Draft': '#FFC107',
        'Pending Approval': '#2196F3',
        'Approved': '#4CAF50',
        'Paid': '#17a2b8',
        'Rejected': '#dc3545'
    };
    return colorMap[status] || '#999';
}

// Get month name from number
function getMonthName(monthNum) {
    const months = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    return months[parseInt(monthNum)] || '';
}

// Print Payroll Details with Status Watermark (POST request)
function printPayrollDetails(payrollId) {
    // Create a form to submit via POST
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'index.php?r=humanresource/printpayroll';
    form.target = '_blank'; // Open in new window

    // Add CSRF token
    const csrfInput = document.createElement('input');
    csrfInput.type = 'hidden';
    csrfInput.name = '_csrf';
    csrfInput.value = '<?= Yii::$app->request->getCsrfToken() ?>';
    form.appendChild(csrfInput);

    // Add payroll ID
    const idInput = document.createElement('input');
    idInput.type = 'hidden';
    idInput.name = 'payroll_id';
    idInput.value = payrollId;
    form.appendChild(idInput);

    // Submit the form
    document.body.appendChild(form);
    form.submit();
    document.body.removeChild(form);
}

// Show Revert Payroll Modal
function showRevertPayrollModal() {
    // Show loading
    Swal.fire({
        title: 'Loading Payroll Data...',
        html: '<i class="fa fa-spinner fa-spin fa-3x"></i>',
        showConfirmButton: false,
        allowOutsideClick: false
    });

    // Fetch available payroll periods
    $.ajax({
        url: 'index.php?r=humanresource/getpayrollperiods',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.error) {
                Swal.fire('Error!', response.error, 'error');
                return;
            }
            displayRevertPayrollModal(response.years, response.months_by_year);
        },
        error: function(xhr, status, error) {
            Swal.fire('Error!', 'Failed to load payroll data: ' + error, 'error');
        }
    });
}

// Display Revert Payroll Modal with dynamic data
function displayRevertPayrollModal(availableYears, monthsByYear) {
    const monthNames = {
        1: 'January',
        2: 'February',
        3: 'March',
        4: 'April',
        5: 'May',
        6: 'June',
        7: 'July',
        8: 'August',
        9: 'September',
        10: 'October',
        11: 'November',
        12: 'December'
    };

    // Build departments dropdown HTML
    let deptOptions = '<option value="">Select Department</option>';
    <?php foreach ($departments as $dept): ?>
    deptOptions +=
        '<option value="<?= htmlspecialchars($dept['department_id']) ?>"><?= htmlspecialchars($dept['department_name']) ?></option>';
    <?php endforeach; ?>

    // Build year dropdown HTML (only years with payroll)
    let yearOptions = '<option value="">Select Year</option>';
    if (availableYears && availableYears.length > 0) {
        availableYears.forEach(year => {
            yearOptions += `<option value="${year}">${year}</option>`;
        });
    } else {
        yearOptions += '<option value="" disabled>No payroll records found</option>';
    }

    // Initial month options (will be populated when year is selected)
    let monthOptions = '<option value="">Select Year First</option>';

    // Show SweetAlert modal with form
    Swal.fire({
        title: '<strong><i class="fa fa-undo red"></i> Revert Payroll</strong>',
        html: `
                <div style="text-align: left;">
                    <div class="alert alert-danger" style="margin-bottom: 20px;">
                        <i class="fa fa-warning"></i> <strong>Warning!</strong> This will permanently delete all payroll records for the selected department and month.
                    </div>
                    
                    <form id="revertPayrollForm">
                        <div class="form-group" style="margin-bottom: 15px;">
                            <label for="revert_dept" style="font-weight: bold; margin-bottom: 5px; display: block;">
                                Department <span style="color: red;">*</span>
                            </label>
                            <select class="form-control" id="revert_dept" name="department_id" required 
                                    style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                                ${deptOptions}
                            </select>
                        </div>
                        
                        <div class="form-group" style="margin-bottom: 15px;">
                            <label for="revert_year" style="font-weight: bold; margin-bottom: 5px; display: block;">
                                Year <span style="color: red;">*</span>
                            </label>
                            <select class="form-control" id="revert_year" name="year" required 
                                    style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                                ${yearOptions}
                            </select>
                        </div>
                        
                        <div class="form-group" style="margin-bottom: 15px;">
                            <label for="revert_month" style="font-weight: bold; margin-bottom: 5px; display: block;">
                                Month <span style="color: red;">*</span>
                            </label>
                            <select class="form-control" id="revert_month" name="month" required 
                                    style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                                ${monthOptions}
                            </select>
                        </div>
                        
                        <div class="form-group" style="margin-bottom: 15px;">
                            <label for="revert_reason" style="font-weight: bold; margin-bottom: 5px; display: block;">
                                Reason for Revert <span style="color: red;">*</span>
                            </label>
                            <textarea class="form-control" id="revert_reason" name="reason" rows="3" required
                                      placeholder="Provide a reason for reverting this payroll..."
                                      style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;"></textarea>
                        </div>
                        
                        <div class="alert alert-info" style="margin-top: 15px; font-size: 12px;">
                            <i class="fa fa-info-circle"></i> <strong>Note:</strong> This action will:
                            <ul style="margin: 10px 0 0 20px; text-align: left;">
                                <li>Delete all payroll records for the selected month</li>
                                <li>Remove associated allowances and deductions</li>
                                <li>Cannot be undone</li>
                                <li>Only Draft and Rejected payrolls can be reverted</li>
                            </ul>
                        </div>
                    </form>
                </div>
            `,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: '<i class="fa fa-undo"></i> Revert Payroll',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        width: '600px',
        didOpen: () => {
            // Add event listener for year change to update months
            const yearSelect = document.getElementById('revert_year');
            const monthSelect = document.getElementById('revert_month');

            yearSelect.addEventListener('change', function() {
                const selectedYear = this.value;

                // Update month options based on selected year
                let newMonthOptions = '<option value="">Select Month</option>';

                if (selectedYear && monthsByYear[selectedYear]) {
                    monthsByYear[selectedYear].forEach(month => {
                        newMonthOptions +=
                            `<option value="${month}">${monthNames[month]}</option>`;
                    });
                } else {
                    newMonthOptions = '<option value="">No months available</option>';
                }

                monthSelect.innerHTML = newMonthOptions;
            });
        },
        preConfirm: () => {
            const dept = document.getElementById('revert_dept').value;
            const year = document.getElementById('revert_year').value;
            const month = document.getElementById('revert_month').value;
            const reason = document.getElementById('revert_reason').value.trim();

            if (!dept || !year || !month) {
                Swal.showValidationMessage('Please select Department, Year, and Month');
                return false;
            }

            if (!reason) {
                Swal.showValidationMessage('Please provide a reason for reverting');
                return false;
            }

            return {
                department: dept,
                year: year,
                month: month,
                reason: reason
            };
        }
    }).then((result) => {
        if (result.isConfirmed && result.value) {
            confirmRevertPayroll(result.value);
        }
    });
}

// Confirm and execute payroll revert
function confirmRevertPayroll(data) {
    const monthNames = ['', 'January', 'February', 'March', 'April', 'May', 'June',
        'July', 'August', 'September', 'October', 'November', 'December'
    ];
    const monthName = monthNames[parseInt(data.month)];

    Swal.fire({
        title: 'Final Confirmation',
        html: `
                <div style="text-align: left;">
                    <h4 style="color: #dc3545;">You are about to revert payroll for:</h4>
                    <ul style="font-size: 14px; margin: 15px 0;">
                        <li><strong>Month:</strong> ${monthName} ${data.year}</li>
                        <li><strong>Reason:</strong> ${escapeHtml(data.reason)}</li>
                    </ul>
                    <p style="color: #dc3545; font-weight: bold;">
                        <i class="fa fa-warning"></i> This action cannot be undone!
                    </p>
                </div>
            `,
        icon: 'error',
        showCancelButton: true,
        confirmButtonText: 'Yes, Revert It!',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d'
    }).then((result) => {
        if (result.isConfirmed) {
            executeRevertPayroll(data);
        }
    });
}

// Execute payroll revert via AJAX
function executeRevertPayroll(data) {
    Swal.fire({
        title: 'Reverting Payroll...',
        html: '<i class="fa fa-spinner fa-spin fa-3x"></i><br><p style="margin-top: 15px;">Please wait...</p>',
        showConfirmButton: false,
        allowOutsideClick: false
    });

    $.ajax({
        url: 'index.php?r=humanresource/revertpayroll',
        type: 'POST',
        data: {
            _csrf: '<?= Yii::$app->request->getCsrfToken() ?>',
            department_id: data.department,
            year: data.year,
            month: data.month,
            reason: data.reason
        },
        success: function(response) {
            Swal.fire({
                icon: 'success',
                title: 'Payroll Reverted!',
                text: response,
                timer: 3000,
                showConfirmButton: true
            }).then(() => {
                // Reload the page to refresh data
                window.location.reload();
            });
        },
        error: function(xhr) {
            Swal.fire({
                icon: 'error',
                title: 'Failed to Revert',
                text: xhr.responseText || 'An error occurred while reverting payroll',
                confirmButtonColor: '#dc3545'
            });
        }
    });
}
</script>