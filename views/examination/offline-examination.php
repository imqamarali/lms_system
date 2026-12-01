<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var array $exams */

$this->title = 'Offline Examination Management';
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
.offline-page #breadcrumbs .nav-search {
    flex: 1;
    justify-content: flex-end;
}

.offline-page .stat-chip {
    transition: all 0.2s ease;
}

.offline-page .stat-chip:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.offline-page .widget-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
}

.offline-page .widget-header .widget-toolbar {
    margin-left: auto;
}

.offline-page .widget-header .widget-toolbar .form-control {
    height: 32px;
    font-size: 13px;
    padding: 4px 8px;
}

.offline-page .runner-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 12px 16px;
}

.offline-page .runner-card {
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    background: #fff;
    padding: 14px;
}

.offline-page .table thead th {
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: .05em;
    background: #f1f5f9;
    color: #475569;
}

.offline-page .attachments-list {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-top: 4px;
}

.offline-page .attachments-list a {
    padding: 3px 8px;
    border-radius: 999px;
    border: 1px solid #c7d2fe;
    background: #eef2ff;
    font-size: 11px;
    color: #4338ca;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}

.offline-page .scheme-criteria-row {
    display: flex;
    flex-wrap: wrap;
    gap: 6px 12px;
    margin-top: 4px;
}

.offline-page .scheme-pill,
.offline-page .criteria-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 11px;
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    color: #374151;
}

.offline-page .scheme-pill i,
.offline-page .criteria-pill i {
    color: #2563eb;
}

.offline-page .badge-grade {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 40px;
    padding: 2px 6px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 600;
    background: #eef2ff;
    color: #3730a3;
}

.offline-page .badge-result {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 50px;
    padding: 2px 6px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 600;
}

.offline-page .badge-result-pass {
    background: #dcfce7;
    color: #15803d;
}

.offline-page .badge-result-fail {
    background: #fee2e2;
    color: #b91c1c;
}

.offline-page .badge-result-absent {
    background: #ffedd5;
    color: #c2410c;
}

.offline-page .badge-result-empty {
    background: #e5e7eb;
    color: #4b5563;
}

.offline-page .has-unsaved {
    background-color: #fef3c7 !important;
}

.offline-page .unsaved-indicator {
    display: inline-block;
    margin-left: 4px;
}

.offline-page .position-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 50px;
    padding: 4px 10px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 700;
    gap: 4px;
}

.offline-page .position-badge-1 {
    background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
    color: #fff;
    box-shadow: 0 2px 8px rgba(245, 158, 11, 0.3);
}

.offline-page .position-badge-2 {
    background: linear-gradient(135deg, #94a3b8 0%, #64748b 100%);
    color: #fff;
    box-shadow: 0 2px 8px rgba(100, 116, 139, 0.3);
}

.offline-page .position-badge-3 {
    background: linear-gradient(135deg, #cd7f32 0%, #b87333 100%);
    color: #fff;
    box-shadow: 0 2px 8px rgba(184, 115, 51, 0.3);
}

.offline-page .position-badge-other {
    background: #f1f5f9;
    color: #475569;
    border: 1px solid #e2e8f0;
}

.offline-page .att-marks[readonly],
.offline-page .att-marks:disabled {
    background-color: #f5f5f5 !important;
    cursor: not-allowed;
    border: 1px solid #e0e0e0;
}

.offline-page .att-present:disabled {
    cursor: not-allowed;
    opacity: 0.6;
}

.offline-page .att-answer:disabled {
    cursor: not-allowed;
    opacity: 0.6;
}
</style>

<div class="main-content offline-page">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php?r=examination/dashboard">Examinations</a>
                </li>
                <li class="active">Offline Examination</li>
            </ul>
            <div class="nav-search" style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
                <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
                    <span class="stat-chip"
                        style="background:rgba(14,165,233,0.12); border:1px solid rgba(14,165,233,0.3); padding:6px 12px; border-radius:20px; display:inline-flex; align-items:center; gap:6px; font-size:12px;">
                        <i class="fa fa-files-o" style="color:#0284c7;"></i>
                        <span style="color:#0284c7; font-weight:600;">Total Papers:</span>
                        <span style="color:#0b2641; font-weight:700;" id="statPapers">0</span>
                    </span>
                    <span class="stat-chip"
                        style="background:rgba(34,197,94,0.12); border:1px solid rgba(34,197,94,0.3); padding:6px 12px; border-radius:20px; display:inline-flex; align-items:center; gap:6px; font-size:12px;">
                        <i class="fa fa-users" style="color:#059669;"></i>
                        <span style="color:#059669; font-weight:600;">Students:</span>
                        <span style="color:#0b2641; font-weight:700;" id="statStudents">0</span>
                    </span>
                </div>
                <a class="btn btn-white btn-sm" href="<?= Url::to(['examination/exams']) ?>">
                    <i class="fa fa-arrow-left"></i> Back to Exams
                </a>
            </div>
        </div>

        <div class="page-content">
            <div class="widget-box" style="margin-top:12px;">
                <div class="widget-header">
                    <h4 class="widget-title"><i class="ace-icon fa fa-check-square-o"></i> Attendance</h4>
                </div>
                <div class="row" style="display: flex; align-items: center; padding: 15px;">
                    <div class="col-sm-2">
                        <select id="att_exam" class="form-control">
                            <option value="">Select Exam</option>
                            <?php foreach ($exams as $exam): ?>
                            <option value="<?= Html::encode($exam['id']) ?>"><?= Html::encode($exam['name']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-2">
                        <select id="att_paper" class="form-control" disabled>
                            <option value="">Select Paper</option>
                        </select>
                    </div>
                    <div class="col-sm-2">
                        <select id="att_grading_scheme" class="form-control">
                            <option value="">Select Grading Scheme (optional)</option>
                        </select>
                    </div>
                    <div class="col-sm-2">
                        <select id="att_passing_criteria" class="form-control">
                            <option value="">Select Passing Criteria (optional)</option>
                        </select>
                    </div>

                </div>
                <div class="widget-body">
                    <div class="widget-main">
                        <div id="attPaperInfo" class="alert alert-info"
                            style="display:none; margin-top:10px; padding:8px 12px;">
                            <i class="fa fa-info-circle"></i>
                            <span><strong>Paper Date:</strong> <span id="attPaperDate">-</span></span>
                            <span style="margin-left:16px;"><strong>Total Marks:</strong> <span
                                    id="attPaperTotal">-</span></span>
                            <span style="margin-left:16px;"><strong>Grading:</strong> <span
                                    id="attPaperGrading">-</span></span>
                            <span style="margin-left:16px;"><strong>Passing:</strong> <span
                                    id="attPaperPassing">-</span></span>
                        </div>
                        <div id="attSchemeDetails" class="text-muted"
                            style="display:none; margin-top:4px; font-size:11px;"></div>
                        <div id="attCriteriaDetails" class="text-muted"
                            style="display:none; margin-top:2px; font-size:11px;"></div>
                        <div id="attPaperAttachments" style="display:none; margin-top:6px;">
                            <strong>Attachments:</strong>
                            <div class="attachments-list" id="attPaperAttachmentsList"></div>
                        </div>
                        <div class="table-responsive" style="margin-top:8px;">
                            <table class="table table-striped table-bordered no-list" id="attTable">
                                <thead>
                                    <tr>
                                        <th style="width:60px;">Position</th>
                                        <th>Student</th>
                                        <th>Roll No</th>
                                        <th>Father Name</th>
                                        <th>Class / Section</th>
                                        <th>Email</th>
                                        <th>DOB</th>
                                        <th>Present</th>
                                        <th>Obtained</th>
                                        <th>Grade</th>
                                        <th>Result</th>
                                        <th>Answer Sheet</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                        <button class="btn btn-success btn-sm" id="btnSaveAttendance"><i class="fa fa-save"></i> Save
                            Attendance</button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
const examsStore = <?= json_encode($exams, JSON_UNESCAPED_UNICODE) ?>;
const gradingSchemesStore = <?= json_encode($configuration['grading_schemes'] ?? [], JSON_UNESCAPED_UNICODE) ?>;
const passingCriteriaStore = <?= json_encode($configuration['passing_criteria'] ?? [], JSON_UNESCAPED_UNICODE) ?>;

function escapeHtml(v) {
    if (v === null || v === undefined) return '';
    return String(v).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(
        /'/g, '&#39;');
}

function findExam(examId) {
    return examsStore.find(e => String(e.id) === String(examId));
}

function isExamInEvaluationsStatus(examId) {
    const exam = findExam(examId);
    return exam && String(exam.status || '').toLowerCase() === 'evaluations';
}

function toggleEditMode(isEditable) {
    // Toggle all input fields
    document.querySelectorAll('.att-present, .att-marks, .att-answer').forEach(input => {
        if (input.type === 'checkbox') {
            input.disabled = !isEditable;
        } else if (input.type === 'file') {
            input.disabled = !isEditable;
        } else {
            input.readOnly = !isEditable;
            if (!isEditable) {
                input.style.backgroundColor = '#f5f5f5';
                input.style.cursor = 'not-allowed';
            } else {
                input.style.backgroundColor = '';
                input.style.cursor = '';
            }
        }
    });

    // Toggle save button visibility
    const saveBtn = document.getElementById('btnSaveAttendance');
    if (saveBtn) {
        saveBtn.style.display = isEditable ? '' : 'none';
    }
}

function populatePapers(selectEl, examId) {
    const exam = findExam(examId);
    if (!exam || !Array.isArray(exam.papers) || !exam.papers.length) {
        selectEl.innerHTML = '<option value="">No papers</option>';
        selectEl.disabled = true;
        return;
    }
    selectEl.innerHTML = '<option value="">Select Paper</option>' + exam.papers.map(p =>
        `<option value="${p.id}" data-class-id="${p.class_id || ''}" data-section-id="${p.section_id || ''}" data-total="${escapeHtml(p.total_marks || '')}" data-date="${escapeHtml(p.exam_date || '')}">${escapeHtml(p.subject_name || 'Subject')} • ${escapeHtml(p.exam_date || '')}</option>`
    ).join('');
    selectEl.disabled = false;
}

async function loadStudentsForPaper(paperSelectEl, targetSelectEl) {
    if (!targetSelectEl) {
        return;
    }
    targetSelectEl.disabled = true;
    const opt = [...paperSelectEl.options].find(o => String(o.value) === String(paperSelectEl.value));
    if (!opt) {
        targetSelectEl.innerHTML = '<option value="">Select Paper first</option>';
        return;
    }
    const classId = opt.getAttribute('data-class-id');
    const sectionId = opt.getAttribute('data-section-id');
    targetSelectEl.innerHTML = '<option value="">Loading...</option>';
    try {
        const url =
            `index.php?r=examination/get-students&class_id=${encodeURIComponent(classId || '')}${sectionId ? '&section_id=' + encodeURIComponent(sectionId) : ''}`;
        const res = await fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        const data = await res.json();
        if (data.success && Array.isArray(data.data) && data.data.length) {
            targetSelectEl.innerHTML = '<option value="">Select Student</option>' + data.data.map(s =>
                `<option value="${s.student_id}" data-roll="${escapeHtml(s.student_id_code || '')}">${escapeHtml(s.student_name)}</option>`
            ).join('');
            targetSelectEl.disabled = false;
        } else {
            targetSelectEl.innerHTML = '<option value="">No students</option>';
        }
    } catch (e) {
        targetSelectEl.innerHTML = '<option value="">Failed to load</option>';
    }
}

function updateStats(examId) {
    const exam = findExam(examId);
    const papers = exam && Array.isArray(exam.papers) ? exam.papers.length : 0;
    document.getElementById('statPapers').textContent = String(papers);
}

function buildAttendanceTable(students) {
    const tbody = document.querySelector('#attTable tbody');
    if (!tbody) return;
    if (!students || !students.length) {
        tbody.innerHTML = '<tr><td colspan="10" class="text-center text-muted">No students</td></tr>';
        return;
    }

    // Check exam status
    const examId = document.getElementById('att_exam').value;
    const isEditable = isExamInEvaluationsStatus(examId);

    let html = '';
    students.forEach(s => {
        const dobRaw = s.dob || '';
        let dobLabel = '';
        if (dobRaw) {
            const d = new Date(dobRaw);
            if (!Number.isNaN(d.getTime())) {
                const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov',
                    'Dec'
                ];
                const today = new Date();
                let age = today.getFullYear() - d.getFullYear();
                const m = today.getMonth() - d.getMonth();
                if (m < 0 || (m === 0 && today.getDate() < d.getDate())) {
                    age--;
                }
                dobLabel =
                    `${monthNames[d.getMonth()]} ${String(d.getDate()).padStart(2,'0')}, ${d.getFullYear()} (${age} years)`;
            }
        }
        html += `<tr data-student="${s.student_id}">
            <td style="text-align:center;"><span class="position-badge position-badge-other" data-position="${s.student_id}">-</span></td>
            <td>${escapeHtml(s.student_name)}</td>
            <td>${escapeHtml(s.student_id_code || '')}</td>
            <td>${escapeHtml(s.father_name || '')}</td>
            <td>${escapeHtml(s.class_name || '')}${s.section_name ? ' • ' + escapeHtml(s.section_name) : ''}</td>
            <td>${escapeHtml(s.email || '')}</td>
            <td>${escapeHtml(dobLabel || s.dob || '')}</td>
            <td style="text-align:center;"><input type="checkbox" class="att-present" data-student="${s.student_id}" checked ${!isEditable ? 'disabled' : ''}></td>
            <td style="width:120px;"><input type="number" class="form-control form-control-sm att-marks" data-student="${s.student_id}" placeholder="Marks" min="0" ${!isEditable ? 'readonly' : ''}></td>
            <td style="width:90px;"><span class="badge-grade" data-grade-display="${s.student_id}"></span></td>
            <td style="width:90px;"><span class="badge-result badge-result-empty" data-result-display="${s.student_id}"></span></td>
            <td style="width:220px;"><input type="file" class="form-control form-control-sm att-answer" data-student="${s.student_id}" accept=".pdf,.jpg,.jpeg,.png" ${!isEditable ? 'disabled' : ''}></td>
        </tr>`;
    });

    tbody.innerHTML = html;
    document.getElementById('statStudents').textContent = String(students.length || 0);

    // Toggle edit mode based on exam status
    toggleEditMode(isEditable);

    // Calculate and update positions after table is built
    updatePositionsAndSort();
}

function formatPosition(num) {
    if (num <= 0) return '-';
    const lastDigit = num % 10;
    const lastTwoDigits = num % 100;

    if (lastTwoDigits >= 11 && lastTwoDigits <= 13) {
        return num + 'th';
    }

    switch (lastDigit) {
        case 1:
            return num + 'st';
        case 2:
            return num + 'nd';
        case 3:
            return num + 'rd';
        default:
            return num + 'th';
    }
}

function getPositionIcon(position) {
    if (position === 1) return '<i class="fa fa-trophy"></i>';
    if (position === 2) return '<i class="fa fa-medal"></i>';
    if (position === 3) return '<i class="fa fa-award"></i>';
    return '<i class="fa fa-hashtag"></i>';
}

function updatePositionsAndSort() {
    const tbody = document.querySelector('#attTable tbody');
    if (!tbody) return;

    const rows = Array.from(tbody.querySelectorAll('tr'));
    if (rows.length === 0) return;

    // Collect all students with their marks
    const studentsWithMarks = rows.map(row => {
        const studentId = row.getAttribute('data-student');
        const marksInput = row.querySelector(`.att-marks[data-student="${studentId}"]`);
        const presentChk = row.querySelector(`.att-present[data-student="${studentId}"]`);

        let marks = 0;
        if (marksInput && marksInput.value !== '') {
            const val = Number(marksInput.value);
            if (!Number.isNaN(val)) {
                marks = val;
            }
        }

        const isPresent = presentChk ? presentChk.checked : true;

        return {
            row,
            studentId,
            marks: isPresent ? marks : -1, // -1 for absent students
            isPresent
        };
    });

    // Sort by marks (descending), absent students go to bottom
    studentsWithMarks.sort((a, b) => {
        if (!a.isPresent && !b.isPresent) return 0;
        if (!a.isPresent) return 1;
        if (!b.isPresent) return -1;
        return b.marks - a.marks;
    });

    // Assign positions and update badges
    let currentPosition = 0;
    let lastMarks = null;
    let presentCount = 0;

    studentsWithMarks.forEach((item) => {
        if (!item.isPresent) {
            // Absent students don't get positions
            const badge = item.row.querySelector(`[data-position="${item.studentId}"]`);
            if (badge) {
                badge.textContent = '-';
                badge.className = 'position-badge position-badge-other';
                badge.innerHTML = '<i class="fa fa-times"></i> -';
            }
        } else {
            presentCount++;
            // Check if marks are same as previous (tie)
            if (lastMarks !== null && item.marks === lastMarks) {
                // Same position as previous (tie)
            } else {
                // New position based on present students count
                currentPosition = presentCount;
            }

            lastMarks = item.marks;

            const badge = item.row.querySelector(`[data-position="${item.studentId}"]`);
            if (badge) {
                const positionText = formatPosition(currentPosition);
                const icon = getPositionIcon(currentPosition);

                badge.innerHTML = `${icon} ${positionText}`;
                badge.className = 'position-badge';

                if (currentPosition === 1) {
                    badge.classList.add('position-badge-1');
                } else if (currentPosition === 2) {
                    badge.classList.add('position-badge-2');
                } else if (currentPosition === 3) {
                    badge.classList.add('position-badge-3');
                } else {
                    badge.classList.add('position-badge-other');
                }
            }
        }
    });

    // Reorder rows in DOM
    studentsWithMarks.forEach(item => {
        tbody.appendChild(item.row);
    });
}

// Track unsaved changes per student
const unsavedChanges = new Map();
const saveTimeouts = new Map();

async function saveStudentResult(studentId, examId, paperId, totalMarks, immediate = false) {
    // Only allow saving if exam is in evaluations status
    if (!isExamInEvaluationsStatus(examId)) {
        return {
            success: false,
            message: 'Exam status must be set to "Evaluations" to update records.'
        };
    }

    const presentChk = document.querySelector(`.att-present[data-student="${studentId}"]`);
    const marksInput = document.querySelector(`.att-marks[data-student="${studentId}"]`);
    if (!presentChk || !marksInput) return;

    const isPresent = presentChk.checked;
    let obtained = marksInput.value || '';

    const exam = findExam(examId);
    const paper = exam && Array.isArray(exam.papers) ? exam.papers.find(p => String(p.id) === String(paperId)) :
        null;
    const gradingSelect = document.getElementById('att_grading_scheme');
    const passingSelect = document.getElementById('att_passing_criteria');
    const gradingScheme = gradingSelect && gradingSelect.value && Array.isArray(gradingSchemesStore) ?
        gradingSchemesStore.find(gs => String(gs.id) === String(gradingSelect.value)) : null;
    const passingCriteria = passingSelect && passingSelect.value && Array.isArray(passingCriteriaStore) ?
        passingCriteriaStore.find(pc => String(pc.id) === String(passingSelect.value)) : null;

    let gradeValue = '';
    let remarksValue = 'Attendance & marks entry';

    if (!isPresent) {
        obtained = '';
        gradeValue = '';
        remarksValue = 'ABSENT';
    } else if (obtained !== '' && !Number.isNaN(Number(obtained)) && gradingScheme && totalMarks > 0) {
        const numObt = Number(obtained);
        if (numObt < 0) obtained = '0';
        if (totalMarks > 0 && numObt > totalMarks) obtained = String(totalMarks);
        const baseType = (gradingScheme.base_type || 'percentage').toLowerCase();
        let metric = Number(obtained);
        if (baseType === 'percentage' && totalMarks > 0) {
            metric = (Number(obtained) / totalMarks) * 100;
        }
        const rules = Array.isArray(gradingScheme.rules) ? gradingScheme.rules : [];
        let matched = null;
        rules.forEach(rule => {
            const min = rule.min !== undefined && rule.min !== null ? Number(rule.min) : 0;
            const max = rule.max !== undefined && rule.max !== null ? Number(rule.max) : 100;
            if (metric >= min && metric <= max && !matched) {
                matched = rule;
            }
        });
        if (matched && matched.grade) {
            gradeValue = matched.grade;
        }
    }

    if (passingCriteria && obtained !== '' && !Number.isNaN(Number(obtained)) && totalMarks > 0 && isPresent) {
        const numObt = Number(obtained);
        const percent = (numObt / totalMarks) * 100;
        let isPass = true;
        if (passingCriteria.min_marks !== null && passingCriteria.min_marks !== undefined &&
            numObt < Number(passingCriteria.min_marks)) {
            isPass = false;
        }
        if (passingCriteria.min_percentage !== null && passingCriteria.min_percentage !== undefined &&
            percent < Number(passingCriteria.min_percentage)) {
            isPass = false;
        }
        remarksValue = isPass ? 'PASS' : 'FAIL';
    }

    try {
        const res = await fetch('index.php?r=examination/save-result', {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: new URLSearchParams({
                exam_id: examId,
                exam_paper_id: paperId,
                student_id: studentId,
                obtained_marks: obtained,
                grade: gradeValue,
                remarks: remarksValue,
                is_absent: isPresent ? '0' : '1',
                _csrf: yii.getCsrfToken()
            })
        });
        const result = await res.json();
        if (result.success) {
            unsavedChanges.delete(studentId);
            const row = marksInput.closest('tr');
            if (row) {
                row.classList.remove('has-unsaved');
                const indicator = row.querySelector('.unsaved-indicator');
                if (indicator) indicator.remove();
            }
        }
        return result;
    } catch (e) {
        console.error('Failed to save result for student', studentId, e);
        return {
            success: false,
            message: e.message
        };
    }
}

async function loadExistingResults(examId, paperId, totalMarks) {
    if (!examId || !paperId) return;
    try {
        const res = await fetch(
            `index.php?r=examination/get-results&exam_id=${encodeURIComponent(examId)}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
        const payload = await res.json();
        if (!payload.success || !Array.isArray(payload.data)) {
            console.log('No results data or invalid response:', payload);
            return;
        }
        // Filter results matching this specific paper
        // Only include results where exam_paper_id matches the selected paper
        // Skip results with null exam_paper_id as we can't determine which paper they belong to
        const results = payload.data.filter(r => {
            const rPaperId = r.exam_paper_id;
            // Only match if exam_paper_id is set and matches
            if (rPaperId !== null && rPaperId !== undefined && rPaperId !== '') {
                return String(rPaperId) === String(paperId);
            }
            // Skip results with null exam_paper_id (legacy data - can't determine paper)
            return false;
        });

        if (!results.length) {
            console.log('No results found for exam:', examId, 'paper:', paperId, 'Total results:', payload.data
                .length);
            return;
        }

        console.log('Loading', results.length, 'results for paper', paperId);
        console.log('Sample result:', results[0]);

        // Wait a bit for DOM to be ready
        await new Promise(resolve => setTimeout(resolve, 100));

        const byStudent = {};
        results.forEach(r => {
            const sid = String(r.student_id || r.student_id_code || '');
            if (sid) {
                byStudent[sid] = r;
            }
        });

        console.log('Mapped results by student:', Object.keys(byStudent).length, 'students');

        const marksInputs = document.querySelectorAll('.att-marks');
        console.log('Found', marksInputs.length, 'marks inputs in table');

        marksInputs.forEach(input => {
            const studentId = input.getAttribute('data-student');
            if (!studentId) {
                console.log('Input missing data-student attribute');
                return;
            }
            const r = byStudent[String(studentId)];
            if (!r) {
                console.log('No result found for student:', studentId);
                return;
            }
            console.log('Loading result for student:', studentId, r);
            const presentChk = document.querySelector(
                `.att-present[data-student="${studentId}"]`);
            const gradeSpan = document.querySelector(
                `[data-grade-display="${studentId}"]`);
            const resultSpan = document.querySelector(
                `[data-result-display="${studentId}"]`);

            if (r.is_absent && String(r.is_absent) !== '0') {
                if (presentChk) presentChk.checked = false;
                input.value = '';
                if (gradeSpan) gradeSpan.textContent = '';
                if (resultSpan) {
                    resultSpan.textContent = 'ABSENT';
                    resultSpan.classList.remove('badge-result-pass',
                        'badge-result-fail', 'badge-result-empty');
                    resultSpan.classList.add('badge-result-absent');
                }
                return;
            }

            if (presentChk) presentChk.checked = true;
            if (typeof r.obtained_marks !== 'undefined' && r.obtained_marks !== null) {
                let obtained = Number(r.obtained_marks);
                if (!Number.isNaN(obtained)) {
                    if (obtained < 0) obtained = 0;
                    if (totalMarks > 0 && obtained > totalMarks) obtained = totalMarks;
                    input.value = String(obtained);
                    // trigger realtime preview logic
                    input.dispatchEvent(new Event('input', {
                        bubbles: true
                    }));
                }
            }
            if (gradeSpan && r.grade) {
                gradeSpan.textContent = r.grade;
            }
            if (resultSpan && r.remarks) {
                const remark = String(r.remarks).toUpperCase();
                if (remark === 'PASS' || remark === 'FAIL') {
                    resultSpan.textContent = remark;
                    resultSpan.classList.remove('badge-result-pass',
                        'badge-result-fail', 'badge-result-absent',
                        'badge-result-empty');
                    resultSpan.classList.add(remark === 'PASS' ?
                        'badge-result-pass' : 'badge-result-fail');
                }
            }
        });

        // Update positions after loading existing results
        updatePositionsAndSort();
    } catch (e) {
        // fail silently for now
    }
}

// When grading / passing dropdowns change, refresh info row text and previews
const gradingSelectEl = document.getElementById('att_grading_scheme');
const passingSelectEl = document.getElementById('att_passing_criteria');
[gradingSelectEl, passingSelectEl].forEach(el => {
    if (!el) return;
    el.addEventListener('change', () => {
        const examId = document.getElementById('att_exam').value;
        const paperId = document.getElementById('att_paper').value;
        const exam = findExam(examId);
        const paper = exam && Array.isArray(exam.papers) ? exam.papers.find(p => String(p.id) ===
                String(paperId)) :
            null;
        const gp = resolveGradingAndPassing(exam, paper);
        document.getElementById('attPaperGrading').textContent = gp.grading;
        document.getElementById('attPaperPassing').textContent = gp.passing;
    });

    // Handle checkbox changes for present/absent
    document.addEventListener('change', (event) => {
        const target = event.target;
        if (!target || !target.classList || !target.classList.contains('att-present')) return;

        const studentId = target.getAttribute('data-student');
        if (!studentId) return;

        const examId = document.getElementById('att_exam').value;
        const paperId = document.getElementById('att_paper').value;
        if (!examId || !paperId) return;

        // Only allow editing if exam is in evaluations status
        if (!isExamInEvaluationsStatus(examId)) {
            // Revert checkbox state
            target.checked = !target.checked;
            return;
        }

        const totalMarksText = document.getElementById('attPaperTotal').textContent || '';
        const totalMarks = Number(totalMarksText) || 0;

        // Get current marks
        const marksInput = document.querySelector(`.att-marks[data-student="${studentId}"]`);
        const obtainedMarks = marksInput ? marksInput.value : '';
        const isPresent = target.checked;

        // Update result column immediately when attendance changes
        updateResultColumn(studentId, obtainedMarks, totalMarks, isPresent);

        // Mark as unsaved and schedule auto-save
        unsavedChanges.set(studentId, {
            examId,
            paperId,
            totalMarks
        });
        const row = target.closest('tr');
        if (row) {
            row.classList.add('has-unsaved');
            if (!row.querySelector('.unsaved-indicator')) {
                const indicator = document.createElement('span');
                indicator.className = 'unsaved-indicator';
                indicator.innerHTML =
                    ' <i class="fa fa-circle" style="color:#f59e0b; font-size:8px;"></i>';
                indicator.title = 'Unsaved changes';
                const studentCell = row.querySelector(
                    'td:nth-child(2)'); // Student name cell (2nd column)
                if (studentCell) {
                    studentCell.appendChild(indicator);
                }
            }
        }

        if (saveTimeouts.has(studentId)) {
            clearTimeout(saveTimeouts.get(studentId));
        }

        const timeoutId = setTimeout(async () => {
            const change = unsavedChanges.get(studentId);
            if (change) {
                // Get current marks and present status
                const marksInput = document.querySelector(
                    `.att-marks[data-student="${studentId}"]`);
                const presentChk = document.querySelector(
                    `.att-present[data-student="${studentId}"]`);
                const obtainedMarks = marksInput ? marksInput.value : '';
                const isPresent = presentChk ? presentChk.checked : true;

                // Update result column before saving
                updateResultColumn(studentId, obtainedMarks, change.totalMarks, isPresent);

                await saveStudentResult(studentId, change.examId, change.paperId, change
                    .totalMarks);
                // Update positions after save
                updatePositionsAndSort();
            }
            saveTimeouts.delete(studentId);
        }, 3000); // 3 seconds of inactivity
        saveTimeouts.set(studentId, timeoutId);

        // DON'T update positions immediately - only on blur or after timeout
    });

    // Helper function to update result column
    function updateResultColumn(studentId, obtainedMarks, totalMarks, isPresent) {
        const resultSpan = document.querySelector(`[data-result-display="${studentId}"]`);
        if (!resultSpan) return;

        let resultValue = '';

        if (!isPresent) {
            resultValue = 'ABSENT';
        } else if (obtainedMarks !== '' && !Number.isNaN(Number(obtainedMarks)) && totalMarks > 0) {
            const obtained = Number(obtainedMarks);
            const passingSelect = document.getElementById('att_passing_criteria');
            const passingCriteria = passingSelect && passingSelect.value && Array.isArray(
                    passingCriteriaStore) ?
                passingCriteriaStore.find(pc => String(pc.id) === String(passingSelect.value)) : null;

            if (passingCriteria) {
                const percent = (obtained / totalMarks) * 100;
                let isPass = true;
                if (passingCriteria.min_marks !== null && passingCriteria.min_marks !== undefined &&
                    obtained < Number(passingCriteria.min_marks)) {
                    isPass = false;
                }
                if (passingCriteria.min_percentage !== null && passingCriteria.min_percentage !== undefined &&
                    percent < Number(passingCriteria.min_percentage)) {
                    isPass = false;
                }
                resultValue = isPass ? 'PASS' : 'FAIL';
            }
        }

        resultSpan.textContent = resultValue;
        // update result badge colors
        resultSpan.classList.remove('badge-result-pass', 'badge-result-fail', 'badge-result-absent',
            'badge-result-empty');
        if (!resultValue) {
            resultSpan.classList.add('badge-result-empty');
        } else if (resultValue === 'PASS') {
            resultSpan.classList.add('badge-result-pass');
        } else if (resultValue === 'FAIL') {
            resultSpan.classList.add('badge-result-fail');
        } else if (resultValue === 'ABSENT') {
            resultSpan.classList.add('badge-result-absent');
        }
    }

    // Real-time grade & result preview while entering marks + auto-save
    document.addEventListener('input', (event) => {
        const target = event.target;
        if (!target || !target.classList) return;

        const isMarksInput = target.classList.contains('att-marks');

        if (!isMarksInput) return;

        const studentId = target.getAttribute('data-student');
        if (!studentId) return;

        const examId = document.getElementById('att_exam').value;
        const paperId = document.getElementById('att_paper').value;
        if (!examId || !paperId) return;

        const totalMarksText = document.getElementById('attPaperTotal').textContent || '';
        const totalMarks = Number(totalMarksText) || 0;
        const gradeSpan = document.querySelector(`[data-grade-display="${studentId}"]`);
        const resultSpan = document.querySelector(`[data-result-display="${studentId}"]`);

        if (isMarksInput) {
            const obtainedStr = target.value || '';

            if (gradeSpan && resultSpan && totalMarks) {
                const gradingSelect = document.getElementById('att_grading_scheme');
                const passingSelect = document.getElementById('att_passing_criteria');
                const gradingScheme = gradingSelect && gradingSelect.value && Array.isArray(
                        gradingSchemesStore) ?
                    gradingSchemesStore.find(gs => String(gs.id) === String(gradingSelect.value)) :
                    null;
                const passingCriteria = passingSelect && passingSelect.value && Array.isArray(
                        passingCriteriaStore) ?
                    passingCriteriaStore.find(pc => String(pc.id) === String(passingSelect.value)) :
                    null;

                let gradeValue = '';
                let resultValue = '';

                if (obtainedStr !== '' && !Number.isNaN(Number(obtainedStr))) {
                    let obtained = Number(obtainedStr);
                    // clamp within 0..totalMarks
                    if (obtained < 0) {
                        obtained = 0;
                        target.value = '0';
                    } else if (totalMarks > 0 && obtained > totalMarks) {
                        obtained = totalMarks;
                        target.value = String(totalMarks);
                    }
                    // grade
                    if (gradingScheme) {
                        const baseType = (gradingScheme.base_type || 'percentage').toLowerCase();
                        let metric = obtained;
                        if (baseType === 'percentage' && totalMarks > 0) {
                            metric = (obtained / totalMarks) * 100;
                        }
                        const rules = Array.isArray(gradingScheme.rules) ? gradingScheme.rules : [];
                        let matched = null;
                        rules.forEach(rule => {
                            const min = rule.min !== undefined && rule.min !== null ? Number(
                                rule.min) : 0;
                            const max = rule.max !== undefined && rule.max !== null ? Number(
                                rule.max) : 100;
                            if (metric >= min && metric <= max && !matched) {
                                matched = rule;
                            }
                        });
                        if (matched && matched.grade) {
                            gradeValue = matched.grade;
                        }
                    }

                }

                gradeSpan.textContent = gradeValue;

                // Update result column using helper function
                const presentChk = document.querySelector(`.att-present[data-student="${studentId}"]`);
                const isPresent = presentChk ? presentChk.checked : true;
                updateResultColumn(studentId, obtainedStr, totalMarks, isPresent);
            }

            // Only allow editing if exam is in evaluations status
            if (!isExamInEvaluationsStatus(examId)) {
                return;
            }

            // Mark as unsaved but DON'T save yet - only save on blur or after 3 seconds of inactivity
            unsavedChanges.set(studentId, {
                examId,
                paperId,
                totalMarks
            });
            const row = target.closest('tr');
            if (row) {
                row.classList.add('has-unsaved');
                if (!row.querySelector('.unsaved-indicator')) {
                    const indicator = document.createElement('span');
                    indicator.className = 'unsaved-indicator';
                    indicator.innerHTML =
                        ' <i class="fa fa-circle" style="color:#f59e0b; font-size:8px;"></i>';
                    indicator.title = 'Unsaved changes';
                    const studentCell = row.querySelector(
                        'td:nth-child(2)'); // Student name cell (2nd column)
                    if (studentCell) {
                        studentCell.appendChild(indicator);
                    }
                }
            }

            // Clear existing timeout for this student
            if (saveTimeouts.has(studentId)) {
                clearTimeout(saveTimeouts.get(studentId));
            }

            // Schedule auto-save after 3 seconds of no input (inactivity)
            const timeoutId = setTimeout(async () => {
                const change = unsavedChanges.get(studentId);
                if (change) {
                    // Check if exam is still in evaluations status before saving
                    if (!isExamInEvaluationsStatus(change.examId)) {
                        saveTimeouts.delete(studentId);
                        return;
                    }

                    // Get current marks and present status
                    const marksInput = document.querySelector(
                        `.att-marks[data-student="${studentId}"]`);
                    const presentChk = document.querySelector(
                        `.att-present[data-student="${studentId}"]`);
                    const obtainedMarks = marksInput ? marksInput.value : '';
                    const isPresent = presentChk ? presentChk.checked : true;

                    // Update result column before saving
                    updateResultColumn(studentId, obtainedMarks, change.totalMarks,
                        isPresent);

                    await saveStudentResult(studentId, change.examId, change.paperId, change
                        .totalMarks);
                    // Update positions after save
                    updatePositionsAndSort();
                }
                saveTimeouts.delete(studentId);
            }, 3000); // 3 seconds of inactivity
            saveTimeouts.set(studentId, timeoutId);

            // DON'T update positions during typing - only on blur or after timeout
        }
    });

    // Save immediately on blur (when user leaves the marks input field)
    document.addEventListener('blur', async (event) => {
        const target = event.target;
        if (!target || !target.classList || !target.classList.contains('att-marks')) return;

        const studentId = target.getAttribute('data-student');
        if (!studentId) return;

        const examId = document.getElementById('att_exam').value;
        const paperId = document.getElementById('att_paper').value;
        if (!examId || !paperId) return;

        // Only allow saving if exam is in evaluations status
        if (!isExamInEvaluationsStatus(examId)) {
            return;
        }

        const totalMarksText = document.getElementById('attPaperTotal').textContent || '';
        const totalMarks = Number(totalMarksText) || 0;

        // Clear any pending timeout for this student
        if (saveTimeouts.has(studentId)) {
            clearTimeout(saveTimeouts.get(studentId));
            saveTimeouts.delete(studentId);
        }

        // Update unsavedChanges with current value to ensure we have the latest
        unsavedChanges.set(studentId, {
            examId,
            paperId,
            totalMarks
        });

        // Get current marks and present status
        const marksInput = document.querySelector(`.att-marks[data-student="${studentId}"]`);
        const presentChk = document.querySelector(`.att-present[data-student="${studentId}"]`);
        const obtainedMarks = marksInput ? marksInput.value : '';
        const isPresent = presentChk ? presentChk.checked : true;

        // Update result column before saving
        updateResultColumn(studentId, obtainedMarks, totalMarks, isPresent);

        // Save immediately
        await saveStudentResult(studentId, examId, paperId, totalMarks, true);

        // Update positions after save
        updatePositionsAndSort();
    }, true); // Use capture phase to ensure we catch the event

    function buildMarksTable(students) {
        const tbody = document.querySelector('#marksTable tbody');
        if (!tbody) return;
        if (!students || !students.length) {
            tbody.innerHTML = '<tr><td colspan="4" class="text-center text-muted">No students</td></tr>';
            return;
        }

        const totalMarksText = document.getElementById('attPaperTotal')?.textContent || '';
        const totalMarks = Number(totalMarksText) || 0;

        let html = '';
        students.forEach(s => {
            html += `<tr>
            <td>${escapeHtml(s.student_name)}</td>
            <td>${escapeHtml(s.student_id_code || '')}</td>
            <td><input type="text" class="form-control form-control-sm marks-input" data-student="${s.student_id}" data-max="${totalMarks}" placeholder="Marks" maxlength="10"></td>
            <td><input type="text" class="form-control form-control-sm grade-input" data-student="${s.student_id}" placeholder="Grade"></td>
        </tr>`;
        });
        tbody.innerHTML = html;

        // Add input event listeners to allow only numbers
        tbody.querySelectorAll('.marks-input').forEach(input => {
            input.addEventListener('input', (e) => {
                // Remove any non-numeric characters
                let value = e.target.value.replace(/[^0-9]/g, '');
                e.target.value = value;
            });

            // Apply changes and validate range on blur
            input.addEventListener('blur', async (e) => {
                const studentId = e.target.getAttribute('data-student');
                const maxMarks = Number(e.target.getAttribute('data-max')) || 0;
                let value = e.target.value.trim();

                if (value === '') {
                    e.target.value = '';
                    return;
                }

                let numValue = Number(value);
                if (Number.isNaN(numValue)) {
                    e.target.value = '';
                    return;
                }

                // Clamp to range 0 to Total Marks
                if (numValue < 0) {
                    numValue = 0;
                } else if (maxMarks > 0 && numValue > maxMarks) {
                    numValue = maxMarks;
                }

                e.target.value = String(numValue);

                // Apply changes (save, update grade, etc.)
                const examId = document.getElementById('att_exam')?.value;
                const paperId = document.getElementById('att_paper')?.value;
                if (examId && paperId && studentId) {
                    const totalMarksText = document.getElementById('attPaperTotal')
                        ?.textContent || '';
                    const totalMarks = Number(totalMarksText) || 0;

                    // Update unsavedChanges
                    unsavedChanges.set(studentId, {
                        examId,
                        paperId,
                        totalMarks
                    });

                    // Save immediately
                    await saveStudentResult(studentId, examId, paperId, totalMarks, true);

                    // Update positions
                    updatePositionsAndSort();
                }
            });
        });
    }

    // Attendance
    document.getElementById('att_exam').addEventListener('change', async () => {
        const examId = document.getElementById('att_exam').value;
        populatePapers(document.getElementById('att_paper'), examId);
        updateStats(examId);

        // Clear table and hide save button when exam changes
        const attTbody = document.querySelector('#attTable tbody');
        if (attTbody) {
            attTbody.innerHTML =
                '<tr><td colspan="12" class="text-center text-muted">Select a paper to load students</td></tr>';
        }
        const saveBtn = document.getElementById('btnSaveAttendance');
        if (saveBtn) {
            saveBtn.style.display = 'none';
        }

        // reset grading / passing dropdowns when exam changes
        const gradingSelect = document.getElementById('att_grading_scheme');
        const passingSelect = document.getElementById('att_passing_criteria');
        if (gradingSelect) gradingSelect.innerHTML =
            '<option value=\"\">Select Grading Scheme (optional)</option>';
        if (passingSelect) passingSelect.innerHTML =
            '<option value=\"\">Select Passing Criteria (optional)</option>';
        // Show inline planner summary before list
        const exam = findExam(examId);
        const box = document.getElementById('inlinePlanner');
        const meta = document.getElementById('inlinePlanMeta');
        const tbody = document.querySelector('#inlinePlanTable tbody');
        if (!box || !tbody || !meta) return;
        if (!exam || !Array.isArray(exam.papers) || !exam.papers.length) {
            box.style.display = 'none';
            return;
        }
        meta.textContent =
            `Type: ${escapeHtml(exam.exam_type || 'General')} • Term: ${escapeHtml(exam.academic_term || 'Term')}`;
        let html = '';
        exam.papers.forEach(p => {
            const time = `${(p.start_time || '--:--')} - ${(p.end_time || '--:--')}`;
            html += `<tr>
                <td>${escapeHtml(p.subject_name || 'Subject')}</td>
                <td>${escapeHtml(p.class_name || '-')}${p.section_name ? ' • ' + escapeHtml(p.section_name) : ''}</td>
                <td>${escapeHtml(p.exam_date || '-')}</td>
                <td>${escapeHtml(time)}</td>
                <td>${escapeHtml(p.room || '-')}</td>
                <td>${escapeHtml(String(p.total_marks || 0))} / ${escapeHtml(String(p.passing_marks || 0))}</td>
            </tr>`;
        });
        tbody.innerHTML = html;
        box.style.display = '';
    });

    function syncGradingAndPassingSelectors(exam, paper) {
        const gradingSelect = document.getElementById('att_grading_scheme');
        const passingSelect = document.getElementById('att_passing_criteria');

        // Grading schemes – always list all, prefer exam's default when available
        if (gradingSelect) {
            const current = gradingSelect.value;
            let options = '<option value=\"\">Select Grading Scheme (optional)</option>';
            if (Array.isArray(gradingSchemesStore) && gradingSchemesStore.length) {
                gradingSchemesStore.forEach(scheme => {
                    const label = scheme.name || scheme.title || ('Scheme #' + scheme.id);
                    let selected = '';
                    if (current && String(scheme.id) === String(current)) {
                        selected = ' selected';
                    } else if (!current && exam && exam.grading_scheme_id &&
                        String(scheme.id) === String(exam.grading_scheme_id)) {
                        selected = ' selected';
                    } else if (!current && (!exam || !exam.grading_scheme_id) && scheme.is_default) {
                        selected = ' selected';
                    }
                    options +=
                        `<option value=\"${scheme.id}\"${selected}>${escapeHtml(label)}</option>`;
                });
            }
            gradingSelect.innerHTML = options;
        }

        // Passing criteria – list all, auto-select best match for current exam/paper
        if (passingSelect) {
            const current = passingSelect.value;
            let options = '<option value=\"\">Select Passing Criteria (optional)</option>';
            if (Array.isArray(passingCriteriaStore) && passingCriteriaStore.length) {
                const examTypeId = exam && (exam.exam_type_id || exam.exam_type) ? String(exam.exam_type_id ||
                    exam
                    .exam_type) : null;
                const classId = paper && paper.class_id ? String(paper.class_id) : null;
                const subjectId = paper && paper.subject_id ? String(paper.subject_id) : null;

                passingCriteriaStore.forEach(pc => {
                    const classLabel = pc.class_name || 'All Classes';
                    const subjectLabel = pc.subject_name || 'All Subjects';
                    const requirement = [];
                    if (pc.min_marks !== null && pc.min_marks !== undefined) {
                        requirement.push(`Marks ≥ ${pc.min_marks}`);
                    }
                    if (pc.min_percentage !== null && pc.min_percentage !== undefined) {
                        requirement.push(`% ≥ ${pc.min_percentage}`);
                    }
                    if (pc.min_grade) {
                        requirement.push(`Grade ≥ ${pc.min_grade}`);
                    }
                    if (!requirement.length) {
                        requirement.push('Not specified');
                    }
                    const label =
                        `${pc.exam_type_name || '-'} • ${classLabel} • ${subjectLabel} • ${requirement.join(' / ')}`;

                    let selected = '';
                    if (current && String(pc.id) === String(current)) {
                        selected = ' selected';
                    } else if (!current && examTypeId && pc.exam_type_id &&
                        String(pc.exam_type_id) === String(examTypeId)) {
                        if ((!classId || !pc.class_id || String(pc.class_id) === String(classId)) &&
                            (!subjectId || !pc.subject_id || String(pc.subject_id) === String(
                                subjectId))) {
                            selected = ' selected';
                        }
                    }
                    options += `<option value=\"${pc.id}\"${selected}>${escapeHtml(label)}</option>`;
                });
            }
            passingSelect.innerHTML = options;
        }
    }

    function resolveGradingAndPassing(exam, paper) {
        const gradingSelect = document.getElementById('att_grading_scheme');
        const passingSelect = document.getElementById('att_passing_criteria');

        let gradingText = '-';
        let passingText = '-';

        if (gradingSelect && gradingSelect.value && Array.isArray(gradingSchemesStore)) {
            const scheme = gradingSchemesStore.find(gs => String(gs.id) === String(gradingSelect.value));
            if (scheme) {
                gradingText = scheme.name || scheme.title || 'Custom';
            }
        }

        if (passingSelect && passingSelect.value && Array.isArray(passingCriteriaStore)) {
            const pc = passingCriteriaStore.find(c => String(c.id) === String(passingSelect.value));
            if (pc) {
                const pieces = [];
                if (pc.min_marks !== null && pc.min_marks !== undefined) {
                    pieces.push(`${pc.min_marks} marks`);
                }
                if (pc.min_percentage !== null && pc.min_percentage !== undefined) {
                    pieces.push(`${pc.min_percentage}%`);
                }
                if (pc.min_grade) {
                    pieces.push(`Grade ${pc.min_grade}`);
                }
                passingText = pieces.length ? pieces.join(' • ') : '-';

                const critDiv = document.getElementById('attCriteriaDetails');
                if (critDiv) {
                    const classLabel = pc.class_name || 'All Classes';
                    const subjectLabel = pc.subject_name || 'All Subjects';
                    const meta = `${pc.exam_type_name || '-'} • ${classLabel} • ${subjectLabel}`;
                    const notesText = pc.notes ? ` — ${pc.notes}` : '';
                    critDiv.innerHTML =
                        `<div class="scheme-criteria-row">
                    <span class="criteria-pill">
                        <i class="fa fa-check-circle"></i>
                        <span><strong>Criteria:</strong> ${escapeHtml(meta)}</span>
                    </span>
                    <span class="criteria-pill">
                        <i class="fa fa-signal"></i>
                        <span>${escapeHtml(passingText)}${escapeHtml(notesText)}</span>
                    </span>
                </div>`;
                    critDiv.style.display = '';
                }
            }
        }

        const schemeDiv = document.getElementById('attSchemeDetails');
        if (schemeDiv) {
            if (gradingSelect && gradingSelect.value && Array.isArray(gradingSchemesStore)) {
                const scheme = gradingSchemesStore.find(gs => String(gs.id) === String(gradingSelect.value));
                if (scheme) {
                    const base = (scheme.base_type || 'percentage').toUpperCase();
                    const rules = Array.isArray(scheme.rules) ? scheme.rules : [];
                    const ruleText = rules.map(r => {
                        const range = `${r.min ?? 0}–${r.max ?? 0}`;
                        return `${r.grade || '?'} (${range}${r.grade_point ? ', GP ' + r.grade_point : ''})`;
                    }).join(' • ');
                    const desc = scheme.description ? ` — ${scheme.description}` : '';
                    schemeDiv.innerHTML =
                        `<div class="scheme-criteria-row">
                            <span class="scheme-pill">
                                <i class="fa fa-graduation-cap"></i>
                                <span><strong>Scheme:</strong> ${escapeHtml(scheme.name || '')} [${escapeHtml(base)}]${escapeHtml(desc)}</span>
                            </span>
                            <span class="scheme-pill">
                                <i class="fa fa-list-ul"></i>
                                <span>${escapeHtml(ruleText || 'No grading rules defined.')}</span>
                            </span>
                        </div>`;
                    schemeDiv.style.display = '';
                } else {
                    schemeDiv.style.display = 'none';
                }
            } else {
                schemeDiv.style.display = 'none';
            }
        }

        return {
            grading: gradingText,
            passing: passingText
        };
    }

    document.getElementById('att_paper').addEventListener('change', async () => {
        await loadStudentsForPaper(document.getElementById('att_paper'), document.getElementById(
            'marks_exam')); // placeholder
        // Instead, load to attendance table
        const paperSelect = document.getElementById('att_paper');
        const opt = [...paperSelect.options].find(o => String(o.value) === String(paperSelect
            .value));
        if (!opt) return;
        const classId = opt.getAttribute('data-class-id');
        const sectionId = opt.getAttribute('data-section-id');
        const total = Number(opt.getAttribute('data-total') || 0) || 0;
        const date = opt.getAttribute('data-date') || '-';
        document.getElementById('attPaperDate').textContent = date;
        document.getElementById('attPaperTotal').textContent = total ? String(total) : '-';
        const examId = document.getElementById('att_exam').value;
        const exam = findExam(examId);
        const paperId = paperSelect.value;
        const paper = exam && Array.isArray(exam.papers) ? exam.papers.find(p => String(p.id) ===
            String(
                paperId)) : null;
        // sync selectors for this exam + paper
        syncGradingAndPassingSelectors(exam, paper);
        const gp = resolveGradingAndPassing(exam, paper);
        document.getElementById('attPaperGrading').textContent = gp.grading;
        document.getElementById('attPaperPassing').textContent = gp.passing;
        document.getElementById('attPaperInfo').style.display = '';
        // display attachments of this paper
        const attachmentsBox = document.getElementById('attPaperAttachments');
        const attachmentsList = document.getElementById('attPaperAttachmentsList');
        if (attachmentsBox && attachmentsList) {
            attachmentsList.innerHTML = '';
            const attachments = paper && Array.isArray(paper.attachments) ? paper.attachments : [];
            if (!attachments.length) {
                attachmentsList.innerHTML =
                    '<span class="text-muted" style="font-size:11px;">No attachments for this paper.</span>';
                attachmentsBox.style.display = '';
            } else {
                attachments.forEach((att, idx) => {
                    const url = att.url || (att.path ? '/' + att.path.replace(/^\/+/, '') :
                        '#');
                    const label = escapeHtml(att.name || `File ${idx + 1}`);
                    const a = document.createElement('a');
                    a.href = url;
                    a.target = '_blank';
                    a.rel = 'noopener';
                    a.innerHTML = '<i class="fa fa-paperclip"></i> ' + label;
                    attachmentsList.appendChild(a);
                });
                attachmentsBox.style.display = '';
            }
        }
        // fetch students
        const url =
            `index.php?r=examination/get-students&class_id=${encodeURIComponent(classId || '')}${sectionId ? '&section_id=' + encodeURIComponent(sectionId) : ''}`;
        const res = await fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        const payload = await res.json();
        // Clear unsaved changes and timeouts when loading new students
        unsavedChanges.clear();
        saveTimeouts.forEach(timeoutId => clearTimeout(timeoutId));
        saveTimeouts.clear();

        buildAttendanceTable(payload.success ? payload.data : []);
        // apply min/max range on obtained marks based on total marks
        if (total > 0) {
            document.querySelectorAll('.att-marks').forEach(input => {
                input.setAttribute('min', '0');
                input.setAttribute('max', String(total));
            });
        }
        // load existing results for this exam + paper and populate marks/grade/result
        await loadExistingResults(examId, paperId, total);
    });

    document.getElementById('btnSaveAttendance').addEventListener('click', async () => {
        const examId = document.getElementById('att_exam').value;
        const paperId = document.getElementById('att_paper').value;
        if (!examId || !paperId) {
            Swal.fire('Missing', 'Select exam and paper.', 'warning');
            return;
        }

        // Check if exam is in evaluations status
        if (!isExamInEvaluationsStatus(examId)) {
            Swal.fire('Not Allowed',
                'You can only update records when exam status is set to "Evaluations".',
                'warning');
            return;
        }
        const checks = [...document.querySelectorAll('.att-present')];
        if (!checks.length) {
            Swal.fire('Nothing', 'No students loaded.', 'info');
            return;
        }
        Swal.fire({
            title: 'Saving...',
            didOpen: () => Swal.showLoading(),
            allowOutsideClick: false
        });
        try {
            const totalMarksText = document.getElementById('attPaperTotal').textContent || '';
            const totalMarks = Number(totalMarksText) || 0;

            // First, save all unsaved changes immediately
            if (unsavedChanges.size > 0) {
                const savePromises = [];
                for (const [studentId, change] of unsavedChanges.entries()) {
                    // Clear any pending timeout for this student
                    if (saveTimeouts.has(studentId)) {
                        clearTimeout(saveTimeouts.get(studentId));
                        saveTimeouts.delete(studentId);
                    }
                    savePromises.push(saveStudentResult(studentId, change.examId, change.paperId,
                        change.totalMarks, true));
                }
                await Promise.all(savePromises);
            }

            const exam = findExam(examId);
            const paper = exam && Array.isArray(exam.papers) ? exam.papers.find(p => String(p
                .id) === String(paperId)) : null;
            const gradingSelect = document.getElementById('att_grading_scheme');
            const passingSelect = document.getElementById('att_passing_criteria');
            const gradingScheme = gradingSelect && gradingSelect.value && Array.isArray(
                    gradingSchemesStore) ?
                gradingSchemesStore.find(gs => String(gs.id) === String(gradingSelect.value)) :
                null;
            const passingCriteria = passingSelect && passingSelect.value && Array.isArray(
                    passingCriteriaStore) ?
                passingCriteriaStore.find(pc => String(pc.id) === String(passingSelect.value)) :
                null;

            // Process all students (including answer sheet uploads)
            for (const chk of checks) {
                const studentId = chk.getAttribute('data-student');
                const isPresent = chk.checked;
                // obtained marks input
                const marksInput = document.querySelector(
                    `.att-marks[data-student="${studentId}"]`);
                let obtained = marksInput ? (marksInput.value || '') : '';
                if (obtained !== '' && !Number.isNaN(Number(obtained)) && totalMarks > 0 && Number(
                        obtained) >
                    totalMarks) {
                    Swal.fire('Invalid Marks',
                        `Obtained marks for student #${studentId} cannot exceed total marks (${totalMarks}).`,
                        'error');
                    Swal.close();
                    return;
                }
                let gradeValue = '';
                let remarksValue = 'Attendance & marks entry';
                if (!isPresent) {
                    obtained = '';
                    gradeValue = '';
                    remarksValue = 'ABSENT';
                } else if (obtained !== '' && !Number.isNaN(Number(obtained)) && gradingScheme &&
                    totalMarks >
                    0) {
                    const numObt = Number(obtained);
                    const baseType = (gradingScheme.base_type || 'percentage').toLowerCase();
                    let metric = numObt;
                    if (baseType === 'percentage' && totalMarks > 0) {
                        metric = (numObt / totalMarks) * 100;
                    }
                    const rules = Array.isArray(gradingScheme.rules) ? gradingScheme.rules : [];
                    let matched = null;
                    rules.forEach(rule => {
                        const min = rule.min !== undefined && rule.min !== null ? Number(
                            rule.min) : 0;
                        const max = rule.max !== undefined && rule.max !== null ? Number(
                                rule.max) :
                            100;
                        if (metric >= min && metric <= max && !matched) {
                            matched = rule;
                        }
                    });
                    if (matched && matched.grade) {
                        gradeValue = matched.grade;
                    }
                }

                // Apply passing criteria for PASS / FAIL
                if (passingCriteria && obtained !== '' && !Number.isNaN(Number(obtained)) &&
                    totalMarks > 0 &&
                    isPresent) {
                    const numObt = Number(obtained);
                    const percent = (numObt / totalMarks) * 100;
                    let isPass = true;
                    if (passingCriteria.min_marks !== null && passingCriteria.min_marks !==
                        undefined &&
                        numObt < Number(passingCriteria.min_marks)) {
                        isPass = false;
                    }
                    if (passingCriteria.min_percentage !== null && passingCriteria
                        .min_percentage !==
                        undefined &&
                        percent < Number(passingCriteria.min_percentage)) {
                        isPass = false;
                    }
                    remarksValue = isPass ? 'PASS' : 'FAIL';
                }

                const res = await fetch('index.php?r=examination/save-result', {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: new URLSearchParams({
                        exam_id: examId,
                        exam_paper_id: paperId,
                        student_id: studentId,
                        obtained_marks: obtained,
                        grade: gradeValue,
                        remarks: remarksValue,
                        is_absent: isPresent ? '0' : '1',
                        _csrf: yii.getCsrfToken()
                    })
                });
                await res.json();
                // Upload answer if provided
                const fileInput = document.querySelector(
                    `.att-answer[data-student="${studentId}"]`);
                if (fileInput && fileInput.files && fileInput.files.length) {
                    const formData = new FormData();
                    formData.append('_csrf', yii.getCsrfToken());
                    formData.append('exam_id', examId);
                    formData.append('exam_paper_id', paperId);
                    formData.append('student_id', studentId);
                    for (const f of fileInput.files) {
                        formData.append('answer_sheet', f);
                    }
                    await fetch('index.php?r=examination/upload-answer-sheet', {
                        method: 'POST',
                        body: formData
                    });
                }
            }
            Swal.close();
            Swal.fire('Saved', 'Attendance, marks, and answers processed.', 'success');
        } catch (e) {
            Swal.close();
            Swal.fire('Error', 'Network error while saving attendance', 'error');
        }
    });

    // Planner summary
    document.getElementById('plan_exam').addEventListener('change', () => {
        const examId = document.getElementById('plan_exam').value;
        const exam = findExam(examId);
        const meta = document.getElementById('planExamMeta');
        if (exam) {
            const type = document.querySelector('#plan_exam option:checked').getAttribute(
                'data-type') || 'General';
            const term = document.querySelector('#plan_exam option:checked').getAttribute(
                'data-term') || 'Term';
            meta.textContent = `Type: ${type} • Term: ${term}`;
            meta.style.display = '';
        } else {
            meta.textContent = '';
            meta.style.display = 'none';
        }
        const tbody = document.querySelector('#planTable tbody');
        if (!tbody) return;
        if (!exam || !Array.isArray(exam.papers) || !exam.papers.length) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted">No papers</td></tr>';
            return;
        }
        let html = '';
        exam.papers.forEach(p => {
            const time = `${(p.start_time || '--:--')} - ${(p.end_time || '--:--')}`;
            html += `<tr>
                <td>${escapeHtml(p.subject_name || 'Subject')}</td>
                <td>${escapeHtml(p.class_name || '-')}${p.section_name ? ' • ' + escapeHtml(p.section_name) : ''}</td>
                <td>${escapeHtml(p.exam_date || '-')}</td>
                <td>${escapeHtml(time)}</td>
                <td>${escapeHtml(p.room || '-')}</td>
                <td>${escapeHtml(String(p.total_marks || 0))} / ${escapeHtml(String(p.passing_marks || 0))}</td>
            </tr>`;
        });
        tbody.innerHTML = html;
    });
})
</script>