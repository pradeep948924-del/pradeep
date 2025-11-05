<?php
session_start();
$host ="localhost";
$dbname = "pdf_management";

// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'pdf_management');
define('DB_USER', 'root');
define('DB_PASS', '');

// File upload configuration
define('MAX_FILE_SIZE', 50 * 1024 * 1024); // 50MB
define('ALLOWED_TYPES', ['application/pdf']);
define('UPLOAD_DIR', 'uploads/pdf/');
define('MAX_FILES_PER_UPLOAD', 100);

// Create database connection with error handling and UTF-8 charset
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8",
        DB_USER,
        DB_PASS
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Create upload directory if it doesn't exist
if (!file_exists(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0777, true);
}

// Function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Function to check if user is admin
function isAdmin() {
    return isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'admin';
}

// Function to redirect if not logged in
function redirectIfNotLogged() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit();
    }
}

// Function to redirect if not admin
function redirectIfNotAdmin() {
    if (!isAdmin()) {
        header("Location: user_dashboard.php");
        exit();
    }
}
?>
