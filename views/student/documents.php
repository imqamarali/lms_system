<?php

use yii\helpers\Html;
use yii\helpers\Url;

$permissions = $permissions ?? ['can_view' => 1, 'can_add' => 0, 'can_edit' => 0, 'can_delete' => 0];

$this->title = 'My Documents';
?>

<style>
    /* Windows Explorer Style - Simplified for Students */
    .explorer-container {
        display: block;
    }

    .explorer-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
        gap: 15px;
        padding: 20px;
        background: #fff;
        min-height: 300px;
    }

    /* Mobile Responsive Styles */
    @media (max-width: 768px) {
        body.student-role .main-content1-inner {
            padding: 9px 0px !important;
        }

        .explorer-grid {
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            padding: 15px;
        }

        .explorer-item {
            padding: 10px 6px;
        }

        .icon-container {
            width: 56px;
            height: 56px;
            margin: 0 auto 5px;
        }

        .folder-icon {
            font-size: 48px;
        }

        .document-preview {
            width: 56px;
            height: 56px;
        }

        .file-icon-large {
            font-size: 28px;
        }

        .item-name {
            font-size: 10px;
            max-height: 28px;
            line-height: 12px;
        }

        .item-actions .btn {
            padding: 2px 5px;
            font-size: 9px;
        }
    }

    @media (max-width: 480px) {
        .explorer-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
            padding: 12px;
        }

        .explorer-item {
            padding: 8px 4px;
        }

        .icon-container {
            width: 50px;
            height: 50px;
            margin: 0 auto 4px;
        }

        .folder-icon {
            font-size: 42px;
        }

        .document-preview {
            width: 50px;
            height: 50px;
        }

        .file-icon-large {
            font-size: 24px;
        }

        .file-ext-text {
            font-size: 8px;
        }

        .item-name {
            font-size: 9px;
            max-height: 24px;
            line-height: 11px;
        }

        .item-actions .btn {
            padding: 2px 4px;
            font-size: 8px;
        }

        .widget-header {
            padding: 8px 12px;
        }

        .widget-title {
            font-size: 14px;
        }

        .widget-toolbar .btn {
            padding: 3px 6px;
            font-size: 11px;
        }

        .action-buttons-container {
            padding: 8px 12px !important;
        }

        .action-buttons-row {
            flex-direction: row !important;
            gap: 8px !important;
        }

        .action-btn {
            flex: 1;
            padding: 6px 10px !important;
            font-size: 12px;
        }

        .empty-state-container {
            padding: 40px 15px !important;
        }

        .empty-state-icon {
            font-size: 3em !important;
        }

        .empty-state-title {
            font-size: 14px !important;
            margin-top: 15px !important;
        }

        .empty-state-message {
            font-size: 12px !important;
            margin-top: 8px !important;
        }
    }

    .explorer-item {
        background: #ffffff;
        border: 2px solid transparent;
        border-radius: 8px;
        padding: 12px 8px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
    }

    .explorer-item:hover {
        transform: translateY(-4px);
        /*  box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        border-color: #0078d7; */
    }

    .icon-container {
        width: 64px;
        height: 64px;
        margin: 0 auto 6px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .folder-icon {
        font-size: 56px;
    }

    .document-preview {
        width: 64px;
        height: 64px;
        border-radius: 2px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .image-preview {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 2px;
    }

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

    .item-name {
        font-size: 11px;
        color: #000;
        word-wrap: break-word;
        max-height: 32px;
        overflow: hidden;
        line-height: 14px;
        padding: 0 2px;
    }

    .item-actions {
        position: absolute;
        top: 2px;
        right: 2px;
        display: none;
        gap: 2px;
    }

    .explorer-item:hover .item-actions {
        display: flex;
    }

    .item-actions .btn {
        padding: 3px 6px;
        font-size: 10px;
        line-height: 1;
    }

    /* Action Buttons Container */
    .action-buttons-container {
        padding: 10px 15px;
        background: #f5f5f5;
        border-bottom: 1px solid #ddd;
    }

    .action-buttons-row {
        display: flex;
        gap: 10px;
        align-items: center;
    }

    .action-btn {
        flex: 1;
        padding: 8px 12px;
        white-space: nowrap;
    }

    .long-press-menu {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: rgba(0, 0, 0, 0.85);
        border-radius: 8px;
        padding: 8px;
        display: flex;
        gap: 8px;
        z-index: 1000;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
    }

    .long-press-menu .btn {
        padding: 6px 12px;
        font-size: 12px;
        border-radius: 4px;
    }
</style>

<div class="main-content">
    <div class="main-content-inner" style="padding: 0px 0px !important;">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-folder-open-o folder-icon" style="font-size: medium;"></i>
                </li>
                <?php if (isset($currentFolder) && $currentFolder): ?>
                    <li><a href="?r=student/documents">My Documents</a></li>
                    <li class="active"><?= htmlspecialchars($currentFolder['folder_name']) ?></li>
                <?php else: ?>
                    <li class="active">My Documents</li>
                <?php endif; ?>
            </ul>
        </div>


        <div class="page-content">
            <div class="row">
                <div class="col-sm-6">

                    <?php if (isset($assignedFolder) && $assignedFolder): ?>

                        <div class="action-buttons-row" style="display: flex; gap: 10px; align-items: center;">
                            <button onclick="openFolderModal()" class="btn btn-sm btn-white btn-warning"
                                style="flex: 1; padding: 8px 12px;">
                                <i class="ace-icon fa fa-folder-plus"></i> Add Folder
                            </button>
                            <button onclick="openDocumentModal()" class="btn btn-sm btn-white btn-white"
                                style="flex: 1; padding: 8px 12px;">
                                <i class="ace-icon fa fa-upload"></i> Upload File
                            </button>
                        </div>

                    <?php endif; ?>
                </div>
                <div class="col-sm-12">
                    <div class="explorer-container">
                        <div class="explorer-grid">
                            <!-- Folders -->
                            <?php if (!empty($folders)): ?>
                                <?php foreach ($folders as $folder): ?>
                                    <div class="explorer-item folder-item" data-type="folder" data-id="<?= $folder['id'] ?>"
                                        onclick="window.location.href='?r=student/documents&folder_id=<?= $folder['id'] ?>'">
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
                                        data-title="<?= htmlspecialchars($document['title'], ENT_QUOTES) ?>">
                                        <div class="item-actions">
                                            <a href="javascript:void(0)"
                                                onclick="event.stopPropagation(); window.open('<?= $filePath ?>', '_blank')"
                                                class="btn btn-xs btn-info" title="View">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                            <a href="?r=student/download-document&id=<?= $document['id'] ?>"
                                                onclick="event.stopPropagation();" class="btn btn-xs btn-success"
                                                title="Download">
                                                <i class="fa fa-download"></i>
                                            </a>
                                        </div>

                                        <div class="icon-container">
                                            <?php if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])): ?>
                                                <img src="<?= $filePath ?>" class="image-preview"
                                                    alt="<?= htmlspecialchars($document['title']) ?>"
                                                    onerror="this.style.display='none'; this.parentElement.innerHTML='<div class=\'document-preview\'><i class=\'fa fa-file-image-o\' style=\'font-size:40px;color:#9b59b6\'></i></div>'">
                                            <?php elseif ($ext == 'pdf'): ?>
                                                <div class="document-preview pdf-icon">
                                                    <i class="fa fa-file-pdf-o file-icon-large"></i>
                                                    <span class="file-ext-text">PDF</span>
                                                </div>
                                            <?php elseif (in_array($ext, ['doc', 'docx'])): ?>
                                                <div class="document-preview doc-icon">
                                                    <i class="fa fa-file-word-o file-icon-large"></i>
                                                    <span class="file-ext-text">DOC</span>
                                                </div>
                                            <?php elseif (in_array($ext, ['xls', 'xlsx'])): ?>
                                                <div class="document-preview xls-icon">
                                                    <i class="fa fa-file-excel-o file-icon-large"></i>
                                                    <span class="file-ext-text">XLS</span>
                                                </div>
                                            <?php elseif (in_array($ext, ['ppt', 'pptx'])): ?>
                                                <div class="document-preview ppt-icon">
                                                    <i class="fa fa-file-powerpoint-o file-icon-large"></i>
                                                    <span class="file-ext-text">PPT</span>
                                                </div>
                                            <?php elseif (in_array($ext, ['zip', 'rar'])): ?>
                                                <div class="document-preview zip-icon">
                                                    <i class="fa fa-file-archive-o file-icon-large"></i>
                                                    <span class="file-ext-text"><?= strtoupper($ext) ?></span>
                                                </div>
                                            <?php elseif (in_array($ext, ['mp4', 'avi', 'mov'])): ?>
                                                <div class="document-preview video-icon">
                                                    <i class="fa fa-file-video-o file-icon-large"></i>
                                                    <span class="file-ext-text">VIDEO</span>
                                                </div>
                                            <?php elseif ($ext == 'txt'): ?>
                                                <div class="document-preview txt-icon">
                                                    <i class="fa fa-file-text-o file-icon-large"></i>
                                                    <span class="file-ext-text">TXT</span>
                                                </div>
                                            <?php else: ?>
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
                                <?php if (empty($folders)): ?>
                                    <div class="empty-state-container"
                                        style="grid-column: 1 / -1; padding: 60px 20px; text-align: center;">
                                        <?php if (!isset($assignedFolder) || !$assignedFolder): ?>
                                            <!-- No assigned folder - Show create option -->
                                            <i class="ace-icon fa fa-folder-plus empty-state-icon"
                                                style="color: #0078d7; font-size: 5em;"></i>
                                            <p class="empty-state-title"
                                                style="margin-top: 20px; color: #666; font-size: 16px; font-weight: 500;">
                                                Your document folder hasn't been created yet.
                                            </p>
                                            <p class="empty-state-message" style="margin-top: 10px; color: #999; font-size: 14px;">
                                                Please contact your administrator to create your personal document folder.
                                            </p>
                                        <?php elseif (isset($currentFolder) && $currentFolder): ?>
                                            <!-- Folder is empty -->
                                            <i class="ace-icon fa fa-folder-open-o empty-state-icon"
                                                style="color: #ddd; font-size: 5em;"></i>
                                            <p class="empty-state-title" style="margin-top: 20px; color: #999; font-size: 16px;">
                                                This folder is empty.
                                            </p>
                                        <?php else: ?>
                                            <!-- No documents in assigned folder -->
                                            <i class="ace-icon fa fa-file-o empty-state-icon"
                                                style="color: #ddd; font-size: 5em;"></i>
                                            <p class="empty-state-title" style="margin-top: 20px; color: #999; font-size: 16px;">
                                                No documents available. Check back later for new files!
                                            </p>
                                        <?php endif; ?>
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

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="assets/js/jquery-2.1.4.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/ace-elements.min.js"></script>
<script src="assets/js/ace.min.js"></script>

<script type="text/javascript">
    // Get CSRF token
    const csrfToken = '<?= Yii::$app->request->csrfToken ?>';
    const csrfParam = '<?= Yii::$app->request->csrfParam ?>';

    // Get current folder ID
    const currentFolderId = <?= isset($currentFolder) && $currentFolder ? $currentFolder['id'] : 'null' ?>;

    // Open folder creation modal
    function openFolderModal() {
        Swal.fire({
            title: 'Create New Folder',
            html: `
                <input id="swal_folder_name" class="swal2-input" placeholder="Folder Name" required>
                <textarea id="swal_folder_description" class="swal2-textarea" placeholder="Description (optional)" style="margin-top: 10px;"></textarea>
            `,
            showCancelButton: true,
            confirmButtonText: 'Create',
            cancelButtonText: 'Cancel',
            preConfirm: () => {
                const folderName = document.getElementById('swal_folder_name').value.trim();
                if (!folderName) {
                    Swal.showValidationMessage('Folder name is required');
                    return false;
                }
                return {
                    folder_name: folderName,
                    description: document.getElementById('swal_folder_description').value.trim(),
                    parent_id: currentFolderId
                };
            }
        }).then((result) => {
            if (result.isConfirmed && result.value) {
                createFolder(result.value);
            }
        });
    }

    // Create folder
    function createFolder(data) {
        $.ajax({
            url: 'index.php?r=documentation/create-folder',
            type: 'POST',
            data: {
                ...data,
                document_type: 'general',
                visibility: 'private',
                [csrfParam]: csrfToken
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    Swal.fire('Success!', response.message, 'success').then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('Error!', response.message, 'error');
                }
            },
            error: function() {
                Swal.fire('Error!', 'Failed to create folder', 'error');
            }
        });
    }

    // Open document upload modal
    function openDocumentModal() {
        Swal.fire({
            title: 'Upload Document',
            html: `
                <input id="swal_doc_title" class="swal2-input" placeholder="Document Title *" required>
                <textarea id="swal_doc_description" class="swal2-textarea" placeholder="Description (optional)" style="margin-top: 10px;"></textarea>
                <input type="file" id="swal_doc_file" class="swal2-input" style="margin-top: 10px;" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.jpg,.jpeg,.png,.gif,.zip,.rar,.mp4,.avi,.mov" required>
                <div id="swal_file_name" style="margin-top: 10px; text-align: left;"></div>
            `,
            showCancelButton: true,
            confirmButtonText: 'Upload',
            cancelButtonText: 'Cancel',
            didOpen: () => {
                document.getElementById('swal_doc_file').addEventListener('change', function(e) {
                    updateSwalFileName(e.target);
                });
            },
            preConfirm: () => {
                const title = document.getElementById('swal_doc_title').value.trim();
                const file = document.getElementById('swal_doc_file').files[0];
                if (!title) {
                    Swal.showValidationMessage('Document title is required');
                    return false;
                }
                if (!file) {
                    Swal.showValidationMessage('Please select a file');
                    return false;
                }
                return {
                    title: title,
                    description: document.getElementById('swal_doc_description').value.trim(),
                    file: file,
                    folder_id: currentFolderId
                };
            }
        }).then((result) => {
            if (result.isConfirmed && result.value) {
                uploadDocument(result.value);
            }
        });
    }

    // Update file name display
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

    // Upload document
    function uploadDocument(data) {
        const formData = new FormData();
        formData.append('title', data.title);
        formData.append('description', data.description);
        formData.append('folder_id', data.folder_id);
        formData.append('file', data.file);
        formData.append('document_type', 'general');
        formData.append('visibility', 'private');
        formData.append(csrfParam, csrfToken);

        $.ajax({
            url: 'index.php?r=documentation/upload-document',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    Swal.fire('Success!', response.message, 'success').then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('Error!', response.message, 'error');
                }
            },
            error: function() {
                Swal.fire('Error!', 'Failed to upload document', 'error');
            }
        });
    }

    // Simple click handler for folders
    $(document).ready(function() {
        // Folder double-click to navigate
        $('.folder-item').on('dblclick', function() {
            const url = $(this).data('url') || $(this).attr('onclick');
            if (url) {
                if (url.includes('window.location')) {
                    eval(url);
                } else {
                    window.location.href = url;
                }
            }
        });

        // Document click to view
        $('.document-item').on('click', function(e) {
            if (!$(e.target).closest('.item-actions').length && !$(e.target).closest('.long-press-menu')
                .length) {
                const filePath = $(this).find('.item-actions a[title="View"]').attr('onclick');
                if (filePath) {
                    eval(filePath);
                }
            }
        });

        // Long press functionality for folders and documents
        let longPressTimer;
        let longPressTarget = null;

        $('.explorer-item').on('mousedown touchstart', function(e) {
            const $item = $(this);
            longPressTarget = $item;
            longPressTimer = setTimeout(function() {
                showLongPressMenu($item);
            }, 500);
        }).on('mouseup touchend mouseleave touchcancel', function() {
            clearTimeout(longPressTimer);
        });
    });

    // Show long press menu
    function showLongPressMenu($item) {
        // Remove any existing menu
        $('.long-press-menu').remove();

        const itemType = $item.data('type');
        const itemId = $item.data('id');
        const itemName = $item.find('.item-name').text().trim();

        const menuHtml = `
            <button class="btn btn-xs btn-info" onclick="editItem('${itemType}', ${itemId}, '${itemName.replace(/'/g, "\\'")}')" title="Edit">
                <i class="fa fa-edit"></i>
            </button>
            <button class="btn btn-xs btn-danger" onclick="deleteItem('${itemType}', ${itemId}, '${itemName.replace(/'/g, "\\'")}')" title="Delete">
                <i class="fa fa-trash"></i>
            </button>
        `;

        const $menu = $('<div class="long-press-menu">' + menuHtml + '</div>');
        $item.css('position', 'relative').append($menu);

        // Close menu on click outside
        setTimeout(function() {
            $(document).one('click', function() {
                $('.long-press-menu').remove();
            });
        }, 100);
    }

    // Edit item
    function editItem(type, id, name) {
        $('.long-press-menu').remove();
        if (type === 'folder') {
            Swal.fire({
                title: 'Edit Folder',
                html: `
                    <input id="swal_edit_folder_name" class="swal2-input" value="${name}" placeholder="Folder Name" required>
                    <textarea id="swal_edit_folder_description" class="swal2-textarea" placeholder="Description (optional)" style="margin-top: 10px;"></textarea>
                `,
                showCancelButton: true,
                confirmButtonText: 'Update',
                cancelButtonText: 'Cancel',
                preConfirm: () => {
                    const folderName = document.getElementById('swal_edit_folder_name').value.trim();
                    if (!folderName) {
                        Swal.showValidationMessage('Folder name is required');
                        return false;
                    }
                    return {
                        id: id,
                        folder_name: folderName,
                        description: document.getElementById('swal_edit_folder_description').value.trim()
                    };
                }
            }).then((result) => {
                if (result.isConfirmed && result.value) {
                    updateFolder(result.value);
                }
            });
        } else {
            Swal.fire({
                title: 'Edit Document',
                html: `
                    <input id="swal_edit_doc_title" class="swal2-input" value="${name}" placeholder="Document Title" required>
                    <textarea id="swal_edit_doc_description" class="swal2-textarea" placeholder="Description (optional)" style="margin-top: 10px;"></textarea>
                `,
                showCancelButton: true,
                confirmButtonText: 'Update',
                cancelButtonText: 'Cancel',
                preConfirm: () => {
                    const title = document.getElementById('swal_edit_doc_title').value.trim();
                    if (!title) {
                        Swal.showValidationMessage('Document title is required');
                        return false;
                    }
                    return {
                        id: id,
                        title: title,
                        description: document.getElementById('swal_edit_doc_description').value.trim()
                    };
                }
            }).then((result) => {
                if (result.isConfirmed && result.value) {
                    updateDocument(result.value);
                }
            });
        }
    }

    // Delete item
    function deleteItem(type, id, name) {
        $('.long-press-menu').remove();
        Swal.fire({
            title: 'Are you sure?',
            text: `Delete "${name}"?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                if (type === 'folder') {
                    deleteFolder(id);
                } else {
                    deleteDocument(id);
                }
            }
        });
    }

    // Update folder
    function updateFolder(data) {
        $.ajax({
            url: 'index.php?r=documentation/update-folder',
            type: 'POST',
            data: {
                ...data,
                [csrfParam]: csrfToken
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    Swal.fire('Success!', response.message, 'success').then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('Error!', response.message, 'error');
                }
            },
            error: function() {
                Swal.fire('Error!', 'Failed to update folder', 'error');
            }
        });
    }

    // Update document
    function updateDocument(data) {
        $.ajax({
            url: 'index.php?r=documentation/update-document',
            type: 'POST',
            data: {
                ...data,
                [csrfParam]: csrfToken
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    Swal.fire('Success!', response.message, 'success').then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('Error!', response.message, 'error');
                }
            },
            error: function() {
                Swal.fire('Error!', 'Failed to update document', 'error');
            }
        });
    }

    // Delete folder
    function deleteFolder(id) {
        $.ajax({
            url: 'index.php?r=documentation/delete-folder',
            type: 'POST',
            data: {
                id: id,
                [csrfParam]: csrfToken
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    Swal.fire('Deleted!', response.message, 'success').then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('Error!', response.message, 'error');
                }
            },
            error: function() {
                Swal.fire('Error!', 'Failed to delete folder', 'error');
            }
        });
    }

    // Delete document
    function deleteDocument(id) {
        $.ajax({
            url: 'index.php?r=documentation/delete-document',
            type: 'POST',
            data: {
                id: id,
                [csrfParam]: csrfToken
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    Swal.fire('Deleted!', response.message, 'success').then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('Error!', response.message, 'error');
                }
            },
            error: function() {
                Swal.fire('Error!', 'Failed to delete document', 'error');
            }
        });
    }
</script>