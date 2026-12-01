<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Fee Collection</a>
                </li>
                <li class="active">Fee Details</li>
            </ul>
        </div>
        <div class="page-content">

            <div class="col-xs-12 center">
                <div class="profile-user-info profile-user-info-striped" style="text-align: left">
                    <div class="profile-info-name col-sm-3" style="text-align: left"> Admission no </div>
                    <div class="profile-info-value col-sm-5">
                        <span class="editable" id="first_name"><?= $student['admission_no'] ?? '' ?></span>
                    </div>
                    <div class="profile-info-name col-sm-3" style="text-align: left"> Name </div>
                    <div class="profile-info-value col-sm-5">
                        <a
                            href="index.php?r=students/students_profile&id=<?= $student['student_id'] ?>"><?= $student['std_name'] ?></a>

                    </div>
                </div>
                <div class="profile-user-info profile-user-info-striped" style="text-align: left">
                    <div class="profile-info-name col-sm-3" style="text-align: left"> Father Name </div>
                    <div class="profile-info-value col-sm-5">
                        <span class="editable" id="email"><?= $student['father_name'] ?? '' ?></span>
                    </div>
                    <div class="profile-info-name col-sm-4" style="text-align: left"> Class </div>
                    <div class="profile-info-value col-sm-4">
                        <a href="index.php?r=academics/index&flag=classes"><?= $student['class_name'] ?></a>
                        (<a href="index.php?r=academics/index&flag=sections"><?= $student['section_name'] ?></a>)
                    </div>
                </div>
                <div class="profile-user-info profile-user-info-striped" style="text-align: left">
                    <div class="profile-info-name col-sm-3" style="text-align: left"> Birth Date </div>
                    <div class="profile-info-value col-sm-5">
                        <span class="editable" id="dob"><?= $student['dob'] ?? '-' ?></span>
                    </div>
                    <div class="profile-info-name col-sm-4" style="text-align: left"> Phone No </div>
                    <div class="profile-info-value col-sm-4">
                        <span class="editable" id="about"><?= $student['mobile_number'] ?? '-' ?></span>
                    </div>
                </div>

            </div>
        </div>
    </div>