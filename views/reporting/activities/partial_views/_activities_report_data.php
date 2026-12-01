<?php if (empty($activities)): ?>
<tr style="text-align:center">
    <td colspan="7">
        <div align="center">
            No activity logs found <br><br>
            <img src="<?= Yii::$app->request->baseUrl . "/system_images/addnewitem.svg" ?>" width="150"><br><br>
            <span class="text-success bolds"><i class="fa fa-arrow-left"></i> Search with different criteria.</span>
        </div>
    </td>
</tr>
<?php else: ?>
<?php
    $index = ($currentPage - 1) * $perPage + 1;
    foreach ($activities as $activity):
    ?>
<tr>
    <td class="center"><?= $index++ ?></td>
    <td>
        <strong style="color: #337ab7;">
            <?= htmlspecialchars($activity['user_name'] ?? 'Unknown User') ?>
        </strong>
        <br>
        <small style="color: #999;">
            <?= htmlspecialchars($activity['role_name'] ?? 'N/A') ?>
        </small>
        <br>
        <small style="color: #999;">
            <?= htmlspecialchars($activity['user_email'] ?? '') ?>
        </small>
    </td>
    <td class="center">
        <?php
                $activityType = strtolower($activity['activity_type'] ?? 'view');
                $badgeClass = 'activity-' . $activityType;
                ?>
        <span class="activity-badge <?= $badgeClass ?>">
            <?= htmlspecialchars(ucfirst($activity['activity_type'] ?? 'N/A')) ?>
        </span>
    </td>
    <td class="center">
        <span class="label label-info">
            <?= htmlspecialchars(ucfirst($activity['module'] ?? 'N/A')) ?>
        </span>
    </td>
    <td>
        <?= htmlspecialchars($activity['description'] ?? 'No description available') ?>
        <?php if (!empty($activity['reference_id'])): ?>
        <br>
        <small style="color: #999;">
            <i class="ace-icon fa fa-link"></i>
            Ref ID: <?= htmlspecialchars($activity['reference_id']) ?>
        </small>
        <?php endif; ?>
        <?php if (!empty($activity['additional_data'])): ?>
        <br>
        <small style="color: #999; font-family: monospace; font-size: 11px;">
            <i class="ace-icon fa fa-info-circle"></i>
            <?php
                        $additionalData = json_decode($activity['additional_data'], true);
                        if (is_array($additionalData) && !empty($additionalData)) {
                            $dataStr = json_encode($additionalData, JSON_UNESCAPED_SLASHES);
                            if (strlen($dataStr) > 100) {
                                echo htmlspecialchars(substr($dataStr, 0, 100) . '...');
                            } else {
                                echo htmlspecialchars($dataStr);
                            }
                        }
                        ?>
        </small>
        <?php endif; ?>
    </td>
    <td class="center">
        <code style="background: #f5f5f5; padding: 3px 6px; border-radius: 3px;">
                    <?= htmlspecialchars($activity['ip_address'] ?? 'N/A') ?>
                </code>
    </td>
    <td class="center">
        <div><?= date('M d, Y', strtotime($activity['created_at'])) ?></div>
        <small style="color: #999;"><?= date('h:i A', strtotime($activity['created_at'])) ?></small>
    </td>
</tr>
<?php endforeach; ?>

<!-- Pagination controls -->
<tr>
    <td colspan="7">
        <div style="display: flex;align-content: center;justify-content: space-between;align-items: center;">
            <ul class="pagination">
                <!-- "Previous" Button -->
                <?php if ($currentPage > 1): ?>
                <li>
                    <a href="javascript:void(0)" onclick="loadPage(1)">
                        <i class="ace-icon fa fa-angle-double-left"></i>
                    </a>
                </li>
                <li>
                    <a href="javascript:void(0)" onclick="loadPage(<?= $currentPage - 1 ?>)">
                        <i class="ace-icon fa fa-angle-left"></i>
                    </a>
                </li>
                <?php else: ?>
                <li class="disabled">
                    <a href="#">
                        <i class="ace-icon fa fa-angle-double-left"></i>
                    </a>
                </li>
                <li class="disabled">
                    <a href="#">
                        <i class="ace-icon fa fa-angle-left"></i>
                    </a>
                </li>
                <?php endif; ?>

                <!-- Page Numbers -->
                <?php
                    $startPage = max(1, $currentPage - 2);
                    $endPage = min($totalPages, $currentPage + 2);

                    for ($i = $startPage; $i <= $endPage; $i++):
                    ?>
                <li class="<?= $i == $currentPage ? 'active' : '' ?>">
                    <a href="javascript:void(0)" onclick="loadPage(<?= $i ?>)">
                        <?= $i ?>
                    </a>
                </li>
                <?php endfor; ?>

                <!-- "Next" Button -->
                <?php if ($currentPage < $totalPages): ?>
                <li>
                    <a href="javascript:void(0)" onclick="loadPage(<?= $currentPage + 1 ?>)">
                        <i class="ace-icon fa fa-angle-right"></i>
                    </a>
                </li>
                <li>
                    <a href="javascript:void(0)" onclick="loadPage(<?= $totalPages ?>)">
                        <i class="ace-icon fa fa-angle-double-right"></i>
                    </a>
                </li>
                <?php else: ?>
                <li class="disabled">
                    <a href="#">
                        <i class="ace-icon fa fa-angle-right"></i>
                    </a>
                </li>
                <li class="disabled">
                    <a href="#">
                        <i class="ace-icon fa fa-angle-double-right"></i>
                    </a>
                </li>
                <?php endif; ?>
            </ul>
            <div style="text-align: center; color: #999; margin-top: 10px;">
                Showing page <?= $currentPage ?> of <?= $totalPages ?> (Total: <?= $totalCount ?> activities)
            </div>
        </div>
    </td>
</tr>
<?php endif; ?>