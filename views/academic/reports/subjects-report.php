<div class="widget-box">
    <div class="widget-header widget-header-blue widget-header-flat">
        <h4 class="widget-title">
            <i class="ace-icon fa fa-book"></i>
            Subjects Report
        </h4>
        <div class="widget-toolbar">
            <button class="btn btn-xs btn-success" onclick="window.print()">
                <i class="ace-icon fa fa-print"></i>
                Print
            </button>
            <button class="btn btn-xs btn-info" onclick="exportToExcel('subjects')">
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
                    <label>Subject Name:</label>
                    <input type="text" class="form-control" id="filter_subject_name"
                        placeholder="Search by subject name..."
                        value="<?= htmlspecialchars($filters['subject_name'] ?? '') ?>">
                </div>
                <div class="col-sm-3">
                    <label>Has Teachers:</label>
                    <select class="form-control" id="filter_has_teachers">
                        <option value="">All</option>
                        <option value="yes" <?= ($filters['has_teachers'] ?? '') == 'yes' ? 'selected' : '' ?>>Yes
                        </option>
                        <option value="no" <?= ($filters['has_teachers'] ?? '') == 'no' ? 'selected' : '' ?>>No</option>
                    </select>
                </div>
                <div class="col-sm-2">
                    <label>&nbsp;</label>
                    <button class="btn btn-primary btn-block" onclick="applyFilters('subjects')">
                        <i class="fa fa-filter"></i> Apply
                    </button>
                </div>
                <div class="col-sm-2">
                    <label>&nbsp;</label>
                    <button class="btn btn-default btn-block" onclick="resetFilters('subjects')">
                        <i class="fa fa-refresh"></i> Reset
                    </button>
                </div>
            </div>

            <!-- Results Summary -->
            <div class="alert alert-info" style="padding: 8px 15px; margin-bottom: 10px;">
                <i class="fa fa-info-circle"></i>
                Showing <strong><?= count($subjects) ?></strong> of <strong><?= $totalCount ?></strong> subjects
                (Page <?= $currentPage ?> of <?= $totalPages ?>)
            </div>

            <!-- Data Table -->
            <table class="table table-striped table-bordered table-hover">
                <thead>
                    <tr style="background: #478FCA; color: white;">
                        <th width="5%">#</th>
                        <th width="25%">Subject Name</th>
                        <th width="10%">Code</th>
                        <th width="30%">Assigned Teachers</th>
                        <th width="10%">Teacher Count</th>
                        <th width="10%">Timetable</th>
                        <th width="10%">Description</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($subjects)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                <i class="fa fa-info-circle"></i> No subjects found
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($subjects as $index => $subject):
                            $rowNum = ($currentPage - 1) * 10 + $index + 1;
                        ?>
                            <tr>
                                <td><?= $rowNum ?></td>
                                <td><strong><?= htmlspecialchars($subject['subject_name']) ?></strong></td>
                                <td><?= htmlspecialchars($subject['subject_code'] ?? '-') ?></td>
                                <td>
                                    <?php if ($subject['teachers']): ?>
                                        <small><?= htmlspecialchars($subject['teachers']) ?></small>
                                    <?php else: ?>
                                        <span class="text-muted">No teachers</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <span
                                        class="label <?= $subject['teacher_count'] > 0 ? 'label-success' : 'label-default' ?>">
                                        <?= $subject['teacher_count'] ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="label label-info"><?= $subject['timetable_count'] ?></span>
                                </td>
                                <td><small><?= htmlspecialchars($subject['description'] ?? '-') ?></small></td>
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
                            <li><a href="javascript:void(0)" onclick="loadPage('subjects', 1)">First</a></li>
                            <li><a href="javascript:void(0)" onclick="loadPage('subjects', <?= $currentPage - 1 ?>)">«</a></li>
                        <?php endif; ?>

                        <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
                            <li class="<?= $i == $currentPage ? 'active' : '' ?>">
                                <a href="javascript:void(0)" onclick="loadPage('subjects', <?= $i ?>)"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>

                        <?php if ($currentPage < $totalPages): ?>
                            <li><a href="javascript:void(0)" onclick="loadPage('subjects', <?= $currentPage + 1 ?>)">»</a></li>
                            <li><a href="javascript:void(0)" onclick="loadPage('subjects', <?= $totalPages ?>)">Last</a></li>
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

        if (reportId === 'subjects') {
            filters.subject_name = $('#filter_subject_name').val();
            filters.has_teachers = $('#filter_has_teachers').val();
        }

        loadReportWithFilters(reportId, 1, filters);
    }

    function resetFilters(reportId) {
        if (reportId === 'subjects') {
            $('#filter_subject_name').val('');
            $('#filter_has_teachers').val('');
        }
        loadReportWithFilters(reportId, 1, {});
    }

    function loadPage(reportId, page) {
        var filters = {};

        if (reportId === 'subjects') {
            filters.subject_name = $('#filter_subject_name').val();
            filters.has_teachers = $('#filter_has_teachers').val();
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