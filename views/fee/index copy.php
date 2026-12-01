<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Home</a>
                </li>
                <li class="active">Fee Management Dashboard</li>
            </ul>

            <div class="nav-search" id="nav-search">
                <span class="input-icon">
                    <button type="button" class="btn btn-success btn-sm"
                        onclick="window.location.href='index.php?r=fee/collectfee'">
                        <span class="ace-icon fa fa-money icon-on-right bigger-110"></span>
                        Collect Fee
                    </button>
                </span>
            </div>
        </div>

        <div class="page-content">
            <div class="vspace-6-sm"></div>

            <!-- Statistics Cards -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="row">
                        <!-- Today's Collection -->
                        <div class="col-xs-12 col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header widget-header-flat widget-header-small">
                                    <h5 class="widget-title">
                                        <i class="ace-icon fa fa-money"></i>
                                        Today's Collection
                                    </h5>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main padding-6">
                                        <h3 class="green">
                                            Rs. <?= number_format($stats['today_collection'], 2) ?>
                                        </h3>
                                        <small class="grey">Collected today</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- This Month -->
                        <div class="col-xs-12 col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header widget-header-flat widget-header-small">
                                    <h5 class="widget-title">
                                        <i class="ace-icon fa fa-calendar"></i>
                                        This Month
                                    </h5>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main padding-6">
                                        <h3 class="blue">
                                            Rs. <?= number_format($stats['month_collection'], 2) ?>
                                        </h3>
                                        <small class="grey">Monthly collection</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Outstanding -->
                        <div class="col-xs-12 col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header widget-header-flat widget-header-small">
                                    <h5 class="widget-title">
                                        <i class="ace-icon fa fa-exclamation-triangle"></i>
                                        Outstanding
                                    </h5>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main padding-6">
                                        <h3 class="orange">
                                            Rs. <?= number_format($stats['total_outstanding'], 2) ?>
                                        </h3>
                                        <small class="grey">Total pending</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Defaulters -->
                        <div class="col-xs-12 col-sm-6 col-md-3">
                            <div class="widget-box">
                                <div class="widget-header widget-header-flat widget-header-small">
                                    <h5 class="widget-title">
                                        <i class="ace-icon fa fa-users"></i>
                                        Defaulters
                                    </h5>
                                </div>
                                <div class="widget-body">
                                    <div class="widget-main padding-6">
                                        <h3 class="red">
                                            <?= $stats['defaulters_count'] ?>
                                        </h3>
                                        <small class="grey">Overdue students</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="widget-box">
                        <div class="widget-header">
                            <h4 class="widget-title lighter smaller">
                                <i class="ace-icon fa fa-bolt"></i>
                                Quick Actions
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-8">
                                <div class="btn-group">
                                    <a href="index.php?r=fee/collectfee" class="btn btn-primary">
                                        <i class="ace-icon fa fa-money"></i>
                                        Collect Fee
                                    </a>
                                    <a href="index.php?r=fee/type" class="btn btn-info">
                                        <i class="ace-icon fa fa-list"></i>
                                        Fee Types
                                    </a>
                                    <a href="index.php?r=fee/group" class="btn btn-success">
                                        <i class="ace-icon fa fa-object-group"></i>
                                        Fee Groups
                                    </a>
                                    <a href="index.php?r=fee/master" class="btn btn-warning">
                                        <i class="ace-icon fa fa-cogs"></i>
                                        Fee Master
                                    </a>
                                    <a href="index.php?r=fee/discount" class="btn btn-purple">
                                        <i class="ace-icon fa fa-percent"></i>
                                        Discounts
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Payments -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="widget-box">
                        <div class="widget-header">
                            <h4 class="widget-title lighter smaller">
                                <i class="ace-icon fa fa-history"></i>
                                Recent Payments
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-4">
                                <table class="table table-striped table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>Receipt #</th>
                                            <th>Date</th>
                                            <th>Student</th>
                                            <th>Admission #</th>
                                            <th>Class</th>
                                            <th>Amount</th>
                                            <th>Mode</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($recent_payments)): ?>
                                        <tr>
                                            <td colspan="8" class="text-center">No recent payments found</td>
                                        </tr>
                                        <?php else: ?>
                                        <?php foreach ($recent_payments as $payment): ?>
                                        <tr>
                                            <td><?= $payment['receipt_number'] ?></td>
                                            <td><?= date('d-M-Y', strtotime($payment['payment_date'])) ?></td>
                                            <td><?= $payment['student_name'] ?></td>
                                            <td><?= $payment['admission_no'] ?></td>
                                            <td><?= $payment['class_name'] ?></td>
                                            <td class="text-right">
                                                <strong>Rs. <?= number_format($payment['amount_paid'], 2) ?></strong>
                                            </td>
                                            <td>
                                                <span
                                                    class="label label-info"><?= ucfirst($payment['payment_mode']) ?></span>
                                            </td>
                                            <td>
                                                <span class="label label-success">Success</span>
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

        </div><!-- /.page-content -->
    </div>
</div>

<script>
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