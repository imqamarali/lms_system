<?php

use yii\widgets\LinkPager;

// Calculate statistics
$totalOpportunities = count($opportunities);
$stageStats = [];
$totalValue = 0;
$wonDeals = 0;

foreach ($opportunities as $opp) {
    // Stage count
    $stageStats[$opp['stage']] = ($stageStats[$opp['stage']] ?? 0) + 1;
    // Total value
    if ($opp['amount']) {
        $totalValue += $opp['amount'];
    }
    // Won deals
    if ($opp['stage'] == 'closed_won') {
        $wonDeals++;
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
                <li class="active">Opportunities</li>
            </ul>

            <div class="nav-search" id="nav-search">
                <?php if ($permissions['can_add']): ?>
                <span class="input-icon">
                    <button type="button" class="btn btn-primary btn-sm" onclick="showAddOpportunityModal()">
                        <span class="ace-icon fa fa-plus icon-on-right bigger-110"></span>
                        Add New Opportunity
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
                                <i class="ace-icon fa fa-briefcase green"></i>
                                Total Opportunities
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="green"><?= $totalOpportunities ?></h3>
                                <small class="grey">Active deals</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h5 class="widget-title">
                                <i class="ace-icon fa fa-dollar blue"></i>
                                Total Value
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="blue"><?= number_format($totalValue, 0) ?></h3>
                                <small class="grey">Pipeline value</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h5 class="widget-title">
                                <i class="ace-icon fa fa-trophy orange"></i>
                                Won Deals
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="orange"><?= $wonDeals ?></h3>
                                <small class="grey">Closed won</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h5 class="widget-title">
                                <i class="ace-icon fa fa-line-chart purple"></i>
                                In Negotiation
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="purple"><?= $stageStats['negotiation'] ?? 0 ?></h3>
                                <small class="grey">Final stage deals</small>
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
                                placeholder="Opportunity, account..." value="<?= htmlspecialchars($search) ?>" />
                        </div>
                        <div class="col-sm-2">
                            <label>Stage</label>
                            <select class="form-control" name="stage" id="stage_select">
                                <option value="">All Stages</option>
                                <option value="prospecting" <?= $stage === 'prospecting' ? 'selected' : '' ?>>
                                    Prospecting</option>
                                <option value="qualification" <?= $stage === 'qualification' ? 'selected' : '' ?>>
                                    Qualification</option>
                                <option value="proposal" <?= $stage === 'proposal' ? 'selected' : '' ?>>Proposal
                                </option>
                                <option value="negotiation" <?= $stage === 'negotiation' ? 'selected' : '' ?>>
                                    Negotiation</option>
                                <option value="closed_won" <?= $stage === 'closed_won' ? 'selected' : '' ?>>Closed Won
                                </option>
                                <option value="closed_lost" <?= $stage === 'closed_lost' ? 'selected' : '' ?>>Closed
                                    Lost</option>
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

            <!-- Opportunities Table -->
            <div class="row">
                <div class="col-xs-12">
                    <div style="position: relative;">

                        <!-- Table Overlay with Spinner -->
                        <div id="table-spinner"
                            style="display: none; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(255, 255, 255, 0.8); z-index: 10; text-align: center; padding-top: 150px;">
                            <i class="ace-icon fa fa-spinner fa-spin green" style="font-size: 48px;"></i>
                            <p style="margin-top: 15px; color: #51cf66; font-weight: 600;">Loading opportunities...</p>
                        </div>

                        <div class="widget-box">
                            <div class="widget-header">
                                <h4 class="widget-title">
                                    <i class="ace-icon fa fa-briefcase"></i>
                                    Opportunities Management
                                </h4>
                                <span class="widget-toolbar">
                                    <span class="label label-success arrowed-in-right" id="total-count">
                                        Total: <?= $totalOpportunities ?>
                                    </span>
                                </span>
                            </div>

                            <div class="widget-body">
                                <div class="widget-main">
                                    <div class="table-responsive">
                                        <table id="opportunities-table"
                                            class="table table-striped table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Opp Code</th>
                                                    <th>Opportunity Name</th>
                                                    <th>Account</th>
                                                    <th>Contact</th>
                                                    <th>Amount</th>
                                                    <th>Stage</th>
                                                    <th>Probability</th>
                                                    <th>Close Date</th>
                                                    <th>Assigned To</th>
                                                    <th class="text-center">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody id="opportunities_body">
                                                <?php if (empty($opportunities)): ?>
                                                <tr>
                                                    <td colspan="10" class="text-center">
                                                        <i class="fa fa-info-circle"></i> No opportunities found.
                                                        <?php if ($permissions['can_add']): ?>
                                                        <a href="javascript:void(0);"
                                                            onclick="showAddOpportunityModal()">Add your first
                                                            opportunity</a>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                                <?php else: ?>
                                                <?php foreach ($opportunities as $opp): ?>
                                                <tr>
                                                    <td>
                                                        <strong
                                                            class="green"><?= htmlspecialchars($opp['opportunity_code']) ?></strong>
                                                    </td>
                                                    <td>
                                                        <strong><?= htmlspecialchars($opp['opportunity_name']) ?></strong>
                                                        <?php if ($opp['opportunity_type']): ?>
                                                        <br><small class="grey">
                                                            <?= ucfirst(str_replace('_', ' ', $opp['opportunity_type'])) ?>
                                                        </small>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php if ($opp['account_name']): ?>
                                                        <i class="fa fa-building blue"></i>
                                                        <?= htmlspecialchars($opp['account_name']) ?>
                                                        <?php else: ?>
                                                        <span class="grey">No account</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php if ($opp['contact_name']): ?>
                                                        <i class="fa fa-user"></i>
                                                        <?= htmlspecialchars($opp['contact_name']) ?>
                                                        <?php else: ?>
                                                        <span class="grey">-</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php if ($opp['amount']): ?>
                                                        <strong
                                                            class="blue"><?= number_format($opp['amount'], 2) ?></strong>
                                                        <?php else: ?>
                                                        <span class="grey">-</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php
                                                                $stageColors = [
                                                                    'prospecting' => 'default',
                                                                    'qualification' => 'info',
                                                                    'proposal' => 'warning',
                                                                    'negotiation' => 'purple',
                                                                    'closed_won' => 'success',
                                                                    'closed_lost' => 'danger'
                                                                ];
                                                                $color = $stageColors[$opp['stage']] ?? 'default';
                                                                ?>
                                                        <span class="label label-<?= $color ?> arrowed-in">
                                                            <?= ucfirst(str_replace('_', ' ', $opp['stage'])) ?>
                                                        </span>
                                                    </td>
                                                    <td class="text-center">
                                                        <?php if ($opp['probability'] !== null): ?>
                                                        <span
                                                            class="badge badge-info"><?= $opp['probability'] ?>%</span>
                                                        <?php else: ?>
                                                        <span class="grey">-</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php if ($opp['expected_close_date']): ?>
                                                        <?= date('M d, Y', strtotime($opp['expected_close_date'])) ?>
                                                        <?php else: ?>
                                                        <span class="grey">-</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php if ($opp['assigned_user']): ?>
                                                        <i class="fa fa-user-o"></i>
                                                        <?= htmlspecialchars($opp['assigned_user']) ?>
                                                        <?php else: ?>
                                                        <span class="grey">Unassigned</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td class="text-center">
                                                        <div class="action-buttons">
                                                            <?php if ($permissions['can_edit']): ?>
                                                            <a class="green" href="javascript:void(0)"
                                                                onclick="showEditOpportunityModal(<?= $opp['opportunity_id'] ?>)"
                                                                title="Edit">
                                                                <i class="ace-icon fa fa-pencil bigger-130"></i>
                                                            </a>
                                                            <?php endif; ?>
                                                            <?php if ($permissions['can_delete']): ?>
                                                            <a class="red" href="javascript:void(0)"
                                                                onclick="deleteOpportunity(<?= $opp['opportunity_id'] ?>)"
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
        url: 'index.php?r=crm/opportunities',
        data: $(form).serialize(),
        success: function(data) {
            var $response = $('<div>').html(data);
            var tableBody = $response.find('#opportunities_body').html();
            var pagination = $response.find('.pagination-container').html();
            var totalCount = $response.find('#total-count').text();

            hideSpinner();

            if (tableBody) {
                $('#opportunities_body').html(tableBody);

                if (pagination) {
                    $('.pagination-container').html(pagination);
                } else {
                    $('.pagination-container').html('');
                }

                if (totalCount) {
                    $('#total-count').text(totalCount);
                }

                $('html, body').animate({
                    scrollTop: $("#opportunities-table").offset().top - 100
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
                text: 'Failed to load opportunities'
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
    document.getElementById('stage_select').value = '';
    window.location.href = 'index.php?r=crm/opportunities';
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
            var tableBody = $response.find('#opportunities_body').html();
            var pagination = $response.find('.pagination-container').html();

            hideSpinner();

            if (tableBody) {
                $('#opportunities_body').html(tableBody);

                if (pagination) {
                    $('.pagination-container').html(pagination);
                }

                $('html, body').animate({
                    scrollTop: $("#opportunities-table").offset().top - 100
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

function deleteOpportunity(id) {
    Swal.fire({
        title: 'Delete Opportunity?',
        text: 'Are you sure you want to delete this opportunity? This action cannot be undone.',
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
                url: 'index.php?r=crm/delete-opportunity',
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
                        text: 'Failed to delete opportunity'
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
var contactsData = <?= json_encode($contacts) ?>;

// Show Add Opportunity Modal
function showAddOpportunityModal() {
    // Build dropdown options
    var usersOptions = '<option value="">-- Select User --</option>';
    usersData.forEach(function(user) {
        usersOptions += `<option value="${user.id}">${user.name}</option>`;
    });

    var accountsOptions = '<option value="">-- Select Account --</option>';
    accountsData.forEach(function(account) {
        accountsOptions += `<option value="${account.account_id}">${account.account_name}</option>`;
    });

    var contactsOptions = '<option value="">-- Select Contact --</option>';
    contactsData.forEach(function(contact) {
        contactsOptions += `<option value="${contact.contact_id}">${contact.name}</option>`;
    });

    Swal.fire({
        title: '<i class="fa fa-briefcase"></i> Add New Opportunity',
        html: `
                <div style="text-align: left; padding: 5px;">
                    <!-- Basic Information Block -->
                    <div style="border-radius: 8px; padding: 12px; margin-bottom: 10px;">
                        <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #007bff;">
                            <i class="fa fa-briefcase" style="color: #007bff; margin-right: 8px; font-size: 14px;"></i>
                            <h6 style="margin: 0; color: #007bff; font-weight: 600; font-size: 13px;">Basic Information</h6>
                        </div>
                        <div class="row">
                            <div class="col-sm-4">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Opportunity Name <span style="color: red;">*</span></label>
                                <input type="text" id="opportunity_name" class="form-control input-sm" required>
                            </div>
                            <div class="col-sm-4">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Account</label>
                                <select id="account_id" class="form-control input-sm">
                                    ${accountsOptions}
                                </select>
                            </div>
                            <div class="col-sm-4">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Contact</label>
                                <select id="contact_id" class="form-control input-sm">
                                    ${contactsOptions}
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Financial Information Block -->
                    <div style="border-radius: 8px; padding: 12px; margin-bottom: 10px;">
                        <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #28a745;">
                            <i class="fa fa-dollar" style="color: #28a745; margin-right: 8px; font-size: 14px;"></i>
                            <h6 style="margin: 0; color: #28a745; font-weight: 600; font-size: 13px;">Financial Information</h6>
                        </div>
                        <div class="row">
                            <div class="col-sm-4">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Amount</label>
                                <input type="number" id="amount" class="form-control input-sm" step="0.01" placeholder="0.00">
                            </div>
                            <div class="col-sm-4">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Expected Revenue</label>
                                <input type="number" id="expected_revenue" class="form-control input-sm" step="0.01" placeholder="0.00">
                            </div>
                            <div class="col-sm-4">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Probability (%)</label>
                                <input type="number" id="probability" class="form-control input-sm" min="0" max="100" value="50">
                            </div>
                        </div>
                    </div>

                    <!-- Opportunity Details Block -->
                    <div style="border-radius: 8px; padding: 12px; margin-bottom: 10px;">
                        <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #ffc107;">
                            <i class="fa fa-line-chart" style="color: #ffc107; margin-right: 8px; font-size: 14px;"></i>
                            <h6 style="margin: 0; color: #ffc107; font-weight: 600; font-size: 13px;">Opportunity Details</h6>
                        </div>
                        <div class="row">
                            <div class="col-sm-3">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Stage</label>
                                <select id="stage" class="form-control input-sm">
                                    <option value="prospecting">Prospecting</option>
                                    <option value="qualification">Qualification</option>
                                    <option value="proposal">Proposal</option>
                                    <option value="negotiation">Negotiation</option>
                                    <option value="closed_won">Closed Won</option>
                                    <option value="closed_lost">Closed Lost</option>
                                </select>
                            </div>
                            <div class="col-sm-3">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Type</label>
                                <select id="opportunity_type" class="form-control input-sm">
                                    <option value="new_business">New Business</option>
                                    <option value="existing_business">Existing Business</option>
                                    <option value="renewal">Renewal</option>
                                </select>
                            </div>
                            <div class="col-sm-3">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Expected Close Date</label>
                                <input type="date" id="expected_close_date" class="form-control input-sm">
                            </div>
                            <div class="col-sm-3">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Assigned To</label>
                                <select id="assigned_to" class="form-control input-sm">
                                    ${usersOptions}
                                </select>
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
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Next Step</label>
                                <textarea id="next_step" class="form-control input-sm" rows="2"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            `,
        width: '1200px',
        showCancelButton: true,
        confirmButtonColor: '#5cb85c',
        cancelButtonColor: '#d33',
        confirmButtonText: '<i class="fa fa-save"></i> Save Opportunity',
        cancelButtonText: '<i class="fa fa-times"></i> Cancel',
        preConfirm: () => {
            const opportunity_name = document.getElementById('opportunity_name').value;
            if (!opportunity_name) {
                Swal.showValidationMessage('Opportunity Name is required');
                return false;
            }
            return {
                opportunity_name: opportunity_name,
                account_id: document.getElementById('account_id').value,
                contact_id: document.getElementById('contact_id').value,
                amount: document.getElementById('amount').value,
                expected_revenue: document.getElementById('expected_revenue').value,
                probability: document.getElementById('probability').value,
                stage: document.getElementById('stage').value,
                opportunity_type: document.getElementById('opportunity_type').value,
                expected_close_date: document.getElementById('expected_close_date').value,
                assigned_to: document.getElementById('assigned_to').value,
                description: document.getElementById('description').value,
                next_step: document.getElementById('next_step').value,
                _csrf: '<?= Yii::$app->request->getCsrfToken() ?>'
            };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            saveOpportunity(result.value);
        }
    });
}

// Save opportunity via AJAX
function saveOpportunity(data) {
    Swal.fire({
        title: 'Saving...',
        text: 'Creating new opportunity',
        allowOutsideClick: false,
        showConfirmButton: false,
        willOpen: () => {
            Swal.showLoading();
        }
    });

    $.ajax({
        url: 'index.php?r=crm/save-opportunity',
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
                text: 'Failed to create opportunity'
            });
        }
    });
}

// Show Edit Opportunity Modal
function showEditOpportunityModal(opportunityId) {
    // Show loading
    Swal.fire({
        title: 'Loading...',
        text: 'Fetching opportunity details',
        allowOutsideClick: false,
        showConfirmButton: false,
        willOpen: () => {
            Swal.showLoading();
        }
    });

    // Get opportunity data
    $.ajax({
        url: 'index.php?r=crm/get-opportunity',
        type: 'GET',
        data: {
            id: opportunityId
        },
        success: function(opportunity) {
            if (!opportunity.success) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Opportunity not found'
                });
                return;
            }

            var data = opportunity.data;

            // Build dropdown options
            var usersOptions = '<option value="">-- Select User --</option>';
            usersData.forEach(function(user) {
                var selected = user.id == data.assigned_to ? 'selected' : '';
                usersOptions += `<option value="${user.id}" ${selected}>${user.name}</option>`;
            });

            var accountsOptions = '<option value="">-- Select Account --</option>';
            accountsData.forEach(function(account) {
                var selected = account.account_id == data.account_id ? 'selected' : '';
                accountsOptions +=
                    `<option value="${account.account_id}" ${selected}>${account.account_name}</option>`;
            });

            var contactsOptions = '<option value="">-- Select Contact --</option>';
            contactsData.forEach(function(contact) {
                var selected = contact.contact_id == data.contact_id ? 'selected' : '';
                contactsOptions +=
                    `<option value="${contact.contact_id}" ${selected}>${contact.name}</option>`;
            });

            Swal.fire({
                title: '<i class="fa fa-edit"></i> Edit Opportunity - ' + data.opportunity_code,
                html: `
                        <div style="text-align: left; padding: 5px;">
                            <!-- Basic Information Block -->
                            <div style="border-radius: 8px; padding: 12px; margin-bottom: 10px;">
                                <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #007bff;">
                                    <i class="fa fa-briefcase" style="color: #007bff; margin-right: 8px; font-size: 14px;"></i>
                                    <h6 style="margin: 0; color: #007bff; font-weight: 600; font-size: 13px;">Basic Information</h6>
                                </div>
                                <div class="row">
                                    <div class="col-sm-4">
                                        <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Opportunity Name <span style="color: red;">*</span></label>
                                        <input type="text" id="edit_opportunity_name" class="form-control input-sm" value="${data.opportunity_name || ''}" required>
                                    </div>
                                    <div class="col-sm-4">
                                        <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Account</label>
                                        <select id="edit_account_id" class="form-control input-sm">
                                            ${accountsOptions}
                                        </select>
                                    </div>
                                    <div class="col-sm-4">
                                        <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Contact</label>
                                        <select id="edit_contact_id" class="form-control input-sm">
                                            ${contactsOptions}
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Financial Information Block -->
                            <div style="border-radius: 8px; padding: 12px; margin-bottom: 10px;">
                                <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #28a745;">
                                    <i class="fa fa-dollar" style="color: #28a745; margin-right: 8px; font-size: 14px;"></i>
                                    <h6 style="margin: 0; color: #28a745; font-weight: 600; font-size: 13px;">Financial Information</h6>
                                </div>
                                <div class="row">
                                    <div class="col-sm-4">
                                        <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Amount</label>
                                        <input type="number" id="edit_amount" class="form-control input-sm" step="0.01" value="${data.amount || ''}" placeholder="0.00">
                                    </div>
                                    <div class="col-sm-4">
                                        <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Expected Revenue</label>
                                        <input type="number" id="edit_expected_revenue" class="form-control input-sm" step="0.01" value="${data.expected_revenue || ''}" placeholder="0.00">
                                    </div>
                                    <div class="col-sm-4">
                                        <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Probability (%)</label>
                                        <input type="number" id="edit_probability" class="form-control input-sm" min="0" max="100" value="${data.probability || 50}">
                                    </div>
                                </div>
                            </div>

                            <!-- Opportunity Details Block -->
                            <div style="border-radius: 8px; padding: 12px; margin-bottom: 10px;">
                                <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #ffc107;">
                                    <i class="fa fa-line-chart" style="color: #ffc107; margin-right: 8px; font-size: 14px;"></i>
                                    <h6 style="margin: 0; color: #ffc107; font-weight: 600; font-size: 13px;">Opportunity Details</h6>
                                </div>
                                <div class="row">
                                    <div class="col-sm-3">
                                        <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Stage</label>
                                        <select id="edit_stage" class="form-control input-sm">
                                            <option value="prospecting" ${data.stage === 'prospecting' ? 'selected' : ''}>Prospecting</option>
                                            <option value="qualification" ${data.stage === 'qualification' ? 'selected' : ''}>Qualification</option>
                                            <option value="proposal" ${data.stage === 'proposal' ? 'selected' : ''}>Proposal</option>
                                            <option value="negotiation" ${data.stage === 'negotiation' ? 'selected' : ''}>Negotiation</option>
                                            <option value="closed_won" ${data.stage === 'closed_won' ? 'selected' : ''}>Closed Won</option>
                                            <option value="closed_lost" ${data.stage === 'closed_lost' ? 'selected' : ''}>Closed Lost</option>
                                        </select>
                                    </div>
                                    <div class="col-sm-3">
                                        <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Type</label>
                                        <select id="edit_opportunity_type" class="form-control input-sm">
                                            <option value="new_business" ${data.opportunity_type === 'new_business' ? 'selected' : ''}>New Business</option>
                                            <option value="existing_business" ${data.opportunity_type === 'existing_business' ? 'selected' : ''}>Existing Business</option>
                                            <option value="renewal" ${data.opportunity_type === 'renewal' ? 'selected' : ''}>Renewal</option>
                                        </select>
                                    </div>
                                    <div class="col-sm-3">
                                        <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Expected Close Date</label>
                                        <input type="date" id="edit_expected_close_date" class="form-control input-sm" value="${data.expected_close_date || ''}">
                                    </div>
                                    <div class="col-sm-3">
                                        <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Assigned To</label>
                                        <select id="edit_assigned_to" class="form-control input-sm">
                                            ${usersOptions}
                                        </select>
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
                                        <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Next Step</label>
                                        <textarea id="edit_next_step" class="form-control input-sm" rows="2">${data.next_step || ''}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `,
                width: '1200px',
                showCancelButton: true,
                confirmButtonColor: '#5cb85c',
                cancelButtonColor: '#d33',
                confirmButtonText: '<i class="fa fa-save"></i> Update Opportunity',
                cancelButtonText: '<i class="fa fa-times"></i> Cancel',
                preConfirm: () => {
                    const opportunity_name = document.getElementById('edit_opportunity_name')
                        .value;
                    if (!opportunity_name) {
                        Swal.showValidationMessage('Opportunity Name is required');
                        return false;
                    }
                    return {
                        opportunity_id: data.opportunity_id,
                        opportunity_name: opportunity_name,
                        account_id: document.getElementById('edit_account_id').value,
                        contact_id: document.getElementById('edit_contact_id').value,
                        amount: document.getElementById('edit_amount').value,
                        expected_revenue: document.getElementById('edit_expected_revenue')
                            .value,
                        probability: document.getElementById('edit_probability').value,
                        stage: document.getElementById('edit_stage').value,
                        opportunity_type: document.getElementById('edit_opportunity_type')
                            .value,
                        expected_close_date: document.getElementById('edit_expected_close_date')
                            .value,
                        assigned_to: document.getElementById('edit_assigned_to').value,
                        description: document.getElementById('edit_description').value,
                        next_step: document.getElementById('edit_next_step').value,
                        _csrf: '<?= Yii::$app->request->getCsrfToken() ?>'
                    };
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    updateOpportunity(result.value);
                }
            });
        },
        error: function() {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Failed to load opportunity'
            });
        }
    });
}

// Update opportunity via AJAX
function updateOpportunity(data) {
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
        url: 'index.php?r=crm/update-opportunity',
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
                text: 'Failed to update opportunity'
            });
        }
    });
}
</script>