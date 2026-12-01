<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\Breadcrumbs;

/** @var yii\web\View $this */
/** @var array|null $exam */
/** @var array|null $paper */
/** @var array $classes */
/** @var array $subjects */
/** @var array $teachers */
/** @var array $subjectGroups */
/** @var array $sections */
/** @var array $examSummaries */

$this->title = $paper ? 'Update Exam Paper' : 'Schedule Exam Paper';
$this->params['breadcrumbs'][] = ['label' => 'Examinations', 'url' => ['examination/dashboard']];
$this->params['breadcrumbs'][] = ['label' => 'Manage Exams', 'url' => ['examination/exams']];
$this->params['breadcrumbs'][] = $this->title;

$examOptions = array_map(static function ($item) {
    $label = $item['name'];
    if (!empty($item['start_date']) || !empty($item['end_date'])) {
        $dates = [];
        if (!empty($item['start_date'])) {
            $dates[] = date('M d, Y', strtotime($item['start_date']));
        }
        if (!empty($item['end_date'])) {
            $dates[] = date('M d, Y', strtotime($item['end_date']));
        }
        $label .= ' • ' . implode(' – ', $dates);
    }
    if (!empty($item['status'])) {
        $label .= ' • ' . strtoupper($item['status']);
    }
    return [
        'id' => $item['id'],
        'label' => $label,
    ];
}, $examSummaries);

$examClassId = isset($exam['class_id']) ? (int)$exam['class_id'] : null;
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
.schedule-paper .breadcrumbs-wrapper {
    margin-bottom: 16px;
}

.schedule-paper .widget-box {
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    /* overflow: hidden; */
}

.schedule-paper .widget-header {
    border-bottom: 1px solid #e5e7eb;
    padding: 10px 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}

.schedule-paper .widget-header h5 {
    margin: 0;
    font-size: 15px;
    font-weight: 600;
    color: #1f2937;
}

.schedule-paper .widget-main {
    padding: 20px;
    background: #fdfdfd;
}

.schedule-paper .form-layout {
    width: 100%;
    margin: 0 auto;
    padding: 0 6px;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.schedule-paper .form-section {
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    background: #f8fafc;
    padding: 16px 18px 14px;
}

.schedule-paper .form-section legend {
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    font-weight: 600;
    color: #0f172a;
    padding: 0 8px;
    margin: 0;
}

.schedule-paper .form-section legend+.section-body {
    margin-top: 14px;
}

.schedule-paper .section-body {
    display: flex;
    flex-direction: column;
    gap: 14px;
}

.schedule-paper .exam-context-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 16px;
    align-items: stretch;
}

.schedule-paper .section-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 18px;
}

.schedule-paper .exam-context-card,
.schedule-paper .exam-summary-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 16px;
}

.schedule-paper .exam-context-card label {
    display: block;
    font-weight: 600;
    color: #0f172a;
    margin-bottom: 8px;
}

.schedule-paper .exam-context-card .hint-text {
    margin-top: 8px;
}

.schedule-paper .exam-summary-card {
    border-style: dashed;
    display: none;
}

.schedule-paper .exam-summary-card.show {
    display: block;
}

.schedule-paper .exam-summary-card .summary-title {
    font-weight: 600;
    color: #1e293b;
    margin-bottom: 10px;
    font-size: 13px;
}

.schedule-paper .exam-summary-card .summary-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
    gap: 10px 14px;
    font-size: 11.5px;
    color: #475569;
}

.schedule-paper .exam-summary-card .summary-grid span {
    display: block;
    font-size: 10.5px;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #94a3b8;
}

.schedule-paper .exam-summary-card .summary-grid strong {
    font-size: 12.5px;
    color: #0f172a;
}

.schedule-paper .section-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 14px 16px;
}

.schedule-paper .field-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.schedule-paper .field-group label {
    font-weight: 600;
    color: #0f172a;
    font-size: 12.5px;
}

.schedule-paper .field-group select,
.schedule-paper .field-group input,
.schedule-paper .field-group textarea {
    width: 100%;
    font-size: 13px;
    padding: 6px 10px;
}

.schedule-paper .field-group textarea {
    min-height: 110px;
    resize: vertical;
}

.schedule-paper .hint-text {
    font-size: 11px;
    color: #64748b;
    margin: 0;
}

.schedule-paper .attachments-chip-list {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.schedule-paper .attachments-chip-list .attachment-chip {
    background: #eff4ff;
    border: 1px solid rgba(59, 130, 246, 0.28);
    border-radius: 999px;
    padding: 4px 10px;
    font-size: 11.5px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.schedule-paper .attachments-chip-list .attachment-chip button {
    border: none;
    background: transparent;
    color: #ef4444;
    cursor: pointer;
    font-size: 11px;
}

.schedule-paper .attachments-chip-list .attachment-chip button:hover {
    text-decoration: underline;
}

.schedule-paper .action-toolbar .btn {
    margin-left: 6px;
}

@media (max-width: 767px) {
    .schedule-paper .widget-main {
        padding: 18px 14px;
    }

    .schedule-paper .form-section {
        padding: 16px 14px;
    }

    .schedule-paper .exam-context-grid,
    .schedule-paper .section-row,
    .schedule-paper .section-grid {
        grid-template-columns: 1fr;
    }

    .schedule-paper .action-toolbar {
        display: flex;
        align-items: center;
        gap: 6px;
    }
}
</style>

<div class="main-content schedule-paper">
    <div class="main-content-inner">
        <div class="breadcrumbs-wrapper">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <?= Breadcrumbs::widget([
                    'homeLink' => [
                        'label' => '<i class="ace-icon fa fa-home home-icon"></i> Dashboard',
                        'url' => ['site/index'],
                        'encode' => false,
                    ],
                    'links' => $this->params['breadcrumbs'],
                    'encodeLabels' => false,
                    'options' => ['class' => 'breadcrumb'],
                ]) ?>
                <div class="nav-search" id="nav-search" style="display:flex; gap:10px; align-items:center;">
                    <span class="input-icon">
                        <a href="index.php?r=examination/exams" class="btn btn-purple btn-sm"
                            style="background: #9B59B6; color: white; margin-right: 5px;">
                            <span class="ace-icon fa fa-arrow-left icon-on-left"></span>
                            Back to Exams
                        </a>

                        <button type="submit" form="schedulePaperForm" class="btn btn-success btn-sm">
                            <i class="ace-icon fa fa-save"></i> <?= $paper ? 'Update Paper' : 'Schedule Paper' ?>
                        </button>
                    </span>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm-12">
                <div class="form-layout">
                    <form id="schedulePaperForm" method="post" action="<?= Url::to(['examination/save-paper']) ?>"
                        enctype="multipart/form-data" autocomplete="off">
                        <?= Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->getCsrfToken()) ?>
                        <input type="hidden" id="paper_id" name="paper_id"
                            value="<?= $paper ? (int)$paper['id'] : '' ?>">
                        <input type="hidden" id="exam_id_hidden" name="exam_id"
                            value="<?= $exam ? (int)$exam['id'] : '' ?>">
                        <input type="hidden" id="existing_attachments_field" name="existing_attachments" value="">

                        <fieldset class="form-section">
                            <div class="section-body">
                                <div class="exam-context-grid">
                                    <div class="exam-context-card">
                                        <label for="paper_exam">Exam <span class="text-danger">*</span></label>
                                        <select id="paper_exam" name="exam_id" class="form-control"
                                            <?= $paper ? 'disabled' : '' ?>>
                                            <option value="">Select Exam</option>
                                            <?php foreach ($examOptions as $option): ?>
                                            <option value="<?= Html::encode($option['id']) ?>"
                                                <?= $exam && (int)$option['id'] === (int)$exam['id'] ? 'selected' : '' ?>
                                                data-exam-label="<?= Html::encode($option['label']) ?>">
                                                <?= Html::encode($option['label']) ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <p class="hint-text">Select an exam to inherit its window and
                                            reporting context.</p>
                                    </div>

                                    <div class="exam-summary-card" id="examSummaryCard">
                                        <div class="summary-title">Selected Exam Overview</div>
                                        <div class="summary-grid">
                                            <div>
                                                <span>Exam</span>
                                                <strong id="summaryExamName">—</strong>
                                            </div>
                                            <div>
                                                <span>Window</span>
                                                <strong id="summaryExamDates">—</strong>
                                            </div>
                                            <div>
                                                <span>Status</span>
                                                <strong id="summaryExamStatus">—</strong>
                                            </div>
                                            <div>
                                                <span>Total Papers</span>
                                                <strong id="summaryExamPapers">—</strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </fieldset>

                        <div class="section-row">
                            <fieldset class="form-section">
                                <legend>Class & Subject</legend>
                                <div class="section-body">
                                    <div class="section-grid">
                                        <div class="field-group">
                                            <label for="paper_class">Class <span class="text-danger">*</span></label>
                                            <select id="paper_class" name="class_id" class="form-control">
                                                <option value="">Class</option>
                                                <?php foreach ($classes as $class): ?>
                                                <?php
                                                    $classId = isset($class['id']) ? (int)$class['id'] : null;
                                                    $isPaperClass = $paper && isset($paper['class_id']) && (int)$paper['class_id'] === $classId;
                                                    $isExamClass = !$paper && $examClassId !== null && $classId !== null && $examClassId === $classId;
                                                    ?>
                                                <option value="<?= Html::encode($classId) ?>"
                                                    data-class-name="<?= Html::encode($class['class_name']) ?>"
                                                    data-total-sections="<?= isset($class['total_sections']) ? (int)$class['total_sections'] : 0 ?>"
                                                    <?= $isPaperClass || $isExamClass ? 'selected' : '' ?>>
                                                    <?= Html::encode($class['class_name']) ?>
                                                </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>

                                        <div class="field-group">
                                            <label for="paper_section">Section</label>
                                            <select id="paper_section" name="section_id" class="form-control">
                                                <option value="">Section</option>
                                                <?php foreach ($sections as $section): ?>
                                                <option value="<?= Html::encode($section['id']) ?>"
                                                    <?= $paper && (int)$paper['section_id'] === (int)$section['id'] ? 'selected' : '' ?>>
                                                    <?= Html::encode($section['section_name']) ?>
                                                </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>

                                        <div class="field-group">
                                            <label for="paper_subject_group">Subject Group</label>
                                            <select id="paper_subject_group" name="subject_group_id"
                                                class="form-control">
                                                <option value="">Subject Group</option>
                                            </select>
                                        </div>

                                        <div class="field-group">
                                            <label for="paper_subject">Subject <span
                                                    class="text-danger">*</span></label>
                                            <select id="paper_subject" name="subject_id" class="form-control">
                                                <option value="">Select Subject</option>
                                                <?php foreach ($subjects as $subject): ?>
                                                <option value="<?= Html::encode($subject['id']) ?>"
                                                    <?= $paper && (int)$paper['subject_id'] === (int)$subject['id'] ? 'selected' : '' ?>>
                                                    <?= Html::encode($subject['subject_name']) ?>
                                                </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <p class="hint-text">Sections and subject groups adjust automatically
                                        once a class is selected.</p>
                                </div>
                            </fieldset>

                            <fieldset class="form-section">
                                <legend>Schedule Details</legend>
                                <div class="section-body">
                                    <div class="section-grid">
                                        <div class="field-group">
                                            <label for="paper_date">Exam Date <span class="text-danger">*</span></label>
                                            <input type="date" id="paper_date" name="exam_date" class="form-control"
                                                value="<?= $paper && !empty($paper['exam_date']) ? Html::encode($paper['exam_date']) : '' ?>">
                                        </div>
                                        <div class="field-group">
                                            <label for="paper_start">Start Time</label>
                                            <input type="time" id="paper_start" name="start_time" class="form-control"
                                                value="<?= $paper && !empty($paper['start_time']) ? Html::encode(substr($paper['start_time'], 0, 5)) : '' ?>">
                                        </div>
                                        <div class="field-group">
                                            <label for="paper_end">End Time</label>
                                            <input type="time" id="paper_end" name="end_time" class="form-control"
                                                value="<?= $paper && !empty($paper['end_time']) ? Html::encode(substr($paper['end_time'], 0, 5)) : '' ?>">
                                        </div>
                                        <div class="field-group">
                                            <label for="paper_room">Location</label>
                                            <input type="text" id="paper_room" name="room" class="form-control"
                                                placeholder="Auditorium, Lab 2, ..."
                                                value="<?= $paper ? Html::encode($paper['room'] ?? '') : '' ?>">
                                        </div>
                                        <div class="field-group">
                                            <label for="paper_total">Total Marks</label>
                                            <input type="number" id="paper_total" name="total_marks"
                                                class="form-control"
                                                value="<?= $paper ? Html::encode($paper['total_marks'] ?? 100) : 100 ?>"
                                                min="0" step="1">
                                        </div>
                                        <div class="field-group">
                                            <label for="paper_passing">Passing Marks</label>
                                            <input type="number" id="paper_passing" name="passing_marks"
                                                class="form-control"
                                                value="<?= $paper ? Html::encode($paper['passing_marks'] ?? 33) : 33 ?>"
                                                min="0" step="1">
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                        </div>

                        <div class="section-row">
                            <fieldset class="form-section">
                                <legend>Staffing &amp; Resources</legend>
                                <div class="section-body">
                                    <div class="section-grid">
                                        <div class="field-group">
                                            <label for="paper_invigilators">Invigilators</label>
                                            <select id="paper_invigilators" name="invigilators[]" class="form-control"
                                                multiple size="6">
                                                <?php foreach ($teachers as $teacher): ?>
                                                <option value="<?= Html::encode($teacher['id']) ?>">
                                                    <?= Html::encode($teacher['teacher_name']) ?>
                                                </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <p class="hint-text">Hold Ctrl/Cmd to select multiple teachers.
                                            </p>
                                        </div>
                                        <div class="field-group">
                                            <label for="paper_attachments">Reference Files</label>
                                            <input type="file" id="paper_attachments" name="attachments[]"
                                                class="form-control" multiple accept=".pdf,.doc,.docx">
                                            <p class="hint-text">Attach up to three PDF/DOC/DOCX files (max
                                                8 MB each). Existing files remain unless you remove them.
                                            </p>
                                            <div id="paper_existing_attachments" class="attachments-chip-list"></div>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>

                            <fieldset class="form-section">
                                <legend>Notes</legend>
                                <div class="section-body">
                                    <div class="section-grid">
                                        <div class="field-group">
                                            <label for="paper_syllabus">Syllabus &amp; Notes</label>
                                            <textarea id="paper_syllabus" name="syllabus" class="form-control" rows="6"
                                                placeholder="Topics, syllabus coverage"><?= $paper ? Html::encode($paper['syllabus'] ?? '') : '' ?></textarea>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                        </div>
                    </form>
                    <form id="examDetailRedirectAfterSave" method="post"
                        action="<?= Url::to(['examination/exam-detail']) ?>" style="display:none;">
                        <?= Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->getCsrfToken()) ?>
                        <input type="hidden" name="exam_id" id="examDetailRedirectExamId" value="">
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
const initialExam = <?= json_encode($exam, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
const initialPaper = <?= json_encode($paper, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
const examSummariesStore = <?= json_encode($examSummaries, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
const subjectGroupsStore = <?= json_encode($subjectGroups, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
const subjectsStore = <?= json_encode($subjects, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
const classesStore = <?= json_encode($classes, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
const initialSections = <?= json_encode($sections, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
const sectionsEndpoint = '<?= Url::to(['examination/get-sections']) ?>';
const subjectGroupSubjectsEndpoint = '<?= Url::to(['examination/get-subject-group-subjects']) ?>';

const formEl = document.getElementById('schedulePaperForm');
const examSelect = document.getElementById('paper_exam');
const examHiddenInput = document.getElementById('exam_id_hidden');
const classSelect = document.getElementById('paper_class');
const sectionSelect = document.getElementById('paper_section');
const subjectGroupSelect = document.getElementById('paper_subject_group');
const subjectSelect = document.getElementById('paper_subject');
const attachmentsInput = document.getElementById('paper_attachments');
const existingAttachmentsEl = document.getElementById('paper_existing_attachments');
const existingAttachmentsField = document.getElementById('existing_attachments_field');
const invigilatorsSelect = document.getElementById('paper_invigilators');
const examDetailRedirectForm = document.getElementById('examDetailRedirectAfterSave');
const examDetailRedirectExamId = document.getElementById('examDetailRedirectExamId');
const examSummaryCard = document.getElementById('examSummaryCard');
const summaryExamName = document.getElementById('summaryExamName');
const summaryExamDates = document.getElementById('summaryExamDates');
const summaryExamStatus = document.getElementById('summaryExamStatus');
const summaryExamPapers = document.getElementById('summaryExamPapers');

const classSectionsCache = {};
const classSectionCounts = {};

classesStore.forEach(classItem => {
    if (!classItem || typeof classItem.id === 'undefined') {
        return;
    }
    const key = String(classItem.id);
    const count = Number(classItem.total_sections ?? classItem.totalSections ?? 0);
    classSectionCounts[key] = Number.isFinite(count) ? count : 0;
});

function mapAttachmentForState(attachment) {
    if (!attachment) {
        return null;
    }
    const rawPath = attachment.path ?
        attachment.path :
        (attachment.url ? attachment.url.replace(/^https?:\/\/[^/]+/i, '') : '');
    const normalizedPath = rawPath ? rawPath.replace(/^\/+/, '') : '';
    return {
        name: attachment.name || 'File',
        path: normalizedPath,
        url: attachment.url || (normalizedPath ? '/' + normalizedPath : null),
        size: attachment.size ? Number(attachment.size) : null,
        uploaded_at: attachment.uploaded_at || null,
    };
}

let retainedAttachments = Array.isArray(initialPaper?.attachments) ?
    initialPaper.attachments.map(mapAttachmentForState).filter(Boolean) : [];

function escapeHtml(value) {
    if (value === null || value === undefined) {
        return '';
    }
    return String(value)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function formatExamWindow(start, end) {
    if (!start && !end) {
        return '—';
    }

    const formatDate = dateStr => {
        if (!dateStr) {
            return null;
        }
        const date = new Date(dateStr);
        if (Number.isNaN(date.getTime())) {
            return null;
        }
        return date.toLocaleDateString(undefined, {
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        });
    };

    const startLabel = formatDate(start);
    const endLabel = formatDate(end);

    if (startLabel && endLabel) {
        return `${startLabel} – ${endLabel}`;
    }

    return startLabel || endLabel || '—';
}

function getClassOption(classId) {
    if (!classSelect) {
        return null;
    }
    return Array.from(classSelect.options).find(option => option.value === String(classId));
}

function updateClassOptionLabel(classId, count) {
    const option = getClassOption(classId);
    if (!option) {
        return;
    }
    const baseName = (option.dataset.className || option.textContent.replace(/\s*\(.*\)$/, '')).trim();
    const normalizedCount = Number(count);

    if (!Number.isFinite(normalizedCount)) {
        option.textContent = baseName;
        return;
    }

    option.textContent = `${baseName} (${normalizedCount} section${normalizedCount === 1 ? '' : 's'})`;
    option.dataset.totalSections = String(normalizedCount);
    classSectionCounts[String(option.value)] = normalizedCount;
}

function initializeClassOptionLabels() {
    if (!classSelect) {
        return;
    }
    Array.from(classSelect.options).forEach(option => {
        if (!option.value) {
            return;
        }

        let count = classSectionCounts[String(option.value)];
        if (!Number.isFinite(count) && option.dataset.totalSections !== undefined) {
            const parsed = Number(option.dataset.totalSections);
            if (Number.isFinite(parsed)) {
                count = parsed;
                classSectionCounts[String(option.value)] = parsed;
            }
        }

        updateClassOptionLabel(option.value, count);
    });
}

function updateExamSummaryCard(examId) {
    if (!examSummaryCard) {
        return;
    }

    if (!examId) {
        examSummaryCard.classList.remove('show');
        summaryExamName.textContent = '—';
        summaryExamDates.textContent = '—';
        summaryExamStatus.textContent = '—';
        summaryExamPapers.textContent = '—';
        return;
    }

    const match = examSummariesStore.find(item => String(item.id) === String(examId));
    const contextualExam = initialExam && String(initialExam.id) === String(examId) ? initialExam : null;

    const name = contextualExam?.name || match?.name || '—';
    const start = contextualExam?.start_date || match?.start_date || null;
    const end = contextualExam?.end_date || match?.end_date || null;
    const status = (contextualExam?.status || match?.status || '—').toString().toUpperCase();
    const totalPapers = contextualExam?.papers ? contextualExam.papers.length : (match?.total_papers ?? null);

    summaryExamName.textContent = name || '—';
    summaryExamDates.textContent = formatExamWindow(start, end);
    summaryExamStatus.textContent = status || '—';
    summaryExamPapers.textContent = totalPapers !== null ? String(totalPapers) : '—';

    examSummaryCard.classList.add('show');
}

function renderExistingAttachments() {
    if (!existingAttachmentsEl) {
        return;
    }
    existingAttachmentsEl.innerHTML = '';
    if (!retainedAttachments.length) {
        existingAttachmentsEl.innerHTML = '<span class="hint-text">No existing files.</span>';
        return;
    }

    retainedAttachments.forEach((attachment, index) => {
        const chip = document.createElement('div');
        chip.className = 'attachment-chip';
        const fileLabel = attachment.url ?
            `<a href="${escapeHtml(attachment.url)}" target="_blank" rel="noopener">${escapeHtml(attachment.name || 'File')}</a>` :
            `<span>${escapeHtml(attachment.name || 'File')}</span>`;
        const sizeLabel = attachment.size ? `<small>${Math.round(attachment.size / 1024)} KB</small>` : '';
        chip.innerHTML = `
            ${fileLabel} ${sizeLabel}
            <button data-index="${index}" type="button" class="btn btn-link btn-xs" title="Remove attachment">
                <i class="ace-icon fa fa-times"></i>
            </button>
        `;
        existingAttachmentsEl.appendChild(chip);
    });
}

function clearSubjectOptions() {
    if (!subjectSelect) {
        return;
    }
    subjectSelect.innerHTML = '<option value="">Select Subject</option>';
    subjectSelect.disabled = true;
}

function normalizeId(value) {
    if (value === null || value === undefined) {
        return null;
    }
    const stringValue = String(value).trim();
    return stringValue === '' ? null : stringValue;
}

function isGroupApplicableToSelection(group, classId, sectionId = null) {
    if (!group) {
        return false;
    }

    const normalizedClassId = normalizeId(classId);
    const groupClassId = normalizeId(group.class_id);

    if (!normalizedClassId || groupClassId !== normalizedClassId) {
        return false;
    }

    const normalizedSectionId = normalizeId(sectionId);
    const sectionIds = Array.isArray(group.section_ids) ?
        group.section_ids.map(normalizeId).filter(Boolean) : [];

    if (!normalizedSectionId || sectionIds.length === 0) {
        return true;
    }

    return sectionIds.includes(normalizedSectionId);
}

function setSectionOptions(sections, selectedSection = null) {
    if (!sectionSelect) {
        return;
    }
    sectionSelect.innerHTML = '<option value="">Section</option>';
    (sections || []).forEach(section => {
        const option = document.createElement('option');
        option.value = section.id;
        option.textContent = section.section_name;
        sectionSelect.appendChild(option);
    });
    if (selectedSection) {
        sectionSelect.value = String(selectedSection);
    }
}

function getSubjectGroupsForClass(classId, sectionId = null) {
    const normalizedClassId = normalizeId(classId);
    if (!normalizedClassId) {
        return [];
    }
    return subjectGroupsStore.filter(group => isGroupApplicableToSelection(group, normalizedClassId, sectionId));
}

function populateSubjectOptions(subjects, selectedSubjectId = null) {
    if (!subjectSelect) {
        return;
    }

    subjectSelect.innerHTML = '<option value="">Select Subject</option>';

    if (!Array.isArray(subjects) || !subjects.length) {
        subjectSelect.disabled = true;
        return;
    }

    const normalizedSelected = normalizeId(selectedSubjectId);
    let hasSelected = false;

    subjects.forEach(subject => {
        if (!subject || typeof subject.id === 'undefined') {
            return;
        }

        const option = document.createElement('option');
        option.value = normalizeId(subject.id) || '';
        option.textContent = subject.subject_name || `Subject ${option.value}`;

        if (normalizedSelected && option.value === normalizedSelected) {
            hasSelected = true;
        }

        subjectSelect.appendChild(option);
    });

    if (normalizedSelected && hasSelected) {
        subjectSelect.value = normalizedSelected;
    } else {
        subjectSelect.value = '';
    }

    subjectSelect.disabled = false;
}

let currentSubjectGroupRequestToken = 0;

async function loadSubjectsForGroup(groupId, selectedSubjectId = null) {
    if (!subjectSelect) {
        return;
    }

    const normalizedGroupId = normalizeId(groupId);
    if (!normalizedGroupId) {
        clearSubjectOptions();
        return;
    }

    const requestToken = ++currentSubjectGroupRequestToken;
    subjectSelect.disabled = true;
    subjectSelect.innerHTML = '<option value="">Loading subjects...</option>';

    const separator = subjectGroupSubjectsEndpoint.indexOf('?') === -1 ? '?' : '&';
    const url = `${subjectGroupSubjectsEndpoint}${separator}group_id=${encodeURIComponent(normalizedGroupId)}`;

    try {
        const response = await fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        if (!response.ok) {
            throw new Error(`Request failed with status ${response.status}`);
        }

        const payload = await response.json();
        if (requestToken !== currentSubjectGroupRequestToken) {
            return;
        }

        const subjects = payload.success && Array.isArray(payload.data) ? payload.data : [];
        populateSubjectOptions(subjects, selectedSubjectId);
    } catch (error) {
        if (requestToken !== currentSubjectGroupRequestToken) {
            return;
        }

        console.error('Failed to load subjects for group:', error);
        clearSubjectOptions();
    }
}

function populateSubjectGroupOptions(classId, sectionId = null, selectedGroupId = null, selectedSubjectId = null) {
    if (!subjectGroupSelect) {
        return;
    }

    const normalizedClassId = normalizeId(classId);
    const normalizedSectionId = normalizeId(sectionId);

    if (!normalizedClassId) {
        subjectGroupSelect.innerHTML = '<option value="">Subject Group</option>';
        subjectGroupSelect.disabled = true;
        subjectGroupSelect.value = '';
        clearSubjectOptions();
        return;
    }

    const groups = getSubjectGroupsForClass(normalizedClassId, normalizedSectionId);
    if (!groups.length) {
        subjectGroupSelect.innerHTML = '<option value="">Subject Group</option>';
        subjectGroupSelect.disabled = true;
        subjectGroupSelect.value = '';
        clearSubjectOptions();
        return;
    }

    subjectGroupSelect.disabled = false;
    subjectGroupSelect.innerHTML = '';

    const placeholderOption = document.createElement('option');
    placeholderOption.value = '';
    placeholderOption.textContent = 'Subject Group';
    subjectGroupSelect.appendChild(placeholderOption);

    groups.forEach(group => {
        const option = document.createElement('option');
        option.value = normalizeId(group.id) || '';
        const count = Array.isArray(group.subject_ids) ? group.subject_ids.length : 0;
        const label = (group.group_name || 'Subject Group').toString();
        option.textContent = count ?
            `${label} • ${count} subject${count === 1 ? '' : 's'}` :
            label;
        subjectGroupSelect.appendChild(option);
    });

    let normalizedSelectedGroupId = normalizeId(selectedGroupId);
    if (normalizedSelectedGroupId && !groups.some(group => normalizeId(group.id) === normalizedSelectedGroupId)) {
        normalizedSelectedGroupId = null;
    }

    subjectGroupSelect.value = normalizedSelectedGroupId || '';
    loadSubjectsForGroup(subjectGroupSelect.value || null, selectedSubjectId);
}

async function fetchSectionsForClass(classId) {
    if (!classId) {
        return [];
    }

    const cacheKey = String(classId);
    if (Object.prototype.hasOwnProperty.call(classSectionsCache, cacheKey)) {
        return classSectionsCache[cacheKey];
    }

    const separator = sectionsEndpoint.indexOf('?') === -1 ? '?' : '&';
    const url = `${sectionsEndpoint}${separator}class_id=${encodeURIComponent(classId)}`;

    try {
        const response = await fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        if (!response.ok) {
            classSectionsCache[cacheKey] = [];
            return [];
        }
        const payload = await response.json();
        const sections = payload.success && Array.isArray(payload.data) ? payload.data : [];
        classSectionsCache[cacheKey] = sections;
        const sectionCount = sections.length;
        updateClassOptionLabel(cacheKey, sectionCount);
        return sections;
    } catch (error) {
        classSectionsCache[cacheKey] = [];
        return [];
    }
}

async function populateSections(classId, selectedSectionId = null) {
    if (!classId) {
        setSectionOptions([], null);
        return;
    }
    const sections = await fetchSectionsForClass(classId);
    setSectionOptions(sections, selectedSectionId);
}

function getSelectedExamId() {
    return examSelect ? examSelect.value : null;
}

function handleExamSelectChange() {
    if (examHiddenInput) {
        examHiddenInput.value = examSelect.value;
    }
    updateExamSummaryCard(examSelect.value);
}

async function handleClassSelectChange() {
    const selectedClassId = classSelect ? classSelect.value : '';
    await populateSections(selectedClassId, null);
    const currentSectionId = sectionSelect ? sectionSelect.value : null;
    populateSubjectGroupOptions(selectedClassId, currentSectionId, null, null);
}

function handleSubjectGroupSelectChange() {
    const selectedGroupId = subjectGroupSelect.value || null;
    loadSubjectsForGroup(selectedGroupId, null);
}

function handleSubjectSelectChange() {
    const selectedSubjectId = subjectSelect.value;
    if (!selectedSubjectId) {
        return;
    }

    const subjectData = subjectsStore.find(item => String(item.id) === String(selectedSubjectId));
    if (subjectData) {
        // No specific action needed here, just ensure the subject is selected
    }
}

function handleSectionSelectChange() {
    const selectedClassId = classSelect ? classSelect.value : null;
    const selectedSectionId = sectionSelect ? sectionSelect.value : null;
    const currentGroupId = subjectGroupSelect ? subjectGroupSelect.value : null;
    const currentSubjectId = subjectSelect ? subjectSelect.value : null;

    populateSubjectGroupOptions(
        selectedClassId,
        selectedSectionId,
        currentGroupId,
        currentSubjectId
    );
}

function handleExistingAttachmentRemove(event) {
    const button = event.target.closest('button[data-index]');
    if (!button) {
        return;
    }
    const index = parseInt(button.getAttribute('data-index'), 10);
    if (Number.isNaN(index) || index < 0 || index >= retainedAttachments.length) {
        return;
    }
    retainedAttachments.splice(index, 1);
    renderExistingAttachments();
    if (existingAttachmentsField) {
        existingAttachmentsField.value = serializeExistingAttachments();
    }
}

function redirectToExamDetail(examId) {
    if (examDetailRedirectForm && examDetailRedirectExamId) {
        examDetailRedirectExamId.value = examId;
        examDetailRedirectForm.submit();
        return;
    }

    const tempForm = document.createElement('form');
    tempForm.method = 'post';
    tempForm.action = '<?= Url::to(['examination/exam-detail']) ?>';

    const csrfInput = document.createElement('input');
    csrfInput.type = 'hidden';
    csrfInput.name = '<?= Yii::$app->request->csrfParam ?>';
    csrfInput.value = '<?= Yii::$app->request->getCsrfToken() ?>';
    tempForm.appendChild(csrfInput);

    const examInput = document.createElement('input');
    examInput.type = 'hidden';
    examInput.name = 'exam_id';
    examInput.value = examId;
    tempForm.appendChild(examInput);

    document.body.appendChild(tempForm);
    tempForm.submit();
}

function serializeExistingAttachments() {
    return JSON.stringify(retainedAttachments.map(attachment => ({
        name: attachment.name,
        path: attachment.path || '',
        size: attachment.size || null,
        uploaded_at: attachment.uploaded_at || null,
    })));
}

function renderResponseHtml(paperData) {
    if (!paperData || typeof paperData !== 'object') {
        return '<p>Exam paper saved successfully.</p>';
    }

    const attachments = Array.isArray(paperData.attachments) ? paperData.attachments : [];
    const attachmentList = attachments.length ?
        `<ul class="swal-attachment-list">` + attachments.map((item, index) => {
            const name = escapeHtml(item.name || ('File ' + (index + 1)));
            const sizeLabel = item.size ? ` (${Math.round(item.size / 1024)} KB)` : '';
            const url = item.url ? escapeHtml(item.url) : '#';
            return `<li><i class="fa fa-paperclip"></i> <a href="${url}" target="_blank" rel="noopener">${name}</a>${sizeLabel}</li>`;
        }).join('') + `</ul>` :
        '<p><em>No attachments uploaded.</em></p>';

    return `
            <div class="swal-paper-summary">
                <p><strong>Subject:</strong> ${escapeHtml(paperData.subject_name || '-')}</p>
                <p><strong>Class:</strong> ${escapeHtml(paperData.class_name || '-')}${paperData.section_name ? ' • ' + escapeHtml(paperData.section_name) : ''}</p>
                <p><strong>Date & Time:</strong> ${escapeHtml(paperData.exam_date || '-')} • ${escapeHtml(paperData.start_time || '--:--')} to ${escapeHtml(paperData.end_time || '--:--')}</p>
                <p><strong>Room:</strong> ${escapeHtml(paperData.room || 'Not set')}</p>
                <p><strong>Total / Passing Marks:</strong> ${escapeHtml(String(paperData.total_marks ?? 0))} / ${escapeHtml(String(paperData.passing_marks ?? 0))}</p>
                <hr />
                <p><strong>Attachments:</strong></p>
                ${attachmentList}
            </div>
        `;
}

async function handleFormSubmit(event) {
    event.preventDefault();

    const selectedExamId = getSelectedExamId();
    const fallbackExamId = examHiddenInput?.value || '';
    const examId = selectedExamId || fallbackExamId;

    if (examHiddenInput) {
        examHiddenInput.value = examId;
    }

    const paperId = document.getElementById('paper_id')?.value || '';

    if (!examId) {
        Swal.fire({
            icon: 'error',
            title: 'Missing Exam',
            text: 'Exam ID is required. Please select an exam.',
        });
        return;
    }

    if (existingAttachmentsField) {
        existingAttachmentsField.value = serializeExistingAttachments();
    }

    const formData = new FormData(formEl);
    formData.set('exam_id', examId);
    formData.set('existing_attachments', serializeExistingAttachments());

    const confirmation = await Swal.fire({
        title: paperId ? 'Update this exam paper?' : 'Schedule this exam paper?',
        text: 'This will save the paper details along with its attachments.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: paperId ? 'Yes, update' : 'Yes, schedule',
        cancelButtonText: 'No, cancel',
    });

    if (!confirmation.isConfirmed) {
        return;
    }

    Swal.fire({
        title: 'Saving exam paper...',
        allowOutsideClick: false,
        allowEscapeKey: false,
        didOpen: () => {
            Swal.showLoading();
        },
    });

    try {
        const response = await fetch(formEl.action, {
            method: 'POST',
            body: formData,
        });
        const data = await response.json();
        if (!data.success) {
            throw new Error(data.message || 'Unable to save exam paper.');
        }

        const paperData = data.data || null;
        const nextAttachments = Array.isArray(paperData?.attachments) ?
            paperData.attachments : [];
        retainedAttachments = nextAttachments.map(mapAttachmentForState).filter(Boolean);
        renderExistingAttachments();

        if (existingAttachmentsField) {
            existingAttachmentsField.value = serializeExistingAttachments();
        }

        const result = await Swal.fire({
            icon: 'success',
            title: 'Exam Paper Saved',
            html: renderResponseHtml(paperData),
            showCancelButton: true,
            confirmButtonText: 'View Exam Detail',
            cancelButtonText: 'Stay Here',
            width: 600,
        });

        if (result.isConfirmed) {
            redirectToExamDetail(examId);
        } else if (!paperId) {
            formEl.reset();
            retainedAttachments = [];
            renderExistingAttachments();
            if (existingAttachmentsField) {
                existingAttachmentsField.value = '[]';
            }
        }
    } catch (error) {
        Swal.fire({
            icon: 'error',
            title: 'Unable to Save',
            text: error.message,
        });
    } finally {
        Swal.close();
    }
}

formEl.addEventListener('submit', handleFormSubmit);
examSelect?.addEventListener('change', handleExamSelectChange);
classSelect?.addEventListener('change', handleClassSelectChange);
sectionSelect?.addEventListener('change', handleSectionSelectChange);
subjectGroupSelect?.addEventListener('change', handleSubjectGroupSelectChange);
subjectSelect?.addEventListener('change', handleSubjectSelectChange);
existingAttachmentsEl?.addEventListener('click', handleExistingAttachmentRemove);

// Seed cache with initial sections when available
const initialClassId = classSelect ? (classSelect.value || (initialPaper ? initialPaper.class_id : '')) : '';
if (initialClassId && initialSections.length) {
    const cacheKey = String(initialClassId);
    classSectionsCache[cacheKey] = initialSections;
    updateClassOptionLabel(cacheKey, initialSections.length);
}

renderExistingAttachments();
if (existingAttachmentsField) {
    existingAttachmentsField.value = serializeExistingAttachments();
}
updateExamSummaryCard(getSelectedExamId());
initializeClassOptionLabels();

(async function bootstrapSections() {
    if (classSelect) {
        if (initialClassId) {
            await populateSections(initialClassId, initialPaper ? initialPaper.section_id : null);
            populateSubjectGroupOptions(
                initialClassId,
                initialPaper ? initialPaper.section_id : null,
                initialPaper ? initialPaper.subject_group_id : null,
                initialPaper ? initialPaper.subject_id : null
            );
        } else {
            populateSubjectGroupOptions('', null, null, null);
        }
    } else {
        clearSubjectOptions();
    }
})();
</script>