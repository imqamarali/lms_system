<div class="widget-box">
    <div class="widget-header widget-header-blue widget-header-flat">
        <h4 class="widget-title">
            <i class="ace-icon fa fa-building"></i>
            Classes Report
        </h4>
        <div class="widget-toolbar">
            <button class="btn btn-xs btn-success" onclick="window.print()">
                <i class="ace-icon fa fa-print"></i>
                Print
            </button>
            <button class="btn btn-xs btn-info" onclick="exportToExcel('classes')">
                <i class="ace-icon fa fa-file-excel-o"></i>
                Export
            </button>
        </div>
    </div>

    <div class="widget-body">
        <div class="widget-main">
            <!-- Filters -->
            <div class="row" style="margin-bottom: 15px;">
                <div class="col-sm-4">
                    <label>Class Name:</label>
                    <input type="text" class="form-control" id="filter_class_name" placeholder="Search by class name..."
                        value="<?= htmlspecialchars($filters['class_name'] ?? '') ?>">
                </div>
                <div class="col-sm-3">
                    <label>Has Sections:</label>
                    <select class="form-control" id="filter_has_sections">
                        <option value="">All</option>
                        <option value="yes" <?= ($filters['has_sections'] ?? '') == 'yes' ? 'selected' : '' ?>>Yes
                        </option>
                        <option value="no" <?= ($filters['has_sections'] ?? '') == 'no' ? 'selected' : '' ?>>No</option>
                    </select>
                </div>
                <div class="col-sm-2">
                    <label>&nbsp;</label>
                    <button class="btn btn-primary btn-block" onclick="applyFilters('classes')">
                        <i class="fa fa-filter"></i> Apply
                    </button>
                </div>
                <div class="col-sm-2">
                    <label>&nbsp;</label>
                    <button class="btn btn-default btn-block" onclick="resetFilters('classes')">
                        <i class="fa fa-refresh"></i> Reset
                    </button>
                </div>
            </div>

            <!-- Results Summary -->
            <div class="alert alert-info" style="padding: 8px 15px; margin-bottom: 10px;">
                <i class="fa fa-info-circle"></i>
                Showing <strong><?= count($classes) ?></strong> of <strong><?= $totalCount ?></strong> classes
                (Page <?= $currentPage ?> of <?= $totalPages ?>)
            </div>

            <!-- Data Table -->
            <table class="table table-striped table-bordered table-hover">
                <thead>
                    <tr style="background: #478FCA; color: white;">
                        <th width="5%">#</th>
                        <th width="20%">Class Name</th>
                        <th width="10%">Code</th>
                        <th width="10%">Sections</th>
                        <th width="10%">Students</th>
                        <th width="10%">Capacity</th>
                        <th width="10%">Timetable</th>
                        <th width="15%">Utilization</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($classes)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted">
                                <i class="fa fa-info-circle"></i> No classes found
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($classes as $index => $class):
                            $rowNum = ($currentPage - 1) * 10 + $index + 1;
                            $utilization = $class['total_seats'] > 0 ? round(($class['student_count'] / $class['total_seats']) * 100, 1) : 0;
                            $utilizationColor = $utilization >= 80 ? '#e74c3c' : ($utilization >= 60 ? '#f39c12' : '#87B87F');
                        ?>
                            <tr>
                                <td><?= $rowNum ?></td>
                                <td><strong><?= htmlspecialchars($class['class_name']) ?></strong></td>
                                <td><?= htmlspecialchars($class['class_code'] ?? '-') ?></td>
                                <td class="text-center">
                                    <span class="label label-info"><?= $class['section_count'] ?></span>
                                </td>
                                <td class="text-center">
                                    <strong><?= $class['student_count'] ?></strong>
                                </td>
                                <td class="text-center"><?= $class['total_seats'] ?: '-' ?></td>
                                <td class="text-center">
                                    <span class="label label-success"><?= $class['timetable_count'] ?></span>
                                </td>
                                <td>
                                    <?php if ($class['total_seats']): ?>
                                        <div class="progress" style="margin: 0;">
                                            <div class="progress-bar"
                                                style="width: <?= $utilization ?>%; background: <?= $utilizationColor ?>;">
                                                <?= $utilization ?>%
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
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
                            <li><a href="javascript:void(0)" onclick="loadPage('classes', 1)">First</a></li>
                            <li><a href="javascript:void(0)" onclick="loadPage('classes', <?= $currentPage - 1 ?>)">«</a></li>
                        <?php endif; ?>

                        <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
                            <li class="<?= $i == $currentPage ? 'active' : '' ?>">
                                <a href="javascript:void(0)" onclick="loadPage('classes', <?= $i ?>)"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>

                        <?php if ($currentPage < $totalPages): ?>
                            <li><a href="javascript:void(0)" onclick="loadPage('classes', <?= $currentPage + 1 ?>)">»</a></li>
                            <li><a href="javascript:void(0)" onclick="loadPage('classes', <?= $totalPages ?>)">Last</a></li>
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

        if (reportId === 'classes') {
            filters.class_name = $('#filter_class_name').val();
            filters.has_sections = $('#filter_has_sections').val();
        }

        loadReportWithFilters(reportId, 1, filters);
    }

    function resetFilters(reportId) {
        if (reportId === 'classes') {
            $('#filter_class_name').val('');
            $('#filter_has_sections').val('');
        }
        loadReportWithFilters(reportId, 1, {});
    }

    function loadPage(reportId, page) {
        var filters = {};

        if (reportId === 'classes') {
            filters.class_name = $('#filter_class_name').val();
            filters.has_sections = $('#filter_has_sections').val();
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