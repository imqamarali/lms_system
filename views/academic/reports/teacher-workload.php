<div class="widget-box">
    <div class="widget-header widget-header-blue widget-header-flat">
        <h4 class="widget-title">
            <i class="ace-icon fa fa-briefcase"></i>
            Teacher Workload Report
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
                        <th><i class="fa fa-user"></i> Teacher Name</th>
                        <th><i class="fa fa-envelope"></i> Email</th>
                        <th><i class="fa fa-clock-o"></i> Total Periods</th>
                        <th><i class="fa fa-building"></i> Classes</th>
                        <th><i class="fa fa-book"></i> Subjects</th>
                        <th><i class="fa fa-list"></i> Teaching Classes</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($workload)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                <i class="fa fa-info-circle"></i> No teacher workload data found
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($workload as $index => $teacher): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($teacher['teacher_name']) ?></strong>
                                </td>
                                <td>
                                    <small><?= htmlspecialchars($teacher['email'] ?? '-') ?></small>
                                </td>
                                <td class="text-center">
                                    <span class="label label-primary" style="font-size: 12px;">
                                        <?= $teacher['total_periods'] ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <?= $teacher['classes_teaching'] ?>
                                </td>
                                <td class="text-center">
                                    <?= $teacher['subjects_teaching'] ?>
                                </td>
                                <td>
                                    <small><?= htmlspecialchars($teacher['class_names'] ?? '-') ?></small>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
                <tfoot>
                    <tr style="background: #EFF3F8; font-weight: bold;">
                        <td colspan="3" class="text-right">Totals:</td>
                        <td class="text-center">
                            <?= array_sum(array_column($workload, 'total_periods')) ?>
                        </td>
                        <td colspan="3"></td>
                    </tr>
                </tfoot>
            </table>

            <div style="padding: 15px; background: #f8f9fa; border-top: 2px solid #ddd;">
                <strong>Report Generated:</strong> <?= date('F d, Y h:i A') ?> |
                <strong>Total Teachers:</strong> <?= count($workload) ?>
            </div>
        </div>
    </div>
</div>