<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Recruitment</a>
                </li>
                <li>
                    <a href="index.php?r=recruitment/applicants">Applicants</a>
                </li>
                <li class="active"><?= isset($applicant['applicant_id']) ? 'Update Applicant' : 'Add Applicant' ?></li>
            </ul>
        </div>

        <div class="page-content">
            <form id="applicant-form" method="post" enctype="multipart/form-data">
                <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />
                <input type="hidden" name="applicant_id"
                    value="<?= htmlspecialchars($applicant['applicant_id'] ?? '') ?>" />

                <!-- Personal Information -->
                <div class="widget-box">
                    <div class="widget-header widget-header-blue widget-header-flat">
                        <h4 class="widget-title lighter">Personal Information</h4>
                    </div>
                    <div class="widget-body">
                        <div class="widget-main">
                            <div class="row">
                                <div class="col-sm-4">
                                    <label>Vacancy <span style="color: red">*</span></label>
                                    <select class="form-control" name="vacancy_id" required>
                                        <option value="">Select Vacancy</option>
                                        <?php foreach ($vacancies as $vacancy): ?>
                                            <option value="<?= $vacancy['vacancy_id'] ?>"
                                                <?= isset($applicant['vacancy_id']) && $applicant['vacancy_id'] == $vacancy['vacancy_id'] ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($vacancy['designation']) ?> -
                                                <?= htmlspecialchars($vacancy['subjects']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-sm-4">
                                    <label>First Name <span style="color: red">*</span></label>
                                    <input type="text" class="form-control" name="first_name" required
                                        placeholder="Enter First Name"
                                        value="<?= htmlspecialchars($applicant['first_name'] ?? '') ?>" />
                                </div>
                                <div class="col-sm-4">
                                    <label>Last Name <span style="color: red">*</span></label>
                                    <input type="text" class="form-control" name="last_name" required
                                        placeholder="Enter Last Name"
                                        value="<?= htmlspecialchars($applicant['last_name'] ?? '') ?>" />
                                </div>
                            </div>

                            <div class="row" style="margin-top: 15px;">
                                <div class="col-sm-4">
                                    <label>Email <span style="color: red">*</span></label>
                                    <input type="email" class="form-control" name="email" required
                                        placeholder="Enter Email"
                                        value="<?= htmlspecialchars($applicant['email'] ?? '') ?>" />
                                </div>
                                <div class="col-sm-4">
                                    <label>Phone <span style="color: red">*</span></label>
                                    <input type="tel" class="form-control" name="phone" required
                                        placeholder="Enter Phone Number"
                                        value="<?= htmlspecialchars($applicant['phone'] ?? '') ?>" />
                                </div>
                                <div class="col-sm-4">
                                    <label>Gender <span style="color: red">*</span></label>
                                    <select class="form-control" name="gender" required>
                                        <option value="">Select Gender</option>
                                        <option value="Male"
                                            <?= isset($applicant['gender']) && $applicant['gender'] == 'Male' ? 'selected' : '' ?>>
                                            Male</option>
                                        <option value="Female"
                                            <?= isset($applicant['gender']) && $applicant['gender'] == 'Female' ? 'selected' : '' ?>>
                                            Female</option>
                                        <option value="Other"
                                            <?= isset($applicant['gender']) && $applicant['gender'] == 'Other' ? 'selected' : '' ?>>
                                            Other</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row" style="margin-top: 15px;">
                                <div class="col-sm-4">
                                    <label>Date of Birth <span style="color: red">*</span></label>
                                    <input type="date" class="form-control" name="dob" required
                                        value="<?= htmlspecialchars($applicant['dob'] ?? '') ?>" />
                                </div>
                                <div class="col-sm-8">
                                    <label>Address</label>
                                    <textarea class="form-control" name="address" rows="1"
                                        placeholder="Enter Address"><?= htmlspecialchars($applicant['address'] ?? '') ?></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Academic Details -->
                <div class="widget-box" style="margin-top: 20px;">
                    <div class="widget-header widget-header-blue widget-header-flat">
                        <h4 class="widget-title lighter">Academic Details</h4>
                    </div>
                    <div class="widget-body">
                        <div class="widget-main">
                            <div class="row">
                                <div class="col-sm-3">
                                    <label>Highest Qualification <span style="color: red">*</span></label>
                                    <input type="text" class="form-control" name="qualification" required
                                        placeholder="e.g., Master's in Education"
                                        value="<?= htmlspecialchars($applicant['qualification'] ?? '') ?>" />
                                </div>
                                <div class="col-sm-3">
                                    <label>Institution <span style="color: red">*</span></label>
                                    <input type="text" class="form-control" name="institution" required
                                        placeholder="Enter Institution Name"
                                        value="<?= htmlspecialchars($applicant['institution'] ?? '') ?>" />
                                </div>
                                <div class="col-sm-3">
                                    <label>Passing Year <span style="color: red">*</span></label>
                                    <input type="number" class="form-control" name="passing_year" required
                                        placeholder="e.g., 2020" min="1950" max="2030"
                                        value="<?= htmlspecialchars($applicant['passing_year'] ?? '') ?>" />
                                </div>
                                <div class="col-sm-3">
                                    <label>Grade/CGPA <span style="color: red">*</span></label>
                                    <input type="text" class="form-control" name="grade" required
                                        placeholder="e.g., 3.5/4.0 or A"
                                        value="<?= htmlspecialchars($applicant['grade'] ?? '') ?>" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Experience Details -->
                <div class="widget-box" style="margin-top: 20px;">
                    <div class="widget-header widget-header-blue widget-header-flat">
                        <h4 class="widget-title lighter">Experience Details</h4>
                    </div>
                    <div class="widget-body">
                        <div class="widget-main">
                            <div class="row">
                                <div class="col-sm-4">
                                    <label>Total Experience (Years)</label>
                                    <input type="number" class="form-control" name="experience_years" min="0" step="0.5"
                                        placeholder="Enter Years of Experience"
                                        value="<?= htmlspecialchars($applicant['experience_years'] ?? '0') ?>" />
                                </div>
                                <div class="col-sm-4">
                                    <label>Last Organization</label>
                                    <input type="text" class="form-control" name="last_organization"
                                        placeholder="Enter Last Organization Name"
                                        value="<?= htmlspecialchars($applicant['last_organization'] ?? '') ?>" />
                                </div>
                                <div class="col-sm-4">
                                    <label>Last Designation</label>
                                    <input type="text" class="form-control" name="last_designation"
                                        placeholder="Enter Last Designation"
                                        value="<?= htmlspecialchars($applicant['last_designation'] ?? '') ?>" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Certifications -->
                <div class="widget-box" style="margin-top: 20px;">
                    <div class="widget-header widget-header-blue widget-header-flat">
                        <h4 class="widget-title lighter">Certifications</h4>
                    </div>
                    <div class="widget-body">
                        <div class="widget-main">
                            <div class="row">
                                <div class="col-sm-12">
                                    <label>Certifications (if any)</label>
                                    <textarea class="form-control" name="certifications" rows="3"
                                        placeholder="List any relevant certifications, one per line"><?= htmlspecialchars($applicant['certifications'] ?? '') ?></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Documents Upload -->
                <div class="widget-box" style="margin-top: 20px;">
                    <div class="widget-header widget-header-blue widget-header-flat">
                        <h4 class="widget-title lighter">Documents Upload</h4>
                    </div>
                    <div class="widget-body">
                        <div class="widget-main">
                            <div class="row">
                                <div class="col-sm-6">
                                    <label>Resume/CV</label>
                                    <input type="file" class="form-control" name="resume" accept=".pdf,.doc,.docx" />
                                    <small class="text-muted">Accepted formats: PDF, DOC, DOCX (Max 5MB)</small>
                                    <?php if (isset($applicant['documents'])): ?>
                                        <?php foreach ($applicant['documents'] as $doc): ?>
                                            <?php if ($doc['document_type'] == 'Resume'): ?>
                                                <div class="mt-2">
                                                    <a href="<?= $doc['file_path'] ?>" target="_blank" class="btn btn-xs btn-info">
                                                        <i class="ace-icon fa fa-download"></i> View Current Resume
                                                    </a>
                                                </div>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                                <div class="col-sm-6">
                                    <label>Certificates/Documents</label>
                                    <input type="file" class="form-control" name="certificates[]" multiple
                                        accept=".pdf,.jpg,.jpeg,.png" />
                                    <small class="text-muted">Accepted formats: PDF, JPG, PNG (Max 5MB each)</small>
                                    <?php if (isset($applicant['documents'])): ?>
                                        <div class="mt-2">
                                            <?php foreach ($applicant['documents'] as $doc): ?>
                                                <?php if ($doc['document_type'] == 'Certificate'): ?>
                                                    <a href="<?= $doc['file_path'] ?>" target="_blank" class="btn btn-xs btn-info"
                                                        style="margin: 2px;">
                                                        <i class="ace-icon fa fa-download"></i> <?= $doc['file_name'] ?>
                                                    </a>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Application Status -->
                <div class="widget-box" style="margin-top: 20px;">
                    <div class="widget-header widget-header-blue widget-header-flat">
                        <h4 class="widget-title lighter">Application Status</h4>
                    </div>
                    <div class="widget-body">
                        <div class="widget-main">
                            <div class="row">
                                <div class="col-sm-6">
                                    <label>Status</label>
                                    <select class="form-control" name="application_status">
                                        <option value="Pending"
                                            <?= isset($applicant['application_status']) && $applicant['application_status'] == 'Pending' ? 'selected' : '' ?>>
                                            Pending</option>
                                        <option value="Shortlisted"
                                            <?= isset($applicant['application_status']) && $applicant['application_status'] == 'Shortlisted' ? 'selected' : '' ?>>
                                            Shortlisted</option>
                                        <option value="Selected"
                                            <?= isset($applicant['application_status']) && $applicant['application_status'] == 'Selected' ? 'selected' : '' ?>>
                                            Selected</option>
                                        <option value="Rejected"
                                            <?= isset($applicant['application_status']) && $applicant['application_status'] == 'Rejected' ? 'selected' : '' ?>>
                                            Rejected</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="clearfix form-actions" style="margin-top: 20px;">
                    <div class="col-md-offset-3 col-md-9">
                        <button class="btn btn-info" type="submit">
                            <i class="ace-icon fa fa-check bigger-110"></i>
                            <?= isset($applicant['applicant_id']) ? 'Update' : 'Submit' ?>
                        </button>
                        &nbsp; &nbsp; &nbsp;
                        <a href="index.php?r=recruitment/applicants" class="btn btn-default">
                            <i class="ace-icon fa fa-times bigger-110"></i>
                            Cancel
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>