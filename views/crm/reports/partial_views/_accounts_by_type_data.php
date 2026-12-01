<?php
if (empty($accountsData)) {
    echo '<tr><td colspan="4" style="text-align:center;">No data available</td></tr>';
} else {
    $sr = 1;
    foreach ($accountsData as $data) { ?>
        <tr>
            <td><?= $sr++ ?></td>
            <td><span class="label label-primary arrowed-in"><?= ucfirst(str_replace('_', ' ', $data['account_type'])) ?></span>
            </td>
            <td><strong><?= $data['count'] ?></strong></td>
            <td class="green"><strong>$<?= number_format($data['total_revenue'], 2) ?></strong></td>
        </tr>
<?php }
}
?>