<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Students Information</a>
                </li>
                <li class="active">Import Students</li>
            </ul>


            <div class="nav-search" id="nav-search">
                <span class="input-icon">
                    <a href="index.php?r=students/downloadcsv">
                        <button type="submit" class="btn btn-grey btn-sm">
                            <span class="ace-icon fa fa-download icon-on-right bigger-110"></span>&nbsp; Download Sample
                            Import File
                        </button>
                    </a>
                </span>
            </div><!-- /.nav-search -->
        </div>

        <div class="page-content">

            <?php if (Yii::$app->session->hasFlash('success')): ?>
                <div class="alert alert-success" id="success-message">
                    <button type="button" class="close" data-dismiss="alert">
                        <i class="ace-icon fa fa-times"></i>
                    </button>
                    <?= Yii::$app->session->getFlash('success') ?>
                </div>
            <?php endif; ?>

            <?php if (Yii::$app->session->hasFlash('error')): ?>
                <button type="button" class="close" data-dismiss="alert">
                    <i class="ace-icon fa fa-times"></i>
                </button>
                <div class="alert alert-danger" id="error-message">
                    <?= Yii::$app->session->getFlash('error') ?>
                </div>
            <?php endif; ?>


            <div class="row">
                <div class="col-xs-12">
                    <div class="col-md-12">
                        <div class="box box-info" style="padding:0px;">

                            <div class="box-body">
                                <br>
                                1. Your CSV data should be in the format below. The first line of your CSV file should
                                be the column headers as in the table example. Also make sure that your file is UTF-8 to
                                avoid unnecessary encoding problems. <br>
                                2. If the column you are trying to import is date make sure that is formatted in format
                                Y-m-d (2024-10-22). <br>
                                3. Duplicate Admission Number (unique) rows will not be imported. <br>
                                4. For student Gender use Male, Female value. <br>
                                5. For student Blood Group use O+, A+, B+, AB+, O-, A-, B-, AB- value.<br>
                                6. For RTE use Yes, No value.<br>
                                7. For If Guardian Is user father,mother,other value.<br>
                                8. Category name comes from other table so for category, enter Category Id (Category Id
                                can be found on category page ).<br>
                                9. Student house comes from other table so for student house, enter Student House Id
                                (Student House Id can be found on student house page ).
                                <hr>
                            </div>
                            <div class="box-body table-responsive">

                                <div id="sampledata_wrapper" class="dataTables_wrapper no-footer">
                                    <table class="table table-striped table-bordered table-hover dataTable no-footer"
                                        id="sampledata" role="grid">

                                        <tbody>
                                            <tr role="row">
                                                <th class="sorting_disabled" rowspan="1" colspan="1"
                                                    style="width: 64px;">
                                                    <span class="text-red">*</span><span>Admission
                                                        No</span>
                                                </th>
                                                <th class="sorting_disabled" rowspan="1" colspan="1"><span>Roll
                                                        No.</span></th>
                                                <th class="sorting_disabled" rowspan="1" colspan="1"><span>First
                                                        Name</span></th>
                                                <th class="sorting_disabled" rowspan="1" colspan="1"><span>Middle
                                                        Name</span></th>
                                                <th class="sorting_disabled" rowspan="1" colspan="1"><span>Last
                                                        Name</span></th>
                                                <th class="sorting_disabled" rowspan="1" colspan="1"><span
                                                        class="text-red">*</span><span>Gender</span></th>
                                                <th class="sorting_disabled" rowspan="1" colspan="1"><span
                                                        class="text-red">*</span><span>Date of
                                                        Birth</span></th>
                                                <th class="sorting_disabled" rowspan="1" colspan="1"
                                                    style="width: 54px;">
                                                    <span>Category</span>
                                                </th>
                                                <th class="sorting_disabled" rowspan="1" colspan="1"
                                                    style="width: 49px;">
                                                    <span>Religion</span>
                                                </th>
                                                <th class="sorting_disabled" rowspan="1" colspan="1"><span>Cast</span>
                                                </th>
                                                <th class="sorting_disabled" rowspan="1" colspan="1"><span>Mobile
                                                        No.</span></th>
                                                <th class="sorting_disabled" rowspan="1" colspan="1"><span>Email</span>
                                                </th>
                                                <th class="sorting_disabled" rowspan="1" colspan="1"
                                                    style="width: 64px;">
                                                    <span>Admission Date</span>
                                                </th>
                                                <th class="sorting_disabled" rowspan="1" colspan="1"><span>Blood
                                                        Group</span></th>
                                                <th class="sorting_disabled" rowspan="1" colspan="1"><span>House</span>
                                                </th>
                                                <th class="sorting_disabled" rowspan="1" colspan="1"><span>Height</span>
                                                </th>
                                                <th class="sorting_disabled" rowspan="1" colspan="1"><span>Weight</span>
                                                </th>
                                                <th class="sorting_disabled" rowspan="1" colspan="1"
                                                    style="width: 83px;">
                                                    <span>Measurement Date</span>
                                                </th>
                                                <th class="sorting_disabled" rowspan="1" colspan="1"><span>Father
                                                        Name</span></th>
                                                <th class="sorting_disabled" rowspan="1" colspan="1"><span>Father
                                                        Phone</span></th>
                                                <th class="sorting_disabled" rowspan="1" colspan="1"
                                                    style="width: 68px;">
                                                    <span>Father Occupation</span>
                                                </th>
                                                <th class="sorting_disabled" rowspan="1" colspan="1"><span>Mother
                                                        Name</span></th>
                                                <th class="sorting_disabled" rowspan="1" colspan="1"><span>Mother
                                                        Phone</span></th>
                                                <th class="sorting_disabled" rowspan="1" colspan="1"
                                                    style="width: 68px;">
                                                    <span>Mother Occupation</span>
                                                </th>
                                                <th class="sorting_disabled" rowspan="1" colspan="1"
                                                    style="width: 54px;">
                                                    <span class="text-red">*</span><span>If
                                                        Guardian Is</span>
                                                </th>
                                                <th class="sorting_disabled" rowspan="1" colspan="1"
                                                    style="width: 54px;">
                                                    <span class="text-red">*</span><span>Guardian
                                                        Name</span>
                                                </th>
                                                <th class="sorting_disabled" rowspan="1" colspan="1"
                                                    style="width: 54px;">
                                                    <span>Guardian Relation</span>
                                                </th>
                                                <th class="sorting_disabled" rowspan="1" colspan="1"
                                                    style="width: 54px;">
                                                    <span>Guardian Email</span>
                                                </th>
                                                <th class="sorting_disabled" rowspan="1" colspan="1"
                                                    style="width: 54px;">
                                                    <span class="text-red">*</span><span>Guardian
                                                        Phone</span>
                                                </th>
                                                <th class="sorting_disabled" rowspan="1" colspan="1"
                                                    style="width: 68px;">
                                                    <span>Guardian Occupation</span>
                                                </th>
                                                <th class="sorting_disabled" rowspan="1" colspan="1"
                                                    style="width: 54px;">
                                                    <span>Guardian Address</span>
                                                </th>
                                                <th class="sorting_disabled" rowspan="1" colspan="1"
                                                    style="width: 49px;">
                                                    <span>Current Address</span>
                                                </th>
                                                <th class="sorting_disabled" rowspan="1" colspan="1"
                                                    style="width: 66px;">
                                                    <span>Permanent Address</span>
                                                </th>
                                                <th class="sorting_disabled" rowspan="1" colspan="1"
                                                    style="width: 50px;">
                                                    <span>Bank Account No</span>
                                                </th>
                                                <th class="sorting_disabled" rowspan="1" colspan="1"><span>Bank
                                                        Name</span></th>
                                                <th class="sorting_disabled" rowspan="1" colspan="1"><span>IFSC
                                                        Code</span></th>
                                                <th class="sorting_disabled" rowspan="1" colspan="1"
                                                    style="width: 80px;">
                                                    <span>National Identification No</span>
                                                </th>
                                                <th class="sorting_disabled" rowspan="1" colspan="1"
                                                    style="width: 80px;">
                                                    <span>Local Identification No</span>
                                                </th>
                                                <th class="sorting_disabled" rowspan="1" colspan="1"><span>RTE</span>
                                                </th>
                                                <th class="sorting_disabled" rowspan="1" colspan="1"
                                                    style="width: 53px;">
                                                    <span>Previous School Details</span>
                                                </th>
                                                <th class="sorting_disabled" rowspan="1" colspan="1"><span>Note</span>
                                                </th>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <hr>

                            <form action="index.php?r=students/import" id="employeeform" name="employeeform"
                                method="post" enctype="multipart/form-data">
                                <fieldset>
                                    <input type="hidden" name="ci_csrf_token" value="">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1">Class</label><small class="req">
                                                    *</small>
                                                <select autofocus="" id="class_id" name="class_id" class="form-control"
                                                    autocomplete="off" required>
                                                    <option value="">Select</option>
                                                    <?php foreach ($classes as $class): ?>
                                                        <option value="<?= htmlspecialchars($class['id']) ?>">
                                                            <?= htmlspecialchars($class['class_name']) ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <span class="text-danger"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1">Section</label><small class="req">
                                                    *</small>
                                                <select id="section_id" name="section_id" class="form-control" required>
                                                    <option value="">Select</option>
                                                    <?php foreach ($sections as $section): ?>
                                                        <option value="<?= htmlspecialchars($section['id']) ?>">
                                                            <?= htmlspecialchars($section['section_name']) ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <span class="text-danger"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <input name="importfile" type="file" id="id-input-file-3" accept=".csv"
                                                required />
                                        </div>
                                        <div class="col-md-6 pt20">
                                            <button type="submit" class="btn btn-info pull-right">Import
                                                Student</button>
                                        </div>

                                    </div>
                                </fieldset>
                            </form>
                            <div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div><!-- /.page-content -->
    </div>
</div>


<script>
    function showSpinner() {
        document.getElementById('table-overlay').style.display = 'flex';

        // Simulate a refresh action by hiding the spinner after 2 seconds
        setTimeout(() => {
            document.getElementById('table-overlay').style.display = 'none';
        }, 2000);
    }
</script>

<!-- Include Bootstrap JS for modal functionality -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<script src="assets/js/ace-elements.min.js"></script>
<script src="assets/js/ace.min.js"></script>

<!-- inline scripts related to this page -->
<script type="text/javascript">
    jQuery(function($) {


        $('#id-input-file-3').ace_file_input({
            style: 'well',
            btn_choose: 'Select CSV File *',
            btn_change: null,
            no_icon: 'ace-icon fa fa-cloud-upload',
            droppable: true,
            thumbnail: 'small',
            preview_error: function(filename, error_code) {

            }

        }).on('change', function() {
            //console.log($(this).data('ace_input_files'));
            //console.log($(this).data('ace_input_method'));
        });
        $('#id-file-format').removeAttr('checked').on('change', function() {
            var whitelist_ext, whitelist_mime;
            var btn_choose
            var no_icon
            if (this.checked) {
                btn_choose = "Drop images here or click to choose";
                no_icon = "ace-icon fa fa-picture-o";

                whitelist_ext = ["jpeg", "jpg", "png", "gif", "bmp"];
                whitelist_mime = ["image/jpg", "image/jpeg", "image/png", "image/gif", "image/bmp"];
            } else {
                btn_choose = "Drop files here or click to choose";
                no_icon = "ace-icon fa fa-cloud-upload";

                whitelist_ext = null; //all extensions are acceptable
                whitelist_mime = null; //all mimes are acceptable
            }
            var file_input = $('#id-input-file-3');
            file_input
                .ace_file_input('update_settings', {
                    'btn_choose': btn_choose,
                    'no_icon': no_icon,
                    'allowExt': whitelist_ext,
                    'allowMime': whitelist_mime
                })
            file_input.ace_file_input('reset_input');

            file_input
                .off('file.error.ace')
                .on('file.error.ace', function(e, info) {
                    //console.log(info.file_count);//number of selected files
                    //console.log(info.invalid_count);//number of invalid files
                    //console.log(info.error_list);//a list of errors in the following format

                    //info.error_count['ext']
                    //info.error_count['mime']
                    //info.error_count['size']

                    //info.error_list['ext']  = [list of file names with invalid extension]
                    //info.error_list['mime'] = [list of file names with invalid mimetype]
                    //info.error_list['size'] = [list of file names with invalid size]


                    /**
                    if( !info.dropped ) {
                    	//perhapse reset file field if files have been selected, and there are invalid files among them
                    	//when files are dropped, only valid files will be added to our file array
                    	e.preventDefault();//it will rest input
                    }
                    */


                    //if files have been selected (not dropped), you can choose to reset input
                    //because browser keeps all selected files anyway and this cannot be changed
                    //we can only reset file field to become empty again
                    //on any case you still should check files with your server side script
                    //because any arbitrary file can be uploaded by user and it's not safe to rely on browser-side measures
                });


            /**
            file_input
            .off('file.preview.ace')
            .on('file.preview.ace', function(e, info) {
            	console.log(info.file.width);
            	console.log(info.file.height);
            	e.preventDefault();//to prevent preview
            });
            */

        });

    });
</script>