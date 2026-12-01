<?php

use yii\widgets\LinkPager;

// Calculate statistics
$totalLeads = count($leads);
$statusStats = [];
$sourceStats = [];
$scoreTotal = 0;
$scoreCount = 0;

foreach ($leads as $lead) {
    // Status count
    $statusStats[$lead['lead_status']] = ($statusStats[$lead['lead_status']] ?? 0) + 1;
    // Source count
    $sourceStats[$lead['lead_source']] = ($sourceStats[$lead['lead_source']] ?? 0) + 1;
    // Average score
    if ($lead['lead_score'] > 0) {
        $scoreTotal += $lead['lead_score'];
        $scoreCount++;
    }
}

$avgScore = $scoreCount > 0 ? round($scoreTotal / $scoreCount) : 0;

?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Hidden Users Data for Modal -->
<div id="users-data" style="display: none;"><?= json_encode($users ?? []) ?></div>
<div id="meta-config-data" style="display: none;"><?= json_encode($metaConfigDetails ?? [], JSON_UNESCAPED_UNICODE) ?>
</div>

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

    .meta-config-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 1px;
        margin-top: 18px;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        overflow: hidden;
        background: #ffffff;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.05);
    }

    .meta-config-row {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
        padding: 12px 14px;
        border-bottom: 1px solid #f1f3f5;
        font-size: 13px;
        background: linear-gradient(90deg, rgba(248, 250, 252, 0.35), rgba(255, 255, 255, 0.85));
    }

    .meta-config-row:last-child {
        border-bottom: none;
    }

    .meta-config-label {
        color: #0b4892;
        font-weight: 600;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }

    .meta-config-value {
        width: 100%;
        text-align: left;
    }

    .meta-config-value code {
        background: #f3f4f6;
        border-radius: 4px;
        padding: 3px 6px;
        display: inline-block;
        max-width: 320px;
        overflow-wrap: anywhere;
    }

    .meta-config-copy {
        margin-left: 6px;
        padding: 2px 8px;
        font-size: 11px;
        border: 1px solid #ced4da;
    }

    .meta-config-alert {
        margin-top: 12px;
        padding: 10px 12px;
        border-radius: 4px;
        background: #fff4e5;
        color: #8a6d3b;
        font-size: 12px;
        text-align: left;
    }

    .meta-config-status {
        margin-top: 8px;
        text-align: left;
        font-size: 13px;
    }

    .meta-config-wrapper {
        text-align: left;
    }

    .meta-config-section {
        margin-top: 18px;
    }

    .meta-config-section-row {
        display: flex;
        gap: 16px;
        margin-top: 18px;
    }

    .meta-config-section-row .meta-config-section {
        flex: 1;
        margin-top: 0;
    }

    .meta-config-section-title {
        font-size: 13px;
        font-weight: 700;
        color: #0b4892;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 8px;
    }

    .meta-config-section-title i {
        color: #4dabf7;
    }

    .meta-config-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #f1f5f9;
        color: #0b4892;
        padding: 6px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        margin-top: 6px;
    }

    .meta-config-steps {
        margin-top: 16px;
        background: #f8f9fb;
        border: 1px solid #e9edf5;
        border-radius: 6px;
        padding: 14px 16px;
    }

    .meta-config-steps ol {
        margin: 0;
    }

    .meta-config-footnote {
        margin-top: 14px;
        font-size: 12px;
        color: #6b7280;
    }

    .meta-config-title {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        font-size: 15px;
    }

    .meta-config-title-text {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .meta-config-title .meta-config-badge {
        margin-top: 0;
    }

    .meta-config-editor-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 12px;
    }

    .meta-config-editor-note {
        font-size: 12px;
        color: #6b7280;
        margin-top: 4px;
    }

    .meta-config-alert--compact {
        margin-top: 12px;
        font-size: 12px;
        padding: 10px 12px;
    }

    .meta-config-section[data-compact="true"] .meta-config-row {
        flex-direction: row;
        align-items: center;
        justify-content: space-between;
        font-size: 12px;
        padding: 10px 12px;
    }

    .meta-config-section[data-compact="true"] .meta-config-label {
        font-size: 11px;
        letter-spacing: 0.04em;
        min-width: 140px;
    }

    .meta-config-section[data-compact="true"] .meta-config-value {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
        font-size: 12px;
    }

    .meta-config-section[data-compact="true"] .meta-config-value code {
        font-size: 12px;
        padding: 2px 6px;
    }

    .meta-config-row--split {
        flex-direction: row;
        gap: 16px;
    }

    .meta-config-row--split .meta-config-cell {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .meta-config-row--split .meta-config-value {
        justify-content: flex-start;
        width: 100%;
    }

    .meta-config-row--split .meta-config-value code {
        max-width: 100%;
    }

    .label-pill {
        display: inline-block;
        padding: 4px 8px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 600;
        background: #fde68a;
        color: #854d0e;
    }

    .meta-inline-group {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-right: auto;
    }

    .meta-inline-title {
        font-size: 12px;
        font-weight: 700;
        color: #0b4892;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .meta-inline-status {
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 600;
    }

    .meta-inline-status.enabled {
        background: #ecfdf5;
        color: #047857;
    }

    .meta-inline-status.disabled {
        background: #fef2f2;
        color: #b91c1c;
    }

    .meta-edit-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 14px 18px;
        margin-top: 16px;
    }

    .meta-edit-field label {
        font-size: 12px;
        font-weight: 600;
        color: #4a5568;
        margin-bottom: 4px;
        display: block;
        text-align: left;
    }

    .meta-edit-field label span {
        color: #d97706;
        margin-left: 3px;
    }

    .meta-edit-field--full {
        grid-column: 1 / -1;
    }

    .meta-edit-field input,
    .meta-edit-field select,
    .meta-edit-field textarea {
        width: 100%;
        border: 1px solid #d1d5db;
        border-radius: 4px;
        padding: 7px 9px;
        font-size: 13px;
        background: #ffffff;
        resize: vertical;
    }

    .meta-edit-switch {
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 600;
        color: #0b4892;
        margin-top: 4px;
    }

    .meta-edit-switch input[type="checkbox"] {
        width: 18px;
        height: 18px;
    }

    .meta-config-form-note {
        font-size: 12px;
        color: #6b7280;
        margin-top: 12px;
    }

    .swal2-popup.meta-config-modal,
    .swal2-popup.meta-config-editor-modal {
        padding: 18px 24px;
    }

    .swal2-popup.meta-config-modal .swal2-html-container,
    .swal2-popup.meta-config-editor-modal .swal2-html-container {
        max-height: none !important;
        overflow: visible !important;
        margin: 0;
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
                <li class="active">Leads</li>
            </ul>

            <div class="nav-search" id="nav-search" style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
                <div class="meta-inline-group">
                    <span class="meta-inline-title">
                        <i class="fa fa-bullhorn"></i> Meta Lead Ads Integration
                    </span>
                    <span id="meta-inline-status"
                        class="meta-inline-status <?= $metaIntegrationEnabled ? 'enabled' : 'disabled' ?>">
                        <?= $metaIntegrationEnabled ? 'Enabled' : 'Disabled' ?>
                    </span>
                    <button type="button" class="btn btn-default btn-sm" onclick="showMetaSetupGuide()">
                        <i class="fa fa-graduation-cap"></i> Meta Setup
                    </button>
                    <?php if ($permissions['can_edit']): ?>
                        <button type="button" class="btn btn-warning btn-sm" onclick="showMetaConfigEditor()">
                            <i class="fa fa-edit"></i> Edit Settings
                        </button>
                    <?php endif; ?>
                    <button type="button" class="btn btn-info btn-sm" onclick="showMetaConfig()">
                        <i class="fa fa-cogs"></i> Meta Lead Configuration
                    </button>
                </div>
                <?php if ($permissions['can_add']): ?>
                    <button type="button" class="btn btn-success btn-sm" id="meta-sync-btn"
                        style="<?= $metaIntegrationEnabled ? '' : 'display:none;' ?>" onclick="syncMetaLeads()">
                        <i class="fa fa-refresh"></i> Load Leads
                    </button>
                <?php endif; ?>
                <?php if ($permissions['can_add']): ?>
                    <button type="button" class="btn btn-primary btn-sm" onclick="showAddLeadModal()">
                        <span class="ace-icon fa fa-plus icon-on-right bigger-110"></span>
                        Add New Lead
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
                                <i class="ace-icon fa fa-users blue"></i>
                                Total Leads
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="blue"><?= $totalLeads ?></h3>
                                <small class="grey">Active leads in system</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h5 class="widget-title">
                                <i class="ace-icon fa fa-check-circle green"></i>
                                Qualified Leads
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="green"><?= $statusStats['qualified'] ?? 0 ?></h3>
                                <small class="grey">Ready for conversion</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h5 class="widget-title">
                                <i class="ace-icon fa fa-star orange"></i>
                                Avg Lead Score
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="<?= $avgScore >= 70 ? 'green' : ($avgScore >= 40 ? 'orange' : 'grey') ?>">
                                    <?= $avgScore ?>
                                </h3>
                                <small class="grey">Out of 100</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h5 class="widget-title">
                                <i class="ace-icon fa fa-trophy purple"></i>
                                Converted
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="purple"><?= $statusStats['converted'] ?? 0 ?></h3>
                                <small class="grey">Successful conversions</small>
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
                                placeholder="Name, email, company..." value="<?= htmlspecialchars($search) ?>" />
                        </div>
                        <div class="col-sm-2">
                            <label>Status</label>
                            <select class="form-control" name="status" id="status_select">
                                <option value="">All Status</option>
                                <option value="new" <?= $status === 'new' ? 'selected' : '' ?>>New</option>
                                <option value="contacted" <?= $status === 'contacted' ? 'selected' : '' ?>>Contacted
                                </option>
                                <option value="qualified" <?= $status === 'qualified' ? 'selected' : '' ?>>Qualified
                                </option>
                                <option value="unqualified" <?= $status === 'unqualified' ? 'selected' : '' ?>>
                                    Unqualified</option>
                                <option value="converted" <?= $status === 'converted' ? 'selected' : '' ?>>Converted
                                </option>
                                <option value="lost" <?= $status === 'lost' ? 'selected' : '' ?>>Lost</option>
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

            <!-- Leads Table -->
            <div class="row">
                <div class="col-xs-12">
                    <div style="position: relative;">

                        <!-- Table Overlay with Spinner -->
                        <div id="table-spinner"
                            style="display: none; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(255, 255, 255, 0.8); z-index: 10; text-align: center; padding-top: 150px;">
                            <i class="ace-icon fa fa-spinner fa-spin blue" style="font-size: 48px;"></i>
                            <p style="margin-top: 15px; color: #4dabf7; font-weight: 600;">Loading leads...</p>
                        </div>

                        <div class="widget-box">
                            <div class="widget-header">
                                <h4 class="widget-title">
                                    <i class="ace-icon fa fa-users"></i>
                                    Leads Management
                                </h4>
                                <span class="widget-toolbar">
                                    <span class="label label-info arrowed-in-right" id="total-count">
                                        Total: <?= $totalLeads ?>
                                    </span>
                                </span>
                            </div>

                            <div class="widget-body">
                                <div class="widget-main">
                                    <div class="table-responsive">
                                        <table id="leads-table" class="table table-striped table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Lead Code</th>
                                                    <th>Name</th>
                                                    <th>Company</th>
                                                    <th>Contact</th>
                                                    <th>Source</th>
                                                    <th>Score</th>
                                                    <th>Status</th>
                                                    <th>Assigned To</th>
                                                    <th>Created</th>
                                                    <th class="text-center">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody id="leads_body">
                                                <?php if (empty($leads)): ?>
                                                    <tr>
                                                        <td colspan="10" class="text-center">
                                                            <i class="fa fa-info-circle"></i> No leads found.
                                                            <?php if ($permissions['can_add']): ?>
                                                                <a href="javascript:void(0)" onclick="showAddLeadModal()">Add
                                                                    your first lead</a>
                                                            <?php endif; ?>
                                                        </td>
                                                    </tr>
                                                <?php else: ?>
                                                    <?php foreach ($leads as $lead): ?>
                                                        <tr>
                                                            <td>
                                                                <strong
                                                                    class="blue"><?= htmlspecialchars($lead['lead_code']) ?></strong>
                                                            </td>
                                                            <td>
                                                                <strong><?= htmlspecialchars($lead['first_name'] . ' ' . ($lead['last_name'] ?? '')) ?></strong>
                                                                <?php if ($lead['job_title']): ?>
                                                                    <br><small
                                                                        class="grey"><?= htmlspecialchars($lead['job_title']) ?></small>
                                                                <?php endif; ?>
                                                            </td>
                                                            <td>
                                                                <?php if ($lead['company_name']): ?>
                                                                    <i class="fa fa-building blue"></i>
                                                                    <?= htmlspecialchars($lead['company_name']) ?>
                                                                <?php else: ?>
                                                                    <span class="grey">-</span>
                                                                <?php endif; ?>
                                                            </td>
                                                            <td>
                                                                <?php if ($lead['email']): ?>
                                                                    <i class="fa fa-envelope"></i>
                                                                    <?= htmlspecialchars($lead['email']) ?><br>
                                                                <?php endif; ?>
                                                                <?php if ($lead['phone']): ?>
                                                                    <i class="fa fa-phone"></i>
                                                                    <?= htmlspecialchars($lead['phone']) ?>
                                                                <?php endif; ?>
                                                                <?php if (!$lead['email'] && !$lead['phone']): ?>
                                                                    <span class="grey">-</span>
                                                                <?php endif; ?>
                                                            </td>
                                                            <td>
                                                                <span class="label label-info arrowed-in">
                                                                    <?= ucfirst(str_replace('_', ' ', $lead['lead_source'])) ?>
                                                                </span>
                                                            </td>
                                                            <td class="text-center">
                                                                <?php if ($lead['lead_score'] > 0): ?>
                                                                    <?php
                                                                    $scoreColor = $lead['lead_score'] >= 70 ? 'success' : ($lead['lead_score'] >= 40 ? 'warning' : 'default');
                                                                    ?>
                                                                    <span class="label label-<?= $scoreColor ?> arrowed-in-right">
                                                                        <?= $lead['lead_score'] ?>
                                                                    </span>
                                                                <?php else: ?>
                                                                    <span class="grey">-</span>
                                                                <?php endif; ?>
                                                            </td>
                                                            <td>
                                                                <?php
                                                                $statusColors = [
                                                                    'new' => 'info',
                                                                    'contacted' => 'purple',
                                                                    'qualified' => 'success',
                                                                    'unqualified' => 'warning',
                                                                    'converted' => 'success',
                                                                    'lost' => 'danger'
                                                                ];
                                                                $color = $statusColors[$lead['lead_status']] ?? 'default';
                                                                ?>
                                                                <span class="label label-<?= $color ?> arrowed">
                                                                    <?= ucfirst($lead['lead_status']) ?>
                                                                </span>
                                                            </td>
                                                            <td>
                                                                <?php if ($lead['assigned_user']): ?>
                                                                    <i class="fa fa-user-o"></i>
                                                                    <?= htmlspecialchars($lead['assigned_user']) ?>
                                                                <?php else: ?>
                                                                    <span class="grey">Unassigned</span>
                                                                <?php endif; ?>
                                                            </td>
                                                            <td><?= date('M d, Y', strtotime($lead['created_at'])) ?></td>
                                                            <td class="text-center">
                                                                <div class="action-buttons">
                                                                    <?php if ($permissions['can_edit']): ?>
                                                                        <a class="blue" href="javascript:void(0)"
                                                                            onclick="showEditLeadModal(<?= $lead['lead_id'] ?>)"
                                                                            title="Edit">
                                                                            <i class="ace-icon fa fa-pencil bigger-130"></i>
                                                                        </a>
                                                                    <?php endif; ?>
                                                                    <?php if ($permissions['can_delete']): ?>
                                                                        <a class="red" href="javascript:void(0)"
                                                                            onclick="deleteLead(<?= $lead['lead_id'] ?>)"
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
    const csrfToken = '<?= Yii::$app->request->csrfToken ?>';
    let metaConfig = JSON.parse($('#meta-config-data').text() || '{}');

    function syncMetaLeads() {
        if (!metaConfig.enabled) {
            Swal.fire({
                icon: 'warning',
                title: '<i class="fa fa-exclamation-triangle"></i> Integration Disabled',
                text: 'Enable the Meta Lead Ads integration before syncing leads.',
                confirmButtonText: 'Close'
            });
            return;
        }

        Swal.fire({
            title: '<i class="fa fa-facebook-square"></i> Syncing Meta Leads',
            html: '<p style="margin: 8px 0;">Fetching the latest leads from Meta Lead Ads...</p>',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();

                $.ajax({
                    url: '<?= \yii\helpers\Url::to(['crm/sync-metaleads']) ?>',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        _csrf: csrfToken
                    },
                    success: function(response) {
                        if (response.success) {
                            const summary = response.summary || {};
                            const formsProcessed = summary.forms_processed !== undefined ? summary
                                .forms_processed : 0;
                            const leadsFetched = summary.leads_fetched !== undefined ? summary
                                .leads_fetched : 0;
                            const leadsCreated = summary.leads_created !== undefined ? summary
                                .leads_created : 0;
                            const duplicates = summary.duplicates !== undefined ? summary
                                .duplicates : 0;

                            let html = '<div style="text-align:left;margin-top:10px;">' +
                                '<p style="margin-bottom:8px;">Meta leads sync completed successfully.</p>' +
                                '<ul style="list-style:disc;padding-left:20px;font-size:13px;">' +
                                `<li>Forms processed: <strong>${formsProcessed}</strong></li>` +
                                `<li>Leads fetched: <strong>${leadsFetched}</strong></li>` +
                                `<li>New leads created: <strong>${leadsCreated}</strong></li>` +
                                `<li>Duplicates ignored: <strong>${duplicates}</strong></li>` +
                                '</ul>';

                            if (summary.errors && summary.errors.length) {
                                html +=
                                    '<div style="margin-top:10px;"><strong>Warnings:</strong><br><small>' +
                                    summary.errors.map(function(err) {
                                        return `<div style="margin-top:4px;">- ${err}</div>`;
                                    }).join('') +
                                    '</small></div>';
                            }

                            html += '</div>';

                            Swal.fire({
                                icon: 'success',
                                title: '<i class="fa fa-check-circle"></i> Sync Complete',
                                html: html,
                                confirmButtonText: 'Reload Leads',
                                confirmButtonColor: '#28a745'
                            }).then(() => {
                                window.location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'warning',
                                title: '<i class="fa fa-exclamation-triangle"></i> Sync Failed',
                                html: `<p style="font-size:14px;">${response.message || 'Unable to sync leads. Please verify your Meta configuration.'}</p>`,
                                confirmButtonText: 'Close'
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: '<i class="fa fa-times-circle"></i> Request Failed',
                            html: '<p style="font-size:14px;">Unable to contact the server. Please try again.</p>',
                            confirmButtonText: 'Close'
                        });
                    }
                });
            }
        });
    }

    function escapeHtml(value) {
        if (value === null || value === undefined) {
            return '';
        }
        return String(value).replace(/[&<>"'`]/g, function(match) {
            const map = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;',
                '`': '&#x60;'
            };
            return map[match] || match;
        });
    }

    function escapeAttr(value) {
        return escapeHtml(value).replace(/"/g, '&quot;');
    }

    function hasConfigValue(value) {
        if (value === null || value === undefined) {
            return false;
        }
        if (typeof value === 'string') {
            return value.trim() !== '';
        }
        return true;
    }

    function buildConfigValue(value, options) {
        const opts = Object.assign({
            copyable: false,
            placeholder: 'Not configured',
            masked: false
        }, options || {});

        const hasValue = hasConfigValue(value);
        let displayValue;

        if (opts.masked && hasValue) {
            displayValue = `<span class="text-success"><i class="fa fa-lock"></i> Stored securely</span>`;
        } else if (hasValue) {
            displayValue = `<code>${escapeHtml(value)}</code>`;
        } else {
            displayValue =
                `<span class="label-pill"><i class="fa fa-exclamation-circle"></i> Missing</span> <span class="text-muted">${escapeHtml(opts.placeholder)}</span>`;
        }

        const copyButton = opts.copyable && hasValue ?
            `<button type="button" class="btn btn-xs btn-white meta-config-copy" data-value="${escapeAttr(value)}" onclick="copyConfigValue(this)">Copy</button>` :
            '';

        return {
            displayValue,
            copyButton
        };
    }

    function formatSettingKey(key) {
        if (!key) {
            return '';
        }
        const cleaned = key.replace(/^facebook_/, '');
        const words = cleaned.split('_').map(function(part) {
            return part.charAt(0).toUpperCase() + part.slice(1);
        });
        return words.join(' ') + ' (' + key + ')';
    }

    function renderConfigRow(label, value, options) {
        const built = buildConfigValue(value, options);

        return `
            <div class="meta-config-row">
                <div class="meta-config-label">${escapeHtml(label)}</div>
                <div class="meta-config-value">
                    ${built.displayValue}
                    ${built.copyButton}
                </div>
            </div>
        `;
    }

    function renderConfigSection(title, icon, rowsHtml, options) {
        const opts = Object.assign({
            compact: false
        }, options || {});
        const compactAttr = opts.compact ? ' data-compact="true"' : '';

        return `
            <div class="meta-config-section"${compactAttr}>
                <div class="meta-config-section-title">
                    <i class="fa ${icon}"></i>
                    ${escapeHtml(title)}
                </div>
                <div class="meta-config-grid">
                    ${rowsHtml}
                </div>
            </div>
        `;
    }

    function refreshMetaConfig(details) {
        if (!details) {
            return;
        }

        metaConfig = details;
        if (!metaConfig.raw) {
            metaConfig.raw = {};
        }
        metaConfig.enabled = !!metaConfig.enabled;

        $('#meta-config-data').text(JSON.stringify(metaConfig));

        const statusEl = document.getElementById('meta-inline-status');
        if (statusEl) {
            statusEl.textContent = metaConfig.enabled ? 'Enabled' : 'Disabled';
            statusEl.classList.toggle('enabled', !!metaConfig.enabled);
            statusEl.classList.toggle('disabled', !metaConfig.enabled);
        }

        const syncBtn = document.getElementById('meta-sync-btn');
        if (syncBtn) {
            if (metaConfig.enabled) {
                syncBtn.style.display = '';
            } else {
                syncBtn.style.display = 'none';
            }
        }
    }

    function copyConfigValue(button) {
        const value = button.getAttribute('data-value') || '';
        if (!value) {
            return;
        }

        if (!navigator.clipboard) {
            Swal.fire({
                icon: 'warning',
                title: '<i class="fa fa-exclamation-circle"></i> Copy Unavailable',
                text: 'Clipboard access is not available in this browser. Please copy the value manually.',
                confirmButtonText: 'Close'
            });
            return;
        }

        navigator.clipboard.writeText(value).then(function() {
            const original = button.innerHTML;
            button.innerHTML = 'Copied!';
            setTimeout(function() {
                button.innerHTML = original;
            }, 1200);
        }).catch(function() {
            Swal.fire({
                icon: 'error',
                title: '<i class="fa fa-times-circle"></i> Copy Failed',
                text: 'Unable to copy to clipboard. Please try again or copy manually.',
                confirmButtonText: 'Close'
            });
        });
    }

    function showMetaConfig() {
        const config = metaConfig || {};
        const statusBadge = config.enabled ?
            '<span class="meta-config-badge" style="background:#ecfdf5;color:#047857;"><i class="fa fa-check-circle"></i> Integration Enabled</span>' :
            '<span class="meta-config-badge" style="background:#fef2f2;color:#b91c1c;"><i class="fa fa-pause-circle"></i> Integration Disabled</span>';

        const missingList = Array.isArray(config.missing) && config.missing.length ?
            `<div class="meta-config-alert"><i class="fa fa-exclamation-triangle"></i> Missing fields: ${config.missing.map(function(item) {
                return `<span class="label-pill">${escapeHtml(formatSettingKey(item))}</span>`;
            }).join(' ')}</div>` :
            '';

        const assignedTo = hasConfigValue(config.default_assigned_to) ?
            'User ID: ' + escapeHtml(String(config.default_assigned_to)) :
            '';

        const webhookValue = buildConfigValue(config.webhook_url || '', {
            copyable: true,
            placeholder: 'URL not generated yet'
        });
        const verifyValue = buildConfigValue(config.verify_token || '', {
            copyable: true,
            placeholder: 'Token not configured'
        });
        const pageValue = buildConfigValue(config.page_id || '', {
            copyable: true,
            placeholder: 'Meta Page ID missing'
        });

        const connectionRows = `
            <div class="meta-config-row meta-config-row--full">
                <div class="meta-config-label">Webhook URL</div>
                <div class="meta-config-value">
                    ${webhookValue.displayValue}
                    ${webhookValue.copyButton}
                </div>
            </div>
            <div class="meta-config-row meta-config-row--split">
                <div class="meta-config-cell">
                    <div class="meta-config-label">Verify Token</div>
                    <div class="meta-config-value">
                        ${verifyValue.displayValue}
                        ${verifyValue.copyButton}
                    </div>
                </div>
                <div class="meta-config-cell">
                    <div class="meta-config-label">Page ID</div>
                    <div class="meta-config-value">
                        ${pageValue.displayValue}
                        ${pageValue.copyButton}
                    </div>
                </div>
            </div>
        `;

        const credentialRows = [
            renderConfigRow('App ID', config.app_id || '', {
                copyable: true,
                placeholder: 'Meta App ID missing'
            }),
            renderConfigRow('API Version', config.api_version || 'v19.0'),
            renderConfigRow('App Secret', config.has_app_secret ? 'stored' : '', {
                masked: true,
                placeholder: 'App Secret not saved'
            }),
            renderConfigRow('Access Token', config.has_access_token ? 'stored' : '', {
                masked: true,
                placeholder: 'Access Token not saved'
            })
        ].join('');

        const defaultsRows = [
            renderConfigRow('Lead Status', config.default_lead_status || '', {
                placeholder: 'Defaults to new'
            }),
            renderConfigRow('Lead Source', config.default_lead_source || '', {
                placeholder: 'Defaults to social_media'
            }),
            renderConfigRow('Lead Score', config.default_lead_score || '', {
                placeholder: 'Defaults to 0'
            }),
            renderConfigRow('Assigned User', assignedTo, {
                placeholder: 'Not auto-assigned'
            })
        ].join('');

        const connectionSection = renderConfigSection('Webhook Connection', 'fa-plug', connectionRows);
        const credentialSection = renderConfigSection('App Credentials', 'fa-lock', credentialRows, {
            compact: true
        });
        const defaultsSection = renderConfigSection('Lead Defaults', 'fa-user-circle', defaultsRows, {
            compact: true
        });

        const html = `
            <div class="meta-config-wrapper">
                ${missingList}
                <div class="meta-config-steps">
                    <strong>Getting Started</strong>
                    <ol style="padding-left:18px;margin-top:8px;">
                        <li>Open <strong>Configuration → API Integrations → Meta Leads</strong> in the CRM.</li>
                        <li>Enable the integration and fill in your Meta app, page, and security details.</li>
                        <li>Copy the <strong>Webhook URL</strong> and <strong>Verify Token</strong> below into Meta Developers when subscribing your page to the <em>leadgen</em> webhook.</li>
                        <li>Use Meta's "Test Leads" tool to confirm delivery into the CRM.</li>
                    </ol>
                </div>
                ${connectionSection}
                <div class="meta-config-section-row">
                    ${credentialSection}
                    ${defaultsSection}
                </div>
                <div class="meta-config-footnote">
                    <i class="fa fa-info-circle"></i> Need help? Ensure the webhook endpoint is publicly accessible and the verify token matches exactly between Meta Developers and your CRM settings.
                </div>
            </div>
        `;

        Swal.fire({
            title: `<div class="meta-config-title">
                    <span class="meta-config-title-text">
                        <i class="fa fa-facebook-square"></i> Meta Lead Configuration
                    </span>
                    ${statusBadge}
                </div>`,
            html: html,
            width: 920,
            customClass: {
                popup: 'meta-config-modal'
            },
            confirmButtonText: 'Close',
            focusConfirm: false,
            didOpen: () => {
                const popup = Swal.getPopup();
                if (popup) {
                    popup.style.maxHeight = 'none';
                }
            }
        });
    }

    refreshMetaConfig(metaConfig);

    // Get users data
    var usersData = JSON.parse($('#users-data').text() || '[]');

    function showAddLeadModal() {
        var usersOptions = '<option value="">-- Select User --</option>';
        usersData.forEach(function(user) {
            usersOptions += `<option value="${user.id}">${user.name}</option>`;
        });

        Swal.fire({
            title: '<i class="fa fa-user-plus"></i> Add New Lead',
            html: `
            <div style="text-align: left; padding: 5px;">
                <!-- Basic Information Block -->
                <div style=" border-radius: 8px; padding: 12px; margin-bottom: 10px; ">
                    <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #007bff;">
                        <i class="fa fa-user" style="color: #007bff; margin-right: 8px; font-size: 14px;"></i>
                        <h6 style="margin: 0; color: #007bff; font-weight: 600; font-size: 13px;">Basic Information</h6>
                    </div>
                    <div class="row">
                        <div class="col-sm-3">
                            <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">First Name <span style="color: red;">*</span></label>
                            <input type="text" id="first_name" class="form-control input-sm" required>
                        </div>
                        <div class="col-sm-3">
                            <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Last Name</label>
                            <input type="text" id="last_name" class="form-control input-sm">
                        </div>
                        <div class="col-sm-3">
                            <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Email</label>
                            <input type="email" id="email" class="form-control input-sm">
                        </div>
                        <div class="col-sm-3">
                            <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Phone</label>
                            <input type="text" id="phone" class="form-control input-sm">
                        </div>
                    </div>
                </div>

                <!-- Company Information Block -->
                <div style=" border-radius: 8px; padding: 12px; margin-bottom: 10px;">
                    <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #28a745;">
                        <i class="fa fa-building" style="color: #28a745; margin-right: 8px; font-size: 14px;"></i>
                        <h6 style="margin: 0; color: #28a745; font-weight: 600; font-size: 13px;">Company Information</h6>
                    </div>
                    <div class="row">
                        <div class="col-sm-4">
                            <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Company Name</label>
                            <input type="text" id="company_name" class="form-control input-sm">
                        </div>
                        <div class="col-sm-4">
                            <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Job Title</label>
                            <input type="text" id="job_title" class="form-control input-sm">
                        </div>
                        <div class="col-sm-4">
                            <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Industry</label>
                            <input type="text" id="industry" class="form-control input-sm">
                        </div>
                    </div>
                </div>

                <!-- Lead Information Block -->
                <div style="  border-radius: 8px; padding: 12px; margin-bottom: 10px; ">
                    <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #ffc107;">
                        <i class="fa fa-info-circle" style="color: #ffc107; margin-right: 8px; font-size: 14px;"></i>
                        <h6 style="margin: 0; color: #ffc107; font-weight: 600; font-size: 13px;">Lead Information</h6>
                    </div>
                    <div class="row">
                        <div class="col-sm-3">
                            <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Lead Source</label>
                            <select id="lead_source" class="form-control input-sm">
                                <option value="website">Website</option>
                                <option value="referral">Referral</option>
                                <option value="social_media">Social Media</option>
                                <option value="email_campaign">Email Campaign</option>
                                <option value="cold_call">Cold Call</option>
                                <option value="event">Event</option>
                                <option value="advertisement">Advertisement</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Lead Status</label>
                            <select id="lead_status" class="form-control input-sm">
                                <option value="new" selected>New</option>
                                <option value="contacted">Contacted</option>
                                <option value="qualified">Qualified</option>
                                <option value="unqualified">Unqualified</option>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Lead Score</label>
                            <input type="number" id="lead_score" class="form-control input-sm" min="0" max="100" value="0">
                        </div>
                        <div class="col-sm-3">
                            <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Assigned To</label>
                            <select id="assigned_to" class="form-control input-sm">
                                ${usersOptions}
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Address Information Block -->
                <div style="border-radius: 8px; padding: 12px; margin-bottom: 10px;">
                    <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #dc3545;">
                        <i class="fa fa-map-marker" style="color: #dc3545; margin-right: 8px; font-size: 14px;"></i>
                        <h6 style="margin: 0; color: #dc3545; font-weight: 600; font-size: 13px;">Address Information</h6>
                    </div>
                    <div class="row">
                        <div class="col-sm-3">
                            <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">City</label>
                            <input type="text" id="city" class="form-control input-sm">
                        </div>
                        <div class="col-sm-3">
                            <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">State</label>
                            <input type="text" id="state" class="form-control input-sm">
                        </div>
                        <div class="col-sm-3">
                            <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Country</label>
                            <input type="text" id="country" class="form-control input-sm">
                        </div>
                        <div class="col-sm-3">
                            <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Website</label>
                            <input type="url" id="website" class="form-control input-sm" placeholder="https://">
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
                            <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Description</label>
                            <textarea id="description" class="form-control input-sm" rows="2"></textarea>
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
            confirmButtonText: '<i class="fa fa-save"></i> Save Lead',
            cancelButtonText: '<i class="fa fa-times"></i> Cancel',
            preConfirm: () => {
                const first_name = document.getElementById('first_name').value;
                if (!first_name) {
                    Swal.showValidationMessage('First name is required');
                    return false;
                }
                return {
                    first_name: first_name,
                    last_name: document.getElementById('last_name').value,
                    email: document.getElementById('email').value,
                    phone: document.getElementById('phone').value,
                    company_name: document.getElementById('company_name').value,
                    job_title: document.getElementById('job_title').value,
                    industry: document.getElementById('industry').value,
                    website: document.getElementById('website').value,
                    lead_source: document.getElementById('lead_source').value,
                    lead_status: document.getElementById('lead_status').value,
                    lead_score: document.getElementById('lead_score').value,
                    assigned_to: document.getElementById('assigned_to').value,
                    city: document.getElementById('city').value,
                    state: document.getElementById('state').value,
                    country: document.getElementById('country').value,
                    description: document.getElementById('description').value,
                    notes: document.getElementById('notes').value
                };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                saveLead(result.value);
            }
        });
    }

    function saveLead(data) {
        Swal.fire({
            title: 'Saving...',
            text: 'Creating new lead',
            allowOutsideClick: false,
            showConfirmButton: false,
            willOpen: () => {
                Swal.showLoading();
            }
        });

        $.ajax({
            url: 'index.php?r=crm/save-lead',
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
                    text: 'Failed to save lead'
                });
            }
        });
    }

    function showMetaConfigEditor() {
        const raw = Object.assign({}, metaConfig.raw || {});
        const leadStatuses = ['new', 'contacted', 'qualified', 'unqualified', 'converted', 'lost'];
        const leadSources = ['website', 'referral', 'social_media', 'email_campaign', 'cold_call', 'event', 'advertisement',
            'other'
        ];
        const requiredKeys = ['facebook_verify_token', 'facebook_page_id', 'facebook_app_id', 'facebook_app_secret',
            'facebook_access_token'
        ];
        const missingRequired = requiredKeys.filter(function(key) {
            const val = (raw[key] ?? '').toString().trim();
            return val === '';
        });

        const statusBadge = metaConfig.enabled ?
            '<span class="meta-inline-status enabled"><i class="fa fa-check"></i> Enabled</span>' :
            '<span class="meta-inline-status disabled"><i class="fa fa-pause"></i> Disabled</span>';

        const missingHtml = missingRequired.length ?
            `<div class="meta-config-alert meta-config-alert--compact"><i class="fa fa-exclamation-triangle"></i> Missing details: ${missingRequired.map(function(item) {
            return `<span class="label-pill">${escapeHtml(formatSettingKey(item))}</span>`;
        }).join(' ')}</div>` :
            '';

        const statusOptions = leadStatuses.map(function(status) {
            const label = status.replace(/_/g, ' ').replace(/\b\w/g, function(ch) {
                return ch.toUpperCase();
            });
            const selected = status === (raw.facebook_default_lead_status || '') ? 'selected' : '';
            return `<option value="${status}" ${selected}>${label}</option>`;
        }).join('');

        const sourceOptions = leadSources.map(function(source) {
            const label = source.replace(/_/g, ' ').replace(/\b\w/g, function(ch) {
                return ch.toUpperCase();
            });
            const selected = source === (raw.facebook_default_lead_source || '') ? 'selected' : '';
            return `<option value="${source}" ${selected}>${label}</option>`;
        }).join('');

        const html = `
        <form id="meta-config-form" class="meta-config-form">
            <div class="meta-config-editor-header">
                <div>
                    <div class="meta-config-section-title" style="margin-bottom:4px;">
                        <i class="fa fa-sliders"></i> Meta Lead Ads Integration
                    </div>
                    <div class="meta-config-editor-note">
                        Keep your Meta webhook credentials up to date to ensure new leads continue syncing automatically.
                    </div>
                </div>
                ${statusBadge}
            </div>
            ${missingHtml}
            <label class="meta-edit-switch">
                <input type="checkbox" id="meta_enabled" ${metaConfig.enabled ? 'checked' : ''}>
                <span>Enable Meta Lead Ads Integration</span>
            </label>
            <div class="meta-config-section">
                <div class="meta-config-section-title">
                    <i class="fa fa-plug"></i> Connection Details
                </div>
                <div class="meta-edit-grid">
                    <div class="meta-edit-field">
                        <label for="meta_verify_token">Verify Token <span>*</span></label>
                        <input type="text" id="meta_verify_token" value="${escapeAttr(raw.facebook_verify_token || '')}" required>
                    </div>
                    <div class="meta-edit-field">
                        <label for="meta_page_id">Facebook Page ID <span>*</span></label>
                        <input type="text" id="meta_page_id" value="${escapeAttr(raw.facebook_page_id || '')}">
                    </div>
                    <div class="meta-edit-field">
                        <label for="meta_app_id">Facebook App ID <span>*</span></label>
                        <input type="text" id="meta_app_id" value="${escapeAttr(raw.facebook_app_id || '')}">
                    </div>
                    <div class="meta-edit-field">
                        <label for="meta_app_secret">App Secret <span>*</span></label>
                        <input type="text" id="meta_app_secret" value="${escapeAttr(raw.facebook_app_secret || '')}">
                    </div>
                    <div class="meta-edit-field meta-edit-field--full">
                        <label for="meta_access_token">Page Access Token <span>*</span></label>
                        <textarea id="meta_access_token" rows="3" placeholder="EAA...">${escapeHtml(raw.facebook_access_token || '')}</textarea>
                    </div>
                </div>
            </div>
            <div class="meta-config-section">
                <div class="meta-config-section-title">
                    <i class="fa fa-cogs"></i> Behaviour & Defaults
                </div>
                <div class="meta-edit-grid">
                    <div class="meta-edit-field">
                        <label for="meta_api_version">Graph API Version</label>
                        <input type="text" id="meta_api_version" value="${escapeAttr(raw.facebook_api_version || 'v19.0')}">
                    </div>
                    <div class="meta-edit-field">
                        <label for="meta_default_status">Default Lead Status</label>
                        <select id="meta_default_status">${statusOptions}</select>
                    </div>
                    <div class="meta-edit-field">
                        <label for="meta_default_source">Default Lead Source</label>
                        <select id="meta_default_source">${sourceOptions}</select>
                    </div>
                    <div class="meta-edit-field">
                        <label for="meta_default_score">Default Lead Score</label>
                        <input type="number" id="meta_default_score" min="0" max="100" value="${escapeAttr(raw.facebook_default_lead_score || '0')}">
                    </div>
                    <div class="meta-edit-field">
                        <label for="meta_default_assigned">Default Assigned User ID</label>
                        <input type="text" id="meta_default_assigned" value="${escapeAttr(raw.facebook_default_assigned_to || '')}" placeholder="Leave blank to keep unassigned">
                    </div>
                </div>
            </div>
            <div class="meta-config-form-note">
                <i class="fa fa-info-circle"></i> Save these settings to update the integration immediately. Changes take effect for the next webhook delivery.
            </div>
        </form>
    `;

        Swal.fire({
            title: '<i class="fa fa-sliders"></i> Edit Meta Lead Settings',
            html: html,
            width: 960,
            customClass: {
                popup: 'meta-config-editor-modal'
            },
            showCancelButton: true,
            confirmButtonText: 'Save Settings',
            focusConfirm: false,
            preConfirm: () => {
                const popup = Swal.getPopup();
                const payload = {
                    facebook_leads_enabled: popup.querySelector('#meta_enabled').checked ? '1' : '0',
                    facebook_verify_token: popup.querySelector('#meta_verify_token').value.trim(),
                    facebook_page_id: popup.querySelector('#meta_page_id').value.trim(),
                    facebook_app_id: popup.querySelector('#meta_app_id').value.trim(),
                    facebook_app_secret: popup.querySelector('#meta_app_secret').value.trim(),
                    facebook_access_token: popup.querySelector('#meta_access_token').value.trim(),
                    facebook_api_version: popup.querySelector('#meta_api_version').value.trim() || 'v19.0',
                    facebook_default_lead_status: popup.querySelector('#meta_default_status').value.trim(),
                    facebook_default_lead_source: popup.querySelector('#meta_default_source').value.trim(),
                    facebook_default_lead_score: popup.querySelector('#meta_default_score').value.trim(),
                    facebook_default_assigned_to: popup.querySelector('#meta_default_assigned').value
                        .trim(),
                };

                if (payload.facebook_verify_token === '') {
                    Swal.showValidationMessage('Verify token is required.');
                    return false;
                }

                let score = parseInt(payload.facebook_default_lead_score, 10);
                if (Number.isNaN(score) || score < 0) {
                    score = 0;
                }
                if (score > 100) {
                    score = 100;
                }
                payload.facebook_default_lead_score = String(score);

                if (payload.facebook_leads_enabled === '1') {
                    const missingForEnable = requiredKeys.filter(function(key) {
                        const value = (payload[key] ?? '').toString().trim();
                        return value === '';
                    });
                    if (missingForEnable.length) {
                        Swal.showValidationMessage('Please provide: ' + missingForEnable.map(formatSettingKey)
                            .join(', ') + ' to enable the integration.');
                        return false;
                    }
                }

                return new Promise((resolve, reject) => {
                    $.ajax({
                        url: '<?= \yii\helpers\Url::to(['crm/save-meta-config']) ?>',
                        type: 'POST',
                        dataType: 'json',
                        data: Object.assign({
                            _csrf: csrfToken
                        }, payload),
                        success: function(response) {
                            if (!response.success) {
                                Swal.showValidationMessage(response.message ||
                                    'Failed to update settings.');
                                reject(new Error(response.message ||
                                    'Failed to update settings.'));
                                return;
                            }
                            resolve(response);
                        },
                        error: function(xhr) {
                            const message = (xhr.responseJSON && xhr.responseJSON.message) ?
                                xhr.responseJSON.message :
                                'Unable to save settings.';
                            Swal.showValidationMessage(message);
                            reject(new Error(message));
                        }
                    });
                });
            }
        }).then((result) => {
            if (result.isConfirmed && result.value) {
                const details = result.value.data && result.value.data.details ? result.value.data.details : null;
                if (details) {
                    refreshMetaConfig(details);
                }
                Swal.fire({
                    icon: 'success',
                    title: '<i class="fa fa-check-circle"></i> Settings Saved',
                    text: result.value.message || 'Meta Lead settings updated successfully.',
                    confirmButtonText: 'Close'
                });
            }
        });
    }

    function showMetaSetupGuide() {
        const webhookUrl = metaConfig.webhook_url || 'https://your-domain.com/index.php?r=crm/meta-webhook';
        const verifyToken = metaConfig.verify_token || (metaConfig.raw ? (metaConfig.raw.facebook_verify_token || 'Configure under API Integrations → Meta Leads') : 'Configure under API Integrations → Meta Leads');

        const html = `
            <div style="text-align:left; font-size:13px;">
                <p>Follow these steps inside <strong>Meta (Facebook) Developers</strong> to connect your school:</p>
                <ol style="padding-left:18px; line-height:1.6;">
                    <li>
                        Open <strong>Meta Developers → My Apps</strong> and select the app connected to your lead forms.
                    </li>
                    <li>
                        In <strong>Products</strong>, add <em>Facebook Login</em> (if not already added) and ensure the app is live.
                    </li>
                    <li>
                        Under <strong>Products → Webhooks</strong>, choose <em>Page</em> and click <strong>Subscribe to this object</strong>.</li>
                    <li>
                        When prompted, enter the details:
                        <div class="meta-config-grid" style="margin-top:10px;">
                            <div class="meta-config-row">
                                <div class="meta-config-label">Webhook Callback URL</div>
                                <div class="meta-config-value">
                                    <code>${escapeHtml(webhookUrl)}</code>
                                </div>
                            </div>
                            <div class="meta-config-row">
                                <div class="meta-config-label">Verify Token</div>
                                <div class="meta-config-value">
                                    <code>${escapeHtml(verifyToken)}</code>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li>
                        Click <strong>Verify and Save</strong>. Meta will send a verification request—if the token matches, you will get a green success message.
                    </li>
                    <li>
                        Next, open <strong>Products → Webhooks → Page → Subscribed Fields</strong> and add <strong>leadgen</strong>.
                    </li>
                    <li>
                        Open <strong>Meta Business Suite → Leads Setup</strong> and choose the same app & page. Confirm the lead form(s) you want to sync.
                    </li>
                    <li>
                        In <strong>Meta Business Suite → All Tools → Instant Forms</strong>, use the <em>Test Leads</em> option to send a sample lead and confirm it appears in the CRM (use "Load Leads" if needed).
                    </li>
                </ol>
                <p style="margin-top:12px;">Tip: Keep the <strong>app ID, secret, access token</strong>, and <strong>verify token</strong> handy—you may need them again for future pages or forms.</p>
            </div>
        `;

        Swal.fire({
            title: '<i class="fa fa-graduation-cap"></i> Meta Setup Checklist',
            html: html,
            width: 840,
            confirmButtonText: 'Got it',
            focusConfirm: false
        });
    }

    function showEditLeadModal(leadId) {
        // Show loading
        Swal.fire({
            title: 'Loading...',
            text: 'Fetching lead details',
            allowOutsideClick: false,
            showConfirmButton: false,
            willOpen: () => {
                Swal.showLoading();
            }
        });

        // Get lead data
        $.ajax({
            url: 'index.php?r=crm/get-lead',
            type: 'GET',
            data: {
                id: leadId
            },
            success: function(lead) {
                if (!lead.success) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Lead not found'
                    });
                    return;
                }

                var data = lead.data;
                var usersOptions = '<option value="">-- Select User --</option>';
                usersData.forEach(function(user) {
                    var selected = user.id == data.assigned_to ? 'selected' : '';
                    usersOptions += `<option value="${user.id}" ${selected}>${user.name}</option>`;
                });

                Swal.fire({
                    title: '<i class="fa fa-edit"></i> Edit Lead - ' + data.lead_code,
                    html: `
                    <div style="text-align: left; padding: 5px;">
                        <!-- Basic Information Block -->
                        <div style="border-radius: 8px; padding: 12px; margin-bottom: 10px; ">
                            <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #007bff;">
                                <i class="fa fa-user" style="color: #007bff; margin-right: 8px; font-size: 14px;"></i>
                                <h6 style="margin: 0; color: #007bff; font-weight: 600; font-size: 13px;">Basic Information</h6>
                            </div>
                            <div class="row">
                                <div class="col-sm-3">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">First Name <span style="color: red;">*</span></label>
                                    <input type="text" id="edit_first_name" class="form-control input-sm" value="${data.first_name || ''}" required>
                                </div>
                                <div class="col-sm-3">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Last Name</label>
                                    <input type="text" id="edit_last_name" class="form-control input-sm" value="${data.last_name || ''}">
                                </div>
                                <div class="col-sm-3">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Email</label>
                                    <input type="email" id="edit_email" class="form-control input-sm" value="${data.email || ''}">
                                </div>
                                <div class="col-sm-3">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Phone</label>
                                    <input type="text" id="edit_phone" class="form-control input-sm" value="${data.phone || ''}">
                                </div>
                            </div>
                        </div>

                        <!-- Company Information Block -->
                        <div style="border-radius: 8px; padding: 12px; margin-bottom: 10px;">
                            <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #28a745;">
                                <i class="fa fa-building" style="color: #28a745; margin-right: 8px; font-size: 14px;"></i>
                                <h6 style="margin: 0; color: #28a745; font-weight: 600; font-size: 13px;">Company Information</h6>
                            </div>
                            <div class="row">
                                <div class="col-sm-4">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Company Name</label>
                                    <input type="text" id="edit_company_name" class="form-control input-sm" value="${data.company_name || ''}">
                                </div>
                                <div class="col-sm-4">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Job Title</label>
                                    <input type="text" id="edit_job_title" class="form-control input-sm" value="${data.job_title || ''}">
                                </div>
                                <div class="col-sm-4">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Industry</label>
                                    <input type="text" id="edit_industry" class="form-control input-sm" value="${data.industry || ''}">
                                </div>
                            </div>
                        </div>

                        <!-- Lead Information Block -->
                        <div style=" border-radius: 8px; padding: 12px; margin-bottom: 10px;">
                            <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #ffc107;">
                                <i class="fa fa-info-circle" style="color: #ffc107; margin-right: 8px; font-size: 14px;"></i>
                                <h6 style="margin: 0; color: #ffc107; font-weight: 600; font-size: 13px;">Lead Information</h6>
                            </div>
                            <div class="row">
                                <div class="col-sm-3">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Lead Source</label>
                                    <select id="edit_lead_source" class="form-control input-sm">
                                        <option value="website" ${data.lead_source === 'website' ? 'selected' : ''}>Website</option>
                                        <option value="referral" ${data.lead_source === 'referral' ? 'selected' : ''}>Referral</option>
                                        <option value="social_media" ${data.lead_source === 'social_media' ? 'selected' : ''}>Social Media</option>
                                        <option value="email_campaign" ${data.lead_source === 'email_campaign' ? 'selected' : ''}>Email Campaign</option>
                                        <option value="cold_call" ${data.lead_source === 'cold_call' ? 'selected' : ''}>Cold Call</option>
                                        <option value="event" ${data.lead_source === 'event' ? 'selected' : ''}>Event</option>
                                        <option value="advertisement" ${data.lead_source === 'advertisement' ? 'selected' : ''}>Advertisement</option>
                                        <option value="other" ${data.lead_source === 'other' ? 'selected' : ''}>Other</option>
                                    </select>
                                </div>
                                <div class="col-sm-3">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Lead Status</label>
                                    <select id="edit_lead_status" class="form-control input-sm">
                                        <option value="new" ${data.lead_status === 'new' ? 'selected' : ''}>New</option>
                                        <option value="contacted" ${data.lead_status === 'contacted' ? 'selected' : ''}>Contacted</option>
                                        <option value="qualified" ${data.lead_status === 'qualified' ? 'selected' : ''}>Qualified</option>
                                        <option value="unqualified" ${data.lead_status === 'unqualified' ? 'selected' : ''}>Unqualified</option>
                                        <option value="converted" ${data.lead_status === 'converted' ? 'selected' : ''}>Converted</option>
                                        <option value="lost" ${data.lead_status === 'lost' ? 'selected' : ''}>Lost</option>
                                    </select>
                                </div>
                                <div class="col-sm-3">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Lead Score</label>
                                    <input type="number" id="edit_lead_score" class="form-control input-sm" min="0" max="100" value="${data.lead_score || 0}">
                                </div>
                                <div class="col-sm-3">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Assigned To</label>
                                    <select id="edit_assigned_to" class="form-control input-sm">
                                        ${usersOptions}
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Address Information Block -->
                        <div style="border-radius: 8px; padding: 12px; margin-bottom: 10px;">
                            <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #dc3545;">
                                <i class="fa fa-map-marker" style="color: #dc3545; margin-right: 8px; font-size: 14px;"></i>
                                <h6 style="margin: 0; color: #dc3545; font-weight: 600; font-size: 13px;">Address Information</h6>
                            </div>
                            <div class="row">
                                <div class="col-sm-3">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">City</label>
                                    <input type="text" id="edit_city" class="form-control input-sm" value="${data.city || ''}">
                                </div>
                                <div class="col-sm-3">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">State</label>
                                    <input type="text" id="edit_state" class="form-control input-sm" value="${data.state || ''}">
                                </div>
                                <div class="col-sm-3">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Country</label>
                                    <input type="text" id="edit_country" class="form-control input-sm" value="${data.country || ''}">
                                </div>
                                <div class="col-sm-3">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Website</label>
                                    <input type="url" id="edit_website" class="form-control input-sm" value="${data.website || ''}" placeholder="https://">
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
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Description</label>
                                    <textarea id="edit_description" class="form-control input-sm" rows="2">${data.description || ''}</textarea>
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
                    confirmButtonText: '<i class="fa fa-save"></i> Update Lead',
                    cancelButtonText: '<i class="fa fa-times"></i> Cancel',
                    preConfirm: () => {
                        const first_name = document.getElementById('edit_first_name').value;
                        if (!first_name) {
                            Swal.showValidationMessage('First name is required');
                            return false;
                        }
                        return {
                            lead_id: leadId,
                            first_name: first_name,
                            last_name: document.getElementById('edit_last_name').value,
                            email: document.getElementById('edit_email').value,
                            phone: document.getElementById('edit_phone').value,
                            company_name: document.getElementById('edit_company_name').value,
                            job_title: document.getElementById('edit_job_title').value,
                            industry: document.getElementById('edit_industry').value,
                            website: document.getElementById('edit_website').value,
                            lead_source: document.getElementById('edit_lead_source').value,
                            lead_status: document.getElementById('edit_lead_status').value,
                            lead_score: document.getElementById('edit_lead_score').value,
                            assigned_to: document.getElementById('edit_assigned_to').value,
                            city: document.getElementById('edit_city').value,
                            state: document.getElementById('edit_state').value,
                            country: document.getElementById('edit_country').value,
                            description: document.getElementById('edit_description').value,
                            notes: document.getElementById('edit_notes').value
                        };
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        updateLead(result.value);
                    }
                });
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to load lead data'
                });
            }
        });
    }

    function updateLead(data) {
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
            url: 'index.php?r=crm/update-lead',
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
                    text: 'Failed to update lead'
                });
            }
        });
    }

    function submitForm() {
        var form = document.getElementById('searchForm');

        $.ajax({
            type: "POST",
            url: 'index.php?r=crm/leads',
            data: $(form).serialize(),
            success: function(data) {
                var $response = $('<div>').html(data);
                var tableBody = $response.find('#leads_body').html();
                var pagination = $response.find('.pagination-container').html();
                var totalCount = $response.find('#total-count').text();

                hideSpinner();

                if (tableBody) {
                    $('#leads_body').html(tableBody);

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
                    text: 'Failed to load leads'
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
        window.location.href = 'index.php?r=crm/leads';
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
                var tableBody = $response.find('#leads_body').html();
                var pagination = $response.find('.pagination-container').html();

                hideSpinner();

                if (tableBody) {
                    $('#leads_body').html(tableBody);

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

    function deleteLead(id) {
        Swal.fire({
            title: 'Delete Lead?',
            text: 'Are you sure you want to delete this lead? This action cannot be undone.',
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
                    url: 'index.php?r=crm/delete-lead',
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
                            text: 'Failed to delete lead'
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