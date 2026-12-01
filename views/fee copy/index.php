<?php
// Assuming $info contains the data you fetched and processed from the database

use yii\helpers\Html;

?>
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Fee Collection</a>
                </li>
                <li class="active">Fee Structure</li>
            </ul>

        </div>

        <div class="page-content">

            <!-- Flash Messages -->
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
                <button type="button" class="close" data-dismiss="alert">
                    <i class="ace-icon fa fa-times"></i>
                </button>
                <?= Yii::$app->session->getFlash('error') ?>
            </div>
            <?php endif; ?>
            <!-- Table Section -->
            <div class="widget-box">
                <div class="widget-header">
                    <h4 class="widget-title lighter smaller">
                        Fee Structure
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        <?php echo $session['session_name'] ?? 'N/A' ?>
                    </h4>

                    <div id="assign-fee-button" class="widget-toolbar"
                        style="display: none; font-weight: bold; letter-spacing: 1px; cursor: pointer"
                        onclick="postAsZForm()">
                        Assign Fee
                    </div>

                    <form method="post" action="#" style="display: contents;">

                        <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />
                        <input type="hidden" name="for" value="search" />
                        <div class="widget-toolbar">

                            <button type="submit" class="ace-icon fa fa-search icon-on-right bigger-110"
                                style="cursor: pointer; background: transparent; border: none;"></button>

                        </div>
                        <div class="widget-toolbar">
                            <select class="chosen-select" data-placeholder="Category" name="category">
                                <option value="">Select Category</option>
                                <?php foreach ($student_categories as $category): ?>
                                <option value="<?= htmlspecialchars($category['id']) ?>"
                                    <?= isset($_POST['category']) && $_POST['category'] == $category['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($category['name']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="widget-toolbar">
                            <select class="chosen-select" data-placeholder="Section" name="section">
                                <option value="">Select Section</option>
                                <?php foreach ($sections as $section): ?>
                                <option value="<?= htmlspecialchars($section['id']) ?>"
                                    <?= isset($_POST['section']) && $_POST['section'] == $section['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($section['section_name']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="widget-toolbar">
                            <select class="chosen-select" data-placeholder="Class" name="class">
                                <option value="">Select Class</option>
                                <?php foreach ($classes as $class): ?>
                                <option value="<?= htmlspecialchars($class['id']) ?>"
                                    <?= isset($_POST['class']) && $_POST['class'] == $class['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($class['class_name']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </form>

                </div>

                <? //= json_encode($fee_structure) 
                ?>
                <table id="permissions-table" class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Class Name</th>
                            <th>Sections</th>
                            <th>Fee Group Name</th>
                            <!-- <th>Fee Codes</th> -->
                            <th>Total Fee Received</th>
                            <th>Fee Paying Students</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($summary_data as $class): ?>
                        <tr>
                            <td>
                                <form action="index.php?r=students/index" method="POST" style="display: inline;">
                                    <input type="hidden" name="class" value="<?= $class['class_id'] ?>">
                                    <button type="submit" class="btn btn-link p-0" style="font-size: small;">
                                        <?= $class['class_name'] ?> (<?= $class['total_students'] ?> Students)
                                    </button>
                                </form>
                            </td>

                            <td>
                                <ul>
                                    <?php foreach ($class['sections'] as $section): ?>

                                    <form action="index.php?r=students/index" method="POST" style="display: inline;">
                                        <input type="hidden" name="class" value="<?= $class['class_id'] ?>">
                                        <input type="hidden" name="section" value="<?= $section['id'] ?>">
                                        <button type="submit" class="btn btn-link p-0" style="font-size: small;">
                                            <li><?= $section['name'] ?> (<?= $section['total_students'] ?> students)
                                            </li>
                                        </button>
                                    </form>
                                    <?php endforeach; ?>
                                </ul>
                            </td>
                            <td>
                                <form action="index.php?r=fee/master" method="POST" style="display: inline;">
                                    <input type="hidden" name="_csrf"
                                        value="<?= Yii::$app->request->getCsrfToken() ?>" />
                                    <input type="hidden" name="fee_group_id" value="<?= $class['fee_group_id'] ?>">
                                    <input type="hidden" name="search" value="1">
                                    <button type="submit" class="btn btn-link p-0" style="font-size: small;">
                                        <?= $class['fee_group_name'] ?>
                                    </button>
                                </form>
                            </td>

                            <!-- <td>
                                    <button class="btn btn-sm btn-primary show-codes-btn"
                                        onclick="toggleFeeCodes(this)">Show</button>
                                    <ul class="fee-codes-list" style="display: none;">
                                        <?php foreach (explode(',', $class['fee_codes']) as $fee_code): ?>
                                            <li><?= ucfirst(str_replace('-', ' ', $fee_code)) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </td> -->

                            <td><?= Yii::$app->formatter->asCurrency($class['total_amount_received'], 'PKR') ?></td>
                            <td><?= $class['total_fee_students'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

            </div><!-- /.page-content -->


        </div>
    </div>
</div>
<script>
function toggleFeeCodes(button) {
    const feeCodesList = button.nextElementSibling; // Select the adjacent <ul> element
    if (feeCodesList.style.display === "none") {
        feeCodesList.style.display = "block";
        button.textContent = "Hide"; // Change button text
    } else {
        feeCodesList.style.display = "none";
        button.textContent = "Show"; // Change button text back
    }
}
</script>