<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Fee Collection</a>
                </li>
                <li class="active">Fee Discount</li>
            </ul>
        </div>

        <div class="page-content">
            <!-- Flash Messages -->
            <?php if (Yii::$app->session->hasFlash('success')): ?>
            <div class="alert alert-success" id="success-message">
                <button type="button" class="close" data-dismiss="alert">
                    <i class="ace-icon fa fa-times"></i>
                </button>
                <?= Yii::$app->session->getFlash('success') ?>
            </div>
            <?php endif; ?>

            <?php if (Yii::$app->session->hasFlash('error')): ?>
            <div class="alert alert-danger" id="error-message">
                <button type="button" class="close" data-dismiss="alert">
                    <i class="ace-icon fa fa-times"></i>
                </button>
                <?= Yii::$app->session->getFlash('error') ?>
            </div>
            <?php endif; ?>

            <div class="row">
                <!-- Add Fee Type Form -->
                <div class="col-sm-3">
                    <div class="widget-box">
                        <div class="widget-header">
                            <h4 class="widget-title lighter smaller">
                                Add Fees Discount
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-8">
                                <form action="index.php?r=fee/discount" method="post" id="fee-type-form">
                                    <input type="hidden" name="_csrf"
                                        value="<?= Yii::$app->request->getCsrfToken() ?>" />
                                    <input type="hidden" id="id" name="discount_id" class="form-control">

                                    <div class="form-group">
                                        <label for="name">Type</label>
                                        <input type="text" id="name" name="name" class="form-control"
                                            placeholder="Enter fee name" required>
                                        <span class="help-block">Enter Title for this Discount Type</span>
                                    </div>
                                    <div class="form-group">
                                        <label for="code">Code</label>
                                        <input type="text" id="code" name="discount_code" class="form-control"
                                            placeholder="Enter fee code" required>
                                        <span class="help-block">Enter Code for this Discount Type</span>
                                    </div>
                                    <div class="form-group">
                                        <label for="discountType">Discount Type</label>
                                        <div>
                                            <label>
                                                <input type="radio" name="discount_type" value="Fix Amount"
                                                    id="fixAmountRadio"> Fix Amount
                                            </label>
                                            <label>
                                                <input type="radio" name="discount_type" value="Percentage"
                                                    id="percentageRadio"> Percentage
                                            </label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="value">Value</label>
                                        <input type="number" min="0" id="value" name="discount_value"
                                            class="form-control" placeholder="Enter value" required>
                                        <span class="help-block">Enter Value for this Discount Type</span>
                                    </div>
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-primary btn-block">Save Discount
                                            Type</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Fee Types List -->
                <div class="col-sm-9">
                    <div class="widget-box">
                        <div class="widget-header">
                            <h4 class="widget-title lighter smaller">
                                Fee Discounts
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-2">
                                <table id="permissions-table" class="table table-striped table-bordered table-hover">
                                    <thead class="thin-border-bottom">
                                        <tr>
                                            <th>Id</th>
                                            <th>Name</th>
                                            <th>Code</th>
                                            <th>Type</th>
                                            <th>Value</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($fee_discount as $discount): ?>
                                        <tr id="<?= htmlspecialchars($discount['discount_id']); ?>">
                                            <td><?= htmlspecialchars($discount['discount_id']); ?></td>
                                            <td><?= htmlspecialchars($discount['name']); ?></td>
                                            <td><?= htmlspecialchars($discount['discount_code']); ?></td>
                                            <td><?= htmlspecialchars($discount['discount_type']); ?></td>
                                            <td><?= htmlspecialchars($discount['discount_value']); ?></td>
                                            <td>
                                                <div class="hidden-sm hidden-xs action-buttons">
                                                    <a class="blue"
                                                        onclick='editFeeType(<?= json_encode($discount) ?>)'>
                                                        <i class="ace-icon fa fa-pencil bigger-130"></i>
                                                    </a>
                                                    <a class="red" href="javascript:void(0);"
                                                        onclick="confirmDelete('<?= $discount['discount_id'] ?>')">
                                                        <i class="ace-icon fa fa-trash bigger-130"></i>
                                                    </a>
                                                </div>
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
        </div><!-- /.page-content -->
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
var csrfToken = '<?= Yii::$app->request->getCsrfToken() ?>'; // Store the CSRF token in a variable

function editFeeType(type) {
    document.getElementById('id').value = type.discount_id;
    document.getElementById('name').value = type.name;
    document.getElementById('code').value = type.discount_code;
    document.getElementById('value').value = type.discount_value;


    // Check the appropriate radio button
    if (type.discount_type === 'Fix Amount') {
        document.getElementById('fixAmountRadio').checked = true;
    } else if (type.discount_type === 'Percentage') {
        document.getElementById('percentageRadio').checked = true;
    }

    // Scroll to the form
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
}

function confirmDelete(discountId) {
    if (confirm('Are you sure you want to delete this fee type?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'index.php?r=fee/group';

        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_csrf';
        csrfInput.value = csrfToken;

        const deleteInput = document.createElement('input');
        deleteInput.type = 'hidden';
        deleteInput.name = 'delete_row';
        deleteInput.value = 'true';

        const idInput = document.createElement('input');
        idInput.type = 'hidden';
        idInput.name = 'discount_id';
        idInput.value = discountId;

        form.appendChild(csrfInput);
        form.appendChild(deleteInput);
        form.appendChild(idInput);

        document.body.appendChild(form);
        form.submit();
    }
}
</script>