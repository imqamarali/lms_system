<?php
if (empty($contactsData)) {
    echo '<tr><td colspan="4" style="text-align:center;">No data available</td></tr>';
} else {
    $sr = ($currentPage - 1) * 20 + 1;
    foreach ($contactsData as $data) { ?>
        <tr>
            <td><?= $sr++ ?></td>
            <td><strong class="blue"><?= htmlspecialchars($data['account_code']) ?></strong></td>
            <td><?= htmlspecialchars($data['account_name']) ?></td>
            <td><span class="badge badge-success"><?= $data['contact_count'] ?></span></td>
        </tr>
<?php }

    if ($totalPages > 1) {
        echo '<tr><td colspan="4" class="text-center"><div class="pagination">';
        for ($i = 1; $i <= $totalPages; $i++) {
            $activeClass = ($i == $currentPage) ? 'class="active"' : '';
            echo '<a href="javascript:void(0)" onclick="loadPage(' . $i . ')" ' . $activeClass . '>' . $i . '</a> ';
        }
        echo '</div></td></tr>';
    }
}
?>