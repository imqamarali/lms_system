<?php

use yii\helpers\Html;

$classes = Yii::$app->db->createCommand("SELECT * FROM classes ORDER BY id ASC")->queryAll();
?>

<div class="no-padding">
    <div class="page-content">
        <div class="widget-box">
            <div class="widget-header">
                <h4 class="widget-title">
                    <i class="ace-icon fa fa-graduation-cap"></i>
                    Classes Management
                </h4>
                <?php if (isset($menus[0]) && $menus[0]['can_add'] == 1): ?>
                    <div id="addBtn" class="widget-toolbar" style="cursor: pointer" onclick="addNewClass()">
                        <i class="ace-icon fa fa-plus"></i> Add New Class
                    </div>
                <?php endif; ?>
            </div>

            <div class="widget-body">
                <div class="widget-main no-padding">
                    <!-- Mobile Card View -->
                    <div class="visible-xs visible-sm mobile-cards-view" id="mobileCardsView"></div>

                    <!-- Desktop Table View -->
                    <div class="hidden-xs hidden-sm">
                        <table class="table table-striped table-bordered table-hover" id="classesTable">
                            <thead>
                                <tr>
                                    <th class="center" style="width: 60px;">Sr No</th>
                                    <th style="width: 25%;">Class Name</th>
                                    <th style="width: 15%;">Total Seats</th>
                                    <th style="width: 25%;">Assets</th>
                                    <th>Description</th>
                                    <?php if (isset($menus[0]) && ($menus[0]['can_edit'] == 1 || $menus[0]['can_delete'] == 1)): ?>
                                        <th class="center" style="width: 100px;">
                                            <i class="ace-icon fa fa-cog"></i> Actions
                                        </th>
                                    <?php endif; ?>
                                </tr>
                            </thead>
                            <tbody id="classesTableBody">
                                <?php if (empty($classes)): ?>
                                    <tr id="emptyRow">
                                        <td colspan="6" class="center" style="padding: 30px;">
                                            <i class="ace-icon fa fa-info-circle fa-3x" style="color: #999;"></i>
                                            <p style="margin-top: 10px; color: #999;">No classes found. Click "Add New
                                                Class" to
                                                create one.</p>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php $index = 1;
                                    foreach ($classes as $class): ?>
                                        <tr id="class-row-<?= $class['id'] ?>" data-id="<?= $class['id'] ?>">
                                            <td class="center"><?= $index++ ?></td>
                                            <td class="editable-cell">
                                                <span class="display-mode"><?= Html::encode($class['class_name']) ?></span>
                                                <input type="text" class="form-control edit-mode" style="display: none;"
                                                    value="<?= Html::encode($class['class_name']) ?>" data-field="class_name">
                                            </td>
                                            <td class="editable-cell">
                                                <span
                                                    class="display-mode"><?= Html::encode($class['total_seats'] ?? 'N/A') ?></span>
                                                <input type="number" class="form-control edit-mode" style="display: none;"
                                                    value="<?= Html::encode($class['total_seats']) ?>" data-field="total_seats"
                                                    min="1">
                                            </td>
                                            <td class="editable-cell">
                                                <span class="display-mode"><?= Html::encode($class['assets'] ?? 'N/A') ?></span>
                                                <input type="text" class="form-control edit-mode" style="display: none;"
                                                    value="<?= Html::encode($class['assets']) ?>" data-field="assets">
                                            </td>
                                            <td class="editable-cell">
                                                <span
                                                    class="display-mode"><?= Html::encode($class['description'] ?? 'No description') ?></span>
                                                <textarea class="form-control edit-mode" style="display: none;"
                                                    data-field="description"
                                                    rows="2"><?= Html::encode($class['description']) ?></textarea>
                                            </td>
                                            <?php if (isset($menus[0]) && ($menus[0]['can_edit'] == 1 || $menus[0]['can_delete'] == 1)): ?>
                                                <td class="center">
                                                    <div class="action-buttons">
                                                        <?php if ($menus[0]['can_edit'] == 1): ?>
                                                            <a href="javascript:void(0)" class="blue edit-btn"
                                                                onclick="editClass(<?= $class['id'] ?>)" title="Edit Class">
                                                                <i class="ace-icon fa fa-pencil bigger-130"></i>
                                                            </a>
                                                            <a href="javascript:void(0)" class="green save-btn"
                                                                onclick="updateClass(<?= $class['id'] ?>)" style="display: none;"
                                                                title="Save Changes">
                                                                <i class="ace-icon fa fa-check bigger-130"></i>
                                                            </a>
                                                            <a href="javascript:void(0)" class="orange cancel-btn"
                                                                onclick="cancelClassEdit(<?= $class['id'] ?>)" style="display: none;"
                                                                title="Cancel">
                                                                <i class="ace-icon fa fa-times bigger-130"></i>
                                                            </a>
                                                        <?php endif; ?>

                                                        <?php if ($menus[0]['can_delete'] == 1): ?>
                                                            <a href="javascript:void(0)" class="red delete-btn"
                                                                onclick="deleteClass(<?= $class['id'] ?>, '<?= Html::encode($class['class_name']) ?>')"
                                                                title="Delete Class">
                                                                <i class="ace-icon fa fa-trash-o bigger-130"></i>
                                                            </a>
                                                        <?php endif; ?>
                                                    </div>
                                                </td>
                                            <?php endif; ?>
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

<style>
    .widget-toolbar {
        padding: 8px 12px;
        border-radius: 4px;
        transition: all 0.3s;
    }

    .widget-toolbar:hover {
        background-color: #f0f0f0;
    }

    .action-buttons a {
        margin: 0 5px;
    }

    .editable-cell .edit-mode {
        width: 100%;
    }

    .new-row {
        background-color: #e8f5e9 !important;
        animation: highlight 0.5s ease;
    }

    @keyframes highlight {
        from {
            background-color: #c8e6c9;
        }

        to {
            background-color: #e8f5e9;
        }
    }

    .editing-row {
        background-color: #fff3cd !important;
    }

    /* Mobile Responsive Styles */
    @media (max-width: 767px) {
        .widget-toolbar {
            width: 100%;
            margin-top: 10px;
            text-align: center;
        }

        .widget-header h4 {
            font-size: 14px;
        }

        .mobile-cards-view {
            padding: 10px;
        }

        .mobile-card {
            background: #fff;
            border: 1px solid #E3E9ED;
            border-radius: 4px;
            padding: 15px;
            margin-bottom: 15px;
        }

        .mobile-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #E3E9ED;
        }

        .mobile-card-title {
            font-size: 16px;
            font-weight: 600;
            color: #87B87F;
        }

        .mobile-card-body {
            font-size: 13px;
        }

        .mobile-card-item {
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #f0f0f0;
        }

        .mobile-card-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .mobile-card-label {
            font-weight: 600;
            color: #666;
            margin-bottom: 5px;
        }

        .mobile-card-value {
            color: #333;
        }

        .mobile-card-actions {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #E3E9ED;
            display: flex;
            gap: 10px;
            justify-content: center;
        }

        .mobile-card-actions a {
            padding: 8px 15px;
            border-radius: 4px;
        }

        /* Hide table on mobile */
        .hidden-xs.hidden-sm {
            display: none !important;
        }

        /* Make table scrollable as fallback */
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
    }

    @media (max-width: 480px) {
        .mobile-card {
            padding: 12px;
        }

        .mobile-card-title {
            font-size: 14px;
        }

        .mobile-card-body {
            font-size: 12px;
        }

        .mobile-card-actions {
            flex-direction: column;
        }

        .mobile-card-actions a {
            width: 100%;
            text-align: center;
        }
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    let isAddingClass = false;

    // Function to render mobile cards from table data
    function renderMobileCards() {
        if (window.innerWidth > 767) {
            return; // Only render on mobile
        }

        const tbody = document.getElementById('classesTableBody');
        const mobileView = document.getElementById('mobileCardsView');

        if (!tbody || !mobileView) return;

        const rows = tbody.querySelectorAll('tr');
        mobileView.innerHTML = '';

        rows.forEach((row, index) => {
            if (row.id === 'new-row' || row.id === 'emptyRow') {
                // Handle new row or empty row
                if (row.id === 'emptyRow') {
                    mobileView.innerHTML = `
                        <div class="mobile-card" style="text-align: center; padding: 30px;">
                            <i class="ace-icon fa fa-info-circle fa-3x" style="color: #999;"></i>
                            <p style="margin-top: 10px; color: #999;">No classes found. Click "Add New Class" to create one.</p>
                        </div>
                    `;
                } else if (row.id === 'new-row') {
                    // Render new row as card
                    const card = document.createElement('div');
                    card.className = 'mobile-card new-row';
                    card.innerHTML = `
                        <div class="mobile-card-header">
                            <div class="mobile-card-title">
                                <i class="ace-icon fa fa-asterisk green"></i> New Class
                            </div>
                        </div>
                        <div class="mobile-card-body">
                            <div class="mobile-card-item">
                                <div class="mobile-card-label">Class Name</div>
                                <input type="text" class="form-control" id="new-class_name" placeholder="Enter class name" required>
                            </div>
                            <div class="mobile-card-item">
                                <div class="mobile-card-label">Total Seats</div>
                                <input type="number" class="form-control" id="new-total_seats" placeholder="Seats" min="1">
                            </div>
                            <div class="mobile-card-item">
                                <div class="mobile-card-label">Assets</div>
                                <input type="text" class="form-control" id="new-assets" placeholder="Assets">
                            </div>
                            <div class="mobile-card-item">
                                <div class="mobile-card-label">Description</div>
                                <textarea class="form-control" id="new-description" placeholder="Description" rows="2"></textarea>
                            </div>
                            <div class="mobile-card-actions">
                                <a href="javascript:void(0)" class="btn btn-success btn-sm" onclick="saveNewClass()" style="flex: 1;">
                                    <i class="ace-icon fa fa-check"></i> Save
                                </a>
                                <a href="javascript:void(0)" class="btn btn-danger btn-sm" onclick="cancelNewClass()" style="flex: 1;">
                                    <i class="ace-icon fa fa-times"></i> Cancel
                                </a>
                            </div>
                        </div>
                    `;
                    mobileView.appendChild(card);
                }
                return;
            }

            const cells = row.querySelectorAll('td');
            if (cells.length === 0) return;

            const classId = row.dataset.id || '';
            const className = cells[1]?.querySelector('.display-mode')?.textContent || cells[1]?.querySelector(
                'input')?.value || '';
            const totalSeats = cells[2]?.querySelector('.display-mode')?.textContent || cells[2]?.querySelector(
                'input')?.value || 'N/A';
            const assets = cells[3]?.querySelector('.display-mode')?.textContent || cells[3]?.querySelector('input')
                ?.value || 'N/A';
            const description = cells[4]?.querySelector('.display-mode')?.textContent || cells[4]?.querySelector(
                'textarea')?.value || 'No description';
            const canEdit = row.querySelector('.edit-btn') !== null;
            const canDelete = row.querySelector('.delete-btn') !== null;
            const isEditing = row.classList.contains('editing-row');

            const card = document.createElement('div');
            card.className = 'mobile-card' + (isEditing ? ' editing-row' : '');
            card.id = 'mobile-card-' + classId;

            let actionsHtml = '';
            if (canEdit || canDelete) {
                if (isEditing) {
                    actionsHtml = `
                        <div class="mobile-card-actions">
                            ${canEdit ? `<a href="javascript:void(0)" class="btn btn-success btn-sm" onclick="updateClass(${classId})" style="flex: 1;">
                                <i class="ace-icon fa fa-check"></i> Save
                            </a>
                            <a href="javascript:void(0)" class="btn btn-warning btn-sm" onclick="cancelClassEdit(${classId})" style="flex: 1;">
                                <i class="ace-icon fa fa-times"></i> Cancel
                            </a>` : ''}
                        </div>
                    `;
                } else {
                    actionsHtml = `
                        <div class="mobile-card-actions">
                            ${canEdit ? `<a href="javascript:void(0)" class="btn btn-info btn-sm" onclick="editClass(${classId})" style="flex: 1;">
                                <i class="ace-icon fa fa-pencil"></i> Edit
                            </a>` : ''}
                            ${canDelete ? `<a href="javascript:void(0)" class="btn btn-danger btn-sm" onclick="deleteClass(${classId}, '${className.replace(/'/g, "\\'")}')" style="flex: 1;">
                                <i class="ace-icon fa fa-trash-o"></i> Delete
                            </a>` : ''}
                        </div>
                    `;
                }
            }

            card.innerHTML = `
                <div class="mobile-card-header">
                    <div class="mobile-card-title">${cells[0]?.textContent || index + 1}. ${className}</div>
                </div>
                <div class="mobile-card-body">
                    <div class="mobile-card-item">
                        <div class="mobile-card-label">Total Seats</div>
                        <div class="mobile-card-value">${totalSeats}</div>
                    </div>
                    <div class="mobile-card-item">
                        <div class="mobile-card-label">Assets</div>
                        <div class="mobile-card-value">${assets}</div>
                    </div>
                    <div class="mobile-card-item">
                        <div class="mobile-card-label">Description</div>
                        <div class="mobile-card-value">${description}</div>
                    </div>
                    ${actionsHtml}
                </div>
            `;

            mobileView.appendChild(card);
        });
    }

    // Render mobile cards on load and resize
    document.addEventListener('DOMContentLoaded', function() {
        renderMobileCards();
        window.addEventListener('resize', renderMobileCards);
    });

    function addNewClass() {
        if (isAddingClass) {
            Swal.fire({
                icon: 'warning',
                title: 'Already Adding',
                text: 'Please save or cancel the current row first',
                timer: 2000
            });
            return;
        }

        isAddingClass = true;

        // Remove empty row if exists
        const emptyRow = document.getElementById('emptyRow');
        if (emptyRow) {
            emptyRow.remove();
        }

        const tbody = document.getElementById('classesTableBody');
        const newRow = document.createElement('tr');
        newRow.id = 'new-row';
        newRow.className = 'new-row';

        newRow.innerHTML = `
        <td class="center"><i class="ace-icon fa fa-asterisk green"></i></td>
        <td>
            <input type="text" class="form-control" id="new-class_name" placeholder="Enter class name" required>
        </td>
        <td>
            <input type="number" class="form-control" id="new-total_seats" placeholder="Seats" min="1">
        </td>
        <td>
            <input type="text" class="form-control" id="new-assets" placeholder="Assets">
        </td>
        <td>
            <textarea class="form-control" id="new-description" placeholder="Description" rows="2"></textarea>
        </td>
        <td class="center">
                            <a href="javascript:void(0)" class="green" onclick="saveNewClass()" title="Save">
                                <i class="ace-icon fa fa-check bigger-130"></i>
                            </a>
                            <a href="javascript:void(0)" class="red" onclick="cancelNewClass()" title="Cancel">
                                <i class="ace-icon fa fa-times bigger-130"></i>
                            </a>
        </td>
    `;

        // Insert at the beginning
        tbody.insertBefore(newRow, tbody.firstChild);

        // Re-render mobile cards
        renderMobileCards();

        // Focus on first input
        setTimeout(() => {
            const input = document.getElementById('new-class_name');
            if (input) input.focus();
        }, 100);
    }

    function saveNewClass() {
        const className = document.getElementById('new-class_name').value.trim();

        if (!className) {
            Swal.fire({
                icon: 'error',
                title: 'Validation Error',
                text: 'Class name is required',
                timer: 2000
            });
            return;
        }

        const formData = new FormData();
        formData.append('_csrf', '<?= Yii::$app->request->getCsrfToken() ?>');
        formData.append('class_name', className);
        formData.append('total_seats', document.getElementById('new-total_seats').value);
        formData.append('assets', document.getElementById('new-assets').value);
        formData.append('description', document.getElementById('new-description').value);

        fetch('index.php?r=config/classes', {
                method: 'POST',
                body: formData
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
                        text: data.message
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'An error occurred. Please try again.'
                });
                console.error('Error:', error);
            });
    }

    function cancelNewClass() {
        const newRow = document.getElementById('new-row');
        if (newRow) {
            newRow.remove();
        }
        isAddingClass = false;

        // Re-render mobile cards
        renderMobileCards();

        // Re-add empty row if no classes
        const tbody = document.getElementById('classesTableBody');
        if (tbody.children.length === 0) {
            const emptyRow = document.createElement('tr');
            emptyRow.id = 'emptyRow';
            emptyRow.innerHTML = `
            <td colspan="6" class="center" style="padding: 30px;">
                <i class="ace-icon fa fa-info-circle fa-3x" style="color: #999;"></i>
                <p style="margin-top: 10px; color: #999;">No classes found. Click "Add New Class" to create one.</p>
            </td>
        `;
            tbody.appendChild(emptyRow);
        }
    }

    function editClass(classId) {
        const row = document.getElementById('class-row-' + classId);
        if (!row) return;

        row.classList.add('editing-row');

        // Hide display mode, show edit mode
        row.querySelectorAll('.display-mode').forEach(el => el.style.display = 'none');
        row.querySelectorAll('.edit-mode').forEach(el => el.style.display = 'block');

        // Toggle buttons
        row.querySelector('.edit-btn').style.display = 'none';
        row.querySelector('.save-btn').style.display = 'inline';
        row.querySelector('.cancel-btn').style.display = 'inline';
        row.querySelector('.delete-btn').style.display = 'none';
    }

    function updateClass(classId) {
        const row = document.getElementById('class-row-' + classId);
        if (!row) return;

        const formData = new FormData();
        formData.append('_csrf', '<?= Yii::$app->request->getCsrfToken() ?>');
        formData.append('class_id', classId);

        // Get all edit mode inputs
        row.querySelectorAll('.edit-mode').forEach(input => {
            formData.append(input.dataset.field, input.value);
        });

        // Show loading
        const saveBtn = row.querySelector('.save-btn');
        const originalHtml = saveBtn.innerHTML;
        saveBtn.innerHTML = '<i class="ace-icon fa fa-spinner fa-spin"></i>';

        fetch('index.php?r=config/classes', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                saveBtn.innerHTML = originalHtml;

                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Updated!',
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
                        text: data.message
                    });
                }
            })
            .catch(error => {
                saveBtn.innerHTML = originalHtml;
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'An error occurred. Please try again.'
                });
                console.error('Error:', error);
            });
    }

    function cancelClassEdit(classId) {
        const row = document.getElementById('class-row-' + classId);
        if (!row) return;

        row.classList.remove('editing-row');

        // Show display mode, hide edit mode
        row.querySelectorAll('.display-mode').forEach(el => el.style.display = '');
        row.querySelectorAll('.edit-mode').forEach(el => el.style.display = 'none');

        // Toggle buttons
        const editBtn = row.querySelector('.edit-btn');
        const saveBtn = row.querySelector('.save-btn');
        const cancelBtn = row.querySelector('.cancel-btn');
        const deleteBtn = row.querySelector('.delete-btn');

        if (editBtn) editBtn.style.display = 'inline';
        if (saveBtn) saveBtn.style.display = 'none';
        if (cancelBtn) cancelBtn.style.display = 'none';
        if (deleteBtn) deleteBtn.style.display = 'inline';

        // Re-render mobile cards
        renderMobileCards();
    }

    function deleteClass(id, name) {
        Swal.fire({
            title: 'Are you sure?',
            html: `Do you want to delete class <strong>"${name}"</strong>?<br><small class="text-danger">This action cannot be undone!</small>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                const formData = new FormData();
                formData.append('_csrf', '<?= Yii::$app->request->getCsrfToken() ?>');
                formData.append('id', id);

                fetch('index.php?r=config/deleteclass', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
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
                                text: data.message
                            });
                        }
                    })
                    .catch(error => {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'An error occurred while deleting.'
                        });
                        console.error('Error:', error);
                    });
            }
        });
    }
</script>