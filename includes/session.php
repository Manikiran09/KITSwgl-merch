<?php
// ============================================
// Campus Mart - Session Management
// ============================================
// Start session and provide helper functions

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Check if user is logged in
 * @return bool
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Check if logged-in user is admin
 * @return bool
 */
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/**
 * Get current user's ID
 * @return int|null
 */
function getCurrentUserId() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Get current user's name
 * @return string|null
 */
function getCurrentUserName() {
    return $_SESSION['user_name'] ?? null;
}

/**
 * Redirect user if not logged in
 * @param string $redirect URL to redirect to
 */
function requireLogin($redirect = 'login.php') {
    if (!isLoggedIn()) {
        header("Location: $redirect");
        exit();
    }
}

/**
 * Redirect user if not admin
 * @param string $redirect URL to redirect to
 */
function requireAdmin($redirect = '../login.php') {
    if (!isLoggedIn() || !isAdmin()) {
        header("Location: $redirect");
        exit();
    }
}
?>
