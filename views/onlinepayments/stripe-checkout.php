<?php

use yii\helpers\Html;

$this->title = 'Stripe Payment Checkout';
?>

<script src="https://js.stripe.com/v3/"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    #card-element {
        background: white;
        padding: 12px;
        border: 1px solid #d5d5d5;
        border-radius: 4px;
    }

    #card-element.StripeElement--focus {
        border-color: #87b87f;
        box-shadow: 0 0 0 2px rgba(135, 184, 127, 0.2);
    }

    #card-errors {
        color: #d15b47;
        font-size: 13px;
        margin-top: 8px;
        min-height: 18px;
    }

    .amount-display {
        background: linear-gradient(135deg, #87b87f 0%, #6fa96f 100%);
        color: white;
        padding: 15px;
        border-radius: 4px;
        text-align: center;
        margin: 15px 0;
    }

    .amount-display .amount-value {
        font-size: 32px;
        font-weight: 700;
        margin: 5px 0;
    }

    .fee-breakdown-item {
        padding: 6px 10px;
        background: #f9f9f9;
        border-left: 3px solid #87b87f;
        margin-bottom: 6px;
        display: flex;
        justify-content: space-between;
        font-size: 12px;
    }

    .stripe-logo {
        text-align: center;
        padding: 8px 0;
        border-top: 1px solid #e5e5e5;
        margin-top: 10px;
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
                <li class="active">Stripe Checkout</li>
            </ul>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-md-10 col-md-offset-1">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-large">
                            <h3 class="widget-title">
                                <i class="ace-icon fa fa-cc-stripe blue"></i>
                                Secure Payment with Stripe
                            </h3>
                            <div class="widget-toolbar no-border">
                                <span class="label label-success arrowed-in arrowed-in-right">
                                    <i class="ace-icon fa fa-lock"></i> SSL Encrypted
                                </span>
                            </div>
                        </div>

                        <div class="widget-body">
                            <div class="widget-main padding-12">
                                <div class="row">
                                    <!-- Left Column - Student & Fee Info -->
                                    <div class="col-sm-5">
                                        <!-- Student Info -->
                                        <h5 class="header smaller lighter blue" style="margin-top: 0;">
                                            <i class="ace-icon fa fa-user"></i> Student Details
                                        </h5>
                                        <div class="profile-user-info profile-user-info-striped">
                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Name</div>
                                                <div class="profile-info-value">
                                                    <strong><?= Html::encode($student['student_name']) ?></strong>
                                                </div>
                                            </div>
                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Class</div>
                                                <div class="profile-info-value">
                                                    <?= Html::encode($student['class_name'] ?? 'N/A') ?>
                                                    (<?= Html::encode($student['section_name'] ?? 'N/A') ?>)
                                                </div>
                                            </div>
                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Email</div>
                                                <div class="profile-info-value">
                                                    <?= Html::encode($student['email'] ?? 'N/A') ?>
                                                </div>
                                            </div>
                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Transaction ID</div>
                                                <div class="profile-info-value">
                                                    <span
                                                        class="label label-info">#<?= Html::encode($transaction['id']) ?></span>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Amount Display -->
                                        <div class="amount-display">
                                            <div style="font-size: 12px; opacity: 0.9;">Total Amount to Pay</div>
                                            <div class="amount-value">Rs.
                                                <?= number_format($transaction['amount'], 2) ?></div>
                                            <div style="font-size: 11px; opacity: 0.8; margin-top: 3px;">
                                                <?= count($fee_details ?? []) ?> fee(s) selected
                                            </div>
                                        </div>

                                        <!-- Fee Breakdown -->
                                        <?php if (!empty($fee_details)): ?>
                                            <div style="margin-top: 15px;">
                                                <h5 class="header smaller lighter green">
                                                    <i class="ace-icon fa fa-list-alt"></i> Fee Details
                                                </h5>
                                                <div style="max-height: 200px; overflow-y: auto;">
                                                    <?php foreach ($fee_details as $fee): ?>
                                                        <div class="fee-breakdown-item">
                                                            <div>
                                                                <div style="font-weight: 600;">
                                                                    <?= Html::encode($fee['fee_name']) ?></div>
                                                                <?php if (!empty($fee['fee_group_name'])): ?>
                                                                    <div style="font-size: 10px; color: #999;">
                                                                        <i class="fa fa-folder-o"></i>
                                                                        <?= Html::encode($fee['fee_group_name']) ?>
                                                                    </div>
                                                                <?php endif; ?>
                                                            </div>
                                                            <strong style="color: #87b87f;">Rs.
                                                                <?= number_format($fee['balance_amount'], 2) ?></strong>
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Right Column - Payment Form -->
                                    <div class="col-sm-7">
                                        <form id="payment-form">
                                            <h5 class="header smaller lighter purple" style="margin-top: 0;">
                                                <i class="ace-icon fa fa-credit-card"></i> Enter Card Details
                                            </h5>

                                            <!-- Stripe Card Element -->
                                            <div class="form-group">
                                                <label>
                                                    <i class="ace-icon fa fa-credit-card-alt"></i> Card Information
                                                    <a href="javascript:void(0)" onclick="showTestCards()"
                                                        style="float: right; font-size: 11px;">
                                                        <i class="fa fa-question-circle"></i> Test Cards
                                                    </a>
                                                </label>
                                                <div id="card-element"></div>
                                                <div id="card-errors" role="alert"></div>
                                            </div>

                                            <!-- Accepted Cards -->
                                            <div
                                                style="margin: 10px 0; text-align: center; padding: 8px; background: #f9f9f9; border-radius: 4px;">
                                                <small style="color: #999;">We Accept:</small><br>
                                                <i class="fa fa-cc-visa"
                                                    style="font-size: 24px; margin: 3px; color: #1a1f71;"></i>
                                                <i class="fa fa-cc-mastercard"
                                                    style="font-size: 24px; margin: 3px; color: #eb001b;"></i>
                                                <i class="fa fa-cc-amex"
                                                    style="font-size: 24px; margin: 3px; color: #006fcf;"></i>
                                                <i class="fa fa-cc-discover"
                                                    style="font-size: 24px; margin: 3px; color: #ff6000;"></i>
                                            </div>

                                            <!-- Action Buttons -->
                                            <div class="clearfix" style="margin-top: 15px;">
                                                <button type="submit" id="submit-button"
                                                    class="btn btn-success btn-block btn-lg" style="font-weight: 600;">
                                                    <i class="ace-icon fa fa-lock bigger-110"></i>
                                                    Pay Rs. <?= number_format($transaction['amount'], 2) ?>
                                                </button>

                                                <button type="button" class="btn btn-default btn-block"
                                                    style="margin-top: 8px;" onclick="cancelPayment()">
                                                    <i class="ace-icon fa fa-arrow-left"></i> Cancel & Go Back
                                                </button>
                                            </div>

                                            <!-- Security Notice -->
                                            <div class="alert alert-success"
                                                style="margin-top: 12px; margin-bottom: 0; padding: 8px;">
                                                <i class="ace-icon fa fa-shield bigger-120"></i>
                                                <strong>256-bit SSL Encryption</strong><br>
                                                <small>Your payment information is fully encrypted and secure</small>
                                            </div>

                                            <!-- Stripe Logo -->
                                            <div class="stripe-logo">
                                                <small style="color: #999; font-size: 10px;">Secured by</small><br>
                                                <img src="https://stripe.com/img/v3/home/social.png" alt="Stripe"
                                                    style="height: 18px; opacity: 0.6; margin-top: 2px;">
                                            </div>
                                        </form>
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

<script>
    // Initialize Stripe
    const stripe = Stripe('<?= $settings['publishable_key'] ?>');
    const elements = stripe.elements();

    // Create card element with custom styling
    const cardElement = elements.create('card', {
        style: {
            base: {
                fontSize: '15px',
                color: '#32325d',
                fontFamily: '"Open Sans", "Helvetica Neue", Helvetica, sans-serif',
                '::placeholder': {
                    color: '#aab7c4'
                }
            },
            invalid: {
                color: '#d15b47',
                iconColor: '#d15b47'
            }
        }
    });

    cardElement.mount('#card-element');

    // Handle real-time validation errors
    cardElement.on('change', function(event) {
        const displayError = document.getElementById('card-errors');
        if (event.error) {
            displayError.innerHTML = '<i class="fa fa-exclamation-circle"></i> ' + event.error.message;
        } else {
            displayError.textContent = '';
        }
    });

    // Handle form submission
    const form = document.getElementById('payment-form');
    const submitButton = document.getElementById('submit-button');

    form.addEventListener('submit', async function(event) {
        event.preventDefault();

        // Disable submit button
        submitButton.disabled = true;
        submitButton.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Processing Payment...';

        // Show processing alert
        Swal.fire({
            title: 'Processing Payment',
            html: '<i class="fa fa-spinner fa-spin" style="font-size: 48px; color: #87b87f;"></i><br><br>Please wait while we securely process your payment...',
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false
        });

        try {
            // Create payment method
            const {
                paymentMethod,
                error
            } = await stripe.createPaymentMethod({
                type: 'card',
                card: cardElement,
                billing_details: {
                    name: '<?= addslashes($student['student_name']) ?>',
                    email: '<?= addslashes($student['email'] ?? '') ?>'
                }
            });

            if (error) {
                throw new Error(error.message);
            }

            // Send payment method to server for processing
            const response = await fetch('index.php?r=onlinepayments/process-stripe-payment', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    payment_method_id: paymentMethod.id,
                    transaction_id: <?= $transaction['id'] ?>,
                    amount: <?= $transaction['amount'] ?>
                })
            });

            const result = await response.json();

            if (result.success) {
                // Payment successful
                Swal.fire({
                    icon: 'success',
                    title: '<i class="fa fa-check-circle"></i> Payment Successful!',
                    html: `
                    <div style="text-align: center; padding: 20px;">
                        <p style="font-size: 16px; margin-bottom: 15px;">Your payment has been processed successfully!</p>
                        <div style="background: #f8f9fa; padding: 15px; border-radius: 6px; margin-bottom: 15px;">
                            <div style="font-size: 13px; color: #666; margin-bottom: 5px;">Amount Paid</div>
                            <div style="font-size: 28px; font-weight: 700; color: #87b87f;">Rs. <?= number_format($transaction['amount'], 2) ?></div>
                            <div style="font-size: 12px; color: #666; margin-top: 5px;">Transaction ID: <strong>${result.transaction_id}</strong></div>
                        </div>
                        <div style="background: #d4edda; padding: 10px; border-radius: 4px; border-left: 4px solid #28a745;">
                            <i class="fa fa-check-circle" style="color: #28a745;"></i>
                            <span style="font-size: 13px; color: #155724; margin-left: 5px;">Your fee has been updated successfully</span>
                        </div>
                    </div>
                `,
                    confirmButtonText: '<i class="fa fa-arrow-right"></i> View Dashboard',
                    confirmButtonColor: '#87b87f',
                    allowOutsideClick: false
                }).then(() => {
                    window.location.href =
                        'index.php?r=onlinepayments/callback&transaction_id=<?= $transaction['id'] ?>&status=success';
                });
            } else {
                throw new Error(result.message || 'Payment failed');
            }
        } catch (error) {
            // Re-enable submit button
            submitButton.disabled = false;
            submitButton.innerHTML =
                '<i class="fa fa-lock"></i> Pay Rs. <?= number_format($transaction['amount'], 2) ?>';

            // Show error
            Swal.fire({
                icon: 'error',
                title: '<i class="fa fa-times-circle"></i> Payment Failed',
                html: '<p style="font-size: 15px;">' + error.message + '</p>',
                confirmButtonText: 'Try Again',
                confirmButtonColor: '#d15b47'
            });
        }
    });

    // Cancel payment function
    function cancelPayment() {
        Swal.fire({
            icon: 'warning',
            title: 'Cancel Payment?',
            text: 'Are you sure you want to cancel this payment?',
            showCancelButton: true,
            confirmButtonText: 'Yes, Cancel',
            cancelButtonText: 'No, Continue',
            confirmButtonColor: '#d15b47',
            cancelButtonColor: '#87b87f',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href =
                    'index.php?r=onlinepayments/dashboard&student_id=<?= $transaction['student_id'] ?>';
            }
        });
    }

    // Test card info helper
    function showTestCards() {
        Swal.fire({
            title: '<i class="fa fa-credit-card"></i> Test Card Numbers',
            html: `
            <div style="text-align: left; padding: 10px;">
                <p style="margin-bottom: 10px;"><strong>Successful Payment:</strong></p>
                <code style="background: #f1f1f1; padding: 8px; display: block; border-radius: 4px;">4242 4242 4242 4242</code>
                <p style="margin: 15px 0 10px;"><strong>Payment Declined:</strong></p>
                <code style="background: #f1f1f1; padding: 8px; display: block; border-radius: 4px;">4000 0000 0000 0002</code>
                <p style="margin: 15px 0 10px;"><strong>Insufficient Funds:</strong></p>
                <code style="background: #f1f1f1; padding: 8px; display: block; border-radius: 4px;">4000 0000 0000 9995</code>
                <hr>
                <small style="color: #666;"><i class="fa fa-info-circle"></i> Use any future expiry date and any 3-digit CVC</small>
            </div>
        `,
            width: '500px',
            confirmButtonText: 'Got it',
            confirmButtonColor: '#87b87f'
        });
    }
</script>