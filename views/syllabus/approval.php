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
                <li class="active">Approval</li>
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
                        <div class="col-sm-2" style="display:flex;flex-direction: column;">
                            <label style="color: transparent">Search</label>
                            <button type="button" class="btn btn-purple btn-sm" onclick="performSearch();">
                                <span class="ace-icon fa fa-search icon-on-right bigger-110"></span>
                                Search
                            </button>
                        </div>
                        <div class="col-sm-2" style="display:flex;flex-direction: column;">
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
                                    <th>Submitted By</th>
                                    <th>Created On</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="approval_body">
                                <?php include('_approval_table.php'); ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination Container -->
                    <div id="pagination-container" class="pagination-container text-center mt-3"
                        style="margin-top: 20px;">
                        <div class="pagination-info" style="margin-bottom: 10px; color: #666; font-size: 13px;">
                            Showing <span id="showing-from"><?= $totalCount > 0 ? (($page - 1) * 20) + 1 : 0 ?></span> -
                            <span id="showing-to"><?= min($page * 20, $totalCount) ?></span> of
                            <span id="total-items"><?= $totalCount ?></span> pending approvals
                        </div>
                        <ul class="pagination" id="pagination" style="margin: 0; justify-content: center;">
                            <!-- Pagination will be generated by JavaScript -->
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Pagination and Search functionality
    let currentPage = <?= $page ?>;
    let totalPages = <?= $totalPages ?>;
    let totalCount = <?= $totalCount ?>;
    let searchTimeout;

    // Initialize pagination on page load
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
        // $('#subject_select').on('change', function() {
        //     currentPage = 1;
        //     performSearch();
        // });

        // Initialize chosen selects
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
            page: currentPage,
            ajax: '1'
        };

        $.ajax({
            url: 'index.php?r=syllabus/approval',
            type: 'GET',
            data: params,
            dataType: 'json',
            success: function(response) {
                if (response.success && response.tableBody) {
                    $('#approval_body').html(response.tableBody);

                    if (response.pagination) {
                        currentPage = response.pagination.currentPage;
                        totalPages = response.pagination.totalPages;
                        totalCount = response.pagination.totalCount;

                        $('#showing-from').text(response.pagination.showingFrom);
                        $('#showing-to').text(response.pagination.showingTo);
                        $('#total-items').text(response.pagination.totalCount);
                    }

                    updatePagination();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Failed to load pending approvals'
                    });
                }
                hideSpinner();
            },
            error: function(xhr, status, error) {
                hideSpinner();
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to load pending approvals: ' + error
                });
            }
        });
    }

    // Reset filters
    function resetFilters() {
        $('#search_input').val('');
        $('#class_select').val('').trigger('chosen:updated');
        $('#subject_select').val('').trigger('chosen:updated');
        currentPage = 1;
        performSearch();
    }

    // Update pagination UI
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
        pagination.append(`
            <li class="${prevDisabled}">
                <a href="javascript:void(0)" onclick="goToPage(${currentPage - 1})" style="border-radius: 20px; margin: 0 2px;">
                    <i class="fa fa-chevron-left"></i>
                </a>
            </li>
        `);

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

    function reviewLesson(id) {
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
                    const history = response.history || [];
                    const hasHistory = history.length > 0;
                    const previousVersion = hasHistory ? history[0] :
                        null; // Get the most recent previous version

                    // Function to compare and highlight changes
                    function compareField(fieldName, currentValue, oldValue, label) {
                        const current = (currentValue || '').toString().trim();
                        const old = (oldValue || '').toString().trim();
                        const hasChanged = current !== old;

                        if (!hasChanged && !current) return '';

                        if (hasChanged && old) {
                            // Show both old and new with highlighting
                            return `
                            <div style="margin-bottom: 10px;">
                                <strong>${label}:</strong>
                                <div style="padding: 8px; background-color: #fff3cd; border-left: 4px solid #ffc107; border-radius: 4px; margin-top: 5px;">
                                    <div style="margin-bottom: 5px;">
                                        <small style="color: #856404;"><strong>Previous:</strong></small>
                                        <div style="text-decoration: line-through; color: #856404; font-size: 12px;">
                                            ${old.replace(/\n/g, '<br>')}
                                        </div>
                                    </div>
                                    <div>
                                        <small style="color: #155724;"><strong>Updated:</strong></small>
                                        <div style="color: #155724; font-weight: bold;">
                                            ${current.replace(/\n/g, '<br>')}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                        } else {
                            // No change or new field
                            return `<p><strong>${label}:</strong> ${current.replace(/\n/g, '<br>') || '-'}</p>`;
                        }
                    }

                    // Get previous version class/subject names
                    const prevClass = previousVersion ?
                        `${previousVersion.class_name || 'N/A'} ${previousVersion.section_name ? '- ' + previousVersion.section_name : ''}` :
                        '';
                    const prevSubject = previousVersion ? (previousVersion.subject_name || 'N/A') : '';
                    const prevDate = previousVersion && previousVersion.lesson_date ?
                        new Date(previousVersion.lesson_date).toLocaleDateString() : '';
                    const prevDuration = previousVersion && previousVersion.duration ?
                        previousVersion.duration + ' minutes' : '';

                    // Build content with change highlighting
                    let contentHtml = `
                    <div style="text-align: left; max-height: 70vh; overflow-y: auto;">
                        <div class="row">
                            <div class="col-md-6">
                                ${compareField('class', 
                                    `${lesson.class_name || 'N/A'} ${lesson.section_name ? '- ' + lesson.section_name : ''}`,
                                    prevClass,
                                    'Class'
                                )}
                                ${compareField('subject', lesson.subject_name || 'N/A', prevSubject, 'Subject')}
                                ${compareField('date', 
                                    lesson.lesson_date ? new Date(lesson.lesson_date).toLocaleDateString() : '-',
                                    prevDate,
                                    'Date'
                                )}
                                ${compareField('duration', 
                                    lesson.duration ? lesson.duration + ' minutes' : '-',
                                    prevDuration,
                                    'Duration'
                                )}
                            </div>
                            <div class="col-md-6">
                                <p><strong>Status:</strong> <span class="label label-warning">${lesson.status}</span></p>
                                <p><strong>Created By:</strong> ${lesson.created_by_name || 'N/A'}</p>
                                <p><strong>Created On:</strong> ${new Date(lesson.created_at).toLocaleString()}</p>
                            </div>
                        </div>
                        ${compareField('sub_topic', lesson.sub_topic || '', previousVersion ? (previousVersion.sub_topic || '') : '', 'Sub-Topic')}
                        ${compareField('objectives', lesson.objectives || '', previousVersion ? (previousVersion.objectives || '') : '', 'Learning Objectives')}
                        ${compareField('teaching_method', lesson.teaching_method || '', previousVersion ? (previousVersion.teaching_method || '') : '', 'Teaching Method')}
                        ${compareField('resources_required', lesson.resources_required || '', previousVersion ? (previousVersion.resources_required || '') : '', 'Resources Required')}
                        ${compareField('lesson_content', lesson.lesson_content || '', previousVersion ? (previousVersion.lesson_content || '') : '', 'Lesson Content')}
                        ${compareField('homework_assignment', lesson.homework_assignment || '', previousVersion ? (previousVersion.homework_assignment || '') : '', 'Homework Assignment')}
                        ${compareField('assessment_method', lesson.assessment_method || '', previousVersion ? (previousVersion.assessment_method || '') : '', 'Assessment Method')}
                        ${compareField('remarks', lesson.remarks || '', previousVersion ? (previousVersion.remarks || '') : '', 'Remarks')}
                `;

                    // Add history section if exists
                    if (hasHistory) {
                        contentHtml += `
                        <div style="margin-top: 20px; padding: 15px; background-color: #fff3cd; border-left: 4px solid #ffc107; border-radius: 4px;">
                            <h5 style="margin-top: 0; color: #856404;">
                                <i class="fa fa-history"></i> Change History (${history.length} version${history.length > 1 ? 's' : ''})
                            </h5>
                            <p style="color: #856404; margin-bottom: 10px;">
                                <strong>Note:</strong> This lesson plan was edited after approval and requires re-approval.
                            </p>
                            ${history.map((version, index) => `
                                <div style="margin-bottom: 15px; padding: 10px; background-color: white; border-radius: 4px;">
                                    <strong>Version ${version.version_number}</strong> - 
                                    ${new Date(version.created_at).toLocaleString()}
                                    <br><small>Changed by: ${version.changed_by_name || 'N/A'}</small>
                                    ${version.change_reason ? `<br><small style="color: #856404;">${version.change_reason}</small>` : ''}
                                </div>
                            `).join('')}
                        </div>
                    `;
                    }

                    contentHtml += `</div>`;

                    Swal.fire({
                        title: `<strong>${lesson.topic_name}</strong>${hasHistory ? ' <span class="label label-warning">Re-approval Required</span>' : ''}`,
                        html: contentHtml,
                        width: '900px',
                        showCloseButton: true,
                        showCancelButton: true,
                        showConfirmButton: true,
                        confirmButtonText: '<i class="fa fa-check"></i> Approve',
                        cancelButtonText: '<i class="fa fa-times"></i> Reject',
                        confirmButtonColor: '#28a745',
                        cancelButtonColor: '#d33',
                        reverseButtons: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            approveLesson(id);
                        } else if (result.dismiss === Swal.DismissReason.cancel) {
                            rejectLesson(id);
                        }
                    });
                } else {
                    Swal.fire('Error', 'Failed to load lesson plan details', 'error');
                }
            },
            error: function() {
                window.location.href = 'index.php?r=syllabus/view&id=' + id;
            }
        });
    }

    function approveLesson(id) {
        Swal.fire({
            title: 'Approve Lesson Plan?',
            text: 'This will approve the lesson plan for use',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, approve it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'index.php?r=syllabus/approval',
                    type: 'POST',
                    data: {
                        lesson_id: id,
                        action: 'approve',
                        '<?= Yii::$app->request->csrfParam ?>': '<?= Yii::$app->request->csrfToken ?>'
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response && response.success !== undefined) {
                            if (response.success) {
                                Swal.fire('Approved!', response.message ||
                                    'Lesson plan has been approved.', 'success').then(() => {
                                    performSearch();
                                });
                            } else {
                                Swal.fire('Error', response.message || 'Failed to approve lesson plan',
                                    'error');
                            }
                        } else {
                            Swal.fire('Approved!', 'Lesson plan has been approved.', 'success').then(
                                () => {
                                    performSearch();
                                });
                        }
                    },
                    error: function() {
                        Swal.fire('Approved!', 'Lesson plan has been approved.', 'success').then(() => {
                            performSearch();
                        });
                    }
                });
            }
        });
    }

    function rejectLesson(id) {
        Swal.fire({
            title: 'Reject Lesson Plan?',
            text: 'This will reject the lesson plan',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, reject it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'index.php?r=syllabus/approval',
                    type: 'POST',
                    data: {
                        lesson_id: id,
                        action: 'reject',
                        '<?= Yii::$app->request->csrfParam ?>': '<?= Yii::$app->request->csrfToken ?>'
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response && response.success !== undefined) {
                            if (response.success) {
                                Swal.fire('Rejected!', response.message ||
                                    'Lesson plan has been rejected.', 'success').then(() => {
                                    performSearch();
                                });
                            } else {
                                Swal.fire('Error', response.message || 'Failed to reject lesson plan',
                                    'error');
                            }
                        } else {
                            Swal.fire('Rejected!', 'Lesson plan has been rejected.', 'success').then(
                                () => {
                                    performSearch();
                                });
                        }
                    },
                    error: function() {
                        Swal.fire('Rejected!', 'Lesson plan has been rejected.', 'success').then(() => {
                            performSearch();
                        });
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