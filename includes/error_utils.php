<?php
/**
 * Error Utility Functions
 * Provides consistent error handling across the application
 */

/**
 * Show a user-friendly error message
 */
function showError($message, $type = 'danger', $redirect = null) {
    $_SESSION['error'] = [
        'message' => $message,
        'type' => $type
    ];
    
    if ($redirect) {
        header("Location: $redirect");
        exit;
    }
}

/**
 * Show a user-friendly success message
 */
function showSuccess($message, $redirect = null) {
    $_SESSION['success'] = $message;
    
    if ($redirect) {
        header("Location: $redirect");
        exit;
    }
}

/**
 * Display error/success messages
 */
function displayMessages() {
    $output = '';
    
    // Display error messages
    if (isset($_SESSION['error'])) {
        $error = $_SESSION['error'];
        $output .= "<div class='alert alert-{$error['type']} alert-dismissible fade show' role='alert'>";
        $output .= "<i class='bi bi-exclamation-triangle me-2'></i>";
        $output .= htmlspecialchars($error['message']);
        $output .= "<button type='button' class='btn-close' data-bs-dismiss='alert'></button>";
        $output .= "</div>";
        unset($_SESSION['error']);
    }
    
    // Display success messages
    if (isset($_SESSION['success'])) {
        $output .= "<div class='alert alert-success alert-dismissible fade show' role='alert'>";
        $output .= "<i class='bi bi-check-circle me-2'></i>";
        $output .= htmlspecialchars($_SESSION['success']);
        $output .= "<button type='button' class='btn-close' data-bs-dismiss='alert'></button>";
        $output .= "</div>";
        unset($_SESSION['success']);
    }
    
    return $output;
}

/**
 * Handle database errors gracefully
 */
function handleDatabaseError($e, $context = '') {
    $error_message = "Database error in $context: " . $e->getMessage();
    logError($error_message, 'DATABASE');
    
    if (ini_get('display_errors')) {
        // Development mode
        throw $e;
    } else {
        // Production mode
        redirect('/nan_ana/error.php?type=database&code=500');
    }
}

/**
 * Validate required fields
 */
function validateRequired($data, $fields) {
    $errors = [];
    
    foreach ($fields as $field) {
        if (!isset($data[$field]) || empty(trim($data[$field]))) {
            $errors[] = ucfirst(str_replace('_', ' ', $field)) . " is required.";
        }
    }
    
    return $errors;
}

/**
 * Validate email format
 */
function validateEmailFormat($email) {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "Please enter a valid email address.";
    }
    return null;
}

/**
 * Validate password strength
 */
function validatePassword($password) {
    if (strlen($password) < 6) {
        return "Password must be at least 6 characters long.";
    }
    return null;
}

/**
 * Check if user has permission
 */
function checkPermission($required_role = null) {
    if (!isset($_SESSION['user_id'])) {
        redirect('/nan_ana/login.php');
    }
    
    if ($required_role && $_SESSION['role'] !== $required_role) {
        redirect('/nan_ana/error.php?type=403&code=403');
    }
}

/**
 * Safe redirect with validation
 */
function safeRedirect($url) {
    // Validate URL to prevent open redirect
    $allowed_hosts = ['localhost', $_SERVER['HTTP_HOST']];
    $parsed_url = parse_url($url);
    
    if (isset($parsed_url['host']) && !in_array($parsed_url['host'], $allowed_hosts)) {
        redirect('/nan_ana/error.php?type=403&code=403');
    }
    
    redirect($url);
}

/**
 * Generate CSRF token
 */
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Validate CSRF token
 */
function validateCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Sanitize output
 */
function safeOutput($data) {
    if (is_array($data)) {
        return array_map('safeOutput', $data);
    }
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

/**
 * Format error for display
 */
function formatError($error) {
    if (is_array($error)) {
        return implode('<br>', $error);
    }
    return $error;
}
?> 