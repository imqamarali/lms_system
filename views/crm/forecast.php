<?php

use yii\widgets\LinkPager;

// Calculate statistics
$totalOpportunities = count($opportunities);

?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
                <li class="active">Sales Forecast</li>
            </ul>

            <div class="nav-search" id="nav-search">
                <span class="input-icon">
                    <a href="index.php?r=crm/pipeline" class="btn btn-default btn-sm">
                        <span class="ace-icon fa fa-arrows-h icon-on-right bigger-110"></span>
                        Pipeline View
                    </a>
                </span>
            </div>
        </div>

        <div class="page-content">
            <!-- Forecast Statistics -->
            <div class="row">
                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h5 class="widget-title">
                                <i class="ace-icon fa fa-line-chart blue"></i>
                                Pipeline Value
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="blue">$<?= number_format($totalAmount, 0) ?></h3>
                                <small class="grey">Total opportunity value</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h5 class="widget-title">
                                <i class="ace-icon fa fa-calculator green"></i>
                                Weighted Forecast
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="green">$<?= number_format($weightedAmount, 0) ?></h3>
                                <small class="grey">Probability-adjusted</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h5 class="widget-title">
                                <i class="ace-icon fa fa-trophy orange"></i>
                                Best Case
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="orange">$<?= number_format($bestCase, 0) ?></h3>
                                <small class="grey">75%+ probability</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h5 class="widget-title">
                                <i class="ace-icon fa fa-shield purple"></i>
                                Worst Case
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="purple">$<?= number_format($worstCase, 0) ?></h3>
                                <small class="grey">25%+ probability</small>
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
                                placeholder="Opportunity name, account..." value="<?= htmlspecialchars($search) ?>" />
                        </div>
                        <div class="col-sm-2">
                            <label>Period</label>
                            <select class="form-control" name="period" id="period_select">
                                <option value="this_week" <?= $period === 'this_week' ? 'selected' : '' ?>>This Week
                                </option>
                                <option value="this_month" <?= $period === 'this_month' ? 'selected' : '' ?>>This Month
                                </option>
                                <option value="next_month" <?= $period === 'next_month' ? 'selected' : '' ?>>Next Month
                                </option>
                                <option value="this_quarter" <?= $period === 'this_quarter' ? 'selected' : '' ?>>This
                                    Quarter</option>
                                <option value="next_quarter" <?= $period === 'next_quarter' ? 'selected' : '' ?>>Next
                                    Quarter</option>
                                <option value="this_year" <?= $period === 'this_year' ? 'selected' : '' ?>>This Year
                                </option>
                            </select>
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

            <!-- Forecast Table -->
            <div class="row">
                <div class="col-xs-12">
                    <div style="position: relative;">

                        <!-- Table Overlay with Spinner -->
                        <div id="table-spinner"
                            style="display: none; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(255, 255, 255, 0.8); z-index: 10; text-align: center; padding-top: 150px;">
                            <i class="ace-icon fa fa-spinner fa-spin blue" style="font-size: 48px;"></i>
                            <p style="margin-top: 15px; color: #4dabf7; font-weight: 600;">Loading forecast...</p>
                        </div>

                        <div class="widget-box">
                            <div class="widget-header">
                                <h4 class="widget-title">
                                    <i class="ace-icon fa fa-line-chart"></i>
                                    Sales Forecast - <?= ucfirst(str_replace('_', ' ', $period)) ?>
                                </h4>
                                <span class="widget-toolbar">
                                    <span class="label label-info arrowed-in-right" id="total-count">
                                        Total: <?= $totalOpportunities ?>
                                    </span>
                                </span>
                            </div>

                            <div class="widget-body">
                                <div class="widget-main">
                                    <div class="table-responsive">
                                        <table id="forecast-table"
                                            class="table table-striped table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Opportunity</th>
                                                    <th>Account</th>
                                                    <th>Stage</th>
                                                    <th>Amount</th>
                                                    <th>Probability</th>
                                                    <th>Weighted Value</th>
                                                    <th>Expected Close</th>
                                                    <th>Assigned To</th>
                                                </tr>
                                            </thead>
                                            <tbody id="forecast_body">
                                                <?php if (empty($opportunities)): ?>
                                                <tr>
                                                    <td colspan="8" class="text-center">
                                                        <i class="fa fa-info-circle"></i> No opportunities found for
                                                        this period.
                                                    </td>
                                                </tr>
                                                <?php else: ?>
                                                <?php foreach ($opportunities as $opp): ?>
                                                <tr>
                                                    <td>
                                                        <strong
                                                            class="blue"><?= htmlspecialchars($opp['opportunity_code']) ?></strong>
                                                        <br>
                                                        <span><?= htmlspecialchars($opp['opportunity_name']) ?></span>
                                                    </td>
                                                    <td>
                                                        <?php if ($opp['account_name']): ?>
                                                        <i class="fa fa-building blue"></i>
                                                        <?= htmlspecialchars($opp['account_name']) ?>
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
                                                                    'negotiation' => 'purple'
                                                                ];
                                                                $color = $stageColors[$opp['stage']] ?? 'default';
                                                                ?>
                                                        <span class="label label-<?= $color ?> arrowed">
                                                            <?= ucfirst($opp['stage']) ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <strong
                                                            class="green">$<?= number_format($opp['amount'] ?? 0, 0) ?></strong>
                                                    </td>
                                                    <td class="text-center">
                                                        <?php
                                                                $prob = $opp['probability'] ?? 0;
                                                                $probColor = $prob >= 75 ? 'success' : ($prob >= 50 ? 'warning' : 'default');
                                                                ?>
                                                        <span class="label label-<?= $probColor ?> arrowed-in-right">
                                                            <?= $prob ?>%
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <strong
                                                            class="purple">$<?= number_format($opp['weighted_amount'] ?? 0, 0) ?></strong>
                                                    </td>
                                                    <td>
                                                        <?php if ($opp['expected_close_date']): ?>
                                                        <?= date('M d, Y', strtotime($opp['expected_close_date'])) ?>
                                                        <?php else: ?>
                                                        <span class="grey">Not set</span>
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
        url: 'index.php?r=crm/forecast',
        data: $(form).serialize(),
        success: function(data) {
            var $response = $('<div>').html(data);
            var tableBody = $response.find('#forecast_body').html();
            var pagination = $response.find('.pagination-container').html();
            var totalCount = $response.find('#total-count').text();

            // Update statistics
            var stats = $response.find('.widget-box .widget-main h3');
            if (stats.length >= 4) {
                $('.widget-box .widget-main h3').each(function(index) {
                    if (stats[index]) {
                        $(this).html($(stats[index]).html());
                    }
                });
            }

            hideSpinner();

            if (tableBody) {
                $('#forecast_body').html(tableBody);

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
                text: 'Failed to load forecast data'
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
    document.getElementById('period_select').value = 'this_month';
    document.getElementById('stage_select').value = '';
    window.location.href = 'index.php?r=crm/forecast';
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
            var tableBody = $response.find('#forecast_body').html();
            var pagination = $response.find('.pagination-container').html();

            hideSpinner();

            if (tableBody) {
                $('#forecast_body').html(tableBody);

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

// Auto-trigger on period or stage change
$('#period_select, #stage_select').on('change', function() {
    submitForm();
    showSpinner();
});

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