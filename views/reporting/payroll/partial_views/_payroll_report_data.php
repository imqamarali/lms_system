<?php if (empty($payroll)): ?>
    <tr style="text-align:center">
        <td colspan="13">
            <div align="center">
                No payroll records found <br><br>
                <img src="<?= Yii::$app->request->baseUrl . "/system_images/addnewitem.svg" ?>" width="150"><br><br>
                <span class="text-success bolds"><i class="fa fa-arrow-left"></i> Search with different criteria.</span>
            </div>
        </td>
    </tr>
<?php else: ?>
    <?php
    $index = ($currentPage - 1) * 20 + 1;
    foreach ($payroll as $pay):
    ?>
        <tr>
            <td class="center"><?= $index++ ?></td>
            <td><?= htmlspecialchars($pay['staff_id']) ?></td>
            <td>
                <a href="index.php?r=humanresource/staff_profile&id=<?= $pay['staff_id'] ?>">
                    <?= htmlspecialchars($pay['staff_name']) ?>
                </a>
            </td>
            <td><?= htmlspecialchars($pay['role'] ?? 'N/A') ?></td>
            <td><?= htmlspecialchars($pay['designation'] ?? 'N/A') ?></td>
            <td><?= htmlspecialchars($pay['department'] ?? 'N/A') ?></td>
            <td><?= htmlspecialchars($pay['payroll_period']) ?></td>
            <td class="text-right"><?= number_format($pay['basic_salary'], 2) ?></td>
            <td class="text-right"><?= number_format($pay['total_allowance'], 2) ?></td>
            <td class="text-right"><?= number_format($pay['total_deduction'], 2) ?></td>
            <td class="text-right"><strong><?= number_format($pay['gross_salary'], 2) ?></strong></td>
            <td class="text-right"><strong><?= number_format($pay['net_salary'], 2) ?></strong></td>
            <td class="center">
                <?php
                $statusClass = '';
                $statusIcon = '';
                switch ($pay['status']) {
                    case 'Paid':
                        $statusClass = 'label-success';
                        $statusIcon = 'fa-check';
                        break;
                    case 'Unpaid':
                        $statusClass = 'label-warning';
                        $statusIcon = 'fa-clock-o';
                        break;
                    case 'Pending':
                        $statusClass = 'label-info';
                        $statusIcon = 'fa-hourglass-half';
                        break;
                    default:
                        $statusClass = 'label-default';
                        $statusIcon = 'fa-question';
                }
                ?>
                <span class="label <?= $statusClass ?>">
                    <i class="ace-icon fa <?= $statusIcon ?>"></i> <?= htmlspecialchars($pay['status']) ?>
                </span>
            </td>
        </tr>
    <?php endforeach; ?>

    <!-- Summary Row -->
    <tr style="background-color: #f5f5f5; font-weight: bold;">
        <td colspan="7" class="text-right">TOTAL:</td>
        <td class="text-right">
            <?= number_format(array_sum(array_column($payroll, 'basic_salary')), 2) ?>
        </td>
        <td class="text-right">
            <?= number_format(array_sum(array_column($payroll, 'total_allowance')), 2) ?>
        </td>
        <td class="text-right">
            <?= number_format(array_sum(array_column($payroll, 'total_deduction')), 2) ?>
        </td>
        <td class="text-right">
            <?= number_format(array_sum(array_column($payroll, 'gross_salary')), 2) ?>
        </td>
        <td class="text-right">
            <?= number_format(array_sum(array_column($payroll, 'net_salary')), 2) ?>
        </td>
        <td></td>
    </tr>

    <!-- Pagination controls -->
    <tr>
        <td colspan="13">
            <div>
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
            </div>
        </td>
    </tr>
<?php endif; ?>