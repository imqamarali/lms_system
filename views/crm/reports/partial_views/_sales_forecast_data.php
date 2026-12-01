<?php
if (empty($forecastData)) {
    echo '<tr><td colspan="5" style="text-align:center;">No data available</td></tr>';
} else {
    $sr = 1;
    $totalAmount = 0;
    $totalWeighted = 0;
    foreach ($forecastData as $data) {
        $totalAmount += $data['total_amount'];
        $totalWeighted += $data['weighted_amount'];
?>
        <tr>
            <td><?= $sr++ ?></td>
            <td><span class="label label-info arrowed"><?= ucfirst(str_replace('_', ' ', $data['stage'])) ?></span></td>
            <td><strong><?= $data['count'] ?></strong></td>
            <td class="orange">$<?= number_format($data['total_amount'], 2) ?></td>
            <td class="green"><strong>$<?= number_format($data['weighted_amount'], 2) ?></strong></td>
        </tr>
    <?php }
    ?>
    <tr class="info">
        <td colspan="2"><strong>TOTAL FORECAST (<?= strtoupper(str_replace('_', ' ', $period)) ?>)</strong></td>
        <td></td>
        <td class="orange"><strong>$<?= number_format($totalAmount, 2) ?></strong></td>
        <td class="green"><strong>$<?= number_format($totalWeighted, 2) ?></strong></td>
    </tr>
<?php }
?>