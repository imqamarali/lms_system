<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Students Information</a>
                </li>
                <li class="active">Students</li>
            </ul>


            <div class="nav-search" id="nav-search">
                <span class="input-icon">
                    <a href="index.php?r=students/student">
                        <button type="submit" class="btn btn-primary btn-sm">
                            <span class="ace-icon fa fa-info icon-on-right bigger-110"></span>
                            New Admission
                        </button>
                    </a>
                </span>
            </div><!-- /.nav-search -->
        </div>

        <div class="page-content">

            <?php if (Yii::$app->session->hasFlash('success')): ?>
                <div class="alert alert-success" id="success-message">
                    <button type="button" class="close" data-dismiss="alert">
                        <i class="ace-icon fa fa-times"></i>
                    </button>
                    <?= Yii::$app->session->getFlash('success') ?>
                </div>
            <?php endif; ?>

            <?php if (Yii::$app->session->hasFlash('error')): ?>
                <button type="button" class="close" data-dismiss="alert">
                    <i class="ace-icon fa fa-times"></i>
                </button>
                <div class="alert alert-danger" id="error-message">
                    <?= Yii::$app->session->getFlash('error') ?>
                </div>
            <?php endif; ?>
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
                            <input type="text" class="form-control" name="name" placeholder="Enter Students Name" />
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
                            <select class="chosen-select" data-placeholder="Class" name="section">
                                <option value="">Select Section</option>
                                <?php foreach ($sections as $section): ?>
                                    <option value="<?= htmlspecialchars($section['id']) ?>">
                                        <?= htmlspecialchars($section['section_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-sm-1" style="display:flex;flex-direction: column;">
                            <label style="color: transparent">Section</label>
                            <button type="button" class="btn btn-purple btn-sm" onclick="submitForm();showSpinner()">
                                <span class="ace-icon fa fa-search icon-on-right bigger-110"></span>
                                Search
                            </button>
                        </div>

                    </div>
                </fieldset>
            </form>
            <div class="hr hr-18 dotted hr-double"></div>


            <div class="row">
                <div class="col-xs-12">
                    <div style="position: relative;">

                        <!-- Table Overlay with Spinner -->
                        <div id="table-overlay" class="table-overlay"
                            style="display: none; flex-direction: row;justify-content: space-evenly; ">
                            <i class="ace-icon fa fa-spinner fa-spin blue bigger-300"></i>
                        </div>
                        <!-- Table Content -->
                        <table id="dynamic-table" class="table table-striped table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>Sr no.</th>
                                    <th>Admission No</th>
                                    <th>Student Name</th>
                                    <th>Roll No</th>
                                    <th>Class</th>
                                    <th>Father Name</th>
                                    <th>Date of Birth</th>
                                    <th>Gender</th>
                                    <th>Category</th>
                                    <th>Phone Number</th>

                                    <?php if ($can['can_edit'] == 1) { ?>
                                        <th>
                                            <a data-action="reload" onclick="showSpinner()">
                                                <i class="ace-icon fa fa-refresh"></i>
                                            </a>
                                        </th>
                                    <?php } ?>
                                </tr>
                            </thead>

                            <tbody id="std_body">

                                <?php $index = 1;
                                foreach ($students as $student): ?>
                                    <tr>
                                        <td class="center">
                                            <?= $index++ ?>
                                        </td>
                                        <td><?= $student['admission_no'] ?></td>
                                        <td><a
                                                href="index.php?r=students/students_profile&id=<?= $student['student_id'] ?>"><?= $student['std_name'] ?></a>
                                        </td>
                                        <td><?= $student['roll_no'] ?></td>
                                        <td><a
                                                href="index.php?r=academics/index&flag=classes"><?= $student['class_name'] ?></a>
                                            (<a
                                                href="index.php?r=academics/index&flag=sections"><?= $student['section_name'] ?></a>)
                                        </td>
                                        <td><?= $student['father_name'] ?></td>
                                        <td><?= $student['dob'] ?></td>
                                        <td><?= $student['gender'] ?></td>
                                        <td><?= $student['name'] ?></td>
                                        <td><?= $student['mobile_number'] ?></td>
                                        <?php if ($can['can_edit'] == 1) { ?>
                                            <td>
                                                <div class="hidden-sm hidden-xs action-buttons">

                                                    <a class="green"
                                                        href="index.php?r=students/student&id=<?= $student['student_id'] ?>">
                                                        <i class="ace-icon fa fa-pencil bigger-130"></i>
                                                    </a>

                                                </div>
                                            </td>
                                        <?php } ?>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <script>
                        function showSpinner() {
                            // Show the overlay and apply blur effect to the table
                            document.getElementById('table-overlay').style.display = 'flex';
                            document.getElementById('dynamic-table').classList.add('table-blur');

                            // Hide spinner and remove blur effect after 2 seconds (simulate loading time)
                            setTimeout(() => {
                                document.getElementById('table-overlay').style.display = 'none';
                                document.getElementById('dynamic-table').classList.remove('table-blur');
                            }, 2000);
                        }
                    </script>


                </div>
            </div>

        </div><!-- /.page-content -->
    </div>
</div>


<script>
    function showSpinner() {
        document.getElementById('table-overlay').style.display = 'flex';

        // Simulate a refresh action by hiding the spinner after 2 seconds
        setTimeout(() => {
            document.getElementById('table-overlay').style.display = 'none';
        }, 2000);
    }
</script>

<!-- Include Bootstrap JS for modal functionality -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>


<script>
    function submitForm() {
        document.getElementById('table-overlay').style.display = 'flex';

        $.ajax({
            url: 'index.php?r=students/index',
            type: 'POST',
            data: $('#myForm').serialize(),
            beforeSend: function() {
                document.getElementById('table-overlay').style.display = 'flex';
            },
            success: function(response) {
                document.getElementById('std_body').innerHTML = response;
            },
            error: function(xhr, status, error) {
                alert('An error occurred. Please try again.');
                console.error('Error:', error);
            },
            complete: function() {
                document.getElementById('table-overlay').style.display = 'none';
            }
        });
    }
</script>