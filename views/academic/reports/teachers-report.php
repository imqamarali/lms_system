<div class="widget-box">
    <div class="widget-header widget-header-blue widget-header-flat">
        <h4 class="widget-title">
            <i class="ace-icon fa fa-user"></i>
            Teachers Workload Report
        </h4>
        <div class="widget-toolbar">
            <button class="btn btn-xs btn-success" onclick="window.print()">
                <i class="ace-icon fa fa-print"></i>
                Print
            </button>
            <button class="btn btn-xs btn-info" onclick="exportToExcel('teachers')">
                <i class="ace-icon fa fa-file-excel-o"></i>
                Export
            </button>
        </div>
    </div>

    <div class="widget-body">
        <div class="widget-main">
            <!-- Filters -->
            <div class="row" style="margin-bottom: 15px;">
                <div class="col-sm-5">
                    <label>Teacher Name:</label>
                    <input type="text" class="form-control" id="filter_teacher_name"
                        placeholder="Search by teacher name..."
                        value="<?= htmlspecialchars($filters['teacher_name'] ?? '') ?>">
                </div>
                <div class="col-sm-3">
                    <label>&nbsp;</label>
                    <button class="btn btn-primary btn-block" onclick="applyFilters('teachers')">
                        <i class="fa fa-filter"></i> Apply Filter
                    </button>
                </div>
                <div class="col-sm-3">
                    <label>&nbsp;</label>
                    <button class="btn btn-default btn-block" onclick="resetFilters('teachers')">
                        <i class="fa fa-refresh"></i> Reset
                    </button>
                </div>
            </div>

            <!-- Results Summary -->
            <div class="alert alert-info" style="padding: 8px 15px; margin-bottom: 10px;">
                <i class="fa fa-info-circle"></i>
                Showing <strong><?= count($teachers) ?></strong> of <strong><?= $totalCount ?></strong> teachers
                (Page <?= $currentPage ?> of <?= $totalPages ?>)
            </div>

            <!-- Data Table -->
            <table class="table table-striped table-bordered table-hover">
                <thead>
                    <tr style="background: #478FCA; color: white;">
                        <th width="5%">#</th>
                        <th width="20%">Teacher Name</th>
                        <th width="15%">Email</th>
                        <th width="10%">Phone</th>
                        <th width="10%">Periods</th>
                        <th width="10%">Classes</th>
                        <th width="10%">Subjects</th>
                        <th width="20%">Teaching Classes</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($teachers)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted">
                                <i class="fa fa-info-circle"></i> No teachers found
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($teachers as $index => $teacher):
                            $rowNum = ($currentPage - 1) * 10 + $index + 1;
                        ?>
                            <tr>
                                <td><?= $rowNum ?></td>
                                <td><strong><?= htmlspecialchars($teacher['teacher_name']) ?></strong></td>
                                <td><small><?= htmlspecialchars($teacher['email'] ?? '-') ?></small></td>
                                <td><small><?= htmlspecialchars($teacher['phone'] ?? '-') ?></small></td>
                                <td class="text-center">
                                    <span class="label label-primary"><?= $teacher['total_periods'] ?></span>
                                </td>
                                <td class="text-center"><?= $teacher['classes_count'] ?></td>
                                <td class="text-center"><?= $teacher['subjects_count'] ?></td>
                                <td><small><?= htmlspecialchars($teacher['class_names'] ?? '-') ?></small></td>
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
                            <li><a href="javascript:void(0)" onclick="loadPage('teachers', 1)">First</a></li>
                            <li><a href="javascript:void(0)" onclick="loadPage('teachers', <?= $currentPage - 1 ?>)">«</a></li>
                        <?php endif; ?>

                        <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
                            <li class="<?= $i == $currentPage ? 'active' : '' ?>">
                                <a href="javascript:void(0)" onclick="loadPage('teachers', <?= $i ?>)"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>

                        <?php if ($currentPage < $totalPages): ?>
                            <li><a href="javascript:void(0)" onclick="loadPage('teachers', <?= $currentPage + 1 ?>)">»</a></li>
                            <li><a href="javascript:void(0)" onclick="loadPage('teachers', <?= $totalPages ?>)">Last</a></li>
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

        if (reportId === 'teachers') {
            filters.teacher_name = $('#filter_teacher_name').val();
        }

        loadReportWithFilters(reportId, 1, filters);
    }

    function resetFilters(reportId) {
        if (reportId === 'teachers') {
            $('#filter_teacher_name').val('');
        }
        loadReportWithFilters(reportId, 1, {});
    }

    function loadPage(reportId, page) {
        var filters = {};

        if (reportId === 'teachers') {
            filters.teacher_name = $('#filter_teacher_name').val();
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