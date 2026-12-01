<?php
if (empty($campaigns)) {
    echo '<tr><td colspan="10" style="text-align:center;">No data available</td></tr>';
} else {
    $sr = ($currentPage - 1) * 20 + 1;
    foreach ($campaigns as $campaign) { ?>
        <tr>
            <td><?= $sr++ ?></td>
            <td><strong class="blue"><?= htmlspecialchars($campaign['campaign_code']) ?></strong></td>
            <td><?= htmlspecialchars($campaign['campaign_name']) ?></td>
            <td><span class="label label-info"><?= ucfirst($campaign['campaign_type']) ?></span></td>
            <td><span
                    class="label label-<?= $campaign['campaign_status'] == 'completed' ? 'success' : ($campaign['campaign_status'] == 'active' ? 'warning' : 'default') ?>"><?= ucfirst($campaign['campaign_status']) ?></span>
            </td>
            <td>$<?= number_format($campaign['budget'] ?? 0, 2) ?></td>
            <td>$<?= number_format($campaign['actual_cost'] ?? 0, 2) ?></td>
            <td class="green">$<?= number_format($campaign['actual_revenue'] ?? 0, 2) ?></td>
            <td class="orange"><strong><?= number_format($campaign['roi'] ?? 0, 2) ?>%</strong></td>
            <td><span class="badge badge-info"><?= number_format($campaign['conversion_rate'] ?? 0, 2) ?>%</span></td>
        </tr>
<?php }

    if ($totalPages > 1) {
        echo '<tr><td colspan="10" class="text-center"><div class="pagination">';
        for ($i = 1; $i <= $totalPages; $i++) {
            echo '<a href="javascript:void(0)" onclick="loadPage(' . $i . ')" ' . (($i == $currentPage) ? 'class="active"' : '') . '>' . $i . '</a> ';
        }
        echo '</div></td></tr>';
    }
}
?>