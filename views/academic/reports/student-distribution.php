<div class="widget-box">
    <div class="widget-header widget-header-blue widget-header-flat">
        <h4 class="widget-title">
            <i class="ace-icon fa fa-pie-chart"></i>
            Student Distribution Report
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
                        <th><i class="fa fa-building"></i> Class</th>
                        <th><i class="fa fa-th"></i> Section</th>
                        <th><i class="fa fa-users"></i> Students</th>
                        <th><i class="fa fa-chair"></i> Capacity</th>
                        <th><i class="fa fa-percent"></i> Utilization</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($distribution)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                <i class="fa fa-info-circle"></i> No student distribution data found
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($distribution as $index => $item):
                            $utilization = $item['total_seats'] > 0 ? round(($item['student_count'] / $item['total_seats']) * 100, 1) : 0;
                            $utilizationColor = $utilization >= 80 ? '#e74c3c' : ($utilization >= 60 ? '#f39c12' : '#87B87F');
                        ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($item['class_name']) ?></strong>
                                    <?php if ($item['class_code']): ?>
                                        <small class="text-muted">(<?= htmlspecialchars($item['class_code']) ?>)</small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($item['section_name']): ?>
                                        <span class="label label-success">
                                            <?= htmlspecialchars($item['section_name']) ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">All Sections</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <strong style="font-size: 14px;"><?= $item['student_count'] ?></strong>
                                </td>
                                <td class="text-center">
                                    <?= $item['total_seats'] ?: '-' ?>
                                </td>
                                <td class="text-center">
                                    <?php if ($item['total_seats']): ?>
                                        <div class="progress" style="margin: 0;">
                                            <div class="progress-bar" role="progressbar"
                                                style="width: <?= $utilization ?>%; background-color: <?= $utilizationColor ?>;">
                                                <?= $utilization ?>%
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
                <tfoot>
                    <tr style="background: #EFF3F8; font-weight: bold;">
                        <td colspan="3" class="text-right">Total:</td>
                        <td class="text-center">
                            <?= array_sum(array_column($distribution, 'student_count')) ?>
                        </td>
                        <td class="text-center">
                            <?= array_sum(array_column($distribution, 'total_seats')) ?>
                        </td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>

            <div style="padding: 15px; background: #f8f9fa; border-top: 2px solid #ddd;">
                <strong>Report Generated:</strong> <?= date('F d, Y h:i A') ?>
            </div>
        </div>
    </div>
</div>