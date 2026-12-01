<?php
if (empty($campaigns)) {
    echo '<tr><td colspan="7" style="text-align:center;">No data available</td></tr>';
} else {
    $sr = ($currentPage - 1) * 20 + 1;
    foreach ($campaigns as $campaign) { ?>
        <tr>
            <td><?= $sr++ ?></td>
            <td><strong class="blue"><?= htmlspecialchars($campaign['campaign_code']) ?></strong></td>
            <td><?= htmlspecialchars($campaign['campaign_name']) ?></td>
            <td><span class="badge badge-info"><?= $campaign['total_members'] ?></span></td>
            <td><strong><?= $campaign['total_leads'] ?></strong></td>
            <td><span class="badge badge-warning"><?= $campaign['total_responses'] ?></span></td>
            <td>
                <div class="progress" style="margin-bottom: 0;">
                    <div class="progress-bar progress-bar-success" style="width: <?= $campaign['conversion_rate'] ?>%"><?= number_format($campaign['conversion_rate'], 2) ?>%</div>
                </div>
            </td>
        </tr>
<?php }

    if ($totalPages > 1) {
        echo '<tr><td colspan="7" class="text-center"><div class="pagination">';
        for ($i = 1; $i <= $totalPages; $i++) {
            echo '<a href="javascript:void(0)" onclick="loadPage(' . $i . ')" ' . (($i == $currentPage) ? 'class="active"' : '') . '>' . $i . '</a> ';
        }
        echo '</div></td></tr>';
    }
}
?>