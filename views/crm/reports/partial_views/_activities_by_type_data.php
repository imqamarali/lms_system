<?php
if (empty($activitiesData)) {
    echo '<tr><td colspan="5" style="text-align:center;">No data available</td></tr>';
} else {
    $sr = 1;
    foreach ($activitiesData as $data) {
        $completionRate = $data['count'] > 0 ? round(($data['completed_count'] / $data['count']) * 100, 2) : 0;
?>
        <tr>
            <td><?= $sr++ ?></td>
            <td><span class="label label-primary arrowed-in"><?= ucfirst($data['activity_type']) ?></span></td>
            <td><strong><?= $data['count'] ?></strong></td>
            <td><span class="badge badge-success"><?= $data['completed_count'] ?></span></td>
            <td>
                <div class="progress" style="margin-bottom: 0;">
                    <div class="progress-bar progress-bar-success" style="width: <?= $completionRate ?>%">
                        <?= $completionRate ?>%</div>
                </div>
            </td>
        </tr>
<?php }
}
?>