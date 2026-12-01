<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Exams';

$student_data = $student_data ?? null;
$exams = $exams ?? [];
$exam_schedules = $exam_schedules ?? [];
$exam_results = $exam_results ?? [];
?>

<style>
    .exam-card {
        background: white;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 15px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        border-left: 4px solid #4dabf7;
    }

    .exam-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 2px solid #f1f3f5;
    }

    .exam-title {
        font-size: 18px;
        font-weight: 600;
        color: #2d3748;
        margin: 0;
    }

    .exam-group {
        font-size: 12px;
        color: #6c757d;
        margin-top: 3px;
    }

    .exam-status {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        text-transform: capitalize;
    }

    .exam-status.draft {
        background: #f5f5f5;
        color: #757575;
    }

    .exam-status.scheduled {
        background: #e3f2fd;
        color: #1976d2;
    }

    .exam-status.ongoing {
        background: #fff3e0;
        color: #f57c00;
    }

    .exam-status.completed {
        background: #e8f5e9;
        color: #2e7d32;
    }

    .exam-status.evaluations {
        background: #f3e5f5;
        color: #7b1fa2;
    }

    .exam-status.archived {
        background: #eceff1;
        color: #546e7a;
    }

    .exam-tabs {
        display: flex;
        gap: 10px;
        margin-bottom: 15px;
        border-bottom: 2px solid #f1f3f5;
    }

    .exam-tab {
        padding: 8px 15px;
        cursor: pointer;
        border: none;
        background: none;
        font-size: 13px;
        font-weight: 500;
        color: #6c757d;
        border-bottom: 2px solid transparent;
        transition: all 0.3s ease;
    }

    .exam-tab.active {
        color: #4dabf7;
        border-bottom-color: #4dabf7;
    }

    .exam-tab-content {
        display: none;
    }

    .exam-tab-content.active {
        display: block;
    }

    .schedule-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 12px;
    }

    .schedule-card {
        background: #f8f9fa;
        border-radius: 6px;
        padding: 12px;
        border-left: 3px solid #4dabf7;
    }

    .schedule-date {
        font-size: 11px;
        color: #6c757d;
        margin-bottom: 5px;
    }

    .schedule-subject {
        font-size: 14px;
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 5px;
    }

    .schedule-details {
        display: flex;
        flex-direction: column;
        gap: 3px;
        font-size: 11px;
        color: #6c757d;
    }

    .schedule-details i {
        width: 14px;
        margin-right: 4px;
    }

    .results-table {
        width: 100%;
        border-collapse: collapse;
    }

    .results-table th {
        background: #f8f9fa;
        padding: 10px;
        text-align: left;
        font-size: 12px;
        font-weight: 600;
        color: #2d3748;
        border-bottom: 2px solid #e2e8f0;
    }

    .results-table td {
        padding: 10px;
        font-size: 13px;
        border-bottom: 1px solid #f1f3f5;
    }

    .results-table tr:hover {
        background: #f8f9fa;
    }

    .grade-badge {
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 600;
        display: inline-block;
    }

    .grade-pass {
        background: #e8f5e9;
        color: #2e7d32;
    }

    .grade-fail {
        background: #ffebee;
        color: #c62828;
    }

    .summary-chips-container {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-wrap: nowrap;
        gap: 12px;
        margin-bottom: 15px;
    }

    .summary-chip {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 10px 18px;
        background: white;
        border: 1px solid #e0e0e0;
        border-radius: 25px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        flex: 1;
        min-width: 0;
        max-width: 100%;
    }

    .summary-chip:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .summary-chip-icon {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        color: white;
        flex-shrink: 0;
    }

    .summary-chip-content {
        display: flex;
        flex-direction: column;
        flex: 1;
        min-width: 0;
    }

    .summary-chip-label {
        font-size: 10px;
        text-transform: uppercase;
        color: #666;
        font-weight: 600;
        letter-spacing: 0.5px;
        margin-bottom: 3px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .summary-chip-value {
        font-size: 15px;
        font-weight: 700;
        line-height: 1.2;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .summary-chip-blue .summary-chip-icon {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .summary-chip-blue .summary-chip-value {
        color: #667eea;
    }

    .summary-chip-green .summary-chip-icon {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    }

    .summary-chip-green .summary-chip-value {
        color: #11998e;
    }

    .summary-chip-orange .summary-chip-icon {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }

    .summary-chip-orange .summary-chip-value {
        color: #f5576c;
    }

    .summary-chip-value .grade-badge {
        font-size: 12px;
        padding: 4px 10px;
        margin-top: 2px;
        display: inline-block;
    }

    @media (max-width: 768px) {
        .page-content {
            padding: 8px 10px !important;
        }

        .exam-card {
            padding: 12px;
            margin-bottom: 12px;
        }

        .exam-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }

        .exam-title {
            font-size: 16px;
        }

        .exam-tabs {
            flex-wrap: wrap;
            gap: 5px;
        }

        .exam-tab {
            padding: 6px 12px;
            font-size: 12px;
        }

        .schedule-grid {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .schedule-card {
            padding: 10px;
        }

        .results-table {
            font-size: 11px;
        }

        .results-table th,
        .results-table td {
            padding: 8px 5px;
        }

        .summary-chips-container {
            gap: 8px;
        }

        .summary-chip {
            padding: 8px 12px;
            gap: 8px;
        }

        .summary-chip-icon {
            width: 30px;
            height: 30px;
            font-size: 14px;
        }

        .summary-chip-label {
            font-size: 9px;
            margin-bottom: 2px;
        }

        .summary-chip-value {
            font-size: 13px;
        }

        .summary-chip-value .grade-badge {
            font-size: 10px;
            padding: 3px 8px;
        }

        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
    }

    @media (max-width: 480px) {
        .page-content {
            padding: 5px 8px !important;
        }

        .exam-card {
            padding: 10px;
        }

        .exam-title {
            font-size: 14px;
        }

        .exam-tab {
            padding: 5px 10px;
            font-size: 11px;
        }

        .schedule-card {
            padding: 8px;
        }

        .schedule-subject {
            font-size: 13px;
        }

        .results-table {
            font-size: 10px;
        }

        .results-table th,
        .results-table td {
            padding: 6px 4px;
        }

        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .summary-chips-container {
            gap: 6px;
        }

        .summary-chip {
            padding: 6px 10px;
            gap: 6px;
        }

        .summary-chip-icon {
            width: 28px;
            height: 28px;
            font-size: 12px;
        }

        .summary-chip-label {
            font-size: 8px;
            margin-bottom: 2px;
        }

        .summary-chip-value {
            font-size: 12px;
        }

        .summary-chip-value .grade-badge {
            font-size: 9px;
            padding: 2px 6px;
        }

        .grade-badge {
            font-size: 10px;
            padding: 3px 8px;
        }

        .schedule-details {
            font-size: 10px;
        }
    }
</style>

<div class="main-content">
    <div class="main-content-inner">
        <div>
            <div class="row">
                <div class="col-xs-12">
                    <?php if (empty($exams)): ?>
                        <div class="widget-box">
                            <div class="widget-body">
                                <div class="widget-main">
                                    <div class="alert alert-info">
                                        <i class="ace-icon fa fa-info-circle"></i>
                                        No exams have been scheduled for you yet. Please check back later or contact your
                                        administrator.
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <?php foreach ($exams as $exam): ?>
                            <?php
                            $schedules = $exam_schedules[$exam['exam_id']] ?? [];
                            $resultsData = $exam_results[$exam['exam_id']] ?? ['results' => [], 'is_published' => false, 'has_results' => false];
                            $results = $resultsData['results'] ?? [];
                            $isPublished = $resultsData['is_published'] ?? false;
                            $hasResults = $resultsData['has_results'] ?? false;
                            $status = strtolower($exam['status'] ?? 'draft');

                            // Status labels mapping
                            $statusLabels = [
                                'draft' => 'Draft',
                                'scheduled' => 'Scheduled',
                                'ongoing' => 'Ongoing',
                                'completed' => 'Completed',
                                'evaluations' => 'Under Evaluation',
                                'archived' => 'Archived'
                            ];
                            $statusLabel = $statusLabels[$status] ?? ucfirst($status);
                            ?>
                            <div class="exam-card">
                                <div class="exam-header">
                                    <div>
                                        <h3 class="exam-title">
                                            <i class="ace-icon fa fa-file-text"></i>
                                            <?= Html::encode($exam['exam_name']) ?>
                                        </h3>
                                        <?php if (!empty($exam['exam_type']) || !empty($exam['academic_term'])): ?>
                                            <div class="exam-group">
                                                <i class="ace-icon fa fa-tag"></i>
                                                <?php if (!empty($exam['exam_type'])): ?>
                                                    <?= Html::encode($exam['exam_type']) ?>
                                                <?php endif; ?>
                                                <?php if (!empty($exam['academic_term'])): ?>
                                                    <?= !empty($exam['exam_type']) ? ' • ' : '' ?>
                                                    <?= Html::encode($exam['academic_term']) ?>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <span class="exam-status <?= $status ?>">
                                        <?= Html::encode($statusLabel) ?>
                                    </span>
                                </div>

                                <?php if (!empty($exam['description'])): ?>
                                    <div
                                        style="margin-bottom: 15px; padding: 10px; background: #f8f9fa; border-radius: 4px; font-size: 12px; color: #6c757d;">
                                        <?= Html::encode($exam['description']) ?>
                                    </div>
                                <?php endif; ?>

                                <div class="exam-tabs">
                                    <?php if (!empty($schedules)): ?>
                                        <button class="exam-tab active" onclick="showTab('schedule-<?= $exam['exam_id'] ?>', this)">
                                            <i class="ace-icon fa fa-calendar"></i> Schedule
                                        </button>
                                    <?php endif; ?>
                                    <?php if ($hasResults): ?>
                                        <button class="exam-tab <?= empty($schedules) ? 'active' : '' ?>"
                                            onclick="showTab('results-<?= $exam['exam_id'] ?>', this)">
                                            <i class="ace-icon fa fa-bar-chart"></i> Results
                                        </button>
                                    <?php endif; ?>
                                </div>

                                <?php if (!empty($schedules)): ?>
                                    <div id="schedule-<?= $exam['exam_id'] ?>" class="exam-tab-content active">
                                        <div class="schedule-grid">
                                            <?php foreach ($schedules as $schedule): ?>
                                                <div class="schedule-card">
                                                    <div class="schedule-date">
                                                        <i class="ace-icon fa fa-calendar"></i>
                                                        <?= date('l, M d, Y', strtotime($schedule['exam_date'])) ?>
                                                    </div>
                                                    <div class="schedule-subject">
                                                        <?= Html::encode($schedule['subject_name']) ?>
                                                        <?php if (!empty($schedule['subject_code'])): ?>
                                                            <span style="font-size: 11px; color: #6c757d; font-weight: normal;">
                                                                (<?= Html::encode($schedule['subject_code']) ?>)
                                                            </span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="schedule-details">
                                                        <div>
                                                            <i class="ace-icon fa fa-clock-o"></i>
                                                            <?= date('g:i A', strtotime($schedule['start_time'])) ?>
                                                            <?php if (!empty($schedule['end_time'])): ?>
                                                                - <?= date('g:i A', strtotime($schedule['end_time'])) ?>
                                                            <?php endif; ?>
                                                            <?php if (!empty($schedule['duration_minutes'])): ?>
                                                                (<?= round($schedule['duration_minutes'] / 60, 1) ?> hrs)
                                                            <?php elseif (!empty($schedule['duration'])): ?>
                                                                (<?= Html::encode($schedule['duration']) ?>)
                                                            <?php endif; ?>
                                                        </div>
                                                        <?php if (!empty($schedule['room'])): ?>
                                                            <div>
                                                                <i class="ace-icon fa fa-building"></i>
                                                                Room: <?= Html::encode($schedule['room']) ?>
                                                            </div>
                                                        <?php endif; ?>
                                                        <div>
                                                            <i class="ace-icon fa fa-check-circle"></i>
                                                            Max Marks:
                                                            <?= Html::encode($schedule['marks_max'] ?? $schedule['total_marks'] ?? 'N/A') ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <?php if ($hasResults): ?>
                                    <div id="results-<?= $exam['exam_id'] ?>"
                                        class="exam-tab-content <?= empty($schedules) ? 'active' : '' ?>">
                                        <?php if (!$isPublished): ?>
                                            <div class="alert alert-info" style="margin: 15px 0; padding: 20px; text-align: center;">
                                                <i class="ace-icon fa fa-info-circle" style="font-size: 24px; margin-bottom: 10px;"></i>
                                                <h4 style="margin: 10px 0; color: #31708f;">Result will be published soon</h4>
                                                <p style="margin: 5px 0; color: #6c757d;">Please check back later for your exam results.
                                                </p>
                                            </div>
                                        <?php else: ?>
                                            <?php
                                            $totalObtained = 0;
                                            $totalMax = 0;
                                            $passed = true;
                                            foreach ($results as $result) {
                                                $totalObtained += $result['marks'] ?? 0;
                                                $totalMax += $result['marks_max'] ?? 0;
                                                if (($result['marks'] ?? 0) < ($result['marks_min'] ?? 0)) {
                                                    $passed = false;
                                                }
                                            }
                                            $percentage = $totalMax > 0 ? round(($totalObtained / $totalMax) * 100, 2) : 0;
                                            ?>
                                            <div class="summary-chips-container">
                                                <div class="summary-chip summary-chip-blue">
                                                    <div class="summary-chip-icon">
                                                        <i class="ace-icon fa fa-check-circle"></i>
                                                    </div>
                                                    <div class="summary-chip-content">
                                                        <span class="summary-chip-label">Total Obtained</span>
                                                        <span class="summary-chip-value"><?= $totalObtained ?> / <?= $totalMax ?></span>
                                                    </div>
                                                </div>
                                                <div class="summary-chip summary-chip-green">
                                                    <div class="summary-chip-icon">
                                                        <i class="ace-icon fa fa-percent"></i>
                                                    </div>
                                                    <div class="summary-chip-content">
                                                        <span class="summary-chip-label">Percentage</span>
                                                        <span class="summary-chip-value"><?= $percentage ?>%</span>
                                                    </div>
                                                </div>
                                                <div class="summary-chip summary-chip-orange">
                                                    <div class="summary-chip-icon">
                                                        <i class="ace-icon fa fa-trophy"></i>
                                                    </div>
                                                    <div class="summary-chip-content">
                                                        <span class="summary-chip-label">Result</span>
                                                        <span class="summary-chip-value">
                                                            <span class="grade-badge <?= $passed ? 'grade-pass' : 'grade-fail' ?>">
                                                                <?= $passed ? 'Pass' : 'Fail' ?>
                                                            </span>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="table-responsive">
                                                <table class="results-table">
                                                    <thead>
                                                        <tr>
                                                            <th>Subject</th>
                                                            <th>Obtained</th>
                                                            <th>Max</th>
                                                            <th>Min</th>
                                                            <th>Grade</th>
                                                            <th>Status</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($results as $result): ?>
                                                            <?php
                                                            $subjectPassed = ($result['marks'] ?? 0) >= ($result['marks_min'] ?? 0);
                                                            ?>
                                                            <tr>
                                                                <td>
                                                                    <strong><?= Html::encode($result['subject_name']) ?></strong>
                                                                    <?php if (!empty($result['subject_code'])): ?>
                                                                        <br><small
                                                                            style="color: #6c757d;">(<?= Html::encode($result['subject_code']) ?>)</small>
                                                                    <?php endif; ?>
                                                                </td>
                                                                <td><?= $result['marks'] ?? 'N/A' ?></td>
                                                                <td><?= Html::encode($result['marks_max']) ?></td>
                                                                <td><?= Html::encode($result['marks_min']) ?></td>
                                                                <td>
                                                                    <?php if (!empty($result['grade_name'])): ?>
                                                                        <span class="grade-badge grade-pass">
                                                                            <?= Html::encode($result['grade_name']) ?>
                                                                        </span>
                                                                    <?php else: ?>
                                                                        <span style="color: #999;">-</span>
                                                                    <?php endif; ?>
                                                                </td>
                                                                <td>
                                                                    <span
                                                                        class="grade-badge <?= $subjectPassed ? 'grade-pass' : 'grade-fail' ?>">
                                                                        <?= $subjectPassed ? 'Pass' : 'Fail' ?>
                                                                    </span>
                                                                </td>
                                                            </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                            </div>

                                            <?php
                                            // Check for overall remarks
                                            $overallRemarks = null;
                                            foreach ($results as $resultItem) {
                                                if (!empty($resultItem['remarks'])) {
                                                    $overallRemarks = $resultItem['remarks'];
                                                    break;
                                                }
                                            }
                                            ?>
                                            <?php if (!empty($overallRemarks)): ?>
                                                <div
                                                    style="margin-top: 15px; padding: 12px; background: #fff3cd; border-radius: 6px; border-left: 4px solid #ffc107;">
                                                    <strong><i class="ace-icon fa fa-comment"></i> Remarks:</strong>
                                                    <p style="margin: 5px 0 0 0; font-size: 12px; color: #856404;">
                                                        <?= Html::encode($overallRemarks) ?>
                                                    </p>
                                                </div>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function showTab(tabId, button) {
        // Hide all tab contents in the same exam card
        const examCard = button.closest('.exam-card');
        const allTabs = examCard.querySelectorAll('.exam-tab-content');
        const allButtons = examCard.querySelectorAll('.exam-tab');

        // Remove active class from all tabs and buttons
        allTabs.forEach(tab => tab.classList.remove('active'));
        allButtons.forEach(btn => btn.classList.remove('active'));

        // Show selected tab and activate button
        const selectedTab = document.getElementById(tabId);
        if (selectedTab) {
            selectedTab.classList.add('active');
            button.classList.add('active');
        }
    }
</script>