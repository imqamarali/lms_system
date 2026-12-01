<?php

use yii\helpers\Html;
use app\controllers\ExaminationController;

?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
.exam-stat-card {
    background: linear-gradient(135deg, #eff3f8 0%, #e8edf2 100%);
    border-radius: 12px;
    padding: 16px;
    display: flex;
    align-items: center;
    gap: 16px;
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    position: relative;
    overflow: hidden;
    height: 100%;
    min-height: 100px;
}

.row .col-xs-12.col-sm-6.col-md-4.col-lg-2 {
    display: flex;
    flex-direction: column;
}

.exam-stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 14px 32px rgba(15, 23, 42, 0.12);
}

.exam-stat-icon {
    width: 56px;
    height: 56px;
    border-radius: 14px;
    background: rgba(71, 137, 202, 0.12);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    color: #2263b1;
}

.exam-stat-value {
    font-size: 26px;
    font-weight: 700;
    color: #0b2641;
}

.exam-stat-label {
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: #6b7a8c;
    margin-top: 2px;
}

.exam-card {
    border-radius: 12px;
    overflow: hidden;
    border: 1px solid #e5e7eb;
    box-shadow: 0 6px 18px rgba(15, 23, 42, 0.05);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    background: #ffffff;
}

.exam-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 24px rgba(15, 23, 42, 0.12);
}

.exam-card-header {
    padding: 16px 18px;
    border-bottom: 1px solid #edf1f7;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
}

.exam-card-body {
    padding: 18px;
    font-size: 13px;
    color: #4b5563;
}

.exam-card-footer {
    padding: 14px 18px;
    border-top: 1px solid #edf1f7;
    background: #f8fafc;
    font-size: 12px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 11px;
    padding: 6px 12px;
    border-radius: 999px;
    font-weight: 600;
}

.pill-primary {
    background: rgba(37, 99, 235, 0.1);
    color: #2563eb;
}

.pill-success {
    background: rgba(34, 197, 94, 0.1);
    color: #059669;
}

.pill-warning {
    background: rgba(234, 179, 8, 0.12);
    color: #b45309;
}

.timeline {
    position: relative;
    padding-left: 22px;
}

.timeline::before {
    content: '';
    position: absolute;
    top: 4px;
    left: 7px;
    width: 2px;
    height: calc(100% - 8px);
    background: #e2e8f0;
}

.timeline-item {
    position: relative;
    margin-bottom: 16px;
    padding-left: 16px;
}

.timeline-item:last-child {
    margin-bottom: 0;
}

.timeline-dot {
    position: absolute;
    left: -22px;
    top: 6px;
    width: 12px;
    height: 12px;
    border-radius: 999px;
    background: #2563eb;
    border: 3px solid #fff;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
}

.results-table thead th {
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    background: #f1f5f9;
    color: #475569;
}

.results-table tbody td {
    font-size: 12px;
    vertical-align: middle;
}

.exam-quick-actions .widget-main {
    padding: 16px;
}

.exam-quick-actions-group {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.exam-quick-actions-group .btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-weight: 600;
    font-size: 12px;
    border-radius: 999px;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.08);
    transition: transform 0.15s ease, box-shadow 0.15s ease;
}

.exam-quick-actions-group .btn i {
    font-size: 14px;
}

.exam-quick-actions-group .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 18px rgba(15, 23, 42, 0.15);
}

/* Calendar styles */
#examCalendar {
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 10px;
    box-shadow: 0 6px 18px rgba(15, 23, 42, 0.06);
}

.fc .fc-toolbar-title {
    font-size: 16px;
    font-weight: 600;
    color: #0f172a;
}

.fc .fc-daygrid-event {
    border-radius: 6px;
    padding: 2px 4px;
    border: 1px solid rgba(59, 130, 246, 0.25);
}

.empty-state {
    text-align: center;
    padding: 40px 20px;
    color: #94a3b8;
}

.empty-state i {
    font-size: 48px;
    margin-bottom: 12px;
    opacity: 0.5;
}

.empty-state p {
    margin: 0;
    font-size: 14px;
}

.widget-box {
    margin-bottom: 20px;
}

.widget-main {
    min-height: 100px;
}

.timeline-item:last-child {
    padding-bottom: 0;
}

.page-content {
    padding-bottom: 20px;
}

@media (max-width: 768px) {
    .exam-stat-card {
        margin-bottom: 12px;
    }
}

/* Top Performers Single Row Avatar View */
.performers-row {
    display: flex;
    align-items: center;
    justify-content: flex-start;
    gap: 0;
    padding: 20px 0;
    overflow-x: auto;
    overflow-y: visible;
    position: relative;
}

.performers-row::-webkit-scrollbar {
    height: 6px;
}

.performers-row::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 3px;
}

.performers-row::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 3px;
}

.performer-avatar-item {
    position: relative;
    margin-left: -12px;
    transition: all 0.3s ease;
    cursor: pointer;
    z-index: 1;
}

.performer-avatar-item:first-child {
    margin-left: 0;
}

.performer-avatar-item:hover {
    z-index: 9999;
    transform: translateY(-8px) scale(1.1);
}

.performer-avatar {
    width: 56px;
    height: 56px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #ffffff;
    font-weight: 700;
    font-size: 16px;
    border: 3px solid #ffffff;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    position: relative;
    z-index: 2;
}

.performer-avatar img {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
}

.performer-tooltip {
    position: absolute;
    bottom: calc(100% + 12px);
    left: 50%;
    transform: translateX(-50%);
    background: #1e293b;
    color: #ffffff;
    padding: 12px 16px;
    border-radius: 8px;
    min-width: 200px;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
    pointer-events: none;
    z-index: 99999;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.4);
    white-space: normal;
}

.performer-tooltip::after {
    content: '';
    position: absolute;
    left: 50%;
    transform: translateX(-50%);
    border: 6px solid transparent;
}

.performer-tooltip.tooltip-above::after {
    top: 100%;
    border-top-color: #1e293b;
}

.performer-tooltip.tooltip-below::after {
    bottom: 100%;
    border-bottom-color: #1e293b;
}

.tooltip-name {
    font-weight: 700;
    font-size: 14px;
    margin-bottom: 10px;
    color: #ffffff;
    text-align: center;
    border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    padding-bottom: 8px;
}

.tooltip-stats {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.tooltip-stat-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 12px;
}

.tooltip-stat-label {
    color: #cbd5e1;
    display: flex;
    align-items: center;
    gap: 6px;
}

.tooltip-stat-value {
    font-weight: 700;
    color: #ffffff;
}

.tooltip-percentage {
    margin-top: 8px;
    padding-top: 8px;
    border-top: 1px solid rgba(255, 255, 255, 0.2);
    text-align: center;
}

.tooltip-percentage-value {
    font-size: 18px;
    font-weight: 700;
    color: #10b981;
}

/* Overlapping Avatar Styles */
.exam-performers-mini {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    position: relative;
    padding-left: 0;
}

.performer-mini-item {
    position: relative;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    cursor: pointer;
}

.performer-avatar-mini {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #ffffff;
    font-weight: 700;
    font-size: 13px;
    border: 3px solid #ffffff;
    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.2);
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
}

.performer-mini-item:hover .performer-avatar-mini {
    transform: scale(1.2) translateY(-4px);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.35);
    border-width: 4px;
    z-index: 1000;
}

.performer-mini-item:hover {
    z-index: 1000 !important;
}

.performer-tooltip-mini {
    position: fixed;
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
    color: #ffffff;
    padding: 14px 16px;
    border-radius: 8px;
    min-width: 220px;
    max-width: 280px;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    pointer-events: none;
    z-index: 99999;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.4);
    font-size: 12px;
    white-space: normal;
    border: 1px solid rgba(255, 255, 255, 0.1);
    transform-origin: bottom center;
}
</style>

<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/main.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/main.min.js"></script>
<?php
$examFeatureLinks = Yii::$app->Permissions->getPermission(ExaminationController::MODULE_EXAMINATION);
$examFeatureLinks = array_values(array_filter($examFeatureLinks, static function ($feature) {
    if (empty($feature['link'])) {
        return false;
    }
    return (int)($feature['id'] ?? 0) !== ExaminationController::FEATURE_DASHBOARD;
}));
?>
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Home</a>
                </li>
                <li class="active">Examination Dashboard</li>
                <div class="nav-search" id="nav-search">
                    <div class="exam-quick-actions-group">
                        <?php foreach ($examFeatureLinks as $feature): ?>
                        <?php
                            $featureId = (int)($feature['id'] ?? 0);
                            $featureUrl = 'index.php?r=' . ltrim($feature['link'], '/');
                            $iconClass = !empty($feature['icon']) ? $feature['icon'] : 'fa fa-folder-open';

                            $btnClass = 'btn btn-sm btn-white btn-info';
                            if ($featureId === ExaminationController::FEATURE_EXAMS) {
                                $btnClass = 'btn btn-sm btn-white btn-primary';
                            } elseif ($featureId === ExaminationController::FEATURE_SCHEDULING) {
                                $btnClass = 'btn btn-sm btn-white btn-success';
                            } elseif ($featureId === ExaminationController::FEATURE_RESULTS) {
                                $btnClass = 'btn btn-sm btn-white btn-warning';
                            } elseif ($featureId === ExaminationController::FEATURE_CONFIGURATION) {
                                $btnClass = 'btn btn-sm btn-white btn-danger';
                            }
                            ?>
                        <a class="<?= $btnClass ?>" style="font-size: 12px;" href="<?= Html::encode($featureUrl) ?>">
                            <i class="<?= Html::encode($iconClass) ?>"></i>
                            <?= Html::encode($feature['name'] ?? 'Feature') ?>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </ul>
        </div>

        <div class="page-content">
            <div class="row" style="margin-bottom: 20px; display: flex; flex-wrap: wrap;">
                <div class="col-xs-12 col-sm-6 col-md-4 col-lg-2" style="display: flex;">
                    <div class="exam-stat-card">
                        <div class="exam-stat-icon">
                            <i class="fa fa-graduation-cap"></i>
                        </div>
                        <div>
                            <div class="exam-stat-value"><?= Html::encode($stats['exams_total'] ?? 0) ?></div>
                            <div class="exam-stat-label">Total Exams</div>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-6 col-md-4 col-lg-2" style="display: flex;">
                    <div class="exam-stat-card" style="background:#f0f9ff;">
                        <div class="exam-stat-icon" style="background:rgba(14,165,233,0.12); color:#0284c7;">
                            <i class="fa fa-calendar-check-o"></i>
                        </div>
                        <div>
                            <div class="exam-stat-value"><?= Html::encode($stats['exams_scheduled'] ?? 0) ?></div>
                            <div class="exam-stat-label">Scheduled / Ongoing</div>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-6 col-md-4 col-lg-2" style="display: flex;">
                    <div class="exam-stat-card" style="background:#f0fdf4;">
                        <div class="exam-stat-icon" style="background:rgba(34,197,94,0.12); color:#059669;">
                            <i class="fa fa-check-circle"></i>
                        </div>
                        <div>
                            <div class="exam-stat-value"><?= Html::encode($stats['exams_completed'] ?? 0) ?></div>
                            <div class="exam-stat-label">Completed</div>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-6 col-md-4 col-lg-2" style="display: flex;">
                    <div class="exam-stat-card" style="background:#fef3c7;">
                        <div class="exam-stat-icon" style="background:rgba(234,179,8,0.18); color:#b45309;">
                            <i class="fa fa-clipboard-check"></i>
                        </div>
                        <div>
                            <div class="exam-stat-value" id="statEvaluations">
                                <?= Html::encode($stats['exams_evaluations'] ?? 0) ?></div>
                            <div class="exam-stat-label">Evaluations</div>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-6 col-md-4 col-lg-2" style="display: flex;">
                    <div class="exam-stat-card" style="background:#fff7ed;">
                        <div class="exam-stat-icon" style="background:rgba(249,115,22,0.18); color:#ea580c;">
                            <i class="fa fa-line-chart"></i>
                        </div>
                        <div>
                            <div class="exam-stat-value"><?= Html::encode($stats['results_published'] ?? 0) ?></div>
                            <div class="exam-stat-label">Published</div>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-6 col-md-4 col-lg-2" style="display: flex;">
                    <div class="exam-stat-card" style="background:#fef2f2;">
                        <div class="exam-stat-icon" style="background:rgba(239,68,68,0.12); color:#dc2626;">
                            <i class="fa fa-calendar-day"></i>
                        </div>
                        <div>
                            <div class="exam-stat-value"><?= Html::encode($stats['papers_today'] ?? 0) ?></div>
                            <div class="exam-stat-label">Papers Today</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row" style="margin-top: 20px;">
                <div class="col-md-12">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat">
                            <h4 class="widget-title lighter">
                                <i class="ace-icon fa fa-clock-o"></i>
                                Upcoming Exams & Papers
                            </h4>
                            <div class="widget-toolbar">
                                <a href="index.php?r=examination/exams" class="btn btn-xs btn-primary">
                                    View All Exams
                                </a>
                            </div>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main" style="padding:16px;">
                                <?php
                                // Sort by desired status priority and limit to 2
                                $statusPriority = [
                                    'evaluations' => 1,
                                    'completed' => 2,
                                    'ongoing' => 3,
                                    'scheduled' => 4,
                                    'draft' => 5,
                                ];
                                $displayExams = $upcomingExams ?? [];
                                usort($displayExams, static function ($a, $b) use ($statusPriority) {
                                    $aS = strtolower($a['status'] ?? 'draft');
                                    $bS = strtolower($b['status'] ?? 'draft');
                                    $aP = $statusPriority[$aS] ?? 99;
                                    $bP = $statusPriority[$bS] ?? 99;
                                    if ($aP === $bP) {
                                        // secondary sort by next_paper_date ascending if available
                                        $aD = strtotime($a['next_paper_date'] ?? '') ?: PHP_INT_MAX;
                                        $bD = strtotime($b['next_paper_date'] ?? '') ?: PHP_INT_MAX;
                                        return $aD <=> $bD;
                                    }
                                    return $aP <=> $bP;
                                });
                                $displayExams = array_slice($displayExams, 0, 2);
                                ?>
                                <?php if (empty($displayExams)): ?>
                                <div class="empty-state">
                                    <i class="fa fa-calendar-times-o"></i>
                                    <p>No upcoming exams scheduled</p>
                                    <a href="index.php?r=examination/exams" class="btn btn-xs btn-primary"
                                        style="margin-top:12px;">
                                        <i class="fa fa-plus"></i> Create Exam
                                    </a>
                                </div>
                                <?php else: ?>
                                <div class="timeline" style="padding:8px 0;">
                                    <?php foreach ($displayExams as $index => $exam): ?>
                                    <?php
                                            $examId = (int)($exam['id'] ?? 0);
                                            $performers = $examPerformers[$examId] ?? [];
                                            ?>
                                    <div class="timeline-item"
                                        style="<?= $index === count($displayExams) - 1 ? 'margin-bottom:0;' : '' ?>">
                                        <span class="timeline-dot"></span>
                                        <div
                                            style="display:flex; justify-content:space-between; align-items:center; gap:16px; padding-bottom:4px;">
                                            <div style="flex:0 0 auto; min-width:0;">
                                                <div
                                                    style="font-weight:600; font-size:14px; color:#0f172a; margin-bottom:6px;">
                                                    <?= Html::encode($exam['name']) ?>
                                                </div>
                                                <div
                                                    style="font-size:12px; color:#64748B; display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
                                                    <?php if (!empty($exam['next_paper_date'])): ?>
                                                    <span>
                                                        <i class="fa fa-calendar"></i>
                                                        <?= Html::encode(date('d M Y', strtotime($exam['next_paper_date']))) ?>
                                                    </span>
                                                    <?php else: ?>
                                                    <span class="pill pill-warning">
                                                        <i class="fa fa-hourglass-half"></i> Draft
                                                    </span>
                                                    <?php endif; ?>
                                                    <?php if (!empty($exam['status'])): ?>
                                                    <span class="pill pill-primary">
                                                        <i class="fa fa-flag"></i>
                                                        <?= Html::encode(strtoupper($exam['status'])) ?>
                                                    </span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>

                                            <?php if (!empty($performers)): ?>
                                            <div
                                                style="flex:1; display:flex; justify-content:center; align-items:center; padding:0 16px;">
                                                <div
                                                    style="display:flex; align-items:center; gap:12px; flex-wrap:wrap; justify-content:center;">
                                                    <div
                                                        style="font-size:11px; font-weight:600; color:#475569; text-transform:uppercase; letter-spacing:0.05em; margin-right:4px;">
                                                        <i class="fa fa-trophy" style="color:#f59e0b;"></i> Top
                                                        Performers:
                                                    </div>
                                                    <div class="exam-performers-mini"
                                                        style="display:flex; align-items:center; flex-wrap:wrap; position:relative; padding-left:0;">
                                                        <?php
                                                                    $avatarColors = [
                                                                        ['#667eea', '#764ba2'],
                                                                        ['#f093fb', '#f5576c'],
                                                                        ['#4facfe', '#00f2fe'],
                                                                        ['#43e97b', '#38f9d7'],
                                                                        ['#fa709a', '#fee140']
                                                                    ];
                                                                    foreach ($performers as $pIndex => $performer):
                                                                        if (!is_array($performer) || empty($performer['student_name'])) continue;
                                                                        $studentName = trim($performer['student_name']);
                                                                        $nameParts = explode(' ', $studentName);
                                                                        $initials = '';
                                                                        if (count($nameParts) >= 2) {
                                                                            $initials = strtoupper(substr($nameParts[0], 0, 1) . substr($nameParts[count($nameParts) - 1], 0, 1));
                                                                        } else {
                                                                            $initials = strtoupper(substr($studentName, 0, 2));
                                                                        }
                                                                        $colorIndex = $pIndex % count($avatarColors);
                                                                        $gradient = $avatarColors[$colorIndex];
                                                                        $obtainedMarks = (float)($performer['obtained_marks'] ?? 0);
                                                                        $maxMarks = (float)($performer['max_marks'] ?? 0);
                                                                        $percentage = (float)($performer['percentage'] ?? 0);
                                                                        $subjectName = $performer['subject_name'] ?? '';
                                                                    ?>
                                                        <?php
                                                                        // Prepare tooltip HTML content
                                                                        $tooltipHtml = '<div style="font-weight:700; font-size:13px; margin-bottom:10px; color:#ffffff; text-align:center; border-bottom:1px solid rgba(255,255,255,0.2); padding-bottom:8px;">';
                                                                        $tooltipHtml .= '<i class="fa fa-user" style="margin-right:6px; color:#60a5fa;"></i>';
                                                                        $tooltipHtml .= Html::encode($studentName);
                                                                        $tooltipHtml .= '</div>';
                                                                        $tooltipHtml .= '<div style="display:flex; flex-direction:column; gap:6px;">';
                                                                        if ($subjectName) {
                                                                            $tooltipHtml .= '<div style="display:flex; justify-content:space-between; align-items:center; padding:6px 8px; background:rgba(255,255,255,0.05); border-radius:4px;">';
                                                                            $tooltipHtml .= '<span style="color:#cbd5e1; display:flex; align-items:center; gap:6px;"><i class="fa fa-book" style="color:#8b5cf6;"></i> Paper</span>';
                                                                            $tooltipHtml .= '<span style="font-weight:600; color:#ffffff; font-size:11px;">' . Html::encode($subjectName) . '</span>';
                                                                            $tooltipHtml .= '</div>';
                                                                        }
                                                                        $tooltipHtml .= '<div style="display:flex; justify-content:space-between; align-items:center; padding:6px 8px; background:rgba(255,255,255,0.05); border-radius:4px;">';
                                                                        $tooltipHtml .= '<span style="color:#cbd5e1; display:flex; align-items:center; gap:6px;"><i class="fa fa-check-circle" style="color:#10b981;"></i> Marks</span>';
                                                                        $tooltipHtml .= '<span style="font-weight:600; color:#ffffff;">';
                                                                        $tooltipHtml .= '<span style="color:#10b981; font-size:13px;">' . Html::encode(round($obtainedMarks, 0)) . '</span>';
                                                                        $tooltipHtml .= '<span style="color:#64748b;"> / </span>';
                                                                        $tooltipHtml .= '<span style="color:#94a3b8;">' . Html::encode(round($maxMarks, 0)) . '</span>';
                                                                        $tooltipHtml .= '</span></div>';
                                                                        $tooltipHtml .= '<div style="display:flex; justify-content:space-between; align-items:center; margin-top:4px; padding:8px; background:linear-gradient(135deg, rgba(16,185,129,0.15) 0%, rgba(5,150,105,0.1) 100%); border-radius:6px; border:1px solid rgba(16,185,129,0.2);">';
                                                                        $tooltipHtml .= '<span style="color:#cbd5e1; font-weight:600;">Percentage</span>';
                                                                        $tooltipHtml .= '<span style="font-weight:700; font-size:16px; color:#10b981;">' . Html::encode(round($percentage, 1)) . '%</span>';
                                                                        $tooltipHtml .= '</div></div>';
                                                                        ?>
                                                        <div class="performer-mini-item"
                                                            style="margin-left:<?= $pIndex > 0 ? '-12px' : '0' ?>; z-index:<?= count($performers) - $pIndex ?>;"
                                                            data-index="<?= $pIndex ?>">
                                                            <div class="performer-avatar-mini" data-rel="tooltip"
                                                                data-original-title="<?= Html::encode($studentName) ?>"
                                                                data-html="true" data-placement="top"
                                                                data-tooltip-content="<?= str_replace('"', '&quot;', $tooltipHtml) ?>"
                                                                style="background:linear-gradient(135deg, <?= $gradient[0] ?> 0%, <?= $gradient[1] ?> 100%);">
                                                                <?= Html::encode($initials) ?>
                                                            </div>
                                                        </div>
                                                        <?php endforeach; ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php endif; ?>

                                            <div style="text-align:right; flex-shrink:0; min-width:120px;">
                                                <div style="font-size:12px; color:#475569; margin-bottom:4px;">
                                                    <strong
                                                        style="font-size:14px;"><?= Html::encode($exam['paper_count'] ?? 0) ?></strong>
                                                    <span style="font-size:11px;"> Papers</span>
                                                </div>
                                                <?php if (!empty($exam['last_exam_date'])): ?>
                                                <div style="font-size:11px; color:#94a3b8; margin-bottom:6px;">
                                                    <i class="fa fa-calendar-times-o"></i> End
                                                    <?= Html::encode(date('d M', strtotime($exam['last_exam_date']))) ?>
                                                </div>
                                                <?php endif; ?>
                                                <a href="index.php?r=examination/exams" class="btn btn-xs btn-info">
                                                    <i class="fa fa-cog"></i> Manage
                                                </a>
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

            <div class="row" style="margin-top: 20px;">
                <div class="col-xs-12">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat">
                            <h4 class="widget-title lighter">
                                <i class="ace-icon fa fa-bar-chart-o"></i>
                                Recent Results
                            </h4>
                            <div class="widget-toolbar">
                                <a href="index.php?r=examination/results" class="btn btn-xs btn-primary">
                                    Manage Results
                                </a>
                            </div>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main no-padding">
                                <?php if (empty($recentResults)): ?>
                                <div class="empty-state" style="padding:50px 20px;">
                                    <i class="fa fa-clipboard"></i>
                                    <p>No recent results to show</p>
                                    <p style="font-size:12px; margin-top:8px; opacity:0.7;">Results will appear here
                                        once they are entered</p>
                                    <a href="index.php?r=examination/results" class="btn btn-xs btn-primary"
                                        style="margin-top:12px;">
                                        <i class="fa fa-plus"></i> Add Results
                                    </a>
                                </div>
                                <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered results-table">
                                        <thead>
                                            <tr>
                                                <th style="width:180px;">Exam</th>
                                                <th style="width:150px;">Student</th>
                                                <th style="width:120px;">Class / Section</th>
                                                <th style="width:100px;">Subject</th>
                                                <th style="width:80px;">Marks</th>
                                                <th style="width:70px;">Grade</th>
                                                <th style="width:80px;">Result</th>
                                                <th style="width:100px;">Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($recentResults as $result): ?>
                                            <?php
                                                    $remarks = strtoupper(trim($result['remarks'] ?? ''));
                                                    $isPass = $remarks === 'PASS';
                                                    $isFail = $remarks === 'FAIL';
                                                    $isAbsent = $result['is_absent'] ?? false;
                                                    ?>
                                            <tr>
                                                <td>
                                                    <strong
                                                        style="font-size:13px;"><?= Html::encode($result['exam_name']) ?></strong><br>
                                                    <span style="font-size:11px; color:#94a3b8;">
                                                        <i class="fa fa-calendar"></i>
                                                        <?= !empty($result['exam_date']) ? Html::encode(date('d M Y', strtotime($result['exam_date']))) : '-' ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <div style="font-weight:600; font-size:13px;">
                                                        <?= Html::encode($result['student_name']) ?>
                                                    </div>
                                                    <span style="font-size:11px; color:#94a3b8;">
                                                        <i class="fa fa-id-card"></i>
                                                        <?= Html::encode($result['student_id_code'] ?? '-') ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <span style="font-size:12px;">
                                                        <?= Html::encode($result['class_name'] ?? '-') ?>
                                                        <?php if (!empty($result['section_name'])): ?>
                                                        <span style="color:#94a3b8;">•
                                                            <?= Html::encode($result['section_name']) ?></span>
                                                        <?php endif; ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <span
                                                        style="font-size:12px;"><?= Html::encode($result['subject_name'] ?? '-') ?></span>
                                                </td>
                                                <td>
                                                    <?php if ($isAbsent): ?>
                                                    <span class="pill pill-warning" style="font-size:11px;">
                                                        <i class="fa fa-times"></i> Absent
                                                    </span>
                                                    <?php elseif (!empty($result['obtained_marks'])): ?>
                                                    <strong style="font-size:13px; color:#0b2641;">
                                                        <?= Html::encode($result['obtained_marks']) ?>
                                                        <?php if (!empty($result['total_marks'])): ?>
                                                        <span style="color:#94a3b8; font-weight:normal;">/
                                                            <?= Html::encode($result['total_marks']) ?></span>
                                                        <?php endif; ?>
                                                    </strong>
                                                    <?php else: ?>
                                                    <span style="color:#94a3b8;">-</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if (!empty($result['grade'])): ?>
                                                    <span class="pill pill-primary"
                                                        style="font-size:11px; font-weight:700;">
                                                        <?= Html::encode($result['grade']) ?>
                                                    </span>
                                                    <?php else: ?>
                                                    <span style="color:#94a3b8;">-</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if ($isAbsent): ?>
                                                    <span class="pill pill-warning" style="font-size:11px;">
                                                        <i class="fa fa-times"></i> ABSENT
                                                    </span>
                                                    <?php elseif ($isPass): ?>
                                                    <span class="pill pill-success"
                                                        style="font-size:11px; background:rgba(34,197,94,0.1); color:#059669; border:1px solid rgba(34,197,94,0.3);">
                                                        <i class="fa fa-check-circle"></i> PASS
                                                    </span>
                                                    <?php elseif ($isFail): ?>
                                                    <span class="pill"
                                                        style="font-size:11px; background:rgba(239,68,68,0.1); color:#dc2626; border:1px solid rgba(239,68,68,0.3);">
                                                        <i class="fa fa-times-circle"></i> FAIL
                                                    </span>
                                                    <?php else: ?>
                                                    <span style="color:#94a3b8; font-size:11px;">-</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <div style="font-size:12px;">
                                                        <?= Html::encode(date('d M Y', strtotime($result['added_at']))) ?>
                                                    </div>
                                                    <div style="font-size:11px; color:#94a3b8;">
                                                        <?= Html::encode(date('H:i', strtotime($result['added_at']))) ?>
                                                    </div>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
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

<form id="examEvaluateRedirect" method="post" action="index.php?r=examination/results" style="display:none;">
    <input type="hidden" name="<?= Html::encode(Yii::$app->request->csrfParam) ?>"
        value="<?= Html::encode(Yii::$app->request->getCsrfToken()) ?>">
    <input type="hidden" name="exam_id" id="eval_exam_id" value="">
    <input type="hidden" name="subject_id" id="eval_subject_id" value="">
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const calendarEl = document.getElementById('examCalendar');
    if (!calendarEl) return;

    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        height: 'auto',
        contentHeight: 400,
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        events: async function(fetchInfo, successCallback, failureCallback) {
            try {
                const params = new URLSearchParams();
                if (fetchInfo.startStr) params.append('from', fetchInfo.startStr.substring(0, 10));
                if (fetchInfo.endStr) params.append('to', fetchInfo.endStr.substring(0, 10));
                const url = 'index.php?r=examination/get-exam-calendar' + (params.toString() ? '&' +
                    params.toString() : '');
                const res = await fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                const data = await res.json();
                if (!data.success) {
                    failureCallback(new Error(data.message || 'Failed to load events'));
                    return;
                }
                const events = (data.data || []).map(evt => ({
                    id: String(evt.id),
                    title: evt.title || evt.name || 'Exam',
                    start: evt.start || evt.exam_date || evt.start_date,
                    end: evt.end || evt.end_date || null,
                    extendedProps: {
                        exam_id: evt.exam_id || evt.id,
                        status: evt.status || 'scheduled'
                    }
                }));
                successCallback(events);
            } catch (e) {
                failureCallback(e);
            }
        },
        eventClick: async function(info) {
            info.jsEvent.preventDefault();
            const examId = info.event.extendedProps.exam_id || info.event.id;
            if (!examId) return;
            try {
                const res = await fetch('index.php?r=examination/get-exam&id=' + encodeURIComponent(
                    examId), {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                const payload = await res.json();
                if (!payload.success || !payload.data) {
                    Swal.fire('Error', payload.message || 'Unable to load exam details', 'error');
                    return;
                }
                const exam = payload.data;
                const status = (exam.status || '').toString().toLowerCase();
                if (status === 'evaluations') {
                    // Go straight to Students Evaluation screen
                    const form = document.getElementById('examEvaluateRedirect');
                    const examInput = document.getElementById('eval_exam_id');
                    const subjInput = document.getElementById('eval_subject_id');
                    if (form && examInput && subjInput) {
                        examInput.value = String(exam.id || info.event.extendedProps.exam_id || '');
                        subjInput.value = '';
                        form.submit();
                        return;
                    }
                }
                const papers = Array.isArray(exam.papers) ? exam.papers : [];
                if (!papers.length) {
                    Swal.fire({
                        icon: 'info',
                        title: exam.name || 'Exam',
                        html: '<p>No papers scheduled yet. Please schedule papers first.</p>'
                    });
                    return;
                }

                const listHtml = `
                        <div class="paper-modal__body">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered" style="margin:0;">
                                    <thead>
                                        <tr>
                                            <th>Subject</th>
                                            <th>Class / Section</th>
                                            <th>Date</th>
                                            <th>Time</th>
                                            <th style="width:120px;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        ${papers.map(p => {
                                            const date = (p.exam_date || '').toString();
                                            const time = [p.start_time || '--:--', p.end_time || '--:--'].join(' - ');
                                            const classLabel = [p.class_name || '-', p.section_name || ''].filter(Boolean).join(' • ');
                                            return `
                                                <tr>
                                                    <td>${(p.subject_name || 'Subject')}</td>
                                                    <td>${classLabel}</td>
                                                    <td>${date}</td>
                                                    <td>${time}</td>
                                                    <td>
                                                        <button class="btn btn-xs btn-primary" data-eval data-exam="${exam.id}" data-subject="${p.subject_id || ''}">
                                                            <i class="fa fa-check-square-o"></i> Evaluate
                                                        </button>
                                                    </td>
                                                </tr>
                                            `;
                                        }).join('')}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    `;

                const wrapper = document.createElement('div');
                wrapper.className = 'paper-modal';
                wrapper.innerHTML = `
                        <div class="paper-modal__header">
                            <div class="paper-modal__title">
                                <h3>${(exam.name || 'Exam')}</h3>
                                <span>${(exam.exam_type || 'Exam')} • ${(exam.status || '').toString().toUpperCase()}</span>
                            </div>
                        </div>
                        ${listHtml}
                    `;

                await Swal.fire({
                    html: wrapper,
                    customClass: 'exam-papers-modal',
                    showConfirmButton: false,
                    showCloseButton: true,
                    width: 800
                });

                // Delegate click for evaluate buttons
                const modalEl = document.querySelector('.swal2-popup');
                if (modalEl) {
                    modalEl.addEventListener('click', function(e) {
                        const btn = e.target.closest('button[data-eval]');
                        if (!btn) return;
                        const examIdVal = btn.getAttribute('data-exam');
                        const subjectIdVal = btn.getAttribute('data-subject');
                        const form = document.getElementById('examEvaluateRedirect');
                        const examInput = document.getElementById('eval_exam_id');
                        const subjInput = document.getElementById('eval_subject_id');
                        if (form && examInput && subjInput) {
                            examInput.value = examIdVal || '';
                            subjInput.value = subjectIdVal || '';
                            form.submit();
                        }
                    }, {
                        once: true
                    });
                }
            } catch (e) {
                Swal.fire('Error', 'Failed to load exam data', 'error');
            }
        }
    });
    calendar.render();

    // Top Performers Tooltip Positioning
    const performerItems = document.querySelectorAll('.performer-avatar-item');
    performerItems.forEach(function(item) {
        const avatar = item.querySelector('.performer-avatar');
        const tooltip = item.querySelector('.performer-tooltip');

        if (!avatar || !tooltip) return;

        item.addEventListener('mouseenter', function() {
            const rect = avatar.getBoundingClientRect();

            // Temporarily make tooltip visible to get its dimensions
            tooltip.style.position = 'fixed';
            tooltip.style.visibility = 'hidden';
            tooltip.style.opacity = '0';
            tooltip.style.display = 'block';
            tooltip.style.left = '-9999px';
            tooltip.style.top = '-9999px';
            tooltip.style.zIndex = '99999';

            // Force reflow to get dimensions
            void tooltip.offsetHeight;

            const tooltipRect = tooltip.getBoundingClientRect();
            const tooltipWidth = tooltipRect.width;
            const tooltipHeight = tooltipRect.height;

            // Calculate position above avatar
            let left = rect.left + (rect.width / 2);
            let top = rect.top - tooltipHeight - 12;
            let transform = 'translateX(-50%)';

            // Adjust if tooltip goes off left edge
            if (left - tooltipWidth / 2 < 10) {
                left = 10 + tooltipWidth / 2;
                transform = 'translateX(-50%)';
            }

            // Adjust if tooltip goes off right edge
            if (left + tooltipWidth / 2 > window.innerWidth - 10) {
                left = window.innerWidth - 10 - tooltipWidth / 2;
                transform = 'translateX(-50%)';
            }

            // Adjust if tooltip goes above viewport
            let showArrowTop = true;
            if (top < 10) {
                top = rect.bottom + 12;
                showArrowTop = false;
            }

            // Update arrow position
            if (showArrowTop) {
                tooltip.classList.remove('tooltip-below');
                tooltip.classList.add('tooltip-above');
            } else {
                tooltip.classList.remove('tooltip-above');
                tooltip.classList.add('tooltip-below');
            }

            // Apply final position
            tooltip.style.left = left + 'px';
            tooltip.style.top = top + 'px';
            tooltip.style.transform = transform;
            tooltip.style.visibility = 'visible';
            tooltip.style.opacity = '1';
        });

        item.addEventListener('mouseleave', function() {
            tooltip.style.opacity = '0';
            tooltip.style.visibility = 'hidden';
        });
    });

    // Mini Performers Tooltip with data-rel="tooltip" support
    const miniPerformerItems = document.querySelectorAll('.performer-mini-item');

    // Create global tooltip element
    let tooltipElement = document.getElementById('performer-tooltip-global');
    if (!tooltipElement) {
        tooltipElement = document.createElement('div');
        tooltipElement.id = 'performer-tooltip-global';
        tooltipElement.className = 'performer-tooltip-mini';
        tooltipElement.style.display = 'none';
        document.body.appendChild(tooltipElement);
    }

    miniPerformerItems.forEach(function(item) {
        const avatar = item.querySelector('.performer-avatar-mini[data-rel="tooltip"]');
        if (!avatar) return;

        // Store original z-index
        const originalZIndex = item.style.zIndex || getComputedStyle(item).zIndex || '1';
        const tooltipContent = avatar.getAttribute('data-tooltip-content') || '';
        const tooltipTitle = avatar.getAttribute('data-original-title') || '';

        item.addEventListener('mouseenter', function(e) {
            // Get all items in the same container
            const container = item.closest('.exam-performers-mini');
            if (container) {
                const allItems = container.querySelectorAll('.performer-mini-item');
                allItems.forEach(i => {
                    if (i !== item) {
                        // Reset other items
                        const otherAvatar = i.querySelector('.performer-avatar-mini');
                        if (otherAvatar) {
                            otherAvatar.style.transform = 'scale(1)';
                            otherAvatar.style.boxShadow = '0 3px 10px rgba(0,0,0,0.2)';
                            otherAvatar.style.borderWidth = '3px';
                        }
                    }
                });
            }

            // Bring hovered item to front
            item.style.zIndex = '1000';

            // Enhanced hover effect on avatar
            avatar.style.transform = 'scale(1.2) translateY(-4px)';
            avatar.style.boxShadow = '0 8px 24px rgba(0,0,0,0.35)';
            avatar.style.borderWidth = '4px';

            // Set tooltip content from data attribute
            if (tooltipContent) {
                // Set HTML content directly (quotes are already escaped)
                tooltipElement.innerHTML = tooltipContent +
                    '<div style="position:absolute; bottom:100%; left:50%; transform:translateX(-50%); border:6px solid transparent; border-bottom-color:#1e293b; filter:drop-shadow(0 -2px 4px rgba(0,0,0,0.1));"></div>';
            } else if (tooltipTitle) {
                tooltipElement.innerHTML = '<div style="padding:8px; text-align:center;">' +
                    tooltipTitle + '</div>';
            }

            const rect = avatar.getBoundingClientRect();

            // Temporarily make tooltip visible to get its dimensions
            tooltipElement.style.position = 'fixed';
            tooltipElement.style.visibility = 'hidden';
            tooltipElement.style.opacity = '0';
            tooltipElement.style.display = 'block';
            tooltipElement.style.left = '-9999px';
            tooltipElement.style.top = '-9999px';
            tooltipElement.style.zIndex = '99999';

            // Force reflow to get dimensions
            void tooltipElement.offsetHeight;

            const tooltipRect = tooltipElement.getBoundingClientRect();
            const tooltipWidth = tooltipRect.width;
            const tooltipHeight = tooltipRect.height;

            // Calculate position above avatar
            let left = rect.left + (rect.width / 2);
            let top = rect.top - tooltipHeight - 16;
            let transform = 'translateX(-50%) translateY(0)';

            // Adjust if tooltip goes off left edge
            if (left - tooltipWidth / 2 < 10) {
                left = 10 + tooltipWidth / 2;
                transform = 'translateX(-50%) translateY(0)';
            }

            // Adjust if tooltip goes off right edge
            if (left + tooltipWidth / 2 > window.innerWidth - 10) {
                left = window.innerWidth - 10 - tooltipWidth / 2;
                transform = 'translateX(-50%) translateY(0)';
            }

            // Adjust if tooltip goes above viewport
            const arrow = tooltipElement.querySelector('div[style*="border-bottom-color"]');
            if (top < 10) {
                top = rect.bottom + 16;
                // Change arrow position if tooltip is below
                if (arrow) {
                    arrow.style.bottom = 'auto';
                    arrow.style.top = '100%';
                    arrow.style.borderBottomColor = 'transparent';
                    arrow.style.borderTopColor = '#1e293b';
                }
            } else {
                // Reset arrow to top if tooltip is above
                if (arrow) {
                    arrow.style.bottom = '100%';
                    arrow.style.top = 'auto';
                    arrow.style.borderBottomColor = '#1e293b';
                    arrow.style.borderTopColor = 'transparent';
                }
            }

            // Apply final position with smooth animation
            requestAnimationFrame(() => {
                tooltipElement.style.left = left + 'px';
                tooltipElement.style.top = top + 'px';
                tooltipElement.style.transform = transform;
                tooltipElement.style.visibility = 'visible';
                tooltipElement.style.opacity = '1';
                tooltipElement.style.display = 'block';
            });
        });

        item.addEventListener('mouseleave', function() {
            // Reset avatar
            avatar.style.transform = 'scale(1)';
            avatar.style.boxShadow = '0 3px 10px rgba(0,0,0,0.2)';
            avatar.style.borderWidth = '3px';

            // Reset z-index
            item.style.zIndex = originalZIndex;

            // Hide tooltip with animation
            tooltipElement.style.opacity = '0';
            tooltipElement.style.visibility = 'hidden';
            tooltipElement.style.transform = tooltipElement.style.transform.replace(
                'translateY(0)', 'translateY(-8px)');

            setTimeout(() => {
                tooltipElement.style.display = 'none';
            }, 300);
        });
    });
});
</script>