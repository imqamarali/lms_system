<div class="widget-box" id="widget-box-1">
    <div class="widget-header">
        <h5 class="widget-title">User Roles Management</h5>
        <div class="widget-toolbar">
            <?php if ($menu['can_edit'] == 1): ?>
                <span style="cursor: pointer;" class="label label-xlg label-primary arrowed arrowed-right add-role-btn"
                    onclick="openRoleModal()">
                    <i class="ace-icon fa fa-plus"></i> <span class="hidden-xs">Add New Role</span>
                </span>
            <?php endif; ?>
        </div>
    </div>

    <div class="widget-body">
        <div class="widget-main">
            <?php if (empty($roles) || count($roles) == 0): ?>
                <div class="alert alert-info text-center" style="margin: 0; padding: 20px;">
                    <i class="ace-icon fa fa-info-circle fa-3x" style="color: #6FB3E0;"></i>
                    <h4 style="margin: 15px 0 10px 0; padding: 0;">No Roles Found</h4>
                    <p style="margin: 0; padding: 0;">Start by adding your first role using the button above</p>
                </div>
            <?php else: ?>
                <div class="row" id="roles_container">
                    <?php
                    $connection = Yii::$app->db;
                    foreach ($roles as $key => $item):
                        // Calculate statistics for each role
                        $roleId = $item['id'];

                        // Count users with this role
                        $userCount = $connection->createCommand("SELECT COUNT(*) as count FROM system_users WHERE role_id = :role_id")
                            ->bindValue(':role_id', $roleId)
                            ->queryScalar();

                        // Count permissions (modules)
                        $modulePermissions = $connection->createCommand("SELECT COUNT(*) as count FROM permissions WHERE role_id = :role_id")
                            ->bindValue(':role_id', $roleId)
                            ->queryScalar();

                        // Count active permissions (can_view = 1)
                        $activePermissions = $connection->createCommand("SELECT COUNT(*) as count FROM permissions WHERE role_id = :role_id AND can_view = 1")
                            ->bindValue(':role_id', $roleId)
                            ->queryScalar();

                        // Count permissions with different access levels
                        $viewCount = $connection->createCommand("SELECT COUNT(*) as count FROM permissions WHERE role_id = :role_id AND can_view = 1")
                            ->bindValue(':role_id', $roleId)
                            ->queryScalar();
                        $addCount = $connection->createCommand("SELECT COUNT(*) as count FROM permissions WHERE role_id = :role_id AND can_add = 1")
                            ->bindValue(':role_id', $roleId)
                            ->queryScalar();
                        $editCount = $connection->createCommand("SELECT COUNT(*) as count FROM permissions WHERE role_id = :role_id AND can_edit = 1")
                            ->bindValue(':role_id', $roleId)
                            ->queryScalar();
                        $deleteCount = $connection->createCommand("SELECT COUNT(*) as count FROM permissions WHERE role_id = :role_id AND can_delete = 1")
                            ->bindValue(':role_id', $roleId)
                            ->queryScalar();

                        // Count modules with access
                        $modulesWithAccess = $connection->createCommand("SELECT COUNT(DISTINCT module_id) as count FROM permissions WHERE role_id = :role_id AND can_view = 1")
                            ->bindValue(':role_id', $roleId)
                            ->queryScalar();

                        // Get last activity (last user login with this role)
                        $lastActivity = $connection->createCommand("SELECT MAX(last_login) as last_login FROM system_users WHERE role_id = :role_id AND last_login IS NOT NULL")
                            ->bindValue(':role_id', $roleId)
                            ->queryScalar();

                        // Status
                        $isActive = isset($item['active']) && ($item['active'] == 1 || $item['active'] === '1');
                        $statusClass = $isActive ? 'label-success' : 'label-danger';
                        $statusText = $isActive ? 'Active' : 'Inactive';

                        // Calculate permission percentage
                        $permissionPercentage = $modulePermissions > 0 ? round(($activePermissions / $modulePermissions) * 100) : 0;

                        // AI-based insights
                        $insights = [];
                        if ($userCount == 0) {
                            $insights[] = ['type' => 'warning', 'text' => 'No users assigned'];
                        }
                        if ($activePermissions == 0) {
                            $insights[] = ['type' => 'danger', 'text' => 'No active permissions'];
                        }
                        if ($permissionPercentage < 30) {
                            $insights[] = ['type' => 'warning', 'text' => 'Low permission coverage'];
                        }
                        if ($addCount > $editCount && $editCount > 0) {
                            $insights[] = ['type' => 'info', 'text' => 'High creation access'];
                        }
                        if ($deleteCount > 0 && $deleteCount > $editCount) {
                            $insights[] = ['type' => 'warning', 'text' => 'Elevated delete access'];
                        }
                    ?>
                        <div class="col-md-4 col-sm-6 col-xs-12 role-item" data-role-id="<?= $roleId ?>">
                            <div class="role-card">
                                <div class="role-header">
                                    <div style="flex: 1;">
                                        <div class="role-name">
                                            <i class="ace-icon fa fa-user-circle"
                                                style="margin-right: 8px; color: #87B87F;"></i>
                                            <?= htmlspecialchars($item['name']) ?>
                                            <span class="label <?= $statusClass ?>" style="margin-left: 8px; font-size: 10px;">
                                                <?= $statusText ?>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="btn-group" onclick="event.stopPropagation();">
                                        <?php if ($menu['can_edit'] == 1): ?>
                                            <button type="button" class="btn btn-xs btn-info"
                                                onclick="openRoleModal(<?= htmlspecialchars(json_encode($item), ENT_QUOTES) ?>)"
                                                title="Edit Role">
                                                <i class="ace-icon fa fa-pencil"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <?php if (!empty($item['description'])): ?>
                                    <div class="role-description">
                                        <i class="ace-icon fa fa-info-circle"></i>
                                        <?= htmlspecialchars($item['description']) ?>
                                    </div>
                                <?php endif; ?>

                                <div class="role-stats">
                                    <div class="stat-row">
                                        <div class="stat-item">
                                            <i class="ace-icon fa fa-users"></i>
                                            <span class="stat-label">Users:</span>
                                            <span class="stat-value"><?= $userCount ?></span>
                                        </div>
                                        <div class="stat-item">
                                            <i class="ace-icon fa fa-shield"></i>
                                            <span class="stat-label">Permissions:</span>
                                            <span class="stat-value"><?= $activePermissions ?>/<?= $modulePermissions ?></span>
                                        </div>
                                    </div>

                                    <div class="stat-row">
                                        <div class="stat-item">
                                            <i class="ace-icon fa fa-cubes"></i>
                                            <span class="stat-label">Modules:</span>
                                            <span class="stat-value"><?= $modulesWithAccess ?></span>
                                        </div>
                                        <div class="stat-item">
                                            <i class="ace-icon fa fa-percent"></i>
                                            <span class="stat-label">Coverage:</span>
                                            <span class="stat-value"><?= $permissionPercentage ?>%</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="permission-breakdown">
                                    <div class="breakdown-title">
                                        <i class="ace-icon fa fa-key"></i> Permission Levels
                                    </div>
                                    <div class="breakdown-stats">
                                        <div class="breakdown-item">
                                            <span class="breakdown-icon" style="color: #4CAF50;">
                                                <i class="ace-icon fa fa-eye"></i>
                                            </span>
                                            <span class="breakdown-count"><?= $viewCount ?></span>
                                            <span class="breakdown-label">View</span>
                                        </div>
                                        <div class="breakdown-item">
                                            <span class="breakdown-icon" style="color: #2196F3;">
                                                <i class="ace-icon fa fa-plus"></i>
                                            </span>
                                            <span class="breakdown-count"><?= $addCount ?></span>
                                            <span class="breakdown-label">Add</span>
                                        </div>
                                        <div class="breakdown-item">
                                            <span class="breakdown-icon" style="color: #FF9800;">
                                                <i class="ace-icon fa fa-edit"></i>
                                            </span>
                                            <span class="breakdown-count"><?= $editCount ?></span>
                                            <span class="breakdown-label">Edit</span>
                                        </div>
                                        <div class="breakdown-item">
                                            <span class="breakdown-icon" style="color: #F44336;">
                                                <i class="ace-icon fa fa-trash"></i>
                                            </span>
                                            <span class="breakdown-count"><?= $deleteCount ?></span>
                                            <span class="breakdown-label">Delete</span>
                                        </div>
                                    </div>
                                </div>

                                <?php if (!empty($insights)): ?>
                                    <div class="ai-insights">
                                        <div class="insights-title">
                                            <i class="ace-icon fa fa-lightbulb-o"></i> AI Insights
                                        </div>
                                        <?php foreach ($insights as $insight): ?>
                                            <div class="insight-item insight-<?= $insight['type'] ?>">
                                                <i
                                                    class="ace-icon fa fa-<?= $insight['type'] == 'danger' ? 'exclamation-triangle' : ($insight['type'] == 'warning' ? 'exclamation-circle' : 'info-circle') ?>"></i>
                                                <?= htmlspecialchars($insight['text']) ?>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>

                                <div class="role-actions">
                                    <?php if ($menu['can_edit'] == 1): ?>
                                        <div class="action-buttons1">
                                            <a href="index.php?r=modules/permissions&type=modules&id=<?= $roleId ?>"
                                                class="btn btn-xs btn-info" title="Modules Permissions">
                                                <i class="glyphicon glyphicon-tags"></i> Modules
                                            </a>
                                            <a href="index.php?r=modules/permissions&type=reports&id=<?= $roleId ?>"
                                                class="btn btn-xs btn-warning" title="Reports Permissions">
                                                <i class="glyphicon glyphicon-tags"></i> Reports
                                            </a>
                                            <a href="index.php?r=modules/permissions&type=settings&id=<?= $roleId ?>"
                                                class="btn btn-xs btn-success" title="Settings Permissions">
                                                <i class="glyphicon glyphicon-tags"></i> Settings
                                            </a>
                                            <a href="index.php?r=modules/permissions&type=dashboard&id=<?= $roleId ?>"
                                                class="btn btn-xs btn-primary" title="Dashboard Permissions">
                                                <i class="glyphicon glyphicon-tags"></i> Dashboard
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <?php if ($lastActivity): ?>
                                    <div class="last-activity">
                                        <i class="ace-icon fa fa-clock-o"></i>
                                        Last Activity: <?= date('d M Y', strtotime($lastActivity)) ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
    /* Role Management Styles - Matching School Info UI */
    /* Ensure styles don't interfere with footer */
    #widget-box-1 {
        margin: 0;
        padding: 0;
    }

    .widget-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 15px;
        margin: 0;
    }

    .widget-title {
        margin: 0;
        padding: 0;
        flex: 1;
    }

    .widget-toolbar {
        margin: 0;
        padding: 0;
        display: flex;
        align-items: center;
    }

    .add-role-btn {
        margin: 0;
        padding: 6px 12px;
    }

    .widget-body {
        padding: 0;
        margin: 0;
    }

    .widget-main {
        padding: 15px;
        margin: 0;
    }

    .role-card {
        background: #fff;
        border: 1px solid #E3E9ED;
        border-radius: 4px;
        padding: 15px;
        margin-bottom: 15px;
        transition: all 0.2s;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .role-card:hover {
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        border-color: #87B87F;
    }

    .role-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin: 0 0 10px 0;
        padding: 0 0 10px 0;
        border-bottom: 1px solid #E3E9ED;
    }

    .role-name {
        font-size: 16px;
        font-weight: 600;
        color: #87B87F;
        display: flex;
        align-items: center;
    }

    .role-description {
        font-size: 12px;
        color: #666;
        margin: 0 0 10px 0;
        padding: 8px;
        background: #f8f9fa;
        border-radius: 3px;
        display: flex;
        align-items: flex-start;
        gap: 5px;
    }

    .role-description i {
        color: #87B87F;
        margin-top: 2px;
    }

    .role-stats {
        margin: 10px 0;
        padding: 0;
    }

    .stat-row {
        display: flex;
        justify-content: space-between;
        margin: 0 0 8px 0;
        padding: 0;
    }

    .stat-row:last-child {
        margin-bottom: 0;
    }

    .stat-item {
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: 12px;
        flex: 1;
    }

    .stat-item i {
        color: #87B87F;
        width: 16px;
    }

    .stat-label {
        color: #666;
    }

    .stat-value {
        font-weight: 600;
        color: #333;
    }

    .permission-breakdown {
        margin: 10px 0;
        padding: 10px;
        background: #f8f9fa;
        border-radius: 3px;
    }

    .breakdown-title {
        font-size: 11px;
        font-weight: 600;
        color: #666;
        margin: 0 0 8px 0;
        padding: 0;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .breakdown-title i {
        color: #87B87F;
    }

    .breakdown-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 8px;
    }

    .breakdown-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding: 5px;
        margin: 0;
        background: white;
        border-radius: 3px;
    }

    .breakdown-icon {
        font-size: 14px;
        margin-bottom: 3px;
    }

    .breakdown-count {
        font-size: 14px;
        font-weight: 600;
        color: #333;
    }

    .breakdown-label {
        font-size: 9px;
        color: #666;
        text-transform: uppercase;
    }

    .ai-insights {
        margin: 10px 0;
        padding: 10px;
        background: #fff3cd;
        border-left: 3px solid #ffc107;
        border-radius: 3px;
    }

    .insights-title {
        font-size: 11px;
        font-weight: 600;
        color: #856404;
        margin: 0 0 8px 0;
        padding: 0;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .insight-item {
        font-size: 11px;
        padding: 5px 8px;
        margin: 0 0 5px 0;
        border-radius: 3px;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .insight-danger {
        background: #f8d7da;
        color: #721c24;
    }

    .insight-warning {
        background: #fff3cd;
        color: #856404;
    }

    .insight-info {
        background: #d1ecf1;
        color: #0c5460;
    }

    .role-actions {
        margin-top: auto;
        padding: 10px 0 0 0;
        margin-bottom: 0;
        border-top: 1px solid #E3E9ED;
    }

    .action-buttons1 {
        display: flex;
        gap: 5px;
        flex-wrap: wrap;
        margin: 0;
        padding: 0;
    }

    .action-buttons1 .btn {
        flex: 1;
        min-width: 70px;
        font-size: 10px;
        padding: 4px 8px;
    }

    .last-activity {
        font-size: 10px;
        color: #999;
        margin: 8px 0 0 0;
        padding: 8px 0 0 0;
        border-top: 1px solid #E3E9ED;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .last-activity i {
        color: #87B87F;
    }

    /* Ensure proper spacing for fixed footer - don't interfere with footer styles */
    #widget-box-1 .widget-body {
        padding: 0;
        margin: 0;
    }

    #widget-box-1 .widget-main {
        padding: 15px;
        margin: 0;
    }

    #roles_container {
        margin: 0;
        padding: 0;
    }

    /* Mobile Responsive Styles */
    @media (max-width: 767px) {
        #widget-box-1 {
            margin: 0;
            padding: 0;
        }

        .widget-header {
            flex-direction: row;
            align-items: center;
            justify-content: flex-end;
            padding: 10px 10px 5px 10px;
            margin: 0;
            min-height: auto;
        }

        .widget-title {
            display: none !important;
        }

        .widget-toolbar {
            margin: 0;
            padding: 0;
            flex-shrink: 0;
        }

        .add-role-btn {
            padding: 8px 10px;
            font-size: 12px;
            margin: 0;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 36px;
        }

        .add-role-btn .ace-icon {
            font-size: 14px;
            margin: 0;
        }

        .add-role-btn .hidden-xs {
            display: none !important;
        }

        .widget-body {
            padding: 0;
            margin: 0;
        }

        .widget-main {
            padding: 0;
            margin: 0;
        }

        #roles_container {
            display: flex !important;
            flex-direction: row !important;
            flex-wrap: nowrap !important;
            overflow-x: auto;
            overflow-y: hidden;
            -webkit-overflow-scrolling: touch;
            margin: 0 !important;
            padding: 10px 10px 10px 10px;
            gap: 10px;
            width: 100%;
        }

        #roles_container .role-item {
            flex: 0 0 auto !important;
            width: 280px !important;
            max-width: 280px !important;
            min-width: 280px;
            padding: 0 !important;
            margin: 0 !important;
            float: none !important;
        }

        .role-card {
            margin-bottom: 0;
            padding: 12px;
            height: 100%;
        }

        .role-header {
            flex-direction: row;
            align-items: center;
            gap: 8px;
            padding: 0 0 10px 0;
            margin: 0 0 10px 0;
        }

        .role-name {
            font-size: 14px;
            flex-wrap: wrap;
            flex: 1;
            min-width: 0;
        }

        .stat-row {
            flex-direction: column;
            gap: 8px;
            margin: 0 0 8px 0;
            padding: 0;
        }

        .stat-row:last-child {
            margin-bottom: 0;
        }

        .stat-item {
            width: 100%;
            margin: 0;
            padding: 0;
        }

        .breakdown-stats {
            grid-template-columns: repeat(2, 1fr);
            gap: 5px;
        }

        .action-buttons1 {
            flex-direction: column;
            width: 100%;
            margin: 0;
            padding: 0;
        }

        .action-buttons1 .btn {
            width: 100%;
            margin: 0;
        }

        .action-buttons1 .btn:not(:last-child) {
            margin-bottom: 5px;
        }

        .role-stats {
            font-size: 11px;
            margin: 10px 0;
            padding: 0;
        }

        .permission-breakdown {
            padding: 8px;
            margin: 10px 0;
        }

        .breakdown-item {
            padding: 8px 5px;
            margin: 0;
        }

        .breakdown-item:last-child {
            margin-bottom: 0;
        }

        .breakdown-count {
            font-size: 12px;
        }

        .breakdown-label {
            font-size: 8px;
        }

        .ai-insights {
            padding: 8px;
            margin: 10px 0;
        }

        .insight-item {
            font-size: 10px;
            padding: 4px 6px;
            margin: 0 0 5px 0;
        }

        .insight-item:last-child {
            margin-bottom: 0;
        }

    }

    @media (max-width: 480px) {
        .widget-header {
            padding: 8px 8px 5px 8px;
        }

        .widget-title {
            display: none !important;
        }

        .add-role-btn {
            padding: 6px 8px;
            font-size: 11px;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 32px;
        }

        .add-role-btn .ace-icon {
            font-size: 13px;
            margin: 0;
        }

        .add-role-btn .hidden-xs {
            display: none !important;
        }

        .widget-main {
            padding: 0;
        }

        #roles_container {
            padding: 8px 8px 8px 8px;
            gap: 8px;
        }

        #roles_container .role-item {
            width: 260px !important;
            max-width: 260px !important;
            min-width: 260px;
        }

        .role-card {
            padding: 10px;
            margin-bottom: 0;
        }

        .role-name {
            font-size: 13px;
            flex: 1;
            min-width: 0;
        }

        .breakdown-stats {
            grid-template-columns: 1fr;
        }

        .stat-item {
            font-size: 11px;
            margin: 0;
            padding: 0;
        }

        .role-header {
            padding: 0 0 8px 0;
            margin: 0 0 8px 0;
            gap: 6px;
        }

        .role-description {
            margin: 0 0 8px 0;
            padding: 6px;
        }

        .permission-breakdown {
            padding: 6px;
            margin: 8px 0;
        }

        .ai-insights {
            padding: 6px;
            margin: 8px 0;
        }
    }

    /* Make modals responsive */
    @media (max-width: 767px) {
        .alert {
            margin: 0 0 15px 0 !important;
            padding: 15px !important;
        }

        .alert h4 {
            font-size: 16px;
        }

        .alert .fa-3x {
            font-size: 2em !important;
        }

        .swal2-popup {
            width: 95% !important;
            max-width: 100% !important;
            margin: 10px !important;
            padding: 15px !important;
        }

        .swal2-html-container {
            padding: 10px !important;
        }
    }

    @media (max-width: 480px) {
        .alert {
            padding: 12px !important;
        }

        .alert h4 {
            font-size: 14px;
            margin: 10px 0 8px 0 !important;
        }

        .alert .fa-3x {
            font-size: 1.5em !important;
        }
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    function openRoleModal(roleData = null) {
        const isEdit = roleData !== null;
        const title = isEdit ? 'Update Role' : 'New Role';
        const roleId = isEdit ? roleData.id : '';
        const roleName = isEdit ? roleData.name : '';
        const roleDescription = isEdit ? (roleData.description || '') : '';
        const roleActive = isEdit ? (roleData.active === '1' || roleData.active === 1) : false;

        Swal.fire({
            title: title,
            html: `
                <form id="roleForm">
                    <input type="hidden" id="swal_role_id" value="${roleId}">
                    <div style="text-align: left; margin-bottom: 15px;">
                        <label for="swal_role_name" style="display: block; margin-bottom: 5px; font-weight: bold;">Role Name <span style="color: red;">*</span></label>
                        <input type="text" id="swal_role_name" class="swal2-input" placeholder="Enter role name" value="${roleName}" required style="width: 90%;">
                    </div>
                    <div style="text-align: left; margin-bottom: 15px;">
                        <label for="swal_role_description" style="display: block; margin-bottom: 5px; font-weight: bold;">Description</label>
                        <textarea id="swal_role_description" class="swal2-textarea" placeholder="Enter description" maxlength="256" style="width: 90%; min-height: 80px; resize: vertical;">${roleDescription}</textarea>
                    </div>
                    <div style="text-align: left; margin-bottom: 10px;">
                        <label style="display: flex; align-items: center; cursor: pointer;">
                            <input type="checkbox" id="swal_role_active" ${roleActive ? 'checked' : ''} style="margin-right: 8px; width: 18px; height: 18px;">
                            <span>Active</span>
                        </label>
                    </div>
                </form>
            `,
            width: window.innerWidth <= 767 ? '95%' : '600px',
            showCancelButton: true,
            confirmButtonText: isEdit ? 'Update Role' : 'Create Role',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#6c757d',
            focusConfirm: false,
            preConfirm: () => {
                const name = document.getElementById('swal_role_name').value.trim();
                const description = document.getElementById('swal_role_description').value.trim();
                const active = document.getElementById('swal_role_active').checked;

                if (!name) {
                    Swal.showValidationMessage('Role name is required');
                    return false;
                }

                return {
                    role_id: document.getElementById('swal_role_id').value,
                    role_name: name,
                    role_description: description,
                    role_view1: active ? '1' : '0'
                };
            },
            didOpen: () => {
                // Focus on role name input
                setTimeout(() => {
                    document.getElementById('swal_role_name').focus();
                }, 100);
            }
        }).then((result) => {
            if (result.isConfirmed && result.value) {
                saveRole(result.value);
            }
        });
    }

    function saveRole(formData) {
        // Show loading
        Swal.fire({
            title: 'Processing...',
            text: 'Please wait',
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        // Prepare FormData
        const data = new FormData();
        data.append('_csrf', '<?= Yii::$app->request->getCsrfToken() ?>');
        data.append('role_id', formData.role_id);
        data.append('role_name', formData.role_name);
        data.append('role_description', formData.role_description);
        if (formData.role_view1 === '1') {
            data.append('role_view1', '1');
        }

        // Send AJAX request
        fetch('index.php?r=config/role', {
                method: 'POST',
                body: data
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: data.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: data.message || 'An error occurred. Please try again.'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'An error occurred. Please try again.'
                });
            });
    }
</script>