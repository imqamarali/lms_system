<div class="widget-box">
    <div class="widget-header widget-header-blue widget-header-flat">
        <h4 class="widget-title">
            <i class="ace-icon fa fa-book"></i>
            Subjects List Report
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
                        <th><i class="fa fa-calendar"></i> Timetable Entries</th>
                        <th><i class="fa fa-info-circle"></i> Description</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($subjects)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                <i class="fa fa-info-circle"></i> No subjects found
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($subjects as $index => $subject): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($subject['subject_name']) ?></strong>
                                </td>
                                <td>
                                    <?= htmlspecialchars($subject['subject_code'] ?? '-') ?>
                                </td>
                                <td>
                                    <?php if (!empty($subject['assigned_teachers'])): ?>
                                        <?php foreach ($subject['assigned_teachers'] as $teacher): ?>
                                            <span class="label label-info" style="margin: 2px;">
                                                <?= htmlspecialchars($teacher['teacher_name']) ?>
                                            </span>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <span class="text-muted">No teachers assigned</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <span class="label label-success"><?= $subject['timetable_count'] ?></span>
                                </td>
                                <td>
                                    <small><?= htmlspecialchars($subject['description'] ?: '-') ?></small>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>

            <div style="padding: 15px; background: #f8f9fa; border-top: 2px solid #ddd;">
                <strong>Report Generated:</strong> <?= date('F d, Y h:i A') ?> |
                <strong>Total Subjects:</strong> <?= count($subjects) ?>
            </div>
        </div>
    </div>
</div>