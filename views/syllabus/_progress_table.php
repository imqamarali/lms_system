<?php

use yii\helpers\Html;

$index = 1;
if (count($lessonProgress) < 1) { ?>
    <tr class="odd">
        <td valign="top" colspan="10" class="dataTables_empty">
            <div style="padding: 40px; text-align: center;">
                <i class="fa fa-line-chart fa-3x" style="color: #ddd;"></i><br><br>
                No approved lessons to track yet.
            </div>
        </td>
    </tr>
    <?php } else {
    foreach ($lessonProgress as $lesson): ?>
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
                <?php if (!empty($lesson['actual_date'])): ?>
                    <?= date('M d, Y', strtotime($lesson['actual_date'])) ?>
                <?php else: ?>
                    <span class="text-muted">-</span>
                <?php endif; ?>
            </td>
            <td>
                <?php
                $status = $lesson['completion_status'] ?? 'not_started';
                $labelClass = 'default';
                if ($status === 'completed') $labelClass = 'success';
                elseif ($status === 'in_progress') $labelClass = 'info';
                elseif ($status === 'postponed') $labelClass = 'warning';
                ?>
                <span class="label label-<?= $labelClass ?>">
                    <?= ucfirst(str_replace('_', ' ', $status)) ?>
                </span>
            </td>
            <td>
                <?php $percentage = $lesson['completion_percentage'] ?? 0; ?>
                <div class="progress" style="margin-bottom: 0; min-width: 80px;">
                    <div class="progress-bar progress-bar-<?= $percentage >= 75 ? 'success' : ($percentage >= 50 ? 'info' : 'warning') ?>"
                        style="width: <?= $percentage ?>%">
                        <?= $percentage ?>%
                    </div>
                </div>
            </td>
            <td>
                <?php if ($lesson['students_present'] && $lesson['students_total']): ?>
                    <?= $lesson['students_present'] ?>/<?= $lesson['students_total'] ?>
                    (<?= round(($lesson['students_present'] / $lesson['students_total']) * 100) ?>%)
                <?php else: ?>
                    <span class="text-muted">-</span>
                <?php endif; ?>
            </td>
            <td>
                <div class="hidden-sm hidden-xs action-buttons">
                    <a href="javascript:void(0);"
                        onclick="updateProgress(<?= $lesson['id'] ?>, <?= htmlspecialchars(json_encode($lesson)) ?>)"
                        class="green" title="Update Progress">
                        <i class="ace-icon fa fa-edit bigger-110"></i>
                    </a>
                </div>
            </td>
        </tr>
<?php endforeach;
} ?>