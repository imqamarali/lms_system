<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Human Resource</a>
                </li>
                <li>
                    <a href="index.php?r=humanresource/payroll">Payroll</a>
                </li>
                <li class="active">Generate Payroll</li>
            </ul>
            <div class="nav-search" id="nav-search" style="position: absolute; right: 10px; top: 0;">
                <span class="input-icon">
                    <button type="button" class="btn btn-success btn-sm" id="sendForApprovalBtn"
                        onclick="sendPayrollForApproval()" style="margin-right: 5px;" title="Send Payroll for Approval">
                        <i class="ace-icon fa fa-paper-plane"></i> Send for Approval
                    </button>
                    <button type="button" class="btn btn-warning btn-sm" id="unlockPayrollBtn"
                        onclick="unlockPayrollForEdit()" style="display: none; margin-right: 5px;"
                        title="Unlock Payroll for Editing">
                        <i class="ace-icon fa fa-unlock"></i> Unlock Payroll
                    </button>
                    <a href="index.php?r=humanresource/payroll" class="btn btn-default btn-sm">
                        <i class="ace-icon fa fa-arrow-left"></i> Back to Payroll
                    </a>
                </span>
            </div>
        </div>

        <?php

        // {"user_role":"3","attendance_month":"1","attendance_year":"2025","staff_id":"5"}
        $selected_role = $filter['user_role'] ?? '';
        $staff_id  = $filter['staff_id'] ?? '';
        $date = $filter['date'] ?? date('Y-m-d');
        $selected_year = $filter['attendance_year'] ?? date('Y');
        $selected_month = $filter['attendance_month'] ?? date('m');

        ?>
        <div class="page-content" style="padding: 0;">
            <div class="col-sm-16" style="padding: 0;">
                <div class="widget-header" style="padding: 0; display: flex;">

                    <form method="post" action="index.php?r=humanresource/payroll" style="display: contents;">
                        <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>">
                        <input type="hidden" name="incoming" value="true">

                        <!-- User Role Dropdown -->
                        <div class="widget-toolbar" style="padding: 8px 10px; width: 200px;">
                            <select class="form-control" data-placeholder="User Role" id="role" name="user_role"
                                required onchange="updateUsers()">
                                <option value="">Select User Role</option>
                                <?php foreach ($staff_list as $role): ?>
                                <option value="<?= htmlspecialchars($role['id']) ?>"
                                    <?= ((int)$role['id'] === (int)$selected_role) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($role['name']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="widget-toolbar"
                            style="padding: 8px 10px; width: 200px; display:  <?= ($selected_role && $staff_id) ? 'selected' : '' ?>> ">
                            <select class="form-control" data-placeholder="Users" id="user" name="user" required
                                onchange="assignUserToStaffInfo()">
                                <option value="">Select User</option>
                                <?php foreach ($staff_list as $role) {
                                    if ((int)$role['id'] === (int)$selected_role) {
                                        $users = $role['users'];
                                        foreach ($users as $user) {
                                            if ((int)$user['staff_id'] == (int)$staff_id) { ?>
                                <option value="<?= htmlspecialchars($user['staff_id']) ?>" selected>
                                    <?= htmlspecialchars($user['staff_name']) ?>
                                </option><?php
                                                        }
                                                    }
                                                }
                                            } ?>

                            </select>
                        </div>



                        <div class="widget-toolbar" style="padding: 8px 10px; width: 150px;">
                            <select class="form-control" name="attendance_year" id="attendanceYear" required>
                                <option value="">Select Year</option>
                                <?php
                                $currentYear = date('Y');
                                for ($year = $currentYear - 5; $year <= $currentYear + 5; $year++): ?>
                                <option value="<?= $year ?>" <?= ($year == $selected_year) ? 'selected' : '' ?>>
                                    <?= $year ?>
                                </option>
                                <?php endfor; ?>
                            </select>
                        </div>

                        <div class="widget-toolbar" style="padding: 8px 10px; width: 150px;">
                            <select class="form-control" name="attendance_month" id="attendanceMonth" required>
                                <option value="">Select Month</option>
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
                                foreach ($months as $key => $month): ?>
                                <option value="<?= $key ?>" <?= ($key == $selected_month) ? 'selected' : '' ?>>
                                    <?= $month ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <input type="hidden" name="date_will_be" id="dateWillBe" />


                        <input type="hidden" name="for" value="search" />
                    </form>


                </div>
            </div>

            <div class="modal-body" style="padding: 5px">
                <div class="box box-primary">

                    <!--./box-header-->
                    <div class="box-body" style="padding-top:0;">
                        <div class="row">

                            <div class="col-md-8 col-sm-12">
                                <div class="col-md-2" style="padding: 0px;width: 13%;margin-top: 10px;">
                                    <img width="115" height="115" class="round5"
                                        src="https://demo.smart-school.in/uploads/staff_images/1704266952-23057833365950cc83230d!2.jpg?1737123923"
                                        alt="No Image">

                                </div>

                                <div class="col-md-10">
                                    <div class="row">
                                        <table class="table table-bordered">
                                            <tbody>
                                                <tr>
                                                    <th style="background: #edf3f4">Name</th>
                                                    <td>
                                                        <a href="index.php?r=humanresource/staff_profile&id="
                                                            id="staffNameLink">
                                                            <span id="staff_name">N/A</span>
                                                        </a>
                                                    </td>
                                                    <th style="background: #edf3f4">Staff ID</th>
                                                    <td id="staff_id">N/A</td>
                                                </tr>
                                                <tr>
                                                    <th style="background: #edf3f4">Phone</th>
                                                    <td id="phone">N/A</td>
                                                    <th style="background: #edf3f4">Email</th>
                                                    <td id="email">N/A</td>
                                                </tr>
                                                <tr>
                                                    <th style="background: #edf3f4">EPF No.</th>
                                                    <td id="epfno">N/A</td>
                                                    <th style="background: #edf3f4">Role</th>
                                                    <td id="role_name">N/A</td>
                                                </tr>
                                                <tr>
                                                    <th style="background: #edf3f4">Department</th>
                                                    <td id="department_name">N/A</td>
                                                    <th style="background: #edf3f4">Designation</th>
                                                    <td id="designation_name">N/A</td>
                                                </tr>
                                            </tbody>

                                        </table>
                                    </div>
                                </div>

                            </div>
                            <!--./col-md-8-->
                            <div class="col-md-4 col-sm-12">
                                <div class="sfborder relative overvisible">

                                    <div class="padd-en-rtl33">
                                        <table class="table table-bordered">
                                            <tbody>
                                                <tr>
                                                    <th style="background: #edf3f4">Month</th>
                                                    <th><span data-toggle="tooltip" title="Present">P</span></th>
                                                    <th><span data-toggle="tooltip" title="Late">L</span>
                                                    </th>
                                                    <th><span data-toggle="tooltip" title="Absent">A</span></th>
                                                    <th><span data-toggle="tooltip" title="Half Day">F</span></th>
                                                    <th><span data-toggle="tooltip" title="Holiday">H</span></th>
                                                    <th><span data-toggle="tooltip" title="Approved Leave">V</span>
                                                    </th>
                                                </tr>
                                                <tr>
                                                    <th style="background: #edf3f4">February</td>
                                                    <td>0</td>
                                                    <td>0</td>
                                                    <td>0</td>
                                                    <td>0</td>
                                                    <td>0</td>
                                                    <td>0</td>
                                                </tr>
                                                <tr>
                                                    <th style="background: #edf3f4">January</td>
                                                    <td>2</td>
                                                    <td>0</td>
                                                    <td>1</td>
                                                    <td>0</td>
                                                    <td>0</td>
                                                    <td>0</td>
                                                </tr>
                                                <tr>
                                                    <th style="background: #edf3f4">December</td>
                                                    <td>4</td>
                                                    <td>2</td>
                                                    <td>0</td>
                                                    <td>0</td>
                                                    <td>0</td>
                                                    <td>0</td>
                                                </tr>
                                                <tr>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <!--./col-md-8-->
                            <div class="col-md-12">
                                <div
                                    style="background: #dadada; height: 1px; width: 100%; clear: both; margin-bottom: 10px;">
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /.box-body -->
                    <form class="form-horizontal" action="index.php?r=humanresource/generatepayroll" method="post"
                        style="pointer-events: none;" id="activeform">
                        <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />
                        <input type="hidden" name="save_payroll" value="true">
                        <input type="hidden" name="staff_role" id="staff_role" value="true" required>
                        <input type="hidden" name="staffs_id" id="staffs_id" value="true" required>
                        <input name="month" id="month" type="hidden">
                        <input name="year" id="year" type="hidden">
                        <input name="status" value="generated" type="hidden">
                        <input name="staff_payroll_id" id="staff_payroll_id" type="hidden">
                        <input name="staff_payroll" id="staff_payroll" type="hidden">

                        <input name="allowance_count" id="allowance_count" value="0" type="hidden">
                        <input name="decuction_count" id="deduction_count" value="0" type="hidden">

                        <div class="box-header">
                            <div class="row display-flex">
                                <div class="col-md-4 col-sm-4">
                                    <h3 class="box-title">Earning</h3>
                                    <button type="button" onclick="add_more()" class="plusign" autocomplete="off"><i
                                            class="fa fa-plus"></i></button>
                                    <div class="sameheight">
                                        <div class="feebox">
                                            <table class="table3" id="tableID">
                                                <tbody id="all_body">

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <!--./col-md-4-->
                                <div class="col-md-4 col-sm-4">
                                    <h3 class="box-title">Deduction</h3>
                                    <button type="button" onclick="add_more_deduction()" class="plusign"
                                        autocomplete="off"><i class="fa fa-plus"></i></button>
                                    <div class="sameheight">
                                        <div class="feebox">
                                            <table class="table3" id="tableID2">
                                                <tbody id="ded_body">

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <!--./col-md-4-->
                                <div class="col-md-4 col-sm-4">
                                    <h3 class="box-title">Payroll Summary (PKR)</h3>
                                    <button type="button" onclick="add_allowance()" class="plusign"
                                        autocomplete="off"><i class="fa fa-calculator"></i> Calculate</button>
                                    <div class="sameheight">
                                        <div class="payrollbox feebox">
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label">Basic Salary
                                                    <small>(Fixed)</small> </label>
                                                <div class="col-sm-8">
                                                    <input class="form-control" name="basic" value="0" id="basic"
                                                        type="text" onchange="assignUserToStaffInfo()">
                                                </div>
                                            </div>
                                            <!--./form-group-->
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label">Earning</label>
                                                <div class="col-sm-8">
                                                    <input class="form-control" name="total_allowance"
                                                        id="total_allowance" type="text">
                                                </div>
                                            </div>
                                            <!--./form-group-->
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label">Deduction</label>
                                                <div class="col-sm-8 deductiondred">
                                                    <input class="form-control" name="total_deduction"
                                                        id="total_deduction" type="text" style="color:#f50000">
                                                </div>
                                            </div>
                                            <!--./form-group-->
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label">Gross Salary</label>
                                                <div class="col-sm-8">
                                                    <input class="form-control" name="gross_salary" id="gross_salary"
                                                        value="0" type="text">
                                                </div>
                                            </div>
                                            <!--./form-group-->
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label">Tax <small>(%)</small></label>
                                                <div class="col-sm-8 deductiondred">
                                                    <input class="form-control" name="tax" id="tax" value="0"
                                                        type="text">
                                                </div>
                                            </div>
                                            <!--./form-group-->
                                            <hr>
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label">Net Salary</label>
                                                <div class="col-sm-8 net_green">
                                                    <input class="form-control greentest" name="net_salary"
                                                        id="net_salary" type="text">
                                                    <span class="text-danger" id="err"></span>

                                                </div>
                                            </div>
                                            <!--./form-group-->
                                        </div>
                                    </div>
                                </div>

                                <!-- Status Update Section (shown when payroll exists) -->
                                <div class="col-md-12" id="statusUpdateSection"
                                    style="display: none; margin-top: 20px; padding: 15px; background: #f5f5f5; border-radius: 5px;">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><strong>Current
                                                        Status:</strong></label>
                                                <div class="col-sm-8">
                                                    <span id="currentStatusDisplay" class="label"
                                                        style="font-size: 14px; padding: 6px 12px;"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><strong>Update
                                                        Status:</strong></label>
                                                <div class="col-sm-8">
                                                    <select class="form-control" id="payrollStatusSelect"
                                                        style="display: inline-block; width: auto;">
                                                        <!-- Options will be populated dynamically based on current status -->
                                                    </select>
                                                    <button type="button" class="btn btn-sm btn-primary"
                                                        onclick="updatePayrollStatus()" style="margin-left: 10px;">
                                                        <i class="ace-icon fa fa-save"></i> Update Status
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row" style="margin-top: 10px;">
                                        <div class="col-md-12">
                                            <div class="alert alert-info" style="margin-bottom: 0;">
                                                <i class="fa fa-info-circle"></i>
                                                <strong>Note:</strong> This payroll has already been generated. You can
                                                only update the status from Draft to Pending Approval. To modify payroll
                                                details, please unlock the payroll first.
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-10 col-sm-10 form-actions center"
                                    style="margin-left: 14px;margin-right: 14px;" id="saveButtonSection">
                                    <button type="submit" class="btn btn-sm btn-success">
                                        Save
                                        <i class="ace-icon fa fa-check "></i>
                                    </button>
                                </div>
                                <!--./col-md-12-->

                            </div>
                            <!--./row-->
                        </div>
                    </form>
                    <!--./box-header-->
                </div>
            </div>
        </div>
    </div>
</div>
<!-- jQuery CDN -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
const staffList = <?php echo json_encode($staff_list); ?>;
let staffInfo = {};
let isPayrollUnlocked = false; // Track if payroll has been unlocked

assignUserToStaffInfo();


function assignUserToStaffInfo() {
    // Reset unlock flag when user/role/month/year changes
    isPayrollUnlocked = false;

    var userId = document.getElementById('user').value;
    var roleId = document.getElementById('role').value;
    var year = document.getElementById('attendanceYear').value;
    var month = document.getElementById('attendanceMonth').value;

    document.getElementById('month').value = month || null;
    document.getElementById('year').value = year || null;

    var selectedRole = staffList.find(role => role.id == roleId);
    let staffInfo = {}; // Initialize staffInfo

    if (selectedRole && selectedRole.users && selectedRole.users.length > 0) {
        selectedRole.users.forEach(function(user) {
            if (user.staff_id === userId) {
                staffInfo = user;
            }
        });
    }

    // Update other fields with staff details (if available)
    if (staffInfo.staff_name) {
        document.getElementById('staff_name').textContent = staffInfo.staff_name || 'N/A';
        document.getElementById('staffNameLink').setAttribute('href',
            `index.php?r=humanresource/staff_profile&id=${staffInfo.staff_id}`);
        document.getElementById('staff_id').textContent = staffInfo.staff_id || 'N/A';
        document.getElementById('phone').textContent = staffInfo.phone || 'N/A';
        document.getElementById('email').textContent = staffInfo.email || 'N/A';
        document.getElementById('epfno').textContent = staffInfo.epfno || 'N/A';
        document.getElementById('staff_payroll').value = staffInfo.payroll_id || '';
        document.getElementById('role_name').textContent = staffInfo.role_name || 'N/A';
        document.getElementById('department_name').textContent = staffInfo.department_name || 'N/A';
        document.getElementById('designation_name').textContent = staffInfo.designation_name || 'N/A';
        document.getElementById('basic').value = staffInfo.basic_salary || '0.0';
    } else {
        resetFields();
        return;
    }

    document.getElementById('staff_role').value = roleId || null;
    document.getElementById('staffs_id').value = userId || null;

    // Check if payroll exists for this staff/month/year combination
    if (userId && month && year) {
        checkExistingPayroll(userId, month, year);
    } else {
        // No month/year selected, use old logic
        if (staffInfo.staff_payroll) {
            loadPayrollData(staffInfo.staff_payroll, true);
        } else {
            resetFields();
            setFormEditable(true);
        }
    }
}

function checkExistingPayroll(staffId, month, year) {

    $.ajax({
        url: 'index.php?r=humanresource/getpayrollbymonthyear',
        type: 'POST',
        data: {
            _csrf: '<?= Yii::$app->request->getCsrfToken() ?>',
            staff_id: staffId,
            month: month,
            year: year
        },
        dataType: 'json',
        success: function(response) {
            if (response.success && response.payroll) {
                // Payroll exists - check if unlocked
                if (isPayrollUnlocked) {
                    // Unlocked - show in editable mode
                    loadPayrollData(response.payroll, true);
                    hideStatusUpdateSection();
                } else {
                    // Locked - show in read-only mode
                    loadPayrollData(response.payroll, false);
                    showStatusUpdateSection(response.payroll);
                }
            } else {
                // No payroll exists - allow editing
                isPayrollUnlocked = false; // Reset flag
                resetFields();
                setFormEditable(true);
                hideStatusUpdateSection();
            }
        },
        error: function() {
            // On error, allow editing
            setFormEditable(true);
            hideStatusUpdateSection();
        }
    });
}

function loadPayrollData(payroll, isEditable) {
    document.getElementById('basic').value = payroll.basic_salary || '0';
    document.getElementById('total_allowance').value = payroll.total_allowance || '0';
    document.getElementById('total_deduction').value = payroll.total_deduction || '0';
    document.getElementById('gross_salary').value = payroll.gross_salary || '0';
    document.getElementById('tax').value = payroll.tax || '0';
    document.getElementById('net_salary').value = payroll.net_salary || '0';
    document.getElementById('staff_payroll_id').value = payroll.payroll_id || '';

    // Clear existing rows
    document.getElementById('all_body').innerHTML = '';
    document.getElementById('ded_body').innerHTML = '';

    // Add allowances to the table
    if (payroll.payroll_allowances && payroll.payroll_allowances.length > 0) {
        payroll.payroll_allowances.forEach(function(allowance) {
            add_more_readonly(allowance.allowance_id, allowance.type, allowance.amount, isEditable);
        });
    }

    // Add deductions to the table
    if (payroll.payroll_deductions && payroll.payroll_deductions.length > 0) {
        payroll.payroll_deductions.forEach(function(deduction) {
            add_more_deduction_readonly(deduction.deduction_id, deduction.type, deduction.amount, isEditable);
        });
    }

    setFormEditable(isEditable);

    // Show "Send for Approval" button if status is Draft (regardless of editable state)
    var sendForApprovalBtn = document.getElementById('sendForApprovalBtn');
    var payrollStatus = (payroll.status || '').toString().trim();
    if (sendForApprovalBtn && payrollStatus.toLowerCase() === 'draft') {
        sendForApprovalBtn.style.display = 'inline-block';
    } else if (sendForApprovalBtn) {
        sendForApprovalBtn.style.display = 'none';
    }
}

function setFormEditable(isEditable) {
    var form = document.getElementById('activeform');
    if (isEditable) {
        form.style.pointerEvents = 'auto';
        document.getElementById('saveButtonSection').style.display = 'block';
    } else {
        form.style.pointerEvents = 'none';
        document.getElementById('saveButtonSection').style.display = 'none';
    }

    // Make all input fields read-only
    var inputs = form.querySelectorAll('input[type="text"], input[type="number"]');
    inputs.forEach(function(input) {
        input.readOnly = !isEditable;
        if (!isEditable) {
            input.style.backgroundColor = '#f5f5f5';
            input.style.cursor = 'not-allowed';
        } else {
            input.style.backgroundColor = '';
            input.style.cursor = '';
        }
    });

    // Disable/enable buttons
    var buttons = form.querySelectorAll('button[type="button"]');
    buttons.forEach(function(button) {
        if (button.id !== 'statusUpdateBtn') {
            button.disabled = !isEditable;
        }
    });
}

function showStatusUpdateSection(payroll) {
    var statusSection = document.getElementById('statusUpdateSection');
    var statusDisplay = document.getElementById('currentStatusDisplay');
    var statusSelect = document.getElementById('payrollStatusSelect');
    var unlockBtn = document.getElementById('unlockPayrollBtn');
    var sendForApprovalBtn = document.getElementById('sendForApprovalBtn');

    statusSection.style.display = 'block';

    // Update status display with appropriate color
    var status = (payroll.status || 'Draft').toString().trim();
    statusDisplay.textContent = status;
    statusDisplay.className = 'label';

    // Set color based on status
    var statusLower = status.toLowerCase();
    if (statusLower === 'approved' || statusLower === 'paid') {
        statusDisplay.classList.add('label-success');
    } else if (statusLower === 'pending approval') {
        statusDisplay.classList.add('label-warning');
    } else if (statusLower === 'rejected') {
        statusDisplay.classList.add('label-danger');
    } else {
        statusDisplay.classList.add('label-info');
    }

    // Show/hide buttons based on status
    if (statusLower === 'draft') {
        // Show "Send for Approval" button for Draft status
        if (sendForApprovalBtn) {
            sendForApprovalBtn.style.display = 'inline-block';
        }
        // Show unlock button
        if (unlockBtn) {
            unlockBtn.style.display = 'inline-block';
        }
    } else {
        // Hide "Send for Approval" button for non-Draft statuses
        if (sendForApprovalBtn) {
            sendForApprovalBtn.style.display = 'none';
        }
        // Show unlock button for other statuses (if needed)
        if (unlockBtn) {
            unlockBtn.style.display = 'inline-block';
        }
    }

    // Populate status dropdown based on current status
    statusSelect.innerHTML = '';

    // Only allow status change from Draft to Pending Approval
    if (statusLower === 'draft') {
        statusSelect.innerHTML =
            '<option value="Draft" selected>Draft</option><option value="Pending Approval">Pending Approval</option>';
        statusSelect.value = 'Draft';
    } else {
        // For other statuses, only show current status (no changes allowed)
        statusSelect.innerHTML = '<option value="' + status + '" selected>' + status + '</option>';
        statusSelect.disabled = true;
        statusSelect.title = 'Status cannot be changed from ' + status;
    }
}

function hideStatusUpdateSection() {
    document.getElementById('statusUpdateSection').style.display = 'none';
    var unlockBtn = document.getElementById('unlockPayrollBtn');
    var sendForApprovalBtn = document.getElementById('sendForApprovalBtn');
    if (unlockBtn) {
        unlockBtn.style.display = 'none';
    }
    if (sendForApprovalBtn) {
        sendForApprovalBtn.style.display = 'none';
    }
}

function updatePayrollStatus() {
    var payrollId = document.getElementById('staff_payroll_id').value;
    var statusSelect = document.getElementById('payrollStatusSelect');
    var status = statusSelect.value;

    // Get current status from the display label
    var currentStatusDisplay = document.getElementById('currentStatusDisplay');
    var currentStatus = currentStatusDisplay ? currentStatusDisplay.textContent.trim() : '';

    if (!payrollId) {
        Swal.fire('Error', 'Payroll ID not found', 'error');
        return;
    }

    // Validate: Only allow Draft -> Pending Approval
    if (currentStatus === 'Draft' && status === 'Pending Approval') {
        // This is allowed - proceed
    } else if (status === currentStatus) {
        Swal.fire('Info', 'Status is already set to ' + status, 'info');
        return;
    } else {
        Swal.fire('Error', 'You can only change status from Draft to Pending Approval. Current status: ' +
            currentStatus, 'error');
        return;
    }

    Swal.fire({
        title: 'Update Status?',
        text: 'Are you sure you want to update the payroll status to "' + status + '"?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, Update',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#28a745'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: 'index.php?r=humanresource/updatepayrollstatus',
                type: 'POST',
                data: {
                    _csrf: '<?= Yii::$app->request->getCsrfToken() ?>',
                    payroll_id: payrollId,
                    status: status,
                    remarks: ''
                },
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response || 'Status updated successfully!',
                        timer: 2000,
                        showConfirmButton: false
                    });
                    // Refresh the payroll data
                    var userId = document.getElementById('user').value;
                    var month = document.getElementById('attendanceMonth').value;
                    var year = document.getElementById('attendanceYear').value;
                    if (userId && month && year) {
                        checkExistingPayroll(userId, month, year);
                    }
                },
                error: function(xhr) {
                    Swal.fire('Error', xhr.responseText || 'Failed to update status', 'error');
                }
            });
        }
    });
}

function sendPayrollForApproval() {
    var payrollId = document.getElementById('staff_payroll_id').value;
    var userId = document.getElementById('user').value;
    var month = document.getElementById('attendanceMonth').value;
    var year = document.getElementById('attendanceYear').value;

    if (!payrollId) {
        Swal.fire('Error', 'Payroll ID not found. Please save the payroll first.', 'error');
        return;
    }

    // Get current status from the display label
    var currentStatusDisplay = document.getElementById('currentStatusDisplay');
    var currentStatus = currentStatusDisplay ? currentStatusDisplay.textContent.trim() : '';
    var currentStatusLower = currentStatus.toLowerCase();

    // Validate: Only allow Draft -> Pending Approval
    if (currentStatusLower !== 'draft') {
        Swal.fire('Error', 'Only Draft payrolls can be sent for approval. Current status: ' + currentStatus, 'error');
        return;
    }

    Swal.fire({
        title: 'Send for Approval?',
        text: 'Are you sure you want to send this payroll for approval? The status will be changed from Draft to Pending Approval.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, Send for Approval',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#28a745'
    }).then((result) => {
        if (result.isConfirmed) {
            // Show loading
            Swal.fire({
                title: 'Sending...',
                html: 'Please wait while we send the payroll for approval...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: 'index.php?r=humanresource/updatepayrollstatus',
                type: 'POST',
                data: {
                    _csrf: '<?= Yii::$app->request->getCsrfToken() ?>',
                    payroll_id: payrollId,
                    status: 'Pending Approval',
                    remarks: 'Sent for approval from Generate Payroll page'
                },
                success: function(response) {
                    // Hide the button immediately since status will change to Pending Approval
                    var sendForApprovalBtn = document.getElementById('sendForApprovalBtn');
                    if (sendForApprovalBtn) {
                        sendForApprovalBtn.style.display = 'none';
                    }

                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response || 'Payroll sent for approval successfully!',
                        timer: 2000,
                        showConfirmButton: true
                    }).then(() => {
                        // Refresh the payroll data to show updated status
                        if (userId && month && year) {
                            checkExistingPayroll(userId, month, year);
                        }
                    });
                },
                error: function(xhr) {
                    let errorMsg = 'Unknown error';
                    try {
                        if (xhr.responseText) {
                            errorMsg = xhr.responseText.substring(0, 200);
                        }
                    } catch (e) {
                        errorMsg = xhr.responseText || 'Failed to send for approval';
                    }
                    Swal.fire('Error', errorMsg, 'error');
                }
            });
        }
    });
}

function unlockPayrollForEdit() {
    var payrollId = document.getElementById('staff_payroll_id').value;
    var userId = document.getElementById('user').value;
    var month = document.getElementById('attendanceMonth').value;
    var year = document.getElementById('attendanceYear').value;

    if (!payrollId) {
        Swal.fire('Error', 'Payroll ID not found', 'error');
        return;
    }

    Swal.fire({
        title: 'Unlock Payroll for Editing?',
        html: '<p>Are you sure you want to unlock this payroll for editing?</p>' +
            '<p class="text-warning"><strong>Warning:</strong> This action will be logged and you will be able to modify payroll details.</p>',
        icon: 'warning',
        input: 'textarea',
        inputLabel: 'Reason for Unlock (required)',
        inputPlaceholder: 'Please provide a reason for unlocking this payroll...',
        inputAttributes: {
            required: true
        },
        showCancelButton: true,
        confirmButtonText: 'Yes, Unlock',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#f0ad4e',
        preConfirm: (reason) => {
            if (!reason || reason.trim() === '') {
                Swal.showValidationMessage('Please provide a reason for unlocking');
                return false;
            }
            return reason.trim();
        }
    }).then((result) => {
        if (result.isConfirmed) {
            // Show loading
            Swal.fire({
                title: 'Unlocking...',
                html: 'Please wait while we unlock the payroll...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: 'index.php?r=humanresource/unlockpayroll',
                type: 'POST',
                data: {
                    _csrf: '<?= Yii::$app->request->getCsrfToken() ?>',
                    payroll_id: payrollId,
                    staff_id: userId,
                    month: month,
                    year: year,
                    reason: result.value
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Unlocked!',
                            text: response.message ||
                                'Payroll unlocked successfully. You can now edit the payroll details.',
                            timer: 3000,
                            showConfirmButton: true
                        }).then(() => {
                            // Set unlock flag
                            isPayrollUnlocked = true;

                            // Make form editable immediately
                            setFormEditable(true);

                            // Hide unlock button and status section
                            var unlockBtn = document.getElementById('unlockPayrollBtn');
                            if (unlockBtn) {
                                unlockBtn.style.display = 'none';
                            }
                            hideStatusUpdateSection();

                            // Reload payroll data to refresh display (but keep it editable)
                            if (userId && month && year) {
                                // Load payroll data but keep it editable
                                $.ajax({
                                    url: 'index.php?r=humanresource/getpayrollbymonthyear',
                                    type: 'POST',
                                    data: {
                                        _csrf: '<?= Yii::$app->request->getCsrfToken() ?>',
                                        staff_id: userId,
                                        month: month,
                                        year: year
                                    },
                                    dataType: 'json',
                                    success: function(response) {
                                        if (response.success && response
                                            .payroll) {
                                            loadPayrollData(response.payroll,
                                                true); // true = editable
                                        }
                                    }
                                });
                            }
                        });
                    } else {
                        Swal.fire('Error', response.message || 'Failed to unlock payroll', 'error');
                    }
                },
                error: function(xhr) {
                    let errorMsg = 'Unknown error';
                    try {
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMsg = xhr.responseJSON.message;
                        } else if (xhr.responseText) {
                            errorMsg = xhr.responseText.substring(0, 200);
                        }
                    } catch (e) {
                        errorMsg = xhr.responseText || 'Failed to unlock payroll';
                    }
                    Swal.fire('Error', errorMsg, 'error');
                }
            });
        }
    });
}

function resetFields() {
    // Reset unlock flag
    isPayrollUnlocked = false;

    // Reset all fields to null or default values
    document.getElementById('basic').value = '';
    document.getElementById('total_allowance').value = '';
    document.getElementById('total_deduction').value = '';
    document.getElementById('gross_salary').value = '';
    document.getElementById('tax').value = '';
    document.getElementById('net_salary').value = '';
    document.getElementById('staff_payroll_id').value = '';

    // Clear allowances table
    var allowanceTable = document.getElementById('tableID');
    allowanceTable.querySelectorAll('tr:not(:first-child)').forEach(row => row.remove());

    // Clear deductions table
    var deductionTable = document.getElementById('tableID2');
    deductionTable.querySelectorAll('tr:not(:first-child)').forEach(row => row.remove());

    // Reset the staff details
    document.getElementById('staff_name').textContent = 'N/A';
    document.getElementById('staffNameLink').setAttribute('href', '#');
    document.getElementById('staff_id').textContent = 'N/A';
    document.getElementById('phone').textContent = 'N/A';
    document.getElementById('email').textContent = 'N/A';
    document.getElementById('epfno').textContent = 'N/A';
    document.getElementById('role_name').textContent = 'N/A';
    document.getElementById('department_name').textContent = 'N/A';
    document.getElementById('designation_name').textContent = 'N/A';
    document.getElementById('basic').value = '0.0';
    document.getElementById('activeform').style.pointerEvents = 'none';

    // Hide status update section
    hideStatusUpdateSection();
}

function add_more(id, type, value) {
    add_more_readonly(id, type, value, true);
}

function add_more_readonly(id, type, value, isEditable) {
    id = id === undefined ? '' : id;
    type = type === undefined ? '' : type;
    value = value === undefined ? '' : value;
    var prev_count = parseInt(document.getElementById("allowance_count").value);

    var table = document.getElementById("tableID");
    var table_len = table.rows.length;
    var row = table.insertRow(table_len);
    row.id = 'row' + table_len;

    var readonlyAttr = isEditable ? '' : 'readonly';
    var readonlyStyle = isEditable ? '' : 'background-color: #f5f5f5; cursor: not-allowed;';
    var deleteButton = isEditable ?
        `<button type='button' onclick='delete_row(${table_len})' class='closebtn'><i class='fa fa-remove'></i></button>` :
        '';

    row.innerHTML = `
        <td><input type='hidden' id='allowance_prev_id${prev_count}' name='allowance_prev_id${prev_count}' value='${id}' />
            <input type='text' class='form-control' id='allowance_type${prev_count}' name='allowance_type${prev_count}' value='${type}' placeholder='Type' ${readonlyAttr} style='${readonlyStyle}'></td>
        <td><input type='text' class='form-control' id='allowance_amount${prev_count}' name='allowance_amount${prev_count}' value='${value}' ${readonlyAttr} style='${readonlyStyle}'></td>
        <td>${deleteButton}</td>
    `;
    prev_count++;
    document.getElementById("allowance_count").value = prev_count;
}

function delete_row(rowIndex) {
    var table = document.getElementById("tableID");
    table.deleteRow(rowIndex);
    var prev_count = parseInt(document.getElementById("allowance_count").value);
    prev_count--;
    document.getElementById("allowance_count").value = prev_count;
}

function add_more_deduction(id, type, value) {
    add_more_deduction_readonly(id, type, value, true);
}

function add_more_deduction_readonly(id, type, value, isEditable) {
    id = id === undefined ? '' : id;
    type = type === undefined ? '' : type;
    value = value === undefined ? '' : value;

    var prev_count = parseInt(document.getElementById("deduction_count").value);

    var table = document.getElementById("tableID2");
    var table_len = table.rows.length;
    var row = table.insertRow(table_len);
    row.id = 'deduction_row' + table_len;

    var readonlyAttr = isEditable ? '' : 'readonly';
    var readonlyStyle = isEditable ? '' : 'background-color: #f5f5f5; cursor: not-allowed;';
    var deleteButton = isEditable ?
        `<button type='button' onclick='delete_deduction_row(${table_len})' class='closebtn'><i class='fa fa-remove'></i></button>` :
        '';

    row.innerHTML = `
        <td><input type='hidden' name='deduction_prev_id${prev_count}' id='deduction_prev_id${prev_count}'  value='${id}' />
            <input type='text' class='form-control' name='deduction_type${prev_count}' id='deduction_type${prev_count}' value='${type}' placeholder='Type' ${readonlyAttr} style='${readonlyStyle}'></td>
        <td><input type='text' class='form-control' name='deduction_amount${prev_count}' id='deduction_amount${prev_count}' value='${value}' ${readonlyAttr} style='${readonlyStyle}'></td>
        <td>${deleteButton}</td>
    `;
    prev_count++;
    document.getElementById("deduction_count").value = prev_count;
}

function delete_deduction_row(rowIndex) {
    var table = document.getElementById("tableID2");
    table.deleteRow(rowIndex);
    var prev_count = parseInt(document.getElementById("deduction_count").value);
    prev_count--;
    document.getElementById("deduction_count").value = prev_count;
}

function updateUsers() {
    var roleId = document.getElementById('role').value;
    var userDropdownContainer = document.querySelector('#user').closest('.widget-toolbar');
    var userDropdown = document.getElementById('user');

    if (!roleId) {
        userDropdownContainer.style.display = 'none';
        return;
    }

    userDropdownContainer.style.display = 'block';
    userDropdown.innerHTML = '<option value="">Select User</option>';

    var selectedRole = staffList.find(role => role.id == roleId);

    if (selectedRole && selectedRole.users && selectedRole.users.length > 0) {
        selectedRole.users.forEach(function(user) {
            if (user.staff_id && user.staff_name) {
                var option = document.createElement('option');
                option.value = user.staff_id;
                option.textContent = user.staff_name;
                userDropdown.appendChild(option);
            }
        });
    }
}

// Add event listeners for month/year changes
$(document).ready(function() {
    $('#attendanceMonth, #attendanceYear').on('change', function() {
        // Reset unlock flag when month/year changes
        isPayrollUnlocked = false;

        var userId = document.getElementById('user').value;
        var month = document.getElementById('attendanceMonth').value;
        var year = document.getElementById('attendanceYear').value;

        if (userId && month && year) {
            checkExistingPayroll(userId, month, year);
        } else {
            hideStatusUpdateSection();
            setFormEditable(true);
        }
    });
});

function add_allowance() {
    // Reset values
    $("#net_salary").val('');
    $("#gross_salary").val('');

    var basic_pay = parseFloat($("#basic").val());

    // Proceed only if basic pay is greater than 0
    if (basic_pay > 0) {

        var total_allowance = 0;
        var total_deduction = 0;

        var allowance_count = parseInt(document.getElementById("allowance_count").value);
        var allowance_counter = 0;
        while (allowance_counter < allowance_count) {
            var inp = document.getElementById('allowance_amount' + allowance_counter).value;

            var inpvalue = inp === '' ? 0 : parseFloat(inp);
            total_allowance += inpvalue;
            allowance_counter++;

        }



        var deduction_count = parseInt(document.getElementById("deduction_count").value);
        var deduction_counter = 0;
        while (deduction_counter < deduction_count) {
            var inpd = document.getElementById('deduction_amount' + deduction_counter).value;
            var inpdvalue = inpd === '' ? 0 : parseFloat(inpd);
            total_deduction += inpdvalue;
            deduction_counter++;

        }


        // Calculate gross salary
        var gross_salary = basic_pay + total_allowance - total_deduction;

        // Handle tax (get value, default to 0 if empty)
        var tax_percentage = $("#tax").val() === '' ? 0 : parseFloat($("#tax").val());

        // Calculate net salary after tax on gross salary
        var net_salary = gross_salary * (1 - tax_percentage / 100);

        // Update UI with calculated values
        $("#total_allowance").val(total_allowance.toFixed(2));
        $("#total_deduction").val(total_deduction.toFixed(2));
        $("#total_allow").html(total_allowance.toFixed(2));
        $("#total_deduc").html(total_deduction.toFixed(2));
        $("#gross_salary").val(gross_salary.toFixed(2));
        $("#net_salary").val(net_salary.toFixed(2));
    }
}
</script>