<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Fee Collection</a>
                </li>
                <li class="active">Fee Type</li>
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
                    <div class="widget-box ">
                        <div class="widget-header">
                            <h4 class="widget-title lighter smaller">
                                Add Fees Type
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-8">
                                <form action="index.php?r=fee/type" method="post" id="fee-type-form">
                                    <input type="hidden" name="_csrf"
                                        value="<?= Yii::$app->request->getCsrfToken() ?>" />
                                    <input type="hidden" id="id" name="fee_type_id" class="form-control">

                                    <div class="form-group">
                                        <label for="name">Fee Name</label>
                                        <input type="text" id="name" name="name" class="form-control"
                                            placeholder="Enter fee name" required>
                                        <span class="help-block">Enter Title for this Type</span>
                                    </div>
                                    <div class="form-group">
                                        <label for="fee_code">Fee Code</label>
                                        <input type="text" id="fee_code" name="fee_code" class="form-control"
                                            placeholder="Enter fee code" required>
                                        <span class="help-block">Enter Code for this Type</span>
                                    </div>
                                    <div class="form-group">
                                        <label for="description">Description</label>
                                        <textarea id="description" name="description" class="form-control"
                                            placeholder="Enter description (optional)"></textarea>
                                        <span class="help-block">Enter Short Description</span>
                                    </div>
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-primary btn-block">Save Fee Type</button>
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
                                Fees Type List
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-2">
                                <table id="permissions-table" class="table table-striped table-bordered table-hover">
                                    <thead class="thin-border-bottom">
                                        <tr>
                                            <th>Id</th>
                                            <th>Name</th>
                                            <th>Fees Code</th>
                                            <th>Description</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($fee_types as $type): ?>
                                        <tr id="<?= htmlspecialchars($type['fee_type_id']); ?>">
                                            <td><?= htmlspecialchars($type['fee_type_id']); ?></td>
                                            <td><?= htmlspecialchars($type['name']); ?></td>
                                            <td><?= htmlspecialchars($type['fee_code']); ?></td>
                                            <td><?= htmlspecialchars($type['description']); ?></td>
                                            <td>
                                                <form action="index.php?r=fee/type" method="POST" id="delete-form">
                                                    <input type="hidden" name="_csrf"
                                                        value="<?= Yii::$app->request->getCsrfToken() ?>" />
                                                    <input type="hidden" name="delete_row" value="true" />
                                                    <input type="hidden" name="fee_type_id"
                                                        value="<?= htmlspecialchars($type['fee_type_id']); ?>" />
                                                    <div class="hidden-sm hidden-xs action-buttons">
                                                        <a class="blue"
                                                            onclick='editFeeType(<?= json_encode($type) ?>)'>
                                                            <i class="ace-icon fa fa-pencil bigger-130"></i>
                                                        </a>
                                                        <a class="red" href="javascript:void(0);"
                                                            onclick="confirmDelete()">
                                                            <i class="ace-icon fa fa-trash bigger-130"></i>
                                                        </a>
                                                    </div>
                                                </form>

                                                <script>
                                                function confirmDelete() {
                                                    // Show confirmation dialog
                                                    if (confirm('Are you sure you want to delete this fee type?')) {
                                                        // Submit the form if confirmed
                                                        document.getElementById('delete-form').submit();
                                                    }
                                                }
                                                </script>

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

<!-- JavaScript -->
<script>
var csrfToken = '<?= Yii::$app->request->getCsrfToken() ?>'; // Store the CSRF token in a variable

function editFeeType(type) {
    document.getElementById('id').value = type.fee_type_id;
    document.getElementById('name').value = type.name;
    document.getElementById('fee_code').value = type.fee_code;
    document.getElementById('description').value = type.description;

    // Scroll to the form
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
}

function deleteFeeType(id) {
    if (confirm('Are you sure you want to delete this fee type?')) {
        $.ajax({
            type: 'POST',
            url: 'index.php?r=fee/type',
            data: {
                '_csrf': csrfToken, // Use the CSRF token variable
                'fee_type_id': id,
                'delet_row': true
            },
            success: function(response) {
                if (response === 'success') {
                    // Remove the row from the table
                    document.getElementById(id).remove();
                } else {
                    alert('Failed to delete fee type.');
                }
            },
            error: function(xhr, status, error) {
                alert('An error occurred while deleting the fee type. Please try again.');
            }
        });
    }
}
</script>