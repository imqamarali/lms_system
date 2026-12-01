<div class="page-content" style="padding: 0;">
    <div class="modal-body" style="padding: 5px">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th style="width: 4%;">Sr No</th>
                    <th style="width: 8%;">Admission No</th>
                    <th style="width: 8%;">Roll Number</th>
                    <th>Name</th>
                    <?php foreach ($exam_subjects as $exam): ?>
                        <th>
                            <?= $exam['subject_name'] ?>
                            (<?= $exam['marks_min'] ?>/<?= $exam['marks_max'] ?>)

                        </th>
                    <?php endforeach; ?>
                    <th>Grand Total</th>
                    <th>Percent(%)</th>
                    <th>Rank</th>
                    <th>Result</th>

                </tr>

            </thead>
            <tbody>
                <?php $index = 1;
                if (count($students) > 0) {
                    $students_with_percentage = [];
                    foreach ($students as $index => $student) {
                        $grand_total_obtained = 0;
                        $grand_total_max = 0;
                        $percent = 0;
                        $result = "Pass";

                        // Calculate totals using exam_subjects order
                        foreach ($exam_subjects as $subject) {
                            $subject_id = $subject['exam_subject_id'];
                            $exam = $student['subjects'][$subject_id] ?? null;
                            if ($exam) {
                                $marks_obtained = $exam['marks'] ?? 0;
                                $marks_max = $exam['marks_max'] ?? 0;
                                $grand_total_obtained += $marks_obtained;
                                $grand_total_max += $marks_max;

                                // Check if the student fails any subject
                                if ($marks_obtained < $exam['marks_min']) {
                                    $result = "Fail";
                                }
                            } else {
                                // Subject not found for this student
                                $grand_total_max += $subject['marks_max'] ?? 0;
                            }
                        }

                        if ($grand_total_max > 0) {
                            $percent = round(($grand_total_obtained / $grand_total_max) * 100, 2);
                        }

                        // Store the student along with their calculated percentage for ranking
                        $students_with_percentage[] = [
                            'student' => $student,
                            'percent' => $percent,
                            'result' => $result,
                            'grand_total_obtained' => $grand_total_obtained,
                            'grand_total_max' => $grand_total_max
                        ];
                    }
                    usort($students_with_percentage, function ($a, $b) {
                        return $b['percent'] <=> $a['percent'];
                    });
                    $rank = 1;
                    foreach ($students_with_percentage as $index => $data) {
                        $student = $data['student'];
                        $percent = $data['percent'];
                        $result = $data['result'];
                        $grand_total_obtained = $data['grand_total_obtained'];
                        $grand_total_max = $data['grand_total_max'];
                ?>

                        <tr style="color: <?= $result === "Fail" ? '#DD5A43' : '' ?>">
                            <td><?= $rank++ ?></td>
                            <td><?= $student['admission_no'] ?></td>
                            <td><?= $student['roll_no'] ?></td>
                            <td><?= $student['std_name'] ?></td>

                            <?php foreach ($exam_subjects as $subject): ?>
                                <?php
                                $subject_id = $subject['exam_subject_id'];
                                $exam = $student['subjects'][$subject_id] ?? null;
                                $marks = $exam['marks'] ?? null;
                                $marks_min = $exam['marks_min'] ?? $subject['marks_min'] ?? 0;
                                $comments = $exam['comments'] ?? null;
                                ?>
                                <td
                                    style="text-align: center; color: <?= ($marks !== null && (float)$marks < (float)$marks_min) ? '#DD5A43 !important' : 'black' ?>">
                                    <span data-rel="tooltip"
                                        title="<?= $comments ?? 'No Comments' ?>"><?= $marks !== null ? $marks : 'No Marked' ?></span>
                                </td>
                            <?php endforeach; ?>

                            <td><?= $grand_total_obtained ?> / <?= $grand_total_max ?></td>
                            <td style="color: <?= $percent < 40.00 ? '#DD5A43 !important' : '#83af70 !important' ?>">
                                <?= number_format($percent, 2) ?>%
                            </td>

                            <td><?= $rank - 1 ?></td> <!-- The rank is assigned here -->

                            <td style="text-align: center;">
                                <label
                                    style="color:aliceblue; width: 80%; background: <?= $result === "Fail" ? '#DD5A43 !important' : '#83af70 !important' ?>">
                                    <?= $result ?>
                                </label>
                            </td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="<?= (count($exam_subjects) + 8) ?>">
                            <div align="center">No data available in table <br> <br>
                                <img src="<?= Yii::$app->request->baseUrl . "/system_images/addnewitem.svg" ?>"
                                    width="150"><br><br> <span class="text-success bolds"><i class="fa fa-arrow-left"></i>
                                    Search with different
                                    criteria.</span>
                                <div></div>
                            </div>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

    </div>
</div>