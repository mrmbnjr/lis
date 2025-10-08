<?php
/**
 * Authentication Functions
 * PMS-PHP - Pharmacy Management System
 */

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Get current user
 */
function getCurrentUser() {
    if (isLoggedIn()) {
        return [
            'id' => $_SESSION['user_id'],
            'username' => $_SESSION['username'],
            'email' => $_SESSION['email'],
            'role' => $_SESSION['role'],
            'full_name' => $_SESSION['full_name']
        ];
    }
    return null;
}

/**
 * Require login
 */
function requireLogin() {
    if (!isLoggedIn()) {
        setFlash('error', 'Please login to access this page');
        redirect(APP_URL . '/modules/auth/login.php');
    }
    
    // Check session timeout
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT)) {
        logout();
        setFlash('error', 'Your session has expired. Please login again.');
        redirect(APP_URL . '/modules/auth/login.php');
    }
    
    $_SESSION['last_activity'] = time();
}

/**
 * Check if user has required role
 */
function hasRole($roles) {
    if (!isLoggedIn()) {
        return false;
    }
    
    if (!is_array($roles)) {
        $roles = [$roles];
    }
    
    return in_array($_SESSION['role'], $roles);
}

/**
 * Require specific role
 */
function requireRole($roles) {
    requireLogin();
    
    if (!hasRole($roles)) {
        setFlash('error', 'You do not have permission to access this page');
        redirect(APP_URL . '/modules/dashboard/index.php');
    }
}

/**
 * Login user
 */
function login($user) {
    // --- DEVELOPMENT MODE OVERRIDE ---
    // If DEV_MODE is enabled, force login even without DB authentication
    if (defined('DEV_MODE') && DEV_MODE === true) {
        if (!isset($user['id'])) {
            $user = [
                'id' => 999,
                'username' => $user['username'] ?? 'devuser',
                'email' => ($user['username'] ?? 'devuser') . '@example.com',
                'role' => $user['role'] ?? 'User',
                'full_name' => ucfirst($user['username'] ?? 'Developer')
            ];
        }
    }

    // --- NORMAL LOGIN LOGIC ---
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['full_name'] = $user['full_name'];
    $_SESSION['last_activity'] = time();

    // Regenerate session ID for security
    session_regenerate_id(true);

    // Log activity if function exists
    if (function_exists('logActivity')) {
        logActivity($user['id'], 'login', 'User logged in');
    }
}

/**
 * Logout user
 */
function logout() {
    if (isLoggedIn() && function_exists('logActivity')) {
        logActivity($_SESSION['user_id'], 'logout', 'User logged out');
    }

    $_SESSION = [];

    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time() - 3600, '/');
    }

    session_destroy();
}

/**
 * Check password strength
 */
function isStrongPassword($password) {
    // At least 8 characters, 1 uppercase, 1 lowercase, 1 number
    return strlen($password) >= 8 
        && preg_match('/[A-Z]/', $password) 
        && preg_match('/[a-z]/', $password) 
        && preg_match('/[0-9]/', $password);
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
 * Get CSRF token field
 */
function csrfField() {
    $token = generateCSRFToken();
    return '<input type="hidden" name="csrf_token" value="' . $token . '">';
}
