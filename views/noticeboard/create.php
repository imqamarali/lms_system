<?php

use yii\helpers\Html;
use yii\helpers\Url;
?>


<style>
    /* Simple Clean Form Design */
    .form-container {
        background: white;
        padding: 25px;
        /* border-radius: 4px; */
        /* box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05); */
        /* border: 1px solid #e5e5e5; */
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group label {
        font-weight: 600;
        font-size: 13px;
        color: #555;
        margin-bottom: 6px;
        display: block;
    }

    .form-control {
        height: 38px;
        font-size: 13px;
        border-radius: 3px;
        border: 1px solid #d5d5d5;
    }

    .form-control:focus {
        border-color: #4dabf7;
        box-shadow: 0 0 0 0.2rem rgba(77, 171, 247, 0.15);
    }

    textarea.form-control {
        height: auto;
        resize: vertical;
    }

    .required-field::after {
        content: " *";
        color: #f56954;
        font-weight: bold;
    }

    .help-block {
        font-size: 11px;
        color: #999;
        margin-top: 4px;
        margin-bottom: 0;
    }

    /* Section Headers */
    .section-header {
        font-size: 15px;
        font-weight: 600;
        color: #2c3e50;
        margin: 25px 0 15px 0;
        padding-bottom: 8px;
        border-bottom: 2px solid #e8e8e8;
        position: relative;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .section-header:first-child {
        margin-top: 0;
    }

    .section-header i {
        color: #4dabf7;
        margin-right: 8px;
    }

    .section-header-title {
        flex: 1;
    }

    /* Widget Toolbar in Header */
    .widget-toolbar-inline {
        display: flex;
        gap: 15px;
        align-items: center;
        flex-shrink: 0;
    }

    .widget-toolbar-inline .checkbox-inline {
        margin: 0;
        font-size: 11px;
    }

    .widget-toolbar-inline .checkbox-inline label {
        font-weight: normal !important;
        font-size: 11px !important;
        color: #666;
        margin-bottom: 0;
    }

    .widget-toolbar-inline .lbl {
        font-size: 11px;
        color: #666;
    }

    .widget-toolbar-inline .ace-switch {
        transform: scale(0.8);
    }

    /* Checkbox styling */
    .checkbox-inline {
        display: inline-block;
        margin-right: 20px;
        margin-top: 8px;
    }

    .checkbox-inline label {
        font-weight: normal !important;
        font-size: 13px;
    }

    /* Action buttons */
    .form-actions {
        margin-top: 30px;
        padding-top: 20px;
        border-top: 2px solid #e8e8e8;
        text-align: center;
    }

    .form-actions .btn {
        min-width: 140px;
        padding: 10px 20px;
        font-size: 14px;
        margin: 0 5px;
    }

    /* Checkbox Multiselect Styling */
    .checkbox-container {
        max-height: 180px;
        overflow-y: auto;
        border: 1px solid #d5d5d5;
        padding: 10px;
        border-radius: 3px;
        background: #fafafa;
    }

    .checkbox-container::-webkit-scrollbar {
        width: 6px;
    }

    .checkbox-container::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    .checkbox-container::-webkit-scrollbar-thumb {
        background: #c9c9c9;
        border-radius: 10px;
    }

    .checkbox-container::-webkit-scrollbar-thumb:hover {
        background: #999;
    }

    .checkbox-container .checkbox {
        margin: 5px 0;
    }

    .checkbox-container .checkbox label {
        font-weight: normal !important;
        font-size: 13px;
        cursor: pointer;
    }

    .checkbox-container .checkbox input[type="checkbox"] {
        margin-right: 8px;
        cursor: pointer;
    }

    /* Info box */
    .info-box {
        background: #e3f2fd;
        border-left: 4px solid #4dabf7;
        padding: 12px 15px;
        margin-bottom: 20px;
        border-radius: 3px;
        font-size: 12px;
        color: #555;
    }

    .info-box i {
        color: #4dabf7;
        margin-right: 6px;
    }

    /* Action buttons in breadcrumbs - icon only, no background */
    .widget-toolbar .btn-group {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .widget-toolbar .btn {
        background: none !important;
        border: none !important;
        box-shadow: none !important;
        padding: 5px 8px;
        font-size: 18px;
        color: #555;
        transition: all 0.2s;
    }

    .widget-toolbar .btn:hover {
        color: #333;
        transform: scale(1.1);
    }

    .widget-toolbar .btn.btn-success:hover {
        color: #87b87f;
    }

    /* Mobile Responsive */
    @media (max-width: 767px) {

        /* Hide "Back to Dashboard" on mobile, keep in breadcrumb */
        .nav-search {
            display: none;
        }

        .widget-toolbar .btn {
            font-size: 16px;
            padding: 4px 6px;
        }

        .widget-toolbar .btn-group {
            gap: 5px;
        }

        .form-container {
            padding: 15px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            font-size: 12px;
        }

        .form-control {
            height: 36px;
            font-size: 12px;
        }

        .section-header {
            font-size: 13px;
            margin: 20px 0 12px 0;
            flex-direction: column;
            align-items: flex-start;
        }

        .section-header-title {
            margin-bottom: 8px;
        }

        .widget-toolbar-inline {
            gap: 10px;
            align-self: flex-start;
        }

        .widget-toolbar-inline .checkbox-inline label,
        .widget-toolbar-inline .lbl {
            font-size: 10px !important;
        }

        .help-block {
            font-size: 10px;
        }

        .page-header h1 {
            font-size: 20px;
        }

        .page-header h1 small {
            display: none;
        }

        .form-actions .btn {
            display: block;
            width: 100%;
            margin: 5px 0;
            min-width: auto;
        }

        .checkbox-inline {
            display: block;
            margin-right: 0;
            margin-bottom: 10px;
        }

        .checkbox-container {
            max-height: 150px;
        }

        .checkbox-container .checkbox label {
            font-size: 12px;
        }
    }

    @media (max-width: 480px) {
        .form-container {
            padding: 12px;
        }

        .form-control {
            height: 34px;
            font-size: 11px;
        }

        .section-header {
            font-size: 13px;
        }

        .form-actions .btn {
            padding: 8px 15px;
            font-size: 13px;
        }
    }
</style>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="<?= Url::to(['site/index']) ?>">Home</a>
                </li>
                <li>
                    <a href="<?= Url::to(['noticeboard/index']) ?>">Noticeboard</a>
                </li>
                <li class="active">Create Notice</li>
                <small class="hidden-xs">
                    <i class="ace-icon fa fa-angle-double-right"></i>
                    Add announcement or notice
                </small>
            </ul>

            <div class="widget-toolbar">
                <div class="btn-group">
                    <a href="<?= Url::to(['noticeboard/index']) ?>" class="btn" title="Back to List">
                        <i class="ace-icon fa fa-arrow-left"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xs-12">

                <!-- Flash Messages -->
                <?php if (Yii::$app->session->hasFlash('error')): ?>
                    <div class="alert alert-danger alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        <i class="ace-icon fa fa-times"></i>
                        <?= Yii::$app->session->getFlash('error') ?>
                    </div>
                <?php endif; ?>

                <?php if (Yii::$app->session->hasFlash('success')): ?>
                    <div class="alert alert-success alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        <i class="ace-icon fa fa-check"></i>
                        <?= Yii::$app->session->getFlash('success') ?>
                    </div>
                <?php endif; ?>
                <!-- Info Box -->
                <div class="info-box">
                    <i class="fa fa-info-circle"></i>
                    <strong>Quick Tip:</strong> Use clear titles, set appropriate priority, and target the right
                    audience for effective communication.
                </div>

                <!-- Main Form Container -->
                <div class="form-container">
                    <form method="post" enctype="multipart/form-data" id="noticeForm">

                        <!-- Basic Information -->
                        <h4 class="section-header">
                            <span class="section-header-title">
                                <i class="fa fa-edit"></i> Basic Information, Schedule & Targeting
                            </span>
                            <div class="widget-toolbar-inline">
                                <label class="checkbox-inline">
                                    <input type="checkbox" name="is_active" value="1" checked
                                        class="ace ace-switch ace-switch-5">
                                    <span class="lbl"> Active</span>
                                </label>
                                <label class="checkbox-inline">
                                    <input type="checkbox" name="is_pinned" value="1"
                                        class="ace ace-switch ace-switch-5">
                                    <span class="lbl"> Pin</span>
                                </label>
                            </div>
                        </h4>
                        <div class="col-xs-12 col-sm-4">
                            <div class="form-group">
                                <label class="required-field">Title</label>
                                <input type="text" name="title" class="form-control"
                                    placeholder="Enter notice title (e.g., School Holiday Announcement)" required>
                            </div>
                        </div>

                        <div class="col-xs-12 col-sm-4">
                            <div class="form-group">
                                <label class="required-field">Category</label>
                                <select name="category" class="form-control" required>
                                    <option value="">-- Select Category --</option>
                                    <option value="general">General</option>
                                    <option value="academic">Academic</option>
                                    <option value="events">Events</option>
                                    <option value="exams">Exams</option>
                                    <option value="reminders">Reminders</option>
                                    <option value="holiday">Holiday</option>
                                    <option value="policy">Policy Update</option>
                                    <option value="homework">Homework/Assignment</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-xs-12 col-sm-4">
                            <div class="form-group">
                                <label class="required-field">Priority</label>
                                <select name="priority" class="form-control" required>
                                    <option value="normal">Normal</option>
                                    <option value="important">Important</option>
                                    <option value="urgent">Urgent</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-xs-12 col-sm-4">
                                <div class="form-group">
                                    <label class="required-field">Start Date</label>
                                    <input type="date" name="start_date" class="form-control"
                                        value="<?= date('Y-m-d') ?>" required>
                                </div>
                            </div>

                            <div class="col-xs-12 col-sm-4">
                                <div class="form-group">
                                    <label>End Date <small class="text-muted">(Optional)</small></label>
                                    <input type="date" name="end_date" class="form-control">
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-4">
                                <div class="form-group">
                                    <label>Attachment <small class="text-muted">(Optional)</small></label>
                                    <input type="file" name="attachment" class="form-control"
                                        accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.gif"
                                        style="padding: 6px; height: auto;">
                                    <p class="help-block"><i class="fa fa-paperclip"></i> PDF, DOC, DOCX, Images
                                        (Max
                                        10MB)</p>
                                </div>
                            </div>
                        </div>



                        <!-- Specific Target Options -->

                        <div class="row">
                            <div class="col-xs-12 col-sm-4">
                                <div class="form-group">
                                    <label class="required-field">Target Audience</label>
                                    <select name="target_audience" id="targetAudience" class="form-control" required
                                        onchange="toggleTargetOptions()">
                                        <option value="all">All (Students, Teachers, Staff, Parents)</option>
                                        <option value="students">Students Only</option>
                                        <option value="teachers">Teachers Only</option>
                                        <option value="staff">Staff Only</option>
                                        <option value="parents">Parents Only</option>
                                        <option value="specific">Specific Classes/Sections</option>
                                    </select>
                                </div>
                            </div>
                            <div id="specificTargets" style="display: none; margin-top: 10px;">

                                <div class="col-xs-12 col-sm-4">
                                    <div class="form-group">
                                        <label>
                                            Target Classes
                                        </label>
                                        <select name="target_classes[]" id="targetClassesSelect" multiple=""
                                            class="chosen-select form-control"
                                            style="height: 180px; border: 1px solid #d5d5d5; border-radius: 3px;">
                                            <?php if (empty($classes)): ?>
                                                <option disabled>No classes available</option>
                                            <?php else: ?>
                                                <?php foreach ($classes as $class): ?>
                                                    <option value="<?= $class['id'] ?>">
                                                        <?= Html::encode($class['class_name']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </select>
                                        <small class="text-muted">Hold Ctrl (Cmd on Mac) to select multiple
                                            classes</small>
                                    </div>
                                </div>

                                <div class="col-xs-12 col-sm-4">
                                    <div class="form-group">
                                        <label>
                                            Target Sections
                                        </label>
                                        <select name="target_sections[]" id="targetSectionsSelect" multiple=""
                                            class="chosen-select form-control"
                                            style="height: 180px; border: 1px solid #d5d5d5; border-radius: 3px;">
                                            <?php if (empty($sections)): ?>
                                                <option disabled>No sections available</option>
                                            <?php else: ?>
                                                <?php foreach ($sections as $section): ?>
                                                    <option value="<?= $section['id'] ?>">
                                                        <?= Html::encode($section['section_name']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </select>
                                        <small class="text-muted">Hold Ctrl (Cmd on Mac) to select multiple
                                            sections</small>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="form-group">
                            <label class="required-field">Description</label>
                            <textarea name="description" class="form-control" rows="5"
                                placeholder="Enter detailed description of the notice..." required></textarea>
                        </div>


                        <!-- Form Actions -->
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="ace-icon fa fa-check bigger-110"></i>
                                Create Notice
                            </button>
                            <a href="<?= Url::to(['noticeboard/dashboard']) ?>" class="btn btn-default btn-lg">
                                <i class="ace-icon fa fa-times bigger-110"></i>
                                Cancel
                            </a>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>

</div>

<script>
    $(document).ready(function() {
        // Auto-dismiss flash messages
        setTimeout(function() {
            $('.alert-dismissible').fadeOut('slow', function() {
                $(this).remove();
            });
        }, 5000);

    });

    // Toggle specific targets section
    function toggleTargetOptions() {
        var target = document.getElementById('targetAudience').value;
        var specificDiv = document.getElementById('specificTargets');

        if (target === 'specific') {
            specificDiv.style.display = 'block';
            updateClassesCount();
            updateSectionsCount();
        } else {
            specificDiv.style.display = 'none';
            // Clear all checkboxes
            $('.class-checkbox, .section-checkbox').prop('checked', false);
        }
    }

    // Form validation
    document.getElementById('noticeForm').addEventListener('submit', function(e) {
        var startDate = new Date(document.querySelector('[name="start_date"]').value);
        var endDate = document.querySelector('[name="end_date"]').value;

        // Validate dates
        if (endDate) {
            endDate = new Date(endDate);
            if (endDate < startDate) {
                e.preventDefault();
                alert('End date cannot be before start date');
                return false;
            }
        }

        // Validate title
        var title = document.querySelector('[name="title"]').value.trim();
        if (title.length < 5) {
            e.preventDefault();
            alert('Title must be at least 5 characters long');
            return false;
        }

        // Validate description
        var description = document.querySelector('[name="description"]').value.trim();
        if (description.length < 10) {
            e.preventDefault();
            alert('Description must be at least 10 characters long');
            return false;
        }

        // Show loading state
        var submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="ace-icon fa fa-spinner fa-spin"></i> Creating Notice...';

        // Allow form to submit
        return true;
    });
</script>