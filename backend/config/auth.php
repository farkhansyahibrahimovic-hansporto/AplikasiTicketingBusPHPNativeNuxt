<?php
/**
 * AUTHENTICATION CONFIGURATION
 * PT ANGKUTAN ABC
 * Menggunakan PHP Session dengan Custom Session ID
 */

// ============================================================
// KONFIGURASI SESSION
// ============================================================

// PENTING: Cek apakah ada custom session ID dari header
$customSessionId = null;
if (isset($_SERVER['HTTP_X_SESSION_ID'])) {
    $customSessionId = $_SERVER['HTTP_X_SESSION_ID'];
    error_log("Custom Session ID detected: " . $customSessionId);
}

// Session configuration
ini_set('session.cookie_path', '/');
ini_set('session.cookie_domain', '');
ini_set('session.cookie_samesite', 'None');
ini_set('session.cookie_secure', '0');
ini_set('session.cookie_httponly', '1');
ini_set('session.use_only_cookies', '0'); // PENTING: Allow session ID via URL/header
ini_set('session.use_trans_sid', '0');

// Session name
ini_set('session.name', 'ANGKUTAN_ABC_SESSION');

// Session lifetime - 30 menit
ini_set('session.gc_maxlifetime', '1800');
ini_set('session.cookie_lifetime', '0');

// PENTING: Set session ID jika ada dari header sebelum start session
if ($customSessionId && preg_match('/^[a-zA-Z0-9,-]{1,128}$/', $customSessionId)) {
    session_id($customSessionId);
    error_log("Session ID set from header: " . $customSessionId);
}

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
    error_log("Session started with ID: " . session_id());
}

// Session timeout
define('SESSION_TIMEOUT', 1800);

/**
 * Cek apakah user sudah login
 */
function isLoggedIn() {
    error_log("=== isLoggedIn() START ===");
    error_log("Session ID: " . session_id());
    error_log("Session status: " . session_status());
    error_log("Session data: " . print_r($_SESSION, true));
    
    if (!isset($_SESSION['user_id'])) {
        error_log("isLoggedIn() - user_id NOT SET in session");
        return false;
    }
    
    // Cek timeout
    if (isset($_SESSION['last_activity'])) {
        $inactive = time() - $_SESSION['last_activity'];
        error_log("isLoggedIn() - Inactive time: " . $inactive . " seconds");
        
        if ($inactive > SESSION_TIMEOUT) {
            error_log("isLoggedIn() - Session TIMEOUT");
            destroyUserSession();
            return false;
        }
    }
    
    // Update last activity
    $_SESSION['last_activity'] = time();
    error_log("isLoggedIn() - User IS logged in: " . $_SESSION['email']);
    error_log("=== isLoggedIn() END ===");
    return true;
}

/**
 * Cek apakah user adalah admin
 */
function isAdmin() {
    return isLoggedIn() && isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/**
 * Set session setelah login berhasil
 */
function setUserSession($userData) {
    $_SESSION['user_id'] = $userData['id'];
    $_SESSION['nama'] = $userData['nama'];
    $_SESSION['email'] = $userData['email'];
    $_SESSION['role'] = $userData['role'];
    $_SESSION['last_activity'] = time();
    
    // PENTING: Regenerate session ID untuk security
    // session_regenerate_id(true);
    
    // Debug log
    error_log("=== setUserSession() START ===");
    error_log("User: " . $userData['email']);
    error_log("Role: " . $userData['role']);
    error_log("Session ID: " . session_id());
    error_log("Session data after set: " . print_r($_SESSION, true));
    error_log("=== setUserSession() END ===");
}

/**
 * Hapus session (logout)
 */
function destroyUserSession() {
    // Unset semua session variables
    $_SESSION = [];
    
    // Hapus session cookie
    if (isset($_COOKIE[session_name()])) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 3600,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }
    
    // Destroy session
    session_destroy();
    
    error_log("destroyUserSession() - Session destroyed");
}

/**
 * Require user harus login (untuk API)
 */
function requireLogin() {
    if (!isLoggedIn()) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Silakan login terlebih dahulu'
        ]);
        exit;
    }
}

/**
 * Require user harus admin (untuk API)
 */
function requireAdmin() {
    if (!isLoggedIn()) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Silakan login terlebih dahulu'
        ]);
        exit;
    }
    
    if (!isAdmin()) {
        http_response_code(403);
        echo json_encode([
            'success' => false,
            'message' => 'Akses ditolak. Hanya admin yang diizinkan'
        ]);
        exit;
    }
}