<div id="accounts" class="tab-pane fade in <?php echo $selected == 'accounts' ? 'active' : '' ?>">

    <div class="profile-user-info profile-user-info-striped">
        <div class="profile-info-name col-sm-3" style="text-align: left;width:22%">Account Title</div>
        <div class="profile-info-value col-sm-3">
            <span class="editable" id="email"><?= htmlspecialchars($staff['account_title'] ?? '') ?></span>
        </div>
    </div>
    <div class="profile-user-info profile-user-info-striped">
        <div class="profile-info-name col-sm-3" style="text-align: left;width:22%"> Bank
            Name </div>
        <div class="profile-info-value col-sm-3">
            <span class="editable" id="city"><?= htmlspecialchars($staff['bank_name'] ?? '') ?></span>
        </div>
    </div>
    <div class="profile-user-info profile-user-info-striped">
        <div class="profile-info-name col-sm-3" style="text-align: left;width:22%"> Bank
            Account
            Number </div>
        <div class="profile-info-value col-sm-3">
            <span class="editable" id="email"><?= htmlspecialchars($staff['account_no'] ?? '') ?></span>
        </div>
    </div>
    <div class="profile-user-info profile-user-info-striped">
        <div class="profile-info-name col-sm-3" style="text-align: left;width:22%"> Bank Branch</div>
        <div class="profile-info-value col-sm-3">
            <span class="editable" id="city"><?= htmlspecialchars($staff['bank_branch'] ?? '') ?></span>
        </div>
    </div>
    <div class="profile-user-info profile-user-info-striped">
        <div class="profile-info-name col-sm-3" style="text-align: left;width:22%"> IFSC
            Code
        </div>
        <div class="profile-info-value col-sm-3">
            <span class="editable" id="dob"><?= htmlspecialchars($staff['fsc_code'] ?? '') ?></span>
        </div>
    </div>
    <div class="space-10"></div>



</div>