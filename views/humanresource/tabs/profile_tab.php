<div id="home" class="tab-pane fade in <?php echo $selected == 'home' ? 'active' : '' ?>">


    <div class="profile-user-info profile-user-info-striped">
        <div class="profile-info-name col-sm-3" style="text-align: left;"> Email </div>
        <div class="profile-info-value col-sm-5">
            <span class="editable" id="email"><?= htmlspecialchars($staff['email'] ?? '') ?></span>
        </div>
        <div class="profile-info-name col-sm-4" style="text-align: left;"> Department </div>
        <div class="profile-info-value col-sm-4">
            <span class="editable" id="city"><?= htmlspecialchars($staff['department'] ?? '') ?></span>
        </div>
    </div>

    <div class="profile-user-info profile-user-info-striped" style="text-align: left;">
        <div class="profile-info-name col-sm-3" style="text-align: left;"> Date of Birth
        </div>
        <div class="profile-info-value col-sm-5">
            <span class="editable" id="dob"><?= htmlspecialchars($staff['dob'] ?? '') ?></span>
        </div>
        <div class="profile-info-name col-sm-4" style="text-align: left;"> Mobile No </div>
        <div class="profile-info-value col-sm-4">
            <span class="editable" id="mobile_number"><?= htmlspecialchars($staff['phone'] ?? 'N/A') ?></span>
        </div>
    </div>

    <div class="profile-user-info profile-user-info-striped">
        <div class="profile-info-name col-sm-3" style="text-align: left;"> Gender </div>
        <div class="profile-info-value col-sm-5">
            <span class="editable" id="gender"><?= htmlspecialchars($staff['gender'] ?? '') ?></span>
        </div>
        <div class="profile-info-name col-sm-4" style="text-align: left;"> Blood Group
        </div>
        <div class="profile-info-value col-sm-4">
            <span class="editable" id="mobile_number"><?= htmlspecialchars($staff['blood_group'] ?? 'N/A') ?></span>
        </div>
    </div>
    <div class="profile-user-info profile-user-info-striped">
        <div class="profile-info-name col-sm-3" style="text-align: left;"> Religion </div>
        <div class="profile-info-value col-sm-5">
            <span class="editable" id="gender"><?= htmlspecialchars($staff['religion'] ?? '') ?></span>
        </div>
        <div class="profile-info-name col-sm-4" style="text-align: left;"> Caste
        </div>
        <div class="profile-info-value col-sm-4">
            <span class="editable" id="mobile_number"><?= htmlspecialchars($staff['caste'] ?? 'N/A') ?></span>
        </div>
    </div>

    <div class="profile-user-info profile-user-info-striped">
        <div class="profile-info-name col-sm-3" style="text-align: left;"> Father’s Name
        </div>
        <div class="profile-info-value col-sm-5">
            <span class="editable" id="father_name"><?= htmlspecialchars($staff['father_name'] ?? 'N/A') ?></span>
        </div>
        <div class="profile-info-name col-sm-4" style="text-align: left;"> Mother's Name
        </div>
        <div class="profile-info-value col-sm-4">
            <span class="editable" id="mother_name"><?= htmlspecialchars($staff['mother_name'] ?? 'N/A') ?></span>
        </div>
    </div>
    <div class="profile-user-info profile-user-info-striped">
        <div class="profile-info-name col-sm-3" style="text-align: left;"> Medical History
        </div>
        <div class="profile-info-value col-sm-10">
            <span class="editable" id="father_name"><?= htmlspecialchars($staff['medical_history'] ?? 'N/A') ?>
            </span>
        </div>
    </div>



</div>