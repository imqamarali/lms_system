<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
/* Windows Explorer Style - Enhanced */
.explorer-container {
    background: linear-gradient(to bottom, #fafafa 0%, #ffffff 100%);
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
}

.explorer-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
    gap: 15px;
    padding: 20px;
    background: #fff;
    min-height: 300px;
    width: 100%;
    height: auto;
    box-sizing: border-box;
}

.explorer-item {
    background: #ffffff;
    border: 2px solid transparent;
    border-radius: 8px;
    padding: 12px 8px;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    /* box-shadow: 0 2px 4px rgba(0, 0, 0, 0.08); */
}

.explorer-item:hover {
    transform: translateY(-4px);
    /* box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        border-color: #0078d7; */
}

.explorer-item.selected {
    background: linear-gradient(135deg, #cce8ff 0%, #e5f3ff 100%);
    border-color: #0078d7;
    box-shadow: 0 4px 12px rgba(0, 120, 215, 0.3);
    transform: translateY(-2px);
}

/* Icon Container */
.icon-container {
    width: 64px;
    height: 64px;
    margin: 0 auto 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
}

/* Folder Icons */
.folder-icon {
    font-size: 56px;
}

/* Document Icons/Previews */
.document-preview {
    width: 64px;
    height: 64px;
    border-radius: 2px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    position: relative;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

/* Image Preview */
.image-preview {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 2px;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.15);
}

/* File Type Previews */
.pdf-icon {
    background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
}

.doc-icon {
    background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
}

.xls-icon {
    background: linear-gradient(135deg, #27ae60 0%, #229954 100%);
}

.ppt-icon {
    background: linear-gradient(135deg, #e67e22 0%, #d35400 100%);
}

.zip-icon {
    background: linear-gradient(135deg, #f39c12 0%, #e67e00 100%);
}

.video-icon {
    background: linear-gradient(135deg, #9b59b6 0%, #8e44ad 100%);
}

.txt-icon {
    background: linear-gradient(135deg, #95a5a6 0%, #7f8c8d 100%);
}

.file-icon-large {
    font-size: 32px;
    color: white;
    margin-bottom: 2px;
}

.file-ext-text {
    font-size: 9px;
    color: rgba(255, 255, 255, 0.9);
    font-weight: 700;
    text-transform: uppercase;
}

/* Item Name */
.item-name {
    font-size: 11px;
    color: #000;
    word-wrap: break-word;
    max-height: 32px;
    overflow: hidden;
    line-height: 14px;
    padding: 0 2px;
}

/* Context Actions */
.item-actions {
    position: absolute;
    top: 2px;
    right: 2px;
    display: none;
    background: rgba(255, 255, 255, 0.95);
    border-radius: 2px;
    padding: 1px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
    z-index: 10;
}

.explorer-item.selected .item-actions,
.explorer-item:hover .item-actions {
    display: flex;
    gap: 2px;
}

.item-actions .btn {
    padding: 3px 6px;
    font-size: 10px;
    line-height: 1;
}

/* Selection info */
.selection-info {
    padding: 8px 15px;
    /* background: #f0f8ff; */
    border-bottom: 1px solid #cce8ff;
    display: none;
    align-items: center;
    justify-content: space-between;
}

.selection-info.active {
    display: flex;
}

.selection-info .info-text {
    font-size: 12px;
    color: #0078d7;
}

.selection-info .btn-clear {
    font-size: 11px;
    padding: 2px 8px;
}

/* Modal Styles - Enhanced */
.file-upload-area {
    border: 2px dashed #ccc;
    border-radius: 12px;
    padding: 40px 30px;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    background: linear-gradient(to bottom, #fafafa 0%, #ffffff 100%);
    position: relative;
    overflow: hidden;
}

.file-upload-area::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transition: left 0.5s;
}

.file-upload-area:hover::before {
    left: 100%;
}

.file-upload-area:hover {
    border-color: #0078d7;
    background: linear-gradient(to bottom, #e5f3ff 0%, #f0f8ff 100%);
    transform: scale(1.02);
    box-shadow: 0 4px 12px rgba(0, 120, 215, 0.2);
}

.file-upload-area.dragover {
    border-color: #0078d7;
    background: linear-gradient(135deg, #e5f3ff 0%, #cce8ff 100%);
    transform: scale(1.05);
    box-shadow: 0 8px 20px rgba(0, 120, 215, 0.3);
}

/* Enhanced form controls */
.form-group label {
    font-weight: 600;
    color: #333;
    margin-bottom: 6px;
    display: block;
}

.form-group label i {
    margin-right: 6px;
    color: #0078d7;
}

.form-control {
    border-radius: 6px;
    border: 1px solid #ddd;
    transition: all 0.3s;
}

.form-control:focus {
    border-color: #0078d7;
    box-shadow: 0 0 0 3px rgba(0, 120, 215, 0.1);
    outline: none;
}

/* Role-based fields styling */
#swal_role_based_fields,
#swal_doc_role_based_fields {
    background: linear-gradient(135deg, #f0f8ff 0%, #e5f3ff 100%);
    padding: 15px;
    border-radius: 8px;
    border: 1px solid #cce8ff;
    margin: 10px 0;
    transition: all 0.3s ease;
}

#swal_role_based_fields select,
#swal_doc_role_based_fields select {
    background: white;
}

/* Badge styling */
.badge {
    display: inline-block;
    padding: 2px 6px;
    border-radius: 4px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Enhanced icon container */
.icon-container {
    transition: transform 0.3s ease;
}

.explorer-item:hover .icon-container {
    transform: scale(1.1);
}
</style>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Home</a>
                </li>
                <?php if (isset($currentFolder) && $currentFolder): ?>
                <li><a href="?r=documentation/index">Documentation</a></li>
                <li class="active"><?= htmlspecialchars($currentFolder['folder_name']) ?></li>
                <?php else: ?>
                <li class="active">Documentation Management</li>
                <?php endif; ?>
            </ul>
        </div>

        <div class="page-content">
            <!-- Statistics Row - CRM Dashboard Style -->
            <?php if (isset($stats)): ?>
            <div class="row">
                <div class="col-sm-6 col-md-3">
                    <div class="widget-box">
                        <div class="widget-header">
                            <h4 class="widget-title lighter smaller">
                                <i class="ace-icon fa fa-folder blue"></i>
                                Total Folders
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main">
                                <div class="infobox infobox-blue">
                                    <div class="infobox-icon">
                                        <i class="ace-icon fa fa-folder"></i>
                                    </div>
                                    <div class="infobox-data">
                                        <span class="infobox-data-number"><?= $stats['total_folders'] ?? 0 ?></span>
                                        <div class="infobox-content">Folders created</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-md-3">
                    <div class="widget-box">
                        <div class="widget-header">
                            <h4 class="widget-title lighter smaller">
                                <i class="ace-icon fa fa-file-text green"></i>
                                Total Documents
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main">
                                <div class="infobox infobox-green">
                                    <div class="infobox-icon">
                                        <i class="ace-icon fa fa-file-text"></i>
                                    </div>
                                    <div class="infobox-data">
                                        <span class="infobox-data-number"><?= $stats['total'] ?></span>
                                        <div class="infobox-content">
                                            <span class="green">+<?= $stats['this_month'] ?> this month</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-md-3">
                    <div class="widget-box">
                        <div class="widget-header">
                            <h4 class="widget-title lighter smaller">
                                <i class="ace-icon fa fa-database orange"></i>
                                Storage Used
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main">
                                <div class="infobox infobox-orange">
                                    <div class="infobox-icon">
                                        <i class="ace-icon fa fa-database"></i>
                                    </div>
                                    <div class="infobox-data">
                                        <span class="infobox-data-number"
                                            style="font-size: 24px;"><?= $stats['total_size'] ?></span>
                                        <div class="infobox-content">Total storage</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-md-3">
                    <div class="widget-box">
                        <div class="widget-header">
                            <h4 class="widget-title lighter smaller">
                                <i class="ace-icon fa fa-tags red"></i>
                                File Types
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main">
                                <div class="infobox infobox-red">
                                    <div class="infobox-icon">
                                        <i class="ace-icon fa fa-tags"></i>
                                    </div>
                                    <div class="infobox-data">
                                        <span class="infobox-data-number"><?= count($stats['by_type']) ?></span>
                                        <div class="infobox-content">Different types</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Main Content Row -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="widget-box">
                        <div class="widget-header">
                            <h4 class="widget-title">
                                <?php if (isset($currentFolder) && $currentFolder): ?>
                                <i class="ace-icon fa fa-folder-open"></i>
                                <?= htmlspecialchars($currentFolder['folder_name']) ?>
                                <?php else: ?>
                                <i class="ace-icon fa fa-folder"></i> Documents Library
                                <?php endif; ?>
                            </h4>
                            <div class="widget-toolbar" style="padding: 0px 8px">
                                <?php if (isset($currentFolder) && $currentFolder): ?>
                                <a href="?r=documentation/index" class="btn btn-xs btn-info"
                                    style="margin-right: 4px; padding: 4px 8px;">
                                    <i class="ace-icon fa fa-arrow-left"></i> Back
                                </a>
                                <?php endif; ?>

                                <?php if ($can['can_add'] == 1): ?>
                                <button type="button" class="btn btn-xs btn-primary" onclick="openFolderModal()"
                                    style="margin-right: 4px; padding: 4px 8px;">
                                    <i class="ace-icon fa fa-folder-o"></i>
                                    <?= isset($currentFolder) && $currentFolder ? 'New Sub-Folder' : 'New Folder' ?>
                                </button>
                                <button type="button" class="btn btn-xs btn-success" onclick="openDocumentModal()"
                                    style="padding: 4px 8px;">
                                    <i class="ace-icon fa fa-upload"></i> Upload
                                </button>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="widget-body">
                            <div class="widget-main no-padding">
                                <!-- Selection Info Bar -->
                                <div class="selection-info" id="selectionInfo">
                                    <div class="info-text">
                                        <i class="fa fa-check-circle"></i> <span id="selectionText">1 item
                                            selected</span>
                                    </div>
                                    <button class="btn btn-xs btn-default btn-clear" onclick="clearSelection()">
                                        <i class="fa fa-times"></i> Clear Selection
                                    </button>
                                </div>

                                <div class="explorer-container">
                                    <div class="explorer-grid">
                                        <!-- Folders -->
                                        <?php if (!empty($folders)): ?>
                                        <?php foreach ($folders as $folder): ?>
                                        <div class="explorer-item folder-item" data-type="folder"
                                            data-id="<?= $folder['id'] ?>"
                                            data-name="<?= htmlspecialchars($folder['folder_name'], ENT_QUOTES) ?>"
                                            data-description="<?= htmlspecialchars($folder['description'] ?? '', ENT_QUOTES) ?>"
                                            data-color="<?= htmlspecialchars($folder['color'] ?? '#FDB900', ENT_QUOTES) ?>"
                                            data-icon="<?= htmlspecialchars($folder['icon'] ?? 'fa-folder', ENT_QUOTES) ?>"
                                            data-url="?r=documentation/index&folder_id=<?= $folder['id'] ?>">
                                            <div class="item-actions">
                                                <?php if ($can['can_edit'] == 1): ?>
                                                <a href="javascript:void(0)"
                                                    onclick="event.stopPropagation(); editFolderFromItem(this)"
                                                    class="btn btn-xs btn-warning" title="Edit">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                                <?php endif; ?>
                                                <?php if ($can['can_delete'] == 1): ?>
                                                <a href="javascript:void(0)"
                                                    onclick="event.stopPropagation(); deleteFolderFromItem(this)"
                                                    class="btn btn-xs btn-danger" title="Delete">
                                                    <i class="fa fa-trash"></i>
                                                </a>
                                                <?php endif; ?>
                                            </div>
                                            <div class="icon-container">
                                                <i class="fa <?= htmlspecialchars($folder['icon'] ?? 'fa-folder') ?> folder-icon"
                                                    style="color: <?= htmlspecialchars($folder['color'] ?? '#FDB900') ?>"></i>
                                            </div>
                                            <div class="item-name">
                                                <?= htmlspecialchars($folder['folder_name']) ?>
                                                <?php if (isset($folder['document_type']) && $folder['document_type'] === 'role_based'): ?>
                                                <span class="badge badge-info"
                                                    style="font-size: 8px; margin-left: 4px; background: #0078d7;">
                                                    <i class="fa fa-user"></i> Role-Based
                                                </span>
                                                <?php endif; ?>
                                            </div>
                                            <div style="font-size: 10px; color: #999; margin-top: 2px;">
                                                <?= (int)($folder['doc_count'] ?? 0) ?> items
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                        <?php endif; ?>

                                        <!-- Documents -->
                                        <?php if (!empty($documents)): ?>
                                        <?php foreach ($documents as $document): ?>
                                        <?php
                                                $ext = strtolower($document['file_type'] ?? '');
                                                $filePath = Yii::$app->request->baseUrl . '/school_documentation/' . $document['file'];
                                                ?>
                                        <div class="explorer-item document-item" data-type="document"
                                            data-id="<?= $document['id'] ?>"
                                            data-title="<?= htmlspecialchars($document['title'], ENT_QUOTES) ?>"
                                            data-url="<?= $filePath ?>">
                                            <div class="item-actions">
                                                <a href="javascript:void(0)"
                                                    onclick="event.stopPropagation(); window.open('<?= $filePath ?>', '_blank')"
                                                    class="btn btn-xs btn-info" title="View">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                                <a href="?r=documentation/download&id=<?= $document['id'] ?>"
                                                    onclick="event.stopPropagation();" class="btn btn-xs btn-success"
                                                    title="Download">
                                                    <i class="fa fa-download"></i>
                                                </a>
                                                <?php if ($can['can_delete'] == 1): ?>
                                                <a href="javascript:void(0)"
                                                    onclick="event.stopPropagation(); deleteDocumentFromItem(this)"
                                                    class="btn btn-xs btn-danger" title="Delete">
                                                    <i class="fa fa-trash"></i>
                                                </a>
                                                <?php endif; ?>
                                            </div>

                                            <div class="icon-container">
                                                <?php if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])): ?>
                                                <!-- Image Thumbnail -->
                                                <img src="<?= $filePath ?>" class="image-preview"
                                                    alt="<?= htmlspecialchars($document['title']) ?>"
                                                    onerror="this.style.display='none'; this.parentElement.innerHTML='<div class=\'document-preview\'><i class=\'fa fa-file-image-o\' style=\'font-size:40px;color:#9b59b6\'></i></div>'">

                                                <?php elseif ($ext == 'pdf'): ?>
                                                <!-- PDF Preview -->
                                                <div class="document-preview pdf-icon">
                                                    <i class="fa fa-file-pdf-o file-icon-large"></i>
                                                    <span class="file-ext-text">PDF</span>
                                                </div>

                                                <?php elseif (in_array($ext, ['doc', 'docx'])): ?>
                                                <!-- Word Preview -->
                                                <div class="document-preview doc-icon">
                                                    <i class="fa fa-file-word-o file-icon-large"></i>
                                                    <span class="file-ext-text">DOC</span>
                                                </div>

                                                <?php elseif (in_array($ext, ['xls', 'xlsx'])): ?>
                                                <!-- Excel Preview -->
                                                <div class="document-preview xls-icon">
                                                    <i class="fa fa-file-excel-o file-icon-large"></i>
                                                    <span class="file-ext-text">XLS</span>
                                                </div>

                                                <?php elseif (in_array($ext, ['ppt', 'pptx'])): ?>
                                                <!-- PowerPoint Preview -->
                                                <div class="document-preview ppt-icon">
                                                    <i class="fa fa-file-powerpoint-o file-icon-large"></i>
                                                    <span class="file-ext-text">PPT</span>
                                                </div>

                                                <?php elseif (in_array($ext, ['zip', 'rar'])): ?>
                                                <!-- Archive Preview -->
                                                <div class="document-preview zip-icon">
                                                    <i class="fa fa-file-archive-o file-icon-large"></i>
                                                    <span class="file-ext-text"><?= strtoupper($ext) ?></span>
                                                </div>

                                                <?php elseif (in_array($ext, ['mp4', 'avi', 'mov'])): ?>
                                                <!-- Video Preview -->
                                                <div class="document-preview video-icon">
                                                    <i class="fa fa-file-video-o file-icon-large"></i>
                                                    <span class="file-ext-text">VIDEO</span>
                                                </div>

                                                <?php elseif ($ext == 'txt'): ?>
                                                <!-- Text Preview -->
                                                <div class="document-preview txt-icon">
                                                    <i class="fa fa-file-text-o file-icon-large"></i>
                                                    <span class="file-ext-text">TXT</span>
                                                </div>

                                                <?php else: ?>
                                                <!-- Default File Icon -->
                                                <div class="document-preview" style="background: #95a5a6;">
                                                    <i class="fa fa-file-o file-icon-large"></i>
                                                    <span class="file-ext-text"><?= strtoupper($ext) ?></span>
                                                </div>
                                                <?php endif; ?>
                                            </div>

                                            <div class="item-name" title="<?= htmlspecialchars($document['title']) ?>">
                                                <?= htmlspecialchars($document['title']) ?>
                                                <?php if (isset($document['document_type']) && $document['document_type'] === 'role_based'): ?>
                                                <span class="badge badge-info"
                                                    style="font-size: 8px; margin-left: 4px; background: #0078d7; display: block; margin-top: 2px;">
                                                    <i class="fa fa-user"></i> Role-Based
                                                </span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                        <?php else: ?>
                                        <?php if (empty($folders) || (isset($currentFolder) && $currentFolder)): ?>
                                        <div style="grid-column: 1 / -1; padding: 60px; text-align: center;">
                                            <i class="ace-icon fa fa-folder-open-o fa-5x" style="color: #ddd;"></i>
                                            <p style="margin-top: 20px; color: #999; font-size: 16px;">
                                                <?php if (isset($currentFolder) && $currentFolder): ?>
                                                This folder is empty. Upload your first document!
                                                <?php else: ?>
                                                No folders or documents found. Create a folder or upload a document to
                                                get started!
                                                <?php endif; ?>
                                            </p>
                                        </div>
                                        <?php endif; ?>
                                        <?php endif; ?>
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

<script src="assets/js/jquery-2.1.4.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/ace-elements.min.js"></script>
<script src="assets/js/ace.min.js"></script>

<script type="text/javascript">
const docCsrfToken = '<?= Yii::$app->request->csrfToken ?>';
const docBaseUrl = '<?= Yii::$app->request->baseUrl ?>';
const currentFolderId = <?= isset($currentFolder) && $currentFolder ? $currentFolder['id'] : 'null' ?>;

// Selection state
let selectedItem = null;
let clickTimeout = null;
const DOUBLE_CLICK_DELAY = 300; // milliseconds

// Initialize item click handlers on page load
$(document).ready(function() {
    initializeItemClickHandlers();
});

// Initialize click handlers for all explorer items
function initializeItemClickHandlers() {
    $('.explorer-item').each(function() {
        const $item = $(this);

        $item.on('click', function(e) {
            // Ignore if clicking on action buttons
            if ($(e.target).closest('.item-actions').length > 0) {
                return;
            }

            // Clear any existing timeout
            if (clickTimeout) {
                clearTimeout(clickTimeout);
                clickTimeout = null;
                // Double click detected
                handleDoubleClick($item);
            } else {
                // Wait to see if it's a double click
                clickTimeout = setTimeout(function() {
                    handleSingleClick($item);
                    clickTimeout = null;
                }, DOUBLE_CLICK_DELAY);
            }
        });
    });

    // Click outside to deselect
    $('.explorer-grid').on('click', function(e) {
        if ($(e.target).hasClass('explorer-grid')) {
            clearSelection();
        }
    });
}

// Handle single click - select item
function handleSingleClick($item) {
    // Clear previous selection
    $('.explorer-item').removeClass('selected');

    // Select this item
    $item.addClass('selected');
    selectedItem = $item;

    // Show selection info
    updateSelectionInfo($item);
}

// Handle double click - open item
function handleDoubleClick($item) {
    const type = $item.data('type');
    const url = $item.data('url');

    if (type === 'folder') {
        // Navigate to folder
        window.location.href = url;
    } else if (type === 'document') {
        // Open document in new tab
        window.open(url, '_blank');
    }
}

// Update selection info bar
function updateSelectionInfo($item) {
    const type = $item.data('type');
    const name = type === 'folder' ? $item.data('name') : $item.data('title');

    $('#selectionText').html('<strong>' + name + '</strong> selected');
    $('#selectionInfo').addClass('active');
}

// Clear selection
function clearSelection() {
    $('.explorer-item').removeClass('selected');
    selectedItem = null;
    $('#selectionInfo').removeClass('active');
}

// Helper function to get item data from button
function getItemData(button) {
    return $(button).closest('.explorer-item');
}

// Edit folder from item
function editFolderFromItem(button) {
    const $item = getItemData(button);
    const id = $item.data('id');
    const name = $item.data('name');
    const description = $item.data('description');
    const color = $item.data('color');
    const icon = $item.data('icon');

    editFolder(id, name, description, color, icon);
}

// Delete folder from item
function deleteFolderFromItem(button) {
    const $item = getItemData(button);
    const id = $item.data('id');
    const name = $item.data('name');

    deleteFolder(id, name);
}

// Delete document from item
function deleteDocumentFromItem(button) {
    const $item = getItemData(button);
    const id = $item.data('id');
    const title = $item.data('title');

    deleteDocument(id, title);
}

// Open Folder Modal
function openFolderModal() {
    Swal.fire({
        title: '<i class="fa fa-folder-o"></i> Create New Folder',
        html: `
                <div style="text-align: left;">
                    <div class="form-group">
                        <label><i class="fa fa-tag"></i> Document Type *</label>
                        <select class="form-control" id="swal_folder_document_type" data-placeholder="Select Document Type" style="width: 100%;" onchange="handleFolderTypeChange()">
                            <option value="general">📂 General File</option>
                            <option value="role_based">👤 Role Based</option>
                        </select>
                    </div>
                    <div class="form-group" id="swal_folder_visibility_group">
                        <label><i class="fa fa-eye"></i> Visibility *</label>
                        <div style="margin-top: 8px;">
                            <label class="radio-inline" style="margin-right: 20px;">
                                <input type="radio" name="swal_folder_visibility" id="swal_folder_visibility_public" value="public" checked>
                                <i class="fa fa-globe"></i> <span id="swal_folder_visibility_public_label">Public - Visible to all users</span>
                            </label>
                            <label class="radio-inline">
                                <input type="radio" name="swal_folder_visibility" id="swal_folder_visibility_private" value="private">
                                <i class="fa fa-lock"></i> <span id="swal_folder_visibility_private_label">Private - Visible only to you</span>
                            </label>
                        </div>
                    </div>
                    <div class="form-group" id="swal_folder_name_group">
                        <label>Folder Name *</label>
                        <input type="text" class="form-control" id="swal_folder_name" placeholder="Enter folder name">
                    </div>
                    <div id="swal_role_based_fields" style="display: none;">
                        <div class="form-group">
                            <label><i class="fa fa-users"></i> Select Role *</label>
                            <select class="form-control" id="swal_folder_role_id" data-placeholder="-- Select Role --" style="width: 100%;" onchange="loadUsersForFolder(this.value)">
                                <option value="">-- Select Role --</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label><i class="fa fa-user"></i> Select User *</label>
                            <select class="form-control" id="swal_folder_user_id" data-placeholder="-- Select Role First --" style="width: 100%;">
                                <option value="">-- Select Role First --</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea class="form-control" id="swal_folder_description" rows="2" placeholder="Optional description"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label>Color</label>
                                <input type="color" class="form-control" id="swal_folder_color" value="#FDB900">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label>Icon</label>
                                <select class="form-control" id="swal_folder_icon">
                                    <option value="fa-folder">📁 Folder</option>
                                    <option value="fa-briefcase">💼 Briefcase</option>
                                    <option value="fa-book">📚 Book</option>
                                    <option value="fa-archive">📦 Archive</option>
                                    <option value="fa-database">💾 Database</option>
                                    <option value="fa-file-text">📄 Documents</option>
                                    <option value="fa-image">🖼️ Images</option>
                                    <option value="fa-video-camera">🎥 Videos</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            `,
        showCancelButton: true,
        confirmButtonText: '<i class="fa fa-save"></i> Create',
        cancelButtonText: 'Cancel',
        width: '650px',
        customClass: {
            confirmButton: 'btn btn-primary',
            cancelButton: 'btn btn-default'
        },
        buttonsStyling: false,
        didOpen: () => {
            loadRolesForFolder();
            // Initialize chosen-select for all dropdowns
            setTimeout(() => {
                $('#swal_folder_document_type').chosen({
                    width: '100%',
                    search_contains: false,
                    allow_single_deselect: false
                });
                $('#swal_folder_role_id').chosen({
                    width: '100%',
                    search_contains: true,
                    allow_single_deselect: true
                });
                // Don't initialize user dropdown here - it will be initialized after roles are loaded
                $('#swal_folder_icon').chosen({
                    width: '100%',
                    search_contains: true,
                    allow_single_deselect: false
                });
            }, 100);
        },
        preConfirm: () => {
            const documentType = document.getElementById('swal_folder_document_type').value;
            const folderName = document.getElementById('swal_folder_name').value.trim();
            const roleId = document.getElementById('swal_folder_role_id').value;
            const userId = document.getElementById('swal_folder_user_id').value;

            if (documentType === 'role_based') {
                if (!roleId) {
                    Swal.showValidationMessage('Please select a role');
                    return false;
                }
                if (!userId) {
                    Swal.showValidationMessage('Please select a user');
                    return false;
                }
            } else {
                if (!folderName) {
                    Swal.showValidationMessage('Please enter a folder name');
                    return false;
                }
            }

            // Get visibility from single radio button group
            const visibilityRadio = document.querySelector('input[name="swal_folder_visibility"]:checked');
            const visibility = visibilityRadio ? visibilityRadio.value : 'public';

            return {
                document_type: documentType,
                folder_name: folderName,
                role_id: roleId || null,
                user_id: userId || null,
                parent_id: currentFolderId || null,
                visibility: visibility,
                description: document.getElementById('swal_folder_description').value.trim(),
                color: document.getElementById('swal_folder_color').value,
                icon: document.getElementById('swal_folder_icon').value
            };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            createFolder(result.value);
        }
    });
}

// Edit Folder Modal
function editFolder(id, name, description, color, icon) {
    Swal.fire({
        title: '<i class="fa fa-edit"></i> Edit Folder',
        html: `
                <div style="text-align: left;">
                    <div class="form-group">
                        <label>Folder Name *</label>
                        <input type="text" class="form-control" id="swal_folder_name" placeholder="Enter folder name" value="${name}">
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea class="form-control" id="swal_folder_description" rows="2" placeholder="Optional description">${description}</textarea>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label>Color</label>
                                <input type="color" class="form-control" id="swal_folder_color" value="${color}">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label>Icon</label>
                                <select class="form-control" id="swal_folder_icon">
                                    <option value="fa-folder" ${icon === 'fa-folder' ? 'selected' : ''}>📁 Folder</option>
                                    <option value="fa-briefcase" ${icon === 'fa-briefcase' ? 'selected' : ''}>💼 Briefcase</option>
                                    <option value="fa-book" ${icon === 'fa-book' ? 'selected' : ''}>📚 Book</option>
                                    <option value="fa-archive" ${icon === 'fa-archive' ? 'selected' : ''}>📦 Archive</option>
                                    <option value="fa-database" ${icon === 'fa-database' ? 'selected' : ''}>💾 Database</option>
                                    <option value="fa-file-text" ${icon === 'fa-file-text' ? 'selected' : ''}>📄 Documents</option>
                                    <option value="fa-image" ${icon === 'fa-image' ? 'selected' : ''}>🖼️ Images</option>
                                    <option value="fa-video-camera" ${icon === 'fa-video-camera' ? 'selected' : ''}>🎥 Videos</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            `,
        showCancelButton: true,
        confirmButtonText: '<i class="fa fa-save"></i> Update',
        cancelButtonText: 'Cancel',
        width: '600px',
        customClass: {
            confirmButton: 'btn btn-warning',
            cancelButton: 'btn btn-default'
        },
        buttonsStyling: false,
        preConfirm: () => {
            const folderName = document.getElementById('swal_folder_name').value.trim();
            if (!folderName) {
                Swal.showValidationMessage('Please enter a folder name');
                return false;
            }
            return {
                id: id,
                folder_name: folderName,
                description: document.getElementById('swal_folder_description').value.trim(),
                color: document.getElementById('swal_folder_color').value,
                icon: document.getElementById('swal_folder_icon').value
            };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            updateFolder(result.value);
        }
    });
}

// Open Document Modal
function openDocumentModal() {
    Swal.fire({
        title: '<i class="fa fa-upload"></i> Upload Document',
        html: `
                <div style="text-align: left;">
                    <div class="form-group">
                        <label><i class="fa fa-tag"></i> Document Type *</label>
                        <select class="form-control chosen-select" id="swal_doc_document_type" data-placeholder="Select Document Type" style="width: 100%;" onchange="handleDocumentTypeChange()">
                            <option value="general">📂 General File</option>
                            <option value="role_based">👤 Role Based</option>
                        </select>
                    </div>
                    <div id="swal_doc_role_based_fields" style="display: none;">
                        <div class="form-group">
                            <label><i class="fa fa-users"></i> Select Role *</label>
                            <select class="form-control chosen-select" id="swal_doc_role_id" data-placeholder="-- Select Role --" style="width: 100%;" onchange="loadUsersForDocument(this.value)">
                                <option value="">-- Select Role --</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label><i class="fa fa-user"></i> Select User *</label>
                            <select class="form-control chosen-select" id="swal_doc_user_id" data-placeholder="-- Select Role First --" style="width: 100%;">
                                <option value="">-- Select Role First --</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label><i class="fa fa-eye"></i> Visibility *</label>
                            <select class="form-control chosen-select" id="swal_doc_visibility" data-placeholder="Select Visibility" style="width: 100%;">
                                <option value="public">🌐 Public - Visible to all users in this role</option>
                                <option value="private">🔒 Private - Visible only to selected user</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group" id="swal_doc_visibility_group">
                        <label><i class="fa fa-eye"></i> Visibility *</label>
                        <div style="margin-top: 8px;">
                            <label class="radio-inline" style="margin-right: 20px;">
                                <input type="radio" name="swal_doc_visibility" id="swal_doc_visibility_public" value="public" checked>
                                <i class="fa fa-globe"></i> Public - Visible to all users
                            </label>
                            <label class="radio-inline">
                                <input type="radio" name="swal_doc_visibility" id="swal_doc_visibility_private" value="private">
                                <i class="fa fa-lock"></i> Private - Visible only to you
                            </label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Document Title *</label>
                        <input type="text" class="form-control" id="swal_doc_title" placeholder="Enter document title">
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea class="form-control" id="swal_doc_description" rows="2" placeholder="Optional description"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Select File *</label>
                        <div class="file-upload-area" id="dropZone" onclick="document.getElementById('swal_file_input').click()">
                            <i class="fa fa-cloud-upload" style="font-size: 48px; color: #0078d7; margin-bottom: 10px;"></i>
                            <p><strong>Click to browse</strong> or drag and drop file here</p>
                            <p style="font-size: 11px; color: #999; margin-top: 8px;">
                                PDF, DOC, XLS, PPT, Images, Videos, Archives • Max: 50MB
                            </p>
                        </div>
                        <input type="file" id="swal_file_input" style="display: none;" onchange="updateSwalFileName(this)">
                        <div id="swal_file_name" style="margin-top: 10px; font-size: 12px;"></div>
                    </div>
                </div>
            `,
        showCancelButton: true,
        confirmButtonText: '<i class="fa fa-upload"></i> Upload',
        cancelButtonText: 'Cancel',
        width: '700px',
        customClass: {
            confirmButton: 'btn btn-success',
            cancelButton: 'btn btn-default'
        },
        buttonsStyling: false,
        didOpen: () => {
            setupDragDrop();
            loadRolesForDocument();
            // Initialize chosen-select for all dropdowns
            setTimeout(() => {
                $('#swal_doc_document_type').chosen({
                    width: '100%',
                    search_contains: false,
                    allow_single_deselect: false
                });
                $('#swal_doc_role_id').chosen({
                    width: '100%',
                    search_contains: true,
                    allow_single_deselect: true
                });
                $('#swal_doc_user_id').chosen({
                    width: '100%',
                    search_contains: true,
                    allow_single_deselect: true
                });
                $('#swal_doc_visibility').chosen({
                    width: '100%',
                    search_contains: false,
                    allow_single_deselect: false
                });
            }, 100);
        },
        preConfirm: () => {
            const documentType = document.getElementById('swal_doc_document_type').value;
            const title = document.getElementById('swal_doc_title').value.trim();
            const fileInput = document.getElementById('swal_file_input');
            const file = fileInput.files[0];
            const roleId = document.getElementById('swal_doc_role_id').value;
            const userId = document.getElementById('swal_doc_user_id').value;

            if (!title) {
                Swal.showValidationMessage('Please enter a document title');
                return false;
            }
            if (!file) {
                Swal.showValidationMessage('Please select a file to upload');
                return false;
            }
            if (file.size > 52428800) {
                Swal.showValidationMessage('File size exceeds 50MB limit');
                return false;
            }
            if (documentType === 'role_based') {
                if (!roleId) {
                    Swal.showValidationMessage('Please select a role');
                    return false;
                }
                if (!userId) {
                    Swal.showValidationMessage('Please select a user');
                    return false;
                }
            }

            return {
                document_type: documentType,
                title: title,
                description: document.getElementById('swal_doc_description').value.trim(),
                role_id: roleId || null,
                user_id: userId || null,
                visibility: documentType === 'role_based' ? document.getElementById('swal_doc_visibility')
                    .value : 'public',
                file: file
            };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            uploadDocument(result.value);
        }
    });
}

// Setup Drag and Drop
function setupDragDrop() {
    const dropZone = document.getElementById('dropZone');
    if (!dropZone) return;

    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, preventDefaults, false);
    });

    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }

    ['dragenter', 'dragover'].forEach(eventName => {
        dropZone.addEventListener(eventName, () => {
            dropZone.classList.add('dragover');
        }, false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, () => {
            dropZone.classList.remove('dragover');
        }, false);
    });

    dropZone.addEventListener('drop', (e) => {
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            document.getElementById('swal_file_input').files = files;
            updateSwalFileName(document.getElementById('swal_file_input'));
        }
    }, false);
}

// Handle document type change
function handleDocumentTypeChange() {
    const documentType = document.getElementById('swal_doc_document_type').value;
    const roleBasedFields = document.getElementById('swal_doc_role_based_fields');

    if (documentType === 'role_based') {
        roleBasedFields.style.display = 'block';
    } else {
        roleBasedFields.style.display = 'none';
        document.getElementById('swal_doc_role_id').value = '';
        document.getElementById('swal_doc_user_id').value = '';
        document.getElementById('swal_doc_user_id').innerHTML = '<option value="">-- Select Role First --</option>';
    }
}

// Load roles for document upload
function loadRolesForDocument() {
    $.ajax({
        url: 'index.php?r=documentation/get-roles',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success && response.roles) {
                const roleSelect = $('#swal_doc_role_id');
                roleSelect.html('<option value="">-- Select Role --</option>');
                response.roles.forEach(function(role) {
                    roleSelect.append($('<option></option>').attr('value', role.id).text(role
                        .name));
                });
                // Update chosen-select
                if (roleSelect.hasClass('chosen-select')) {
                    roleSelect.trigger('chosen:updated');
                }
            }
        },
        error: function() {
            console.error('Failed to load roles');
        }
    });
}

// Load users for selected role in document upload
function loadUsersForDocument(roleId) {
    const userSelect = $('#swal_doc_user_id');

    // Destroy chosen-select if it exists before updating
    if (userSelect.hasClass('chosen-select') && userSelect.next('.chosen-container').length) {
        userSelect.chosen('destroy');
    }

    userSelect.html('<option value="">Loading...</option>');

    if (!roleId) {
        userSelect.html('<option value="">-- Select Role First --</option>');
        // Destroy and re-initialize chosen-select
        if (userSelect.hasClass('chosen-select')) {
            if (userSelect.next('.chosen-container').length) {
                userSelect.chosen('destroy');
            }
            userSelect.chosen({
                width: '100%',
                search_contains: true,
                allow_single_deselect: true
            });
        }
        return;
    }

    $.ajax({
        url: 'index.php?r=documentation/get-users-by-role',
        type: 'GET',
        data: {
            role_id: roleId
        },
        dataType: 'json',
        success: function(response) {
            if (response.success && response.users) {
                userSelect.html('<option value="">-- Select User --</option>');
                response.users.forEach(function(user) {
                    userSelect.append($('<option></option>').attr('value', user.id).text(user
                        .full_name));
                });
            } else {
                userSelect.html('<option value="">No users found</option>');
            }
            // Destroy and re-initialize chosen-select
            if (userSelect.hasClass('chosen-select')) {
                if (userSelect.next('.chosen-container').length) {
                    userSelect.chosen('destroy');
                }
                userSelect.chosen({
                    width: '100%',
                    search_contains: true,
                    allow_single_deselect: true
                });
            }
        },
        error: function() {
            userSelect.html('<option value="">Error loading users</option>');
            // Destroy and re-initialize chosen-select
            if (userSelect.hasClass('chosen-select')) {
                if (userSelect.next('.chosen-container').length) {
                    userSelect.chosen('destroy');
                }
                userSelect.chosen({
                    width: '100%',
                    search_contains: true,
                    allow_single_deselect: true
                });
            }
        }
    });
}

// Update file name in SweetAlert
function updateSwalFileName(input) {
    if (input.files && input.files[0]) {
        const file = input.files[0];
        const fileName = file.name;
        const fileSize = (file.size / (1024 * 1024)).toFixed(2);

        if (file.size > 52428800) {
            document.getElementById('swal_file_name').innerHTML =
                '<div style="color: #d15b47;"><i class="fa fa-exclamation-triangle"></i> File too large (' + fileSize +
                ' MB). Max: 50MB</div>';
        } else {
            document.getElementById('swal_file_name').innerHTML =
                '<div style="color: #87b87f;"><i class="fa fa-check-circle"></i> <strong>' + fileName + '</strong> (' +
                fileSize + ' MB)</div>';
        }
    }
}

// Handle folder type change
function handleFolderTypeChange() {
    const documentType = document.getElementById('swal_folder_document_type').value;
    const roleBasedFields = document.getElementById('swal_role_based_fields');
    const folderNameGroup = document.getElementById('swal_folder_name_group');
    const visibilityPublicLabel = document.getElementById('swal_folder_visibility_public_label');
    const visibilityPrivateLabel = document.getElementById('swal_folder_visibility_private_label');

    if (documentType === 'role_based') {
        roleBasedFields.style.display = 'block';
        folderNameGroup.style.display = 'none';
        document.getElementById('swal_folder_name').value = '';
        // Update visibility labels for role-based
        visibilityPublicLabel.textContent = 'Public - Visible to all users in this role';
        visibilityPrivateLabel.textContent = 'Private - Visible only to selected user';
    } else {
        roleBasedFields.style.display = 'none';
        folderNameGroup.style.display = 'block';
        document.getElementById('swal_folder_role_id').value = '';
        document.getElementById('swal_folder_user_id').value = '';
        // Reset user dropdown
        const userSelect = $('#swal_folder_user_id');
        userSelect.html('<option value="">-- Select Role First --</option>');
        // Destroy chosen-select if it exists
        if (userSelect.hasClass('chosen-select') && userSelect.next('.chosen-container').length) {
            userSelect.chosen('destroy');
            userSelect.removeClass('chosen-select');
        }
        // Update visibility labels for general
        visibilityPublicLabel.textContent = 'Public - Visible to all users';
        visibilityPrivateLabel.textContent = 'Private - Visible only to you';
    }
}

// Load roles for folder creation
function loadRolesForFolder() {
    $.ajax({
        url: 'index.php?r=documentation/get-roles',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success && response.roles) {
                const roleSelect = $('#swal_folder_role_id');
                roleSelect.html('<option value="">-- Select Role --</option>');
                response.roles.forEach(function(role) {
                    roleSelect.append($('<option></option>').attr('value', role.id).text(role
                        .name));
                });
                // Update chosen-select
                if (roleSelect.hasClass('chosen-select')) {
                    roleSelect.trigger('chosen:updated');
                }
            }
        },
        error: function() {
            console.error('Failed to load roles');
        }
    });
}

// Load users for selected role in folder creation
function loadUsersForFolder(roleId) {
    const userSelect = $('#swal_folder_user_id');

    // Destroy chosen-select if it exists
    if (userSelect.hasClass('chosen-select') && userSelect.next('.chosen-container').length) {
        userSelect.chosen('destroy');
    }

    userSelect.html('<option value="">Loading...</option>');

    if (!roleId) {
        userSelect.html('<option value="">-- Select Role First --</option>');
        // Destroy chosen-select if it exists
        if (userSelect.hasClass('chosen-select') && userSelect.next('.chosen-container').length) {
            userSelect.chosen('destroy');
            userSelect.removeClass('chosen-select');
        }
        return;
    }

    $.ajax({
        url: 'index.php?r=documentation/get-users-by-role',
        type: 'GET',
        data: {
            role_id: roleId
        },
        dataType: 'json',
        success: function(response) {
            if (response.success && response.users) {
                userSelect.html('<option value="">-- Select User --</option>');
                response.users.forEach(function(user) {
                    userSelect.append($('<option></option>').attr('value', user.id).text(user
                        .full_name));
                });
            } else {
                userSelect.html('<option value="">No users found</option>');
            }
            // Initialize chosen-select for user dropdown (only after users are loaded)
            userSelect.addClass('chosen-select');
            userSelect.chosen({
                width: '100%',
                search_contains: true,
                allow_single_deselect: true
            });
        },
        error: function() {
            userSelect.html('<option value="">Error loading users</option>');
            // Initialize chosen-select even on error
            userSelect.addClass('chosen-select');
            userSelect.chosen({
                width: '100%',
                search_contains: true,
                allow_single_deselect: true
            });
        }
    });
}

// Create Folder
function createFolder(data) {
    const formData = {
        _csrf: docCsrfToken,
        document_type: data.document_type,
        folder_name: data.folder_name,
        role_id: data.role_id,
        user_id: data.user_id,
        parent_id: data.parent_id,
        visibility: data.visibility,
        description: data.description,
        color: data.color,
        icon: data.icon
    };

    Swal.fire({
        title: 'Creating folder...',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    $.ajax({
        url: 'index.php?r=documentation/create-folder',
        type: 'POST',
        data: formData,
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: response.message,
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
            } else {
                Swal.fire('Error', response.message, 'error');
            }
        },
        error: function() {
            Swal.fire('Error', 'An error occurred. Please try again.', 'error');
        }
    });
}

// Update Folder
function updateFolder(data) {
    const formData = {
        _csrf: docCsrfToken,
        id: data.id,
        folder_name: data.folder_name,
        description: data.description,
        color: data.color,
        icon: data.icon
    };

    Swal.fire({
        title: 'Updating folder...',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    $.ajax({
        url: 'index.php?r=documentation/update-folder',
        type: 'POST',
        data: formData,
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: response.message,
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
            } else {
                Swal.fire('Error', response.message, 'error');
            }
        },
        error: function() {
            Swal.fire('Error', 'An error occurred. Please try again.', 'error');
        }
    });
}

// Upload Document
function uploadDocument(data) {
    const formData = new FormData();
    formData.append('_csrf', docCsrfToken);
    formData.append('document_type', data.document_type);
    formData.append('title', data.title);
    formData.append('description', data.description);
    formData.append('file', data.file);
    formData.append('folder_id', currentFolderId || '');
    if (data.role_id) {
        formData.append('role_id', data.role_id);
    }
    if (data.user_id) {
        formData.append('user_id', data.user_id);
    }
    if (data.visibility) {
        formData.append('visibility', data.visibility);
    }

    Swal.fire({
        title: 'Uploading...',
        html: '<div style="margin-top: 15px;"><div class="progress"><div class="progress-bar progress-bar-success progress-bar-striped active" role="progressbar" style="width: 100%">Uploading file...</div></div></div>',
        allowOutsideClick: false,
        showConfirmButton: false
    });

    $.ajax({
        url: 'index.php?r=documentation/upload-document',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: response.message,
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
            } else {
                Swal.fire('Error', response.message, 'error');
            }
        },
        error: function() {
            Swal.fire('Error', 'An error occurred. Please try again.', 'error');
        }
    });
}

// Delete Folder
function deleteFolder(id, name) {
    Swal.fire({
        title: 'Delete Folder?',
        html: 'Delete folder <strong>"' + name + '"</strong>?<br><br>' +
            '<small style="color: #999;">Note: Folders with documents cannot be deleted.</small>',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: '<i class="fa fa-trash"></i> Delete',
        cancelButtonText: 'Cancel',
        customClass: {
            confirmButton: 'btn btn-danger',
            cancelButton: 'btn btn-default'
        },
        buttonsStyling: false
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Deleting...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: 'index.php?r=documentation/delete-folder',
                type: 'POST',
                data: {
                    _csrf: docCsrfToken,
                    id: id
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: response.message,
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Error', response.message, 'error');
                    }
                },
                error: function() {
                    Swal.fire('Error', 'Failed to delete folder', 'error');
                }
            });
        }
    });
}

// Delete Document
function deleteDocument(id, title) {
    Swal.fire({
        title: 'Delete Document?',
        html: 'Delete <strong>"' + title + '"</strong>?<br><br>' +
            '<small style="color: #999;">This will permanently remove the file.</small>',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: '<i class="fa fa-trash"></i> Delete',
        cancelButtonText: 'Cancel',
        customClass: {
            confirmButton: 'btn btn-danger',
            cancelButton: 'btn btn-default'
        },
        buttonsStyling: false
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Deleting...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: 'index.php?r=documentation/delete-document',
                type: 'POST',
                data: {
                    _csrf: docCsrfToken,
                    id: id
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: response.message,
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Error', response.message, 'error');
                    }
                },
                error: function() {
                    Swal.fire('Error', 'Failed to delete document', 'error');
                }
            });
        }
    });
}
</script>