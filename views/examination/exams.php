<?php

use yii\helpers\Html;
use yii\helpers\Url;

?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
/* Top stats row and session chip */
.top-stats-row {
    margin-top: 10px;
    margin-bottom: 15px;
}

.stat-card {
    background: linear-gradient(135deg, #f8fafc 0%, #eef2f7 100%);
    border-radius: 12px;
    padding: 14px;
    display: flex;
    align-items: center;
    gap: 14px;
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    position: relative;
    overflow: hidden;
    border: 1px solid #e5e7eb;
}

.stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 14px 32px rgba(15, 23, 42, 0.12);
}

.stat-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    color: #1f3a5f;
    background: rgba(71, 137, 202, 0.12);
}

.stat-value {
    font-size: 22px;
    font-weight: 700;
    color: #0b2641;
    line-height: 1.1;
}

.stat-label {
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: #6b7a8c;
    margin-top: 2px;
}

.stat-subtle {
    font-size: 11px;
    color: #64748b;
    margin-top: 2px;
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

.exam-filters-wrapper {
    margin-bottom: 18px;
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 16px 20px;
}

.exam-filters-wrapper label {
    font-weight: 600;
    color: #0f172a;
}

.exam-summary {
    display: none;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 18px;
    color: #475569;
    font-size: 13px;
}

.exam-card-row {
    row-gap: 20px;
}

.exam-card-row>[class*="col-"] {
    margin-bottom: 20px;
}

.exam-card-item {
    background: #ffffff;
    border-radius: 12px;
    border: 1px solid #e5e7eb;
    box-shadow: 0 6px 18px rgba(15, 23, 42, 0.06);
    transition: all 0.2s ease;
    display: flex;
    flex-direction: column;
    height: 100%;
}

.exam-card-item:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 28px rgba(15, 23, 42, 0.12);
}

.exam-card-header {
    padding: 14px 16px 12px;
    border-bottom: 1px solid #edf1f7;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 10px;
}

.exam-card-title {
    font-size: 15px;
    font-weight: 600;
    color: #172b4d;
}

.exam-card-body {
    padding: 12px 16px;
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 10px;
    font-size: 12.5px;
    color: #4b5563;
}

.exam-card-footer {
    padding: 10px 16px;
    border-top: 1px solid #edf1f7;
    background: #f8fafc;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 11.5px;
}

.exam-piece {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 12px;
    color: #64748b;
}

.exam-actions .btn {
    margin-right: 6px;
}

.exam-actions .btn:last-child {
    margin-right: 0;
}

.exam-pagination {
    display: none;
    justify-content: center;
    align-items: center;
    gap: 12px;
    margin-top: 20px;
}

.exam-pagination .btn {
    min-width: 34px;
}

.exam-pagination span {
    font-size: 13px;
    color: #475569;
}

/* Exam Papers modal */
.exam-papers-modal {
    width: 760px !important;
    padding: 0 !important;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 18px 45px rgba(15, 23, 42, 0.22);
}

.exam-papers-modal .swal2-html-container {
    margin: 0;
    padding: 0;
}

.paper-modal {
    background: #fff;
    display: flex;
    flex-direction: column;
    gap: 18px;
}

.paper-modal__header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 16px;
    padding: 22px 26px 0;
}

.paper-modal__title {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.paper-modal__title h3 {
    margin: 0;
    font-size: 18px;
    font-weight: 600;
    color: #0f172a;
}

.paper-modal__title span {
    font-size: 12px;
    color: #64748b;
}

.paper-modal__actions {
    display: flex;
    gap: 10px;
}

.paper-modal__body {
    padding: 0 26px 20px;
}

.paper-modal__empty {
    border: 1px dashed #cbd5f5;
    border-radius: 12px;
    background: #f8fbff;
    padding: 18px;
    text-align: center;
    color: #475569;
    font-size: 13px;
}

.paper-modal__table {
    max-height: 360px;
    overflow-y: auto;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
}

.paper-modal__table table {
    width: 100%;
    border-collapse: collapse;
    font-size: 12.5px;
}

.paper-modal__table thead {
    background: #eff2f9;
}

.paper-modal__table thead th {
    text-transform: uppercase;
    letter-spacing: 0.06em;
    font-size: 11px;
    padding: 10px 12px;
    color: #475569;
}

.paper-modal__table tbody td {
    padding: 11px 12px;
    border-top: 1px solid #e2e8f0;
    vertical-align: top;
    color: #334155;
}

.paper-modal__table tbody tr:nth-child(odd) {
    background: #fafcff;
}

.paper-modal__table .meta-sub {
    display: block;
    font-size: 11px;
    color: #94a3b8;
    margin-top: 4px;
}

.paper-modal__attachments a {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    margin-right: 8px;
    color: #1d4ed8;
}

.paper-modal__attachments a i {
    font-size: 11px;
}

.paper-modal__row-actions {
    display: flex;
    justify-content: flex-end;
    gap: 6px;
}

@media (max-width: 600px) {
    .exam-papers-modal {
        width: 92% !important;
    }

    .paper-modal__header {
        flex-direction: column;
        align-items: stretch;
    }

    .paper-modal__actions {
        justify-content: flex-start;
    }
}

.tag {
    padding: 4px 10px;
    font-size: 11px;
    border-radius: 999px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: .05em;
}

.tag-draft {
    background: rgba(148, 163, 184, 0.18);
    color: #475569;
}

.tag-archived {
    background: rgba(148, 163, 184, 0.18);
    color: #334155;
}

.tag-scheduled {
    background: rgba(14, 165, 233, 0.15);
    color: #0284c7;
}

.tag-ongoing {
    background: rgba(250, 204, 21, 0.18);
    color: #b45309;
}

.tag-completed {
    background: rgba(34, 197, 94, 0.2);
    color: #047857;
}

.tag-evaluations {
    background: rgba(99, 102, 241, 0.18);
    color: #4338ca;
}

.paper-attachments-existing {
    margin-top: 8px;
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.paper-attachments-existing .attachment-chip {
    background: #f1f5f9;
    border-radius: 8px;
    padding: 6px 10px;
    font-size: 12px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.paper-attachments-existing .attachment-chip button {
    border: none;
    background: transparent;
    color: #ef4444;
    font-size: 12px;
    cursor: pointer;
}

.paper-attachments-existing .attachment-chip button:hover {
    text-decoration: underline;
}

.exam-modal-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
    gap: 14px 18px;
    width: 100%;
}

.exam-modal-grid .form-group {
    margin-bottom: 0;
}

.exam-modal-grid .form-group label {
    display: block;
    font-weight: 600;
    margin-bottom: 6px;
    color: #0f172a;
}

.exam-modal-grid .form-group.full-width {
    grid-column: 1 / -1;
}

.exam-modal-grid .form-group .inline-inputs {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 12px;
}

.exam-modal-grid .form-group .inline-inputs.two-cols {
    grid-template-columns: repeat(2, minmax(0, 1fr));
}

.swal2-popup.exam-modal--wide,
.swal2-popup.exam-modal--xl {
    padding: 28px 34px;
}

.swal2-popup.exam-modal--wide {
    width: 920px !important;
}

.swal2-popup.exam-modal--xl {
    width: 1080px !important;
}

.swal2-popup.exam-modal--wide .swal2-html-container,
.swal2-popup.exam-modal--xl .swal2-html-container {
    margin: 0;
    overflow: visible;
}
</style>

<?php
$pageSizeOptions = $pageSizeOptions ?? [6, 12, 18, 24, 36];
$defaultPageSize = (int)($defaultPageSize ?? 12);
$formatter = Yii::$app->formatter;
$formatDate = static function ($value, string $fallback = 'Not set') use ($formatter): string {
    if (empty($value)) {
        return $fallback;
    }

    try {
        return $formatter->asDate($value, 'php M j, Y');
    } catch (\Throwable $e) {
        return $fallback;
    }
};

$formatDateShort = static function ($value, string $fallback = '-') use ($formatter): string {
    if (empty($value)) {
        return $fallback;
    }

    try {
        return $formatter->asDate($value, 'php M j, Y');
    } catch (\Throwable $e) {
        return $fallback;
    }
};

$formatTime = static function ($value, string $fallback = '--:--') use ($formatter): string {
    if (empty($value)) {
        return $fallback;
    }

    try {
        return $formatter->asTime($value, 'php H:i');
    } catch (\Throwable $e) {
        return $fallback;
    }
};

$activeFilters = array_filter([
    'status' => $filters['status'] ?? null,
    'class_id' => $filters['class_id'] ?? null,
    'keyword' => $filters['keyword'] ?? null,
], static function ($value) {
    if ($value === null) {
        return false;
    }
    if (is_string($value) && trim($value) === '') {
        return false;
    }
    return true;
});
$hasActiveFilters = !empty($activeFilters);
?>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php?r=examination/dashboard">Examinations</a>
                </li>
                <li class="active">Manage Exams</li>
            </ul>
            <div class="nav-search" style="display:flex; gap:10px; align-items:center;">
                <button class="btn btn-primary btn-sm" onclick="showExamForm()">
                    <i class="fa fa-plus-circle"></i> Create Exam
                </button>
                <a class="btn btn-success btn-sm" href="<?= Url::to(['examination/schedule-paper']) ?>">
                    <i class="fa fa-calendar-plus-o"></i> Schedule Paper (Page)
                </a>
                <button class="btn btn-white btn-sm" id="seedExamsBtn">
                    <i class="fa fa-magic"></i> Load Sample Exams
                </button>
            </div>
        </div>

        <form id="schedulePaperRedirectForm" method="post" action="<?= Url::to(['examination/schedule-paper']) ?>"
            style="display:none;">
            <?= Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->getCsrfToken()) ?>
            <input type="hidden" name="exam_id" id="schedulePaperExamId">
        </form>

        <form id="examDetailRedirectForm" method="post" action="<?= Url::to(['examination/exam-detail']) ?>"
            style="display:none;">
            <?= Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->getCsrfToken()) ?>
            <input type="hidden" name="exam_id" id="examDetailExamId">
        </form>
        <form id="examEvaluateRedirectForm" method="post" action="<?= Url::to(['examination/evaluations']) ?>"
            style="display:none;">
            <?= Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->getCsrfToken()) ?>
            <input type="hidden" name="exam_id" id="eval_exam_id">
        </form>

        <div class="page-content">
            <div class="row top-stats-row">
                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon" style="background:rgba(99,102,241,0.12); color:#4338ca;">
                            <i class="fa fa-list-alt"></i>
                        </div>
                        <div>
                            <div class="stat-value" id="statTotalExams">0</div>
                            <div class="stat-label">Total Exams</div>
                            <div class="stat-subtle" id="statDraft">0 draft</div>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon" style="background:rgba(14,165,233,0.12); color:#0284c7;">
                            <i class="fa fa-calendar-check-o"></i>
                        </div>
                        <div>
                            <div class="stat-value" id="statScheduled">0</div>
                            <div class="stat-label">Scheduled / Ongoing</div>
                            <div class="stat-subtle" id="statOngoing">0 ongoing</div>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon" style="background:rgba(34,197,94,0.12); color:#059669;">
                            <i class="fa fa-check-circle"></i>
                        </div>
                        <div>
                            <div class="stat-value" id="statCompleted">0</div>
                            <div class="stat-label">Completed</div>
                            <div class="stat-subtle" id="statArchived">0 archived</div>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon" style="background:rgba(234,179,8,0.14); color:#b45309;">
                            <i class="fa fa-star"></i>
                        </div>
                        <div>
                            <div class="stat-value" id="statEvaluations">0</div>
                            <div class="stat-label">Evaluations</div>
                            <div class="stat-subtle">ready for evaluation</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="exam-filters-wrapper" style="display:none;">
                <form id="examFilterForm" method="get" action="<?= Url::to(['examination/exams']) ?>">
                    <fieldset>
                        <div class="row" style="display:flex; align-items:flex-end;">
                            <div class="col-sm-3">
                                <label>Exam Name</label>
                                <input type="text" class="form-control" id="filterKeyword" name="keyword"
                                    placeholder="Search exam name"
                                    value="<?= Html::encode($filters['keyword'] ?? '') ?>">
                            </div>
                            <div class="col-sm-2">
                                <label>Status</label>
                                <select id="filterStatus" name="status" class="form-control">
                                    <option value="">All Statuses</option>
                                    <option value="draft"
                                        <?= (isset($filters['status']) && $filters['status'] === 'draft') ? 'selected' : '' ?>>
                                        Draft</option>
                                    <option value="scheduled"
                                        <?= (isset($filters['status']) && $filters['status'] === 'scheduled') ? 'selected' : '' ?>>
                                        Scheduled</option>
                                    <option value="ongoing"
                                        <?= (isset($filters['status']) && $filters['status'] === 'ongoing') ? 'selected' : '' ?>>
                                        Ongoing</option>
                                    <option value="completed"
                                        <?= (isset($filters['status']) && $filters['status'] === 'completed') ? 'selected' : '' ?>>
                                        Completed</option>
                                    <option value="archived"
                                        <?= (isset($filters['status']) && $filters['status'] === 'archived') ? 'selected' : '' ?>>
                                        Archived</option>
                                </select>
                            </div>
                            <div class="col-sm-2">
                                <label>Class</label>
                                <select id="filterClass" name="class_id" class="form-control">
                                    <option value="">All Classes</option>
                                    <?php foreach ($classes as $class): ?>
                                    <option value="<?= Html::encode($class['id']) ?>"
                                        <?= (isset($filters['class_id']) && (string)$filters['class_id'] === (string)$class['id']) ? 'selected' : '' ?>>
                                        <?= Html::encode($class['class_name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-sm-2">
                                <label>Exams to Show</label>
                                <select id="filterPerPage" name="per_page" class="form-control"
                                    data-default="<?= $defaultPageSize ?>">
                                    <?php foreach ($pageSizeOptions as $option): ?>
                                    <option value="<?= (int)$option ?>"
                                        <?= ((int)$defaultPageSize === (int)$option) ? 'selected' : '' ?>>
                                        <?= Html::encode($option) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-sm-3" style="display:flex; gap:8px; align-items:center;">
                                <button type="button" class="btn btn-purple btn-sm" id="filterSearchBtn">
                                    <span class="ace-icon fa fa-search icon-on-right bigger-110"></span>
                                    Search
                                </button>
                                <button type="button" class="btn btn-white btn-sm" id="filterResetBtn">
                                    Reset
                                </button>
                            </div>
                        </div>
                    </fieldset>
                </form>
            </div>

            <div class="hr hr-18 dotted hr-double"></div>

            <div class="widget-box">
                <div class="widget-header widget-header-blue">
                    <h4 class="widget-title lighter">
                        <i class="ace-icon fa fa-calendar"></i>
                        Examination Planner
                    </h4>
                </div>

                <div class="widget-body">
                    <div class="widget-main">
                        <div class="exam-summary" id="examSummary" style="display:none;"></div>
                        <div class="row exam-card-row" id="exam-list" style="row-gap:20px;"></div>
                        <div class="exam-pagination" id="examPagination" style="display:none;">
                            <button type="button" class="btn btn-white btn-sm" id="examPrevBtn">
                                <i class="fa fa-chevron-left"></i>
                            </button>
                            <span id="examPaginationInfo"></span>
                            <button type="button" class="btn btn-white btn-sm" id="examNextBtn">
                                <i class="fa fa-chevron-right"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="exams-data" style="display:none;">
    <?= json_encode($exams, JSON_UNESCAPED_UNICODE) ?>
</div>
<div id="classes-data" style="display:none;">
    <?= json_encode($classes, JSON_UNESCAPED_UNICODE) ?>
</div>
<div id="subjects-data" style="display:none;">
    <?= json_encode($subjects, JSON_UNESCAPED_UNICODE) ?>
</div>
<div id="teachers-data" style="display:none;">
    <?= json_encode($teachers, JSON_UNESCAPED_UNICODE) ?>
</div>
<div id="subject-groups-data" style="display:none;">
    <?= json_encode($subjectGroups ?? [], JSON_UNESCAPED_UNICODE) ?>
</div>

<script>
const examsStore = JSON.parse(document.getElementById('exams-data').textContent || '[]');
const classesStore = JSON.parse(document.getElementById('classes-data').textContent || '[]');
const subjectsStore = JSON.parse(document.getElementById('subjects-data').textContent || '[]');
const teachersStore = JSON.parse(document.getElementById('teachers-data').textContent || '[]');
const subjectGroupsStore = JSON.parse(document.getElementById('subject-groups-data').textContent || '[]');
const seedExamsBtn = document.getElementById('seedExamsBtn');
const filterKeyword = document.getElementById('filterKeyword');
const filterStatus = document.getElementById('filterStatus');
const filterClass = document.getElementById('filterClass');
const filterPerPage = document.getElementById('filterPerPage');
const filterSearchBtn = document.getElementById('filterSearchBtn');
const filterResetBtn = document.getElementById('filterResetBtn');
const examListEl = document.getElementById('exam-list');
const summaryEl = document.getElementById('examSummary');
const paginationEl = document.getElementById('examPagination');
const paginationInfoEl = document.getElementById('examPaginationInfo');
const prevBtn = document.getElementById('examPrevBtn');
const nextBtn = document.getElementById('examNextBtn');
const defaultPageSize = parseInt(filterPerPage?.dataset?.default || filterPerPage?.value || 12, 10) || 12;

function renderTopStats() {
    const total = examsStore.length;
    const counts = examsStore.reduce((acc, exam) => {
        const st = (exam.status || 'draft').toLowerCase();
        acc[st] = (acc[st] || 0) + 1;
        return acc;
    }, {});
    const by = key => counts[key] || 0;
    const el = id => document.getElementById(id);
    el('statTotalExams') && (el('statTotalExams').textContent = String(total));
    el('statDraft') && (el('statDraft').textContent = `${by('draft')} draft`);
    el('statScheduled') && (el('statScheduled').textContent = String(by('scheduled') + by('ongoing')));
    el('statOngoing') && (el('statOngoing').textContent = `${by('ongoing')} ongoing`);
    el('statCompleted') && (el('statCompleted').textContent = String(by('completed')));
    el('statArchived') && (el('statArchived').textContent = `${by('archived')} archived`);
    el('statEvaluations') && (el('statEvaluations').textContent = String(by('evaluations') || 0));
}

let filteredExams = [...examsStore];
let currentPage = 1;
let pageSize = parseInt(filterPerPage?.value || defaultPageSize, 10) || defaultPageSize;

const DEFAULT_DATE_OPTIONS = {
    day: 'numeric',
    month: 'short',
    year: 'numeric'
};

function formatDateLabel(value, fallback = 'Not set', options = DEFAULT_DATE_OPTIONS) {
    if (!value) {
        return fallback;
    }
    const date = new Date(value);
    if (Number.isNaN(date.getTime())) {
        return fallback;
    }
    return date.toLocaleDateString(undefined, options);
}

function formatTimeLabel(value, fallback = '--:--') {
    if (!value) {
        return fallback;
    }
    const parts = String(value).split(':');
    const hours = parts[0] ? parts[0].padStart(2, '0') : '';
    const minutes = parts[1] ? parts[1].padStart(2, '0') : '00';
    if (!hours) {
        return fallback;
    }
    return `${hours}:${minutes}`;
}

function getSubjectGroupsForClass(classId) {
    if (!classId) {
        return [];
    }
    return subjectGroupsStore.filter(group => String(group.class_id) === String(classId));
}

function populateSubjectGroupSelect(classId, selectedGroupId = null) {
    const select = document.getElementById('paper_subject_group');
    if (!select) {
        return;
    }

    if (!classId) {
        select.innerHTML = '<option value="">Select Subject Group</option>';
        select.disabled = true;
        return;
    }

    const groups = getSubjectGroupsForClass(classId);
    if (!groups.length) {
        select.innerHTML = '<option value="">No subject groups for this class</option>';
        select.disabled = true;
        return;
    }

    select.disabled = false;
    const optionsHtml = groups.map(group => {
        const subjectCount = Array.isArray(group.subject_ids) ? group.subject_ids.length : 0;
        const label =
            `${escapeHtml(group.group_name || 'Subject Group')}${subjectCount ? ` • ${subjectCount} subject${subjectCount > 1 ? 's' : ''}` : ''}`;
        return `<option value="${group.id}">${label}</option>`;
    }).join('');
    select.innerHTML = '<option value="">Select Subject Group</option>' + optionsHtml;

    if (selectedGroupId) {
        select.value = selectedGroupId;
    }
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

function toggleSeedButton() {
    if (!seedExamsBtn) {
        return;
    }
    seedExamsBtn.style.display = '';
}

function updateSummary(total, start, end, totalPages) {
    if (!summaryEl) {
        return;
    }
    if (!total) {
        summaryEl.style.display = 'none';
        summaryEl.innerHTML = '';
        return;
    }

    summaryEl.style.display = 'flex';
    summaryEl.innerHTML = `
        <span>Showing <strong>${start}</strong> – <strong>${end}</strong> of <strong>${total}</strong> exams</span>
        <span>Page <strong>${currentPage}</strong> of <strong>${totalPages}</strong></span>
    `;
}

function updatePagination(totalPages) {
    if (!paginationEl) {
        return;
    }

    if (!filteredExams.length || totalPages <= 1) {
        paginationEl.style.display = 'none';
        return;
    }

    paginationEl.style.display = 'flex';

    if (prevBtn) {
        prevBtn.disabled = currentPage <= 1;
    }

    if (nextBtn) {
        nextBtn.disabled = currentPage >= totalPages;
    }

    if (paginationInfoEl) {
        paginationInfoEl.textContent = `Page ${currentPage} of ${totalPages}`;
    }
}

function renderExams() {
    if (!examListEl) {
        return;
    }

    if (!Number.isFinite(pageSize) || pageSize <= 0) {
        pageSize = defaultPageSize;
    }

    const total = filteredExams.length;

    if (total === 0) {
        examListEl.innerHTML = `
            <div class="col-xs-12">
                <div class="alert alert-info">
                    ${examsStore.length === 0
                        ? 'No exams found yet. Click "Load Sample Exams" to generate demo records or use "Create Exam" to add one.'
                        : 'No exams match your filter criteria.'}
                </div>
            </div>
        `;
        updateSummary(0, 0, 0, 1);
        updatePagination(0);
        toggleSeedButton();
        renderTopStats();
        renderTopStats();
        return;
    }

    const totalPages = Math.max(1, Math.ceil(total / pageSize));
    if (currentPage > totalPages) {
        currentPage = totalPages;
    }
    if (currentPage < 1) {
        currentPage = 1;
    }

    const startIndex = (currentPage - 1) * pageSize;
    const endIndex = Math.min(startIndex + pageSize, total);
    const pageItems = filteredExams.slice(startIndex, endIndex);

    let html = '';

    pageItems.forEach(exam => {
        const examId = Number(exam.id) || 0;
        const papers = Array.isArray(exam.papers) ? exam.papers : [];
        const firstPaper = papers.length ? papers[0] : null;
        const statusValue = String(exam.status || 'draft').toLowerCase();
        const tagClass = `tag-${statusValue.replace(/[^a-z0-9-]/g, '')}`;
        const startLabel = formatDateLabel(exam.start_date);
        const endLabel = formatDateLabel(exam.end_date);
        const createdLabel = formatDateLabel(exam.created_at, '—');
        const firstPaperLabel = firstPaper ? formatDateLabel(firstPaper.exam_date, '-') : '-';
        const firstPaperTime = firstPaper && (firstPaper.start_time || firstPaper.end_time) ?
            `${formatTimeLabel(firstPaper.start_time, '--:--')} - ${formatTimeLabel(firstPaper.end_time, '--:--')}` :
            '';
        const isPublished = !!exam.published_at;
        const publishButton = isPublished ? '' : `
                <button class="btn btn-xs btn-success" onclick="publishExamResults(${examId})">
                    <i class="fa fa-upload"></i>
                </button>
            `;
        const revertButton = isPublished ? `
                <button class="btn btn-xs btn-inverse" onclick="revertExamResults(${examId})">
                    <i class="fa fa-undo"></i>
                </button>
            ` : '';

        html += `
            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-3">
                <div class="exam-card-item">
                    <div class="exam-card-header">
                        <div>
                            <div class="exam-card-title">${escapeHtml(exam.name || 'Exam')}</div>
                            <div style="font-size:12px; color:#94a3b8; margin-top:4px;">
                                ${escapeHtml(exam.exam_type || 'General')} • ${escapeHtml(exam.academic_term || 'Term')}
                            </div>
                        </div>
                        <span class="tag ${escapeHtml(tagClass)}">${escapeHtml((exam.status || 'draft').toUpperCase())}</span>
                    </div>
                    <div class="exam-card-body">
                        <div class="exam-piece">
                            <i class="fa fa-calendar"></i>
                            <div>
                                <div>Start: <strong>${escapeHtml(startLabel)}</strong></div>
                                <div>End: <strong>${escapeHtml(endLabel)}</strong></div>
                            </div>
                        </div>
                        <div class="exam-piece">
                            <i class="fa fa-file-text-o"></i>
                            <div>
                                <div><strong>${papers.length}</strong> Papers scheduled</div>
                                ${papers.length ? `<div style="font-size:11px; color:#94a3b8;">First paper: ${escapeHtml(firstPaperLabel)}${firstPaperTime ? ` <span>(${escapeHtml(firstPaperTime)})</span>` : ''}</div>` : ''}
                            </div>
                        </div>
                        <div class="exam-piece">
                            <i class="fa fa-users"></i>
                            <div><strong>${Number(exam.students_evaluated || 0)}</strong> Students evaluated</div>
                        </div>
                        ${exam.description ? `<div style="font-size:12px; color:#64748b; line-height:1.4; border-left:3px solid #e2e8f0; padding-left:10px;">${escapeHtml(exam.description)}</div>` : ''}
                    </div>
                    <div class="exam-card-footer">
                        <div class="exam-actions">
                            <button class="btn btn-xs btn-info" onclick="viewExamDetail(${examId})">
                                <i class="fa fa-calendar-plus-o"></i>
                            </button>
                            <button class="btn btn-xs btn-warning" onclick="showExamForm(${examId})">
                                <i class="fa fa-pencil"></i>
                            </button>
                            <button class="btn btn-xs btn-purple" onclick="changeExamStatus(${examId}, '${escapeHtml(statusValue)}')">
                                <i class="fa fa-flag"></i>
                            </button>
                            ${statusValue === 'evaluations' ? `
                                <button class="btn btn-xs btn-primary" onclick="evaluateExam(${examId})">
                                    <i class="fa fa-check-square-o"></i>
                                </button>
                            ` : ''}
                            ${publishButton}
                            ${revertButton}
                            <button class="btn btn-xs btn-danger" onclick="deleteExam(${examId})">
                                <i class="fa fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;
    });

    examListEl.innerHTML = html;
    updateSummary(total, startIndex + 1, endIndex, totalPages);
    updatePagination(totalPages);
    toggleSeedButton();
}

function applyFilters(resetPage = true) {
    if (filterPerPage) {
        const selectedSize = parseInt(filterPerPage.value, 10);
        pageSize = Number.isFinite(selectedSize) && selectedSize > 0 ? selectedSize : defaultPageSize;
    }
    renderTopStats();

    const keywordValue = (filterKeyword?.value || '').trim().toLowerCase();
    const statusValue = filterStatus?.value || '';
    const classValue = filterClass?.value || '';

    filteredExams = examsStore.filter(exam => {
        if (statusValue && exam.status !== statusValue) {
            return false;
        }

        if (classValue) {
            const hasClass = Array.isArray(exam.papers) ?
                exam.papers.some(paper => String(paper.class_id) === String(classValue)) :
                false;
            if (!hasClass) {
                return false;
            }
        }

        if (keywordValue) {
            const haystack = `${exam.name || ''} ${exam.exam_type || ''} ${exam.academic_term || ''}`
                .toLowerCase();
            if (!haystack.includes(keywordValue)) {
                return false;
            }
        }

        return true;
    });

    if (resetPage) {
        currentPage = 1;
    }

    renderExams();
}

function resetFilters() {
    if (filterKeyword) {
        filterKeyword.value = '';
    }
    if (filterStatus) {
        filterStatus.value = '';
    }
    if (filterClass) {
        filterClass.value = '';
    }
    if (filterPerPage) {
        filterPerPage.value = String(defaultPageSize);
    }

    pageSize = defaultPageSize;
    currentPage = 1;
    applyFilters(true);
}

function seedSampleExams() {
    if (seedExamsBtn) {
        seedExamsBtn.disabled = true;
    }

    Swal.fire({
        title: 'Loading sample exams...',
        didOpen: () => Swal.showLoading(),
        allowOutsideClick: false
    });

    $.ajax({
        url: 'index.php?r=examination/seed-exams',
        type: 'POST',
        dataType: 'json',
        data: {
            _csrf: yii.getCsrfToken()
        },
        success: function(response) {
            Swal.close();
            if (response && response.success) {
                const created = response.data && typeof response.data.created === 'number' ? response.data
                    .created : 0;
                const title = created > 0 ? 'Ready' : 'Nothing to do';
                const message = response.message || (created > 0 ? 'Sample exams created successfully.' :
                    'No new exams were created.');
                const icon = created > 0 ? 'success' : 'info';

                Swal.fire(title, message, icon).then(() => {
                    if (seedExamsBtn) {
                        seedExamsBtn.disabled = false;
                    }
                    if (created > 0) {
                        window.location.reload();
                    }
                });
            } else {
                if (seedExamsBtn) {
                    seedExamsBtn.disabled = false;
                }
                Swal.fire('Error', response && response.message ? response.message :
                    'Failed to seed exams.', 'error');
            }
        },
        error: function() {
            Swal.close();
            if (seedExamsBtn) {
                seedExamsBtn.disabled = false;
            }
            Swal.fire('Error', 'Network error while seeding exams.', 'error');
        }
    });
}

function showExamForm(examId = null) {
    const isEdit = !!examId;

    const formHtml = `
            <div style="text-align:left;">
                <div class="form-group">
                    <label>Exam Name <span class="text-danger">*</span></label>
                    <input type="text" id="exam_name" class="form-control" placeholder="e.g., Mid Term Examination">
                </div>
                <div class="form-group">
                    <label>Exam Type</label>
                    <input type="text" id="exam_type" class="form-control" placeholder="e.g., Mid Term / Final">
                </div>
                <div class="form-group">
                    <label>Academic Term</label>
                    <input type="text" id="academic_term" class="form-control" placeholder="e.g., 2025 Term 1">
                </div>
                <div class="form-group">
                    <label>Duration</label>
                    <div style="display:flex; gap:10px;">
                        <input type="date" id="exam_start" class="form-control">
                        <input type="date" id="exam_end" class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select id="exam_status" class="form-control">
                        <option value="draft">Draft</option>
                        <option value="scheduled">Scheduled</option>
                        <option value="ongoing">Ongoing</option>
                        <option value="completed">Completed</option>
                        <option value="archived">Archived</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea id="exam_description" class="form-control" rows="3" placeholder="Notes, syllabus coverage, etc."></textarea>
                </div>
            </div>
        `;

    Swal.fire({
        title: isEdit ? '<i class="fa fa-pencil"></i> Update Exam' :
            '<i class="fa fa-plus-circle"></i> Create Exam',
        html: formHtml,
        focusConfirm: false,
        width: 600,
        showCancelButton: true,
        confirmButtonText: isEdit ? 'Update Exam' : 'Create Exam',
        didOpen: async () => {
            if (isEdit) {
                try {
                    const data = await fetchJson(`index.php?r=examination/get-exam&id=${examId}`);
                    if (data.success && data.data) {
                        const exam = data.data;
                        document.getElementById('exam_name').value = exam.name || '';
                        document.getElementById('exam_type').value = exam.exam_type || '';
                        document.getElementById('academic_term').value = exam.academic_term || '';
                        document.getElementById('exam_start').value = exam.start_date || '';
                        document.getElementById('exam_end').value = exam.end_date || '';
                        document.getElementById('exam_status').value = exam.status || 'draft';
                        document.getElementById('exam_description').value = exam.description || '';
                    }
                } catch (err) {
                    Swal.showValidationMessage(err.message || 'Failed to load exam');
                }
            }
        },
        preConfirm: () => {
            const name = document.getElementById('exam_name').value.trim();
            if (!name) {
                Swal.showValidationMessage('Exam name is required');
                return false;
            }

            return {
                exam_id: examId,
                name: name,
                exam_type: document.getElementById('exam_type').value.trim(),
                academic_term: document.getElementById('academic_term').value.trim(),
                start_date: document.getElementById('exam_start').value,
                end_date: document.getElementById('exam_end').value,
                status: document.getElementById('exam_status').value,
                description: document.getElementById('exam_description').value.trim()
            };
        }
    }).then(result => {
        if (result.isConfirmed && result.value) {
            saveExam(result.value);
        }
    });
}

function saveExam(payload) {
    Swal.fire({
        title: 'Saving...',
        didOpen: () => Swal.showLoading(),
        allowOutsideClick: false
    });

    $.ajax({
        url: 'index.php?r=examination/save-exam',
        type: 'POST',
        data: Object.assign({}, payload, {
            _csrf: yii.getCsrfToken()
        }),
        dataType: 'json',
        success: function(response) {
            Swal.close();
            if (response.success) {
                Swal.fire('Success', response.message, 'success').then(() => {
                    window.location.reload();
                });
            } else {
                Swal.fire('Error', response.message || 'Unable to save exam', 'error');
            }
        },
        error: function() {
            Swal.close();
            Swal.fire('Error', 'Network error while saving exam', 'error');
        }
    });
}

function deleteExam(examId) {
    Swal.fire({
        title: 'Delete exam?',
        text: 'This will remove the exam and all its schedules/results.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Delete'
    }).then(result => {
        if (result.isConfirmed) {
            $.ajax({
                url: 'index.php?r=examination/delete-exam',
                type: 'POST',
                data: {
                    exam_id: examId,
                    _csrf: yii.getCsrfToken()
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire('Deleted', response.message, 'success').then(() => {
                            window.location.reload();
                        });
                    } else {
                        Swal.fire('Error', response.message || 'Failed to delete exam', 'error');
                    }
                }
            });
        }
    });
}

function goToSchedulePaper(examId) {
    const redirectForm = document.getElementById('schedulePaperRedirectForm');
    const examInput = document.getElementById('schedulePaperExamId');
    if (!examId || !redirectForm || !examInput) {
        return;
    }
    examInput.value = examId;
    redirectForm.submit();
}

function viewExamDetail(examId) {
    const detailForm = document.getElementById('examDetailRedirectForm');
    const examInput = document.getElementById('examDetailExamId');
    if (!examId || !detailForm || !examInput) {
        return;
    }
    examInput.value = examId;
    detailForm.submit();
}

async function openPaperManager(examId) {
    try {
        const data = await fetchJson(`index.php?r=examination/get-exam&id=${examId}`);
        if (!data.success) {
            throw new Error(data.message || 'Unable to load exam');
        }

        const exam = data.data;
        const papers = exam.papers || [];
        const startLabel = formatDateLabel(exam.start_date, 'Not set');
        const endLabel = formatDateLabel(exam.end_date, 'Not set');
        const windowLabel = exam.start_date || exam.end_date ?
            `${startLabel} – ${endLabel}` :
            'Schedule not defined';
        const statusLabel = (exam.status || 'draft').toUpperCase();

        let html = `
        <div class="paper-modal">
            <div class="paper-modal__header">
                <div class="paper-modal__title">
                    <h3>${escapeHtml(exam.name)}</h3>
                    <span>${escapeHtml(exam.academic_term || '-')}, ${escapeHtml(exam.exam_type || 'General')} • ${escapeHtml(windowLabel)} • ${escapeHtml(statusLabel)}</span>
                </div>
                <div class="paper-modal__actions">
                    <button class="btn btn-sm btn-primary" onclick="goToSchedulePaper(${exam.id})">
                        <i class="fa fa-plus-circle"></i> Schedule Paper
                    </button>
                </div>
            </div>
            <div class="paper-modal__body">
        `;

        if (!papers.length) {
            html += `<div class="paper-modal__empty">
                        <i class="fa fa-info-circle"></i> No exam papers scheduled yet. Use "Schedule Paper" to add one.
                    </div>`;
        } else {
            html += `<div class="paper-modal__table">
                        <table>
                            <thead>
                                <tr>
                                    <th>Subject</th>
                                    <th>Class / Section</th>
                                    <th>Schedule</th>
                                    <th>Room</th>
                                    <th>Marks</th>
                                    <th>Invigilators</th>
                                    <th>Attachments</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>`;

            papers.forEach(paper => {
                const invigilators = paper.invigilator_ids ? paper.invigilator_ids.split(',').length : 0;
                const paperDate = formatDateLabel(paper.exam_date, '-');
                const startTime = formatTimeLabel(paper.start_time, '--:--');
                const endTime = formatTimeLabel(paper.end_time, '--:--');
                const attachments = Array.isArray(paper.attachments) ? paper.attachments : [];
                const attachmentsHtml = attachments.length ?
                    `<div class="paper-modal__attachments">${attachments.map((attachment, index) => {
                        const relativePath = attachment.path ? attachment.path : '';
                        const url = attachment.url ? attachment.url : ('/' + relativePath);
                        const safeUrl = encodeURI(url);
                        const label = escapeHtml(attachment.name || `File ${index + 1}`);
                        return `<a href="${safeUrl}" target="_blank" rel="noopener"><i class="fa fa-paperclip"></i>${label}</a>`;
                    }).join('')}</div>` :
                    '<span class="text-muted">None</span>';

                html += `
                    <tr>
                        <td><strong>${escapeHtml(paper.subject_name || 'Subject')}</strong></td>
                        <td>${escapeHtml(paper.class_name || '-')}
                            ${paper.section_name ? `<span class="meta-sub">Section ${escapeHtml(paper.section_name)}</span>` : ''}
                        </td>
                        <td>${escapeHtml(paperDate)}
                            <span class="meta-sub">${escapeHtml(startTime)} - ${escapeHtml(endTime)}</span>
                        </td>
                        <td>${escapeHtml(paper.room || '-')}</td>
                        <td>${escapeHtml(paper.total_marks || 0)}
                            <span class="meta-sub">Pass ${escapeHtml(paper.passing_marks || 0)}</span>
                        </td>
                        <td>${invigilators || '—'}</td>
                        <td>${attachmentsHtml}</td>
                        <td>
                            <div class="paper-modal__row-actions">
                                <button class="btn btn-xs btn-warning" onclick="showPaperForm(${exam.id}, ${paper.id}); Swal.close();">
                                    <i class="fa fa-pencil"></i>
                                </button>
                                <button class="btn btn-xs btn-danger" onclick="deletePaper(${paper.id}, ${exam.id}); Swal.close();">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>`;
            });

            html += `
                            </tbody>
                        </table>
                    </div>`;
        }

        html += `
            </div>
        </div>`;

        Swal.fire({
            html: html,
            position: 'top',
            showConfirmButton: false,
            focusConfirm: false,
            customClass: {
                popup: 'exam-papers-modal'
            },
            showCloseButton: true
        });
    } catch (error) {
        Swal.fire('Error', error.message || 'Failed to open manager', 'error');
    }
}

async function showPaperForm(examId, paperId = null) {
    const examData = await fetchJson(`index.php?r=examination/get-exam&id=${examId}`);
    if (!examData.success) {
        Swal.fire('Error', examData.message || 'Unable to load exam', 'error');
        return;
    }

    const paper = paperId ? (examData.data.papers || []).find(p => Number(p.id) === Number(paperId)) : null;

    const classOptions = classesStore.map(cls => `<option value="${cls.id}">${escapeHtml(cls.class_name)}</option>`)
        .join('');
    const subjectOptions = subjectsStore.map(sub =>
        `<option value="${sub.id}">${escapeHtml(sub.subject_name)}</option>`).join('');
    const teacherOptions = teachersStore.map(teacher =>
        `<option value="${teacher.id}">${escapeHtml(teacher.teacher_name)}</option>`).join('');
    const initialAttachments = paper && Array.isArray(paper.attachments) ? paper.attachments.map(attachment => {
        const rawPath = attachment.path ? attachment.path : (attachment.url ? attachment.url.replace(
            /^https?:\/\/[^/]+/i, '') : '');
        const normalizedPath = rawPath ? rawPath.replace(/^\/+/, '') : '';
        return {
            name: attachment.name || attachment.filename || 'Attachment',
            path: normalizedPath,
            size: attachment.size || null,
            uploaded_at: attachment.uploaded_at || attachment.uploadedAt || null,
        };
    }).filter(item => item.path) : [];
    let retainedAttachments = initialAttachments.slice(0, 3);

    const formHtml = `
        <div class="exam-modal-grid">
            <div class="form-group">
                <label>Class <span class="text-danger">*</span></label>
                <select id="paper_class" class="form-control">
                    <option value="">Select Class</option>
                    ${classOptions}
                </select>
            </div>
            <div class="form-group">
                <label>Section</label>
                <select id="paper_section" class="form-control">
                    <option value="">-- Select --</option>
                </select>
            </div>
            <div class="form-group">
                <label>Subject Group</label>
                <select id="paper_subject_group" class="form-control" disabled>
                    <option value="">Select Subject Group</option>
                </select>
                <small class="text-muted">Automatically filtered by class.</small>
            </div>
            <div class="form-group">
                <label>Subject <span class="text-danger">*</span></label>
                <select id="paper_subject" class="form-control">
                    <option value="">Select Subject</option>
                    ${subjectOptions}
                </select>
            </div>
            <div class="form-group">
                <label>Hall / Room</label>
                <input type="text" id="paper_room" class="form-control" placeholder="Auditorium, Lab 2, ...">
            </div>
            <div class="form-group">
                <label>Exam Date <span class="text-danger">*</span></label>
                <input type="date" id="paper_date" class="form-control">
            </div>
            <div class="form-group">
                <label>Start Time</label>
                <input type="time" id="paper_start" class="form-control">
            </div>
            <div class="form-group">
                <label>End Time</label>
                <input type="time" id="paper_end" class="form-control">
            </div>
            <div class="form-group">
                <label>Total Marks</label>
                <input type="number" id="paper_total" class="form-control" value="100" min="0" step="1" placeholder="Total">
            </div>
            <div class="form-group">
                <label>Passing Marks</label>
                <input type="number" id="paper_passing" class="form-control" value="33" min="0" step="1" placeholder="Passing">
            </div>
            <div class="form-group full-width">
                <label>Reference Files (PDF / DOC, max 3)</label>
                <input type="file" id="paper_attachments" class="form-control" multiple accept=".pdf,.doc,.docx">
                <small class="text-muted">Upload up to three PDF or Word documents. Existing files are kept unless removed.</small>
                <div id="paper_existing_attachments" class="paper-attachments-existing"></div>
            </div>
            <div class="form-group full-width">
                <label>Invigilators</label>
                <select id="paper_invigilators" class="form-control" multiple size="6">
                    ${teacherOptions}
                </select>
                <small class="text-muted">Hold Ctrl/Cmd to select multiple teachers</small>
            </div>
            <div class="form-group full-width">
                <label>Syllabus & Notes</label>
                <textarea id="paper_syllabus" class="form-control" rows="3" placeholder="Topics, syllabus coverage"></textarea>
            </div>
        </div>
    `;

    Swal.fire({
        title: paperId ? '<i class="fa fa-pencil"></i> Update Exam Paper' :
            '<i class="fa fa-plus"></i> Schedule Exam Paper',
        html: formHtml,
        width: 880,
        showCancelButton: true,
        confirmButtonText: paperId ? 'Update Paper' : 'Schedule Paper',
        customClass: {
            popup: 'exam-modal--wide'
        },
        didOpen: async () => {
            const classSelect = document.getElementById('paper_class');
            const sectionSelect = document.getElementById('paper_section');
            const subjectGroupSelect = document.getElementById('paper_subject_group');
            const attachmentsListEl = document.getElementById('paper_existing_attachments');

            const renderExistingAttachments = () => {
                if (!attachmentsListEl) {
                    return;
                }
                attachmentsListEl.innerHTML = '';
                if (!retainedAttachments.length) {
                    attachmentsListEl.innerHTML =
                        '<span class="text-muted" style="font-size:12px;">No existing files.</span>';
                    return;
                }
                retainedAttachments.forEach((attachment, index) => {
                    const chip = document.createElement('span');
                    chip.className = 'attachment-chip';
                    chip.innerHTML =
                        `<i class="fa fa-file-text-o"></i> ${escapeHtml(attachment.name || 'Attachment')} <button type="button" data-index="${index}" aria-label="Remove">&times;</button>`;
                    attachmentsListEl.appendChild(chip);
                });
            };

            attachmentsListEl?.addEventListener('click', event => {
                const target = event.target;
                if (target && target.matches('button[data-index]')) {
                    const index = parseInt(target.getAttribute('data-index'), 10);
                    if (!Number.isNaN(index)) {
                        retainedAttachments.splice(index, 1);
                        renderExistingAttachments();
                    }
                }
            });

            renderExistingAttachments();

            classSelect.addEventListener('change', async () => {
                await populateSections(classSelect.value, sectionSelect);
                populateSubjectGroupSelect(classSelect.value, null);
                if (subjectGroupSelect) {
                    subjectGroupSelect.value = '';
                }
            });

            const initialClassId = paper ? (paper.class_id || '') : (classSelect.value || '');
            if (paper) {
                classSelect.value = initialClassId;
            }
            if (initialClassId) {
                await populateSections(initialClassId, sectionSelect, paper ? paper.section_id : null);
            }
            populateSubjectGroupSelect(initialClassId, paper ? paper.subject_group_id : null);

            if (paper) {
                document.getElementById('paper_subject').value = paper.subject_id || '';
                document.getElementById('paper_date').value = paper.exam_date || '';
                document.getElementById('paper_start').value = paper.start_time ? paper.start_time
                    .substring(0, 5) : '';
                document.getElementById('paper_end').value = paper.end_time ? paper.end_time.substring(
                    0, 5) : '';
                document.getElementById('paper_room').value = paper.room || '';
                document.getElementById('paper_total').value = paper.total_marks || 100;
                document.getElementById('paper_passing').value = paper.passing_marks || 33;
                document.getElementById('paper_syllabus').value = paper.syllabus || '';

                if (paper.invigilator_ids) {
                    const invigilatorSelect = document.getElementById('paper_invigilators');
                    const ids = paper.invigilator_ids.split(',').map(id => id.trim());
                    [...invigilatorSelect.options].forEach(option => {
                        option.selected = ids.includes(option.value);
                    });
                }
            }
        },
        preConfirm: () => {
            const classId = document.getElementById('paper_class').value;
            const subjectId = document.getElementById('paper_subject').value;
            const examDate = document.getElementById('paper_date').value;

            if (!classId || !subjectId || !examDate) {
                Swal.showValidationMessage('Class, Subject and Date are required.');
                return false;
            }

            const invigilatorsSelect = document.getElementById('paper_invigilators');
            const invigilators = [...invigilatorSelect.options].filter(option => option.selected).map(
                option => option.value);
            const subjectGroupId = document.getElementById('paper_subject_group') ? document
                .getElementById('paper_subject_group').value : '';
            const attachmentsInput = document.getElementById('paper_attachments');
            const selectedFiles = attachmentsInput ? Array.from(attachmentsInput.files) : [];
            const allowedExtensions = ['pdf', 'doc', 'docx'];
            const invalidFile = selectedFiles.find(file => {
                const parts = file.name.split('.');
                const ext = parts.length > 1 ? parts.pop().toLowerCase() : '';
                return !allowedExtensions.includes(ext);
            });

            if (invalidFile) {
                Swal.showValidationMessage('Only PDF, DOC, or DOCX files are allowed.');
                return false;
            }

            if (retainedAttachments.length + selectedFiles.length > 3) {
                Swal.showValidationMessage('You can attach up to 3 files in total.');
                return false;
            }

            return {
                paper_id: paperId,
                exam_id: examId,
                class_id: classId,
                section_id: document.getElementById('paper_section').value || '',
                subject_id: subjectId,
                exam_date: examDate,
                start_time: document.getElementById('paper_start').value,
                end_time: document.getElementById('paper_end').value,
                room: document.getElementById('paper_room').value,
                total_marks: document.getElementById('paper_total').value,
                passing_marks: document.getElementById('paper_passing').value,
                subject_group_id: subjectGroupId,
                invigilators: invigilators,
                syllabus: document.getElementById('paper_syllabus').value,
                notes: '',
                existing_attachments: retainedAttachments.map(attachment => ({
                    name: attachment.name,
                    path: attachment.path,
                    size: attachment.size,
                    uploaded_at: attachment.uploaded_at,
                })),
                new_files: selectedFiles,
            };
        }
    }).then(result => {
        if (result.isConfirmed && result.value) {
            saveExamPaper(result.value);
        }
    });
}

async function populateSections(classId, selectEl, selectedSection = null) {
    selectEl.innerHTML = '<option value="">Loading...</option>';
    if (!classId) {
        selectEl.innerHTML = '<option value="">-- Select --</option>';
        return;
    }
    try {
        const data = await fetchJson(`index.php?r=examination/get-sections&class_id=${classId}`);
        if (data.success) {
            if (!data.data.length) {
                selectEl.innerHTML = '<option value="">No sections</option>';
            } else {
                selectEl.innerHTML = '<option value="">All sections</option>' +
                    data.data.map(section =>
                        `<option value="${section.id}">${escapeHtml(section.section_name)}</option>`).join('');
                if (selectedSection) {
                    selectEl.value = selectedSection;
                }
            }
        } else {
            selectEl.innerHTML = '<option value="">Failed to load</option>';
        }
    } catch (err) {
        selectEl.innerHTML = '<option value="">Error</option>';
    }
}

function saveExamPaper(payload) {
    Swal.fire({
        title: 'Saving...',
        didOpen: () => Swal.showLoading(),
        allowOutsideClick: false
    });

    const formData = new FormData();
    formData.append('_csrf', yii.getCsrfToken());
    if (payload.paper_id) formData.append('paper_id', payload.paper_id);
    formData.append('exam_id', payload.exam_id);
    formData.append('class_id', payload.class_id);
    if (payload.section_id) {
        formData.append('section_id', payload.section_id);
    }
    formData.append('subject_id', payload.subject_id);
    if (payload.subject_group_id) {
        formData.append('subject_group_id', payload.subject_group_id);
    }
    formData.append('exam_date', payload.exam_date);
    formData.append('start_time', payload.start_time);
    formData.append('end_time', payload.end_time);
    formData.append('room', payload.room);
    formData.append('total_marks', payload.total_marks);
    formData.append('passing_marks', payload.passing_marks);
    formData.append('syllabus', payload.syllabus);
    formData.append('notes', payload.notes || '');
    formData.append('existing_attachments', JSON.stringify(payload.existing_attachments || []));

    (payload.invigilators || []).forEach(value => {
        formData.append('invigilators[]', value);
    });

    (payload.new_files || []).forEach(file => {
        formData.append('attachments[]', file);
    });

    $.ajax({
        url: 'index.php?r=examination/save-paper',
        type: 'POST',
        data: formData,
        dataType: 'json',
        processData: false,
        contentType: false,
        success: function(response) {
            Swal.close();
            if (response.success) {
                Swal.fire('Success', response.message, 'success').then(() => {
                    refreshExam((response.data && response.data.exam_id) || payload.exam_id);
                });
            } else {
                Swal.fire('Error', response.message || 'Unable to save paper', 'error');
            }
        },
        error: function() {
            Swal.close();
            Swal.fire('Error', 'Network error while saving paper', 'error');
        }
    });
}

function deletePaper(paperId, examId = null) {
    Swal.fire({
        title: 'Delete paper?',
        text: 'This schedule entry will be removed permanently.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Delete'
    }).then(result => {
        if (result.isConfirmed) {
            $.ajax({
                url: 'index.php?r=examination/delete-paper',
                type: 'POST',
                data: {
                    paper_id: paperId,
                    _csrf: yii.getCsrfToken()
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire('Deleted', response.message, 'success').then(() => {
                            refreshExam(examId || response.exam_id || null);
                        });
                    } else {
                        Swal.fire('Error', response.message || 'Failed to delete paper', 'error');
                    }
                }
            });
        }
    });
}

function publishExamResults(examId) {
    Swal.fire({
        title: 'Publish results?',
        text: 'Students will be able to view their marks once published.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Publish',
        confirmButtonColor: '#16a34a'
    }).then(result => {
        if (result.isConfirmed) {
            $.ajax({
                url: 'index.php?r=examination/publish-results',
                type: 'POST',
                data: {
                    exam_id: examId,
                    _csrf: yii.getCsrfToken()
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire('Published', response.message, 'success').then(() => {
                            window.location.reload();
                        });
                    } else {
                        Swal.fire('Error', response.message || 'Unable to publish results',
                            'error');
                    }
                }
            });
        }
    });
}

function changeExamStatus(examId, currentStatus) {
    const options = {
        draft: 'Draft',
        scheduled: 'Scheduled',
        ongoing: 'Ongoing',
        completed: 'Completed',
        evaluations: 'Evaluations',
        archived: 'Archived'
    };
    Swal.fire({
        title: 'Update exam status',
        input: 'select',
        inputOptions: options,
        inputValue: (currentStatus || 'draft'),
        showCancelButton: true,
        confirmButtonText: 'Update',
        confirmButtonColor: '#6366f1'
    }).then(result => {
        if (result.isConfirmed) {
            const status = result.value;
            $.ajax({
                url: 'index.php?r=examination/update-exam-status',
                type: 'POST',
                data: {
                    exam_id: examId,
                    status: status,
                    _csrf: yii.getCsrfToken()
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire('Updated', 'Exam status updated to ' + (options[status] ||
                            status), 'success').then(() => {
                            window.location.reload();
                        });
                    } else {
                        Swal.fire('Error', response.message || 'Unable to update status', 'error');
                    }
                }
            });
        }
    });
}

function revertExamResults(examId) {
    Swal.fire({
        title: 'Revert published results?',
        text: 'Students will no longer see marks until you publish again.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Revert',
        confirmButtonColor: '#dc2626'
    }).then(result => {
        if (result.isConfirmed) {
            $.ajax({
                url: 'index.php?r=examination/revert-publish-results',
                type: 'POST',
                data: {
                    exam_id: examId,
                    _csrf: yii.getCsrfToken()
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire('Reverted', response.message, 'success').then(() => {
                            window.location.reload();
                        });
                    } else {
                        Swal.fire('Error', response.message || 'Unable to revert publish status',
                            'error');
                    }
                }
            });
        }
    });
}

function evaluateExam(examId) {
    if (!examId) return;
    // Prefer server-rendered POST form with CSRF
    const form = document.getElementById('examEvaluateRedirectForm');
    const examInput = document.getElementById('eval_exam_id');
    if (form && examInput) {
        examInput.value = String(examId);
        form.submit();
        return;
    }
    // Fallback: build a form with embedded CSRF values
    const fallbackForm = document.createElement('form');
    fallbackForm.method = 'post';
    fallbackForm.action = '<?= Url::to(['examination/evaluations']) ?>';
    fallbackForm.style.display = 'none';
    const csrfInput = document.createElement('input');
    csrfInput.type = 'hidden';
    csrfInput.name = '<?= Yii::$app->request->csrfParam ?>';
    csrfInput.value = '<?= Yii::$app->request->getCsrfToken() ?>';
    fallbackForm.appendChild(csrfInput);
    const eid = document.createElement('input');
    eid.type = 'hidden';
    eid.name = 'exam_id';
    eid.value = String(examId);
    fallbackForm.appendChild(eid);
    document.body.appendChild(fallbackForm);
    fallbackForm.submit();
}

function refreshExam(examId) {
    if (!examId) {
        return;
    }
    openPaperManager(examId);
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

if (filterSearchBtn) {
    filterSearchBtn.addEventListener('click', () => applyFilters(true));
}

if (filterResetBtn) {
    filterResetBtn.addEventListener('click', resetFilters);
}

if (filterKeyword) {
    filterKeyword.addEventListener('keyup', event => {
        if (event.key === 'Enter') {
            applyFilters(true);
        }
    });
}

if (filterStatus) {
    filterStatus.addEventListener('change', () => applyFilters(true));
}

if (filterClass) {
    filterClass.addEventListener('change', () => applyFilters(true));
}

if (filterPerPage) {
    filterPerPage.addEventListener('change', () => {
        pageSize = parseInt(filterPerPage.value, 10) || defaultPageSize;
        currentPage = 1;
        renderExams();
    });
}

if (prevBtn) {
    prevBtn.addEventListener('click', () => {
        if (currentPage > 1) {
            currentPage -= 1;
            renderExams();
        }
    });
}

if (nextBtn) {
    nextBtn.addEventListener('click', () => {
        const totalPages = Math.max(1, Math.ceil(filteredExams.length / pageSize));
        if (currentPage < totalPages) {
            currentPage += 1;
            renderExams();
        }
    });
}

if (seedExamsBtn) {
    seedExamsBtn.addEventListener('click', seedSampleExams);
}

applyFilters(true);
</script>