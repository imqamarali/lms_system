<?php

use yii\helpers\Html;

$this->title = 'Syllabus';
?>

<style>
/* Subject Card Styles - Matching Classes UI */
.subject-card {
    background: #fff;
    border: 1px solid #E3E9ED;
    border-radius: 4px;
    padding: 15px;
    margin-bottom: 15px;
    transition: all 0.2s;
}

.subject-card:hover {
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    border-color: #87B87F;
}

.subject-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
}

.subject-name {
    font-size: 16px;
    font-weight: 600;
    color: #87B87F;
}

.subject-code {
    font-size: 12px;
    color: #999;
    background: #F3F6F9;
    padding: 3px 8px;
    border-radius: 3px;
    margin-left: 5px;
}

.filter-panel {
    background: #F9FAFB;
    padding: 12px 15px;
    border-radius: 4px;
    margin-bottom: 15px;
    border: 1px solid #E3E9ED;
}

.filter-panel label {
    font-size: 12px;
    font-weight: 600;
    color: #555;
    margin-bottom: 5px;
}

.section-divider {
    margin-top: 8px;
    padding-top: 8px;
    border-top: 1px solid #E3E9ED;
}

.scrollable-content {
    max-height: 400px;
    overflow-y: auto;
}

.lesson-plan-item {
    background: #fff;
    padding: 12px;
    margin-bottom: 10px;
    border-radius: 4px;
    border: 1px solid #E3E9ED;
    border-left: 3px solid #87B87F;
    transition: all 0.2s;
}

.lesson-plan-item:hover {
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    border-color: #87B87F;
}

.syllabus-item {
    background: #fff;
    padding: 12px;
    margin-bottom: 10px;
    border-radius: 4px;
    border: 1px solid #E3E9ED;
    border-left: 3px solid #87B87F;
    transition: all 0.2s;
}

.syllabus-item:hover {
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    border-color: #87B87F;
}

.progress-container {
    margin-top: 8px;
}

.progress {
    height: 20px;
    margin-bottom: 0;
    background-color: #F3F6F9;
    border-radius: 10px;
    overflow: hidden;
}

.progress-bar {
    height: 100%;
    line-height: 20px;
    font-size: 11px;
    font-weight: 600;
    text-align: center;
    color: white;
}

.details-row {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 8px;
    font-size: 11px;
    color: #666;
}

.detail-item {
    display: flex;
    align-items: center;
    gap: 4px;
}

.detail-item i {
    color: #87B87F;
}

@media (max-width: 768px) {
    .content-row {
        flex-direction: column;
    }

    .content-col {
        width: 100% !important;
    }
}
</style>

<div class="main-content">
    <div class="main-content-inner">
        <div class="row">
            <div class="col-xs-12">
                <!-- Header -->
                <div class="widget-box">
                    <div class="widget-header widget-header-flat">
                        <h4 class="widget-title">
                            <i class="ace-icon fa fa-list-ol"></i>
                            Syllabus & Lesson Plans
                            <?php if ($class): ?>
                            - <?= Html::encode($class['class_name']) ?>
                            <?php endif; ?>
                        </h4>
                    </div>
                    <div class="widget-body">
                        <div class="widget-main padding-12">
                            <!-- Filter Panel -->
                            <div class="filter-panel">
                                <div class="row">
                                    <div class="col-md-4 col-sm-6 col-xs-12">
                                        <label><i class="ace-icon fa fa-search"></i> Search Subjects</label>
                                        <input type="text" id="subject_search" class="form-control input-sm"
                                            placeholder="Search by subject name..." onkeyup="filterSubjects()">
                                    </div>
                                </div>
                            </div>

                            <!-- Subjects Grid -->
                            <?php
                            // Filter subjects to show only those with lesson plans or syllabus mapping
                            $filteredSubjectsData = [];
                            foreach ($subjectsData as $subjectId => $data) {
                                if (!empty($data['lessonPlans']) || !empty($data['syllabusMapping'])) {
                                    $filteredSubjectsData[$subjectId] = $data;
                                }
                            }
                            ?>
                            <?php if (empty($filteredSubjectsData)): ?>
                            <div class="alert alert-info text-center">
                                <i class="ace-icon fa fa-info-circle fa-3x" style="color: #6FB3E0;"></i>
                                <h4 style="margin-top: 15px;">No Subjects Found</h4>
                                <p>No subjects with lesson plans or syllabus mapping found for your class.</p>
                            </div>
                            <?php else: ?>
                            <div class="row" id="subjects_container">
                                <?php foreach ($filteredSubjectsData as $subjectId => $data):
                                        $subject = $data['subject'];
                                        $subjectLessonPlans = $data['lessonPlans'];
                                        $subjectSyllabusMapping = $data['syllabusMapping'];
                                        $subjectSearchText = strtolower(Html::encode($subject['subject_name'] . ' ' . ($subject['subject_code'] ?? '')));
                                    ?>
                                <div class="col-md-12 col-sm-12 subject-item"
                                    data-subject-name="<?= $subjectSearchText ?>">
                                    <div class="subject-card">
                                        <div class="subject-header">
                                            <div style="flex: 1;">
                                                <div class="subject-name">
                                                    <?= Html::encode($subject['subject_name']) ?>
                                                    <?php if (!empty($subject['subject_code'])): ?>
                                                    <span class="subject-code">
                                                        <?= Html::encode($subject['subject_code']) ?>
                                                    </span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Lesson Plans and Syllabus Mapping Row -->
                                        <div class="row" style="margin-top: 10px;">
                                            <!-- Lesson Plans Column -->
                                            <div class="col-md-6 content-col">
                                                <div class="section-divider">
                                                    <div style="font-size: 12px; color: #666; margin-bottom: 8px;">
                                                        <i class="ace-icon fa fa-file-text"></i> <strong>Lesson
                                                            Plans</strong>
                                                        <span
                                                            class="badge badge-info"><?= count($subjectLessonPlans) ?></span>
                                                    </div>
                                                    <?php if (empty($subjectLessonPlans)): ?>
                                                    <div
                                                        style="font-size: 11px; color: #999; padding: 8px; background: #F9FAFB; border-radius: 3px;">
                                                        <i class="ace-icon fa fa-info-circle"></i> No lesson plans
                                                        for this subject
                                                    </div>
                                                    <?php else: ?>
                                                    <div class="scrollable-content">
                                                        <?php foreach ($subjectLessonPlans as $plan):
                                                                        $completionPercentage = $plan['completion_percentage'] ?? 0;
                                                                        $progressColor = $completionPercentage >= 75 ? 'success' : ($completionPercentage >= 50 ? 'info' : 'warning');
                                                                    ?>
                                                        <div class="lesson-plan-item">
                                                            <strong
                                                                style="color: #333; font-size: 13px;"><?= Html::encode($plan['topic_name'] ?? 'N/A') ?></strong>
                                                            <?php if (!empty($plan['sub_topic'])): ?>
                                                            <div style="font-size: 11px; color: #999; margin-top: 2px;">
                                                                <?= Html::encode($plan['sub_topic']) ?>
                                                            </div>
                                                            <?php endif; ?>

                                                            <div style="margin-top: 6px; font-size: 11px; color: #666;">
                                                                <span
                                                                    class="label label-<?= $plan['status'] == 'draft' ? 'default' : ($plan['status'] == 'pending' ? 'warning' : ($plan['status'] == 'approved' ? 'success' : 'info')) ?>"
                                                                    style="font-size: 10px;">
                                                                    <?= ucfirst($plan['status'] ?? 'draft') ?>
                                                                </span>
                                                                <?php if ($plan['resource_count'] > 0): ?>
                                                                <span class="badge badge-info"
                                                                    style="font-size: 10px; margin-left: 5px;">
                                                                    <i class="ace-icon fa fa-paperclip"></i>
                                                                    <?= $plan['resource_count'] ?> files
                                                                </span>
                                                                <?php endif; ?>
                                                            </div>

                                                            <?php if ($completionPercentage > 0): ?>
                                                            <div class="progress-container">
                                                                <div class="progress">
                                                                    <div class="progress-bar progress-bar-<?= $progressColor ?>"
                                                                        style="width: <?= $completionPercentage ?>%">
                                                                        <?= $completionPercentage ?>%
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <?php endif; ?>

                                                            <div class="details-row">
                                                                <?php if (!empty($plan['section_name'])): ?>
                                                                <div class="detail-item">
                                                                    <i class="ace-icon fa fa-th"></i>
                                                                    <span><?= Html::encode($plan['section_name']) ?></span>
                                                                </div>
                                                                <?php endif; ?>
                                                                <?php if (!empty($plan['lesson_date'])): ?>
                                                                <div class="detail-item">
                                                                    <i class="ace-icon fa fa-calendar"></i>
                                                                    <span><?= date('M d, Y', strtotime($plan['lesson_date'])) ?></span>
                                                                </div>
                                                                <?php endif; ?>
                                                                <?php if (!empty($plan['duration'])): ?>
                                                                <div class="detail-item">
                                                                    <i class="ace-icon fa fa-clock-o"></i>
                                                                    <span><?= $plan['duration'] ?> min</span>
                                                                </div>
                                                                <?php endif; ?>
                                                                <?php if (!empty($plan['created_by_name'])): ?>
                                                                <div class="detail-item">
                                                                    <i class="ace-icon fa fa-user"></i>
                                                                    <span><?= Html::encode($plan['created_by_name']) ?></span>
                                                                </div>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                        <?php endforeach; ?>
                                                    </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>

                                            <!-- Syllabus Mapping Column -->
                                            <div class="col-md-6 content-col">
                                                <div class="section-divider">
                                                    <div style="font-size: 12px; color: #666; margin-bottom: 8px;">
                                                        <i class="ace-icon fa fa-sitemap"></i> <strong>Syllabus
                                                            Mapping</strong>
                                                        <span
                                                            class="badge badge-info"><?= count($subjectSyllabusMapping) ?></span>
                                                    </div>
                                                    <?php if (empty($subjectSyllabusMapping)): ?>
                                                    <div
                                                        style="font-size: 11px; color: #999; padding: 8px; background: #F9FAFB; border-radius: 3px;">
                                                        <i class="ace-icon fa fa-info-circle"></i> No syllabus
                                                        mapping for this subject
                                                    </div>
                                                    <?php else: ?>
                                                    <div class="scrollable-content">
                                                        <?php foreach ($subjectSyllabusMapping as $mapping): ?>
                                                        <div class="syllabus-item">
                                                            <strong style="color: #333; font-size: 13px;">
                                                                <?= Html::encode($mapping['chapter_name'] ?? 'N/A') ?>
                                                                <?php if (!empty($mapping['chapter_number'])): ?>
                                                                <span style="color: #999; font-size: 11px;">(Ch.
                                                                    <?= $mapping['chapter_number'] ?>)</span>
                                                                <?php endif; ?>
                                                            </strong>
                                                            <div style="margin-top: 6px; font-size: 12px; color: #666;">
                                                                <i class="ace-icon fa fa-file-text"></i>
                                                                <strong><?= Html::encode($mapping['topic_name'] ?? 'N/A') ?></strong>
                                                            </div>

                                                            <div style="margin-top: 6px; font-size: 11px; color: #666;">
                                                                <?php if (!empty($mapping['estimated_hours'])): ?>
                                                                <span class="badge badge-info" style="font-size: 10px;">
                                                                    <i class="ace-icon fa fa-clock-o"></i>
                                                                    <?= $mapping['estimated_hours'] ?> hrs
                                                                </span>
                                                                <?php endif; ?>
                                                                <?php if (!empty($mapping['display_order'])): ?>
                                                                <span class="badge"
                                                                    style="font-size: 10px; background: #F3F6F9; color: #666; margin-left: 5px;">
                                                                    Order: <?= $mapping['display_order'] ?>
                                                                </span>
                                                                <?php endif; ?>
                                                            </div>

                                                            <div class="details-row">
                                                                <?php if (!empty($mapping['start_month']) && !empty($mapping['end_month'])): ?>
                                                                <div class="detail-item">
                                                                    <i class="ace-icon fa fa-calendar"></i>
                                                                    <span>
                                                                        <?= date('M', mktime(0, 0, 0, $mapping['start_month'], 1)) ?>
                                                                        -
                                                                        <?= date('M', mktime(0, 0, 0, $mapping['end_month'], 1)) ?>
                                                                    </span>
                                                                </div>
                                                                <?php endif; ?>
                                                                <?php if (!empty($mapping['description'])): ?>
                                                                <div class="detail-item"
                                                                    style="width: 100%; margin-top: 4px;">
                                                                    <i class="ace-icon fa fa-info-circle"></i>
                                                                    <span
                                                                        style="font-size: 10px;"><?= Html::encode(substr($mapping['description'], 0, 50)) ?><?= strlen($mapping['description']) > 50 ? '...' : '' ?></span>
                                                                </div>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                        <?php endforeach; ?>
                                                    </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Filter subjects by search text
function filterSubjects() {
    const searchText = $('#subject_search').val().toLowerCase();
    let visibleCount = 0;

    $('.subject-item').each(function() {
        const subjectName = $(this).data('subject-name') || '';

        if (subjectName.includes(searchText)) {
            $(this).show();
            visibleCount++;
        } else {
            $(this).hide();
        }
    });
}
</script>