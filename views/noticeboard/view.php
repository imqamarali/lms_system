<?php

use yii\helpers\Html;
use yii\helpers\Url;
?>

<style>
    .notice-detail-box {
        background: white;
        padding: 30px;
        border-radius: 8px;
        /* box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); */
    }

    .notice-header {
        border-bottom: 3px solid #3c8dbc;
        padding-bottom: 20px;
        margin-bottom: 30px;
    }

    .notice-title {
        font-size: 28px;
        font-weight: bold;
        color: #333;
        margin-bottom: 15px;
    }

    .notice-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        font-size: 14px;
        color: #666;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .notice-description {
        font-size: 16px;
        line-height: 1.8;
        color: #444;
        margin: 30px 0;
        white-space: pre-wrap;
    }

    .info-box {
        background: #f9f9f9;
        padding: 15px;
        border-radius: 5px;
        margin: 20px 0;
    }

    .info-row {
        display: flex;
        padding: 10px 0;
        border-bottom: 1px solid #eee;
    }

    .info-row:last-child {
        border-bottom: none;
    }

    .info-label {
        font-weight: bold;
        width: 200px;
        color: #555;
    }

    .info-value {
        flex-grow: 1;
        color: #333;
    }

    .attachment-box {
        background: #e8f4f8;
        padding: 15px;
        border-radius: 5px;
        border-left: 4px solid #3c8dbc;
    }

    .target-list {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 10px;
    }

    .target-badge {
        background: #3c8dbc;
        color: white;
        padding: 5px 12px;
        border-radius: 15px;
        font-size: 13px;
    }

    /* Action buttons in breadcrumbs - icon only, no background */
    .widget-toolbar .btn-group {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .widget-toolbar .btn {
        background: none !important;
        border: none !important;
        box-shadow: none !important;
        padding: 5px 8px;
        font-size: 18px;
        color: #555;
        transition: all 0.2s;
    }

    .widget-toolbar .btn:hover {
        color: #333;
        transform: scale(1.1);
    }

    .widget-toolbar .btn.btn-warning:hover {
        color: #f39c12;
    }

    .widget-toolbar .btn.btn-danger:hover {
        color: #d15b47;
    }

    .widget-toolbar .btn .btn-text {
        display: none;
    }

    /* Mobile Responsive Styles */
    @media (max-width: 767px) {
        .notice-detail-box {
            padding: 15px;
        }

        .notice-title {
            font-size: 20px;
        }

        .notice-meta {
            gap: 10px;
            font-size: 12px;
        }

        .notice-description {
            font-size: 14px;
            line-height: 1.6;
            margin: 20px 0;
        }

        .info-row {
            flex-direction: column;
            padding: 8px 0;
        }

        .info-label {
            width: 100%;
            margin-bottom: 5px;
            font-size: 13px;
        }

        .info-value {
            font-size: 13px;
        }

        .target-badge {
            font-size: 11px;
            padding: 4px 10px;
        }

        .attachment-box {
            padding: 12px;
        }

        .attachment-box>div {
            flex-direction: column !important;
            gap: 10px !important;
        }

        .attachment-box .fa-3x {
            font-size: 2em !important;
        }

        .widget-toolbar .btn {
            font-size: 16px;
            padding: 4px 6px;
        }

        .widget-toolbar .btn-group {
            gap: 5px;
        }
    }

    @media (max-width: 480px) {
        .notice-detail-box {
            padding: 12px;
        }

        .notice-title {
            font-size: 18px;
        }

        .notice-meta {
            gap: 8px;
        }

        .meta-item {
            font-size: 11px;
        }

        .info-box {
            padding: 12px;
        }

        .info-label,
        .info-value {
            font-size: 12px;
        }
    }
</style>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="<?= Url::to(['site/index']) ?>">Home</a>
                </li>
                <li>
                    <a href="<?= Url::to(['noticeboard/index']) ?>">Noticeboard</a>
                </li>
                <li class="active">View Notice</li>
            </ul>

            <div class="widget-toolbar">
                <div class="btn-group">
                    <a href="<?= Url::to(['noticeboard/index']) ?>" class="btn" title="Back to List">
                        <i class="ace-icon fa fa-arrow-left"></i>
                    </a>
                    <?php if ($permissions): ?>
                        <a href="<?= Url::to(['noticeboard/edit', 'id' => $notice['id']]) ?>" class="btn btn-warning"
                            title="Edit Notice">
                            <i class="ace-icon fa fa-pencil"></i>
                        </a>
                        <button onclick="deleteNotice(<?= $notice['id'] ?>)" class="btn btn-danger" title="Delete Notice">
                            <i class="ace-icon fa fa-trash-o"></i>
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-xs-12">

                    <!-- Flash Messages -->
                    <?php if (Yii::$app->session->hasFlash('success')): ?>
                        <div class="alert alert-success alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                            <i class="ace-icon fa fa-check"></i>
                            <?= Yii::$app->session->getFlash('success') ?>
                        </div>
                    <?php endif; ?>

                    <!-- Notice Detail -->
                    <div class="notice-detail-box">
                        <!-- Header -->
                        <div class="notice-header">
                            <div class="notice-title">
                                <?php if ($notice['is_pinned']): ?>
                                    <i class="fa fa-thumb-tack" style="color: #3c8dbc;"></i>
                                <?php endif; ?>
                                <?= Html::encode($notice['title']) ?>
                            </div>

                            <div class="notice-meta">
                                <div class="meta-item">
                                    <i class="fa fa-tag"></i>
                                    <span
                                        class="label label-<?= $notice['priority'] == 'urgent' ? 'danger' : ($notice['priority'] == 'important' ? 'warning' : 'success') ?>">
                                        <?= strtoupper($notice['priority']) ?>
                                    </span>
                                </div>

                                <div class="meta-item">
                                    <i class="fa fa-folder"></i>
                                    <span class="label label-info"><?= strtoupper($notice['category']) ?></span>
                                </div>

                                <div class="meta-item">
                                    <i class="fa fa-user"></i>
                                    <strong><?= Html::encode($notice['created_by_name']) ?></strong>
                                </div>

                                <div class="meta-item">
                                    <i class="fa fa-calendar"></i>
                                    <?= date('F d, Y', strtotime($notice['created_at'])) ?>
                                </div>

                                <div class="meta-item">
                                    <i class="fa fa-eye"></i>
                                    <?= $notice['views_count'] ?> views
                                </div>

                                <div class="meta-item">
                                    <?php if ($notice['is_active']): ?>
                                        <span class="label label-success">
                                            <i class="fa fa-check-circle"></i> ACTIVE
                                        </span>
                                    <?php else: ?>
                                        <span class="label label-default">
                                            <i class="fa fa-times-circle"></i> INACTIVE
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="notice-description">
                            <?= nl2br(Html::encode($notice['description'])) ?>
                        </div>

                        <!-- Information Box -->
                        <div class="info-box">
                            <h4 style="margin-top: 0;">
                                <i class="fa fa-info-circle"></i> Notice Information
                            </h4>

                            <div class="info-row">
                                <div class="info-label">
                                    <i class="fa fa-calendar-check-o"></i> Start Date:
                                </div>
                                <div class="info-value">
                                    <?= date('F d, Y', strtotime($notice['start_date'])) ?>
                                </div>
                            </div>

                            <?php if ($notice['end_date']): ?>
                                <div class="info-row">
                                    <div class="info-label">
                                        <i class="fa fa-calendar-times-o"></i> End Date:
                                    </div>
                                    <div class="info-value">
                                        <?= date('F d, Y', strtotime($notice['end_date'])) ?>
                                        <?php
                                        $today = new DateTime();
                                        $endDate = new DateTime($notice['end_date']);
                                        if ($endDate < $today) {
                                            echo ' <span class="label label-danger">EXPIRED</span>';
                                        } else {
                                            $diff = $today->diff($endDate);
                                            echo ' <span class="label label-info">' . $diff->days . ' days remaining</span>';
                                        }
                                        ?>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="info-row">
                                    <div class="info-label">
                                        <i class="fa fa-calendar-times-o"></i> End Date:
                                    </div>
                                    <div class="info-value">
                                        <span class="label label-success">No expiration</span>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <div class="info-row">
                                <div class="info-label">
                                    <i class="fa fa-users"></i> Target Audience:
                                </div>
                                <div class="info-value">
                                    <span
                                        class="label label-primary"><?= strtoupper($notice['target_audience']) ?></span>

                                    <?php if ($notice['target_audience'] === 'specific'): ?>
                                        <div class="target-list">
                                            <?php if (!empty($targetClasses)): ?>
                                                <div style="width: 100%; margin-top: 10px;">
                                                    <strong>Classes:</strong>
                                                    <?php foreach ($targetClasses as $class): ?>
                                                        <span class="target-badge">
                                                            <i class="fa fa-graduation-cap"></i>
                                                            <?= Html::encode($class['class_name']) ?>
                                                        </span>
                                                    <?php endforeach; ?>
                                                </div>
                                            <?php endif; ?>

                                            <?php if (!empty($targetSections)): ?>
                                                <div style="width: 100%; margin-top: 10px;">
                                                    <strong>Sections:</strong>
                                                    <?php foreach ($targetSections as $section): ?>
                                                        <span class="target-badge" style="background: #00a65a;">
                                                            <i class="fa fa-sitemap"></i>
                                                            <?= Html::encode($section['section_name']) ?>
                                                        </span>
                                                    <?php endforeach; ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="info-row">
                                <div class="info-label">
                                    <i class="fa fa-clock-o"></i> Last Updated:
                                </div>
                                <div class="info-value">
                                    <?= date('F d, Y g:i A', strtotime($notice['updated_at'])) ?>
                                </div>
                            </div>
                        </div>

                        <!-- Attachment -->
                        <?php if ($notice['attachment_path']): ?>
                            <div class="attachment-box">
                                <h4 style="margin-top: 0;">
                                    <i class="fa fa-paperclip"></i> Attachment
                                </h4>
                                <div style="display: flex; align-items: center; gap: 15px;">
                                    <i class="fa fa-file-o fa-3x" style="color: #3c8dbc;"></i>
                                    <div style="flex-grow: 1;">
                                        <strong><?= Html::encode($notice['attachment_name']) ?></strong>
                                        <br>
                                        <a href="<?= Yii::getAlias('@web') . '/' . $notice['attachment_path'] ?>"
                                            target="_blank" class="btn btn-sm btn-primary" style="margin-top: 5px;">
                                            <i class="fa fa-download"></i> Download Attachment
                                        </a>
                                        <a href="<?= Yii::getAlias('@web') . '/' . $notice['attachment_path'] ?>"
                                            target="_blank" class="btn btn-sm btn-info" style="margin-top: 5px;">
                                            <i class="fa fa-eye"></i> View
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Auto-dismiss flash messages
    $(document).ready(function() {
        setTimeout(function() {
            $('.alert-dismissible').fadeOut('slow', function() {
                $(this).remove();
            });
        }, 5000);
    });

    // Delete notice with SweetAlert
    function deleteNotice(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                // Show loading
                Swal.fire({
                    title: 'Deleting...',
                    text: 'Please wait',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: '<?= Url::to(['noticeboard/delete']) ?>',
                    type: 'POST',
                    data: {
                        id: id
                    },
                    success: function() {
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: 'Notice has been deleted.',
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.href = '<?= Url::to(['noticeboard/index']) ?>';
                        });
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'There was an error deleting the notice.',
                            confirmButtonText: 'OK'
                        });
                    }
                });
            }
        });
    }
</script>