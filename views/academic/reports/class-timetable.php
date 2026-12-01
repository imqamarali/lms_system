<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="widget-box">
    <div class="widget-header widget-header-blue widget-header-flat">
        <h4 class="widget-title">
            <i class="ace-icon fa fa-calendar"></i>
            Class Timetable Report
        </h4>
        <div class="widget-toolbar">
            <button class="btn btn-xs btn-success" onclick="window.print()">
                <i class="ace-icon fa fa-print"></i>
                Print
            </button>
        </div>
    </div>

    <div class="widget-body">
        <div class="widget-main">
            <!-- Class Selection -->
            <div class="row">
                <div class="col-sm-6">
                    <div class="form-group">
                        <label>Select Class:</label>
                        <select id="class_select" class="form-control" onchange="loadClassTimetable()">
                            <option value="">-- Select Class --</option>
                            <?php foreach ($classes as $class): ?>
                                <option value="<?= $class['id'] ?>">
                                    <?= htmlspecialchars($class['class_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="form-group">
                        <label>Select Section:</label>
                        <select id="section_select" class="form-control" onchange="loadClassTimetable()">
                            <option value="">All Sections</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Timetable Display -->
            <div id="timetable_display">
                <div class="alert alert-info text-center">
                    <i class="fa fa-info-circle"></i>
                    Please select a class to view timetable
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $('#class_select').change(function() {
        var classId = $(this).val();
        $('#section_select').html('<option value="">All Sections</option>');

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
                            $('#section_select').append(
                                '<option value="' + section.id + '">' + section
                                .section_name + '</option>'
                            );
                        });
                    }
                }
            });
        }
    });

    function loadClassTimetable() {
        var classId = $('#class_select').val();
        var sectionId = $('#section_select').val();

        if (!classId) {
            $('#timetable_display').html(
                '<div class="alert alert-info text-center"><i class="fa fa-info-circle"></i> Please select a class</div>'
            );
            return;
        }

        $('#timetable_display').html(
            '<div class="text-center"><i class="fa fa-spinner fa-spin fa-2x"></i><br>Loading timetable...</div>');

        $.ajax({
            url: 'index.php?r=academic/timetable',
            type: 'GET',
            data: {
                action: 'get_timetable',
                class_id: classId,
                section_id: sectionId
            },
            success: function(response) {
                if (response.success && response.data && response.data.length > 0) {
                    displayTimetable(response.data);
                } else {
                    $('#timetable_display').html(
                        '<div class="alert alert-warning text-center"><i class="fa fa-exclamation-triangle"></i> No timetable found for this class</div>'
                    );
                }
            },
            error: function() {
                $('#timetable_display').html(
                    '<div class="alert alert-danger text-center"><i class="fa fa-times"></i> Failed to load timetable</div>'
                );
            }
        });
    }

    function displayTimetable(data) {
        // Group by day and period
        const days = {
            1: 'Monday',
            2: 'Tuesday',
            3: 'Wednesday',
            4: 'Thursday',
            5: 'Friday',
            6: 'Saturday',
            7: 'Sunday'
        };
        const timetableGrid = {};
        const periods = {};

        data.forEach(entry => {
            const periodKey = entry.time_period_id;
            if (!periods[periodKey]) {
                periods[periodKey] = {
                    name: entry.period_name,
                    start: entry.start_time,
                    end: entry.end_time,
                    order: entry.period_order
                };
            }
            if (!timetableGrid[periodKey]) {
                timetableGrid[periodKey] = {};
            }
            timetableGrid[periodKey][entry.day_of_week] = entry;
        });

        // Sort periods
        const sortedPeriods = Object.entries(periods).sort((a, b) => a[1].order - b[1].order);

        // Build HTML
        let html = '<table class="table table-bordered table-hover" style="font-size: 11px;">';
        html += '<thead><tr style="background: #2283C5; color: white;">';
        html += '<th style="min-width: 100px;">Period</th>';
        Object.entries(days).forEach(([dayNum, dayName]) => {
            html += `<th>${dayName}</th>`;
        });
        html += '</tr></thead><tbody>';

        sortedPeriods.forEach(([periodId, period]) => {
            html += '<tr>';
            html += `<td style="background: #EFF3F8; font-weight: bold;">
                <div>${period.name}</div>
                <div style="font-size: 9px; color: #999;">${period.start.substr(0,5)} - ${period.end.substr(0,5)}</div>
            </td>`;

            Object.keys(days).forEach(dayNum => {
                const entry = timetableGrid[periodId] ? timetableGrid[periodId][dayNum] : null;
                if (entry) {
                    html += `<td style="background: #F5F9FC; padding: 8px;">
                        <div style="font-weight: bold; color: #478FCA;"><i class="fa fa-book"></i> ${entry.subject_name}</div>
                        <div style="font-size: 10px; color: #666;"><i class="fa fa-user"></i> ${entry.teacher_name}</div>
                        ${entry.room_number ? '<div style="font-size: 9px; color: #f39c12;"><i class="fa fa-map-marker"></i> ' + entry.room_number + '</div>' : ''}
                    </td>`;
                } else {
                    html += '<td style="text-align: center; color: #ccc;">-</td>';
                }
            });
            html += '</tr>';
        });

        html += '</tbody></table>';
        html += '<div style="padding: 15px; background: #f8f9fa; border-top: 2px solid #ddd;">';
        html += '<strong>Report Generated:</strong> ' + new Date().toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'long',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
        html += '</div>';

        $('#timetable_display').html(html);
    }
</script>