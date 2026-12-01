<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php?r=fee/index">Fee Management</a>
                </li>
                <li class="active">Fee Discounts</li>
            </ul>

            <div class="nav-search" id="nav-search">
                <span class="input-icon">
                    <button type="button" class="btn btn-purple btn-sm"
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
                            <label>Discount Name</label>
                            <input type="text" class="form-control" id="search_name" placeholder="Search by name" />
                        </div>
                        <div class="col-sm-2">
                            <label>Discount Code</label>
                            <input type="text" class="form-control" id="search_code" placeholder="Search by code" />
                        </div>
                        <div class="col-sm-2">
                            <label>Type</label>
                            <select class="form-control" id="search_type">
                                <option value="">All Types</option>
                                <option value="percentage">Percentage</option>
                                <option value="fixed">Fixed</option>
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
                                    Manage Discount
                                </h4>
                            </div>
                            <div class="widget-body">
                                <div class="widget-main padding-8">
                                    <form action="index.php?r=fee/discount" method="post" id="discount-form">
                                        <input type="hidden" name="_csrf"
                                            value="<?= Yii::$app->request->getCsrfToken() ?>" />
                                        <input type="hidden" id="discount_id" name="discount_id">

                                        <div class="form-group">
                                            <label for="name">Discount Name <span class="text-danger">*</span></label>
                                            <input type="text" id="name" name="name" class="form-control"
                                                placeholder="e.g., Early Bird Discount" required>
                                        </div>

                                        <div class="form-group">
                                            <label for="discount_code">Discount Code <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" id="discount_code" name="discount_code"
                                                class="form-control" placeholder="e.g., EARLY10" required>
                                            <span class="help-block">Unique code for identification</span>
                                        </div>

                                        <div class="form-group">
                                            <label for="discount_type">Discount Type <span
                                                    class="text-danger">*</span></label>
                                            <select id="discount_type" name="discount_type" class="form-control"
                                                required>
                                                <option value="percentage">Percentage (%)</option>
                                                <option value="fixed">Fixed Amount (Rs.)</option>
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label for="discount_value">Discount Value <span
                                                    class="text-danger">*</span></label>
                                            <input type="number" id="discount_value" name="discount_value"
                                                class="form-control" step="0.01" min="0"
                                                placeholder="e.g., 10 for 10% or 500 for Rs. 500" required>
                                            <span class="help-block" id="value-help">Enter percentage value (e.g., 10
                                                for 10%)</span>
                                        </div>

                                        <div class="form-group">
                                            <label for="description">Description</label>
                                            <textarea id="description" name="description" class="form-control" rows="3"
                                                placeholder="Optional description"></textarea>
                                        </div>

                                        <div class="form-group">
                                            <button type="submit" class="btn btn-purple btn-block">
                                                <i class="ace-icon fa fa-save"></i>
                                                Save Discount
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

                    <!-- Discounts List -->
                    <div class="col-sm-8">
                        <div class="widget-box">
                            <div class="widget-header">
                                <h4 class="widget-title lighter smaller">
                                    <i class="ace-icon fa fa-percent"></i>
                                    Discounts List
                                </h4>
                            </div>
                            <div class="widget-body">
                                <div class="widget-main padding-4">
                                    <table id="discounts-table" class="table table-striped table-bordered table-hover">
                                        <thead class="thin-border-bottom">
                                            <tr>
                                                <th>Sr #</th>
                                                <th>Name</th>
                                                <th>Code</th>
                                                <th>Type</th>
                                                <th>Value</th>
                                                <th>Description</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (empty($fee_discounts)): ?>
                                                <tr>
                                                    <td colspan="7" class="text-center">No discounts found. Add a new one!
                                                    </td>
                                                </tr>
                                            <?php else: ?>
                                                <?php $index = 1;
                                                foreach ($fee_discounts as $discount): ?>
                                                    <tr data-id="<?= $discount['discount_id'] ?>">
                                                        <td><?= $index++ ?></td>
                                                        <td><strong><?= htmlspecialchars($discount['name']) ?></strong></td>
                                                        <td>
                                                            <span
                                                                class="badge badge-purple"><?= htmlspecialchars($discount['discount_code']) ?></span>
                                                        </td>
                                                        <td data-type="<?= $discount['discount_type'] ?>">
                                                            <?php if ($discount['discount_type'] === 'percentage'): ?>
                                                                <span class="label label-info">Percentage</span>
                                                            <?php else: ?>
                                                                <span class="label label-success">Fixed</span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td data-value="<?= $discount['discount_value'] ?>">
                                                            <?php if ($discount['discount_type'] === 'percentage'): ?>
                                                                <strong><?= $discount['discount_value'] ?>%</strong>
                                                            <?php else: ?>
                                                                <strong>Rs.
                                                                    <?= number_format($discount['discount_value'], 2) ?></strong>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td><?= htmlspecialchars($discount['description'] ?? '-') ?></td>
                                                        <td>
                                                            <a href="javascript:void(0);"
                                                                onclick="editRecord(<?= $discount['discount_id'] ?>)"
                                                                title="Edit">
                                                                <i class="ace-icon fa fa-pencil bigger-130 blue"></i>
                                                            </a>
                                                            <a href="javascript:void(0);"
                                                                onclick="deleteRecord(<?= $discount['discount_id'] ?>)"
                                                                class="red" title="Delete">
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

        $('#discount_id').val(id);
        $('#name').val(cells.eq(1).text().trim());
        $('#discount_code').val(cells.eq(2).find('.badge').text().trim());

        const discountType = cells.eq(3).data('type');
        $('#discount_type').val(discountType);
        $('#discount_value').val(cells.eq(4).data('value'));
        $('#description').val(cells.eq(5).text().trim() === '-' ? '' : cells.eq(5).text().trim());

        updateValueHelp();

        $('html, body').animate({
            scrollTop: $("#discount-form").offset().top - 100
        }, 500);
    }

    function deleteRecord(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You want to delete this discount?",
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
                    'action': 'index.php?r=fee/discount'
                });

                form.append($('<input>', {
                    'type': 'hidden',
                    'name': '_csrf',
                    'value': '<?= Yii::$app->request->getCsrfToken() ?>'
                }));

                form.append($('<input>', {
                    'type': 'hidden',
                    'name': 'discount_id',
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
        $('#discount-form')[0].reset();
        $('#discount_id').val('');
        $('#discount_type').val('percentage');
        updateValueHelp();
    }

    function updateValueHelp() {
        const type = $('#discount_type').val();
        if (type === 'percentage') {
            $('#value-help').text('Enter percentage value (e.g., 10 for 10%)');
            $('#discount_value').attr('placeholder', 'e.g., 10 for 10%');
        } else {
            $('#value-help').text('Enter fixed amount (e.g., 500 for Rs. 500)');
            $('#discount_value').attr('placeholder', 'e.g., 500 for Rs. 500');
        }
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
            const type = cells.eq(3).data('type');

            let show = true;

            if (searchName && !name.includes(searchName)) show = false;
            if (searchCode && !code.includes(searchCode)) show = false;
            if (searchType && type !== searchType) show = false;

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
        dataTable = $('#discounts-table').DataTable({
            "pageLength": 25
        });

        $('#discount_type').on('change', updateValueHelp);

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