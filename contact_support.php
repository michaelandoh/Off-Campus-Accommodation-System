<?php
session_start();
include 'includes/config.php';

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    // Validate input
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {
        try {
            // Store the support message in database
            $stmt = $pdo->prepare("INSERT INTO support_messages (name, email, subject, message, user_id, status) VALUES (?, ?, ?, ?, ?, 'pending')");
            $user_id = $_SESSION['user_id'] ?? null;
            $stmt->execute([$name, $email, $subject, $message, $user_id]);
            
            // Log the support request
            $log_message = "Support request from: $name ($email) - Subject: $subject";
            logActivity($log_message, $user_id);
            
            $success = "Thank you for contacting us! We'll get back to you within 24 hours.";
            
        } catch (PDOException $e) {
            $error = "Failed to send message. Please try again.";
            logError("Support message error: " . $e->getMessage(), 'SUPPORT');
        }
    }
}

// Redirect back to help page with message
$redirect_url = "help.php";
if ($success) {
    $redirect_url .= "?success=" . urlencode($success);
} elseif ($error) {
    $redirect_url .= "?error=" . urlencode($error);
}

header("Location: $redirect_url");
exit();
?> 