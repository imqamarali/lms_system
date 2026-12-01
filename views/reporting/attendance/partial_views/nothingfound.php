<?php $imageurl = Yii::$app->request->baseUrl ."/system_images/addnewitem.svg"; ?>
<tr>
    <td colspan="<?= $colspans??0; ?>">
        <div align="center"><?= $message ??'No data available in table' ?> <br> <br>
            <img
                src="<?= $imageurl; ?>" width="150"><br><br> <span
                class="text-success bolds"><i class="fa fa-arrow-left"></i> Searce with different
                criteria.</span>
            <div></div>
        </div>
    </td>
</tr>