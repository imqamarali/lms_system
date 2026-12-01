<?php if (empty($staff_list)): ?>
    <tr>
        <td colspan="9" class="text-center" style="padding: 40px;">
            <i class="ace-icon fa fa-users fa-3x" style="color: #ccc; margin-bottom: 15px;"></i>
            <h4 style="color: #999;">No Staff Found</h4>
            <p>No enabled staff members found for the selected role.</p>
        </td>
    </tr>
<?php else: ?>
    <?php
    $index = 1;
    $has_not_generated = false;
    $status_colors = [
        'Not Generated' => ['class' => 'label-default', 'icon' => 'fa-clock-o'],
        'Draft' => ['class' => 'label-warning', 'icon' => 'fa-pencil'],
        'Pending Approval' => ['class' => 'label-info', 'icon' => 'fa-hourglass-half'],
        'Approved' => ['class' => 'label-success', 'icon' => 'fa-check-circle'],
        'Paid' => ['class' => 'label-primary', 'icon' => 'fa-money'],
        'Rejected' => ['class' => 'label-danger', 'icon' => 'fa-times-circle'],
        'Generated' => ['class' => 'label-success', 'icon' => 'fa-check']
    ];
    ?>
    <?php foreach ($staff_list as $staff): ?>
        <?php
        $status = $staff['status'] ?? 'Not Generated';
        if ($status == 'Not Generated') {
            $has_not_generated = true;
        }
        $status_info = $status_colors[$status] ?? ['class' => 'label-default', 'icon' => 'fa-question'];
        ?>
        <tr>
            <td class="center"><?= $index++ ?></td>
            <td>
                <a href="index.php?r=humanresource/staff_profile&id=<?= $staff['staff_id'] ?>">
                    <strong><?= htmlspecialchars($staff['staff_name']) ?></strong>
                </a>
                <br>
                <small class="text-muted"><?= htmlspecialchars($staff['email'] ?? '') ?></small>
            </td>
            <td><?= htmlspecialchars($staff['role_name'] ?? 'N/A') ?></td>
            <td><?= htmlspecialchars($staff['designation_name'] ?? 'N/A') ?></td>
            <td><?= htmlspecialchars($staff['department_name'] ?? 'N/A') ?></td>
            <td><?= htmlspecialchars($staff['phone'] ?? 'N/A') ?></td>
            <td class="center">
                <?php if ($status != 'Not Generated' && isset($staff['net_salary'])): ?>
                    <strong style="color: #2c7c2e;">PKR <?= number_format($staff['net_salary'], 2) ?></strong>
                    <br>
                    <small class="text-muted">Gross: PKR <?= number_format($staff['gross_salary'] ?? 0, 2) ?></small>
                <?php else: ?>
                    <span class="text-muted">-</span>
                <?php endif; ?>
            </td>
            <td class="center">
                <span class="label <?= $status_info['class'] ?>">
                    <i class="ace-icon <?= $status_info['icon'] ?>"></i> <?= htmlspecialchars($status) ?>
                </span>
            </td>
            <td class="center">
                <div class="btn-group">
                    <?php if ($status == 'Not Generated'): ?>
                        <button type="button" onclick="submitForm(<?= $staff['staff_id'] ?>)" class="btn btn-xs btn-success"
                            title="Generate Payroll">
                            <i class="ace-icon fa fa-plus"></i> Generate
                        </button>
                    <?php else: ?>
                        <!-- View Details -->
                        <a href="index.php?r=humanresource/payrolldetails&id=<?= $staff['staff_payroll_id'] ?>"
                            class="btn btn-xs btn-info" title="View Details">
                            <i class="ace-icon fa fa-eye"></i>
                        </a>

                        <!-- Edit Payroll -->
                        <?php if (in_array($status, ['Draft', 'Rejected']) && $permissions['can_edit'] == '1'): ?>
                            <button type="button" onclick="submitForm(<?= $staff['staff_id'] ?>)" class="btn btn-xs btn-warning"
                                title="Edit Payroll">
                                <i class="ace-icon fa fa-edit"></i>
                            </button>
                        <?php endif; ?>

                        <!-- Status Actions -->
                        <?php if ($permissions['can_edit'] == '1'): ?>
                            <div class="btn-group">
                                <button class="btn btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">
                                    <i class="ace-icon fa fa-cog"></i>
                                    <i class="ace-icon fa fa-angle-down"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-primary dropdown-menu-right">
                                    <?php if ($status == 'Draft'): ?>
                                        <li>
                                            <a href="javascript:void(0)"
                                                onclick="updatePayrollStatus(<?= $staff['staff_payroll_id'] ?>, 'Pending Approval')">
                                                <i class="ace-icon fa fa-paper-plane blue"></i> Submit for Approval
                                            </a>
                                        </li>
                                    <?php elseif ($status == 'Pending Approval'): ?>
                                        <li>
                                            <a href="javascript:void(0)"
                                                onclick="updatePayrollStatus(<?= $staff['staff_payroll_id'] ?>, 'Approved')">
                                                <i class="ace-icon fa fa-check green"></i> Approve
                                            </a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0)"
                                                onclick="updatePayrollStatus(<?= $staff['staff_payroll_id'] ?>, 'Rejected')">
                                                <i class="ace-icon fa fa-times red"></i> Reject
                                            </a>
                                        </li>
                                    <?php elseif ($status == 'Approved'): ?>
                                        <li>
                                            <a href="javascript:void(0)"
                                                onclick="updatePayrollStatus(<?= $staff['staff_payroll_id'] ?>, 'Paid')">
                                                <i class="ace-icon fa fa-money purple"></i> Mark as Paid
                                            </a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0)"
                                                onclick="updatePayrollStatus(<?= $staff['staff_payroll_id'] ?>, 'Pending Approval')">
                                                <i class="ace-icon fa fa-paper-plane blue"></i> Resubmit for Approval
                                            </a>
                                        </li>
                                    <?php elseif ($status == 'Rejected'): ?>
                                        <li>
                                            <a href="javascript:void(0)"
                                                onclick="updatePayrollStatus(<?= $staff['staff_payroll_id'] ?>, 'Draft')">
                                                <i class="ace-icon fa fa-refresh orange"></i> Reset to Draft
                                            </a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0)"
                                                onclick="updatePayrollStatus(<?= $staff['staff_payroll_id'] ?>, 'Pending Approval')">
                                                <i class="ace-icon fa fa-paper-plane blue"></i> Resubmit for Approval
                                            </a>
                                        </li>
                                    <?php endif; ?>

                                    <?php if ($status != 'Paid'): ?>
                                        <li class="divider"></li>
                                        <li>
                                            <a href="javascript:void(0)" onclick="deletePayroll(<?= $staff['staff_payroll_id'] ?>)">
                                                <i class="ace-icon fa fa-trash-o red"></i> Delete
                                            </a>
                                        </li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <!-- Download Payslip -->
                        <?php if (in_array($status, ['Approved', 'Paid'])): ?>
                            <a href="index.php?r=humanresource/payslippdf&id=<?= $staff['staff_payroll_id'] ?>"
                                class="btn btn-xs btn-danger" title="Download Payslip" target="_blank">
                                <i class="ace-icon fa fa-file-pdf-o"></i>
                            </a>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </td>
        </tr>
    <?php endforeach; ?>

    <script>
        // Show or hide generate button based on pending payrolls
        <?php if ($has_not_generated): ?>
            $('#generate-payroll-btn-container').show();
        <?php else: ?>
            $('#generate-payroll-btn-container').hide();
        <?php endif; ?>

        // Update Payroll Status Function
        function updatePayrollStatus(payrollId, newStatus) {
            Swal.fire({
                title: 'Confirm Status Change',
                text: `Are you sure you want to change status to "${newStatus}"?`,
                icon: 'question',
                input: 'textarea',
                inputLabel: 'Remarks (optional)',
                inputPlaceholder: 'Enter any remarks...',
                showCancelButton: true,
                confirmButtonText: 'Yes, Update!',
                cancelButtonText: 'Cancel',
                showLoaderOnConfirm: true,
                preConfirm: (remarks) => {
                    return $.ajax({
                        url: 'index.php?r=humanresource/updatepayrollstatus',
                        type: 'POST',
                        data: {
                            _csrf: '<?= Yii::$app->request->getCsrfToken() ?>',
                            payroll_id: payrollId,
                            status: newStatus,
                            remarks: remarks
                        }
                    });
                },
                allowOutsideClick: () => !Swal.isLoading()
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: result.value,
                        timer: 2000
                    }).then(() => {
                        searchPayroll(); // Reload the list
                    });
                }
            }).catch((error) => {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: error.responseText || 'Failed to update status'
                });
            });
        }

        // Delete Payroll Function
        function deletePayroll(payrollId) {
            Swal.fire({
                title: 'Are you sure?',
                text: "This action cannot be undone!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: 'index.php?r=humanresource/deletepayroll',
                        type: 'POST',
                        data: {
                            _csrf: '<?= Yii::$app->request->getCsrfToken() ?>',
                            payroll_id: payrollId
                        },
                        success: function(response) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: response,
                                timer: 2000
                            }).then(() => {
                                searchPayroll(); // Reload the list
                            });
                        },
                        error: function(xhr) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: xhr.responseText || 'Failed to delete payroll'
                            });
                        }
                    });
                }
            });
        }
    </script>
<?php endif; ?>