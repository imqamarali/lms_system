<?php
if (empty($leadsData)) {
    echo '<tr><td colspan="4" style="text-align:center;">No data available</td></tr>';
} else {
    $sr = 1;
    foreach ($leadsData as $data) {
        $percentage = $totalLeads > 0 ? round(($data['count'] / $totalLeads) * 100, 2) : 0;
?>
<tr>
    <td><?= $sr++ ?></td>
    <td>
        <span class="label label-info arrowed-in">
            <?= ucfirst(str_replace('_', ' ', $data['lead_status'])) ?>
        </span>
    </td>
    <td><strong><?= $data['count'] ?></strong></td>
    <td>
        <div class="progress" style="margin-bottom: 0;">
            <div class="progress-bar progress-bar-success" style="width: <?= $percentage ?>%">
                <?= $percentage ?>%
            </div>
        </div>
    </td>
</tr>
<?php
    }
}
?>