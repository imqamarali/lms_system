<?php

use yii\widgets\LinkPager;

// Calculate statistics
$totalContacts = count($contacts);
$typeStats = [];
$accountContacts = 0;

foreach ($contacts as $contact) {
    // Type count
    $typeStats[$contact['contact_type']] = ($typeStats[$contact['contact_type']] ?? 0) + 1;
    // Contacts with accounts
    if ($contact['account_id']) {
        $accountContacts++;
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
                <li class="active">Contacts</li>
            </ul>

            <div class="nav-search" id="nav-search">
                <?php if ($permissions['can_add']): ?>
                <span class="input-icon">
                    <button type="button" class="btn btn-primary btn-sm" onclick="showAddContactModal()">
                        <span class="ace-icon fa fa-plus icon-on-right bigger-110"></span>
                        Add New Contact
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
                                <i class="ace-icon fa fa-address-book green"></i>
                                Total Contacts
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="green"><?= $totalContacts ?></h3>
                                <small class="grey">Active contacts</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h5 class="widget-title">
                                <i class="ace-icon fa fa-users blue"></i>
                                Customers
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="blue"><?= $typeStats['customer'] ?? 0 ?></h3>
                                <small class="grey">Customer contacts</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h5 class="widget-title">
                                <i class="ace-icon fa fa-building orange"></i>
                                With Accounts
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="orange"><?= $accountContacts ?></h3>
                                <small class="grey">Linked to companies</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h5 class="widget-title">
                                <i class="ace-icon fa fa-handshake-o purple"></i>
                                Partners
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="purple"><?= $typeStats['partner'] ?? 0 ?></h3>
                                <small class="grey">Partnership contacts</small>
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
                                placeholder="Name, email, account..." value="<?= htmlspecialchars($search) ?>" />
                        </div>
                        <div class="col-sm-2">
                            <label>Contact Type</label>
                            <select class="form-control" name="type" id="type_select">
                                <option value="">All Types</option>
                                <option value="customer" <?= $type === 'customer' ? 'selected' : '' ?>>Customer</option>
                                <option value="prospect" <?= $type === 'prospect' ? 'selected' : '' ?>>Prospect</option>
                                <option value="partner" <?= $type === 'partner' ? 'selected' : '' ?>>Partner</option>
                                <option value="vendor" <?= $type === 'vendor' ? 'selected' : '' ?>>Vendor</option>
                                <option value="other" <?= $type === 'other' ? 'selected' : '' ?>>Other</option>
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

            <!-- Contacts Table -->
            <div class="row">
                <div class="col-xs-12">
                    <div style="position: relative;">

                        <!-- Table Overlay with Spinner -->
                        <div id="table-spinner"
                            style="display: none; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(255, 255, 255, 0.8); z-index: 10; text-align: center; padding-top: 150px;">
                            <i class="ace-icon fa fa-spinner fa-spin green" style="font-size: 48px;"></i>
                            <p style="margin-top: 15px; color: #51cf66; font-weight: 600;">Loading contacts...</p>
                        </div>

                        <div class="widget-box">
                            <div class="widget-header">
                                <h4 class="widget-title">
                                    <i class="ace-icon fa fa-address-book"></i>
                                    Contacts Management
                                </h4>
                                <span class="widget-toolbar">
                                    <span class="label label-success arrowed-in-right" id="total-count">
                                        Total: <?= $totalContacts ?>
                                    </span>
                                </span>
                            </div>

                            <div class="widget-body">
                                <div class="widget-main">
                                    <div class="table-responsive">
                                        <table id="contacts-table"
                                            class="table table-striped table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Contact Code</th>
                                                    <th>Name</th>
                                                    <th>Account</th>
                                                    <th>Contact Info</th>
                                                    <th>Job Title</th>
                                                    <th>Type</th>
                                                    <th>Status</th>
                                                    <th>Assigned To</th>
                                                    <th>Created</th>
                                                    <th class="text-center">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody id="contacts_body">
                                                <?php if (empty($contacts)): ?>
                                                <tr>
                                                    <td colspan="10" class="text-center">
                                                        <i class="fa fa-info-circle"></i> No contacts found.
                                                        <?php if ($permissions['can_add']): ?>
                                                        <a href="javascript:void(0);"
                                                            onclick="showAddContactModal()">Add your first contact</a>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                                <?php else: ?>
                                                <?php foreach ($contacts as $contact): ?>
                                                <tr>
                                                    <td>
                                                        <strong
                                                            class="green"><?= htmlspecialchars($contact['contact_code']) ?></strong>
                                                    </td>
                                                    <td>
                                                        <strong><?= htmlspecialchars($contact['first_name'] . ' ' . ($contact['last_name'] ?? '')) ?></strong>
                                                        <?php if ($contact['department']): ?>
                                                        <br><small
                                                            class="grey"><?= htmlspecialchars($contact['department']) ?></small>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php if ($contact['account_name']): ?>
                                                        <i class="fa fa-building blue"></i>
                                                        <?= htmlspecialchars($contact['account_name']) ?>
                                                        <?php else: ?>
                                                        <span class="grey">No account</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php if ($contact['email']): ?>
                                                        <i class="fa fa-envelope"></i>
                                                        <?= htmlspecialchars($contact['email']) ?><br>
                                                        <?php endif; ?>
                                                        <?php if ($contact['phone']): ?>
                                                        <i class="fa fa-phone"></i>
                                                        <?= htmlspecialchars($contact['phone']) ?>
                                                        <?php endif; ?>
                                                        <?php if ($contact['mobile']): ?>
                                                        <br><i class="fa fa-mobile"></i>
                                                        <?= htmlspecialchars($contact['mobile']) ?>
                                                        <?php endif; ?>
                                                        <?php if (!$contact['email'] && !$contact['phone'] && !$contact['mobile']): ?>
                                                        <span class="grey">-</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php if ($contact['job_title']): ?>
                                                        <?= htmlspecialchars($contact['job_title']) ?>
                                                        <?php else: ?>
                                                        <span class="grey">-</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php
                                                                $typeColors = [
                                                                    'customer' => 'success',
                                                                    'prospect' => 'info',
                                                                    'partner' => 'purple',
                                                                    'vendor' => 'warning',
                                                                    'other' => 'default'
                                                                ];
                                                                $color = $typeColors[$contact['contact_type']] ?? 'default';
                                                                ?>
                                                        <span class="label label-<?= $color ?> arrowed-in">
                                                            <?= ucfirst($contact['contact_type']) ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <?php
                                                                $statusColors = [
                                                                    'active' => 'success',
                                                                    'inactive' => 'warning',
                                                                    'lost' => 'danger'
                                                                ];
                                                                $sColor = $statusColors[$contact['contact_status']] ?? 'default';
                                                                ?>
                                                        <span class="label label-<?= $sColor ?> arrowed">
                                                            <?= ucfirst($contact['contact_status']) ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <?php if ($contact['assigned_user']): ?>
                                                        <i class="fa fa-user-o"></i>
                                                        <?= htmlspecialchars($contact['assigned_user']) ?>
                                                        <?php else: ?>
                                                        <span class="grey">Unassigned</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?= date('M d, Y', strtotime($contact['created_at'])) ?></td>
                                                    <td class="text-center">
                                                        <div class="action-buttons">
                                                            <?php if ($permissions['can_edit']): ?>
                                                            <a class="green" href="javascript:void(0)"
                                                                onclick="showEditContactModal(<?= $contact['contact_id'] ?>)"
                                                                title="Edit">
                                                                <i class="ace-icon fa fa-pencil bigger-130"></i>
                                                            </a>
                                                            <?php endif; ?>
                                                            <?php if ($permissions['can_delete']): ?>
                                                            <a class="red" href="javascript:void(0)"
                                                                onclick="deleteContact(<?= $contact['contact_id'] ?>)"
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
        url: 'index.php?r=crm/contacts',
        data: $(form).serialize(),
        success: function(data) {
            var $response = $('<div>').html(data);
            var tableBody = $response.find('#contacts_body').html();
            var pagination = $response.find('.pagination-container').html();
            var totalCount = $response.find('#total-count').text();

            hideSpinner();

            if (tableBody) {
                $('#contacts_body').html(tableBody);

                // Update pagination if exists
                if (pagination) {
                    $('.pagination-container').html(pagination);
                } else {
                    $('.pagination-container').html('');
                }

                // Update total count
                if (totalCount) {
                    $('#total-count').text(totalCount);
                }

                // Scroll to top of table
                $('html, body').animate({
                    scrollTop: $("#contacts-table").offset().top - 100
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
                text: 'Failed to load contacts'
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
    window.location.href = 'index.php?r=crm/contacts';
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
            var tableBody = $response.find('#contacts_body').html();
            var pagination = $response.find('.pagination-container').html();

            hideSpinner();

            if (tableBody) {
                $('#contacts_body').html(tableBody);

                if (pagination) {
                    $('.pagination-container').html(pagination);
                }

                // Scroll to top of table
                $('html, body').animate({
                    scrollTop: $("#contacts-table").offset().top - 100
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

function deleteContact(id) {
    Swal.fire({
        title: 'Delete Contact?',
        text: 'Are you sure you want to delete this contact? This action cannot be undone.',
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
                url: 'index.php?r=crm/delete-contact',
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
                        text: 'Failed to delete contact'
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
var accountsData = <?= json_encode($accounts) ?>;

// Show Add Contact Modal
function showAddContactModal() {
    // Build users options
    var usersOptions = '<option value="">-- Select User --</option>';
    usersData.forEach(function(user) {
        usersOptions += `<option value="${user.id}">${user.name}</option>`;
    });

    // Build accounts options
    var accountsOptions = '<option value="">-- Select Account --</option>';
    accountsData.forEach(function(account) {
        accountsOptions += `<option value="${account.account_id}">${account.account_name}</option>`;
    });

    Swal.fire({
        title: '<i class="fa fa-user-plus"></i> Add New Contact',
        html: `
                <div style="text-align: left; padding: 5px;">
                    <!-- Basic Information Block -->
                    <div style="border-radius: 8px; padding: 12px; margin-bottom: 10px;">
                        <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #007bff;">
                            <i class="fa fa-user" style="color: #007bff; margin-right: 8px; font-size: 14px;"></i>
                            <h6 style="margin: 0; color: #007bff; font-weight: 600; font-size: 13px;">Basic Information</h6>
                        </div>
                        <div class="row">
                            <div class="col-sm-3">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">First Name <span style="color: red;">*</span></label>
                                <input type="text" id="first_name" class="form-control input-sm" required>
                            </div>
                            <div class="col-sm-3">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Last Name</label>
                                <input type="text" id="last_name" class="form-control input-sm">
                            </div>
                            <div class="col-sm-3">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Email</label>
                                <input type="email" id="email" class="form-control input-sm">
                            </div>
                            <div class="col-sm-3">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Phone</label>
                                <input type="text" id="phone" class="form-control input-sm">
                            </div>
                        </div>
                    </div>

                    <!-- Company Information Block -->
                    <div style="border-radius: 8px; padding: 12px; margin-bottom: 10px;">
                        <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #28a745;">
                            <i class="fa fa-building" style="color: #28a745; margin-right: 8px; font-size: 14px;"></i>
                            <h6 style="margin: 0; color: #28a745; font-weight: 600; font-size: 13px;">Company Information</h6>
                        </div>
                        <div class="row">
                            <div class="col-sm-4">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Account</label>
                                <select id="account_id" class="form-control input-sm">
                                    ${accountsOptions}
                                </select>
                            </div>
                            <div class="col-sm-4">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Job Title</label>
                                <input type="text" id="job_title" class="form-control input-sm">
                            </div>
                            <div class="col-sm-4">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Department</label>
                                <input type="text" id="department" class="form-control input-sm">
                            </div>
                        </div>
                    </div>

                    <!-- Contact Information Block -->
                    <div style="border-radius: 8px; padding: 12px; margin-bottom: 10px;">
                        <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #ffc107;">
                            <i class="fa fa-phone" style="color: #ffc107; margin-right: 8px; font-size: 14px;"></i>
                            <h6 style="margin: 0; color: #ffc107; font-weight: 600; font-size: 13px;">Contact Details</h6>
                        </div>
                        <div class="row">
                            <div class="col-sm-3">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Mobile</label>
                                <input type="text" id="mobile" class="form-control input-sm">
                            </div>
                            <div class="col-sm-3">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Contact Type</label>
                                <select id="contact_type" class="form-control input-sm">
                                    <option value="customer">Customer</option>
                                    <option value="prospect">Prospect</option>
                                    <option value="partner">Partner</option>
                                    <option value="vendor">Vendor</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div class="col-sm-3">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Status</label>
                                <select id="contact_status" class="form-control input-sm">
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                    <option value="lost">Lost</option>
                                </select>
                            </div>
                            <div class="col-sm-3">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Assigned To</label>
                                <select id="assigned_to" class="form-control input-sm">
                                    ${usersOptions}
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Address Information Block -->
                    <div style="border-radius: 8px; padding: 12px; margin-bottom: 10px;">
                        <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #dc3545;">
                            <i class="fa fa-map-marker" style="color: #dc3545; margin-right: 8px; font-size: 14px;"></i>
                            <h6 style="margin: 0; color: #dc3545; font-weight: 600; font-size: 13px;">Address Information</h6>
                        </div>
                        <div class="row">
                            <div class="col-sm-3">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">City</label>
                                <input type="text" id="city" class="form-control input-sm">
                            </div>
                            <div class="col-sm-3">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">State</label>
                                <input type="text" id="state" class="form-control input-sm">
                            </div>
                            <div class="col-sm-3">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Country</label>
                                <input type="text" id="country" class="form-control input-sm">
                            </div>
                            <div class="col-sm-3">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Zip Code</label>
                                <input type="text" id="zip_code" class="form-control input-sm">
                            </div>
                        </div>
                    </div>

                    <!-- Additional Information Block -->
                    <div style="border-radius: 8px; padding: 12px;">
                        <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #17a2b8;">
                            <i class="fa fa-file-text" style="color: #17a2b8; margin-right: 8px; font-size: 14px;"></i>
                            <h6 style="margin: 0; color: #17a2b8; font-weight: 600; font-size: 13px;">Additional Information</h6>
                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Description</label>
                                <textarea id="description" class="form-control input-sm" rows="2"></textarea>
                            </div>
                            <div class="col-sm-6">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Notes</label>
                                <textarea id="notes" class="form-control input-sm" rows="2"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            `,
        width: '1200px',
        showCancelButton: true,
        confirmButtonColor: '#5cb85c',
        cancelButtonColor: '#d33',
        confirmButtonText: '<i class="fa fa-save"></i> Save Contact',
        cancelButtonText: '<i class="fa fa-times"></i> Cancel',
        preConfirm: () => {
            const first_name = document.getElementById('first_name').value;
            if (!first_name) {
                Swal.showValidationMessage('First Name is required');
                return false;
            }
            return {
                first_name: first_name,
                last_name: document.getElementById('last_name').value,
                email: document.getElementById('email').value,
                phone: document.getElementById('phone').value,
                mobile: document.getElementById('mobile').value,
                job_title: document.getElementById('job_title').value,
                department: document.getElementById('department').value,
                account_id: document.getElementById('account_id').value,
                contact_type: document.getElementById('contact_type').value,
                contact_status: document.getElementById('contact_status').value,
                assigned_to: document.getElementById('assigned_to').value,
                city: document.getElementById('city').value,
                state: document.getElementById('state').value,
                country: document.getElementById('country').value,
                zip_code: document.getElementById('zip_code').value,
                description: document.getElementById('description').value,
                notes: document.getElementById('notes').value,
                _csrf: '<?= Yii::$app->request->getCsrfToken() ?>'
            };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            saveContact(result.value);
        }
    });
}

// Save contact via AJAX
function saveContact(data) {
    Swal.fire({
        title: 'Saving...',
        text: 'Creating new contact',
        allowOutsideClick: false,
        showConfirmButton: false,
        willOpen: () => {
            Swal.showLoading();
        }
    });

    $.ajax({
        url: 'index.php?r=crm/save-contact',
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
                text: 'Failed to create contact'
            });
        }
    });
}

// Show Edit Contact Modal
function showEditContactModal(contactId) {
    // Show loading
    Swal.fire({
        title: 'Loading...',
        text: 'Fetching contact details',
        allowOutsideClick: false,
        showConfirmButton: false,
        willOpen: () => {
            Swal.showLoading();
        }
    });

    // Get contact data
    $.ajax({
        url: 'index.php?r=crm/get-contact',
        type: 'GET',
        data: {
            id: contactId
        },
        success: function(contact) {
            if (!contact.success) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Contact not found'
                });
                return;
            }

            var data = contact.data;

            // Build users options
            var usersOptions = '<option value="">-- Select User --</option>';
            usersData.forEach(function(user) {
                var selected = user.id == data.assigned_to ? 'selected' : '';
                usersOptions += `<option value="${user.id}" ${selected}>${user.name}</option>`;
            });

            // Build accounts options
            var accountsOptions = '<option value="">-- Select Account --</option>';
            accountsData.forEach(function(account) {
                var selected = account.account_id == data.account_id ? 'selected' : '';
                accountsOptions +=
                    `<option value="${account.account_id}" ${selected}>${account.account_name}</option>`;
            });

            Swal.fire({
                title: '<i class="fa fa-edit"></i> Edit Contact - ' + data.contact_code,
                html: `
                        <div style="text-align: left; padding: 5px;">
                            <!-- Basic Information Block -->
                            <div style="border-radius: 8px; padding: 12px; margin-bottom: 10px;">
                                <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #007bff;">
                                    <i class="fa fa-user" style="color: #007bff; margin-right: 8px; font-size: 14px;"></i>
                                    <h6 style="margin: 0; color: #007bff; font-weight: 600; font-size: 13px;">Basic Information</h6>
                                </div>
                                <div class="row">
                                    <div class="col-sm-3">
                                        <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">First Name <span style="color: red;">*</span></label>
                                        <input type="text" id="edit_first_name" class="form-control input-sm" value="${data.first_name || ''}" required>
                                    </div>
                                    <div class="col-sm-3">
                                        <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Last Name</label>
                                        <input type="text" id="edit_last_name" class="form-control input-sm" value="${data.last_name || ''}">
                                    </div>
                                    <div class="col-sm-3">
                                        <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Email</label>
                                        <input type="email" id="edit_email" class="form-control input-sm" value="${data.email || ''}">
                                    </div>
                                    <div class="col-sm-3">
                                        <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Phone</label>
                                        <input type="text" id="edit_phone" class="form-control input-sm" value="${data.phone || ''}">
                                    </div>
                                </div>
                            </div>

                            <!-- Company Information Block -->
                            <div style="border-radius: 8px; padding: 12px; margin-bottom: 10px;">
                                <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #28a745;">
                                    <i class="fa fa-building" style="color: #28a745; margin-right: 8px; font-size: 14px;"></i>
                                    <h6 style="margin: 0; color: #28a745; font-weight: 600; font-size: 13px;">Company Information</h6>
                                </div>
                                <div class="row">
                                    <div class="col-sm-4">
                                        <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Account</label>
                                        <select id="edit_account_id" class="form-control input-sm">
                                            ${accountsOptions}
                                        </select>
                                    </div>
                                    <div class="col-sm-4">
                                        <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Job Title</label>
                                        <input type="text" id="edit_job_title" class="form-control input-sm" value="${data.job_title || ''}">
                                    </div>
                                    <div class="col-sm-4">
                                        <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Department</label>
                                        <input type="text" id="edit_department" class="form-control input-sm" value="${data.department || ''}">
                                    </div>
                                </div>
                            </div>

                            <!-- Contact Information Block -->
                            <div style="border-radius: 8px; padding: 12px; margin-bottom: 10px;">
                                <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #ffc107;">
                                    <i class="fa fa-phone" style="color: #ffc107; margin-right: 8px; font-size: 14px;"></i>
                                    <h6 style="margin: 0; color: #ffc107; font-weight: 600; font-size: 13px;">Contact Details</h6>
                                </div>
                                <div class="row">
                                    <div class="col-sm-3">
                                        <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Mobile</label>
                                        <input type="text" id="edit_mobile" class="form-control input-sm" value="${data.mobile || ''}">
                                    </div>
                                    <div class="col-sm-3">
                                        <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Contact Type</label>
                                        <select id="edit_contact_type" class="form-control input-sm">
                                            <option value="customer" ${data.contact_type === 'customer' ? 'selected' : ''}>Customer</option>
                                            <option value="prospect" ${data.contact_type === 'prospect' ? 'selected' : ''}>Prospect</option>
                                            <option value="partner" ${data.contact_type === 'partner' ? 'selected' : ''}>Partner</option>
                                            <option value="vendor" ${data.contact_type === 'vendor' ? 'selected' : ''}>Vendor</option>
                                            <option value="other" ${data.contact_type === 'other' ? 'selected' : ''}>Other</option>
                                        </select>
                                    </div>
                                    <div class="col-sm-3">
                                        <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Status</label>
                                        <select id="edit_contact_status" class="form-control input-sm">
                                            <option value="active" ${data.contact_status === 'active' ? 'selected' : ''}>Active</option>
                                            <option value="inactive" ${data.contact_status === 'inactive' ? 'selected' : ''}>Inactive</option>
                                            <option value="lost" ${data.contact_status === 'lost' ? 'selected' : ''}>Lost</option>
                                        </select>
                                    </div>
                                    <div class="col-sm-3">
                                        <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Assigned To</label>
                                        <select id="edit_assigned_to" class="form-control input-sm">
                                            ${usersOptions}
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Address Information Block -->
                            <div style="border-radius: 8px; padding: 12px; margin-bottom: 10px;">
                                <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #dc3545;">
                                    <i class="fa fa-map-marker" style="color: #dc3545; margin-right: 8px; font-size: 14px;"></i>
                                    <h6 style="margin: 0; color: #dc3545; font-weight: 600; font-size: 13px;">Address Information</h6>
                                </div>
                                <div class="row">
                                    <div class="col-sm-3">
                                        <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">City</label>
                                        <input type="text" id="edit_city" class="form-control input-sm" value="${data.city || ''}">
                                    </div>
                                    <div class="col-sm-3">
                                        <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">State</label>
                                        <input type="text" id="edit_state" class="form-control input-sm" value="${data.state || ''}">
                                    </div>
                                    <div class="col-sm-3">
                                        <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Country</label>
                                        <input type="text" id="edit_country" class="form-control input-sm" value="${data.country || ''}">
                                    </div>
                                    <div class="col-sm-3">
                                        <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Zip Code</label>
                                        <input type="text" id="edit_zip_code" class="form-control input-sm" value="${data.zip_code || ''}">
                                    </div>
                                </div>
                            </div>

                            <!-- Additional Information Block -->
                            <div style="border-radius: 8px; padding: 12px;">
                                <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #17a2b8;">
                                    <i class="fa fa-file-text" style="color: #17a2b8; margin-right: 8px; font-size: 14px;"></i>
                                    <h6 style="margin: 0; color: #17a2b8; font-weight: 600; font-size: 13px;">Additional Information</h6>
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
                confirmButtonText: '<i class="fa fa-save"></i> Update Contact',
                cancelButtonText: '<i class="fa fa-times"></i> Cancel',
                preConfirm: () => {
                    const first_name = document.getElementById('edit_first_name').value;
                    if (!first_name) {
                        Swal.showValidationMessage('First Name is required');
                        return false;
                    }
                    return {
                        contact_id: data.contact_id,
                        first_name: first_name,
                        last_name: document.getElementById('edit_last_name').value,
                        email: document.getElementById('edit_email').value,
                        phone: document.getElementById('edit_phone').value,
                        mobile: document.getElementById('edit_mobile').value,
                        job_title: document.getElementById('edit_job_title').value,
                        department: document.getElementById('edit_department').value,
                        account_id: document.getElementById('edit_account_id').value,
                        contact_type: document.getElementById('edit_contact_type').value,
                        contact_status: document.getElementById('edit_contact_status').value,
                        assigned_to: document.getElementById('edit_assigned_to').value,
                        city: document.getElementById('edit_city').value,
                        state: document.getElementById('edit_state').value,
                        country: document.getElementById('edit_country').value,
                        zip_code: document.getElementById('edit_zip_code').value,
                        description: document.getElementById('edit_description').value,
                        notes: document.getElementById('edit_notes').value,
                        _csrf: '<?= Yii::$app->request->getCsrfToken() ?>'
                    };
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    updateContact(result.value);
                }
            });
        },
        error: function() {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Failed to load contact'
            });
        }
    });
}

// Update contact via AJAX
function updateContact(data) {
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
        url: 'index.php?r=crm/update-contact',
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
                text: 'Failed to update contact'
            });
        }
    });
}
</script>