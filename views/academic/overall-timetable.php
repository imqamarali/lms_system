<?php

use yii\helpers\Html;
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    /* ACE Admin Timetable Styles - Matching timetable.php */
    .timetable-grid {
        width: 100%;
        margin-bottom: 0;
    }

    .timetable-grid th {
        background-color: #2283C5 !important;
        color: #FFF;
        padding: 8px;
        font-weight: bold;
        text-align: center;
        border: 1px solid #FFF;
        font-size: 12px;
        position: sticky;
        top: 0;
        z-index: 10;
    }

    .timetable-grid td {
        border: 1px solid #E3E3E3;
        padding: 6px;
        vertical-align: middle;
        text-align: center;
        min-height: 70px;
    }

    .timetable-grid td.period-label {
        background-color: #EFF3F8;
        font-weight: bold;
        color: #478FCA;
        font-size: 11px;
        min-width: 120px;
        position: sticky;
        left: 0;
        z-index: 5;
    }

    .timetable-slot {
        cursor: pointer;
        transition: all 0.2s;
        padding: 8px;
        min-height: 60px;
    }

    .timetable-slot:hover {
        background-color: #F5F9FC;
    }

    .slot-filled {
        background-color: #EFF3F8;
        border-radius: 4px;
        padding: 8px;
        border-left: 3px solid #2283C5;
    }

    .slot-filled:hover {
        background-color: #E1E9F2;
        border-left-width: 4px;
    }

    .slot-empty {
        color: #C5D0DC;
        padding: 8px;
        border: 1px dashed #E3E3E3;
        border-radius: 4px;
    }

    .slot-empty:hover {
        border-color: #2283C5;
        color: #2283C5;
    }

    .slot-subject {
        font-size: 12px;
        font-weight: bold;
        color: #478FCA;
        margin-bottom: 4px;
    }

    .slot-teacher {
        font-size: 11px;
        color: #666;
    }

    .slot-teacher i {
        color: #87B87F;
        margin-right: 2px;
    }

    .slot-section {
        display: inline-block;
        background-color: #87B87F;
        color: #FFF;
        padding: 2px 6px;
        border-radius: 3px;
        font-size: 10px;
        font-weight: bold;
        margin-top: 4px;
    }

    /* Loading Spinner */
    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    .loading-spinner {
        width: 40px;
        height: 40px;
        border: 4px solid #f3f3f3;
        border-top: 4px solid #478FCA;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin: 30px auto;
    }

    /* Stats Bar */
    .stats-bar {
        background-color: #EFF3F8;
        padding: 12px 15px;
        border-radius: 3px;
        margin-bottom: 10px;
        border: 1px solid #E3E3E3;
    }

    .stat-item {
        text-align: center;
        margin: 0 15px;
        display: inline-block;
    }

    .stat-value {
        font-size: 18px;
        font-weight: bold;
        color: #478FCA;
    }

    .stat-label {
        font-size: 11px;
        color: #888;
        text-transform: uppercase;
    }

    /* Table Styling */
    .timetable-grid tbody tr:nth-child(even) {
        background-color: #F9F9F9;
    }

    .timetable-grid tbody tr:nth-child(even) td.period-label {
        background-color: #E8EDF2;
    }

    .timetable-grid tbody tr:hover {
        background-color: #F5F9FC;
    }

    .empty-message {
        text-align: center;
        padding: 40px 20px;
        color: #999;
    }

    .empty-message i {
        font-size: 48px;
        color: #ccc;
        margin-bottom: 15px;
    }

    .empty-message h4 {
        color: #999;
        font-weight: normal;
    }

    /* Assignment Item */
    .assignment-item {
        background: #FFF;
        padding: 6px 8px;
        margin-bottom: 6px;
        border-radius: 3px;
        border-left: 2px solid #87B87F;
        font-size: 11px;
    }

    .assignment-item:hover {
        background-color: #F5F9FC;
    }
</style>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb" style="margin: 0;">
                <li><i class="ace-icon fa fa-home home-icon"></i> <a href="index.php">Home</a></li>
                <li><a href="index.php?r=academic/dashboard">Academic</a></li>
                <li><a href="index.php?r=academic/timetable">Timetable</a></li>
                <li class="active">Overall Timetable</li>
            </ul>
            <div class="nav-search no-print" style="float: right;">
                <a href="index.php?r=academic/timetable" class="btn btn-white btn-info btn-sm">
                    <i class="ace-icon fa fa-arrow-left"></i>
                    Back to Timetable
                </a>
                <button type="button" class="btn btn-white btn-primary btn-sm" onclick="window.print()">
                    <i class="ace-icon fa fa-print bigger-110"></i>
                    Print
                </button>
            </div>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-xs-12">
                    <!-- Filters Row -->
                    <div class="row">
                        <div class="col-xs-12 col-sm-3">
                            <select id="filter_period" class="form-control input-sm">
                                <option value="">All Periods</option>
                                <?php foreach ($periods as $period): ?>
                                    <?php if ($period['period_type'] === 'class'): ?>
                                        <option value="<?= $period['id'] ?>">
                                            <?= htmlspecialchars($period['period_name']) ?>
                                            (<?= substr($period['start_time'], 0, 5) ?> -
                                            <?= substr($period['end_time'], 0, 5) ?>)
                                        </option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-xs-12 col-sm-3">
                            <select id="filter_day" class="form-control input-sm">
                                <option value="">All Days</option>
                                <option value="1">Monday</option>
                                <option value="2">Tuesday</option>
                                <option value="3">Wednesday</option>
                                <option value="4">Thursday</option>
                                <option value="5">Friday</option>
                                <option value="6">Saturday</option>
                                <option value="7">Sunday</option>
                            </select>
                        </div>
                        <div class="col-xs-12 col-sm-6">
                            <div>
                                <button type="button" class="btn btn-white btn-success btn-sm"
                                    onclick="loadOverallTimetable()">
                                    <i class="ace-icon fa fa-search bigger-110 green"></i>
                                    View Timetable
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Overall Timetable Widget -->
                    <div class="widget-box">
                        <div class="widget-header widget-header-blue widget-header-flat">
                            <h4 class="widget-title lighter">
                                <i class="ace-icon fa fa-table"></i>
                                Overall Timetable - All Classes & Sections
                            </h4>
                            <div class="widget-toolbar">
                                <span class="label label-info"><?= htmlspecialchars($sessionName) ?></span>
                            </div>
                            <div class="widget-toolbar no-print" id="timetable_stats_header" style="display: none;">
                                <span style="font-size: 11px; color: rgba(255,255,255,0.9); margin: 0 8px;">
                                    <i class="ace-icon fa fa-clock-o"></i> <span id="stat_periods">0</span> Periods
                                </span>
                                <span style="font-size: 11px; color: rgba(255,255,255,0.9); margin: 0 8px;">
                                    <i class="ace-icon fa fa-check-circle"></i> <span id="stat_filled">0</span>
                                    Assignments
                                </span>
                            </div>
                        </div>

                        <div class="widget-body">
                            <div class="widget-main no-padding">
                                <div id="timetable_display">
                                    <div class="alert alert-info center" style="margin: 20px;">
                                        <i
                                            class="ace-icon fa fa-hand-o-right icon-animated-hand-pointer blue bigger-120"></i>
                                        <strong>Click "View Timetable"</strong> to see the overall schedule
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const SCHOOL_ID = <?= $schoolId ?>;
    const SESSION_ID = <?= $sessionId ?>;

    const DAYS_OF_WEEK = {
        1: 'Monday',
        2: 'Tuesday',
        3: 'Wednesday',
        4: 'Thursday',
        5: 'Friday',
        6: 'Saturday',
        7: 'Sunday'
    };

    console.log('📊 Overall Timetable Initialized');

    /**
     * Load overall timetable data
     */
    function loadOverallTimetable() {
        const periodId = $('#filter_period').val();
        const dayOfWeek = $('#filter_day').val();

        // Show loading
        $('#timetable_display').html('<div class="loading-spinner"></div>');

        // Load data
        $.ajax({
            url: 'index.php?r=academic/overall-timetable&action=get_overall_timetable',
            type: 'GET',
            data: {
                period_id: periodId,
                day_of_week: dayOfWeek
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    renderOverallTimetable(response.data);
                } else {
                    $('#timetable_display').html(`
                    <div class="empty-message">
                        <i class="fa fa-exclamation-triangle"></i>
                        <h4>Error Loading Timetable</h4>
                        <p>${response.message}</p>
                    </div>
                `);
                }
            },
            error: function() {
                $('#timetable_display').html(`
                <div class="empty-message">
                    <i class="fa fa-exclamation-triangle"></i>
                    <h4>Failed to Load Timetable</h4>
                    <p>Please check your connection and try again</p>
                </div>
            `);
            }
        });
    }

    /**
     * Render overall timetable - Grid view showing all periods with their assignments
     */
    function renderOverallTimetable(data) {
        const periods = data.periods;
        const totalAssignments = data.total_assignments;
        const dayOfWeek = data.day_of_week;

        // Update header stats
        $('#stat_periods').text(periods.length);
        $('#stat_filled').text(totalAssignments);
        $('#timetable_stats_header').show();

        let html = '';

        if (periods.length === 0) {
            html += `
            <div class="empty-message">
                <i class="ace-icon fa fa-calendar-times-o"></i>
                <h4>No Timetable Data Found</h4>
                <p>There are no timetable entries${dayOfWeek ? ' for the selected day' : ''}.</p>
            </div>
        `;
        } else {
            // Periods Grid View - Like timetable.php
            html += '<div style="max-height: calc(100vh - 100px); padding: 8px;">';
            html += '<div class="row">';

            periods.forEach(period => {
                if (period.period_type !== 'class') {
                    return; // Skip non-class periods like lunch breaks
                }

                const assignments = period.assignments || [];
                const assignmentCount = assignments.length;

                // Group assignments by day if showing all days
                let dayGroups = {};
                assignments.forEach(assignment => {
                    const day = assignment.day_of_week;
                    if (!dayGroups[day]) {
                        dayGroups[day] = [];
                    }
                    dayGroups[day].push(assignment);
                });

                // Calculate unique classes and teachers
                const uniqueClasses = [...new Set(assignments.map(a => a.class_name))];
                const uniqueTeachers = [...new Set(assignments.map(a => a.teacher_name))];

                const typeColor = 'success';
                const typeIcon = 'book';

                html += `
                <div class="col-xs-12 col-sm-6 col-md-4" style="margin-bottom: 15px;">
                    <div class="widget-box">
                        <div class="widget-header widget-header-small widget-header-${typeColor}">
                            <h5 class="widget-title smaller">
                                <i class="ace-icon fa fa-${typeIcon}"></i>
                                ${period.period_name}
                            </h5>
                            <div class="widget-toolbar">
                                <span class="badge badge-${typeColor}">#${period.period_order}</span>
                            </div>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-8">
                                <div style="text-align: center; margin-bottom: 8px; padding: 8px; background: #F5F5F5; border-radius: 3px;">
                                    <i class="ace-icon fa fa-clock-o blue"></i>
                                    <strong style="font-size: 12px; color: #478FCA;">${period.start_time.substring(0, 5)} - ${period.end_time.substring(0, 5)}</strong>
                                </div>

                                <div style="background: #FAFAFA; padding: 10px; border-radius: 3px; margin-bottom: 12px;">
                                    <div style="font-size: 11px; color: #666; margin-bottom: 6px;">
                                        <i class="ace-icon fa fa-building green"></i> 
                                        <strong>${uniqueClasses.length}</strong> ${uniqueClasses.length === 1 ? 'Class' : 'Classes'}
                                    </div>
                                    <div style="font-size: 11px; color: #666; margin-bottom: 6px;">
                                        <i class="ace-icon fa fa-user blue"></i> 
                                        <strong>${uniqueTeachers.length}</strong> ${uniqueTeachers.length === 1 ? 'Teacher' : 'Teachers'}
                                    </div>
                                    <div style="font-size: 11px; color: #666;">
                                        <i class="ace-icon fa fa-check-circle orange"></i> 
                                        <strong>${assignmentCount}</strong> ${assignmentCount === 1 ? 'Assignment' : 'Assignments'}
                                    </div>
                                </div>

                                <!-- Assignments List -->
                                <div style="max-height: 300px; overflow-y: auto;">
            `;

                // Display assignments
                if (dayOfWeek) {
                    // Single day view - just list assignments
                    assignments.forEach(assignment => {
                        html += `
                        <div class="assignment-item">
                            <div style="font-weight: bold; color: #478FCA; margin-bottom: 3px;">
                                <i class="ace-icon fa fa-building"></i> ${assignment.class_name}
                                <span class="slot-section" style="margin-left: 5px;">${assignment.section_name}</span>
                            </div>
                            <div style="margin-bottom: 2px;">
                                <i class="ace-icon fa fa-book blue"></i>
                                <strong style="color: #2283C5;">${assignment.subject_name}</strong>
                            </div>
                            <div style="margin-bottom: 2px;">
                                <i class="ace-icon fa fa-user green"></i>
                                <span style="color: #666;">${assignment.teacher_name}</span>
                            </div>
                            ${assignment.room_number ? `
                                <div style="font-size: 10px; color: #f39c12;">
                                    <i class="ace-icon fa fa-map-marker"></i> ${assignment.room_number}
                                </div>
                            ` : ''}
                        </div>
                    `;
                    });
                } else {
                    // All days view - group by day
                    Object.keys(dayGroups).sort((a, b) => a - b).forEach(day => {
                        const dayAssignments = dayGroups[day];

                        html += `
                        <div style="margin-bottom: 10px;">
                            <div style="background: #478FCA; color: #FFF; padding: 4px 8px; border-radius: 3px; font-size: 10px; font-weight: bold; margin-bottom: 5px;">
                                <i class="ace-icon fa fa-calendar"></i> ${DAYS_OF_WEEK[day]}
                            </div>
                    `;

                        dayAssignments.forEach(assignment => {
                            html += `
                            <div class="assignment-item">
                                <div style="font-weight: bold; color: #478FCA; margin-bottom: 3px;">
                                    <i class="ace-icon fa fa-building"></i> ${assignment.class_name}
                                    <span class="slot-section" style="margin-left: 5px;">${assignment.section_name}</span>
                                </div>
                                <div style="margin-bottom: 2px;">
                                    <i class="ace-icon fa fa-book blue"></i>
                                    <strong style="color: #2283C5;">${assignment.subject_name}</strong>
                                </div>
                                <div style="margin-bottom: 2px;">
                                    <i class="ace-icon fa fa-user green"></i>
                                    <span style="color: #666;">${assignment.teacher_name}</span>
                                </div>
                                ${assignment.room_number ? `
                                    <div style="font-size: 10px; color: #f39c12;">
                                        <i class="ace-icon fa fa-map-marker"></i> ${assignment.room_number}
                                    </div>
                                ` : ''}
                            </div>
                        `;
                        });

                        html += `</div>`;
                    });
                }

                html += `
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            });

            html += '</div></div>';
        }

        $('#timetable_display').html(html);
    }

    console.log('✅ Overall Timetable Ready!');
</script>