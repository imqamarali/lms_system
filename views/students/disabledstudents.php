<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Students Information</a>
                </li>
                <li class="active">Disabled Students</li>
            </ul>
        </div>

        <div class="page-content">

            <!-- Search Form -->
            <form id="myForm">
                <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />
                <fieldset>
                    <div class="row" style="display: flex; align-items: center;">
                        <div class="col-sm-2">
                            <label>Admission No</label>
                            <input type="text" class="form-control" name="admission_no"
                                placeholder="Enter Admission No" />
                        </div>
                        <div class="col-sm-2">
                            <label>Roll Number</label>
                            <input type="text" class="form-control" name="roll_no" placeholder="Enter Roll Number" />
                        </div>
                        <div class="col-sm-2">
                            <label>Student Name</label>
                            <input type="text" class="form-control" name="name" placeholder="Enter Student's Name" />
                        </div>
                        <div class="col-sm-2">
                            <label>Class</label>
                            <select class="chosen-select" data-placeholder="Class" name="class">
                                <option value="">Select Class</option>
                                <?php foreach ($classes as $class): ?>
                                <option value="<?= htmlspecialchars($class['id']) ?>">
                                    <?= htmlspecialchars($class['class_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-sm-2">
                            <label>Section</label>
                            <select class="chosen-select" data-placeholder="Section" name="section">
                                <option value="">Select Section</option>
                                <?php foreach ($sections as $section): ?>
                                <option value="<?= htmlspecialchars($section['id']) ?>">
                                    <?= htmlspecialchars($section['section_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-sm-1" style="display: flex; flex-direction: column;">
                            <label style="color: transparent">Section</label>
                            <button type="button" class="btn btn-purple btn-sm" onclick="submitForm(); showSpinner();">
                                <span class="ace-icon fa fa-search icon-on-right bigger-110"></span> Search
                            </button>
                        </div>
                    </div>
                </fieldset>
            </form>

            <div class="hr hr-18 dotted hr-double"></div>

            <!-- Table Section -->
            <div class="row">
                <div class="col-xs-12">
                    <!-- <div class="clearfix">
                        <div class="pull-right tableTools-container"></div>
                    </div> -->
                    <!-- Table Overlay with Spinner -->
                    <!-- <div id="table-overlay" class="table-overlay"
                        style="display: none; flex-direction: row; justify-content: center;">
                        <i class="ace-icon fa fa-spinner fa-spin blue bigger-300"></i>
                    </div> -->

                    <!-- Student Data Table -->
                    <table class="table table-striped table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>Sr No</th>
                                <th>Admission No</th>
                                <th>Student Name</th>
                                <th>Roll No</th>
                                <th>Class</th>
                                <th>Category</th>
                                <th>Phone Number</th>
                                <th>Date</th>
                                <th>Reason</th>
                                <th>Comments</th>
                                <?php if ($can['can_edit'] == 1): ?>
                                <th><a data-action="reload" onclick="showSpinner()"><i
                                            class="ace-icon fa fa-refresh"></i></a></th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody id="std_body">
                            <?php $index = 1;
                            if (empty($students)) {
                                echo '<tr style="text-align:center"><td colspan="11">No Record found...</td></tr>';
                            } else {
                                foreach ($students as $student): ?>
                            <tr>
                                <td class="center"><?= $index++ ?></td>
                                <td><?= $student['admission_no'] ?></td>
                                <td><a
                                        href="index.php?r=students/students_profile&id=<?= $student['student_id'] ?>"><?= $student['std_name'] ?></a>
                                </td>
                                <td><?= $student['roll_no'] ?></td>
                                <td><a href="index.php?r=academics/index&flag=classes"><?= $student['class_name'] ?></a>
                                    (<a
                                        href="index.php?r=academics/index&flag=sections"><?= $student['section_name'] ?></a>)
                                </td>
                                <td><?= $student['name'] ?></td>
                                <td><?= $student['mobile_number'] ?></td>
                                <td><?= $student['dated'] ?></td>
                                <td><?= $student['disable_reason'] ?></td>
                                <td><?= $student['comments'] ?></td>
                                <?php if ($can['can_edit'] == 1): ?>
                                <td>
                                    <div class="hidden-sm hidden-xs action-buttons">

                                        <a href="javascript:void(0);" class="btn btn-link" data-toggle="modal"
                                            data-target="#disableModal-<?php echo $student['student_id']; ?>">
                                            <i class="ace-icon fa fa-unlock bigger-120 green"></i>
                                            Enable
                                        </a>
                                        <a href="javascript:void(0);" class="red"
                                            onclick="deleteStd(<?= $student['student_id'] ?>)">
                                            <i class=" ace-icon fa fa-times bigger-130"></i>
                                            Delete
                                        </a>

                                    </div>
                                </td>
                                <?php endif; ?>
                            </tr>
                            <?php endforeach;
                            } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div><!-- /.page-content -->
    </div>
</div>

<!-- Modal for Disabling Student -->
<div class=" modal fade" id="disableModal-<?php echo $student['student_id'] ?? ''; ?>" tabindex="-1" role="dialog"
    aria-labelledby="disableModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="index.php?r=students/disablestudent" method="POST">

                <div class="modal-body">

                    <input type="hidden" name="student_id" value="<?php echo $student['student_id'] ?? ""; ?>">
                    <input type="hidden" name="disable_id" value="<?php echo $student['disable_id'] ?? ""; ?>">
                    <input type="hidden" name="enable" value="<?php echo $student['disable_id'] ?? ""; ?>">
                    <div class="form-group">
                        <label for="enable_datetime">Date & Time</label>
                        <input type="datetime-local" class="form-control" name="enable_datetime" id="enable_datetime"
                            required>
                        <span class="help-block">Please select datetime </span>
                    </div>
                    <div class="form-group">
                        <label for="enable_comments">Comments</label>
                        <textarea class="form-control" name="enable_comments" id="enable_comments" rows="3"></textarea>
                        <span class="help-block">Add Comments if you want to mention </span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Include JavaScript for modal functionality -->
<script>
$(document).ready(function() {
    // Optional: Add any specific JavaScript/jQuery for handling the form or modal if needed.
});
</script>


<!-- Custom Spinner Show/Hide Function -->
<script>
function showSpinner() {
    document.getElementById("table-overlay").style.display = "flex";
}

function hideSpinner() {
    document.getElementById("table-overlay").style.display = "none";
}

function submitForm() {
    var form = document.getElementById('myForm');
    $.ajax({
        type: "POST",
        url: form.action,
        data: $(form).serialize(),
        success: function(data) {
            $('#std_body').html(data);
            hideSpinner();
        }
    });
}

function deleteStd(id) {
    if (confirm('Are you sure you want to permanently delete this Student?')) {
        alert('Unable to delete ...!')
        // const form = document.createElement('form');
        // form.method = 'POST';
        // form.action = 'index.php?r=students/student';

        // const csrfInput = document.createElement('input');
        // csrfInput.type = 'hidden';
        // csrfInput.name = '_csrf';
        // csrfInput.value = '<?= Yii::$app->request->getCsrfToken() ?>';
        // form.appendChild(csrfInput);

        // const deleteInput = document.createElement('input');
        // deleteInput.type = 'hidden';
        // deleteInput.name = 'delete_row';
        // deleteInput.value = 'true';
        // form.appendChild(deleteInput);

        // const idInput = document.createElement('input');
        // idInput.type = 'hidden';
        // idInput.name = 'id';
        // idInput.value = id;
        // form.appendChild(idInput);

        // document.body.appendChild(form);
        // form.submit();
    }
}
</script>