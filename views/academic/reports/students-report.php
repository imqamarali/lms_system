<div class="widget-box">
    <div class="widget-header widget-header-blue widget-header-flat">
        <h4 class="widget-title">
            <i class="ace-icon fa fa-users"></i>
            Students Distribution Report
        </h4>
        <div class="widget-toolbar">
            <button class="btn btn-xs btn-success" onclick="window.print()">
                <i class="ace-icon fa fa-print"></i>
                Print
            </button>
            <button class="btn btn-xs btn-info" onclick="exportToExcel('students')">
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
                    <label>Student Name:</label>
                    <input type="text" class="form-control" id="filter_student_name" placeholder="Search by name..."
                        value="<?= htmlspecialchars($filters['student_name'] ?? '') ?>">
                </div>
                <div class="col-sm-3">
                    <label>Class:</label>
                    <select class="form-control" id="filter_class_id" onchange="loadSectionsForFilter(this.value)">
                        <option value="">All Classes</option>
                        <?php foreach ($classes as $class): ?>
                            <option value="<?= $class['id'] ?>"
                                <?= ($filters['class_id'] ?? '') == $class['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($class['class_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-sm-2">
                    <label>Section:</label>
                    <select class="form-control" id="filter_section_id">
                        <option value="">All Sections</option>
                    </select>
                </div>
                <div class="col-sm-2">
                    <label>&nbsp;</label>
                    <button class="btn btn-primary btn-block" onclick="applyFilters('students')">
                        <i class="fa fa-filter"></i> Apply
                    </button>
                </div>
                <div class="col-sm-2">
                    <label>&nbsp;</label>
                    <button class="btn btn-default btn-block" onclick="resetFilters('students')">
                        <i class="fa fa-refresh"></i> Reset
                    </button>
                </div>
            </div>

            <!-- Results Summary -->
            <div class="alert alert-info" style="padding: 8px 15px; margin-bottom: 10px;">
                <i class="fa fa-info-circle"></i>
                Showing <strong><?= count($students) ?></strong> of <strong><?= $totalCount ?></strong> students
                (Page <?= $currentPage ?> of <?= $totalPages ?>)
            </div>

            <!-- Data Table -->
            <table class="table table-striped table-bordered table-hover">
                <thead>
                    <tr style="background: #478FCA; color: white;">
                        <th width="5%">#</th>
                        <th width="25%">Student Name</th>
                        <th width="10%">Roll No</th>
                        <th width="15%">Class</th>
                        <th width="10%">Section</th>
                        <th width="15%">Email</th>
                        <th width="10%">Phone</th>
                        <th width="10%">Gender</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($students)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted">
                                <i class="fa fa-info-circle"></i> No students found
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($students as $index => $student):
                            $rowNum = ($currentPage - 1) * 15 + $index + 1;
                        ?>
                            <tr>
                                <td><?= $rowNum ?></td>
                                <td><strong><?= htmlspecialchars($student['full_name']) ?></strong></td>
                                <td class="text-center"><?= htmlspecialchars($student['roll_no'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($student['class_name'] ?? '-') ?></td>
                                <td>
                                    <?php if ($student['section_name']): ?>
                                        <span class="label label-info"><?= htmlspecialchars($student['section_name']) ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td><small><?= htmlspecialchars($student['email'] ?? '-') ?></small></td>
                                <td><small><?= htmlspecialchars($student['phone'] ?? '-') ?></small></td>
                                <td class="text-center">
                                    <?php if ($student['gender']): ?>
                                        <i class="fa fa-<?= $student['gender'] == 'Male' ? 'male' : 'female' ?>"
                                            style="color: <?= $student['gender'] == 'Male' ? '#478FCA' : '#F06292' ?>;"></i>
                                        <?= htmlspecialchars($student['gender']) ?>
                                    <?php else: ?>
                                        -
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
                            <li><a href="javascript:void(0)" onclick="loadPage('students', 1)">First</a></li>
                            <li><a href="javascript:void(0)" onclick="loadPage('students', <?= $currentPage - 1 ?>)">«</a></li>
                        <?php endif; ?>

                        <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
                            <li class="<?= $i == $currentPage ? 'active' : '' ?>">
                                <a href="javascript:void(0)" onclick="loadPage('students', <?= $i ?>)"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>

                        <?php if ($currentPage < $totalPages): ?>
                            <li><a href="javascript:void(0)" onclick="loadPage('students', <?= $currentPage + 1 ?>)">»</a></li>
                            <li><a href="javascript:void(0)" onclick="loadPage('students', <?= $totalPages ?>)">Last</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    function loadSectionsForFilter(classId) {
        $('#filter_section_id').html('<option value="">All Sections</option>');

        if (classId) {
            $.ajax({
                url: 'index.php?r=academic/classes',
                type: 'GET',
                data: {
                    json: 1,
                    action: 'get_class_sections',
                    class_id: classId
                },
                success: function(response) {
                    if (response.success && response.data) {
                        response.data.forEach(function(section) {
                            var selected = '<?= $filters['section_id'] ?? '' ?>' == section.id ?
                                'selected' : '';
                            $('#filter_section_id').append(
                                '<option value="' + section.id + '" ' + selected + '>' + section
                                .section_name + '</option>'
                            );
                        });
                    }
                }
            });
        }
    }

    // Load sections if class is preselected
    <?php if (!empty($filters['class_id'])): ?>
        loadSectionsForFilter('<?= $filters['class_id'] ?>');
    <?php endif; ?>

    function applyFilters(reportId) {
        var filters = {};

        if (reportId === 'students') {
            filters.student_name = $('#filter_student_name').val();
            filters.class_id = $('#filter_class_id').val();
            filters.section_id = $('#filter_section_id').val();
        }

        loadReportWithFilters(reportId, 1, filters);
    }

    function resetFilters(reportId) {
        if (reportId === 'students') {
            $('#filter_student_name').val('');
            $('#filter_class_id').val('');
            $('#filter_section_id').html('<option value="">All Sections</option>');
        }
        loadReportWithFilters(reportId, 1, {});
    }

    function loadPage(reportId, page) {
        var filters = {};

        if (reportId === 'students') {
            filters.student_name = $('#filter_student_name').val();
            filters.class_id = $('#filter_class_id').val();
            filters.section_id = $('#filter_section_id').val();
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