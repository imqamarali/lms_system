<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Pending Payment Approvals';
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Home</a>
                </li>
                <li>
                    <a href="<?= Url::to(['onlinepayments/admindashboard']) ?>">Online Payments</a>
                </li>
                <li class="active">Pending Approvals</li>
            </ul>

            <div class="nav-search" id="nav-search">
                <span class="input-icon">
                    <a href="<?= Url::to(['onlinepayments/admindashboard']) ?>" class="btn btn-info btn-sm">
                        <span class="ace-icon fa fa-arrow-left icon-on-left"></span>
                        Back to Dashboard
                    </a>
                </span>
            </div>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-xs-12">

                    <div class="widget-box">
                        <div class="widget-header widget-header-blue widget-header-flat">
                            <h4 class="widget-title lighter">
                                <i class="ace-icon fa fa-clock-o"></i>
                                Payments Pending Approval (<?= count($pending_payments) ?>)
                            </h4>
                            <div class="widget-toolbar">
                                <span class="badge badge-warning"><?= count($pending_payments) ?> pending</span>
                            </div>
                        </div>

                        <div class="widget-body">
                            <div class="widget-main no-padding">
                                <?php if (empty($pending_payments)): ?>
                                <div class="alert alert-info" style="margin: 20px;">
                                    <i class="ace-icon fa fa-check-circle"></i>
                                    No payments pending approval at this time.
                                </div>
                                <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th class="center">#</th>
                                                <th>Student</th>
                                                <th>Receipt No</th>
                                                <th>Fee Type</th>
                                                <th>Amount</th>
                                                <th>Gateway</th>
                                                <th>Transaction ID</th>
                                                <th>Date/Time</th>
                                                <th>Status</th>
                                                <th class="center">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $index = 1; ?>
                                            <?php foreach ($pending_payments as $payment): ?>
                                            <tr id="payment-row-<?= $payment['payment_id'] ?>">
                                                <td class="center"><?= $index++ ?></td>
                                                <td>
                                                    <strong><?= Html::encode($payment['student_name']) ?></strong><br>
                                                    <small class="text-muted">
                                                        Adm: <?= Html::encode($payment['admission_no']) ?> |
                                                        Roll: <?= Html::encode($payment['roll_no']) ?><br>
                                                        <?= Html::encode($payment['class_name']) ?> -
                                                        <?= Html::encode($payment['section_name']) ?>
                                                    </small>
                                                </td>
                                                <td>
                                                    <strong><?= Html::encode($payment['receipt_number']) ?></strong>
                                                </td>
                                                <td>
                                                    <?= Html::encode($payment['fee_name'] ?? 'Fee Payment') ?>
                                                </td>
                                                <td>
                                                    <strong class="text-success">
                                                        Rs. <?= number_format($payment['amount_paid'], 2) ?>
                                                    </strong>
                                                </td>
                                                <td>
                                                    <span class="label label-info">
                                                        <?= strtoupper(Html::encode($payment['gateway'])) ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <small><?= Html::encode($payment['transaction_id']) ?></small>
                                                </td>
                                                <td>
                                                    <small>
                                                        <?= date('M d, Y', strtotime($payment['payment_date'])) ?><br>
                                                        <?= date('h:i A', strtotime($payment['created_at'])) ?>
                                                    </small>
                                                </td>
                                                <td class="center">
                                                    <span class="label label-warning label-lg">
                                                        <i class="ace-icon fa fa-clock-o"></i>
                                                        Pending Approval
                                                    </span>
                                                </td>
                                                <td class="center">
                                                    <div class="btn-group">
                                                        <button type="button" class="btn btn-xs btn-success approve-btn"
                                                            data-payment-id="<?= $payment['payment_id'] ?>"
                                                            data-student-name="<?= Html::encode($payment['student_name']) ?>"
                                                            data-amount="<?= number_format($payment['amount_paid'], 2) ?>">
                                                            <i class="ace-icon fa fa-check"></i>
                                                            Approve
                                                        </button>
                                                        <button type="button" class="btn btn-xs btn-danger reject-btn"
                                                            data-payment-id="<?= $payment['payment_id'] ?>"
                                                            data-student-name="<?= Html::encode($payment['student_name']) ?>"
                                                            data-amount="<?= number_format($payment['amount_paid'], 2) ?>">
                                                            <i class="ace-icon fa fa-times"></i>
                                                            Reject
                                                        </button>
                                                    </div>
                                                    <br><br>
                                                    <a href="<?= Url::to(['onlinepayments/dashboard', 'student_id' => $payment['student_id']]) ?>"
                                                        class="btn btn-xs btn-info" target="_blank">
                                                        <i class="ace-icon fa fa-eye"></i>
                                                        View Student
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div><!-- /.page-content -->
</div>
</div>


<script>
$(document).ready(function() {
    let currentPaymentId = null;

    // Approve Payment
    $(document).on('click', '.approve-btn', function() {
        const paymentId = $(this).data('payment-id');
        const studentName = $(this).data('student-name');
        const amount = $(this).data('amount');

        Swal.fire({
            title: 'Approve Payment?',
            html: `
                <div style="padding: 20px;">
                    <div style="font-size: 48px; color: #28a745; margin-bottom: 15px;">
                        <i class="fa fa-check-circle"></i>
                    </div>
                    <p><strong>Student:</strong> ${studentName}</p>
                    <p><strong>Amount:</strong> Rs. ${amount}</p>
                    <div style="background: #d4edda; padding: 15px; border-radius: 6px; margin-top: 15px; border-left: 4px solid #28a745;">
                        <i class="fa fa-info-circle" style="color: #155724;"></i>
                        <span style="color: #155724; margin-left: 5px;">This payment will be approved and reflected in fee records.</span>
                    </div>
                </div>
            `,
            icon: null,
            showCancelButton: true,
            confirmButtonText: '<i class="fa fa-check"></i> Yes, Approve',
            cancelButtonText: '<i class="fa fa-times"></i> Cancel',
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                const $btn = $(`.approve-btn[data-payment-id="${paymentId}"]`);
                $btn.prop('disabled', true).html(
                    '<i class="ace-icon fa fa-spinner fa-spin"></i> Approving...');

                $.ajax({
                    url: '<?= Url::to(['onlinepayments/approvepayment']) ?>',
                    type: 'POST',
                    data: {
                        payment_id: paymentId
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Approved!',
                                text: response.message,
                                timer: 2000,
                                showConfirmButton: false
                            }).then(() => {
                                // Remove the row with animation
                                $(`#payment-row-${paymentId}`).fadeOut(500,
                                    function() {
                                        $(this).remove();

                                        // Check if table is empty
                                        if ($('tbody tr').length ===
                                            0) {
                                            location.reload();
                                        }
                                    });
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: response.message,
                                confirmButtonColor: '#d33'
                            });
                            $btn.prop('disabled', false).html(
                                '<i class="ace-icon fa fa-check"></i> Approve');
                        }
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'An error occurred while approving the payment',
                            confirmButtonColor: '#d33'
                        });
                        $btn.prop('disabled', false).html(
                            '<i class="ace-icon fa fa-check"></i> Approve');
                    }
                });
            }
        });
    });

    // Show Rejection Modal
    $(document).on('click', '.reject-btn', function() {
        const paymentId = $(this).data('payment-id');
        const studentName = $(this).data('student-name');
        const amount = $(this).data('amount');

        Swal.fire({
            title: 'Reject Payment',
            html: `
                <div style="padding: 20px;">
                    <div style="font-size: 48px; color: #dc3545; margin-bottom: 15px;">
                        <i class="fa fa-times-circle"></i>
                    </div>
                    <p><strong>Student:</strong> ${studentName}</p>
                    <p><strong>Amount:</strong> Rs. ${amount}</p>
                    <div style="margin-top: 20px;">
                        <label style="text-align: left; display: block; margin-bottom: 8px;">
                            <strong>Rejection Reason:</strong> <span style="color: red;">*</span>
                        </label>
                        <textarea id="swal-rejection-reason" 
                                  class="swal2-textarea" 
                                  placeholder="Enter reason for rejection..."
                                  style="width: 100%; height: 100px; font-size: 14px; padding: 10px; border: 1px solid #ddd; border-radius: 4px;"></textarea>
                    </div>
                </div>
            `,
            icon: null,
            showCancelButton: true,
            confirmButtonText: '<i class="fa fa-ban"></i> Confirm Rejection',
            cancelButtonText: '<i class="fa fa-times"></i> Cancel',
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            reverseButtons: true,
            preConfirm: () => {
                const reason = document.getElementById('swal-rejection-reason').value
                    .trim();
                if (!reason) {
                    Swal.showValidationMessage('Please provide a reason for rejection');
                }
                return reason;
            }
        }).then((result) => {
            if (result.isConfirmed) {
                const reason = result.value;
                const $btn = $(`.reject-btn[data-payment-id="${paymentId}"]`);
                $btn.prop('disabled', true).html(
                    '<i class="ace-icon fa fa-spinner fa-spin"></i>');

                $.ajax({
                    url: '<?= Url::to(['onlinepayments/rejectpayment']) ?>',
                    type: 'POST',
                    data: {
                        payment_id: paymentId,
                        reason: reason
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Rejected!',
                                text: response.message,
                                timer: 2000,
                                showConfirmButton: false
                            }).then(() => {
                                // Remove the row with animation
                                $(`#payment-row-${paymentId}`).fadeOut(500,
                                    function() {
                                        $(this).remove();

                                        // Check if table is empty
                                        if ($('tbody tr').length ===
                                            0) {
                                            location.reload();
                                        }
                                    });
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: response.message,
                                confirmButtonColor: '#d33'
                            });
                            $btn.prop('disabled', false).html(
                                '<i class="ace-icon fa fa-times"></i> Reject');
                        }
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'An error occurred while rejecting the payment',
                            confirmButtonColor: '#d33'
                        });
                        $btn.prop('disabled', false).html(
                            '<i class="ace-icon fa fa-times"></i> Reject');
                    }
                });
            }
        });
    });

});

// Flash Messages
<?php if (Yii::$app->session->hasFlash('success')): ?>
Swal.fire({
    icon: 'success',
    title: 'Success!',
    text: '<?= Yii::$app->session->getFlash('success') ?>',
    timer: 3000,
    showConfirmButton: false
});
<?php endif; ?>

<?php if (Yii::$app->session->hasFlash('error')): ?>
Swal.fire({
    icon: 'error',
    title: 'Error!',
    text: '<?= Yii::$app->session->getFlash('error') ?>',
    confirmButtonColor: '#d33'
});
<?php endif; ?>
</script>