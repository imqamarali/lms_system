<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php?r=fee/index">Fee Management</a>
                </li>
                <li class="active">Fee Types</li>
            </ul>

            <div class="nav-search" id="nav-search">
                <span class="input-icon">
                    <button type="button" class="btn btn-primary btn-sm"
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
                        <div class="col-sm-3">
                            <label>Fee Type Name</label>
                            <input type="text" class="form-control" id="search_name" placeholder="Search by name" />
                        </div>
                        <div class="col-sm-2">
                            <label>Fee Code</label>
                            <input type="text" class="form-control" id="search_code" placeholder="Search by code" />
                        </div>
                        <div class="col-sm-2">
                            <label>Type</label>
                            <select class="form-control" id="search_type">
                                <option value="">All Types</option>
                                <option value="mandatory">Mandatory</option>
                                <option value="optional">Optional</option>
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
                <div class="row">
                    <!-- Add/Edit Form -->
                    <div class="col-sm-4">
                        <div class="widget-box">
                            <div class="widget-header">
                                <h4 class="widget-title lighter smaller">
                                    <i class="ace-icon fa fa-plus"></i>
                                    Manage Fee Type
                                </h4>
                            </div>
                            <div class="widget-body">
                                <div class="widget-main padding-8">
                                    <form action="index.php?r=fee/type" method="post" id="fee-type-form">
                                        <input type="hidden" name="_csrf"
                                            value="<?= Yii::$app->request->getCsrfToken() ?>" />
                                        <input type="hidden" id="fee_type_id" name="fee_type_id">

                                        <div class="form-group">
                                            <label for="name">Fee Type Name <span class="text-danger">*</span></label>
                                            <input type="text" id="name" name="name" class="form-control"
                                                placeholder="e.g., Tuition Fee" required>
                                        </div>

                                        <div class="form-group">
                                            <label for="fee_code">Fee Code <span class="text-danger">*</span></label>
                                            <input type="text" id="fee_code" name="fee_code" class="form-control"
                                                placeholder="e.g., TUITION" required>
                                            <span class="help-block">Unique code for identification</span>
                                        </div>

                                        <div class="form-group">
                                            <label for="description">Description</label>
                                            <textarea id="description" name="description" class="form-control" rows="3"
                                                placeholder="Optional description"></textarea>
                                        </div>

                                        <div class="form-group">
                                            <label for="sort">Sort Order</label>
                                            <input type="number" id="sort" name="sort" class="form-control" value="0"
                                                min="0">
                                            <span class="help-block">Lower number appears first</span>
                                        </div>

                                        <div class="form-group">
                                            <label>
                                                <input type="checkbox" id="is_mandatory" name="is_mandatory" class="ace"
                                                    checked>
                                                <span class="lbl"> Mandatory Fee</span>
                                            </label>
                                        </div>

                                        <div class="form-group">
                                            <button type="submit" class="btn btn-primary btn-block">
                                                <i class="ace-icon fa fa-save"></i>
                                                Save Fee Type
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

                    <!-- Fee Types List -->
                    <div class="col-sm-8">
                        <div class="widget-box">
                            <div class="widget-header">
                                <h4 class="widget-title lighter smaller">
                                    <i class="ace-icon fa fa-list"></i>
                                    Fee Types List
                                </h4>
                            </div>
                            <div class="widget-body">
                                <div class="widget-main padding-4">
                                    <table id="fee-types-table" class="table table-striped table-bordered table-hover">
                                        <thead class="thin-border-bottom">
                                            <tr>
                                                <th>Sr #</th>
                                                <th>Name</th>
                                                <th>Code</th>
                                                <th>Description</th>
                                                <th>Type</th>
                                                <th>Sort</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (empty($fee_types)): ?>
                                                <tr>
                                                    <td colspan="7" class="text-center">No fee types found. Add a new one!
                                                    </td>
                                                </tr>
                                            <?php else: ?>
                                                <?php $index = 1;
                                                foreach ($fee_types as $type): ?>
                                                    <tr data-id="<?= $type['fee_type_id'] ?>">
                                                        <td><?= $index++ ?></td>
                                                        <td><strong><?= htmlspecialchars($type['name']) ?></strong></td>
                                                        <td>
                                                            <span
                                                                class="badge badge-info"><?= htmlspecialchars($type['fee_code']) ?></span>
                                                        </td>
                                                        <td><?= htmlspecialchars($type['description'] ?? '-') ?></td>
                                                        <td>
                                                            <?php if ($type['is_mandatory']): ?>
                                                                <span class="label label-success">Mandatory</span>
                                                            <?php else: ?>
                                                                <span class="label label-default">Optional</span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td><?= $type['sort'] ?></td>
                                                        <td>
                                                            <a href="javascript:void(0);"
                                                                onclick="editRecord(<?= $type['fee_type_id'] ?>)" title="Edit">
                                                                <i class="ace-icon fa fa-pencil bigger-130 blue"></i>
                                                            </a>
                                                            <a href="javascript:void(0);"
                                                                onclick="deleteRecord(<?= $type['fee_type_id'] ?>)" class="red"
                                                                title="Delete">
                                                                <i class="ace-icon fa fa-trash-o bigger-130"></i>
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

        $('#fee_type_id').val(id);
        $('#name').val(cells.eq(1).text().trim());
        $('#fee_code').val(cells.eq(2).find('.badge').text().trim());
        $('#description').val(cells.eq(3).text().trim() === '-' ? '' : cells.eq(3).text().trim());
        $('#sort').val(cells.eq(5).text().trim());

        const isMandatory = cells.eq(4).find('.label-success').length > 0;
        $('#is_mandatory').prop('checked', isMandatory);

        $('html, body').animate({
            scrollTop: $("#fee-type-form").offset().top - 100
        }, 500);
    }

    function deleteRecord(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You want to delete this fee type?",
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
                    'action': 'index.php?r=fee/type'
                });

                form.append($('<input>', {
                    'type': 'hidden',
                    'name': '_csrf',
                    'value': '<?= Yii::$app->request->getCsrfToken() ?>'
                }));

                form.append($('<input>', {
                    'type': 'hidden',
                    'name': 'fee_type_id',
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
        $('#fee-type-form')[0].reset();
        $('#fee_type_id').val('');
        $('#is_mandatory').prop('checked', true);
    }

    function filterTable() {
        const searchName = $('#search_name').val().toLowerCase();
        const searchCode = $('#search_code').val().toLowerCase();
        const searchType = $('#search_type').val();

        dataTable.rows().every(function() {
            const row = this.node();
            const cells = $(row).find('td');

            const name = cells.eq(1).text().toLowerCase();
            const code = cells.eq(2).text().toLowerCase();
            const isMandatory = cells.eq(4).find('.label-success').length > 0;

            let show = true;

            if (searchName && !name.includes(searchName)) show = false;
            if (searchCode && !code.includes(searchCode)) show = false;
            if (searchType === 'mandatory' && !isMandatory) show = false;
            if (searchType === 'optional' && isMandatory) show = false;

            $(row).toggle(show);
        });
    }

    function resetFilter() {
        $('#search_name').val('');
        $('#search_code').val('');
        $('#search_type').val('');
        filterTable();
    }

    $(document).ready(function() {
        dataTable = $('#fee-types-table').DataTable({
            "order": [
                [5, "asc"]
            ],
            "pageLength": 25
        });

        // Real-time search without page refresh
        $('#search_name, #search_code, #search_type').on('keyup change', function() {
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