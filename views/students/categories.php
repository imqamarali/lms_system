<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="index.php">Students Information</a>
                </li>
                <li class="active">categories</li>
            </ul>
        </div>


        <div class="page-content">
            <div class="vspace-6-sm"></div>

            <div class="col-sm-12">
                <div class="row">
                    <!-- Add/Edit Purpose Form -->
                    <div class="col-sm-3">
                        <div class="widget-box">
                            <div class="widget-header">
                                <h4 class="widget-title lighter smaller">
                                    Manage Category
                                </h4>
                            </div>
                            <div class="widget-body">
                                <div class="widget-main padding-8">
                                    <form action="index.php?r=students/categories" method="post" id="category-form">
                                        <input type="hidden" name="_csrf"
                                            value="<?= Yii::$app->request->getCsrfToken() ?>" />
                                        <input type="hidden" id="category_id" name="category_id">

                                        <div class="form-group">
                                            <label for="category_name">Category</label>
                                            <input type="text" id="category_name" name="category_name"
                                                class="form-control" placeholder="Enter Category" required>
                                            <span class="help-block">Enter Category</span>
                                        </div>

                                        <div class="form-group">
                                            <label for="category_description">Description</label>
                                            <textarea id="category_description" name="category_description"
                                                class="form-control"
                                                placeholder="Enter description (optional)"></textarea>
                                            <span class="help-block">Enter Short Description</span>
                                        </div>
                                        <div class="form-group">
                                            <button type="submit" class="btn btn-primary btn-block">Save</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Purpose List -->
                    <div class="col-sm-9">
                        <div class="widget-box">
                            <div class="widget-header">
                                <h4 class="widget-title lighter smaller">Student Categories</h4>
                            </div>
                            <div class="widget-body">
                                <div class="widget-main padding-2">
                                    <table id="purpose-table" class="table table-striped table-bordered table-hover">
                                        <thead class="thin-border-bottom">
                                            <tr>
                                                <th>Sr #</th>
                                                <th>Name</th>
                                                <th>Description</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $index = 1;
                                            foreach ($student_categories as $category): ?>
                                                <tr data-id="<?= $category['id'] ?>">
                                                    <td><?= $index++ ?></td>
                                                    <td><?= $category['name'] ?></td>
                                                    <td><?= $category['description'] ?></td>
                                                    <td>
                                                        <a href="javascript:void(0);"
                                                            onclick="editRecord(<?= $category['id'] ?>, 'category')">
                                                            <i
                                                                class="icon-only ace-icon fa fa-pencil-square-o bigger-110 blue"></i>
                                                        </a>
                                                        <a class="red" onclick="deleteRecord(<?= $category['id'] ?>)">
                                                            <i class="ace-icon fa fa-times bigger-130"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div><!-- /.col -->
        </div>
    </div>
</div>




<script>
    function editRecord(id, table) {
        const row = document.querySelector(`tr[data-id="${id}"]`);
        const name = row.querySelector('td:nth-child(2)').innerText;
        const description = row.querySelector('td:nth-child(3)').innerText;

        document.getElementById(`${table}_id`).value = id;
        document.getElementById(`${table}_name`).value = name;
        document.getElementById(`${table}_description`).value = description;
        const form = document.getElementById(`${table}-form`);
        form.querySelector('button[type="submit"]').innerText = 'Update';
    }

    function deleteRecord(id, table) {
        if (confirm('Confirm delete this record?')) {

            const form = document.createElement('form');
            form.method = 'POST';
            form.action = 'index.php?r=students/categories';

            // Add CSRF token
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_csrf';
            csrfInput.value = '<?= Yii::$app->request->getCsrfToken() ?>';
            form.appendChild(csrfInput);

            // Add delete_row input
            const deleteInput = document.createElement('input');
            deleteInput.type = 'hidden';
            deleteInput.name = 'delete_row';
            deleteInput.value = 'true';
            form.appendChild(deleteInput);

            // Add table input
            const tableInput = document.createElement('input');
            tableInput.type = 'hidden';
            tableInput.name = 'table';
            tableInput.value = table;
            form.appendChild(tableInput);

            // Add id input
            const idInput = document.createElement('input');
            idInput.type = 'hidden';
            idInput.name = 'id';
            idInput.value = id;
            form.appendChild(idInput);

            document.body.appendChild(form);
            form.submit
            form.submit();
        }
    }
</script>