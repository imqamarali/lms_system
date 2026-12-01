<?php
$dayNames = ['', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
?>

<div class="widget-box">
    <div class="widget-header widget-header-blue widget-header-flat">
        <h4 class="widget-title">
            <i class="ace-icon fa fa-calendar"></i>
            Timetable Report
        </h4>
        <div class="widget-toolbar">
            <button class="btn btn-xs btn-success" onclick="window.print()">
                <i class="ace-icon fa fa-print"></i>
                Print
            </button>
            <button class="btn btn-xs btn-info" onclick="exportToExcel('timetable')">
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
                    <label>Day:</label>
                    <select class="form-control" id="filter_day_of_week">
                        <option value="">All Days</option>
                        <?php for ($i = 1; $i <= 7; $i++): ?>
                            <option value="<?= $i ?>" <?= ($filters['day_of_week'] ?? '') == $i ? 'selected' : '' ?>>
                                <?= $dayNames[$i] ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-sm-2">
                    <label>Teacher:</label>
                    <select class="form-control" id="filter_teacher_id">
                        <option value="">All Teachers</option>
                        <?php foreach ($teachers as $teacher): ?>
                            <option value="<?= $teacher['id'] ?>"
                                <?= ($filters['teacher_id'] ?? '') == $teacher['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($teacher['teacher_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-sm-1">
                    <label>&nbsp;</label>
                    <button class="btn btn-primary btn-block" onclick="applyFilters('timetable')">
                        <i class="fa fa-filter"></i>
                    </button>
                </div>
                <div class="col-sm-1">
                    <label>&nbsp;</label>
                    <button class="btn btn-default btn-block" onclick="resetFilters('timetable')">
                        <i class="fa fa-refresh"></i>
                    </button>
                </div>
            </div>

            <!-- Results Summary -->
            <div class="alert alert-info" style="padding: 8px 15px; margin-bottom: 10px;">
                <i class="fa fa-info-circle"></i>
                Showing <strong><?= count($timetable) ?></strong> of <strong><?= $totalCount ?></strong> timetable
                entries
                (Page <?= $currentPage ?> of <?= $totalPages ?>)
            </div>

            <!-- Data Table -->
            <table class="table table-striped table-bordered table-hover">
                <thead>
                    <tr style="background: #478FCA; color: white;">
                        <th width="4%">#</th>
                        <th width="12%">Class</th>
                        <th width="10%">Section</th>
                        <th width="10%">Day</th>
                        <th width="12%">Period</th>
                        <th width="10%">Time</th>
                        <th width="15%">Subject</th>
                        <th width="15%">Teacher</th>
                        <th width="8%">Room</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($timetable)): ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted">
                                <i class="fa fa-info-circle"></i> No timetable entries found
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($timetable as $index => $entry):
                            $rowNum = ($currentPage - 1) * 20 + $index + 1;
                        ?>
                            <tr>
                                <td><?= $rowNum ?></td>
                                <td><?= htmlspecialchars($entry['class_name']) ?></td>
                                <td>
                                    <?php if ($entry['section_name']): ?>
                                        <span class="label label-info"><?= htmlspecialchars($entry['section_name']) ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">All</span>
                                    <?php endif; ?>
                                </td>
                                <td><strong><?= $dayNames[$entry['day_of_week']] ?? '-' ?></strong></td>
                                <td><?= htmlspecialchars($entry['period_name']) ?></td>
                                <td><small><?= substr($entry['start_time'], 0, 5) ?> -
                                        <?= substr($entry['end_time'], 0, 5) ?></small></td>
                                <td><strong><?= htmlspecialchars($entry['subject_name']) ?></strong></td>
                                <td><?= htmlspecialchars($entry['teacher_name']) ?></td>
                                <td class="text-center"><?= htmlspecialchars($entry['room_number'] ?? '-') ?></td>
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
                            <li><a href="javascript:void(0)" onclick="loadPage('timetable', 1)">First</a></li>
                            <li><a href="javascript:void(0)" onclick="loadPage('timetable', <?= $currentPage - 1 ?>)">«</a></li>
                        <?php endif; ?>

                        <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
                            <li class="<?= $i == $currentPage ? 'active' : '' ?>">
                                <a href="javascript:void(0)" onclick="loadPage('timetable', <?= $i ?>)"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>

                        <?php if ($currentPage < $totalPages): ?>
                            <li><a href="javascript:void(0)" onclick="loadPage('timetable', <?= $currentPage + 1 ?>)">»</a></li>
                            <li><a href="javascript:void(0)" onclick="loadPage('timetable', <?= $totalPages ?>)">Last</a></li>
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

        if (reportId === 'timetable') {
            filters.class_id = $('#filter_class_id').val();
            filters.section_id = $('#filter_section_id').val();
            filters.day_of_week = $('#filter_day_of_week').val();
            filters.teacher_id = $('#filter_teacher_id').val();
        }

        loadReportWithFilters(reportId, 1, filters);
    }

    function resetFilters(reportId) {
        if (reportId === 'timetable') {
            $('#filter_class_id').val('');
            $('#filter_section_id').html('<option value="">All Sections</option>');
            $('#filter_day_of_week').val('');
            $('#filter_teacher_id').val('');
        }
        loadReportWithFilters(reportId, 1, {});
    }

    function loadPage(reportId, page) {
        var filters = {};

        if (reportId === 'timetable') {
            filters.class_id = $('#filter_class_id').val();
            filters.section_id = $('#filter_section_id').val();
            filters.day_of_week = $('#filter_day_of_week').val();
            filters.teacher_id = $('#filter_teacher_id').val();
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