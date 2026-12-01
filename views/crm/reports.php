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
        background: linear-gradient(to right, rgba(255, 255, 255, 0) 0%, rgba(200, 200, 200, 0.4) 50%, rgba(255, 255, 255, 0) 100%);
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
                <li class="active">CRM Reports</li>
            </ul>
            <div class="widget-toolbar" style=" width: 250px;">
                <select class="chosen-select" data-placeholder="Report Categories" id="report_type" name="report_type"
                    required onchange="getReport()">
                    <option value="">Select Report Type</option>
                    <option value="leads">Leads Reports</option>
                    <option value="contacts">Contacts Reports</option>
                    <option value="accounts">Accounts Reports</option>
                    <option value="opportunities">Opportunities Reports</option>
                    <option value="activities">Activities Reports</option>
                    <option value="cases">Cases Reports</option>
                    <option value="campaigns">Campaigns Reports</option>
                </select>
            </div>
        </div>

        <div class="page-content" style="padding: 0;">
            <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>">

            <!-- Reports container with shimmer effect -->
            <div class="profile-user-info profile-user-info-striped"
                style="margin-top: 20px; font-size: small; margin:5px;margin-right:5px;">
                <div class="profile-info-name" style="text-align:left" id="reports">

                </div>
            </div>

            <div class="profile-user-info profile-user-info-striped" style="border:none; padding: 0px;margin: 5px;">
                <div class="row">
                    <div id="partial_view" style="padding: 10px">
                        <div align="center">
                            <br><br>
                            <img src="<?= Yii::$app->request->baseUrl . "/system_images/addnewitem.svg" ?>" width="150">
                            <br><br>
                            <span class="text-success bolds">
                                <i class="fa fa-arrow-left"></i> Select a report category from above dropdown
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function getReport() {
        var reportType = document.getElementById('report_type').value;
        if (!reportType) {
            setbodydef();
            return;
        }

        var csrfToken = document.querySelector('input[name="_csrf"]').value;
        $('#reports').html('');
        $('#reports').addClass('loading');

        $.ajax({
            url: 'index.php?r=crm/getcrmreports',
            type: 'POST',
            data: {
                report_type: reportType,
                _csrf: csrfToken
            },
            success: function(response) {
                $('#reports').html(response);
                $('#reports').removeClass('loading');
            },
            error: function(xhr, status, error) {
                $('#reports').html('<div style="text-align:center;">No Report found</div>');
                $('#reports').removeClass('loading');
            }
        });
    }

    function loadPartialView(url) {
        $('#partial_view').html(
            '<div style="text-align:center;"><div id="loader" style="text-align: center;"> <i class="ace-icon fa fa-spinner fa-spin blue" style="font-size: 20px"></i> </div></div>'
        );
        $('#partial_view').addClass('loading');

        $.ajax({
            url: url,
            type: 'GET',
            success: function(response) {
                $('#partial_view').html(response);
                $('#partial_view').removeClass('loading');
            },
            error: function(xhr, status, error) {
                setbodydef();
            }
        });
    }

    function setbodydef() {
        $('#partial_view').html(`
            <div align="center">
                <br><br>
                <img src="<?= Yii::$app->request->baseUrl . "/system_images/addnewitem.svg" ?>" width="150">
                <br><br>
                <span class="text-success bolds">
                    <i class="fa fa-arrow-left"></i> Select a report category from above dropdown
                </span>
            </div>
        `);
        $('#partial_view').removeClass('loading');
    }
</script>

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
</script>

<style>
    /* Add custom styles for the highlighted item */
    .report-item.highlighted {
        text-decoration: underline;
        color: forestgreen;
    }

    .reportlists {
        /* list-style: none; */
        padding: 0;
        margin: 0;
        display: flex;
        flex-wrap: wrap;
        gap: 0px;
    }

    .report-item {
        padding: 0;
    }

    .report-item a {
        display: block;
        padding: 0px 20px;
        transition: all 0.3s;
        text-decoration: none;
        border-color: #428bca;
        color: #428bca;
    }

    .report-item a:hover {
        border-color: #428bca;
        color: #428bca;
        text-decoration: underline;
    }

    .report-item a i {
        margin-right: 8px;
        color: #428bca;
    }
</style>