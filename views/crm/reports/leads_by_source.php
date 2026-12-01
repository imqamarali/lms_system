<div class="main-content">
    <div class="main-content-inner">
        <div class="page-content" style="margin: 6px;padding: 0px 10px;">

            <form id="searchform"
                style="display: flex;flex-direction: row-reverse;flex-wrap: nowrap;justify-content: flex-end;margin-top: -14px;"
                onsubmit="return getReport();">

                <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />

                <div class="widget-toolbar" style="padding: 8px 10px" id="export">
                    <button type="button" id="export_to_excel" data-rel="tooltip" title="Export Excel"
                        onclick="exportit()" class="fa fa-file icon-on-right bigger-110"
                        style="cursor: pointer; background: transparent; border: none;">
                    </button>
                </div>

                <div class="widget-toolbar" style="padding: 8px 10px">
                    <button type="submit" class="ace-icon fa fa-search icon-on-right bigger-110"
                        style="cursor: pointer; background: transparent; border: none;"></button>
                </div>

                <div class="widget-toolbar" style="padding: 8px 10px">
                    <input type="date" class="form-control" name="date_to" placeholder="Date To" />
                </div>

                <div class="widget-toolbar" style="padding: 8px 10px">
                    <input type="date" class="form-control" name="date_from" placeholder="Date From" />
                </div>

            </form>

            <div class="row">
                <div class="col-xs-12" id="table">
                    <table class="table table-striped table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>Sr No</th>
                                <th>Lead Source</th>
                                <th>Total Leads</th>
                                <th>Average Score</th>
                                <th>Percentage</th>
                            </tr>
                        </thead>
                        <tbody id="report_table_body">
                        </tbody>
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
        var formData = $('#searchform').serialize();
        $('#report_table_body').html(
            '<tr><td style="text-align:center;" colspan="5"><div id="loader" style="text-align: center;"> <i class="ace-icon fa fa-spinner fa-spin blue" style="font-size: 35px"></i> </div></td></tr>'
        );

        $.ajax({
            url: 'index.php?r=crm/leads-by-source-report',
            type: 'POST',
            data: formData,
            success: function(response) {
                $('#report_table_body').html(response);
            },
            error: function() {
                $('#report_table_body').html(
                    '<tr><td colspan="5" style="text-align:center;">No data available</td></tr>');
            }
        });
    }

    function exportit() {
        $('#export').html(
            '<div id="loader" style="text-align: center;"> <i class="ace-icon fa fa-spinner fa-spin blue" style="font-size: 20px"></i> </div>'
        );
        var data_type = 'data:application/vnd.ms-excel';
        var table_div = document.getElementById('table');
        var table_html = table_div.outerHTML.replace(/ /g, '%20');
        var a = document.createElement('a');
        a.href = data_type + ', ' + table_html;
        a.download = 'leads_by_source_' + Math.floor((Math.random() * 9999999) + 1000000) + '.xls';
        a.click();
        $('#export').html(
            '<button type="button" id="export_to_excel" data-rel="tooltip" onclick="exportit()" title="Export Excel" class="fa fa-file icon-on-right bigger-110" style="cursor: pointer; background: transparent; border: none;"></button>'
        );
    }
</script>