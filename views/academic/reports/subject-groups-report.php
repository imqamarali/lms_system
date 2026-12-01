<div class="widget-box">
    <div class="widget-header widget-header-blue widget-header-flat">
        <h4 class="widget-title">
            <i class="ace-icon fa fa-layer-group"></i>
            Subject Groups Report
        </h4>
        <div class="widget-toolbar">
            <button class="btn btn-xs btn-success" onclick="window.print()">
                <i class="ace-icon fa fa-print"></i>
                Print
            </button>
            <button class="btn btn-xs btn-info" onclick="exportToExcel('subject-groups')">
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
                    <button class="btn btn-primary btn-block" onclick="applyFilters('subject-groups')">
                        <i class="fa fa-filter"></i> Apply Filter
                    </button>
                </div>
                <div class="col-sm-3">
                    <label>&nbsp;</label>
                    <button class="btn btn-default btn-block" onclick="resetFilters('subject-groups')">
                        <i class="fa fa-refresh"></i> Reset
                    </button>
                </div>
            </div>

            <!-- Results Summary -->
            <div class="alert alert-info" style="padding: 8px 15px; margin-bottom: 10px;">
                <i class="fa fa-info-circle"></i>
                Showing <strong><?= count($groups) ?></strong> of <strong><?= $totalCount ?></strong> subject groups
                (Page <?= $currentPage ?> of <?= $totalPages ?>)
            </div>

            <!-- Data Table -->
            <table class="table table-striped table-bordered table-hover">
                <thead>
                    <tr style="background: #478FCA; color: white;">
                        <th width="6%">#</th>
                        <th width="20%">Group Name</th>
                        <th width="15%">Class</th>
                        <th width="15%">Sections</th>
                        <th width="30%">Subjects</th>
                        <th width="14%">Comments</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($groups)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                <i class="fa fa-info-circle"></i> No subject groups found
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($groups as $index => $group):
                            $rowNum = ($currentPage - 1) * 10 + $index + 1;
                        ?>
                            <tr>
                                <td><?= $rowNum ?></td>
                                <td><strong><?= htmlspecialchars($group['group_name']) ?></strong></td>
                                <td><?= htmlspecialchars($group['class_name'] ?? '-') ?></td>
                                <td><small><?= htmlspecialchars($group['section_names'] ?? 'All') ?></small></td>
                                <td>
                                    <small><?= htmlspecialchars($group['subject_names'] ?? 'No subjects') ?></small>
                                    <span class="label label-info pull-right"><?= $group['subject_count'] ?? 0 ?></span>
                                </td>
                                <td><small><?= htmlspecialchars($group['comments'] ?? '-') ?></small></td>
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
                            <li><a href="javascript:void(0)" onclick="loadPage('subject-groups', 1)">First</a></li>
                            <li><a href="javascript:void(0)" onclick="loadPage('subject-groups', <?= $currentPage - 1 ?>)">«</a>
                            </li>
                        <?php endif; ?>

                        <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
                            <li class="<?= $i == $currentPage ? 'active' : '' ?>">
                                <a href="javascript:void(0)" onclick="loadPage('subject-groups', <?= $i ?>)"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>

                        <?php if ($currentPage < $totalPages): ?>
                            <li><a href="javascript:void(0)" onclick="loadPage('subject-groups', <?= $currentPage + 1 ?>)">»</a>
                            </li>
                            <li><a href="javascript:void(0)" onclick="loadPage('subject-groups', <?= $totalPages ?>)">Last</a>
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

        if (reportId === 'subject-groups') {
            filters.class_id = $('#filter_class_id').val();
        }

        loadReportWithFilters(reportId, 1, filters);
    }

    function resetFilters(reportId) {
        if (reportId === 'subject-groups') {
            $('#filter_class_id').val('');
        }
        loadReportWithFilters(reportId, 1, {});
    }

    function loadPage(reportId, page) {
        var filters = {};

        if (reportId === 'subject-groups') {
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