<?php

use yii\helpers\Html;

$this->title = 'Attendance Dashboard';

?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
/* Attendance Dashboard Styles - Matching Academic Dashboard */
.filter-panel {
    background: #fff;
    border: 1px solid #E3E9ED;
    border-radius: 4px;
    margin-bottom: 20px;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
}

.filter-panel .widget-header {
    background: #F9FAFB;
    padding: 8px 12px;
    border-bottom: 1px solid #E3E9ED;
}

.filter-panel .widget-title {
    color: #555;
    font-weight: 600;
    margin: 0;
    font-size: 12px;
}

.filter-panel .widget-title i {
    margin-right: 8px;
}

.filter-panel .widget-body {
    padding: 15px;
}

.filter-panel label {
    font-size: 11px;
    font-weight: 600;
    color: #555;
    margin-bottom: 5px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.class-stat-card {
    background: #fff;
    border: 1px solid #E3E9ED;
    border-radius: 4px;
    padding: 12px;
    margin-bottom: 10px;
    transition: all 0.2s;
}

.class-stat-card:hover {
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    border-color: #87B87F;
}

.class-stat-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 8px;
}

.class-stat-name {
    font-size: 14px;
    font-weight: 600;
    color: #87B87F;
}

.class-stat-percentage {
    font-size: 16px;
    font-weight: bold;
    color: #6FB3E0;
}

.class-stat-details {
    display: flex;
    gap: 15px;
    font-size: 11px;
    color: #666;
    margin-top: 8px;
}

.chart-container {
    background: #fff;
    border: 1px solid #E3E9ED;
    border-radius: 4px;
    padding: 15px;
    margin-bottom: 15px;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
}

.chart-container.compact {
    padding: 12px;
    height: 220px;
    position: relative;
}

.chart-container.compact canvas {
    max-height: 200px !important;
    max-width: 100%;
}

.chart-title {
    font-size: 13px;
    font-weight: 600;
    color: #333;
    margin-bottom: 12px;
    padding-bottom: 8px;
    border-bottom: 1px solid #E3E9ED;
    display: flex;
    align-items: center;
}

.chart-title i {
    margin-right: 8px;
    color: #87B87F;
}

.loading-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(255, 255, 255, 0.9);
    z-index: 9999;
    justify-content: center;
    align-items: center;
    flex-direction: column;
}

.loading-overlay.active {
    display: flex;
}

.loading-spinner {
    font-size: 48px;
    color: #87B87F;
    margin-bottom: 15px;
}

@media (max-width: 768px) {
    .widget-box {
        margin-bottom: 15px;
    }

    .infobox {
        padding: 8px;
    }

    .infobox-data-number {
        font-size: 24px !important;
    }

    .infobox-content {
        font-size: 10px;
    }

    .class-stat-card {
        padding: 10px;
    }

    .class-stat-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 5px;
    }

    .class-stat-name {
        font-size: 13px;
    }

    .class-stat-percentage {
        font-size: 14px;
    }

    .class-stat-details {
        flex-direction: column;
        gap: 5px;
        font-size: 10px;
    }

    .chart-container {
        padding: 10px;
        margin-bottom: 10px;
    }

    .chart-title {
        font-size: 12px;
        margin-bottom: 10px;
        padding-bottom: 8px;
    }

    .filter-panel {
        padding: 10px;
    }

    .filter-panel .row>div {
        margin-bottom: 10px;
    }

    #attendanceDistributionChart,
    #dailyTrendChart {
        max-height: 250px !important;
    }
}
</style>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li><i class="ace-icon fa fa-home home-icon"></i> <a href="index.php">Home</a></li>
                <li><a href="index.php?r=academic/dashboard">Academic</a></li>
                <li class="active">Attendance Dashboard</li>
            </ul>
        </div>

        <div class="page-content">
            <form id="filterForm">
                <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />
                <div class="row">
                    <div class="col-md-3 col-sm-6 col-xs-12">
                        <select class="chosen-select form-control" data-placeholder="All Classes" name="class"
                            id="class_select">
                            <option value="">All Classes</option>
                            <?php foreach ($classes as $classItem): ?>
                            <option value="<?= htmlspecialchars($classItem['id']) ?>"
                                <?= $selectedClass == $classItem['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($classItem['class_name']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3 col-sm-6 col-xs-12">
                        <input type="date" class="form-control" name="start_date" id="start_date_input"
                            value="<?= htmlspecialchars(is_string($startDate) ? $startDate : $startDate->format('Y-m-d')) ?>" />
                    </div>
                    <div class="col-md-3 col-sm-6 col-xs-12">
                        <input type="date" class="form-control" name="end_date" id="end_date_input"
                            value="<?= htmlspecialchars(is_string($endDate) ? $endDate : $endDate->format('Y-m-d')) ?>" />
                    </div>
                    <div class="col-md-3 col-sm-6 col-xs-12">
                        <button type="button" class="btn btn-purple btn-sm" onclick="loadDashboard();"
                            style="width: 100%; margin-top: 0;">
                            <i class="ace-icon fa fa-search"></i>
                            Apply Filters
                        </button>
                    </div>
                </div>
            </form>
            <br>
            <!-- Overall Statistics -->
            <div class="row" id="stats_container">
                <div class="col-sm-12 col-md-12">

                    <div class="widget-body" style="display:flex;justify-content: center;">

                        <div class="infobox infobox-blue">
                            <div class="infobox-icon">
                                <i class="ace-icon fa fa-percent"></i>
                            </div>
                            <div class="infobox-data">
                                <span class="infobox-data-number" id="overall_percentage">
                                    <?= $overallStats['overall_percentage'] ?>%
                                </span>
                                <div class="infobox-content">
                                    <?= $overallStats['total_present'] ?? '0' ?> /
                                    <?= ($overallStats['total_present'] + $overallStats['total_absent'] + $overallStats['total_late'] + $overallStats['total_half_day']) ?>
                                    records
                                </div>
                            </div>

                        </div>

                        <div class="infobox infobox-green">
                            <div class="infobox-icon">
                                <i class="ace-icon fa fa-check"></i>
                            </div>
                            <div class="infobox-data">
                                <span class="infobox-data-number" id="total_present">
                                    <?= $overallStats['total_present'] ?? '0' ?>
                                </span>
                                <div class="infobox-content">Marked present</div>
                            </div>
                        </div>

                        <div class="infobox infobox-red">
                            <div class="infobox-icon">
                                <i class="ace-icon fa fa-times"></i>
                            </div>
                            <div class="infobox-data">
                                <span class="infobox-data-number" id="total_absent">
                                    <?= $overallStats['total_absent'] ?? '0' ?>
                                </span>
                                <div class="infobox-content">Marked absent</div>
                            </div>
                        </div>

                        <div class="infobox infobox-orange">
                            <div class="infobox-icon">
                                <i class="ace-icon fa fa-users"></i>
                            </div>
                            <div class="infobox-data">
                                <span class="infobox-data-number" id="total_enrolled">
                                    <?= $overallStats['total_enrolled'] ?? '0' ?>
                                </span>
                                <div class="infobox-content">Students in session</div>
                            </div>
                        </div>


                    </div>

                </div>
            </div>

            <div class="row" style="margin-top: 15px;">
                <!-- Class-wise Statistics -->
                <div class="col-md-6 col-xs-12">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat">
                            <h4 class="widget-title">
                                <i class="ace-icon fa fa-bar-chart"></i>
                                Class-wise Attendance
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-12" id="class_stats_container">
                                <?php if (empty($classStats)): ?>
                                <div class="alert alert-info text-center">
                                    <i class="ace-icon fa fa-info-circle"></i>
                                    No attendance data found for the selected period.
                                </div>
                                <?php else: ?>
                                <?php foreach ($classStats as $stat): ?>
                                <div class="class-stat-card">
                                    <div class="class-stat-header">
                                        <span class="class-stat-name"><?= Html::encode($stat['class_name']) ?></span>
                                        <span
                                            class="class-stat-percentage"><?= $stat['attendance_percentage'] ?>%</span>
                                    </div>
                                    <div class="class-stat-details">
                                        <span><i class="ace-icon fa fa-users"></i> Students:
                                            <?= $stat['total_students'] ?></span>
                                        <span><i class="ace-icon fa fa-check" style="color: #87B87F;"></i> Present:
                                            <?= $stat['present_count'] ?></span>
                                        <span><i class="ace-icon fa fa-times" style="color: #d15b47;"></i> Absent:
                                            <?= $stat['absent_count'] ?></span>
                                        <?php if ($stat['late_count'] > 0): ?>
                                        <span><i class="ace-icon fa fa-clock-o" style="color: #f39c12;"></i> Late:
                                            <?= $stat['late_count'] ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts -->
                <div class="col-md-6 col-xs-12">
                    <div class="widget-box">
                        <div class="widget-header widget-header-small">
                            <h4 class="widget-title lighter smaller">
                                <i class="ace-icon fa fa-pie-chart blue"></i>
                                Attendance Distribution
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main">
                                <div class="chart-container compact">
                                    <canvas id="attendanceDistributionChart" height="180"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row" style="margin-top: 15px;">
                <div class="col-md-12 col-xs-12">
                    <div class="widget-box">
                        <div class="widget-header widget-header-small">
                            <h4 class="widget-title lighter smaller">
                                <i class="ace-icon fa fa-line-chart green"></i>
                                Daily Attendance Trend (Last 30 Days)
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main">
                                <div class="chart-container">
                                    <canvas id="dailyTrendChart" height="80"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Loading Overlay -->
<div class="loading-overlay" id="loadingOverlay">
    <i class="ace-icon fa fa-spinner fa-spin loading-spinner"></i>
    <div>Loading dashboard data...</div>
</div>

<script>
let distributionChart = null;
let trendChart = null;

$(document).ready(function() {
    // Initialize chosen selects
    if (typeof $('.chosen-select').chosen !== 'undefined') {
        $('.chosen-select').chosen({
            allow_single_deselect: true,
            width: '100%'
        });
    }

    // Initialize charts
    initializeCharts();

    // Event listeners
    $('#class_select, #start_date_input, #end_date_input').on('change', function() {
        loadDashboard();
    });
});

function initializeCharts() {
    // Attendance Distribution Chart (Doughnut)
    const distributionCtx = document.getElementById('attendanceDistributionChart').getContext('2d');
    distributionChart = new Chart(distributionCtx, {
        type: 'doughnut',
        data: {
            labels: ['Present', 'Absent', 'Late', 'Half Day'],
            datasets: [{
                data: [
                    <?= $overallStats['total_present'] ?>,
                    <?= $overallStats['total_absent'] ?>,
                    <?= $overallStats['total_late'] ?>,
                    <?= $overallStats['total_half_day'] ?>
                ],
                backgroundColor: [
                    '#87B87F',
                    '#d15b47',
                    '#f39c12',
                    '#6c757d'
                ],
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            aspectRatio: 1.2,
            cutout: '65%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 8,
                        font: {
                            size: 10
                        },
                        usePointStyle: true,
                        boxWidth: 8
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
                            const percentage = ((context.parsed / total) * 100).toFixed(1);
                            label += context.parsed + ' (' + percentage + '%)';
                            return label;
                        }
                    },
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 10,
                    cornerRadius: 4
                }
            },
            animation: {
                animateRotate: true,
                animateScale: true,
                duration: 1000
            }
        }
    });

    // Daily Trend Chart (Line)
    const trendCtx = document.getElementById('dailyTrendChart').getContext('2d');
    const dailyTrendData = <?= json_encode($dailyTrend) ?>;
    const trendLabels = dailyTrendData.map(item => {
        const date = new Date(item.date);
        return date.toLocaleDateString('en-US', {
            month: 'short',
            day: 'numeric'
        });
    });
    const trendPresent = dailyTrendData.map(item => item.present_count);
    const trendAbsent = dailyTrendData.map(item => item.absent_count);

    trendChart = new Chart(trendCtx, {
        type: 'line',
        data: {
            labels: trendLabels,
            datasets: [{
                label: 'Present',
                data: trendPresent,
                borderColor: '#87B87F',
                backgroundColor: 'rgba(135, 184, 127, 0.1)',
                tension: 0.4,
                fill: true
            }, {
                label: 'Absent',
                data: trendAbsent,
                borderColor: '#d15b47',
                backgroundColor: 'rgba(209, 91, 71, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        padding: 10,
                        font: {
                            size: 11
                        }
                    }
                },
                tooltip: {
                    mode: 'index',
                    intersect: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        font: {
                            size: 10
                        }
                    }
                },
                x: {
                    ticks: {
                        font: {
                            size: 10
                        },
                        maxRotation: 45,
                        minRotation: 45
                    }
                }
            }
        }
    });
}

function showLoading() {
    $('#loadingOverlay').addClass('active');
}

function hideLoading() {
    $('#loadingOverlay').removeClass('active');
}

function loadDashboard() {
    showLoading();

    const params = {
        class: $('#class_select').val(),
        start_date: $('#start_date_input').val(),
        end_date: $('#end_date_input').val(),
        ajax: '1'
    };

    $.ajax({
        url: 'index.php?r=academic/attendance-dashboard',
        type: 'GET',
        data: params,
        dataType: 'json',
        success: function(response) {
            if (response.success && response.data) {
                updateStats(response.data.overallStats);
                updateClassStats(response.data.classStats);
                updateCharts(response.data);
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to load dashboard data'
                });
            }
            hideLoading();
        },
        error: function(xhr, status, error) {
            hideLoading();
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Failed to load dashboard data: ' + error
            });
        }
    });
}

function updateStats(stats) {
    const total = stats.total_present + stats.total_absent + stats.total_late + stats.total_half_day;
    $('#overall_percentage').text(stats.overall_percentage + '%');
    $('#total_present').text(stats.total_present);
    $('#total_absent').text(stats.total_absent);
    $('#total_enrolled').text(stats.total_enrolled);

    // Update the records text in infobox-content
    $('#overall_percentage').closest('.infobox-data').find('.infobox-content').html(
        stats.total_present + ' / ' + total + ' records'
    );
}

function updateClassStats(classStats) {
    let html = '';
    if (classStats.length === 0) {
        html = '<div class="alert alert-info text-center">' +
            '<i class="ace-icon fa fa-info-circle"></i> ' +
            'No attendance data found for the selected period.' +
            '</div>';
    } else {
        classStats.forEach(function(stat) {
            html += '<div class="class-stat-card">' +
                '<div class="class-stat-header">' +
                '<span class="class-stat-name">' + stat.class_name + '</span>' +
                '<span class="class-stat-percentage">' + stat.attendance_percentage + '%</span>' +
                '</div>' +
                '<div class="class-stat-details">' +
                '<span><i class="ace-icon fa fa-users"></i> Students: ' + stat.total_students + '</span>' +
                '<span><i class="ace-icon fa fa-check" style="color: #87B87F;"></i> Present: ' + stat
                .present_count + '</span>' +
                '<span><i class="ace-icon fa fa-times" style="color: #d15b47;"></i> Absent: ' + stat
                .absent_count + '</span>';
            if (stat.late_count > 0) {
                html += '<span><i class="ace-icon fa fa-clock-o" style="color: #f39c12;"></i> Late: ' + stat
                    .late_count + '</span>';
            }
            html += '</div></div>';
        });
    }
    $('#class_stats_container').html(html);
}

function updateCharts(data) {
    // Update Distribution Chart
    if (distributionChart) {
        distributionChart.data.datasets[0].data = [
            data.overallStats.total_present,
            data.overallStats.total_absent,
            data.overallStats.total_late,
            data.overallStats.total_half_day
        ];
        distributionChart.update();
    }

    // Update Trend Chart
    if (trendChart && data.dailyTrend) {
        const trendLabels = data.dailyTrend.map(item => {
            const date = new Date(item.date);
            return date.toLocaleDateString('en-US', {
                month: 'short',
                day: 'numeric'
            });
        });
        const trendPresent = data.dailyTrend.map(item => item.present_count);
        const trendAbsent = data.dailyTrend.map(item => item.absent_count);

        trendChart.data.labels = trendLabels;
        trendChart.data.datasets[0].data = trendPresent;
        trendChart.data.datasets[1].data = trendAbsent;
        trendChart.update();
    }
}
</script>