<?php

use yii\widgets\LinkPager;

?>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Home</a>
                </li>
                <li class="active">Online Courses Dashboard</li>
            </ul>
        </div>

        <div class="page-content">
            <div class="vspace-6-sm"></div>

            <!-- Quick Actions -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="widget-box">
                        <div class="widget-header">
                            <h4 class="widget-title lighter smaller">
                                <i class="ace-icon fa fa-bolt"></i>
                                Quick Actions
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-8">
                                <div class="btn-group" style="margin-bottom: 10px;">
                                    <a href="<?= \yii\helpers\Url::to(['onlinecourses/courses']) ?>"
                                        class="btn btn-primary">
                                        <i class="ace-icon fa fa-book"></i>
                                        All Courses
                                    </a>
                                    <a href="<?= \yii\helpers\Url::to(['onlinecourses/enrollments']) ?>"
                                        class="btn btn-info">
                                        <i class="ace-icon fa fa-users"></i>
                                        Enrollments
                                    </a>
                                    <button type="button" class="btn btn-success" onclick="showCreateCourseModal()">
                                        <i class="ace-icon fa fa-plus"></i>
                                        Create Course
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="row">
                <!-- Total Courses -->
                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h5 class="widget-title">
                                <i class="ace-icon fa fa-book"></i>
                                Total Courses
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="blue">
                                    <?= number_format($stats['total_courses']) ?>
                                </h3>
                                <small class="grey">All courses in system</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Active Courses -->
                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h5 class="widget-title">
                                <i class="ace-icon fa fa-check-circle"></i>
                                Active Courses
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="green">
                                    <?= number_format($stats['active_courses']) ?>
                                </h3>
                                <small class="grey">Currently available</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Enrollments -->
                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h5 class="widget-title">
                                <i class="ace-icon fa fa-users"></i>
                                Total Enrollments
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="orange">
                                    <?= number_format($stats['total_enrollments']) ?>
                                </h3>
                                <small class="grey">
                                    <?= number_format($stats['student_enrollments'] ?? 0) ?> students,
                                    <?= number_format($stats['guest_enrollments'] ?? 0) ?> guests
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Active Students -->
                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h5 class="widget-title">
                                <i class="ace-icon fa fa-user-graduate"></i>
                                Active Students
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-6">
                                <h3 class="purple">
                                    <?= number_format($stats['active_students']) ?>
                                </h3>
                                <small class="grey">Enrolled students</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Courses Section -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="widget-box">
                        <div class="widget-header widget-header-blue">
                            <h4 class="widget-title">
                                <i class="ace-icon fa fa-clock-o"></i>
                                Recent Courses
                            </h4>
                            <div class="widget-toolbar">
                                <a href="<?= \yii\helpers\Url::to(['onlinecourses/courses']) ?>"
                                    class="btn btn-sm btn-white">
                                    <i class="ace-icon fa fa-arrow-right"></i>
                                    View All
                                </a>
                            </div>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main padding-8">
                                <?php if (!empty($recent_courses)): ?>
                                    <table id="simple-table" class="table table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th><i class="ace-icon fa fa-book"></i> Course Title</th>
                                                <th><i class="ace-icon fa fa-user"></i> Instructor</th>
                                                <th class="center"><i class="ace-icon fa fa-users"></i> Enrollments</th>
                                                <th class="center"><i class="ace-icon fa fa-info-circle"></i> Status</th>
                                                <th><i class="ace-icon fa fa-calendar"></i> Created</th>
                                                <th class="center"><i class="ace-icon fa fa-cog"></i> Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($recent_courses as $course): ?>
                                                <tr>
                                                    <td>
                                                        <strong><?= htmlspecialchars($course['course_title'] ?? 'N/A') ?></strong>
                                                        <?php if (!empty($course['course_code'])): ?>
                                                            <br><small
                                                                class="text-muted"><?= htmlspecialchars($course['course_code']) ?></small>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?= htmlspecialchars($course['instructor_name'] ?? 'N/A') ?></td>
                                                    <td class="center">
                                                        <span class="badge badge-info">
                                                            <?= number_format($course['enrollment_count'] ?? 0) ?>
                                                        </span>
                                                    </td>
                                                    <td class="center">
                                                        <?php
                                                        $status = $course['status'] ?? 'inactive';
                                                        $badgeClass = $status === 'active' ? 'label label-success' : 'label label-warning';
                                                        ?>
                                                        <span class="<?= $badgeClass ?>">
                                                            <?= ucfirst($status) ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <?php if (!empty($course['created_at'])): ?>
                                                            <?= date('d M Y', strtotime($course['created_at'])) ?>
                                                        <?php else: ?>
                                                            N/A
                                                        <?php endif; ?>
                                                    </td>
                                                    <td class="center">
                                                        <div class="btn-group">
                                                            <a href="<?= \yii\helpers\Url::to(['onlinecourses/enrollments', 'course_id' => $course['course_id']]) ?>"
                                                                class="btn btn-xs btn-info" title="View Enrollments">
                                                                <i class="ace-icon fa fa-eye"></i>
                                                            </a>
                                                            <button type="button" class="btn btn-xs btn-success"
                                                                onclick="viewCourseDetails(<?= $course['course_id'] ?>)"
                                                                title="View Details">
                                                                <i class="ace-icon fa fa-info-circle"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                <?php else: ?>
                                    <div class="alert alert-info">
                                        <i class="ace-icon fa fa-info-circle"></i>
                                        <strong>No Courses Found</strong>
                                        <br>
                                        Start by creating your first online course
                                        <br><br>
                                        <button type="button" class="btn btn-primary" onclick="showCreateCourseModal()">
                                            <i class="ace-icon fa fa-plus"></i>
                                            Create Course
                                        </button>
                                    </div>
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
<script>
    function showCreateCourseModal() {
        Swal.fire({
            title: 'Create New Course',
            html: `
            <form id="courseForm">
                <div class="form-group">
                    <label>Course Title *</label>
                    <input type="text" class="form-control" name="course_title" required>
                </div>
                <div class="form-group">
                    <label>Course Code</label>
                    <input type="text" class="form-control" name="course_code">
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea class="form-control" name="description" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label>Access Type</label>
                    <select class="form-control" name="access_type">
                        <option value="students">Students Only</option>
                        <option value="guests">Guests Only</option>
                        <option value="both">Both</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select class="form-control" name="status">
                        <option value="draft">Draft</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </form>
        `,
            showCancelButton: true,
            confirmButtonText: 'Create Course',
            cancelButtonText: 'Cancel',
            preConfirm: () => {
                const form = document.getElementById('courseForm');
                const formData = new FormData(form);
                const data = Object.fromEntries(formData);

                return fetch('<?= \yii\helpers\Url::to(["onlinecourses/save-course"]) ?>', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: Object.keys(data).map(key => encodeURIComponent(key) + '=' +
                                encodeURIComponent(data[key] || '')).join('&') +
                            '&<?= Yii::$app->request->csrfParam ?>=<?= Yii::$app->request->csrfToken ?>'
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        return response.json();
                    })
                    .then(result => {
                        if (!result.success) {
                            throw new Error(result.message || 'Failed to create course');
                        }
                        return result;
                    })
                    .catch(error => {
                        throw new Error(error.message || 'An error occurred');
                    });
            }
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire('Success!', 'Course created successfully', 'success').then(() => {
                    location.reload();
                });
            }
        }).catch(error => {
            Swal.fire('Error!', error.message, 'error');
        });
    }

    function viewCourseDetails(courseId) {
        fetch('<?= \yii\helpers\Url::to(["onlinecourses/get-course-details"]) ?>?course_id=' + courseId)
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    const course = result.course;
                    Swal.fire({
                        title: course.course_title,
                        html: `
                        <div style="text-align: left;">
                            <p><strong>Course Code:</strong> ${course.course_code || 'N/A'}</p>
                            <p><strong>Instructor:</strong> ${course.instructor_name || 'N/A'}</p>
                            <p><strong>Status:</strong> <span class="label label-${course.status === 'active' ? 'success' : 'warning'}">${course.status}</span></p>
                            <p><strong>Access Type:</strong> ${course.access_type}</p>
                            <p><strong>Enrollments:</strong> ${result.enrollment_count}</p>
                            <p><strong>Modules:</strong> ${result.modules.length}</p>
                            ${course.description ? '<p><strong>Description:</strong> ' + course.description + '</p>' : ''}
                        </div>
                    `,
                        width: '600px'
                    });
                } else {
                    Swal.fire('Error!', result.message, 'error');
                }
            });
    }
</script>