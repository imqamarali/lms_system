<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Fee Collection</a>
                </li>
                <li class="active">Fee Master</li>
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
                    <div class="widget-box widget-color-blue2">
                        <div class="widget-header">
                            <h4 class="widget-title lighter smaller">
                                Add Fees Master : <?php echo $session['session_name'] ?? 'N/A' ?>
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-8">
                                <form action="index.php?r=fee/master" method="post" id="fee-type-form">
                                    <input type="hidden" name="_csrf"
                                        value="<?= Yii::$app->request->getCsrfToken() ?>" />
                                    <input type="hidden" id="fee_master_id" name="fee_master_id" class="form-control">
                                    <input type="hidden" id="fee_master_codes_id" name="fee_master_codes_id"
                                        class="form-control">

                                    <div class="form-group">
                                        <label for="name">Fee Group</label>
                                        <select class="chosen-select" data-placeholder="Fee Group" id="fee_group"
                                            name="fee_group">
                                            <option value="">Select Fee Group</option>
                                            <?php foreach ($fee_group as $group): ?>
                                            <option value="<?= htmlspecialchars($group['fee_group_id']) ?>">
                                                <?= htmlspecialchars($group['name']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <span class="help-block">Select Fee Group</span>
                                    </div>
                                    <div class="form-group">
                                        <label for="name">Fee Type</label>
                                        <select class="chosen-select" data-placeholder="Fee Group" id="fee_type"
                                            name="fee_type">
                                            <option value="">Select Fee Type</option>
                                            <?php foreach ($fee_type as $type): ?>
                                            <option value="<?= htmlspecialchars($type['fee_type_id']) ?>">
                                                <?= htmlspecialchars($type['name']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <span class="help-block">Select Fee Type</span>
                                    </div>
                                    <div class="form-group">
                                        <label for="code">Due Date</label>
                                        <input type="date" id="date" name="duedate" class="form-control"
                                            placeholder="Select Due Date" required>
                                        <span class="help-block">Select Due date for payment</span>
                                    </div>
                                    <div class="form-group">
                                        <label for="discountType">Fine Type <small>(For Late Payment)</small></label>
                                        <div>
                                            <label>
                                                <input type="radio" name="discount_type" value="None"
                                                    id="fixAmountRadio"> None
                                            </label>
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
                                        <span class="help-block">Enter Value for Fine Type</span>
                                    </div>
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-primary btn-block">Save Master</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Fee Types List -->
                <div class="col-sm-9">
                    <div class="widget-box widget-color-green2">
                        <div class="widget-header">
                            <h4 class="widget-title lighter smaller">
                                Fees Master List : <?php echo $session['session_name'] ?? 'N/A' ?>
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-2">
                                <table id="permissions-table" class="table table-striped table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th rowspan="2">Id</th>
                                            <th rowspan="2">Group Name</th>
                                            <th rowspan="2">Fee Codes</th>
                                            <th rowspan="2">Amount</th>
                                            <th colspan="2">Fine <small>(Late Payment)</small> </th>
                                            <th rowspan="2"></th>
                                            <th rowspan="2"></th>
                                        </tr>
                                        <tr>

                                            <th>Due Date</th>
                                            <th>Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($fee_master_list as $fee_master): ?>
                                        <tr id="<?= htmlspecialchars($fee_master['fee_master_id']); ?>">
                                            <td><?= htmlspecialchars($fee_master['fee_master_id']); ?></td>
                                            <td><?= htmlspecialchars($fee_master['fee_group_name']); ?></td>
                                            <?php if (!empty($fee_master['fee_codes'])): ?>
                                            <td>
                                                <ul style="list-style: none; margin:0%">
                                                    <?php foreach ($fee_master['fee_codes'] as $fee_code): ?>
                                                    <li>
                                                        <i class="fa fa-money" style="margin-right: 10px;"></i>
                                                        <?= htmlspecialchars($fee_code['fee_type_name']); ?>
                                                        (<?= htmlspecialchars($fee_code['fee_code']); ?>)
                                                    </li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            </td>
                                            <td>
                                                <ul style="list-style: none; margin:0%">
                                                    <?php foreach ($fee_master['fee_codes'] as $fee_code): ?>
                                                    <li>
                                                        <?= htmlspecialchars(number_format($fee_code['amount'], 2)); ?>
                                                    </li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            </td>
                                            <td>
                                                <ul style="list-style: none; margin:0%">
                                                    <?php foreach ($fee_master['fee_codes'] as $fee_code): ?>
                                                    <?php if ($fee_code['due_date']): ?>
                                                    <li>
                                                        <?php
                                                                        if (!empty($fee_code['due_date'])) {
                                                                            $day = date('j', strtotime($fee_code['due_date']));
                                                                            $month = date('F', strtotime($fee_code['due_date']));
                                                                            echo htmlspecialchars($month . ' ' . $day);
                                                                        } else {
                                                                            echo ' ';
                                                                        }
                                                                        ?>
                                                    </li>


                                                    <?php else: ?>
                                                    <li style="color: transparent">- </li>
                                                    <?php endif; ?>

                                                    <?php endforeach; ?>
                                                </ul>
                                            </td>
                                            <td>
                                                <ul style="list-style: none; margin:0%">
                                                    <?php foreach ($fee_master['fee_codes'] as $fee_code): ?>
                                                    <?php if ($fee_code['due_date']): ?>
                                                    <li>
                                                        <?php
                                                                        if (!empty($fee_code['fine_value'])) {
                                                                            $unit = ($fee_code['fine_type'] === 'Fixed Amount') ? 'PKR' : '%';

                                                                            echo htmlspecialchars(number_format($fee_code['fine_value'], 2)) . ' ' . $unit;
                                                                        } else {
                                                                            echo '<em>No Fine Value</em>';
                                                                        }
                                                                        ?>
                                                    </li>



                                                    <?php else: ?>
                                                    <li style="color: transparent">- </li>
                                                    <?php endif; ?>

                                                    <?php endforeach; ?>
                                                </ul>
                                            </td>
                                            <td>
                                                <ul style="list-style: none; margin:0%">
                                                    <?php foreach ($fee_master['fee_codes'] as $fee_code): ?>
                                                    <li>
                                                        <div class="hidden-sm hidden-xs action-buttons">
                                                            <a class="red" href="javascript:void(0);"
                                                                title="Modules Permissions"
                                                                onclick='edit(<?= json_encode($fee_master) ?>,<?= json_encode($fee_code) ?>)'>
                                                                <i
                                                                    class="icon-only ace-icon fa fa-pencil-square-o bigger-110 blue"></i>

                                                            </a>
                                                            <a class="red" href="javascript:void(0);"
                                                                onclick="confirmDelete('<?= htmlspecialchars($fee_master['fee_master_id']) ?>')">
                                                                <i class="ace-icon fa fa-times bigger-130"></i>
                                                            </a>
                                                        </div>
                                                    </li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            </td>
                                            <?php else: ?>
                                            <td colspan="4" align="center">
                                                <em>No Fee Codes Available</em>
                                            </td>
                                            <?php endif; ?>

                                            <!-- Action Buttons -->
                                            <td>
                                                <div class="hidden-sm hidden-xs action-buttons">

                                                    <a class="red" href="javascript:void(0);"
                                                        title="Modules Permissions">
                                                        <a href="#">
                                                            <i class="glyphicon glyphicon-tags bigger-110"></i>
                                                        </a>
                                                    </a>
                                                    <a class="red" href="javascript:void(0);"
                                                        onclick="confirmDelete('<?= htmlspecialchars($fee_master['fee_master_id']) ?>')">
                                                        <i class="ace-icon fa fa-times bigger-130"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td></td>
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
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>

<script>
var csrfToken = '<?= Yii::$app->request->getCsrfToken() ?>'; // Store the CSRF token in a variable

function edit(master, type) {

    document.getElementById('fee_master_id').value = master.fee_master_id;
    document.getElementById('fee_master_codes_id').value = type.fee_master_codes_id;

    // Set Fee Group dropdown value
    const feeGroupSelect = document.getElementById('fee_group');
    feeGroupSelect.value = master.fee_group_id;
    console.log("Fee Group Set to:", master.fee_group_id);
    $(feeGroupSelect).trigger("chosen:updated"); // Update Chosen dropdown

    // Set Fee Type dropdown value
    const feeTypeSelect = document.getElementById('fee_type');
    feeTypeSelect.value = type.fee_type_id;
    console.log("Fee Type Set to:", type.fee_type_id);
    $(feeTypeSelect).trigger("chosen:updated"); // Update Chosen dropdown


    const dueDateInput = document.getElementById('date');
    dueDateInput.value = type.due_date;
    if (type.fine_type === 'Fixed Amount') {
        document.querySelector('input[name="discount_type"][value="Fix Amount"]').checked = true;
    } else if (type.fine_type === 'Percentage') {
        document.querySelector('input[name="discount_type"][value="Percentage"]').checked = true;
    } else {
        document.querySelector('input[name="discount_type"][value="None"]').checked = true;
    }
    const fineValueInput = document.getElementById('value');
    fineValueInput.value = type.fine_value || '';

    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
}



function confirmDelete(discountId) {
    if (confirm('Are you sure you want to delete this fee master?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'index.php?r=fee/master';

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
        idInput.name = 'fee_master_id';
        idInput.value = discountId;

        form.appendChild(csrfInput);
        form.appendChild(deleteInput);
        form.appendChild(idInput);

        document.body.appendChild(form);
        form.submit();
    }
}
</script>