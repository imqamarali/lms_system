<div class="widget-box">
    <div class="widget-header widget-header-blue widget-header-flat">
        <h4 class="widget-title">
            <i class="ace-icon fa fa-clock-o"></i>
            Period Utilization Report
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
                        <th><i class="fa fa-hashtag"></i> Order</th>
                        <th><i class="fa fa-clock-o"></i> Period Name</th>
                        <th><i class="fa fa-calendar"></i> Time Slot</th>
                        <th><i class="fa fa-check-square"></i> Total Assignments</th>
                        <th><i class="fa fa-building"></i> Classes Using</th>
                        <th><i class="fa fa-users"></i> Teachers Involved</th>
                        <th><i class="fa fa-percent"></i> Utilization</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($utilization)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                <i class="fa fa-info-circle"></i> No period utilization data found
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($utilization as $period):
                            $utilizationPercent = $period['classes_using'] > 0 ? round(($period['total_assignments'] / ($period['classes_using'] * 7)) * 100, 1) : 0;
                            $utilizationColor = $utilizationPercent >= 70 ? '#87B87F' : ($utilizationPercent >= 40 ? '#f39c12' : '#e74c3c');
                        ?>
                            <tr>
                                <td class="text-center">
                                    <span class="label label-primary"><?= $period['period_order'] ?></span>
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars($period['period_name']) ?></strong>
                                </td>
                                <td>
                                    <?= substr($period['start_time'], 0, 5) ?> - <?= substr($period['end_time'], 0, 5) ?>
                                </td>
                                <td class="text-center">
                                    <?= $period['total_assignments'] ?>
                                </td>
                                <td class="text-center">
                                    <?= $period['classes_using'] ?>
                                </td>
                                <td class="text-center">
                                    <?= $period['teachers_involved'] ?>
                                </td>
                                <td class="text-center">
                                    <span style="color: <?= $utilizationColor ?>; font-weight: bold;">
                                        <?= $utilizationPercent ?>%
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>

            <div style="padding: 15px; background: #f8f9fa; border-top: 2px solid #ddd;">
                <strong>Report Generated:</strong> <?= date('F d, Y h:i A') ?> |
                <strong>Total Periods:</strong> <?= count($utilization) ?>
            </div>
        </div>
    </div>
</div>