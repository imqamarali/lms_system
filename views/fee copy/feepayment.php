<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Fee Collection</a>
                </li>
                <li class="active">Fee
                    Payments&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    (<?php echo $session['session_name'] ?? 'N/A' ?>)</li>
            </ul>
        </div>
        <div class="page-content">
            <div class="widget-box">
                <div class="widget-header">
                    <?php if ($student != null) { ?>
                    <h5 class="widget-title" style="font-size:small">
                        <a href="index.php?r=students/students_profile&id=<?= $student['student_id'] ?>&flag=fee">
                            <?php echo htmlspecialchars($student['std_name']); ?> -
                            <?php echo htmlspecialchars($student['class_name']); ?>
                            (<?php echo htmlspecialchars($student['section_name']); ?>)
                        </a>

                    </h5>
                    <?php } ?>
                    <form method="post" style="display: contents;">
                        <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />
                        <input type="hidden" name="for" value="search" />
                        <div class="widget-toolbar" style="padding: 8px 10px">
                            <button type="submit" class="ace-icon fa fa-search icon-on-right bigger-110"
                                style="cursor: pointer; background: transparent; border: none;"></button>
                        </div>
                        <div class="widget-toolbar" style="padding: 8px 10px">
                            <input type="text" value="<?= $_POST['name'] ?? '' ?>" class="form-control" name="name"
                                placeholder="Enter Student Name" />
                        </div>
                        <div class="widget-toolbar" style="padding: 8px 10px">
                            <input type="text" value="<?= $_POST['roll_no'] ?? '' ?>" class="form-control"
                                name="roll_no" placeholder="Enter Roll Number" />
                        </div>
                        <div class="widget-toolbar" style="padding: 8px 10px">

                            <input type="text" value="<?= $_POST['admission_no'] ?? '' ?>" class="form-control"
                                name="admission_no" placeholder="Enter Admission No" />
                        </div>
                    </form>
                </div>
                <div class="widget-body">
                    <div class="widget-main padding-2">


                        <table class="table table-striped table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Fees Group</th>
                                    <th>Fees Code</th>
                                    <th>Due Date</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Payment Date</th>
                                    <th>Payment Id</th>
                                    <th>Paid</th>
                                    <th>Balance</th>
                                    <th>Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $total_fee = 0;
                                $total_fee1 = 0;
                                $total_fee2 = 0;
                                $total_fee3 = 0;
                                $total_paid = 0;
                                $total_balance = 0;
                                $total_fine = 0;

                                $index = 1;
                                if ($student != null) {
                                    $discount_type = $fee_info['discount_type'];
                                    $discount_value = $fee_info['discount_value'];
                                    foreach ($fee_info['fee_codes'] as $codes) {
                                        $paid = false;
                                        $new_amount_paid = 0;
                                        if ($codes['payment_id']) {
                                            $new_amount_paid = $codes['amount_paid'];
                                            $paid = true;
                                        }
                                        $amount = $codes['amount'];
                                        if ($codes['discount_applied'] != null) {
                                            $amount = $amount - $codes['discount_applied'];
                                        }

                                        $due_date = $codes['due_date'];
                                        $fine_type = $codes['fine_type'];
                                        $fine_value = $codes['fine_value'];
                                        $fine = 0;
                                        $current_date = date('Y-m-d');
                                        if (strtotime($current_date) > strtotime($due_date)) {
                                            if ($fine_type === "Fixed Amount") {
                                                $fine = $fine_value;
                                            } elseif ($fine_type === "Percentage") {
                                                $fine = ($amount * $fine_value) / 100;
                                            }
                                        }

                                        $discount = $codes['amount'] - $codes['discount_applied'];
                                        $total_amount_display = ($amount + $fine) - $codes['discount_applied'];


                                        $thisbalance = (($codes['amount'] + $fine) - $codes['discount_applied']) - $new_amount_paid;



                                        $total_fee += ($codes['amount']);
                                        $total_fee1 += $fine;
                                        $total_fee2 += $codes['discount_applied'];
                                        $total_fee3 += ($codes['amount'] + $fine) - $codes['discount_applied'];

                                        $total_fine += $fine;
                                        $total_paid += $new_amount_paid;
                                        $total_balance += $thisbalance;


                                ?>
                                <tr style="font-size: x-small; <?php if ($fine > 0 && $thisbalance > 1) {
                                                                            echo "background: #f2dede";
                                                                        } ?>"
                                    data-fee-group="<?= $fee_info['fee_group'] . '(' . $codes['name'] . ')' ?>"
                                    data-fee-code="<?= $codes['fee_code'] ?>" data-amount="<?= $codes['amount'] ?>"
                                    data-due-date="<?= $codes['due_date'] ?>" data-fine="<?= $fine ?>"
                                    data-student-id="<?= $student['student_id']; ?>"
                                    data-fee-structure-id="<?= $fee_info['fee_structure_id']; ?>"
                                    data-transaction-id="<?= $codes['transaction_id']; ?>"
                                    data-payment-id="<?= $codes['payment_id']; ?>"
                                    data-fee_master_codes_id="<?= $codes['fee_master_codes_id'] ?>">
                                    <td><?= $index++; ?></td>
                                    <td><?= $fee_info['fee_group'] . '(' . $codes['name'] . ')' ?></td>
                                    <td><?= $codes['fee_code'] ?></td>
                                    <td><?= $codes['due_date'] ?>
                                    </td>


                                    <td>
                                        <div
                                            style="display: flex; align-items: center; justify-content: space-between; gap: 10px;">
                                            <?php
                                                    if ($fine > 0) {
                                                        if ($codes['discount_applied'] > 0) {
                                                            echo "<span style=\"text-decoration: line-through; color: red;\">" .
                                                                htmlspecialchars($codes['amount']) . " + " . htmlspecialchars($fine) .
                                                                "<label style=\"text-decoration: line-through;font-size: x-small; color: green\">&nbsp;&nbsp; - " . htmlspecialchars($codes['discount_applied']) . "</lable>" .
                                                                " </span>";
                                                        } else {
                                                            echo "<span style=\"text-decoration: line-through; color: red;\">" .
                                                                htmlspecialchars($codes['amount']) . " + " . htmlspecialchars($fine) .
                                                                "</span>";
                                                        }
                                                    } else {
                                                        if ($codes['discount_applied'] > 0) {
                                                            echo "<span>" .
                                                                htmlspecialchars($codes['amount']) . "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; " .
                                                                "<label style=\"font-size: x-small; color: green\">&nbsp;&nbsp; - " . htmlspecialchars($codes['discount_applied']) . "</lable>" .
                                                                " </span>";
                                                        } else {
                                                            echo "<span>" .
                                                                htmlspecialchars($codes['amount']) .
                                                                "</span>";
                                                        }
                                                    }
                                                    echo "<span style=\"font-weight: bold;\">" .
                                                        htmlspecialchars(($codes['amount'] + $fine) - $codes['discount_applied']) .
                                                        "</span>";

                                                    ?>
                                        </div>
                                    </td>


                                    <td align="center"><?php if ($paid) {
                                                                    echo "<span class=\"label label-success arrowed-in arrowed-in-right\">Paid</span>";
                                                                } else {
                                                                    echo "<span class=\"label arrowed\"><s>Unpaid</s></span>";
                                                                } ?></td>
                                    <td align="center"><?= $codes['payment_date'] ?></td>
                                    <td align="center"><?= $codes['transaction_id'] ?></td>
                                    <td align="center"><?= $codes['amount_paid'] ?></td>
                                    <td align="center"><?= $thisbalance ?></td>

                                    <td align="center"><?= $codes['remarks'] ?></td>


                                </tr>

                                <?php } ?>
                                <tr>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th>
                                        <div
                                            style="display: flex; align-items: center; justify-content: space-between; gap: 10px;">
                                            <span>
                                                <?= htmlspecialchars($total_fee) . " &nbsp;&nbsp; " . htmlspecialchars($total_fee1) ?>
                                                <label>&nbsp;&nbsp;
                                                    <?= $total_fee2 > 0 ?  htmlspecialchars($total_fee2) : '' ?>
                                                    </lable>
                                            </span>

                                            <span style="font-weight: bold;">
                                                <?= htmlspecialchars($total_fee3) ?>
                                            </span>
                                        </div>
                                    </th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th><?= $total_paid ?></th>
                                    <th><?= $total_balance ?></th>
                                    <th></th>
                                </tr>
                                <?php } else { ?>
                                <tr>
                                    <td colspan="11" align="center"> No Student</td>
                                </tr>
                                <?php } ?>

                            </tbody>
                        </table>


                    </div>
                </div>
            </div><!-- /.page-content -->
        </div>
    </div>
</div>