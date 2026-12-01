<?php
if (empty($campaignsData)) {
    echo '<tr><td colspan="7" style="text-align:center;">No data available</td></tr>';
} else {
    $sr = 1;
    foreach ($campaignsData as $campaign) { ?>
<tr>
    <td><?= $sr++ ?></td>
    <td><strong><?= htmlspecialchars($campaign['campaign_name']) ?></strong><br><small
            class="grey"><?= $campaign['campaign_code'] ?></small></td>
    <td>$<?= number_format($campaign['budget'] ?? 0, 2) ?></td>
    <td class="orange">$<?= number_format($campaign['actual_cost'] ?? 0, 2) ?></td>
    <td>$<?= number_format($campaign['expected_revenue'] ?? 0, 2) ?></td>
    <td class="green"><strong>$<?= number_format($campaign['actual_revenue'] ?? 0, 2) ?></strong></td>
    <td class="<?= $campaign['calculated_roi'] >= 0 ? 'green' : 'red' ?>">
        <strong><?= number_format($campaign['calculated_roi'], 2) ?>%</strong>
    </td>
</tr>
<?php }
}
?>