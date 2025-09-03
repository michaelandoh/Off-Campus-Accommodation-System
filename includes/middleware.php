<?php
/**
 * Middleware System
 * Provides easy-to-use authentication checks for pages
 */

require_once __DIR__ . '/auth.php';

/**
 * Middleware: Require login for any page
 */
function requireAuth() {
    requireLogin();
}

/**
 * Middleware: Require admin role
 */
function requireAdmin() {
    requireRole('admin');
}

/**
 * Middleware: Require landlord role
 */
function requireLandlord() {
    requireRole('landlord');
}

/**
 * Middleware: Require student role
 */
function requireStudent() {
    requireRole('student');
}

/**
 * Middleware: Require any authenticated user (student, landlord, or admin)
 */
function requireAnyUser() {
    requireAnyRole(['student', 'landlord', 'admin']);
}

/**
 * Middleware: Require permission for specific feature
 */
function requireFeature($feature) {
    requirePermission($feature);
}

/**
 * Middleware: Require ownership of resource
 */
function requireResourceOwnership($resource_user_id) {
    requireOwnership($resource_user_id);
}

/**
 * Middleware: Guest only (redirect if logged in)
 */
function requireGuest() {
    if (isLoggedIn()) {
        redirectToDashboard();
    }
}

/**
 * Middleware: Check if user can access property management
 */
function requirePropertyAccess() {
    requireAnyRole(['landlord', 'admin']);
}

/**
 * Middleware: Check if user can send messages
 */
function requireMessageAccess() {
    requireAnyRole(['student', 'landlord', 'admin']);
}

/**
 * Middleware: Check if user can view dashboard
 */
function requireDashboardAccess() {
    requireAnyRole(['student', 'landlord', 'admin']);
}

/**
 * Middleware: Require verified landlord (for property management)
 */
function requireVerifiedLandlord() {
    requireRole('landlord');
    
    // Check if landlord is verified
    global $pdo;
    $user_id = getCurrentUserId();
    
    $stmt = $pdo->prepare("SELECT status FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $status = $stmt->fetchColumn();
    
    if ($status !== 'active') {
        header("Location: /nan_ana/dashboard/landlord_verification.php?error=verification_required");
        exit();
    }
}

/**
 * Middleware: Require landlord (verified or pending verification)
 * This allows landlords to access verification page and basic dashboard
 */
function requireLandlordAccess() {
    requireRole('landlord');
    
    // Check if landlord is verified or pending verification
    global $pdo;
    $user_id = getCurrentUserId();
    
    $stmt = $pdo->prepare("SELECT status FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $status = $stmt->fetchColumn();
    
    // Allow access if status is 'active' or 'pending_verification'
    if (!in_array($status, ['active', 'pending_verification'])) {
        header("Location: /nan_ana/error.php?type=403&code=403");
        exit();
    }
}

/**
 * Middleware: Check if user can access search functionality
 */
function requireSearchAccess() {
    if (!isLoggedIn()) {
        $_SESSION['intended_url'] = $_SERVER['REQUEST_URI'];
        header("Location: /nan_ana/login.php?error=login_required_for_search");
        exit();
    }
}
?> 