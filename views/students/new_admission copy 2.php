<!-- Add this inside your <head> or before closing </body> tag -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Home</a>
                </li>
                <li class="active">Student Admission</li>
            </ul><!-- /.breadcrumb -->

        </div <div class="page-content">
        <!--action="index.php?r=students/student"-->
        <form id="student-form" method="post" enctype="multipart/form-data">
            <?php //echo json_encode($student);
            ?>
            <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />
            <fieldset style="padding: 17px;">
                <div class="widget-box">
                    <div class="widget-header widget-header-blue widget-header-flat toggle-header">
                        <h4 class="widget-title lighter">Basic Information</h4>
                    </div>
                    <div class="widget-body">
                        <div class="widget-main">
                            <!-- Row 1: Admission and Class Details -->
                            <input type="hidden" class="form-control" name="student_id"
                                value="<?= isset($student['student_id']) ? htmlspecialchars($student['student_id']) : '' ?>" />

                            <div class="row">
                                <div class="col-sm-3">
                                    <label>Admission No <span style="color: red">*</span></label>
                                    <input type="text" class="form-control" name="admission_no" required
                                        placeholder="Enter Admission No"
                                        value="<?= isset($student['admission_no']) ? htmlspecialchars($student['admission_no']) : '' ?>" />
                                    <span class="help-block">Please enter the Admission No</span>
                                </div>
                                <div class="col-sm-3">
                                    <label>Roll Number</label>
                                    <input type="text" class="form-control" name="roll_no"
                                        placeholder="Enter Roll Number"
                                        value="<?= isset($student['roll_no']) ? htmlspecialchars($student['roll_no']) : '' ?>" />
                                    <span class="help-block">Enter the student's Roll Number (if applicable)</span>
                                </div>
                                <div class="col-sm-3">
                                    <label>Class <span style="color: red">*</span></label>
                                    <select class="chosen-select" data-placeholder="Class" name="class" required>
                                        <option value="">Select Class</option>
                                        <?php foreach ($classes as $class): ?>
                                            <option value="<?= htmlspecialchars($class['id']) ?>"
                                                <?= isset($student['class_id']) && $student['class_id'] == $class['id'] ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($class['class_name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <span class="help-block">Please select the student's class</span>
                                </div>

                                <div class="col-sm-3">
                                    <label>Section <span style="color: red">*</span></label>
                                    <select class="chosen-select" data-placeholder="Section" name="section" required>
                                        <option value="">Select Section</option>
                                        <?php foreach ($sections as $section): ?>
                                            <option value="<?= htmlspecialchars($section['id']) ?>"
                                                <?= isset($student['section_id']) && $student['section_id'] == $section['id'] ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($section['section_name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <span class="help-block">Please select the student's section</span>
                                </div>
                            </div>

                            <!-- Row 2: Student Name and Personal Details -->
                            <div class="row">
                                <div class="col-sm-3">
                                    <label>First Name <span style="color: red">*</span></label>
                                    <input type="text" class="form-control" name="firstname" required
                                        placeholder="Enter First Name"
                                        value="<?= isset($student['first_name']) ? htmlspecialchars($student['first_name']) : '' ?>" />
                                    <span class="help-block">Enter the student's first name</span>
                                </div>
                                <div class="col-sm-3">
                                    <label>Last Name</label>
                                    <input type="text" class="form-control" name="lastname"
                                        placeholder="Enter Last Name"
                                        value="<?= isset($student['last_name']) ? htmlspecialchars($student['last_name']) : '' ?>" />
                                    <span class="help-block">Enter the student's last name</span>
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
                                        <option value="Other"
                                            <?= isset($student['gender']) && $student['gender'] == 'Other' ? 'selected' : '' ?>>
                                            Other</option>
                                    </select>
                                    <span class="help-block">Please select the student's gender</span>
                                </div>
                                <div class="col-sm-3">
                                    <label>Date of Birth <span style="color: red">*</span></label>
                                    <input type="date" class="form-control" name="dob" required
                                        value="<?= isset($student['dob']) ? htmlspecialchars($student['dob']) : '' ?>" />
                                    <span class="help-block">Enter the student's date of birth</span>
                                </div>
                            </div>

                            <!-- Row 3: Category, Religion, Caste, Mobile -->
                            <div class="row">
                                <div class="col-sm-3">
                                    <label>Category</label>
                                    <select class="form-control" name="category">
                                        <?php foreach ($student_categories as $cat): ?>
                                            <option value="<?= htmlspecialchars($cat['id']) ?>"
                                                <?= isset($student['category']) && $student['category'] == $cat['id'] ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($cat['name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <span class="help-block">Select the student's category</span>
                                </div>
                                <div class="col-sm-3">
                                    <label>Religion</label>
                                    <input type="text" class="form-control" name="religion" placeholder="Enter Religion"
                                        value="<?= isset($student['religion']) ? htmlspecialchars($student['religion']) : '' ?>" />
                                    <span class="help-block">Specify the student's religion</span>
                                </div>
                                <div class="col-sm-3">
                                    <label>Caste</label>
                                    <input type="text" class="form-control" name="caste" placeholder="Enter Caste"
                                        value="<?= isset($student['caste']) ? htmlspecialchars($student['caste']) : '' ?>" />
                                    <span class="help-block">Specify the student's caste</span>
                                </div>
                                <div class="col-sm-3">
                                    <label>Mobile Number</label>
                                    <input type="tel" class="form-control" name="mobileno"
                                        placeholder="Enter Mobile Number"
                                        value="<?= isset($student['mobile_number']) ? htmlspecialchars($student['mobile_number']) : '' ?>" />
                                    <span class="help-block">Enter the student's or parent's mobile number</span>
                                </div>
                            </div>

                            <!-- Row 4: Email, Admission Date, Student Photo, Blood Group -->
                            <div class="row">
                                <div class="col-sm-3">
                                    <label>Email</label>
                                    <input type="email" class="form-control" name="email" placeholder="Enter Email"
                                        value="<?= isset($student['email']) ? htmlspecialchars($student['email']) : '' ?>" />
                                    <span class="help-block">Enter the student's or parent's email address</span>
                                </div>
                                <div class="col-sm-3">
                                    <label>Admission Date</label>
                                    <input type="date" class="form-control" name="admission_date"
                                        value="<?= isset($student['admission_date']) ? htmlspecialchars($student['admission_date']) : '2024-11-01' ?>" />
                                    <span class="help-block">Enter the student's date of admission</span>
                                </div>
                                <div class="col-sm-3">
                                    <label>Student Photo</label>
                                    <input type="file" class="form-control" name="student_photo" />
                                    <span class="help-block">Upload the student's photo (PNG, JPG, etc.)</span>
                                </div>
                                <div class="col-sm-3">
                                    <label>Blood Group</label>
                                    <select class="chosen-select" data-placeholder="Choose a Country..."
                                        name="blood_group">
                                        <option value="">Select Blood Group</option>
                                        <?php foreach ($blood_groups as $group): ?>
                                            <option value="<?= htmlspecialchars($group['id']) ?>"
                                                <?= isset($student['blood_group_id']) && $student['blood_group_id'] == $group['id'] ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($group['name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <span class="help-block">Select the student's blood group</span>
                                </div>
                            </div>

                            <!-- Row 5: House, Height, Weight, Measurement Date -->
                            <div class="row">
                                <div class="col-sm-3">
                                    <label>House</label>
                                    <select class="form-control" name="school_house_id">
                                        <option value="">Select House</option>
                                        <!-- Populate with house options -->
                                    </select>
                                    <span class="help-block">Select the student's assigned house </span>
                                </div>
                                <div class="col-sm-3">
                                    <label>Height (cm)</label>
                                    <input type="number" class="form-control" name="height" placeholder="Enter Height"
                                        value="<?= isset($student['height']) ? htmlspecialchars($student['height']) : '' ?>" />
                                    <span class="help-block">Enter the student's height in centimeters</span>
                                </div>
                                <div class="col-sm-3">
                                    <label>Weight (kg)</label>
                                    <input type="text" class="form-control" name="weight" placeholder="Enter Weight"
                                        value="<?= isset($student['weight']) ? htmlspecialchars($student['weight']) : '' ?>" />
                                    <span class="help-block">Enter the student's weight in kilograms</span>
                                </div>
                                <div class="col-sm-3">
                                    <label>Measurement Date</label>
                                    <input type="date" class="form-control" name="measurement_date"
                                        value="<?= isset($student['measurement_date']) ? htmlspecialchars($student['measurement_date']) : '2024-11-01' ?>" />
                                    <span class="help-block">Enter the date of physical measurement</span>
                                </div>
                            </div>

                            <!-- Row 6: Medical History -->
                            <div class="row">
                                <div class="col-sm-12">
                                    <label>Medical History</label>
                                    <textarea class="form-control" name="medical_history" rows="2"
                                        placeholder="Enter Medical History"><?= isset($student['medical_history']) ? htmlspecialchars($student['medical_history']) : '' ?></textarea>
                                    <span class="help-block">Provide any relevant medical history</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="widget-box">
                    <div class="widget-header widget-header-blue widget-header-flat toggle-header">
                        <h4 class="widget-title lighter">Parent Details</h4>
                    </div>
                    <div class="widget-body">
                        <div class="widget-main">
                            <input type="hidden" class="form-control" name="parent_id"
                                value="<?= isset($student['parent_id']) ? htmlspecialchars($student['parent_id']) : '' ?>" />

                            <!-- Row 1: Father's Information -->
                            <div class="row">
                                <div class="col-sm-3">
                                    <label>Father's Name <span style="color: red">*</span></label>
                                    <input type="text" class="form-control" name="father_name" required
                                        value="<?= isset($student['father_name']) ? htmlspecialchars($student['father_name']) : '' ?>"
                                        placeholder="Enter Father's Name" />
                                    <span class="help-block">Enter the father's full name</span>
                                </div>
                                <div class="col-sm-3">
                                    <label>Father's Phone <span style="color: red">*</span></label>
                                    <input type="tel" class="form-control" name="father_phone" required
                                        value="<?= isset($student['father_phone']) ? htmlspecialchars($student['father_phone']) : '' ?>"
                                        placeholder="Enter Father's Phone" />
                                    <span class="help-block">Enter the father's phone number</span>
                                </div>
                                <div class="col-sm-3">
                                    <label>Father's Occupation <span style="color: red">*</span></label>
                                    <input type="text" class="form-control" name="father_occupation" required
                                        value="<?= isset($student['father_occupation']) ? htmlspecialchars($student['father_occupation']) : '' ?>"
                                        placeholder="Enter Occupation" />
                                    <span class="help-block">Enter the father's occupation</span>
                                </div>
                                <div class="col-sm-3">
                                    <label>Father's Photo <span style="color: red">*</span></label>
                                    <input type="file" class="form-control" name="father_photo" />
                                    <span class="help-block">Upload a photo of the father (optional)</span>
                                </div>
                            </div>

                            <!-- Row 2: Mother's Information -->
                            <div class="row">
                                <div class="col-sm-3">
                                    <label>Mother's Name</label>
                                    <input type="text" class="form-control" name="mother_name"
                                        value="<?= isset($student['mother_name']) ? htmlspecialchars($student['mother_name']) : '' ?>"
                                        placeholder="Enter Mother's Name" />
                                    <span class="help-block">Enter the mother's full name</span>
                                </div>
                                <div class="col-sm-3">
                                    <label>Mother's Phone</label>
                                    <input type="tel" class="form-control" name="mother_phone"
                                        value="<?= isset($student['mother_phone']) ? htmlspecialchars($student['mother_phone']) : '' ?>"
                                        placeholder="Enter Mother's Phone" />
                                    <span class="help-block">Enter the mother's phone number</span>
                                </div>
                                <div class="col-sm-3">
                                    <label>Mother's Occupation</label>
                                    <input type="text" class="form-control" name="mother_occupation"
                                        value="<?= isset($student['mother_occupation']) ? htmlspecialchars($student['mother_occupation']) : '' ?>"
                                        placeholder="Enter Occupation" />
                                    <span class="help-block">Enter the mother's occupation</span>
                                </div>
                                <div class="col-sm-3">
                                    <label>Mother's Photo</label>
                                    <input type="file" class="form-control" name="mother_photo" />
                                    <span class="help-block">Upload a photo of the mother (optional)</span>
                                </div>
                            </div>

                            <!-- Row 3: Guardian Information -->
                            <div class="row">
                                <div class="col-sm-3">
                                    <label>Guardian <span style="color: red">*</span></label>
                                    <select class="form-control" name="guardian_is">
                                        <option value="Father"
                                            <?= (isset($student['guardian_is']) && $student['guardian_is'] == 'Father') ? 'selected' : '' ?>>
                                            Father</option>
                                        <option value="Mother"
                                            <?= (isset($student['guardian_is']) && $student['guardian_is'] == 'Mother') ? 'selected' : '' ?>>
                                            Mother</option>
                                        <option value="Other"
                                            <?= (isset($student['guardian_is']) && $student['guardian_is'] == 'Other') ? 'selected' : '' ?>>
                                            Other</option>
                                    </select>
                                    <span class="help-block">Specify if guardian is father, mother, or other</span>
                                </div>
                                <div class="col-sm-3">
                                    <label>Guardian's Name </label>
                                    <input type="text" class="form-control" name="guardian_name"
                                        value="<?= isset($student['guardian_name']) ? htmlspecialchars($student['guardian_name']) : '' ?>"
                                        placeholder="Enter Guardian's Name" />
                                    <span class="help-block">Enter the guardian's full name</span>
                                </div>
                                <div class="col-sm-3">
                                    <label>Guardian's Relation</label>
                                    <input type="text" class="form-control" name="guardian_relation"
                                        value="<?= isset($student['relation']) ? htmlspecialchars($student['relation']) : '' ?>"
                                        placeholder="Enter Relation" />
                                    <span class="help-block">Enter the relation to the student</span>
                                </div>
                                <div class="col-sm-3">
                                    <label>Guardian's Phone </label>
                                    <input type="tel" class="form-control" name="guardian_phone"
                                        value="<?= isset($student['guardian_phone']) ? htmlspecialchars($student['guardian_phone']) : '' ?>"
                                        placeholder="Enter Guardian's Phone" />
                                    <span class="help-block">Enter the guardian's phone number</span>
                                </div>
                            </div>

                            <!-- Row 4: Guardian's Additional Information -->
                            <div class="row">
                                <div class="col-sm-3">
                                    <label>Guardian's Occupation</label>
                                    <input type="text" class="form-control" name="guardian_occupation"
                                        value="<?= isset($student['guardian_occupation']) ? htmlspecialchars($student['guardian_occupation']) : '' ?>"
                                        placeholder="Enter Occupation" />
                                    <span class="help-block">Enter the guardian's occupation</span>
                                </div>
                                <div class="col-sm-3">
                                    <label>Guardian's Email</label>
                                    <input type="email" class="form-control" name="guardian_email"
                                        value="<?= isset($student['guardian_email']) ? htmlspecialchars($student['guardian_email']) : '' ?>"
                                        placeholder="Enter Guardian's Email" />
                                    <span class="help-block">Enter the guardian's email address</span>
                                </div>
                                <div class="col-sm-3">
                                    <label>Guardian's Photo</label>
                                    <input type="file" class="form-control" name="guardian_photo" />
                                    <span class="help-block">Upload a photo of the guardian (optional)</span>
                                </div>
                                <div class="col-sm-3">
                                    <label>Guardian's Address</label>
                                    <textarea class="form-control" name="guardian_address" rows="2"
                                        placeholder="Enter Address"><?= isset($student['guardian_address']) ? htmlspecialchars($student['guardian_address']) : '' ?></textarea>
                                    <span class="help-block">Enter the guardian's address</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="widget-box">
                    <div class="widget-header widget-header-blue widget-header-flat toggle-header">
                        <h4 class="widget-title lighter">Miscellaneous Details</h4>
                    </div>
                    <div class="widget-body">
                        <div class="widget-main">
                            <input type="hidden" class="form-control" name="miscellaneous_id"
                                value="<?= isset($student['miscellaneous_id']) ? htmlspecialchars($student['miscellaneous_id']) : '' ?>" />

                            <!-- Row 1: Bank Account Information -->
                            <div class="row">
                                <div class="col-sm-3">
                                    <label>Bank Account Number</label>
                                    <input type="text" class="form-control" name="bank_account_number"
                                        value="<?= htmlspecialchars($student['bank_account_number'] ?? '') ?>"
                                        placeholder="Enter Account Number" />
                                    <span class="help-block">Enter the student's or parent's bank account number (if
                                        applicable)</span>
                                </div>
                                <div class="col-sm-3">
                                    <label>Bank Name</label>
                                    <input type="text" class="form-control" name="bank_name"
                                        value="<?= htmlspecialchars($student['bank_name'] ?? '') ?>"
                                        placeholder="Enter Bank Name" />
                                    <span class="help-block">Enter the name of the bank (if applicable)</span>
                                </div>
                                <div class="col-sm-3">
                                    <label>IFSC Code</label>
                                    <input type="text" class="form-control" name="ifsc_code"
                                        value="<?= htmlspecialchars($student['ifsc_code'] ?? '') ?>"
                                        placeholder="Enter IFSC Code" />
                                    <span class="help-block">Enter the IFSC code for the bank account (if
                                        applicable)</span>
                                </div>
                                <div class="col-sm-3">
                                    <label>National Identification Number</label>
                                    <input type="text" class="form-control" name="national_id_number"
                                        value="<?= htmlspecialchars($student['national_id_number'] ?? '') ?>"
                                        placeholder="Enter National ID" />
                                    <span class="help-block">Enter the national ID number (if applicable)</span>
                                </div>
                            </div>

                            <!-- Row 2: Local ID, RTE, and Previous School Details -->
                            <div class="row">
                                <div class="col-sm-3">
                                    <label>Local Identification Number</label>
                                    <input type="text" class="form-control" name="local_id_number"
                                        value="<?= htmlspecialchars($student['local_id_number'] ?? '') ?>"
                                        placeholder="Enter Local ID" />
                                    <span class="help-block">Enter the local ID number (if applicable)</span>
                                </div>
                                <div class="col-sm-3">
                                    <label>RTE (Right to Education)</label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" name="rte" value="Yes"
                                                <?= $student['rte'] ?? '' == 'Yes' ? 'checked' : '' ?>> Yes
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="rte" value="No"
                                                <?= $student['rte'] ?? '' == 'No' ? 'checked' : '' ?>> No
                                        </label>
                                    </div>
                                    <span class="help-block">Select if the student is under the RTE scheme</span>
                                </div>
                                <div class="col-sm-3">
                                    <label>Previous School Details</label>
                                    <textarea class="form-control" name="previous_school" rows="2"
                                        placeholder="Enter Previous School Details"><?= htmlspecialchars($student['previous_school'] ?? '') ?></textarea>
                                    <span class="help-block">Provide details of the student's previous school (if
                                        applicable)</span>
                                </div>
                                <div class="col-sm-3">
                                    <label>Additional Note</label>
                                    <textarea class="form-control" name="additional_note" rows="2"
                                        placeholder="Add any other relevant information"><?= htmlspecialchars($student['additional_note'] ?? '') ?></textarea>
                                    <span class="help-block">Include any additional notes or comments</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="widget-box" style="display: none;">
                    <div class="widget-header widget-header-blue widget-header-flat toggle-header">
                        <h4 class="widget-title lighter">Upload Documents</h4>
                    </div>
                    <div class="widget-body">
                        <div class="widget-main">
                            <input type="hidden" class="form-control" name="miscellaneous_id"
                                value="<?= isset($student['miscellaneous_id']) ? htmlspecialchars($student['miscellaneous_id']) : '' ?>" />

                            <div class="row">
                                <!-- Document 1 -->
                                <div class="col-sm-3">
                                    <label>Title</label>
                                    <input type="text" class="form-control" name="document_1_title"
                                        value="<?= isset($student['documents'][0]['title']) ? htmlspecialchars($student['documents'][0]['title']) : '' ?>"
                                        placeholder="Enter Document Title" />
                                </div>
                                <div class="col-sm-3">
                                    <label>Document</label>
                                    <input type="file" class="form-control" name="document_1_file" />
                                    <?php if (isset($student['documents'][0]['file'])): ?>
                                        <span class="help-block">Current File: <a
                                                href="<?= htmlspecialchars($student['documents'][0]['file']) ?>"
                                                target="_blank">View Document</a></span>
                                    <?php else: ?>
                                        <span class="help-block">Upload a document (optional)</span>
                                    <?php endif; ?>
                                </div>

                                <!-- Document 2 -->
                                <div class="col-sm-3">
                                    <label>Title</label>
                                    <input type="text" class="form-control" name="document_2_title"
                                        value="<?= isset($student['documents'][1]['title']) ? htmlspecialchars($student['documents'][1]['title']) : '' ?>"
                                        placeholder="Enter Document Title" />
                                </div>
                                <div class="col-sm-3">
                                    <label>Document</label>
                                    <input type="file" class="form-control" name="document_2_file" />
                                    <?php if (isset($student['documents'][1]['file'])): ?>
                                        <span class="help-block">Current File: <a
                                                href="<?= htmlspecialchars($student['documents'][1]['file']) ?>"
                                                target="_blank">View Document</a></span>
                                    <?php else: ?>
                                        <span class="help-block">Upload a document (optional)</span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="row">
                                <!-- Document 3 -->
                                <div class="col-sm-3">
                                    <label>Title</label>
                                    <input type="text" class="form-control" name="document_3_title"
                                        value="<?= isset($student['documents'][2]['title']) ? htmlspecialchars($student['documents'][2]['title']) : '' ?>"
                                        placeholder="Enter Document Title" />
                                </div>
                                <div class="col-sm-3">
                                    <label>Document</label>
                                    <input type="file" class="form-control" name="document_3_file" />
                                    <?php if (isset($student['documents'][2]['file'])): ?>
                                        <span class="help-block">Current File: <a
                                                href="<?= htmlspecialchars($student['documents'][2]['file']) ?>"
                                                target="_blank">View Document</a></span>
                                    <?php else: ?>
                                        <span class="help-block">Upload a document (optional)</span>
                                    <?php endif; ?>
                                </div>

                                <!-- Document 4 -->
                                <div class="col-sm-3">
                                    <label>Title</label>
                                    <input type="text" class="form-control" name="document_4_title"
                                        value="<?= isset($student['documents'][3]['title']) ? htmlspecialchars($student['documents'][3]['title']) : '' ?>"
                                        placeholder="Enter Document Title" />
                                </div>
                                <div class="col-sm-3">
                                    <label>Document</label>
                                    <input type="file" class="form-control" name="document_4_file" />
                                    <?php if (isset($student['documents'][3]['file'])): ?>
                                        <span class="help-block">Current File: <a
                                                href="<?= htmlspecialchars($student['documents'][3]['file']) ?>"
                                                target="_blank">View Document</a></span>
                                    <?php else: ?>
                                        <span class="help-block">Upload a document (optional)</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </fieldset>
            <div class="form-actions center">
                <button type="submit" class="btn btn-sm btn-success">
                    Save
                    <i class="ace-icon fa fa-check "></i>
                </button>
            </div>
        </form>


    </div><!-- /.page-content -->
</div>
</div><!-- /.main-content -->

<div class="modal fade in" id="lmyModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog" style="width:45% !important;" role="document">
        <div class="modal-content" style="background: rgb(0,0,0,0); border: 0;">
            <div class="modal-body" style="height:400px;">
                <div id="loader" style="text-align: center;">
                    <i class="ace-icon fa fa-spinner fa-spin blue" style="font-size: 100px"></i>
                </div>
            </div>
            <script>
                function remove1() {
                    $('#lmyModal').css('display', 'none');
                }
            </script>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Include Bootstrap JS for modal functionality -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<link href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.8.7/chosen.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.8.7/chosen.jquery.min.js"></script>
<script>
    $(document).ready(function() {
        $('#student-form').on('submit', function(e) {
            e.preventDefault(); // prevent form's default submission

            var formData = new FormData(this);

            $.ajax({
                url: 'index.php?r=students/student', // or use Yii::getAlias('@web') if needed
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $('#loader').show();
                    $("#lmyModal").show();
                },
                complete: function() {
                    $('#loader').hide();
                    $("#lmyModal").hide();
                },
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Saved!',
                        text: response,
                        timer: 5000,
                        showConfirmButton: false
                    });
                    window.location.href = 'index.php?r=students/index'
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Something went wrong!',
                        text: error
                    });
                    return;
                }
            });
        });
    });
    $(document).ready(function() {
        // Attach click event to widget headers
        $('.toggle-header').on('click', function() {
            // Toggle visibility of the corresponding body
            $(this).next('.widget-body').slideToggle();
            // Optionally, toggle an active class on the header
            $(this).toggleClass('active');
        });
    });
</script>

<style>
    .widget-header.active {
        background-color: #f0f0f0;
        /* Optional styling for active header */
    }
</style>