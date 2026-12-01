<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Home</a>
                </li>
                <li class="active">Manage Academic Sessions</li>
            </ul>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-xs-12"></div>
                <div class="widget-box" id="widget-box-1">
                    <div class="widget-header">
                        <h5 class="widget-title">System Session</h5>
                        <div class="widget-toolbar">
                            <?php if ($permissions['can_edit'] == 1): ?>
                            <span style="cursor: pointer;" class="label label-xlg label-primary "
                                onclick="openSessionModal()">
                                Add New Session
                            </span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="widget-body">
                        <div class="widget-main padding-12">
                            <?php if (count($session) == 0) { ?>
                            <div class="alert alert-info text-center">
                                <i class="ace-icon fa fa-info-circle fa-3x" style="color: #6FB3E0;"></i>
                                <h4 style="margin-top: 15px;">No Sessions Found</h4>
                                <p>Start by adding your first session using the button above</p>
                            </div>
                            <?php } else { ?>
                            <div class="row" id="sessions_container">
                                <?php foreach ($session as $key => $item):
                        $isActive = $item['is_active'] == 1;
                        $statusClass = $isActive ? 'label-success' : 'label-danger';
                        $statusText = $isActive ? 'Active' : 'Inactive';
                        $statusIcon = $isActive ? 'fa-check-circle' : 'fa-times-circle';
                    ?>
                                <div class="col-md-4 col-sm-6 session-item">
                                    <div class="class-card">
                                        <div class="class-header">
                                            <div style="flex: 1;">
                                                <div class="class-name">
                                                    <i class="<?php echo htmlspecialchars($item['icon']); ?>"
                                                        style="margin-right: 8px;"></i>
                                                    <?php echo htmlspecialchars($item['session_name']); ?>
                                                    <span class="label <?php echo $statusClass; ?>"
                                                        style="margin-left: 8px; font-size: 10px;">
                                                        <i class="ace-icon fa <?php echo $statusIcon; ?>"></i>
                                                        <?php echo $statusText; ?>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="btn-group">
                                                <?php if ($permissions['can_edit'] == 1): ?>
                                                <button type="button" class="btn btn-xs btn-info"
                                                    onclick="openSessionModal(<?php echo htmlspecialchars(json_encode($item)); ?>)"
                                                    title="Edit Session">
                                                    <i class="ace-icon fa fa-pencil"></i>
                                                </button>
                                                <?php endif; ?>
                                            </div>
                                        </div>

                                        <div class="class-stats">
                                            <div class="stat-item">
                                                <i class="ace-icon fa fa-calendar"></i>
                                                <span>Start: <?php echo htmlspecialchars($item['date']); ?></span>
                                            </div>
                                            <?php if (!empty($item['end_date'])): ?>
                                            <div class="stat-item">
                                                <i class="ace-icon fa fa-calendar-check-o"></i>
                                                <span>End: <?php echo htmlspecialchars($item['end_date']); ?></span>
                                            </div>
                                            <?php endif; ?>
                                        </div>

                                        <!-- Permissions Section -->
                                        <div
                                            style="margin-top: 10px; padding-top: 10px; border-top: 1px solid #E3E9ED;">
                                            <div style="font-size: 10px; color: #999; margin-bottom: 5px;">
                                                <i class="ace-icon fa fa-key"></i> Permissions:
                                            </div>
                                            <div style="display: flex; gap: 5px; flex-wrap: wrap;">
                                                <?php if (($item['view_permission'] ?? $item['view'] ?? 0) == 1): ?>
                                                <span class="label label-info" style="font-size: 9px;">
                                                    <i class="ace-icon fa fa-eye"></i> View
                                                </span>
                                                <?php endif; ?>
                                                <?php if (($item['edit_permission'] ?? $item['edit'] ?? 0) == 1): ?>
                                                <span class="label label-warning" style="font-size: 9px;">
                                                    <i class="ace-icon fa fa-pencil"></i> Edit
                                                </span>
                                                <?php endif; ?>
                                                <?php if (($item['update_permission'] ?? $item['update'] ?? 0) == 1): ?>
                                                <span class="label label-primary" style="font-size: 9px;">
                                                    <i class="ace-icon fa fa-refresh"></i> Update
                                                </span>
                                                <?php endif; ?>
                                                <?php if (($item['delete_permission'] ?? $item['delete'] ?? 0) == 1): ?>
                                                <span class="label label-danger" style="font-size: 9px;">
                                                    <i class="ace-icon fa fa-trash"></i> Delete
                                                </span>
                                                <?php endif; ?>
                                                <?php if (($item['view_permission'] ?? $item['view'] ?? 0) == 0 &&
                                            ($item['edit_permission'] ?? $item['edit'] ?? 0) == 0 &&
                                            ($item['update_permission'] ?? $item['update'] ?? 0) == 0 &&
                                            ($item['delete_permission'] ?? $item['delete'] ?? 0) == 0
                                        ): ?>
                                                <span class="label label-default" style="font-size: 9px;">
                                                    <i class="ace-icon fa fa-lock"></i> No Permissions
                                                </span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>




<style>
/* Session Management Styles - Matching Academic Classes UI */
.class-card {
    background: #fff;
    border: 1px solid #E3E9ED;
    border-radius: 4px;
    padding: 15px;
    margin-bottom: 15px;
    transition: all 0.2s;
}

.class-card:hover {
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
    flex-wrap: wrap;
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
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function openSessionModal(sessionData = null) {
    const isEdit = sessionData !== null;
    const title = isEdit ? 'Update Session' : 'New Session';
    const sessionId = isEdit ? (sessionData.session_id || sessionData.id || '') : '';
    const sessionName = isEdit ? (sessionData.session_name || '') : '';
    const icon = isEdit ? (sessionData.icon || '') : '';

    // Format dates for HTML5 date input (YYYY-MM-DD)
    let date = '';
    let endDate = '';
    if (isEdit) {
        if (sessionData.date) {
            // Handle different date formats
            let dateStr = sessionData.date.toString().trim();
            // If it's already in YYYY-MM-DD format, use it
            if (/^\d{4}-\d{2}-\d{2}$/.test(dateStr)) {
                date = dateStr;
            } else {
                // Try to parse and format the date
                const dateObj = new Date(dateStr);
                if (!isNaN(dateObj.getTime())) {
                    // Format as YYYY-MM-DD
                    const year = dateObj.getFullYear();
                    const month = String(dateObj.getMonth() + 1).padStart(2, '0');
                    const day = String(dateObj.getDate()).padStart(2, '0');
                    date = `${year}-${month}-${day}`;
                } else {
                    // If parsing fails, try to extract YYYY-MM-DD from string
                    const match = dateStr.match(/(\d{4}-\d{2}-\d{2})/);
                    if (match) {
                        date = match[1];
                    }
                }
            }
        }
        if (sessionData.end_date) {
            let endDateStr = sessionData.end_date.toString().trim();
            // If it's already in YYYY-MM-DD format, use it
            if (/^\d{4}-\d{2}-\d{2}$/.test(endDateStr)) {
                endDate = endDateStr;
            } else {
                // Try to parse and format the date
                const endDateObj = new Date(endDateStr);
                if (!isNaN(endDateObj.getTime())) {
                    // Format as YYYY-MM-DD
                    const year = endDateObj.getFullYear();
                    const month = String(endDateObj.getMonth() + 1).padStart(2, '0');
                    const day = String(endDateObj.getDate()).padStart(2, '0');
                    endDate = `${year}-${month}-${day}`;
                } else {
                    // If parsing fails, try to extract YYYY-MM-DD from string
                    const match = endDateStr.match(/(\d{4}-\d{2}-\d{2})/);
                    if (match) {
                        endDate = match[1];
                    }
                }
            }
        }
    }

    const isActive = isEdit ? (sessionData.is_active === 1 || sessionData.is_active === '1') : false;
    const viewPerm = isEdit ? ((sessionData.view_permission === 1 || sessionData.view === 1) || (sessionData
        .view_permission === '1' || sessionData.view === '1')) : false;
    const editPerm = isEdit ? ((sessionData.edit_permission === 1 || sessionData.edit === 1) || (sessionData
        .edit_permission === '1' || sessionData.edit === '1')) : false;
    const updatePerm = isEdit ? ((sessionData.update_permission === 1 || sessionData.update === 1) || (sessionData
        .update_permission === '1' || sessionData.update === '1')) : false;
    const deletePerm = isEdit ? ((sessionData.delete_permission === 1 || sessionData.delete === 1) || (sessionData
        .delete_permission === '1' || sessionData.delete === '1')) : false;

    Swal.fire({
        title: title,
        html: `
                <form id="sessionForm" style="text-align: left;">
                    <input type="hidden" id="swal_session_id" value="${sessionId}">
                    
                    <div class="form-group" style="margin-bottom: 15px;">
                        <label>Session Name <span class="text-danger">*</span></label>
                        <input type="text" id="swal_session_name" class="form-control" 
                            placeholder="e.g., Academic Year 2024-2025" 
                            value="${sessionName}" required>
                    </div>
                    
                    <div class="form-group" style="margin-bottom: 15px;">
                        <label>Icon Class <span class="text-danger">*</span></label>
                        <input type="text" id="swal_icon" class="form-control" 
                            placeholder="e.g., ace-icon fa fa-calendar" 
                            value="${icon}" required>
                        <small class="text-muted">
                            <i class="ace-icon fa fa-info-circle"></i> Use Font Awesome or Glyphicon icon classes
                        </small>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group" style="margin-bottom: 15px;">
                                <label>Start Date <span class="text-danger">*</span></label>
                                <input type="date" id="swal_date" class="form-control" 
                                    value="${date}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group" style="margin-bottom: 15px;">
                                <label>End Date</label>
                                <input type="date" id="swal_end_date" class="form-control" 
                                    value="${endDate}">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group" style="margin-bottom: 15px; padding: 15px; background: #f8f9fa; border-radius: 5px;">
                        <label style="display: block; margin-bottom: 10px; font-weight: bold;">
                            <i class="ace-icon fa fa-cog"></i> Status & Permissions
                        </label>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <label style="display: flex; align-items: center; cursor: pointer; font-weight: normal; margin-bottom: 8px;">
                                    <input type="checkbox" id="swal_active" ${isActive ? 'checked' : ''} 
                                        style="margin-right: 8px;">
                                    <span><i class="ace-icon fa fa-check-square-o"></i> Active</span>
                                </label>
                                
                                <label style="display: flex; align-items: center; cursor: pointer; font-weight: normal; margin-bottom: 8px;">
                                    <input type="checkbox" id="swal_view" ${viewPerm ? 'checked' : ''} 
                                        style="margin-right: 8px;">
                                    <span><i class="ace-icon fa fa-eye"></i> View</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label style="display: flex; align-items: center; cursor: pointer; font-weight: normal; margin-bottom: 8px;">
                                    <input type="checkbox" id="swal_edit" ${editPerm ? 'checked' : ''} 
                                        style="margin-right: 8px;">
                                    <span><i class="ace-icon fa fa-pencil"></i> Edit</span>
                                </label>
                                
                                <label style="display: flex; align-items: center; cursor: pointer; font-weight: normal; margin-bottom: 8px;">
                                    <input type="checkbox" id="swal_update" ${updatePerm ? 'checked' : ''} 
                                        style="margin-right: 8px;">
                                    <span><i class="ace-icon fa fa-refresh"></i> Update</span>
                                </label>
                                
                                <label style="display: flex; align-items: center; cursor: pointer; font-weight: normal; margin-bottom: 8px;">
                                    <input type="checkbox" id="swal_delete" ${deletePerm ? 'checked' : ''} 
                                        style="margin-right: 8px;">
                                    <span><i class="ace-icon fa fa-trash"></i> Delete</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </form>
            `,
        width: '700px',
        showCancelButton: true,
        confirmButtonText: isEdit ? '<i class="ace-icon fa fa-save"></i> Update Session' :
            '<i class="ace-icon fa fa-save"></i> Create Session',
        cancelButtonText: '<i class="ace-icon fa fa-times"></i> Cancel',
        confirmButtonColor: '#87B87F',
        cancelButtonColor: '#6c757d',
        focusConfirm: false,
        preConfirm: () => {
            const name = document.getElementById('swal_session_name').value.trim();
            const iconValue = document.getElementById('swal_icon').value.trim();
            const dateValue = document.getElementById('swal_date').value;
            const endDateValue = document.getElementById('swal_end_date').value;

            if (!name) {
                Swal.showValidationMessage('Session name is required');
                return false;
            }
            if (!iconValue) {
                Swal.showValidationMessage('Icon class is required');
                return false;
            }
            if (!dateValue) {
                Swal.showValidationMessage('Start date is required');
                return false;
            }

            return {
                session_id: document.getElementById('swal_session_id').value,
                session_name: name,
                icon: iconValue,
                date: dateValue,
                end_date: endDateValue || null,
                active: document.getElementById('swal_active').checked,
                view: document.getElementById('swal_view').checked,
                edit: document.getElementById('swal_edit').checked,
                update: document.getElementById('swal_update').checked,
                delete: document.getElementById('swal_delete').checked
            };
        },
        didOpen: () => {
            setTimeout(() => {
                document.getElementById('swal_session_name').focus();
                // Ensure dates are set correctly
                if (date) {
                    const dateInput = document.getElementById('swal_date');
                    if (dateInput) {
                        dateInput.value = date;
                    }
                }
                if (endDate) {
                    const endDateInput = document.getElementById('swal_end_date');
                    if (endDateInput) {
                        endDateInput.value = endDate;
                    }
                }
            }, 100);
        }
    }).then((result) => {
        if (result.isConfirmed && result.value) {
            saveSession(result.value);
        }
    });
}

function saveSession(formData) {
    // Show loading
    Swal.fire({
        title: 'Processing...',
        text: 'Please wait',
        allowOutsideClick: false,
        allowEscapeKey: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    // Prepare FormData
    const data = new FormData();
    data.append('_csrf', '<?= Yii::$app->request->getCsrfToken() ?>');
    data.append('session_id', formData.session_id);
    data.append('session_name', formData.session_name);
    data.append('icon', formData.icon);
    data.append('date', formData.date);
    if (formData.end_date) {
        data.append('end_date', formData.end_date);
    }
    if (formData.active) {
        data.append('active', '1');
    }
    if (formData.view) {
        data.append('view', '1');
    }
    if (formData.edit) {
        data.append('edit', '1');
    }
    if (formData.update) {
        data.append('update', '1');
    }
    if (formData.delete) {
        data.append('delete', '1');
    }

    // Send AJAX request
    fetch('index.php?r=config/session', {
            method: 'POST',
            body: data
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: data.message,
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    window.location.reload();
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: data.message || 'An error occurred. Please try again.'
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'An error occurred. Please try again.'
            });
        });
}
</script>