<?php

use yii\helpers\Html;
use yii\helpers\Json;

?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    .pill-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 600;
    }

    .pill-active {
        background: rgba(16, 185, 129, 0.15);
        color: #047857;
    }

    .pill-inactive {
        background: rgba(148, 163, 184, 0.18);
        color: #475569;
    }

    .badge-section {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 11px;
        padding: 6px 10px;
        border-radius: 999px;
        margin: 3px 0;
    }

    .calendar-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .calendar-list li {
        padding: 12px 14px;
        border-bottom: 1px solid #e5e5e5;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .calendar-list li:last-child {
        border-bottom: none;
    }

    .calendar-meta {
        font-size: 12px;
        color: #6b7280;
        margin-top: 4px;
    }

    .seed-config-btn {
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .seed-config-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(15, 23, 42, 0.15);
    }

    .seed-modal-editor {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 14px;
        width: 100%;
    }

    .seed-card {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px;
        background: #f8fafc;
        box-shadow: inset 0 0 0 1px rgba(148, 163, 184, 0.08);
        display: flex;
        flex-direction: column;
        gap: 8px;
        min-height: 180px;
    }

    .seed-card h5 {
        margin: 0;
        font-size: 14px;
        font-weight: 600;
        color: #0f172a;
    }

    .seed-card p {
        margin: 0;
        font-size: 12px;
        color: #475569;
        line-height: 1.4;
    }

    .seed-card textarea {
        width: 100%;
        height: 110px;
        resize: none;
        border-radius: 8px;
        border: 1px solid #cbd5f5;
        padding: 10px;
        font-size: 12px;
        font-family: 'Courier New', Courier, monospace;
        background: #0f172a;
        color: #e2e8f0;
    }

    .seed-card footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
    }

    .seed-card footer .actions {
        display: flex;
        gap: 8px;
    }

    .seed-card footer button {
        border: none;
        border-radius: 6px;
        padding: 6px 10px;
        font-size: 12px;
        cursor: pointer;
        transition: opacity 0.15s ease;
    }

    .seed-btn-copy {
        background: #2563eb;
        color: #fff;
    }

    .seed-btn-execute {
        background: #0ea5e9;
        color: #fff;
    }

    .seed-card footer button:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    .seed-status {
        font-size: 11px;
        color: #334155;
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
</style>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php?r=examination/dashboard">Examinations</a>
                </li>
                <li class="active">Exam Configuration</li>
                <?php $activeSession = Yii::$app->Component->CurrentSession(); ?>
                <div class="session-chip">
                    <i class="<?php echo $activeSession['icon'] ?? 'fa fa-clock-o'; ?>"></i>
                    <span>
                        Session:
                        <?= Html::encode($activeSession['session_name'] ?? 'No-Session') ?>
                    </span>
                </div>
            </ul>

            <div class="nav-search no-print" style="float: right;">
                <button type="button" class="btn btn-sm btn-white btn-info seed-config-btn" id="seedConfigBtn"
                    onclick="openSeedConfigurations(event)">
                    <i class="fa fa-database"></i> Seed Configurations
                </button>
            </div>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-xs-12">
                    <div class="tabbable">
                        <ul class="nav nav-tabs" id="configTabs">
                            <li class="active">
                                <a data-toggle="tab" href="#exam-types">
                                    <i class="fa fa-layer-group"></i> Exam Types
                                </a>
                            </li>
                            <li>
                                <a data-toggle="tab" href="#exam-patterns">
                                    <i class="fa fa-sitemap"></i> Exam Patterns
                                </a>
                            </li>
                            <li>
                                <a data-toggle="tab" href="#grading-schemes">
                                    <i class="fa fa-graduation-cap"></i> Grading Schemes
                                </a>
                            </li>
                            <li>
                                <a data-toggle="tab" href="#passing-criteria">
                                    <i class="fa fa-check-circle"></i> Passing Criteria
                                </a>
                            </li>
                            <li>
                                <a data-toggle="tab" href="#exam-calendar">
                                    <i class="fa fa-calendar"></i> Exam Calendar
                                </a>
                            </li>
                        </ul>

                        <div class="tab-content">
                            <div id="exam-types" class="tab-pane fade in active">
                                <div class="widget-box widget-color-blue2">
                                    <div class="widget-header">
                                        <h4 class="widget-title lighter">
                                            <i class="fa fa-cubes"></i>
                                            Exam Types Overview
                                        </h4>
                                        <div class="widget-toolbar no-border">
                                            <button class="btn btn-xs btn-primary" onclick="showExamTypeForm()">
                                                <i class="fa fa-plus-circle"></i>
                                                Add Exam Type
                                            </button>
                                        </div>
                                    </div>
                                    <div class="widget-body">
                                        <div class="widget-main padding-16">
                                            <div class="table-responsive">
                                                <table class="table table-striped table-bordered table-hover"
                                                    id="examTypesTable">
                                                    <thead class="thin-border-bottom">
                                                        <tr>
                                                            <th>Name</th>
                                                            <th>Code</th>
                                                            <th>Default Duration</th>
                                                            <th>Status</th>
                                                            <th>Last Updated</th>
                                                            <th class="text-right">Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody></tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div id="exam-patterns" class="tab-pane fade">
                                <div class="widget-box widget-color-green">
                                    <div class="widget-header">
                                        <h4 class="widget-title lighter">
                                            <i class="fa fa-sitemap"></i>
                                            Exam Patterns
                                        </h4>
                                        <div class="widget-toolbar no-border">
                                            <button class="btn btn-xs btn-success" onclick="showExamPatternForm()">
                                                <i class="fa fa-plus-circle"></i>
                                                Create Pattern
                                            </button>
                                        </div>
                                    </div>
                                    <div class="widget-body">
                                        <div class="widget-main padding-16">
                                            <div class="table-responsive">
                                                <table class="table table-striped table-bordered table-hover"
                                                    id="examPatternsTable">
                                                    <thead class="thin-border-bottom">
                                                        <tr>
                                                            <th>Pattern</th>
                                                            <th>Exam Type</th>
                                                            <th>Total Marks</th>
                                                            <th>Duration</th>
                                                            <th>Sections</th>
                                                            <th class="text-right">Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody></tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div id="grading-schemes" class="tab-pane fade">
                                <div class="widget-box widget-color-orange">
                                    <div class="widget-header">
                                        <h4 class="widget-title lighter">
                                            <i class="fa fa-graduation-cap"></i>
                                            Grading Schemes
                                        </h4>
                                        <div class="widget-toolbar no-border">
                                            <button class="btn btn-xs btn-warning" onclick="showGradingSchemeForm()">
                                                <i class="fa fa-plus-circle"></i>
                                                New Scheme
                                            </button>
                                        </div>
                                    </div>
                                    <div class="widget-body">
                                        <div class="widget-main padding-16">
                                            <div class="table-responsive">
                                                <table class="table table-striped table-bordered table-hover"
                                                    id="gradingSchemesTable">
                                                    <thead class="thin-border-bottom">
                                                        <tr>
                                                            <th>Scheme</th>
                                                            <th>Base Type</th>
                                                            <th>Rules</th>
                                                            <th>Default</th>
                                                            <th class="text-right">Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody></tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div id="passing-criteria" class="tab-pane fade">
                                <div class="widget-box widget-color-blue">
                                    <div class="widget-header">
                                        <h4 class="widget-title lighter">
                                            <i class="fa fa-check-double"></i>
                                            Passing Criteria
                                        </h4>
                                        <div class="widget-toolbar no-border">
                                            <button class="btn btn-xs btn-info" onclick="showPassingCriteriaForm()">
                                                <i class="fa fa-plus-circle"></i>
                                                Define Criteria
                                            </button>
                                        </div>
                                    </div>
                                    <div class="widget-body">
                                        <div class="widget-main padding-16">
                                            <div class="table-responsive">
                                                <table class="table table-striped table-bordered table-hover"
                                                    id="passingCriteriaTable">
                                                    <thead class="thin-border-bottom">
                                                        <tr>
                                                            <th>Exam Type</th>
                                                            <th>Class / Subject</th>
                                                            <th>Minimum Requirement</th>
                                                            <th>Notes</th>
                                                            <th class="text-right">Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody></tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div id="exam-calendar" class="tab-pane fade">
                                <div class="widget-box widget-color-grey">
                                    <div class="widget-header">
                                        <h4 class="widget-title lighter">
                                            <i class="fa fa-calendar-alt"></i>
                                            Exam Calendar
                                        </h4>
                                        <div class="widget-toolbar no-border">
                                            <button class="btn btn-xs btn-default" onclick="reloadCalendar()">
                                                <i class="fa fa-refresh"></i>
                                                Refresh
                                            </button>
                                        </div>
                                    </div>
                                    <div class="widget-body">
                                        <div class="widget-main padding-16">
                                            <ul class="calendar-list" id="examCalendarList"></ul>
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

<div id="exam-config-types" style="display:none;">
    <?= json_encode($configuration['types'] ?? [], JSON_UNESCAPED_UNICODE) ?></div>
<div id="exam-config-patterns" style="display:none;">
    <?= json_encode($configuration['patterns'] ?? [], JSON_UNESCAPED_UNICODE) ?></div>
<div id="exam-config-grading" style="display:none;">
    <?= json_encode($configuration['grading_schemes'] ?? [], JSON_UNESCAPED_UNICODE) ?></div>
<div id="exam-config-criteria" style="display:none;">
    <?= json_encode($configuration['passing_criteria'] ?? [], JSON_UNESCAPED_UNICODE) ?></div>
<div id="exam-config-calendar" style="display:none;">
    <?= json_encode($configuration['calendar'] ?? [], JSON_UNESCAPED_UNICODE) ?></div>
<div id="exam-config-classes" style="display:none;"><?= json_encode($classes ?? [], JSON_UNESCAPED_UNICODE) ?></div>
<div id="exam-config-subjects" style="display:none;"><?= json_encode($subjects ?? [], JSON_UNESCAPED_UNICODE) ?>
</div>
<div id="exam-config-types-reference" style="display:none;">
    <?= json_encode($examTypes ?? [], JSON_UNESCAPED_UNICODE) ?>
</div>

<script>
    const examTypes = JSON.parse(document.getElementById('exam-config-types').textContent || '[]');
    const examPatterns = JSON.parse(document.getElementById('exam-config-patterns').textContent || '[]');
    const gradingSchemes = JSON.parse(document.getElementById('exam-config-grading').textContent || '[]');
    const passingCriteria = JSON.parse(document.getElementById('exam-config-criteria').textContent || '[]');
    const calendarEvents = JSON.parse(document.getElementById('exam-config-calendar').textContent || '[]');
    const classesStore = JSON.parse(document.getElementById('exam-config-classes').textContent || '[]');
    const subjectsStore = JSON.parse(document.getElementById('exam-config-subjects').textContent || '[]');
    const examTypesReference = JSON.parse(document.getElementById('exam-config-types-reference').textContent || '[]');

    const csrfToken = typeof yii !== 'undefined' && typeof yii.getCsrfToken === 'function' ?
        yii.getCsrfToken() :
        (document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '');
    const defaultSeedContext = {
        schoolId: <?= isset($schoolId) ? (int)$schoolId : 0 ?>,
        sessionId: <?= isset($sessionId) ? (int)$sessionId : 0 ?>,
        userId: <?= isset($currentUserId) && $currentUserId !== null ? (int)$currentUserId : 'null' ?>,
    };
    const existingSeedContext = (typeof window.seedContext === 'object' && window.seedContext !== null) ?
        window.seedContext : {};
    var seedContext = Object.assign({}, defaultSeedContext, existingSeedContext);
    if (seedContext.userId === undefined || seedContext.userId === null || seedContext.userId === 'null') {
        seedContext.userId = defaultSeedContext.userId;
    }
    window.seedContext = seedContext;

    function buildSeedSqlTemplates() {
        const author = seedContext.userId !== null ? seedContext.userId : 'NULL';
        const patternSections = JSON.stringify([{
                name: 'Section A',
                weightage: 40,
                questions: 20,
                type: 'Theory'
            },
            {
                name: 'Section B',
                weightage: 60,
                questions: 30,
                type: 'Practical'
            },
        ]);
        const gradingRules = JSON.stringify([{
                grade: 'A',
                min: 85,
                max: 100,
                grade_point: 4.0
            },
            {
                grade: 'B',
                min: 70,
                max: 84.99,
                grade_point: 3.0
            },
            {
                grade: 'C',
                min: 55,
                max: 69.99,
                grade_point: 2.0
            },
            {
                grade: 'D',
                min: 40,
                max: 54.99,
                grade_point: 1.0
            },
            {
                grade: 'F',
                min: 0,
                max: 39.99,
                grade_point: 0.0
            },
        ]);

        return [{
                key: 'exam_types',
                title: 'Exam Types',
                description: 'Create a flagship exam type for your school.',
                sql: `INSERT INTO exam_types (school_id, name, code, color, description, default_duration, is_active, created_by, created_at, updated_by, updated_at)\nVALUES (${seedContext.schoolId}, 'Comprehensive Assessment', 'COMP-001', '#2563eb', 'Term-wise comprehensive evaluation.', 120, 1, ${author}, NOW(), ${author}, NOW());`,
            },
            {
                key: 'exam_patterns',
                title: 'Exam Patterns',
                description: 'Attach a balanced pattern to the flagship exam type.',
                sql: `INSERT INTO exam_patterns (school_id, exam_type_id, name, description, total_marks, total_duration, sections_json, is_active, created_by, created_at, updated_by, updated_at)\nVALUES (${seedContext.schoolId}, (SELECT id FROM exam_types WHERE school_id = ${seedContext.schoolId} AND code = 'COMP-001' LIMIT 1), 'Balanced Theory & Practical', 'Two-section pattern for comprehensive exams.', 100, 180, '${patternSections}', 1, ${author}, NOW(), ${author}, NOW());`,
            },
            {
                key: 'exam_grading_schemes',
                title: 'Grading Schemes',
                description: 'Define percentage based grading with grade points.',
                sql: `INSERT INTO exam_grading_schemes (school_id, name, base_type, description, rules_json, is_default, created_by, created_at, updated_by, updated_at)\nVALUES (${seedContext.schoolId}, 'Unified Percentage Scale', 'percentage', 'Applies a GPA aligned percentage scale.', '${gradingRules}', 1, ${author}, NOW(), ${author}, NOW());`,
            },
            {
                key: 'exam_passing_criteria',
                title: 'Passing Criteria',
                description: 'Set the minimum requirements for the flagship exam type.',
                sql: `INSERT INTO exam_passing_criteria (school_id, exam_type_id, class_id, subject_id, min_marks, min_percentage, min_grade, notes, created_by, created_at, updated_by, updated_at)\nVALUES (${seedContext.schoolId}, (SELECT id FROM exam_types WHERE school_id = ${seedContext.schoolId} AND code = 'COMP-001' LIMIT 1), NULL, NULL, 40, 40, 'D', 'Minimum expectations for overall clearance.', ${author}, NOW(), ${author}, NOW());`,
            },
        ];
    }

    function openSeedConfigurations(event) {
        if (event && typeof event.preventDefault === 'function') {
            event.preventDefault();
        }

        const templates = buildSeedSqlTemplates();
        const cards = templates.map(template => `
            <section class="seed-card" data-seed-key="${template.key}">
                <div>
                    <h5>${escapeHtml(template.title)}</h5>
                    <p>${escapeHtml(template.description)}</p>
                </div>
                <textarea data-seed-input="${template.key}" spellcheck="false"></textarea>
                <footer>
                    <div class="actions">
                        <button type="button" class="seed-btn-copy" data-seed-copy="${template.key}">
                            <i class="fa fa-copy"></i> Copy
                        </button>
                        <button type="button" class="seed-btn-execute" data-seed-execute="${template.key}">
                            <i class="fa fa-play"></i> Execute
                        </button>
                    </div>
                    <span class="seed-status" data-seed-status="${template.key}"></span>
                </footer>
            </section>
        `).join('');

        const html = `
            <div style="margin-bottom:10px;font-size:12px;color:#475569;">
                Tailor the SQL statements before executing. Each statement inserts data into its respective configuration tab.
            </div>
            <div class="seed-modal-editor">
                ${cards}
            </div>
        `;

        const toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 2500,
            timerProgressBar: true,
        });

        Swal.fire({
            title: '<i class="fa fa-database"></i> Exam Configuration SQL Seeds',
            html,
            width: 920,
            showConfirmButton: false,
            focusConfirm: false,
            didOpen: () => {
                const container = Swal.getHtmlContainer();
                if (!container) {
                    return;
                }

                templates.forEach(template => {
                    const textarea = container.querySelector(`[data-seed-input="${template.key}"]`);
                    if (textarea) {
                        textarea.value = template.sql;
                    }
                });

                container.querySelectorAll('[data-seed-copy]').forEach(button => {
                    button.addEventListener('click', () => {
                        const key = button.getAttribute('data-seed-copy');
                        const textarea = container.querySelector(`[data-seed-input="${key}"]`);
                        if (!textarea) {
                            return;
                        }
                        navigator.clipboard.writeText(textarea.value)
                            .then(() => {
                                toast.fire({
                                    icon: 'success',
                                    title: 'SQL copied to clipboard'
                                });
                            })
                            .catch(() => {
                                toast.fire({
                                    icon: 'error',
                                    title: 'Unable to copy. Copy manually.'
                                });
                            });
                    });
                });

                container.querySelectorAll('[data-seed-execute]').forEach(button => {
                    button.addEventListener('click', () => {
                        const key = button.getAttribute('data-seed-execute');
                        const textarea = container.querySelector(`[data-seed-input="${key}"]`);
                        const status = container.querySelector(`[data-seed-status="${key}"]`);
                        if (!textarea) {
                            return;
                        }
                        const sql = textarea.value.trim();
                        if (!sql) {
                            if (status) {
                                status.textContent = 'SQL cannot be empty.';
                                status.style.color = '#b91c1c';
                            }
                            toast.fire({
                                icon: 'error',
                                title: 'Provide SQL before executing'
                            });
                            return;
                        }

                        button.disabled = true;
                        if (status) {
                            status.textContent = 'Executing...';
                            status.style.color = '#2563eb';
                        }

                        $.ajax({
                            url: 'index.php?r=examination/seed-run-sql',
                            type: 'POST',
                            dataType: 'json',
                            data: {
                                sql: sql,
                                _csrf: csrfToken,
                            },
                            success: function(response) {
                                if (status) {
                                    status.textContent = response && response
                                        .message ? response.message : 'Done';
                                    status.style.color = response && response
                                        .success ? '#047857' : '#b91c1c';
                                }
                                toast.fire({
                                    icon: response && response.success ?
                                        'success' : 'error',
                                    title: response && response.message ?
                                        response.message : (response &&
                                            response.success ? 'Executed' :
                                            'Execution failed'),
                                });
                            },
                            error: function() {
                                if (status) {
                                    status.textContent =
                                        'Request failed. Try again.';
                                    status.style.color = '#b91c1c';
                                }
                                toast.fire({
                                    icon: 'error',
                                    title: 'Network error while executing SQL'
                                });
                            },
                            complete: function() {
                                button.disabled = false;
                            }
                        });
                    });
                });
            },
        });
    }

    function renderExamTypes() {
        const tbody = document.querySelector('#examTypesTable tbody');
        if (!tbody) return;

        if (!examTypes.length) {
            tbody.innerHTML = `<tr><td colspan="6" class="text-center text-muted">No exam types defined yet.</td></tr>`;
            return;
        }

        tbody.innerHTML = examTypes.map(type => {
            const updatedAt = type.updated_at ? new Date(type.updated_at).toLocaleString() : '-';
            const defaultDuration = type.default_duration ? `${type.default_duration} mins` : '-';
            const statusPill = type.is_active ?
                '<span class="pill-status pill-active"><i class="fa fa-check"></i> Active</span>' :
                '<span class="pill-status pill-inactive"><i class="fa fa-pause"></i> Inactive</span>';
            const colorBlock = type.color ?
                `<span style="display:inline-block;width:14px;height:14px;border-radius:50%;background:${type.color};margin-right:6px;border:1px solid #e5e7eb;"></span>` :
                '';
            return `<tr>
                <td>${colorBlock}<strong>${escapeHtml(type.name)}</strong><br>
                    <span style="font-size:11px;color:#94a3b8;">${escapeHtml(type.description || '')}</span>
                </td>
                <td>${escapeHtml(type.code || '-')}</td>
                <td>${defaultDuration}</td>
                <td>${statusPill}</td>
                <td>${updatedAt}</td>
                <td style="text-align:right;">
                    <button class="btn btn-xs btn-warning" onclick="showExamTypeForm(${type.id})">
                        <i class="fa fa-pencil"></i>
                    </button>
                    <button class="btn btn-xs btn-danger" onclick="deleteExamType(${type.id})">
                        <i class="fa fa-trash"></i>
                    </button>
                </td>
            </tr>`;
        }).join('');
    }

    function renderExamPatterns() {
        const tbody = document.querySelector('#examPatternsTable tbody');
        if (!tbody) return;

        if (!examPatterns.length) {
            tbody.innerHTML = `<tr><td colspan="6" class="text-center text-muted">No patterns configured.</td></tr>`;
            return;
        }

        tbody.innerHTML = examPatterns.map(pattern => {
            const sections = (pattern.sections || []).map(section => {
                return `<span class="badge-section"><i class="fa fa-list-ul"></i> ${escapeHtml(section.name || 'Section')} (${section.weightage || 0} marks)</span>`;
            }).join(' ');

            const examTypeLabel = pattern.exam_type_name || '-';
            const totalMarks = pattern.total_marks !== null && pattern.total_marks !== undefined ? pattern
                .total_marks : '-';
            const duration = pattern.total_duration ? `${pattern.total_duration} mins` : '-';

            return `<tr>
                <td><strong>${escapeHtml(pattern.name)}</strong><br>
                    <span style="font-size:11px;color:#94a3b8;">${escapeHtml(pattern.description || '')}</span>
                </td>
                <td>${escapeHtml(examTypeLabel)}</td>
                <td>${totalMarks}</td>
                <td>${duration}</td>
                <td>${sections || '<span class="text-muted">No sections</span>'}</td>
                <td style="text-align:right;">
                    <button class="btn btn-xs btn-warning" onclick="showExamPatternForm(${pattern.id})">
                        <i class="fa fa-pencil"></i>
                    </button>
                    <button class="btn btn-xs btn-danger" onclick="deleteExamPattern(${pattern.id})">
                        <i class="fa fa-trash"></i>
                    </button>
                </td>
            </tr>`;
        }).join('');
    }

    function renderGradingSchemes() {
        const tbody = document.querySelector('#gradingSchemesTable tbody');
        if (!tbody) return;

        if (!gradingSchemes.length) {
            tbody.innerHTML =
                `<tr><td colspan="5" class="text-center text-muted">No grading schemes defined.</td></tr>`;
            return;
        }

        tbody.innerHTML = gradingSchemes.map(scheme => {
            const rules = (scheme.rules || []).map(rule => {
                const range = `${rule.min ?? 0} - ${rule.max ?? 0}`;
                return `<span class="badge-section" style="background:#f1f5f9;color:#1d4ed8;">
                    ${escapeHtml(rule.grade || '?')} • ${range}${rule.grade_point ? ` • GP ${rule.grade_point}` : ''}
                </span>`;
            }).join(' ');

            return `<tr>
                <td><strong>${escapeHtml(scheme.name)}</strong><br>
                    <span style="font-size:11px;color:#94a3b8;">${escapeHtml(scheme.description || '')}</span>
                </td>
                <td>${escapeHtml((scheme.base_type || 'percentage').toUpperCase())}</td>
                <td>${rules || '<span class="text-muted">No rules defined</span>'}</td>
                <td>${scheme.is_default ? '<span class="pill-status pill-active"><i class="fa fa-star"></i> Default</span>' : ''}</td>
                <td style="text-align:right;">
                    <button class="btn btn-xs btn-warning" onclick="showGradingSchemeForm(${scheme.id})">
                        <i class="fa fa-pencil"></i>
                    </button>
                    <button class="btn btn-xs btn-danger" onclick="deleteGradingScheme(${scheme.id})">
                        <i class="fa fa-trash"></i>
                    </button>
                </td>
            </tr>`;
        }).join('');
    }

    function renderPassingCriteria() {
        const tbody = document.querySelector('#passingCriteriaTable tbody');
        if (!tbody) return;

        if (!passingCriteria.length) {
            tbody.innerHTML = `<tr><td colspan="5" class="text-center text-muted">No passing criteria set.</td></tr>`;
            return;
        }

        tbody.innerHTML = passingCriteria.map(criteria => {
            const classLabel = criteria.class_name ? escapeHtml(criteria.class_name) : 'All Classes';
            const subjectLabel = criteria.subject_name ? escapeHtml(criteria.subject_name) : 'All Subjects';

            let requirement = [];
            if (criteria.min_marks !== null && criteria.min_marks !== undefined) {
                requirement.push(`Marks ≥ ${criteria.min_marks}`);
            }
            if (criteria.min_percentage !== null && criteria.min_percentage !== undefined) {
                requirement.push(`% ≥ ${criteria.min_percentage}`);
            }
            if (criteria.min_grade) {
                requirement.push(`Grade ≥ ${escapeHtml(criteria.min_grade)}`);
            }
            if (!requirement.length) {
                requirement.push('Not specified');
            }

            return `<tr>
                <td>${escapeHtml(criteria.exam_type_name || '-')}</td>
                <td>${classLabel}<br><span style="font-size:11px;color:#94a3b8;">${subjectLabel}</span></td>
                <td>${requirement.join(' • ')}</td>
                <td>${escapeHtml(criteria.notes || '')}</td>
                <td style="text-align:right;">
                    <button class="btn btn-xs btn-warning" onclick="showPassingCriteriaForm(${criteria.id})">
                        <i class="fa fa-pencil"></i>
                    </button>
                    <button class="btn btn-xs btn-danger" onclick="deletePassingCriteria(${criteria.id})">
                        <i class="fa fa-trash"></i>
                    </button>
                </td>
            </tr>`;
        }).join('');
    }

    function renderCalendar() {
        const list = document.getElementById('examCalendarList');
        if (!list) return;

        if (!calendarEvents.length) {
            list.innerHTML = '<li class="text-muted" style="border:none;">No upcoming examinations scheduled.</li>';
            return;
        }

        list.innerHTML = calendarEvents.map(event => {
            const dateLabel = event.date ? new Date(event.date).toLocaleDateString() : '-';
            const timeWindow = event.start_time ?
                `${event.start_time.substring(0,5)} - ${event.end_time ? event.end_time.substring(0,5) : ''}` :
                'TBA';
            const classLabel = event.class ?
                `${escapeHtml(event.class)} ${event.section ? '(' + escapeHtml(event.section) + ')' : ''}` :
                'All Classes';
            return `<li>
                <div>
                    <div style="font-weight:600;">${escapeHtml(event.title || 'Exam Paper')}</div>
                    <div class="calendar-meta">
                        <i class="fa fa-calendar"></i> ${dateLabel}
                        <span style="margin:0 6px;">•</span>
                        <i class="fa fa-clock-o"></i> ${timeWindow}
                        <span style="margin:0 6px;">•</span>
                        <i class="fa fa-users"></i> ${classLabel}
                        ${event.room ? `<span style="margin:0 6px;">•</span><i class="fa fa-map-marker"></i> ${escapeHtml(event.room)}` : ''}
                    </div>
                </div>
                <a href="index.php?r=examination/exams" class="btn btn-xs btn-primary">
                    <i class="fa fa-arrow-right"></i>
                </a>
            </li>`;
        }).join('');
    }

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

    function findExamTypeById(id) {
        return examTypesReference.find(type => Number(type.id) === Number(id)) ||
            examTypes.find(type => Number(type.id) === Number(id));
    }

    function showExamTypeForm(typeId = null) {
        const isEdit = !!typeId;
        const typeData = isEdit ? examTypes.find(type => Number(type.id) === Number(typeId)) : null;

        Swal.fire({
            title: isEdit ? '<i class="fa fa-pencil"></i> Update Exam Type' : '<i class="fa fa-plus-circle"></i> New Exam Type',
            html: `
                <div style="text-align:left;">
                    <div class="form-group">
                        <label>Name <span class="text-danger">*</span></label>
                        <input type="text" id="exam_type_name" class="form-control" placeholder="e.g., Mid Term">
                    </div>
                    <div class="form-group">
                        <label>Code</label>
                        <input type="text" id="exam_type_code" class="form-control" placeholder="e.g., MT2025">
                    </div>
                    <div class="form-group">
                        <label>Brand Color</label>
                        <input type="color" id="exam_type_color" class="form-control" style="height:38px;" value="#2563eb">
                    </div>
                    <div class="form-group">
                        <label>Default Duration (minutes)</label>
                        <input type="number" id="exam_type_duration" class="form-control" placeholder="e.g., 120">
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea id="exam_type_description" class="form-control" rows="3" placeholder="Purpose, coverage, ..."></textarea>
                    </div>
                    <div class="form-group">
                        <label style="display:flex;align-items:center;gap:8px;">
                            <input type="checkbox" id="exam_type_active" checked> Activate this exam type
                        </label>
                    </div>
                </div>
            `,
            width: 600,
            showCancelButton: true,
            confirmButtonText: isEdit ? 'Update' : 'Create',
            didOpen: () => {
                if (typeData) {
                    document.getElementById('exam_type_name').value = typeData.name || '';
                    document.getElementById('exam_type_code').value = typeData.code || '';
                    document.getElementById('exam_type_color').value = typeData.color || '#2563eb';
                    document.getElementById('exam_type_duration').value = typeData.default_duration || '';
                    document.getElementById('exam_type_description').value = typeData.description || '';
                    document.getElementById('exam_type_active').checked = !!Number(typeData.is_active);
                }
            },
            preConfirm: () => {
                const name = document.getElementById('exam_type_name').value.trim();
                if (!name) {
                    Swal.showValidationMessage('Name is required');
                    return false;
                }

                return {
                    id: typeId,
                    name: name,
                    code: document.getElementById('exam_type_code').value.trim(),
                    color: document.getElementById('exam_type_color').value,
                    default_duration: document.getElementById('exam_type_duration').value,
                    description: document.getElementById('exam_type_description').value.trim(),
                    is_active: document.getElementById('exam_type_active').checked ? 1 : 0
                };
            }
        }).then(result => {
            if (result.isConfirmed && result.value) {
                $.ajax({
                    url: 'index.php?r=examination/save-exam-type',
                    type: 'POST',
                    dataType: 'json',
                    data: Object.assign({}, result.value, {
                        _csrf: csrfToken
                    }),
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('Saved', response.message, 'success');
                            updateExamTypeStore(response.data);
                        } else {
                            Swal.fire('Error', response.message || 'Failed to save exam type',
                                'error');
                        }
                    }
                });
            }
        });
    }

    function updateExamTypeStore(type) {
        if (!type) return;
        const index = examTypes.findIndex(item => Number(item.id) === Number(type.id));
        if (index > -1) {
            examTypes[index] = type;
        } else {
            examTypes.unshift(type);
        }

        const refIndex = examTypesReference.findIndex(item => Number(item.id) === Number(type.id));
        if (refIndex > -1) {
            examTypesReference[refIndex] = type;
        } else {
            examTypesReference.unshift(type);
        }

        renderExamTypes();
    }

    function deleteExamType(typeId) {
        Swal.fire({
            title: 'Delete exam type?',
            text: 'This will remove the exam type from configuration.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Delete'
        }).then(result => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'index.php?r=examination/delete-exam-type',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        id: typeId,
                        _csrf: csrfToken
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('Deleted', response.message, 'success');
                            const index = examTypes.findIndex(item => Number(item.id) === Number(
                                typeId));
                            if (index > -1) {
                                examTypes.splice(index, 1);
                            }
                            const refIndex = examTypesReference.findIndex(item => Number(item
                                    .id) ===
                                Number(typeId));
                            if (refIndex > -1) {
                                examTypesReference.splice(refIndex, 1);
                            }
                            renderExamTypes();
                        } else {
                            Swal.fire('Error', response.message || 'Failed to delete exam type',
                                'error');
                        }
                    }
                });
            }
        });
    }

    function showExamPatternForm(patternId = null) {
        const isEdit = !!patternId;
        const patternData = isEdit ? examPatterns.find(pattern => Number(pattern.id) === Number(patternId)) : null;

        const examTypeOptions = examTypesReference.map(type =>
            `<option value="${type.id}">${escapeHtml(type.name)}</option>`).join('');

        Swal.fire({
            title: isEdit ? '<i class="fa fa-pencil"></i> Update Exam Pattern' : '<i class="fa fa-plus-circle"></i> New Exam Pattern',
            html: `
                <div style="text-align:left;">
                    <div class="form-group">
                        <label>Pattern Name <span class="text-danger">*</span></label>
                        <input type="text" id="pattern_name" class="form-control" placeholder="e.g., Standard Theory Pattern">
                    </div>
                    <div class="form-group">
                        <label>Linked Exam Type</label>
                        <select id="pattern_exam_type" class="form-control">
                            <option value="">-- None --</option>
                            ${examTypeOptions}
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Total Marks & Duration</label>
                        <div style="display:flex;gap:10px;">
                            <input type="number" id="pattern_total_marks" class="form-control" placeholder="Total Marks">
                            <input type="number" id="pattern_total_duration" class="form-control" placeholder="Duration (mins)">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea id="pattern_description" class="form-control" rows="2" placeholder="Notes about this pattern"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Sections</label>
                        <div id="pattern_sections_container" style="border:1px solid #e5e7eb; border-radius:8px; padding:10px;">
                            <div class="text-muted" id="pattern_sections_empty">No sections added.</div>
                        </div>
                        <button class="btn btn-xs btn-info" style="margin-top:8px;" id="pattern_add_section">
                            <i class="fa fa-plus"></i> Add Section
                        </button>
                    </div>
                    <div class="form-group">
                        <label style="display:flex;align-items:center;gap:8px;">
                            <input type="checkbox" id="pattern_active" checked> Activate this pattern
                        </label>
                    </div>
                </div>
            `,
            width: 700,
            showCancelButton: true,
            confirmButtonText: isEdit ? 'Update Pattern' : 'Save Pattern',
            didOpen: () => {
                const sectionsContainer = document.getElementById('pattern_sections_container');
                const emptyLabel = document.getElementById('pattern_sections_empty');
                const addBtn = document.getElementById('pattern_add_section');

                const sections = patternData ? (patternData.sections || []) : [];

                function refreshSections() {
                    sectionsContainer.innerHTML = '';
                    if (!sections.length) {
                        sectionsContainer.appendChild(emptyLabel);
                        emptyLabel.style.display = 'block';
                        return;
                    }

                    emptyLabel.style.display = 'none';
                    sections.forEach((section, index) => {
                        const row = document.createElement('div');
                        row.style.display = 'flex';
                        row.style.gap = '8px';
                        row.style.alignItems = 'center';
                        row.style.marginBottom = '6px';
                        row.innerHTML = `
                            <input type="text" class="form-control section-name" data-index="${index}" placeholder="Section Name" value="${escapeHtml(section.name || '')}">
                            <input type="number" class="form-control section-weight" data-index="${index}" placeholder="Marks" value="${section.weightage ?? ''}">
                            <input type="number" class="form-control section-questions" data-index="${index}" placeholder="Questions" value="${section.questions ?? ''}">
                            <input type="text" class="form-control section-type" data-index="${index}" placeholder="Type" value="${escapeHtml(section.type || '')}">
                            <button class="btn btn-xs btn-danger" data-index="${index}"><i class="fa fa-trash"></i></button>
                        `;
                        sectionsContainer.appendChild(row);
                    });

                    sectionsContainer.querySelectorAll('button.btn-danger').forEach(button => {
                        button.addEventListener('click', (event) => {
                            const idx = parseInt(event.currentTarget.getAttribute(
                                    'data-index'),
                                10);
                            sections.splice(idx, 1);
                            refreshSections();
                        });
                    });

                    sectionsContainer.querySelectorAll('.section-name').forEach(input => {
                        input.addEventListener('input', (event) => {
                            const idx = parseInt(event.target.getAttribute('data-index'),
                                10);
                            sections[idx].name = event.target.value;
                        });
                    });
                    sectionsContainer.querySelectorAll('.section-weight').forEach(input => {
                        input.addEventListener('input', (event) => {
                            const idx = parseInt(event.target.getAttribute('data-index'),
                                10);
                            sections[idx].weightage = event.target.value;
                        });
                    });
                    sectionsContainer.querySelectorAll('.section-questions').forEach(input => {
                        input.addEventListener('input', (event) => {
                            const idx = parseInt(event.target.getAttribute('data-index'),
                                10);
                            sections[idx].questions = event.target.value;
                        });
                    });
                    sectionsContainer.querySelectorAll('.section-type').forEach(input => {
                        input.addEventListener('input', (event) => {
                            const idx = parseInt(event.target.getAttribute('data-index'),
                                10);
                            sections[idx].type = event.target.value;
                        });
                    });
                }

                addBtn.addEventListener('click', (event) => {
                    event.preventDefault();
                    sections.push({
                        name: '',
                        weightage: '',
                        questions: '',
                        type: ''
                    });
                    refreshSections();
                });

                refreshSections();

                if (patternData) {
                    document.getElementById('pattern_name').value = patternData.name || '';
                    document.getElementById('pattern_exam_type').value = patternData.exam_type_id || '';
                    document.getElementById('pattern_total_marks').value = patternData.total_marks || '';
                    document.getElementById('pattern_total_duration').value = patternData.total_duration ||
                        '';
                    document.getElementById('pattern_description').value = patternData.description || '';
                    document.getElementById('pattern_active').checked = !!Number(patternData.is_active);
                }
            },
            preConfirm: () => {
                const name = document.getElementById('pattern_name').value.trim();
                if (!name) {
                    Swal.showValidationMessage('Pattern name is required');
                    return false;
                }

                const sectionsContainer = document.getElementById('pattern_sections_container');
                const sectionRows = sectionsContainer.querySelectorAll('.section-name');
                const sections = [];
                sectionRows.forEach(input => {
                    const index = parseInt(input.getAttribute('data-index'), 10);
                    const row = input.closest('div');
                    sections.push({
                        name: input.value.trim(),
                        weightage: row.querySelector('.section-weight').value,
                        questions: row.querySelector('.section-questions').value,
                        type: row.querySelector('.section-type').value.trim(),
                    });
                });

                return {
                    id: patternId,
                    name: name,
                    exam_type_id: document.getElementById('pattern_exam_type').value,
                    total_marks: document.getElementById('pattern_total_marks').value,
                    total_duration: document.getElementById('pattern_total_duration').value,
                    description: document.getElementById('pattern_description').value.trim(),
                    sections: sections,
                    is_active: document.getElementById('pattern_active').checked ? 1 : 0
                };
            }
        }).then(result => {
            if (result.isConfirmed && result.value) {
                $.ajax({
                    url: 'index.php?r=examination/save-exam-pattern',
                    type: 'POST',
                    dataType: 'json',
                    data: Object.assign({}, result.value, {
                        _csrf: csrfToken
                    }),
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('Saved', response.message, 'success');
                            updatePatternStore(response.data);
                        } else {
                            Swal.fire('Error', response.message || 'Failed to save pattern',
                                'error');
                        }
                    }
                });
            }
        });
    }

    function updatePatternStore(pattern) {
        if (!pattern) return;
        const index = examPatterns.findIndex(item => Number(item.id) === Number(pattern.id));
        if (index > -1) {
            examPatterns[index] = pattern;
        } else {
            examPatterns.unshift(pattern);
        }
        renderExamPatterns();
    }

    function deleteExamPattern(patternId) {
        Swal.fire({
            title: 'Delete pattern?',
            text: 'This will remove the exam pattern definition.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Delete'
        }).then(result => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'index.php?r=examination/delete-exam-pattern',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        id: patternId,
                        _csrf: csrfToken
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('Deleted', response.message, 'success');
                            const index = examPatterns.findIndex(item => Number(item.id) === Number(
                                patternId));
                            if (index > -1) {
                                examPatterns.splice(index, 1);
                            }
                            renderExamPatterns();
                        } else {
                            Swal.fire('Error', response.message || 'Failed to delete pattern',
                                'error');
                        }
                    }
                });
            }
        });
    }

    function showGradingSchemeForm(schemeId = null) {
        const isEdit = !!schemeId;
        const schemeData = isEdit ? gradingSchemes.find(scheme => Number(scheme.id) === Number(schemeId)) : null;
        const rules = schemeData ? (schemeData.rules || []) : [];

        Swal.fire({
            title: isEdit ? '<i class="fa fa-pencil"></i> Update Grading Scheme' : '<i class="fa fa-plus-circle"></i> New Grading Scheme',
            html: `
                <div style="text-align:left;">
                    <div class="form-group">
                        <label>Scheme Name <span class="text-danger">*</span></label>
                        <input type="text" id="grade_scheme_name" class="form-control" placeholder="e.g., CBSE Grade Scale">
                    </div>
                    <div class="form-group">
                        <label>Base Type</label>
                        <select id="grade_scheme_base" class="form-control">
                            <option value="percentage">Percentage</option>
                            <option value="marks">Marks</option>
                            <option value="gpa">GPA</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea id="grade_scheme_description" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Grading Rules</label>
                        <div id="grade_rules_container" style="border:1px solid #e5e7eb; border-radius:8px; padding:10px;"></div>
                        <button class="btn btn-xs btn-info" style="margin-top:8px;" id="grade_add_rule">
                            <i class="fa fa-plus"></i> Add Rule
                        </button>
                    </div>
                    <div class="form-group">
                        <label style="display:flex;align-items:center;gap:8px;">
                            <input type="checkbox" id="grade_scheme_default"> Mark as default scheme
                        </label>
                    </div>
                </div>
            `,
            width: 720,
            showCancelButton: true,
            confirmButtonText: isEdit ? 'Update Scheme' : 'Save Scheme',
            didOpen: () => {
                const container = document.getElementById('grade_rules_container');
                const addBtn = document.getElementById('grade_add_rule');
                const rulesState = rules.slice();

                function refreshRules() {
                    container.innerHTML = '';
                    if (!rulesState.length) {
                        container.innerHTML = '<div class="text-muted">No rules added yet.</div>';
                        return;
                    }

                    rulesState.forEach((rule, index) => {
                        const row = document.createElement('div');
                        row.style.display = 'grid';
                        row.style.gridTemplateColumns = '1fr 1fr 1fr 1fr auto';
                        row.style.gap = '6px';
                        row.style.marginBottom = '6px';
                        row.innerHTML = `
                            <input type="text" class="form-control grade-rule-grade" data-index="${index}" placeholder="Grade (A+)" value="${escapeHtml(rule.grade || '')}">
                            <input type="number" step="0.01" class="form-control grade-rule-min" data-index="${index}" placeholder="Min" value="${rule.min ?? ''}">
                            <input type="number" step="0.01" class="form-control grade-rule-max" data-index="${index}" placeholder="Max" value="${rule.max ?? ''}">
                            <input type="number" step="0.01" class="form-control grade-rule-gp" data-index="${index}" placeholder="Grade Point" value="${rule.grade_point ?? ''}">
                            <button class="btn btn-xs btn-danger" data-index="${index}"><i class="fa fa-trash"></i></button>
                        `;
                        container.appendChild(row);
                    });

                    container.querySelectorAll('.grade-rule-grade').forEach(input => {
                        input.addEventListener('input', event => {
                            const idx = parseInt(event.target.getAttribute('data-index'),
                                10);
                            rulesState[idx].grade = event.target.value;
                        });
                    });
                    container.querySelectorAll('.grade-rule-min').forEach(input => {
                        input.addEventListener('input', event => {
                            const idx = parseInt(event.target.getAttribute('data-index'),
                                10);
                            rulesState[idx].min = event.target.value;
                        });
                    });
                    container.querySelectorAll('.grade-rule-max').forEach(input => {
                        input.addEventListener('input', event => {
                            const idx = parseInt(event.target.getAttribute('data-index'),
                                10);
                            rulesState[idx].max = event.target.value;
                        });
                    });
                    container.querySelectorAll('.grade-rule-gp').forEach(input => {
                        input.addEventListener('input', event => {
                            const idx = parseInt(event.target.getAttribute('data-index'),
                                10);
                            rulesState[idx].grade_point = event.target.value;
                        });
                    });
                    container.querySelectorAll('button.btn-danger').forEach(button => {
                        button.addEventListener('click', event => {
                            const idx = parseInt(event.currentTarget.getAttribute(
                                    'data-index'),
                                10);
                            rulesState.splice(idx, 1);
                            refreshRules();
                        });
                    });
                }

                addBtn.addEventListener('click', event => {
                    event.preventDefault();
                    rulesState.push({
                        grade: '',
                        min: '',
                        max: '',
                        grade_point: ''
                    });
                    refreshRules();
                });

                refreshRules();

                if (schemeData) {
                    document.getElementById('grade_scheme_name').value = schemeData.name || '';
                    document.getElementById('grade_scheme_base').value = schemeData.base_type ||
                        'percentage';
                    document.getElementById('grade_scheme_description').value = schemeData.description ||
                        '';
                    document.getElementById('grade_scheme_default').checked = !!Number(schemeData
                        .is_default);
                }
            },
            preConfirm: () => {
                const name = document.getElementById('grade_scheme_name').value.trim();
                if (!name) {
                    Swal.showValidationMessage('Scheme name is required');
                    return false;
                }

                const container = document.getElementById('grade_rules_container');
                const ruleRows = container.querySelectorAll('.grade-rule-grade');
                const rulesList = [];
                ruleRows.forEach(input => {
                    const row = input.closest('div');
                    const index = parseInt(input.getAttribute('data-index'), 10);
                    rulesList.push({
                        grade: row.querySelector('.grade-rule-grade').value.trim(),
                        min: row.querySelector('.grade-rule-min').value,
                        max: row.querySelector('.grade-rule-max').value,
                        grade_point: row.querySelector('.grade-rule-gp').value,
                    });
                });

                return {
                    id: schemeId,
                    name: name,
                    base_type: document.getElementById('grade_scheme_base').value,
                    description: document.getElementById('grade_scheme_description').value.trim(),
                    rules: rulesList,
                    is_default: document.getElementById('grade_scheme_default').checked ? 1 : 0
                };
            }
        }).then(result => {
            if (result.isConfirmed && result.value) {
                $.ajax({
                    url: 'index.php?r=examination/save-grading-scheme',
                    type: 'POST',
                    dataType: 'json',
                    data: Object.assign({}, result.value, {
                        _csrf: csrfToken
                    }),
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('Saved', response.message, 'success');
                            updateGradingSchemeStore(response.data);
                        } else {
                            Swal.fire('Error', response.message || 'Failed to save scheme',
                                'error');
                        }
                    }
                });
            }
        });
    }

    function updateGradingSchemeStore(scheme) {
        if (!scheme) return;
        const index = gradingSchemes.findIndex(item => Number(item.id) === Number(scheme.id));
        if (index > -1) {
            gradingSchemes[index] = scheme;
        } else {
            gradingSchemes.unshift(scheme);
        }
        renderGradingSchemes();
    }

    function deleteGradingScheme(schemeId) {
        Swal.fire({
            title: 'Delete scheme?',
            text: 'This will remove the grading scheme.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Delete'
        }).then(result => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'index.php?r=examination/delete-grading-scheme',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        id: schemeId,
                        _csrf: csrfToken
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('Deleted', response.message, 'success');
                            const index = gradingSchemes.findIndex(item => Number(item.id) ===
                                Number(
                                    schemeId));
                            if (index > -1) {
                                gradingSchemes.splice(index, 1);
                            }
                            renderGradingSchemes();
                        } else {
                            Swal.fire('Error', response.message || 'Failed to delete scheme',
                                'error');
                        }
                    }
                });
            }
        });
    }

    function showPassingCriteriaForm(criteriaId = null) {
        const isEdit = !!criteriaId;
        const criteriaData = isEdit ? passingCriteria.find(criteria => Number(criteria.id) === Number(criteriaId)) :
            null;

        const examTypeOptions = examTypesReference.map(type =>
            `<option value="${type.id}">${escapeHtml(type.name)}</option>`).join('');
        const classOptions = classesStore.map(cls => `<option value="${cls.id}">${escapeHtml(cls.class_name)}</option>`)
            .join('');
        const subjectOptions = subjectsStore.map(sub =>
            `<option value="${sub.id}">${escapeHtml(sub.subject_name)}</option>`).join('');

        Swal.fire({
            title: isEdit ? '<i class="fa fa-pencil"></i> Update Passing Criteria' : '<i class="fa fa-plus-circle"></i> New Passing Criteria',
            html: `
                <div style="text-align:left;">
                    <div class="form-group">
                        <label>Exam Type <span class="text-danger">*</span></label>
                        <select id="criteria_exam_type" class="form-control">
                            <option value="">Select Exam Type</option>
                            ${examTypeOptions}
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Class & Subject</label>
                        <div style="display:flex; gap:10px;">
                            <select id="criteria_class" class="form-control">
                                <option value="">All Classes</option>
                                ${classOptions}
                            </select>
                            <select id="criteria_subject" class="form-control">
                                <option value="">All Subjects</option>
                                ${subjectOptions}
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Minimum Requirements</label>
                        <div style="display:flex; gap:10px;">
                            <input type="number" step="0.01" id="criteria_min_marks" class="form-control" placeholder="Min Marks">
                            <input type="number" step="0.01" id="criteria_min_percentage" class="form-control" placeholder="Min %">
                            <input type="text" id="criteria_min_grade" class="form-control" placeholder="Min Grade">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Notes</label>
                        <textarea id="criteria_notes" class="form-control" rows="2" placeholder="Additional notes or conditions"></textarea>
                    </div>
                </div>
            `,
            width: 650,
            showCancelButton: true,
            confirmButtonText: isEdit ? 'Update Criteria' : 'Save Criteria',
            didOpen: () => {
                if (criteriaData) {
                    document.getElementById('criteria_exam_type').value = criteriaData.exam_type_id || '';
                    document.getElementById('criteria_class').value = criteriaData.class_id || '';
                    document.getElementById('criteria_subject').value = criteriaData.subject_id || '';
                    document.getElementById('criteria_min_marks').value = criteriaData.min_marks ?? '';
                    document.getElementById('criteria_min_percentage').value = criteriaData
                        .min_percentage ??
                        '';
                    document.getElementById('criteria_min_grade').value = criteriaData.min_grade || '';
                    document.getElementById('criteria_notes').value = criteriaData.notes || '';
                }
            },
            preConfirm: () => {
                const examTypeId = document.getElementById('criteria_exam_type').value;
                if (!examTypeId) {
                    Swal.showValidationMessage('Exam type is required');
                    return false;
                }

                return {
                    id: criteriaId,
                    exam_type_id: examTypeId,
                    class_id: document.getElementById('criteria_class').value,
                    subject_id: document.getElementById('criteria_subject').value,
                    min_marks: document.getElementById('criteria_min_marks').value,
                    min_percentage: document.getElementById('criteria_min_percentage').value,
                    min_grade: document.getElementById('criteria_min_grade').value,
                    notes: document.getElementById('criteria_notes').value.trim()
                };
            }
        }).then(result => {
            if (result.isConfirmed && result.value) {
                $.ajax({
                    url: 'index.php?r=examination/save-passing-criteria',
                    type: 'POST',
                    dataType: 'json',
                    data: Object.assign({}, result.value, {
                        _csrf: csrfToken
                    }),
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('Saved', response.message, 'success');
                            updatePassingCriteriaStore(response.data);
                        } else {
                            Swal.fire('Error', response.message || 'Failed to save criteria',
                                'error');
                        }
                    }
                });
            }
        });
    }

    function updatePassingCriteriaStore(criteria) {
        if (!criteria) return;
        const index = passingCriteria.findIndex(item => Number(item.id) === Number(criteria.id));
        if (index > -1) {
            passingCriteria[index] = criteria;
        } else {
            passingCriteria.unshift(criteria);
        }
        renderPassingCriteria();
    }

    function deletePassingCriteria(criteriaId) {
        Swal.fire({
            title: 'Delete criterion?',
            text: 'This passing criteria will be removed.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Delete'
        }).then(result => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'index.php?r=examination/delete-passing-criteria',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        id: criteriaId,
                        _csrf: csrfToken
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('Deleted', response.message, 'success');
                            const index = passingCriteria.findIndex(item => Number(item.id) ===
                                Number(
                                    criteriaId));
                            if (index > -1) {
                                passingCriteria.splice(index, 1);
                            }
                            renderPassingCriteria();
                        } else {
                            Swal.fire('Error', response.message || 'Failed to delete criteria',
                                'error');
                        }
                    }
                });
            }
        });
    }

    function reloadCalendar() {
        $.ajax({
            url: 'index.php?r=examination/get-exam-calendar',
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    calendarEvents.length = 0;
                    Array.prototype.push.apply(calendarEvents, response.data || []);
                    renderCalendar();
                    Swal.fire('Refreshed', 'Exam calendar updated.', 'success');
                } else {
                    Swal.fire('Error', response.message || 'Failed to load calendar', 'error');
                }
            },
            error: function() {
                Swal.fire('Error', 'Network error while loading calendar', 'error');
            }
        });
    }

    renderExamTypes();
    renderExamPatterns();
    renderGradingSchemes();
    renderPassingCriteria();
    renderCalendar();
</script>