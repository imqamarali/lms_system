<div class="main-content">
    <div class="main-content-inner">
        <div class="page-content" style="margin: 6px;padding: 0px 10px;">

            <form id="searchform"
                style="display: flex;flex-direction: row-reverse;flex-wrap: nowrap;justify-content: flex-end;margin-top: -14px;"
                onsubmit="return getPayrollReport();">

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
                    <select class="chosen-select" data-placeholder="Status" name="status" style="width:100%;">
                        <option value="">Select Status</option>
                        <option value="Paid">Paid</option>
                        <option value="Unpaid">Unpaid</option>
                        <option value="Pending">Pending</option>
                    </select>
                </div>

                <div class="widget-toolbar" style="padding: 8px 10px;width: 13%;">
                    <select class="chosen-select" data-placeholder="Department" name="department" style="width:100%;">
                        <option value="">Select Department</option>
                        <?php foreach ($departments as $dept): ?>
                            <option value="<?= htmlspecialchars($dept['department_id']) ?>">
                                <?= htmlspecialchars($dept['department_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="widget-toolbar" style="padding: 8px 10px;width: 13%;">
                    <select class="chosen-select" data-placeholder="Designation" name="designation" style="width:100%;">
                        <option value="">Select Designation</option>
                        <?php foreach ($designations as $desig): ?>
                            <option value="<?= htmlspecialchars($desig['designation_id']) ?>">
                                <?= htmlspecialchars($desig['designation_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="widget-toolbar" style="padding: 8px 10px;width: 13%;">
                    <select class="chosen-select" data-placeholder="Role" name="role" style="width:100%;">
                        <option value="">Select Role</option>
                        <?php foreach ($roles as $role): ?>
                            <option value="<?= htmlspecialchars($role['id']) ?>">
                                <?= htmlspecialchars($role['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="widget-toolbar" style="padding: 8px 10px;width: 10%;">
                    <select class="chosen-select" data-placeholder="Year" name="year" style="width:100%;">
                        <option value="">Select Year</option>
                        <?php
                        $years = [];
                        foreach ($periods as $period) {
                            if (!in_array($period['year'], $years)) {
                                $years[] = $period['year'];
                            }
                        }
                        rsort($years);
                        foreach ($years as $year): ?>
                            <option value="<?= htmlspecialchars($year) ?>">
                                <?= htmlspecialchars($year) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="widget-toolbar" style="padding: 8px 10px;width: 10%;">
                    <select class="chosen-select" data-placeholder="Month" name="month" style="width:100%;">
                        <option value="">Select Month</option>
                        <?php
                        $months = [
                            1 => 'January',
                            2 => 'February',
                            3 => 'March',
                            4 => 'April',
                            5 => 'May',
                            6 => 'June',
                            7 => 'July',
                            8 => 'August',
                            9 => 'September',
                            10 => 'October',
                            11 => 'November',
                            12 => 'December'
                        ];
                        foreach ($months as $num => $name): ?>
                            <option value="<?= $num ?>">
                                <?= $name ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="widget-toolbar" style="padding: 8px 10px">
                    <input type="number" min="20" class="form-control" name="display_pages" value="20"
                        placeholder="Pages to Show?" />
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
                                <th>Role</th>
                                <th>Designation</th>
                                <th>Department</th>
                                <th>Period</th>
                                <th>Basic Salary</th>
                                <th>Allowances</th>
                                <th>Deductions</th>
                                <th>Gross Salary</th>
                                <th>Net Salary</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="payroll_table_body">

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
    function getPayrollReport() {
        event.preventDefault();
        var formData = $('#searchform').serialize();
        $('#payroll_table_body').html(
            '<tr><td style="text-align:center;" colspan="13"><div id="loader" style="text-align: center;"> <i class="ace-icon fa fa-spinner fa-spin blue" style="font-size: 35px"></i> </div></td></tr>'
        );

        // Add the current page to formData
        var page = $('#current_page').val() || 1;
        formData += '&page=' + page;

        // AJAX request
        $.ajax({
            url: 'index.php?r=reporting/payroll',
            type: 'POST',
            data: formData,
            success: function(response) {
                $('#payroll_table_body').html(response);
            },
            error: function(xhr, status, error) {
                $('#payroll_table_body').html(`
                <tr><td colspan="13" style="text-align:center;">
                    <div align="center">No data available in table <br> <br>
                        <img src="<?= Yii::$app->request->baseUrl . "/system_images/addnewitem.svg" ?>" width="150"><br><br> 
                        <span class="text-success bolds"><i class="fa fa-arrow-left"></i> Search with different criteria.</span>
                    </div>
                </td></tr>`);
            }
        });
    }

    function loadPage(page) {
        $('#current_page').val(page); // Set the current page
        getPayrollReport(); // Reload data for the selected page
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
        a.download = 'payroll_report_' + Math.floor((Math.random() * 9999999) + 1000000) + '.xls';
        a.click();

        var button = `<button type="button" id="export_to_excel" data-rel="tooltip" onclick="exportit()" title="Export Excel" class="fa fa-file icon-on-right bigger-110"
                        style="cursor: pointer; background: transparent; border: none;">
                    </button>`;
        $('#export').html(button);
    }
</script>