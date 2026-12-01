<?php
if (empty($stageData)) {
    echo '<tr><td colspan="5" style="text-align:center;">No data available</td></tr>';
} else {
    $sr = 1;
    foreach ($stageData as $data) { ?>
        <tr>
            <td><?= $sr++ ?></td>
            <td><span class="label label-primary arrowed-in"><?= ucfirst(str_replace('_', ' ', $data['stage'])) ?></span></td>
            <td><strong><?= $data['count'] ?></strong></td>
            <td class="orange"><strong>$<?= number_format($data['total_value'], 2) ?></strong></td>
            <td><span class="badge badge-info"><?= $data['avg_probability'] ?>%</span></td>
        </tr>
<?php }
}
?>