<?php

use yii\widgets\LinkPager;

$conn = Yii::$app->getDb();
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Students Information</a>
                </li>
                <li class="active">Students</li>
            </ul>

            <div class="nav-search" id="nav-search">
                <span class="input-icon">
                    <a href="index.php?r=students/student">
                        <button type="submit" class="btn btn-primary btn-sm">
                            <span class="ace-icon fa fa-info icon-on-right bigger-110"></span>
                            New Admission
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
                        <div class="col-sm-2">
                            <label>Admission No</label>
                            <input type="text" class="form-control" name="admission_no" id="admission_no_input"
                                placeholder="Enter Admission No" value="<?= htmlspecialchars($admission_no ?? '') ?>" />
                        </div>
                        <div class="col-sm-2">
                            <label>Roll Number</label>
                            <input type="text" class="form-control" name="roll_no" id="roll_no_input"
                                placeholder="Enter Roll Number" value="<?= htmlspecialchars($roll_no ?? '') ?>" />
                        </div>
                        <div class="col-sm-2">
                            <label>Student Name</label>
                            <input type="text" class="form-control" name="name" id="name_input"
                                placeholder="Enter Students Name" value="<?= htmlspecialchars($name ?? '') ?>" />
                        </div>
                        <div class="col-sm-2">
                            <label>Class</label>
                            <select class="chosen-select" data-placeholder="Class" name="class" id="class_select">
                                <option value="">Select Class</option>
                                <?php foreach ($classes as $classItem): ?>
                                <option value="<?= htmlspecialchars($classItem['id']) ?>"
                                    <?= (!is_array($class) && $class == $classItem['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($classItem['class_name']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-sm-2">
                            <label>Section</label>
                            <select class="chosen-select" data-placeholder="Section" name="section" id="section_select">
                                <option value="">Select Section</option>
                                <?php foreach ($sections as $sectionItem): ?>
                                <option value="<?= htmlspecialchars($sectionItem['id']) ?>"
                                    <?= (!is_array($section) && $section == $sectionItem['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($sectionItem['section_name']) ?>
                                </option>
                                <?php endforeach; ?>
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

                        <table id="dynamic-table1" class="table table-striped table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>Sr No</th>
                                    <th>Admission No</th>
                                    <th>Student Name</th>
                                    <th>Roll No</th>
                                    <th>Class</th>
                                    <th>Father Name</th>
                                    <th>Date of Birth</th>
                                    <th>Gender</th>
                                    <th>Phone Number</th>
                                    <?php if ($can['can_edit'] == 1): ?>
                                    <th><a data-action="reload" onclick="showSpinner()"><i
                                                class="ace-icon fa fa-refresh"></i></a></th>
                                    <?php endif; ?>
                                </tr>
                            </thead>
                            <tbody id="std_body">

                                <?php if (count($students) < 1) { ?>
                                <tr class="odd">
                                    <td valign="top" colspan="11" class="dataTables_empty">
                                        <?php include('nothingfound.php'); ?>
                                    </td>
                                </tr>
                                <?php } ?>
                                <?php $index = 1;
                                foreach ($students as $student): ?>
                                <tr>
                                    <td class="center"><?= $index++ ?></td>
                                    <td><?= $student['admission_no'] ?></td>
                                    <td>
                                        <form id="view_student_<?= $student['student_id'] ?>" method="post"
                                            action="index.php?r=students/students_profile" style="display:inline;">
                                            <input type="hidden" name="_csrf"
                                                value="<?= Yii::$app->request->getCsrfToken() ?>">
                                            <input type="hidden" name="view_profile" value="true">
                                            <input type="hidden" name="student_id"
                                                value="<?= $student['student_id'] ?>">
                                        </form>

                                        <a href="javascript:void(0);"
                                            onclick="submitAddStudentsForm(<?= $student['student_id'] ?>)"><?= $student['std_name'] ?></a>


                                    </td>
                                    <td><?= $student['roll_no'] ?></td>
                                    <td><?= $student['class_name'] ?>&nbsp;&nbsp;(<?= $student['section_name'] ?>)</td>
                                    <td><?= $student['father_name'] ?></td>
                                    <td><?= $student['dob'] ?></td>
                                    <td><?= $student['gender'] ?></td>
                                    <td><?= $student['mobile_number'] ?></td>
                                    <?php if ($can['can_edit'] == 1): ?>
                                    <td>

                                        <div class="hidden-sm hidden-xs action-buttons">
                                            <!-- PDF Print Form (Hidden) -->
                                            <form id="pdf_form_<?= $student['student_id'] ?>" method="POST"
                                                action="index.php?r=students/print-student-pdf" target="_blank"
                                                style="display: none;">
                                                <input type="hidden" name="_csrf"
                                                    value="<?= Yii::$app->request->getCsrfToken() ?>">
                                                <input type="hidden" name="student_id"
                                                    value="<?= $student['student_id'] ?>">
                                            </form>

                                            <!-- PDF Print Button -->
                                            <a href="javascript:void(0);"
                                                onclick="printStudentPdf(<?= $student['student_id'] ?>, '<?= htmlspecialchars(addslashes($student['std_name'])) ?>')"
                                                class="green" title="Print Student Profile as PDF (Opens in new tab)">
                                                <i class="ace-icon fa fa-file-pdf-o bigger-110"></i>
                                            </a>

                                            <!-- Student ID Card Button -->
                                            <form id="card_form_<?= $student['student_id'] ?>" method="POST"
                                                action="index.php?r=students/print-student-card" target="_blank"
                                                style="display: none;">
                                                <input type="hidden" name="_csrf"
                                                    value="<?= Yii::$app->request->getCsrfToken() ?>">
                                                <input type="hidden" name="student_id"
                                                    value="<?= $student['student_id'] ?>">
                                            </form>
                                            <a href="javascript:void(0);"
                                                onclick="document.getElementById('card_form_<?= $student['student_id'] ?>').submit();"
                                                class="purple" title="Print Student ID Card (Opens in new tab)">
                                                <i class="ace-icon fa fa-file-o bigger-110"></i>
                                            </a>

                                            <!-- Edit Button -->
                                            <a href="javascript:void(0);"
                                                onclick="viewProfile(<?= $student['student_id'] ?>)"
                                                title="Edit Student Information">
                                                <i class="icon-only ace-icon fa fa-pencil-square-o bigger-110 blue"></i>
                                            </a>

                                            <!-- Delete Button -->
                                            <a class="red" onclick="deleteStd(<?= $student['student_id'] ?>)"
                                                title="Delete Student">
                                                <i class="ace-icon fa fa-times bigger-130"></i>
                                            </a>

                                        </div>
                                    </td>
                                    <?php endif; ?>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination Container -->
                    <div id="pagination-container" class="pagination-container text-center mt-3"
                        style="margin-top: 20px;">
                        <div class="pagination-info" style="margin-bottom: 10px; color: #666; font-size: 13px;">
                            Showing <span id="showing-from"><?= $totalCount > 0 ? (($page - 1) * 20) + 1 : 0 ?></span> -
                            <span id="showing-to"><?= min($page * 20, $totalCount) ?></span> of
                            <span id="total-items"><?= $totalCount ?></span> students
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

<!-- Print Design Selection Modal -->
<div class="modal fade" id="printDesignModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #337ab7; color: white; padding: 15px 20px;">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                    style="color: white; opacity: 0.8;">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title">
                    <i class="fa fa-print"></i> Select Print Design for Student Record
                </h4>
            </div>
            <div class="modal-body">
                <input type="hidden" id="print_student_id">
                <p><strong>Student:</strong> <span id="print_student_name"></span></p>
                <div class="form-group">
                    <label for="print_design_select">Select Document Template:</label>
                    <select id="print_design_select" class="form-control" style="height: auto;">
                        <option value="">Loading documents...</option>
                    </select>
                    <p class="help-block" style="margin-top: 10px;">
                        <i class="fa fa-info-circle"></i> Select a document from Documentation Library that has a print
                        design assigned.
                        <br>
                        <a href="index.php?r=documentation/index" target="_blank" style="margin-left: 5px;">
                            <i class="fa fa-folder-open"></i> Go to Documents Library
                        </a>
                    </p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal" onclick="closePrintModal()">
                    <i class="fa fa-times"></i> Cancel
                </button>
                <button type="button" class="btn btn-primary" onclick="printStudentRecord()">
                    <i class="fa fa-print"></i> Print
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade in" id="lmyModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog" style="width:45% !important;" role="document">
        <div class="modal-content" style="background: rgb(0,0,0,0); border: 0;">
            <div class="modal-body" style="height:400px;">
                <div id="loader" style="text-align: center;"> <i class="ace-icon fa fa-spinner fa-spin blue"
                        style="font-size: 100px"></i> </div>
            </div>
            <script>
            function remove1() {
                $('#lmyModal').css('display', 'block');
            }
            </script>
        </div>
    </div>
</div>

<script>
function viewProfile(id) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'index.php?r=students/student';

    const csrfInput = document.createElement('input');
    csrfInput.type = 'hidden';
    csrfInput.name = '_csrf';
    csrfInput.value = '<?= Yii::$app->request->getCsrfToken() ?>';
    form.appendChild(csrfInput);

    const deleteInput = document.createElement('input');
    deleteInput.type = 'hidden';
    deleteInput.name = 'edit_row';
    deleteInput.value = 'true';
    form.appendChild(deleteInput);

    const idInput = document.createElement('input');
    idInput.type = 'hidden';
    idInput.name = 'id';
    idInput.value = id;
    form.appendChild(idInput);

    document.body.appendChild(form);
    form.submit();
}

function deleteStd(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You want to delete this student?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = 'index.php?r=students/student';

            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_csrf';
            csrfInput.value = '<?= Yii::$app->request->getCsrfToken() ?>';
            form.appendChild(csrfInput);

            const deleteInput = document.createElement('input');
            deleteInput.type = 'hidden';
            deleteInput.name = 'delete_row';
            deleteInput.value = 'true';
            form.appendChild(deleteInput);

            const idInput = document.createElement('input');
            idInput.type = 'hidden';
            idInput.name = 'id';
            idInput.value = id;
            form.appendChild(idInput);

            document.body.appendChild(form);
            form.submit();
        }
    });
}
</script>
<!-- Custom Spinner Show/Hide Function -->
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

    // Auto-search on input with debouncing
    $('#admission_no_input, #roll_no_input, #name_input').on('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function() {
            currentPage = 1;
            performSearch();
        }, 500); // Wait 500ms after user stops typing
    });

    // Search on select change
    $('#class_select, #section_select').on('change', function() {
        currentPage = 1;
        performSearch();
    });

    // Initialize chosen selects if they exist
    if (typeof $('.chosen-select').chosen !== 'undefined') {
        $('.chosen-select').chosen({
            allow_single_deselect: true,
            width: '100%'
        });
    }
});

// Perform search with AJAX
function performSearch() {
    showSpinner();

    const params = {
        admission_no: $('#admission_no_input').val(),
        roll_no: $('#roll_no_input').val(),
        name: $('#name_input').val(),
        class: $('#class_select').val(),
        section: $('#section_select').val(),
        page: currentPage,
        ajax: '1'
    };

    $.ajax({
        url: 'index.php?r=students/index',
        type: 'GET',
        data: params,
        dataType: 'json',
        success: function(response) {
            if (response.success && response.tableBody) {
                // Update table body
                $('#std_body').html(response.tableBody);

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
                // Fallback: try to parse as HTML
                const $response = $('<div>').html(response);
                const tableBody = $response.find('#std_body').html();
                if (tableBody) {
                    $('#std_body').html(tableBody);
                }
            }
            hideSpinner();
        },
        error: function(xhr, status, error) {
            hideSpinner();
            // Try to handle HTML response as fallback
            if (xhr.responseText) {
                const $response = $('<div>').html(xhr.responseText);
                const tableBody = $response.find('#std_body').html();
                if (tableBody) {
                    $('#std_body').html(tableBody);
                    updatePagination();
                    return;
                }
            }
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Failed to load students: ' + error
            });
        }
    });
}

// Reset filters
function resetFilters() {
    $('#admission_no_input').val('');
    $('#roll_no_input').val('');
    $('#name_input').val('');
    $('#class_select').val('').trigger('chosen:updated');
    $('#section_select').val('').trigger('chosen:updated');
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

function submitAddStudentsForm(id) {
    document.getElementById("view_student_" + id).submit();
}

function showSpinner() {
    $('#table-spinner').show();
}

function hideSpinner() {
    $('#table-spinner').hide();
}

// Print Design Modal Functions
function openPrintDesignModal(studentId, studentName) {
    $('#print_student_id').val(studentId);
    $('#print_student_name').text(studentName);

    // Load available documents with print designs from Documentation Library
    $.ajax({
        url: 'index.php?r=students/get-print-designs',
        type: 'POST',
        data: {
            _csrf: '<?= Yii::$app->request->getCsrfToken() ?>'
        },
        success: function(response) {
            var documents = JSON.parse(response);
            var options = '<option value="">-- Select a Document Template --</option>';

            if (documents.length === 0) {
                options += '<option value="" disabled>No documents with print designs found</option>';
                options +=
                    '<option value="" disabled>Go to Documentation Library to create/assign designs</option>';
            } else {
                documents.forEach(function(doc) {
                    var displayText = doc.title;
                    if (doc.design_title) {
                        displayText += ' [Design: ' + doc.design_title + ']';
                    }
                    if (doc.doc_type) {
                        displayText += ' (' + doc.doc_type + ')';
                    }
                    options += '<option value="' + doc.id + '">' + displayText + '</option>';
                });
            }

            $('#print_design_select').html(options);
        },
        error: function() {
            $('#print_design_select').html('<option value="">Error loading documents</option>');
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Failed to load documents from library'
            });
        }
    });

    // Show modal
    showPrintModal('printDesignModal');
}

function showPrintModal(modalId) {
    var $modal = jQuery('#' + modalId);

    if (typeof jQuery.fn.modal !== 'undefined') {
        try {
            $modal.modal('show');
            return;
        } catch (e) {
            console.log('Bootstrap modal failed, using fallback');
        }
    }

    $modal.css('display', 'block');
    $modal.addClass('in');
    jQuery('body').addClass('modal-open');

    if (jQuery('.modal-backdrop').length === 0) {
        jQuery('body').append('<div class="modal-backdrop fade in"></div>');
    }
}

function closePrintModal() {
    var $modal = jQuery('#printDesignModal');

    if (typeof jQuery.fn.modal !== 'undefined') {
        try {
            $modal.modal('hide');
            return;
        } catch (e) {
            console.log('Bootstrap modal hide failed, using fallback');
        }
    }

    $modal.css('display', 'none');
    $modal.removeClass('in');
    jQuery('body').removeClass('modal-open');
    jQuery('.modal-backdrop').remove();
}

function printStudentRecord() {
    var studentId = $('#print_student_id').val();
    var designId = $('#print_design_select').val();

    if (!designId) {
        Swal.fire({
            icon: 'warning',
            title: 'No Document Selected',
            text: 'Please select a document template from the list first!'
        });
        return;
    }

    // Open print page in new window with specific size for print preview
    var printUrl = 'index.php?r=students/print-student&student_id=' + studentId + '&design_id=' + designId;
    var printWindow = window.open(printUrl, '_blank', 'width=900,height=800,toolbar=no,menubar=no,scrollbars=yes');

    // Close modal
    closePrintModal();

    // Show success message
    Swal.fire({
        icon: 'success',
        title: 'Print Preview Opened',
        text: 'Click Print button in the new window to print the document',
        timer: 2000,
        showConfirmButton: false
    });
}

// Print student PDF via POST
function printStudentPdf(studentId, studentName) {
    // Show loading message
    Swal.fire({
        icon: 'info',
        title: 'Generating PDF...',
        html: 'Opening PDF profile for <strong>' + studentName +
            '</strong><br><small>PDF will open in a new tab</small>',
        timer: 2000,
        showConfirmButton: false,
        timerProgressBar: true
    });

    // Submit the hidden form (slight delay to show the message)
    setTimeout(function() {
        document.getElementById('pdf_form_' + studentId).submit();
    }, 100);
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