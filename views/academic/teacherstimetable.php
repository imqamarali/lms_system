<?php

use yii\helpers\Html;
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
/* ACE Admin Timetable Styles */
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
    cursor: pointer;
    transition: all 0.2s;
}

.slot-filled:hover {
    background-color: #E1E9F2;
    border-left-width: 4px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    transform: translateX(3px);
}

.slot-filled:active {
    transform: scale(0.98);
}

.slot-empty {
    color: #C5D0DC;
    padding: 8px;
    border: 1px dashed #E3E3E3;
    border-radius: 4px;
}

.slot-subject {
    font-size: 12px;
    font-weight: bold;
    color: #478FCA;
    margin-bottom: 4px;
}

.slot-class {
    font-size: 11px;
    color: #666;
}

.slot-class i {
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
</style>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb" style="margin: 0;">
                <li><i class="ace-icon fa fa-home home-icon"></i> <a href="index.php">Home</a></li>
                <li><a href="index.php?r=academic/dashboard">Academic</a></li>
                <li class="active">Teacher's Timetable</li>
            </ul>
            <div class="nav-search no-print" style="float: right;">
                <a href="index.php?r=academic/timetable" class="btn btn-white btn-info btn-sm"
                    style="margin-right: 5px;">
                    <i class="ace-icon fa fa-calendar bigger-110 blue"></i>
                    Class Timetable
                </a>
                <button type="button" class="btn btn-white btn-success btn-sm" onclick="window.print()" id="print_btn"
                    style="display: none;">
                    <i class="ace-icon fa fa-print bigger-110 green"></i>
                    Print
                </button>
            </div>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-xs-12">
                    <div class="row">
                        <div class="col-xs-12 col-sm-4">
                            <select id="filter_teacher" class="form-control input-sm">
                                <option value="">-- Select Teacher --</option>
                                <?php if ($isCurrentUserTeacher): ?>
                                <optgroup label="Your Timetable">
                                    <?php foreach ($teachersWithTimetable as $teacher): ?>
                                    <?php if ($teacher['teacher_id'] == $selectedTeacherId): ?>
                                    <option value="<?= $teacher['teacher_id'] ?>" selected
                                        data-periods="<?= $teacher['total_periods'] ?>">
                                        <?= htmlspecialchars($teacher['teacher_name']) ?> (You) -
                                        <?= $teacher['total_periods'] ?> periods
                                    </option>
                                    <?php endif; ?>
                                    <?php endforeach; ?>
                                </optgroup>
                                <optgroup label="Other Teachers">
                                    <?php endif; ?>
                                    <?php foreach ($teachersWithTimetable as $teacher): ?>
                                    <?php if (!$isCurrentUserTeacher || $teacher['teacher_id'] != $selectedTeacherId): ?>
                                    <option value="<?= $teacher['teacher_id'] ?>"
                                        <?= $teacher['teacher_id'] == $selectedTeacherId ? 'selected' : '' ?>
                                        data-periods="<?= $teacher['total_periods'] ?>"
                                        data-classes="<?= $teacher['classes_count'] ?>"
                                        data-subjects="<?= $teacher['subjects_count'] ?>">
                                        <?= htmlspecialchars($teacher['teacher_name']) ?> -
                                        <?= $teacher['total_periods'] ?> periods
                                    </option>
                                    <?php endif; ?>
                                    <?php endforeach; ?>
                                    <?php if ($isCurrentUserTeacher): ?>
                                </optgroup>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="col-xs-12 col-sm-8">
                            <div>
                                <button type="button" class="btn btn-white btn-success btn-sm"
                                    onclick="loadTeacherTimetable()">
                                    <i class="ace-icon fa fa-search bigger-110 green"></i>
                                    View Timetable
                                </button>
                            </div>
                        </div>
                    </div>


                    <!-- Timetable Widget -->
                    <div class="widget-box">
                        <div class="widget-header widget-header-blue widget-header-flat">
                            <h4 class="widget-title lighter">
                                <i class="ace-icon fa fa-user"></i>
                                Teacher's Timetable
                            </h4>
                            <div class="widget-toolbar">
                                <span class="label label-info"><?= htmlspecialchars($sessionName) ?></span>
                            </div>
                            <div class="widget-toolbar no-border" id="timetable_stats_header" style="display: none;">
                                <span style="font-size: 11px; color: rgba(255,255,255,0.9); margin: 0 8px;">
                                    <i class="ace-icon fa fa-user"></i> <span id="stat_teacher">-</span>
                                </span>
                                <span style="font-size: 11px; color: rgba(255,255,255,0.9); margin: 0 8px;">
                                    <i class="ace-icon fa fa-clock-o"></i> <span id="stat_periods">0</span> Periods
                                </span>
                                <span style="font-size: 11px; color: rgba(255,255,255,0.9); margin: 0 8px;">
                                    <i class="ace-icon fa fa-building"></i> <span id="stat_classes">0</span> Classes
                                </span>
                                <span style="font-size: 11px; color: rgba(255,255,255,0.9); margin: 0 8px;">
                                    <i class="ace-icon fa fa-book"></i> <span id="stat_subjects">0</span> Subjects
                                </span>
                            </div>
                        </div>

                        <div class="widget-body">
                            <div class="widget-main no-padding">
                                <div id="timetable_display">
                                    <div class="alert alert-info center" style="margin: 20px;">
                                        <i
                                            class="ace-icon fa fa-hand-o-right icon-animated-hand-pointer blue bigger-120"></i>
                                        <strong>Select a teacher</strong> from the filter above to view their timetable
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
// Global variables
const SCHOOL_ID = <?= $schoolId ?>;
const SESSION_ID = <?= $sessionId ?>;
const SESSION_NAME = '<?= $sessionName ?>';

let currentTeacherId = null;
let currentTeacherName = null;
let currentPeriods = [];
let currentTimetable = [];

const DAYS_OF_WEEK = {
    1: 'Monday',
    2: 'Tuesday',
    3: 'Wednesday',
    4: 'Thursday',
    5: 'Friday',
    6: 'Saturday',
    7: 'Sunday'
};

console.log('👨‍🏫 Teacher Timetable Initialized');

$(document).ready(function() {
    <?php if ($selectedTeacherId): ?>
    // Auto-load if teacher is preselected
    currentTeacherId = <?= $selectedTeacherId ?>;
    loadTeacherTimetable();
    <?php endif; ?>
});

/**
 * Load timetable for selected teacher
 */
function loadTeacherTimetable() {
    const teacherSelect = document.getElementById('filter_teacher');
    currentTeacherId = teacherSelect.value;

    if (!currentTeacherId) {
        Swal.fire('Error', 'Please select a teacher first', 'warning');
        return;
    }

    // Get teacher name
    const selectedOption = teacherSelect.options[teacherSelect.selectedIndex];
    currentTeacherName = selectedOption.text.split(' - ')[0].replace(' (You)', '');

    // Show loading
    $('#timetable_display').html('<div class="loading-spinner"></div>');
    $('#timetable_stats_header').hide();

    // Load timetable data via AJAX
    $.ajax({
        url: 'index.php?r=academic/teacherstimetable',
        type: 'POST',
        data: {
            '_csrf': '<?= Yii::$app->request->getCsrfToken() ?>',
            'ajax_load': '1',
            'get_teacher_timetable': currentTeacherId
        },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                currentTimetable = response.data || [];
                currentPeriods = response.periods || [];
                renderTimetable(response.teacher, response.stats);
            } else {
                $('#timetable_display').html(`
                        <div class="alert alert-danger center" style="margin: 20px;">
                            <i class="fa fa-exclamation-triangle"></i>
                            <strong>Error:</strong> ${response.message || 'Failed to load timetable'}
                        </div>
                    `);
            }
        },
        error: function() {
            $('#timetable_display').html(`
                    <div class="alert alert-danger center" style="margin: 20px;">
                        <i class="fa fa-exclamation-triangle"></i>
                        <strong>Error:</strong> Failed to load timetable. Please try again.
                    </div>
                `);
        }
    });
}

/**
 * Render timetable grid
 */
function renderTimetable(teacher, stats) {
    // Update stats in header
    $('#stat_teacher').text(teacher.teacher_name);
    $('#stat_periods').text(stats.total_periods);
    $('#stat_classes').text(stats.classes_count);
    $('#stat_subjects').text(stats.subjects_count);
    $('#timetable_stats_header').show();
    $('#print_btn').show();

    if (currentTimetable.length === 0) {
        $('#timetable_display').html(`
                <div class="alert alert-warning center" style="margin: 20px;">
                    <i class="fa fa-info-circle"></i>
                    <strong>No Timetable:</strong> This teacher has no timetable entries assigned yet.
                </div>
            `);
        return;
    }

    // Group timetable by period and day
    const timetableGrid = {};
    currentTimetable.forEach(entry => {
        const periodKey = entry.time_period_id;
        const day = entry.day_of_week;

        if (!timetableGrid[periodKey]) {
            timetableGrid[periodKey] = {
                period_name: entry.period_name,
                start_time: entry.start_time,
                end_time: entry.end_time,
                period_order: entry.period_order,
                period_type: entry.period_type,
                days: {}
            };
        }

        if (!timetableGrid[periodKey].days[day]) {
            timetableGrid[periodKey].days[day] = [];
        }

        timetableGrid[periodKey].days[day].push(entry);
    });

    // Sort periods by order
    const sortedPeriods = Object.values(timetableGrid).sort((a, b) => a.period_order - b.period_order);

    // Build HTML
    let html = `
            <div style="overflow-x: auto;">
                <table class="timetable-grid table table-bordered">
                    <thead>
                        <tr>
                            <th style="width: 120px;">Time</th>
                            <th>Monday</th>
                            <th>Tuesday</th>
                            <th>Wednesday</th>
                            <th>Thursday</th>
                            <th>Friday</th>
                            <th>Saturday</th>
                            <th style="background: #95A5A6 !important;">Sunday</th>
                        </tr>
                    </thead>
                    <tbody>
        `;

    sortedPeriods.forEach(period => {
        html += '<tr>';

        // Time column
        html += `
                <td class="period-label">
                    <div style="font-weight: bold;">${period.period_name}</div>
                    <div style="font-size: 9px; color: #999;">
                        ${formatTime(period.start_time)} - ${formatTime(period.end_time)}
                    </div>
                </td>
            `;

        // Day columns (1-7 = Mon-Sun)
        for (let day = 1; day <= 7; day++) {
            const dayEntries = period.days[day] || [];

            if (dayEntries.length > 0) {
                html += '<td class="timetable-slot">';
                dayEntries.forEach(entry => {
                    // Escape strings for JavaScript to prevent injection
                    const escapedSubject = (entry.subject_name || '').replace(/'/g, "\\'").replace(/"/g,
                        '\\"');
                    const escapedTeacher = (teacher.teacher_name || '').replace(/'/g, "\\'").replace(
                        /"/g, '\\"');
                    const escapedPeriodName = (period.period_name || '').replace(/'/g, "\\'").replace(
                        /"/g, '\\"');

                    html += `
                            <div class="slot-filled" 
                                data-class-id="${entry.class_id}"
                                data-section-id="${entry.section_id || ''}"
                                onclick="viewClassDetails(${entry.class_id}, ${entry.section_id || 'null'}, ${entry.id || 'null'}, '${escapedSubject}', '${escapedTeacher}', '${escapedPeriodName}', '${period.start_time || ''}', '${period.end_time || ''}', ${day})">
                                <div class="slot-subject">
                                    <i class="fa fa-book"></i> ${escapeHtml(entry.subject_name)}
                                </div>
                                <div class="slot-class">
                                    <i class="fa fa-building"></i> ${escapeHtml(entry.class_name)}
                                    ${entry.section_name ? `<span class="slot-section">${escapeHtml(entry.section_name)}</span>` : ''}
                                </div>
                                ${entry.room_number ? `<div style="font-size: 10px; color: #999; margin-top: 3px;"><i class="fa fa-map-marker"></i> Room ${escapeHtml(entry.room_number)}</div>` : ''}
                                <div style="font-size: 9px; color: #999; margin-top: 5px; border-top: 1px solid #ddd; padding-top: 4px;">
                                    <i class="ace-icon fa fa-hand-pointer-o"></i> Click to view class
                                </div>
                            </div>
                        `;
                });
                html += '</td>';
            } else if (period.period_type === 'class') {
                html += '<td class="timetable-slot"><div class="slot-empty">Free</div></td>';
            } else {
                html +=
                    `<td class="timetable-slot"><div class="slot-empty">${period.period_type.replace('_', ' ')}</div></td>`;
            }
        }

        html += '</tr>';
    });

    html += '</tbody></table></div>';

    // Add daily summary
    html += `
            <div style="margin-top: 20px; padding: 15px; background: #F9F9F9; border-radius: 4px;">
                <h5 style="margin: 0 0 15px 0; color: #478FCA;">
                    <i class="fa fa-bar-chart"></i> Daily Summary
                </h5>
                <div class="row">
        `;

    for (let day = 1; day <= 7; day++) {
        const dayEntries = currentTimetable.filter(e => e.day_of_week == day);
        const dayClasses = [...new Set(dayEntries.map(e => e.class_id))];
        const daySubjects = [...new Set(dayEntries.map(e => e.subject_id))];

        html += `
                <div class="col-sm-4 col-md-3" style="margin-bottom: 10px;">
                    <div style="padding: 10px; background: white; border-radius: 4px; border-left: 3px solid ${dayEntries.length > 0 ? '#4CAF50' : '#E3E3E3'};">
                        <div style="font-weight: bold; color: #333; margin-bottom: 5px;">${DAYS_OF_WEEK[day]}</div>
                        <div style="font-size: 11px; color: #666;">
                            ${dayEntries.length} periods &nbsp;|&nbsp; 
                            ${dayClasses.length} classes &nbsp;|&nbsp; 
                            ${daySubjects.length} subjects
                        </div>
                    </div>
                </div>
            `;
    }

    html += '</div></div>';

    $('#timetable_display').html(html);
}

/**
 * Format time (HH:MM:SS to h:MM AM/PM)
 */
function formatTime(timeStr) {
    if (!timeStr) return '';
    const parts = timeStr.split(':');
    let hours = parseInt(parts[0]);
    const minutes = parts[1];
    const ampm = hours >= 12 ? 'PM' : 'AM';
    hours = hours % 12 || 12;
    return `${hours}:${minutes} ${ampm}`;
}

/**
 * Escape HTML to prevent XSS
 */
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text || '';
    return div.innerHTML;
}

/**
 * View class details - POST request only for security
 * Now includes timetable context (period, subject, teacher, time)
 */
function viewClassDetails(classId, sectionId, entryId, subjectName, teacherName, periodName, startTime, endTime,
    dayOfWeek) {
    // Create a form and submit via POST
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'index.php?r=academic/class-details';

    // Add CSRF token if available (optional since CSRF validation is disabled)
    const csrfToken = document.querySelector('meta[name=csrf-token]')?.content;
    if (csrfToken) {
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_csrf';
        csrfInput.value = csrfToken;
        form.appendChild(csrfInput);
    }

    // Add class_id
    const classInput = document.createElement('input');
    classInput.type = 'hidden';
    classInput.name = 'class_id';
    classInput.value = classId;
    form.appendChild(classInput);

    // Add section_id if provided
    if (sectionId && sectionId !== 'null' && sectionId !== null && sectionId !== '') {
        const sectionInput = document.createElement('input');
        sectionInput.type = 'hidden';
        sectionInput.name = 'section_id';
        sectionInput.value = sectionId;
        form.appendChild(sectionInput);
    }

    // Add timetable context if provided
    if (entryId && entryId !== 'null' && entryId !== null) {
        // Entry ID
        const entryInput = document.createElement('input');
        entryInput.type = 'hidden';
        entryInput.name = 'entry_id';
        entryInput.value = entryId;
        form.appendChild(entryInput);

        // Subject name
        if (subjectName) {
            const subjectInput = document.createElement('input');
            subjectInput.type = 'hidden';
            subjectInput.name = 'context_subject';
            subjectInput.value = subjectName;
            form.appendChild(subjectInput);
        }

        // Teacher name
        if (teacherName) {
            const teacherInput = document.createElement('input');
            teacherInput.type = 'hidden';
            teacherInput.name = 'context_teacher';
            teacherInput.value = teacherName;
            form.appendChild(teacherInput);
        }

        // Period name
        if (periodName) {
            const periodInput = document.createElement('input');
            periodInput.type = 'hidden';
            periodInput.name = 'context_period';
            periodInput.value = periodName;
            form.appendChild(periodInput);
        }

        // Start time
        if (startTime) {
            const startInput = document.createElement('input');
            startInput.type = 'hidden';
            startInput.name = 'context_start_time';
            startInput.value = startTime;
            form.appendChild(startInput);
        }

        // End time
        if (endTime) {
            const endInput = document.createElement('input');
            endInput.type = 'hidden';
            endInput.name = 'context_end_time';
            endInput.value = endTime;
            form.appendChild(endInput);
        }

        // Day of week
        if (dayOfWeek) {
            const dayInput = document.createElement('input');
            dayInput.type = 'hidden';
            dayInput.name = 'context_day';
            dayInput.value = dayOfWeek;
            form.appendChild(dayInput);
        }
    }

    // Append to body and submit
    document.body.appendChild(form);
    form.submit();
}

// Check for flash messages
<?php if (Yii::$app->session->hasFlash('toast')): ?>
Swal.fire({
    icon: 'success',
    title: 'Success!',
    text: '<?= Yii::$app->session->getFlash('toast') ?>',
    timer: 3000,
    showConfirmButton: false
});
<?php endif; ?>
</script>

<!-- Print Styles -->
<style media="print">
@media print {

    .breadcrumbs,
    .nav-search,
    .widget-header .widget-toolbar,
    .row:first-child {
        display: none !important;
    }

    .timetable-grid {
        font-size: 10px;
    }

    .page-content {
        padding: 0 !important;
    }

    .timetable-slot {
        page-break-inside: avoid;
    }

    body {
        print-color-adjust: exact;
        -webkit-print-color-adjust: exact;
    }
}
</style>