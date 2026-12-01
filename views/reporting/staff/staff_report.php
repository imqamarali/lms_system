<div class="main-content">
    <div class="main-content-inner">
        <div class="page-content" style="margin: 6px;padding: 0px 10px;">

            <form id="searchform"
                style="display: flex;flex-direction: row-reverse;flex-wrap: nowrap;justify-content: flex-end;margin-top: -14px;"
                onsubmit="return getStaffReport();">

                <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />
                <input type="hidden" name="for" value="search" />

                <!-- Export Button (Excel Export) -->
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

                <div class="widget-toolbar" style="padding: 8px 10px;width: 13%;">
                    <select class="chosen-select" data-placeholder="Department" name="department" style="width:100%;">
                        <option value="">Select Department</option>
                        <?php foreach ($departments as $dept): ?>
                        <option value="<?= htmlspecialchars($dept['department_id']) ?>"
                            <?= isset($_POST['department']) && $_POST['department'] == $dept['department_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($dept['department_name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="widget-toolbar" style="padding: 8px 10px;width: 13%;">
                    <select class="chosen-select" data-placeholder="Designation" name="designation" style="width:100%;">
                        <option value="">Select Designation</option>
                        <?php foreach ($designations as $desig): ?>
                        <option value="<?= htmlspecialchars($desig['designation_id']) ?>"
                            <?= isset($_POST['designation']) && $_POST['designation'] == $desig['designation_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($desig['designation_name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="widget-toolbar" style="padding: 8px 10px;width: 13%;">
                    <select class="chosen-select" data-placeholder="Role" name="role" style="width:100%;">
                        <option value="">Select Role</option>
                        <?php foreach ($roles as $role): ?>
                        <option value="<?= htmlspecialchars($role['id']) ?>"
                            <?= isset($_POST['role']) && $_POST['role'] == $role['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($role['name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="widget-toolbar" style="padding: 8px 10px">
                    <input type="number" min="20" class="form-control" name="display_pages" value="20"
                        placeholder="Pages to Show?" />
                </div>
                <div class="widget-toolbar" style="padding: 8px 10px">
                    <input type="text" class="form-control" name="email" placeholder="Enter Email" />
                </div>
                <div class="widget-toolbar" style="padding: 8px 10px">
                    <input type="text" class="form-control" name="name" placeholder="Enter Staff Name" />
                </div>
                <div class="widget-toolbar" style="padding: 8px 10px">
                    <input type="text" class="form-control" name="staff_id" placeholder="Enter Staff ID" />
                </div>
            </form>

            <div class="row">
                <input type="hidden" id="current_page" name="page" value="1" />

                <div class="col-xs-12" id="table">
                    <table class="table table-striped table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>Sr No</th>
                                <th>Staff ID</th>
                                <th>Staff Name</th>
                                <th>Father Name</th>
                                <th>Email</th>
                                <th>Phone Number</th>
                                <th>Role</th>
                                <th>Designation</th>
                                <th>Department</th>
                                <th>DOB</th>
                                <th>DOJ</th>
                            </tr>
                        </thead>
                        <tbody id="staff_table_body">

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
function getStaffReport() {
    event.preventDefault();
    var formData = $('#searchform').serialize();
    $('#staff_table_body').html(
        '<tr><td style="text-align:center;" colspan="11"><div id="loader" style="text-align: center;"> <i class="ace-icon fa fa-spinner fa-spin blue" style="font-size: 35px"></i> </div></td></tr>'
        );

    // Add the current page to formData
    var page = $('#current_page').val() || 1;
    formData += '&page=' + page;

    // AJAX request
    $.ajax({
        url: 'index.php?r=reporting/staff_report',
        type: 'POST',
        data: formData,
        success: function(response) {
            $('#staff_table_body').html(response);
        },
        error: function(xhr, status, error) {
            $('#staff_table_body').html(`
                <div align="center">No data available in table <br> <br>
                            <img
                                src="<?= Yii::$app->request->baseUrl . "/system_images/addnewitem.svg" ?>" width="150"><br><br> <span
                                class="text-success bolds"><i class="fa fa-arrow-left"></i> Search with different
                                criteria.</span>
                            <div>
                    </div>
                </div>`);
        }
    });
}

function loadPage(page) {
    $('#current_page').val(page); // Set the current page
    getStaffReport(); // Reload data for the selected page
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
    a.download = 'staff_report_' + Math.floor((Math.random() * 9999999) + 1000000) + '.xls';
    a.click();

    var button = `<button type="button" id="export_to_excel" data-rel="tooltip" onclick="exportit()" title="Export Excel" class="fa fa-file icon-on-right bigger-110"
                        style="cursor: pointer; background: transparent; border: none;">
                    </button>`;
    $('#export').html(button);

}
</script>