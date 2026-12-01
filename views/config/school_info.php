<div class="widget-box" id="widget-box-1">
    <div class="widget-header">
        <h5 class="widget-title">Schools Management</h5>
        <div class="widget-toolbar">
            <?php if ($menus[0]['can_edit'] == 1): ?>
                <span style="cursor: pointer;" class="label label-xlg label-primary arrowed arrowed-right mobile-btn-full"
                    onclick="openSchoolModal()">
                    <i class="ace-icon fa fa-plus"></i> <span class="hidden-xs">Add New School</span><span
                        class="visible-xs">Add</span>
                </span>
            <?php endif; ?>
            <a href="index.php?r=config/">
                <i class="ace-icon fa fa-refresh"></i>
            </a>
        </div>
    </div>
    <div class="widget-body">
        <div class="widget-main padding-12">
            <?php if (empty($schools)): ?>
                <div class="alert alert-info text-center">
                    <i class="ace-icon fa fa-info-circle fa-3x" style="color: #6FB3E0;"></i>
                    <h4 style="margin-top: 15px;">No Schools Found</h4>
                    <p>Start by adding your first school using the button above</p>
                </div>
            <?php else: ?>
                <div class="row" id="schools_container">
                    <?php
                    $currentSchoolId = Yii::$app->session->get('school_id') ?? Yii::$app->session->get('user_array')['school_id'] ?? null;
                    foreach ($schools as $school):
                        $isSelected = ($currentSchoolId == $school['school_id']);
                        $statusClass = $school['active'] ? 'label-success' : 'label-danger';
                        $statusText = $school['active'] ? 'Active' : 'Inactive';
                    ?>
                        <div class="col-md-4 col-sm-6 col-xs-12 school-item" data-school-id="<?= $school['school_id'] ?>"
                            onclick="selectSchool(<?= $school['school_id'] ?>, '<?= htmlspecialchars($school['school_name'], ENT_QUOTES) ?>')"
                            style="cursor: pointer;">
                            <div class="class-card <?= $isSelected ? 'selected-school' : '' ?>">
                                <div class="class-header">
                                    <div style="flex: 1;">
                                        <div class="class-name">
                                            <?php if (!empty($school['logo'])): ?>
                                                <img src="<?= htmlspecialchars($school['logo']) ?>" alt="Logo"
                                                    style="width: 32px; height: 32px; margin-right: 8px; border-radius: 4px; object-fit: cover;">
                                            <?php else: ?>
                                                <i class="ace-icon fa fa-building" style="margin-right: 8px;"></i>
                                            <?php endif; ?>
                                            <?= htmlspecialchars($school['school_name']) ?>
                                            <?php if ($isSelected): ?>
                                                <span class="label label-success" style="margin-left: 8px; font-size: 10px;">
                                                    <i class="ace-icon fa fa-check-circle"></i> Selected
                                                </span>
                                            <?php else: ?>
                                                <span class="label <?= $statusClass ?>" style="margin-left: 8px; font-size: 10px;">
                                                    <?= $statusText ?>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="btn-group" onclick="event.stopPropagation();">
                                        <?php if ($menus[0]['can_edit'] == 1): ?>
                                            <button type="button" class="btn btn-xs btn-info"
                                                onclick="openSchoolModal(<?= htmlspecialchars(json_encode($school), ENT_QUOTES) ?>)"
                                                title="Edit School">
                                                <i class="ace-icon fa fa-pencil"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="class-stats">
                                    <div class="stat-item">
                                        <i class="ace-icon fa fa-envelope"></i>
                                        <span><?= htmlspecialchars($school['email']) ?></span>
                                    </div>
                                    <div class="stat-item">
                                        <i class="ace-icon fa fa-phone"></i>
                                        <span><?= htmlspecialchars($school['phone']) ?></span>
                                    </div>
                                    <?php if (!empty($school['date_of_establishment'])): ?>
                                        <div class="stat-item">
                                            <i class="ace-icon fa fa-calendar"></i>
                                            <span>Est: <?= htmlspecialchars($school['date_of_establishment']) ?></span>
                                        </div>
                                    <?php endif; ?>
                                    <?php if (!empty($school['principal_name'])): ?>
                                        <div class="stat-item">
                                            <i class="ace-icon fa fa-user"></i>
                                            <span><?= htmlspecialchars($school['principal_name']) ?></span>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <?php if (!empty($school['address'])): ?>
                                    <div style="margin-top: 10px; padding-top: 10px; border-top: 1px solid #E3E9ED;">
                                        <div style="font-size: 11px; color: #666;">
                                            <i class="ace-icon fa fa-map-marker"></i> <?= htmlspecialchars($school['address']) ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

</div>

<style>
    /* School Management Styles - Matching Academic Classes UI */
    .class-card {
        background: #fff;
        border: 1px solid #E3E9ED;
        border-radius: 4px;
        padding: 15px;
        margin-bottom: 15px;
        transition: all 0.2s;
    }

    .class-card:hover {
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        border-color: #87B87F;
    }

    .class-card.selected-school {
        border: 2px solid #87B87F;
        background: #f0f9f0;
        box-shadow: 0 4px 12px rgba(135, 184, 127, 0.2);
    }

    .class-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }

    .class-name {
        font-size: 16px;
        font-weight: 600;
        color: #87B87F;
        display: flex;
        align-items: center;
    }

    .class-stats {
        display: flex;
        gap: 15px;
        margin-top: 10px;
        font-size: 11px;
        flex-wrap: wrap;
    }

    .stat-item {
        display: flex;
        align-items: center;
        gap: 5px;
        color: #666;
    }

    .stat-item i {
        color: #87B87F;
    }

    /* Mobile Responsive Styles */
    @media (max-width: 767px) {
        .class-card {
            margin-bottom: 15px;
        }

        .class-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }

        .class-name {
            font-size: 14px;
            flex-wrap: wrap;
        }

        .widget-toolbar {
            width: 100%;
            margin-top: 10px;
        }

        .mobile-btn-full {
            display: block;
            width: 100%;
            text-align: center;
            padding: 10px;
            margin-top: 10px;
        }

        .class-stats {
            flex-direction: column;
            gap: 8px;
        }

        .stat-item {
            width: 100%;
            font-size: 11px;
        }

        .widget-header h5 {
            font-size: 14px;
        }
    }

    @media (max-width: 480px) {
        .class-card {
            padding: 12px;
        }

        .class-name {
            font-size: 13px;
        }

        .stat-item {
            font-size: 10px;
        }
    }

    /* Make modals responsive */
    @media (max-width: 767px) {
        .swal2-popup {
            width: 95% !important;
            max-width: 100% !important;
            margin: 10px !important;
            padding: 15px !important;
        }

        .swal2-html-container {
            padding: 10px !important;
        }

        .swal2-html-container .row {
            margin: 0;
        }

        .swal2-html-container .col-md-6,
        .swal2-html-container .col-md-4 {
            width: 100% !important;
            padding: 0 0 15px 0;
        }
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    function selectSchool(schoolId, schoolName) {
        Swal.fire({
            title: 'Select School?',
            html: `Do you want to select <strong>${schoolName}</strong> as your active school?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: '<i class="ace-icon fa fa-check"></i> Yes, Select',
            cancelButtonText: '<i class="ace-icon fa fa-times"></i> Cancel',
            confirmButtonColor: '#87B87F',
            cancelButtonColor: '#6c757d'
        }).then((result) => {
            if (result.isConfirmed) {
                // Show loading
                Swal.fire({
                    title: 'Processing...',
                    text: 'Please wait',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Send AJAX request
                const data = new FormData();
                data.append('_csrf', '<?= Yii::$app->request->getCsrfToken() ?>');
                data.append('school_id', schoolId);

                fetch('index.php?r=config/selectschool', {
                        method: 'POST',
                        body: data
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Selected!',
                                text: data.message || 'School selected successfully.',
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                window.location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: data.message || 'Failed to select school.'
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'An error occurred. Please try again.'
                        });
                    });
            }
        });
    }

    function openSchoolModal(schoolData = null) {
        const isEdit = schoolData !== null;
        const title = isEdit ? 'Update School' : 'New School';
        const schoolId = isEdit ? (schoolData.school_id || '') : '';
        const schoolName = isEdit ? (schoolData.school_name || '') : '';
        const email = isEdit ? (schoolData.email || '') : '';
        const phone = isEdit ? (schoolData.phone || '') : '';
        const address = isEdit ? (schoolData.address || '') : '';
        const url = isEdit ? (schoolData.url || '') : '';
        const date = isEdit ? (schoolData.date_of_establishment || '') : '';
        const principal = isEdit ? (schoolData.principal_name || '') : '';
        const type = isEdit ? (schoolData.school_type || '') : '';
        const students = isEdit ? (schoolData.number_of_students || '') : '';
        const accreditation = isEdit ? (schoolData.accreditation || '') : '';
        const motto = isEdit ? (schoolData.motto || '') : '';
        const logo = isEdit ? (schoolData.logo || '') : '';

        // Format date for HTML5 date input
        let formattedDate = '';
        if (date) {
            const dateObj = new Date(date);
            if (!isNaN(dateObj.getTime())) {
                const year = dateObj.getFullYear();
                const month = String(dateObj.getMonth() + 1).padStart(2, '0');
                const day = String(dateObj.getDate()).padStart(2, '0');
                formattedDate = `${year}-${month}-${day}`;
            } else if (/^\d{4}-\d{2}-\d{2}$/.test(date)) {
                formattedDate = date;
            }
        }

        Swal.fire({
            title: title,
            html: `
            <form id="schoolForm" style="text-align: left;">
                <input type="hidden" id="swal_school_id" value="${schoolId}">
                
                <div class="form-group" style="margin-bottom: 15px;">
                    <label>School Name <span class="text-danger">*</span></label>
                    <input type="text" id="swal_school_name" class="form-control" 
                        placeholder="Enter school name" value="${schoolName}" required>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group" style="margin-bottom: 15px;">
                            <label>Email Address <span class="text-danger">*</span></label>
                            <input type="email" id="swal_email" class="form-control" 
                                placeholder="Enter email address" value="${email}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group" style="margin-bottom: 15px;">
                            <label>Phone Number <span class="text-danger">*</span></label>
                            <input type="tel" id="swal_phone" class="form-control" 
                                placeholder="Enter phone number" value="${phone}" required>
                        </div>
                    </div>
                </div>
                
                <div class="form-group" style="margin-bottom: 15px;">
                    <label>School Address <span class="text-danger">*</span></label>
                    <textarea id="swal_address" class="form-control" rows="2" 
                        placeholder="Enter school address" required>${address}</textarea>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group" style="margin-bottom: 15px;">
                            <label>Website URL</label>
                            <input type="url" id="swal_url" class="form-control" 
                                placeholder="Enter website URL" value="${url}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group" style="margin-bottom: 15px;">
                            <label>Date of Establishment <span class="text-danger">*</span></label>
                            <input type="date" id="swal_date" class="form-control" 
                                value="${formattedDate}" required>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group" style="margin-bottom: 15px;">
                            <label>Principal's Name</label>
                            <input type="text" id="swal_principal" class="form-control" 
                                placeholder="Enter principal's name" value="${principal}">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group" style="margin-bottom: 15px;">
                            <label>School Type</label>
                            <select id="swal_type" class="form-control">
                                <option value="">Select Type</option>
                                <option value="Public" ${type === 'Public' ? 'selected' : ''}>Public</option>
                                <option value="Private" ${type === 'Private' ? 'selected' : ''}>Private</option>
                                <option value="Charter" ${type === 'Charter' ? 'selected' : ''}>Charter</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group" style="margin-bottom: 15px;">
                            <label>Number of Students</label>
                            <input type="number" id="swal_students" class="form-control" 
                                min="1" placeholder="Enter number of students" value="${students}">
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group" style="margin-bottom: 15px;">
                            <label>Accreditation</label>
                            <input type="text" id="swal_accreditation" class="form-control" 
                                placeholder="Enter accreditation details" value="${accreditation}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group" style="margin-bottom: 15px;">
                            <label>School Motto</label>
                            <input type="text" id="swal_motto" class="form-control" 
                                placeholder="Enter school motto" value="${motto}">
                        </div>
                    </div>
                </div>
                
                <div class="form-group" style="margin-bottom: 15px;">
                    <label>Upload School Logo</label>
                    ${logo ? `<div style="margin-bottom: 10px;"><img src="${logo}" alt="Current Logo" style="max-width: 100px; max-height: 100px; border-radius: 4px;"></div>` : ''}
                    <input type="file" id="swal_logo" class="form-control" accept="image/jpeg,image/png,image/jpg">
                    <small class="text-muted">PNG, JPG, JPEG only. Max size: 2MB</small>
                </div>
            </form>
        `,
            width: window.innerWidth <= 767 ? '95%' : '800px',
            showCancelButton: true,
            confirmButtonText: isEdit ? '<i class="ace-icon fa fa-save"></i> Update School' : '<i class="ace-icon fa fa-save"></i> Create School',
            cancelButtonText: '<i class="ace-icon fa fa-times"></i> Cancel',
            confirmButtonColor: '#87B87F',
            cancelButtonColor: '#6c757d',
            focusConfirm: false,
            preConfirm: () => {
                const name = document.getElementById('swal_school_name').value.trim();
                const emailValue = document.getElementById('swal_email').value.trim();
                const phoneValue = document.getElementById('swal_phone').value.trim();
                const addressValue = document.getElementById('swal_address').value.trim();
                const dateValue = document.getElementById('swal_date').value;

                if (!name) {
                    Swal.showValidationMessage('School name is required');
                    return false;
                }
                if (!emailValue) {
                    Swal.showValidationMessage('Email is required');
                    return false;
                }
                if (!phoneValue) {
                    Swal.showValidationMessage('Phone is required');
                    return false;
                }
                if (!addressValue) {
                    Swal.showValidationMessage('Address is required');
                    return false;
                }
                if (!dateValue) {
                    Swal.showValidationMessage('Date of establishment is required');
                    return false;
                }

                return {
                    school_id: document.getElementById('swal_school_id').value,
                    school_name: name,
                    email: emailValue,
                    phone: phoneValue,
                    address: addressValue,
                    url: document.getElementById('swal_url').value.trim(),
                    date: dateValue,
                    head: document.getElementById('swal_principal').value.trim(),
                    type: document.getElementById('swal_type').value,
                    students: document.getElementById('swal_students').value,
                    accreditation: document.getElementById('swal_accreditation').value.trim(),
                    motto: document.getElementById('swal_motto').value.trim(),
                    logo_file: document.getElementById('swal_logo').files[0]
                };
            },
            didOpen: () => {
                setTimeout(() => {
                    document.getElementById('swal_school_name').focus();
                    // Set date if editing
                    if (formattedDate) {
                        const dateInput = document.getElementById('swal_date');
                        if (dateInput) {
                            dateInput.value = formattedDate;
                        }
                    }
                }, 100);
            }
        }).then((result) => {
            if (result.isConfirmed && result.value) {
                saveSchool(result.value);
            }
        });
    }

    function saveSchool(formData) {
        // Show loading
        Swal.fire({
            title: 'Processing...',
            text: 'Please wait',
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        // Prepare FormData
        const data = new FormData();
        data.append('_csrf', '<?= Yii::$app->request->getCsrfToken() ?>');
        data.append('school_id', formData.school_id);
        data.append('school_name', formData.school_name);
        data.append('email', formData.email);
        data.append('phone', formData.phone);
        data.append('address', formData.address);
        data.append('url', formData.url);
        data.append('date', formData.date);
        data.append('head', formData.head);
        data.append('type', formData.type);
        data.append('students', formData.students);
        data.append('accreditation', formData.accreditation);
        data.append('motto', formData.motto);
        if (formData.logo_file) {
            data.append('logo', formData.logo_file);
        }

        // Send AJAX request
        fetch('index.php?r=config/school', {
                method: 'POST',
                body: data
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: data.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: data.message || 'An error occurred. Please try again.'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'An error occurred. Please try again.'
                });
            });
    }
</script>