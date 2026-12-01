<?php

use yii\helpers\Html;
use app\controllers\SyllabusController;

?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
.widget-main::-webkit-scrollbar {
    width: 8px;
}

.widget-main::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.widget-main::-webkit-scrollbar-thumb {
    background: #c9c9c9;
    border-radius: 10px;
}

.widget-main::-webkit-scrollbar-thumb:hover {
    background: #999;
}

.action-buttons a {
    margin: 0 5px;
    display: inline-block;
}

.action-buttons a:hover {
    text-decoration: none;
}
</style>

<?php
$syllabusFeatureLinks = Yii::$app->Permissions->getPermission(SyllabusController::MODULE_SYLLABUS);
$syllabusFeatureLinks = array_values(array_filter($syllabusFeatureLinks, static function ($feature) {
    if (empty($feature['link'])) {
        return false;
    }
    return (int)($feature['id'] ?? 0) !== SyllabusController::FEATURE_DASHBOARD;
}));
?>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Home</a>
                </li>
                <li class="active">Syllabus Dashboard</li>
            </ul>

            <div class="nav-search" id="nav-search">
                <span class="input-icon">
                    <button type="button" class="btn btn-info btn-sm" onclick="showSyllabusGuideModal()">
                        <span class="ace-icon fa fa-question-circle icon-on-left"></span>
                        How Syllabus Works?
                    </button>
                </span>
            </div>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-xs-12">
                    <!-- Syllabus Quick Actions -->
                    <div class="widget-box" style="margin-bottom: 20px;">
                        <div class="widget-header widget-header-small widget-header-flat">
                            <h4 class="widget-title">
                                <i class="ace-icon fa fa-bolt orange"></i>
                                Syllabus Quick Actions
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-8">
                                <div class="btn-group">
                                    <?php foreach ($syllabusFeatureLinks as $menu): ?>
                                    <?php
                                        $btnClass = 'btn btn-sm btn-white btn-info';
                                        if (in_array($menu['id'] ?? 0, [SyllabusController::FEATURE_CREATE_LESSON_PLAN, SyllabusController::FEATURE_MANAGE_LESSON_PLAN])) {
                                            $btnClass = 'btn btn-sm btn-white btn-primary';
                                        } elseif (($menu['id'] ?? 0) === SyllabusController::FEATURE_SYLLABUS_MAPPING) {
                                            $btnClass = 'btn btn-sm btn-white btn-success';
                                        } elseif (($menu['id'] ?? 0) === SyllabusController::FEATURE_LESSON_RESOURCES) {
                                            $btnClass = 'btn btn-sm btn-white btn-warning';
                                        } elseif (in_array($menu['id'] ?? 0, [SyllabusController::FEATURE_APPROVAL, SyllabusController::FEATURE_PROGRESS_TRACKING])) {
                                            $btnClass = 'btn btn-sm btn-white btn-danger';
                                        }

                                        $href = 'index.php?r=' . ($menu['link'] ?? '#');
                                        $icon = $menu['icon'] ?? 'fa fa-circle';
                                        $name = $menu['name'] ?? 'Menu';

                                        echo '<a style="font-size:smaller" href="' . $href . '" class="' . $btnClass . '">';
                                        echo '<i class="ace-icon ' . $icon . '"></i> ';
                                        echo $name;
                                        echo '</a>';
                                        ?>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Statistics Cards Row 1 -->
                    <div class="row">
                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header widget-header-small">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-book blue"></i>
                                        Total Lessons
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-blue">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-book"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span
                                                    class="infobox-data-number"><?= $stats['total_lessons'] ?? 0 ?></span>
                                                <div class="infobox-content">Lesson Plans</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header widget-header-small">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-check-circle green"></i>
                                        Approved
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-green">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-check-circle"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span
                                                    class="infobox-data-number"><?= $stats['approved_lessons'] ?? 0 ?></span>
                                                <div class="infobox-content">Approved Lessons</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header widget-header-small">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-hourglass-half orange"></i>
                                        Pending
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-orange">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-hourglass-half"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span
                                                    class="infobox-data-number"><?= $stats['pending_lessons'] ?? 0 ?></span>
                                                <div class="infobox-content">Awaiting Approval</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header widget-header-small">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-check-square purple"></i>
                                        Completed
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-purple">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-check-square"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span
                                                    class="infobox-data-number"><?= $stats['completed_lessons'] ?? 0 ?></span>
                                                <div class="infobox-content">Lessons Completed</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Statistics Cards Row 2 -->
                    <div class="row">
                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header widget-header-small">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-file-text red"></i>
                                        Drafts
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-red">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-file-text"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span
                                                    class="infobox-data-number"><?= $stats['draft_lessons'] ?? 0 ?></span>
                                                <div class="infobox-content">Draft Lessons</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header widget-header-small">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-folder-open blue"></i>
                                        Resources
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-blue">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-folder-open"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span
                                                    class="infobox-data-number"><?= $stats['total_resources'] ?? 0 ?></span>
                                                <div class="infobox-content">Learning Resources</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header widget-header-small">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-sitemap green"></i>
                                        Syllabus Maps
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-green">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-sitemap"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span
                                                    class="infobox-data-number"><?= $stats['syllabus_maps'] ?? 0 ?></span>
                                                <div class="infobox-content">Mapped Topics</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header widget-header-small">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-line-chart orange"></i>
                                        Progress
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-orange">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-line-chart"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span
                                                    class="infobox-data-number"><?= $stats['overall_progress'] ?? 0 ?>%</span>
                                                <div class="infobox-content">Overall Progress</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="hr hr-18 dotted hr-double"></div>

                    <!-- Charts Row -->
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="widget-box">
                                <div class="widget-header widget-header-small">
                                    <h4 class="widget-title">
                                        <i class="ace-icon fa fa-pie-chart"></i>
                                        Lessons by Subject
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main padding-8">
                                        <canvas id="lessonsBySubjectChart" style="height: 300px;"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="widget-box">
                                <div class="widget-header widget-header-small">
                                    <h4 class="widget-title">
                                        <i class="ace-icon fa fa-bar-chart"></i>
                                        Lessons by Status
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main padding-8">
                                        <canvas id="lessonsByStatusChart" style="height: 300px;"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="hr hr-18 dotted hr-double"></div>
                    <!-- Recent Lesson Plans and Summary -->
                    <div class="row">
                        <div class="col-sm-8">
                            <div class="widget-box">
                                <div class="widget-header widget-header-small">
                                    <h4 class="widget-title">
                                        <i class="ace-icon fa fa-history"></i>
                                        Recent Lesson Plans
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main padding-4">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Topic</th>
                                                        <th>Class/Section</th>
                                                        <th>Subject</th>
                                                        <th>Date</th>
                                                        <th>Status</th>
                                                        <th>Created By</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php if (empty($stats['recent_lessons'])): ?>
                                                    <tr>
                                                        <td colspan="6" class="text-center">No recent lesson plans found
                                                        </td>
                                                    </tr>
                                                    <?php else: ?>
                                                    <?php foreach ($stats['recent_lessons'] as $lesson): ?>
                                                    <tr>
                                                        <td>
                                                            <strong><?= htmlspecialchars($lesson['topic_name']) ?></strong>
                                                        </td>
                                                        <td>
                                                            <?= htmlspecialchars($lesson['class_name'] ?? 'N/A') ?>
                                                            <?php if (!empty($lesson['section_name'])): ?>
                                                            - <?= htmlspecialchars($lesson['section_name']) ?>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td><?= htmlspecialchars($lesson['subject_name'] ?? 'N/A') ?>
                                                        </td>
                                                        <td>
                                                            <small><?= !empty($lesson['lesson_date']) ? date('M d, Y', strtotime($lesson['lesson_date'])) : '-' ?></small>
                                                        </td>
                                                        <td>
                                                            <span class="label label-info">
                                                                <?= ucfirst($lesson['status']) ?>
                                                            </span>
                                                        </td>
                                                        <td><?= htmlspecialchars($lesson['created_by_name'] ?? 'N/A') ?>
                                                        </td>
                                                    </tr>
                                                    <?php endforeach; ?>
                                                    <?php endif; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-4">
                            <div class="widget-box">
                                <div class="widget-header widget-header-small">
                                    <h4 class="widget-title">
                                        <i class="ace-icon fa fa-star"></i>
                                        Top Subjects by Lessons
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main padding-6">
                                        <?php if (empty($stats['lessons_by_subject'])): ?>
                                        <p class="text-center" style="padding: 20px;">
                                            No lesson plans found
                                        </p>
                                        <?php else: ?>
                                        <div class="itemdiv dialogdiv">
                                            <?php foreach (array_slice($stats['lessons_by_subject'], 0, 5) as $subject): ?>
                                            <div class="body">
                                                <div class="name">
                                                    <i class="fa fa-book blue"></i>
                                                    <?= htmlspecialchars($subject['subject_name']) ?>
                                                </div>
                                                <div class="text">
                                                    <small class="grey">
                                                        <?= $subject['count'] ?> lesson
                                                        plan<?= $subject['count'] != 1 ? 's' : '' ?>
                                                    </small>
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
    </div>
</div>

<script>
// Lessons by Subject Chart
const lessonsBySubjectCtx = document.getElementById('lessonsBySubjectChart').getContext('2d');
const lessonSubjectData = <?= json_encode($stats['lessons_by_subject'] ?? []) ?>;
const lessonSubjectChart = new Chart(lessonsBySubjectCtx, {
    type: 'doughnut',
    data: {
        labels: lessonSubjectData.map(item => item.subject_name),
        datasets: [{
            data: lessonSubjectData.map(item => item.count),
            backgroundColor: ['#4dabf7', '#51cf66', '#ffa726', '#e74c3c', '#9b59b6', '#3498db',
                '#1abc9c', '#f39c12'
            ]
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});

// Lessons by Status Chart
const lessonsByStatusCtx = document.getElementById('lessonsByStatusChart').getContext('2d');
const lessonStatusData = <?= json_encode($stats['lessons_by_status'] ?? []) ?>;
const lessonStatusChart = new Chart(lessonsByStatusCtx, {
    type: 'bar',
    data: {
        labels: lessonStatusData.map(item => item.status.charAt(0).toUpperCase() + item.status.slice(1)),
        datasets: [{
            label: 'Number of Lessons',
            data: lessonStatusData.map(item => item.count),
            backgroundColor: ['#95a5a6', '#f39c12', '#2ecc71', '#e74c3c', '#3498db']
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        },
        plugins: {
            legend: {
                display: false
            }
        }
    }
});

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

// Syllabus Guide Modal
function showSyllabusGuideModal() {
    Swal.fire({
        title: '<i class="fa fa-book" style="color: #667eea;"></i> How Syllabus Management Works?',
        html: `
                <div style="text-align: left; font-size: 13px; max-height: 70vh; overflow-y: auto; padding: 10px;">
                    <!-- Overview -->
                    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 15px; border-radius: 6px; margin-bottom: 20px;">
                        <h4 style="margin: 0 0 10px 0; font-size: 16px; font-weight: bold;"><i class="fa fa-info-circle"></i> What is Syllabus Management?</h4>
                        <p style="margin: 0; font-size: 13px; line-height: 1.6;">
                            A comprehensive system for managing curriculum, lesson plans, resources, and progress tracking. 
                            It helps teachers plan, organize, and track lesson delivery while ensuring curriculum consistency across classes.
                        </p>
                    </div>

                    <!-- Main Components -->
                    <div style="margin-bottom: 20px;">
                        <h5 style="color: #667eea; font-size: 14px; font-weight: bold; margin-bottom: 12px; border-bottom: 2px solid #667eea; padding-bottom: 5px;">
                            <i class="fa fa-puzzle-piece"></i> Main Components
                        </h5>
                        
                        <div style="background: #f8f9fa; padding: 12px; border-radius: 5px; margin-bottom: 10px; border-left: 4px solid #28a745;">
                            <strong style="color: #28a745;"><i class="fa fa-sitemap"></i> Syllabus Mapping</strong>
                            <p style="margin: 5px 0 0 0; font-size: 12px; color: #555;">
                                Define curriculum structure: Class + Subject → Chapter → Topic. Maps what should be taught with estimated hours. 
                                Teachers reference this when creating lesson plans.
                            </p>
                        </div>

                        <div style="background: #f8f9fa; padding: 12px; border-radius: 5px; margin-bottom: 10px; border-left: 4px solid #007bff;">
                            <strong style="color: #007bff;"><i class="fa fa-book"></i> Lesson Plans</strong>
                            <p style="margin: 5px 0 0 0; font-size: 12px; color: #555;">
                                Detailed lesson plans created by teachers. Contains objectives, content, teaching methods, homework, and assessment. 
                                Status flow: <strong>Draft → Pending → Approved → Completed</strong>
                            </p>
                        </div>

                        <div style="background: #f8f9fa; padding: 12px; border-radius: 5px; margin-bottom: 10px; border-left: 4px solid #ffc107;">
                            <strong style="color: #ffc107;"><i class="fa fa-folder-open"></i> Lesson Resources</strong>
                            <p style="margin: 5px 0 0 0; font-size: 12px; color: #555;">
                                Files, videos, links, and materials attached to lesson plans. Supports documents, videos, audio, images, and external links.
                            </p>
                        </div>

                        <div style="background: #f8f9fa; padding: 12px; border-radius: 5px; margin-bottom: 10px; border-left: 4px solid #dc3545;">
                            <strong style="color: #dc3545;"><i class="fa fa-check-circle"></i> Approval System</strong>
                            <p style="margin: 5px 0 0 0; font-size: 12px; color: #555;">
                                Admin/Principal reviews and approves lesson plans. If an approved lesson is edited, it requires re-approval with change history tracking.
                            </p>
                        </div>

                        <div style="background: #f8f9fa; padding: 12px; border-radius: 5px; margin-bottom: 10px; border-left: 4px solid #17a2b8;">
                            <strong style="color: #17a2b8;"><i class="fa fa-line-chart"></i> Progress Tracking</strong>
                            <p style="margin: 5px 0 0 0; font-size: 12px; color: #555;">
                                Track actual lesson completion: percentage, attendance, actual duration, feedback, and challenges faced. 
                                Statuses: Not Started, In Progress, Completed, Postponed.
                            </p>
                        </div>
                    </div>

                    <!-- Workflow -->
                    <div style="margin-bottom: 20px;">
                        <h5 style="color: #667eea; font-size: 14px; font-weight: bold; margin-bottom: 12px; border-bottom: 2px solid #667eea; padding-bottom: 5px;">
                            <i class="fa fa-sitemap"></i> Complete Workflow
                        </h5>
                        <div style="background: #fff; padding: 12px; border-radius: 5px; border: 1px solid #e0e0e0;">
                            <ol style="margin: 0; padding-left: 20px; font-size: 12px; line-height: 2;">
                                <li><strong>Curriculum Planning:</strong> Admin creates syllabus mapping (Class + Subject → Topics)</li>
                                <li><strong>Lesson Creation:</strong> Teacher creates lesson plan based on mapping (Status: <span style="color: #6c757d;">Draft</span>)</li>
                                <li><strong>Submission:</strong> Teacher submits for approval (Status: <span style="color: #f39c12;">Pending</span>)</li>
                                <li><strong>Approval:</strong> Admin reviews and approves (Status: <span style="color: #28a745;">Approved</span>)</li>
                                <li><strong>Teaching:</strong> Teacher teaches lesson and records progress</li>
                                <li><strong>Completion:</strong> Mark lesson as completed with feedback (Status: <span style="color: #6f42c1;">Completed</span>)</li>
                            </ol>
                        </div>
                    </div>

                    <!-- Key Features -->
                    <div style="margin-bottom: 15px;">
                        <h5 style="color: #667eea; font-size: 14px; font-weight: bold; margin-bottom: 12px; border-bottom: 2px solid #667eea; padding-bottom: 5px;">
                            <i class="fa fa-star"></i> Key Features
                        </h5>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; font-size: 12px;">
                            <div style="padding: 8px; background: #f8f9fa; border-radius: 4px;">
                                <i class="fa fa-check text-success"></i> <strong>Approval Workflow</strong><br>
                                <small>Draft → Pending → Approved</small>
                            </div>
                            <div style="padding: 8px; background: #f8f9fa; border-radius: 4px;">
                                <i class="fa fa-history text-info"></i> <strong>Change Tracking</strong><br>
                                <small>Automatic history & version control</small>
                            </div>
                            <div style="padding: 8px; background: #f8f9fa; border-radius: 4px;">
                                <i class="fa fa-file text-warning"></i> <strong>Resource Management</strong><br>
                                <small>Files, videos, links, images</small>
                            </div>
                            <div style="padding: 8px; background: #f8f9fa; border-radius: 4px;">
                                <i class="fa fa-chart-line text-primary"></i> <strong>Progress Monitoring</strong><br>
                                <small>Real-time completion tracking</small>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Tips -->
                    <div style="background: #fff3cd; padding: 12px; border-radius: 5px; border-left: 4px solid #ffc107; margin-top: 15px;">
                        <strong style="color: #856404;"><i class="fa fa-lightbulb-o"></i> Quick Tips:</strong>
                        <ul style="margin: 8px 0 0 0; padding-left: 20px; font-size: 12px; color: #856404;">
                            <li>Subjects are filtered by selected class (from subject_groups table)</li>
                            <li>Editing approved lessons requires re-approval</li>
                            <li>Progress tracking helps monitor curriculum coverage</li>
                            <li>All data is school and session specific</li>
                        </ul>
                    </div>
                </div>
            `,
        width: '900px',
        showCloseButton: true,
        showConfirmButton: true,
        confirmButtonText: '<i class="fa fa-thumbs-up"></i> Got It!',
        confirmButtonColor: '#667eea'
    });
}
</script>