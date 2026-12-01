<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Human Resource</a>
                </li>
                <li class="active">Generate Payroll</li>
            </ul>
        </div>

        <div class="page-content" style="padding: 0;">


            <div class="modal-body" style="padding: 5px">
                <div class="box box-primary">

                    <!--./box-header-->
                    <div class="box-body" style="padding-top:0;">
                        <div class="row">

                            <div class="col-md-8 col-sm-12">
                                <div class="col-md-2" style="padding: 0px;width: 13%;margin-top: 10px;">
                                    <img width="115" height="115" class="round5"
                                        src="https://demo.smart-school.in/uploads/staff_images/1704266952-23057833365950cc83230d!2.jpg?1737123923"
                                        alt="No Image">

                                </div>

                                <div class="col-md-10">
                                    <div class="row">
                                        <table class="table table-bordered">
                                            <tbody>
                                                <tr>
                                                    <th style="background: #edf3f4">Name</th>
                                                    <td><?= $staff_info['staff_name'] ?></td>
                                                    <th style="background: #edf3f4">Staff ID</th>
                                                    <td><?= $staff_info['staff_id'] ?></td>
                                                </tr>
                                                <tr>
                                                    <th style="background: #edf3f4">Phone</th>
                                                    <td><?= $staff_info['phone'] ?></td>
                                                    <th style="background: #edf3f4">Email</th>
                                                    <td><?= $staff_info['email'] ?></td>
                                                </tr>
                                                <tr>
                                                    <th style="background: #edf3f4">EPF No.</th>
                                                    <td><?= $staff_info['epfno'] ?></td>
                                                    <th style="background: #edf3f4">Role</th>
                                                    <td><?= $staff_info['role_name'] ?></td>
                                                </tr>
                                                <tr>
                                                    <th style="background: #edf3f4">Department</th>
                                                    <td><?= $staff_info['department_name'] ?></td>
                                                    <th style="background: #edf3f4">Designation</th>
                                                    <td><?= $staff_info['designation_name'] ?></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                            </div>
                            <!--./col-md-8-->
                            <div class="col-md-4 col-sm-12">
                                <div class="sfborder relative overvisible">

                                    <div class="padd-en-rtl33">
                                        <table class="table table-bordered">
                                            <tbody>
                                                <tr>
                                                    <th style="background: #edf3f4">Month</th>
                                                    <th><span data-toggle="tooltip" title="Present">P</span></th>
                                                    <th><span data-toggle="tooltip" title="Late">L</span>
                                                    </th>
                                                    <th><span data-toggle="tooltip" title="Absent">A</span></th>
                                                    <th><span data-toggle="tooltip" title="Half Day">F</span></th>
                                                    <th><span data-toggle="tooltip" title="Holiday">H</span></th>
                                                    <th><span data-toggle="tooltip" title="Approved Leave">V</span></th>
                                                </tr>
                                                <tr>
                                                    <th style="background: #edf3f4">February</td>
                                                    <td>0</td>
                                                    <td>0</td>
                                                    <td>0</td>
                                                    <td>0</td>
                                                    <td>0</td>
                                                    <td>0</td>
                                                </tr>
                                                <tr>
                                                    <th style="background: #edf3f4">January</td>
                                                    <td>2</td>
                                                    <td>0</td>
                                                    <td>1</td>
                                                    <td>0</td>
                                                    <td>0</td>
                                                    <td>0</td>
                                                </tr>
                                                <tr>
                                                    <th style="background: #edf3f4">December</td>
                                                    <td>4</td>
                                                    <td>2</td>
                                                    <td>0</td>
                                                    <td>0</td>
                                                    <td>0</td>
                                                    <td>0</td>
                                                </tr>
                                                <tr>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <!--./col-md-8-->
                            <div class="col-md-12">
                                <div
                                    style="background: #dadada; height: 1px; width: 100%; clear: both; margin-bottom: 10px;">
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /.box-body -->
                    <form class="form-horizontal" action="https://demo.smart-school.in/admin/payroll/payslip"
                        method="post" id="employeeform">
                        <div class="box-header">
                            <div class="row display-flex">
                                <div class="col-md-4 col-sm-4">
                                    <h3 class="box-title">Earning</h3>
                                    <button type="button" onclick="add_more()" class="plusign" autocomplete="off"><i
                                            class="fa fa-plus"></i></button>
                                    <div class="sameheight">
                                        <div class="feebox">
                                            <table class="table3" id="tableID">
                                                <tbody>
                                                    <tr id="row0">
                                                        <td><input type="text" class="form-control" id="allowance_type"
                                                                name="allowance_type[]" placeholder="Type"></td>
                                                        <td><input type="text" id="allowance_amount"
                                                                name="allowance_amount[]" class="form-control"
                                                                value="0"></td>

                                                    </tr>
                                                    <tr id="row1"></tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <!--./col-md-4-->
                                <div class="col-md-4 col-sm-4">
                                    <h3 class="box-title">Deduction</h3>
                                    <button type="button" onclick="add_more_deduction()" class="plusign"
                                        autocomplete="off"><i class="fa fa-plus"></i></button>
                                    <div class="sameheight">
                                        <div class="feebox">
                                            <table class="table3" id="tableID2">
                                                <tbody>
                                                    <tr id="deduction_row0">
                                                        <td><input type="text" id="deduction_type"
                                                                name="deduction_type[]" class="form-control"
                                                                placeholder="Type"></td>
                                                        <td><input type="text" id="deduction_amount"
                                                                name="deduction_amount[]" class="form-control"
                                                                value="0"></td>
                                                    </tr>
                                                    <tr id="deduction_row1"></tr>
                                                    <tr id="deduction_row2"></tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <!--./col-md-4-->
                                <div class="col-md-4 col-sm-4">
                                    <h3 class="box-title">Payroll Summary ($)</h3>
                                    <button type="button" onclick="add_allowance()" class="plusign"
                                        autocomplete="off"><i class="fa fa-calculator"></i> Calculate</button>
                                    <div class="sameheight">
                                        <div class="payrollbox feebox">
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label">Basic Salary</label>
                                                <div class="col-sm-8">
                                                    <input class="form-control" name="basic" value="21000" id="basic"
                                                        type="text">
                                                </div>
                                            </div>
                                            <!--./form-group-->
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label">Earning</label>
                                                <div class="col-sm-8">
                                                    <input class="form-control" name="total_allowance"
                                                        id="total_allowance" type="text">
                                                </div>
                                            </div>
                                            <!--./form-group-->
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label">Deduction</label>
                                                <div class="col-sm-8 deductiondred">
                                                    <input class="form-control" name="total_deduction"
                                                        id="total_deduction" type="text" style="color:#f50000">
                                                </div>
                                            </div>
                                            <!--./form-group-->
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label">Gross Salary</label>
                                                <div class="col-sm-8">
                                                    <input class="form-control" name="gross_salary" id="gross_salary"
                                                        value="0" type="text">
                                                </div>
                                            </div>
                                            <!--./form-group-->
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label">Tax</label>
                                                <div class="col-sm-8 deductiondred">
                                                    <input class="form-control" name="tax" id="tax" value="0"
                                                        type="text">
                                                </div>
                                            </div>
                                            <!--./form-group-->
                                            <hr>
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label">Net Salary</label>
                                                <div class="col-sm-8 net_green">
                                                    <input class="form-control greentest" name="net_salary"
                                                        id="net_salary" type="text">
                                                    <span class="text-danger" id="err"></span>

                                                    <input class="form-control" name="staff_id" value="2" type="hidden">
                                                    <input class="form-control" name="month" value="February"
                                                        type="hidden">
                                                    <input class="form-control" name="year" value="2025" type="hidden">
                                                    <input class="form-control" name="status" value="generated"
                                                        type="hidden">
                                                </div>
                                            </div>
                                            <!--./form-group-->
                                        </div>
                                    </div>
                                </div>
                                <!--./col-md-4-->
                                <div class="col-md-12 col-sm-12">
                                    <button type="submit" id="contact_submit"
                                        class="btn btn-info pull-right mt25">Save</button>
                                </div>
                                <!--./col-md-12-->

                            </div>
                            <!--./row-->
                        </div>
                    </form>
                    <!--./box-header-->
                </div>
            </div>
        </div>
    </div>
</div>