<div id="home" class="tab-pane fade in <?php echo $selected == 'home' ? 'active' : '' ?>">


    <div class="profile-user-info profile-user-info-striped">
        <div class="profile-info-name col-sm-3" style="text-align: left;"> Email </div>
        <div class="profile-info-value col-sm-5">
            <span class="editable" id="email"><?= htmlspecialchars($student['email'] ?? '') ?></span>
        </div>
        <div class="profile-info-name col-sm-4" style="text-align: left;"> Category </div>
        <div class="profile-info-value col-sm-4">
            <span class="editable" id="city"><?= htmlspecialchars($student['student_categories_name'] ?? '') ?></span>
        </div>
    </div>

    <div class="profile-user-info profile-user-info-striped" style="text-align: left;">
        <div class="profile-info-name col-sm-3" style="text-align: left;"> Date of Birth
        </div>
        <div class="profile-info-value col-sm-5">
            <span class="editable" id="dob"><?= htmlspecialchars($student['dob'] ?? '') ?></span>
        </div>
        <div class="profile-info-name col-sm-4" style="text-align: left;"> Mobile No </div>
        <div class="profile-info-value col-sm-4">
            <span class="editable" id="mobile_number"><?= htmlspecialchars($student['mobile_number'] ?? 'N/A') ?></span>
        </div>
    </div>

    <div class="profile-user-info profile-user-info-striped">
        <div class="profile-info-name col-sm-3" style="text-align: left;"> Gender </div>
        <div class="profile-info-value col-sm-5">
            <span class="editable" id="gender"><?= htmlspecialchars($student['gender'] ?? '') ?></span>
        </div>
        <div class="profile-info-name col-sm-4" style="text-align: left;"> Blood Group
        </div>
        <div class="profile-info-value col-sm-4">
            <span class="editable"
                id="mobile_number"><?= htmlspecialchars($student['blood_group_name'] ?? 'N/A') ?></span>
        </div>
    </div>
    <div class="profile-user-info profile-user-info-striped">
        <div class="profile-info-name col-sm-3" style="text-align: left;"> Religion </div>
        <div class="profile-info-value col-sm-5">
            <span class="editable" id="gender"><?= htmlspecialchars($student['religion'] ?? '') ?></span>
        </div>
        <div class="profile-info-name col-sm-4" style="text-align: left;"> Caste
        </div>
        <div class="profile-info-value col-sm-4">
            <span class="editable" id="mobile_number"><?= htmlspecialchars($student['caste'] ?? 'N/A') ?></span>
        </div>
    </div>

    <div class="profile-user-info profile-user-info-striped">
        <div class="profile-info-name col-sm-3" style="text-align: left;"> Height
        </div>
        <div class="profile-info-value col-sm-5">
            <span class="editable" id="father_name"><?= htmlspecialchars($student['height'] ?? 'N/A') ?></span>
        </div>
        <div class="profile-info-name col-sm-4" style="text-align: left;"> Weight
        </div>
        <div class="profile-info-value col-sm-4">
            <span class="editable" id="mother_name"><?= htmlspecialchars($student['weight'] ?? 'N/A') ?></span>
        </div>
    </div>
    <div class="profile-user-info profile-user-info-striped">
        <div class="profile-info-name col-sm-3" style="text-align: left;"> Father’s Name
        </div>
        <div class="profile-info-value col-sm-5">
            <span class="editable" id="father_name"><?= htmlspecialchars($student['father_name'] ?? 'N/A') ?></span>
        </div>
        <div class="profile-info-name col-sm-4" style="text-align: left;"> Mother's Name
        </div>
        <div class="profile-info-value col-sm-4">
            <span class="editable" id="mother_name"><?= htmlspecialchars($student['mother_name'] ?? 'N/A') ?></span>
        </div>
    </div>
    <div class="profile-user-info profile-user-info-striped">
        <div class="profile-info-name col-sm-3" style="text-align: left;"> Medical History
        </div>
        <div class="profile-info-value col-sm-10">
            <span class="editable" id="father_name"><?= htmlspecialchars($student['medical_history'] ?? 'N/A') ?>
            </span>
        </div>
    </div>

    <div class="space-10"></div>

    <div class="profile-user-info profile-user-info-striped"
        style="display: flex;flex-direction: row;flex-wrap: nowrap;align-content: center;justify-content: space-between;align-items: center;">
        <div class="profile-info-name col-sm-2" style="text-align: left;"> Father Name
        </div>
        <div class="profile-info-value col-sm-2">
            <span class="editable" id="email"><?= htmlspecialchars($student['father_name'] ?? '') ?></span>
        </div>
        <div class="profile-info-name col-sm-2" style="text-align: left;"> Phone </div>
        <div class="profile-info-value col-sm-2">
            <span class="editable" id="city"><?= htmlspecialchars($student['father_phone'] ?? '') ?></span>
        </div>
        <div class="profile-info-name col-sm-2" style="text-align: left;">Occupation </div>
        <div class="profile-info-value col-sm-2">
            <span class="editable" id="city"><?= htmlspecialchars($student['father_occupation'] ?? '') ?></span>
        </div>
        <div class="profile-info-value col-sm-1">

            <img src="https://cdn.pixabay.com/photo/2015/03/04/22/35/avatar-659652_640.png" alt="Student Photo"
                class="img-responsive"
                style="max-width: 75%; height: auto; border: 2px solid #ddd; border-radius: 5px; box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);">
        </div>
    </div>

    <div class="profile-user-info profile-user-info-striped"
        style="display: flex;flex-direction: row;flex-wrap: nowrap;align-content: center;justify-content: space-between;align-items: center;">
        <div class="profile-info-name col-sm-2" style="text-align: left;"> Mother's Name
        </div>
        <div class="profile-info-value col-sm-2">
            <span class="editable" id="email"><?= htmlspecialchars($student['mother_name'] ?? '') ?></span>
        </div>
        <div class="profile-info-name col-sm-2" style="text-align: left;"> Phone </div>
        <div class="profile-info-value col-sm-2">
            <span class="editable" id="city"><?= htmlspecialchars($student['mother_phone'] ?? '') ?></span>
        </div>
        <div class="profile-info-name col-sm-2" style="text-align: left;">Occupation </div>
        <div class="profile-info-value col-sm-2">
            <span class="editable" id="city"><?= htmlspecialchars($student['mother_occupation'] ?? '') ?></span>
        </div>
        <div class="profile-info-value col-sm-1">

            <img src="https://cdn.pixabay.com/photo/2015/03/04/22/35/avatar-659652_640.png" alt="Student Photo"
                class="img-responsive"
                style="max-width: 75%; height: auto; border: 2px solid #ddd; border-radius: 5px; box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);">
        </div>
    </div>


    <div class="profile-user-info profile-user-info-striped"
        style="display: flex;flex-direction: row;flex-wrap: nowrap;align-content: center;justify-content: space-between;align-items: center;">
        <div class="profile-info-name col-sm-2" style="text-align: left;"> Guardian's Name
        </div>
        <div class="profile-info-value col-sm-2">
            <span class="editable" id="email"><?= htmlspecialchars($student['mother_name'] ?? '') ?></span>
        </div>
        <div class="profile-info-name col-sm-2" style="text-align: left;"> Guardian's Phone
        </div>
        <div class="profile-info-value col-sm-2">
            <span class="editable" id="city"><?= htmlspecialchars($student['guardian_phone'] ?? '') ?></span>
        </div>
        <div class="profile-info-name col-sm-2" style="text-align: left;">Guardian's Email
        </div>
        <div class="profile-info-value col-sm-2">
            <span class="editable" id="city"><?= htmlspecialchars($student['guardian_email'] ?? '') ?></span>
        </div>
        <div class="profile-info-value col-sm-1">

            <img src="https://cdn.pixabay.com/photo/2015/03/04/22/35/avatar-659652_640.png" alt="Student Photo"
                class="img-responsive"
                style="max-width: 75%; height: auto; border: 2px solid #ddd; border-radius: 5px; box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);">
        </div>
    </div>
    <div class="profile-user-info profile-user-info-striped"
        style="display: flex;flex-direction: row;flex-wrap: nowrap;align-content: center;justify-content: space-between;align-items: center;">
        <div class="profile-info-name col-sm-2" style="text-align: left;"> Guardian's
            Occupation
        </div>
        <div class="profile-info-value col-sm-2">
            <span class="editable" id="email"><?= htmlspecialchars($student['guardian_occupation'] ?? '') ?></span>
        </div>
        <div class="profile-info-name col-sm-2" style="text-align: left;"> Guardian's
            Relation
        </div>
        <div class="profile-info-value col-sm-2">
            <span class="editable" id="city"><?= htmlspecialchars($student['relation'] ?? '') ?></span>
        </div>
        <div class="profile-info-name col-sm-2" style="text-align: left;">Guardian's Address
        </div>
        <div class="profile-info-value col-sm-2">
            <span class="editable" id="city"><?= htmlspecialchars($student['guardian_address'] ?? '') ?></span>
        </div>
        <div class="profile-info-value col-sm-1">

        </div>
    </div>
    </script>


</div>