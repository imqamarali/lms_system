<?php

use yii\helpers\Html;

$this->title = 'EasyPaisa Payment Checkout';
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    .easypaisa-form {
        background: white;
        padding: 20px;
        border: 1px solid #d5d5d5;
        border-radius: 8px;
    }

    .easypaisa-logo {
        width: 200px;
        margin: 20px auto;
        display: block;
    }

    .amount-display {
        background: linear-gradient(135deg, #00a651 0%, #008a43 100%);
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
        background: #f9f9f9;
        border-left: 3px solid #00a651;
        margin-bottom: 8px;
        display: flex;
        justify-content: space-between;
        font-size: 13px;
    }

    .payment-steps {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 6px;
        margin: 20px 0;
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
                <li class="active">EasyPaisa Checkout</li>
            </ul>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-md-10 col-md-offset-1">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-large"
                            style="background: linear-gradient(135deg, #00a651 0%, #008a43 100%);">
                            <h3 class="widget-title" style="color: white;">
                                <i class="ace-icon fa fa-mobile"></i>
                                Pay with EasyPaisa
                            </h3>
                            <div class="widget-toolbar no-border">
                                <span class="label label-success arrowed-in arrowed-in-right">
                                    <i class="ace-icon fa fa-lock"></i> Secure Payment
                                </span>
                            </div>
                        </div>

                        <div class="widget-body">
                            <div class="widget-main padding-12">
                                <div class="row">
                                    <!-- Left Column - Student & Fee Info -->
                                    <div class="col-sm-5">
                                        <!-- EasyPaisa Logo -->
                                        <div
                                            style="text-align: center; padding: 20px; background: #f8f9fa; border-radius: 8px; margin-bottom: 20px;">
                                            <svg class="easypaisa-logo" viewBox="0 0 200 60"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <rect width="200" height="60" fill="#00a651" rx="8" />
                                                <text x="100" y="35" font-family="Arial, sans-serif" font-size="24"
                                                    font-weight="bold" fill="white"
                                                    text-anchor="middle">EasyPaisa</text>
                                            </svg>
                                        </div>

                                        <!-- Student Info -->
                                        <h5 class="header smaller lighter blue" style="margin-top: 0;">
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
                                        <h5 class="header smaller lighter green">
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
                                        <h5 class="header smaller lighter green" style="margin-top: 0;">
                                            <i class="ace-icon fa fa-mobile"></i>
                                            Enter Mobile Account Details
                                        </h5>

                                        <form id="easypaisa-payment-form">
                                            <div class="form-group">
                                                <label for="mobile_number">
                                                    <i class="ace-icon fa fa-mobile green"></i>
                                                    Mobile Number <span class="red">*</span>
                                                </label>
                                                <input type="tel" class="form-control" id="mobile_number"
                                                    placeholder="03XX-XXXXXXX"
                                                    value="<?= htmlspecialchars($student['mobile_number']) ?>"
                                                    pattern="[0-9]{4}-[0-9]{7}" required>
                                                <small class="help-block">Enter your EasyPaisa registered mobile
                                                    number</small>
                                            </div>

                                            <div class="form-group">
                                                <label for="account_name">
                                                    <i class="ace-icon fa fa-user green"></i>
                                                    Account Name <span class="red">*</span>
                                                </label>
                                                <input type="text" class="form-control" id="account_name"
                                                    value="<?= htmlspecialchars($student['student_name']) ?>" required>
                                            </div>

                                            <div class="form-group">
                                                <label for="cnic">
                                                    <i class="ace-icon fa fa-id-card green"></i>
                                                    CNIC (Optional)
                                                </label>
                                                <input type="text" class="form-control" id="cnic"
                                                    placeholder="XXXXX-XXXXXXX-X" pattern="[0-9]{5}-[0-9]{7}-[0-9]{1}">
                                                <small class="help-block">For verification purposes</small>
                                            </div>

                                            <!-- Payment Instructions -->
                                            <div class="payment-steps">
                                                <h6 style="margin-top: 0; color: #00a651;">
                                                    <i class="fa fa-info-circle"></i> How to Pay:
                                                </h6>
                                                <ol>
                                                    <li>Click "Proceed to Payment" button below</li>
                                                    <li>You will receive an OTP on your EasyPaisa registered number</li>
                                                    <li>Enter the OTP to authorize payment</li>
                                                    <li>Payment confirmation will be shown immediately</li>
                                                </ol>
                                            </div>

                                            <div class="space-12"></div>

                                            <div class="clearfix">
                                                <button type="submit" class="btn btn-success btn-lg btn-block"
                                                    id="pay-button">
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
                                        <div class="alert alert-info" style="margin-top: 20px;">
                                            <i class="ace-icon fa fa-shield"></i>
                                            <strong>Secure Payment:</strong> Your payment information is encrypted and
                                            secure.
                                            This transaction is protected by EasyPaisa's security measures.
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
        $('#easypaisa-payment-form').on('submit', function(e) {
            e.preventDefault();

            const mobileNumber = $('#mobile_number').val();
            const accountName = $('#account_name').val();
            const cnic = $('#cnic').val();

            if (!mobileNumber || !accountName) {
                Swal.fire({
                    icon: 'error',
                    title: 'Missing Information',
                    text: 'Please fill in all required fields',
                    confirmButtonColor: '#00a651'
                });
                return;
            }

            // Show processing
            Swal.fire({
                title: 'Processing Payment...',
                html: `
                <div style="padding: 30px;">
                    <div style="font-size: 64px; color: #00a651; margin-bottom: 20px;">
                        <i class="fa fa-mobile fa-spin"></i>
                    </div>
                    <p style="font-size: 16px; margin: 15px 0;">Connecting to EasyPaisa</p>
                    <p style="font-size: 13px; color: #666;">Please wait while we process your payment...</p>
                </div>
            `,
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false
            });

            // Call EasyPaisa API
            $.ajax({
                url: 'index.php?r=onlinepayments/process-easypaisa-payment',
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
                        // Show OTP input dialog
                        Swal.fire({
                            title: 'Enter OTP',
                            html: `
                            <div style="padding: 20px;">
                                <div style="font-size: 48px; color: #00a651; margin-bottom: 15px;">
                                    <i class="fa fa-mobile"></i>
                                </div>
                                <p>An OTP has been sent to: <strong>${mobileNumber}</strong></p>
                                <input type="text" id="swal-otp" class="swal2-input" 
                                       placeholder="Enter 6-digit OTP" maxlength="6" 
                                       style="font-size: 24px; text-align: center; letter-spacing: 5px;">
                            </div>
                        `,
                            icon: null,
                            showCancelButton: true,
                            confirmButtonText: '<i class="fa fa-check"></i> Verify Payment',
                            cancelButtonText: '<i class="fa fa-times"></i> Cancel',
                            confirmButtonColor: '#00a651',
                            preConfirm: () => {
                                const otp = document.getElementById('swal-otp')
                                    .value;
                                if (!otp || otp.length !== 6) {
                                    Swal.showValidationMessage(
                                        'Please enter a valid 6-digit OTP');
                                }
                                return otp;
                            }
                        }).then((result) => {
                            if (result.isConfirmed) {
                                verifyOTP(result.value, response.transaction_ref);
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
                        text: 'Unable to connect to EasyPaisa. Please try again.',
                        confirmButtonColor: '#d33'
                    });
                }
            });
        });
    });

    function verifyOTP(otp, transactionRef) {
        Swal.fire({
            title: 'Verifying...',
            html: '<i class="fa fa-spinner fa-spin fa-3x" style="color: #00a651;"></i>',
            showConfirmButton: false,
            allowOutsideClick: false
        });

        $.ajax({
            url: 'index.php?r=onlinepayments/verify-easypaisa-otp',
            type: 'POST',
            data: JSON.stringify({
                transaction_ref: transactionRef,
                otp: otp
            }),
            contentType: 'application/json',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Payment Successful!',
                        text: 'Your fee has been paid successfully',
                        confirmButtonColor: '#00a651',
                        showConfirmButton: true,
                        allowOutsideClick: false
                    }).then(() => {
                        window.location.href =
                            'index.php?r=onlinepayments/callback&transaction_id=<?= $transaction['id'] ?>&status=success';
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Verification Failed',
                        text: response.message || 'Invalid OTP',
                        confirmButtonColor: '#d33'
                    });
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Verification Failed',
                    text: 'Unable to verify OTP. Please try again.',
                    confirmButtonColor: '#d33'
                });
            }
        });
    }
</script>