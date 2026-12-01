<?php

use yii\helpers\Html;

$this->title = 'JazzCash Payment Checkout';
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    .jazzcash-form {
        background: white;
        padding: 20px;
        border: 1px solid #d5d5d5;
        border-radius: 8px;
    }

    .jazzcash-logo {
        width: 200px;
        margin: 20px auto;
        display: block;
    }

    .amount-display {
        background: linear-gradient(135deg, #ff6600 0%, #cc5200 100%);
        color: white;
        padding: 20px;
        border-radius: 8px;
        text-align: center;
        margin: 20px 0;
    }

    .amount-display .amount-value {
        font-size: 36px;
        font-weight: 700;
        margin: 10px 0;
    }

    .fee-breakdown-item {
        padding: 8px 12px;
        background: #fff5f0;
        border-left: 3px solid #ff6600;
        margin-bottom: 8px;
        display: flex;
        justify-content: space-between;
        font-size: 13px;
    }

    .payment-steps {
        background: #fff5f0;
        padding: 15px;
        border-radius: 6px;
        margin: 20px 0;
        border-left: 4px solid #ff6600;
    }

    .payment-steps ol {
        margin: 10px 0;
        padding-left: 20px;
    }

    .payment-steps li {
        margin: 8px 0;
        font-size: 13px;
    }
</style>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Home</a>
                </li>
                <li><a href="index.php?r=onlinepayments/dashboard&student_id=<?= $transaction['student_id'] ?>">Online
                        Payment</a></li>
                <li class="active">JazzCash Checkout</li>
            </ul>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-md-10 col-md-offset-1">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-large"
                            style="background: linear-gradient(135deg, #ff6600 0%, #cc5200 100%);">
                            <h3 class="widget-title" style="color: white;">
                                <i class="ace-icon fa fa-mobile-phone"></i>
                                Pay with JazzCash
                            </h3>
                            <div class="widget-toolbar no-border">
                                <span class="label label-warning arrowed-in arrowed-in-right">
                                    <i class="ace-icon fa fa-lock"></i> Secure Payment
                                </span>
                            </div>
                        </div>

                        <div class="widget-body">
                            <div class="widget-main padding-12">
                                <div class="row">
                                    <!-- Left Column - Student & Fee Info -->
                                    <div class="col-sm-5">
                                        <!-- JazzCash Logo -->
                                        <div
                                            style="text-align: center; padding: 20px; background: #fff5f0; border-radius: 8px; margin-bottom: 20px;">
                                            <svg class="jazzcash-logo" viewBox="0 0 200 60"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <rect width="200" height="60" fill="#ff6600" rx="8" />
                                                <text x="100" y="35" font-family="Arial, sans-serif" font-size="24"
                                                    font-weight="bold" fill="white" text-anchor="middle">JazzCash</text>
                                            </svg>
                                        </div>

                                        <!-- Student Info -->
                                        <h5 class="header smaller lighter orange" style="margin-top: 0;">
                                            <i class="ace-icon fa fa-user"></i>
                                            Student Information
                                        </h5>
                                        <div class="profile-user-info profile-user-info-striped">
                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Name</div>
                                                <div class="profile-info-value">
                                                    <strong><?= htmlspecialchars($student['student_name']) ?></strong>
                                                </div>
                                            </div>
                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Admission No</div>
                                                <div class="profile-info-value">
                                                    <?= htmlspecialchars($student['admission_no']) ?></div>
                                            </div>
                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Class</div>
                                                <div class="profile-info-value">
                                                    <?= htmlspecialchars($student['class_name']) ?>
                                                    (<?= htmlspecialchars($student['section_name']) ?>)
                                                </div>
                                            </div>
                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Mobile</div>
                                                <div class="profile-info-value">
                                                    <?= htmlspecialchars($student['mobile_number']) ?></div>
                                            </div>
                                        </div>

                                        <div class="space-12"></div>

                                        <!-- Fee Breakdown -->
                                        <h5 class="header smaller lighter orange">
                                            <i class="ace-icon fa fa-list"></i>
                                            Fee Breakdown
                                        </h5>
                                        <?php if (!empty($fee_details)): ?>
                                            <?php foreach ($fee_details as $fee): ?>
                                                <div class="fee-breakdown-item">
                                                    <span><?= htmlspecialchars($fee['fee_name'] ?? 'Fee Payment') ?></span>
                                                    <strong>Rs. <?= number_format($fee['balance_amount'], 2) ?></strong>
                                                </div>
                                            <?php endforeach; ?>
                                        <?php endif; ?>

                                        <!-- Total Amount -->
                                        <div class="amount-display">
                                            <div style="font-size: 14px; opacity: 0.9;">Total Amount</div>
                                            <div class="amount-value">Rs.
                                                <?= number_format($transaction['amount'], 2) ?></div>
                                        </div>
                                    </div>

                                    <!-- Right Column - Payment Form -->
                                    <div class="col-sm-7">
                                        <h5 class="header smaller lighter orange" style="margin-top: 0;">
                                            <i class="ace-icon fa fa-mobile-phone"></i>
                                            Enter JazzCash Mobile Wallet Details
                                        </h5>

                                        <form id="jazzcash-payment-form">
                                            <div class="form-group">
                                                <label for="mobile_number">
                                                    <i class="ace-icon fa fa-mobile orange"></i>
                                                    Mobile Number <span class="red">*</span>
                                                </label>
                                                <input type="tel" class="form-control" id="mobile_number"
                                                    placeholder="03XX-XXXXXXX"
                                                    value="<?= htmlspecialchars($student['mobile_number']) ?>"
                                                    pattern="[0-9]{4}-[0-9]{7}" required>
                                                <small class="help-block">Enter your JazzCash registered mobile
                                                    number</small>
                                            </div>

                                            <div class="form-group">
                                                <label for="account_name">
                                                    <i class="ace-icon fa fa-user orange"></i>
                                                    Account Name <span class="red">*</span>
                                                </label>
                                                <input type="text" class="form-control" id="account_name"
                                                    value="<?= htmlspecialchars($student['student_name']) ?>" required>
                                            </div>

                                            <div class="form-group">
                                                <label for="cnic">
                                                    <i class="ace-icon fa fa-id-card orange"></i>
                                                    CNIC <span class="red">*</span>
                                                </label>
                                                <input type="text" class="form-control" id="cnic"
                                                    placeholder="XXXXX-XXXXXXX-X" pattern="[0-9]{5}-[0-9]{7}-[0-9]{1}"
                                                    required>
                                                <small class="help-block">Required for JazzCash verification</small>
                                            </div>

                                            <!-- Payment Instructions -->
                                            <div class="payment-steps">
                                                <h6 style="margin-top: 0; color: #ff6600;">
                                                    <i class="fa fa-info-circle"></i> Payment Process:
                                                </h6>
                                                <ol>
                                                    <li>Click "Proceed to Payment" button</li>
                                                    <li>You will receive a USSD code on your Jazz number</li>
                                                    <li>Dial the code to authorize payment from your JazzCash wallet
                                                    </li>
                                                    <li>Payment confirmation will be instant</li>
                                                </ol>
                                            </div>

                                            <div class="space-12"></div>

                                            <div class="clearfix">
                                                <button type="submit" class="btn btn-warning btn-lg btn-block"
                                                    id="pay-button" style="background: #ff6600; border-color: #ff6600;">
                                                    <i class="ace-icon fa fa-lock"></i>
                                                    Proceed to Payment (Rs.
                                                    <?= number_format($transaction['amount'], 2) ?>)
                                                </button>
                                            </div>

                                            <div class="space-8"></div>

                                            <a href="index.php?r=onlinepayments/dashboard&student_id=<?= $transaction['student_id'] ?>"
                                                class="btn btn-default btn-block">
                                                <i class="ace-icon fa fa-arrow-left"></i>
                                                Back to Dashboard
                                            </a>
                                        </form>

                                        <!-- Security Notice -->
                                        <div class="alert alert-warning"
                                            style="margin-top: 20px; background: #fff3e0; border-color: #ff6600;">
                                            <i class="ace-icon fa fa-shield"></i>
                                            <strong>Secure Payment:</strong> Your payment is processed through
                                            JazzCash's secure gateway.
                                            All transactions are encrypted and protected.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#jazzcash-payment-form').on('submit', function(e) {
            e.preventDefault();

            const mobileNumber = $('#mobile_number').val();
            const accountName = $('#account_name').val();
            const cnic = $('#cnic').val();

            if (!mobileNumber || !accountName || !cnic) {
                Swal.fire({
                    icon: 'error',
                    title: 'Missing Information',
                    text: 'Please fill in all required fields',
                    confirmButtonColor: '#ff6600'
                });
                return;
            }

            // Show processing
            Swal.fire({
                title: 'Processing Payment...',
                html: `
                <div style="padding: 30px;">
                    <div style="font-size: 64px; color: #ff6600; margin-bottom: 20px;">
                        <i class="fa fa-mobile-phone fa-spin"></i>
                    </div>
                    <p style="font-size: 16px; margin: 15px 0;">Connecting to JazzCash</p>
                    <p style="font-size: 13px; color: #666;">Please check your phone for USSD prompt...</p>
                </div>
            `,
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false
            });

            // Call JazzCash API
            $.ajax({
                url: 'index.php?r=onlinepayments/process-jazzcash-payment',
                type: 'POST',
                data: JSON.stringify({
                    transaction_id: <?= $transaction['id'] ?>,
                    mobile_number: mobileNumber,
                    account_name: accountName,
                    cnic: cnic,
                    amount: <?= $transaction['amount'] ?>
                }),
                contentType: 'application/json',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Payment Request Sent!',
                            html: `
                            <div style="padding: 20px;">
                                <p>A USSD payment request has been sent to: <strong>${mobileNumber}</strong></p>
                                <div style="background: #fff3e0; padding: 15px; border-radius: 6px; margin: 15px 0; border-left: 4px solid #ff6600;">
                                    <i class="fa fa-info-circle" style="color: #ff6600;"></i>
                                    <span style="margin-left: 5px; color: #663c00;">
                                        Please check your phone and complete the USSD payment authorization.
                                    </span>
                                </div>
                                <p style="font-size: 13px; color: #666;">
                                    Transaction Ref: <strong>${response.transaction_ref}</strong>
                                </p>
                            </div>
                        `,
                            confirmButtonText: 'I have completed payment',
                            confirmButtonColor: '#ff6600',
                            showCancelButton: true,
                            cancelButtonText: 'Cancel',
                            allowOutsideClick: false
                        }).then((result) => {
                            if (result.isConfirmed) {
                                verifyPayment(response.transaction_ref);
                            } else {
                                window.location.href =
                                    'index.php?r=onlinepayments/callback&transaction_id=<?= $transaction['id'] ?>&status=failed';
                            }
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Payment Failed',
                            text: response.message || 'Unable to process payment',
                            confirmButtonColor: '#d33'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Connection Error',
                        text: 'Unable to connect to JazzCash. Please try again.',
                        confirmButtonColor: '#d33'
                    });
                }
            });
        });
    });

    function verifyPayment(transactionRef) {
        Swal.fire({
            title: 'Verifying Payment...',
            html: '<i class="fa fa-spinner fa-spin fa-3x" style="color: #ff6600;"></i>',
            showConfirmButton: false,
            allowOutsideClick: false
        });

        $.ajax({
            url: 'index.php?r=onlinepayments/verify-jazzcash-payment',
            type: 'POST',
            data: JSON.stringify({
                transaction_ref: transactionRef
            }),
            contentType: 'application/json',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Payment Successful!',
                        text: 'Your fee has been paid successfully via JazzCash',
                        confirmButtonColor: '#ff6600',
                        showConfirmButton: true,
                        allowOutsideClick: false
                    }).then(() => {
                        window.location.href =
                            'index.php?r=onlinepayments/callback&transaction_id=<?= $transaction['id'] ?>&status=success';
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Payment Not Completed',
                        text: response.message || 'Payment verification failed',
                        confirmButtonColor: '#d33'
                    }).then(() => {
                        window.location.href =
                            'index.php?r=onlinepayments/callback&transaction_id=<?= $transaction['id'] ?>&status=failed';
                    });
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Verification Failed',
                    text: 'Unable to verify payment status. Please contact support.',
                    confirmButtonColor: '#d33'
                });
            }
        });
    }
</script>