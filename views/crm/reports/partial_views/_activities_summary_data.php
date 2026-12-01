<?php
if (empty($activities)) {
    echo '<tr><td colspan="8" style="text-align:center;">No data available</td></tr>';
} else {
    $sr = ($currentPage - 1) * 20 + 1;
    foreach ($activities as $activity) { ?>
        <tr>
            <td><?= $sr++ ?></td>
            <td><?= htmlspecialchars($activity['subject']) ?></td>
            <td><span class="label label-info"><?= ucfirst($activity['activity_type']) ?></span></td>
            <td><span class="label label-success"><?= ucfirst(str_replace('_', ' ', $activity['status'])) ?></span></td>
            <td><span
                    class="label label-<?= $activity['priority'] == 'high' ? 'danger' : ($activity['priority'] == 'normal' ? 'warning' : 'default') ?>"><?= ucfirst($activity['priority']) ?></span>
            </td>
            <td><?= $activity['due_date'] ? date('M d, Y', strtotime($activity['due_date'])) : '-' ?></td>
            <td><?= $activity['related_to_type'] ? ucfirst($activity['related_to_type']) : '-' ?></td>
            <td><?= htmlspecialchars($activity['assigned_user'] ?? '-') ?></td>
        </tr>
<?php }

    if ($totalPages > 1) {
        echo '<tr><td colspan="8" class="text-center"><div class="pagination">';
        for ($i = 1; $i <= $totalPages; $i++) {
            echo '<a href="javascript:void(0)" onclick="loadPage(' . $i . ')" ' . (($i == $currentPage) ? 'class="active"' : '') . '>' . $i . '</a> ';
        }
        echo '</div></td></tr>';
    }
}
?>