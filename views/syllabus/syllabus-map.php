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
                <li class="active">Syllabus Mapping</li>
            </ul>
            <div class="nav-search" id="nav-search">
                <span class="input-icon">
                    <button type="button" class="btn btn-primary btn-sm" onclick="addMapping()">
                        <span class="ace-icon fa fa-plus icon-on-right bigger-110"></span>
                        Add Topic Mapping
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
                                placeholder="Search topics, chapters..."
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
                        <div id="table-spinner"
                            style="display: none; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(255, 255, 255, 0.8); z-index: 10; text-align: center; padding-top: 150px;">
                            <i class="ace-icon fa fa-spinner fa-spin blue" style="font-size: 48px;"></i>
                        </div>

                        <table id="dynamic-table" class="table table-striped table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>Sr No</th>
                                    <th>Class</th>
                                    <th>Subject</th>
                                    <th>Chapter</th>
                                    <th>Topic</th>
                                    <th>Est. Hours</th>
                                    <th>Period</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="mappings_body">
                                <?php include('_syllabus_map_table.php'); ?>
                            </tbody>
                        </table>
                    </div>

                    <div id="pagination-container" class="pagination-container text-center mt-3"
                        style="margin-top: 20px;">
                        <div class="pagination-info" style="margin-bottom: 10px; color: #666; font-size: 13px;">
                            Showing <span id="showing-from"><?= $totalCount > 0 ? (($page - 1) * 20) + 1 : 0 ?></span> -
                            <span id="showing-to"><?= min($page * 20, $totalCount) ?></span> of
                            <span id="total-items"><?= $totalCount ?></span> mappings
                        </div>
                        <ul class="pagination" id="pagination" style="margin: 0; justify-content: center;"></ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const classes = <?= json_encode($classes) ?>;
const subjects = <?= json_encode($subjects) ?>;
const months = ['', 'January', 'February', 'March', 'April', 'May', 'June',
    'July', 'August', 'September', 'October', 'November', 'December'
];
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
    // $('#subject_select').on('change', function() {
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
        page: currentPage,
        ajax: '1'
    };
    $.ajax({
        url: 'index.php?r=syllabus/syllabus-map',
        type: 'GET',
        data: params,
        dataType: 'json',
        success: function(response) {
            if (response.success && response.tableBody) {
                $('#mappings_body').html(response.tableBody);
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
                text: 'Failed to load mappings'
            });
        }
    });
}

function resetFilters() {
    $('#search_input').val('');
    $('#class_select').val('').trigger('chosen:updated');
    $('#subject_select').val('').trigger('chosen:updated');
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

function addMapping() {
    showMappingForm();
}

function editMapping(id) {
    $.ajax({
        url: 'index.php?r=syllabus/get-mapping&id=' + id,
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success && response.data) {
                showMappingForm(response.data);
            } else {
                Swal.fire('Error', 'Failed to load mapping details', 'error');
            }
        },
        error: function() {
            Swal.fire('Error', 'Failed to load mapping details', 'error');
        }
    });
}

function viewMapping(id) {
    $.ajax({
        url: 'index.php?r=syllabus/get-mapping&id=' + id,
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success && response.data) {
                const map = response.data;
                Swal.fire({
                    title: `<strong>${map.topic_name}</strong>`,
                    html: `
                            <div style="text-align: left;">
                                <p><strong>Class:</strong> ${getClassName(map.class_id)}</p>
                                <p><strong>Subject:</strong> ${getSubjectName(map.subject_id)}</p>
                                ${map.chapter_number ? `<p><strong>Chapter Number:</strong> ${map.chapter_number}</p>` : ''}
                                <p><strong>Chapter Name:</strong> ${map.chapter_name}</p>
                                <p><strong>Topic:</strong> ${map.topic_name}</p>
                                ${map.estimated_hours ? `<p><strong>Estimated Hours:</strong> ${map.estimated_hours} hrs</p>` : ''}
                                ${map.start_month && map.end_month ? `<p><strong>Period:</strong> ${months[map.start_month]} - ${months[map.end_month]}</p>` : ''}
                                ${map.description ? `<p><strong>Description:</strong><br>${map.description.replace(/\n/g, '<br>')}</p>` : ''}
                                ${map.learning_outcomes ? `<p><strong>Learning Outcomes:</strong><br>${map.learning_outcomes.replace(/\n/g, '<br>')}</p>` : ''}
                            </div>
                        `,
                    width: '700px',
                    showCloseButton: true,
                    showConfirmButton: true,
                    confirmButtonText: 'Close'
                });
            } else {
                Swal.fire('Error', 'Failed to load mapping details', 'error');
            }
        },
        error: function() {
            Swal.fire('Error', 'Failed to load mapping details', 'error');
        }
    });
}

function showMappingForm(mapping = null) {
    let classOptions = '<option value="">Select Class</option>';
    classes.forEach(cls => {
        const selected = mapping && mapping.class_id == cls.id ? 'selected' : '';
        classOptions += `<option value="${cls.id}" ${selected}>${cls.class_name}</option>`;
    });
    let subjectOptions = '<option value="">Select Subject</option>';
    subjects.forEach(sub => {
        const selected = mapping && mapping.subject_id == sub.id ? 'selected' : '';
        subjectOptions += `<option value="${sub.id}" ${selected}>${sub.subject_name}</option>`;
    });
    let monthOptions = '';
    for (let i = 1; i <= 12; i++) {
        monthOptions += `<option value="${i}">${months[i]}</option>`;
    }

    Swal.fire({
        title: mapping ? 'Edit Syllabus Mapping' : 'Add Syllabus Topic Mapping',
        html: `
                <form id="mappingForm">
                    <div style="text-align: left;">
                        <div class="form-group">
                            <label>Class <span class="red">*</span></label>
                            <select id="class_id" class="form-control" required>
                                ${classOptions}
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Subject <span class="red">*</span></label>
                            <select id="subject_id" class="form-control" required>
                                ${subjectOptions}
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Chapter Number</label>
                                    <input type="number" id="chapter_number" class="form-control" 
                                           value="${mapping ? mapping.chapter_number || '' : ''}" placeholder="e.g., 1, 2, 3">
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label>Chapter Name <span class="red">*</span></label>
                                    <input type="text" id="chapter_name" class="form-control" required
                                           value="${mapping ? (mapping.chapter_name || '') : ''}" placeholder="Chapter name">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Topic Name <span class="red">*</span></label>
                            <input type="text" id="topic_name" class="form-control" required
                                   value="${mapping ? (mapping.topic_name || '') : ''}" placeholder="Topic name">
                        </div>
                        <div class="form-group">
                            <label>Estimated Hours</label>
                            <input type="number" id="estimated_hours" class="form-control" step="0.5" min="0"
                                   value="${mapping ? (mapping.estimated_hours || '') : ''}" placeholder="e.g., 2.5">
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Start Month</label>
                                    <select id="start_month" class="form-control">
                                        <option value="">Select Month</option>
                                        ${monthOptions}
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>End Month</label>
                                    <select id="end_month" class="form-control">
                                        <option value="">Select Month</option>
                                        ${monthOptions}
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Description</label>
                            <textarea id="description" class="form-control" rows="2" 
                                      placeholder="Optional description...">${mapping ? (mapping.description || '') : ''}</textarea>
                        </div>
                        <div class="form-group">
                            <label>Learning Outcomes</label>
                            <textarea id="learning_outcomes" class="form-control" rows="3" 
                                      placeholder="What students will learn...">${mapping ? (mapping.learning_outcomes || '') : ''}</textarea>
                        </div>
                        <div class="form-group">
                            <label>Display Order</label>
                            <input type="number" id="display_order" class="form-control" 
                                   value="${mapping ? (mapping.display_order || 0) : 0}" min="0">
                        </div>
                    </div>
                </form>
            `,
        width: '700px',
        showCancelButton: true,
        confirmButtonText: mapping ? 'Update' : 'Create',
        confirmButtonColor: '#28a745',
        didOpen: () => {
            if (mapping) {
                if (mapping.start_month) document.getElementById('start_month').value = mapping.start_month;
                if (mapping.end_month) document.getElementById('end_month').value = mapping.end_month;
            }
        },
        preConfirm: () => {
            return {
                id: mapping ? mapping.id : null,
                class_id: document.getElementById('class_id').value,
                subject_id: document.getElementById('subject_id').value,
                chapter_number: document.getElementById('chapter_number').value || null,
                chapter_name: document.getElementById('chapter_name').value,
                topic_name: document.getElementById('topic_name').value,
                estimated_hours: document.getElementById('estimated_hours').value || null,
                start_month: document.getElementById('start_month').value || null,
                end_month: document.getElementById('end_month').value || null,
                description: document.getElementById('description').value || null,
                learning_outcomes: document.getElementById('learning_outcomes').value || null,
                display_order: document.getElementById('display_order').value || 0,
                is_active: 1
            };
        }
    }).then((result) => {
        if (result.isConfirmed && result.value) {
            const data = {
                ...result.value,
                '<?= Yii::$app->request->csrfParam ?>': '<?= Yii::$app->request->csrfToken ?>'
            };
            $.ajax({
                url: 'index.php?r=syllabus/save-mapping',
                type: 'POST',
                data: data,
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire('Success!', response.message || 'Mapping saved successfully',
                            'success').then(() => {
                            performSearch();
                        });
                    } else {
                        Swal.fire('Error', response.message || 'Failed to save mapping', 'error');
                    }
                },
                error: function() {
                    Swal.fire('Error', 'Failed to save mapping. Please try again.', 'error');
                }
            });
        }
    });
}

function deleteMapping(id) {
    Swal.fire({
        title: 'Delete Mapping?',
        text: 'This will remove the topic mapping',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: 'index.php?r=syllabus/delete-mapping&id=' + id,
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire('Deleted!', response.message || 'Mapping has been deleted.',
                            'success').then(() => {
                            performSearch();
                        });
                    } else {
                        Swal.fire('Error', response.message || 'Failed to delete mapping', 'error');
                    }
                },
                error: function() {
                    Swal.fire('Deleted!', 'Mapping has been deleted.', 'success').then(() => {
                        performSearch();
                    });
                }
            });
        }
    });
}

function getClassName(classId) {
    const cls = classes.find(c => c.id == classId);
    return cls ? cls.class_name : 'N/A';
}

function getSubjectName(subjectId) {
    const sub = subjects.find(s => s.id == subjectId);
    return sub ? sub.subject_name : 'N/A';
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