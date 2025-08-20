<?php
// Simple test file to diagnose 403 errors on SmarterASP
echo "<h1>PHP Test - Success!</h1>";
echo "<p>Server: " . $_SERVER['SERVER_SOFTWARE'] . "</p>";
echo "<p>PHP Version: " . phpversion() . "</p>";
echo "<p>Current Time: " . date('Y-m-d H:i:s') . "</p>";
echo "<p>Document Root: " . $_SERVER['DOCUMENT_ROOT'] . "</p>";
echo "<p>Script Name: " . $_SERVER['SCRIPT_NAME'] . "</p>";

// Test database connection
try {
    require_once 'config/database.php';
    echo "<p style='color: green;'>✅ Database connection: SUCCESS</p>";
    echo "<p>Database: " . $db_name . "</p>";
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Database connection: FAILED</p>";
    echo "<p>Error: " . $e->getMessage() . "</p>";
}

// Test file permissions
echo "<h2>File Permissions Test</h2>";
$files = ['index.php', '.htaccess', 'config/database.php'];
foreach ($files as $file) {
    if (file_exists($file)) {
        $perms = substr(sprintf('%o', fileperms($file)), -4);
        echo "<p>{$file}: {$perms}</p>";
    } else {
        echo "<p>{$file}: NOT FOUND</p>";
    }
}
?>