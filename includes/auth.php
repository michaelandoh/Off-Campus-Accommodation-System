<?php
/**
 * Authentication System
 * Provides secure session management and role-based access control
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Security: Regenerate session ID periodically to prevent session fixation
// Temporarily disabled for debugging
// if (!isset($_SESSION['last_regeneration']) || time() - $_SESSION['last_regeneration'] > 300) {
//     session_regenerate_id(true);
//     $_SESSION['last_regeneration'] = time();
// }

// Security: Set session timeout (30 minutes)
// Temporarily disabled for debugging
// $session_timeout = 1800; // 30 minutes
// if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $session_timeout)) {
//     // Session expired
//     session_unset();
//     session_destroy();
//     header("Location: /nan_ana/login.php?error=session_expired");
//     exit();
// }
// $_SESSION['last_activity'] = time();

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Check if user has a specific role
 */
function hasRole($role) {
    return isLoggedIn() && isset($_SESSION['role']) && $_SESSION['role'] === $role;
}

/**
 * Check if user has any of the specified roles
 */
function hasAnyRole($roles) {
    if (!isLoggedIn() || !isset($_SESSION['role'])) {
        return false;
    }
    return in_array($_SESSION['role'], $roles);
}

/**
 * Require user to be logged in
 */
function requireLogin() {
    if (!isLoggedIn()) {
        // Store intended URL for redirect after login
        $_SESSION['intended_url'] = $_SERVER['REQUEST_URI'];
        header("Location: /nan_ana/login.php?error=login_required");
        exit();
    }
}

/**
 * Require user to have a specific role
 */
function requireRole($role) {
    requireLogin();
    if (!hasRole($role)) {
        header("Location: /nan_ana/error.php?type=403&code=403");
        exit();
    }
}

/**
 * Require user to have any of the specified roles
 */
function requireAnyRole($roles) {
    requireLogin();
    if (!hasAnyRole($roles)) {
        header("Location: /nan_ana/error.php?type=403&code=403");
        exit();
    }
}

/**
 * Get current user ID
 */
function getCurrentUserId() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Get current user role
 */
function getCurrentUserRole() {
    return $_SESSION['role'] ?? null;
}

/**
 * Get current user name
 */
function getCurrentUserName() {
    return $_SESSION['name'] ?? null;
}

/**
 * Check if user can access a specific feature
 */
function canAccess($feature) {
    if (!isLoggedIn()) {
        return false;
    }
    
    $role = $_SESSION['role'];
    
    // Define feature permissions
    $permissions = [
        'manage_users' => ['admin'],
        'manage_properties' => ['admin'],
        'add_property' => ['landlord', 'admin'],
        'edit_property' => ['landlord', 'admin'],
        'delete_property' => ['landlord', 'admin'],
        'send_messages' => ['student', 'landlord', 'admin'],
        'view_messages' => ['student', 'landlord', 'admin'],
        'browse_properties' => ['student', 'landlord', 'admin'],
        'contact_landlord' => ['student'],
        'manage_own_properties' => ['landlord'],
        'view_dashboard' => ['student', 'landlord', 'admin'],
        'reset_password' => ['student', 'landlord', 'admin'],
        'edit_profile' => ['student', 'landlord', 'admin']
    ];
    
    return isset($permissions[$feature]) && in_array($role, $permissions[$feature]);
}

/**
 * Require permission for a specific feature
 */
function requirePermission($feature) {
    requireLogin();
    if (!canAccess($feature)) {
        header("Location: /nan_ana/error.php?type=403&code=403");
        exit();
    }
}

/**
 * Log user activity
 */
function logUserActivity($action, $details = '') {
    if (isLoggedIn()) {
        $user_id = getCurrentUserId();
        $user_name = getCurrentUserName();
        $user_role = getCurrentUserRole();
        $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
        
        $log_message = "User: $user_name ($user_role) - Action: $action";
        if ($details) {
            $log_message .= " - Details: $details";
        }
        $log_message .= " - IP: $ip_address";
        
        logActivity($log_message, $user_id);
    }
}

/**
 * Secure logout
 */
function secureLogout() {
    // Log the logout activity
    if (isLoggedIn()) {
        logUserActivity('logout');
    }
    
    // Clear all session data
    session_unset();
    session_destroy();
    
    // Clear session cookie
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time() - 3600, '/');
    }
    
    // Redirect to login page
    header("Location: /nan_ana/login.php?message=logged_out");
    exit();
}

/**
 * Check if user is accessing their own resource
 */
function isOwnResource($resource_user_id) {
    return isLoggedIn() && getCurrentUserId() == $resource_user_id;
}

/**
 * Require ownership of resource
 */
function requireOwnership($resource_user_id) {
    requireLogin();
    if (!isOwnResource($resource_user_id)) {
        header("Location: /nan_ana/error.php?type=403&code=403");
        exit();
    }
}

/**
 * Get user's dashboard URL based on role
 */
function getDashboardUrl() {
    if (!isLoggedIn()) {
        return '/nan_ana/login.php';
    }
    
    $role = getCurrentUserRole();
    switch ($role) {
        case 'admin':
            return '/nan_ana/dashboard/admin_dashboard.php';
        case 'landlord':
            return '/nan_ana/dashboard/landlord_dashboard.php';
        case 'student':
            return '/nan_ana/dashboard/student_dashboard.php';
        default:
            return '/nan_ana/index.php';
    }
}

/**
 * Redirect to appropriate dashboard
 */
function redirectToDashboard() {
    header("Location: " . getDashboardUrl());
    exit();
}

// Auto-redirect to dashboard if user is already logged in and accessing login page
// Temporarily disabled for debugging
// if (isLoggedIn() && basename($_SERVER['PHP_SELF']) === 'login.php') {
//     redirectToDashboard();
// }
?>
