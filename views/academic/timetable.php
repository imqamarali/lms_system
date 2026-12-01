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

/* Day Checkbox Styling */
.day-checkbox-label {
    display: inline-block;
    margin-right: 15px;
    margin-bottom: 8px;
    padding: 6px 12px;
    border: 2px solid #E3E3E3;
    border-radius: 4px;
    background: #FFF;
    cursor: pointer;
    transition: all 0.2s;
}

.day-checkbox-label:hover {
    border-color: #87B87F;
    background: #F5F9FC;
}

.day-checkbox-label input[type="checkbox"]:checked+strong {
    color: #87B87F;
}

.day-checkbox-label input[type="checkbox"]:checked {
    accent-color: #87B87F;
}

/* Teacher Conflict Styling */
#entry_teacher option[style*="color: #d15b47"] {
    font-weight: 500;
}

.swal2-container select#entry_teacher {
    font-size: 13px;
}

#teacher_conflict_warning .alert-warning {
    animation: warningPulse 2s ease-in-out infinite;
}

@keyframes warningPulse {

    0%,
    100% {
        opacity: 1;
    }

    50% {
        opacity: 0.85;
    }
}
</style>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb" style="margin: 0;">
                <li><i class="ace-icon fa fa-home home-icon"></i> <a href="index.php">Home</a></li>
                <li><a href="index.php?r=academic/dashboard">Academic</a></li>
                <li class="active">Timetable</li>
            </ul>
            <div class="nav-search no-print" style="float: right;">
                <a href="index.php?r=academic/overall-timetable" class="btn btn-white btn-purple btn-sm"
                    style="margin-right: 5px;">
                    <i class="ace-icon fa fa-table bigger-110 purple"></i>
                    Overall Timetable
                </a>
                <a href="index.php?r=academic/todays-timetable" class="btn btn-white btn-info btn-sm"
                    style="margin-right: 5px;">
                    <i class="ace-icon fa fa-calendar-check-o bigger-110 blue"></i>
                    Today's Timetable
                </a>
                <a href="index.php?r=academic/period-wise-report" class="btn btn-white btn-success btn-sm"
                    style="margin-right: 5px;">
                    <i class="ace-icon fa fa-bar-chart bigger-110 green"></i>
                    Period Wise Report
                </a>
                <button type="button" class="btn btn-white btn-primary btn-sm" onclick="showAddSlotModal()">
                    <i class="ace-icon fa fa-plus bigger-110 blue"></i>
                    Add Entry
                </button>
                <button type="button" class="btn btn-white btn-info btn-sm" onclick="showGenerateModal()">
                    <i class="ace-icon fa fa-magic bigger-110 purple"></i>
                    Generate
                </button>
                <button type="button" class="btn btn-white btn-danger btn-sm" onclick="clearTimetableConfirm()">
                    <i class="ace-icon fa fa-trash-o bigger-110 red"></i>
                    Clear
                </button>
                <button type="button" class="btn btn-white btn-purple btn-sm" onclick="showMagicTimetable()"
                    style="font-size: 10px; padding: 3px 8px;">
                    <i class="fa fa-magic"></i> Magic
                </button>
                <button type="button" class="btn btn-white btn-warning btn-sm" onclick="showManagePeriodsModal()"
                    style="font-size: 10px; padding: 3px 8px;">
                    <i class="fa fa-clock-o"></i> Periods
                </button>
                <button type="button" class="btn btn-white btn-primary btn-sm" onclick="showSettingsModal()"
                    style="font-size: 10px; padding: 3px 8px;">
                    <i class="fa fa-cog"></i> Settings
                </button>
            </div>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-xs-12">
                    <div class="row">
                        <div class="col-xs-12 col-sm-2">
                            <select id="filter_class" class="form-control input-sm" onchange="loadClassSections()">
                                <option value="">-- Select Class --</option>
                                <?php foreach ($classes as $class): ?>
                                <option value="<?= $class['id'] ?>"><?= htmlspecialchars($class['class_name']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-xs-12 col-sm-2">
                            <select id="filter_section" class="form-control input-sm" onchange="onSectionChange()">
                                <option value="">All Sections</option>
                            </select>
                        </div>
                        <div class="col-xs-12 col-sm-8">
                            <div>
                                <button type="button" class="btn btn-white btn-success btn-sm"
                                    onclick="loadTimetable()">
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
                                <i class="ace-icon fa fa-calendar-check-o"></i>
                                Class Timetable Management
                            </h4>
                            <div class="widget-toolbar">
                                <span class="label label-info"><?= htmlspecialchars($sessionName) ?></span>
                            </div>
                            <div class="widget-toolbar no-border" id="timetable_stats_header" style="display: none;">
                                <span style="font-size: 11px; color: rgba(255,255,255,0.9); margin: 0 8px;">
                                    <i class="ace-icon fa fa-building"></i> <span id="stat_class">-</span>
                                </span>
                                <span style="font-size: 11px; color: rgba(255,255,255,0.9); margin: 0 8px;">
                                    <i class="ace-icon fa fa-th"></i> <span id="stat_section">-</span>
                                </span>
                                <span style="font-size: 11px; color: rgba(255,255,255,0.9); margin: 0 8px;">
                                    <i class="ace-icon fa fa-clock-o"></i> <span id="stat_periods">0</span> Periods
                                </span>
                                <span style="font-size: 11px; color: rgba(255,255,255,0.9); margin: 0 8px;">
                                    <i class="ace-icon fa fa-calendar"></i> <span id="stat_days">0</span> Days
                                </span>
                                <span style="font-size: 11px; color: rgba(255,255,255,0.9); margin: 0 8px;">
                                    <i class="ace-icon fa fa-check-circle"></i> <span id="stat_filled">0/0</span> Filled
                                </span>
                                <span style="font-size: 11px; color: rgba(255,255,255,0.9); margin: 0 8px;">
                                    <i class="ace-icon fa fa-pie-chart"></i> <span id="stat_complete">0%</span> Complete
                                </span>
                            </div>
                        </div>

                        <div class="widget-body">
                            <div class="widget-main no-padding">
                                <div id="timetable_display">
                                    <div class="alert alert-info center" style="margin: 20px;">
                                        <i
                                            class="ace-icon fa fa-hand-o-right icon-animated-hand-pointer blue bigger-120"></i>
                                        <strong>Select a class</strong> from the filters above to view the timetable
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

let currentClassId = null;
let currentSectionId = null;
let currentPeriods = [];
let currentTimetable = [];
let currentSettings = {};
let daysPerWeek = 5; // Default

const DAYS_OF_WEEK = {
    1: 'Monday',
    2: 'Tuesday',
    3: 'Wednesday',
    4: 'Thursday',
    5: 'Friday',
    6: 'Saturday',
    7: 'Sunday'
};

console.log('🏫 Timetable Management Initialized');

// Initialize filtered subjects array
window.filteredSubjects = [];

$(document).ready(function() {
    // Load settings on page load
    loadSettings();

    // Load subjects if class is already selected
    const selectedClassId = $('#filter_class').val();
    if (selectedClassId) {
        const selectedSectionId = $('#filter_section').val();
        loadSubjectsForClassSection(selectedClassId, selectedSectionId || null);
    }
});

/**
 * Load settings to get days per week
 */
function loadSettings() {
    $.ajax({
        url: 'index.php?r=academic/timetable&action=get_settings',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success && response.data) {
                currentSettings = response.data;
                daysPerWeek = parseInt(currentSettings.days_per_week) || 5;
                console.log('✅ Settings loaded. Days per week:', daysPerWeek);
            }
        }
    });
}

/**
 * Load sections for selected class
 */
function loadClassSections() {
    const classId = $('#filter_class').val();

    if (!classId) {
        $('#filter_section').html('<option value="">All Sections</option>');
        loadSubjectsForClassSection(null, null);
        return;
    }

    $.ajax({
        url: `index.php?r=academic/sections&json=1&class_id=${classId}`,
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            let options = '<option value="">All Sections</option>';
            if (response.success && response.data) {
                response.data.forEach(section => {
                    options += `<option value="${section.id}">${section.section_name}</option>`;
                });
            }
            $('#filter_section').html(options);

            // Load subjects for the selected class (no section yet)
            loadSubjectsForClassSection(classId, null);
        },
        error: function() {
            console.error('Failed to load sections');
        }
    });
}

/**
 * Load subjects for selected class and section from subject groups
 */
function loadSubjectsForClassSection(classId, sectionId) {
    if (!classId) {
        // If no class selected, use all subjects (fallback)
        return;
    }

    $.ajax({
        url: 'index.php?r=academic/timetable&action=get_subjects_for_class_section',
        type: 'GET',
        data: {
            class_id: classId,
            section_id: sectionId || ''
        },
        dataType: 'json',
        success: function(response) {
            if (response.success && response.data) {
                // Store subjects globally for use in modals
                window.filteredSubjects = response.data;
                console.log('✅ Loaded ' + response.data.length + ' subjects for class ' + classId + (
                    sectionId ? ' section ' + sectionId : ''));
            } else {
                window.filteredSubjects = [];
                console.warn('⚠️ No subjects found for this class/section');
            }
        },
        error: function() {
            console.error('Failed to load subjects');
            window.filteredSubjects = [];
        }
    });
}

/**
 * Load subjects from subject_groups for modal and update dropdown
 */
function loadSubjectsForModal(classId, sectionId, dayId, periodId) {
    if (!classId) {
        // Fallback to all subjects if no class selected
        const allSubjects = <?= json_encode($subjects) ?>;
        updateSubjectDropdown(allSubjects, dayId, periodId);
        return;
    }

    $.ajax({
        url: 'index.php?r=academic/timetable&action=get_subjects_for_class_section',
        type: 'GET',
        data: {
            class_id: classId,
            section_id: sectionId || ''
        },
        dataType: 'json',
        success: function(response) {
            if (response.success && response.data && response.data.length > 0) {
                // Update subject dropdown with filtered subjects
                updateSubjectDropdown(response.data, dayId, periodId);
                // Store for future use
                window.filteredSubjects = response.data;
                console.log('✅ Loaded ' + response.data.length +
                    ' subjects from Subject Groups for class ' + classId + (sectionId ? ' section ' +
                        sectionId : ''));
            } else {
                // No subjects found in subject_groups - show message
                const allSubjects = <?= json_encode($subjects) ?>;
                updateSubjectDropdown(allSubjects, dayId, periodId, true);
                console.warn(
                    '⚠️ No subjects found in Subject Groups for this class/section. Showing all subjects.'
                );
            }
        },
        error: function() {
            console.error('Failed to load subjects from Subject Groups');
            // Fallback to all subjects on error
            const allSubjects = <?= json_encode($subjects) ?>;
            updateSubjectDropdown(allSubjects, dayId, periodId, true);
        }
    });
}

/**
 * Update subject dropdown with subjects
 */
function updateSubjectDropdown(subjects, dayId, periodId, showWarning = false) {
    let subjectOptions = '<option value="">-- Select Subject --</option>';

    if (subjects && subjects.length > 0) {
        subjects.forEach(subj => {
            subjectOptions +=
                `<option value="${subj.id}">${subj.subject_name}${subj.subject_code ? ' (' + subj.subject_code + ')' : ''}</option>`;
        });
    } else {
        subjectOptions = '<option value="">No subjects available</option>';
    }

    $('#entry_subject').html(subjectOptions);

    // Update help text
    const helpBlock = $('#entry_subject').next('.help-block');
    if (helpBlock.length) {
        if (showWarning) {
            helpBlock.html(
                '<i class="ace-icon fa fa-exclamation-triangle orange"></i> No subjects found in Subject Groups. Showing all subjects.'
            );
            helpBlock.css('color', '#f39c12');
        } else {
            helpBlock.html('<i class="ace-icon fa fa-check-circle green"></i> Subjects loaded from Subject Groups');
            helpBlock.css('color', '#87B87F');
        }
    } else {
        // Add help block if it doesn't exist
        const helpText = showWarning ?
            '<small class="help-block" style="font-size: 11px; color: #f39c12; margin-top: 5px;"><i class="ace-icon fa fa-exclamation-triangle"></i> No subjects found in Subject Groups. Showing all subjects.</small>' :
            '<small class="help-block" style="font-size: 11px; color: #87B87F; margin-top: 5px;"><i class="ace-icon fa fa-check-circle"></i> Subjects loaded from Subject Groups</small>';
        $('#entry_subject').after(helpText);
    }

    // Add onchange handler
    $('#entry_subject').off('change').on('change', function() {
        loadTeachersForSubject($(this).val(), null, dayId, periodId);
    });
}

/**
 * Load timetable for selected class/section
 */
function loadTimetable() {
    currentClassId = $('#filter_class').val();
    currentSectionId = $('#filter_section').val();

    if (!currentClassId) {
        Swal.fire('Error', 'Please select a class first', 'warning');
        return;
    }

    // Show loading
    $('#timetable_display').html('<div class="loading-spinner"></div>');

    // Load periods and timetable
    Promise.all([
        loadPeriods(),
        loadTimetableData()
    ]).then(() => {
        renderTimetable();
    }).catch(error => {
        console.error('Error loading timetable:', error);
        $('#timetable_display').html(`
            <div class="empty-message">
                <i class="fa fa-exclamation-triangle" style="color: #e74c3c;"></i>
                <h4 style="color: #e74c3c;">Failed to Load Timetable</h4>
                <p style="font-size: 13px;">Please try again or check your settings</p>
            </div>
        `);
    });
}

/**
 * Load periods from server
 */
function loadPeriods() {
    return new Promise((resolve, reject) => {
        $.ajax({
            url: 'index.php?r=academic/timetable&action=get_periods',
            type: 'GET',
            data: {
                class_id: currentClassId,
                section_id: currentSectionId || ''
            },
            dataType: 'json',
            success: function(response) {
                if (response.success && response.data) {
                    currentPeriods = response.data.filter(p => p.period_type === 'class');
                    resolve();
                } else {
                    reject('No periods found');
                }
            },
            error: reject
        });
    });
}

/**
 * Load timetable data from server
 */
function loadTimetableData() {
    return new Promise((resolve, reject) => {
        $.ajax({
            url: 'index.php?r=academic/timetable&action=get_timetable',
            type: 'GET',
            data: {
                class_id: currentClassId,
                section_id: currentSectionId || ''
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    currentTimetable = response.data || [];
                    resolve();
                } else {
                    reject('Failed to load timetable');
                }
            },
            error: reject
        });
    });
}

/**
 * Render timetable grid - Grid view showing all periods
 */
function renderTimetable() {
    if (currentPeriods.length === 0) {
        $('#timetable_display').html(`
            <div class="alert alert-warning center" style="margin: 20px;">
                <i class="ace-icon fa fa-clock-o bigger-150 orange"></i>
                <h4 style="font-weight: bold; margin: 15px 0 8px 0;">No Periods Configured</h4>
                <p style="font-size: 12px; color: #999;">Configure time periods first</p>
                <button class="btn btn-primary" onclick="showGenerateModal()">
                    <i class="ace-icon fa fa-magic"></i> Generate Periods
                </button>
            </div>
        `);
        return;
    }

    // Get selected class name
    const className = $('#filter_class option:selected').text();
    const sectionName = $('#filter_section option:selected').text();

    // Stats
    const totalSlots = currentPeriods.length * daysPerWeek;
    const filledSlots = currentTimetable.length;
    const fillPercentage = Math.round((filledSlots / totalSlots) * 100);

    // Update header stats
    $('#stat_class').text(className);
    $('#stat_section').text(sectionName);
    $('#stat_periods').text(currentPeriods.length);
    $('#stat_days').text(daysPerWeek);
    $('#stat_filled').text(filledSlots + '/' + totalSlots);
    $('#stat_complete').text(fillPercentage + '%');
    $('#timetable_stats_header').show();

    // Periods Grid View
    let html = '<div style="max-height: calc(100vh - 100px); padding: 8px;">';
    html += '<div class="row">';

    currentPeriods.forEach(period => {
        const typeColor = period.period_type === 'class' ? 'success' : (period.period_type === 'lunch_break' ?
            'warning' : 'info');
        const typeIcon = period.period_type === 'class' ? 'book' : (period.period_type === 'lunch_break' ?
            'coffee' : 'bell');

        // Count entries for this period across all days
        const periodEntries = currentTimetable.filter(e => parseInt(e.time_period_id) === parseInt(period.id));
        const periodSlots = daysPerWeek;
        const periodFilled = periodEntries.length;
        const fillPercent = periodSlots > 0 ? Math.round((periodFilled / periodSlots) * 100) : 0;

        // Find the most frequently assigned subject-teacher combination for this period
        let mostFrequentAssignment = null;
        if (periodEntries.length > 0) {
            const assignmentCounts = {};

            periodEntries.forEach(entry => {
                const key = `${entry.subject_id}_${entry.teacher_id}`;
                if (!assignmentCounts[key]) {
                    assignmentCounts[key] = {
                        subject_name: entry.subject_name,
                        teacher_name: entry.teacher_name,
                        count: 0
                    };
                }
                assignmentCounts[key].count++;
            });

            // Find the assignment with maximum count
            let maxCount = 0;
            for (const key in assignmentCounts) {
                if (assignmentCounts[key].count > maxCount) {
                    maxCount = assignmentCounts[key].count;
                    mostFrequentAssignment = assignmentCounts[key];
                }
            }
        }

        // Build subject-teacher display
        let subjectTeacherDisplay = '';
        if (mostFrequentAssignment) {
            const frequencyText = mostFrequentAssignment.count > 1 ?
                ` (${mostFrequentAssignment.count}/${daysPerWeek} days)` : '';
            subjectTeacherDisplay = `
                <div style="text-align: center; margin-bottom: 8px; padding: 8px; background: #E8F5E9; border-radius: 3px; border-left: 3px solid #4CAF50;">
                    <div style="font-size: 11px; color: #666; margin-bottom: 3px;">
                        <i class="ace-icon fa fa-star" style="color: #FFA500;"></i> Most Frequent
                    </div>
                    <div style="font-size: 11px; color: #2E7D32; font-weight: bold;">
                        <i class="ace-icon fa fa-book"></i> ${mostFrequentAssignment.subject_name}
                    </div>
                    <div style="font-size: 11px; color: #1976D2;">
                        <i class="ace-icon fa fa-user"></i> ${mostFrequentAssignment.teacher_name}
                    </div>
                    <div style="font-size: 10px; color: #999; margin-top: 2px;">
                        ${frequencyText}
                    </div>
                </div>
            `;
        } else if (period.period_type === 'class') {
            subjectTeacherDisplay = `
                <div style="text-align: center; margin-bottom: 8px; padding: 8px; background: #FFF3E0; border-radius: 3px; border-left: 3px solid #FF9800;">
                    <div style="font-size: 11px; color: #E65100;">
                        <i class="ace-icon fa fa-exclamation-circle"></i> No assignments yet
                    </div>
                </div>
            `;
        }

        html += `
            <div class="col-xs-12 col-sm-6 col-md-3" style="margin-bottom: 15px;">
                <div class="widget-box">
                    <div class="widget-header widget-header-small widget-header-${typeColor}">
                        <h5 class="widget-title smaller">
                            <i class="ace-icon fa fa-${typeIcon}"></i>
                            ${period.period_name}
                        </h5>
                        <div class="widget-toolbar">
                            <a href="javascript:void(0)" onclick="viewPeriodSchedule(${period.id})" class="yellow" title="View Schedule">
                                <i class="ace-icon fa fa-eye"></i>
                            </a>
                        </div>
                        <div class="widget-toolbar">
                            <a href="javascript:void(0)" onclick="editPeriodSettings(${period.id})" class="blue" title="Edit Period">
                                <i class="ace-icon fa fa-pencil"></i>
                            </a>
                        </div>
                        ${period.period_type === 'class' ? `
                        <div class="widget-toolbar">
                            <a href="javascript:void(0)" onclick="deletePeriod(${period.id})" class="red" title="Delete Period">
                                <i class="ace-icon fa fa-trash-o"></i>
                            </a>
                        </div>
                        ` : ''}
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

                            ${subjectTeacherDisplay}

                            <div style="background: #FAFAFA; padding: 10px; border-radius: 3px; margin-bottom: 12px;">
                                <div style="font-size: 11px; color: #666; margin-bottom: 6px;">
                                    <i class="ace-icon fa fa-calendar green"></i> 
                                    <strong>Days:</strong> ${daysPerWeek} days/week
                                </div>
                                <div style="font-size: 11px; color: #666;">
                                    <i class="ace-icon fa fa-check-circle blue"></i> 
                                    <strong>Filled:</strong> ${periodFilled} / ${periodSlots} slots
                                </div>
                            </div>

                            <div class="progress progress-striped" style="height: 10px; margin-bottom: 0;">
                                <div class="progress-bar progress-bar-${typeColor}" style="width: ${fillPercent}%">
                                    <span style="font-size: 10px; line-height: 10px;">${fillPercent}%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
    });

    html += '</div></div>';

    $('#timetable_display').html(html);
}

/**
 * View period schedule across all days
 */
function viewPeriodSchedule(periodId) {
    const period = currentPeriods.find(p => parseInt(p.id) === parseInt(periodId));
    if (!period) return;

    let html = '<div style="padding: 10px;">';
    html += `<div class="alert alert-info" style="font-size: 12px; margin-bottom: 15px;">
        <strong>Period:</strong> ${period.period_name} | 
        <strong>Time:</strong> ${period.start_time.substring(0, 5)} - ${period.end_time.substring(0, 5)}
    </div>`;

    html += '<table class="table table-bordered table-striped" style="font-size: 12px;">';
    html += '<thead><tr><th>Day</th><th>Subject</th><th>Teacher</th><th>Section</th><th>Room</th></tr></thead><tbody>';

    for (let day = 1; day <= daysPerWeek; day++) {
        const entry = currentTimetable.find(e =>
            parseInt(e.time_period_id) === parseInt(periodId) &&
            parseInt(e.day_of_week) === day
        );

        if (entry) {
            html += `
                <tr onclick="editSlot(${entry.id}, ${day}, ${periodId})" style="cursor: pointer;">
                    <td><strong>${DAYS_OF_WEEK[day]}</strong></td>
                    <td>${entry.subject_name || '-'}</td>
                    <td><i class="ace-icon fa fa-user green"></i> ${entry.teacher_name || '-'}</td>
                    <td>${entry.section_name || 'All'}</td>
                    <td>${entry.room_number || '-'}</td>
                </tr>
            `;
        } else {
            html += `
                <tr onclick="addSlot(${day}, ${periodId})" style="cursor: pointer; opacity: 0.6;">
                    <td><strong>${DAYS_OF_WEEK[day]}</strong></td>
                    <td colspan="4" class="center" style="color: #999;">
                        <i class="ace-icon fa fa-plus-circle"></i> Click to add entry
                    </td>
                </tr>
            `;
        }
    }

    html += '</tbody></table></div>';

    Swal.fire({
        title: `<i class="ace-icon fa fa-calendar-check-o blue"></i> ${period.period_name} Schedule`,
        html: html,
        width: '800px',
        confirmButtonText: '<i class="ace-icon fa fa-check"></i> Close'
    });
}

/**
 * Edit period settings
 */
function editPeriodSettings(periodId) {
    const period = currentPeriods.find(p => parseInt(p.id) === parseInt(periodId));
    if (period) {
        showEditPeriodModal(period);
    }
}

/**
 * Handle section change
 */
function onSectionChange() {
    const classId = $('#filter_class').val();
    const sectionId = $('#filter_section').val();
    loadSubjectsForClassSection(classId, sectionId || null);
}

/**
 * Add new slot
 */
function addSlot(dayId, periodId) {
    if (!currentClassId) {
        Swal.fire('Error', 'Please select a class first', 'warning');
        return;
    }

    const teachers = <?= json_encode($teachers) ?>;
    const periodName = currentPeriods.find(p => p.id == periodId)?.period_name || 'Period';
    const periodTime = currentPeriods.find(p => p.id == periodId);

    // Generate day checkboxes
    let dayCheckboxes = '';
    for (let day = 1; day <= daysPerWeek; day++) {
        const isCurrentDay = day === dayId;
        dayCheckboxes += `
            <label class="day-checkbox-label">
                <input type="checkbox" class="day-checkbox" value="${day}" ${isCurrentDay ? 'checked' : ''} style="margin-right: 5px;">
                <strong>${DAYS_OF_WEEK[day]}</strong>
            </label>
        `;
    }

    // Load subjects from subject_groups for the current class and section
    const classId = currentClassId;
    const sectionId = currentSectionId || '';

    // Show loading state while fetching subjects
    Swal.fire({
        title: '<i class="ace-icon fa fa-plus blue"></i> Add Timetable Entry',
        html: `
            <div style="text-align: left;">
                <div class="alert alert-info" style="font-size: 12px;">
                    <i class="ace-icon fa fa-info-circle"></i>
                    <strong>Period:</strong> ${periodName} (${periodTime.start_time.substring(0, 5)} - ${periodTime.end_time.substring(0, 5)})
                </div>
                <input type="hidden" id="entry_day_context" value="${dayId}">
                <input type="hidden" id="entry_period_context" value="${periodId}">
                <div class="form-group">
                    <label><i class="ace-icon fa fa-calendar green"></i> Select Days <span class="red">*</span></label>
                    <div style="background: #F5F5F5; padding: 12px; border-radius: 4px; border: 1px solid #E3E3E3;">
                        <div style="margin-bottom: 8px;">
                            <button type="button" class="btn btn-xs btn-success" onclick="selectAllDays(true)">
                                <i class="ace-icon fa fa-check-square-o"></i> All Days
                            </button>
                            <button type="button" class="btn btn-xs btn-default" onclick="selectAllDays(false)">
                                <i class="ace-icon fa fa-square-o"></i> Clear
                            </button>
                            <span id="day_counter" class="label label-info" style="margin-left: 10px;">1 selected</span>
                        </div>
                        ${dayCheckboxes}
                    </div>
                </div>
                <div class="form-group">
                    <label>Subject <span class="red">*</span></label>
                    <select id="entry_subject" class="form-control">
                        <option value="">Loading subjects...</option>
                    </select>
                    <small class="help-block" style="font-size: 11px; color: #999; margin-top: 5px;">
                        <i class="ace-icon fa fa-info-circle"></i> Loading subjects from Subject Groups...
                    </small>
                </div>
                <div class="form-group">
                    <label>Teacher <span class="red">*</span></label>
                    <select id="entry_teacher" class="form-control">
                        <option value="">-- Select Subject First --</option>
                    </select>
                    <div id="teacher_conflict_warning" style="display: none;"></div>
                </div>
                <div class="form-group">
                    <label>Room Number</label>
                    <input type="text" id="entry_room" class="form-control" placeholder="e.g., Room 101">
                </div>
            </div>
        `,
        width: '550px',
        showCancelButton: true,
        confirmButtonText: '<i class="ace-icon fa fa-save"></i> Save',
        cancelButtonText: '<i class="ace-icon fa fa-times"></i> Cancel',
        confirmButtonColor: '#478FCA',
        allowOutsideClick: false,
        didOpen: () => {
            updateDayCounter();
            // Add event listeners to checkboxes
            $(document).on('change', '.day-checkbox', function() {
                updateDayCounter();
            });

            // Load subjects from subject_groups
            loadSubjectsForModal(classId, sectionId, dayId, periodId);
        },
        preConfirm: () => {
            const subjectId = $('#entry_subject').val();
            const teacherId = $('#entry_teacher').val();

            if (!subjectId || !teacherId) {
                Swal.showValidationMessage('Please fill all required fields');
                return false;
            }

            // Get selected days
            const selectedDays = [];
            $('.day-checkbox:checked').each(function() {
                selectedDays.push(parseInt($(this).val()));
            });

            if (selectedDays.length === 0) {
                Swal.showValidationMessage('Please select at least one day');
                return false;
            }

            return {
                action: 'save_entry',
                class_id: currentClassId,
                section_id: currentSectionId || '',
                days_of_week: selectedDays,
                time_period_id: periodId,
                subject_id: subjectId,
                teacher_id: teacherId,
                room_number: $('#entry_room').val() || ''
            };
        }
    }).then((result) => {
        if (result.isConfirmed && result.value) {
            saveEntry(result.value);
        }
    });
}

/**
 * Update day counter and refresh conflict checking
 */
function updateDayCounter() {
    const count = $('.day-checkbox:checked').length;
    $('#day_counter').text(count + ' selected');
    if (count > 0) {
        $('#day_counter').removeClass('label-info label-warning').addClass('label-success');
    } else {
        $('#day_counter').removeClass('label-success label-info').addClass('label-warning');
    }

    // Refresh conflict checking when days change
    const subjectId = $('#entry_subject').val();
    const periodId = $('#entry_period_context').val() || $('#entry_period').val();

    if (subjectId && periodId && count > 0) {
        // Get first selected day
        let firstDay = null;
        $('.day-checkbox:checked').first().each(function() {
            firstDay = $(this).val();
        });

        if (firstDay) {
            loadTeachersForSubject(subjectId, null, firstDay, periodId);
        }
    }
}

/**
 * Select/deselect all days
 */
function selectAllDays(select) {
    $('.day-checkbox').prop('checked', select);
    updateDayCounter();
}

/**
 * Load teachers assigned to selected subject with conflict detection
 */
function loadTeachersForSubject(subjectId, selectedTeacherId = null, dayOfWeek = null, periodId = null) {
    if (!subjectId) {
        $('#entry_teacher').html('<option value="">-- Select Subject First --</option>');
        $('#teacher_conflict_warning').hide();
        return;
    }

    // Show loading
    $('#entry_teacher').html('<option value="">Loading teachers...</option>');
    $('#teacher_conflict_warning').hide();

    // Get day and period from context if not provided
    if (!dayOfWeek) {
        dayOfWeek = $('#entry_day_context').val();
    }
    if (!periodId) {
        periodId = $('#entry_period_context').val();
    }

    $.ajax({
        url: 'index.php?r=academic/subjects&json=1&action=get_subject_teachers&subject_id=' + subjectId,
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            let options = '';
            let teachersData = [];

            if (response.success && response.data && response.data.length > 0) {
                teachersData = response.data;
                options = '<option value="">-- Select Teacher --</option>';
            } else {
                // If no teachers assigned to subject, show all teachers
                options = '<option value="">-- No teachers assigned to this subject --</option>';
                const allTeachers = <?= json_encode($teachers) ?>;
                teachersData = allTeachers.map(t => ({
                    teacher_id: t.id,
                    teacher_name: t.teacher_name || (t.first_name + ' ' + t.last_name)
                }));
            }

            // Check for conflicts if day and period are provided
            if (dayOfWeek && periodId) {
                checkTeacherConflicts(teachersData, dayOfWeek, periodId, selectedTeacherId);
            } else {
                // No conflict checking, just display teachers
                teachersData.forEach(teacher => {
                    const selected = selectedTeacherId && parseInt(teacher.teacher_id) === parseInt(
                        selectedTeacherId) ? 'selected' : '';
                    options +=
                        `<option value="${teacher.teacher_id}" ${selected}>${teacher.teacher_name}</option>`;
                });
                $('#entry_teacher').html(options);
            }
        },
        error: function() {
            // On error, show all teachers
            let options = '<option value="">-- Select Teacher --</option>';
            const allTeachers = <?= json_encode($teachers) ?>;
            allTeachers.forEach(teacher => {
                const teacherName = teacher.teacher_name || (teacher.first_name + ' ' + teacher
                    .last_name);
                const selected = selectedTeacherId && parseInt(teacher.id) === parseInt(
                    selectedTeacherId) ? 'selected' : '';
                options += `<option value="${teacher.id}" ${selected}>${teacherName}</option>`;
            });
            $('#entry_teacher').html(options);
        }
    });
}

/**
 * Check teacher conflicts for a specific time slot
 */
function checkTeacherConflicts(teachersData, dayOfWeek, periodId, selectedTeacherId = null) {
    // Get selected days
    const selectedDays = [];
    $('.day-checkbox:checked').each(function() {
        selectedDays.push(parseInt($(this).val()));
    });

    // If no days selected, use the provided dayOfWeek
    const daysToCheck = selectedDays.length > 0 ? selectedDays : [parseInt(dayOfWeek)];

    $.ajax({
        url: 'index.php?r=academic/timetable&action=get_slot_assignments',
        type: 'GET',
        data: {
            day: daysToCheck[0], // Check first selected day for now
            period_id: periodId
        },
        dataType: 'json',
        success: function(response) {
            let options = '<option value="">-- Select Teacher --</option>';
            let hasConflicts = false;

            if (response.success && response.data) {
                const busyTeachers = {};

                // Build a map of busy teachers with their assignments
                response.data.forEach(assignment => {
                    const teacherId = assignment.teacher_name;
                    if (!busyTeachers[assignment.teacher_name]) {
                        busyTeachers[assignment.teacher_name] = [];
                    }
                    busyTeachers[assignment.teacher_name].push({
                        class_name: assignment.class_name,
                        section_name: assignment.section_name,
                        subject_name: assignment.subject_name
                    });
                });

                // Build options with conflict indicators
                teachersData.forEach(teacher => {
                    const selected = selectedTeacherId && parseInt(teacher.teacher_id) === parseInt(
                        selectedTeacherId) ? 'selected' : '';

                    // Check if teacher is busy
                    const isBusy = busyTeachers[teacher.teacher_name];

                    if (isBusy) {
                        hasConflicts = true;
                        const conflictInfo = isBusy.map(a =>
                                `${a.class_name}${a.section_name ? ' - ' + a.section_name : ''}`)
                            .join(', ');
                        options +=
                            `<option value="${teacher.teacher_id}" ${selected} style="color: #d15b47; background-color: #fff3cd;">${teacher.teacher_name} ⚠️ (Teaching: ${conflictInfo})</option>`;
                    } else {
                        options +=
                            `<option value="${teacher.teacher_id}" ${selected}>${teacher.teacher_name}</option>`;
                    }
                });

                // Show conflict warning if any teacher has conflicts
                if (hasConflicts) {
                    $('#teacher_conflict_warning').html(`
                        <div class="alert alert-warning" style="font-size: 11px; margin-top: 10px; margin-bottom: 0;">
                            <i class="ace-icon fa fa-exclamation-triangle"></i>
                            <strong>Warning:</strong> Some teachers are already assigned to other classes at this time. Teachers with conflicts are marked with ⚠️
                        </div>
                    `).show();
                }
            } else {
                // No assignments found, all teachers are available
                teachersData.forEach(teacher => {
                    const selected = selectedTeacherId && parseInt(teacher.teacher_id) === parseInt(
                        selectedTeacherId) ? 'selected' : '';
                    options +=
                        `<option value="${teacher.teacher_id}" ${selected}>${teacher.teacher_name}</option>`;
                });
            }

            $('#entry_teacher').html(options);
        },
        error: function() {
            // On error, just show teachers without conflict info
            let options = '<option value="">-- Select Teacher --</option>';
            teachersData.forEach(teacher => {
                const selected = selectedTeacherId && parseInt(teacher.teacher_id) === parseInt(
                    selectedTeacherId) ? 'selected' : '';
                options +=
                    `<option value="${teacher.teacher_id}" ${selected}>${teacher.teacher_name}</option>`;
            });
            $('#entry_teacher').html(options);
        }
    });
}

/**
 * Edit existing slot
 */
function editSlot(entryId, dayId, periodId) {
    const entry = currentTimetable.find(e => parseInt(e.id) === parseInt(entryId));
    if (!entry) return;

    // Use filtered subjects if available, otherwise fallback to all subjects
    const allSubjects = <?= json_encode($subjects) ?>;
    const subjects = (window.filteredSubjects && window.filteredSubjects.length > 0) ?
        window.filteredSubjects :
        allSubjects;
    const teachers = <?= json_encode($teachers) ?>;

    let subjectOptions = '';
    subjects.forEach(subj => {
        const selected = parseInt(subj.id) === parseInt(entry.subject_id) ? 'selected' : '';
        subjectOptions += `<option value="${subj.id}" ${selected}>${subj.subject_name}</option>`;
    });

    let teacherOptions = '';
    teachers.forEach(teacher => {
        const teacherName = teacher.teacher_name || (teacher.first_name + ' ' + teacher.last_name);
        const selected = parseInt(teacher.id) === parseInt(entry.teacher_id) ? 'selected' : '';
        teacherOptions += `<option value="${teacher.id}" ${selected}>${teacherName}</option>`;
    });

    Swal.fire({
        title: '<i class="ace-icon fa fa-edit blue"></i> Edit Timetable Entry',
        html: `
            <div style="text-align: left;">
                <div class="alert alert-info" style="font-size: 12px;">
                    <i class="ace-icon fa fa-info-circle"></i>
                    <strong>Day:</strong> ${DAYS_OF_WEEK[dayId]}<br>
                    <strong>Period:</strong> ${entry.period_name || 'Period'}
                </div>
                <div class="form-group">
                    <label>Subject <span class="red">*</span></label>
                    <select id="entry_subject" class="form-control" onchange="loadTeachersForSubject(this.value, null)">
                        ${subjectOptions}
                    </select>
                </div>
                <div class="form-group">
                    <label>Teacher <span class="red">*</span></label>
                    <select id="entry_teacher" class="form-control">
                        <option value="">Loading...</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Room Number</label>
                    <input type="text" id="entry_room" class="form-control" value="${entry.room_number || ''}" placeholder="e.g., Room 101">
                </div>
            </div>
        `,
        width: '500px',
        showCancelButton: true,
        showDenyButton: true,
        confirmButtonText: '<i class="ace-icon fa fa-save"></i> Update',
        denyButtonText: '<i class="ace-icon fa fa-trash-o"></i> Delete',
        cancelButtonText: '<i class="ace-icon fa fa-times"></i> Cancel',
        confirmButtonColor: '#478FCA',
        denyButtonColor: '#d15b47',
        didOpen: () => {
            // Load teachers for current subject and select the current teacher
            loadTeachersForSubject(entry.subject_id, entry.teacher_id);
        },
        preConfirm: () => {
            return {
                action: 'save_entry',
                entry_id: entryId,
                class_id: currentClassId,
                section_id: currentSectionId || '',
                day_of_week: dayId,
                time_period_id: periodId,
                subject_id: $('#entry_subject').val(),
                teacher_id: $('#entry_teacher').val(),
                room_number: $('#entry_room').val() || ''
            };
        }
    }).then((result) => {
        if (result.isConfirmed && result.value) {
            saveEntry(result.value);
        } else if (result.isDenied) {
            deleteEntry(entryId);
        }
    });
}

/**
 * Save entry (handles multiple days)
 */
function saveEntry(data) {
    console.log('Saving entry with data:', data);

    // Show loading if multiple days
    if (data.days_of_week && data.days_of_week.length > 1) {
        Swal.fire({
            title: '<i class="ace-icon fa fa-spinner fa-spin"></i> Saving...',
            html: `Saving timetable entries for ${data.days_of_week.length} days...`,
            allowOutsideClick: false,
            showConfirmButton: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
    }

    // Build form data to properly handle array
    let formData = new FormData();
    formData.append('action', data.action);
    formData.append('class_id', data.class_id);
    formData.append('section_id', data.section_id);
    formData.append('time_period_id', data.time_period_id);
    formData.append('subject_id', data.subject_id);
    formData.append('teacher_id', data.teacher_id);
    formData.append('room_number', data.room_number || '');

    if (data.entry_id) {
        formData.append('entry_id', data.entry_id);
    }

    // Handle days array
    if (data.days_of_week && Array.isArray(data.days_of_week)) {
        data.days_of_week.forEach((day, index) => {
            formData.append('days_of_week[' + index + ']', day);
        });
    } else if (data.day_of_week) {
        formData.append('day_of_week', data.day_of_week);
    }

    $.ajax({
        url: 'index.php?r=academic/timetable',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(response) {
            console.log('Save response:', response);

            if (response.success) {
                const savedCount = response.data?.saved_count || 1;
                const updatedCount = response.data?.updated_count || 0;
                const skippedCount = response.data?.skipped_count || 0;

                let message = response.message;
                if ((savedCount + updatedCount) > 1) {
                    message = `${savedCount} new entries created`;
                    if (updatedCount > 0) {
                        message += `, ${updatedCount} updated`;
                    }
                    if (skippedCount > 0) {
                        message += `. ${skippedCount} skipped (conflicts)`;
                    }
                }

                Swal.fire({
                    icon: 'success',
                    title: 'Saved!',
                    text: message,
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    loadTimetable();
                });
            } else {
                // Show detailed error for conflicts
                let errorIcon = 'error';
                let errorTitle = 'Error Saving Entry';

                if (response.message && response.message.toLowerCase().includes('conflict')) {
                    errorIcon = 'warning';
                    errorTitle = '⚠️ Teacher Conflict Detected';
                }

                Swal.fire({
                    icon: errorIcon,
                    title: errorTitle,
                    html: `
                        <div style="text-align: left; font-size: 13px;">
                            <p style="color: #d15b47; font-weight: bold;">${response.message}</p>
                            <hr style="margin: 15px 0;">
                            <div style="background: #fff3cd; padding: 10px; border-radius: 4px; border-left: 3px solid #f39c12;">
                                <i class="fa fa-info-circle" style="color: #f39c12;"></i>
                                <strong>Note:</strong> A teacher can only teach one class at a time. Please select a different teacher or time slot.
                            </div>
                        </div>
                    `,
                    confirmButtonText: '<i class="ace-icon fa fa-check"></i> OK',
                    confirmButtonColor: '#478FCA'
                });
            }
        },
        error: function(xhr, status, error) {
            console.error('Save error:', error);
            console.error('Response:', xhr.responseText);
            Swal.fire('Error', 'Failed to save entry. Check console for details.', 'error');
        }
    });
}

/**
 * Delete entry
 */
function deleteEntry(entryId) {
    Swal.fire({
        title: 'Delete Entry?',
        text: 'This will remove this timetable entry permanently.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e74c3c',
        confirmButtonText: 'Yes, Delete'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: 'index.php?r=academic/timetable',
                type: 'POST',
                data: {
                    action: 'delete_entry',
                    entry_id: entryId
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire('Deleted!', response.message, 'success').then(() => {
                            loadTimetable();
                        });
                    } else {
                        Swal.fire('Error', response.message, 'error');
                    }
                }
            });
        }
    });
}

/**
 * Show add slot modal from button
 */
function showAddSlotModal() {
    if (!currentClassId) {
        Swal.fire('Error', 'Please select a class first', 'warning');
        return;
    }

    const teachers = <?= json_encode($teachers) ?>;

    let periodOptions = '<option value="">-- Select Period --</option>';
    currentPeriods.forEach(period => {
        periodOptions +=
            `<option value="${period.id}">${period.period_name} (${period.start_time.substring(0, 5)} - ${period.end_time.substring(0, 5)})</option>`;
    });

    // Generate day checkboxes based on settings
    let dayCheckboxes = '';
    for (let day = 1; day <= daysPerWeek; day++) {
        dayCheckboxes += `
            <label class="day-checkbox-label">
                <input type="checkbox" class="day-checkbox" value="${day}" style="margin-right: 5px;">
                <strong>${DAYS_OF_WEEK[day]}</strong>
            </label>
        `;
    }

    Swal.fire({
        title: '<i class="ace-icon fa fa-plus blue"></i> Add Timetable Entry',
        html: `
            <div style="text-align: left;">
                <div class="form-group">
                    <label>Period <span class="red">*</span></label>
                    <select id="entry_period" class="form-control" onchange="updatePeriodContext()">
                        ${periodOptions}
                    </select>
                </div>
                <input type="hidden" id="entry_day_context" value="">
                <input type="hidden" id="entry_period_context" value="">
                <div class="form-group">
                    <label><i class="ace-icon fa fa-calendar green"></i> Select Days <span class="red">*</span></label>
                    <div style="background: #F5F5F5; padding: 12px; border-radius: 4px; border: 1px solid #E3E3E3;">
                        <div style="margin-bottom: 8px;">
                            <button type="button" class="btn btn-xs btn-success" onclick="selectAllDays(true)">
                                <i class="ace-icon fa fa-check-square-o"></i> All Days
                            </button>
                            <button type="button" class="btn btn-xs btn-default" onclick="selectAllDays(false)">
                                <i class="ace-icon fa fa-square-o"></i> Clear
                            </button>
                            <span id="day_counter" class="label label-info" style="margin-left: 10px;">0 selected</span>
                        </div>
                        ${dayCheckboxes}
                    </div>
                </div>
                <div class="form-group">
                    <label>Subject <span class="red">*</span></label>
                    <select id="entry_subject" class="form-control">
                        <option value="">Loading subjects...</option>
                    </select>
                    <small class="help-block" style="font-size: 11px; color: #999; margin-top: 5px;">
                        <i class="ace-icon fa fa-info-circle"></i> Loading subjects from Subject Groups...
                    </small>
                </div>
                <div class="form-group">
                    <label>Teacher <span class="red">*</span></label>
                    <select id="entry_teacher" class="form-control">
                        <option value="">-- Select Subject First --</option>
                    </select>
                    <div id="teacher_conflict_warning" style="display: none;"></div>
                </div>
                <div class="form-group">
                    <label>Room Number</label>
                    <input type="text" id="entry_room" class="form-control" placeholder="e.g., Room 101">
                </div>
            </div>
        `,
        width: '550px',
        showCancelButton: true,
        confirmButtonText: '<i class="ace-icon fa fa-save"></i> Save',
        cancelButtonText: '<i class="ace-icon fa fa-times"></i> Cancel',
        confirmButtonColor: '#478FCA',
        didOpen: () => {
            updateDayCounter();
            // Add event listeners to checkboxes
            $(document).on('change', '.day-checkbox', function() {
                updateDayCounter();
            });

            // Load subjects from subject_groups
            const classId = currentClassId;
            const sectionId = currentSectionId || '';
            const periodId = $('#entry_period').val();

            // Get first selected day (or default to Monday)
            let firstDay = null;
            $('.day-checkbox:checked').first().each(function() {
                firstDay = $(this).val();
            });
            if (!firstDay) {
                firstDay = 1; // Default to Monday
            }

            loadSubjectsForModal(classId, sectionId, firstDay, periodId);
        },
        preConfirm: () => {
            const periodId = $('#entry_period').val();
            const subjectId = $('#entry_subject').val();
            const teacherId = $('#entry_teacher').val();

            if (!periodId || !subjectId || !teacherId) {
                Swal.showValidationMessage('Please fill all required fields');
                return false;
            }

            // Get selected days
            const selectedDays = [];
            $('.day-checkbox:checked').each(function() {
                selectedDays.push(parseInt($(this).val()));
            });

            if (selectedDays.length === 0) {
                Swal.showValidationMessage('Please select at least one day');
                return false;
            }

            return {
                action: 'save_entry',
                class_id: currentClassId,
                section_id: currentSectionId || '',
                days_of_week: selectedDays,
                time_period_id: periodId,
                subject_id: subjectId,
                teacher_id: teacherId,
                room_number: $('#entry_room').val() || ''
            };
        }
    }).then((result) => {
        if (result.isConfirmed && result.value) {
            saveEntry(result.value);
        }
    });
}

/**
 * Show generate periods modal
 */
function showGenerateModal() {
    Swal.fire({
        title: '<i class="ace-icon fa fa-magic blue"></i> Generate Global Time Periods',
        html: `
            <div style="text-align: left;">
                <div class="alert alert-info" style="font-size: 12px; margin-bottom: 15px;">
                    <i class="ace-icon fa fa-info-circle"></i>
                    This will create <strong>GLOBAL time periods</strong> that will be used by <strong>ALL classes and sections</strong> in your school.
                    <div style="margin-top: 8px; padding: 8px; background: #fff3cd; border-radius: 3px; border-left: 3px solid #f39c12;">
                        <i class="ace-icon fa fa-lightbulb-o orange"></i>
                        Periods are defined once and shared across all classes!
                    </div>
                </div>

                <div style="background: #F5F5F5; padding: 12px; border-radius: 4px; font-size: 11px;">
                    <h5 style="font-size: 12px; color: #478FCA; margin-bottom: 10px;">
                        <i class="ace-icon fa fa-cog"></i> Current Settings:
                    </h5>
                    <div style="margin-bottom: 5px;">
                        <strong>School Time:</strong> ${currentSettings.school_start_time ? currentSettings.school_start_time.substring(0, 5) : '08:30'} - ${currentSettings.school_end_time ? currentSettings.school_end_time.substring(0, 5) : '14:00'}
                    </div>
                    <div style="margin-bottom: 5px;">
                        <strong>Period Duration:</strong> ${currentSettings.period_duration || 45} minutes
                    </div>
                    ${currentSettings.assembly_duration > 0 ? `
                        <div style="margin-bottom: 5px;">
                            <strong>Assembly:</strong> ${currentSettings.assembly_time ? currentSettings.assembly_time.substring(0, 5) : '08:15'} (${currentSettings.assembly_duration} min)
                        </div>
                    ` : ''}
                    <div style="margin-bottom: 5px;">
                        <strong>Lunch Break:</strong> After ${currentSettings.periods_before_lunch || 5} periods (${currentSettings.lunch_break_duration || 15} min)
                    </div>
                    <div style="margin-top: 10px; padding: 8px; background: #E3F2FD; border-radius: 3px;">
                        <i class="ace-icon fa fa-calculator blue"></i>
                        <strong>Estimated Periods:</strong> ~7 class periods
                    </div>
                </div>

                <div class="alert alert-success" style="font-size: 11px; margin-top: 15px; margin-bottom: 0;">
                    <i class="ace-icon fa fa-check-circle"></i>
                    <strong>Benefit:</strong> Define periods once, use everywhere! No need to create periods for each class separately.
                </div>
            </div>
        `,
        width: '600px',
        showCancelButton: true,
        confirmButtonText: '<i class="ace-icon fa fa-magic"></i> Generate Global Periods',
        cancelButtonText: '<i class="ace-icon fa fa-times"></i> Cancel',
        confirmButtonColor: '#87B87F'
    }).then((result) => {
        if (result.isConfirmed) {
            generatePeriods();
        }
    });
}

/**
 * Generate global periods (no class/section required)
 */
function generatePeriods() {
    $.ajax({
        url: 'index.php?r=academic/timetable',
        type: 'POST',
        data: {
            action: 'generate_timetable'
            // No class_id or section_id - periods are global
        },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Generated!',
                    html: `
                        <div style="text-align: center;">
                            <p>${response.message}</p>
                            <div style="margin-top: 15px; padding: 10px; background: #d4edda; border-radius: 4px;">
                                <i class="ace-icon fa fa-check-circle green"></i>
                                <strong>These periods are now available for all classes and sections!</strong>
                            </div>
                        </div>
                    `
                }).then(() => {
                    // Reload timetable if one is displayed
                    if (currentClassId) {
                        loadTimetable();
                    }
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    html: `<p>${response.message}</p>`,
                    confirmButtonText: 'OK'
                });
            }
        },
        error: function() {
            Swal.fire('Error', 'Failed to generate periods', 'error');
        }
    });
}

/**
 * Clear timetable confirmation
 */
function clearTimetableConfirm() {
    if (!currentClassId) {
        Swal.fire('Error', 'Please select a class first', 'warning');
        return;
    }

    Swal.fire({
        title: 'Clear Timetable?',
        text: 'This will remove all timetable entries and periods for the selected class/section.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e74c3c',
        confirmButtonText: 'Yes, Clear'
    }).then((result) => {
        if (result.isConfirmed) {
            clearTimetable();
        }
    });
}

/**
 * Clear timetable
 */
function clearTimetable() {
    $.ajax({
        url: 'index.php?r=academic/timetable',
        type: 'POST',
        data: {
            action: 'clear_timetable',
            class_id: currentClassId,
            section_id: currentSectionId || ''
        },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                Swal.fire('Cleared!', response.message, 'success').then(() => {
                    loadTimetable();
                });
            } else {
                Swal.fire('Error', response.message, 'error');
            }
        }
    });
}

/**
 * Show manage periods modal
 */
function showManagePeriodsModal() {
    $.ajax({
        url: 'index.php?r=academic/timetable&action=get_periods',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            const periods = response.success && response.data ? response.data : [];
            displayPeriodsModal(periods);
        }
    });
}

function displayPeriodsModal(periods) {
    let html = '<div style="max-height: 500px; overflow-y: auto; padding: 10px;">';

    if (periods.length === 0) {
        html +=
            '<div class="alert alert-warning center"><i class="ace-icon fa fa-exclamation-triangle"></i> No periods found. Please generate or configure periods.</div>';
    } else {
        html += '<div class="row">';

        periods.forEach(period => {
            const typeColor = period.period_type === 'class' ? 'success' : (period.period_type ===
                'lunch_break' ? 'warning' : 'info');
            const typeIcon = period.period_type === 'class' ? 'book' : (period.period_type === 'lunch_break' ?
                'coffee' : 'bell');

            html += `
                <div class="col-xs-12 col-sm-6 col-md-4" style="margin-bottom: 15px;">
                    <div class="widget-box transparent">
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
                                <div style="font-size: 12px; margin-bottom: 8px;">
                                    <i class="ace-icon fa fa-clock-o blue"></i>
                                    <strong>${period.start_time.substring(0, 5)} - ${period.end_time.substring(0, 5)}</strong>
                                </div>
                                <div style="margin-bottom: 8px;">
                                    <span class="label label-${typeColor}">${period.period_type}</span>
                                </div>
                                <div class="action-buttons">
                                    <button onclick="editPeriod(${period.id})" class="btn btn-xs btn-primary" title="Edit Period">
                                        <i class="ace-icon fa fa-pencil"></i> Edit
                                    </button>
                                    ${period.period_type === 'class' ? `
                                        <button onclick="deletePeriod(${period.id})" class="btn btn-xs btn-danger" title="Delete Period">
                                            <i class="ace-icon fa fa-trash-o"></i> Delete
                                        </button>
                                    ` : ''}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        });

        html += '</div>';
    }
    html += '</div>';

    html += `
        <div style="text-align: center; margin-top: 15px; padding-top: 15px; border-top: 1px solid #E3E3E3;">
            <button onclick="addNewPeriod()" class="btn btn-success">
                <i class="ace-icon fa fa-plus bigger-110"></i> Add New Period
            </button>
        </div>
    `;

    Swal.fire({
        title: '<i class="ace-icon fa fa-clock-o blue"></i> Manage Time Periods',
        html: html,
        width: '900px',
        showCloseButton: true,
        showConfirmButton: false
    });
}

/**
 * Show settings modal
 */
function showSettingsModal() {
    $.ajax({
        url: 'index.php?r=academic/timetable&action=get_settings',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            const settings = response.success && response.data ? response.data : {};
            displaySettingsModal(settings);
        }
    });
}

function displaySettingsModal(settings) {
    // Calculate total periods
    const calcTotalPeriods = () => {
        const start = $('#settings_start').val() || '08:30';
        const end = $('#settings_end').val() || '14:00';
        const duration = parseInt($('#settings_duration').val()) || 45;
        const assemblyDur = parseInt($('#settings_assembly_duration').val()) || 0;
        const lunchDur = parseInt($('#settings_lunch_duration').val()) || 0;

        const startTime = new Date('2000-01-01 ' + start);
        const endTime = new Date('2000-01-01 ' + end);
        const totalMinutes = (endTime - startTime) / 1000 / 60;
        const availableMinutes = totalMinutes - assemblyDur - lunchDur;
        const totalPeriods = Math.floor(availableMinutes / duration);

        const breaksCount = (assemblyDur > 0 ? 1 : 0) + (lunchDur > 0 ? 1 : 0);

        $('#calculated_periods').text(totalPeriods > 0 ? totalPeriods : 0);
        $('#calculated_breaks').text(breaksCount);
        $('#calculated_total_slots').text((totalPeriods > 0 ? totalPeriods : 0) + breaksCount);
    };

    Swal.fire({
        title: '<i class="ace-icon fa fa-cog blue"></i> Timetable Settings',
        html: `
            <div style="text-align: left;">
                <div class="alert alert-info" style="font-size: 11px; margin-bottom: 15px;">
                    <i class="ace-icon fa fa-info-circle"></i> Configure global timetable settings for the school
                </div>

                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label><i class="ace-icon fa fa-calendar"></i> Days Per Week <span class="red">*</span></label>
                            <select id="settings_days" class="form-control">
                                <option value="5" ${settings.days_per_week == 5 ? 'selected' : ''}>5 Days (Mon-Fri)</option>
                                <option value="6" ${settings.days_per_week == 6 || !settings.days_per_week ? 'selected' : ''}>6 Days (Mon-Sat)</option>
                                <option value="7" ${settings.days_per_week == 7 ? 'selected' : ''}>7 Days</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label><i class="ace-icon fa fa-clock-o"></i> Period Duration (min) <span class="red">*</span></label>
                            <input type="number" id="settings_duration" class="form-control" value="${settings.period_duration || 45}" min="30" max="90" onchange="calcTotalPeriods()">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label><i class="ace-icon fa fa-sign-in"></i> School Start Time <span class="red">*</span></label>
                            <input type="time" id="settings_start" class="form-control" value="${settings.school_start_time ? settings.school_start_time.substring(0, 5) : '08:30'}" onchange="calcTotalPeriods()">
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label><i class="ace-icon fa fa-sign-out"></i> School End Time <span class="red">*</span></label>
                            <input type="time" id="settings_end" class="form-control" value="${settings.school_end_time ? settings.school_end_time.substring(0, 5) : '14:00'}" onchange="calcTotalPeriods()">
                        </div>
                    </div>
                </div>

                <hr style="margin: 15px 0; border-top: 2px solid #E3E3E3;">
                <h5 style="color: #478FCA; font-size: 13px; margin-bottom: 12px;">
                    <i class="ace-icon fa fa-coffee"></i> Breaks Configuration
                </h5>

                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label><i class="ace-icon fa fa-bell"></i> Assembly Time</label>
                            <input type="time" id="settings_assembly_time" class="form-control" value="${settings.assembly_time ? settings.assembly_time.substring(0, 5) : '08:15'}" onchange="calcTotalPeriods()">
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>Assembly Duration (min)</label>
                            <input type="number" id="settings_assembly_duration" class="form-control" value="${settings.assembly_duration || 0}" min="0" onchange="calcTotalPeriods()">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label><i class="ace-icon fa fa-cutlery"></i> Lunch Break Time</label>
                            <input type="time" id="settings_lunch" class="form-control" value="${settings.lunch_break_time ? settings.lunch_break_time.substring(0, 5) : '13:15'}" onchange="calcTotalPeriods()">
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>Lunch Duration (min)</label>
                            <input type="number" id="settings_lunch_duration" class="form-control" value="${settings.lunch_break_duration || 15}" min="0" onchange="calcTotalPeriods()">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label><i class="ace-icon fa fa-list-ol"></i> Periods Before Lunch <span class="red">*</span></label>
                    <input type="number" id="settings_periods_before_lunch" class="form-control" value="${settings.periods_before_lunch || 5}" min="1" max="10">
                </div>

                <div class="alert alert-success" style="font-size: 12px; margin-top: 15px; margin-bottom: 0;">
                    <div style="display: flex; justify-content: space-around; align-items: center; flex-wrap: wrap;">
                        <div style="text-align: center; margin: 5px 10px;">
                            <i class="ace-icon fa fa-book"></i>
                            <div style="font-size: 18px; font-weight: bold; color: #478FCA;">
                                <span id="calculated_periods">7</span>
                            </div>
                            <div style="font-size: 10px; color: #888;">Class Periods</div>
                        </div>
                        <div style="text-align: center; margin: 5px 10px;">
                            <i class="ace-icon fa fa-coffee"></i>
                            <div style="font-size: 18px; font-weight: bold; color: #f39c12;">
                                <span id="calculated_breaks">1</span>
                            </div>
                            <div style="font-size: 10px; color: #888;">Breaks</div>
                        </div>
                        <div style="text-align: center; margin: 5px 10px;">
                            <i class="ace-icon fa fa-th"></i>
                            <div style="font-size: 18px; font-weight: bold; color: #87B87F;">
                                <span id="calculated_total_slots">8</span>
                            </div>
                            <div style="font-size: 10px; color: #888;">Total Slots</div>
                        </div>
                    </div>
                </div>
            </div>
        `,
        width: '700px',
        showCancelButton: true,
        confirmButtonText: '<i class="ace-icon fa fa-save"></i> Save Settings',
        cancelButtonText: '<i class="ace-icon fa fa-times"></i> Cancel',
        confirmButtonColor: '#478FCA',
        didOpen: () => {
            calcTotalPeriods();
        },
        preConfirm: () => {
            return {
                action: 'save_settings',
                class_id: '',
                section_id: '',
                days_per_week: $('#settings_days').val(),
                school_start_time: $('#settings_start').val(),
                school_end_time: $('#settings_end').val(),
                period_duration: $('#settings_duration').val(),
                assembly_time: $('#settings_assembly_time').val(),
                assembly_duration: $('#settings_assembly_duration').val(),
                lunch_break_time: $('#settings_lunch').val(),
                lunch_break_duration: $('#settings_lunch_duration').val(),
                periods_before_lunch: $('#settings_periods_before_lunch').val()
            };
        }
    }).then((result) => {
        if (result.isConfirmed && result.value) {
            saveSettings(result.value);
        }
    });

    // Make calcTotalPeriods available globally in the modal context
    window.calcTotalPeriods = calcTotalPeriods;
}

function saveSettings(data) {
    $.ajax({
        url: 'index.php?r=academic/timetable',
        type: 'POST',
        data: data,
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Settings Saved!',
                    text: response.message
                }).then(() => {
                    // Reload settings to update days display
                    loadSettings();
                    // Reload timetable if one is currently displayed
                    if (currentClassId) {
                        loadTimetable();
                    }
                });
            } else {
                Swal.fire('Error', response.message, 'error');
            }
        }
    });
}

/**
 * Show edit period modal
 */
function showEditPeriodModal(period) {
    Swal.fire({
        title: '<i class="ace-icon fa fa-pencil blue"></i> Edit Time Period',
        html: `
            <div style="text-align: left;">
                <div class="form-group">
                    <label>Period Name <span class="red">*</span></label>
                    <input type="text" id="edit_period_name" class="form-control" value="${period.period_name}">
                </div>
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>Start Time <span class="red">*</span></label>
                            <input type="time" id="edit_period_start" class="form-control" value="${period.start_time.substring(0, 5)}">
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>End Time <span class="red">*</span></label>
                            <input type="time" id="edit_period_end" class="form-control" value="${period.end_time.substring(0, 5)}">
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Period Order <span class="red">*</span></label>
                    <input type="number" id="edit_period_order" class="form-control" value="${period.period_order}" min="1">
                </div>
            </div>
        `,
        width: '500px',
        showCancelButton: true,
        confirmButtonText: '<i class="ace-icon fa fa-save"></i> Update',
        confirmButtonColor: '#478FCA',
        preConfirm: () => {
            return {
                action: 'save_period',
                period_id: period.id,
                period_name: $('#edit_period_name').val(),
                start_time: $('#edit_period_start').val(),
                end_time: $('#edit_period_end').val(),
                period_order: $('#edit_period_order').val(),
                period_type: period.period_type,
                class_id: period.class_id || '',
                section_id: period.section_id || ''
            };
        }
    }).then((result) => {
        if (result.isConfirmed && result.value) {
            savePeriodUpdate(result.value);
        }
    });
}

/**
 * Save period update
 */
function savePeriodUpdate(data) {
    $.ajax({
        url: 'index.php?r=academic/timetable',
        type: 'POST',
        data: data,
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Updated!',
                    text: response.message,
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    loadTimetable();
                });
            } else {
                Swal.fire('Error', response.message, 'error');
            }
        }
    });
}

/**
 * Delete period
 */
function deletePeriod(periodId) {
    Swal.fire({
        title: 'Delete Period?',
        text: 'This will remove the period and all its timetable entries.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d15b47',
        confirmButtonText: '<i class="ace-icon fa fa-trash-o"></i> Yes, Delete'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: 'index.php?r=academic/timetable',
                type: 'POST',
                data: {
                    action: 'delete_period',
                    period_id: periodId
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire('Deleted!', response.message, 'success').then(() => {
                            loadTimetable();
                        });
                    } else {
                        Swal.fire('Error', response.message, 'error');
                    }
                }
            });
        }
    });
}

/**
 * Show Magic Timetable
 */
function showMagicTimetable() {
    Swal.fire({
        title: '✨ Magic Timetable',
        text: 'This feature will intelligently generate timetables for all classes with optimal teacher allocation.',
        icon: 'info',
        showCancelButton: true,
        confirmButtonText: '<i class="fa fa-magic"></i> Generate',
        confirmButtonColor: '#9b59b6'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire('Coming Soon!', 'Magic Timetable generation is being processed...', 'info');
        }
    });
}

/**
 * Update period context when period is selected in modal
 */
function updatePeriodContext() {
    const periodId = $('#entry_period').val();
    $('#entry_period_context').val(periodId);

    // Get first selected day (or first day if none selected)
    let firstDay = null;
    $('.day-checkbox:checked').first().each(function() {
        firstDay = $(this).val();
    });

    if (!firstDay) {
        firstDay = 1; // Default to Monday
    }

    $('#entry_day_context').val(firstDay);

    // Reload teachers if subject is already selected
    const subjectId = $('#entry_subject').val();
    if (subjectId) {
        loadTeachersForSubject(subjectId, null, firstDay, periodId);
    }
}

/**
 * Load teachers from modal - handles day/period context
 */
function loadTeachersForSubjectFromModal() {
    const subjectId = $('#entry_subject').val();

    // Get period from dropdown
    const periodId = $('#entry_period').val();

    // Get first selected day (or first day if none selected)
    let firstDay = null;
    $('.day-checkbox:checked').first().each(function() {
        firstDay = $(this).val();
    });

    if (!firstDay) {
        firstDay = 1; // Default to Monday
    }

    // Update context
    $('#entry_day_context').val(firstDay);
    $('#entry_period_context').val(periodId);

    // Load teachers with conflict detection
    loadTeachersForSubject(subjectId, null, firstDay, periodId);
}

console.log('✅ Timetable Management Ready!');
</script>