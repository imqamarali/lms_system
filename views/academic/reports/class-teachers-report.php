<div class="widget-box">
    <div class="widget-header widget-header-blue widget-header-flat">
        <h4 class="widget-title">
            <i class="ace-icon fa fa-user-tie"></i>
            Class Teacher Assignments Report
        </h4>
        <div class="widget-toolbar">
            <button class="btn btn-xs btn-success" onclick="window.print()">
                <i class="ace-icon fa fa-print"></i>
                Print
            </button>
            <button class="btn btn-xs btn-info" onclick="exportToExcel('class-teachers')">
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
                    <label>Class:</label>
                    <select class="form-control" id="filter_class_id">
                        <option value="">All Classes</option>
                        <?php foreach ($classes as $class): ?>
                            <option value="<?= $class['id'] ?>"
                                <?= ($filters['class_id'] ?? '') == $class['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($class['class_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-sm-3">
                    <label>&nbsp;</label>
                    <button class="btn btn-primary btn-block" onclick="applyFilters('class-teachers')">
                        <i class="fa fa-filter"></i> Apply Filter
                    </button>
                </div>
                <div class="col-sm-3">
                    <label>&nbsp;</label>
                    <button class="btn btn-default btn-block" onclick="resetFilters('class-teachers')">
                        <i class="fa fa-refresh"></i> Reset
                    </button>
                </div>
            </div>

            <!-- Results Summary -->
            <div class="alert alert-info" style="padding: 8px 15px; margin-bottom: 10px;">
                <i class="fa fa-info-circle"></i>
                Showing <strong><?= count($assignments) ?></strong> of <strong><?= $totalCount ?></strong> assignments
                (Page <?= $currentPage ?> of <?= $totalPages ?>)
            </div>

            <!-- Data Table -->
            <table class="table table-striped table-bordered table-hover">
                <thead>
                    <tr style="background: #478FCA; color: white;">
                        <th width="8%">#</th>
                        <th width="25%">Class</th>
                        <th width="15%">Section</th>
                        <th width="25%">Teacher</th>
                        <th width="20%">Email</th>
                        <th width="7%">Description</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($assignments)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                <i class="fa fa-info-circle"></i> No class teacher assignments found
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($assignments as $index => $assignment):
                            $rowNum = ($currentPage - 1) * 10 + $index + 1;
                        ?>
                            <tr>
                                <td><?= $rowNum ?></td>
                                <td><strong><?= htmlspecialchars($assignment['class_name']) ?></strong></td>
                                <td>
                                    <?php if ($assignment['section_name']): ?>
                                        <span class="label label-info"><?= htmlspecialchars($assignment['section_name']) ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">All Sections</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($assignment['teacher_name'] ?? 'Not Assigned') ?></td>
                                <td><small><?= htmlspecialchars($assignment['email'] ?? '-') ?></small></td>
                                <td><small><?= htmlspecialchars($assignment['description'] ?? '-') ?></small></td>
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
                            <li><a href="javascript:void(0)" onclick="loadPage('class-teachers', 1)">First</a></li>
                            <li><a href="javascript:void(0)" onclick="loadPage('class-teachers', <?= $currentPage - 1 ?>)">«</a>
                            </li>
                        <?php endif; ?>

                        <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
                            <li class="<?= $i == $currentPage ? 'active' : '' ?>">
                                <a href="javascript:void(0)" onclick="loadPage('class-teachers', <?= $i ?>)"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>

                        <?php if ($currentPage < $totalPages): ?>
                            <li><a href="javascript:void(0)" onclick="loadPage('class-teachers', <?= $currentPage + 1 ?>)">»</a>
                            </li>
                            <li><a href="javascript:void(0)" onclick="loadPage('class-teachers', <?= $totalPages ?>)">Last</a>
                            </li>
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

        if (reportId === 'class-teachers') {
            filters.class_id = $('#filter_class_id').val();
        }

        loadReportWithFilters(reportId, 1, filters);
    }

    function resetFilters(reportId) {
        if (reportId === 'class-teachers') {
            $('#filter_class_id').val('');
        }
        loadReportWithFilters(reportId, 1, {});
    }

    function loadPage(reportId, page) {
        var filters = {};

        if (reportId === 'class-teachers') {
            filters.class_id = $('#filter_class_id').val();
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