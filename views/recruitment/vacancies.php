<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    .has-error .form-control {
        border-color: #a94442;
        box-shadow: inset 0 1px 1px rgba(0, 0, 0, .075);
    }

    .has-error .form-control:focus {
        border-color: #843534;
        box-shadow: inset 0 1px 1px rgba(0, 0, 0, .075), 0 0 6px #ce8483;
    }

    .has-error label {
        color: #a94442;
    }

    #subjects-error {
        font-size: 12px;
        margin-top: 5px;
    }

    /* Chosen select styling */
    .chosen-container {
        width: 100% !important;
    }

    .chosen-container-single .chosen-single {
        height: 34px;
        line-height: 34px;
        border: 1px solid #d5d5d5;
        border-radius: 0;
        box-shadow: none;
    }

    .has-error .chosen-container-single .chosen-single {
        border-color: #a94442;
    }

    .modal-body {
        max-height: calc(100vh - 200px);
        overflow-y: auto;
    }

    .modal-backdrop.fade.in {
        opacity: 0.5;
    }
</style>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Recruitment</a>
                </li>
                <li class="active">Vacancy Advertisement</li>
            </ul>
            <div class="widget-toolbar">
                <span class="input-icon">
                    <button type="button" class="btn btn-sm btn-success" data-toggle="modal" data-target="#vacancyModal"
                        onclick="openVacancyModal()">
                        <i class="ace-icon fa fa-plus"></i> Add Vacancy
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
                            <input type="text" class="form-control" name="search_text"
                                placeholder="Search designation, subjects..."
                                value="<?= $_POST['search_text'] ?? '' ?>" />
                        </div>
                        <div class="col-sm-3">
                            <label>Designation</label>
                            <select class="chosen-select" data-placeholder="Designation" name="designation_filter">
                                <option value="">All Designations</option>
                                <?php foreach ($designations as $des): ?>
                                    <option value="<?= htmlspecialchars($des['designation_id']) ?>"
                                        <?= isset($_POST['designation_filter']) && $_POST['designation_filter'] == $des['designation_id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($des['designation_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <label>Status</label>
                            <select class="chosen-select" data-placeholder="Status" name="status_filter">
                                <option value="">All Status</option>
                                <option value="Active"
                                    <?= isset($_POST['status_filter']) && $_POST['status_filter'] == 'Active' ? 'selected' : '' ?>>
                                    Active</option>
                                <option value="Closed"
                                    <?= isset($_POST['status_filter']) && $_POST['status_filter'] == 'Closed' ? 'selected' : '' ?>>
                                    Closed</option>
                            </select>
                        </div>
                        <div class="col-sm-2" style="display:flex;flex-direction: column;">
                            <label style="color: transparent">Search</label>
                            <button type="button" class="btn btn-purple btn-sm" onclick="submitForm();showSpinner()">
                                <span class="ace-icon fa fa-search icon-on-right bigger-110"></span>
                                Search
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

                        <table class="table table-striped table-bordered table-hover" id="vacanciesTable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Designation</th>
                                    <th>Subjects</th>
                                    <th>No of Posts</th>
                                    <th>Status</th>
                                    <th>Description</th>
                                    <th>Created By</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="vacanciesTableBody">
                                <?php if (count($vacancies) < 1): ?>
                                    <tr class="odd">
                                        <td valign="top" colspan="8" class="dataTables_empty">
                                            <?php include('nothingfound.php'); ?>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                                <?php $index = 1;
                                foreach ($vacancies as $vacancy): ?>
                                    <tr>
                                        <td class="center"><?= $index++ ?></td>
                                        <td><?= htmlspecialchars($vacancy['designation']) ?></td>
                                        <td><?= htmlspecialchars($vacancy['subjects']) ?></td>
                                        <td><?= $vacancy['no_of_posts'] ?></td>
                                        <td>
                                            <span
                                                class="badge badge-<?= $vacancy['status'] == 'Active' ? 'success' : 'warning' ?>">
                                                <?= $vacancy['status'] ?>
                                            </span>
                                        </td>
                                        <td><?= htmlspecialchars(substr($vacancy['description'], 0, 50)) ?>...</td>
                                        <td><?= htmlspecialchars($vacancy['created_by_name'] ?? 'N/A') ?></td>
                                        <td>
                                            <div class="hidden-sm hidden-xs action-buttons">
                                                <a class="green" href="javascript:void(0)"
                                                    onclick='editVacancy(<?= json_encode($vacancy) ?>)'>
                                                    <i class="ace-icon fa fa-pencil bigger-130"></i>
                                                </a>
                                                <a class="red" href="javascript:void(0)"
                                                    onclick="deleteVacancy(<?= $vacancy['vacancy_id'] ?>)">
                                                    <i class="ace-icon fa fa-trash-o bigger-130"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div><!-- /.row -->
        </div><!-- /.page-content -->
    </div>
</div><!-- /.main-content -->

<!-- Vacancy Modal -->
<div class="modal fade" id="vacancyModal" tabindex="-1" role="dialog" aria-labelledby="vacancyModalTitle">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title" id="vacancyModalTitle">Add Vacancy</h4>
            </div>
            <form id="vacancyForm" method="post" action="index.php?r=recruitment/vacancies"
                onsubmit="return validateVacancyForm()">
                <div class="modal-body">
                    <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />
                    <input type="hidden" name="vacancy_id" id="vacancy_id" value="" />

                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label>Designation <span style="color: red">*</span></label>
                                <select class="form-control" name="designation_id" id="designation_id" required>
                                    <option value="">Select Designation</option>
                                    <?php foreach ($designations as $des): ?>
                                        <option value="<?= $des['designation_id'] ?>"
                                            data-name="<?= htmlspecialchars($des['designation_name']) ?>">
                                            <?= htmlspecialchars($des['designation_name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <input type="hidden" name="designation" id="designation" />
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label>Subject <span style="color: red">*</span></label>
                                <select class="form-control " name="subjects" id="subjects" required
                                    data-placeholder="Select Subject">
                                    <option value="">Select Subject</option>
                                    <?php foreach ($subjects as $sub): ?>
                                        <option value="<?= htmlspecialchars($sub['subject_name']) ?>">
                                            <?= htmlspecialchars($sub['subject_name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <small class="text-muted">Select a subject for this vacancy</small>
                                <div id="subjects-error" class="text-danger" style="display: none;">Please select a
                                    subject</div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label>No of Posts <span style="color: red">*</span></label>
                                <input type="number" class="form-control" name="no_of_posts" id="no_of_posts" required
                                    min="1" placeholder="Enter Number of Posts" />
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label>Status <span style="color: red">*</span></label>
                                <select class="form-control" name="status" id="status" required>
                                    <option value="">Select Status</option>
                                    <option value="Active">Active</option>
                                    <option value="Closed">Closed</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label>Description <span style="color: red">*</span></label>
                                <textarea class="form-control" name="description" id="description" required rows="4"
                                    placeholder="Enter Job Description"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" id="saveVacancyBtn">Save Vacancy</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    jQuery(document).ready(function($) {
        // Initialize chosen-select plugin if available (Ace Admin theme)
        if (typeof $.fn.chosen !== 'undefined') {
            try {
                $('.chosen-select').chosen({
                    allow_single_deselect: true,
                    width: '100%'
                });
            } catch (e) {
                console.log('Chosen initialization failed, using standard select');
            }
        }

        // Update hidden fields when designation changes
        $('#designation_id').on('change', function() {
            var selectedOption = $(this).find('option:selected');
            var selectedText = selectedOption.text();
            $('#designation').val(selectedText);
        });

        // Subjects field change handler
        $('#subjects').on('change', function() {
            if ($(this).val()) {
                $('#subjects-error').hide();
                $(this).closest('.form-group').removeClass('has-error');
            }
        });

        // Reset form when modal is closed (support both Bootstrap 3 and fallback)
        $('#vacancyModal').on('hidden.bs.modal', function() {
            resetVacancyForm();
        });

        // Manual close button handler
        $('#vacancyModal .close, #vacancyModal [data-dismiss="modal"]').on('click', function(e) {
            hideModal('vacancyModal');
            setTimeout(function() {
                resetVacancyForm();
            }, 300);
        });

        // Close modal when clicking backdrop
        $(document).on('click', '.modal-backdrop', function() {
            hideModal('vacancyModal');
            setTimeout(function() {
                resetVacancyForm();
            }, 300);
        });
    });


    function openVacancyModal() {
        resetVacancyForm();
        jQuery('#vacancyModalTitle').text('Add Vacancy');
        jQuery('#saveVacancyBtn').text('Save Vacancy');
        // Modal will open via data-toggle="modal" attribute
    }

    function resetVacancyForm() {
        // Reset the form
        document.getElementById('vacancyForm').reset();

        // Clear hidden fields
        jQuery('#vacancy_id').val('');
        jQuery('#designation').val('');
        jQuery('#subjects').val('');

        // Reset chosen-select if available
        if (typeof jQuery.fn.chosen !== 'undefined') {
            try {
                jQuery('.chosen-select').trigger('chosen:updated');
            } catch (e) {
                console.log('Chosen update failed');
            }
        }

        // Hide error messages
        jQuery('#subjects-error').hide();

        // Remove any validation states
        jQuery('#vacancyForm .form-group').removeClass('has-error');

        // Re-enable submit button
        jQuery('#saveVacancyBtn').prop('disabled', false).text('Save Vacancy');
    }

    function editVacancy(vacancy) {
        // Reset form first
        resetVacancyForm();

        // Update modal title and button
        jQuery('#vacancyModalTitle').text('Edit Vacancy');
        jQuery('#saveVacancyBtn').text('Update Vacancy');

        // Populate form fields
        jQuery('#vacancy_id').val(vacancy.vacancy_id);
        jQuery('#designation_id').val(vacancy.designation_id);
        jQuery('#designation').val(vacancy.designation);
        jQuery('#no_of_posts').val(vacancy.no_of_posts);
        jQuery('#status').val(vacancy.status);
        jQuery('#description').val(vacancy.description);

        // Show modal first
        showModal('vacancyModal');

        // Set subject after modal is shown (for better chosen compatibility)
        setTimeout(function() {
            if (vacancy.subjects) {
                // Set the value
                jQuery('#subjects').val(vacancy.subjects);

                // Update chosen-select if available
                if (typeof jQuery.fn.chosen !== 'undefined') {
                    try {
                        jQuery('#subjects').trigger('chosen:updated');
                    } catch (e) {
                        console.log('Chosen update failed, trying alternative method');
                        // Alternative method - destroy and reinitialize
                        try {
                            jQuery('#subjects').chosen('destroy');
                            jQuery('#subjects').chosen({
                                allow_single_deselect: true,
                                width: '100%'
                            });
                        } catch (e2) {
                            console.log('Chosen reinit failed');
                        }
                    }
                }
            }
        }, 100);
    }

    function showModal(modalId) {
        var $modal = jQuery('#' + modalId);

        // Try Bootstrap modal method first
        if (typeof jQuery.fn.modal !== 'undefined') {
            try {
                $modal.modal('show');
                return;
            } catch (e) {
                console.log('Bootstrap modal failed, using fallback');
            }
        }

        // Fallback method - manual modal display
        $modal.css('display', 'block');
        $modal.addClass('in');
        jQuery('body').addClass('modal-open');

        // Add backdrop
        if (jQuery('.modal-backdrop').length === 0) {
            jQuery('body').append('<div class="modal-backdrop fade in"></div>');
        }
    }

    function hideModal(modalId) {
        var $modal = jQuery('#' + modalId);

        // Try Bootstrap modal method first
        if (typeof jQuery.fn.modal !== 'undefined') {
            try {
                $modal.modal('hide');
                return;
            } catch (e) {
                console.log('Bootstrap modal hide failed, using fallback');
            }
        }

        // Fallback method
        $modal.css('display', 'none');
        $modal.removeClass('in');
        jQuery('body').removeClass('modal-open');
        jQuery('.modal-backdrop').remove();
    }

    function validateVacancyForm() {
        // Update hidden designation field before validation
        var selectedDesignation = jQuery('#designation_id').find('option:selected');
        if (selectedDesignation.val()) {
            jQuery('#designation').val(selectedDesignation.text());
        }

        // Validate all required fields
        var isValid = true;
        var firstError = null;

        jQuery('#vacancyForm [required]').each(function() {
            if (!jQuery(this).val() || jQuery(this).val() === '') {
                jQuery(this).closest('.form-group').addClass('has-error');
                if (!firstError) {
                    firstError = this;
                }
                isValid = false;
            } else {
                jQuery(this).closest('.form-group').removeClass('has-error');
            }
        });

        if (!isValid) {
            Swal.fire({
                icon: 'error',
                title: 'Validation Error',
                text: 'Please fill in all required fields'
            });

            // Focus on first error field
            if (firstError) {
                jQuery(firstError).focus();
            }

            return false;
        }

        // Disable submit button to prevent double submission
        jQuery('#saveVacancyBtn').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Saving...');

        return true;
    }

    function deleteVacancy(vacancyId) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                var form = document.createElement('form');
                form.method = 'POST';
                form.action = 'index.php?r=recruitment/deletevacancy';

                var csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_csrf';
                csrfInput.value = '<?= Yii::$app->request->getCsrfToken() ?>';
                form.appendChild(csrfInput);

                var vacancyInput = document.createElement('input');
                vacancyInput.type = 'hidden';
                vacancyInput.name = 'vacancy_id';
                vacancyInput.value = vacancyId;
                form.appendChild(vacancyInput);

                document.body.appendChild(form);
                form.submit();
            }
        });
    }

    // AJAX Search Functionality (Students/Index Style)
    function submitForm() {
        var form = document.getElementById('myForm');
        $.ajax({
            type: "POST",
            url: 'index.php?r=recruitment/vacancies',
            beforeSend: function() {
                showSpinner();
            },
            complete: function() {
                hideSpinner();
            },
            data: $(form).serialize(),
            success: function(data) {
                var $response = $('<div>').html(data);
                var tableBody = $response.find('#vacanciesTableBody').html();
                hideSpinner();
                if (tableBody) {
                    $('#vacanciesTableBody').html(tableBody);
                } else {
                    hideSpinner();
                    location.reload();
                }
            },
            error: function() {
                hideSpinner();
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to load vacancies'
                });
            }
        });
    }

    function showSpinner() {
        $('#table-spinner').show();
    }

    function hideSpinner() {
        $('#table-spinner').hide();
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