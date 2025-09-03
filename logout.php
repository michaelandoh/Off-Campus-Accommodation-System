<?php
session_start();
include 'includes/config.php';
include 'includes/auth.php';

// Simple logout function
if (isset($_SESSION['user_id'])) {
    // Log the logout activity
    $log_message = "User: {$_SESSION['name']} ({$_SESSION['role']}) - Action: logout - IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
    logActivity($log_message, $_SESSION['user_id']);
}

// Clear all session data
session_unset();
session_destroy();

// Clear session cookie
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

// Redirect to login page
header("Location: login.php?message=logged_out");
exit();
?>
