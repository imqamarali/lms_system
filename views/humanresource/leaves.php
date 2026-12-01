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
                <li class="active">All Leaves</li>
            </ul>

            <div class="nav-search" id="nav-search" style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
                <?php if ($can['can_add']): ?>
                    <button type="button" class="btn btn-primary btn-sm"
                        onclick="window.location.href='index.php?r=humanresource/newleave'">
                        <span class="ace-icon fa fa-plus icon-on-right bigger-110"></span>
                        Add New Leave
                    </button>
                <?php endif; ?>
            </div>
        </div>

        <div class="page-content">
            <!-- Overall Statistics -->
            <div class="row">
                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h5 class="widget-title">
                                <i class="ace-icon fa fa-list blue"></i>
                                Total Leaves
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="blue"><?= $stats['total'] ?? 0 ?></h3>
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
                                Pending
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="orange"><?= $stats['pending'] ?? 0 ?></h3>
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
                                <small class="grey">Approved requests</small>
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
                                <small class="grey">Rejected requests</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="hr hr-18 dotted hr-double"></div>

            <!-- Filter Form -->
            <form id="searchForm" method="GET" action="index.php?r=humanresource/leaves">
                <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />
                <fieldset>
                    <div class="row" style="display: flex; align-items: center;">
                        <div class="col-sm-3">
                            <label>Search</label>
                            <input type="text" class="form-control" name="search" id="search_input"
                                placeholder="Applicant name, leave type, reason..."
                                value="<?= htmlspecialchars(is_array($search) ? '' : (string)($search ?? '')) ?>" />
                        </div>
                        <div class="col-sm-2">
                            <label>Status</label>
                            <select class="form-control" name="status" id="status_select">
                                <option value="">All Status</option>
                                <option value="pending"
                                    <?= (!is_array($status) && $status === 'pending') ? 'selected' : '' ?>>Pending
                                </option>
                                <option value="approved"
                                    <?= (!is_array($status) && $status === 'approved') ? 'selected' : '' ?>>Approved
                                </option>
                                <option value="rejected"
                                    <?= (!is_array($status) && $status === 'rejected') ? 'selected' : '' ?>>Rejected
                                </option>
                                <option value="on hold"
                                    <?= (!is_array($status) && $status === 'on hold') ? 'selected' : '' ?>>On Hold
                                </option>
                            </select>
                        </div>
                        <div class="col-sm-2">
                            <label>Leave Type</label>
                            <select class="form-control" name="leave_type" id="leave_type_select">
                                <option value="">All Types</option>
                                <?php foreach ($leave_types as $lt): ?>
                                    <option value="<?= $lt['leave_type_id'] ?>"
                                        <?= (!is_array($leave_type) && $leave_type == $lt['leave_type_id']) ? 'selected' : '' ?>>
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
                                <i class="ace-icon fa fa-calendar"></i>
                                Leaves Management
                            </h4>
                            <span class="widget-toolbar">
                                <span class="label label-info arrowed-in-right" id="total-count">
                                    Total: <?= $totalCount ?? 0 ?>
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
                                                        <i class="fa fa-info-circle"></i> No leaves found.
                                                        <?php if ($can['can_add']): ?>
                                                            <a href="javascript:void(0)"
                                                                onclick="window.location.href='index.php?r=humanresource/newleave'">Add
                                                                your first leave request</a>
                                                        <?php endif; ?>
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
                                                    ?>
                                                    <tr>
                                                        <td>
                                                            <strong
                                                                class="blue">#<?= htmlspecialchars($leave['leave_id']) ?></strong>
                                                        </td>
                                                        <td>
                                                            <strong><?= htmlspecialchars($leave['applicant_name'] ?? 'Unknown') ?></strong>
                                                            <?php if ($leave['role_name']): ?>
                                                                <br><small class="grey">
                                                                    <i class="fa fa-user"></i>
                                                                    <?= htmlspecialchars($leave['role_name']) ?>
                                                                    <?php if ($leave['department_name']): ?>
                                                                        | <i class="fa fa-building"></i>
                                                                        <?= htmlspecialchars($leave['department_name']) ?>
                                                                    <?php endif; ?>
                                                                </small>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <i class="fa fa-tag blue"></i>
                                                            <?= htmlspecialchars($leave['leave_type_name'] ?? 'N/A') ?>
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
                                                                    <span class="label label-danger"
                                                                        title="Rejected at level <?= $rejected ?>">
                                                                        <i class="fa fa-times"></i> Rejected (Level
                                                                        <?= $rejected ?>/<?= $total ?>)
                                                                    </span>
                                                                <?php elseif ($approved == $total): ?>
                                                                    <span class="label label-success" title="All levels approved">
                                                                        <i class="fa fa-check-circle"></i> All Approved
                                                                        (<?= $approved ?>/<?= $total ?>)
                                                                    </span>
                                                                <?php elseif ($approved > 0): ?>
                                                                    <span class="label label-info" title="Partially approved">
                                                                        <i class="fa fa-clock-o"></i> Partial
                                                                        (<?= $approved ?>/<?= $total ?>)
                                                                    </span>
                                                                <?php else: ?>
                                                                    <span class="label label-warning" title="Pending approval">
                                                                        <i class="fa fa-hourglass-start"></i> Pending (0/<?= $total ?>)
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
                                                            $approval_statuses = $leave['approval_statuses'] ?? [];

                                                            if (!empty($approval_configs)):
                                                                // Since we now only have one approver per configuration, get the first config
                                                                $config = reset($approval_configs);
                                                                $approval_level = $config['approval_level'] ?? 1;

                                                                // Check status for this approval
                                                                $approval_status = 'pending';
                                                                $is_approved = false;
                                                                $is_rejected = false;

                                                                foreach ($approval_statuses as $status) {
                                                                    if ($status['approval_level'] == $approval_level) {
                                                                        if ($status['status'] == 'approved') {
                                                                            $is_approved = true;
                                                                            $approval_status = 'approved';
                                                                            break;
                                                                        } elseif ($status['status'] == 'rejected') {
                                                                            $is_rejected = true;
                                                                            $approval_status = 'rejected';
                                                                            break;
                                                                        }
                                                                    }
                                                                }

                                                                // Determine badge color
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
                                                            <?php if ($leave['submitted_by_name']): ?>
                                                                <i class="fa fa-user-o"></i>
                                                                <?= htmlspecialchars($leave['submitted_by_name']) ?>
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
                                                                <?php if ($can['can_edit'] && $leave['status'] == 'pending'): ?>
                                                                    <button type="button" class="btn btn-xs btn-success"
                                                                        onclick="editLeave(<?= $leave['leave_id'] ?>)" title="Edit">
                                                                        <i class="ace-icon fa fa-pencil bigger-120"></i>
                                                                    </button>
                                                                <?php endif; ?>
                                                                <?php if ($can['can_delete']): ?>
                                                                    <button type="button" class="btn btn-xs btn-danger"
                                                                        onclick="deleteLeave(<?= $leave['leave_id'] ?>)"
                                                                        title="Delete">
                                                                        <i class="ace-icon fa fa-trash-o bigger-120"></i>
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
                                                                        <?php if ($can['can_edit'] && $leave['status'] == 'pending'): ?>
                                                                            <li>
                                                                                <a href="javascript:void(0)"
                                                                                    onclick="editLeave(<?= $leave['leave_id'] ?>)"
                                                                                    class="tooltip-success" data-rel="tooltip"
                                                                                    title="Edit">
                                                                                    <span class="green">
                                                                                        <i
                                                                                            class="ace-icon fa fa-pencil bigger-120"></i>
                                                                                    </span>
                                                                                </a>
                                                                            </li>
                                                                        <?php endif; ?>
                                                                        <?php if ($can['can_delete']): ?>
                                                                            <li>
                                                                                <a href="javascript:void(0)"
                                                                                    onclick="deleteLeave(<?= $leave['leave_id'] ?>)"
                                                                                    class="tooltip-error" data-rel="tooltip"
                                                                                    title="Delete">
                                                                                    <span class="red">
                                                                                        <i
                                                                                            class="ace-icon fa fa-trash-o bigger-120"></i>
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

                                <!-- Pagination -->
                                <?php if ($totalPages > 1): ?>
                                    <div class="pagination-container" style="margin-top: 20px; margin-bottom: 20px;">
                                        <div class="text-center">
                                            <ul class="pagination">
                                                <?php
                                                // Previous button
                                                if ($page > 1):
                                                    $prevParams = $_GET;
                                                    $prevParams['page'] = $page - 1;
                                                    $prevUrl = 'index.php?r=humanresource/leaves&' . http_build_query($prevParams);
                                                ?>
                                                    <li><a href="<?= $prevUrl ?>">&laquo;</a></li>
                                                <?php else: ?>
                                                    <li class="disabled"><span>&laquo;</span></li>
                                                <?php endif; ?>

                                                <?php
                                                // Page numbers
                                                $startPage = max(1, $page - 2);
                                                $endPage = min($totalPages, $page + 2);

                                                if ($startPage > 1):
                                                    $firstParams = $_GET;
                                                    $firstParams['page'] = 1;
                                                    $firstUrl = 'index.php?r=humanresource/leaves&' . http_build_query($firstParams);
                                                ?>
                                                    <li><a href="<?= $firstUrl ?>">1</a></li>
                                                    <?php if ($startPage > 2): ?>
                                                        <li class="disabled"><span>...</span></li>
                                                    <?php endif; ?>
                                                <?php endif; ?>

                                                <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
                                                    <?php
                                                    $pageParams = $_GET;
                                                    $pageParams['page'] = $i;
                                                    $pageUrl = 'index.php?r=humanresource/leaves&' . http_build_query($pageParams);
                                                    ?>
                                                    <li class="<?= $i == $page ? 'active' : '' ?>">
                                                        <a href="<?= $pageUrl ?>"><?= $i ?></a>
                                                    </li>
                                                <?php endfor; ?>

                                                <?php
                                                if ($endPage < $totalPages):
                                                    $lastParams = $_GET;
                                                    $lastParams['page'] = $totalPages;
                                                    $lastUrl = 'index.php?r=humanresource/leaves&' . http_build_query($lastParams);
                                                ?>
                                                    <?php if ($endPage < $totalPages - 1): ?>
                                                        <li class="disabled"><span>...</span></li>
                                                    <?php endif; ?>
                                                    <li><a href="<?= $lastUrl ?>"><?= $totalPages ?></a></li>
                                                <?php endif; ?>

                                                <?php
                                                // Next button
                                                if ($page < $totalPages):
                                                    $nextParams = $_GET;
                                                    $nextParams['page'] = $page + 1;
                                                    $nextUrl = 'index.php?r=humanresource/leaves&' . http_build_query($nextParams);
                                                ?>
                                                    <li><a href="<?= $nextUrl ?>">&raquo;</a></li>
                                                <?php else: ?>
                                                    <li class="disabled"><span>&raquo;</span></li>
                                                <?php endif; ?>
                                            </ul>
                                            <div style="margin-top: 10px; color: #666; font-size: 13px;">
                                                Showing page <?= $page ?> of <?= $totalPages ?> (<?= $totalCount ?> total
                                                leaves)
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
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
    let currentPage = <?= $page ?>;
    let currentSearch = '<?= htmlspecialchars(is_array($search) ? '' : (string)$search, ENT_QUOTES) ?>';
    let currentStatus = '<?= htmlspecialchars(is_array($status) ? '' : (string)$status, ENT_QUOTES) ?>';
    let currentLeaveType = '<?= htmlspecialchars(is_array($leave_type) ? '' : (string)$leave_type, ENT_QUOTES) ?>';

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
            '<tr><td colspan="9" class="text-center"><i class="fa fa-spinner fa-spin"></i> Loading...</td></tr>');

        $.ajax({
            url: 'index.php?r=humanresource/searchleaves',
            type: 'POST',
            data: {
                search: search,
                status: status,
                leave_type: leaveType,
                page: page,
                _csrf: '<?= Yii::$app->request->getCsrfToken() ?>'
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    updateTable(response.leaves);
                    updatePagination(response.page, response.totalPages, response.totalCount);
                    currentPage = response.page;
                    currentSearch = search;
                    currentStatus = status;
                    currentLeaveType = leaveType;
                } else {
                    $('#leaves_body').html('<tr><td colspan="11" class="text-center text-danger">Error: ' + (
                        response.message || 'Failed to load leaves') + '</td></tr>');
                }
            },
            error: function() {
                $('#leaves_body').html(
                    '<tr><td colspan="11" class="text-center text-danger">Error loading leaves. Please try again.</td></tr>'
                );
            }
        });
    }

    function updateTable(leaves) {
        let html = '';
        if (leaves.length === 0) {
            html = '<tr><td colspan="11" class="text-center"><i class="fa fa-info-circle"></i> No leaves found.</td></tr>';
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

                html += '<tr>';
                html += '<td><strong class="blue">#' + leave.leave_id + '</strong></td>';
                html += '<td><strong>' + (leave.applicant_name || 'Unknown') + '</strong>';
                if (leave.role_name) {
                    html += '<br><small class="grey"><i class="fa fa-user"></i> ' + leave.role_name;
                    if (leave.department_name) {
                        html += ' | <i class="fa fa-building"></i> ' + leave.department_name;
                    }
                    html += '</small>';
                }
                html += '</td>';
                html += '<td><i class="fa fa-tag blue"></i> ' + (leave.leave_type_name || 'N/A') + '</td>';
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
                    const pending = leave.approval_summary.pending_levels;

                    if (rejected > 0) {
                        html += '<span class="label label-danger" title="Rejected at level ' + rejected + '">';
                        html += '<i class="fa fa-times"></i> Rejected (Level ' + rejected + '/' + total + ')';
                        html += '</span>';
                    } else if (approved == total) {
                        html += '<span class="label label-success" title="All levels approved">';
                        html += '<i class="fa fa-check-circle"></i> All Approved (' + approved + '/' + total + ')';
                        html += '</span>';
                    } else if (approved > 0) {
                        html += '<span class="label label-info" title="Partially approved">';
                        html += '<i class="fa fa-clock-o"></i> Partial (' + approved + '/' + total + ')';
                        html += '</span>';
                    } else {
                        html += '<span class="label label-warning" title="Pending approval">';
                        html += '<i class="fa fa-hourglass-start"></i> Pending (0/' + total + ')';
                        html += '</span>';
                    }
                } else {
                    html += '<span class="label label-default" title="No approval required">';
                    html += '<i class="fa fa-minus"></i> N/A';
                    html += '</span>';
                }
                html += '</td>';

                // Pending Approval - Display single approver (matching leaveapprovals structure)
                html += '<td>';
                if (leave.approval_configs && leave.approval_configs.length > 0) {
                    // Since we now only have one approver per configuration, get the first config
                    const config = leave.approval_configs[0];
                    const approvalLevel = config.approval_level || 1;

                    // Check status for this approval
                    let approvalStatus = 'pending';
                    let isApproved = false;
                    let isRejected = false;

                    if (leave.approval_statuses) {
                        leave.approval_statuses.forEach(function(status) {
                            if (status.approval_level == approvalLevel) {
                                if (status.status === 'approved') {
                                    isApproved = true;
                                    approvalStatus = 'approved';
                                } else if (status.status === 'rejected') {
                                    isRejected = true;
                                    approvalStatus = 'rejected';
                                }
                            }
                        });
                    }

                    // Determine badge color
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

                    html += '<div style="max-width: 250px;">';
                    html += '<div style="padding: 8px; background: #F9FAFB; border-left: 3px solid ' + borderColor +
                        '; border-radius: 3px;">';
                    html += '<div style="display: flex; align-items: center; gap: 6px; margin-bottom: 6px;">';
                    html += '<span class="label ' + badgeClass + '" style="font-size: 10px; padding: 2px 6px;">';
                    html += '<i class="fa ' + icon + '"></i> ' + capitalizeFirst(approvalStatus);
                    html += '</span></div>';
                    html += '<div style="font-size: 11px; color: #333;">';

                    if (config.approver_type === 'role' && config.approver_role_name) {
                        html += '<div style="margin-top: 4px;">';
                        html +=
                            '<span class="label" style="background: #E3F2FD; color: #1976D2; font-size: 10px; padding: 3px 8px; display: inline-block;">';
                        html += '<i class="fa fa-user"></i> ' + escapeHtml(config.approver_role_name);
                        html += '</span></div>';
                    } else if (config.approver_type === 'department' && config.approver_department_name) {
                        html += '<div style="margin-top: 4px;">';
                        html +=
                            '<span class="label" style="background: #F3E5F5; color: #7B1FA2; font-size: 10px; padding: 3px 8px; display: inline-block;">';
                        html += '<i class="fa fa-building"></i> ' + escapeHtml(config.approver_department_name);
                        html += '</span></div>';
                    }

                    html += '</div></div></div>';
                } else {
                    html += '<span class="text-muted"><i class="fa fa-check"></i> None</span>';
                }
                html += '</td>';

                html += '<td>' + (leave.submitted_by_name ? '<i class="fa fa-user-o"></i> ' + leave
                    .submitted_by_name : '<span class="grey">-</span>') + '</td>';
                html += '<td><i class="fa fa-clock-o"></i> ' + formatDate(leave.created_at) + '</td>';
                html += '<td class="text-center">';
                html += '<div class="hidden-sm hidden-xs btn-group">';
                html += '<button type="button" class="btn btn-xs btn-info" onclick="viewLeave(' + leave.leave_id +
                    ')" title="View Details"><i class="ace-icon fa fa-eye bigger-120"></i></button>';
                <?php if ($can['can_edit']): ?>
                    if (leave.status === 'pending') {
                        html += '<button type="button" class="btn btn-xs btn-success" onclick="editLeave(' + leave
                            .leave_id + ')" title="Edit"><i class="ace-icon fa fa-pencil bigger-120"></i></button>';
                    }
                <?php endif; ?>
                <?php if ($can['can_delete']): ?>
                    html += '<button type="button" class="btn btn-xs btn-danger" onclick="deleteLeave(' + leave
                        .leave_id + ')" title="Delete"><i class="ace-icon fa fa-trash-o bigger-120"></i></button>';
                <?php endif; ?>
                html += '</div></td>';
                html += '</tr>';
            });
        }
        $('#leaves_body').html(html);
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function formatDate(dateString) {
        const date = new Date(dateString);
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        return months[date.getMonth()] + ' ' + date.getDate() + ', ' + date.getFullYear();
    }

    function capitalizeFirst(str) {
        return str.charAt(0).toUpperCase() + str.slice(1).toLowerCase();
    }

    function updatePagination(page, totalPages, totalCount) {
        // Update total count badge
        $('#total-count').text('Total: ' + totalCount);

        if (totalPages <= 1) {
            $('.pagination-container').hide();
            return;
        }

        $('.pagination-container').show();
        let paginationHtml = '<ul class="pagination">';

        // Previous button
        if (page > 1) {
            paginationHtml += '<li><a href="javascript:void(0)" onclick="performSearch(' + (page - 1) +
                ')">&laquo;</a></li>';
        } else {
            paginationHtml += '<li class="disabled"><span>&laquo;</span></li>';
        }

        // Page numbers
        let startPage = Math.max(1, page - 2);
        let endPage = Math.min(totalPages, page + 2);

        if (startPage > 1) {
            paginationHtml += '<li><a href="javascript:void(0)" onclick="performSearch(1)">1</a></li>';
            if (startPage > 2) {
                paginationHtml += '<li class="disabled"><span>...</span></li>';
            }
        }

        for (let i = startPage; i <= endPage; i++) {
            paginationHtml += '<li class="' + (i == page ? 'active' : '') + '">';
            paginationHtml += '<a href="javascript:void(0)" onclick="performSearch(' + i + ')">' + i + '</a>';
            paginationHtml += '</li>';
        }

        if (endPage < totalPages) {
            if (endPage < totalPages - 1) {
                paginationHtml += '<li class="disabled"><span>...</span></li>';
            }
            paginationHtml += '<li><a href="javascript:void(0)" onclick="performSearch(' + totalPages + ')">' + totalPages +
                '</a></li>';
        }

        // Next button
        if (page < totalPages) {
            paginationHtml += '<li><a href="javascript:void(0)" onclick="performSearch(' + (page + 1) +
                ')">&raquo;</a></li>';
        } else {
            paginationHtml += '<li class="disabled"><span>&raquo;</span></li>';
        }

        paginationHtml += '</ul>';
        paginationHtml += '<div style="margin-top: 10px; color: #666; font-size: 13px;">';
        paginationHtml += 'Showing page ' + page + ' of ' + totalPages + ' (' + totalCount + ' total leaves)';
        paginationHtml += '</div>';

        $('.pagination-container').html(paginationHtml);
    }

    function resetForm() {
        $('#search_input').val('');
        $('#status_select').val('');
        $('#leave_type_select').val('');
        performSearch(1);
    }

    // View Leave Function
    function viewLeave(leaveId) {
        $.ajax({
            url: 'index.php?r=humanresource/getleavedetails',
            type: 'POST',
            data: {
                leave_id: leaveId,
                _csrf: '<?= Yii::$app->request->getCsrfToken() ?>'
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
        html += '<tr><th>Applicant</th><td><strong>' + (leave.applicant_name || 'Unknown') + '</strong>';
        if (leave.role_name) {
            html += '<br><small><i class="fa fa-user"></i> ' + leave.role_name;
            if (leave.department_name) {
                html += ' | <i class="fa fa-building"></i> ' + leave.department_name;
            }
            html += '</small>';
        }
        html += '</td></tr>';
        html += '<tr><th>Leave Type</th><td><i class="fa fa-tag blue"></i> ' + (leave.leave_type_name || 'N/A') +
            '</td></tr>';
        html += '<tr><th>Date Range</th><td><i class="fa fa-calendar"></i> ' + formatDate(leave.start_date) + ' - ' +
            formatDate(leave.end_date) + '</td></tr>';
        html += '<tr><th>Days</th><td><span class="label label-info">' + days + ' Day' + (days != 1 ? 's' : '') +
            '</span></td></tr>';
        html += '<tr><th>Status</th><td><span class="label label-' + statusColor + '">' + capitalizeFirst(leave.status) +
            '</span></td></tr>';
        html += '<tr><th>Submitted By</th><td>' + (leave.submitted_by_name || '-') + '</td></tr>';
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

    function editLeave(leaveId) {
        window.location.href = 'index.php?r=humanresource/newleave&leave_id=' + leaveId;
    }

    function deleteLeave(leaveId) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'index.php?r=humanresource/deleteleave',
                    type: 'POST',
                    data: {
                        leave_id: leaveId,
                        _csrf: '<?= Yii::$app->request->getCsrfToken() ?>'
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('Deleted!', response.message || 'Leave has been deleted.',
                                'success').then(() => {
                                performSearch(currentPage);
                            });
                        } else {
                            Swal.fire('Error', response.message || 'Failed to delete leave', 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Error', 'Failed to delete leave', 'error');
                    }
                });
            }
        });
    }
</script>