<?php

use yii\helpers\Html;
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    /* Student Assignment Styles */
    .student-card {
        background: #fff;
        border: 1px solid #E3E9ED;
        border-radius: 4px;
        padding: 12px;
        margin-bottom: 10px;
        transition: all 0.2s;
        cursor: pointer;
    }

    .student-card:hover {
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        border-color: #87B87F;
    }

    .student-card.selected {
        background-color: #E8F5E9;
        border-color: #87B87F;
        border-width: 2px;
    }

    /* Table Styles */
    .students-table {
        width: 100%;
        font-size: 12px;
    }

    .students-table thead th {
        background-color: #EFF3F8;
        color: #478FCA;
        font-weight: bold;
        padding: 10px 8px;
        border-bottom: 2px solid #2283C5;
        font-size: 11px;
        text-transform: uppercase;
    }

    .students-table tbody tr {
        border-bottom: 1px solid #E3E3E3;
        transition: all 0.2s;
        cursor: pointer;
    }

    .students-table tbody tr:hover {
        background-color: #F5F9FC;
    }

    .students-table tbody tr.selected {
        background-color: #E8F5E9;
        border: 2px solid #87B87F;
        box-shadow: 0 2px 6px rgba(135, 184, 127, 0.3);
        transform: translateY(-1px);
    }

    .students-table tbody td {
        padding: 10px 8px;
        vertical-align: middle;
    }

    .students-table tbody tr.selected td {
        border-color: #87B87F;
    }

    .student-name {
        font-size: 14px;
        font-weight: 600;
        color: #333;
        margin-bottom: 4px;
    }

    .student-info {
        font-size: 11px;
        color: #666;
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .student-badge {
        display: inline-block;
        padding: 2px 6px;
        border-radius: 3px;
        font-size: 10px;
        font-weight: 500;
    }

    .filter-panel {
        background: #F9FAFB;
        padding: 15px;
        border-radius: 4px;
        margin-bottom: 15px;
        border: 1px solid #E3E9ED;
    }

    .stats-panel {
        background: #EFF3F8;
        padding: 12px 15px;
        border-radius: 3px;
        margin-bottom: 15px;
        border: 1px solid #E3E3E3;
    }

    .stat-box {
        text-align: center;
        padding: 10px;
    }

    .stat-value {
        font-size: 24px;
        font-weight: bold;
        color: #478FCA;
    }

    .stat-label {
        font-size: 11px;
        color: #888;
        text-transform: uppercase;
    }

    .student-list-container {
        max-height: 600px;
        overflow-y: auto;
        padding-right: 5px;
    }

    .student-list-container::-webkit-scrollbar {
        width: 6px;
    }

    .student-list-container::-webkit-scrollbar-thumb {
        background: #87B87F;
        border-radius: 3px;
    }

    .empty-state {
        text-align: center;
        padding: 40px 20px;
        color: #999;
    }

    .empty-state i {
        font-size: 48px;
        color: #ccc;
        margin-bottom: 15px;
    }
</style>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li><i class="ace-icon fa fa-home home-icon"></i> <a href="index.php">Home</a></li>
                <li><a href="index.php?r=academic/dashboard">Academic</a></li>
                <li><a href="index.php?r=academic/classes">Classes</a></li>
                <li class="active">Assign Students</li>
            </ul>
            <div class="nav-search" style="float: right;">
                <a href="index.php?r=academic/classes" class="btn btn-xs btn-default">
                    <i class="fa fa-arrow-left"></i> Back to Classes
                </a>
            </div>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-xs-12">
                    <!-- Filter Panel -->
                    <div class="filter-panel">
                        <div class="row">
                            <div class="col-md-3">
                                <label><i class="fa fa-building"></i> Class <span class="text-danger">*</span></label>
                                <select id="filter_class" class="form-control input-sm" onchange="loadSections()">
                                    <option value="">-- Select Class --</option>
                                    <?php foreach ($classes as $class): ?>
                                        <option value="<?= $class['id'] ?>"><?= htmlspecialchars($class['class_name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label><i class="fa fa-th"></i> Section</label>
                                <select id="filter_section" class="form-control input-sm">
                                    <option value="">All Sections</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label><i class="fa fa-filter"></i> View</label>
                                <select id="filter_view" class="form-control input-sm" onchange="changeView()">
                                    <option value="assigned">Assigned Students</option>
                                    <option value="unassigned">Unassigned Students</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label style="visibility: hidden;">Action</label>
                                <div>
                                    <button type="button" class="btn btn-success btn-sm btn-block"
                                        onclick="loadStudents()">
                                        <i class="fa fa-search"></i> Load Students
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Two Column Layout -->
                    <div class="row">
                        <!-- Students List -->
                        <div class="col-md-8">
                            <div class="widget-box">
                                <div class="widget-header widget-header-flat widget-header-small">
                                    <h4 class="widget-title">
                                        <i class="ace-icon fa fa-users"></i>
                                        <span id="students_title">Students</span>
                                    </h4>
                                    <div class="widget-toolbar">
                                        <span class="badge badge-info" id="student_count">0 Students</span>
                                    </div>
                                    <div class="widget-toolbar">
                                        <input type="text" id="search_student" class="input-sm" placeholder="Search..."
                                            onkeyup="filterStudents()"
                                            style="width: 200px; padding: 4px 8px; border: 1px solid #ddd; border-radius: 3px;">
                                    </div>
                                </div>

                                <div class="widget-body">
                                    <div class="widget-main padding-12">
                                        <div id="students_display">
                                            <div class="empty-state">
                                                <i class="fa fa-hand-o-right"></i>
                                                <h4>Select Filters</h4>
                                                <p>Choose a class and click "Load Students" to begin</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Actions Panel -->
                        <div class="col-md-4">
                            <!-- Stats -->
                            <div class="stats-panel">
                                <div class="row">
                                    <div class="col-xs-6">
                                        <div class="stat-box">
                                            <div class="stat-value" id="stat_selected">0</div>
                                            <div class="stat-label">Selected</div>
                                        </div>
                                    </div>
                                    <div class="col-xs-6">
                                        <div class="stat-box">
                                            <div class="stat-value" id="stat_total">0</div>
                                            <div class="stat-label">Total</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="widget-box">
                                <div class="widget-header widget-header-flat widget-header-small">
                                    <h4 class="widget-title">
                                        <i class="ace-icon fa fa-cogs"></i>
                                        Actions
                                    </h4>
                                </div>

                                <div class="widget-body">
                                    <div class="widget-main padding-12">
                                        <div id="actions_unassigned" style="display: none;">
                                            <div class="alert alert-info" style="font-size: 11px; margin-bottom: 15px;">
                                                <i class="fa fa-info-circle"></i> Select students and assign them to a
                                                class/section
                                            </div>

                                            <button type="button" class="btn btn-success btn-block btn-sm"
                                                onclick="assignSelectedStudents()" id="btn_assign">
                                                <i class="fa fa-check"></i> Assign Selected Students
                                            </button>

                                            <button type="button" class="btn btn-default btn-block btn-sm"
                                                style="margin-top: 8px;" onclick="selectAllStudents()">
                                                <i class="fa fa-check-square-o"></i> Select All
                                            </button>

                                            <button type="button" class="btn btn-default btn-block btn-sm"
                                                style="margin-top: 8px;" onclick="deselectAllStudents()">
                                                <i class="fa fa-square-o"></i> Deselect All
                                            </button>
                                        </div>

                                        <div id="actions_assigned" style="display: none;">
                                            <div class="alert alert-success"
                                                style="font-size: 11px; margin-bottom: 15px;">
                                                <i class="fa fa-check-circle"></i> Viewing assigned students
                                            </div>

                                            <button type="button" class="btn btn-danger btn-block btn-sm"
                                                onclick="removeSelectedStudents()" id="btn_remove">
                                                <i class="fa fa-trash-o"></i> Remove Selected
                                            </button>

                                            <button type="button" class="btn btn-default btn-block btn-sm"
                                                style="margin-top: 8px;" onclick="selectAllStudents()">
                                                <i class="fa fa-check-square-o"></i> Select All
                                            </button>

                                            <button type="button" class="btn btn-default btn-block btn-sm"
                                                style="margin-top: 8px;" onclick="deselectAllStudents()">
                                                <i class="fa fa-square-o"></i> Deselect All
                                            </button>

                                            <hr style="margin: 15px 0;">

                                            <button type="button" class="btn btn-info btn-block btn-sm"
                                                onclick="exportStudentList()">
                                                <i class="fa fa-download"></i> Export List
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
    </div>
</div>

<script>
    const SCHOOL_ID = <?= $schoolId ?>;
    const SESSION_ID = <?= $sessionId ?>;

    let currentStudents = [];
    let selectedStudents = [];
    let currentView = 'assigned';

    console.log('📚 Student Assignment Initialized');

    /**
     * Load sections for selected class
     */
    function loadSections() {
        const classId = $('#filter_class').val();

        if (!classId) {
            $('#filter_section').html('<option value="">All Sections</option>');
            return;
        }

        $.ajax({
            url: `index.php?r=academic/sections&json=1&class_id=${classId}`,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                let options = '<option value="">All Sections</option>';
                if (response.success && response.data) {
                    response.data.forEach(section => {
                        options += `<option value="${section.id}">${section.section_name}</option>`;
                    });
                }
                $('#filter_section').html(options);
            },
            error: function() {
                console.error('Failed to load sections');
            }
        });
    }

    /**
     * Change view
     */
    function changeView() {
        currentView = $('#filter_view').val();
        selectedStudents = [];

        if (currentView === 'assigned') {
            $('#actions_assigned').show();
            $('#actions_unassigned').hide();
            $('#students_title').text('Assigned Students');
        } else {
            $('#actions_assigned').hide();
            $('#actions_unassigned').show();
            $('#students_title').text('Unassigned Students');
        }

        // Clear display
        $('#students_display').html(`
        <div class="empty-state">
            <i class="fa fa-hand-o-right"></i>
            <h4>Click Load Students</h4>
            <p>Apply filters and load students</p>
        </div>
    `);
    }

    /**
     * Load students based on filters
     */
    function loadStudents() {
        const classId = $('#filter_class').val();
        const sectionId = $('#filter_section').val();

        if (currentView === 'assigned' && !classId) {
            Swal.fire('Error', 'Please select a class first', 'warning');
            return;
        }

        selectedStudents = [];
        updateStats();

        $('#students_display').html(
            '<div class="text-center" style="padding: 40px;"><i class="fa fa-spinner fa-spin fa-3x"></i><p>Loading...</p></div>'
        );

        const url = currentView === 'assigned' ?
            `index.php?r=academic/assign-students&action=get_assigned_students&class_id=${classId}&section_id=${sectionId}` :
            `index.php?r=academic/assign-students&action=get_unassigned_students`;

        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    currentStudents = response.data;
                    renderStudents(response.data);
                } else {
                    $('#students_display').html(`
                    <div class="empty-state">
                        <i class="fa fa-exclamation-triangle"></i>
                        <h4>Error</h4>
                        <p>${response.message}</p>
                    </div>
                `);
                }
            },
            error: function() {
                $('#students_display').html(`
                <div class="empty-state">
                    <i class="fa fa-exclamation-triangle"></i>
                    <h4>Failed to Load</h4>
                    <p>Please try again</p>
                </div>
            `);
            }
        });
    }

    /**
     * Render students
     */
    function renderStudents(students) {
        if (students.length === 0) {
            $('#students_display').html(`
            <div class="empty-state">
                <i class="fa fa-inbox"></i>
                <h4>No Students Found</h4>
                <p>${currentView === 'assigned' ? 'No students assigned to this class/section' : 'All students are already assigned'}</p>
            </div>
        `);
            $('#student_count').text('0 Students');
            return;
        }

        let html = '<div class="student-list-container">';
        html += '<table class="students-table table table-striped table-bordered">';
        html += '<thead><tr>';
        html += '<th style="width: 40px; text-align: center;"><input type="checkbox" id="select_all_checkbox" onchange="toggleSelectAll()"></th>';
        html += '<th style="width: 50px;">#</th>';
        html += '<th>Student Name</th>';
        html += '<th>Admission No</th>';
        html += '<th>Roll No</th>';

        if (currentView === 'assigned') {
            html += '<th>Class/Section</th>';
            html += '<th style="width: 100px;">Actions</th>';
        } else {
            html += '<th>Email</th>';
        }

        html += '</tr></thead><tbody>';

        students.forEach((student, index) => {
            const fullName = `${student.first_name} ${student.last_name}`;
            const studentId = student.student_id;

            html += `
            <tr data-student-id="${studentId}" onclick="toggleStudentRow('${studentId}')">
                <td style="text-align: center;" onclick="event.stopPropagation();">
                    <input type="checkbox" class="student-checkbox" value="${studentId}" onchange="updateRowSelection('${studentId}')">
                </td>
                <td>${index + 1}</td>
                <td>
                    <strong>${fullName}</strong>
                </td>
                <td>${student.admission_no || '-'}</td>
                <td>${student.roll_number || '-'}</td>
        `;

            if (currentView === 'assigned') {
                html += `
                <td>
                    <span class="label label-success" style="font-size: 10px;">
                        <i class="fa fa-building"></i> ${student.class_name || '-'}
                    </span>
                    ${student.section_name ? `
                        <span class="label label-info" style="font-size: 10px; margin-left: 4px;">
                            <i class="fa fa-th"></i> ${student.section_name}
                        </span>
                    ` : ''}
                </td>
                <td style="text-align: center;">
                    <button type="button" class="btn btn-xs btn-danger" onclick="event.stopPropagation(); removeStudent('${studentId}', '${fullName}')">
                        <i class="fa fa-trash-o"></i>
                    </button>
                </td>
            `;
            } else {
                html += `<td>${student.email || '-'}</td>`;
            }

            html += '</tr>';
        });

        html += '</tbody></table></div>';

        $('#students_display').html(html);
        $('#student_count').text(`${students.length} Students`);
        $('#stat_total').text(students.length);
    }

    /**
     * Toggle student row selection
     */
    function toggleStudentRow(studentId) {
        const checkbox = $(`.student-checkbox[value="${studentId}"]`);
        checkbox.prop('checked', !checkbox.prop('checked'));
        updateRowSelection(studentId);
    }

    /**
     * Update row selection when checkbox changes
     */
    function updateRowSelection(studentId) {
        const checkbox = $(`.student-checkbox[value="${studentId}"]`);
        const row = $(`tr[data-student-id="${studentId}"]`);
        const isChecked = checkbox.prop('checked');

        if (isChecked) {
            if (!selectedStudents.includes(studentId)) {
                selectedStudents.push(studentId);
            }
            row.addClass('selected');
        } else {
            const index = selectedStudents.indexOf(studentId);
            if (index > -1) {
                selectedStudents.splice(index, 1);
            }
            row.removeClass('selected');
        }

        updateStats();
        updateSelectAllCheckbox();
    }

    /**
     * Toggle select all checkbox
     */
    function toggleSelectAll() {
        const isChecked = $('#select_all_checkbox').prop('checked');

        if (isChecked) {
            selectAllStudents();
        } else {
            deselectAllStudents();
        }
    }

    /**
     * Update select all checkbox state
     */
    function updateSelectAllCheckbox() {
        const totalCheckboxes = $('.student-checkbox').length;
        const checkedCheckboxes = $('.student-checkbox:checked').length;

        $('#select_all_checkbox').prop('checked', totalCheckboxes > 0 && checkedCheckboxes === totalCheckboxes);
    }

    /**
     * Select all students
     */
    function selectAllStudents() {
        selectedStudents = currentStudents.map(s => s.student_id);
        $('.student-checkbox').prop('checked', true);
        $('tr[data-student-id]').addClass('selected');
        $('#select_all_checkbox').prop('checked', true);
        updateStats();
    }

    /**
     * Deselect all students
     */
    function deselectAllStudents() {
        selectedStudents = [];
        $('.student-checkbox').prop('checked', false);
        $('tr[data-student-id]').removeClass('selected');
        $('#select_all_checkbox').prop('checked', false);
        updateStats();
    }

    /**
     * Update stats
     */
    function updateStats() {
        $('#stat_selected').text(selectedStudents.length);

        // Update assign button
        const btnAssign = $('#btn_assign');
        if (btnAssign.length > 0) {
            if (selectedStudents.length > 0) {
                btnAssign.prop('disabled', false);
                btnAssign.html(`<i class="fa fa-check"></i> Assign ${selectedStudents.length} Student(s)`);
            } else {
                btnAssign.prop('disabled', false);
                btnAssign.html('<i class="fa fa-check"></i> Assign Selected Students');
            }
        }

        // Update remove button
        const btnRemove = $('#btn_remove');
        if (btnRemove.length > 0) {
            if (selectedStudents.length > 0) {
                btnRemove.prop('disabled', false);
                btnRemove.html(`<i class="fa fa-trash-o"></i> Remove ${selectedStudents.length} Student(s)`);
            } else {
                btnRemove.prop('disabled', false);
                btnRemove.html('<i class="fa fa-trash-o"></i> Remove Selected');
            }
        }
    }

    /**
     * Filter students
     */
    function filterStudents() {
        const searchText = $('#search_student').val().toLowerCase();
        let visibleCount = 0;

        $('.students-table tbody tr[data-student-id]').each(function() {
            const text = $(this).text().toLowerCase();
            if (text.includes(searchText)) {
                $(this).show();
                visibleCount++;
            } else {
                $(this).hide();
            }
        });

        $('#student_count').text(`${visibleCount} Students`);
    }

    /**
     * Assign selected students
     */
    function assignSelectedStudents() {
        if (selectedStudents.length === 0) {
            Swal.fire('Error', 'Please select at least one student', 'warning');
            return;
        }

        const classId = $('#filter_class').val();
        const sectionId = $('#filter_section').val();

        if (!classId) {
            Swal.fire('Error', 'Please select a class', 'warning');
            return;
        }

        const className = $('#filter_class option:selected').text();
        const sectionName = sectionId ? $('#filter_section option:selected').text() : 'All Sections';

        Swal.fire({
            title: 'Confirm Assignment',
            html: `
            <div style="text-align: left;">
                <p>Assign <strong>${selectedStudents.length}</strong> student(s) to:</p>
                <div style="background: #E8F5E9; padding: 10px; border-radius: 4px; margin: 10px 0;">
                    <div><i class="fa fa-building"></i> <strong>Class:</strong> ${className}</div>
                    <div style="margin-top: 5px;"><i class="fa fa-th"></i> <strong>Section:</strong> ${sectionName}</div>
                </div>
            </div>
        `,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: '<i class="fa fa-check"></i> Yes, Assign',
            cancelButtonText: '<i class="fa fa-times"></i> Cancel',
            confirmButtonColor: '#87B87F'
        }).then((result) => {
            if (result.isConfirmed) {
                performAssignment(classId, sectionId);
            }
        });
    }

    /**
     * Perform assignment
     */
    function performAssignment(classId, sectionId) {
        $.ajax({
            url: 'index.php?r=academic/assign-students',
            type: 'POST',
            data: {
                action: 'assign_students',
                class_id: classId,
                section_id: sectionId || '',
                student_ids: selectedStudents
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
                        loadStudents();
                        selectedStudents = [];
                        updateStats();
                    });
                } else {
                    Swal.fire('Error', response.message, 'error');
                }
            },
            error: function() {
                Swal.fire('Error', 'Failed to assign students', 'error');
            }
        });
    }

    /**
     * Remove student from class
     */
    function removeStudent(studentId, studentName) {
        Swal.fire({
            title: 'Remove Student?',
            html: `Remove <strong>${studentName}</strong> from this class?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: '<i class="fa fa-trash-o"></i> Yes, Remove',
            cancelButtonText: '<i class="fa fa-times"></i> Cancel',
            confirmButtonColor: '#d15b47'
        }).then((result) => {
            if (result.isConfirmed) {
                performRemoval([studentId]);
            }
        });
    }

    /**
     * Remove multiple selected students
     */
    function removeSelectedStudents() {
        if (selectedStudents.length === 0) {
            Swal.fire('Error', 'Please select at least one student', 'warning');
            return;
        }

        Swal.fire({
            title: 'Remove Students?',
            html: `Remove <strong>${selectedStudents.length}</strong> student(s) from their class/section?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: '<i class="fa fa-trash-o"></i> Yes, Remove',
            cancelButtonText: '<i class="fa fa-times"></i> Cancel',
            confirmButtonColor: '#d15b47'
        }).then((result) => {
            if (result.isConfirmed) {
                performRemoval(selectedStudents);
            }
        });
    }

    /**
     * Perform removal (single or multiple)
     */
    function performRemoval(studentIds) {
        // Show progress for multiple
        if (studentIds.length > 1) {
            Swal.fire({
                title: 'Processing...',
                html: `Removing ${studentIds.length} student(s)...`,
                allowOutsideClick: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
        }

        // Remove each student
        let completed = 0;
        let failed = 0;

        studentIds.forEach((studentId, index) => {
            $.ajax({
                url: 'index.php?r=academic/assign-students',
                type: 'POST',
                data: {
                    action: 'remove_student',
                    student_id: studentId
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        completed++;
                    } else {
                        failed++;
                    }

                    // Check if all done
                    if (completed + failed === studentIds.length) {
                        finishRemoval(completed, failed);
                    }
                },
                error: function() {
                    failed++;
                    if (completed + failed === studentIds.length) {
                        finishRemoval(completed, failed);
                    }
                }
            });
        });
    }

    /**
     * Finish removal process
     */
    function finishRemoval(completed, failed) {
        if (failed === 0) {
            Swal.fire({
                icon: 'success',
                title: 'Removed!',
                text: `${completed} student(s) removed successfully`,
                timer: 2000,
                showConfirmButton: false
            }).then(() => {
                selectedStudents = [];
                loadStudents();
                updateStats();
            });
        } else {
            Swal.fire({
                icon: 'warning',
                title: 'Partial Success',
                html: `<strong>${completed}</strong> removed, <strong>${failed}</strong> failed`,
                confirmButtonText: 'OK'
            }).then(() => {
                selectedStudents = [];
                loadStudents();
                updateStats();
            });
        }
    }

    /**
     * Export student list
     */
    function exportStudentList() {
        Swal.fire('Coming Soon', 'Export functionality will be available soon', 'info');
    }

    // Initialize
    changeView();
</script>