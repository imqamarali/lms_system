<?php

use yii\helpers\Html;
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Home</a>
                </li>
                <li><a href="index.php?r=syllabus/dashboard">Syllabus</a></li>
                <li><a href="index.php?r=syllabus/index">Lesson Plans</a></li>
                <li class="active"><?= $lessonPlan ? 'Edit' : 'Create' ?> Lesson Plan</li>
            </ul>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-xs-12">
                    <form action="index.php?r=syllabus/create<?= $lessonPlan ? '&id=' . $lessonPlan['id'] : '' ?>"
                        method="POST" id="lessonPlanForm">
                        <input type="hidden" name="<?= Yii::$app->request->csrfParam ?>"
                            value="<?= Yii::$app->request->csrfToken ?>">
                        <?php if ($lessonPlan): ?>
                            <input type="hidden" name="id" value="<?= $lessonPlan['id'] ?>">
                        <?php endif; ?>

                        <div class="widget-box">
                            <div class="widget-header widget-header-flat">
                                <h4 class="widget-title lighter">
                                    <i class="ace-icon fa fa-<?= $lessonPlan ? 'edit' : 'pencil' ?>"></i>
                                    <?= $lessonPlan ? 'Edit' : 'Create New' ?> Lesson Plan
                                </h4>
                                <div class="widget-toolbar">
                                    <a href="index.php?r=syllabus/index" class="btn btn-xs btn-default">
                                        <i class="ace-icon fa fa-arrow-left"></i>
                                        Back to List
                                    </a>
                                </div>
                            </div>
                            <div class="widget-body">
                                <div class="widget-main">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Class <span class="red">*</span></label>
                                                <select name="class_id" id="class_id" class="form-control" required
                                                    onchange="loadSections(this.value)">
                                                    <option value="">Select Class</option>
                                                    <?php foreach ($classes as $class): ?>
                                                        <option value="<?= $class['id'] ?>"
                                                            <?= ($lessonPlan && $lessonPlan['class_id'] == $class['id']) ? 'selected' : '' ?>>
                                                            <?= Html::encode($class['class_name']) ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Section</label>
                                                <select name="section_id" id="section_id" class="form-control"
                                                    onchange="loadSubjectsByClassSection()">
                                                    <option value="">Select Section</option>
                                                    <?php if ($lessonPlan && !empty($sections)): ?>
                                                        <?php foreach ($sections as $section): ?>
                                                            <option value="<?= $section['id'] ?>"
                                                                <?= ($lessonPlan['section_id'] == $section['id']) ? 'selected' : '' ?>>
                                                                <?= Html::encode($section['section_name']) ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    <?php endif; ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Subject <span class="red">*</span></label>
                                                <select name="subject_id" id="subject_id" class="form-control" required>
                                                    <option value="">Select Class & Section First</option>
                                                    <?php if ($lessonPlan && $lessonPlan['subject_id']): ?>
                                                        <?php foreach ($subjects as $subject): ?>
                                                            <option value="<?= $subject['id'] ?>"
                                                                <?= ($lessonPlan['subject_id'] == $subject['id']) ? 'selected' : '' ?>>
                                                                <?= Html::encode($subject['subject_name']) ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    <?php endif; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Lesson Date</label>
                                                <input type="date" name="lesson_date" class="form-control"
                                                    value="<?= $lessonPlan && $lessonPlan['lesson_date'] ? date('Y-m-d', strtotime($lessonPlan['lesson_date'])) : '' ?>">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-8">
                                            <div class="form-group">
                                                <label>Topic Name <span class="red">*</span></label>
                                                <input type="text" name="topic_name" class="form-control" required
                                                    placeholder="Main topic of the lesson"
                                                    value="<?= $lessonPlan ? Html::encode($lessonPlan['topic_name']) : '' ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Duration (minutes)</label>
                                                <input type="number" name="duration" class="form-control"
                                                    placeholder="45"
                                                    value="<?= $lessonPlan ? Html::encode($lessonPlan['duration']) : '' ?>">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label>Sub-Topic</label>
                                        <input type="text" name="sub_topic" class="form-control"
                                            placeholder="Optional sub-topic"
                                            value="<?= $lessonPlan ? Html::encode($lessonPlan['sub_topic']) : '' ?>">
                                    </div>

                                    <div class="form-group">
                                        <label>Learning Objectives</label>
                                        <textarea name="objectives" class="form-control" rows="3"
                                            placeholder="What students should learn..."><?= $lessonPlan ? Html::encode($lessonPlan['objectives']) : '' ?></textarea>
                                    </div>

                                    <div class="form-group">
                                        <label>Teaching Method</label>
                                        <input type="text" name="teaching_method" class="form-control"
                                            placeholder="e.g., Lecture, Discussion, Practical"
                                            value="<?= $lessonPlan ? Html::encode($lessonPlan['teaching_method']) : '' ?>">
                                    </div>

                                    <div class="form-group">
                                        <label>Resources Required</label>
                                        <textarea name="resources_required" class="form-control" rows="2"
                                            placeholder="Books, materials, equipment needed..."><?= $lessonPlan ? Html::encode($lessonPlan['resources_required']) : '' ?></textarea>
                                    </div>

                                    <div class="form-group">
                                        <label>Lesson Content</label>
                                        <textarea name="lesson_content" class="form-control" rows="5"
                                            placeholder="Detailed lesson content..."><?= $lessonPlan ? Html::encode($lessonPlan['lesson_content']) : '' ?></textarea>
                                    </div>

                                    <div class="form-group">
                                        <label>Homework Assignment</label>
                                        <textarea name="homework_assignment" class="form-control" rows="3"
                                            placeholder="Assignment for students..."><?= $lessonPlan ? Html::encode($lessonPlan['homework_assignment']) : '' ?></textarea>
                                    </div>

                                    <div class="form-group">
                                        <label>Assessment Method</label>
                                        <input type="text" name="assessment_method" class="form-control"
                                            placeholder="Quiz, Test, Assignment, etc."
                                            value="<?= $lessonPlan ? Html::encode($lessonPlan['assessment_method']) : '' ?>">
                                    </div>

                                    <div class="form-group">
                                        <label>Remarks/Notes</label>
                                        <textarea name="remarks" class="form-control" rows="2"
                                            placeholder="Additional notes..."><?= $lessonPlan ? Html::encode($lessonPlan['remarks']) : '' ?></textarea>
                                    </div>

                                    <div class="form-group">
                                        <label>Status</label>
                                        <select name="status" class="form-control">
                                            <option value="draft"
                                                <?= ($lessonPlan && $lessonPlan['status'] == 'draft') ? 'selected' : '' ?>>
                                                Draft</option>
                                            <option value="pending"
                                                <?= ($lessonPlan && $lessonPlan['status'] == 'pending') ? 'selected' : '' ?>>
                                                Submit for Approval</option>
                                            <?php if ($lessonPlan && in_array($lessonPlan['status'], ['approved', 'rejected', 'completed'])): ?>
                                                <option value="<?= $lessonPlan['status'] ?>" selected>
                                                    <?= ucfirst($lessonPlan['status']) ?></option>
                                            <?php endif; ?>
                                        </select>
                                    </div>

                                    <div class="clearfix form-actions">
                                        <button type="submit" class="btn btn-info">
                                            <i class="ace-icon fa fa-check bigger-110"></i>
                                            <?= $lessonPlan ? 'Update' : 'Save' ?> Lesson Plan
                                        </button>
                                        <button type="reset" class="btn">
                                            <i class="ace-icon fa fa-undo bigger-110"></i>
                                            Reset
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function loadSections(classId) {
        if (!classId) {
            $('#section_id').html('<option value="">Select Section</option>');
            $('#subject_id').html('<option value="">Select Class & Section First</option>');
            return;
        }

        $.ajax({
            url: 'index.php?r=syllabus/get-sections&class_id=' + classId,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                let options = '<option value="">Select Section (Optional)</option>';
                if (response.success && response.data) {
                    response.data.forEach(section => {
                        options += `<option value="${section.id}">${section.section_name}</option>`;
                    });
                }
                $('#section_id').html(options);

                // Load subjects for this class (without section filter)
                loadSubjectsByClassSection();
            },
            error: function() {
                $('#section_id').html('<option value="">Error loading sections</option>');
            }
        });
    }

    // Load sections and subjects on page load if editing
    <?php if ($lessonPlan && $lessonPlan['class_id']): ?>
        $(document).ready(function() {
            // Load subjects for the selected class
            loadSubjectsByClassSection();
        });
    <?php endif; ?>

    function loadSubjectsByClassSection() {
        const classId = $('select[name="class_id"]').val();
        const sectionId = $('#section_id').val();

        if (!classId) {
            $('#subject_id').html('<option value="">Select Class First</option>');
            return;
        }

        // Show loading state
        $('#subject_id').html('<option value="">Loading subjects...</option>');

        let url = 'index.php?r=syllabus/get-subjects&class_id=' + classId;
        if (sectionId) {
            url += '&section_id=' + sectionId;
        }

        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                let options = '<option value="">Select Subject</option>';
                if (response.success && response.data && response.data.length > 0) {
                    response.data.forEach(subject => {
                        const subjectCode = subject.subject_code ? ' - ' + subject.subject_code : '';
                        options +=
                            `<option value="${subject.id}">${subject.subject_name}${subjectCode}</option>`;
                    });
                } else {
                    options = '<option value="">No subjects found for this class/section</option>';
                }
                $('#subject_id').html(options);
            },
            error: function() {
                $('#subject_id').html('<option value="">Error loading subjects</option>');
            }
        });
    }
</script>