<?php
if (empty($activitiesData)) {
    echo '<tr><td colspan="3" style="text-align:center;">No data available</td></tr>';
} else {
    $sr = 1;
    foreach ($activitiesData as $data) { ?>
<tr>
    <td><?= $sr++ ?></td>
    <td><span
            class="label label-<?= $data['status'] == 'completed' ? 'success' : 'warning' ?> arrowed-in"><?= ucfirst(str_replace('_', ' ', $data['status'])) ?></span>
    </td>
    <td><strong><?= $data['count'] ?></strong></td>
</tr>
<?php }
}
?>