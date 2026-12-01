<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
<style>
.swal-html-container-no-padding {
    padding: 0 !important;
}

.swal2-html-container table {
    width: 100%;
    margin: 0;
}

.swal2-html-container table th {
    background: #f5f5f5;
    padding: 12px 15px;
    font-weight: bold;
    border-bottom: 2px solid #ddd;
}

.swal2-html-container table td {
    padding: 10px 15px;
    border-bottom: 1px solid #eee;
}

.swal2-html-container table tbody tr:hover {
    background-color: #f9f9f9;
}

/* Mobile Responsive Styles */
@media (max-width: 767px) {
    .nav-tabs {
        overflow-x: auto;
        overflow-y: hidden;
        white-space: nowrap;
        -webkit-overflow-scrolling: touch;
        display: flex;
        flex-wrap: nowrap;
        width: 100%;
        margin-bottom: 15px;
    }

    .nav-tabs>li {
        display: inline-block;
        float: none;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .nav-tabs>li>a {
        padding: 8px 12px;
        font-size: 11px;
        white-space: nowrap;
    }

    .nav-tabs>li>a .ace-icon {
        font-size: 12px;
        margin-right: 4px;
    }

    .mobile-tab-selector {
        display: none;
    }

    /* Ensure tab content is properly spaced on mobile */
    .tab-content {
        margin-top: 15px;
    }

    /* Make modals responsive */
    .swal2-popup {
        width: 95% !important;
        max-width: 100% !important;
        margin: 10px !important;
    }
}

@media (max-width: 480px) {
    .nav-tabs>li>a {
        padding: 6px 10px;
        font-size: 10px;
    }

    .nav-tabs>li>a .ace-icon {
        font-size: 11px;
        margin-right: 3px;
    }
}
</style>
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Home</a>
                </li>
                <li class="active">System Settings</li>
            </ul>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-xs-12">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="tabbable">
                                <!-- Tabs (visible on all screen sizes) -->
                                <ul class="nav nav-tabs" id="myTab">
                                    <?php foreach ($menus as $menu): ?>
                                    <li class="<?php echo $selected == $menu['href'] ? 'active' : '' ?>">
                                        <a data-toggle="tab" href="#<?php echo $menu['href']; ?>">
                                            <i class="ace-icon fa <?php echo $menu['icon']; ?> bigger-120"></i>
                                            <?php echo $menu['name']; ?>
                                        </a>
                                    </li>
                                    <?php endforeach; ?>
                                </ul>

                                <div class="tab-content">
                                    <?php foreach ($menus as $menu): ?>
                                    <div id="<?php echo $menu['href']; ?>"
                                        class="tab-pane fade in <?php echo $selected == $menu['href'] ? 'active' : '' ?>">
                                        <?php $menu['view'] != null ? require($menu['view']) : "Coming Soon"; ?>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div><!-- /.row -->
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.page-content -->
    </div>
</div><!-- /.main-content -->

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function confirmGenerateLogins() {
    Swal.fire({
        title: 'Generate Logins?',
        html: `
            <p>This will automatically create login credentials for:</p>
            <ul style="text-align: left; margin: 10px 20px;">
                <li><strong>Teachers</strong> who don't have system logins</li>
                <li><strong>Students</strong> who don't have system logins</li>
            </ul>
            <p><strong>Note:</strong> Email will be used as both username and password.</p>
            <p>Are you sure you want to continue?</p>
        `,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: '<i class="fa fa-check"></i> Yes, Generate Logins',
        cancelButtonText: '<i class="fa fa-times"></i> Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Show loading
            Swal.fire({
                title: 'Processing...',
                html: 'Generating logins, please wait...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            // Redirect to the action
            window.location.href = 'index.php?r=config/generatelogins';
        }
    });
}

function showRestoreBackup() {
    Swal.fire({
        title: 'Restore Database',
        html: 'Coming soon.',
        allowOutsideClick: false,
    });
    return;
    // Show loading while fetching backups
    Swal.fire({
        title: 'Loading Backups...',
        html: 'Please wait...',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    // Fetch backup list
    $.ajax({
        url: 'index.php?r=site/listbackups',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success && response.backups.length > 0) {
                // Build HTML for backup list
                let backupsHtml = '<div style="max-height: 400px; overflow-y: auto;">';
                backupsHtml += '<table class="table table-striped" style="text-align: left; margin: 0;">';
                backupsHtml +=
                    '<thead><tr><th>Backup File</th><th>Date & Time</th><th>Action</th></tr></thead>';
                backupsHtml += '<tbody>';

                response.backups.forEach(function(backup) {
                    backupsHtml += '<tr>';
                    backupsHtml += '<td style="font-size: 12px; word-break: break-all;">' + backup
                        .filename + '</td>';
                    backupsHtml += '<td style="white-space: nowrap;">' + backup.timestamp + '</td>';
                    backupsHtml +=
                        '<td><button class="btn btn-primary btn-xs restore-btn" data-filename="' +
                        backup.filename + '">';
                    backupsHtml += '<i class="fa fa-undo"></i> Restore</button></td>';
                    backupsHtml += '</tr>';
                });

                backupsHtml += '</tbody></table></div>';

                Swal.fire({
                    title: '<i class="fa fa-history"></i> Restore from Backup',
                    html: backupsHtml,
                    width: '800px',
                    showCloseButton: true,
                    showConfirmButton: false,
                    customClass: {
                        htmlContainer: 'swal-html-container-no-padding'
                    },
                    didOpen: () => {
                        // Attach click handlers to restore buttons
                        document.querySelectorAll('.restore-btn').forEach(function(btn) {
                            btn.addEventListener('click', function() {
                                const filename = this.getAttribute(
                                    'data-filename');
                                confirmRestore(filename);
                            });
                        });
                    }
                });
            } else {
                Swal.fire({
                    icon: 'info',
                    title: 'No Backups Found',
                    text: 'There are no backup files available to restore.',
                    confirmButtonColor: '#3085d6'
                });
            }
        },
        error: function() {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Failed to load backup files. Please try again.',
                confirmButtonColor: '#d33'
            });
        }
    });
}

function confirmRestore(filename) {
    Swal.fire({
        title: 'Confirm Restore',
        html: `
                <div style="text-align: left; padding: 15px;">
                    <p style="font-size: 16px; margin-bottom: 15px;">
                        <i class="fa fa-info-circle" style="color: #3085d6;"></i> 
                        <strong>You are about to restore:</strong>
                    </p>
                    <div style="background: #f0f0f0; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                        <code style="font-size: 14px; word-break: break-all;">${filename}</code>
                    </div>
                    <div style="background: #fff3cd; padding: 15px; border-radius: 5px; border-left: 4px solid #ffc107; margin-bottom: 15px;">
                        <p style="margin: 0; color: #856404;">
                            <i class="fa fa-shield" style="color: #ffc107;"></i> 
                            <strong>Safety Feature:</strong>
                        </p>
                        <p style="margin: 5px 0 0 0; color: #856404; font-size: 14px;">
                            Before restoring, a backup of the current database will be created automatically.
                        </p>
                    </div>
                    <div style="background: #f8d7da; padding: 15px; border-radius: 5px; border-left: 4px solid #dc3545;">
                        <p style="margin: 0; color: #721c24;">
                            <i class="fa fa-exclamation-triangle" style="color: #dc3545;"></i> 
                            <strong>Warning:</strong>
                        </p>
                        <p style="margin: 5px 0 0 0; color: #721c24; font-size: 14px;">
                            This will replace all current data with the backup data. This action cannot be undone!
                        </p>
                    </div>
                </div>
            `,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: '<i class="fa fa-check"></i> Yes, Restore Now!',
        cancelButtonText: '<i class="fa fa-times"></i> Cancel',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            performRestore(filename);
        }
    });
}

function switchMobileTab(tabId) {
    // Remove active class from all tabs
    $('.nav-tabs li').removeClass('active');
    $('.tab-pane').removeClass('active');

    // Activate selected tab
    $(tabId).addClass('active');
    $('a[href="' + tabId + '"]').parent().addClass('active');

    // Scroll to top of tab content
    $('html, body').animate({
        scrollTop: $(tabId).offset().top - 100
    }, 300);
}

function performRestore(filename) {
    Swal.fire({
        title: 'Restoring Database...',
        html: `
                <div style="padding: 20px;">
                    <p>Please wait while we restore your database...</p>
                    <div style="margin: 20px 0;">
                        <i class="fa fa-spinner fa-spin fa-3x" style="color: #3085d6;"></i>
                    </div>
                    <p style="font-size: 14px; color: #999;">This may take a few moments...</p>
                </div>
            `,
        allowOutsideClick: false,
        showConfirmButton: false
    });

    $.ajax({
        url: 'index.php?r=site/restorebackup',
        type: 'POST',
        data: {
            filename: filename,
            _csrf: '<?= Yii::$app->request->getCsrfToken() ?>'
        },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Restore Successful!',
                    html: `
                            <div style="text-align: left; padding: 15px;">
                                <p style="font-size: 16px; margin-bottom: 15px;">
                                    <i class="fa fa-check-circle" style="color: #5cb85c;"></i> 
                                    Database has been restored successfully!
                                </p>
                                <div style="background: #d4edda; padding: 15px; border-radius: 5px; border-left: 4px solid #5cb85c; margin-bottom: 15px;">
                                    <p style="margin: 0; color: #155724;">
                                        <i class="fa fa-shield" style="color: #5cb85c;"></i> 
                                        <strong>Backup Created:</strong>
                                    </p>
                                    <p style="margin: 5px 0 0 0; color: #155724; font-size: 14px;">
                                        ${response.backup_filename}
                                    </p>
                                </div>
                                <div style="background: #d1ecf1; padding: 15px; border-radius: 5px; border-left: 4px solid #17a2b8;">
                                    <p style="margin: 0; color: #0c5460;">
                                        <i class="fa fa-history" style="color: #17a2b8;"></i> 
                                        <strong>Restored From:</strong>
                                    </p>
                                    <p style="margin: 5px 0 0 0; color: #0c5460; font-size: 14px; word-break: break-all;">
                                        ${filename}
                                    </p>
                                </div>
                            </div>
                        `,
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: '<i class="fa fa-refresh"></i> Reload Page'
                }).then(() => {
                    window.location.reload();
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Restore Failed',
                    text: response.message || 'Failed to restore database. Please try again.',
                    confirmButtonColor: '#d33'
                });
            }
        },
        error: function(xhr, status, error) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'An error occurred while restoring the database. Please check the logs and try again.',
                confirmButtonColor: '#d33'
            });
        }
    });
}
</script>