<div class="widget-box">
    <div class="widget-header widget-header-blue widget-header-flat">
        <h4 class="widget-title">
            <i class="ace-icon fa fa-bar-chart"></i>
            Academic Overview Report
        </h4>
        <div class="widget-toolbar">
            <button class="btn btn-xs btn-success" onclick="window.print()">
                <i class="ace-icon fa fa-print"></i>
                Print Report
            </button>
        </div>
    </div>

    <div class="widget-body">
        <div class="widget-main">
            <!-- Summary Cards -->
            <div class="row">
                <div class="col-sm-4">
                    <div class="info-box"
                        style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; border-radius: 6px; text-align: center;">
                        <div style="font-size: 36px; font-weight: bold;">
                            <?= $stats['total_classes'] ?>
                        </div>
                        <div style="font-size: 14px; margin-top: 5px; opacity: 0.9;">
                            <i class="fa fa-building"></i> Total Classes
                        </div>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="info-box"
                        style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; padding: 20px; border-radius: 6px; text-align: center;">
                        <div style="font-size: 36px; font-weight: bold;">
                            <?= $stats['total_sections'] ?>
                        </div>
                        <div style="font-size: 14px; margin-top: 5px; opacity: 0.9;">
                            <i class="fa fa-th"></i> Total Sections
                        </div>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="info-box"
                        style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; padding: 20px; border-radius: 6px; text-align: center;">
                        <div style="font-size: 36px; font-weight: bold;">
                            <?= $stats['total_subjects'] ?>
                        </div>
                        <div style="font-size: 14px; margin-top: 5px; opacity: 0.9;">
                            <i class="fa fa-book"></i> Total Subjects
                        </div>
                    </div>
                </div>
            </div>

            <div class="row" style="margin-top: 15px;">
                <div class="col-sm-4">
                    <div class="info-box"
                        style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: white; padding: 20px; border-radius: 6px; text-align: center;">
                        <div style="font-size: 36px; font-weight: bold;">
                            <?= $stats['total_students'] ?>
                        </div>
                        <div style="font-size: 14px; margin-top: 5px; opacity: 0.9;">
                            <i class="fa fa-users"></i> Total Students
                        </div>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="info-box"
                        style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); color: white; padding: 20px; border-radius: 6px; text-align: center;">
                        <div style="font-size: 36px; font-weight: bold;">
                            <?= $stats['total_teachers'] ?>
                        </div>
                        <div style="font-size: 14px; margin-top: 5px; opacity: 0.9;">
                            <i class="fa fa-user"></i> Total Teachers
                        </div>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="info-box"
                        style="background: linear-gradient(135deg, #30cfd0 0%, #330867 100%); color: white; padding: 20px; border-radius: 6px; text-align: center;">
                        <div style="font-size: 36px; font-weight: bold;">
                            <?= $stats['total_timetables'] ?>
                        </div>
                        <div style="font-size: 14px; margin-top: 5px; opacity: 0.9;">
                            <i class="fa fa-calendar"></i> Timetable Entries
                        </div>
                    </div>
                </div>
            </div>

            <!-- Generated Info -->
            <div class="alert alert-info" style="margin-top: 20px;">
                <i class="fa fa-info-circle"></i>
                <strong>Report Generated:</strong> <?= date('F d, Y h:i A') ?>
            </div>
        </div>
    </div>
</div>