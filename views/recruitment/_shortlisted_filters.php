<!-- Search and Filter Section for Shortlisted Candidates -->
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
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label class="control-label">Search</label>
                            <input type="text" class="form-control" id="search_text" name="search_text"
                                placeholder="Search name, email..." />
                        </div>
                    </div>

                    <div class="col-sm-4">
                        <div class="form-group">
                            <label class="control-label">Vacancy</label>
                            <select class="form-control" id="vacancy_filter" name="vacancy_filter">
                                <option value="">All Vacancies</option>
                                <?php
                                $all_vacancies = Yii::$app->db->createCommand("
                                    SELECT vacancy_id, designation FROM recruitment_vacancies 
                                    WHERE school_id = :school_id
                                    ORDER BY designation ASC
                                ")->bindValue(':school_id', Yii::$app->Component->School_id())->queryAll();

                                foreach ($all_vacancies as $vac): ?>
                                    <option value="<?= $vac['vacancy_id'] ?>">
                                        <?= htmlspecialchars($vac['designation']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="col-sm-4">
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
    jQuery(document).ready(function($) {
        $('#searchBtn').on('click', function(e) {
            e.preventDefault();
            performShortlistedSearch();
        });

        $('#resetBtn').on('click', function(e) {
            e.preventDefault();
            $('#searchFilterForm')[0].reset();
            performShortlistedSearch();
        });

        $('#search_text').on('keypress', function(e) {
            if (e.which == 13) {
                e.preventDefault();
                performShortlistedSearch();
            }
        });

        $('#vacancy_filter').on('change', function() {
            performShortlistedSearch();
        });
    });

    function performShortlistedSearch() {
        $('#loadingOverlay').fadeIn();

        $.ajax({
            url: 'index.php?r=recruitment/shortlisted',
            type: 'POST',
            data: {
                _csrf: '<?= Yii::$app->request->getCsrfToken() ?>',
                search_shortlisted: 1,
                search_text: $('#search_text').val(),
                vacancy_filter: $('#vacancy_filter').val()
            },
            dataType: 'json',
            success: function(response) {
                $('#loadingOverlay').fadeOut();
                if (response.success) {
                    renderShortlistedTable(response.data);
                }
            },
            error: function() {
                $('#loadingOverlay').fadeOut();
            }
        });
    }

    function renderShortlistedTable(shortlisted) {
        var tbody = $('#shortlistedTableBody');
        tbody.empty();

        if (shortlisted.length === 0) {
            tbody.append(
                '<tr class="odd"><td valign="top" colspan="11" class="dataTables_empty">' +
                '<div class="text-center" style="padding: 30px;">' +
                '<i class="ace-icon fa fa-folder-open-o fa-3x" style="color: #ccc;"></i>' +
                '<h4 style="color: #999; margin-top: 15px;">No Records Found</h4></div></td></tr>'
            );
            return;
        }

        shortlisted.forEach(function(candidate) {
            var shortlistedDate = new Date(candidate.shortlisted_at).toLocaleDateString('en-GB');

            var row = '<tr>' +
                '<td>' + candidate.applicant_id + '</td>' +
                '<td>' + htmlEscape(candidate.first_name + ' ' + candidate.last_name) + '</td>' +
                '<td>' + htmlEscape(candidate.email) + '</td>' +
                '<td>' + htmlEscape(candidate.phone) + '</td>' +
                '<td>' + htmlEscape(candidate.designation || 'N/A') + '</td>' +
                '<td>' + htmlEscape(candidate.qualification) + '</td>' +
                '<td>' + candidate.experience_years + ' years</td>' +
                '<td>' + htmlEscape(candidate.shortlisted_by_name || 'N/A') + '</td>' +
                '<td>' + shortlistedDate + '</td>' +
                '<td>' + htmlEscape((candidate.remarks || '').substring(0, 30)) + '</td>' +
                '<td><div class="hidden-sm hidden-xs action-buttons">' +
                '<a class="red" href="javascript:void(0)" onclick="removeShortlist(' + candidate.applicant_id +
                ')">' +
                '<i class="ace-icon fa fa-trash-o bigger-130"></i></a></div></td></tr>';
            tbody.append(row);
        });
    }

    function htmlEscape(str) {
        if (!str) return '';
        return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
    }
</script>