<?php
// Generate room code if not editing existing meeting
if (!isset($meeting)) {
    $roomCode = Yii::$app->security->generateRandomString(6);
    $meeting = ['room_code' => $roomCode];
}

$classes_list = [];
$classes = Yii::$app->db->createCommand(
    "SELECT DISTINCT class_id as id, classes.class_name  
    FROM students 
    LEFT JOIN classes ON (students.class_id = classes.id) 
    ORDER BY students.class_id ASC;"
)->queryAll();

foreach ($classes as &$class) {
    $class_id = $class['id'];
    $sections = Yii::$app->db->createCommand(
        "SELECT DISTINCT section_id as id, sections.section_name
        FROM students 
        LEFT JOIN sections ON (students.section_id = sections.id)
        WHERE students.class_id = :class_id 
        ORDER BY students.section_id ASC"
    )
        ->bindValue(':class_id', $class_id)
        ->queryAll();
    $classes_list[] = [
        'id' => $class_id,
        'class_name' => $class['class_name'],
        'sections' => $sections
    ];
}
?>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li><i class="ace-icon fa fa-home home-icon"></i> <a href="index.php">Online Classes</a></li>
                <li>Scheduled Meetings</li>
                <li class="active"><?= isset($meeting['id']) ? 'Edit Meeting' : 'New Meeting' ?></li>
            </ul>
        </div>

        <div class="page-content">
            <div class="widget-box">
                <div class="widget-header" style="padding: 10px 15px;">
                    <h4 class="widget-title lighter smaller" style="margin: 0;">
                        <?= isset($meeting['id']) ? 'Edit Meeting' : 'New Meeting' ?>
                    </h4>
                    <div class="widget-toolbar" style="padding: 8px 10px; margin:0px; display: flex; gap: 5px;">
                        <button type="button" data-toggle="modal" data-target="#memberModal" data-role="1"
                            class="btn btn-danger btn-sm member-modal-btn" style="flex: 1;">
                            <i class="fa fa-shield"></i> Admins
                        </button>
                        <button type="button" data-toggle="modal" data-target="#memberModal" data-role="3"
                            class="btn btn-primary btn-sm member-modal-btn" style="flex: 1;">
                            <i class="fa fa-graduation-cap"></i> Teachers
                        </button>
                        <button type="button" data-toggle="modal" data-target="#memberModal" data-role="4"
                            class="btn btn-info btn-sm member-modal-btn" style="flex: 1;">
                            <i class="fa fa-user"></i> Students
                        </button>
                    </div>
                </div>

                <div class="widget-body">
                    <div class="widget-main padding-8">
                        <form action="index.php?r=onlineclass/new_meeting" method="post">
                            <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>">
                            <input type="hidden" name="id" value="<?= $meeting['id'] ?? '' ?>">
                            <input type="hidden" name="room_code" id="room_code" value="<?= $meeting['room_code'] ?>"
                                required>

                            <div class="row">
                                <!-- Meeting Details Panel -->
                                <div class="col-sm-4">
                                    <div class="widget-box">
                                        <div class="widget-header">
                                            <h5><i class="fa fa-calendar"></i> Meeting Details</h5>
                                        </div>
                                        <div class="panel-body" style="padding: 15px;">
                                            <!-- Row 1: Room Code and Meeting Title -->
                                            <div class="row">
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="room_code_display"><i class="fa fa-key"></i>
                                                            Room
                                                            Code</label>
                                                        <input type="text" id="room_code_display"
                                                            class="form-control input-sm"
                                                            value="<?= $meeting['room_code'] ?>" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="title"><i class="fa fa-tag"></i> Meeting
                                                            Title</label>
                                                        <input type="text" name="title" id="title"
                                                            class="form-control input-sm"
                                                            placeholder="Enter Meeting Title"
                                                            value="<?= $meeting['title'] ?? '' ?>" required>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Row 2: Host and Status -->
                                            <div class="row">
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="host_id"><i class="fa fa-user"></i> Meeting
                                                            Host</label>
                                                        <select name="host_id" id="host_id"
                                                            class="form-control input-sm" required>
                                                            <option value="">Select Meeting Host</option>
                                                            <?php
                                                            // Get current user as default host
                                                            $currentUserId = Yii::$app->user->id;
                                                            $currentUserName = $_SESSION['user_array']['first_name'] . ' ' . $_SESSION['user_array']['last_name'];
                                                            ?>
                                                            <option value="<?= $currentUserId ?>"
                                                                <?= (!isset($meeting['host_id']) || $meeting['host_id'] == $currentUserId) ? 'selected' : '' ?>>
                                                                <?= htmlspecialchars($currentUserName) ?> (You)
                                                            </option>
                                                            <?php if (isset($availableHosts)): ?>
                                                            <?php foreach ($availableHosts as $host): ?>
                                                            <?php if ($host['id'] != $currentUserId): ?>
                                                            <option value="<?= $host['id'] ?>"
                                                                <?= (isset($meeting['host_id']) && $meeting['host_id'] == $host['id']) ? 'selected' : '' ?>>
                                                                <?= htmlspecialchars($host['name']) ?>
                                                                (<?= htmlspecialchars($host['role_name']) ?>)
                                                            </option>
                                                            <?php endif; ?>
                                                            <?php endforeach; ?>
                                                            <?php endif; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="status"><i class="fa fa-info-circle"></i>
                                                            Status</label>
                                                        <select name="status" id="status" class="form-control input-sm"
                                                            required>
                                                            <option value="scheduled"
                                                                <?= (isset($meeting['status']) && $meeting['status'] === 'scheduled') ? 'selected' : '' ?>>
                                                                Scheduled</option>
                                                            <option value="cancelled"
                                                                <?= (isset($meeting['status']) && $meeting['status'] === 'cancelled') ? 'selected' : '' ?>>
                                                                Cancelled</option>
                                                            <option value="completed"
                                                                <?= (isset($meeting['status']) && $meeting['status'] === 'completed') ? 'selected' : '' ?>>
                                                                Completed</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Row 3: Meeting Type and Auto Start -->
                                            <div class="row">
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="meeting_type"><i class="fa fa-repeat"></i>
                                                            Meeting
                                                            Type</label>
                                                        <select name="meeting_type" id="meeting_type"
                                                            class="form-control input-sm" required>
                                                            <option value="single"
                                                                <?= (isset($meeting['meeting_type']) && $meeting['meeting_type'] === 'single') ? 'selected' : '' ?>>
                                                                Single Meeting</option>
                                                            <option value="daily"
                                                                <?= (isset($meeting['meeting_type']) && $meeting['meeting_type'] === 'daily') ? 'selected' : '' ?>>
                                                                Daily Recurring</option>
                                                            <option value="weekly"
                                                                <?= (isset($meeting['meeting_type']) && $meeting['meeting_type'] === 'weekly') ? 'selected' : '' ?>>
                                                                Weekly Recurring</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="auto_start"><i class="fa fa-play"></i> Auto
                                                            Start</label>
                                                        <select name="auto_start" id="auto_start"
                                                            class="form-control input-sm">
                                                            <option value="0"
                                                                <?= (isset($meeting['auto_start']) && $meeting['auto_start'] == '0') ? 'selected' : '' ?>>
                                                                Manual Start</option>
                                                            <option value="1"
                                                                <?= (isset($meeting['auto_start']) && $meeting['auto_start'] == '1') ? 'selected' : '' ?>>
                                                                Auto Start</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Row 4: Start Time and End Time -->
                                            <div class="row">
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="start_datetime"><i class="fa fa-clock-o"></i>
                                                            Start
                                                            Date/Time</label>
                                                        <input type="datetime-local" name="start_datetime"
                                                            id="start_datetime" class="form-control input-sm"
                                                            value="<?= isset($meeting['start_datetime']) ? date('Y-m-d\TH:i', strtotime($meeting['start_datetime'])) : '' ?>"
                                                            required>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="end_datetime"><i class="fa fa-clock-o"></i> End
                                                            Date/Time</label>
                                                        <input type="datetime-local" name="end_datetime"
                                                            id="end_datetime" class="form-control input-sm"
                                                            value="<?= isset($meeting['end_datetime']) ? date('Y-m-d\TH:i', strtotime($meeting['end_datetime']??"")) : '' ?>"
                                                            required>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Row 5: Recurrence End Date (Full Width) -->
                                            <div class="form-group" id="recurrence_end_div" style="display: none;">
                                                <label for="recurrence_end"><i class="fa fa-calendar-times-o"></i>
                                                    Recurrence End Date</label>
                                                <input type="date" name="recurrence_end" id="recurrence_end"
                                                    class="form-control input-sm"
                                                    value="<?= isset($meeting['recurrence_end']) ? date('Y-m-d', strtotime($meeting['recurrence_end'])) : '' ?>">
                                            </div>

                                            <!-- Row 6: Cancellation Reason (Full Width) -->
                                            <div class="form-group" id="cancellation_reason_div" style="display: none;">
                                                <label for="cancellation_reason"><i
                                                        class="fa fa-exclamation-triangle"></i> Cancellation
                                                    Reason</label>
                                                <textarea name="cancellation_reason" id="cancellation_reason"
                                                    class="form-control input-sm" rows="2"
                                                    placeholder="Enter reason for cancellation"><?= $meeting['cancellation_reason'] ?? '' ?></textarea>
                                            </div>

                                            <!-- Row 7: Description (Full Width) -->
                                            <div class="form-group">
                                                <label for="description"><i class="fa fa-file-text-o"></i>
                                                    Description</label>
                                                <textarea name="description" id="description"
                                                    class="form-control input-sm" rows="2"
                                                    placeholder="Meeting agenda and objectives"><?= $meeting['description'] ?? '' ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-8">
                                    <!-- Enhanced Members Panel -->
                                    <div class="widget-box">
                                        <div class="widget-header"
                                            style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; padding: 10px 15px;">
                                            <div style="flex: 1; min-width: 250px;">
                                                <h5 style="margin-bottom: 5px;">
                                                    <i class="fa fa-users"></i> Meeting Participants
                                                    <span class="badge" id="member_count">0</span>
                                                </h5>
                                            </div>
                                            <div class="widget-toolbar"
                                                style="display: flex; gap: 5px; flex-shrink: 0; padding: 0; margin: 0; background: transparent;">
                                                <span class="label label-danger" id="admin_count" data-count="0">
                                                    <i class="fa fa-shield"></i> Admins: 0
                                                </span>
                                                <span class="label label-primary" id="teacher_count" data-count="0"
                                                    style="margin-left: 5px;">
                                                    <i class="fa fa-graduation-cap"></i> Teachers: 0
                                                </span>
                                                <span class="label label-info" id="student_count" data-count="0"
                                                    style="margin-left: 5px;">
                                                    <i class="fa fa-user"></i> Students: 0
                                                </span>
                                            </div>
                                        </div>
                                        <div class="panel-body" style="padding: 5px;">
                                            <div class="alert alert-info"
                                                style="margin: 10px; padding: 8px; font-size: 12px;">
                                                <i class="fa fa-info-circle"></i>
                                                <strong>Meeting Requirements:</strong> Each meeting must have at least
                                                one <strong>Admin</strong>, one <strong>Teacher</strong>, and one
                                                <strong>Student</strong>.
                                                Click the buttons above to select participants from each role.
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-condensed table-hover" id="members_table">
                                                    <thead style="background: #f5f5f5;">
                                                        <tr>
                                                            <th width="15%"><i class="fa fa-user"></i> Role</th>
                                                            <th width="23%"><i class="fa fa-user-circle"></i> User
                                                            </th>
                                                            <th width="20%"><i class="fa fa-cogs"></i> Permissions</th>
                                                            <th width="10%" style="text-align: center"><i
                                                                    class="fa fa-microphone"></i></th>
                                                            <th width="10%" style="text-align: center"><i
                                                                    class="fa fa-video-camera"></i></th>
                                                            <th width="10%" style="text-align: center"><i
                                                                    class="fa fa-desktop"></i>
                                                            </th>
                                                            <th width="7%"><i class="fa fa-crown"></i> Host</th>
                                                            <th width="5%"> Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="std_body">
                                                        <?php if (empty($members)): ?>
                                                        <tr id="empty-state">
                                                            <td colspan="8" class="text-center"
                                                                style="padding: 30px; color: #999;">
                                                                <i class="fa fa-users fa-3x"
                                                                    style="margin-bottom: 15px; color: #ccc;"></i>
                                                                <h4 style="color: #666;">No Participants Added Yet</h4>
                                                                <p style="margin: 10px 0;">Click on
                                                                    <strong>Admins</strong>, <strong>Teachers</strong>,
                                                                    or <strong>Students</strong> buttons above to select
                                                                    and add participants to this meeting.
                                                                </p>
                                                            </td>
                                                        </tr>
                                                        <?php endif; ?>
                                                        <?php foreach ($members as $index => $member):
                                                            // Determine role ID from role_name
                                                            $roleId = 0;
                                                            if (strpos($member['role_name'], 'Super Admin') !== false || strpos($member['role_name'], 'Admin') !== false) {
                                                                $roleId = 1;
                                                            } elseif (strpos($member['role_name'], 'Teacher') !== false) {
                                                                $roleId = 2;
                                                            } elseif (strpos($member['role_name'], 'Student') !== false) {
                                                                $roleId = 4;
                                                            }
                                                        ?>
                                                        <tr id="<?= $member['user_id'] ?>" class="member-row"
                                                            data-role-id="<?= $roleId ?>">
                                                            <td>
                                                                <span
                                                                    class="label label-<?= $member['role_name'] == 'Super Admin' ? 'danger' : ($member['role_name'] == 'Teacher' ? 'primary' : 'info') ?>">
                                                                    <?= $member['role_name'] ?>
                                                                </span>
                                                                <input type="hidden"
                                                                    name="members[<?= $index ?>][user_id]"
                                                                    value="<?= $member['user_id'] ?>">
                                                                <input type="hidden" class="role-id-field"
                                                                    value="<?= $roleId ?>">
                                                            </td>
                                                            <td>
                                                                <strong><?= $member['name'] ?></strong>
                                                                <br><small
                                                                    class="text-muted"><?= $member['role_name'] ?></small>
                                                            </td>
                                                            <td>
                                                                <select
                                                                    name="members[<?= $index ?>][permissions_template_id]"
                                                                    class="form-control input-sm"
                                                                    onchange="setPermissions(this)">
                                                                    <?php foreach ($templates as $template): ?>
                                                                    <option value="<?= $template['id'] ?>"
                                                                        <?= $member['permissions_template_id'] == $template['id'] ? 'selected' : '' ?>
                                                                        data-can_speak="<?= $template['can_speak'] ?>"
                                                                        data-can_video="<?= $template['can_share_video'] ?>"
                                                                        data-can_screen="<?= $template['can_share_screen'] ?>">
                                                                        <?= $template['name'] ?>
                                                                    </option>
                                                                    <?php endforeach; ?>
                                                                </select>
                                                            </td>
                                                            <td style="text-align: center;">
                                                                <div class="checkbox">
                                                                    <label>
                                                                        <input type="checkbox"
                                                                            name="members[<?= $index ?>][can_speak]"
                                                                            value="1"
                                                                            <?= $member['can_speak'] ? 'checked' : '' ?>>
                                                                    </label>
                                                                </div>
                                                            </td>
                                                            <td style="text-align: center;">
                                                                <div class="checkbox">
                                                                    <label>
                                                                        <input type="checkbox"
                                                                            name="members[<?= $index ?>][can_share_video]"
                                                                            value="1"
                                                                            <?= $member['can_share_video'] ? 'checked' : '' ?>>
                                                                    </label>
                                                                </div>
                                                            </td>
                                                            <td style="text-align: center;">
                                                                <div class="checkbox">
                                                                    <label>
                                                                        <input type="checkbox"
                                                                            name="members[<?= $index ?>][can_share_screen]"
                                                                            value="1"
                                                                            <?= $member['can_share_screen'] ? 'checked' : '' ?>>
                                                                    </label>
                                                                </div>
                                                            </td>
                                                            <td style="text-align: center;">
                                                                <div class="radio">
                                                                    <label>
                                                                        <input type="radio" name="host_user_id"
                                                                            value="<?= $member['user_id'] ?>"
                                                                            <?= (!isset($meeting['host_id']) && $index == 0) || (isset($meeting['host_id']) && $meeting['host_id'] == $member['user_id']) ? 'checked' : '' ?>>
                                                                        <i class="fa fa-crown text-warning"></i>
                                                                    </label>
                                                                </div>
                                                            </td>
                                                            <td style="text-align: center;">
                                                                <button type="button" onclick="removeMember(this)"
                                                                    class="btn btn-danger btn-xs">
                                                                    <i class="fa fa-trash"></i>
                                                                </button>
                                                            </td>
                                                        </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    </div>

                    <?php
                    $currentTime = date('Y-m-d H:i:s');
                    $allowEndTime = date('Y-m-d H:i:s', strtotime($meeting['end_datetime']??''));
                    if (isset($meeting['end_datetime']) && $currentTime > $allowEndTime) {
                        echo '<div class="alert alert-danger">Meeting has ended. You cannot update an ended meeting.</div>';
                    } else {

                    ?>
                    <div class="form-actions center"
                        style="background: #f8f9fa; padding: 10px; border-radius: 4px; margin-top: 10px;">
                        <button type="submit" class="btn btn-success ">
                            <i class="fa fa-save"></i> Save Meeting
                        </button>
                        <button type="button" class="btn btn-default btn-sm" onclick="window.history.back()"
                            style="margin-left: 10px;">
                            <i class="fa fa-arrow-left"></i> Cancel
                        </button>
                    </div>
                    <?php } ?>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<!-- Member Selection Modal -->
<div id="memberModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title" id="modalTitle">
                    <i class="fa fa-users"></i> Select <span id="modalRoleType">Members</span>
                </h4>
            </div>
            <div class="modal-body">
                <!-- Search and Filter for Students -->
                <div id="studentFilters" style="display: none; margin-bottom: 15px;">
                    <div class="row">
                        <div class="col-md-6">
                            <select class="form-control input-sm" id="modalClass">
                                <option value="">Select Class</option>
                                <?php foreach ($classes_list as $class) { ?>
                                <option value="<?= htmlspecialchars($class['id']) ?>"
                                    data-sections="<?= htmlspecialchars(json_encode($class['sections'])) ?>">
                                    <?= htmlspecialchars($class['class_name']) ?>
                                </option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <select class="form-control input-sm" id="modalSection">
                                <option value="">Select Section</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Search Box -->
                <div class="form-group">
                    <input type="text" id="memberSearch" class="form-control" placeholder="Search members...">
                </div>

                <!-- Members List as Table -->
                <div style="max-height: 450px; overflow-y: auto;">
                    <table class="table table-striped table-hover table-condensed" id="modalMembersTable">
                        <thead style="background: #f5f5f5; position: sticky; top: 0; z-index: 10;">
                            <tr>
                                <th width="5%" style="text-align: center;"><i class="fa fa-check-square-o"></i></th>
                                <th width="50%"><i class="fa fa-user"></i> Name</th>
                                <th width="25%"><i class="fa fa-tag"></i> Role</th>
                                <th width="20%"><i class="fa fa-envelope"></i> Email</th>
                            </tr>
                        </thead>
                        <tbody id="membersList">
                            <tr>
                                <td colspan="4" class="text-center" style="padding: 40px;">
                                    <i class="fa fa-spinner fa-spin fa-3x"></i>
                                    <p>Loading members...</p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" onclick="addSelectedMembers()">
                    <i class="fa fa-check"></i> Add Selected (<span id="selectedCount">0</span>)
                </button>
            </div>
        </div>
    </div>
</div>

<style>
/* Enhanced Meeting Form Styles - Compact Layout */
.main-content {
    padding: 0px !important;
}

.panel {
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    border: 1px solid #e5e5e5;
    margin-bottom: 10px;
}

.panel-heading {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-bottom: none;
    padding: 8px 15px;
}

.panel-title {
    font-weight: 600;
    font-size: 14px;
    margin: 0;
}

.panel-body {
    padding: 10px 15px !important;
}

.member-row:hover {
    background-color: #f8f9fa;
}

.label {
    font-size: 9px;
    padding: 2px 5px;
}

.form-group {
    margin-bottom: 8px;
}

.form-group label {
    font-weight: 600;
    color: #333;
    margin-bottom: 3px;
    font-size: 12px;
}

.form-group label i {
    margin-right: 4px;
    color: #666;
    font-size: 11px;
}

.input-sm,
.form-control.input-sm {
    padding: 4px 8px;
    font-size: 12px;
    height: 28px;
    line-height: 1.4;
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
}

.btn-success {
    background: linear-gradient(135deg, #56ab2f 0%, #a8e6cf 100%);
    border: none;
    transition: all 0.3s ease;
}

.btn-success:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
}

.btn-danger {
    background: linear-gradient(135deg, #ff416c 0%, #ff4b2b 100%);
    border: none;
}

.table th {
    background: #f8f9fa;
    font-weight: 600;
    color: #333;
    border-bottom: 2px solid #dee2e6;
    padding: 6px 4px;
    font-size: 11px;
}

.table td {
    vertical-align: middle;
    padding: 4px 2px;
    font-size: 11px;
}

.table-condensed>thead>tr>th,
.table-condensed>tbody>tr>th,
.table-condensed>tfoot>tr>th,
.table-condensed>thead>tr>td,
.table-condensed>tbody>tr>td,
.table-condensed>tfoot>tr>td {
    padding: 4px 2px;
}

.checkbox,
.radio {
    margin: 0;
}

.checkbox label,
.radio label {
    margin: 0;
    padding: 0;
}

.alert {
    border: none;
    border-radius: 6px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
}

.widget-toolbar {
    background: #f8f9fa;
    border-radius: 6px;
    margin-bottom: 15px;
}

.widget-toolbar .form-control {
    border: 1px solid #ddd;
    border-radius: 4px;
    transition: border-color 0.3s ease;
}

.widget-toolbar .form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 2px rgba(102, 126, 234, 0.2);
}

.form-actions {
    border-top: 1px solid #e5e5e5;
    margin-top: 20px;
}

/* Loading overlay */
#loadingOverlay {
    backdrop-filter: blur(2px);
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .widget-toolbar .col-md-3 {
        margin-bottom: 10px;
    }

    .table-responsive {
        font-size: 10px;
    }

    .btn-lg {
        padding: 8px 16px;
        font-size: 14px;
    }
}

/* Compact layout optimizations */
.page-content {
    padding: 5px !important;
}

.widget-box {
    margin-bottom: 10px;
}

.widget-main {
    padding: 5px !important;
}

/* Reduce spacing between form elements */
.row {
    margin-left: -5px;
    margin-right: -5px;
}

.row>[class*="col-"] {
    padding-left: 5px;
    padding-right: 5px;
}

/* Compact buttons */
.btn-sm {
    padding: 3px 8px;
    font-size: 11px;
    line-height: 1.4;
}

/* Compact form controls */
.form-control.input-sm {
    border-radius: 3px;
}

/* Compact table */
.table-condensed {
    font-size: 11px;
}

.table-condensed th,
.table-condensed td {
    border-top: 1px solid #ddd;
    line-height: 1.2;
}

/* Compact panel */
.panel-body {
    padding: 8px 10px !important;
}

/* Compact header */
.widget-header {
    padding: 8px 10px !important;
}

/* Animation for adding members */
.member-row {
    animation: slideIn 0.3s ease-out;
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateX(-20px);
    }

    to {
        opacity: 1;
        transform: translateX(0);
    }
}

/* Host crown animation */
.fa-crown {
    animation: crownGlow 2s ease-in-out infinite alternate;
}

@keyframes crownGlow {
    from {
        color: #ffc107;
    }

    to {
        color: #ff6b35;
    }
}

/* Badge flash animation for missing roles */
.badge-flash {
    animation: badgeFlash 0.5s ease-in-out 3;
}

@keyframes badgeFlash {

    0%,
    100% {
        opacity: 1;
        transform: scale(1);
    }

    50% {
        opacity: 0.7;
        transform: scale(1.1);
    }
}

/* Role count badges styling */
.panel-heading-toolbar {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 5px;
}

.panel-heading-toolbar .label {
    font-size: 11px;
    padding: 4px 8px;
    border-radius: 3px;
    transition: all 0.3s ease;
}

.panel-heading-toolbar .label-success {
    background: #5cb85c;
    border: 1px solid #4cae4c;
}

.panel-heading-toolbar .label-warning {
    background: #f0ad4e;
    border: 1px solid #eea236;
    animation: pulseWarning 2s ease-in-out infinite;
}

@keyframes pulseWarning {

    0%,
    100% {
        box-shadow: 0 0 0 rgba(240, 173, 78, 0);
    }

    50% {
        box-shadow: 0 0 10px rgba(240, 173, 78, 0.5);
    }
}

/* Member Modal Table Styles */
#modalMembersTable {
    margin-bottom: 0;
}

#modalMembersTable thead th {
    background: #f5f5f5;
    font-weight: 600;
    color: #333;
    border-bottom: 2px solid #dee2e6;
    padding: 10px 8px;
    font-size: 12px;
    position: sticky;
    top: 0;
    z-index: 10;
}

#modalMembersTable tbody td {
    padding: 10px 8px;
    vertical-align: middle;
}

.member-selectable-row {
    cursor: pointer;
    transition: all 0.3s ease;
}

.member-selectable-row:hover {
    background: #f8f9ff !important;
    border-left: 3px solid #667eea;
}

.member-selectable-row.selected {
    background: linear-gradient(135deg, #e8ecff 0%, #f3e9ff 100%) !important;
    border-left: 4px solid #667eea;
    box-shadow: inset 0 0 10px rgba(102, 126, 234, 0.1);
}

.member-selectable-row.selected strong {
    color: #667eea;
}

.disabled-row {
    opacity: 0.5;
    cursor: not-allowed;
    background: #f5f5f5 !important;
}

.disabled-row:hover {
    background: #f5f5f5 !important;
}

.select-icon,
.selected-icon {
    transition: all 0.2s ease;
}

.modal-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.modal-header .close {
    color: white;
    opacity: 0.8;
}

.modal-header .close:hover {
    opacity: 1;
}

.modal-dialog {
    margin-top: 50px;
}

.modal-content {
    border-radius: 8px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
}

.modal-footer {
    background: #f8f9fa;
    border-top: 1px solid #dee2e6;
    padding: 10px 15px;
}

#modalMembersTable tbody tr {
    border-left: 3px solid transparent;
}

.member-selectable-row strong {
    font-size: 13px;
}
</style>

<script>
// Enhanced Meeting Form JavaScript
$(document).ready(function() {
    // Debug: Check if Bootstrap is loaded
    console.log('jQuery version:', $.fn.jquery);
    console.log('Bootstrap modal available:', typeof $.fn.modal);

    // Initialize form
    initializeForm();

    // Update member count (important for existing meetings with members)
    updateMemberCount();

    // Show welcome message for new meetings
    var isNewMeeting = !$('input[name="id"]').val();
    if (isNewMeeting && $('#std_body tr').length === 0) {
        showAlert(
            '👋 Welcome! Click on Admins, Teachers, or Students buttons to select participants for your meeting.',
            'info');
    }

    // Handle modal open event using Bootstrap's event system
    $('.member-modal-btn').on('click', function() {
        var roleId = $(this).data('role');
        setupModalForRole(roleId);
    });

    // Bootstrap 3 modal events
    $('#memberModal').on('show.bs.modal shown.bs.modal', function(e) {
        var $btn = $(e.relatedTarget);
        if ($btn && $btn.length) {
            var roleId = $btn.data('role');
            if (roleId) {
                setupModalForRole(roleId);
            }
        }
    });
});

function initializeForm() {
    // Initialize form state
    $('#status').trigger('change');
    $('#meeting_type').trigger('change');

    // Reindex member fields on page load
    reindexMemberFields();

    // Handle modal class selection for students
    $('#modalClass').change(function() {
        var classId = $(this).val();
        var sectionsDropdown = $('#modalSection');
        sectionsDropdown.html('<option value="">Select Section</option>');

        if (classId) {
            var selectedClassOption = $(this).find('option:selected');
            var sections = selectedClassOption.data('sections');

            if (sections && Array.isArray(sections) && sections.length > 0) {
                sections.forEach(function(section) {
                    sectionsDropdown.append('<option value="' + section.id + '">' + section
                        .section_name + '</option>');
                });
            }
        }
    });

    // Handle section selection to reload members
    $('#modalSection').change(function() {
        if (currentModalRole == '4') {
            loadModalMembers(currentModalRole);
        }
    });

    // Handle member search
    $('#memberSearch').on('keyup', function() {
        var searchTerm = $(this).val().toLowerCase();
        $('#membersList tr').each(function() {
            var $row = $(this);
            var memberName = ($row.data('name') || '').toString().toLowerCase();
            var memberEmail = ($row.data('email') || '').toString().toLowerCase();

            if (memberName.includes(searchTerm) || memberEmail.includes(searchTerm)) {
                $row.show();
            } else {
                $row.hide();
            }
        });
    });
}

// Global variables for modal
var currentModalRole = null;
var selectedMembers = [];

// Setup modal for specific role (called by event handler)
function setupModalForRole(roleId) {
    currentModalRole = roleId;
    selectedMembers = [];

    // Set modal title based on role
    var roleNames = {
        '1': 'Admins',
        '2': 'Teachers',
        '4': 'Students'
    };
    $('#modalRoleType').text(roleNames[roleId] || 'Members');

    // Show/hide student filters
    if (roleId == '4') {
        $('#studentFilters').show();
    } else {
        $('#studentFilters').hide();
    }

    // Reset search
    $('#memberSearch').val('');

    // Load members
    loadModalMembers(roleId);
}

// Load members into modal
function loadModalMembers(roleId) {
    var classId = $('#modalClass').val();
    var sectionId = $('#modalSection').val();

    // For students, require class and section
    if (roleId == '4' && (!classId || !sectionId)) {
        $('#membersList').html(
            '<tr><td colspan="4" class="text-center" style="padding: 20px;"><div class="alert alert-warning" style="margin: 0;"><i class="fa fa-info-circle"></i> Please select a class and section first.</div></td></tr>'
        );
        return;
    }

    // Show loading
    $('#membersList').html(
        '<tr><td colspan="4" class="text-center" style="padding: 40px;"><i class="fa fa-spinner fa-spin fa-3x"></i><p>Loading members...</p></td></tr>'
    );

    // console.log('Loading members for role:', roleId, 'class:', classId, 'section:', sectionId);

    $.ajax({
        type: "POST",
        url: 'index.php?r=onlineclass/getmembers',
        data: {
            role: roleId,
            class_id: classId || '',
            section_id: sectionId || '',
            _csrf: '<?= Yii::$app->request->csrfToken ?>'
        },
        success: function(data) {
            console.log('Members data received:', data);

            if (data && data.trim() && !data.includes('No members found') && !data.includes(
                    'Please select')) {
                // Parse the HTML to extract member data
                var $data = $(data);
                var membersHtml = '';

                $data.each(function() {
                    var $row = $(this);
                    var userId = $row.attr('id');
                    var userName = $row.find('strong').text().trim();
                    var userRole = $row.find('.label').text().trim();
                    var userEmail = $row.find('.text-muted').text().trim() || 'N/A';
                    var roleIdAttr = $row.attr('data-role-id') || '';

                    if (!userId || !userName) {
                        console.log('Skipping invalid row:', $row.html());
                        return; // Skip invalid rows
                    }

                    console.log('Processing member:', userId, userName, userRole);

                    // Check if already in participants table
                    var alreadyAdded = $('#std_body tr#' + userId).length > 0;
                    var rowClass = alreadyAdded ? 'disabled-row' : 'member-selectable-row';
                    var rowStyle = alreadyAdded ? 'opacity: 0.5; cursor: not-allowed;' :
                        'cursor: pointer;';

                    membersHtml += '<tr class="' + rowClass + '" style="' + rowStyle +
                        '" data-user-id="' + userId + '" data-name="' + userName +
                        '" data-email="' + userEmail + '" data-role-id="' + roleIdAttr +
                        '" data-role-name="' + userRole + '">';

                    // Checkbox column
                    membersHtml += '    <td style="text-align: center;">';
                    if (!alreadyAdded) {
                        membersHtml +=
                            '        <i class="fa fa-square-o select-icon" style="font-size: 18px; color: #999;"></i>';
                        membersHtml +=
                            '        <i class="fa fa-check-square-o selected-icon" style="font-size: 18px; color: #667eea; display: none;"></i>';
                    } else {
                        membersHtml +=
                            '        <i class="fa fa-check-circle" style="font-size: 18px; color: #5cb85c;"></i>';
                    }
                    membersHtml += '    </td>';

                    // Name column
                    membersHtml += '    <td><strong>' + userName + '</strong></td>';

                    // Role column
                    membersHtml += '    <td><span class="label label-' + getRoleBadgeClass(
                        userRole) + '">' + userRole + '</span></td>';

                    // Email column
                    membersHtml += '    <td><small class="text-muted">' + userEmail +
                        '</small></td>';

                    membersHtml += '</tr>';
                });

                if (membersHtml) {
                    $('#membersList').html(membersHtml);

                    // Add click event to selectable rows
                    $('.member-selectable-row').on('click', function() {
                        toggleMemberSelection(this);
                    });

                    updateSelectedCount();
                } else {
                    $('#membersList').html(
                        '<tr><td colspan="4" class="text-center" style="padding: 20px;"><div class="alert alert-info" style="margin: 0;"><i class="fa fa-info-circle"></i> No members found.</div></td></tr>'
                    );
                }
            } else {
                $('#membersList').html(
                    '<tr><td colspan="4" class="text-center" style="padding: 20px;"><div class="alert alert-info" style="margin: 0;"><i class="fa fa-info-circle"></i> No members found for this role.</div></td></tr>'
                );
            }
        },
        error: function(xhr, status, error) {
            console.error('Error loading members:', error);
            console.error('Response:', xhr.responseText);
            $('#membersList').html(
                '<tr><td colspan="4" class="text-center" style="padding: 20px;"><div class="alert alert-danger" style="margin: 0;"><i class="fa fa-exclamation-triangle"></i> Error loading members. Please try again.</div></td></tr>'
            );
        }
    });
}

// Helper function to get role badge class
function getRoleBadgeClass(roleName) {
    if (roleName.includes('Super Admin') || roleName.includes('Admin')) {
        return 'danger';
    } else if (roleName.includes('Teacher')) {
        return 'primary';
    } else if (roleName.includes('Student')) {
        return 'info';
    }
    return 'default';
}

// Toggle member selection
function toggleMemberSelection(element) {
    var $element = $(element);
    var userId = $element.data('user-id');

    if ($element.hasClass('selected')) {
        // Deselect
        $element.removeClass('selected');
        $element.find('.select-icon').show();
        $element.find('.selected-icon').hide();
        selectedMembers = selectedMembers.filter(function(id) {
            return id != userId;
        });
    } else {
        // Select
        $element.addClass('selected');
        $element.find('.select-icon').hide();
        $element.find('.selected-icon').show();
        selectedMembers.push(userId);
    }

    updateSelectedCount();
}

// Update selected count badge
function updateSelectedCount() {
    $('#selectedCount').text(selectedMembers.length);
}

// Select all members in modal
function selectAllMembers() {
    selectedMembers = [];
    $('.member-selectable-row:not(.disabled-row)').each(function() {
        var $row = $(this);
        var userId = $row.data('user-id');

        if (!$row.hasClass('selected')) {
            $row.addClass('selected');
            $row.find('.select-icon').hide();
            $row.find('.selected-icon').show();
            selectedMembers.push(userId);
        }
    });
    updateSelectedCount();
}

// Deselect all members in modal
function deselectAllMembers() {
    $('.member-selectable-row.selected').each(function() {
        var $row = $(this);
        $row.removeClass('selected');
        $row.find('.select-icon').show();
        $row.find('.selected-icon').hide();
    });
    selectedMembers = [];
    updateSelectedCount();
}

// Add selected members to participants table
function addSelectedMembers() {
    if (selectedMembers.length === 0) {
        showAlert('Please select at least one member', 'warning');
        return;
    }

    // Remove empty state if present
    $('#std_body tr#empty-state').remove();

    var templates = <?= json_encode($templates) ?>;

    // Add each selected member to the table
    selectedMembers.forEach(function(userId) {
        var $memberRow = $('#membersList tr[data-user-id="' + userId + '"]');
        var userName = $memberRow.data('name');
        var userEmail = $memberRow.data('email');
        var roleId = $memberRow.data('role-id');
        var roleName = $memberRow.data('role-name');

        // Remove if already exists
        $('#std_body tr#' + userId).remove();

        // Determine role badge class
        var roleBadgeClass = 'label-info';
        if (roleName.includes('Super Admin') || roleName.includes('Admin')) {
            roleBadgeClass = 'label-danger';
        } else if (roleName.includes('Teacher')) {
            roleBadgeClass = 'label-primary';
        }

        // Get current index for form array
        var index = $('#std_body tr').length;

        // Build row HTML
        var rowHtml = '<tr id="' + userId + '" class="member-row" data-role-id="' + roleId + '">';
        rowHtml += '    <td>';
        rowHtml += '        <span class="label ' + roleBadgeClass + '">' + roleName.substring(0, 3) + '</span>';
        rowHtml += '        <input type="hidden" name="members[' + index + '][user_id]" value="' + userId +
            '">';
        rowHtml += '        <input type="hidden" class="role-id-field" value="' + roleId + '">';
        rowHtml += '    </td>';
        rowHtml += '    <td>';
        rowHtml += '        <strong>' + userName + '</strong>';
        rowHtml += '        <br><small class="text-muted">' + roleName + '</small>';
        rowHtml += '    </td>';
        rowHtml += '    <td>';
        rowHtml += '        <select name="members[' + index +
            '][permissions_template_id]" class="form-control input-sm" onchange="setPermissions(this)">';

        templates.forEach(function(template) {
            rowHtml += '        <option value="' + template.id + '" ';
            rowHtml += '            data-can_speak="' + template.can_speak + '" ';
            rowHtml += '            data-can_video="' + template.can_share_video + '" ';
            rowHtml += '            data-can_screen="' + template.can_share_screen + '">';
            rowHtml += '            ' + template.name;
            rowHtml += '        </option>';
        });

        rowHtml += '        </select>';
        rowHtml += '    </td>';
        rowHtml +=
            '    <td style="text-align: center;"><div class="checkbox"><label><input type="checkbox" name="members[' +
            index + '][can_speak]" value="1" checked></label></div></td>';
        rowHtml +=
            '    <td style="text-align: center;"><div class="checkbox"><label><input type="checkbox" name="members[' +
            index + '][can_share_video]" value="1" checked></label></div></td>';
        rowHtml +=
            '    <td style="text-align: center;"><div class="checkbox"><label><input type="checkbox" name="members[' +
            index + '][can_share_screen]" value="1" checked></label></div></td>';
        rowHtml +=
            '    <td style="text-align: center;"><div class="radio"><label><input type="radio" name="host_user_id" value="' +
            userId + '"><i class="fa fa-crown text-warning"></i></label></div></td>';
        rowHtml +=
            '    <td style="text-align: center;"><button type="button" onclick="removeMember(this)" class="btn btn-danger btn-xs"><i class="fa fa-trash"></i></button></td>';
        rowHtml += '</tr>';

        $('#std_body').append(rowHtml);
    });

    // Reindex and update count
    reindexMemberFields();
    updateMemberCount();

    // Close modal using data-dismiss trigger
    $('#memberModal').find('[data-dismiss="modal"]').trigger('click');

    showAlert(selectedMembers.length + ' member(s) added successfully!', 'success');
}

function removeMember(button) {
    if (confirm('Are you sure you want to remove this participant?')) {
        $(button).closest('tr').remove();
        reindexMemberFields();
        updateMemberCount();
    }
}

function setPermissions(selectElem) {
    const option = selectElem.options[selectElem.selectedIndex];
    const row = selectElem.closest('tr');

    // Find the correct indexed inputs
    var speakInput = row.find('input[name*="[can_speak]"]');
    var videoInput = row.find('input[name*="[can_share_video]"]');
    var screenInput = row.find('input[name*="[can_share_screen]"]');

    speakInput.prop('checked', option.dataset.can_speak === "1");
    videoInput.prop('checked', option.dataset.can_video === "1");
    screenInput.prop('checked', option.dataset.can_screen === "1");
}

function updateMemberCount() {
    var count = $('#std_body tr').length;
    $('#member_count').text(count);

    // Count members by role using data attribute or label text
    var adminCount = 0;
    var teacherCount = 0;
    var studentCount = 0;

    $('#std_body tr').each(function() {
        var roleId = $(this).attr('data-role-id') || $(this).find('.role-id-field').val();
        var roleLabel = $(this).find('.label').text().trim();

        // Check by role ID first (1=Super Admin, 2=Teacher, 4=Student)
        if (roleId == '1') {
            adminCount++;
        } else if (roleId == '2') {
            teacherCount++;
        } else if (roleId == '4') {
            studentCount++;
        } else {
            // Fallback to label text if role ID not available
            if (roleLabel.includes('Super Admin') || roleLabel.includes('Admin')) {
                adminCount++;
            } else if (roleLabel.includes('Teacher') || roleLabel.includes('Tea')) {
                teacherCount++;
            } else if (roleLabel.includes('Student') || roleLabel.includes('Stu')) {
                studentCount++;
            }
        }
    });

    // Update role count badges
    updateRoleBadge('admin_count', adminCount, 1);
    updateRoleBadge('teacher_count', teacherCount, 1);
    updateRoleBadge('student_count', studentCount, 1);
}

function updateRoleBadge(badgeId, count, minRequired) {
    var badge = $('#' + badgeId);
    badge.attr('data-count', count);

    // Update text
    var roleNames = {
        'admin_count': 'Admins',
        'teacher_count': 'Teachers',
        'student_count': 'Students'
    };
    badge.html('<i class="fa fa-' + getBadgeIcon(badgeId) + '"></i> ' + roleNames[badgeId] + ': ' + count);

    // Update color based on requirement
    badge.removeClass('label-success label-warning label-danger label-primary label-info');
    if (count >= minRequired) {
        badge.addClass('label-success');
    } else {
        badge.addClass('label-warning');
        // Flash animation
        badge.addClass('badge-flash');
        setTimeout(function() {
            badge.removeClass('badge-flash');
        }, 1000);
    }
}

function getBadgeIcon(badgeId) {
    var icons = {
        'admin_count': 'shield',
        'teacher_count': 'graduation-cap',
        'student_count': 'user'
    };
    return icons[badgeId] || 'users';
}

// Enhanced meeting form functionality
$(document).ready(function() {
    // Handle status change - show/hide cancellation reason
    $('#status').change(function() {
        if ($(this).val() === 'cancelled') {
            $('#cancellation_reason_div').show();
            $('#cancellation_reason').attr('required', 'required');
        } else {
            $('#cancellation_reason_div').hide();
            $('#cancellation_reason').removeAttr('required');
        }
    });

    // Handle meeting type change - show/hide recurrence end date
    $('#meeting_type').change(function() {
        if ($(this).val() === 'daily' || $(this).val() === 'weekly') {
            $('#recurrence_end_div').show();
            $('#recurrence_end').attr('required', 'required');
        } else {
            $('#recurrence_end_div').hide();
            $('#recurrence_end').removeAttr('required');
        }
    });

    // Initialize form state
    $('#status').trigger('change');
    $('#meeting_type').trigger('change');

    // Reindex member fields on page load
    reindexMemberFields();

    // Auto-calculate end time when start time changes
    $('#start_datetime').change(function() {
        var startTime = new Date($(this).val());
        if (startTime && !$('#end_datetime').val()) {
            // Default to 1 hour duration
            startTime.setHours(startTime.getHours() + 1);
            var endTimeString = startTime.toISOString().slice(0, 16);
            $('#end_datetime').val(endTimeString);
        }
    });

    // Validate form before submission
    $('form').submit(function(e) {
        var status = $('#status').val();
        var meetingType = $('#meeting_type').val();
        var startTime = $('#start_datetime').val();
        var endTime = $('#end_datetime').val();
        var hostUserId = $('input[name="host_user_id"]:checked').val();

        // Check if this is a new meeting (not an update)
        var isUpdate = $('input[name="id"]').val() !== '';

        // Validate host selection
        if (!hostUserId) {
            showAlert('Please select a meeting host', 'warning');
            e.preventDefault();
            return false;
        }

        // Validate members for new meetings
        if (!isUpdate) {
            var memberCount = $('#std_body tr').length;
            if (memberCount === 0) {
                showAlert('Please add at least one member to the meeting.', 'warning');
                e.preventDefault();
                return false;
            }

            // Validate role composition - at least one admin, one teacher, one student
            var adminCount = parseInt($('#admin_count').attr('data-count')) || 0;
            var teacherCount = parseInt($('#teacher_count').attr('data-count')) || 0;
            var studentCount = parseInt($('#student_count').attr('data-count')) || 0;

            var missingRoles = [];
            if (adminCount === 0) missingRoles.push('Admin/Super Admin');
            if (teacherCount === 0) missingRoles.push('Teacher');
            if (studentCount === 0) missingRoles.push('Student');

            if (missingRoles.length > 0) {
                showAlert('⚠️ Meeting requires at least one: ' + missingRoles.join(', ') +
                    '. Please add participants from each role.', 'warning');

                // Highlight missing role badges
                if (adminCount === 0) $('#admin_count').addClass('badge-flash');
                if (teacherCount === 0) $('#teacher_count').addClass('badge-flash');
                if (studentCount === 0) $('#student_count').addClass('badge-flash');

                e.preventDefault();
                return false;
            }
        }

        // Validate cancellation reason
        if (status === 'cancelled' && !$('#cancellation_reason').val().trim()) {
            showAlert('Cancellation reason is required when cancelling a meeting.', 'warning');
            e.preventDefault();
            return false;
        }

        // Validate recurrence end date
        if ((meetingType === 'daily' || meetingType === 'weekly') && !$('#recurrence_end').val()) {
            showAlert('Recurrence end date is required for recurring meetings.', 'warning');
            e.preventDefault();
            return false;
        }

        // Validate time
        if (startTime && endTime) {
            var start = new Date(startTime);
            var end = new Date(endTime);
            if (end <= start) {
                showAlert('End time must be after start time.', 'warning');
                e.preventDefault();
                return false;
            }
        }

        // Update host_id in the form before submission
        $('#host_id').val(hostUserId);

        return true;
    });
});

// Utility Functions
function showAlert(message, type) {
    var alertClass = 'alert-info';
    var icon = 'fa-info-circle';

    switch (type) {
        case 'success':
            alertClass = 'alert-success';
            icon = 'fa-check-circle';
            break;
        case 'warning':
            alertClass = 'alert-warning';
            icon = 'fa-exclamation-triangle';
            break;
        case 'error':
            alertClass = 'alert-danger';
            icon = 'fa-times-circle';
            break;
    }

    var alertHtml = `
        <div class="alert ${alertClass} alert-dismissible" style="position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px;">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <i class="fa ${icon}"></i> ${message}
        </div>
    `;

    $('body').append(alertHtml);

    // Auto dismiss after 5 seconds
    setTimeout(function() {
        $('.alert').fadeOut();
    }, 5000);
}

function showLoading() {
    if ($('#loadingOverlay').length === 0) {
        $('body').append(`
            <div id="loadingOverlay" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; display: flex; align-items: center; justify-content: center;">
                <div class="text-center text-white">
                    <i class="fa fa-spinner fa-spin fa-3x"></i>
                    <h4>Loading...</h4>
                </div>
            </div>
        `);
    }
}

function hideLoading() {
    $('#loadingOverlay').remove();
}

// Function to reindex member form fields after adding/removing members
function reindexMemberFields() {
    var rows = $('#std_body tr');
    rows.each(function(index) {
        var $row = $(this);
        // Update all input names to use the correct index
        $row.find('input[name*="[user_id]"]').attr('name', 'members[' + index + '][user_id]');
        $row.find('select[name*="[permissions_template_id]"]').attr('name', 'members[' + index +
            '][permissions_template_id]');
        $row.find('input[name*="[can_speak]"]').attr('name', 'members[' + index + '][can_speak]');
        $row.find('input[name*="[can_share_video]"]').attr('name', 'members[' + index + '][can_share_video]');
        $row.find('input[name*="[can_share_screen]"]').attr('name', 'members[' + index + '][can_share_screen]');
    });
}

// Function to reschedule meeting
function rescheduleMeeting(meetingId, newDate) {
    if (confirm('Are you sure you want to reschedule this meeting to ' + newDate + '?')) {
        $.ajax({
            url: 'index.php?r=onlineclass/reschedulemeeting',
            method: 'POST',
            data: {
                meeting_id: meetingId,
                new_date: newDate,
                _csrf: '<?= Yii::$app->request->csrfToken ?>'
            },
            success: function(response) {
                if (response.success) {
                    showAlert('Meeting rescheduled successfully!', 'success');
                    location.reload();
                } else {
                    showAlert('Error rescheduling meeting: ' + response.message, 'error');
                }
            },
            error: function() {
                showAlert('Error rescheduling meeting. Please try again.', 'error');
            }
        });
    }
}

// Function to cancel meeting with reason
function cancelMeeting(meetingId) {
    var reason = prompt('Please enter the reason for cancelling this meeting:');
    if (reason && reason.trim()) {
        $.ajax({
            url: 'index.php?r=onlineclass/cancelmeeting',
            method: 'POST',
            data: {
                meeting_id: meetingId,
                cancellation_reason: reason.trim(),
                _csrf: '<?= Yii::$app->request->csrfToken ?>'
            },
            success: function(response) {
                if (response.success) {
                    showAlert('Meeting cancelled successfully!', 'success');
                    location.reload();
                } else {
                    showAlert('Error cancelling meeting: ' + response.message, 'error');
                }
            },
            error: function() {
                showAlert('Error cancelling meeting. Please try again.', 'error');
            }
        });
    }
}
</script>