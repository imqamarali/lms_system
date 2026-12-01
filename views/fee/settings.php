<?php

use yii\helpers\Html;

$months = [
    1 => 'January',
    2 => 'February',
    3 => 'March',
    4 => 'April',
    5 => 'May',
    6 => 'June',
    7 => 'July',
    8 => 'August',
    9 => 'September',
    10 => 'October',
    11 => 'November',
    12 => 'December'
];
?>

<style>
.fee-settings-container {
    background: #fff;
    min-height: 500px;
}

.tabbable.tabs-left .nav-tabs {
    border-bottom: none;
    border-right: 1px solid #ddd;
    min-width: 200px;
}

.tabbable.tabs-left .nav-tabs>li {
    float: none;
    margin-bottom: 2px;
}

.tabbable.tabs-left .nav-tabs>li>a {
    margin-right: 0;
    padding: 12px 15px;
    font-size: 13px;
    border-radius: 0;
}

.tabbable.tabs-left .nav-tabs>li>a i {
    margin-right: 8px;
}

.tabbable.tabs-left .nav-tabs>li.active>a {
    border-right-color: transparent;
    background: #f5f5f5;
    border-left: 3px solid #667eea;
    font-weight: 600;
}

.tab-content {
    overflow-y: auto;
    max-height: 520px;
    padding: 15px 20px;
    min-height: 450px;
}

.fee-section-header {
    background: #f8f9fa;
    padding: 10px 12px;
    margin: -15px -20px 15px;
    border-bottom: 2px solid #667eea;
    font-weight: 600;
    color: #667eea;
    font-size: 14px;
}

.fee-section-header i {
    margin-right: 8px;
}

.fee-code-badge {
    float: right;
    background: #667eea;
    color: white;
    padding: 3px 10px;
    border-radius: 3px;
    font-size: 11px;
    font-weight: normal;
}

.mandatory-badge {
    float: right;
    margin-right: 10px;
}

.form-group-sm {
    margin-bottom: 15px;
}

.form-group-sm label {
    font-weight: 600;
    font-size: 13px;
    margin-bottom: 6px;
    display: block;
    color: #333;
}

.form-group-sm small {
    font-size: 11px;
    color: #666;
    display: block;
    margin-top: 5px;
}

.payment-type-selector {
    margin-bottom: 15px;
}

.payment-type-options {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

.payment-type-selector .radio-option {
    display: flex;
    flex-direction: column;
    padding: 12px;
    border: 2px solid #e0e0e0;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.3s;
    min-height: 85px;
}

.payment-type-selector .radio-option:hover {
    border-color: #667eea;
    background: #f8f9ff;
    box-shadow: 0 2px 8px rgba(102, 126, 234, 0.1);
}

.payment-type-selector .radio-option.active {
    border-color: #667eea;
    background: linear-gradient(135deg, #f0f2ff 0%, #ffffff 100%);
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.2);
}

.payment-type-selector .radio-option-header {
    display: flex;
    align-items: center;
    margin-bottom: 8px;
}

.payment-type-selector input[type="radio"] {
    margin-right: 10px;
    width: 18px;
    height: 18px;
    cursor: pointer;
}

.payment-type-selector label {
    margin: 0;
    font-weight: normal;
    cursor: pointer;
    width: 100%;
}

.payment-type-selector .option-title {
    font-weight: 600;
    font-size: 14px;
    color: #333;
    display: flex;
    align-items: center;
}

.payment-type-selector .option-title i {
    margin-right: 8px;
    font-size: 16px;
}

.payment-type-selector .option-description {
    font-size: 12px;
    color: #666;
    margin-top: 5px;
    line-height: 1.4;
}

.months-section {
    padding: 12px;
    background: #fafafa;
    border-radius: 4px;
    border: 1px solid #e0e0e0;
    margin-top: 15px;
}

.months-section.disabled {
    opacity: 0.4;
    pointer-events: none;
    background: #f5f5f5;
}

.months-section-title {
    font-weight: 600;
    font-size: 12px;
    margin-bottom: 8px;
    color: #333;
}

.select-all-months {
    margin-bottom: 10px;
    padding: 6px 10px;
    background: white;
    border-radius: 3px;
    border: 1px solid #ddd;
}

.select-all-months label {
    margin: 0;
    font-weight: normal;
    cursor: pointer;
    font-size: 11px;
}

.months-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 8px;
}

.month-checkbox {
    background: white;
    padding: 6px 8px;
    border-radius: 4px;
    border: 1px solid #ddd;
    transition: all 0.2s;
    display: flex;
    align-items: center;
}

.month-checkbox:hover {
    border-color: #667eea;
    background: #f8f9ff;
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(102, 126, 234, 0.1);
}

.month-checkbox input[type="checkbox"] {
    width: 16px;
    height: 16px;
    cursor: pointer;
}

.month-checkbox input[type="checkbox"]:checked {
    accent-color: #667eea;
}

.month-checkbox input[type="checkbox"]:checked+label {
    color: #667eea;
    font-weight: 600;
}

.month-checkbox label {
    margin-left: 8px;
    margin-bottom: 0;
    font-weight: normal;
    cursor: pointer;
    font-size: 12px;
    user-select: none;
}

.settings-actions {
    margin: 0;
    padding: 15px 20px;
    background: #f5f5f5;
    border-top: 1px solid #ddd;
    text-align: center;
}

.btn-save-fee {
    background: #667eea;
    color: white;
    padding: 10px 30px;
    border: none;
    border-radius: 4px;
    font-size: 14px;
    font-weight: 600;
}

.btn-save-fee:hover {
    background: #5568d3;
    color: white;
}

.btn-cancel-fee {
    background: white;
    color: #666;
    padding: 10px 30px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 14px;
    margin-right: 10px;
}

.info-alert {
    padding: 10px 12px;
    margin-bottom: 15px;
    border-radius: 4px;
    background: #e8f4fd;
    border-left: 4px solid #667eea;
    color: #31708f;
    font-size: 11px;
}

.info-alert i {
    margin-right: 6px;
    color: #667eea;
}

.info-alert strong {
    font-size: 12px;
}

.info-alert ul {
    margin: 5px 0 0 20px;
    padding: 0;
}

.info-alert li {
    margin-bottom: 3px;
    line-height: 1.4;
}

.session-ended-alert {
    background: #fcf8e3;
    border: 1px solid #f0ad4e;
    border-left: 4px solid #d9534f;
    padding: 12px 15px;
    margin-bottom: 15px;
    border-radius: 4px;
    color: #8a6d3b;
    font-size: 13px;
}

.session-ended-alert i {
    color: #d9534f;
    margin-right: 8px;
    font-size: 16px;
}

.session-info-banner {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 12px 15px;
    margin-bottom: 15px;
    border-radius: 4px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 8px rgba(102, 126, 234, 0.3);
}

.session-info-left {
    display: flex;
    align-items: center;
    gap: 10px;
}

.session-info-left i {
    font-size: 18px;
}

.session-info-right {
    display: flex;
    align-items: center;
    gap: 10px;
}

.session-date {
    font-size: 12px;
    opacity: 0.95;
}

.session-date i {
    margin: 0 5px;
}

.month-checkbox.disabled-month {
    opacity: 0.3;
    pointer-events: none;
    background: #f9f9f9;
}
</style>

<div class="fee-settings-container">
    <?php if ($sessionEnded): ?>
    <div class="session-ended-alert">
        <i class="fa fa-exclamation-circle"></i>
        <strong>Session Ended:</strong> This session has ended on
        <?= date('d-M-Y', strtotime($sessionData['end_date'])) ?>.
        Changes will apply to ended session data only.
    </div>
    <?php endif; ?>

    <?php if (!empty($sessionData)): ?>
    <div class="session-info-banner">
        <div class="session-info-left">
            <i class="fa fa-calendar"></i>
            <strong><?= Html::encode($sessionData['session_name']) ?></strong>
        </div>
        <div class="session-info-right">
            <span class="session-date">
                <i class="fa fa-clock-o"></i>
                <?= date('d M Y', strtotime($sessionData['start_date'])) ?>
                <i class="fa fa-long-arrow-right"></i>
                <?= date('d M Y', strtotime($sessionData['end_date'])) ?>
            </span>
            <?php if ($sessionData['is_active'] == 1): ?>
            <span class="label label-success">Active</span>
            <?php else: ?>
            <span class="label label-default">Inactive</span>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

    <?php if (empty($fee_types)): ?>
    <div style="padding: 40px; text-align: center;">
        <i class="fa fa-exclamation-triangle" style="font-size: 48px; color: #f0ad4e; margin-bottom: 20px;"></i>
        <h4>No Fee Types Found!</h4>
        <p>Please create fee types first from the <a href="index.php?r=fee/type">Fee Types</a> page.</p>
        <button type="button" class="btn btn-default" onclick="Swal.close()">
            <i class="fa fa-times"></i> Close
        </button>
    </div>
    <?php else: ?>
    <form id="feeSettingsForm" method="POST" action="index.php?r=fee/settings">
        <?= Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->csrfToken) ?>

        <div class="tabbable tabs-left">
            <ul class="nav nav-tabs" id="feeTypeTabs">
                <?php foreach ($fee_types as $index => $type): ?>
                <li class="<?= $index === 0 ? 'active' : '' ?>" style="text-align:left">
                    <a data-toggle="tab" href="#fee-type-<?= $type['fee_type_id'] ?>">
                        <i class="fa fa-tag"></i>
                        <?= Html::encode($type['name']) ?>
                        <?php if ($type['is_mandatory']): ?>
                        <span class="label label-danger label-sm pull-right" style="margin-top: 2px;">!</span>
                        <?php endif; ?>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>

            <div class="tab-content">
                <?php foreach ($fee_types as $index => $type):
                        $currentPaymentType = $type['payment_type'] ?? 'one_time';
                        $applicableMonths = !empty($type['applicable_months']) ? explode(',', $type['applicable_months']) : [];
                    ?>
                <div id="fee-type-<?= $type['fee_type_id'] ?>" class="tab-pane <?= $index === 0 ? 'active' : '' ?>">
                    <div class="fee-section-header">
                        <i class="fa fa-tag"></i>
                        <?= Html::encode($type['name']) ?>
                        <?php if ($type['is_mandatory']): ?>
                        <span class="mandatory-badge label label-danger">Mandatory</span>
                        <?php endif; ?>
                        <?php if (!empty($type['fee_code'])): ?>
                        <span class="fee-code-badge"><?= Html::encode($type['fee_code']) ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="info-alert">
                        <i class="fa fa-info-circle"></i>
                        <strong>Payment Schedule Configuration</strong>
                        <ul>
                            <li><strong>One-Time:</strong> Fee charged once per session (e.g., Admission, Annual
                                Charges)</li>
                            <li><strong>Monthly:</strong> Fee charged on selected months (e.g., Tuition, Transport)</li>
                        </ul>
                    </div>

                    <div class="form-group-sm payment-type-selector">
                        <label>Payment Type <span style="color: red;">*</span></label>

                        <div class="payment-type-options">
                            <div class="radio-option <?= $currentPaymentType === 'one_time' ? 'active' : '' ?>"
                                onclick="$(this).find('input').prop('checked', true).trigger('change');">
                                <label>
                                    <div class="radio-option-header">
                                        <input type="radio" name="payment_type[<?= $type['fee_type_id'] ?>]"
                                            value="one_time" class="payment-type-radio"
                                            data-type-id="<?= $type['fee_type_id'] ?>"
                                            <?= $currentPaymentType === 'one_time' ? 'checked' : '' ?>>
                                        <div class="option-title">
                                            <i class="fa fa-calendar-check-o"></i>
                                            One-Time Payment
                                        </div>
                                    </div>
                                    <div class="option-description">
                                        Charged once per academic session. Best for: Admission Fee, Registration, Annual
                                        Charges
                                    </div>
                                </label>
                            </div>

                            <div class="radio-option <?= $currentPaymentType === 'monthly' ? 'active' : '' ?>"
                                onclick="$(this).find('input').prop('checked', true).trigger('change');">
                                <label>
                                    <div class="radio-option-header">
                                        <input type="radio" name="payment_type[<?= $type['fee_type_id'] ?>]"
                                            value="monthly" class="payment-type-radio"
                                            data-type-id="<?= $type['fee_type_id'] ?>"
                                            <?= $currentPaymentType === 'monthly' ? 'checked' : '' ?>>
                                        <div class="option-title">
                                            <i class="fa fa-calendar"></i>
                                            Monthly Payment
                                        </div>
                                    </div>
                                    <div class="option-description">
                                        Recurring charges on selected months. Best for: Tuition Fee, Transport Fee,
                                        Hostel Fee
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="months-section <?= $currentPaymentType === 'one_time' ? 'disabled' : '' ?>"
                        id="months-section-<?= $type['fee_type_id'] ?>">
                        <div class="months-section-title">
                            <i class="fa fa-calendar-o"></i> Applicable Months
                        </div>

                        <div class="select-all-months">
                            <label>
                                <input type="checkbox" class="select-all" data-type-id="<?= $type['fee_type_id'] ?>">
                                <strong>Select / Deselect All Months</strong>
                            </label>
                        </div>

                        <div class="months-grid">
                            <?php foreach ($months as $monthNum => $monthName):
                                        $isInSession = in_array($monthNum, $sessionMonths);
                                        $isChecked = in_array($monthNum, $applicableMonths);
                                    ?>
                            <div class="month-checkbox <?= !$isInSession ? 'disabled-month' : '' ?>"
                                title="<?= !$isInSession ? 'Not in session period' : '' ?>">
                                <input type="checkbox" name="months[<?= $type['fee_type_id'] ?>][<?= $monthNum ?>]"
                                    id="month_<?= $type['fee_type_id'] ?>_<?= $monthNum ?>" class="month-check"
                                    data-type-id="<?= $type['fee_type_id'] ?>" value="1"
                                    <?= $isChecked ? 'checked' : '' ?> <?= !$isInSession ? 'disabled' : '' ?>>
                                <label for="month_<?= $type['fee_type_id'] ?>_<?= $monthNum ?>">
                                    <?= $monthName ?>
                                </label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php if (count($sessionMonths) < 12): ?>
                        <div style="margin-top: 10px; font-size: 11px; color: #666;">
                            <i class="fa fa-info-circle"></i>
                            Only showing months in session period (<?= count($sessionMonths) ?> months available)
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="settings-actions">
            <button type="button" class="btn btn-cancel-fee" onclick="Swal.close()">
                <i class="fa fa-times"></i> Cancel
            </button>
            <button type="submit" class="btn btn-save-fee">
                <i class="fa fa-save"></i> Save All Settings
            </button>
        </div>
    </form>
    <?php endif; ?>
</div>

<script>
$(document).ready(function() {
    // Toggle months section based on payment type
    $(document).on('change', '.payment-type-radio', function() {
        var typeId = $(this).data('type-id');
        var paymentType = $(this).val();
        var monthsSection = $('#months-section-' + typeId);
        var radioOption = $(this).closest('.radio-option');

        // Update radio option styling
        radioOption.siblings('.radio-option').removeClass('active');
        radioOption.addClass('active');

        if (paymentType === 'monthly') {
            monthsSection.removeClass('disabled');
        } else {
            monthsSection.addClass('disabled');
            // Uncheck all months when switching to one-time
            monthsSection.find('.month-check').prop('checked', false);
        }
    });

    // Select/Deselect all months (only enabled ones)
    $(document).on('change', '.select-all', function() {
        var typeId = $(this).data('type-id');
        var checked = $(this).is(':checked');
        $('.month-check[data-type-id="' + typeId + '"]').not(':disabled').prop('checked', checked);
    });

    // Handle month checkbox click on the container
    $(document).on('click', '.month-checkbox', function(e) {
        // If clicked element is not the checkbox itself, toggle it (only if not disabled)
        if (!$(e.target).is('input[type="checkbox"]') && !$(e.target).is('label')) {
            var checkbox = $(this).find('input[type="checkbox"]');
            if (!checkbox.prop('disabled')) {
                checkbox.prop('checked', !checkbox.prop('checked'));
            }
        }
    });

    // Form submission
    $(document).on('submit', '#feeSettingsForm', function(e) {
        e.preventDefault();

        Swal.fire({
            title: 'Saving...',
            text: 'Updating fee configurations...',
            icon: 'info',
            allowOutsideClick: false,
            showConfirmButton: false,
            willOpen: () => {
                Swal.showLoading();
            }
        });

        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.message,
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: response.message
                    });
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to save settings. Please try again.'
                });
            }
        });
    });
});
</script>