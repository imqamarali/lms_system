<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var array $exam */
/** @var array $teachers */

$this->title = ($exam['name'] ?? 'Exam') . ' • Evaluations';

$statusLabel = strtoupper($exam['status'] ?? 'DRAFT');
$statusClass = 'tag-' . strtolower(preg_replace('/[^a-z0-9]+/i', '-', $exam['status'] ?? 'draft'));

// Simple aggregates
$papers = isset($exam['papers']) && is_array($exam['papers']) ? $exam['papers'] : [];
$papersCount = count($papers);
$uniqueClasses = [];
$completedPapers = 0;
$upcomingPaper = null;
$todayTs = strtotime('today');
foreach ($papers as $paper) {
    if (!empty($paper['class_id'])) {
        $uniqueClasses[$paper['class_id']] = true;
    }
    $paperDate = strtotime($paper['exam_date'] ?? '');
    if ($paperDate !== false) {
        if ($paperDate < $todayTs) {
            $completedPapers++;
        } elseif ($paperDate >= $todayTs && ($upcomingPaper === null || $paperDate < $upcomingPaper['timestamp'])) {
            $upcomingPaper = [
                'timestamp' => $paperDate,
                'date_label' => !empty($paper['exam_date']) ? date('d M Y', $paperDate) : '—',
                'subject' => $paper['subject_name'] ?? 'Paper',
            ];
        }
    }
}
$classesCovered = count($uniqueClasses);
$upcomingLabel = $upcomingPaper ? ($upcomingPaper['date_label'] . ' • ' . Html::encode($upcomingPaper['subject'])) : 'No upcoming papers';

?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    .eval-page .top-stats-row {
        margin: 8px 0 12px;
    }

    .eval-page .stat-card {
        background: linear-gradient(135deg, #f8fafc 0%, #eef2f7 100%);
        border-radius: 12px;
        padding: 12px;
        display: flex;
        align-items: center;
        gap: 12px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
    }

    .eval-page .stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        background: rgba(71, 137, 202, 0.12);
        color: #1f3a5f;
    }

    .eval-page .stat-value {
        font-size: 20px;
        font-weight: 700;
        color: #0b2641;
        line-height: 1.1;
    }

    .eval-page .stat-label {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .08em;
        color: #6b7a8c;
    }

    .eval-page .stat-subtle {
        font-size: 11px;
        color: #64748b;
    }

    .eval-page .tag {
        padding: 3px 8px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
    }

    .eval-page .tag-draft {
        background: rgba(148, 163, 184, .18);
        color: #475569;
    }

    .eval-page .tag-scheduled {
        background: rgba(14, 165, 233, .15);
        color: #0284c7;
    }

    .eval-page .tag-ongoing {
        background: rgba(250, 204, 21, .18);
        color: #b45309;
    }

    .eval-page .tag-completed {
        background: rgba(34, 197, 94, .2);
        color: #047857;
    }

    .eval-page .tag-evaluations {
        background: rgba(99, 102, 241, .18);
        color: #4338ca;
    }

    .eval-page .tag-archived {
        background: rgba(148, 163, 184, .18);
        color: #334155;
    }

    .eval-page .session-chip {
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

    .eval-page .eval-panel .widget-main {
        padding: 16px;
    }

    .eval-page .eval-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 10px 14px;
    }

    .eval-page .table thead th {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .05em;
        background: #f1f5f9;
        color: #475569;
    }
</style>

<div class="main-content eval-page">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php?r=examination/dashboard">Examinations</a>
                </li>
                <li>
                    <a href="index.php?r=examination/exams">Manage Exams</a>
                </li>
                <li class="active">
                    <?= Html::encode($exam['name'] ?? 'Evaluations') ?>
                    <span style="margin-left:8px;">
                        <span class="tag <?= Html::encode($statusClass) ?>"><?= Html::encode($statusLabel) ?></span>
                        <span class="session-chip" style="margin-left:6px;">
                            <i class="fa fa-clock-o"></i>
                            <span><?= Html::encode(!empty($exam['start_date']) ? date('d M Y', strtotime($exam['start_date'])) : '—') ?>
                                –
                                <?= Html::encode(!empty($exam['end_date']) ? date('d M Y', strtotime($exam['end_date'])) : '—') ?></span>
                        </span>
                    </span>
                </li>
            </ul>
            <div class="nav-search" style="display:flex; gap:10px; align-items:center;">
                <a class="btn btn-white btn-sm" href="<?= Url::to(['examination/exam-detail']) ?>"
                    onclick="event.preventDefault(); postExamDetail(<?= (int)$exam['id'] ?>);">
                    <i class="fa fa-arrow-left"></i> Back to Exam
                </a>
            </div>
        </div>

        <div class="page-content">
            <div class="row top-stats-row">
                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon" style="background:rgba(99,102,241,0.12); color:#4338ca;">
                            <i class="fa fa-flag"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?= Html::encode($statusLabel) ?></div>
                            <div class="stat-label">Status</div>
                            <div class="stat-subtle"><?= Html::encode($exam['exam_type'] ?? 'General') ?> •
                                <?= Html::encode($exam['academic_term'] ?? 'Term') ?></div>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon" style="background:rgba(14,165,233,0.12); color:#0284c7;">
                            <i class="fa fa-file-text-o"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?= (int)$papersCount ?></div>
                            <div class="stat-label">Total Papers</div>
                            <div class="stat-subtle"><?= (int)$completedPapers ?> completed</div>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon" style="background:rgba(34,197,94,0.12); color:#059669;">
                            <i class="fa fa-university"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?= (int)$classesCovered ?></div>
                            <div class="stat-label">Classes Covered</div>
                            <div class="stat-subtle">upcoming: <?= Html::encode($upcomingLabel) ?></div>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon" style="background:rgba(234,179,8,0.14); color:#b45309;">
                            <i class="fa fa-calendar-check-o"></i>
                        </div>
                        <div>
                            <div class="stat-value">
                                <?= Html::encode($upcomingPaper ? date('d M', $upcomingPaper['timestamp']) : '—') ?>
                            </div>
                            <div class="stat-label">Next Paper</div>
                            <div class="stat-subtle"><?= Html::encode($upcomingPaper['subject'] ?? 'No upcoming') ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="widget-box eval-panel">
                <div class="widget-header widget-header-flat">
                    <h4 class="widget-title">
                        <i class="ace-icon fa fa-check-square-o"></i>
                        Evaluate Students
                    </h4>
                </div>
                <div class="widget-body">
                    <div class="widget-main">
                        <div class="eval-grid" style="margin-bottom:10px;">
                            <div>
                                <label>Paper / Subject</label>
                                <select id="eval_paper" class="form-control">
                                    <option value="">Select Paper</option>
                                    <?php foreach ($papers as $paper): ?>
                                        <option value="<?= (int)$paper['id'] ?>"
                                            data-class-id="<?= Html::encode($paper['class_id'] ?? '') ?>"
                                            data-section-id="<?= Html::encode($paper['section_id'] ?? '') ?>">
                                            <?= Html::encode(($paper['subject_name'] ?? 'Subject') . ' • ' . ($paper['exam_date'] ?? '')) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div>
                                <label>Student</label>
                                <select id="eval_student" class="form-control">
                                    <option value="">Select Student</option>
                                </select>
                            </div>
                            <div>
                                <label>Obtained Marks</label>
                                <input type="number" id="eval_marks" class="form-control" placeholder="Marks">
                            </div>
                            <div>
                                <label>Grade</label>
                                <input type="text" id="eval_grade" class="form-control" placeholder="Grade">
                            </div>
                            <div>
                                <label>Absent</label>
                                <div style="display:flex; align-items:center; gap:6px; padding-top:6px;">
                                    <input type="checkbox" id="eval_absent">
                                    <span class="text-muted" style="font-size:12px;">Mark student as absent</span>
                                </div>
                            </div>
                        </div>
                        <div style="display:flex; gap:8px; margin-bottom:12px;">
                            <button class="btn btn-primary btn-sm" onclick="saveEvaluation()">
                                <i class="fa fa-save"></i> Save Evaluation
                            </button>
                            <button class="btn btn-default btn-sm" onclick="reloadEvaluations()">
                                <i class="fa fa-refresh"></i> Refresh
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered" id="evalTable">
                                <thead>
                                    <tr>
                                        <th>Student</th>
                                        <th>Paper</th>
                                        <th>Marks</th>
                                        <th>Grade</th>
                                        <th>Recorded</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    const EVAL_EXAM_ID = <?= json_encode((int)$exam['id']) ?>;

    async function fetchJson(url) {
        const res = await fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        if (!res.ok) throw new Error('Network error');
        return res.json();
    }

    async function reloadEvaluations() {
        try {
            const data = await fetchJson(`index.php?r=examination/get-results&exam_id=${EVAL_EXAM_ID}`);
            const tbody = document.querySelector('#evalTable tbody');
            if (!tbody) return;
            if (!data.success || !data.data || !data.data.length) {
                tbody.innerHTML =
                    `<tr><td colspan="5" class="text-muted text-center">No evaluations recorded yet.</td></tr>`;
                return;
            }
            let html = '';
            data.data.forEach(row => {
                const added = row.added_at ? new Date(row.added_at).toLocaleString() : '-';
                html += `<tr>
                <td>${escapeHtml(row.student_name || '')}</td>
                <td>${escapeHtml(row.subject_name || 'All Papers')}</td>
                <td>${row.is_absent ? '<span class="label label-warning">Absent</span>' : escapeHtml(row.obtained_marks ?? '-')}</td>
                <td>${escapeHtml(row.grade || '-')}</td>
                <td>${added}</td>
            </tr>`;
            });
            tbody.innerHTML = html;
        } catch (e) {
            // no-op
        }
    }

    function escapeHtml(v) {
        if (v === null || v === undefined) return '';
        return String(v).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(
            /'/g, '&#39;');
    }

    async function populateStudentsForPaper(paperId) {
        const paperSelect = document.getElementById('eval_paper');
        const opt = [...paperSelect.options].find(o => String(o.value) === String(paperId));
        const classId = opt ? opt.getAttribute('data-class-id') : '';
        const sectionId = opt ? opt.getAttribute('data-section-id') : '';
        const studentSelect = document.getElementById('eval_student');
        studentSelect.innerHTML = '<option value="">Loading...</option>';
        if (!classId) {
            studentSelect.innerHTML = '<option value="">Select Paper first</option>';
            return;
        }
        try {
            const url =
                `index.php?r=examination/get-students&class_id=${encodeURIComponent(classId)}${sectionId ? '&section_id=' + encodeURIComponent(sectionId) : ''}`;
            const data = await fetchJson(url);
            if (!data.success || !data.data || !data.data.length) {
                studentSelect.innerHTML = '<option value="">No students</option>';
                return;
            }
            studentSelect.innerHTML = '<option value="">Select Student</option>' + data.data.map(s =>
                `<option value="${s.student_id}">${escapeHtml(s.student_name)} (${escapeHtml(s.student_id_code || '')})</option>`
            ).join('');
        } catch (e) {
            studentSelect.innerHTML = '<option value="">Failed to load</option>';
        }
    }

    async function saveEvaluation() {
        const paperId = document.getElementById('eval_paper').value;
        const studentId = document.getElementById('eval_student').value;
        const marks = document.getElementById('eval_marks').value;
        const grade = document.getElementById('eval_grade').value;
        const absent = document.getElementById('eval_absent').checked ? 1 : 0;

        if (!paperId || !studentId) {
            Swal.fire('Missing', 'Please select paper and student.', 'warning');
            return;
        }

        Swal.fire({
            title: 'Saving...',
            didOpen: () => Swal.showLoading(),
            allowOutsideClick: false
        });
        try {
            const payload = {
                exam_id: EVAL_EXAM_ID,
                exam_paper_id: paperId,
                student_id: studentId,
                obtained_marks: marks,
                grade: grade,
                is_absent: absent,
                _csrf: yii.getCsrfToken()
            };
            const res = await fetch('index.php?r=examination/save-result', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: new URLSearchParams(payload)
            });
            const data = await res.json();
            Swal.close();
            if (!data.success) {
                Swal.fire('Error', data.message || 'Unable to save evaluation', 'error');
                return;
            }
            Swal.fire('Saved', 'Evaluation recorded successfully', 'success');
            reloadEvaluations();
        } catch (e) {
            Swal.close();
            Swal.fire('Error', 'Network error', 'error');
        }
    }

    document.getElementById('eval_paper').addEventListener('change', (e) => {
        populateStudentsForPaper(e.target.value);
    });

    function postExamDetail(examId) {
        const form = document.createElement('form');
        form.method = 'post';
        form.action = '<?= Url::to(['examination/exam-detail']) ?>';
        form.style.display = 'none';
        const csrf = document.createElement('input');
        csrf.type = 'hidden';
        csrf.name = '<?= Yii::$app->request->csrfParam ?>';
        csrf.value = '<?= Yii::$app->request->getCsrfToken() ?>';
        form.appendChild(csrf);
        const eid = document.createElement('input');
        eid.type = 'hidden';
        eid.name = 'exam_id';
        eid.value = String(examId);
        form.appendChild(eid);
        document.body.appendChild(form);
        form.submit();
    }

    reloadEvaluations();
</script>