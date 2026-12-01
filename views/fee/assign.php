<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php?r=fee/index">Fee Management</a>
                </li>
                <li><a href="index.php?r=fee/master">Fee Master</a></li>
                <li class="active">Assign to Students</li>
            </ul>

            <div class="nav-search" id="nav-search">
                <span class="input-icon">
                    <button type="button" class="btn btn-info btn-sm"
                        onclick="window.location.href='index.php?r=fee/master'">
                        <span class="ace-icon fa fa-arrow-left icon-on-right bigger-110"></span>
                        Back to Fee Master
                    </button>
                </span>
            </div>
        </div>

        <div class="page-content">
            <div class="vspace-6-sm"></div>

            <div class="col-sm-12">
                <!-- Fee Group Info -->
                <div class="row">
                    <div class="col-sm-12">
                        <div class="widget-box">
                            <div class="widget-header widget-header-flat">
                                <h4 class="widget-title lighter">
                                    <i class="ace-icon fa fa-info-circle"></i>
                                    Fee Group Information
                                </h4>
                            </div>
                            <div class="widget-body">
                                <div class="widget-main padding-8">
                                    <h4><?= htmlspecialchars($fee_master['fee_group_name']) ?></h4>
                                    <p class="text-muted"><?= htmlspecialchars($fee_master['description'] ?? '') ?></p>

                                    <table class="table table-bordered no_items" style="max-width: 600px;">
                                        <thead>
                                            <tr>
                                                <th>Fee Type</th>
                                                <th class="text-right">Amount</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $total = 0;
                                            foreach ($fee_codes as $code):
                                                $total += $code['amount'];
                                            ?>
                                            <tr>
                                                <td><?= htmlspecialchars($code['fee_type_name']) ?></td>
                                                <td class="text-right">Rs. <?= number_format($code['amount'], 2) ?></td>
                                            </tr>
                                            <?php endforeach; ?>
                                            <tr class="info">
                                                <td><strong>TOTAL</strong></td>
                                                <td class="text-right"><strong>Rs.
                                                        <?= number_format($total, 2) ?></strong></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Search Filters -->
                <div class="row">
                    <div class="col-sm-12">
                        <div class="widget-box">
                            <div class="widget-header">
                                <h4 class="widget-title lighter smaller">
                                    <i class="ace-icon fa fa-filter"></i>
                                    Filter Students
                                </h4>
                            </div>
                            <div class="widget-body">
                                <div class="widget-main padding-8">
                                    <form action="index.php?r=fee/assigngroup&id=<?= $fee_master['fee_master_id'] ?>"
                                        method="post" id="searchForm">
                                        <input type="hidden" name="_csrf"
                                            value="<?= Yii::$app->request->getCsrfToken() ?>" />
                                        <input type="hidden" name="search" value="1" />
                                        <fieldset>
                                            <div class="row" style="display: flex; align-items: center;">
                                                <div class="col-sm-2">
                                                    <label>Class</label>
                                                    <select name="class_id" class="form-control">
                                                        <option value="">All Classes</option>
                                                        <?php foreach ($classes as $class): ?>
                                                        <option value="<?= $class['id'] ?>"><?= $class['class_name'] ?>
                                                        </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>

                                                <div class="col-sm-2">
                                                    <label>Section</label>
                                                    <select name="section_id" class="form-control">
                                                        <option value="">All Sections</option>
                                                        <?php foreach ($sections as $section): ?>
                                                        <option value="<?= $section['id'] ?>">
                                                            <?= $section['section_name'] ?>
                                                        </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>


                                                <div class="col-sm-2">
                                                    <label>Status</label>
                                                    <select name="assignment_status" class="form-control">
                                                        <option value="">All Status</option>
                                                        <option value="assigned">Already Assigned</option>
                                                        <option value="not_assigned">Not Assigned</option>
                                                    </select>
                                                </div>

                                                <div class="col-sm-2" style="display:flex;flex-direction: column;">
                                                    <label style="color: transparent">Search</label>
                                                    <button type="submit" class="btn btn-primary btn-sm">
                                                        <span
                                                            class="ace-icon fa fa-search icon-on-right bigger-110"></span>
                                                        Search
                                                    </button>
                                                </div>
                                            </div>
                                        </fieldset>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Students List -->
                <div class="row">
                    <div class="col-sm-12">
                        <div class="widget-box">
                            <div class="widget-header">
                                <h4 class="widget-title lighter smaller">
                                    <i class="ace-icon fa fa-users"></i>
                                    Select Students to Assign Fee
                                </h4>
                                <div class="widget-toolbar">
                                    <button type="button" class="btn btn-success btn-sm" onclick="assignToSelected()">
                                        <i class="ace-icon fa fa-check"></i>
                                        Assign to Selected (<span id="selected-count">0</span>)
                                    </button>
                                </div>
                            </div>
                            <div class="widget-body">
                                <div class="widget-main padding-4">
                                    <table id="students-table" class="table table-striped table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th>
                                                    <label>
                                                        <input type="checkbox" id="select-all" class="ace" />
                                                        <span class="lbl"></span>
                                                    </label>
                                                </th>
                                                <th>Admission #</th>
                                                <th>Student Name</th>
                                                <th>Roll No</th>
                                                <th>Class</th>
                                                <th>Section</th>
                                                <th>Category</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (empty($students)): ?>
                                            <tr>
                                                <td colspan="8" class="text-center">No students found</td>
                                            </tr>
                                            <?php else: ?>
                                            <?php foreach ($students as $student): ?>
                                            <tr>
                                                <td>
                                                    <?php if (!$student['is_assigned']): ?>
                                                    <label>
                                                        <input type="checkbox" class="ace student-checkbox"
                                                            value="<?= $student['student_id'] ?>" />
                                                        <span class="lbl"></span>
                                                    </label>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?= $student['admission_no'] ?></td>
                                                <td><strong><?= htmlspecialchars($student['student_name']) ?></strong>
                                                </td>
                                                <td><?= $student['roll_no'] ?></td>
                                                <td><?= $student['class_name'] ?></td>
                                                <td><?= $student['section_name'] ?></td>
                                                <td><?= $student['category_name'] ?? '-' ?></td>
                                                <td>
                                                    <?php if ($student['is_assigned']): ?>
                                                    <span class="label label-success">Already Assigned</span>
                                                    <?php else: ?>
                                                    <span class="label label-warning">Not Assigned</span>
                                                    <?php endif; ?>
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
$(document).ready(function() {
    $('#students-table').DataTable({
        "pageLength": 50,
        "order": [
            [1, "asc"]
        ]
    });

    // Select all checkbox
    $('#select-all').on('change', function() {
        $('.student-checkbox').prop('checked', this.checked);
        updateSelectedCount();
    });

    // Individual checkbox
    $('.student-checkbox').on('change', function() {
        updateSelectedCount();
    });

    function updateSelectedCount() {
        const count = $('.student-checkbox:checked').length;
        $('#selected-count').text(count);
    }
});

function assignToSelected() {
    const selected = [];
    $('.student-checkbox:checked').each(function() {
        selected.push($(this).val());
    });

    if (selected.length === 0) {
        Swal.fire({
            icon: 'warning',
            title: 'No Selection',
            text: 'Please select at least one student',
            timer: 2000,
            showConfirmButton: false
        });
        return;
    }

    Swal.fire({
        title: 'Confirm Assignment',
        text: "Assign fee group to " + selected.length + " student(s)?",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, assign!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            const form = $('<form>', {
                'method': 'POST',
                'action': 'index.php?r=fee/assigngroup&id=<?= $fee_master['fee_master_id'] ?>'
            });

            form.append($('<input>', {
                'type': 'hidden',
                'name': '_csrf',
                'value': '<?= Yii::$app->request->getCsrfToken() ?>'
            }));

            form.append($('<input>', {
                'type': 'hidden',
                'name': 'student_ids',
                'value': selected.join(',')
            }));

            form.append($('<input>', {
                'type': 'hidden',
                'name': 'assign',
                'value': '1'
            }));

            $('body').append(form);
            form.submit();
        }
    });
}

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