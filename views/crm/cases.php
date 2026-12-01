<?php

use yii\widgets\LinkPager;

// Calculate statistics
$totalCases = count($cases);
$statusStats = [];
$typeStats = [];
$priorityStats = [];

foreach ($cases as $case) {
    // Status count
    $statusStats[$case['case_status']] = ($statusStats[$case['case_status']] ?? 0) + 1;
    // Type count
    $typeStats[$case['case_type']] = ($typeStats[$case['case_type']] ?? 0) + 1;
    // Priority count
    $priorityStats[$case['priority']] = ($priorityStats[$case['priority']] ?? 0) + 1;
}

?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Hidden Data for Modal -->
<div id="users-data" style="display: none;"><?= json_encode($users ?? []) ?></div>
<div id="accounts-data" style="display: none;"><?= json_encode($accounts ?? []) ?></div>
<div id="contacts-data" style="display: none;"><?= json_encode($contacts ?? []) ?></div>

<style>
    .modal-section-title {
        font-size: 14px;
        font-weight: bold;
        color: #4dabf7;
        margin: 15px 0 10px 0;
        padding-bottom: 5px;
        border-bottom: 2px solid #4dabf7;
    }

    .modal-form-row {
        margin-bottom: 12px;
    }

    .modal-form-row label {
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 4px;
        display: block;
        color: #333;
    }

    .modal-form-row .form-control {
        font-size: 13px;
        padding: 6px 10px;
        height: 32px;
    }

    .modal-form-row textarea.form-control {
        height: auto;
    }

    .swal2-popup {
        font-size: 14px;
    }

    .swal2-html-container {
        overflow: visible !important;
        max-height: none !important;
    }

    .swal2-popup {
        overflow: visible !important;
    }

    .pagination-container {
        margin-top: 20px;
        margin-bottom: 20px;
    }

    .pagination {
        display: inline-block;
        padding-left: 0;
        margin: 0;
        border-radius: 4px;
    }

    .pagination>li {
        display: inline;
    }

    .pagination>li>a,
    .pagination>li>span {
        position: relative;
        float: left;
        padding: 6px 12px;
        line-height: 1.42857143;
        text-decoration: none;
        color: #337ab7;
        background-color: #fff;
        border: 1px solid #ddd;
        margin-left: -1px;
    }

    .pagination>li:first-child>a,
    .pagination>li:first-child>span {
        margin-left: 0;
        border-bottom-left-radius: 4px;
        border-top-left-radius: 4px;
    }

    .pagination>li:last-child>a,
    .pagination>li:last-child>span {
        border-bottom-right-radius: 4px;
        border-top-right-radius: 4px;
    }

    .pagination>li>a:hover,
    .pagination>li>span:hover,
    .pagination>li>a:focus,
    .pagination>li>span:focus {
        z-index: 2;
        color: #23527c;
        background-color: #eeeeee;
        border-color: #ddd;
    }

    .pagination>.active>a,
    .pagination>.active>span,
    .pagination>.active>a:hover,
    .pagination>.active>span:hover,
    .pagination>.active>a:focus,
    .pagination>.active>span:focus {
        z-index: 3;
        color: #fff;
        background-color: #337ab7;
        border-color: #337ab7;
        cursor: default;
    }

    .pagination>.disabled>span,
    .pagination>.disabled>span:hover,
    .pagination>.disabled>span:focus,
    .pagination>.disabled>a,
    .pagination>.disabled>a:hover,
    .pagination>.disabled>a:focus {
        color: #777777;
        background-color: #fff;
        border-color: #ddd;
        cursor: not-allowed;
    }

    .text-center {
        text-align: center;
    }
</style>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Home</a>
                </li>
                <li>
                    <a href="index.php?r=crm/dashboard">CRM</a>
                </li>
                <li class="active">Cases</li>
            </ul>

            <div class="nav-search" id="nav-search">
                <?php if ($permissions['can_add']): ?>
                    <span class="input-icon">
                        <button type="button" class="btn btn-primary btn-sm" onclick="showAddCaseModal()">
                            <span class="ace-icon fa fa-plus icon-on-right bigger-110"></span>
                            Add New Case
                        </button>
                    </span>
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
                                <i class="ace-icon fa fa-ticket blue"></i>
                                Total Cases
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="blue"><?= $totalCases ?></h3>
                                <small class="grey">Active cases in system</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h5 class="widget-title">
                                <i class="ace-icon fa fa-exclamation-triangle orange"></i>
                                Open Cases
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="orange"><?= $statusStats['open'] ?? 0 ?></h3>
                                <small class="grey">Need attention</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h5 class="widget-title">
                                <i class="ace-icon fa fa-check-circle green"></i>
                                Resolved Cases
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="green"><?= $statusStats['resolved'] ?? 0 ?></h3>
                                <small class="grey">Successfully resolved</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h5 class="widget-title">
                                <i class="ace-icon fa fa-fire red"></i>
                                Urgent Cases
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="red"><?= $priorityStats['urgent'] ?? 0 ?></h3>
                                <small class="grey">High priority</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="hr hr-18 dotted hr-double"></div>

            <!-- Filter Form -->
            <form id="searchForm">
                <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />
                <fieldset>
                    <div class="row" style="display: flex; align-items: center;">
                        <div class="col-sm-3">
                            <label>Search</label>
                            <input type="text" class="form-control" name="search" id="search_input"
                                placeholder="Title, description, account..." value="<?= htmlspecialchars($search) ?>" />
                        </div>
                        <div class="col-sm-2">
                            <label>Status</label>
                            <select class="form-control" name="status" id="status_select">
                                <option value="">All Status</option>
                                <option value="open" <?= $status === 'open' ? 'selected' : '' ?>>Open</option>
                                <option value="in_progress" <?= $status === 'in_progress' ? 'selected' : '' ?>>In
                                    Progress</option>
                                <option value="resolved" <?= $status === 'resolved' ? 'selected' : '' ?>>Resolved
                                </option>
                                <option value="closed" <?= $status === 'closed' ? 'selected' : '' ?>>Closed</option>
                            </select>
                        </div>
                        <div class="col-sm-2">
                            <label>Priority</label>
                            <select class="form-control" name="priority" id="priority_select">
                                <option value="">All Priority</option>
                                <option value="low" <?= $priority === 'low' ? 'selected' : '' ?>>Low</option>
                                <option value="medium" <?= $priority === 'medium' ? 'selected' : '' ?>>Medium</option>
                                <option value="high" <?= $priority === 'high' ? 'selected' : '' ?>>High</option>
                                <option value="urgent" <?= $priority === 'urgent' ? 'selected' : '' ?>>Urgent</option>
                            </select>
                        </div>
                        <div class="col-sm-2" style="display:flex;flex-direction: column;">
                            <label style="color: transparent">Search</label>
                            <button type="button" class="btn btn-purple btn-sm" onclick="submitForm();showSpinner()">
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

            <!-- Cases Table -->
            <div class="row">
                <div class="col-xs-12">
                    <div style="position: relative;">

                        <!-- Table Overlay with Spinner -->
                        <div id="table-spinner"
                            style="display: none; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(255, 255, 255, 0.8); z-index: 10; text-align: center; padding-top: 150px;">
                            <i class="ace-icon fa fa-spinner fa-spin blue" style="font-size: 48px;"></i>
                            <p style="margin-top: 15px; color: #4dabf7; font-weight: 600;">Loading cases...</p>
                        </div>

                        <div class="widget-box">
                            <div class="widget-header">
                                <h4 class="widget-title">
                                    <i class="ace-icon fa fa-ticket"></i>
                                    Cases Management
                                </h4>
                                <span class="widget-toolbar">
                                    <span class="label label-info arrowed-in-right" id="total-count">
                                        Total: <?= $totalCases ?>
                                    </span>
                                </span>
                            </div>

                            <div class="widget-body">
                                <div class="widget-main">
                                    <div class="table-responsive">
                                        <table id="cases-table" class="table table-striped table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Case Title</th>
                                                    <th>Type</th>
                                                    <th>Status</th>
                                                    <th>Priority</th>
                                                    <th>Account</th>
                                                    <th>Contact</th>
                                                    <th>Assigned To</th>
                                                    <th>Created</th>
                                                    <th class="text-center">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody id="cases_body">
                                                <?php if (empty($cases)): ?>
                                                    <tr>
                                                        <td colspan="9" class="text-center">
                                                            <i class="fa fa-info-circle"></i> No cases found.
                                                            <?php if ($permissions['can_add']): ?>
                                                                <a href="javascript:void(0)" onclick="showAddCaseModal()">Add
                                                                    your first case</a>
                                                            <?php endif; ?>
                                                        </td>
                                                    </tr>
                                                <?php else: ?>
                                                    <?php foreach ($cases as $case): ?>
                                                        <tr>
                                                            <td>
                                                                <strong
                                                                    class="blue"><?= htmlspecialchars($case['case_number']) ?></strong>
                                                                <?php if ($case['description']): ?>
                                                                    <br><small
                                                                        class="grey"><?= htmlspecialchars(substr($case['description'], 0, 50)) ?>...</small>
                                                                <?php endif; ?>
                                                            </td>
                                                            <td>
                                                                <span class="label label-info arrowed-in">
                                                                    <?= ucfirst(str_replace('_', ' ', $case['case_type'])) ?>
                                                                </span>
                                                            </td>
                                                            <td>
                                                                <?php
                                                                $statusColors = [
                                                                    'open' => 'warning',
                                                                    'in_progress' => 'info',
                                                                    'resolved' => 'success',
                                                                    'closed' => 'danger'
                                                                ];
                                                                $color = $statusColors[$case['case_status']] ?? 'default';
                                                                ?>
                                                                <span class="label label-<?= $color ?> arrowed">
                                                                    <?= ucfirst(str_replace('_', ' ', $case['case_status'])) ?>
                                                                </span>
                                                            </td>
                                                            <td>
                                                                <?php
                                                                $priorityColors = [
                                                                    'low' => 'success',
                                                                    'medium' => 'info',
                                                                    'high' => 'warning',
                                                                    'urgent' => 'danger'
                                                                ];
                                                                $color = $priorityColors[$case['priority']] ?? 'default';
                                                                ?>
                                                                <span class="label label-<?= $color ?> arrowed-in-right">
                                                                    <?= ucfirst($case['priority']) ?>
                                                                </span>
                                                            </td>
                                                            <td>
                                                                <?php if ($case['account_name']): ?>
                                                                    <i class="fa fa-building blue"></i>
                                                                    <?= htmlspecialchars($case['account_name']) ?>
                                                                <?php else: ?>
                                                                    <span class="grey">-</span>
                                                                <?php endif; ?>
                                                            </td>
                                                            <td>
                                                                <?php if ($case['contact_name']): ?>
                                                                    <i class="fa fa-user-o"></i>
                                                                    <?= htmlspecialchars($case['contact_name']) ?>
                                                                <?php else: ?>
                                                                    <span class="grey">-</span>
                                                                <?php endif; ?>
                                                            </td>
                                                            <td>
                                                                <?php if ($case['assigned_user']): ?>
                                                                    <i class="fa fa-user-o"></i>
                                                                    <?= htmlspecialchars($case['assigned_user']) ?>
                                                                <?php else: ?>
                                                                    <span class="grey">Unassigned</span>
                                                                <?php endif; ?>
                                                            </td>
                                                            <td><?= date('M d, Y', strtotime($case['created_at'])) ?></td>
                                                            <td class="text-center">
                                                                <div class="action-buttons">
                                                                    <?php if ($permissions['can_edit']): ?>
                                                                        <a class="blue" href="javascript:void(0)"
                                                                            onclick="showEditCaseModal(<?= $case['case_id'] ?>)"
                                                                            title="Edit">
                                                                            <i class="ace-icon fa fa-pencil bigger-130"></i>
                                                                        </a>
                                                                    <?php endif; ?>
                                                                    <?php if ($case['case_status'] != 'resolved' && $permissions['can_edit']): ?>
                                                                        <a class="green" href="javascript:void(0)"
                                                                            onclick="showResolveCaseModal(<?= $case['case_id'] ?>)"
                                                                            title="Resolve">
                                                                            <i class="ace-icon fa fa-check bigger-130"></i>
                                                                        </a>
                                                                    <?php endif; ?>
                                                                    <?php if ($permissions['can_delete']): ?>
                                                                        <a class="red" href="javascript:void(0)"
                                                                            onclick="deleteCase(<?= $case['case_id'] ?>)"
                                                                            title="Delete">
                                                                            <i class="ace-icon fa fa-trash-o bigger-130"></i>
                                                                        </a>
                                                                    <?php endif; ?>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>

                                    <!-- Pagination -->
                                    <div class="pagination-container text-center">
                                        <?= LinkPager::widget([
                                            'pagination' => $pages,
                                            'options' => ['class' => 'pagination justify-content-center'],
                                            'prevPageLabel' => '&laquo; Previous',
                                            'nextPageLabel' => 'Next &raquo;',
                                            'firstPageLabel' => 'First',
                                            'lastPageLabel' => 'Last',
                                            'maxButtonCount' => 5,
                                            'linkOptions' => ['class' => 'page-link'],
                                            'disabledPageCssClass' => 'disabled',
                                            'prevPageCssClass' => 'page-item',
                                            'nextPageCssClass' => 'page-item',
                                            'firstPageCssClass' => 'page-item',
                                            'lastPageCssClass' => 'page-item',
                                            'activePageCssClass' => 'active',
                                        ]); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- /.page-content -->
    </div>
</div>

<script>
    // Get data
    var usersData = JSON.parse($('#users-data').text() || '[]');
    var accountsData = JSON.parse($('#accounts-data').text() || '[]');
    var contactsData = JSON.parse($('#contacts-data').text() || '[]');

    function showAddCaseModal() {
        var usersOptions = '<option value="">-- Select User --</option>';
        usersData.forEach(function(user) {
            usersOptions += `<option value="${user.id}">${user.name}</option>`;
        });

        var accountsOptions = '<option value="">-- Select Account --</option>';
        accountsData.forEach(function(account) {
            accountsOptions += `<option value="${account.account_id}">${account.account_name}</option>`;
        });

        var contactsOptions = '<option value="">-- Select Contact --</option>';
        contactsData.forEach(function(contact) {
            contactsOptions += `<option value="${contact.contact_id}">${contact.name}</option>`;
        });

        Swal.fire({
            title: '<i class="fa fa-ticket"></i> Add New Case',
            html: `
            <div style="text-align: left; padding: 5px;">
                <!-- Case Information Block -->
                <div style=" border-radius: 8px; padding: 12px; margin-bottom: 10px; ">
                    <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #007bff;">
                        <i class="fa fa-info-circle" style="color: #007bff; margin-right: 8px; font-size: 14px;"></i>
                        <h6 style="margin: 0; color: #007bff; font-weight: 600; font-size: 13px;">Case Information</h6>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Case Title <span style="color: red;">*</span></label>
                            <input type="text" id="case_number" class="form-control input-sm" required>
                        </div>
                        <div class="col-sm-3">
                            <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Case Type</label>
                            <select id="case_type" class="form-control input-sm">
                                <option value="support">Support</option>
                                <option value="complaint">Complaint</option>
                                <option value="inquiry">Inquiry</option>
                                <option value="feedback">Feedback</option>
                                <option value="bug_report">Bug Report</option>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Priority</label>
                            <select id="priority" class="form-control input-sm">
                                <option value="low">Low</option>
                                <option value="medium" selected>Medium</option>
                                <option value="high">High</option>
                                <option value="urgent">Urgent</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Case Status & Assignment Block -->
                <div style=" border-radius: 8px; padding: 12px; margin-bottom: 10px;">
                    <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #28a745;">
                        <i class="fa fa-tasks" style="color: #28a745; margin-right: 8px; font-size: 14px;"></i>
                        <h6 style="margin: 0; color: #28a745; font-weight: 600; font-size: 13px;">Status & Assignment</h6>
                    </div>
                    <div class="row">
                        <div class="col-sm-4">
                            <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Case Status</label>
                            <select id="case_status" class="form-control input-sm">
                                <option value="open" selected>Open</option>
                                <option value="in_progress">In Progress</option>
                                <option value="resolved">Resolved</option>
                                <option value="closed">Closed</option>
                            </select>
                        </div>
                        <div class="col-sm-4">
                            <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Assigned To</label>
                            <select id="assigned_to" class="form-control input-sm">
                                ${usersOptions}
                            </select>
                        </div>
                        <div class="col-sm-4">
                            <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Description</label>
                            <textarea id="description" class="form-control input-sm" rows="1"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Related To Block -->
                <div style="  border-radius: 8px; padding: 12px; margin-bottom: 10px; ">
                    <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #ffc107;">
                        <i class="fa fa-link" style="color: #ffc107; margin-right: 8px; font-size: 14px;"></i>
                        <h6 style="margin: 0; color: #ffc107; font-weight: 600; font-size: 13px;">Related To</h6>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Account</label>
                            <select id="account_id" class="form-control input-sm">
                                ${accountsOptions}
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Contact</label>
                            <select id="contact_id" class="form-control input-sm">
                                ${contactsOptions}
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Additional Information Block -->
                <div style=" border-radius: 8px; padding: 12px;">
                    <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #17a2b8;">
                        <i class="fa fa-file-text" style="color: #17a2b8; margin-right: 8px; font-size: 14px;"></i>
                        <h6 style="margin: 0; color: #17a2b8; font-weight: 600; font-size: 13px;">Additional Information</h6>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Resolution</label>
                            <textarea id="resolution" class="form-control input-sm" rows="2"></textarea>
                        </div>
                        <div class="col-sm-6">
                            <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Notes</label>
                            <textarea id="notes" class="form-control input-sm" rows="2"></textarea>
                        </div>
                    </div>
                </div>
            </div>
        `,
            width: '1200px',
            showCancelButton: true,
            confirmButtonColor: '#5cb85c',
            cancelButtonColor: '#d33',
            confirmButtonText: '<i class="fa fa-save"></i> Save Case',
            cancelButtonText: '<i class="fa fa-times"></i> Cancel',
            preConfirm: () => {
                const case_number = document.getElementById('case_number').value;
                if (!case_number) {
                    Swal.showValidationMessage('Case title is required');
                    return false;
                }
                return {
                    case_number: case_number,
                    case_type: document.getElementById('case_type').value,
                    case_status: document.getElementById('case_status').value,
                    priority: document.getElementById('priority').value,
                    description: document.getElementById('description').value,
                    account_id: document.getElementById('account_id').value,
                    contact_id: document.getElementById('contact_id').value,
                    assigned_to: document.getElementById('assigned_to').value,
                    resolution: document.getElementById('resolution').value,
                    notes: document.getElementById('notes').value
                };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                saveCase(result.value);
            }
        });
    }

    function saveCase(data) {
        Swal.fire({
            title: 'Saving...',
            text: 'Creating new case',
            allowOutsideClick: false,
            showConfirmButton: false,
            willOpen: () => {
                Swal.showLoading();
            }
        });

        $.ajax({
            url: 'index.php?r=crm/save-case',
            type: 'POST',
            data: {
                ...data,
                _csrf: '<?= Yii::$app->request->getCsrfToken() ?>'
            },
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.message,
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: response.message
                    });
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to save case'
                });
            }
        });
    }

    function showEditCaseModal(caseId) {
        // Show loading
        Swal.fire({
            title: 'Loading...',
            text: 'Fetching case details',
            allowOutsideClick: false,
            showConfirmButton: false,
            willOpen: () => {
                Swal.showLoading();
            }
        });

        // Get case data
        $.ajax({
            url: 'index.php?r=crm/get-case',
            type: 'GET',
            data: {
                id: caseId
            },
            success: function(caseResponse) {
                if (!caseResponse.success) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Case not found'
                    });
                    return;
                }

                var data = caseResponse.data;
                var usersOptions = '<option value="">-- Select User --</option>';
                usersData.forEach(function(user) {
                    var selected = user.id == data.assigned_to ? 'selected' : '';
                    usersOptions += `<option value="${user.id}" ${selected}>${user.name}</option>`;
                });

                var accountsOptions = '<option value="">-- Select Account --</option>';
                accountsData.forEach(function(account) {
                    var selected = account.account_id == data.account_id ? 'selected' : '';
                    accountsOptions +=
                        `<option value="${account.account_id}" ${selected}>${account.account_name}</option>`;
                });

                var contactsOptions = '<option value="">-- Select Contact --</option>';
                contactsData.forEach(function(contact) {
                    var selected = contact.contact_id == data.contact_id ? 'selected' : '';
                    contactsOptions +=
                        `<option value="${contact.contact_id}" ${selected}>${contact.name}</option>`;
                });

                Swal.fire({
                    title: '<i class="fa fa-edit"></i> Edit Case',
                    html: `
                    <div style="text-align: left; padding: 5px;">
                        <!-- Case Information Block -->
                        <div style="border-radius: 8px; padding: 12px; margin-bottom: 10px; ">
                            <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #007bff;">
                                <i class="fa fa-info-circle" style="color: #007bff; margin-right: 8px; font-size: 14px;"></i>
                                <h6 style="margin: 0; color: #007bff; font-weight: 600; font-size: 13px;">Case Information</h6>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Case Title <span style="color: red;">*</span></label>
                                    <input type="text" id="edit_case_number" class="form-control input-sm" value="${data.case_number || ''}" required>
                                </div>
                                <div class="col-sm-3">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Case Type</label>
                                    <select id="edit_case_type" class="form-control input-sm">
                                        <option value="support" ${data.case_type === 'support' ? 'selected' : ''}>Support</option>
                                        <option value="complaint" ${data.case_type === 'complaint' ? 'selected' : ''}>Complaint</option>
                                        <option value="inquiry" ${data.case_type === 'inquiry' ? 'selected' : ''}>Inquiry</option>
                                        <option value="feedback" ${data.case_type === 'feedback' ? 'selected' : ''}>Feedback</option>
                                        <option value="bug_report" ${data.case_type === 'bug_report' ? 'selected' : ''}>Bug Report</option>
                                    </select>
                                </div>
                                <div class="col-sm-3">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Priority</label>
                                    <select id="edit_priority" class="form-control input-sm">
                                        <option value="low" ${data.priority === 'low' ? 'selected' : ''}>Low</option>
                                        <option value="medium" ${data.priority === 'medium' ? 'selected' : ''}>Medium</option>
                                        <option value="high" ${data.priority === 'high' ? 'selected' : ''}>High</option>
                                        <option value="urgent" ${data.priority === 'urgent' ? 'selected' : ''}>Urgent</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Case Status & Assignment Block -->
                        <div style="border-radius: 8px; padding: 12px; margin-bottom: 10px;">
                            <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #28a745;">
                                <i class="fa fa-tasks" style="color: #28a745; margin-right: 8px; font-size: 14px;"></i>
                                <h6 style="margin: 0; color: #28a745; font-weight: 600; font-size: 13px;">Status & Assignment</h6>
                            </div>
                            <div class="row">
                                <div class="col-sm-4">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Case Status</label>
                                    <select id="edit_case_status" class="form-control input-sm">
                                        <option value="open" ${data.case_status === 'open' ? 'selected' : ''}>Open</option>
                                        <option value="in_progress" ${data.case_status === 'in_progress' ? 'selected' : ''}>In Progress</option>
                                        <option value="resolved" ${data.case_status === 'resolved' ? 'selected' : ''}>Resolved</option>
                                        <option value="closed" ${data.case_status === 'closed' ? 'selected' : ''}>Closed</option>
                                    </select>
                                </div>
                                <div class="col-sm-4">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Assigned To</label>
                                    <select id="edit_assigned_to" class="form-control input-sm">
                                        ${usersOptions}
                                    </select>
                                </div>
                                <div class="col-sm-4">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Description</label>
                                    <textarea id="edit_description" class="form-control input-sm" rows="1">${data.description || ''}</textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Related To Block -->
                        <div style=" border-radius: 8px; padding: 12px; margin-bottom: 10px;">
                            <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #ffc107;">
                                <i class="fa fa-link" style="color: #ffc107; margin-right: 8px; font-size: 14px;"></i>
                                <h6 style="margin: 0; color: #ffc107; font-weight: 600; font-size: 13px;">Related To</h6>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Account</label>
                                    <select id="edit_account_id" class="form-control input-sm">
                                        ${accountsOptions}
                                    </select>
                                </div>
                                <div class="col-sm-6">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Contact</label>
                                    <select id="edit_contact_id" class="form-control input-sm">
                                        ${contactsOptions}
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Additional Information Block -->
                        <div style=" border-radius: 8px; padding: 12px;">
                            <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #17a2b8;">
                                <i class="fa fa-file-text" style="color: #17a2b8; margin-right: 8px; font-size: 14px;"></i>
                                <h6 style="margin: 0; color: #17a2b8; font-weight: 600; font-size: 13px;">Additional Information</h6>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Resolution</label>
                                    <textarea id="edit_resolution" class="form-control input-sm" rows="2">${data.resolution || ''}</textarea>
                                </div>
                                <div class="col-sm-6">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Notes</label>
                                    <textarea id="edit_notes" class="form-control input-sm" rows="2">${data.notes || ''}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                `,
                    width: '1200px',
                    showCancelButton: true,
                    confirmButtonColor: '#5cb85c',
                    cancelButtonColor: '#d33',
                    confirmButtonText: '<i class="fa fa-save"></i> Update Case',
                    cancelButtonText: '<i class="fa fa-times"></i> Cancel',
                    preConfirm: () => {
                        const case_number = document.getElementById('edit_case_number').value;
                        if (!case_number) {
                            Swal.showValidationMessage('Case title is required');
                            return false;
                        }
                        return {
                            case_id: caseId,
                            case_number: case_number,
                            case_type: document.getElementById('edit_case_type').value,
                            case_status: document.getElementById('edit_case_status').value,
                            priority: document.getElementById('edit_priority').value,
                            description: document.getElementById('edit_description').value,
                            account_id: document.getElementById('edit_account_id').value,
                            contact_id: document.getElementById('edit_contact_id').value,
                            assigned_to: document.getElementById('edit_assigned_to').value,
                            resolution: document.getElementById('edit_resolution').value,
                            notes: document.getElementById('edit_notes').value
                        };
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        updateCase(result.value);
                    }
                });
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to load case data'
                });
            }
        });
    }

    function updateCase(data) {
        Swal.fire({
            title: 'Updating...',
            text: 'Saving changes',
            allowOutsideClick: false,
            showConfirmButton: false,
            willOpen: () => {
                Swal.showLoading();
            }
        });

        $.ajax({
            url: 'index.php?r=crm/update-case',
            type: 'POST',
            data: {
                ...data,
                _csrf: '<?= Yii::$app->request->getCsrfToken() ?>'
            },
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.message,
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: response.message
                    });
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to update case'
                });
            }
        });
    }

    function showResolveCaseModal(caseId) {
        Swal.fire({
            title: '<i class="fa fa-check-circle"></i> Resolve Case',
            html: `
                <div style="text-align: left; padding: 10px;">
                    <label style="font-size: 13px; font-weight: 600; margin-bottom: 8px; display: block; color: #495057;">
                        Resolution Notes <span style="color: red;">*</span>
                    </label>
                    <textarea id="resolve_resolution" class="form-control" rows="4" 
                        placeholder="Describe how this case was resolved..." required></textarea>
                    <small class="text-muted" style="display: block; margin-top: 5px;">
                        Provide details about the solution or outcome.
                    </small>
                </div>
            `,
            width: '600px',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#d33',
            confirmButtonText: '<i class="fa fa-check"></i> Mark as Resolved',
            cancelButtonText: '<i class="fa fa-times"></i> Cancel',
            preConfirm: () => {
                const resolution = document.getElementById('resolve_resolution').value;
                if (!resolution) {
                    Swal.showValidationMessage('Resolution notes are required');
                    return false;
                }
                return {
                    case_id: caseId,
                    resolution: resolution
                };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                resolveCase(result.value);
            }
        });
    }

    function resolveCase(data) {
        Swal.fire({
            title: 'Resolving...',
            text: 'Marking case as resolved',
            allowOutsideClick: false,
            showConfirmButton: false,
            willOpen: () => {
                Swal.showLoading();
            }
        });

        $.ajax({
            url: 'index.php?r=crm/resolve-case',
            type: 'POST',
            data: {
                ...data,
                _csrf: '<?= Yii::$app->request->getCsrfToken() ?>'
            },
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Case Resolved!',
                        text: response.message,
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: response.message
                    });
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to resolve case'
                });
            }
        });
    }

    function submitForm() {
        var form = document.getElementById('searchForm');

        $.ajax({
            type: "POST",
            url: 'index.php?r=crm/cases',
            data: $(form).serialize(),
            success: function(data) {
                var $response = $('<div>').html(data);
                var tableBody = $response.find('#cases_body').html();
                var pagination = $response.find('.pagination-container').html();
                var totalCount = $response.find('#total-count').text();

                hideSpinner();

                if (tableBody) {
                    $('#cases_body').html(tableBody);

                    if (pagination) {
                        $('.pagination-container').html(pagination);
                    } else {
                        $('.pagination-container').html('');
                    }

                    if (totalCount) {
                        $('#total-count').text(totalCount);
                    }
                } else {
                    hideSpinner();
                    location.reload();
                }
            },
            error: function() {
                hideSpinner();
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to load cases'
                });
            }
        });
    }

    function showSpinner() {
        $('#table-spinner').show();
    }

    function hideSpinner() {
        $('#table-spinner').hide();
    }

    function resetForm() {
        document.getElementById('search_input').value = '';
        document.getElementById('status_select').value = '';
        document.getElementById('priority_select').value = '';
        window.location.href = 'index.php?r=crm/cases';
    }

    // Handle pagination clicks
    $(document).on('click', '.pagination a', function(e) {
        e.preventDefault();
        var url = $(this).attr('href');

        showSpinner();

        $.ajax({
            type: "GET",
            url: url,
            success: function(data) {
                var $response = $('<div>').html(data);
                var tableBody = $response.find('#cases_body').html();
                var pagination = $response.find('.pagination-container').html();

                hideSpinner();

                if (tableBody) {
                    $('#cases_body').html(tableBody);

                    if (pagination) {
                        $('.pagination-container').html(pagination);
                    }
                }
            },
            error: function() {
                hideSpinner();
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to load page'
                });
            }
        });
    });

    // Allow search on Enter key
    $('#search_input').on('keypress', function(e) {
        if (e.which === 13) {
            e.preventDefault();
            submitForm();
            showSpinner();
        }
    });

    function deleteCase(id) {
        Swal.fire({
            title: 'Delete Case?',
            text: 'Are you sure you want to delete this case? This action cannot be undone.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: '<i class="fa fa-trash"></i> Yes, delete it!',
            cancelButtonText: '<i class="fa fa-times"></i> Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                showSpinner();
                $.ajax({
                    url: 'index.php?r=crm/delete-case',
                    type: 'POST',
                    data: {
                        id: id,
                        _csrf: '<?= Yii::$app->request->getCsrfToken() ?>'
                    },
                    success: function(response) {
                        hideSpinner();
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: response.message,
                                timer: 2000,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: response.message
                            });
                        }
                    },
                    error: function() {
                        hideSpinner();
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Failed to delete case'
                        });
                    }
                });
            }
        });
    }

    // Flash messages
    <?php if (Yii::$app->session->hasFlash('success')): ?>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '<?= Yii::$app->session->getFlash('success') ?>',
            timer: 3000,
            showConfirmButton: false
        });
    <?php endif; ?>

    <?php if (Yii::$app->session->hasFlash('error')): ?>
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: '<?= Yii::$app->session->getFlash('error') ?>',
            timer: 3000,
            showConfirmButton: false
        });
    <?php endif; ?>
</script>