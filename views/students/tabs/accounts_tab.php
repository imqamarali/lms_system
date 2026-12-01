<div id="accounts" class="tab-pane fade in <?php echo $selected == 'accounts' ? 'active' : '' ?>">


    <div class="profile-user-info profile-user-info-striped">
        <div class="profile-info-name col-sm-3" style="text-align: left;width:22%"> Bank
            Name </div>
        <div class="profile-info-value col-sm-3">
            <span class="editable" id="city"><?= htmlspecialchars($student['bank_name'] ?? '') ?></span>
        </div>
    </div>
    <div class="profile-user-info profile-user-info-striped">
        <div class="profile-info-name col-sm-3" style="text-align: left;width:22%"> Bank
            Account
            Number </div>
        <div class="profile-info-value col-sm-3">
            <span class="editable" id="email"><?= htmlspecialchars($student['bank_account_number'] ?? '') ?></span>
        </div>
    </div>
    <div class="profile-user-info profile-user-info-striped">
        <div class="profile-info-name col-sm-3" style="text-align: left;width:22%"> IFSC
            Code
        </div>
        <div class="profile-info-value col-sm-3">
            <span class="editable" id="dob"><?= htmlspecialchars($student['ifsc_code'] ?? '') ?></span>
        </div>
    </div>

    <div class="profile-user-info profile-user-info-striped" style="text-align: left;">

        <div class="profile-info-name col-sm-4" style="text-align: left;width:22%">
            National
            Identification Number</div>
        <div class="profile-info-value col-sm-4">
            <span class="editable"
                id="mobile_number"><?= htmlspecialchars($student['national_id_number'] ?? 'N/A') ?></span>
        </div>
    </div>

    <div class="profile-user-info profile-user-info-striped">
        <div class="profile-info-name col-sm-3" style="text-align: left;width:22%"> Local
            Identification Number </div>
        <div class="profile-info-value col-sm-2">
            <span class="editable" id="gender"><?= htmlspecialchars($student['local_id_number'] ?? '') ?></span>
        </div>
    </div>
    <div class="profile-user-info profile-user-info-striped">

        <div class="profile-info-name col-sm-4" style="text-align: left;width:22%"> RTE
            (Right to
            Education)
        </div>
        <div class="profile-info-value col-sm-4">
            <span class="editable" id="mobile_number"><?= htmlspecialchars($student['rte'] ?? 'N/A') ?></span>
        </div>
    </div>
    <div class="profile-user-info profile-user-info-striped">
        <div class="profile-info-name col-sm-3" style="text-align: left;width:22%"> Previous
            School
            Details </div>
        <div class="profile-info-value col-sm-5">
            <span class="editable" id="gender"><?= htmlspecialchars($student['previous_school'] ?? '') ?></span>
        </div>
    </div>
    <div class="profile-user-info profile-user-info-striped">

        <div class="profile-info-name col-sm-4" style="text-align: left;width:22%">
            Additional Note
        </div>
        <div class="profile-info-value col-sm-4">
            <span class="editable"
                id="mobile_number"><?= htmlspecialchars($student['additional_note'] ?? 'N/A') ?></span>
        </div>
    </div>


    <div class="space-10"></div>



</div>