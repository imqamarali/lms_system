<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Notice Board';
?>

<style>
/* Grid Layout */
.notices-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 20px;
    margin-bottom: 20px;
}

/* Notice Cards */
.notice-card {
    background: white;
    border-radius: 8px;
    padding: 20px;
    border-left: 4px solid #ddd;
    transition: all 0.3s;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
    cursor: pointer;
    height: 100%;
    display: flex;
    flex-direction: column;
}

.notice-card:hover {
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.15);
    transform: translateY(-4px);
}

.notice-card.priority-urgent {
    border-left-color: #d15b47;
    background: linear-gradient(to right, #fff5f5 0%, white 100%);
}

.notice-card.priority-important {
    border-left-color: #ffb752;
    background: linear-gradient(to right, #fffaf3 0%, white 100%);
}

.notice-card.priority-normal {
    border-left-color: #87b87f;
}

.notice-card.pinned {
    border: 2px solid #478fca;
    border-left-width: 5px;
    background: linear-gradient(to right, #f0f8ff 0%, white 100%);
}

.notice-card.unread {
    box-shadow: 0 2px 8px rgba(77, 171, 247, 0.2);
}

.notice-header {
    margin-bottom: 12px;
    text-align: center;
}

.notice-icon {
    font-size: 32px;
    display: block;
    margin-bottom: 10px;
}

.notice-icon.urgent {
    color: #d15b47;
}

.notice-icon.important {
    color: #ffb752;
}

.notice-icon.normal {
    color: #87b87f;
}

.notice-icon.pinned {
    color: #478fca;
}

.notice-title {
    font-size: 16px;
    font-weight: 600;
    color: #333;
    margin-bottom: 12px;
    line-height: 1.4;
    text-align: center;
    min-height: 45px;
}

.notice-badges {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-bottom: 12px;
    justify-content: center;
}

.notice-description {
    color: #666;
    font-size: 14px;
    line-height: 1.6;
    margin: 12px 0;
    max-height: 120px;
    overflow: hidden;
    text-overflow: ellipsis;
    display: -webkit-box;
    -webkit-line-clamp: 5;
    line-clamp: 5;
    -webkit-box-orient: vertical;
    flex: 1;
}

.notice-meta {
    font-size: 11px;
    color: #999;
    margin-top: 12px;
    padding-top: 12px;
    border-top: 1px solid #f0f0f0;
}

.notice-meta i {
    margin-right: 3px;
}

.notice-meta span {
    display: block;
}

.unread-dot {
    width: 10px;
    height: 10px;
    background: #4dabf7;
    border-radius: 50%;
    display: inline-block;
    margin-right: 8px;
    animation: pulse 2s infinite;
}

@keyframes pulse {

    0%,
    100% {
        opacity: 1;
    }

    50% {
        opacity: 0.5;
    }
}

/* Search and Filter */
.filter-bar {
    background: white;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
}

.search-input {
    position: relative;
}

.search-input i {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #999;
}

.search-input input {
    padding-left: 35px;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 60px 20px;
    color: #999;
}

.empty-state i {
    font-size: 64px;
    margin-bottom: 20px;
    opacity: 0.3;
}

/* Mobile Responsive */
@media (max-width: 991px) {
    .notices-grid {
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 15px;
    }
}

@media (max-width: 767px) {
    .notices-grid {
        grid-template-columns: 1fr;
        gap: 12px;
    }

    .notice-card {
        padding: 15px;
    }

    .notice-header {
        gap: 10px;
    }

    .notice-icon {
        font-size: 24px;
    }

    .notice-title {
        font-size: 16px;
    }

    .notice-description {
        font-size: 13px;
    }

    .notice-meta {
        gap: 10px;
        font-size: 11px;
    }

    .filter-bar {
        padding: 12px;
    }

    .filter-bar .form-control {
        margin-bottom: 10px;
    }
}

@media (max-width: 480px) {
    .notice-card {
        padding: 12px;
        border-radius: 6px;
    }

    .notice-title {
        font-size: 14px;
    }

    .notice-description {
        font-size: 12px;
    }

    .notice-badges .label {
        font-size: 9px;
        padding: 2px 6px;
    }

    .notice-meta {
        flex-direction: column;
        gap: 5px;
    }
}
</style>

<div class="main-content">
    <div class="main-content-inner">


        <div class="row">
            <div class="col-xs-12">
                <!-- Page Header -->
                <div class="page-header">
                    <h1>
                        <i class="ace-icon fa fa-bullhorn blue"></i> Notice Board
                    </h1>
                </div>

                <!-- Search and Filter Bar -->
                <div class="filter-bar">
                    <div class="row">
                        <div class="col-xs-6 col-sm-3">
                            <select id="categoryFilter" class="form-control">
                                <option value="">All Categories</option>
                                <option value="general">General</option>
                                <option value="academic">Academic</option>
                                <option value="events">Events</option>
                                <option value="exams">Exams</option>
                                <option value="reminders">Reminders</option>
                                <option value="holiday">Holiday</option>
                                <option value="homework">Homework</option>
                            </select>
                        </div>
                        <div class="col-xs-6 col-sm-2">
                            <select id="priorityFilter" class="form-control">
                                <option value="">All Priority</option>
                                <option value="urgent">Urgent</option>
                                <option value="important">Important</option>
                                <option value="normal">Normal</option>
                            </select>
                        </div>
                        <div class="col-xs-6 col-sm-2">
                            <button class="btn btn-info btn-block btn-sm" onclick="resetFilters()">
                                <i class="ace-icon fa fa-refresh"></i> Reset
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Results Info -->
                <div class="clearfix" style="margin-bottom: 15px;">
                    <span class="text-muted">
                        <i class="fa fa-info-circle"></i>
                        Showing <strong id="resultsCount"><?= count($notices) ?></strong> notices
                    </span>
                </div>

                <!-- Notices Grid -->
                <?php if (empty($notices)): ?>
                <div class="empty-state">
                    <i class="ace-icon fa fa-bullhorn"></i>
                    <h3>No Notices Available</h3>
                    <p>There are no notices for you at this time.</p>
                </div>
                <?php else: ?>
                <div id="noticesList" class="notices-grid">
                    <?php foreach ($notices as $notice): ?>
                    <div class="notice-card priority-<?= $notice['priority'] ?> <?= $notice['is_pinned'] ? 'pinned' : '' ?> <?= !$notice['is_read'] ? 'unread' : '' ?>"
                        data-category="<?= strtolower($notice['category']) ?>"
                        data-priority="<?= strtolower($notice['priority']) ?>"
                        data-title="<?= strtolower(Html::encode($notice['title'])) ?>"
                        data-description="<?= strtolower(Html::encode(strip_tags($notice['description']))) ?>"
                        onclick="markAsRead(<?= $notice['id'] ?>, this)">

                        <div class="notice-header">
                            <?php if ($notice['is_pinned']): ?>
                            <i class="notice-icon pinned fa fa-thumb-tack"></i>
                            <?php else: ?>
                            <i class="notice-icon <?= $notice['priority'] ?> fa fa-bullhorn"></i>
                            <?php endif; ?>
                        </div>

                        <div class="notice-title">
                            <?php if (!$notice['is_read']): ?>
                            <span class="unread-dot"></span>
                            <?php endif; ?>
                            <?= Html::encode($notice['title']) ?>
                        </div>

                        <div class="notice-badges" style="justify-content: center; margin-bottom: 10px;">
                            <?php if ($notice['is_pinned']): ?>
                            <span class="label label-info">
                                <i class="fa fa-thumb-tack"></i> PINNED
                            </span>
                            <?php endif; ?>

                            <span
                                class="label <?= $notice['priority'] == 'urgent' ? 'label-danger' : ($notice['priority'] == 'important' ? 'label-warning' : 'label-success') ?>">
                                <?= strtoupper($notice['priority']) ?>
                            </span>

                            <span class="label label-primary">
                                <?= ucfirst($notice['category']) ?>
                            </span>

                            <?php if (!$notice['is_read']): ?>
                            <span class="label label-info">NEW</span>
                            <?php endif; ?>
                        </div>

                        <div class="notice-description">
                            <?= nl2br(Html::encode(mb_substr($notice['description'], 0, 150))) ?>
                            <?= mb_strlen($notice['description']) > 150 ? '...' : '' ?>
                        </div>

                        <?php if ($notice['attachment_path']): ?>
                        <div style="margin: 12px 0; text-align: center;">
                            <a href="<?= Yii::getAlias('@web') . '/' . $notice['attachment_path'] ?>" target="_blank"
                                class="btn btn-xs btn-info" onclick="event.stopPropagation()">
                                <i class="ace-icon fa fa-paperclip"></i> Attachment
                            </a>
                        </div>
                        <?php endif; ?>

                        <div class="notice-meta" style="margin-top: auto;">
                            <span style="display: block; text-align: center; margin-bottom: 5px;">
                                <i class="ace-icon fa fa-user"></i>
                                <?= Html::encode($notice['created_by_name']) ?>
                            </span>
                            <span style="display: block; text-align: center;">
                                <i class="ace-icon fa fa-calendar"></i>
                                <?= date('M d, Y', strtotime($notice['created_at'])) ?>
                            </span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- No Results Message -->
                <div id="noResults" class="empty-state" style="display: none;">
                    <i class="ace-icon fa fa-search"></i>
                    <h3>No Notices Found</h3>
                    <p>Try adjusting your search or filter criteria</p>
                </div>

            </div>
        </div>

    </div>
</div>

<script>
// Real-time search and filter
function applyFilters() {
    const category = $('#categoryFilter').val().toLowerCase();
    const priority = $('#priorityFilter').val().toLowerCase();

    let visibleCount = 0;

    $('.notice-card').each(function() {
        const $card = $(this);
        const title = $card.data('title');
        const description = $card.data('description');
        const cardCategory = $card.data('category');
        const cardPriority = $card.data('priority');

        // Search filter
        let matchesSearch = true;

        // Category filter
        let matchesCategory = !category || cardCategory === category;

        // Priority filter
        let matchesPriority = !priority || cardPriority === priority;

        // Show/hide based on filters
        if (matchesSearch && matchesCategory && matchesPriority) {
            $card.show();
            visibleCount++;
        } else {
            $card.hide();
        }
    });

    // Update results count
    $('#resultsCount').text(visibleCount);

    // Show/hide no results message
    if (visibleCount === 0) {
        $('#noResults').show();
    } else {
        $('#noResults').hide();
    }
}

// Reset filters
function resetFilters() {
    $('#searchInput').val('');
    $('#categoryFilter').val('');
    $('#priorityFilter').val('');
    applyFilters();
}

// Mark notice as read
function markAsRead(noticeId, element) {
    // Only mark as read if it's currently unread
    if (!$(element).hasClass('unread')) {
        return;
    }

    // Send AJAX request to mark as read
    $.ajax({
        url: '<?= Url::to(['student/mark-notice-read']) ?>',
        type: 'POST',
        data: {
            notice_id: noticeId
        },
        success: function(response) {
            if (response.success) {
                // Remove unread styling from the notice card
                $(element).removeClass('unread');
                $(element).find('.unread-dot').remove();
                $(element).find('.label:contains("NEW")').remove();

                // Update navbar badge count
                const navbarBadge = $('.unread-notice-badge');
                if (navbarBadge.length > 0) {
                    const currentCount = parseInt(navbarBadge.text().replace('+', ''));
                    const newCount = currentCount - 1;

                    if (newCount > 0) {
                        // Update badge with new count
                        navbarBadge.text(newCount > 99 ? '99+' : newCount);
                        navbarBadge.attr('title', newCount + ' unread notice' + (newCount > 1 ? 's' : ''));
                    } else {
                        // Remove badge when count reaches 0
                        navbarBadge.fadeOut(300, function() {
                            $(this).remove();
                        });
                    }
                }
            }
        },
        error: function() {
            console.error('Error marking notice as read');
        }
    });
}

// Real-time search on keyup
$('#searchInput').on('keyup', applyFilters);

// Apply filters on dropdown change
$('#categoryFilter, #priorityFilter').on('change', applyFilters);

// Scroll to top button (for mobile)
$(window).scroll(function() {
    if ($(this).scrollTop() > 300) {
        if ($('#scrollTop').length === 0) {
            $('body').append(
                '<button id="scrollTop" style="position: fixed; bottom: 20px; right: 20px; z-index: 999; background: #478fca; color: white; border: none; border-radius: 50%; width: 45px; height: 45px; box-shadow: 0 2px 8px rgba(0,0,0,0.2); cursor: pointer; display: none;">' +
                '<i class="ace-icon fa fa-arrow-up"></i>' +
                '</button>'
            );
            $('#scrollTop').fadeIn().click(function() {
                $('html, body').animate({
                    scrollTop: 0
                }, 600);
            });
        } else {
            $('#scrollTop').fadeIn();
        }
    } else {
        $('#scrollTop').fadeOut();
    }
});
</script>