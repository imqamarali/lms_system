<?php

use yii\widgets\LinkPager;

// Calculate statistics
$totalCampaigns = count($campaigns);
$statusStats = [];
$typeStats = [];
$totalBudget = 0;
$totalRevenue = 0;

foreach ($campaigns as $campaign) {
    $statusStats[$campaign['campaign_status']] = ($statusStats[$campaign['campaign_status']] ?? 0) + 1;
    $typeStats[$campaign['campaign_type']] = ($typeStats[$campaign['campaign_type']] ?? 0) + 1;
    $totalBudget += $campaign['budget'] ?? 0;
    $totalRevenue += $campaign['actual_revenue'] ?? 0;
}

?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<div id="users-data" style="display: none;"><?= json_encode($users ?? []) ?></div>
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
                <li class="active">Campaigns</li>
            </ul>

            <div class="nav-search" id="nav-search">
                <?php if ($permissions['can_add']): ?>
                <span class="input-icon">
                    <button type="button" class="btn btn-primary btn-sm" onclick="showAddCampaignModal()">
                        <span class="ace-icon fa fa-plus icon-on-right bigger-110"></span>
                        New Campaign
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
                                <i class="ace-icon fa fa-bullhorn blue"></i>
                                Total Campaigns
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="blue"><?= $totalCampaigns ?></h3>
                                <small class="grey">All campaigns</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h5 class="widget-title">
                                <i class="ace-icon fa fa-play-circle green"></i>
                                Active
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="green"><?= $statusStats['active'] ?? 0 ?></h3>
                                <small class="grey">Running campaigns</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h5 class="widget-title">
                                <i class="ace-icon fa fa-dollar orange"></i>
                                Total Budget
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="orange">$<?= number_format($totalBudget, 2) ?></h3>
                                <small class="grey">Allocated budget</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h5 class="widget-title">
                                <i class="ace-icon fa fa-line-chart purple"></i>
                                Total Revenue
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="purple">$<?= number_format($totalRevenue, 2) ?></h3>
                                <small class="grey">Generated revenue</small>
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
                                placeholder="Campaign name, code..." value="<?= htmlspecialchars($search) ?>" />
                        </div>
                        <div class="col-sm-2">
                            <label>Status</label>
                            <select class="form-control" name="status" id="status_select">
                                <option value="">All Status</option>
                                <option value="planning" <?= $status === 'planning' ? 'selected' : '' ?>>Planning
                                </option>
                                <option value="active" <?= $status === 'active' ? 'selected' : '' ?>>Active</option>
                                <option value="paused" <?= $status === 'paused' ? 'selected' : '' ?>>Paused</option>
                                <option value="completed" <?= $status === 'completed' ? 'selected' : '' ?>>Completed
                                </option>
                                <option value="cancelled" <?= $status === 'cancelled' ? 'selected' : '' ?>>Cancelled
                                </option>
                            </select>
                        </div>
                        <div class="col-sm-2">
                            <label>Type</label>
                            <select class="form-control" name="type" id="type_select">
                                <option value="">All Types</option>
                                <option value="email" <?= $type === 'email' ? 'selected' : '' ?>>Email</option>
                                <option value="sms" <?= $type === 'sms' ? 'selected' : '' ?>>SMS</option>
                                <option value="social" <?= $type === 'social' ? 'selected' : '' ?>>Social Media</option>
                                <option value="webinar" <?= $type === 'webinar' ? 'selected' : '' ?>>Webinar</option>
                                <option value="event" <?= $type === 'event' ? 'selected' : '' ?>>Event</option>
                                <option value="other" <?= $type === 'other' ? 'selected' : '' ?>>Other</option>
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

            <!-- Campaigns Table -->
            <div class="row">
                <div class="col-xs-12">
                    <div style="position: relative;">

                        <!-- Table Overlay with Spinner -->
                        <div id="table-spinner"
                            style="display: none; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(255, 255, 255, 0.8); z-index: 10; text-align: center; padding-top: 150px;">
                            <i class="ace-icon fa fa-spinner fa-spin blue" style="font-size: 48px;"></i>
                            <p style="margin-top: 15px; color: #4dabf7; font-weight: 600;">Loading campaigns...</p>
                        </div>

                        <div class="widget-box">
                            <div class="widget-header">
                                <h4 class="widget-title">
                                    <i class="ace-icon fa fa-bullhorn"></i>
                                    Marketing Campaigns Management
                                </h4>
                                <span class="widget-toolbar">
                                    <span class="label label-info arrowed-in-right" id="total-count">
                                        Total: <?= $totalCampaigns ?>
                                    </span>
                                </span>
                            </div>

                            <div class="widget-body">
                                <div class="widget-main">
                                    <div class="table-responsive">
                                        <table id="campaigns-table"
                                            class="table table-striped table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Campaign Code</th>
                                                    <th>Campaign Name</th>
                                                    <th>Type</th>
                                                    <th>Status</th>
                                                    <th>Duration</th>
                                                    <th>Budget</th>
                                                    <th>Revenue</th>
                                                    <th>Members</th>
                                                    <th>Assigned To</th>
                                                    <th class="text-center">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody id="campaigns_body">
                                                <?php if (empty($campaigns)): ?>
                                                <tr>
                                                    <td colspan="10" class="text-center">
                                                        <i class="fa fa-info-circle"></i> No campaigns found.
                                                        <?php if ($permissions['can_add']): ?>
                                                        <a href="javascript:void(0)"
                                                            onclick="showAddCampaignModal()">Create your first
                                                            campaign</a>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                                <?php else: ?>
                                                <?php foreach ($campaigns as $campaign): ?>
                                                <tr>
                                                    <td>
                                                        <strong
                                                            class="blue"><?= htmlspecialchars($campaign['campaign_code']) ?></strong>
                                                    </td>
                                                    <td>
                                                        <strong><?= htmlspecialchars($campaign['campaign_name']) ?></strong>
                                                        <?php if ($campaign['description']): ?>
                                                        <br><small
                                                            class="grey"><?= htmlspecialchars(substr($campaign['description'], 0, 50)) ?>...</small>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php
                                                                $typeIcons = [
                                                                    'email' => 'envelope',
                                                                    'sms' => 'mobile',
                                                                    'social' => 'share-alt',
                                                                    'webinar' => 'video-camera',
                                                                    'event' => 'calendar',
                                                                    'other' => 'tag'
                                                                ];
                                                                $icon = $typeIcons[$campaign['campaign_type']] ?? 'tag';
                                                                ?>
                                                        <span class="label label-info arrowed-in">
                                                            <i class="fa fa-<?= $icon ?>"></i>
                                                            <?= ucfirst(str_replace('_', ' ', $campaign['campaign_type'])) ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <?php
                                                                $statusColors = [
                                                                    'planning' => 'default',
                                                                    'active' => 'success',
                                                                    'paused' => 'warning',
                                                                    'completed' => 'info',
                                                                    'cancelled' => 'danger'
                                                                ];
                                                                $color = $statusColors[$campaign['campaign_status']] ?? 'default';
                                                                ?>
                                                        <span class="label label-<?= $color ?> arrowed">
                                                            <?= ucfirst($campaign['campaign_status']) ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <?php if ($campaign['start_date'] && $campaign['end_date']): ?>
                                                        <i class="fa fa-calendar-o"></i>
                                                        <?= date('M d', strtotime($campaign['start_date'])) ?> -
                                                        <?= date('M d, Y', strtotime($campaign['end_date'])) ?>
                                                        <?php elseif ($campaign['start_date']): ?>
                                                        <i class="fa fa-calendar-o"></i>
                                                        From <?= date('M d, Y', strtotime($campaign['start_date'])) ?>
                                                        <?php else: ?>
                                                        <span class="grey">Not scheduled</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php if ($campaign['budget']): ?>
                                                        <span
                                                            class="orange">$<?= number_format($campaign['budget'], 2) ?></span>
                                                        <?php else: ?>
                                                        <span class="grey">-</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php if ($campaign['actual_revenue']): ?>
                                                        <span
                                                            class="green">$<?= number_format($campaign['actual_revenue'], 2) ?></span>
                                                        <?php else: ?>
                                                        <span class="grey">$0.00</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td class="text-center">
                                                        <span class="label label-default arrowed-in-right">
                                                            <?= $campaign['members_count'] ?? 0 ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <?php if ($campaign['assigned_user']): ?>
                                                        <i class="fa fa-user-o"></i>
                                                        <?= htmlspecialchars($campaign['assigned_user']) ?>
                                                        <?php else: ?>
                                                        <span class="grey">Unassigned</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td class="text-center">
                                                        <div class="action-buttons">
                                                            <?php if ($permissions['can_edit']): ?>
                                                            <a class="blue" href="javascript:void(0)"
                                                                onclick="showEditCampaignModal(<?= $campaign['campaign_id'] ?>)"
                                                                title="Edit">
                                                                <i class="ace-icon fa fa-pencil bigger-130"></i>
                                                            </a>
                                                            <?php endif; ?>
                                                            <?php if ($permissions['can_delete']): ?>
                                                            <a class="red" href="javascript:void(0)"
                                                                onclick="deleteCampaign(<?= $campaign['campaign_id'] ?>)"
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
// Get users data
var usersData = JSON.parse($('#users-data').text() || '[]');

function showAddCampaignModal() {
    Swal.fire({
        title: '<i class="fa fa-bullhorn"></i> Create New Campaign',
        html: `
            <div style="text-align: left; padding: 5px;">
                <!-- Campaign Information Block -->
                <div style="border-radius: 8px; padding: 12px; margin-bottom: 10px;">
                    <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #007bff;">
                        <i class="fa fa-info-circle" style="color: #007bff; margin-right: 8px; font-size: 14px;"></i>
                        <h6 style="margin: 0; color: #007bff; font-weight: 600; font-size: 13px;">Campaign Information</h6>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Campaign Name <span style="color: red;">*</span></label>
                            <input type="text" id="campaign_name" class="form-control input-sm" required>
                        </div>
                    </div>
                    <div class="row" style="margin-top: 10px;">
                        <div class="col-sm-6">
                            <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Campaign Type</label>
                            <select id="campaign_type" class="form-control input-sm">
                                <option value="email">Email</option>
                                <option value="sms">SMS</option>
                                <option value="social">Social Media</option>
                                <option value="webinar">Webinar</option>
                                <option value="event">Event</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Status</label>
                            <select id="campaign_status" class="form-control input-sm">
                                <option value="planning" selected>Planning</option>
                                <option value="active">Active</option>
                                <option value="paused">Paused</option>
                                <option value="completed">Completed</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Schedule & Budget Block -->
                <div style="border-radius: 8px; padding: 12px; margin-bottom: 10px;">
                    <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #28a745;">
                        <i class="fa fa-calendar" style="color: #28a745; margin-right: 8px; font-size: 14px;"></i>
                        <h6 style="margin: 0; color: #28a745; font-weight: 600; font-size: 13px;">Schedule & Budget</h6>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Start Date</label>
                            <input type="date" id="start_date" class="form-control input-sm">
                        </div>
                        <div class="col-sm-6">
                            <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">End Date</label>
                            <input type="date" id="end_date" class="form-control input-sm">
                        </div>
                    </div>
                    <div class="row" style="margin-top: 10px;">
                        <div class="col-sm-6">
                            <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Budget ($)</label>
                            <input type="number" step="0.01" id="budget" class="form-control input-sm" placeholder="0.00">
                        </div>
                        <div class="col-sm-6">
                            <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Expected Revenue ($)</label>
                            <input type="number" step="0.01" id="expected_revenue" class="form-control input-sm" placeholder="0.00">
                        </div>
                    </div>
                </div>

                <!-- Details Block -->
                <div style="border-radius: 8px; padding: 12px; margin-bottom: 10px;">
                    <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #ffc107;">
                        <i class="fa fa-file-text" style="color: #ffc107; margin-right: 8px; font-size: 14px;"></i>
                        <h6 style="margin: 0; color: #ffc107; font-weight: 600; font-size: 13px;">Campaign Details</h6>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Target Audience</label>
                            <input type="text" id="target_audience" class="form-control input-sm" placeholder="e.g., Parents with children age 5-10">
                        </div>
                        <div class="col-sm-6">
                            <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Assigned To</label>
                            <select id="assigned_to" class="form-control input-sm">
                                <option value="">Select User</option>
                                ${usersData.map(user => `<option value="${user.id}">${user.name}</option>`).join('')}
                            </select>
                        </div>
                    </div>
                    <div class="row" style="margin-top: 10px;">
                        <div class="col-sm-12">
                            <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Description</label>
                            <textarea id="description" class="form-control input-sm" rows="2" placeholder="Campaign description..."></textarea>
                        </div>
                    </div>
                    <div class="row" style="margin-top: 10px;">
                        <div class="col-sm-12">
                            <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Objectives</label>
                            <textarea id="objectives" class="form-control input-sm" rows="2" placeholder="Campaign objectives..."></textarea>
                        </div>
                    </div>
                </div>
            </div>
        `,
        width: '1200px',
        showCancelButton: true,
        confirmButtonColor: '#5cb85c',
        cancelButtonColor: '#d33',
        confirmButtonText: '<i class="fa fa-save"></i> Save Campaign',
        cancelButtonText: '<i class="fa fa-times"></i> Cancel',
        preConfirm: () => {
            const campaignName = document.getElementById('campaign_name').value;
            if (!campaignName) {
                Swal.showValidationMessage('Campaign name is required');
                return false;
            }
            return {
                campaign_name: campaignName,
                campaign_type: document.getElementById('campaign_type').value,
                campaign_status: document.getElementById('campaign_status').value,
                start_date: document.getElementById('start_date').value,
                end_date: document.getElementById('end_date').value,
                budget: document.getElementById('budget').value,
                expected_revenue: document.getElementById('expected_revenue').value,
                target_audience: document.getElementById('target_audience').value,
                assigned_to: document.getElementById('assigned_to').value,
                description: document.getElementById('description').value,
                objectives: document.getElementById('objectives').value,
            };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            saveCampaign(result.value);
        }
    });
}

function saveCampaign(data) {
    Swal.fire({
        title: 'Saving...',
        text: 'Creating new campaign',
        allowOutsideClick: false,
        showConfirmButton: false,
        willOpen: () => {
            Swal.showLoading();
        }
    });

    $.ajax({
        url: 'index.php?r=crm/save-campaign',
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
                text: 'Failed to save campaign'
            });
        }
    });
}

function showEditCampaignModal(campaignId) {
    // Show loading
    Swal.fire({
        title: 'Loading...',
        text: 'Fetching campaign details',
        allowOutsideClick: false,
        showConfirmButton: false,
        willOpen: () => {
            Swal.showLoading();
        }
    });

    // Get campaign data
    $.ajax({
        url: 'index.php?r=crm/get-campaign',
        type: 'GET',
        data: {
            id: campaignId
        },
        success: function(response) {
            if (!response.success) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Campaign not found'
                });
                return;
            }

            var data = response.data;

            Swal.fire({
                title: '<i class="fa fa-edit"></i> Edit Campaign',
                html: `
                    <div style="text-align: left; padding: 5px;">
                        <!-- Campaign Information Block -->
                        <div style="border-radius: 8px; padding: 12px; margin-bottom: 10px;">
                            <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #007bff;">
                                <i class="fa fa-info-circle" style="color: #007bff; margin-right: 8px; font-size: 14px;"></i>
                                <h6 style="margin: 0; color: #007bff; font-weight: 600; font-size: 13px;">Campaign Information</h6>
                            </div>
                            <div class="row">
                                <div class="col-sm-12">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Campaign Code</label>
                                    <input type="text" class="form-control input-sm" value="${data.campaign_code || ''}" disabled>
                                </div>
                            </div>
                            <div class="row" style="margin-top: 10px;">
                                <div class="col-sm-12">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Campaign Name <span style="color: red;">*</span></label>
                                    <input type="text" id="edit_campaign_name" class="form-control input-sm" value="${data.campaign_name || ''}" required>
                                </div>
                            </div>
                            <div class="row" style="margin-top: 10px;">
                                <div class="col-sm-6">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Campaign Type</label>
                                    <select id="edit_campaign_type" class="form-control input-sm">
                                        <option value="email" ${data.campaign_type === 'email' ? 'selected' : ''}>Email</option>
                                        <option value="sms" ${data.campaign_type === 'sms' ? 'selected' : ''}>SMS</option>
                                        <option value="social" ${data.campaign_type === 'social' ? 'selected' : ''}>Social Media</option>
                                        <option value="webinar" ${data.campaign_type === 'webinar' ? 'selected' : ''}>Webinar</option>
                                        <option value="event" ${data.campaign_type === 'event' ? 'selected' : ''}>Event</option>
                                        <option value="other" ${data.campaign_type === 'other' ? 'selected' : ''}>Other</option>
                                    </select>
                                </div>
                                <div class="col-sm-6">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Status</label>
                                    <select id="edit_campaign_status" class="form-control input-sm">
                                        <option value="planning" ${data.campaign_status === 'planning' ? 'selected' : ''}>Planning</option>
                                        <option value="active" ${data.campaign_status === 'active' ? 'selected' : ''}>Active</option>
                                        <option value="paused" ${data.campaign_status === 'paused' ? 'selected' : ''}>Paused</option>
                                        <option value="completed" ${data.campaign_status === 'completed' ? 'selected' : ''}>Completed</option>
                                        <option value="cancelled" ${data.campaign_status === 'cancelled' ? 'selected' : ''}>Cancelled</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Schedule & Budget Block -->
                        <div style="border-radius: 8px; padding: 12px; margin-bottom: 10px;">
                            <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #28a745;">
                                <i class="fa fa-calendar" style="color: #28a745; margin-right: 8px; font-size: 14px;"></i>
                                <h6 style="margin: 0; color: #28a745; font-weight: 600; font-size: 13px;">Schedule & Budget</h6>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Start Date</label>
                                    <input type="date" id="edit_start_date" class="form-control input-sm" value="${data.start_date || ''}">
                                </div>
                                <div class="col-sm-6">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">End Date</label>
                                    <input type="date" id="edit_end_date" class="form-control input-sm" value="${data.end_date || ''}">
                                </div>
                            </div>
                            <div class="row" style="margin-top: 10px;">
                                <div class="col-sm-6">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Budget ($)</label>
                                    <input type="number" step="0.01" id="edit_budget" class="form-control input-sm" value="${data.budget || ''}">
                                </div>
                                <div class="col-sm-6">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Actual Cost ($)</label>
                                    <input type="number" step="0.01" id="edit_actual_cost" class="form-control input-sm" value="${data.actual_cost || ''}">
                                </div>
                            </div>
                            <div class="row" style="margin-top: 10px;">
                                <div class="col-sm-6">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Expected Revenue ($)</label>
                                    <input type="number" step="0.01" id="edit_expected_revenue" class="form-control input-sm" value="${data.expected_revenue || ''}">
                                </div>
                                <div class="col-sm-6">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Actual Revenue ($)</label>
                                    <input type="number" step="0.01" id="edit_actual_revenue" class="form-control input-sm" value="${data.actual_revenue || ''}">
                                </div>
                            </div>
                        </div>

                        <!-- Details Block -->
                        <div style="border-radius: 8px; padding: 12px;">
                            <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #ffc107;">
                                <i class="fa fa-file-text" style="color: #ffc107; margin-right: 8px; font-size: 14px;"></i>
                                <h6 style="margin: 0; color: #ffc107; font-weight: 600; font-size: 13px;">Campaign Details</h6>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Target Audience</label>
                                    <input type="text" id="edit_target_audience" class="form-control input-sm" value="${data.target_audience || ''}">
                                </div>
                                <div class="col-sm-6">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Assigned To</label>
                                    <select id="edit_assigned_to" class="form-control input-sm">
                                        <option value="">Select User</option>
                                        ${usersData.map(user => `<option value="${user.id}" ${data.assigned_to == user.id ? 'selected' : ''}>${user.name}</option>`).join('')}
                                    </select>
                                </div>
                            </div>
                            <div class="row" style="margin-top: 10px;">
                                <div class="col-sm-12">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Description</label>
                                    <textarea id="edit_description" class="form-control input-sm" rows="2">${data.description || ''}</textarea>
                                </div>
                            </div>
                            <div class="row" style="margin-top: 10px;">
                                <div class="col-sm-12">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Objectives</label>
                                    <textarea id="edit_objectives" class="form-control input-sm" rows="2">${data.objectives || ''}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                `,
                width: '1200px',
                showCancelButton: true,
                confirmButtonColor: '#5cb85c',
                cancelButtonColor: '#d33',
                confirmButtonText: '<i class="fa fa-save"></i> Update Campaign',
                cancelButtonText: '<i class="fa fa-times"></i> Cancel',
                preConfirm: () => {
                    const campaignName = document.getElementById('edit_campaign_name').value;
                    if (!campaignName) {
                        Swal.showValidationMessage('Campaign name is required');
                        return false;
                    }
                    return {
                        campaign_id: campaignId,
                        campaign_name: campaignName,
                        campaign_type: document.getElementById('edit_campaign_type').value,
                        campaign_status: document.getElementById('edit_campaign_status').value,
                        start_date: document.getElementById('edit_start_date').value,
                        end_date: document.getElementById('edit_end_date').value,
                        budget: document.getElementById('edit_budget').value,
                        actual_cost: document.getElementById('edit_actual_cost').value,
                        expected_revenue: document.getElementById('edit_expected_revenue')
                            .value,
                        actual_revenue: document.getElementById('edit_actual_revenue').value,
                        target_audience: document.getElementById('edit_target_audience').value,
                        assigned_to: document.getElementById('edit_assigned_to').value,
                        description: document.getElementById('edit_description').value,
                        objectives: document.getElementById('edit_objectives').value,
                    };
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    updateCampaign(result.value);
                }
            });
        },
        error: function() {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Failed to load campaign data'
            });
        }
    });
}

function updateCampaign(data) {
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
        url: 'index.php?r=crm/update-campaign',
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
                text: 'Failed to update campaign'
            });
        }
    });
}

function deleteCampaign(id) {
    Swal.fire({
        title: 'Delete Campaign?',
        text: 'Are you sure you want to delete this campaign? This action cannot be undone.',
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
                url: 'index.php?r=crm/delete-campaign',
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
                        text: 'Failed to delete campaign'
                    });
                }
            });
        }
    });
}

function submitForm() {
    var form = document.getElementById('searchForm');

    $.ajax({
        type: "POST",
        url: 'index.php?r=crm/campaigns',
        data: $(form).serialize(),
        success: function(data) {
            var $response = $('<div>').html(data);
            var tableBody = $response.find('#campaigns_body').html();
            var pagination = $response.find('.pagination-container').html();
            var totalCount = $response.find('#total-count').text();

            hideSpinner();

            if (tableBody) {
                $('#campaigns_body').html(tableBody);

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
                text: 'Failed to load campaigns'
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
    document.getElementById('type_select').value = '';
    window.location.href = 'index.php?r=crm/campaigns';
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
            var tableBody = $response.find('#campaigns_body').html();
            var pagination = $response.find('.pagination-container').html();

            hideSpinner();

            if (tableBody) {
                $('#campaigns_body').html(tableBody);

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