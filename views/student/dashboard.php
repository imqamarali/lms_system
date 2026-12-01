<?php

use yii\helpers\Html;
use yii\helpers\Url;

// Get current school information
$school_id = Yii::$app->session->get('user_array')['school_id'] ?? null;
$current_school = null;
if ($school_id) {
    try {
        $current_school = Yii::$app->db->createCommand('SELECT * FROM school WHERE school_id = :school_id')
            ->bindValue(':school_id', $school_id)
            ->queryOne();
    } catch (\Exception $e) {
        $current_school = null;
    }
}

$navbar_color = $current_school['navbar_color'] ?? '#0f4c29';
$school_name = $current_school['school_name'] ?? 'School Management System';

$student_name = ($student_data['first_name'] ?? '') . ' ' . ($student_data['last_name'] ?? 'Student');
$class_name = $student_data['class_name'] ?? 'N/A';
$section_name = $student_data['section_name'] ?? 'N/A';
$admission_no = $student_data['admission_no'] ?? 'N/A';
$roll_no = $student_data['roll_no'] ?? 'N/A';

$this->title = 'Student Dashboard';
?>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Poppins', sans-serif;
    font-size: 13px;
}

/* Welcome Banner */
.welcome-banner {
    background: linear-gradient(135deg, <?=$navbar_color ?>f5 0%, <?=$navbar_color ?>dd 100%);
    color: white;
    padding: 12px 18px;
    border-radius: 8px;
    margin-bottom: 12px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    flex-shrink: 0;
    display: flex;
    align-items: center;
    gap: 15px;
}

.welcome-profile-picture {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    border: 3px solid rgba(255, 255, 255, 0.3);
    object-fit: cover;
    flex-shrink: 0;
    background: rgba(255, 255, 255, 0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 24px;
}

.welcome-profile-picture img {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
}

.welcome-content {
    flex: 1;
    min-width: 0;
}

.welcome-banner h2 {
    margin: 0 0 5px 0;
    font-size: 18px;
    font-weight: 700;
}

.welcome-banner p {
    margin: 0;
    font-size: 12px;
    opacity: 0.9;
}

.welcome-info {
    display: flex;
    gap: 20px;
    margin-top: 10px;
    flex-wrap: wrap;
}

.welcome-info-item {
    display: flex;
    align-items: center;
    gap: 6px;
}

.welcome-info-item i {
    font-size: 13px;
    opacity: 0.9;
}

.welcome-info-item span {
    font-size: 11px;
}

/* Stats Grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 10px;
    margin-bottom: 12px;
    flex-shrink: 0;
}

.stat-card {
    background: white;
    border-radius: 8px;
    padding: 12px 15px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
    border-left: 3px solid;
}

.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 3px 12px rgba(0, 0, 0, 0.12);
}

.stat-card.blue {
    border-left-color: #4dabf7;
}

.stat-card.green {
    border-left-color: #51cf66;
}

.stat-card.orange {
    border-left-color: #ffa726;
}

.stat-card.red {
    border-left-color: #ff6b6b;
}

.stat-card.purple {
    border-left-color: #b197fc;
}

.stat-card.teal {
    border-left-color: #20c997;
}

.stat-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 8px;
}

.stat-title {
    font-size: 10px;
    color: #6c757d;
    text-transform: uppercase;
    font-weight: 600;
    letter-spacing: 0.3px;
}

.stat-icon {
    width: 28px;
    height: 28px;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
}

.stat-card.blue .stat-icon {
    background: rgba(77, 171, 247, 0.1);
    color: #4dabf7;
}

.stat-card.green .stat-icon {
    background: rgba(81, 207, 102, 0.1);
    color: #51cf66;
}

.stat-card.orange .stat-icon {
    background: rgba(255, 167, 38, 0.1);
    color: #ffa726;
}

.stat-card.red .stat-icon {
    background: rgba(255, 107, 107, 0.1);
    color: #ff6b6b;
}

.stat-card.purple .stat-icon {
    background: rgba(177, 151, 252, 0.1);
    color: #b197fc;
}

.stat-card.teal .stat-icon {
    background: rgba(32, 201, 151, 0.1);
    color: #20c997;
}

.stat-value {
    font-size: 24px;
    font-weight: 700;
    color: #2d3748;
    margin-bottom: 3px;
    line-height: 1.2;
}

.stat-subtitle {
    font-size: 9px;
    color: #95a5a6;
}

/* Info Cards */
.info-cards {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 10px;
    flex: 1;
    min-height: 0;
    align-items: stretch;
}

.info-card {
    background: white;
    border-radius: 8px;
    padding: 12px 15px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    display: flex;
    flex-direction: column;
    height: 100%;
    width: 100%;
    overflow: hidden;
}

.info-card h3 {
    margin: 0 0 12px 0;
    font-size: 13px;
    font-weight: 600;
    color: #2d3748;
    display: flex;
    align-items: center;
    gap: 8px;
    flex-shrink: 0;
    padding-bottom: 8px;
    border-bottom: 2px solid #f1f3f5;
}

.info-card h3 i {
    color: <?=$navbar_color ?>;
    font-size: 14px;
}

.info-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 8px 0;
    border-bottom: 1px solid #f1f3f5;
    transition: background 0.2s ease;
}

.info-item:hover {
    background: #f8f9fa;
    padding-left: 5px;
    padding-right: 5px;
    margin-left: -5px;
    margin-right: -5px;
    border-radius: 4px;
}

.info-item:last-child {
    border-bottom: none;
}

.info-label {
    color: #6c757d;
    font-size: 11px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.info-label i {
    font-size: 10px;
    opacity: 0.7;
}

.info-value {
    color: #2d3748;
    font-weight: 600;
    font-size: 11px;
    text-align: right;
}

/* Timetable Styles */
.timetable-list-wrapper {
    position: relative;
    width: 100%;
    padding: 0 5px;
}

.timetable-list {
    height: 100%;
    overflow-x: auto;
    overflow-y: hidden;
    display: flex;
    gap: 10px;
    padding: 5px 0;
    -webkit-overflow-scrolling: touch;
    scrollbar-width: none;
    /* Firefox */
    -ms-overflow-style: none;
    /* IE and Edge */
}

.timetable-list::-webkit-scrollbar {
    display: none;
    /* Chrome, Safari, Opera */
}

.scroll-arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: transparent;
    border: transparent;
    border-radius: 50%;
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    z-index: 10;
    transition: all 0.3s ease;
    color: rgba(0, 0, 0, 0.1);
}

.scroll-arrow:hover {
    background: white;
    transform: translateY(-50%) scale(1.1);
}

.scroll-arrow:active {
    transform: translateY(-50%) scale(0.95);
}

.scroll-arrow-left {
    left: 5px;
}

.scroll-arrow-right {
    right: 5px;
}

.scroll-arrow.disabled {
    opacity: 0.3;
    cursor: not-allowed;
    pointer-events: none;
}

/* Show arrows only on desktop */
@media (min-width: 769px) {
    .scroll-arrow {
        display: flex;
    }
}

.timetable-item {
    min-width: 200px;
    max-width: 200px;
    padding: 12px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    background: white;
    display: flex;
    flex-direction: column;
    gap: 8px;
    transition: all 0.2s ease;
    flex-shrink: 0;
}

.timetable-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    border-color: #cbd5e0;
}

.timetable-time {
    font-size: 10px;
    color: #6c757d;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 4px;
}

.timetable-time i {
    font-size: 9px;
}

.timetable-subject {
    font-size: 12px;
    font-weight: 600;
    color: #2d3748;
    line-height: 1.4;
}

.timetable-teacher {
    font-size: 10px;
    color: #95a5a6;
    display: flex;
    align-items: center;
    gap: 4px;
}

.timetable-teacher i {
    font-size: 9px;
}

.timetable-room {
    font-size: 9px;
    color: #b197fc;
    background: rgba(177, 151, 252, 0.1);
    padding: 4px 8px;
    border-radius: 4px;
    font-weight: 500;
    white-space: nowrap;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    align-self: flex-start;
}

.timetable-room i {
    font-size: 8px;
}

.empty-state {
    text-align: center;
    padding: 30px 20px;
    color: #95a5a6;
    font-size: 11px;
    font-style: italic;
    min-width: 100%;
    flex-shrink: 0;
}

.upcoming-class-item {
    min-width: 200px;
    max-width: 200px;
    padding: 12px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    background: white;
    display: flex;
    flex-direction: column;
    gap: 8px;
    transition: all 0.2s ease;
    flex-shrink: 0;
}

.upcoming-class-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    border-color: #cbd5e0;
}

.upcoming-class-header {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.upcoming-class-day {
    font-size: 9px;
    color: #b197fc;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    display: flex;
    align-items: center;
    gap: 4px;
}

.upcoming-class-day i,
.upcoming-class-time i,
.upcoming-class-subject i,
.upcoming-class-meta i {
    font-size: 8px;
    opacity: 0.7;
}

.upcoming-class-time {
    font-size: 9px;
    color: #6c757d;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 4px;
}

.upcoming-class-subject {
    font-size: 12px;
    font-weight: 600;
    color: #2d3748;
    line-height: 1.4;
    display: flex;
    align-items: center;
    gap: 6px;
}

.upcoming-class-meta {
    display: flex;
    flex-direction: column;
    gap: 4px;
    font-size: 9px;
    color: #95a5a6;
}

.upcoming-class-meta span {
    display: flex;
    align-items: center;
    gap: 4px;
}

@media (max-width: 1200px) {
    .info-cards {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .page-content {
        padding: 8px 10px !important;
        height: calc(100vh - 122px);
    }

    .welcome-banner {
        padding: 10px 12px;
        gap: 12px;
        flex-wrap: wrap;
    }

    .welcome-profile-picture {
        width: 50px;
        height: 50px;
        font-size: 20px;
    }

    .welcome-banner h2 {
        font-size: 16px;
    }

    .welcome-banner p {
        font-size: 11px;
    }

    .welcome-info {
        gap: 12px;
        margin-top: 8px;
    }

    .welcome-info-item {
        gap: 4px;
    }

    .welcome-info-item i {
        font-size: 12px;
    }

    .welcome-info-item span {
        font-size: 10px;
    }

    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }

    .stat-card {
        padding: 12px;
    }

    .stat-title {
        font-size: 11px;
    }

    .stat-value {
        font-size: 20px;
    }

    .stat-subtitle {
        font-size: 10px;
    }

    .info-cards {
        grid-template-columns: 1fr;
        gap: 10px;
    }

    .info-card {
        padding: 10px;
        height: 40%;
        width: 100%;
        max-width: 100%;
    }

    .info-card h3 {
        margin-bottom: 10px;
        padding-bottom: 6px;
    }

    .timetable-list {
        height: 220px;
    }

    .timetable-list-wrapper {
        padding: 0;
    }

    .scroll-arrow {
        display: none;
        /* Hide arrows on mobile */
    }

    .info-card-title {
        font-size: 13px;
    }

    .info-card h3 {
        font-size: 14px;
    }

    .timetable-item {
        /* min-width: 170px;
            max-width: 170px; */
        padding: 8px;
    }

    .timetable-time {
        font-size: 8px;
    }

    .timetable-subject {
        font-size: 10px;
    }

    .timetable-teacher {
        font-size: 8px;
    }

    .timetable-time {
        font-size: 9px;
    }

    .timetable-subject {
        font-size: 11px;
    }

    .timetable-teacher {
        font-size: 9px;
    }

    .timetable-room {
        font-size: 8px;
        padding: 3px 6px;
    }

    .upcoming-class-item {
        min-width: 180px;
        max-width: 180px;
        padding: 10px;
    }

    .upcoming-class-header {
        gap: 3px;
    }

    .upcoming-class-day,
    .upcoming-class-time {
        font-size: 9px;
    }

    .upcoming-class-subject {
        font-size: 10px;
    }

    .upcoming-class-meta {
        font-size: 9px;
        flex-wrap: wrap;
    }

    .info-item {
        padding: 8px 0;
        font-size: 11px;
    }

    .info-label {
        font-size: 10px;
    }

    .info-value {
        font-size: 11px;
    }
}

@media (max-width: 480px) {
    .page-content {
        padding: 5px 8px !important;
    }

    .welcome-banner {
        padding: 8px 10px;
        gap: 10px;
    }

    .welcome-profile-picture {
        width: 45px;
        height: 45px;
        font-size: 18px;
    }

    .welcome-banner h2 {
        font-size: 14px;
        margin-bottom: 3px;
    }

    .welcome-banner p {
        font-size: 10px;
    }

    .welcome-info {
        flex-direction: column;
        gap: 8px;
        margin-top: 6px;
    }

    .welcome-info-item {
        width: 100%;
    }

    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 8px;
    }

    .stat-card {
        padding: 10px;
    }

    .stat-title {
        font-size: 10px;
    }

    .stat-value {
        font-size: 18px;
    }

    .stat-subtitle {
        font-size: 9px;
    }

    .info-card {
        padding: 8px;
        height: 100%;
        width: 100%;
        max-width: 100%;
    }

    .info-card h3 {
        margin-bottom: 8px;
        padding-bottom: 5px;
        font-size: 12px;
    }

    .timetable-list {
        height: 100%;
    }

    .timetable-list-wrapper {
        padding: 0;
    }

    .scroll-arrow {
        display: none;
        /* Hide arrows on mobile */
    }

    .info-card h3 {
        font-size: 13px;
    }

    .timetable-item {
        min-width: 150px;
        max-width: 150px;
        padding: 6px;
    }

    .timetable-time {
        font-size: 7px;
    }

    .timetable-subject {
        font-size: 9px;
    }

    .timetable-teacher {
        font-size: 7px;
    }

    .timetable-room {
        font-size: 6px;
        padding: 2px 4px;
    }

    .upcoming-class-item {
        min-width: 150px;
        max-width: 150px;
        padding: 6px;
        max-width: 160px;
        padding: 8px;
    }

    .upcoming-class-day,
    .upcoming-class-time {
        font-size: 8px;
    }

    .upcoming-class-subject {
        font-size: 9px;
    }

    .upcoming-class-meta {
        font-size: 8px;
    }

    .info-item {
        padding: 6px 0;
        font-size: 10px;
    }

    .info-label {
        font-size: 9px;
    }

    .info-value {
        font-size: 10px;
    }
}
</style>

<div class="page-content">
    <div class="student-dashboard">
        <!-- Welcome Banner -->
        <div class="welcome-banner">
            <?php
            $photo_path = $student_data['photo_path'] ?? null;
            $profile_photo_url = !empty($photo_path) ? Url::to('@web/' . $photo_path, true) : null;
            $initials = strtoupper(substr($student_data['first_name'] ?? 'S', 0, 1) . substr($student_data['last_name'] ?? 'T', 0, 1));
            ?>
            <div class="welcome-profile-picture">
                <?php if ($profile_photo_url): ?>
                <img src="<?= $profile_photo_url ?>" alt="Profile Picture"
                    onerror="this.style.display='none'; this.parentElement.innerHTML='<?= $initials ?>';">
                <?php else: ?>
                <?= $initials ?>
                <?php endif; ?>
            </div>
            <div class="welcome-content">
                <h2>Welcome, <?= Html::encode($student_name) ?>! 👋</h2>
                <p><?= Html::encode($school_name) ?> • <?= date('l, F j, Y') ?></p>
                <div class="welcome-info">
                    <div class="welcome-info-item">
                        <i class="fa fa-graduation-cap"></i>
                        <span><?= Html::encode($class_name) ?> - <?= Html::encode($section_name) ?></span>
                    </div>
                    <div class="welcome-info-item">
                        <i class="fa fa-id-card"></i>
                        <span>Admission: <?= Html::encode($admission_no) ?></span>
                    </div>
                    <div class="welcome-info-item">
                        <i class="fa fa-hashtag"></i>
                        <span>Roll No: <?= Html::encode($roll_no) ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card blue">
                <div class="stat-header">
                    <div class="stat-title">Attendance</div>
                    <div class="stat-icon">
                        <i class="fa fa-calendar-check-o"></i>
                    </div>
                </div>
                <div class="stat-value"><?= $stats['attendance_percentage'] ?? 0 ?>%</div>
                <div class="stat-subtitle">Overall Attendance Rate</div>
            </div>

            <div class="stat-card orange">
                <div class="stat-header">
                    <div class="stat-title">Pending Fees</div>
                    <div class="stat-icon">
                        <i class="fa fa-money"></i>
                    </div>
                </div>
                <div class="stat-value"><?= number_format($stats['pending_fees'] ?? 0, 0) ?></div>
                <div class="stat-subtitle">Amount Due (PKR)</div>
            </div>

            <div class="stat-card purple">
                <div class="stat-header">
                    <div class="stat-title">Upcoming Exams</div>
                    <div class="stat-icon">
                        <i class="fa fa-file-text"></i>
                    </div>
                </div>
                <div class="stat-value"><?= $stats['upcoming_exams'] ?? 0 ?></div>
                <div class="stat-subtitle">Scheduled Exams</div>
            </div>

            <div class="stat-card red">
                <div class="stat-header">
                    <div class="stat-title">Assignments</div>
                    <div class="stat-icon">
                        <i class="fa fa-tasks"></i>
                    </div>
                </div>
                <div class="stat-value"><?= $stats['assignments'] ?? 0 ?></div>
                <div class="stat-subtitle">Pending Assignments</div>
            </div>

            <div class="stat-card teal">
                <div class="stat-header">
                    <div class="stat-title">Notices</div>
                    <div class="stat-icon">
                        <i class="fa fa-bullhorn"></i>
                    </div>
                </div>
                <div class="stat-value"><?= $stats['notices'] ?? 0 ?></div>
                <div class="stat-subtitle">New Notices (30 days)</div>
            </div>
        </div>

        <!-- Info Cards -->
        <div class="info-cards">
            <!-- Today's Timetable -->
            <div class="info-card">
                <h3><i class="fa fa-calendar"></i> Today's Timetable</h3>
                <div class="timetable-list-wrapper">
                    <button class="scroll-arrow scroll-arrow-left" onclick="scrollTimetable('today', 'left')">
                        <i class="fa fa-chevron-left"></i>
                    </button>
                    <div class="timetable-list" id="today-timetable-list">
                        <?php if (!empty($today_timetable)): ?>
                        <?php foreach ($today_timetable as $period): ?>
                        <div class="timetable-item">
                            <div class="timetable-time">
                                <i class="fa fa-clock-o"></i>
                                <?= date('g:i', strtotime($period['start_time'])) ?> -
                                <?= date('g:i A', strtotime($period['end_time'])) ?>
                            </div>
                            <div class="timetable-subject">
                                <?= Html::encode($period['subject_name'] ?? 'N/A') ?>
                            </div>
                            <div class="timetable-teacher"
                                title="<?= Html::encode($period['teacher_name'] ?? 'N/A') ?>">
                                <i class="fa fa-user"></i>
                                <?= Html::encode($period['teacher_name'] ?? 'N/A') ?>
                            </div>
                            <?php if (!empty($period['room_number'])): ?>
                            <div class="timetable-room" title="Room: <?= Html::encode($period['room_number']) ?>">
                                <i class="fa fa-map-marker"></i> <?= Html::encode($period['room_number']) ?>
                            </div>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                        <?php else: ?>
                        <div class="empty-state">
                            <i class="fa fa-calendar-times-o"
                                style="font-size: 24px; margin-bottom: 8px; display: block; opacity: 0.5;"></i>
                            No classes scheduled for today
                        </div>
                        <?php endif; ?>
                    </div>
                    <button class="scroll-arrow scroll-arrow-right" onclick="scrollTimetable('today', 'right')">
                        <i class="fa fa-chevron-right"></i>
                    </button>
                </div>
            </div>

            <!-- Upcoming Classes -->
            <div class="info-card">
                <h3><i class="fa fa-clock-o"></i> Upcoming Classes</h3>
                <div class="timetable-list-wrapper">
                    <button class="scroll-arrow scroll-arrow-left" onclick="scrollTimetable('upcoming', 'left')">
                        <i class="fa fa-chevron-left"></i>
                    </button>
                    <div class="timetable-list" id="upcoming-timetable-list">
                        <?php if (!empty($upcoming_classes)): ?>
                        <?php foreach ($upcoming_classes as $class): ?>
                        <div class="upcoming-class-item">
                            <div class="upcoming-class-header">
                                <span class="upcoming-class-day">
                                    <i class="fa fa-calendar-o"></i> <?= Html::encode($class['day_name'] ?? 'Today') ?>
                                </span>
                                <span class="upcoming-class-time">
                                    <i class="fa fa-clock-o"></i> <?= date('g:i A', strtotime($class['start_time'])) ?>
                                </span>
                            </div>
                            <div class="upcoming-class-subject">
                                <i class="fa fa-book"></i> <?= Html::encode($class['subject_name'] ?? 'N/A') ?>
                            </div>
                            <div class="upcoming-class-meta">
                                <span><i class="fa fa-user"></i>
                                    <?= Html::encode($class['teacher_name'] ?? 'N/A') ?></span>
                                <?php if (!empty($class['room_number'])): ?>
                                <span class="timetable-room">
                                    <i class="fa fa-map-marker"></i> <?= Html::encode($class['room_number']) ?>
                                </span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php else: ?>
                        <div class="empty-state">
                            <i class="fa fa-clock-o"
                                style="font-size: 24px; margin-bottom: 8px; display: block; opacity: 0.5;"></i>
                            No upcoming classes
                        </div>
                        <?php endif; ?>
                    </div>
                    <button class="scroll-arrow scroll-arrow-right" onclick="scrollTimetable('upcoming', 'right')">
                        <i class="fa fa-chevron-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function scrollTimetable(type, direction) {
    var listId = type === 'today' ? 'today-timetable-list' : 'upcoming-timetable-list';
    var list = document.getElementById(listId);
    if (!list) return;

    var scrollAmount = 220; // Scroll by card width + gap
    var scrollDirection = direction === 'right' ? scrollAmount : -scrollAmount;

    list.scrollBy({
        left: scrollDirection,
        behavior: 'smooth'
    });

    // Update arrow states after scroll
    setTimeout(function() {
        updateArrowStates(listId, type);
    }, 300);
}

function updateArrowStates(listId, type) {
    var list = document.getElementById(listId);
    if (!list) return;

    var wrapper = list.closest('.timetable-list-wrapper');
    if (!wrapper) return;

    var leftArrow = wrapper.querySelector('.scroll-arrow-left');
    var rightArrow = wrapper.querySelector('.scroll-arrow-right');

    if (leftArrow) {
        leftArrow.classList.toggle('disabled', list.scrollLeft <= 0);
    }
    if (rightArrow) {
        var isAtEnd = list.scrollLeft >= (list.scrollWidth - list.clientWidth - 10);
        rightArrow.classList.toggle('disabled', isAtEnd);
    }
}

// Initialize arrow states on page load
document.addEventListener('DOMContentLoaded', function() {
    updateArrowStates('today-timetable-list', 'today');
    updateArrowStates('upcoming-timetable-list', 'upcoming');

    // Update arrow states on scroll
    var todayList = document.getElementById('today-timetable-list');
    var upcomingList = document.getElementById('upcoming-timetable-list');

    if (todayList) {
        todayList.addEventListener('scroll', function() {
            updateArrowStates('today-timetable-list', 'today');
        });
    }

    if (upcomingList) {
        upcomingList.addEventListener('scroll', function() {
            updateArrowStates('upcoming-timetable-list', 'upcoming');
        });
    }
});
</script>