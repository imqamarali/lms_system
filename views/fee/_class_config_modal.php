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
    min-height: 600px;
    max-height: 700px;
}

/* Tab Styles - Same as Settings */
.tabbable.tabs-left .nav-tabs {
    border-bottom: none;
    border-right: 1px solid #ddd;
    min-width: 220px;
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
    text-align: left;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.tabbable.tabs-left .nav-tabs>li>a i {
    margin-right: 8px;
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
    overflow-y: visible;
    max-height: none;
    padding: 10px 15px;
    min-height: 450px;
}

/* Session Info Banner - Enhanced */
.session-info-banner {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 15px 20px;
    margin-bottom: 15px;
    border-radius: 6px;
    display: grid;
    grid-template-columns: auto 1fr auto;
    gap: 20px;
    align-items: center;
    box-shadow: 0 3px 12px rgba(102, 126, 234, 0.4);
    border: 2px solid rgba(255, 255, 255, 0.2);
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

.session-status {
    display: flex;
    align-items: center;
    gap: 8px;
}

.session-status .label {
    padding: 5px 12px;
    font-size: 11px;
    border-radius: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Class Tab Styles */
.class-tab-label {
    display: flex;
    flex-direction: column;
    gap: 3px;
    flex: 1;
}

.class-name-text {
    font-weight: 600;
    font-size: 13px;
}

.student-count {
    font-size: 11px;
    opacity: 0.8;
}

.class-status-badge {
    display: flex;
    align-items: center;
}

.config-empty {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 300px;
    color: #999;
}

.config-empty i {
    font-size: 48px;
    margin-bottom: 15px;
    opacity: 0.3;
}

.config-header {
    padding: 8px 12px;
    background: #f8f9fa;
    border-bottom: 2px solid #667eea;
    margin: -10px -15px 10px -15px;
}

.config-header h4 {
    margin: 0;
    color: #667eea;
    font-size: 14px;
    font-weight: 600;
}

.fee-type-row {
    background: #f9f9f9;
    border: 1px solid #e0e0e0;
    border-radius: 4px;
    padding: 8px 10px;
    margin-bottom: 8px;
    transition: all 0.3s;
}

.fee-type-row:hover {
    border-color: #667eea;
    background: #f8f9ff;
}

.fee-type-row.enabled {
    border-color: #667eea;
    background: #f0f2ff;
    border-left: 4px solid #667eea;
}

.fee-type-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 5px;
}

.fee-type-toggle {
    display: flex;
    align-items: center;
    font-weight: 600;
    font-size: 12px;
}

.fee-type-toggle input[type="checkbox"] {
    width: 16px;
    height: 16px;
    margin-right: 8px;
    cursor: pointer;
}

.fee-type-details {
    display: none;
    margin-top: 8px;
    padding-top: 8px;
    border-top: 1px solid #ddd;
}

.config-actions {
    margin: 0;
    padding: 10px 15px;
    background: #f5f5f5;
    border-top: 1px solid #ddd;
    text-align: center;
}

.form-row {
    display: grid;
    grid-template-columns: 2fr 2fr 1.5fr 1fr 1fr;
    gap: 6px;
    margin-bottom: 5px;
}

.form-field label {
    display: block;
    font-size: 10px;
    font-weight: 600;
    margin-bottom: 2px;
    color: #666;
}

.form-field input,
.form-field select {
    width: 100%;
    padding: 4px 6px;
    border: 1px solid #ddd;
    border-radius: 3px;
    font-size: 11px;
}

.fee-type-badge {
    font-size: 9px;
    padding: 1px 4px;
    margin-left: 5px;
}

.info-alert {
    padding: 8px 10px;
    margin-bottom: 10px;
    border-radius: 4px;
    background: #e8f4fd;
    border-left: 4px solid #667eea;
    color: #31708f;
    font-size: 11px;
    line-height: 1.4;
}

.info-alert i {
    margin-right: 6px;
    color: #667eea;
}
</style>

<div class="class-config-container">
    <!-- Session Info Banner -->
    <?php if (!empty($sessionData)): ?>
    <div class="session-info-banner">
        <div class="session-icon">
            <i class="fa fa-calendar-check-o"></i>
        </div>
        <div class="session-details">
            <div class="session-name">
                <?= Html::encode($sessionData['session_name']) ?>
            </div>
            <div class="session-dates">
                <i class="fa fa-calendar"></i>
                <?= date('d M Y', strtotime($sessionData['start_date'])) ?>
                <i class="fa fa-long-arrow-right"></i>
                <?= date('d M Y', strtotime($sessionData['end_date'])) ?>
            </div>
        </div>
        <div class="session-status">
            <?php if ($sessionData['is_active'] == 1): ?>
            <span class="label label-success">
                <i class="fa fa-check-circle"></i> Active Session
            </span>
            <?php else: ?>
            <span class="label label-default">
                <i class="fa fa-times-circle"></i> Inactive
            </span>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

    <div class="info-alert">
        <i class="fa fa-info-circle"></i>
        <strong>Configure Class-wise Fee Structure:</strong> Select a class from the tabs and configure fee types with
        amounts, due dates, and fine settings.
    </div>

    <!-- Tabs Layout -->
    <div class="tabbable tabs-left">
        <ul class="nav nav-tabs" id="classTabs">
            <?php foreach ($classes as $index => $class):
                $isConfigured = isset($class_configs[$class['id']]) && !empty($class_configs[$class['id']]);

                // Get student count for this class
                $studentCount = Yii::$app->db->createCommand(
                    "SELECT COUNT(*) FROM students 
                     WHERE class_id = :class_id 
                     AND session_id = :session_id 
                     AND disable_id IS NULL"
                )->bindValues([
                    ':class_id' => $class['id'],
                    ':session_id' => Yii::$app->session->get('session_id')
                ])->queryScalar();
            ?>
            <li class="<?= $index === 0 ? 'active' : '' ?>" data-class-id="<?= $class['id'] ?>">
                <a data-toggle="tab" href="#class-<?= $class['id'] ?>"
                    data-class-name="<?= Html::encode($class['class_name']) ?>"
                    onclick="selectClass(<?= $class['id'] ?>, '<?= Html::encode($class['class_name']) ?>')">
                    <div class="class-tab-label">
                        <div>
                            <i class="fa fa-graduation-cap"></i>
                            <span class="class-name-text"><?= Html::encode($class['class_name']) ?></span>
                        </div>
                        <div class="student-count">
                            <?= $studentCount ?> Students
                        </div>
                    </div>
                    <div class="class-status-badge">
                        <?php if ($isConfigured): ?>
                        <span class="label label-success label-sm">
                            <i class="fa fa-check"></i>
                        </span>
                        <?php else: ?>
                        <span class="label label-default label-sm">
                            <i class="fa fa-plus"></i>
                        </span>
                        <?php endif; ?>
                    </div>
                </a>
            </li>
            <?php endforeach; ?>
        </ul>

        <div class="tab-content" id="config-panel">
            <?php foreach ($classes as $index => $class): ?>
            <div id="class-<?= $class['id'] ?>" class="tab-pane <?= $index === 0 ? 'active' : '' ?>">
                <div class="config-empty">
                    <i class="fa fa-cog"></i>
                    <h4>Loading Configuration...</h4>
                    <p>Please wait while we load the fee configuration for this class</p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Actions -->
    <div class="config-actions" style="display: none;" id="config-actions-bar">
        <button type="button" class="btn btn-default" onclick="Swal.close()">
            <i class="fa fa-times"></i> Close
        </button>
        <button type="button" class="btn btn-primary" onclick="saveClassConfig()">
            <i class="fa fa-save"></i> Save Configuration
        </button>
        <button type="button" class="btn btn-success" onclick="proceedToGenerate()">
            <i class="fa fa-bolt"></i> Save & Generate Fees
        </button>
    </div>
</div>

<!-- Hidden form data -->
<div id="class-configs-data" style="display: none;"><?= json_encode($class_configs) ?></div>
<div id="fee-types-data" style="display: none;"><?= json_encode($fee_types) ?></div>