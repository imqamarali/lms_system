<?php

use yii\helpers\Html;

$index = 1;
if (count($lessonPlans) < 1) { ?>
    <tr class="odd">
        <td valign="top" colspan="8" class="dataTables_empty">
            <div style="padding: 40px; text-align: center;">
                <i class="fa fa-book fa-3x" style="color: #ddd;"></i><br><br>
                No lesson plans found.
            </div>
        </td>
    </tr>
    <?php } else {
    foreach ($lessonPlans as $lesson): ?>
        <tr>
            <td class="center"><?= $index++ ?></td>
            <td>
                <strong><?= Html::encode($lesson['topic_name']) ?></strong>
                <?php if (!empty($lesson['sub_topic'])): ?>
                    <br><small class="text-muted"><?= Html::encode($lesson['sub_topic']) ?></small>
                <?php endif; ?>
            </td>
            <td>
                <?= Html::encode($lesson['class_name'] ?? 'N/A') ?>
                <?php if (!empty($lesson['section_name'])): ?>
                    - <?= Html::encode($lesson['section_name']) ?>
                <?php endif; ?>
            </td>
            <td><?= Html::encode($lesson['subject_name'] ?? 'N/A') ?></td>
            <td>
                <?php if (!empty($lesson['lesson_date'])): ?>
                    <?= date('M d, Y', strtotime($lesson['lesson_date'])) ?>
                <?php else: ?>
                    <span class="text-muted">-</span>
                <?php endif; ?>
            </td>
            <td>
                <?php
                $status = $lesson['status'];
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
            <td>
                <?php if (!empty($lesson['completion_percentage'])): ?>
                    <div class="progress" style="margin-bottom: 0; min-width: 80px;">
                        <div class="progress-bar progress-bar-<?= $lesson['completion_percentage'] >= 75 ? 'success' : ($lesson['completion_percentage'] >= 50 ? 'info' : 'warning') ?>"
                            style="width: <?= $lesson['completion_percentage'] ?>%">
                            <?= $lesson['completion_percentage'] ?>%
                        </div>
                    </div>
                <?php else: ?>
                    <span class="text-muted">-</span>
                <?php endif; ?>
            </td>
            <td>
                <div class="hidden-sm hidden-xs action-buttons">
                    <a href="javascript:void(0);" onclick="viewLesson(<?= $lesson['id'] ?>)" class="blue" title="View Details">
                        <i class="ace-icon fa fa-eye bigger-110"></i>
                    </a>
                    <?php if ($can['can_edit']): ?>
                        <a href="javascript:void(0);" onclick="editLesson(<?= $lesson['id'] ?>)" class="green" title="Edit">
                            <i class="ace-icon fa fa-pencil-square-o bigger-110"></i>
                        </a>
                    <?php endif; ?>
                    <?php if ($lesson['status'] === 'draft' && $can['can_edit']): ?>
                        <a href="javascript:void(0);" onclick="submitForApproval(<?= $lesson['id'] ?>)" class="orange"
                            title="Submit for Approval">
                            <i class="ace-icon fa fa-paper-plane bigger-110"></i>
                        </a>
                    <?php endif; ?>
                    <?php if ($can['can_delete'] && $lesson['status'] !== 'approved'): ?>
                        <a href="javascript:void(0);" onclick="deleteLesson(<?= $lesson['id'] ?>)" class="red" title="Delete">
                            <i class="ace-icon fa fa-times bigger-130"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </td>
        </tr>
<?php endforeach;
} ?>