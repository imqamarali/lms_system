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

            <div class="row">
                <!-- Add Fee Type Form -->
                <div class="col-sm-3">
                    <div class="widget-box">

                        <div class="widget-body ">

                            <div class="widget-main padding-8  widget-color-blue2">
                                <form action="index.php?r=fee/master" method="post" id="fee-type-form">
                                    <div class="widget-box widget-color-blue2 widget-header"
                                        style="margin-left: -8px;margin-right: -8px;margin-top: -8px;border-color: transparent;">
                                        <h4 class="widget-title lighter smaller">
                                            Add Fees Master : <?php echo $session['session_name'] ?? 'N/A' ?>
                                        </h4>
                                        <div class="widget-toolbar">
                                            <input type="checkbox" name="multiselect" id="multiselect">
                                        </div>
                                    </div>
                                    <input type="hidden" name="_csrf"
                                        value="<?= Yii::$app->request->getCsrfToken() ?>" />
                                    <input type="hidden" id="fee_master_id" name="fee_master_id" class="form-control">
                                    <input type="hidden" id="fee_master_codes_id" name="fee_master_codes_id"
                                        class="form-control">
                                    <div class="form-group">
                                        <label for="name">Fee Group</label>
                                        <select class="form-control" data-placeholder="Fee Group" id="fee_group"
                                            name="fee_group" required>
                                            <option value="">Select Fee Group</option>
                                            <?php foreach ($fee_group as $group): ?>
                                                <option value="<?= htmlspecialchars($group['fee_group_id']) ?>">
                                                    <?= htmlspecialchars($group['name']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <!-- Multi-select Fee Type -->
                                    <div class="form-group" id="fee_type_m_wrapper" style="display: none;">
                                        <label for="name">Fee Type (Multi-select)</label>
                                        <select multiple class="chosen-select form-control" id="fee_type_m"
                                            name="fee_type_m[]" data-placeholder="Select Fee Type"
                                            placeholder="Select Fee Type">
                                            <?php foreach ($fee_type as $type): ?>
                                                <option value="<?= htmlspecialchars($type['fee_type_id']) ?>">
                                                    <?= htmlspecialchars($type['name']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <!-- Single-select Fee Type -->
                                    <div class="form-group" id="fee_type_wrapper">
                                        <label for="name">Fee Type</label>
                                        <select class="form-control" data-placeholder="Fee Group" id="fee_type"
                                            name="fee_type">
                                            <option value="">Select Fee Type</option>
                                            <?php foreach ($fee_type as $type): ?>
                                                <option value="<?= htmlspecialchars($type['fee_type_id']) ?>">
                                                    <?= htmlspecialchars($type['name']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label for="value">Amount</label>
                                        <input type="number" min="0" id="amount" name="amount" class="form-control"
                                            placeholder="Enter Amount" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="code">Due Date</label>
                                        <input type="date" id="date" name="due_date" class="form-control"
                                            placeholder="Select Due Date">
                                    </div>
                                    <div class="form-group">
                                        <label for="discountType">Fine Type <small>(For Late Payment)</small></label>
                                        <div>
                                            <label>
                                                <input type="radio" name="fine_type" value="None" id="noneRadio"
                                                    checked> None
                                            </label>
                                            <label>
                                                <input type="radio" name="fine_type" value="Fixed Amount"
                                                    id="fixAmountRadio"> Fixed Amount
                                            </label>
                                            <label>
                                                <input type="radio" name="fine_type" value="Percentage"
                                                    id="percentageRadio"> Percentage
                                            </label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="value">Value</label>
                                        <input type="number" min="0" id="value" value="100" name="fine_value"
                                            class="form-control" placeholder="Enter value">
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
                    <div class="widget-box">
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
                                            <!-- Check if fee_master_id matches the posted fee_group_id and apply inline CSS for highlighting -->
                                            <tr id="<?= htmlspecialchars($fee_master['fee_master_id']); ?>"
                                                style="<?= $highlighted == $fee_master['fee_group_id'] ? 'background-color: #d5ebff; font-weight: bold;' : ''; ?>">
                                                <td><?= htmlspecialchars($highlighted); ?></td>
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
                                                                    <li style="color: transparent">-</li>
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
                                                                    <li style="color: transparent">-</li>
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
                                                                            onclick="confirmDelete('<?= htmlspecialchars($fee_code['fee_master_codes_id']) ?>', 'code')">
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
                                                            <a
                                                                href="index.php?r=fee/assigngroup&id=<?= htmlspecialchars($fee_master['fee_master_id']); ?>">
                                                                <i class="glyphicon glyphicon-tags bigger-110"></i>
                                                            </a>
                                                        </a>
                                                        <a class="red" href="javascript:void(0);"
                                                            onclick="confirmDelete('<?= htmlspecialchars($fee_master['fee_master_id']) ?>', 'group')">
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

    document.getElementById('multiselect').addEventListener('change', function() {
        const isChecked = this.checked;
        toggleFeeTypeFields(isChecked);
    });

    function toggleFeeTypeFields(isChecked) {
        document.getElementById('fee_type_m_wrapper').style.display = isChecked ? 'block' : 'none';
        document.getElementById('fee_type_wrapper').style.display = isChecked ? 'none' : 'block';
    }

    function edit(master, type) {

        const checkbox = document.getElementById('multiselect');
        checkbox.checked = (type === 'multi');
        toggleFeeTypeFields(checkbox.checked);

        $('#fee_master_id').val(master.fee_master_id);
        $('#fee_master_codes_id').val(type.fee_master_codes_id);
        $('#fee_group').val(master.fee_group_id).prop('disabled', true);
        $('#fee_type').val(type.fee_type_id).prop('disabled', true);
        $('#date').val(type.due_date);
        $('#value').val(type.fine_value);
        $('#amount').val(type.amount);

        if (type.fine_type === 'Fixed Amount') {
            document.querySelector('input[name="fine_type"][value="Fixed Amount"]').checked = true;
        } else if (type.fine_type === 'Percentage') {
            document.querySelector('input[name="fine_type"][value="Percentage"]').checked = true;
        } else {
            document.querySelector('input[name="fine_type"][value="None"]').checked = true;
        }
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }



    function confirmDelete(id, val) {

        if (confirm('Are you sure you want to delete?')) {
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
            deleteInput.value = val;

            const idInput = document.createElement('input');
            idInput.type = 'hidden';
            idInput.name = 'id';
            idInput.value = id;

            form.appendChild(csrfInput);
            form.appendChild(deleteInput);
            form.appendChild(idInput);

            document.body.appendChild(form);
            form.submit();
        }
    }
</script>