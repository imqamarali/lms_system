<style>
.infobox {
    display: inline-block;
    width: 298px;
    height: 64px;
    color: #555;
    background-color: #FFF;
    box-shadow: none;
    margin: -1px 0 0 -1px;
    padding: 8px 3px 6px 9px;
    border: 1px dotted;
    border-color: #D8D8D8 !important;
    vertical-align: middle;
    text-align: left;
    position: relative;
}
</style>
<div id="leaves" class="tab-pane fade in <?php echo $selected == 'leaves' ? 'active' : '' ?>">
    <div class="col-sm-12 infobox-container" style="padding: 10px;">
        <?php foreach ($leave_types as $key) { ?>
        <div class="pricing-span" style="cursor: pointer; ">
            <div class="widget-box pricing-box-small">
                <!-- // widget-color-<?= $key['widget_color']; ?>" -->
                <div class=" widget-header">
                    <h5 class="widget-title bigger lighter">
                        <?= explode(' ', $key['name'])[0] ?>&nbsp;&nbsp;(<?= $key['used'] ?>/<?= $key['max_days'] ?>)
                    </h5>
                </div>

                <div class="widget-body">
                    <div class="widget-main no-padding">
                        <ul class="list-unstyled list-striped pricing-table">
                            <li style="text-decoration:underline;">
                                <?= $key['used'] ?> <small>Availed</small>
                                <?= $key['remaining'] ?><small> Remaining</small><br>
                                <?= $key['onhold'] ?> <small>On Hold</small>
                                <?= $key['rejected'] ?><small> Rejected</small>
                            </li>

                        </ul>
                        <div class="price" onclick="openLeaveModal('<?= $key['leave_type_id'] ?>')" data-toggle="modal"
                            data-target="#applyLeaveModal">
                            <span class="label label-lg label-inverse arrowed-in arrowed-in-right">
                                Apply
                            </span>
                        </div>


                    </div>
                </div>
            </div>
        </div>
        <?php } ?>

    </div>

    <div class="modal-body" style="padding: 5px">
        <table class="table table-bordered">

            <thead>
                <tr>
                    <th>#</th>
                    <th>Leave Type</th>
                    <th>Leave Date</th>
                    <th>Days</th>
                    <th>Apply Date</th>
                    <th width="10%">Status</th>
                    <th width="5%">Action</th>
                </tr>
            </thead>
            <tbody>

                <?php $index = 1;
                foreach ($leaves as $key) {
                    $startDate = new DateTime($key['start_date']);
                    $endDate = new DateTime($key['end_date']);
                    $interval = $startDate->diff($endDate);
                    $days = $interval->days;
                    $statusClass = '';
                    switch (strtolower($key['status'])) {
                        case 'approved':
                            $statusClass = 'label-success';
                            break;
                        case 'pending':
                            $statusClass = 'label-warning';
                            break;
                        case 'rejected':
                            $statusClass = 'label-danger';
                            break;
                        case 'on hold':
                            $statusClass = 'label-info';
                            break;
                        default:
                            $statusClass = 'label-default';
                            break;
                    }
                ?>
                <tr>
                    <td class="sorting_1"><?= $index++ ?></td>
                    <td class="sorting_1">
                        <span data-rel="tooltip" title="<?= ($key['reason']) ?>"
                            style="cursor: pointer;"><?= htmlspecialchars($key['leave_type'], ENT_QUOTES, 'UTF-8') ?></span>
                    </td>
                    <td class="white-space-nowrap">
                        <?= date('m/d/Y', strtotime($key['start_date'])) ?> -
                        <?= date('m/d/Y', strtotime($key['end_date'])) ?>
                    </td>
                    <td><?= $days ?> Days</td>
                    <td><?= date('m/d/Y', strtotime($key['created_at'])) ?></td>
                    <td>
                        <small style="text-transform: capitalize; text-align: center; width: 100%;"
                            class="label <?= $statusClass ?>"><?= htmlspecialchars($key['status'], ENT_QUOTES, 'UTF-8') ?>
                        </small>
                    </td>
                    <td class="text-center white-space-nowrap">
                        <a href="#leavedetails" onclick="getRecord('<?= $key['leave_id'] ?>')" role="button"
                            class="btn-xs" data-rel="tooltip" title="View">
                            <i class="fa fa-eye"></i>
                        </a>
                    </td>
                </tr>
                <?php } ?>

            </tbody>
        </table>
    </div>
</div>

<?php
$url = "index.php?r=humanresource/addleave&id=" . $_REQUEST['id'];
if (isset($_REQUEST['flag']) && !empty(isset($_REQUEST['flag']))) {
    $url = "index.php?r=humanresource/addleave&id=" . $_REQUEST['id'] . "&flag=" . $_REQUEST['flag'];
}
?>


<!-- Add the Modal -->
<div id="applyLeaveModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="applyLeaveLabel"
    aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-xl" role="document" style="width: 84%;margin: 40px auto;">
        <div class="modal-content">
            <div class="widget-header">
                <h4 class="widget-title lighter smaller">
                    Apply For Leave
                </h4>
                <div class="widget-toolbar">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                        style="color: black;padding: 8px;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            </div>
            <form action="<?= $url ?>" method="POST" enctype="multipart/form-data">

                <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />

                <input type="hidden" name="leave_id" value="" />
                <div class="modal-body">
                    <div class="row">


                        <div class="col-md-6">
                            <div class="form-group">
                                <div class="input-group" style="width: 100%;">
                                    <label for="applyDate">Apply Date</label>
                                    <input class="form-control date-picker" value="<?= date('d-m-Y') ?>"
                                        name="apply_date" id="id-date-picker-1" type="text"
                                        data-date-format="dd-mm-yyyy" />
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="leaveType">Leave Type</label>
                                <select class="form-control" id="leaveType" name="leave_type" required>
                                    <?php foreach ($leave_types as $leaveType) { ?>
                                    <option
                                        value="<?= htmlspecialchars($leaveType['leave_type_id'], ENT_QUOTES, 'UTF-8') ?>">
                                        <?= htmlspecialchars($leaveType['name'], ENT_QUOTES, 'UTF-8') ?>
                                        (<?= $leaveType['remaining'] ?> Remaining)
                                    </option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="leaveFromDate">Leave From Date *</label>
                                <input class="form-control date-picker" value="<?= date('d-m-Y') ?>"
                                    name="leave_from_date" id="id-date-picker-1" type="text"
                                    data-date-format="dd-mm-yyyy" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="leaveToDate">Leave To Date *</label>
                                <input class="form-control date-picker" value="<?= date('d-m-Y') ?>"
                                    name="leave_to_date" id="id-date-picker-1" type="text"
                                    data-date-format="dd-mm-yyyy" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="reason">Reason</label>
                                <textarea class="form-control" id="reason" name="reason" rows="3" required></textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="attachment">Attachment</label>
                                <input type="file" class="form-control-file" id="attachment" name="attachment">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add JavaScript for Modal -->
<script>
function openLeaveModal(leaveTypeId) {
    document.getElementById('leaveType').value = leaveTypeId;
}
</script>