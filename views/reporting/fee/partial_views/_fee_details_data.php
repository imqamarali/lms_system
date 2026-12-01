<?php if (empty($payments)): ?>
<tr style="text-align:center">
    <td colspan="13">
        <div align="center">
            No payment records found <br><br>
            <img src="<?= Yii::$app->request->baseUrl . "/system_images/addnewitem.svg" ?>" width="150"><br><br>
            <span class="text-success bolds"><i class="fa fa-arrow-left"></i> Search with different criteria.</span>
        </div>
    </td>
</tr>
<?php else: ?>
<!-- Hidden summary data -->
<tr style="display:none;" data-summary-payments="<?= number_format($summary['total_payments']) ?>"
    data-summary-amount="<?= number_format($summary['total_amount'], 2) ?>"
    data-summary-fines="<?= number_format($summary['total_fines'], 2) ?>"
    data-summary-discounts="<?= number_format($summary['total_discounts'], 2) ?>" id="summary-data">
</tr>

<?php
    $index = ($currentPage - 1) * 20 + 1;
    foreach ($payments as $payment):
    ?>
<tr>
    <td class="center"><?= $index++ ?></td>
    <td><strong><?= htmlspecialchars($payment['receipt_number']) ?></strong></td>
    <td><?= date('d-M-Y', strtotime($payment['payment_date'])) ?></td>
    <td><?= htmlspecialchars($payment['student_name']) ?></td>
    <td><?= htmlspecialchars($payment['admission_no']) ?></td>
    <td><?= htmlspecialchars($payment['class_name'] ?? 'N/A') ?></td>
    <td><?= htmlspecialchars($payment['section_name'] ?? 'N/A') ?></td>
    <td><?= htmlspecialchars($payment['fee_group_name'] ?? 'N/A') ?></td>
    <td class="text-right">
        <strong style="color: #82af6f;"> <?= number_format($payment['amount_paid'], 2) ?></strong>
    </td>
    <td class="text-right">
        <span style="color: #f79263;"> <?= number_format($payment['fine_applied'], 2) ?></span>
    </td>
    <td class="text-right">
        <span style="color: #d15b47;"> <?= number_format($payment['discount_applied'], 2) ?></span>
    </td>
    <td class="center">
        <span class="label label-info"><?= ucfirst($payment['payment_mode']) ?></span>
    </td>
    <td><?= htmlspecialchars($payment['remarks'] ?? '-') ?></td>
</tr>
<?php endforeach; ?>

<!-- Summary Row -->
<tr style="background-color: #f5f5f5; font-weight: bold;">
    <td colspan="8" class="text-right">PAGE TOTAL:</td>
    <td class="text-right">
        <?= number_format(array_sum(array_column($payments, 'amount_paid')), 2) ?>
    </td>
    <td class="text-right">
        <?= number_format(array_sum(array_column($payments, 'fine_applied')), 2) ?>
    </td>
    <td class="text-right">
        <?= number_format(array_sum(array_column($payments, 'discount_applied')), 2) ?>
    </td>
    <td colspan="2"></td>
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