<?php
// db_connect.php
// Database connection file. Update credentials for your local XAMPP/WAMP environment.

// Option 1: simple constants (edit these)
define('DB_HOST', 'localhost');
define('DB_USER', 'root');      // default for XAMPP is 'root'
define('DB_PASS', '');          // default for XAMPP is empty
define('DB_NAME', 'event_management_db');
define('DB_PORT', 3306);

// Create mysqli connection
$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);

// Check connection
if ($mysqli->connect_errno) {
    // In production you might log this instead of echo
    die("Database connection failed: " . $mysqli->connect_error);
}

// Set charset
$mysqli->set_charset('utf8mb4');

// Helper: function to safely close statement and/or connection
function safe_close_stmt($stmt) {
    if ($stmt instanceof mysqli_stmt) {
        $stmt->close();
    }
}
