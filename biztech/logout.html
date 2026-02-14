<?php
/**
 * Logout Script
 * Handles user logout by destroying session and redirecting to homepage
 * Production-ready with security measures
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Store user type before destroying session (for redirect logic)
$was_admin = isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'admin';
$was_logged_in = isset($_SESSION['user_id']);

// Unset all session variables
$_SESSION = array();

// Delete the session cookie if it exists
if (isset($_COOKIE[session_name()])) {
    setcookie(
        session_name(), 
        '', 
        time() - 3600, 
        '/',
        '',
        isset($_SERVER['HTTPS']), // Secure flag if HTTPS
        true // HttpOnly flag
    );
}

// Destroy the session
session_destroy();

// Regenerate session ID for security (prevents session fixation)
session_start();
session_regenerate_id(true);

// Clear any additional cookies that might have been set
if (isset($_COOKIE['remember_me'])) {
    setcookie('remember_me', '', time() - 3600, '/');
}

// Set a flash message in new session
$_SESSION['logout_message'] = 'You have been successfully logged out.';

// Prevent caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// Redirect to login page with success message
header("Location: login.html?logout=success");

exit();
?>