<?php

use yii\helpers\Html;
use yii\helpers\Url;
?>


<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="<?= Url::to(['site/index']) ?>">Home</a>
                </li>
                <li class="active">Noticeboard</li>
            </ul>
            <?php if ($permissions): ?>
            <div class="widget-toolbar">
                <span class="input-icon">
                    <a href="<?= Url::to(['noticeboard/create']) ?>">
                        <button type="button" class="btn btn-sm btn-success">
                            Add Notice
                        </button>
                    </a>
                </span>
            </div>
            <?php endif; ?>
        </div>

        <div class="page-content">
            <!-- Overall Stats Section -->
            <div class="profile-user-info profile-user-info-striped"
                style="margin-top: 20px; font-size: smaller; margin:5px;margin-right:10px; width: 40%;">
                <div class="profile-info-name" style="width:8%;">Active Notices:</div>
                <div class="profile-info-value" style="width:8%;"><span><?= $stats['total_active'] ?></span></div>
                <div class="profile-info-name" style="width:8%;">Urgent:</div>
                <div class="profile-info-value" style="width:8%;"><span><?= $stats['urgent'] ?></span></div>
                <div class="profile-info-name" style="width:8%;">Total Views:</div>
                <div class="profile-info-value" style="width:8%;">
                    <span><?= number_format($stats['total_views']) ?></span>
                </div>
            </div>

            <!-- Search Filters -->
            <form id="searchForm" onsubmit="return false;">
                <fieldset>
                    <div class="row" style="display: flex; align-items: center; padding: 15px;">
                        <div class="col-sm-2">
                            <label>Title / Description</label>
                            <input type="text" class="form-control" id="filter_search" name="search"
                                placeholder="Enter keywords" value="" />
                        </div>
                        <div class="col-sm-2">
                            <label>Category</label>
                            <select class="chosen-select form-control" id="filter_category"
                                data-placeholder="Select Category" name="category">
                                <option value="">All Categories</option>
                                <option value="general">General</option>
                                <option value="academic">Academic</option>
                                <option value="events">Events</option>
                                <option value="exams">Exams</option>
                                <option value="reminders">Reminders</option>
                                <option value="holiday">Holiday</option>
                                <option value="policy">Policy</option>
                                <option value="homework">Homework</option>
                            </select>
                        </div>
                        <div class="col-sm-2">
                            <label>Priority</label>
                            <select class="chosen-select form-control" id="filter_priority"
                                data-placeholder="Select Priority" name="priority">
                                <option value="">All Priorities</option>
                                <option value="urgent">Urgent</option>
                                <option value="important">Important</option>
                                <option value="normal">Normal</option>
                            </select>
                        </div>
                        <div class="col-sm-2">
                            <label>Status</label>
                            <select class="chosen-select form-control" id="filter_status"
                                data-placeholder="Select Status" name="status">
                                <option value="">All Status</option>
                                <option value="active">Active</option>
                                <option value="scheduled">Scheduled</option>
                                <option value="expired">Expired</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                        <div class="col-sm-2" style="margin-top: 28px">
                            <button type="button" class="btn btn-purple btn-sm" onclick="applyFilters()">
                                <span class="ace-icon fa fa-search icon-on-left"></span>
                                Search
                            </button>
                            <button type="button" class="btn btn-default btn-sm" onclick="clearFilters()">
                                <span class="ace-icon fa fa-times icon-on-left"></span>
                                Clear
                            </button>
                        </div>
                    </div>
                </fieldset>
            </form>
            <div class="hr hr-18 dotted hr-double"></div>

            <!-- Results Count -->
            <div style="padding: 10px 15px; background: #F5F5F5; margin-bottom: 10px; border-radius: 4px;">
                <span class="text-muted">
                    <i class="fa fa-bullhorn"></i>
                    Showing <strong id="results_count"><?= count($notices) ?></strong> notices
                </span>
            </div>

            <div class="modal-body" style="padding: 5px">
                <div style="position: relative;">
                    <!-- Table Overlay with Spinner -->
                    <div id="table-spinner"
                        style="display: none; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(255, 255, 255, 0.8); z-index: 10; text-align: center; padding-top: 150px;">
                        <i class="ace-icon fa fa-spinner fa-spin blue" style="font-size: 48px;"></i>
                    </div>

                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Priority</th>
                                <th>Target</th>
                                <th>Start Date</th>
                                <th>Views</th>
                                <th>Status</th>
                                <?php if ($permissions): ?>
                                <th><a data-action="reload" onclick="location.reload()"><i
                                            class="ace-icon fa fa-refresh"></i></a></th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody id="noticesTableBody">
                            <?php if (count($notices) > 0) {
                                foreach ($notices as $notice): ?>
                            <tr>
                                <td class="center"><?= $notice['id'] ?></td>
                                <td>
                                    <?php if ($notice['is_pinned']): ?>
                                    <i class="ace-icon fa fa-thumb-tack blue"></i>
                                    <?php endif; ?>
                                    <a href="<?= Url::to(['noticeboard/view', 'id' => $notice['id']]) ?>">
                                        <?= Html::encode($notice['title']) ?>
                                    </a>
                                </td>
                                <td>
                                    <span class="label label-info"><?= ucfirst($notice['category']) ?></span>
                                </td>
                                <td>
                                    <span
                                        class="label <?= $notice['priority'] == 'urgent' ? 'label-danger' : ($notice['priority'] == 'important' ? 'label-warning' : 'label-success') ?>">
                                        <?= ucfirst($notice['priority']) ?>
                                    </span>
                                </td>
                                <td><?= ucfirst($notice['target_audience']) ?></td>
                                <td><?= date('M d, Y', strtotime($notice['start_date'])) ?></td>
                                <td><i class="fa fa-eye"></i> <?= $notice['views_count'] ?></td>
                                <td>
                                    <?php if ($notice['is_active']): ?>
                                    <span class="label label-success">Active</span>
                                    <?php else: ?>
                                    <span class="label label-default">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <?php if ($permissions): ?>
                                <td>
                                    <div class="hidden-sm hidden-xs action-buttons">
                                        <a class="blue"
                                            href="<?= Url::to(['noticeboard/view', 'id' => $notice['id']]) ?>"
                                            title="View">
                                            <i class="ace-icon fa fa-eye bigger-130"></i>
                                        </a>
                                        <a class="green"
                                            href="<?= Url::to(['noticeboard/edit', 'id' => $notice['id']]) ?>"
                                            title="Edit">
                                            <i class="ace-icon fa fa-pencil bigger-130"></i>
                                        </a>
                                        <a class="red" href="javascript:void(0);"
                                            onclick="deleteNotice(<?= $notice['id'] ?>)" title="Delete">
                                            <i class="ace-icon fa fa-trash-o bigger-130"></i>
                                        </a>
                                    </div>
                                </td>
                                <?php endif; ?>
                            </tr>
                            <?php endforeach;
                            } else { ?>
                            <tr class="odd">
                                <td valign="top" colspan="9" class="dataTables_empty center text-muted">
                                    <i class="fa fa-info-circle"></i> No notices found
                                    <?php if ($permissions): ?>
                                    <br><a href="<?= Url::to(['noticeboard/create']) ?>">Create your first notice</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// Check for flash messages
<?php if (Yii::$app->session->hasFlash('success')): ?>
Swal.fire({
    icon: 'success',
    title: 'Success!',
    text: '<?= Yii::$app->session->getFlash('success') ?>',
    timer: 3000,
    showConfirmButton: false
});
<?php endif; ?>

<?php if (Yii::$app->session->hasFlash('error')): ?>
Swal.fire({
    icon: 'error',
    title: 'Error!',
    text: '<?= Yii::$app->session->getFlash('error') ?>',
    timer: 3000,
    showConfirmButton: false
});
<?php endif; ?>

// Store all notices data for client-side filtering
const noticesData = [
    <?php foreach ($notices as $notice): ?> {
        id: "<?= $notice['id'] ?>",
        title: "<?= addslashes(Html::encode($notice['title'])) ?>",
        category: "<?= $notice['category'] ?>",
        priority: "<?= $notice['priority'] ?>",
        target_audience: "<?= $notice['target_audience'] ?>",
        start_date: "<?= date('M d, Y', strtotime($notice['start_date'])) ?>",
        views_count: "<?= $notice['views_count'] ?>",
        is_active: <?= $notice['is_active'] ? 'true' : 'false' ?>,
        is_pinned: <?= $notice['is_pinned'] ? 'true' : 'false' ?>,
        description: "<?= addslashes(Html::encode(strip_tags($notice['description']))) ?>"
    },
    <?php endforeach; ?>
];

const hasPermissions = <?= $permissions ? 'true' : 'false' ?>;

// Show spinner
function showSpinner() {
    document.getElementById('table-spinner').style.display = 'block';
}

// Hide spinner
function hideSpinner() {
    document.getElementById('table-spinner').style.display = 'none';
}

// Apply filters without page refresh
function applyFilters() {
    showSpinner();

    // Get filter values
    const searchFilter = document.getElementById('filter_search').value.toLowerCase();
    const categoryFilter = document.getElementById('filter_category').value.toLowerCase();
    const priorityFilter = document.getElementById('filter_priority').value.toLowerCase();
    const statusFilter = document.getElementById('filter_status').value.toLowerCase();

    // Filter the notices data
    const filteredData = noticesData.filter(notice => {
        const matchSearch = !searchFilter ||
            notice.title.toLowerCase().includes(searchFilter) ||
            notice.description.toLowerCase().includes(searchFilter);

        const matchCategory = !categoryFilter ||
            notice.category.toLowerCase() === categoryFilter;

        const matchPriority = !priorityFilter ||
            notice.priority.toLowerCase() === priorityFilter;

        const matchStatus = !statusFilter ||
            (statusFilter === 'active' && notice.is_active) ||
            (statusFilter === 'inactive' && !notice.is_active);

        return matchSearch && matchCategory && matchPriority && matchStatus;
    });

    // Render filtered results
    setTimeout(() => {
        renderTable(filteredData);
        hideSpinner();
    }, 300);
}

// Clear all filters without page refresh
function clearFilters() {
    document.getElementById('filter_search').value = '';

    // Update chosen selects
    $('#filter_category').val('').trigger('chosen:updated');
    $('#filter_priority').val('').trigger('chosen:updated');
    $('#filter_status').val('').trigger('chosen:updated');

    // Show all notices
    renderTable(noticesData);
}

// Function to render the table
const renderTable = (data) => {
    const tableBody = document.getElementById('noticesTableBody');
    tableBody.innerHTML = '';

    // Update results count
    document.getElementById('results_count').textContent = data.length;

    if (data.length > 0) {
        data.forEach((notice) => {
            const priorityClass = notice.priority === 'urgent' ? 'label-danger' : (notice.priority ===
                'important' ? 'label-warning' : 'label-success');
            const statusBadge = notice.is_active ? '<span class="label label-success">Active</span>' :
                '<span class="label label-default">Inactive</span>';
            const pinIcon = notice.is_pinned ? '<i class="ace-icon fa fa-thumb-tack blue"></i> ' : '';

            tableBody.innerHTML += `
                <tr>
                    <td class="center">${notice.id}</td>
                    <td>
                        ${pinIcon}
                        <a href="index.php?r=noticeboard/view&id=${notice.id}">${notice.title}</a>
                    </td>
                    <td><span class="label label-info">${notice.category.charAt(0).toUpperCase() + notice.category.slice(1)}</span></td>
                    <td><span class="label ${priorityClass}">${notice.priority.charAt(0).toUpperCase() + notice.priority.slice(1)}</span></td>
                    <td>${notice.target_audience.charAt(0).toUpperCase() + notice.target_audience.slice(1)}</td>
                    <td>${notice.start_date}</td>
                    <td><i class="fa fa-eye"></i> ${notice.views_count}</td>
                    <td>${statusBadge}</td>
                    ${hasPermissions ? `
                    <td>
                        <div class="hidden-sm hidden-xs action-buttons">
                            <a class="blue" href="index.php?r=noticeboard/view&id=${notice.id}" title="View">
                                <i class="ace-icon fa fa-eye bigger-130"></i>
                            </a>
                            <a class="green" href="index.php?r=noticeboard/edit&id=${notice.id}" title="Edit">
                                <i class="ace-icon fa fa-pencil bigger-130"></i>
                            </a>
                            <a class="red" href="javascript:void(0);" onclick="deleteNotice(${notice.id})" title="Delete">
                                <i class="ace-icon fa fa-trash-o bigger-130"></i>
                            </a>
                        </div>
                    </td>` : ''}
                </tr>`;
        });
    } else {
        const colspan = hasPermissions ? 9 : 8;
        tableBody.innerHTML =
            `<tr><td colspan="${colspan}" class="center text-muted"><i class="fa fa-info-circle"></i> No notices found matching your filters</td></tr>`;
    }
};

// Add event listeners for real-time filtering
document.addEventListener('DOMContentLoaded', function() {
    hideSpinner();

    // Real-time filter on search input
    document.getElementById('filter_search').addEventListener('keyup', applyFilters);

    // Real-time filter on dropdowns
    $('#filter_category').on('change', applyFilters);
    $('#filter_priority').on('change', applyFilters);
    $('#filter_status').on('change', applyFilters);

    // Initial rendering of the table
    renderTable(noticesData);
});

// Delete notice
function deleteNotice(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            showSpinner();
            $.ajax({
                url: '<?= Url::to(['noticeboard/delete']) ?>',
                type: 'POST',
                data: {
                    id: id
                },
                success: function(response) {
                    hideSpinner();
                    Swal.fire(
                        'Deleted!',
                        'Notice has been deleted.',
                        'success'
                    ).then(() => {
                        location.reload();
                    });
                },
                error: function() {
                    hideSpinner();
                    Swal.fire(
                        'Error!',
                        'There was an error deleting the notice.',
                        'error'
                    );
                }
            });
        }
    });
}
</script>