<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Fee Collection</a>
                </li>
                <li class="active">Assign Fee Group</li>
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
            <!-- Table Section -->
            <div class="widget-box widget-color-blue2">
                <div class="widget-header">
                    <h4 class="widget-title lighter smaller">
                        <?= $fee_master['fee_group_name'] ?>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        <?php echo $session['session_name'] ?? 'N/A' ?>
                    </h4>

                    <div id="assign-fee-button" class="widget-toolbar"
                        style="display: none; font-weight: bold; letter-spacing: 1px; cursor: pointer"
                        onclick="postAsZForm()">
                        Assign Fee
                    </div>

                    <form method="post" action="index.php?r=fee/assigngroup&id=<?= $_REQUEST['id'] ?>"
                        style="display: contents;">

                        <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />
                        <input type="hidden" name="for" value="search" />
                        <div class="widget-toolbar">
                            <input type="hidden" name="request_id" value="<?= htmlspecialchars($_REQUEST['id']) ?>">

                            <button type="submit" class="ace-icon fa fa-search icon-on-right bigger-110"
                                style="cursor: pointer; background: transparent; border: none;"></button>

                        </div>
                        <div class="widget-toolbar">
                            <select class="chosen-select" data-placeholder="Category" name="category">
                                <option value="">Select Category</option>
                                <?php foreach ($student_categories as $category): ?>
                                <option value="<?= htmlspecialchars($category['id']) ?>"
                                    <?= isset($_POST['category']) && $_POST['category'] == $category['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($category['name']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="widget-toolbar">
                            <select class="chosen-select" data-placeholder="Section" name="section">
                                <option value="">Select Section</option>
                                <?php foreach ($sections as $section): ?>
                                <option value="<?= htmlspecialchars($section['id']) ?>"
                                    <?= isset($_POST['section']) && $_POST['section'] == $section['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($section['section_name']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="widget-toolbar">
                            <select class="chosen-select" data-placeholder="Class" name="class">
                                <option value="">Select Class</option>
                                <?php foreach ($classes as $class): ?>
                                <option value="<?= htmlspecialchars($class['id']) ?>"
                                    <?= isset($_POST['class']) && $_POST['class'] == $class['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($class['class_name']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                    </form>
                </div>
                <div class="row">
                    <div class="col-sm-3">

                        <div class="widget-body">
                            <div class="widget-main padding-2">
                                <table id="permissions-table" class="table table-striped table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <td style="font-size:smaller">Fees Code </th>
                                            <td style="font-size:smaller">Amount</th>
                                            <td style="font-size:smaller">Due Date</th>
                                            <td style="font-size:smaller">Fine</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($fee_master['fee_codes'])): ?>
                                        <?php foreach ($fee_master['fee_codes'] as $fee_code): ?>
                                        <tr>
                                            <td style="font-size:smaller">
                                                <?= htmlspecialchars($fee_code['fee_type_name']); ?><br>
                                                (<?= htmlspecialchars($fee_code['fee_code']); ?>)
                                            </td>
                                            <td style="font-size:smaller">
                                                <?= htmlspecialchars(number_format($fee_code['amount'], 2)); ?>
                                            </td>
                                            <td style="font-size:smaller">
                                                <?php
                                                        if (!empty($fee_code['due_date'])) {
                                                            $day = date('j', strtotime($fee_code['due_date']));
                                                            $month = date('F', strtotime($fee_code['due_date']));
                                                            echo htmlspecialchars($month . ' ' . $day);
                                                        } else {
                                                            echo ' ';
                                                        }
                                                        ?>
                                            </td>
                                            <td style="font-size:smaller">
                                                <?php
                                                        if (!empty($fee_code['fine_value'])) {
                                                            $unit = ($fee_code['fine_type'] === 'Fixed Amount') ? 'PKR' : '%';

                                                            echo htmlspecialchars(number_format($fee_code['fine_value'], 2)) . ' ' . $unit;
                                                        } else {
                                                            echo ' ';
                                                        }
                                                        ?>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>


                            </div>
                        </div>
                    </div>

                    <div class="col-md-9">

                        <div class="widget-body">
                            <div class="widget-main padding-2">

                                <!-- Your updated table with "Assign Fee" button -->
                                <table id="permissions-table" class="table table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <td style="font-size:smaller; text-align: center; vertical-align:middle">
                                                <input type="checkbox" name="multiselect" id="multiselect">
                                            </td>
                                            <td style="font-size:smaller">Admission #</td>
                                            <td style="font-size:smaller">Student Name</td>
                                            <td style="font-size:smaller">Class</td>
                                            <td style="font-size:smaller">Father Name</td>
                                            <td style="font-size:smaller">Category</td>
                                            <td style="font-size:smaller">Gender</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($students)): ?>
                                        <?php foreach ($students as $student): ?>
                                        <tr data-id="<?= htmlspecialchars($student['student_id']) ?>">
                                            <td style="text-align: center;">
                                                <input type="checkbox" name="rowCheckbox">
                                            </td>
                                            <td style="font-size: smaller"><?= $student['admission_no'] ?></td>
                                            <td style="font-size: smaller"><a
                                                    href="index.php?r=students/students_profile&id=<?= $student['student_id'] ?>"><?= $student['std_name'] ?></a>
                                            </td>
                                            <td style="font-size: smaller"><a
                                                    href="index.php?r=academics/index&flag=classes"><?= $student['class_name'] ?></a>
                                                (<a
                                                    href="index.php?r=academics/index&flag=sections"><?= $student['section_name'] ?></a>)
                                            </td>
                                            <td style="font-size: smaller"><?= $student['father_name'] ?></td>
                                            <td style="font-size: smaller"><?= $student['name'] ?></td>
                                            <td style="font-size: smaller"><?= $student['gender'] ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>



                            </div>
                        </div>
                    </div>
                </div>
            </div><!-- /.page-content -->
        </div>
    </div>
</div>

<!-- Custom Spinner Show/Hide Function -->
<script>
function postAsZForm() {
    const checkedRows = document.querySelectorAll("#permissions-table tbody input[type='checkbox']:checked");
    const selectedIds = Array.from(checkedRows).map(checkbox => {
        return checkbox.closest('tr').getAttribute('data-id');
    });
    if (selectedIds.length === 0) {
        alert("Please select at least one row to assign a fee.");
        return;
    }
    const requestId = document.querySelector('input[name="request_id"]').value;
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content'); // CSRF meta tag

    const requestInput = document.createElement("input");
    const form = document.createElement("form");
    form.method = "POST";
    form.action = "index.php?r=fee/assigngroup&id=" + requestId;
    const idsInput = document.createElement("input");
    idsInput.type = "hidden";
    idsInput.name = "selected_ids";
    idsInput.value = (selectedIds);
    form.appendChild(idsInput);
    requestInput.type = "hidden";
    requestInput.name = "request_id";
    requestInput.value = requestId;
    form.appendChild(requestInput);

    // Add CSRF token as a hidden input
    const csrfInput = document.createElement("input");
    csrfInput.type = "hidden";
    csrfInput.name = "_csrf";
    csrfInput.value = csrfToken;

    form.appendChild(csrfInput);
    document.body.appendChild(form);
    form.submit();
}

document.addEventListener("DOMContentLoaded", function() {
    const allCheckbox = document.querySelector("#multiselect");
    const rowCheckboxes = document.querySelectorAll(
        "#permissions-table tbody input[type='checkbox']");
    const assignFeeButton = document.querySelector("#assign-fee-button");

    function updateAssignFeeButton() {
        const anyChecked = Array.from(rowCheckboxes).some(checkbox => checkbox
            .checked);
        assignFeeButton.style.display = anyChecked ? "inline-block" : "none";
    }

    function updateAllCheckbox() {
        const allSelected = Array.from(rowCheckboxes).every(checkbox => checkbox
            .checked);
        allCheckbox.checked = allSelected;
    }
    allCheckbox.addEventListener("change", function() {
        const isChecked = allCheckbox.checked;
        rowCheckboxes.forEach(checkbox => {
            checkbox.checked = isChecked;
        });
        updateAssignFeeButton();
    });
    rowCheckboxes.forEach(checkbox => {
        checkbox.addEventListener("change", function() {
            updateAllCheckbox();
            updateAssignFeeButton();
        });
    });
    updateAssignFeeButton();

});
</script>