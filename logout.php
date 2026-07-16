<?php
/**
 * ============================================================
 * LOGOUT HANDLER
 * Foodie3D - Premium 3D Food Ordering Platform
 * ============================================================
 * Handles user and admin logout
 * ============================================================
 */

require_once __DIR__ . '/config/config.php';

// Clear all session data
$_SESSION = array();

// Destroy the session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destroy the session
session_destroy();

// Set flash message
session_start();
setFlash('success', 'You have been successfully logged out.');

// Redirect to home page
redirect('index.php');
