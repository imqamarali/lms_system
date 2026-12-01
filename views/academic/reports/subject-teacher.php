<div class="widget-box">
    <div class="widget-header widget-header-blue widget-header-flat">
        <h4 class="widget-title">
            <i class="ace-icon fa fa-link"></i>
            Subject-Teacher Assignment Report
        </h4>
        <div class="widget-toolbar">
            <button class="btn btn-xs btn-success" onclick="window.print()">
                <i class="ace-icon fa fa-print"></i>
                Print
            </button>
        </div>
    </div>

    <div class="widget-body">
        <div class="widget-main no-padding">
            <table class="table table-striped table-bordered table-hover">
                <thead>
                    <tr style="background: #478FCA; color: white;">
                        <th><i class="fa fa-hashtag"></i> #</th>
                        <th><i class="fa fa-book"></i> Subject Name</th>
                        <th><i class="fa fa-code"></i> Subject Code</th>
                        <th><i class="fa fa-users"></i> Assigned Teachers</th>
                        <th><i class="fa fa-user"></i> Teacher Count</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($assignments)): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted">
                                <i class="fa fa-info-circle"></i> No subject-teacher assignments found
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($assignments as $index => $assignment): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($assignment['subject_name']) ?></strong>
                                </td>
                                <td>
                                    <?= htmlspecialchars($assignment['subject_code'] ?? '-') ?>
                                </td>
                                <td>
                                    <?php if ($assignment['teachers']): ?>
                                        <?= htmlspecialchars($assignment['teachers']) ?>
                                    <?php else: ?>
                                        <span class="text-muted">No teachers assigned</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <span class="label <?= $assignment['teacher_count'] > 0 ? 'label-success' : 'label-default' ?>">
                                        <?= $assignment['teacher_count'] ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>

            <div style="padding: 15px; background: #f8f9fa; border-top: 2px solid #ddd;">
                <strong>Report Generated:</strong> <?= date('F d, Y h:i A') ?> |
                <strong>Total Subjects:</strong> <?= count($assignments) ?>
            </div>
        </div>
    </div>
</div>