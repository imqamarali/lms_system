<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Human Resource</a>
                </li>
                <li class="active">Staff</li>
            </ul>
            <div class="widget-toolbar">
                <span class="input-icon">
                    <a href="<?= Yii::$app->urlManager->createUrl(['humanresource/staff']) ?>">
                        <button type="submit" class="btn btn-sm btn-success">
                            Add Staff
                        </button>
                    </a>
                </span>
            </div>
        </div>

        <div class="page-content">
            <div class="profile-user-info profile-user-info-striped"
                style="margin-top: 20px; font-size: smaller; margin:5px;margin-right:10px; width: 40%;">
                <div class="profile-info-name" style="width:8% ;">Overall Staff:</div>
                <div class="profile-info-value" style="width:8% ;"><span><?= $info['overall_staff']; ?></span></div>
                <div class="profile-info-name" style="width:8% ;">Admins:</div>
                <div class="profile-info-value" style="width:8% ;"><span><?= $info['super_admin']; ?></span></div>
                <div class="profile-info-name" style="width: 8%;">Teachers:</div>
                <div class="profile-info-value" style="width:8% ;"><span><?= $info['teacher']; ?></span></div>
            </div>

            <!-- Search Filters -->
            <form id="searchForm" onsubmit="return false;">
                <fieldset>
                    <div class="row" style="display: flex; align-items: center; padding: 15px;">
                        <div class="col-sm-2">
                            <label>Staff Name</label>
                            <input type="text" class="form-control" id="filter_name" name="name"
                                placeholder="Enter Name" value="" />
                        </div>
                        <div class="col-sm-2" style="display:none">
                            <label>Email</label>
                            <input type="text" class="form-control" id="filter_email" name="email"
                                placeholder="Enter Email" value="" />
                        </div>
                        <div class="col-sm-2">
                            <label>Phone</label>
                            <input type="text" class="form-control" id="filter_phone" name="phone"
                                placeholder="Enter Phone" value="" />
                        </div>
                        <div class="col-sm-2">
                            <label>Role</label>
                            <select class="chosen-select form-control" id="filter_role" data-placeholder="Select Role"
                                name="role">
                                <option value="">All Roles</option>
                                <?php foreach ($roles as $role): ?>
                                    <option value="<?= htmlspecialchars($role['name']) ?>">
                                        <?= htmlspecialchars($role['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-sm-2">
                            <label>Designation</label>
                            <select class="chosen-select form-control" id="filter_designation"
                                data-placeholder="Select Designation" name="designation">
                                <option value="">All Designations</option>
                                <?php foreach ($designations as $designation): ?>
                                    <option value="<?= htmlspecialchars($designation['designation_name']) ?>">
                                        <?= htmlspecialchars($designation['designation_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-sm-2">
                            <label>Department</label>
                            <select class="chosen-select form-control" id="filter_department"
                                data-placeholder="Select Department" name="department">
                                <option value="">All Departments</option>
                                <?php foreach ($departments as $dept): ?>
                                    <option value="<?= htmlspecialchars($dept['department_name']) ?>">
                                        <?= htmlspecialchars($dept['department_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-sm-2" style="margin-top: 28px">
                            <button type="button" class="btn btn-purple btn-sm" onclick="applyFilters()">
                                <span class="ace-icon fa fa-search icon-on-left"></span>
                                Search
                            </button>
                            <button type="button" class="btn btn-default btn-sm" onclick="clearFilters()">
                                <span class="ace-icon fa fa-times icon-on-left"></span>
                                Clear
                            </button>
                        </div>
                    </div>
                </fieldset>
            </form>
            <div class="hr hr-18 dotted hr-double"></div>

            <!-- Results Count -->
            <div style="padding: 10px 15px; background: #F5F5F5; margin-bottom: 10px; border-radius: 4px;">
                <span class="text-muted">
                    <i class="fa fa-users"></i>
                    Showing <strong id="results_count"><?= count($staff_list) ?></strong> staff members
                </span>
            </div>

            <div class="modal-body" style="padding: 5px">
                <div style="position: relative;">
                    <!-- Table Overlay with Spinner -->
                    <div id="table-spinner"
                        style="display: none; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(255, 255, 255, 0.8); z-index: 10; text-align: center; padding-top: 150px;">
                        <i class="ace-icon fa fa-spinner fa-spin blue" style="font-size: 48px;"></i>
                    </div>

                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Sr No</th>
                                <th>Name</th>
                                <th>Father Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Role</th>
                                <th>Designation</th>
                                <th>Department</th>
                                <th>Joining Date</th>
                                <?php if ($can['can_edit'] == 1): ?>
                                    <th><a data-action="reload" onclick="location.reload()"><i
                                                class="ace-icon fa fa-refresh"></i></a></th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody id="studentTableBody">

                            <?php $index = 1;

                            if (count($staff_list) > 0) {
                                foreach ($staff_list as $staff):
                                    $staff_id = $staff['staff_id'];
                                    $name = $staff['staff_name'];
                                    $father = $staff['father_name'];
                                    $email = $staff['email'];
                                    $phone = $staff['phone'];
                                    $role = $staff['role'];
                                    $designation = $staff['designation'];
                                    $department = $staff['department'];
                                    $joining = $staff['doj'];

                            ?>
                                    <tr>
                                        <td class="center"><?= $staff_id ?></td>
                                        <td>
                                            <a href="index.php?r=humanresource/staff_profile&id=<?= $staff_id ?>">
                                                <?= $name ?>
                                            </a>
                                        </td>
                                        <td><?= $father ?></td>
                                        <td><?= $email ?></td>
                                        <td><?= $phone ?></td>
                                        <td><?= $role ?></td>
                                        <td><?= $designation ?></td>
                                        <td><?= $department ?></td>
                                        <td><?= $joining ?></td>

                                        <?php if ($can['can_edit'] == 1): ?>
                                            <td>
                                                <div class="hidden-sm hidden-xs action-buttons">
                                                    <a class="green" href="index.php?r=humanresource/staff&id=<?= $staff_id ?>">
                                                        <i class="ace-icon fa fa-pencil bigger-130"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        <?php endif; ?>
                                    </tr>
                                <?php endforeach; ?>

                            <?php } else { ?>
                                <tr class="odd">
                                    <td valign="top" colspan="10" class="dataTables_empty">
                                        <?php include('nothingfound.php'); ?>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Show spinner
    function showSpinner() {
        document.getElementById('table-spinner').style.display = 'block';
    }

    // Hide spinner
    function hideSpinner() {
        document.getElementById('table-spinner').style.display = 'none';
    }

    // Apply filters without page refresh
    function applyFilters() {
        showSpinner();

        // Get filter values
        const nameFilter = document.getElementById('filter_name').value.toLowerCase();
        const phoneFilter = document.getElementById('filter_phone').value.toLowerCase();
        const roleFilter = document.getElementById('filter_role').value.toLowerCase();
        const designationFilter = document.getElementById('filter_designation').value.toLowerCase();
        const departmentFilter = document.getElementById('filter_department').value.toLowerCase();

        // Filter the staff data
        const filteredData = staffData.filter(staff => {
            const matchName = !nameFilter ||
                staff.staff_name.toLowerCase().includes(nameFilter) ||
                staff.father_name.toLowerCase().includes(nameFilter);

            const matchPhone = !phoneFilter ||
                staff.phone.toLowerCase().includes(phoneFilter);

            const matchRole = !roleFilter ||
                staff.role.toLowerCase() === roleFilter;

            const matchDesignation = !designationFilter ||
                staff.designation.toLowerCase() === designationFilter;

            const matchDepartment = !departmentFilter ||
                staff.department.toLowerCase() === departmentFilter;

            return matchName && matchPhone && matchRole && matchDesignation && matchDepartment;
        });

        // Render filtered results
        setTimeout(() => {
            renderTable(filteredData);
            hideSpinner();
        }, 300);
    }

    // Clear all filters without page refresh
    function clearFilters() {
        document.getElementById('filter_name').value = '';
        document.getElementById('filter_phone').value = '';

        // Update chosen selects
        $('#filter_role').val('').trigger('chosen:updated');
        $('#filter_designation').val('').trigger('chosen:updated');
        $('#filter_department').val('').trigger('chosen:updated');

        // Show all staff
        renderTable(staffData);
    }

    // Add event listeners for real-time filtering
    document.addEventListener('DOMContentLoaded', function() {
        hideSpinner();

        // Real-time filter on name input
        document.getElementById('filter_name').addEventListener('keyup', applyFilters);
        document.getElementById('filter_phone').addEventListener('keyup', applyFilters);

        // Real-time filter on dropdowns
        $('#filter_role').on('change', applyFilters);
        $('#filter_designation').on('change', applyFilters);
        $('#filter_department').on('change', applyFilters);
    });
</script>

<script>
    // Check for flash messages
    <?php if (Yii::$app->session->hasFlash('toast')): ?>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '<?= Yii::$app->session->getFlash('toast') ?>',
            timer: 3000,
            showConfirmButton: false
        });
    <?php endif; ?>

    // Sample staff data (can be fetched dynamically via an API or backend)
    const staffData = [
        <?php foreach ($staff_list as $staff): ?> {
                staff_id: "<?= $staff['staff_id'] ?>",
                staff_name: "<?= $staff['staff_name'] ?>",
                father_name: "<?= $staff['father_name'] ?>",
                email: "<?= $staff['email'] ?>",
                phone: "<?= $staff['phone'] ?>",
                role: "<?= $staff['role'] ?>",
                designation: "<?= $staff['designation'] ?>",
                department: "<?= $staff['department'] ?>",
                doj: "<?= $staff['doj'] ?>"
            },
        <?php endforeach; ?>
    ];

    // Function to render the table
    const renderTable = (data) => {
        const tableBody = document.getElementById('studentTableBody');
        tableBody.innerHTML = '';

        // Update results count
        document.getElementById('results_count').textContent = data.length;

        if (data.length > 0) {
            data.forEach((staff, index) => {
                tableBody.innerHTML += `
                <tr>
                    <td class="center">${staff.staff_id}</td>
                    <td><a href="index.php?r=humanresource/staff_profile&id=${staff.staff_id}">${staff.staff_name}</a></td>
                    <td>${staff.father_name || '-'}</td>
                    <td>${staff.email}</td>
                    <td>${staff.phone}</td>
                    <td>${staff.role || '-'}</td>
                    <td>${staff.designation || '-'}</td>
                    <td>${staff.department || '-'}</td>
                    <td>${staff.doj || '-'}</td>
                    ${'<?= $can["can_edit"] ?>' == 1 ? `
                    <td>
                        <div class="hidden-sm hidden-xs action-buttons">
                            <a class="green" href="index.php?r=humanresource/staff&id=${staff.staff_id}">
                                <i class="ace-icon fa fa-pencil bigger-130"></i>
                            </a>
                        </div>
                    </td>` : ''}
                </tr>`;
            });
        } else {
            tableBody.innerHTML =
                '<tr><td colspan="10" class="center text-muted"><i class="fa fa-info-circle"></i> No staff found matching your filters</td></tr>';
        }
    };

    // Initial rendering of the table
    renderTable(staffData);
</script>