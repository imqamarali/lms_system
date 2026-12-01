 <div class="main-content">
     <div class="main-content-inner">
         <div class="breadcrumbs ace-save-state" id="breadcrumbs">
             <ul class="breadcrumb">
                 <li>
                     <i class="ace-icon fa fa-home home-icon"></i>
                     <a href="#">Home</a>
                 </li>

                 <li class="active">User Profile</li>
             </ul><!-- /.breadcrumb -->


         </div>

         <div class="page-content">

             <div class="row">
                 <div class="col-xs-12">

                     <div>
                         <div id="user-profile-1" class="user-profile row">
                             <div class="col-xs-12 col-sm-3 center">
                                 <div>
                                     <span class="profile-picture">
                                         <img id="avatar" class="editable img-responsive"
                                             alt="<?= $user['first_name'] ?? '' ?>'s Avatar"
                                             src="<?= $user['profile_picture'] ?? "assets/images/avatars/profile-pic.jpg" ?>" />
                                     </span>

                                     <div class="space-4"></div>

                                     <div class="width-80 label label-info label-xlg arrowed-in arrowed-in-right">
                                         <div class="inline position-relative">
                                             <a href="#" class="user-title-label dropdown-toggle"
                                                 data-toggle="dropdown">
                                                 <i class="ace-icon fa fa-circle light-green"></i>
                                                 &nbsp;
                                                 <span class="white">
                                                     <span class="editable"
                                                         id="f_name"><?= $user['first_name'] ?? '' ?></span>
                                                     <span class="editable"
                                                         id="l_name"><?= $user['last_name'] ?? '' ?></span></span>
                                             </a>

                                             <ul class="align-left dropdown-menu dropdown-caret dropdown-lighter">
                                                 <li class="dropdown-header"> Change Status </li>

                                                 <li>
                                                     <a href="#">
                                                         <i class="ace-icon fa fa-circle green"></i>
                                                         &nbsp;
                                                         <span class="green">Available</span>
                                                     </a>
                                                 </li>

                                                 <li>
                                                     <a href="#">
                                                         <i class="ace-icon fa fa-circle red"></i>
                                                         &nbsp;
                                                         <span class="red">Busy</span>
                                                     </a>
                                                 </li>

                                                 <li>
                                                     <a href="#">
                                                         <i class="ace-icon fa fa-circle grey"></i>
                                                         &nbsp;
                                                         <span class="grey">Invisible</span>
                                                     </a>
                                                 </li>
                                             </ul>
                                         </div>
                                     </div>
                                 </div>

                                 <div class="space-6"></div>
                                 <div class="profile-contact-info">
                                     <div class="profile-contact-links align-center">
                                         <a href="index.php?r=modules/" class="btn btn-link">
                                             <i class="ace-icon fa fa-cogs bigger-120 black"></i>
                                             <?= $user['role_name'] ?? 'No Role Assigned' ?>
                                         </a>

                                     </div>

                                     <div class="space-6"></div>

                                     <div class="profile-social-links align-center">
                                         <a href="<?= $user['facebook'] ?? '#' ?>" class="tooltip-info" title=""
                                             data-original-title="Visit my Facebook" style="cursor:pointer">
                                             <i class="middle ace-icon fa fa-facebook-square fa-2x blue"></i>
                                         </a>

                                         <a href="<?= $user['whatsapp'] ?? '#' ?>" class="tooltip-info" title=""
                                             data-original-title="Visit my Whatsapp" style="cursor:pointer">
                                             <i class="fa fa-comments-o fa-2x green"></i>
                                         </a>
                                         <a href="<?= $user['instagram'] ?? '#' ?>" class="tooltip-error" title=""
                                             data-original-title="Visit my Instagram" style="cursor:pointer">
                                             <i class="middle ace-icon fa fa-instagram fa-2x red"></i>
                                         </a>

                                         <a href="<?= $user['pinterest'] ?? '#' ?>" class="tooltip-error" title=""
                                             data-original-title="Visit my Pinterest" style="cursor:pointer">
                                             <i class="middle ace-icon fa fa-pinterest-square fa-2x red"></i>
                                         </a>
                                     </div>
                                     <div class="hr hr12 dotted"></div>
                                 </div>



                                 <div class="hr hr12 dotted"></div>

                                 <div class="clearfix" style="display: none;">
                                     <div class="grid2">
                                         <span class="bigger-175 blue">25</span>

                                         <br />
                                         Followers
                                     </div>

                                     <div class="grid2">
                                         <span class="bigger-175 blue">12</span>

                                         <br />
                                         Following
                                     </div>
                                 </div>

                                 <div class="hr hr16 dotted"></div>
                             </div>

                             <div class="col-xs-12 col-sm-9">


                                 <div class="space-12"></div>

                                 <div class="profile-user-info profile-user-info-striped">
                                     <div class="profile-info-name col-sm-3"> Name </div>
                                     <div class="profile-info-value col-sm-9">
                                         <span class="editable" id="first_name"><?= $user['first_name'] ?? '' ?></span>
                                         <span class="editable" id="last_name"><?= $user['last_name'] ?? '' ?></span>
                                     </div>
                                 </div>
                                 <div class="profile-user-info profile-user-info-striped">
                                     <div class="profile-info-name col-sm-3"> Email </div>
                                     <div class="profile-info-value col-sm-5">
                                         <span class="editable" id="email"><?= $user['email'] ?></span>
                                     </div>
                                     <div class="profile-info-name col-sm-4"> Location </div>
                                     <div class="profile-info-value col-sm-4">
                                         <i class="fa fa-map-marker light-orange bigger-110"></i>
                                         <span class="editable" id="country"><?= $user['country'] ?? '' ?></span>,
                                         <span class="editable" id="city"><?= $user['city'] ?? '' ?></span>
                                     </div>
                                 </div>
                                 <div class="profile-user-info profile-user-info-striped">
                                     <div class="profile-info-name col-sm-3"> Birth Date </div>
                                     <div class="profile-info-value col-sm-5">
                                         <span class="editable" id="dob"><?= $user['date_of_birth'] ?? 20 ?></span>
                                     </div>
                                     <div class="profile-info-name col-sm-4"> About Me </div>
                                     <div class="profile-info-value col-sm-4">
                                         <span class="editable" id="about"><?= $user['about'] ?? '' ?></span>
                                     </div>
                                 </div>
                                 <div class="profile-user-info profile-user-info-striped">
                                     <div class="profile-info-name col-sm-3"> Facebook </div>
                                     <div class="profile-info-value col-sm-5">
                                         <span class="editable" id="facebook"><?= $user['facebook'] ?? 'N/A' ?></span>
                                     </div>
                                     <div class="profile-info-name col-sm-4"> Whatsapp </div>
                                     <div class="profile-info-value col-sm-4">
                                         <span class="editable" id="whatsapp"><?= $user['whatsapp'] ?? 'N/A' ?></span>
                                     </div>
                                 </div>
                                 <div class="profile-user-info profile-user-info-striped">
                                     <div class="profile-info-name col-sm-3"> Instagram </div>
                                     <div class="profile-info-value col-sm-5">
                                         <span class="editable" id="instagram"><?= $user['instagram'] ?? 'N/A' ?></span>
                                     </div>
                                     <div class="profile-info-name col-sm-4"> Pinterest </div>
                                     <div class="profile-info-value col-sm-4">
                                         <span class="editable" id="pinterest"><?= $user['pinterest'] ?? 'N/A' ?></span>
                                     </div>
                                 </div>

                                 <div class="space-12"></div>
                                 <div class="profile-user-info profile-user-info-striped">
                                     <div class="profile-info-name col-sm-4"> Username </div>
                                     <div class="profile-info-value col-sm-5">
                                         <span class="editable" id="username"><?= $user['username'] ?></span>
                                     </div>
                                     <div class="profile-info-name col-sm-4"> Password </div>
                                     <div class="profile-info-value col-sm-4">
                                         <span class="editable" id="password"><?= $user['password'] ?? "N/A" ?></span>
                                     </div>
                                 </div>


                                 <div class="space-20"></div>

                                 <div class="widget-box transparent" style="display:none">
                                     <div class="widget-header widget-header-small">
                                         <h4 class="widget-title blue smaller">
                                             <i class="ace-icon fa fa-rss orange"></i>
                                             Recent Activities
                                         </h4>

                                         <div class="widget-toolbar action-buttons">
                                             <a href="#" data-action="reload">
                                                 <i class="ace-icon fa fa-refresh blue"></i>
                                             </a>
                                             &nbsp;
                                             <a href="#" class="pink">
                                                 <i class="ace-icon fa fa-trash-o"></i>
                                             </a>
                                         </div>
                                     </div>

                                     <div class="widget-body">
                                         <div class="widget-main padding-8">
                                             <div id="profile-feed-1" class="profile-feed">
                                                 <div class="profile-activity clearfix">
                                                     <div>
                                                         <img class="pull-left" alt="Alex Doe's avatar"
                                                             src="assets/images/avatars/avatar5.png" />
                                                         <a class="user" href="#"> Alex Doe </a>
                                                         changed his profile photo.
                                                         <a href="#">Take a look</a>

                                                         <div class="time">
                                                             <i class="ace-icon fa fa-clock-o bigger-110"></i>
                                                             an hour ago
                                                         </div>
                                                     </div>

                                                     <div class="tools action-buttons">
                                                         <a href="#" class="blue">
                                                             <i class="ace-icon fa fa-pencil bigger-125"></i>
                                                         </a>

                                                         <a href="#" class="red">
                                                             <i class="ace-icon fa fa-times bigger-125"></i>
                                                         </a>
                                                     </div>
                                                 </div>

                                                 <div class="profile-activity clearfix">
                                                     <div>
                                                         <img class="pull-left" alt="Susan Smith's avatar"
                                                             src="assets/images/avatars/avatar1.png" />
                                                         <a class="user" href="#"> Susan Smith </a>

                                                         is now friends with Alex Doe.
                                                         <div class="time">
                                                             <i class="ace-icon fa fa-clock-o bigger-110"></i>
                                                             2 hours ago
                                                         </div>
                                                     </div>

                                                     <div class="tools action-buttons">
                                                         <a href="#" class="blue">
                                                             <i class="ace-icon fa fa-pencil bigger-125"></i>
                                                         </a>

                                                         <a href="#" class="red">
                                                             <i class="ace-icon fa fa-times bigger-125"></i>
                                                         </a>
                                                     </div>
                                                 </div>

                                                 <div class="profile-activity clearfix">
                                                     <div>
                                                         <i
                                                             class="pull-left thumbicon fa fa-check btn-success no-hover"></i>
                                                         <a class="user" href="#"> Alex Doe </a>
                                                         joined
                                                         <a href="#">Country Music</a>

                                                         group.
                                                         <div class="time">
                                                             <i class="ace-icon fa fa-clock-o bigger-110"></i>
                                                             5 hours ago
                                                         </div>
                                                     </div>

                                                     <div class="tools action-buttons">
                                                         <a href="#" class="blue">
                                                             <i class="ace-icon fa fa-pencil bigger-125"></i>
                                                         </a>

                                                         <a href="#" class="red">
                                                             <i class="ace-icon fa fa-times bigger-125"></i>
                                                         </a>
                                                     </div>
                                                 </div>

                                                 <div class="profile-activity clearfix">
                                                     <div>
                                                         <i
                                                             class="pull-left thumbicon fa fa-picture-o btn-info no-hover"></i>
                                                         <a class="user" href="#"> Alex Doe </a>
                                                         uploaded a new photo.
                                                         <a href="#">Take a look</a>

                                                         <div class="time">
                                                             <i class="ace-icon fa fa-clock-o bigger-110"></i>
                                                             5 hours ago
                                                         </div>
                                                     </div>

                                                     <div class="tools action-buttons">
                                                         <a href="#" class="blue">
                                                             <i class="ace-icon fa fa-pencil bigger-125"></i>
                                                         </a>

                                                         <a href="#" class="red">
                                                             <i class="ace-icon fa fa-times bigger-125"></i>
                                                         </a>
                                                     </div>
                                                 </div>
                                             </div>
                                         </div>
                                     </div>
                                 </div>


                                 <div class="space-6" style="display:none"></div>

                                 <div class="center" style="display:none">
                                     <button type="button" class="btn btn-sm btn-primary btn-white btn-round">
                                         <i class="ace-icon fa fa-rss bigger-150 middle orange2"></i>
                                         <span class="bigger-110">View more activities</span>

                                         <i class="icon-on-right ace-icon fa fa-arrow-right"></i>
                                     </button>
                                 </div>
                             </div>
                         </div>
                     </div>


                     <!-- PAGE CONTENT ENDS -->
                 </div><!-- /.col -->
             </div><!-- /.row -->
         </div><!-- /.page-content -->
     </div>
 </div><!-- /.main-content -->


 <script type="text/javascript">
jQuery(function($) {
    // Set default options for editable fields
    $.fn.editable.defaults.mode = 'inline';
    $.fn.editableform.loading =
        "<div class='editableform-loading'><i class='ace-icon fa fa-spinner fa-spin fa-2x light-blue'></i></div>";
    $.fn.editableform.buttons =
        '<button type="submit" class="btn btn-info editable-submit"><i class="ace-icon fa fa-check"></i></button>' +
        '<button type="button" class="btn editable-cancel"><i class="ace-icon fa fa-times"></i></button>';

    // Function to submit edited data via AJAX
    function submitData(fieldName, newValue) {
        const csrfToken = $('meta[name="csrf-token"]').attr('content') || $('#csrf_token').val();

        $.ajax({
            url: 'index.php?r=config/update',
            type: 'POST',
            data: {
                [fieldName]: newValue,
                'csrf_token': csrfToken // Add CSRF token to the data
            },
            success: function(response) {
                console.log('Data submitted successfully:', response);
            },
            error: function(jqXHR, textStatus, errorThrown) {
                console.error('Error submitting data:', textStatus, errorThrown);
            }
        });
    }

    // Initialize editable fields
    const initEditableField = (selector, options) => {
        $(selector).editable({
            ...options,
            success: function(response, newValue) {
                submitData(options.name, newValue); // Submit data after success
            }
        });
    };

    // Editable fields configuration
    initEditableField('#username', {
        type: 'text',
        name: 'username'
    });
    initEditableField('#password', {
        type: 'text',
        name: 'password'
    });

    const countries = [{
        id: "PK",
        text: "Pakistan"
    }];
    const cities = {
        "PK": [{
                id: "Karachi",
                text: "Karachi"
            },
            {
                id: "Lahore",
                text: "Lahore"
            },
            {
                id: "Islamabad",
                text: "Islamabad"
            },
            {
                id: "Rawalpindi",
                text: "Rawalpindi"
            },
            {
                id: "Peshawar",
                text: "Peshawar"
            },
            {
                id: "Multan",
                text: "Multan"
            },
            {
                id: "Faisalabad",
                text: "Faisalabad"
            }
        ]
    };

    let currentValue = "PK";

    // Country selection
    $('#country').editable({
        type: 'select2',
        value: 'PK',
        source: countries,
        select2: {
            width: 140
        },
        success: function(response, newValue) {
            if (currentValue === newValue) return;
            currentValue = newValue;
            const newSource = newValue ? cities[newValue] : [];
            $('#city').editable('destroy').editable({
                type: 'select2',
                source: newSource,
                select2: {
                    width: 140
                }
            }).editable('setValue', null);
        }
    });

    // City selection
    initEditableField('#city', {
        type: 'select2',
        source: cities[currentValue],
        select2: {
            width: 140
        },
        name: 'city' // Add name for the field
    });

    // Other editable fields
    initEditableField('#dob', {
        type: 'adate',
        date: {
            format: 'yyyy-mm-dd',
            viewformat: 'yyyy/mm/dd',
            weekStart: 1
        },
        name: 'date_of_birth'
    });

    const spinnerOptions = {
        type: 'spinner',
        min: 16,
        max: 99,
        step: 1
    };
    initEditableField('#first_name', {
        ...spinnerOptions,
        name: 'first_name'
    });
    initEditableField('#last_name', {
        ...spinnerOptions,
        name: 'last_name'
    });
    initEditableField('#age', {
        ...spinnerOptions,
        name: 'age'
    });
    initEditableField('#email', {
        ...spinnerOptions,
        name: 'email'
    });
    initEditableField('#facebook', {
        ...spinnerOptions,
        name: 'facebook'
    });
    initEditableField('#whatsapp', {
        ...spinnerOptions,
        name: 'whatsapp'
    });
    initEditableField('#instagram', {
        ...spinnerOptions,
        name: 'instagram'
    });
    initEditableField('#pinterest', {
        ...spinnerOptions,
        name: 'pinterest'
    });

    // Login editable with slider
    $('#login').editable({
        type: 'slider',
        name: 'login',
        slider: {
            min: 1,
            max: 50,
            width: 100
        },
        success: function(response, newValue) {
            $(this).html(newValue + (newValue === 1 ? " hour ago" : " hours ago"));
            submitData('login', newValue); // Submit data for login
        }
    });

    // About me editable with WYSIWYG
    initEditableField('#about', {
        mode: 'inline',
        type: 'wysiwyg',
        name: 'about'
    });

    // Avatar editable
    try {
        document.createElement('IMG').appendChild(document.createElement('B'));
    } catch (e) {
        Image.prototype.appendChild = function() {};
    }

    let lastGritter;
    $('#avatar').editable({
        type: 'image',
        name: 'avatar',
        image: {
            btn_choose: 'Change Avatar',
            droppable: true,
            maxSize: 10485760, // 10MB limit (can be adjusted or removed)
            name: 'avatar',
            on_error: function(error_type) {
                if (lastGritter) $.gritter.remove(lastGritter);
                if (error_type === 1) {
                    lastGritter = $.gritter.add({
                        title: 'File is not an image!',
                        text: 'Please choose a jpg|jpeg|gif|png|webp image!',
                        class_name: 'gritter-error gritter-center'
                    });
                } else if (error_type === 2) {
                    lastGritter = $.gritter.add({
                        title: 'File too large!',
                        text: 'Image size should not exceed 10MB!',
                        class_name: 'gritter-error gritter-center'
                    });
                }
            },
            on_success: function() {
                $.gritter.removeAll();
            }
        },
        url: function(params) {
            const deferred = new $.Deferred();
            const value = $('#avatar').next().find('input[type=hidden]:eq(0)').val();

            if (!value) {
                deferred.resolve();
                return deferred.promise();
            }

            setTimeout(function() {
                if ("FileReader" in window) {
                    const thumb = $('#avatar').next().find('img').data('thumb');
                    if (thumb) $('#avatar').get(0).src = thumb;
                }

                deferred.resolve({
                    status: 'OK'
                });
                if (lastGritter) $.gritter.remove(lastGritter);
                lastGritter = $.gritter.add({
                    title: 'Avatar Updated!',
                    text: 'Uploading to server can be easily implemented.',
                    class_name: 'gritter-info gritter-center'
                });
            }, parseInt(Math.random() * 800 + 800));

            return deferred.promise();
        },
        success: function(response, newValue) {

            submitData1('avatar', newValue); // Submit data for avatar
        }
    });

    function submitData1(fieldName, newValue) {
        const fileInput = $('#avatar').next().find('input[type=file]')[0];

        if (!fileInput || !fileInput.files.length) {
            console.error('No file selected');
            return;
        }

        const formData = new FormData();
        formData.append('csrf_token', yii.getCsrfToken());
        formData.append('profile_file', fileInput.files[0]);
        formData.append(fieldName, newValue);

        $.ajax({
            url: 'index.php?r=config/update',
            type: 'POST',
            data: formData,
            processData: false, // Important for FormData
            contentType: false, // Important for FormData
            success: function(response) {
                try {
                    const result = typeof response === 'string' ? JSON.parse(response) : response;
                    if (result.toast) {
                        $.gritter.add({
                            title: 'Success!',
                            text: result.message,
                            class_name: 'gritter-success gritter-center',
                            time: 3000
                        });

                        // Reload page after 1.5 seconds to show new profile picture
                        setTimeout(function() {
                            location.reload();
                        }, 1500);
                    } else {
                        $.gritter.add({
                            title: 'Error!',
                            text: result.message || 'Upload failed',
                            class_name: 'gritter-error gritter-center',
                            time: 5000
                        });
                    }
                } catch (e) {
                    $.gritter.add({
                        title: 'Error!',
                        text: 'Failed to parse server response',
                        class_name: 'gritter-error gritter-center',
                        time: 5000
                    });
                }
            },
            error: function(xhr, status, error) {
                $.gritter.add({
                    title: 'Server Error!',
                    text: 'Something went wrong: ' + (error || 'Unknown error'),
                    class_name: 'gritter-error gritter-center',
                    time: 5000
                });
            }
        });
    }


    // Profile feed scrolling
    $('#profile-feed-1').ace_scroll({
        height: '250px',
        mouseWheelLock: true,
        alwaysVisible: true
    });

    $('a[data-original-title]').tooltip();

    // Change profile view
    $('[data-toggle="buttons"] .btn').on('click', function() {
        const which = parseInt($(this).find('input[type=radio]').val());
        $('.user-profile').parent().addClass('hide');
        $('#user-profile-' + which).parent().removeClass('hide');
    });

    // Clean up on page exit
    $(document).one('ajaxloadstart.page', function() {
        try {
            $('.editable').editable('destroy');
        } catch (e) {}
        $('[class*=select2]').remove();
    });
});
 </script>