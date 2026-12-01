<?php

/**
 * IP Management Interface
 * 
 * Advanced IP Access Management with real-time .htaccess file updates
 * A unique key is required to access this interface.
 */

// Static unique key - CHANGE THIS TO YOUR DESIRED KEY
define('ACCESS_KEY', (require __DIR__ . '/config/secrets.php')['ipManagerKey']);

/**
 * Get current user's IP address
 */
function getCurrentIP()
{
    $ipKeys = ['HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_FORWARDED', 'HTTP_X_CLUSTER_CLIENT_IP', 'HTTP_FORWARDED_FOR', 'HTTP_FORWARDED', 'REMOTE_ADDR'];
    foreach ($ipKeys as $key) {
        if (array_key_exists($key, $_SERVER) === true) {
            foreach (explode(',', $_SERVER[$key]) as $ip) {
                $ip = trim($ip);
                if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false) {
                    return $ip;
                }
            }
        }
    }
    return isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
}

/**
 * Generate .htaccess content based on access mode and IPs
 * Each IP will be written on a separate line for easy viewing
 */
function generateHtaccessContent($accessMode, $denyAllByDefault, $validIPs)
{
    $content = "# ============================================\n";
    $content .= "# IP Access Control Configuration\n";
    $content .= "# Generated automatically by IP Management System\n";
    $content .= "# ============================================\n\n";

    $content .= "<Files \"*\" >\n\n";

    if ($accessMode === 'allow_all') {
        $content .= "# Mode: Allow All IP Addresses\n";
        $content .= "Order Deny, Allow\n";
        $content .= "Allow from all\n\n";
        $content .= "# ============================================\n";
        $content .= "# Configured IP Addresses (for reference):\n";
        $content .= "# ============================================\n";

        if (count($validIPs) > 0) {
            $index = 1;
            foreach ($validIPs as $ip) {
                $content .= "Allow from " . $ip . "  # IP #" . $index . "\n";
                $index++;
            }
        } else {
            $content .= "# No IP addresses configured\n";
        }
        $content .= "\n";
    } else {
        $content .= "# Mode: Whitelist (Only specified IPs)\n";
        $content .= "Order Deny, Allow\n";

        if ($denyAllByDefault === 'true') {
            $content .= "Deny from all\n\n";
            $content .= "# ============================================\n";
            $content .= "# Allowed IP Addresses List:\n";
            $content .= "# ============================================\n";

            if (count($validIPs) > 0) {
                $index = 1;
                foreach ($validIPs as $ip) {
                    $content .= "Allow from " . $ip . "  # IP #" . $index . "\n";
                    $index++;
                }
            } else {
                $content .= "# No IP addresses configured - Access denied for all\n";
            }
        } else {
            $content .= "Allow from all\n\n";
            $content .= "# ============================================\n";
            $content .= "# Additional Allowed IP Addresses:\n";
            $content .= "# ============================================\n";

            if (count($validIPs) > 0) {
                $index = 1;
                foreach ($validIPs as $ip) {
                    $content .= "Allow from " . $ip . "  # IP #" . $index . "\n";
                    $index++;
                }
            } else {
                $content .= "# No additional IP addresses configured\n";
            }
        }
    }

    $content .= "\n</Files >\n";
    $content .= "\n# ============================================\n";
    $content .= "# End of IP Access Control Configuration\n";
    $content .= "# ============================================\n";

    return $content;
}

// Start session for authentication
session_start();

// Get current user IP
$currentUserIP = getCurrentIP();

// Handle authentication
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'authenticate') {
            $enteredKey = isset($_POST['key']) ? $_POST['key'] : '';
            if ($enteredKey === ACCESS_KEY) {
                echo json_encode(['success' => true, 'message' => 'Authentication successful']);
                exit;
            } else {
                echo json_encode(['success' => false, 'message' => 'Invalid key']);
                exit;
            }
        } elseif ($_POST['action'] === 'update_ips') {
            // Update IP addresses
            $ipsJson = isset($_POST['ips']) ? $_POST['ips'] : '[]';
            $ips = json_decode($ipsJson, true);
            if (!is_array($ips)) {
                $ips = [];
            }
            $accessMode = isset($_POST['accessMode']) ? $_POST['accessMode'] : 'whitelist';
            $denyAllByDefault = isset($_POST['denyAllByDefault']) ? $_POST['denyAllByDefault'] : 'true';

            // Filter and validate IPs
            $validIPs = [];
            foreach ($ips as $ip) {
                $ip = trim($ip);
                if (!empty($ip) && filter_var($ip, FILTER_VALIDATE_IP)) {
                    $validIPs[] = $ip;
                }
            }

            // Update settings.php
            $settingsFile = __DIR__ . '/settings.php';
            $newSettings = "<?php\n\n";
            $newSettings .= "/**\n";
            $newSettings .= " * IP Access Control Settings\n";
            $newSettings .= " * \n";
            $newSettings .= " * This file contains the IP addresses that are allowed to access the application.\n";
            $newSettings .= " * Update the IP addresses in the \$allowedIPs array below.\n";
            $newSettings .= " * \n";
            $newSettings .= " * After updating this file, run generate_htaccess.php to regenerate the .htaccess file.\n";
            $newSettings .= " */\n\n";
            $newSettings .= "return [\n";
            $newSettings .= "    // List of allowed IP addresses\n";
            $newSettings .= "    'allowedIPs' => [\n";

            foreach ($validIPs as $ip) {
                $newSettings .= "        '" . addslashes($ip) . "',\n";
            }

            $newSettings .= "        // Add more IP addresses here, one per line\n";
            $newSettings .= "        // Example: '192.168.1.100',\n";
            $newSettings .= "    ],\n";
            $newSettings .= "    \n";
            $newSettings .= "    // Access control mode: 'whitelist' or 'allow_all'\n";
            $newSettings .= "    // 'whitelist' - Only allow specified IPs\n";
            $newSettings .= "    // 'allow_all' - Allow all IPs (useful for development)\n";
            $newSettings .= "    'accessMode' => '" . addslashes($accessMode) . "',\n";
            $newSettings .= "    \n";
            $newSettings .= "    // Whether to deny all by default (only used when accessMode is 'whitelist')\n";
            $newSettings .= "    'denyAllByDefault' => " . ($denyAllByDefault === 'true' ? 'true' : 'false') . ",\n";
            $newSettings .= "];\n";

            // Write settings file
            if (file_put_contents($settingsFile, $newSettings) === false) {
                echo json_encode(['success' => false, 'message' => 'Failed to update settings.php']);
                exit;
            }

            // Real-time .htaccess file update using advanced file management
            $htaccessPath = __DIR__ . '/web/.htaccess';
            $htaccessContent = generateHtaccessContent($accessMode, $denyAllByDefault, $validIPs);

            // Use file locking for safe concurrent writes - FIXED: Use 'w' mode for proper file writing
            $fp = @fopen($htaccessPath, 'w');
            if ($fp === false) {
                echo json_encode(['success' => false, 'message' => 'Failed to open .htaccess file for writing']);
                exit;
            }

            // Acquire exclusive lock
            if (flock($fp, LOCK_EX)) {
                // Write new content
                fwrite($fp, $htaccessContent);
                // Flush output
                fflush($fp);
                // Release lock
                flock($fp, LOCK_UN);
                fclose($fp);

                // Verify file was written
                if (file_exists($htaccessPath) && filesize($htaccessPath) > 0) {
                    echo json_encode([
                        'success' => true,
                        'message' => 'IP addresses updated successfully!',
                        'ipCount' => count($validIPs)
                    ]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Failed to write .htaccess file']);
                }
            } else {
                fclose($fp);
                echo json_encode(['success' => false, 'message' => 'Failed to lock .htaccess file']);
            }
            exit;
        }
    }
}

// Load current settings
$settingsFile = __DIR__ . '/settings.php';
$settings = [];
$currentIPs = [];
$currentAccessMode = 'whitelist';
$currentDenyAll = true;

if (file_exists($settingsFile)) {
    $settings = require $settingsFile;
    $currentIPs = isset($settings['allowedIPs']) ? $settings['allowedIPs'] : [];
    $currentAccessMode = isset($settings['accessMode']) ? $settings['accessMode'] : 'whitelist';
    $currentDenyAll = isset($settings['denyAllByDefault']) ? $settings['denyAllByDefault'] : true;
}

// Check if current IP is in the list
$currentIPExists = in_array($currentUserIP, $currentIPs);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <title>IP Access Management</title>

    <!-- Bootstrap & FontAwesome -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <!-- Ace Admin CSS -->
    <link rel="stylesheet" href="web/css/ace.min.css">
    <link rel="stylesheet" href="web/css/ace-skins.min.css">

    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        body {
            background-color: #e4e6e9;
            font-family: "Open Sans", "Helvetica Neue", Helvetica, Arial, sans-serif;
            font-size: 13px;
        }

        .ip-management-box {
            background: #fff;
            border: 1px solid #d5d5d5;
            border-radius: 0;
            margin-bottom: 20px;
        }

        .ip-management-box .box-header {
            background-color: #f7f7f7;
            border-bottom: 1px solid #ddd;
            padding: 10px 15px;
        }

        .ip-management-box .box-header h3 {
            margin: 0;
            font-size: 16px;
            font-weight: 400;
            color: #2679b5;
        }

        .ip-management-box .box-body {
            padding: 15px;
        }

        .ip-list-view {
            list-style: none;
            padding: 0;
            margin: 0 0 15px 0;
        }

        .ip-list-item {
            display: flex;
            align-items: center;
            padding: 10px 12px;
            margin-bottom: 6px;
            background: #f9f9f9;
            border: 1px solid #e5e5e5;
            border-radius: 3px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .ip-list-item:hover {
            background: #f0f0f0;
            border-color: #2679b5;
        }

        .ip-list-item.current-ip {
            background: #e8f4f8;
            border-color: #2679b5;
            border-width: 2px;
        }

        .ip-list-item.editing {
            background: #fff;
            border-color: #5cb85c;
        }

        .ip-list-item .ip-display {
            flex: 1;
            font-family: 'Courier New', monospace;
            font-size: 14px;
            color: #393939;
            padding: 4px 8px;
            border: none;
            background: transparent;
            cursor: text;
        }

        .ip-list-item .ip-display:focus {
            outline: 2px solid #5cb85c;
            background: #fff;
            border-radius: 3px;
        }

        .ip-list-item .ip-actions {
            display: flex;
            gap: 5px;
        }

        .ip-chip {
            display: inline-flex;
            align-items: center;
            padding: 8px 12px;
            margin-bottom: 10px;
            background: #e8f4f8;
            border: 2px solid #2679b5;
            border-radius: 20px;
            font-size: 13px;
        }

        .ip-chip .ip-text {
            font-family: 'Courier New', monospace;
            margin-right: 10px;
            color: #2679b5;
            font-weight: 600;
        }

        .ip-chip .btn-add-chip {
            padding: 2px 10px;
            font-size: 11px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            font-weight: 600;
            color: #393939;
            margin-bottom: 5px;
        }

        .btn-action {
            min-width: 120px;
        }

        .current-ip-badge {
            display: inline-block;
            padding: 2px 8px;
            margin-left: 8px;
            background: #5cb85c;
            color: #fff;
            border-radius: 10px;
            font-size: 10px;
            font-weight: 600;
        }
    </style>
</head>

<body class="no-skin">
    <div class="main-container ace-save-state" id="main-container">
        <div class="main-content">
            <div class="main-content-inner">
                <div class="page-content">
                    <div class="page-header">
                        <h1>
                            <i class="ace-icon fa fa-shield"></i>
                            IP Access Management
                        </h1>
                    </div>

                    <div id="ip-management-container" style="display: none;">
                        <div class="row">
                            <!-- Left Column: IP Addresses List -->
                            <div class="col-xs-12 col-md-8">
                                <div class="ip-management-box">
                                    <div class="box-header">
                                        <h3 class="box-title">
                                            <i class="ace-icon fa fa-list"></i>
                                            Allowed IP Addresses
                                        </h3>
                                    </div>
                                    <div class="box-body">
                                        <!-- Current IP Chip (if not in list) -->
                                        <?php if (!$currentIPExists): ?>
                                            <div class="ip-chip">
                                                <span class="ip-text"><?= htmlspecialchars($currentUserIP) ?></span>
                                                <span class="label label-info">Your Current IP</span>
                                                <button type="button" class="btn btn-xs btn-success btn-add-chip"
                                                    onclick="addCurrentIP()">
                                                    <i class="ace-icon fa fa-plus"></i> Add to List
                                                </button>
                                            </div>
                                        <?php endif; ?>

                                        <ul class="ip-list-view" id="ip-list">
                                            <!-- IP addresses will be dynamically added here -->
                                        </ul>
                                        <button type="button" class="btn btn-sm btn-info" onclick="addIPField()">
                                            <i class="ace-icon fa fa-plus"></i> Add IP Address
                                        </button>
                                    </div>
                                </div>

                                <div class="clearfix form-actions">
                                    <button type="button" class="btn btn-success btn-action" onclick="saveIPs()">
                                        <i class="ace-icon fa fa-check bigger-110"></i>
                                        Save & Update .htaccess
                                    </button>
                                    <button type="button" class="btn btn-default btn-action" onclick="logout()">
                                        <i class="ace-icon fa fa-sign-out bigger-110"></i>
                                        Logout
                                    </button>
                                </div>
                            </div>

                            <!-- Right Column: Access Control Settings -->
                            <div class="col-xs-12 col-md-4">
                                <div class="ip-management-box">
                                    <div class="box-header">
                                        <h3 class="box-title">
                                            <i class="ace-icon fa fa-cog"></i>
                                            Access Control Settings
                                        </h3>
                                    </div>
                                    <div class="box-body">
                                        <div class="form-group">
                                            <label>Access Mode</label>
                                            <select id="accessMode" class="form-control">
                                                <option value="whitelist"
                                                    <?= $currentAccessMode === 'whitelist' ? 'selected' : '' ?>>
                                                    Whitelist (Only specified IPs)
                                                </option>
                                                <option value="allow_all"
                                                    <?= $currentAccessMode === 'allow_all' ? 'selected' : '' ?>>
                                                    Allow All IPs
                                                </option>
                                            </select>
                                        </div>

                                        <div id="whitelist-options"
                                            style="display: <?= $currentAccessMode === 'whitelist' ? 'block' : 'none' ?>;">
                                            <div class="checkbox">
                                                <label>
                                                    <input type="checkbox" id="denyAllByDefault"
                                                        <?= $currentDenyAll ? 'checked' : '' ?>>
                                                    <span class="lbl"> Deny all by default (only allow specified
                                                        IPs)</span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/js/bootstrap.min.js"></script>
    <!-- Ace Admin JS -->
    <script src="web/js/ace-extra.min.js"></script>
    <script src="web/js/ace-elements.min.js"></script>
    <script src="web/js/ace.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        const currentIPs = <?= json_encode($currentIPs) ?>;
        const currentUserIP = '<?= htmlspecialchars($currentUserIP) ?>';
        const isAuthenticated = false;
        let editingIndex = -1;

        // Show authentication modal on page load if not authenticated
        if (!isAuthenticated) {
            Swal.fire({
                title: 'Access Required',
                text: 'Please enter the unique access key:',
                input: 'password',
                inputPlaceholder: 'Enter access key',
                showCancelButton: true,
                confirmButtonText: 'Authenticate',
                cancelButtonText: 'Cancel',
                inputValidator: (value) => {
                    if (!value) {
                        return 'Please enter the access key';
                    }
                },
                allowOutsideClick: false,
                allowEscapeKey: false
            }).then((result) => {
                if (result.isConfirmed) {
                    authenticate(result.value);
                } else {
                    window.location.href = '/';
                }
            });
        } else {
            // Load IP management interface
            loadIPInterface();
        }

        function authenticate(key) {
            const formData = new FormData();
            formData.append('action', 'authenticate');
            formData.append('key', key);

            fetch('set_ip.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Authenticated!',
                            text: 'Access granted',
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            loadIPInterface();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Authentication Failed',
                            text: data.message || 'Invalid key',
                            confirmButtonText: 'Try Again'
                        }).then(() => {
                            location.reload();
                        });
                    }
                })
                .catch(error => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'An error occurred during authentication'
                    });
                });
        }

        function loadIPInterface() {
            document.getElementById('ip-management-container').style.display = 'block';

            // Load existing IPs
            currentIPs.forEach(ip => {
                addIPToList(ip);
            });

            // If no IPs, add one empty field
            if (currentIPs.length === 0) {
                addIPField();
            }

            // Toggle whitelist options based on access mode
            $('#accessMode').on('change', function() {
                const whitelistOptions = $('#whitelist-options');
                if ($(this).val() === 'whitelist') {
                    whitelistOptions.slideDown();
                } else {
                    whitelistOptions.slideUp();
                }
            });
        }

        function addIPToList(value = '', isCurrentIP = false) {
            const ipList = document.getElementById('ip-list');
            const li = document.createElement('li');
            li.className = 'ip-list-item' + (isCurrentIP ? ' current-ip' : '');

            const ipValue = value || '';
            const isCurrent = ipValue === currentUserIP;

            li.innerHTML = `
                <input type="text" class="ip-display ip-input" value="${ipValue}" 
                       placeholder="e.g., 192.168.1.100" 
                       data-original="${ipValue}"
                       ${isCurrent ? 'readonly' : ''}>
                ${isCurrent ? '<span class="current-ip-badge">CURRENT</span>' : ''}
                <div class="ip-actions">
                    <button type="button" class="btn btn-danger btn-xs" onclick="removeIPField(this)">
                        <i class="ace-icon fa fa-trash-o"></i>
                    </button>
                </div>
            `;

            ipList.appendChild(li);

            // Add double-click to edit
            const input = li.querySelector('.ip-display');
            if (!isCurrent) {
                input.addEventListener('dblclick', function() {
                    makeEditable(this);
                });
            }

            // Add blur event to save on enter or blur
            input.addEventListener('blur', function() {
                if (editingIndex !== -1) {
                    finishEditing(this);
                }
            });

            input.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    this.blur();
                }
            });
        }

        function makeEditable(input) {
            if (editingIndex !== -1) return; // Already editing

            const li = input.closest('.ip-list-item');
            li.classList.add('editing');
            input.removeAttribute('readonly');
            input.focus();
            input.select();
            editingIndex = Array.from(document.querySelectorAll('.ip-list-item')).indexOf(li);
        }

        function finishEditing(input) {
            const li = input.closest('.ip-list-item');
            li.classList.remove('editing');
            const newValue = input.value.trim();
            const originalValue = input.getAttribute('data-original');

            if (newValue && newValue !== originalValue) {
                if (validateIP(newValue)) {
                    input.value = newValue;
                    input.setAttribute('data-original', newValue);
                    // Update badge if it's current IP
                    if (newValue === currentUserIP) {
                        li.classList.add('current-ip');
                        if (!li.querySelector('.current-ip-badge')) {
                            input.insertAdjacentHTML('afterend', '<span class="current-ip-badge">CURRENT</span>');
                        }
                    } else {
                        li.classList.remove('current-ip');
                        const badge = li.querySelector('.current-ip-badge');
                        if (badge) badge.remove();
                    }
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Invalid IP',
                        text: 'Please enter a valid IP address',
                        timer: 2000,
                        showConfirmButton: false
                    });
                    input.value = originalValue;
                }
            } else {
                input.value = originalValue;
            }

            editingIndex = -1;
        }

        function addIPField() {
            addIPToList();
        }

        function addCurrentIP() {
            // Check if already in list
            const existingIPs = Array.from(document.querySelectorAll('.ip-input')).map(inp => inp.value.trim());
            if (existingIPs.includes(currentUserIP)) {
                Swal.fire({
                    icon: 'info',
                    title: 'Already Added',
                    text: 'Your current IP is already in the list',
                    timer: 2000,
                    showConfirmButton: false
                });
                return;
            }

            addIPToList(currentUserIP, true);
            // Remove the chip
            document.querySelector('.ip-chip')?.remove();
        }

        function removeIPField(button) {
            const li = button.closest('.ip-list-item');
            const ipList = document.getElementById('ip-list');

            if (ipList.children.length > 1) {
                $(li).fadeOut(300, function() {
                    $(this).remove();
                    // Show chip again if current IP was removed
                    const remainingIPs = Array.from(document.querySelectorAll('.ip-input')).map(inp => inp.value
                        .trim());
                    if (!remainingIPs.includes(currentUserIP) && !document.querySelector('.ip-chip')) {
                        showCurrentIPChip();
                    }
                });
            } else {
                Swal.fire({
                    icon: 'warning',
                    title: 'Cannot Remove',
                    text: 'At least one IP field must remain'
                });
            }
        }

        function showCurrentIPChip() {
            const boxBody = document.querySelector('.ip-management-box .box-body');
            const chip = document.createElement('div');
            chip.className = 'ip-chip';
            chip.innerHTML = `
                <span class="ip-text">${currentUserIP}</span>
                <span class="label label-info">Your Current IP</span>
                <button type="button" class="btn btn-xs btn-success btn-add-chip" onclick="addCurrentIP()">
                    <i class="ace-icon fa fa-plus"></i> Add to List
                </button>
            `;
            boxBody.insertBefore(chip, boxBody.querySelector('#ip-list'));
        }

        function validateIP(ip) {
            const ipRegex = /^(?:[0-9]{1,3}\.){3}[0-9]{1,3}$/;
            if (!ipRegex.test(ip)) {
                return false;
            }
            const parts = ip.split('.');
            return parts.every(part => {
                const num = parseInt(part, 10);
                return num >= 0 && num <= 255;
            });
        }

        function saveIPs() {
            const ipInputs = document.querySelectorAll('.ip-input');
            const ips = [];
            const invalidIPs = [];

            ipInputs.forEach(input => {
                const ip = input.value.trim();
                if (ip) {
                    if (validateIP(ip)) {
                        ips.push(ip);
                    } else {
                        invalidIPs.push(ip);
                    }
                }
            });

            if (invalidIPs.length > 0) {
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid IP Addresses',
                    html: 'The following IP addresses are invalid:<br>' + invalidIPs.join('<br>')
                });
                return;
            }

            const accessMode = document.getElementById('accessMode').value;
            const denyAllByDefault = document.getElementById('denyAllByDefault').checked ? 'true' : 'false';

            Swal.fire({
                title: 'Saving...',
                text: 'Updating .htaccess file in real-time',
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            const formData = new FormData();
            formData.append('action', 'update_ips');
            formData.append('ips', JSON.stringify(ips));
            formData.append('accessMode', accessMode);
            formData.append('denyAllByDefault', denyAllByDefault);

            fetch('set_ip.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            html: `IP addresses updated successfully!<br>Total IPs: ${data.ipCount}<br><small>.htaccess file has been updated in real-time</small>`,
                            confirmButtonText: 'OK'
                        }).then(() => {
                            // location.reload();
                            // loadIPInterface();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: data.message || 'Failed to update IP addresses'
                        });
                    }
                })
                .catch(error => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'An error occurred while saving'
                    });
                });
        }

        function logout() {
            Swal.fire({
                title: 'Logout?',
                text: 'Are you sure you want to logout?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, Logout',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    const formData = new FormData();
                    formData.append('action', 'logout');

                    fetch('set_ip.php', {
                            method: 'POST',
                            body: formData
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Logged Out',
                                    text: 'You have been logged out successfully',
                                    timer: 1500,
                                    showConfirmButton: false
                                }).then(() => {
                                    location.reload();
                                });
                            }
                        });
                }
            });
        }
    </script>
</body>

</html>