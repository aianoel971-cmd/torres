<?php
/**
 * Admin Authentication Helper
 * Ensures only admin users can access admin pages
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in and has admin role
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    // Redirect to login page
    header('Location: ../login.php');
    exit();
}

// Optional: Set admin-specific variables or functions
$current_admin_id = $_SESSION['user_id'];
$current_admin_username = $_SESSION['username'] ?? 'Admin';

/**
 * Check if current user has admin privileges
 * @return bool
 */
function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/**
 * Require admin access or redirect
 */
function require_admin() {
    if (!is_admin()) {
        header('Location: ../login.php');
        exit();
    }
}
?>