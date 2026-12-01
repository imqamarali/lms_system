<?php

use yii\helpers\Html;
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    /* Leave Approvals Configuration Styles - Grid Layout */
    .approval-config-card {
        background: #fff;
        border: 1px solid #E3E9ED;
        border-radius: 4px;
        padding: 15px;
        margin-bottom: 15px;
        transition: all 0.2s;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .approval-config-card:hover {
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        border-color: #87B87F;
    }

    .class-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }

    .class-name {
        font-size: 16px;
        font-weight: 600;
        color: #87B87F;
    }

    .class-stats {
        display: flex;
        gap: 15px;
        margin-top: 10px;
        font-size: 11px;
    }

    .stat-item {
        display: flex;
        align-items: center;
        gap: 5px;
        color: #666;
    }

    .stat-item i {
        color: #87B87F;
    }

    .approver-list {
        margin-top: 8px;
    }

    .approver-item {
        background: #F9FAFB;
        border: 1px solid #E3E9ED;
        border-radius: 3px;
        padding: 6px 10px;
        margin-bottom: 6px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 12px;
    }

    .approval-level-badge {
        background: #87B87F;
        color: white;
        padding: 3px 8px;
        border-radius: 3px;
        font-size: 10px;
        font-weight: 600;
        margin-right: 8px;
    }

    .days-range {
        font-size: 11px;
        color: #666;
        margin-left: 10px;
    }

    .approval-level-group {
        margin-bottom: 8px;
        padding: 8px;
        background: #F9FAFB;
        border-left: 3px solid #87B87F;
        border-radius: 3px;
    }

    .approval-level-title {
        font-weight: 600;
        color: #87B87F;
        margin-bottom: 6px;
        font-size: 12px;
    }

    .approver-info {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .approver-type-badge {
        padding: 4px 10px;
        border-radius: 3px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
    }

    .badge-role {
        background: #E3F2FD;
        color: #1976D2;
    }

    .badge-department {
        background: #F3E5F5;
        color: #7B1FA2;
    }

    .badge-user {
        background: #E8F5E9;
        color: #2E7D32;
    }

    .approver-name {
        font-weight: 500;
        color: #333;
    }

    .no-approvers {
        color: #999;
        font-style: italic;
        padding: 15px;
        text-align: center;
    }

    .filter-panel {
        background: #F9FAFB;
        padding: 15px;
        border-radius: 4px;
        margin-bottom: 20px;
        border: 1px solid #E3E9ED;
    }

    /* Flow View Styles - Compact Row Layout */
    .flow-view-container {
        background: #F9FAFB;
        border: 1px solid #E3E9ED;
        border-radius: 4px;
        padding: 10px;
        margin-top: 8px;
        margin-bottom: 8px;
    }

    .flow-view-title {
        font-size: 12px;
        font-weight: 600;
        color: #87B87F;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .flow-steps-row {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .flow-step {
        background: #fff;
        border: 1px solid #E3E9ED;
        border-radius: 4px;
        padding: 8px 10px;
        min-width: 150px;
        flex: 0 0 auto;
    }

    .flow-step-header {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 4px;
    }

    .flow-step-label {
        background: #87B87F;
        color: white;
        padding: 2px 6px;
        border-radius: 3px;
        font-size: 10px;
        font-weight: 600;
    }

    .flow-step-content {
        font-size: 11px;
        color: #555;
        line-height: 1.4;
    }

    .flow-arrow {
        color: #87B87F;
        font-size: 14px;
        margin: 0 4px;
    }

    /* Modal Styles */
    .swal2-popup {
        overflow: visible !important;
    }

    .swal2-html-container {
        overflow: visible !important;
        max-height: none !important;
    }

    .approver-field-group {
        margin-bottom: 15px;
        padding: 15px;
        border: 1px solid #E3E9ED;
        border-radius: 6px;
        background: #F9FAFB;
    }

    .approver-field-group-header {
        font-weight: 600;
        color: #87B87F;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
    }

    .system-user-select {
        margin-top: 10px;
        padding-top: 10px;
        border-top: 1px dashed #E3E9ED;
    }
</style>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li><i class="ace-icon fa fa-home home-icon"></i> <a href="index.php">Home</a></li>
                <li><a href="index.php?r=humanresource/dashboard">Human Resource</a></li>
                <li class="active">Leave Approvals Configuration</li>
            </ul>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-xs-12">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat">
                            <h4 class="widget-title">
                                <i class="ace-icon fa fa-check-square-o"></i>
                                Leave Approvals Configuration
                            </h4>
                            <div class="widget-toolbar">
                                <?php if ($can['can_add'] == '1'): ?>
                                    <div class="header-buttons">
                                        <button type="button" class="btn btn-success btn-sm"
                                            onclick="showAddApprovalModal()">
                                            <i class="fa fa-plus"></i> Add Approval Configuration
                                        </button>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="widget-body">
                            <div class="widget-main padding-12">
                                <div class="alert alert-info">
                                    <i class="fa fa-info-circle"></i>
                                    <strong>Configure Leave Approvals:</strong> Set which roles or departments can
                                    approve leave applications for specific roles.
                                </div>

                                <?php if (empty($grouped_configs)): ?>
                                    <div class="alert alert-info text-center">
                                        <i class="ace-icon fa fa-info-circle fa-3x" style="color: #6FB3E0;"></i>
                                        <h4 style="margin-top: 15px;">No Approval Configurations Found</h4>
                                        <p>Start by adding your first approval configuration using the button above</p>
                                    </div>
                                <?php else: ?>
                                    <div class="row" id="approval_configs_container">
                                        <?php foreach ($grouped_configs as $group): ?>
                                            <?php
                                            ksort($group['approvers']);
                                            $firstApprover = reset($group['approvers']);
                                            $minDays = $firstApprover[0]['min_days'] ?? 1;
                                            $maxDays = $firstApprover[0]['max_days'] ?? null;
                                            $daysText = $maxDays === null ? $minDays . '+ days' : $minDays . '-' . $maxDays . ' days';
                                            $approvalSteps = count($group['approvers']);
                                            ?>
                                            <div class="col-md-4 col-sm-6 approval-config-item">
                                                <div class="approval-config-card">
                                                    <div class="class-header">
                                                        <div style="flex: 1;">
                                                            <div class="class-name">
                                                                <i class="fa fa-user"
                                                                    style="font-size: 14px; margin-right: 5px;"></i>
                                                                <?= htmlspecialchars($group['role_name']) ?>
                                                            </div>
                                                            <?php if ($group['department_id']): ?>
                                                                <small
                                                                    style="font-size: 11px; color: #666; display: block; margin-top: 3px;">
                                                                    <i class="fa fa-building"></i>
                                                                    <?= htmlspecialchars($group['department_name']) ?>
                                                                </small>
                                                            <?php else: ?>
                                                                <small
                                                                    style="font-size: 11px; color: #999; display: block; margin-top: 3px;">
                                                                    <i class="fa fa-building"></i> All Departments
                                                                </small>
                                                            <?php endif; ?>
                                                        </div>
                                                        <div class="btn-group">
                                                            <?php if ($can['can_delete'] == '1'): ?>
                                                                <?php
                                                                ksort($group['approvers']);
                                                                foreach ($group['approvers'] as $level => $approvers):
                                                                    foreach ($approvers as $approver):
                                                                ?>
                                                                        <button type="button" class="btn btn-xs btn-danger"
                                                                            onclick="deleteApprovalConfig(<?= $approver['config_id'] ?>)"
                                                                            title="Remove">
                                                                            <i class="ace-icon fa fa-trash-o"></i>
                                                                        </button>
                                                                <?php
                                                                    endforeach;
                                                                    break; // Only show one delete button per card
                                                                endforeach;
                                                                ?>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>

                                                    <div class="class-stats">
                                                        <div class="stat-item">
                                                            <i class="fa fa-calendar"></i>
                                                            <span><?= $daysText ?></span>
                                                        </div>
                                                        <div class="stat-item">
                                                            <i class="fa fa-sitemap"></i>
                                                            <span><?= $approvalSteps ?>
                                                                Step<?= $approvalSteps != 1 ? 's' : '' ?></span>
                                                        </div>
                                                    </div>

                                                    <!-- Approval Flow Preview -->
                                                    <div class="flow-view-container" style="margin-top: 10px; padding: 10px;">
                                                        <div class="flow-steps-row">
                                                            <?php
                                                            $levelCount = count($group['approvers']);
                                                            $levelIndex = 0;
                                                            foreach ($group['approvers'] as $level => $approvers):
                                                                $levelIndex++;
                                                            ?>
                                                                <div class="flow-step">
                                                                    <div class="flow-step-header">
                                                                        <span class="flow-step-label">Step <?= $level ?></span>
                                                                    </div>
                                                                    <div class="flow-step-content">
                                                                        <?php foreach ($approvers as $approver): ?>
                                                                            <div style="margin-bottom: 3px;">
                                                                                <span
                                                                                    class="approver-type-badge <?= $approver['approver_type'] == 'role' ? 'badge-role' : 'badge-department' ?>"
                                                                                    style="font-size: 9px; padding: 2px 5px;">
                                                                                    <?= htmlspecialchars($approver['approver_type']) ?>
                                                                                </span>
                                                                                <span
                                                                                    style="font-size: 10px; display: block; margin-top: 2px;">
                                                                                    <?php
                                                                                    if ($approver['approver_type'] == 'role') {
                                                                                        echo htmlspecialchars($approver['approver_role_name'] ?? 'Unknown Role');
                                                                                    } else {
                                                                                        echo htmlspecialchars($approver['approver_department_name'] ?? 'Unknown Department');
                                                                                    }
                                                                                    ?>
                                                                                </span>
                                                                            </div>
                                                                        <?php endforeach; ?>
                                                                    </div>
                                                                </div>
                                                                <?php if ($levelIndex < $levelCount): ?>
                                                                    <span class="flow-arrow">→</span>
                                                                <?php endif; ?>
                                                            <?php endforeach; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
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

<script>
    // Store roles and departments for JavaScript
    const roles = <?= json_encode($roles) ?>;
    const departments = <?= json_encode($departments) ?>;

    // Show Add Approval Configuration Modal
    function showAddApprovalModal() {
        Swal.fire({
            title: '<strong>Add Leave Approval Configuration</strong><br><small>Configure approval flow for leave applications</small>',
            html: `
                <form id="approvalConfigForm" style="text-align: left;">
                    <!-- Step 1: Applicant Role -->
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label style="font-weight: bold; font-size: 14px;">Step 1: Select Applicant Role <span class="text-danger">*</span></label>
                        <select class="form-control" id="applicant_role_id" required onchange="updateFlowView()">
                                    <option value="">-- Select Role --</option>
                                    <?php foreach ($roles as $role): ?>
                                        <option value="<?= $role['id'] ?>">
                                            <?= htmlspecialchars($role['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <small class="text-muted">Role that applies for leave</small>
                            </div>

                    <!-- Step 2: Min and Max Days -->
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label style="font-weight: bold; font-size: 14px;">Step 2: Select Day Range <span class="text-danger">*</span></label>
                        <div class="row">
                            <div class="col-md-6">
                                <label style="font-weight: normal;">Minimum Days: <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="min_days" value="1" min="1" required onchange="updateFlowView()">
                        </div>
                        <div class="col-md-6">
                                <label style="font-weight: normal;">Maximum Days:</label>
                                <input type="number" class="form-control" id="max_days" min="1" placeholder="Leave empty for no limit" onchange="updateFlowView()">
                            </div>
                        </div>
                        <small class="text-muted">Define the day range for this approval configuration</small>
                    </div>

                    <!-- Step 3: Approver Role -->
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label style="font-weight: bold; font-size: 14px;">Step 3: Select Approver Role <span class="text-danger">*</span></label>
                        <div id="approver_roles_container">
                            <div class="approver-role-item" style="margin-bottom: 10px; padding: 10px; border: 1px solid #E3E9ED; border-radius: 4px; background: #F9FAFB;">
                                <div class="row">
                                    <div class="col-md-12">
                                        <label style="font-weight: normal; font-size: 12px;">Approver Role:</label>
                                        <select class="form-control approver-role-select" data-sequence="1" required onchange="updateFlowView()">
                                            <option value="">-- Select Role --</option>
                                            <?php foreach ($roles as $role): ?>
                                                <option value="<?= $role['id'] ?>">
                                                    <?= htmlspecialchars($role['name']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <small class="text-muted" style="display: block; margin-top: 5px;">Select the role that will approve leave applications for this configuration.</small>
                    </div>

                    <!-- Real-time Flow View -->
                    <div id="flow_view_modal" class="flow-view-container" style="margin-top: 20px; display: none;">
                        <div class="flow-view-title">
                            <i class="fa fa-sitemap"></i> Approval Flow Preview
                        </div>
                        <div id="flow_view_content">
                            <!-- Flow will be generated here -->
                        </div>
                    </div>
                </form>
            `,
            width: '90%',
            maxWidth: '1000px',
            showCancelButton: true,
            confirmButtonText: '<i class="fa fa-save"></i> Save Configuration',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#28a745',
            customClass: {
                popup: 'swal2-popup-wide',
                htmlContainer: 'swal2-html-container-wide'
            },
            didOpen: () => {
                // Initialize flow view
                updateFlowView();
            },
            preConfirm: () => {
                const applicantRoleId = document.getElementById('applicant_role_id').value;
                const minDays = document.getElementById('min_days').value;
                const maxDays = document.getElementById('max_days').value;

                if (!applicantRoleId || minDays === '') {
                    Swal.showValidationMessage('Please fill all required fields');
                    return false;
                }

                if (parseInt(minDays) < 1) {
                    Swal.showValidationMessage('Minimum days must be at least 1');
                    return false;
                }

                if (maxDays !== '' && parseInt(maxDays) < parseInt(minDays)) {
                    Swal.showValidationMessage('Maximum days cannot be less than minimum days');
                    return false;
                }

                // Collect approver role (only one allowed)
                const approverSelect = document.querySelector('.approver-role-select');
                const approverRoleId = approverSelect ? approverSelect.value : '';

                if (!approverRoleId) {
                    Swal.showValidationMessage('Please select an approver role');
                    return false;
                }

                const approverRoles = [{
                    sequence: 1,
                    role_id: approverRoleId
                }];

                return {
                    applicant_role_id: applicantRoleId,
                    applicant_department_id: '', // Not used in simplified version
                    min_days: minDays,
                    max_days: maxDays === '' ? null : maxDays,
                    approver_roles: approverRoles
                };
            }
        }).then((result) => {
            if (result.isConfirmed && result.value) {
                saveApprovalConfig(result.value);
            }
        });
    }

    // Note: addApproverRole, removeApproverRole, and updateSequenceNumbers functions removed
    // Only one approver role is allowed now

    // Update flow view in real-time
    function updateFlowView() {
        const flowContainer = document.getElementById('flow_view_modal');
        const flowContent = document.getElementById('flow_view_content');
        const applicantRoleId = document.getElementById('applicant_role_id')?.value;
        const minDays = document.getElementById('min_days')?.value || '1';
        const maxDays = document.getElementById('max_days')?.value || '';

        if (!applicantRoleId) {
            flowContainer.style.display = 'none';
            return;
        }

        // Get applicant role name
        const applicantRole = roles.find(r => r.id == applicantRoleId);
        const applicantRoleName = applicantRole ? applicantRole.name : 'Unknown Role';

        // Get approver roles
        const approverSelects = document.querySelectorAll('.approver-role-select');
        const approverRoles = [];
        approverSelects.forEach((select) => {
            if (select.value) {
                const role = roles.find(r => r.id == select.value);
                const sequence = parseInt(select.getAttribute('data-sequence'));
                if (role) {
                    approverRoles.push({
                        sequence: sequence,
                        role_id: role.id,
                        role_name: role.name
                    });
                }
            }
        });

        // Build flow view
        let flowHtml = '';
        flowHtml += `<div class="flow-step">
        <div class="flow-step-header">
            <span class="flow-step-label">Applicant</span>
        </div>
        <div class="flow-step-content">
            <strong>${applicantRoleName}</strong>
        </div>
    </div>`;

        if (approverRoles.length > 0) {
            flowHtml += '<div class="flow-arrow">↓</div>';
        }

        const daysText = maxDays ? `${minDays}-${maxDays} days` : `${minDays}+ days`;

        // Add approval steps
        approverRoles.forEach((approver, index) => {
            flowHtml += `<div class="flow-step">
            <div class="flow-step-header">
                <span class="flow-step-label">Step ${approver.sequence}</span>
                <span style="font-weight: 600; color: #333;">${daysText}</span>
            </div>
            <div class="flow-step-content">
                <span class="approver-type-badge badge-role">Role</span>
                <span class="approver-name">${approver.role_name}</span>
                ${approver.sequence > 1 ? `<div style="margin-top: 8px; font-size: 11px; color: #666; font-style: italic;">
                    <i class="fa fa-info-circle"></i> Requires Step ${approver.sequence - 1} approval first
                </div>` : ''}
            </div>
        </div>`;

            if (index < approverRoles.length - 1) {
                flowHtml += '<div class="flow-arrow">↓</div>';
            }
        });

        flowContent.innerHTML = flowHtml;
        flowContainer.style.display = approverRoles.length > 0 ? 'block' : 'none';
    }

    // Save approval configuration
    function saveApprovalConfig(data) {
        // Save all approver roles with their sequence as approval levels
        let savePromises = [];

        data.approver_roles.forEach(function(approverRole) {
            savePromises.push(
                $.ajax({
                    url: 'index.php?r=humanresource/saveleaveapprovalconfig',
                    type: 'POST',
                    data: {
                        _csrf: '<?= Yii::$app->request->getCsrfToken() ?>',
                        applicant_role_id: data.applicant_role_id,
                        applicant_department_id: data.applicant_department_id || '',
                        approver_type: 'role',
                        approver_id: approverRole.role_id,
                        approval_level: approverRole.sequence,
                        min_days: data.min_days,
                        max_days: data.max_days
                    },
                    dataType: 'json'
                })
            );
        });

        // Show loading
        Swal.fire({
            title: 'Saving...',
            text: 'Please wait while we save the configuration',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        // Wait for all saves to complete
        Promise.all(savePromises)
            .then(function(responses) {
                // Check if all were successful
                const allSuccess = responses.every(r => r.success !== false);

                if (allSuccess) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Configuration Saved!',
                        text: `Successfully configured approval for ${data.approver_roles.length} role(s)`,
                        timer: 2000
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    const errors = responses.filter(r => r.success === false).map(r => r.message).join(', ');
                    Swal.fire('Error!', 'Some configurations failed to save: ' + errors, 'error');
                }
            })
            .catch(function(error) {
                Swal.fire('Error!', 'Failed to save configuration: ' + (error.message || 'Unknown error'), 'error');
            });
    }

    // Delete approval configuration
    function deleteApprovalConfig(configId) {
        Swal.fire({
            title: 'Are you sure?',
            text: 'This will remove the approval configuration. This action cannot be undone.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'index.php?r=humanresource/deleteleaveapprovalconfig',
                    type: 'POST',
                    data: {
                        _csrf: '<?= Yii::$app->request->getCsrfToken() ?>',
                        config_id: configId
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: response.message,
                                timer: 2000
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire('Error!', response.message || 'Failed to delete configuration',
                                'error');
                        }
                    },
                    error: function(xhr) {
                        let errorMsg = 'Failed to delete configuration';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMsg = xhr.responseJSON.message;
                        }
                        Swal.fire('Error!', errorMsg, 'error');
                    }
                });
            }
        });
    }
</script>

<style>
    .swal2-popup-wide {
        width: 75% !important;
        max-width: 900px !important;
    }

    .swal2-html-container-wide {
        overflow: visible !important;
        max-height: none !important;
        overflow-y: visible !important;
    }
</style>