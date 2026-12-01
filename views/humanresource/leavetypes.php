<?php

use yii\helpers\Html;
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    /* Leave Types Management Styles - Matching Classes UI */
    .leave-type-card {
        background: #fff;
        border: 1px solid #E3E9ED;
        border-radius: 4px;
        padding: 15px;
        margin-bottom: 15px;
        transition: all 0.2s;
    }

    .leave-type-card:hover {
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        border-color: #87B87F;
    }

    .leave-type-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }

    .leave-type-name {
        font-size: 16px;
        font-weight: 600;
        color: #87B87F;
    }

    .leave-type-code {
        font-size: 12px;
        color: #999;
        background: #F3F6F9;
        padding: 3px 8px;
        border-radius: 3px;
        margin-left: 5px;
    }

    .leave-type-stats {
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

    .filter-panel {
        background: #F9FAFB;
        padding: 12px 15px;
        border-radius: 4px;
        margin-bottom: 15px;
        border: 1px solid #E3E9ED;
    }

    .filter-panel label {
        font-size: 12px;
        font-weight: 600;
        color: #555;
        margin-bottom: 5px;
    }

    .color-badge {
        display: inline-block;
        width: 20px;
        height: 20px;
        border-radius: 3px;
        border: 1px solid #ddd;
        vertical-align: middle;
        margin-right: 5px;
    }
</style>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li><i class="ace-icon fa fa-home home-icon"></i> <a href="index.php">Home</a></li>
                <li><a href="index.php?r=humanresource/index">Human Resource</a></li>
                <li class="active">Leave Types Management</li>
            </ul>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-xs-12">
                    <!-- Filter Panel -->
                    <div class="filter-panel">
                        <div class="row">
                            <div class="col-md-4">
                                <label><i class="fa fa-filter"></i> Filter Leave Types</label>
                                <input type="text" id="leave_type_filter" class="form-control input-sm"
                                    placeholder="Search by name or code..." onkeyup="filterLeaveTypes()">
                            </div>
                            <div class="col-md-3">
                                <label><i class="fa fa-sort-amount-desc"></i> Sort By</label>
                                <select id="sort_filter" class="form-control input-sm" onchange="sortLeaveTypes()">
                                    <option value="name_asc">Name (A-Z)</option>
                                    <option value="name_desc">Name (Z-A)</option>
                                    <option value="max_days_desc">Max Days (High to Low)</option>
                                    <option value="max_days_asc">Max Days (Low to High)</option>
                                    <option value="status">Status (Active First)</option>
                                </select>
                            </div>
                            <div class="col-md-5 text-right">
                                <label style="visibility: hidden;">Actions</label>
                                <div>
                                    <?php if ($can['can_add'] == '1'): ?>
                                        <button type="button" class="btn btn-success btn-sm" onclick="openLeaveTypeModal()">
                                            <i class="ace-icon fa fa-plus"></i> Add Leave Type
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="widget-box">
                        <div class="widget-header widget-header-flat">
                            <h4 class="widget-title">
                                <i class="ace-icon fa fa-calendar"></i>
                                Leave Types Management
                            </h4>
                            <div class="widget-toolbar">
                                <span class="badge badge-success" id="leave_type_count" style="font-size: 11px;">
                                    <?= count($leave_types) ?> Leave Type<?= count($leave_types) != 1 ? 's' : '' ?>
                                </span>
                            </div>
                        </div>

                        <div class="widget-body">
                            <div class="widget-main padding-12">
                                <?php if (empty($leave_types)): ?>
                                    <div class="alert alert-info text-center">
                                        <i class="ace-icon fa fa-info-circle fa-3x" style="color: #6FB3E0;"></i>
                                        <h4 style="margin-top: 15px;">No Leave Types Found</h4>
                                        <p>Start by adding your first leave type using the button above</p>
                                    </div>
                                <?php else: ?>
                                    <div class="row" id="leave_types_container">
                                        <?php foreach ($leave_types as $type): ?>
                                            <div class="col-md-4 col-sm-6 leave-type-item"
                                                data-leave-type-name="<?= strtolower(htmlspecialchars($type['name'])) ?>"
                                                data-leave-type-code="<?= strtolower(htmlspecialchars($type['code'] ?? '')) ?>"
                                                data-max-days="<?= $type['max_days'] ?? 0 ?>"
                                                data-status="<?= $type['status'] ?? 0 ?>">
                                                <div class="leave-type-card">
                                                    <div class="leave-type-header">
                                                        <div style="flex: 1;">
                                                            <div class="leave-type-name">
                                                                <span class="color-badge"
                                                                    style="background-color: <?= htmlspecialchars($type['widget_color'] ?? '#428bca') ?>;"></span>
                                                                <?= htmlspecialchars($type['name']) ?>
                                                                <?php if (!empty($type['code'])): ?>
                                                                    <span class="leave-type-code">
                                                                        <?= htmlspecialchars($type['code']) ?>
                                                                    </span>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                        <div class="btn-group">
                                                            <?php if ($can['can_edit'] == '1'): ?>
                                                                <button type="button" class="btn btn-xs btn-info"
                                                                    onclick="editLeaveType(<?= $type['leave_type_id'] ?>)"
                                                                    title="Edit">
                                                                    <i class="ace-icon fa fa-pencil"></i>
                                                                </button>
                                                            <?php endif; ?>
                                                            <?php if ($can['can_delete'] == '1'): ?>
                                                                <button type="button" class="btn btn-xs btn-danger"
                                                                    onclick="deleteLeaveType(<?= $type['leave_type_id'] ?>, '<?= htmlspecialchars($type['name'], ENT_QUOTES) ?>')"
                                                                    title="Delete">
                                                                    <i class="ace-icon fa fa-trash-o"></i>
                                                                </button>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>

                                                    <?php if (!empty($type['description'])): ?>
                                                        <p style="font-size: 12px; color: #666; margin: 8px 0;">
                                                            <?= htmlspecialchars($type['description']) ?>
                                                        </p>
                                                    <?php endif; ?>

                                                    <div class="leave-type-stats">
                                                        <div class="stat-item">
                                                            <i class="fa fa-calendar"></i>
                                                            <span><?= $type['max_days'] ?? 0 ?> Max Days</span>
                                                        </div>
                                                        <div class="stat-item">
                                                            <i
                                                                class="fa fa-<?= $type['status'] == 1 ? 'check-circle' : 'times-circle' ?>"></i>
                                                            <span><?= $type['status'] == 1 ? 'Active' : 'Inactive' ?></span>
                                                        </div>
                                                    </div>

                                                    <?php if (!empty($type['max_days_staff']) || !empty($type['max_days_student'])): ?>
                                                        <div
                                                            style="margin-top: 8px; padding-top: 8px; border-top: 1px solid #E3E9ED;">
                                                            <div style="font-size: 10px; color: #999; margin-bottom: 5px;">
                                                                <i class="fa fa-users"></i> Limits:
                                                            </div>
                                                            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                                                                <?php if (!empty($type['max_days_staff'])): ?>
                                                                    <span class="label label-info" style="font-size: 10px;">
                                                                        Staff: <?= $type['max_days_staff'] ?> days/session
                                                                    </span>
                                                                <?php endif; ?>
                                                                <?php if (!empty($type['max_days_student'])): ?>
                                                                    <span class="label label-info" style="font-size: 10px;">
                                                                        Student: <?= $type['max_days_student'] ?> days/session
                                                                    </span>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?>

                                                    <?php if ($type['carry_forward'] == 1): ?>
                                                        <div
                                                            style="margin-top: 8px; padding-top: 8px; border-top: 1px solid #E3E9ED;">
                                                            <span class="label label-warning" style="font-size: 10px;">
                                                                <i class="fa fa-arrow-right"></i> Carry Forward Allowed
                                                            </span>
                                                        </div>
                                                    <?php endif; ?>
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
    // Global variables
    let allLeaveTypes = <?= json_encode($leave_types) ?>;

    // Get CSRF token from meta tag
    function getCsrfToken() {
        const metaTag = document.querySelector('meta[name="csrf-token"]');
        return metaTag ? metaTag.getAttribute('content') : '';
    }

    // Filter leave types by search text
    function filterLeaveTypes() {
        const searchText = $('#leave_type_filter').val().toLowerCase();
        let visibleCount = 0;

        $('.leave-type-item').each(function() {
            const name = $(this).data('leave-type-name');
            const code = $(this).data('leave-type-code');

            if (name.includes(searchText) || code.includes(searchText)) {
                $(this).show();
                visibleCount++;
            } else {
                $(this).hide();
            }
        });

        updateLeaveTypeCount(visibleCount);
    }

    // Sort leave types
    function sortLeaveTypes() {
        const sortBy = $('#sort_filter').val();
        const container = $('#leave_types_container');
        const items = $('.leave-type-item').get();

        items.sort(function(a, b) {
            const aName = $(a).data('leave-type-name');
            const bName = $(b).data('leave-type-name');
            const aMaxDays = parseInt($(a).data('max-days')) || 0;
            const bMaxDays = parseInt($(b).data('max-days')) || 0;
            const aStatus = parseInt($(a).data('status')) || 0;
            const bStatus = parseInt($(b).data('status')) || 0;

            switch (sortBy) {
                case 'name_asc':
                    return aName > bName ? 1 : -1;
                case 'name_desc':
                    return aName < bName ? 1 : -1;
                case 'max_days_desc':
                    return bMaxDays - aMaxDays;
                case 'max_days_asc':
                    return aMaxDays - bMaxDays;
                case 'status':
                    return bStatus - aStatus;
                default:
                    return 0;
            }
        });

        $.each(items, function(idx, item) {
            container.append(item);
        });
    }

    // Update leave type count badge
    function updateLeaveTypeCount(count) {
        $('#leave_type_count').text(count + ' Leave Type' + (count !== 1 ? 's' : ''));
    }

    // Open add leave type modal
    function openLeaveTypeModal() {
        Swal.fire({
            title: '<i class="fa fa-calendar"></i> Add Leave Type',
            html: `
            <div style="text-align: left;">
                <div class="form-group">
                    <label>Name <span class="text-danger">*</span></label>
                    <input type="text" id="leave_type_name" class="form-control" placeholder="e.g., Annual Leave, Sick Leave" required>
                </div>
                
                <div class="form-group">
                    <label>Code <span class="text-danger">*</span></label>
                    <input type="text" id="leave_type_code" class="form-control" placeholder="e.g., AL, SL" required>
                </div>
                
                <div class="form-group">
                    <label>Description</label>
                    <textarea id="leave_type_description" class="form-control" rows="3" placeholder="Brief description of the leave type"></textarea>
                </div>
                
                <div class="form-group">
                    <label>Max Days</label>
                    <input type="number" id="max_days" class="form-control" placeholder="e.g., 30" min="0">
                </div>
                
                <div class="row">
                    <div class="col-xs-6">
                        <div class="form-group">
                            <label>Max Days (Staff)</label>
                            <input type="number" id="max_days_staff" class="form-control" placeholder="e.g., 20" min="0">
                        </div>
                    </div>
                    <div class="col-xs-6">
                        <div class="form-group">
                            <label>Max Days (Student)</label>
                            <input type="number" id="max_days_student" class="form-control" placeholder="e.g., 15" min="0">
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Widget Color</label>
                    <input type="color" id="widget_color" class="form-control" value="#428bca">
                </div>
                
                <div class="form-group">
                    <label>
                        <input type="checkbox" id="carry_forward" value="1"> Allow Carry Forward
                    </label>
                </div>
                
                <div class="form-group">
                    <label>
                        <input type="checkbox" id="status" value="1" checked> Active
                    </label>
                </div>
            </div>
        `,
            width: '500px',
            showCancelButton: true,
            confirmButtonText: '<i class="fa fa-save"></i> Save',
            cancelButtonText: '<i class="fa fa-times"></i> Cancel',
            confirmButtonColor: '#87B87F',
            preConfirm: () => {
                const name = $('#leave_type_name').val().trim();
                const code = $('#leave_type_code').val().trim();

                if (!name || !code) {
                    Swal.showValidationMessage('Name and Code are required');
                    return false;
                }

                return {
                    name: name,
                    code: code,
                    description: $('#leave_type_description').val().trim(),
                    max_days: $('#max_days').val() || 0,
                    max_days_staff: $('#max_days_staff').val() || null,
                    max_days_student: $('#max_days_student').val() || null,
                    widget_color: $('#widget_color').val(),
                    carry_forward: $('#carry_forward').is(':checked') ? 1 : 0,
                    status: $('#status').is(':checked') ? 1 : 0
                };
            }
        }).then((result) => {
            if (result.isConfirmed && result.value) {
                saveLeaveType(result.value);
            }
        });
    }

    // Edit leave type
    function editLeaveType(leaveTypeId) {
        // Find the leave type data
        const leaveType = allLeaveTypes.find(lt => lt.leave_type_id == leaveTypeId);

        if (!leaveType) {
            Swal.fire('Error', 'Leave type not found', 'error');
            return;
        }

        Swal.fire({
            title: '<i class="fa fa-edit"></i> Edit Leave Type',
            html: `
                <div style="text-align: left;">
                    <div class="form-group">
                        <label>Name <span class="text-danger">*</span></label>
                        <input type="text" id="leave_type_name" class="form-control" value="${leaveType.name || ''}" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Code <span class="text-danger">*</span></label>
                        <input type="text" id="leave_type_code" class="form-control" value="${leaveType.code || ''}" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Description</label>
                        <textarea id="leave_type_description" class="form-control" rows="3">${leaveType.description || ''}</textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Max Days</label>
                        <input type="number" id="max_days" class="form-control" value="${leaveType.max_days || 0}" min="0">
                    </div>
                    
                    <div class="row">
                        <div class="col-xs-6">
                            <div class="form-group">
                                <label>Max Days (Staff)</label>
                                <input type="number" id="max_days_staff" class="form-control" value="${leaveType.max_days_staff || ''}" min="0">
                            </div>
                        </div>
                        <div class="col-xs-6">
                            <div class="form-group">
                                <label>Max Days (Student)</label>
                                <input type="number" id="max_days_student" class="form-control" value="${leaveType.max_days_student || ''}" min="0">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Widget Color</label>
                        <input type="color" id="widget_color" class="form-control" value="${leaveType.widget_color || '#428bca'}">
                    </div>
                    
                    <div class="form-group">
                        <label>
                            <input type="checkbox" id="carry_forward" value="1" ${leaveType.carry_forward == 1 ? 'checked' : ''}> Allow Carry Forward
                        </label>
                    </div>
                    
                    <div class="form-group">
                        <label>
                            <input type="checkbox" id="status" value="1" ${leaveType.status == 1 ? 'checked' : ''}> Active
                        </label>
                    </div>
                </div>
            `,
            width: '500px',
            showCancelButton: true,
            confirmButtonText: '<i class="fa fa-save"></i> Update',
            cancelButtonText: '<i class="fa fa-times"></i> Cancel',
            confirmButtonColor: '#87B87F',
            preConfirm: () => {
                const name = $('#leave_type_name').val().trim();
                const code = $('#leave_type_code').val().trim();

                if (!name || !code) {
                    Swal.showValidationMessage('Name and Code are required');
                    return false;
                }

                return {
                    leave_type_id: leaveTypeId,
                    name: name,
                    code: code,
                    description: $('#leave_type_description').val().trim(),
                    max_days: $('#max_days').val() || 0,
                    max_days_staff: $('#max_days_staff').val() || null,
                    max_days_student: $('#max_days_student').val() || null,
                    widget_color: $('#widget_color').val(),
                    carry_forward: $('#carry_forward').is(':checked') ? 1 : 0,
                    status: $('#status').is(':checked') ? 1 : 0
                };
            }
        }).then((result) => {
            if (result.isConfirmed && result.value) {
                saveLeaveType(result.value);
            }
        });
    }

    // Save leave type
    function saveLeaveType(data) {
        // Add CSRF token to data
        data._csrf = getCsrfToken();

        $.ajax({
            url: 'index.php?r=humanresource/saveleavetype',
            type: 'POST',
            data: data,
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('Error', response.message, 'error');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
                Swal.fire('Error', 'Failed to save leave type', 'error');
            }
        });
    }

    // Delete leave type
    function deleteLeaveType(leaveTypeId, leaveTypeName) {
        Swal.fire({
            title: 'Delete Leave Type?',
            html: `Are you sure you want to delete <strong>${leaveTypeName}</strong>?<br><br>This action cannot be undone.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d15b47',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'index.php?r=humanresource/deleteleavetype',
                    type: 'POST',
                    data: {
                        leave_type_id: leaveTypeId,
                        _csrf: getCsrfToken()
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: response.message,
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire('Error', response.message, 'error');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error:', error);
                        Swal.fire('Error', 'Failed to delete leave type', 'error');
                    }
                });
            }
        });
    }
</script>

<?php
// Flash messages
if (Yii::$app->session->hasFlash('success')): ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '<?= Yii::$app->session->getFlash('success') ?>',
            timer: 2000,
            showConfirmButton: false
        });
    </script>
<?php endif; ?>

<?php if (Yii::$app->session->hasFlash('error')): ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: '<?= Yii::$app->session->getFlash('error') ?>',
            timer: 2000,
            showConfirmButton: false
        });
    </script>
<?php endif; ?>