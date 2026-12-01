<?php
$statusColors = [
    'pending' => 'info',
    'processing' => 'warning',
    'completed' => 'success',
    'failed' => 'danger'
];

$typeIcons = [
    'students' => 'users',
    'staff' => 'user-tie',
    'classes' => 'building',
    'sections' => 'th'
];
?>

<table class="table table-striped table-bordered table-hover">
    <thead>
        <tr>
            <th>#</th>
            <th>Type</th>
            <th>Filename</th>
            <th>Records</th>
            <th>Status</th>
            <th>Uploaded By</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($imports)): ?>
            <tr>
                <td colspan="8" class="text-center">No import history found</td>
            </tr>
        <?php else: ?>
            <?php foreach ($imports as $index => $import): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td>
                        <i class="ace-icon fa fa-<?= $typeIcons[$import['import_type']] ?? 'file' ?>"></i>
                        <strong><?= ucfirst($import['import_type']) ?></strong>
                    </td>
                    <td>
                        <?php if (!empty($import['file_path'])): ?>
                            <i class="ace-icon fa fa-file-archive-o blue" title="File saved"></i>
                        <?php endif; ?>
                        <span
                            style="font-size: 11px; font-family: monospace;"><?= htmlspecialchars($import['filename']) ?></span>
                    </td>
                    <td>
                        <span class="label label-info"><?= $import['total_records'] ?></span>
                        <?php if ($import['status'] === 'completed'): ?>
                            <br><small style="color: #87B87F;"><i class="fa fa-check"></i>
                                <?= $import['records_imported'] ?></small>
                            <?php if ($import['records_failed'] > 0): ?>
                                <small style="color: #d15b47;"> <i class="fa fa-times"></i> <?= $import['records_failed'] ?></small>
                            <?php endif; ?>
                        <?php endif; ?>
                    </td>
                    <td>
                        <span class="label label-<?= $statusColors[$import['status']] ?? 'default' ?>">
                            <?= strtoupper($import['status']) ?>
                        </span>
                    </td>
                    <td><?= htmlspecialchars($import['uploaded_by_name'] ?? 'Unknown') ?></td>
                    <td>
                        <small><?= date('M d, Y', strtotime($import['created_at'])) ?></small>
                        <br><small style="color: #999;"><?= date('h:i A', strtotime($import['created_at'])) ?></small>
                    </td>
                    <td style="text-align: center; white-space: nowrap;">
                        <?php if (!empty($import['file_path'])): ?>
                            <a href="index.php?r=imports/download-file&id=<?= $import['id'] ?>" class="btn btn-xs btn-info"
                                title="Download Import File" style="margin-right: 5px;">
                                <i class="ace-icon fa fa-download"></i>
                            </a>
                        <?php endif; ?>

                        <?php if ($import['error_log']): ?>
                            <a href="javascript:void(0)"
                                onclick="viewErrors(<?= htmlspecialchars(json_encode($import['error_log'])) ?>)"
                                class="btn btn-xs btn-danger" title="View Errors">
                                <i class="ace-icon fa fa-exclamation-triangle"></i>
                            </a>
                        <?php endif; ?>

                        <?php if (empty($import['file_path']) && empty($import['error_log'])): ?>
                            <span style="color: #999;">-</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<script>
    function viewErrors(errorLog) {
        let errors = [];
        try {
            errors = JSON.parse(errorLog);
        } catch (e) {
            errors = [errorLog];
        }

        let html = '<div style="text-align: left; max-height: 400px; overflow-y: auto;">';
        html += '<ul style="margin: 0; padding-left: 20px;">';

        if (Array.isArray(errors)) {
            errors.forEach(error => {
                html += `<li style="margin-bottom: 5px; font-size: 12px;">${error}</li>`;
            });
        } else if (typeof errors === 'object') {
            Object.values(errors).forEach(error => {
                html += `<li style="margin-bottom: 5px; font-size: 12px;">${error}</li>`;
            });
        }

        html += '</ul></div>';

        Swal.fire({
            title: '<i class="fa fa-exclamation-triangle"></i> Import Errors',
            html: html,
            width: '600px',
            confirmButtonText: 'Close'
        });
    }
</script>