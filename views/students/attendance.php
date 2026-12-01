<?php

use yii\helpers\Html;

?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
@media (max-width: 768px) {
    .filter-panel .row>div {
        margin-bottom: 10px;
    }

    .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .table {
        font-size: 12px;
    }

    .table th,
    .table td {
        padding: 6px 4px;
        white-space: nowrap;
    }

    .radio-inline {
        display: block;
        margin: 5px 0;
    }

    .widget-toolbar {
        margin-top: 10px;
    }

    .widget-toolbar button {
        width: 100%;
    }
}
</style>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Students</a>
                </li>

                <li class="active">Mark Attendance</li>
            </ul>
        </div>

        <div class="page-content">
            <form id="filterForm">
                <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />
                <fieldset>
                    <div class="row">
                        <div class="col-md-2 col-sm-6 col-xs-12">
                            <label>Admission No</label>
                            <input type="text" class="form-control" name="admission_no" id="admission_no_input"
                                placeholder="Enter Admission No" value="<?= htmlspecialchars($admission_no ?? '') ?>" />
                        </div>
                        <div class="col-md-2 col-sm-6 col-xs-12">
                            <label>Roll Number</label>
                            <input type="text" class="form-control" name="roll_no" id="roll_no_input"
                                placeholder="Enter Roll Number" value="<?= htmlspecialchars($roll_no ?? '') ?>" />
                        </div>
                        <div class="col-md-2 col-sm-6 col-xs-12">
                            <label>Class</label>
                            <select class="chosen-select" data-placeholder="Class" name="class" id="class_select">
                                <option value="">Select Class</option>
                                <?php foreach ($classes as $classItem): ?>
                                <option value="<?= htmlspecialchars($classItem['id']) ?>"
                                    <?= (!is_array($class) && $class == $classItem['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($classItem['class_name']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-2 col-sm-6 col-xs-12">
                            <label>Section</label>
                            <select class="chosen-select" data-placeholder="Section" name="section" id="section_select">
                                <option value="">Select Section</option>
                                <?php foreach ($sections as $sectionItem): ?>
                                <option value="<?= htmlspecialchars($sectionItem['id']) ?>"
                                    <?= (!is_array($section) && $section == $sectionItem['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($sectionItem['section_name']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2 col-sm-6 col-xs-12">
                            <label>Attendance Date</label>
                            <input type="date" class="form-control" name="attendance_date" id="attendance_date_input"
                                value="<?= htmlspecialchars($attendance_date ?? date('Y-m-d')) ?>" />
                        </div>
                        <div class="col-md-2 col-sm-4 col-xs-6">
                            <label style="color: transparent">Search</label>
                            <button type="button" class="btn btn-purple btn-sm" onclick="performSearch();"
                                style="width: 100%;">
                                <span class="ace-icon fa fa-search icon-on-right bigger-110"></span>
                                Search
                            </button>
                        </div>
                    </div>
                </fieldset>
            </form>
            <div class="hr hr-18 dotted hr-double"></div>

            <div class="row">
                <div class="col-xs-12">
                    <div style="position: relative;">
                        <!-- Table Overlay with Spinner -->
                        <div id="table-spinner"
                            style="display: none; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(255, 255, 255, 0.8); z-index: 10; text-align: center; padding-top: 150px;">
                            <i class="ace-icon fa fa-spinner fa-spin blue" style="font-size: 48px;"></i>
                        </div>

                        <div id="attendanceTableContainer">
                            <?php
                            // $this->renderPartial('_attendance_table', [
                            //     'students' => $students,
                            //     'existingAttendance' => $existingAttendance,
                            //     'attendance_date' => $attendance_date,
                            //     'can' => $can
                            // ]);
                            ?>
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

    // Don't load on initial page load since table is already rendered
    // performSearch() will be called when filters change
});

function performSearch() {
    showSpinner();

    const params = {
        admission_no: $('#admission_no_input').val(),
        roll_no: $('#roll_no_input').val(),
        name: $('#name_input').val(),
        class: $('#class_select').val(),
        section: $('#section_select').val(),
        attendance_date: $('#attendance_date_input').val(),
        ajax: '1'
    };

    $.ajax({
        url: 'index.php?r=students/attendance',
        type: 'GET',
        data: params,
        dataType: 'json',
        success: function(response) {
            if (response.success && response.tableBody) {
                $('#attendanceTableContainer').html(response.tableBody);
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to load students'
                });
            }
            hideSpinner();
        },
        error: function(xhr, status, error) {
            hideSpinner();
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Failed to load students: ' + error
            });
        }
    });
}

function resetFilters() {
    $('#admission_no_input').val('');
    $('#roll_no_input').val('');
    $('#name_input').val('');
    $('#class_select').val('').trigger('chosen:updated');
    $('#section_select').val('').trigger('chosen:updated');
    $('#attendance_date_input').val('<?= date('Y-m-d') ?>');
    performSearch();
}

function showSpinner() {
    $('#table-spinner').show();
}

function hideSpinner() {
    $('#table-spinner').hide();
}
</script>