<?php

/**
 * Dynamic .htaccess Generator
 * 
 * This script reads IP addresses from settings.php and generates
 * the .htaccess file dynamically.
 * 
 * Usage: Run this script via command line or web browser:
 *   php generate_htaccess.php
 *   or visit: http://yourdomain.com/generate_htaccess.php
 */

// Load settings
$settingsFile = __DIR__ . '/settings.php';

if (!file_exists($settingsFile)) {
    die("Error: settings.php file not found!\n");
}

$settings = require $settingsFile;

// Validate settings
if (!isset($settings['allowedIPs']) || !is_array($settings['allowedIPs'])) {
    die("Error: Invalid settings.php format. 'allowedIPs' must be an array.\n");
}

$accessMode = isset($settings['accessMode']) ? $settings['accessMode'] : 'whitelist';
$denyAllByDefault = isset($settings['denyAllByDefault']) ? $settings['denyAllByDefault'] : true;

// Path to .htaccess file (in web directory)
$htaccessPath = __DIR__ . '/web/.htaccess';

// Generate .htaccess content
$htaccessContent = "<Files \"*\" >\n\n";

if ($accessMode === 'allow_all') {
    // Allow all IPs
    $htaccessContent .= "Order Deny, Allow\n";
    $htaccessContent .= "Allow from all\n\n";
} else {
    // Whitelist mode
    if ($denyAllByDefault) {
        $htaccessContent .= "Order Deny, Allow\n";
        $htaccessContent .= "Deny from all\n\n";
    } else {
        $htaccessContent .= "Order Deny, Allow\n";
        $htaccessContent .= "Allow from all\n\n";
    }

    // Add allowed IPs
    foreach ($settings['allowedIPs'] as $ip) {
        $ip = trim($ip);
        if (!empty($ip)) {
            // Validate IP address format
            if (filter_var($ip, FILTER_VALIDATE_IP)) {
                $htaccessContent .= "Allow from " . $ip . "\n";
            } else {
                // Log warning but continue
                error_log("Warning: Invalid IP address format: " . $ip);
            }
        }
    }
}

$htaccessContent .= "\n</Files >\n";

// Write to .htaccess file
if (file_put_contents($htaccessPath, $htaccessContent) === false) {
    die("Error: Failed to write .htaccess file. Check file permissions.\n");
}

// Success message
$message = "Success: .htaccess file has been generated successfully!\n";
$message .= "Location: " . $htaccessPath . "\n";
$message .= "Allowed IPs: " . count(array_filter($settings['allowedIPs'])) . "\n";

// Output based on context (CLI or web)
if (php_sapi_name() === 'cli') {
    echo $message;
} else {
    header('Content-Type: text/plain');
    echo $message;
    echo "\nGenerated .htaccess content:\n";
    echo "---\n";
    echo htmlspecialchars($htaccessContent);
    echo "\n---\n";
}
