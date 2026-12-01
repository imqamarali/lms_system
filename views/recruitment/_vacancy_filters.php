<!-- Search and Filter Section -->
<div class="widget-box" style="margin-bottom: 10px;">
    <div class="widget-header widget-header-flat widget-header-small">
        <h5 class="widget-title">
            <i class="ace-icon fa fa-search"></i>
            Search & Filter
        </h5>
        <div class="widget-toolbar">
            <a href="#" data-action="collapse">
                <i class="ace-icon fa fa-chevron-up"></i>
            </a>
        </div>
    </div>

    <div class="widget-body">
        <div class="widget-main">
            <form id="searchFilterForm" class="form-horizontal">
                <div class="row">
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label class="control-label">Search</label>
                            <input type="text" class="form-control" id="search_text" name="search_text"
                                placeholder="Search designation, subjects..." />
                        </div>
                    </div>

                    <div class="col-sm-3">
                        <div class="form-group">
                            <label class="control-label">Designation</label>
                            <select class="form-control" id="designation_filter" name="designation_filter">
                                <option value="">All Designations</option>
                                <?php foreach ($designations as $des): ?>
                                    <option value="<?= $des['designation_id'] ?>">
                                        <?= htmlspecialchars($des['designation_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="col-sm-3">
                        <div class="form-group">
                            <label class="control-label">Status</label>
                            <select class="form-control" id="status_filter" name="status_filter">
                                <option value="">All Status</option>
                                <option value="Active">Active</option>
                                <option value="Closed">Closed</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-sm-3">
                        <div class="form-group">
                            <label class="control-label">&nbsp;</label>
                            <div>
                                <button type="button" class="btn btn-sm btn-primary" id="searchBtn">
                                    <i class="ace-icon fa fa-search"></i> Search
                                </button>
                                <button type="button" class="btn btn-sm btn-warning" id="resetBtn">
                                    <i class="ace-icon fa fa-refresh"></i> Reset
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Loading Overlay -->
<div id="loadingOverlay"
    style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999;">
    <div
        style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center; color: white;">
        <i class="ace-icon fa fa-spinner fa-spin fa-3x"></i>
        <h3 style="margin-top: 20px;">Loading...</h3>
    </div>
</div>