<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php?r=students/index">Students Information</a>
                </li>
                <li>
                    <a href="index.php?r=reporting/student_history">Student History Report</a>
                </li>
                <li class="active">Student History</li>
            </ul>
        </div>

        <div class="page-content">
            <div class="row">
                <!-- Student Information Card -->
                <div class="col-md-4 col-xs-12">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat">
                            <h4 class="widget-title">
                                <i class="ace-icon fa fa-user"></i>
                                Student Information
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main" style="padding: 10px;">
                                <div style="text-align: center; margin-bottom: 15px;">
                                    <img src="https://cdn.pixabay.com/photo/2015/03/04/22/35/avatar-659652_640.png"
                                        alt="Student Photo"
                                        style="width: 100px; height: 100px; border-radius: 50%; border: 2px solid #ddd;">
                                    <h4 style="margin: 8px 0 5px 0; font-size: 16px;">
                                        <strong><?= htmlspecialchars($student['student_name']) ?></strong>
                                    </h4>
                                    <p style="color: #666; margin: 0; font-size: 12px;">
                                        <?= htmlspecialchars($student['class_name'] ?? 'N/A') ?>
                                        (<?= htmlspecialchars($student['section_name'] ?? 'N/A') ?>)
                                    </p>
                                </div>

                                <div class="profile-user-info">
                                    <div class="profile-info-row">
                                        <div class="profile-info-name">
                                            <i class="ace-icon fa fa-id-card blue"></i> Admission No
                                        </div>
                                        <div class="profile-info-value">
                                            <?= htmlspecialchars($student['admission_no']) ?>
                                        </div>
                                    </div>

                                    <div class="profile-info-row">
                                        <div class="profile-info-name">
                                            <i class="ace-icon fa fa-hashtag green"></i> Roll No
                                        </div>
                                        <div class="profile-info-value">
                                            <?= htmlspecialchars($student['roll_no'] ?? 'N/A') ?>
                                        </div>
                                    </div>

                                    <div class="profile-info-row">
                                        <div class="profile-info-name">
                                            <i class="ace-icon fa fa-venus-mars purple"></i> Gender
                                        </div>
                                        <div class="profile-info-value">
                                            <?= htmlspecialchars($student['gender'] ?? 'N/A') ?>
                                        </div>
                                    </div>

                                    <div class="profile-info-row">
                                        <div class="profile-info-name">
                                            <i class="ace-icon fa fa-calendar orange"></i> Date of Birth
                                        </div>
                                        <div class="profile-info-value">
                                            <?= $student['dob'] ? date('d M Y', strtotime($student['dob'])) : 'N/A' ?>
                                        </div>
                                    </div>

                                    <div class="profile-info-row">
                                        <div class="profile-info-name">
                                            <i class="ace-icon fa fa-envelope red"></i> Email
                                        </div>
                                        <div class="profile-info-value">
                                            <?= htmlspecialchars($student['email'] ?? 'N/A') ?>
                                        </div>
                                    </div>

                                    <div class="profile-info-row">
                                        <div class="profile-info-name">
                                            <i class="ace-icon fa fa-phone green"></i> Mobile
                                        </div>
                                        <div class="profile-info-value">
                                            <?= htmlspecialchars($student['mobile_number'] ?? 'N/A') ?>
                                        </div>
                                    </div>

                                    <?php if (!empty($student['father_name'])): ?>
                                    <div class="profile-info-row">
                                        <div class="profile-info-name">
                                            <i class="ace-icon fa fa-male blue"></i> Father Name
                                        </div>
                                        <div class="profile-info-value">
                                            <?= htmlspecialchars($student['father_name']) ?>
                                        </div>
                                    </div>
                                    <?php endif; ?>

                                    <?php if (!empty($student['mother_name'])): ?>
                                    <div class="profile-info-row">
                                        <div class="profile-info-name">
                                            <i class="ace-icon fa fa-female pink"></i> Mother Name
                                        </div>
                                        <div class="profile-info-value">
                                            <?= htmlspecialchars($student['mother_name']) ?>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Promotion History -->
                <div class="col-md-8 col-xs-12">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat">
                            <h4 class="widget-title">
                                <i class="ace-icon fa fa-history"></i>
                                Promotion History
                                <span class="badge badge-info"><?= count($promotions) ?></span>
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main" style="padding: 10px;">
                                <?php if (empty($promotions)): ?>
                                <div class="alert alert-info text-center" style="padding: 15px; margin: 0;">
                                    <i class="ace-icon fa fa-info-circle"></i>
                                    <span>No promotion history available</span>
                                </div>
                                <?php else: ?>
                                <div class="promotion-list">
                                    <?php foreach ($promotions as $index => $promotion): ?>
                                    <div class="promotion-item">
                                        <div class="promotion-header">
                                            <div class="promotion-date">
                                                <i class="ace-icon fa fa-clock-o"></i>
                                                <?= date('d M Y', strtotime($promotion['promoted_at'])) ?>
                                            </div>
                                            <span
                                                class="label label-<?= $promotion['promotion_status'] == 'promoted' ? 'success' : ($promotion['promotion_status'] == 'demoted' ? 'danger' : 'warning') ?>">
                                                <?= ucfirst($promotion['promotion_status']) ?>
                                            </span>
                                        </div>
                                        <div class="promotion-body">
                                            <div class="promotion-row">
                                                <div class="promotion-col">
                                                    <span class="promotion-label">
                                                        <i class="ace-icon fa fa-building blue"></i> From:
                                                    </span>
                                                    <span class="promotion-value">
                                                        <?= htmlspecialchars($promotion['from_class_name'] ?? 'N/A') ?>
                                                        <?php if ($promotion['from_section_name']): ?>
                                                        (<?= htmlspecialchars($promotion['from_section_name']) ?>)
                                                        <?php endif; ?>
                                                    </span>
                                                </div>
                                                <div class="promotion-arrow">
                                                    <i class="ace-icon fa fa-arrow-right"></i>
                                                </div>
                                                <div class="promotion-col">
                                                    <span class="promotion-label">
                                                        <i class="ace-icon fa fa-building green"></i> To:
                                                    </span>
                                                    <span class="promotion-value">
                                                        <?= htmlspecialchars($promotion['to_class_name'] ?? 'N/A') ?>
                                                        <?php if ($promotion['to_section_name']): ?>
                                                        (<?= htmlspecialchars($promotion['to_section_name']) ?>)
                                                        <?php endif; ?>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="promotion-meta">
                                                <?php if (!empty($promotion['from_session_name']) || !empty($promotion['to_session_name'])): ?>
                                                <span class="meta-item">
                                                    <i class="ace-icon fa fa-calendar"></i>
                                                    Session:
                                                    <?= htmlspecialchars($promotion['from_session_name'] ?? $promotion['from_session_id']) ?>
                                                    →
                                                    <?= htmlspecialchars($promotion['to_session_name'] ?? $promotion['to_session_id']) ?>
                                                </span>
                                                <?php endif; ?>
                                                <?php if (!empty($promotion['promoted_by_name'])): ?>
                                                <span class="meta-item">
                                                    <i class="ace-icon fa fa-user"></i>
                                                    By: <?= htmlspecialchars($promotion['promoted_by_name']) ?>
                                                </span>
                                                <?php endif; ?>
                                            </div>
                                            <?php if (!empty($promotion['remarks'])): ?>
                                            <div class="promotion-remarks">
                                                <i class="ace-icon fa fa-comment"></i>
                                                <strong>Remarks:</strong> <?= htmlspecialchars($promotion['remarks']) ?>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.promotion-list {
    position: relative;
}

.promotion-item {
    background: #fff;
    border: 1px solid #e5e5e5;
    border-radius: 4px;
    margin-bottom: 10px;
    padding: 10px 12px;
    transition: all 0.2s ease;
}

.promotion-item:hover {
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    border-color: #d0d0d0;
}

.promotion-item:last-child {
    margin-bottom: 0;
}

.promotion-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 8px;
    padding-bottom: 8px;
    border-bottom: 1px solid #f0f0f0;
}

.promotion-date {
    font-size: 11px;
    color: #666;
    display: flex;
    align-items: center;
}

.promotion-date i {
    margin-right: 5px;
    color: #999;
}

.promotion-body {
    padding-top: 5px;
}

.promotion-row {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 6px;
}

.promotion-col {
    flex: 1;
    display: flex;
    flex-direction: column;
    font-size: 12px;
}

.promotion-label {
    color: #666;
    font-size: 11px;
    margin-bottom: 2px;
    display: flex;
    align-items: center;
}

.promotion-label i {
    margin-right: 4px;
    width: 14px;
}

.promotion-value {
    color: #333;
    font-weight: 600;
    font-size: 12px;
}

.promotion-arrow {
    color: #999;
    font-size: 14px;
    padding: 0 5px;
}

.promotion-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 6px;
    padding-top: 6px;
    border-top: 1px solid #f5f5f5;
    font-size: 11px;
    color: #777;
}

.meta-item {
    display: flex;
    align-items: center;
}

.meta-item i {
    margin-right: 4px;
    color: #999;
}

.promotion-remarks {
    margin-top: 6px;
    padding: 6px 8px;
    background: #fff3cd;
    border-left: 3px solid #ffc107;
    border-radius: 2px;
    font-size: 11px;
    color: #856404;
}

.promotion-remarks i {
    margin-right: 5px;
}

.profile-user-info {
    margin-top: 0;
}

.profile-info-row {
    display: flex;
    align-items: center;
    margin-bottom: 8px;
    padding: 6px 0;
    border-bottom: 1px solid #f0f0f0;
    min-height: 32px;
}

.profile-info-row:last-child {
    border-bottom: none;
    margin-bottom: 0;
}

.profile-info-row:hover {
    background-color: #f9f9f9;
    border-radius: 3px;
    padding-left: 5px;
    padding-right: 5px;
}

.profile-info-name {
    width: 45%;
    font-weight: 600;
    color: #555;
    font-size: 12px;
    display: flex;
    align-items: center;
}

.profile-info-name i {
    margin-right: 6px;
    width: 16px;
    text-align: center;
}

.profile-info-value {
    width: 55%;
    color: #333;
    font-size: 12px;
    word-break: break-word;
}

@media (max-width: 768px) {
    .profile-info-row {
        flex-direction: row;
        margin-bottom: 6px;
        padding: 5px 0;
    }

    .profile-info-name {
        width: 45%;
        margin-bottom: 0;
        font-size: 11px;
    }

    .profile-info-value {
        width: 55%;
        font-size: 11px;
    }

    .widget-main {
        padding: 8px !important;
    }

    .promotion-item {
        padding: 8px 10px;
    }

    .promotion-row {
        flex-direction: column;
        gap: 5px;
    }

    .promotion-arrow {
        transform: rotate(90deg);
        padding: 2px 0;
    }

    .promotion-meta {
        flex-direction: column;
        gap: 6px;
    }

    .promotion-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 5px;
    }
}
</style>