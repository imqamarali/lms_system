<?php

use yii\helpers\Html;
use yii\widgets\LinkPager;

?>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Home</a>
                </li>
                <li>
                    <a href="index.php?r=humanresource/dashboard">Human Resource</a>
                </li>
                <li class="active">Leave Approval Requests</li>
            </ul>
        </div>

        <div class="page-content">
            <!-- Overall Statistics -->
            <div class="row">
                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h5 class="widget-title">
                                <i class="ace-icon fa fa-list blue"></i>
                                Total Requests
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="blue"><?= $stats['total_requests'] ?? 0 ?></h3>
                                <small class="grey">All leave requests</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h5 class="widget-title">
                                <i class="ace-icon fa fa-clock-o orange"></i>
                                Pending Approval
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="orange"><?= $stats['pending_approval'] ?? 0 ?></h3>
                                <small class="grey">Awaiting approval</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h5 class="widget-title">
                                <i class="ace-icon fa fa-check-circle green"></i>
                                Approved
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="green"><?= $stats['approved'] ?? 0 ?></h3>
                                <small class="grey">Approved leaves</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h5 class="widget-title">
                                <i class="ace-icon fa fa-times-circle red"></i>
                                Rejected
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="red"><?= $stats['rejected'] ?? 0 ?></h3>
                                <small class="grey">Rejected leaves</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="hr hr-18 dotted hr-double"></div>

            <!-- Filter Form -->
            <form id="searchForm" method="GET" action="index.php?r=humanresource/leaverequests">
                <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />
                <fieldset>
                    <div class="row" style="display: flex; align-items: center;">
                        <div class="col-sm-3">
                            <label>Search</label>
                            <input type="text" class="form-control" name="search" id="search_input"
                                placeholder="Applicant name, leave type, reason..."
                                value="<?= htmlspecialchars($search ?? '') ?>" />
                        </div>
                        <div class="col-sm-2">
                            <label>Status</label>
                            <select class="form-control" name="status" id="status_select">
                                <option value="">All Status</option>
                                <option value="pending" <?= ($status_filter ?? '') == 'pending' ? 'selected' : '' ?>>
                                    Pending Approval</option>
                                <option value="approved" <?= ($status_filter ?? '') == 'approved' ? 'selected' : '' ?>>
                                    Approved</option>
                                <option value="rejected" <?= ($status_filter ?? '') == 'rejected' ? 'selected' : '' ?>>
                                    Rejected</option>
                            </select>
                        </div>
                        <div class="col-sm-2">
                            <label>Leave Type</label>
                            <select class="form-control" name="leave_type" id="leave_type_select">
                                <option value="">All Types</option>
                                <?php foreach ($leave_types as $lt): ?>
                                    <option value="<?= $lt['leave_type_id'] ?>"
                                        <?= ($leave_type_filter ?? '') == $lt['leave_type_id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($lt['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-sm-2" style="display:flex;flex-direction: column;">
                            <label style="color: transparent">Search</label>
                            <button type="submit" class="btn btn-purple btn-sm">
                                <span class="ace-icon fa fa-search icon-on-right bigger-110"></span>
                                Search
                            </button>
                        </div>
                        <div class="col-sm-2" style="display:flex;flex-direction: column;">
                            <label style="color: transparent">Reset</label>
                            <button type="button" class="btn btn-default btn-sm" onclick="resetForm()">
                                <span class="ace-icon fa fa-refresh icon-on-right bigger-110"></span>
                                Reset
                            </button>
                        </div>
                    </div>
                </fieldset>
            </form>

            <div class="hr hr-18 dotted hr-double"></div>

            <!-- Leaves Table -->
            <div class="row">
                <div class="col-xs-12">
                    <div class="widget-box">
                        <div class="widget-header">
                            <h4 class="widget-title">
                                <i class="ace-icon fa fa-calendar-check-o"></i>
                                Leave Approval Requests
                            </h4>
                            <span class="widget-toolbar">
                                <span class="label label-info arrowed-in-right" id="total-count">
                                    Total: <?= count($leaves) ?>
                                </span>
                            </span>
                        </div>

                        <div class="widget-body">
                            <div class="widget-main">
                                <div class="table-responsive">
                                    <table id="leaves-table" class="table table-striped table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th>Leave ID</th>
                                                <th>Applicant</th>
                                                <th>Leave Type</th>
                                                <th>Date Range</th>
                                                <th>Days</th>
                                                <th>Status</th>
                                                <th>Approval Status</th>
                                                <th>Pending Approvals</th>
                                                <th>Submitted By</th>
                                                <th>Applied Date</th>
                                                <th class="text-center">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody id="leaves_body">
                                            <?php if (empty($leaves)): ?>
                                                <tr>
                                                    <td colspan="11" class="text-center">
                                                        <i class="fa fa-info-circle"></i> No leave requests found.
                                                    </td>
                                                </tr>
                                            <?php else: ?>
                                                <?php foreach ($leaves as $leave): ?>
                                                    <?php
                                                    $startDate = new DateTime($leave['start_date']);
                                                    $endDate = new DateTime($leave['end_date']);
                                                    $days = $leave['days'] ?? ($startDate->diff($endDate)->days + 1);

                                                    // Status colors
                                                    $statusColors = [
                                                        'pending' => 'warning',
                                                        'approved' => 'success',
                                                        'rejected' => 'danger',
                                                        'on hold' => 'info'
                                                    ];
                                                    $statusColor = $statusColors[strtolower($leave['status'])] ?? 'default';

                                                    // Get applicant name
                                                    $applicant_name = $leave['applicant_name1'] ?? $leave['applicant_name2'] ?? 'Unknown';
                                                    ?>
                                                    <tr>
                                                        <td>
                                                            <strong
                                                                class="blue">#<?= htmlspecialchars($leave['leave_id']) ?></strong>
                                                        </td>
                                                        <td>
                                                            <strong><?= htmlspecialchars($applicant_name) ?></strong>
                                                            <?php if (!empty($leave['applicant_role_id'])): ?>
                                                                <?php
                                                                $role_name = Yii::$app->db->createCommand("SELECT name FROM roles WHERE id = :id")
                                                                    ->bindValue(':id', $leave['applicant_role_id'])->queryScalar();
                                                                $dept_name = null;
                                                                if (!empty($leave['applicant_department_id'])) {
                                                                    $dept_name = Yii::$app->db->createCommand("SELECT department_name FROM departments WHERE department_id = :id")
                                                                        ->bindValue(':id', $leave['applicant_department_id'])->queryScalar();
                                                                }
                                                                ?>
                                                                <br><small class="grey">
                                                                    <i class="fa fa-user"></i>
                                                                    <?= htmlspecialchars($role_name ?? 'Unknown Role') ?>
                                                                    <?php if ($dept_name): ?>
                                                                        | <i class="fa fa-building"></i>
                                                                        <?= htmlspecialchars($dept_name) ?>
                                                                    <?php endif; ?>
                                                                </small>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <i class="fa fa-tag blue"></i>
                                                            <?= htmlspecialchars($leave['leave_type'] ?? 'N/A') ?>
                                                        </td>
                                                        <td>
                                                            <i class="fa fa-calendar"></i>
                                                            <?= date('M d, Y', strtotime($leave['start_date'])) ?> -
                                                            <?= date('M d, Y', strtotime($leave['end_date'])) ?>
                                                        </td>
                                                        <td class="text-center">
                                                            <span class="label label-info arrowed-in-right">
                                                                <?= $days ?> Day<?= $days != 1 ? 's' : '' ?>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <span class="label label-<?= $statusColor ?> arrowed">
                                                                <?= ucfirst(htmlspecialchars($leave['status'])) ?>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <?php
                                                            $approval_summary = $leave['approval_summary'] ?? null;
                                                            if ($approval_summary && $approval_summary['total_levels'] > 0):
                                                                $total = $approval_summary['total_levels'];
                                                                $approved = $approval_summary['approved_levels'];
                                                                $rejected = $approval_summary['rejected_levels'];
                                                                $pending = $approval_summary['pending_levels'];

                                                                if ($rejected > 0):
                                                            ?>
                                                                    <span class="label label-danger" title="Rejected">
                                                                        <i class="fa fa-times"></i> Rejected
                                                                    </span>
                                                                <?php elseif ($approved == $total): ?>
                                                                    <span class="label label-success" title="All approved">
                                                                        <i class="fa fa-check-circle"></i> All Approved
                                                                    </span>
                                                                <?php else: ?>
                                                                    <span class="label label-warning" title="Pending approval">
                                                                        <i class="fa fa-hourglass-start"></i> Pending
                                                                    </span>
                                                                <?php
                                                                endif;
                                                            else:
                                                                ?>
                                                                <span class="label label-default" title="No approval required">
                                                                    <i class="fa fa-minus"></i> N/A
                                                                </span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <?php
                                                            $approval_configs = $leave['approval_configs'] ?? [];
                                                            $leave_status_lower = strtolower($leave['status'] ?? 'pending');

                                                            if (!empty($approval_configs)):
                                                                // Get the first config (single approval level)
                                                                $config = reset($approval_configs);

                                                                // Determine approval status based on leave status
                                                                $approval_status = $leave_status_lower;
                                                                $is_approved = ($leave_status_lower == 'approved');
                                                                $is_rejected = ($leave_status_lower == 'rejected');
                                                                $is_pending = ($leave_status_lower == 'pending');

                                                                // Determine badge color based on leave status
                                                                $badge_class = 'label-warning';
                                                                $icon = 'fa-clock-o';
                                                                $border_color = '#f0ad4e';
                                                                if ($is_approved) {
                                                                    $badge_class = 'label-success';
                                                                    $icon = 'fa-check-circle';
                                                                    $border_color = '#5cb85c';
                                                                } elseif ($is_rejected) {
                                                                    $badge_class = 'label-danger';
                                                                    $icon = 'fa-times-circle';
                                                                    $border_color = '#d9534f';
                                                                }
                                                            ?>
                                                                <div style="max-width: 250px;">
                                                                    <div
                                                                        style="padding: 8px; background: #F9FAFB; border-left: 3px solid <?= $border_color ?>; border-radius: 3px;">
                                                                        <div
                                                                            style="display: flex; align-items: center; gap: 6px; margin-bottom: 6px;">
                                                                            <span class="label <?= $badge_class ?>"
                                                                                style="font-size: 10px; padding: 2px 6px;">
                                                                                <i class="fa <?= $icon ?>"></i>
                                                                                <?= ucfirst($approval_status) ?>
                                                                            </span>
                                                                        </div>
                                                                        <div style="font-size: 11px; color: #333;">
                                                                            <?php if ($config['approver_type'] == 'role' && !empty($config['approver_role_name'])): ?>
                                                                                <div style="margin-top: 4px;">
                                                                                    <span class="label"
                                                                                        style="background: #E3F2FD; color: #1976D2; font-size: 10px; padding: 3px 8px; display: inline-block;">
                                                                                        <i class="fa fa-user"></i>
                                                                                        <?= htmlspecialchars($config['approver_role_name']) ?>
                                                                                    </span>
                                                                                </div>
                                                                            <?php elseif ($config['approver_type'] == 'department' && !empty($config['approver_department_name'])): ?>
                                                                                <div style="margin-top: 4px;">
                                                                                    <span class="label"
                                                                                        style="background: #F3E5F5; color: #7B1FA2; font-size: 10px; padding: 3px 8px; display: inline-block;">
                                                                                        <i class="fa fa-building"></i>
                                                                                        <?= htmlspecialchars($config['approver_department_name']) ?>
                                                                                    </span>
                                                                                </div>
                                                                            <?php endif; ?>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            <?php else: ?>
                                                                <span class="text-muted">
                                                                    <i class="fa fa-check"></i> None
                                                                </span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <?php if ($leave['submitted_by'] ?? null): ?>
                                                                <i class="fa fa-user-o"></i>
                                                                <?= htmlspecialchars($leave['submitted_by']) ?>
                                                            <?php else: ?>
                                                                <span class="grey">-</span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <i class="fa fa-clock-o"></i>
                                                            <?= date('M d, Y', strtotime($leave['created_at'])) ?>
                                                        </td>
                                                        <td class="text-center">
                                                            <div class="hidden-sm hidden-xs btn-group">
                                                                <button type="button" class="btn btn-xs btn-info"
                                                                    onclick="viewLeave(<?= $leave['leave_id'] ?>)"
                                                                    title="View Details">
                                                                    <i class="ace-icon fa fa-eye bigger-120"></i>
                                                                </button>
                                                                <?php if ($leave['can_approve'] ?? false && !($leave['previous_approval_pending'] ?? false) && ($leave['status'] ?? '') == 'pending'): ?>
                                                                    <button type="button" class="btn btn-xs btn-success"
                                                                        onclick="approveLeave(<?= $leave['leave_id'] ?>)"
                                                                        title="Approve">
                                                                        <i class="ace-icon fa fa-check bigger-120"></i>
                                                                    </button>
                                                                    <button type="button" class="btn btn-xs btn-danger"
                                                                        onclick="rejectLeave(<?= $leave['leave_id'] ?>)"
                                                                        title="Reject">
                                                                        <i class="ace-icon fa fa-times bigger-120"></i>
                                                                    </button>
                                                                <?php endif; ?>
                                                            </div>
                                                            <div class="hidden-md hidden-lg">
                                                                <div class="inline pos-rel">
                                                                    <button class="btn btn-minier btn-primary dropdown-toggle"
                                                                        data-toggle="dropdown" data-position="auto">
                                                                        <i class="ace-icon fa fa-cog icon-only bigger-110"></i>
                                                                    </button>
                                                                    <ul
                                                                        class="dropdown-menu dropdown-only-icon dropdown-yellow dropdown-menu-right dropdown-caret dropdown-close">
                                                                        <li>
                                                                            <a href="javascript:void(0)"
                                                                                onclick="viewLeave(<?= $leave['leave_id'] ?>)"
                                                                                class="tooltip-info" data-rel="tooltip"
                                                                                title="View">
                                                                                <span class="blue">
                                                                                    <i
                                                                                        class="ace-icon fa fa-search-plus bigger-120"></i>
                                                                                </span>
                                                                            </a>
                                                                        </li>
                                                                        <?php if ($leave['can_approve'] ?? false && !($leave['previous_approval_pending'] ?? false) && ($leave['status'] ?? '') == 'pending'): ?>
                                                                            <li>
                                                                                <a href="javascript:void(0)"
                                                                                    onclick="approveLeave(<?= $leave['leave_id'] ?>)"
                                                                                    class="tooltip-success" data-rel="tooltip"
                                                                                    title="Approve">
                                                                                    <span class="green">
                                                                                        <i
                                                                                            class="ace-icon fa fa-check bigger-120"></i>
                                                                                    </span>
                                                                                </a>
                                                                            </li>
                                                                            <li>
                                                                                <a href="javascript:void(0)"
                                                                                    onclick="rejectLeave(<?= $leave['leave_id'] ?>)"
                                                                                    class="tooltip-error" data-rel="tooltip"
                                                                                    title="Reject">
                                                                                    <span class="red">
                                                                                        <i
                                                                                            class="ace-icon fa fa-times bigger-120"></i>
                                                                                    </span>
                                                                                </a>
                                                                            </li>
                                                                        <?php endif; ?>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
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
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Search functionality with AJAX (no page refresh)
    let searchTimeout;
    let currentPage = 1;
    let currentSearch = '';
    let currentStatus = '';
    let currentLeaveType = '';

    // Initialize search on input
    $(document).ready(function() {
        $('#search_input').on('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(function() {
                performSearch();
            }, 500); // Wait 500ms after user stops typing
        });

        $('#status_select, #leave_type_select').on('change', function() {
            performSearch();
        });

        // Prevent form submission on Enter
        $('#searchForm').on('submit', function(e) {
            e.preventDefault();
            performSearch();
        });
    });

    function performSearch(page = 1) {
        const search = $('#search_input').val();
        const status = $('#status_select').val();
        const leaveType = $('#leave_type_select').val();

        // Show loading
        $('#leaves_body').html(
            '<tr><td colspan="11" class="text-center"><i class="fa fa-spinner fa-spin"></i> Loading...</td></tr>');

        $.ajax({
            url: 'index.php?r=humanresource/leaverequests',
            type: 'POST',
            data: {
                search: search,
                status: status,
                leave_type: leaveType,
                _csrf: '<?= Yii::$app->request->getCsrfToken() ?>'
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    updateTable(response.leaves);
                    updateStats(response.stats);
                } else {
                    $('#leaves_body').html('<tr><td colspan="11" class="text-center text-danger">Error: ' + (
                        response.message || 'Failed to load leaves') + '</td></tr>');
                }
            },
            error: function(xhr, status, error) {
                console.error('Search error:', error);
                $('#leaves_body').html(
                    '<tr><td colspan="11" class="text-center text-danger">Error loading leaves. Please try again.</td></tr>'
                );
            }
        });
    }

    function resetForm() {
        $('#search_input').val('');
        $('#status_select').val('');
        $('#leave_type_select').val('');
        performSearch(1);
    }

    function updateTable(leaves) {
        let html = '';
        if (leaves.length === 0) {
            html =
                '<tr><td colspan="11" class="text-center"><i class="fa fa-info-circle"></i> No leave requests found.</td></tr>';
        } else {
            leaves.forEach(function(leave) {
                const startDate = new Date(leave.start_date);
                const endDate = new Date(leave.end_date);
                const days = leave.days || Math.ceil((endDate - startDate) / (1000 * 60 * 60 * 24)) + 1;
                const statusColors = {
                    'pending': 'warning',
                    'approved': 'success',
                    'rejected': 'danger',
                    'on hold': 'info'
                };
                const statusColor = statusColors[leave.status.toLowerCase()] || 'default';
                const applicantName = leave.applicant_name1 || leave.applicant_name2 || 'Unknown';

                html += '<tr>';
                html += '<td><strong class="blue">#' + leave.leave_id + '</strong></td>';
                html += '<td><strong>' + escapeHtml(applicantName) + '</strong>';
                if (leave.applicant_role_id) {
                    html += '<br><small class="grey"><i class="fa fa-user"></i> ' + escapeHtml(leave
                        .applicant_role_name || 'Unknown Role');
                    if (leave.applicant_department_name) {
                        html += ' | <i class="fa fa-building"></i> ' + escapeHtml(leave.applicant_department_name);
                    }
                    html += '</small>';
                }
                html += '</td>';
                html += '<td><i class="fa fa-tag blue"></i> ' + escapeHtml(leave.leave_type || 'N/A') + '</td>';
                html += '<td><i class="fa fa-calendar"></i> ' + formatDate(leave.start_date) + ' - ' + formatDate(
                    leave.end_date) + '</td>';
                html += '<td class="text-center"><span class="label label-info arrowed-in-right">' + days + ' Day' +
                    (days != 1 ? 's' : '') + '</span></td>';
                html += '<td><span class="label label-' + statusColor + ' arrowed">' + capitalizeFirst(leave
                    .status) + '</span></td>';

                // Approval Status
                html += '<td>';
                if (leave.approval_summary && leave.approval_summary.total_levels > 0) {
                    const total = leave.approval_summary.total_levels;
                    const approved = leave.approval_summary.approved_levels;
                    const rejected = leave.approval_summary.rejected_levels;
                    if (rejected > 0) {
                        html += '<span class="label label-danger"><i class="fa fa-times"></i> Rejected</span>';
                    } else if (approved == total) {
                        html +=
                            '<span class="label label-success"><i class="fa fa-check-circle"></i> All Approved</span>';
                    } else {
                        html +=
                            '<span class="label label-warning"><i class="fa fa-hourglass-start"></i> Pending</span>';
                    }
                } else {
                    html += '<span class="label label-default"><i class="fa fa-minus"></i> N/A</span>';
                }
                html += '</td>';

                // Pending Approvals
                html += '<td>';
                if (leave.approval_configs && leave.approval_configs.length > 0) {
                    const config = leave.approval_configs[0];
                    const leaveStatusLower = (leave.status || 'pending').toLowerCase();
                    let approvalStatus = leaveStatusLower;
                    let isApproved = (leaveStatusLower === 'approved');
                    let isRejected = (leaveStatusLower === 'rejected');
                    let isPending = (leaveStatusLower === 'pending');

                    let badgeClass = 'label-warning';
                    let icon = 'fa-clock-o';
                    let borderColor = '#f0ad4e';
                    if (isApproved) {
                        badgeClass = 'label-success';
                        icon = 'fa-check-circle';
                        borderColor = '#5cb85c';
                    } else if (isRejected) {
                        badgeClass = 'label-danger';
                        icon = 'fa-times-circle';
                        borderColor = '#d9534f';
                    }

                    html +=
                        '<div style="max-width: 250px;"><div style="padding: 8px; background: #F9FAFB; border-left: 3px solid ' +
                        borderColor + '; border-radius: 3px;">';
                    html += '<div style="display: flex; align-items: center; gap: 6px; margin-bottom: 6px;">';
                    html += '<span class="label ' + badgeClass + '" style="font-size: 10px; padding: 2px 6px;">';
                    html += '<i class="fa ' + icon + '"></i> ' + capitalizeFirst(approvalStatus);
                    html += '</span></div><div style="font-size: 11px; color: #333;">';

                    if (config.approver_type === 'role' && config.approver_role_name) {
                        html +=
                            '<div style="margin-top: 4px;"><span class="label" style="background: #E3F2FD; color: #1976D2; font-size: 10px; padding: 3px 8px; display: inline-block;">';
                        html += '<i class="fa fa-user"></i> ' + escapeHtml(config.approver_role_name);
                        html += '</span></div>';
                    } else if (config.approver_type === 'department' && config.approver_department_name) {
                        html +=
                            '<div style="margin-top: 4px;"><span class="label" style="background: #F3E5F5; color: #7B1FA2; font-size: 10px; padding: 3px 8px; display: inline-block;">';
                        html += '<i class="fa fa-building"></i> ' + escapeHtml(config.approver_department_name);
                        html += '</span></div>';
                    }

                    html += '</div></div></div>';
                } else {
                    html += '<span class="text-muted"><i class="fa fa-check"></i> None</span>';
                }
                html += '</td>';

                html += '<td>' + (leave.submitted_by ? '<i class="fa fa-user-o"></i> ' + escapeHtml(leave
                    .submitted_by) : '<span class="grey">-</span>') + '</td>';
                html += '<td><i class="fa fa-clock-o"></i> ' + formatDate(leave.created_at) + '</td>';
                html += '<td class="text-center">';
                html += '<div class="hidden-sm hidden-xs btn-group">';
                html += '<button type="button" class="btn btn-xs btn-info" onclick="viewLeave(' + leave.leave_id +
                    ')" title="View Details"><i class="ace-icon fa fa-eye bigger-120"></i></button>';
                if (leave.can_approve && !leave.previous_approval_pending && leave.status === 'pending') {
                    html += '<button type="button" class="btn btn-xs btn-success" onclick="approveLeave(' + leave
                        .leave_id + ')" title="Approve"><i class="ace-icon fa fa-check bigger-120"></i></button>';
                    html += '<button type="button" class="btn btn-xs btn-danger" onclick="rejectLeave(' + leave
                        .leave_id + ')" title="Reject"><i class="ace-icon fa fa-times bigger-120"></i></button>';
                }
                html += '</div>';
                html += '<div class="hidden-md hidden-lg">';
                html += '<div class="inline pos-rel">';
                html +=
                    '<button class="btn btn-minier btn-primary dropdown-toggle" data-toggle="dropdown" data-position="auto">';
                html += '<i class="ace-icon fa fa-cog icon-only bigger-110"></i>';
                html += '</button>';
                html +=
                    '<ul class="dropdown-menu dropdown-only-icon dropdown-yellow dropdown-menu-right dropdown-caret dropdown-close">';
                html += '<li><a href="javascript:void(0)" onclick="viewLeave(' + leave.leave_id +
                    ')" class="tooltip-info" data-rel="tooltip" title="View">';
                html += '<span class="blue"><i class="ace-icon fa fa-search-plus bigger-120"></i></span></a></li>';
                if (leave.can_approve && !leave.previous_approval_pending && leave.status === 'pending') {
                    html += '<li><a href="javascript:void(0)" onclick="approveLeave(' + leave.leave_id +
                        ')" class="tooltip-success" data-rel="tooltip" title="Approve">';
                    html += '<span class="green"><i class="ace-icon fa fa-check bigger-120"></i></span></a></li>';
                    html += '<li><a href="javascript:void(0)" onclick="rejectLeave(' + leave.leave_id +
                        ')" class="tooltip-error" data-rel="tooltip" title="Reject">';
                    html += '<span class="red"><i class="ace-icon fa fa-times bigger-120"></i></span></a></li>';
                }
                html += '</ul></div></div></td>';
                html += '</tr>';
            });
        }
        $('#leaves_body').html(html);
        $('#total-count').text('Total: ' + leaves.length);
    }

    function updateStats(stats) {
        // Update stats (these are always overall stats, calculated from all leaves)
        $('.widget-box:eq(0) .widget-main h3').text(stats.total_requests || 0);
        $('.widget-box:eq(1) .widget-main h3').text(stats.pending_approval || 0);
        $('.widget-box:eq(2) .widget-main h3').text(stats.approved || 0);
        $('.widget-box:eq(3) .widget-main h3').text(stats.rejected || 0);
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // View Leave Function
    function viewLeave(leaveId) {
        $.ajax({
            url: 'index.php?r=humanresource/leaverequests',
            type: 'GET',
            data: {
                leave_id: leaveId,
                json: 1
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    showLeaveModal(response.leave);
                } else {
                    Swal.fire('Error', response.message || 'Failed to load leave details', 'error');
                }
            },
            error: function() {
                Swal.fire('Error', 'Failed to load leave details', 'error');
            }
        });
    }

    function showLeaveModal(leave) {
        const startDate = new Date(leave.start_date);
        const endDate = new Date(leave.end_date);
        const days = leave.days || Math.ceil((endDate - startDate) / (1000 * 60 * 60 * 24)) + 1;

        const statusColors = {
            'pending': 'warning',
            'approved': 'success',
            'rejected': 'danger',
            'on hold': 'info'
        };
        const statusColor = statusColors[leave.status.toLowerCase()] || 'default';

        let html = '<div style="text-align: left; padding: 10px;">';
        html += '<table class="table table-bordered" style="margin-bottom: 0;">';
        html += '<tr><th width="30%">Leave ID</th><td>#' + leave.leave_id + '</td></tr>';
        html += '<tr><th>Applicant</th><td><strong>' + (leave.applicant_name1 || leave.applicant_name2 || 'Unknown') +
            '</strong></td></tr>';
        html += '<tr><th>Leave Type</th><td><i class="fa fa-tag blue"></i> ' + (leave.leave_type || 'N/A') + '</td></tr>';
        html += '<tr><th>Date Range</th><td><i class="fa fa-calendar"></i> ' + formatDate(leave.start_date) + ' - ' +
            formatDate(leave.end_date) + '</td></tr>';
        html += '<tr><th>Days</th><td><span class="label label-info">' + days + ' Day' + (days != 1 ? 's' : '') +
            '</span></td></tr>';
        html += '<tr><th>Status</th><td><span class="label label-' + statusColor + '">' + capitalizeFirst(leave.status) +
            '</span></td></tr>';
        html += '<tr><th>Submitted By</th><td>' + (leave.submitted_by || '-') + '</td></tr>';
        html += '<tr><th>Applied Date</th><td><i class="fa fa-clock-o"></i> ' + formatDate(leave.created_at) + '</td></tr>';
        if (leave.reason) {
            html += '<tr><th>Reason</th><td>' + leave.reason + '</td></tr>';
        }
        if (leave.update_status) {
            html += '<tr><th>Notes</th><td>' + leave.update_status + '</td></tr>';
        }
        html += '</table>';
        html += '</div>';

        Swal.fire({
            title: '<strong>Leave Details</strong>',
            html: html,
            icon: 'info',
            width: '700px',
            showCloseButton: true,
            showCancelButton: false,
            confirmButtonText: 'Close',
            confirmButtonColor: '#337ab7'
        });
    }

    function formatDate(dateString) {
        const date = new Date(dateString);
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        return months[date.getMonth()] + ' ' + date.getDate() + ', ' + date.getFullYear();
    }

    function capitalizeFirst(str) {
        return str.charAt(0).toUpperCase() + str.slice(1).toLowerCase();
    }

    function approveLeave(leaveId) {
        Swal.fire({
            title: 'Approve Leave Request',
            html: '<textarea id="swal-remarks" class="swal2-textarea" placeholder="Enter remarks (optional)"></textarea>',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Approve',
            confirmButtonColor: '#5cb85c',
            cancelButtonText: 'Cancel',
            preConfirm: function() {
                return {
                    remarks: document.getElementById('swal-remarks').value
                };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                submitLeaveAction(leaveId, 'approved', result.value.remarks);
            }
        });
    }

    function rejectLeave(leaveId) {
        Swal.fire({
            title: 'Reject Leave Request',
            html: '<textarea id="swal-remarks" class="swal2-textarea" placeholder="Enter rejection reason (required)" required></textarea>',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Reject',
            confirmButtonColor: '#d9534f',
            cancelButtonText: 'Cancel',
            preConfirm: function() {
                const remarks = document.getElementById('swal-remarks').value;
                if (!remarks.trim()) {
                    Swal.showValidationMessage('Rejection reason is required');
                    return false;
                }
                return {
                    remarks: remarks
                };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                submitLeaveAction(leaveId, 'rejected', result.value.remarks);
            }
        });
    }

    function submitLeaveAction(leaveId, status, remarks) {
        // Show loading
        Swal.fire({
            title: status === 'approved' ? 'Approving...' : 'Rejecting...',
            text: 'Please wait',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        // Submit via AJAX
        $.ajax({
            url: 'index.php?r=humanresource/leaverequests',
            type: 'POST',
            data: {
                leave_request_id: leaveId,
                status: status,
                detailremark: remarks || '',
                _csrf: '<?= Yii::$app->request->getCsrfToken() ?>'
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.message || 'Leave request ' + status + ' successfully!',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        // Refresh the table by performing search again
                        performSearch();
                    });
                } else {
                    Swal.fire('Error', response.message || 'Failed to ' + status + ' leave request', 'error');
                }
            },
            error: function(xhr, status, error) {
                let errorMessage = 'Failed to ' + (status === 'approved' ? 'approve' : 'reject') +
                    ' leave request';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                } else if (error) {
                    errorMessage += ': ' + error;
                }
                Swal.fire('Error', errorMessage, 'error');
            }
        });
    }
</script>