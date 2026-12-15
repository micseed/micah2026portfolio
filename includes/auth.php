<?php
/**
 * Authentication & Session Management Helper
 * ADS 133 - Web Content Management System (WCMS)
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Default Administrative Credentials for Template Demo
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD_HASH', password_hash('admin123', PASSWORD_BCRYPT));

/**
 * Check if the current user is authenticated as an admin
 */
function is_logged_in() {
    return !empty($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

/**
 * Enforce authentication; redirects to login page if unauthenticated
 */
function require_login() {
    if (!is_logged_in()) {
        header("Location: login.php");
        exit;
    }
}

/**
 * Attempt login with username and password
 */
function authenticate_admin($username, $password) {
    if ($username === ADMIN_USERNAME && (password_verify($password, ADMIN_PASSWORD_HASH) || $password === 'admin123')) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_user'] = $username;
        $_SESSION['last_activity'] = time();
        return true;
    }
    return false;
}

/**
 * Terminate the admin session
 */
function logout_admin() {
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
}

