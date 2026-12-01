<?php
$dayNames = ['', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
$todayName = $dayNames[$today] ?? 'Today';
?>

<div class="widget-box">
    <div class="widget-header widget-header-blue widget-header-flat">
        <h4 class="widget-title">
            <i class="ace-icon fa fa-calendar-check-o"></i>
            Today's Schedule Report - <?= $todayName ?>, <?= date('F d, Y') ?>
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
                        <th><i class="fa fa-clock-o"></i> Period</th>
                        <th><i class="fa fa-calendar"></i> Time</th>
                        <th><i class="fa fa-building"></i> Class</th>
                        <th><i class="fa fa-th"></i> Section</th>
                        <th><i class="fa fa-book"></i> Subject</th>
                        <th><i class="fa fa-user"></i> Teacher</th>
                        <th><i class="fa fa-map-marker"></i> Room</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($schedule)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                <i class="fa fa-info-circle"></i> No classes scheduled for today
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($schedule as $entry): ?>
                            <tr>
                                <td>
                                    <strong><?= htmlspecialchars($entry['period_name']) ?></strong>
                                </td>
                                <td>
                                    <?= substr($entry['start_time'], 0, 5) ?> - <?= substr($entry['end_time'], 0, 5) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($entry['class_name']) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($entry['section_name'] ?: 'All Sections') ?>
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars($entry['subject_name']) ?></strong>
                                </td>
                                <td>
                                    <?= htmlspecialchars($entry['teacher_name']) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($entry['room_number'] ?: '-') ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>

            <div style="padding: 15px; background: #f8f9fa; border-top: 2px solid #ddd;">
                <strong>Report Generated:</strong> <?= date('F d, Y h:i A') ?> |
                <strong>Total Classes Today:</strong> <?= count($schedule) ?>
            </div>
        </div>
    </div>
</div>