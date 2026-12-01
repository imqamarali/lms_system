<?php

use yii\widgets\LinkPager;

?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
/* Custom scrollbar for modal lists */
.widget-main::-webkit-scrollbar,
#subjectsList::-webkit-scrollbar {
    width: 8px;
}

.widget-main::-webkit-scrollbar-track,
#subjectsList::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.widget-main::-webkit-scrollbar-thumb,
#subjectsList::-webkit-scrollbar-thumb {
    background: #c9c9c9;
    border-radius: 10px;
}

.widget-main::-webkit-scrollbar-thumb:hover,
#subjectsList::-webkit-scrollbar-thumb:hover {
    background: #999;
}

/* SweetAlert custom container padding */
.swal2-html-container-no-padding {
    padding: 0 !important;
}

/* Action buttons spacing */
.action-buttons a {
    margin: 0 5px;
    display: inline-block;
}

.action-buttons a:hover {
    text-decoration: none;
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
                <li class="active">Academic Dashboard</li>
            </ul>

            <div class="nav-search" id="nav-search">
                <span class="input-icon">
                    <?php if ($isAdmin): ?>
                    <a href="index.php?r=imports/index" class="btn btn-purple btn-sm"
                        style="background: #9B59B6; color: white; margin-right: 5px;">
                        <span class="ace-icon fa fa-upload icon-on-left"></span>
                        Import Data
                    </a>
                    <?php if ($can['can_delete'] == '1'): ?>
                    <button type="button" class="btn btn-danger btn-sm" onclick="confirmTruncateAcademicRecords()"
                        style="margin-right: 5px;">
                        <span class="ace-icon fa fa-trash icon-on-left"></span>
                        Truncate Academic Records
                    </button>
                    <?php endif; ?>
                    <?php endif; ?>
                    <button type="button" class="btn btn-info btn-sm" onclick="showAcademicGuideModal()">
                        <span class="ace-icon fa fa-question-circle icon-on-left"></span>
                        How Academic Works?
                    </button>
                </span>
            </div>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-xs-12">
                    <!-- Role-based info alert -->
                    <?php if ($isTeacher): ?>
                    <div class="alert alert-info" style="margin-bottom: 20px;">
                        <button type="button" class="close" data-dismiss="alert">
                            <i class="ace-icon fa fa-times"></i>
                        </button>
                        <i class="ace-icon fa fa-info-circle"></i>
                        <strong>Teacher View:</strong> You are viewing data for classes, sections, and subjects assigned
                        to you.
                        To see all school data, please contact your administrator.
                    </div>
                    <?php elseif ($isStudent): ?>
                    <div class="alert alert-success" style="margin-bottom: 20px;">
                        <button type="button" class="close" data-dismiss="alert">
                            <i class="ace-icon fa fa-times"></i>
                        </button>
                        <i class="ace-icon fa fa-graduation-cap"></i>
                        <strong>Student View:</strong> You are viewing information about your class, teachers, and
                        subjects.
                    </div>
                    <?php elseif (!$isAdmin): ?>
                    <div class="alert alert-info" style="margin-bottom: 20px;">
                        <button type="button" class="close" data-dismiss="alert">
                            <i class="ace-icon fa fa-times"></i>
                        </button>
                        <i class="ace-icon fa fa-info-circle"></i>
                        <strong>Note:</strong> You are viewing academic data based on your role permissions.
                    </div>
                    <?php endif; ?>

                    <!-- Academic Quick Actions -->
                    <div class="widget-box" style="margin-bottom: 20px;">
                        <div class="widget-header widget-header-small widget-header widget-header-small-flat">
                            <h4 class="widget-title">
                                <i class="ace-icon fa fa-bolt orange"></i>
                                Academic Quick Actions
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-8">
                                <div class="btn-group">
                                    <?php
                                    $menus = Yii::$app->Permissions->getPermission(7); // Academic module_id = 7
                                    foreach ($menus as $menu) {
                                        // Skip dashboard feature from quick actions (id=1181)
                                        if ($menu['id'] == 1181) continue;

                                        // Determine button color based on feature
                                        $btnClass = 'btn btn-sm btn-white btn-info';
                                        if (in_array($menu['id'], [1182, 1183, 1184])) { // Subjects, Classes, Sections
                                            $btnClass = 'btn btn-sm btn-white btn-primary';
                                        } elseif (in_array($menu['id'], [1185, 1186, 1187])) { // Timetable related
                                            $btnClass = 'btn btn-sm btn-white btn-success';
                                        } elseif (in_array($menu['id'], [1188, 1189])) { // Groups and Promotion
                                            $btnClass = 'btn btn-sm btn-white btn-warning';
                                        } elseif ($menu['id'] == 1190) { // Reports
                                            $btnClass = 'btn btn-sm btn-white btn-danger';
                                        }

                                        // Determine href/onclick handler based on feature ID
                                        $onclick = '';
                                        $href = 'javascript:void(0);';

                                        // if ($menu['id'] == 1182) { // Subjects
                                        //     $href = 'index.php?r=academic/subjects';
                                        // } elseif ($menu['id'] == 1183) { // Classes
                                        //     $href = 'index.php?r=academic/classes';
                                        // } elseif ($menu['id'] == 1184) { // Sections
                                        //     $href = 'index.php?r=academic/sections';
                                        // } elseif ($menu['id'] == 1185) { // Timetable
                                        //     $href = 'index.php?r=academic/timetable';
                                        // } elseif ($menu['id'] == 1186) { // Assign Class Teacher
                                        //     $onclick = 'onclick="showAssignTeacherModal()"';
                                        // } elseif ($menu['id'] == 1187) { // Teacher Timetable
                                        //     $onclick = 'onclick="showTeacherTimetableModal()"';
                                        // } elseif ($menu['id'] == 1188) { // Subject Groups
                                        //     $onclick = 'onclick="showSubjectGroupModal()"';
                                        // } elseif ($menu['id'] == 1189) { // Promote Students
                                        //     $onclick = 'onclick="showPromoteStudentsModal()"';
                                        // } elseif ($menu['id'] == 1190) { // Reports
                                        //     $onclick = 'onclick="showAcademicReportsModal()"';
                                        // }
                                        $href = 'index.php?r=' . $menu['link'];

                                        echo '<a style="font-size:smaller" target="_blank" href="' . $href . '" ' . $onclick . ' class="' . $btnClass . '">';
                                        echo '<i class="ace-icon ' . ($menu['icon'] ?? 'fa fa-circle') . '"></i> ';
                                        echo $menu['name'];
                                        echo '</a>';
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="row">
                        <div class="col-sm-6 col-md-9">
                            <div class="row">
                                <div class="col-sm-6 col-md-4">
                                    <div class="widget-box">
                                        <div class="widget-header widget-header-small">
                                            <h4 class="widget-title lighter smaller">
                                                <i class="ace-icon fa fa-building blue"></i>
                                                <?= $isStudent ? 'My Class' : ($isTeacher ? 'My Classes' : 'Total Classes') ?>
                                            </h4>
                                        </div>
                                        <div class="widget-body">
                                            <div class="widget-main">
                                                <div class="infobox infobox-blue">
                                                    <div class="infobox-icon">
                                                        <i class="ace-icon fa fa-building"></i>
                                                    </div>
                                                    <div class="infobox-data">
                                                        <span
                                                            class="infobox-data-number"><?= $stats['total_classes'] ?></span>
                                                        <div class="infobox-content">
                                                            <?php if ($isAdmin): ?>
                                                            <a href="index.php?r=academic/classes">Manage Classes</a>
                                                            <?php elseif ($isStudent): ?>
                                                            Enrolled class
                                                            <?php else: ?>
                                                            <?= $isTeacher ? 'Classes I teach' : 'View Classes' ?>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-6 col-md-4">
                                    <div class="widget-box">
                                        <div class="widget-header widget-header-small">
                                            <h4 class="widget-title lighter smaller">
                                                <i class="ace-icon fa fa-th green"></i>
                                                <?= $isStudent ? 'My Section' : ($isTeacher ? 'My Sections' : 'Total Sections') ?>
                                            </h4>
                                        </div>
                                        <div class="widget-body">
                                            <div class="widget-main">
                                                <div class="infobox infobox-green">
                                                    <div class="infobox-icon">
                                                        <i class="ace-icon fa fa-th"></i>
                                                    </div>
                                                    <div class="infobox-data">
                                                        <span
                                                            class="infobox-data-number"><?= $stats['total_sections'] ?></span>
                                                        <div class="infobox-content">
                                                            <?php if ($isAdmin): ?>
                                                            <a href="index.php?r=academic/sections">View Sections</a>
                                                            <?php elseif ($isStudent): ?>
                                                            My section
                                                            <?php else: ?>
                                                            <?= $isTeacher ? 'Sections I teach' : 'View Sections' ?>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-6 col-md-4">
                                    <div class="widget-box">
                                        <div class="widget-header widget-header-small">
                                            <h4 class="widget-title lighter smaller">
                                                <i class="ace-icon fa fa-book orange"></i>
                                                <?= $isStudent ? 'My Subjects' : ($isTeacher ? 'My Subjects' : 'Total Subjects') ?>
                                            </h4>
                                        </div>
                                        <div class="widget-body">
                                            <div class="widget-main">
                                                <div class="infobox infobox-orange">
                                                    <div class="infobox-icon">
                                                        <i class="ace-icon fa fa-book"></i>
                                                    </div>
                                                    <div class="infobox-data">
                                                        <span
                                                            class="infobox-data-number"><?= $stats['total_subjects'] ?></span>
                                                        <div class="infobox-content">
                                                            <?php if ($isAdmin): ?>
                                                            <a href="index.php?r=academic/subjects">Manage Subjects</a>
                                                            <?php elseif ($isStudent): ?>
                                                            Subjects in my class
                                                            <?php else: ?>
                                                            <?= $isTeacher ? 'Subjects I teach' : 'View Subjects' ?>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6 col-md-4">
                                    <div class="widget-box">
                                        <div class="widget-header widget-header-small">
                                            <h4 class="widget-title lighter smaller">
                                                <i class="ace-icon fa fa-user green"></i>
                                                <?= $isStudent ? 'My Teachers' : ($isTeacher ? 'Fellow Teachers' : 'Active Teachers') ?>
                                            </h4>
                                        </div>
                                        <div class="widget-body">
                                            <div class="widget-main">
                                                <div class="infobox infobox-green">
                                                    <div class="infobox-icon">
                                                        <i class="ace-icon fa fa-user"></i>
                                                    </div>
                                                    <div class="infobox-data">
                                                        <span
                                                            class="infobox-data-number"><?= $stats['active_teachers'] ?></span>
                                                        <div class="infobox-content">
                                                            <?= $isStudent ? 'Teaching me' : 'Teaching staff' ?></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-6 col-md-4">
                                    <div class="widget-box">
                                        <div class="widget-header widget-header-small">
                                            <h4 class="widget-title lighter smaller">
                                                <i class="ace-icon fa fa-calendar red"></i>
                                                <?= $isStudent ? 'My Schedule' : ($isTeacher ? 'My Schedule' : 'Timetables') ?>
                                            </h4>
                                        </div>
                                        <div class="widget-body">
                                            <div class="widget-main">
                                                <div class="infobox infobox-red">
                                                    <div class="infobox-icon">
                                                        <i class="ace-icon fa fa-calendar"></i>
                                                    </div>
                                                    <div class="infobox-data">
                                                        <span
                                                            class="infobox-data-number"><?= $stats['total_timetables'] ?></span>
                                                        <div class="infobox-content">
                                                            <?php if ($isTeacher): ?>
                                                            <a href="index.php?r=academic/teacherstimetable">My
                                                                Timetable</a>
                                                            <?php elseif ($isStudent): ?>
                                                            Class periods
                                                            <?php else: ?>
                                                            <a href="index.php?r=academic/timetable">View Timetables</a>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-6 col-md-4">
                                    <div class="widget-box">
                                        <div class="widget-header widget-header-small">
                                            <h4 class="widget-title lighter smaller">
                                                <i class="ace-icon fa fa-layer-group blue"></i>
                                                Subject Groups
                                            </h4>
                                        </div>
                                        <div class="widget-body">
                                            <div class="widget-main">
                                                <div class="infobox infobox-blue">
                                                    <div class="infobox-icon">
                                                        <i class="ace-icon fa fa-layer-group"></i>
                                                    </div>
                                                    <div class="infobox-data">
                                                        <span
                                                            class="infobox-data-number"><?= $stats['total_subject_groups'] ?></span>
                                                        <div class="infobox-content">
                                                            <a href="index.php?r=academic/subjectgroup">Manage
                                                                Groups</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="widget-box">
                                        <div class="widget-header widget-header-small">
                                            <h4 class="widget-title">
                                                <i class="ace-icon fa fa-pie-chart"></i>
                                                <?= $isStudent ? 'My Class - Student Distribution' : ($isTeacher ? 'My Classes - Student Distribution' : 'Class-wise Student Distribution') ?>
                                            </h4>
                                        </div>
                                        <div class="widget-body">
                                            <div class="widget-main padding-8">
                                                <canvas id="classDistChart" style="height: 300px;"></canvas>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-6">
                                    <div class="widget-box">
                                        <div class="widget-header widget-header-small">
                                            <h4 class="widget-title">
                                                <i class="ace-icon fa fa-bar-chart"></i>
                                                <?= $isStudent ? 'My Teachers Workload' : ($isTeacher ? 'My Workload' : 'Teacher Workload') ?>
                                            </h4>
                                        </div>
                                        <div class="widget-body">
                                            <div class="widget-main padding-8">
                                                <canvas id="teacherWorkloadChart" style="height: 300px;"></canvas>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Right Column - Lesson Plans Stats -->
                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box" style="min-height: 100%;">
                                <div class="widget-header widget-header-small">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-book purple"></i>
                                        Lesson Plans
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <!-- Classes with Lesson Plans -->
                                        <div style="margin-bottom: 15px;">
                                            <div
                                                style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 12px; border-radius: 5px; color: white;">
                                                <div
                                                    style="display: flex; align-items: center; justify-content: space-between;">
                                                    <div>
                                                        <div style="font-size: 11px; opacity: 0.9;">Classes with Plans
                                                        </div>
                                                        <div style="font-size: 20px; font-weight: bold;">
                                                            <?= $stats['classes_with_lesson_plans'] ?? 0 ?></div>
                                                    </div>
                                                    <i class="ace-icon fa fa-building"
                                                        style="font-size: 24px; opacity: 0.7;"></i>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Pending Approvals -->
                                        <div style="margin-bottom: 15px;">
                                            <div
                                                style="background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%); padding: 12px; border-radius: 5px; color: white;">
                                                <div
                                                    style="display: flex; align-items: center; justify-content: space-between;">
                                                    <div>
                                                        <div style="font-size: 11px; opacity: 0.9;">Pending Approvals
                                                        </div>
                                                        <div style="font-size: 20px; font-weight: bold;">
                                                            <?= $stats['pending_approvals'] ?? 0 ?></div>
                                                    </div>
                                                    <i class="ace-icon fa fa-hourglass-half"
                                                        style="font-size: 24px; opacity: 0.7;"></i>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Overall Progress -->
                                        <div style="margin-bottom: 15px;">
                                            <div
                                                style="background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%); padding: 12px; border-radius: 5px; color: white;">
                                                <div
                                                    style="display: flex; align-items: center; justify-content: space-between;">
                                                    <div>
                                                        <div style="font-size: 11px; opacity: 0.9;">Overall Progress
                                                        </div>
                                                        <div style="font-size: 20px; font-weight: bold;">
                                                            <?= $stats['overall_progress'] ?? 0 ?>%</div>
                                                    </div>
                                                    <i class="ace-icon fa fa-line-chart"
                                                        style="font-size: 24px; opacity: 0.7;"></i>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Progress Graph by Class -->
                                        <div style="margin-top: 20px;">
                                            <h5 style="font-size: 12px; margin-bottom: 10px; color: #555;">
                                                <i class="ace-icon fa fa-bar-chart"></i> Progress by Class
                                            </h5>
                                            <canvas id="lessonProgressByClassChart" style="max-height: 250px;"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Recent Activities and Top Classes -->
                    <div class="row">
                        <div class="col-sm-8">
                            <div class="widget-box">
                                <div class="widget-header widget-header-small">
                                    <h4 class="widget-title">
                                        <i class="ace-icon fa fa-history"></i>
                                        <?= $isTeacher ? 'My Recent Activities' : 'Recent Academic Activities' ?>
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main padding-4">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Activity</th>
                                                        <th>User</th>
                                                        <th>Date</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php if (empty($recentActivities)): ?>
                                                    <tr>
                                                        <td colspan="4" class="text-center">No recent activities
                                                            found
                                                        </td>
                                                    </tr>
                                                    <?php else: ?>
                                                    <?php foreach ($recentActivities as $activity): ?>
                                                    <tr>
                                                        <td>
                                                            <strong><?= htmlspecialchars($activity['description']) ?></strong>
                                                        </td>
                                                        <td><?= htmlspecialchars($activity['user_name'] ?? 'System') ?>
                                                        </td>
                                                        <td>
                                                            <small><?= date('M d, Y h:i A', strtotime($activity['created_at'])) ?></small>
                                                        </td>
                                                        <td>
                                                            <span class="label label-info">
                                                                <?= ucfirst($activity['action_type']) ?>
                                                            </span>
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
                                        <?= $isStudent ? 'My Class Details' : ($isTeacher ? 'My Classes' : 'Top Classes by Students') ?>
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main padding-6">
                                        <?php if (empty($classDistribution)): ?>
                                        <p class="text-center" style="padding: 20px;">
                                            <?= $isStudent ? 'You are not enrolled in any class yet' : ($isTeacher ? 'No classes assigned to you yet' : 'No classes found') ?>
                                        </p>
                                        <?php else: ?>
                                        <div class="itemdiv dialogdiv">
                                            <?php foreach (array_slice($classDistribution, 0, 5) as $class): ?>
                                            <div class="body">
                                                <div class="name">
                                                    <i class="fa fa-building blue"></i>
                                                    <?php if ($isAdmin): ?>
                                                    <a
                                                        href="index.php?r=academic/classes"><?= htmlspecialchars($class['class_name']) ?></a>
                                                    <?php else: ?>
                                                    <?= htmlspecialchars($class['class_name']) ?>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="text">
                                                    <small class="grey">
                                                        <?= $class['student_count'] ?> students •
                                                        <?= $class['section_count'] ?> sections
                                                    </small>
                                                </div>
                                            </div>
                                            <?php endforeach; ?>
                                        </div>
                                        <?php if ($isAdmin): ?>
                                        <div class="text-center" style="padding-top: 10px;">
                                            <a href="index.php?r=academic/classes" class="btn btn-xs btn-primary">
                                                View All Classes
                                            </a>
                                        </div>
                                        <?php endif; ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- /.page-content -->
    </div>
</div>

<script>
// Class Distribution Chart
const classDistCtx = document.getElementById('classDistChart').getContext('2d');
const classData = <?= json_encode($classDistribution) ?>;
const classChart = new Chart(classDistCtx, {
    type: 'doughnut',
    data: {
        labels: classData.map(item => item.class_name),
        datasets: [{
            data: classData.map(item => item.student_count),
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

// Teacher Workload Chart
const teacherWorkloadCtx = document.getElementById('teacherWorkloadChart').getContext('2d');
const teacherData = <?= json_encode($teacherWorkload) ?>;
const teacherChart = new Chart(teacherWorkloadCtx, {
    type: 'bar',
    data: {
        labels: teacherData.map(item => item.teacher_name),
        datasets: [{
            label: 'Periods/Week',
            data: teacherData.map(item => item.timetable_periods),
            backgroundColor: '#4dabf7'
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

// Lesson Progress by Class Chart
const progressByClassData = <?= json_encode($stats['progress_by_class'] ?? []) ?>;
if (progressByClassData && progressByClassData.length > 0) {
    const progressCtx = document.getElementById('lessonProgressByClassChart');
    if (progressCtx) {
        const progressChart = new Chart(progressCtx.getContext('2d'), {
            type: 'bar',
            data: {
                labels: progressByClassData.map(item => item.class_name || 'Class ' + item.class_id),
                datasets: [{
                    label: 'Progress %',
                    data: progressByClassData.map(item => {
                        const total = parseInt(item.total_lessons) || 0;
                        const completed = parseInt(item.completed_lessons) || 0;
                        return total > 0 ? Math.round((completed / total) * 100) : 0;
                    }),
                    backgroundColor: progressByClassData.map((item, index) => {
                        const total = parseInt(item.total_lessons) || 0;
                        const completed = parseInt(item.completed_lessons) || 0;
                        const progress = total > 0 ? (completed / total) * 100 : 0;
                        // Green gradient based on progress
                        if (progress >= 80) return '#2ecc71';
                        if (progress >= 50) return '#f39c12';
                        if (progress >= 25) return '#e67e22';
                        return '#e74c3c';
                    }),
                    borderColor: progressByClassData.map((item, index) => {
                        const total = parseInt(item.total_lessons) || 0;
                        const completed = parseInt(item.completed_lessons) || 0;
                        const progress = total > 0 ? (completed / total) * 100 : 0;
                        if (progress >= 80) return '#27ae60';
                        if (progress >= 50) return '#d68910';
                        if (progress >= 25) return '#d35400';
                        return '#c0392b';
                    }),
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                indexAxis: 'y',
                scales: {
                    x: {
                        beginAtZero: true,
                        max: 100,
                        ticks: {
                            callback: function(value) {
                                return value + '%';
                            }
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const index = context.dataIndex;
                                const item = progressByClassData[index];
                                const total = parseInt(item.total_lessons) || 0;
                                const completed = parseInt(item.completed_lessons) || 0;
                                return `Progress: ${context.parsed.x}% (${completed}/${total} lessons)`;
                            }
                        }
                    }
                }
            }
        });
    }
} else {
    // Show message if no data
    const progressCtx = document.getElementById('lessonProgressByClassChart');
    if (progressCtx) {
        progressCtx.parentElement.innerHTML =
            '<div style="text-align: center; padding: 20px; color: #999; font-size: 12px;">No lesson plan data available</div>';
    }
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

// ========================================
// SUBJECTS, CLASSES, SECTIONS - Now use dedicated pages
// The following modal functions are DEPRECATED
// Use: index.php?r=academic/subjects, index.php?r=academic/classes, index.php?r=academic/sections
// ========================================

// DEPRECATED: Use index.php?r=academic/subjects instead
function showSubjectModal() {
    window.location.href = 'index.php?r=academic/subjects';
    return;

    // OLD MODAL CODE BELOW (DEPRECATED) 
    /*
    // Fetch existing subjects first
    $.ajax({
        url: 'index.php?r=academic/subjects',
        type: 'GET',
        success: function(response) {
            displaySubjectsModal(response);
        },
        error: function() {
            displaySubjectsModal('');
        }
    });
}

function displaySubjectsModal(data) {
    Swal.fire({
        html: `
            <div class="widget-box">
                <div class="widget-header widget-header-small widget-header widget-header-small-flat">
                    <h4 class="widget-title">
                        <i class="ace-icon fa fa-book"></i>
                        Manage Subjects
                    </h4>
                    <div class="widget-toolbar">

                        <button type="button" onclick="showAddSubjectModal()" class="swal2-cancel btn-sm swal2-styled" aria-label="" style="background: #669fc7; display: inline-block; --swal2-action-button-focus-box-shadow: 0 0 0 3px rgba(12, 110, 196, 0.83);">
                            <i class="ace-icon fa fa-plus-circle"></i>
                            Add New
                        </button>
                        <button type="button" class="swal2-cancel btn-sm swal2-styled" aria-label="" style="display: inline-block; --swal2-action-button-focus-box-shadow: 0 0 0 3px rgba(110, 120, 129, 0.5);"><i class="ace-icon fa fa-times"></i> Close</button>
                </div>
                </div>
                <div class="widget-body" style="padding: 0;">
                    <div class="widget-main" style="padding: 20px;">
                        <div id="subjectsList" style="min-height: 400px; max-height: 500px; overflow-y: auto;">
                    <div class="text-center" style="padding: 40px 20px;">
                        <i class="ace-icon fa fa-spinner fa-spin fa-2x orange"></i>
                        <p style="margin-top: 10px; color: #999;">Loading subjects...</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `,
        width: '1000px',
        padding: 0,
        showConfirmButton: false,
        showCancelButton: false,
        customClass: {
            popup: 'swal2-noanimation'
        },
        didOpen: () => {
            loadSubjectsList();
        }
    });
}

function showAddSubjectModal() {
    Swal.fire({
        html: `
            <div class="widget-box">
                <div class="widget-header widget-header-small widget-header widget-header-small-flat">
                    <h4 class="widget-title">
                        <i class="ace-icon fa fa-plus-circle"></i>
                        Add New Subject
                    </h4>
                    <div class="widget-toolbar">

                        <button type="button" onclick="saveSubjectFromAddModal()" class="swal2-cancel btn-sm swal2-styled" aria-label="" style="background: #669fc7; display: inline-block; --swal2-action-button-focus-box-shadow: 0 0 0 3px rgba(12, 110, 196, 0.83);">
                            <i class="ace-icon fa fa-save"></i>
                            Save
                        </button>
                        

                        <button type="button" onclick="Swal.close()" class="swal2-cancel btn-sm swal2-styled" aria-label="" style="display: inline-block; --swal2-action-button-focus-box-shadow: 0 0 0 3px rgba(110, 120, 129, 0.5);"><i class="ace-icon fa fa-times"></i> Close</button>
                        
                    </div>
                </div>
                
                <div class="widget-body" style="padding: 0;">
                    <div class="widget-main" style="padding: 20px;">
                        <form id="subjectForm">
                            <div class="form-group">
                                <label>Subject Name <span class="red">*</span></label>
                                <input type="text" class="form-control" id="subject_name" name="subject_name" 
                                    placeholder="e.g., Mathematics, Science" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Subject Code</label>
                                <input type="text" class="form-control" id="subject_code" name="subject_code" 
                                    placeholder="e.g., MATH101">
                            </div>
                            
                            <div class="form-group">
                                <label>Description</label>
                                <textarea class="form-control" id="subject_description" name="description" rows="3" 
                                    placeholder="Brief description..."></textarea>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        `,
        width: '500px',
        padding: 0,
        showConfirmButton: false,
        showCancelButton: false,
        customClass: {
            popup: 'swal2-noanimation'
        }
    });
}

function saveSubjectFromAddModal() {
    const name = document.getElementById('subject_name').value;
    if (!name) {
        Swal.fire({
            icon: 'error',
            title: 'Validation Error',
            text: 'Subject name is required',
            timer: 2000
        });
        return;
    }
    const data = {
        subject_name: name,
        subject_code: document.getElementById('subject_code').value,
        description: document.getElementById('subject_description').value
    };
    saveSubject(data);
}

function loadSubjectsList() {
    $.ajax({
        url: 'index.php?r=academic/subjects&json=1',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success && response.data) {
                displaySubjectsTable(response.data);
            } else {
                $('#subjectsList').html('<p class="text-center text-muted">No subjects found</p>');
            }
        },
        error: function() {
            $('#subjectsList').html('<p class="text-center text-danger">Failed to load subjects</p>');
        }
    });
}

function displaySubjectsTable(subjects) {
    if (!subjects || subjects.length === 0) {
        $('#subjectsList').html(`
            <div class="text-center" style="padding: 80px 20px;">
                <i class="ace-icon fa fa-book fa-5x grey" style="color: #e0e0e0;"></i>
                <h4 style="color: #7f8c8d; margin-top: 20px; font-weight: 300;">No Subjects Found</h4>
                <p style="color: #95a5a6; font-size: 14px;">Click "Add New Subject" to create your first subject</p>
            </div>
        `);
        return;
    }

    let html = '<div class="table-responsive" style="overflow-x: auto;">';
    html += '<table class="table table-striped table-bordered table-hover" style="margin-bottom: 0; width: 100%;">';
    html += '<thead style="position: sticky; top: 0; background: white; z-index: 10;">';
    html += '<tr>';
    html +=
        '<th style="width: 35%; text-align: left; padding: 10px; background: #f5f5f5; border-bottom: 2px solid #ddd;">Subject Name</th>';
    html +=
        '<th style="width: 18%; text-align: left; padding: 10px; background: #f5f5f5; border-bottom: 2px solid #ddd;">Code</th>';
    html +=
        '<th style="width: 37%; text-align: left; padding: 10px; background: #f5f5f5; border-bottom: 2px solid #ddd;">Description</th>';
    html +=
        '<th style="width: 10%; text-align: center; padding: 10px; background: #f5f5f5; border-bottom: 2px solid #ddd;">Actions</th>';
    html += '</tr>';
    html += '</thead>';
    html += '<tbody>';

    subjects.forEach(subject => {
        const desc = subject.description ? subject.description : '-';
        html += `<tr>
            <td style="text-align: left; padding: 10px; vertical-align: middle;"><strong>${subject.subject_name}</strong></td>
            <td style="text-align: left; padding: 10px; vertical-align: middle;"><span class="label label-info">${subject.subject_code || '-'}</span></td>
            <td style="text-align: left; padding: 10px; vertical-align: middle;"><small>${desc}</small></td>
            <td style="text-align: center; padding: 10px; vertical-align: middle;">
                <div class="action-buttons">
                    <a href="javascript:void(0);" onclick="editSubject(${subject.id}, '${subject.subject_name.replace(/'/g, "\\'")}', '${(subject.subject_code || '').replace(/'/g, "\\'")}', '${(subject.description || '').replace(/'/g, "\\'")}')" class="blue" title="Edit">
                        <i class="ace-icon fa fa-pencil bigger-130"></i>
                    </a>
                    <a href="javascript:void(0);" onclick="deleteSubjectConfirm(${subject.id}, '${subject.subject_name.replace(/'/g, "\\'")}')" class="red" title="Delete">
                        <i class="ace-icon fa fa-trash-o bigger-130"></i>
                    </a>
                </div>
            </td>
        </tr>`;
    });

    html += '</tbody></table></div>';
    $('#subjectsList').html(html);
}

function editSubject(id, name, code, description) {
    Swal.fire({
        html: `
            <div class="widget-box">
                <div class="widget-header widget-header-small widget-header widget-header-small-flat">
                    <h4 class="widget-title">
                        <i class="ace-icon fa fa-edit"></i>
                        Edit Subject
                    </h4>
                    <div class="widget-toolbar">

                        <button type="button" onclick="updateSubjectFromModal(${id})" class="swal2-cancel btn-sm swal2-styled" aria-label="" style="background: #669fc7; display: inline-block; --swal2-action-button-focus-box-shadow: 0 0 0 3px rgba(12, 110, 196, 0.83);">
                            <i class="ace-icon fa fa-save"></i>
                            Update
                        </button>
                        

                        <button type="button" onclick="Swal.close()" class="swal2-cancel btn-sm swal2-styled" aria-label="" style="display: inline-block; --swal2-action-button-focus-box-shadow: 0 0 0 3px rgba(110, 120, 129, 0.5);"><i class="ace-icon fa fa-times"></i> Close</button>
                        
                    </div>
                </div>
                
                <div class="widget-body" style="padding: 0;">
                    <div class="widget-main" style="padding: 20px;">
                        <form id="editSubjectForm">
                            <input type="hidden" id="edit_subject_id" value="${id}">
                            
                            <div class="form-group">
                                <label>Subject Name <span class="red">*</span></label>
                                <input type="text" class="form-control" id="edit_subject_name" value="${name}" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Subject Code</label>
                                <input type="text" class="form-control" id="edit_subject_code" value="${code}">
                            </div>
                            
                            <div class="form-group">
                                <label>Description</label>
                                <textarea class="form-control" id="edit_subject_description" rows="3">${description}</textarea>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        `,
        width: '500px',
        padding: 0,
        showConfirmButton: false,
        showCancelButton: false,
        customClass: {
            popup: 'swal2-noanimation'
        }
    });
}

function updateSubjectFromModal(id) {
    const updatedName = document.getElementById('edit_subject_name').value;
    if (!updatedName) {
        Swal.fire({
            icon: 'error',
            title: 'Validation Error',
            text: 'Subject name is required',
            timer: 2000
        });
        return;
    }
    const data = {
        subject_id: id,
        subject_name: updatedName,
        subject_code: document.getElementById('edit_subject_code').value,
        description: document.getElementById('edit_subject_description').value
    };
    updateSubject(data);
}

function updateSubject(data) {
    $.ajax({
        url: 'index.php?r=academic/subjects',
        type: 'POST',
        data: data,
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Updated!',
                    text: response.message || 'Subject updated successfully',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    showSubjectModal();
                });
            } else {
                Swal.fire('Error!', response.message || 'Failed to update subject', 'error');
            }
        },
        error: function() {
            Swal.fire('Error!', 'Failed to update subject', 'error');
        }
    });
}

function deleteSubjectConfirm(id, name) {
    Swal.fire({
        title: 'Delete Subject?',
        html: `Are you sure you want to delete <strong>${name}</strong>?<br><small class="text-danger">This action cannot be undone.</small>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e74c3c',
        cancelButtonColor: '#95a5a6',
        confirmButtonText: '<i class="fa fa-trash"></i> Yes, delete it!',
        cancelButtonText: '<i class="fa fa-times"></i> Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: 'index.php?r=academic/subjects',
                type: 'POST',
                data: {
                    delete_subject: true,
                    subject_id: id
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: response.message,
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            loadSubjectsList();
                            showSubjectModal();
                        });
                    } else {
                        Swal.fire('Error!', response.message, 'error');
                    }
                },
                error: function() {
                    Swal.fire('Error!', 'Failed to delete subject', 'error');
                }
            });
        }
    });
}

function saveSubjectFromModal() {
    const name = $('#subject_name').val();
    if (!name) {
        Swal.showValidationMessage('Subject name is required');
        return;
    }

    const data = {
        subject_name: name,
        subject_code: $('#subject_code').val(),
        description: $('#subject_description').val()
    };

    saveSubject(data);
}

function saveSubject(data) {
    $.ajax({
        url: 'index.php?r=academic/subjects',
        type: 'POST',
        data: data,
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: response.message || 'Subject saved successfully',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    showSubjectModal();
                });
            } else {
                Swal.fire('Error!', response.message || 'Failed to save subject', 'error');
            }
        },
        error: function() {
            Swal.fire('Error!', 'Failed to save subject', 'error');
        }
    });
}

*/
}

// DEPRECATED: Use index.php?r=academic/classes instead
function showClassModal() {
    window.location.href = 'index.php?r=academic/classes';
    return;

    // OLD MODAL CODE BELOW (DEPRECATED)
    /*
    const classesData = <?= json_encode($classDistribution) ?>;

    let classesListHtml = '';

    if (classesData && classesData.length > 0) {
        classesListHtml = '<div class="table-responsive" style="overflow-x: auto;">';
        classesListHtml +=
            '<table class="table table-striped table-bordered table-hover" style="margin-bottom: 0; width: 100%;">';
        classesListHtml += '<thead style="position: sticky; top: 0; background: white; z-index: 10;">';
        classesListHtml += '<tr>';
        classesListHtml +=
            '<th style="width: 30%; text-align: left; padding: 10px; background: #f5f5f5; border-bottom: 2px solid #ddd;">Class Name</th>';
        classesListHtml +=
            '<th style="width: 15%; text-align: center; padding: 10px; background: #f5f5f5; border-bottom: 2px solid #ddd;">Students</th>';
        classesListHtml +=
            '<th style="width: 15%; text-align: center; padding: 10px; background: #f5f5f5; border-bottom: 2px solid #ddd;">Sections</th>';
        classesListHtml +=
            '<th style="width: 15%; text-align: center; padding: 10px; background: #f5f5f5; border-bottom: 2px solid #ddd;">Code</th>';
        classesListHtml +=
            '<th style="width: 15%; text-align: center; padding: 10px; background: #f5f5f5; border-bottom: 2px solid #ddd;">Actions</th>';
        classesListHtml += '</tr>';
        classesListHtml += '</thead>';
        classesListHtml += '<tbody>';

        classesData.forEach((cls) => {
            classesListHtml += `<tr>
                <td style="text-align: left; padding: 10px; vertical-align: middle;">
                    <strong><i class="ace-icon fa fa-building blue"></i> ${cls.class_name}</strong>
                </td>
                <td style="text-align: center; padding: 10px; vertical-align: middle;">
                    <span class="badge badge-info" style="background: #4dabf7; color: white; padding: 5px 10px; font-size: 12px;">
                        <i class="fa fa-users"></i> ${cls.student_count}
                    </span>
                </td>
                <td style="text-align: center; padding: 10px; vertical-align: middle;">
                    <span class="badge badge-success" style="background: #51cf66; color: white; padding: 5px 10px; font-size: 12px;">
                        <i class="fa fa-th"></i> ${cls.section_count}
                    </span>
                </td>
                <td style="text-align: center; padding: 10px; vertical-align: middle;">
                    <span class="label label-default">${cls.class_code || '-'}</span>
                </td>
                <td style="text-align: center; padding: 10px; vertical-align: middle;">
                    <div class="action-buttons">
                        <a href="javascript:void(0);" onclick="editClass(${cls.class_id}, '${cls.class_name.replace(/'/g, "\\'")}');" class="blue" title="Edit">
                            <i class="ace-icon fa fa-pencil bigger-130"></i>
                        </a>
                        <a href="javascript:void(0);" onclick="deleteClass(${cls.class_id});" class="red" title="Delete">
                            <i class="ace-icon fa fa-trash-o bigger-130"></i>
                        </a>
                    </div>
                </td>
            </tr>`;
        });

        classesListHtml += '</tbody></table></div>';
    } else {
        classesListHtml = `
            <div class="text-center" style="padding: 80px 20px;">
                <i class="fa fa-building fa-5x" style="color: #e0e0e0;"></i>
                <h4 style="color: #7f8c8d; margin-top: 20px; font-weight: 300;">No Classes Found</h4>
                <p style="color: #95a5a6; font-size: 14px;">Click "Add New" to create your first class</p>
            </div>
        `;
    }

    Swal.fire({
        html: `
            <div class="widget-box">
                <div class="widget-header widget-header-small widget-header widget-header-small-flat">
                    <h4 class="widget-title">
                        <i class="ace-icon fa fa-building"></i>
                        Manage Classes
                    </h4>
                    <div class="widget-toolbar">

                        <button type="button" onclick="showAddClassModal()" class="swal2-cancel btn-sm swal2-styled" aria-label="" style="background: #669fc7; display: inline-block; --swal2-action-button-focus-box-shadow: 0 0 0 3px rgba(12, 110, 196, 0.83);">
                            <i class="ace-icon fa fa-plus-circle"></i>
                            Add New
                        </button>
                        

                        <button type="button" onclick="Swal.close()" class="swal2-cancel btn-sm swal2-styled" aria-label="" style="display: inline-block; --swal2-action-button-focus-box-shadow: 0 0 0 3px rgba(110, 120, 129, 0.5);"><i class="ace-icon fa fa-times"></i> Close</button>
                        
                    </div>
                </div>
                
                <div class="widget-body" style="padding: 0;">
                    <div class="widget-main" style="padding: 20px;">
                        <div id="classesList" style="min-height: 400px; max-height: 500px; overflow-y: auto;">
                            ${classesListHtml}
                        </div>
                    </div>
                </div>
            </div>
            `,
        width: '1000px',
        padding: 0,
        showConfirmButton: false,
        showCancelButton: false,
        customClass: {
            popup: 'swal2-noanimation'
        }
    });
}

function showAddClassModal() {
    Swal.fire({
        html: `
            <div class="widget-box">
                <div class="widget-header widget-header-small widget-header widget-header-small-flat">
                    <h4 class="widget-title">
                        <i class="ace-icon fa fa-plus-circle"></i>
                        Add New Class
                    </h4>
                    <div class="widget-toolbar">

                        <button type="button" onclick="saveClassFromAddModal()" class="swal2-cancel btn-sm swal2-styled" aria-label="" style="background: #669fc7; display: inline-block; --swal2-action-button-focus-box-shadow: 0 0 0 3px rgba(12, 110, 196, 0.83);">
                            <i class="ace-icon fa fa-save"></i>
                            Save
                        </button>
                        

                        <button type="button" onclick="Swal.close()" class="swal2-cancel btn-sm swal2-styled" aria-label="" style="display: inline-block; --swal2-action-button-focus-box-shadow: 0 0 0 3px rgba(110, 120, 129, 0.5);"><i class="ace-icon fa fa-times"></i> Close</button>
                        
                </div>
                </div>
                
                <div class="widget-body" style="padding: 0;">
                    <div class="widget-main" style="padding: 20px;">
                        <form id="classForm">
                            <div class="row">
                                <div class="col-md-6">
                                    <label>Class Name <span class="red">*</span></label>
                                    <input type="text" class="form-control" id="class_name" placeholder="e.g., Class 1, Grade 5" required>
                                </div>
                                <div class="col-md-6">
                                    <label>Class Code</label>
                                    <input type="text" class="form-control" id="class_code" placeholder="e.g., C1, G5">
                                </div>
                            </div>
                            <label style="margin-top: 8px;">Total Seats</label>
                            <input type="number" class="form-control" id="total_seats" placeholder="e.g., 30">
                            <label style="margin-top: 8px;">Description</label>
                            <textarea class="form-control" id="class_description" rows="3" placeholder="Brief description..."></textarea>
                        </form>
                    </div>
                </div>
            </div>
        `,
        width: '650px',
        padding: 0,
        showConfirmButton: false,
        showCancelButton: false,
        customClass: {
            popup: 'swal2-noanimation'
        }
    });
}

function saveClassFromAddModal() {
    const name = document.getElementById('class_name').value;
    if (!name) {
        Swal.fire({
            icon: 'error',
            title: 'Validation Error',
            text: 'Class name is required',
            timer: 2000
        });
        return;
    }
    const data = {
        class_name: name,
        class_code: document.getElementById('class_code').value,
        total_seats: document.getElementById('total_seats').value,
        description: document.getElementById('class_description').value
    };
    saveClass(data);
}

function saveClassFromModal() {
    const name = $('#class_name').val();
    if (!name) {
        Swal.showValidationMessage('Class name is required');
        return;
    }

    const data = {
        class_name: name,
        class_code: $('#class_code').val(),
        total_seats: $('#total_seats').val(),
        description: $('#class_description').val()
    };

    saveClass(data);
}

function editClass(classId, className) {
    // First, get full class details
    const classData = <?= json_encode($classDistribution) ?>;
    const classItem = classData.find(c => c.class_id == classId);

    if (!classItem) {
        Swal.fire('Error', 'Class not found', 'error');
        return;
    }

    Swal.fire({
        html: `
            <div class="widget-box">
                <div class="widget-header widget-header-small widget-header widget-header-small-flat">
                    <h4 class="widget-title">
                        <i class="ace-icon fa fa-edit"></i>
                        Edit Class: ${className}
                    </h4>
                    <div class="widget-toolbar">

                        <button type="button" onclick="updateClassFromModal(${classId})" class="swal2-cancel btn-sm swal2-styled" aria-label="" style="background: #669fc7; display: inline-block; --swal2-action-button-focus-box-shadow: 0 0 0 3px rgba(12, 110, 196, 0.83);">
                            <i class="ace-icon fa fa-save"></i>
                            Update
                        </button>
                        <button type="button" onclick="Swal.close()" class="swal2-cancel btn-sm swal2-styled" aria-label="" style="display: inline-block; --swal2-action-button-focus-box-shadow: 0 0 0 3px rgba(110, 120, 129, 0.5);"><i class="ace-icon fa fa-times"></i> Close</button>
                </div>
                </div>
                <div class="widget-body" style="padding: 0;">
                    <div class="widget-main" style="padding: 20px;">
                        <div class="alert" style="background: linear-gradient(135deg, #667eea15 0%, #764ba215 100%); border-left: 4px solid #667eea; margin-bottom: 20px; padding: 12px;">
                            <i class="fa fa-info-circle" style="color: #667eea;"></i>
                            <strong style="color: #667eea;">${classItem.student_count}</strong> students enrolled • 
                            <strong style="color: #667eea;">${classItem.section_count}</strong> sections
                        </div>
                        <form id="editClassForm">
                            <input type="hidden" id="edit_class_id" value="${classId}">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">
                                            <i class="fa fa-building text-primary"></i> Class Name <span style="color:#e74c3c;">*</span>
                                        </label>
                                        <input type="text" class="form-control" id="edit_class_name" value="${className}" 
                                            style="height: 40px; font-size: 14px;" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">
                                            <i class="fa fa-tag text-info"></i> Class Code
                                        </label>
                                        <input type="text" class="form-control" id="edit_class_code" value="${classItem.class_code || ''}"
                                            style="height: 40px; font-size: 14px;">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">
                                    <i class="fa fa-users text-success"></i> Total Seats
                                </label>
                                <input type="number" class="form-control" id="edit_total_seats" value="${classItem.total_seats || ''}" placeholder="30"
                                    style="height: 40px; font-size: 14px;">
                            </div>
                            <div class="form-group">
                                <label style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">
                                    <i class="fa fa-align-left text-warning"></i> Description
                                </label>
                                <textarea class="form-control" id="edit_class_description" rows="3"
                                    style="font-size: 14px;">${classItem.description || ''}</textarea>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        `,
        width: '650px',
        padding: 0,
        showConfirmButton: false,
        showCancelButton: false,
        customClass: {
            popup: 'swal2-noanimation'
        }
    });
}

function updateClassFromModal(classId) {
    const updatedName = document.getElementById('edit_class_name').value;
    if (!updatedName) {
        Swal.fire({
            icon: 'error',
            title: 'Validation Error',
            text: 'Class name is required',
            timer: 2000
        });
        return;
    }
    const data = {
        class_id: classId,
        class_name: updatedName,
        class_code: document.getElementById('edit_class_code').value,
        total_seats: document.getElementById('edit_total_seats').value,
        description: document.getElementById('edit_class_description').value
    };
    updateClass(data);
}

function updateClass(data) {
    $.ajax({
        url: 'index.php?r=academic/classes',
        type: 'POST',
        data: data,
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Updated!',
                    text: response.message || 'Class updated successfully',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
            } else {
                Swal.fire('Error!', response.message || 'Failed to update class', 'error');
            }
        },
        error: function() {
            Swal.fire('Error!', 'Failed to update class', 'error');
        }
    });
}

function deleteClass(classId) {
    Swal.fire({
        title: 'Delete Class?',
        html: 'Are you sure you want to delete this class?<br><small class="text-danger">This action cannot be undone.</small>',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e74c3c',
        cancelButtonColor: '#95a5a6',
        confirmButtonText: '<i class="fa fa-trash"></i> Yes, delete it!',
        cancelButtonText: '<i class="fa fa-times"></i> Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: 'index.php?r=academic/classes',
                type: 'POST',
                data: {
                    delete_class: true,
                    class_id: classId
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: response.message,
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Error!', response.message, 'error');
                    }
                },
                error: function() {
                    Swal.fire('Error!', 'Failed to delete class', 'error');
                }
            });
        }
    });
}

function saveClass(data) {
    $.ajax({
        url: 'index.php?r=academic/classes',
        type: 'POST',
        data: data,
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: response.message || 'Class saved successfully',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
            } else {
                Swal.fire('Error!', response.message || 'Failed to save class', 'error');
            }
        },
        error: function() {
            Swal.fire('Error!', 'Failed to save class', 'error');
        }
    });
}

*/
}

// DEPRECATED: Use index.php?r=academic/sections instead
function showSectionModal() {
    window.location.href = 'index.php?r=academic/sections';
    return;

    // OLD MODAL CODE BELOW (DEPRECATED)
    /*
    showSectionModalWithClasses();
}

function showSectionModalWithClasses() {
    const classesData = <?= json_encode($classDistribution) ?>;

    let sectionsListHtml = '';
    if (classesData.length === 0) {
        sectionsListHtml = `
            <div class="text-center" style="padding: 80px 20px;">
                <i class="fa fa-building fa-5x" style="color: #e0e0e0;"></i>
                <h4 style="color: #7f8c8d; margin-top: 20px; font-weight: 300;">No Classes Found</h4>
                <p style="color: #95a5a6; font-size: 14px;">Please add classes first before creating sections</p>
            </div>
        `;
    } else {
        sectionsListHtml = `
            <div class="text-center" style="padding: 40px 20px;">
                <i class="ace-icon fa fa-spinner fa-spin fa-2x orange"></i>
                <p style="margin-top: 10px; color: #999;">Loading sections...</p>
            </div>
        `;
    }

    Swal.fire({
        html: `
            <div class="widget-box">
                <div class="widget-header widget-header-small widget-header widget-header-small-flat">
                    <h4 class="widget-title">
                        <i class="ace-icon fa fa-th"></i>
                        Manage Sections
                    </h4>
                    <div class="widget-toolbar">

                        <button type="button" onclick="showAddSectionModal()" class="swal2-cancel btn-sm swal2-styled" aria-label="" style="background: #669fc7; display: inline-block; --swal2-action-button-focus-box-shadow: 0 0 0 3px rgba(12, 110, 196, 0.83);" ${classesData.length === 0 ? 'disabled' : ''}>
                            <i class="ace-icon fa fa-plus-circle"></i>
                            Add New
                        </button>
                        

                        <button type="button" onclick="Swal.close()" class="swal2-cancel btn-sm swal2-styled" aria-label="" style="display: inline-block; --swal2-action-button-focus-box-shadow: 0 0 0 3px rgba(110, 120, 129, 0.5);"><i class="ace-icon fa fa-times"></i> Close</button>
                        
                    </div>
                </div>
                
                <div class="widget-body" style="padding: 0;">
                    <div class="widget-main" style="padding: 20px;">
                        <div id="sectionsList" style="min-height: 400px; max-height: 500px; overflow-y: auto;">
                            ${sectionsListHtml}
                        </div>
                    </div>
                </div>
            </div>
        `,
        width: '1000px',
        padding: 0,
        showConfirmButton: false,
        showCancelButton: false,
        customClass: {
            popup: 'swal2-noanimation'
        },
        didOpen: () => {
            if (classesData.length > 0) {
                loadSectionsList();
            }
        }
    });
}

function showAddSectionModal() {
    const classesData = <?= json_encode($classDistribution) ?>;

    let classOptions = '<option value="">-- Select Class --</option>';
    classesData.forEach(cls => {
        classOptions += `<option value="${cls.class_id}">${cls.class_name}</option>`;
    });

    Swal.fire({
        html: `
            <div class="widget-box">
                <div class="widget-header widget-header-small widget-header widget-header-small-flat">
                    <h4 class="widget-title">
                        <i class="ace-icon fa fa-plus-circle"></i>
                        Add New Section
                    </h4>
                    <div class="widget-toolbar">

                        <button type="button" onclick="saveSectionFromAddModal()" class="swal2-cancel btn-sm swal2-styled" aria-label="" style="background: #669fc7; display: inline-block; --swal2-action-button-focus-box-shadow: 0 0 0 3px rgba(12, 110, 196, 0.83);">
                            <i class="ace-icon fa fa-save"></i>
                            Save
                        </button>
                        

                        <button type="button" onclick="Swal.close()" class="swal2-cancel btn-sm swal2-styled" aria-label="" style="display: inline-block; --swal2-action-button-focus-box-shadow: 0 0 0 3px rgba(110, 120, 129, 0.5);"><i class="ace-icon fa fa-times"></i> Close</button>
                        
                </div>
                </div>
                
                <div class="widget-body" style="padding: 0;">
                    <div class="widget-main" style="padding: 20px;">
                        <form id="sectionForm">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">
                                            <i class="fa fa-th text-success"></i> Section Name <span style="color:#e74c3c;">*</span>
                                        </label>
                                        <input type="text" class="form-control" id="section_name" placeholder="e.g., Section A, Section B" 
                                            style="height: 40px; font-size: 14px;" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">
                                            <i class="fa fa-building text-primary"></i> Select Class <span style="color:#e74c3c;">*</span>
                                        </label>
                                        <select class="form-control" id="class_id" required style="height: 40px; font-size: 14px;">
                                            ${classOptions}
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">
                                    <i class="fa fa-align-left text-warning"></i> Description
                                </label>
                                <textarea class="form-control" id="section_description" rows="3" 
                                    placeholder="Brief description of the section..."
                                    style="font-size: 14px;"></textarea>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        `,
        width: '650px',
        padding: 0,
        showConfirmButton: false,
        showCancelButton: false,
        customClass: {
            popup: 'swal2-noanimation'
        }
    });
}

function saveSectionFromAddModal() {
    const name = document.getElementById('section_name').value;
    const classId = document.getElementById('class_id').value;
    if (!name) {
        Swal.fire({
            icon: 'error',
            title: 'Validation Error',
            text: 'Section name is required',
            timer: 2000
        });
        return;
    }
    if (!classId) {
        Swal.fire({
            icon: 'error',
            title: 'Validation Error',
            text: 'Please select a class',
            timer: 2000
        });
        return;
    }
    const data = {
        section_name: name,
        class_id: classId,
        description: document.getElementById('section_description').value
    };
    saveSection(data);
}

function loadSectionsList() {
    // Fetch all sections via AJAX
    $.ajax({
        url: 'index.php?r=academic/sections&json=1',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success && response.data) {
                displaySectionsTable(response.data);
            } else {
                $('#sectionsList').html(`
                    <div class="text-center" style="padding: 80px 20px;">
                        <i class="ace-icon fa fa-th fa-5x grey" style="color: #e0e0e0;"></i>
                        <h4 style="color: #7f8c8d; margin-top: 20px; font-weight: 300;">No Sections Found</h4>
                        <p style="color: #95a5a6; font-size: 14px;">Click "Add New" to create your first section</p>
                    </div>
                `);
            }
        },
        error: function() {
            $('#sectionsList').html('<p class="text-center text-danger">Failed to load sections</p>');
        }
    });
}

function displaySectionsTable(sections) {
    if (!sections || sections.length === 0) {
        $('#sectionsList').html(`
            <div class="text-center" style="padding: 80px 20px;">
                <i class="ace-icon fa fa-th fa-5x grey" style="color: #e0e0e0;"></i>
                <h4 style="color: #7f8c8d; margin-top: 20px; font-weight: 300;">No Sections Found</h4>
                <p style="color: #95a5a6; font-size: 14px;">Click "Add New" to create your first section</p>
            </div>
        `);
        return;
    }

    let html = '<div class="table-responsive" style="overflow-x: auto;">';
    html += '<table class="table table-striped table-bordered table-hover" style="margin-bottom: 0; width: 100%;">';
    html += '<thead style="position: sticky; top: 0; background: white; z-index: 10;">';
    html += '<tr>';
    html +=
        '<th style="width: 25%; text-align: left; padding: 10px; background: #f5f5f5; border-bottom: 2px solid #ddd;">Section Name</th>';
    html +=
        '<th style="width: 25%; text-align: left; padding: 10px; background: #f5f5f5; border-bottom: 2px solid #ddd;">Class</th>';
    html +=
        '<th style="width: 15%; text-align: center; padding: 10px; background: #f5f5f5; border-bottom: 2px solid #ddd;">Students</th>';
    html +=
        '<th style="width: 20%; text-align: left; padding: 10px; background: #f5f5f5; border-bottom: 2px solid #ddd;">Description</th>';
    html +=
        '<th style="width: 15%; text-align: center; padding: 10px; background: #f5f5f5; border-bottom: 2px solid #ddd;">Actions</th>';
    html += '</tr>';
    html += '</thead>';
    html += '<tbody>';

    sections.forEach((section) => {
        const desc = section.description ? section.description : '-';
        html += `<tr>
            <td style="text-align: left; padding: 10px; vertical-align: middle;">
                <strong><i class="ace-icon fa fa-tag blue"></i> ${section.section_name}</strong>
            </td>
            <td style="text-align: left; padding: 10px; vertical-align: middle;">
                <span class="label label-primary">${section.class_name || 'N/A'}</span>
            </td>
            <td style="text-align: center; padding: 10px; vertical-align: middle;">
                <span class="badge badge-info" style="background: #4dabf7; color: white; padding: 5px 10px; font-size: 12px;">
                    <i class="fa fa-users"></i> ${section.student_count || 0}
                </span>
            </td>
            <td style="text-align: left; padding: 10px; vertical-align: middle;">
                <small>${desc}</small>
            </td>
            <td style="text-align: center; padding: 10px; vertical-align: middle;">
                <div class="action-buttons">
                    <a href="javascript:void(0);" onclick="editSection(${section.id}, '${section.section_name.replace(/'/g, "\\'")}', ${section.class_id}, '${(section.class_name || '').replace(/'/g, "\\'")}', '${(section.description || '').replace(/'/g, "\\'")}')" class="blue" title="Edit">
                        <i class="ace-icon fa fa-pencil bigger-130"></i>
                    </a>
                    <a href="javascript:void(0);" onclick="deleteSection(${section.id}, '${section.section_name.replace(/'/g, "\\'")}');" class="red" title="Delete">
                        <i class="ace-icon fa fa-trash-o bigger-130"></i>
                    </a>
                </div>
            </td>
        </tr>`;
    });

    html += '</tbody></table></div>';
    $('#sectionsList').html(html);
}

function viewClassSections(classId, className, color) {
    Swal.fire({
        html: `
            <div class="widget-box">
                <div class="widget-header widget-header-small widget-header widget-header-small-flat">
                    <h4 class="widget-title">
                        <i class="ace-icon fa fa-th"></i>
                        Sections in ${className}
                    </h4>
                    <div class="widget-toolbar">

                        <button type="button" onclick="Swal.close()" class="swal2-cancel btn-sm swal2-styled" aria-label="" style="display: inline-block; --swal2-action-button-focus-box-shadow: 0 0 0 3px rgba(110, 120, 129, 0.5);"><i class="ace-icon fa fa-arrow-left"></i> Back</button>
                        
                </div>
                </div>
                
                <div class="widget-body" style="padding: 0;">
                    <div class="widget-main" style="padding: 20px;">
                        <div style="text-align: center; padding: 30px;">
                            <i class="fa fa-spinner fa-spin fa-3x" style="color: ${color};"></i>
                            <p style="margin-top: 15px; color: #7f8c8d;">Loading sections...</p>
                        </div>
                    </div>
                </div>
            </div>
        `,
        width: '800px',
        padding: 0,
        showConfirmButton: false,
        showCancelButton: false,
        customClass: {
            popup: 'swal2-noanimation'
        }
    });

    // Fetch sections for this class
    $.ajax({
        url: 'index.php?r=academic/sections&json=1&class_id=' + classId,
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            displayClassSectionsModal(classId, className, color, response.data || []);
        },
        error: function() {
            displayClassSectionsModal(classId, className, color, []);
        }
    });
}

function displayClassSectionsModal(classId, className, color, sections) {
    let sectionsHtml = '';

    if (sections && sections.length > 0) {
        sectionsHtml = '<div class="row">';
        sections.forEach((section, index) => {
            sectionsHtml += `
                <div class="col-md-6" style="margin-bottom: 15px;">
                    <div class="widget-box" style="border-left: 4px solid ${color}; box-shadow: 0 3px 10px rgba(0,0,0,0.08); margin-bottom: 0; transition: transform 0.2s;" onmouseover="this.style.transform='translateX(5px)'; this.style.boxShadow='0 5px 15px rgba(0,0,0,0.12)';" onmouseout="this.style.transform='translateX(0)'; this.style.boxShadow='0 3px 10px rgba(0,0,0,0.08)';">
                        <div class="widget-header widget-header-small" style="background: linear-gradient(135deg, ${color}15 0%, ${color}08 100%); padding: 12px 15px;">
                            <h5 class="widget-title" style="color: ${color}; font-size: 15px; font-weight: 600; margin: 0;">
                                <i class="ace-icon fa fa-tag"></i>
                                ${section.section_name}
                            </h5>
                            <div class="widget-toolbar no-border">
                                <button class="btn btn-xs btn-warning" onclick="editSection(${section.id}, '${section.section_name.replace(/'/g, "\\'")}', ${classId}, '${className.replace(/'/g, "\\'")}', '${(section.description || '').replace(/'/g, "\\'")}')">
                                    <i class="ace-icon fa fa-pencil"></i>
                                </button>
                                <button class="btn btn-xs btn-danger" onclick="deleteSection(${section.id}, '${section.section_name.replace(/'/g, "\\'")}')">
                                    <i class="ace-icon fa fa-trash-o"></i>
                                </button>
                            </div>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main" style="padding: 12px;">
                                <div style="text-align: center;">
                                    <div style="background: linear-gradient(135deg, ${color}10 0%, ${color}05 100%); padding: 12px; border-radius: 6px; border: 1px solid ${color}30;">
                                        <div style="font-size: 28px; font-weight: bold; color: ${color};">${section.student_count || 0}</div>
                                        <div style="font-size: 11px; color: #7f8c8d; margin-top: 5px;">
                                            <i class="fa fa-users"></i> Students
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        });
        sectionsHtml += '</div>';
    } else {
        sectionsHtml = `
            <div class="text-center" style="padding: 60px 20px;">
                <i class="fa fa-th fa-4x" style="color: #e0e0e0;"></i>
                <h4 style="color: #7f8c8d; margin-top: 15px; font-weight: 300;">No Sections Found</h4>
                <p style="color: #95a5a6; font-size: 13px;">Add sections for ${className} using the "Add New Section" button</p>
            </div>
        `;
    }

    Swal.fire({
        html: `
            <div class="widget-box">
                <div class="widget-header widget-header-small widget-header widget-header-small-flat">
                    <h4 class="widget-title">
                        <i class="ace-icon fa fa-th"></i>
                        Sections in ${className}
                    </h4>
                    <div class="widget-toolbar">

                        <button type="button" onclick="Swal.close()" class="swal2-cancel btn-sm swal2-styled" aria-label="" style="display: inline-block; --swal2-action-button-focus-box-shadow: 0 0 0 3px rgba(110, 120, 129, 0.5);"><i class="ace-icon fa fa-arrow-left"></i> Back</button>
                        
                    </div>
                </div>
                
                <div class="widget-body" style="padding: 0;">
                    <div class="widget-main" style="padding: 20px; min-height: 400px; max-height: 500px; overflow-y: auto;">
                        ${sectionsHtml}
                        <div class="alert" style="background: linear-gradient(135deg, ${color}10 0%, ${color}05 100%); border-left: 4px solid ${color}; margin-top: 15px; padding: 12px; font-size: 12px;">
                            <i class="fa fa-info-circle"></i> Sections help organize students within a class (e.g., Section A, Section B, Section C)
                        </div>
                    </div>
                </div>
            </div>
        `,
        width: '850px',
        padding: 0,
        showConfirmButton: false,
        showCancelButton: false,
        customClass: {
            popup: 'swal2-noanimation'
        }
    });
}

function editSection(sectionId, sectionName, classId, className, description) {
    const classesData = <?= json_encode($classDistribution) ?>;

    let classOptions = '';
    classesData.forEach(cls => {
        const selected = cls.class_id == classId ? 'selected' : '';
        classOptions += `<option value="${cls.class_id}" ${selected}>${cls.class_name}</option>`;
    });

    Swal.fire({
        html: `
            <div class="widget-box">
                <div class="widget-header widget-header-small widget-header widget-header-small-flat">
                    <h4 class="widget-title">
                        <i class="ace-icon fa fa-edit"></i>
                        Edit Section: ${sectionName}
                    </h4>
                    <div class="widget-toolbar">

                        <button type="button" onclick="updateSectionFromModal(${sectionId}, ${classId}, '${className.replace(/'/g, "\\'")}')" class="swal2-cancel btn-sm swal2-styled" aria-label="" style="background: #669fc7; display: inline-block; --swal2-action-button-focus-box-shadow: 0 0 0 3px rgba(12, 110, 196, 0.83);">
                            <i class="ace-icon fa fa-save"></i>
                            Update
                        </button>
                        

                        <button type="button" onclick="Swal.close()" class="swal2-cancel btn-sm swal2-styled" aria-label="" style="display: inline-block; --swal2-action-button-focus-box-shadow: 0 0 0 3px rgba(110, 120, 129, 0.5);"><i class="ace-icon fa fa-times"></i> Close</button>
                        
                    </div>
                </div>
                
                <div class="widget-body" style="padding: 0;">
                    <div class="widget-main" style="padding: 20px;">
                        <form id="editSectionForm">
                            <input type="hidden" id="edit_section_id" value="${sectionId}">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">
                                            <i class="fa fa-th text-success"></i> Section Name <span style="color:#e74c3c;">*</span>
                                        </label>
                                        <input type="text" class="form-control" id="edit_section_name" value="${sectionName}" 
                                            style="height: 40px; font-size: 14px;" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">
                                            <i class="fa fa-building text-primary"></i> Class <span style="color:#e74c3c;">*</span>
                                        </label>
                                        <select class="form-control" id="edit_class_id" required style="height: 40px; font-size: 14px;">
                                            ${classOptions}
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">
                                    <i class="fa fa-align-left text-warning"></i> Description
                                </label>
                                <textarea class="form-control" id="edit_section_description" rows="3"
                                    style="font-size: 14px;">${description}</textarea>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        `,
        width: '650px',
        padding: 0,
        showConfirmButton: false,
        showCancelButton: false,
        customClass: {
            popup: 'swal2-noanimation'
        }
    });
}

function updateSectionFromModal(sectionId, classId, className) {
    const updatedName = document.getElementById('edit_section_name').value;
    const updatedClassId = document.getElementById('edit_class_id').value;
    if (!updatedName) {
        Swal.fire({
            icon: 'error',
            title: 'Validation Error',
            text: 'Section name is required',
            timer: 2000
        });
        return;
    }
    if (!updatedClassId) {
        Swal.fire({
            icon: 'error',
            title: 'Validation Error',
            text: 'Please select a class',
            timer: 2000
        });
        return;
    }
    const data = {
        section_id: sectionId,
        section_name: updatedName,
        class_id: updatedClassId,
        description: document.getElementById('edit_section_description').value
    };
    updateSection(data, classId, className);
}

function updateSection(data, classId, className) {
    $.ajax({
        url: 'index.php?r=academic/sections',
        type: 'POST',
        data: data,
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Updated!',
                    text: response.message || 'Section updated successfully',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
            } else {
                Swal.fire('Error!', response.message || 'Failed to update section', 'error');
            }
        },
        error: function() {
            Swal.fire('Error!', 'Failed to update section', 'error');
        }
    });
}

function deleteSection(sectionId, sectionName) {
    Swal.fire({
        title: 'Delete Section?',
        html: `Are you sure you want to delete <strong>${sectionName}</strong>?<br><small class="text-danger">This action cannot be undone.</small>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e74c3c',
        cancelButtonColor: '#95a5a6',
        confirmButtonText: '<i class="fa fa-trash"></i> Yes, delete it!',
        cancelButtonText: '<i class="fa fa-times"></i> Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: 'index.php?r=academic/sections',
                type: 'POST',
                data: {
                    delete_section: true,
                    section_id: sectionId
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: response.message,
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Error!', response.message, 'error');
                    }
                },
                error: function() {
                    Swal.fire('Error!', 'Failed to delete section', 'error');
                }
            });
        }
    });
}

function saveSectionFromModal() {
    const name = $('#section_name').val();
    const classId = $('#class_id').val();

    if (!name) {
        Swal.showValidationMessage('Section name is required');
        return;
    }
    if (!classId) {
        Swal.showValidationMessage('Please select a class');
        return;
    }

    const data = {
        section_name: name,
        class_id: classId,
        description: $('#section_description').val()
    };

    saveSection(data);
}

function saveSection(data) {
    $.ajax({
        url: 'index.php?r=academic/sections',
        type: 'POST',
        data: data,
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: response.message || 'Section saved successfully',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    showSectionModal();
                });
            } else {
                Swal.fire('Error!', response.message || 'Failed to save section', 'error');
            }
        },
        error: function() {
            Swal.fire('Error!', 'Failed to save section', 'error');
        }
    });
}

*/
}

// ========================================
// TIMETABLE MODAL
// ========================================
function showTimetableModal() {
    window.location.href = 'index.php?r=academic/timetable';
}

// ========================================
// ASSIGN TEACHER MODAL
// ========================================

function showAssignTeacherModal() {
    // Fetch existing assignments first
    $.ajax({
        url: 'index.php?r=academic/assignclassteacher&json=1',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            displayAssignTeacherModal(response.data || []);
        },
        error: function() {
            displayAssignTeacherModal([]);
        }
    });
}

function displayAssignTeacherModal(assignments) {
    Swal.fire({
        html: `
            <div class="widget-box">
                <div class="widget-header widget-header-small widget-header widget-header-small-flat">
                    <h4 class="widget-title">
                        <i class="ace-icon fa fa-user-tie"></i>
                        Assign Class Teachers
                    </h4>
                    <div class="widget-toolbar">

                        <button type="button" onclick="showAddAssignTeacherModal()" class="swal2-cancel btn-sm swal2-styled" aria-label="" style="background: #669fc7; display: inline-block; --swal2-action-button-focus-box-shadow: 0 0 0 3px rgba(12, 110, 196, 0.83);">
                            <i class="ace-icon fa fa-plus-circle"></i>
                            Add New
                        </button>
                        <button type="button" class="swal2-cancel btn-sm swal2-styled" aria-label="" style="display: inline-block; --swal2-action-button-focus-box-shadow: 0 0 0 3px rgba(110, 120, 129, 0.5);"><i class="ace-icon fa fa-times"></i> Close</button>
                </div>
                </div>
                <div class="widget-body" style="padding: 0;">
                    <div class="widget-main" style="padding: 20px;">
                        <div id="assignmentsList" style="min-height: 400px; max-height: 500px; overflow-y: auto;">
                    <div class="text-center" style="padding: 40px 20px;">
                        <i class="ace-icon fa fa-spinner fa-spin fa-2x orange"></i>
                        <p style="margin-top: 10px; color: #999;">Loading assignments...</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `,
        width: '1000px',
        padding: 0,
        showConfirmButton: false,
        showCancelButton: false,
        customClass: {
            popup: 'swal2-noanimation'
        },
        didOpen: () => {
            loadAssignmentsList();
        }
    });
}

function loadAssignmentsList() {
    $.ajax({
        url: 'index.php?r=academic/assignclassteacher&json=1',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success && response.data) {
                displayAssignmentsTable(response.data);
            } else {
                $('#assignmentsList').html(`
                    <div class="text-center" style="padding: 80px 20px;">
                        <i class="ace-icon fa fa-user-tie fa-5x grey" style="color: #e0e0e0;"></i>
                        <h4 style="color: #7f8c8d; margin-top: 20px; font-weight: 300;">No Assignments Found</h4>
                        <p style="color: #95a5a6; font-size: 14px;">Click "Add New" to assign a teacher to a class</p>
                    </div>
                `);
            }
        },
        error: function() {
            $('#assignmentsList').html(
                '<p class="text-center text-danger">Failed to load assignments</p>');
        }
    });
}

function displayAssignmentsTable(assignments) {
    if (!assignments || assignments.length === 0) {
        $('#assignmentsList').html(`
            <div class="text-center" style="padding: 80px 20px;">
                <i class="ace-icon fa fa-user-tie fa-5x grey" style="color: #e0e0e0;"></i>
                <h4 style="color: #7f8c8d; margin-top: 20px; font-weight: 300;">No Assignments Found</h4>
                <p style="color: #95a5a6; font-size: 14px;">Click "Add New" to assign a teacher to a class</p>
            </div>
        `);
        return;
    }

    let html = '<div class="table-responsive" style="overflow-x: auto;">';
    html +=
        '<table class="table table-striped table-bordered table-hover" style="margin-bottom: 0; width: 100%;">';
    html += '<thead style="position: sticky; top: 0; background: white; z-index: 10;">';
    html += '<tr>';
    html +=
        '<th style="width: 25%; text-align: left; padding: 10px; background: #f5f5f5; border-bottom: 2px solid #ddd;">Teacher Name</th>';
    html +=
        '<th style="width: 20%; text-align: left; padding: 10px; background: #f5f5f5; border-bottom: 2px solid #ddd;">Class</th>';
    html +=
        '<th style="width: 20%; text-align: left; padding: 10px; background: #f5f5f5; border-bottom: 2px solid #ddd;">Section</th>';
    html +=
        '<th style="width: 20%; text-align: left; padding: 10px; background: #f5f5f5; border-bottom: 2px solid #ddd;">Description</th>';
    html +=
        '<th style="width: 15%; text-align: center; padding: 10px; background: #f5f5f5; border-bottom: 2px solid #ddd;">Actions</th>';
    html += '</tr>';
    html += '</thead>';
    html += '<tbody>';

    assignments.forEach((assignment) => {
        const desc = assignment.description ? assignment.description : '-';
        const sectionName = assignment.section_name ? assignment.section_name : 'All Sections';
        html += `<tr>
            <td style="text-align: left; padding: 10px; vertical-align: middle;">
                <strong><i class="ace-icon fa fa-user-tie green"></i> ${assignment.teacher_name || 'N/A'}</strong>
            </td>
            <td style="text-align: left; padding: 10px; vertical-align: middle;">
                <span class="label label-primary">${assignment.class_name || 'N/A'}</span>
            </td>
            <td style="text-align: left; padding: 10px; vertical-align: middle;">
                <span class="label label-info">${sectionName}</span>
            </td>
            <td style="text-align: left; padding: 10px; vertical-align: middle;">
                <small>${desc}</small>
            </td>
            <td style="text-align: center; padding: 10px; vertical-align: middle;">
                <div class="action-buttons">
                    <a href="javascript:void(0);" onclick="editAssignment(${assignment.id}, ${assignment.class_id}, ${assignment.section_id || 'null'}, ${assignment.teacher_id}, '${(assignment.description || '').replace(/'/g, "\\'")}')" class="blue" title="Edit">
                        <i class="ace-icon fa fa-pencil bigger-130"></i>
                    </a>
                    <a href="javascript:void(0);" onclick="deleteAssignmentConfirm(${assignment.id}, '${(assignment.teacher_name || '').replace(/'/g, "\\'")}', '${(assignment.class_name || '').replace(/'/g, "\\'")}');" class="red" title="Delete">
                        <i class="ace-icon fa fa-trash-o bigger-130"></i>
                    </a>
                </div>
            </td>
        </tr>`;
    });

    html += '</tbody></table></div>';
    $('#assignmentsList').html(html);
}

function showAddAssignTeacherModal() {
    const classesData = <?= json_encode($classDistribution) ?>;

    if (!classesData || classesData.length === 0) {
        Swal.fire({
            icon: 'warning',
            title: 'No Classes Found',
            text: 'Please add classes first before assigning teachers',
            confirmButtonText: 'OK'
        });
        return;
    }

    let classOptions = '<option value="">-- Select Class --</option>';
    classesData.forEach(cls => {
        classOptions += `<option value="${cls.class_id}">${cls.class_name}</option>`;
    });

    // Fetch teachers
    $.ajax({
        url: 'index.php?r=academic/assignclassteacher&json=1&teachers=1',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success && response.data) {
                displayAddAssignmentForm(classOptions, response.data);
            } else {
                Swal.fire({
                    icon: 'warning',
                    title: 'No Teachers Found',
                    text: 'Please add teachers first',
                    confirmButtonText: 'OK'
                });
            }
        },
        error: function() {
            Swal.fire('Error!', 'Failed to load teachers', 'error');
        }
    });
}

function displayAddAssignmentForm(classOptions, teachers) {
    let teacherOptions = '<option value="">-- Select Teacher --</option>';
    teachers.forEach(teacher => {
        teacherOptions += `<option value="${teacher.id}">${teacher.teacher_name}</option>`;
    });

    Swal.fire({
        html: `
            <div class="widget-box">
                <div class="widget-header widget-header-small widget-header widget-header-small-flat">
                    <h4 class="widget-title">
                        <i class="ace-icon fa fa-plus-circle"></i>
                        Assign Teacher to Class
                    </h4>
                    <div class="widget-toolbar">

                        <button type="button" onclick="saveAssignmentFromModal()" class="swal2-cancel btn-sm swal2-styled" aria-label="" style="background: #669fc7; display: inline-block; --swal2-action-button-focus-box-shadow: 0 0 0 3px rgba(12, 110, 196, 0.83);">
                            <i class="ace-icon fa fa-save"></i>
                            Save
                        </button>
                        

                        <button type="button" onclick="Swal.close()" class="swal2-cancel btn-sm swal2-styled" aria-label="" style="display: inline-block; --swal2-action-button-focus-box-shadow: 0 0 0 3px rgba(110, 120, 129, 0.5);"><i class="ace-icon fa fa-times"></i> Close</button>
                        
                    </div>
                </div>
                
                <div class="widget-body" style="padding: 0;">
                    <div class="widget-main" style="padding: 20px;">
                        <form id="assignmentForm">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">
                                            <i class="fa fa-user-tie text-success"></i> Select Teacher <span style="color:#e74c3c;">*</span>
                                        </label>
                                        <select class="form-control" id="teacher_id" required style="height: 40px; font-size: 14px;">
                                            ${teacherOptions}
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">
                                            <i class="fa fa-building text-primary"></i> Select Class <span style="color:#e74c3c;">*</span>
                                        </label>
                                        <select class="form-control" id="assign_class_id" required style="height: 40px; font-size: 14px;" onchange="loadSectionsForAssignment(this.value)">
                                            ${classOptions}
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">
                                    <i class="fa fa-th text-info"></i> Select Section <small>(Optional - Leave empty for all sections)</small>
                                </label>
                                <select class="form-control" id="assign_section_id" style="height: 40px; font-size: 14px;">
                                    <option value="">All Sections</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">
                                    <i class="fa fa-align-left text-warning"></i> Description
                                </label>
                                <textarea class="form-control" id="assign_description" rows="3" 
                                    placeholder="Additional notes or responsibilities..."
                                    style="font-size: 14px;"></textarea>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        `,
        width: '700px',
        padding: 0,
        showConfirmButton: false,
        showCancelButton: false,
        customClass: {
            popup: 'swal2-noanimation'
        }
    });
}

function loadSectionsForAssignment(classId) {
    if (!classId) {
        $('#assign_section_id').html('<option value="">All Sections</option>');
        return;
    }

    $.ajax({
        url: 'index.php?r=academic/assignclassteacher&json=1&class_sections=1&class_id=' + classId,
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            let options = '<option value="">All Sections</option>';
            if (response.success && response.data) {
                response.data.forEach(section => {
                    options +=
                        `<option value="${section.id}">${section.section_name}</option>`;
                });
            }
            $('#assign_section_id').html(options);
        },
        error: function() {
            $('#assign_section_id').html('<option value="">All Sections</option>');
        }
    });
}

function saveAssignmentFromModal() {
    const teacherId = document.getElementById('teacher_id').value;
    const classId = document.getElementById('assign_class_id').value;

    if (!teacherId) {
        Swal.fire({
            icon: 'error',
            title: 'Validation Error',
            text: 'Please select a teacher',
            timer: 2000
        });
        return;
    }
    if (!classId) {
        Swal.fire({
            icon: 'error',
            title: 'Validation Error',
            text: 'Please select a class',
            timer: 2000
        });
        return;
    }

    const data = {
        teacher_id: teacherId,
        class_id: classId,
        section_id: document.getElementById('assign_section_id').value || null,
        description: document.getElementById('assign_description').value
    };

    saveAssignment(data);
}

function saveAssignment(data) {
    $.ajax({
        url: 'index.php?r=academic/assignclassteacher',
        type: 'POST',
        data: data,
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: response.message || 'Teacher assigned successfully',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    showAssignTeacherModal();
                });
            } else {
                Swal.fire('Error!', response.message || 'Failed to save assignment', 'error');
            }
        },
        error: function() {
            Swal.fire('Error!', 'Failed to save assignment', 'error');
        }
    });
}

function editAssignment(assignmentId, classId, sectionId, teacherId, description) {
    const classesData = <?= json_encode($classDistribution) ?>;

    let classOptions = '';
    classesData.forEach(cls => {
        const selected = cls.class_id == classId ? 'selected' : '';
        classOptions += `<option value="${cls.class_id}" ${selected}>${cls.class_name}</option>`;
    });

    // Fetch teachers
    $.ajax({
        url: 'index.php?r=academic/assignclassteacher&json=1&teachers=1',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success && response.data) {
                displayEditAssignmentForm(assignmentId, classId, sectionId, teacherId, description,
                    classOptions, response.data);
            } else {
                Swal.fire('Error!', 'Failed to load teachers', 'error');
            }
        },
        error: function() {
            Swal.fire('Error!', 'Failed to load teachers', 'error');
        }
    });
}

function displayEditAssignmentForm(assignmentId, classId, sectionId, teacherId, description, classOptions,
    teachers) {
    let teacherOptions = '';
    teachers.forEach(teacher => {
        const selected = teacher.id == teacherId ? 'selected' : '';
        teacherOptions += `<option value="${teacher.id}" ${selected}>${teacher.teacher_name}</option>`;
    });

    Swal.fire({
        html: `
            <div class="widget-box">
                <div class="widget-header widget-header-small widget-header widget-header-small-flat">
                    <h4 class="widget-title">
                        <i class="ace-icon fa fa-edit"></i>
                        Edit Teacher Assignment
                    </h4>
                    <div class="widget-toolbar">

                        <button type="button" onclick="updateAssignmentFromModal(${assignmentId})" class="swal2-cancel btn-sm swal2-styled" aria-label="" style="background: #669fc7; display: inline-block; --swal2-action-button-focus-box-shadow: 0 0 0 3px rgba(12, 110, 196, 0.83);">
                            <i class="ace-icon fa fa-save"></i>
                            Update
                        </button>
                        

                        <button type="button" onclick="Swal.close()" class="swal2-cancel btn-sm swal2-styled" aria-label="" style="display: inline-block; --swal2-action-button-focus-box-shadow: 0 0 0 3px rgba(110, 120, 129, 0.5);"><i class="ace-icon fa fa-times"></i> Close</button>
                        
                    </div>
                </div>
                
                <div class="widget-body" style="padding: 0;">
                    <div class="widget-main" style="padding: 20px;">
                        <form id="editAssignmentForm">
                            <input type="hidden" id="edit_assignment_id" value="${assignmentId}">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">
                                            <i class="fa fa-user-tie text-success"></i> Teacher <span style="color:#e74c3c;">*</span>
                                        </label>
                                        <select class="form-control" id="edit_teacher_id" required style="height: 40px; font-size: 14px;">
                                            ${teacherOptions}
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">
                                            <i class="fa fa-building text-primary"></i> Class <span style="color:#e74c3c;">*</span>
                                        </label>
                                        <select class="form-control" id="edit_assign_class_id" required style="height: 40px; font-size: 14px;" onchange="loadSectionsForEditAssignment(this.value, ${sectionId || 'null'})">
                                            ${classOptions}
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">
                                    <i class="fa fa-th text-info"></i> Section <small>(Optional)</small>
                                </label>
                                <select class="form-control" id="edit_assign_section_id" style="height: 40px; font-size: 14px;">
                                    <option value="">All Sections</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">
                                    <i class="fa fa-align-left text-warning"></i> Description
                                </label>
                                <textarea class="form-control" id="edit_assign_description" rows="3"
                                    style="font-size: 14px;">${description || ''}</textarea>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        `,
        width: '700px',
        padding: 0,
        showConfirmButton: false,
        showCancelButton: false,
        customClass: {
            popup: 'swal2-noanimation'
        },
        didOpen: () => {
            // Load sections for the current class
            loadSectionsForEditAssignment(classId, sectionId);
        }
    });
}

function loadSectionsForEditAssignment(classId, selectedSectionId) {
    if (!classId) {
        $('#edit_assign_section_id').html('<option value="">All Sections</option>');
        return;
    }

    $.ajax({
        url: 'index.php?r=academic/assignclassteacher&json=1&class_sections=1&class_id=' + classId,
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            let options = '<option value="">All Sections</option>';
            if (response.success && response.data) {
                response.data.forEach(section => {
                    const selected = section.id == selectedSectionId ? 'selected' : '';
                    options +=
                        `<option value="${section.id}" ${selected}>${section.section_name}</option>`;
                });
            }
            $('#edit_assign_section_id').html(options);
        },
        error: function() {
            $('#edit_assign_section_id').html('<option value="">All Sections</option>');
        }
    });
}

function updateAssignmentFromModal(assignmentId) {
    const teacherId = document.getElementById('edit_teacher_id').value;
    const classId = document.getElementById('edit_assign_class_id').value;

    if (!teacherId) {
        Swal.fire({
            icon: 'error',
            title: 'Validation Error',
            text: 'Please select a teacher',
            timer: 2000
        });
        return;
    }
    if (!classId) {
        Swal.fire({
            icon: 'error',
            title: 'Validation Error',
            text: 'Please select a class',
            timer: 2000
        });
        return;
    }

    const data = {
        assignment_id: assignmentId,
        teacher_id: teacherId,
        class_id: classId,
        section_id: document.getElementById('edit_assign_section_id').value || null,
        description: document.getElementById('edit_assign_description').value
    };

    updateAssignment(data);
}

function updateAssignment(data) {
    $.ajax({
        url: 'index.php?r=academic/assignclassteacher',
        type: 'POST',
        data: data,
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Updated!',
                    text: response.message || 'Assignment updated successfully',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    showAssignTeacherModal();
                });
            } else {
                Swal.fire('Error!', response.message || 'Failed to update assignment', 'error');
            }
        },
        error: function() {
            Swal.fire('Error!', 'Failed to update assignment', 'error');
        }
    });
}

function deleteAssignmentConfirm(assignmentId, teacherName, className) {
    Swal.fire({
        title: 'Delete Assignment?',
        html: `Are you sure you want to remove <strong>${teacherName}</strong> from <strong>${className}</strong>?<br><small class="text-danger">This action cannot be undone.</small>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e74c3c',
        cancelButtonColor: '#95a5a6',
        confirmButtonText: '<i class="fa fa-trash"></i> Yes, delete it!',
        cancelButtonText: '<i class="fa fa-times"></i> Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: 'index.php?r=academic/assignclassteacher',
                type: 'POST',
                data: {
                    delete_assignment: true,
                    assignment_id: assignmentId
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: response.message,
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            showAssignTeacherModal();
                        });
                    } else {
                        Swal.fire('Error!', response.message, 'error');
                    }
                },
                error: function() {
                    Swal.fire('Error!', 'Failed to delete assignment', 'error');
                }
            });
        }
    });
}

// ========================================
// TEACHER TIMETABLE
// ========================================
function showTeacherTimetableModal() {
    window.location.href = 'index.php?r=academic/teacherstimetable';
}

// ========================================
// SUBJECT GROUPS MODAL
// ========================================
function showSubjectGroupModal() {
    window.location.href = 'index.php?r=academic/classes';
    // Fetch existing subject groups
    // $.ajax({
    //     url: 'index.php?r=academic/subjectgroup&json=1',
    //     type: 'GET',
    //     dataType: 'json',
    //     success: function(response) {
    //         displaySubjectGroupModal(response.data || []);
    //     },
    //     error: function() {
    //         displaySubjectGroupModal([]);
    //     }
    // });
}

function displaySubjectGroupModal(groups) {
    Swal.fire({
        html: `
            <div class="widget-box">
                <div class="widget-header widget-header-small widget-header widget-header-small-flat">
                    <h4 class="widget-title">
                        <i class="ace-icon fa fa-layer-group"></i>
                        Subject Groups
                    </h4>
                    <div class="widget-toolbar">

                        <button type="button" onclick="showAddSubjectGroupModal()" class="swal2-cancel btn-sm swal2-styled" aria-label="" style="background: #669fc7; display: inline-block; --swal2-action-button-focus-box-shadow: 0 0 0 3px rgba(12, 110, 196, 0.83);">
                            <i class="ace-icon fa fa-plus-circle"></i>
                            Add New
                        </button>
                        <button type="button" onclick="Swal.close()" class="swal2-cancel btn-sm swal2-styled" aria-label="" style="display: inline-block; --swal2-action-button-focus-box-shadow: 0 0 0 3px rgba(110, 120, 129, 0.5);"><i class="ace-icon fa fa-times"></i> Close</button>
                </div>
                </div>
                <div class="widget-body" style="padding: 0;">
                    <div class="widget-main" style="padding: 20px;">
                        <div id="subjectGroupsList" style="min-height: 400px; max-height: 500px; overflow-y: auto;">
                    <div class="text-center" style="padding: 40px 20px;">
                        <i class="ace-icon fa fa-spinner fa-spin fa-2x orange"></i>
                        <p style="margin-top: 10px; color: #999;">Loading subject groups...</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `,
        width: '1100px',
        padding: 0,
        showConfirmButton: false,
        showCancelButton: false,
        customClass: {
            popup: 'swal2-noanimation'
        },
        didOpen: () => {
            loadSubjectGroupsList();
        }
    });
}

function loadSubjectGroupsList() {
    $.ajax({
        url: 'index.php?r=academic/subjectgroup&json=1',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            console.log('=== LOAD SUBJECT GROUPS RESPONSE ===');
            console.log('Full response:', response);
            if (response.success && response.data) {
                console.log('Groups data:', response.data);
                response.data.forEach((group, idx) => {
                    console.log(`Group ${idx}:`, {
                        name: group.group_name,
                        subject_ids_array: group.subject_ids_array,
                        section_ids_array: group.section_ids_array,
                        subject_count: group.subject_count,
                        subject_names: group.subject_names
                    });
                });
                displaySubjectGroupsTable(response.data);
            } else {
                $('#subjectGroupsList').html(`
                    <div class="text-center" style="padding: 80px 20px;">
                        <i class="ace-icon fa fa-layer-group fa-5x grey" style="color: #e0e0e0;"></i>
                        <h4 style="color: #7f8c8d; margin-top: 20px; font-weight: 300;">No Subject Groups Found</h4>
                        <p style="color: #95a5a6; font-size: 14px;">Click "Add New" to create your first subject group</p>
                    </div>
                `);
            }
        },
        error: function(xhr, status, error) {
            console.error('Error loading subject groups:', error);
            console.error('Response:', xhr.responseText);
            $('#subjectGroupsList').html(
                '<p class="text-center text-danger">Failed to load subject groups</p>');
        }
    });
}

function displaySubjectGroupsTable(groups) {
    if (!groups || groups.length === 0) {
        $('#subjectGroupsList').html(`
            <div class="text-center" style="padding: 80px 20px;">
                <i class="ace-icon fa fa-layer-group fa-5x grey" style="color: #e0e0e0;"></i>
                <h4 style="color: #7f8c8d; margin-top: 20px; font-weight: 300;">No Subject Groups Found</h4>
                <p style="color: #95a5a6; font-size: 14px;">Click "Add New" to create your first subject group</p>
            </div>
        `);
        return;
    }

    console.log('=== STORING GROUPS DATA ===');
    console.log('About to store in window.subjectGroupsData:', groups);

    // Store groups globally for edit access
    window.subjectGroupsData = groups;

    console.log('Stored window.subjectGroupsData:', window.subjectGroupsData);

    let html = '<div class="table-responsive" style="overflow-x: auto;">';
    html +=
        '<table class="table table-striped table-bordered table-hover" style="margin-bottom: 0; width: 100%;">';
    html += '<thead style="position: sticky; top: 0; background: white; z-index: 10;">';
    html += '<tr>';
    html +=
        '<th style="width: 20%; text-align: left; padding: 10px; background: #f5f5f5; border-bottom: 2px solid #ddd;">Group Name</th>';
    html +=
        '<th style="width: 15%; text-align: left; padding: 10px; background: #f5f5f5; border-bottom: 2px solid #ddd;">Class</th>';
    html +=
        '<th style="width: 15%; text-align: left; padding: 10px; background: #f5f5f5; border-bottom: 2px solid #ddd;">Sections</th>';
    html +=
        '<th style="width: 10%; text-align: center; padding: 10px; background: #f5f5f5; border-bottom: 2px solid #ddd;">Subjects</th>';
    html +=
        '<th style="width: 25%; text-align: left; padding: 10px; background: #f5f5f5; border-bottom: 2px solid #ddd;">Subject List</th>';
    html +=
        '<th style="width: 15%; text-align: center; padding: 10px; background: #f5f5f5; border-bottom: 2px solid #ddd;">Actions</th>';
    html += '</tr>';
    html += '</thead>';
    html += '<tbody>';

    groups.forEach((group, index) => {
        // Ensure we have proper data
        const subjectNames = group.subject_names || 'No subjects';
        const sectionNames = group.section_names || 'All Sections';
        const subjectCount = parseInt(group.subject_count) || 0;
        const subjectIdsArray = group.subject_ids_array || [];
        const sectionIdsArray = group.section_ids_array || [];

        console.log(`Group: ${group.group_name}, Subject Count: ${subjectCount}, Subject IDs:`,
            subjectIdsArray);

        html += `<tr>
            <td style="text-align: left; padding: 10px; vertical-align: middle;">
                <strong><i class="ace-icon fa fa-layer-group purple"></i> ${group.group_name}</strong>
            </td>
            <td style="text-align: left; padding: 10px; vertical-align: middle;">
                <span class="label label-primary">${group.class_name || 'N/A'}</span>
            </td>
            <td style="text-align: left; padding: 10px; vertical-align: middle;">
                <small>${sectionNames}</small>
            </td>
            <td style="text-align: center; padding: 10px; vertical-align: middle;">
                <span class="badge badge-warning" style="background: ${subjectCount > 0 ? '#51cf66' : '#ffa726'}; color: white; padding: 5px 10px; font-size: 12px;">
                    <i class="fa fa-book"></i> ${subjectCount}
                </span>
            </td>
            <td style="text-align: left; padding: 10px; vertical-align: middle;">
                <small style="color: ${subjectCount > 0 ? '#2c3e50' : '#999'};">${subjectNames}</small>
            </td>
            <td style="text-align: center; padding: 10px; vertical-align: middle;">
                <div class="action-buttons">
                    <a href="javascript:void(0);" onclick="editSubjectGroupById(${index})" class="blue" title="Edit">
                        <i class="ace-icon fa fa-pencil bigger-130"></i>
                    </a>
                    <a href="javascript:void(0);" onclick="deleteSubjectGroupConfirm(${group.subject_group_id}, '${group.group_name.replace(/'/g, "\\'")}');" class="red" title="Delete">
                        <i class="ace-icon fa fa-trash-o bigger-130"></i>
                    </a>
                </div>
            </td>
        </tr>`;
    });

    html += '</tbody></table></div>';
    $('#subjectGroupsList').html(html);
}

function editSubjectGroupById(index) {
    const group = window.subjectGroupsData[index];
    if (!group) {
        Swal.fire('Error!', 'Group not found', 'error');
        return;
    }

    console.log('editSubjectGroupById - group:', group);
    console.log('editSubjectGroupById - subject_ids_array:', group.subject_ids_array);
    console.log('editSubjectGroupById - section_ids_array:', group.section_ids_array);

    editSubjectGroup(
        group.subject_group_id,
        group.group_name,
        group.class_id,
        group.subject_ids_array || [],
        group.section_ids_array || [],
        group.comments || ''
    );
}

function showAddSubjectGroupModal() {
    const classesData = <?= json_encode($classDistribution) ?>;

    if (!classesData || classesData.length === 0) {
        Swal.fire({
            icon: 'warning',
            title: 'No Classes Found',
            text: 'Please add classes first',
            confirmButtonText: 'OK'
        });
        return;
    }

    let classOptions = '<option value="">-- Select Class --</option>';
    classesData.forEach(cls => {
        classOptions += `<option value="${cls.class_id}">${cls.class_name}</option>`;
    });

    // Fetch subjects
    $.ajax({
        url: 'index.php?r=academic/subjectgroup&json=1&all_subjects=1',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success && response.data && response.data.length > 0) {
                displayAddSubjectGroupForm(classOptions, response.data);
            } else {
                Swal.fire({
                    icon: 'warning',
                    title: 'No Subjects Found',
                    text: 'Please add subjects first',
                    confirmButtonText: 'OK'
                });
            }
        },
        error: function() {
            Swal.fire('Error!', 'Failed to load subjects', 'error');
        }
    });
}

function displayAddSubjectGroupForm(classOptions, subjects) {
    let subjectCheckboxes = '<div class="row">';
    subjects.forEach((subject, index) => {
        const colors = ['#4dabf7', '#51cf66', '#ffa726', '#e74c3c', '#9b59b6', '#3498db'];
        const color = colors[index % colors.length];

        subjectCheckboxes += `
            <div class="col-md-6" style="margin-bottom: 8px;">
                <div class="checkbox" style="margin: 0; border: 2px solid ${color}30; padding: 10px; border-radius: 6px; background: linear-gradient(135deg, ${color}08 0%, ${color}03 100%); transition: all 0.2s;" onmouseover="this.style.borderColor='${color}'; this.style.boxShadow='0 2px 8px ${color}40';" onmouseout="this.style.borderColor='${color}30'; this.style.boxShadow='none';">
                    <label style="font-weight: normal; margin: 0; cursor: pointer; width: 100%; display: flex; align-items: center;">
                        <input type="checkbox" class="subject-checkbox" value="${subject.id}" style="margin-right: 8px;">
                        <div style="flex: 1;">
                            <div style="font-weight: 600; color: ${color}; font-size: 13px;">
                                <i class="fa fa-book" style="margin-right: 5px;"></i>${subject.subject_name}
                            </div>
                            ${subject.subject_code ? `<div style="font-size: 11px; color: #999; margin-top: 2px;">Code: ${subject.subject_code}</div>` : ''}
                        </div>
                    </label>
                </div>
            </div>
        `;
    });
    subjectCheckboxes += '</div>';

    Swal.fire({
        html: `
            <div class="widget-box">
                <div class="widget-header widget-header-small widget-header widget-header-small-flat">
                    <h4 class="widget-title">
                        <i class="ace-icon fa fa-plus-circle"></i>
                        Create Subject Group
                    </h4>
                    <div class="widget-toolbar">

                        <button type="button" onclick="saveSubjectGroupFromModal()" class="swal2-cancel btn-sm swal2-styled" aria-label="" style="background: #669fc7; display: inline-block; --swal2-action-button-focus-box-shadow: 0 0 0 3px rgba(12, 110, 196, 0.83);">
                            <i class="ace-icon fa fa-save"></i>
                            Save
                        </button>
                        

                        <button type="button" onclick="Swal.close()" class="swal2-cancel btn-sm swal2-styled" aria-label="" style="display: inline-block; --swal2-action-button-focus-box-shadow: 0 0 0 3px rgba(110, 120, 129, 0.5);"><i class="ace-icon fa fa-times"></i> Close</button>
                        
                    </div>
                </div>
                
                <div class="widget-body" style="padding: 0;">
                    <div class="widget-main" style="padding: 20px;">
                        <form id="subjectGroupForm">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">
                                            <i class="fa fa-tag text-purple"></i> Group Name <span style="color:#e74c3c;">*</span>
                                        </label>
                                        <input type="text" class="form-control" id="group_name" placeholder="e.g., Core Subjects, Science Stream" 
                                            style="height: 40px; font-size: 14px;" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">
                                            <i class="fa fa-building text-primary"></i> Select Class <span style="color:#e74c3c;">*</span>
                                        </label>
                                        <select class="form-control" id="group_class_id" required style="height: 40px; font-size: 14px;" onchange="loadSectionsForGroup(this.value)">
                                            ${classOptions}
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">
                                    <i class="fa fa-th text-info"></i> Select Sections <small>(Optional - Leave empty for all sections)</small>
                                </label>
                                <div id="sections_checkboxes" style="max-height: 180px; overflow-y: auto; border: 1px solid #ddd; padding: 10px; border-radius: 4px; background: #f9f9f9;">
                                    <p class="text-muted" style="margin: 0;">Please select a class first</p>
                                </div>
                            </div>
                            <div class="form-group">
                                <label style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">
                                    <i class="fa fa-book text-warning"></i> Select Subjects <span style="color:#e74c3c;">*</span>
                                    <span id="subject_count_badge" class="badge" style="background: #ffa726; color: white; margin-left: 8px; padding: 4px 8px;">0 selected</span>
                                    <button type="button" class="btn btn-xs btn-default" onclick="toggleAllSubjects(true)" style="margin-left: 10px;">Select All</button>
                                    <button type="button" class="btn btn-xs btn-default" onclick="toggleAllSubjects(false)">Deselect All</button>
                                </label>
                                <div id="subjects_checkboxes" style="max-height: 400px; overflow-y: auto; border: 1px solid #ddd; padding: 10px; border-radius: 4px; background: #f9f9f9;">
                                    ${subjectCheckboxes}
                                </div>
                            </div>
                            <div class="form-group">
                                <label style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">
                                    <i class="fa fa-comment text-info"></i> Comments
                                </label>
                                <textarea class="form-control" id="group_comments" rows="2" 
                                    placeholder="Additional notes..."
                                    style="font-size: 14px;"></textarea>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        `,
        width: '1200px',
        padding: 0,
        showConfirmButton: false,
        showCancelButton: false,
        customClass: {
            popup: 'swal2-noanimation'
        },
        heightAuto: false,
        didOpen: () => {
            // Add event listeners to checkboxes for live counter
            $(document).on('change', '.subject-checkbox', function() {
                updateSubjectCounter();
            });
            updateSubjectCounter();
        }
    });
}

function updateSubjectCounter() {
    const count = $('.subject-checkbox:checked').length;
    $('#subject_count_badge').text(count + ' selected');
    if (count > 0) {
        $('#subject_count_badge').css('background', '#51cf66');
    } else {
        $('#subject_count_badge').css('background', '#ffa726');
    }
}

function updateEditSubjectCounter() {
    const count = $('.edit-subject-checkbox:checked').length;
    $('#edit_subject_count_badge').text(count + ' selected');
    if (count > 0) {
        $('#edit_subject_count_badge').css('background', '#51cf66');
    } else {
        $('#edit_subject_count_badge').css('background', '#ffa726');
    }
}

function loadSectionsForGroup(classId) {
    if (!classId) {
        $('#sections_checkboxes').html(
            '<p class="text-muted" style="margin: 0;">Please select a class first</p>');
        return;
    }

    $.ajax({
        url: 'index.php?r=academic/sections&json=1&class_id=' + classId,
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            let html = '';
            if (response.success && response.data && response.data.length > 0) {
                response.data.forEach(section => {
                    html += `
                        <div class="checkbox" style="margin: 5px 0;">
                            <label style="font-weight: normal;">
                                <input type="checkbox" class="section-checkbox" value="${section.id}">
                                <span style="margin-left: 5px;">${section.section_name}</span>
                            </label>
                        </div>
                    `;
                });
            } else {
                html =
                    '<p class="text-muted" style="margin: 0;">No sections found for this class</p>';
            }
            $('#sections_checkboxes').html(html);
        },
        error: function() {
            $('#sections_checkboxes').html(
                '<p class="text-danger" style="margin: 0;">Failed to load sections</p>');
        }
    });
}

function toggleAllSubjects(select) {
    $('.subject-checkbox').prop('checked', select);
    updateSubjectCounter();
}

function toggleEditSubjects(select) {
    $('.edit-subject-checkbox').prop('checked', select);
    updateEditSubjectCounter();
}

function saveSubjectGroupFromModal() {
    const groupName = document.getElementById('group_name').value;
    const classId = document.getElementById('group_class_id').value;

    if (!groupName) {
        Swal.fire({
            icon: 'error',
            title: 'Validation Error',
            text: 'Please enter a group name',
            timer: 2000
        });
        return;
    }
    if (!classId) {
        Swal.fire({
            icon: 'error',
            title: 'Validation Error',
            text: 'Please select a class',
            timer: 2000
        });
        return;
    }

    // Get selected subjects
    const selectedSubjects = [];
    $('.subject-checkbox:checked').each(function() {
        selectedSubjects.push($(this).val());
    });

    if (selectedSubjects.length === 0) {
        Swal.fire({
            icon: 'error',
            title: 'Validation Error',
            text: 'Please select at least one subject',
            timer: 2000
        });
        return;
    }

    // Get selected sections
    const selectedSections = [];
    $('.section-checkbox:checked').each(function() {
        selectedSections.push($(this).val());
    });

    const data = {
        group_name: groupName,
        class_id: classId,
        subject_ids: selectedSubjects,
        section_ids: selectedSections,
        comments: document.getElementById('group_comments').value
    };

    console.log('Collected subject IDs:', selectedSubjects);
    console.log('Form data to save:', data);

    saveSubjectGroup(data);
}

function saveSubjectGroup(data) {
    console.log('Saving subject group data:', data);
    console.log('Subject IDs:', data.subject_ids);

    // Build URL-encoded data manually to ensure arrays are properly formatted
    let postData = 'group_name=' + encodeURIComponent(data.group_name);
    postData += '&class_id=' + encodeURIComponent(data.class_id);
    postData += '&comments=' + encodeURIComponent(data.comments || '');

    // Add subject IDs as array (always with [] notation)
    if (data.subject_ids && data.subject_ids.length > 0) {
        data.subject_ids.forEach(function(id) {
            postData += '&subject_ids[]=' + encodeURIComponent(id);
        });
    }

    // Add section IDs as array (always with [] notation)
    if (data.section_ids && data.section_ids.length > 0) {
        data.section_ids.forEach(function(id) {
            postData += '&section_ids[]=' + encodeURIComponent(id);
        });
    }

    console.log('POST data string:', postData);

    $.ajax({
        url: 'index.php?r=academic/subjectgroup',
        type: 'POST',
        data: postData,
        contentType: 'application/x-www-form-urlencoded',
        dataType: 'json',
        success: function(response) {
            console.log('Save response:', response);
            if (response.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: response.message || 'Subject group saved successfully',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    showSubjectGroupModal();
                });
            } else {
                console.error('Save failed:', response);
                if (response.debug) {
                    console.error('Debug info:', response.debug);
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: response.message || 'Failed to save subject group',
                    footer: response.debug ?
                        '<small>Check browser console for debug info</small>' : ''
                });
            }
        },
        error: function(xhr, status, error) {
            console.error('AJAX Error:', xhr.responseText);
            Swal.fire('Error!', 'Failed to save subject group. Check console for details.',
                'error');
        }
    });
}

function editSubjectGroup(groupId, groupName, classId, subjectIds, sectionIds, comments) {
    const classesData = <?= json_encode($classDistribution) ?>;

    let classOptions = '';
    classesData.forEach(cls => {
        const selected = cls.class_id == classId ? 'selected' : '';
        classOptions += `<option value="${cls.class_id}" ${selected}>${cls.class_name}</option>`;
    });

    // subjectIds and sectionIds are now already arrays, no need to parse

    // Fetch subjects
    $.ajax({
        url: 'index.php?r=academic/subjectgroup&json=1&all_subjects=1',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success && response.data) {
                displayEditSubjectGroupForm(groupId, groupName, classId, subjectIds, sectionIds,
                    comments,
                    classOptions, response.data);
            } else {
                Swal.fire('Error!', 'Failed to load subjects', 'error');
            }
        },
        error: function() {
            Swal.fire('Error!', 'Failed to load subjects', 'error');
        }
    });
}

function displayEditSubjectGroupForm(groupId, groupName, classId, subjectIds, sectionIds, comments,
    classOptions,
    subjects) {
    console.log('=== EDIT FORM DATA ===');
    console.log('groupId:', groupId);
    console.log('groupName:', groupName);
    console.log('classId:', classId);
    console.log('subjectIds (raw):', subjectIds, 'Type:', typeof subjectIds, 'IsArray:', Array.isArray(
        subjectIds));
    console.log('sectionIds (raw):', sectionIds, 'Type:', typeof sectionIds, 'IsArray:', Array.isArray(
        sectionIds));
    console.log('comments:', comments);
    console.log('Available subjects:', subjects);

    // Ensure subjectIds are integers for comparison (handle both array and non-array)
    let selectedSubjectIds = [];
    if (Array.isArray(subjectIds)) {
        selectedSubjectIds = subjectIds.map(id => parseInt(id));
    } else if (subjectIds) {
        selectedSubjectIds = [parseInt(subjectIds)];
    }

    // Ensure sectionIds are integers
    let selectedSectionIds = [];
    if (Array.isArray(sectionIds)) {
        selectedSectionIds = sectionIds.map(id => parseInt(id));
    } else if (sectionIds) {
        selectedSectionIds = [parseInt(sectionIds)];
    }

    console.log('Processed selectedSubjectIds:', selectedSubjectIds, 'Length:', selectedSubjectIds.length);
    console.log('Processed selectedSectionIds:', selectedSectionIds, 'Length:', selectedSectionIds.length);

    let subjectCheckboxes = '<div class="row">';
    subjects.forEach((subject, index) => {
        const colors = ['#4dabf7', '#51cf66', '#ffa726', '#e74c3c', '#9b59b6', '#3498db'];
        const color = colors[index % colors.length];

        // Check if this subject ID is in the selected array (compare as integers)
        const subjectIdInt = parseInt(subject.id);
        const isChecked = selectedSubjectIds.includes(subjectIdInt);
        const checked = isChecked ? 'checked' : '';

        console.log(
            `Subject ${subject.subject_name} (ID raw: "${subject.id}", parsed: ${subjectIdInt}, type: ${typeof subjectIdInt})`
        );
        console.log(`  selectedSubjectIds:`, selectedSubjectIds);
        console.log(`  includes check: ${isChecked} (${selectedSubjectIds.includes(subjectIdInt)})`);
        console.log(`  will be: ${isChecked ? 'CHECKED' : 'NOT checked'}`);

        subjectCheckboxes += `
            <div class="col-md-6" style="margin-bottom: 8px;">
                <div class="checkbox" style="margin: 0; border: 2px solid ${color}30; padding: 10px; border-radius: 6px; background: linear-gradient(135deg, ${color}08 0%, ${color}03 100%); transition: all 0.2s;" onmouseover="this.style.borderColor='${color}'; this.style.boxShadow='0 2px 8px ${color}40';" onmouseout="this.style.borderColor='${color}30'; this.style.boxShadow='none';">
                    <label style="font-weight: normal; margin: 0; cursor: pointer; width: 100%; display: flex; align-items: center;">
                        <input type="checkbox" class="edit-subject-checkbox" value="${subjectIdInt}" ${checked} style="margin-right: 8px;">
                        <div style="flex: 1;">
                            <div style="font-weight: 600; color: ${color}; font-size: 13px;">
                                <i class="fa fa-book" style="margin-right: 5px;"></i>${subject.subject_name}
                            </div>
                            ${subject.subject_code ? `<div style="font-size: 11px; color: #999; margin-top: 2px;">Code: ${subject.subject_code}</div>` : ''}
                        </div>
                    </label>
                </div>
            </div>
        `;
    });
    subjectCheckboxes += '</div>';

    Swal.fire({
        html: `
            <div class="widget-box">
                <div class="widget-header widget-header-small widget-header widget-header-small-flat">
                    <h4 class="widget-title">
                        <i class="ace-icon fa fa-edit"></i>
                        Edit Subject Group
                    </h4>
                    <div class="widget-toolbar">

                        <button type="button" onclick="updateSubjectGroupFromModal(${groupId})" class="swal2-cancel btn-sm swal2-styled" aria-label="" style="background: #669fc7; display: inline-block; --swal2-action-button-focus-box-shadow: 0 0 0 3px rgba(12, 110, 196, 0.83);">
                            <i class="ace-icon fa fa-save"></i>
                            Update
                        </button>
                        

                        <button type="button" onclick="Swal.close()" class="swal2-cancel btn-sm swal2-styled" aria-label="" style="display: inline-block; --swal2-action-button-focus-box-shadow: 0 0 0 3px rgba(110, 120, 129, 0.5);"><i class="ace-icon fa fa-times"></i> Close</button>
                        
                    </div>
                </div>
                
                <div class="widget-body" style="padding: 0;">
                    <div class="widget-main" style="padding: 20px;">
                        <form id="editSubjectGroupForm">
                            <input type="hidden" id="edit_group_id" value="${groupId}">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">
                                            <i class="fa fa-tag text-purple"></i> Group Name <span style="color:#e74c3c;">*</span>
                                        </label>
                                        <input type="text" class="form-control" id="edit_group_name" value="${groupName}" 
                                            style="height: 40px; font-size: 14px;" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">
                                            <i class="fa fa-building text-primary"></i> Class <span style="color:#e74c3c;">*</span>
                                        </label>
                                        <select class="form-control" id="edit_group_class_id" required style="height: 40px; font-size: 14px;" onchange="loadSectionsForEditGroup(this.value, ${JSON.stringify(selectedSectionIds)})">
                                            ${classOptions}
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">
                                    <i class="fa fa-th text-info"></i> Sections <small>(Optional)</small>
                                </label>
                                <div id="edit_sections_checkboxes" style="max-height: 180px; overflow-y: auto; border: 1px solid #ddd; padding: 10px; border-radius: 4px; background: #f9f9f9;">
                                    <p class="text-muted" style="margin: 0;">Loading sections...</p>
                                </div>
                            </div>
                            <div class="form-group">
                                <label style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">
                                    <i class="fa fa-book text-warning"></i> Subjects <span style="color:#e74c3c;">*</span>
                                    <span id="edit_subject_count_badge" class="badge" style="background: #ffa726; color: white; margin-left: 8px; padding: 4px 8px;">0 selected</span>
                                    <button type="button" class="btn btn-xs btn-default" onclick="toggleEditSubjects(true)" style="margin-left: 10px;">Select All</button>
                                    <button type="button" class="btn btn-xs btn-default" onclick="toggleEditSubjects(false)">Deselect All</button>
                                </label>
                                <div id="edit_subjects_checkboxes" style="max-height: 400px; overflow-y: auto; border: 1px solid #ddd; padding: 10px; border-radius: 4px; background: #f9f9f9;">
                                    ${subjectCheckboxes}
                                </div>
                            </div>
                            <div class="form-group">
                                <label style="font-weight: 600; color: #2c3e50; margin-bottom: 8px;">
                                    <i class="fa fa-comment text-info"></i> Comments
                                </label>
                                <textarea class="form-control" id="edit_group_comments" rows="2"
                                    style="font-size: 14px;">${comments || ''}</textarea>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        `,
        width: '1200px',
        padding: 0,
        showConfirmButton: false,
        showCancelButton: false,
        customClass: {
            popup: 'swal2-noanimation'
        },
        heightAuto: false,
        didOpen: () => {
            // Load sections for the current class
            loadSectionsForEditGroup(classId, selectedSectionIds);

            // Add event listeners to checkboxes for live counter
            $(document).on('change', '.edit-subject-checkbox', function() {
                updateEditSubjectCounter();
            });
            updateEditSubjectCounter();
        }
    });
}

function loadSectionsForEditGroup(classId, selectedSectionIds) {
    console.log('=== LOAD SECTIONS FOR EDIT GROUP ===');
    console.log('classId:', classId);
    console.log('selectedSectionIds (raw):', selectedSectionIds, 'Type:', typeof selectedSectionIds, 'IsArray:',
        Array
        .isArray(selectedSectionIds));

    if (!classId) {
        $('#edit_sections_checkboxes').html(
            '<p class="text-muted" style="margin: 0;">Please select a class first</p>');
        return;
    }

    // Ensure selectedSectionIds is an array of integers
    let selectedIds = [];
    if (Array.isArray(selectedSectionIds)) {
        selectedIds = selectedSectionIds.map(id => parseInt(id));
    } else if (selectedSectionIds) {
        selectedIds = [parseInt(selectedSectionIds)];
    }

    console.log('Processed selectedIds:', selectedIds);

    $.ajax({
        url: 'index.php?r=academic/sections&json=1&class_id=' + classId,
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            console.log('Sections API response:', response);
            let html = '';
            if (response.success && response.data && response.data.length > 0) {
                console.log('Processing sections:', response.data);
                response.data.forEach(section => {
                    const sectionIdInt = parseInt(section.id);
                    const isChecked = selectedIds.includes(sectionIdInt);
                    const checked = isChecked ? 'checked' : '';

                    console.log(
                        `Section "${section.section_name}" (ID raw: "${section.id}", parsed: ${sectionIdInt})`
                    );
                    console.log(`  selectedIds:`, selectedIds);
                    console.log(`  includes check: ${isChecked}`);
                    console.log(`  will be: ${isChecked ? 'CHECKED' : 'NOT checked'}`);

                    html += `
                        <div class="checkbox" style="margin: 5px 0;">
                            <label style="font-weight: normal;">
                                <input type="checkbox" class="section-checkbox" value="${sectionIdInt}" ${checked}>
                                <span style="margin-left: 5px;">${section.section_name}</span>
                            </label>
                        </div>
                    `;
                });
            } else {
                html =
                    '<p class="text-muted" style="margin: 0;">No sections found for this class</p>';
            }
            $('#edit_sections_checkboxes').html(html);
            console.log('Sections HTML updated');
        },
        error: function(xhr, status, error) {
            console.error('Error loading sections:', error);
            console.error('Response:', xhr.responseText);
            $('#edit_sections_checkboxes').html(
                '<p class="text-danger" style="margin: 0;">Failed to load sections</p>');
        }
    });
}

function updateSubjectGroupFromModal(groupId) {
    const groupName = document.getElementById('edit_group_name').value;
    const classId = document.getElementById('edit_group_class_id').value;

    if (!groupName) {
        Swal.fire({
            icon: 'error',
            title: 'Validation Error',
            text: 'Please enter a group name',
            timer: 2000
        });
        return;
    }
    if (!classId) {
        Swal.fire({
            icon: 'error',
            title: 'Validation Error',
            text: 'Please select a class',
            timer: 2000
        });
        return;
    }

    // Get selected subjects - use edit-subject-checkbox for edit form
    const selectedSubjects = [];
    $('.edit-subject-checkbox:checked').each(function() {
        selectedSubjects.push($(this).val());
    });

    if (selectedSubjects.length === 0) {
        Swal.fire({
            icon: 'error',
            title: 'Validation Error',
            text: 'Please select at least one subject',
            timer: 2000
        });
        return;
    }

    // Get selected sections - use section-checkbox (same for both add and edit)
    const selectedSections = [];
    $('.section-checkbox:checked').each(function() {
        selectedSections.push($(this).val());
    });

    const data = {
        group_id: groupId,
        group_name: groupName,
        class_id: classId,
        subject_ids: selectedSubjects,
        section_ids: selectedSections,
        comments: document.getElementById('edit_group_comments').value
    };

    updateSubjectGroup(data);
}

function updateSubjectGroup(data) {
    console.log('Updating subject group data:', data);
    console.log('Subject IDs to update:', data.subject_ids);

    // Build URL-encoded data manually to ensure arrays are properly formatted
    let postData = 'group_id=' + encodeURIComponent(data.group_id);
    postData += '&group_name=' + encodeURIComponent(data.group_name);
    postData += '&class_id=' + encodeURIComponent(data.class_id);
    postData += '&comments=' + encodeURIComponent(data.comments || '');

    // Add subject IDs as array (always with [] notation)
    if (data.subject_ids && data.subject_ids.length > 0) {
        data.subject_ids.forEach(function(id) {
            postData += '&subject_ids[]=' + encodeURIComponent(id);
        });
    }

    // Add section IDs as array (always with [] notation)
    if (data.section_ids && data.section_ids.length > 0) {
        data.section_ids.forEach(function(id) {
            postData += '&section_ids[]=' + encodeURIComponent(id);
        });
    }

    console.log('POST data string:', postData);

    $.ajax({
        url: 'index.php?r=academic/subjectgroup',
        type: 'POST',
        data: postData,
        contentType: 'application/x-www-form-urlencoded',
        dataType: 'json',
        success: function(response) {
            console.log('Update response:', response);
            if (response.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Updated!',
                    text: response.message || 'Subject group updated successfully',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    showSubjectGroupModal();
                });
            } else {
                console.error('Update failed:', response);
                if (response.debug) {
                    console.error('Debug info:', response.debug);
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: response.message || 'Failed to update subject group',
                    footer: response.debug ?
                        '<small>Check browser console for debug info</small>' : ''
                });
            }
        },
        error: function(xhr, status, error) {
            console.error('AJAX Error:', xhr.responseText);
            Swal.fire('Error!', 'Failed to update subject group. Check console for details.',
                'error');
        }
    });
}

function deleteSubjectGroupConfirm(groupId, groupName) {
    Swal.fire({
        title: 'Delete Subject Group?',
        html: `Are you sure you want to delete <strong>${groupName}</strong>?<br><small class="text-danger">This action cannot be undone.</small>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e74c3c',
        cancelButtonColor: '#95a5a6',
        confirmButtonText: '<i class="fa fa-trash"></i> Yes, delete it!',
        cancelButtonText: '<i class="fa fa-times"></i> Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: 'index.php?r=academic/subjectgroup',
                type: 'POST',
                data: {
                    delete_group: true,
                    group_id: groupId
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: response.message,
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            showSubjectGroupModal();
                        });
                    } else {
                        Swal.fire('Error!', response.message, 'error');
                    }
                },
                error: function() {
                    Swal.fire('Error!', 'Failed to delete subject group', 'error');
                }
            });
        }
    });
}

// ========================================
// PROMOTE STUDENTS
// ========================================
function showPromoteStudentsModal() {
    window.location.href = 'index.php?r=academic/promotestudents';
}

// ========================================
// ACADEMIC REPORTS
// ========================================
function showAcademicReportsModal() {
    window.location.href = 'index.php?r=academic/reports';
}

// Academic Guide Modal
function showAcademicGuideModal() {
    Swal.fire({
        title: '<i class="fa fa-graduation-cap" style="color: #667eea;"></i> How Academic Management Works?',
        html: `
                <div style="text-align: left; font-size: 13px; max-height: 70vh; overflow-y: auto; padding: 10px;">
                    <!-- Academic Overview -->
                    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 12px; border-radius: 6px; margin-bottom: 15px;">
                        <h4 style="margin: 0 0 8px 0; font-size: 15px;"><i class="fa fa-info-circle"></i> What is Academic Management?</h4>
                        <p style="margin: 0; font-size: 12px; line-height: 1.4;">
                            Academic Management helps organize classes, sections, subjects, teachers, and timetables efficiently 
                            to streamline educational operations and improve learning outcomes.
                        </p>
                    </div>

                    <!-- Academic Flow -->
                    <div style="background: #f8f9fa; padding: 12px; border-radius: 6px; margin-bottom: 15px; border-left: 4px solid #667eea;">
                        <h4 style="margin: 0 0 10px 0; font-size: 14px; color: #2c3e50;"><i class="fa fa-sitemap"></i> Academic Setup Flow</h4>
                        
                        <div style="display: flex; align-items: center; margin-bottom: 8px;">
                            <div style="background: #4dabf7; color: white; width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 11px; flex-shrink: 0;">1</div>
                            <div style="margin-left: 10px;">
                                <strong style="font-size: 12px; color: #4dabf7;">
                                    <a href="index.php?r=academic/classes" style="color: #4dabf7; text-decoration: none;">Create Classes →</a>
                                </strong>
                                <p style="margin: 2px 0 0 0; font-size: 11px; color: #666;">Define grade levels (e.g., Class 1, Class 2, etc.)</p>
                            </div>
                        </div>

                        <div style="border-left: 2px dashed #ddd; height: 15px; margin-left: 13px;"></div>

                        <div style="display: flex; align-items: center; margin-bottom: 8px;">
                            <div style="background: #51cf66; color: white; width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 11px; flex-shrink: 0;">2</div>
                            <div style="margin-left: 10px;">
                                <strong style="font-size: 12px; color: #51cf66;">
                                    <a href="index.php?r=academic/sections" style="color: #51cf66; text-decoration: none;">Add Sections →</a>
                                </strong>
                                <p style="margin: 2px 0 0 0; font-size: 11px; color: #666;">Create sections within each class (Section A, B, C)</p>
                            </div>
                        </div>

                        <div style="border-left: 2px dashed #ddd; height: 15px; margin-left: 13px;"></div>

                        <div style="display: flex; align-items: center; margin-bottom: 8px;">
                            <div style="background: #ffa726; color: white; width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 11px; flex-shrink: 0;">3</div>
                            <div style="margin-left: 10px;">
                                <strong style="font-size: 12px; color: #ffa726;">
                                    <a href="index.php?r=academic/subjects" style="color: #ffa726; text-decoration: none;">Define Subjects →</a>
                                </strong>
                                <p style="margin: 2px 0 0 0; font-size: 11px; color: #666;">Add subjects/courses (Math, Science, English)</p>
                            </div>
                        </div>

                        <div style="border-left: 2px dashed #ddd; height: 15px; margin-left: 13px;"></div>

                        <div style="display: flex; align-items: center; margin-bottom: 8px;">
                            <div style="background: #9b59b6; color: white; width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 11px; flex-shrink: 0;">4</div>
                            <div style="margin-left: 10px;">
                                <strong style="font-size: 12px; color: #9b59b6;">Assign Teachers</strong>
                                <p style="margin: 2px 0 0 0; font-size: 11px; color: #666;">Assign teachers to classes and subjects</p>
                            </div>
                        </div>

                        <div style="border-left: 2px dashed #ddd; height: 15px; margin-left: 13px;"></div>

                        <div style="display: flex; align-items: center; margin-bottom: 8px;">
                            <div style="background: #3498db; color: white; width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 11px; flex-shrink: 0;">5</div>
                            <div style="margin-left: 10px;">
                                <strong style="font-size: 12px; color: #3498db;">
                                    <a href="index.php?r=academic/timetable" style="color: #3498db; text-decoration: none;">Create Timetable →</a>
                                </strong>
                                <p style="margin: 2px 0 0 0; font-size: 11px; color: #666;">Schedule classes and periods</p>
                            </div>
                        </div>

                        <div style="border-left: 2px dashed #ddd; height: 15px; margin-left: 13px;"></div>

                        <div style="display: flex; align-items: center;">
                            <div style="background: #28a745; color: white; width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 11px; flex-shrink: 0;">6</div>
                            <div style="margin-left: 10px;">
                                <strong style="font-size: 12px; color: #28a745;">Manage Students</strong>
                                <p style="margin: 2px 0 0 0; font-size: 11px; color: #666;">Enroll students and promote annually</p>
                            </div>
                        </div>
                    </div>

                    <!-- Key Features -->
                    <div style="background: #fff3cd; padding: 12px; border-radius: 6px; margin-bottom: 15px; border-left: 4px solid #ffc107;">
                        <h4 style="margin: 0 0 10px 0; font-size: 14px; color: #856404;"><i class="fa fa-star"></i> Key Features</h4>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; font-size: 11px;">
                            <div style="background: white; padding: 8px; border-radius: 4px;">
                                <strong style="color: #4dabf7;">
                                    <a href="index.php?r=academic/classes" style="color: #4dabf7; text-decoration: none;">
                                        <i class="fa fa-building"></i> Classes →
                                    </a>
                                </strong>
                                <p style="margin: 3px 0 0 0; color: #666;">Organize students by grade levels</p>
                            </div>
                            
                            <div style="background: white; padding: 8px; border-radius: 4px;">
                                <strong style="color: #51cf66;">
                                    <a href="index.php?r=academic/sections" style="color: #51cf66; text-decoration: none;">
                                        <i class="fa fa-th"></i> Sections →
                                    </a>
                                </strong>
                                <p style="margin: 3px 0 0 0; color: #666;">Divide classes into manageable groups</p>
                            </div>
                            
                            <div style="background: white; padding: 8px; border-radius: 4px;">
                                <strong style="color: #ffa726;">
                                    <a href="index.php?r=academic/subjects" style="color: #ffa726; text-decoration: none;">
                                        <i class="fa fa-book"></i> Subjects →
                                    </a>
                                </strong>
                                <p style="margin: 3px 0 0 0; color: #666;">Curriculum and course management</p>
                            </div>
                            
                            <div style="background: white; padding: 8px; border-radius: 4px;">
                                <strong style="color: #9b59b6;"><i class="fa fa-user"></i> Teachers</strong>
                                <p style="margin: 3px 0 0 0; color: #666;">Faculty assignment and scheduling</p>
                            </div>
                            
                            <div style="background: white; padding: 8px; border-radius: 4px;">
                                <strong style="color: #3498db;">
                                    <a href="index.php?r=academic/timetable" style="color: #3498db; text-decoration: none;">
                                        <i class="fa fa-calendar"></i> Timetable →
                                    </a>
                                </strong>
                                <p style="margin: 3px 0 0 0; color: #666;">Class and teacher schedules</p>
                            </div>
                            
                            <div style="background: white; padding: 8px; border-radius: 4px;">
                                <strong style="color: #e74c3c;"><i class="fa fa-arrow-up"></i> Promotions</strong>
                                <p style="margin: 3px 0 0 0; color: #666;">Annual student progression</p>
                            </div>
                        </div>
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

// Truncate Academic Records Function
function confirmTruncateAcademicRecords() {
    Swal.fire({
        title: '<i class="fa fa-exclamation-triangle text-danger"></i> Truncate Academic Records?',
        html: `
            <div style="text-align: left; padding: 10px;">
                <div class="alert alert-danger" style="margin-bottom: 15px;">
                    <h4 style="margin: 0 0 10px 0; font-size: 14px;"><i class="fa fa-warning"></i> <strong>CRITICAL WARNING!</strong></h4>
                    <p style="margin: 0; font-size: 12px;">This action will <strong>PERMANENTLY DELETE</strong> all academic data for your school:</p>
                </div>
                
                <div style="background: #fff3cd; padding: 12px; border-radius: 6px; margin-bottom: 12px; border-left: 4px solid #ffc107;">
                    <h5 style="margin: 0 0 8px 0; font-size: 13px; color: #856404;"><i class="fa fa-trash"></i> Data to be Deleted:</h5>
                    <ul style="margin: 0; padding-left: 20px; font-size: 12px; color: #666;">
                        <li><strong>Classes</strong> - All grade levels</li>
                        <li><strong>Sections</strong> - All section divisions</li>
                        <li><strong>Class-Section Assignments</strong> - All mappings</li>
                        <li><strong>Timetables</strong> - All schedules & entries</li>
                        <li><strong>Time Periods</strong> - All period configurations</li>
                        <li><strong>Class Teachers</strong> - All teacher assignments</li>
                        <li><strong>Subject Groups</strong> - All subject groupings</li>
                        <li><strong>Timetable Settings</strong> - All configuration settings</li>
                    </ul>
                </div>
                
                <div class="alert alert-info" style="margin-bottom: 10px; font-size: 12px;">
                    <i class="fa fa-info-circle"></i> <strong>Note:</strong> This will NOT delete:
                    <ul style="margin: 5px 0 0 20px; padding: 0;">
                        <li>Subjects</li>
                        <li>Teachers</li>
                        <li>Students</li>
                    </ul>
                </div>
                
                <div style="background: #f8d7da; padding: 10px; border-radius: 6px; border-left: 4px solid #dc3545; font-size: 12px;">
                    <p style="margin: 0; color: #721c24; font-weight: 600;">
                        <i class="fa fa-ban"></i> This action CANNOT be undone!
                    </p>
                </div>
                
                <div style="margin-top: 15px; padding: 10px; background: #f8f9fa; border-radius: 4px;">
                    <label style="font-size: 12px; font-weight: 600; color: #495057; display: flex; align-items: center;">
                        <input type="checkbox" id="confirm_truncate_checkbox" style="margin-right: 8px; width: 16px; height: 16px;">
                        I understand this will permanently delete all academic data
                    </label>
                </div>
            </div>
        `,
        icon: 'warning',
        width: '650px',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="fa fa-trash"></i> Yes, Truncate All Data!',
        cancelButtonText: '<i class="fa fa-times"></i> Cancel',
        preConfirm: () => {
            const checkbox = document.getElementById('confirm_truncate_checkbox');
            if (!checkbox.checked) {
                Swal.showValidationMessage('Please confirm by checking the checkbox');
                return false;
            }
            return true;
        }
    }).then((result) => {
        if (result.isConfirmed) {
            executeTruncateAcademicRecords();
        }
    });
}

function executeTruncateAcademicRecords() {
    // Show loading
    Swal.fire({
        title: '<i class="fa fa-spinner fa-spin"></i> Truncating...',
        html: 'Deleting all academic records. Please wait...',
        allowOutsideClick: false,
        allowEscapeKey: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    // Execute truncate via AJAX
    $.ajax({
        url: 'index.php?r=academic/dashboard',
        type: 'POST',
        data: {
            action: 'truncate_academic_records',
            <?= Yii::$app->request->csrfParam ?>: '<?= Yii::$app->request->csrfToken ?>'
        },
        dataType: 'json',
        success: function(response) {
            console.log('Truncate response:', response);

            if (response.success) {
                const details = response.details;
                Swal.fire({
                    icon: 'success',
                    title: '<span style="color: #28a745;">✓ Truncation Complete!</span>',
                    html: `
                        <div style="text-align: left; font-size: 12px;">
                            <p style="margin-bottom: 10px;"><strong>${response.message}</strong></p>
                            <div style="background: #f8f9fa; padding: 10px; border-radius: 4px;">
                                <h5 style="margin: 0 0 8px 0; font-size: 13px; color: #495057;">Records Deleted:</h5>
                                <ul style="margin: 0; padding-left: 20px; color: #666;">
                                    <li>Classes: <strong>${details.classes}</strong></li>
                                    <li>Sections: <strong>${details.sections}</strong></li>
                                    <li>Class-Section Assignments: <strong>${details.class_sections}</strong></li>
                                    <li>Timetables: <strong>${details.timetables}</strong></li>
                                    <li>Time Periods: <strong>${details.time_periods}</strong></li>
                                    <li>Class Teachers: <strong>${details.class_teachers}</strong></li>
                                    <li>Subject Groups: <strong>${details.subject_groups}</strong></li>
                                    <li>Timetable Settings: <strong>${details.timetable_settings}</strong></li>
                                </ul>
                                <hr style="margin: 10px 0;">
                                <p style="margin: 0; font-weight: 600; color: #28a745;">
                                    Total Records Deleted: ${details.total}
                                </p>
                            </div>
                        </div>
                    `,
                    width: '550px',
                    confirmButtonText: '<i class="fa fa-refresh"></i> Reload Dashboard',
                    confirmButtonColor: '#28a745'
                }).then(() => {
                    // Reload page to reflect changes
                    location.reload();
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Truncation Failed',
                    text: response.message ||
                        'An error occurred while truncating academic records',
                    confirmButtonColor: '#dc3545'
                });
            }
        },
        error: function(xhr, status, error) {
            console.error('Truncate error:', error);
            console.error('Response:', xhr.responseText);

            Swal.fire({
                icon: 'error',
                title: 'Error!',
                html: `
                    <p>Failed to truncate academic records</p>
                    <p style="font-size: 12px; color: #666;">Error: ${error}</p>
                `,
                confirmButtonColor: '#dc3545'
            });
        }
    });
}
</script>