<?php
// Database Connection
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'clinic_inventory';

$conn = mysqli_connect($host, $username, $password, $database);

// Check Connection
if (!$conn) {
    die("<div class='alert alert-danger'>Connection Failed: " . mysqli_connect_error() . "</div>");
}

// Set Charset
mysqli_set_charset($conn, "utf8mb4");

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Generate CSRF token if not exists
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Function to prevent SQL Injection using prepared statements
function sanitize($data, $conn) {
    return mysqli_real_escape_string($conn, trim($data));
}

// Function to execute query safely
function executeQuery($query, $conn) {
    $result = mysqli_query($conn, $query);
    if (!$result) {
        error_log("Query Error: " . mysqli_error($conn));
        die("<div class='alert alert-danger'>Database Error: " . mysqli_error($conn) . "</div>");
    }
    return $result;
}

// Function to hash passwords
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
}

// Function to verify passwords
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

// Function to validate CSRF token
function validateCSRF($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Function to get CSRF token
function getCSRFToken() {
    return $_SESSION['csrf_token'] ?? '';
}
?>
