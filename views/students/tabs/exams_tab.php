<div id="exams" class="tab-pane fade in <?php echo $selected == 'exams' ? 'active' : '' ?>">

    <?php if (count($exam_wise_results) > 0) { ?>
        <fieldset>
            <?php foreach ($exam_wise_results as $exam) { ?>
                <div class="widget-box">
                    <div class="widget-header widget-header-blue widget-header-flat toggle-header">
                        <h4 class="widget-title lighter"><?= $exam['exam_name'] ?></h4>
                    </div>
                    <div class="widget-body">
                        <div class="widget-main">
                            <div id="fuelux-wizard-container">

                                <!-- Overall Statistics Section -->
                                <div class="col-md-12" style="background: lightgrey;text-align: center;">
                                    <div class="bgtgray">
                                        <?php
                                        // Define colors for pass and fail
                                        $fail_color = '#dd5a4326'; // Light red background for fail
                                        $pass_color = '#83af70'; // Green background for pass

                                        // Initialize variables for calculations
                                        $grand_total_obtained = 0;
                                        $grand_total_max = 0;
                                        $percent = 0;
                                        $rank = 5; // Assuming rank is predefined or fetched from the database
                                        $result = "Pass"; // Default result
                                        $division = "First"; // Default division

                                        // Calculate grand totals and check for pass/fail
                                        foreach ($exam['subjects'] as $subject) {
                                            $marks_obtained = $subject['marks'] ?? 0;
                                            $marks_max = $subject['marks_max'] ?? 0;
                                            $grand_total_obtained += $marks_obtained;
                                            $grand_total_max += $marks_max;

                                            // Check if the student failed in any subject
                                            if ($marks_obtained < $subject['marks_min']) {
                                                $result = "Fail";
                                                $division = "N/A"; // No division if failed
                                            }
                                        }

                                        // Calculate percentage
                                        if ($grand_total_max > 0) {
                                            $percent = round(($grand_total_obtained / $grand_total_max) * 100, 2);
                                        }

                                        // Determine division based on percentage
                                        if ($result === "Pass") {
                                            if ($percent >= 80) {
                                                $division = "First";
                                            } elseif ($percent >= 60) {
                                                $division = "Second";
                                            } elseif ($percent >= 40) {
                                                $division = "Third";
                                            } else {
                                                $division = "N/A";
                                            }
                                        }
                                        ?>

                                        <!-- Percentage -->
                                        <div class="col-sm-3 col-lg-2 col-md-3">
                                            <div class="description-block">
                                                <h5 class="description-header">Percentage : <span
                                                        class="description-text"><?= $percent ?>%</span></h5>
                                            </div>
                                        </div>

                                        <!-- Rank -->
                                        <div class="col-sm-1 pull">
                                            <div class="description-block">
                                                <h5 class="description-header">Rank : <span
                                                        class="description-text"><?= $rank ?></span></h5>
                                            </div>
                                        </div>

                                        <!-- Result and Division -->
                                        <div class="col-sm-4 col-lg-4 col-md-4 border-right">
                                            <div class="description-block">
                                                <h5 class="description-header">Result :<span class="description-text">
                                                        <span class="label"
                                                            style="background: <?= $result === "Pass" ? $pass_color : '#DD5A43 !important' ?>; margin-right: 5px;">
                                                            <?= $result ?>
                                                        </span> Division : <?= $division ?>
                                                    </span></h5>
                                            </div>
                                        </div>

                                        <!-- Grand Total -->
                                        <div class="col-sm-2 col-lg-2 col-md-2 border-right">
                                            <div class="description-block">
                                                <h5 class="description-header">Grand Total : <span
                                                        class="description-text"><?= $grand_total_max ?></span></h5>
                                            </div>
                                        </div>

                                        <!-- Total Obtained Marks -->
                                        <div class="col-sm-3 col-lg-3 col-md-3 border-right">
                                            <div class="description-block">
                                                <h5 class="description-header">Total Obtain Marks : <span
                                                        class="description-text"><?= $grand_total_obtained ?></span></h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Table for Subject-wise Marks -->
                                <table class="table table-striped table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th style="width: 4%;">#</th>
                                            <th>Subject Name</th>
                                            <th>Max Marks</th>
                                            <th>Min Marks</th>
                                            <th>Marks Obtained</th>
                                            <th>Attendance</th>
                                            <th>Comments</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $index = 1; ?>
                                        <?php foreach ($exam['subjects'] as $subject_id => $subject) { ?>
                                            <tr
                                                style="background: <?= (float)$subject['marks'] < (float)$subject['marks_min'] ? $fail_color : '' ?>;">
                                                <td><?= $index++ ?></td>
                                                <td><?= $subject['subject_name'] ?></td>
                                                <td><?= $subject['marks_max'] ?></td>
                                                <td><?= $subject['marks_min'] ?></td>
                                                <td
                                                    style="text-align: center; color: <?= (float)$subject['marks'] < (float)$subject['marks_min'] ? '#DD5A43 !important' : 'black' ?>">
                                                    <?= $subject['marks'] ?? 'No Marked' ?>
                                                </td>
                                                <td><?= $subject['attendance'] ?? 'N/A' ?></td>
                                                <td><?= $subject['comments'] ?? 'No Comments' ?></td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </fieldset>
    <?php } else { ?>
        <div class="alert alert-success">
            No Exams Record yet!
        </div>
    <?php } ?>
</div>


<!-- Include Bootstrap JS for modal functionality -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<!-- Repeat for other sections -->

<script>
    $(document).ready(function() {
        // Attach click event to widget headers
        $('.toggle-header').on('click', function() {
            // Toggle visibility of the corresponding body
            $(this).next('.widget-body').slideToggle();
            // Optionally, toggle an active class on the header
            $(this).toggleClass('active');
        });
    });
</script>

<style>
    .widget-header.active {
        background-color: #f0f0f0;
        /* Optional styling for active header */
    }
</style>