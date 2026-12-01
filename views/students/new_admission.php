<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Home</a>
                </li>
                <li class="active"><?= isset($student['student_id']) ? 'Update Student' : 'Student Admission' ?></li>
            </ul>
        </div>

        <div class="page-content">
            <form id="student-form" method="post" enctype="multipart/form-data">
                <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />
                <input type="hidden" name="student_id" value="<?= htmlspecialchars($student['student_id'] ?? '') ?>" />
                <?php if (YII_DEBUG && isset($student['student_id'])): ?>
                <!-- Debug: Student ID = <?= $student['student_id'] ?> -->
                <?php endif; ?>
                <input type="hidden" name="parent_id" value="<?= htmlspecialchars($student['parent_id'] ?? '') ?>" />
                <input type="hidden" name="guardian_id"
                    value="<?= htmlspecialchars($student['guardian_id'] ?? '') ?>" />
                <input type="hidden" name="miscellaneous_id"
                    value="<?= htmlspecialchars($student['miscellaneous_id'] ?? '') ?>" />

                <fieldset>
                    <!-- Basic Information -->
                    <div class="widget-box">
                        <div class="widget-header widget-header-blue widget-header-flat">
                            <h4 class="widget-title lighter">Student Information
                                <?php if (isset($student['student_id'])): ?>
                                <span style="margin-left: 20px; font-weight: normal; font-size: 14px;">
                                    (Editing Student ID: <?= htmlspecialchars($student['student_id']) ?> | Admission#:
                                    <?= htmlspecialchars($student['admission_no']) ?>)
                                </span>
                                <?php endif; ?>
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main">

                                <!-- Row 1: Admission & Class Details -->
                                <div class="row">
                                    <div class="col-sm-3">
                                        <label>Admission No <span style="color: red">*</span></label>
                                        <input type="text" class="form-control" name="admission_no" required
                                            placeholder="Enter Admission No"
                                            value="<?= isset($student['admission_no']) ? htmlspecialchars($student['admission_no']) : '' ?>" />
                                    </div>
                                    <div class="col-sm-3">
                                        <label>Roll Number</label>
                                        <input type="text" class="form-control" name="roll_no"
                                            placeholder="Enter Roll Number"
                                            value="<?= isset($student['roll_no']) ? htmlspecialchars($student['roll_no']) : '' ?>" />
                                    </div>
                                    <div class="col-sm-3">
                                        <label>Class <span style="color: red">*</span></label>
                                        <select class="form-control" name="class" required>
                                            <option value="">Select Class</option>
                                            <?php foreach ($classes as $class): ?>
                                            <option value="<?= htmlspecialchars($class['id']) ?>"
                                                <?= isset($student['class_id']) && $student['class_id'] == $class['id'] ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($class['class_name']) ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-sm-3">
                                        <label>Section <span style="color: red">*</span></label>
                                        <select class="form-control" name="section" required>
                                            <option value="">Select Section</option>
                                            <?php foreach ($sections as $section): ?>
                                            <option value="<?= htmlspecialchars($section['id']) ?>"
                                                <?= isset($student['section_id']) && $student['section_id'] == $section['id'] ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($section['section_name']) ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <!-- Row 2: Student Personal Details -->
                                <div class="row" style="margin-top: 15px;">
                                    <div class="col-sm-3">
                                        <label>First Name <span style="color: red">*</span></label>
                                        <input type="text" class="form-control" name="firstname" required
                                            placeholder="Enter First Name"
                                            value="<?= isset($student['first_name']) ? htmlspecialchars($student['first_name']) : '' ?>" />
                                    </div>
                                    <div class="col-sm-3">
                                        <label>Last Name</label>
                                        <input type="text" class="form-control" name="lastname"
                                            placeholder="Enter Last Name"
                                            value="<?= isset($student['last_name']) ? htmlspecialchars($student['last_name']) : '' ?>" />
                                    </div>
                                    <div class="col-sm-3">
                                        <label>Gender <span style="color: red">*</span></label>
                                        <select class="form-control" name="gender" required>
                                            <option value="">Select Gender</option>
                                            <option value="Male"
                                                <?= isset($student['gender']) && $student['gender'] == 'Male' ? 'selected' : '' ?>>
                                                Male</option>
                                            <option value="Female"
                                                <?= isset($student['gender']) && $student['gender'] == 'Female' ? 'selected' : '' ?>>
                                                Female</option>
                                        </select>
                                    </div>
                                    <div class="col-sm-3">
                                        <label>Date of Birth <span style="color: red">*</span></label>
                                        <input type="date" class="form-control" name="dob" required
                                            value="<?= isset($student['dob']) ? htmlspecialchars($student['dob']) : '' ?>" />
                                    </div>
                                </div>

                                <!-- Row 3: Contact Details -->
                                <div class="row" style="margin-top: 15px;">
                                    <div class="col-sm-3">
                                        <label>Mobile Number</label>
                                        <input type="tel" class="form-control" name="mobileno"
                                            placeholder="Enter Mobile Number"
                                            value="<?= isset($student['mobile_number']) ? htmlspecialchars($student['mobile_number']) : '' ?>" />
                                    </div>
                                    <div class="col-sm-3">
                                        <label>Email</label>
                                        <input type="email" class="form-control" name="email" placeholder="Enter Email"
                                            value="<?= isset($student['email']) ? htmlspecialchars($student['email']) : '' ?>" />
                                    </div>
                                    <div class="col-sm-3">
                                        <label>Admission Date</label>
                                        <input type="date" class="form-control" name="admission_date"
                                            value="<?= isset($student['admission_date']) ? htmlspecialchars($student['admission_date']) : date('Y-m-d') ?>" />
                                    </div>
                                    <div class="col-sm-3">
                                        <label>Religion</label>
                                        <input type="text" class="form-control" name="religion"
                                            placeholder="Enter Religion"
                                            value="<?= isset($student['religion']) ? htmlspecialchars($student['religion']) : '' ?>" />
                                    </div>
                                </div>

                                <!-- Row 4: Additional Details -->
                                <div class="row" style="margin-top: 15px;">
                                    <div class="col-sm-3">
                                        <label>Caste</label>
                                        <input type="text" class="form-control" name="caste" placeholder="Enter Caste"
                                            value="<?= isset($student['caste']) ? htmlspecialchars($student['caste']) : '' ?>" />
                                    </div>
                                    <div class="col-sm-3">
                                        <label>Blood Group</label>
                                        <select class="form-control" name="blood_group">
                                            <option value="">Select Blood Group</option>
                                            <?php foreach ($blood_groups as $group): ?>
                                            <option value="<?= htmlspecialchars($group['id']) ?>"
                                                <?= isset($student['blood_group_id']) && $student['blood_group_id'] == $group['id'] ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($group['name']) ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-sm-3">
                                        <label>Category</label>
                                        <select class="form-control" name="category">
                                            <option value="">Select Category</option>
                                            <?php foreach ($student_categories as $category): ?>
                                            <option value="<?= htmlspecialchars($category['id']) ?>"
                                                <?= isset($student['category_id']) && $student['category_id'] == $category['id'] ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($category['name']) ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-sm-3">
                                        <label>Height (cm)</label>
                                        <input type="number" class="form-control" name="height"
                                            placeholder="Enter Height"
                                            value="<?= isset($student['height']) ? htmlspecialchars($student['height']) : '' ?>" />
                                    </div>
                                </div>

                                <!-- Row 5: Physical Details -->
                                <div class="row" style="margin-top: 15px;">
                                    <div class="col-sm-3">
                                        <label>Weight (kg)</label>
                                        <input type="number" class="form-control" name="weight"
                                            placeholder="Enter Weight"
                                            value="<?= isset($student['weight']) ? htmlspecialchars($student['weight']) : '' ?>" />
                                    </div>
                                    <div class="col-sm-3">
                                        <label>Measurement Date</label>
                                        <input type="date" class="form-control" name="measurement_date"
                                            value="<?= isset($student['measurement_date']) ? htmlspecialchars($student['measurement_date']) : '' ?>" />
                                    </div>
                                    <div class="col-sm-6">
                                        <label>Medical History</label>
                                        <textarea class="form-control" name="medical_history" rows="1"
                                            placeholder="Enter Medical History"><?= isset($student['medical_history']) ? htmlspecialchars($student['medical_history']) : '' ?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Parent Details Section -->
                    <div class="widget-box" style="margin-top: 20px;">
                        <div class="widget-header widget-header-blue widget-header-flat">
                            <h4 class="widget-title lighter">Parent/Guardian Details</h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main">
                                <!-- Row 1: Father's Information -->
                                <div class="row">
                                    <div class="col-sm-4">
                                        <label>Father's Name <span style="color: red">*</span></label>
                                        <input type="text" class="form-control" name="father_name" required
                                            placeholder="Enter Father's Name"
                                            value="<?= isset($student['father_name']) ? htmlspecialchars($student['father_name']) : '' ?>" />
                                    </div>
                                    <div class="col-sm-4">
                                        <label>Father's Phone <span style="color: red">*</span></label>
                                        <input type="tel" class="form-control" name="father_phone" required
                                            placeholder="Enter Father's Phone"
                                            value="<?= isset($student['father_phone']) ? htmlspecialchars($student['father_phone']) : '' ?>" />
                                    </div>
                                    <div class="col-sm-4">
                                        <label>Father's Occupation</label>
                                        <input type="text" class="form-control" name="father_occupation"
                                            placeholder="Enter Occupation"
                                            value="<?= isset($student['father_occupation']) ? htmlspecialchars($student['father_occupation']) : '' ?>" />
                                    </div>
                                </div>

                                <!-- Row 2: Mother's Information -->
                                <div class="row" style="margin-top: 15px;">
                                    <div class="col-sm-4">
                                        <label>Mother's Name</label>
                                        <input type="text" class="form-control" name="mother_name"
                                            placeholder="Enter Mother's Name"
                                            value="<?= isset($student['mother_name']) ? htmlspecialchars($student['mother_name']) : '' ?>" />
                                    </div>
                                    <div class="col-sm-4">
                                        <label>Mother's Phone</label>
                                        <input type="tel" class="form-control" name="mother_phone"
                                            placeholder="Enter Mother's Phone"
                                            value="<?= isset($student['mother_phone']) ? htmlspecialchars($student['mother_phone']) : '' ?>" />
                                    </div>
                                    <div class="col-sm-4">
                                        <label>Mother's Occupation</label>
                                        <input type="text" class="form-control" name="mother_occupation"
                                            placeholder="Enter Mother's Occupation"
                                            value="<?= isset($student['mother_occupation']) ? htmlspecialchars($student['mother_occupation']) : '' ?>" />
                                    </div>
                                </div>

                                <!-- Row 3: Guardian Information -->
                                <div class="row" style="margin-top: 15px;">
                                    <div class="col-sm-6">
                                        <label>Guardian Name</label>
                                        <input type="text" class="form-control" name="guardian_name"
                                            placeholder="Enter Guardian's Name"
                                            value="<?= isset($student['guardian_name']) ? htmlspecialchars($student['guardian_name']) : '' ?>" />
                                    </div>
                                    <div class="col-sm-6">
                                        <label>Guardian Phone</label>
                                        <input type="tel" class="form-control" name="guardian_phone"
                                            placeholder="Enter Guardian's Phone"
                                            value="<?= isset($student['guardian_phone']) ? htmlspecialchars($student['guardian_phone']) : '' ?>" />
                                    </div>
                                </div>

                                <!-- Row 4: Address Information -->
                                <div class="row" style="margin-top: 15px;">
                                    <div class="col-sm-12">
                                        <label>Guardian Address</label>
                                        <textarea class="form-control" name="guardian_address" rows="2"
                                            placeholder="Enter Complete Address"><?= isset($student['guardian_address']) ? htmlspecialchars($student['guardian_address']) : '' ?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Miscellaneous Information Section -->
                    <div class="widget-box" style="margin-top: 20px;">
                        <div class="widget-header widget-header-blue widget-header-flat">
                            <h4 class="widget-title lighter">Additional Information</h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main">
                                <!-- Row 1: Additional Details -->
                                <div class="row">
                                    <div class="col-sm-6">
                                        <label>Previous School</label>
                                        <input type="text" class="form-control" name="previous_school"
                                            placeholder="Enter Previous School Name"
                                            value="<?= isset($student['previous_school']) ? htmlspecialchars($student['previous_school']) : '' ?>" />
                                    </div>
                                    <div class="col-sm-6">
                                        <label>National ID Number</label>
                                        <input type="text" class="form-control" name="national_id_number"
                                            placeholder="Enter National ID Number"
                                            value="<?= isset($student['national_id_number']) ? htmlspecialchars($student['national_id_number']) : '' ?>" />
                                    </div>
                                </div>

                                <!-- Row 2: Banking Details -->
                                <div class="row" style="margin-top: 15px;">
                                    <div class="col-sm-4">
                                        <label>Bank Account Number</label>
                                        <input type="text" class="form-control" name="bank_account_number"
                                            placeholder="Enter Bank Account Number"
                                            value="<?= isset($student['bank_account_number']) ? htmlspecialchars($student['bank_account_number']) : '' ?>" />
                                    </div>
                                    <div class="col-sm-4">
                                        <label>Bank Name</label>
                                        <input type="text" class="form-control" name="bank_name"
                                            placeholder="Enter Bank Name"
                                            value="<?= isset($student['bank_name']) ? htmlspecialchars($student['bank_name']) : '' ?>" />
                                    </div>
                                    <div class="col-sm-4">
                                        <label>IFSC Code</label>
                                        <input type="text" class="form-control" name="ifsc_code"
                                            placeholder="Enter IFSC Code"
                                            value="<?= isset($student['ifsc_code']) ? htmlspecialchars($student['ifsc_code']) : '' ?>" />
                                    </div>
                                </div>

                                <!-- Row 3: Notes -->
                                <div class="row" style="margin-top: 15px;">
                                    <div class="col-sm-12">
                                        <label>Additional Notes</label>
                                        <textarea class="form-control" name="additional_note" rows="2"
                                            placeholder="Enter any additional notes or comments"><?= isset($student['additional_note']) ? htmlspecialchars($student['additional_note']) : '' ?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </fieldset>

                <!-- Submit Button -->
                <div class="form-actions center" style="margin-top: 20px;">
                    <button type="submit" class="btn btn-success">
                        <i class="ace-icon fa fa-check"></i>
                        <?= isset($student['student_id']) ? 'Update Student' : 'Save Student' ?>
                    </button>
                    <a href="index.php?r=students/index" class="btn btn-default">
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
    // Debug: Check if we're in edit mode
    var studentId = $('[name="student_id"]').val();
    console.log('Page loaded - Student ID:', studentId);
    console.log('Is Edit Mode:', studentId ? 'YES' : 'NO');

    // Form submission
    $('#student-form').on('submit', function(e) {
        e.preventDefault();

        var isUpdate = $('[name="student_id"]').val() ? true : false;
        var studentId = $('[name="student_id"]').val();

        // Debug logging
        console.log('Form submission - Is Update:', isUpdate);
        console.log('Student ID:', studentId);
        console.log('Form data being sent...');

        var formData = new FormData(this);

        // Debug: Log all form data
        console.log('Form Data Contents:');
        for (var pair of formData.entries()) {
            console.log(pair[0] + ': ' + pair[1]);
        }

        $.ajax({
            url: 'index.php?r=students/savestudent',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            beforeSend: function() {
                $('#lmyModal').show();
            },
            complete: function() {
                $('#lmyModal').hide();
            },
            success: function(response) {
                if (isUpdate) {
                    // For UPDATE: Stay on same page
                    Swal.fire({
                        icon: 'success',
                        title: 'Updated!',
                        text: response,
                        confirmButtonText: 'OK'
                    }).then(() => {
                        window.scrollTo({
                            top: 0,
                            behavior: 'smooth'
                        });
                        window.location.href = 'index.php?r=students/index';
                    });
                } else {
                    // For NEW: Redirect to list
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response,
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = 'index.php?r=students/index';
                    });
                }
            },
            error: function(xhr, status, error) {
                var errorMessage = 'Failed to save student information';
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