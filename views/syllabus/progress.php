<?php

use yii\helpers\Html;
?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Home</a>
                </li>
                <li><a href="index.php?r=syllabus/dashboard">Syllabus</a></li>
                <li class="active">Progress Tracking</li>
            </ul>
        </div>

        <div class="page-content">
            <form id="myForm">
                <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />
                <fieldset>
                    <div class="row" style="display: flex; align-items: center;">
                        <div class="col-sm-3">
                            <label>Search</label>
                            <input type="text" class="form-control" name="search" id="search_input"
                                placeholder="Search topics..."
                                value="<?= htmlspecialchars($filters['search'] ?? '') ?>" />
                        </div>
                        <div class="col-sm-2">
                            <label>Class</label>
                            <select class="chosen-select" data-placeholder="Class" name="class" id="class_select"
                                onchange="handleClassChange(this.value)">
                                <option value="">Select Class</option>
                                <?php foreach ($classes as $classItem): ?>
                                <option value="<?= htmlspecialchars($classItem['id']) ?>"
                                    <?= (!is_array($filters['class']) && ($filters['class'] ?? '') == $classItem['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($classItem['class_name']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-sm-2">
                            <label>Subject</label>
                            <select class="form-control" data-placeholder="Subject" name="subject" id="subject_select">
                                <option value="">Select Subject</option>
                            </select>
                        </div>
                        <div class="col-sm-2">
                            <label>Status</label>
                            <select class="chosen-select" data-placeholder="Status" name="status" id="status_select">
                                <option value="">All Status</option>
                                <option value="not_started"
                                    <?= ($filters['status'] ?? '') == 'not_started' ? 'selected' : '' ?>>Not Started
                                </option>
                                <option value="in_progress"
                                    <?= ($filters['status'] ?? '') == 'in_progress' ? 'selected' : '' ?>>In Progress
                                </option>
                                <option value="completed"
                                    <?= ($filters['status'] ?? '') == 'completed' ? 'selected' : '' ?>>Completed
                                </option>
                                <option value="postponed"
                                    <?= ($filters['status'] ?? '') == 'postponed' ? 'selected' : '' ?>>Postponed
                                </option>
                            </select>
                        </div>
                        <div class="col-sm-1" style="display:flex;flex-direction: column;">
                            <label style="color: transparent">Search</label>
                            <button type="button" class="btn btn-purple btn-sm" onclick="performSearch();">
                                <span class="ace-icon fa fa-search icon-on-right bigger-110"></span>
                                Search
                            </button>
                        </div>
                        <div class="col-sm-1" style="display:flex;flex-direction: column;">
                            <label style="color: transparent">Reset</label>
                            <button type="button" class="btn btn-default btn-sm" onclick="resetFilters();">
                                <span class="ace-icon fa fa-refresh icon-on-right bigger-110"></span>
                                Reset
                            </button>
                        </div>
                    </div>
                </fieldset>
            </form>
            <div class="hr hr-18 dotted hr-double"></div>

            <div class="row">
                <div class="col-xs-12">
                    <div style="position: relative;">
                        <div id="table-spinner"
                            style="display: none; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(255, 255, 255, 0.8); z-index: 10; text-align: center; padding-top: 150px;">
                            <i class="ace-icon fa fa-spinner fa-spin blue" style="font-size: 48px;"></i>
                        </div>

                        <table id="dynamic-table" class="table table-striped table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>Sr No</th>
                                    <th>Topic</th>
                                    <th>Class/Section</th>
                                    <th>Subject</th>
                                    <th>Scheduled Date</th>
                                    <th>Actual Date</th>
                                    <th>Status</th>
                                    <th>Completion %</th>
                                    <th>Attendance</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="progress_body">
                                <?php include('_progress_table.php'); ?>
                            </tbody>
                        </table>
                    </div>

                    <div id="pagination-container" class="pagination-container text-center mt-3"
                        style="margin-top: 20px;">
                        <div class="pagination-info" style="margin-bottom: 10px; color: #666; font-size: 13px;">
                            Showing <span id="showing-from"><?= $totalCount > 0 ? (($page - 1) * 20) + 1 : 0 ?></span> -
                            <span id="showing-to"><?= min($page * 20, $totalCount) ?></span> of
                            <span id="total-items"><?= $totalCount ?></span> lessons
                        </div>
                        <ul class="pagination" id="pagination" style="margin: 0; justify-content: center;"></ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let currentPage = <?= $page ?>;
let totalPages = <?= $totalPages ?>;
let totalCount = <?= $totalCount ?>;
let searchTimeout;

$(document).ready(function() {
    updatePagination();
    // Remove auto-search - only search on button click
    // $('#search_input').on('input', function() {
    //     clearTimeout(searchTimeout);
    //     searchTimeout = setTimeout(function() {
    //         currentPage = 1;
    //         performSearch();
    //     }, 500);
    // });
    // $('#subject_select, #status_select').on('change', function() {
    //     currentPage = 1;
    //     performSearch();
    // });
    if (typeof $('.chosen-select').chosen !== 'undefined') {
        $('.chosen-select').chosen({
            allow_single_deselect: true,
            width: '100%'
        });
    }

    // Load subjects if class is pre-selected
    const selectedClassId = $('#class_select').val();
    if (selectedClassId && selectedClassId !== '') {
        const selectedSubjectId =
            '<?= (!is_array($filters['subject']) && isset($filters['subject']) && $filters['subject'] !== '') ? $filters['subject'] : '' ?>';
        loadSubjectsByClass(selectedClassId, selectedSubjectId);
    }
});

function performSearch() {
    showSpinner();
    const params = {
        search: $('#search_input').val(),
        class: $('#class_select').val(),
        subject: $('#subject_select').val(),
        status: $('#status_select').val(),
        page: currentPage,
        ajax: '1'
    };
    $.ajax({
        url: 'index.php?r=syllabus/progress',
        type: 'GET',
        data: params,
        dataType: 'json',
        success: function(response) {
            if (response.success && response.tableBody) {
                $('#progress_body').html(response.tableBody);
                if (response.pagination) {
                    currentPage = response.pagination.currentPage;
                    totalPages = response.pagination.totalPages;
                    totalCount = response.pagination.totalCount;
                    $('#showing-from').text(response.pagination.showingFrom);
                    $('#showing-to').text(response.pagination.showingTo);
                    $('#total-items').text(response.pagination.totalCount);
                }
                updatePagination();
            }
            hideSpinner();
        },
        error: function() {
            hideSpinner();
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Failed to load progress data'
            });
        }
    });
}

function resetFilters() {
    $('#search_input').val('');
    $('#class_select').val('').trigger('chosen:updated');
    $('#subject_select').val('').trigger('chosen:updated');
    $('#status_select').val('').trigger('chosen:updated');
    currentPage = 1;
    performSearch();
}

function updatePagination() {
    const pagination = $('#pagination');
    pagination.empty();
    const showingFrom = totalCount > 0 ? ((currentPage - 1) * 20) + 1 : 0;
    const showingTo = Math.min(currentPage * 20, totalCount);
    $('#showing-from').text(showingFrom);
    $('#showing-to').text(showingTo);
    $('#total-items').text(totalCount);
    if (totalPages <= 1) {
        pagination.hide();
        return;
    }
    pagination.show();
    const prevDisabled = currentPage === 1 ? 'disabled' : '';
    pagination.append(
        `<li class="${prevDisabled}"><a href="javascript:void(0)" onclick="goToPage(${currentPage - 1})" style="border-radius: 20px; margin: 0 2px;"><i class="fa fa-chevron-left"></i></a></li>`
    );
    const maxVisible = 5;
    let startPage = Math.max(1, currentPage - Math.floor(maxVisible / 2));
    let endPage = Math.min(totalPages, startPage + maxVisible - 1);
    if (endPage - startPage < maxVisible - 1) {
        startPage = Math.max(1, endPage - maxVisible + 1);
    }
    if (startPage > 1) {
        pagination.append(
            `<li><a href="javascript:void(0)" onclick="goToPage(1)" style="border-radius: 20px; margin: 0 2px;">1</a></li>${startPage > 2 ? '<li class="disabled"><span>...</span></li>' : ''}`
        );
    }
    for (let i = startPage; i <= endPage; i++) {
        const active = i === currentPage ? 'active' : '';
        pagination.append(
            `<li class="${active}"><a href="javascript:void(0)" onclick="goToPage(${i})" style="border-radius: 20px; margin: 0 2px;">${i}</a></li>`
        );
    }
    if (endPage < totalPages) {
        pagination.append(
            `${endPage < totalPages - 1 ? '<li class="disabled"><span>...</span></li>' : ''}<li><a href="javascript:void(0)" onclick="goToPage(${totalPages})" style="border-radius: 20px; margin: 0 2px;">${totalPages}</a></li>`
        );
    }
    const nextDisabled = currentPage === totalPages ? 'disabled' : '';
    pagination.append(
        `<li class="${nextDisabled}"><a href="javascript:void(0)" onclick="goToPage(${currentPage + 1})" style="border-radius: 20px; margin: 0 2px;"><i class="fa fa-chevron-right"></i></a></li>`
    );
}

function goToPage(page) {
    if (page >= 1 && page <= totalPages) {
        currentPage = page;
        performSearch();
        $('html, body').animate({
            scrollTop: $('.table').offset().top - 100
        }, 300);
    }
}

function showSpinner() {
    $('#table-spinner').show();
}

function hideSpinner() {
    $('#table-spinner').hide();
}

function updateProgress(lessonId, lessonData) {
    const currentStatus = lessonData.completion_status || 'not_started';
    const currentPercentage = lessonData.completion_percentage || 0;
    const currentActualDate = lessonData.actual_date || '';
    const currentStudentsPresent = lessonData.students_present || '';
    const currentStudentsTotal = lessonData.students_total || '';
    const currentFeedback = lessonData.feedback || '';
    const currentChallenges = lessonData.challenges_faced || '';

    Swal.fire({
        title: 'Update Progress',
        html: `
                <div style="text-align: left;">
                    <div class="form-group">
                        <label>Completion Status <span class="red">*</span></label>
                        <select id="completion_status" class="form-control" required>
                            <option value="not_started" ${currentStatus === 'not_started' ? 'selected' : ''}>Not Started</option>
                            <option value="in_progress" ${currentStatus === 'in_progress' ? 'selected' : ''}>In Progress</option>
                            <option value="completed" ${currentStatus === 'completed' ? 'selected' : ''}>Completed</option>
                            <option value="postponed" ${currentStatus === 'postponed' ? 'selected' : ''}>Postponed</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Completion Percentage (%)</label>
                        <input type="number" id="completion_percentage" class="form-control" min="0" max="100" 
                               value="${currentPercentage}" placeholder="0-100">
                    </div>
                    <div class="form-group">
                        <label>Actual Date</label>
                        <input type="date" id="actual_date" class="form-control" value="${currentActualDate ? currentActualDate.split(' ')[0] : ''}">
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Students Present</label>
                                <input type="number" id="students_present" class="form-control" 
                                       value="${currentStudentsPresent}" placeholder="Number of students">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Total Students</label>
                                <input type="number" id="students_total" class="form-control" 
                                       value="${currentStudentsTotal}" placeholder="Total students">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Feedback</label>
                        <textarea id="feedback" class="form-control" rows="3" 
                                  placeholder="Notes about the lesson delivery...">${currentFeedback}</textarea>
                    </div>
                    <div class="form-group">
                        <label>Challenges Faced</label>
                        <textarea id="challenges_faced" class="form-control" rows="2" 
                                  placeholder="Any challenges or issues encountered...">${currentChallenges}</textarea>
                    </div>
                </div>
            `,
        width: '600px',
        showCancelButton: true,
        confirmButtonText: 'Save Progress',
        confirmButtonColor: '#28a745',
        preConfirm: () => {
            return {
                completion_status: document.getElementById('completion_status').value,
                completion_percentage: document.getElementById('completion_percentage').value || 0,
                actual_date: document.getElementById('actual_date').value,
                students_present: document.getElementById('students_present').value,
                students_total: document.getElementById('students_total').value,
                feedback: document.getElementById('feedback').value,
                challenges_faced: document.getElementById('challenges_faced').value
            };
        }
    }).then((result) => {
        if (result.isConfirmed && result.value) {
            const data = {
                lesson_id: lessonId,
                ...result.value,
                '<?= Yii::$app->request->csrfParam ?>': '<?= Yii::$app->request->csrfToken ?>'
            };
            $.ajax({
                url: 'index.php?r=syllabus/update-progress',
                type: 'POST',
                data: data,
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire('Updated!', response.message ||
                            'Progress has been updated successfully.', 'success').then(() => {
                            performSearch();
                        });
                    } else {
                        Swal.fire('Error', response.message || 'Failed to update progress',
                            'error');
                    }
                },
                error: function() {
                    Swal.fire('Error', 'Failed to update progress. Please try again.', 'error');
                }
            });
        }
    });
}

function handleClassChange(classId) {
    if (!classId || classId === '') {
        // Clear subjects if no class selected
        const subjectSelect = $('#subject_select');
        subjectSelect.empty().append('<option value="">Select Subject</option>');
        if (typeof subjectSelect.data('chosen') !== 'undefined') {
            subjectSelect.trigger('chosen:updated');
        }
        return;
    }
    loadSubjectsByClass(classId);
    // Don't auto-search - only search when button is clicked
}

function loadSubjectsByClass(classId, selectedSubjectId) {
    const subjectSelect = $('#subject_select');

    if (!classId || classId === '') {
        subjectSelect.empty().append('<option value="">Select Subject</option>');
        if (typeof subjectSelect.data('chosen') !== 'undefined') {
            subjectSelect.trigger('chosen:updated');
        }
        return;
    }

    // Clear current selection
    subjectSelect.empty().append('<option value="">Select Subject</option>');

    // Show loading state
    subjectSelect.prop('disabled', true);
    if (typeof subjectSelect.data('chosen') !== 'undefined') {
        subjectSelect.trigger('chosen:updated');
    }

    $.ajax({
        url: 'index.php?r=syllabus/get-subjects-by-class',
        type: 'GET',
        data: {
            class_id: classId
        },
        dataType: 'json',
        success: function(response) {
            console.log('Subjects response:', response); // Debug log
            subjectSelect.prop('disabled', false);

            // Clear again before adding new options
            subjectSelect.empty().append('<option value="">Select Subject</option>');

            if (response && response.success && response.data && Array.isArray(response.data) && response
                .data.length > 0) {
                console.log('Adding ' + response.data.length + ' subjects'); // Debug log
                response.data.forEach(function(subject) {
                    if (subject && subject.id && subject.subject_name) {
                        const option = $('<option></option>')
                            .attr('value', subject.id)
                            .text(subject.subject_name);
                        if (selectedSubjectId && String(subject.id) === String(selectedSubjectId)) {
                            option.prop('selected', true);
                        }
                        subjectSelect.append(option);
                    }
                });
                console.log('Total options in select:', subjectSelect.find('option').length); // Debug log
            } else {
                subjectSelect.append(
                    $('<option></option>')
                    .attr('value', '')
                    .text('No subjects found')
                );
            }

            // Force chosen update - destroy and recreate for reliability
            setTimeout(function() {
                try {
                    // Verify options are in DOM
                    const optionCount = subjectSelect.find('option').length;
                    console.log('Options in DOM before chosen update:', optionCount);

                    if (optionCount === 0) {
                        console.warn('No options found in select element!');
                        return;
                    }

                    // Always destroy existing chosen instance first
                    try {
                        if (subjectSelect.next('.chosen-container').length > 0) {
                            subjectSelect.chosen('destroy');
                            console.log('Destroyed existing chosen instance');
                        }
                    } catch (destroyError) {
                        console.log('No existing chosen instance to destroy');
                    }

                    // Re-initialize chosen with proper options
                    if (typeof $().chosen !== 'undefined') {
                        subjectSelect.chosen({
                            allow_single_deselect: true,
                            width: '100%',
                            search_contains: true,
                            no_results_text: "No results found"
                        });
                        console.log('Chosen re-initialized successfully with', optionCount,
                            'options');
                    } else {
                        console.warn('Chosen plugin not available');
                    }
                } catch (e) {
                    console.error('Error updating chosen:', e);
                    console.error('Stack:', e.stack);
                }
            }, 150);
        },
        error: function(xhr, status, error) {
            subjectSelect.prop('disabled', false);
            subjectSelect.empty().append('<option value="">Select Subject</option>');
            subjectSelect.append(
                $('<option></option>')
                .attr('value', '')
                .text('Error loading subjects')
            );

            // Log error for debugging
            console.error('Error loading subjects:', status, error);
            if (xhr.responseText) {
                console.error('Response:', xhr.responseText);
            }

            setTimeout(function() {
                try {
                    if (typeof subjectSelect.data('chosen') !== 'undefined') {
                        subjectSelect.trigger('chosen:updated');
                    }
                } catch (e) {
                    console.error('Error updating chosen on error:', e);
                }
            }, 150);
        }
    });
}
</script>