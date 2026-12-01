<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var array $exams */

$this->title = 'Online Examination';
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    .online-page .top-stats-row {
        margin: 8px 0 12px;
    }

    .online-page .stat-card {
        background: linear-gradient(135deg, #f8fafc 0%, #eef2f7 100%);
        border-radius: 12px;
        padding: 12px;
        display: flex;
        align-items: center;
        gap: 12px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
    }

    .online-page .stat-icon {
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

    .online-page .stat-value {
        font-size: 20px;
        font-weight: 700;
        color: #0b2641;
        line-height: 1.1;
    }

    .online-page .stat-label {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .08em;
        color: #6b7a8c;
    }

    .online-page .runner-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 12px 16px;
    }

    .online-page .runner-card {
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        background: #fff;
        padding: 14px;
    }

    .online-page .timer-box {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 10px;
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        font-weight: 700;
    }

    .online-page .question {
        border: 1px dashed #cbd5f5;
        border-radius: 10px;
        padding: 12px;
        background: #f8fbff;
    }

    .online-page .question+.question {
        margin-top: 10px;
    }

    .online-page .answers {
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin-top: 8px;
    }

    .online-page .webcam-box {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        background: #fafafa;
    }

    .online-page .webcam-box video {
        width: 140px;
        height: 100px;
        background: #000;
        border-radius: 6px;
    }
</style>

<div class="main-content online-page">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php?r=examination/dashboard">Examinations</a>
                </li>
                <li class="active">Online Examination</li>
            </ul>
            <div class="nav-search" style="display:flex; gap:10px; align-items:center;">
                <a class="btn btn-white btn-sm" href="<?= Url::to(['examination/exams']) ?>">
                    <i class="fa fa-arrow-left"></i> Back to Exams
                </a>
            </div>
        </div>

        <div class="page-content">
            <div class="row top-stats-row">
                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon" style="background:rgba(14,165,233,0.12); color:#0284c7;">
                            <i class="fa fa-calendar"></i>
                        </div>
                        <div>
                            <div class="stat-value" id="statExamCount">0</div>
                            <div class="stat-label">Available Exams</div>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon" style="background:rgba(34,197,94,0.12); color:#059669;">
                            <i class="fa fa-clock-o"></i>
                        </div>
                        <div>
                            <div class="stat-value" id="statDuration">00:00</div>
                            <div class="stat-label">Default Duration</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="widget-box">
                <div class="widget-header widget-header-flat">
                    <h4 class="widget-title">
                        <i class="ace-icon fa fa-play-circle"></i>
                        Start Online Exam
                    </h4>
                </div>
                <div class="widget-body">
                    <div class="widget-main">
                        <div class="runner-grid">
                            <div class="runner-card">
                                <label>Exam</label>
                                <select id="online_exam" class="form-control">
                                    <option value="">Select Exam</option>
                                    <?php foreach ($exams as $exam): ?>
                                        <option value="<?= Html::encode($exam['id']) ?>">
                                            <?= Html::encode($exam['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="runner-card">
                                <label>Paper</label>
                                <select id="online_paper" class="form-control" disabled>
                                    <option value="">Select Paper</option>
                                </select>
                                <small class="text-muted">Select exam first to load papers</small>
                            </div>
                            <div class="runner-card">
                                <label>Student</label>
                                <select id="online_student" class="form-control" disabled>
                                    <option value="">Select Student</option>
                                </select>
                                <small class="text-muted">Auto-filtered by class/section of paper</small>
                            </div>
                            <div class="runner-card">
                                <label>Duration (minutes)</label>
                                <input type="number" id="online_duration" class="form-control" value="30" min="5"
                                    max="180">
                                <div class="timer-box" style="margin-top:8px;">
                                    <i class="fa fa-hourglass-half"></i>
                                    <span id="timerLabel">Not started</span>
                                </div>
                            </div>
                            <div class="runner-card">
                                <label>Security</label>
                                <div class="webcam-box">
                                    <video id="webcamPreview" autoplay muted playsinline></video>
                                    <div>
                                        <div><strong>Webcam</strong> <span id="webcamStatus" class="text-muted">Not
                                                enabled</span></div>
                                        <div><strong>Tab Switches</strong>: <span id="tabSwitchCount">0</span></div>
                                        <div><strong>Warnings</strong>: <span id="warningCount">0</span></div>
                                    </div>
                                </div>
                                <div style="margin-top:8px;">
                                    <label style="display:flex; align-items:center; gap:6px;">
                                        <input type="checkbox" id="allowReattempt">
                                        Allow reattempt (override)
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div style="margin-top:12px; display:flex; gap:8px;">
                            <button class="btn btn-primary btn-sm" id="btnStartExam">
                                <i class="fa fa-play"></i> Start Exam
                            </button>
                            <button class="btn btn-default btn-sm" id="btnResetExam">
                                <i class="fa fa-refresh"></i> Reset
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="widget-box" id="examRunnerBox" style="display:none; margin-top:12px;">
                <div class="widget-header widget-header-blue">
                    <h4 class="widget-title lighter">
                        <i class="ace-icon fa fa-pencil"></i>
                        Examination Interface
                    </h4>
                </div>
                <div class="widget-body">
                    <div class="widget-main">
                        <div id="questionsContainer">
                            <!-- Simple questions demo -->
                            <div class="question" data-qid="q1">
                                <div><strong>Q1.</strong> 2 + 2 = ?</div>
                                <div class="answers">
                                    <label><input type="radio" name="q1" value="3"> 3</label>
                                    <label><input type="radio" name="q1" value="4"> 4</label>
                                    <label><input type="radio" name="q1" value="5"> 5</label>
                                </div>
                            </div>
                            <div class="question" data-qid="q2">
                                <div><strong>Q2.</strong> Capital of France?</div>
                                <div class="answers">
                                    <label><input type="radio" name="q2" value="Berlin"> Berlin</label>
                                    <label><input type="radio" name="q2" value="Paris"> Paris</label>
                                    <label><input type="radio" name="q2" value="Rome"> Rome</label>
                                </div>
                            </div>
                            <div class="question" data-qid="q3">
                                <div><strong>Q3.</strong> Short note on algorithms:</div>
                                <textarea name="q3_text" class="form-control" rows="3"
                                    placeholder="Your answer..."></textarea>
                            </div>
                        </div>

                        <div style="margin-top:12px; display:flex; gap:8px;">
                            <button class="btn btn-success btn-sm" id="btnSubmitExam">
                                <i class="fa fa-check"></i> Submit Exam
                            </button>
                            <button class="btn btn-warning btn-sm" id="btnSaveDraft">
                                <i class="fa fa-save"></i> Save Draft
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const examsStore = <?= json_encode($exams, JSON_UNESCAPED_UNICODE) ?>;
    const examSelect = document.getElementById('online_exam');
    const paperSelect = document.getElementById('online_paper');
    const studentSelect = document.getElementById('online_student');
    const durationInput = document.getElementById('online_duration');
    const timerLabel = document.getElementById('timerLabel');
    const runnerBox = document.getElementById('examRunnerBox');
    const btnStart = document.getElementById('btnStartExam');
    const btnReset = document.getElementById('btnResetExam');
    const btnSubmit = document.getElementById('btnSubmitExam');
    const btnSaveDraft = document.getElementById('btnSaveDraft');
    const statExamCount = document.getElementById('statExamCount');
    const statDuration = document.getElementById('statDuration');

    let countdownInterval = null;
    let timeRemainingSec = 0;
    let autosaveInterval = null;
    let warningCounter = 0;
    let tabSwitchCounter = 0;
    let webcamStream = null;

    statExamCount.textContent = String(Array.isArray(examsStore) ? examsStore.length : 0);
    statDuration.textContent = `${String(durationInput.value).padStart(2, '0')}:00`;

    durationInput.addEventListener('input', () => {
        const mins = parseInt(durationInput.value || '0', 10) || 0;
        statDuration.textContent = `${String(mins).padStart(2, '0')}:00`;
    });

    examSelect.addEventListener('change', () => {
        paperSelect.disabled = true;
        studentSelect.disabled = true;
        paperSelect.innerHTML = '<option value="">Loading...</option>';
        studentSelect.innerHTML = '<option value="">Select Paper first</option>';
        const exam = examsStore.find(e => String(e.id) === String(examSelect.value));
        if (!exam || !Array.isArray(exam.papers) || !exam.papers.length) {
            paperSelect.innerHTML = '<option value="">No papers</option>';
            return;
        }
        paperSelect.innerHTML = '<option value="">Select Paper</option>' +
            exam.papers.map(p =>
                `<option value="${p.id}" data-class-id="${p.class_id || ''}" data-section-id="${p.section_id || ''}">${escapeHtml(p.subject_name || 'Subject')} • ${escapeHtml(p.exam_date || '')}</option>`
            ).join('');
        paperSelect.disabled = false;
    });

    paperSelect.addEventListener('change', async () => {
        studentSelect.disabled = true;
        const opt = [...paperSelect.options].find(o => String(o.value) === String(paperSelect.value));
        if (!opt) {
            studentSelect.innerHTML = '<option value="">Select Paper first</option>';
            return;
        }
        const classId = opt.getAttribute('data-class-id');
        const sectionId = opt.getAttribute('data-section-id');
        studentSelect.innerHTML = '<option value="">Loading...</option>';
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
                studentSelect.innerHTML = '<option value="">Select Student</option>' + data.data.map(s =>
                    `<option value="${s.student_id}">${escapeHtml(s.student_name)} (${escapeHtml(s.student_id_code || '')})</option>`
                ).join('');
                studentSelect.disabled = false;
            } else {
                studentSelect.innerHTML = '<option value="">No students</option>';
            }
        } catch (e) {
            studentSelect.innerHTML = '<option value="">Error loading students</option>';
        }
    });

    btnStart.addEventListener('click', () => {
        const examId = examSelect.value;
        const paperId = paperSelect.value;
        const studentId = studentSelect.value;
        const mins = parseInt(durationInput.value || '0', 10) || 0;
        if (!examId || !paperId || !studentId || mins < 1) {
            Swal.fire('Missing', 'Please select exam, paper, student and a valid duration.', 'warning');
            return;
        }
        // reattempt policy
        const override = document.getElementById('allowReattempt').checked;
        checkExistingResult(examId, studentId, paperId).then(exists => {
            if (exists && !override) {
                Swal.fire('Blocked',
                    'A result already exists for this student and paper. Enable "Allow reattempt" to proceed.',
                    'warning');
                return;
            }
            startTimer(mins * 60);
            randomizeQuestions();
            startAutosave();
            enableSecurity();
            runnerBox.style.display = '';
            Swal.fire('Started', 'Exam has started. Good luck!', 'success');
        });
    });

    btnReset.addEventListener('click', () => {
        stopTimer();
        timerLabel.textContent = 'Not started';
        runnerBox.style.display = 'none';
        stopAutosave();
        disableSecurity();
    });

    btnSaveDraft.addEventListener('click', () => {
        const payload = collectAnswers();
        localStorage.setItem('online_exam_draft', JSON.stringify(payload));
        Swal.fire('Saved', 'Draft saved locally.', 'success');
    });

    btnSubmit.addEventListener('click', async () => {
        const examId = examSelect.value;
        const paperId = paperSelect.value;
        const studentId = studentSelect.value;
        const answers = collectAnswers();
        // Very basic scoring: +1 for each correct MCQ in this demo
        let marks = 0;
        if (answers.q1 === '4') marks += 1;
        if (answers.q2 === 'Paris') marks += 1;

        Swal.fire({
            title: 'Submitting...',
            didOpen: () => Swal.showLoading(),
            allowOutsideClick: false
        });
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
                    obtained_marks: String(marks),
                    grade: '',
                    remarks: 'Online exam submission',
                    is_absent: '0',
                    _csrf: yii.getCsrfToken()
                })
            });
            const data = await res.json();
            Swal.close();
            if (!data.success) {
                Swal.fire('Error', data.message || 'Failed to submit exam', 'error');
                return;
            }
            stopTimer();
            stopAutosave();
            disableSecurity();
            Swal.fire('Submitted', 'Exam submitted successfully', 'success');
        } catch (e) {
            Swal.close();
            Swal.fire('Error', 'Network error', 'error');
        }
    });

    function escapeHtml(v) {
        if (v === null || v === undefined) return '';
        return String(v).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(
            /'/g, '&#39;');
    }

    function startTimer(seconds) {
        stopTimer();
        timeRemainingSec = seconds;
        renderTimer();
        countdownInterval = setInterval(() => {
            timeRemainingSec -= 1;
            if (timeRemainingSec <= 0) {
                stopTimer();
                timerLabel.textContent = 'Time up!';
                btnSubmit.click();
            } else {
                renderTimer();
            }
        }, 1000);
    }

    function stopTimer() {
        if (countdownInterval) {
            clearInterval(countdownInterval);
            countdownInterval = null;
        }
    }

    function renderTimer() {
        const m = Math.floor(timeRemainingSec / 60);
        const s = timeRemainingSec % 60;
        timerLabel.textContent = `${String(m).padStart(2,'0')}:${String(s).padStart(2,'0')}`;
    }

    function collectAnswers() {
        const q1 = (document.querySelector('input[name="q1"]:checked') || {}).value || '';
        const q2 = (document.querySelector('input[name="q2"]:checked') || {}).value || '';
        const q3 = (document.querySelector('textarea[name="q3_text"]') || {}).value || '';
        return {
            q1,
            q2,
            q3
        };
    }

    function startAutosave() {
        stopAutosave();
        autosaveInterval = setInterval(() => {
            const payload = {
                exam_id: examSelect.value,
                paper_id: paperSelect.value,
                student_id: studentSelect.value,
                answers: collectAnswers(),
                remaining_sec: timeRemainingSec
            };
            localStorage.setItem('online_exam_autosave', JSON.stringify(payload));
        }, 15000);
    }

    function stopAutosave() {
        if (autosaveInterval) {
            clearInterval(autosaveInterval);
            autosaveInterval = null;
        }
    }

    function randomizeQuestions() {
        const container = document.getElementById('questionsContainer');
        const nodes = Array.from(container.children);
        for (let i = nodes.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            container.insertBefore(nodes[j], nodes[i]);
            const tmp = nodes[i];
            nodes[i] = nodes[j];
            nodes[j] = tmp;
        }
    }

    function enableSecurity() {
        document.addEventListener('visibilitychange', handleVisibilityChange);
        window.addEventListener('blur', handleWindowBlur);
        window.addEventListener('offline', handleOffline);
        startWebcam();
    }

    function disableSecurity() {
        document.removeEventListener('visibilitychange', handleVisibilityChange);
        window.removeEventListener('blur', handleWindowBlur);
        window.removeEventListener('offline', handleOffline);
        stopWebcam();
    }

    function handleVisibilityChange() {
        if (document.hidden) {
            tabSwitchCounter += 1;
            document.getElementById('tabSwitchCount').textContent = String(tabSwitchCounter);
            addWarning('Tab hidden detected');
        }
    }

    function handleWindowBlur() {
        tabSwitchCounter += 1;
        document.getElementById('tabSwitchCount').textContent = String(tabSwitchCounter);
        addWarning('Window lost focus');
    }

    function handleOffline() {
        Swal.fire('Offline', 'Network connection lost. Auto-submitting current answers.', 'warning');
        setTimeout(() => btnSubmit.click(), 500);
    }

    function addWarning() {
        warningCounter += 1;
        document.getElementById('warningCount').textContent = String(warningCounter);
        if (warningCounter >= 3) {
            Swal.fire('Warning', 'Multiple suspicious activities detected. The exam will be submitted.', 'warning');
            setTimeout(() => btnSubmit.click(), 500);
        }
    }

    async function checkExistingResult(examId, studentId, paperId) {
        try {
            const url = `index.php?r=examination/get-results&exam_id=${encodeURIComponent(examId)}`;
            const res = await fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            const data = await res.json();
            if (!data.success || !Array.isArray(data.data)) return false;
            return data.data.some(r =>
                String(r.exam_id) === String(examId) &&
                String(r.student_id) === String(studentId) &&
                (String(r.exam_paper_id || '') === String(paperId) || !r.exam_paper_id)
            );
        } catch (e) {
            return false;
        }
    }

    async function startWebcam() {
        try {
            const video = document.getElementById('webcamPreview');
            const status = document.getElementById('webcamStatus');
            const stream = await navigator.mediaDevices.getUserMedia({
                video: true,
                audio: false
            });
            if ('srcObject' in video) video.srcObject = stream;
            else video.src = window.URL.createObjectURL(stream);
            status.textContent = 'Enabled';
            status.className = '';
            window.__webcamStream = stream;
        } catch (e) {
            const status = document.getElementById('webcamStatus');
            status.textContent = 'Denied';
            status.className = 'text-danger';
            addWarning('Webcam denied');
        }
    }

    function stopWebcam() {
        const stream = window.__webcamStream;
        if (stream) {
            stream.getTracks().forEach(t => t.stop());
            window.__webcamStream = null;
        }
        const status = document.getElementById('webcamStatus');
        status.textContent = 'Not enabled';
        status.className = 'text-muted';
    }
</script>