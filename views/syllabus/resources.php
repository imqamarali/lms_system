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
                <li class="active">Lesson Resources</li>
            </ul>
            <div class="nav-search" id="nav-search">
                <span class="input-icon">
                    <button type="button" class="btn btn-primary btn-sm" onclick="uploadResource()">
                        <span class="ace-icon fa fa-upload icon-on-right bigger-110"></span>
                        Upload Resource
                    </button>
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
                                placeholder="Search resources..."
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
                            <label>Resource Type</label>
                            <select class="chosen-select" data-placeholder="Type" name="resource_type"
                                id="resource_type_select">
                                <option value="">All Types</option>
                                <option value="document"
                                    <?= ($filters['resource_type'] ?? '') == 'document' ? 'selected' : '' ?>>Document
                                </option>
                                <option value="video"
                                    <?= ($filters['resource_type'] ?? '') == 'video' ? 'selected' : '' ?>>Video</option>
                                <option value="audio"
                                    <?= ($filters['resource_type'] ?? '') == 'audio' ? 'selected' : '' ?>>Audio</option>
                                <option value="image"
                                    <?= ($filters['resource_type'] ?? '') == 'image' ? 'selected' : '' ?>>Image</option>
                                <option value="link"
                                    <?= ($filters['resource_type'] ?? '') == 'link' ? 'selected' : '' ?>>Link</option>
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
                                    <th>Resource Name</th>
                                    <th>Type</th>
                                    <th>Lesson Topic</th>
                                    <th>Class</th>
                                    <th>Subject</th>
                                    <th>File Size</th>
                                    <th>Uploaded</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="resources_body">
                                <?php include('_resources_table.php'); ?>
                            </tbody>
                        </table>
                    </div>

                    <div id="pagination-container" class="pagination-container text-center mt-3"
                        style="margin-top: 20px;">
                        <div class="pagination-info" style="margin-bottom: 10px; color: #666; font-size: 13px;">
                            Showing <span id="showing-from"><?= $totalCount > 0 ? (($page - 1) * 20) + 1 : 0 ?></span> -
                            <span id="showing-to"><?= min($page * 20, $totalCount) ?></span> of
                            <span id="total-items"><?= $totalCount ?></span> resources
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
    const lessonPlans = <?= json_encode($lessonPlans) ?>;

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
        // $('#subject_select, #resource_type_select').on('change', function() {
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
            resource_type: $('#resource_type_select').val(),
            page: currentPage,
            ajax: '1'
        };
        $.ajax({
            url: 'index.php?r=syllabus/resources',
            type: 'GET',
            data: params,
            dataType: 'json',
            success: function(response) {
                if (response.success && response.tableBody) {
                    $('#resources_body').html(response.tableBody);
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
                    text: 'Failed to load resources'
                });
            }
        });
    }

    function resetFilters() {
        $('#search_input').val('');
        $('#class_select').val('').trigger('chosen:updated');
        $('#subject_select').val('').trigger('chosen:updated');
        $('#resource_type_select').val('').trigger('chosen:updated');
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

    function uploadResource() {
        let lessonOptions = '<option value="">Select Lesson Plan</option>';
        lessonPlans.forEach(lesson => {
            const displayName = `${lesson.topic_name} - ${lesson.class_name} - ${lesson.subject_name}`;
            lessonOptions += `<option value="${lesson.id}">${displayName}</option>`;
        });

        Swal.fire({
            title: 'Upload Resource',
            html: `
                <form id="uploadResourceForm" enctype="multipart/form-data">
                    <div style="text-align: left;">
                        <div class="form-group">
                            <label>Lesson Plan <span class="red">*</span></label>
                            <select id="lesson_plan_id" class="form-control" required>
                                ${lessonOptions}
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Resource Name <span class="red">*</span></label>
                            <input type="text" id="resource_name" class="form-control" required placeholder="e.g., Worksheet 1, Video Tutorial">
                        </div>
                        <div class="form-group">
                            <label>Resource Type <span class="red">*</span></label>
                            <select id="resource_type" class="form-control" required>
                                <option value="document">Document</option>
                                <option value="video">Video</option>
                                <option value="audio">Audio</option>
                                <option value="image">Image</option>
                                <option value="link">External Link</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="form-group" id="fileUploadGroup">
                            <label>Upload File</label>
                            <input type="file" id="file" class="form-control" accept="*/*">
                            <small class="text-muted">Max file size: 50MB</small>
                        </div>
                        <div class="form-group" id="linkGroup" style="display: none;">
                            <label>External Link</label>
                            <input type="url" id="external_link" class="form-control" placeholder="https://...">
                        </div>
                        <div class="form-group">
                            <label>Description</label>
                            <textarea id="description" class="form-control" rows="2" placeholder="Optional description..."></textarea>
                        </div>
                    </div>
                </form>
            `,
            width: '600px',
            showCancelButton: true,
            confirmButtonText: 'Upload',
            confirmButtonColor: '#28a745',
            didOpen: () => {
                $('#resource_type').on('change', function() {
                    if ($(this).val() === 'link') {
                        $('#fileUploadGroup').hide();
                        $('#linkGroup').show();
                        $('#file').removeAttr('required');
                        $('#external_link').attr('required', 'required');
                    } else {
                        $('#fileUploadGroup').show();
                        $('#linkGroup').hide();
                        $('#file').attr('required', 'required');
                        $('#external_link').removeAttr('required');
                    }
                });
            },
            preConfirm: () => {
                const formData = new FormData();
                formData.append('lesson_plan_id', document.getElementById('lesson_plan_id').value);
                formData.append('resource_name', document.getElementById('resource_name').value);
                formData.append('resource_type', document.getElementById('resource_type').value);
                formData.append('description', document.getElementById('description').value);
                const file = document.getElementById('file').files[0];
                if (file) {
                    formData.append('file', file);
                }
                const externalLink = document.getElementById('external_link').value;
                if (externalLink) {
                    formData.append('external_link', externalLink);
                }
                formData.append('<?= Yii::$app->request->csrfParam ?>', '<?= Yii::$app->request->csrfToken ?>');
                return fetch('index.php?r=syllabus/upload-resource', {
                    method: 'POST',
                    body: formData
                }).then(response => response.json()).catch(() => {
                    Swal.showValidationMessage('Failed to upload resource');
                });
            }
        }).then((result) => {
            if (result.isConfirmed && result.value) {
                if (result.value.success) {
                    Swal.fire('Success!', result.value.message || 'Resource uploaded successfully', 'success').then(
                        () => {
                            performSearch();
                        });
                } else {
                    Swal.fire('Error', result.value.message || 'Failed to upload resource', 'error');
                }
            }
        });
    }

    function downloadResource(id) {
        window.location.href = 'index.php?r=syllabus/download-resource&id=' + id;
    }

    function deleteResource(id) {
        Swal.fire({
            title: 'Delete Resource?',
            text: 'This will permanently remove this resource',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'index.php?r=syllabus/delete-resource&id=' + id,
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('Deleted!', response.message || 'Resource has been deleted.',
                                'success').then(() => {
                                performSearch();
                            });
                        } else {
                            Swal.fire('Error', response.message || 'Failed to delete resource',
                                'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Deleted!', 'Resource has been deleted.', 'success').then(() => {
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