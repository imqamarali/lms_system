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

            <div class="nav-search" id="nav-search">
                <form class="form-search">
                    <span class="input-icon">
                        <input type="text" placeholder="Search ..." class="nav-search-input" id="nav-search-input"
                            autocomplete="off" />
                        <i class="ace-icon fa fa-search nav-search-icon"></i>
                    </span>
                </form>
            </div><!-- /.nav-search -->
        </div>

        <div class="page-content">

            <?php if (Yii::$app->session->hasFlash('success')): ?>
            <div class="alert alert-success" id="success-message">
                <button type="button" class="close" data-dismiss="alert">
                    <i class="ace-icon fa fa-times"></i>
                </button>
                <?= Yii::$app->session->getFlash('success') ?>
            </div>
            <?php endif; ?>

            <?php if (Yii::$app->session->hasFlash('error')): ?>
            <button type="button" class="close" data-dismiss="alert">
                <i class="ace-icon fa fa-times"></i>
            </button>
            <div class="alert alert-danger" id="error-message">
                <?= Yii::$app->session->getFlash('error') ?>
            </div>
            <?php endif; ?>
            <form action="index.php?r=students/student" method="post" enctype="multipart/form-data">
                <?php echo json_encode($student); ?>
                <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />
                <fieldset>
                    <!-- Row 1: Admission and Class Details -->
                    <div class="row">
                        <div class="col-sm-3">
                            <label>Admission No *</label>
                            <input type="text" class="form-control" name="admission_no" required
                                placeholder="Enter Admission No" />
                            <span class="help-block">Please enter the Admission No</span>
                        </div>
                        <div class="col-sm-3">
                            <label>Roll Number</label>
                            <input type="text" class="form-control" name="roll_no" placeholder="Enter Roll Number" />
                            <span class="help-block">Enter the student's Roll Number (if applicable)</span>
                        </div>
                        <div class="col-sm-3">
                            <label>Class *</label>
                            <select class="chosen-select" data-placeholder="Class" name="class" required>
                                <option value="">Select Class</option>
                                <?php foreach ($classes as $class): ?>
                                <option value="<?= htmlspecialchars($class['id']) ?>">
                                    <?= htmlspecialchars($class['class_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <span class="help-block">Please select the student's class</span>
                        </div>

                        <div class="col-sm-3">
                            <label>Section *</label>
                            <select class="chosen-select" data-placeholder="Class" name="section" required>
                                <option value="">Select Section</option>
                                <?php foreach ($sections as $section): ?>
                                <option value="<?= htmlspecialchars($section['id']) ?>">
                                    <?= htmlspecialchars($section['section_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <span class="help-block">Please select the student's section</span>
                        </div>

                    </div>
                    <!-- Row 2: Student Name and Personal Details -->
                    <div class="row">
                        <div class="col-sm-3">
                            <label>First Name *</label>
                            <input type="text" class="form-control" name="firstname" required
                                placeholder="Enter First Name" />
                            <span class="help-block">Enter the student's first name</span>
                        </div>
                        <div class="col-sm-3">
                            <label>Last Name</label>
                            <input type="text" class="form-control" name="lastname" placeholder="Enter Last Name" />
                            <span class="help-block">Enter the student's last name </span>
                        </div>
                        <div class="col-sm-3">
                            <label>Gender *</label>
                            <select class="form-control" name="gender" required>
                                <option value="">Select Gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>
                            <span class="help-block">Please select the student's gender</span>
                        </div>
                        <div class="col-sm-3">
                            <label>Date of Birth *</label>
                            <input type="date" class="form-control" name="dob" required />
                            <span class="help-block">Enter the student's date of birth</span>
                        </div>
                    </div>
                    <!-- Row 3: Category, Religion, Caste, Mobile -->
                    <div class="row">
                        <div class="col-sm-3">
                            <label>Category</label>
                            <select class="form-control" name="category">
                                <?php foreach ($student_categories as $cat): ?>
                                <option value="<?= htmlspecialchars($cat['id']) ?>">
                                    <?= htmlspecialchars($cat['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <span class="help-block">Select the student's category </span>
                        </div>
                        <div class="col-sm-3">
                            <label>Religion</label>
                            <input type="text" class="form-control" name="religion" placeholder="Enter Religion" />
                            <span class="help-block">Specify the student's religion </span>
                        </div>
                        <div class="col-sm-3">
                            <label>Caste</label>
                            <input type="text" class="form-control" name="caste" placeholder="Enter Caste" />
                            <span class="help-block">Specify the student's caste </span>
                        </div>
                        <div class="col-sm-3">
                            <label>Mobile Number</label>
                            <input type="tel" class="form-control" name="mobileno" placeholder="Enter Mobile Number" />
                            <span class="help-block">Enter the student's or parent's mobile number</span>
                        </div>
                    </div>
                    <!-- Row 4: Email, Admission Date, Student Photo, Blood Group -->
                    <div class="row">
                        <div class="col-sm-3">
                            <label>Email</label>
                            <input type="email" class="form-control" name="email" placeholder="Enter Email" />
                            <span class="help-block">Enter the student's or parent's email address </span>
                        </div>
                        <div class="col-sm-3">
                            <label>Admission Date</label>
                            <input type="date" class="form-control" name="admission_date" value="2024-11-01" />
                            <span class="help-block">Enter the student's date of admission</span>
                        </div>
                        <div class="col-sm-3">
                            <label>Student Photo</label>
                            <input type="file" class="form-control" name="student_photo" />
                            <span class="help-block">Upload the student's photo (PNG, JPG, etc.)</span>
                        </div>
                        <div class="col-sm-3">
                            <label>Blood Group</label>
                            <select class="chosen-select" data-placeholder="Choose a Country..." name="blood_group">
                                <option value="">Select Blood Group</option>
                                <?php foreach ($blood_groups as $group): ?>
                                <option value="<?= htmlspecialchars($group['id']) ?>">
                                    <?= htmlspecialchars($group['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <span class="help-block">Select the student's blood group </span>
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
                            <input type="number" class="form-control" name="height" placeholder="Enter Height" />
                            <span class="help-block">Enter the student's height in centimeters </span>
                        </div>
                        <div class="col-sm-3">
                            <label>Weight (kg)</label>
                            <input type="number" class="form-control" name="weight" placeholder="Enter Weight" />
                            <span class="help-block">Enter the student's weight in kilograms </span>
                        </div>
                        <div class="col-sm-3">
                            <label>Measurement Date</label>
                            <input type="date" class="form-control" name="measurement_date" value="2024-11-01" />
                            <span class="help-block">Enter the date of physical measurement </span>
                        </div>
                    </div>
                    <!-- Row 6: Medical History -->
                    <div class="row">
                        <div class="col-sm-12">
                            <label>Medical History</label>
                            <textarea class="form-control" name="medical_history" rows="2"
                                placeholder="Enter Medical History"></textarea>
                            <span class="help-block">Provide any relevant medical history </span>
                        </div>
                    </div>
                    <fieldset>
                        <legend>Parent Details</legend>

                        <!-- Row 1: Father's Information -->
                        <div class="row">
                            <div class="col-sm-3">
                                <label>Father's Name</label>
                                <input type="text" class="form-control" name="father_name"
                                    placeholder="Enter Father's Name" />
                                <span class="help-block">Enter the father's full name</span>
                            </div>
                            <div class="col-sm-3">
                                <label>Father's Phone</label>
                                <input type="tel" class="form-control" name="father_phone"
                                    placeholder="Enter Father's Phone" />
                                <span class="help-block">Enter the father's phone number</span>
                            </div>
                            <div class="col-sm-3">
                                <label>Father's Occupation</label>
                                <input type="text" class="form-control" name="father_occupation"
                                    placeholder="Enter Occupation" />
                                <span class="help-block">Enter the father's occupation</span>
                            </div>
                            <div class="col-sm-3">
                                <label>Father's Photo</label>
                                <input type="file" class="form-control" name="father_photo" />
                                <span class="help-block">Upload a photo of the father (optional)</span>
                            </div>
                        </div>

                        <!-- Row 2: Mother's Information -->
                        <div class="row">
                            <div class="col-sm-3">
                                <label>Mother's Name</label>
                                <input type="text" class="form-control" name="mother_name"
                                    placeholder="Enter Mother's Name" />
                                <span class="help-block">Enter the mother's full name</span>
                            </div>
                            <div class="col-sm-3">
                                <label>Mother's Phone</label>
                                <input type="tel" class="form-control" name="mother_phone"
                                    placeholder="Enter Mother's Phone" />
                                <span class="help-block">Enter the mother's phone number</span>
                            </div>
                            <div class="col-sm-3">
                                <label>Mother's Occupation</label>
                                <input type="text" class="form-control" name="mother_occupation"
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
                                <label>If Guardian Is *</label>
                                <select class="form-control" name="guardian_is" required>
                                    <option value="Father">Father</option>
                                    <option value="Mother">Mother</option>
                                    <option value="Other">Other</option>
                                </select>
                                <span class="help-block">Specify if guardian is father, mother, or other</span>
                            </div>
                            <div class="col-sm-3">
                                <label>Guardian's Name *</label>
                                <input type="text" class="form-control" name="guardian_name" required
                                    placeholder="Enter Guardian's Name" />
                                <span class="help-block">Enter the guardian's full name</span>
                            </div>
                            <div class="col-sm-3">
                                <label>Guardian's Relation</label>
                                <input type="text" class="form-control" name="guardian_relation"
                                    placeholder="Enter Relation" />
                                <span class="help-block">Enter the relation to the student</span>
                            </div>
                            <div class="col-sm-3">
                                <label>Guardian's Phone *</label>
                                <input type="tel" class="form-control" name="guardian_phone" required
                                    placeholder="Enter Guardian's Phone" />
                                <span class="help-block">Enter the guardian's phone number</span>
                            </div>
                        </div>

                        <!-- Row 4: Guardian's Additional Information -->
                        <div class="row">
                            <div class="col-sm-3">
                                <label>Guardian's Occupation</label>
                                <input type="text" class="form-control" name="guardian_occupation"
                                    placeholder="Enter Occupation" />
                                <span class="help-block">Enter the guardian's occupation</span>
                            </div>
                            <div class="col-sm-3">
                                <label>Guardian's Email</label>
                                <input type="email" class="form-control" name="guardian_email"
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
                                    placeholder="Enter Address"></textarea>
                                <span class="help-block">Enter the guardian's address</span>
                            </div>
                        </div>
                    </fieldset>
                    <fieldset>
                        <legend>Miscellaneous Details</legend>

                        <!-- Row 1: Bank Account Information -->
                        <div class="row">
                            <div class="col-sm-3">
                                <label>Bank Account Number</label>
                                <input type="text" class="form-control" name="bank_account_number"
                                    placeholder="Enter Account Number" />
                                <span class="help-block">Enter the student's or parent's bank account number (if
                                    applicable)</span>
                            </div>
                            <div class="col-sm-3">
                                <label>Bank Name</label>
                                <input type="text" class="form-control" name="bank_name"
                                    placeholder="Enter Bank Name" />
                                <span class="help-block">Enter the name of the bank (if applicable)</span>
                            </div>
                            <div class="col-sm-3">
                                <label>IFSC Code</label>
                                <input type="text" class="form-control" name="ifsc_code"
                                    placeholder="Enter IFSC Code" />
                                <span class="help-block">Enter the IFSC code for the bank account (if
                                    applicable)</span>
                            </div>
                            <div class="col-sm-3">
                                <label>National Identification Number</label>
                                <input type="text" class="form-control" name="national_id_number"
                                    placeholder="Enter National ID" />
                                <span class="help-block">Enter the national ID number (if applicable)</span>
                            </div>
                        </div>

                        <!-- Row 2: Local ID, RTE, and Previous School Details -->
                        <div class="row">
                            <div class="col-sm-3">
                                <label>Local Identification Number</label>
                                <input type="text" class="form-control" name="local_id_number"
                                    placeholder="Enter Local ID" />
                                <span class="help-block">Enter the local ID number (if applicable)</span>
                            </div>
                            <div class="col-sm-3">
                                <label>RTE (Right to Education)</label>
                                <div>
                                    <label class="radio-inline">
                                        <input type="radio" name="rte" value="Yes"> Yes
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="rte" value="No"> No
                                    </label>
                                </div>
                                <span class="help-block">Select if the student is under the RTE scheme</span>
                            </div>
                            <div class="col-sm-3">
                                <label>Previous School Details</label>
                                <textarea class="form-control" name="previous_school" rows="2"
                                    placeholder="Enter Previous School Details"></textarea>
                                <span class="help-block">Provide details of the student's previous school (if
                                    applicable)</span>
                            </div>
                            <div class="col-sm-3">
                                <label>Additional Note</label>
                                <textarea class="form-control" name="additional_note" rows="2"
                                    placeholder="Add any other relevant information"></textarea>
                                <span class="help-block">Include any additional notes or comments</span>
                            </div>
                        </div>
                    </fieldset>
                    <fieldset>
                        <legend>Upload Documents</legend>
                        <div class="row">
                            <div class="col-sm-3">
                                <label>Title</label>
                                <input type="text" class="form-control" name="document_1_title" required
                                    placeholder="Enter Document Title" />
                            </div>
                            <div class="col-sm-3">
                                <label>Document</label>
                                <input type="file" class="form-control" name="document_1_file" />
                                <span class="help-block">Upload a document (optional)</span>
                            </div>

                            <div class="col-sm-3">
                                <label>Title</label>
                                <input type="text" class="form-control" name="document_2_title" required
                                    placeholder="Enter Document Title" />
                            </div>
                            <div class="col-sm-3">
                                <label>Document</label>
                                <input type="file" class="form-control" name="document_2_file" />
                                <span class="help-block">Upload a document (optional)</span>
                            </div>

                        </div>

                        <div class="row">
                            <div class="col-sm-3">
                                <input type="text" class="form-control" name="document_3_title" required
                                    placeholder="Enter Document Title" />
                            </div>
                            <div class="col-sm-3">
                                <input type="file" class="form-control" name="document_3_file" />
                                <span class="help-block">Upload a document (optional)</span>
                            </div>

                            <div class="col-sm-3">
                                <label>Title</label>
                                <input type="text" class="form-control" name="document_4_title" required
                                    placeholder="Enter Document Title" />
                            </div>
                            <div class="col-sm-3">
                                <label>Document</label>
                                <input type="file" class="form-control" name="document_4_file" />
                                <span class="help-block">Upload a document (optional)</span>
                            </div>

                        </div>

                    </fieldset>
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


<!-- Include Bootstrap JS for modal functionality -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>