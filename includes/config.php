<?php
// Include error handler and utilities
require_once __DIR__ . '/error_handler.php';
require_once __DIR__ . '/error_utils.php';
require_once __DIR__ . '/sms_helper.php';

// Database configuration
$host = 'localhost';
$dbname = 'homeaway';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Log the database error
    error_log("Database connection failed: " . $e->getMessage());
    
    // Redirect to error page in production
    if (!ini_get('display_errors')) {
        header("Location: /nan_ana/error.php?type=database&code=500");
        exit;
    } else {
        // Development mode - show error
        die("Database connection failed: " . $e->getMessage());
    }
}

// Site configuration
define('SITE_NAME', 'Home Away From Home');
define('SITE_URL', 'http://localhost/nan_ana');
define('UPLOAD_PATH', __DIR__ . '/../uploads/');
define('LOG_PATH', __DIR__ . '/../logs/');

// Create logs directory if it doesn't exist
if (!is_dir(LOG_PATH)) {
    mkdir(LOG_PATH, 0755, true);
}

// SMS configuration (set your provider credentials here)
// To enable Twilio SMS sending, set SMS_ENABLED to true and fill credentials.
if (!defined('SMS_ENABLED')) {
    define('SMS_ENABLED', false);
}
if (!defined('TWILIO_SID')) {
    define('TWILIO_SID', '');
}
if (!defined('TWILIO_TOKEN')) {
    define('TWILIO_TOKEN', '');
}
if (!defined('TWILIO_FROM')) {
    // Example Ghana long code or Twilio number in E.164 format, e.g. +233XXXXXXXXX or +12025550123
    define('TWILIO_FROM', '');
}

// Helper functions
function redirect($url) {
    header("Location: $url");
    exit;
}

// Authentication functions moved to auth.php to avoid conflicts

function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function generateToken($length = 32) {
    return bin2hex(random_bytes($length));
}

function logError($message, $type = 'ERROR') {
    $timestamp = date('Y-m-d H:i:s');
    $logMessage = "[$timestamp] [$type] $message" . PHP_EOL;
    file_put_contents(LOG_PATH . 'error.log', $logMessage, FILE_APPEND | LOCK_EX);
}

function logActivity($message, $user_id = null) {
    $timestamp = date('Y-m-d H:i:s');
    $user = $user_id ?? ($_SESSION['user_id'] ?? 'GUEST');
    $logMessage = "[$timestamp] [ACTIVITY] User: $user - $message" . PHP_EOL;
    file_put_contents(LOG_PATH . 'activity.log', $logMessage, FILE_APPEND | LOCK_EX);
}
?>
