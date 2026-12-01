<div id="behaviour" class="tab-pane fade in <?php echo $selected == 'behaviour' ? 'active' : '' ?>">

    <?php if (count($std_incidents) > 0) { ?>
        <table class="table table-striped table-bordered table-hover">
            <thead>
                <tr>
                    <th>Sr #</th>
                    <th>Incident</th>
                    <th>Description</th>
                    <th>Points</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $index = 1;
                $total = 0;
                foreach ($std_incidents as $incident) {
                    $total += (int) $incident['point'];
                ?>
                    <tr>
                        <td><?= $index++ ?></td>
                        <td><?= $incident['title'] ?></td>
                        <td><?= $incident['description'] ?></td>
                        <td><?= $incident['point'] ?></td>
                        <td></td>

                    </tr>

                <?php } ?>
                <tr>
                    <td colspan="3" style="text-align: right;">Total Points: </td>
                    <td style="text-align: center;"><?= $total  ?></td>
                    <td></td>
                </tr>
            </tbody>
        </table>
    <?php } else { ?>
        <div class="alert alert-success">
            No Incident Record yet!
        </div>
    <?php } ?>
</div>