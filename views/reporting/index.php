<?php
$randomBtnClasses = [
    'btn btn-sm btn-white btn-primary',
    'btn btn-sm btn-white btn-success',
    'btn btn-sm btn-white btn-info',
    'btn btn-sm btn-white btn-warning',
    'btn btn-sm btn-white btn-danger',
    'btn btn-sm btn-white btn-purple',
    'btn btn-sm btn-white btn-pink',
];
?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<style>
    #reports {
        position: relative;
        overflow: hidden;
        background: #f0f0f0;
        border-radius: 5px;
    }

    #reports.loading::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(to right,
                rgba(255, 255, 255, 0) 0%,
                rgba(200, 200, 200, 0.4) 50%,
                rgba(255, 255, 255, 0) 100%);
        animation: shimmer 1.5s infinite ease-in-out;
    }

    @keyframes shimmer {
        0% {
            left: -100%;
        }

        100% {
            left: 100%;
        }
    }

    .report-item.highlighted {
        text-decoration: underline;
        color: forestgreen;
    }
</style>

<div class="main-content">
    <div class="main-content-inner">

        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php?r=reporting/index">Reporting</a>
                </li>
                <li class="active">System Reports</li>
            </ul>


            <!-- Dropdown -->
            <div class="widget-toolbar">
                <div class="exam-quick-actions-group">

                </div>

            </div>

        </div>
        <div class="widget-box" style="margin: 10px;">
            <div class="widget-header widget-header-flat">
                <h4 class="widget-title">
                    <i class="ace-icon fa fa-bolt orange"></i>
                    System Reports
                </h4>
            </div>
            <div class="widget-body">
                <div class="widget-main padding-8">
                    <div class="btn-group">
                        <?php

                        foreach ($features as $feature): ?>
                            <?php
                            $featureId = (int)$feature['feature_id'];   // use dropdown ID
                            $iconClass = $feature['icon'] ?? 'fa fa-folder-open';
                            $btnClass  = $randomBtnClasses[array_rand($randomBtnClasses)];
                            ?>
                            <a href="javascript:void(0)" class="quick-btn <?= $btnClass ?>"
                                data-feature-id="<?= $featureId ?>" onclick="selectFeature(this)">
                                <i class="<?= $iconClass ?>"></i>
                                <?= htmlspecialchars($feature['name']) ?>
                            </a>
                        <?php endforeach; ?>


                    </div>
                </div>
            </div>
        </div>

        <div class="page-content" style="padding: 0;">

            <!-- CSRF -->
            <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>">

            <!-- REPORTS SECTION -->
            <div class="profile-user-info profile-user-info-striped"
                style="margin-top:20px;font-size:small;margin:5px;">
                <div class="profile-info-name" style="text-align:left" id="reports"></div>
            </div>

            <!-- PARTIAL VIEW -->
            <div class="profile-user-info profile-user-info-striped" style="border:none;padding:0;margin:5px;">
                <div class="row">
                    <div id="partial_view" style="padding: 10px">
                        <?php include('nothingfound.php'); ?>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>


<script>
    let activeFeature = null;

    /* Handle Button Click */
    function selectFeature(btn) {
        // Remove old highlight
        $('.quick-btn').removeClass('active');

        // Highlight the selected one
        $(btn).addClass('active');

        // Read feature ID
        activeFeature = $(btn).data('feature-id');

        // Load the report
        getReport(activeFeature);
    }

    /* ===========================================
       AUTO LOAD ON START
    =========================================== */
    $(document).ready(function() {
        getReport();
    });


    /* ===========================================
       LOAD REPORTS LIST (LEFT SIDE)
    =========================================== */
    function getReport(featureId = null) {

        let reportType = featureId ? featureId : $('#report_type').val();
        let csrfToken = $('input[name="_csrf"]').val();

        $('#reports').html('');
        $('#reports').addClass('loading');

        $.ajax({
            url: 'index.php?r=reporting/getreports',
            type: 'POST',
            data: {
                report_type: reportType,
                _csrf: csrfToken
            },
            success: function(response) {
                $('#reports').html(response);
                $('#reports').removeClass('loading');
                bindReportClickEvents();
            },
            error: function() {
                $('#reports').html('<div style="text-align:center;">No Report Found</div>');
                $('#reports').removeClass('loading');
            }
        });
    }


    /* ===========================================
       BIND CLICK EVENTS INSIDE REPORT LIST
    =========================================== */
    function bindReportClickEvents() {
        $('#reports a').off('click').on('click', function(e) {
            e.preventDefault();
            let link = $(this).attr('href');
            if (link && link !== 'javascript:void(0)') {
                loadPartialView(link);
            }
        });
    }


    /* ===========================================
       LOAD PARTIAL VIEW (RIGHT SIDE)
    =========================================== */
    function loadPartialView(url) {

        $('#partial_view').html(`
        <div style="text-align:center;">
            <i class="ace-icon fa fa-spinner fa-spin blue" style="font-size:20px"></i>
        </div>
    `);

        $.ajax({
            url: url,
            type: 'GET',
            success: function(response) {

                $('#partial_view').html(response);

            },
            error: function() {
                setbodydef();
            }
        });
    }


    /* ===========================================
       DEFAULT EMPTY VIEW
    =========================================== */
    function setbodydef() {
        $('#partial_view').html(`
        <div align="center">
            No data available in table <br><br>
            <img src="<?= Yii::$app->request->baseUrl . '/system_images/addnewitem.svg' ?>" width="150"><br><br>
            <span class="text-success bolds">
                <i class="fa fa-arrow-left"></i> Search with different criteria.
            </span>
        </div>
    `);
    }


    /* ===========================================
       HIGHLIGHT SELECTED REPORT ITEM
    =========================================== */
    function highlightItem(el) {
        $('.report-item').removeClass('highlighted');
        $(el).closest('li').addClass('highlighted');
    }
</script>