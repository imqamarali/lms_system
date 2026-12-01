<?php

use yii\widgets\LinkPager;

// Calculate statistics
$totalEmails = count($emails);
$statusStats = [];
$typeStats = [];

foreach ($emails as $email) {
    $statusStats[$email['status']] = ($statusStats[$email['status']] ?? 0) + 1;
    $typeStats[$email['email_type']] = ($typeStats[$email['email_type']] ?? 0) + 1;
}

?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Hidden Users Data for Modal -->
<div id="users-data" style="display: none;"><?= json_encode($users ?? []) ?></div>

<style>
.modal-section-title {
    font-size: 14px;
    font-weight: bold;
    color: #4dabf7;
    margin: 15px 0 10px 0;
    padding-bottom: 5px;
    border-bottom: 2px solid #4dabf7;
}

.modal-form-row {
    margin-bottom: 12px;
}

.modal-form-row label {
    font-size: 12px;
    font-weight: 600;
    margin-bottom: 4px;
    display: block;
    color: #333;
}

.modal-form-row .form-control {
    font-size: 13px;
    padding: 6px 10px;
    height: 32px;
}

.modal-form-row textarea.form-control {
    height: auto;
}

.swal2-popup {
    font-size: 14px;
}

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
                <li class="active">Email Campaigns</li>
            </ul>

            <div class="nav-search" id="nav-search">
                <?php if ($permissions['can_add']): ?>
                <span class="input-icon">
                    <button type="button" class="btn btn-primary btn-sm" onclick="showAddEmailModal()">
                        <span class="ace-icon fa fa-plus icon-on-right bigger-110"></span>
                        Compose Email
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
                                <i class="ace-icon fa fa-envelope blue"></i>
                                Total Emails
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="blue"><?= $totalEmails ?></h3>
                                <small class="grey">All email campaigns</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h5 class="widget-title">
                                <i class="ace-icon fa fa-paper-plane green"></i>
                                Sent
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="green"><?= $statusStats['sent'] ?? 0 ?></h3>
                                <small class="grey">Successfully sent</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h5 class="widget-title">
                                <i class="ace-icon fa fa-clock-o orange"></i>
                                Scheduled
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="orange"><?= $statusStats['scheduled'] ?? 0 ?></h3>
                                <small class="grey">Pending send</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h5 class="widget-title">
                                <i class="ace-icon fa fa-pencil purple"></i>
                                Drafts
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="purple"><?= $statusStats['draft'] ?? 0 ?></h3>
                                <small class="grey">Not sent yet</small>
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
                        <div class="col-sm-3">
                            <label>Search</label>
                            <input type="text" class="form-control" name="search" id="search_input"
                                placeholder="Subject, body content..." value="<?= htmlspecialchars($search) ?>" />
                        </div>
                        <div class="col-sm-2">
                            <label>Status</label>
                            <select class="form-control" name="status" id="status_select">
                                <option value="">All Status</option>
                                <option value="draft" <?= $status === 'draft' ? 'selected' : '' ?>>Draft</option>
                                <option value="scheduled" <?= $status === 'scheduled' ? 'selected' : '' ?>>Scheduled
                                </option>
                                <option value="sent" <?= $status === 'sent' ? 'selected' : '' ?>>Sent</option>
                                <option value="failed" <?= $status === 'failed' ? 'selected' : '' ?>>Failed</option>
                            </select>
                        </div>
                        <div class="col-sm-2">
                            <label>Type</label>
                            <select class="form-control" name="type" id="type_select">
                                <option value="">All Types</option>
                                <option value="campaign" <?= $type === 'campaign' ? 'selected' : '' ?>>Campaign</option>
                                <option value="newsletter" <?= $type === 'newsletter' ? 'selected' : '' ?>>Newsletter
                                </option>
                                <option value="notification" <?= $type === 'notification' ? 'selected' : '' ?>>
                                    Notification</option>
                                <option value="promotional" <?= $type === 'promotional' ? 'selected' : '' ?>>Promotional
                                </option>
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

            <!-- Emails Table -->
            <div class="row">
                <div class="col-xs-12">
                    <div style="position: relative;">

                        <!-- Table Overlay with Spinner -->
                        <div id="table-spinner"
                            style="display: none; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(255, 255, 255, 0.8); z-index: 10; text-align: center; padding-top: 150px;">
                            <i class="ace-icon fa fa-spinner fa-spin blue" style="font-size: 48px;"></i>
                            <p style="margin-top: 15px; color: #4dabf7; font-weight: 600;">Loading emails...</p>
                        </div>

                        <div class="widget-box">
                            <div class="widget-header">
                                <h4 class="widget-title">
                                    <i class="ace-icon fa fa-envelope"></i>
                                    Email Campaigns Management
                                </h4>
                                <span class="widget-toolbar">
                                    <span class="label label-info arrowed-in-right" id="total-count">
                                        Total: <?= $totalEmails ?>
                                    </span>
                                </span>
                            </div>

                            <div class="widget-body">
                                <div class="widget-main">
                                    <div class="table-responsive">
                                        <table id="emails-table" class="table table-striped table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Subject</th>
                                                    <th>Type</th>
                                                    <th>Recipient Type</th>
                                                    <th>Recipients</th>
                                                    <th>Status</th>
                                                    <th>Scheduled/Sent</th>
                                                    <th>Sent By</th>
                                                    <th>Created</th>
                                                    <th class="text-center">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody id="emails_body">
                                                <?php if (empty($emails)): ?>
                                                <tr>
                                                    <td colspan="9" class="text-center">
                                                        <i class="fa fa-info-circle"></i> No emails found.
                                                        <?php if ($permissions['can_add']): ?>
                                                        <a href="javascript:void(0)"
                                                            onclick="showAddEmailModal()">Compose your first email</a>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                                <?php else: ?>
                                                <?php foreach ($emails as $email): ?>
                                                <tr>
                                                    <td>
                                                        <strong
                                                            class="blue"><?= htmlspecialchars($email['subject']) ?></strong>
                                                        <?php if ($email['email_body']): ?>
                                                        <br><small
                                                            class="grey"><?= htmlspecialchars(substr(strip_tags($email['email_body']), 0, 60)) ?>...</small>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <span class="label label-info arrowed-in">
                                                            <?= ucfirst(str_replace('_', ' ', $email['email_type'])) ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <?= ucfirst(str_replace('_', ' ', $email['recipient_type'])) ?>
                                                    </td>
                                                    <td class="text-center">
                                                        <span class="label label-default arrowed-in-right">
                                                            <?= $email['recipient_count'] ?? 0 ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <?php
                                                                $statusColors = [
                                                                    'draft' => 'default',
                                                                    'scheduled' => 'warning',
                                                                    'sent' => 'success',
                                                                    'failed' => 'danger'
                                                                ];
                                                                $color = $statusColors[$email['status']] ?? 'default';
                                                                ?>
                                                        <span class="label label-<?= $color ?> arrowed">
                                                            <?= ucfirst($email['status']) ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <?php if ($email['sent_at']): ?>
                                                        <?= date('M d, Y H:i', strtotime($email['sent_at'])) ?>
                                                        <?php elseif ($email['scheduled_at']): ?>
                                                        <i class="fa fa-clock-o orange"></i>
                                                        <?= date('M d, Y H:i', strtotime($email['scheduled_at'])) ?>
                                                        <?php else: ?>
                                                        <span class="grey">Not scheduled</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php if ($email['sent_by_user']): ?>
                                                        <i class="fa fa-user-o"></i>
                                                        <?= htmlspecialchars($email['sent_by_user']) ?>
                                                        <?php else: ?>
                                                        <span class="grey">-</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?= date('M d, Y', strtotime($email['created_at'])) ?></td>
                                                    <td class="text-center">
                                                        <div class="action-buttons">
                                                            <?php if ($permissions['can_edit']): ?>
                                                            <a class="blue" href="javascript:void(0)"
                                                                onclick="showEditEmailModal(<?= $email['email_id'] ?>)"
                                                                title="Edit">
                                                                <i class="ace-icon fa fa-pencil bigger-130"></i>
                                                            </a>
                                                            <?php endif; ?>
                                                            <?php if ($email['status'] == 'draft' && $permissions['can_edit']): ?>
                                                            <a class="green" href="javascript:void(0)"
                                                                onclick="sendEmail(<?= $email['email_id'] ?>)"
                                                                title="Send Now">
                                                                <i class="ace-icon fa fa-paper-plane bigger-130"></i>
                                                            </a>
                                                            <?php endif; ?>
                                                            <?php if ($permissions['can_delete']): ?>
                                                            <a class="red" href="javascript:void(0)"
                                                                onclick="deleteEmail(<?= $email['email_id'] ?>)"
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
// Get users data
var usersData = JSON.parse($('#users-data').text() || '[]');

function showAddEmailModal() {
    Swal.fire({
        title: '<i class="fa fa-envelope"></i> Compose New Email',
        html: `
            <div style="text-align: left; padding: 5px;">
                <!-- Email Information Block -->
                <div style=" border-radius: 8px; padding: 12px; margin-bottom: 10px; ">
                    <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #007bff;">
                        <i class="fa fa-info-circle" style="color: #007bff; margin-right: 8px; font-size: 14px;"></i>
                        <h6 style="margin: 0; color: #007bff; font-weight: 600; font-size: 13px;">Email Information</h6>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Subject <span style="color: red;">*</span></label>
                            <input type="text" id="subject" class="form-control input-sm" required>
                        </div>
                    </div>
                </div>

                <!-- Email Type & Recipients Block -->
                <div style=" border-radius: 8px; padding: 12px; margin-bottom: 10px;">
                    <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #28a745;">
                        <i class="fa fa-users" style="color: #28a745; margin-right: 8px; font-size: 14px;"></i>
                        <h6 style="margin: 0; color: #28a745; font-weight: 600; font-size: 13px;">Type & Recipients</h6>
                    </div>
                    <div class="row">
                        <div class="col-sm-4">
                            <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Email Type</label>
                            <select id="email_type" class="form-control input-sm">
                                <option value="campaign">Campaign</option>
                                <option value="newsletter">Newsletter</option>
                                <option value="notification">Notification</option>
                                <option value="promotional">Promotional</option>
                            </select>
                        </div>
                        <div class="col-sm-4">
                            <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Recipient Type</label>
                            <select id="recipient_type" class="form-control input-sm">
                                <option value="leads">Leads</option>
                                <option value="contacts">Contacts</option>
                                <option value="accounts">Accounts</option>
                                <option value="custom">Custom List</option>
                            </select>
                        </div>
                        <div class="col-sm-4">
                            <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Status</label>
                            <select id="status" class="form-control input-sm">
                                <option value="draft" selected>Draft</option>
                                <option value="scheduled">Scheduled</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Email Content Block -->
                <div style="  border-radius: 8px; padding: 12px; margin-bottom: 10px; ">
                    <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #ffc107;">
                        <i class="fa fa-file-text" style="color: #ffc107; margin-right: 8px; font-size: 14px;"></i>
                        <h6 style="margin: 0; color: #ffc107; font-weight: 600; font-size: 13px;">Email Content</h6>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Email Body</label>
                            <textarea id="email_body" class="form-control input-sm" rows="4" placeholder="Enter email content..."></textarea>
                        </div>
                    </div>
                </div>

                <!-- Schedule Information Block -->
                <div style=" border-radius: 8px; padding: 12px;">
                    <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #17a2b8;">
                        <i class="fa fa-clock-o" style="color: #17a2b8; margin-right: 8px; font-size: 14px;"></i>
                        <h6 style="margin: 0; color: #17a2b8; font-weight: 600; font-size: 13px;">Schedule (Optional)</h6>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Schedule Send Time</label>
                            <input type="datetime-local" id="scheduled_at" class="form-control input-sm">
                            <small class="grey">Leave empty to save as draft</small>
                        </div>
                    </div>
                </div>
            </div>
        `,
        width: '1200px',
        showCancelButton: true,
        confirmButtonColor: '#5cb85c',
        cancelButtonColor: '#d33',
        confirmButtonText: '<i class="fa fa-save"></i> Save Email',
        cancelButtonText: '<i class="fa fa-times"></i> Cancel',
        preConfirm: () => {
            const subject = document.getElementById('subject').value;
            if (!subject) {
                Swal.showValidationMessage('Subject is required');
                return false;
            }
            return {
                subject: subject,
                email_body: document.getElementById('email_body').value,
                email_type: document.getElementById('email_type').value,
                recipient_type: document.getElementById('recipient_type').value,
                status: document.getElementById('status').value,
                scheduled_at: document.getElementById('scheduled_at').value,
            };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            saveEmail(result.value);
        }
    });
}

function saveEmail(data) {
    Swal.fire({
        title: 'Saving...',
        text: 'Creating new email',
        allowOutsideClick: false,
        showConfirmButton: false,
        willOpen: () => {
            Swal.showLoading();
        }
    });

    $.ajax({
        url: 'index.php?r=crm/save-email',
        type: 'POST',
        data: {
            ...data,
            _csrf: '<?= Yii::$app->request->getCsrfToken() ?>'
        },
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
                text: 'Failed to save email'
            });
        }
    });
}

function showEditEmailModal(emailId) {
    // Show loading
    Swal.fire({
        title: 'Loading...',
        text: 'Fetching email details',
        allowOutsideClick: false,
        showConfirmButton: false,
        willOpen: () => {
            Swal.showLoading();
        }
    });

    // Get email data
    $.ajax({
        url: 'index.php?r=crm/get-email',
        type: 'GET',
        data: {
            id: emailId
        },
        success: function(emailResponse) {
            if (!emailResponse.success) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Email not found'
                });
                return;
            }

            var data = emailResponse.data;

            Swal.fire({
                title: '<i class="fa fa-edit"></i> Edit Email',
                html: `
                    <div style="text-align: left; padding: 5px;">
                        <!-- Email Information Block -->
                        <div style="border-radius: 8px; padding: 12px; margin-bottom: 10px; ">
                            <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #007bff;">
                                <i class="fa fa-info-circle" style="color: #007bff; margin-right: 8px; font-size: 14px;"></i>
                                <h6 style="margin: 0; color: #007bff; font-weight: 600; font-size: 13px;">Email Information</h6>
                            </div>
                            <div class="row">
                                <div class="col-sm-12">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Subject <span style="color: red;">*</span></label>
                                    <input type="text" id="edit_subject" class="form-control input-sm" value="${data.subject || ''}" required>
                                </div>
                            </div>
                        </div>

                        <!-- Email Type & Recipients Block -->
                        <div style="border-radius: 8px; padding: 12px; margin-bottom: 10px;">
                            <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #28a745;">
                                <i class="fa fa-users" style="color: #28a745; margin-right: 8px; font-size: 14px;"></i>
                                <h6 style="margin: 0; color: #28a745; font-weight: 600; font-size: 13px;">Type & Recipients</h6>
                            </div>
                            <div class="row">
                                <div class="col-sm-4">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Email Type</label>
                                    <select id="edit_email_type" class="form-control input-sm">
                                        <option value="campaign" ${data.email_type === 'campaign' ? 'selected' : ''}>Campaign</option>
                                        <option value="newsletter" ${data.email_type === 'newsletter' ? 'selected' : ''}>Newsletter</option>
                                        <option value="notification" ${data.email_type === 'notification' ? 'selected' : ''}>Notification</option>
                                        <option value="promotional" ${data.email_type === 'promotional' ? 'selected' : ''}>Promotional</option>
                                    </select>
                                </div>
                                <div class="col-sm-4">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Recipient Type</label>
                                    <select id="edit_recipient_type" class="form-control input-sm">
                                        <option value="leads" ${data.recipient_type === 'leads' ? 'selected' : ''}>Leads</option>
                                        <option value="contacts" ${data.recipient_type === 'contacts' ? 'selected' : ''}>Contacts</option>
                                        <option value="accounts" ${data.recipient_type === 'accounts' ? 'selected' : ''}>Accounts</option>
                                        <option value="custom" ${data.recipient_type === 'custom' ? 'selected' : ''}>Custom List</option>
                                    </select>
                                </div>
                                <div class="col-sm-4">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Status</label>
                                    <select id="edit_status" class="form-control input-sm">
                                        <option value="draft" ${data.status === 'draft' ? 'selected' : ''}>Draft</option>
                                        <option value="scheduled" ${data.status === 'scheduled' ? 'selected' : ''}>Scheduled</option>
                                        <option value="sent" ${data.status === 'sent' ? 'selected' : ''}>Sent</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Email Content Block -->
                        <div style=" border-radius: 8px; padding: 12px; margin-bottom: 10px;">
                            <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #ffc107;">
                                <i class="fa fa-file-text" style="color: #ffc107; margin-right: 8px; font-size: 14px;"></i>
                                <h6 style="margin: 0; color: #ffc107; font-weight: 600; font-size: 13px;">Email Content</h6>
                            </div>
                            <div class="row">
                                <div class="col-sm-12">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Email Body</label>
                                    <textarea id="edit_email_body" class="form-control input-sm" rows="4">${data.email_body || ''}</textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Schedule Information Block -->
                        <div style=" border-radius: 8px; padding: 12px;">
                            <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #17a2b8;">
                                <i class="fa fa-clock-o" style="color: #17a2b8; margin-right: 8px; font-size: 14px;"></i>
                                <h6 style="margin: 0; color: #17a2b8; font-weight: 600; font-size: 13px;">Schedule (Optional)</h6>
                            </div>
                            <div class="row">
                                <div class="col-sm-12">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Schedule Send Time</label>
                                    <input type="datetime-local" id="edit_scheduled_at" class="form-control input-sm" value="${data.scheduled_at || ''}">
                                </div>
                            </div>
                        </div>
                    </div>
                `,
                width: '1200px',
                showCancelButton: true,
                confirmButtonColor: '#5cb85c',
                cancelButtonColor: '#d33',
                confirmButtonText: '<i class="fa fa-save"></i> Update Email',
                cancelButtonText: '<i class="fa fa-times"></i> Cancel',
                preConfirm: () => {
                    const subject = document.getElementById('edit_subject').value;
                    if (!subject) {
                        Swal.showValidationMessage('Subject is required');
                        return false;
                    }
                    return {
                        email_id: emailId,
                        subject: subject,
                        email_body: document.getElementById('edit_email_body').value,
                        email_type: document.getElementById('edit_email_type').value,
                        recipient_type: document.getElementById('edit_recipient_type').value,
                        status: document.getElementById('edit_status').value,
                        scheduled_at: document.getElementById('edit_scheduled_at').value,
                    };
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    updateEmail(result.value);
                }
            });
        },
        error: function() {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Failed to load email data'
            });
        }
    });
}

function updateEmail(data) {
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
        url: 'index.php?r=crm/update-email',
        type: 'POST',
        data: {
            ...data,
            _csrf: '<?= Yii::$app->request->getCsrfToken() ?>'
        },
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
                text: 'Failed to update email'
            });
        }
    });
}

function sendEmail(id) {
    Swal.fire({
        title: 'Send Email?',
        text: 'Are you sure you want to send this email now?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#d33',
        confirmButtonText: '<i class="fa fa-paper-plane"></i> Yes, send it!',
        cancelButtonText: '<i class="fa fa-times"></i> Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            showSpinner();
            $.ajax({
                url: 'index.php?r=crm/send-email',
                type: 'POST',
                data: {
                    email_id: id,
                    _csrf: '<?= Yii::$app->request->getCsrfToken() ?>'
                },
                success: function(response) {
                    hideSpinner();
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Sent!',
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
                        text: 'Failed to send email'
                    });
                }
            });
        }
    });
}

function submitForm() {
    var form = document.getElementById('searchForm');

    $.ajax({
        type: "POST",
        url: 'index.php?r=crm/emails',
        data: $(form).serialize(),
        success: function(data) {
            var $response = $('<div>').html(data);
            var tableBody = $response.find('#emails_body').html();
            var pagination = $response.find('.pagination-container').html();
            var totalCount = $response.find('#total-count').text();

            hideSpinner();

            if (tableBody) {
                $('#emails_body').html(tableBody);

                if (pagination) {
                    $('.pagination-container').html(pagination);
                } else {
                    $('.pagination-container').html('');
                }

                if (totalCount) {
                    $('#total-count').text(totalCount);
                }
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
                text: 'Failed to load emails'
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
    document.getElementById('status_select').value = '';
    document.getElementById('type_select').value = '';
    window.location.href = 'index.php?r=crm/emails';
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
            var tableBody = $response.find('#emails_body').html();
            var pagination = $response.find('.pagination-container').html();

            hideSpinner();

            if (tableBody) {
                $('#emails_body').html(tableBody);

                if (pagination) {
                    $('.pagination-container').html(pagination);
                }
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

function deleteEmail(id) {
    Swal.fire({
        title: 'Delete Email?',
        text: 'Are you sure you want to delete this email? This action cannot be undone.',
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
                url: 'index.php?r=crm/delete-email',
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
                        text: 'Failed to delete email'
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
</script>