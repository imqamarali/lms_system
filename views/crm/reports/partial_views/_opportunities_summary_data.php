<?php
if (empty($opportunities)) {
    echo '<tr><td colspan="9" style="text-align:center;">No data available</td></tr>';
} else {
    $sr = ($currentPage - 1) * 20 + 1;
    foreach ($opportunities as $opp) { ?>
        <tr>
            <td><?= $sr++ ?></td>
            <td><strong class="blue"><?= htmlspecialchars($opp['opportunity_code']) ?></strong></td>
            <td><?= htmlspecialchars($opp['opportunity_name']) ?></td>
            <td><?= htmlspecialchars($opp['account_name'] ?? '-') ?></td>
            <td class="orange"><strong>$<?= number_format($opp['amount'] ?? 0, 2) ?></strong></td>
            <td><span class="badge badge-warning"><?= $opp['probability'] ?>%</span></td>
            <td><span class="label label-info arrowed"><?= ucfirst(str_replace('_', ' ', $opp['stage'])) ?></span></td>
            <td><?= $opp['expected_close_date'] ? date('M d, Y', strtotime($opp['expected_close_date'])) : '-' ?></td>
            <td><?= htmlspecialchars($opp['assigned_user'] ?? '-') ?></td>
        </tr>
<?php }

    if ($totalPages > 1) {
        echo '<tr><td colspan="9" class="text-center"><div class="pagination">';
        for ($i = 1; $i <= $totalPages; $i++) {
            echo '<a href="javascript:void(0)" onclick="loadPage(' . $i . ')" ' . (($i == $currentPage) ? 'class="active"' : '') . '>' . $i . '</a> ';
        }
        echo '</div></td></tr>';
    }
}
?>