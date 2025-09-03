<?php
session_start();
include '../includes/config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

// Redirect based on user role
switch ($_SESSION['role']) {
    case 'student':
        header("Location: student_dashboard.php");
        break;
    case 'landlord':
        header("Location: landlord_dashboard.php");
        break;
    case 'admin':
        header("Location: admin_dashboard.php");
        break;
    default:
        // Unknown role, redirect to login
        header("Location: ../login.php");
        break;
}
exit;
?> 