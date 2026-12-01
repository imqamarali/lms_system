<?php

use yii\helpers\Html;
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    .forecast-container {
        background: white;
        border-radius: 8px;
        padding: 20px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .filter-section {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .trigger-section {
        margin-bottom: 30px;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        overflow: hidden;
    }

    .trigger-header {
        padding: 15px 20px;
        font-weight: 600;
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .trigger-today {
        background: linear-gradient(135deg, #ff6b6b, #c92a2a);
    }

    .trigger-3day {
        background: linear-gradient(135deg, #ffa726, #fb8c00);
    }

    .trigger-5day {
        background: linear-gradient(135deg, #4dabf7, #339af0);
    }

    .trigger-10day {
        background: linear-gradient(135deg, #51cf66, #37b24d);
    }

    .stats-badge {
        background: rgba(255, 255, 255, 0.2);
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 12px;
    }

    .table-responsive {
        max-height: 400px;
        overflow-y: auto;
    }

    .summary-card {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 15px;
        margin-top: 15px;
    }

    .summary-item {
        text-align: center;
    }

    .summary-number {
        font-size: 32px;
        font-weight: bold;
        display: block;
    }

    .summary-label {
        font-size: 12px;
        opacity: 0.9;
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
                <li>
                    <a href="index.php?r=trigeers/memberships">Triggers</a>
                </li>
                <li class="active">Forecast Report</li>
            </ul>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-xs-12">
                    <div class="forecast-container">
                        <!-- Header -->
                        <h3 class="header blue lighter">
                            <i class="ace-icon fa fa-chart-line"></i>
                            Trigger Forecast Report
                        </h3>
                        <div class="hr hr-8 dotted"></div>

                        <!-- Filter Section -->
                        <div class="filter-section">
                            <div class="row">
                                <div class="col-sm-3">
                                    <label>Date Filter</label>
                                    <select id="filter_date" class="form-control">
                                        <option value="today">Today's Triggers</option>
                                        <option value="week">This Week</option>
                                        <option value="month">This Month</option>
                                        <option value="custom">Custom Range</option>
                                    </select>
                                </div>
                                <div class="col-sm-3" id="custom_date_from" style="display: none;">
                                    <label>From Date</label>
                                    <input type="date" id="date_from" class="form-control" value="<?= date('Y-m-d') ?>">
                                </div>
                                <div class="col-sm-3" id="custom_date_to" style="display: none;">
                                    <label>To Date</label>
                                    <input type="date" id="date_to" class="form-control" value="<?= date('Y-m-d') ?>">
                                </div>
                                <div class="col-sm-3">
                                    <label>&nbsp;</label>
                                    <button onclick="loadForecast()" class="btn btn-primary btn-block">
                                        <i class="fa fa-search"></i> Load Forecast
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Summary Section -->
                        <div id="summary_section" style="display: none;">
                            <div class="summary-card">
                                <h4 style="margin: 0 0 10px 0;">
                                    <i class="fa fa-chart-bar"></i> Forecast Summary
                                </h4>
                                <div class="summary-grid">
                                    <div class="summary-item">
                                        <span class="summary-number" id="total_memberships">0</span>
                                        <span class="summary-label">Total Memberships</span>
                                    </div>
                                    <div class="summary-item">
                                        <span class="summary-number" id="total_amount">0</span>
                                        <span class="summary-label">Total Amount (Rs.)</span>
                                    </div>
                                    <div class="summary-item">
                                        <span class="summary-number" id="today_count">0</span>
                                        <span class="summary-label">Due Today</span>
                                    </div>
                                    <div class="summary-item">
                                        <span class="summary-number" id="upcoming_count">0</span>
                                        <span class="summary-label">Upcoming</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Today Triggers (0 days) -->
                        <div class="trigger-section" id="trigger_today_section" style="display: none;">
                            <div class="trigger-header trigger-today">
                                <span><i class="fa fa-exclamation-circle"></i> Due Today (0 Days)</span>
                                <span class="stats-badge" id="today_badge">0 Memberships</span>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Sr#</th>
                                            <th>Plot No</th>
                                            <th>Member Name</th>
                                            <th>Account</th>
                                            <th>Phone</th>
                                            <th>Total Overdue</th>
                                            <th>Next Due</th>
                                            <th>Due Days</th>
                                            <th>Last Triggered</th>
                                        </tr>
                                    </thead>
                                    <tbody id="today_data"></tbody>
                                </table>
                            </div>
                        </div>

                        <!-- 3 Days Trigger -->
                        <div class="trigger-section" id="trigger_3day_section" style="display: none;">
                            <div class="trigger-header trigger-3day">
                                <span><i class="fa fa-clock"></i> Due in 3 Days</span>
                                <span class="stats-badge" id="day3_badge">0 Memberships</span>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Sr#</th>
                                            <th>Plot No</th>
                                            <th>Member Name</th>
                                            <th>Account</th>
                                            <th>Phone</th>
                                            <th>Total Overdue</th>
                                            <th>Next Due</th>
                                            <th>Due Days</th>
                                            <th>Last Triggered</th>
                                        </tr>
                                    </thead>
                                    <tbody id="day3_data"></tbody>
                                </table>
                            </div>
                        </div>

                        <!-- 5 Days Trigger -->
                        <div class="trigger-section" id="trigger_5day_section" style="display: none;">
                            <div class="trigger-header trigger-5day">
                                <span><i class="fa fa-calendar-alt"></i> Due in 5 Days</span>
                                <span class="stats-badge" id="day5_badge">0 Memberships</span>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Sr#</th>
                                            <th>Plot No</th>
                                            <th>Member Name</th>
                                            <th>Account</th>
                                            <th>Phone</th>
                                            <th>Total Overdue</th>
                                            <th>Next Due</th>
                                            <th>Due Days</th>
                                            <th>Last Triggered</th>
                                        </tr>
                                    </thead>
                                    <tbody id="day5_data"></tbody>
                                </table>
                            </div>
                        </div>

                        <!-- 10 Days Trigger -->
                        <div class="trigger-section" id="trigger_10day_section" style="display: none;">
                            <div class="trigger-header trigger-10day">
                                <span><i class="fa fa-calendar-check"></i> Due in 10 Days</span>
                                <span class="stats-badge" id="day10_badge">0 Memberships</span>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Sr#</th>
                                            <th>Plot No</th>
                                            <th>Member Name</th>
                                            <th>Account</th>
                                            <th>Phone</th>
                                            <th>Total Overdue</th>
                                            <th>Next Due</th>
                                            <th>Due Days</th>
                                            <th>Last Triggered</th>
                                        </tr>
                                    </thead>
                                    <tbody id="day10_data"></tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Empty State -->
                        <div id="empty_state" style="display: none; text-align: center; padding: 60px 20px;">
                            <i class="fa fa-inbox fa-4x" style="color: #ccc; margin-bottom: 20px;"></i>
                            <h4>No Data Found</h4>
                            <p>Select filters and click "Load Forecast" to view trigger forecast.</p>
                        </div>

                        <!-- Loading State -->
                        <div id="loading_state" style="display: none; text-align: center; padding: 60px 20px;">
                            <i class="fa fa-spinner fa-spin fa-3x" style="color: #667eea;"></i>
                            <h4 style="margin-top: 20px;">Loading Forecast Data...</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Initialize
    document.getElementById('filter_date').addEventListener('change', function() {
        if (this.value === 'custom') {
            document.getElementById('custom_date_from').style.display = 'block';
            document.getElementById('custom_date_to').style.display = 'block';
        } else {
            document.getElementById('custom_date_from').style.display = 'none';
            document.getElementById('custom_date_to').style.display = 'none';
        }
    });

    // Auto-load today's forecast on page load
    window.addEventListener('DOMContentLoaded', function() {
        loadForecast();
    });

    function loadForecast() {
        const filterDate = document.getElementById('filter_date').value;
        const dateFrom = document.getElementById('date_from').value;
        const dateTo = document.getElementById('date_to').value;

        // Show loading
        showLoading();

        // Fetch forecast data
        fetch('index.php?r=trigeers/forecast-data', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams({
                    filter_date: filterDate,
                    date_from: dateFrom,
                    date_to: dateTo,
                    _csrf: '<?= Yii::$app->request->getCsrfToken() ?>'
                })
            })
            .then(res => res.json())
            .then(data => {
                hideLoading();
                if (data.success) {
                    displayForecast(data);
                } else {
                    showEmpty();
                    Swal.fire('Error', data.message || 'Failed to load forecast', 'error');
                }
            })
            .catch(error => {
                hideLoading();
                showEmpty();
                Swal.fire('Error', 'Network error occurred', 'error');
                console.error('Error:', error);
            });
    }

    function displayForecast(data) {
        // Hide empty state
        document.getElementById('empty_state').style.display = 'none';

        // Show summary
        document.getElementById('summary_section').style.display = 'block';
        document.getElementById('total_memberships').textContent = data.summary.total_memberships;
        document.getElementById('total_amount').textContent = formatNumber(data.summary.total_amount);
        document.getElementById('today_count').textContent = data.triggers['0']?.length || 0;
        document.getElementById('upcoming_count').textContent =
            (data.triggers['3']?.length || 0) +
            (data.triggers['5']?.length || 0) +
            (data.triggers['10']?.length || 0);

        // Display each trigger section
        displayTriggerSection('today', '0', data.triggers['0'] || []);
        displayTriggerSection('3day', '3', data.triggers['3'] || []);
        displayTriggerSection('5day', '5', data.triggers['5'] || []);
        displayTriggerSection('10day', '10', data.triggers['10'] || []);

        // Check if all sections are empty
        const allEmpty = !data.triggers['0']?.length &&
            !data.triggers['3']?.length &&
            !data.triggers['5']?.length &&
            !data.triggers['10']?.length;

        if (allEmpty) {
            showEmpty();
        }
    }

    function displayTriggerSection(sectionId, dueDays, memberships) {
        const section = document.getElementById('trigger_' + sectionId + '_section');
        const badge = document.getElementById(sectionId + '_badge');
        const tbody = document.getElementById(sectionId + '_data');

        if (memberships.length === 0) {
            section.style.display = 'none';
            return;
        }

        section.style.display = 'block';
        badge.textContent = memberships.length + ' Memberships';

        let html = '';
        memberships.forEach((item, index) => {
            const href = `index.php?r=memberplot/payment_details&id=${item.membership_id}&mid=${item.member_id}`;
            html += `
                <tr>
                    <td>${index + 1}</td>
                    <td><a href="${href}" target="_blank"><strong>${escapeHtml(item.plotno)}</strong></a></td>
                    <td>${escapeHtml(item.member_name)}</td>
                    <td><small>${escapeHtml(item.account || 'N/A')}</small></td>
                    <td>${escapeHtml(item.phone)}</td>
                    <td><strong class="text-danger">Rs. ${formatNumber(item.total_overdue)}</strong></td>
                    <td>${item.next_due_date || 'N/A'}</td>
                    <td><span class="badge badge-${getDueDaysBadgeClass(item.due_days)}">${item.due_days} days</span></td>
                    <td><small>${item.last_triggered || 'Never'}</small></td>
                </tr>
            `;
        });

        tbody.innerHTML = html;
    }

    function getDueDaysBadgeClass(days) {
        if (days <= 0) return 'danger';
        if (days <= 3) return 'warning';
        if (days <= 5) return 'info';
        return 'success';
    }

    function formatNumber(num) {
        return new Intl.NumberFormat('en-PK').format(num || 0);
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text || '';
        return div.innerHTML;
    }

    function showLoading() {
        document.getElementById('loading_state').style.display = 'block';
        document.getElementById('empty_state').style.display = 'none';
        document.getElementById('summary_section').style.display = 'none';
        document.getElementById('trigger_today_section').style.display = 'none';
        document.getElementById('trigger_3day_section').style.display = 'none';
        document.getElementById('trigger_5day_section').style.display = 'none';
        document.getElementById('trigger_10day_section').style.display = 'none';
    }

    function hideLoading() {
        document.getElementById('loading_state').style.display = 'none';
    }

    function showEmpty() {
        document.getElementById('empty_state').style.display = 'block';
        document.getElementById('summary_section').style.display = 'none';
        document.getElementById('trigger_today_section').style.display = 'none';
        document.getElementById('trigger_3day_section').style.display = 'none';
        document.getElementById('trigger_5day_section').style.display = 'none';
        document.getElementById('trigger_10day_section').style.display = 'none';
    }
</script>