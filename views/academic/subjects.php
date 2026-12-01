<?php

use yii\helpers\Html;
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
/* Subjects Management Styles */
.subject-card {
    background: #fff;
    border: 1px solid #E3E9ED;
    border-radius: 4px;
    padding: 15px;
    margin-bottom: 15px;
    transition: all 0.2s;
}

.subject-card:hover {
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    border-color: #478FCA;
}

.subject-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
}

.subject-name {
    font-size: 16px;
    font-weight: 600;
    color: #478FCA;
}

.subject-code {
    font-size: 12px;
    color: #999;
    background: #F3F6F9;
    padding: 3px 8px;
    border-radius: 3px;
}

.subject-stats {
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
    color: #478FCA;
}
</style>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li><i class="ace-icon fa fa-home home-icon"></i> <a href="index.php">Home</a></li>
                <li><a href="index.php?r=academic/dashboard">Academic</a></li>
                <li class="active">Subjects Management</li>
            </ul>
            <div class="nav-search" style="float: right;">
                <a href="index.php?r=academic/classes" class="btn btn-xs btn-success" title="Manage Classes">
                    <i class="fa fa-building"></i> Classes
                </a>
                <a href="index.php?r=academic/timetable" class="btn btn-xs btn-info" title="Manage Timetable">
                    <i class="fa fa-calendar"></i> Timetable
                </a>
            </div>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-xs-12">
                    <!-- Filter Panel -->
                    <div class="filter-panel"
                        style="background: #F9FAFB; padding: 12px 15px; border-radius: 4px; margin-bottom: 15px; border: 1px solid #E3E9ED;">
                        <div class="row">
                            <div class="col-md-4">
                                <label style="font-size: 12px; font-weight: 600; color: #555;"><i
                                        class="fa fa-filter"></i> Filter Subjects</label>
                                <input type="text" id="subject_filter" class="form-control input-sm"
                                    placeholder="Search by subject name or code..." onkeyup="filterSubjects()">
                            </div>
                            <div class="col-md-3">
                                <label style="font-size: 12px; font-weight: 600; color: #555;"><i
                                        class="fa fa-sort-amount-desc"></i> Sort By</label>
                                <select id="subject_sort" class="form-control input-sm" onchange="sortSubjects()">
                                    <option value="name_asc">Name (A-Z)</option>
                                    <option value="name_desc">Name (Z-A)</option>
                                    <option value="code_asc">Code (A-Z)</option>
                                </select>
                            </div>
                            <div class="col-md-5 text-right">
                                <label style="visibility: hidden;">Actions</label>
                                <div>
                                    <a href="index.php?r=academic/classes" class="btn btn-success btn-sm">
                                        <i class="ace-icon fa fa-building"></i> Manage Classes
                                    </a>
                                    <?php if ($can['can_add'] == '1'): ?>
                                    <button type="button" class="btn btn-primary btn-sm"
                                        onclick="showAddSubjectModal()">
                                        <i class="ace-icon fa fa-plus"></i> Add Subject
                                    </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="widget-box">
                        <div class="widget-header widget-header-flat">
                            <h4 class="widget-title">
                                <i class="ace-icon fa fa-book"></i>
                                Subjects Management
                            </h4>
                            <div class="widget-toolbar">
                                <span class="badge badge-primary" id="subject_count" style="font-size: 11px;">
                                    <?= count($subjects) ?> Subjects
                                </span>
                            </div>
                        </div>

                        <div class="widget-body">
                            <div class="widget-main padding-12">
                                <?php if (empty($subjects)): ?>
                                <div class="alert alert-info text-center">
                                    <i class="ace-icon fa fa-info-circle fa-3x" style="color: #6FB3E0;"></i>
                                    <h4 style="margin-top: 15px;">No Subjects Found</h4>
                                    <p>Start by adding your first subject using the button above</p>
                                </div>
                                <?php else: ?>
                                <div class="row" id="subjects_container">
                                    <?php foreach ($subjects as $subject): ?>
                                    <div class="col-md-4 col-sm-6 subject-item"
                                        data-subject-name="<?= strtolower(htmlspecialchars($subject['subject_name'])) ?>"
                                        data-subject-code="<?= strtolower(htmlspecialchars($subject['subject_code'] ?? '')) ?>">
                                        <div class="subject-card">
                                            <div class="subject-header">
                                                <div>
                                                    <div class="subject-name">
                                                        <?= htmlspecialchars($subject['subject_name']) ?>
                                                    </div>
                                                    <?php if (!empty($subject['subject_code'])): ?>
                                                    <span class="subject-code">
                                                        <?= htmlspecialchars($subject['subject_code']) ?>
                                                    </span>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="btn-group">
                                                    <?php if ($can['can_edit'] == '1'): ?>
                                                    <button type="button" class="btn btn-xs btn-warning"
                                                        onclick='assignTeachers(<?= $subject['id'] ?>, <?= json_encode($subject) ?>)'
                                                        title="Assign Teachers">
                                                        <i class="ace-icon fa fa-user-plus"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-xs btn-info"
                                                        onclick='editSubject(<?= json_encode($subject) ?>)'
                                                        title="Edit">
                                                        <i class="ace-icon fa fa-pencil"></i>
                                                    </button>
                                                    <?php endif; ?>
                                                    <?php if ($can['can_delete'] == '1'): ?>
                                                    <?php if (($subject['timetable_count'] ?? 0) > 0): ?>
                                                    <!-- Subject is used in timetable - show disabled button with tooltip -->
                                                    <button type="button" class="btn btn-xs btn-default" disabled
                                                        title="Cannot delete: This subject is used in <?= $subject['timetable_count'] ?> timetable entry(ies)"
                                                        style="cursor: not-allowed; opacity: 0.5;">
                                                        <i class="ace-icon fa fa-lock"></i>
                                                    </button>
                                                    <?php else: ?>
                                                    <!-- Subject is not used - show delete button -->
                                                    <button type="button" class="btn btn-xs btn-danger"
                                                        onclick="deleteSubject(<?= $subject['id'] ?>)" title="Delete">
                                                        <i class="ace-icon fa fa-trash-o"></i>
                                                    </button>
                                                    <?php endif; ?>
                                                    <?php endif; ?>
                                                </div>
                                            </div>

                                            <?php if (!empty($subject['description'])): ?>
                                            <p style="font-size: 12px; color: #666; margin: 8px 0;">
                                                <?= htmlspecialchars($subject['description']) ?>
                                            </p>
                                            <?php endif; ?>

                                            <!-- Assigned Teachers Display -->
                                            <?php if (!empty($subject['assigned_teachers'])): ?>
                                            <div class="assigned-teachers"
                                                style="margin-top: 8px; padding-top: 8px; border-top: 1px solid #E3E9ED;">
                                                <div style="font-size: 10px; color: #999; margin-bottom: 5px;">
                                                    <i class="fa fa-user"></i> Assigned Teachers:
                                                </div>
                                                <div style="display: flex; flex-wrap: wrap; gap: 5px;">
                                                    <?php
                                                                $teachers = is_array($subject['assigned_teachers']) ? $subject['assigned_teachers'] : json_decode($subject['assigned_teachers'], true);
                                                                if (is_array($teachers)):
                                                                    foreach ($teachers as $teacher):
                                                                ?>
                                                    <span class="teacher-badge"
                                                        style="background: #E8F4FD; color: #478FCA; padding: 3px 8px; border-radius: 3px; font-size: 10px; border: 1px solid #C8E6F5;">
                                                        <i class="fa fa-user"></i>
                                                        <?= htmlspecialchars($teacher['teacher_name'] ?? $teacher) ?>
                                                    </span>
                                                    <?php
                                                                    endforeach;
                                                                endif;
                                                                ?>
                                                </div>
                                            </div>
                                            <?php endif; ?>

                                            <div class="subject-stats">
                                                <div class="stat-item">
                                                    <i class="fa fa-calendar"></i>
                                                    <span><?= $subject['timetable_count'] ?? 0 ?> Timetable
                                                        Entries</span>
                                                </div>
                                                <div class="stat-item">
                                                    <i class="fa fa-user"></i>
                                                    <span><?= $subject['teacher_count'] ?? 0 ?> Teachers</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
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

<script>
// Filter subjects by search text
function filterSubjects() {
    const searchText = $('#subject_filter').val().toLowerCase();
    let visibleCount = 0;

    $('.subject-item').each(function() {
        const subjectName = $(this).data('subject-name');
        const subjectCode = $(this).data('subject-code');

        if (subjectName.includes(searchText) || subjectCode.includes(searchText)) {
            $(this).show();
            visibleCount++;
        } else {
            $(this).hide();
        }
    });

    updateSubjectCount(visibleCount);
}

// Sort subjects
function sortSubjects() {
    const sortBy = $('#subject_sort').val();
    const container = $('#subjects_container');
    const items = $('.subject-item').get();

    items.sort(function(a, b) {
        const aName = $(a).data('subject-name');
        const bName = $(b).data('subject-name');
        const aCode = $(a).data('subject-code');
        const bCode = $(b).data('subject-code');

        switch (sortBy) {
            case 'name_asc':
                return aName > bName ? 1 : -1;
            case 'name_desc':
                return aName < bName ? 1 : -1;
            case 'code_asc':
                return aCode > bCode ? 1 : -1;
            default:
                return 0;
        }
    });

    $.each(items, function(idx, item) {
        container.append(item);
    });
}

// Update subject count badge
function updateSubjectCount(count) {
    $('#subject_count').text(count + ' Subject' + (count !== 1 ? 's' : ''));
}

// Show add subject modal
function showAddSubjectModal() {
    Swal.fire({
        title: '<i class="fa fa-book"></i> Add Subject',
        html: `
            <div style="text-align: left;">
                <div class="form-group">
                    <label>Subject Name <span class="text-danger">*</span></label>
                    <input type="text" id="subject_name" class="form-control" placeholder="e.g., Mathematics" required>
                </div>
                
                <div class="form-group">
                    <label>Subject Code</label>
                    <input type="text" id="subject_code" class="form-control" placeholder="e.g., MATH101">
                </div>
                
                <div class="form-group">
                    <label>Description</label>
                    <textarea id="subject_description" class="form-control" rows="3" placeholder="Brief description of the subject"></textarea>
                </div>
            </div>
        `,
        width: '500px',
        showCancelButton: true,
        confirmButtonText: '<i class="fa fa-save"></i> Save',
        cancelButtonText: '<i class="fa fa-times"></i> Cancel',
        confirmButtonColor: '#478FCA',
        preConfirm: () => {
            const name = $('#subject_name').val().trim();

            if (!name) {
                Swal.showValidationMessage('Subject name is required');
                return false;
            }

            return {
                subject_name: name,
                subject_code: $('#subject_code').val().trim(),
                description: $('#subject_description').val().trim()
            };
        }
    }).then((result) => {
        if (result.isConfirmed && result.value) {
            saveSubject(result.value);
        }
    });
}

// Edit subject
function editSubject(subject) {
    Swal.fire({
        title: '<i class="fa fa-edit"></i> Edit Subject',
        html: `
            <div style="text-align: left;">
                <div class="form-group">
                    <label>Subject Name <span class="text-danger">*</span></label>
                    <input type="text" id="subject_name" class="form-control" value="${subject.subject_name || ''}" required>
                </div>
                
                <div class="form-group">
                    <label>Subject Code</label>
                    <input type="text" id="subject_code" class="form-control" value="${subject.subject_code || ''}">
                </div>
                
                <div class="form-group">
                    <label>Description</label>
                    <textarea id="subject_description" class="form-control" rows="3">${subject.description || ''}</textarea>
                </div>
            </div>
        `,
        width: '500px',
        showCancelButton: true,
        confirmButtonText: '<i class="fa fa-save"></i> Update',
        cancelButtonText: '<i class="fa fa-times"></i> Cancel',
        confirmButtonColor: '#478FCA',
        preConfirm: () => {
            const name = $('#subject_name').val().trim();

            if (!name) {
                Swal.showValidationMessage('Subject name is required');
                return false;
            }

            return {
                subject_id: subject.id,
                subject_name: name,
                subject_code: $('#subject_code').val().trim(),
                description: $('#subject_description').val().trim()
            };
        }
    }).then((result) => {
        if (result.isConfirmed && result.value) {
            saveSubject(result.value);
        }
    });
}

// Save subject
function saveSubject(data) {
    $.ajax({
        url: 'index.php?r=academic/subjects',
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
            Swal.fire('Error', 'Failed to save subject', 'error');
        }
    });
}

// Delete subject
function deleteSubject(subjectId) {
    Swal.fire({
        title: 'Delete Subject?',
        text: 'This action cannot be undone',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d15b47',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: 'index.php?r=academic/subjects',
                type: 'POST',
                data: {
                    delete_subject: 1,
                    subject_id: subjectId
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
                }
            });
        }
    });
}

// Assign Teachers to Subject
function assignTeachers(subjectId, subject) {
    // First, load available teachers
    $.ajax({
        url: 'index.php?r=academic/subjects',
        type: 'GET',
        data: {
            action: 'get_teachers',
            json: 1
        },
        dataType: 'json',
        success: function(teachersResponse) {
            if (!teachersResponse.success || !teachersResponse.data) {
                Swal.fire('Error', 'Failed to load teachers', 'error');
                return;
            }

            // Load currently assigned teachers for this subject
            $.ajax({
                url: 'index.php?r=academic/subjects',
                type: 'GET',
                data: {
                    action: 'get_subject_teachers',
                    subject_id: subjectId,
                    json: 1
                },
                dataType: 'json',
                success: function(assignedResponse) {
                    const assignedTeacherIds = assignedResponse.success && assignedResponse
                        .data ?
                        assignedResponse.data.map(t => t.id || t.teacher_id) : [];

                    // Build grid-based HTML
                    let teachersHtml = `
                        <style>
                            .teacher-grid {
                                display: grid;
                                grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
                                gap: 12px;
                                max-height: 400px;
                                overflow-y: auto;
                                padding: 10px;
                                margin-top: 15px;
                            }
                            
                            .teacher-card {
                                border: 2px solid #E3E9ED;
                                border-radius: 6px;
                                padding: 12px;
                                cursor: pointer;
                                transition: all 0.3s ease;
                                background: #ffffff;
                                position: relative;
                            }
                            
                            .teacher-card:hover {
                                border-color: #478FCA;
                                box-shadow: 0 2px 8px rgba(71, 143, 202, 0.2);
                                transform: translateY(-2px);
                            }
                            
                            .teacher-card.selected {
                                background: linear-gradient(135deg, #E8F4FD 0%, #D0E9F7 100%);
                                border-color: #478FCA;
                                box-shadow: 0 4px 12px rgba(71, 143, 202, 0.3);
                            }
                            
                            .teacher-card.selected::before {
                                content: '✓';
                                position: absolute;
                                top: 5px;
                                right: 5px;
                                background: #478FCA;
                                color: white;
                                width: 24px;
                                height: 24px;
                                border-radius: 50%;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                font-size: 14px;
                                font-weight: bold;
                            }
                            
                            .teacher-avatar {
                                width: 50px;
                                height: 50px;
                                border-radius: 50%;
                                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                color: white;
                                font-size: 20px;
                                font-weight: 600;
                                margin: 0 auto 10px;
                            }
                            
                            .teacher-name {
                                font-size: 13px;
                                font-weight: 600;
                                color: #2c3e50;
                                text-align: center;
                                margin-bottom: 5px;
                            }
                            
                            .teacher-email {
                                font-size: 10px;
                                color: #7f8c8d;
                                text-align: center;
                                white-space: nowrap;
                                overflow: hidden;
                                text-overflow: ellipsis;
                            }
                            
                            .teachers-count {
                                background: #F3F6F9;
                                padding: 8px 12px;
                                border-radius: 4px;
                                text-align: center;
                                margin-top: 10px;
                                font-size: 12px;
                                color: #478FCA;
                                font-weight: 600;
                            }
                        </style>
                        <div class="teacher-grid">
                    `;

                    teachersResponse.data.forEach(function(teacher) {
                        const isSelected = assignedTeacherIds.includes(teacher.id);
                        const teacherName = teacher.teacher_name || (teacher
                            .first_name + ' ' + teacher.last_name);
                        const initials = teacherName.split(' ').map(n => n[0]).join('')
                            .toUpperCase().substring(0, 2);

                        teachersHtml += `
                            <div class="teacher-card ${isSelected ? 'selected' : ''}" 
                                 data-teacher-id="${teacher.id}" 
                                 onclick="toggleTeacherSelection(this)">
                                <div class="teacher-avatar">${initials}</div>
                                <div class="teacher-name">${teacherName}</div>
                                ${teacher.email ? '<div class="teacher-email" title="' + teacher.email + '">' + teacher.email + '</div>' : ''}
                            </div>
                        `;
                    });

                    teachersHtml += `
                        </div>
                        <div class="teachers-count">
                            <i class="fa fa-users"></i> 
                            <span id="selected-count">${assignedTeacherIds.length}</span> teacher(s) selected
                        </div>
                    `;

                    Swal.fire({
                        title: '<i class="fa fa-user-plus"></i> Assign Teachers',
                        html: `
                                <div style="text-align: left;">
                                    <div style="background: #F8F9FA; padding: 12px; border-radius: 6px; margin-bottom: 10px; border-left: 4px solid #478FCA;">
                                        <strong style="color: #478FCA;"><i class="fa fa-book"></i> Subject:</strong> 
                                        <span style="color: #2c3e50;">${subject.subject_name || 'N/A'}</span>
                                        ${subject.subject_code ? '<span style="color: #999; font-size: 11px; margin-left: 8px;">(' + subject.subject_code + ')</span>' : ''}
                                    </div>
                                    <p style="font-size: 12px; color: #666; margin-bottom: 5px;">
                                        <i class="fa fa-info-circle"></i> Click on teacher cards to select/deselect
                                    </p>
                                    ${teachersHtml}
                                </div>
                            `,
                        width: '800px',
                        showCancelButton: true,
                        confirmButtonText: '<i class="fa fa-save"></i> Save Assignment',
                        cancelButtonText: '<i class="fa fa-times"></i> Cancel',
                        confirmButtonColor: '#478FCA',
                        customClass: {
                            container: 'teacher-assignment-modal'
                        },
                        preConfirm: () => {
                            const selectedTeachers = [];
                            $('.teacher-card.selected').each(function() {
                                selectedTeachers.push($(this).data(
                                    'teacher-id'));
                            });

                            return {
                                subject_id: subjectId,
                                teacher_ids: selectedTeachers
                            };
                        }
                    }).then((result) => {
                        if (result.isConfirmed && result.value) {
                            saveTeacherAssignment(result.value);
                        }
                    });
                },
                error: function() {
                    Swal.fire('Error', 'Failed to load assigned teachers', 'error');
                }
            });
        },
        error: function() {
            Swal.fire('Error', 'Failed to load teachers', 'error');
        }
    });
}

// Toggle teacher selection
function toggleTeacherSelection(card) {
    $(card).toggleClass('selected');
    updateSelectedCount();
}

// Update selected count
function updateSelectedCount() {
    const count = $('.teacher-card.selected').length;
    $('#selected-count').text(count);
}

// Save teacher assignment
function saveTeacherAssignment(data) {
    $.ajax({
        url: 'index.php?r=academic/subjects',
        type: 'POST',
        data: {
            action: 'assign_teachers',
            subject_id: data.subject_id,
            teacher_ids: data.teacher_ids
        },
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
            Swal.fire('Error', 'Failed to save teacher assignment', 'error');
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