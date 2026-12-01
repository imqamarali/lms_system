<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Human Resource</a>
                </li>
                <li class="active">Attendance</li>
            </ul>
        </div>
        <?php
        $selected_role = $filter['user_role'] ?? '';
        $selected_department = $filter['department_id'] ?? '';
        $date = $filter['date'] ?? date('Y-m-d');

        ?>
        <div class="page-content" style="padding: 0;">
            <div class="col-sm-16" style="padding: 0;">
                <div class="widget-header" style="padding: 0; display: flex;">
                    <form id="searchForm" style="display: contents;">
                        <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>">
                        <div class="widget-toolbar" style="padding: 8px 10px; width: 200px;">
                            <select class="chosen-select" data-placeholder="User Role" id="role" name="user_role"
                                required>
                                <option value="">User Roles</option>
                                <?php foreach ($roles as $role): ?>
                                <option value="<?= htmlspecialchars($role['id']) ?>"
                                    <?php echo ($role['id'] == $selected_role) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($role['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="widget-toolbar" style="padding: 8px 10px; width: 200px;">
                            <select class="chosen-select" data-placeholder="Department" id="department"
                                name="department_id">
                                <option value="">All Departments</option>
                                <?php foreach ($departments as $dept): ?>
                                <option value="<?= htmlspecialchars($dept['department_id']) ?>"
                                    <?php echo ($dept['department_id'] == $selected_department) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($dept['department_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="widget-toolbar" style="padding: 8px 10px; width: 200px;">
                            <input class="form-control" value="<?= $date ?>" id="attendance_date" name="attendance_date"
                                type="date" data-date-format="dd-mm-yyyy" required />
                        </div>

                        <div class="widget-toolbar" style="padding: 8px 10px; display:block">
                            <button type="button" id="searchBtn" class="ace-icon fa fa-search icon-on-right bigger-110"
                                style="cursor: pointer; background: transparent; border: none;"></button>
                        </div>
                    </form>

                </div>
            </div>



            <div class="modal-body" style="padding: 5px" id="attendanceContainer">
                <div class="well well-sm" id="bulkActionsPanel" style="margin-bottom: 2px;padding: 2px; display: none;">
                    <div class="row" style="height: 31px;">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Set attendance for all as &nbsp;</label>
                                <div class="radio radio-info radio-inline" style="margin-top: 0px;">
                                    <input type="radio" name="attendencetype" class="default_radio" value="radio_1"
                                        id="attendencetype1" onclick="setAttendanceForAll('present')">
                                    <label for="attendencetype1">
                                        Present
                                    </label>
                                </div>
                                <div class="radio radio-info radio-inline">
                                    <input type="radio" name="attendencetype" class="default_radio" value="radio_2"
                                        id="attendencetype2" onclick="setAttendanceForAll('late')">
                                    <label for="attendencetype2">
                                        Late
                                    </label>
                                </div>
                                <div class="radio radio-info radio-inline">
                                    <input type="radio" name="attendencetype" class="default_radio" value="radio_3"
                                        id="attendencetype3" onclick="setAttendanceForAll('absent')">
                                    <label for="attendencetype3">
                                        Absent
                                    </label>
                                </div>
                                <div class="radio radio-info radio-inline">
                                    <input type="radio" name="attendencetype" class="default_radio" value="radio_4"
                                        id="attendencetype4" onclick="setAttendanceForAll('half_day')">
                                    <label for="attendencetype4">
                                        Half Day
                                    </label>
                                </div>
                                <div class="radio radio-info radio-inline">
                                    <input type="radio" name="attendencetype" class="default_radio" value="radio_5"
                                        id="attendencetype5" onclick="setAttendanceForAll('holiday')">
                                    <label for="attendencetype5">
                                        Holiday
                                    </label>
                                </div>
                            </div>
                        </div>
                        <?php if ($can['can_edit'] == 1): ?>
                        <div class="col-md-4">
                            <div class="nav-search" id="nav-search">
                                <button type="button" class="btn btn-default btn-round btn-sm btn-white"
                                    id="saveAttendanceBtn" onclick="saveAttendance()">
                                    Save Attendance
                                </button>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="well well-sm" style="margin-bottom: 2px;padding: 2px;">
                </div>

                <div id="attendanceTableContainer">
                    <?php if (count($staff_list) > 0): ?>
                    <form action="index.php?r=humanresource/attendance" method="post" id="attendanceForm">
                        <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>">
                        <input type="hidden" name="date" id="form_date" value="<?= $date ?>" />
                        <input type="hidden" name="save_data" value="true">
                        <input type="hidden" name="user_role" id="form_user_role" value="<?= $selected_role ?>">
                        <input type="hidden" name="department_id" id="form_department_id"
                            value="<?= $selected_department ?>">
                        <table class="table table-bordered no_items">
                            <thead>
                                <tr role="row">
                                    <th width="3%">#</th>
                                    <th width="12%">Name</th>
                                    <th width="10%">Department</th>
                                    <th width="8%">Joining Date</th>
                                    <th width="25%">Attendance</th>
                                    <th width="8%">Check-In</th>
                                    <th width="8%">Check-Out</th>
                                    <th width="18%">Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $index = 1;
                                    foreach ($staff_list as $staff):
                                        $staff_id = $staff['staff_id'];
                                        $name = $staff['staff_name'];
                                        $department_name = $staff['department_name'] ?? 'N/A';
                                        $joining = $staff['doj'] ?? '';
                                        $type = $staff['attendance_type'] ?? 'present';
                                        $attendance_id = $staff['attendance_id'] ?? null;
                                        $check_in = $staff['check_in_time'] ?? '';
                                        $check_out = $staff['check_out_time'] ?? '';
                                        $comments = $staff['comments'] ?? '';
                                        $attendance_date = $staff['attendance_date'] ?? $date;
                                    ?>
                                <tr>
                                    <td class="center"><?= $index ?></td>
                                    <td>
                                        <a href="index.php?r=humanresource/staff_profile&id=<?= $staff_id ?>">
                                            <?= htmlspecialchars($name) ?>
                                        </a>
                                    </td>
                                    <td><?= htmlspecialchars($department_name) ?></td>
                                    <td><?= $joining ?></td>
                                    <td>
                                        <input type="hidden" name="staff_id<?= $index ?>" value="<?= $staff_id ?>">
                                        <input type="hidden" name="attendencetype<?= $index ?>"
                                            id="attendencetype<?= $index ?>" value="<?= $type ?>">
                                        <?php if ($attendance_id): ?>
                                        <input type="hidden" name="attendance_id<?= $index ?>"
                                            value="<?= $attendance_id ?>">
                                        <?php endif; ?>

                                        <?php
                                                $attendance_types = [
                                                    'present' => ['label' => 'Present', 'class' => 'btn-success'],
                                                    'absent' => ['label' => 'Absent', 'class' => 'btn-danger'],
                                                    'late' => ['label' => 'Late', 'class' => 'btn-warning'],
                                                    'half_day' => ['label' => 'Half Day', 'class' => 'btn-info'],
                                                    'holiday' => ['label' => 'Holiday', 'class' => 'btn-default']
                                                ];
                                                $current_type = $attendance_types[$type] ?? $attendance_types['present'];
                                                ?>
                                        <button type="button"
                                            class="btn btn-sm attendance-toggle <?= $current_type['class'] ?>"
                                            id="attendanceBtn<?= $index ?>" onclick="toggleAttendance(<?= $index ?>)"
                                            style="min-width: 100px; cursor: pointer;">
                                            <?= $current_type['label'] ?>
                                        </button>
                                    </td>
                                    <td>
                                        <input type="time" name="check_in_time<?= $index ?>"
                                            id="check_in_time<?= $index ?>" class="form-control time-input"
                                            style="height: 30px; width: 100%;" value="<?= $check_in ?>"
                                            placeholder="HH:MM" />
                                    </td>
                                    <td>
                                        <input type="time" name="check_out_time<?= $index ?>"
                                            id="check_out_time<?= $index ?>" class="form-control time-input"
                                            style="height: 30px; width: 100%;" value="<?= $check_out ?>"
                                            placeholder="HH:MM" />
                                    </td>
                                    <td>
                                        <input type="text" name="comments<?= $index ?>" id="commentsInput<?= $index ?>"
                                            class="form-control" style="height: 30px; width: 100%;"
                                            value="<?= htmlspecialchars($comments) ?>" placeholder="Enter remarks..." />
                                    </td>
                                </tr>
                                <?php $index++;
                                    endforeach; ?>
                                <input type="hidden" name="total" value="<?= ($index - 1) ?>" />
                            </tbody>
                        </table>
                    </form>
                    <?php else: ?>
                    <?php include('nothingfound.php'); ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Initialize attendance states on page load
    initializeAttendanceStates();

    // Handle search button click
    $('#searchBtn').on('click', function() {
        searchAttendance();
    });

    // Handle Enter key press in search fields
    $('#role, #department, #attendance_date').on('keypress', function(e) {
        if (e.which === 13) {
            e.preventDefault();
            searchAttendance();
        }
    });

    // Handle change events for auto-search (optional - can be removed if you want manual search only)
    // $('#role, #department, #attendance_date').on('change', function() {
    //     if ($('#role').val()) {
    //         searchAttendance();
    //     }
    // });

    // Prevent default form submission
    $('#attendanceForm').on('submit', function(e) {
        e.preventDefault();
        saveAttendance();
    });
});

// Initialize attendance states - disable time inputs for absent/holiday
function initializeAttendanceStates() {
    const tableRows = document.querySelectorAll('#attendanceTableContainer tbody tr');

    tableRows.forEach((row, index) => {
        const rowIndex = index + 1;
        const hiddenInput = document.getElementById('attendencetype' + rowIndex);
        const checkInInput = document.getElementById('check_in_time' + rowIndex);
        const checkOutInput = document.getElementById('check_out_time' + rowIndex);

        if (hiddenInput) {
            const currentValue = hiddenInput.value || 'present';

            // Disable time inputs if absent or holiday
            if (currentValue === 'absent' || currentValue === 'holiday') {
                if (checkInInput) {
                    checkInInput.value = '';
                    checkInInput.disabled = true;
                }
                if (checkOutInput) {
                    checkOutInput.value = '';
                    checkOutInput.disabled = true;
                }
            }
        }
    });
}

function searchAttendance() {
    const role = $('#role').val();
    const department = $('#department').val();
    const date = $('#attendance_date').val();

    if (!role) {
        alert('Please select a role');
        return;
    }

    if (!date) {
        alert('Please select a date');
        return;
    }

    // Show loading indicator
    const container = $('#attendanceContainer');
    container.html(
        '<div class="text-center" style="padding: 50px;"><i class="fa fa-spinner fa-spin fa-2x"></i><br><br>Loading attendance data...</div>'
    );

    // Prepare form data
    const formData = {
        _csrf: $('input[name="_csrf"]').val(),
        incoming: true,
        user_role: role,
        department_id: department || '',
        attendance_date: date,
        for: 'search'
    };

    // Make AJAX request
    $.ajax({
        url: 'index.php?r=humanresource/attendance',
        type: 'POST',
        data: formData,
        dataType: 'html',
        success: function(response) {
            // The response is the partial view which contains bulkActionsPanel and attendanceTableContainer
            container.html(response);

            // Show/hide bulk actions panel based on results
            const hasResults = $('#attendanceTableContainer tbody tr').length > 0;
            if (hasResults) {
                $('#bulkActionsPanel').show();
            } else {
                $('#bulkActionsPanel').hide();
            }

            // Initialize attendance states for newly loaded content
            initializeAttendanceStates();

            // Update form hidden fields
            $('#form_date').val(date);
            $('#form_user_role').val(role);
            $('#form_department_id').val(department || '');
        },
        error: function(xhr, status, error) {
            container.html(
                '<div class="alert alert-danger">Error loading attendance data. Please try again.</div>'
            );
            console.error('Error:', error);
        }
    });
}

// Attendance states in order: present -> absent -> late -> half_day -> holiday -> present
const attendanceStates = [{
        value: 'present',
        label: 'Present',
        class: 'btn-success'
    },
    {
        value: 'absent',
        label: 'Absent',
        class: 'btn-danger'
    },
    {
        value: 'late',
        label: 'Late',
        class: 'btn-warning'
    },
    {
        value: 'half_day',
        label: 'Half Day',
        class: 'btn-info'
    },
    {
        value: 'holiday',
        label: 'Holiday',
        class: 'btn-default'
    }
];

// Toggle attendance state for a single staff member
function toggleAttendance(index) {
    const hiddenInput = document.getElementById('attendencetype' + index);
    const button = document.getElementById('attendanceBtn' + index);
    const checkInInput = document.getElementById('check_in_time' + index);
    const checkOutInput = document.getElementById('check_out_time' + index);

    if (!hiddenInput || !button) return;

    // Get current state
    const currentValue = hiddenInput.value || 'present';
    const currentIndex = attendanceStates.findIndex(state => state.value === currentValue);

    // Get next state (cycle through)
    const nextIndex = (currentIndex + 1) % attendanceStates.length;
    const nextState = attendanceStates[nextIndex];

    // Update hidden input
    hiddenInput.value = nextState.value;

    // Update button appearance
    button.className = 'btn btn-sm attendance-toggle ' + nextState.class;
    button.textContent = nextState.label;

    // Clear and disable check-in/check-out times for absent or holiday
    if (nextState.value === 'absent' || nextState.value === 'holiday') {
        if (checkInInput) {
            checkInInput.value = '';
            checkInInput.disabled = true;
        }
        if (checkOutInput) {
            checkOutInput.value = '';
            checkOutInput.disabled = true;
        }
    } else {
        // Enable time inputs for other states
        if (checkInInput) checkInInput.disabled = false;
        if (checkOutInput) checkOutInput.disabled = false;
    }
}

// Set attendance for all staff members
function setAttendanceForAll(attendanceType) {
    // Show confirmation dialog
    const state = attendanceStates.find(s => s.value === attendanceType);
    const label = state ? state.label : attendanceType.replace('_', ' ');
    const confirmation = confirm(`Are you sure you want to set attendance for all staff as "${label}"?`);

    if (confirmation) {
        // Get all attendance buttons
        const tableRows = document.querySelectorAll('#attendanceTableContainer tbody tr');

        tableRows.forEach((row, index) => {
            const rowIndex = index + 1;
            const hiddenInput = document.getElementById('attendencetype' + rowIndex);
            const button = document.getElementById('attendanceBtn' + rowIndex);
            const checkInInput = document.getElementById('check_in_time' + rowIndex);
            const checkOutInput = document.getElementById('check_out_time' + rowIndex);

            if (hiddenInput && button) {
                // Find the target state
                const targetState = attendanceStates.find(s => s.value === attendanceType);
                if (targetState) {
                    // Update hidden input
                    hiddenInput.value = targetState.value;

                    // Update button appearance
                    button.className = 'btn btn-sm attendance-toggle ' + targetState.class;
                    button.textContent = targetState.label;

                    // Clear and disable check-in/check-out times for absent or holiday
                    if (attendanceType === 'absent' || attendanceType === 'holiday') {
                        if (checkInInput) {
                            checkInInput.value = '';
                            checkInInput.disabled = true;
                        }
                        if (checkOutInput) {
                            checkOutInput.value = '';
                            checkOutInput.disabled = true;
                        }
                    } else {
                        // Enable time inputs for other states
                        if (checkInInput) checkInInput.disabled = false;
                        if (checkOutInput) checkOutInput.disabled = false;
                    }
                }
            }
        });
    }
}

// Save attendance via AJAX with SweetAlert
function saveAttendance() {
    const form = document.getElementById('attendanceForm');
    if (!form) {
        if (typeof Swal !== 'undefined') {
            Swal.fire('Error', 'Attendance form not found', 'error');
        } else {
            alert('Attendance form not found');
        }
        return;
    }

    // Get total staff count
    const totalInput = form.querySelector('input[name="total"]');
    const total = totalInput ? parseInt(totalInput.value) : 0;

    if (total === 0) {
        if (typeof Swal !== 'undefined') {
            Swal.fire('Warning', 'No staff members to save attendance for', 'warning');
        } else {
            alert('No staff members to save attendance for');
        }
        return;
    }

    // Show confirmation dialog
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Save Attendance?',
            text: `Are you sure you want to save attendance for ${total} staff member(s)?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, Save it!',
            cancelButtonText: 'Cancel',
            showLoaderOnConfirm: true,
            preConfirm: () => {
                return submitAttendanceForm(form);
            },
            allowOutsideClick: () => !Swal.isLoading()
        }).then((result) => {
            if (result.isConfirmed && result.value) {
                if (result.value.success) {
                    Swal.fire({
                        title: 'Success!',
                        text: result.value.message || 'Attendance saved successfully!',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        // Optionally refresh the attendance data
                        // searchAttendance();
                    });
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: result.value.message || 'Failed to save attendance',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            }
        });
    } else {
        // Fallback to regular confirm if SweetAlert is not available
        if (confirm(`Are you sure you want to save attendance for ${total} staff member(s)?`)) {
            submitAttendanceForm(form).then((result) => {
                if (result.success) {
                    alert(result.message || 'Attendance saved successfully!');
                } else {
                    alert(result.message || 'Failed to save attendance');
                }
            });
        }
    }
}

// Submit attendance form via AJAX
function submitAttendanceForm(form) {
    return new Promise((resolve, reject) => {
        // Collect all form data
        const formData = new FormData(form);

        // Add AJAX header
        $.ajax({
            url: 'index.php?r=humanresource/attendance',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            success: function(response) {
                if (response && response.success) {
                    resolve({
                        success: true,
                        message: response.message || 'Attendance saved successfully!'
                    });
                } else {
                    resolve({
                        success: false,
                        message: response.message || response.error ||
                            'Failed to save attendance'
                    });
                }
            },
            error: function(xhr, status, error) {
                let errorMessage = 'An error occurred while saving attendance';

                // Try to parse error response
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                } else if (xhr.responseText) {
                    // If response is HTML, try to extract error
                    const $response = $(xhr.responseText);
                    const errorDiv = $response.find('.alert-danger, .error').first();
                    if (errorDiv.length) {
                        errorMessage = errorDiv.text().trim();
                    } else {
                        errorMessage = xhr.responseText.substring(0, 200);
                    }
                }

                resolve({
                    success: false,
                    message: errorMessage
                });
            }
        });
    });
}
</script>