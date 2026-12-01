<?php
$selectedYear = date('Y');

// Fetch and prepare attendance data
$attendanceData = $attendance;
foreach ($attendanceData as &$entry) {
    $entry['status'] = ucfirst($entry['status']);
}
unset($entry);

function getAttendanceStatusDetails($date, $attendanceData)
{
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



<div id="attendance" class="tab-pane fade in <?php echo $selected == 'attendance' ? 'active' : '' ?>">
    <div class="widget-box">
        <div class="widget-header">
            <h5 class="widget-title">Attendance Record</h5>
        </div>
        <div class="widget-body">
            <div class="widget-main">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <?php for ($month = 1; $month <= 12; $month++): ?>
                                <th><?= date('F', strtotime("$selectedYear-$month-01")) ?></th>
                            <?php endfor; ?>
                        </tr>
                    </thead>
                    <tbody>

                        <?php for ($day = 1; $day <= 31; $day++): ?>
                            <?php $date = str_pad($day, 2, '0', STR_PAD_LEFT); ?>
                            <tr>
                                <td><?= $date ?></td>
                                <?php for ($month = 1; $month <= 12; $month++): ?>
                                    <?php
                                    $month = str_pad($month, 2, "0", STR_PAD_LEFT);
                                    $formattedDate = "$selectedYear-$month-$date";
                                    $details = getAttendanceStatusDetails($formattedDate, $attendanceData);
                                    if ($details) {
                                        $status = $details['status'];
                                        $color = '';
                                        switch ($status) {
                                            case 'Present':
                                                $color = 'green';
                                                break;
                                            case 'Absent':
                                                $color = 'red';
                                                break;
                                            case 'Late':
                                                $color = 'orange';
                                                break;
                                        }
                                        $tooltip = "Comments: {$details['comments']} | Created At: {$details['created_at']}";
                                        echo "<td style='background-color:$color; text-align:center;'>
                                                <span data-rel=\"tooltip\"  data-bs-html='true' title='$tooltip' style='color:white;'>$status</span>
                                            </td>";
                                    } else {
                                        echo "<td style='text-align:center;'>
                                                <span>-</span>
                                            </td>";
                                    }
                                    ?>
                                <?php endfor; ?>
                            </tr>
                        <?php endfor; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        const tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>