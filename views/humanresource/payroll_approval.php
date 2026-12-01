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
$selected_year = $filter['year'] ?? date('Y');
$selected_month = $filter['month'] ?? date('m');
$selected_role = $filter['role_id'] ?? '';
$selected_dept = $filter['department_id'] ?? '';
$selected_status = $filter['status'] ?? 'Pending Approval';
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    .infobox {
        display: inline-block;
        border: 1px solid #E3E3E3;
        padding: 8px 10px 9px;
        text-align: center;
        background-color: #FFF;
        min-width: 80px;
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

    /* Breadcrumb Chip Styles */
    .breadcrumb .active .label {
        display: inline-block;
        vertical-align: middle;
        font-weight: 500;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
        transition: all 0.2s ease;
    }

    .breadcrumb .active .label:hover {
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.15);
        transform: translateY(-1px);
    }

    .breadcrumb .active .label i {
        margin-right: 4px;
    }

    /* Row Selection Styles */
    .payroll-row-selectable {
        transition: background-color 0.2s ease;
    }

    .payroll-row-selectable:hover {
        background-color: #f0f8ff !important;
    }

    .payroll-row.selected {
        background-color: #e3f2fd !important;
        border-left: 3px solid #2196F3;
    }

    .payroll-row.selected:hover {
        background-color: #bbdefb !important;
    }

    .payroll-checkbox {
        cursor: pointer;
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
                <li>
                    <a href="index.php?r=humanresource/payroll">Payroll</a>
                </li>
                <li class="active">
                    Payroll Approval
                    <?php if (!empty($approval_configs)): ?>
                        <span style="margin-left: 10px;">
                            <?php if ($has_all_departments): ?>
                                <?php
                                // Get the role name from the first config (all should have same role)
                                $role_name = $approval_configs[0]['role_name'] ?? 'Approver';
                                ?>
                                <span class="label label-success"
                                    style="font-size: 11px; padding: 4px 8px; border-radius: 3px; margin-right: 5px;">
                                    <i class="ace-icon fa fa-check-circle"></i> All Departments
                                </span>
                                <span class="label label-primary"
                                    style="font-size: 11px; padding: 4px 8px; border-radius: 3px;">
                                    <i class="ace-icon fa fa-user"></i> <?= htmlspecialchars($role_name) ?>
                                </span>
                            <?php else: ?>
                                <?php foreach ($approval_configs as $config): ?>
                                    <span class="label label-info"
                                        style="font-size: 11px; padding: 4px 8px; border-radius: 3px; margin-right: 5px;">
                                        <i class="ace-icon fa fa-building"></i>
                                        <?= htmlspecialchars($config['department_name'] ?? 'All Departments') ?>
                                    </span>
                                    <span class="label label-primary"
                                        style="font-size: 11px; padding: 4px 8px; border-radius: 3px; margin-right: 5px;">
                                        <i class="ace-icon fa fa-user"></i>
                                        <?= htmlspecialchars($config['role_name'] ?? 'Approver') ?>
                                    </span>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </span>
                    <?php endif; ?>
                </li>
            </ul>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-xs-12">

                    <div class="widget-main padding-8">
                        <?php if (empty($approval_configs)): ?>
                            <div class="alert alert-warning">
                                <i class="fa fa-exclamation-triangle"></i>
                                <strong>No Approval Permissions!</strong>
                                You don't have any approval permissions configured.
                                Please contact administrator to set up approval configuration before you can approve
                                payrolls.
                            </div>
                        <?php else: ?>
                            <form method="POST" id="approvalFilterForm" onsubmit="return false;">
                                <input type="hidden" name="incoming" value="true">
                                <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>">
                                <div class="row">
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Role</label>
                                            <select name="role_id" class="form-control">
                                                <option value="">All Roles</option>
                                                <?php foreach ($roles as $role): ?>
                                                    <option value="<?= $role['id'] ?>"
                                                        <?= $selected_role == $role['id'] ? 'selected' : '' ?>>
                                                        <?= htmlspecialchars($role['name']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Department</label>
                                            <select name="department_id" class="form-control">
                                                <option value="">All Departments</option>
                                                <?php foreach ($departments as $dept): ?>
                                                    <option value="<?= $dept['department_id'] ?>"
                                                        <?= $selected_dept == $dept['department_id'] ? 'selected' : '' ?>>
                                                        <?= htmlspecialchars($dept['department_name']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Month</label>
                                            <select name="month" class="form-control" required>
                                                <option value="">Select Month</option>
                                                <?php foreach ($months as $num => $name): ?>
                                                    <option value="<?= $num ?>"
                                                        <?= $selected_month == $num ? 'selected' : '' ?>>
                                                        <?= $name ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Year</label>
                                            <select name="year" class="form-control" required>
                                                <option value="">Select Year</option>
                                                <?php
                                                $currentYear = date('Y');
                                                for ($year = $currentYear - 2; $year <= $currentYear + 1; $year++):
                                                ?>
                                                    <option value="<?= $year ?>"
                                                        <?= $selected_year == $year ? 'selected' : '' ?>>
                                                        <?= $year ?>
                                                    </option>
                                                <?php endfor; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Status</label>
                                            <select name="status" class="form-control" disabled>
                                                <option value="Pending Approval, Approved, Rejected" selected>
                                                    All Approval Statuses
                                                </option>
                                            </select>
                                            <small class="text-muted">
                                                <i class="fa fa-info-circle"></i> Showing: Pending Approval,
                                                Approved, and Rejected
                                            </small>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>&nbsp;</label>
                                            <button type="button" class="btn btn-primary btn-block" id="searchBtn"
                                                onclick="searchPayrollApprovals(event);">
                                                <i class="ace-icon fa fa-search"></i> Search
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        <?php endif; ?>
                    </div>


                    <!-- Payroll List -->
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat">
                            <h4 class="widget-title">
                                <i class="ace-icon fa fa-list"></i>
                                Payrolls for Approval
                            </h4>
                            <div class="widget-toolbar" id="bulkActionButtons" style="display: none;">
                                <button type="button" class="btn btn-sm btn-success" id="approveAllBtn"
                                    onclick="bulkApproveReject('Approved')" title="Approve Selected Payrolls">
                                    <i class="ace-icon fa fa-check"></i> Approve All
                                </button>
                                <button type="button" class="btn btn-sm btn-danger" id="rejectAllBtn"
                                    onclick="bulkApproveReject('Rejected')" title="Reject Selected Payrolls">
                                    <i class="ace-icon fa fa-times"></i> Reject All
                                </button>
                            </div>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main no-padding" id="payrollListContainer">
                                <?php if (empty($payrolls)): ?>
                                    <div class="text-center" style="padding: 40px;">
                                        <i class="ace-icon fa fa-inbox fa-3x" style="color: #ccc; margin-bottom: 15px;"></i>
                                        <h4 style="color: #999;">No Payrolls Found</h4>
                                        <p>No payrolls match your search criteria or you don't have any pending approvals.
                                        </p>
                                    </div>
                                <?php else: ?>
                                    <?php
                                    // Calculate allowed department IDs for permission check
                                    $allowed_department_ids = [];
                                    if (!$has_all_departments) {
                                        foreach ($approval_configs as $config) {
                                            if ($config['department_id'] > 0) {
                                                $allowed_department_ids[] = $config['department_id'];
                                            }
                                        }
                                    }
                                    ?>
                                    <?php include '_payroll_approval_list.php'; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Search Payroll Approvals via AJAX
    function searchPayrollApprovals(event) {
        // Prevent any default behavior
        if (event) {
            event.preventDefault();
            event.stopPropagation();
        }

        const form = document.getElementById('approvalFilterForm');
        if (!form) {
            console.error('Form not found');
            return false;
        }

        const formData = new FormData(form);

        // Get CSRF token
        const csrfInput = form.querySelector('input[name="_csrf"]');
        const csrfTokenValue = (csrfInput && csrfInput.value) ? csrfInput.value :
            '<?= Yii::$app->request->getCsrfToken() ?>';

        // Ensure CSRF token is in form data
        if (!formData.has('_csrf')) {
            formData.append('_csrf', csrfTokenValue);
        }

        const searchBtn = document.getElementById('searchBtn');
        const originalBtnText = searchBtn.innerHTML;

        // Show loading state
        searchBtn.disabled = true;
        searchBtn.innerHTML = '<i class="ace-icon fa fa-spinner fa-spin"></i> Searching...';

        // Show loading in container
        const container = document.getElementById('payrollListContainer');
        if (!container) {
            console.error('Container not found');
            searchBtn.disabled = false;
            searchBtn.innerHTML = originalBtnText;
            return false;
        }

        container.innerHTML =
            '<div class="text-center" style="padding: 40px;"><i class="ace-icon fa fa-spinner fa-spin fa-3x" style="color: #6FB3E0;"></i><br><p>Loading...</p></div>';

        $.ajax({
            url: 'index.php?r=humanresource/payrollapproval',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-Token': csrfTokenValue
            },
            success: function(response) {
                // The response is the partial view content
                if (container) {
                    container.innerHTML = response;
                }

                if (searchBtn) {
                    searchBtn.disabled = false;
                    searchBtn.innerHTML = originalBtnText;
                }
            },
            error: function(xhr) {
                console.error('AJAX Error:', xhr);
                if (container) {
                    let errorMsg = 'Unknown error';
                    try {
                        if (xhr.responseText) {
                            // Try to extract error message
                            const parser = new DOMParser();
                            const doc = parser.parseFromString(xhr.responseText, 'text/html');
                            const errorDiv = doc.querySelector('.error-summary, .alert-danger, h1');
                            errorMsg = errorDiv ? errorDiv.textContent : xhr.responseText.substring(0, 200);
                        }
                    } catch (e) {
                        errorMsg = xhr.responseText || xhr.statusText || 'Unknown error';
                    }

                    container.innerHTML =
                        '<div class="alert alert-danger" style="margin: 20px;"><i class="fa fa-exclamation-triangle"></i> Error loading payrolls: ' +
                        errorMsg + '</div>';
                }

                if (searchBtn) {
                    searchBtn.disabled = false;
                    searchBtn.innerHTML = originalBtnText;
                }
            }
        });

        return false; // Prevent form submission
    }

    // Also handle form submission via Enter key
    $(document).ready(function() {
        $('#approvalFilterForm').on('submit', function(e) {
            e.preventDefault();
            e.stopPropagation();
            searchPayrollApprovals(e);
            return false;
        });

        // Handle Enter key in form fields
        $('#approvalFilterForm input, #approvalFilterForm select').on('keypress', function(e) {
            if (e.which === 13) { // Enter key
                e.preventDefault();
                searchPayrollApprovals(e);
                return false;
            }
        });
    });

    // Toggle payroll row selection
    function togglePayrollSelection(element, payrollId) {
        let row, checkbox;

        if (element.tagName === 'INPUT' || element.tagName === 'input') {
            // Element is a checkbox
            checkbox = element;
            row = checkbox.closest('tr');
        } else {
            // Element is a row
            row = element.closest ? element.closest('tr') : element;
            checkbox = row.querySelector('.payroll-checkbox');
        }

        if (!checkbox || !row) {
            return;
        }

        // Toggle checkbox state
        checkbox.checked = !checkbox.checked;

        // Update row visual state
        if (checkbox.checked) {
            row.classList.add('selected');
        } else {
            row.classList.remove('selected');
        }

        updateBulkActionButtons();
    }

    // Update bulk action buttons visibility
    function updateBulkActionButtons() {
        const selectedCheckboxes = document.querySelectorAll('.payroll-checkbox:checked');
        const bulkButtons = document.getElementById('bulkActionButtons');

        if (bulkButtons) {
            if (selectedCheckboxes.length > 0) {
                bulkButtons.style.display = 'block';
            } else {
                bulkButtons.style.display = 'none';
            }
        }
    }

    // Select/Deselect all payrolls
    $(document).ready(function() {
        $('#selectAllPayrolls').on('change', function() {
            const isChecked = $(this).is(':checked');
            $('.payroll-checkbox').each(function() {
                $(this).prop('checked', isChecked);
                const row = $(this).closest('tr');
                if (isChecked) {
                    row.addClass('selected');
                } else {
                    row.removeClass('selected');
                }
            });
            updateBulkActionButtons();
        });

        // Update select all checkbox when individual checkboxes change
        $(document).on('change', '.payroll-checkbox', function() {
            const totalCheckboxes = $('.payroll-checkbox').length;
            const checkedCheckboxes = $('.payroll-checkbox:checked').length;
            $('#selectAllPayrolls').prop('checked', totalCheckboxes > 0 && totalCheckboxes ===
                checkedCheckboxes);
            updateBulkActionButtons();
        });
    });

    // Bulk Approve or Reject Payrolls
    function bulkApproveReject(status) {
        const selectedCheckboxes = document.querySelectorAll('.payroll-checkbox:checked');

        if (selectedCheckboxes.length === 0) {
            Swal.fire('Info', 'Please select at least one payroll to ' + (status === 'Approved' ? 'approve' : 'reject') +
                '.', 'info');
            return;
        }

        const payrollIds = Array.from(selectedCheckboxes).map(cb => parseInt(cb.value));
        const actionText = status === 'Approved' ? 'approve' : 'reject';

        Swal.fire({
            title: `Confirm Bulk ${actionText.charAt(0).toUpperCase() + actionText.slice(1)}`,
            html: `<p>Are you sure you want to ${actionText} <strong>${payrollIds.length}</strong> selected payroll(s)?</p>`,
            icon: 'question',
            input: 'textarea',
            inputLabel: 'Remarks (optional)',
            inputPlaceholder: 'Enter remarks for all selected payrolls...',
            showCancelButton: true,
            confirmButtonText: `Yes, ${actionText.charAt(0).toUpperCase() + actionText.slice(1)} All`,
            cancelButtonText: 'Cancel',
            confirmButtonColor: status === 'Approved' ? '#28a745' : '#dc3545',
            showLoaderOnConfirm: true,
            preConfirm: (remarks) => {
                return $.ajax({
                    url: 'index.php?r=humanresource/bulkupdatepayrollstatus',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        _csrf: '<?= Yii::$app->request->getCsrfToken() ?>',
                        payroll_ids: payrollIds,
                        status: status,
                        remarks: remarks || ''
                    }
                }).then(function(response) {
                    if (response.success === false) {
                        throw new Error(response.message || 'Failed to update payroll statuses');
                    }
                    return response;
                }).catch(function(xhr) {
                    const errorMsg = (xhr.responseJSON && xhr.responseJSON.message) ||
                        xhr.responseText ||
                        'Failed to update payroll statuses';
                    Swal.showValidationMessage(errorMsg);
                });
            },
            allowOutsideClick: () => !Swal.isLoading()
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    html: result.value.message ||
                        `Successfully ${actionText}ed ${payrollIds.length} payroll(s)!`,
                    timer: 3000,
                    showConfirmButton: true
                }).then(() => {
                    // Refresh the list via AJAX
                    searchPayrollApprovals(null);
                });
            }
        });
    }

    // Approve or Reject Payroll
    function approvePayroll(payrollId, status) {
        const action = status === 'Approved' ? 'approve' : 'reject';
        const actionText = status === 'Approved' ? 'approve' : 'reject';

        Swal.fire({
            title: `Confirm ${actionText.charAt(0).toUpperCase() + actionText.slice(1)}`,
            text: `Are you sure you want to ${actionText} this payroll?`,
            icon: 'question',
            input: 'textarea',
            inputLabel: 'Remarks (optional)',
            inputPlaceholder: 'Enter any remarks or comments...',
            showCancelButton: true,
            confirmButtonText: `Yes, ${actionText}!`,
            cancelButtonText: 'Cancel',
            confirmButtonColor: status === 'Approved' ? '#28a745' : '#dc3545',
            showLoaderOnConfirm: true,
            preConfirm: (remarks) => {
                return $.ajax({
                    url: 'index.php?r=humanresource/updatepayrollstatus',
                    type: 'POST',
                    data: {
                        _csrf: '<?= Yii::$app->request->getCsrfToken() ?>',
                        payroll_id: payrollId,
                        status: status,
                        remarks: remarks || ''
                    }
                }).then(function(response) {
                    return response;
                }).catch(function(xhr) {
                    Swal.showValidationMessage(xhr.responseText || 'Failed to update payroll status');
                });
            },
            allowOutsideClick: () => !Swal.isLoading()
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: result.value || `Payroll ${actionText}ed successfully!`,
                    timer: 2000
                }).then(() => {
                    // Refresh the list via AJAX instead of reloading page
                    searchPayrollApprovals(null);
                });
            }
        });
    }
</script>