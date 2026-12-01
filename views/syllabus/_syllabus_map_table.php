<?php

use yii\helpers\Html;

$index = 1;
if (count($mappings) < 1) { ?>
<tr class="odd">
    <td valign="top" colspan="8" class="dataTables_empty">
        <div style="padding: 40px; text-align: center;">
            <i class="fa fa-sitemap fa-3x" style="color: #ddd;"></i><br><br>
            No syllabus mappings found. Click "Add Topic Mapping" to start.
        </div>
    </td>
</tr>
<?php } else {
    foreach ($mappings as $map): ?>
<tr>
    <td class="center"><?= $index++ ?></td>
    <td><?= Html::encode($map['class_name'] ?? 'N/A') ?></td>
    <td><?= Html::encode($map['subject_name'] ?? 'N/A') ?></td>
    <td>
        <?php if ($map['chapter_number']): ?>
        <strong>Ch <?= $map['chapter_number'] ?>:</strong>
        <?php endif; ?>
        <?= Html::encode($map['chapter_name']) ?>
    </td>
    <td><strong><?= Html::encode($map['topic_name']) ?></strong></td>
    <td>
        <?php if ($map['estimated_hours']): ?>
        <?= number_format($map['estimated_hours'], 1) ?> hrs
        <?php else: ?>
        <span class="text-muted">-</span>
        <?php endif; ?>
    </td>
    <td>
        <?php if ($map['start_month'] && $map['end_month']): ?>
        <?= date('M', mktime(0, 0, 0, $map['start_month'], 1)) ?> -
        <?= date('M', mktime(0, 0, 0, $map['end_month'], 1)) ?>
        <?php else: ?>
        <span class="text-muted">-</span>
        <?php endif; ?>
    </td>
    <td>
        <div class="hidden-sm hidden-xs action-buttons">
            <a href="javascript:void(0);" onclick="viewMapping(<?= $map['id'] ?>)" class="blue" title="View Details">
                <i class="ace-icon fa fa-eye bigger-110"></i>
            </a>
            <a href="javascript:void(0);" onclick="editMapping(<?= $map['id'] ?>)" class="green" title="Edit">
                <i class="ace-icon fa fa-pencil-square-o bigger-110"></i>
            </a>
            <?php if ($can['can_delete']): ?>
            <a href="javascript:void(0);" onclick="deleteMapping(<?= $map['id'] ?>)" class="red" title="Delete">
                <i class="ace-icon fa fa-times bigger-130"></i>
            </a>
            <?php endif; ?>
        </div>
    </td>
</tr>
<?php endforeach;
} ?>