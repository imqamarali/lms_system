<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Fee Collection</a>
                </li>
                <li class="active">Fee Details</li>
            </ul>
        </div>

        <div class="row" style="margin: 2px; ">
            <div class="col-xs-12 col-sm-3 widget-container-col"
                id="widget-container-col-<?php echo $student['student_id']; ?>" style="    margin-right: -18px;">
                <div class="widget-box" id="widget-box-<?php echo $student['student_id']; ?>">

                    <div class="widget-body">
                        <div class="widget-main padding-6">
                            <div class="row">
                                <div class="col-xs-4" style="margin-top: 5px;">
                                    <img src="https://cdn.pixabay.com/photo/2015/03/04/22/35/avatar-659652_640.png"
                                        alt="Student Photo" class="img-responsive"
                                        style="max-width: 100%; height: auto; border: 2px solid #ddd; border-radius: 5px; box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);">
                                </div>


                                <div class="col-xs-8">
                                    <ul class="list-unstyled">
                                        <div class="widget-header">
                                            <h5 class="widget-title">
                                                <?php echo htmlspecialchars($student['std_name']); ?>
                                                -
                                                <?php echo htmlspecialchars($student['class_name']); ?>
                                                (<?php echo htmlspecialchars($student['section_name']); ?>)</h5>
                                        </div>
                                        <li style="color: black">
                                            <strong>Session:</strong>
                                            <aa style="cursor: pointer;">
                                                <?php echo htmlspecialchars($student['session_name'] ?? ''); ?></a>
                                        </li>
                                        <li>
                                            <strong>Admission No:</strong>
                                            <a style="cursor: pointer;">
                                                <?php echo htmlspecialchars($student['admission_no']); ?></a>

                                        </li>
                                        <li><strong>Roll No:</strong>
                                            <a style="cursor: pointer;">
                                                <?php echo htmlspecialchars($student['roll_no']); ?></a>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>
                <div class="widget-box" id="widget-box-<?php echo $student['student_id']; ?>">
                    <div class="profile-contact-info">
                        <div class="profile-contact-links align-center">
                            <?php if ($can['can_edit']) { ?>
                            </a><a href="#" class="btn btn-link">
                                <i class="ace-icon fa fa-envelope bigger-120 pink"></i>
                                Send a message
                            </a>
                            <?php } ?>
                        </div>
                    </div>
                </div>

                <div class="widget-box" id="widget-box-<?php echo $student['student_id']; ?>">

                    <div class="widget-body">
                        <div class="widget-main padding-6">
                            <div class="row">

                                <div class="col-xs-12">
                                    <div class="widget-header">
                                        <h5 class="widget-title"><?= $fee_info['fee_group'] ?></h5>
                                    </div>
                                    <ul class="list-unstyled">
                                        <table class="table table-striped table-bordered table-hover">
                                            <tbody>
                                                <?php foreach ($fee_info['fee_codes'] as $codes) { ?>

                                                <li style="color: black">
                                                    <form action="index.php?r=fee/master" method="POST"
                                                        style="display: inline;">
                                                        <input type="hidden" name="_csrf"
                                                            value="<?= Yii::$app->request->getCsrfToken() ?>" />
                                                        <input type="hidden" name="fee_group_id"
                                                            value="<?= $fee_info['fee_group_id'] ?>">
                                                        <input type="hidden" name="search" value="1">
                                                        <tr style="font-size: xx-small">
                                                            <td>
                                                                <button type="submit" class="btn btn-link p-0"
                                                                    style="font-size: small;">
                                                                    <?= $codes['name'] ?>
                                                                </button>
                                                            </td>
                                                            <td>
                                                                <button type="submit" class="btn btn-link p-0"
                                                                    style="font-size: small;">
                                                                    <?= $codes['amount'] ?>
                                                                </button>
                                                            </td>
                                                        </tr>
                                                    </form>
                                                </li>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </ul>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>
            </div>


            <div class="col-xs-12 col-sm-9 widget-container-col" style="margin-top: 3px;">

                <div class="widget-body">
                    <div class="widget-main padding-2">

                        <table class="table table-striped table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th><input type="checkbox"></th>
                                    <th>Fees Group</th>
                                    <th>Fees Code</th>
                                    <th>Due Date</th>
                                    <th>Status</th>
                                    <th>Amount (PKR)</th>
                                    <th>Payment ID</th>
                                    <th>Date</th>
                                    <th>Discount (PKR)</th>
                                    <th>Fine (PKR)</th>
                                    <th>Paid (PKR)</th>
                                    <th>Balance (PKR)</th>
                                    <th>Action</th>
                                </tr>

                            </thead>
                            <tbody>
                                <?php foreach ($fee_info['fee_codes'] as $codes) { ?>
                                <tr style="font-size: x-small">
                                    <td><input type="checkbox"></td>
                                    <td><?= $fee_info['fee_group'] . '(' . $codes['name'] . ')' ?></td>
                                    <td><?= $codes['fee_code'] ?></td>
                                    <td><?= $codes['due_date'] ?></td>
                                    <td>Unpaid</td>
                                    <td><?= $codes['amount'] ?></td>
                                    <td>--</td>
                                    <td>--</td>
                                    <td><?= $codes['due_date'] ?></td>
                                    <td>--</td>
                                    <td>0.0</td>
                                    <td>0.0</td>
                                    <td></td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>

    </div>