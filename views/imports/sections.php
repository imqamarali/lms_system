<?php

use yii\helpers\Html;
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
.upload-zone {
    border: 3px dashed #9B59B6;
    border-radius: 8px;
    padding: 40px;
    text-align: center;
    background: #F4ECF7;
    cursor: pointer;
    transition: all 0.3s;
}

.upload-zone:hover {
    border-color: #8E44AD;
    background: #EBD5F5;
}

.upload-zone.dragging {
    border-color: #7D3C98;
    background: #E8DAEF;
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
    background: #9B59B6;
    color: #fff;
}

.step.completed .step-circle {
    background: #27AE60;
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
    background: #F4ECF7;
    color: #8E44AD;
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
                <li class="active">Import Sections</li>
            </ul>

            <div class="nav-search" id="nav-search">
                <span class="input-icon">
                    <a href="index.php?r=imports/index" class="btn btn-info btn-sm" style="margin-right: 5px;">
                        <span class="ace-icon fa fa-arrow-left icon-on-left"></span>
                        Back to Imports
                    </a>
                    <button type="button" class="btn btn-sm" style="background: #9B59B6; color: white;"
                        onclick="downloadSectionTemplate()">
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
                                Step 1: Upload Sections Data File
                            </h4>
                        </div>

                        <div class="widget-body">
                            <div class="widget-main padding-12">
                                <div
                                    style="background: #F4ECF7; padding: 15px; border-radius: 4px; margin-bottom: 15px; border-left: 4px solid #9B59B6;">
                                    <h5 style="margin: 0 0 10px 0; color: #7D3C98; font-size: 14px;">
                                        <i class="fa fa-th"></i> Sections Import Overview
                                    </h5>
                                    <p style="margin: 0; font-size: 12px; color: #555;">
                                        This import wizard will help you bulk upload section records. Sections are used
                                        to divide classes into groups (A, B, C, etc.). The system will insert data into
                                        the <strong>sections</strong> table.
                                    </p>
                                </div>

                                <div class="upload-zone" id="upload_zone">
                                    <i class="fa fa-cloud-upload"
                                        style="font-size: 64px; color: #9B59B6; margin-bottom: 15px;"></i>
                                    <h4>Drop file here or click to browse</h4>
                                    <p style="color: #999; font-size: 13px;">Supported: CSV, Excel (.xlsx, .xls)</p>
                                    <p style="color: #999; font-size: 11px;">Maximum file size: 10MB</p>
                                    <input type="file" id="file_input" accept=".csv,.xlsx,.xls" style="display: none;">
                                </div>

                                <div class="alert alert-info" style="margin-top: 20px; font-size: 12px;">
                                    <i class="fa fa-info-circle"></i> <strong>Important Information:</strong>
                                    <ul style="margin: 10px 0 0 20px; padding: 0;">
                                        <li><strong>Required Field:</strong> section_name (max 10 characters)</li>
                                        <li><strong>First row</strong> must contain column headers</li>
                                        <li><strong>Common names:</strong> A, B, C, Morning, Afternoon, Gold, Silver
                                        </li>
                                        <li><strong>Section name must be unique</strong> per school</li>
                                        <li><strong>Download template</strong> for correct format and sample data</li>
                                    </ul>
                                </div>

                                <div class="alert alert-warning" style="margin-top: 15px; font-size: 11px;">
                                    <i class="fa fa-exclamation-triangle"></i> <strong>Note:</strong>
                                    This import creates section records for your school. Duplicate section names will be
                                    rejected. All data will be validated before import.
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
                                    <button class="btn" style="background: #9B59B6; color: white;"
                                        onclick="proceedToReview()">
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
                                    <button class="btn btn-lg" style="background: #9B59B6; color: white;"
                                        onclick="startImport()">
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

console.log('📥 Sections Import Initialized');

// Setup upload zone
$(document).ready(function() {
    const uploadZone = $('#upload_zone');
    const fileInput = $('#file_input');

    uploadZone.on('click', function() {
        fileInput.click();
    });

    fileInput.on('change', function() {
        const file = this.files[0];
        if (file) {
            handleFileUpload(file);
        }
    });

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

function handleFileUpload(file) {
    if (file.size > 10 * 1024 * 1024) {
        Swal.fire('Error', 'File size exceeds 10MB limit', 'error');
        return;
    }

    const extension = file.name.split('.').pop().toLowerCase();

    if (!['csv', 'xls', 'xlsx'].includes(extension)) {
        Swal.fire('Error', 'Invalid file type. Please upload CSV or Excel file.', 'error');
        return;
    }

    Swal.fire({
        title: 'Uploading...',
        html: 'Please wait while we process your file',
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    const formData = new FormData();
    formData.append('import_file', file);

    $.ajax({
        url: 'index.php?r=imports/upload-sections',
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
                    html: `Found <strong>${response.data.total_records}</strong> sections`,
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

function showMappingStep() {
    $('#step_1').addClass('completed');
    $('#step_2').addClass('active');
    $('#panel_upload').hide();
    $('#panel_mapping').show();

    const columns = uploadedData.columns;
    const dbFields = {
        'section_name': '📚 Section Name (Required)',
        'description': '📝 Description'
    };

    let html = '<div class="alert alert-info" style="font-size: 12px; margin-bottom: 20px;">';
    html += '<i class="fa fa-info-circle"></i> <strong>Map columns from your file to database fields.</strong> ';
    html += 'Field marked with <span style="color: red;">*</span> is required.';
    html += '</div>';

    html += '<div style="background: #FAFAFA; padding: 15px; border-radius: 4px;">';

    Object.keys(dbFields).forEach(dbField => {
        const isRequired = dbFields[dbField].includes('Required');
        const label = dbFields[dbField];

        html += '<div class="mapping-row">';
        html += `<div style="flex: 1; font-weight: 500; color: #333; font-size: 13px;">`;
        html += `${label} ${isRequired ? '<span style="color: red;">*</span>' : ''}`;
        html += '</div>';
        html +=
            '<div style="flex: 0 0 30px; text-align: center;"><i class="fa fa-arrow-right" style="color: #999;"></i></div>';
        html += `<div style="flex: 1;">`;
        html += `<select class="form-control input-sm mapping-select" data-db-field="${dbField}">`;
        html += '<option value="">-- Skip this field --</option>';

        columns.forEach(col => {
            const colLower = col.toLowerCase().replace(/[^a-z]/g, '');
            const fieldLower = dbField.toLowerCase().replace(/[^a-z]/g, '');
            const selected = colLower.includes(fieldLower) || fieldLower.includes(colLower) ?
                'selected' : '';

            html += `<option value="${col}" ${selected}>${col}</option>`;
        });

        html += '</select>';
        html += '</div>';
        html += '</div>';
    });

    html += '</div>';

    $('#mapping_display').html(html);
}

function proceedToReview() {
    columnMappings = {};

    $('.mapping-select').each(function() {
        const dbField = $(this).data('db-field');
        const fileColumn = $(this).val();

        if (fileColumn) {
            columnMappings[dbField] = fileColumn;
        }
    });

    if (!columnMappings['section_name']) {
        Swal.fire('Error', 'Please map the "Section Name" field (required)', 'warning');
        return;
    }

    $('#step_2').addClass('completed');
    $('#step_3').addClass('active');
    $('#panel_mapping').hide();
    $('#panel_review').show();

    showReviewStep();
}

function showReviewStep() {
    const preview = uploadedData.preview;

    let html = '<div class="alert alert-success" style="font-size: 12px; margin-bottom: 20px;">';
    html += '<i class="fa fa-check-circle"></i> Ready to import <strong>' + uploadedData.total_records +
        '</strong> sections';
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
        ' new section records to the database.';
    html += '</div>';

    $('#review_display').html(html);
}

function startImport() {
    Swal.fire({
        title: 'Start Import?',
        html: `Import <strong>${uploadedData.total_records}</strong> sections into the system?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: '<i class="fa fa-check"></i> Yes, Import',
        cancelButtonText: '<i class="fa fa-times"></i> Cancel',
        confirmButtonColor: '#9B59B6'
    }).then((result) => {
        if (result.isConfirmed) {
            performImport();
        }
    });
}

function performImport() {
    Swal.fire({
        title: 'Importing...',
        html: 'Processing section records...<br><div id="import_progress"></div>',
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    $.ajax({
        url: 'index.php?r=imports/process-sections',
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
                            <p><i class="fa fa-check-circle green"></i> <strong>${result.imported}</strong> sections imported successfully</p>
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
        confirmButtonColor: '#9B59B6'
    }).then(() => {
        window.location.href = 'index.php?r=imports/index';
    });
}

function backToUpload() {
    $('#step_2').removeClass('active completed');
    $('#step_1').removeClass('completed').addClass('active');
    $('#panel_mapping').hide();
    $('#panel_upload').show();
}

function backToMapping() {
    $('#step_3').removeClass('active');
    $('#step_2').addClass('active').removeClass('completed');
    $('#panel_review').hide();
    $('#panel_mapping').show();
}

function downloadSectionTemplate() {
    const headers = ['section_name', 'description'];

    const samples = [
        ['A', 'Section A - Primary group'],
        ['B', 'Section B - Secondary group'],
        ['C', 'Section C - Advanced group'],
        ['D', 'Section D - Regular group'],
        ['E', 'Section E - Special group'],
        ['Morning', 'Morning shift - 8:00 AM to 1:00 PM'],
        ['Afternoon', 'Afternoon shift - 1:00 PM to 6:00 PM'],
        ['Gold', 'Gold section - High achievers'],
        ['Silver', 'Silver section - Regular academic'],
        ['Star', 'Star section - Talent development']
    ];

    let csvContent = headers.join(',') + '\n';
    samples.forEach(sample => {
        csvContent += sample.map(field => `"${field}"`).join(',') + '\n';
    });

    const blob = new Blob([csvContent], {
        type: 'text/csv'
    });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'sections_import_template.csv';
    a.click();
    window.URL.revokeObjectURL(url);

    Swal.fire({
        icon: 'success',
        title: 'Downloaded!',
        html: `
            <div style="text-align: left; font-size: 12px;">
                <p>Template downloaded with 10 sample sections!</p>
                <div class="alert alert-info" style="margin-top: 10px;">
                    <strong>Required Field:</strong>
                    <ul style="margin: 5px 0 0 20px;">
                        <li>section_name (max 10 characters, must be unique)</li>
                    </ul>
                    <strong style="margin-top: 10px; display: block;">Optional Field:</strong>
                    <ul style="margin: 5px 0 0 20px;">
                        <li>description (text)</li>
                    </ul>
                </div>
            </div>
        `,
        confirmButtonText: 'OK',
        confirmButtonColor: '#9B59B6'
    });
}

console.log('✅ Sections Import Ready');
</script>