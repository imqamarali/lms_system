<?php

use yii\helpers\Html;

// Get session data
$sessionData = Yii::$app->db->createCommand(
    "SELECT session_id, session_name, date as start_date, end_date, is_active 
     FROM session 
     WHERE session_id = :session_id"
)->bindValue(':session_id', Yii::$app->session->get('session_id'))->queryOne();
?>

<style>
    .class-config-container {
        background: #fff;
    }

    /* Session Info Banner */
    .session-info-banner {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 15px 20px;
        display: grid;
        grid-template-columns: auto 1fr auto;
        gap: 20px;
        align-items: center;
        box-shadow: 0 3px 12px rgba(102, 126, 234, 0.4);
        margin-bottom: 15px;
    }

    .session-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 45px;
        height: 45px;
        background: rgba(255, 255, 255, 0.15);
        border-radius: 50%;
        font-size: 20px;
    }

    .session-details {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .session-name {
        font-size: 16px;
        font-weight: 700;
        letter-spacing: 0.3px;
    }

    .session-dates {
        font-size: 12px;
        opacity: 0.9;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .session-dates i {
        font-size: 11px;
    }

    .session-status .label {
        padding: 5px 12px;
        font-size: 11px;
        border-radius: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Info Alert */
    .info-alert {
        padding: 10px 15px;
        margin-bottom: 15px;
        border-radius: 4px;
        background: #e8f4fd;
        border-left: 4px solid #667eea;
        color: #31708f;
        font-size: 12px;
    }

    .info-alert i {
        margin-right: 6px;
        color: #667eea;
    }

    /* Tabs Layout - Same as system_info.php */
    .tabbable.tabs-left .nav-tabs {
        border-bottom: none;
        border-right: 1px solid #ddd;
    }

    .tabbable.tabs-left .nav-tabs>li {
        float: none;
        margin-bottom: 2px;
    }

    .tabbable.tabs-left .nav-tabs>li>a {
        margin-right: 0;
        padding: 12px 15px;
        font-size: 13px;
    }

    .tabbable.tabs-left .nav-tabs>li.active>a {
        border-right-color: transparent;
        background: #f5f5f5;
        border-left: 3px solid #667eea;
        font-weight: 600;
        color: #667eea;
    }

    .tabbable.tabs-left .nav-tabs>li>a:hover {
        background: #f8f9fa;
    }

    .tab-content {
        overflow-y: auto;
        max-height: calc(100vh - 300px);
        padding: 15px 20px;
    }

    /* Config Section Header */
    .config-section-header {
        background: #f8f9fa;
        padding: 10px 15px;
        margin: -15px -20px 15px;
        border-bottom: 2px solid #667eea;
        font-weight: 600;
        color: #667eea;
    }

    /* Form Styling */
    .form-group-sm {
        margin-bottom: 15px;
    }

    .form-group-sm label {
        font-weight: 600;
        font-size: 11px;
        margin-bottom: 3px;
        display: block;
        color: #555;
    }

    .form-group-sm input,
    .form-group-sm select {
        height: 30px;
        padding: 4px 8px;
        font-size: 12px;
    }

    .form-group-sm small {
        font-size: 10px;
        color: #666;
        margin-top: 2px;
    }

    .fee-type-row {
        background: #f9f9f9;
        border: 1px solid #e0e0e0;
        border-radius: 4px;
        padding: 0px 12px;
        margin-bottom: 8px;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        gap: 15px;
    }


    .fee-type-row.enabled {
        border-color: #667eea;
        background: #f0f2ff;
        border-left: 4px solid #667eea;
    }

    .fee-type-left {
        display: flex;
        align-items: center;
        min-width: 250px;
        flex-shrink: 0;
    }

    .fee-type-toggle {
        display: flex;
        align-items: center;
        font-weight: 600;
        font-size: 13px;
    }

    .fee-type-toggle input[type="checkbox"] {
        width: 18px;
        height: 18px;
        margin-right: 10px;
        cursor: pointer;
        flex-shrink: 0;
    }

    .fee-type-right {
        display: none;
        flex: 1;
        grid-template-columns: 1.5fr 2fr 1.5fr 1fr 1fr;
        gap: 10px;
        align-items: center;
    }

    .fee-type-row.enabled .fee-type-right {
        display: grid;
    }

    .fee-type-badge {
        font-size: 10px;
        padding: 2px 6px;
        margin-left: 5px;
    }

    .auto-assign-section {
        margin-top: 15px;
        padding: 12px;
        background: #f8f9fa;
        border-radius: 4px;
        border: 1px solid #ddd;
    }

    .auto-assign-section label {
        margin: 0;
        display: flex;
        align-items: start;
        cursor: pointer;
    }

    .auto-assign-section input[type="checkbox"] {
        width: 18px;
        height: 18px;
        margin-right: 10px;
        margin-top: 2px;
        cursor: pointer;
    }

    /* Action Buttons */
    .btn-save-config {
        background: #667eea;
        color: white;
        padding: 8px 25px;
        border: none;
        border-radius: 4px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-save-config:hover {
        background: #5568d3;
        color: white;
    }

    .btn-generate {
        background: #5cb85c;
        color: white;
        padding: 8px 25px;
        border: none;
        border-radius: 4px;
        font-size: 13px;
        font-weight: 600;
        margin-left: 10px;
    }

    .btn-generate:hover {
        background: #4cae4c;
        color: white;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="no-padding">
    <div class="breadcrumbs ace-save-state" id="breadcrumbs">
        <ul class="breadcrumb">
            <li>
                <i class="ace-icon fa fa-home home-icon"></i>
                <a href="index.php">Home</a>
            </li>
            <li>
                <a href="index.php?r=fee/index">Fee Management</a>
            </li>
            <li class="active">Configure Class Fees & Generate</li>
        </ul>

        <div class="nav-search" id="nav-search">
            <span class="input-icon">
                <a href="index.php?r=fee/index" class="btn btn-xs btn-info">
                    <i class="ace-icon fa fa-arrow-left"></i>
                    Back to Dashboard
                </a>
            </span>
        </div>
    </div>
    <div class="page-content" id="table">

        <div class="widget-main">
            <form id="classConfigForm">
                <div class="config-section-header">
                    <i class="fa fa-cog"></i> Configure Fee Types for Classes
                </div>

                <div id="fee-types-list">
                    <?php foreach ($fee_types as $index => $fee_type):
                        $paymentType = $fee_type['payment_type'] ?? 'one_time';
                        $isMandatory = isset($fee_type['is_mandatory']) && $fee_type['is_mandatory'] == 1;

                        // Get existing configuration for this fee type from all classes
                        $existingConfigs = [];
                        if (isset($class_configs)) {
                            foreach ($class_configs as $classId => $classConfig) {
                                if (isset($classConfig['fee_types'])) {
                                    $existingType = null;
                                    foreach ($classConfig['fee_types'] as $ft) {
                                        if ($ft['fee_type_id'] == $fee_type['fee_type_id']) {
                                            $existingType = $ft;
                                            break;
                                        }
                                    }
                                    if ($existingType) {
                                        $existingConfigs[$classId] = $existingType;
                                    }
                                }
                            }
                        }
                        $defaultConfig = !empty($existingConfigs) ? reset($existingConfigs) : null;
                        $isChecked = !empty($existingConfigs);
                    ?>
                        <div class="fee-type-row" data-fee-type-id="<?= $fee_type['fee_type_id'] ?>"
                            style="margin-bottom: 5px; <?= $isChecked ? 'border-left: 4px solid #667eea;' : '' ?>">
                            <div class="fee-type-header"
                                style="display: flex; align-items: center; gap: 15px; padding: 5px; background: #f8f9fa; border-radius: 4px;">
                                <div class="fee-type-toggle">
                                    <input type="checkbox" class="fee-type-checkbox"
                                        data-fee-type-id="<?= $fee_type['fee_type_id'] ?>"
                                        id="fee_type_<?= $fee_type['fee_type_id'] ?>" <?= $isChecked ? 'checked' : '' ?>>
                                    <label for="fee_type_<?= $fee_type['fee_type_id'] ?>"
                                        style="margin: 0; font-weight: 600; font-size: 14px; cursor: pointer;">
                                        <?= Html::encode($fee_type['name']) ?>
                                    </label>
                                </div>
                                <div style="display: flex; gap: 10px; align-items: center;">
                                    <?php if ($isMandatory): ?>
                                        <span class="label label-danger fee-type-badge">Required</span>
                                    <?php endif; ?>
                                    <?php if ($paymentType === 'monthly'): ?>
                                        <span class="label label-info fee-type-badge">Monthly</span>
                                    <?php else: ?>
                                        <span class="label label-default fee-type-badge">One-Time</span>
                                    <?php endif; ?>
                                    <?php if ($isChecked): ?>
                                        <span class="label label-success fee-type-badge">
                                            <i class="fa fa-check"></i> Configured for <?= count($existingConfigs) ?> class(es)
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="fee-type-config-fields"
                                style="display: <?= $isChecked ? 'block' : 'none' ?>; padding: 15px; background: #fff; border: 1px solid #e0e0e0; border-radius: 4px;">
                                <div style="display: flex; align-items: flex-end; gap: 15px; flex-wrap: nowrap;">
                                    <div class="form-group-sm" style="flex: 1; min-width: 120px; margin-bottom: 0;">
                                        <label>Amount (Rs.) <span style="color: red;">*</span></label>
                                        <input type="number" name="amount_<?= $fee_type['fee_type_id'] ?>"
                                            class="form-control" min="0" step="0.01" placeholder="0.00"
                                            value="<?= $defaultConfig ? htmlspecialchars($defaultConfig['amount'] ?? '') : '' ?>"
                                            <?= $isChecked ? 'required' : '' ?>>
                                    </div>
                                    <div class="form-group-sm" style="flex: 1; min-width: 150px; margin-bottom: 0;">
                                        <label>Due Day of Month</label>
                                        <select name="due_day_<?= $fee_type['fee_type_id'] ?>" class="form-control">
                                            <option value="">No Due Date</option>
                                            <?php for ($day = 1; $day <= 31; $day++):
                                                $suffix = '';
                                                if ($day >= 11 && $day <= 13) {
                                                    $suffix = 'th';
                                                } else {
                                                    switch ($day % 10) {
                                                        case 1:
                                                            $suffix = 'st';
                                                            break;
                                                        case 2:
                                                            $suffix = 'nd';
                                                            break;
                                                        case 3:
                                                            $suffix = 'rd';
                                                            break;
                                                        default:
                                                            $suffix = 'th';
                                                    }
                                                }
                                                $selected = ($defaultConfig && isset($defaultConfig['due_day']) && $defaultConfig['due_day'] == $day) ? 'selected' : '';
                                            ?>
                                                <option value="<?= $day ?>" <?= $selected ?>><?= $day ?><?= $suffix ?></option>
                                            <?php endfor; ?>
                                        </select>
                                    </div>
                                    <div class="form-group-sm" style="flex: 1; min-width: 120px; margin-bottom: 0;">
                                        <label>Fine Type</label>
                                        <select name="fine_type_<?= $fee_type['fee_type_id'] ?>" class="form-control">
                                            <option value="none"
                                                <?= (!$defaultConfig || ($defaultConfig['fine_type'] ?? 'none') === 'none') ? 'selected' : '' ?>>
                                                No Fine</option>
                                            <option value="fixed"
                                                <?= ($defaultConfig && ($defaultConfig['fine_type'] ?? '') === 'fixed') ? 'selected' : '' ?>>
                                                Fixed</option>
                                            <option value="percentage"
                                                <?= ($defaultConfig && ($defaultConfig['fine_type'] ?? '') === 'percentage') ? 'selected' : '' ?>>
                                                Percentage</option>
                                        </select>
                                    </div>
                                    <div class="form-group-sm" style="flex: 1; min-width: 120px; margin-bottom: 0;">
                                        <label>Fine Value</label>
                                        <input type="number" name="fine_value_<?= $fee_type['fee_type_id'] ?>"
                                            class="form-control" min="0" step="0.01"
                                            value="<?= $defaultConfig ? htmlspecialchars($defaultConfig['fine_value'] ?? 0) : 0 ?>">
                                    </div>
                                    <div class="form-group-sm" style="flex: 1; min-width: 120px; margin-bottom: 0;">
                                        <label>Grace Days</label>
                                        <input type="number" name="grace_days_<?= $fee_type['fee_type_id'] ?>"
                                            class="form-control" min="0"
                                            value="<?= $defaultConfig ? htmlspecialchars($defaultConfig['grace_period_days'] ?? 0) : 0 ?>">
                                    </div>
                                    <div class="form-group-sm" style="flex: 2; min-width: 200px; margin-bottom: 0;">
                                        <label>Select Classes <span style="color: red;">*</span></label>
                                        <select name="selected_classes_<?= $fee_type['fee_type_id'] ?>[]"
                                            id="selected_classes_<?= $fee_type['fee_type_id'] ?>"
                                            class="chosen-select form-control" multiple data-placeholder="Select classes..."
                                            <?= $isChecked ? 'required' : '' ?>>
                                            <?php
                                            $configuredClassIds = array_keys($existingConfigs);
                                            foreach ($classes as $class):
                                                $isSelected = in_array($class['id'], $configuredClassIds) ? 'selected' : '';
                                            ?>
                                                <option value="<?= $class['id'] ?>" <?= $isSelected ?>>
                                                    <?= Html::encode($class['class_name']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="auto-assign-section" style="margin-top: 15px;">
                                    <label>
                                        <input type="checkbox" id="auto_assign_<?= $fee_type['fee_type_id'] ?>"
                                            name="auto_assign_<?= $fee_type['fee_type_id'] ?>" value="1" checked>
                                        <div>
                                            <strong style="display: block; margin-bottom: 4px; font-size: 13px;">Auto-assign
                                                to students in selected classes</strong>
                                            <small style="display: block; color: #666; font-size: 11px;">
                                                Automatically create fee structure for all students currently enrolled in
                                                the selected classes
                                            </small>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Action Buttons -->
                <div class="clearfix form-actions"
                    style="margin: 0; padding: 15px 20px; background: #f5f5f5; border-top: 1px solid #ddd;">
                    <div class="center">
                        <button type="button" class="btn btn-save-config" onclick="saveClassConfig()">
                            <i class="ace-icon fa fa-save"></i>
                            Save Configuration
                        </button>
                        <button type="button" class="btn btn-generate" onclick="proceedToGenerate()">
                            <i class="ace-icon fa fa-bolt"></i>
                            Save & Generate Fees
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Hidden Data -->
<div id="class-configs-data" style="display: none;"><?= json_encode($class_configs) ?></div>
<div id="fee-types-data" style="display: none;"><?= json_encode($fee_types) ?></div>
<div id="classes-data" style="display: none;"><?= json_encode($classes) ?></div>

<script>
    // Global variables
    window.classConfigs = {};
    window.feeTypes = [];
    window.classes = [];

    jQuery(function($) {
        // Initialize data
        window.classConfigs = JSON.parse($('#class-configs-data').text() || '{}');
        window.feeTypes = JSON.parse($('#fee-types-data').text() || '[]');
        window.classes = JSON.parse($('#classes-data').text() || '[]');

        // Handle checkbox toggle for fee types
        $(document).on('change', '.fee-type-checkbox', function() {
            var feeTypeId = $(this).data('fee-type-id');
            var isChecked = $(this).is(':checked');
            var configFields = $(this).closest('.fee-type-row').find('.fee-type-config-fields');
            var row = $(this).closest('.fee-type-row');

            if (isChecked) {
                configFields.slideDown(300);
                row.css('border-left', '4px solid #667eea');
                configFields.find('input[name^="amount_"], select[name^="selected_classes_"]').attr(
                    'required', true);

                // Initialize Chosen for the select if not already initialized
                var selectElement = $('#selected_classes_' + feeTypeId);
                if (!selectElement.next('.chosen-container').length) {
                    if (!ace.vars['touch']) {
                        selectElement.chosen({
                            allow_single_deselect: false,
                            width: '100%'
                        });
                    }
                }
            } else {
                configFields.slideUp(300);
                row.css('border-left', '');
                configFields.find('input[name^="amount_"], select[name^="selected_classes_"]').removeAttr(
                    'required');
            }
        });

        // Initialize Chosen for all visible select elements on page load
        if (!ace.vars['touch']) {
            // Initialize Chosen for already visible selects (pre-checked fee types)
            $('.fee-type-config-fields:visible .chosen-select').chosen({
                allow_single_deselect: false,
                width: '100%'
            });

            // Re-initialize Chosen when window is resized
            $(window).on('resize.chosen', function() {
                $('.chosen-select').each(function() {
                    var chosenContainer = $(this).next('.chosen-container');
                    if (chosenContainer.length) {
                        chosenContainer.css({
                            'width': '100%'
                        });
                    }
                });
            }).trigger('resize.chosen');
        }
    });

    function getDaySuffix(day) {
        if (day >= 11 && day <= 13) {
            return 'th';
        }
        switch (day % 10) {
            case 1:
                return 'st';
            case 2:
                return 'nd';
            case 3:
                return 'rd';
            default:
                return 'th';
        }
    }


    function saveClassConfig() {
        // Collect all checked fee types
        var feeTypeConfigs = [];
        var totalClasses = 0;

        $('.fee-type-checkbox:checked').each(function() {
            var feeTypeId = $(this).data('fee-type-id');
            var amount = $('input[name="amount_' + feeTypeId + '"]').val();

            if (!amount || amount <= 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Invalid Amount!',
                    text: 'Please enter a valid amount for all checked fee types.'
                });
                return false;
            }

            var selectedClasses = $('#selected_classes_' + feeTypeId).val();
            if (!selectedClasses || selectedClasses.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'No Classes Selected!',
                    text: 'Please select at least one class for all checked fee types.'
                });
                return false;
            }

            totalClasses += selectedClasses.length;

            var dueDay = $('select[name="due_day_' + feeTypeId + '"]').val();
            var feeTypeInfo = window.feeTypes.find(ft => ft.fee_type_id == feeTypeId);

            feeTypeConfigs.push({
                fee_type_id: feeTypeId,
                fee_type_name: feeTypeInfo ? feeTypeInfo.name : '',
                payment_type: feeTypeInfo ? feeTypeInfo.payment_type : 'one_time',
                amount: amount,
                due_day: dueDay && dueDay !== '' ? parseInt(dueDay) : null,
                fine_type: $('select[name="fine_type_' + feeTypeId + '"]').val() || 'none',
                fine_value: $('input[name="fine_value_' + feeTypeId + '"]').val() || 0,
                grace_days: $('input[name="grace_days_' + feeTypeId + '"]').val() || 0,
                selected_classes: selectedClasses,
                auto_assign: $('#auto_assign_' + feeTypeId).is(':checked') ? 1 : 0
            });
        });

        if (feeTypeConfigs.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'No Fee Types Selected!',
                text: 'Please check at least one fee type to configure.'
            });
            return;
        }

        Swal.fire({
            title: 'Saving...',
            text: 'Saving configuration for ' + feeTypeConfigs.length + ' fee type(s)',
            allowOutsideClick: false,
            showConfirmButton: false,
            willOpen: () => {
                Swal.showLoading();
            }
        });

        $.ajax({
            url: 'index.php?r=fee/save-fee-types-config',
            type: 'POST',
            data: {
                _csrf: '<?= Yii::$app->request->getCsrfToken() ?>',
                fee_type_configs: feeTypeConfigs
            },
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Saved!',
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
                    text: 'Failed to save configuration'
                });
            }
        });
    }

    function proceedToGenerate() {
        // Collect all checked fee types
        var feeTypeConfigs = [];

        $('.fee-type-checkbox:checked').each(function() {
            var feeTypeId = $(this).data('fee-type-id');
            var amount = $('input[name="amount_' + feeTypeId + '"]').val();

            if (!amount || amount <= 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Invalid Amount!',
                    text: 'Please enter a valid amount for all checked fee types.'
                });
                return false;
            }

            var selectedClasses = $('#selected_classes_' + feeTypeId).val();
            if (!selectedClasses || selectedClasses.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'No Classes Selected!',
                    text: 'Please select at least one class for all checked fee types.'
                });
                return false;
            }

            var dueDay = $('select[name="due_day_' + feeTypeId + '"]').val();
            var feeTypeInfo = window.feeTypes.find(ft => ft.fee_type_id == feeTypeId);

            feeTypeConfigs.push({
                fee_type_id: feeTypeId,
                fee_type_name: feeTypeInfo ? feeTypeInfo.name : '',
                payment_type: feeTypeInfo ? feeTypeInfo.payment_type : 'one_time',
                amount: amount,
                due_day: dueDay && dueDay !== '' ? parseInt(dueDay) : null,
                fine_type: $('select[name="fine_type_' + feeTypeId + '"]').val() || 'none',
                fine_value: $('input[name="fine_value_' + feeTypeId + '"]').val() || 0,
                grace_days: $('input[name="grace_days_' + feeTypeId + '"]').val() || 0,
                selected_classes: selectedClasses,
                auto_assign: $('#auto_assign_' + feeTypeId).is(':checked') ? 1 : 0
            });
        });

        if (feeTypeConfigs.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'No Fee Types Selected!',
                text: 'Please check at least one fee type before proceeding.'
            });
            return;
        }

        Swal.fire({
            title: 'Saving...',
            text: 'Saving configuration and preparing to generate',
            allowOutsideClick: false,
            showConfirmButton: false,
            willOpen: () => {
                Swal.showLoading();
            }
        });

        $.ajax({
            url: 'index.php?r=fee/save-fee-types-config',
            type: 'POST',
            data: {
                _csrf: '<?= Yii::$app->request->getCsrfToken() ?>',
                fee_type_configs: feeTypeConfigs
            },
            success: function(response) {
                if (response.success) {
                    Swal.close();
                    showGenerateFeesForm();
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
                    text: 'Failed to save configuration'
                });
            }
        });
    }

    function showGenerateFeesForm() {
        const months = ['January', 'February', 'March', 'April', 'May', 'June',
            'July', 'August', 'September', 'October', 'November', 'December'
        ];
        const currentMonth = new Date().getMonth() + 1;
        const currentYear = new Date().getFullYear();

        let startMonthOptions = '';
        let endMonthOptions = '';
        for (let i = 1; i <= 12; i++) {
            startMonthOptions += '<option value="' + i + '" ' + (i === currentMonth ? 'selected' : '') + '>' + months[i -
                1] + '</option>';
            endMonthOptions += '<option value="' + i + '" ' + (i === currentMonth ? 'selected' : '') + '>' + months[i - 1] +
                '</option>';
        }

        let yearOptions = '';
        for (let y = currentYear - 1; y <= currentYear + 1; y++) {
            yearOptions += '<option value="' + y + '" ' + (y === currentYear ? 'selected' : '') + '>' + y + '</option>';
        }

        Swal.fire({
            title: '<i class="fa fa-calendar-check-o"></i> Generate Fees',
            html: `
            <div class="alert alert-info" style="text-align: left; margin-bottom: 15px; font-size: 13px;">
                <i class="fa fa-info-circle"></i>
                <strong>About Fee Generation:</strong><br>
                This will create fee structures for all configured classes based on their fee types and payment schedules.
            </div>
            <div style="text-align: left;">
                <div class="row" style="margin-bottom: 15px;">
                    <div class="col-sm-6">
                        <label style="font-weight: 600;">Start Month <span style="color: red;">*</span></label>
                        <select id="start_month" class="form-control" style="padding: 8px;">${startMonthOptions}</select>
                    </div>
                    <div class="col-sm-6">
                        <label style="font-weight: 600;">Start Year <span style="color: red;">*</span></label>
                        <select id="start_year" class="form-control" style="padding: 8px;">${yearOptions}</select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-6">
                        <label style="font-weight: 600;">End Month <span style="color: red;">*</span></label>
                        <select id="end_month" class="form-control" style="padding: 8px;">${endMonthOptions}</select>
                    </div>
                    <div class="col-sm-6">
                        <label style="font-weight: 600;">End Year <span style="color: red;">*</span></label>
                        <select id="end_year" class="form-control" style="padding: 8px;">${yearOptions}</select>
                    </div>
                </div>
            </div>
            <div class="alert alert-warning" style="text-align: left; margin-top: 15px; font-size: 12px;">
                <i class="fa fa-exclamation-triangle"></i>
                <strong>Note:</strong> Duplicate entries (same student, same month) will be automatically skipped.
            </div>
        `,
            width: 650,
            showCancelButton: true,
            showDenyButton: true,
            confirmButtonColor: '#5cb85c',
            denyButtonColor: '#5bc0de',
            cancelButtonColor: '#d33',
            confirmButtonText: '<i class="fa fa-bolt"></i> Generate Now',
            denyButtonText: '<i class="fa fa-search"></i> Preview First',
            cancelButtonText: '<i class="fa fa-times"></i> Cancel',
            preConfirm: () => {
                return {
                    start_month: document.getElementById('start_month').value,
                    start_year: document.getElementById('start_year').value,
                    end_month: document.getElementById('end_month').value,
                    end_year: document.getElementById('end_year').value
                };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                generateFeesNow(result.value);
            } else if (result.isDenied) {
                const dateRange = {
                    start_month: document.getElementById('start_month').value,
                    start_year: document.getElementById('start_year').value,
                    end_month: document.getElementById('end_month').value,
                    end_year: document.getElementById('end_year').value
                };
                showGenerationPreview(dateRange);
            }
        });
    }

    function showGenerationPreview(dateRange) {
        Swal.fire({
            title: 'Loading Preview...',
            text: 'Calculating what will be generated',
            allowOutsideClick: false,
            showConfirmButton: false,
            willOpen: () => {
                Swal.showLoading();
            }
        });

        $.ajax({
            url: 'index.php?r=fee/preview-generation',
            type: 'POST',
            data: {
                _csrf: '<?= Yii::$app->request->getCsrfToken() ?>',
                start_month: dateRange.start_month,
                start_year: dateRange.start_year,
                end_month: dateRange.end_month,
                end_year: dateRange.end_year
            },
            success: function(response) {
                if (response.success) {
                    let previewHtml =
                        '<div style="text-align: left; max-height: 500px; overflow-y: auto;"><div class="alert alert-info" style="font-size: 13px; margin-bottom: 15px;"><i class="fa fa-info-circle"></i><strong>Generation Summary</strong><br>Total Fee Masters: <strong>' +
                        response.fee_masters_count + '</strong><br>Month(s) to Process: <strong>' + response
                        .months_count + '</strong><br>Total Fee Entries: <strong>' + response.total_entries +
                        '</strong></div>';

                    if (response.preview_data.length === 0) {
                        previewHtml +=
                            '<div class="alert alert-warning"><i class="fa fa-exclamation-triangle"></i><strong>No Configured Classes Found!</strong><br>Please configure class fees first.</div>';
                    } else {
                        previewHtml += '<div style="margin-top: 10px;">';
                        response.preview_data.forEach((item) => {
                            // Build fee type badges
                            let feeTypeBadges = '';

                            // One-time fees
                            if (item.one_time_fees && item.one_time_fees.length > 0) {
                                feeTypeBadges +=
                                    '<div style="margin-bottom: 4px;"><strong style="font-size: 11px; color: #999;">One-Time Fees (First Month Only):</strong><br>';
                                item.one_time_fees.forEach(ft => {
                                    feeTypeBadges +=
                                        '<span class="label label-default" style="font-size: 10px; margin-right: 4px;">' +
                                        ft.name + ': Rs. ' + parseFloat(ft.amount).toFixed(2) +
                                        '</span>';
                                });
                                feeTypeBadges += '</div>';
                            }

                            // Monthly fees
                            if (item.monthly_fees && item.monthly_fees.length > 0) {
                                feeTypeBadges +=
                                    '<div style="margin-bottom: 4px;"><strong style="font-size: 11px; color: #999;">Monthly Fees (All Months):</strong><br>';
                                item.monthly_fees.forEach(ft => {
                                    feeTypeBadges +=
                                        '<span class="label label-info" style="font-size: 10px; margin-right: 4px;">' +
                                        ft.name + ': Rs. ' + parseFloat(ft.amount).toFixed(2) +
                                        '</span>';
                                });
                                feeTypeBadges += '</div>';
                            }

                            previewHtml +=
                                '<div style="background: #f8f9fa; border: 1px solid #ddd; border-radius: 4px; padding: 12px; margin-bottom: 10px;">' +
                                '<div style="font-weight: 600; color: #667eea; margin-bottom: 8px;"><i class="fa fa-graduation-cap"></i> ' +
                                item.class_name + '</div>' +
                                '<div style="font-size: 12px; color: #666;">' +
                                '<strong>Fee Group:</strong> ' + item.fee_group + '<br>' +
                                '<strong>Students:</strong> ' + item.student_count + '<br>' +
                                '<strong>Fee Types:</strong> ' + item.fee_types_count + '<br>' +
                                '<strong>One-Time Amount:</strong> <span style="color: #555;">Rs. ' +
                                parseFloat(item.one_time_amount || 0).toFixed(2) + '</span><br>' +
                                '<strong>Monthly Amount:</strong> <span style="color: #5bc0de;">Rs. ' +
                                parseFloat(item.monthly_amount || 0).toFixed(2) + '</span><br>' +
                                '<strong>Total per Student:</strong> <span style="font-weight: 600; color: #667eea;">Rs. ' +
                                parseFloat(item.total_amount || 0).toFixed(2) + '</span><br>' +
                                '<strong>Total Entries:</strong> ' + item.total_entries +
                                ' <small style="color: #999;">(' +
                                (item.one_time_entries || 0) + ' one-time + ' + (item.monthly_entries ||
                                    0) + ' monthly)</small>' +
                                '</div>' +
                                '<div style="margin-top: 8px; padding-top: 8px; border-top: 1px solid #ddd;"><small style="color: #888;">' +
                                feeTypeBadges + '</small></div></div>';
                        });
                        previewHtml += '</div>';
                    }

                    previewHtml += '</div>';

                    Swal.fire({
                        title: '<i class="fa fa-eye"></i> Generation Preview',
                        html: previewHtml,
                        width: 750,
                        showCancelButton: response.preview_data.length > 0,
                        showConfirmButton: response.preview_data.length > 0,
                        confirmButtonColor: '#5cb85c',
                        cancelButtonColor: '#d33',
                        confirmButtonText: '<i class="fa fa-check"></i> Proceed with Generation',
                        cancelButtonText: '<i class="fa fa-times"></i> Cancel'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            generateFeesNow(dateRange);
                        }
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Preview Failed',
                        text: response.message
                    });
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Failed to load preview'
                });
            }
        });
    }

    function generateFeesNow(dateRange) {
        // Collect all checked fee type configurations
        var feeTypeConfigs = [];

        $('.fee-type-checkbox:checked').each(function() {
            var feeTypeId = $(this).data('fee-type-id');
            var amount = $('input[name="amount_' + feeTypeId + '"]').val();

            if (!amount || amount <= 0) {
                return true; // Skip invalid entries
            }

            var selectedClasses = $('#selected_classes_' + feeTypeId).val();
            if (!selectedClasses || selectedClasses.length === 0) {
                return true; // Skip if no classes selected
            }

            var dueDay = $('select[name="due_day_' + feeTypeId + '"]').val();
            var feeTypeInfo = window.feeTypes.find(ft => ft.fee_type_id == feeTypeId);

            feeTypeConfigs.push({
                fee_type_id: feeTypeId,
                fee_type_name: feeTypeInfo ? feeTypeInfo.name : '',
                payment_type: feeTypeInfo ? feeTypeInfo.payment_type : 'one_time',
                amount: amount,
                due_day: dueDay && dueDay !== '' ? parseInt(dueDay) : null,
                fine_type: $('select[name="fine_type_' + feeTypeId + '"]').val() || 'none',
                fine_value: $('input[name="fine_value_' + feeTypeId + '"]').val() || 0,
                grace_days: $('input[name="grace_days_' + feeTypeId + '"]').val() || 0,
                selected_classes: selectedClasses,
                auto_assign: $('#auto_assign_' + feeTypeId).is(':checked') ? 1 : 0
            });
        });

        if (feeTypeConfigs.length === 0) {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'No valid fee types configured'
            });
            return;
        }

        Swal.fire({
            title: 'Generating Fees...',
            html: '<div style="text-align: center; padding: 20px;"><i class="ace-icon fa fa-spinner fa-spin blue" style="font-size: 48px;"></i><p style="margin-top: 15px; font-size: 14px;">Creating fee structures for <strong>' +
                feeTypeConfigs.length +
                ' fee type(s)</strong>...<br><small>This may take a moment. Please wait.</small></p></div>',
            allowOutsideClick: false,
            showConfirmButton: false
        });

        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'index.php?r=fee/generate-monthly-fees';

        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_csrf';
        csrfInput.value = '<?= Yii::$app->request->getCsrfToken() ?>';
        form.appendChild(csrfInput);

        // Add date range
        for (const [key, value] of Object.entries(dateRange)) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = key;
            input.value = value;
            form.appendChild(input);
        }

        // Add all fee type configs as JSON
        const feeTypeConfigsInput = document.createElement('input');
        feeTypeConfigsInput.type = 'hidden';
        feeTypeConfigsInput.name = 'fee_type_configs_json';
        feeTypeConfigsInput.value = JSON.stringify(feeTypeConfigs);
        form.appendChild(feeTypeConfigsInput);

        // Debug: Log what we're sending
        console.log('Generating fees with data:', {
            dateRange: dateRange,
            feeTypeConfigs: feeTypeConfigs
        });

        document.body.appendChild(form);
        form.submit();
    }

    // Check for flash messages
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
            timer: 3000,
            showConfirmButton: false
        });
    <?php endif; ?>
</script>