<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Human Resource</a>
                </li>
                <li class="active">Attendance</li>
            </ul>
        </div>
        <?php
        $selected_role = $filter['user_role'] ?? null;
        $class_id = $filter['class'] ?? null;
        $section_id = $filter['section'] ?? null;
        $date = $filter['date'] ?? date('Y-m-d');
        ?>

        <script>
            document.addEventListener("DOMContentLoaded", function() {
                <?php if ($class_id) { ?>
                    document.getElementById("class_div").style.display = "";
                    document.getElementById("class").value = "<?= htmlspecialchars($class_id, ENT_QUOTES, 'UTF-8') ?>";
                <?php } ?>

                <?php if ($section_id) { ?>
                    document.getElementById("section_div").style.display = "";
                    document.getElementById("section").value =
                        "<?= htmlspecialchars($section_id, ENT_QUOTES, 'UTF-8') ?>";
                <?php } ?>
            });
        </script>

        <div class="page-content" style="padding: 0;">
            <div class="col-sm-16" style="padding: 0;">
                <div class="widget-header" style="padding: 0; display: flex;">
                    <form method="post" action="index.php?r=humanresource/attendancereport" style="display: contents;">
                        <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>">
                        <input type="hidden" name="incoming" value="true">
                        <div class="widget-toolbar" style="padding: 8px 10px; width: 200px;">
                            <select class="chosen-select" data-placeholder="User Role" id="role" name="user_role"
                                onchange="changeRole()" required>
                                <option value="">User Roles</option>
                                <?php foreach ($roles as $role): ?>
                                    <option value="<?= htmlspecialchars($role['id']) ?>"
                                        <?php echo ($role['id'] === $selected_role) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($role['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="widget-toolbar" style="padding: 8px 10px;width: 14%; display: none" id="class_div">
                            <select class="chosen-select" data-placeholder="Class" name="class" id="class">
                                <option value="">Select Class</option>
                                <?php foreach ($classes as $class): ?>
                                    <option value="<?= htmlspecialchars($class['id']) ?>"
                                        <?= isset($class_id) && $class_id == $class['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($class['class_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="widget-toolbar" style="padding: 8px 10px;width: 14%;display:none " id="section_div">
                            <select class="chosen-select" data-placeholder="Section" name="section">
                                <option value="">Select Section</option>
                                <?php foreach ($sections as $section): ?>
                                    <option value="<?= htmlspecialchars($section['id']) ?>"
                                        <?= isset($section_id) && $section_id == $section['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($section['section_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="widget-toolbar" style="padding: 8px 10px; width: 200px;">

                            <input class="form-control" value="<?= $date ?>" name="attendance_date" type="date"
                                data-date-format="dd-mm-yyyy" />
                        </div>

                        <input type="hidden" name="for" value="search" />

                        <div class="widget-toolbar" style="padding: 8px 10px; display:block">
                            <button type="submit" class="ace-icon fa fa-search icon-on-right bigger-110"
                                style="cursor: pointer; background: transparent; border: none;"></button>
                        </div>
                    </form>

                </div>
            </div>

            <div class="modal-body" style="padding: 5px">

                <div class="well well-sm" style="margin-bottom: 2px;padding: 2px;">
                </div>

                <form action="index.php?r=humanresource/attendance" method="post" id="attendanceForm">
                    <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>">
                    <input type="hidden" name="date" value="<?= $date ?>" />
                    <input type="hidden" name="save_data" value="true">
                    <input type="hidden" name="user_role" value="<?= $selected_role ?>">
                    <table class="table table-bordered">
                        <thead>
                            <tr role="row">
                                <th>#</th>
                                <th>Id</th>
                                <th>Name</th>
                                <th>Role</th>
                                <th>Attendance</th>
                                <th>Date</th>
                                <th>Note</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $index = 1;
                            if (count($user_list) > 0) {
                                foreach ($user_list as $user):
                                    $user_id = $user['user_id'] ?? '';
                                    $name = $user['name'] ?? '';
                                    $role = $user['role_name'] ?? '';
                                    $role_id = $user['role_id'] ?? '';
                                    $type = $user['attendance_type'] ?? '';
                                    $date = $user['attendance_date'] ?? '';
                                    $comments = $user['comments'] ?? '';



                                    $profile_link = '#';

                                    if ($role_id == 4) {
                                        $profile_link = "index.php?r=students/students_profile&id=$user_id";
                                    } else {
                                        $profile_link = "index.php?r=humanresource/staff_profile&id=$user_id";
                                    }

                            ?>
                                    <tr>
                                        <td class="center"><?= $index ?></td>
                                        <td><?= $user_id ?></td>
                                        <td>
                                            <a href="<?= $profile_link ?>">
                                                <?= $name ?>
                                            </a>
                                        </td>
                                        <td><?= $role ?></td>
                                        <?php

                                        if ($type) { ?>
                                            <td><?= $type ?></td>
                                            <td><?= $date ?></td>
                                            <td><?= $comments ?></td>
                                        <?php
                                        } else { ?>
                                            <td colspan="3" style="text-align: center;">Not Marked</td>
                                        <?php
                                        }

                                        ?>

                                    </tr>
                                <?php $index++;
                                endforeach; ?>


                            <?php } else {
                                include('nothingfound.php');
                            } ?>
                            <input type="hidden" name="total" value="<?= ($index - 1) ?>" />
                        </tbody>
                    </table>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function changeRole() {
        var role = document.getElementById("role").value;

        if (role == "4") {
            $("select[name='class']").parent().show();
            $("select[name='section']").parent().show();
        } else {
            $("select[name='class']").parent().hide();
            $("select[name='section']").parent().hide();
        }
    }
</script>