<div class="widget-box">
    <div class="widget-header widget-header-blue widget-header-flat">
        <h4 class="widget-title">
            <i class="ace-icon fa fa-building"></i>
            Classes Summary Report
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
                        <th><i class="fa fa-building"></i> Class Name</th>
                        <th><i class="fa fa-code"></i> Class Code</th>
                        <th><i class="fa fa-th"></i> Sections</th>
                        <th><i class="fa fa-users"></i> Students</th>
                        <th><i class="fa fa-chair"></i> Total Seats</th>
                        <th><i class="fa fa-percent"></i> Utilization</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($classes)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                <i class="fa fa-info-circle"></i> No classes found
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($classes as $index => $class):
                            $utilization = $class['total_seats'] > 0 ? round(($class['student_count'] / $class['total_seats']) * 100, 1) : 0;
                            $utilizationColor = $utilization >= 80 ? '#e74c3c' : ($utilization >= 60 ? '#f39c12' : '#87B87F');
                        ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($class['class_name']) ?></strong>
                                </td>
                                <td>
                                    <?= htmlspecialchars($class['class_code'] ?? '-') ?>
                                </td>
                                <td class="text-center">
                                    <span class="label label-info"><?= $class['section_count'] ?></span>
                                </td>
                                <td class="text-center">
                                    <strong><?= $class['student_count'] ?></strong>
                                </td>
                                <td class="text-center">
                                    <?= $class['total_seats'] ?: '-' ?>
                                </td>
                                <td class="text-center">
                                    <?php if ($class['total_seats']): ?>
                                        <span style="color: <?= $utilizationColor ?>; font-weight: bold;">
                                            <?= $utilization ?>%
                                        </span>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>

            <div style="padding: 15px; background: #f8f9fa; border-top: 2px solid #ddd;">
                <strong>Report Generated:</strong> <?= date('F d, Y h:i A') ?>
            </div>
        </div>
    </div>
</div>