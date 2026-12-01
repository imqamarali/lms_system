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
                <li class="active">View Lesson Plan</li>
            </ul>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-xs-12">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat">
                            <h4 class="widget-title lighter">
                                <i class="ace-icon fa fa-eye"></i>
                                Lesson Plan Details
                            </h4>
                            <div class="widget-toolbar">
                                <a href="index.php?r=syllabus/index" class="btn btn-xs btn-default">
                                    <i class="ace-icon fa fa-arrow-left"></i>
                                    Back to List
                                </a>
                                <?php if ($can['can_edit']): ?>
                                    <a href="index.php?r=syllabus/create&id=<?= $lessonPlan['id'] ?>"
                                        class="btn btn-xs btn-warning">
                                        <i class="ace-icon fa fa-pencil"></i>
                                        Edit
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h4 class="header smaller lighter blue">
                                            <i class="ace-icon fa fa-info-circle"></i>
                                            Basic Information
                                        </h4>
                                        <table class="table table-bordered">
                                            <tr>
                                                <th width="40%">Topic Name:</th>
                                                <td><strong><?= Html::encode($lessonPlan['topic_name']) ?></strong></td>
                                            </tr>
                                            <?php if (!empty($lessonPlan['sub_topic'])): ?>
                                                <tr>
                                                    <th>Sub-Topic:</th>
                                                    <td><?= Html::encode($lessonPlan['sub_topic']) ?></td>
                                                </tr>
                                            <?php endif; ?>
                                            <tr>
                                                <th>Class:</th>
                                                <td><?= Html::encode($lessonPlan['class_name'] ?? 'N/A') ?></td>
                                            </tr>
                                            <?php if (!empty($lessonPlan['section_name'])): ?>
                                                <tr>
                                                    <th>Section:</th>
                                                    <td><?= Html::encode($lessonPlan['section_name']) ?></td>
                                                </tr>
                                            <?php endif; ?>
                                            <tr>
                                                <th>Subject:</th>
                                                <td><?= Html::encode($lessonPlan['subject_name'] ?? 'N/A') ?></td>
                                            </tr>
                                            <tr>
                                                <th>Lesson Date:</th>
                                                <td>
                                                    <?php if (!empty($lessonPlan['lesson_date'])): ?>
                                                        <?= date('F d, Y', strtotime($lessonPlan['lesson_date'])) ?>
                                                    <?php else: ?>
                                                        <span class="text-muted">Not scheduled</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>Duration:</th>
                                                <td>
                                                    <?php if (!empty($lessonPlan['duration'])): ?>
                                                        <?= $lessonPlan['duration'] ?> minutes
                                                    <?php else: ?>
                                                        <span class="text-muted">-</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="col-md-6">
                                        <h4 class="header smaller lighter green">
                                            <i class="ace-icon fa fa-check-circle"></i>
                                            Status & Progress
                                        </h4>
                                        <table class="table table-bordered">
                                            <tr>
                                                <th width="40%">Status:</th>
                                                <td>
                                                    <?php
                                                    $status = $lessonPlan['status'];
                                                    $statusLabels = [
                                                        'draft' => ['class' => 'default', 'icon' => 'file-text'],
                                                        'pending' => ['class' => 'warning', 'icon' => 'hourglass-half'],
                                                        'approved' => ['class' => 'success', 'icon' => 'check-circle'],
                                                        'rejected' => ['class' => 'danger', 'icon' => 'times-circle'],
                                                        'completed' => ['class' => 'info', 'icon' => 'check-square']
                                                    ];
                                                    $label = $statusLabels[$status] ?? ['class' => 'default', 'icon' => 'circle'];
                                                    ?>
                                                    <span class="label label-<?= $label['class'] ?>">
                                                        <i class="ace-icon fa fa-<?= $label['icon'] ?>"></i>
                                                        <?= ucfirst($status) ?>
                                                    </span>
                                                </td>
                                            </tr>
                                            <?php if (!empty($lessonPlan['completion_percentage'])): ?>
                                                <tr>
                                                    <th>Progress:</th>
                                                    <td>
                                                        <div class="progress" style="margin-bottom: 0;">
                                                            <div class="progress-bar progress-bar-<?= $lessonPlan['completion_percentage'] >= 75 ? 'success' : ($lessonPlan['completion_percentage'] >= 50 ? 'info' : 'warning') ?>"
                                                                style="width: <?= $lessonPlan['completion_percentage'] ?>%">
                                                                <?= $lessonPlan['completion_percentage'] ?>%
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endif; ?>
                                            <?php if (!empty($lessonPlan['completion_status'])): ?>
                                                <tr>
                                                    <th>Completion Status:</th>
                                                    <td>
                                                        <?php
                                                        $compStatus = $lessonPlan['completion_status'];
                                                        $compLabelClass = 'default';
                                                        if ($compStatus === 'completed') $compLabelClass = 'success';
                                                        elseif ($compStatus === 'in_progress') $compLabelClass = 'info';
                                                        elseif ($compStatus === 'postponed') $compLabelClass = 'warning';
                                                        ?>
                                                        <span class="label label-<?= $compLabelClass ?>">
                                                            <?= ucfirst(str_replace('_', ' ', $compStatus)) ?>
                                                        </span>
                                                    </td>
                                                </tr>
                                            <?php endif; ?>
                                            <tr>
                                                <th>Created By:</th>
                                                <td><?= Html::encode($lessonPlan['created_by_name'] ?? 'N/A') ?></td>
                                            </tr>
                                            <tr>
                                                <th>Created On:</th>
                                                <td><?= date('F d, Y h:i A', strtotime($lessonPlan['created_at'])) ?>
                                                </td>
                                            </tr>
                                            <?php if (!empty($lessonPlan['approved_by_name'])): ?>
                                                <tr>
                                                    <th>Approved By:</th>
                                                    <td><?= Html::encode($lessonPlan['approved_by_name']) ?></td>
                                                </tr>
                                                <?php if (!empty($lessonPlan['approval_date'])): ?>
                                                    <tr>
                                                        <th>Approval Date:</th>
                                                        <td><?= date('F d, Y h:i A', strtotime($lessonPlan['approval_date'])) ?>
                                                        </td>
                                                    </tr>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </table>
                                    </div>
                                </div>

                                <div class="hr hr-18 dotted hr-double"></div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <h4 class="header smaller lighter purple">
                                            <i class="ace-icon fa fa-book"></i>
                                            Lesson Content
                                        </h4>
                                        <?php if (!empty($lessonPlan['objectives'])): ?>
                                            <div class="form-group">
                                                <label><strong>Learning Objectives:</strong></label>
                                                <div class="well well-sm">
                                                    <?= nl2br(Html::encode($lessonPlan['objectives'])) ?>
                                                </div>
                                            </div>
                                        <?php endif; ?>

                                        <?php if (!empty($lessonPlan['teaching_method'])): ?>
                                            <div class="form-group">
                                                <label><strong>Teaching Method:</strong></label>
                                                <div class="well well-sm">
                                                    <?= Html::encode($lessonPlan['teaching_method']) ?>
                                                </div>
                                            </div>
                                        <?php endif; ?>

                                        <?php if (!empty($lessonPlan['resources_required'])): ?>
                                            <div class="form-group">
                                                <label><strong>Resources Required:</strong></label>
                                                <div class="well well-sm">
                                                    <?= nl2br(Html::encode($lessonPlan['resources_required'])) ?>
                                                </div>
                                            </div>
                                        <?php endif; ?>

                                        <?php if (!empty($lessonPlan['lesson_content'])): ?>
                                            <div class="form-group">
                                                <label><strong>Lesson Content:</strong></label>
                                                <div class="well well-sm">
                                                    <?= nl2br(Html::encode($lessonPlan['lesson_content'])) ?>
                                                </div>
                                            </div>
                                        <?php endif; ?>

                                        <?php if (!empty($lessonPlan['homework_assignment'])): ?>
                                            <div class="form-group">
                                                <label><strong>Homework Assignment:</strong></label>
                                                <div class="well well-sm">
                                                    <?= nl2br(Html::encode($lessonPlan['homework_assignment'])) ?>
                                                </div>
                                            </div>
                                        <?php endif; ?>

                                        <?php if (!empty($lessonPlan['assessment_method'])): ?>
                                            <div class="form-group">
                                                <label><strong>Assessment Method:</strong></label>
                                                <div class="well well-sm">
                                                    <?= Html::encode($lessonPlan['assessment_method']) ?>
                                                </div>
                                            </div>
                                        <?php endif; ?>

                                        <?php if (!empty($lessonPlan['remarks'])): ?>
                                            <div class="form-group">
                                                <label><strong>Remarks/Notes:</strong></label>
                                                <div class="well well-sm">
                                                    <?= nl2br(Html::encode($lessonPlan['remarks'])) ?>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <?php if (!empty($resources)): ?>
                                    <div class="hr hr-18 dotted hr-double"></div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <h4 class="header smaller lighter orange">
                                                <i class="ace-icon fa fa-folder-open"></i>
                                                Resources (<?= count($resources) ?>)
                                            </h4>
                                            <table class="table table-striped table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th>Resource Name</th>
                                                        <th>Type</th>
                                                        <th>Size</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($resources as $resource): ?>
                                                        <tr>
                                                            <td><?= Html::encode($resource['resource_name']) ?></td>
                                                            <td>
                                                                <span
                                                                    class="label label-info"><?= ucfirst($resource['resource_type']) ?></span>
                                                            </td>
                                                            <td>
                                                                <?php if ($resource['file_size']): ?>
                                                                    <?= number_format($resource['file_size'] / 1024, 2) ?> KB
                                                                <?php else: ?>
                                                                    <span class="text-muted">-</span>
                                                                <?php endif; ?>
                                                            </td>
                                                            <td>
                                                                <?php if ($resource['file_path']): ?>
                                                                    <a href="index.php?r=syllabus/download-resource&id=<?= $resource['id'] ?>"
                                                                        class="btn btn-xs btn-info">
                                                                        <i class="ace-icon fa fa-download"></i> Download
                                                                    </a>
                                                                <?php elseif ($resource['external_link']): ?>
                                                                    <a href="<?= Html::encode($resource['external_link']) ?>"
                                                                        target="_blank" class="btn btn-xs btn-info">
                                                                        <i class="ace-icon fa fa-external-link"></i> Open Link
                                                                    </a>
                                                                <?php endif; ?>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($lessonPlan['feedback']) || !empty($lessonPlan['challenges_faced'])): ?>
                                    <div class="hr hr-18 dotted hr-double"></div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <h4 class="header smaller lighter red">
                                                <i class="ace-icon fa fa-comments"></i>
                                                Progress Feedback
                                            </h4>
                                            <?php if (!empty($lessonPlan['feedback'])): ?>
                                                <div class="form-group">
                                                    <label><strong>Feedback:</strong></label>
                                                    <div class="well well-sm">
                                                        <?= nl2br(Html::encode($lessonPlan['feedback'])) ?>
                                                    </div>
                                                </div>
                                            <?php endif; ?>
                                            <?php if (!empty($lessonPlan['challenges_faced'])): ?>
                                                <div class="form-group">
                                                    <label><strong>Challenges Faced:</strong></label>
                                                    <div class="well well-sm">
                                                        <?= nl2br(Html::encode($lessonPlan['challenges_faced'])) ?>
                                                    </div>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($history)): ?>
                                    <div class="hr hr-18 dotted hr-double"></div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <h4 class="header smaller lighter purple">
                                                <i class="ace-icon fa fa-history"></i>
                                                Change History (<?= count($history) ?>
                                                version<?= count($history) > 1 ? 's' : '' ?>)
                                            </h4>
                                            <div class="alert alert-info">
                                                <i class="ace-icon fa fa-info-circle"></i>
                                                This lesson plan was edited after approval. Changes are highlighted below.
                                            </div>
                                            <?php foreach ($history as $index => $version): ?>
                                                <div class="panel panel-default" style="margin-bottom: 15px;">
                                                    <div class="panel-heading">
                                                        <h5 class="panel-title">
                                                            <i class="ace-icon fa fa-clock-o"></i>
                                                            Version <?= $version['version_number'] ?> -
                                                            <?= date('M d, Y h:i A', strtotime($version['created_at'])) ?>
                                                            <span class="pull-right">
                                                                Changed by:
                                                                <strong><?= Html::encode($version['changed_by_name'] ?? 'N/A') ?></strong>
                                                                <?php if ($version['change_reason']): ?>
                                                                    <br><small
                                                                        class="text-muted"><?= Html::encode($version['change_reason']) ?></small>
                                                                <?php endif; ?>
                                                            </span>
                                                        </h5>
                                                    </div>
                                                    <div class="panel-body">
                                                        <?php
                                                        // Compare with current version
                                                        $currentFields = [
                                                            'topic_name',
                                                            'sub_topic',
                                                            'objectives',
                                                            'teaching_method',
                                                            'resources_required',
                                                            'lesson_content',
                                                            'homework_assignment',
                                                            'assessment_method',
                                                            'remarks'
                                                        ];
                                                        ?>
                                                        <div class="row">
                                                            <?php foreach ($currentFields as $field): ?>
                                                                <?php
                                                                $currentValue = $lessonPlan[$field] ?? '';
                                                                $oldValue = $version[$field] ?? '';
                                                                $hasChanged = trim($currentValue) !== trim($oldValue);
                                                                ?>
                                                                <?php if ($hasChanged && !empty($oldValue)): ?>
                                                                    <div class="col-md-6" style="margin-bottom: 10px;">
                                                                        <label><strong><?= ucwords(str_replace('_', ' ', $field)) ?>:</strong></label>
                                                                        <div class="well well-sm"
                                                                            style="background-color: #fff3cd; border-left: 4px solid #ffc107;">
                                                                            <div style="margin-bottom: 5px;">
                                                                                <small
                                                                                    class="text-muted"><strong>Previous:</strong></small>
                                                                                <div
                                                                                    style="text-decoration: line-through; color: #856404;">
                                                                                    <?= nl2br(Html::encode($oldValue)) ?>
                                                                                </div>
                                                                            </div>
                                                                            <div>
                                                                                <small
                                                                                    class="text-muted"><strong>Current:</strong></small>
                                                                                <div style="color: #155724; font-weight: bold;">
                                                                                    <?= nl2br(Html::encode($currentValue)) ?>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                <?php endif; ?>
                                                            <?php endforeach; ?>
                                                        </div>
                                                        <?php if ($index === 0): ?>
                                                            <div class="alert alert-warning" style="margin-top: 10px;">
                                                                <i class="ace-icon fa fa-exclamation-triangle"></i>
                                                                <strong>Pending Re-approval:</strong> This lesson plan requires
                                                                re-approval due to changes made after initial approval.
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>