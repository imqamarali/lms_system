<?php

use yii\helpers\Html;
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    /* Remove scrolling from page body */
    body {
        overflow: hidden !important;
    }

    /* Allow scrolling only in widget body */
    .main-content,
    .main-content-inner {
        overflow: visible !important;
        height: auto !important;
    }

    .page-content {
        overflow: visible !important;
        height: auto !important;
        padding-bottom: 10px;
    }

    .widget-body {
        max-height: calc(100vh - 50px);
        overflow-y: hidden;
        overflow-x: hidden;
    }

    .widget-main {
        padding: 12px;
    }

    .form-section:last-child {
        border-bottom: none;
    }

    .form-section-title {
        font-size: 14px;
        font-weight: 600;
        color: #87B87F;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* Availed leaves section */
    .availed-leaves-section {
        margin-top: 20px;
        padding: 15px;
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        display: none;
    }

    .availed-leaves-section.show {
        display: block;
    }

    .availed-leaves-title {
        font-size: 14px;
        font-weight: 600;
        color: #495057;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .availed-leaves-table {
        width: 100%;
        font-size: 12px;
    }

    .availed-leaves-table th {
        background: #e9ecef;
        padding: 8px;
        text-align: left;
        font-weight: 600;
        border-bottom: 2px solid #dee2e6;
    }

    .availed-leaves-table td {
        padding: 8px;
        border-bottom: 1px solid #dee2e6;
    }

    .availed-leaves-table tr:hover {
        background: #f1f3f5;
    }

    .leave-status-badge {
        padding: 3px 8px;
        border-radius: 3px;
        font-size: 11px;
        font-weight: 600;
    }

    .leave-status-approved {
        background: #d4edda;
        color: #155724;
    }

    .leave-status-pending {
        background: #fff3cd;
        color: #856404;
    }

    .leave-status-rejected {
        background: #f8d7da;
        color: #721c24;
    }

    .no-leaves-message {
        padding: 15px;
        text-align: center;
        color: #6c757d;
        font-style: italic;
    }

    /* Select2 customization */
    .select2-container--default .select2-selection--single {
        height: 34px;
        border: 1px solid #ddd;
        border-radius: 4px;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 34px;
        padding-left: 12px;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 32px;
    }

    /* Select2 search box styling */
    .select2-container--default .select2-search--dropdown .select2-search__field {
        border: 1px solid #aaa;
        border-radius: 4px;
        padding: 6px 10px;
        font-size: 14px;
    }

    .select2-container--default .select2-search--dropdown .select2-search__field:focus {
        border-color: #5897fb;
        outline: none;
        box-shadow: 0 0 0 2px rgba(88, 151, 251, 0.25);
    }

    /* Select2 dropdown results */
    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: #5897fb;
        color: white;
    }

    /* Ensure search box is always visible */
    .select2-container--default .select2-search--dropdown {
        padding: 8px;
    }

    /* Applicant dropdown specific styling */
    #applicant_id+.select2-container {
        width: 100% !important;
    }

    /* Widget header with buttons on right */
    .widget-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .widget-header .widget-title {
        margin: 0;
        flex: 1;
    }

    .widget-header .header-buttons {
        display: flex;
        gap: 8px;
        align-items: center;
    }
</style>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li><i class="ace-icon fa fa-home home-icon"></i> <a href="index.php">Home</a></li>
                <li><a href="index.php?r=humanresource/dashboard">Human Resource</a></li>
                <li class="active"><?= $isEdit ? 'Edit Leave' : 'Apply for Leave' ?></li>
            </ul>
            <div class="nav-search" id="nav-search">
                <button type="button" class="btn btn-default btn-sm" onclick="resetForm()">
                    <i class="fa fa-refresh"></i> Reset
                </button>
                <?php if (($isEdit && $can['can_edit'] == '1') || (!$isEdit && $can['can_add'] == '1')): ?>
                    <button type="submit" form="leaveApplicationForm" class="btn btn-success btn-sm">
                        <i class="fa fa-<?= $isEdit ? 'save' : 'paper-plane' ?>"></i>
                        <?= $isEdit ? 'Update Leave Application' : 'Submit Leave Application' ?>
                    </button>
                <?php endif; ?>
            </div>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-xs-12">
                    <div class="widget-main padding-12">
                        <form id="leaveApplicationForm">
                            <?php if ($isEdit && $leave): ?>
                                <input type="hidden" id="leave_id" name="leave_id" value="<?= $leave['leave_id'] ?>">
                            <?php endif; ?>
                            <!-- Applicant Selection and Leave Details in Row -->
                            <div class="form-section">
                                <div class="row">
                                    <!-- Left Column: Select Applicant -->
                                    <div class="col-md-6">
                                        <div class="form-section-title">
                                            <i class="fa fa-user"></i> Select Applicant
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label>Role Type <span class="text-danger">*</span></label>
                                                    <select id="role_id" class="form-control" required
                                                        onchange="loadApplicants()">
                                                        <option value="">-- Select Role --</option>
                                                        <?php foreach ($roles as $role): ?>
                                                            <option value="<?= $role['id'] ?>">
                                                                <?= htmlspecialchars($role['name']) ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label>Applicant <span class="text-danger">*</span></label>
                                                    <div id="applicant_wrapper">
                                                        <select id="applicant_id" class="form-control" required disabled
                                                            style="width: 100%;">
                                                            <option value="">-- Select Role First --
                                                            </option>
                                                        </select>
                                                    </div>
                                                    <input type="hidden" id="applicant_type" name="applicant_type">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Right Column: Leave Details -->
                                    <div class="col-md-6">
                                        <div class="form-section-title">
                                            <i class="fa fa-calendar"></i> Leave Details &nbsp;&nbsp;
                                            (
                                            <i class="fa fa-info-circle"></i>
                                            <span id="days_count">0</span> day(s) selected
                                            )
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label>Leave Type <span class="text-danger">*</span></label>
                                                    <select id="leave_type_id" name="leave_type_id" class="form-control"
                                                        required>
                                                        <option value="">-- Select Leave Type --</option>
                                                        <?php foreach ($leave_types as $type): ?>
                                                            <option value="<?= $type['leave_type_id'] ?>"
                                                                data-max-days="<?= $type['max_days'] ?? 0 ?>">
                                                                <?= htmlspecialchars($type['name']) ?>
                                                                (<?= $type['max_days'] ?? 0 ?> days)
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Start Date <span class="text-danger">*</span></label>
                                                    <input type="date" id="start_date" name="start_date"
                                                        class="form-control" required onchange="calculateDays()"
                                                        min="<?= date('Y-m-d') ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>End Date <span class="text-danger">*</span></label>
                                                    <input type="date" id="end_date" name="end_date"
                                                        class="form-control" required onchange="calculateDays()"
                                                        min="<?= date('Y-m-d') ?>">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Availed Leaves Section -->
                            <div class="form-section">
                                <div class="availed-leaves-section" id="availed_leaves_section">
                                    <div class="availed-leaves-title">
                                        <i class="fa fa-history"></i> Availed Leaves History
                                    </div>
                                    <div id="availed_leaves_content">
                                        <div class="no-leaves-message">Select an applicant and leave type to
                                            view leave history</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Reason -->
                            <div class="form-section">
                                <div class="form-section-title">
                                    <i class="fa fa-comment"></i> Reason
                                </div>
                                <div class="form-group">
                                    <label>Reason for Leave <span class="text-danger">*</span></label>
                                    <textarea id="reason" name="reason" class="form-control" rows="4"
                                        placeholder="Please provide a reason for your leave application..."
                                        required></textarea>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Get CSRF token
    function getCsrfToken() {
        const metaTag = document.querySelector('meta[name="csrf-token"]');
        return metaTag ? metaTag.getAttribute('content') : '';
    }

    // Check if Select2 is available
    function isSelect2Available() {
        return typeof $.fn.select2 !== 'undefined';
    }

    // Load applicants based on selected role
    function loadApplicants() {
        const roleId = $('#role_id').val();
        const applicantSelect = $('#applicant_id');
        const applicantTypeInput = $('#applicant_type');

        if (!roleId) {
            applicantSelect.prop('disabled', true).html('<option value="">-- Select Role First --</option>');
            if (isSelect2Available()) {
                applicantSelect.select2('destroy');
            }
            applicantTypeInput.val('');
            return;
        }

        // Show loading
        applicantSelect.prop('disabled', true).html('<option value="">Loading...</option>');
        if (isSelect2Available() && applicantSelect.hasClass('select2-hidden-accessible')) {
            applicantSelect.select2('destroy');
        }

        $.ajax({
            url: 'index.php?r=humanresource/getapplicants',
            type: 'POST',
            data: {
                role_id: roleId,
                _csrf: getCsrfToken()
            },
            dataType: 'json',
            timeout: 8000, // 8 second timeout
            success: function(response) {
                if (response.success && response.applicants) {
                    let options = '<option value="">-- Select Applicant --</option>';
                    response.applicants.forEach(function(applicant) {
                        options +=
                            `<option value="${applicant.id}" data-type="${applicant.type}">${applicant.name}</option>`;
                    });
                    applicantSelect.html(options).prop('disabled', false);

                    // Initialize Select2 with search - wait a bit to ensure DOM is ready
                    setTimeout(function() {
                        if (isSelect2Available()) {
                            try {
                                // Destroy existing Select2 instance if any
                                if (applicantSelect.hasClass('select2-hidden-accessible')) {
                                    applicantSelect.select2('destroy');
                                }

                                // Initialize Select2 with enhanced search
                                applicantSelect.select2({
                                    placeholder: 'Search and select applicant...',
                                    allowClear: true,
                                    width: '100%',
                                    dropdownAutoWidth: false,
                                    minimumResultsForSearch: 0, // Always show search box
                                    language: {
                                        noResults: function() {
                                            return "No applicants found";
                                        },
                                        searching: function() {
                                            return "Searching...";
                                        }
                                    },
                                    escapeMarkup: function(markup) {
                                        return markup; // Let our custom formatter work
                                    }
                                });

                                // Handle Select2 change event
                                applicantSelect.off('select2:select').on('select2:select', function(e) {
                                    const data = e.params.data;
                                    const selectedOption = $(this).find('option[value="' + data
                                        .id + '"]');
                                    const applicantType = selectedOption.data('type');
                                    $('#applicant_type').val(applicantType);
                                    // Load availed leaves when applicant changes
                                    loadAvailedLeaves();
                                });

                                // Clear applicant type when cleared
                                applicantSelect.off('select2:clear').on('select2:clear', function() {
                                    $('#applicant_type').val('');
                                    $('#availed_leaves_section').removeClass('show');
                                });

                                // Focus on search box when dropdown opens
                                applicantSelect.on('select2:open', function() {
                                    setTimeout(function() {
                                        $('.select2-search__field').focus();
                                    }, 100);
                                });
                            } catch (e) {
                                console.warn('Select2 initialization failed, using fallback:', e);
                                // Fallback to regular select
                                applicantSelect.off('change').on('change', function() {
                                    const selectedOption = $(this).find('option:selected');
                                    const applicantType = selectedOption.data('type');
                                    $('#applicant_type').val(applicantType);
                                    loadAvailedLeaves();
                                });
                            }
                        } else {
                            // Fallback: Use regular change event if Select2 not available
                            applicantSelect.off('change').on('change', function() {
                                const selectedOption = $(this).find('option:selected');
                                const applicantType = selectedOption.data('type');
                                $('#applicant_type').val(applicantType);
                                // Load availed leaves when applicant changes
                                loadAvailedLeaves();
                            });
                        }
                    }, 50);
                } else {
                    applicantSelect.html('<option value="">No applicants found</option>').prop('disabled',
                        true);
                }
            },
            error: function(xhr, status, error) {
                applicantSelect.html('<option value="">Error loading applicants</option>').prop('disabled',
                    true);
                if (status === 'timeout') {
                    Swal.fire('Timeout', 'Request took too long. Please try again.', 'error');
                } else {
                    Swal.fire('Error', 'Failed to load applicants', 'error');
                }
            }
        });
    }

    // Format date for display
    function formatDate(dateString) {
        const date = new Date(dateString);
        return date.toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        });
    }

    // Load availed leaves for selected applicant and leave type
    function loadAvailedLeaves() {
        const applicantId = $('#applicant_id').val();
        const applicantType = $('#applicant_type').val();
        const leaveTypeId = $('#leave_type_id').val();
        const availedLeavesSection = $('#availed_leaves_section');
        const availedLeavesContent = $('#availed_leaves_content');

        // Hide section if no applicant or leave type selected
        if (!applicantId || !applicantType || !leaveTypeId) {
            availedLeavesSection.removeClass('show');
            return;
        }

        // Show loading
        availedLeavesSection.addClass('show');
        availedLeavesContent.html(
            '<div class="text-center"><i class="fa fa-spinner fa-spin"></i> Loading leave history...</div>');

        $.ajax({
            url: 'index.php?r=humanresource/getavailedleaves',
            type: 'POST',
            data: {
                applicant_id: applicantId,
                applicant_type: applicantType,
                leave_type_id: leaveTypeId,
                _csrf: getCsrfToken()
            },
            dataType: 'json',
            timeout: 8000,
            success: function(response) {
                if (response.success && response.leaves && response.leaves.length > 0) {
                    let html = '<table class="availed-leaves-table">';
                    html += '<thead><tr>';
                    html += '<th>Start Date</th>';
                    html += '<th>End Date</th>';
                    html += '<th>Days</th>';
                    html += '<th>Status</th>';
                    html += '<th>Reason</th>';
                    html += '</tr></thead><tbody>';

                    response.leaves.forEach(function(leave) {
                        const startDate = new Date(leave.start_date);
                        const endDate = new Date(leave.end_date);
                        const days = Math.ceil((endDate - startDate) / (1000 * 60 * 60 * 24)) + 1;
                        const statusClass = 'leave-status-' + leave.status.toLowerCase().replace(' ',
                            '-');
                        const statusBadge = '<span class="leave-status-badge ' + statusClass + '">' +
                            leave.status.toUpperCase() + '</span>';

                        html += '<tr>';
                        html += '<td>' + formatDate(leave.start_date) + '</td>';
                        html += '<td>' + formatDate(leave.end_date) + '</td>';
                        html += '<td>' + days + '</td>';
                        html += '<td>' + statusBadge + '</td>';
                        html += '<td>' + (leave.reason || '-') + '</td>';
                        html += '</tr>';
                    });

                    html += '</tbody></table>';
                    availedLeavesContent.html(html);
                } else {
                    availedLeavesContent.html(
                        '<div class="no-leaves-message">No previous leaves found for this leave type</div>');
                }
            },
            error: function(xhr, status, error) {
                availedLeavesContent.html(
                    '<div class="no-leaves-message" style="color: #dc3545;">Error loading leave history. Please try again.</div>'
                );
            }
        });
    }

    // Initialize Select2 on page load
    $(document).ready(function() {
        // Wait for Select2 to be available (check multiple times)
        let attempts = 0;
        const maxAttempts = 10;

        function initSelect2() {
            if (isSelect2Available()) {
                // Initialize leave type select2 for better UX
                if (!$('#leave_type_id').hasClass('select2-hidden-accessible')) {
                    $('#leave_type_id').select2({
                        placeholder: 'Select leave type...',
                        allowClear: true,
                        width: '100%',
                        minimumResultsForSearch: 0 // Always show search
                    });

                    // Load availed leaves when leave type changes
                    $('#leave_type_id').off('change').on('change', function() {
                        loadAvailedLeaves();
                    });
                }
            } else if (attempts < maxAttempts) {
                attempts++;
                setTimeout(initSelect2, 100);
            }
        }

        initSelect2();

        // Also handle leave type change if Select2 is not available
        $('#leave_type_id').off('change').on('change', function() {
            loadAvailedLeaves();
        });
    });

    // Calculate days between start and end date
    function calculateDays() {
        const startDate = $('#start_date').val();
        const endDate = $('#end_date').val();
        const daysInfo = $('#days_info');
        const daysCount = $('#days_count');

        // Set minimum end date to start date
        if (startDate) {
            $('#end_date').attr('min', startDate);
        }

        if (startDate && endDate) {
            const start = new Date(startDate);
            const end = new Date(endDate);

            if (start > end) {
                daysInfo.removeClass('alert-info').addClass('alert-danger').show();
                daysCount.text('Invalid: Start date cannot be after end date');
                return;
            }

            // Calculate days (inclusive of both start and end dates)
            const diffTime = Math.abs(end - start);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;

            daysInfo.removeClass('alert-danger').addClass('alert-info').show();
            daysCount.text(diffDays);

            // Check against max days for selected leave type
            const leaveTypeSelect = $('#leave_type_id');
            const selectedOption = leaveTypeSelect.find('option:selected');
            const maxDays = selectedOption.data('max-days');

            if (maxDays && diffDays > maxDays) {
                daysInfo.removeClass('alert-info').addClass('alert-warning');
                daysCount.text(`${diffDays} (Warning: Exceeds max ${maxDays} days for this leave type)`);
            }
        } else {
            daysInfo.hide();
        }
    }

    // Reset form
    function resetForm() {
        $('#leaveApplicationForm')[0].reset();
        $('#applicant_id').prop('disabled', true).html('<option value="">-- Select Role First --</option>');
        if (isSelect2Available() && $('#applicant_id').hasClass('select2-hidden-accessible')) {
            $('#applicant_id').select2('destroy');
        }
        if (isSelect2Available()) {
            $('#leave_type_id').val(null).trigger('change');
        } else {
            $('#leave_type_id').val('');
        }
        $('#applicant_type').val('');
        $('#days_info').hide();
        $('#availed_leaves_section').removeClass('show');
        // Clear leave_id if editing
        $('#leave_id').val('');
    }

    // Populate form if editing
    <?php if ($isEdit && $leave): ?>
        $(document).ready(function() {
            const leaveData = <?= json_encode($leave) ?>;

            // Set leave type first
            if (leaveData.leave_type_id) {
                $('#leave_type_id').val(leaveData.leave_type_id);
                if (isSelect2Available()) {
                    $('#leave_type_id').trigger('change');
                }
            }

            // Set dates
            if (leaveData.start_date) {
                $('#start_date').val(leaveData.start_date.split(' ')[0]);
            }
            if (leaveData.end_date) {
                $('#end_date').val(leaveData.end_date.split(' ')[0]);
            }

            // Set reason
            if (leaveData.reason) {
                $('#reason').val(leaveData.reason);
            }

            // Set role and load applicants
            if (leaveData.applicant_role_id) {
                $('#role_id').val(leaveData.applicant_role_id);

                // Trigger change to load applicants
                $('#role_id').trigger('change');

                // Wait for applicants to load, then set applicant
                const checkApplicants = setInterval(function() {
                    const applicantSelect = $('#applicant_id');
                    if (!applicantSelect.prop('disabled') && applicantSelect.find('option').length > 1) {
                        clearInterval(checkApplicants);

                        // Set applicant after a short delay to ensure Select2 is ready
                        setTimeout(function() {
                            if (leaveData.applicant_id) {
                                applicantSelect.val(leaveData.applicant_id);
                                if (isSelect2Available()) {
                                    applicantSelect.trigger('change');
                                }
                                $('#applicant_type').val(leaveData.applicant_type);
                                // Load availed leaves
                                loadAvailedLeaves();
                            }
                        }, 300);
                    }
                }, 200);

                // Timeout after 5 seconds
                setTimeout(function() {
                    clearInterval(checkApplicants);
                }, 5000);
            }

            // Calculate days
            setTimeout(function() {
                calculateDays();
            }, 1500);
        });
    <?php endif; ?>

    // Submit form
    $('#leaveApplicationForm').on('submit', function(e) {
        e.preventDefault();

        const formData = {
            role_id: $('#role_id').val(),
            applicant_id: $('#applicant_id').val(),
            applicant_type: $('#applicant_type').val(),
            leave_type_id: $('#leave_type_id').val(),
            start_date: $('#start_date').val(),
            end_date: $('#end_date').val(),
            reason: $('#reason').val(),
            _csrf: getCsrfToken()
        };

        // Add leave_id if editing
        const leaveId = $('#leave_id').val();
        if (leaveId) {
            formData.leave_id = leaveId;
        }

        // Validation
        if (!formData.applicant_id || !formData.applicant_type) {
            Swal.fire('Validation Error', 'Please select an applicant', 'warning');
            return;
        }

        if (!formData.leave_type_id) {
            Swal.fire('Validation Error', 'Please select a leave type', 'warning');
            return;
        }

        if (!formData.start_date || !formData.end_date) {
            Swal.fire('Validation Error', 'Please select start and end dates', 'warning');
            return;
        }

        if (!formData.reason || formData.reason.trim() === '') {
            Swal.fire('Validation Error', 'Please provide a reason for leave', 'warning');
            return;
        }

        // Show loading
        const isEdit = !!leaveId;
        Swal.fire({
            title: isEdit ? 'Updating...' : 'Submitting...',
            text: isEdit ? 'Please wait while we update your leave application' : 'Please wait while we process your leave application',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        // Submit via AJAX
        $.ajax({
            url: 'index.php?r=humanresource/saveleaveapplication',
            type: 'POST',
            data: formData,
            dataType: 'json',
            timeout: 10000, // 10 second timeout
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.message,
                        confirmButtonText: 'OK'
                    }).then(() => {
                        if (isEdit) {
                            // Redirect to leaves list after edit
                            window.location.href = 'index.php?r=humanresource/leaves';
                        } else {
                            resetForm();
                            // Optionally redirect to leave requests page
                            window.location.href = 'index.php?r=humanresource/leaverequests';
                        }
                    });
                } else {
                    Swal.fire('Error', response.message || 'Failed to submit leave application',
                        'error');
                }
            },
            error: function(xhr, status, error) {
                if (status === 'timeout') {
                    Swal.fire('Timeout', 'Request took too long. Please try again.', 'error');
                } else {
                    let errorMessage = 'Failed to submit leave application';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    } else if (error) {
                        errorMessage += ': ' + error;
                    }
                    Swal.fire('Error', errorMessage, 'error');
                }
            }
        });
    });
</script>