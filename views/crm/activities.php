<?php

use yii\widgets\LinkPager;

// Calculate statistics
$totalActivities = count($activities);
$typeStats = [];
$statusStats = [];
$overdue = 0;
$today = date('Y-m-d');

foreach ($activities as $activity) {
    // Type count
    $typeStats[$activity['activity_type']] = ($typeStats[$activity['activity_type']] ?? 0) + 1;
    // Status count
    $statusStats[$activity['status']] = ($statusStats[$activity['status']] ?? 0) + 1;
    // Overdue count
    if ($activity['due_date'] && $activity['due_date'] < $today && $activity['status'] != 'completed') {
        $overdue++;
    }
}

?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
.swal2-html-container {
    overflow: visible !important;
    max-height: none !important;
}

.swal2-popup {
    overflow: visible !important;
}

.pagination-container {
    margin-top: 20px;
    margin-bottom: 20px;
}

.pagination {
    display: inline-block;
    padding-left: 0;
    margin: 0;
    border-radius: 4px;
}

.pagination>li {
    display: inline;
}

.pagination>li>a,
.pagination>li>span {
    position: relative;
    float: left;
    padding: 6px 12px;
    line-height: 1.42857143;
    text-decoration: none;
    color: #337ab7;
    background-color: #fff;
    border: 1px solid #ddd;
    margin-left: -1px;
}

.pagination>li:first-child>a,
.pagination>li:first-child>span {
    margin-left: 0;
    border-bottom-left-radius: 4px;
    border-top-left-radius: 4px;
}

.pagination>li:last-child>a,
.pagination>li:last-child>span {
    border-bottom-right-radius: 4px;
    border-top-right-radius: 4px;
}

.pagination>li>a:hover,
.pagination>li>span:hover,
.pagination>li>a:focus,
.pagination>li>span:focus {
    z-index: 2;
    color: #23527c;
    background-color: #eeeeee;
    border-color: #ddd;
}

.pagination>.active>a,
.pagination>.active>span,
.pagination>.active>a:hover,
.pagination>.active>span:hover,
.pagination>.active>a:focus,
.pagination>.active>span:focus {
    z-index: 3;
    color: #fff;
    background-color: #337ab7;
    border-color: #337ab7;
    cursor: default;
}

.pagination>.disabled>span,
.pagination>.disabled>span:hover,
.pagination>.disabled>span:focus,
.pagination>.disabled>a,
.pagination>.disabled>a:hover,
.pagination>.disabled>a:focus {
    color: #777777;
    background-color: #fff;
    border-color: #ddd;
    cursor: not-allowed;
}

.text-center {
    text-align: center;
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
                    <a href="index.php?r=crm/dashboard">CRM</a>
                </li>
                <li class="active">Activities</li>
            </ul>

            <div class="nav-search" id="nav-search">
                <?php if ($permissions['can_add']): ?>
                <span class="input-icon">
                    <button type="button" class="btn btn-primary btn-sm" onclick="showAddActivityModal()">
                        <span class="ace-icon fa fa-plus icon-on-right bigger-110"></span>
                        Add New Activity
                    </button>
                </span>
                <?php endif; ?>
            </div>
        </div>

        <div class="page-content">
            <!-- Overall Statistics -->
            <div class="row">
                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h5 class="widget-title">
                                <i class="ace-icon fa fa-tasks green"></i>
                                Total Activities
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="green"><?= $totalActivities ?></h3>
                                <small class="grey">All activities</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h5 class="widget-title">
                                <i class="ace-icon fa fa-clock-o blue"></i>
                                Pending
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="blue">
                                    <?= ($statusStats['not_started'] ?? 0) + ($statusStats['in_progress'] ?? 0) ?></h3>
                                <small class="grey">In progress</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h5 class="widget-title">
                                <i class="ace-icon fa fa-exclamation-triangle orange"></i>
                                Overdue
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="orange"><?= $overdue ?></h3>
                                <small class="grey">Past due date</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h5 class="widget-title">
                                <i class="ace-icon fa fa-check-circle purple"></i>
                                Completed
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="purple"><?= $statusStats['completed'] ?? 0 ?></h3>
                                <small class="grey">Done</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="hr hr-18 dotted hr-double"></div>

            <!-- Filter Form -->
            <form id="searchForm">
                <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />
                <fieldset>
                    <div class="row" style="display: flex; align-items: center;">
                        <div class="col-sm-2">
                            <label>Search</label>
                            <input type="text" class="form-control" name="search" id="search_input"
                                placeholder="Subject..." value="<?= htmlspecialchars($search) ?>" />
                        </div>
                        <div class="col-sm-2">
                            <label>Activity Type</label>
                            <select class="form-control" name="type" id="type_select">
                                <option value="">All Types</option>
                                <option value="task" <?= $type === 'task' ? 'selected' : '' ?>>Task</option>
                                <option value="call" <?= $type === 'call' ? 'selected' : '' ?>>Call</option>
                                <option value="meeting" <?= $type === 'meeting' ? 'selected' : '' ?>>Meeting</option>
                                <option value="email" <?= $type === 'email' ? 'selected' : '' ?>>Email</option>
                                <option value="note" <?= $type === 'note' ? 'selected' : '' ?>>Note</option>
                            </select>
                        </div>
                        <div class="col-sm-2">
                            <label>Status</label>
                            <select class="form-control" name="status" id="status_select">
                                <option value="">All Status</option>
                                <option value="not_started" <?= $status === 'not_started' ? 'selected' : '' ?>>Not
                                    Started</option>
                                <option value="in_progress" <?= $status === 'in_progress' ? 'selected' : '' ?>>In
                                    Progress</option>
                                <option value="completed" <?= $status === 'completed' ? 'selected' : '' ?>>Completed
                                </option>
                                <option value="deferred" <?= $status === 'deferred' ? 'selected' : '' ?>>Deferred
                                </option>
                                <option value="waiting" <?= $status === 'waiting' ? 'selected' : '' ?>>Waiting</option>
                            </select>
                        </div>
                        <div class="col-sm-2" style="display:flex;flex-direction: column;">
                            <label style="color: transparent">Search</label>
                            <button type="button" class="btn btn-purple btn-sm" onclick="submitForm();showSpinner()">
                                <span class="ace-icon fa fa-search icon-on-right bigger-110"></span>
                                Search
                            </button>
                        </div>
                        <div class="col-sm-2" style="display:flex;flex-direction: column;">
                            <label style="color: transparent">Reset</label>
                            <button type="button" class="btn btn-default btn-sm" onclick="resetForm()">
                                <span class="ace-icon fa fa-refresh icon-on-right bigger-110"></span>
                                Reset
                            </button>
                        </div>
                    </div>
                </fieldset>
            </form>

            <div class="hr hr-18 dotted hr-double"></div>

            <!-- Activities Table -->
            <div class="row">
                <div class="col-xs-12">
                    <div style="position: relative;">

                        <!-- Table Overlay with Spinner -->
                        <div id="table-spinner"
                            style="display: none; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(255, 255, 255, 0.8); z-index: 10; text-align: center; padding-top: 150px;">
                            <i class="ace-icon fa fa-spinner fa-spin green" style="font-size: 48px;"></i>
                            <p style="margin-top: 15px; color: #51cf66; font-weight: 600;">Loading activities...</p>
                        </div>

                        <div class="widget-box">
                            <div class="widget-header">
                                <h4 class="widget-title">
                                    <i class="ace-icon fa fa-tasks"></i>
                                    Activities Management
                                </h4>
                                <span class="widget-toolbar">
                                    <span class="label label-success arrowed-in-right" id="total-count">
                                        Total: <?= $totalActivities ?>
                                    </span>
                                </span>
                            </div>

                            <div class="widget-body">
                                <div class="widget-main">
                                    <div class="table-responsive">
                                        <table id="activities-table"
                                            class="table table-striped table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Type</th>
                                                    <th>Subject</th>
                                                    <th>Status</th>
                                                    <th>Priority</th>
                                                    <th>Due Date</th>
                                                    <th>Duration</th>
                                                    <th>Assigned To</th>
                                                    <th>Created</th>
                                                    <th class="text-center">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody id="activities_body">
                                                <?php if (empty($activities)): ?>
                                                <tr>
                                                    <td colspan="9" class="text-center">
                                                        <i class="fa fa-info-circle"></i> No activities found.
                                                        <?php if ($permissions['can_add']): ?>
                                                        <a href="javascript:void(0);"
                                                            onclick="showAddActivityModal()">Add your first activity</a>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                                <?php else: ?>
                                                <?php foreach ($activities as $activity): ?>
                                                <tr>
                                                    <td>
                                                        <?php
                                                                $typeIcons = [
                                                                    'task' => 'fa-check-square-o',
                                                                    'call' => 'fa-phone',
                                                                    'meeting' => 'fa-calendar',
                                                                    'email' => 'fa-envelope',
                                                                    'note' => 'fa-sticky-note'
                                                                ];
                                                                $typeColors = [
                                                                    'task' => 'blue',
                                                                    'call' => 'green',
                                                                    'meeting' => 'purple',
                                                                    'email' => 'orange',
                                                                    'note' => 'grey'
                                                                ];
                                                                $icon = $typeIcons[$activity['activity_type']] ?? 'fa-info';
                                                                $color = $typeColors[$activity['activity_type']] ?? 'default';
                                                                ?>
                                                        <i class="fa <?= $icon ?> <?= $color ?>"></i>
                                                        <?= ucfirst($activity['activity_type']) ?>
                                                    </td>
                                                    <td>
                                                        <strong><?= htmlspecialchars($activity['subject']) ?></strong>
                                                        <?php if ($activity['description']): ?>
                                                        <br><small
                                                            class="grey"><?= htmlspecialchars(substr($activity['description'], 0, 50)) ?><?= strlen($activity['description']) > 50 ? '...' : '' ?></small>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php
                                                                $statusColors = [
                                                                    'not_started' => 'default',
                                                                    'in_progress' => 'info',
                                                                    'completed' => 'success',
                                                                    'deferred' => 'warning',
                                                                    'waiting' => 'purple'
                                                                ];
                                                                $sColor = $statusColors[$activity['status']] ?? 'default';
                                                                ?>
                                                        <span class="label label-<?= $sColor ?> arrowed">
                                                            <?= ucfirst(str_replace('_', ' ', $activity['status'])) ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <?php
                                                                $priorityColors = [
                                                                    'low' => 'default',
                                                                    'normal' => 'info',
                                                                    'high' => 'warning',
                                                                    'urgent' => 'danger'
                                                                ];
                                                                $pColor = $priorityColors[$activity['priority']] ?? 'default';
                                                                ?>
                                                        <span class="label label-<?= $pColor ?>">
                                                            <?= ucfirst($activity['priority']) ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <?php if ($activity['due_date']): ?>
                                                        <?php
                                                                    $dueDate = date('Y-m-d', strtotime($activity['due_date']));
                                                                    $isOverdue = $dueDate < $today && $activity['status'] != 'completed';
                                                                    ?>
                                                        <span class="<?= $isOverdue ? 'red' : '' ?>">
                                                            <?= date('M d, Y', strtotime($activity['due_date'])) ?>
                                                            <?php if ($isOverdue): ?>
                                                            <i class="fa fa-exclamation-triangle"></i>
                                                            <?php endif; ?>
                                                        </span>
                                                        <?php else: ?>
                                                        <span class="grey">-</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php if ($activity['duration']): ?>
                                                        <?= $activity['duration'] ?> min
                                                        <?php else: ?>
                                                        <span class="grey">-</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php if ($activity['assigned_user']): ?>
                                                        <i class="fa fa-user-o"></i>
                                                        <?= htmlspecialchars($activity['assigned_user']) ?>
                                                        <?php else: ?>
                                                        <span class="grey">Unassigned</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?= date('M d, Y', strtotime($activity['created_at'])) ?></td>
                                                    <td class="text-center">
                                                        <div class="action-buttons">
                                                            <?php if ($permissions['can_edit']): ?>
                                                            <a class="green" href="javascript:void(0)"
                                                                onclick="showEditActivityModal(<?= $activity['activity_id'] ?>)"
                                                                title="Edit">
                                                                <i class="ace-icon fa fa-pencil bigger-130"></i>
                                                            </a>
                                                            <?php endif; ?>
                                                            <?php if ($permissions['can_delete']): ?>
                                                            <a class="red" href="javascript:void(0)"
                                                                onclick="deleteActivity(<?= $activity['activity_id'] ?>)"
                                                                title="Delete">
                                                                <i class="ace-icon fa fa-trash-o bigger-130"></i>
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

                                    <!-- Pagination -->
                                    <div class="pagination-container text-center">
                                        <?= LinkPager::widget([
                                            'pagination' => $pages,
                                            'options' => ['class' => 'pagination justify-content-center'],
                                            'prevPageLabel' => '&laquo; Previous',
                                            'nextPageLabel' => 'Next &raquo;',
                                            'firstPageLabel' => 'First',
                                            'lastPageLabel' => 'Last',
                                            'maxButtonCount' => 5,
                                            'linkOptions' => ['class' => 'page-link'],
                                            'disabledPageCssClass' => 'disabled',
                                            'prevPageCssClass' => 'page-item',
                                            'nextPageCssClass' => 'page-item',
                                            'firstPageCssClass' => 'page-item',
                                            'lastPageCssClass' => 'page-item',
                                            'activePageCssClass' => 'active',
                                        ]); ?>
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
function submitForm() {
    var form = document.getElementById('searchForm');

    $.ajax({
        type: "POST",
        url: 'index.php?r=crm/activities',
        data: $(form).serialize(),
        success: function(data) {
            var $response = $('<div>').html(data);
            var tableBody = $response.find('#activities_body').html();
            var pagination = $response.find('.pagination-container').html();
            var totalCount = $response.find('#total-count').text();

            hideSpinner();

            if (tableBody) {
                $('#activities_body').html(tableBody);

                if (pagination) {
                    $('.pagination-container').html(pagination);
                } else {
                    $('.pagination-container').html('');
                }

                if (totalCount) {
                    $('#total-count').text(totalCount);
                }

                $('html, body').animate({
                    scrollTop: $("#activities-table").offset().top - 100
                }, 300);
            } else {
                hideSpinner();
                location.reload();
            }
        },
        error: function() {
            hideSpinner();
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Failed to load activities'
            });
        }
    });
}

function showSpinner() {
    $('#table-spinner').show();
}

function hideSpinner() {
    $('#table-spinner').hide();
}

function resetForm() {
    document.getElementById('search_input').value = '';
    document.getElementById('type_select').value = '';
    document.getElementById('status_select').value = '';
    window.location.href = 'index.php?r=crm/activities';
}

// Handle pagination clicks
$(document).on('click', '.pagination a', function(e) {
    e.preventDefault();
    var url = $(this).attr('href');

    showSpinner();

    $.ajax({
        type: "GET",
        url: url,
        success: function(data) {
            var $response = $('<div>').html(data);
            var tableBody = $response.find('#activities_body').html();
            var pagination = $response.find('.pagination-container').html();

            hideSpinner();

            if (tableBody) {
                $('#activities_body').html(tableBody);

                if (pagination) {
                    $('.pagination-container').html(pagination);
                }

                $('html, body').animate({
                    scrollTop: $("#activities-table").offset().top - 100
                }, 300);
            }
        },
        error: function() {
            hideSpinner();
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Failed to load page'
            });
        }
    });
});

// Allow search on Enter key
$('#search_input').on('keypress', function(e) {
    if (e.which === 13) {
        e.preventDefault();
        submitForm();
        showSpinner();
    }
});

function deleteActivity(id) {
    Swal.fire({
        title: 'Delete Activity?',
        text: 'Are you sure you want to delete this activity? This action cannot be undone.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: '<i class="fa fa-trash"></i> Yes, delete it!',
        cancelButtonText: '<i class="fa fa-times"></i> Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            showSpinner();
            $.ajax({
                url: 'index.php?r=crm/delete-activity',
                type: 'POST',
                data: {
                    id: id,
                    _csrf: '<?= Yii::$app->request->getCsrfToken() ?>'
                },
                success: function(response) {
                    hideSpinner();
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: response.message,
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: response.message
                        });
                    }
                },
                error: function() {
                    hideSpinner();
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Failed to delete activity'
                    });
                }
            });
        }
    });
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

// Hidden data for modals
var usersData = <?= json_encode($users) ?>;

// Show Add Activity Modal
function showAddActivityModal() {
    var usersOptions = '<option value="">-- Select User --</option>';
    usersData.forEach(function(user) {
        usersOptions += `<option value="${user.id}">${user.name}</option>`;
    });

    Swal.fire({
        title: '<i class="fa fa-tasks"></i> Add New Activity',
        html: `
                <div style="text-align: left; padding: 5px;">
                    <!-- Activity Information Block -->
                    <div style="border-radius: 8px; padding: 12px; margin-bottom: 10px;">
                        <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #007bff;">
                            <i class="fa fa-tasks" style="color: #007bff; margin-right: 8px; font-size: 14px;"></i>
                            <h6 style="margin: 0; color: #007bff; font-weight: 600; font-size: 13px;">Activity Information</h6>
                        </div>
                        <div class="row">
                            <div class="col-sm-4">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Activity Type <span style="color: red;">*</span></label>
                                <select id="activity_type" class="form-control input-sm" required>
                                    <option value="task">Task</option>
                                    <option value="call">Call</option>
                                    <option value="meeting">Meeting</option>
                                    <option value="email">Email</option>
                                    <option value="note">Note</option>
                                </select>
                            </div>
                            <div class="col-sm-8">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Subject <span style="color: red;">*</span></label>
                                <input type="text" id="subject" class="form-control input-sm" required>
                            </div>
                        </div>
                    </div>

                    <!-- Status & Priority Block -->
                    <div style="border-radius: 8px; padding: 12px; margin-bottom: 10px;">
                        <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #28a745;">
                            <i class="fa fa-info-circle" style="color: #28a745; margin-right: 8px; font-size: 14px;"></i>
                            <h6 style="margin: 0; color: #28a745; font-weight: 600; font-size: 13px;">Status & Priority</h6>
                        </div>
                        <div class="row">
                            <div class="col-sm-3">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Status</label>
                                <select id="status" class="form-control input-sm">
                                    <option value="not_started">Not Started</option>
                                    <option value="in_progress">In Progress</option>
                                    <option value="completed">Completed</option>
                                    <option value="deferred">Deferred</option>
                                    <option value="waiting">Waiting</option>
                                </select>
                            </div>
                            <div class="col-sm-3">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Priority</label>
                                <select id="priority" class="form-control input-sm">
                                    <option value="low">Low</option>
                                    <option value="normal" selected>Normal</option>
                                    <option value="high">High</option>
                                    <option value="urgent">Urgent</option>
                                </select>
                            </div>
                            <div class="col-sm-3">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Due Date</label>
                                <input type="datetime-local" id="due_date" class="form-control input-sm">
                            </div>
                            <div class="col-sm-3">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Duration (min)</label>
                                <input type="number" id="duration" class="form-control input-sm" placeholder="30">
                            </div>
                        </div>
                    </div>

                    <!-- Assignment & Location Block -->
                    <div style="border-radius: 8px; padding: 12px; margin-bottom: 10px;">
                        <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #ffc107;">
                            <i class="fa fa-user" style="color: #ffc107; margin-right: 8px; font-size: 14px;"></i>
                            <h6 style="margin: 0; color: #ffc107; font-weight: 600; font-size: 13px;">Assignment & Location</h6>
                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Assigned To</label>
                                <select id="assigned_to" class="form-control input-sm">
                                    ${usersOptions}
                                </select>
                            </div>
                            <div class="col-sm-6">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Location</label>
                                <input type="text" id="location" class="form-control input-sm" placeholder="Meeting room, address...">
                            </div>
                        </div>
                    </div>

                    <!-- Description Block -->
                    <div style="border-radius: 8px; padding: 12px;">
                        <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #17a2b8;">
                            <i class="fa fa-file-text" style="color: #17a2b8; margin-right: 8px; font-size: 14px;"></i>
                            <h6 style="margin: 0; color: #17a2b8; font-weight: 600; font-size: 13px;">Description</h6>
                        </div>
                        <div class="row">
                            <div class="col-sm-12">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Description</label>
                                <textarea id="description" class="form-control input-sm" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            `,
        width: '1100px',
        showCancelButton: true,
        confirmButtonColor: '#5cb85c',
        cancelButtonColor: '#d33',
        confirmButtonText: '<i class="fa fa-save"></i> Save Activity',
        cancelButtonText: '<i class="fa fa-times"></i> Cancel',
        preConfirm: () => {
            const subject = document.getElementById('subject').value;
            if (!subject) {
                Swal.showValidationMessage('Subject is required');
                return false;
            }
            return {
                activity_type: document.getElementById('activity_type').value,
                subject: subject,
                status: document.getElementById('status').value,
                priority: document.getElementById('priority').value,
                due_date: document.getElementById('due_date').value,
                duration: document.getElementById('duration').value,
                assigned_to: document.getElementById('assigned_to').value,
                location: document.getElementById('location').value,
                description: document.getElementById('description').value,
                _csrf: '<?= Yii::$app->request->getCsrfToken() ?>'
            };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            saveActivity(result.value);
        }
    });
}

// Save activity via AJAX
function saveActivity(data) {
    Swal.fire({
        title: 'Saving...',
        text: 'Creating new activity',
        allowOutsideClick: false,
        showConfirmButton: false,
        willOpen: () => {
            Swal.showLoading();
        }
    });

    $.ajax({
        url: 'index.php?r=crm/save-activity',
        type: 'POST',
        data: data,
        success: function(response) {
            if (response.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: response.message,
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: response.message
                });
            }
        },
        error: function() {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Failed to create activity'
            });
        }
    });
}

// Show Edit Activity Modal
function showEditActivityModal(activityId) {
    // Show loading
    Swal.fire({
        title: 'Loading...',
        text: 'Fetching activity details',
        allowOutsideClick: false,
        showConfirmButton: false,
        willOpen: () => {
            Swal.showLoading();
        }
    });

    // Get activity data
    $.ajax({
        url: 'index.php?r=crm/get-activity',
        type: 'GET',
        data: {
            id: activityId
        },
        success: function(activity) {
            if (!activity.success) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Activity not found'
                });
                return;
            }

            var data = activity.data;

            // Build users options
            var usersOptions = '<option value="">-- Select User --</option>';
            usersData.forEach(function(user) {
                var selected = user.id == data.assigned_to ? 'selected' : '';
                usersOptions += `<option value="${user.id}" ${selected}>${user.name}</option>`;
            });

            Swal.fire({
                title: '<i class="fa fa-edit"></i> Edit Activity',
                html: `
                    <div style="text-align: left; padding: 5px;">
                        <!-- Basic Information Block -->
                        <div style="border-radius: 8px; padding: 12px; margin-bottom: 10px;">
                            <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #007bff;">
                                <i class="fa fa-tasks" style="color: #007bff; margin-right: 8px; font-size: 14px;"></i>
                                <h6 style="margin: 0; color: #007bff; font-weight: 600; font-size: 13px;">Basic Information</h6>
                            </div>
                            <div class="row">
                                <div class="col-sm-4">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Type</label>
                                    <select id="edit_activity_type" class="form-control input-sm">
                                        <option value="task" ${data.activity_type === 'task' ? 'selected' : ''}>Task</option>
                                        <option value="call" ${data.activity_type === 'call' ? 'selected' : ''}>Call</option>
                                        <option value="meeting" ${data.activity_type === 'meeting' ? 'selected' : ''}>Meeting</option>
                                        <option value="email" ${data.activity_type === 'email' ? 'selected' : ''}>Email</option>
                                        <option value="note" ${data.activity_type === 'note' ? 'selected' : ''}>Note</option>
                                    </select>
                                </div>
                                <div class="col-sm-8">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Subject <span style="color: red;">*</span></label>
                                    <input type="text" id="edit_subject" class="form-control input-sm" value="${data.subject || ''}" required>
                                </div>
                            </div>
                        </div>

                        <!-- Schedule & Priority Block -->
                        <div style="border-radius: 8px; padding: 12px; margin-bottom: 10px;">
                            <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #28a745;">
                                <i class="fa fa-calendar" style="color: #28a745; margin-right: 8px; font-size: 14px;"></i>
                                <h6 style="margin: 0; color: #28a745; font-weight: 600; font-size: 13px;">Schedule & Priority</h6>
                            </div>
                            <div class="row">
                                <div class="col-sm-3">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Due Date</label>
                                    <input type="datetime-local" id="edit_due_date" class="form-control input-sm" value="${data.due_date ? data.due_date.replace(' ', 'T').substring(0, 16) : ''}">
                                </div>
                                <div class="col-sm-3">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Duration (mins)</label>
                                    <input type="number" id="edit_duration" class="form-control input-sm" value="${data.duration || ''}" placeholder="30">
                                </div>
                                <div class="col-sm-3">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Priority</label>
                                    <select id="edit_priority" class="form-control input-sm">
                                        <option value="low" ${data.priority === 'low' ? 'selected' : ''}>Low</option>
                                        <option value="normal" ${data.priority === 'normal' ? 'selected' : ''}>Normal</option>
                                        <option value="high" ${data.priority === 'high' ? 'selected' : ''}>High</option>
                                        <option value="urgent" ${data.priority === 'urgent' ? 'selected' : ''}>Urgent</option>
                                    </select>
                                </div>
                                <div class="col-sm-3">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Status</label>
                                    <select id="edit_status" class="form-control input-sm">
                                        <option value="not_started" ${data.status === 'not_started' ? 'selected' : ''}>Not Started</option>
                                        <option value="in_progress" ${data.status === 'in_progress' ? 'selected' : ''}>In Progress</option>
                                        <option value="completed" ${data.status === 'completed' ? 'selected' : ''}>Completed</option>
                                        <option value="deferred" ${data.status === 'deferred' ? 'selected' : ''}>Deferred</option>
                                        <option value="waiting" ${data.status === 'waiting' ? 'selected' : ''}>Waiting</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Assignment Block -->
                        <div style="border-radius: 8px; padding: 12px; margin-bottom: 10px;">
                            <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #ffc107;">
                                <i class="fa fa-user" style="color: #ffc107; margin-right: 8px; font-size: 14px;"></i>
                                <h6 style="margin: 0; color: #ffc107; font-weight: 600; font-size: 13px;">Assignment & Location</h6>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Assigned To</label>
                                    <select id="edit_assigned_to" class="form-control input-sm">
                                        ${usersOptions}
                                    </select>
                                </div>
                                <div class="col-sm-6">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Location</label>
                                    <input type="text" id="edit_location" class="form-control input-sm" value="${data.location || ''}" placeholder="Meeting room, phone, etc.">
                                </div>
                            </div>
                        </div>

                        <!-- Details Block -->
                        <div style="border-radius: 8px; padding: 12px;">
                            <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #17a2b8;">
                                <i class="fa fa-file-text" style="color: #17a2b8; margin-right: 8px; font-size: 14px;"></i>
                                <h6 style="margin: 0; color: #17a2b8; font-weight: 600; font-size: 13px;">Details</h6>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Description</label>
                                    <textarea id="edit_description" class="form-control input-sm" rows="2">${data.description || ''}</textarea>
                                </div>
                                <div class="col-sm-6">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Notes</label>
                                    <textarea id="edit_notes" class="form-control input-sm" rows="2">${data.notes || ''}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                `,
                width: '1200px',
                showCancelButton: true,
                confirmButtonColor: '#5cb85c',
                cancelButtonColor: '#d33',
                confirmButtonText: '<i class="fa fa-save"></i> Update Activity',
                cancelButtonText: '<i class="fa fa-times"></i> Cancel',
                preConfirm: () => {
                    const subject = document.getElementById('edit_subject').value;
                    if (!subject) {
                        Swal.showValidationMessage('Subject is required');
                        return false;
                    }
                    return {
                        activity_id: data.activity_id,
                        activity_type: document.getElementById('edit_activity_type').value,
                        subject: subject,
                        description: document.getElementById('edit_description').value,
                        status: document.getElementById('edit_status').value,
                        priority: document.getElementById('edit_priority').value,
                        due_date: document.getElementById('edit_due_date').value,
                        duration: document.getElementById('edit_duration').value,
                        location: document.getElementById('edit_location').value,
                        assigned_to: document.getElementById('edit_assigned_to').value,
                        notes: document.getElementById('edit_notes').value,
                        _csrf: '<?= Yii::$app->request->getCsrfToken() ?>'
                    };
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    updateActivity(result.value);
                }
            });
        },
        error: function() {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Failed to load activity'
            });
        }
    });
}

// Update activity via AJAX
function updateActivity(data) {
    Swal.fire({
        title: 'Updating...',
        text: 'Saving changes',
        allowOutsideClick: false,
        showConfirmButton: false,
        willOpen: () => {
            Swal.showLoading();
        }
    });

    $.ajax({
        url: 'index.php?r=crm/update-activity',
        type: 'POST',
        data: data,
        success: function(response) {
            if (response.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: response.message,
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: response.message
                });
            }
        },
        error: function() {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Failed to update activity'
            });
        }
    });
}
</script>