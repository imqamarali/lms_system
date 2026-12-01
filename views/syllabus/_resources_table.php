<?php

use yii\helpers\Html;

$index = 1;
if (count($resources) < 1) { ?>
    <tr class="odd">
        <td valign="top" colspan="9" class="dataTables_empty">
            <div style="padding: 40px; text-align: center;">
                <i class="fa fa-folder-open-o fa-3x" style="color: #ddd;"></i><br><br>
                No resources found. Upload learning materials to get started.
            </div>
        </td>
    </tr>
    <?php } else {
    foreach ($resources as $resource): ?>
        <tr>
            <td class="center"><?= $index++ ?></td>
            <td>
                <?php
                $icon = 'file';
                if ($resource['resource_type'] === 'video') $icon = 'video-camera';
                elseif ($resource['resource_type'] === 'document') $icon = 'file-pdf-o';
                elseif ($resource['resource_type'] === 'audio') $icon = 'music';
                elseif ($resource['resource_type'] === 'image') $icon = 'image';
                elseif ($resource['resource_type'] === 'link') $icon = 'link';
                ?>
                <i class="fa fa-<?= $icon ?> blue"></i>
                <strong><?= Html::encode($resource['resource_name']) ?></strong>
                <?php if (!empty($resource['description'])): ?>
                    <br><small class="text-muted"><?= Html::encode($resource['description']) ?></small>
                <?php endif; ?>
            </td>
            <td>
                <span class="label label-info"><?= ucfirst($resource['resource_type']) ?></span>
            </td>
            <td><?= Html::encode($resource['topic_name'] ?? 'N/A') ?></td>
            <td><?= Html::encode($resource['class_name'] ?? 'N/A') ?></td>
            <td><?= Html::encode($resource['subject_name'] ?? 'N/A') ?></td>
            <td>
                <?php if ($resource['file_size']): ?>
                    <?= number_format($resource['file_size'] / 1024, 2) ?> KB
                <?php elseif ($resource['external_link']): ?>
                    <span class="label label-default">External Link</span>
                <?php else: ?>
                    <span class="text-muted">-</span>
                <?php endif; ?>
            </td>
            <td><?= date('M d, Y', strtotime($resource['created_at'])) ?></td>
            <td>
                <div class="hidden-sm hidden-xs action-buttons">
                    <?php if ($resource['file_path']): ?>
                        <a href="javascript:void(0);" onclick="downloadResource(<?= $resource['id'] ?>)" class="blue"
                            title="Download">
                            <i class="ace-icon fa fa-download bigger-110"></i>
                        </a>
                    <?php elseif ($resource['external_link']): ?>
                        <a href="<?= Html::encode($resource['external_link']) ?>" target="_blank" class="blue" title="Open Link">
                            <i class="ace-icon fa fa-external-link bigger-110"></i>
                        </a>
                    <?php endif; ?>
                    <?php if ($can['can_delete']): ?>
                        <a href="javascript:void(0);" onclick="deleteResource(<?= $resource['id'] ?>)" class="red" title="Delete">
                            <i class="ace-icon fa fa-times bigger-130"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </td>
        </tr>
<?php endforeach;
} ?>