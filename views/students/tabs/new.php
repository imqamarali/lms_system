<?php

use yii\helpers\Html;

$this->title = 'Employee Attendance';
$selectedYear = date('Y');
function getAttendanceStatusDetails($date, $attendanceData)
{
    // echo json_encode($attendanceData);exit;
    $inputMonthDay = date('m-d', strtotime($date));
    foreach ($attendanceData as $attendance) {
        $attendanceMonthDay = date('m-d', strtotime($attendance['date']));
        if ($attendanceMonthDay == $inputMonthDay) {
            return $attendance;
        }
    }
    return null;
}
?>

<div class="attendance-index">

    <div class="breadcrumbs ace-save-state" id="breadcrumbs">
        <ul class="breadcrumb">
            <li>
                <i class="ace-icon fa fa-home home-icon"></i>
                <a class="ajaxlink" href="<?php echo Yii::$app->urlManager->baseUrl; ?>/index.php?r=dashboard">Home</a>
            </li>
            <li>
                <a href="<?php echo Yii::$app->urlManager->baseUrl; ?>/index.php?r=" class="ajaxlink"></a>
            </li>
            <li class="active"><?= Html::encode($this->title) ?></li>
        </ul>
    </div>

    <div class="page-content">
        <div class="page-header">

            <h1>
                <?= Html::encode($this->title) ?>
                <small>
                    <i class="ace-icon fa fa-angle-double-right"></i>
                </small>
            </h1>

            <form action="index.php?r=attendance/" method="post" id="search">
                <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.js"></script>


                <?php
                $newdate_from = null;
                if (isset($_POST['deviceTime_from']) && !empty($_POST['deviceTime_from'])) {
                    $newdate_from = date('d-m-Y', strtotime($_POST['deviceTime_from']));
                }
                $newdate_to = null;
                if (isset($_POST['deviceTime_to']) && !empty($_POST['deviceTime_to'])) {
                    $newdate_to = date('d-m-Y', strtotime($_POST['deviceTime_to']));
                }
                $name = null;
                if (isset($_POST['name']) && !empty($_POST['name'])) {
                    $name = $_POST['name'];
                }
                $attendance_type = null;
                if (isset($_POST['attendance_type']) && !empty($_POST['attendance_type'])) {
                    $attendance_type = $_POST['attendance_type'];
                }
                ?>

                <div class="widget-toolbar" style="margin-top: -25px !important;">
                    <!-- The icon click will submit the form -->
                    <a href="javascript:void(0);" id="searchIcon"><i class="ace-icon fa fa-search"></i></a>
                </div>
                <div class="widget-toolbar" style="margin-top: -25px !important; width: 25%;">
                    <input type="text" name="name" id="name" placeholder="Employee Name" value="<?= $name ?>"
                        class="form-control" />
                </div>
                <div class="widget-toolbar" style="margin-top: -25px !important;">
                    <input type="text" name="deviceTime_to" value="<?php echo $newdate_to; ?>" id="id-date-picker-1"
                        placeholder="Select Date To" class="form-control date-picker" data-date-format="dd-mm-yyyy" />
                </div>
                <div class="widget-toolbar" style="margin-top: -25px !important;">
                    <input type="text" name="deviceTime_from" value="<?php echo $newdate_from; ?>" id="id-date-picker-1"
                        placeholder="Select Date From" class="form-control date-picker" data-date-format="dd-mm-yyyy" />
                </div>

                <div class="widget-toolbar" style="margin-top: -25px !important;">
                    <select name="attendance_type" id="attendance_type" class="form-control">
                        <option value="">Select State</option>
                        <option value="1" <?php echo ($attendance_type == '1') ? 'selected' : ''; ?>>Fingerprint
                        </option>
                        <option value="3" <?php echo ($attendance_type == '3') ? 'selected' : ''; ?>>Manual</option>
                    </select>
                </div>



            </form>

            <script>
                $('#searchIcon').on('click', function() {
                    $('#search').submit();
                });
            </script>



        </div>
        <div class="row">
            <div class="col-xs-12">
                <!-- PAGE CONTENT BEGINS -->

                <div class="widget-box ui-sortable-handle" id="widget-box-1">
                    <div class="widget-header widget-header-large">
                        <h4 class="widget-title"><?= Html::encode($this->title) ?></h4>

                        <?php if ($can['new'] == "1"): ?>
                            <div class="widget-toolbar">
                                <a id="downloadLink" class="" value="Export to xls" id="btnExport" onclick="exportF(this)"
                                    style="cursor: pointer"> Export to xls </a>
                            </div>

                            <div class="widget-toolbar">
                                <?php if (true) { ?>
                                    <a href="<?php echo Yii::$app->urlManager->baseUrl . '/attendance/gcc.php'; ?>"
                                        class="ajaxlink">Reload Attendance</a>
                                <?php } ?>
                                <input type="hidden" id="search_nav_link"
                                    value="<?php echo Yii::$app->urlManager->baseUrl; ?>/index.php?r=attendance/sidebarsummary">
                                <input type="hidden" id="tsort" name="tsort" value="">
                            </div>
                            <div class="widget-toolbar">
                                <a href="javascript:void(0);" class="addAttendanceBtn">Add Attendance</a>
                            </div>

                            <div class="widget-toolbar">
                                <a href="javascript:void(0);" data-toggle="modal" data-target="#addMasterAttendanceModal"
                                    class="ajaxlink">Add Master Attendance</a>
                            </div>
                        <?php endif; ?>

                        <div class="widget-toolbar"><a style="user-select: none;">
                                Last Loaded At: <strong><?php echo $last_loaded; ?></strong></a>
                        </div>
                        <div class="widget-toolbar"><a style="user-select: none;">
                                <select id="monthSelect" class="form-control" onchange="updateAttendanceTable()">
                                    <?php
                                    $selectedMonth = isset($_GET['selectedMonth']) ? (int)$_GET['selectedMonth'] : date('m');
                                    $selectedYear = isset($_GET['selectedYear']) ? (int)$_GET['selectedYear'] : date('Y');
                                    if ($selectedMonth < 1 || $selectedMonth > 12) {
                                        $selectedMonth = date('m');
                                    }
                                    if ($selectedYear < 1000 || $selectedYear > 9999) {
                                        $selectedYear = date('Y');
                                    }
                                    $numDaysInMonth = cal_days_in_month(CAL_GREGORIAN, $selectedMonth, $selectedYear);

                                    for ($month = 1; $month <= 12; $month++): ?>
                                        <option value="<?= $month ?>" <?= $month == $selectedMonth ? 'selected' : '' ?>>
                                            <?= date('F', strtotime("$selectedYear-$month-01")) ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                        </div>

                    </div>

                    <div class="widget-body">
                        <div class="widget-main no-padding">
                            <table class="table table-bordered">
                                <thead style="text-align: left; position: sticky; top: 0; z-index: 1;">
                                    <!--background-color: #f8f9fa;-->
                                    <tr>
                                        <th colspan="2"></th>
                                        <?php for ($day = 1; $day <= $numDaysInMonth; $day++): ?>
                                            <th colspan="2" style="text-align:center"><?= $day ?></th>
                                        <?php endfor; ?>
                                    </tr>
                                    <tr>
                                        <th rowpan="2">Employee Name</th>
                                        <th rowpan="2">Designation</th>
                                        <?php for ($day = 1; $day <= $numDaysInMonth; $day++): ?>
                                            <th>In</th>
                                            <th>Out</th>
                                        <?php endfor; ?>
                                    </tr>
                                </thead>
                                <tbody style="text-decoration: none;">
                                    <?php
                                    foreach ($attendance as $employee): ?>
                                        <tr>
                                            <td><?= $employee['name'] ?></td>
                                            <td><?= $employee['designation'] ?></td>

                                            <?php
                                            for ($day = 1; $day <= $numDaysInMonth; $day++):
                                                $date = str_pad($day, 2, '0', STR_PAD_LEFT);
                                                $formattedDate = "$selectedYear-$selectedMonth-$date";
                                                $details = getAttendanceStatusDetails($formattedDate, $employee['attendance']);
                                                if ($details):
                                                    // $status = ucfirst($details['status']); // Capitalize the status
                                                    // $color = '';

                                                    // Set color based on attendance status
                                                    // switch ($status):
                                                    //     case 'Present': $color = 'green'; break;
                                                    //     case 'Absent': $color = 'red'; break;
                                                    //     case 'Late': $color = 'orange'; break;
                                                    // endswitch;

                                                    $color1 = '';
                                                    $color2 = '';

                                                    $check_in = $details['checkIn'];
                                                    $check_out = $details['checkOut'];



                                                    $tooltip = "Comments: {$details['comments']} | Created At: {$details['deviceTime']}";
                                                    echo "<td style='text-align:center;'>$check_in</td>
                                                          <td style='text-align:center;'>$check_out</td>";
                                                else:
                                                    echo "<td style='text-align:center;'><span>-</span></td><td style='text-align:center;'><span>-</span></td>";
                                                endif;
                                            endfor; ?>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>




<div class="modal fade" id="fileImportModal" tabindex="-1" role="dialog" aria-labelledby="fileImportModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header"
                style="display: flex;justify-content: space-between;align-items: center;flex-wrap: nowrap;">
                <h4 class="modal-title mb-0" id="fileImportModalLabel">Import CSV File</h4>
                <span class="modal-date" style="font-size: 16px; color: #555;">
                    <a href="CSV Attendance.csv">Download Sample</a>
                </span>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>

            <div class="modal-body">
                <p>Please upload a CSV file. Make sure the file is formatted correctly with columns:</p>
                <ul>
                    <li>Column 1: Department</li>
                    <li>Column 2: Name</li>
                    <li>Column 3: Employee Id / Employee Code&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:red">*</span>
                    </li>
                    <li>Column 4:
                        Date/Time&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span
                            style="color:red">*</span> </li>
                    <li>Column 5: Location ID</li>
                    <li>Column 5: ID Number</li>
                    <li>Column 5: VerifyCode</li>
                    <li>Column 5: CardNo</li>
                </ul>
                <p>Note: These <span style="color:red">(*)</span> fields are required and must be place at Third (C) and
                    Fourth (D) Column.</p>
                <form action="index.php?r=attendance/index" method="post" enctype="multipart/form-data">

                    <input type="hidden" name="flag" value="-1" class="form-control"> <!-- For file -->
                    <div class="form-group">
                        <label for="file">Choose CSV File:</label>
                        <input type="file" id="file" name="file" accept=".csv" class="form-control" required>
                    </div>
                    <button type="submit" id="submitImport" class="btn btn-primary"
                        style="cursor: pointer;">Upload</button>
                </form>


            </div>
        </div>
    </div>
</div>
<!-- Add Attendance Modal -->
<div class="modal fade" id="addAttendanceModal" tabindex="-1" role="dialog" aria-labelledby="addAttendanceModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="addAttendanceModalLabel">Add Attendance</h4>
            </div>
            <div class="modal-body">
                <form action="index.php?r=attendance/index" method="post" id="addAttendanceForm">
                    <input type="hidden" name="flag" value="1" class="form-control">

                    <div class="form-group">
                        <label for="employee">Employee</label>
                        <select name="employee" id="employee" class="form-control" required>
                            <option value="">Select Employee</option>
                            <?php foreach ($employees as $employee): ?>
                                <option value="<?= $employee['emp_id']; ?>"><?= htmlspecialchars($employee['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Radio buttons for selecting Check-In or Check-Out -->
                    <div class="form-group">
                        <label>Attendance Type</label><br>
                        <label class="radio-inline">
                            <input type="radio" name="attendance_type" value="check_in" id="check_in" checked> Check-In
                        </label>
                        <label class="radio-inline">
                            <input type="radio" name="attendance_type" value="check_out" id="check_out"> Check-Out
                        </label>
                    </div>

                    <!-- DateTime Picker for Check-In/Check-Out -->
                    <div class="form-group" id="datetimepicker">
                        <label for="deviceTime">Check-In Date and Time</label>
                        <input type="datetime-local" name="deviceTime" id="deviceTime" class="form-control" required>
                    </div>

                    <!-- State Dropdown (Readonly) -->
                    <div class="form-group">
                        <label for="state">State</label>
                        <select name="state" id="state" class="form-control" readonly>
                            <option value="2" selected>Manual</option>
                        </select>
                    </div>

                    <!-- Modal Footer with Submit Button -->
                    <div class="modal-footer">
                        <button type="submit" form="addAttendanceForm" class="btn btn-primary">Save Attendance</button>
                    </div>
                </form>

                <script>
                    // JavaScript to toggle between Check-In and Check-Out datetime inputs
                    $(document).ready(function() {
                        $('input[name="attendance_type"]').on('change', function() {
                            var selectedType = $('input[name="attendance_type"]:checked').val();

                            // Show/Hide date-time picker based on selected type
                            if (selectedType == 'check_in') {
                                $('#datetimepicker label').text('Check-In Date and Time');
                            } else if (selectedType == 'check_out') {
                                $('#datetimepicker label').text('Check-Out Date and Time');
                            }
                        });
                    });
                </script>

            </div>
        </div>
    </div>
</div>

<style>
    .date-tag {
        background-color: #f0f0f0;
        padding: 5px 10px;
        border-radius: 5px;
        margin: 5px;
        display: inline-flex;
        align-items: center;
        justify-content: space-between;
        font-size: 14px;
        color: #333;
        border: 1px solid #ccc;
    }

    .date-tag:hover {
        background-color: #e0e0e0;
        cursor: pointer;
    }

    .date-tag button {
        border: none;
        background: transparent;
        color: #dc3545;
        font-size: 16px;
        cursor: pointer;
    }

    .date-tag button:hover {
        color: #bd2130;
    }
</style>

<div class="modal fade" id="addMasterAttendanceModal" tabindex="-1" role="dialog"
    aria-labelledby="addAttendanceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <!-- Use modal-sm for medium-sized modal -->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Add Attendance for Multiple Days</h4>
            </div>
            <div class="modal-body">
                <form action="index.php?r=attendance/index" method="post" id="attendanceForm">
                    <input type="hidden" name="flag" value="2" class="form-control">

                    <div class="form-group">
                        <label for="employee">Employee</label>
                        <select name="employee" id="employee" class="form-control" required>
                            <option value="">Select Employee</option>
                            <?php foreach ($employees as $employee): ?>
                                <option value="<?= $employee['emp_id']; ?>"><?= htmlspecialchars($employee['name']); //.' ' .  htmlspecialchars($employee['emp_id']); 
                                                                            ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Start Date and End Date Pickers -->
                    <div class="form-group">
                        <label for="startDate">Start Date</label>
                        <input type="text" id="startDate" class="form-control" placeholder="Select Start Date" readonly
                            required>
                    </div>

                    <div class="form-group">
                        <label for="endDate">End Date</label>
                        <input type="text" id="endDate" class="form-control" placeholder="Select End Date" readonly
                            required>
                    </div>

                    <!-- Display selected dates in a grid -->
                    <!--<div class="form-group">-->
                    <!--    <label>Selected Dates:</label>-->
                    <!--    <div id="selectedDatesGrid" class="d-flex flex-wrap mb-3">-->
                    <!-- Selected dates will appear here as tags -->
                    <!--    </div>-->
                    <!--</div>-->
                    <!-- Display selected dates in a grid -->
                    <div class="form-group" id="datedd" style="display: none">
                        <label>Selected Dates:</label>
                        <div class="widget-toolbar">
                            <input type="checkbox" id="check" value="1" class="form-control">
                        </div>
                        <div class="widget-toolbar" style="margin-right: 36px;">
                            Exclude Sunday:
                        </div>
                        <div id="selectedDatesGrid" class="d-flex flex-wrap mb-3">
                            <!-- Selected dates will appear here as tags -->
                        </div>
                    </div>

                    <!-- Time Inputs for Check-In and Check-Out -->
                    <div class="form-group" id="datetimepicker">
                        <label for="check_in_time">Check-In Time</label>
                        <!-- Set the default value to 10:00 AM -->
                        <input type="time" name="check_in_time" id="check_in_time" class="form-control" value="09:00"
                            required>
                    </div>

                    <div class="form-group" id="datetimepicker">
                        <label for="check_out_time">Check-Out Time</label>
                        <!-- Set the default value to 6:00 PM -->
                        <input type="time" name="check_out_time" id="check_out_time" class="form-control" value="18:00"
                            required>
                    </div>


                    <!-- State Dropdown (Readonly) -->
                    <div class="form-group">
                        <label for="state">State</label>
                        <select name="state" id="state" class="form-control" readonly>
                            <option value="3" selected>Manual</option>
                        </select>
                    </div>

                    <!-- Modal Footer with Submit Button -->
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Save Attendance</button>
                    </div>
                </form>

                <script>
                    $(document).ready(function() {
                        // Initialize start date and end date pickers
                        $('#startDate, #endDate').datepicker({
                            format: 'yyyy-mm-dd',
                            autoclose: true
                        });

                        var dateArray = [];

                        // When both dates are selected, calculate and display all dates in the range
                        $('#startDate, #endDate').on('changeDate', function() {
                            var startDate = $('#startDate').datepicker('getDate');
                            var endDate = $('#endDate').datepicker('getDate');

                            if (startDate && endDate && startDate <= endDate) {
                                $('#datedd').show();
                                dateArray = getDatesInRange(startDate, endDate);
                                displaySelectedDates(dateArray);
                            }
                        });

                        document.getElementById('check').addEventListener('change', function() {
                            var startDate = $('#startDate').datepicker('getDate');
                            var endDate = $('#endDate').datepicker('getDate');

                            if (startDate && endDate && startDate <= endDate) {
                                $('#datedd').show();
                                dateArray = getDatesInRange(startDate, endDate);
                                displaySelectedDates(dateArray);
                            }
                        });
                        // Function to calculate all dates between two dates
                        // function getDatesInRange(startDate, endDate) {
                        //     var dateArray = [];
                        //     var currentDate = new Date(startDate);

                        //     while (currentDate <= endDate) {
                        //         if (currentDate.getDay() !== 0) {
                        //             dateArray.push(new Date(currentDate)); // Add the date to the array
                        //         }
                        //         currentDate.setDate(currentDate.getDate() + 1);
                        //     }

                        //     return dateArray;
                        // }
                        // Function to calculate all dates between two dates
                        function getDatesInRange(startDate, endDate) {
                            var dateArray = [];
                            var currentDate = new Date(startDate);
                            var isChecked = $('#check').prop('checked');

                            while (currentDate <= endDate) {
                                if (isChecked) {
                                    if (currentDate.getDay() !== 0) {
                                        dateArray.push(new Date(currentDate)); // Add the date to the array
                                    }
                                    currentDate.setDate(currentDate.getDate() + 1);
                                } else {
                                    dateArray.push(new Date(currentDate));
                                    currentDate.setDate(currentDate.getDate() + 1);
                                }

                            }
                            return dateArray;
                        }

                        // Function to display selected dates in the grid
                        function displaySelectedDates(dates) {
                            $('#selectedDatesGrid').empty(); // Clear previous selections
                            dates.forEach(function(date) {
                                var dayName = date.toLocaleString('en-US', {
                                    weekday: 'long'
                                });
                                var displayText = `${date.toLocaleDateString()} (${dayName})`;

                                // Create grid item for each date
                                var gridItem = $(
                                        '<div class="date-tag m-1 p-2 bg-light border rounded" style="width: 197px"></div>'
                                    )
                                    .text(displayText)
                                    .append(
                                        '<button type="button" class="close remove-date" aria-hidden="true" style="font-size: 20px;">&times;</button>'
                                    )
                                    .data('date', date); // Store the date in the element's data
                                $('#selectedDatesGrid').append(gridItem);


                            });
                        }

                        // Remove selected date when "X" button is clicked
                        $('#selectedDatesGrid').on('click', '.remove-date', function() {
                            var dateToRemove = $(this).parent().data('date');
                            dateArray = dateArray.filter(function(date) {
                                return date.getTime() !== dateToRemove.getTime();
                            });
                            displaySelectedDates(dateArray);
                        });

                        // Before submitting, populate the hidden input with the selected dates
                        $('#attendanceForm').on('submit', function(e) {

                            const formattedDates = dateArray.map(date => {
                                const year = date.getFullYear();
                                const month = String(date.getMonth() + 1).padStart(2,
                                    '0'); // Add 1 because months are 0-indexed
                                const day = String(date.getDate()).padStart(2, '0');
                                return `${year}-${month}-${day}`;
                            });

                            var datesInput = $('<input>').attr({
                                type: 'text',
                                name: 'dates',
                                value: formattedDates.join(',')
                            });

                            $(this).append(datesInput);
                        });

                    });
                </script>


            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editAttendanceModal" tabindex="-1" role="dialog" aria-labelledby="editAttendanceModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="editAttendanceModalLabel">Edit Attendance</h4>
            </div>
            <div class="modal-body">
                <form action="index.php?r=attendance/index" method="post" id="editAttendanceForm">
                    <input type="hidden" name="flag" value="add_edit" class="form-control"><!--  for Add/Edit. -->
                    <input type="hidden" name="edit_attendance_id" id="edit_attendance_id" value="">

                    <input type="hidden" name="typee" id="typee" value=""><!--  for Logs. -->


                    <!-- Employee Selection (Readonly) -->
                    <div class="form-group">
                        <label for="edit_employee">Employee</label>
                        <select name="edit_employee" id="edit_employee" class="form-control" required>
                            <option value="">Select Employee</option>
                            <?php foreach ($employees as $employee): ?>
                                <option value="<?= $employee['emp_id']; ?>"><?= htmlspecialchars($employee['name']); //.' ' .  htmlspecialchars($employee['emp_id']); 
                                                                            ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group row">
                        <!-- Date (Readonly) -->
                        <div class="col-md-6">
                            <label for="edit_attendanceDate">Attendance Date</label>
                            <input type="text" name="edit_attendanceDate" id="edit_attendanceDate" class="form-control"
                                readonly required>
                        </div>

                        <!-- State Dropdown (Readonly) -->
                        <div class="col-md-6">
                            <label for="state">State</label>
                            <select name="edit_state" id="edit_state" class="form-control">
                                <option value="3" selected>Manual</option>
                            </select>
                        </div>
                    </div>

                    <!-- Radio buttons for Absent and Leave -->
                    <div class="form-group row">
                        <div class="col-md-6">
                            <div class="form-check">
                                <input type="radio" class="form-check-input" name="attendance_status" id="present"
                                    value="Present">
                                <label class="form-check-label"
                                    for="present">Present</label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                <input type="radio" class="form-check-input" name="attendance_status" id="absent"
                                    value="Absent">
                                <label class="form-check-label"
                                    for="absent">Absent</label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                <input type="radio" class="form-check-input" name="attendance_status" id="leave"
                                    value="Leave">
                                <label class="form-check-label" for="leave">Leave</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row">
                        <!-- Check-In Time -->
                        <div class="col-md-6">
                            <label for="edit_check_in_time">Check-In Time</label>
                            <input type="time" name="edit_check_in_time" id="edit_check_in_time" class="form-control"
                                value="09:00" required>
                        </div>

                        <!-- Check-Out Time -->
                        <div class="col-md-6">
                            <label for="edit_check_out_time">Check-Out Time</label>
                            <input type="time" name="edit_check_out_time" id="edit_check_out_time" class="form-control"
                                value="18:00">
                        </div>
                    </div>



                    <!-- Reason for Leave (only visible if Leave is selected) -->
                    <div class="form-group" id="leave_reason_group" style="display: none;">
                        <label for="leave_reason">Reason for Leave</label>
                        <textarea name="leave_reason" id="leave_reason" class="form-control" rows="3"></textarea>
                    </div>


                    <!-- Modal Footer with Submit Button -->
                    <div class="modal-footer">
                        <button type="submit" form="editAttendanceForm" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js" type="text/javascript"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

<script>
    // JavaScript to handle the visibility and disable behavior
    document.addEventListener('DOMContentLoaded', function() {
        const presentRadio = document.getElementById('present');
        const absentRadio = document.getElementById('absent');
        const leaveRadio = document.getElementById('leave');
        const checkInTime = document.getElementById('edit_check_in_time');
        const checkOutTime = document.getElementById('edit_check_out_time');
        const leaveReasonGroup = document.getElementById('leave_reason_group');

        function toggleAttendanceFields() {
            if (presentRadio.checked) {
                checkInTime.disabled = false;
                checkOutTime.disabled = false;
            } else if (absentRadio.checked || leaveRadio.checked) {
                checkInTime.disabled = true;
                checkOutTime.disabled = true;
            } else {
                checkInTime.disabled = false;
                checkOutTime.disabled = false;
            }

            // Show leave reason only if 'Leave' is selected
            if (leaveRadio.checked) {
                leaveReasonGroup.style.display = 'block';
            } else {
                leaveReasonGroup.style.display = 'none';
            }
        }

        // Initial check in case radio button is pre-selected
        toggleAttendanceFields();

        // Event listeners for radio buttons
        presentRadio.addEventListener('change', toggleAttendanceFields);
        absentRadio.addEventListener('change', toggleAttendanceFields);
        leaveRadio.addEventListener('change', toggleAttendanceFields);
    });
</script>
<script>
    // Open the modal
    function openImportModal() {
        $('#fileImportModal').modal('show');
    }

    // Close the modal
    function closeImportModal() {
        $('#fileImportModal').modal('hide');
    }

    // Handle the form submission for file import
    $('#importForm').on('submit', function(event) {
        event.preventDefault(); // Prevent default form submission

        // Create a FormData object to send the file asynchronously
        var formData = new FormData();
        formData.append('csvFile', $('#csvFile')[0].files[0]);

        // Perform AJAX request to upload the CSV file
        $.ajax({
            url: 'upload.php', // Change this to your PHP file handler
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                alert('File uploaded successfully!');
                closeImportModal(); // Close modal on success
            },
            error: function(xhr, status, error) {
                alert('Error uploading file: ' + error);
            }
        });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        const tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });

    function updateAttendanceTable() {
        const monthSelect = document.getElementById('monthSelect');
        const selectedMonth = monthSelect.value;

        // Reload the page with the new selected month
        window.location.href =
            `index.php?r=attendance/index&selectedMonth=${selectedMonth}&selectedYear=<?php echo $selectedYear; ?>`;
    }
</script>
<script>
    function convertTo24HourFormat(time) {
        var [hours, minutes] = time.split(':'); // Split time into hours and minutes
        var period = time.slice(-2); // Get AM/PM period (last two characters)

        if (period.toUpperCase() === "AM") {
            if (hours === "12") { // Special case for 12 AM which should be 00
                hours = "00";
            }
        } else if (period.toUpperCase() === "PM") {
            if (hours !== "12") { // Convert PM times except 12 PM to 24-hour format
                hours = parseInt(hours) + 12;
            }
        }

        // Ensure hours are two digits (e.g., 09 instead of 9)
        if (hours.length === 1) {
            hours = "0" + hours;
        }

        return `${hours}:${minutes}`; // Return time in 24-hour format (HH:mm)
    }

    function deleteAttendance(attendanceId, date) {
        if (attendanceId && date) {
            if (confirm('Are you sure you want to delete this attendance record?')) {

                var dateParts = date.split('-');
                var formattedDate = dateParts[2] + '-' + dateParts[1] + '-' + dateParts[0];
                $.ajax({
                    url: 'index.php?r=attendance/index',
                    type: 'POST',
                    data: {
                        id: attendanceId,
                        date: formattedDate,
                        flag: 'delete'
                    },
                    success: function(response) {
                        if (response === 'success') {
                            window.location.href = 'index.php?r=attendance/';
                        } else {
                            alert('Failed to delete attendance record.');
                        }
                    },
                    error: function() {
                        alert('An error occurred while trying to delete the attendance record.');
                    }
                });
            }
        } else {
            alert('Invalid Row Selected...');
        }
    }

    $(document).ready(function() {
        $('.editAttendanceBtn').on('click', function() {

            var attendanceId = $(this).data('id');
            var employeeId = $(this).data('employee');
            var attendanceDate = $(this).data('date'); //28-11-2024
            var checkInTime = $(this).data('checkin'); // Example: "9:00 AM"
            var checkOutTime = $(this).data('checkout'); // Example: "5:00 PM"

            var status = $(this).data('status');
            var comments = $(this).data('comments');

            // alert(employeeId);
            checkInTime = convertTo24HourFormat(checkInTime).split(' ')[0]; // "09:00"
            checkOutTime = convertTo24HourFormat(checkOutTime).split(' ')[0]; // "17:00"

            // Convert the date from DD-MM-YYYY to YYYY-MM-DD
            var dateParts = attendanceDate.split('-');
            var formattedDate = dateParts[2] + '-' + dateParts[1] + '-' + dateParts[0];

            $('#edit_attendance_id').val(attendanceId);
            $('#edit_employee').val(attendanceId);
            $('#edit_attendanceDate').val(formattedDate);
            $('#edit_check_in_time').val(checkInTime);
            $('#edit_check_out_time').val(checkOutTime);

            $('#leave_reason').val(comments);
            // Make the radio button selected based on the status

            if (status === 'Present') {
                $('#present').prop('checked', true);
                $('#edit_check_in_time').val(checkInTime);
                $('#edit_check_out_time').val(checkOutTime);
            } else if (status === 'Leave') {
                $('#leave').prop('checked', true);
                $('#leave_reason').val(comments); // If the status is "Leave", fill the reason
                $('#edit_check_in_time').val('');
                $('#edit_check_out_time').val('');
                $('#edit_check_in_time, #edit_check_out_time').prop('disabled',
                    true); // Disable the time fields

            } else if (status === 'Absent') {
                $('#absent').prop('checked', true);
                $('#edit_check_in_time').val('');
                $('#edit_check_out_time').val('');
                $('#edit_check_in_time, #edit_check_out_time').prop('disabled',
                    true); // Disable the time fields
            }


            $('#typee').val('edit');






            $('#edit_employee').prop('disabled', true);
            $('#edit_attendanceDate').prop('readonly', true);

            $('#editAttendanceModal').modal('show');
        });

        $('.addAttendanceBtn').on('click', function() {
            $('#edit_employee').prop('disabled', false);

            $('#edit_attendanceDate').prop('readonly', false);
            $('#edit_attendanceDate').prop('type', 'date');
            $('#present').prop('checked', true);


            $('#editAttendanceModalLabel').text('Add Attendance');

            $('#edit_attendance_id').val(''); // Clear attendance ID (since we're adding new)
            $('#edit_employee').val(''); // Reset employee selection
            $('#edit_attendanceDate').val(''); // Reset date field

            $('#typee').val('add');
            // Open the modal
            $('#editAttendanceModal').modal('show');
        });




        // Initialize date picker
        $('#id-date-picker-1').datepicker({
            autoclose: true,
            todayHighlight: true,
            dateFormat: "dd-mm-yyyy"
        });
        $('#id-date-picker-2').datepicker({
            autoclose: true,
            todayHighlight: true,
            dateFormat: "dd-mm-yyyy"
        });
    });
    // Get the search input and table body
    const searchInput = document.getElementById('search_rec');
    const tableBody = document.getElementById('attendance-table-body');

    // Add event listener for the search input (on input change)
    searchInput.addEventListener('input', function() {
        const searchTerm = searchInput.value.toLowerCase(); // Convert search term to lowercase

        // Get all rows in the table body
        const rows = tableBody.getElementsByClassName('attendance-row');

        // Loop through each row
        for (let i = 0; i < rows.length; i++) {
            const row = rows[i];
            const employeeName = row.cells[1].innerText.toLowerCase(); // Get employee name from the second column

            // If employee name matches the search term, show the row, otherwise hide it
            if (employeeName.includes(searchTerm)) {
                row.style.display = ''; // Show row
            } else {
                row.style.display = 'none'; // Hide row
            }
        }
    });

    function exportF(elem) {
        var table = document.getElementById("simple-table");
        var html = table.outerHTML;
        var url = 'data:application/vnd.ms-excel,' + escape(html);
        elem.setAttribute("href", url);
        elem.setAttribute("download", "Employee Attendance.xls");
        return false;
    }
    $(document).ready(function() {

        $(".chosen-select").chosen()

        $('#id-date-picker-1').datepicker({
            autoclose: true,
            todayHighlight: true,
            dateFormat: "yy-mm-dd"
        });

        $('#id-date-picker-2').datepicker({
            autoclose: true,
            todayHighlight: true,
            dateFormat: "yy-mm-dd"
        });
    });
    $('.clickable').click(function(event) {
        <?php
        /* $domain = array();
                            foreach ($_GET['domain'] as $key) {
                               array_push($domain, $key);
                            }
                            $temp = implode(',', $domain);*/
        ?>

        var value = document.getElementById('emp').value,

            cnic = document.getElementById('cnic').value,
            dept = document.getElementById('dept').value;
        status = document.getElementById('status').value;
        subject = document.getElementById('subject').value;

        // if(value === '' && cnic === '' && dept === ''){
        //     alert("Please select atleast one option"); return false;
        // } else {
        $.ajax({
            type: "GET",
            url: '?r=candidate/selectioncri',
            data: {
                value: value,
                cnic: cnic,
                dept: dept,
                status: status,
                subject: subject,

            },
            success: function(response) {
                console.log(response);
                //  alert(response);
                //  popup.setContent( response);
                $('.tabledata').remove();
                var formtable = '<tbody class="tabledata">';
                formtable += response;

                $('#formattribute').append(formtable + '</tbody>');





            }
        });
        return false; // for good measure
        // }



    });
</script>