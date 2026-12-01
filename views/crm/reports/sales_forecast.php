<div class="main-content">
    <div class="main-content-inner">
        <div class="page-content" style="margin: 6px;padding: 0px 10px;">
            <form id="searchform"
                style="display: flex;flex-direction: row-reverse;flex-wrap: nowrap;justify-content: flex-end;margin-top: -14px;"
                onsubmit="return getReport();">
                <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />
                <div class="widget-toolbar" style="padding: 8px 10px" id="export"><button type="button"
                        onclick="exportit()" class="fa fa-file bigger-110"
                        style="cursor: pointer; background: transparent; border: none;"></button></div>
                <div class="widget-toolbar" style="padding: 8px 10px"><button type="submit"
                        class="ace-icon fa fa-search bigger-110"
                        style="cursor: pointer; background: transparent; border: none;"></button></div>
                <div class="widget-toolbar" style="padding: 8px 10px">
                    <select class="form-control" name="period">
                        <option value="this_month">This Month</option>
                        <option value="next_month">Next Month</option>
                        <option value="this_quarter">This Quarter</option>
                    </select>
                </div>
            </form>

            <div class="row">
                <div class="col-xs-12" id="table">
                    <table class="table table-striped table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>Sr No</th>
                                <th>Stage</th>
                                <th>Count</th>
                                <th>Total Amount</th>
                                <th>Weighted Amount</th>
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
            '<tr><td colspan="5" style="text-align:center;"><i class="ace-icon fa fa-spinner fa-spin blue" style="font-size: 35px"></i></td></tr>'
        );
        $.ajax({
            url: 'index.php?r=crm/sales-forecast-report',
            type: 'POST',
            data: $('#searchform').serialize(),
            success: function(response) {
                $('#report_table_body').html(response);
            }
        });
    }

    function exportit() {
        $('#export').html('<i class="fa fa-spinner fa-spin blue"></i>');
        var a = document.createElement('a');
        a.href = 'data:application/vnd.ms-excel, ' + document.getElementById('table').outerHTML.replace(/ /g, '%20');
        a.download = 'sales_forecast_' + Date.now() + '.xls';
        a.click();
        $('#export').html(
            '<button type="button" onclick="exportit()" class="fa fa-file bigger-110" style="cursor: pointer; background: transparent; border: none;"></button>'
        );
    }
</script>