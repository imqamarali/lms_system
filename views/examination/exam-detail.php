<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var array $exam */
/** @var array $papers */

$this->title = ($exam['name'] ?? 'Exam') . ' • Examination Planner';

$formatter = Yii::$app->formatter;


$statusLabel = strtoupper($exam['status'] ?? 'DRAFT');
$statusClass = 'tag-' . strtolower(preg_replace('/[^a-z0-9]+/i', '-', $exam['status'] ?? 'draft'));

$papersCount = count($papers);
$uniqueClasses = [];
$totalAttachments = 0;
$invigilators = [];
$completedPapers = 0;
$upcomingPaper = null;
$todayTs = strtotime('today');

foreach ($papers as $paper) {
    if (!empty($paper['class_id'])) {
        $uniqueClasses[$paper['class_id']] = true;
    }

    if (!empty($paper['attachments']) && is_array($paper['attachments'])) {
        $totalAttachments += count($paper['attachments']);
    }

    if (!empty($paper['invigilator_ids'])) {
        foreach (explode(',', $paper['invigilator_ids']) as $invigilatorId) {
            $invigilatorId = trim($invigilatorId);
            if ($invigilatorId !== '') {
                $invigilators[$invigilatorId] = true;
            }
        }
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
$invigilatorsCount = count($invigilators);
$upcomingLabel = $upcomingPaper ? ($upcomingPaper['date_label'] . ' • ' . Html::encode($upcomingPaper['subject'])) : 'No upcoming papers';

usort($papers, static function ($a, $b) {
    $dateA = strtotime($a['exam_date'] ?? '') ?: 0;
    $dateB = strtotime($b['exam_date'] ?? '') ?: 0;
    if ($dateA === $dateB) {
        return strcmp((string)($a['subject_name'] ?? ''), (string)($b['subject_name'] ?? ''));
    }
    return $dateA <=> $dateB;
});
?>

<style>
.exam-detail-page .exam-card-item {
    background: #ffffff;
    border-radius: 12px;
    border: 1px solid #e5e7eb;
    box-shadow: 0 6px 18px rgba(15, 23, 42, 0.06);
    display: flex;
    flex-direction: column;
    height: 100%;
    transition: all 0.2s ease;
}

.exam-detail-page .exam-card-item:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 28px rgba(15, 23, 42, 0.12);
}

.exam-detail-page .exam-card-header {
    padding: 18px 20px 14px;
    border-bottom: 1px solid #edf1f7;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 10px;
}

.exam-detail-page .exam-card-title {
    font-size: 16px;
    font-weight: 600;
    color: #172b4d;
}

.exam-detail-page .exam-card-body {
    padding: 16px 20px;
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 12px;
    font-size: 13px;
    color: #4b5563;
}

.exam-detail-page .exam-card-footer {
    padding: 14px 20px;
    border-top: 1px solid #edf1f7;
    background: #f8fafc;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 12px;
    gap: 12px;
}

.exam-detail-page .exam-piece {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 12px;
    color: #64748b;
}

.exam-detail-page .exam-card-meta {
    font-size: 12px;
    color: #94a3b8;
    margin-top: 4px;
}

.exam-detail-page .papers-empty-state {
    text-align: center;
    padding: 40px;
    color: #6b7280;
    font-size: 14px;
}

.exam-detail-page .attachments-list {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
}

.exam-detail-page .attachments-list a {
    padding: 4px 8px;
    border: 1px solid #c7d2fe;
    border-radius: 6px;
    font-size: 12px;
    color: #4338ca;
    background: #eef2ff;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    text-decoration: none;
}

.exam-detail-page .tag {
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 600;
}

.exam-detail-page .tag-draft {
    background: rgba(148, 163, 184, 0.18);
    color: #475569;
}

.exam-detail-page .tag-scheduled {
    background: rgba(14, 165, 233, 0.15);
    color: #0284c7;
}

.exam-detail-page .tag-ongoing {
    background: rgba(250, 204, 21, 0.18);
    color: #b45309;
}

.exam-detail-page .tag-completed {
    background: rgba(34, 197, 94, 0.2);
    color: #047857;
}

.exam-detail-page .tag-evaluations {
    background: rgba(99, 102, 241, 0.18);
    color: #4338ca;
}

.exam-detail-page .tag-archived {
    background: rgba(148, 163, 184, 0.18);
    color: #334155;
}

.exam-detail-page .exam-actions-toolbar {
    display: flex;
    gap: 8px;
    align-items: center;
    flex-wrap: wrap;
}

.exam-detail-page .exam-actions-toolbar form {
    display: inline-flex;
    margin: 0;
}

.exam-detail-page .exam-summary-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 14px;
    margin-bottom: 20px;
}

.exam-detail-page .exam-summary-card {
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    padding: 16px;
    background: #fff;
}

.exam-detail-page .exam-summary-card span {
    display: block;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: .06em;
    color: #94a3b8;
    margin-bottom: 4px;
}

.exam-detail-page .stats-row .widget-box {
    margin-bottom: 20px;
}

.exam-detail-page .exam-card-footer .paper-actions {
    display: flex;
    gap: 6px;
}

.exam-detail-page .exam-card-footer .btn {
    padding: 4px 10px;
}

.exam-detail-page .exam-papers-grid {
    margin-top: 10px;
}

.exam-detail-page .exam-papers-grid>[class*="col-"] {
    margin-bottom: 20px;
}

/* Compact snapshot */
.exam-detail-page .snapshot-compact h2 {
    margin: 0 0 6px 0;
    font-size: 18px;
    font-weight: 700;
    color: #0f172a;
}

.exam-detail-page .snapshot-compact .mini-meta {
    display: inline-flex;
    gap: 6px;
    flex-wrap: wrap;
    align-items: center;
}

.exam-detail-page .snapshot-compact .mini-meta .badge {
    font-size: 10px;
    padding: 4px 8px;
}

.exam-detail-page .snapshot-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 10px 14px;
    margin-top: 10px;
}

.exam-detail-page .snapshot-grid .item span {
    display: block;
    font-size: 10px;
    letter-spacing: .05em;
    text-transform: uppercase;
    color: #94a3b8;
    margin-bottom: 2px;
}

.exam-detail-page .snapshot-grid .item strong {
    font-size: 12.5px;
    color: #0f172a;
    font-weight: 600;
}

.exam-detail-page .well.compact ul.spaced li {
    margin: 6px 0;
}

.exam-detail-page .well.compact {
    padding: 10px 12px;
}

/* Breadcrumb compact meta */
.exam-detail-page .breadcrumb .crumb-meta {
    display: inline-flex;
    gap: 6px;
    align-items: center;
    flex-wrap: wrap;
    margin-left: 8px;
}

.exam-detail-page .breadcrumb .crumb-meta .badge {
    font-size: 10px;
    padding: 4px 8px;
}

.exam-detail-page .breadcrumb .crumb-window {
    font-size: 11px;
    color: #64748b;
    margin-left: 6px;
}

/* Papers grid compaction */
.exam-detail-page .exam-papers-grid .exam-card-item {
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.06);
}

.exam-detail-page .exam-papers-grid .exam-card-header {
    padding: 12px 14px;
    gap: 8px;
}

.exam-detail-page .exam-papers-grid .exam-card-title {
    font-size: 14px;
}

.exam-detail-page .exam-papers-grid .exam-card-meta {
    font-size: 11px;
    margin-top: 2px;
}

.exam-detail-page .exam-papers-grid .exam-card-body {
    padding: 12px 14px;
    gap: 8px;
    font-size: 12px;
}

.exam-detail-page .exam-papers-grid .exam-card-footer {
    padding: 10px 14px;
    font-size: 11.5px;
}

.exam-detail-page .exam-papers-grid .attachments-list a {
    padding: 3px 6px;
    font-size: 11px;
    border-radius: 5px;
}

.exam-detail-page .exam-papers-grid .badge {
    font-size: 10px;
    padding: 4px 8px;
}

.exam-detail-page .exam-papers-grid .paper-actions .btn {
    padding: 3px 8px;
}

/* Top stats row (Ace-like) */
.exam-detail-page .top-stats-row {
    margin-top: 10px;
    margin-bottom: 15px;
}

.exam-detail-page .stat-card {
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

.exam-detail-page .stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 14px 32px rgba(15, 23, 42, 0.12);
}

.exam-detail-page .stat-icon {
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

.exam-detail-page .stat-value {
    font-size: 22px;
    font-weight: 700;
    color: #0b2641;
    line-height: 1.1;
}

.exam-detail-page .stat-label {
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: #6b7a8c;
    margin-top: 2px;
}

.exam-detail-page .stat-subtle {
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
</style>

<div class="main-content exam-detail-page">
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
                    <?= Html::encode($exam['name'] ?? 'Exam Detail') ?>
                    <span class="crumb-meta">
                        <span class="tag <?= Html::encode($statusClass) ?>"><?= Html::encode($statusLabel) ?></span>
                        <span class="badge badge-info"><?= Html::encode($exam['exam_type'] ?? 'General') ?></span>
                        <span class="badge badge-grey"><?= Html::encode($exam['academic_term'] ?? 'Term') ?></span>
                        <span class="crumb-window badge badge-info" style="color: white;">
                            <?= Html::encode(!empty($exam['start_date']) ? date('d M Y', strtotime($exam['start_date'])) : '—') ?>
                            –
                            <?= Html::encode(!empty($exam['end_date']) ? date('d M Y', strtotime($exam['end_date'])) : '—') ?>
                        </span>
                    </span>
                </li>
            </ul>
            <div class="nav-search" style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
                <?= Html::a('<i class="ace-icon fa fa-arrow-left"></i> Back to Exams', ['examination/exams'], [
                    'class' => 'btn btn-white btn-sm',
                    'encode' => false,
                ]) ?>
                <?= Html::beginForm(['examination/schedule-paper'], 'post', ['id' => 'schedulePaperFormTop']) ?>
                <?= Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->getCsrfToken()) ?>
                <?= Html::hiddenInput('exam_id', (int)$exam['id']) ?>
                <button type="submit" class="btn btn-success btn-sm">
                    <i class="ace-icon fa fa-plus-circle"></i> Schedule Paper
                </button>
                <?= Html::endForm() ?>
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
                            <div class="stat-value">
                                <?= Html::encode($statusLabel) ?>
                            </div>
                            <div class="stat-label">Status</div>
                            <div class="stat-subtle">
                                <?= Html::encode(!empty($exam['start_date']) ? date('d M Y', strtotime($exam['start_date'])) : '—') ?>
                                –
                                <?= Html::encode(!empty($exam['end_date']) ? date('d M Y', strtotime($exam['end_date'])) : '—') ?>
                            </div>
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
                            <div class="stat-subtle"><?= (int)$invigilatorsCount ?> invigilators</div>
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
                            <div class="stat-subtle">
                                <?= Html::encode($upcomingPaper ? ($upcomingPaper['subject'] ?? '') : 'No upcoming') ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-xs-12">
                    <div class="widget-box exam-papers-box">
                        <div class="widget-header widget-header-flat">
                            <h4 class="widget-title">
                                <i class="ace-icon fa fa-list-alt"></i>
                                Scheduled Papers
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main">
                                <?php if ($papersCount === 0): ?>
                                <div class="papers-empty-state">
                                    <i class="fa fa-info-circle"></i> No papers scheduled yet. Use “Schedule Paper” to
                                    add the first one.
                                </div>
                                <?php else: ?>
                                <div class="row exam-papers-grid">
                                    <?php foreach ($papers as $paper): ?>
                                    <?php $editFormId = 'editPaperForm-' . (int)$paper['id']; ?>
                                    <div class="col-xs-12 col-sm-6 col-lg-3">
                                        <div class="exam-card-item">
                                            <div class="exam-card-header">
                                                <div>
                                                    <div class="exam-card-title">
                                                        <?= Html::encode($paper['subject_name'] ?? 'Subject') ?></div>
                                                    <div class="exam-card-meta">
                                                        <?= Html::encode($paper['class_name'] ?? '-') ?> •
                                                        <?= Html::encode($paper['section_name'] ?? 'All Sections') ?>
                                                    </div>
                                                </div>
                                                <span class="badge badge-grey">
                                                    <?= Html::encode(!empty($paper['exam_date']) ? date('d M Y', strtotime($paper['exam_date'])) : '—') ?>
                                                </span>
                                            </div>
                                            <div class="exam-card-body">
                                                <div class="exam-piece">
                                                    <i class="fa fa-clock-o"></i>
                                                    <?= Html::encode($paper['start_time']) ?>
                                                    –
                                                    <?= Html::encode($paper['end_time']) ?>
                                                </div>
                                                <div class="exam-piece">
                                                    <i class="fa fa-map-marker"></i>
                                                    <?= Html::encode($paper['room'] ?? '—') ?>
                                                </div>
                                                <div class="exam-piece">
                                                    <i class="fa fa-line-chart"></i>
                                                    Total <?= Html::encode($paper['total_marks'] ?? 0) ?> •
                                                    Passing <?= Html::encode($paper['passing_marks'] ?? 0) ?>
                                                </div>
                                                <?php $attachments = $paper['attachments'] ?? []; ?>
                                                <div>
                                                    <strong>Attachments:</strong>
                                                    <?php if (empty($attachments)): ?>
                                                    <span class="text-muted">None</span>
                                                    <?php else: ?>
                                                    <div class="attachments-list" style="margin-top:6px;">
                                                        <?php foreach ($attachments as $index => $attachment): ?>
                                                        <?php
                                                                        $path = isset($attachment['path']) ? ltrim((string)$attachment['path'], '/') : '';
                                                                        $url = $attachment['url'] ?? ($path ? Url::to('@web/' . $path, true) : '#');
                                                                        $label = $attachment['name'] ?? ('File ' . ($index + 1));
                                                                        ?>
                                                        <?= Html::a('<i class="fa fa-paperclip"></i> ' . Html::encode($label), $url, [
                                                                            'target' => '_blank',
                                                                            'rel' => 'noopener',
                                                                            'encode' => false,
                                                                        ]) ?>
                                                        <?php endforeach; ?>
                                                    </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <div class="exam-card-footer">
                                                <div class="exam-piece">
                                                    <i class="fa fa-user"></i>
                                                    <?= !empty($paper['invigilator_ids'])
                                                                ? count(array_filter(array_map('trim', explode(',', $paper['invigilator_ids'])))) . ' Invigilator(s)'
                                                                : 'No invigilators' ?>
                                                </div>
                                                <div class="paper-actions">
                                                    <?= Html::beginForm(['examination/schedule-paper'], 'post', ['id' => $editFormId]) ?>
                                                    <?= Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->getCsrfToken()) ?>
                                                    <?= Html::hiddenInput('exam_id', (int)$exam['id']) ?>
                                                    <?= Html::hiddenInput('paper_id', (int)$paper['id']) ?>
                                                    <?= Html::endForm() ?>
                                                    <button type="submit" form="<?= Html::encode($editFormId) ?>"
                                                        class="btn btn-primary btn-xs">
                                                        <i class="ace-icon fa fa-pencil"></i> Edit
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>