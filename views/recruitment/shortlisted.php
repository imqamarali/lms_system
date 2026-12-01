<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Recruitment</a>
                </li>
                <li class="active">Shortlisted Candidates</li>
            </ul>
            <div class="widget-toolbar">
                <span class="input-icon">
                    <button type="button" class="btn btn-sm btn-success" onclick="openShortlistModal()">
                        <i class="ace-icon fa fa-plus"></i> Shortlist Candidate
                    </button>
                </span>
            </div>
        </div>

        <div class="page-content">
            <form id="myForm">
                <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />
                <fieldset>
                    <div class="row" style="display: flex; align-items: center;">
                        <div class="col-sm-4">
                            <label>Search</label>
                            <input type="text" class="form-control" name="search_text"
                                placeholder="Search name, email..." value="<?= $_POST['search_text'] ?? '' ?>" />
                        </div>
                        <div class="col-sm-4">
                            <label>Vacancy</label>
                            <select class="chosen-select" data-placeholder="Vacancy" name="vacancy_filter">
                                <option value="">All Vacancies</option>
                                <?php
                                $all_vacancies = Yii::$app->db->createCommand("
                                    SELECT vacancy_id, designation FROM recruitment_vacancies 
                                    WHERE school_id = :school_id
                                    AND is_deleted = 0
                                    ORDER BY designation ASC
                                ")->bindValue(':school_id', Yii::$app->Component->School_id())->queryAll();

                                foreach ($all_vacancies as $vac): ?>
                                    <option value="<?= $vac['vacancy_id'] ?>"
                                        <?= isset($_POST['vacancy_filter']) && $_POST['vacancy_filter'] == $vac['vacancy_id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($vac['designation']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-sm-3" style="display:flex;flex-direction: column;">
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

                        <table class="table table-striped table-bordered table-hover" id="shortlistedTable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Applied For</th>
                                    <th>Qualification</th>
                                    <th>Experience</th>
                                    <th>Shortlisted By</th>
                                    <th>Date</th>
                                    <th>Remarks</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="shortlistedTableBody">
                                <?php if (count($shortlisted) > 0): ?>
                                    <?php foreach ($shortlisted as $candidate): ?>
                                        <tr>
                                            <td><?= $candidate['applicant_id'] ?></td>
                                            <td><?= htmlspecialchars($candidate['first_name'] . ' ' . $candidate['last_name']) ?>
                                            </td>
                                            <td><?= htmlspecialchars($candidate['email']) ?></td>
                                            <td><?= htmlspecialchars($candidate['phone']) ?></td>
                                            <td><?= htmlspecialchars($candidate['designation'] ?? 'N/A') ?></td>
                                            <td><?= htmlspecialchars($candidate['qualification']) ?></td>
                                            <td><?= $candidate['experience_years'] ?> years</td>
                                            <td><?= htmlspecialchars($candidate['shortlisted_by_name'] ?? 'N/A') ?></td>
                                            <td><?= date('d-m-Y', strtotime($candidate['shortlisted_at'])) ?></td>
                                            <td><?= htmlspecialchars(substr($candidate['remarks'], 0, 30)) ?><?= strlen($candidate['remarks']) > 30 ? '...' : '' ?>
                                            </td>
                                            <td>
                                                <div class="hidden-sm hidden-xs action-buttons">
                                                    <a class="red" href="javascript:void(0)"
                                                        onclick="removeShortlist(<?= $candidate['applicant_id'] ?>)">
                                                        <i class="ace-icon fa fa-trash-o bigger-130"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr class="odd">
                                        <td valign="top" colspan="11" class="dataTables_empty">
                                            <?php include('nothingfound.php'); ?>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Shortlist Modal -->
        <div class="modal fade" id="shortlistModal" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Shortlist Candidate</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form id="shortlistForm" method="post" action="index.php?r=recruitment/shortlisted">
                        <div class="modal-body">
                            <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />
                            <input type="hidden" name="shortlist_applicant" value="1" />

                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label>Select Applicant <span style="color: red">*</span></label>
                                        <select class="form-control" name="applicant_id" id="applicant_id" required>
                                            <option value="">Select Applicant</option>
                                            <?php foreach ($pending_applicants as $applicant): ?>
                                                <option value="<?= $applicant['applicant_id'] ?>">
                                                    <?= htmlspecialchars($applicant['first_name'] . ' ' . $applicant['last_name']) ?>
                                                    - <?= htmlspecialchars($applicant['designation'] ?? 'N/A') ?>
                                                    (<?= htmlspecialchars($applicant['email']) ?>)
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label>Remarks</label>
                                        <textarea class="form-control" name="remarks" rows="3"
                                            placeholder="Enter any remarks for shortlisting this candidate"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Shortlist Candidate</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <script>
            function openShortlistModal() {
                <?php if (count($pending_applicants) == 0): ?>
                    Swal.fire({
                        title: 'No Pending Applicants',
                        text: 'There are no pending applicants to shortlist.',
                        icon: 'info',
                        confirmButtonText: 'OK'
                    });
                    return;
                <?php endif; ?>

                $('#shortlistForm')[0].reset();
                $('#shortlistModal').modal('show');
            }

            function removeShortlist(applicantId) {
                Swal.fire({
                    title: 'Are you sure?',
                    text: "This will remove the candidate from shortlist!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, remove it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        var form = document.createElement('form');
                        form.method = 'POST';
                        form.action = 'index.php?r=recruitment/shortlisted';

                        var csrfInput = document.createElement('input');
                        csrfInput.type = 'hidden';
                        csrfInput.name = '_csrf';
                        csrfInput.value = '<?= Yii::$app->request->getCsrfToken() ?>';
                        form.appendChild(csrfInput);

                        var removeInput = document.createElement('input');
                        removeInput.type = 'hidden';
                        removeInput.name = 'remove_shortlist';
                        removeInput.value = '1';
                        form.appendChild(removeInput);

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
                    url: 'index.php?r=recruitment/shortlisted',
                    beforeSend: function() {
                        showSpinner();
                    },
                    complete: function() {
                        hideSpinner();
                    },
                    data: $(form).serialize(),
                    success: function(data) {
                        var $response = $('<div>').html(data);
                        var tableBody = $response.find('#shortlistedTableBody').html();
                        hideSpinner();
                        if (tableBody) {
                            $('#shortlistedTableBody').html(tableBody);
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
                            text: 'Failed to load shortlisted candidates'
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