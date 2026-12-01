<div class="widget-box" id="widget-box-1">
    <div class="widget-body">

        <div class="row" style="margin-bottom: 20px;">
            <!-- User Management Tools -->
            <div class="col-md-6 col-xs-12" style="margin-bottom: 15px;">
                <div class="alert alert-info"
                    style="height: 100%; min-height: 200px; margin: 0; display: flex; flex-direction: column;">
                    <div style="flex-grow: 1;">
                        <h5 style="margin-top: 0;">
                            <strong><i class="ace-icon fa fa-users"></i> User Management
                                Tools</strong>
                        </h5>
                        <p style="margin: 10px 0;">
                            Automatically generate login credentials for teachers and students who
                            don't have system access yet.
                        </p>
                    </div>
                    <div>
                        <button onclick="confirmGenerateLogins()" class="btn btn-primary btn-sm"
                            style="width: 100%; margin-bottom: 5px;">
                            <i class="ace-icon fa fa-key"></i>
                            Generate Logins
                        </button>
                        <small class="help-block" style="margin: 8px 0 0 0; display: block;">
                            <i class="ace-icon fa fa-info-circle"></i>
                            Email will be used as both username and password.
                        </small>
                    </div>
                </div>
            </div>

            <!-- Super Admin Danger Zone -->
            <div class="col-md-6 col-xs-12">
                <div class="alert alert-danger"
                    style="height: 100%; min-height: 200px; margin: 0; display: flex; flex-direction: column;">
                    <div style="flex-grow: 1;">
                        <h5 style="margin-top: 0;">
                            <strong><i class="ace-icon fa fa-exclamation-triangle"></i> Super Admin
                                Danger Zone</strong>
                        </h5>
                        <p style="margin: 10px 0;">
                            Dangerous operations that can permanently affect the system. Use with
                            extreme caution!
                        </p>
                    </div>
                    <div>
                        <a href="index.php?r=site/truncatesystem" class="btn btn-danger btn-sm"
                            style="width: 100%; margin-bottom: 5px; display: block;">
                            <i class="ace-icon fa fa-database"></i>
                            Truncate System
                        </a>
                        <button onclick="showRestoreBackup()" class="btn btn-warning btn-sm"
                            style="width: 100%; margin-bottom: 5px;">
                            <i class="ace-icon fa fa-history"></i>
                            Restore from Backup
                        </button>
                        <small class="help-block" style="margin: 8px 0 0 0; display: block;">
                            <i class="ace-icon fa fa-warning"></i>
                            This will delete all system data!
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <style>
            @media (max-width: 767px) {
                .col-xs-12 .alert {
                    min-height: auto !important;
                }

                .col-xs-12 h5 {
                    font-size: 14px;
                }

                .col-xs-12 p {
                    font-size: 12px;
                }

                .col-xs-12 .btn {
                    font-size: 12px;
                    padding: 8px 12px;
                }

                .col-xs-12 .help-block {
                    font-size: 11px;
                }
            }
        </style>
    </div>
</div>