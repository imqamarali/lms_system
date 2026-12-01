<?php if (empty($staff)): ?>
<tr style="text-align:center">
    <td colspan="11"><?= include('nothingfound.php') ?></td>
</tr>
<?php else: ?>
<?php $index = 1; ?>
<?php foreach ($staff as $stf): ?>
<tr>
    <td class="center"><?= $index++ ?></td>
    <td><?= $stf['staff_id'] ?></td>
    <td>
        <a href="index.php?r=humanresource/staff_profile&id=<?= $stf['staff_id'] ?>"><?= $stf['staff_name'] ?></a>
    </td>
    <td><?= $stf['father_name'] ?></td>
    <td><?= $stf['email'] ?></td>
    <td><?= $stf['phone'] ?></td>
    <td><?= $stf['role'] ?></td>
    <td><?= $stf['designation'] ?></td>
    <td><?= $stf['department'] ?></td>
    <td><?= $stf['dob'] ?></td>
    <td><?= $stf['doj'] ?></td>
</tr>
<?php endforeach; ?>

<!-- Pagination controls -->
<tr>
    <td colspan="11">
        <div>
            <ul class="pagination">
                <!-- "Previous" Button -->
                <?php if ($currentPage > 1): ?>
                <li>
                    <a href="javascript:void(0)" onclick="loadPage(1)">
                        <i class="ace-icon fa fa-angle-double-left"></i>
                    </a>
                </li>
                <li>
                    <a href="javascript:void(0)" onclick="loadPage(<?= $currentPage - 1 ?>)">
                        <i class="ace-icon fa fa-angle-left"></i>
                    </a>
                </li>
                <?php else: ?>
                <li class="disabled">
                    <a href="#">
                        <i class="ace-icon fa fa-angle-double-left"></i>
                    </a>
                </li>
                <li class="disabled">
                    <a href="#">
                        <i class="ace-icon fa fa-angle-left"></i>
                    </a>
                </li>
                <?php endif; ?>

                <!-- Page Numbers -->
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="<?= $i == $currentPage ? 'active' : '' ?>">
                    <a href="javascript:void(0)" onclick="loadPage(<?= $i ?>)">
                        <?= $i ?>
                    </a>
                </li>
                <?php endfor; ?>

                <!-- "Next" Button -->
                <?php if ($currentPage < $totalPages): ?>
                <li>
                    <a href="javascript:void(0)" onclick="loadPage(<?= $currentPage + 1 ?>)">
                        <i class="ace-icon fa fa-angle-right"></i>
                    </a>
                </li>
                <li>
                    <a href="javascript:void(0)" onclick="loadPage(<?= $totalPages ?>)">
                        <i class="ace-icon fa fa-angle-double-right"></i>
                    </a>
                </li>
                <?php else: ?>
                <li class="disabled">
                    <a href="#">
                        <i class="ace-icon fa fa-angle-right"></i>
                    </a>
                </li>
                <li class="disabled">
                    <a href="#">
                        <i class="ace-icon fa fa-angle-double-right"></i>
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </div>
    </td>

</tr>
<?php endif; ?>