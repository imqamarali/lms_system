<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php?r=fee/index">Fee Management</a>
                </li>
                <li class="active">Fee Groups</li>
            </ul>

            <div class="nav-search" id="nav-search">
                <span class="input-icon">
                    <button type="button" class="btn btn-success btn-sm"
                        onclick="window.location.href='index.php?r=fee/index'">
                        <span class="ace-icon fa fa-arrow-left icon-on-right bigger-110"></span>
                        Back to Dashboard
                    </button>
                </span>
            </div>
        </div>

        <div class="page-content">
            <div id="searchForm">
                <fieldset>
                    <div class="row" style="display: flex; align-items: center;">
                        <div class="col-sm-4">
                            <label>Group Name</label>
                            <input type="text" class="form-control" id="search_name"
                                placeholder="Search by group name" />
                        </div>
                        <div class="col-sm-2" style="display:flex;flex-direction: column;">
                            <label style="color: transparent">Reset</label>
                            <button type="button" class="btn btn-default btn-sm" onclick="resetFilter()">
                                <span class="ace-icon fa fa-refresh icon-on-right bigger-110"></span>
                                Reset
                            </button>
                        </div>
                    </div>
                </fieldset>
            </div>
            <div class="hr hr-18 dotted hr-double"></div>

            <div class="col-sm-12">
                <div class="row">
                    <!-- Add/Edit Form -->
                    <div class="col-sm-4">
                        <div class="widget-box">
                            <div class="widget-header">
                                <h4 class="widget-title lighter smaller">
                                    <i class="ace-icon fa fa-plus"></i>
                                    Manage Fee Group
                                </h4>
                            </div>
                            <div class="widget-body">
                                <div class="widget-main padding-8">
                                    <form action="index.php?r=fee/group" method="post" id="fee-group-form">
                                        <input type="hidden" name="_csrf"
                                            value="<?= Yii::$app->request->getCsrfToken() ?>" />
                                        <input type="hidden" id="fee_group_id" name="fee_group_id">

                                        <div class="form-group">
                                            <label for="name">Group Name <span class="text-danger">*</span></label>
                                            <input type="text" id="name" name="name" class="form-control"
                                                placeholder="e.g., Class 1 Monthly Fee" required>
                                            <span class="help-block">Descriptive name for the fee group</span>
                                        </div>

                                        <div class="form-group">
                                            <label for="description">Description</label>
                                            <textarea id="description" name="description" class="form-control" rows="4"
                                                placeholder="Optional description"></textarea>
                                        </div>

                                        <div class="form-group">
                                            <button type="submit" class="btn btn-success btn-block">
                                                <i class="ace-icon fa fa-save"></i>
                                                Save Fee Group
                                            </button>
                                            <button type="button" class="btn btn-default btn-block"
                                                onclick="resetForm()">
                                                <i class="ace-icon fa fa-refresh"></i>
                                                Reset Form
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Fee Groups List -->
                    <div class="col-sm-8">
                        <div class="widget-box">
                            <div class="widget-header">
                                <h4 class="widget-title lighter smaller">
                                    <i class="ace-icon fa fa-object-group"></i>
                                    Fee Groups List
                                </h4>
                            </div>
                            <div class="widget-body">
                                <div class="widget-main padding-4">
                                    <table id="fee-groups-table" class="table table-striped table-bordered table-hover">
                                        <thead class="thin-border-bottom">
                                            <tr>
                                                <th>Sr #</th>
                                                <th>Group Name</th>
                                                <th>Description</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (empty($fee_groups)): ?>
                                                <tr>
                                                    <td colspan="4" class="text-center">No fee groups found. Add a new one!
                                                    </td>
                                                </tr>
                                            <?php else: ?>
                                                <?php $index = 1;
                                                foreach ($fee_groups as $group): ?>
                                                    <tr data-id="<?= $group['fee_group_id'] ?>">
                                                        <td><?= $index++ ?></td>
                                                        <td><strong><?= htmlspecialchars($group['name']) ?></strong></td>
                                                        <td><?= htmlspecialchars($group['description'] ?? '-') ?></td>
                                                        <td>
                                                            <a href="javascript:void(0);"
                                                                onclick="editRecord(<?= $group['fee_group_id'] ?>)"
                                                                title="Edit">
                                                                <i class="ace-icon fa fa-pencil bigger-130 blue"></i>
                                                            </a>
                                                            <a href="javascript:void(0);"
                                                                onclick="deleteRecord(<?= $group['fee_group_id'] ?>)"
                                                                class="red" title="Delete">
                                                                <i class="ace-icon fa fa-trash-o bigger-130"></i>
                                                            </a>
                                                            <a href="index.php?r=fee/master&group=<?= $group['fee_group_id'] ?>"
                                                                title="Configure">
                                                                <i class="ace-icon fa fa-cogs bigger-130 green"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    let dataTable;

    function editRecord(id) {
        const row = $('tr[data-id="' + id + '"]');
        const cells = row.find('td');

        $('#fee_group_id').val(id);
        $('#name').val(cells.eq(1).text().trim());
        $('#description').val(cells.eq(2).text().trim() === '-' ? '' : cells.eq(2).text().trim());

        $('html, body').animate({
            scrollTop: $("#fee-group-form").offset().top - 100
        }, 500);
    }

    function deleteRecord(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "This will also delete all associated fee masters!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                const form = $('<form>', {
                    'method': 'POST',
                    'action': 'index.php?r=fee/group'
                });

                form.append($('<input>', {
                    'type': 'hidden',
                    'name': '_csrf',
                    'value': '<?= Yii::$app->request->getCsrfToken() ?>'
                }));

                form.append($('<input>', {
                    'type': 'hidden',
                    'name': 'fee_group_id',
                    'value': id
                }));

                form.append($('<input>', {
                    'type': 'hidden',
                    'name': 'delete_row',
                    'value': '1'
                }));

                $('body').append(form);
                form.submit();
            }
        });
    }

    function resetForm() {
        $('#fee-group-form')[0].reset();
        $('#fee_group_id').val('');
    }

    function filterTable() {
        const searchName = $('#search_name').val().toLowerCase();

        dataTable.rows().every(function() {
            const row = this.node();
            const cells = $(row).find('td');
            const name = cells.eq(1).text().toLowerCase();

            const show = !searchName || name.includes(searchName);
            $(row).toggle(show);
        });
    }

    function resetFilter() {
        $('#search_name').val('');
        filterTable();
    }

    $(document).ready(function() {
        dataTable = $('#fee-groups-table').DataTable({
            "pageLength": 25
        });

        // Real-time search without page refresh
        $('#search_name').on('keyup', function() {
            filterTable();
        });
    });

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
</script>