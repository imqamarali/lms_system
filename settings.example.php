<?php

/**
 * IP Access Control Settings
 * 
 * This file contains the IP addresses that are allowed to access the application.
 * Update the IP addresses in the $allowedIPs array below.
 * 
 * After updating this file, run generate_htaccess.php to regenerate the .htaccess file.
 */

return [
    // List of allowed IP addresses
    'allowedIPs' => [
        // Add more IP addresses here, one per line
        // Example: '192.168.1.100',
    ],
    
    // Access control mode: 'whitelist' or 'allow_all'
    // 'whitelist' - Only allow specified IPs
    // 'allow_all' - Allow all IPs (useful for development)
    'accessMode' => 'allow_all',
    
    // Whether to deny all by default (only used when accessMode is 'whitelist')
    'denyAllByDefault' => true,
];
