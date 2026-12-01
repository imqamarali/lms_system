<?php
// Calculate overall stats
$totalOpportunities = 0;
$totalValue = 0;

foreach ($stageStats as $stats) {
    $totalOpportunities += $stats['count'];
    $totalValue += $stats['value'];
}
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    .pipeline-container {
        display: flex;
        gap: 15px;
        overflow-x: auto;
        padding: 20px 0;
        min-height: 600px;
    }

    .pipeline-column {
        flex: 1;
        min-width: 280px;
        background: #f8f9fa;
        border-radius: 8px;
        padding: 15px;
    }

    .pipeline-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px;
        border-radius: 6px;
        margin-bottom: 15px;
        color: white;
        font-weight: 600;
    }

    /* Stage colors are now dynamic via inline styles */

    .pipeline-stats {
        font-size: 11px;
        opacity: 0.9;
    }

    .opportunity-card {
        background: white;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        padding: 12px;
        margin-bottom: 12px;
        cursor: move;
        transition: all 0.2s;
    }

    .opportunity-card:hover {
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        transform: translateY(-2px);
    }

    .card-title {
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 8px;
        font-size: 13px;
    }

    .card-amount {
        font-size: 16px;
        font-weight: bold;
        color: #28a745;
        margin-bottom: 8px;
    }

    .card-meta {
        font-size: 11px;
        color: #6c757d;
        margin-bottom: 4px;
    }

    .card-meta i {
        width: 16px;
        margin-right: 4px;
    }

    .card-probability {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 12px;
        font-size: 10px;
        font-weight: 600;
        background: #e3f2fd;
        color: #1976d2;
        margin-top: 6px;
    }

    .pipeline-empty {
        text-align: center;
        padding: 40px 20px;
        color: #6c757d;
        font-style: italic;
    }

    /* SweetAlert modal overrides for stage management */
    .swal-html-container-no-padding .swal2-html-container {
        padding: 0 !important;
        overflow: visible !important;
    }

    .swal2-html-container table.table {
        margin-bottom: 0 !important;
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
                <li class="active">Sales Pipeline</li>
            </ul>

            <div class="nav-search" id="nav-search">
                <span class="input-icon">
                    <button onclick="manageStagesModal()" class="btn btn-info btn-sm" style="margin-right: 5px;">
                        <span class="ace-icon fa fa-cog icon-on-right bigger-110"></span>
                        Manage Stages
                    </button>
                    <a href="index.php?r=crm/opportunities" class="btn btn-default btn-sm">
                        <span class="ace-icon fa fa-list icon-on-right bigger-110"></span>
                        List View
                    </a>
                </span>
            </div>
        </div>

        <div class="page-content">
            <!-- Overall Statistics -->
            <div class="row">
                <div class="col-xs-12 col-sm-6">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h5 class="widget-title">
                                <i class="ace-icon fa fa-line-chart green"></i>
                                Pipeline Overview
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <h4 class="green"><?= $totalOpportunities ?></h4>
                                        <small class="grey">Total Opportunities</small>
                                    </div>
                                    <div class="col-sm-6">
                                        <h4 class="blue">$<?= number_format($totalValue, 0) ?></h4>
                                        <small class="grey">Total Pipeline Value</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xs-12 col-sm-6">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h5 class="widget-title">
                                <i class="ace-icon fa fa-info-circle blue"></i>
                                Quick Stats
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <h4 class="orange"><?= $stageStats['closed_won']['count'] ?></h4>
                                        <small class="grey">Won Deals</small>
                                    </div>
                                    <div class="col-sm-6">
                                        <h4 class="purple"><?= $stageStats['negotiation']['count'] ?></h4>
                                        <small class="grey">In Negotiation</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="hr hr-18 dotted hr-double"></div>

            <!-- Kanban Pipeline Board -->
            <div class="row">
                <div class="col-xs-12">
                    <div class="widget-box">
                        <div class="widget-header">
                            <h4 class="widget-title">
                                <i class="ace-icon fa fa-arrows-h"></i>
                                Sales Pipeline - Kanban Board
                            </h4>
                            <span class="widget-toolbar">
                                <span class="label label-info">
                                    Drag & drop to update stages
                                </span>
                            </span>
                        </div>

                        <div class="widget-body">
                            <div class="widget-main">
                                <div class="pipeline-container">
                                    <?php foreach ($stages as $stage):
                                        $code = $stage['stage_code'];
                                        $color = $stage['color'];
                                        $icon = $stage['stage_icon'];
                                        $name = $stage['stage_name'];
                                    ?>
                                        <!-- <?= $name ?> Column -->
                                        <div class="pipeline-column" data-stage="<?= $code ?>">
                                            <div class="pipeline-header" style="background: <?= $color ?>;">
                                                <div>
                                                    <i class="fa <?= $icon ?>"></i> <?= htmlspecialchars($name) ?>
                                                </div>
                                                <div class="pipeline-stats">
                                                    <?= $stageStats[$code]['count'] ?? 0 ?> |
                                                    $<?= number_format($stageStats[$code]['value'] ?? 0, 0) ?>
                                                </div>
                                            </div>
                                            <div class="pipeline-cards" id="stage-<?= $code ?>">
                                                <?php if (empty($pipeline[$code])): ?>
                                                    <div class="pipeline-empty">No opportunities</div>
                                                <?php else: ?>
                                                    <?php foreach ($pipeline[$code] as $opp): ?>
                                                        <div class="opportunity-card" data-id="<?= $opp['opportunity_id'] ?>">
                                                            <div class="card-title">
                                                                <?= htmlspecialchars($opp['opportunity_name']) ?></div>
                                                            <?php if ($opp['amount']): ?>
                                                                <div class="card-amount">$<?= number_format($opp['amount'], 0) ?></div>
                                                            <?php endif; ?>
                                                            <?php if ($opp['account_name']): ?>
                                                                <div class="card-meta">
                                                                    <i
                                                                        class="fa fa-building"></i><?= htmlspecialchars($opp['account_name']) ?>
                                                                </div>
                                                            <?php endif; ?>
                                                            <?php if ($opp['assigned_user']): ?>
                                                                <div class="card-meta">
                                                                    <i
                                                                        class="fa fa-user"></i><?= htmlspecialchars($opp['assigned_user']) ?>
                                                                </div>
                                                            <?php endif; ?>
                                                            <?php if ($opp['probability'] !== null): ?>
                                                                <span class="card-probability"><?= $opp['probability'] ?>%
                                                                    probability</span>
                                                            <?php endif; ?>
                                                        </div>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- /.page-content -->
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

<script>
    // CSRF token
    var csrfToken = '<?= Yii::$app->request->getCsrfToken() ?>';

    // Initialize drag and drop on all pipeline columns
    document.addEventListener('DOMContentLoaded', function() {
        initDragAndDrop();
    });

    function initDragAndDrop() {
        // Get all pipeline card containers
        var pipelineCards = document.querySelectorAll('.pipeline-cards');

        pipelineCards.forEach(function(cardContainer) {
            new Sortable(cardContainer, {
                group: 'pipeline',
                animation: 150,
                ghostClass: 'sortable-ghost',
                chosenClass: 'sortable-chosen',
                dragClass: 'sortable-drag',
                onEnd: function(evt) {
                    // Get opportunity ID from card
                    var opportunityId = evt.item.getAttribute('data-id');

                    // Get new stage from parent column
                    var newStageContainer = evt.to.id;
                    var newStage = newStageContainer.replace('stage-', '');

                    // Get old stage from original container
                    var oldStageContainer = evt.from.id;
                    var oldStage = oldStageContainer.replace('stage-', '');

                    // Only update if stage actually changed
                    if (oldStage !== newStage) {
                        updateOpportunityStage(opportunityId, newStage, oldStage, evt);
                    }
                }
            });
        });
    }

    function updateOpportunityStage(opportunityId, newStage, oldStage, evt) {
        // Show loading notification
        Swal.fire({
            title: 'Updating...',
            text: 'Moving opportunity to ' + newStage.replace('_', ' '),
            allowOutsideClick: false,
            showConfirmButton: false,
            willOpen: () => {
                Swal.showLoading();
            }
        });

        // Send AJAX request
        $.ajax({
            url: 'index.php?r=crm/update-stage',
            type: 'POST',
            data: {
                opportunity_id: opportunityId,
                stage: newStage,
                _csrf: csrfToken
            },
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Updated!',
                        text: response.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        // Reload to update stats
                        location.reload();
                    });
                } else {
                    // Revert on error
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: response.message
                    });
                    // Move card back
                    document.getElementById('stage-' + oldStage).appendChild(evt.item);
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to update stage'
                });
                // Move card back
                document.getElementById('stage-' + oldStage).appendChild(evt.item);
            }
        });
    }

    // Add custom styles for drag and drop
    var style = document.createElement('style');
    style.innerHTML = `
    .sortable-ghost {
        opacity: 0.4;
        background: #f0f0f0;
    }
    
    .sortable-chosen {
        cursor: move;
    }
    
    .sortable-drag {
        opacity: 0.8;
        transform: rotate(5deg);
    }
    
    .opportunity-card {
        user-select: none;
    }
`;
    document.head.appendChild(style);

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

    // ========================================
    // STAGE MANAGEMENT MODAL
    // ========================================

    function manageStagesModal() {
        // Fetch current stages
        fetch('index.php?r=crm/get-stages')
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showStagesManagementModal(data.stages);
                } else {
                    Swal.fire('Error', 'Failed to load stages', 'error');
                }
            });
    }

    function showStagesManagementModal(stages) {
        let stagesHtml = '<table class="table table-striped" style="font-size: 12px; margin: 0;">';
        stagesHtml +=
            '<thead><tr><th>Order</th><th>Name</th><th>Code</th><th>Color</th><th>Icon</th><th>Actions</th></tr></thead><tbody>';

        stages.forEach(stage => {
            const isSystem = stage.is_system == 1;
            stagesHtml += `
                <tr>
                    <td>${stage.stage_order}</td>
                    <td><strong>${stage.stage_name}</strong></td>
                    <td><code>${stage.stage_code}</code></td>
                    <td><span style="display: inline-block; width: 30px; height: 20px; background: ${stage.stage_color}; border: 1px solid #ddd; border-radius: 3px;"></span></td>
                    <td><i class="fa ${stage.stage_icon}"></i></td>
                    <td>
                        <button onclick='editStageModal(${JSON.stringify(stage)})' class="btn btn-xs btn-info" title="Edit">
                            <i class="fa fa-pencil"></i>
                        </button>
                        ${!isSystem ? `
                        <button onclick="deleteStage(${stage.stage_id}, '${stage.stage_name}')" class="btn btn-xs btn-danger" title="Delete">
                            <i class="fa fa-trash"></i>
                        </button>` : '<span class="label label-default">System</span>'}
                    </td>
                </tr>
            `;
        });

        stagesHtml += '</tbody></table>';

        Swal.fire({
            title: '<i class="fa fa-cog"></i> Manage Pipeline Stages',
            html: stagesHtml +
                '<div style="margin-top: 15px; text-align: left;"><button onclick="addStageModal()" class="btn btn-success btn-sm"><i class="fa fa-plus"></i> Add New Stage</button></div>',
            width: '900px',
            showCloseButton: true,
            showConfirmButton: false,
            customClass: {
                htmlContainer: 'swal-html-container-no-padding'
            }
        });
    }

    function addStageModal() {
        Swal.fire({
            title: '<i class="fa fa-plus-circle"></i> Add New Stage',
            html: `
                <div style="text-align: left;">
                    <div class="form-group">
                        <label>Stage Name <span style="color: red;">*</span></label>
                        <input type="text" id="stage_name" class="form-control" placeholder="e.g., Discovery">
                    </div>
                    <div class="form-group">
                        <label>Stage Code <span style="color: red;">*</span></label>
                        <input type="text" id="stage_code" class="form-control" placeholder="e.g., discovery">
                        <small class="help-block">Lowercase, use underscores instead of spaces</small>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Color</label>
                                <input type="color" id="stage_color" class="form-control" value="#6c757d">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Icon (FontAwesome)</label>
                                <input type="text" id="stage_icon" class="form-control" placeholder="fa-star" value="fa-circle">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Order</label>
                        <input type="number" id="stage_order" class="form-control" value="99">
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea id="stage_description" class="form-control" rows="2"></textarea>
                    </div>
                </div>
            `,
            width: '600px',
            showCancelButton: true,
            confirmButtonText: '<i class="fa fa-save"></i> Save Stage',
            cancelButtonText: 'Cancel',
            preConfirm: () => {
                const name = document.getElementById('stage_name').value;
                const code = document.getElementById('stage_code').value;
                if (!name || !code) {
                    Swal.showValidationMessage('Name and code are required');
                    return false;
                }
                return {
                    stage_name: name,
                    stage_code: code,
                    stage_color: document.getElementById('stage_color').value,
                    stage_icon: document.getElementById('stage_icon').value,
                    stage_order: document.getElementById('stage_order').value,
                    description: document.getElementById('stage_description').value,
                    _csrf: csrfToken
                };
            }
        }).then(result => {
            if (result.isConfirmed) {
                saveStage(result.value);
            }
        });
    }

    function editStageModal(stage) {
        Swal.fire({
            title: '<i class="fa fa-edit"></i> Edit Stage',
            html: `
                <div style="text-align: left;">
                    <div class="form-group">
                        <label>Stage Name <span style="color: red;">*</span></label>
                        <input type="text" id="edit_stage_name" class="form-control" value="${stage.stage_name}">
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Color</label>
                                <input type="color" id="edit_stage_color" class="form-control" value="${stage.stage_color}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Icon (FontAwesome)</label>
                                <input type="text" id="edit_stage_icon" class="form-control" value="${stage.stage_icon}">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Order</label>
                        <input type="number" id="edit_stage_order" class="form-control" value="${stage.stage_order}">
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea id="edit_stage_description" class="form-control" rows="2">${stage.description || ''}</textarea>
                    </div>
                </div>
            `,
            width: '600px',
            showCancelButton: true,
            confirmButtonText: '<i class="fa fa-save"></i> Update Stage',
            cancelButtonText: 'Cancel',
            preConfirm: () => {
                return {
                    stage_id: stage.stage_id,
                    stage_name: document.getElementById('edit_stage_name').value,
                    stage_color: document.getElementById('edit_stage_color').value,
                    stage_icon: document.getElementById('edit_stage_icon').value,
                    stage_order: document.getElementById('edit_stage_order').value,
                    description: document.getElementById('edit_stage_description').value,
                    _csrf: csrfToken
                };
            }
        }).then(result => {
            if (result.isConfirmed) {
                updateStage(result.value);
            }
        });
    }

    function saveStage(data) {
        fetch('index.php?r=crm/save-stage', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: new URLSearchParams(data)
            })
            .then(res => res.json())
            .then(result => {
                if (result.success) {
                    Swal.fire('Success!', result.message, 'success').then(() => location.reload());
                } else {
                    Swal.fire('Error!', result.message, 'error');
                }
            });
    }

    function updateStage(data) {
        fetch('index.php?r=crm/update-pipeline-stage', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: new URLSearchParams(data)
            })
            .then(res => res.json())
            .then(result => {
                if (result.success) {
                    Swal.fire('Success!', result.message, 'success').then(() => location.reload());
                } else {
                    Swal.fire('Error!', result.message, 'error');
                }
            });
    }

    function deleteStage(stageId, stageName) {
        Swal.fire({
            title: 'Delete Stage?',
            text: `Are you sure you want to delete "${stageName}"? This cannot be undone.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then(result => {
            if (result.isConfirmed) {
                fetch('index.php?r=crm/delete-pipeline-stage', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded'
                        },
                        body: new URLSearchParams({
                            stage_id: stageId,
                            _csrf: csrfToken
                        })
                    })
                    .then(res => res.json())
                    .then(result => {
                        if (result.success) {
                            Swal.fire('Deleted!', result.message, 'success').then(() => location.reload());
                        } else {
                            Swal.fire('Error!', result.message, 'error');
                        }
                    });
            }
        });
    }
</script>