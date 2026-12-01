<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Recruitment</a>
                </li>
                <li class="active">Interview & Selection</li>
            </ul>
            <div class="widget-toolbar">
                <span class="input-icon">
                    <button type="button" class="btn btn-sm btn-success" onclick="openInterviewModal()">
                        <i class="ace-icon fa fa-plus"></i> Schedule Interview
                    </button>
                </span>
            </div>
        </div>

        <div class="page-content">
            <form id="myForm">
                <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />
                <fieldset>
                    <div class="row" style="display: flex; align-items: center;">
                        <div class="col-sm-2">
                            <label>Search</label>
                            <input type="text" class="form-control" name="search_text"
                                placeholder="Search name, email..." value="<?= $_POST['search_text'] ?? '' ?>" />
                        </div>
                        <div class="col-sm-2">
                            <label>Result</label>
                            <select class="chosen-select" data-placeholder="Result" name="result_filter">
                                <option value="">All Results</option>
                                <option value="Pending"
                                    <?= isset($_POST['result_filter']) && $_POST['result_filter'] == 'Pending' ? 'selected' : '' ?>>
                                    Pending</option>
                                <option value="Selected"
                                    <?= isset($_POST['result_filter']) && $_POST['result_filter'] == 'Selected' ? 'selected' : '' ?>>
                                    Selected</option>
                                <option value="Rejected"
                                    <?= isset($_POST['result_filter']) && $_POST['result_filter'] == 'Rejected' ? 'selected' : '' ?>>
                                    Rejected</option>
                            </select>
                        </div>
                        <div class="col-sm-2">
                            <label>Mode</label>
                            <select class="chosen-select" data-placeholder="Mode" name="mode_filter">
                                <option value="">All Modes</option>
                                <option value="In-Person"
                                    <?= isset($_POST['mode_filter']) && $_POST['mode_filter'] == 'In-Person' ? 'selected' : '' ?>>
                                    In-Person</option>
                                <option value="Online"
                                    <?= isset($_POST['mode_filter']) && $_POST['mode_filter'] == 'Online' ? 'selected' : '' ?>>
                                    Online</option>
                                <option value="Phone"
                                    <?= isset($_POST['mode_filter']) && $_POST['mode_filter'] == 'Phone' ? 'selected' : '' ?>>
                                    Phone</option>
                            </select>
                        </div>
                        <div class="col-sm-2">
                            <label>Date From</label>
                            <input type="date" class="form-control" name="date_from"
                                value="<?= $_POST['date_from'] ?? '' ?>" />
                        </div>
                        <div class="col-sm-2">
                            <label>Date To</label>
                            <input type="date" class="form-control" name="date_to"
                                value="<?= $_POST['date_to'] ?? '' ?>" />
                        </div>
                        <div class="col-sm-1" style="display:flex;flex-direction: column;">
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

                        <table class="table table-striped table-bordered table-hover" id="interviewsTable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Candidate Name</th>
                                    <th>Applied For</th>
                                    <th>Interview Date</th>
                                    <th>Interview Time</th>
                                    <th>Mode</th>
                                    <th>Location</th>
                                    <th>Overall Score</th>
                                    <th>Result</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="interviewsTableBody">
                                <?php if (count($interviews) > 0): ?>
                                <?php foreach ($interviews as $interview): ?>
                                <tr>
                                    <td><?= $interview['interview_id'] ?></td>
                                    <td><?= htmlspecialchars($interview['applicant_name']) ?></td>
                                    <td><?= htmlspecialchars($interview['designation'] ?? 'N/A') ?></td>
                                    <td><?= date('d-m-Y', strtotime($interview['interview_date'])) ?></td>
                                    <td><?= date('h:i A', strtotime($interview['interview_time'])) ?></td>
                                    <td><?= htmlspecialchars($interview['interview_mode']) ?></td>
                                    <td><?= htmlspecialchars($interview['location'] ?? 'N/A') ?></td>
                                    <td><?= $interview['overall_score'] ?? 'N/A' ?></td>
                                    <td>
                                        <span
                                            class="badge badge-<?=
                                                                $interview['result'] == 'Selected' ? 'success' : ($interview['result'] == 'Rejected' ? 'danger' : 'warning') ?>">
                                            <?= $interview['result'] ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="hidden-sm hidden-xs action-buttons">
                                            <a class="blue" href="javascript:void(0)"
                                                onclick="viewInterview(<?= $interview['interview_id'] ?>)">
                                                <i class="ace-icon fa fa-eye bigger-130"></i>
                                            </a>
                                            <a class="green" href="javascript:void(0)"
                                                onclick='editInterview(<?= json_encode($interview) ?>)'>
                                                <i class="ace-icon fa fa-pencil bigger-130"></i>
                                            </a>
                                            <a class="red" href="javascript:void(0)"
                                                onclick="deleteInterview(<?= $interview['interview_id'] ?>)">
                                                <i class="ace-icon fa fa-trash-o bigger-130"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php else: ?>
                                <tr class="odd">
                                    <td valign="top" colspan="10" class="dataTables_empty">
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

        <!-- Interview Modal -->
        <div class="modal fade" id="interviewModal" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="interviewModalTitle">Schedule Interview</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form id="interviewForm" method="post" action="index.php?r=recruitment/interviews">
                        <div class="modal-body">
                            <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />
                            <input type="hidden" name="interview_id" id="interview_id" value="" />
                            <input type="hidden" name="applicant_id" id="applicant_id" value="" />

                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label>Select Candidate <span style="color: red">*</span></label>
                                        <select class="form-control" name="applicant_id" id="applicant_select" required>
                                            <option value="">Select Candidate</option>
                                            <?php foreach ($shortlisted_candidates as $candidate): ?>
                                            <option value="<?= $candidate['applicant_id'] ?>"
                                                data-email="<?= htmlspecialchars($candidate['email']) ?>"
                                                data-phone="<?= htmlspecialchars($candidate['phone']) ?>">
                                                <?= htmlspecialchars($candidate['first_name'] . ' ' . $candidate['last_name']) ?>
                                                - <?= htmlspecialchars($candidate['designation'] ?? 'N/A') ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>Interview Date <span style="color: red">*</span></label>
                                        <input type="date" class="form-control" name="interview_date"
                                            id="interview_date" required />
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>Interview Time <span style="color: red">*</span></label>
                                        <input type="time" class="form-control" name="interview_time"
                                            id="interview_time" required />
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>Interview Mode <span style="color: red">*</span></label>
                                        <select class="form-control" name="interview_mode" id="interview_mode" required>
                                            <option value="">Select Mode</option>
                                            <option value="In-Person">In-Person</option>
                                            <option value="Online">Online</option>
                                            <option value="Phone">Phone</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>Location/Link</label>
                                        <input type="text" class="form-control" name="location" id="location"
                                            placeholder="Enter location or online meeting link" />
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label>Panel Members</label>
                                        <textarea class="form-control" name="panel_members" id="panel_members" rows="2"
                                            placeholder="Enter panel member names (comma separated)"></textarea>
                                    </div>
                                </div>
                            </div>

                            <div id="scoringSection" style="display: none;">
                                <hr>
                                <h5>Interview Evaluation</h5>
                                <div class="row">
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label>Technical Score (out of 100)</label>
                                            <input type="number" class="form-control score-input" name="technical_score"
                                                id="technical_score" min="0" max="100" placeholder="0-100" />
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label>Communication Score (out of 100)</label>
                                            <input type="number" class="form-control score-input"
                                                name="communication_score" id="communication_score" min="0" max="100"
                                                placeholder="0-100" />
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label>Overall Score (out of 100)</label>
                                            <input type="number" class="form-control" name="overall_score"
                                                id="overall_score" min="0" max="100" placeholder="0-100" />
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label>Feedback</label>
                                            <textarea class="form-control" name="feedback" id="feedback" rows="3"
                                                placeholder="Enter interview feedback"></textarea>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label>Result <span style="color: red">*</span></label>
                                            <select class="form-control" name="result" id="result" required>
                                                <option value="Pending">Pending</option>
                                                <option value="Selected">Selected</option>
                                                <option value="Rejected">Rejected</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Save Interview</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- View Interview Details Modal -->
        <div class="modal fade" id="viewInterviewModal" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Interview Details</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" id="interviewDetailsContent">
                        <!-- Content will be populated -->
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <script>
        function openInterviewModal() {
            <?php if (count($shortlisted_candidates) == 0): ?>
            Swal.fire({
                title: 'No Shortlisted Candidates',
                text: 'There are no shortlisted candidates to schedule an interview for.',
                icon: 'info',
                confirmButtonText: 'OK'
            });
            return;
            <?php endif; ?>

            $('#interviewModalTitle').text('Schedule Interview');
            $('#interviewForm')[0].reset();
            $('#interview_id').val('');
            $('#scoringSection').hide();
            $('#interviewModal').modal('show');
        }

        function editInterview(interview) {
            $('#interviewModalTitle').text('Update Interview');
            $('#interview_id').val(interview.interview_id);
            $('#applicant_id').val(interview.applicant_id);
            $('#applicant_select').val(interview.applicant_id).prop('disabled', true);
            $('#interview_date').val(interview.interview_date);
            $('#interview_time').val(interview.interview_time);
            $('#interview_mode').val(interview.interview_mode);
            $('#location').val(interview.location);
            $('#panel_members').val(interview.panel_members);
            $('#technical_score').val(interview.technical_score);
            $('#communication_score').val(interview.communication_score);
            $('#overall_score').val(interview.overall_score);
            $('#feedback').val(interview.feedback);
            $('#result').val(interview.result);
            $('#scoringSection').show();
            $('#interviewModal').modal('show');
        }

        function viewInterview(interviewId) {
            $('#viewInterviewModal').modal('show');
            $('#interviewDetailsContent').html(
                '<p class="text-center"><i class="ace-icon fa fa-spinner fa-spin bigger-200"></i></p>');

            setTimeout(function() {
                $('#interviewDetailsContent').html('<p>Interview details would be loaded here...</p>');
            }, 500);
        }

        function deleteInterview(interviewId) {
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
                    form.action = 'index.php?r=recruitment/deleteinterview';

                    var csrfInput = document.createElement('input');
                    csrfInput.type = 'hidden';
                    csrfInput.name = '_csrf';
                    csrfInput.value = '<?= Yii::$app->request->getCsrfToken() ?>';
                    form.appendChild(csrfInput);

                    var interviewInput = document.createElement('input');
                    interviewInput.type = 'hidden';
                    interviewInput.name = 'interview_id';
                    interviewInput.value = interviewId;
                    form.appendChild(interviewInput);

                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }

        // Auto-calculate overall score
        $(document).on('input', '.score-input', function() {
            var technical = parseFloat($('#technical_score').val()) || 0;
            var communication = parseFloat($('#communication_score').val()) || 0;
            var overall = (technical + communication) / 2;
            $('#overall_score').val(overall.toFixed(2));
        });

        // Show scoring section when editing
        $('#interview_id').on('change', function() {
            if ($(this).val()) {
                $('#scoringSection').show();
            }
        });

        // AJAX Search Functionality (Students/Index Style)
        function submitForm() {
            var form = document.getElementById('myForm');
            $.ajax({
                type: "POST",
                url: 'index.php?r=recruitment/interviews',
                beforeSend: function() {
                    showSpinner();
                },
                complete: function() {
                    hideSpinner();
                },
                data: $(form).serialize(),
                success: function(data) {
                    var $response = $('<div>').html(data);
                    var tableBody = $response.find('#interviewsTableBody').html();
                    hideSpinner();
                    if (tableBody) {
                        $('#interviewsTableBody').html(tableBody);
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
                        text: 'Failed to load interviews'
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