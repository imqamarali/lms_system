<?php

use yii\helpers\Html;
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    .upload-zone {
        border: 3px dashed #87B87F;
        border-radius: 8px;
        padding: 40px;
        text-align: center;
        background: #F9FBF9;
        cursor: pointer;
        transition: all 0.3s;
    }

    .upload-zone:hover {
        border-color: #5FA35F;
        background: #F0F8F0;
    }

    .upload-zone.dragging {
        border-color: #4CAF50;
        background: #E8F5E9;
    }

    .step-indicator {
        display: flex;
        justify-content: space-between;
        margin-bottom: 30px;
        padding: 0 20px;
    }

    .step {
        flex: 1;
        text-align: center;
        position: relative;
    }

    .step::after {
        content: '';
        position: absolute;
        top: 20px;
        left: 50%;
        width: 100%;
        height: 2px;
        background: #E3E3E3;
        z-index: -1;
    }

    .step:last-child::after {
        display: none;
    }

    .step-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #E3E3E3;
        color: #999;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        margin-bottom: 8px;
    }

    .step.active .step-circle {
        background: #87B87F;
        color: #fff;
    }

    .step.completed .step-circle {
        background: #4CAF50;
        color: #fff;
    }

    .step-label {
        font-size: 12px;
        color: #666;
    }

    .mapping-row {
        display: flex;
        align-items: center;
        padding: 10px;
        margin-bottom: 8px;
        background: #F9F9F9;
        border-radius: 4px;
    }

    .preview-table {
        font-size: 11px;
    }

    .preview-table th {
        background: #EFF3F8;
        color: #478FCA;
        padding: 8px;
        font-weight: bold;
    }

    .preview-table td {
        padding: 6px;
        border: 1px solid #E3E3E3;
    }
</style>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li><i class="ace-icon fa fa-home home-icon"></i> <a href="index.php">Home</a></li>
                <li><a href="index.php?r=imports/index">Imports</a></li>
                <li class="active">Import Students</li>
            </ul>

            <div class="nav-search" id="nav-search">
                <span class="input-icon">
                    <a href="index.php?r=imports/index" class="btn btn-info btn-sm" style="margin-right: 5px;">
                        <span class="ace-icon fa fa-arrow-left icon-on-left"></span>
                        Back to Imports
                    </a>
                    <button type="button" class="btn btn-success btn-sm" onclick="downloadStudentTemplate()">
                        <span class="ace-icon fa fa-download icon-on-left"></span>
                        Download Template
                    </button>
                </span>
            </div>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-xs-12">
                    <!-- Step Indicator -->
                    <div class="step-indicator">
                        <div class="step active" id="step_1">
                            <div class="step-circle">1</div>
                            <div class="step-label">Upload File</div>
                        </div>
                        <div class="step" id="step_2">
                            <div class="step-circle">2</div>
                            <div class="step-label">Map Columns</div>
                        </div>
                        <div class="step" id="step_3">
                            <div class="step-circle">3</div>
                            <div class="step-label">Review</div>
                        </div>
                        <div class="step" id="step_4">
                            <div class="step-circle">4</div>
                            <div class="step-label">Import</div>
                        </div>
                    </div>

                    <!-- Step 1: Upload -->
                    <div id="panel_upload" class="widget-box">
                        <div class="widget-header widget-header-flat">
                            <h4 class="widget-title">
                                <i class="ace-icon fa fa-upload"></i>
                                Step 1: Upload Student Data File
                            </h4>
                        </div>

                        <div class="widget-body">
                            <div class="widget-main padding-12">
                                <div
                                    style="background: #E8F5E9; padding: 15px; border-radius: 4px; margin-bottom: 15px; border-left: 4px solid #87B87F;">
                                    <h5 style="margin: 0 0 10px 0; color: #2E7D32; font-size: 14px;">
                                        <i class="fa fa-graduation-cap"></i> Student Import Overview
                                    </h5>
                                    <p style="margin: 0; font-size: 12px; color: #555;">
                                        This import wizard will help you bulk upload student records including personal
                                        details, parent/guardian information, and additional data.
                                        The system will insert data into <strong>students</strong>,
                                        <strong>parents</strong>, <strong>guardians</strong>, and
                                        <strong>miscellaneous</strong> tables.
                                    </p>
                                </div>

                                <div class="upload-zone" id="upload_zone">
                                    <i class="fa fa-cloud-upload"
                                        style="font-size: 64px; color: #87B87F; margin-bottom: 15px;"></i>
                                    <h4>Drop file here or click to browse</h4>
                                    <p style="color: #999; font-size: 13px;">Supported: CSV, Excel (.xlsx, .xls)</p>
                                    <p style="color: #999; font-size: 11px;">Maximum file size: 10MB</p>
                                    <input type="file" id="file_input" accept=".csv,.xlsx,.xls" style="display: none;">
                                </div>

                                <div class="alert alert-info" style="margin-top: 20px; font-size: 12px;">
                                    <i class="fa fa-info-circle"></i> <strong>Important Information:</strong>
                                    <ul style="margin: 10px 0 0 20px; padding: 0;">
                                        <li><strong>Required Fields:</strong> first_name, father_name, father_phone</li>
                                        <li><strong>First row</strong> must contain column headers</li>
                                        <li><strong>class_id &amp; section_id:</strong> Use numeric IDs from your system
                                            (see Classes page)</li>
                                        <li><strong>Date format:</strong> YYYY-MM-DD (e.g., 2010-01-15)</li>
                                        <li><strong>Gender:</strong> Male or Female</li>
                                        <li><strong>Download template</strong> for correct format and sample data</li>
                                    </ul>
                                </div>

                                <div class="alert alert-warning" style="margin-top: 15px; font-size: 11px;">
                                    <i class="fa fa-exclamation-triangle"></i> <strong>Note:</strong>
                                    This import creates complete student records including parent, guardian, and
                                    miscellaneous information.
                                    All data will be validated before import.
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Step 2: Map Columns (Hidden initially) -->
                    <div id="panel_mapping" class="widget-box" style="display: none;">
                        <div class="widget-header widget-header-flat">
                            <h4 class="widget-title">
                                <i class="ace-icon fa fa-random"></i>
                                Step 2: Map Columns
                            </h4>
                        </div>

                        <div class="widget-body">
                            <div class="widget-main padding-12">
                                <div id="mapping_display"></div>

                                <div style="margin-top: 20px; text-align: right;">
                                    <button class="btn btn-default" onclick="backToUpload()">
                                        <i class="fa fa-arrow-left"></i> Back
                                    </button>
                                    <button class="btn btn-success" onclick="proceedToReview()">
                                        Next <i class="fa fa-arrow-right"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Step 3: Review (Hidden initially) -->
                    <div id="panel_review" class="widget-box" style="display: none;">
                        <div class="widget-header widget-header-flat">
                            <h4 class="widget-title">
                                <i class="ace-icon fa fa-eye"></i>
                                Step 3: Review & Import
                            </h4>
                        </div>

                        <div class="widget-body">
                            <div class="widget-main padding-12">
                                <div id="review_display"></div>

                                <div style="margin-top: 20px; text-align: right;">
                                    <button class="btn btn-default" onclick="backToMapping()">
                                        <i class="fa fa-arrow-left"></i> Back
                                    </button>
                                    <button class="btn btn-success btn-lg" onclick="startImport()">
                                        <i class="fa fa-check"></i> Start Import
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const SCHOOL_ID = <?= $schoolId ?>;
    const SESSION_ID = <?= $sessionId ?>;

    let uploadedData = null;
    let importId = null;
    let columnMappings = {};

    console.log('📥 Student Import Initialized');

    // Setup upload zone
    $(document).ready(function() {
        const uploadZone = $('#upload_zone');
        const fileInput = $('#file_input');

        // Click to browse
        uploadZone.on('click', function() {
            fileInput.click();
        });

        // File selected
        fileInput.on('change', function() {
            const file = this.files[0];
            if (file) {
                handleFileUpload(file);
            }
        });

        // Drag and drop
        uploadZone.on('dragover', function(e) {
            e.preventDefault();
            $(this).addClass('dragging');
        });

        uploadZone.on('dragleave', function() {
            $(this).removeClass('dragging');
        });

        uploadZone.on('drop', function(e) {
            e.preventDefault();
            $(this).removeClass('dragging');

            const file = e.originalEvent.dataTransfer.files[0];
            if (file) {
                handleFileUpload(file);
            }
        });
    });

    /**
     * Handle file upload
     */
    function handleFileUpload(file) {
        // Validate file size (10MB)
        if (file.size > 10 * 1024 * 1024) {
            Swal.fire('Error', 'File size exceeds 10MB limit', 'error');
            return;
        }

        // Validate file type
        const allowedTypes = ['text/csv', 'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
        ];
        const extension = file.name.split('.').pop().toLowerCase();

        if (!['csv', 'xls', 'xlsx'].includes(extension)) {
            Swal.fire('Error', 'Invalid file type. Please upload CSV or Excel file.', 'error');
            return;
        }

        // Show loading
        Swal.fire({
            title: 'Uploading...',
            html: 'Please wait while we process your file',
            allowOutsideClick: false,
            showConfirmButton: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        // Upload file
        const formData = new FormData();
        formData.append('import_file', file);

        $.ajax({
            url: 'index.php?r=imports/upload-students',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                Swal.close();

                if (response.success) {
                    uploadedData = response.data;
                    importId = response.data.import_id;

                    Swal.fire({
                        icon: 'success',
                        title: 'File Uploaded!',
                        html: `Found <strong>${response.data.total_records}</strong> records`,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        showMappingStep();
                    });
                } else {
                    Swal.fire('Error', response.message, 'error');
                }
            },
            error: function() {
                Swal.close();
                Swal.fire('Error', 'Failed to upload file. Please try again.', 'error');
            }
        });
    }

    /**
     * Show mapping step
     */
    function showMappingStep() {
        // Update steps
        $('#step_1').addClass('completed');
        $('#step_2').addClass('active');

        // Hide upload, show mapping
        $('#panel_upload').hide();
        $('#panel_mapping').show();

        // Build mapping interface
        const columns = uploadedData.columns;
        const dbFields = {
            // Student Basic Info
            'first_name': '👤 First Name (Required)',
            'last_name': '👤 Last Name',
            'admission_no': '🎫 Admission Number',
            'roll_no': '📝 Roll Number',
            'class_id': '🏫 Class ID',
            'section_id': '📚 Section ID',

            // Personal Details
            'gender': '⚥ Gender (Male/Female)',
            'dob': '📅 Date of Birth (YYYY-MM-DD)',
            'religion': '🕌 Religion',
            'caste': '📋 Caste',
            'blood_group_id': '🩸 Blood Group ID',
            'category_id': '📑 Category ID',

            // Contact
            'mobile_number': '📱 Mobile Number',
            'email': '📧 Email',
            'admission_date': '📆 Admission Date (YYYY-MM-DD)',

            // Physical
            'height': '📏 Height (cm)',
            'weight': '⚖️ Weight (kg)',
            'measurement_date': '📆 Measurement Date (YYYY-MM-DD)',
            'medical_history': '🏥 Medical History',

            // Parent Details (Required)
            'father_name': '👨 Father Name (Required)',
            'father_phone': '📞 Father Phone (Required)',
            'father_occupation': '💼 Father Occupation',
            'mother_name': '👩 Mother Name',
            'mother_phone': '📞 Mother Phone',
            'mother_occupation': '💼 Mother Occupation',

            // Guardian Details
            'guardian_name': '👤 Guardian Name',
            'guardian_phone': '📞 Guardian Phone',
            'guardian_email': '📧 Guardian Email',
            'guardian_address': '🏠 Guardian Address',
            'guardian_occupation': '💼 Guardian Occupation',
            'guardian_is': '👥 Guardian Is (Father/Mother/Other)',
            'guardian_relation': '👥 Guardian Relation',

            // Miscellaneous
            'previous_school': '🏫 Previous School',
            'national_id_number': '🆔 National ID Number',
            'bank_account_number': '🏦 Bank Account Number',
            'bank_name': '🏦 Bank Name',
            'ifsc_code': '🏦 IFSC Code',
            'additional_note': '📝 Additional Notes'
        };

        let html = '<div class="alert alert-info" style="font-size: 12px; margin-bottom: 20px;">';
        html += '<i class="fa fa-info-circle"></i> <strong>Map columns from your file to database fields.</strong> ';
        html += 'Fields marked with <span style="color: red;">*</span> are required.';
        html += '</div>';

        html += '<div style="max-height: 500px; overflow-y: auto; padding-right: 10px;">';

        // Group fields by category
        const fieldGroups = {
            'Student Basic Info': ['first_name', 'last_name', 'admission_no', 'roll_no', 'class_id', 'section_id'],
            'Personal Details': ['gender', 'dob', 'religion', 'caste', 'blood_group_id', 'category_id'],
            'Contact Details': ['mobile_number', 'email', 'admission_date'],
            'Physical Details': ['height', 'weight', 'measurement_date', 'medical_history'],
            'Parent Information (Required)': ['father_name', 'father_phone', 'father_occupation', 'mother_name',
                'mother_phone', 'mother_occupation'
            ],
            'Guardian Information': ['guardian_name', 'guardian_phone', 'guardian_email', 'guardian_address',
                'guardian_occupation', 'guardian_is', 'guardian_relation'
            ],
            'Additional Information': ['previous_school', 'national_id_number', 'bank_account_number', 'bank_name',
                'ifsc_code', 'additional_note'
            ]
        };

        Object.keys(fieldGroups).forEach(groupName => {
            html += `<div style="margin-bottom: 20px;">`;
            html +=
                `<h5 style="color: #478FCA; font-size: 13px; border-bottom: 2px solid #E3E3E3; padding-bottom: 5px; margin-bottom: 10px;">`;
            html += `<i class="fa fa-folder-open"></i> ${groupName}</h5>`;
            html += `<div style="background: #FAFAFA; padding: 12px; border-radius: 4px;">`;

            fieldGroups[groupName].forEach(dbField => {
                const isRequired = dbFields[dbField].includes('Required');
                const label = dbFields[dbField];

                html += '<div class="mapping-row">';
                html += `<div style="flex: 1; font-weight: 500; color: #333; font-size: 12px;">`;
                html += `${label} ${isRequired ? '<span style="color: red;">*</span>' : ''}`;
                html += '</div>';
                html +=
                    '<div style="flex: 0 0 30px; text-align: center;"><i class="fa fa-arrow-right" style="color: #999;"></i></div>';
                html += `<div style="flex: 1;">`;
                html += `<select class="form-control input-sm mapping-select" data-db-field="${dbField}">`;
                html += '<option value="">-- Skip this field --</option>';

                columns.forEach(col => {
                    // Auto-match similar names
                    const colLower = col.toLowerCase().replace(/[^a-z]/g, '');
                    const fieldLower = dbField.toLowerCase().replace(/[^a-z]/g, '');
                    const selected = colLower.includes(fieldLower) || fieldLower.includes(
                        colLower) ? 'selected' : '';

                    html += `<option value="${col}" ${selected}>${col}</option>`;
                });

                html += '</select>';
                html += '</div>';
                html += '</div>';
            });

            html += '</div></div>';
        });

        html += '</div>';

        $('#mapping_display').html(html);
    }

    /**
     * Proceed to review
     */
    function proceedToReview() {
        // Collect mappings
        columnMappings = {};
        let hasRequired = true;

        $('.mapping-select').each(function() {
            const dbField = $(this).data('db-field');
            const fileColumn = $(this).val();

            if (fileColumn) {
                columnMappings[dbField] = fileColumn;
            }
        });

        // Validate required fields
        if (!columnMappings['first_name']) {
            Swal.fire('Error', 'Please map the "First Name" field (required)', 'warning');
            return;
        }
        if (!columnMappings['father_name']) {
            Swal.fire('Error', 'Please map the "Father Name" field (required)', 'warning');
            return;
        }
        if (!columnMappings['father_phone']) {
            Swal.fire('Error', 'Please map the "Father Phone" field (required)', 'warning');
            return;
        }

        // Update steps
        $('#step_2').addClass('completed');
        $('#step_3').addClass('active');

        // Hide mapping, show review
        $('#panel_mapping').hide();
        $('#panel_review').show();

        showReviewStep();
    }

    /**
     * Show review step
     */
    function showReviewStep() {
        const preview = uploadedData.preview;

        let html = '<div class="alert alert-success" style="font-size: 12px; margin-bottom: 20px;">';
        html += '<i class="fa fa-check-circle"></i> Ready to import <strong>' + uploadedData.total_records +
            '</strong> students';
        html += '</div>';

        html += '<h5 style="margin-bottom: 15px;">Preview (First 5 records):</h5>';
        html += '<div style="overflow-x: auto;">';
        html += '<table class="preview-table table table-bordered">';
        html += '<thead><tr>';

        Object.keys(columnMappings).forEach(field => {
            html += `<th>${field.replace(/_/g, ' ').toUpperCase()}</th>`;
        });

        html += '</tr></thead><tbody>';

        preview.forEach(row => {
            html += '<tr>';
            Object.keys(columnMappings).forEach(dbField => {
                const fileColumn = columnMappings[dbField];
                html += `<td>${row[fileColumn] || '-'}</td>`;
            });
            html += '</tr>';
        });

        html += '</tbody></table></div>';

        html += '<div class="alert alert-warning" style="font-size: 11px; margin-top: 20px;">';
        html += '<i class="fa fa-exclamation-triangle"></i> This action will add ' + uploadedData.total_records +
            ' new student records to the database.';
        html += '</div>';

        $('#review_display').html(html);
    }

    /**
     * Start import
     */
    function startImport() {
        Swal.fire({
            title: 'Start Import?',
            html: `Import <strong>${uploadedData.total_records}</strong> students into the system?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: '<i class="fa fa-check"></i> Yes, Import',
            cancelButtonText: '<i class="fa fa-times"></i> Cancel',
            confirmButtonColor: '#87B87F'
        }).then((result) => {
            if (result.isConfirmed) {
                performImport();
            }
        });
    }

    /**
     * Perform import
     */
    function performImport() {
        Swal.fire({
            title: 'Importing...',
            html: 'Processing student records...<br><div id="import_progress"></div>',
            allowOutsideClick: false,
            showConfirmButton: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        $.ajax({
            url: 'index.php?r=imports/process-students',
            type: 'POST',
            data: {
                import_id: importId,
                mappings: columnMappings
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    const result = response.data;

                    Swal.fire({
                        icon: 'success',
                        title: 'Import Completed!',
                        html: `
                        <div style="text-align: left;">
                            <p><i class="fa fa-check-circle green"></i> <strong>${result.imported}</strong> students imported successfully</p>
                            ${result.failed > 0 ? `<p><i class="fa fa-times-circle red"></i> <strong>${result.failed}</strong> records failed</p>` : ''}
                        </div>
                    `,
                        confirmButtonText: 'View Results'
                    }).then(() => {
                        if (result.errors && result.errors.length > 0) {
                            showImportErrors(result.errors);
                        } else {
                            window.location.href = 'index.php?r=imports/index';
                        }
                    });
                } else {
                    Swal.fire('Error', response.message, 'error');
                }
            },
            error: function() {
                Swal.fire('Error', 'Import failed. Please try again.', 'error');
            }
        });
    }

    /**
     * Show import errors
     */
    function showImportErrors(errors) {
        let html = '<div style="text-align: left; max-height: 400px; overflow-y: auto;">';
        html += '<ul style="margin: 0; padding-left: 20px; font-size: 12px;">';

        errors.forEach(error => {
            html += `<li style="margin-bottom: 5px;">${error}</li>`;
        });

        html += '</ul></div>';

        Swal.fire({
            title: '<i class="fa fa-exclamation-triangle"></i> Import Errors',
            html: html,
            width: '600px',
            confirmButtonText: '<i class="fa fa-check"></i> Go to Dashboard',
            confirmButtonColor: '#478FCA'
        }).then(() => {
            window.location.href = 'index.php?r=imports/index';
        });
    }

    /**
     * Back to upload
     */
    function backToUpload() {
        $('#step_2').removeClass('active completed');
        $('#step_1').removeClass('completed').addClass('active');
        $('#panel_mapping').hide();
        $('#panel_upload').show();
    }

    /**
     * Back to mapping
     */
    function backToMapping() {
        $('#step_3').removeClass('active');
        $('#step_2').addClass('active').removeClass('completed');
        $('#panel_review').hide();
        $('#panel_mapping').show();
    }

    /**
     * Download CSV template - Full student admission form fields
     */
    function downloadStudentTemplate() {
        // CSV Headers - matching new_admission.php form
        const headers = [
            // Basic Info (Required fields first)
            'first_name', 'last_name', 'admission_no', 'roll_no', 'class_id', 'section_id',
            // Personal Details
            'gender', 'dob', 'religion', 'caste', 'blood_group_id', 'category_id',
            // Contact
            'mobile_number', 'email', 'admission_date',
            // Physical
            'height', 'weight', 'measurement_date', 'medical_history',
            // Parent Details (Required)
            'father_name', 'father_phone', 'father_occupation',
            'mother_name', 'mother_phone', 'mother_occupation',
            // Guardian Details
            'guardian_name', 'guardian_phone', 'guardian_email', 'guardian_address',
            'guardian_occupation', 'guardian_is', 'guardian_relation',
            // Miscellaneous
            'previous_school', 'national_id_number',
            'bank_account_number', 'bank_name', 'ifsc_code', 'additional_note'
        ];

        // Sample data row
        const sample = [
            // Basic Info
            'John', 'Doe', '2024001', '101', '1', '1',
            // Personal Details
            'Male', '2010-01-15', 'Islam', 'General', '1', '1',
            // Contact
            '1234567890', 'john.doe@example.com', '2024-01-15',
            // Physical
            '145', '40', '2024-01-15', 'No known allergies',
            // Parent Details
            'John Doe Sr', '9876543210', 'Engineer',
            'Jane Doe', '9876543211', 'Doctor',
            // Guardian Details
            'John Doe Sr', '9876543210', 'parent@example.com', '123 Main Street, City',
            'Engineer', 'Father', 'Father',
            // Miscellaneous
            'ABC School', 'ID123456789',
            '1234567890', 'State Bank', 'SBIN0001234', 'Transferred from ABC School'
        ];

        const csv = headers.join(',') + '\n' + sample.join(',') + '\n';

        const blob = new Blob([csv], {
            type: 'text/csv'
        });
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'student_import_template.csv';
        a.click();
        window.URL.revokeObjectURL(url);

        Swal.fire({
            icon: 'success',
            title: 'Downloaded!',
            html: `
            <div style="text-align: left; font-size: 12px;">
                <p>Template downloaded successfully!</p>
                <div class="alert alert-info" style="margin-top: 10px;">
                    <strong>Required Fields:</strong>
                    <ul style="margin: 5px 0 0 20px;">
                        <li>first_name</li>
                        <li>father_name</li>
                        <li>father_phone</li>
                    </ul>
                </div>
            </div>
        `,
            confirmButtonText: 'OK'
        });
    }

    console.log('✅ Student Import Ready');
</script>