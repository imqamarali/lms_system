<div class="main-content">
    <div class="main-content-inner">
        
        <div class="page-content" style="margin: 6px;padding: 0px 10px;">
            
            <form id="searchform" style="display: flex;flex-direction: row-reverse;flex-wrap: nowrap;justify-content: flex-end;margin-top: -14px;" onsubmit="return getAttendanceReport();">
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
                <div class="widget-toolbar" style="padding: 8px 10px;width: 13%;">
                    <select class="chosen-select" data-placeholder="Month" name="month" id="month-dropdown" style="width: 100%;">
                        <option value="">Select Month</option>
                    </select>
                </div>
                
                <div class="widget-toolbar" style="padding: 8px 10px;width: 13%;">
                    <select class="chosen-select" data-placeholder="Year" name="year" id="year-dropdown" style="width: 100%;">
                        <option value="">Select Year</option>
                        <?php foreach ($years as $year): ?>
                            <option value="<?= htmlspecialchars($year) ?>"><?= htmlspecialchars($year) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="widget-toolbar" style="padding: 8px 10px;width: 13%;">
                    <select class="chosen-select" data-placeholder="Role" name="role" id="role-dropdown" style="width: 100%;">
                        <?php foreach ($staff as $st): ?>
                            <option value="<?= htmlspecialchars($st['id']) ?>"><?= htmlspecialchars($st['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                
                <div class="widget-toolbar" style="padding: 8px 10px; display:none">
                    <input type="text" min="20" class="form-control" name="display_pages" value="20" placeholder="Pages to Show?" />
                </div>
            </form>

            <div class="row">
                <input type="hidden" id="current_page" name="page" value="1" />

                <div class="col-xs-12" id="table1">
                    <table class="table table-striped table-bordered table-hover">
                        <thead>
                            <tr id="days-header">
                                <!--<div style="width: 67%" ></div>-->
                                
                            </tr>
                        </thead>
                         <!--style="margin: 70px;"-->
                        <tbody id="student_table_body">
                            <tr>
                                <td>
                                    <div align="center">No data available in table <br> <br>
                                        <img
                                            src="<?= Yii::$app->request->baseUrl ."/system_images/addnewitem.svg" ?>" width="150"><br><br> <span
                                            class="text-success bolds"><i class="fa fa-arrow-left"></i> Searce with different
                                            criteria.</span>
                                        <div></div>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
function getAttendanceReport() {
    event.preventDefault();
    var selectedYear = document.getElementById('year-dropdown').value;
    var selectedMonth = document.getElementById('month-dropdown').value;
    var daysInMonth = new Date(selectedYear, selectedMonth, 0).getDate();
    var formData = $('#searchform').serialize();
    $('#student_table_body').html('<tr><td style="text-align:center;" colspan="'+(daysInMonth+8)+'"><div id="loader" style="text-align: center;"> <i class="ace-icon fa fa-spinner fa-spin blue" style="font-size: 35px"></i> </div></td></tr>');
    
    var page = $('#current_page').val() || 1;
    formData += '&page=' + page;
    formData += '&colspans='+ daysInMonth+8;

    $.ajax({
        url: 'index.php?r=reporting/staff_attendance_report',
        type: 'POST',
        data: formData,
        success: function(response) {
            $('#student_table_body').html(response);
        },
        error: function(xhr, status, error) {
            $('#student_table_body').html(`
                <tr>
                    <td colspan="${daysInMonth+8}">
                        <div align="center">No data available in table <br> <br>
                            <img
                                src="<?= Yii::$app->request->baseUrl ."/system_images/addnewitem.svg" ?>" width="150"><br><br> <span
                                class="text-success bolds"><i class="fa fa-arrow-left"></i> Searce with different
                                criteria.</span>
                            <div></div>
                        </div>
                    </td>
                </tr>
            `);
        }
    });
}

document.getElementById('year-dropdown').addEventListener('change', updateTable);
document.getElementById('month-dropdown').addEventListener('change', updateTable);

function updateTable() {
    var selectedYear = document.getElementById('year-dropdown').value;
    var selectedMonth = document.getElementById('month-dropdown').value;

    if (selectedYear && selectedMonth) {
        var daysInMonth = new Date(selectedYear, selectedMonth, 0).getDate();
        var daysHeader = document.getElementById('days-header');
        var studentTableBody = document.getElementById('student_table_body');

        daysHeader.innerHTML = `<th style="font-size: small;text-align: center;vertical-align: middle;">#</th><th style="font-size: small;text-align: center;vertical-align: middle;" >Students</th><th style="font-size: small;text-align: center;vertical-align: middle;">%</th><th style="font-size: small;text-align: center;vertical-align: middle;">P</th><th style="font-size: small;text-align: center;vertical-align: middle;">L</th><th style="font-size: small;text-align: center;vertical-align: middle;">A</th style="font-size: small;text-align: center;vertical-align: middle;"><th style="font-size: small;text-align: center;vertical-align: middle;">H</th><th style="font-size: small;text-align: center;vertical-align: middle;">F</th>`; 
        
        for (var i = 1; i <= daysInMonth; i++) {
            var dayName = getDayName(new Date(selectedYear, selectedMonth - 1, i));
            var th = document.createElement('th');
            th.style = "font-size: small;text-align: center;vertical-align: middle;";
            th.textContent = dayName.slice(0, 3) + " " + i;
            daysHeader.appendChild(th);
        }
        studentTableBody.innerHTML = `<tr>
                                            <td colspan="${daysInMonth+8}">
                                                <div align="center">No data available in table <br> <br>
                                                    <img
                                                        src="<?= Yii::$app->request->baseUrl ."/system_images/addnewitem.svg" ?>" width="150"><br><br> <span
                                                        class="text-success bolds"><i class="fa fa-arrow-left"></i> Searce with different
                                                        criteria.</span>
                                                    <div></div>
                                                </div>
                                            </td>
                                        </tr>`;
    }
}

function getDayName(date) {
    var dayNames = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
    return dayNames[date.getDay()];
}

updateTable();



document.getElementById('year-dropdown').addEventListener('change', function() {
    var selectedYear = this.value;
    var months = <?= json_encode($months) ?>;
    var monthDropdown = document.getElementById('month-dropdown');
    monthDropdown.innerHTML = '<option value="">Select Month</option>';

    if (selectedYear && months[selectedYear]) {
        months[selectedYear].forEach(function(month) {
            var option = document.createElement('option');
            option.value = month;
            option.textContent = getMonthName(month);
            monthDropdown.appendChild(option);
        });
    }
});

function getMonthName(month) {
    var monthStr = month.toString().padStart(2, '0');
    var monthNames = {
        '01': 'January', '02': 'February', '03': 'March', '04': 'April',
        '05': 'May', '06': 'June', '07': 'July', '08': 'August',
        '09': 'September', '10': 'October', '11': 'November', '12': 'December'
    };
    return monthNames[monthStr];
}
function exportit() {
    $('#export').html('<div id="loader" style="text-align: center;"> <i class="ace-icon fa fa-spinner fa-spin blue" style="font-size: 20px"></i> </div>');
    
    var data_type = 'data:application/vnd.ms-excel';
    var table_div = document.getElementById('table1');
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