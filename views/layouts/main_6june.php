<?php

if (Yii::$app->session->hasFlash('toast')) {
    $toastMessage = Yii::$app->session->getFlash('toast');
    $js = "showToast('$toastMessage');";
    $this->registerJs($js, \yii\web\View::POS_READY);
}

use app\assets\AppAsset;
use app\widgets\Alert;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;

AppAsset::register($this);
$csrfToken = Yii::$app->request->csrfToken;

?>
<?php

if (Yii::$app->session->hasFlash('toast')) {
    $toastMessage = Yii::$app->session->getFlash('toast');
    $this->registerJs("showToast('$toastMessage');");
}
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <meta charset="utf-8" />
    <title>Dashboard - webixSMS</title>
    <meta name="description" content="overview &amp; stats" />
    <link href="<?= Yii::$app->request->baseUrl . '/images/logos/webixPK.png' ?>" rel="icon" />
    <!--<link href="home/images/PK.png" rel="icon" />-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0" />
    <meta name="csrf-token" content="<?= htmlspecialchars($csrfToken); ?>">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <!-- Webix UI Integration -->
    <!--<script src="https://cdn.webix.com/edge/webix.js" type="text/javascript"></script>-->
    <?= $this->render('head'); ?>
    <style>
        body {
            zoom: 90%;
            overflow-x: hidden;
        }

        /* Ensure main-container has padding to prevent content behind navbar */
        #main-container {
            padding-top: 52px !important;
            margin-top: 0 !important;
            position: relative;
        }

        /* Fix sidebar on the left */
        #sidebar {
            position: fixed !important;
            top: 52px !important;
            left: 0 !important;
            bottom: 60px !important;
            height: calc(100vh - 52px - 60px) !important;
            overflow-y: auto !important;
            overflow-x: hidden !important;
            z-index: 100 !important;
            width: 190px !important;
        }

        /* Adjust main-content to account for fixed sidebar */
        .main-content {
            margin-left: 190px !important;
            padding-top: 0 !important;
            padding-bottom: 60px !important;
            min-height: calc(100vh - 52px - 60px) !important;
            overflow-y: auto !important;
            overflow-x: hidden !important;
            height: calc(100vh - 52px - 60px) !important;
        }

        /* Ensure main-content-inner has proper spacing */
        .main-content-inner {
            padding: 20px;
        }

        /* Responsive: When sidebar is collapsed or hidden */
        @media (max-width: 991px) {
            #sidebar {
                width: 0 !important;
                overflow: hidden !important;
            }

            .main-content {
                margin-left: 0 !important;
            }
        }

        /* When sidebar is in menu-min mode */
        .sidebar.menu-min {
            width: 43px !important;
        }

        .sidebar.menu-min~.main-content {
            margin-left: 43px !important;
        }

        #toastBox {
            position: fixed;
            top: 30px;
            right: 30px;
            display: flex;
            align-items: flex-end;
            flex-direction: column;
            overflow: hidden;
            padding: 20px;
            z-index: 1000;
        }

        .toast {
            font-size: smaller;
            width: 350px;
            height: 47px;
            background: #fff;
            font-weight: 500;
            margin: 4px 0;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.3);
            display: flex;
            align-items: center;
            position: relative;
        }

        .toast i {
            margin: 0 20px;
            font-size: 30px;
            color: green;
        }

        .toast.error i {
            color: red;
        }

        .toast.invalid i {
            color: orange;
        }

        .toast::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 100%;
            height: 5px;
            background: green;
            animation: anim 3s linear forwards;
        }

        @keyframes anim {
            100% {
                width: 0;
            }
        }

        .toast.error::after {
            background: red;
        }

        .toast.invalid::after {
            background: orange;
        }
    </style>
</head>

<body class="no-skin">
    <?php $this->beginBody() ?>
    <?= $this->render('navbar'); ?>

    <div class="main-container ace-save-state" id="main-container">
        <script type="text/javascript">
            try {
                ace.settings.loadState('main-container')
            } catch (e) {}
        </script>
        <?php $role = Yii::$app->Component->CheckRole(); ?>
        <?php
        if ($role != 4) {
            echo $this->render('sidebar');
        }
        ?>



        <div class="main-content">
            <div class="main-content-inner">
                <?php if ($role == 4) {
                    echo $this->render('topbar');
                } ?>
                <?= $content ?>
            </div>
        </div><!-- /.main-content -->

        <div class="main-content">
            <div class="main-content-inner">
                <?= $this->render('footer'); ?>
            </div>
        </div><!-- /.main-content -->
        <div id="toastBox"></div>

        <a href="#" id="btn-scroll-up" class="btn-scroll-up btn btn-sm btn-inverse">
            <i class="ace-icon fa fa-angle-double-up icon-only bigger-110"></i>
        </a>
    </div><!-- /.main-container -->

    <?php $this->endBody() ?>
    <!-- Webix UI Integration -->
    <!--<script src="https://cdn.webix.com/edge/webix.js" type="text/javascript"></script>-->
    <script>
        // document.addEventListener("contextmenu", function(e) {
        //     e.preventDefault();
        //   });

        //   document.addEventListener("keydown", function(e) {
        //     if (
        //       (e.ctrlKey && (e.key === "u" || e.key === "U" || e.key === "c" || e.key === "C")) ||
        //       e.key === "F12"
        //     ) {
        //       e.preventDefault();
        //     }
        //   });
        // showToast("Thank you! Your demo request has been submitted. We'll contact you shortly.")
        let toastBox = document.getElementById('toastBox');

        function showToast(message) {
            // Show success message
            // webix.message({
            //     type: "success",
            //     text: message,//"Thank you! Your demo request has been submitted. We'll contact you shortly.",
            //     expire: 5000
            // });return;
            // Check if a toast with the same message already exists
            if ([...toastBox.children].some(toast => toast.textContent.includes(message))) {
                return; // Exit if the toast is already showing
            }
            let toast = document.createElement('div');
            toast.classList.add('toast');
            toast.innerHTML = '<i class="fa fa-bullhorn"></i> ' + message;
            toastBox.appendChild(toast);
            if (message.includes('error')) {
                toast.classList.add('error');
            }
            if (message.includes('Invalid')) {
                toast.classList.add('invalid');
            }
            setTimeout(() => {
                toast.remove();
            }, 3000);
        }
        // Define the toolbar HTML
        const toolbarHTML = `
                        <div class="dt-buttons btn-group btn-group2" style="float: right;padding: 3px;border-bottom: 1.5px solid #669fc7;">
                            <a class="dt-buttons buttons-copy" tabindex="0" href="#" title="Copy" style="padding: 10px;">
                                <span><i class="fa fa-files-o"></i></span>
                            </a>
                            <a class="dt-buttons buttons-excel" tabindex="0" href="#" title="Excel"  style="padding: 10px;">
                                <span><i class="fa fa-file-excel-o"></i></span>
                            </a>
                            <a class="dt-buttons buttons-csv " tabindex="0" href="#" title="CSV"  style="padding: 10px;">
                                <span><i class="fa fa-file-text-o"></i></span>
                            </a>
                            <a class="dt-buttons buttons-pdf  btn-pdf" tabindex="0" href="#" title="PDF"  style="padding: 10px;">
                                <span><i class="fa fa-file-pdf-o"></i></span>
                            </a>
                            <a class="dt-buttons buttons-print" tabindex="0" href="#" title="Print"  style="padding: 10px;">
                                <span><i class="fa fa-print"></i></span>
                            </a>
                        </div>
                        <div class="dataTables_filter" style="float: left;">
                            <label>
                                <input type="search" class="table-search" placeholder="Search..." autocomplete="off"
                                    style="border: none; border-bottom: 1.5px solid #669fc7; width: 135%;">
                            </label>
                        </div>`;

        // Find all tables with the specified class
        const tables = document.querySelectorAll(
            "table.table.table-striped.table-bordered.table-hover, table.table-bordered"
        );
        tables.forEach((table, index) => {
            // Skip tables with the class 'no_items'
            if (table.classList.contains('no_items')) {
                return; // Skip this table and move to the next one
            }

            // Create a container for the toolbar
            const toolbarContainer = document.createElement("div");
            toolbarContainer.className = "table-toolbar-container";
            toolbarContainer.innerHTML = toolbarHTML;

            // Insert the toolbar before the table
            table.parentNode.insertBefore(toolbarContainer, table);

            // Add event listener for search functionality
            const searchInput = toolbarContainer.querySelector(".table-search");
            searchInput.addEventListener("input", function() {
                const filterText = this.value.toLowerCase();
                const rows = table.querySelectorAll("tbody tr");
                rows.forEach(row => {
                    const rowText = row.textContent.toLowerCase();
                    row.style.display = rowText.includes(filterText) ? "" : "none";
                });
            });

            // Add functionality for copy, Excel, CSV, PDF, and print
            const buttons = toolbarContainer.querySelectorAll(".dt-buttons");
            buttons.forEach(button => {
                button.addEventListener("click", function(event) {
                    event.preventDefault();
                    const action = this.title.toLowerCase();
                    handleTableAction(action, table);
                });
            });
        });

        // Function to handle actions (copy, Excel, CSV, PDF, print)
        function handleTableAction(action, table) {
            const tableHtml = table.outerHTML;

            switch (action) {
                case "copy":
                    copyTableToClipboard(tableHtml);
                    alert("Table copied to clipboard!");
                    break;
                case "excel":
                    downloadTableAsFile(tableHtml, "table.xlsx",
                        "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
                    break;
                case "csv":
                    const csv = convertTableToCSV(table);
                    downloadTableAsFile(csv, "table.csv", "text/csv");
                    break;
                case "pdf":
                    alert("PDF export functionality can be implemented with libraries like jsPDF.");
                    break;
                case "print":
                    printTable(tableHtml);
                    break;
            }
        }

        // Function to copy table HTML to clipboard
        function copyTableToClipboard(html) {
            const tempDiv = document.createElement("div");
            tempDiv.innerHTML = html;
            document.body.appendChild(tempDiv);
            const range = document.createRange();
            range.selectNode(tempDiv);
            window.getSelection().addRange(range);
            document.execCommand("copy");
            document.body.removeChild(tempDiv);
        }

        // Function to convert table to CSV format
        function convertTableToCSV(table) {
            const rows = table.querySelectorAll("tr");
            return Array.from(rows)
                .map(row => Array.from(row.cells).map(cell => `"${cell.textContent.trim()}"`).join(","))
                .join("\n");
        }

        // Function to download file
        function downloadTableAsFile(content, fileName, mimeType) {
            const blob = new Blob([content], {
                type: mimeType
            });
            const link = document.createElement("a");
            link.href = URL.createObjectURL(blob);
            link.download = fileName;
            link.click();
        }

        // Function to print table
        function printTable(html) {
            const printWindow = window.open("", "_blank");
            printWindow.document.write("<html><head><title>Print Table</title></head><body>");
            printWindow.document.write(html);
            printWindow.document.write("</body></html>");
            printWindow.document.close();
            printWindow.print();
        }
    </script>
</body>

</html>
<?php $this->endPage() ?>