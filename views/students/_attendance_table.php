<?php

use yii\helpers\Html;

if (count($students) < 1): ?>
    <div class="alert alert-info text-center">
        <i class="ace-icon fa fa-info-circle fa-3x" style="color: #6FB3E0;"></i>
        <h4 style="margin-top: 15px;">No Students Found</h4>
        <p>No students found matching the selected filters.</p>
    </div>
<?php else: ?>
    <div class="widget-box">
        <div class="widget-header widget-header-flat">
            <h4 class="widget-title">
                <i class="ace-icon fa fa-check-square-o"></i>
                Mark Attendance - <?= date('F d, Y', strtotime($attendance_date)) ?>
            </h4>
            <?php if ($can['can_edit'] == 1): ?>
                <div class="widget-toolbar">
                    <button type="button" class="btn btn-success btn-sm" onclick="saveAttendance()">
                        <i class="ace-icon fa fa-save"></i>
                        Save Attendance
                    </button>
                </div>
            <?php endif; ?>
        </div>
        <div class="widget-body">
            <div class="widget-main padding-12">
                <!-- Bulk Actions Panel -->
                <div class="well well-sm" id="bulkActionsPanel" style="margin-bottom: 15px; padding: 10px;">
                    <div class="row">
                        <div class="col-md-8">
                            <label>Set attendance for all as:</label>
                            <div class="radio radio-info radio-inline" style="margin-top: 5px;">
                                <input type="radio" name="attendencetype" class="default_radio" value="present"
                                    id="attendencetype1" onclick="setAttendanceForAll('present')">
                                <label for="attendencetype1">Present</label>
                            </div>
                            <div class="radio radio-info radio-inline">
                                <input type="radio" name="attendencetype" class="default_radio" value="late"
                                    id="attendencetype2" onclick="setAttendanceForAll('late')">
                                <label for="attendencetype2">Late</label>
                            </div>
                            <div class="radio radio-info radio-inline">
                                <input type="radio" name="attendencetype" class="default_radio" value="absent"
                                    id="attendencetype3" onclick="setAttendanceForAll('absent')">
                                <label for="attendencetype3">Absent</label>
                            </div>
                            <div class="radio radio-info radio-inline">
                                <input type="radio" name="attendencetype" class="default_radio" value="half_day"
                                    id="attendencetype4" onclick="setAttendanceForAll('half_day')">
                                <label for="attendencetype4">Half Day</label>
                            </div>
                        </div>
                    </div>
                </div>

                <form id="attendanceForm">
                    <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>">
                    <input type="hidden" name="attendance_date" id="form_attendance_date" value="<?= $attendance_date ?>">

                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th width="5%">#</th>
                                    <th width="10%">Admission No</th>
                                    <th width="15%">Student Name</th>
                                    <th width="8%">Roll No</th>
                                    <th width="12%">Class</th>
                                    <th width="35%">Attendance</th>
                                    <th width="15%">Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $index = 1;
                                foreach ($students as $student):
                                    $student_id = $student['student_id'];
                                    $existing = $existingAttendance[$student_id] ?? null;
                                    $currentStatus = $existing['status'] ?? 'present';
                                ?>
                                    <tr>
                                        <td class="center"><?= $index++ ?></td>
                                        <td><?= Html::encode($student['admission_no']) ?></td>
                                        <td><?= Html::encode($student['std_name']) ?></td>
                                        <td><?= Html::encode($student['roll_no']) ?></td>
                                        <td><?= Html::encode($student['class_name']) ?>
                                            (<?= Html::encode($student['section_name']) ?>)</td>
                                        <td>
                                            <div class="radio radio-info radio-inline" style="margin-top: 0;">
                                                <input type="radio" name="attendance[<?= $student_id ?>]" value="present"
                                                    id="att_<?= $student_id ?>_present"
                                                    <?= $currentStatus == 'present' ? 'checked' : '' ?>>
                                                <label for="att_<?= $student_id ?>_present"
                                                    style="color: #87B87F;">Present</label>
                                            </div>
                                            <div class="radio radio-info radio-inline">
                                                <input type="radio" name="attendance[<?= $student_id ?>]" value="late"
                                                    id="att_<?= $student_id ?>_late"
                                                    <?= $currentStatus == 'late' ? 'checked' : '' ?>>
                                                <label for="att_<?= $student_id ?>_late" style="color: #f39c12;">Late</label>
                                            </div>
                                            <div class="radio radio-info radio-inline">
                                                <input type="radio" name="attendance[<?= $student_id ?>]" value="absent"
                                                    id="att_<?= $student_id ?>_absent"
                                                    <?= $currentStatus == 'absent' ? 'checked' : '' ?>>
                                                <label for="att_<?= $student_id ?>_absent"
                                                    style="color: #d15b47;">Absent</label>
                                            </div>
                                            <div class="radio radio-info radio-inline">
                                                <input type="radio" name="attendance[<?= $student_id ?>]" value="half_day"
                                                    id="att_<?= $student_id ?>_half_day"
                                                    <?= $currentStatus == 'half_day' ? 'checked' : '' ?>>
                                                <label for="att_<?= $student_id ?>_half_day" style="color: #6c757d;">Half
                                                    Day</label>
                                            </div>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control input-sm" name="remarks[<?= $student_id ?>]"
                                                placeholder="Remarks" value="<?= Html::encode($existing['remarks'] ?? '') ?>">
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endif; ?>

<script>
    function setAttendanceForAll(status) {
        $('input[type="radio"][name^="attendance["]').each(function() {
            if ($(this).val() === status) {
                $(this).prop('checked', true);
            }
        });
    }

    function saveAttendance() {
        const formData = $('#attendanceForm').serialize();
        const attendanceDate = $('#form_attendance_date').val();

        if (!attendanceDate) {
            Swal.fire({
                icon: 'warning',
                title: 'Date Required',
                text: 'Please select an attendance date'
            });
            return;
        }

        Swal.fire({
            title: 'Saving Attendance...',
            text: 'Please wait',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        $.ajax({
            url: 'index.php?r=students/save-attendance',
            type: 'POST',
            data: formData + '&attendance_date=' + attendanceDate,
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.message || 'Attendance saved successfully',
                        timer: 2000,
                        showConfirmButton: false
                    });
                    // Reload the table to show updated attendance
                    setTimeout(function() {
                        performSearch();
                    }, 500);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: response.message || 'Failed to save attendance'
                    });
                }
            },
            error: function(xhr, status, error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to save attendance: ' + error
                });
            }
        });
    }
</script>