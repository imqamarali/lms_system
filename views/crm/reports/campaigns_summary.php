<div class="main-content">
    <div class="main-content-inner">
        <div class="page-content" style="margin: 6px;padding: 0px 10px;">
            <form id="searchform"
                style="display: flex;flex-direction: row-reverse;flex-wrap: nowrap;justify-content: flex-end;margin-top: -14px;"
                onsubmit="return getReport();">
                <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />
                <input type="hidden" name="page" id="current_page" value="1" />
                <div class="widget-toolbar" style="padding: 8px 10px" id="export"><button type="button"
                        onclick="exportit()" class="fa fa-file bigger-110"
                        style="cursor: pointer; background: transparent; border: none;"></button></div>
                <div class="widget-toolbar" style="padding: 8px 10px"><button type="submit"
                        class="ace-icon fa fa-search bigger-110"
                        style="cursor: pointer; background: transparent; border: none;"></button></div>
                <div class="widget-toolbar" style="padding: 8px 10px"><input type="number" min="20" class="form-control"
                        name="display_pages" value="20" /></div>
                <div class="widget-toolbar" style="padding: 8px 10px"><input type="date" class="form-control"
                        name="date_to" /></div>
                <div class="widget-toolbar" style="padding: 8px 10px"><input type="date" class="form-control"
                        name="date_from" /></div>
                <div class="widget-toolbar" style="padding: 8px 10px">
                    <select class="form-control" name="status">
                        <option value="">All Status</option>
                        <option value="planning">Planning</option>
                        <option value="active">Active</option>
                        <option value="paused">Paused</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
                <div class="widget-toolbar" style="padding: 8px 10px">
                    <select class="form-control" name="type">
                        <option value="">All Types</option>
                        <option value="email">Email</option>
                        <option value="sms">SMS</option>
                        <option value="social">Social</option>
                        <option value="webinar">Webinar</option>
                        <option value="event">Event</option>
                    </select>
                </div>
            </form>

            <div class="row">
                <div class="col-xs-12" id="table">
                    <table class="table table-striped table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>Sr No</th>
                                <th>Code</th>
                                <th>Name</th>
                                <th>Type</th>
                                <th>Status</th>
                                <th>Budget</th>
                                <th>Cost</th>
                                <th>Revenue</th>
                                <th>ROI</th>
                                <th>Conversion</th>
                            </tr>
                        </thead>
                        <tbody id="report_table_body"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        getReport();
    });

    function getReport() {
        event.preventDefault();
        $('#report_table_body').html(
            '<tr><td colspan="10" style="text-align:center;"><i class="ace-icon fa fa-spinner fa-spin blue" style="font-size: 35px"></i></td></tr>'
        );
        $.ajax({
            url: 'index.php?r=crm/campaigns-summary-report',
            type: 'POST',
            data: $('#searchform').serialize(),
            success: function(response) {
                $('#report_table_body').html(response);
            }
        });
    }

    function loadPage(page) {
        $('#current_page').val(page);
        getReport();
    }

    function exportit() {
        $('#export').html('<i class="fa fa-spinner fa-spin blue"></i>');
        var a = document.createElement('a');
        a.href = 'data:application/vnd.ms-excel, ' + document.getElementById('table').outerHTML.replace(/ /g, '%20');
        a.download = 'campaigns_summary_' + Date.now() + '.xls';
        a.click();
        $('#export').html(
            '<button type="button" onclick="exportit()" class="fa fa-file bigger-110" style="cursor: pointer; background: transparent; border: none;"></button>'
        );
    }
</script>