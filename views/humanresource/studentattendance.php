<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Human Resource</a>
                </li>
                <li class="active">Student Attendance</li>
            </ul>
        </div>
        <?php
        $selected_role = $filter['user_role'] ?? '';
        $date = $filter['date'] ?? date('Y-m-d');



        ?>
        <div class="page-content" style="padding: 0;">
            <div class="col-sm-16" style="padding: 0;">
                <div class="widget-header" style="padding: 0; display: flex;">
                    <form method="post" action="index.php?r=humanresource/studentattendance" style="display: contents;">
                        <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>">
                        <input type="hidden" name="incoming" value="true">

                        <?= Yii::$app->Component->ClassSectionFields1(); ?>
                        
                        <div class="widget-toolbar" style="padding: 8px 10px; width: 200px;">

                            <input class="form-control" value="<?= $date ?>" name="attendance_date" type="date"
                                data-date-format="dd-mm-yyyy" />
                        </div>

                        <input type="hidden" name="for" value="search" />

                        <div class="widget-toolbar" style="padding: 8px 10px; display:block">
                            <button type="submit" class="ace-icon fa fa-search icon-on-right bigger-110"
                                style="cursor: pointer; background: transparent; border: none;"></button>
                        </div>
                    </form>

                </div>
            </div>



            <div class="modal-body" style="padding: 5px">
                <div class="well well-sm"
                    style="margin-bottom: 2px;padding: 2px; display: <?= (count($students) > 0) ? '' : 'none' ?>;">
                    <div class="row" style="height: 31px;">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Set attendance for all as &nbsp;</label>
                                <div class="radio radio-info radio-inline" style="margin-top: 0px;">
                                    <input type="radio" name="attendencetype" class="default_radio" value="radio_1"
                                        id="attendencetype1" onclick="setAttendanceForAll('present')">
                                    <label for="attendencetype1">
                                        Present
                                    </label>
                                </div>
                                <div class="radio radio-info radio-inline">
                                    <input type="radio" name="attendencetype" class="default_radio" value="radio_2"
                                        id="attendencetype2" onclick="setAttendanceForAll('late')">
                                    <label for="attendencetype2">
                                        Late
                                    </label>
                                </div>
                                <div class="radio radio-info radio-inline">
                                    <input type="radio" name="attendencetype" class="default_radio" value="radio_3"
                                        id="attendencetype3" onclick="setAttendanceForAll('absent')">
                                    <label for="attendencetype3">
                                        Absent
                                    </label>
                                </div>
                                <div class="radio radio-info radio-inline">
                                    <input type="radio" name="attendencetype" class="default_radio" value="radio_4"
                                        id="attendencetype4" onclick="setAttendanceForAll('half_day')">
                                    <label for="attendencetype4">
                                        Half Day
                                    </label>
                                </div>
                                <div class="radio radio-info radio-inline">
                                    <input type="radio" name="attendencetype" class="default_radio" value="radio_5"
                                        id="attendencetype5" onclick="setAttendanceForAll('holiday')">
                                    <label for="attendencetype5">
                                        Holiday
                                    </label>
                                </div>


                            </div>


                        </div>
                        <?php if ($can['can_edit'] == 1): ?>
                        <div class="col-md-4">
                            <div class="nav-search" id="nav-search">
                                <button type="submit" class="btn btn-default btn-round btn-sm btn-white"
                                    form="attendanceForm">
                                    Save Attendance
                                </button>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="well well-sm" style="margin-bottom: 2px;padding: 2px;">
                </div>

                <form action="index.php?r=humanresource/studentattendance" method="post" id="attendanceForm">
                    <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>">
                    <input type="hidden" name="date" value="<?= $date ?>" />
                    <input type="hidden" name="save_data" value="true">
                    <input type="hidden" name="user_role" value="<?= $selected_role ?>">
                    <table class="table table-bordered">
                        <thead>
                            <tr role="row">
                                <th width="2%">#</th>
                                <th width="9%">Admission No</th>
                                <th width="6%">Roll No</th>
                                <th width="10%">Name </th>
                                <th width="5%">Gender </th>
                                <th width="40%">Attendance</th>
                                <th width="8%">Date</th>
                                <th width="15%">Note</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $index = 1;

                            if (count($students) > 0) {
                                foreach ($students as $staff):
                                    $student_id = $staff['student_id'];
                                    $admission_no = $staff['admission_no'];
                                    $roll_no = $staff['roll_no'];
                                    $name = $staff['std_name'];
                                    $gender = $staff['gender'];
                                    $attendance_id = $staff['attendance_id'] ?? '';
                                    $type = $staff['attendance_type'] ?? 'present';
                                    $comments = $staff['comments'] ?? '';
                                    $date = $staff['attendance_date'] ?? '';

                            ?>
                            <tr>
                                <td class="center"><?= $index ?></td>
                                <td><?= $admission_no ?></td>
                                <td><?= $roll_no ?></td>
                                <td>
                                    <a href="index.php?r=students/students_profile&id=<?= $student_id ?>">
                                        <?= $name ?>
                                    </a>
                                </td>
                                <td><?= $gender ?></td>
                                <td>
                                    <input type="hidden" name="student_id<?= $index ?>" value="<?= $student_id ?>">
                                    <input type="hidden" name="attendance_id<?= $index ?>"
                                        value="<?= $attendance_id ?>">

                                    <?php
                                            $attendance_types = [
                                                'present' => 'Present',
                                                'late' => 'Late',
                                                'absent' => 'Absent',
                                                'half_day' => 'Half Day',
                                                'holiday' => 'Holiday'
                                            ];
                                            foreach ($attendance_types as $value => $label):
                                            ?>

                                    <div class="radio radio-info radio-inline" style="margin-top: 0px;">
                                        <input type="radio" name="attendencetype<?= $index ?>" class="default_radio"
                                            value="<?= $value ?>" id="attendencetype<?= $index ?>_<?= $value ?>"
                                            <?php echo $type === $value ? 'checked' : ''; ?>>
                                        <label for="attendencetype<?= $index ?>_<?= $value ?>">
                                            <?= $label ?>
                                        </label>
                                    </div>

                                    <?php endforeach; ?>

                                </td>
                                <td><?= $date ?></td>
                                <td>
                                    <input type="text" name="comments<?= $index ?>" id="commentsInput<?= $index ?>"
                                        class="form-control" style="height: 25px; width: 100%;"
                                        value="<?= $comments ?>" />
                                </td>
                            </tr>
                            <?php $index++;
                                endforeach; ?>


                            <?php } else {
                                include('nothingfound.php');
                            } ?>
                            <input type="hidden" name="total" value="<?= ($index - 1) ?>" />
                        </tbody>
                    </table>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function setAttendanceForAll(attendanceType) {
    // Show confirmation dialog
    const confirmation = confirm(
        `Are you sure you want to set attendance for all staff as "${attendanceType.replace('_', ' ')}"?`);

    if (confirmation) {
        // If user confirms, proceed with updating the table
        const tableRows = document.querySelectorAll('tbody tr');

        tableRows.forEach((row, index) => {
            const radioButtons = row.querySelectorAll(`input[name="attendencetype${index + 1}"]`);

            radioButtons.forEach(radio => {
                if (radio.value === attendanceType) {
                    radio.checked = true;
                }
            });
        });
    }
}
</script>