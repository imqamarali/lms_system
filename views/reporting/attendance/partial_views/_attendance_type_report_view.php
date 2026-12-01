<?php if (empty($students)): ?>
    <tr style="text-align:center">
        <td colspan="8"><?= include('nothingfound.php') ?></td>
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
            <td><?= $student['mobile_number'] ?></td>
            <td><?= $student['dob'] ?></td>
            <td><?= $student['admission_date'] ?></td>
            <td><?= $student['attendance_counts'] ?></td>
        </tr>
    <?php endforeach; ?>
<?php endif; ?>
    
