<?php

use yii\helpers\Html;

?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
/* Promote Students Styles */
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

.student-row {
    background: #fff;
    border: 1px solid #E3E9ED;
    border-radius: 4px;
    padding: 10px;
    margin-bottom: 8px;
    transition: all 0.2s;
}

.student-row:hover {
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    border-color: #87B87F;
}

.student-row.selected {
    background: #E8F5E9;
    border-color: #87B87F;
}

.promotion-arrow {
    text-align: center;
    font-size: 24px;
    color: #87B87F;
    padding: 20px 0;
}

@media (max-width: 768px) {
    .filter-panel .row>div {
        margin-bottom: 10px;
    }

    .promotion-arrow {
        padding: 10px 0;
        font-size: 20px;
    }
}
</style>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li><i class="ace-icon fa fa-home home-icon"></i> <a href="index.php">Home</a></li>
                <li><a href="index.php?r=academic/dashboard">Academic</a></li>
                <li class="active">Promote Students</li>
            </ul>
        </div>

        <div class="page-content">
            <!-- Filter Panel -->
            <div class="widget-box">
                <div class="widget-main">
                    <form id="filterForm">
                        <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />
                        <div class="row">
                            <div class="col-md-5 col-sm-6 col-xs-12">
                                <select class="chosen-select form-control" data-placeholder="Select Class"
                                    name="from_class" id="from_class_select">
                                    <option value="">Select Class</option>
                                    <?php foreach ($classes as $classItem): ?>
                                    <option value="<?= htmlspecialchars($classItem['id']) ?>"
                                        <?= $fromClass == $classItem['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($classItem['class_name']) ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-5 col-sm-6 col-xs-12">
                                <select class="chosen-select form-control" data-placeholder="All Sections"
                                    name="from_section" id="from_section_select">
                                    <option value="">All Sections</option>
                                    <?php foreach ($sections as $sectionItem): ?>
                                    <option value="<?= htmlspecialchars($sectionItem['id']) ?>"
                                        <?= $fromSection == $sectionItem['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($sectionItem['section_name']) ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-2 col-sm-12 col-xs-12" style="display: flex; align-items: flex-end;">
                                <button type="button" class="btn btn-purple btn-sm" onclick="loadStudents();"
                                    style="width: 100%;">
                                    <i class="ace-icon fa fa-search"></i>
                                    Load Students
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

            </div>

            <div class="row" id="promotion-section" style="<?= empty($students) ? 'display: none;' : '' ?>">
                <!-- Students List -->
                <div class="col-md-5 col-xs-12">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat">
                            <h4 class="widget-title">
                                <i class="ace-icon fa fa-users"></i>
                                <span id="students-count">Students (<?= count($students) ?>)</span>
                            </h4>
                            <div class="widget-toolbar">
                                <a href="javascript:void(0);" onclick="selectAll();" style="margin-right: 10px;">
                                    <i class="ace-icon fa fa-check-square"></i> Select All
                                </a>
                                <a href="javascript:void(0);" onclick="deselectAll();">
                                    <i class="ace-icon fa fa-square-o"></i> Deselect All
                                </a>
                            </div>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-12" style="max-height: 500px; overflow-y: auto;"
                                id="students-container">
                                <div id="students-loading" style="display: none; text-align: center; padding: 20px;">
                                    <i class="ace-icon fa fa-spinner fa-spin fa-2x"></i>
                                    <p>Loading students...</p>
                                </div>
                                <div id="students-list">
                                    <?php if (!empty($students)): ?>
                                    <?php foreach ($students as $student): ?>
                                    <div class="student-row" data-student-id="<?= $student['student_id'] ?>">
                                        <label
                                            style="margin: 0; cursor: pointer; width: 100%; display: flex; align-items: center;">
                                            <input type="checkbox" class="student-checkbox"
                                                value="<?= $student['student_id'] ?>" style="margin-right: 10px;">
                                            <div style="flex: 1;">
                                                <strong><?= Html::encode($student['student_name']) ?></strong>
                                                <div style="font-size: 11px; color: #666; margin-top: 3px;">
                                                    <span>Adm: <?= Html::encode($student['admission_no']) ?></span>
                                                    <span style="margin-left: 10px;">Roll:
                                                        <?= Html::encode($student['roll_no']) ?></span>
                                                </div>
                                            </div>
                                        </label>
                                    </div>
                                    <?php endforeach; ?>
                                    <?php else: ?>
                                    <div class="alert alert-info text-center">
                                        <i class="ace-icon fa fa-info-circle"></i>
                                        <p style="margin: 10px 0;">Please select a class and section to load students
                                            for promotion.</p>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Promotion Arrow -->
                <div class="col-md-2 col-xs-12">
                    <div class="promotion-arrow">
                        <i class="ace-icon fa fa-arrow-right"></i>
                    </div>
                </div>

                <!-- Target Class/Section Selection -->
                <div class="col-md-5 col-xs-12">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat">
                            <h4 class="widget-title">
                                <i class="ace-icon fa fa-arrow-up"></i>
                                Promote To
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-12">
                                <div class="form-group">
                                    <label><i class="ace-icon fa fa-building"></i> To Class</label>
                                    <select class="chosen-select form-control" data-placeholder="Select Target Class"
                                        id="to_class_select">
                                        <option value="">Select Target Class</option>
                                        <?php foreach ($classes as $classItem): ?>
                                        <option value="<?= htmlspecialchars($classItem['id']) ?>">
                                            <?= htmlspecialchars($classItem['class_name']) ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <small class="help-block" style="color: #999; font-size: 10px;">
                                        Students can only be promoted to next class (higher class ID)
                                    </small>
                                </div>
                                <div class="form-group">
                                    <label><i class="ace-icon fa fa-th"></i> To Section</label>
                                    <select class="chosen-select form-control" data-placeholder="Select Target Section"
                                        id="to_section_select">
                                        <option value="">Select Section</option>
                                        <?php foreach ($sections as $sectionItem): ?>
                                        <option value="<?= htmlspecialchars($sectionItem['id']) ?>">
                                            <?= htmlspecialchars($sectionItem['section_name']) ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <button type="button" class="btn btn-success btn-block" onclick="promoteStudents();"
                                        id="promoteBtn" disabled>
                                        <i class="ace-icon fa fa-arrow-up"></i>
                                        Promote Selected Students
                                    </button>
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
$(document).ready(function() {
    // Initialize chosen selects
    if (typeof $('.chosen-select').chosen !== 'undefined') {
        $('.chosen-select').chosen({
            allow_single_deselect: true,
            width: '100%'
        });
    }

    // Highlight available classes when from class is selected
    $('#from_class_select').on('change', function() {
        const fromClassId = $(this).val();
        if (fromClassId) {
            highlightNextClasses(fromClassId);
        } else {
            resetClassOptions();
        }
    });

    // Update promote button state
    $('.student-checkbox').on('change', function() {
        updatePromoteButton();
        $(this).closest('.student-row').toggleClass('selected', $(this).is(':checked'));
    });

    // Highlight available classes on page load if from_class is already selected
    const initialFromClass = $('#from_class_select').val();
    if (initialFromClass) {
        highlightNextClasses(initialFromClass);
    }

    // Event handlers for target class/section
    $('#to_class_select').on('change', function() {
        updatePromoteButton();
        // Reset section when class changes
        if (!$(this).val()) {
            $('#to_section_select').val('').trigger('chosen:updated');
        }
    });

    $('#to_section_select').on('change', function() {
        updatePromoteButton();
    });
});

function loadStudents() {
    const fromClass = $('#from_class_select').val();
    const fromSection = $('#from_section_select').val();

    if (!fromClass) {
        Swal.fire({
            icon: 'warning',
            title: 'Class Required',
            text: 'Please select a class to load students'
        });
        return;
    }

    // Show loading
    showStudentsLoading();

    $.ajax({
        url: 'index.php?r=academic/promotestudents',
        type: 'GET',
        data: {
            from_class: fromClass,
            from_section: fromSection,
            ajax: '1'
        },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                updateStudentsList(response.data);
                highlightNextClasses(fromClass);
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: response.message || 'Failed to load students'
                });
            }
            hideStudentsLoading();
        },
        error: function(xhr, status, error) {
            hideStudentsLoading();
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Failed to load students: ' + error
            });
        }
    });
}

function showStudentsLoading() {
    $('#students-loading').show();
    $('#students-list').hide();
}

function hideStudentsLoading() {
    $('#students-loading').hide();
    $('#students-list').show();
}

function updateStudentsList(students) {
    const container = $('#students-list');
    container.empty();

    // Show/hide promotion section
    if (students.length === 0) {
        container.html(
            '<div class="alert alert-info text-center"><i class="ace-icon fa fa-info-circle"></i><p style="margin: 10px 0;">No students found for the selected class and section.</p></div>'
        );
        $('#students-count').text('Students (0)');
        $('#promotion-section').hide();
        return;
    }

    // Show promotion section
    $('#promotion-section').show();
    $('#students-count').text('Students (' + students.length + ')');

    students.forEach(function(student) {
        const studentRow = $('<div>').addClass('student-row').attr('data-student-id', student.student_id);
        const label = $('<label>').css({
            'margin': '0',
            'cursor': 'pointer',
            'width': '100%',
            'display': 'flex',
            'align-items': 'center'
        });
        const checkbox = $('<input>').attr({
            'type': 'checkbox',
            'class': 'student-checkbox',
            'value': student.student_id
        }).css('margin-right', '10px');
        const div = $('<div>').css('flex', '1');
        const strong = $('<strong>').text(student.student_name);
        const details = $('<div>').css({
            'font-size': '11px',
            'color': '#666',
            'margin-top': '3px'
        });
        details.append($('<span>').text('Adm: ' + student.admission_no));
        details.append($('<span>').css('margin-left', '10px').text('Roll: ' + student.roll_no));

        div.append(strong).append(details);
        label.append(checkbox).append(div);
        studentRow.append(label);
        container.append(studentRow);
    });

    // Re-bind checkbox change events
    $('.student-checkbox').on('change', function() {
        updatePromoteButton();
        $(this).closest('.student-row').toggleClass('selected', $(this).is(':checked'));
    });
}

function highlightNextClasses(fromClassId) {
    const fromClassIdInt = parseInt(fromClassId);
    // Disable options that are not next classes (id <= fromClassId)
    $('#to_class_select option').each(function() {
        const optionId = parseInt($(this).val());
        if (optionId && optionId <= fromClassIdInt) {
            $(this).prop('disabled', true);
        } else {
            $(this).prop('disabled', false);
        }
    });
    $('#to_class_select').trigger('chosen:updated');
    updatePromoteButton();
}

function resetClassOptions() {
    $('#to_class_select option').prop('disabled', false);
    $('#to_class_select').trigger('chosen:updated');
    $('#to_section_select').val('').trigger('chosen:updated');
    updatePromoteButton();
}

function selectAll() {
    $('.student-checkbox').prop('checked', true).trigger('change');
}

function deselectAll() {
    $('.student-checkbox').prop('checked', false).trigger('change');
}

function updatePromoteButton() {
    const selectedCount = $('.student-checkbox:checked').length;
    const toClass = $('#to_class_select').val();

    if (selectedCount > 0 && toClass) {
        $('#promoteBtn').prop('disabled', false);
    } else {
        $('#promoteBtn').prop('disabled', true);
    }
}


function promoteStudents() {
    const selectedStudents = $('.student-checkbox:checked').map(function() {
        return $(this).val();
    }).get();

    if (selectedStudents.length === 0) {
        Swal.fire({
            icon: 'warning',
            title: 'No Students Selected',
            text: 'Please select at least one student to promote'
        });
        return;
    }

    const toClassId = $('#to_class_select').val();
    const toSectionId = $('#to_section_select').val();

    if (!toClassId) {
        Swal.fire({
            icon: 'warning',
            title: 'Target Class Required',
            text: 'Please select a target class for promotion'
        });
        return;
    }

    Swal.fire({
        title: 'Confirm Promotion',
        html: 'Are you sure you want to promote <strong>' + selectedStudents.length +
            '</strong> student(s) to the selected class?<br><small>This action cannot be undone.</small>',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#87B87F',
        cancelButtonColor: '#d15b47',
        confirmButtonText: 'Yes, Promote',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            performPromotion(selectedStudents, toClassId, toSectionId);
        }
    });
}

function performPromotion(studentIds, toClassId, toSectionId) {
    Swal.fire({
        title: 'Promoting Students...',
        text: 'Please wait',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    $.ajax({
        url: 'index.php?r=academic/promotestudents',
        type: 'POST',
        data: {
            _csrf: '<?= Yii::$app->request->getCsrfToken() ?>',
            action: 'promote_students',
            student_ids: studentIds,
            to_class_id: toClassId,
            to_section_id: toSectionId
        },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: response.message,
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    // Reload page to show updated data
                    window.location.reload();
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: response.message || 'Failed to promote students'
                });
            }
        },
        error: function(xhr, status, error) {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Failed to promote students: ' + error
            });
        }
    });
}
</script>