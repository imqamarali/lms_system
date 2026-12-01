<?php if ($noTable): ?>
    <div class="alert alert-warning">
        <i class="fa fa-exclamation-triangle"></i>
        <strong>Attendance Table Not Found</strong>
        <p>The attendance table does not exist yet. Attendance data will be available once you start marking attendance in the system.</p>
    </div>
<?php else: ?>
    <div class="widget-box">
        <div class="widget-header widget-header-blue widget-header-flat">
            <h4 class="widget-title">
                <i class="ace-icon fa fa-check-square"></i>
                Attendance Report
            </h4>
            <div class="widget-toolbar">
                <button class="btn btn-xs btn-success" onclick="window.print()">
                    <i class="ace-icon fa fa-print"></i>
                    Print
                </button>
                <button class="btn btn-xs btn-info" onclick="exportToExcel('attendance')">
                    <i class="ace-icon fa fa-file-excel-o"></i>
                    Export
                </button>
            </div>
        </div>

        <div class="widget-body">
            <div class="widget-main">
                <!-- Filters -->
                <div class="row" style="margin-bottom: 15px;">
                    <div class="col-sm-3">
                        <label>Class:</label>
                        <select class="form-control" id="filter_class_id">
                            <option value="">All Classes</option>
                            <?php foreach ($classes as $class): ?>
                                <option value="<?= $class['id'] ?>" <?= ($filters['class_id'] ?? '') == $class['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($class['class_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-2">
                        <label>From Date:</label>
                        <input type="date" class="form-control" id="filter_date_from"
                            value="<?= htmlspecialchars($filters['date_from'] ?? '') ?>">
                    </div>
                    <div class="col-sm-2">
                        <label>To Date:</label>
                        <input type="date" class="form-control" id="filter_date_to"
                            value="<?= htmlspecialchars($filters['date_to'] ?? '') ?>">
                    </div>
                    <div class="col-sm-2">
                        <label>Status:</label>
                        <select class="form-control" id="filter_status">
                            <option value="">All</option>
                            <option value="present" <?= ($filters['status'] ?? '') == 'present' ? 'selected' : '' ?>>Present</option>
                            <option value="absent" <?= ($filters['status'] ?? '') == 'absent' ? 'selected' : '' ?>>Absent</option>
                            <option value="late" <?= ($filters['status'] ?? '') == 'late' ? 'selected' : '' ?>>Late</option>
                            <option value="excused" <?= ($filters['status'] ?? '') == 'excused' ? 'selected' : '' ?>>Excused</option>
                        </select>
                    </div>
                    <div class="col-sm-1">
                        <label>&nbsp;</label>
                        <button class="btn btn-primary btn-block" onclick="applyFilters('attendance')">
                            <i class="fa fa-filter"></i>
                        </button>
                    </div>
                    <div class="col-sm-1">
                        <label>&nbsp;</label>
                        <button class="btn btn-default btn-block" onclick="resetFilters('attendance')">
                            <i class="fa fa-refresh"></i>
                        </button>
                    </div>
                </div>

                <!-- Results Summary -->
                <div class="alert alert-info" style="padding: 8px 15px; margin-bottom: 10px;">
                    <i class="fa fa-info-circle"></i>
                    Showing <strong><?= count($attendance) ?></strong> of <strong><?= $totalCount ?></strong> attendance records
                    (Page <?= $currentPage ?> of <?= $totalPages ?>)
                </div>

                <!-- Data Table -->
                <table class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr style="background: #478FCA; color: white;">
                            <th width="5%">#</th>
                            <th width="12%">Date</th>
                            <th width="25%">Student</th>
                            <th width="15%">Class</th>
                            <th width="10%">Section</th>
                            <th width="10%">Status</th>
                            <th width="8%">Present</th>
                            <th width="8%">Absent</th>
                            <th width="7%">Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($attendance)): ?>
                            <tr>
                                <td colspan="9" class="text-center text-muted">
                                    <i class="fa fa-info-circle"></i> No attendance records found
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($attendance as $index => $record):
                                $rowNum = ($currentPage - 1) * 15 + $index + 1;
                                $statusColors = [
                                    'present' => '#87B87F',
                                    'absent' => '#e74c3c',
                                    'late' => '#f39c12',
                                    'excused' => '#3498db'
                                ];
                                $statusColor = $statusColors[$record['status']] ?? '#666';
                            ?>
                                <tr>
                                    <td><?= $rowNum ?></td>
                                    <td><?= date('M d, Y', strtotime($record['attendance_date'])) ?></td>
                                    <td><strong><?= htmlspecialchars($record['student_name']) ?></strong></td>
                                    <td><?= htmlspecialchars($record['class_name']) ?></td>
                                    <td>
                                        <?php if ($record['section_name']): ?>
                                            <span class="label label-info"><?= htmlspecialchars($record['section_name']) ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="label" style="background: <?= $statusColor ?>;">
                                            <?= strtoupper($record['status']) ?>
                                        </span>
                                    </td>
                                    <td class="text-center"><?= $record['present_count'] ?></td>
                                    <td class="text-center"><?= $record['absent_count'] ?></td>
                                    <td><small><?= htmlspecialchars($record['remarks'] ?? '-') ?></small></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>

                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                    <div class="text-center">
                        <ul class="pagination">
                            <?php
                            $startPage = max(1, $currentPage - 2);
                            $endPage = min($totalPages, $currentPage + 2);
                            ?>

                            <?php if ($currentPage > 1): ?>
                                <li><a href="javascript:void(0)" onclick="loadPage('attendance', 1)">First</a></li>
                                <li><a href="javascript:void(0)" onclick="loadPage('attendance', <?= $currentPage - 1 ?>)">«</a></li>
                            <?php endif; ?>

                            <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
                                <li class="<?= $i == $currentPage ? 'active' : '' ?>">
                                    <a href="javascript:void(0)" onclick="loadPage('attendance', <?= $i ?>)"><?= $i ?></a>
                                </li>
                            <?php endfor; ?>

                            <?php if ($currentPage < $totalPages): ?>
                                <li><a href="javascript:void(0)" onclick="loadPage('attendance', <?= $currentPage + 1 ?>)">»</a></li>
                                <li><a href="javascript:void(0)" onclick="loadPage('attendance', <?= $totalPages ?>)">Last</a></li>
                            <?php endif; ?>
                        </ul>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        function applyFilters(reportId) {
            var filters = {};

            if (reportId === 'attendance') {
                filters.class_id = $('#filter_class_id').val();
                filters.date_from = $('#filter_date_from').val();
                filters.date_to = $('#filter_date_to').val();
                filters.status = $('#filter_status').val();
            }

            loadReportWithFilters(reportId, 1, filters);
        }

        function resetFilters(reportId) {
            if (reportId === 'attendance') {
                $('#filter_class_id').val('');
                $('#filter_date_from').val('');
                $('#filter_date_to').val('');
                $('#filter_status').val('');
            }
            loadReportWithFilters(reportId, 1, {});
        }

        function loadPage(reportId, page) {
            var filters = {};

            if (reportId === 'attendance') {
                filters.class_id = $('#filter_class_id').val();
                filters.date_from = $('#filter_date_from').val();
                filters.date_to = $('#filter_date_to').val();
                filters.status = $('#filter_status').val();
            }

            loadReportWithFilters(reportId, page, filters);
        }

        function loadReportWithFilters(reportId, page, filters) {
            $('#report_content').addClass('loading').html(
                '<div style="text-align:center; padding: 40px;"><i class="fa fa-spinner fa-spin fa-2x"></i><br><br>Loading...</div>'
            );

            $.ajax({
                url: 'index.php?r=academic/load-report',
                type: 'POST',
                data: {
                    report_id: reportId,
                    page: page,
                    filters: filters,
                    _csrf: '<?= Yii::$app->request->getCsrfToken() ?>'
                },
                success: function(response) {
                    $('#report_content').removeClass('loading').html(response);
                },
                error: function() {
                    $('#report_content').removeClass('loading').html(
                        '<div class="alert alert-danger">Failed to load report</div>'
                    );
                }
            });
        }

        function exportToExcel(reportId) {
            Swal.fire({
                icon: 'info',
                title: 'Export Feature',
                text: 'Export functionality will be available soon',
                confirmButtonText: 'OK'
            });
        }
    </script>
<?php endif; ?>