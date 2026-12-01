<div class="page-content">

    <div class="breadcrumbs ace-save-state" id="breadcrumbs">
        <ul class="breadcrumb">
            <li><i class="ace-icon fa fa-home home-icon"></i> <a href="index.php">Calendar</a></li>
            <li class="active">Scheduled Meetings</li>
        </ul>
    </div>


    <div class="row">
        <div class="col-xs-12">
            <!-- PAGE CONTENT BEGINS -->
            <div class="row">
                <div class="col-sm-9">
                    <div class="space"></div>

                    <div id="calendar"></div>
                </div>

                <div class="col-sm-3">
                    <div class="widget-box transparent">
                        <div class="widget-header">
                            <h4><i class="ace-icon fa fa-calendar"></i> My Scheduled Meetings</h4>
                        </div>

                        <div class="widget-body">
                            <div class="widget-main no-padding">
                                <div id="user-meetings-list">
                                    <div class="text-center" style="padding: 20px;">
                                        <i class="ace-icon fa fa-spinner fa-spin fa-2x"></i>
                                        <p>Loading your meetings...</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PAGE CONTENT ENDS -->
        </div><!-- /.col -->
    </div><!-- /.row -->
</div><!-- /.page-content -->

<!-- Event Details Modal -->
<div id="eventModal" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Meeting Details</h4>
            </div>
            <div class="modal-body">
                <h4 id="eventTitle"></h4>
                <p><strong>Host:</strong> <span id="eventHost"></span></p>
                <p><strong>Start:</strong> <span id="eventStart"></span></p>
                <p><strong>End:</strong> <span id="eventEnd"></span></p>
                <p><strong>Status:</strong> <span id="eventStatus" class="label"></span></p>
                <p id="eventRecurrenceInfo" style="display: none;"><strong>Recurrence:</strong> <span
                        id="eventRecurrence"></span></p>
                <p><strong>Room Code:</strong> <span id="eventRoomCode"></span></p>
                <p><strong>Description:</strong></p>
                <p id="eventDescription"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-default" data-dismiss="modal">Close</button>
                <button type="button" id="joinMeetingBtn" class="btn btn-sm btn-primary">
                    <i class="ace-icon fa fa-video-camera"></i> Join Meeting
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Calendar Styles -->
<style>
.meeting-item:hover {
    background-color: #f8f9fa !important;
    border-color: #007bff !important;
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    transition: all 0.2s ease;
}

.meeting-date-group h5 {
    font-size: 13px;
    font-weight: 600;
}

.fc-event {
    border-radius: 4px !important;
    border: none !important;
    font-size: 12px !important;
}

.fc-event .fc-title {
    font-weight: 600 !important;
    line-height: 1.2 !important;
}

.fc-event .fc-time {
    font-weight: 500 !important;
}

#user-meetings-list {
    max-height: 600px;
    overflow-y: auto;
}

#user-meetings-list::-webkit-scrollbar {
    width: 6px;
}

#user-meetings-list::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 3px;
}

#user-meetings-list::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 3px;
}

#user-meetings-list::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}

.label-purple {
    background-color: #9b59b6 !important;
}

.meeting-item .btn-success {
    font-weight: 600;
    text-transform: uppercase;
    font-size: 11px;
    padding: 6px 12px;
}

.meeting-item .btn-success:hover {
    background-color: #218838 !important;
    transform: scale(1.02);
}

.pagination-controls .btn-group .btn {
    margin: 0 1px;
}

.pagination-controls .btn-group .btn:hover:not([disabled]) {
    background-color: #428bca;
    color: white;
    border-color: #428bca;
}

.pagination-controls .btn-primary {
    background-color: #428bca !important;
    border-color: #428bca !important;
}

.bootbox-error .modal-header {
    background-color: #d9534f;
    color: white;
}
</style>

<!-- Calendar Scripts -->
<script src="assets/js/jquery-ui.custom.min.js"></script>
<script src="assets/js/jquery.ui.touch-punch.min.js"></script>
<script src="assets/js/moment.min.js"></script>
<script src="assets/js/fullcalendar.min.js"></script>
<script src="assets/js/bootbox.js"></script>

<script type="text/javascript">
jQuery(function($) {
    var calendar;
    var userMeetings = {};

    // Load user meetings for the sidebar
    function loadUserMeetings() {
        $.ajax({
            url: '<?= \yii\helpers\Url::to(['calendar/getusermeetings']) ?>',
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                userMeetings = data;
                displayUserMeetings(data);
            },
            error: function(xhr, status, error) {
                console.error('Error loading user meetings:', error);
                $('#user-meetings-list').html(
                    '<div class="text-center" style="padding: 20px;"><i class="ace-icon fa fa-exclamation-triangle fa-2x text-warning"></i><p>Error loading meetings</p></div>'
                );
            }
        });
    }

    // Pagination variables
    var currentPage = 1;
    var itemsPerPage = 10;
    var allMeetingsData = {};

    // Display user meetings in the sidebar
    function displayUserMeetings(meetings) {
        allMeetingsData = meetings;
        renderMeetingsPage(currentPage);
    }

    // Render meetings for specific page
    function renderMeetingsPage(page) {
        var html = '';

        if (Object.keys(allMeetingsData).length === 0) {
            html =
                '<div class="text-center" style="padding: 20px;"><i class="ace-icon fa fa-calendar fa-2x text-muted"></i><p>No meetings scheduled</p></div>';
            $('#user-meetings-list').html(html);
            return;
        }

        // Flatten all meetings into a single array
        var allMeetings = [];
        Object.keys(allMeetingsData).sort().forEach(function(date) {
            allMeetingsData[date].forEach(function(meeting) {
                meeting.meeting_date_display = date;
                allMeetings.push(meeting);
            });
        });

        // Calculate pagination
        var totalMeetings = allMeetings.length;
        var totalPages = Math.ceil(totalMeetings / itemsPerPage);
        var startIndex = (page - 1) * itemsPerPage;
        var endIndex = Math.min(startIndex + itemsPerPage, totalMeetings);
        var pageMeetings = allMeetings.slice(startIndex, endIndex);

        // Group page meetings by date
        var groupedPageMeetings = {};
        pageMeetings.forEach(function(meeting) {
            var date = meeting.meeting_date_display;
            if (!groupedPageMeetings[date]) {
                groupedPageMeetings[date] = [];
            }
            groupedPageMeetings[date].push(meeting);
        });

        if (Object.keys(groupedPageMeetings).length === 0) {
            html =
                '<div class="text-center" style="padding: 20px;"><i class="ace-icon fa fa-calendar fa-2x text-muted"></i><p>No meetings on this page</p></div>';
        } else {
            // Sort dates for this page
            var sortedDates = Object.keys(groupedPageMeetings).sort();

            sortedDates.forEach(function(date) {
                var dateObj = new Date(date);
                var formattedDate = dateObj.toLocaleDateString('en-US', {
                    weekday: 'short',
                    month: 'short',
                    day: 'numeric'
                });

                html += '<div class="meeting-date-group" style="margin-bottom: 15px;">';
                html +=
                    '<h5 class="text-primary" style="margin: 10px 0 5px 0; padding: 5px 10px; background: #f5f5f5; border-left: 3px solid #428bca;">';
                html += '<i class="ace-icon fa fa-calendar-o"></i> ' + formattedDate;
                html += '</h5>';

                groupedPageMeetings[date].forEach(function(meeting) {
                    var statusClass = meeting.status === 'ongoing' ? 'label-success' :
                        'label-warning';
                    var roleClass = meeting.user_role === 'host' ? 'label-info' :
                        'label-default';
                    var timeStr = moment(meeting.start_datetime).format('h:mm A');

                    // Calculate time until meeting starts
                    var now = moment();
                    var startTime = moment(meeting.start_datetime);
                    var endTime = moment(meeting.end_datetime);
                    var minutesUntilStart = startTime.diff(now, 'minutes');
                    var timeInfo = '';
                    var canJoin = false;

                    if (now.isAfter(endTime)) {
                        timeInfo = '<span class="text-muted">Ended</span>';
                    } else if (now.isBetween(startTime, endTime)) {
                        timeInfo = '<span class="text-success"><strong>Ongoing</strong></span>';
                        canJoin = true; // Only show Join button when meeting is ongoing
                    } else if (minutesUntilStart <= 5 && minutesUntilStart > 0) {
                        timeInfo = '<span class="text-warning"><strong>Starts in ' +
                            minutesUntilStart + ' min</strong></span>';
                        // canJoin = false; // Don't show Join button before start time
                    } else if (minutesUntilStart > 5) {
                        var duration = moment.duration(startTime.diff(now));
                        var days = Math.floor(duration.asDays());
                        var hours = duration.hours();
                        var minutes = duration.minutes();

                        if (days > 0) {
                            timeInfo = 'Starts in ' + days + 'd ' + hours + 'h';
                        } else if (hours > 0) {
                            timeInfo = 'Starts in ' + hours + 'h ' + minutes + 'm';
                        } else {
                            timeInfo = 'Starts in ' + minutes + ' min';
                        }
                    }

                    html +=
                        '<div class="meeting-item" style="padding: 8px 10px; margin: 5px 0; border: 1px solid #ddd; border-radius: 4px; background: #fff; cursor: pointer;" data-meeting-id="' +
                        meeting.id + '" data-start="' + meeting.start_datetime +
                        '" data-end="' + meeting.end_datetime + '">';
                    html += '<div style="font-weight: bold; color: #333;">' + meeting.title;

                    // Add daily indicator
                    if (meeting.is_recurring && meeting.meeting_type === 'daily') {
                        html +=
                            ' <span class="label label-purple" style="font-size: 10px;">Daily</span>';
                    }
                    html += '</div>';

                    html += '<div style="font-size: 12px; color: #666; margin: 2px 0;">';
                    html += '<i class="ace-icon fa fa-clock-o"></i> ' + timeStr;
                    html += ' | <span class="label ' + statusClass + '">' + meeting.status +
                        '</span>';
                    html += ' | <span class="label ' + roleClass + '">' + meeting.user_role +
                        '</span>';
                    html += '</div>';

                    // Show recurring end date for daily meetings
                    if (meeting.is_recurring && meeting.meeting_type === 'daily' && meeting
                        .recurrence_end) {
                        html += '<div style="font-size: 11px; color: #888; margin: 2px 0;">';
                        html += '<i class="ace-icon fa fa-repeat"></i> Ends: ' + moment(meeting
                            .recurrence_end).format('MMM DD, YYYY');
                        html += '</div>';
                    }

                    html += '<div style="font-size: 11px; color: #888;">Host: ' + meeting
                        .host_name + '</div>';

                    // Time info
                    if (timeInfo) {
                        html += '<div style="font-size: 11px; margin-top: 3px;">' + timeInfo +
                            '</div>';
                    }

                    // Join button (only during meeting time)
                    if (canJoin) {
                        html += '<div style="margin-top: 5px;">';
                        html += '<button onclick="joinMeeting(\'' + meeting.id + '\', \'' +
                            meeting.meeting_type + '\', \'' + meeting.end_datetime +
                            '\')" class="btn btn-xs btn-success join-meeting-btn" style="width: 100%;">';
                        html += '<i class="ace-icon fa fa-video-camera"></i> Join Meeting';
                        html += '</button>';
                        html += '</div>';
                    }

                    html += '</div>';
                });

                html += '</div>';
            });
        }

        // Add pagination controls
        if (totalPages > 1) {
            html +=
                '<div class="pagination-controls" style="text-align: center; padding: 15px 10px; border-top: 1px solid #ddd; margin-top: 10px;">';
            html += '<div style="margin-bottom: 5px; color: #666; font-size: 11px;">Page ' + page + ' of ' +
                totalPages + ' (' + totalMeetings + ' meetings)</div>';
            html += '<div class="btn-group btn-group-xs">';

            // Previous button
            if (page > 1) {
                html += '<button onclick="changePage(' + (page - 1) +
                    ')" class="btn btn-default"><i class="ace-icon fa fa-chevron-left"></i> Previous</button>';
            } else {
                html +=
                    '<button class="btn btn-default" disabled><i class="ace-icon fa fa-chevron-left"></i> Previous</button>';
            }

            // Page numbers
            var startPage = Math.max(1, page - 2);
            var endPage = Math.min(totalPages, page + 2);

            if (startPage > 1) {
                html += '<button onclick="changePage(1)" class="btn btn-default">1</button>';
                if (startPage > 2) {
                    html += '<button class="btn btn-default" disabled>...</button>';
                }
            }

            for (var i = startPage; i <= endPage; i++) {
                if (i === page) {
                    html += '<button class="btn btn-primary">' + i + '</button>';
                } else {
                    html += '<button onclick="changePage(' + i + ')" class="btn btn-default">' + i +
                        '</button>';
                }
            }

            if (endPage < totalPages) {
                if (endPage < totalPages - 1) {
                    html += '<button class="btn btn-default" disabled>...</button>';
                }
                html += '<button onclick="changePage(' + totalPages + ')" class="btn btn-default">' +
                    totalPages + '</button>';
            }

            // Next button
            if (page < totalPages) {
                html += '<button onclick="changePage(' + (page + 1) +
                    ')" class="btn btn-default">Next <i class="ace-icon fa fa-chevron-right"></i></button>';
            } else {
                html +=
                    '<button class="btn btn-default" disabled>Next <i class="ace-icon fa fa-chevron-right"></i></button>';
            }

            html += '</div>';
            html += '</div>';
        }

        $('#user-meetings-list').html(html);

        // Add click handlers for meeting items (excluding button clicks)
        $('.meeting-item').click(function(e) {
            // Don't trigger if clicking the join button
            if ($(e.target).closest('a').length > 0) {
                return;
            }

            var meetingId = $(this).data('meeting-id');
            var meetingStart = $(this).data('start');

            // Find and trigger the calendar event click
            var events = calendar.fullCalendar('clientEvents', function(calEvent) {
                return calEvent.id == meetingId;
            });

            if (events.length > 0) {
                // For recurring meetings, find the closest occurrence
                var targetEvent = events[0];
                var clickedDate = moment(meetingStart);

                if (events.length > 1) {
                    // Multiple occurrences, find closest
                    targetEvent = events.reduce(function(closest, event) {
                        var eventDate = moment(event.start);
                        var closestDate = moment(closest.start);
                        return Math.abs(eventDate.diff(clickedDate)) < Math.abs(closestDate
                            .diff(clickedDate)) ? event : closest;
                    });
                }

                calendar.fullCalendar('gotoDate', targetEvent.start);
            }
        });

        // Update times every minute (keep current page)
        setTimeout(function() {
            loadUserMeetings();
        }, 60000);
    }

    // Change page function
    function changePage(page) {
        currentPage = page;
        renderMeetingsPage(currentPage);
    }

    // Join meeting with validation
    function joinMeeting(meetingId, meetingType, endDateTime) {
        var now = moment();
        var endTime = moment(endDateTime);
        alert(meetingType + ' ' + now.isAfter(endTime));

        // Check if meeting has ended (for single meetings)
        if (meetingType === 'single' && now.isAfter(endTime)) {
            bootbox.alert({
                message: '<i class="ace-icon fa fa-exclamation-triangle red"></i> This meeting has already ended. You cannot join an ended meeting.',
                title: 'Meeting Ended',
                className: 'bootbox-error'
            });
            return false;
        }

        // If meeting is ongoing, redirect to room
        window.location.href = '<?= \yii\helpers\Url::to(['onlineclass/room']) ?>?id=' + meetingId;
    }

    /* Initialize the calendar */
    calendar = $('#calendar').fullCalendar({
        buttonHtml: {
            prev: '<i class="ace-icon fa fa-chevron-left"></i>',
            next: '<i class="ace-icon fa fa-chevron-right"></i>'
        },

        header: {
            left: 'prev,next today',
            center: 'title',
            right: 'month,agendaWeek,agendaDay'
        },

        events: function(start, end, timezone, callback) {
            $.ajax({
                url: '<?= \yii\helpers\Url::to(['calendar/getevents']) ?>',
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    callback(data);
                },
                error: function(xhr, status, error) {
                    console.error('Error loading calendar events:', error);
                    callback([]);
                }
            });
        },

        editable: false,
        droppable: false,
        selectable: false,
        selectHelper: true,

        eventClick: function(calEvent, jsEvent, view) {
            // Populate modal with event details
            var titleText = calEvent.title;
            if (calEvent.meeting_type === 'daily') {
                titleText = titleText.replace(' (Daily)', '');
            }
            $('#eventTitle').text(titleText);
            $('#eventHost').text(calEvent.host_name || 'N/A');
            $('#eventStart').text(moment(calEvent.start).format('MMMM Do YYYY, h:mm:ss a'));
            $('#eventEnd').text(moment(calEvent.end).format('MMMM Do YYYY, h:mm:ss a'));
            $('#eventDescription').text(calEvent.description || 'No description');
            $('#eventRoomCode').text(calEvent.room_code || 'N/A');

            // Show recurrence info for daily meetings
            if (calEvent.meeting_type === 'daily' && calEvent.recurrence_end) {
                $('#eventRecurrence').html('Daily until ' + moment(calEvent.recurrence_end).format(
                    'MMMM Do, YYYY'));
                $('#eventRecurrenceInfo').show();
            } else {
                $('#eventRecurrenceInfo').hide();
            }

            // Set status with appropriate label color
            var statusLabel = $('#eventStatus');
            statusLabel.removeClass('label-success label-warning label-info label-danger');

            if (calEvent.status === 'ongoing') {
                statusLabel.addClass('label-success').text('Ongoing');
            } else if (calEvent.status === 'scheduled') {
                statusLabel.addClass('label-warning').text('Scheduled');
            } else {
                statusLabel.addClass('label-info').text(calEvent.status);
            }

            // Calculate if user can join (only during meeting time)
            var now = moment();
            var startTime = moment(calEvent.start);
            var endTime = moment(calEvent.end);
            var canJoin = false;

            // Only allow joining when meeting has started and not ended
            if (now.isBetween(startTime, endTime)) {
                canJoin = true;
            }

            // Set join meeting button with validation
            var joinBtn = $('#joinMeetingBtn');
            joinBtn.off('click').on('click', function(e) {
                e.preventDefault();
                joinMeeting(calEvent.id, calEvent.meeting_type, calEvent.end);
            });

            if (canJoin && !now.isAfter(endTime)) {
                joinBtn.show();
            } else {
                joinBtn.hide();
            }

            // Show modal
            $('#eventModal').modal('show');
        },

        eventRender: function(event, element) {
            // Add role indicator
            var roleText = event.user_role === 'host' ? ' (Host)' : ' (Member)';
            element.find('.fc-title').append('<br/><small>' + event.host_name + roleText +
                '</small>');

            // Add data attribute for easy selection
            element.attr('data-event-id', event.id);
        },

        viewRender: function(view, element) {
            // Reload user meetings when view changes
            loadUserMeetings();
        }
    });

    // Load user meetings on page load
    loadUserMeetings();
});
</script>