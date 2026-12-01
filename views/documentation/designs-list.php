<style>
    .design-card {
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 20px;
        transition: all 0.3s ease;
        background: white;
    }

    .design-card:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        transform: translateY(-2px);
    }

    .design-card .design-title {
        font-size: 18px;
        font-weight: bold;
        color: #2c5282;
        margin-bottom: 8px;
    }

    .design-card .design-description {
        color: #666;
        font-size: 13px;
        margin-bottom: 15px;
        line-height: 1.6;
    }

    .design-card .design-meta {
        font-size: 11px;
        color: #999;
        margin-bottom: 15px;
    }

    .design-card .design-actions {
        border-top: 1px solid #f0f0f0;
        padding-top: 15px;
        margin-top: 15px;
    }

    .stat-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 20px;
        border-radius: 8px;
        text-align: center;
        margin-bottom: 20px;
    }

    .stat-card h2 {
        margin: 0;
        font-size: 36px;
        font-weight: bold;
    }

    .stat-card p {
        margin: 5px 0 0 0;
        opacity: 0.9;
    }
</style>

<div class="main-container ace-save-state" id="main-container">
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="index.php?r=site/index">Home</a>
                    </li>
                    <li>
                        <a href="index.php?r=documentation/index">Documentation</a>
                    </li>
                    <li class="active">Print Designs</li>
                </ul>
            </div>
            <div class="page-content">
                <!-- Header -->
                <div class="row">
                    <div class="col-sm-12">
                        <div class="widget-box">
                            <div class="widget-header widget-header-flat">
                                <h4 class="widget-title">
                                    <i class="ace-icon fa fa-paint-brush"></i> Print Design Management
                                </h4>
                                <div class="widget-toolbar">
                                    <a href="index.php?r=documentation/designs" class="btn btn-sm btn-success">
                                        <i class="fa fa-plus"></i> Create New Design
                                    </a>
                                    <a href="index.php?r=documentation/index" class="btn btn-sm btn-default">
                                        <i class="fa fa-arrow-left"></i> Back to Documents
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Design Grid -->
                <div class="row">
                    <?php if (count($designs) < 1): ?>
                        <div class="col-sm-12">
                            <div class="well" style="text-align: center; padding: 60px;">
                                <i class="fa fa-paint-brush fa-5x" style="color: #ddd;"></i>
                                <h3 style="margin-top: 20px; color: #999;">No Print Designs Yet</h3>
                                <p style="color: #999;">Create your first print design to get started!</p>
                                <a href="index.php?r=documentation/designs" class="btn btn-primary"
                                    style="margin-top: 20px;">
                                    <i class="fa fa-plus"></i> Create Design
                                </a>
                            </div>
                        </div>
                    <?php else: ?>
                        <?php foreach ($designs as $design): ?>
                            <div class="col-sm-6 col-md-4">
                                <div class="design-card">
                                    <div class="design-title">
                                        <i class="fa fa-file-text-o"></i>
                                        <?= htmlspecialchars($design['title']) ?>
                                    </div>
                                    <div class="design-description">
                                        <?= htmlspecialchars($design['description'] ?: 'No description provided') ?>
                                    </div>
                                    <div class="design-meta">
                                        <i class="fa fa-clock-o"></i> Created:
                                        <?= date('M d, Y', strtotime($design['created_at'])) ?>
                                        <?php if ($design['updated_at']): ?>
                                            <br><i class="fa fa-pencil"></i> Updated:
                                            <?= date('M d, Y', strtotime($design['updated_at'])) ?>
                                        <?php endif; ?>
                                    </div>
                                    <div class="design-actions">
                                        <a href="index.php?r=documentation/preview&id=<?= $design['id'] ?>" target="_blank"
                                            class="btn btn-xs btn-info" title="Preview">
                                            <i class="fa fa-eye"></i> Preview
                                        </a>
                                        <a href="index.php?r=documentation/designs&id=<?= $design['id'] ?>"
                                            class="btn btn-xs btn-success" title="Edit">
                                            <i class="fa fa-edit"></i> Edit
                                        </a>
                                        <button onclick="duplicateDesign(<?= $design['id'] ?>)" class="btn btn-xs btn-warning"
                                            title="Duplicate">
                                            <i class="fa fa-copy"></i> Duplicate
                                        </button>
                                        <?php if ($can['can_delete'] == 1): ?>
                                            <button
                                                onclick="deleteDesignConfirm(<?= $design['id'] ?>, '<?= addslashes($design['title']) ?>')"
                                                class="btn btn-xs btn-danger" title="Delete">
                                                <i class="fa fa-trash"></i> Delete
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    function duplicateDesign(id) {
        if (!confirm('Create a copy of this design?')) return;

        $.ajax({
            url: 'index.php?r=documentation/duplicate-design',
            type: 'POST',
            data: {
                _csrf: '<?= Yii::$app->request->getCsrfToken() ?>',
                id: id
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    alert(response.message);
                    location.reload();
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function() {
                alert('An error occurred. Please try again.');
            }
        });
    }

    function deleteDesignConfirm(id, title) {
        if (confirm('Are you sure you want to delete "' + title +
                '"?\n\nNote: This will fail if the design is currently in use by any documents.')) {
            $.ajax({
                url: 'index.php?r=documentation/delete-design',
                type: 'POST',
                data: {
                    _csrf: '<?= Yii::$app->request->getCsrfToken() ?>',
                    id: id
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        alert(response.message);
                        location.reload();
                    } else {
                        alert('Error: ' + response.message);
                    }
                },
                error: function() {
                    alert('An error occurred. Please try again.');
                }
            });
        }
    }
</script>