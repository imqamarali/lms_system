<?php

use yii\widgets\LinkPager;

// Calculate statistics
$totalAccounts = count($accounts);
$typeStats = [];
$totalRevenue = 0;
$contactCount = 0;

foreach ($accounts as $account) {
    // Type count
    $typeStats[$account['account_type']] = ($typeStats[$account['account_type']] ?? 0) + 1;
    // Total revenue
    if ($account['annual_revenue']) {
        $totalRevenue += $account['annual_revenue'];
    }
    // Total contacts
    $contactCount += $account['contacts_count'];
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
                <li class="active">Accounts</li>
            </ul>

            <div class="nav-search" id="nav-search">
                <?php if ($permissions['can_add']): ?>
                <span class="input-icon">
                    <button type="button" class="btn btn-primary btn-sm" onclick="showAddAccountModal()">
                        <span class="ace-icon fa fa-plus icon-on-right bigger-110"></span>
                        Add New Account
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
                                <i class="ace-icon fa fa-building green"></i>
                                Total Accounts
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="green"><?= $totalAccounts ?></h3>
                                <small class="grey">Active accounts</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h5 class="widget-title">
                                <i class="ace-icon fa fa-users blue"></i>
                                Total Contacts
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="blue"><?= $contactCount ?></h3>
                                <small class="grey">Linked contacts</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h5 class="widget-title">
                                <i class="ace-icon fa fa-dollar orange"></i>
                                Total Revenue
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="orange"><?= number_format($totalRevenue, 0) ?></h3>
                                <small class="grey">Annual revenue</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h5 class="widget-title">
                                <i class="ace-icon fa fa-star purple"></i>
                                Customers
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="purple"><?= $typeStats['customer'] ?? 0 ?></h3>
                                <small class="grey">Customer accounts</small>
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
                                placeholder="Account name, email, industry..."
                                value="<?= htmlspecialchars($search) ?>" />
                        </div>
                        <div class="col-sm-2">
                            <label>Account Type</label>
                            <select class="form-control" name="type" id="type_select">
                                <option value="">All Types</option>
                                <option value="customer" <?= $type === 'customer' ? 'selected' : '' ?>>Customer</option>
                                <option value="prospect" <?= $type === 'prospect' ? 'selected' : '' ?>>Prospect</option>
                                <option value="partner" <?= $type === 'partner' ? 'selected' : '' ?>>Partner</option>
                                <option value="competitor" <?= $type === 'competitor' ? 'selected' : '' ?>>Competitor
                                </option>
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

            <!-- Accounts Table -->
            <div class="row">
                <div class="col-xs-12">
                    <div style="position: relative;">

                        <!-- Table Overlay with Spinner -->
                        <div id="table-spinner"
                            style="display: none; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(255, 255, 255, 0.8); z-index: 10; text-align: center; padding-top: 150px;">
                            <i class="ace-icon fa fa-spinner fa-spin green" style="font-size: 48px;"></i>
                            <p style="margin-top: 15px; color: #51cf66; font-weight: 600;">Loading accounts...</p>
                        </div>

                        <div class="widget-box">
                            <div class="widget-header">
                                <h4 class="widget-title">
                                    <i class="ace-icon fa fa-building"></i>
                                    Accounts Management
                                </h4>
                                <span class="widget-toolbar">
                                    <span class="label label-success arrowed-in-right" id="total-count">
                                        Total: <?= $totalAccounts ?>
                                    </span>
                                </span>
                            </div>

                            <div class="widget-body">
                                <div class="widget-main">
                                    <div class="table-responsive">
                                        <table id="accounts-table"
                                            class="table table-striped table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Account Code</th>
                                                    <th>Account Name</th>
                                                    <th>Industry</th>
                                                    <th>Contact Info</th>
                                                    <th>Type</th>
                                                    <th>Status</th>
                                                    <th>Contacts</th>
                                                    <th>Assigned To</th>
                                                    <th>Created</th>
                                                    <th class="text-center">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody id="accounts_body">
                                                <?php if (empty($accounts)): ?>
                                                <tr>
                                                    <td colspan="10" class="text-center">
                                                        <i class="fa fa-info-circle"></i> No accounts found.
                                                        <?php if ($permissions['can_add']): ?>
                                                        <a href="javascript:void(0);"
                                                            onclick="showAddAccountModal()">Add your first account</a>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                                <?php else: ?>
                                                <?php foreach ($accounts as $account): ?>
                                                <tr>
                                                    <td>
                                                        <strong
                                                            class="green"><?= htmlspecialchars($account['account_code']) ?></strong>
                                                    </td>
                                                    <td>
                                                        <strong><?= htmlspecialchars($account['account_name']) ?></strong>
                                                        <?php if ($account['website']): ?>
                                                        <br><small class="grey">
                                                            <i class="fa fa-globe"></i>
                                                            <a href="<?= htmlspecialchars($account['website']) ?>"
                                                                target="_blank">
                                                                <?= htmlspecialchars($account['website']) ?>
                                                            </a>
                                                        </small>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php if ($account['industry']): ?>
                                                        <?= htmlspecialchars($account['industry']) ?>
                                                        <?php else: ?>
                                                        <span class="grey">-</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php if ($account['email']): ?>
                                                        <i class="fa fa-envelope"></i>
                                                        <?= htmlspecialchars($account['email']) ?><br>
                                                        <?php endif; ?>
                                                        <?php if ($account['phone']): ?>
                                                        <i class="fa fa-phone"></i>
                                                        <?= htmlspecialchars($account['phone']) ?>
                                                        <?php endif; ?>
                                                        <?php if (!$account['email'] && !$account['phone']): ?>
                                                        <span class="grey">-</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php
                                                                $typeColors = [
                                                                    'customer' => 'success',
                                                                    'prospect' => 'info',
                                                                    'partner' => 'purple',
                                                                    'competitor' => 'danger',
                                                                    'vendor' => 'warning',
                                                                    'other' => 'default'
                                                                ];
                                                                $color = $typeColors[$account['account_type']] ?? 'default';
                                                                ?>
                                                        <span class="label label-<?= $color ?> arrowed-in">
                                                            <?= ucfirst($account['account_type']) ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <?php
                                                                $statusColors = [
                                                                    'active' => 'success',
                                                                    'inactive' => 'warning',
                                                                    'lost' => 'danger'
                                                                ];
                                                                $sColor = $statusColors[$account['account_status']] ?? 'default';
                                                                ?>
                                                        <span class="label label-<?= $sColor ?> arrowed">
                                                            <?= ucfirst($account['account_status']) ?>
                                                        </span>
                                                    </td>
                                                    <td class="text-center">
                                                        <?php if ($account['contacts_count'] > 0): ?>
                                                        <span
                                                            class="badge badge-info"><?= $account['contacts_count'] ?></span>
                                                        <?php else: ?>
                                                        <span class="grey">0</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php if ($account['assigned_user']): ?>
                                                        <i class="fa fa-user-o"></i>
                                                        <?= htmlspecialchars($account['assigned_user']) ?>
                                                        <?php else: ?>
                                                        <span class="grey">Unassigned</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?= date('M d, Y', strtotime($account['created_at'])) ?></td>
                                                    <td class="text-center">
                                                        <div class="action-buttons">
                                                            <?php if ($permissions['can_edit']): ?>
                                                            <a class="green" href="javascript:void(0)"
                                                                onclick="showEditAccountModal(<?= $account['account_id'] ?>)"
                                                                title="Edit">
                                                                <i class="ace-icon fa fa-pencil bigger-130"></i>
                                                            </a>
                                                            <?php endif; ?>
                                                            <?php if ($permissions['can_delete']): ?>
                                                            <a class="red" href="javascript:void(0)"
                                                                onclick="deleteAccount(<?= $account['account_id'] ?>)"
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
        url: 'index.php?r=crm/accounts',
        data: $(form).serialize(),
        success: function(data) {
            var $response = $('<div>').html(data);
            var tableBody = $response.find('#accounts_body').html();
            var pagination = $response.find('.pagination-container').html();
            var totalCount = $response.find('#total-count').text();

            hideSpinner();

            if (tableBody) {
                $('#accounts_body').html(tableBody);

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
                    scrollTop: $("#accounts-table").offset().top - 100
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
                text: 'Failed to load accounts'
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
    window.location.href = 'index.php?r=crm/accounts';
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
            var tableBody = $response.find('#accounts_body').html();
            var pagination = $response.find('.pagination-container').html();

            hideSpinner();

            if (tableBody) {
                $('#accounts_body').html(tableBody);

                if (pagination) {
                    $('.pagination-container').html(pagination);
                }

                // Scroll to top of table
                $('html, body').animate({
                    scrollTop: $("#accounts-table").offset().top - 100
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

function deleteAccount(id) {
    Swal.fire({
        title: 'Delete Account?',
        text: 'Are you sure you want to delete this account? This action cannot be undone.',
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
                url: 'index.php?r=crm/delete-account',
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
                        text: 'Failed to delete account'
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

// Show Add Account Modal
function showAddAccountModal() {
    // Build users options
    var usersOptions = '<option value="">-- Select User --</option>';
    usersData.forEach(function(user) {
        usersOptions += `<option value="${user.id}">${user.name}</option>`;
    });

    Swal.fire({
        title: '<i class="fa fa-building-o"></i> Add New Account',
        html: `
                <div style="text-align: left; padding: 5px;">
                    <!-- Basic Information Block -->
                    <div style="border-radius: 8px; padding: 12px; margin-bottom: 10px;">
                        <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #007bff;">
                            <i class="fa fa-building" style="color: #007bff; margin-right: 8px; font-size: 14px;"></i>
                            <h6 style="margin: 0; color: #007bff; font-weight: 600; font-size: 13px;">Basic Information</h6>
                        </div>
                        <div class="row">
                            <div class="col-sm-4">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Account Name <span style="color: red;">*</span></label>
                                <input type="text" id="account_name" class="form-control input-sm" required>
                            </div>
                            <div class="col-sm-4">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Industry</label>
                                <input type="text" id="industry" class="form-control input-sm">
                            </div>
                            <div class="col-sm-4">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Website</label>
                                <input type="url" id="website" class="form-control input-sm" placeholder="https://">
                            </div>
                        </div>
                    </div>

                    <!-- Contact Information Block -->
                    <div style="border-radius: 8px; padding: 12px; margin-bottom: 10px;">
                        <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #28a745;">
                            <i class="fa fa-phone" style="color: #28a745; margin-right: 8px; font-size: 14px;"></i>
                            <h6 style="margin: 0; color: #28a745; font-weight: 600; font-size: 13px;">Contact Information</h6>
                        </div>
                        <div class="row">
                            <div class="col-sm-4">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Email</label>
                                <input type="email" id="email" class="form-control input-sm">
                            </div>
                            <div class="col-sm-4">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Phone</label>
                                <input type="text" id="phone" class="form-control input-sm">
                            </div>
                            <div class="col-sm-4">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Assigned To</label>
                                <select id="assigned_to" class="form-control input-sm">
                                    ${usersOptions}
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Account Details Block -->
                    <div style="border-radius: 8px; padding: 12px; margin-bottom: 10px;">
                        <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #ffc107;">
                            <i class="fa fa-info-circle" style="color: #ffc107; margin-right: 8px; font-size: 14px;"></i>
                            <h6 style="margin: 0; color: #ffc107; font-weight: 600; font-size: 13px;">Account Details</h6>
                        </div>
                        <div class="row">
                            <div class="col-sm-3">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Type</label>
                                <select id="account_type" class="form-control input-sm">
                                    <option value="customer">Customer</option>
                                    <option value="prospect">Prospect</option>
                                    <option value="partner">Partner</option>
                                    <option value="competitor">Competitor</option>
                                    <option value="vendor">Vendor</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div class="col-sm-3">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Status</label>
                                <select id="account_status" class="form-control input-sm">
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                    <option value="lost">Lost</option>
                                </select>
                            </div>
                            <div class="col-sm-3">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Annual Revenue</label>
                                <input type="number" id="annual_revenue" class="form-control input-sm" placeholder="0">
                            </div>
                            <div class="col-sm-3">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Employees</label>
                                <input type="number" id="employees_count" class="form-control input-sm" placeholder="0">
                            </div>
                        </div>
                    </div>

                    <!-- Billing Address Block -->
                    <div style="border-radius: 8px; padding: 12px; margin-bottom: 10px;">
                        <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #dc3545;">
                            <i class="fa fa-map-marker" style="color: #dc3545; margin-right: 8px; font-size: 14px;"></i>
                            <h6 style="margin: 0; color: #dc3545; font-weight: 600; font-size: 13px;">Billing Address</h6>
                        </div>
                        <div class="row">
                            <div class="col-sm-3">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">City</label>
                                <input type="text" id="billing_city" class="form-control input-sm">
                            </div>
                            <div class="col-sm-3">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">State</label>
                                <input type="text" id="billing_state" class="form-control input-sm">
                            </div>
                            <div class="col-sm-3">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Country</label>
                                <input type="text" id="billing_country" class="form-control input-sm">
                            </div>
                            <div class="col-sm-3">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Zip Code</label>
                                <input type="text" id="billing_zip_code" class="form-control input-sm">
                            </div>
                        </div>
                        <div class="row" style="margin-top: 8px;">
                            <div class="col-sm-12">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Address</label>
                                <textarea id="billing_address" class="form-control input-sm" rows="2"></textarea>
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
        confirmButtonText: '<i class="fa fa-save"></i> Save Account',
        cancelButtonText: '<i class="fa fa-times"></i> Cancel',
        preConfirm: () => {
            const account_name = document.getElementById('account_name').value;
            if (!account_name) {
                Swal.showValidationMessage('Account Name is required');
                return false;
            }
            return {
                account_name: account_name,
                industry: document.getElementById('industry').value,
                website: document.getElementById('website').value,
                email: document.getElementById('email').value,
                phone: document.getElementById('phone').value,
                assigned_to: document.getElementById('assigned_to').value,
                account_type: document.getElementById('account_type').value,
                account_status: document.getElementById('account_status').value,
                annual_revenue: document.getElementById('annual_revenue').value,
                employees_count: document.getElementById('employees_count').value,
                billing_city: document.getElementById('billing_city').value,
                billing_state: document.getElementById('billing_state').value,
                billing_country: document.getElementById('billing_country').value,
                billing_zip_code: document.getElementById('billing_zip_code').value,
                billing_address: document.getElementById('billing_address').value,
                description: document.getElementById('description').value,
                notes: document.getElementById('notes').value,
                _csrf: '<?= Yii::$app->request->getCsrfToken() ?>'
            };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            saveAccount(result.value);
        }
    });
}

// Save account via AJAX
function saveAccount(data) {
    Swal.fire({
        title: 'Saving...',
        text: 'Creating new account',
        allowOutsideClick: false,
        showConfirmButton: false,
        willOpen: () => {
            Swal.showLoading();
        }
    });

    $.ajax({
        url: 'index.php?r=crm/save-account',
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
                text: 'Failed to create account'
            });
        }
    });
}

// Edit modal will be added next...
function showEditAccountModal(accountId) {
    // Show loading
    Swal.fire({
        title: 'Loading...',
        text: 'Fetching account details',
        allowOutsideClick: false,
        showConfirmButton: false,
        willOpen: () => {
            Swal.showLoading();
        }
    });

    // Get account data
    $.ajax({
        url: 'index.php?r=crm/get-account',
        type: 'GET',
        data: {
            id: accountId
        },
        success: function(account) {
            if (!account.success) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Account not found'
                });
                return;
            }

            var data = account.data;

            // Build users options
            var usersOptions = '<option value="">-- Select User --</option>';
            usersData.forEach(function(user) {
                var selected = user.id == data.assigned_to ? 'selected' : '';
                usersOptions += `<option value="${user.id}" ${selected}>${user.name}</option>`;
            });

            // Show edit modal
            Swal.fire({
                title: '<i class="fa fa-edit"></i> Edit Account - ' + data.account_code,
                html: `
                        <div style="text-align: left; padding: 5px;">
                            <!-- Basic Information Block -->
                            <div style="border-radius: 8px; padding: 12px; margin-bottom: 10px;">
                                <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #007bff;">
                                    <i class="fa fa-building" style="color: #007bff; margin-right: 8px; font-size: 14px;"></i>
                                    <h6 style="margin: 0; color: #007bff; font-weight: 600; font-size: 13px;">Basic Information</h6>
                                </div>
                                <div class="row">
                                    <div class="col-sm-4">
                                        <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Account Name <span style="color: red;">*</span></label>
                                        <input type="text" id="edit_account_name" class="form-control input-sm" value="${data.account_name || ''}" required>
                                    </div>
                                    <div class="col-sm-4">
                                        <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Industry</label>
                                        <input type="text" id="edit_industry" class="form-control input-sm" value="${data.industry || ''}">
                                    </div>
                                    <div class="col-sm-4">
                                        <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Website</label>
                                        <input type="url" id="edit_website" class="form-control input-sm" value="${data.website || ''}" placeholder="https://">
                                    </div>
                                </div>
                            </div>

                            <!-- Contact Information Block -->
                            <div style="border-radius: 8px; padding: 12px; margin-bottom: 10px;">
                                <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #28a745;">
                                    <i class="fa fa-phone" style="color: #28a745; margin-right: 8px; font-size: 14px;"></i>
                                    <h6 style="margin: 0; color: #28a745; font-weight: 600; font-size: 13px;">Contact Information</h6>
                                </div>
                                <div class="row">
                                    <div class="col-sm-4">
                                        <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Email</label>
                                        <input type="email" id="edit_email" class="form-control input-sm" value="${data.email || ''}">
                                    </div>
                                    <div class="col-sm-4">
                                        <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Phone</label>
                                        <input type="text" id="edit_phone" class="form-control input-sm" value="${data.phone || ''}">
                                    </div>
                                    <div class="col-sm-4">
                                        <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Assigned To</label>
                                        <select id="edit_assigned_to" class="form-control input-sm">
                                            ${usersOptions}
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Account Details Block -->
                            <div style="border-radius: 8px; padding: 12px; margin-bottom: 10px;">
                                <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #ffc107;">
                                    <i class="fa fa-info-circle" style="color: #ffc107; margin-right: 8px; font-size: 14px;"></i>
                                    <h6 style="margin: 0; color: #ffc107; font-weight: 600; font-size: 13px;">Account Details</h6>
                                </div>
                                <div class="row">
                                    <div class="col-sm-3">
                                        <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Type</label>
                                        <select id="edit_account_type" class="form-control input-sm">
                                            <option value="customer" ${data.account_type === 'customer' ? 'selected' : ''}>Customer</option>
                                            <option value="prospect" ${data.account_type === 'prospect' ? 'selected' : ''}>Prospect</option>
                                            <option value="partner" ${data.account_type === 'partner' ? 'selected' : ''}>Partner</option>
                                            <option value="competitor" ${data.account_type === 'competitor' ? 'selected' : ''}>Competitor</option>
                                            <option value="vendor" ${data.account_type === 'vendor' ? 'selected' : ''}>Vendor</option>
                                            <option value="other" ${data.account_type === 'other' ? 'selected' : ''}>Other</option>
                                        </select>
                                    </div>
                                    <div class="col-sm-3">
                                        <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Status</label>
                                        <select id="edit_account_status" class="form-control input-sm">
                                            <option value="active" ${data.account_status === 'active' ? 'selected' : ''}>Active</option>
                                            <option value="inactive" ${data.account_status === 'inactive' ? 'selected' : ''}>Inactive</option>
                                            <option value="lost" ${data.account_status === 'lost' ? 'selected' : ''}>Lost</option>
                                        </select>
                                    </div>
                                    <div class="col-sm-3">
                                        <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Annual Revenue</label>
                                        <input type="number" id="edit_annual_revenue" class="form-control input-sm" value="${data.annual_revenue || ''}" placeholder="0">
                                    </div>
                                    <div class="col-sm-3">
                                        <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Employees</label>
                                        <input type="number" id="edit_employees_count" class="form-control input-sm" value="${data.employees_count || ''}" placeholder="0">
                                    </div>
                                </div>
                            </div>

                            <!-- Billing Address Block -->
                            <div style="border-radius: 8px; padding: 12px; margin-bottom: 10px;">
                                <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #dc3545;">
                                    <i class="fa fa-map-marker" style="color: #dc3545; margin-right: 8px; font-size: 14px;"></i>
                                    <h6 style="margin: 0; color: #dc3545; font-weight: 600; font-size: 13px;">Billing Address</h6>
                                </div>
                                <div class="row">
                                    <div class="col-sm-3">
                                        <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">City</label>
                                        <input type="text" id="edit_billing_city" class="form-control input-sm" value="${data.billing_city || ''}">
                                    </div>
                                    <div class="col-sm-3">
                                        <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">State</label>
                                        <input type="text" id="edit_billing_state" class="form-control input-sm" value="${data.billing_state || ''}">
                                    </div>
                                    <div class="col-sm-3">
                                        <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Country</label>
                                        <input type="text" id="edit_billing_country" class="form-control input-sm" value="${data.billing_country || ''}">
                                    </div>
                                    <div class="col-sm-3">
                                        <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Zip Code</label>
                                        <input type="text" id="edit_billing_zip_code" class="form-control input-sm" value="${data.billing_zip_code || ''}">
                                    </div>
                                </div>
                                <div class="row" style="margin-top: 8px;">
                                    <div class="col-sm-12">
                                        <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Address</label>
                                        <textarea id="edit_billing_address" class="form-control input-sm" rows="2">${data.billing_address || ''}</textarea>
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
                confirmButtonText: '<i class="fa fa-save"></i> Update Account',
                cancelButtonText: '<i class="fa fa-times"></i> Cancel',
                preConfirm: () => {
                    const account_name = document.getElementById('edit_account_name').value;
                    if (!account_name) {
                        Swal.showValidationMessage('Account Name is required');
                        return false;
                    }
                    return {
                        account_id: data.account_id,
                        account_name: account_name,
                        industry: document.getElementById('edit_industry').value,
                        website: document.getElementById('edit_website').value,
                        email: document.getElementById('edit_email').value,
                        phone: document.getElementById('edit_phone').value,
                        assigned_to: document.getElementById('edit_assigned_to').value,
                        account_type: document.getElementById('edit_account_type').value,
                        account_status: document.getElementById('edit_account_status').value,
                        annual_revenue: document.getElementById('edit_annual_revenue').value,
                        employees_count: document.getElementById('edit_employees_count').value,
                        billing_city: document.getElementById('edit_billing_city').value,
                        billing_state: document.getElementById('edit_billing_state').value,
                        billing_country: document.getElementById('edit_billing_country').value,
                        billing_zip_code: document.getElementById('edit_billing_zip_code')
                            .value,
                        billing_address: document.getElementById('edit_billing_address').value,
                        description: document.getElementById('edit_description').value,
                        notes: document.getElementById('edit_notes').value,
                        _csrf: '<?= Yii::$app->request->getCsrfToken() ?>'
                    };
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    updateAccount(result.value);
                }
            });
        },
        error: function() {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Failed to load account'
            });
        }
    });
}

// Update account via AJAX
function updateAccount(data) {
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
        url: 'index.php?r=crm/update-account',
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
                text: 'Failed to update account'
            });
        }
    });
}
</script>