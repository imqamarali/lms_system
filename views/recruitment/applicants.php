<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Recruitment</a>
                </li>
                <li class="active">Applicants</li>
            </ul>
            <div class="widget-toolbar">
                <span class="input-icon">
                    <a href="<?= Yii::$app->urlManager->createUrl(['recruitment/addapplicant']) ?>">
                        <button type="button" class="btn btn-sm btn-success">
                            <i class="ace-icon fa fa-plus"></i> Add Applicant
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
                            <input type="text" class="form-control" name="search_text"
                                placeholder="Search name, email, phone..." value="<?= $_POST['search_text'] ?? '' ?>" />
                        </div>
                        <div class="col-sm-3">
                            <label>Vacancy</label>
                            <select class="chosen-select" data-placeholder="Vacancy" name="vacancy_filter">
                                <option value="">All Vacancies</option>
                                <?php foreach ($vacancies as $vac): ?>
                                <option value="<?= htmlspecialchars($vac['vacancy_id']) ?>"
                                    <?= isset($_POST['vacancy_filter']) && $_POST['vacancy_filter'] == $vac['vacancy_id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($vac['designation']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <label>Status</label>
                            <select class="chosen-select" data-placeholder="Status" name="status_filter">
                                <option value="">All Status</option>
                                <option value="Pending"
                                    <?= isset($_POST['status_filter']) && $_POST['status_filter'] == 'Pending' ? 'selected' : '' ?>>
                                    Pending</option>
                                <option value="Shortlisted"
                                    <?= isset($_POST['status_filter']) && $_POST['status_filter'] == 'Shortlisted' ? 'selected' : '' ?>>
                                    Shortlisted</option>
                                <option value="Selected"
                                    <?= isset($_POST['status_filter']) && $_POST['status_filter'] == 'Selected' ? 'selected' : '' ?>>
                                    Selected</option>
                                <option value="Rejected"
                                    <?= isset($_POST['status_filter']) && $_POST['status_filter'] == 'Rejected' ? 'selected' : '' ?>>
                                    Rejected</option>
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

                        <table class="table table-striped table-bordered table-hover" id="applicantsTable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Designation Applied</th>
                                    <th>Qualification</th>
                                    <th>Experience (Years)</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="applicantsTableBody">
                                <?php if (count($applicants) < 1): ?>
                                <tr class="odd">
                                    <td valign="top" colspan="9" class="dataTables_empty">
                                        <?php include('nothingfound.php'); ?>
                                    </td>
                                </tr>
                                <?php endif; ?>
                                <?php $index = 1;
                                foreach ($applicants as $applicant): ?>
                                <tr>
                                    <td class="center"><?= $index++ ?></td>
                                    <td><?= htmlspecialchars($applicant['first_name'] . ' ' . $applicant['last_name']) ?>
                                    </td>
                                    <td><?= htmlspecialchars($applicant['email']) ?></td>
                                    <td><?= htmlspecialchars($applicant['phone']) ?></td>
                                    <td><?= htmlspecialchars($applicant['designation'] ?? 'N/A') ?></td>
                                    <td><?= htmlspecialchars($applicant['qualification']) ?></td>
                                    <td><?= $applicant['experience_years'] ?></td>
                                    <td>
                                        <span
                                            class="badge badge-<?= $applicant['application_status'] == 'Selected' ? 'success' : ($applicant['application_status'] == 'Shortlisted' ? 'info' : ($applicant['application_status'] == 'Rejected' ? 'danger' : 'warning')) ?>">
                                            <?= $applicant['application_status'] ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="hidden-sm hidden-xs action-buttons">
                                            <a class="blue" href="javascript:void(0)"
                                                onclick="viewApplicant(<?= $applicant['applicant_id'] ?>)">
                                                <i class="ace-icon fa fa-eye bigger-130"></i>
                                            </a>
                                            <a class="green"
                                                href="index.php?r=recruitment/addapplicant&id=<?= $applicant['applicant_id'] ?>">
                                                <i class="ace-icon fa fa-pencil bigger-130"></i>
                                            </a>
                                            <a class="red" href="javascript:void(0)"
                                                onclick="deleteApplicant(<?= $applicant['applicant_id'] ?>)">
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

<!-- View Applicant Modal -->
<div class="modal fade" id="viewApplicantModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document" style="width: 90%; max-width: 1200px;">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #337ab7; color: white; padding: 15px 20px;">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                    style="color: white; opacity: 0.8;">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title"><i class="ace-icon fa fa-user-circle"></i> Applicant Details</h4>
            </div>
            <div class="modal-body" id="applicantDetailsContent"
                style="padding: 0; max-height: calc(100vh - 160px); overflow-y: auto;">
                <!-- Content will be loaded via AJAX -->
            </div>
            <div class="modal-footer" style="padding: 10px 20px;">
                <button type="button" class="btn btn-default" data-dismiss="modal"
                    onclick="hideModal('viewApplicantModal')">
                    <i class="ace-icon fa fa-times"></i> Close
                </button>
            </div>
        </div>
    </div>
</div>

<script>
jQuery(document).ready(function($) {
    // Close button handlers
    $('#viewApplicantModal .close, #viewApplicantModal [data-dismiss="modal"]').on('click', function(e) {
        hideModal('viewApplicantModal');
    });

    // Close modal when clicking backdrop
    $(document).on('click', '.modal-backdrop', function() {
        hideModal('viewApplicantModal');
    });
});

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

function viewApplicant(applicantId) {
    // Show loading spinner
    jQuery('#applicantDetailsContent').html(
        '<div class="text-center" style="padding: 40px;"><i class="ace-icon fa fa-spinner fa-spin blue" style="font-size: 48px;"></i><p style="margin-top: 20px;">Loading applicant details...</p></div>'
    );

    // Show modal
    showModal('viewApplicantModal');

    // Load applicant details via AJAX
    jQuery.ajax({
        url: 'index.php?r=recruitment/viewapplicant',
        type: 'POST',
        data: {
            applicant_id: applicantId,
            _csrf: '<?= Yii::$app->request->getCsrfToken() ?>'
        },
        success: function(response) {
            jQuery('#applicantDetailsContent').html(response);
        },
        error: function(xhr, status, error) {
            jQuery('#applicantDetailsContent').html(
                '<div class="alert alert-danger"><i class="ace-icon fa fa-exclamation-triangle"></i> Failed to load applicant details. Please try again.</div>'
            );
            console.error('Error loading applicant:', error);
        }
    });
}

function deleteApplicant(applicantId) {
    Swal.fire({
        title: 'Are you sure?',
        text: "This will delete the applicant and all related documents!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            var form = document.createElement('form');
            form.method = 'POST';
            form.action = 'index.php?r=recruitment/deleteapplicant';

            var csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_csrf';
            csrfInput.value = '<?= Yii::$app->request->getCsrfToken() ?>';
            form.appendChild(csrfInput);

            var applicantInput = document.createElement('input');
            applicantInput.type = 'hidden';
            applicantInput.name = 'applicant_id';
            applicantInput.value = applicantId;
            form.appendChild(applicantInput);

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
        url: 'index.php?r=recruitment/applicants',
        beforeSend: function() {
            showSpinner();
        },
        complete: function() {
            hideSpinner();
        },
        data: $(form).serialize(),
        success: function(data) {
            var $response = $('<div>').html(data);
            var tableBody = $response.find('#applicantsTableBody').html();
            hideSpinner();
            if (tableBody) {
                $('#applicantsTableBody').html(tableBody);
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
                text: 'Failed to load applicants'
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