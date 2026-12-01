<div class="widget-box">
    <div class="widget-header widget-header-blue widget-header-flat">
        <h4 class="widget-title">
            <i class="ace-icon fa fa-building-o"></i>
            Classes & Sections Report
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
                        <th><i class="fa fa-th"></i> Section Name</th>
                        <th><i class="fa fa-users"></i> Total Students</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data)): ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted">
                            <i class="fa fa-info-circle"></i> No class-section data found
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php
                        $currentClass = null;
                        $index = 0;
                        foreach ($data as $item):
                            $index++;
                        ?>
                    <tr>
                        <td><?= $index ?></td>
                        <td>
                            <strong><?= htmlspecialchars($item['class_name']) ?></strong>
                        </td>
                        <td>
                            <?= htmlspecialchars($item['class_code'] ?? '-') ?>
                        </td>
                        <td>
                            <?php if ($item['section_name']): ?>
                            <span class="label label-info">
                                <?= htmlspecialchars($item['section_name']) ?>
                            </span>
                            <?php else: ?>
                            <span class="text-muted">No Section</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <strong><?= $item['student_count'] ?></strong>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>

            <div style="padding: 15px; background: #f8f9fa; border-top: 2px solid #ddd;">
                <strong>Report Generated:</strong> <?= date('F d, Y h:i A') ?> |
                <strong>Total Entries:</strong> <?= count($data) ?>
            </div>
        </div>
    </div>
</div>