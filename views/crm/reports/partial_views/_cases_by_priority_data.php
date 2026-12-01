<?php
if (empty($casesData)) {
    echo '<tr><td colspan="5" style="text-align:center;">No data available</td></tr>';
} else {
    $sr = 1;
    foreach ($casesData as $data) {
        $resolutionRate = $data['count'] > 0 ? round(($data['resolved_count'] / $data['count']) * 100, 2) : 0;
        $labelColor = 'default';
        if ($data['priority'] == 'urgent') $labelColor = 'danger';
        elseif ($data['priority'] == 'high') $labelColor = 'warning';
        elseif ($data['priority'] == 'medium') $labelColor = 'info';
        ?>
        <tr>
            <td><?= $sr++ ?></td>
            <td><span class="label label-<?= $labelColor ?> arrowed-in"><?= ucfirst($data['priority']) ?></span></td>
            <td><strong><?= $data['count'] ?></strong></td>
            <td><span class="badge badge-success"><?= $data['resolved_count'] ?></span></td>
            <td>
                <div class="progress" style="margin-bottom: 0;">
                    <div class="progress-bar progress-bar-success" style="width: <?= $resolutionRate ?>%"><?= $resolutionRate ?>%</div>
                </div>
            </td>
        </tr>
    <?php }
}
?>

