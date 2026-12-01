<?php

use yii\helpers\Html;
use yii\helpers\Url;
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
/* Custom scrollbar for modal lists */
.widget-main::-webkit-scrollbar,
#noticesList::-webkit-scrollbar {
    width: 8px;
}

.widget-main::-webkit-scrollbar-track,
#noticesList::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.widget-main::-webkit-scrollbar-thumb,
#noticesList::-webkit-scrollbar-thumb {
    background: #c9c9c9;
    border-radius: 10px;
}

.widget-main::-webkit-scrollbar-thumb:hover,
#noticesList::-webkit-scrollbar-thumb:hover {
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

/* Mobile Responsive Quick Actions - Same View, Smaller Size */
@media (max-width: 767px) {

    /* Hide the How Noticeboard Works button on mobile */
    .nav-search {
        display: none !important;
    }

    /* Make button group responsive on mobile */
    .btn-group {
        display: flex !important;
        flex-wrap: wrap;
        gap: 6px;
    }

    .btn-group .btn {
        padding: 6px 10px !important;
        font-size: 11px !important;
        flex: 0 0 auto;
        white-space: nowrap;
    }

    .btn-group .btn .ace-icon {
        font-size: 11px;
    }

    /* Make widget header smaller on mobile */
    .widget-header-small h4 {
        font-size: 13px;
    }

    .widget-main.padding-8 {
        padding: 6px !important;
    }
}

/* Extra small screens - even more compact */
@media (max-width: 480px) {
    .btn-group .btn {
        padding: 5px 8px !important;
        font-size: 10px !important;
    }

    .btn-group .btn .ace-icon {
        font-size: 10px;
    }

    .btn-group {
        gap: 5px;
    }
}

/* Notice priority badges */
.priority-badge-urgent {
    background: #f56954;
    color: white;
    padding: 2px 6px;
    border-radius: 3px;
    font-size: 10px;
    font-weight: bold;
}

.priority-badge-important {
    background: #f39c12;
    color: white;
    padding: 2px 6px;
    border-radius: 3px;
    font-size: 10px;
    font-weight: bold;
}

.priority-badge-normal {
    background: #00a65a;
    color: white;
    padding: 2px 6px;
    border-radius: 3px;
    font-size: 10px;
    font-weight: bold;
}
</style>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="<?= Url::to(['site/index']) ?>">Home</a>
                </li>
                <li class="active">Noticeboard Dashboard</li>
            </ul>

            <div class="nav-search" id="nav-search">
                <span class="input-icon">
                    <button type="button" class="btn btn-info btn-sm" onclick="showNoticeboardGuideModal()">
                        <span class="ace-icon fa fa-question-circle icon-on-left"></span>
                        How Noticeboard Works?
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
                        <strong>Teacher View:</strong> You are viewing notices targeted to teachers and notices you
                        created.
                    </div>
                    <?php elseif ($isStudent): ?>
                    <div class="alert alert-success" style="margin-bottom: 20px;">
                        <button type="button" class="close" data-dismiss="alert">
                            <i class="ace-icon fa fa-times"></i>
                        </button>
                        <i class="ace-icon fa fa-graduation-cap"></i>
                        <strong>Student View:</strong> You are viewing notices targeted to students and your class.
                    </div>
                    <?php elseif (!$isAdmin): ?>
                    <div class="alert alert-info" style="margin-bottom: 20px;">
                        <button type="button" class="close" data-dismiss="alert">
                            <i class="ace-icon fa fa-times"></i>
                        </button>
                        <i class="ace-icon fa fa-info-circle"></i>
                        <strong>Note:</strong> You are viewing noticeboard data based on your role permissions.
                    </div>
                    <?php endif; ?>

                    <!-- Noticeboard Quick Actions -->
                    <?php if ($can && $can['can_add'] == '1'): ?>
                    <div class="widget-box" style="margin-bottom: 20px;">
                        <div class="widget-header widget-header-small widget-header-flat">
                            <h4 class="widget-title">
                                <i class="ace-icon fa fa-bolt orange"></i>
                                Quick Actions
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-8">
                                <div class="btn-group">
                                    <a href="<?= Url::to(['noticeboard/create']) ?>"
                                        class="btn btn-sm btn-white btn-success">
                                        <i class="ace-icon fa fa-plus-circle"></i> Create Notice
                                    </a>
                                    <a href="<?= Url::to(['noticeboard/index']) ?>"
                                        class="btn btn-sm btn-white btn-primary">
                                        <i class="ace-icon fa fa-list"></i> View All Notices
                                    </a>
                                    <a href="<?= Url::to(['noticeboard/index', 'priority' => 'urgent']) ?>"
                                        class="btn btn-sm btn-white btn-danger">
                                        <i class="ace-icon fa fa-exclamation-circle"></i> Urgent Notices
                                    </a>
                                    <?php if ($isAdmin): ?>
                                    <a href="<?= Url::to(['noticeboard/index', 'status' => 'expired']) ?>"
                                        class="btn btn-sm btn-white btn-warning">
                                        <i class="ace-icon fa fa-archive"></i> Expired Notices
                                    </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Statistics Cards Row 1 -->
                    <div class="row">
                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header widget-header-small">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-bullhorn blue"></i>
                                        Active Notices
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-blue">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-bullhorn"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span class="infobox-data-number"><?= $stats['total_active'] ?></span>
                                                <div class="infobox-content">
                                                    <a
                                                        href="<?= Url::to(['noticeboard/index', 'status' => 'active']) ?>">View
                                                        Active</a>
                                                </div>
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
                                        <i class="ace-icon fa fa-exclamation-circle red"></i>
                                        Urgent Notices
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-red">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-exclamation-circle"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span class="infobox-data-number"><?= $stats['total_urgent'] ?></span>
                                                <div class="infobox-content">
                                                    <a
                                                        href="<?= Url::to(['noticeboard/index', 'priority' => 'urgent']) ?>">View
                                                        Urgent</a>
                                                </div>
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
                                        <i class="ace-icon fa fa-clock-o orange"></i>
                                        Scheduled
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-orange">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-clock-o"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span
                                                    class="infobox-data-number"><?= $stats['total_scheduled'] ?></span>
                                                <div class="infobox-content">
                                                    <a
                                                        href="<?= Url::to(['noticeboard/index', 'status' => 'scheduled']) ?>">View
                                                        Scheduled</a>
                                                </div>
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
                                        <i class="ace-icon fa fa-eye green"></i>
                                        <?= $isAdmin ? 'Total Views' : 'My Views' ?>
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-green">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-eye"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span
                                                    class="infobox-data-number"><?= number_format($stats['total_views']) ?></span>
                                                <div class="infobox-content">
                                                    <?= $isAdmin ? 'All notices' : 'Notices viewed' ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Statistics Cards Row 2 -->
                    <?php if ($isAdmin || $isTeacher): ?>
                    <div class="row">
                        <?php if ($isAdmin): ?>
                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header widget-header-small">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-archive grey"></i>
                                        Expired
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-grey">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-archive"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span class="infobox-data-number"><?= $stats['total_expired'] ?></span>
                                                <div class="infobox-content">
                                                    <a
                                                        href="<?= Url::to(['noticeboard/index', 'status' => 'expired']) ?>">View
                                                        Expired</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header widget-header-small">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-user purple"></i>
                                        My Notices
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-purple">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-user"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span class="infobox-data-number"><?= $stats['my_notices'] ?></span>
                                                <div class="infobox-content">
                                                    Notices I created
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="hr hr-18 dotted hr-double"></div>

                    <!-- Charts Row -->
                    <?php if ($isAdmin && !empty($categoryDistribution)): ?>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="widget-box">
                                <div class="widget-header widget-header-small">
                                    <h4 class="widget-title">
                                        <i class="ace-icon fa fa-pie-chart"></i>
                                        Category Distribution
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main padding-8">
                                        <canvas id="categoryChart" style="height: 300px;"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="widget-box">
                                <div class="widget-header widget-header-small">
                                    <h4 class="widget-title">
                                        <i class="ace-icon fa fa-bar-chart"></i>
                                        Priority Distribution
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main padding-8">
                                        <canvas id="priorityChart" style="height: 300px;"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="hr hr-18 dotted hr-double"></div>
                    <?php endif; ?>

                    <!-- Recent Notices and Quick Info -->
                    <div class="row">
                        <div class="col-sm-8">
                            <div class="widget-box">
                                <div class="widget-header widget-header-small">
                                    <h4 class="widget-title">
                                        <i class="ace-icon fa fa-list"></i>
                                        Recent Notices
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main padding-4">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered table-hover no_search">
                                                <thead>
                                                    <tr>
                                                        <th>Title</th>
                                                        <th>Category</th>
                                                        <th>Priority</th>
                                                        <th>Date</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php if (empty($recentNotices)): ?>
                                                    <tr>
                                                        <td colspan="5" class="text-center">No recent notices found</td>
                                                    </tr>
                                                    <?php else: ?>
                                                    <?php foreach ($recentNotices as $notice): ?>
                                                    <tr>
                                                        <td>
                                                            <strong><?= Html::encode($notice['title']) ?></strong>
                                                            <?php if ($notice['is_pinned']): ?>
                                                            <span class="label label-info">
                                                                <i class="fa fa-thumb-tack"></i> Pinned
                                                            </span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <span
                                                                class="label label-default"><?= ucfirst($notice['category']) ?></span>
                                                        </td>
                                                        <td>
                                                            <?php
                                                                    $priorityClass = $notice['priority'] == 'urgent' ? 'danger' : ($notice['priority'] == 'important' ? 'warning' : 'success');
                                                                    ?>
                                                            <span class="label label-<?= $priorityClass ?>">
                                                                <?= strtoupper($notice['priority']) ?>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <small><?= date('M d, Y', strtotime($notice['start_date'])) ?></small>
                                                        </td>
                                                        <td>
                                                            <div class="action-buttons">
                                                                <a href="<?= Url::to(['noticeboard/view', 'id' => $notice['id']]) ?>"
                                                                    class="blue" title="View">
                                                                    <i class="ace-icon fa fa-eye bigger-130"></i>
                                                                </a>
                                                                <?php if ($can && $can['can_edit'] == '1'): ?>
                                                                <a href="<?= Url::to(['noticeboard/edit', 'id' => $notice['id']]) ?>"
                                                                    class="green" title="Edit">
                                                                    <i class="ace-icon fa fa-pencil bigger-130"></i>
                                                                </a>
                                                                <?php endif; ?>
                                                            </div>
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
                                        <i class="ace-icon fa fa-info-circle"></i>
                                        Notice Information
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main padding-6">
                                        <div class="itemdiv dialogdiv">
                                            <div class="body">
                                                <div class="name">
                                                    <i class="fa fa-check-circle green"></i>
                                                    Active Status
                                                </div>
                                                <div class="text">
                                                    <small class="grey">Currently visible notices</small>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="itemdiv dialogdiv">
                                            <div class="body">
                                                <div class="name">
                                                    <i class="fa fa-exclamation-triangle red"></i>
                                                    Urgent Priority
                                                </div>
                                                <div class="text">
                                                    <small class="grey">High priority announcements</small>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="itemdiv dialogdiv">
                                            <div class="body">
                                                <div class="name">
                                                    <i class="fa fa-clock-o orange"></i>
                                                    Scheduled
                                                </div>
                                                <div class="text">
                                                    <small class="grey">Future-dated notices</small>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="itemdiv dialogdiv">
                                            <div class="body">
                                                <div class="name">
                                                    <i class="fa fa-thumb-tack blue"></i>
                                                    Pinned
                                                </div>
                                                <div class="text">
                                                    <small class="grey">Always displayed at the top</small>
                                                </div>
                                            </div>
                                        </div>

                                        <?php if ($can && $can['can_add'] == '1'): ?>
                                        <div class="text-center" style="padding-top: 10px;">
                                            <a href="<?= Url::to(['noticeboard/index']) ?>"
                                                class="btn btn-xs btn-primary">
                                                View All Notices
                                            </a>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <!-- User Role Info -->
                            <div class="widget-box">
                                <div class="widget-header widget-header-small">
                                    <h4 class="widget-title">
                                        <i class="ace-icon fa fa-user"></i>
                                        Your Access Level
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main padding-6">
                                        <p style="margin-bottom: 10px;">
                                            <strong>Role:</strong>
                                            <span class="label label-info">
                                                <?php
                                                if ($isAdmin) {
                                                    echo 'Administrator';
                                                } elseif ($isTeacher) {
                                                    echo 'Teacher';
                                                } elseif ($isStudent) {
                                                    echo 'Student';
                                                } else {
                                                    echo 'User';
                                                }
                                                ?>
                                            </span>
                                        </p>
                                        <p style="margin-bottom: 5px;"><strong>Permissions:</strong></p>
                                        <ul style="list-style: none; padding-left: 0; margin: 0; font-size: 12px;">
                                            <?php if ($can): ?>
                                            <li style="padding: 3px 0;">
                                                <i class="fa fa-<?= $can['can_view'] ? 'check green' : 'times grey' ?>"
                                                    style="width: 20px;"></i>
                                                View Notices
                                            </li>
                                            <li style="padding: 3px 0;">
                                                <i class="fa fa-<?= $can['can_add'] ? 'check green' : 'times grey' ?>"
                                                    style="width: 20px;"></i>
                                                Create Notices
                                            </li>
                                            <li style="padding: 3px 0;">
                                                <i class="fa fa-<?= $can['can_edit'] ? 'check green' : 'times grey' ?>"
                                                    style="width: 20px;"></i>
                                                Edit Notices
                                            </li>
                                            <li style="padding: 3px 0;">
                                                <i class="fa fa-<?= $can['can_delete'] ? 'check green' : 'times grey' ?>"
                                                    style="width: 20px;"></i>
                                                Delete Notices
                                            </li>
                                            <?php endif; ?>
                                        </ul>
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
<?php if (!empty($categoryDistribution) && $isAdmin): ?>
// Category Distribution Chart
const categoryCtx = document.getElementById('categoryChart').getContext('2d');
const categoryData = <?= json_encode($categoryDistribution) ?>;
const categoryChart = new Chart(categoryCtx, {
    type: 'doughnut',
    data: {
        labels: categoryData.map(item => item.category.charAt(0).toUpperCase() + item.category.slice(1)),
        datasets: [{
            data: categoryData.map(item => item.count),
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

// Priority Distribution Chart
const priorityCtx = document.getElementById('priorityChart').getContext('2d');
const priorityChart = new Chart(priorityCtx, {
    type: 'bar',
    data: {
        labels: ['Urgent', 'Important', 'Normal'],
        datasets: [{
            label: 'Notices',
            data: [<?= $stats['total_urgent'] ?>, 0,
                <?= $stats['total_active'] - $stats['total_urgent'] ?>
            ],
            backgroundColor: ['#f56954', '#f39c12', '#00a65a']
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
<?php endif; ?>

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

<?php if (Yii::$app->session->hasFlash('toast')): ?>
Swal.fire({
    icon: 'warning',
    title: 'Notice',
    text: '<?= Yii::$app->session->getFlash('toast') ?>',
    timer: 3000,
    showConfirmButton: false
});
<?php endif; ?>

// Noticeboard Guide Modal
function showNoticeboardGuideModal() {
    Swal.fire({
        title: '<i class="fa fa-bullhorn" style="color: #667eea;"></i> How Noticeboard Works?',
        html: `
                <div style="text-align: left; font-size: 13px; max-height: 70vh; overflow-y: auto; padding: 10px;">
                    <!-- Noticeboard Overview -->
                    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 12px; border-radius: 6px; margin-bottom: 15px;">
                        <h4 style="margin: 0 0 8px 0; font-size: 15px;"><i class="fa fa-info-circle"></i> What is Noticeboard?</h4>
                        <p style="margin: 0; font-size: 12px; line-height: 1.4;">
                            Noticeboard helps schools communicate important announcements, events, and updates 
                            effectively to students, teachers, staff, and parents in a centralized system.
                        </p>
                    </div>

                    <!-- Noticeboard Flow -->
                    <div style="background: #f8f9fa; padding: 12px; border-radius: 6px; margin-bottom: 15px; border-left: 4px solid #667eea;">
                        <h4 style="margin: 0 0 10px 0; font-size: 14px; color: #2c3e50;"><i class="fa fa-sitemap"></i> Notice Creation Flow</h4>
                        
                        <div style="display: flex; align-items: center; margin-bottom: 8px;">
                            <div style="background: #4dabf7; color: white; width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 11px; flex-shrink: 0;">1</div>
                            <div style="margin-left: 10px;">
                                <strong style="font-size: 12px; color: #4dabf7;">Create Notice</strong>
                                <p style="margin: 2px 0 0 0; font-size: 11px; color: #666;">Add title, description, and category</p>
                            </div>
                        </div>

                        <div style="border-left: 2px dashed #ddd; height: 15px; margin-left: 13px;"></div>

                        <div style="display: flex; align-items: center; margin-bottom: 8px;">
                            <div style="background: #51cf66; color: white; width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 11px; flex-shrink: 0;">2</div>
                            <div style="margin-left: 10px;">
                                <strong style="font-size: 12px; color: #51cf66;">Set Priority</strong>
                                <p style="margin: 2px 0 0 0; font-size: 11px; color: #666;">Choose urgent, important, or normal</p>
                            </div>
                        </div>

                        <div style="border-left: 2px dashed #ddd; height: 15px; margin-left: 13px;"></div>

                        <div style="display: flex; align-items: center; margin-bottom: 8px;">
                            <div style="background: #ffa726; color: white; width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 11px; flex-shrink: 0;">3</div>
                            <div style="margin-left: 10px;">
                                <strong style="font-size: 12px; color: #ffa726;">Target Audience</strong>
                                <p style="margin: 2px 0 0 0; font-size: 11px; color: #666;">Select who should see the notice</p>
                            </div>
                        </div>

                        <div style="border-left: 2px dashed #ddd; height: 15px; margin-left: 13px;"></div>

                        <div style="display: flex; align-items: center; margin-bottom: 8px;">
                            <div style="background: #9b59b6; color: white; width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 11px; flex-shrink: 0;">4</div>
                            <div style="margin-left: 10px;">
                                <strong style="font-size: 12px; color: #9b59b6;">Schedule</strong>
                                <p style="margin: 2px 0 0 0; font-size: 11px; color: #666;">Set start and end dates</p>
                            </div>
                        </div>

                        <div style="border-left: 2px dashed #ddd; height: 15px; margin-left: 13px;"></div>

                        <div style="display: flex; align-items: center;">
                            <div style="background: #28a745; color: white; width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 11px; flex-shrink: 0;">5</div>
                            <div style="margin-left: 10px;">
                                <strong style="font-size: 12px; color: #28a745;">Publish</strong>
                                <p style="margin: 2px 0 0 0; font-size: 11px; color: #666;">Activate and notify recipients</p>
                            </div>
                        </div>
                    </div>

                    <!-- Key Features -->
                    <div style="background: #fff3cd; padding: 12px; border-radius: 6px; margin-bottom: 15px; border-left: 4px solid #ffc107;">
                        <h4 style="margin: 0 0 10px 0; font-size: 14px; color: #856404;"><i class="fa fa-star"></i> Key Features</h4>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; font-size: 11px;">
                            <div style="background: white; padding: 8px; border-radius: 4px;">
                                <strong style="color: #4dabf7;"><i class="fa fa-bullhorn"></i> Announcements</strong>
                                <p style="margin: 3px 0 0 0; color: #666;">Broadcast important news</p>
                            </div>
                            
                            <div style="background: white; padding: 8px; border-radius: 4px;">
                                <strong style="color: #51cf66;"><i class="fa fa-calendar"></i> Event Notices</strong>
                                <p style="margin: 3px 0 0 0; color: #666;">Schedule and announce events</p>
                            </div>
                            
                            <div style="background: white; padding: 8px; border-radius: 4px;">
                                <strong style="color: #ffa726;"><i class="fa fa-exclamation-circle"></i> Urgent Alerts</strong>
                                <p style="margin: 3px 0 0 0; color: #666;">High priority messages</p>
                            </div>
                            
                            <div style="background: white; padding: 8px; border-radius: 4px;">
                                <strong style="color: #9b59b6;"><i class="fa fa-users"></i> Targeted</strong>
                                <p style="margin: 3px 0 0 0; color: #666;">Specific audience selection</p>
                            </div>
                            
                            <div style="background: white; padding: 8px; border-radius: 4px;">
                                <strong style="color: #3498db;"><i class="fa fa-thumb-tack"></i> Pin Important</strong>
                                <p style="margin: 3px 0 0 0; color: #666;">Keep notices at top</p>
                            </div>
                            
                            <div style="background: white; padding: 8px; border-radius: 4px;">
                                <strong style="color: #e74c3c;"><i class="fa fa-paperclip"></i> Attachments</strong>
                                <p style="margin: 3px 0 0 0; color: #666;">Add files and documents</p>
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
</script>