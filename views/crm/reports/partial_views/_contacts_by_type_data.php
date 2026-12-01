<?php
if (empty($contactsData)) {
    echo '<tr><td colspan="4" style="text-align:center;">No data available</td></tr>';
} else {
    $sr = 1;
    foreach ($contactsData as $data) { ?>
        <tr>
            <td><?= $sr++ ?></td>
            <td><span class="label label-primary arrowed-in"><?= ucfirst(str_replace('_', ' ', $data['contact_type'])) ?></span>
            </td>
            <td><strong><?= $data['count'] ?></strong></td>
            <td><span class="badge badge-info"><?= $data['unique_accounts'] ?></span></td>
        </tr>
<?php }
}
?>