<?php

use yii\widgets\LinkPager;

// Calculate statistics
$totalDocuments = count($documents);
$categoryStats = [];
$typeStats = [];
$totalSize = 0;
$publicCount = 0;

foreach ($documents as $doc) {
    $categoryStats[$doc['category']] = ($categoryStats[$doc['category']] ?? 0) + 1;
    if ($doc['related_to_type']) {
        $typeStats[$doc['related_to_type']] = ($typeStats[$doc['related_to_type']] ?? 0) + 1;
    }
    $totalSize += $doc['file_size'] ?? 0;
    if ($doc['is_public']) {
        $publicCount++;
    }
}

// Format file size
function formatBytes($bytes, $precision = 2)
{
    if ($bytes == 0) return '0 Bytes';
    $k = 1024;
    $sizes = ['Bytes', 'KB', 'MB', 'GB'];
    $i = floor(log($bytes) / log($k));
    return round($bytes / pow($k, $i), $precision) . ' ' . $sizes[$i];
}

?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Hidden Users Data for Modal -->
<div id="users-data" style="display: none;"><?= json_encode($users ?? []) ?></div>

<style>
.file-icon {
    font-size: 48px;
    margin-bottom: 10px;
}

.file-icon.pdf {
    color: #e74c3c;
}

.file-icon.doc {
    color: #2980b9;
}

.file-icon.docx {
    color: #2980b9;
}

.file-icon.xls {
    color: #27ae60;
}

.file-icon.xlsx {
    color: #27ae60;
}

.file-icon.ppt {
    color: #e67e22;
}

.file-icon.pptx {
    color: #e67e22;
}

.file-icon.txt {
    color: #95a5a6;
}

.file-icon.zip {
    color: #f39c12;
}

.file-icon.default {
    color: #7f8c8d;
}

.pagination-container {
    margin-top: 20px;
    margin-bottom: 20px;
}

.pagination {
    display: inline-block;
    padding-left: 0;
    margin: 0;
    border-radius: 4px;
}

.pagination>li {
    display: inline;
}

.pagination>li>a,
.pagination>li>span {
    position: relative;
    float: left;
    padding: 6px 12px;
    line-height: 1.42857143;
    text-decoration: none;
    color: #337ab7;
    background-color: #fff;
    border: 1px solid #ddd;
    margin-left: -1px;
}

.pagination>li:first-child>a,
.pagination>li:first-child>span {
    margin-left: 0;
    border-bottom-left-radius: 4px;
    border-top-left-radius: 4px;
}

.pagination>li:last-child>a,
.pagination>li:last-child>span {
    border-bottom-right-radius: 4px;
    border-top-right-radius: 4px;
}

.pagination>li>a:hover,
.pagination>li>span:hover {
    z-index: 2;
    color: #23527c;
    background-color: #eeeeee;
    border-color: #ddd;
}

.pagination>.active>a,
.pagination>.active>span {
    z-index: 3;
    color: #fff;
    background-color: #337ab7;
    border-color: #337ab7;
    cursor: default;
}

.pagination>.disabled>span {
    color: #777777;
    background-color: #fff;
    border-color: #ddd;
    cursor: not-allowed;
}

.text-center {
    text-align: center;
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
                <li>
                    <a href="index.php?r=crm/dashboard">CRM</a>
                </li>
                <li class="active">Documents</li>
            </ul>

            <div class="nav-search" id="nav-search">
                <?php if ($permissions['can_add']): ?>
                <span class="input-icon">
                    <button type="button" class="btn btn-primary btn-sm" onclick="showAddDocumentModal()">
                        <span class="ace-icon fa fa-plus icon-on-right bigger-110"></span>
                        Upload Document
                    </button>
                </span>
                <?php endif; ?>
            </div>
        </div>

        <div class="page-content">
            <!-- Overall Statistics -->
            <div class="row">
                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h5 class="widget-title">
                                <i class="ace-icon fa fa-file-text blue"></i>
                                Total Documents
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="blue"><?= $totalDocuments ?></h3>
                                <small class="grey">All documents</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h5 class="widget-title">
                                <i class="ace-icon fa fa-globe green"></i>
                                Public
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="green"><?= $publicCount ?></h3>
                                <small class="grey">Publicly accessible</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h5 class="widget-title">
                                <i class="ace-icon fa fa-lock orange"></i>
                                Private
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="orange"><?= $totalDocuments - $publicCount ?></h3>
                                <small class="grey">Private documents</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h5 class="widget-title">
                                <i class="ace-icon fa fa-hdd-o purple"></i>
                                Total Size
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="purple"><?= formatBytes($totalSize) ?></h3>
                                <small class="grey">Storage used</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="hr hr-18 dotted hr-double"></div>

            <!-- Filter Form -->
            <form id="searchForm">
                <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />
                <fieldset>
                    <div class="row" style="display: flex; align-items: center;">
                        <div class="col-sm-3">
                            <label>Search</label>
                            <input type="text" class="form-control" name="search" id="search_input"
                                placeholder="Document name, description..." value="<?= htmlspecialchars($search) ?>" />
                        </div>
                        <div class="col-sm-2">
                            <label>Category</label>
                            <select class="form-control" name="category" id="category_select">
                                <option value="">All Categories</option>
                                <option value="contract" <?= $category === 'contract' ? 'selected' : '' ?>>Contract
                                </option>
                                <option value="proposal" <?= $category === 'proposal' ? 'selected' : '' ?>>Proposal
                                </option>
                                <option value="invoice" <?= $category === 'invoice' ? 'selected' : '' ?>>Invoice
                                </option>
                                <option value="report" <?= $category === 'report' ? 'selected' : '' ?>>Report</option>
                                <option value="certificate" <?= $category === 'certificate' ? 'selected' : '' ?>>
                                    Certificate</option>
                                <option value="policy" <?= $category === 'policy' ? 'selected' : '' ?>>Policy</option>
                                <option value="manual" <?= $category === 'manual' ? 'selected' : '' ?>>Manual</option>
                                <option value="brochure" <?= $category === 'brochure' ? 'selected' : '' ?>>Brochure
                                </option>
                                <option value="other" <?= $category === 'other' ? 'selected' : '' ?>>Other</option>
                            </select>
                        </div>
                        <div class="col-sm-2">
                            <label>Related To</label>
                            <select class="form-control" name="type" id="type_select">
                                <option value="">All Types</option>
                                <option value="lead" <?= $type === 'lead' ? 'selected' : '' ?>>Lead</option>
                                <option value="contact" <?= $type === 'contact' ? 'selected' : '' ?>>Contact</option>
                                <option value="account" <?= $type === 'account' ? 'selected' : '' ?>>Account</option>
                                <option value="opportunity" <?= $type === 'opportunity' ? 'selected' : '' ?>>Opportunity
                                </option>
                                <option value="campaign" <?= $type === 'campaign' ? 'selected' : '' ?>>Campaign</option>
                                <option value="case" <?= $type === 'case' ? 'selected' : '' ?>>Case</option>
                            </select>
                        </div>
                        <div class="col-sm-2" style="display:flex;flex-direction: column;">
                            <label style="color: transparent">Search</label>
                            <button type="button" class="btn btn-purple btn-sm" onclick="submitForm();showSpinner()">
                                <span class="ace-icon fa fa-search icon-on-right bigger-110"></span>
                                Search
                            </button>
                        </div>
                        <div class="col-sm-2" style="display:flex;flex-direction: column;">
                            <label style="color: transparent">Reset</label>
                            <button type="button" class="btn btn-default btn-sm" onclick="resetForm()">
                                <span class="ace-icon fa fa-refresh icon-on-right bigger-110"></span>
                                Reset
                            </button>
                        </div>
                    </div>
                </fieldset>
            </form>

            <div class="hr hr-18 dotted hr-double"></div>

            <!-- Documents Table -->
            <div class="row">
                <div class="col-xs-12">
                    <div style="position: relative;">

                        <!-- Table Overlay with Spinner -->
                        <div id="table-spinner"
                            style="display: none; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(255, 255, 255, 0.8); z-index: 10; text-align: center; padding-top: 150px;">
                            <i class="ace-icon fa fa-spinner fa-spin blue" style="font-size: 48px;"></i>
                            <p style="margin-top: 15px; color: #4dabf7; font-weight: 600;">Loading documents...</p>
                        </div>

                        <div class="widget-box">
                            <div class="widget-header">
                                <h4 class="widget-title">
                                    <i class="ace-icon fa fa-file-text"></i>
                                    Document Library Management
                                </h4>
                                <span class="widget-toolbar">
                                    <span class="label label-info arrowed-in-right" id="total-count">
                                        Total: <?= $totalDocuments ?>
                                    </span>
                                </span>
                            </div>

                            <div class="widget-body">
                                <div class="widget-main">
                                    <div class="table-responsive">
                                        <table id="documents-table"
                                            class="table table-striped table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Document Name</th>
                                                    <th>Category</th>
                                                    <th>File Info</th>
                                                    <th>Related To</th>
                                                    <th>Visibility</th>
                                                    <th>Downloads</th>
                                                    <th>Uploaded By</th>
                                                    <th>Created</th>
                                                    <th class="text-center">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody id="documents_body">
                                                <?php if (empty($documents)): ?>
                                                <tr>
                                                    <td colspan="9" class="text-center">
                                                        <i class="fa fa-info-circle"></i> No documents found.
                                                        <?php if ($permissions['can_add']): ?>
                                                        <a href="javascript:void(0)"
                                                            onclick="showAddDocumentModal()">Upload your first
                                                            document</a>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                                <?php else: ?>
                                                <?php foreach ($documents as $doc): ?>
                                                <tr>
                                                    <td>
                                                        <?php
                                                                $fileExt = strtolower($doc['file_type'] ?? '');
                                                                $iconClass = '';
                                                                switch ($fileExt) {
                                                                    case 'pdf':
                                                                        $iconClass = 'file-pdf-o red';
                                                                        break;
                                                                    case 'doc':
                                                                    case 'docx':
                                                                        $iconClass = 'file-word-o blue';
                                                                        break;
                                                                    case 'xls':
                                                                    case 'xlsx':
                                                                        $iconClass = 'file-excel-o green';
                                                                        break;
                                                                    case 'ppt':
                                                                    case 'pptx':
                                                                        $iconClass = 'file-powerpoint-o orange';
                                                                        break;
                                                                    case 'jpg':
                                                                    case 'jpeg':
                                                                    case 'png':
                                                                    case 'gif':
                                                                        $iconClass = 'file-image-o purple';
                                                                        break;
                                                                    case 'zip':
                                                                    case 'rar':
                                                                        $iconClass = 'file-archive-o grey';
                                                                        break;
                                                                    default:
                                                                        $iconClass = 'file-o';
                                                                }
                                                                ?>
                                                        <i class="fa fa-<?= $iconClass ?> bigger-120"></i>
                                                        <strong><?= htmlspecialchars($doc['document_name']) ?></strong>
                                                        <?php if ($doc['description']): ?>
                                                        <br><small
                                                            class="grey"><?= htmlspecialchars(substr($doc['description'], 0, 50)) ?>...</small>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <span class="label label-info arrowed-in">
                                                            <?= ucfirst($doc['category']) ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <?php if ($doc['file_name']): ?>
                                                        <strong><?= strtoupper($doc['file_type']) ?></strong><br>
                                                        <small
                                                            class="grey"><?= formatBytes($doc['file_size']) ?></small>
                                                        <?php else: ?>
                                                        <span class="grey">No file</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php if ($doc['related_to_type']): ?>
                                                        <span class="label label-default">
                                                            <?= ucfirst($doc['related_to_type']) ?>
                                                        </span>
                                                        <?php else: ?>
                                                        <span class="grey">-</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php if ($doc['is_public']): ?>
                                                        <span class="label label-success arrowed">
                                                            <i class="fa fa-globe"></i> Public
                                                        </span>
                                                        <?php else: ?>
                                                        <span class="label label-warning arrowed">
                                                            <i class="fa fa-lock"></i> Private
                                                        </span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td class="text-center">
                                                        <span class="badge badge-info">
                                                            <?= $doc['download_count'] ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <?php if ($doc['uploaded_by_user']): ?>
                                                        <i class="fa fa-user-o"></i>
                                                        <?= htmlspecialchars($doc['uploaded_by_user']) ?>
                                                        <?php else: ?>
                                                        <span class="grey">Unknown</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?= date('M d, Y', strtotime($doc['created_at'])) ?></td>
                                                    <td class="text-center">
                                                        <div class="action-buttons">
                                                            <?php if ($doc['file_path']): ?>
                                                            <a class="green"
                                                                href="index.php?r=crm/download-document&id=<?= $doc['document_id'] ?>"
                                                                title="Download">
                                                                <i class="ace-icon fa fa-download bigger-130"></i>
                                                            </a>
                                                            <?php endif; ?>
                                                            <?php if ($permissions['can_edit']): ?>
                                                            <a class="blue" href="javascript:void(0)"
                                                                onclick="showEditDocumentModal(<?= $doc['document_id'] ?>)"
                                                                title="Edit">
                                                                <i class="ace-icon fa fa-pencil bigger-130"></i>
                                                            </a>
                                                            <?php endif; ?>
                                                            <?php if ($permissions['can_delete']): ?>
                                                            <a class="red" href="javascript:void(0)"
                                                                onclick="deleteDocument(<?= $doc['document_id'] ?>)"
                                                                title="Delete">
                                                                <i class="ace-icon fa fa-trash-o bigger-130"></i>
                                                            </a>
                                                            <?php endif; ?>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>

                                    <!-- Pagination -->
                                    <div class="pagination-container text-center">
                                        <?= LinkPager::widget([
                                            'pagination' => $pages,
                                            'options' => ['class' => 'pagination justify-content-center'],
                                            'prevPageLabel' => '&laquo; Previous',
                                            'nextPageLabel' => 'Next &raquo;',
                                            'firstPageLabel' => 'First',
                                            'lastPageLabel' => 'Last',
                                            'maxButtonCount' => 5,
                                        ]); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- /.page-content -->
    </div>
</div>

<script>
// Get users data
var usersData = JSON.parse($('#users-data').text() || '[]');

function showAddDocumentModal() {
    Swal.fire({
        title: '<i class="fa fa-upload"></i> Upload New Document',
        html: `
            <form id="uploadDocumentForm" enctype="multipart/form-data">
                <div style="text-align: left; padding: 5px;">
                    <!-- Document Information Block -->
                    <div style="border-radius: 8px; padding: 12px; margin-bottom: 10px;">
                        <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #007bff;">
                            <i class="fa fa-info-circle" style="color: #007bff; margin-right: 8px; font-size: 14px;"></i>
                            <h6 style="margin: 0; color: #007bff; font-weight: 600; font-size: 13px;">Document Information</h6>
                        </div>
                        <div class="row">
                            <div class="col-sm-12">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Document Name <span style="color: red;">*</span></label>
                                <input type="text" id="document_name" class="form-control input-sm" required>
                            </div>
                        </div>
                        <div class="row" style="margin-top: 10px;">
                            <div class="col-sm-12">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Description</label>
                                <textarea id="description" class="form-control input-sm" rows="2" placeholder="Brief description..."></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Category & Type Block -->
                    <div style="border-radius: 8px; padding: 12px; margin-bottom: 10px;">
                        <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #28a745;">
                            <i class="fa fa-folder" style="color: #28a745; margin-right: 8px; font-size: 14px;"></i>
                            <h6 style="margin: 0; color: #28a745; font-weight: 600; font-size: 13px;">Category & Type</h6>
                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Category</label>
                                <select id="category" class="form-control input-sm">
                                    <option value="general">General</option>
                                    <option value="contract">Contract</option>
                                    <option value="proposal">Proposal</option>
                                    <option value="invoice">Invoice</option>
                                    <option value="report">Report</option>
                                    <option value="certificate">Certificate</option>
                                    <option value="policy">Policy</option>
                                    <option value="manual">Manual</option>
                                    <option value="brochure">Brochure</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div class="col-sm-6">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Visibility</label>
                                <select id="is_public" class="form-control input-sm">
                                    <option value="0">Private</option>
                                    <option value="1">Public</option>
                                </select>
                            </div>
                        </div>
                        <div class="row" style="margin-top: 10px;">
                            <div class="col-sm-12">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Related To (Optional)</label>
                                <select id="related_to_type" class="form-control input-sm">
                                    <option value="">None</option>
                                    <option value="lead">Lead</option>
                                    <option value="contact">Contact</option>
                                    <option value="account">Account</option>
                                    <option value="opportunity">Opportunity</option>
                                    <option value="campaign">Campaign</option>
                                    <option value="case">Case</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- File Upload Block -->
                    <div style="border-radius: 8px; padding: 12px;">
                        <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #ffc107;">
                            <i class="fa fa-cloud-upload" style="color: #ffc107; margin-right: 8px; font-size: 14px;"></i>
                            <h6 style="margin: 0; color: #ffc107; font-weight: 600; font-size: 13px;">File Upload</h6>
                        </div>
                        <div class="row">
                            <div class="col-sm-12">
                                <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Select File</label>
                                <input type="file" id="document_file" class="form-control input-sm" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.jpg,.jpeg,.png,.zip">
                                <small class="grey">Accepted formats: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, TXT, Images, ZIP (Max: 10MB)</small>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        `,
        width: '900px',
        showCancelButton: true,
        confirmButtonColor: '#5cb85c',
        cancelButtonColor: '#d33',
        confirmButtonText: '<i class="fa fa-upload"></i> Upload Document',
        cancelButtonText: '<i class="fa fa-times"></i> Cancel',
        preConfirm: () => {
            const documentName = document.getElementById('document_name').value;
            const file = document.getElementById('document_file').files[0];

            if (!documentName) {
                Swal.showValidationMessage('Document name is required');
                return false;
            }

            if (file && file.size > 10485760) {
                Swal.showValidationMessage('File size must not exceed 10MB');
                return false;
            }

            return {
                document_name: documentName,
                description: document.getElementById('description').value,
                category: document.getElementById('category').value,
                is_public: document.getElementById('is_public').value,
                related_to_type: document.getElementById('related_to_type').value,
                file: file
            };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            saveDocument(result.value);
        }
    });
}

function saveDocument(data) {
    Swal.fire({
        title: 'Uploading...',
        text: 'Please wait while the document is being uploaded',
        allowOutsideClick: false,
        showConfirmButton: false,
        willOpen: () => {
            Swal.showLoading();
        }
    });

    const formData = new FormData();
    formData.append('document_name', data.document_name);
    formData.append('description', data.description);
    formData.append('category', data.category);
    formData.append('is_public', data.is_public);
    formData.append('related_to_type', data.related_to_type);
    if (data.file) {
        formData.append('document_file', data.file);
    }
    formData.append('_csrf', '<?= Yii::$app->request->getCsrfToken() ?>');

    $.ajax({
        url: 'index.php?r=crm/save-document',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            if (response.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: response.message,
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: response.message
                });
            }
        },
        error: function() {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Failed to upload document'
            });
        }
    });
}

function showEditDocumentModal(documentId) {
    // Show loading
    Swal.fire({
        title: 'Loading...',
        text: 'Fetching document details',
        allowOutsideClick: false,
        showConfirmButton: false,
        willOpen: () => {
            Swal.showLoading();
        }
    });

    // Get document data
    $.ajax({
        url: 'index.php?r=crm/get-document',
        type: 'GET',
        data: {
            id: documentId
        },
        success: function(response) {
            if (!response.success) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Document not found'
                });
                return;
            }

            var data = response.data;

            Swal.fire({
                title: '<i class="fa fa-edit"></i> Edit Document',
                html: `
                    <div style="text-align: left; padding: 5px;">
                        <!-- Document Information Block -->
                        <div style="border-radius: 8px; padding: 12px; margin-bottom: 10px;">
                            <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #007bff;">
                                <i class="fa fa-info-circle" style="color: #007bff; margin-right: 8px; font-size: 14px;"></i>
                                <h6 style="margin: 0; color: #007bff; font-weight: 600; font-size: 13px;">Document Information</h6>
                            </div>
                            <div class="row">
                                <div class="col-sm-12">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Document Name <span style="color: red;">*</span></label>
                                    <input type="text" id="edit_document_name" class="form-control input-sm" value="${data.document_name || ''}" required>
                                </div>
                            </div>
                            <div class="row" style="margin-top: 10px;">
                                <div class="col-sm-12">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Description</label>
                                    <textarea id="edit_description" class="form-control input-sm" rows="2">${data.description || ''}</textarea>
                                </div>
                            </div>
                            ${data.file_name ? `
                            <div class="row" style="margin-top: 10px;">
                                <div class="col-sm-12">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Current File</label>
                                    <div class="alert alert-info" style="padding: 8px; margin: 0;">
                                        <i class="fa fa-file"></i> ${data.file_name} (${data.file_type ? data.file_type.toUpperCase() : 'Unknown'})
                                    </div>
                                </div>
                            </div>
                            ` : ''}
                        </div>

                        <!-- Category & Type Block -->
                        <div style="border-radius: 8px; padding: 12px;">
                            <div style="display: flex; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #28a745;">
                                <i class="fa fa-folder" style="color: #28a745; margin-right: 8px; font-size: 14px;"></i>
                                <h6 style="margin: 0; color: #28a745; font-weight: 600; font-size: 13px;">Category & Type</h6>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Category</label>
                                    <select id="edit_category" class="form-control input-sm">
                                        <option value="general" ${data.category === 'general' ? 'selected' : ''}>General</option>
                                        <option value="contract" ${data.category === 'contract' ? 'selected' : ''}>Contract</option>
                                        <option value="proposal" ${data.category === 'proposal' ? 'selected' : ''}>Proposal</option>
                                        <option value="invoice" ${data.category === 'invoice' ? 'selected' : ''}>Invoice</option>
                                        <option value="report" ${data.category === 'report' ? 'selected' : ''}>Report</option>
                                        <option value="certificate" ${data.category === 'certificate' ? 'selected' : ''}>Certificate</option>
                                        <option value="policy" ${data.category === 'policy' ? 'selected' : ''}>Policy</option>
                                        <option value="manual" ${data.category === 'manual' ? 'selected' : ''}>Manual</option>
                                        <option value="brochure" ${data.category === 'brochure' ? 'selected' : ''}>Brochure</option>
                                        <option value="other" ${data.category === 'other' ? 'selected' : ''}>Other</option>
                                    </select>
                                </div>
                                <div class="col-sm-6">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Visibility</label>
                                    <select id="edit_is_public" class="form-control input-sm">
                                        <option value="0" ${data.is_public == 0 ? 'selected' : ''}>Private</option>
                                        <option value="1" ${data.is_public == 1 ? 'selected' : ''}>Public</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row" style="margin-top: 10px;">
                                <div class="col-sm-12">
                                    <label style="font-size: 11px; font-weight: 600; margin-bottom: 3px; display: block; color: #495057;">Related To (Optional)</label>
                                    <select id="edit_related_to_type" class="form-control input-sm">
                                        <option value="">None</option>
                                        <option value="lead" ${data.related_to_type === 'lead' ? 'selected' : ''}>Lead</option>
                                        <option value="contact" ${data.related_to_type === 'contact' ? 'selected' : ''}>Contact</option>
                                        <option value="account" ${data.related_to_type === 'account' ? 'selected' : ''}>Account</option>
                                        <option value="opportunity" ${data.related_to_type === 'opportunity' ? 'selected' : ''}>Opportunity</option>
                                        <option value="campaign" ${data.related_to_type === 'campaign' ? 'selected' : ''}>Campaign</option>
                                        <option value="case" ${data.related_to_type === 'case' ? 'selected' : ''}>Case</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                `,
                width: '900px',
                showCancelButton: true,
                confirmButtonColor: '#5cb85c',
                cancelButtonColor: '#d33',
                confirmButtonText: '<i class="fa fa-save"></i> Update Document',
                cancelButtonText: '<i class="fa fa-times"></i> Cancel',
                preConfirm: () => {
                    const documentName = document.getElementById('edit_document_name').value;
                    if (!documentName) {
                        Swal.showValidationMessage('Document name is required');
                        return false;
                    }
                    return {
                        document_id: documentId,
                        document_name: documentName,
                        description: document.getElementById('edit_description').value,
                        category: document.getElementById('edit_category').value,
                        is_public: document.getElementById('edit_is_public').value,
                        related_to_type: document.getElementById('edit_related_to_type').value,
                    };
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    updateDocument(result.value);
                }
            });
        },
        error: function() {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Failed to load document data'
            });
        }
    });
}

function updateDocument(data) {
    Swal.fire({
        title: 'Updating...',
        text: 'Saving changes',
        allowOutsideClick: false,
        showConfirmButton: false,
        willOpen: () => {
            Swal.showLoading();
        }
    });

    $.ajax({
        url: 'index.php?r=crm/update-document',
        type: 'POST',
        data: {
            ...data,
            _csrf: '<?= Yii::$app->request->getCsrfToken() ?>'
        },
        success: function(response) {
            if (response.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: response.message,
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: response.message
                });
            }
        },
        error: function() {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Failed to update document'
            });
        }
    });
}

function deleteDocument(id) {
    Swal.fire({
        title: 'Delete Document?',
        text: 'Are you sure you want to delete this document? This action cannot be undone.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: '<i class="fa fa-trash"></i> Yes, delete it!',
        cancelButtonText: '<i class="fa fa-times"></i> Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            showSpinner();
            $.ajax({
                url: 'index.php?r=crm/delete-document',
                type: 'POST',
                data: {
                    id: id,
                    _csrf: '<?= Yii::$app->request->getCsrfToken() ?>'
                },
                success: function(response) {
                    hideSpinner();
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: response.message,
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: response.message
                        });
                    }
                },
                error: function() {
                    hideSpinner();
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Failed to delete document'
                    });
                }
            });
        }
    });
}

function submitForm() {
    var form = document.getElementById('searchForm');

    $.ajax({
        type: "POST",
        url: 'index.php?r=crm/documents',
        data: $(form).serialize(),
        success: function(data) {
            var $response = $('<div>').html(data);
            var tableBody = $response.find('#documents_body').html();
            var pagination = $response.find('.pagination-container').html();
            var totalCount = $response.find('#total-count').text();

            hideSpinner();

            if (tableBody) {
                $('#documents_body').html(tableBody);

                if (pagination) {
                    $('.pagination-container').html(pagination);
                } else {
                    $('.pagination-container').html('');
                }

                if (totalCount) {
                    $('#total-count').text(totalCount);
                }
            } else {
                hideSpinner();
                location.reload();
            }
        },
        error: function() {
            hideSpinner();
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Failed to load documents'
            });
        }
    });
}

function showSpinner() {
    $('#table-spinner').show();
}

function hideSpinner() {
    $('#table-spinner').hide();
}

function resetForm() {
    document.getElementById('search_input').value = '';
    document.getElementById('category_select').value = '';
    document.getElementById('type_select').value = '';
    window.location.href = 'index.php?r=crm/documents';
}

// Handle pagination clicks
$(document).on('click', '.pagination a', function(e) {
    e.preventDefault();
    var url = $(this).attr('href');

    showSpinner();

    $.ajax({
        type: "GET",
        url: url,
        success: function(data) {
            var $response = $('<div>').html(data);
            var tableBody = $response.find('#documents_body').html();
            var pagination = $response.find('.pagination-container').html();

            hideSpinner();

            if (tableBody) {
                $('#documents_body').html(tableBody);

                if (pagination) {
                    $('.pagination-container').html(pagination);
                }
            }
        },
        error: function() {
            hideSpinner();
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Failed to load page'
            });
        }
    });
});

// Allow search on Enter key
$('#search_input').on('keypress', function(e) {
    if (e.which === 13) {
        e.preventDefault();
        submitForm();
        showSpinner();
    }
});

// Flash messages
<?php if (Yii::$app->session->hasFlash('success')): ?>
Swal.fire({
    icon: 'success',
    title: 'Success!',
    text: '<?= Yii::$app->session->getFlash('success') ?>',
    timer: 3000,
    showConfirmButton: false
});
<?php endif; ?>

<?php if (Yii::$app->session->hasFlash('error')): ?>
Swal.fire({
    icon: 'error',
    title: 'Error!',
    text: '<?= Yii::$app->session->getFlash('error') ?>',
    timer: 3000,
    showConfirmButton: false
});
<?php endif; ?>
</script>