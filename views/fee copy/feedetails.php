<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Fee Collection</a>
                </li>
                <li class="active">Fee Details</li>

            </ul>

            <div class="nav-search" id="nav-search">
                <form class="form-search" method="post" action="index.php?r=fee/feedetails">
                    <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />
                    <div class="widget-toolbar" style=" line-height: 16px;position: relative;">
                        <select class="chosen-select" data-placeholder="student_id" name="student_id"
                            onchange="this.form.submit()">
                            <option value="">Select Student</option>
                            <?php foreach ($students as $std): ?>
                                <option value="<?= htmlspecialchars($std['student_id']) ?>"
                                    <?= isset($_POST['student_id']) && $_POST['student_id'] == $std['student_id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($std['std_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </form>
            </div><!-- /.nav-search -->

        </div>

        <?php if ($student != null) {

        ?>

            <div class="row" style="margin: 2px; ">
                <div class="col-xs-12 col-sm-3 widget-container-col"
                    id="widget-container-col-<?php echo $student['student_id']; ?>" style="margin-right: -18px;">
                    <div class="widget-box" id="widget-box-<?php echo $student['student_id']; ?>">

                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <div class="row">
                                    <div class="col-xs-4" style="margin-top: 5px;">
                                        <img src="https://cdn.pixabay.com/photo/2015/03/04/22/35/avatar-659652_640.png"
                                            alt="Student Photo" class="img-responsive"
                                            style="max-width: 100%; height: auto; border: 2px solid #ddd; border-radius: 5px; box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);">
                                    </div>


                                    <div class="col-xs-8">
                                        <ul class="list-unstyled">
                                            <div class="widget-header">
                                                <h5 class="widget-title" style="font-size:small">
                                                    <a
                                                        href="index.php?r=students/students_profile&id=<?= $student['student_id'] ?>&flag=fee">
                                                        <?php echo htmlspecialchars($student['std_name']); ?> -
                                                        <?php echo htmlspecialchars($student['class_name']); ?>
                                                        (<?php echo htmlspecialchars($student['section_name']); ?>)
                                                    </a>

                                                </h5>
                                            </div>
                                            <li style="color: black">
                                                <strong>Session:</strong>
                                                <aa style="cursor: pointer;">
                                                    <?php echo htmlspecialchars($student['session_name'] ?? ''); ?></a>
                                            </li>
                                            <li>
                                                <strong>Admission No:</strong>
                                                <a style="cursor: pointer;">
                                                    <?php echo htmlspecialchars($student['admission_no']); ?></a>

                                            </li>
                                            <li><strong>Roll No:</strong>
                                                <a style="cursor: pointer;">
                                                    <?php echo htmlspecialchars($student['roll_no']); ?></a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                            </div>

                        </div>
                    </div>
                    <!-- <div class="widget-box" id="widget-box-<?php echo $student['student_id']; ?>">
                    <div class="profile-contact-info">
                        <div class="profile-contact-links align-center">
                            <?php if ($can['can_edit']) { ?>
                            </a><a href="#" class="btn btn-link">
                                <i class="ace-icon fa fa-envelope bigger-120 pink"></i>
                                Send a message
                            </a>
                            <?php } ?>
                        </div>
                    </div>
                </div> -->

                </div>


                <div class="col-xs-12 col-sm-9 widget-container-col"
                    id="widget-container-col-<?php echo $student['student_id']; ?>" style="    margin-right: -18px;">
                    <div class="widget-box" id="widget-box-<?php echo $student['student_id']; ?>">

                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <div class="row">
                                    <div class="col-xs-12">
                                        <div class="widget-header">
                                            <h5 class="widget-title"><?= $fee_info['fee_group'] ?></h5>
                                        </div>
                                        <ul class="list-unstyled"
                                            style="display: flex; flex-wrap: wrap; gap: 10px; padding: 0; margin: 0;">
                                            <?php foreach ($fee_info['fee_codes'] as $codes) { ?>
                                                <li style="color: black; list-style: none;">
                                                    <form action="index.php?r=fee/master" method="POST"
                                                        style="display: inline;">
                                                        <input type="hidden" name="_csrf"
                                                            value="<?= Yii::$app->request->getCsrfToken() ?>" />
                                                        <input type="hidden" name="fee_group_id"
                                                            value="<?= $fee_info['fee_group_id'] ?>">
                                                        <input type="hidden" name="search" value="1">
                                                        <button type="submit" class="btn btn-link p-0"
                                                            style="font-size: small;">
                                                            <?= $codes['name'] ?>
                                                        </button>
                                                    </form>
                                                </li>
                                            <?php } ?>
                                        </ul>
                                    </div>

                                </div>

                            </div>

                        </div>
                    </div>
                </div>


            </div>
            <div class="col-xs-12 col-sm-12 widget-container-col" style="margin-top: 3px;">


                <div class="widget-body">
                    <div class="widget-main padding-2">


                        <table class="table table-striped table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th><input type="checkbox"></th>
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
                                    <th>Action</th>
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
                                        <td><input type="checkbox"></td>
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
                                        <td align="center"><?= $thisbalance  ?></td>

                                        <td align="center"><?= $codes['remarks'] ?></td>

                                        <td align="center">
                                            <?php if ($paid) { ?>
                                                <i class="fa fa-undo action-revert-payment"
                                                    style="font-size: small; cursor: <?= $can['can_edit'] == 1 ? 'pointer' : 'not-allowed'; ?>; color: <?= $can['can_edit'] == 1 ? '#007bff' : '#d6d6d6'; ?>; padding-right: 10px;"
                                                    data-bs-toggle="tooltip" data-bs-placement="top" title="Revert Payment"
                                                    <?= $can['can_edit'] == 1 ? 'data-toggle="modal" data-target="#revertModal"' : ''; ?>></i>



                                            <?php  } else { ?>
                                                <i class="fa fa-plus action-add-payment"
                                                    style="font-size: medium;cursor: <?= $can['can_edit'] == 1 ? 'pointer' : 'not-allowed'; ?>;padding-right: 10px;"
                                                    <?= $can['can_edit'] == 1 ? 'data-toggle="modal" data-target="#paymentModal"' : ''; ?>></i>
                                            <?php } ?>
                                            <i class="fa fa-print"
                                                style="font-size: medium;cursor: <?= $can['can_edit'] == 1 ? 'pointer' : 'not-allowed'; ?>;padding-right: 10px;"
                                                <?= $can['can_edit'] == 1 ? 'data-toggle="modal"' : ''; ?>></i>
                                        </td>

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
                                                    <?= $total_fee2 > 0 ?  htmlspecialchars($total_fee2) : '' ?> </lable>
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
                                    <th></th>
                                </tr>
                            </tbody>
                        </table>


                    </div>
                </div>
            </div>
    </div>

<?php } ?>


<!-- Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1" role="dialog" aria-labelledby="paymentModalLabel"
    aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <div class="widget-box">
                <div class="widget-header">
                    <h5 class="widget-title" id="class">Add Payment Details</h5>

                    <div class="widget-toolbar">
                        <span class="close" data-dismiss="modal" aria-label="Close" aria-hidden="true"
                            style="padding: 8px;font-size: 20px;color: black;">&times;</span>
                    </div>
                    <div class="widget-toolbar">
                        <span class="close" data-dismiss="modal" aria-label="Close" aria-hidden="true"
                            style="padding: 8px;font-size: 20px;color: black;" id="class"></span>
                    </div>
                </div>
                <div class="widget-body">
                    <div class="widget-main">
                        <form action="index.php?r=fee/feedetails" method="POST">
                            <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />
                            <input type="hidden" name="fee_master_code" id="fee_master_code" required />
                            <input type="hidden" name="flag" id="flag" value="add_new" required />
                            <input type="hidden" name="students_id" id="students_id" value="add_new" required />
                            <input type="hidden" name="fee_structure_id" id="fee_structure_id" value="add_new"
                                required />
                            <div class="form-row">
                                <!-- Class Field (left side) -->
                                <div class="form-group col-md-6">
                                    <label for="class">Class</label>
                                    <input type="text" class="form-control" id="class" name="class" value=""
                                        readonly>
                                </div>
                                <!-- Date Field (right side) -->
                                <div class="form-group col-md-6">
                                    <label for="date">Date</label>
                                    <input type="date" class="form-control" value="<?php echo date('Y-m-d'); ?>"
                                        id="date" name="date" required
                                        style="background-color: #f8f9fa; border: 1px solid #ced4da; border-radius: 4px; padding: 6px 12px; font-size: 14px; color: #495057;">
                                </div>
                            </div>
                            <div class="form-row">
                                <!-- Discount Group Field (right side) -->
                                <div class="form-group col-md-6">
                                    <label for="discount">Discount Group</label>
                                    <select class="form-control" id="discount" name="discount"
                                        style="background-color: #f8f9fa; border: 1px solid #ced4da; border-radius: 4px; padding: 6px 12px; font-size: 14px; color: #495057;"
                                        onchange="updateDiscountAmount()">
                                        <option value="">Select</option>
                                        <?php
                                        foreach ($fee_discount as $discount) {
                                            echo '<option value="' . $discount['discount_id'] . '" 
                                                data-type="' . $discount['discount_type'] . '" 
                                                data-value="' . $discount['discount_value'] . '">'
                                                . $discount['name'] .
                                                '</option>';
                                        }
                                        ?>
                                    </select>
                                </div>
                                <!-- Discount Amount Field (left side) -->
                                <div class="form-group col-md-6">
                                    <label for="discountAmount">Discount</label>
                                    <input type="number" class="form-control" id="discountAmount"
                                        name="discountAmount" readonly
                                        style="background-color: #f8f9fa; border: 1px solid #ced4da; border-radius: 4px; padding: 6px 12px; font-size: 14px; color: #495057;"
                                        value="0" required>
                                </div>
                            </div>

                            <div class="form-row">
                                <!-- Amount Field (left side) -->
                                <div class="form-group col-md-6">
                                    <label for="amount">Amount</label>&nbsp;&nbsp;&nbsp;<s id="new_amount"></s>

                                    <input type="number" class="form-control" id="amount" name="amount" readonly
                                        style="background-color: #f8f9fa; border: 1px solid #ced4da; border-radius: 4px; padding: 6px 12px; font-size: 14px; color: #495057;"
                                        required>
                                </div>

                                <!-- Fine Field (right side) -->
                                <div class="form-group col-md-6">
                                    <label for="fine">Fine</label>
                                    <input type="number" class="form-control" id="fine" name="fine" readonly
                                        style="background-color: #f8f9fa; border: 1px solid #ced4da; border-radius: 4px; padding: 6px 12px; font-size: 14px; color: #495057;"
                                        required>
                                </div>
                            </div>

                            <div class="form-row">
                                <!-- Amount Field (left side) -->
                                <div class="form-group col-md-6">
                                    <label for="total_amount">Total</label>&nbsp;<span
                                        style="font-size: x-small;color: green;">[ (Amount+Fine) - Discount
                                        ]</span>
                                    <input type="number" class="form-control" id="total_amount" name="total_amount"
                                        readonly
                                        style="background-color: #f8f9fa; border: 1px solid #ced4da; border-radius: 4px; padding: 6px 12px; font-size: 14px; color: #495057;"
                                        required>
                                </div>
                                <!-- Payment Mode Field (right side) -->
                                <div class="form-group col-md-6">
                                    <label for="paymentMode">Payment Mode</label>
                                    <select class="form-control" id="paymentMode"
                                        style="background-color: #f8f9fa; border: 1px solid #ced4da; border-radius: 4px; padding: 6px 12px; font-size: 14px; color: #495057;"
                                        name="paymentMode" required>
                                        <option value="" selected>Select Payment Mode</option>
                                        <option value="Cash">Cash</option>
                                        <option value="Bank">Bank Transfer</option>
                                        <option value="Online Payment">Online Payment</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>

                            </div>
                            <div class="form-row">
                                <!-- Note Field (right side) -->
                                <div class="form-group col-md-12">
                                    <label for="note">Note</label>
                                    <textarea class="form-control" placeholder="Transaction Id or any comment"
                                        style="background-color: #f8f9fa; border: 1px solid #ced4da; border-radius: 4px; padding: 6px 12px; font-size: 14px; color: #495057;"
                                        id="note" name="note" required></textarea>
                                </div>
                            </div>

                            <div class="form-actions center">
                                <button type="submit" class="btn btn-sm btn-success">
                                    Save
                                    <i class="ace-icon fa fa-check "></i>
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="revertModal" tabindex="-1" role="dialog" aria-labelledby="revertModalLabel"
    aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="widget-box">
                <div class="widget-header">
                    <h5 class="widget-title" id="class">Revert Payment</h5>

                    <div class="widget-toolbar">
                        <span class="close" data-dismiss="modal" aria-label="Close" aria-hidden="true"
                            style="padding: 8px;font-size: 20px;color: black;">&times;</span>
                    </div>
                    <div class="widget-toolbar">
                        <span class="close" data-dismiss="modal" aria-label="Close" aria-hidden="true"
                            style="padding: 8px;font-size: 20px;color: black;" id="class"></span>
                    </div>
                </div>
                <div class="modal-body">
                    <form action="index.php?r=fee/feedetails" method="POST" id="revertForm">
                        <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />
                        <input type="hidden" name="payment_id" id="payment_id" required>
                        <input type="hidden" name="students_id" id="students_id" required>
                        <input type="hidden" name="revert" value="yesdoit">
                        <p>Are you sure you want to Delete? <span id="thisId"
                                style="font-size: medium;text-decoration: underline;">(N/A)</span> Payment Id.<br>
                            This action cannot be undone.</p>
                    </form>
                </div>

                <button type="submit" class="btn btn-sm btn-success" onclick="submitRevertForm()"
                    style="position: fixed;right: 9px;top: 86px;">
                    Yes, Revert
                    <i class="ace-icon fa fa-check "></i>
                </button>
            </div>
        </div>
    </div>
</div>
<link rel="stylesheet" href="path/to/bootstrap.min.css">
<script src="path/to/bootstrap.bundle.min.js"></script>

<script>
    $(document).ready(function() {
        // Bind click event to the Add Payment button
        $('.action-add-payment').on('click', function() {
            // Get the closest row to fetch data attributes
            let row = $(this).closest('tr');
            // Extract data attributes
            let feeGroup = row.data('fee-group');
            let feeCode = row.data('fee-code');
            let feeCodeId = row.data('fee_master_codes_id');
            let students_id = row.data('student-id');
            let fee_structure_id = row.data('fee-structure-id');
            let amount = row.data('amount');
            let dueDate = row.data('due-date');
            let fine = row.data('fine');
            let amount1 = parseFloat(row.data('amount')) || 0;
            let fine1 = parseFloat(row.data('fine')) || 0;
            const originalAmount = amount1 + fine1;


            // Populate modal fields
            $("#paymentModal #fee_master_code").val(feeCodeId);
            $('#paymentModal #class').val(feeGroup); // Fee Group
            $('#paymentModal #amount').val(amount); // Amount
            // $('#new_amount').html(amount); // Amount
            $('#paymentModal #date').val(dueDate); // Due Date
            $('#paymentModal #fine').val(fine);
            $('#paymentModal #total_amount').val(originalAmount);
            $('#paymentModal #students_id').val(students_id);
            $('#paymentModal #fee_structure_id').val(fee_structure_id);

            $('#paymentModal #discount').val('');
            $('#paymentModal #discountAmount').val(0);
            $('#paymentModal #paymentMode').val('cash');
            $('#paymentModal #note').val('');
        });

        $('.action-revert-payment').on('click', function() {
            // Get the closest row to fetch data attributes
            let row = $(this).closest('tr');
            let transaction_id = row.data('transaction-id');
            let payment_id = row.data('payment-id');
            let students_id = row.data('student-id');
            $("#revertModal #payment_id").val(payment_id);
            $("#revertModal #students_id").val(students_id);
            $("#revertModal #thisId").text(transaction_id);
        });

    });


    function updateDiscountAmount() {
        const amountField = document.getElementById('amount');
        const fineField = document.getElementById('fine');
        const newAmountField = document.getElementById('new_amount');
        const discountDropdown = document.getElementById('discount');
        const discountField = document.getElementById('discountAmount');
        const totalAmountField = document.getElementById('total_amount');

        const selectedOption = discountDropdown.options[discountDropdown.selectedIndex];
        const discountType = selectedOption.getAttribute('data-type');
        const discountValue = parseFloat(selectedOption.getAttribute('data-value')) || 0;

        if (!newAmountField.textContent) {
            newAmountField.textContent = amountField.value;
        }

        const originalAmount = parseFloat(newAmountField.textContent) || 0;
        const fine = parseFloat(fineField.value) || 0;
        let discount = 0;

        if (!selectedOption.value) {
            discountField.value = 0;
            amountField.value = originalAmount.toFixed(2); // Reset to original amount
            totalAmountField.value = (originalAmount + fine).toFixed(2); // Reset total amount
            return;
        }

        if (discountType === 'Fix Amount') {
            discount = discountValue; // Direct fixed amount
            discountField.value = discount.toFixed(2);
        } else if (discountType === 'Percentage') {
            discount = ((discountValue / 100) * originalAmount).toFixed(2); // Calculate percentage
            discountField.value = discount;
        }

        // Update displayed amount after discount
        const newAmount = originalAmount - discount;
        amountField.value = newAmount.toFixed(2);

        // Calculate total amount: [(Amount + Fine) - Discount]
        const totalAmount = newAmount + fine;
        totalAmountField.value = totalAmount.toFixed(2);
    }


    function submitRevertForm() {
        document.getElementById('revertForm').submit();
    }
</script>