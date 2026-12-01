<!-- Search and Filter Section for Interviews -->
<div class="widget-box" style="margin-bottom: 10px;">
    <div class="widget-header widget-header-flat widget-header-small">
        <h5 class="widget-title">
            <i class="ace-icon fa fa-search"></i>
            Search & Filter
        </h5>
        <div class="widget-toolbar">
            <a href="#" data-action="collapse">
                <i class="ace-icon fa fa-chevron-up"></i>
            </a>
        </div>
    </div>

    <div class="widget-body">
        <div class="widget-main">
            <form id="searchFilterForm" class="form-horizontal">
                <div class="row">
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label class="control-label">Search</label>
                            <input type="text" class="form-control" id="search_text" name="search_text"
                                placeholder="Search name, email, designation..." />
                        </div>
                    </div>

                    <div class="col-sm-2">
                        <div class="form-group">
                            <label class="control-label">Result</label>
                            <select class="form-control" id="result_filter" name="result_filter">
                                <option value="">All Results</option>
                                <option value="Pending">Pending</option>
                                <option value="Selected">Selected</option>
                                <option value="Rejected">Rejected</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-sm-2">
                        <div class="form-group">
                            <label class="control-label">Mode</label>
                            <select class="form-control" id="mode_filter" name="mode_filter">
                                <option value="">All Modes</option>
                                <option value="In-Person">In-Person</option>
                                <option value="Online">Online</option>
                                <option value="Phone">Phone</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-sm-2">
                        <div class="form-group">
                            <label class="control-label">Date From</label>
                            <input type="date" class="form-control" id="date_from" name="date_from" />
                        </div>
                    </div>

                    <div class="col-sm-2">
                        <div class="form-group">
                            <label class="control-label">Date To</label>
                            <input type="date" class="form-control" id="date_to" name="date_to" />
                        </div>
                    </div>

                    <div class="col-sm-1">
                        <div class="form-group">
                            <label class="control-label">&nbsp;</label>
                            <div>
                                <button type="button" class="btn btn-sm btn-primary btn-block" id="searchBtn"
                                    title="Search">
                                    <i class="ace-icon fa fa-search"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-warning btn-block" id="resetBtn"
                                    title="Reset" style="margin-top: 5px;">
                                    <i class="ace-icon fa fa-refresh"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Loading Overlay -->
<div id="loadingOverlay"
    style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999;">
    <div
        style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center; color: white;">
        <i class="ace-icon fa fa-spinner fa-spin fa-3x"></i>
        <h3 style="margin-top: 20px;">Loading...</h3>
    </div>
</div>

<script>
jQuery(document).ready(function($) {
    $('#searchBtn').on('click', function(e) {
        e.preventDefault();
        performInterviewSearch();
    });

    $('#resetBtn').on('click', function(e) {
        e.preventDefault();
        $('#searchFilterForm')[0].reset();
        performInterviewSearch();
    });

    $('#search_text').on('keypress', function(e) {
        if (e.which == 13) {
            e.preventDefault();
            performInterviewSearch();
        }
    });

    $('#result_filter, #mode_filter, #date_from, #date_to').on('change', function() {
        performInterviewSearch();
    });
});

function performInterviewSearch() {
    $('#loadingOverlay').fadeIn();

    $.ajax({
        url: 'index.php?r=recruitment/interviews',
        type: 'POST',
        data: {
            _csrf: '<?= Yii::$app->request->getCsrfToken() ?>',
            search_interviews: 1,
            search_text: $('#search_text').val(),
            result_filter: $('#result_filter').val(),
            mode_filter: $('#mode_filter').val(),
            date_from: $('#date_from').val(),
            date_to: $('#date_to').val()
        },
        dataType: 'json',
        success: function(response) {
            $('#loadingOverlay').fadeOut();
            if (response.success) {
                renderInterviewsTable(response.data);
            }
        },
        error: function() {
            $('#loadingOverlay').fadeOut();
        }
    });
}

function renderInterviewsTable(interviews) {
    var tbody = $('#interviewsTableBody');
    tbody.empty();

    if (interviews.length === 0) {
        tbody.append(
            '<tr class="odd"><td valign="top" colspan="10" class="dataTables_empty">' +
            '<div class="text-center" style="padding: 30px;">' +
            '<i class="ace-icon fa fa-folder-open-o fa-3x" style="color: #ccc;"></i>' +
            '<h4 style="color: #999; margin-top: 15px;">No Records Found</h4></div></td></tr>'
        );
        return;
    }

    interviews.forEach(function(interview) {
        var resultClass = interview.result == 'Selected' ? 'success' :
            (interview.result == 'Rejected' ? 'danger' : 'warning');

        var interviewDate = new Date(interview.interview_date).toLocaleDateString('en-GB');
        var interviewTime = formatTime(interview.interview_time);

        var row = '<tr>' +
            '<td>' + interview.interview_id + '</td>' +
            '<td>' + htmlEscape(interview.applicant_name) + '</td>' +
            '<td>' + htmlEscape(interview.designation || 'N/A') + '</td>' +
            '<td>' + interviewDate + '</td>' +
            '<td>' + interviewTime + '</td>' +
            '<td>' + htmlEscape(interview.interview_mode) + '</td>' +
            '<td>' + htmlEscape(interview.location || 'N/A') + '</td>' +
            '<td>' + (interview.overall_score || 'N/A') + '</td>' +
            '<td><span class="badge badge-' + resultClass + '">' + interview.result + '</span></td>' +
            '<td><div class="hidden-sm hidden-xs action-buttons">' +
            '<a class="blue" href="javascript:void(0)" onclick="viewInterview(' + interview.interview_id +
            ')">' +
            '<i class="ace-icon fa fa-eye bigger-130"></i></a> ' +
            '<a class="green" href="javascript:void(0)" onclick=\'editInterview(' + JSON.stringify(interview) +
            ')\'>' +
            '<i class="ace-icon fa fa-pencil bigger-130"></i></a> ' +
            '<a class="red" href="javascript:void(0)" onclick="deleteInterview(' + interview.interview_id +
            ')">' +
            '<i class="ace-icon fa fa-trash-o bigger-130"></i></a></div></td></tr>';
        tbody.append(row);
    });
}

function formatTime(timeStr) {
    if (!timeStr) return 'N/A';
    var parts = timeStr.split(':');
    var hours = parseInt(parts[0]);
    var minutes = parts[1];
    var ampm = hours >= 12 ? 'PM' : 'AM';
    hours = hours % 12 || 12;
    return hours + ':' + minutes + ' ' + ampm;
}

function htmlEscape(str) {
    if (!str) return '';
    return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
}
</script>