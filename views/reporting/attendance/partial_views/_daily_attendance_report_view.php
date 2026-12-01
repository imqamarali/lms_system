<?php $imageurl = Yii::$app->request->baseUrl ."/system_images/addnewitem.svg"; ?>
<?php if (empty($info)): ?>
    <tr style="text-align:center">
        <td colspan="12">
            <div align="center">No data available in table<br> <br>
                <img
                    src="<?= $imageurl; ?>" width="150"><br><br> <span
                    class="text-success bolds"><i class="fa fa-arrow-left"></i> Searce with different
                    criteria.</span>
                <div></div>
            </div>
        </td>
    </tr>
<?php else: ?>
    <?php $index = 1; ?> 
    <?php if (empty($info['class_details'])): ?>
        <tr style="text-align:center">
            <td colspan="12">
                <div align="center">No Record found against this day<br> <br>
                    <img
                        src="<?= $imageurl; ?>" width="150"><br><br> <span
                        class="text-success bolds"><i class="fa fa-arrow-left"></i> Searce with different
                        criteria.</span>
                    <div></div>
                </div>
            </td>
        </tr>
    <?php else: ?>
        <?php foreach ($info['class_details'] as $item): 
                $present_col = "green";
                $absent_col = "green";
                if($item['present%']<$item['absent%'])$present_col='red';
                if($item['present%']>$item['absent%'])$absent_col='red';
        ?>
            <tr>
                <td style="text-align: center"><?= $index++ ?></td>
                <td style="text-align: left"><?= $item['class_details']['name']?></td>
                <td style="text-align: center"><?= $item['class_details']['section']?></td>
                <td style="text-align: center"><?= $item['class_details']['students']?></td>
                <td style="text-align: center"><?= $item['presents']['male'] ?></td>
                <td style="text-align: center"><?= $item['presents']['female'] ?></td>
                <td style="text-align: center"><?= $item['presents']['total'] ?></td>
                <td style="text-align: center"><?= $item['absents']['male'] ?></td>
                <td style="text-align: center"><?= $item['absents']['female'] ?></td>
                <td style="text-align: center"><?= $item['absents']['total'] ?></td>
                <td style="text-align: center; color: <?= $present_col?>"><?= $item['present%'] ?>%</td>
                <td style="text-align: center; color: <?= $absent_col?>"><?= $item['absent%'] ?>%</td>
            </tr>
        <?php endforeach; ?>
    <?php endif; ?>
    <tr>
        <td colspan="12" style="text-align: start; color: blue">
                <?= $info['school_name'] ?>
        </td>
    </tr>
<?php endif; ?>
    
