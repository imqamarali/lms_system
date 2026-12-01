<?php
if (empty($casesData)) {
    echo '<tr><td colspan="3" style="text-align:center;">No data available</td></tr>';
} else {
    $sr = 1;
    foreach ($casesData as $data) { ?>
        <tr>
            <td><?= $sr++ ?></td>
            <td><span
                    class="label label-<?= $data['case_status'] == 'resolved' ? 'success' : 'warning' ?> arrowed-in"><?= ucfirst(str_replace('_', ' ', $data['case_status'])) ?></span>
            </td>
            <td><strong><?= $data['count'] ?></strong></td>
        </tr>
<?php }
}
?>