<div class="main-content">
    <div class="main-content-inner">
        <div class="page-content" style="margin: 6px;padding: 0px 10px;">

            <form id="searchform"
                style="display: flex;flex-direction: row-reverse;flex-wrap: nowrap;justify-content: flex-end;margin-top: -14px;"
                onsubmit="return getOnlineClassesReport();">

                <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />
                <input type="hidden" name="for" value="search" />

                <!-- Export Button (Excel Export) -->
                <div class="widget-toolbar" style="padding: 8px 10px" id="export">
                    <button type="button" id="export_to_excel" data-rel="tooltip" title="Export Excel"
                        onclick="exportit()" class="fa fa-file icon-on-right bigger-110"
                        style="cursor: pointer; background: transparent; border: none;">
                    </button>
                </div>

                <!-- Search Button -->
                <div class="widget-toolbar" style="padding: 8px 10px">
                    <button type="submit" class="ace-icon fa fa-search icon-on-right bigger-110"
                        style="cursor: pointer; background: transparent; border: none;"></button>
                </div>

                <!-- Date To -->
                <div class="widget-toolbar" style="padding: 8px 10px;width: 12%;">
                    <input type="date" class="form-control" name="date_to" placeholder="Date To" />
                </div>

                <!-- Date From -->
                <div class="widget-toolbar" style="padding: 8px 10px;width: 12%;">
                    <input type="date" class="form-control" name="date_from" placeholder="Date From" />
                </div>

                <!-- Meeting Type -->
                <div class="widget-toolbar" style="padding: 8px 10px;width: 12%;">
                    <select class="chosen-select" data-placeholder="Meeting Type" name="meeting_type"
                        style="width:100%;">
                        <option value="">All Types</option>
                        <option value="single">Single</option>
                        <option value="daily">Daily</option>
                        <option value="weekly">Weekly</option>
                    </select>
                </div>

                <!-- Status -->
                <div class="widget-toolbar" style="padding: 8px 10px;width: 12%;">
                    <select class="chosen-select" data-placeholder="Status" name="meeting_status" style="width:100%;">
                        <option value="">All Status</option>
                        <option value="scheduled">Scheduled</option>
                        <option value="ongoing">Ongoing</option>
                        <option value="completed">Completed</option>
                        <option value="ended">Ended</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>

                <!-- Display Pages -->
                <div class="widget-toolbar" style="padding: 8px 10px;width: 10%;">
                    <input type="number" min="20" class="form-control" name="display_pages" value="20"
                        placeholder="Pages to Show?" />
                </div>

                <!-- Room Code -->
                <div class="widget-toolbar" style="padding: 8px 10px;width: 12%;">
                    <input type="text" class="form-control" name="room_code" placeholder="Room Code" />
                </div>

                <!-- Host Name -->
                <div class="widget-toolbar" style="padding: 8px 10px;width: 13%;">
                    <input type="text" class="form-control" name="host_name" placeholder="Host Name" />
                </div>

                <!-- Meeting Title -->
                <div class="widget-toolbar" style="padding: 8px 10px;width: 13%;">
                    <input type="text" class="form-control" name="meeting_title" placeholder="Meeting Title" />
                </div>
            </form>

            <div class="row">
                <input type="hidden" id="current_page" name="page" value="1" />

                <div class="col-xs-12" id="table">
                    <table class="table table-striped table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>Sr No</th>
                                <th>Meeting Title</th>
                                <th>Room Code</th>
                                <th>Schedule Date/Time</th>
                                <th>Duration</th>
                                <th>Host</th>
                                <th>Participants</th>
                                <th>Recordings</th>
                                <th>Status</th>
                                <th>Type</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="meetings_table_body">

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
$(document).ready(function() {
    // Load report on page load
    getOnlineClassesReport();
});

function getOnlineClassesReport() {
    event.preventDefault();
    var formData = $('#searchform').serialize();
    $('#meetings_table_body').html(
        '<tr><td style="text-align:center;" colspan="11"><div id="loader" style="text-align: center;"> <i class="ace-icon fa fa-spinner fa-spin blue" style="font-size: 35px"></i> </div></td></tr>'
    );

    // Add the current page to formData
    var page = $('#current_page').val() || 1;
    formData += '&page=' + page;

    // AJAX request
    $.ajax({
        url: 'index.php?r=reporting/onlineclasses_data',
        type: 'POST',
        data: formData,
        success: function(response) {
            $('#meetings_table_body').html(response);
        },
        error: function(xhr, status, error) {
            $('#meetings_table_body').html(`
                <tr><td colspan="11" style="text-align:center;">
                    <div align="center">
                        <br><br>
                        <img src="<?= Yii::$app->request->baseUrl . "/system_images/addnewitem.svg" ?>" width="150">
                        <br><br>
                        <span class="text-success bolds">
                            <i class="fa fa-arrow-left"></i> Search with different criteria.
                        </span>
                    </div>
                </td></tr>`);
        }
    });

    return false;
}

function loadPage(page) {
    $('#current_page').val(page);
    getOnlineClassesReport();
}

function exportit() {
    $('#export').html(
        '<div id="loader" style="text-align: center;"> <i class="ace-icon fa fa-spinner fa-spin blue" style="font-size: 20px"></i> </div>'
    );

    var data_type = 'data:application/vnd.ms-excel';
    var table_div = document.getElementById('table');
    var table_html = table_div.outerHTML.replace(/ /g, '%20');

    var a = document.createElement('a');
    a.href = data_type + ', ' + table_html;
    a.download = 'online_classes_report_' + Math.floor((Math.random() * 9999999) + 1000000) + '.xls';
    a.click();

    var button = `<button type="button" id="export_to_excel" data-rel="tooltip" onclick="exportit()" title="Export Excel" class="fa fa-file icon-on-right bigger-110"
                        style="cursor: pointer; background: transparent; border: none;">
                    </button>`;
    $('#export').html(button);
}

// View meeting details (POST request)
function viewMeetingDetails(meetingId) {
    var form = $('<form>', {
        'method': 'POST',
        'action': 'index.php?r=onlineclass/new_meeting'
    });

    form.append($('<input>', {
        'type': 'hidden',
        'name': '_csrf',
        'value': '<?= Yii::$app->request->csrfToken ?>'
    }));

    form.append($('<input>', {
        'type': 'hidden',
        'name': 'show_edit',
        'value': '1'
    }));

    form.append($('<input>', {
        'type': 'hidden',
        'name': 'id',
        'value': meetingId
    }));

    $('body').append(form);
    form.submit();
}

// View recordings (GET is allowed for this action)
function viewRecordings(meetingId) {
    window.location.href = 'index.php?r=onlineclass/recordings&meeting_id=' + meetingId;
}

// Join meeting (POST request)
function joinMeeting(meetingId) {
    var form = $('<form>', {
        'method': 'POST',
        'action': 'index.php?r=onlineclass/room'
    });

    form.append($('<input>', {
        'type': 'hidden',
        'name': '_csrf',
        'value': '<?= Yii::$app->request->csrfToken ?>'
    }));

    form.append($('<input>', {
        'type': 'hidden',
        'name': 'for',
        'value': 'joining'
    }));

    form.append($('<input>', {
        'type': 'hidden',
        'name': 'id',
        'value': meetingId
    }));

    $('body').append(form);
    form.submit();
}
</script>