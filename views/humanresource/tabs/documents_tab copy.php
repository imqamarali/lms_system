<div id="documents" class="tab-pane fade in <?= $selected == 'documents' ? 'active' : '' ?>">
    <?php if (Yii::$app->session->hasFlash('success')): ?>
    <div class="alert alert-success" id="success-message">
        <button type="button" class="close" data-dismiss="alert">
            <i class="ace-icon fa fa-times"></i>
        </button>
        <?= Yii::$app->session->getFlash('success') ?>
    </div>
    <?php endif; ?>

    <?php if (Yii::$app->session->hasFlash('error')): ?>
    <div class="alert alert-danger" id="error-message">
        <?= Yii::$app->session->getFlash('error') ?>
    </div>
    <?php endif; ?>

    <form action="index.php?r=staffs/upload_documents&id=<?= htmlspecialchars($staff['staff_id']) ?>" method="post"
        enctype="multipart/form-data" onsubmit="return validateDocumentForm()">
        <?= \yii\helpers\Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->csrfToken) ?>

        <legend>Upload Documents</legend>

        <div class="row">
            <!-- Document 1 -->
            <div class="col-sm-3">
                <input type="hidden" class="form-control" name="document_1_id"
                    value="<?= isset($staff['documents'][0]['id']) ? htmlspecialchars($staff['documents'][0]['id']) : '' ?>" />
                <label>Title</label>
                <input type="text" class="form-control" name="document_1_title" id="document_1_title"
                    value="<?= isset($staff['documents'][0]['title']) ? htmlspecialchars($staff['documents'][0]['title']) : '' ?>"
                    placeholder="Enter Document Title" />
            </div>
            <div class="col-sm-3">
                <label>Document</label>
                <input type="file" class="form-control" name="document_1_file" id="document_1_file" />
                <?php if (isset($staff['documents'][0]['file'])): ?>
                <span class="help-block">Current File: <a href="<?= htmlspecialchars($staff['documents'][0]['file']) ?>"
                        target="_blank">View
                        Document</a></span>
                <?php else: ?>
                <span class="help-block">Upload a document (optional)</span>
                <?php endif; ?>
            </div>

            <!-- Document 2 -->
            <div class="col-sm-3">
                <input type="hidden" class="form-control" name="document_2_id"
                    value="<?= isset($staff['documents'][1]['id']) ? htmlspecialchars($staff['documents'][1]['id']) : '' ?>" />

                <label>Title</label>
                <input type="text" class="form-control" name="document_2_title"
                    value="<?= isset($staff['documents'][1]['title']) ? htmlspecialchars($staff['documents'][1]['title']) : '' ?>"
                    placeholder="Enter Document Title" />
            </div>
            <div class="col-sm-3">
                <label>Document</label>
                <input type="file" class="form-control" name="document_2_file" />
                <?php if (isset($staff['documents'][1]['file'])): ?>
                <span class="help-block">Current File: <a href="<?= htmlspecialchars($staff['documents'][1]['file']) ?>"
                        target="_blank">View
                        Document</a></span>
                <?php else: ?>
                <span class="help-block">Upload a document (optional)</span>
                <?php endif; ?>
            </div>
        </div>

        <div class="row">
            <input type="hidden" class="form-control" name="document_3_id"
                value="<?= isset($staff['documents'][2]['id']) ? htmlspecialchars($staff['documents'][2]['id']) : '' ?>" />

            <!-- Document 3 -->
            <div class="col-sm-3">
                <label>Title</label>
                <input type="text" class="form-control" name="document_3_title"
                    value="<?= isset($staff['documents'][2]['title']) ? htmlspecialchars($staff['documents'][2]['title']) : '' ?>"
                    placeholder="Enter Document Title" />
            </div>
            <div class="col-sm-3">
                <label>Document</label>
                <input type="file" class="form-control" name="document_3_file" />
                <?php if (isset($staff['documents'][2]['file'])): ?>
                <span class="help-block">Current File: <a href="<?= htmlspecialchars($staff['documents'][2]['file']) ?>"
                        target="_blank">View
                        Document</a></span>
                <?php else: ?>
                <span class="help-block">Upload a document (optional)</span>
                <?php endif; ?>
            </div>

            <!-- Document 4 -->
            <div class="col-sm-3">
                <input type="hidden" class="form-control" name="document_4_id"
                    value="<?= isset($staff['documents'][3]['id']) ? htmlspecialchars($staff['documents'][3]['id']) : '' ?>" />

                <label>Title</label>
                <input type="text" class="form-control" name="document_4_title"
                    value="<?= isset($staff['documents'][3]['title']) ? htmlspecialchars($staff['documents'][3]['title']) : '' ?>"
                    placeholder="Enter Document Title" />
            </div>
            <div class="col-sm-3">
                <label>Document</label>
                <input type="file" class="form-control" name="document_4_file" />
                <?php if (isset($staff['documents'][3]['file'])): ?>
                <span class="help-block">Current File: <a href="<?= htmlspecialchars($staff['documents'][3]['file']) ?>"
                        target="_blank">View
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