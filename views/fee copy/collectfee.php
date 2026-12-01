<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Fee Collection</a>
                </li>
                <li class="active">Collect Fee</li>
            </ul>
        </div>
        <div class="page-content">
            <div class="widget-box">
                <div class="widget-header">
                    <h4 class="widget-title lighter smaller">
                        Collect Fee
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        <?php echo $session['session_name'] ?? 'N/A' ?>
                    </h4>
                    <form method="post" action="#" style="display: contents;">
                        <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />
                        <input type="hidden" name="for" value="search" />
                        <div class="widget-toolbar" style="padding: 8px 10px">
                            <button type="submit" class="ace-icon fa fa-search icon-on-right bigger-110"
                                style="cursor: pointer; background: transparent; border: none;"></button>
                        </div>

                        <div class="widget-toolbar" style="padding: 8px 10px">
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
                        <div class="widget-toolbar" style="padding: 8px 10px">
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
                        <div class="widget-toolbar" style="padding: 8px 10px">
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

                        <div class="widget-toolbar" style="padding: 8px 10px">
                            <input type="text" class="form-control" name="name" placeholder="Enter Student's Name" />
                        </div>
                        <div class="widget-toolbar" style="padding: 8px 10px">
                            <input type="text" class="form-control" name="roll_no" placeholder="Enter Roll Number" />
                        </div>
                        <div class="widget-toolbar" style="padding: 8px 10px">

                            <input type="text" class="form-control" name="admission_no"
                                placeholder="Enter Admission No" />
                        </div>
                    </form>
                </div>
                <table class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Sr No</th>
                            <th>Admission No</th>
                            <th>Student Name</th>
                            <th>Class</th>
                            <th>Father Name</th>
                            <th>Date of Birth</th>
                            <th>Phone Number</th>
                            <?php if ($can['can_add'] == 1): ?>
                                <th></th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody id="std_body">
                        <?php $index = 1;
                        foreach ($students as $student): ?>
                            <tr>
                                <td class="center"><?= $index++ ?></td>
                                <td><?= $student['admission_no'] ?></td>
                                <td><a
                                        href="index.php?r=students/students_profile&id=<?= $student['student_id'] ?>"><?= $student['std_name'] ?></a>
                                </td>
                                <td><a href="index.php?r=academics/index&flag=classes"><?= $student['class_name'] ?></a>
                                    (<a
                                        href="index.php?r=academics/index&flag=sections"><?= $student['section_name'] ?></a>)
                                </td>
                                <td><?= $student['father_name'] ?></td>
                                <td><?= $student['dob'] ?></td>
                                <td><?= $student['mobile_number'] ?></td>
                                <?php if ($can['can_add'] == 1): ?>
                                    <td>
                                        <div class="hidden-sm hidden-xs action-buttons">
                                            <form id="collectFeeForm-<?= $student['student_id'] ?>" method="post"
                                                action="index.php?r=fee/feedetails&id=<?= $student['student_id'] ?>"
                                                style="display: inline;">
                                                <input type="hidden" name="_csrf"
                                                    value="<?= Yii::$app->request->getCsrfToken() ?>" />
                                                <input type="hidden" name="student_id" value="<?= $student['student_id'] ?>">
                                            </form>
                                            <a href="javascript:void(0);" class="grey"
                                                onclick="document.getElementById('collectFeeForm-<?= $student['student_id'] ?>').submit();">
                                                Collect Fee
                                            </a>
                                        </div>

                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div><!-- /.page-content -->
        </div>
    </div>
</div>