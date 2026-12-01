<?php

use yii\helpers\Html;

$this->title = 'My Attendance';

// echo $this->render('_coming_soon', [
//     'title' => 'My Attendance',
//     'icon' => 'fa fa-calendar-check-o',
//     'description' => 'View your attendance records, check attendance percentage, view monthly reports, and track attendance history.'
// ]);

?>

<style>
/* Attendance Styles - Matching Profile/Syllabus UI */
.filter-panel {
    background: #F9FAFB;
    padding: 12px 15px;
    border-radius: 4px;
    margin-bottom: 15px;
    border: 1px solid #E3E9ED;
}

.filter-panel label {
    font-size: 12px;
    font-weight: 600;
    color: #555;
    margin-bottom: 5px;
}

.stat-card {
    background: #fff;
    border: 1px solid #E3E9ED;
    border-radius: 4px;
    padding: 12px;
    text-align: center;
    transition: all 0.2s;
}

.stat-card:hover {
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    border-color: #87B87F;
}

.stat-value {
    font-size: 24px;
    font-weight: bold;
    color: #87B87F;
    margin: 8px 0;
}

.stat-label {
    font-size: 11px;
    color: #666;
    font-weight: 600;
}

.attendance-calendar {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 5px;
    margin-top: 15px;
}

.calendar-day {
    background: #fff;
    border: 1px solid #E3E9ED;
    border-radius: 3px;
    padding: 6px 3px;
    text-align: center;
    font-size: 10px;
    min-height: 45px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.calendar-day-header {
    font-weight: 600;
    color: #87B87F;
    font-size: 10px;
    padding: 5px;
    text-align: center;
}

.calendar-day-number {
    font-size: 11px;
    font-weight: 600;
    color: #333;
}

.calendar-day-status {
    font-size: 8px;
    padding: 2px 3px;
    border-radius: 2px;
    margin-top: 3px;
}

.status-present {
    background: #E8F5E9;
    color: #2e7d32;
}

.status-absent {
    background: #FFEBEE;
    color: #c62828;
}

.status-late {
    background: #FFF3E0;
    color: #ef6c00;
}

.status-half_day {
    background: #E3F2FD;
    color: #1976d2;
}

.status-holiday {
    background: #F3E5F5;
    color: #7b1fa2;
}

.chart-container {
    background: #fff;
    border: 1px solid #E3E9ED;
    border-radius: 4px;
    padding: 15px;
    margin-bottom: 15px;
}

/* Loading Overlay */
.loading-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(255, 255, 255, 0.9);
    z-index: 9999;
    display: none;
    justify-content: center;
    align-items: center;
    flex-direction: column;
}

.loading-overlay.active {
    display: flex;
}

.loading-spinner {
    width: 50px;
    height: 50px;
    border: 4px solid #f3f3f3;
    border-top: 4px solid #87B87F;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% {
        transform: rotate(0deg);
    }

    100% {
        transform: rotate(360deg);
    }
}

.loading-text {
    margin-top: 15px;
    color: #87B87F;
    font-size: 14px;
    font-weight: 600;
}

.content-wrapper {
    position: relative;
}

/* Mobile Stat Chips */
.stat-chip {
    display: none;
}

@media (max-width: 768px) {

    /* Hide desktop stats containers on mobile */
    #stats_container,
    #stats_container_2 {
        display: none !important;
    }

    /* Hide regular stat cards on mobile */
    .stat-card {
        display: none !important;
    }

    /* Show stat chips container */
    #stats_chips_mobile {
        display: grid !important;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-top: 0 !important;
        margin-bottom: 15px;
        padding: 0;
    }

    /* Show stat chips */
    .stat-chip {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        justify-content: center;
        background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        border: 1px solid #E3E9ED;
        border-radius: 8px;
        padding: 12px 14px;
        transition: all 0.3s ease;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        min-height: 60px;
    }

    .stat-chip:hover {
        box-shadow: 0 3px 8px rgba(135, 184, 127, 0.15);
        border-color: #87B87F;
        transform: translateY(-2px);
    }

    .stat-chip-label {
        font-size: 10px;
        color: #888;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 6px;
    }

    .stat-chip-value {
        font-size: 20px;
        font-weight: 700;
        line-height: 1.2;
        color: #87B87F;
    }

    .stat-chip-value.present {
        color: #87B87F;
    }

    .stat-chip-value.absent {
        color: #d15b47;
    }

    .stat-chip-value.late {
        color: #f39c12;
    }

    .stat-chip-value.overall {
        color: #87B87F;
    }

    .stat-chip-value.monthly {
        color: #87B87F;
    }


    .filter-panel .row>div {
        margin-bottom: 10px;
    }

    .attendance-calendar {
        gap: 2px;
    }

    .calendar-day {
        padding: 5px 2px;
        min-height: 40px;
        font-size: 9px;
    }

    .calendar-day-number {
        font-size: 10px;
    }

    .calendar-day-status {
        font-size: 7px;
        padding: 1px 2px;
    }

    .stat-value {
        font-size: 20px;
    }

    .chart-container {
        padding: 10px;
        margin-bottom: 15px;
    }

    .col-md-8,
    .col-md-4 {
        margin-bottom: 15px;
    }
}

@media (max-width: 480px) {
    .attendance-calendar {
        gap: 1px;
    }

    .calendar-day {
        padding: 4px 1px;
        min-height: 35px;
        font-size: 8px;
    }

    .calendar-day-number {
        font-size: 9px;
    }

    .calendar-day-header {
        font-size: 9px;
        padding: 3px;
    }

    .stat-value {
        font-size: 18px;
    }

    .chart-container {
        padding: 8px;
    }

    .chart-container h5 {
        font-size: 12px;
    }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>

<!-- Loading Overlay -->
<div class="loading-overlay" id="loadingOverlay">
    <div class="loading-spinner"></div>
    <div class="loading-text">Loading Attendance Data...</div>
</div>

<div class="main-content">
    <div class="main-content-inner">
        <div class="row">
            <div class="col-xs-12">
                <div class="widget-main padding-12">
                    <!-- Filter Panel -->
                    <div class="filter-panel">
                        <div class="row">
                            <div class="col-md-3 col-sm-6 col-xs-12">
                                <label><i class="ace-icon fa fa-calendar"></i> Select Year</label>
                                <select id="year_select" class="form-control input-sm">
                                    <?php for ($y = date('Y'); $y >= date('Y') - 2; $y--): ?>
                                    <option value="<?= $y ?>" <?= $selectedYear == $y ? 'selected' : '' ?>><?= $y ?>
                                    </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="col-md-3 col-sm-6 col-xs-12">
                                <label><i class="ace-icon fa fa-calendar-o"></i> Select Month</label>
                                <select id="month_select" class="form-control input-sm">
                                    <?php
                                    $months = [
                                        1 => 'January',
                                        2 => 'February',
                                        3 => 'March',
                                        4 => 'April',
                                        5 => 'May',
                                        6 => 'June',
                                        7 => 'July',
                                        8 => 'August',
                                        9 => 'September',
                                        10 => 'October',
                                        11 => 'November',
                                        12 => 'December'
                                    ];
                                    foreach ($months as $num => $name):
                                    ?>
                                    <option value="<?= sprintf('%02d', $num) ?>"
                                        <?= $selectedMonth == sprintf('%02d', $num) ? 'selected' : '' ?>><?= $name ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Main Content Row: Left (Stats & Charts) | Right (Calendar) -->
                    <div class="row">
                        <!-- Left Column: Stats and Charts -->
                        <div class="col-md-8 col-xs-12">

                            <!-- Statistics Cards (Desktop) -->
                            <div id="stats_container" class="row" style="margin-bottom: 15px;">
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <div class="stat-card">
                                        <div class="stat-label">Overall Attendance</div>
                                        <div class="stat-value" id="overall_percentage">
                                            <?= $overallStats['percentage'] ?>%</div>
                                        <div style="font-size: 10px; color: #999;" id="overall_days">
                                            <?= $overallStats['present'] ?> /
                                            <?= ($overallStats['present'] + $overallStats['absent'] + $overallStats['late'] + $overallStats['half_day']) ?>
                                            days
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <div class="stat-card">
                                        <div class="stat-label">This Month</div>
                                        <div class="stat-value" style="color: #87B87F;" id="monthly_percentage">
                                            <?= $monthlyStats['percentage'] ?>%</div>
                                        <div style="font-size: 10px; color: #999;" id="monthly_days">
                                            <?= $monthlyStats['present'] ?> /
                                            <?= ($monthlyStats['present'] + $monthlyStats['absent'] + $monthlyStats['late'] + $monthlyStats['half_day']) ?>
                                            days
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row" id="stats_container_2" style="margin-bottom: 15px;">
                                <div class="col-md-4 col-sm-4 col-xs-12">
                                    <div class="stat-card">
                                        <div class="stat-label">Present</div>
                                        <div class="stat-value" style="color: #87B87F; font-size: 20px;"
                                            id="present_count"><?= $monthlyStats['present'] ?></div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-4 col-xs-12">
                                    <div class="stat-card">
                                        <div class="stat-label">Absent</div>
                                        <div class="stat-value" style="color: #d15b47; font-size: 20px;"
                                            id="absent_count"><?= $monthlyStats['absent'] ?></div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-4 col-xs-12">
                                    <div class="stat-card">
                                        <div class="stat-label">Late</div>
                                        <div class="stat-value" style="color: #f39c12; font-size: 20px;"
                                            id="late_count"><?= $monthlyStats['late'] ?></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Statistics Chips (Mobile - 2 rows) -->
                            <div id="stats_chips_mobile" style="display: none;">
                                <!-- Row 1 -->
                                <div class="stat-chip">
                                    <span class="stat-chip-label">Overall</span>
                                    <span class="stat-chip-value overall"
                                        id="overall_percentage_chip"><?= $overallStats['percentage'] ?>%</span>
                                </div>
                                <div class="stat-chip">
                                    <span class="stat-chip-label">This Month</span>
                                    <span class="stat-chip-value monthly"
                                        id="monthly_percentage_chip"><?= $monthlyStats['percentage'] ?>%</span>
                                </div>
                                <!-- Row 2 -->
                                <div class="stat-chip">
                                    <span class="stat-chip-label">Present</span>
                                    <span class="stat-chip-value present"
                                        id="present_count_chip"><?= $monthlyStats['present'] ?></span>
                                </div>
                                <div class="stat-chip">
                                    <span class="stat-chip-label">Absent</span>
                                    <span class="stat-chip-value absent"
                                        id="absent_count_chip"><?= $monthlyStats['absent'] ?></span>
                                </div>
                            </div>

                            <!-- Charts Row -->
                            <div class="row">
                                <div class="col-md-6 col-xs-12">
                                    <div class="chart-container">
                                        <h5
                                            style="margin-top: 0; color: #87B87F; font-size: 13px; margin-bottom: 10px;">
                                            <i class="ace-icon fa fa-pie-chart"></i> Monthly Distribution
                                        </h5>
                                        <canvas id="monthlyPieChart" height="180"></canvas>
                                    </div>
                                </div>
                                <div class="col-md-6 col-xs-12">
                                    <div class="chart-container">
                                        <h5
                                            style="margin-top: 0; color: #87B87F; font-size: 13px; margin-bottom: 10px;">
                                            <i class="ace-icon fa fa-line-chart"></i> 6 Months Trend
                                        </h5>
                                        <canvas id="monthlyTrendChart" height="180"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <!-- Right Column: Calendar -->
                        <div class="col-md-4 col-xs-12">
                            <div class="widget-box">
                                <div class="widget-header widget-header-flat">
                                    <h4 class="widget-title" style="font-size: 13px;">
                                        <i class="ace-icon fa fa-calendar"></i>
                                        <span
                                            id="calendar_title"><?= date('F Y', strtotime("$selectedYear-$selectedMonth-01")) ?></span>
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main padding-12">
                                        <div id="calendar_container" class="attendance-calendar">
                                            <!-- Day Headers -->
                                            <div class="calendar-day-header">Sun</div>
                                            <div class="calendar-day-header">Mon</div>
                                            <div class="calendar-day-header">Tue</div>
                                            <div class="calendar-day-header">Wed</div>
                                            <div class="calendar-day-header">Thu</div>
                                            <div class="calendar-day-header">Fri</div>
                                            <div class="calendar-day-header">Sat</div>

                                            <!-- Calendar Days -->
                                            <?php
                                            $firstDay = date('w', strtotime("$selectedYear-$selectedMonth-01"));
                                            $daysInMonth = (int)date('t', strtotime("$selectedYear-$selectedMonth-01"));

                                            // Empty cells for days before month starts
                                            for ($i = 0; $i < $firstDay; $i++):
                                            ?>
                                            <div class="calendar-day" style="background: #f5f5f5; border: none;">
                                            </div>
                                            <?php endfor; ?>

                                            <!-- Days of the month -->
                                            <?php for ($day = 1; $day <= $daysInMonth; $day++):
                                                $date = sprintf('%04d-%02d-%02d', $selectedYear, $selectedMonth, $day);
                                                $attendance = $monthlyAttendance[$date] ?? null;
                                                $status = $attendance['status'] ?? null;
                                                $dayOfWeek = date('w', strtotime($date));
                                                $isWeekend = ($dayOfWeek == 0 || $dayOfWeek == 6);

                                                $statusClass = '';
                                                $statusText = '';
                                                if ($isWeekend) {
                                                    $statusClass = 'status-holiday';
                                                    $statusText = 'Weekend';
                                                } elseif ($status) {
                                                    $statusClass = 'status-' . $status;
                                                    $statusText = ucfirst($status);
                                                } else {
                                                    $statusText = 'Not Marked';
                                                }
                                            ?>
                                            <div class="calendar-day <?= $isWeekend ? 'status-holiday' : '' ?>">
                                                <div class="calendar-day-number"><?= $day ?></div>
                                                <?php if ($status || $isWeekend): ?>
                                                <div class="calendar-day-status <?= $statusClass ?>">
                                                    <?= $statusText ?>
                                                </div>
                                                <?php endif; ?>
                                            </div>
                                            <?php endfor; ?>
                                        </div>

                                        <!-- Legend -->
                                        <div
                                            style="margin-top: 15px; display: flex; flex-wrap: wrap; gap: 10px; justify-content: center; font-size: 10px;">
                                            <div style="display: flex; align-items: center; gap: 4px;">
                                                <span class="calendar-day-status status-present"
                                                    style="padding: 2px 4px;">P</span>
                                                <span>Present</span>
                                            </div>
                                            <div style="display: flex; align-items: center; gap: 4px;">
                                                <span class="calendar-day-status status-absent"
                                                    style="padding: 2px 4px;">A</span>
                                                <span>Absent</span>
                                            </div>
                                            <div style="display: flex; align-items: center; gap: 4px;">
                                                <span class="calendar-day-status status-late"
                                                    style="padding: 2px 4px;">L</span>
                                                <span>Late</span>
                                            </div>
                                            <div style="display: flex; align-items: center; gap: 4px;">
                                                <span class="calendar-day-status status-half_day"
                                                    style="padding: 2px 4px;">HD</span>
                                                <span>Half Day</span>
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
    </div>
</div>
</div>

<script>
// Global chart instances
let monthlyPieChart = null;
let monthlyTrendChart = null;

// Initialize charts on page load
$(document).ready(function() {
    initializeCharts();

    // Filter change handlers
    $('#year_select, #month_select').on('change', function() {
        loadAttendanceData();
    });
});

// Show loading overlay
function showLoading() {
    $('#loadingOverlay').addClass('active');
}

// Hide loading overlay
function hideLoading() {
    $('#loadingOverlay').removeClass('active');
}

// Load attendance data via AJAX
function loadAttendanceData() {
    const year = $('#year_select').val();
    const month = $('#month_select').val();

    showLoading();

    $.ajax({
        url: 'index.php?r=student/attendance',
        type: 'GET',
        data: {
            year: year,
            month: month,
            ajax: '1'
        },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                updateStats(response.data);
                updateCalendar(response.data);
                updateCharts(response.data);
                $('#calendar_title').text(response.data.monthName);
            } else {
                alert('Error loading attendance data');
            }
            hideLoading();
        },
        error: function(xhr, status, error) {
            console.error('Error:', error);
            alert('Failed to load attendance data. Please try again.');
            hideLoading();
        }
    });
}

// Update statistics
function updateStats(data) {
    // Update desktop cards
    $('#overall_percentage').text(data.overallStats.percentage + '%');
    $('#overall_days').text(data.overallStats.present + ' / ' +
        (data.overallStats.present + data.overallStats.absent + data.overallStats.late + data.overallStats
            .half_day) + ' days');

    $('#monthly_percentage').text(data.monthlyStats.percentage + '%');
    $('#monthly_days').text(data.monthlyStats.present + ' / ' +
        (data.monthlyStats.present + data.monthlyStats.absent + data.monthlyStats.late + data.monthlyStats
            .half_day) + ' days');

    $('#present_count').text(data.monthlyStats.present);
    $('#absent_count').text(data.monthlyStats.absent);
    $('#late_count').text(data.monthlyStats.late);

    // Update mobile chips
    $('#overall_percentage_chip').text(data.overallStats.percentage + '%');
    $('#monthly_percentage_chip').text(data.monthlyStats.percentage + '%');
    $('#present_count_chip').text(data.monthlyStats.present);
    $('#absent_count_chip').text(data.monthlyStats.absent);
}

// Update calendar
function updateCalendar(data) {
    const calendar = $('#calendar_container');
    let html = '';

    // Day headers
    const dayHeaders = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
    dayHeaders.forEach(day => {
        html += '<div class="calendar-day-header">' + day + '</div>';
    });

    // Empty cells for days before month starts
    for (let i = 0; i < data.firstDay; i++) {
        html += '<div class="calendar-day" style="background: #f5f5f5; border: none;"></div>';
    }

    // Days of the month
    for (let day = 1; day <= data.daysInMonth; day++) {
        const date = data.year + '-' + data.month + '-' + (day < 10 ? '0' + day : day);
        const attendance = data.monthlyAttendance[date] || null;
        const status = attendance ? attendance.status : null;
        const dayOfWeek = new Date(data.year, parseInt(data.month) - 1, day).getDay();
        const isWeekend = (dayOfWeek === 0 || dayOfWeek === 6);

        let statusClass = '';
        let statusText = '';
        if (isWeekend) {
            statusClass = 'status-holiday';
            statusText = 'Weekend';
        } else if (status) {
            statusClass = 'status-' + status;
            statusText = status.charAt(0).toUpperCase() + status.slice(1);
        } else {
            statusText = 'Not Marked';
        }

        html += '<div class="calendar-day' + (isWeekend ? ' status-holiday' : '') + '">';
        html += '<div class="calendar-day-number">' + day + '</div>';
        if (status || isWeekend) {
            html += '<div class="calendar-day-status ' + statusClass + '">' + statusText + '</div>';
        }
        html += '</div>';
    }

    calendar.html(html);
}

// Update charts
function updateCharts(data) {
    // Update pie chart
    if (monthlyPieChart) {
        monthlyPieChart.data.datasets[0].data = [
            data.monthlyStats.present,
            data.monthlyStats.absent,
            data.monthlyStats.late,
            data.monthlyStats.half_day
        ];
        monthlyPieChart.update();
    }

    // Update trend chart
    if (monthlyTrendChart) {
        monthlyTrendChart.data.labels = data.monthlySummary.map(m => m.month);
        monthlyTrendChart.data.datasets[0].data = data.monthlySummary.map(m => m.present);
        monthlyTrendChart.data.datasets[1].data = data.monthlySummary.map(m => m.absent);
        monthlyTrendChart.data.datasets[2].data = data.monthlySummary.map(m => m.percentage);
        monthlyTrendChart.update();
    }
}

// Initialize charts
function initializeCharts() {
    const monthlyPieCtx = document.getElementById('monthlyPieChart');
    if (monthlyPieCtx) {
        monthlyPieChart = new Chart(monthlyPieCtx, {
            type: 'doughnut',
            data: {
                labels: ['Present', 'Absent', 'Late', 'Half Day'],
                datasets: [{
                    data: [
                        <?= $monthlyStats['present'] ?>,
                        <?= $monthlyStats['absent'] ?>,
                        <?= $monthlyStats['late'] ?>,
                        <?= $monthlyStats['half_day'] ?>
                    ],
                    backgroundColor: ['#2ecc71', '#e74c3c', '#f39c12', '#3498db'],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 10,
                            font: {
                                size: 11
                            }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.label + ': ' + context.parsed + ' days';
                            }
                        }
                    }
                }
            }
        });
    }

    const monthlyTrendCtx = document.getElementById('monthlyTrendChart');
    if (monthlyTrendCtx) {
        const monthlyData = <?= json_encode($monthlySummary) ?>;
        monthlyTrendChart = new Chart(monthlyTrendCtx, {
            type: 'line',
            data: {
                labels: monthlyData.map(m => m.month),
                datasets: [{
                        label: 'Present',
                        data: monthlyData.map(m => m.present),
                        borderColor: '#2ecc71',
                        backgroundColor: 'rgba(46, 204, 113, 0.1)',
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'Absent',
                        data: monthlyData.map(m => m.absent),
                        borderColor: '#e74c3c',
                        backgroundColor: 'rgba(231, 76, 60, 0.1)',
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'Attendance %',
                        data: monthlyData.map(m => m.percentage),
                        borderColor: '#3498db',
                        backgroundColor: 'rgba(52, 152, 219, 0.1)',
                        tension: 0.4,
                        fill: false,
                        yAxisID: 'y1'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 10,
                            font: {
                                size: 11
                            }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label + ': ';
                                if (context.dataset.label === 'Attendance %') {
                                    label += context.parsed.y + '%';
                                } else {
                                    label += context.parsed.y + ' days';
                                }
                                return label;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        title: {
                            display: true,
                            text: 'Days',
                            font: {
                                size: 11
                            }
                        },
                        ticks: {
                            font: {
                                size: 10
                            }
                        }
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        title: {
                            display: true,
                            text: 'Percentage (%)',
                            font: {
                                size: 11
                            }
                        },
                        ticks: {
                            font: {
                                size: 10
                            }
                        },
                        grid: {
                            drawOnChartArea: false,
                        },
                    },
                    x: {
                        ticks: {
                            font: {
                                size: 10
                            }
                        }
                    }
                }
            }
        });
    }
}
</script>