<?php
$index = (($page - 1) * 20) + 1;
if (count($students) < 1) { ?>
    <tr class="odd">
        <td valign="top" colspan="11" class="dataTables_empty">
            <?php include('nothingfound.php'); ?>
        </td>
    </tr>
    <?php } else {
    foreach ($students as $student): ?>
        <tr>
            <td class="center"><?= $index++ ?></td>
            <td><?= htmlspecialchars($student['admission_no']) ?></td>
            <td>
                <form id="view_student_<?= $student['student_id'] ?>" method="post"
                    action="index.php?r=students/students_profile" style="display:inline;">
                    <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>">
                    <input type="hidden" name="view_profile" value="true">
                    <input type="hidden" name="student_id" value="<?= $student['student_id'] ?>">
                </form>
                <a href="javascript:void(0);"
                    onclick="submitAddStudentsForm(<?= $student['student_id'] ?>)"><?= htmlspecialchars($student['std_name']) ?></a>
            </td>
            <td><?= htmlspecialchars($student['roll_no']) ?></td>
            <td><?= htmlspecialchars($student['class_name']) ?>&nbsp;&nbsp;(<?= htmlspecialchars($student['section_name']) ?>)
            </td>
            <td><?= htmlspecialchars($student['father_name']) ?></td>
            <td><?= htmlspecialchars($student['dob']) ?></td>
            <td><?= htmlspecialchars($student['gender']) ?></td>
            <td><?= htmlspecialchars($student['mobile_number']) ?></td>
            <?php if ($can['can_edit'] == 1): ?>
                <td>
                    <div class="hidden-sm hidden-xs action-buttons">
                        <!-- PDF Print Form (Hidden) -->
                        <form id="pdf_form_<?= $student['student_id'] ?>" method="POST"
                            action="index.php?r=students/print-student-pdf" target="_blank" style="display: none;">
                            <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>">
                            <input type="hidden" name="student_id" value="<?= $student['student_id'] ?>">
                        </form>

                        <!-- PDF Print Button -->
                        <a href="javascript:void(0);"
                            onclick="printStudentPdf(<?= $student['student_id'] ?>, '<?= htmlspecialchars(addslashes($student['std_name'])) ?>')"
                            class="green" title="Print Student Profile as PDF (Opens in new tab)">
                            <i class="ace-icon fa fa-file-pdf-o bigger-110"></i>
                        </a>

                        <!-- Student ID Card Button -->
                        <form id="card_form_<?= $student['student_id'] ?>" method="POST"
                            action="index.php?r=students/print-student-card" target="_blank" style="display: none;">
                            <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>">
                            <input type="hidden" name="student_id" value="<?= $student['student_id'] ?>">
                        </form>
                        <a href="javascript:void(0);"
                            onclick="document.getElementById('card_form_<?= $student['student_id'] ?>').submit();" class="purple"
                            title="Print Student ID Card (Opens in new tab)">
                            <i class="ace-icon fa fa-file-o bigger-110"></i>
                        </a>

                        <!-- Edit Button -->
                        <a href="javascript:void(0);" onclick="viewProfile(<?= $student['student_id'] ?>)"
                            title="Edit Student Information">
                            <i class="icon-only ace-icon fa fa-pencil-square-o bigger-110 blue"></i>
                        </a>

                        <!-- Delete Button -->
                        <a class="red" onclick="deleteStd(<?= $student['student_id'] ?>)" title="Delete Student">
                            <i class="ace-icon fa fa-times bigger-130"></i>
                        </a>
                    </div>
                </td>
            <?php endif; ?>
        </tr>
<?php endforeach;
} ?>