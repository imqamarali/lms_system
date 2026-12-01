<?php if (empty($students)): ?>
<tr style="text-align:center">
    <td colspan="10"><?= include('nothingfound.php') ?></td>
</tr>
<?php else: ?>
<?php $index = 1; ?>
<?php foreach ($students as $student): ?>
<tr>
    <td class="center"><?= $index++ ?></td>
    <td><?= $student['admission_no'] ?></td>
    <td><?= $student['roll_no'] ?></td>
    <td>
        <form id="view_student_<?= $student['student_id'] ?>" method="post"
            action="index.php?r=students/students_profile" style="display:inline;">
            <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>">
            <input type="hidden" name="view_profile" value="true">
            <input type="hidden" name="student_id" value="<?= $student['student_id'] ?>">
        </form>
        <a href="javascript:void(0);"
            onclick="submitAddStudentsForm(<?= $student['student_id'] ?>)"><?= $student['std_name'] ?></a>
    </td>
    <td><?= $student['father_name'] ?></td>
    <td><?= $student['class_name'] ?>&nbsp;(<?= $student['section_name'] ?>)</td>
    <td><?= $student['name'] ?></td>
    <td><?= $student['mobile_number'] ?></td>
    <td><?= $student['dob'] ?></td>
    <td>
        <?php if (!empty($student['promotions'])): ?>
        <a href="index.php?r=students/student_history&student_id=<?= $student['student_id'] ?>"
            class="btn btn-xs btn-info">
            <i class="ace-icon fa fa-history"></i> View History (<?= count($student['promotions']) ?>)
        </a>
        <?php else: ?>
        <span class="text-muted">No history</span>
        <?php endif; ?>
    </td>
</tr>
<?php endforeach; ?>

<!-- Pagination controls -->
<tr>
    <td colspan="10">
        <div>
            <ul class="pagination">
                <!-- "Previous" Button -->
                <?php if ($currentPage > 1): ?>
                <li>
                    <a href="javascript:void(0)" onclick="loadPage(1)">
                        <i class="ace-icon fa fa-angle-double-left"></i>
                    </a>
                </li>
                <li>
                    <a href="javascript:void(0)" onclick="loadPage(<?= $currentPage - 1 ?>)">
                        <i class="ace-icon fa fa-angle-left"></i>
                    </a>
                </li>
                <?php else: ?>
                <li class="disabled">
                    <a href="#">
                        <i class="ace-icon fa fa-angle-double-left"></i>
                    </a>
                </li>
                <li class="disabled">
                    <a href="#">
                        <i class="ace-icon fa fa-angle-left"></i>
                    </a>
                </li>
                <?php endif; ?>

                <!-- Page Numbers -->
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="<?= $i == $currentPage ? 'active' : '' ?>">
                    <a href="javascript:void(0)" onclick="loadPage(<?= $i ?>)">
                        <?= $i ?>
                    </a>
                </li>
                <?php endfor; ?>

                <!-- "Next" Button -->
                <?php if ($currentPage < $totalPages): ?>
                <li>
                    <a href="javascript:void(0)" onclick="loadPage(<?= $currentPage + 1 ?>)">
                        <i class="ace-icon fa fa-angle-right"></i>
                    </a>
                </li>
                <li>
                    <a href="javascript:void(0)" onclick="loadPage(<?= $totalPages ?>)">
                        <i class="ace-icon fa fa-angle-double-right"></i>
                    </a>
                </li>
                <?php else: ?>
                <li class="disabled">
                    <a href="#">
                        <i class="ace-icon fa fa-angle-right"></i>
                    </a>
                </li>
                <li class="disabled">
                    <a href="#">
                        <i class="ace-icon fa fa-angle-double-right"></i>
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </div>
    </td>

</tr>
<?php endif; ?>

<script>
function submitAddStudentsForm(id) {
    document.getElementById("view_student_" + id).submit();
}
</script>