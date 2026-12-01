<?php

use yii\widgets\LinkPager;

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

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Home</a>
                </li>
                <li class="active">HRM Dashboard</li>
            </ul>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-xs-12">
                    <!-- HRM Quick Actions -->
                    <div class="widget-box" style="margin-bottom: 20px;">
                        <div class="widget-header widget-header-small widget-header widget-header-small-flat">
                            <h4 class="widget-title">
                                <i class="ace-icon fa fa-bolt orange"></i>
                                HRM Quick Actions
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-8">
                                <div class="btn-group">
                                    <?php
                                    if (!empty($quick_action_permissions)) {
                                        foreach ($quick_action_permissions as $menu) {
                                            // Skip dashboard from quick actions
                                            if (stripos($menu['link'] ?? '', 'dashboard') !== false) continue;

                                            // Determine button color based on feature
                                            $btnClass = 'btn btn-sm btn-white btn-info';
                                            if (stripos($menu['link'] ?? '', 'staff') !== false && stripos($menu['link'] ?? '', 'profile') === false) {
                                                $btnClass = 'btn btn-sm btn-white btn-primary';
                                            } elseif (stripos($menu['link'] ?? '', 'attendance') !== false) {
                                                $btnClass = 'btn btn-sm btn-white btn-success';
                                            } elseif (stripos($menu['link'] ?? '', 'leave') !== false) {
                                                $btnClass = 'btn btn-sm btn-white btn-warning';
                                            } elseif (stripos($menu['link'] ?? '', 'payroll') !== false) {
                                                $btnClass = 'btn btn-sm btn-white btn-danger';
                                            }

                                            $href = 'index.php?r=' . ($menu['link'] ?? '#');
                                            $icon = $menu['icon'] ?? 'fa fa-circle';
                                            $name = $menu['name'] ?? 'Menu';

                                            echo '<a style="font-size:smaller" href="' . $href . '" class="' . $btnClass . '">';
                                            echo '<i class="ace-icon ' . $icon . '"></i> ';
                                            echo $name;
                                            echo '</a>';
                                        }
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Statistics Cards Row 1: Staff Overview -->
                    <div class="row">
                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header widget-header-small">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-users blue"></i>
                                        Total Staff
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-blue">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-users"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span
                                                    class="infobox-data-number"><?= $stats['total_staff'] ?? 0 ?></span>
                                                <div class="infobox-content">
                                                    <a href="index.php?r=humanresource/index">View All Staff</a>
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
                                        <i class="ace-icon fa fa-check-circle green"></i>
                                        Active Staff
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
                                                    class="infobox-data-number"><?= $stats['active_staff'] ?? 0 ?></span>
                                                <div class="infobox-content">
                                                    Currently active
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
                                        <i class="ace-icon fa fa-ban red"></i>
                                        Disabled Staff
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-red">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-ban"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span
                                                    class="infobox-data-number"><?= $stats['disabled_staff'] ?? 0 ?></span>
                                                <div class="infobox-content">
                                                    Inactive accounts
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
                                        <i class="ace-icon fa fa-calendar-check-o orange"></i>
                                        Today's Attendance
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-orange">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-calendar-check-o"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span
                                                    class="infobox-data-number"><?= $stats['attendance_today']['present'] ?? 0 ?></span>
                                                <div class="infobox-content">
                                                    <a href="index.php?r=humanresource/attendance">Mark Attendance</a>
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

            <!-- Statistics Cards Row 2: Leave & Payroll -->
            <div class="row">
                <div class="col-sm-6 col-md-3">
                    <div class="widget-box">
                        <div class="widget-header widget-header-small">
                            <h4 class="widget-title lighter smaller">
                                <i class="ace-icon fa fa-hourglass-half purple"></i>
                                Pending Leaves
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main">
                                <div class="infobox infobox-purple">
                                    <div class="infobox-icon">
                                        <i class="ace-icon fa fa-hourglass-half"></i>
                                    </div>
                                    <div class="infobox-data">
                                        <span class="infobox-data-number"><?= $stats['pending_leaves'] ?? 0 ?></span>
                                        <div class="infobox-content">
                                            <a href="index.php?r=humanresource/leaverequests">Review Requests</a>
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
                                <i class="ace-icon fa fa-calendar green"></i>
                                Leaves This Month
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main">
                                <div class="infobox infobox-green">
                                    <div class="infobox-icon">
                                        <i class="ace-icon fa fa-calendar"></i>
                                    </div>
                                    <div class="infobox-data">
                                        <span
                                            class="infobox-data-number"><?= $stats['total_leaves_this_month'] ?? 0 ?></span>
                                        <div class="infobox-content">
                                            Total applications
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
                                <i class="ace-icon fa fa-money red"></i>
                                Payroll Status
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main">
                                <div class="infobox infobox-red">
                                    <div class="infobox-icon">
                                        <i class="ace-icon fa fa-money"></i>
                                    </div>
                                    <div class="infobox-data">
                                        <span class="infobox-data-number">
                                            <?= $stats['payroll_stats']['pending'] ?? 0 ?>
                                        </span>
                                        <div class="infobox-content">
                                            <a href="index.php?r=humanresource/payroll">Pending Approval</a>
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
                                <i class="ace-icon fa fa-usd blue"></i>
                                Monthly Payroll
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main">
                                <div class="infobox infobox-blue">
                                    <div class="infobox-icon">
                                        <i class="ace-icon fa fa-usd"></i>
                                    </div>
                                    <div class="infobox-data">
                                        <span class="infobox-data-number">
                                            <?= number_format($stats['payroll_stats']['total_payroll_amount'] ?? 0, 0) ?>
                                        </span>
                                        <div class="infobox-content">
                                            Total amount
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts and Detailed Stats Row -->
            <div class="row">
                <!-- Staff by Role Chart -->
                <div class="col-sm-12 col-md-6">
                    <div class="widget-box">
                        <div class="widget-header widget-header-small">
                            <h4 class="widget-title lighter smaller">
                                <i class="ace-icon fa fa-pie-chart blue"></i>
                                Staff by Role
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main">
                                <canvas id="staffByRoleChart" height="250"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Attendance Overview Chart -->
                <div class="col-sm-12 col-md-6">
                    <div class="widget-box">
                        <div class="widget-header widget-header-small">
                            <h4 class="widget-title lighter smaller">
                                <i class="ace-icon fa fa-bar-chart green"></i>
                                Today's Attendance Overview
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main">
                                <canvas id="attendanceChart" height="250"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detailed Information Row -->
            <div class="row">
                <!-- Department Statistics -->
                <div class="col-sm-12 col-md-4">
                    <div class="widget-box">
                        <div class="widget-header widget-header-small">
                            <h4 class="widget-title lighter smaller">
                                <i class="ace-icon fa fa-building blue"></i>
                                Top Departments
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main" style="max-height: 300px; overflow-y: auto;">
                                <?php if (!empty($stats['department_stats'])): ?>
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Department</th>
                                                <th>Staff</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($stats['department_stats'] as $dept): ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($dept['department_name'] ?? 'N/A') ?></td>
                                                    <td><span class="badge badge-info"><?= $dept['staff_count'] ?? 0 ?></span>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                <?php else: ?>
                                    <p class="text-muted text-center">No department data available</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Hires -->
                <div class="col-sm-12 col-md-4">
                    <div class="widget-box">
                        <div class="widget-header widget-header-small">
                            <h4 class="widget-title lighter smaller">
                                <i class="ace-icon fa fa-user-plus green"></i>
                                Recent Hires (30 Days)
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main" style="max-height: 300px; overflow-y: auto;">
                                <?php if (!empty($stats['recent_hires'])): ?>
                                    <ul class="list-unstyled">
                                        <?php foreach ($stats['recent_hires'] as $hire): ?>
                                            <li style="padding: 8px; border-bottom: 1px solid #eee;">
                                                <strong><?= htmlspecialchars($hire['staff_name'] ?? 'N/A') ?></strong><br>
                                                <small class="text-muted">
                                                    <i class="ace-icon fa fa-briefcase"></i>
                                                    <?= htmlspecialchars($hire['role_name'] ?? 'N/A') ?>
                                                    <?php if (!empty($hire['department_name'])): ?>
                                                        - <?= htmlspecialchars($hire['department_name']) ?>
                                                    <?php endif; ?>
                                                </small><br>
                                                <small class="text-info">
                                                    <i class="ace-icon fa fa-calendar"></i>
                                                    DOJ: <?= date('d M Y', strtotime($hire['doj'] ?? 'now')) ?>
                                                </small>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php else: ?>
                                    <p class="text-muted text-center">No recent hires</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Upcoming Birthdays -->
                <div class="col-sm-12 col-md-4">
                    <div class="widget-box">
                        <div class="widget-header widget-header-small">
                            <h4 class="widget-title lighter smaller">
                                <i class="ace-icon fa fa-birthday-cake orange"></i>
                                Upcoming Birthdays (30 Days)
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main" style="max-height: 300px; overflow-y: auto;">
                                <?php if (!empty($stats['upcoming_birthdays'])): ?>
                                    <ul class="list-unstyled">
                                        <?php foreach ($stats['upcoming_birthdays'] as $birthday): ?>
                                            <li style="padding: 8px; border-bottom: 1px solid #eee;">
                                                <strong><?= htmlspecialchars($birthday['staff_name'] ?? 'N/A') ?></strong><br>
                                                <small class="text-muted">
                                                    <i class="ace-icon fa fa-briefcase"></i>
                                                    <?= htmlspecialchars($birthday['role_name'] ?? 'N/A') ?>
                                                </small><br>
                                                <small class="text-info">
                                                    <i class="ace-icon fa fa-calendar"></i>
                                                    <?php
                                                    $days = $birthday['days_until'] ?? 0;
                                                    if ($days == 0) {
                                                        echo 'Today!';
                                                    } elseif ($days == 1) {
                                                        echo 'Tomorrow';
                                                    } else {
                                                        echo $days . ' days';
                                                    }
                                                    ?>
                                                    - <?= date('d M', strtotime($birthday['dob'] ?? 'now')) ?>
                                                </small>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php else: ?>
                                    <p class="text-muted text-center">No upcoming birthdays</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Leave Requests -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="widget-box">
                        <div class="widget-header widget-header-small">
                            <h4 class="widget-title lighter smaller">
                                <i class="ace-icon fa fa-calendar-times-o purple"></i>
                                Recent Leave Requests
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main" style="max-height: 400px; overflow-y: auto;">
                                <?php if (!empty($stats['recent_leaves'])): ?>
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Staff Name</th>
                                                <th>Leave Type</th>
                                                <th>Start Date</th>
                                                <th>End Date</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($stats['recent_leaves'] as $leave): ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($leave['staff_name'] ?? 'N/A') ?></td>
                                                    <td><?= htmlspecialchars($leave['leave_type'] ?? 'N/A') ?></td>
                                                    <td><?= date('d M Y', strtotime($leave['start_date'] ?? 'now')) ?></td>
                                                    <td><?= date('d M Y', strtotime($leave['end_date'] ?? 'now')) ?></td>
                                                    <td>
                                                        <?php
                                                        $status = $leave['status'] ?? 'pending';
                                                        $badgeClass = 'badge-warning';
                                                        if ($status == 'approved') {
                                                            $badgeClass = 'badge-success';
                                                        } elseif ($status == 'rejected') {
                                                            $badgeClass = 'badge-danger';
                                                        } elseif ($status == 'on hold') {
                                                            $badgeClass = 'badge-info';
                                                        }
                                                        ?>
                                                        <span class="badge <?= $badgeClass ?>">
                                                            <?= ucfirst($status) ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <a href="index.php?r=humanresource/leaverequests"
                                                            class="btn btn-xs btn-info">
                                                            <i class="ace-icon fa fa-eye"></i> View
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                <?php else: ?>
                                    <p class="text-muted text-center">No recent leave requests</p>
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
    // Staff by Role Chart
    document.addEventListener('DOMContentLoaded', function() {
        // Prepare data for Staff by Role Chart
        var staffByRoleData = {
            labels: [],
            data: [],
            backgroundColor: ['#3498db', '#2ecc71', '#e74c3c', '#f39c12', '#9b59b6', '#1abc9c', '#34495e']
        };

        <?php if (!empty($stats['staff_by_role'])): ?>
            <?php foreach ($stats['staff_by_role'] as $role): ?>
                staffByRoleData.labels.push('<?= addslashes($role['name'] ?? 'N/A') ?>');
                staffByRoleData.data.push(<?= $role['count'] ?? 0 ?>);
            <?php endforeach; ?>
        <?php endif; ?>

        var staffByRoleCtx = document.getElementById('staffByRoleChart');
        if (staffByRoleCtx) {
            new Chart(staffByRoleCtx, {
                type: 'pie',
                data: {
                    labels: staffByRoleData.labels,
                    datasets: [{
                        data: staffByRoleData.data,
                        backgroundColor: staffByRoleData.backgroundColor.slice(0, staffByRoleData
                            .data.length)
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    legend: {
                        position: 'bottom'
                    }
                }
            });
        }

        // Attendance Chart
        var attendanceCtx = document.getElementById('attendanceChart');
        if (attendanceCtx) {
            var attendanceData = {
                labels: ['Present', 'Absent', 'Late', 'Half Day'],
                datasets: [{
                    label: "Today's Attendance",
                    data: [
                        <?= $stats['attendance_today']['present'] ?? 0 ?>,
                        <?= $stats['attendance_today']['absent'] ?? 0 ?>,
                        <?= $stats['attendance_today']['late'] ?? 0 ?>,
                        <?= $stats['attendance_today']['half_day'] ?? 0 ?>
                    ],
                    backgroundColor: ['#2ecc71', '#e74c3c', '#f39c12', '#3498db']
                }]
            };

            new Chart(attendanceCtx, {
                type: 'bar',
                data: attendanceData,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        yAxes: [{
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        }]
                    },
                    legend: {
                        display: false
                    }
                }
            });
        }
    });
</script>