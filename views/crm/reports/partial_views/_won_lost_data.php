<?php
if (empty($wonLostData)) {
    echo '<tr><td colspan="3" style="text-align:center;">No data available</td></tr>';
} else { ?>
    <tr>
        <td><strong>Count</strong></td>
        <td class="text-center"><span class="badge badge-success"
                style="font-size: 16px;"><?= $wonLostData['won_count'] ?></span></td>
        <td class="text-center"><span class="badge badge-danger"
                style="font-size: 16px;"><?= $wonLostData['lost_count'] ?></span></td>
    </tr>
    <tr>
        <td><strong>Revenue</strong></td>
        <td class="text-center green"><strong>$<?= number_format($wonLostData['won_revenue'], 2) ?></strong></td>
        <td class="text-center red"><strong>$<?= number_format($wonLostData['lost_revenue'], 2) ?></strong></td>
    </tr>
    <tr>
        <td><strong>Win Rate</strong></td>
        <td colspan="2" class="text-center">
            <?php
            $total = $wonLostData['won_count'] + $wonLostData['lost_count'];
            $winRate = $total > 0 ? round(($wonLostData['won_count'] / $total) * 100, 2) : 0;
            ?>
            <div class="progress" style="margin: 10px auto; width: 80%;">
                <div class="progress-bar progress-bar-success" style="width: <?= $winRate ?>%"><?= $winRate ?>%</div>
            </div>
        </td>
    </tr>
<?php }
?>