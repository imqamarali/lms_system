<style>
    .nav-search a:hover i {
        color: #00BFFF; /* light blue on hover */
    }
</style>

<div class="main-container ace-save-state" id="main-container">
	<div class="main-content">
		<div class="main-content-inner">
			<div class="breadcrumbs ace-save-state" id="breadcrumbs">
				<ul class="breadcrumb">
					<li>
						<i class="ace-icon fa fa-home home-icon"></i>
						<a href="#">Home</a>
					</li>
					<li class="active">📦 System Backups</li>
				</ul>
				<div class="nav-search" id="nav-search">
                    <a href="javascript:void(0);" onclick="startBackup()" title="Create New Backup" data-rel="tooltip" title="New Backup" >
                        <i class="fa fa-database green bigger-150"></i>
                    </a>
                </div>

			</div>
		<div class="page-content">
		    <div id="loader" style="display:none; margin-top: 10px;">
                ⏳ Creating backup... <span id="progress">10%</span>
            </div>
            <div id="result" style="margin-top: 15px;"></div>
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>Sr #</th>
                        <th>🗂️ Filename</th>
                        <th>Size (KB)</th>
                        <th>Created</th>
                        <th>Download</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($backups)): ?>
                        <tr><td colspan="5"><?php include("nothingfound.php") ?></td></tr>
                    <?php else: ?>
                        <?php $index=1; foreach ($backups as $b): ?>
                            <tr>
                                <td><?= $index++; ?></td>
                                <td><?= $b['name'] ?></td>
                                <td><?= $b['size'] ?></td>
                                <td><?= $b['created'] ?></td>
                                <td>
                                    <a href="<?= $b['url'] ?>" target="_blank" title="Download Backup">
                                        <i class="fa fa-download green bigger-130"></i>
                                    </a>
                                    &nbsp;|&nbsp;
                                    <a href="javascript:void(0);" onclick="deleteBackup('<?= $b['name'] ?>')" title="Delete Backup">
                                        <i class="fa fa-trash red bigger-130"></i>
                                    </a>
                                </td>


                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>

			</div>
		</div>
	</div>
</div>

<script>
function startBackup() {
    document.getElementById("loader").style.display = "block";
    document.getElementById("progress").innerText = "10%";

    fetch("index.php?r=backups/index&create=1")
        .then(response => response.json())
        .then(data => {
            document.getElementById("progress").innerText = "100%";
            if (data.status === 'success') {
                document.getElementById("result").innerHTML =
                    "✅ Backup created: <a href='" + data.path + "' target='_blank'>" + data.file + "</a>";
                setTimeout(() => location.reload(), 2000);
            } else {
                document.getElementById("result").innerHTML = "❌ " + data.message;
            }
            document.getElementById("loader").style.display = "none";
        });
}
function deleteBackup(filename) {
    if (confirm("✅  Are you sure you want to delete " + filename + "?")) {
        fetch("index.php?r=backups/index&delete=" + encodeURIComponent(filename))
            .then(response => response.json())
            .then(data => {
                // if (data.status === 'success') {
                //     alert("✅ Backup deleted.");
                //     location.reload();
                // } else {
                //     alert("❌ " + data.message);
                // }
            });
    }
}
</script>
