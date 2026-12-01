<div class="main-content">
    <div class="main-content-inner">
        <div class="page-content" style="margin: 6px;padding: 0px 10px;">
            <!-- Export Button (Excel Export) -->
            
            <div class="row">
                <input type="hidden" id="current_page" name="page" value="1" />

                <div class="col-xs-12" id="table">
                    <table class="table table-striped table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>Sr No</th>
                                <th>Class</th>
                                <th>Sections</th>
                                <th>Students</th>
                            </tr>
                        </thead>
                        <tbody id="tbody">
                            
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
loadPage(1);
function getData() {
    var formData = '';
    $('#tbody').html('<tr><td style="text-align:center;" colspan="9"><div id="loader" style="text-align: center;"> <i class="ace-icon fa fa-spinner fa-spin blue" style="font-size: 35px"></i> </div></td></tr>');
    var page = $('#current_page').val() || 1;
    formData += 'page=' + page;

    $.ajax({
        url: 'index.php?r=reporting/student_classsection',
        type: 'POST',
        data: formData,
        success: function(response) {
            $('#tbody').html(response);
        },
        error: function(xhr, status, error) {
            $('#tbody').html(`
                <tr>
                    <td colspan="5">
                        <div align="center">No data available in table <br> <br>
                                    <img
                                        src="<?= Yii::$app->request->baseUrl ."/system_images/addnewitem.svg" ?>" width="150"><br><br> <span
                                        class="text-success bolds"><i class="fa fa-arrow-left"></i> Searce with different
                                        criteria.</span>
                                    <div>
                            </div>
                        </div>
                    </td>
                </tr>
            `);
        }
    });
}

function loadPage(page) {
    
    $('#current_page').val(page);
    getData();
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
    
    var button = `<button type="button" id="export_to_excel" data-rel="tooltip" onclick="getStudentReport(1);" title="Export Excel" class="fa fa-file icon-on-right bigger-110"
                        style="cursor: pointer; background: transparent; border: none;">
                    </button>`;
    $('#export').html(button);
       
}
</script>