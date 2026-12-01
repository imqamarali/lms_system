<?php
if (empty($conversionData)) {
    echo '<tr><td colspan="5" style="text-align:center;">No data available</td></tr>';
} else {
    $sr = 1;
    foreach ($conversionData as $data) {
?>
        <tr>
            <td><?= $sr++ ?></td>
            <td><span class="label label-info arrowed"><?= ucfirst(str_replace('_', ' ', $data['lead_status'])) ?></span></td>
            <td><strong><?= $data['total_leads'] ?></strong></td>
            <td><span class="badge badge-success"><?= $data['converted_count'] ?></span></td>
            <td>
                <div class="progress" style="margin-bottom: 0;">
                    <div class="progress-bar progress-bar-success" style="width: <?= $data['conversion_rate'] ?>%"><?= $data['conversion_rate'] ?>%</div>
                </div>
            </td>
        </tr>
<?php
    }
}
?>