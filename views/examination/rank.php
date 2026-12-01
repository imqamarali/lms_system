<?php

use yii\helpers\Html;

?>
<div class="main-content">
    <div class="main-content-inner">

        <div class="page-content" style="margin: 6px;padding: 0px 10px;">

            <form id="searchform"
                style="display: flex;flex-flow: row-reverse;justify-content: flex-end;align-items: center;gap: 15px;"
                onsubmit="return getAttendanceReport();">
                <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />
                <input type="hidden" name="for" value="search" />


                <!-- Export Button (Excel Export) -->
                <!-- <div class="widget-toolbar" style="padding: 8px 10px" id="export">
                    <button type="button" id="export_to_excel" data-rel="tooltip" title="Export Excel"
                        onclick="exportit()" class="fa fa-file icon-on-right bigger-110"
                        style="cursor: pointer; background: transparent; border: none;">
                    </button>
                </div> -->

                <div class="widget-toolbar" style="padding: 8px 10px">
                    <button type="submit" class="ace-icon fa fa-search icon-on-right bigger-110"
                        style="cursor: pointer; background: transparent; border: none;"></button>
                </div>

                <div style="display:flex; gap:8px; align-items:center;">

                    <select id="resultsExamFilter" name="exam_id" class="form-control chosen-select"
                        data-placeholder="Select Exam" style="max-width: 200px;">
                        <option value="">Select Exam</option>
                        <?php if (!empty($exams)): ?>
                            <?php foreach ($exams as $exam): ?>
                                <option value="<?= Html::encode($exam['id'] ?? $exam['exam_id'] ?? '') ?>">
                                    <?= Html::encode($exam['name'] ?? '') ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    <select id="resultsPaperFilter" name="paper_id" class="form-control chosen-select"
                        data-placeholder="Select Paper" style="max-width: 200px;" disabled>
                        <option value="">Select Paper</option>
                    </select>
                    <select id="resultsClassFilter" name="class" class="form-control chosen-select"
                        data-placeholder="Select Class" style="max-width: 180px;" disabled>
                        <option value="">Select Class</option>
                    </select>
                    <select id="resultsSectionFilter" name="section" class="form-control chosen-select"
                        data-placeholder="Select Section" style="max-width: 180px;" disabled>
                        <option value="">Select Section</option>
                    </select>
                    <input type="number" id="resultsMinPercentage" name="resultsMinPercentage" class="form-control"
                        placeholder="Min %" style="width:90px;" min="0" max="100" step="0.1">
                    <span style="color:#64748b;">-</span>
                    <input type="number" id="resultsMaxPercentage" name="resultsMaxPercentage" class="form-control"
                        placeholder="Max %" style="width:90px;" min="0" max="100" step="0.1">

                    <input type="hidden" min="20" class="form-control" name="display_pages" value="20"
                        placeholder="Pages to Show?" />
                </div>

            </form>

            <div class="row">
                <input type="hidden" id="current_page" name="page" value="1" />

                <div class="col-xs-12" id="table1">
                    <div align="center">No data available in table <br> <br>
                        <img src="<?= Yii::$app->request->baseUrl . "/system_images/addnewitem.svg" ?>"
                            width="150"><br><br> <span class="text-success bolds"><i class="fa fa-arrow-left"></i>
                            Search with different
                            criteria.</span>
                        <div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- jQuery Script -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    // Store exams data for paper population
    var examsData = <?= json_encode($exams ?? []) ?>;

    // Initialize chosen selects with search functionality
    $(document).ready(function() {
        if (typeof $().chosen !== 'undefined') {
            $('.chosen-select').chosen({
                allow_single_deselect: true,
                width: '100%',
                search_contains: true,
                no_results_text: "No results found"
            });
        }

        // Handle exam filter change - populate papers AND classes
        $('#resultsExamFilter').on('change', function() {
            var examId = $(this).val();
            var paperSelect = $('#resultsPaperFilter');
            var classSelect = $('#resultsClassFilter');
            var sectionSelect = $('#resultsSectionFilter');

            // Reset dependent dropdowns
            paperSelect.empty().append('<option value="">Select Paper</option>');
            classSelect.empty().append('<option value="">Select Class</option>');
            sectionSelect.empty().append('<option value="">Select Section</option>');

            if (examId) {
                // Enable paper and class selects
                paperSelect.prop('disabled', false);
                classSelect.prop('disabled', false);

                // Load papers for the selected exam
                loadPapersForExam(examId);

                // Load classes for the selected exam
                loadClassesForExam(examId);

                // Update chosen selects
                if (typeof $().chosen !== 'undefined') {
                    paperSelect.trigger('chosen:updated');
                    classSelect.trigger('chosen:updated');
                    sectionSelect.trigger('chosen:updated');
                }
            } else {
                // Disable dependent dropdowns if no exam selected
                paperSelect.prop('disabled', true);
                classSelect.prop('disabled', true);
                sectionSelect.prop('disabled', true);

                if (typeof $().chosen !== 'undefined') {
                    paperSelect.trigger('chosen:updated');
                    classSelect.trigger('chosen:updated');
                    sectionSelect.trigger('chosen:updated');
                }
            }
        });

        // Handle class filter change - populate sections
        $('#resultsClassFilter').on('change', function() {
            var classId = $(this).val();
            var sectionSelect = $('#resultsSectionFilter');

            sectionSelect.empty().append('<option value="">Select Section</option>');

            if (classId) {
                // Enable section select
                sectionSelect.prop('disabled', false);

                // Load sections for the selected class
                $.ajax({
                    url: 'index.php?r=examination/get-sections',
                    type: 'GET',
                    data: {
                        class_id: classId
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success && response.data && Array.isArray(response.data)) {
                            response.data.forEach(function(section) {
                                sectionSelect.append('<option value="' + section.id +
                                    '">' +
                                    (section.section_name || 'Section') +
                                    '</option>');
                            });
                            // Update chosen select
                            if (typeof $().chosen !== 'undefined') {
                                sectionSelect.trigger('chosen:updated');
                            }
                        }
                    },
                    error: function() {
                        console.error('Error loading sections');
                    }
                });
            } else {
                // Disable section select if no class selected
                sectionSelect.prop('disabled', true);
                if (typeof $().chosen !== 'undefined') {
                    sectionSelect.trigger('chosen:updated');
                }
            }
        });

        // Handle section, paper, and percentage filter changes - only trigger if exam is selected
        $('#resultsSectionFilter, #resultsPaperFilter, #resultsMinPercentage, #resultsMaxPercentage').on('change',
            function() {
                // Only trigger search if exam is selected
                if ($('#resultsExamFilter').val()) {
                    getAttendanceReport();
                }
            });
    });

    // Function to load papers for selected exam
    function loadPapersForExam(examId) {
        var paperSelect = $('#resultsPaperFilter');

        // Find the selected exam in the data
        var exam = examsData.find(function(e) {
            return String(e.id || e.exam_id) === String(examId);
        });

        if (exam && exam.papers && Array.isArray(exam.papers) && exam.papers.length > 0) {
            // Papers available in exam data
            exam.papers.forEach(function(paper) {
                var paperLabel = (paper.subject_name || 'Subject') + ' • ' + (paper.exam_date || '');
                paperSelect.append('<option value="' + (paper.id || paper.exam_paper_id) + '">' + paperLabel +
                    '</option>');
            });
            if (typeof $().chosen !== 'undefined') {
                paperSelect.trigger('chosen:updated');
            }
        } else {
            // Fetch papers via exam detail API
            $.ajax({
                url: 'index.php?r=examination/get-exam',
                type: 'GET',
                data: {
                    id: examId
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success && response.data) {
                        var examData = response.data;
                        if (examData.papers && Array.isArray(examData.papers) && examData.papers.length > 0) {
                            examData.papers.forEach(function(paper) {
                                var paperLabel = (paper.subject_name || 'Subject') + ' • ' + (paper
                                    .exam_date || '');
                                paperSelect.append('<option value="' + (paper.id || paper
                                    .exam_paper_id) + '">' + paperLabel + '</option>');
                            });
                            if (typeof $().chosen !== 'undefined') {
                                paperSelect.trigger('chosen:updated');
                            }
                        } else {
                            paperSelect.append('<option value="">No papers available</option>');
                            if (typeof $().chosen !== 'undefined') {
                                paperSelect.trigger('chosen:updated');
                            }
                        }
                    }
                },
                error: function() {
                    console.error('Error loading papers');
                    paperSelect.append('<option value="">Error loading papers</option>');
                    if (typeof $().chosen !== 'undefined') {
                        paperSelect.trigger('chosen:updated');
                    }
                }
            });
        }
    }

    // Function to load classes for selected exam
    function loadClassesForExam(examId) {
        var classSelect = $('#resultsClassFilter');

        $.ajax({
            url: 'index.php?r=examination/getexamclasses',
            type: 'GET',
            data: {
                exam_id: examId
            },
            dataType: 'json',
            success: function(response) {
                if (response.success && response.data && Array.isArray(response.data) && response.data.length >
                    0) {
                    response.data.forEach(function(classItem) {
                        classSelect.append('<option value="' + classItem.id + '">' +
                            (classItem.class_name || 'Class') + '</option>');
                    });
                    if (typeof $().chosen !== 'undefined') {
                        classSelect.trigger('chosen:updated');
                    }
                } else {
                    classSelect.append('<option value="">No classes available</option>');
                    if (typeof $().chosen !== 'undefined') {
                        classSelect.trigger('chosen:updated');
                    }
                }
            },
            error: function() {
                console.error('Error loading classes');
                classSelect.append('<option value="">Error loading classes</option>');
                if (typeof $().chosen !== 'undefined') {
                    classSelect.trigger('chosen:updated');
                }
            }
        });
    }

    function getAttendanceReport() {
        if (event) {
            event.preventDefault();
        }

        // Collect filter values
        var examId = $('#resultsExamFilter').val() || '';
        var paperId = $('#resultsPaperFilter').val() || '';
        var classId = $('#resultsClassFilter').val() || '';
        var sectionId = $('#resultsSectionFilter').val() || '';
        var minPercentage = $('#resultsMinPercentage').val() || '';
        var maxPercentage = $('#resultsMaxPercentage').val() || '';

        // Validate that at least exam is selected
        if (!examId) {
            $('#table1').html(`
            <div align="center" style="padding: 40px;">
                <i class="fa fa-exclamation-triangle" style="font-size: 48px; color: #f39c12;"></i>
                <br><br>
                <span class="text-warning" style="font-size: 16px;">
                    Please select an exam to view rank report.
                </span>
            </div>
        `);
            return false;
        }

        // Build form data
        var formData = {
            '_csrf': '<?= Yii::$app->request->getCsrfToken() ?>',
            'for': 'search',
            'exam_id': examId,
            'paper_id': paperId,
            'class': classId,
            'section': sectionId,
            'resultsMinPercentage': minPercentage,
            'resultsMaxPercentage': maxPercentage,
            'page': $('#current_page').val() || 1
        };

        $('#table1').html(
            '<div id="loader" style="text-align: center;"> <i class="ace-icon fa fa-spinner fa-spin blue" style="font-size: 35px"></i> </div>'
        );

        $.ajax({
            url: 'index.php?r=examination/rank',
            type: 'POST',
            data: formData,
            success: function(response) {
                $('#table1').empty();
                $('#table1').html(response);
            },
            error: function(xhr, status, error) {
                $('#table1').html(`
                <div align="center">No data available in table <br> <br>
                            <img
                                src="<?= Yii::$app->request->baseUrl . "/system_images/addnewitem.svg" ?>" width="150"><br><br> <span
                                class="text-success bolds"><i class="fa fa-arrow-left"></i> Search with different
                                criteria.</span>
                            <div>
                    </div>
                </div>`);
            }
        });

        return false;
    }

    // Export function (if needed)
    function exportit() {
        // Get current filter values
        var examId = $('#resultsExamFilter').val() || '';
        var classId = $('#resultsClassFilter').val() || '';
        var sectionId = $('#resultsSectionFilter').val() || '';

        // Build export URL with filters
        var exportUrl = 'index.php?r=examination/rank&export=excel';
        if (examId) exportUrl += '&exam_id=' + examId;
        if (classId) exportUrl += '&class=' + classId;
        if (sectionId) exportUrl += '&section=' + sectionId;

        window.location.href = exportUrl;
    }
</script>