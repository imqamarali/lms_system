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
                <li class="active">Manage Lesson Plans</li>
            </ul>

            <div class="nav-search" id="nav-search">
                <span class="input-icon">
                    <a href="index.php?r=syllabus/create">
                        <button type="submit" class="btn btn-primary btn-sm">
                            <span class="ace-icon fa fa-plus icon-on-right bigger-110"></span>
                            New Lesson Plan
                        </button>
                    </a>
                </span>
            </div>
        </div>

        <div class="page-content">
            <form id="myForm">
                <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />
                <fieldset>
                    <div class="row" style="display: flex; align-items: center;">
                        <div class="col-sm-3">
                            <label>Search</label>
                            <input type="text" class="form-control" name="search" id="search_input"
                                placeholder="Search topics, content..."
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
                                <option value="draft" <?= ($filters['status'] ?? '') == 'draft' ? 'selected' : '' ?>>
                                    Draft</option>
                                <option value="pending"
                                    <?= ($filters['status'] ?? '') == 'pending' ? 'selected' : '' ?>>Pending</option>
                                <option value="approved"
                                    <?= ($filters['status'] ?? '') == 'approved' ? 'selected' : '' ?>>Approved</option>
                                <option value="rejected"
                                    <?= ($filters['status'] ?? '') == 'rejected' ? 'selected' : '' ?>>Rejected</option>
                                <option value="completed"
                                    <?= ($filters['status'] ?? '') == 'completed' ? 'selected' : '' ?>>Completed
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
                        <!-- Table Overlay with Spinner -->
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
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Progress</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="lesson_plans_body">
                                <?php include('_lesson_plans_table.php'); ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination Container -->
                    <div id="pagination-container" class="pagination-container text-center mt-3"
                        style="margin-top: 20px;">
                        <div class="pagination-info" style="margin-bottom: 10px; color: #666; font-size: 13px;">
                            Showing <span id="showing-from"><?= $totalCount > 0 ? (($page - 1) * 20) + 1 : 0 ?></span> -
                            <span id="showing-to"><?= min($page * 20, $totalCount) ?></span> of
                            <span id="total-items"><?= $totalCount ?></span> lesson plans
                        </div>
                        <ul class="pagination" id="pagination" style="margin: 0; justify-content: center;">
                            <!-- Pagination will be generated by JavaScript -->
                        </ul>
                    </div>
                </div>
            </div><!-- /.row -->
        </div><!-- /.page-content -->
    </div>
</div><!-- /.main-content -->

<script>
// Pagination and Search functionality
let currentPage = <?= $page ?>;
let totalPages = <?= $totalPages ?>;
let totalCount = <?= $totalCount ?>;
let searchTimeout;

// Initialize pagination on page load
$(document).ready(function() {
    // Initialize pagination with current data
    updatePagination();

    // Remove auto-search - only search on button click
    // $('#search_input').on('input', function() {
    //     clearTimeout(searchTimeout);
    //     searchTimeout = setTimeout(function() {
    //         currentPage = 1;
    //         performSearch();
    //     }, 500); // Wait 500ms after user stops typing
    // });
    // $('#subject_select, #status_select').on('change', function() {
    //     currentPage = 1;
    //     performSearch();
    // });

    // Initialize chosen selects if they exist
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

// Perform search with AJAX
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
        url: 'index.php?r=syllabus/index',
        type: 'GET',
        data: params,
        dataType: 'json',
        success: function(response) {
            if (response.success && response.tableBody) {
                // Update table body
                $('#lesson_plans_body').html(response.tableBody);

                // Update pagination data
                if (response.pagination) {
                    currentPage = response.pagination.currentPage;
                    totalPages = response.pagination.totalPages;
                    totalCount = response.pagination.totalCount;

                    // Update pagination info
                    $('#showing-from').text(response.pagination.showingFrom);
                    $('#showing-to').text(response.pagination.showingTo);
                    $('#total-items').text(response.pagination.totalCount);
                }

                updatePagination();
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to load lesson plans'
                });
            }
            hideSpinner();
        },
        error: function(xhr, status, error) {
            hideSpinner();
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Failed to load lesson plans: ' + error
            });
        }
    });
}

// Reset filters
function resetFilters() {
    $('#search_input').val('');
    $('#class_select').val('').trigger('chosen:updated');
    $('#subject_select').val('').trigger('chosen:updated');
    $('#status_select').val('').trigger('chosen:updated');
    currentPage = 1;
    performSearch();
}

// Update pagination UI
function updatePagination() {
    const pagination = $('#pagination');
    pagination.empty();

    // Update pagination info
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

    // Previous button
    const prevDisabled = currentPage === 1 ? 'disabled' : '';
    pagination.append(`
        <li class="${prevDisabled}">
            <a href="javascript:void(0)" onclick="goToPage(${currentPage - 1})" style="border-radius: 20px; margin: 0 2px;">
                <i class="fa fa-chevron-left"></i>
            </a>
        </li>
    `);

    // Page numbers
    const maxVisible = 5;
    let startPage = Math.max(1, currentPage - Math.floor(maxVisible / 2));
    let endPage = Math.min(totalPages, startPage + maxVisible - 1);

    if (endPage - startPage < maxVisible - 1) {
        startPage = Math.max(1, endPage - maxVisible + 1);
    }

    if (startPage > 1) {
        pagination.append(`
            <li><a href="javascript:void(0)" onclick="goToPage(1)" style="border-radius: 20px; margin: 0 2px;">1</a></li>
            ${startPage > 2 ? '<li class="disabled"><span>...</span></li>' : ''}
        `);
    }

    for (let i = startPage; i <= endPage; i++) {
        const active = i === currentPage ? 'active' : '';
        pagination.append(`
            <li class="${active}">
                <a href="javascript:void(0)" onclick="goToPage(${i})" style="border-radius: 20px; margin: 0 2px;">${i}</a>
            </li>
        `);
    }

    if (endPage < totalPages) {
        pagination.append(`
            ${endPage < totalPages - 1 ? '<li class="disabled"><span>...</span></li>' : ''}
            <li><a href="javascript:void(0)" onclick="goToPage(${totalPages})" style="border-radius: 20px; margin: 0 2px;">${totalPages}</a></li>
        `);
    }

    // Next button
    const nextDisabled = currentPage === totalPages ? 'disabled' : '';
    pagination.append(`
        <li class="${nextDisabled}">
            <a href="javascript:void(0)" onclick="goToPage(${currentPage + 1})" style="border-radius: 20px; margin: 0 2px;">
                <i class="fa fa-chevron-right"></i>
            </a>
        </li>
    `);
}

// Go to specific page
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

function viewLesson(id) {
    Swal.fire({
        title: 'Loading...',
        html: 'Please wait while we load the lesson plan details.',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    $.ajax({
        url: 'index.php?r=syllabus/view&id=' + id,
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success && response.data) {
                const lesson = response.data;
                const resources = response.resources || [];

                let resourcesHtml = '';
                if (resources.length > 0) {
                    resourcesHtml = '<div style="margin-top: 15px;"><strong>Resources:</strong><ul>';
                    resources.forEach(resource => {
                        resourcesHtml +=
                            `<li>${resource.resource_name} (${resource.resource_type})</li>`;
                    });
                    resourcesHtml += '</ul></div>';
                }

                Swal.fire({
                    title: `<strong>${lesson.topic_name}</strong>`,
                    html: `
                        <div style="text-align: left; max-height: 70vh; overflow-y: auto;">
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Class:</strong> ${lesson.class_name || 'N/A'} ${lesson.section_name ? '- ' + lesson.section_name : ''}</p>
                                    <p><strong>Subject:</strong> ${lesson.subject_name || 'N/A'}</p>
                                    <p><strong>Date:</strong> ${lesson.lesson_date ? new Date(lesson.lesson_date).toLocaleDateString() : '-'}</p>
                                    <p><strong>Duration:</strong> ${lesson.duration ? lesson.duration + ' minutes' : '-'}</p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Status:</strong> <span class="label label-${lesson.status === 'approved' ? 'success' : 'warning'}">${lesson.status}</span></p>
                                    <p><strong>Created By:</strong> ${lesson.created_by_name || 'N/A'}</p>
                                    ${lesson.approved_by_name ? `<p><strong>Approved By:</strong> ${lesson.approved_by_name}</p>` : ''}
                                    ${lesson.completion_percentage ? `<p><strong>Progress:</strong> ${lesson.completion_percentage}%</p>` : ''}
                                </div>
                            </div>
                            ${lesson.sub_topic ? `<p><strong>Sub-Topic:</strong> ${lesson.sub_topic}</p>` : ''}
                            ${lesson.objectives ? `<p><strong>Objectives:</strong><br>${lesson.objectives.replace(/\n/g, '<br>')}</p>` : ''}
                            ${lesson.lesson_content ? `<p><strong>Content:</strong><br>${lesson.lesson_content.replace(/\n/g, '<br>')}</p>` : ''}
                            ${lesson.homework_assignment ? `<p><strong>Homework:</strong><br>${lesson.homework_assignment.replace(/\n/g, '<br>')}</p>` : ''}
                            ${resourcesHtml}
                        </div>
                    `,
                    width: '800px',
                    showCloseButton: true,
                    showConfirmButton: true,
                    confirmButtonText: 'Close'
                });
            } else {
                Swal.fire('Error', 'Failed to load lesson plan details', 'error');
            }
        },
        error: function() {
            // If not JSON, redirect to view page
            window.location.href = 'index.php?r=syllabus/view&id=' + id;
        }
    });
}

function editLesson(id) {
    window.location.href = 'index.php?r=syllabus/create&id=' + id;
}

function submitForApproval(id) {
    Swal.fire({
        title: 'Submit for Approval?',
        text: 'This will change the status from Draft to Pending for approval',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#f39c12',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, submit it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: 'index.php?r=syllabus/submit-for-approval&id=' + id,
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire('Submitted!', response.message ||
                            'Lesson plan has been submitted for approval.', 'success').then(
                            () => {
                                performSearch(); // Refresh the table
                            });
                    } else {
                        Swal.fire('Error', response.message || 'Failed to submit for approval',
                            'error');
                    }
                },
                error: function() {
                    Swal.fire('Error', 'Failed to submit for approval. Please try again.', 'error');
                }
            });
        }
    });
}

function deleteLesson(id) {
    Swal.fire({
        title: 'Delete Lesson Plan?',
        text: 'This action cannot be undone! All associated resources and progress will also be deleted.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: 'index.php?r=syllabus/delete&id=' + id,
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire('Deleted!', response.message || 'Lesson plan has been deleted.',
                            'success').then(() => {
                            performSearch(); // Refresh the table
                        });
                    } else {
                        Swal.fire('Error', response.message || 'Failed to delete lesson plan',
                            'error');
                    }
                },
                error: function() {
                    // If not JSON, reload page
                    performSearch();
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

// Check for flash messages
<?php if (Yii::$app->session->hasFlash('toast')): ?>
Swal.fire({
    icon: 'success',
    title: 'Success!',
    text: '<?= Yii::$app->session->getFlash('toast') ?>',
    timer: 3000,
    showConfirmButton: false
});
<?php endif; ?>
</script>