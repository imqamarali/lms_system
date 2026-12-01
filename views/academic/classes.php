<?php

use yii\helpers\Html;
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    /* Classes Management Styles - Matching Subjects UI */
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

    .class-code {
        font-size: 12px;
        color: #999;
        background: #F3F6F9;
        padding: 3px 8px;
        border-radius: 3px;
        margin-left: 5px;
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

    .sections-preview {
        margin-top: 8px;
        padding-top: 8px;
        border-top: 1px solid #E3E9ED;
    }

    .section-badge {
        display: inline-block;
        background: #E8F5E9;
        color: #87B87F;
        padding: 3px 8px;
        border-radius: 3px;
        font-size: 10px;
        margin: 2px;
        border: 1px solid #C8E6C9;
    }
</style>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li><i class="ace-icon fa fa-home home-icon"></i> <a href="index.php">Home</a></li>
                <li><a href="index.php?r=academic/dashboard">Academic</a></li>
                <li class="active">Classes Management</li>
            </ul>
            <div class="nav-search" style="float: right;">
                <a href="index.php?r=academic/subjects" class="btn btn-xs btn-primary" title="Manage Subjects">
                    <i class="fa fa-book"></i> Subjects
                </a>
                <a href="index.php?r=academic/sections" class="btn btn-xs btn-purple"
                    style="background: #9b59b6; color: white;" title="Manage Sections">
                    <i class="fa fa-th"></i> Sections
                </a>
                <a href="index.php?r=academic/assign-students" class="btn btn-xs btn-success" title="Assign Students">
                    <i class="fa fa-users"></i> Assign Students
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
                    <div class="filter-panel">
                        <div class="row">
                            <div class="col-md-4">
                                <label><i class="fa fa-filter"></i> Filter Classes</label>
                                <input type="text" id="class_filter" class="form-control input-sm"
                                    placeholder="Search by class name..." onkeyup="filterClasses()">
                            </div>
                            <div class="col-md-3">
                                <label><i class="fa fa-sort-amount-desc"></i> Sort By</label>
                                <select id="sort_filter" class="form-control input-sm" onchange="sortClasses()">
                                    <option value="name_asc">Name (A-Z)</option>
                                    <option value="name_desc">Name (Z-A)</option>
                                    <option value="students_desc">Students (High to Low)</option>
                                    <option value="students_asc">Students (Low to High)</option>
                                    <option value="sections_desc">Sections (Most First)</option>
                                </select>
                            </div>
                            <div class="col-md-5 text-right">
                                <label style="visibility: hidden;">Actions</label>
                                <div>
                                    <a href="index.php?r=academic/sections" class="btn btn-purple btn-sm"
                                        style="background: #9b59b6; color: white;">
                                        <i class="ace-icon fa fa-th"></i> Manage All Sections
                                    </a>
                                    <?php if ($can['can_add'] == '1'): ?>
                                        <button type="button" class="btn btn-success btn-sm" onclick="showAddClassModal()">
                                            <i class="ace-icon fa fa-plus"></i> Add Class
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="widget-box">
                        <div class="widget-header widget-header-flat">
                            <h4 class="widget-title">
                                <i class="ace-icon fa fa-building"></i>
                                Classes Management
                            </h4>
                            <div class="widget-toolbar">
                                <span class="badge badge-success" id="class_count" style="font-size: 11px;">
                                    <?= count($classes) ?> Classes
                                </span>
                            </div>
                        </div>

                        <div class="widget-body">
                            <div class="widget-main padding-12">
                                <?php if (empty($classes)): ?>
                                    <div class="alert alert-info text-center">
                                        <i class="ace-icon fa fa-info-circle fa-3x" style="color: #6FB3E0;"></i>
                                        <h4 style="margin-top: 15px;">No Classes Found</h4>
                                        <p>Start by adding your first class using the button above</p>
                                    </div>
                                <?php else: ?>
                                    <div class="row" id="classes_container">
                                        <?php foreach ($classes as $class): ?>
                                            <?php
                                            // Get assigned sections from the class_sections mapping
                                            $classSections = $class['assigned_sections'] ?? [];
                                            $sectionCount = count($classSections);
                                            ?>
                                            <div class="col-md-4 col-sm-6 class-item"
                                                data-class-name="<?= strtolower(htmlspecialchars($class['class_name'])) ?>"
                                                data-student-count="<?= $class['student_count'] ?? 0 ?>"
                                                data-section-count="<?= $sectionCount ?>">
                                                <div class="class-card">
                                                    <div class="class-header">
                                                        <div style="flex: 1;">
                                                            <div class="class-name">
                                                                <?= htmlspecialchars($class['class_name']) ?>
                                                                <?php if (!empty($class['class_code'])): ?>
                                                                    <span class="class-code">
                                                                        <?= htmlspecialchars($class['class_code']) ?>
                                                                    </span>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                        <div class="btn-group">
                                                            <button type="button" class="btn btn-xs"
                                                                style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none;"
                                                                onclick="viewClassLessonPlans(<?= $class['id'] ?>, '<?= htmlspecialchars($class['class_name'], ENT_QUOTES) ?>')"
                                                                title="View Lesson Plans">
                                                                <i class="ace-icon fa fa-book"></i>
                                                            </button>
                                                            <?php if ($can['can_edit'] == '1'): ?>
                                                                <button type="button" class="btn btn-xs btn-warning"
                                                                    onclick='assignSubjectsToClass(<?= json_encode($class) ?>)'
                                                                    title="Assign Subject Group">
                                                                    <i class="ace-icon fa fa-book"></i>
                                                                </button>
                                                                <button type="button" class="btn btn-xs btn-purple"
                                                                    style="background: #9b59b6; color: white;"
                                                                    onclick='assignSectionsToClass(<?= json_encode($class) ?>)'
                                                                    title="Assign Sections">
                                                                    <i class="ace-icon fa fa-th"></i>
                                                                </button>
                                                                <button type="button" class="btn btn-xs btn-info"
                                                                    onclick='editClass(<?= json_encode($class) ?>)' title="Edit">
                                                                    <i class="ace-icon fa fa-pencil"></i>
                                                                </button>
                                                            <?php endif; ?>
                                                            <?php if ($can['can_delete'] == '1'): ?>
                                                                <button type="button" class="btn btn-xs btn-danger"
                                                                    onclick="deleteClass(<?= $class['id'] ?>)" title="Delete">
                                                                    <i class="ace-icon fa fa-trash-o"></i>
                                                                </button>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>

                                                    <?php if (!empty($class['description'])): ?>
                                                        <p style="font-size: 12px; color: #666; margin: 8px 0;">
                                                            <?= htmlspecialchars($class['description']) ?>
                                                        </p>
                                                    <?php endif; ?>

                                                    <div class="class-stats">
                                                        <div class="stat-item">
                                                            <i class="fa fa-th"></i>
                                                            <span><?= $sectionCount ?>
                                                                Section<?= $sectionCount != 1 ? 's' : '' ?> Assigned</span>
                                                        </div>
                                                        <div class="stat-item">
                                                            <i class="fa fa-users"></i>
                                                            <span><?= $class['student_count'] ?? 0 ?> Students</span>
                                                        </div>
                                                        <?php if (!empty($class['total_seats'])): ?>
                                                            <div class="stat-item">
                                                                <i class="fa fa-inbox"></i>
                                                                <span><?= $class['total_seats'] ?> Capacity</span>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>

                                                    <!-- Sections Preview -->
                                                    <?php if (!empty($classSections)): ?>
                                                        <div class="sections-preview">
                                                            <div style="font-size: 10px; color: #999; margin-bottom: 5px;">
                                                                <i class="fa fa-th"></i> Assigned Sections:
                                                            </div>
                                                            <?php
                                                            $sectionsToShow = array_slice($classSections, 0, 6);

                                                            foreach ($sectionsToShow as $section):
                                                            ?>
                                                                <span class="section-badge"
                                                                    title="<?= $section['student_count'] ?? 0 ?> students">
                                                                    <?= htmlspecialchars($section['section_name']) ?>
                                                                </span>
                                                            <?php endforeach; ?>
                                                            <?php if (count($classSections) > 6): ?>
                                                                <span class="section-badge"
                                                                    style="background: #FFF3E0; color: #FF9800; border-color: #FFE0B2;">
                                                                    +<?= count($classSections) - 6 ?> more
                                                                </span>
                                                            <?php endif; ?>
                                                        </div>
                                                    <?php else: ?>
                                                        <div class="sections-preview">
                                                            <div
                                                                style="font-size: 10px; color: #dc3545; text-align: center; padding: 8px; background: #f8d7da; border-radius: 3px;">
                                                                <i class="fa fa-exclamation-triangle"></i> No sections assigned
                                                            </div>
                                                        </div>
                                                    <?php endif; ?>

                                                    <!-- Subject Groups Preview -->
                                                    <?php
                                                    // Get subject group for this class
                                                    $classSubjectGroup = null;
                                                    $subjectGroupsData = Yii::$app->db->createCommand("
                                                        SELECT sg.*, GROUP_CONCAT(s.subject_name SEPARATOR ', ') as subject_list, COUNT(DISTINCT s.id) as subject_count
                                                        FROM subject_groups sg
                                                        LEFT JOIN subjects s ON FIND_IN_SET(s.id, REPLACE(REPLACE(sg.subject_ids, '[', ''), ']', ''))
                                                        WHERE sg.class_id = :class_id AND sg.school_id = :school_id AND sg.session_id = :session_id
                                                        GROUP BY sg.subject_group_id
                                                        LIMIT 1
                                                    ")->bindValues([
                                                        ':class_id' => $class['id'],
                                                        ':school_id' => Yii::$app->Component->School_id(),
                                                        ':session_id' => Yii::$app->Component->ActiveSession()
                                                    ])->queryOne();

                                                    if ($subjectGroupsData):
                                                    ?>
                                                        <div
                                                            style="margin-top: 8px; padding-top: 8px; border-top: 1px solid #E3E9ED;">
                                                            <div style="font-size: 10px; color: #999; margin-bottom: 5px;">
                                                                <i class="fa fa-book"></i> Subject Group: <strong
                                                                    style="color: #ffa726;"><?= htmlspecialchars($subjectGroupsData['group_name']) ?></strong>
                                                            </div>
                                                            <div style="font-size: 10px; color: #666;">
                                                                <i class="fa fa-check-circle green"></i>
                                                                <?= $subjectGroupsData['subject_count'] ?> subjects assigned
                                                            </div>
                                                        </div>
                                                    <?php else: ?>
                                                        <div
                                                            style="margin-top: 8px; padding-top: 8px; border-top: 1px solid #E3E9ED;">
                                                            <div
                                                                style="font-size: 10px; color: #ffa726; text-align: center; padding: 6px; background: #fff3e0; border-radius: 3px;">
                                                                <i class="fa fa-book"></i> No subject group assigned
                                                            </div>
                                                        </div>
                                                    <?php endif; ?>

                                                    <!-- Quick Action -->
                                                    <div
                                                        style="margin-top: 10px; padding-top: 10px; border-top: 1px solid #E3E9ED;">
                                                        <a href="index.php?r=academic/sections&class_id=<?= $class['id'] ?>"
                                                            class="btn btn-xs btn-white btn-info" style="width: 100%;">
                                                            <i class="fa fa-th"></i> View Sections (<?= $sectionCount ?>)
                                                        </a>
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
    // Global variables
    let allClasses = <?= json_encode($classes) ?>;

    // Filter classes by search text
    function filterClasses() {
        const searchText = $('#class_filter').val().toLowerCase();
        let visibleCount = 0;

        $('.class-item').each(function() {
            const className = $(this).data('class-name');

            if (className.includes(searchText)) {
                $(this).show();
                visibleCount++;
            } else {
                $(this).hide();
            }
        });

        updateClassCount(visibleCount);
    }

    // Sort classes
    function sortClasses() {
        const sortBy = $('#sort_filter').val();
        const container = $('#classes_container');
        const items = $('.class-item').get();

        items.sort(function(a, b) {
            const aName = $(a).data('class-name');
            const bName = $(b).data('class-name');
            const aStudents = parseInt($(a).data('student-count')) || 0;
            const bStudents = parseInt($(b).data('student-count')) || 0;
            const aSections = parseInt($(a).data('section-count')) || 0;
            const bSections = parseInt($(b).data('section-count')) || 0;

            switch (sortBy) {
                case 'name_asc':
                    return aName > bName ? 1 : -1;
                case 'name_desc':
                    return aName < bName ? 1 : -1;
                case 'students_desc':
                    return bStudents - aStudents;
                case 'students_asc':
                    return aStudents - bStudents;
                case 'sections_desc':
                    return bSections - aSections;
                default:
                    return 0;
            }
        });

        $.each(items, function(idx, item) {
            container.append(item);
        });
    }

    // Update class count badge
    function updateClassCount(count) {
        $('#class_count').text(count + ' Class' + (count !== 1 ? 'es' : ''));
    }

    // Show add class modal
    function showAddClassModal() {
        Swal.fire({
            title: '<i class="fa fa-building"></i> Add Class',
            html: `
            <div style="text-align: left;">
                <div class="form-group">
                    <label>Class Name <span class="text-danger">*</span></label>
                    <input type="text" id="class_name" class="form-control" placeholder="e.g., Grade 10, Class 5" required>
                </div>
                
                <div class="form-group">
                    <label>Class Code</label>
                    <input type="text" id="class_code" class="form-control" placeholder="e.g., G10, C5">
                </div>
                
                <div class="form-group">
                    <label>Total Seats/Capacity</label>
                    <input type="number" id="total_seats" class="form-control" placeholder="e.g., 50" min="1">
                </div>
                
                <div class="form-group">
                    <label>Description</label>
                    <textarea id="class_description" class="form-control" rows="3" placeholder="Brief description of the class"></textarea>
                </div>
            </div>
        `,
            width: '500px',
            showCancelButton: true,
            confirmButtonText: '<i class="fa fa-save"></i> Save',
            cancelButtonText: '<i class="fa fa-times"></i> Cancel',
            confirmButtonColor: '#87B87F',
            preConfirm: () => {
                const name = $('#class_name').val().trim();

                if (!name) {
                    Swal.showValidationMessage('Class name is required');
                    return false;
                }

                return {
                    class_name: name,
                    class_code: $('#class_code').val().trim(),
                    total_seats: $('#total_seats').val(),
                    description: $('#class_description').val().trim()
                };
            }
        }).then((result) => {
            if (result.isConfirmed && result.value) {
                saveClass(result.value);
            }
        });
    }

    // Edit class
    function editClass(classData) {
        Swal.fire({
            title: '<i class="fa fa-edit"></i> Edit Class',
            html: `
            <div style="text-align: left;">
                <div class="form-group">
                    <label>Class Name <span class="text-danger">*</span></label>
                    <input type="text" id="class_name" class="form-control" value="${classData.class_name || ''}" required>
                </div>
                
                <div class="form-group">
                    <label>Class Code</label>
                    <input type="text" id="class_code" class="form-control" value="${classData.class_code || ''}">
                </div>
                
                <div class="form-group">
                    <label>Total Seats/Capacity</label>
                    <input type="number" id="total_seats" class="form-control" value="${classData.total_seats || ''}" min="1">
                </div>
                
                <div class="form-group">
                    <label>Description</label>
                    <textarea id="class_description" class="form-control" rows="3">${classData.description || ''}</textarea>
                </div>
            </div>
        `,
            width: '500px',
            showCancelButton: true,
            confirmButtonText: '<i class="fa fa-save"></i> Update',
            cancelButtonText: '<i class="fa fa-times"></i> Cancel',
            confirmButtonColor: '#87B87F',
            preConfirm: () => {
                const name = $('#class_name').val().trim();

                if (!name) {
                    Swal.showValidationMessage('Class name is required');
                    return false;
                }

                return {
                    class_id: classData.id,
                    class_name: name,
                    class_code: $('#class_code').val().trim(),
                    total_seats: $('#total_seats').val(),
                    description: $('#class_description').val().trim()
                };
            }
        }).then((result) => {
            if (result.isConfirmed && result.value) {
                saveClass(result.value);
            }
        });
    }

    // Save class
    function saveClass(data) {
        $.ajax({
            url: 'index.php?r=academic/classes',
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
                Swal.fire('Error', 'Failed to save class', 'error');
            }
        });
    }

    // Assign sections to class
    async function assignSectionsToClass(classData) {
        const allSections = <?= json_encode($sections) ?>;

        // Load currently assigned sections from backend
        let assignedSections = [];
        try {
            const response = await $.ajax({
                url: 'index.php?r=academic/classes&json=1&action=get_class_sections&class_id=' + classData.id,
                type: 'GET',
                dataType: 'json'
            });

            if (response.success && response.data) {
                assignedSections = response.data.map(s => s.id);
            }
        } catch (error) {
            console.error('Error loading assigned sections:', error);
        }

        // Build sections checkboxes HTML
        let sectionsHtml = '';

        if (allSections.length > 0) {
            sectionsHtml += `
            <div style="margin-bottom: 15px;">
                <h5 style="font-size: 13px; color: #9b59b6; margin-bottom: 10px; border-bottom: 2px solid #e1d5e7; padding-bottom: 5px;">
                    <i class="fa fa-th"></i> Select Sections for This Class
                </h5>
                <div style="background: #f8f9fa; padding: 10px; border-radius: 4px; max-height: 300px; overflow-y: auto;">
        `;

            allSections.forEach(section => {
                const isAssigned = assignedSections.includes(section.id);
                sectionsHtml += `
                <div style="padding: 8px; margin: 4px 0; background: white; border-radius: 3px; border-left: 3px solid #87B87F;">
                    <label style="margin: 0; font-size: 12px; font-weight: normal; cursor: pointer; display: flex; align-items: center;">
                        <input type="checkbox" class="section-checkbox" value="${section.id}" ${isAssigned ? 'checked' : ''} style="margin-right: 10px;">
                        <div style="flex: 1;">
                            <strong>${section.section_name}</strong>
                            ${section.description ? `<div style="color: #666; font-size: 10px; margin-top: 2px;">${section.description}</div>` : ''}
                        </div>
                    </label>
                </div>
            `;
            });

            sectionsHtml += `</div></div>`;
        } else {
            sectionsHtml = `
            <div class="alert alert-warning text-center">
                <i class="fa fa-exclamation-triangle fa-2x" style="color: #ffa726;"></i>
                <h5 style="margin-top: 10px;">No Sections Available</h5>
                <p style="font-size: 12px;">Create sections first to assign them to this class</p>
                <a href="index.php?r=academic/sections" class="btn btn-sm" style="background: #9b59b6; color: white; margin-top: 10px;">
                    <i class="fa fa-plus"></i> Create Sections
                </a>
            </div>
        `;
        }

        Swal.fire({
            title: `<i class="fa fa-th"></i> Assign Sections to ${classData.class_name}`,
            html: `
            <div style="text-align: left;">
                <div class="alert alert-info" style="font-size: 12px; margin-bottom: 15px;">
                    <i class="fa fa-info-circle"></i> <strong>How it works:</strong>
                    <ul style="margin: 5px 0 0 20px; padding: 0; font-size: 11px;">
                        <li>Select which sections (A, B, C, D) should be available for this class</li>
                        <li>The same section can be assigned to multiple classes</li>
                        <li>Example: Section A can be in Class 5, Class 6, and Class 10</li>
                    </ul>
                </div>
                ${sectionsHtml}
                ${allSections.length > 0 ? `
                <div style="margin-top: 15px; padding: 10px; background: #d4edda; border-radius: 4px; border-left: 4px solid #28a745;">
                    <p style="margin: 0; font-size: 11px; color: #155724;">
                        <i class="fa fa-check-circle"></i> <strong>Tip:</strong> Check the boxes above to assign sections. You can select multiple sections.
                    </p>
                </div>
                ` : ''}
            </div>
        `,
            width: '650px',
            showCancelButton: true,
            showConfirmButton: allSections.length > 0,
            confirmButtonText: '<i class="fa fa-save"></i> Save Assignments',
            cancelButtonText: '<i class="fa fa-times"></i> Close',
            confirmButtonColor: '#87B87F',
            cancelButtonColor: '#6c757d',
            preConfirm: () => {
                const selectedSections = [];
                $('.section-checkbox:checked').each(function() {
                    selectedSections.push($(this).val());
                });

                return {
                    class_id: classData.id,
                    section_ids: selectedSections,
                    action: 'assign_sections'
                };
            }
        }).then((result) => {
            if (result.isConfirmed && result.value) {
                saveSectionAssignments(result.value);
            }
        });
    }

    // Save section assignments
    function saveSectionAssignments(data) {
        $.ajax({
            url: 'index.php?r=academic/classes',
            type: 'POST',
            data: data,
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Saved!',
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
            error: function() {
                Swal.fire('Error', 'Failed to save section assignments', 'error');
            }
        });
    }

    // Assign subjects to class (create subject group)
    async function assignSubjectsToClass(classData) {
        // Load all subjects
        try {
            const response = await $.ajax({
                url: 'index.php?r=academic/subjects&json=1',
                type: 'GET',
                dataType: 'json'
            });

            if (!response.success || !response.data || response.data.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'No Subjects Found',
                    text: 'Please add subjects first before creating subject groups',
                    confirmButtonText: 'OK'
                });
                return;
            }

            const allSubjects = response.data;

            // Load existing subject group for this class
            let assignedSubjects = [];
            let groupName = '';
            let groupId = null;

            try {
                const groupResponse = await $.ajax({
                    url: 'index.php?r=academic/subjectgroup&json=1',
                    type: 'GET',
                    dataType: 'json'
                });

                if (groupResponse.success && groupResponse.data) {
                    const existingGroup = groupResponse.data.find(g => parseInt(g.class_id) === parseInt(classData.id));
                    if (existingGroup) {
                        assignedSubjects = existingGroup.subject_ids_array || [];
                        groupName = existingGroup.group_name;
                        groupId = existingGroup.subject_group_id;
                    }
                }
            } catch (error) {
                console.log('No existing group found');
            }

            // Build subjects checkboxes
            let subjectsHtml = `
                <div style="margin-bottom: 15px;">
                    <h5 style="font-size: 13px; color: #ffa726; margin-bottom: 10px; border-bottom: 2px solid #ffe0b2; padding-bottom: 5px;">
                        <i class="fa fa-book"></i> Select Subjects for This Class
                    </h5>
                    <div class="form-group" style="margin-bottom: 15px;">
                        <label>Subject Group Name</label>
                        <input type="text" id="group_name" class="form-control" value="${groupName || classData.class_name + ' Subjects'}" placeholder="e.g., Core Subjects">
                    </div>
                    
                    <!-- Search Filter -->
                    <div class="form-group" style="margin-bottom: 15px;">
                        <label><i class="fa fa-search"></i> Search Subjects</label>
                        <input type="text" id="subject_search" class="form-control" placeholder="Type to search subjects..." 
                               onkeyup="filterSubjects()" style="border: 2px solid #ffa726;">
                        <small class="text-muted">Search by subject name, code, or description</small>
                    </div>
                    
                    <div style="margin-bottom: 10px; display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <button type="button" class="btn btn-xs btn-success" onclick="selectAllSubjects(true)">
                                <i class="ace-icon fa fa-check-square-o"></i> Select All
                            </button>
                            <button type="button" class="btn btn-xs btn-default" onclick="selectAllSubjects(false)">
                                <i class="ace-icon fa fa-square-o"></i> Deselect All
                            </button>
                        </div>
                        <div>
                            <span id="subject_counter" class="label label-info">0 selected</span>
                            <span id="subject_visible_counter" class="label label-warning" style="margin-left: 5px;">0 shown</span>
                        </div>
                    </div>
                    <div id="subjects_container" style="background: #f8f9fa; padding: 12px; border-radius: 6px; height: 450px; max-height: 450px; overflow-y: auto; overflow-x: hidden; border: 1px solid #e0e0e0;">
            `;

            allSubjects.forEach(subject => {
                const isAssigned = assignedSubjects.includes(parseInt(subject.id));
                const searchData =
                    `${subject.subject_name} ${subject.subject_code || ''} ${subject.description || ''}`
                    .toLowerCase();
                const timetableCount = subject.timetable_count || 0;
                const teacherCount = subject.teacher_count || 0;

                subjectsHtml += `
                    <div class="subject-item" data-search="${searchData}" 
                         style="padding: 15px; margin: 8px 0; background: white; border-radius: 8px; 
                                border: 2px solid ${isAssigned ? '#ffa726' : '#e8e8e8'}; 
                                transition: all 0.3s ease;
                                box-shadow: ${isAssigned ? '0 3px 10px rgba(255,167,38,0.15)' : '0 1px 3px rgba(0,0,0,0.05)'};
                                cursor: pointer;"
                         onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(255,167,38,0.25)'; this.style.borderColor='#ffa726';"
                         onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='${isAssigned ? '0 3px 10px rgba(255,167,38,0.15)' : '0 1px 3px rgba(0,0,0,0.05)'}'; this.style.borderColor='${isAssigned ? '#ffa726' : '#e8e8e8'}';"
                         onclick="toggleSubjectCheckbox(this)">
                        <label style="margin: 0; font-size: 13px; font-weight: normal; cursor: pointer; display: flex; align-items: flex-start; width: 100%; pointer-events: none;">
                            <div style="margin-top: 2px;">
                                <input type="checkbox" class="subject-checkbox" value="${subject.id}" 
                                       ${isAssigned ? 'checked' : ''} 
                                       style="margin-right: 15px; width: 20px; height: 20px; cursor: pointer; accent-color: #ffa726; pointer-events: auto;" 
                                       onchange="updateSubjectCounter(); updateSubjectCardStyle(this);">
                            </div>
                            <div style="flex: 1;">
                                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px;">
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <strong style="color: #2c3e50; font-size: 15px;">${subject.subject_name}</strong>
                                        ${subject.subject_code ? `<span class="label" style="font-size: 10px; background: linear-gradient(135deg, #fff3e0 0%, #ffe0b2 100%); color: #f57c00; border: 1px solid #ffe0b2; padding: 3px 8px; border-radius: 12px; font-weight: 600;">${subject.subject_code}</span>` : ''}
                                    </div>
                                    ${isAssigned ? `<span class="label label-warning" style="font-size: 9px; background: #ffa726; padding: 3px 8px; border-radius: 10px;"><i class="fa fa-check"></i> Assigned</span>` : ''}
                                </div>
                                ${subject.description ? `<div style="color: #666; font-size: 11px; margin-top: 5px; line-height: 1.5; padding-left: 2px;">${subject.description}</div>` : ''}
                                ${timetableCount > 0 || teacherCount > 0 ? `
                                    <div style="margin-top: 8px; display: flex; gap: 15px; font-size: 10px; color: #999; padding: 6px 8px; background: #f8f9fa; border-radius: 4px;">
                                        ${timetableCount > 0 ? `<span style="color: #4CAF50; font-weight: 500;"><i class="fa fa-calendar"></i> ${timetableCount} in timetable</span>` : ''}
                                        ${teacherCount > 0 ? `<span style="color: #2196F3; font-weight: 500;"><i class="fa fa-user"></i> ${teacherCount} teacher${teacherCount > 1 ? 's' : ''}</span>` : ''}
                                    </div>
                                ` : ''}
                            </div>
                        </label>
                    </div>
                `;
            });

            subjectsHtml += `</div></div>`;

            Swal.fire({
                title: `<i class="ace-icon fa fa-book orange"></i> Assign Subjects to ${classData.class_name}`,
                html: `
                    <div style="text-align: left;">
                        <div class="alert alert-info" style="font-size: 12px; margin-bottom: 15px; border-left: 4px solid #ffa726;">
                            <strong style="color: #f57c00;"><i class="ace-icon fa fa-info-circle"></i> Subject Groups</strong>
                            <div style="margin-top: 8px; font-size: 11px; color: #555;">
                                Create a group of subjects for this class to organize curriculum and timetable planning
                            </div>
                        </div>
                        ${subjectsHtml}
                    </div>
                `,
                width: '900px',
                showCancelButton: true,
                confirmButtonText: '<i class="ace-icon fa fa-save"></i> Save Subject Group',
                cancelButtonText: '<i class="ace-icon fa fa-times"></i> Cancel',
                confirmButtonColor: '#ffa726',
                customClass: {
                    popup: 'swal-no-scroll',
                    htmlContainer: 'swal-html-no-scroll'
                },
                didOpen: () => {
                    updateSubjectCounter();
                    updateVisibleCounter();

                    // Add custom styles to prevent modal scroll and style scrollbar
                    const style = document.createElement('style');
                    style.innerHTML = `
                        .swal-no-scroll {
                            padding: 25px !important;
                            max-height: 95vh !important;
                            overflow: hidden !important;
                        }
                        .swal-html-no-scroll {
                            max-height: none !important;
                            overflow: visible !important;
                            padding: 0 !important;
                            margin: 0 !important;
                        }
                        .swal2-popup.swal-no-scroll {
                            display: flex !important;
                            flex-direction: column !important;
                        }
                        #subjects_container {
                            scrollbar-width: thin;
                            scrollbar-color: #ffa726 #f0f0f0;
                        }
                        #subjects_container::-webkit-scrollbar {
                            width: 10px;
                        }
                        #subjects_container::-webkit-scrollbar-track {
                            background: #f0f0f0;
                            border-radius: 5px;
                            margin: 4px;
                        }
                        #subjects_container::-webkit-scrollbar-thumb {
                            background: linear-gradient(180deg, #ffa726 0%, #f57c00 100%);
                            border-radius: 5px;
                            border: 2px solid #f0f0f0;
                        }
                        #subjects_container::-webkit-scrollbar-thumb:hover {
                            background: linear-gradient(180deg, #f57c00 0%, #e67e22 100%);
                        }
                        .swal2-actions {
                            margin-top: 20px !important;
                        }
                    `;
                    document.head.appendChild(style);
                },
                preConfirm: () => {
                    const selectedSubjects = [];
                    $('.subject-checkbox:checked').each(function() {
                        selectedSubjects.push($(this).val());
                    });

                    const name = $('#group_name').val().trim();

                    if (!name) {
                        Swal.showValidationMessage('Please enter a group name');
                        return false;
                    }

                    if (selectedSubjects.length === 0) {
                        Swal.showValidationMessage('Please select at least one subject');
                        return false;
                    }

                    return {
                        group_id: groupId,
                        group_name: name,
                        class_id: classData.id,
                        subject_ids: selectedSubjects,
                        section_ids: [],
                        comments: 'Subject group for ' + classData.class_name
                    };
                }
            }).then((result) => {
                if (result.isConfirmed && result.value) {
                    saveSubjectGroup(result.value);
                }
            });

        } catch (error) {
            Swal.fire('Error', 'Failed to load subjects', 'error');
        }
    }

    // Update subject counter
    function updateSubjectCounter() {
        const count = $('.subject-checkbox:checked').length;
        $('#subject_counter').text(count + ' selected');
        if (count > 0) {
            $('#subject_counter').removeClass('label-info').addClass('label-success');
        } else {
            $('#subject_counter').removeClass('label-success').addClass('label-info');
        }
    }

    // Update visible counter
    function updateVisibleCounter() {
        const visibleCount = $('.subject-item:visible').length;
        const totalCount = $('.subject-item').length;
        $('#subject_visible_counter').text(visibleCount + ' of ' + totalCount + ' shown');
    }

    // Filter subjects by search text
    function filterSubjects() {
        const searchText = $('#subject_search').val().toLowerCase();
        let visibleCount = 0;

        $('.subject-item').each(function() {
            const searchData = $(this).data('search');

            if (searchData && searchData.includes(searchText)) {
                $(this).show();
                visibleCount++;
            } else {
                $(this).hide();
            }
        });

        updateVisibleCounter();

        // Show no results message if needed
        if (visibleCount === 0 && searchText.length > 0) {
            if ($('#no_results_msg').length === 0) {
                $('#subjects_container').append(`
                <div id="no_results_msg" class="alert alert-warning" style="margin: 10px; font-size: 12px; text-align: center;">
                    <i class="fa fa-search"></i> No subjects found matching "${searchText}"
                </div>
            `);
            }
        } else {
            $('#no_results_msg').remove();
        }
    }

    // Select/deselect all subjects (only visible ones)
    function selectAllSubjects(select) {
        $('.subject-item:visible .subject-checkbox').prop('checked', select);

        // Update all visible card styles
        $('.subject-item:visible .subject-checkbox').each(function() {
            updateSubjectCardStyle(this);
        });

        updateSubjectCounter();
    }

    // Toggle checkbox when clicking anywhere on the card
    function toggleSubjectCheckbox(card) {
        const checkbox = $(card).find('.subject-checkbox');
        checkbox.prop('checked', !checkbox.prop('checked'));
        checkbox.trigger('change');
    }

    // Update subject card style based on checkbox state
    function updateSubjectCardStyle(checkbox) {
        const card = $(checkbox).closest('.subject-item');
        const isChecked = $(checkbox).is(':checked');

        if (isChecked) {
            card.css({
                'border-color': '#ffa726',
                'box-shadow': '0 3px 10px rgba(255,167,38,0.15)'
            });
        } else {
            card.css({
                'border-color': '#e8e8e8',
                'box-shadow': '0 1px 3px rgba(0,0,0,0.05)'
            });
        }
    }

    // Save subject group
    function saveSubjectGroup(data) {
        console.log('Saving subject group:', data);

        // Build URL-encoded data
        let postData = 'group_name=' + encodeURIComponent(data.group_name);
        postData += '&class_id=' + encodeURIComponent(data.class_id);
        postData += '&comments=' + encodeURIComponent(data.comments || '');

        if (data.group_id) {
            postData += '&group_id=' + encodeURIComponent(data.group_id);
        }

        // Add subject IDs as array
        if (data.subject_ids && data.subject_ids.length > 0) {
            data.subject_ids.forEach(function(id) {
                postData += '&subject_ids[]=' + encodeURIComponent(id);
            });
        }

        $.ajax({
            url: 'index.php?r=academic/subjectgroup',
            type: 'POST',
            data: postData,
            contentType: 'application/x-www-form-urlencoded',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Saved!',
                        text: response.message || 'Subject group saved successfully',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('Error', response.message || 'Failed to save subject group', 'error');
                }
            },
            error: function() {
                Swal.fire('Error', 'Failed to save subject group', 'error');
            }
        });
    }

    // View lesson plans for a class
    function viewClassLessonPlans(classId, className) {
        // Create a form and submit via POST
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'index.php?r=academic/class-lesson-plans';

        // Add CSRF token
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_csrf';
        csrfInput.value = '<?= Yii::$app->request->getCsrfToken() ?>';
        form.appendChild(csrfInput);

        // Add class_id
        const classIdInput = document.createElement('input');
        classIdInput.type = 'hidden';
        classIdInput.name = 'class_id';
        classIdInput.value = classId;
        form.appendChild(classIdInput);

        document.body.appendChild(form);
        form.submit();
    }

    // Delete class
    function deleteClass(classId) {
        Swal.fire({
            title: 'Delete Class?',
            text: 'This action cannot be undone',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d15b47',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'index.php?r=academic/classes',
                    type: 'POST',
                    data: {
                        delete_class: 1,
                        class_id: classId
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