<?php
if (empty($accounts)) {
    echo '<tr><td colspan="6" style="text-align:center;">No data available</td></tr>';
} else {
    $sr = ($currentPage - 1) * 20 + 1;
    foreach ($accounts as $account) { ?>
        <tr>
            <td><?= $sr++ ?></td>
            <td><strong class="blue"><?= htmlspecialchars($account['account_code']) ?></strong></td>
            <td><?= htmlspecialchars($account['account_name']) ?></td>
            <td class="green">$<?= number_format($account['annual_revenue'] ?? 0, 2) ?></td>
            <td><span class="badge badge-info"><?= $account['opportunities_count'] ?></span></td>
            <td class="orange"><strong>$<?= number_format($account['won_revenue'], 2) ?></strong></td>
        </tr>
<?php }

    if ($totalPages > 1) {
        echo '<tr><td colspan="6" class="text-center"><div class="pagination">';
        for ($i = 1; $i <= $totalPages; $i++) {
            echo '<a href="javascript:void(0)" onclick="loadPage(' . $i . ')" ' . (($i == $currentPage) ? 'class="active"' : '') . '>' . $i . '</a> ';
        }
        echo '</div></td></tr>';
    }
}
?>