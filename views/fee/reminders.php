<?php

use yii\widgets\LinkPager;

?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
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

.pagination>li>a:hover {
    background-color: #eeeeee;
}

.pagination>.active>a {
    background-color: #337ab7;
    border-color: #337ab7;
    color: #fff;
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
                    <a href="index.php?r=fee/index">Fee Management</a>
                </li>
                <li class="active">Fee Reminders</li>
            </ul>

            <div class="nav-search" id="nav-search">
                <span class="input-icon">
                    <button type="button" class="btn btn-primary btn-sm"
                        onclick="window.location.href='index.php?r=fee/index'">
                        <span class="ace-icon fa fa-arrow-left icon-on-right bigger-110"></span>
                        Back to Dashboard
                    </button>
                </span>
            </div>
        </div>

        <div class="page-content">
            <!-- Summary Stats -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="row">
                        <div class="col-xs-12 col-sm-3">
                            <div class="widget-box">
                                <div class="widget-header widget-header-flat widget-header-small">
                                    <h5 class="widget-title">
                                        <i class="ace-icon fa fa-bell"></i>
                                        Total Reminders
                                    </h5>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main padding-6">
                                        <h3 class="blue"><?= $summary['total_count'] ?></h3>
                                        <small class="grey">Students pending</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xs-12 col-sm-3">
                            <div class="widget-box">
                                <div class="widget-header widget-header-flat widget-header-small">
                                    <h5 class="widget-title">
                                        <i class="ace-icon fa fa-money"></i>
                                        Total Outstanding
                                    </h5>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main padding-6">
                                        <h3 class="orange">Rs. <?= number_format($summary['total_outstanding'], 2) ?>
                                        </h3>
                                        <small class="grey">Amount pending</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xs-12 col-sm-3">
                            <div class="widget-box">
                                <div class="widget-header widget-header-flat widget-header-small">
                                    <h5 class="widget-title">
                                        <i class="ace-icon fa fa-exclamation-triangle"></i>
                                        Overdue Count
                                    </h5>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main padding-6">
                                        <h3 class="red"><?= $summary['overdue_count'] ?? 0 ?></h3>
                                        <small class="grey">Students overdue</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xs-12 col-sm-3">
                            <div class="widget-box">
                                <div class="widget-header widget-header-flat widget-header-small">
                                    <h5 class="widget-title">
                                        <i class="ace-icon fa fa-warning"></i>
                                        Overdue Amount
                                    </h5>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main padding-6">
                                        <h3 class="red">Rs. <?= number_format($summary['overdue_amount'] ?? 0, 2) ?>
                                        </h3>
                                        <small class="grey">Total overdue</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter Tabs -->
            <div class="row" style="margin-bottom: 15px;">
                <div class="col-sm-12">
                    <div class="btn-group">
                        <a href="index.php?r=fee/reminders&type=upcoming"
                            class="btn btn-sm <?= $reminder_type === 'upcoming' ? 'btn-primary' : 'btn-default' ?>">
                            <i class="ace-icon fa fa-clock-o"></i>
                            Upcoming (7 Days)
                        </a>
                        <a href="index.php?r=fee/reminders&type=overdue"
                            class="btn btn-sm <?= $reminder_type === 'overdue' ? 'btn-danger' : 'btn-default' ?>">
                            <i class="ace-icon fa fa-exclamation-triangle"></i>
                            Overdue
                        </a>
                        <a href="index.php?r=fee/reminders&type=this_month"
                            class="btn btn-sm <?= $reminder_type === 'this_month' ? 'btn-warning' : 'btn-default' ?>">
                            <i class="ace-icon fa fa-calendar"></i>
                            This Month
                        </a>
                        <a href="index.php?r=fee/reminders&type=all"
                            class="btn btn-sm <?= $reminder_type === 'all' ? 'btn-info' : 'btn-default' ?>">
                            <i class="ace-icon fa fa-list"></i>
                            All Pending
                        </a>
                    </div>
                    <div class="pull-right">
                        <button type="button" class="btn btn-success btn-sm" onclick="sendBulkReminders()">
                            <i class="ace-icon fa fa-paper-plane"></i>
                            Send All Reminders
                        </button>
                    </div>
                </div>
            </div>

            <!-- Reminders Table -->
            <div class="row">
                <div class="col-xs-12">
                    <table class="table table-striped table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>
                                    <input type="checkbox" id="select-all" onclick="toggleSelectAll(this)" />
                                </th>
                                <th>Admission #</th>
                                <th>Student Name</th>
                                <th>Class</th>
                                <th>Fee Group</th>
                                <th>Due Date</th>
                                <th>Days</th>
                                <th>Balance</th>
                                <th>Status</th>
                                <th>Parent Contact</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($reminders)): ?>
                            <tr>
                                <td colspan="11" class="text-center">No fee reminders found.</td>
                            </tr>
                            <?php else: ?>
                            <?php foreach ($reminders as $reminder): ?>
                            <tr>
                                <td>
                                    <input type="checkbox" class="reminder-checkbox"
                                        value="<?= $reminder['fee_structure_id'] ?>" />
                                </td>
                                <td><strong><?= htmlspecialchars($reminder['admission_no']) ?></strong></td>
                                <td><?= htmlspecialchars($reminder['student_name']) ?></td>
                                <td><?= htmlspecialchars($reminder['class_name']) ?> -
                                    <?= htmlspecialchars($reminder['section_name']) ?></td>
                                <td><?= htmlspecialchars($reminder['fee_group_name'] ?? 'N/A') ?></td>
                                <td><?= !empty($reminder['due_date']) ? date('d-M-Y', strtotime($reminder['due_date'])) : 'Not Set' ?>
                                </td>
                                <td>
                                    <?php if (empty($reminder['due_date'])): ?>
                                    <span class="label label-default">No Due Date</span>
                                    <?php elseif ($reminder['days_remaining'] < 0): ?>
                                    <span class="label label-danger">
                                        <?= abs($reminder['days_remaining']) ?> days overdue
                                    </span>
                                    <?php elseif ($reminder['days_remaining'] == 0): ?>
                                    <span class="label label-warning">Due Today</span>
                                    <?php else: ?>
                                    <span class="label label-info">
                                        <?= $reminder['days_remaining'] ?> days left
                                    </span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-right">
                                    <strong class="red">Rs.
                                        <?= number_format($reminder['balance_amount'], 2) ?></strong>
                                </td>
                                <td>
                                    <?php if ($reminder['payment_status'] === 'overdue'): ?>
                                    <span class="label label-danger">Overdue</span>
                                    <?php elseif ($reminder['payment_status'] === 'partial'): ?>
                                    <span class="label label-warning">Partial</span>
                                    <?php else: ?>
                                    <span class="label label-info">Pending</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <small>
                                        <?php if (!empty($reminder['parent_phone'])): ?>
                                        <i class="ace-icon fa fa-phone green"></i>
                                        <?= htmlspecialchars($reminder['parent_phone']) ?><br>
                                        <?php endif; ?>
                                        <?php if (!empty($reminder['parent_email'])): ?>
                                        <i class="ace-icon fa fa-envelope blue"></i>
                                        <?= htmlspecialchars($reminder['parent_email']) ?>
                                        <?php endif; ?>
                                    </small>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-xs btn-success"
                                        onclick="sendSingleReminder(<?= $reminder['fee_structure_id'] ?>, 'sms')"
                                        title="Send SMS">
                                        <i class="ace-icon fa fa-mobile"></i>
                                    </button>
                                    <button type="button" class="btn btn-xs btn-info"
                                        onclick="sendSingleReminder(<?= $reminder['fee_structure_id'] ?>, 'email')"
                                        title="Send Email">
                                        <i class="ace-icon fa fa-envelope"></i>
                                    </button>
                                    <a href="index.php?r=fee/feedetails&id=<?= $reminder['student_id'] ?>"
                                        class="btn btn-xs btn-primary" title="Collect Fee">
                                        <i class="ace-icon fa fa-money"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>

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
                        ]); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleSelectAll(checkbox) {
    $('.reminder-checkbox').prop('checked', checkbox.checked);
}

function sendSingleReminder(feeStructureId, type) {
    Swal.fire({
        title: 'Send Reminder?',
        text: `Send ${type.toUpperCase()} reminder to parent?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, Send!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = 'index.php?r=fee/send-reminder';

            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_csrf';
            csrfInput.value = '<?= Yii::$app->request->getCsrfToken() ?>';
            form.appendChild(csrfInput);

            const feeInput = document.createElement('input');
            feeInput.type = 'hidden';
            feeInput.name = 'fee_structure_id';
            feeInput.value = feeStructureId;
            form.appendChild(feeInput);

            const typeInput = document.createElement('input');
            typeInput.type = 'hidden';
            typeInput.name = 'reminder_type';
            typeInput.value = type;
            form.appendChild(typeInput);

            document.body.appendChild(form);
            form.submit();
        }
    });
}

function sendBulkReminders() {
    const selected = $('.reminder-checkbox:checked').map(function() {
        return $(this).val();
    }).get();

    if (selected.length === 0) {
        Swal.fire({
            icon: 'warning',
            title: 'No Selection',
            text: 'Please select at least one student to send reminders.'
        });
        return;
    }

    Swal.fire({
        title: 'Send Bulk Reminders?',
        text: `Send reminders to ${selected.length} parent(s)?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, Send All!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Sending...',
                text: 'Please wait while reminders are being sent.',
                icon: 'info',
                allowOutsideClick: false,
                showConfirmButton: false,
                willOpen: () => {
                    Swal.showLoading();
                }
            });

            // Send reminders one by one
            let sent = 0;
            selected.forEach((feeId, index) => {
                $.ajax({
                    url: 'index.php?r=fee/send-reminder',
                    type: 'POST',
                    data: {
                        _csrf: '<?= Yii::$app->request->getCsrfToken() ?>',
                        fee_structure_id: feeId,
                        reminder_type: 'both'
                    },
                    success: function() {
                        sent++;
                        if (sent === selected.length) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: `Sent ${sent} reminder(s) successfully.`,
                                timer: 3000
                            }).then(() => {
                                location.reload();
                            });
                        }
                    }
                });
            });
        }
    });
}

// Check for flash messages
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
</script>