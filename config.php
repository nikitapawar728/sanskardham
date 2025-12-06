<?php
// config.php
// Database connection + simple helpers

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// adjust these if your DB creds are different
$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';
$dbName = 'sanskardham';

// Enable mysqli error reporting as exceptions for better error handling
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Database connection with error handling
$conn = null;
$db_connected = false;
$db_error = null;

try {
$conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
    $conn->set_charset("utf8mb4");
    $db_connected = true;
} catch (mysqli_sql_exception $e) {
    $db_connected = false;
    $db_error = $e->getMessage();
    // Don't die here - let pages handle it gracefully
}

// Helper function to check database connection
function is_db_connected() {
    global $conn, $db_connected;
    return $db_connected && $conn !== null && !$conn->connect_error;
}

// Helper function to get database error message
function get_db_error() {
    global $db_error;
    return $db_error ?? 'Database connection failed. Please ensure MySQL is running in XAMPP.';
}

// Helper function to safely execute queries
function safe_query($query, $default = null) {
    global $conn;
    if (!is_db_connected()) {
        return $default;
    }
    try {
        $result = $conn->query($query);
        return $result ? $result : $default;
    } catch (Exception $e) {
        return $default;
    }
}

// simple helper: ensure logged in
function require_login() {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (empty($_SESSION['user_id'])) {
        header('Location: /sanskardham/login.php');
        exit();
    }
}
