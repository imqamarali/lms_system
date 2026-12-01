<div class="main-content">
    <div class="main-content-inner">
        <div class="page-content" style="margin: 6px;padding: 0px 10px;">
            
            <form id="searchform" style="display: flex;flex-direction: row-reverse;flex-wrap: nowrap;justify-content: flex-end;margin-top: -14px;" onsubmit="return getStudentReport();">

                <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />
                <input type="hidden" name="for" value="search" />
                
                <!-- Export Button (Excel Export) -->
                <div class="widget-toolbar" style="padding: 8px 10px" id="export">
                    <button type="button" id="export_to_excel" data-rel="tooltip"  title="Export Excel" onclick="exportit()" class="fa fa-file icon-on-right bigger-110"
                        style="cursor: pointer; background: transparent; border: none;">
                    </button>
                </div>
                
                
                <div class="widget-toolbar" style="padding: 8px 10px">
                    <button type="submit" class="ace-icon fa fa-search icon-on-right bigger-110"
                        style="cursor: pointer; background: transparent; border: none;"></button>
                </div>
                <div class="widget-toolbar" style="padding: 8px 10px; width: 200px;">
                    <input class="form-control" value="<?= date('Y-m-d'); ?>" name="day" type="date" >
                </div>
                
                <div class="widget-toolbar" style="padding: 8px 10px;display:none">
                    <input type="hidden" min="20" class="form-control" name="display_pages" value="20" placeholder="Pages to Show?" />
                </div>
            </form>

            <div class="row">
                <input type="hidden" id="current_page" name="page" value="1" />

                <div class="col-xs-12" id="table">
                    <table class="table table-striped table-bordered table-hover">
                        <thead>
                            <tr>
                                <th style="text-align:center" rowspan="2">Sr No</th>
                                <th style="text-align:center" colspan="3">Class Details</th>
                                <th style="text-align:center" colspan="3">Total Present</th>
                                <th style="text-align:center" colspan="3">Total Absents</th>
                                <th style="text-align:center" rowspan="2">Present %</th>
                                <th style="text-align:center" rowspan="2">Absent %</th>
                            </tr>
                            
                            <tr>
                                <th style="text-align:center">Name</th>
                                <th style="text-align:center">Section</th>
                                <th style="text-align:center">Students</th>
                                <th style="text-align:center">Male</th>
                                <th style="text-align:center">Female</th>
                                <th style="text-align:center">Total</th>
                                <th style="text-align:center">Male</th>
                                <th style="text-align:center">Female</th>
                                <th style="text-align:center">Total</th>
                            </tr>
                        </thead>
                        <tbody id="student_table_body">
                            
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
function getStudentReport() {
    event.preventDefault();
    var formData = $('#searchform').serialize();
    $('#student_table_body').html('<tr><td style="text-align:center;" colspan="12"><div id="loader" style="text-align: center;"> <i class="ace-icon fa fa-spinner fa-spin blue" style="font-size: 35px"></i> </div></td></tr>');
    
    // Add the current page to formData
    var page = $('#current_page').val() || 1;
    formData += '&page=' + page;

    // AJAX request
    $.ajax({
        url: 'index.php?r=reporting/daily_attendance_report',
        type: 'POST',
        data: formData,
        success: function(response) {
            $('#student_table_body').html(response);
        },
        error: function(xhr, status, error) {
            $('#student_table_body').html(`
                <tr>
                    <td colspan="12">
                        <div align="center"">No data available in table <br> <br>
                                <img
                                    src="<?= Yii::$app->request->baseUrl ."/system_images/addnewitem.svg" ?>" width="150"><br><br> <span
                                    class="text-success bolds"><i class="fa fa-arrow-left"></i> Searce with different
                                    criteria.</span>
                        </div>
                    </td>
                </tr>`);
        }
    });
}

function exportit() {
    $('#export').html('<div id="loader" style="text-align: center;"> <i class="ace-icon fa fa-spinner fa-spin blue" style="font-size: 20px"></i> </div>');
    
    var data_type = 'data:application/vnd.ms-excel';
    var table_div = document.getElementById('table');
    var table_html = table_div.outerHTML.replace(/ /g, '%20');

    var a = document.createElement('a');
    a.href = data_type + ', ' + table_html;
    a.download = 'exported_table_' + Math.floor((Math.random() * 9999999) + 1000000) + '.xls';
    a.click();
    
    var button = `<button type="button" id="export_to_excel" data-rel="tooltip" onclick="exportit()" title="Export Excel" class="fa fa-file icon-on-right bigger-110"
                        style="cursor: pointer; background: transparent; border: none;">
                    </button>`;
    $('#export').html(button);
       
}
</script>