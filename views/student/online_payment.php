<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Online Payment';
?>

<style>
/* Payment columns responsive layout */
.payment-columns-row {
    display: flex;
    gap: 15px;
}

.payment-column-left,
.payment-column-right {
    flex: 1;
    min-width: 0;
}

/* Student info table */
.table.table-bordered {
    width: 100%;
    table-layout: fixed;
}

.table.table-bordered td:first-child {
    width: 40%;
    font-weight: 500;
}

.table.table-bordered td:last-child {
    width: 60%;
    word-wrap: break-word;
}

/* Mobile responsive styles for payment summary */
@media (max-width: 768px) {
    .payment-columns-row {
        flex-direction: column;
        gap: 15px;
    }

    .payment-column-left,
    .payment-column-right {
        width: 100%;
        max-width: 100%;
    }

    .col-sm-6 {
        width: 100%;
        margin-bottom: 15px;
    }

    .col-sm-6 .alert {
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
        overflow: hidden;
    }

    .payment-summary-table {
        font-size: 11px;
        table-layout: fixed;
        width: 100%;
        max-width: 100%;
        border-collapse: collapse;
    }

    .payment-summary-table tbody,
    .payment-summary-table tr {
        width: 100%;
        max-width: 100%;
    }

    .payment-summary-table td {
        padding: 6px 8px;
        word-wrap: break-word;
        overflow-wrap: break-word;
        box-sizing: border-box;
        overflow: hidden;
    }

    .payment-summary-table td:first-child {
        width: 58%;
        font-weight: 500;
        padding-right: 6px;
    }

    .payment-summary-table td:last-child {
        width: 42%;
        text-align: right !important;
        font-weight: 600;
        padding-left: 6px;
    }

    .payment-summary-table td:last-child strong {
        display: inline-block;
        max-width: 100%;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .payment-summary-table tr.info td,
    .payment-summary-table tr.warning td {
        font-weight: 700;
    }

    .widget-box {
        margin-bottom: 15px;
    }

    .table.table-bordered {
        font-size: 12px;
    }

    .table.table-bordered td {
        padding: 6px 8px;
    }

    .alert h5 {
        font-size: 13px;
        margin-bottom: 8px;
    }

    .form-group {
        margin-bottom: 12px;
    }

    .col-sm-12 {
        width: 100%;
    }
}

@media (max-width: 480px) {
    .payment-columns-row {
        gap: 10px;
    }

    .col-sm-6 {
        padding: 0 5px;
    }

    .payment-summary-table {
        font-size: 10px;
    }

    .payment-summary-table td {
        padding: 5px 4px;
    }

    .payment-summary-table td:first-child {
        width: 56%;
        font-size: 10px;
        padding-right: 4px;
    }

    .payment-summary-table td:last-child {
        width: 44%;
        font-size: 10px;
        padding-left: 4px;
    }

    .payment-summary-table td:last-child strong {
        font-size: 11px;
    }

    .widget-main.padding-12 {
        padding: 10px !important;
    }

    .form-group label {
        font-size: 12px;
    }

    .form-control {
        font-size: 13px;
    }

    #card-element {
        padding: 10px !important;
    }

    .widget-header h4 {
        font-size: 14px;
    }

    .btn-lg {
        padding: 10px 16px;
        font-size: 14px;
    }

    .table.table-bordered {
        font-size: 11px;
    }

    .table.table-bordered td {
        padding: 5px 6px;
    }

    .table.table-bordered td:first-child {
        width: 42%;
    }

    .table.table-bordered td:last-child {
        width: 58%;
    }

    .alert h5 {
        font-size: 12px;
        margin-bottom: 6px;
    }

    .alert small {
        font-size: 11px;
    }

    .col-sm-6 {
        width: 100%;
    }

    .center .btn-lg {
        display: block;
        width: 100%;
        margin: 5px 0 !important;
    }
}
</style>

<div class="main-content">
    <div class="main-content-inner">
        <div class="page-content">
            <div class="row">
                <div class="col-xs-12">
                    <div class="payment-columns-row">
                        <div class="payment-column-left">
                            <!-- Payment Summary -->
                            <div class="widget-box">
                                <div class="widget-header widget-header-blue widget-header-flat">
                                    <h4 class="widget-title lighter">
                                        <i class="ace-icon fa fa-credit-card"></i>
                                        Payment Summary
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main padding-8">
                                        <table class="table table-bordered table-striped no_search"
                                            style="margin-bottom: 15px;">
                                            <tbody>
                                                <tr>
                                                    <td width="40%"><strong>Fee Group:</strong></td>
                                                    <td><?= htmlspecialchars($fee_structure['fee_group_name'] ?? 'N/A') ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Student:</strong></td>
                                                    <td><?= htmlspecialchars($student_data['student_name'] ?? 'N/A') ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Admission No:</strong></td>
                                                    <td><?= htmlspecialchars($student_data['admission_no'] ?? 'N/A') ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Class:</strong></td>
                                                    <td><?= htmlspecialchars($student_data['class_name'] ?? 'N/A') ?>
                                                        -
                                                        <?= htmlspecialchars($student_data['section_name'] ?? 'N/A') ?>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>

                                        <div class="alert alert-info">
                                            <h5>Fee Summary</h5>
                                            <div class="table-responsive-mobile">
                                                <table class="table table-condensed payment-summary-table">
                                                    <tr>
                                                        <td>Gross Amount:</td>
                                                        <td class="text-right"><strong>Rs.
                                                                <?= number_format($fee_structure['gross_amount'] ?? $balance_amount, 2) ?></strong>
                                                        </td>
                                                    </tr>
                                                    <?php if (isset($fee_structure['discount_amount']) && $fee_structure['discount_amount'] > 0): ?>
                                                    <tr>
                                                        <td>Discount:</td>
                                                        <td class="text-right text-success">- Rs.
                                                            <?= number_format($fee_structure['discount_amount'], 2) ?>
                                                        </td>
                                                    </tr>
                                                    <?php endif; ?>
                                                    <?php if (isset($fee_structure['waiver_amount']) && $fee_structure['waiver_amount'] > 0): ?>
                                                    <tr>
                                                        <td>Waiver:</td>
                                                        <td class="text-right text-success">- Rs.
                                                            <?= number_format($fee_structure['waiver_amount'], 2) ?>
                                                        </td>
                                                    </tr>
                                                    <?php endif; ?>
                                                    <tr class="info">
                                                        <td><strong>Net Amount:</strong></td>
                                                        <td class="text-right"><strong>Rs.
                                                                <?= number_format($fee_structure['net_amount'] ?? $balance_amount, 2) ?></strong>
                                                        </td>
                                                    </tr>
                                                    <?php if ($totalOverdueForStructure > 0): ?>
                                                    <tr class="warning">
                                                        <td>Fine Applied:</td>
                                                        <td class="text-right"><strong>Rs.
                                                                <?= number_format($totalOverdueForStructure, 2) ?></strong>
                                                        </td>
                                                    </tr>
                                                    <tr class="info">
                                                        <td><strong>Net Amount (After Fine):</strong></td>
                                                        <td class="text-right"><strong>Rs.
                                                                <?= number_format(($fee_structure['net_amount'] ?? $balance_amount) + $totalOverdueForStructure, 2) ?></strong>
                                                        </td>
                                                    </tr>
                                                    <?php endif; ?>
                                                    <?php if (isset($fee_structure['paid_amount']) && $fee_structure['paid_amount'] > 0): ?>
                                                    <tr class="success">
                                                        <td>Paid Amount:</td>
                                                        <td class="text-right"><strong>Rs.
                                                                <?= number_format($fee_structure['paid_amount'], 2) ?></strong>
                                                        </td>
                                                    </tr>
                                                    <?php endif; ?>
                                                    <tr class="danger">
                                                        <td><strong>Balance Due:</strong></td>
                                                        <td class="text-right"><strong>Rs.
                                                                <?= number_format($balance_amount, 2) ?></strong>
                                                        </td>
                                                    </tr>
                                                    <tr class="active">
                                                        <td><strong>Total Payable:</strong></td>
                                                        <td class="text-right">
                                                            <strong style="color: #d9534f; font-size: 16px;">
                                                                Rs.
                                                                <?= number_format($total_payable, 2) ?>
                                                            </strong>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="payment-column-right">
                            <!-- Selected Payment Method -->
                            <?php if ($selected_gateway): ?>
                            <div class="widget-box">
                                <div class="widget-header widget-header-green widget-header-flat">
                                    <h4 class="widget-title lighter">
                                        <i class="ace-icon fa <?= $selected_gateway['icon'] ?? 'fa-credit-card' ?>"
                                            style="color: <?= $selected_gateway['color'] ?? '#667eea' ?>;"></i>
                                        <?= htmlspecialchars($selected_gateway['name']) ?>
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main padding-8">
                                        <?php if (strtolower($selected_gateway['gateway_type'] ?? '') === 'stripe'): ?>
                                        <div class="alert alert-info">
                                            <i class="ace-icon fa fa-info-circle"></i>
                                            <strong>Secure Payment:</strong> Enter your card details below to complete
                                            the payment securely through
                                            <?= htmlspecialchars($selected_gateway['name']) ?>.
                                        </div>
                                        <?php else: ?>
                                        <div class="alert alert-info">
                                            <i class="ace-icon fa fa-info-circle"></i>
                                            <strong>Payment Gateway:</strong> You will be redirected to
                                            <?= htmlspecialchars($selected_gateway['name']) ?> secure payment page to
                                            complete your transaction.
                                        </div>
                                        <?php endif; ?>

                                        <form id="onlinePaymentForm">
                                            <input type="hidden" name="_csrf"
                                                value="<?= Yii::$app->request->getCsrfToken() ?>" />
                                            <input type="hidden" name="fee_structure_id"
                                                value="<?= $fee_structure['fee_structure_id'] ?>" />
                                            <input type="hidden" name="amount" value="<?= $total_payable ?>" />
                                            <input type="hidden" name="gateway" value="<?= $gateway ?>" />

                                            <?php if (strtolower($selected_gateway['gateway_type'] ?? '') === 'stripe'): ?>
                                            <!-- Stripe Card Details Section -->
                                            <div
                                                style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 6px; border: 1px solid #e0e0e0;">
                                                <h5
                                                    style="margin: 0 0 15px 0; color: #2c3e50; font-size: 15px; font-weight: 600;">
                                                    <i class="ace-icon fa fa-credit-card"></i> Card Details
                                                </h5>
                                                <div class="row">
                                                    <div class="col-sm-12">
                                                        <div class="form-group">
                                                            <label for="card-holder-name">
                                                                <i class="fa fa-user"></i> Cardholder Name
                                                                <span class="text-danger">*</span>
                                                            </label>
                                                            <input type="text" id="card-holder-name"
                                                                class="form-control" placeholder="Name on Card"
                                                                required>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-sm-12">
                                                        <div class="form-group">
                                                            <label for="card-element">
                                                                <i class="fa fa-credit-card"></i> Card Information
                                                                <span class="text-danger">*</span>
                                                            </label>
                                                            <div id="card-element"
                                                                style="padding: 12px; border: 1px solid #ddd; border-radius: 4px; background: white;">
                                                                <!-- Stripe card element will be inserted here -->
                                                            </div>
                                                            <div id="card-errors" role="alert"
                                                                style="color: #d9534f; margin-top: 8px; font-size: 13px;">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label for="card-email">
                                                                <i class="fa fa-envelope"></i> Email
                                                                <span class="text-danger">*</span>
                                                            </label>
                                                            <input type="email" id="card-email" class="form-control"
                                                                placeholder="your@email.com"
                                                                value="<?= htmlspecialchars($student_data['email'] ?? '') ?>"
                                                                required>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label for="card-phone">
                                                                <i class="fa fa-phone"></i> Phone Number
                                                            </label>
                                                            <input type="tel" id="card-phone" class="form-control"
                                                                placeholder="+92 300 1234567"
                                                                value="<?= htmlspecialchars($student_data['phone'] ?? '') ?>">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="alert alert-warning"
                                                    style="margin-top: 10px; margin-bottom: 0;">
                                                    <i class="fa fa-shield"></i>
                                                    <small>Your payment information is secure and encrypted. We don't
                                                        store your card details.</small>
                                                </div>
                                            </div>
                                            <?php endif; ?>

                                            <div class="center" style="margin-top: 25px;">
                                                <button type="button" id="proceedPaymentBtn"
                                                    class="btn btn-success btn-lg" onclick="proceedToPayment()">
                                                    <i class="ace-icon fa fa-lock"></i>
                                                    Pay Now
                                                </button>
                                                <a href="<?= Url::to(['student/fee']) ?>" class="btn btn-default btn-lg"
                                                    style="margin-left: 10px;">
                                                    <i class="ace-icon fa fa-times"></i>
                                                    Cancel
                                                </a>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <?php else: ?>
                            <div class="widget-box">
                                <div class="widget-body">
                                    <div class="widget-main padding-8">
                                        <div class="alert alert-danger">
                                            <i class="ace-icon fa fa-exclamation-triangle"></i>
                                            Payment gateway not found. Please try again.
                                        </div>
                                        <div class="center">
                                            <a href="<?= Url::to(['student/fee']) ?>" class="btn btn-default">
                                                <i class="ace-icon fa fa-arrow-left"></i>
                                                Back to Fees
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php if (strtolower($selected_gateway['gateway_type'] ?? '') === 'stripe'): ?>
<script src="https://js.stripe.com/v3/"></script>
<?php endif; ?>
<script>
<?php if (strtolower($selected_gateway['gateway_type'] ?? '') === 'stripe'): ?>
// Stripe Configuration
const stripePublicKey = '<?= $selected_gateway['public_key'] ?? '' ?>';
const stripe = Stripe(stripePublicKey);
const elements = stripe.elements();

// Create card element
const cardElement = elements.create('card', {
    style: {
        base: {
            fontSize: '16px',
            color: '#32325d',
            fontFamily: '"Helvetica Neue", Helvetica, sans-serif',
            '::placeholder': {
                color: '#aab7c4'
            }
        },
        invalid: {
            color: '#d9534f',
            iconColor: '#d9534f'
        }
    }
});

cardElement.mount('#card-element');

// Handle real-time validation errors
cardElement.on('change', function(event) {
    const displayError = document.getElementById('card-errors');
    if (event.error) {
        displayError.textContent = event.error.message;
    } else {
        displayError.textContent = '';
    }
});
<?php endif; ?>


async function proceedToPayment() {
    var paymentMethod = '<?= $gateway ?>';
    var gatewayType = '<?= strtolower($selected_gateway['gateway_type'] ?? '') ?>';
    var amount = <?= $total_payable ?>;
    var feeStructureId = <?= $fee_structure['fee_structure_id'] ?>;

    if (!paymentMethod) {
        Swal.fire({
            icon: 'warning',
            title: 'Select Payment Method',
            text: 'Please select a payment method to continue.'
        });
        return;
    }

    // Disable button to prevent double submission
    var btn = document.getElementById('proceedPaymentBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="ace-icon fa fa-spinner fa-spin"></i> Processing...';

    // Handle Stripe payment
    if (gatewayType === 'stripe') {
        await processStripePayment();
        return;
    }

    // Handle other payment gateways (redirect-based)
    Swal.fire({
        title: 'Processing...',
        text: 'Redirecting to payment gateway',
        allowOutsideClick: false,
        showConfirmButton: false,
        willOpen: () => {
            Swal.showLoading();
        }
    });

    // Submit form to process payment
    var form = document.getElementById('onlinePaymentForm');
    var formData = new FormData(form);
    formData.append('payment_method', paymentMethod);

    fetch('<?= Url::to(['student/process-online-payment']) ?>', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (data.redirect_url) {
                    window.location.href = data.redirect_url;
                } else {
                    Swal.fire({
                        icon: 'success',
                        title: 'Payment Initiated',
                        text: data.message || 'Redirecting to payment gateway...'
                    }).then(() => {
                        if (data.redirect_url) {
                            window.location.href = data.redirect_url;
                        }
                    });
                }
            } else {
                btn.disabled = false;
                btn.innerHTML = '<i class="ace-icon fa fa-lock"></i> Proceed to Payment';
                Swal.fire({
                    icon: 'error',
                    title: 'Payment Failed',
                    text: data.message || 'Failed to initiate payment. Please try again.'
                });
            }
        })
        .catch(error => {
            btn.disabled = false;
            btn.innerHTML = '<i class="ace-icon fa fa-lock"></i> Proceed to Payment';
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'An error occurred. Please try again.'
            });
        });
}

<?php if (strtolower($selected_gateway['gateway_type'] ?? '') === 'stripe'): ?>
async function processStripePayment() {
    const btn = document.getElementById('proceedPaymentBtn');
    const cardHolderName = document.getElementById('card-holder-name').value.trim();
    const cardEmail = document.getElementById('card-email').value.trim();
    const cardPhone = document.getElementById('card-phone').value.trim();

    // Validation
    if (!cardHolderName) {
        btn.disabled = false;
        btn.innerHTML = '<i class="ace-icon fa fa-lock"></i> Proceed to Payment';
        Swal.fire({
            icon: 'warning',
            title: 'Missing Information',
            text: 'Please enter the cardholder name.'
        });
        return;
    }

    if (!cardEmail) {
        btn.disabled = false;
        btn.innerHTML = '<i class="ace-icon fa fa-lock"></i> Proceed to Payment';
        Swal.fire({
            icon: 'warning',
            title: 'Missing Information',
            text: 'Please enter your email address.'
        });
        return;
    }

    Swal.fire({
        title: 'Processing Payment...',
        text: 'Please wait while we process your payment',
        allowOutsideClick: false,
        showConfirmButton: false,
        willOpen: () => {
            Swal.showLoading();
        }
    });

    try {
        // Create payment method with Stripe
        const {
            paymentMethod,
            error
        } = await stripe.createPaymentMethod({
            type: 'card',
            card: cardElement,
            billing_details: {
                name: cardHolderName,
                email: cardEmail,
                phone: cardPhone
            }
        });

        if (error) {
            btn.disabled = false;
            btn.innerHTML = '<i class="ace-icon fa fa-lock"></i> Proceed to Payment';
            Swal.fire({
                icon: 'error',
                title: 'Card Error',
                text: error.message
            });
            return;
        }

        // Send payment method to server
        const formData = new FormData(document.getElementById('onlinePaymentForm'));
        formData.append('payment_method_id', paymentMethod.id);
        formData.append('card_holder_name', cardHolderName);
        formData.append('card_email', cardEmail);
        formData.append('card_phone', cardPhone);

        const response = await fetch('<?= Url::to(['student/process-stripe-payment']) ?>', {
            method: 'POST',
            body: formData
        });

        const data = await response.json();

        if (data.success) {
            // Handle successful payment
            if (data.requires_action) {
                // 3D Secure authentication required
                const {
                    error: confirmError
                } = await stripe.confirmCardPayment(data.client_secret);

                if (confirmError) {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="ace-icon fa fa-lock"></i> Proceed to Payment';
                    Swal.fire({
                        icon: 'error',
                        title: 'Authentication Failed',
                        text: confirmError.message
                    });
                    return;
                }

                // Payment confirmed, redirect to success page
                window.location.href = data.redirect_url || '<?= Url::to(['student/fee']) ?>?payment=success';
            } else {
                // Payment successful
                Swal.fire({
                    icon: 'success',
                    title: 'Payment Successful',
                    text: data.message || 'Your payment has been processed successfully.',
                    confirmButtonColor: '#28a745'
                }).then(() => {
                    window.location.href = data.redirect_url ||
                        '<?= Url::to(['student/fee']) ?>?payment=success';
                });
            }
        } else {
            btn.disabled = false;
            btn.innerHTML = '<i class="ace-icon fa fa-lock"></i> Proceed to Payment';
            Swal.fire({
                icon: 'error',
                title: 'Payment Failed',
                text: data.message || 'Payment processing failed. Please try again.'
            });
        }
    } catch (error) {
        console.error('Stripe payment error:', error);
        btn.disabled = false;
        btn.innerHTML = '<i class="ace-icon fa fa-lock"></i> Proceed to Payment';
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'An unexpected error occurred. Please try again.'
        });
    }
}
<?php endif; ?>
</script>