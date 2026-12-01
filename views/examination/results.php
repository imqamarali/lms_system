<?php

use yii\helpers\Html;

?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
.results-filter-bar {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 16px;
}

.results-table thead th {
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    background: #f1f5f9;
    color: #475569;
}

.results-table tbody td {
    font-size: 12px;
    vertical-align: middle;
}

.session-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 999px;
    background: #eef2ff;
    color: #4338ca;
    border: 1px solid #c7d2fe;
    font-weight: 600;
    font-size: 12px;
}

.session-chip i {
    font-size: 14px;
}

.position-holder-item {
    transition: all 0.2s ease;
}

.position-holder-item:hover {
    transform: translateX(4px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.results-filter-bar {
    padding: 12px;
    background: #f8fafc;
    border-radius: 8px;
    margin-bottom: 16px;
}

.results-filter-bar .form-control {
    font-size: 13px;
}

@media (max-width: 768px) {
    .results-filter-bar {
        flex-direction: column;
    }

    .results-filter-bar .form-control,
    .results-filter-bar input,
    .results-filter-bar button {
        width: 100%;
        margin-bottom: 8px;
    }
}

.results-loading-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(255, 255, 255, 0.85);
    backdrop-filter: blur(4px);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 9999;
    transition: opacity 0.3s ease;
}

.results-loading-overlay.active {
    display: flex;
}

.results-loading-content {
    text-align: center;
    background: #ffffff;
    padding: 32px 40px;
    border-radius: 12px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
    max-width: 300px;
}

.results-loading-spinner {
    width: 50px;
    height: 50px;
    border: 4px solid #e2e8f0;
    border-top-color: #3b82f6;
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
    margin: 0 auto 20px;
}

@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}

.results-loading-text {
    font-size: 15px;
    font-weight: 600;
    color: #1e293b;
    margin: 0;
}

.results-loading-subtext {
    font-size: 12px;
    color: #64748b;
    margin-top: 8px;
}

.results-table-container {
    position: relative;
    min-height: 200px;
}

.results-table-loading {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(255, 255, 255, 0.9);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 10;
    border-radius: 4px;
}

.results-table-loading.active {
    display: flex;
}

.results-table-spinner {
    width: 40px;
    height: 40px;
    border: 3px solid #e2e8f0;
    border-top-color: #3b82f6;
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
}
</style>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php?r=examination/dashboard">Examinations</a>
                </li>
                <li class="active">Results & Publishing</li>
            </ul>
            <div class="nav-search" style="display:flex; gap:10px; align-items:center;">
                <button class="btn btn-primary btn-sm" onclick="showResultForm()">
                    <i class="fa fa-plus-circle"></i> Record Result
                </button>
            </div>
        </div>

        <div class="page-content">
            <div class="widget-box">
                <div class="widget-header widget-header-blue">
                    <h4 class="widget-title lighter">
                        <i class="ace-icon fa fa-bar-chart"></i>
                        Examination Results
                    </h4>
                </div>
                <div class="widget-body">
                    <div class="widget-main">
                        <div class="results-filter-bar">
                            <select id="resultsExamFilter" class="form-control" style="max-width: 200px;">
                                <option value="">All Exams</option>
                                <?php foreach ($exams as $exam): ?>
                                <option value="<?= Html::encode($exam['id']) ?>"><?= Html::encode($exam['name']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                            <select id="resultsPaperFilter" class="form-control" style="max-width: 200px;">
                                <option value="">All Papers</option>
                            </select>
                            <select id="resultsClassFilter" class="form-control" style="max-width: 180px;">
                                <option value="">All Classes</option>
                                <?php foreach ($classes as $class): ?>
                                <option value="<?= Html::encode($class['id']) ?>">
                                    <?= Html::encode($class['class_name']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                            <select id="resultsSectionFilter" class="form-control" style="max-width: 180px;">
                                <option value="">All Sections</option>
                            </select>
                            <div style="display:flex; gap:8px; align-items:center;">
                                <input type="number" id="resultsMinPercentage" class="form-control" placeholder="Min %"
                                    style="width:90px;" min="0" max="100" step="0.1">
                                <span style="color:#64748b;">-</span>
                                <input type="number" id="resultsMaxPercentage" class="form-control" placeholder="Max %"
                                    style="width:90px;" min="0" max="100" step="0.1">
                            </div>
                            <button class="btn btn-default btn-sm" onclick="reloadResults()">
                                <i class="fa fa-refresh"></i> Refresh
                            </button>
                            <button class="btn btn-warning btn-sm" onclick="clearFilters()">
                                <i class="fa fa-times"></i> Clear
                            </button>
                        </div>

                        <div class="row" style="margin-bottom:20px;">
                            <div class="col-md-8">
                                <div class="table-responsive results-table-container">
                                    <div class="results-table-loading" id="resultsTableLoading">
                                        <div class="results-table-spinner"></div>
                                    </div>
                                    <table class="table table-striped table-bordered results-table" id="resultsTable">
                                        <thead>
                                            <tr>
                                                <th>Exam</th>
                                                <th>Student</th>
                                                <th>Class / Section</th>
                                                <th>Subject</th>
                                                <th>Marks</th>
                                                <th>Recorded</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="widget-box">
                                    <div class="widget-header widget-header-flat">
                                        <h4 class="widget-title lighter">
                                            <i class="ace-icon fa fa-trophy"></i>
                                            Position Holders
                                        </h4>
                                    </div>
                                    <div class="widget-body">
                                        <div class="widget-main" style="padding:16px;">
                                            <div id="positionHoldersContainer">
                                                <div class="text-center text-muted" style="padding:40px 20px;">
                                                    <i class="fa fa-trophy" style="font-size:48px; opacity:0.3;"></i>
                                                    <p style="margin-top:12px;">Select filters to view position holders
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Loading Overlay -->
<div class="results-loading-overlay" id="resultsLoadingOverlay">
    <div class="results-loading-content">
        <div class="results-loading-spinner"></div>
        <p class="results-loading-text">Loading Results</p>
        <p class="results-loading-subtext">Applying filters...</p>
    </div>
</div>

<div id="results-exams-data" style="display:none;">
    <?= json_encode($exams, JSON_UNESCAPED_UNICODE) ?>
</div>
<div id="results-classes-data" style="display:none;">
    <?= json_encode($classes, JSON_UNESCAPED_UNICODE) ?>
</div>

<script>
const preselectExamId =
    <?= json_encode((int)(Yii::$app->request->post('exam_id') ?? Yii::$app->request->get('exam_id') ?? 0)) ?>;
const examsResultStore = JSON.parse(document.getElementById('results-exams-data').textContent || '[]');
const classesResultStore = JSON.parse(document.getElementById('results-classes-data').textContent || '[]');
let resultsData = [];
let positionHoldersData = [];

function showLoading() {
    const overlay = document.getElementById('resultsLoadingOverlay');
    const tableLoading = document.getElementById('resultsTableLoading');
    if (overlay) overlay.classList.add('active');
    if (tableLoading) tableLoading.classList.add('active');
}

function hideLoading() {
    const overlay = document.getElementById('resultsLoadingOverlay');
    const tableLoading = document.getElementById('resultsTableLoading');
    if (overlay) overlay.classList.remove('active');
    if (tableLoading) tableLoading.classList.remove('active');
}

async function reloadResults() {
    const examId = document.getElementById('resultsExamFilter').value || '';
    const paperId = document.getElementById('resultsPaperFilter').value || '';
    const classId = document.getElementById('resultsClassFilter').value || '';
    const sectionId = document.getElementById('resultsSectionFilter').value || '';
    const minPercentage = document.getElementById('resultsMinPercentage').value || '';
    const maxPercentage = document.getElementById('resultsMaxPercentage').value || '';

    // Show loading indicator
    showLoading();

    const params = new URLSearchParams();
    if (examId) params.append('exam_id', examId);
    if (paperId) params.append('paper_id', paperId);
    if (classId) params.append('class_id', classId);
    if (sectionId) params.append('section_id', sectionId);
    if (minPercentage) params.append('min_percentage', minPercentage);
    if (maxPercentage) params.append('max_percentage', maxPercentage);

    try {
        // Add a small delay to show loading animation smoothly
        await new Promise(resolve => setTimeout(resolve, 300));

        const url = 'index.php?r=examination/get-results' + (params.toString() ? '&' + params.toString() : '');
        const data = await fetchJson(url);

        if (data.success) {
            resultsData = data.data || [];
            positionHoldersData = data.positionHolders || [];
            renderResults();
            renderPositionHolders();
        } else {
            Swal.fire('Error', data.message || 'Unable to load results', 'error');
        }
    } catch (err) {
        Swal.fire('Error', err.message || 'Network error', 'error');
    } finally {
        // Hide loading indicator
        hideLoading();
    }
}

function clearFilters() {
    document.getElementById('resultsExamFilter').value = '';
    document.getElementById('resultsPaperFilter').value = '';
    document.getElementById('resultsPaperFilter').innerHTML = '<option value="">All Papers</option>';
    document.getElementById('resultsClassFilter').value = '';
    document.getElementById('resultsSectionFilter').value = '';
    document.getElementById('resultsSectionFilter').innerHTML = '<option value="">All Sections</option>';
    document.getElementById('resultsMinPercentage').value = '';
    document.getElementById('resultsMaxPercentage').value = '';
    reloadResults();
}

function renderResults() {
    const tbody = document.querySelector('#resultsTable tbody');
    if (!tbody) return;

    // Clear existing content
    tbody.innerHTML = '';

    if (!resultsData.length) {
        tbody.innerHTML =
            `<tr><td colspan="9" class="text-center text-muted" style="padding:40px;">No results found.</td></tr>`;
        return;
    }

    let html = '';
    resultsData.forEach(result => {
        const examDate = result.exam_date ? new Date(result.exam_date).toLocaleDateString() : '-';
        const addedAt = result.added_at ? new Date(result.added_at).toLocaleString() : '-';
        const percentage = result.percentage !== null && result.percentage !== undefined ? parseFloat(result
            .percentage).toFixed(1) : '-';
        const classSection = [result.class_name || '', result.section_name || ''].filter(Boolean).join(' / ') ||
            '-';
        const marksDisplay = (result.obtained_marks !== null && result.obtained_marks !== undefined ?
            `${escapeHtml(result.obtained_marks)}${result.total_marks ? ' / ' + escapeHtml(result.total_marks) : ''}` :
            '-');

        html += `<tr>
                <td>
                    <strong>${escapeHtml(result.exam_name)}</strong><br>
                    <span style="font-size:11px; color:#94a3b8;">${examDate}</span>
                </td>
                <td>
                    ${escapeHtml(result.student_name)}<br>
                    <span style="font-size:11px; color:#94a3b8;">${escapeHtml(result.student_id_code || '')}</span>
                </td>
                <td>${escapeHtml(classSection)}</td>
                <td>${escapeHtml(result.subject_name || 'All Papers')}</td>
                <td>${marksDisplay}
                    ${percentage !== '-' 
                        ? `<span class="label ${parseFloat(percentage) >= 80 ? 'label-success' : parseFloat(percentage) >= 60 ? 'label-info' : parseFloat(percentage) >= 40 ? 'label-warning' : 'label-danger'}">${percentage}%</span>`
                        : '-'}
                        ${escapeHtml(result.grade || '-')}</td>
                <td>${addedAt}</td>
                
            </tr>`;
    });
    // <td style="text-align:right;">
    //     <button class="btn btn-xs btn-warning" onclick="showResultForm(${result.id})">
    //         <i class="fa fa-pencil"></i>
    //     </button>
    //     <button class="btn btn-xs btn-danger" onclick="deleteResult(${result.id})">
    //         <i class="fa fa-trash"></i>
    //     </button>
    // </td>
    tbody.innerHTML = html;
}

function renderPositionHolders() {
    const container = document.getElementById('positionHoldersContainer');
    if (!container) return;

    // Clear existing content
    container.innerHTML = '';

    if (!positionHoldersData.length) {
        container.innerHTML = `
            <div class="text-center text-muted" style="padding:40px 20px;">
                <i class="fa fa-trophy" style="font-size:48px; opacity:0.3;"></i>
                <p style="margin-top:12px;">No position holders found</p>
            </div>
        `;
        return;
    }

    let html = '<div style="display:flex; flex-direction:column; gap:12px;">';
    positionHoldersData.forEach((holder, index) => {
        const position = index + 1;
        const percentage = holder.percentage !== null && holder.percentage !== undefined ? parseFloat(holder
            .percentage).toFixed(1) : '0.0';
        const medalClass = position === 1 ? 'fa-trophy' : position === 2 ? 'fa-medal' : position === 3 ?
            'fa-award' : 'fa-certificate';
        const medalColor = position === 1 ? '#f59e0b' : position === 2 ? '#6b7280' : position === 3 ?
            '#cd7f32' : '#94a3b8';

        html += `
            <div style="display:flex; align-items:center; gap:12px; padding:12px; background:#f8fafc; border-radius:8px; border-left:4px solid ${medalColor};">
                <div style="width:40px; height:40px; border-radius:50%; background:linear-gradient(135deg, ${medalColor}15 0%, ${medalColor}08 100%); display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                    <i class="fa ${medalClass}" style="color:${medalColor}; font-size:18px;"></i>
                </div>
                <div style="flex:1; min-width:0;">
                    <div style="font-weight:600; font-size:13px; color:#0f172a; margin-bottom:4px;">
                        #${position} - ${escapeHtml(holder.student_name)}
                    </div>
                    <div style="font-size:11px; color:#64748b; display:flex; gap:8px; flex-wrap:wrap;">
                        <span><i class="fa fa-book"></i> ${escapeHtml(holder.subject_name || 'All Papers')}</span>
                        <span><i class="fa fa-check-circle"></i> ${escapeHtml(holder.obtained_marks || 0)} / ${escapeHtml(holder.total_marks || 0)}</span>
                        <span><i class="fa fa-percent"></i> ${percentage}%</span>
                    </div>
                </div>
            </div>
        `;
    });
    html += '</div>';
    container.innerHTML = html;
}

document.addEventListener('DOMContentLoaded', async () => {
    const filter = document.getElementById('resultsExamFilter');
    if (preselectExamId && filter) {
        filter.value = String(preselectExamId);
        // Populate papers for preselected exam
        const exam = examsResultStore.find(ex => Number(ex.id) === Number(preselectExamId));
        const paperSelect = document.getElementById('resultsPaperFilter');
        if (exam && Array.isArray(exam.papers)) {
            paperSelect.innerHTML = '<option value="">All Papers</option>' +
                exam.papers.map(paper =>
                    `<option value="${paper.id}">${escapeHtml(paper.subject_name || 'Subject')} • ${escapeHtml(paper.exam_date || '')}</option>`
                ).join('');
        }
        await reloadResults();
        // Open evaluation form with preselected exam
        showResultForm();
    } else {
        reloadResults();
    }
});

function showResultForm(resultId = null) {
    const examOptions = examsResultStore.map(exam => `<option value="${exam.id}">${escapeHtml(exam.name)}</option>`)
        .join('');

    const formHtml = `
            <div style="text-align:left;">
                <div class="form-group">
                    <label>Exam <span class="text-danger">*</span></label>
                    <select id="result_exam" class="form-control">
                        <option value="">Select Exam</option>
                        ${examOptions}
                    </select>
                </div>
                <div class="form-group">
                    <label>Paper / Subject</label>
                    <select id="result_paper" class="form-control">
                        <option value="">All Papers</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Student <span class="text-danger">*</span></label>
                    <select id="result_student" class="form-control">
                        <option value="">Select Student</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Marks & Grade</label>
                    <div style="display:flex; gap:10px;">
                        <input type="number" id="result_marks" class="form-control" placeholder="Obtained Marks">
                        <input type="text" id="result_grade" class="form-control" placeholder="Grade">
                    </div>
                </div>
                <div class="form-group">
                    <label>Remarks</label>
                    <textarea id="result_remarks" class="form-control" rows="2"></textarea>
                </div>
                <div class="form-group">
                    <label style="display:flex; align-items:center; gap:6px;">
                        <input type="checkbox" id="result_absent"> Mark as Absent
                    </label>
                </div>
            </div>
        `;

    Swal.fire({
        title: resultId ? '<i class="fa fa-pencil"></i> Update Result' :
            '<i class="fa fa-plus-circle"></i> Record Result',
        html: formHtml,
        width: 620,
        showCancelButton: true,
        confirmButtonText: resultId ? 'Update Result' : 'Save Result',
        didOpen: async () => {
            const examSelect = document.getElementById('result_exam');
            const paperSelect = document.getElementById('result_paper');
            const studentSelect = document.getElementById('result_student');

            examSelect.addEventListener('change', async () => {
                await populateExamPapers(examSelect.value, paperSelect);
                await populateExamStudents(examSelect.value, studentSelect);
            });

            if (resultId) {
                const result = resultsData.find(r => Number(r.id) === Number(resultId));
                if (result) {
                    examSelect.value = result.exam_id;
                    await populateExamPapers(result.exam_id, paperSelect, result.exam_paper_id);
                    await populateExamStudents(result.exam_id, studentSelect, result.student_id);
                    document.getElementById('result_marks').value = result.obtained_marks ?? '';
                    document.getElementById('result_grade').value = result.grade ?? '';
                    document.getElementById('result_remarks').value = result.remarks ?? '';
                    document.getElementById('result_absent').checked = !!Number(result.is_absent);
                }
            } else if (preselectExamId) {
                examSelect.value = String(preselectExamId);
                await populateExamPapers(preselectExamId, paperSelect);
                await populateExamStudents(preselectExamId, studentSelect);
            }
        },
        preConfirm: () => {
            const examId = document.getElementById('result_exam').value;
            const studentId = document.getElementById('result_student').value;
            if (!examId || !studentId) {
                Swal.showValidationMessage('Exam and student are required.');
                return false;
            }

            return {
                result_id: resultId,
                exam_id: examId,
                exam_paper_id: document.getElementById('result_paper').value || '',
                student_id: studentId,
                obtained_marks: document.getElementById('result_marks').value,
                grade: document.getElementById('result_grade').value,
                remarks: document.getElementById('result_remarks').value,
                is_absent: document.getElementById('result_absent').checked ? 1 : 0
            };
        }
    }).then(result => {
        if (result.isConfirmed && result.value) {
            saveResult(result.value);
        }
    });
}

async function populateExamPapers(examId, selectEl, selectedValue = null) {
    selectEl.innerHTML = '<option value="">Loading...</option>';
    if (!examId) {
        selectEl.innerHTML = '<option value="">All Papers</option>';
        return;
    }

    const exam = examsResultStore.find(ex => Number(ex.id) === Number(examId));
    if (!exam || !Array.isArray(exam.papers)) {
        selectEl.innerHTML = '<option value="">All Papers</option>';
        return;
    }

    selectEl.innerHTML = '<option value="">All Papers</option>' +
        exam.papers.map(paper =>
            `<option value="${paper.id}">${escapeHtml(paper.subject_name || 'Subject')} • ${escapeHtml(paper.exam_date || '')}</option>`
        ).join('');

    if (selectedValue) {
        selectEl.value = selectedValue;
    }
}

async function populateExamStudents(examId, selectEl, selectedValue = null) {
    selectEl.innerHTML = '<option value="">Loading students...</option>';
    if (!examId) {
        selectEl.innerHTML = '<option value="">Select Exam first</option>';
        return;
    }

    try {
        const exam = examsResultStore.find(ex => Number(ex.id) === Number(examId));
        const firstPaper = exam && exam.papers && exam.papers.length ? exam.papers[0] : null;
        if (!firstPaper) {
            selectEl.innerHTML = '<option value="">No scheduled papers</option>';
            return;
        }
        const classId = firstPaper.class_id;
        const sectionId = firstPaper.section_id;
        const data = await fetchJson(
            `index.php?r=examination/get-students&class_id=${classId}${sectionId ? '&section_id=' + sectionId : ''}`
        );
        if (data.success) {
            if (!data.data.length) {
                selectEl.innerHTML = '<option value="">No students enrolled</option>';
            } else {
                selectEl.innerHTML = '<option value="">Select Student</option>' +
                    data.data.map(student =>
                        `<option value="${student.student_id}">${escapeHtml(student.student_name)} (${escapeHtml(student.student_id_code || '')})</option>`
                    ).join('');
                if (selectedValue) {
                    selectEl.value = selectedValue;
                }
            }
        } else {
            selectEl.innerHTML = '<option value="">Failed to load</option>';
        }
    } catch (err) {
        selectEl.innerHTML = '<option value="">Error</option>';
    }
}

function saveResult(payload) {
    Swal.fire({
        title: 'Saving...',
        didOpen: () => Swal.showLoading(),
        allowOutsideClick: false
    });

    $.ajax({
        url: 'index.php?r=examination/save-result',
        type: 'POST',
        data: Object.assign({}, payload, {
            _csrf: yii.getCsrfToken()
        }),
        dataType: 'json',
        success: function(response) {
            Swal.close();
            if (response.success) {
                Swal.fire('Success', response.message, 'success');
                reloadResults();
            } else {
                Swal.fire('Error', response.message || 'Unable to save result', 'error');
            }
        },
        error: function() {
            Swal.close();
            Swal.fire('Error', 'Network error while saving result', 'error');
        }
    });
}

function deleteResult(resultId) {
    Swal.fire({
        title: 'Delete result?',
        text: 'This action cannot be undone.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Delete'
    }).then(result => {
        if (result.isConfirmed) {
            $.ajax({
                url: 'index.php?r=examination/delete-result',
                type: 'POST',
                data: {
                    result_id: resultId,
                    _csrf: yii.getCsrfToken()
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire('Deleted', response.message, 'success');
                        reloadResults();
                    } else {
                        Swal.fire('Error', response.message || 'Failed to delete result', 'error');
                    }
                }
            });
        }
    });
}

function escapeHtml(value) {
    if (value === null || value === undefined) return '';
    return String(value)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

async function fetchJson(url) {
    const response = await fetch(url, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    });
    if (!response.ok) {
        throw new Error('Network response was not ok');
    }
    return response.json();
}

// Filter event listeners
document.getElementById('resultsExamFilter').addEventListener('change', async function() {
    const examId = this.value;
    const paperSelect = document.getElementById('resultsPaperFilter');

    if (examId) {
        const exam = examsResultStore.find(ex => Number(ex.id) === Number(examId));
        if (exam && Array.isArray(exam.papers)) {
            paperSelect.innerHTML = '<option value="">All Papers</option>' +
                exam.papers.map(paper =>
                    `<option value="${paper.id}">${escapeHtml(paper.subject_name || 'Subject')} • ${escapeHtml(paper.exam_date || '')}</option>`
                ).join('');
        } else {
            paperSelect.innerHTML = '<option value="">All Papers</option>';
        }
    } else {
        paperSelect.innerHTML = '<option value="">All Papers</option>';
    }

    reloadResults();
});

document.getElementById('resultsPaperFilter').addEventListener('change', reloadResults);

document.getElementById('resultsClassFilter').addEventListener('change', async function() {
    const classId = this.value;
    const sectionSelect = document.getElementById('resultsSectionFilter');

    if (classId) {
        try {
            const data = await fetchJson(`index.php?r=examination/get-sections&class_id=${classId}`);
            if (data.success && data.data) {
                sectionSelect.innerHTML = '<option value="">All Sections</option>' +
                    data.data.map(section =>
                        `<option value="${section.id}">${escapeHtml(section.section_name || '')}</option>`
                    ).join('');
            } else {
                sectionSelect.innerHTML = '<option value="">All Sections</option>';
            }
        } catch (err) {
            sectionSelect.innerHTML = '<option value="">All Sections</option>';
        }
    } else {
        sectionSelect.innerHTML = '<option value="">All Sections</option>';
    }

    reloadResults();
});

document.getElementById('resultsSectionFilter').addEventListener('change', reloadResults);
document.getElementById('resultsMinPercentage').addEventListener('change', reloadResults);
document.getElementById('resultsMaxPercentage').addEventListener('change', reloadResults);

reloadResults();
</script>