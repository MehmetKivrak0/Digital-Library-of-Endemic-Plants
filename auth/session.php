<?php
// Session management for authentication

if (session_status() === PHP_SESSION_NONE) {
    // KRİTİK: Session cookie ayarları session_start() ÖNCE yapılmalı!
    session_set_cookie_params([
        'lifetime' => 86400, // 24 saat
        'path' => '/',
        'domain' => '',
        'secure' => false, // localhost için false
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    
    session_start();
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Get current user data
 */
function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    return [
        'id' => $_SESSION['user_id'],
        'google_id' => $_SESSION['google_id'] ?? null,
        'email' => $_SESSION['email'] ?? '',
        'name' => $_SESSION['name'] ?? '',
        'picture' => $_SESSION['picture'] ?? '',
        'is_admin' => $_SESSION['is_admin'] ?? false
    ];
}

/**
 * Set user session
 */
function setUserSession($user_data) {
    // Session'ın başlatıldığından emin ol
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    $_SESSION['user_id'] = $user_data['id'];
    $_SESSION['google_id'] = $user_data['google_id'];
    $_SESSION['email'] = $user_data['email'];
    $_SESSION['name'] = $user_data['name'];
    $_SESSION['picture'] = $user_data['picture'] ?? '';
    $_SESSION['is_admin'] = $user_data['is_admin'] ?? false;
    
    // Debug log (geliştirme için)
    error_log("Session set for user: " . $user_data['email'] . " (ID: " . $user_data['id'] . ")");
}

/**
 * Logout user
 */
function logout() {
    session_unset();
    session_destroy();
}

/**
 * Require login - redirect to login page if not logged in
 */
function requireLogin() {
    if (!isLoggedIn()) {
        $current_url = $_SERVER['REQUEST_URI'];
        // Determine the correct path to login.php based on current location
        $script_dir = dirname($_SERVER['SCRIPT_NAME']);
        $login_path = rtrim($script_dir, '/') . '/auth/login.php';
        header('Location: ' . $login_path . '?redirect=' . urlencode($current_url));
        exit;
    }
}

/**
 * Check if user owns a plant
 */
function userOwnsPlant($plant_user_id) {
    if (!isLoggedIn()) {
        return false;
    }
    
    // Admin can edit/delete all plants
    if (isAdmin()) {
        return true;
    }
    
    // If plant has no owner (null), allow editing for backward compatibility
    if ($plant_user_id === null) {
        return true;
    }
    
    return (int)$plant_user_id === (int)$_SESSION['user_id'];
}

/**
 * Check if current user is admin
 */
function isAdmin() {
    if (!isLoggedIn()) {
        return false;
    }
    
    return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1;
}
?>


