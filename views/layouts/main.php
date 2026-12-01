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
    <!-- Webix UI Integration -->
    <!--<script src="https://cdn.webix.com/edge/webix.js" type="text/javascript"></script>-->
    <?= $this->render('head'); ?>
    <style>
    body {
        zoom: 90%;
        overflow-x: hidden;
        background: white;
    }

    /* Ensure main-container doesn't interfere with fixed positioning */
    #main-container {
        padding-top: 52px !important;
        margin-top: 0 !important;
        margin-bottom: 0 !important;
        position: relative;
        /* height: 100vh; */
        overflow: hidden;
    }

    /* Adjust for student role with modules bar */
    body.student-role #main-container {
        padding-top: 112px !important;
        /* 52px navbar + ~60px modules bar */
    }

    /* Fix sidebar on the left */
    #sidebar {
        position: fixed !important;
        top: 52px !important;
        left: 0 !important;
        bottom: 60px !important;
        height: calc(100vh) !important;
        overflow-y: auto !important;
        overflow-x: hidden !important;
        z-index: 100 !important;
        width: 190px !important;
    }
    #sidebar {
      overflow-y: auto;      /* allow scrolling */
      scrollbar-width: none; /* Firefox */
      -ms-overflow-style: none; /* IE & Edge */
    }
    
    #sidebar::-webkit-scrollbar {
      display: none; /* Chrome, Safari */
    }


    /* Main content fills remaining space - fixed positioning */
    .main-content1 {
        position: fixed !important;
        top: 52px !important;
        left: 190px !important;
        right: 0 !important;
        bottom: 5px !important;
        width: calc(100% - 190px) !important;
        height: calc(100vh) !important;
        margin: 0 !important;
        padding: 0px !important;
        overflow: hidden !important;
        z-index: 50 !important;
        background-color: white !important;
        box-sizing: border-box !important;
    }

    /* Full width for students (no sidebar) */
    body.student-role .main-content1 {
        left: 0 !important;
        width: 100% !important;
        top: 112px !important;
        /* 52px navbar + ~60px modules bar */
        height: calc(100vh - 122px) !important;
        /* Account for navbar + modules bar + bottom spacing */
    }

    body.student-role #sidebar {
        display: none !important;
    }

    /* Main content inner fills full space and scrolls */
    .main-content1-inner {
        width: 100% !important;
        height: 100% !important;
        padding: 1px !important;
        overflow-y: auto !important;
        overflow-x: auto !important;
        box-sizing: border-box;
        /* Hide scrollbar but keep scrolling functionality */
        scrollbar-width: none;
        /* Firefox */
        -ms-overflow-style: none;
        /* IE and Edge */
    }

    /* Extra padding for student role to prevent content hiding */
    body.student-role .main-content1-inner {
        padding: 20px 15px !important;
    }

    /* Hide scrollbar for Chrome, Safari and Opera */
    .main-content1-inner::-webkit-scrollbar {
        display: none;
    }

    /* Fix breadcrumbs at top of main-content1-inner when scrolling */
    .breadcrumbs {
        position: sticky !important;
        top: 0 !important;
        z-index: 10 !important;
        /* background-color: white !important; */
        /* padding: 10px 15px !important; */
        margin: 0 !important;
        /* box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1) !important; */
    }



    /* When sidebar is in menu-min mode */
    .sidebar.menu-min {
        width: 43px !important;
    }

    .sidebar.menu-min~.main-content1 {
        left: 43px !important;
        width: calc(100% - 43px) !important;
    }

    /* Responsive: When sidebar is collapsed or hidden */
    @media (max-width: 991px) {
        #sidebar {
            width: 0 !important;
            overflow: hidden !important;
            left: -190px !important;
        }

        .main-content1 {
            left: 0 !important;
            width: 100% !important;
        }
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

    /* Quick Actions - Mobile Responsive Horizontal Scroll */
    @media (max-width: 767px) {
        .widget-main .btn-group {
            display: flex !important;
            flex-wrap: nowrap !important;
            overflow-x: auto !important;
            overflow-y: hidden !important;
            gap: 8px !important;
            padding-bottom: 8px;
            -webkit-overflow-scrolling: touch;
        }

        .widget-main .btn-group .btn {
            flex-shrink: 0 !important;
            white-space: nowrap !important;
            min-width: auto !important;
            font-size: 11px !important;
            padding: 6px 12px !important;
        }

        .widget-main .btn-group .btn i {
            font-size: 12px !important;
        }

        /* Scrollbar styling for Quick Actions */
        .widget-main .btn-group::-webkit-scrollbar {
            height: 4px;
        }

        .widget-main .btn-group::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.05);
            border-radius: 2px;
        }

        .widget-main .btn-group::-webkit-scrollbar-thumb {
            background: rgba(0, 0, 0, 0.2);
            border-radius: 2px;
        }

        .widget-main .btn-group::-webkit-scrollbar-thumb:hover {
            background: rgba(0, 0, 0, 0.3);
        }

        /* Widget header adjustments */
        .widget-header-small {
            padding: 8px 12px !important;
        }

        .widget-header-small .widget-title {
            font-size: 13px !important;
        }

        .widget-header-small .widget-title i {
            font-size: 14px !important;
        }
    }

    @media (max-width: 480px) {
        .widget-main .btn-group .btn {
            font-size: 10px !important;
            padding: 5px 10px !important;
        }

        .widget-main .btn-group .btn i {
            font-size: 11px !important;
        }
    }
    </style>
</head>

<?php
// Check if user is student for body class
$user_role_id = Yii::$app->session->get('user_array')['role_id'] ?? null;
$is_student = ($user_role_id == 4);
$body_class = $is_student ? 'no-skin student-role' : 'no-skin';
?>

<body class="<?= $body_class ?>">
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
        // Hide sidebar for students
        if (!$is_student) {
            echo $this->render('sidebar');
        }
        ?>

        <div class="main-content1">
            <div class="main-content1-inner">
                <?= $content ?>
            </div>
        </div><!-- /.main-content1 -->

        <?php if (empty($this->params['hideFooter'])): ?>
        <?= $this->render('footer'); ?>
        <?php endif; ?>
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
        return;
        // Skip tables with the class 'no_items'
        if (table.classList.contains('no_items')) {
            return; // Skip this table and move to the next one
        }

        if (table.classList.contains('no_search')) {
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

    <!-- Chat Notification System -->
    <div id="chatNotificationContainer"
        style="position: fixed; top: 70px; right: 20px; z-index: 99999; max-width: 350px;"></div>

    <!-- Chat Popup Modal -->
    <div id="chatPopupModal"
        style="display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 100000; width: 90%; max-width: 600px; background: white; border-radius: 12px; box-shadow: 0 10px 40px rgba(0,0,0,0.3);">
        <div id="chatModalHeader"
            style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 15px 20px; border-radius: 12px 12px 0 0; display: flex; justify-content: space-between; align-items: center;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <img id="chatModalUserPhoto" src="" alt=""
                    style="width: 40px; height: 40px; border-radius: 50%; border: 2px solid white;">
                <div>
                    <h4 id="chatModalUserName" style="margin: 0; font-size: 16px; font-weight: 600;">Chat</h4>
                    <small id="chatModalUserStatus" style="opacity: 0.9; font-size: 11px;">Online</small>
                </div>
            </div>
            <button onclick="closeChatModal()"
                style="background: transparent; border: none; color: white; font-size: 24px; cursor: pointer; padding: 0; line-height: 1;">&times;</button>
        </div>
        <div id="chatModalMessages" style="height: 400px; overflow-y: auto; padding: 20px; background: #f5f7fa;"></div>
        <div id="chatModalInput"
            style="padding: 15px; border-top: 1px solid #e9ecef; background: white; border-radius: 0 0 12px 12px;">
            <div style="display: flex; gap: 10px;">
                <input type="text" id="chatModalMessageInput" placeholder="Type a message..."
                    style="flex: 1; padding: 10px 15px; border: 1px solid #e9ecef; border-radius: 25px; font-size: 14px; outline: none;"
                    onkeypress="if(event.key === 'Enter') sendModalMessage();">
                <button onclick="sendModalMessage()"
                    style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; padding: 10px 25px; border-radius: 25px; font-size: 14px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 5px;">
                    <i class="fa fa-paper-plane"></i> Send
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Backdrop -->
    <div id="chatModalBackdrop" onclick="closeChatModal()"
        style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 99999;">
    </div>

    <style>
    .chat-notification {
        background: white;
        border-radius: 10px;
        padding: 15px;
        margin-bottom: 10px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        gap: 12px;
        align-items: center;
        animation: slideIn 0.3s ease-out;
    }

    .chat-notification:hover {
        transform: translateX(-5px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);
    }

    .chat-notification-photo {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        object-fit: cover;
    }

    .chat-notification-content {
        flex: 1;
    }

    .chat-notification-name {
        font-weight: 600;
        font-size: 14px;
        color: #333;
        margin-bottom: 3px;
    }

    .chat-notification-message {
        font-size: 12px;
        color: #6c757d;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .chat-notification-close {
        color: #6c757d;
        font-size: 18px;
        cursor: pointer;
        padding: 0 5px;
    }

    .chat-notification-close:hover {
        color: #333;
    }

    @keyframes slideIn {
        from {
            transform: translateX(400px);
            opacity: 0;
        }

        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    .chat-message {
        margin-bottom: 15px;
        display: flex;
        gap: 10px;
    }

    .chat-message.sent {
        flex-direction: row-reverse;
    }

    .chat-message-bubble {
        max-width: 70%;
        padding: 10px 15px;
        border-radius: 15px;
        font-size: 13px;
        line-height: 1.4;
    }

    .chat-message.received .chat-message-bubble {
        background: #e9ecef;
        color: #333;
    }

    .chat-message.sent .chat-message-bubble {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .chat-message-time {
        font-size: 10px;
        color: #6c757d;
        margin-top: 3px;
    }
    </style>
<script>
// Disable right-click
document.addEventListener('contextmenu', function(e) {
    e.preventDefault();
});

// Disable common inspect shortcuts
document.addEventListener('keydown', function(e) {

    // F12
    if (e.key === "F12") {
        e.preventDefault();
    }

    // Ctrl+Shift+I (Inspect)
    if (e.ctrlKey && e.shiftKey && e.key.toLowerCase() === "i") {
        e.preventDefault();
    }

    // Ctrl+Shift+J (Console)
    if (e.ctrlKey && e.shiftKey && e.key.toLowerCase() === "j") {
        e.preventDefault();
    }

    // Ctrl+Shift+C (Element Inspect)
    if (e.ctrlKey && e.shiftKey && e.key.toLowerCase() === "c") {
        e.preventDefault();
    }

    // Ctrl+U (View Source)
    if (e.ctrlKey && e.key.toLowerCase() === "u") {
        e.preventDefault();
    }
});
</script>
    <script>
    // Chat Notification System
    const baseUrl = '<?= Yii::$app->request->baseUrl ?>';
    const csrfToken = '<?= Yii::$app->request->csrfToken ?>';
    let lastCheckedMessageId = 0;
    let currentChatUserId = null;
    let chatModalInterval = null;
    let pollingInterval = null;
    let chatNotificationsEnabled = false;

    // Initialize notification state from localStorage
    function initChatNotifications() {
        const savedState = localStorage.getItem('chatNotificationsEnabled');
        chatNotificationsEnabled = savedState === 'true';
        updateNotificationUI();

        if (chatNotificationsEnabled) {
            startPolling();
        }
    }

    // Toggle chat notifications on/off
    function toggleChatNotifications() {
        chatNotificationsEnabled = !chatNotificationsEnabled;
        localStorage.setItem('chatNotificationsEnabled', chatNotificationsEnabled);
        updateNotificationUI();

        if (chatNotificationsEnabled) {
            showToast('Chat notifications enabled');
            startPolling();
        } else {
            showToast('Chat notifications disabled');
            stopPolling();
            // Clear existing notifications
            document.getElementById('chatNotificationContainer').innerHTML = '';
        }
    }

    // Update UI based on notification state
    function updateNotificationUI() {
        const toggle = document.getElementById('whatsappNotificationToggle');
        const badge = document.getElementById('notificationBadge');

        if (toggle) {
            if (chatNotificationsEnabled) {
                toggle.classList.add('active');
                toggle.classList.remove('inactive');
                if (badge) badge.style.display = 'block';
                toggle.title = 'Chat Notifications: ON (Click to disable)';
            } else {
                toggle.classList.remove('active');
                toggle.classList.add('inactive');
                if (badge) badge.style.display = 'none';
                toggle.title = 'Chat Notifications: OFF (Click to enable)';
            }
        }
    }

    // Start polling for messages
    function startPolling() {
        if (pollingInterval) return; // Already polling

        // Initial poll
        pollNewMessages();

        // Poll every 1 second
        pollingInterval = setInterval(pollNewMessages, 1000);
    }

    // Stop polling for messages
    function stopPolling() {
        if (pollingInterval) {
            clearInterval(pollingInterval);
            pollingInterval = null;
        }
    }

    // Poll for new messages
    function pollNewMessages() {
        if (!chatNotificationsEnabled) return; // Don't poll if disabled

        fetch(baseUrl + '/index.php?r=chatting/get-new-messages', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-CSRF-Token': csrfToken
                },
                body: '_csrf=' + encodeURIComponent(csrfToken) + '&last_message_id=' + lastCheckedMessageId
            })
            .then(res => res.json())
            .then(data => {
                console.log('Poll response:', data); // Debug logging
                if (data.success && data.messages && data.messages.length > 0) {
                    console.log('New messages found:', data.messages.length); // Debug
                    data.messages.forEach(msg => {
                        console.log('Showing notification for message:', msg.id); // Debug
                        showNotificationToast(msg);
                        playNotificationSound();
                        lastCheckedMessageId = Math.max(lastCheckedMessageId, msg.id);
                    });
                    updateUnreadBadge(data.messages.length);
                }
                if (data.last_message_id) {
                    lastCheckedMessageId = Math.max(lastCheckedMessageId, data.last_message_id);
                }
            })
            .catch(err => console.error('Polling error:', err));
    }

    // Update unread count badge
    function updateUnreadBadge(count) {
        const badge = document.getElementById('unreadCountBadge');
        if (badge && count > 0) {
            badge.textContent = count > 99 ? '99+' : count;
            badge.style.display = 'block';

            // Hide after 5 seconds
            setTimeout(() => {
                badge.style.display = 'none';
            }, 5000);
        }
    }

    // Show notification toast
    function showNotificationToast(message) {
        const container = document.getElementById('chatNotificationContainer');
        const notificationId = 'notification_' + message.id;

        // Don't show if already displayed
        if (document.getElementById(notificationId)) return;

        const notification = document.createElement('div');
        notification.id = notificationId;
        notification.className = 'chat-notification';
        notification.onclick = function() {
            openChatModal(message.sender_id, message.sender_name);
            notification.remove();
        };

        const photoUrl = message.sender_photo || 'assets/images/avatars/default-profile.jpg';

        notification.innerHTML = `
            <img src="${photoUrl}" class="chat-notification-photo" alt="${message.sender_name}">
            <div class="chat-notification-content">
                <div class="chat-notification-name">${message.sender_name}</div>
                <div class="chat-notification-message">${message.message}</div>
            </div>
            <span class="chat-notification-close" onclick="event.stopPropagation(); this.parentElement.remove();">&times;</span>
        `;

        container.appendChild(notification);

        // Auto-dismiss after 5 seconds
        setTimeout(() => {
            if (notification.parentElement) {
                notification.style.animation = 'slideIn 0.3s ease-out reverse';
                setTimeout(() => notification.remove(), 300);
            }
        }, 5000);
    }

    // Play notification sound
    function playNotificationSound() {
        try {
            const audio = new Audio(
                'data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAACBhYqFbF1fdJivrJBhNjVgodDbq2EcBj+a2/LDciUFLIHO8tiJNwgZaLvt559NEAxQp+PwtmMcBjiR1/LMeSwFJHfH8N2QQAoUXrTp66hVFApGn+DyvmwhBSuBzvLZiTUIGGS57OagUhMMUKXh8LdlHAU2jdXyy30tBSF1xe/glEILElyx6OyrWBMLR5zf8sFuIAUrlM/y2oo2Bhpl'
            );
            audio.volume = 0.3;
            audio.play();
        } catch (e) {
            console.log('Could not play sound');
        }
    }

    // Open chat modal
    function openChatModal(userId, userName) {
        currentChatUserId = userId;

        // Update modal header
        document.getElementById('chatModalUserName').textContent = userName || 'Chat';

        // Get user photo
        fetch(baseUrl + '/index.php?r=chatting/get-user-info', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-CSRF-Token': csrfToken
                },
                body: '_csrf=' + encodeURIComponent(csrfToken) + '&user_id=' + userId
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('chatModalUserPhoto').src = data.user.profile_picture ||
                        'assets/images/avatars/default-profile.jpg';
                    document.getElementById('chatModalUserStatus').textContent = data.user.is_online ? 'Online' :
                        'Offline';
                }
            });

        // Load messages
        loadModalMessages(userId);

        // Show modal
        document.getElementById('chatPopupModal').style.display = 'block';
        document.getElementById('chatModalBackdrop').style.display = 'block';

        // Start polling for new messages in this conversation (faster updates)
        if (chatModalInterval) clearInterval(chatModalInterval);
        chatModalInterval = setInterval(() => loadModalMessages(userId, true), 1000);

        // Focus input
        document.getElementById('chatModalMessageInput').focus();
    }

    // Close chat modal
    function closeChatModal() {
        document.getElementById('chatPopupModal').style.display = 'none';
        document.getElementById('chatModalBackdrop').style.display = 'none';
        currentChatUserId = null;

        if (chatModalInterval) {
            clearInterval(chatModalInterval);
            chatModalInterval = null;
        }
    }

    // Load messages in modal (always allowed when modal is open)
    function loadModalMessages(userId, isUpdate = false) {
        const messagesContainer = document.getElementById('chatModalMessages');
        const scrollBottom = messagesContainer.scrollHeight - messagesContainer.scrollTop === messagesContainer
            .clientHeight;

        fetch(baseUrl + '/index.php?r=chatting/get-messages', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-CSRF-Token': csrfToken
                },
                body: '_csrf=' + encodeURIComponent(csrfToken) + '&user_id=' + userId + '&last_message_id=0'
            })
            .then(res => res.json())
            .then(data => {
                if (data.success && data.messages) {
                    let html = '';
                    data.messages.forEach(msg => {
                        const isSent = msg.sender_id ==
                            <?= Yii::$app->session->get('user_array')['id'] ?? 0 ?>;
                        const messageClass = isSent ? 'sent' : 'received';
                        const time = new Date(msg.created_at).toLocaleTimeString('en-US', {
                            hour: '2-digit',
                            minute: '2-digit'
                        });

                        html += `
                        <div class="chat-message ${messageClass}">
                            <div class="chat-message-bubble">
                                ${escapeHtml(msg.message)}
                                <div class="chat-message-time">${time}</div>
                            </div>
                        </div>
                    `;
                    });
                    messagesContainer.innerHTML = html;

                    // Scroll to bottom if was at bottom or first load
                    if (scrollBottom || !isUpdate) {
                        messagesContainer.scrollTop = messagesContainer.scrollHeight;
                    }
                }
            })
            .catch(err => console.error('Load messages error:', err));
    }

    // Send message from modal
    function sendModalMessage() {
        const input = document.getElementById('chatModalMessageInput');
        const message = input.value.trim();

        if (!message || !currentChatUserId) return;

        const sendBtn = event ? event.target : document.querySelector('#chatModalInput button');
        sendBtn.disabled = true;
        sendBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Sending...';

        fetch(baseUrl + '/index.php?r=chatting/send-message', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-CSRF-Token': csrfToken
                },
                body: '_csrf=' + encodeURIComponent(csrfToken) + '&receiver_id=' + currentChatUserId + '&message=' +
                    encodeURIComponent(message)
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    input.value = '';
                    loadModalMessages(currentChatUserId);
                } else {
                    alert('Failed to send message: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(err => {
                alert('Error sending message: ' + err.message);
            })
            .finally(() => {
                sendBtn.disabled = false;
                sendBtn.innerHTML = '<i class="fa fa-paper-plane"></i> Send';
                input.focus();
            });
    }

    // Helper: Escape HTML
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // Initialize notification system when page loads
    $(document).ready(function() {
        // Initialize chat notifications based on localStorage
        initChatNotifications();

        // Handle sidebar toggle to adjust main-content1 position and width
        function adjustMainContentPosition() {
            var sidebar = $('#sidebar');
            var mainContent = $('.main-content1');

            if (sidebar.length && mainContent.length) {
                if (sidebar.hasClass('menu-min')) {
                    mainContent.css({
                        'left': '43px',
                        'width': 'calc(100% - 43px)'
                    });
                } else {
                    mainContent.css({
                        'left': '190px',
                        'width': 'calc(100% - 190px)'
                    });
                }
            }
        }

        // Adjust on page load
        adjustMainContentPosition();

        // Listen for sidebar collapse/expand events
        $(document).on('collapse.ace.sidebar expand.ace.sidebar', function() {
            setTimeout(adjustMainContentPosition, 50);
        });

        // Also listen for sidebar toggle clicks
        $('#sidebar-collapse').on('click', function() {
            setTimeout(adjustMainContentPosition, 350); // Wait for animation
        });

        // Watch for class changes on sidebar (for menu-min toggle)
        var observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                if (mutation.type === 'attributes' && mutation.attributeName === 'class') {
                    setTimeout(adjustMainContentPosition, 50);
                }
            });
        });

        var sidebarElement = document.getElementById('sidebar');
        if (sidebarElement) {
            observer.observe(sidebarElement, {
                attributes: true,
                attributeFilter: ['class']
            });
        }
    });
    </script>
</body>

</html>
<?php $this->endPage() ?>