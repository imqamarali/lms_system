<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <?php if ($isStudentRole): ?>
                    <a href="index.php?r=site/index">Dashboard</a>
                    <?php else: ?>
                    <a href="index.php?r=students/index">Students Information</a>
                    <?php endif; ?>
                </li>
                <li class="active"><?= $isStudentRole ? 'My Profile' : 'Student Profile' ?></li>

                <!-- Action Icons (Not shown for student role) -->
                <?php if (!empty($student['student_id']) && !$isStudentRole): ?>
                <div class="nav-search" id="nav-search" style="margin-right: 40px;">
                    <a href="#" data-toggle="modal" data-target="#loginModal" title="Login Setup">
                        <i class="ace-icon fa fa-key icon-animated-vertical bigger-150" style="color: #669fc7;"></i>
                    </a>
                </div>
                <?php endif; ?>
            </ul>
        </div>

        <div class="page-content">
            <div class="row">
                <!-- Left Column - Profile Card -->
                <div class="col-sm-3">
                    <div class="widget-box">
                        <div class="widget-body">
                            <div class="widget-main" style="text-align: center;">
                                <!-- Profile Picture -->
                                <div style="margin: 20px 0;">
                                    <img src="https://cdn.pixabay.com/photo/2015/03/04/22/35/avatar-659652_640.png"
                                        alt="Student Photo"
                                        style="width: 150px; height: 150px; border-radius: 50%; border: 3px solid #ddd; box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);">
                                </div>

                                <!-- Student Name -->
                                <h4 style="margin: 10px 0;">
                                    <strong><?= htmlspecialchars($student['student_name'] ?? '') ?></strong>
                                </h4>
                                <p style="color: #666; margin: 5px 0;">
                                    <?= htmlspecialchars($student['class_name'] ?? 'N/A') ?>
                                    (<?= htmlspecialchars($student['section_name'] ?? 'N/A') ?>)
                                </p>

                                <?php if ($student['is_disabled']): ?>
                                <span class="label label-danger arrowed-in">Disabled</span>
                                <?php else: ?>
                                <span class="label label-success arrowed-in">Active</span>
                                <?php endif; ?>

                                <hr style="margin: 15px 0;">

                                <!-- Quick Info -->
                                <div style="text-align: left; padding: 0 10px;">
                                    <p><i class="ace-icon fa fa-id-card blue"></i> <strong>Admission No:</strong><br>
                                        <small><?= htmlspecialchars($student['admission_no'] ?? 'N/A') ?></small>
                                    </p>
                                    <p><i class="ace-icon fa fa-hashtag green"></i> <strong>Roll No:</strong><br>
                                        <small><?= htmlspecialchars($student['roll_no'] ?? 'N/A') ?></small>
                                    </p>
                                    <p><i class="ace-icon fa fa-envelope orange"></i> <strong>Email:</strong><br>
                                        <small><?= htmlspecialchars($student['email'] ?? 'N/A') ?></small>
                                    </p>
                                    <p><i class="ace-icon fa fa-phone purple"></i> <strong>Mobile:</strong><br>
                                        <small><?= htmlspecialchars($student['mobile_number'] ?? 'N/A') ?></small>
                                    </p>
                                    <p><i class="ace-icon fa fa-calendar red"></i> <strong>Session:</strong><br>
                                        <small><?= htmlspecialchars($student['session_name'] ?? 'N/A') ?></small>
                                    </p>
                                </div>

                                <hr style="margin: 15px 0;">

                                <!-- Action Buttons -->
                                <?php if ($can_disable): ?>
                                <div style="margin: 10px 0;">
                                    <?php if ($student['is_disabled']): ?>
                                    <button class="btn btn-success btn-sm" data-toggle="modal"
                                        data-target="#enableModal">
                                        <i class="ace-icon fa fa-unlock"></i> Enable Student
                                    </button>
                                    <?php else: ?>
                                    <button class="btn btn-danger btn-sm" data-toggle="modal"
                                        data-target="#disableModal">
                                        <i class="ace-icon fa fa-lock"></i> Disable Student
                                    </button>
                                    <?php endif; ?>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Stats -->
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h5 class="widget-title">
                                <i class="ace-icon fa fa-bar-chart"></i>
                                Quick Stats
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main">
                                <!-- Attendance Stats -->
                                <div class="row">
                                    <div class="col-xs-12">
                                        <div class="stat-box"
                                            style="text-align: center; padding: 12px; background: linear-gradient(135deg, #87B87F 0%, #6FB87F 100%); border-radius: 6px; margin-bottom: 10px;">
                                            <h2 style="margin: 0; color: white; font-weight: bold;">
                                                <?= $attendance_percentage ?? 0 ?>%
                                            </h2>
                                            <small style="color: white; opacity: 0.9;">Attendance Rate (30d)</small>
                                        </div>
                                    </div>
                                    <div class="col-xs-4">
                                        <div class="stat-box" style="text-align: center; padding: 8px;">
                                            <h4 style="margin: 0; color: #87B87F;">
                                                <?= $attendance_summary['present'] ?? 0 ?></h4>
                                            <small style="font-size: 9px;">Present</small>
                                        </div>
                                    </div>
                                    <div class="col-xs-4">
                                        <div class="stat-box" style="text-align: center; padding: 8px;">
                                            <h4 style="margin: 0; color: #D15B47;">
                                                <?= $attendance_summary['absent'] ?? 0 ?></h4>
                                            <small style="font-size: 9px;">Absent</small>
                                        </div>
                                    </div>
                                    <div class="col-xs-4">
                                        <div class="stat-box" style="text-align: center; padding: 8px;">
                                            <h4 style="margin: 0; color: #ffa726;">
                                                <?= $attendance_summary['late'] ?? 0 ?></h4>
                                            <small style="font-size: 9px;">Late</small>
                                        </div>
                                    </div>
                                </div>
                                <hr style="margin: 10px 0;">

                                <!-- Fee Stats -->
                                <div class="row">
                                    <div class="col-xs-6">
                                        <div class="stat-box" style="text-align: center; padding: 10px;">
                                            <h4 style="margin: 0; color: #6FB3E0;">
                                                Rs.<?= number_format($fee_summary['total_fee'] ?? 0, 0) ?></h4>
                                            <small>Total Fee</small>
                                        </div>
                                    </div>
                                    <div class="col-xs-6">
                                        <div class="stat-box" style="text-align: center; padding: 10px;">
                                            <h4 style="margin: 0; color: #87B87F;">
                                                Rs.<?= number_format($fee_summary['total_paid'] ?? 0, 0) ?></h4>
                                            <small>Paid</small>
                                        </div>
                                    </div>
                                </div>
                                <hr style="margin: 10px 0;">

                                <!-- Balance & Status -->
                                <div class="row">
                                    <div class="col-xs-12">
                                        <div class="stat-box"
                                            style="text-align: center; padding: 10px; background: <?= ($fee_summary['total_balance'] ?? 0) > 0 ? '#f8d7da' : '#d4edda' ?>; border-radius: 4px;">
                                            <h4
                                                style="margin: 0; color: <?= ($fee_summary['total_balance'] ?? 0) > 0 ? '#721c24' : '#155724' ?>;">
                                                Rs.<?= number_format($fee_summary['total_balance'] ?? 0, 0) ?></h4>
                                            <small
                                                style="color: <?= ($fee_summary['total_balance'] ?? 0) > 0 ? '#721c24' : '#155724' ?>;">
                                                <strong><?= ($fee_summary['total_balance'] ?? 0) > 0 ? 'Balance Due' : 'All Paid!' ?></strong>
                                            </small>
                                        </div>
                                    </div>
                                </div>

                                <!-- Fee Action Buttons -->
                                <div style="margin-top: 15px;">
                                    <a target="_blank"
                                        href="index.php?r=fee/feedetails<?= $isStudentRole ? '' : '&id=' . $student['student_id'] ?>"
                                        class="btn btn-primary btn-block btn-sm">
                                        <i class="ace-icon fa fa-money"></i>
                                        View Fee Details
                                    </a>
                                    <?php if (($fee_summary['total_balance'] ?? 0) > 0): ?>
                                    <button
                                        onclick="checkPaymentIntegrationAndRedirect('<?= $isStudentRole ? '' : '&student_id=' . $student['student_id'] ?>')"
                                        class="btn btn-success btn-block btn-sm" style="margin-top: 5px;">
                                        <i class="ace-icon fa fa-credit-card"></i>
                                        Pay Online (Rs. <?= number_format($fee_summary['total_balance'] ?? 0, 0) ?>)
                                    </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Details -->
                <div class="col-sm-9">
                    <div class="widget-box">
                        <div class="widget-header widget-header-blue widget-header-flat">
                            <h4 class="widget-title lighter">
                                <i class="ace-icon fa fa-graduation-cap"></i>
                                Student Information
                            </h4>
                        </div>

                        <div class="widget-body">
                            <div class="widget-main">
                                <!-- Row 1: Personal Information & Academic Information -->
                                <div class="row">
                                    <!-- Personal Information -->
                                    <div class="col-sm-6">
                                        <h5 class="header smaller lighter blue">
                                            <i class="ace-icon fa fa-info-circle"></i>
                                            Personal Information
                                        </h5>
                                        <div class="profile-user-info profile-user-info-striped">
                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Student ID</div>
                                                <div class="profile-info-value">
                                                    <span
                                                        class="label label-primary"><?= htmlspecialchars($student['student_id'] ?? '') ?></span>
                                                </div>
                                            </div>

                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Full Name</div>
                                                <div class="profile-info-value">
                                                    <span><strong><?= htmlspecialchars($student['student_name'] ?? '') ?></strong></span>
                                                </div>
                                            </div>

                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Gender</div>
                                                <div class="profile-info-value">
                                                    <span>
                                                        <i
                                                            class="fa fa-<?= ($student['gender'] ?? '') == 'Male' ? 'male' : 'female' ?>"></i>
                                                        <?= htmlspecialchars($student['gender'] ?? 'N/A') ?>
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Date of Birth</div>
                                                <div class="profile-info-value">
                                                    <span>
                                                        <?php
                                                        if (!empty($student['dob'])) {
                                                            $dob = new DateTime($student['dob']);
                                                            $age = $dob->diff(new DateTime())->y;
                                                            echo htmlspecialchars($dob->format('M d, Y')) . " <small>($age years)</small>";
                                                        } else {
                                                            echo 'N/A';
                                                        }
                                                        ?>
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Email</div>
                                                <div class="profile-info-value">
                                                    <a href="mailto:<?= htmlspecialchars($student['email'] ?? '') ?>">
                                                        <i class="fa fa-envelope"></i>
                                                        <?= htmlspecialchars($student['email'] ?? 'N/A') ?>
                                                    </a>
                                                </div>
                                            </div>

                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Mobile Number</div>
                                                <div class="profile-info-value">
                                                    <a
                                                        href="tel:<?= htmlspecialchars($student['mobile_number'] ?? '') ?>">
                                                        <i class="fa fa-phone"></i>
                                                        <?= htmlspecialchars($student['mobile_number'] ?? 'N/A') ?>
                                                    </a>
                                                </div>
                                            </div>

                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Current Address</div>
                                                <div class="profile-info-value">
                                                    <span><?= htmlspecialchars($student['current_address'] ?? 'N/A') ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Academic Information -->
                                    <div class="col-sm-6">
                                        <h5 class="header smaller lighter green">
                                            <i class="ace-icon fa fa-graduation-cap"></i>
                                            Academic Information
                                        </h5>
                                        <div class="profile-user-info profile-user-info-striped">
                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Admission No</div>
                                                <div class="profile-info-value">
                                                    <span
                                                        class="label label-info"><?= htmlspecialchars($student['admission_no'] ?? 'N/A') ?></span>
                                                </div>
                                            </div>

                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Roll No</div>
                                                <div class="profile-info-value">
                                                    <span><?= htmlspecialchars($student['roll_no'] ?? 'N/A') ?></span>
                                                </div>
                                            </div>

                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Class</div>
                                                <div class="profile-info-value">
                                                    <span><?= htmlspecialchars($student['class_name'] ?? 'N/A') ?></span>
                                                </div>
                                            </div>

                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Section</div>
                                                <div class="profile-info-value">
                                                    <span><?= htmlspecialchars($student['section_name'] ?? 'N/A') ?></span>
                                                </div>
                                            </div>

                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Category</div>
                                                <div class="profile-info-value">
                                                    <span><?= htmlspecialchars($student['category_name'] ?? 'N/A') ?></span>
                                                </div>
                                            </div>

                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Admission Date</div>
                                                <div class="profile-info-value">
                                                    <span><?= htmlspecialchars($student['date_of_admission'] ?? 'N/A') ?></span>
                                                </div>
                                            </div>

                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Session</div>
                                                <div class="profile-info-value">
                                                    <span><?= htmlspecialchars($student['session_name'] ?? 'N/A') ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="space-12"></div>

                                <!-- Row 2: Parent Information & Fee Information -->
                                <div class="row">
                                    <!-- Parent Information -->
                                    <div class="col-sm-6">
                                        <h5 class="header smaller lighter purple">
                                            <i class="ace-icon fa fa-users"></i>
                                            Parent Information
                                        </h5>
                                        <div class="profile-user-info profile-user-info-striped">
                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Father's Name</div>
                                                <div class="profile-info-value">
                                                    <span><?= htmlspecialchars($student['father_name'] ?? 'N/A') ?></span>
                                                </div>
                                            </div>

                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Father's Phone</div>
                                                <div class="profile-info-value">
                                                    <a
                                                        href="tel:<?= htmlspecialchars($student['father_phone'] ?? '') ?>">
                                                        <?= htmlspecialchars($student['father_phone'] ?? 'N/A') ?>
                                                    </a>
                                                </div>
                                            </div>

                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Father's Occupation</div>
                                                <div class="profile-info-value">
                                                    <span><?= htmlspecialchars($student['father_occupation'] ?? 'N/A') ?></span>
                                                </div>
                                            </div>

                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Mother's Name</div>
                                                <div class="profile-info-value">
                                                    <span><?= htmlspecialchars($student['mother_name'] ?? 'N/A') ?></span>
                                                </div>
                                            </div>

                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Mother's Phone</div>
                                                <div class="profile-info-value">
                                                    <a
                                                        href="tel:<?= htmlspecialchars($student['mother_phone'] ?? '') ?>">
                                                        <?= htmlspecialchars($student['mother_phone'] ?? 'N/A') ?>
                                                    </a>
                                                </div>
                                            </div>

                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Mother's Occupation</div>
                                                <div class="profile-info-value">
                                                    <span><?= htmlspecialchars($student['mother_occupation'] ?? 'N/A') ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Fee Information -->
                                    <div class="col-sm-6">
                                        <h5 class="header smaller lighter orange">
                                            <i class="ace-icon fa fa-money"></i>
                                            Fee Information
                                        </h5>
                                        <div class="profile-user-info profile-user-info-striped">
                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Total Fee</div>
                                                <div class="profile-info-value">
                                                    <span class="label label-info">Rs.
                                                        <?= number_format($fee_summary['total_fee'] ?? 0, 2) ?></span>
                                                </div>
                                            </div>

                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Total Paid</div>
                                                <div class="profile-info-value">
                                                    <span class="label label-success">Rs.
                                                        <?= number_format($fee_summary['total_paid'] ?? 0, 2) ?></span>
                                                </div>
                                            </div>

                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Balance Due</div>
                                                <div class="profile-info-value">
                                                    <?php
                                                    $balance = $fee_summary['total_balance'] ?? 0;
                                                    $color = $balance > 0 ? 'label-danger' : 'label-success';
                                                    ?>
                                                    <span class="label <?= $color ?>">Rs.
                                                        <?= number_format($balance, 2) ?></span>
                                                </div>
                                            </div>

                                            <?php if (($fee_summary['total_discount'] ?? 0) > 0): ?>
                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Total Discount</div>
                                                <div class="profile-info-value">
                                                    <span class="label label-success">Rs.
                                                        <?= number_format($fee_summary['total_discount'] ?? 0, 2) ?></span>
                                                </div>
                                            </div>
                                            <?php endif; ?>

                                            <?php if (($fee_summary['total_fine'] ?? 0) > 0): ?>
                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Total Fine</div>
                                                <div class="profile-info-value">
                                                    <span class="label label-warning">Rs.
                                                        <?= number_format($fee_summary['total_fine'] ?? 0, 2) ?></span>
                                                </div>
                                            </div>
                                            <?php endif; ?>
                                        </div>

                                        <!-- Fee Action Buttons -->
                                        <div style="margin-top: 15px;">
                                            <a href="index.php?r=fee/feedetails<?= $isStudentRole ? '' : '&id=' . $student['student_id'] ?>"
                                                class="btn btn-primary btn-block btn-sm">
                                                <i class="ace-icon fa fa-list"></i>
                                                View Complete Fee Details
                                            </a>
                                            <?php if ($balance > 0): ?>
                                            <button
                                                onclick="checkPaymentIntegrationAndRedirect('<?= $isStudentRole ? '' : '&student_id=' . $student['student_id'] ?>')"
                                                class="btn btn-success btn-block btn-sm" style="margin-top: 5px;">
                                                <i class="ace-icon fa fa-credit-card"></i>
                                                Pay Online (Rs. <?= number_format($balance, 2) ?>)
                                            </button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Weekly Timetable (Period-Wise View) -->
                    <?php if (!empty($weekly_timetable)): ?>
                    <div class="widget-box" style="margin-top: 20px;">
                        <div class="widget-header widget-header-blue widget-header-flat">
                            <h4 class="widget-title">
                                <i class="ace-icon fa fa-calendar"></i>
                                My Weekly Class Schedule
                            </h4>
                            <div class="widget-toolbar">
                                <span class="label label-info">
                                    <i class="fa fa-book"></i>
                                    <?php
                                        $uniqueSubjects = array_unique(array_column($weekly_timetable, 'subject_name'));
                                        echo count($uniqueSubjects) . ' Subject' . (count($uniqueSubjects) > 1 ? 's' : '');
                                        ?>
                                </span>
                            </div>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main no-padding">
                                <div style="overflow-x: auto;">
                                    <?php
                                        // Group attendance by date and period
                                        $attendanceByDatePeriod = [];
                                        foreach ($weekly_attendance ?? [] as $record) {
                                            $key = $record['attendance_date'] . '_' . ($record['period_id'] ?? '0');
                                            $attendanceByDatePeriod[$key] = $record;
                                        }

                                        // Group timetable by period
                                        $timetableByPeriod = [];
                                        $periods = [];

                                        foreach ($weekly_timetable as $entry) {
                                            $periodId = $entry['time_period_id'];
                                            if (!isset($periods[$periodId])) {
                                                $periods[$periodId] = [
                                                    'id' => $periodId,
                                                    'name' => $entry['period_name'],
                                                    'start' => $entry['start_time'],
                                                    'end' => $entry['end_time'],
                                                    'order' => $entry['period_order'],
                                                    'type' => $entry['period_type']
                                                ];
                                            }
                                            if (!isset($timetableByPeriod[$periodId])) {
                                                $timetableByPeriod[$periodId] = [];
                                            }
                                            $timetableByPeriod[$periodId][$entry['day_of_week']] = $entry;
                                        }

                                        // Sort periods by order
                                        uasort($periods, function ($a, $b) {
                                            return $a['order'] - $b['order'];
                                        });

                                        $todayDayNum = date('N');
                                        $dayNamesHeader = ['', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
                                        ?>

                                    <table class="table table-bordered" style="margin: 0; font-size: 10px;">
                                        <thead>
                                            <tr style="background: #2283C5; color: white;">
                                                <th
                                                    style="min-width: 120px; position: sticky; left: 0; z-index: 20; background: #2283C5;">
                                                    <i class="fa fa-clock-o"></i> Period / Time
                                                </th>
                                                <?php for ($d = 1; $d <= 7; $d++):
                                                        $isToday = ($d == $todayDayNum);
                                                        $dayDate = date('Y-m-d', strtotime('monday this week +' . ($d - 1) . ' days'));
                                                        $dayNum = date('d', strtotime($dayDate));
                                                    ?>
                                                <th
                                                    style="background: <?= $isToday ? '#ffc107' : '#2283C5' ?>; color: white; text-align: center; min-width: 140px;">
                                                    <div style="font-weight: bold; font-size: 12px;">
                                                        <?= $dayNamesHeader[$d] ?>
                                                    </div>
                                                    <div style="font-size: 9px; opacity: 0.9;">
                                                        <?= date('M', strtotime($dayDate)) ?> <?= $dayNum ?>
                                                    </div>
                                                    <?php if ($isToday): ?>
                                                    <div style="font-size: 8px; margin-top: 2px;">
                                                        <span
                                                            style="background: rgba(255,255,255,0.3); padding: 1px 4px; border-radius: 2px;">TODAY</span>
                                                    </div>
                                                    <?php endif; ?>
                                                </th>
                                                <?php endfor; ?>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($periods as $periodId => $period):
                                                    // Skip non-class periods
                                                    if ($period['type'] !== 'class') continue;
                                                ?>
                                            <tr>
                                                <td class="period-label"
                                                    style="background: #EFF3F8; font-weight: bold; vertical-align: middle; position: sticky; left: 0; z-index: 10;">
                                                    <div style="font-size: 11px; color: #478FCA; font-weight: bold;">
                                                        <?= htmlspecialchars($period['name']) ?>
                                                    </div>
                                                    <div style="font-size: 9px; color: #999; margin-top: 2px;">
                                                        <?= substr($period['start'], 0, 5) ?> -
                                                        <?= substr($period['end'], 0, 5) ?>
                                                    </div>
                                                </td>
                                                <?php
                                                        $todayDay = date('N');
                                                        for ($day = 1; $day <= 7; $day++):
                                                            $entry = $timetableByPeriod[$periodId][$day] ?? null;
                                                            $isTodayColumn = ($day == $todayDay);

                                                            // Get attendance for this day/period
                                                            $dayDate = date('Y-m-d', strtotime('monday this week +' . ($day - 1) . ' days'));
                                                            $attendanceKey = $dayDate . '_' . $periodId;
                                                            $attendanceRecord = $attendanceByDatePeriod[$attendanceKey] ?? null;

                                                            $cellBg = $isTodayColumn ? '#fff9e6' : 'white';
                                                            $borderStyle = $isTodayColumn ? 'border-left: 3px solid #ffc107; border-right: 3px solid #ffc107;' : '';

                                                            if ($entry):
                                                                // Determine attendance badge
                                                                $attendanceBadge = '';
                                                                if ($attendanceRecord) {
                                                                    $status = $attendanceRecord['status'];
                                                                    $badgeClass = '';
                                                                    $badgeIcon = '';
                                                                    $badgeText = '';

                                                                    switch ($status) {
                                                                        case 'present':
                                                                            $badgeClass = 'success';
                                                                            $badgeIcon = 'check';
                                                                            $badgeText = 'P';
                                                                            $cellBg = $isTodayColumn ? '#e8f8e8' : '#f0f9f0';
                                                                            break;
                                                                        case 'absent':
                                                                            $badgeClass = 'danger';
                                                                            $badgeIcon = 'times';
                                                                            $badgeText = 'A';
                                                                            $cellBg = $isTodayColumn ? '#ffe6e6' : '#fff0f0';
                                                                            break;
                                                                        case 'late':
                                                                            $badgeClass = 'warning';
                                                                            $badgeIcon = 'clock-o';
                                                                            $badgeText = 'L';
                                                                            $cellBg = $isTodayColumn ? '#fff8e6' : '#fffbf0';
                                                                            break;
                                                                        case 'excused':
                                                                            $badgeClass = 'info';
                                                                            $badgeIcon = 'info-circle';
                                                                            $badgeText = 'E';
                                                                            $cellBg = $isTodayColumn ? '#e6f5ff' : '#f0f8ff';
                                                                            break;
                                                                    }

                                                                    $attendanceBadge = '<div style="text-align: center; margin-top: 5px;">
                                                                <span class="label label-' . $badgeClass . '" style="font-size: 10px; padding: 3px 8px;">
                                                                    <i class="fa fa-' . $badgeIcon . '"></i> ' . $badgeText . '
                                                                </span>
                                                            </div>';
                                                                }
                                                        ?>
                                                <td class="slot-filled"
                                                    style="background: <?= $cellBg ?>; padding: 10px; vertical-align: top; <?= $borderStyle ?>">
                                                    <div
                                                        style="font-weight: bold; color: #478FCA; margin-bottom: 4px; font-size: 11px;">
                                                        <i class="fa fa-book"></i>
                                                        <?= htmlspecialchars($entry['subject_name']) ?>
                                                    </div>
                                                    <div style="font-size: 10px; color: #666; margin-bottom: 3px;">
                                                        <i class="fa fa-user"></i>
                                                        <?= htmlspecialchars($entry['teacher_name']) ?>
                                                    </div>
                                                    <?php if ($entry['room_number']): ?>
                                                    <div style="font-size: 9px; color: #f39c12; margin-bottom: 3px;">
                                                        <i class="fa fa-map-marker"></i>
                                                        Room <?= htmlspecialchars($entry['room_number']) ?>
                                                    </div>
                                                    <?php endif; ?>
                                                    <?= $attendanceBadge ?>
                                                </td>
                                                <?php else: ?>
                                                <td class="slot-empty"
                                                    style="text-align: center; color: #ccc; background: <?= $isTodayColumn ? '#fffbf0' : '#fafafa' ?>; vertical-align: middle; <?= $borderStyle ?>">
                                                    <i class="fa fa-minus-circle"
                                                        style="font-size: 18px; opacity: 0.3;"></i>
                                                    <div style="font-size: 9px; margin-top: 3px;">No Class</div>
                                                </td>
                                                <?php endif; ?>
                                                <?php endfor; ?>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Legend -->
                                <div style="padding: 10px; background: #f8f9fa; border-top: 2px solid #ddd;">
                                    <div
                                        style="display: flex; flex-wrap: wrap; gap: 12px; align-items: center; font-size: 10px;">
                                        <strong style="color: #333;">Attendance Legend:</strong>
                                        <span class="label label-success" style="padding: 3px 8px;">
                                            <i class="fa fa-check"></i> P = Present
                                        </span>
                                        <span class="label label-danger" style="padding: 3px 8px;">
                                            <i class="fa fa-times"></i> A = Absent
                                        </span>
                                        <span class="label label-warning" style="padding: 3px 8px;">
                                            <i class="fa fa-clock-o"></i> L = Late
                                        </span>
                                        <span class="label label-info" style="padding: 3px 8px;">
                                            <i class="fa fa-info-circle"></i> E = Excused
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- This Week's Attendance Section (Moved Here) -->
                    <?php if (!empty($weekly_attendance)): ?>
                    <div class="widget-box" style="margin-top: 20px;">
                        <div class="widget-header widget-header-green widget-header-flat">
                            <h4 class="widget-title">
                                <i class="ace-icon fa fa-calendar-check-o"></i>
                                This Week's Attendance
                            </h4>
                            <div class="widget-toolbar">
                                <span class="label label-success">
                                    <?php
                                        $weekStart = date('M d', strtotime('monday this week'));
                                        $weekEnd = date('M d, Y', strtotime('sunday this week'));
                                        echo "$weekStart - $weekEnd";
                                        ?>
                                </span>
                            </div>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-12">
                                <!-- Visual Week Calendar - Enhanced Design -->
                                <div
                                    style="display: grid; grid-template-columns: repeat(auto-fit, minmax(130px, 1fr)); gap: 12px; margin-bottom: 20px;">
                                    <?php
                                        $dayNames = ['', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
                                        $fullDayNames = ['', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

                                        // Group attendance by date
                                        $attendanceByDate = [];
                                        foreach ($weekly_attendance as $record) {
                                            $date = $record['attendance_date'];
                                            if (!isset($attendanceByDate[$date])) {
                                                $attendanceByDate[$date] = [];
                                            }
                                            $attendanceByDate[$date][] = $record;
                                        }

                                        // Display days of week
                                        for ($dayNum = 1; $dayNum <= 7; $dayNum++):
                                            $dayDate = date('Y-m-d', strtotime('monday this week +' . ($dayNum - 1) . ' days'));
                                            $dayRecords = $attendanceByDate[$dayDate] ?? [];
                                            $isToday = ($dayDate == date('Y-m-d'));

                                            // Calculate day status
                                            $dayStatus = 'not-marked';
                                            $presentCount = 0;
                                            $absentCount = 0;
                                            $lateCount = 0;
                                            $excusedCount = 0;

                                            foreach ($dayRecords as $rec) {
                                                if ($rec['status'] == 'present') $presentCount++;
                                                if ($rec['status'] == 'absent') $absentCount++;
                                                if ($rec['status'] == 'late') $lateCount++;
                                                if ($rec['status'] == 'excused') $excusedCount++;
                                            }

                                            if ($presentCount > 0 && $absentCount == 0) {
                                                $dayStatus = 'full-present';
                                            } elseif ($absentCount > 0 && $presentCount == 0) {
                                                $dayStatus = 'full-absent';
                                            } elseif ($presentCount > 0 && $absentCount > 0) {
                                                $dayStatus = 'partial';
                                            }

                                            $bgGradient = 'linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%)';
                                            $borderColor = '#ced4da';
                                            $statusText = 'Not Marked';
                                            $statusIcon = 'minus';
                                            $iconColor = '#6c757d';

                                            if ($dayStatus == 'full-present') {
                                                $bgGradient = 'linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%)';
                                                $borderColor = '#28a745';
                                                $statusText = 'Present';
                                                $statusIcon = 'check';
                                                $iconColor = '#28a745';
                                            } elseif ($dayStatus == 'full-absent') {
                                                $bgGradient = 'linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%)';
                                                $borderColor = '#dc3545';
                                                $statusText = 'Absent';
                                                $statusIcon = 'times';
                                                $iconColor = '#dc3545';
                                            } elseif ($dayStatus == 'partial') {
                                                $bgGradient = 'linear-gradient(135deg, #fff3cd 0%, #ffe8a1 100%)';
                                                $borderColor = '#ffc107';
                                                $statusText = 'Mixed';
                                                $statusIcon = 'exclamation';
                                                $iconColor = '#ffc107';
                                            }

                                            if ($isToday) {
                                                $borderColor = '#007bff';
                                            }
                                        ?>
                                    <div style="position: relative;">
                                        <div
                                            style="background: <?= $bgGradient ?>; border: 3px solid <?= $borderColor ?>; border-radius: 8px; padding: 16px 12px; text-align: center; min-height: 140px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); transition: all 0.3s; <?= $isToday ? 'transform: scale(1.05);' : '' ?>">
                                            <?php if ($isToday): ?>
                                            <div style="position: absolute; top: -8px; right: -8px;">
                                                <span class="label label-primary"
                                                    style="font-size: 9px; padding: 4px 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.2);">
                                                    <i class="fa fa-star"></i> TODAY
                                                </span>
                                            </div>
                                            <?php endif; ?>

                                            <!-- Day Name -->
                                            <div
                                                style="font-weight: bold; font-size: 14px; color: #333; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.5px;">
                                                <?= $dayNames[$dayNum] ?>
                                            </div>

                                            <!-- Date -->
                                            <div
                                                style="font-size: 11px; color: #666; margin-bottom: 12px; font-weight: 500;">
                                                <?= date('M d', strtotime($dayDate)) ?>
                                            </div>

                                            <!-- Status Icon -->
                                            <div style="font-size: 32px; color: <?= $iconColor ?>; margin: 10px 0;">
                                                <i class="fa fa-<?= $statusIcon ?>-circle"></i>
                                            </div>

                                            <!-- Status Text -->
                                            <div
                                                style="font-size: 11px; font-weight: bold; color: #333; margin-bottom: 6px;">
                                                <?= $statusText ?>
                                            </div>

                                            <!-- Period Count -->
                                            <?php if (count($dayRecords) > 0): ?>
                                            <div
                                                style="font-size: 9px; color: #6c757d; background: rgba(255,255,255,0.5); padding: 3px 8px; border-radius: 10px; display: inline-block; margin-top: 4px;">
                                                <i class="fa fa-clock-o"></i> <?= count($dayRecords) ?>
                                                period<?= count($dayRecords) > 1 ? 's' : '' ?>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <?php endfor; ?>
                                </div>

                                <!-- Detailed Attendance Records -->
                                <h6
                                    style="color: #666; margin: 20px 0 10px 0; padding-bottom: 8px; border-bottom: 2px solid #ddd;">
                                    <i class="fa fa-list"></i> Detailed Attendance Records
                                </h6>
                                <div style="overflow-x: auto;">
                                    <table class="table table-bordered table-striped table-hover"
                                        style="margin: 0; font-size: 11px;">
                                        <thead>
                                            <tr style="background: #87B87F; color: white;">
                                                <th><i class="fa fa-calendar"></i> Date</th>
                                                <th><i class="fa fa-calendar-o"></i> Day</th>
                                                <th><i class="fa fa-clock-o"></i> Period</th>
                                                <th><i class="fa fa-info-circle"></i> Status</th>
                                                <th><i class="fa fa-comment"></i> Remarks</th>
                                                <th><i class="fa fa-user"></i> Marked By</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                $dayNamesTable = ['', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                                                foreach ($weekly_attendance as $record):
                                                    $statusClass = '';
                                                    $statusIcon = '';
                                                    switch ($record['status']) {
                                                        case 'present':
                                                            $statusClass = 'success';
                                                            $statusIcon = 'check';
                                                            break;
                                                        case 'absent':
                                                            $statusClass = 'danger';
                                                            $statusIcon = 'times';
                                                            break;
                                                        case 'late':
                                                            $statusClass = 'warning';
                                                            $statusIcon = 'clock-o';
                                                            break;
                                                        case 'excused':
                                                            $statusClass = 'info';
                                                            $statusIcon = 'info-circle';
                                                            break;
                                                    }
                                                    $date = new DateTime($record['attendance_date']);
                                                    $dayOfWeek = $date->format('N');
                                                ?>
                                            <tr>
                                                <td><strong><?= $date->format('M d, Y') ?></strong></td>
                                                <td><?= $dayNamesTable[$dayOfWeek] ?? 'N/A' ?></td>
                                                <td>
                                                    <?php if ($record['period_name']): ?>
                                                    <div style="font-weight: bold;">
                                                        <?= htmlspecialchars($record['period_name']) ?>
                                                    </div>
                                                    <div style="font-size: 9px; color: #999;">
                                                        <?= substr($record['start_time'], 0, 5) ?> -
                                                        <?= substr($record['end_time'], 0, 5) ?>
                                                    </div>
                                                    <?php else: ?>
                                                    <span class="text-muted">Full Day</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <span class="label label-<?= $statusClass ?>">
                                                        <i class="fa fa-<?= $statusIcon ?>"></i>
                                                        <?= ucfirst($record['status']) ?>
                                                    </span>
                                                </td>
                                                <td><?= htmlspecialchars($record['remarks'] ?? '-') ?></td>
                                                <td><?= htmlspecialchars($record['marked_by_name'] ?? 'System') ?></td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Fee Payment Summary -->
            <?php if (!empty($recent_payments)): ?>
            <div class="row" style="margin-top: 20px;">
                <div class="col-sm-12">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h4 class="widget-title">
                                <i class="ace-icon fa fa-history"></i>
                                Recent Fee Payments
                            </h4>
                            <div class="widget-toolbar">
                                <a
                                    href="index.php?r=fee/feedetails<?= $isStudentRole ? '' : '&id=' . $student['student_id'] ?>">
                                    View All Payments <i class="ace-icon fa fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main no-padding">
                                <table class="table table-striped table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>Receipt #</th>
                                            <th>Date</th>
                                            <th class="text-right">Amount Paid</th>
                                            <th>Payment Mode</th>
                                            <th class="text-right">Discount</th>
                                            <th class="text-right">Fine</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recent_payments as $payment): ?>
                                        <tr>
                                            <td>
                                                <strong><?= htmlspecialchars($payment['receipt_number']) ?></strong>
                                            </td>
                                            <td><?= date('d-M-Y', strtotime($payment['payment_date'])) ?></td>
                                            <td class="text-right">
                                                <strong>Rs. <?= number_format($payment['amount_paid'], 2) ?></strong>
                                            </td>
                                            <td>
                                                <span class="label label-info">
                                                    <?= ucfirst($payment['payment_mode']) ?>
                                                </span>
                                            </td>
                                            <td class="text-right">
                                                <?php if ($payment['discount_applied'] > 0): ?>
                                                <span class="text-success">
                                                    Rs. <?= number_format($payment['discount_applied'], 2) ?>
                                                </span>
                                                <?php else: ?>
                                                -
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-right">
                                                <?php if ($payment['fine_applied'] > 0): ?>
                                                <span class="text-warning">
                                                    Rs. <?= number_format($payment['fine_applied'], 2) ?>
                                                </span>
                                                <?php else: ?>
                                                -
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <span class="label label-success">
                                                    <?= ucfirst($payment['status']) ?>
                                                </span>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Fee Status Summary Cards -->
            <?php if (($fee_summary['total_structures'] ?? 0) > 0): ?>
            <div class="row" style="margin-top: 20px;">
                <div class="col-sm-3">
                    <div class="widget-box">
                        <div class="widget-body">
                            <div class="widget-main"
                                style="padding: 15px; text-align: center; background: linear-gradient(135deg, #28a745 0%, #20c997 100%); color: white; border-radius: 4px;">
                                <h3 style="margin: 0 0 5px 0; font-size: 32px; font-weight: bold;">
                                    <?= $fee_summary['paid_count'] ?? 0 ?>
                                </h3>
                                <p style="margin: 0; font-size: 13px; opacity: 0.9;">Paid Fees</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-3">
                    <div class="widget-box">
                        <div class="widget-body">
                            <div class="widget-main"
                                style="padding: 15px; text-align: center; background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%); color: white; border-radius: 4px;">
                                <h3 style="margin: 0 0 5px 0; font-size: 32px; font-weight: bold;">
                                    <?= $fee_summary['pending_count'] ?? 0 ?>
                                </h3>
                                <p style="margin: 0; font-size: 13px; opacity: 0.9;">Pending Fees</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-3">
                    <div class="widget-box">
                        <div class="widget-body">
                            <div class="widget-main"
                                style="padding: 15px; text-align: center; background: linear-gradient(135deg, #17a2b8 0%, #138496 100%); color: white; border-radius: 4px;">
                                <h3 style="margin: 0 0 5px 0; font-size: 32px; font-weight: bold;">
                                    <?= $fee_summary['partial_count'] ?? 0 ?>
                                </h3>
                                <p style="margin: 0; font-size: 13px; opacity: 0.9;">Partial Payments</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-3">
                    <div class="widget-box">
                        <div class="widget-body">
                            <div class="widget-main"
                                style="padding: 15px; text-align: center; background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); color: white; border-radius: 4px;">
                                <h3 style="margin: 0 0 5px 0; font-size: 32px; font-weight: bold;">
                                    <?= $fee_summary['overdue_count'] ?? 0 ?>
                                </h3>
                                <p style="margin: 0; font-size: 13px; opacity: 0.9;">Overdue Fees</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Enable Student Modal -->
<?php if ($can_disable && $student['is_disabled']): ?>
<div class="modal fade" id="enableModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="index.php?r=students/disablestudent" method="POST">
                <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />
                <input type="hidden" name="student_id" value="<?= $student['student_id'] ?>" />
                <input type="hidden" name="disable_id" value="<?= $student['disable_id'] ?>" />
                <input type="hidden" name="enable" value="1" />

                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">
                        <i class="ace-icon fa fa-unlock green"></i>
                        Enable Student
                    </h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Date & Time <span style="color: red;">*</span></label>
                        <input type="datetime-local" class="form-control" name="enable_datetime" required>
                    </div>
                    <div class="form-group">
                        <label>Comments</label>
                        <textarea class="form-control" name="enable_comments" rows="3"
                            placeholder="Enter any comments..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">
                        <i class="ace-icon fa fa-times"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="ace-icon fa fa-check"></i> Enable Student
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Disable Student Modal -->
<?php if ($can_disable && !$student['is_disabled']): ?>
<div class="modal fade" id="disableModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="index.php?r=students/disablestudent" method="POST">
                <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />
                <input type="hidden" name="student_id" value="<?= $student['student_id'] ?>" />
                <input type="hidden" name="disable" value="1" />

                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">
                        <i class="ace-icon fa fa-lock red"></i>
                        Disable Student
                    </h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Reason <span style="color: red;">*</span></label>
                        <input type="text" class="form-control" name="disable_reason" required
                            placeholder="Enter brief reason">
                    </div>
                    <div class="form-group">
                        <label>Date & Time <span style="color: red;">*</span></label>
                        <input type="datetime-local" class="form-control" name="disable_datetime" required>
                    </div>
                    <div class="form-group">
                        <label>Comments</label>
                        <textarea class="form-control" name="disable_comments" rows="3"
                            placeholder="Any additional comments..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">
                        <i class="ace-icon fa fa-times"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-danger">
                        <i class="ace-icon fa fa-lock"></i> Disable Student
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Login Setup Modal -->
<div class="modal fade" id="loginModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form method="POST" action="index.php?r=students/createlogin">
                <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />
                <input type="hidden" name="staff" value='<?= json_encode($student) ?>' />

                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">
                        <i class="ace-icon fa fa-key blue"></i>
                        Create Login Credentials
                    </h4>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="ace-icon fa fa-info-circle"></i>
                        Creating login for: <strong><?= htmlspecialchars($student['student_name']) ?></strong>
                    </div>

                    <div class="alert alert-warning">
                        <small><i class="ace-icon fa fa-lightbulb-o"></i> Email will be used as default username &
                            password</small>
                    </div>

                    <div class="form-group">
                        <label>Username <span style="color: red;">*</span></label>
                        <input type="text" class="form-control" name="username"
                            value="<?= htmlspecialchars($student['email'] ?? '') ?>" required
                            placeholder="Enter username">
                    </div>
                    <div class="form-group">
                        <label>Password <span style="color: red;">*</span></label>
                        <input type="text" class="form-control" name="password"
                            value="<?= htmlspecialchars($student['email'] ?? '') ?>" required
                            placeholder="Enter password">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">
                        <i class="ace-icon fa fa-times"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="ace-icon fa fa-save"></i> Create Login
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
// Check payment integration before redirecting
function checkPaymentIntegrationAndRedirect(studentParam) {
    // Show loading
    Swal.fire({
        title: 'Checking...',
        text: 'Please wait while we check payment availability',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    // Check payment gateways via AJAX
    $.ajax({
        url: 'index.php?r=onlinepayments/get-gateways',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success && response.count > 0) {
                // Payment is integrated, make POST request to dashboard
                Swal.close();

                // Extract student_id from studentParam
                var studentId = '';
                if (studentParam && studentParam.includes('student_id=')) {
                    studentId = studentParam.split('student_id=')[1].split('&')[0];
                } else {
                    // For student role, get from current student data
                    studentId = <?= json_encode($student['student_id'] ?? '') ?>;
                }

                // Create a form and submit it as POST
                var form = $('<form>', {
                    'method': 'POST',
                    'action': 'index.php?r=onlinepayments/dashboard'
                });

                // Add student_id as hidden input (if not student role)
                if (studentId) {
                    form.append($('<input>', {
                        'type': 'hidden',
                        'name': 'student_id',
                        'value': studentId
                    }));
                }

                // Add CSRF token
                form.append($('<input>', {
                    'type': 'hidden',
                    'name': '<?= Yii::$app->request->csrfParam ?>',
                    'value': '<?= Yii::$app->request->csrfToken ?>'
                }));

                // Append form to body and submit
                $('body').append(form);
                form.submit();
            } else {
                // Payment is not integrated
                Swal.fire({
                    icon: 'error',
                    title: 'Online Payment Not Integrated',
                    html: `
                        <div style="padding: 20px; text-align: center;">
                            <div style="font-size: 64px; color: #d9534f; margin-bottom: 20px;">
                                <i class="fa fa-exclamation-circle"></i>
                            </div>
                            <p style="font-size: 16px; color: #333; margin-bottom: 15px;">
                                Online payment gateway is not configured in the system.
                            </p>
                            <p style="font-size: 14px; color: #666; margin-bottom: 20px;">
                                To enable online payments, please ask your administrator to configure at least one payment gateway (Stripe, EasyPaisa, JazzCash, or Meezan Bank).
                            </p>
                            <div style="background: #fff3cd; padding: 12px; border-radius: 6px; border-left: 4px solid #ffc107; text-align: left;">
                                <i class="fa fa-info-circle" style="color: #856404;"></i>
                                <span style="font-size: 13px; color: #856404; margin-left: 5px;">
                                    For now, please use offline payment methods or visit the fee counter.
                                </span>
                            </div>
                        </div>
                    `,
                    width: '600px',
                    confirmButtonText: '<i class="fa fa-times"></i> Close',
                    confirmButtonColor: '#6c757d'
                });
            }
        },
        error: function(xhr, status, error) {
            Swal.fire({
                icon: 'error',
                title: 'Connection Error',
                text: 'Unable to check payment gateway status. Please try again later.',
                confirmButtonColor: '#d9534f'
            });
        }
    });
}

$(document).ready(function() {
    // Check for flash messages
    <?php if (Yii::$app->session->hasFlash('toast')): ?>
    Swal.fire({
        icon: 'info',
        title: 'Notification',
        text: '<?= Yii::$app->session->getFlash('toast') ?>',
        timer: 3000,
        showConfirmButton: false
    });
    <?php endif; ?>

    <?php if (Yii::$app->session->hasFlash('error')): ?>
    Swal.fire({
        icon: 'error',
        title: 'Error',
        text: '<?= Yii::$app->session->getFlash('error') ?>',
        confirmButtonColor: '#d9534f'
    });
    <?php endif; ?>
});
</script>