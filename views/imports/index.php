<?php

use yii\helpers\Html;
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    /* Action buttons spacing */
    .action-buttons a {
        margin: 0 5px;
        display: inline-block;
    }

    .action-buttons a:hover {
        text-decoration: none;
    }
</style>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li><i class="ace-icon fa fa-home home-icon"></i> <a href="index.php">Home</a></li>
                <li class="active">Data Imports</li>
            </ul>

            <div class="nav-search" id="nav-search">
                <span class="input-icon">
                    <a href="index.php?r=academic/dashboard" class="btn btn-info btn-sm" style="margin-right: 5px;">
                        <span class="ace-icon fa fa-dashboard icon-on-left"></span>
                        Academic Dashboard
                    </a>
                    <button type="button" class="btn btn-success btn-sm" onclick="downloadTemplate()">
                        <span class="ace-icon fa fa-download icon-on-left"></span>
                        Download Templates
                    </button>
                </span>
            </div>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-xs-12">
                    <!-- Import Quick Actions -->
                    <div class="widget-box" style="margin-bottom: 20px;">
                        <div class="widget-header widget-header-small widget-header widget-header-small-flat">
                            <h4 class="widget-title">
                                <i class="ace-icon fa fa-bolt orange"></i>
                                Import Quick Actions
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-8">
                                <div class="btn-group">
                                    <a href="index.php?r=imports/students" class="btn btn-sm btn-white btn-success">
                                        <i class="ace-icon fa fa-users"></i> Import Students
                                    </a>
                                    <a href="index.php?r=imports/staff" class="btn btn-sm btn-white btn-info">
                                        <i class="ace-icon fa fa-user-tie"></i> Import Staff
                                    </a>
                                    <a href="index.php?r=imports/classes" class="btn btn-sm btn-white btn-warning">
                                        <i class="ace-icon fa fa-building"></i> Import Classes
                                    </a>
                                    <a href="index.php?r=imports/sections" class="btn btn-sm btn-white btn-purple"
                                        style="color: #9B59B6;">
                                        <i class="ace-icon fa fa-th"></i> Import Sections
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Statistics Cards Row 1 -->
                    <div class="row">
                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header widget-header-small">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-upload blue"></i>
                                        Total Imports
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-blue">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-upload"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span class="infobox-data-number"><?= $stats['total_imports'] ?></span>
                                                <div class="infobox-content">All time imports</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header widget-header-small">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-check-circle green"></i>
                                        Successful
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-green">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-check-circle"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span
                                                    class="infobox-data-number"><?= $stats['successful_imports'] ?></span>
                                                <div class="infobox-content">Completed imports</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header widget-header-small">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-exclamation-triangle red"></i>
                                        Failed
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-red">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-exclamation-triangle"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span class="infobox-data-number"><?= $stats['failed_imports'] ?></span>
                                                <div class="infobox-content">Import errors</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header widget-header-small">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-users purple"></i>
                                        Students Imported
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-purple">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-users"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span
                                                    class="infobox-data-number"><?= $stats['students_imported'] ?></span>
                                                <div class="infobox-content">Total students</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Statistics Cards Row 2 -->
                    <div class="row">
                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header widget-header-small">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-user-tie orange"></i>
                                        Staff Imported
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-orange">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-user-tie"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span class="infobox-data-number"><?= $stats['staff_imported'] ?></span>
                                                <div class="infobox-content">Total staff</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header widget-header-small">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-clock-o blue"></i>
                                        Processing
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-blue">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-clock-o"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <span class="infobox-data-number">0</span>
                                                <div class="infobox-content">In progress</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header widget-header-small">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-building green"></i>
                                        Quick Import
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-green" style="cursor: pointer;"
                                            onclick="window.location.href='index.php?r=imports/students'">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-users"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <div class="infobox-content">
                                                    <a href="index.php?r=imports/students">Import Students</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header widget-header-small">
                                    <h4 class="widget-title lighter smaller">
                                        <i class="ace-icon fa fa-file-excel-o purple"></i>
                                        Templates
                                    </h4>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main">
                                        <div class="infobox infobox-purple" style="cursor: pointer;"
                                            onclick="downloadTemplate()">
                                            <div class="infobox-icon">
                                                <i class="ace-icon fa fa-download"></i>
                                            </div>
                                            <div class="infobox-data">
                                                <div class="infobox-content">
                                                    <a href="javascript:void(0)" onclick="downloadTemplate()">Download
                                                        Template</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="hr hr-18 dotted hr-double"></div>

                    <!-- Import History -->
                    <div class="row">
                        <div class="col-xs-12">
                            <div class="widget-box">
                                <div class="widget-header widget-header-small">
                                    <h4 class="widget-title">
                                        <i class="ace-icon fa fa-history"></i>
                                        Recent Import History
                                    </h4>
                                    <div class="widget-toolbar">
                                        <button class="btn btn-xs btn-default" onclick="refreshHistory()">
                                            <i class="fa fa-refresh"></i> Refresh
                                        </button>
                                    </div>
                                </div>

                                <div class="widget-body">
                                    <div class="widget-main padding-4">
                                        <div class="table-responsive">
                                            <div id="history_display">
                                                <?php if (empty($recentImports)): ?>
                                                    <div class="alert alert-info text-center">
                                                        <i class="fa fa-inbox fa-3x" style="color: #6FB3E0;"></i>
                                                        <h4 style="margin-top: 15px;">No Import History</h4>
                                                        <p>Start by importing data using the options above</p>
                                                    </div>
                                                <?php else: ?>
                                                    <?php echo $this->render('_history_table', ['imports' => $recentImports]); ?>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div><!-- /.page-content -->
        </div>
    </div>

    <script>
        console.log('📥 Imports Dashboard Initialized');

        function refreshHistory() {
            location.reload();
        }

        function downloadTemplate() {
            Swal.fire({
                title: '<i class="fa fa-download"></i> Download Import Template',
                html: `
            <div style="text-align: left;">
                <p style="margin-bottom: 15px;">Select a template to download:</p>
                <div class="list-group">
                    <a href="javascript:void(0)" onclick="downloadStudentTemplate()" class="list-group-item" style="cursor: pointer;">
                        <i class="fa fa-users green"></i> <strong>Student Import Template</strong>
                        <span class="pull-right"><i class="fa fa-download"></i></span>
                    </a>
                    <a href="javascript:void(0)" onclick="downloadStaffTemplate()" class="list-group-item" style="cursor: pointer;">
                        <i class="fa fa-user-tie blue"></i> <strong>Staff Import Template</strong>
                        <span class="pull-right"><i class="fa fa-download"></i></span>
                    </a>
                    <a href="javascript:void(0)" onclick="downloadClassTemplate()" class="list-group-item" style="cursor: pointer;">
                        <i class="fa fa-building orange"></i> <strong>Class Import Template</strong>
                        <span class="pull-right"><i class="fa fa-download"></i></span>
                    </a>
                    <a href="javascript:void(0)" onclick="downloadSectionTemplate()" class="list-group-item" style="cursor: pointer;">
                        <i class="fa fa-th purple"></i> <strong>Section Import Template</strong>
                        <span class="pull-right"><i class="fa fa-download"></i></span>
                    </a>
                </div>
            </div>
        `,
                width: '500px',
                showConfirmButton: false,
                showCancelButton: true,
                cancelButtonText: '<i class="fa fa-times"></i> Close'
            });
        }

        function downloadStudentTemplate() {
            // CSV Headers - matching new_admission.php form
            const headers = [
                'first_name', 'last_name', 'admission_no', 'roll_no', 'class_id', 'section_id',
                'gender', 'dob', 'religion', 'caste', 'blood_group_id', 'category_id',
                'mobile_number', 'email', 'admission_date',
                'height', 'weight', 'measurement_date', 'medical_history',
                'father_name', 'father_phone', 'father_occupation',
                'mother_name', 'mother_phone', 'mother_occupation',
                'guardian_name', 'guardian_phone', 'guardian_email', 'guardian_address',
                'guardian_occupation', 'guardian_is', 'guardian_relation',
                'previous_school', 'national_id_number',
                'bank_account_number', 'bank_name', 'ifsc_code', 'additional_note'
            ];

            const sample = [
                'John', 'Doe', '2024001', '101', '1', '1',
                'Male', '2010-01-15', 'Islam', 'General', '1', '1',
                '1234567890', 'john.doe@example.com', '2024-01-15',
                '145', '40', '2024-01-15', 'No known allergies',
                'John Doe Sr', '9876543210', 'Engineer',
                'Jane Doe', '9876543211', 'Doctor',
                'John Doe Sr', '9876543210', 'parent@example.com', '123 Main Street',
                'Engineer', 'Father', 'Father',
                'ABC School', 'ID123456789',
                '1234567890', 'State Bank', 'SBIN0001234', 'Transferred from ABC School'
            ];

            const csv = headers.join(',') + '\n' + sample.join(',') + '\n';
            downloadCSV('student_import_template.csv', csv);
            Swal.close();
        }

        function downloadStaffTemplate() {
            const csv = 'first_name,last_name,email,phone,employee_id,designation,department,date_of_joining\n';
            const sample = 'John,Smith,john.smith@school.com,9876543210,EMP001,Senior Teacher,Science,2020-01-15\n';
            downloadCSV('staff_import_template.csv', csv + sample);
            Swal.close();
        }

        function downloadClassTemplate() {
            const csv = 'class_name,class_code,total_seats,description\n';
            const sample = 'Class 5,C5,40,Fifth grade students\n';
            downloadCSV('class_import_template.csv', csv + sample);
            Swal.close();
        }

        function downloadSectionTemplate() {
            const csv = 'section_name,class_name,description\n';
            const sample = 'Section A,Class 5,Primary section for Class 5\n';
            downloadCSV('section_import_template.csv', csv + sample);
            Swal.close();
        }

        function downloadCSV(filename, content) {
            const blob = new Blob([content], {
                type: 'text/csv'
            });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = filename;
            a.click();
            window.URL.revokeObjectURL(url);
        }
    </script>