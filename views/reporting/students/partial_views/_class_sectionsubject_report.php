<?php if (empty($info)): ?>
    <tr style="text-align:center">
        <td colspan="6"><?= include('nothingfound.php') ?></td>
    </tr>
<?php else: ?>
    <?php $index = 1; ?>
    <?php foreach ($info['class_details'] as $item): ?>
        <tr>
            <td><?= $index++ ?></td>
            <td><?= $item['class_name'] ?></td>
            <td>
                <ul>
                    <?php foreach ($item['sections'] as $section): ?>
                        <li>
                            <?= $section['section_name'] ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </td>
            <td>
                <ul>
                    <?php foreach ($item['subjects'] as $subject): ?>
                        <li>
                            <?= $subject['subject_name'] ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </td>
            <td>
                <ul>
                    <?php foreach ($item['teachers'] as $teacher): ?>
                        <li>
                            <?= $teacher['name'] ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </td>
            <td>
                <ul>
                    <?php foreach ($item['timings'] as $timing): ?>
                        <li>
                            <?= $timing['name'] ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </td>
        </tr>
    <?php endforeach; ?>
    <tr>
        <td colspan="5" style="text-align: start; color: blue">
                <?= $info['school_name'] ?>
        </td>
    </tr>
<?php endif; ?>
    
