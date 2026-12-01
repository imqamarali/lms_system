<div id="documents" class="tab-pane fade in <?= $selected == 'documents' ? 'active' : '' ?>">

    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="index.php">Staff Profile</a>
                    </li>
                    <li class="active">Documents</li>
                </ul>
                <?php if ($can['can_edit'] == 1): ?>
                    <div class="nav-search" id="nav-search">
                        <span class="input-icon">
                            <button type="button" class="btn btn-default btn-round btn-sm btn-white" id="new-document-btn">
                                New Document
                            </button>
                        </span>
                    </div>
                <?php endif; ?>
            </div>
            <div id="doc_form" style="display: none;">

                <form action="index.php?r=staffs/upload_documents&id=<?= htmlspecialchars($staff['staff_id'] ?? '') ?>"
                    method="post" enctype="multipart/form-data" onsubmit="return validateDocumentForm()">
                    <?= \yii\helpers\Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->csrfToken) ?>

                    <div class="row" style="margin: 8px;">
                        <div class="col-sm-3">
                            <input type="hidden" class="form-control" name="document_1_id" />
                            <input type="text" class="form-control" name="document_1_title" id="document_1_title"
                                placeholder="Enter Document Title" />
                        </div>
                        <div class="col-sm-3">
                            <input type="file" class="form-control" name="document_1_file" id="document_1_file" />
                        </div>

                        <?php if (!empty($staff['staff_id'])): ?>
                            <button type="submit" class="btn btn-sm btn-success">
                                Save
                                <i class="ace-icon fa fa-check "></i>
                            </button>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
            <div class="page-content">
                <div class="widget-box">
                    <?php if (!empty($staff['documents'])): ?>
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Document</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($staff['documents'] as $doc): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($doc['title']) ?></td>
                                        <td>
                                            <?php if (!empty($doc['file'])): ?>
                                                <a href="<?= Yii::getAlias('@web') . '/' . $doc['file'] ?>" target="_blank">
                                                    <?= basename($doc['file']) ?>
                                                </a>
                                            <?php else: ?>
                                                No file uploaded
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </div><!-- /.page-content -->
    </div>

</div>

<script>
    document.getElementById("new-document-btn").addEventListener("click", function() {
        const formDiv = document.getElementById("doc_form");

        if (formDiv.style.display === "none") {
            formDiv.style.display = "block";
            document.getElementById("document_1_id").value = '';
            document.getElementById("document_1_title").value = '';
            document.getElementById("document_1_file").value = '';
        } else {
            formDiv.style.display = "none";
        }
    });

    function validateDocumentForm() {
        const title = document.getElementById('document_1_title').value.trim();
        const file = document.getElementById('document_1_file').value.trim();

        if (title && !file) {
            alert('Please upload a file for "' + title + '".');
            return false;
        }

        return true;
    }
</script>