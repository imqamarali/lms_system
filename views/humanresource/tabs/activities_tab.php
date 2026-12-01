<div id="activities" class="tab-pane fade in <?php echo $selected == 'activities' ? 'active' : '' ?>">
    <div class="widget-box transparent">
        <div class="widget-header widget-header-small">
            <h4 class="widget-title blue smaller">
                <i class="ace-icon fa fa-rss orange"></i>
                Recent Activities
            </h4>
            <div class="widget-toolbar action-buttons">
                <a href="#" data-action="reload">
                    <i class="ace-icon fa fa-refresh blue"></i>
                </a>
            </div>
        </div>

        <div class="widget-body">
            <div class="widget-main padding-8">
                <div id="profile-feed-1" class="profile-feed">
                    <?php
                    $activities = $staff['disabled_staffs'];
                    if (!empty($activities)) {
                        foreach ($activities as $activity) {
                    ?>
                            <div class="profile-activity clearfix">
                                <div>
                                    <i class="ace-icon fa fa-wrench icon-animated-wrench bigger-150"></i>
                                    <span class="user">
                                        Disabled Reason: <?php echo htmlspecialchars($activity['disable_reason']); ?>
                                    </span>
                                    <p>Comments: <?php echo htmlspecialchars($activity['comments']); ?></p>
                                    <div class="time">
                                        <i class="ace-icon fa fa-clock-o bigger-110"></i>
                                        Disabled on: <?php echo htmlspecialchars($activity['dated']); ?>
                                    </div>
                                    <?php if (!empty($activity['active_time'])) { ?>
                                        <div class="time">
                                            <i class="ace-icon fa fa-unlock green"></i>
                                            Re-enabled on: <?php echo htmlspecialchars($activity['active_time']); ?>
                                        </div>
                                        <p>Re-enable Comments: <?php echo htmlspecialchars($activity['active_comments']); ?></p>
                                    <?php } ?>
                                </div>
                            </div>
                    <?php
                        }
                    } else {
                        echo "<p>No recent activities found.</p>";
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>