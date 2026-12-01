<?php

use yii\helpers\Html;

$roles = Yii::$app->db->createCommand('SELECT * FROM `roles`')->queryAll();
?>

<style>
.activity-badge {
    display: inline-block;
    padding: 3px 8px;
    border-radius: 3px;
    font-size: 11px;
    font-weight: bold;
    text-transform: uppercase;
}

.activity-create {
    background: #5cb85c;
    color: white;
}

.activity-update {
    background: #5bc0de;
    color: white;
}

.activity-delete {
    background: #d9534f;
    color: white;
}

.activity-view {
    background: #f0ad4e;
    color: white;
}

.activity-login {
    background: #337ab7;
    color: white;
}

.activity-logout {
    background: #777;
    color: white;
}

.activity-export {
    background: #5cb85c;
    color: white;
}

.activity-import {
    background: #0275d8;
    color: white;
}
</style>

<div class="main-content">
    <div class="main-content-inner">
        <div class="page-content" style="margin: 6px;padding: 0px 10px;">

            <form id="searchform"
                style="display: flex;flex-direction: row-reverse;flex-wrap: nowrap;justify-content: flex-end;margin-top: -14px;"
                onsubmit="return getActivityReport();">

                <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />
                <input type="hidden" name="for" value="search" />

                <!-- Export Button (Excel Export) -->
                <div class="widget-toolbar" style="padding: 8px 10px" id="export">
                    <button type="button" id="export_to_excel" data-rel="tooltip" title="Export Excel"
                        onclick="exportit()" class="fa fa-file icon-on-right bigger-110"
                        style="cursor: pointer; background: transparent; border: none;">
                    </button>
                </div>

                <div class="widget-toolbar" style="padding: 8px 10px">
                    <button type="submit" class="ace-icon fa fa-search icon-on-right bigger-110"
                        style="cursor: pointer; background: transparent; border: none;"></button>
                </div>

                <div class="widget-toolbar" style="padding: 8px 10px;width: 10%;">
                    <select class="chosen-select" data-placeholder="Date Range" name="search_type" id="search_type"
                        style="width:100%;">
                        <option value="">All Time</option>
                        <option value="today">Today</option>
                        <option value="this_week">This Week</option>
                        <option value="last_week">Last Week</option>
                        <option value="this_month">This Month</option>
                        <option value="last_month">Last Month</option>
                        <option value="last_3_month">Last 3 Months</option>
                        <option value="last_6_month">Last 6 Months</option>
                        <option value="this_year">This Year</option>
                        <option value="last_year">Last Year</option>
                    </select>
                </div>

                <div class="widget-toolbar" style="padding: 8px 10px;width: 12%;">
                    <select class="chosen-select" data-placeholder="Module" name="module" style="width:100%;">
                        <option value="">All Modules</option>
                        <option value="students">Students</option>
                        <option value="staff">Staff</option>
                        <option value="attendance">Attendance</option>
                        <option value="examination">Examination</option>
                        <option value="fee">Fee</option>
                        <option value="library">Library</option>
                        <option value="humanresource">Human Resource</option>
                        <option value="academics">Academics</option>
                        <option value="onlineclass">Online Class</option>
                        <option value="reporting">Reporting</option>
                        <option value="settings">Settings</option>
                        <option value="system">System</option>
                    </select>
                </div>

                <div class="widget-toolbar" style="padding: 8px 10px;width: 12%;">
                    <select class="chosen-select" data-placeholder="Activity Type" name="activity_type"
                        style="width:100%;">
                        <option value="">All Types</option>
                        <option value="create">Create</option>
                        <option value="update">Update</option>
                        <option value="delete">Delete</option>
                        <option value="view">View</option>
                        <option value="login">Login</option>
                        <option value="logout">Logout</option>
                        <option value="export">Export</option>
                        <option value="import">Import</option>
                    </select>
                </div>

                <div class="widget-toolbar" style="padding: 8px 10px;width: 12%;">
                    <select class="chosen-select" data-placeholder="Role" name="user_role" style="width:100%;">
                        <option value="">All Roles</option>
                        <?php foreach ($roles as $role): ?>
                        <option value="<?= htmlspecialchars($role['id']) ?>">
                            <?= htmlspecialchars($role['name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="widget-toolbar" style="padding: 8px 10px">
                    <input type="number" min="20" class="form-control" name="display_pages" value="20"
                        placeholder="Pages to Show?" />
                </div>
                <div class="widget-toolbar" style="padding: 8px 10px">
                    <input type="text" class="form-control" name="ip_address" placeholder="Enter IP Address" />
                </div>
                <div class="widget-toolbar" style="padding: 8px 10px">
                    <input type="text" class="form-control" name="user_name" placeholder="Enter User Name" />
                </div>
            </form>

            <div class="row">
                <input type="hidden" id="current_page" name="page" value="1" />

                <div class="col-xs-12" id="table">
                    <table class="table table-striped table-bordered table-hover">
                        <thead>
                            <tr>
                                <th style="width: 5%;">ID</th>
                                <th style="width: 15%;">User</th>
                                <th style="width: 10%;">Activity</th>
                                <th style="width: 10%;">Module</th>
                                <th style="width: 35%;">Description</th>
                                <th style="width: 10%;">IP Address</th>
                                <th style="width: 15%;">Timestamp</th>
                            </tr>
                        </thead>
                        <tbody id="activity_table_body">

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
// Auto-load data when page loads
$(document).ready(function() {
    getActivityReport();
});

function getActivityReport() {
    if (event) event.preventDefault();
    var formData = $('#searchform').serialize();
    $('#activity_table_body').html(
        '<tr><td style="text-align:center;" colspan="7"><div id="loader" style="text-align: center;"> <i class="ace-icon fa fa-spinner fa-spin blue" style="font-size: 35px"></i> </div></td></tr>'
    );

    // Add the current page to formData
    var page = $('#current_page').val() || 1;
    formData += '&page=' + page;

    // AJAX request
    $.ajax({
        url: 'index.php?r=reporting/activities_data',
        type: 'POST',
        data: formData,
        success: function(response) {
            $('#activity_table_body').html(response);
        },
        error: function(xhr, status, error) {
            $('#activity_table_body').html(`
                <tr><td colspan="7" style="text-align:center;">
                    <div align="center">No data available in table <br> <br>
                        <img src="<?= Yii::$app->request->baseUrl . "/system_images/addnewitem.svg" ?>" width="150"><br><br> 
                        <span class="text-success bolds"><i class="fa fa-arrow-left"></i> Search with different criteria.</span>
                    </div>
                </td></tr>`);
        }
    });
}

function loadPage(page) {
    $('#current_page').val(page); // Set the current page
    getActivityReport(); // Reload data for the selected page
}

function exportit() {
    $('#export').html(
        '<div id="loader" style="text-align: center;"> <i class="ace-icon fa fa-spinner fa-spin blue" style="font-size: 20px"></i> </div>'
    );

    var data_type = 'data:application/vnd.ms-excel';
    var table_div = document.getElementById('table');
    var table_html = table_div.outerHTML.replace(/ /g, '%20');

    var a = document.createElement('a');
    a.href = data_type + ', ' + table_html;
    a.download = 'activity_logs_report_' + Math.floor((Math.random() * 9999999) + 1000000) + '.xls';
    a.click();

    var button = `<button type="button" id="export_to_excel" data-rel="tooltip" onclick="exportit()" title="Export Excel" class="fa fa-file icon-on-right bigger-110"
                        style="cursor: pointer; background: transparent; border: none;">
                    </button>`;
    $('#export').html(button);
}
</script>