<div class="well well-sm" id="bulkActionsPanel"
    style="margin-bottom: 2px;padding: 2px; display: <?= (count($staff_list) > 0) ? '' : 'none' ?>;">
    <div class="row" style="height: 31px;">
        <div class="col-md-8">
            <div class="form-group">
                <label for="exampleInputEmail1">Set attendance for all as &nbsp;</label>
                <div class="radio radio-info radio-inline" style="margin-top: 0px;">
                    <input type="radio" name="attendencetype" class="default_radio" value="radio_1" id="attendencetype1"
                        onclick="setAttendanceForAll('present')">
                    <label for="attendencetype1">
                        Present
                    </label>
                </div>
                <div class="radio radio-info radio-inline">
                    <input type="radio" name="attendencetype" class="default_radio" value="radio_2" id="attendencetype2"
                        onclick="setAttendanceForAll('late')">
                    <label for="attendencetype2">
                        Late
                    </label>
                </div>
                <div class="radio radio-info radio-inline">
                    <input type="radio" name="attendencetype" class="default_radio" value="radio_3" id="attendencetype3"
                        onclick="setAttendanceForAll('absent')">
                    <label for="attendencetype3">
                        Absent
                    </label>
                </div>
                <div class="radio radio-info radio-inline">
                    <input type="radio" name="attendencetype" class="default_radio" value="radio_4" id="attendencetype4"
                        onclick="setAttendanceForAll('half_day')">
                    <label for="attendencetype4">
                        Half Day
                    </label>
                </div>
                <div class="radio radio-info radio-inline">
                    <input type="radio" name="attendencetype" class="default_radio" value="radio_5" id="attendencetype5"
                        onclick="setAttendanceForAll('holiday')">
                    <label for="attendencetype5">
                        Holiday
                    </label>
                </div>
            </div>
        </div>
        <?php if ($can['can_edit'] == 1): ?>
            <div class="col-md-4">
                <div class="nav-search" id="nav-search">
                    <button type="button" class="btn btn-default btn-round btn-sm btn-white" id="saveAttendanceBtn"
                        onclick="saveAttendance()">
                        Save Attendance
                    </button>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
<div class="well well-sm" style="margin-bottom: 2px;padding: 2px;">
</div>

<div id="attendanceTableContainer">
    <?php if (count($staff_list) > 0): ?>
        <form action="index.php?r=humanresource/attendance" method="post" id="attendanceForm">
            <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>">
            <input type="hidden" name="date" id="form_date" value="<?= $date ?>" />
            <input type="hidden" name="save_data" value="true">
            <input type="hidden" name="user_role" id="form_user_role" value="<?= $filter['user_role'] ?? '' ?>" />
            <input type="hidden" name="department_id" id="form_department_id"
                value="<?= $filter['department_id'] ?? '' ?>" />
            <table class="table table-bordered no_items">
                <thead>
                    <tr role="row">
                        <th width="3%">#</th>
                        <th width="12%">Name</th>
                        <th width="10%">Department</th>
                        <th width="8%">Joining Date</th>
                        <th width="25%">Attendance</th>
                        <th width="8%">Check-In</th>
                        <th width="8%">Check-Out</th>
                        <th width="18%">Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $index = 1;
                    foreach ($staff_list as $staff):
                        $staff_id = $staff['staff_id'];
                        $name = $staff['staff_name'];
                        $department_name = $staff['department_name'] ?? 'N/A';
                        $joining = $staff['doj'] ?? '';
                        $type = $staff['attendance_type'] ?? 'present';
                        $attendance_id = $staff['attendance_id'] ?? null;
                        $check_in = $staff['check_in_time'] ?? '';
                        $check_out = $staff['check_out_time'] ?? '';
                        $comments = $staff['comments'] ?? '';
                    ?>
                        <tr>
                            <td class="center"><?= $index ?></td>
                            <td>
                                <a href="index.php?r=humanresource/staff_profile&id=<?= $staff_id ?>">
                                    <?= htmlspecialchars($name) ?>
                                </a>
                            </td>
                            <td><?= htmlspecialchars($department_name) ?></td>
                            <td><?= $joining ?></td>
                            <td>
                                <input type="hidden" name="staff_id<?= $index ?>" value="<?= $staff_id ?>">
                                <input type="hidden" name="attendencetype<?= $index ?>" id="attendencetype<?= $index ?>"
                                    value="<?= $type ?>">
                                <?php if ($attendance_id): ?>
                                    <input type="hidden" name="attendance_id<?= $index ?>" value="<?= $attendance_id ?>">
                                <?php endif; ?>

                                <?php
                                $attendance_types = [
                                    'present' => ['label' => 'Present', 'class' => 'btn-success'],
                                    'absent' => ['label' => 'Absent', 'class' => 'btn-danger'],
                                    'late' => ['label' => 'Late', 'class' => 'btn-warning'],
                                    'half_day' => ['label' => 'Half Day', 'class' => 'btn-info'],
                                    'holiday' => ['label' => 'Holiday', 'class' => 'btn-default']
                                ];
                                $current_type = $attendance_types[$type] ?? $attendance_types['present'];
                                ?>
                                <button type="button" class="btn btn-sm attendance-toggle <?= $current_type['class'] ?>"
                                    id="attendanceBtn<?= $index ?>" onclick="toggleAttendance(<?= $index ?>)"
                                    style="min-width: 100px; cursor: pointer;">
                                    <?= $current_type['label'] ?>
                                </button>
                            </td>
                            <td>
                                <input type="time" name="check_in_time<?= $index ?>" id="check_in_time<?= $index ?>"
                                    class="form-control time-input" style="height: 30px; width: 100%;" value="<?= $check_in ?>"
                                    placeholder="HH:MM" />
                            </td>
                            <td>
                                <input type="time" name="check_out_time<?= $index ?>" id="check_out_time<?= $index ?>"
                                    class="form-control time-input" style="height: 30px; width: 100%;" value="<?= $check_out ?>"
                                    placeholder="HH:MM" />
                            </td>
                            <td>
                                <input type="text" name="comments<?= $index ?>" id="commentsInput<?= $index ?>"
                                    class="form-control" style="height: 30px; width: 100%;"
                                    value="<?= htmlspecialchars($comments) ?>" placeholder="Enter remarks..." />
                            </td>
                        </tr>
                    <?php $index++;
                    endforeach; ?>
                    <input type="hidden" name="total" value="<?= ($index - 1) ?>" />
                </tbody>
            </table>
        </form>
    <?php else: ?>
        <?php include('nothingfound.php'); ?>
    <?php endif; ?>
</div>

<style>
    .attendance-toggle {
        transition: all 0.3s ease;
        font-weight: 500;
    }

    .attendance-toggle:hover {
        opacity: 0.8;
        transform: scale(1.05);
    }

    .time-input:disabled {
        background-color: #f5f5f5;
        cursor: not-allowed;
    }
</style>