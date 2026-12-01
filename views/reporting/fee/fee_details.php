<div class="main-content">
    <div class="main-content-inner">
        <div class="page-content" style="margin: 6px;padding: 0px 10px;">

            <!-- Filter Form -->
            <form id="searchform"
                style="display: flex;flex-direction: row-reverse;flex-wrap: nowrap;justify-content: flex-end;margin-top: -14px;"
                onsubmit="return getFeeReport();">

                <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />
                <input type="hidden" name="for" value="search" />

                <!-- Export Button -->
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
                    <select class="chosen-select" data-placeholder="Payment Mode" name="payment_mode"
                        style="width:100%;">
                        <option value="">Select Mode</option>
                        <option value="cash">Cash</option>
                        <option value="cheque">Cheque</option>
                        <option value="online">Online</option>
                        <option value="card">Card</option>
                    </select>
                </div>


                <?= Yii::$app->Component->ClassSectionFields(); ?>

                <div class="widget-toolbar" style="padding: 8px 10px;width: 10%;">
                    <select class="chosen-select" data-placeholder="Year" name="year" style="width:100%;">
                        <option value="">Select Year</option>
                        <?php
                        $currentYear = date('Y');
                        for ($y = $currentYear; $y >= $currentYear - 5; $y--):
                        ?>
                        <option value="<?= $y ?>"><?= $y ?></option>
                        <?php endfor; ?>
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
                        <option value="<?= $num ?>"><?= $name ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="widget-toolbar" style="padding: 8px 10px">
                    <input type="number" min="20" class="form-control" name="display_pages" value="20"
                        placeholder="Pages to Show?" />
                </div>
                <div class="widget-toolbar" style="padding: 8px 10px">
                    <input type="text" class="form-control" name="admission_no" placeholder="Admission Number" />
                </div>
            </form>

            <!-- Summary Statistics -->
            <div id="summary-section" style="display: none; margin-top: 20px; margin-bottom: 20px;">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="row">
                            <!-- Total Payments -->
                            <div class="col-xs-12 col-sm-6 col-md-3">
                                <div class="widget-box">
                                    <div class="widget-header widget-header-flat widget-header-small">
                                        <h5 class="widget-title">
                                            <i class="ace-icon fa fa-list"></i>
                                            Total Payments
                                        </h5>
                                    </div>
                                    <div class="widget-body">
                                        <div class="widget-main padding-6">
                                            <h3 class="blue" id="summary-payments">0</h3>
                                            <small class="grey">Payment count</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Amount Collected -->
                            <div class="col-xs-12 col-sm-6 col-md-3">
                                <div class="widget-box">
                                    <div class="widget-header widget-header-flat widget-header-small">
                                        <h5 class="widget-title">
                                            <i class="ace-icon fa fa-money"></i>
                                            Amount Collected
                                        </h5>
                                    </div>
                                    <div class="widget-body">
                                        <div class="widget-main padding-6">
                                            <h3 class="green" id="summary-amount">Rs. 0.00</h3>
                                            <small class="grey">Total collection</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Total Fines -->
                            <div class="col-xs-12 col-sm-6 col-md-3">
                                <div class="widget-box">
                                    <div class="widget-header widget-header-flat widget-header-small">
                                        <h5 class="widget-title">
                                            <i class="ace-icon fa fa-exclamation-triangle"></i>
                                            Total Fines
                                        </h5>
                                    </div>
                                    <div class="widget-body">
                                        <div class="widget-main padding-6">
                                            <h3 class="orange" id="summary-fines">Rs. 0.00</h3>
                                            <small class="grey">Late payment fines</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Total Discounts -->
                            <div class="col-xs-12 col-sm-6 col-md-3">
                                <div class="widget-box">
                                    <div class="widget-header widget-header-flat widget-header-small">
                                        <h5 class="widget-title">
                                            <i class="ace-icon fa fa-percent"></i>
                                            Total Discounts
                                        </h5>
                                    </div>
                                    <div class="widget-body">
                                        <div class="widget-main padding-6">
                                            <h3 class="red" id="summary-discounts">Rs. 0.00</h3>
                                            <small class="grey">Concessions given</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <input type="hidden" id="current_page" name="page" value="1" />

                <div class="col-xs-12" id="table">
                    <table class="table table-striped table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>Sr No</th>
                                <th>Receipt #</th>
                                <th>Date</th>
                                <th>Student Name</th>
                                <th>Admission #</th>
                                <th>Class</th>
                                <th>Section</th>
                                <th>Fee Group</th>
                                <th>Amount</th>
                                <th>Fine</th>
                                <th>Discount</th>
                                <th>Mode</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody id="fee_table_body">

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
$(document).ready(function() {
    loadClasses();
    loadSections();
});

function loadClasses() {
    $.ajax({
        url: 'index.php?r=ajax/classes',
        type: 'GET',
        success: function(data) {
            var classes = JSON.parse(data);
            var options = '<option value="">Select Class</option>';
            classes.forEach(function(cls) {
                options += '<option value="' + cls.id + '">' + cls.class_name + '</option>';
            });
            $('select[name="class"]').html(options);
            if (typeof $('select[name="class"]').chosen !== 'undefined') {
                $('select[name="class"]').trigger("chosen:updated");
            }
        }
    });
}

function loadSections() {
    $.ajax({
        url: 'index.php?r=ajax/sections',
        type: 'GET',
        success: function(data) {
            var sections = JSON.parse(data);
            var options = '<option value="">Select Section</option>';
            sections.forEach(function(sec) {
                options += '<option value="' + sec.id + '">' + sec.section_name + '</option>';
            });
            $('select[name="section"]').html(options);
            if (typeof $('select[name="section"]').chosen !== 'undefined') {
                $('select[name="section"]').trigger("chosen:updated");
            }
        }
    });
}

function getFeeReport() {
    event.preventDefault();
    var formData = $('#searchform').serialize();
    $('#fee_table_body').html(
        '<tr><td style="text-align:center;" colspan="13"><div id="loader" style="text-align: center;"> <i class="ace-icon fa fa-spinner fa-spin blue" style="font-size: 35px"></i> </div></td></tr>'
    );
    $('#summary-section').hide();

    // Add the current page to formData
    var page = $('#current_page').val() || 1;
    formData += '&page=' + page;

    // AJAX request
    $.ajax({
        url: 'index.php?r=reporting/fee_details',
        type: 'POST',
        data: formData,
        success: function(response) {
            $('#fee_table_body').html(response);

            // Update summary from hidden data row
            var summaryRow = $('#summary-data');
            if (summaryRow.length) {
                $('#summary-payments').text(summaryRow.data('summary-payments'));
                $('#summary-amount').text('Rs. ' + summaryRow.data('summary-amount'));
                $('#summary-fines').text('Rs. ' + summaryRow.data('summary-fines'));
                $('#summary-discounts').text('Rs. ' + summaryRow.data('summary-discounts'));
                $('#summary-section').show();
            }
        },
        error: function(xhr, status, error) {
            $('#fee_table_body').html(`
            <tr><td colspan="13" style="text-align:center;">
                <div align="center">No data available in table <br> <br>
                    <img src="<?= Yii::$app->request->baseUrl . "/system_images/addnewitem.svg" ?>" width="150"><br><br> 
                    <span class="text-success bolds"><i class="fa fa-arrow-left"></i> Search with different criteria.</span>
                </div>
            </td></tr>`);
            $('#summary-section').hide();
        }
    });
}

function loadPage(page) {
    $('#current_page').val(page); // Set the current page
    getFeeReport(); // Reload data for the selected page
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
    a.download = 'fee_payment_report_' + Math.floor((Math.random() * 9999999) + 1000000) + '.xls';
    a.click();

    var button = `<button type="button" id="export_to_excel" data-rel="tooltip" onclick="exportit()" title="Export Excel" class="fa fa-file icon-on-right bigger-110"
                    style="cursor: pointer; background: transparent; border: none;">
                </button>`;
    $('#export').html(button);
}
</script>