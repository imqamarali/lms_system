<div class="page-content no-padding" id="table">
    <div class="widget-box">
        <div class="widget-header">
            <h4 class="widget-title">Schools <small>(Allow to Switch System to other schools)</small> </h4>
            <?php

            $role_id = Yii::$app->session->get('user_array')['role_id'];
            $school_permissions = "SELECT * FROM `setting_permissions` WHERE setting_id=9 AND role_id = $role_id";
            $can = Yii::$app->db->createCommand($school_permissions)->queryOne();

            ?>
            <?php if ($can['can_edit'] == '1'): ?>
                <div id="cancel" class="widget-toolbar" style="cursor: pointer">
                    <a href="#" data-toggle="modal" data-target="#multiBranchSwitchModal" title="">
                        <i class="fa fa-exchange" aria-hidden="true"></i> Switch Branch
                    </a>
                </div>
            <?php endif; ?>
        </div>

    </div>
    <table class="table table-striped table-bordered table-hover">
        <thead>
            <tr>
                <th>Sr No</th>
                <th>School Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Website</th>
                <th>Established</th>
                <th>Principal</th>
                <th>Status</th>
                <?php if ($can['can_edit'] == '1'): ?>
                    <th>Actions</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php $index = 1;
            foreach ($schools as $school):
                $color = "";
                $school_id = Yii::$app->session->get('user_array')['school_id'] ?? null;
                if ($school['school_id'] == $school_id) {
                    $color = '#8ebe75';
                }
            ?>
                <tr style="background-color: <?= $color ?>;">
                    <td class="center"><?= $index++ ?></td>
                    <td><?= $school['school_name'] ?></td>
                    <td><?= $school['email'] ?></td>
                    <td><?= $school['phone'] ?></td>
                    <td><?= $school['address'] ?></td>
                    <td><a href="<?= $school['url'] ?>" target="_blank"><?= $school['url'] ?></a></td>
                    <td><?= $school['date_of_establishment'] ?></td>
                    <td><?= $school['principal_name'] ?></td>
                    <td><?= $school['active'] ? 'Active' : 'Inactive' ?></td>
                    <?php if ($can['can_edit'] == '1'): ?>
                        <td>
                            <a href="javascript:void(0)" class="blue edit-school-btn" data-id="<?= $school['school_id'] ?>"
                                data-name="<?= htmlspecialchars($school['school_name'], ENT_QUOTES) ?>"
                                data-email="<?= htmlspecialchars($school['email'], ENT_QUOTES) ?>"
                                data-phone="<?= htmlspecialchars($school['phone'], ENT_QUOTES) ?>"
                                data-address="<?= htmlspecialchars($school['address'], ENT_QUOTES) ?>"
                                data-url="<?= htmlspecialchars($school['url'], ENT_QUOTES) ?>"
                                data-date="<?= $school['date_of_establishment'] ?>"
                                data-principal="<?= htmlspecialchars($school['principal_name'], ENT_QUOTES) ?>"
                                data-type="<?= $school['school_type'] ?>" data-students="<?= $school['number_of_students'] ?>"
                                data-accreditation="<?= htmlspecialchars($school['accreditation'], ENT_QUOTES) ?>"
                                data-motto="<?= htmlspecialchars($school['motto'], ENT_QUOTES) ?>"
                                data-logo="<?= htmlspecialchars($school['logo'], ENT_QUOTES) ?>"
                                data-navbar-color="<?= htmlspecialchars($school['navbar_color'] ?? '#0f4c29', ENT_QUOTES) ?>"
                                title="Edit School">
                                <i class="ace-icon fa fa-pencil-square-o bigger-130"></i>
                            </a>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const editButtons = document.querySelectorAll('.edit-school-btn');

        editButtons.forEach(function(btn) {
            btn.addEventListener('click', function() {
                const schoolData = {
                    id: this.dataset.id,
                    name: this.dataset.name,
                    email: this.dataset.email,
                    phone: this.dataset.phone,
                    address: this.dataset.address,
                    url: this.dataset.url,
                    date: this.dataset.date,
                    principal: this.dataset.principal,
                    type: this.dataset.type,
                    students: this.dataset.students,
                    accreditation: this.dataset.accreditation,
                    motto: this.dataset.motto,
                    logo: this.dataset.logo,
                    navbarColor: this.dataset.navbarColor || '#0f4c29'
                };

                showEditSchoolModal(schoolData);
            });
        });
    });

    function showEditSchoolModal(schoolData) {
        Swal.fire({
            title: '<i class="fa fa-building"></i> Edit School Information',
            html: `
            <form id="editSchoolForm" style="text-align: left;">
                <div class="row" style="margin-bottom: 15px;">
                    <div class="col-md-6">
                        <label style="font-weight: bold;">School Name <span style="color: red;">*</span></label>
                        <input type="text" class="form-control" id="school_name" name="school_name" 
                               value="${schoolData.name}" required>
                    </div>
                    <div class="col-md-6">
                        <label style="font-weight: bold;">Email <span style="color: red;">*</span></label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="${schoolData.email}" required>
                    </div>
                </div>
                
                <div class="row" style="margin-bottom: 15px;">
                    <div class="col-md-6">
                        <label style="font-weight: bold;">Phone <span style="color: red;">*</span></label>
                        <input type="tel" class="form-control" id="phone" name="phone" 
                               value="${schoolData.phone}" required>
                    </div>
                    <div class="col-md-6">
                        <label style="font-weight: bold;">Website URL</label>
                        <input type="url" class="form-control" id="url" name="url" 
                               value="${schoolData.url}">
                    </div>
                </div>
                
                <div class="row" style="margin-bottom: 15px;">
                    <div class="col-md-12">
                        <label style="font-weight: bold;">Address <span style="color: red;">*</span></label>
                        <textarea class="form-control" id="address" name="address" rows="2" required>${schoolData.address}</textarea>
                    </div>
                </div>
                
                <div class="row" style="margin-bottom: 15px;">
                    <div class="col-md-6">
                        <label style="font-weight: bold;">Date of Establishment</label>
                        <input type="date" class="form-control" id="date" name="date" 
                               value="${schoolData.date}">
                    </div>
                    <div class="col-md-6">
                        <label style="font-weight: bold;">Principal Name</label>
                        <input type="text" class="form-control" id="principal" name="principal" 
                               value="${schoolData.principal}">
                    </div>
                </div>
                
                <div class="row" style="margin-bottom: 15px;">
                    <div class="col-md-6">
                        <label style="font-weight: bold;">School Type</label>
                        <select class="form-control" id="type" name="type">
                            <option value="Public" ${schoolData.type === 'Public' ? 'selected' : ''}>Public</option>
                            <option value="Private" ${schoolData.type === 'Private' ? 'selected' : ''}>Private</option>
                            <option value="Charter" ${schoolData.type === 'Charter' ? 'selected' : ''}>Charter</option>
                            <option value="Montessori" ${schoolData.type === 'Montessori' ? 'selected' : ''}>Montessori</option>
                            <option value="Other" ${schoolData.type === 'Other' ? 'selected' : ''}>Other</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label style="font-weight: bold;">Number of Students</label>
                        <input type="number" class="form-control" id="students" name="students" 
                               value="${schoolData.students}">
                    </div>
                </div>
                
                <div class="row" style="margin-bottom: 15px;">
                    <div class="col-md-6">
                        <label style="font-weight: bold;">Accreditation</label>
                        <input type="text" class="form-control" id="accreditation" name="accreditation" 
                               value="${schoolData.accreditation}">
                    </div>
                    <div class="col-md-6">
                        <label style="font-weight: bold;">Motto</label>
                        <input type="text" class="form-control" id="motto" name="motto" 
                               value="${schoolData.motto}">
                    </div>
                </div>
                
                <div class="row" style="margin-bottom: 15px;">
                    <div class="col-md-6">
                        <label style="font-weight: bold;">Navbar Color</label>
                        <div style="display: flex; gap: 10px; align-items: center;">
                            <input type="color" class="form-control" id="navbar_color" name="navbar_color" 
                                   value="${schoolData.navbarColor}" style="height: 40px; padding: 2px;">
                            <input type="text" class="form-control" id="navbar_color_text" 
                                   value="${schoolData.navbarColor}" readonly style="flex: 1;">
                        </div>
                        <small class="help-block">Choose the color for your navbar</small>
                    </div>
                    <div class="col-md-6">
                        <label style="font-weight: bold;">Current Logo</label>
                        <div id="current-logo-preview" style="margin-bottom: 10px;">
                            ${schoolData.logo ? '<img src="' + schoolData.logo + '" style="max-height: 40px; border: 1px solid #ddd; padding: 5px; border-radius: 4px;">' : '<span style="color: #999;">No logo uploaded</span>'}
                        </div>
                        <input type="file" class="form-control" id="logo" name="logo" accept="image/*">
                        <small class="help-block">Upload new logo (leave empty to keep current)</small>
                    </div>
                </div>
            </form>
        `,
            width: '800px',
            showCancelButton: true,
            confirmButtonText: '<i class="fa fa-save"></i> Update School',
            cancelButtonText: '<i class="fa fa-times"></i> Cancel',
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            didOpen: () => {
                // Sync color picker with text input
                const colorInput = document.getElementById('navbar_color');
                const colorText = document.getElementById('navbar_color_text');
                colorInput.addEventListener('input', function() {
                    colorText.value = this.value;
                });
            },
            preConfirm: () => {
                const form = document.getElementById('editSchoolForm');
                const formData = new FormData(form);

                // Validate required fields
                if (!formData.get('school_name') || !formData.get('email') || !formData.get('phone') || !
                    formData.get('address')) {
                    Swal.showValidationMessage('Please fill in all required fields');
                    return false;
                }

                // Return the FormData object directly for proper file upload
                formData.set('school_id', schoolData.id);
                formData.set('head', formData.get('principal'));

                return formData;
            },
            allowOutsideClick: () => !Swal.isLoading()
        }).then((result) => {
            if (result.isConfirmed) {
                updateSchool(result.value);
            }
        });
    }

    function updateSchool(formData) {
        // Show loading
        Swal.fire({
            title: 'Updating School...',
            html: 'Please wait...',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        // Send AJAX request to update school (formData already prepared)
        fetch('index.php?r=config/school', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest' // Mark as AJAX request
                },
                body: formData
            })
            .then(response => {
                // Try to parse as JSON first
                return response.text().then(text => {
                    try {
                        return JSON.parse(text);
                    } catch (e) {
                        // If not JSON, return text
                        console.log('Server response (text):', text);
                        return {
                            success: true,
                            message: 'Updated successfully'
                        };
                    }
                });
            })
            .then(result => {
                console.log('Server response:', result); // For debugging

                if (result.success !== false) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: result.message || 'School information updated successfully',
                        confirmButtonColor: '#3085d6'
                    }).then(() => {
                        window.location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: result.message || 'Failed to update school information',
                        confirmButtonColor: '#d33'
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Network error. Please check your connection and try again.',
                    confirmButtonColor: '#d33'
                });
                console.error('Fetch error:', error);
            });
    }
</script>