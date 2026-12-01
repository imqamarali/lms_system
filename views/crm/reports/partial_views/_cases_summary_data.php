<?php
if (empty($cases)) {
    echo '<tr><td colspan="9" style="text-align:center;">No data available</td></tr>';
} else {
    $sr = ($currentPage - 1) * 20 + 1;
    foreach ($cases as $case) { ?>
        <tr>
            <td><?= $sr++ ?></td>
            <td><strong class="blue"><?= htmlspecialchars($case['case_number']) ?></strong></td>
            <td><span class="label label-info"><?= ucfirst($case['case_type']) ?></span></td>
            <td><span
                    class="label label-<?= $case['case_status'] == 'resolved' ? 'success' : 'warning' ?>"><?= ucfirst(str_replace('_', ' ', $case['case_status'])) ?></span>
            </td>
            <td><span
                    class="label label-<?= $case['priority'] == 'urgent' ? 'danger' : ($case['priority'] == 'high' ? 'warning' : 'default') ?>"><?= ucfirst($case['priority']) ?></span>
            </td>
            <td><?= htmlspecialchars($case['account_name'] ?? '-') ?></td>
            <td><?= htmlspecialchars($case['assigned_user'] ?? '-') ?></td>
            <td><?= date('M d, Y', strtotime($case['created_at'])) ?></td>
            <td><?= $case['resolved_at'] ? date('M d, Y', strtotime($case['resolved_at'])) : '-' ?></td>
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