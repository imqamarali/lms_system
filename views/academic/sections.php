<?php

use yii\helpers\Html;
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<style>
    /* Sections Management Styles */
    .section-card {
        background: #fff;
        border: 1px solid #E3E9ED;
        border-radius: 4px;
        padding: 15px;
        margin-bottom: 15px;
        transition: all 0.2s;
        border-left: 4px solid #9b59b6;
    }

    .section-card:hover {
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        border-left-color: #7c3aed;
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }

    .section-name {
        font-size: 16px;
        font-weight: 600;
        color: #9b59b6;
    }

    .class-badge {
        font-size: 11px;
        background: #E8F4FD;
        color: #478FCA;
        padding: 4px 10px;
        border-radius: 3px;
        margin-left: 8px;
    }

    .section-stats {
        display: flex;
        gap: 15px;
        margin-top: 10px;
        font-size: 12px;
    }

    .stat-item {
        display: flex;
        align-items: center;
        gap: 5px;
        color: #666;
    }

    .stat-item i {
        color: #9b59b6;
    }

    .filter-panel {
        background: #F9FAFB;
        padding: 15px;
        border-radius: 4px;
        margin-bottom: 20px;
        border: 1px solid #E3E9ED;
    }

    .select2-container--default .select2-selection--single {
        height: 34px;
        border: 1px solid #D5DFEA;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 32px;
        font-size: 13px;
    }
</style>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li><i class="ace-icon fa fa-home home-icon"></i> <a href="index.php">Home</a></li>
                <li><a href="index.php?r=academic/dashboard">Academic</a></li>
                <li class="active">Sections Management</li>
            </ul>
            <div class="nav-search" style="float: right;">
                <a href="index.php?r=academic/classes" class="btn btn-xs btn-success" title="Back to Classes">
                    <i class="fa fa-building"></i> Back to Classes
                </a>
            </div>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-xs-12">
                    <!-- Info Panel -->
                    <div class="alert alert-block alert-info" style="margin-bottom: 15px;">
                        <button type="button" class="close" data-dismiss="alert">
                            <i class="ace-icon fa fa-times"></i>
                        </button>
                        <p style="margin: 0; font-size: 12px;">
                            <i class="fa fa-lightbulb-o"></i> <strong>Section Types:</strong>
                            <span class="label label-success" style="margin-left: 5px;"><i class="fa fa-globe"></i>
                                Global</span> sections can be used by all classes.
                            <span class="label" style="background: #9b59b6; margin-left: 5px;"><i
                                    class="fa fa-building"></i> Class-Specific</span> sections belong to one class only.
                        </p>
                    </div>

                    <!-- Filter Panel -->
                    <div class="filter-panel">
                        <div class="row">
                            <div class="col-md-3">
                                <label style="font-size: 12px; font-weight: 600; color: #555;">
                                    <i class="fa fa-filter"></i> Filter by Class
                                </label>
                                <select id="class_filter" class="form-control" style="width: 100%;">
                                    <option value="">All Classes</option>
                                    <?php foreach ($classes as $class): ?>
                                        <option value="<?= $class['id'] ?>">
                                            <?= htmlspecialchars($class['class_name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label style="font-size: 12px; font-weight: 600; color: #555;"><i
                                        class="fa fa-search"></i> Search Sections</label>
                                <input type="text" id="section_search" class="form-control input-sm"
                                    placeholder="Search by section name..." onkeyup="searchSections()">
                            </div>
                            <div class="col-md-5 text-right">
                                <label style="visibility: hidden;">Actions</label>
                                <div>
                                    <a href="index.php?r=academic/classes" class="btn btn-success btn-sm">
                                        <i class="ace-icon fa fa-building"></i> Back to Classes
                                    </a>
                                    <?php if ($can['can_add'] == '1'): ?>
                                        <button type="button" class="btn btn-purple btn-sm" onclick="showAddSectionModal()"
                                            style="background: #9b59b6; color: white;">
                                            <i class="ace-icon fa fa-plus"></i> Add Section
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="widget-box">
                        <div class="widget-header widget-header-flat">
                            <h4 class="widget-title">
                                <i class="ace-icon fa fa-th"></i>
                                Sections Management
                            </h4>
                            <div class="widget-toolbar">
                                <span class="badge badge-info" id="section_count">
                                    <?= count($sections) ?> Sections
                                </span>
                            </div>
                        </div>

                        <div class="widget-body">
                            <div class="widget-main padding-12">
                                <div id="sections_container">
                                    <?php if (empty($sections)): ?>
                                        <div class="alert alert-info text-center">
                                            <i class="ace-icon fa fa-info-circle fa-3x" style="color: #6FB3E0;"></i>
                                            <h4 style="margin-top: 15px;">No Sections Found</h4>
                                            <p>Start by adding your first section using the button above</p>
                                        </div>
                                    <?php else: ?>
                                        <div class="row" id="sections_list">
                                            <?php foreach ($sections as $section): ?>
                                                <div class="col-md-6 col-lg-4 section-item" data-class-id=""
                                                    data-section-name="<?= strtolower(htmlspecialchars($section['section_name'])) ?>">
                                                    <?php
                                                    $assignedClasses = $section['assigned_classes'] ?? [];
                                                    $classCount = $section['assigned_class_count'] ?? 0;
                                                    ?>
                                                    <div class="section-card" style="border-left-color: #87B87F;">
                                                        <div class="section-header">
                                                            <div>
                                                                <span class="section-name">
                                                                    <?= htmlspecialchars($section['section_name']) ?>
                                                                </span>
                                                                <span class="class-badge"
                                                                    style="background: <?= $classCount > 0 ? '#d4edda' : '#f8d7da' ?>; color: <?= $classCount > 0 ? '#28a745' : '#dc3545' ?>;">
                                                                    <i class="fa fa-building"></i> <?= $classCount ?>
                                                                    Class<?= $classCount != 1 ? 'es' : '' ?>
                                                                </span>
                                                            </div>
                                                            <div class="btn-group">
                                                                <?php if ($can['can_edit'] == '1'): ?>
                                                                    <button type="button" class="btn btn-xs btn-info"
                                                                        onclick='editSection(<?= json_encode($section) ?>)'
                                                                        title="Edit">
                                                                        <i class="ace-icon fa fa-pencil"></i>
                                                                    </button>
                                                                <?php endif; ?>
                                                                <?php if ($can['can_delete'] == '1'): ?>
                                                                    <button type="button" class="btn btn-xs btn-danger"
                                                                        onclick="deleteSection(<?= $section['id'] ?>)"
                                                                        title="Delete">
                                                                        <i class="ace-icon fa fa-trash-o"></i>
                                                                    </button>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>

                                                        <?php if (!empty($section['description'])): ?>
                                                            <p style="font-size: 12px; color: #666; margin: 8px 0;">
                                                                <?= htmlspecialchars($section['description']) ?>
                                                            </p>
                                                        <?php endif; ?>

                                                        <div class="section-stats">
                                                            <div class="stat-item">
                                                                <i class="fa fa-users"></i>
                                                                <span><?= $section['student_count'] ?? 0 ?> Students</span>
                                                            </div>
                                                            <div class="stat-item"
                                                                style="color: <?= $classCount > 0 ? '#28a745' : '#999' ?>;">
                                                                <i class="fa fa-building"></i>
                                                                <span>In <?= $classCount ?>
                                                                    Class<?= $classCount != 1 ? 'es' : '' ?></span>
                                                            </div>
                                                        </div>

                                                        <!-- Show assigned classes -->
                                                        <?php if (!empty($assignedClasses)): ?>
                                                            <div
                                                                style="margin-top: 8px; padding-top: 8px; border-top: 1px solid #E3E9ED;">
                                                                <div style="font-size: 10px; color: #999; margin-bottom: 5px;">
                                                                    <i class="fa fa-building"></i> Assigned to:
                                                                </div>
                                                                <?php
                                                                $classesToShow = array_slice($assignedClasses, 0, 3);
                                                                foreach ($classesToShow as $cls):
                                                                ?>
                                                                    <span class="section-badge"
                                                                        style="background: #E8F4FD; color: #478FCA; border-color: #C5D9E8;">
                                                                        <?= htmlspecialchars($cls['class_name']) ?>
                                                                    </span>
                                                                <?php endforeach; ?>
                                                                <?php if (count($assignedClasses) > 3): ?>
                                                                    <span class="section-badge"
                                                                        style="background: #FFF3E0; color: #FF9800; border-color: #FFE0B2;">
                                                                        +<?= count($assignedClasses) - 3 ?> more
                                                                    </span>
                                                                <?php endif; ?>
                                                                <div style="margin-top: 6px;">
                                                                    <button type="button" class="btn btn-xs"
                                                                        style="background: #E8F4FD; color: #478FCA; border: 1px solid #C5D9E8; font-size: 10px;"
                                                                        onclick='showClassesForSection(<?= json_encode($section) ?>)'>
                                                                        <i class="fa fa-eye"></i> View All Classes
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        <?php else: ?>
                                                            <div
                                                                style="margin-top: 8px; padding-top: 8px; border-top: 1px solid #E3E9ED;">
                                                                <div
                                                                    style="font-size: 10px; color: #dc3545; text-align: center; padding: 6px; background: #f8d7da; border-radius: 3px;">
                                                                    <i class="fa fa-exclamation-triangle"></i> Not assigned to any
                                                                    class yet
                                                                </div>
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
</div>

<script>
    const allClasses = <?= json_encode($classes) ?>;

    $(document).ready(function() {
        // Initialize Select2
        $('#class_filter').select2({
            placeholder: "All Classes",
            allowClear: true,
            width: '100%'
        });

        // Filter sections by class
        $('#class_filter').on('change', function() {
            const classId = $(this).val();
            filterSections(classId);
        });

        // Check for class_id and action in URL parameters
        const urlParams = new URLSearchParams(window.location.search);
        const classIdParam = urlParams.get('class_id');
        const actionParam = urlParams.get('action');

        if (classIdParam) {
            // Set the filter and apply it
            $('#class_filter').val(classIdParam).trigger('change');

            // If action=add, auto-open the add section modal with pre-selected class
            if (actionParam === 'add') {
                setTimeout(() => {
                    showAddSectionModalWithClass(classIdParam);
                }, 500);
            } else {
                // Show notification
                const className = $('#class_filter option:selected').text();
                if (className) {
                    Swal.fire({
                        icon: 'info',
                        title: 'Filtered by Class',
                        text: 'Showing sections for: ' + className,
                        timer: 2000,
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false
                    });
                }
            }
        }
    });

    // Filter sections by class
    function filterSections(classId) {
        // Clear search when changing class filter
        $('#section_search').val('');

        if (!classId) {
            // Show all sections when no filter
            $('.section-item').show();
            updateSectionCount($('.section-item').length);
        } else {
            // Show sections for selected class AND global sections (class_id='')
            $('.section-item').hide();
            $('.section-item[data-class-id="' + classId + '"]').show();
            $('.section-item[data-class-id=""]').show(); // Global sections
            const count = $('.section-item[data-class-id="' + classId + '"]').length +
                $('.section-item[data-class-id=""]').length;
            updateSectionCount(count);
        }
    }

    // Search sections by name
    function searchSections() {
        const searchText = $('#section_search').val().toLowerCase();
        const classFilter = $('#class_filter').val();
        let visibleCount = 0;

        $('.section-item').each(function() {
            const sectionName = $(this).data('section-name');
            const classId = $(this).data('class-id');

            // Check class filter - show global sections (classId='') with any class filter
            let matchesClass = !classFilter || classId == classFilter || classId == '';
            // Check search text
            let matchesSearch = !searchText || sectionName.includes(searchText);

            if (matchesClass && matchesSearch) {
                $(this).show();
                visibleCount++;
            } else {
                $(this).hide();
            }
        });

        updateSectionCount(visibleCount);
    }

    // Update section count badge
    function updateSectionCount(count) {
        $('#section_count').text(count + ' Section' + (count !== 1 ? 's' : ''));
    }

    // Show add section modal
    function showAddSectionModal() {
        Swal.fire({
            title: '<i class="fa fa-plus"></i> Add New Section',
            html: `
            <div style="text-align: left;">
                <div class="alert alert-info" style="margin-bottom: 15px; font-size: 12px;">
                    <i class="fa fa-info-circle"></i> <strong>About Sections:</strong>
                    <ul style="margin: 5px 0 0 20px; padding: 0; font-size: 11px;">
                        <li>Sections are independent and can be assigned to multiple classes</li>
                        <li>Common: A, B, C, D</li>
                        <li>Special: Science, Commerce, Arts, etc.</li>
                        <li>After creating, assign sections to classes in Classes Management</li>
                    </ul>
                </div>
                
                <div class="form-group">
                    <label>Section Name <span class="text-danger">*</span></label>
                    <input type="text" id="section_name" class="form-control" placeholder="e.g., A, B, C, D" required autofocus>
                    <small class="text-muted" style="font-size: 11px;">
                        <i class="fa fa-lightbulb-o"></i> Use single letter (A, B, C) or descriptive name (Science, Commerce)
                    </small>
                </div>
                
                <div class="form-group">
                    <label>Description</label>
                    <textarea id="section_description" class="form-control" rows="2" placeholder="Optional description about this section"></textarea>
                </div>
            </div>
        `,
            width: '550px',
            showCancelButton: true,
            confirmButtonText: '<i class="fa fa-save"></i> Create Section',
            cancelButtonText: '<i class="fa fa-times"></i> Cancel',
            confirmButtonColor: '#87B87F',
            preConfirm: () => {
                const name = $('#section_name').val().trim();

                if (!name) {
                    Swal.showValidationMessage('Section name is required');
                    return false;
                }

                return {
                    section_name: name,
                    description: $('#section_description').val().trim()
                };
            }
        }).then((result) => {
            if (result.isConfirmed && result.value) {
                saveSection(result.value);
            }
        });
    }

    // Show add section modal with redirect back to class
    function showAddSectionModalWithClass(classId) {
        const selectedClassName = allClasses.find(c => c.id == classId)?.class_name || '';

        Swal.fire({
            title: '<i class="fa fa-plus"></i> Add Section',
            html: `
            <div style="text-align: left;">
                <div class="alert alert-success" style="margin-bottom: 15px; font-size: 12px;">
                    <i class="fa fa-building"></i> Creating section for <strong>${selectedClassName}</strong>
                    <br><small style="color: #666;">After creating, it will be automatically assigned to this class.</small>
                </div>
                
                <div class="form-group">
                    <label>Section Name <span class="text-danger">*</span></label>
                    <input type="text" id="section_name" class="form-control" placeholder="e.g., A, B, C, Science, Commerce" required autofocus>
                    <small class="text-muted" style="font-size: 11px;">
                        <i class="fa fa-lightbulb-o"></i> Choose a unique name for this section
                    </small>
                </div>
                
                <div class="form-group">
                    <label>Description</label>
                    <textarea id="section_description" class="form-control" rows="2" placeholder="Optional description"></textarea>
                </div>

                <input type="hidden" id="redirect_class_id" value="${classId}">
            </div>
        `,
            width: '550px',
            showCancelButton: true,
            confirmButtonText: '<i class="fa fa-save"></i> Create & Assign',
            cancelButtonText: '<i class="fa fa-times"></i> Cancel',
            confirmButtonColor: '#87B87F',
            preConfirm: () => {
                const name = $('#section_name').val().trim();

                if (!name) {
                    Swal.showValidationMessage('Section name is required');
                    return false;
                }

                return {
                    section_name: name,
                    description: $('#section_description').val().trim(),
                    redirect_class_id: classId
                };
            }
        }).then((result) => {
            if (result.isConfirmed && result.value) {
                saveSectionAndAssign(result.value);
            }
        });
    }

    // Show classes that use this section
    function showClassesForSection(section) {
        const assignedClasses = section.assigned_classes || [];

        let classesHtml = '';

        if (assignedClasses.length > 0) {
            classesHtml = `
            <div class="alert alert-success" style="margin-bottom: 15px; font-size: 12px;">
                <i class="fa fa-check-circle"></i> This section is assigned to <strong>${assignedClasses.length} class${assignedClasses.length != 1 ? 'es' : ''}</strong>
            </div>
            <div style="max-height: 400px; overflow-y: auto;">
        `;

            assignedClasses.forEach(cls => {
                classesHtml += `
                <div style="padding: 10px; margin-bottom: 8px; background: #f8f9fa; border-radius: 4px; border-left: 3px solid #87B87F;">
                    <strong style="color: #333; font-size: 13px;">
                        <i class="fa fa-building"></i> ${cls.class_name}
                    </strong>
                    ${cls.class_code ? `<span style="color: #999; font-size: 11px; margin-left: 5px;">${cls.class_code}</span>` : ''}
                </div>
            `;
            });

            classesHtml += `</div>`;
        } else {
            classesHtml = `
            <div class="alert alert-warning text-center">
                <i class="fa fa-exclamation-triangle fa-2x" style="color: #ffa726;"></i>
                <h5 style="margin-top: 10px;">Not Assigned to Any Class</h5>
                <p style="font-size: 12px;">This section needs to be assigned to classes before it can be used</p>
                <p style="font-size: 11px; color: #666;">Go to <a href="index.php?r=academic/classes">Classes Management</a> and click the purple <i class="fa fa-th"></i> button to assign this section.</p>
            </div>
        `;
        }

        Swal.fire({
            title: `<i class="fa fa-th"></i> Section "${section.section_name}" - Assigned Classes`,
            html: `
            <div style="text-align: left;">
                ${classesHtml}
            </div>
        `,
            width: '600px',
            showConfirmButton: true,
            confirmButtonText: '<i class="fa fa-times"></i> Close',
            confirmButtonColor: '#6c757d'
        });
    }

    // Edit section
    function editSection(section) {
        const assignedClasses = section.assigned_classes || [];
        const classCount = assignedClasses.length;

        Swal.fire({
            title: '<i class="fa fa-edit"></i> Edit Section',
            html: `
            <div style="text-align: left;">
                <div class="alert alert-info" style="margin-bottom: 15px; font-size: 12px;">
                    <i class="fa fa-info-circle"></i> Currently assigned to <strong>${classCount} class${classCount != 1 ? 'es' : ''}</strong>
                    ${classCount > 0 ? `<div style="margin-top: 5px; font-size: 11px; color: #666;">${assignedClasses.map(c => c.class_name).join(', ')}</div>` : ''}
                </div>
                
                <div class="form-group">
                    <label>Section Name <span class="text-danger">*</span></label>
                    <input type="text" id="section_name" class="form-control" value="${section.section_name}" required>
                    <small class="text-muted" style="font-size: 11px;">
                        <i class="fa fa-lightbulb-o"></i> Common sections: A, B, C, D. Special: Science, Commerce, Arts
                    </small>
                </div>
                
                <div class="form-group">
                    <label>Description</label>
                    <textarea id="section_description" class="form-control" rows="2" placeholder="Optional description">${section.description || ''}</textarea>
                </div>

                <div style="margin-top: 10px; padding: 10px; background: #fff3cd; border-radius: 4px; border-left: 4px solid #ffc107;">
                    <p style="margin: 0; font-size: 11px; color: #856404;">
                        <i class="fa fa-info-circle"></i> <strong>Note:</strong> To manage which classes use this section, go to Classes Management and click the purple <i class="fa fa-th"></i> button.
                    </p>
                </div>
            </div>
        `,
            width: '550px',
            showCancelButton: true,
            confirmButtonText: '<i class="fa fa-save"></i> Update Section',
            cancelButtonText: '<i class="fa fa-times"></i> Cancel',
            confirmButtonColor: '#87B87F',
            preConfirm: () => {
                const name = $('#section_name').val().trim();

                if (!name) {
                    Swal.showValidationMessage('Section name is required');
                    return false;
                }

                return {
                    section_id: section.id,
                    section_name: name,
                    description: $('#section_description').val().trim()
                };
            }
        }).then((result) => {
            if (result.isConfirmed && result.value) {
                saveSection(result.value);
            }
        });
    }

    // Save section and assign to class
    function saveSectionAndAssign(data) {
        const classId = data.redirect_class_id;
        delete data.redirect_class_id;

        // First, save the section
        $.ajax({
            url: 'index.php?r=academic/sections',
            type: 'POST',
            data: data,
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    // Section created, now assign it to the class
                    const sectionId = response.section_id;

                    $.ajax({
                        url: 'index.php?r=academic/classes',
                        type: 'POST',
                        data: {
                            action: 'assign_sections',
                            class_id: classId,
                            section_ids: [sectionId]
                        },
                        dataType: 'json',
                        success: function(assignResponse) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Section Created & Assigned!',
                                text: 'Redirecting back to classes...',
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                window.location.href = 'index.php?r=academic/classes';
                            });
                        },
                        error: function() {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Section Created',
                                text: 'Section created but failed to assign. Please assign manually.',
                                confirmButtonText: 'OK'
                            }).then(() => {
                                window.location.href = 'index.php?r=academic/classes';
                            });
                        }
                    });
                } else {
                    Swal.fire('Error', response.message, 'error');
                }
            },
            error: function() {
                Swal.fire('Error', 'Failed to create section', 'error');
            }
        });
    }

    // Save section
    function saveSection(data) {
        $.ajax({
            url: 'index.php?r=academic/sections',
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
                Swal.fire('Error', 'Failed to save section', 'error');
            }
        });
    }

    // Delete section
    function deleteSection(sectionId) {
        Swal.fire({
            title: 'Delete Section?',
            text: 'Students in this section will need to be reassigned',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d15b47',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'index.php?r=academic/sections',
                    type: 'POST',
                    data: {
                        delete_section: 1,
                        section_id: sectionId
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