<div id="documents" class="tab-pane fade in <?= $selected == 'documents' ? 'active' : '' ?>">

    <form action="index.php?r=students/upload_documents&id=<?= htmlspecialchars($student['student_id']) ?>"
        method="post" enctype="multipart/form-data" onsubmit="return validateDocumentForm()">
        <?= \yii\helpers\Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->csrfToken) ?>

        <legend>Upload Documents</legend>

        <div class="row">
            <!-- Document 1 -->
            <div class="col-sm-3">
                <input type="hidden" class="form-control" name="document_1_id"
                    value="<?= isset($student['documents'][0]['id']) ? htmlspecialchars($student['documents'][0]['id']) : '' ?>" />
                <label>Title</label>
                <input type="text" class="form-control" name="document_1_title" id="document_1_title"
                    value="<?= isset($student['documents'][0]['title']) ? htmlspecialchars($student['documents'][0]['title']) : '' ?>"
                    placeholder="Enter Document Title" />
            </div>
            <div class="col-sm-3">
                <label>Document</label>
                <input type="file" class="form-control" name="document_1_file" id="document_1_file" />
                <?php if (isset($student['documents'][0]['file'])): ?>
                    <span class="help-block">Current File: <a
                            href="<?= htmlspecialchars($student['documents'][0]['file']) ?>" target="_blank">View
                            Document</a></span>
                <?php else: ?>
                    <span class="help-block">Upload a document (optional)</span>
                <?php endif; ?>
            </div>

            <!-- Document 2 -->
            <div class="col-sm-3">
                <input type="hidden" class="form-control" name="document_2_id"
                    value="<?= isset($student['documents'][1]['id']) ? htmlspecialchars($student['documents'][1]['id']) : '' ?>" />

                <label>Title</label>
                <input type="text" class="form-control" name="document_2_title"
                    value="<?= isset($student['documents'][1]['title']) ? htmlspecialchars($student['documents'][1]['title']) : '' ?>"
                    placeholder="Enter Document Title" />
            </div>
            <div class="col-sm-3">
                <label>Document</label>
                <input type="file" class="form-control" name="document_2_file" />
                <?php if (isset($student['documents'][1]['file'])): ?>
                    <span class="help-block">Current File: <a
                            href="<?= htmlspecialchars($student['documents'][1]['file']) ?>" target="_blank">View
                            Document</a></span>
                <?php else: ?>
                    <span class="help-block">Upload a document (optional)</span>
                <?php endif; ?>
            </div>
        </div>

        <div class="row">
            <input type="hidden" class="form-control" name="document_3_id"
                value="<?= isset($student['documents'][2]['id']) ? htmlspecialchars($student['documents'][2]['id']) : '' ?>" />

            <!-- Document 3 -->
            <div class="col-sm-3">
                <label>Title</label>
                <input type="text" class="form-control" name="document_3_title"
                    value="<?= isset($student['documents'][2]['title']) ? htmlspecialchars($student['documents'][2]['title']) : '' ?>"
                    placeholder="Enter Document Title" />
            </div>
            <div class="col-sm-3">
                <label>Document</label>
                <input type="file" class="form-control" name="document_3_file" />
                <?php if (isset($student['documents'][2]['file'])): ?>
                    <span class="help-block">Current File: <a
                            href="<?= htmlspecialchars($student['documents'][2]['file']) ?>" target="_blank">View
                            Document</a></span>
                <?php else: ?>
                    <span class="help-block">Upload a document (optional)</span>
                <?php endif; ?>
            </div>

            <!-- Document 4 -->
            <div class="col-sm-3">
                <input type="hidden" class="form-control" name="document_4_id"
                    value="<?= isset($student['documents'][3]['id']) ? htmlspecialchars($student['documents'][3]['id']) : '' ?>" />

                <label>Title</label>
                <input type="text" class="form-control" name="document_4_title"
                    value="<?= isset($student['documents'][3]['title']) ? htmlspecialchars($student['documents'][3]['title']) : '' ?>"
                    placeholder="Enter Document Title" />
            </div>
            <div class="col-sm-3">
                <label>Document</label>
                <input type="file" class="form-control" name="document_4_file" />
                <?php if (isset($student['documents'][3]['file'])): ?>
                    <span class="help-block">Current File: <a
                            href="<?= htmlspecialchars($student['documents'][3]['file']) ?>" target="_blank">View
                            Document</a></span>
                <?php else: ?>
                    <span class="help-block">Upload a document (optional)</span>
                <?php endif; ?>
            </div>
        </div>
        <?php if ($can['can_edit'] == 1) { ?>
            <div class="form-actions center">
                <button type="submit" class="btn btn-sm btn-success">
                    Save
                    <i class="ace-icon fa fa-check "></i>
                </button>
            </div>
        <?php } ?>
    </form>
</div>

<script>
    function validateDocumentForm() {
        let isValid = true;
        for (let i = 1; i <= 4; i++) {
            let title = document.getElementById('document_' + i + '_title').value;
            let file = document.getElementById('document_' + i + '_file').value;

            if (title && !file) {
                alert('Please upload a file for "' + title + '".');
                isValid = false;
                break;
            }
        }
        return isValid;
    }
</script>