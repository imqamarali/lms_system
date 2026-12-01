<?php
if (empty($accounts)) {
    echo '<tr><td colspan="10" style="text-align:center;">No data available</td></tr>';
} else {
    $sr = ($currentPage - 1) * 20 + 1;
    foreach ($accounts as $account) { ?>
<tr>
    <td><?= $sr++ ?></td>
    <td><strong class="blue"><?= htmlspecialchars($account['account_code']) ?></strong></td>
    <td><?= htmlspecialchars($account['account_name']) ?></td>
    <td><span class="label label-info"><?= ucfirst($account['account_type']) ?></span></td>
    <td><?= htmlspecialchars($account['industry'] ?? '-') ?></td>
    <td class="green">$<?= number_format($account['annual_revenue'] ?? 0, 2) ?></td>
    <td><span class="badge badge-primary"><?= $account['contacts_count'] ?></span></td>
    <td><span class="badge badge-warning"><?= $account['opportunities_count'] ?></span></td>
    <td class="orange"><strong>$<?= number_format($account['total_opportunity_value'], 2) ?></strong></td>
    <td><?= htmlspecialchars($account['assigned_user'] ?? '-') ?></td>
</tr>
<?php }
    
    if ($totalPages > 1) {
        echo '<tr><td colspan="10" class="text-center"><div class="pagination">';
        for ($i = 1; $i <= $totalPages; $i++) {
            $activeClass = ($i == $currentPage) ? 'class="active"' : '';
            echo '<a href="javascript:void(0)" onclick="loadPage(' . $i . ')" ' . $activeClass . '>' . $i . '</a> ';
        }
        echo '</div></td></tr>';
    }
}
?>