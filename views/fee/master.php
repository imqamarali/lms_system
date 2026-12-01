<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php?r=fee/index">Fee Management</a>
                </li>
                <li class="active">Fee Master Configuration</li>
            </ul>

            <div class="nav-search" id="nav-search">
                <span class="input-icon">
                    <button type="button" class="btn btn-warning btn-sm"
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
                            <label>Search Fee Group</label>
                            <input type="text" class="form-control" id="search_group"
                                placeholder="Search by group name" />
                        </div>
                        <div class="col-sm-2">
                            <label>Status</label>
                            <select class="form-control" id="search_status">
                                <option value="">All Status</option>
                                <option value="configured">Configured</option>
                                <option value="not_configured">Not Configured</option>
                            </select>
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
                <!-- Add Fee Type to Master Form -->
                <!-- <div class="row">
                    <div class="col-sm-12">
                        <div class="widget-box">
                            <div class="widget-header">
                                <h4 class="widget-title lighter smaller">
                                    <i class="ace-icon fa fa-plus"></i>
                                    Add Fee Type to Master
                                </h4>
                            </div>
                            <div class="widget-body">
                                <div class="widget-main padding-8">
                                    <form action="index.php?r=fee/master" method="post" id="master-form"
                                        class="form-horizontal">
                                        <input type="hidden" name="_csrf"
                                            value="<?= Yii::$app->request->getCsrfToken() ?>" />

                                        <div class="form-group">
                                            <label class="col-sm-2 control-label">Fee Group <span
                                                    class="text-danger">*</span></label>
                                            <div class="col-sm-3">
                                                <select name="fee_group_id" id="fee_group_id" class="form-control"
                                                    required>
                                                    <option value="">Select Fee Group</option>
                                                    <?php foreach ($fee_groups as $group): ?>
                                                    <option value="<?= $group['fee_group_id'] ?>">
                                                        <?= htmlspecialchars($group['name']) ?>
                                                    </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>

                                            <label class="col-sm-2 control-label">Fee Type <span
                                                    class="text-danger">*</span></label>
                                            <div class="col-sm-3">
                                                <select name="fee_type_id" id="fee_type_id" class="form-control"
                                                    required>
                                                    <option value="">Select Fee Type</option>
                                                    <?php foreach ($fee_types as $type): ?>
                                                    <option value="<?= $type['fee_type_id'] ?>">
                                                        <?= htmlspecialchars($type['name']) ?>
                                                        (<?= $type['fee_code'] ?>)
                                                    </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>

                                            <div class="col-sm-2">
                                                <button type="submit" class="btn btn-primary btn-block">
                                                    <i class="ace-icon fa fa-plus"></i> Add
                                                </button>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label class="col-sm-2 control-label">Amount (Rs.) <span
                                                    class="text-danger">*</span></label>
                                            <div class="col-sm-2">
                                                <input type="number" name="amount" class="form-control" step="0.01"
                                                    min="0" required>
                                            </div>

                                            <label class="col-sm-1 control-label">Due Date</label>
                                            <div class="col-sm-2">
                                                <input type="date" name="due_date" class="form-control">
                                            </div>

                                            <label class="col-sm-1 control-label">Fine Type</label>
                                            <div class="col-sm-2">
                                                <select name="fine_type" class="form-control">
                                                    <option value="none">No Fine</option>
                                                    <option value="fixed">Fixed</option>
                                                    <option value="percentage">Percentage</option>
                                                </select>
                                            </div>

                                            <div class="col-sm-2">
                                                <input type="number" name="fine_value" class="form-control"
                                                    placeholder="Fine Value" step="0.01" min="0" value="0">
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label class="col-sm-2 control-label">Grace Days</label>
                                            <div class="col-sm-2">
                                                <input type="number" name="grace_period_days" class="form-control"
                                                    min="0" value="0" placeholder="Days before fine applies">
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> -->

                <!-- Fee Groups with Masters -->
                <div class="row">
                    <div class="col-sm-12">
                        <?php foreach ($fee_groups as $group): ?>
                        <div class="widget-box" style="margin-bottom: 20px;">
                            <div class="widget-header widget-header-flat">
                                <h4 class="widget-title lighter">
                                    <i class="ace-icon fa fa-object-group"></i>
                                    <?= htmlspecialchars($group['name']) ?>
                                    <?php if ($group['fee_master_id']): ?>
                                    <span class="badge badge-success">Configured</span>
                                    <?php else: ?>
                                    <span class="badge badge-warning">Not Configured</span>
                                    <?php endif; ?>
                                </h4>
                                <div class="widget-toolbar">
                                    <?php if ($group['fee_master_id']): ?>
                                    <a href="index.php?r=fee/assigngroup&id=<?= $group['fee_master_id'] ?>"
                                        class="btn btn-success btn-xs">
                                        <i class="ace-icon fa fa-users"></i>
                                        Assign to Students
                                    </a>
                                    <button type="button" class="btn btn-danger btn-xs"
                                        onclick="deleteMaster(<?= $group['fee_master_id'] ?>)">
                                        <i class="ace-icon fa fa-trash-o"></i>
                                        Delete Master
                                    </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="widget-body">
                                <div class="widget-main padding-4">
                                    <?php if ($group['fee_master_id'] && isset($grouped_codes[$group['fee_master_id']])): ?>
                                    <table class="table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Fee Type</th>
                                                <th>Code</th>
                                                <th class="text-right">Amount</th>
                                                <th>Due Day</th>
                                                <th>Fine</th>
                                                <th>Grace Days</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                    $total = 0;
                                                    foreach ($grouped_codes[$group['fee_master_id']] as $code):
                                                        $total += $code['amount'];
                                                    ?>
                                            <tr data-id="<?= $code['fee_master_codes_id'] ?>">
                                                <td><?= htmlspecialchars($code['fee_type_name']) ?></td>
                                                <td><span class="badge badge-info"><?= $code['fee_code'] ?></span></td>
                                                <td class="text-right"><strong>Rs.
                                                        <?= number_format($code['amount'], 2) ?></strong></td>
                                                <td><?= $code['due_day'] ?></td>
                                                <td>
                                                    <?php if ($code['fine_type'] === 'none'): ?>
                                                    <span class="label label-default">No Fine</span>
                                                    <?php elseif ($code['fine_type'] === 'fixed'): ?>
                                                    <span class="label label-warning">Rs.
                                                        <?= $code['fine_value'] ?>/day</span>
                                                    <?php else: ?>
                                                    <span
                                                        class="label label-danger"><?= $code['fine_value'] ?>%/day</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?= $code['grace_period_days'] ?> days</td>
                                                <td>
                                                    <a href="javascript:void(0);"
                                                        onclick="editCode(<?= htmlspecialchars(json_encode($code)) ?>)"
                                                        title="Edit">
                                                        <i class="ace-icon fa fa-pencil bigger-130 blue"></i>
                                                    </a>
                                                    <a href="javascript:void(0);"
                                                        onclick="deleteCode(<?= $code['fee_master_codes_id'] ?>)"
                                                        class="red" title="Delete">
                                                        <i class="ace-icon fa fa-trash-o bigger-130"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                            <tr class="info">
                                                <td colspan="2" class="text-right"><strong>TOTAL AMOUNT:</strong></td>
                                                <td class="text-right"><strong>Rs.
                                                        <?= number_format($total, 2) ?></strong></td>
                                                <td colspan="4"></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <?php else: ?>
                                    <div class="alert alert-warning">
                                        <i class="ace-icon fa fa-exclamation-triangle"></i>
                                        No fee types added yet. Use the form above to add fee types to this group.
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Edit Fee Type</h4>
            </div>
            <form action="index.php?r=fee/master" method="post">
                <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />
                <input type="hidden" name="fee_master_codes_id" id="edit_id">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Fee Type</label>
                        <input type="text" id="edit_name" class="form-control" readonly>
                    </div>
                    <div class="form-group">
                        <label>Amount (Rs.) <span class="text-danger">*</span></label>
                        <input type="number" name="amount" id="edit_amount" class="form-control" step="0.01" required>
                    </div>
                    <div class="form-group">
                        <label>Due Date</label>
                        <input type="date" name="due_date" id="edit_due_date" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Fine Type</label>
                        <select name="fine_type" id="edit_fine_type" class="form-control">
                            <option value="none">No Fine</option>
                            <option value="fixed">Fixed</option>
                            <option value="percentage">Percentage</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Fine Value</label>
                        <input type="number" name="fine_value" id="edit_fine_value" class="form-control" step="0.01">
                    </div>
                    <div class="form-group">
                        <label>Grace Period (Days)</label>
                        <input type="number" name="grace_period_days" id="edit_grace_days" class="form-control" min="0">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editCode(code) {
    $('#edit_id').val(code.fee_master_codes_id);
    $('#edit_name').val(code.fee_type_name);
    $('#edit_amount').val(code.amount);
    $('#edit_due_date').val(code.due_date);
    $('#edit_fine_type').val(code.fine_type);
    $('#edit_fine_value').val(code.fine_value);
    $('#edit_grace_days').val(code.grace_period_days);
    $('#editModal').modal('show');
}

function deleteCode(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You want to remove this fee type?",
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
                'action': 'index.php?r=fee/master'
            });

            form.append($('<input>', {
                'type': 'hidden',
                'name': '_csrf',
                'value': '<?= Yii::$app->request->getCsrfToken() ?>'
            }));

            form.append($('<input>', {
                'type': 'hidden',
                'name': 'fee_master_codes_id',
                'value': id
            }));

            form.append($('<input>', {
                'type': 'hidden',
                'name': 'delete_code',
                'value': '1'
            }));

            $('body').append(form);
            form.submit();
        }
    });
}

function deleteMaster(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "This will delete the entire fee master configuration! This cannot be undone!",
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
                'action': 'index.php?r=fee/master'
            });

            form.append($('<input>', {
                'type': 'hidden',
                'name': '_csrf',
                'value': '<?= Yii::$app->request->getCsrfToken() ?>'
            }));

            form.append($('<input>', {
                'type': 'hidden',
                'name': 'fee_master_id',
                'value': id
            }));

            form.append($('<input>', {
                'type': 'hidden',
                'name': 'delete_master',
                'value': '1'
            }));

            $('body').append(form);
            form.submit();
        }
    });
}

function filterGroups() {
    const searchGroup = $('#search_group').val().toLowerCase();
    const searchStatus = $('#search_status').val();

    $('.widget-box').each(function() {
        const groupName = $(this).find('.widget-title').text().toLowerCase();
        const hasMaster = $(this).find('.badge-success').length > 0;

        let show = true;

        if (searchGroup && !groupName.includes(searchGroup)) {
            show = false;
        }

        if (searchStatus === 'configured' && !hasMaster) {
            show = false;
        }

        if (searchStatus === 'not_configured' && hasMaster) {
            show = false;
        }

        $(this).toggle(show);
    });
}

function resetFilter() {
    $('#search_group').val('');
    $('#search_status').val('');
    filterGroups();
}

// Real-time search without page refresh
$(document).ready(function() {
    $('#search_group, #search_status').on('keyup change', function() {
        filterGroups();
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