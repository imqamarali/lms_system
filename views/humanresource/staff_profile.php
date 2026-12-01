<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php?r=humanresource/index">Human Resource</a>
                </li>
                <li class="active">Staff Profile</li>

                <!-- Action Icons -->
                <?php if (!empty($staff['staff_id'])): ?>
                    <div class="nav-search" id="nav-search">
                        <a href="index.php?r=humanresource/staff&id=<?= $staff['staff_id'] ?>" title="Edit Staff">
                            <i class="ace-icon fa fa-pencil-square-o icon-animated-vertical bigger-150"
                                style="color: #669fc7;"></i>
                        </a>
                    </div>
                    <div class="nav-search" id="nav-search" style="margin-right: 40px;">
                        <a href="#" data-toggle="modal" data-target="#staffModal" title="Login Setup">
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
                                        alt="Staff Photo"
                                        style="width: 150px; height: 150px; border-radius: 50%; border: 3px solid #ddd; box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);">
                                </div>

                                <!-- Staff Name -->
                                <h4 style="margin: 10px 0;">
                                    <strong><?= htmlspecialchars($staff['staff_name'] ?? '') ?></strong>
                                </h4>
                                <p style="color: #666; margin: 5px 0;">
                                    <?= htmlspecialchars($staff['designation'] ?? 'N/A') ?> |
                                    <?= htmlspecialchars($staff['role'] ?? 'N/A') ?>
                                </p>

                                <?php if ($staff['is_disabled']): ?>
                                    <span class="label label-danger arrowed-in">Disabled</span>
                                <?php else: ?>
                                    <span class="label label-success arrowed-in">Active</span>
                                <?php endif; ?>

                                <hr style="margin: 15px 0;">

                                <!-- Quick Info -->
                                <div style="text-align: left; padding: 0 10px;">
                                    <p><i class="ace-icon fa fa-envelope blue"></i> <strong>Email:</strong><br>
                                        <small><?= htmlspecialchars($staff['email'] ?? 'N/A') ?></small>
                                    </p>
                                    <p><i class="ace-icon fa fa-phone green"></i> <strong>Phone:</strong><br>
                                        <small><?= htmlspecialchars($staff['phone'] ?? 'N/A') ?></small>
                                    </p>
                                    <p><i class="ace-icon fa fa-calendar orange"></i> <strong>Joined:</strong><br>
                                        <small><?= htmlspecialchars($staff['doj'] ?? 'N/A') ?></small>
                                    </p>
                                    <p><i class="ace-icon fa fa-building purple"></i> <strong>Department:</strong><br>
                                        <small><?= htmlspecialchars($staff['department'] ?? 'N/A') ?></small>
                                    </p>
                                </div>

                                <hr style="margin: 15px 0;">

                                <!-- Action Buttons -->
                                <?php if ($can_disable): ?>
                                    <div style="margin: 10px 0;">
                                        <?php if ($staff['is_disabled']): ?>
                                            <button class="btn btn-success btn-sm" data-toggle="modal"
                                                data-target="#enableModal">
                                                <i class="ace-icon fa fa-unlock"></i> Enable Staff
                                            </button>
                                        <?php else: ?>
                                            <button class="btn btn-danger btn-sm" data-toggle="modal"
                                                data-target="#disableModal">
                                                <i class="ace-icon fa fa-lock"></i> Disable Staff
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
                                <div class="row">
                                    <div class="col-xs-6">
                                        <div class="stat-box" style="text-align: center; padding: 10px;">
                                            <h4 style="margin: 0; color: #87B87F;">
                                                <?= $leave_summary['approved'] ?? 0 ?></h4>
                                            <small>Approved Leaves</small>
                                        </div>
                                    </div>
                                    <div class="col-xs-6">
                                        <div class="stat-box" style="text-align: center; padding: 10px;">
                                            <h4 style="margin: 0; color: #F4B24A;"><?= $leave_summary['pending'] ?? 0 ?>
                                            </h4>
                                            <small>Pending Leaves</small>
                                        </div>
                                    </div>
                                </div>
                                <hr style="margin: 10px 0;">
                                <div class="row">
                                    <div class="col-xs-6">
                                        <div class="stat-box" style="text-align: center; padding: 10px;">
                                            <h4 style="margin: 0; color: #6FB3E0;">
                                                <?= $attendance_summary['present'] ?? 0 ?></h4>
                                            <small>Present (30d)</small>
                                        </div>
                                    </div>
                                    <div class="col-xs-6">
                                        <div class="stat-box" style="text-align: center; padding: 10px;">
                                            <h4 style="margin: 0; color: #D15B47;">
                                                <?= $attendance_summary['absent'] ?? 0 ?></h4>
                                            <small>Absent (30d)</small>
                                        </div>
                                    </div>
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
                                <i class="ace-icon fa fa-user"></i>
                                Staff Information
                            </h4>
                        </div>

                        <div class="widget-body">
                            <div class="widget-main">
                                <!-- Row 1: Personal Information & Professional Information -->
                                <div class="row">
                                    <!-- Personal Information -->
                                    <div class="col-sm-6">
                                        <h5 class="header smaller lighter blue">
                                            <i class="ace-icon fa fa-info-circle"></i>
                                            Personal Information
                                        </h5>
                                        <div class="profile-user-info profile-user-info-striped">
                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Staff ID</div>
                                                <div class="profile-info-value">
                                                    <span><?= htmlspecialchars($staff['staff_id'] ?? '') ?></span>
                                                </div>
                                            </div>

                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Full Name</div>
                                                <div class="profile-info-value">
                                                    <span><?= htmlspecialchars($staff['staff_name'] ?? '') ?></span>
                                                </div>
                                            </div>

                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Father's Name</div>
                                                <div class="profile-info-value">
                                                    <span><?= htmlspecialchars($staff['father_name'] ?? 'N/A') ?></span>
                                                </div>
                                            </div>

                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Mother's Name</div>
                                                <div class="profile-info-value">
                                                    <span><?= htmlspecialchars($staff['mother_name'] ?? 'N/A') ?></span>
                                                </div>
                                            </div>

                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Gender</div>
                                                <div class="profile-info-value">
                                                    <span><?= htmlspecialchars($staff['gender'] ?? 'N/A') ?></span>
                                                </div>
                                            </div>

                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Date of Birth</div>
                                                <div class="profile-info-value">
                                                    <span><?= htmlspecialchars($staff['dob'] ?? 'N/A') ?></span>
                                                </div>
                                            </div>

                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Current Address</div>
                                                <div class="profile-info-value">
                                                    <span><?= htmlspecialchars($staff['current_address'] ?? 'N/A') ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Professional Information -->
                                    <div class="col-sm-6">
                                        <h5 class="header smaller lighter green">
                                            <i class="ace-icon fa fa-briefcase"></i>
                                            Professional Information
                                        </h5>
                                        <div class="profile-user-info profile-user-info-striped">
                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Role</div>
                                                <div class="profile-info-value">
                                                    <span
                                                        class="label label-info"><?= htmlspecialchars($staff['role'] ?? 'N/A') ?></span>
                                                </div>
                                            </div>

                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Designation</div>
                                                <div class="profile-info-value">
                                                    <span><?= htmlspecialchars($staff['designation'] ?? 'N/A') ?></span>
                                                </div>
                                            </div>

                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Department</div>
                                                <div class="profile-info-value">
                                                    <span><?= htmlspecialchars($staff['department'] ?? 'N/A') ?></span>
                                                </div>
                                            </div>

                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Date of Joining</div>
                                                <div class="profile-info-value">
                                                    <span><?= htmlspecialchars($staff['doj'] ?? 'N/A') ?></span>
                                                </div>
                                            </div>

                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Qualification</div>
                                                <div class="profile-info-value">
                                                    <span><?= htmlspecialchars($staff['qualification'] ?? 'N/A') ?></span>
                                                </div>
                                            </div>

                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Experience</div>
                                                <div class="profile-info-value">
                                                    <span><?= htmlspecialchars($staff['experience'] ?? 'N/A') ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="space-12"></div>

                                <!-- Row 2: Payroll Information & Contact Information -->
                                <div class="row">
                                    <!-- Payroll Information -->
                                    <div class="col-sm-6">
                                        <h5 class="header smaller lighter orange">
                                            <i class="ace-icon fa fa-money"></i>
                                            Payroll Information
                                        </h5>
                                        <div class="profile-user-info profile-user-info-striped">
                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Basic Salary</div>
                                                <div class="profile-info-value">
                                                    <span class="label label-success">₹
                                                        <?= number_format($staff['basic_salary'] ?? 0, 2) ?></span>
                                                </div>
                                            </div>

                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Contract Type</div>
                                                <div class="profile-info-value">
                                                    <span><?= htmlspecialchars($staff['contract_type_name'] ?? 'N/A') ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Contact Information -->
                                    <div class="col-sm-6">
                                        <h5 class="header smaller lighter purple">
                                            <i class="ace-icon fa fa-phone"></i>
                                            Contact Information
                                        </h5>
                                        <div class="profile-user-info profile-user-info-striped">
                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Email</div>
                                                <div class="profile-info-value">
                                                    <a href="mailto:<?= htmlspecialchars($staff['email'] ?? '') ?>">
                                                        <?= htmlspecialchars($staff['email'] ?? 'N/A') ?>
                                                    </a>
                                                </div>
                                            </div>

                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Phone</div>
                                                <div class="profile-info-value">
                                                    <a href="tel:<?= htmlspecialchars($staff['phone'] ?? '') ?>">
                                                        <?= htmlspecialchars($staff['phone'] ?? 'N/A') ?>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="space-12"></div>

                                <!-- Row 3: Bank Details -->
                                <div class="row">
                                    <div class="col-sm-12">
                                        <h5 class="header smaller lighter red">
                                            <i class="ace-icon fa fa-bank"></i>
                                            Bank Details
                                            <!-- <a href="#" data-toggle="modal" data-target="#bankDetailsModal"
                                                class="pull-right" style="font-size: 14px;">
                                                <i class="ace-icon fa fa-edit"></i> Edit
                                            </a> -->
                                        </h5>
                                        <div class="profile-user-info profile-user-info-striped">
                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Account Title</div>
                                                <div class="profile-info-value">
                                                    <span><?= htmlspecialchars($staff['account_title'] ?? 'N/A') ?></span>
                                                </div>
                                            </div>

                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Account Number</div>
                                                <div class="profile-info-value">
                                                    <span><?= htmlspecialchars($staff['account_no'] ?? 'N/A') ?></span>
                                                </div>
                                            </div>

                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Bank Name</div>
                                                <div class="profile-info-value">
                                                    <span><?= htmlspecialchars($staff['bank_name'] ?? 'N/A') ?></span>
                                                </div>
                                            </div>

                                            <div class="profile-info-row">
                                                <div class="profile-info-name">IFSC Code</div>
                                                <div class="profile-info-value">
                                                    <span><?= htmlspecialchars($staff['fsc_code'] ?? 'N/A') ?></span>
                                                </div>
                                            </div>

                                            <div class="profile-info-row">
                                                <div class="profile-info-name">Branch Name</div>
                                                <div class="profile-info-value">
                                                    <span><?= htmlspecialchars($staff['bank_branch'] ?? 'N/A') ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bank Details Modal -->
<div class="modal fade" id="bankDetailsModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form id="bankDetailsForm" action="index.php?r=humanresource/updatebankdetails" method="POST">
                <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />
                <input type="hidden" name="staff_id" value="<?= $staff['staff_id'] ?>" />
                <input type="hidden" name="bank_id" value="<?= $staff['bank_id'] ?? '' ?>" />

                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">
                        <i class="ace-icon fa fa-bank blue"></i>
                        Update Bank Details
                    </h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Account Title <span style="color: red;">*</span></label>
                        <input type="text" class="form-control" name="account_title"
                            value="<?= htmlspecialchars($staff['account_title'] ?? '') ?>" required
                            placeholder="Enter account holder name">
                    </div>
                    <div class="form-group">
                        <label>Account Number <span style="color: red;">*</span></label>
                        <input type="text" class="form-control" name="account_no"
                            value="<?= htmlspecialchars($staff['account_no'] ?? '') ?>" required
                            placeholder="Enter account number">
                    </div>
                    <div class="form-group">
                        <label>Bank Name <span style="color: red;">*</span></label>
                        <input type="text" class="form-control" name="bank_name"
                            value="<?= htmlspecialchars($staff['bank_name'] ?? '') ?>" required
                            placeholder="Enter bank name">
                    </div>
                    <div class="form-group">
                        <label>IFSC/FSC Code</label>
                        <input type="text" class="form-control" name="fsc_code"
                            value="<?= htmlspecialchars($staff['fsc_code'] ?? '') ?>" placeholder="Enter IFSC/FSC code">
                    </div>
                    <div class="form-group">
                        <label>Branch Name</label>
                        <input type="text" class="form-control" name="bank_branch"
                            value="<?= htmlspecialchars($staff['bank_branch'] ?? '') ?>"
                            placeholder="Enter branch name">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">
                        <i class="ace-icon fa fa-times"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="ace-icon fa fa-save"></i> Save Bank Details
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Enable Staff Modal -->
<?php if ($can_disable && $staff['is_disabled']): ?>
    <div class="modal fade" id="enableModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form action="index.php?r=humanresource/disablestaff" method="POST">
                    <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />
                    <input type="hidden" name="staff_id" value="<?= $staff['staff_id'] ?>" />
                    <input type="hidden" name="disable_id" value="<?= $staff['disable_id'] ?>" />
                    <input type="hidden" name="enable" value="1" />

                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title">
                            <i class="ace-icon fa fa-unlock green"></i>
                            Enable Staff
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
                            <i class="ace-icon fa fa-check"></i> Enable Staff
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Disable Staff Modal -->
<?php if ($can_disable && !$staff['is_disabled']): ?>
    <div class="modal fade" id="disableModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form action="index.php?r=humanresource/disablestaff" method="POST">
                    <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />
                    <input type="hidden" name="staff_id" value="<?= $staff['staff_id'] ?>" />
                    <input type="hidden" name="disable" value="1" />

                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title">
                            <i class="ace-icon fa fa-lock red"></i>
                            Disable Staff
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
                            <i class="ace-icon fa fa-lock"></i> Disable Staff
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Login Setup Modal -->
<div class="modal fade" id="staffModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form method="POST" action="index.php?r=humanresource/createlogin&id=<?= $staff['staff_id'] ?>">
                <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />
                <input type="hidden" name="staff" value='<?= json_encode($staff) ?>' />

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
                        Creating login for: <strong><?= htmlspecialchars($staff['staff_name']) ?></strong>
                    </div>

                    <div class="form-group">
                        <label>Username <span style="color: red;">*</span></label>
                        <input type="text" class="form-control" name="username" required placeholder="Enter username">
                    </div>
                    <div class="form-group">
                        <label>Password <span style="color: red;">*</span></label>
                        <input type="password" class="form-control" name="password" required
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
    });
</script>