<?php

use yii\helpers\Html;

$this->title = 'Meezan Bank Payment Checkout';
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    .meezan-card-element {
        background: white;
        padding: 15px;
        border: 2px solid #004b87;
        border-radius: 8px;
        margin: 15px 0;
    }

    .meezan-card-element:focus-within {
        border-color: #0066b3;
        box-shadow: 0 0 0 3px rgba(0, 75, 135, 0.1);
    }

    .meezan-logo {
        width: 220px;
        margin: 20px auto;
        display: block;
    }

    .amount-display {
        background: linear-gradient(135deg, #004b87 0%, #003366 100%);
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
        background: #e3f2fd;
        border-left: 3px solid #004b87;
        margin-bottom: 8px;
        display: flex;
        justify-content: space-between;
        font-size: 13px;
    }

    .card-input-row {
        display: flex;
        gap: 15px;
        margin: 15px 0;
    }

    .card-input-row .form-group {
        flex: 1;
        margin: 0;
    }

    .payment-info-box {
        background: #e3f2fd;
        padding: 15px;
        border-radius: 6px;
        margin: 20px 0;
        border-left: 4px solid #004b87;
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
                <li><a href="index.php?r=onlinepayments/dashboard&student_id=<?= $transaction['student_id'] ?>">Online Payment</a></li>
                <li class="active">Meezan Bank Checkout</li>
            </ul>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-md-10 col-md-offset-1">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-large" style="background: linear-gradient(135deg, #004b87 0%, #003366 100%);">
                            <h3 class="widget-title" style="color: white;">
                                <i class="ace-icon fa fa-bank"></i>
                                Pay with Meezan Bank
                            </h3>
                            <div class="widget-toolbar no-border">
                                <span class="label label-info arrowed-in arrowed-in-right">
                                    <i class="ace-icon fa fa-lock"></i> Sharia Compliant & Secure
                                </span>
                            </div>
                        </div>

                        <div class="widget-body">
                            <div class="widget-main padding-12">
                                <div class="row">
                                    <!-- Left Column - Student & Fee Info -->
                                    <div class="col-sm-5">
                                        <!-- Meezan Bank Logo -->
                                        <div style="text-align: center; padding: 20px; background: #e3f2fd; border-radius: 8px; margin-bottom: 20px;">
                                            <svg class="meezan-logo" viewBox="0 0 220 60" xmlns="http://www.w3.org/2000/svg">
                                                <rect width="220" height="60" fill="#004b87" rx="8" />
                                                <text x="110" y="35" font-family="Arial, sans-serif" font-size="22" font-weight="bold" fill="white" text-anchor="middle">Meezan Bank</text>
                                                <text x="110" y="50" font-family="Arial, sans-serif" font-size="10" fill="#ffffff" text-anchor="middle" opacity="0.8">Sharia Compliant Banking</text>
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
                                                <div class="profile-info-value"><?= htmlspecialchars($student['admission_no']) ?></div>
                                            </div>
                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Class</div>
                                                <div class="profile-info-value">
                                                    <?= htmlspecialchars($student['class_name']) ?> (<?= htmlspecialchars($student['section_name']) ?>)
                                                </div>
                                            </div>
                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Email</div>
                                                <div class="profile-info-value"><?= htmlspecialchars($student['email']) ?></div>
                                            </div>
                                        </div>

                                        <div class="space-12"></div>

                                        <!-- Fee Breakdown -->
                                        <h5 class="header smaller lighter blue">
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
                                            <div class="amount-value">Rs. <?= number_format($transaction['amount'], 2) ?></div>
                                            <div style="font-size: 12px; opacity: 0.8; margin-top: 5px;">
                                                <i class="fa fa-info-circle"></i> Requires admin approval
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Right Column - Payment Form -->
                                    <div class="col-sm-7">
                                        <h5 class="header smaller lighter blue" style="margin-top: 0;">
                                            <i class="ace-icon fa fa-credit-card"></i>
                                            Enter Card Details
                                        </h5>

                                        <form id="meezan-payment-form">
                                            <div class="meezan-card-element">
                                                <div class="form-group">
                                                    <label for="card_number">
                                                        <i class="ace-icon fa fa-credit-card blue"></i>
                                                        Card Number <span class="red">*</span>
                                                    </label>
                                                    <input type="text" class="form-control" id="card_number"
                                                        placeholder="XXXX XXXX XXXX XXXX"
                                                        maxlength="19"
                                                        required>
                                                </div>

                                                <div class="form-group">
                                                    <label for="card_holder_name">
                                                        <i class="ace-icon fa fa-user blue"></i>
                                                        Cardholder Name <span class="red">*</span>
                                                    </label>
                                                    <input type="text" class="form-control" id="card_holder_name"
                                                        placeholder="Name on card"
                                                        value="<?= htmlspecialchars($student['student_name']) ?>"
                                                        required>
                                                </div>

                                                <div class="card-input-row">
                                                    <div class="form-group">
                                                        <label for="expiry_month">
                                                            <i class="ace-icon fa fa-calendar blue"></i>
                                                            Expiry Month <span class="red">*</span>
                                                        </label>
                                                        <select class="form-control" id="expiry_month" required>
                                                            <option value="">MM</option>
                                                            <?php for ($m = 1; $m <= 12; $m++): ?>
                                                                <option value="<?= str_pad($m, 2, '0', STR_PAD_LEFT) ?>">
                                                                    <?= str_pad($m, 2, '0', STR_PAD_LEFT) ?>
                                                                </option>
                                                            <?php endfor; ?>
                                                        </select>
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="expiry_year">Year <span class="red">*</span></label>
                                                        <select class="form-control" id="expiry_year" required>
                                                            <option value="">YYYY</option>
                                                            <?php for ($y = date('Y'); $y <= date('Y') + 10; $y++): ?>
                                                                <option value="<?= $y ?>"><?= $y ?></option>
                                                            <?php endfor; ?>
                                                        </select>
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="cvv">
                                                            <i class="ace-icon fa fa-lock blue"></i>
                                                            CVV <span class="red">*</span>
                                                        </label>
                                                        <input type="password" class="form-control" id="cvv"
                                                            placeholder="XXX"
                                                            maxlength="4"
                                                            required>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Payment Info -->
                                            <div class="payment-info-box">
                                                <h6 style="margin-top: 0; color: #004b87;">
                                                    <i class="fa fa-info-circle"></i> Payment Information:
                                                </h6>
                                                <ul style="margin: 10px 0; padding-left: 20px; font-size: 13px;">
                                                    <li>This is a <strong>Sharia-compliant</strong> payment gateway</li>
                                                    <li>Payment will be processed through Meezan Bank's secure 3D Secure system</li>
                                                    <li><strong>Note:</strong> Card payments require admin approval before reflecting in fee records</li>
                                                    <li>You will receive an SMS confirmation once payment is approved</li>
                                                </ul>
                                            </div>

                                            <div class="space-12"></div>

                                            <div class="clearfix">
                                                <button type="submit" class="btn btn-info btn-lg btn-block" id="pay-button" style="background: #004b87; border-color: #004b87;">
                                                    <i class="ace-icon fa fa-lock"></i>
                                                    Pay Rs. <?= number_format($transaction['amount'], 2) ?>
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
                                            <strong>Secure & Halal:</strong> Meezan Bank ensures all transactions comply with Islamic banking principles.
                                            Your payment is encrypted and protected by industry-standard security.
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
        // Format card number input
        $('#card_number').on('input', function() {
            let value = $(this).val().replace(/\s/g, '');
            let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
            $(this).val(formattedValue);
        });

        // Form submission
        $('#meezan-payment-form').on('submit', function(e) {
            e.preventDefault();

            const cardNumber = $('#card_number').val().replace(/\s/g, '');
            const cardHolderName = $('#card_holder_name').val();
            const expiryMonth = $('#expiry_month').val();
            const expiryYear = $('#expiry_year').val();
            const cvv = $('#cvv').val();

            // Validate
            if (!cardNumber || cardNumber.length < 15) {
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid Card',
                    text: 'Please enter a valid card number',
                    confirmButtonColor: '#004b87'
                });
                return;
            }

            if (!cardHolderName || !expiryMonth || !expiryYear || !cvv) {
                Swal.fire({
                    icon: 'error',
                    title: 'Missing Information',
                    text: 'Please fill in all card details',
                    confirmButtonColor: '#004b87'
                });
                return;
            }

            // Show processing
            Swal.fire({
                title: 'Processing Payment...',
                html: `
                <div style="padding: 30px;">
                    <div style="font-size: 64px; color: #004b87; margin-bottom: 20px;">
                        <i class="fa fa-bank fa-pulse"></i>
                    </div>
                    <p style="font-size: 16px; margin: 15px 0;">Connecting to Meezan Bank</p>
                    <p style="font-size: 13px; color: #666;">Secure 3D authentication in progress...</p>
                </div>
            `,
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false
            });

            // Call Meezan Bank API
            $.ajax({
                url: 'index.php?r=onlinepayments/process-meezan-payment',
                type: 'POST',
                data: JSON.stringify({
                    transaction_id: <?= $transaction['id'] ?>,
                    card_number: cardNumber,
                    card_holder_name: cardHolderName,
                    expiry_month: expiryMonth,
                    expiry_year: expiryYear,
                    cvv: cvv,
                    amount: <?= $transaction['amount'] ?>
                }),
                contentType: 'application/json',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        if (response.requires_3d_secure) {
                            // Redirect to 3D Secure page
                            window.location.href = response.redirect_url;
                        } else {
                            // Payment successful
                            Swal.fire({
                                icon: 'success',
                                title: 'Payment Successful!',
                                html: `
                                <div style="padding: 20px;">
                                    <p>Your payment has been processed successfully!</p>
                                    <div style="background: #fff3cd; padding: 15px; border-radius: 6px; margin: 15px 0; border-left: 4px solid #ffc107;">
                                        <i class="fa fa-clock-o" style="color: #856404;"></i>
                                        <span style="margin-left: 5px; color: #856404;">
                                            <strong>Note:</strong> This payment requires admin approval before reflecting in your fee records.
                                        </span>
                                    </div>
                                    <p style="font-size: 13px; color: #666;">
                                        Transaction ID: <strong>${response.transaction_id}</strong>
                                    </p>
                                </div>
                            `,
                                confirmButtonColor: '#004b87',
                                confirmButtonText: 'View My Payments',
                                allowOutsideClick: false
                            }).then(() => {
                                window.location.href = 'index.php?r=onlinepayments/callback&transaction_id=<?= $transaction['id'] ?>&status=success';
                            });
                        }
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
                        text: 'Unable to connect to Meezan Bank. Please try again.',
                        confirmButtonColor: '#d33'
                    });
                }
            });
        });
    });
</script>