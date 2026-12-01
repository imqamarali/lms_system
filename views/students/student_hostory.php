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
                            <div class="widget-main">
                                <div style="text-align: center; margin-bottom: 20px;">
                                    <img src="https://cdn.pixabay.com/photo/2015/03/04/22/35/avatar-659652_640.png"
                                        alt="Student Photo"
                                        style="width: 120px; height: 120px; border-radius: 50%; border: 3px solid #ddd; box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);">
                                    <h4 style="margin-top: 15px;">
                                        <strong><?= htmlspecialchars($student['student_name']) ?></strong>
                                    </h4>
                                    <p style="color: #666;">
                                        <?= htmlspecialchars($student['class_name'] ?? 'N/A') ?>
                                        (<?= htmlspecialchars($student['section_name'] ?? 'N/A') ?>)
                                    </p>
                                </div>

                                <hr>

                                <div class="profile-user-info">
                                    <div class="profile-info-row">
                                        <div class="profile-info-name">
                                            <i class="ace-icon fa fa-id-card blue"></i> Admission No
                                        </div>
                                        <div class="profile-info-value">
                                            <span><?= htmlspecialchars($student['admission_no']) ?></span>
                                        </div>
                                    </div>

                                    <div class="profile-info-row">
                                        <div class="profile-info-name">
                                            <i class="ace-icon fa fa-hashtag green"></i> Roll No
                                        </div>
                                        <div class="profile-info-value">
                                            <span><?= htmlspecialchars($student['roll_no'] ?? 'N/A') ?></span>
                                        </div>
                                    </div>

                                    <div class="profile-info-row">
                                        <div class="profile-info-name">
                                            <i class="ace-icon fa fa-venus-mars purple"></i> Gender
                                        </div>
                                        <div class="profile-info-value">
                                            <span><?= htmlspecialchars($student['gender'] ?? 'N/A') ?></span>
                                        </div>
                                    </div>

                                    <div class="profile-info-row">
                                        <div class="profile-info-name">
                                            <i class="ace-icon fa fa-calendar orange"></i> Date of Birth
                                        </div>
                                        <div class="profile-info-value">
                                            <span><?= $student['dob'] ? date('d M Y', strtotime($student['dob'])) : 'N/A' ?></span>
                                        </div>
                                    </div>

                                    <div class="profile-info-row">
                                        <div class="profile-info-name">
                                            <i class="ace-icon fa fa-envelope red"></i> Email
                                        </div>
                                        <div class="profile-info-value">
                                            <span><?= htmlspecialchars($student['email'] ?? 'N/A') ?></span>
                                        </div>
                                    </div>

                                    <div class="profile-info-row">
                                        <div class="profile-info-name">
                                            <i class="ace-icon fa fa-phone green"></i> Mobile
                                        </div>
                                        <div class="profile-info-value">
                                            <span><?= htmlspecialchars($student['mobile_number'] ?? 'N/A') ?></span>
                                        </div>
                                    </div>

                                    <?php if (!empty($student['father_name'])): ?>
                                    <div class="profile-info-row">
                                        <div class="profile-info-name">
                                            <i class="ace-icon fa fa-male blue"></i> Father Name
                                        </div>
                                        <div class="profile-info-value">
                                            <span><?= htmlspecialchars($student['father_name']) ?></span>
                                        </div>
                                    </div>
                                    <?php endif; ?>

                                    <?php if (!empty($student['mother_name'])): ?>
                                    <div class="profile-info-row">
                                        <div class="profile-info-name">
                                            <i class="ace-icon fa fa-female pink"></i> Mother Name
                                        </div>
                                        <div class="profile-info-value">
                                            <span><?= htmlspecialchars($student['mother_name']) ?></span>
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
                            <div class="widget-main">
                                <?php if (empty($promotions)): ?>
                                <div class="alert alert-info text-center">
                                    <i class="ace-icon fa fa-info-circle fa-2x"></i>
                                    <h4 style="margin-top: 15px;">No Promotion History</h4>
                                    <p>This student has no promotion records yet.</p>
                                </div>
                                <?php else: ?>
                                <div class="timeline-container">
                                    <?php foreach ($promotions as $index => $promotion): ?>
                                    <div class="timeline-item">
                                        <div class="timeline-marker">
                                            <i
                                                class="ace-icon fa fa-arrow-up <?= $promotion['promotion_status'] == 'promoted' ? 'green' : ($promotion['promotion_status'] == 'demoted' ? 'red' : 'orange') ?>"></i>
                                        </div>
                                        <div class="timeline-content">
                                            <div class="widget-box transparent">
                                                <div class="widget-header">
                                                    <h5 class="widget-title smaller">
                                                        <span class="grey">
                                                            <i class="ace-icon fa fa-clock-o"></i>
                                                            <?= date('d M Y, h:i A', strtotime($promotion['promoted_at'])) ?>
                                                        </span>
                                                        <span
                                                            class="label label-<?= $promotion['promotion_status'] == 'promoted' ? 'success' : ($promotion['promotion_status'] == 'demoted' ? 'danger' : 'warning') ?> pull-right">
                                                            <?= ucfirst($promotion['promotion_status']) ?>
                                                        </span>
                                                    </h5>
                                                </div>
                                                <div class="widget-body">
                                                    <div class="widget-main">
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="infobox infobox-blue">
                                                                    <div class="infobox-icon">
                                                                        <i class="ace-icon fa fa-building"></i>
                                                                    </div>
                                                                    <div class="infobox-data">
                                                                        <div class="infobox-content">From Class</div>
                                                                        <div class="infobox-content2">
                                                                            <strong><?= htmlspecialchars($promotion['from_class_name'] ?? 'N/A') ?></strong>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="infobox infobox-green">
                                                                    <div class="infobox-icon">
                                                                        <i class="ace-icon fa fa-building"></i>
                                                                    </div>
                                                                    <div class="infobox-data">
                                                                        <div class="infobox-content">To Class</div>
                                                                        <div class="infobox-content2">
                                                                            <strong><?= htmlspecialchars($promotion['to_class_name'] ?? 'N/A') ?></strong>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="row" style="margin-top: 10px;">
                                                            <div class="col-md-6">
                                                                <div class="infobox infobox-orange">
                                                                    <div class="infobox-icon">
                                                                        <i class="ace-icon fa fa-th"></i>
                                                                    </div>
                                                                    <div class="infobox-data">
                                                                        <div class="infobox-content">From Section</div>
                                                                        <div class="infobox-content2">
                                                                            <strong><?= htmlspecialchars($promotion['from_section_name'] ?? 'N/A') ?></strong>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="infobox infobox-pink">
                                                                    <div class="infobox-icon">
                                                                        <i class="ace-icon fa fa-th"></i>
                                                                    </div>
                                                                    <div class="infobox-data">
                                                                        <div class="infobox-content">To Section</div>
                                                                        <div class="infobox-content2">
                                                                            <strong><?= htmlspecialchars($promotion['to_section_name'] ?? 'N/A') ?></strong>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="row" style="margin-top: 10px;">
                                                            <div class="col-md-6">
                                                                <p><strong>From Session:</strong>
                                                                    <?= htmlspecialchars($promotion['from_session_name'] ?? $promotion['from_session_id']) ?>
                                                                </p>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <p><strong>To Session:</strong>
                                                                    <?= htmlspecialchars($promotion['to_session_name'] ?? $promotion['to_session_id']) ?>
                                                                </p>
                                                            </div>
                                                        </div>

                                                        <?php if (!empty($promotion['promoted_by_name'])): ?>
                                                        <div class="row" style="margin-top: 10px;">
                                                            <div class="col-md-12">
                                                                <p><strong>Promoted By:</strong>
                                                                    <span
                                                                        class="label label-info"><?= htmlspecialchars($promotion['promoted_by_name']) ?></span>
                                                                </p>
                                                            </div>
                                                        </div>
                                                        <?php endif; ?>

                                                        <?php if (!empty($promotion['remarks'])): ?>
                                                        <div class="alert alert-warning" style="margin-top: 10px;">
                                                            <strong>Remarks:</strong>
                                                            <?= htmlspecialchars($promotion['remarks']) ?>
                                                        </div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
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
.timeline-container {
    position: relative;
    padding-left: 30px;
}

.timeline-item {
    position: relative;
    margin-bottom: 30px;
    padding-left: 50px;
}

.timeline-item:not(:last-child)::before {
    content: '';
    position: absolute;
    left: 15px;
    top: 40px;
    bottom: -30px;
    width: 2px;
    background: #ddd;
}

.timeline-marker {
    position: absolute;
    left: 0;
    top: 0;
    width: 32px;
    height: 32px;
    background: #fff;
    border: 2px solid #ddd;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1;
}

.timeline-content {
    position: relative;
}

.profile-user-info {
    margin-top: 20px;
}

.profile-info-row {
    display: flex;
    margin-bottom: 15px;
    padding-bottom: 15px;
    border-bottom: 1px solid #eee;
}

.profile-info-row:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}

.profile-info-name {
    width: 40%;
    font-weight: bold;
    color: #555;
}

.profile-info-value {
    width: 60%;
    color: #333;
}

.profile-info-value span {
    word-break: break-word;
}

@media (max-width: 768px) {
    .timeline-container {
        padding-left: 20px;
    }

    .timeline-item {
        padding-left: 40px;
    }

    .timeline-marker {
        width: 28px;
        height: 28px;
    }

    .profile-info-row {
        flex-direction: column;
    }

    .profile-info-name {
        width: 100%;
        margin-bottom: 5px;
    }

    .profile-info-value {
        width: 100%;
    }
}
</style>