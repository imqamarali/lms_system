<?php

use yii\helpers\Html;

?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
body {
    overflow: hidden !important;
}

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
    overflow-y: auto;
    overflow-x: hidden;
}

.widget-main {
    padding: 12px;
}

.form-section {
    margin-bottom: 20px;
    padding-bottom: 20px;
    border-bottom: 1px solid #e0e0e0;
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

/* Previous leaves section */
.previous-leaves-section {
    margin-bottom: 30px;
    padding: 15px;
    background: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 4px;
}

.previous-leaves-title {
    font-size: 16px;
    font-weight: 600;
    color: #495057;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.previous-leaves-table {
    width: 100%;
    font-size: 13px;
    background: white;
    border-radius: 4px;
    overflow: hidden;
}

.previous-leaves-table th {
    background: #e9ecef;
    padding: 10px;
    text-align: left;
    font-weight: 600;
    border-bottom: 2px solid #dee2e6;
}

.previous-leaves-table td {
    padding: 10px;
    border-bottom: 1px solid #dee2e6;
}

.previous-leaves-table tr:hover {
    background: #f1f3f5;
}

.previous-leaves-table tr:last-child td {
    border-bottom: none;
}

.leave-status-badge {
    padding: 4px 10px;
    border-radius: 3px;
    font-size: 11px;
    font-weight: 600;
    display: inline-block;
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

.student-info-box {
    background: #e7f3ff;
    border: 1px solid #b3d9ff;
    border-radius: 4px;
    padding: 15px;
    margin-bottom: 20px;
}

.student-info-box h4 {
    margin: 0 0 10px 0;
    color: #0066cc;
    font-size: 16px;
}

.student-info-box p {
    margin: 5px 0;
    color: #333;
}

/* Mobile Grid View for Leaves */
@media (max-width: 768px) {
    .previous-leaves-table {
        display: none;
    }

    .leaves-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 15px;
        margin-top: 15px;
    }

    .leave-card {
        background: white;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 15px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .leave-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
        padding-bottom: 10px;
        border-bottom: 1px solid #e9ecef;
    }

    .leave-card-title {
        font-weight: 600;
        color: #495057;
        font-size: 14px;
    }

    .leave-card-body {
        font-size: 13px;
    }

    .leave-card-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 8px;
    }

    .leave-card-label {
        color: #6c757d;
        font-weight: 500;
    }

    .leave-card-value {
        color: #212529;
        text-align: right;
    }

    .leave-card-reason {
        margin-top: 10px;
        padding-top: 10px;
        border-top: 1px solid #e9ecef;
        font-size: 12px;
        color: #495057;
    }
}

/* Desktop Table View */
@media (min-width: 769px) {
    .leaves-grid {
        display: none;
    }
}

/* Pagination Styles */
.pagination-wrapper {
    margin-top: 20px;
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.pagination-info {
    color: #6c757d;
    font-size: 14px;
}

.pagination-btn {
    padding: 6px 12px;
    border: 1px solid #dee2e6;
    background: white;
    color: #495057;
    border-radius: 4px;
    cursor: pointer;
    transition: all 0.2s;
}

.pagination-btn:hover:not(:disabled) {
    background: #e9ecef;
    border-color: #adb5bd;
}

.pagination-btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.pagination-btn.active {
    background: #007bff;
    color: white;
    border-color: #007bff;
}
</style>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li><i class="ace-icon fa fa-home home-icon"></i> <a href="index.php">Home</a></li>
                <li class="active">Apply for Leave</li>
            </ul>
            <div class="nav-search" id="nav-search">
                <button type="button" class="btn btn-sm btn-white btn-success" onclick="openApplyLeaveModal()">
                    <i class="fa fa-plus-circle"></i> Apply for Leave
                </button>
            </div>
        </div>

        <div class="page-content">
            <div class="row">
                <!-- Previous Leaves Section -->
                <div class="previous-leaves-section">
                    <div class="previous-leaves-title">
                        <i class="fa fa-history"></i> Previous Leave Applications
                        <?php if ($total_leaves > 0): ?>
                        <span style="font-size: 12px; color: #6c757d; margin-left: 10px;">
                            (Total: <?= $total_leaves ?>)
                        </span>
                        <?php endif; ?>
                    </div>

                    <?php if (!empty($previous_leaves)): ?>
                    <!-- Desktop Table View -->
                    <table class="previous-leaves-table">
                        <thead>
                            <tr>
                                <th>Leave Type</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Days</th>
                                <th>Status</th>
                                <th>Reason</th>
                                <th>Applied On</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($previous_leaves as $leave): ?>
                            <tr>
                                <td><?= htmlspecialchars($leave['leave_type_name'] ?? 'N/A') ?></td>
                                <td><?= date('M d, Y', strtotime($leave['start_date'])) ?></td>
                                <td><?= date('M d, Y', strtotime($leave['end_date'])) ?></td>
                                <td><?= $leave['days'] ?? 0 ?></td>
                                <td>
                                    <?php
                                                    $status = strtolower($leave['status'] ?? 'pending');
                                                    $statusClass = 'leave-status-' . $status;
                                                    ?>
                                    <span class="leave-status-badge <?= $statusClass ?>">
                                        <?= strtoupper($leave['status'] ?? 'PENDING') ?>
                                    </span>
                                </td>
                                <td><?= htmlspecialchars(substr($leave['reason'] ?? '-', 0, 50)) ?><?= strlen($leave['reason'] ?? '') > 50 ? '...' : '' ?>
                                </td>
                                <td><?= date('M d, Y', strtotime($leave['created_at'])) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <!-- Mobile Grid View -->
                    <div class="leaves-grid">
                        <?php foreach ($previous_leaves as $leave): ?>
                        <?php
                                        $status = strtolower($leave['status'] ?? 'pending');
                                        $statusClass = 'leave-status-' . $status;
                                        ?>
                        <div class="leave-card">
                            <div class="leave-card-header">
                                <span
                                    class="leave-card-title"><?= htmlspecialchars($leave['leave_type_name'] ?? 'N/A') ?></span>
                                <span class="leave-status-badge <?= $statusClass ?>">
                                    <?= strtoupper($leave['status'] ?? 'PENDING') ?>
                                </span>
                            </div>
                            <div class="leave-card-body">
                                <div class="leave-card-row">
                                    <span class="leave-card-label">Start Date:</span>
                                    <span
                                        class="leave-card-value"><?= date('M d, Y', strtotime($leave['start_date'])) ?></span>
                                </div>
                                <div class="leave-card-row">
                                    <span class="leave-card-label">End Date:</span>
                                    <span
                                        class="leave-card-value"><?= date('M d, Y', strtotime($leave['end_date'])) ?></span>
                                </div>
                                <div class="leave-card-row">
                                    <span class="leave-card-label">Days:</span>
                                    <span class="leave-card-value"><?= $leave['days'] ?? 0 ?></span>
                                </div>
                                <div class="leave-card-row">
                                    <span class="leave-card-label">Applied On:</span>
                                    <span
                                        class="leave-card-value"><?= date('M d, Y', strtotime($leave['created_at'])) ?></span>
                                </div>
                                <?php if (!empty($leave['reason'])): ?>
                                <div class="leave-card-reason">
                                    <strong>Reason:</strong> <?= htmlspecialchars($leave['reason']) ?>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Pagination -->
                    <?php if ($total_pages > 1): ?>
                    <div class="pagination-wrapper">
                        <span class="pagination-info">
                            Page <?= $current_page ?> of <?= $total_pages ?> (<?= $total_leaves ?> total)
                        </span>
                        <div style="display: flex; gap: 5px;">
                            <?php if ($current_page > 1): ?>
                            <button class="pagination-btn" onclick="loadPage(<?= $current_page - 1 ?>)">
                                <i class="fa fa-chevron-left"></i> Prev
                            </button>
                            <?php else: ?>
                            <button class="pagination-btn" disabled>
                                <i class="fa fa-chevron-left"></i> Prev
                            </button>
                            <?php endif; ?>

                            <?php
                                            $start_page = max(1, $current_page - 2);
                                            $end_page = min($total_pages, $current_page + 2);
                                            for ($i = $start_page; $i <= $end_page; $i++):
                                            ?>
                            <button class="pagination-btn <?= $i == $current_page ? 'active' : '' ?>"
                                onclick="loadPage(<?= $i ?>)">
                                <?= $i ?>
                            </button>
                            <?php endfor; ?>

                            <?php if ($current_page < $total_pages): ?>
                            <button class="pagination-btn" onclick="loadPage(<?= $current_page + 1 ?>)">
                                Next <i class="fa fa-chevron-right"></i>
                            </button>
                            <?php else: ?>
                            <button class="pagination-btn" disabled>
                                Next <i class="fa fa-chevron-right"></i>
                            </button>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                    <?php else: ?>
                    <div class="no-leaves-message">
                        <i class="fa fa-info-circle"></i> No previous leave applications found.
                    </div>
                    <?php endif; ?>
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

// Pagination function
function loadPage(page) {
    if (page >= 1 && page <= <?= $total_pages ?>) {
        window.location.href = 'index.php?r=student/apply-leave&page=' + page;
    }
}

// Reset form (kept for compatibility)
function resetForm() {
    // Form is now in modal, so this just opens the modal
    openApplyLeaveModal();
}

// Open Swal modal for applying leave
function openApplyLeaveModal() {
    const leaveTypesHtml = `<?php
                                $options = '';
                                foreach ($leave_types as $type) {
                                    $maxDays = isset($type['max_days']) && $type['max_days'] > 0 ? ' (Max ' . $type['max_days'] . ' days)' : '';
                                    $options .= '<option value="' . $type['leave_type_id'] . '" data-max-days="' . ($type['max_days'] ?? 0) . '">' . htmlspecialchars($type['name']) . $maxDays . '</option>';
                                }
                                echo $options;
                                ?>`;

    Swal.fire({
        title: '<strong>Apply for Leave</strong>',
        html: `
                <form id="leaveForm" style="text-align: left;">
                    <div class="form-group">
                        <label>Leave Type <span style="color: red;">*</span></label>
                        <select id="modal_leave_type_id" class="form-control" required style="width: 100%; padding: 8px;">
                            <option value="">-- Select Leave Type --</option>
                            ${leaveTypesHtml}
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Start Date <span style="color: red;">*</span></label>
                        <input type="date" id="modal_start_date" class="form-control" required 
                               min="<?= date('Y-m-d') ?>" style="width: 100%; padding: 8px;"
                               onchange="modalCalculateDays()">
                    </div>
                    <div class="form-group">
                        <label>End Date <span style="color: red;">*</span></label>
                        <input type="date" id="modal_end_date" class="form-control" required 
                               min="<?= date('Y-m-d') ?>" style="width: 100%; padding: 8px;"
                               onchange="modalCalculateDays()">
                    </div>
                    <div class="form-group" id="modal_days_info" style="display: none; padding: 10px; background: #e7f3ff; border-radius: 4px; margin: 10px 0;">
                        <strong>Days Selected: <span id="modal_days_count">0</span></strong>
                    </div>
                    <div class="form-group" id="modal_availed_leaves" style="display: none; margin-top: 15px; padding: 10px; background: #f8f9fa; border-radius: 4px;">
                        <strong style="display: block; margin-bottom: 10px;">Previous Leaves for this Type:</strong>
                        <div id="modal_availed_content" style="max-height: 150px; overflow-y: auto;"></div>
                    </div>
                    <div class="form-group">
                        <label>Reason <span style="color: red;">*</span></label>
                        <textarea id="modal_reason" class="form-control" rows="4" required 
                                  placeholder="Please provide a reason for your leave application..."
                                  style="width: 100%; padding: 8px;"></textarea>
                    </div>
                </form>
            `,
        width: '600px',
        showCancelButton: true,
        confirmButtonText: '<i class="fa fa-paper-plane"></i> Submit Application',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#28a745',
        didOpen: () => {
            // Load availed leaves when leave type changes
            $('#modal_leave_type_id').on('change', function() {
                const leaveTypeId = $(this).val();
                if (leaveTypeId) {
                    loadModalAvailedLeaves(leaveTypeId);
                } else {
                    $('#modal_availed_leaves').hide();
                }
            });
        },
        preConfirm: () => {
            return submitLeaveApplication();
        }
    });
}

// Submit leave application
function submitLeaveApplication() {
    const leaveTypeId = $('#modal_leave_type_id').val();
    const startDate = $('#modal_start_date').val();
    const endDate = $('#modal_end_date').val();
    const reason = $('#modal_reason').val();

    // Validation
    if (!leaveTypeId) {
        Swal.showValidationMessage('Please select a leave type');
        return false;
    }

    if (!startDate || !endDate) {
        Swal.showValidationMessage('Please select both start and end dates');
        return false;
    }

    if (new Date(startDate) > new Date(endDate)) {
        Swal.showValidationMessage('Start date cannot be after end date');
        return false;
    }

    if (!reason || reason.trim() === '') {
        Swal.showValidationMessage('Please provide a reason for leave');
        return false;
    }

    // Show loading
    Swal.fire({
        title: 'Submitting...',
        text: 'Please wait while we process your leave application',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    // Submit via AJAX
    return $.ajax({
        url: 'index.php?r=student/save-student-leave',
        type: 'POST',
        data: {
            leave_type_id: leaveTypeId,
            start_date: startDate,
            end_date: endDate,
            reason: reason,
            _csrf: getCsrfToken()
        },
        dataType: 'json',
        timeout: 10000
    }).then((response) => {
        if (response.success) {
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: response.message || 'Leave application submitted successfully!',
                confirmButtonText: 'OK'
            }).then(() => {
                window.location.reload();
            });
        } else {
            Swal.fire('Error', response.message || 'Failed to submit leave application', 'error');
        }
    }).catch((error) => {
        Swal.fire('Error', 'Failed to submit leave application. Please try again.', 'error');
    });
}

// Calculate days in modal
function modalCalculateDays() {
    const startDate = $('#modal_start_date').val();
    const endDate = $('#modal_end_date').val();
    const daysInfo = $('#modal_days_info');
    const daysCount = $('#modal_days_count');

    if (startDate && endDate) {
        const start = new Date(startDate);
        const end = new Date(endDate);

        if (start > end) {
            daysInfo.removeClass('alert-info').addClass('alert-danger').show();
            daysCount.text('Invalid: Start date cannot be after end date');
            return;
        }

        // Set minimum end date to start date
        if (startDate) {
            $('#modal_end_date').attr('min', startDate);
        }

        const diffTime = Math.abs(end - start);
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;

        daysInfo.removeClass('alert-danger').addClass('alert-info').show();
        daysCount.text(diffDays);

        // Check against max days
        const leaveTypeSelect = $('#modal_leave_type_id');
        const selectedOption = leaveTypeSelect.find('option:selected');
        const maxDays = selectedOption.data('max-days');

        if (maxDays && diffDays > maxDays) {
            daysInfo.css('background', '#fff3cd');
            daysCount.text(`${diffDays} (Warning: Exceeds max ${maxDays} days)`);
        } else {
            daysInfo.css('background', '#e7f3ff');
        }
    } else {
        daysInfo.hide();
    }
}

// Load availed leaves for selected leave type in modal
function loadModalAvailedLeaves(leaveTypeId) {
    const availedSection = $('#modal_availed_leaves');
    const availedContent = $('#modal_availed_content');

    availedSection.show();
    availedContent.html(
        '<div style="text-align: center; padding: 10px;"><i class="fa fa-spinner fa-spin"></i> Loading...</div>');

    $.ajax({
        url: 'index.php?r=student/get-student-availed-leaves',
        type: 'POST',
        data: {
            leave_type_id: leaveTypeId,
            _csrf: getCsrfToken()
        },
        dataType: 'json',
        timeout: 8000,
        success: function(response) {
            if (response.success && response.leaves && response.leaves.length > 0) {
                let html = '<table style="width: 100%; font-size: 12px; border-collapse: collapse;">';
                html +=
                    '<tr style="background: #e9ecef;"><th style="padding: 6px; text-align: left;">Start</th><th style="padding: 6px; text-align: left;">End</th><th style="padding: 6px;">Days</th><th style="padding: 6px;">Status</th></tr>';

                response.leaves.forEach(function(leave) {
                    const startDate = new Date(leave.start_date);
                    const endDate = new Date(leave.end_date);
                    const days = leave.days || (Math.ceil((endDate - startDate) / (1000 * 60 * 60 *
                        24)) + 1);
                    const status = leave.status.toLowerCase();
                    const statusClass = 'leave-status-' + status;
                    const statusBadge =
                        `<span class="leave-status-badge ${statusClass}" style="padding: 2px 6px; border-radius: 3px; font-size: 10px;">${leave.status.toUpperCase()}</span>`;

                    html += '<tr style="border-bottom: 1px solid #dee2e6;">';
                    html +=
                        `<td style="padding: 6px;">${startDate.toLocaleDateString('en-US', {month: 'short', day: 'numeric', year: 'numeric'})}</td>`;
                    html +=
                        `<td style="padding: 6px;">${endDate.toLocaleDateString('en-US', {month: 'short', day: 'numeric', year: 'numeric'})}</td>`;
                    html += `<td style="padding: 6px; text-align: center;">${days}</td>`;
                    html += `<td style="padding: 6px; text-align: center;">${statusBadge}</td>`;
                    html += '</tr>';
                });

                html += '</table>';
                availedContent.html(html);
            } else {
                availedContent.html(
                    '<div style="text-align: center; padding: 10px; color: #6c757d; font-style: italic;">No previous leaves found for this leave type</div>'
                );
            }
        },
        error: function() {
            availedContent.html(
                '<div style="text-align: center; padding: 10px; color: #dc3545;">Error loading leave history</div>'
            );
        }
    });
}
</script>