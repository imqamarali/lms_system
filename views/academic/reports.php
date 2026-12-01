<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    #reports_list {
        position: relative;
        overflow: hidden;
        background: #f0f0f0;
        border-radius: 5px;
        padding: 10px 5px;
        margin-bottom: 10px;
    }

    #reports_list.loading::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(to right, rgba(255, 255, 255, 0) 0%, rgba(200, 200, 200, 0.4) 50%, rgba(255, 255, 255, 0) 100%);
        animation: shimmer 1.5s infinite ease-in-out;
        z-index: 1;
    }

    @keyframes shimmer {
        0% {
            left: -100%;
        }

        100% {
            left: 100%;
        }
    }

    .reportlists {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .report-item {
        display: inline-block;
        padding: 8px 10px;
    }

    .report-item a {
        text-decoration: none;
        color: #333;
        font-size: 13px;
        transition: all 0.2s;
    }

    .report-item a:hover {
        color: #478FCA;
        text-decoration: none;
    }

    .report-item.highlighted a {
        text-decoration: underline;
        color: forestgreen;
        font-weight: bold;
    }

    .report-item i {
        margin-right: 5px;
        color: #478FCA;
    }

    #report_content.loading {
        position: relative;
        min-height: 300px;
    }

    #report_content.loading::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(to right, rgba(255, 255, 255, 0) 0%, rgba(200, 200, 200, 0.4) 50%, rgba(255, 255, 255, 0) 100%);
        animation: shimmer 1.5s infinite ease-in-out;
        z-index: 1;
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
                    <a href="index.php?r=academic/dashboard">Academic</a>
                </li>
                <li class="active">Academic Reports</li>
            </ul>
        </div>

        <div class="page-content" style="padding: 0;">
            <!-- Reports List Container -->
            <div class="profile-user-info profile-user-info-striped"
                style="margin-top: 20px; font-size: small; margin: 5px; margin-right: 5px;">
                <div class="profile-info-name" style="text-align: left;" id="reports_list">
                    <ul class="reportlists">
                        <?php
                        $reports = [
                            ['id' => 'classes', 'title' => 'Classes Report', 'icon' => 'fa-building'],
                            ['id' => 'subjects', 'title' => 'Subjects Report', 'icon' => 'fa-book'],
                            ['id' => 'timetable', 'title' => 'Timetable Report', 'icon' => 'fa-calendar'],
                            ['id' => 'teachers', 'title' => 'Teachers Workload', 'icon' => 'fa-user'],
                            ['id' => 'students', 'title' => 'Students Report', 'icon' => 'fa-users'],
                            ['id' => 'sections', 'title' => 'Sections Report', 'icon' => 'fa-th'],
                            ['id' => 'class-teachers', 'title' => 'Class Teachers', 'icon' => 'fa-user-tie'],
                            ['id' => 'subject-groups', 'title' => 'Subject Groups', 'icon' => 'fa-layer-group'],
                            ['id' => 'attendance', 'title' => 'Attendance Report', 'icon' => 'fa-check-square'],
                        ];

                        foreach ($reports as $report):
                        ?>
                            <li class="col-lg-3 report-item" id="item_<?= $report['id'] ?>">
                                <a href="javascript:void(0);"
                                    onclick="loadReport('<?= $report['id'] ?>'); highlightItem(this);">
                                    <i class="fa <?= $report['icon'] ?>"></i> <?= $report['title'] ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

            <!-- Report Content Section -->
            <div class="profile-user-info profile-user-info-striped" style="border: none; padding: 0px; margin: 5px;">
                <div class="row">
                    <div id="report_content" style="padding: 10px">
                        <div align="center">
                            No data available in table<br><br>
                            <img src="<?= Yii::$app->request->baseUrl . "/system_images/addnewitem.svg" ?>"
                                width="150"><br><br>
                            <span class="text-success bolds">
                                <i class="fa fa-arrow-left"></i> Select a report from the list above.
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function highlightItem(clickedElement) {
        // Remove 'highlighted' class from all li elements
        var allItems = document.querySelectorAll('.report-item');
        allItems.forEach(function(item) {
            item.classList.remove('highlighted');
        });

        // Add 'highlighted' class to the clicked li element
        var liItem = clickedElement.closest('li');
        liItem.classList.add('highlighted');
    }

    function loadReport(reportId) {
        // Show loading state
        $('#report_content').html(
            '<div style="text-align:center; padding: 40px;">' +
            '<div id="loader" style="text-align: center;">' +
            '<i class="ace-icon fa fa-spinner fa-spin blue" style="font-size: 30px"></i>' +
            '</div>' +
            '<p style="margin-top: 15px; color: #888;">Loading report...</p>' +
            '</div>'
        );
        $('#report_content').addClass('loading');

        // Load report via AJAX
        $.ajax({
            url: 'index.php?r=academic/load-report',
            type: 'POST',
            data: {
                report_id: reportId,
                _csrf: '<?= Yii::$app->request->getCsrfToken() ?>'
            },
            success: function(response) {
                $('#report_content').html(response);
                $('#report_content').removeClass('loading');
            },
            error: function(xhr, status, error) {
                $('#report_content').html(
                    '<div align="center">' +
                    'Error loading report<br><br>' +
                    '<img src="<?= Yii::$app->request->baseUrl . "/system_images/addnewitem.svg" ?>" width="150"><br><br>' +
                    '<span class="text-danger bolds"><i class="fa fa-exclamation-triangle"></i> Failed to load report. Please try again.</span>' +
                    '</div>'
                );
                $('#report_content').removeClass('loading');
            }
        });
    }
</script>

<?php if (Yii::$app->session->hasFlash('success')): ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '<?= Yii::$app->session->getFlash('success') ?>',
            timer: 3000,
            showConfirmButton: false
        });
    </script>
<?php endif; ?>

<?php if (Yii::$app->session->hasFlash('error')): ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: '<?= Yii::$app->session->getFlash('error') ?>',
            timer: 3000,
            showConfirmButton: false
        });
    </script>
<?php endif; ?>