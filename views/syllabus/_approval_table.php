<?php

use yii\helpers\Html;

$index = 1;
if (count($pendingLessons) < 1) { ?>
<tr class="odd">
    <td valign="top" colspan="8" class="dataTables_empty">
        <div style="padding: 40px; text-align: center;">
            <i class="fa fa-check-circle fa-3x" style="color: #ddd;"></i><br><br>
            No pending approvals. All lesson plans are up to date!
        </div>
    </td>
</tr>
<?php } else {
    foreach ($pendingLessons as $lesson): ?>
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
    <td><?= Html::encode($lesson['created_by_name'] ?? 'N/A') ?></td>
    <td><?= date('M d, Y', strtotime($lesson['created_at'])) ?></td>
    <td>
        <div class="hidden-sm hidden-xs action-buttons">
            <a href="javascript:void(0);" onclick="reviewLesson(<?= $lesson['id'] ?>)" class="blue" title="Review">
                <i class="ace-icon fa fa-eye bigger-110"></i>
            </a>
            <a href="javascript:void(0);" onclick="approveLesson(<?= $lesson['id'] ?>)" class="green" title="Approve">
                <i class="ace-icon fa fa-check bigger-110"></i>
            </a>
            <a href="javascript:void(0);" onclick="rejectLesson(<?= $lesson['id'] ?>)" class="red" title="Reject">
                <i class="ace-icon fa fa-times bigger-130"></i>
            </a>
        </div>
    </td>
</tr>
<?php endforeach;
} ?>