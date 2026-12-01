<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Home</a>
                </li>
                <li class="active"><?= isset($staff['staff_id']) ? 'Update Staff' : 'Staff Registration' ?></li>
            </ul>
        </div>

        <div class="page-content">
            <form id="staff-form" method="post" enctype="multipart/form-data">
                <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />
                <input type="hidden" name="staff_id" value="<?= htmlspecialchars($staff['staff_id'] ?? '') ?>" />
                <input type="hidden" name="payroll_id" value="<?= htmlspecialchars($staff['payroll_id'] ?? '') ?>" />

                <fieldset>
                    <!-- Basic Information -->
                    <div class="widget-box">
                        <div class="widget-header widget-header-blue widget-header-flat">
                            <h4 class="widget-title lighter">Basic Information
                                <?php if (isset($staff['staff_id'])): ?>
                                    <span style="margin-left: 20px; font-weight: normal; font-size: 14px;">
                                        (Editing Staff ID: <?= htmlspecialchars($staff['staff_id']) ?>)
                                    </span>
                                <?php endif; ?>
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main">

                                <!-- Row 1: Role, First Name, Last Name, Contract Type -->
                                <div class="row">

                                    <div class="col-sm-3">
                                        <label>Role <span style="color: red">*</span></label>
                                        <select class="form-control" name="role" required>
                                            <option value="">Select Role</option>
                                            <?php if (!empty($roles)): ?>
                                                <?php foreach ($roles as $role): ?>
                                                    <option value="<?= htmlspecialchars($role['id']) ?>"
                                                        <?= isset($staff['role_id']) && $staff['role_id'] == $role['id'] ? 'selected' : '' ?>>
                                                        <?= htmlspecialchars($role['name']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </select>
                                    </div>
                                    <div class="col-sm-3">
                                        <label>First Name <span style="color: red">*</span></label>
                                        <input type="text" class="form-control" name="first_name" required
                                            placeholder="Enter First Name"
                                            value="<?= isset($staff['first_name']) ? htmlspecialchars($staff['first_name']) : '' ?>" />
                                    </div>
                                    <div class="col-sm-3">
                                        <label>Last Name</label>
                                        <input type="text" class="form-control" name="last_name"
                                            placeholder="Enter Last Name"
                                            value="<?= isset($staff['last_name']) ? htmlspecialchars($staff['last_name']) : '' ?>" />
                                    </div>

                                    <div class="col-sm-3">
                                        <label>Contract Type</label>
                                        <select class="form-control" name="contract_type" required>
                                            <option value="">Select Contract Type</option>
                                            <?php if (!empty($contract_types)): ?>
                                                <?php foreach ($contract_types as $contract): ?>
                                                    <option value="<?= htmlspecialchars($contract['contract_id']) ?>"
                                                        <?= isset($staff['contract_type']) && $staff['contract_type'] == $contract['contract_id'] ? 'selected' : '' ?>>
                                                        <?= htmlspecialchars($contract['type_name']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </select>
                                    </div>
                                </div>

                                <!-- Row 2: Gender, DOB, Email, Phone -->
                                <div class="row" style="margin-top: 15px;">
                                    <div class="col-sm-3">
                                        <label>Gender <span style="color: red">*</span></label>
                                        <select class="form-control" name="gender" required>
                                            <option value="">Select Gender</option>
                                            <option value="Male"
                                                <?= isset($staff['gender']) && $staff['gender'] == 'Male' ? 'selected' : '' ?>>
                                                Male</option>
                                            <option value="Female"
                                                <?= isset($staff['gender']) && $staff['gender'] == 'Female' ? 'selected' : '' ?>>
                                                Female</option>
                                        </select>
                                    </div>
                                    <div class="col-sm-3">
                                        <label>Date of Birth <span style="color: red">*</span></label>
                                        <input type="date" class="form-control" name="dob" required
                                            value="<?= isset($staff['dob']) ? htmlspecialchars($staff['dob']) : '' ?>" />
                                    </div>
                                    <div class="col-sm-3">
                                        <label>Email <span style="color: red">*</span></label>
                                        <input type="email" class="form-control" name="email" required
                                            placeholder="Enter Email"
                                            value="<?= isset($staff['email']) ? htmlspecialchars($staff['email']) : '' ?>" />
                                    </div>
                                    <div class="col-sm-3">
                                        <label>Phone <span style="color: red">*</span></label>
                                        <input type="tel" class="form-control" name="phone" required
                                            placeholder="Enter Phone Number"
                                            value="<?= isset($staff['phone']) ? htmlspecialchars($staff['phone']) : '' ?>" />
                                    </div>
                                </div>

                                <!-- Row 3: DOJ, Designation, Department, Father's Name -->
                                <div class="row" style="margin-top: 15px;">
                                    <div class="col-sm-3">
                                        <label>Date of Joining <span style="color: red">*</span></label>
                                        <input type="date" class="form-control" name="doj" required
                                            value="<?= isset($staff['doj']) ? htmlspecialchars($staff['doj']) : date('Y-m-d') ?>" />
                                    </div>
                                    <div class="col-sm-3">
                                        <label>Designation</label>
                                        <select class="form-control" name="designation">
                                            <option value="">Select Designation</option>
                                            <?php if (!empty($designations)): ?>
                                                <?php foreach ($designations as $designation): ?>
                                                    <option value="<?= htmlspecialchars($designation['designation_id']) ?>"
                                                        <?= isset($staff['designation_id']) && $staff['designation_id'] == $designation['designation_id'] ? 'selected' : '' ?>>
                                                        <?= htmlspecialchars($designation['designation_name']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </select>
                                    </div>
                                    <div class="col-sm-3">
                                        <label>Department</label>
                                        <select class="form-control" name="department">
                                            <option value="">Select Department</option>
                                            <?php if (!empty($departments)): ?>
                                                <?php foreach ($departments as $department): ?>
                                                    <option value="<?= htmlspecialchars($department['department_id']) ?>"
                                                        <?= isset($staff['department_id']) && $staff['department_id'] == $department['department_id'] ? 'selected' : '' ?>>
                                                        <?= htmlspecialchars($department['department_name']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </select>
                                    </div>
                                    <div class="col-sm-3">
                                        <label>Father's Name</label>
                                        <input type="text" class="form-control" name="father_name"
                                            placeholder="Enter Father's Name"
                                            value="<?= isset($staff['father_name']) ? htmlspecialchars($staff['father_name']) : '' ?>" />
                                    </div>
                                </div>

                                <!-- Row 4: Mother's Name, Current Address -->
                                <div class="row" style="margin-top: 15px;">
                                    <div class="col-sm-3">
                                        <label>Mother's Name</label>
                                        <input type="text" class="form-control" name="mother_name"
                                            placeholder="Enter Mother's Name"
                                            value="<?= isset($staff['mother_name']) ? htmlspecialchars($staff['mother_name']) : '' ?>" />
                                    </div>
                                    <div class="col-sm-3">
                                        <label>Qualification</label>
                                        <input type="text" class="form-control" name="qualification"
                                            placeholder="Enter Qualification"
                                            value="<?= isset($staff['qualification']) ? htmlspecialchars($staff['qualification']) : '' ?>" />
                                    </div>
                                    <div class="col-sm-3">
                                        <label>Experience</label>
                                        <input type="text" class="form-control" name="experience"
                                            placeholder="Years of Experience"
                                            value="<?= isset($staff['experience']) ? htmlspecialchars($staff['experience']) : '' ?>" />
                                    </div>
                                    <div class="col-sm-3">
                                        <label>Basic Salary <span style="color: red">*</span></label>
                                        <input type="number" step="0.01" class="form-control" name="basic_salary"
                                            required placeholder="Enter Basic Salary"
                                            value="<?= isset($staff['basic_salary']) ? htmlspecialchars($staff['basic_salary']) : '' ?>" />
                                    </div>
                                </div>

                                <!-- Row 5: Qualification, Experience, Basic Salary -->
                                <div class="row" style="margin-top: 15px;">

                                    <div class="col-sm-9">
                                        <label>Current Address</label>
                                        <textarea class="form-control" name="current_address" rows="1"
                                            placeholder="Enter Current Address"><?= isset($staff['current_address']) ? htmlspecialchars($staff['current_address']) : '' ?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </fieldset>

                <!-- Bank Details Section -->
                <div class="widget-box">
                    <div class="widget-header widget-header-green widget-header-flat">
                        <h4 class="widget-title lighter">
                            <i class="ace-icon fa fa-bank"></i>
                            Bank Details
                        </h4>
                    </div>
                    <div class="widget-body">
                        <div class="widget-main">
                            <!-- Bank Details Row 1: Account Title, Account Number, Bank Name -->
                            <div class="row">
                                <div class="col-sm-4">
                                    <label>Account Title</label>
                                    <input type="text" class="form-control" name="account_title"
                                        placeholder="Enter Account Holder Name"
                                        value="<?= isset($staff['account_title']) ? htmlspecialchars($staff['account_title']) : '' ?>" />
                                </div>
                                <div class="col-sm-4">
                                    <label>Account Number</label>
                                    <input type="text" class="form-control" name="account_no"
                                        placeholder="Enter Account Number"
                                        value="<?= isset($staff['account_no']) ? htmlspecialchars($staff['account_no']) : '' ?>" />
                                </div>
                                <div class="col-sm-4">
                                    <label>Bank Name</label>
                                    <input type="text" class="form-control" name="bank_name"
                                        placeholder="Enter Bank Name"
                                        value="<?= isset($staff['bank_name']) ? htmlspecialchars($staff['bank_name']) : '' ?>" />
                                </div>
                            </div>

                            <!-- Bank Details Row 2: IFSC/FSC Code, Branch Name -->
                            <div class="row" style="margin-top: 15px;">
                                <div class="col-sm-6">
                                    <label>IFSC/FSC Code</label>
                                    <input type="text" class="form-control" name="fsc_code"
                                        placeholder="Enter IFSC/FSC Code"
                                        value="<?= isset($staff['fsc_code']) ? htmlspecialchars($staff['fsc_code']) : '' ?>" />
                                </div>
                                <div class="col-sm-6">
                                    <label>Branch Name</label>
                                    <input type="text" class="form-control" name="bank_branch"
                                        placeholder="Enter Branch Name"
                                        value="<?= isset($staff['bank_branch']) ? htmlspecialchars($staff['bank_branch']) : '' ?>" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="form-actions center" style="margin-top: 20px;">
                    <button type="submit" class="btn btn-success">
                        <i class="ace-icon fa fa-check"></i>
                        <?= isset($staff['staff_id']) ? 'Update Staff' : 'Save Staff' ?>
                    </button>
                    <a href="index.php?r=humanresource/index" class="btn btn-default">
                        <i class="ace-icon fa fa-times"></i>
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Loading Modal -->
<div class="modal fade in" id="lmyModal" tabindex="-1" role="dialog" style="display:none;">
    <div class="modal-dialog" style="width:45%;" role="document">
        <div class="modal-content" style="background: rgb(0,0,0,0); border: 0;">
            <div class="modal-body" style="height:400px;">
                <div id="loader" style="text-align: center;">
                    <i class="ace-icon fa fa-spinner fa-spin blue" style="font-size: 100px"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $(document).ready(function() {
        // Form submission
        $('#staff-form').on('submit', function(e) {
            e.preventDefault();
            var formData = new FormData(this);

            $.ajax({
                url: 'index.php?r=humanresource/staff',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $('#lmyModal').show();
                },
                complete: function() {
                    $('#lmyModal').hide();
                },
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response,
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = 'index.php?r=humanresource/index';
                    });
                },
                error: function(xhr, status, error) {
                    var errorMessage = 'Failed to save staff information';
                    if (xhr.responseText) {
                        errorMessage = xhr.responseText;
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: errorMessage
                    });
                }
            });
        });
    });
</script>