<?php
$tableRows = "";
$index=1;
foreach ($students as $student) {
    $percentage = round((($student['present']) / ($colspans - 8)) * 100, 2);
    $bgColor = '';
    if($percentage<75)
    {
        // $bgColor = '#ed554c';
        $bgColor = '#ed554cc4';
    }
    $tableRows .= "<tr style='background-color: $bgColor'>";
    $tableRows .= "<td >".$index++."</td>";
    $tableRows .= "<td>{$student['staff_name']}</td>";
    $tableRows .= "<td>{$percentage}%</td>";
    $tableRows .= "<td>{$student['present']}</td>";
    $tableRows .= "<td>{$student['late']}</td>";
    $tableRows .= "<td>{$student['absent']}</td>";
    $tableRows .= "<td>{$student['half_day']}</td>";
    $tableRows .= "<td>{$student['holiday']}</td>";
    for ($day = 1; $day <= $daysInMonth; $day++) {
        
        if (isset($student['attendance'][$day]['type'])) {
            $attendanceType = $student['attendance'][$day]['type'];
            $tooltip = $student['attendance'][$day]['tooltip'];
            switch ($attendanceType) {
                case 'present': // Present
                    $attendanceName = 'P';
                    $attendanceColor = 'green';
                    break;
                case 'late': // Late
                    $attendanceName = 'L';
                    $attendanceColor = 'grey';
                    break;
                case 'absent': // Absent
                    $attendanceName = 'A';
                    $attendanceColor = 'red';
                    break;
                case 'holiday': // Holiday
                    $attendanceName = 'H';
                    $attendanceColor = 'yellow';
                    break;
                case 'half_day': // Half Day
                    $attendanceName = 'F';
                    $attendanceColor = 'orange';
                    break;
                default:
                    $attendanceName = '-';
                    $attendanceColor = 'white';
            }
        } else {
            $attendanceName = '-';
            $attendanceColor = 'white';
            $tooltip = "Not Marked";
        }
        $tableRows .= "<td>
            <span data-rel=\"tooltip\"  data-bs-html='true' title='$tooltip' style='font-size: medium;text-align: center;vertical-align: middle;font-weight: bolder;padding: 5px; color: {$attendanceColor}; '>{$attendanceName}</span>
        </td>";
    }


    $tableRows .= "</tr>";
}
echo $tableRows;exit;
?>
