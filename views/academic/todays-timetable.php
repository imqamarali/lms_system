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
        cursor: pointer;
    }

    .slot-filled:hover {
        background-color: #E1E9F2;
        border-left-width: 4px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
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

    /* Today Badge */
    .today-badge {
        display: inline-block;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: #FFF;
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
        margin-left: 10px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }

    /* Drag and Drop Styles */
    .draggable-slot {
        cursor: move;
        position: relative;
    }

    .draggable-slot:hover {
        transform: scale(1.02);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    }

    .dragging {
        opacity: 0.5;
        border: 2px dashed #478FCA !important;
    }

    .drag-over-valid {
        background-color: #d4edda !important;
        border: 2px solid #28a745 !important;
        box-shadow: 0 0 10px rgba(40, 167, 69, 0.3);
    }

    .drag-over-invalid {
        background-color: #f8d7da !important;
        border: 2px solid #dc3545 !important;
        box-shadow: 0 0 10px rgba(220, 53, 69, 0.3);
    }

    .drag-over-checking {
        background-color: #fff3cd !important;
        border: 2px solid #ffc107 !important;
        box-shadow: 0 0 10px rgba(255, 193, 7, 0.3);
        position: relative;
    }

    .drag-over-checking::after {
        content: "⏳ Checking...";
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        font-size: 10px;
        color: #856404;
        font-weight: bold;
        z-index: 100;
    }

    .drag-handle {
        position: absolute;
        top: 4px;
        right: 4px;
        background: rgba(71, 143, 202, 0.2);
        border-radius: 3px;
        padding: 2px 6px;
        font-size: 10px;
        color: #478FCA;
        display: none;
    }

    .draggable-slot:hover .drag-handle {
        display: block;
    }
</style>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb" style="margin: 0;">
                <li><i class="ace-icon fa fa-home home-icon"></i> <a href="index.php">Home</a></li>
                <li><a href="index.php?r=academic/dashboard">Academic</a></li>
                <li><a href="index.php?r=academic/timetable">Timetable</a></li>
                <li class="active">Today's Timetable</li>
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
                <button type="button" class="btn btn-white btn-success btn-sm" onclick="loadTodaysTimetable()">
                    <i class="ace-icon fa fa-refresh bigger-110"></i>
                    Refresh
                </button>
            </div>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-xs-12">
                    <!-- Drag & Drop Info -->
                    <div class="alert alert-info" style="margin-bottom: 10px; font-size: 11px;">
                        <i class="ace-icon fa fa-info-circle"></i>
                        <strong>Tip:</strong> Drag and drop period slots to rearrange them within the same
                        class-section.
                        Hover over a slot to see the drag handle.
                        <span style="color: #28a745; margin-left: 10px;">
                            <i class="ace-icon fa fa-check"></i> Green = Valid (no conflicts)
                        </span>
                        <span style="color: #ffc107; margin-left: 10px;">
                            <i class="ace-icon fa fa-clock-o"></i> Yellow = Checking conflicts...
                        </span>
                        <span style="color: #dc3545; margin-left: 10px;">
                            <i class="ace-icon fa fa-times"></i> Red = Invalid (conflict or wrong class/section)
                        </span>
                        <div style="margin-top: 5px; font-size: 10px; color: #666;">
                            <i class="ace-icon fa fa-shield"></i> The system automatically detects teacher conflicts
                            across all sections when you drag a period.
                        </div>
                    </div>
                    <!-- Today's Timetable Widget -->
                    <div class="widget-box">
                        <div class="widget-header widget-header-blue widget-header-flat">
                            <h4 class="widget-title lighter">
                                <i class="ace-icon fa fa-calendar-check-o"></i>
                                Today's Timetable

                            </h4>
                            <div class="widget-toolbar">
                                <span class="label label-info"><?= htmlspecialchars($sessionName) ?></span>
                            </div>
                            <div class="widget-toolbar no-print" id="report_stats_header" style="display: none;">
                                <span style="font-size: 11px;  margin: 0 8px;">
                                    <i class="ace-icon fa fa-building"></i> <span id="stat_classes">0</span> Classes
                                </span>
                                <span style="font-size: 11px;  margin: 0 8px;">
                                    <i class="ace-icon fa fa-th"></i> <span id="stat_sections">0</span> Sections
                                </span>
                                <span style="font-size: 11px;  margin: 0 8px;">
                                    <i class="ace-icon fa fa-check-circle"></i> <span id="stat_total">0</span> Periods
                                </span>
                            </div>
                            <div class="widget-toolbar no-print">
                                <a href="javascript:void(0)" onclick="window.print()">
                                    <i class="ace-icon fa fa-print bigger-120"></i>
                                </a>
                            </div>
                            <div class="widget-toolbar no-print">
                                <i class="ace-icon fa fa-sun-o"></i> <?= $todayName ?>, <?= date('d M Y') ?>
                            </div>
                        </div>

                        <div class="widget-body">
                            <div class="widget-main no-padding">
                                <div id="report_display">
                                    <div class="loading-spinner"></div>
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
    const TODAY_DAY_OF_WEEK = <?= $todayDayOfWeek ?>;
    const TODAY_NAME = '<?= $todayName ?>';

    // Global variable to store period details for drag-drop
    let periodDetails = {};

    console.log('📅 Today\'s Timetable Initialized - Day:', TODAY_NAME);

    // Auto-load on page load
    $(document).ready(function() {
        loadTodaysTimetable();
    });

    /**
     * Load today's timetable data
     */
    function loadTodaysTimetable() {
        // Show loading
        $('#report_display').html('<div class="loading-spinner"></div>');

        // Load data
        $.ajax({
            url: 'index.php?r=academic/todays-timetable&action=get_todays_timetable',
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    renderTodaysTimetable(response.data);
                } else {
                    $('#report_display').html(`
                    <div class="empty-message">
                        <i class="fa fa-exclamation-triangle"></i>
                        <h4>Error Loading Timetable</h4>
                        <p>${response.message}</p>
                    </div>
                `);
                }
            },
            error: function() {
                $('#report_display').html(`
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
     * Render today's timetable - Table/Grid view with Classes on left, Periods on top
     */
    function renderTodaysTimetable(data) {
        const groupedData = data.grouped_data;
        const totalAssignments = data.total_assignments;

        // Calculate total sections
        let totalSections = 0;
        groupedData.forEach(classData => {
            totalSections += Object.keys(classData.sections).length;
        });

        // Update header stats
        $('#stat_classes').text(groupedData.length);
        $('#stat_sections').text(totalSections);
        $('#stat_total').text(totalAssignments);
        $('#report_stats_header').show();

        let html = '';

        if (groupedData.length === 0) {
            html += `
            <div class="empty-message">
                <i class="ace-icon fa fa-calendar-times-o"></i>
                <h4>No Classes Scheduled for Today</h4>
                <p>There are no timetable entries for ${TODAY_NAME}.</p>
                <p style="font-size: 11px; color: #999;">This could be a holiday or the timetable hasn't been configured yet.</p>
            </div>
        `;
        } else {
            // First, collect all unique periods from all classes
            const allPeriods = new Set();
            periodDetails = {}; // Use global variable

            groupedData.forEach(classData => {
                Object.values(classData.sections).forEach(sectionData => {
                    sectionData.assignments.forEach(assignment => {
                        allPeriods.add(assignment.period_order);
                        if (!periodDetails[assignment.period_order]) {
                            periodDetails[assignment.period_order] = {
                                period_name: assignment.period_name,
                                start_time: assignment.start_time,
                                end_time: assignment.end_time,
                                period_order: assignment.period_order
                            };
                        }
                    });
                });
            });

            // Sort periods
            const sortedPeriods = Array.from(allPeriods).sort((a, b) => a - b);

            // Build timetable matrix
            html += '<div style="overflow-x: auto; padding: 10px;">';
            html += '<table class="timetable-grid table-bordered">';

            // Header row with periods
            html += '<thead><tr>';
            html += '<th class="period-label" style="text-align: left;">Class / Section</th>';

            sortedPeriods.forEach(periodOrder => {
                const period = periodDetails[periodOrder];
                html += `
                <th style="min-width: 150px;">
                    <div style="font-weight: bold; margin-bottom: 3px;">${period.period_name}</div>
                    <div style="font-size: 10px; font-weight: normal; opacity: 0.9;">
                        ${period.start_time.substring(0, 5)} - ${period.end_time.substring(0, 5)}
                    </div>
                </th>
            `;
            });

            html += '</tr></thead><tbody>';

            // Render rows for each class and section
            groupedData.forEach(classData => {
                const sections = Object.values(classData.sections);

                sections.forEach((sectionData, sectionIndex) => {
                    html += '<tr>';

                    // Class/Section name column
                    html += `
                    <td class="period-label" style="text-align: left; vertical-align: top;">
                        <div style="font-weight: bold; color: #478FCA; margin-bottom: 3px;">
                            <i class="ace-icon fa fa-building"></i> ${classData.class_name}
                        </div>
                        <div style="font-size: 11px; color: #87B87F;">
                            <i class="ace-icon fa fa-th"></i> ${sectionData.section_name}
                        </div>
                    </td>
                `;

                    // Create a lookup for this section's assignments by period_order
                    // Handle multiple assignments per period (shouldn't happen but check for data integrity)
                    const periodLookup = {};
                    sectionData.assignments.forEach(assignment => {
                        if (!periodLookup[assignment.period_order]) {
                            periodLookup[assignment.period_order] = [];
                        }
                        periodLookup[assignment.period_order].push(assignment);
                    });

                    // Render cells for each period
                    sortedPeriods.forEach(periodOrder => {
                        const assignments = periodLookup[periodOrder];
                        const period = periodDetails[
                            periodOrder]; // Get period details for this period

                        if (assignments && assignments.length > 0) {
                            // Check for duplicate entries (data integrity issue)
                            if (assignments.length > 1) {
                                console.error(
                                    'Data Integrity Error: Multiple entries for same slot:', {
                                        class: classData.class_name,
                                        section: sectionData.section_name,
                                        period_order: periodOrder,
                                        entries: assignments
                                    });

                                // Show error in the cell
                                html += `
                                <td class="timetable-cell" 
                                    data-class-id="${classData.class_id}"
                                    data-section-id="${sectionData.section_id || ''}"
                                    data-section-name="${sectionData.section_name}"
                                    data-period-order="${periodOrder}">
                                    <div class="slot-filled" style="min-height: 70px; text-align: left; background-color: #fff3cd; border-left: 3px solid #dc3545;">
                                        <div style="color: #dc3545; font-weight: bold; font-size: 11px; margin-bottom: 5px;">
                                            <i class="ace-icon fa fa-exclamation-triangle"></i> DATA ERROR: ${assignments.length} Duplicate Entries!
                                        </div>
                                        ${assignments.map(a => `
                                            <div style="font-size: 10px; padding: 3px 0; border-top: 1px solid #ddd;">
                                                <strong>${a.subject_name}</strong><br>
                                                ${a.teacher_name} (ID: ${a.id})
                                            </div>
                                        `).join('')}
                                        <div style="margin-top: 5px; font-size: 9px; color: #666;">
                                            Please contact administrator to fix duplicate entries
                                        </div>
                                    </div>
                                </td>
                            `;
                            } else {
                                const assignment = assignments[0];
                                // Escape strings for JavaScript to prevent injection
                                const escapedSubject = (assignment.subject_name || '').replace(/'/g,
                                    "\\'").replace(/"/g, '\\"');
                                const escapedTeacher = (assignment.teacher_name || '').replace(/'/g,
                                    "\\'").replace(/"/g, '\\"');
                                const escapedPeriodName = (period.period_name || '').replace(/'/g,
                                    "\\'").replace(/"/g, '\\"');

                                // Filled slot - Draggable
                                html += `
                            <td class="timetable-cell" 
                                data-class-id="${classData.class_id}"
                                data-section-id="${sectionData.section_id || ''}"
                                data-section-name="${sectionData.section_name}"
                                data-period-order="${periodOrder}">
                                <div class="slot-filled draggable-slot" 
                                    draggable="true"
                                    data-entry-id="${assignment.id}"
                                    data-class-id="${classData.class_id}"
                                    data-section-id="${sectionData.section_id || ''}"
                                    data-period-order="${periodOrder}"
                                    data-subject="${assignment.subject_name}"
                                    data-teacher="${assignment.teacher_name}"
                                    onclick="viewClassDetails(${classData.class_id}, ${sectionData.section_id || 'null'}, ${assignment.id}, '${escapedSubject}', '${escapedTeacher}', '${escapedPeriodName}', '${period.start_time || ''}', '${period.end_time || ''}', ${TODAY_DAY_OF_WEEK})"
                                    style="min-height: 70px; text-align: left;">
                                    <div class="drag-handle">
                                        <i class="ace-icon fa fa-arrows"></i> Drag
                                    </div>
                                    <div class="slot-subject">
                                        <i class="ace-icon fa fa-book"></i> ${assignment.subject_name}
                                    </div>
                                    <div class="slot-teacher">
                                        <i class="ace-icon fa fa-user"></i> ${assignment.teacher_name}
                                    </div>
                                    ${assignment.room_number ? `
                                        <div style="font-size: 10px; color: #f39c12; margin-top: 3px;">
                                            <i class="ace-icon fa fa-map-marker"></i> ${assignment.room_number}
                                        </div>
                                    ` : ''}
                                    <div style="font-size: 9px; color: #999; margin-top: 5px; border-top: 1px solid #ddd; padding-top: 4px;">
                                        <i class="ace-icon fa fa-hand-pointer-o"></i> Click to view details
                                    </div>
                                </div>
                            </td>
                        `;
                            }
                        } else {
                            // Empty slot - Can be drop target but not draggable
                            html += `
                            <td class="timetable-cell" 
                                data-class-id="${classData.class_id}"
                                data-section-id="${sectionData.section_id || ''}"
                                data-section-name="${sectionData.section_name}"
                                data-period-order="${periodOrder}">
                                <div class="slot-empty" style="min-height: 70px; padding: 20px 8px;">
                                    <i class="ace-icon fa fa-minus"></i>
                                </div>
                            </td>
                        `;
                        }
                    });

                    html += '</tr>';
                });
            });

            html += '</tbody></table></div>';
        }

        $('#report_display').html(html);

        // Initialize drag and drop after rendering
        initializeDragAndDrop();
    }

    /**
     * Initialize drag and drop functionality
     */
    function initializeDragAndDrop() {
        let draggedElement = null;
        let draggedData = null;
        let conflictCache = {}; // Cache conflict checks: key = "entryId_periodOrder"

        // Prevent click when dragging
        let isDragging = false;

        // Drag start event
        $(document).on('dragstart', '.draggable-slot', function(e) {
            isDragging = true;
            draggedElement = this;
            draggedData = {
                entryId: $(this).data('entry-id'),
                classId: $(this).data('class-id'),
                sectionId: $(this).data('section-id'),
                periodOrder: $(this).data('period-order'),
                subject: $(this).data('subject'),
                teacher: $(this).data('teacher')
            };

            $(this).addClass('dragging');
            e.originalEvent.dataTransfer.effectAllowed = 'move';
            e.originalEvent.dataTransfer.setData('text/html', this.innerHTML);

            // Clear conflict cache when starting a new drag
            conflictCache = {};

            console.log('Drag started:', draggedData);
        });

        // Drag end event
        $(document).on('dragend', '.draggable-slot', function(e) {
            $(this).removeClass('dragging');
            $('.timetable-cell').removeClass('drag-over-valid drag-over-invalid drag-over-checking');
            conflictCache = {}; // Clear cache

            // Reset dragging flag after a short delay
            setTimeout(function() {
                isDragging = false;
            }, 100);
        });

        // Drag over event (on cells) - Check conflicts in real-time
        $(document).on('dragover', '.timetable-cell', function(e) {
            if (e.preventDefault) {
                e.preventDefault();
            }

            if (!draggedData) {
                return false;
            }

            const targetCell = $(this);
            const targetClassId = targetCell.data('class-id');
            const targetSectionId = targetCell.data('section-id') || '';
            const targetPeriodOrder = targetCell.data('period-order');

            // First check: Same class and section (basic validation)
            const isSameClassSection = (
                String(draggedData.classId) === String(targetClassId) &&
                String(draggedData.sectionId) === String(targetSectionId) &&
                draggedData.periodOrder !== targetPeriodOrder
            );

            if (!isSameClassSection) {
                // Remove previous classes
                $('.timetable-cell').removeClass('drag-over-valid drag-over-invalid drag-over-checking');
                targetCell.addClass('drag-over-invalid');
                e.originalEvent.dataTransfer.dropEffect = 'none';
                return false;
            }

            // Check cache first
            const cacheKey = `${draggedData.entryId}_${targetPeriodOrder}`;

            if (conflictCache[cacheKey] !== undefined) {
                // Use cached result
                const hasConflict = conflictCache[cacheKey];
                $('.timetable-cell').removeClass('drag-over-valid drag-over-invalid drag-over-checking');

                if (hasConflict) {
                    targetCell.addClass('drag-over-invalid');
                    e.originalEvent.dataTransfer.dropEffect = 'none';
                } else {
                    targetCell.addClass('drag-over-valid');
                    e.originalEvent.dataTransfer.dropEffect = 'move';
                }
            } else {
                // Show checking state
                targetCell.addClass('drag-over-checking');
                e.originalEvent.dataTransfer.dropEffect = 'move';

                // Check conflicts via AJAX
                $.ajax({
                    url: 'index.php?r=academic/todays-timetable',
                    type: 'GET',
                    data: {
                        action: 'check_drag_conflicts',
                        source_entry_id: draggedData.entryId,
                        target_period_order: targetPeriodOrder
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            const hasConflict = response.has_conflicts;
                            conflictCache[cacheKey] = hasConflict;

                            // Update visual feedback
                            targetCell.removeClass('drag-over-checking');

                            if (hasConflict) {
                                targetCell.addClass('drag-over-invalid');
                                e.originalEvent.dataTransfer.dropEffect = 'none';
                            } else {
                                targetCell.addClass('drag-over-valid');
                                e.originalEvent.dataTransfer.dropEffect = 'move';
                            }
                        } else {
                            // On error, assume invalid
                            conflictCache[cacheKey] = true;
                            targetCell.removeClass('drag-over-checking').addClass(
                                'drag-over-invalid');
                            e.originalEvent.dataTransfer.dropEffect = 'none';
                        }
                    },
                    error: function() {
                        // On error, assume invalid
                        conflictCache[cacheKey] = true;
                        targetCell.removeClass('drag-over-checking').addClass('drag-over-invalid');
                        e.originalEvent.dataTransfer.dropEffect = 'none';
                    }
                });
            }

            return false;
        });

        // Drag leave event
        $(document).on('dragleave', '.timetable-cell', function(e) {
            // Only remove classes if not dragging over a child element
            const relatedTarget = e.relatedTarget || e.toElement;
            if (!$(this).find(relatedTarget).length) {
                $(this).removeClass('drag-over-valid drag-over-invalid drag-over-checking');
            }
        });

        // Drop event
        $(document).on('drop', '.timetable-cell', function(e) {
            if (e.stopPropagation) {
                e.stopPropagation();
            }
            if (e.preventDefault) {
                e.preventDefault();
            }

            const targetCell = $(this);
            const targetClassId = targetCell.data('class-id');
            const targetSectionId = targetCell.data('section-id') || '';
            const targetPeriodOrder = targetCell.data('period-order');

            // Validate drop - Check same class/section
            const isSameClassSection = (
                draggedData &&
                String(draggedData.classId) === String(targetClassId) &&
                String(draggedData.sectionId) === String(targetSectionId) &&
                draggedData.periodOrder !== targetPeriodOrder
            );

            if (!isSameClassSection) {
                // Clean up visual feedback
                $('.timetable-cell').removeClass('drag-over-valid drag-over-invalid drag-over-checking');
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid Move',
                    text: 'You can only move periods within the same class and section!',
                    timer: 2000,
                    showConfirmButton: false
                });
                return false;
            }

            // Clean up visual feedback
            $('.timetable-cell').removeClass('drag-over-valid drag-over-invalid drag-over-checking');

            // Check conflicts before allowing drop
            const cacheKey = `${draggedData.entryId}_${targetPeriodOrder}`;
            let hasConflict = conflictCache[cacheKey];

            // If not in cache, check now
            if (hasConflict === undefined) {
                // Show loading
                Swal.fire({
                    title: '<i class="ace-icon fa fa-spinner fa-spin"></i> Checking Conflicts...',
                    text: 'Validating move...',
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Make blocking AJAX call
                let conflictResponse = null;
                $.ajax({
                    url: 'index.php?r=academic/todays-timetable',
                    type: 'GET',
                    async: false, // Blocking call
                    data: {
                        action: 'check_drag_conflicts',
                        source_entry_id: draggedData.entryId,
                        target_period_order: targetPeriodOrder
                    },
                    dataType: 'json',
                    success: function(response) {
                        conflictResponse = response;
                    },
                    error: function() {
                        conflictResponse = {
                            success: false,
                            has_conflicts: true
                        };
                    }
                });

                Swal.close();

                if (conflictResponse && conflictResponse.success) {
                    hasConflict = conflictResponse.has_conflicts;
                    conflictCache[cacheKey] = hasConflict;
                } else {
                    hasConflict = true; // Assume conflict on error
                    conflictCache[cacheKey] = true;
                }
            }

            // Check if target cell has an entry (for swapping)
            const targetHasEntry = targetCell.find('.draggable-slot').length > 0;
            const targetEntryId = targetHasEntry ? targetCell.find('.draggable-slot').data('entry-id') : null;
            const targetPeriodName = periodDetails[targetPeriodOrder].period_name;
            const sourcePeriodName = periodDetails[draggedData.periodOrder].period_name;

            // If conflict detected, show warning and ask for confirmation
            if (hasConflict) {
                Swal.fire({
                    icon: 'warning',
                    title: '⚠️ Conflict Detected',
                    html: `
                    <div style="text-align: left;">
                        <p style="color: #d15b47; font-weight: bold;">This move would cause a teacher conflict!</p>
                        <p style="font-size: 12px; margin-top: 10px;">A teacher is already assigned to another class at this time slot.</p>
                        <div style="background: #fff3cd; padding: 10px; border-radius: 4px; margin-top: 10px; border-left: 3px solid #f39c12;">
                            <i class="fa fa-info-circle" style="color: #f39c12;"></i>
                            <strong>Note:</strong> This may cause scheduling issues. Do you want to proceed anyway?
                        </div>
                    </div>
                `,
                    showCancelButton: true,
                    confirmButtonColor: '#f39c12',
                    confirmButtonText: '<i class="ace-icon fa fa-exclamation-triangle"></i> Proceed Anyway',
                    cancelButtonText: '<i class="ace-icon fa fa-times"></i> Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Proceed with move/swap confirmation
                        proceedWithMoveOrSwap();
                    }
                });
            } else {
                // No conflict - proceed with normal confirmation
                proceedWithMoveOrSwap();
            }

            // Helper function to proceed with move/swap
            function proceedWithMoveOrSwap() {
                let confirmMessage =
                    `Move ${draggedData.subject} from ${sourcePeriodName} to ${targetPeriodName}?`;
                if (targetHasEntry) {
                    const targetSubject = targetCell.find('.draggable-slot').data('subject');
                    confirmMessage =
                        `Swap ${draggedData.subject} (${sourcePeriodName}) with ${targetSubject} (${targetPeriodName})?`;
                }

                Swal.fire({
                    title: targetHasEntry ? 'Swap Periods?' : 'Move Period?',
                    text: confirmMessage,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#478FCA',
                    confirmButtonText: `<i class="ace-icon fa fa-exchange"></i> ${targetHasEntry ? 'Swap' : 'Move'}`,
                    cancelButtonText: '<i class="ace-icon fa fa-times"></i> Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Perform the swap/move
                        swapPeriods(
                            draggedData.entryId,
                            targetEntryId,
                            targetPeriodOrder,
                            draggedData.classId,
                            draggedData.sectionId
                        );
                    }
                });
            }

            return false;
        });
    }

    /**
     * Swap or move periods
     */
    function swapPeriods(sourceEntryId, targetEntryId, targetPeriodOrder, classId, sectionId) {
        Swal.fire({
            title: '<i class="ace-icon fa fa-spinner fa-spin"></i> Processing...',
            text: 'Updating timetable entries...',
            allowOutsideClick: false,
            showConfirmButton: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        $.ajax({
            url: 'index.php?r=academic/todays-timetable',
            type: 'POST',
            data: {
                action: 'swap_periods',
                source_entry_id: sourceEntryId,
                target_entry_id: targetEntryId,
                target_period_order: targetPeriodOrder,
                class_id: classId,
                section_id: sectionId || ''
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        // Reload the timetable
                        loadTodaysTimetable();
                    });
                } else {
                    Swal.fire('Error', response.message, 'error');
                }
            },
            error: function() {
                Swal.fire('Error', 'Failed to update timetable', 'error');
            }
        });
    }

    /**
     * View class details - POST request only for security
     * Now includes timetable context (period, subject, teacher, time)
     */
    function viewClassDetails(classId, sectionId, entryId, subjectName, teacherName, periodName, startTime, endTime,
        dayOfWeek) {
        // Check if element is being dragged
        if (event && event.target && $(event.target).closest('.dragging').length > 0) {
            return; // Don't navigate if dragging
        }

        // Prevent event propagation
        if (event && event.stopPropagation) {
            event.stopPropagation();
        }

        // Prevent default action
        if (event && event.preventDefault) {
            event.preventDefault();
        }

        // Small delay to distinguish click from drag
        setTimeout(function() {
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
        }, 50);
    }

    console.log('✅ Today\'s Timetable with Drag & Drop Ready!');
</script>