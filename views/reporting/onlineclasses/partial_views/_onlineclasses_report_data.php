<?php if (empty($meetings)): ?>
<tr style="text-align:center">
    <td colspan="11"><?= include('nothingfound.php') ?></td>
</tr>
<?php else: ?>
<?php $index = ($currentPage - 1) * $perPage + 1; ?>
<?php foreach ($meetings as $meeting): ?>
<?php
        // Format dates
        $startDate = date('M d, Y', strtotime($meeting['start_datetime']));
        $startTime = date('h:i A', strtotime($meeting['start_datetime']));
        $endTime = date('h:i A', strtotime($meeting['end_datetime']));

        // Status badge
        $statusBadges = [
            'scheduled' => '<span class="label label-info"><i class="fa fa-clock-o"></i> Scheduled</span>',
            'ongoing' => '<span class="label label-success"><i class="fa fa-play-circle"></i> Ongoing</span>',
            'completed' => '<span class="label label-primary"><i class="fa fa-check-circle"></i> Completed</span>',
            'ended' => '<span class="label label-primary"><i class="fa fa-check-circle"></i> Ended</span>',
            'cancelled' => '<span class="label label-danger"><i class="fa fa-times-circle"></i> Cancelled</span>',
        ];

        // Type badge
        $typeBadges = [
            'single' => '<span class="label label-default">Single</span>',
            'daily' => '<span class="label label-warning">Daily</span>',
            'weekly' => '<span class="label label-warning">Weekly</span>',
        ];
        ?>
<tr>
    <td class="center"><?= $index++ ?></td>
    <td>
        <strong><?= htmlspecialchars($meeting['title']) ?></strong>
    </td>
    <td>
        <code style="background: #f5f5f5; padding: 3px 6px; border-radius: 3px; font-size: 11px;">
                    <?= htmlspecialchars($meeting['room_code']) ?>
                </code>
    </td>
    <td>
        <div><i class="fa fa-calendar"></i> <?= $startDate ?></div>
        <div><i class="fa fa-clock-o"></i> <?= $startTime ?> - <?= $endTime ?></div>
    </td>
    <td>
        <span class="badge" style="background: #667eea; color: white;">
            <?= $meeting['duration_minutes'] ?> min
        </span>
    </td>
    <td>
        <div><strong><?= htmlspecialchars($meeting['host_name']) ?></strong></div>
        <div><small class="text-muted"><?= htmlspecialchars($meeting['host_email']) ?></small></div>
    </td>
    <td class="center">
        <span class="badge" style="background: #5bc0de; color: white; font-size: 12px; padding: 4px 8px;">
            <?= $meeting['participant_count'] ?>
        </span>
    </td>
    <td class="center">
        <?php if ($meeting['recordings_count'] > 0): ?>
        <a href="index.php?r=onlineclass/recordings&meeting_id=<?= $meeting['id'] ?>" class="badge"
            style="background: #d9534f; color: white; font-size: 12px; padding: 4px 8px; text-decoration: none;">
            <?= $meeting['recordings_count'] ?>
        </a>
        <?php else: ?>
        <span class="badge" style="background: #ccc; color: white; font-size: 12px; padding: 4px 8px;">0</span>
        <?php endif; ?>
    </td>
    <td><?= $statusBadges[$meeting['status']] ?? $meeting['status'] ?></td>
    <td><?= $typeBadges[$meeting['meeting_type']] ?? $meeting['meeting_type'] ?></td>
    <td class="center">
        <div class="btn-group">
            <button type="button" class="btn btn-xs btn-info dropdown-toggle" data-toggle="dropdown">
                <i class="fa fa-cog"></i> <i class="fa fa-caret-down"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-right">
                <li>
                    <a href="javascript:void(0);" onclick="viewMeetingDetails('<?= $meeting['id'] ?>')">
                        <i class="fa fa-eye"></i> View Details
                    </a>
                </li>
                <?php if ($meeting['recordings_count'] > 0): ?>
                <li>
                    <a href="javascript:void(0);" onclick="viewRecordings('<?= $meeting['id'] ?>')">
                        <i class="fa fa-film"></i> View Recordings
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($meeting['status'] == 'scheduled' || $meeting['status'] == 'ongoing'): ?>
                <li>
                    <a href="javascript:void(0);" onclick="joinMeeting('<?= $meeting['id'] ?>')">
                        <i class="fa fa-sign-in"></i> Join Meeting
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </div>
    </td>
</tr>
<?php endforeach; ?>

<!-- Pagination controls -->
<tr>
    <td colspan="11">
        <div>
            <ul class="pagination">
                <!-- "Previous" Button -->
                <?php if ($currentPage > 1): ?>
                <li>
                    <a href="javascript:void(0)" onclick="loadPage(1)">
                        <i class="ace-icon fa fa-angle-double-left"></i>
                    </a>
                </li>
                <li>
                    <a href="javascript:void(0)" onclick="loadPage(<?= $currentPage - 1 ?>)">
                        <i class="ace-icon fa fa-angle-left"></i>
                    </a>
                </li>
                <?php else: ?>
                <li class="disabled">
                    <a href="#">
                        <i class="ace-icon fa fa-angle-double-left"></i>
                    </a>
                </li>
                <li class="disabled">
                    <a href="#">
                        <i class="ace-icon fa fa-angle-left"></i>
                    </a>
                </li>
                <?php endif; ?>

                <!-- Page Numbers -->
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="<?= $i == $currentPage ? 'active' : '' ?>">
                    <a href="javascript:void(0)" onclick="loadPage(<?= $i ?>)">
                        <?= $i ?>
                    </a>
                </li>
                <?php endfor; ?>

                <!-- "Next" Button -->
                <?php if ($currentPage < $totalPages): ?>
                <li>
                    <a href="javascript:void(0)" onclick="loadPage(<?= $currentPage + 1 ?>)">
                        <i class="ace-icon fa fa-angle-right"></i>
                    </a>
                </li>
                <li>
                    <a href="javascript:void(0)" onclick="loadPage(<?= $totalPages ?>)">
                        <i class="ace-icon fa fa-angle-double-right"></i>
                    </a>
                </li>
                <?php else: ?>
                <li class="disabled">
                    <a href="#">
                        <i class="ace-icon fa fa-angle-right"></i>
                    </a>
                </li>
                <li class="disabled">
                    <a href="#">
                        <i class="ace-icon fa fa-angle-double-right"></i>
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </div>
    </td>

</tr>
<?php endif; ?>