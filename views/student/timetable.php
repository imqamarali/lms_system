<?php

use yii\helpers\Html;

$this->title = 'Class Timetable';

$student_data = $student_data ?? null;
$weekly_timetable = $weekly_timetable ?? [];

// Organize timetable by day and period
$timetable_by_day = [];
$day_names = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

// Initialize structure
for ($day = 1; $day <= 7; $day++) {
    $timetable_by_day[$day] = [];
}

// Populate timetable data
foreach ($weekly_timetable as $item) {
    $day = $item['day_of_week'] ?? 1;
    $period_order = $item['period_order'] ?? 0;
    $timetable_by_day[$day][$period_order] = $item;
}

// Get all unique periods (sorted by order)
$all_periods = [];
foreach ($weekly_timetable as $item) {
    $period_order = $item['period_order'] ?? 0;
    if (!isset($all_periods[$period_order])) {
        $all_periods[$period_order] = [
            'period_name' => $item['period_name'] ?? '',
            'start_time' => $item['start_time'] ?? '',
            'end_time' => $item['end_time'] ?? '',
            'period_order' => $period_order
        ];
    }
}
ksort($all_periods);
?>

<div class="main-content">
    <div class="main-content-inner">
        <div>
            <div class="row">
                <div class="col-xs-12">
                    <!-- Timetable Header -->
                    <div class="widget-body">
                        <div class="widget-main">
                            <?php if (empty($weekly_timetable)): ?>
                                <div class="alert alert-info">
                                    <i class="ace-icon fa fa-info-circle"></i>
                                    No timetable has been assigned for your class yet. Please contact your
                                    administrator.
                                </div>
                            <?php else: ?>
                                <!-- Weekly Timetable Table -->
                                <div class="table-responsive" style="overflow-x: auto;">
                                    <table class="table table-bordered table-striped no_search" style="min-width: 800px;">
                                        <thead>
                                            <tr
                                                style="background: linear-gradient(135deg, #4dabf7 0%, #2196F3 100%); color: white;">
                                                <th style="width: 120px; text-align: center; padding: 12px;">
                                                    <i class="ace-icon fa fa-clock-o"></i> Time
                                                </th>
                                                <?php foreach ($day_names as $index => $day_name): ?>
                                                    <?php $day_num = $index + 1; ?>
                                                    <th style="text-align: center; padding: 12px; min-width: 150px;">
                                                        <?= $day_name ?>
                                                    </th>
                                                <?php endforeach; ?>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($all_periods as $period_order => $period): ?>
                                                <tr>
                                                    <!-- Time Column -->
                                                    <td
                                                        style="text-align: center; padding: 15px; font-weight: 600; background: #f8f9fa; vertical-align: middle;">
                                                        <div style="font-size: 12px; color: #666;">
                                                            <?= htmlspecialchars($period['period_name']) ?>
                                                        </div>
                                                        <div style="font-size: 11px; color: #999; margin-top: 3px;">
                                                            <?= date('g:i A', strtotime($period['start_time'])) ?> -
                                                            <?= date('g:i A', strtotime($period['end_time'])) ?>
                                                        </div>
                                                    </td>

                                                    <!-- Day Columns -->
                                                    <?php foreach ($day_names as $index => $day_name): ?>
                                                        <?php $day_num = $index + 1; ?>
                                                        <?php $class_item = $timetable_by_day[$day_num][$period_order] ?? null; ?>
                                                        <td
                                                            style="padding: 12px; vertical-align: middle; <?= $class_item ? 'background: #e8f5e9;' : 'background: #fafafa;' ?>">
                                                            <?php if ($class_item): ?>
                                                                <div style="text-align: center;">
                                                                    <div
                                                                        style="font-weight: 600; color: #2e7d32; margin-bottom: 5px; font-size: 14px;">
                                                                        <i class="ace-icon fa fa-book"></i>
                                                                        <?= htmlspecialchars($class_item['subject_name'] ?? 'N/A') ?>
                                                                    </div>
                                                                    <?php if (!empty($class_item['subject_code'])): ?>
                                                                        <div style="font-size: 11px; color: #666; margin-bottom: 5px;">
                                                                            (<?= htmlspecialchars($class_item['subject_code']) ?>)
                                                                        </div>
                                                                    <?php endif; ?>
                                                                    <?php if (!empty($class_item['teacher_name'])): ?>
                                                                        <div style="font-size: 11px; color: #1976d2; margin-bottom: 3px;">
                                                                            <i class="ace-icon fa fa-user"></i>
                                                                            <?= htmlspecialchars($class_item['teacher_name']) ?>
                                                                        </div>
                                                                    <?php endif; ?>
                                                                    <?php if (!empty($class_item['room_number'])): ?>
                                                                        <div style="font-size: 11px; color: #f57c00;">
                                                                            <i class="ace-icon fa fa-building"></i>
                                                                            Room: <?= htmlspecialchars($class_item['room_number']) ?>
                                                                        </div>
                                                                    <?php endif; ?>
                                                                </div>
                                                            <?php else: ?>
                                                                <div style="text-align: center; color: #999; font-size: 12px;">
                                                                    <i class="ace-icon fa fa-minus"></i>
                                                                    Free
                                                                </div>
                                                            <?php endif; ?>
                                                        </td>
                                                    <?php endforeach; ?>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Mobile Grid Layout -->
                                <div class="timetable-mobile-grid">
                                    <?php foreach ($day_names as $index => $day_name): ?>
                                        <?php $day_num = $index + 1; ?>
                                        <div class="timetable-day-section">
                                            <div class="timetable-day-header">
                                                <i class="ace-icon fa fa-calendar"></i> <?= $day_name ?>
                                            </div>
                                            <div class="timetable-periods-grid">
                                                <?php foreach ($all_periods as $period_order => $period): ?>
                                                    <?php $class_item = $timetable_by_day[$day_num][$period_order] ?? null; ?>
                                                    <div class="timetable-period-card <?= $class_item ? 'scheduled' : 'free' ?>">
                                                        <div class="period-time">
                                                            <?= date('g:i A', strtotime($period['start_time'])) ?> -
                                                            <?= date('g:i A', strtotime($period['end_time'])) ?>
                                                        </div>
                                                        <div class="period-name">
                                                            <?= htmlspecialchars($period['period_name']) ?>
                                                        </div>
                                                        <?php if ($class_item): ?>
                                                            <div class="period-subject">
                                                                <i class="ace-icon fa fa-book"></i>
                                                                <?= htmlspecialchars($class_item['subject_name'] ?? 'N/A') ?>
                                                            </div>
                                                            <?php if (!empty($class_item['subject_code'])): ?>
                                                                <div class="period-code">
                                                                    (<?= htmlspecialchars($class_item['subject_code']) ?>)
                                                                </div>
                                                            <?php endif; ?>
                                                            <?php if (!empty($class_item['teacher_name'])): ?>
                                                                <div class="period-teacher">
                                                                    <i class="ace-icon fa fa-user"></i>
                                                                    <?= htmlspecialchars($class_item['teacher_name']) ?>
                                                                </div>
                                                            <?php endif; ?>
                                                            <?php if (!empty($class_item['room_number'])): ?>
                                                                <div class="period-room">
                                                                    <i class="ace-icon fa fa-building"></i>
                                                                    Room: <?= htmlspecialchars($class_item['room_number']) ?>
                                                                </div>
                                                            <?php endif; ?>
                                                        <?php else: ?>
                                                            <div class="period-free-text">
                                                                <i class="ace-icon fa fa-minus"></i> Free
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>

                                <!-- Timetable Legend -->
                                <div class="row" style="margin-top: 20px;">
                                    <div class="col-sm-12">
                                        <div class="alert alert-info timetable-legend" style="margin-bottom: 0;">
                                            <strong><i class="ace-icon fa fa-info-circle"></i> Legend:</strong>
                                            <span style="margin-left: 15px;">
                                                <span
                                                    style="display: inline-block; width: 20px; height: 20px; background: #e8f5e9; border: 1px solid #c8e6c9; margin-right: 5px; vertical-align: middle;"></span>
                                                Scheduled Class
                                            </span>
                                            <span style="margin-left: 15px;">
                                                <span
                                                    style="display: inline-block; width: 20px; height: 20px; background: #fafafa; border: 1px solid #e0e0e0; margin-right: 5px; vertical-align: middle;"></span>
                                                Free Period
                                            </span>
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

<style>
    .table-bordered>tbody>tr>td {
        border: 1px solid #ddd;
    }

    .table-bordered>thead>tr>th {
        border: 1px solid #ddd;
    }

    .table-striped>tbody>tr:nth-of-type(odd) {
        background-color: #f9f9f9;
    }

    .table-striped>tbody>tr:hover {
        background-color: #f5f5f5;
    }

    /* Mobile Grid Layout - Hidden by default */
    .timetable-mobile-grid {
        display: none;
    }

    .timetable-day-section {
        margin-bottom: 20px;
    }

    .timetable-day-header {
        background: linear-gradient(135deg, #4dabf7 0%, #2196F3 100%);
        color: white;
        padding: 12px 15px;
        border-radius: 8px 8px 0 0;
        font-weight: 600;
        font-size: 14px;
        margin-bottom: 0;
    }

    .timetable-periods-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
        padding: 10px;
        background: #f8f9fa;
        border-radius: 0 0 8px 8px;
    }

    .timetable-period-card {
        background: white;
        border-radius: 8px;
        padding: 12px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        border-left: 4px solid #4dabf7;
    }

    .timetable-period-card.free {
        background: #fafafa;
        border-left-color: #ddd;
    }

    .timetable-period-card.scheduled {
        background: #e8f5e9;
        border-left-color: #4caf50;
    }

    .period-time {
        font-size: 10px;
        color: #666;
        margin-bottom: 5px;
        font-weight: 500;
    }

    .period-name {
        font-size: 11px;
        color: #999;
        margin-bottom: 8px;
    }

    .period-subject {
        font-weight: 600;
        color: #2e7d32;
        font-size: 13px;
        margin-bottom: 5px;
    }

    .period-subject i {
        font-size: 12px;
        margin-right: 4px;
    }

    .period-code {
        font-size: 10px;
        color: #666;
        margin-bottom: 5px;
    }

    .period-teacher {
        font-size: 10px;
        color: #1976d2;
        margin-bottom: 3px;
    }

    .period-teacher i {
        font-size: 9px;
        margin-right: 3px;
    }

    .period-room {
        font-size: 10px;
        color: #f57c00;
    }

    .period-room i {
        font-size: 9px;
        margin-right: 3px;
    }

    .period-free-text {
        text-align: center;
        color: #999;
        font-size: 11px;
        padding: 10px 0;
    }

    .period-free-text i {
        font-size: 10px;
    }

    @media (max-width: 768px) {

        /* Hide table on mobile */
        .table-responsive {
            display: none;
        }

        /* Show mobile grid */
        .timetable-mobile-grid {
            display: block;
        }

        .page-content {
            padding: 8px 10px !important;
        }

        .widget-main {
            padding: 10px !important;
        }

        .timetable-periods-grid {
            grid-template-columns: 1fr;
            gap: 8px;
            padding: 8px;
        }
    }

    @media (max-width: 480px) {
        .page-content {
            padding: 5px 8px !important;
        }

        .widget-main {
            padding: 8px !important;
        }

        .timetable-day-header {
            padding: 10px 12px;
            font-size: 13px;
        }

        .timetable-period-card {
            padding: 10px;
        }

        .period-subject {
            font-size: 12px;
        }

        .timetable-legend {
            font-size: 11px;
            padding: 8px 10px !important;
        }

        .timetable-legend strong {
            display: block;
            margin-bottom: 8px;
        }

        .timetable-legend span {
            display: block;
            margin: 5px 0 !important;
            margin-left: 0 !important;
        }
    }
</style>