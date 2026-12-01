<?php

use yii\helpers\Html;

?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    /* Custom scrollbar for student list */
    .student-list-container::-webkit-scrollbar {
        width: 8px;
    }

    .student-list-container::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    .student-list-container::-webkit-scrollbar-thumb {
        background: #c9c9c9;
        border-radius: 10px;
    }

    .student-list-container::-webkit-scrollbar-thumb:hover {
        background: #999;
    }

    /* Info Cards - Compact */
    .info-card {
        background: linear-gradient(135deg, #EFF3F8 0%, #E8EDF2 100%);
        border-left: 3px solid #478FCA;
        padding: 8px 10px;
        border-radius: 3px;
        margin-bottom: 8px;
        transition: transform 0.2s;
    }

    .info-card:hover {
        transform: translateX(3px);
    }

    .info-card-title {
        font-size: 9px;
        color: #888;
        text-transform: uppercase;
        margin-bottom: 3px;
    }

    .info-card-value {
        font-size: 16px;
        font-weight: bold;
        color: #478FCA;
    }

    /* Student Item - Compact */
    .student-item {
        background: white;
        border: 1px solid #E3E3E3;
        border-radius: 3px;
        padding: 6px 8px;
        margin-bottom: 5px;
        transition: all 0.2s;
    }

    .student-item:hover {
        background: #F5F9FC;
        border-color: #478FCA;
        transform: translateX(2px);
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .student-avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 11px;
        float: left;
        margin-right: 8px;
    }

    .student-info {
        overflow: hidden;
    }

    .student-name {
        font-weight: bold;
        color: #333;
        font-size: 11px;
        margin-bottom: 1px;
    }

    .student-meta {
        font-size: 9px;
        color: #999;
    }

    /* Teacher Card */
    .teacher-card {
        background: white;
        border: 1px solid #E3E3E3;
        border-radius: 4px;
        padding: 12px;
        margin-bottom: 10px;
        transition: all 0.2s;
    }

    .teacher-card:hover {
        border-color: #87B87F;
        transform: translateX(3px);
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .teacher-card-name {
        font-weight: bold;
        color: #478FCA;
        margin-bottom: 4px;
        font-size: 13px;
    }

    .teacher-card-meta {
        font-size: 11px;
        color: #666;
    }

    /* Timetable Mini Grid - Compact */
    .mini-timetable {
        width: 100%;
        font-size: 9px;
    }

    .mini-timetable th {
        background-color: #EFF3F8;
        color: #478FCA;
        padding: 4px 3px;
        font-weight: bold;
        text-align: center;
        border: 1px solid #E3E3E3;
    }

    .mini-timetable td {
        border: 1px solid #E3E3E3;
        padding: 4px 3px;
        text-align: center;
        vertical-align: middle;
    }

    .mini-slot-filled {
        background-color: #EFF3F8;
        border-left: 2px solid #2283C5;
        padding: 3px;
        border-radius: 2px;
        font-size: 9px;
    }

    .mini-slot-empty {
        color: #C5D0DC;
        font-size: 9px;
    }

    /* Compact widget styling */
    .widget-main.padding-12 {
        padding: 8px !important;
    }

    .widget-main.padding-8 {
        padding: 6px !important;
    }

    .widget-box {
        margin-bottom: 12px;
    }

    /* Alert compact */
    .alert {
        padding: 8px 12px;
        margin-bottom: 10px;
    }

    /* File Card Styles */
    .file-card {
        background: white;
        border: 1px solid #E3E3E3;
        border-radius: 4px;
        padding: 10px;
        margin-bottom: 8px;
        transition: all 0.2s;
        display: flex;
        align-items: center;
    }

    .file-card:hover {
        border-color: #478FCA;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .file-icon {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 4px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 18px;
        margin-right: 12px;
    }

    .file-icon.pdf {
        background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
    }

    .file-icon.doc {
        background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
    }

    .file-icon.image {
        background: linear-gradient(135deg, #51cf66 0%, #2ecc71 100%);
    }

    .file-info {
        flex: 1;
    }

    .file-name {
        font-weight: bold;
        color: #333;
        font-size: 12px;
        margin-bottom: 3px;
    }

    .file-meta {
        font-size: 10px;
        color: #999;
    }

    .file-actions {
        display: flex;
        gap: 5px;
    }

    .resource-group {
        border: 1px solid #E5E7EB;
        border-radius: 5px;
        margin-bottom: 12px;
        background: #ffffff;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
    }

    .resource-group-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 10px;
        background: linear-gradient(90deg, rgba(71, 137, 202, 0.08), rgba(71, 137, 202, 0));
        border-bottom: 1px solid #E5E7EB;
        font-size: 11px;
        text-transform: uppercase;
        color: #0B4892;
        letter-spacing: 0.03em;
    }

    .resource-subject-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #F1F5F9;
        color: #0B4892;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 600;
    }

    .resource-group-body {
        padding: 10px;
        display: grid;
        gap: 10px;
    }

    .resource-slot-meta {
        font-size: 11px;
        color: #6B7280;
        margin-top: 4px;
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }

    .resource-empty-state {
        padding: 18px 0;
        text-align: center;
        color: #94A3B8;
        font-size: 12px;
    }

    /* Video Card Styles */
    .video-card {
        background: white;
        border: 1px solid #E3E3E3;
        border-radius: 4px;
        padding: 10px;
        margin-bottom: 8px;
        transition: all 0.2s;
    }

    .video-card:hover {
        border-color: #e74c3c;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .video-thumbnail {
        width: 100%;
        height: 100px;
        background: #EFF3F8;
        border-radius: 4px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 8px;
        position: relative;
        overflow: hidden;
    }

    .video-thumbnail i {
        font-size: 40px;
        color: #e74c3c;
    }

    .video-title {
        font-weight: bold;
        color: #333;
        font-size: 11px;
        margin-bottom: 4px;
    }

    .video-description {
        font-size: 10px;
        color: #666;
        margin-bottom: 6px;
    }

    .video-actions {
        display: flex;
        gap: 5px;
    }

    /* Attendance Spreadsheet Styles */
    .attendance-cell {
        transition: all 0.2s;
    }

    .attendance-cell:hover {
        background-color: #FFF9E6 !important;
        box-shadow: inset 0 0 0 2px #f39c12;
    }

    .attendance-cell .label {
        cursor: pointer;
        font-size: 11px;
        padding: 4px 8px;
        min-width: 25px;
        display: inline-block;
    }
</style>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Home</a>
                </li>
                <li><a href="index.php?r=academic/dashboard">Academic</a></li>
                <li class="active">Class Details</li>
            </ul>

            <div class="nav-search" id="nav-search">
                <a href="javascript:history.back()" class="btn btn-white btn-info btn-sm">
                    <i class="ace-icon fa fa-arrow-left"></i>
                    Back
                </a>
                <button type="button" class="btn btn-white btn-success btn-sm" onclick="viewWeeklyTimetable()">
                    <i class="ace-icon fa fa-calendar"></i>
                    View Weekly Timetable
                </button>
                <button type="button" class="btn btn-white btn-primary btn-sm" onclick="window.print()">
                    <i class="ace-icon fa fa-print"></i>
                    Print
                </button>
            </div>
        </div>

        <div class="page-content">
            <?php if (!empty($timetableContext['subject'])): ?>
                <!-- Timetable Context Alert -->
                <div class="alert alert-success" style="margin-bottom: 15px; border-left: 4px solid #87B87F;">
                    <button type="button" class="close" data-dismiss="alert">
                        <i class="ace-icon fa fa-times"></i>
                    </button>
                    <div style="display: flex; align-items: center; gap: 15px; flex-wrap: wrap;">
                        <div style="flex-shrink: 0;">
                            <i class="ace-icon fa fa-info-circle bigger-130"></i>
                            <strong>Viewing from Timetable:</strong>
                        </div>
                        <div style="display: flex; gap: 12px; flex-wrap: wrap; flex: 1;">
                            <span
                                style="background: #478FCA; color: white; padding: 4px 10px; border-radius: 3px; font-size: 11px;">
                                <i class="fa fa-book"></i>
                                <strong><?= htmlspecialchars($timetableContext['subject']) ?></strong>
                            </span>
                            <span
                                style="background: #87B87F; color: white; padding: 4px 10px; border-radius: 3px; font-size: 11px;">
                                <i class="fa fa-user"></i> <?= htmlspecialchars($timetableContext['teacher']) ?>
                            </span>
                            <span
                                style="background: #f39c12; color: white; padding: 4px 10px; border-radius: 3px; font-size: 11px;">
                                <i class="fa fa-clock-o"></i> <?= htmlspecialchars($timetableContext['period']) ?>
                                (<?= substr($timetableContext['start_time'], 0, 5) ?> -
                                <?= substr($timetableContext['end_time'], 0, 5) ?>)
                            </span>
                            <span
                                style="background: #e74c3c; color: white; padding: 4px 10px; border-radius: 3px; font-size: 11px;">
                                <i class="fa fa-calendar"></i>
                                <?php
                                $dayNames = ['', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                                echo $dayNames[$timetableContext['day']] ?? 'Day ' . $timetableContext['day'];
                                ?>
                            </span>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <div class="row">
                <!-- Main Content (Left Side - 8 columns) -->
                <div class="col-xs-12 col-md-8">
                    <!-- Class Header -->
                    <div class="widget-box" style="display: none">
                        <div class=" widget-header widget-header-blue widget-header-flat">
                            <h4 class="widget-title lighter">
                                <i class="ace-icon fa fa-building"></i>
                                <?= htmlspecialchars($classDetails['class_name']) ?>
                                <?php if (isset($classDetails['section_details'])): ?>
                                    <span class="label label-success" style="margin-left: 10px;">
                                        <i class="ace-icon fa fa-th"></i>
                                        <?= htmlspecialchars($classDetails['section_details']['section_name']) ?>
                                    </span>
                                <?php endif; ?>
                            </h4>
                            <div class="widget-toolbar">
                                <span class="label label-info"><?= htmlspecialchars($sessionName) ?></span>
                            </div>
                        </div>

                        <div class="widget-body">
                            <div class="widget-main padding-12">
                                <!-- Quick Stats -->
                                <div class="row">
                                    " <div class="col-sm-4 col-xs-6">
                                        <div class="info-card" style="border-left-color: #4dabf7;">
                                            <div class="info-card-title">
                                                <i class="ace-icon fa fa-users"></i> Students
                                            </div>
                                            <div class="info-card-value" style="color: #4dabf7;">
                                                <?= $classDetails['student_count'] ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 col-xs-6">
                                        <div class="info-card" style="border-left-color: #ffa726;">
                                            <div class="info-card-title">
                                                <i class="ace-icon fa fa-user"></i> Teachers
                                            </div>
                                            <div class="info-card-value" style="color: #ffa726;">
                                                <?= is_array($teachers) ? count($teachers) : 0 ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 col-xs-6">
                                        <div class="info-card" style="border-left-color: #e74c3c;">
                                            <div class="info-card-title">
                                                <i class="ace-icon fa fa-calendar"></i> Periods
                                            </div>
                                            <div class="info-card-value" style="color: #e74c3c;">
                                                <?= $classDetails['timetable_count'] ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Subjects from Timetable -->
                                <?php if (is_array($subjects) && !empty($subjects)): ?>
                                    <div style="margin-top: 10px; padding: 8px; background: #F9F9F9; border-radius: 4px;">
                                        <div
                                            style="font-size: 9px; color: #888; text-transform: uppercase; margin-bottom: 6px;">
                                            <i class="ace-icon fa fa-book"></i> Subjects from Timetable
                                        </div>
                                        <div style="display: flex; flex-wrap: wrap; gap: 4px;">
                                            <?php
                                            $colors = ['#4dabf7', '#51cf66', '#ffa726', '#e74c3c', '#9b59b6', '#3498db', '#1abc9c', '#34495e'];
                                            foreach ($subjects as $index => $subject):
                                                $color = $colors[$index % count($colors)];
                                            ?>
                                                <span
                                                    style="display: inline-block; background: <?= $color ?>; color: white; padding: 4px 8px; border-radius: 3px; font-size: 10px; font-weight: 500;">
                                                    <i class="ace-icon fa fa-book"></i>
                                                    <?= htmlspecialchars($subject['subject_name']) ?>
                                                    <?php if ($subject['period_count']): ?>
                                                        <span
                                                            style="opacity: 0.8; font-size: 9px;">(<?= $subject['period_count'] ?>)</span>
                                                    <?php endif; ?>
                                                </span>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <!-- Class Description -->
                                <?php if ($classDetails['description']): ?>
                                    <div class="alert alert-info" style="margin-top: 10px;">
                                        <i class="ace-icon fa fa-info-circle"></i>
                                        <strong>Description:</strong> <?= htmlspecialchars($classDetails['description']) ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Class Notes Section -->
                    <div class="widget-box">
                        <div class="widget-header widget-header-small">
                            <h4 class="widget-title">
                                <i class="ace-icon fa fa-file-text purple"></i>
                                Class Notes
                            </h4>
                            <div class="widget-toolbar">
                                <?php if ($can['can_add']): ?>
                                    <button class="btn btn-xs btn-success" onclick="uploadClassNote()">
                                        <i class="ace-icon fa fa-upload"></i> Upload Note
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-8">
                                <div id="class_notes_list">
                                    <p class="text-center text-muted">
                                        <i class="ace-icon fa fa-spin fa-spinner"></i> Loading notes...
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Video Lectures Section -->
                    <div class="widget-box">
                        <div class="widget-header widget-header-small">
                            <h4 class="widget-title">
                                <i class="ace-icon fa fa-video-camera red"></i>
                                Video Lectures
                            </h4>
                            <div class="widget-toolbar">
                                <?php if ($can['can_add']): ?>
                                    <button class="btn btn-xs btn-danger" onclick="addVideoLecture()">
                                        <i class="ace-icon fa fa-plus"></i> Add Video
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-8">
                                <div id="video_lectures_list">
                                    <p class="text-center text-muted">
                                        <i class="ace-icon fa fa-spin fa-spinner"></i> Loading videos...
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Attendance Section -->
                    <div class="widget-box">
                        <div class="widget-header widget-header-small">
                            <h4 class="widget-title">
                                <i class="ace-icon fa fa-calendar-check-o green"></i>
                                Weekly Attendance
                            </h4>
                            <div class="widget-toolbar">
                                <div class="btn-group btn-group-xs">
                                    <button class="btn btn-white" onclick="navigateWeek('prev')" title="Previous Week">
                                        <i class="ace-icon fa fa-chevron-left"></i>
                                    </button>
                                    <button class="btn btn-white" onclick="navigateWeek('current')"
                                        title="Current Week">
                                        <i class="ace-icon fa fa-calendar"></i> This Week
                                    </button>
                                    <button class="btn btn-white" onclick="navigateWeek('next')" title="Next Week">
                                        <i class="ace-icon fa fa-chevron-right"></i>
                                    </button>
                                </div>
                                <?php if ($can['can_add'] || $can['can_edit']): ?>
                                    <div class="btn-group btn-group-xs" style="margin-left: 5px;">
                                        <button class="btn btn-success" onclick="quickMarkAll('present')">
                                            <i class="ace-icon fa fa-check"></i> All Present
                                        </button>
                                        <button class="btn btn-warning" onclick="quickMarkAll('absent')">
                                            <i class="ace-icon fa fa-times"></i> All Absent
                                        </button>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-8">
                                <!-- Week Display -->
                                <div id="attendance_week_display"
                                    style="text-align: center; margin-bottom: 10px; padding: 8px; background: #F5F9FC; border-radius: 3px; font-size: 11px; color: #478FCA; font-weight: bold;">
                                    <i class="ace-icon fa fa-calendar"></i> Loading week...
                                </div>

                                <!-- Attendance Spreadsheet -->
                                <div id="attendance_spreadsheet" style="overflow-x: auto;">
                                    <p class="text-center text-muted">
                                        <i class="ace-icon fa fa-spin fa-spinner"></i> Loading attendance...
                                    </p>
                                </div>

                                <!-- Attendance Legend -->
                                <div
                                    style="margin-top: 10px; padding: 8px; background: #F9F9F9; border-radius: 3px; font-size: 10px;">
                                    <strong>Legend:</strong>
                                    <span class="label label-success" style="margin: 0 3px;">P</span> Present
                                    <span class="label label-danger" style="margin: 0 3px;">A</span> Absent
                                    <span class="label label-warning" style="margin: 0 3px;">L</span> Late
                                    <span class="label label-info" style="margin: 0 3px;">E</span> Excused
                                    <span class="label label-default" style="margin: 0 3px;">-</span> Not Marked
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Hidden Timetable Data -->
                    <div id="timetable_data" style="display: none;">
                        <?php
                        // Store timetable data for modal
                        echo json_encode($timetable);
                        ?>
                    </div>
                    <div id="subjects_data" style="display: none;">
                        <?= json_encode($subjects ?? [], JSON_UNESCAPED_UNICODE) ?>
                    </div>
                </div>

                <!-- Student List (Right Side - 4 columns) -->
                <div class="col-xs-12 col-md-4">
                    <div class="widget-box">
                        <div class="widget-header widget-header-purple widget-header-flat">
                            <h4 class="widget-title lighter">
                                <i class="ace-icon fa fa-users"></i>
                                Students
                            </h4>
                            <div class="widget-toolbar">
                                <span class="label label-lg label-light">
                                    <?= is_array($students) ? count($students) : 0 ?> Total
                                </span>
                            </div>
                        </div>

                        <div class="widget-body">
                            <div class="widget-main padding-8">
                                <?php if (!is_array($students) || empty($students)): ?>
                                    <div class="alert alert-warning center">
                                        <i class="ace-icon fa fa-users"></i>
                                        <p>No students enrolled in this class</p>
                                    </div>
                                <?php else: ?>
                                    <!-- Search Box -->
                                    <div class="input-group input-group-sm" style="margin-bottom: 15px;">
                                        <span class="input-group-addon">
                                            <i class="ace-icon fa fa-search"></i>
                                        </span>
                                        <input type="text" id="student_search" class="form-control"
                                            placeholder="Search students...">
                                    </div>

                                    <!-- Student List -->
                                    <div class="student-list-container" style="max-height: 450px; overflow-y: auto;">
                                        <?php foreach ($students as $student): ?>
                                            <?php
                                            // Get initials for avatar
                                            $firstInitial = !empty($student['first_name']) ? strtoupper($student['first_name'][0]) : 'S';
                                            $lastInitial = !empty($student['last_name']) ? strtoupper($student['last_name'][0]) : '';
                                            $initials = $firstInitial . $lastInitial;
                                            ?>
                                            <div class="student-item"
                                                data-student-name="<?= strtolower(htmlspecialchars($student['full_name'])) ?>"
                                                data-admission="<?= strtolower(htmlspecialchars($student['admission_no'] ?? '')) ?>"
                                                data-roll="<?= strtolower(htmlspecialchars($student['roll_no'] ?? '')) ?>"
                                                data-student-id="<?= $student['student_id'] ?>"
                                                onclick="viewStudentProfile(<?= $student['student_id'] ?>, '<?= htmlspecialchars($student['full_name'], ENT_QUOTES) ?>')"
                                                style="cursor: pointer;" title="Click to view student profile">
                                                <div class="student-avatar">
                                                    <?= $initials ?>
                                                </div>
                                                <div class="student-info">
                                                    <div class="student-name">
                                                        <?= htmlspecialchars($student['full_name']) ?>
                                                    </div>
                                                    <div class="student-meta">
                                                        <?php if ($student['roll_no']): ?>
                                                            <i class="ace-icon fa fa-hashtag"></i> Roll:
                                                            <?= htmlspecialchars($student['roll_no']) ?>
                                                        <?php endif; ?>
                                                        <?php if ($student['admission_no']): ?>
                                                            &nbsp;|&nbsp;
                                                            <i class="ace-icon fa fa-id-card"></i> Adm:
                                                            <?= htmlspecialchars($student['admission_no']) ?>
                                                        <?php endif; ?>
                                                    </div>
                                                    <?php if ($student['email']): ?>
                                                        <div class="student-meta" style="margin-top: 3px;">
                                                            <i class="ace-icon fa fa-envelope"></i>
                                                            <?= htmlspecialchars($student['email']) ?>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                                <div style="clear: both;"></div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>

                                    <!-- Student Stats Summary -->
                                    <div
                                        style="margin-top: 15px; padding: 10px; background: #F9F9F9; border-radius: 4px; text-align: center; font-size: 11px;">
                                        <strong
                                            style="color: #478FCA;"><?= is_array($students) ? count($students) : 0 ?></strong>
                                        students enrolled
                                        <?php if ($classDetails['total_seats']): ?>
                                            | <strong
                                                style="color: #87B87F;"><?= $classDetails['total_seats'] - $classDetails['student_count'] ?></strong>
                                            seats available
                                        <?php endif; ?>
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

<script>
    // Global variables
    const CLASS_ID = <?= $classDetails['id'] ?>;
    const SECTION_ID = <?= $classDetails['section_details']['id'] ?? 'null' ?>;
    const CAN_ADD = <?= $can['can_add'] ? 'true' : 'false' ?>;
    const CAN_EDIT = <?= $can['can_edit'] ? 'true' : 'false' ?>;
    const CAN_DELETE = <?= $can['can_delete'] ? 'true' : 'false' ?>;
    const TIMETABLE_ENTRIES = JSON.parse($('#timetable_data').text() || '[]');
    const SUBJECTS = JSON.parse($('#subjects_data').text() || '[]');
    const DAY_NAMES = {
        0: 'Sunday',
        1: 'Monday',
        2: 'Tuesday',
        3: 'Wednesday',
        4: 'Thursday',
        5: 'Friday',
        6: 'Saturday',
        7: 'Sunday'
    };

    // Timetable context - if user came from timetable
    const CONTEXT_PERIOD_ID = <?= !empty($timetableContext['entry_id']) ? 'getPeriodIdFromContext()' : 'null' ?>;
    const CONTEXT_PERIOD_NAME =
        <?= !empty($timetableContext['period']) ? '"' . htmlspecialchars($timetableContext['period']) . '"' : 'null' ?>;

    // Helper to get period ID from timetable context
    function getPeriodIdFromContext() {
        <?php if (!empty($timetableContext['entry_id'])): ?>
            // Get period ID from the timetable entry
            const contextEntry = TIMETABLE_ENTRIES.find(t => t.id == <?= $timetableContext['entry_id'] ?>);
            return contextEntry ? contextEntry.time_period_id : null;
        <?php else: ?>
            return null;
        <?php endif; ?>
    }

    function escapeHtml(value) {
        if (value === null || value === undefined) {
            return '';
        }
        return String(value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function getSubjectNameById(subjectId) {
        const match = SUBJECTS.find(subject => String(subject.id) === String(subjectId));
        return match ? match.subject_name : 'General';
    }

    function buildSubjectOptionsHtml(selectedValue = '') {
        let html = '<option value="">General / All Subjects</option>';
        SUBJECTS.forEach(subject => {
            const isSelected = selectedValue !== undefined && selectedValue !== null &&
                String(selectedValue) === String(subject.id) ? 'selected' : '';
            html +=
                `<option value="${escapeHtml(subject.id)}" ${isSelected}>${escapeHtml(subject.subject_name)}</option>`;
        });
        return html;
    }

    function getTimetableSlots(subjectId = '') {
        const filtered = TIMETABLE_ENTRIES.filter(entry => {
            if (!subjectId) {
                return true;
            }
            return String(entry.subject_id) === String(subjectId);
        });

        const unique = [];
        const seen = new Set();

        filtered.forEach(entry => {
            const key = String(entry.id);
            if (!seen.has(key)) {
                unique.push(entry);
                seen.add(key);
            }
        });

        return unique.sort((a, b) => {
            const dayA = a.day_of_week ?? 0;
            const dayB = b.day_of_week ?? 0;
            if (dayA !== dayB) {
                return dayA - dayB;
            }
            const orderA = a.period_order ?? 0;
            const orderB = b.period_order ?? 0;
            return orderA - orderB;
        });
    }

    function formatTimetableSlotLabel(entry) {
        if (!entry) {
            return '';
        }
        const dayLabel = DAY_NAMES[entry.day_of_week] || `Day ${entry.day_of_week}`;
        const periodName = entry.period_name ? `${entry.period_name}` : 'Period';
        const startTime = entry.start_time ? entry.start_time.substring(0, 5) : '';
        const endTime = entry.end_time ? entry.end_time.substring(0, 5) : '';
        const timeWindow = startTime && endTime ? `${startTime} - ${endTime}` : '';
        const teacher = entry.teacher_name ? ` • ${entry.teacher_name}` : '';
        return `${dayLabel} • ${periodName}${timeWindow ? ` (${timeWindow})` : ''}${teacher}`;
    }

    function buildTimetableOptionsHtml(subjectId = '', selectedValue = '') {
        const slots = getTimetableSlots(subjectId);
        let html = '<option value="">Not tied to a specific timetable slot</option>';

        if (slots.length === 0) {
            html += '<option value="" disabled>No timetable slots available</option>';
            return html;
        }

        slots.forEach(slot => {
            const isSelected = selectedValue && String(selectedValue) === String(slot.id) ? 'selected' : '';
            html +=
                `<option value="${escapeHtml(slot.id)}" ${isSelected}>${escapeHtml(formatTimetableSlotLabel(slot))}</option>`;
        });

        return html;
    }

    function findTimetableEntryById(entryId) {
        if (!entryId) {
            return null;
        }
        return TIMETABLE_ENTRIES.find(entry => String(entry.id) === String(entryId)) || null;
    }

    function groupResourcesBySubject(items) {
        const groups = {};

        items.forEach(item => {
            const subjectKey = item.subject_id ? String(item.subject_id) : 'general';
            const subjectLabel = item.subject_label || getSubjectNameById(item.subject_id);

            if (!groups[subjectKey]) {
                groups[subjectKey] = {
                    label: subjectLabel || 'General',
                    subjectId: item.subject_id || null,
                    items: []
                };
            }

            groups[subjectKey].items.push(item);
        });

        return Object.values(groups).sort((a, b) => a.label.localeCompare(b.label));
    }

    function buildSlotMetaHtml(resource) {
        const segments = [];

        if (resource.day_label) {
            segments.push(`<span><i class="fa fa-calendar-o"></i> ${escapeHtml(resource.day_label)}</span>`);
        } else if (resource.day_of_week !== null && resource.day_of_week !== undefined) {
            const dayName = DAY_NAMES[resource.day_of_week] || `Day ${resource.day_of_week}`;
            segments.push(`<span><i class="fa fa-calendar-o"></i> ${escapeHtml(dayName)}</span>`);
        }

        const periodLabel = resource.period_window || resource.period_name;
        if (periodLabel) {
            segments.push(`<span><i class="fa fa-clock-o"></i> ${escapeHtml(periodLabel)}</span>`);
        } else if (resource.start_time && resource.end_time) {
            const start = resource.start_time.substring(0, 5);
            const end = resource.end_time.substring(0, 5);
            segments.push(`<span><i class="fa fa-clock-o"></i> ${escapeHtml(`${start} - ${end}`)}</span>`);
        }

        if (!segments.length) {
            return '';
        }

        return `<div class="resource-slot-meta">${segments.join('<span style="color:#CBD5F5;">•</span>')}</div>`;
    }

    function buildResourceGroupHtml(items, renderItemFn, config = {}) {
        const {
            emptyMessage = 'No resources available yet.',
                iconClass = 'fa fa-book',
                itemLabelSingular = 'item',
                itemLabelPlural = 'items'
        } = config;

        if (!Array.isArray(items) || items.length === 0) {
            return `<div class="resource-empty-state"><i class="fa fa-info-circle"></i> ${escapeHtml(emptyMessage)}</div>`;
        }

        const groups = groupResourcesBySubject(items);

        if (!groups.length) {
            return `<div class="resource-empty-state"><i class="fa fa-info-circle"></i> ${escapeHtml(emptyMessage)}</div>`;
        }

        let html = '';

        groups.forEach(group => {
            const itemCount = group.items.length;
            const countLabel = `${itemCount} ${itemCount === 1 ? itemLabelSingular : itemLabelPlural}`;
            let cardsHtml = group.items.map(renderItemFn).join('');

            if (!cardsHtml) {
                cardsHtml = `<div class="resource-empty-state">${escapeHtml(emptyMessage)}</div>`;
            }

            html += `<div class="resource-group">
            <div class="resource-group-header">
                <span class="resource-subject-chip"><i class="${iconClass}"></i> ${escapeHtml(group.label)}</span>
                <span style="font-size:10px; color:#64748B;">${escapeHtml(countLabel)}</span>
            </div>
            <div class="resource-group-body">
                ${cardsHtml}
            </div>
        </div>`;
        });

        return html;
    }

    function formatVideoType(type) {
        if (!type) {
            return 'Video';
        }
        return String(type)
            .replace(/_/g, ' ')
            .replace(/\b\w/g, char => char.toUpperCase());
    }

    // Document ready
    $(document).ready(function() {
        // Student search functionality
        $('#student_search').on('keyup', function() {
            const searchTerm = $(this).val().toLowerCase();

            $('.student-item').each(function() {
                const studentName = $(this).data('student-name');
                const admission = $(this).data('admission');
                const roll = $(this).data('roll');

                if (studentName.includes(searchTerm) || admission.includes(searchTerm) || roll
                    .includes(searchTerm)) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        });

        // Load class notes, videos, and attendance
        loadClassNotes();
        loadVideoLectures();
        loadWeeklyAttendance();
    });

    /**
     * View Weekly Timetable in Modal
     */
    function viewWeeklyTimetable() {
        const timetableData = TIMETABLE_ENTRIES || [];

        if (!timetableData || timetableData.length === 0) {
            Swal.fire({
                icon: 'info',
                title: 'No Timetable',
                text: 'No timetable configured for this class yet.'
            });
            return;
        }

        // Group timetable by day and period
        const timetableGrid = {};
        const periods = {};
        const days = {
            1: 'Mon',
            2: 'Tue',
            3: 'Wed',
            4: 'Thu',
            5: 'Fri',
            6: 'Sat',
            7: 'Sun'
        };

        timetableData.forEach(entry => {
            const periodKey = entry.time_period_id;
            if (!periods[periodKey]) {
                periods[periodKey] = {
                    name: entry.period_name,
                    start: entry.start_time,
                    end: entry.end_time,
                    order: entry.period_order
                };
            }
            if (!timetableGrid[periodKey]) {
                timetableGrid[periodKey] = {};
            }
            timetableGrid[periodKey][entry.day_of_week] = entry;
        });

        // Sort periods by order
        const sortedPeriods = Object.entries(periods).sort((a, b) => a[1].order - b[1].order);

        // Build HTML table
        let html =
            '<div style="overflow-x: auto;"><table class="table table-bordered" style="font-size: 10px; margin: 0;">';
        html += '<thead><tr><th style="width: 80px; background: #2283C5; color: white;">Period</th>';

        Object.entries(days).forEach(([dayNum, dayName]) => {
            html += `<th style="background: #2283C5; color: white;">${dayName}</th>`;
        });
        html += '</tr></thead><tbody>';

        sortedPeriods.forEach(([periodId, period]) => {
            html += '<tr>';
            html +=
                `<td style="background: #EFF3F8; font-weight: bold;"><div>${period.name}</div><div style="font-size: 8px; color: #999;">${period.start.substr(0,5)} - ${period.end.substr(0,5)}</div></td>`;

            Object.keys(days).forEach(dayNum => {
                const entry = timetableGrid[periodId] ? timetableGrid[periodId][dayNum] : null;
                if (entry) {
                    html += `<td><div style="background: #EFF3F8; padding: 4px; border-radius: 3px; border-left: 2px solid #2283C5;">
                    <div style="font-weight: bold; color: #478FCA;">${entry.subject_name}</div>
                    <div style="color: #666; font-size: 9px;">${entry.teacher_name}</div>
                    ${entry.room_number ? `<div style="color: #f39c12; font-size: 9px;"><i class="fa fa-map-marker"></i> ${entry.room_number}</div>` : ''}
                </div></td>`;
                } else {
                    html += '<td style="text-align: center; color: #ccc;">-</td>';
                }
            });
            html += '</tr>';
        });

        html += '</tbody></table></div>';

        Swal.fire({
            title: '<strong>Weekly Timetable</strong>',
            html: html,
            width: '90%',
            confirmButtonText: 'Close',
            confirmButtonColor: '#478FCA'
        });
    }

    /**
     * Load Class Notes
     */
    function loadClassNotes() {
        $.ajax({
            url: 'index.php?r=academic/class-details',
            type: 'POST',
            data: {
                action: 'get_class_notes',
                class_id: CLASS_ID,
                section_id: SECTION_ID
            },
            success: function(response) {
                if (response.success) {
                    displayClassNotes(response.data || []);
                    return;
                }
                $('#class_notes_list').html(
                    '<div class="resource-empty-state"><i class="fa fa-info-circle"></i> Unable to load class notes.</div>'
                );
            },
            error: function() {
                $('#class_notes_list').html(
                    '<div class="resource-empty-state"><i class="fa fa-exclamation-triangle"></i> Failed to load class notes.</div>'
                );
            }
        });
    }

    /**
     * Display Class Notes
     */
    function renderNoteCard(note) {
        const fileNameRaw = note.title || note.file_name || 'Untitled';
        const fileExt = (note.file_name || '').split('.').pop().toLowerCase();
        let iconClass = 'fa-file';
        let iconType = '';

        if (['pdf'].includes(fileExt)) {
            iconClass = 'fa-file-pdf-o';
            iconType = 'pdf';
        } else if (['doc', 'docx', 'ppt', 'pptx'].includes(fileExt)) {
            iconClass = 'fa-file-word-o';
            iconType = 'doc';
        } else if (['jpg', 'jpeg', 'png', 'gif'].includes(fileExt)) {
            iconClass = 'fa-file-image-o';
            iconType = 'image';
        }

        const createdAt = note.created_at ? escapeHtml(note.created_at) : 'N/A';
        const uploadedBy = note.uploaded_by ? escapeHtml(note.uploaded_by) : 'Unknown';
        const fileSize = note.file_size ? ` • ${formatFileSize(note.file_size)}` : '';
        const description = note.description ?
            `<div style="margin-top:6px; font-size:11px; color:#64748B;">${escapeHtml(note.description)}</div>` :
            '';
        const slotMetaHtml = buildSlotMetaHtml(note);
        const fileUrl = note.file_path || '#';
        const noteId = note.id ? Number(note.id) : '';

        return `<div class="file-card">
        <div class="file-icon ${iconType}">
            <i class="fa ${iconClass}"></i>
        </div>
        <div class="file-info">
            <div class="file-name">${escapeHtml(fileNameRaw)}</div>
            ${slotMetaHtml}
            <div class="file-meta">
                <i class="fa fa-calendar"></i> ${createdAt}
                • <i class="fa fa-user"></i> ${uploadedBy}
                ${fileSize}
            </div>
            ${description}
        </div>
        <div class="file-actions">
            <a href="${fileUrl}" target="_blank" class="btn btn-xs btn-info" title="View">
                <i class="fa fa-eye"></i>
            </a>
            <a href="${fileUrl}" download class="btn btn-xs btn-success" title="Download">
                <i class="fa fa-download"></i>
            </a>
            ${CAN_DELETE && noteId !== '' ? `<button class="btn btn-xs btn-danger" onclick="deleteClassNote(${noteId})" title="Delete">
                <i class="fa fa-trash"></i>
            </button>` : ''}
        </div>
    </div>`;
    }

    function displayClassNotes(notes) {
        const html = buildResourceGroupHtml(notes, renderNoteCard, {
            emptyMessage: 'No class notes uploaded yet.',
            iconClass: 'fa fa-book',
            itemLabelSingular: 'note',
            itemLabelPlural: 'notes'
        });

        $('#class_notes_list').html(html);
    }

    /**
     * Upload Class Note
     */
    function uploadClassNote() {
        const subjectOptionsHtml = buildSubjectOptionsHtml();
        const slotOptionsHtml = buildTimetableOptionsHtml();

        Swal.fire({
            title: 'Upload Class Note',
            html: `
            <input type="text" id="note_title" class="swal2-input" placeholder="Note Title" style="width: 85%;">
            <textarea id="note_description" class="swal2-textarea" placeholder="Description (optional)" style="width: 85%; height: 80px;"></textarea>
            <select id="note_subject" class="swal2-select" style="width: 85%; margin-top: 10px;">
                ${subjectOptionsHtml}
            </select>
            <select id="note_slot" class="swal2-select" style="width: 85%; margin-top: 10px;">
                ${slotOptionsHtml}
            </select>
            <input type="file" id="note_file" class="swal2-file" accept=".pdf,.doc,.docx,.ppt,.pptx,.jpg,.jpeg,.png" style="width: 85%; margin-top: 10px;">
            <div style="margin-top: 10px; font-size: 11px; color: #666;">
                Select a subject and timetable period to organise your resources (optional). Allowed files: PDF, DOC, DOCX, PPT, PPTX, Images (Max 10MB)
            </div>
        `,
            showCancelButton: true,
            confirmButtonText: 'Upload',
            confirmButtonColor: '#87B87F',
            cancelButtonText: 'Cancel',
            didOpen: () => {
                const subjectSelect = document.getElementById('note_subject');
                const slotSelect = document.getElementById('note_slot');

                if (subjectSelect && slotSelect) {
                    subjectSelect.addEventListener('change', () => {
                        slotSelect.innerHTML = buildTimetableOptionsHtml(subjectSelect.value);
                    });
                }
            },
            preConfirm: () => {
                const title = document.getElementById('note_title').value;
                const description = document.getElementById('note_description').value;
                const fileInput = document.getElementById('note_file');
                const file = fileInput.files[0];
                const subjectSelect = document.getElementById('note_subject');
                const slotSelect = document.getElementById('note_slot');

                if (!title) {
                    Swal.showValidationMessage('Please enter a title');
                    return false;
                }
                if (!file) {
                    Swal.showValidationMessage('Please select a file');
                    return false;
                }
                if (file.size > 10 * 1024 * 1024) {
                    Swal.showValidationMessage('File size must be less than 10MB');
                    return false;
                }

                let subjectId = subjectSelect ? subjectSelect.value : '';
                const slotId = slotSelect ? slotSelect.value : '';
                let timePeriodId = null;
                let dayOfWeek = null;

                if (slotId) {
                    const slotMeta = findTimetableEntryById(slotId);
                    if (slotMeta) {
                        if (!subjectId && slotMeta.subject_id) {
                            subjectId = slotMeta.subject_id;
                        }
                        if (slotMeta.time_period_id !== undefined) {
                            timePeriodId = slotMeta.time_period_id;
                        }
                        if (slotMeta.day_of_week !== undefined) {
                            dayOfWeek = slotMeta.day_of_week;
                        }
                    }
                }

                return {
                    title,
                    description,
                    file,
                    subjectId,
                    slotId,
                    timePeriodId,
                    dayOfWeek
                };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                const formData = new FormData();
                formData.append('action', 'upload_class_note');
                formData.append('class_id', CLASS_ID);
                formData.append('section_id', SECTION_ID);
                formData.append('title', result.value.title);
                formData.append('description', result.value.description);
                formData.append('file', result.value.file);
                if (result.value.subjectId !== null && result.value.subjectId !== undefined && result.value
                    .subjectId !== '') {
                    formData.append('subject_id', result.value.subjectId);
                }
                if (result.value.slotId !== null && result.value.slotId !== undefined && result.value.slotId !==
                    '') {
                    formData.append('timetable_entry_id', result.value.slotId);
                }
                if (result.value.timePeriodId !== null && result.value.timePeriodId !== undefined) {
                    formData.append('time_period_id', result.value.timePeriodId);
                }
                if (result.value.dayOfWeek !== null && result.value.dayOfWeek !== undefined) {
                    formData.append('day_of_week', result.value.dayOfWeek);
                }

                Swal.fire({
                    title: 'Uploading...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: 'index.php?r=academic/class-details',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('Success!', response.message, 'success');
                            loadClassNotes();
                        } else {
                            Swal.fire('Error!', response.message, 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Error!', 'Failed to upload file', 'error');
                    }
                });
            }
        });
    }

    /**
     * Delete Class Note
     */
    function deleteClassNote(noteId) {
        Swal.fire({
            title: 'Delete Note?',
            text: 'This action cannot be undone.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'index.php?r=academic/class-details',
                    type: 'POST',
                    data: {
                        action: 'delete_class_note',
                        note_id: noteId
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('Deleted!', response.message, 'success');
                            loadClassNotes();
                        } else {
                            Swal.fire('Error!', response.message, 'error');
                        }
                    }
                });
            }
        });
    }

    /**
     * Load Video Lectures
     */
    function loadVideoLectures() {
        $.ajax({
            url: 'index.php?r=academic/class-details',
            type: 'POST',
            data: {
                action: 'get_video_lectures',
                class_id: CLASS_ID,
                section_id: SECTION_ID
            },
            success: function(response) {
                if (response.success) {
                    displayVideoLectures(response.data || []);
                    return;
                }
                $('#video_lectures_list').html(
                    '<div class="resource-empty-state"><i class="fa fa-info-circle"></i> Unable to load video lectures.</div>'
                );
            },
            error: function() {
                $('#video_lectures_list').html(
                    '<div class="resource-empty-state"><i class="fa fa-exclamation-triangle"></i> Failed to load video lectures.</div>'
                );
            }
        });
    }

    /**
     * Display Video Lectures
     */
    function renderVideoCard(video) {
        const title = escapeHtml(video.title || 'Untitled Video');
        const createdAt = video.created_at ? escapeHtml(video.created_at) : 'N/A';
        const uploadedBy = video.uploaded_by ? escapeHtml(video.uploaded_by) : 'Unknown';
        const typeLabel = formatVideoType(video.video_type);
        const slotMetaHtml = buildSlotMetaHtml(video);
        const description = video.description ?
            `<div style="margin-top:6px; font-size:11px; color:#64748B;">${escapeHtml(video.description)}</div>` :
            '';
        const safeType = JSON.stringify(video.video_type || '');
        const safeUrl = JSON.stringify(video.video_url || '');
        const videoId = video.id ? Number(video.id) : '';

        let thumbnailHtml =
            `<div style="width:120px; height:80px; background:#F1F5F9; border-radius:4px; display:flex; align-items:center; justify-content:center; color:#94A3B8;">
            <i class="fa fa-video-camera fa-2x"></i>
        </div>`;

        if (video.video_type === 'youtube') {
            const youtubeId = extractYoutubeId(video.video_url || '');
            if (youtubeId) {
                thumbnailHtml =
                    `<div style="width:120px; height:80px; border-radius:4px; overflow:hidden; background:#000;">
                    <img src="https://img.youtube.com/vi/${youtubeId}/mqdefault.jpg" style="width:100%; height:100%; object-fit:cover;">
                </div>`;
            }
        } else if (video.thumbnail_url) {
            thumbnailHtml =
                `<div style="width:120px; height:80px; border-radius:4px; overflow:hidden; background:#000;">
                <img src="${video.thumbnail_url}" style="width:100%; height:100%; object-fit:cover;">
            </div>`;
        }

        return `<div class="video-card">
        <div style="display:flex; gap:12px; align-items:flex-start;">
            <div style="flex-shrink:0;">
                ${thumbnailHtml}
            </div>
            <div style="flex:1;">
                <div style="display:flex; justify-content:space-between; align-items:center; gap:10px;">
                    <div class="file-name" style="margin-bottom:0;">${title}</div>
                    <span class="label label-info" style="font-size:10px; text-transform:uppercase;">${escapeHtml(typeLabel)}</span>
                </div>
                ${slotMetaHtml}
                <div class="file-meta" style="margin-top:4px;">
                    <i class="fa fa-calendar"></i> ${createdAt}
                    • <i class="fa fa-user"></i> ${uploadedBy}
                </div>
                ${description}
                <div class="video-actions" style="margin-top: 8px;">
                    <button class="btn btn-xs btn-primary" onclick='playVideo(${safeType}, ${safeUrl})'>
                        <i class="fa fa-play"></i> Play
                    </button>
                    ${CAN_DELETE && videoId !== '' ? `<button class="btn btn-xs btn-danger" onclick="deleteVideo(${videoId})">
                        <i class="fa fa-trash"></i> Delete
                    </button>` : ''}
                </div>
            </div>
        </div>
    </div>`;
    }

    function displayVideoLectures(videos) {
        const html = buildResourceGroupHtml(videos, renderVideoCard, {
            emptyMessage: 'No video lectures added yet.',
            iconClass: 'fa fa-video-camera',
            itemLabelSingular: 'video',
            itemLabelPlural: 'videos'
        });

        $('#video_lectures_list').html(html);
    }

    /**
     * Add Video Lecture
     */
    function addVideoLecture() {
        const subjectOptionsHtml = buildSubjectOptionsHtml();
        const slotOptionsHtml = buildTimetableOptionsHtml();

        Swal.fire({
            title: 'Add Video Lecture',
            html: `
            <input type="text" id="video_title" class="swal2-input" placeholder="Video Title" style="width: 85%;">
            <textarea id="video_description" class="swal2-textarea" placeholder="Description (optional)" style="width: 85%; height: 60px;"></textarea>
            <select id="video_subject" class="swal2-select" style="width: 85%;">
                ${subjectOptionsHtml}
            </select>
            <select id="video_slot" class="swal2-select" style="width: 85%; margin-top: 10px;">
                ${slotOptionsHtml}
            </select>
            <select id="video_type" class="swal2-select" style="width: 85%;" onchange="toggleVideoInput(this.value)">
                <option value="youtube">YouTube Link</option>
                <option value="external">External Link</option>
                <option value="upload">Upload Video</option>
            </select>
            <input type="text" id="video_url" class="swal2-input" placeholder="YouTube URL or External Link" style="width: 85%; margin-top: 10px;">
            <input type="file" id="video_file" class="swal2-file" accept="video/*" style="width: 85%; margin-top: 10px; display: none;">
            <div style="margin-top: 10px; font-size: 11px; color: #666;">
                Select a subject and timetable slot to organise your lecture (optional). YouTube, external links, or upload video file (Max 50MB)
            </div>
        `,
            showCancelButton: true,
            confirmButtonText: 'Add Video',
            confirmButtonColor: '#e74c3c',
            cancelButtonText: 'Cancel',
            didOpen: () => {
                window.toggleVideoInput = function(type) {
                    const urlInput = document.getElementById('video_url');
                    const fileInput = document.getElementById('video_file');
                    if (type === 'upload') {
                        urlInput.style.display = 'none';
                        fileInput.style.display = 'block';
                    } else {
                        urlInput.style.display = 'block';
                        fileInput.style.display = 'none';
                        urlInput.placeholder = type === 'youtube' ? 'YouTube URL' : 'External Video URL';
                    }
                };

                const subjectSelect = document.getElementById('video_subject');
                const slotSelect = document.getElementById('video_slot');
                if (subjectSelect && slotSelect) {
                    subjectSelect.addEventListener('change', () => {
                        slotSelect.innerHTML = buildTimetableOptionsHtml(subjectSelect.value);
                    });
                }
            },
            preConfirm: () => {
                const title = document.getElementById('video_title').value;
                const description = document.getElementById('video_description').value;
                const videoType = document.getElementById('video_type').value;
                const videoUrl = document.getElementById('video_url').value;
                const fileInput = document.getElementById('video_file');
                const file = fileInput.files[0];
                const subjectSelect = document.getElementById('video_subject');
                const slotSelect = document.getElementById('video_slot');

                if (!title) {
                    Swal.showValidationMessage('Please enter a title');
                    return false;
                }
                if (videoType === 'upload') {
                    if (!file) {
                        Swal.showValidationMessage('Please select a video file');
                        return false;
                    }
                    if (file.size > 50 * 1024 * 1024) {
                        Swal.showValidationMessage('File size must be less than 50MB');
                        return false;
                    }
                } else {
                    if (!videoUrl) {
                        Swal.showValidationMessage('Please enter a video URL');
                        return false;
                    }
                }

                let subjectId = subjectSelect ? subjectSelect.value : '';
                const slotId = slotSelect ? slotSelect.value : '';
                let timePeriodId = null;
                let dayOfWeek = null;

                if (slotId) {
                    const slotMeta = findTimetableEntryById(slotId);
                    if (slotMeta) {
                        if (!subjectId && slotMeta.subject_id) {
                            subjectId = slotMeta.subject_id;
                        }
                        if (slotMeta.time_period_id !== undefined) {
                            timePeriodId = slotMeta.time_period_id;
                        }
                        if (slotMeta.day_of_week !== undefined) {
                            dayOfWeek = slotMeta.day_of_week;
                        }
                    }
                }

                return {
                    title,
                    description,
                    videoType,
                    videoUrl,
                    file,
                    subjectId,
                    slotId,
                    timePeriodId,
                    dayOfWeek
                };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                const formData = new FormData();
                formData.append('action', 'add_video_lecture');
                formData.append('class_id', CLASS_ID);
                formData.append('section_id', SECTION_ID);
                formData.append('title', result.value.title);
                formData.append('description', result.value.description);
                formData.append('video_type', result.value.videoType);
                if (result.value.videoType === 'upload') {
                    formData.append('video_file', result.value.file);
                } else {
                    formData.append('video_url', result.value.videoUrl);
                }
                if (result.value.subjectId !== null && result.value.subjectId !== undefined && result.value
                    .subjectId !== '') {
                    formData.append('subject_id', result.value.subjectId);
                }
                if (result.value.slotId !== null && result.value.slotId !== undefined && result.value.slotId !==
                    '') {
                    formData.append('timetable_entry_id', result.value.slotId);
                }
                if (result.value.timePeriodId !== null && result.value.timePeriodId !== undefined) {
                    formData.append('time_period_id', result.value.timePeriodId);
                }
                if (result.value.dayOfWeek !== null && result.value.dayOfWeek !== undefined) {
                    formData.append('day_of_week', result.value.dayOfWeek);
                }

                Swal.fire({
                    title: 'Processing...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: 'index.php?r=academic/class-details',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('Success!', response.message, 'success');
                            loadVideoLectures();
                        } else {
                            Swal.fire('Error!', response.message, 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Error!', 'Failed to add video', 'error');
                    }
                });
            }
        });
    }

    /**
     * Play Video
     */
    function playVideo(type, url) {
        let html = '';
        if (type === 'youtube') {
            const youtubeId = extractYoutubeId(url);
            if (youtubeId) {
                html =
                    `<iframe width="100%" height="400" src="https://www.youtube.com/embed/${youtubeId}?autoplay=1" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>`;
            } else {
                Swal.fire('Error', 'Invalid YouTube URL', 'error');
                return;
            }
        } else {
            html =
                `<video width="100%" height="400" controls autoplay><source src="${url}" type="video/mp4">Your browser does not support the video tag.</video>`;
        }

        Swal.fire({
            html: html,
            width: '800px',
            showCloseButton: true,
            showConfirmButton: false
        });
    }

    /**
     * Delete Video
     */
    function deleteVideo(videoId) {
        Swal.fire({
            title: 'Delete Video?',
            text: 'This action cannot be undone.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'index.php?r=academic/class-details',
                    type: 'POST',
                    data: {
                        action: 'delete_video',
                        video_id: videoId
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('Deleted!', response.message, 'success');
                            loadVideoLectures();
                        } else {
                            Swal.fire('Error!', response.message, 'error');
                        }
                    }
                });
            }
        });
    }

    /**
     * ATTENDANCE MANAGEMENT
     */

    // Global variable for current week
    let currentWeekStart = null;

    /**
     * Load Weekly Attendance
     */
    function loadWeeklyAttendance(weekStart = null) {
        if (weekStart) {
            currentWeekStart = weekStart;
        } else if (!currentWeekStart) {
            // Get Monday of current week
            const today = new Date();
            const day = today.getDay();
            const diff = today.getDate() - day + (day == 0 ? -6 : 1); // Adjust when day is Sunday
            currentWeekStart = new Date(today.setDate(diff)).toISOString().split('T')[0];
        }

        $.ajax({
            url: 'index.php?r=academic/class-details',
            type: 'POST',
            data: {
                action: 'get_weekly_attendance',
                class_id: CLASS_ID,
                section_id: SECTION_ID,
                week_start: currentWeekStart
            },
            success: function(response) {
                if (response.success) {
                    displayWeeklyAttendance(response);
                } else {
                    $('#attendance_spreadsheet').html(
                        '<p class="text-center text-danger">Failed to load attendance</p>');
                }
            },
            error: function() {
                $('#attendance_spreadsheet').html(
                    '<p class="text-center text-danger">Failed to load attendance</p>');
            }
        });
    }

    /**
     * Display Weekly Attendance Spreadsheet
     */
    function displayWeeklyAttendance(data) {
        const students = data.students || [];
        const attendanceMatrix = data.attendance_matrix || {};
        const weekDates = data.week_dates || [];

        // Update week display
        const weekStart = new Date(data.week_start);
        const weekEnd = new Date(data.week_end);
        const weekStartFormatted = weekStart.toLocaleDateString('en-US', {
            month: 'short',
            day: 'numeric'
        });
        const weekEndFormatted = weekEnd.toLocaleDateString('en-US', {
            month: 'short',
            day: 'numeric',
            year: 'numeric'
        });

        let weekDisplayHtml = `<i class="ace-icon fa fa-calendar"></i> Week: ${weekStartFormatted} - ${weekEndFormatted}`;

        // Add period context if available
        if (CONTEXT_PERIOD_NAME) {
            weekDisplayHtml +=
                ` <span style="margin-left: 10px; padding: 3px 8px; background: #f39c12; color: white; border-radius: 3px; font-size: 10px;"><i class="fa fa-clock-o"></i> ${CONTEXT_PERIOD_NAME}</span>`;
        }

        $('#attendance_week_display').html(weekDisplayHtml);

        if (students.length === 0) {
            $('#attendance_spreadsheet').html('<p class="text-center text-muted">No students enrolled</p>');
            return;
        }

        // Build spreadsheet table
        const dayNames = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
        const today = new Date().toISOString().split('T')[0];

        let html = '<table class="table table-bordered" style="font-size: 10px; margin-bottom: 0;">';

        // Header row
        html += '<thead><tr>';
        html += '<th style="background: #EFF3F8; position: sticky; left: 0; z-index: 10; min-width: 120px;">Student</th>';
        weekDates.forEach((date, index) => {
            const dateObj = new Date(date);
            const dayName = dayNames[index];
            const dayNum = dateObj.getDate();
            const isToday = date === today;
            const bgColor = isToday ? '#d4edda' : '#EFF3F8';
            html += `<th style="background: ${bgColor}; text-align: center; min-width: 60px;">
                <div style="font-weight: bold;">${dayName}</div>
                <div style="font-size: 9px; opacity: 0.8;">${dayNum}</div>
            </th>`;
        });
        html += '<th style="background: #EFF3F8; text-align: center; min-width: 80px;">Stats</th>';
        html += '</tr></thead><tbody>';

        // Student rows
        students.forEach(student => {
            const studentId = student.student_id;
            const studentName = student.first_name + ' ' + student.last_name;

            // Calculate week stats
            let present = 0,
                absent = 0,
                late = 0,
                excused = 0,
                notMarked = 0;

            html += '<tr>';
            html += `<td style="position: sticky; left: 0; background: white; z-index: 5; font-weight: bold; font-size: 11px;">
                ${studentName}
                ${student.roll_no ? `<br><span style="font-size: 9px; color: #999;">Roll: ${student.roll_no}</span>` : ''}
            </td>`;

            weekDates.forEach(date => {
                const key = studentId + '_' + date;
                const attendance = attendanceMatrix[key];
                const isToday = date === today;
                const cellBg = isToday ? '#f0f8ff' : 'white';

                if (attendance) {
                    // Handle both single record and array of period-based records
                    const attendanceRecords = Array.isArray(attendance) ? attendance : [attendance];

                    // If period-based, show the matching period or first record
                    let matchingRecord = null;
                    if (CONTEXT_PERIOD_ID) {
                        matchingRecord = attendanceRecords.find(r => r.period_id == CONTEXT_PERIOD_ID);
                    }
                    if (!matchingRecord) {
                        matchingRecord = attendanceRecords[0]; // Default to first record
                    }

                    const status = matchingRecord.status;
                    let label = '';
                    let badgeClass = '';
                    let title = `${studentName} - ${date}\nStatus: ${status}`;

                    // Add period info to title if available
                    if (matchingRecord.period_name) {
                        title += `\nPeriod: ${matchingRecord.period_name}`;
                    }
                    if (matchingRecord.remarks) {
                        title += `\nRemarks: ${matchingRecord.remarks}`;
                    }
                    if (attendanceRecords.length > 1) {
                        title += `\n(${attendanceRecords.length} period records - click to view)`;
                    }

                    switch (status) {
                        case 'present':
                            label = 'P';
                            badgeClass = 'success';
                            present++;
                            break;
                        case 'absent':
                            label = 'A';
                            badgeClass = 'danger';
                            absent++;
                            break;
                        case 'late':
                            label = 'L';
                            badgeClass = 'warning';
                            late++;
                            break;
                        case 'excused':
                            label = 'E';
                            badgeClass = 'info';
                            excused++;
                            break;
                    }

                    html += `<td class="attendance-cell" style="text-align: center; background: ${cellBg}; cursor: pointer; position: relative;" 
                        data-student-id="${studentId}" data-date="${date}"
                        onclick="markAttendanceCell(${studentId}, '${date}', '${status}')" 
                        title="${title}">
                        <span class="label label-${badgeClass}">${label}</span>
                        ${attendanceRecords.length > 1 ? `<span style="position: absolute; top: 2px; right: 2px; background: #333; color: white; border-radius: 50%; width: 14px; height: 14px; font-size: 8px; line-height: 14px;">${attendanceRecords.length}</span>` : ''}
                    </td>`;
                } else {
                    notMarked++;
                    html += `<td class="attendance-cell" style="text-align: center; background: ${cellBg}; cursor: pointer;" 
                        data-student-id="${studentId}" data-date="${date}"
                        onclick="markAttendanceCell(${studentId}, '${date}', null)" 
                        title="Click to mark attendance for ${studentName} on ${date}">
                        <span class="label label-default">-</span>
                    </td>`;
                }
            });

            // Stats cell
            const totalMarked = present + absent + late + excused;
            const percentage = totalMarked > 0 ? Math.round((present / totalMarked) * 100) : 0;
            const percentageColor = percentage >= 75 ? '#87B87F' : percentage >= 50 ? '#f39c12' : '#e74c3c';

            html += `<td style="text-align: center; font-size: 9px;">
                <div style="font-weight: bold; color: ${percentageColor};">${percentage}%</div>
                <div style="color: #51cf66;">P:${present}</div>
                <div style="color: #e74c3c;">A:${absent}</div>
            </td>`;

            html += '</tr>';
        });

        html += '</tbody></table>';

        $('#attendance_spreadsheet').html(html);
    }

    /**
     * Mark Attendance for Single Cell
     */
    function markAttendanceCell(studentId, date, currentStatus) {
        if (!CAN_ADD && !CAN_EDIT) {
            Swal.fire('Permission Denied', 'You do not have permission to mark attendance', 'error');
            return;
        }

        const statuses = [{
                value: 'present',
                label: 'Present',
                icon: 'check',
                color: '#87B87F'
            },
            {
                value: 'absent',
                label: 'Absent',
                icon: 'times',
                color: '#e74c3c'
            },
            {
                value: 'late',
                label: 'Late',
                icon: 'clock-o',
                color: '#f39c12'
            },
            {
                value: 'excused',
                label: 'Excused',
                icon: 'info-circle',
                color: '#478FCA'
            }
        ];

        let html = '';

        // Show period info if available
        if (CONTEXT_PERIOD_NAME) {
            html += `<div style="background: #F5F9FC; padding: 8px; border-radius: 3px; margin-bottom: 15px; font-size: 11px;">
            <i class="fa fa-clock-o"></i> <strong>Period:</strong> ${CONTEXT_PERIOD_NAME}
        </div>`;
        }

        html += '<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 15px;">';
        statuses.forEach(status => {
            const isSelected = currentStatus === status.value;
            html += `
                <button class="swal2-confirm swal2-styled" 
                    onclick="confirmMarkAttendance(${studentId}, '${date}', '${status.value}')"
                    style="background: ${status.color}; ${isSelected ? 'border: 3px solid #333;' : ''}">
                    <i class="fa fa-${status.icon}"></i> ${status.label}
                    ${isSelected ? ' ✓' : ''}
                </button>
            `;
        });
        html += '</div>';
        html +=
            '<textarea id="attendance_remarks" class="swal2-textarea" placeholder="Remarks (optional)" style="width: 85%; height: 60px;"></textarea>';

        Swal.fire({
            title: 'Mark Attendance',
            html: html,
            showCancelButton: true,
            showConfirmButton: false,
            cancelButtonText: 'Close',
            width: '500px'
        });
    }

    /**
     * Confirm Mark Attendance
     */
    function confirmMarkAttendance(studentId, date, status) {
        const remarks = document.getElementById('attendance_remarks')?.value || '';

        // Get period ID - use context if available, otherwise null for daily attendance
        const periodId = CONTEXT_PERIOD_ID || null;

        Swal.close();
        Swal.fire({
            title: 'Saving...',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        $.ajax({
            url: 'index.php?r=academic/class-details',
            type: 'POST',
            data: {
                action: 'mark_attendance',
                class_id: CLASS_ID,
                section_id: SECTION_ID,
                student_id: studentId,
                attendance_date: date,
                period_id: periodId,
                status: status,
                remarks: remarks
            },
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.message,
                        timer: 1500,
                        showConfirmButton: false
                    });
                    loadWeeklyAttendance();
                } else {
                    Swal.fire('Error!', response.message, 'error');
                }
            },
            error: function() {
                Swal.fire('Error!', 'Failed to mark attendance', 'error');
            }
        });
    }

    /**
     * Quick Mark All Students
     */
    function quickMarkAll(status) {
        Swal.fire({
            title: `Mark All ${status.toUpperCase()}?`,
            text: `This will mark all students as ${status} for today.`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, mark all!',
            confirmButtonColor: status === 'present' ? '#87B87F' : '#f39c12'
        }).then((result) => {
            if (result.isConfirmed) {
                const today = new Date().toISOString().split('T')[0];

                Swal.fire({
                    title: 'Marking attendance...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Get current week data from the page to build attendance array
                const attendanceData = {};
                $('.attendance-cell').each(function() {
                    const studentId = $(this).data('student-id');
                    const dateAttr = $(this).data('date');
                    if (dateAttr === today) {
                        attendanceData[studentId] = status;
                    }
                });

                // Get period ID - use context if available, otherwise null for daily attendance
                const periodId = CONTEXT_PERIOD_ID || null;

                $.ajax({
                    url: 'index.php?r=academic/class-details',
                    type: 'POST',
                    data: {
                        action: 'mark_bulk_attendance',
                        class_id: CLASS_ID,
                        section_id: SECTION_ID,
                        period_id: periodId,
                        attendance_date: today,
                        attendance: attendanceData
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: response.message,
                                timer: 2000,
                                showConfirmButton: false
                            });
                            loadWeeklyAttendance();
                        } else {
                            Swal.fire('Error!', response.message, 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Error!', 'Failed to mark attendance', 'error');
                    }
                });
            }
        });
    }

    /**
     * Navigate Week (Previous/Current/Next)
     */
    function navigateWeek(direction) {
        let weekStart;

        if (direction === 'current') {
            weekStart = null; // Will default to current week
        } else {
            const current = new Date(currentWeekStart);
            if (direction === 'prev') {
                current.setDate(current.getDate() - 7);
            } else if (direction === 'next') {
                current.setDate(current.getDate() + 7);
            }
            weekStart = current.toISOString().split('T')[0];
        }

        loadWeeklyAttendance(weekStart);
    }

    /**
     * View Student Profile with Confirmation
     */
    function viewStudentProfile(studentId, studentName) {
        Swal.fire({
            title: 'View Student Profile?',
            html: `
                <div style="text-align: center; padding: 10px;">
                    <i class="ace-icon fa fa-user" style="font-size: 48px; color: #478FCA; margin-bottom: 10px;"></i>
                    <p style="font-size: 14px; font-weight: bold; color: #333; margin: 10px 0;">
                        ${studentName}
                    </p>
                    <p style="font-size: 12px; color: #666;">
                        Do you want to view this student's profile?
                    </p>
                </div>
            `,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: '<i class="fa fa-external-link"></i> View Profile',
            confirmButtonColor: '#478FCA',
            cancelButtonText: 'Cancel',
            cancelButtonColor: '#999'
        }).then((result) => {
            if (result.isConfirmed) {
                // Create a hidden form to POST to students/students_profile
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'index.php?r=students/students_profile';
                form.target = '_blank'; // Open in new tab

                // Add view_profile parameter (required by controller)
                const viewProfileInput = document.createElement('input');
                viewProfileInput.type = 'hidden';
                viewProfileInput.name = 'view_profile';
                viewProfileInput.value = '1';
                form.appendChild(viewProfileInput);

                // Add student_id as hidden input
                const studentIdInput = document.createElement('input');
                studentIdInput.type = 'hidden';
                studentIdInput.name = 'student_id';
                studentIdInput.value = studentId;
                form.appendChild(studentIdInput);

                // Append form to body, submit it, and remove it
                document.body.appendChild(form);
                form.submit();
                document.body.removeChild(form);

                // Optional: Show a brief success message
                Swal.fire({
                    icon: 'success',
                    title: 'Opening Profile',
                    text: 'Student profile is opening in a new tab...',
                    timer: 1500,
                    showConfirmButton: false
                });
            }
        });
    }

    /**
     * Helper Functions
     */
    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
    }

    function extractYoutubeId(url) {
        const regExp = /^.*((youtu.be\/)|(v\/)|(\/u\/\w\/)|(embed\/)|(watch\?))\??v?=?([^#&?]*).*/;
        const match = url.match(regExp);
        return (match && match[7].length == 11) ? match[7] : false;
    }

    // Flash messages
    <?php if (Yii::$app->session->hasFlash('success')): ?>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '<?= Yii::$app->session->getFlash('success') ?>',
            timer: 3000,
            showConfirmButton: false
        });
    <?php endif; ?>

    <?php if (Yii::$app->session->hasFlash('error')): ?>
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: '<?= Yii::$app->session->getFlash('error') ?>',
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
        .widget-toolbar,
        #student_search {
            display: none !important;
        }

        .student-list-container {
            max-height: none !important;
        }

        .page-content {
            padding: 0 !important;
        }

        body {
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }
    }
</style>