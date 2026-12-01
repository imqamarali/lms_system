<!-- Search and Filter Section for Applicants -->
<div class="widget-box" style="margin-bottom: 10px;">
    <div class="widget-header widget-header-flat widget-header-small">
        <h5 class="widget-title">
            <i class="ace-icon fa fa-search"></i>
            Search & Filter
        </h5>
        <div class="widget-toolbar">
            <a href="#" data-action="collapse">
                <i class="ace-icon fa fa-chevron-up"></i>
            </a>
        </div>
    </div>

    <div class="widget-body">
        <div class="widget-main">
            <form id="searchFilterForm" class="form-horizontal">
                <div class="row">
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label class="control-label">Search</label>
                            <input type="text" class="form-control" id="search_text" name="search_text"
                                placeholder="Search name, email, phone..." />
                        </div>
                    </div>

                    <div class="col-sm-3">
                        <div class="form-group">
                            <label class="control-label">Vacancy</label>
                            <select class="form-control" id="vacancy_filter" name="vacancy_filter">
                                <option value="">All Vacancies</option>
                                <?php foreach ($vacancies as $vac): ?>
                                    <option value="<?= $vac['vacancy_id'] ?>">
                                        <?= htmlspecialchars($vac['designation']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="col-sm-3">
                        <div class="form-group">
                            <label class="control-label">Application Status</label>
                            <select class="form-control" id="status_filter" name="status_filter">
                                <option value="">All Status</option>
                                <option value="Pending">Pending</option>
                                <option value="Shortlisted">Shortlisted</option>
                                <option value="Selected">Selected</option>
                                <option value="Rejected">Rejected</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-sm-3">
                        <div class="form-group">
                            <label class="control-label">&nbsp;</label>
                            <div>
                                <button type="button" class="btn btn-sm btn-primary" id="searchBtn">
                                    <i class="ace-icon fa fa-search"></i> Search
                                </button>
                                <button type="button" class="btn btn-sm btn-warning" id="resetBtn">
                                    <i class="ace-icon fa fa-refresh"></i> Reset
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Loading Overlay -->
<div id="loadingOverlay"
    style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999;">
    <div
        style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center; color: white;">
        <i class="ace-icon fa fa-spinner fa-spin fa-3x"></i>
        <h3 style="margin-top: 20px;">Loading...</h3>
    </div>
</div>

<script>
    // AJAX Search for Applicants
    jQuery(document).ready(function($) {
        $('#searchBtn').on('click', function(e) {
            e.preventDefault();
            performApplicantSearch();
        });

        $('#resetBtn').on('click', function(e) {
            e.preventDefault();
            $('#searchFilterForm')[0].reset();
            performApplicantSearch();
        });

        $('#search_text').on('keypress', function(e) {
            if (e.which == 13) {
                e.preventDefault();
                performApplicantSearch();
            }
        });

        $('#vacancy_filter, #status_filter').on('change', function() {
            performApplicantSearch();
        });
    });

    function performApplicantSearch() {
        $('#loadingOverlay').fadeIn();

        $.ajax({
            url: 'index.php?r=recruitment/applicants',
            type: 'POST',
            data: {
                _csrf: '<?= Yii::$app->request->getCsrfToken() ?>',
                search_applicants: 1,
                search_text: $('#search_text').val(),
                vacancy_filter: $('#vacancy_filter').val(),
                status_filter: $('#status_filter').val()
            },
            dataType: 'json',
            success: function(response) {
                $('#loadingOverlay').fadeOut();
                if (response.success) {
                    renderApplicantsTable(response.data);
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: response.count + ' record(s) found',
                            showConfirmButton: false,
                            timer: 2000
                        });
                    }
                }
            },
            error: function() {
                $('#loadingOverlay').fadeOut();
                alert('Failed to load data');
            }
        });
    }

    function renderApplicantsTable(applicants) {
        var tbody = $('#applicantsTableBody');
        tbody.empty();

        if (applicants.length === 0) {
            tbody.append(
                '<tr class="odd"><td valign="top" colspan="9" class="dataTables_empty">' +
                '<div class="text-center" style="padding: 30px;">' +
                '<i class="ace-icon fa fa-folder-open-o fa-3x" style="color: #ccc;"></i>' +
                '<h4 style="color: #999; margin-top: 15px;">No Records Found</h4>' +
                '</div></td></tr>'
            );
            return;
        }

        applicants.forEach(function(applicant) {
            var statusClass = applicant.application_status == 'Selected' ? 'success' :
                (applicant.application_status == 'Shortlisted' ? 'info' :
                    (applicant.application_status == 'Rejected' ? 'danger' : 'warning'));

            var row = '<tr>' +
                '<td>' + applicant.applicant_id + '</td>' +
                '<td>' + htmlEscape(applicant.first_name + ' ' + applicant.last_name) + '</td>' +
                '<td>' + htmlEscape(applicant.email) + '</td>' +
                '<td>' + htmlEscape(applicant.phone) + '</td>' +
                '<td>' + htmlEscape(applicant.designation || 'N/A') + '</td>' +
                '<td>' + htmlEscape(applicant.qualification) + '</td>' +
                '<td>' + applicant.experience_years + '</td>' +
                '<td><span class="badge badge-' + statusClass + '">' + applicant.application_status +
                '</span></td>' +
                '<td>' +
                '<div class="hidden-sm hidden-xs action-buttons">' +
                '<a class="blue" href="javascript:void(0)" onclick="viewApplicant(' + applicant.applicant_id +
                ')">' +
                '<i class="ace-icon fa fa-eye bigger-130"></i></a> ' +
                '<a class="green" href="index.php?r=recruitment/addapplicant&id=' + applicant.applicant_id + '">' +
                '<i class="ace-icon fa fa-pencil bigger-130"></i></a> ' +
                '<a class="red" href="javascript:void(0)" onclick="deleteApplicant(' + applicant.applicant_id +
                ')">' +
                '<i class="ace-icon fa fa-trash-o bigger-130"></i></a>' +
                '</div></td></tr>';
            tbody.append(row);
        });
    }

    function htmlEscape(str) {
        if (!str) return '';
        return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
    }
</script>