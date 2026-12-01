<?php

use yii\widgets\LinkPager;

?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Home</a>
                </li>
                <li class="active">Recruitment Dashboard</li>
            </ul>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-xs-12">
                    <!-- Recruitment Quick Actions -->
                    <div class="widget-box" style="margin-bottom: 20px;">
                        <div class="widget-header widget-header-flat">
                            <h4 class="widget-title">
                                <i class="ace-icon fa fa-bolt orange"></i>
                                Recruitment Quick Actions
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-8">
                                <div class="btn-group">
                                    <?php
                                    $menus = Yii::$app->Permissions->getPermission(121);

                                    $randomClasses = [
                                        'btn btn-sm btn-white btn-primary',
                                        'btn btn-sm btn-white btn-success',
                                        'btn btn-sm btn-white btn-warning',
                                        'btn btn-sm btn-white btn-danger',
                                        'btn btn-sm btn-white btn-info',
                                        'btn btn-sm btn-white btn-purple'
                                    ];


                                    foreach ($menus as $menu) {

                                        // Assign random class
                                        $btnClass = $randomClasses[array_rand($randomClasses)];

                                        if (strpos($menu['link'], 'recruitment/') !== false) {
                                            echo '<a style="font-size:smaller" target="_blank" 
                                                    href="index.php?r=' . $menu['link'] . '" 
                                                    class="' . $btnClass . '">';
                                            echo '<i class="ace-icon fa ' . $menu['icon'] . '"></i>';
                                            echo $menu['name'];
                                            echo '</a>';
                                        }
                                    }
                                    ?>

                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Statistics Cards Row 1 - Vacancies -->
                    <div class="row">
                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-briefcase blue"></i>
                                        Total Vacancies
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-blue">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-briefcase"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span
                                                    class="infobox-data-number"><?= $stats['total_vacancies'] ?></span>
                                                <div class="infobox-content">
                                                    <a href="index.php?r=recruitment/vacancies">View all vacancies</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-check-circle green"></i>
                                        Active Vacancies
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
                                                    class="infobox-data-number"><?= $stats['active_vacancies'] ?></span>
                                                <div class="infobox-content">Currently open</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-times-circle red"></i>
                                        Closed Vacancies
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-red">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-times-circle"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span
                                                    class="infobox-data-number"><?= $stats['closed_vacancies'] ?></span>
                                                <div class="infobox-content">No longer accepting</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-user-plus purple"></i>
                                        Total Applicants
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-purple">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-user-plus"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span
                                                    class="infobox-data-number"><?= $stats['total_applicants'] ?></span>
                                                <div class="infobox-content">
                                                    <a href="index.php?r=recruitment/applicants">View all applicants</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Statistics Cards Row 2 - Applicants Status -->
                    <div class="row">
                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-clock-o orange"></i>
                                        Pending Applicants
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
                                                    class="infobox-data-number"><?= $stats['pending_applicants'] ?></span>
                                                <div class="infobox-content">Awaiting review</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-star yellow"></i>
                                        Shortlisted
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-yellow">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-star"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span
                                                    class="infobox-data-number"><?= $stats['shortlisted_applicants'] ?></span>
                                                <div class="infobox-content">
                                                    <a href="index.php?r=recruitment/shortlisted">View shortlisted</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-check green"></i>
                                        Selected
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-green">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-check"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span
                                                    class="infobox-data-number"><?= $stats['selected_applicants'] ?></span>
                                                <div class="infobox-content">Successfully selected</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-times red"></i>
                                        Rejected
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-red">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-times"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span
                                                    class="infobox-data-number"><?= $stats['rejected_applicants'] ?></span>
                                                <div class="infobox-content">Not selected</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Statistics Cards Row 3 - Interviews -->
                    <div class="row">
                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-calendar blue"></i>
                                        Total Interviews
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-blue">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-calendar"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span
                                                    class="infobox-data-number"><?= $stats['total_interviews'] ?></span>
                                                <div class="infobox-content">
                                                    <a href="index.php?r=recruitment/interviews">View all interviews</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-calendar-check-o green"></i>
                                        Upcoming Interviews
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-green">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-calendar-check-o"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span
                                                    class="infobox-data-number"><?= $stats['upcoming_interviews'] ?></span>
                                                <div class="infobox-content">Scheduled ahead</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-hourglass-half orange"></i>
                                        Pending Results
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
                                                    class="infobox-data-number"><?= $stats['pending_results'] ?></span>
                                                <div class="infobox-content">Awaiting evaluation</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-trophy green"></i>
                                        Selected from Interviews
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-green">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-trophy"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span
                                                    class="infobox-data-number"><?= $stats['selected_from_interviews'] ?></span>
                                                <div class="infobox-content">Interview success</div>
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
                                <div class="widget-header">
                                    <h4 class="widget-title">
                                        <i class="ace-icon fa fa-pie-chart"></i>
                                        Applicants by Status
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main padding-8">
                                        <canvas id="applicantsChart" style="height: 300px;"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="widget-box">
                                <div class="widget-header">
                                    <h4 class="widget-title">
                                        <i class="ace-icon fa fa-bar-chart"></i>
                                        Vacancies by Status
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main padding-8">
                                        <canvas id="vacanciesChart" style="height: 300px;"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="hr hr-18 dotted hr-double"></div>

                    <!-- Recent Activities and Lists -->
                    <div class="row">
                        <div class="col-sm-4">
                            <div class="widget-box">
                                <div class="widget-header">
                                    <h4 class="widget-title">
                                        <i class="ace-icon fa fa-briefcase"></i>
                                        Recent Vacancies
                                    </h4>
                                    <div class="widget-toolbar">
                                        <a href="index.php?r=recruitment/vacancies" class="btn btn-xs btn-info">
                                            View All
                                        </a>
                                    </div>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main padding-4">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Designation</th>
                                                        <th>Status</th>
                                                        <th>Posts</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php if (empty($recent_vacancies)): ?>
                                                        <tr>
                                                            <td colspan="3" class="text-center">No vacancies found</td>
                                                        </tr>
                                                    <?php else: ?>
                                                        <?php foreach ($recent_vacancies as $vacancy): ?>
                                                            <tr>
                                                                <td>
                                                                    <strong><?= htmlspecialchars($vacancy['designation'] ?? $vacancy['designation_from_table'] ?? 'N/A') ?></strong>
                                                                    <br>
                                                                    <small
                                                                        class="grey"><?= htmlspecialchars($vacancy['subjects'] ?? '') ?></small>
                                                                </td>
                                                                <td>
                                                                    <?php
                                                                    $statusColor = ($vacancy['status'] == 'Active') ? 'success' : 'default';
                                                                    ?>
                                                                    <span class="label label-<?= $statusColor ?>">
                                                                        <?= htmlspecialchars($vacancy['status']) ?>
                                                                    </span>
                                                                </td>
                                                                <td><?= htmlspecialchars($vacancy['no_of_posts']) ?></td>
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
                                <div class="widget-header">
                                    <h4 class="widget-title">
                                        <i class="ace-icon fa fa-users"></i>
                                        Recent Applicants
                                    </h4>
                                    <div class="widget-toolbar">
                                        <a href="index.php?r=recruitment/applicants" class="btn btn-xs btn-info">
                                            View All
                                        </a>
                                    </div>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main padding-4">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Name</th>
                                                        <th>Designation</th>
                                                        <th>Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php if (empty($recent_applicants)): ?>
                                                        <tr>
                                                            <td colspan="3" class="text-center">No applicants found</td>
                                                        </tr>
                                                    <?php else: ?>
                                                        <?php foreach ($recent_applicants as $applicant): ?>
                                                            <tr>
                                                                <td>
                                                                    <strong><?= htmlspecialchars($applicant['first_name'] . ' ' . $applicant['last_name']) ?></strong>
                                                                    <br>
                                                                    <small
                                                                        class="grey"><?= htmlspecialchars($applicant['email']) ?></small>
                                                                </td>
                                                                <td>
                                                                    <small><?= htmlspecialchars($applicant['designation'] ?? 'N/A') ?></small>
                                                                </td>
                                                                <td>
                                                                    <?php
                                                                    $statusColors = [
                                                                        'Pending' => 'warning',
                                                                        'Shortlisted' => 'info',
                                                                        'Selected' => 'success',
                                                                        'Rejected' => 'danger'
                                                                    ];
                                                                    $color = $statusColors[$applicant['application_status']] ?? 'default';
                                                                    ?>
                                                                    <span class="label label-<?= $color ?>">
                                                                        <?= htmlspecialchars($applicant['application_status']) ?>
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
                                <div class="widget-header">
                                    <h4 class="widget-title">
                                        <i class="ace-icon fa fa-calendar"></i>
                                        Upcoming Interviews
                                    </h4>
                                    <div class="widget-toolbar">
                                        <a href="index.php?r=recruitment/interviews" class="btn btn-xs btn-info">
                                            View All
                                        </a>
                                    </div>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main padding-4">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Applicant</th>
                                                        <th>Date & Time</th>
                                                        <th>Mode</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php if (empty($upcoming_interviews)): ?>
                                                        <tr>
                                                            <td colspan="3" class="text-center">No upcoming interviews</td>
                                                        </tr>
                                                    <?php else: ?>
                                                        <?php foreach ($upcoming_interviews as $interview): ?>
                                                            <tr>
                                                                <td>
                                                                    <strong><?= htmlspecialchars($interview['applicant_name'] ?? 'N/A') ?></strong>
                                                                    <br>
                                                                    <small
                                                                        class="grey"><?= htmlspecialchars($interview['designation'] ?? '') ?></small>
                                                                </td>
                                                                <td>
                                                                    <small>
                                                                        <?= date('M d, Y', strtotime($interview['interview_date'])) ?><br>
                                                                        <?= date('h:i A', strtotime($interview['interview_time'])) ?>
                                                                    </small>
                                                                </td>
                                                                <td>
                                                                    <?php
                                                                    $modeColors = [
                                                                        'In-Person' => 'success',
                                                                        'Online' => 'info',
                                                                        'Phone' => 'warning'
                                                                    ];
                                                                    $color = $modeColors[$interview['interview_mode']] ?? 'default';
                                                                    ?>
                                                                    <span class="label label-<?= $color ?>">
                                                                        <?= htmlspecialchars($interview['interview_mode'] ?? 'N/A') ?>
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
                    </div>
                </div>
            </div>
        </div><!-- /.page-content -->
    </div>
</div>

<script>
    // Applicants by Status Chart
    const applicantsCtx = document.getElementById('applicantsChart');
    if (applicantsCtx) {
        const applicantsData = <?= json_encode($applicants_by_status) ?>;

        // Prepare chart data
        const applicantLabels = [];
        const applicantCounts = [];
        const applicantColors = {
            'Pending': '#ffa726',
            'Shortlisted': '#42a5f5',
            'Selected': '#66bb6a',
            'Rejected': '#ef5350'
        };

        const chartColors = [];
        applicantsData.forEach(item => {
            applicantLabels.push(item.application_status || 'Unknown');
            applicantCounts.push(parseInt(item.count) || 0);
            chartColors.push(applicantColors[item.application_status] || '#9e9e9e');
        });

        // If no data, show empty state
        if (applicantCounts.length === 0 || applicantCounts.reduce((a, b) => a + b, 0) === 0) {
            applicantLabels.push('No Data');
            applicantCounts.push(1);
            chartColors.push('#e0e0e0');
        }

        const applicantsChart = new Chart(applicantsCtx, {
            type: 'doughnut',
            data: {
                labels: applicantLabels,
                datasets: [{
                    data: applicantCounts,
                    backgroundColor: chartColors,
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 15,
                            font: {
                                size: 12
                            }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = total > 0 ? ((context.parsed / total) * 100).toFixed(1) : 0;
                                label += context.parsed + ' (' + percentage + '%)';
                                return label;
                            }
                        }
                    }
                }
            }
        });
    }

    // Vacancies by Status Chart
    const vacanciesCtx = document.getElementById('vacanciesChart');
    if (vacanciesCtx) {
        const vacanciesData = <?= json_encode($vacancies_by_status) ?>;

        // Prepare chart data
        const vacancyLabels = [];
        const vacancyCounts = [];
        const vacancyColors = {
            'Active': '#66bb6a',
            'Closed': '#ef5350'
        };

        const chartColors = [];
        vacanciesData.forEach(item => {
            vacancyLabels.push(item.status || 'Unknown');
            vacancyCounts.push(parseInt(item.count) || 0);
            chartColors.push(vacancyColors[item.status] || '#9e9e9e');
        });

        // If no data, show empty state
        if (vacancyCounts.length === 0 || vacancyCounts.reduce((a, b) => a + b, 0) === 0) {
            vacancyLabels.push('No Data');
            vacancyCounts.push(1);
            chartColors.push('#e0e0e0');
        }

        const vacanciesChart = new Chart(vacanciesCtx, {
            type: 'bar',
            data: {
                labels: vacancyLabels,
                datasets: [{
                    label: 'Vacancies',
                    data: vacancyCounts,
                    backgroundColor: chartColors,
                    borderColor: chartColors.map(color => color.replace('0.8', '1')),
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            font: {
                                size: 12
                            }
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    },
                    x: {
                        ticks: {
                            font: {
                                size: 12
                            }
                        },
                        grid: {
                            display: false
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
                                return 'Vacancies: ' + context.parsed.y;
                            }
                        }
                    }
                }
            }
        });
    }

    // Flash messages
    <?php if (Yii::$app->session->hasFlash('toast')): ?>
        const toastMessage = '<?= addslashes(Yii::$app->session->getFlash('toast')) ?>';
        if (typeof showToast === 'function') {
            showToast(toastMessage);
        } else {
            Swal.fire({
                icon: 'info',
                title: 'Notification',
                text: toastMessage,
                timer: 3000,
                showConfirmButton: false
            });
        }
    <?php endif; ?>
</script>

<style>
    .infobox {
        padding: 15px;
        margin-bottom: 0;
    }

    .infobox-data-number {
        font-size: 28px;
        font-weight: bold;
        line-height: 1.2;
    }

    .infobox-content {
        margin-top: 5px;
        font-size: 12px;
    }

    .infobox-content a {
        color: inherit;
        text-decoration: none;
    }

    .infobox-content a:hover {
        text-decoration: underline;
    }

    .widget-box {
        margin-bottom: 20px;
    }

    .table-responsive {
        max-height: 400px;
        overflow-y: auto;
    }

    .table th {
        background-color: #f5f5f5;
        font-weight: 600;
        font-size: 12px;
    }

    .table td {
        font-size: 12px;
        vertical-align: middle;
    }

    .label {
        font-size: 11px;
        padding: 4px 8px;
    }

    .grey {
        color: #999;
    }

    .text-center {
        text-align: center;
    }
</style>