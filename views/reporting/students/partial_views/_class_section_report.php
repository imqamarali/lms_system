<?php if (empty($info)): ?>
    <tr style="text-align:center">
        <td colspan="11"><?= include('nothingfound.php') ?></td>
    </tr>
<?php else: ?>
    <?php $index = 1; ?>
    <?php foreach ($info['class_details'] as $item): ?>
        <tr>
            <td><?= $item['sr_no'] ?></td>
            <td><?= $item['class_name'] ?></td>
            <td>
                <ul>
                    <?php foreach ($item['sections'] as $section): ?>
                        <li>
                            <?= $section['section_name'] ?> (<?= $section['total_students'] ?>)
                        </li>
                    <?php endforeach; ?>
                </ul>
            </td>
            <td><?= $item['total_students'] ?></td>
        </tr>
    <?php endforeach; ?>
    <tr>
        <td colspan="5" style="text-align: start; color: blue">
                <?= $info['school_name'] ?> - ( Students: <?= $info['overall_students'] ?>)
        </td>
    </tr>
<?php endif; ?>
    
