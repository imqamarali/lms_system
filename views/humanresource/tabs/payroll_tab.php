<style>
.infobox {
    display: inline-block;
    width: 298px;
    height: 64px;
    color: #555;
    background-color: #FFF;
    box-shadow: none;
    margin: -1px 0 0 -1px;
    padding: 8px 3px 6px 9px;
    border: 1px dotted;
    border-color: #D8D8D8 !important;
    vertical-align: middle;
    text-align: left;
    position: relative;
}
</style>
<div id="fee" class="tab-pane fade in <?php echo $selected == 'payroll' ? 'active' : '' ?>">
    <div class="col-sm-12 infobox-container" style="padding: 10px;">
        <div class="infobox infobox-green">
            <div class="infobox-icon">
                <i class="ace-icon fa fa-money"></i>
            </div>

            <div class="infobox-data">
                <span class="infobox-data-number" id="net_salary">0000</span>
                <div class="infobox-content">Total Net Salary Paid</div>
            </div>

            <div class="stat stat-success">0%</div>
        </div>

        <div class="infobox infobox-blue">
            <div class="infobox-icon">
                <i class="ace-icon fa fa-money"></i>
            </div>

            <div class="infobox-data">
                <span class="infobox-data-number" id="gross_salary">0000</span>
                <div class="infobox-content">Total Gross Salary</div>
            </div>

            <div class="badge badge-success">
                +0%
                <i class="ace-icon fa fa-arrow-up"></i>
            </div>
        </div>

        <div class="infobox infobox-pink">
            <div class="infobox-icon">
                <i class="ace-icon fa fa-money"></i>
            </div>

            <div class="infobox-data">
                <span class="infobox-data-number" id="total_earning">0000</span>
                <div class="infobox-content">Total Earning</div>
            </div>
            <div class="stat stat-important">0%</div>
        </div>

        <div class="infobox infobox-red">
            <div class="infobox-icon">
                <i class="ace-icon fa fa-money"></i>
            </div>

            <div class="infobox-data">
                <span class="infobox-data-number" id="total_deduction">0000</span>
                <div class="infobox-content">Total Deduction</div>
            </div>
        </div>
    </div>

    <div class="modal-body" style="padding: 5px">
        <table class="table table-bordered">

            <thead>
                <tr>
                    <th>Payslip #</th>
                    <th>Month - Year<span></span></th>
                    <th>Date</th>
                    <th>Mode</th>
                    <th>Status</th>
                    <th>Net Salary <span>(PKR)</span></th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>