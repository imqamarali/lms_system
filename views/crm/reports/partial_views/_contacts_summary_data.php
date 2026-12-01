<?php
if (empty($contacts)) {
    echo '<tr><td colspan="10" style="text-align:center;">No data available</td></tr>';
} else {
    $sr = ($currentPage - 1) * 20 + 1;
    foreach ($contacts as $contact) {
?>
        <tr>
            <td><?= $sr++ ?></td>
            <td><strong class="blue"><?= htmlspecialchars($contact['contact_code']) ?></strong></td>
            <td><?= htmlspecialchars($contact['name']) ?></td>
            <td><?= htmlspecialchars($contact['email'] ?? '-') ?></td>
            <td><?= htmlspecialchars($contact['phone'] ?? '-') ?></td>
            <td><?= htmlspecialchars($contact['account_name'] ?? '-') ?></td>
            <td><span class="label label-info"><?= ucfirst($contact['contact_type']) ?></span></td>
            <td><span class="label label-success"><?= ucfirst($contact['contact_status']) ?></span></td>
            <td><?= htmlspecialchars($contact['assigned_user'] ?? '-') ?></td>
            <td><?= date('M d, Y', strtotime($contact['created_at'])) ?></td>
        </tr>
<?php
    }

    // Pagination
    if ($totalPages > 1) {
        echo '<tr><td colspan="10" class="text-center">';
        echo '<div class="pagination">';
        for ($i = 1; $i <= $totalPages; $i++) {
            $activeClass = ($i == $currentPage) ? 'class="active"' : '';
            echo '<a href="javascript:void(0)" onclick="loadPage(' . $i . ')" ' . $activeClass . '>' . $i . '</a> ';
        }
        echo '</div></td></tr>';
    }
}
?>