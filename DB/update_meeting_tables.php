<?php

/**
 * Database Update Script for Meeting Tables
 * Run this script to update the meeting tables for WebRTC functionality
 */

// Database configuration
$host = 'localhost';
$dbname = 'webixonline'; // Update with your database name
$username = 'root'; // Update with your database username
$password = ''; // Update with your database password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Connected to database successfully.\n";

    // Read and execute the SQL file
    $sqlFile = __DIR__ . '/meeting_participant_status.sql';

    if (!file_exists($sqlFile)) {
        throw new Exception("SQL file not found: $sqlFile");
    }

    $sql = file_get_contents($sqlFile);

    // Split SQL into individual statements
    $statements = array_filter(array_map('trim', explode(';', $sql)));

    foreach ($statements as $statement) {
        if (!empty($statement) && !preg_match('/^--/', $statement)) {
            try {
                $pdo->exec($statement);
                echo "Executed: " . substr($statement, 0, 50) . "...\n";
            } catch (PDOException $e) {
                // Skip errors for existing columns/tables
                if (
                    strpos($e->getMessage(), 'Duplicate column name') !== false ||
                    strpos($e->getMessage(), 'already exists') !== false
                ) {
                    echo "Skipped (already exists): " . substr($statement, 0, 50) . "...\n";
                } else {
                    echo "Error: " . $e->getMessage() . "\n";
                    echo "Statement: " . substr($statement, 0, 100) . "...\n";
                }
            }
        }
    }

    echo "\nDatabase update completed successfully!\n";

    // Verify the updates
    echo "\nVerifying table structure...\n";

    // Check meeting_peers table structure
    $stmt = $pdo->query("DESCRIBE meeting_peers");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);

    $requiredColumns = ['video_enabled', 'audio_enabled', 'is_joined', 'joined_at', 'last_activity', 'user_name'];
    $missingColumns = array_diff($requiredColumns, $columns);

    if (empty($missingColumns)) {
        echo "✓ meeting_peers table has all required columns\n";
    } else {
        echo "✗ Missing columns in meeting_peers: " . implode(', ', $missingColumns) . "\n";
    }

    // Check if view exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'meeting_participants_view'");
    if ($stmt->rowCount() > 0) {
        echo "✓ meeting_participants_view created successfully\n";
    } else {
        echo "✗ meeting_participants_view not found\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
