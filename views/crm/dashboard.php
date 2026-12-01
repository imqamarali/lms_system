<?php

use yii\widgets\LinkPager;

?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Home</a>
                </li>
                <li class="active">CRM Dashboard</li>
            </ul>

            <div class="nav-search" id="nav-search">
                <span class="input-icon">
                    <button type="button" class="btn btn-sm btn-white btn-primary crm-action-btn"
                        onclick="showCrmWorkflowModal()" title="How CRM Works?">
                        <span class="ace-icon fa fa-question-circle"></span>
                        <span class="btn-text-desktop">How CRM Works?</span>
                    </button>
                    <?php if (Yii::$app->session->get('user_array')['id'] == 1): ?>
                        <button type="button" class="btn btn-sm btn-white btn-primary crm-action-btn"
                            onclick="showCrmPermissionsModal()" style="margin-left: 5px;" title="CRM Permissions">
                            <span class="ace-icon fa fa-shield"></span>
                            <span class="btn-text-desktop">CRM Permissions</span>
                        </button>
                    <?php endif; ?>
                </span>
            </div>

            <style>
                /* All screens - completely transparent buttons */
                .crm-action-btn {
                    background: none !important;
                    border: none !important;
                    box-shadow: none !important;
                    padding: 5px 8px !important;
                    color: #555 !important;
                    transition: all 0.2s ease;
                }

                .crm-action-btn:hover {
                    color: #478fca !important;
                    transform: scale(1.05);
                    background: none !important;
                    border: none !important;
                    box-shadow: none !important;
                }

                .crm-action-btn:active,
                .crm-action-btn:focus {
                    background: none !important;
                    border: none !important;
                    box-shadow: none !important;
                    outline: none !important;
                }

                .crm-action-btn .ace-icon {
                    font-size: 16px !important;
                }

                /* Desktop - show text next to icon */
                @media (min-width: 768px) {
                    .btn-text-desktop {
                        display: inline;
                        margin-left: 5px;
                        font-size: 13px;
                    }
                }

                /* Mobile - icon only */
                @media (max-width: 767px) {
                    .crm-action-btn {
                        padding: 5px 6px !important;
                        font-size: 18px !important;
                        margin-left: 3px !important;
                    }

                    .crm-action-btn .ace-icon {
                        font-size: 18px !important;
                        margin: 0 !important;
                    }

                    .btn-text-desktop {
                        display: none !important;
                    }

                    .nav-search .input-icon {
                        display: flex;
                        gap: 3px;
                        align-items: center;
                    }
                }
            </style>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-xs-12">
                    <!-- CRM Quick Actions - Same style as Fee Module -->
                    <div class="widget-box" style="margin-bottom: 20px;">
                        <div class="widget-header widget-header-flat">
                            <h4 class="widget-title">
                                <i class="ace-icon fa fa-bolt orange"></i>
                                CRM Quick Actions
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-8">
                                <div class="btn-group">
                                    <?php
                                    $btnClasses = [
                                        'btn btn-sm btn-white btn-warning',
                                        'btn btn-sm btn-white btn-success',
                                        'btn btn-sm btn-white btn-primary',
                                        'btn btn-sm btn-white btn-danger'
                                    ];

                                    $menus = Yii::$app->Permissions->getPermission(123); // CRM module_id = 123

                                    foreach ($menus as $menu) {
                                        if ($menu['id'] == 1173) continue;

                                        // Pick a random class from the list
                                        $randomClass = $btnClasses[array_rand($btnClasses)];

                                        echo '<a style="font-size:smaller" target="_blank" href="index.php?r=' . $menu['link'] . '" class="' . $randomClass . '">';
                                        echo '<i class="ace-icon fa ' . $menu['icon'] . '"></i> ';
                                        echo $menu['name'];
                                        echo '</a>';
                                    }
                                    ?>

                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Statistics Cards Row 1 -->
                    <div class="row">
                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-user-plus blue"></i>
                                        Total Leads
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-blue">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-users"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span class="infobox-data-number"><?= $stats['total_leads'] ?></span>
                                                <div class="infobox-content">
                                                    <span class="green">+<?= $stats['new_leads'] ?> new this
                                                        month</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-address-book green"></i>
                                        Total Contacts
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-green">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-address-book"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span class="infobox-data-number"><?= $stats['total_contacts'] ?></span>
                                                <div class="infobox-content">
                                                    <a href="index.php?r=crm/contacts">View all contacts</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-building orange"></i>
                                        Total Accounts
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-orange">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-building"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span class="infobox-data-number"><?= $stats['total_accounts'] ?></span>
                                                <div class="infobox-content">
                                                    <a href="index.php?r=crm/accounts">Manage accounts</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-handshake-o purple"></i>
                                        Opportunities
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-purple">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-handshake-o"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span
                                                    class="infobox-data-number"><?= $stats['total_opportunities'] ?></span>
                                                <div class="infobox-content">
                                                    Rs. <?= number_format($stats['opportunities_value'], 0) ?> pipeline
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Statistics Cards Row 2 -->
                    <div class="row">
                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-trophy green"></i>
                                        Won Deals
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-green">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-trophy"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span
                                                    class="infobox-data-number"><?= $stats['won_opportunities'] ?></span>
                                                <div class="infobox-content">This Month</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-ticket red"></i>
                                        Active Cases
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-red">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-ticket"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span class="infobox-data-number"><?= $stats['active_cases'] ?></span>
                                                <div class="infobox-content">
                                                    <a href="index.php?r=crm/cases">View cases</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-tasks blue"></i>
                                        Pending Activities
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-blue">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-tasks"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span
                                                    class="infobox-data-number"><?= $stats['pending_activities'] ?></span>
                                                <div class="infobox-content">Due Soon</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-exclamation-triangle orange"></i>
                                        Overdue Activities
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-orange">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-exclamation-triangle"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span
                                                    class="infobox-data-number"><?= $stats['overdue_activities'] ?></span>
                                                <div class="infobox-content">
                                                    <a href="index.php?r=crm/activities">View activities</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="hr hr-18 dotted hr-double"></div>

                    <!-- Charts Row -->
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="widget-box">
                                <div class="widget-header">
                                    <h4 class="widget-title">
                                        <i class="ace-icon fa fa-pie-chart"></i>
                                        Leads by Status
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main padding-8">
                                        <canvas id="leadsChart" style="height: 300px;"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="widget-box">
                                <div class="widget-header">
                                    <h4 class="widget-title">
                                        <i class="ace-icon fa fa-bar-chart"></i>
                                        Sales Pipeline
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main padding-8">
                                        <canvas id="pipelineChart" style="height: 300px;"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="hr hr-18 dotted hr-double"></div>

                    <!-- Recent Activities and Top Accounts -->
                    <div class="row">
                        <div class="col-sm-8">
                            <div class="widget-box">
                                <div class="widget-header">
                                    <h4 class="widget-title">
                                        <i class="ace-icon fa fa-history"></i>
                                        Recent Activities
                                    </h4>
                                    <div class="widget-toolbar">
                                        <a href="index.php?r=crm/activities" class="btn btn-xs btn-info">
                                            View All
                                        </a>
                                    </div>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main padding-4">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Type</th>
                                                        <th>Subject</th>
                                                        <th>Assigned To</th>
                                                        <th>Due Date</th>
                                                        <th>Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php if (empty($recentActivities)): ?>
                                                        <tr>
                                                            <td colspan="5" class="text-center">No recent activities found
                                                            </td>
                                                        </tr>
                                                    <?php else: ?>
                                                        <?php foreach ($recentActivities as $activity): ?>
                                                            <tr>
                                                                <td>
                                                                    <?php
                                                                    $typeIcons = ['task' => 'fa-tasks', 'call' => 'fa-phone', 'meeting' => 'fa-calendar', 'email' => 'fa-envelope', 'note' => 'fa-sticky-note'];
                                                                    $icon = $typeIcons[$activity['activity_type']] ?? 'fa-circle';
                                                                    ?>
                                                                    <i class="fa <?= $icon ?> blue"></i>
                                                                    <?= ucfirst($activity['activity_type']) ?>
                                                                </td>
                                                                <td><strong><?= htmlspecialchars($activity['subject']) ?></strong>
                                                                </td>
                                                                <td><?= htmlspecialchars($activity['assigned_user'] ?? 'Unassigned') ?>
                                                                </td>
                                                                <td>
                                                                    <?php if ($activity['due_date']): ?>
                                                                        <?= date('M d, Y', strtotime($activity['due_date'])) ?>
                                                                    <?php else: ?>
                                                                        -
                                                                    <?php endif; ?>
                                                                </td>
                                                                <td>
                                                                    <?php
                                                                    $statusColors = ['not_started' => 'default', 'in_progress' => 'info', 'completed' => 'success', 'deferred' => 'warning', 'waiting' => 'purple'];
                                                                    $color = $statusColors[$activity['status']] ?? 'default';
                                                                    ?>
                                                                    <span class="label label-<?= $color ?>">
                                                                        <?= ucfirst(str_replace('_', ' ', $activity['status'])) ?>
                                                                    </span>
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

                        <div class="col-sm-4">
                            <div class="widget-box">
                                <div class="widget-header">
                                    <h4 class="widget-title">
                                        <i class="ace-icon fa fa-star"></i>
                                        Top Accounts
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main padding-6">
                                        <?php if (empty($topAccounts)): ?>
                                            <p class="text-center" style="padding: 20px;">No accounts found</p>
                                        <?php else: ?>
                                            <div class="itemdiv dialogdiv">
                                                <?php foreach ($topAccounts as $account): ?>
                                                    <div class="body">
                                                        <div class="name">
                                                            <i class="fa fa-building blue"></i>
                                                            <a href="#"><?= htmlspecialchars($account['account_name']) ?></a>
                                                        </div>
                                                        <div class="text">
                                                            <small class="grey">
                                                                <?= $account['opportunities_count'] ?> opportunities •
                                                                Rs. <?= number_format($account['total_value'], 2) ?>
                                                            </small>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                            <div class="text-center" style="padding-top: 10px;">
                                                <a href="index.php?r=crm/accounts" class="btn btn-xs btn-primary">
                                                    View All Accounts
                                                </a>
                                            </div>
                                        <?php endif; ?>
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
    // Leads Chart
    const leadsCtx = document.getElementById('leadsChart').getContext('2d');
    const leadsData = <?= json_encode($leadsByStatus) ?>;
    const leadsChart = new Chart(leadsCtx, {
        type: 'doughnut',
        data: {
            labels: leadsData.map(item => item.lead_status.replace('_', ' ').toUpperCase()),
            datasets: [{
                data: leadsData.map(item => item.count),
                backgroundColor: ['#4dabf7', '#51cf66', '#ffa726', '#e74c3c', '#9b59b6', '#3498db']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // Pipeline Chart
    const pipelineCtx = document.getElementById('pipelineChart').getContext('2d');
    const pipelineData = <?= json_encode($opportunitiesByStage) ?>;
    const pipelineChart = new Chart(pipelineCtx, {
        type: 'bar',
        data: {
            labels: pipelineData.map(item => item.stage.replace('_', ' ').toUpperCase()),
            datasets: [{
                label: 'Opportunities',
                data: pipelineData.map(item => item.count),
                backgroundColor: '#4dabf7'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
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

    // CRM Permissions Modal
    function showCrmPermissionsModal() {
        // Show loading
        Swal.fire({
            title: 'Loading Permissions...',
            html: '<i class="fa fa-spinner fa-spin fa-3x"></i>',
            showConfirmButton: false,
            allowOutsideClick: false
        });

        // Fetch permissions data
        fetch('index.php?r=crm/get-record-permissions', {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (!data.success) {
                    Swal.fire('Error', data.message || 'Failed to load permissions', 'error');
                    return;
                }

                const roles = data.roles;
                const recordTypes = data.record_types;
                const permissions = data.permissions;

                // Build table HTML
                let tableHtml = `
                <div style="max-height: 70vh; overflow-y: auto; font-size: 11px;">
                    <table class="table table-bordered table-striped" style="margin-bottom: 0; font-size: 11px;">
                        <thead style="background: #667eea; color: white; position: sticky; top: 0; z-index: 10;">
                            <tr>
                                <th style="padding: 8px; font-size: 11px; min-width: 120px;">Record Type</th>
            `;

                // Add role columns
                roles.forEach(role => {
                    tableHtml +=
                        `<th style="padding: 8px; font-size: 11px; text-align: center; min-width: 100px;">${role.role_name}</th>`;
                });

                tableHtml += `
                            </tr>
                        </thead>
                        <tbody>
            `;

                // Add rows for each record type
                recordTypes.forEach(recordType => {
                    tableHtml += `
                    <tr>
                        <td style="padding: 8px; font-weight: 600; background: #f8f9fa;">
                            <i class="fa ${recordType.icon}" style="color: ${recordType.color}; margin-right: 5px;"></i>
                            ${recordType.name}
                        </td>
                `;

                    // Add permission dropdowns for each role
                    roles.forEach(role => {
                        const key = `${recordType.type}_${role.role_id}`;
                        const currentPerm = permissions[key] || 'own';

                        tableHtml += `
                        <td style="padding: 5px; text-align: center;">
                            <select class="form-control input-sm crm-permission-select" 
                                    data-record-type="${recordType.type}" 
                                    data-role-id="${role.role_id}"
                                    style="font-size: 10px; padding: 4px;">
                                <option value="none" ${currentPerm === 'none' ? 'selected' : ''}>🚫 None</option>
                                <option value="own" ${currentPerm === 'own' ? 'selected' : ''}>👤 Own Only</option>
                                <option value="team" ${currentPerm === 'team' ? 'selected' : ''}>👥 Team</option>
                                <option value="all" ${currentPerm === 'all' ? 'selected' : ''}>🌐 All</option>
                            </select>
                        </td>
                    `;
                    });

                    tableHtml += `</tr>`;
                });

                tableHtml += `
                        </tbody>
                    </table>

                    <!-- Legend -->
                    <div style="background: #f8f9fa; padding: 10px; margin-top: 15px; border-radius: 6px; font-size: 10px;">
                        <h5 style="margin: 0 0 8px 0; font-size: 11px;"><i class="fa fa-info-circle"></i> Permission Levels:</h5>
                        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px;">
                            <div><strong>🚫 None:</strong> No access</div>
                            <div><strong>👤 Own Only:</strong> Only assigned records</div>
                            <div><strong>👥 Team:</strong> Team members' records</div>
                            <div><strong>🌐 All:</strong> All records in school</div>
                        </div>
                    </div>
                </div>
            `;

                Swal.fire({
                    title: '<i class="fa fa-shield" style="color: #ffa726;"></i> CRM Record Permissions',
                    html: tableHtml,
                    width: '1200px',
                    showCloseButton: true,
                    showCancelButton: true,
                    confirmButtonText: '<i class="fa fa-save"></i> Save Permissions',
                    cancelButtonText: '<i class="fa fa-times"></i> Cancel',
                    confirmButtonColor: '#28a745',
                    cancelButtonColor: '#6c757d',
                    customClass: {
                        popup: 'crm-permissions-modal'
                    },
                    preConfirm: () => {
                        // Collect all permission changes
                        const selects = document.querySelectorAll('.crm-permission-select');
                        const permissionsData = [];

                        selects.forEach(select => {
                            permissionsData.push({
                                record_type: select.getAttribute('data-record-type'),
                                role_id: select.getAttribute('data-role-id'),
                                permission_level: select.value
                            });
                        });

                        return permissionsData;
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        saveCrmPermissions(result.value);
                    }
                });
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire('Error', 'Failed to load permissions data', 'error');
            });
    }

    function saveCrmPermissions(permissionsData) {
        Swal.fire({
            title: 'Saving...',
            html: '<i class="fa fa-spinner fa-spin fa-2x"></i>',
            showConfirmButton: false,
            allowOutsideClick: false
        });

        fetch('index.php?r=crm/save-record-permissions', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams({
                    permissions: JSON.stringify(permissionsData),
                    _csrf: '<?= Yii::$app->request->getCsrfToken() ?>'
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: data.message || 'Permissions saved successfully',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload(); // Reload to apply new permissions
                    });
                } else {
                    Swal.fire('Error', data.message || 'Failed to save permissions', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire('Error', 'Network error occurred', 'error');
            });
    }

    // CRM Workflow Modal
    function showCrmWorkflowModal() {
        Swal.fire({
            title: '<i class="fa fa-lightbulb-o" style="color: #667eea;"></i> How CRM Works?',
            html: `
                <div style="text-align: left; font-size: 13px; max-height: 70vh; overflow-y: auto; padding: 10px;">
                    <!-- CRM Overview -->
                    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 12px; border-radius: 6px; margin-bottom: 15px;">
                        <h4 style="margin: 0 0 8px 0; font-size: 15px;"><i class="fa fa-info-circle"></i> What is CRM?</h4>
                        <p style="margin: 0; font-size: 12px; line-height: 1.4;">
                            Customer Relationship Management (CRM) helps manage interactions with current and potential customers, 
                            streamline sales processes, improve customer relationships, and drive business growth.
                        </p>
                    </div>

                    <!-- CRM Workflow Process -->
                    <div style="background: #f8f9fa; padding: 12px; border-radius: 6px; margin-bottom: 15px; border-left: 4px solid #667eea;">
                        <h4 style="margin: 0 0 10px 0; font-size: 14px; color: #2c3e50;"><i class="fa fa-sitemap"></i> CRM Workflow Process</h4>
                        
                        <div style="display: flex; align-items: center; margin-bottom: 8px;">
                            <div style="background: #4dabf7; color: white; width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 11px; flex-shrink: 0;">1</div>
                            <div style="margin-left: 10px;">
                                <strong style="font-size: 12px; color: #4dabf7;">Lead Generation</strong>
                                <p style="margin: 2px 0 0 0; font-size: 11px; color: #666;">Capture potential customers from various sources (website, social media, referrals, campaigns)</p>
                            </div>
                        </div>

                        <div style="border-left: 2px dashed #ddd; height: 15px; margin-left: 13px;"></div>

                        <div style="display: flex; align-items: center; margin-bottom: 8px;">
                            <div style="background: #51cf66; color: white; width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 11px; flex-shrink: 0;">2</div>
                            <div style="margin-left: 10px;">
                                <strong style="font-size: 12px; color: #51cf66;">Lead Qualification</strong>
                                <p style="margin: 2px 0 0 0; font-size: 11px; color: #666;">Evaluate and score leads based on interest, budget, authority, and timeline (BANT criteria)</p>
                            </div>
                        </div>

                        <div style="border-left: 2px dashed #ddd; height: 15px; margin-left: 13px;"></div>

                        <div style="display: flex; align-items: center; margin-bottom: 8px;">
                            <div style="background: #ffa726; color: white; width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 11px; flex-shrink: 0;">3</div>
                            <div style="margin-left: 10px;">
                                <strong style="font-size: 12px; color: #ffa726;">Convert to Contact/Account</strong>
                                <p style="margin: 2px 0 0 0; font-size: 11px; color: #666;">Transform qualified leads into contacts and associate them with accounts (companies)</p>
                            </div>
                        </div>

                        <div style="border-left: 2px dashed #ddd; height: 15px; margin-left: 13px;"></div>

                        <div style="display: flex; align-items: center; margin-bottom: 8px;">
                            <div style="background: #9b59b6; color: white; width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 11px; flex-shrink: 0;">4</div>
                            <div style="margin-left: 10px;">
                                <strong style="font-size: 12px; color: #9b59b6;">Create Opportunities</strong>
                                <p style="margin: 2px 0 0 0; font-size: 11px; color: #666;">Track potential deals through sales pipeline stages (Prospecting → Proposal → Negotiation → Close)</p>
                            </div>
                        </div>

                        <div style="border-left: 2px dashed #ddd; height: 15px; margin-left: 13px;"></div>

                        <div style="display: flex; align-items: center; margin-bottom: 8px;">
                            <div style="background: #3498db; color: white; width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 11px; flex-shrink: 0;">5</div>
                            <div style="margin-left: 10px;">
                                <strong style="font-size: 12px; color: #3498db;">Schedule Activities</strong>
                                <p style="margin: 2px 0 0 0; font-size: 11px; color: #666;">Plan tasks, calls, meetings, and follow-ups to nurture relationships</p>
                            </div>
                        </div>

                        <div style="border-left: 2px dashed #ddd; height: 15px; margin-left: 13px;"></div>

                        <div style="display: flex; align-items: center;">
                            <div style="background: #28a745; color: white; width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 11px; flex-shrink: 0;">6</div>
                            <div style="margin-left: 10px;">
                                <strong style="font-size: 12px; color: #28a745;">Win & Maintain</strong>
                                <p style="margin: 2px 0 0 0; font-size: 11px; color: #666;">Close deals, provide support through cases, and run campaigns to retain customers</p>
                            </div>
                        </div>
                    </div>

                    <!-- Key Modules -->
                    <div style="background: #fff3cd; padding: 12px; border-radius: 6px; margin-bottom: 15px; border-left: 4px solid #ffc107;">
                        <h4 style="margin: 0 0 10px 0; font-size: 14px; color: #856404;"><i class="fa fa-puzzle-piece"></i> Key CRM Modules</h4>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; font-size: 11px;">
                            <div style="background: white; padding: 8px; border-radius: 4px;">
                                <strong style="color: #4dabf7;"><i class="fa fa-users"></i> Leads</strong>
                                <p style="margin: 3px 0 0 0; color: #666;">Potential customers showing interest in products/services</p>
                            </div>
                            
                            <div style="background: white; padding: 8px; border-radius: 4px;">
                                <strong style="color: #51cf66;"><i class="fa fa-address-book"></i> Contacts</strong>
                                <p style="margin: 3px 0 0 0; color: #666;">Individual people you do business with</p>
                            </div>
                            
                            <div style="background: white; padding: 8px; border-radius: 4px;">
                                <strong style="color: #ffa726;"><i class="fa fa-building"></i> Accounts</strong>
                                <p style="margin: 3px 0 0 0; color: #666;">Companies or organizations you work with</p>
                            </div>
                            
                            <div style="background: white; padding: 8px; border-radius: 4px;">
                                <strong style="color: #9b59b6;"><i class="fa fa-handshake-o"></i> Opportunities</strong>
                                <p style="margin: 3px 0 0 0; color: #666;">Potential revenue-generating deals in your pipeline</p>
                            </div>
                            
                            <div style="background: white; padding: 8px; border-radius: 4px;">
                                <strong style="color: #3498db;"><i class="fa fa-tasks"></i> Activities</strong>
                                <p style="margin: 3px 0 0 0; color: #666;">Tasks, calls, meetings, and follow-up actions</p>
                            </div>
                            
                            <div style="background: white; padding: 8px; border-radius: 4px;">
                                <strong style="color: #e74c3c;"><i class="fa fa-ticket"></i> Cases</strong>
                                <p style="margin: 3px 0 0 0; color: #666;">Customer support tickets and service requests</p>
                            </div>
                            
                            <div style="background: white; padding: 8px; border-radius: 4px;">
                                <strong style="color: #ff6b6b;"><i class="fa fa-bullhorn"></i> Campaigns</strong>
                                <p style="margin: 3px 0 0 0; color: #666;">Marketing initiatives to attract and engage customers</p>
                            </div>
                            
                            <div style="background: white; padding: 8px; border-radius: 4px;">
                                <strong style="color: #667eea;"><i class="fa fa-chart-line"></i> Forecast</strong>
                                <p style="margin: 3px 0 0 0; color: #666;">Predict future sales based on pipeline data</p>
                            </div>
                        </div>
                    </div>

                    <!-- Sales Pipeline Stages -->
                    <div style="background: #e3f2fd; padding: 12px; border-radius: 6px; margin-bottom: 15px; border-left: 4px solid #2196f3;">
                        <h4 style="margin: 0 0 10px 0; font-size: 14px; color: #1565c0;"><i class="fa fa-filter"></i> Sales Pipeline Stages</h4>
                        
                        <div style="display: flex; justify-content: space-between; font-size: 10px; text-align: center;">
                            <div style="flex: 1; padding: 6px; margin: 0 3px; background: #6c757d; color: white; border-radius: 4px;">
                                <i class="fa fa-search" style="display: block; font-size: 14px; margin-bottom: 3px;"></i>
                                <strong>Prospecting</strong>
                                <div style="font-size: 9px; margin-top: 2px;">Initial contact</div>
                            </div>
                            <div style="flex: 1; padding: 6px; margin: 0 3px; background: #17a2b8; color: white; border-radius: 4px;">
                                <i class="fa fa-filter" style="display: block; font-size: 14px; margin-bottom: 3px;"></i>
                                <strong>Qualification</strong>
                                <div style="font-size: 9px; margin-top: 2px;">Assess fit</div>
                            </div>
                            <div style="flex: 1; padding: 6px; margin: 0 3px; background: #ffc107; color: white; border-radius: 4px;">
                                <i class="fa fa-file-text" style="display: block; font-size: 14px; margin-bottom: 3px;"></i>
                                <strong>Proposal</strong>
                                <div style="font-size: 9px; margin-top: 2px;">Present offer</div>
                            </div>
                            <div style="flex: 1; padding: 6px; margin: 0 3px; background: #6f42c1; color: white; border-radius: 4px;">
                                <i class="fa fa-handshake-o" style="display: block; font-size: 14px; margin-bottom: 3px;"></i>
                                <strong>Negotiation</strong>
                                <div style="font-size: 9px; margin-top: 2px;">Finalize terms</div>
                            </div>
                            <div style="flex: 1; padding: 6px; margin: 0 3px; background: #28a745; color: white; border-radius: 4px;">
                                <i class="fa fa-trophy" style="display: block; font-size: 14px; margin-bottom: 3px;"></i>
                                <strong>Closed Won</strong>
                                <div style="font-size: 9px; margin-top: 2px;">Deal success</div>
                            </div>
                        </div>
                    </div>

                    <!-- Benefits -->
                    <div style="background: #d4edda; padding: 12px; border-radius: 6px; border-left: 4px solid #28a745;">
                        <h4 style="margin: 0 0 10px 0; font-size: 14px; color: #155724;"><i class="fa fa-check-circle"></i> Key Benefits</h4>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 6px; font-size: 11px;">
                            <div style="display: flex; align-items: start;">
                                <i class="fa fa-check" style="color: #28a745; margin-right: 6px; margin-top: 2px;"></i>
                                <span>Centralized customer information</span>
                            </div>
                            <div style="display: flex; align-items: start;">
                                <i class="fa fa-check" style="color: #28a745; margin-right: 6px; margin-top: 2px;"></i>
                                <span>Improved sales forecasting</span>
                            </div>
                            <div style="display: flex; align-items: start;">
                                <i class="fa fa-check" style="color: #28a745; margin-right: 6px; margin-top: 2px;"></i>
                                <span>Better customer relationships</span>
                            </div>
                            <div style="display: flex; align-items: start;">
                                <i class="fa fa-check" style="color: #28a745; margin-right: 6px; margin-top: 2px;"></i>
                                <span>Streamlined sales process</span>
                            </div>
                            <div style="display: flex; align-items: start;">
                                <i class="fa fa-check" style="color: #28a745; margin-right: 6px; margin-top: 2px;"></i>
                                <span>Automated follow-ups & reminders</span>
                            </div>
                            <div style="display: flex; align-items: start;">
                                <i class="fa fa-check" style="color: #28a745; margin-right: 6px; margin-top: 2px;"></i>
                                <span>Data-driven decision making</span>
                            </div>
                            <div style="display: flex; align-items: start;">
                                <i class="fa fa-check" style="color: #28a745; margin-right: 6px; margin-top: 2px;"></i>
                                <span>Enhanced team collaboration</span>
                            </div>
                            <div style="display: flex; align-items: start;">
                                <i class="fa fa-check" style="color: #28a745; margin-right: 6px; margin-top: 2px;"></i>
                                <span>Increased revenue & ROI</span>
                            </div>
                        </div>
                    </div>
                </div>
            `,
            width: '900px',
            showCloseButton: true,
            showConfirmButton: true,
            confirmButtonText: '<i class="fa fa-thumbs-up"></i> Got It!',
            confirmButtonColor: '#667eea',
            customClass: {
                popup: 'crm-workflow-modal',
                title: 'crm-workflow-title'
            }
        });
    }
</script>

<style>
    .crm-workflow-modal {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif !important;
    }

    .crm-workflow-title {
        font-size: 20px !important;
        font-weight: 600 !important;
    }
</style>