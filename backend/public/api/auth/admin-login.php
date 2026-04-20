<?php
/**
 * ADMIN LOGIN API (khusus admin)
 * Endpoint: POST /api/auth/admin-login.php
 */

// CORS Headers - HARUS PALING ATAS
header('Access-Control-Allow-Origin: http://localhost:3000');
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With, X-Session-ID');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Set content type
header('Content-Type: application/json');

// Load dependencies
require_once '../../../config/database.php';
require_once '../../../config/auth.php';
require_once '../../../config/constant.php';
require_once '../../../functions/auth_helper.php';
require_once '../../../functions/validation.php';

// Hanya terima POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method tidak diizinkan'
    ]);
    exit;
}

// Cek apakah sudah login
if (isLoggedIn()) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Anda sudah login'
    ]);
    exit;
}

try {
    // Ambil data dari request body
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Debug log input
    error_log("=== ADMIN LOGIN START ===");
    error_log("Input received: " . print_r($input, true));
    
    // Validasi required fields
    $requiredFields = ['email', 'password'];
    $errors = validateRequired($requiredFields, $input);
    
    if (!empty($errors)) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Data tidak lengkap',
            'errors' => $errors
        ]);
        exit;
    }
    
    // Sanitize email
    $email = sanitizeInput($input['email']);
    $password = $input['password'];
    
    error_log("Email: " . $email);
    
    // Validasi email format
    if (!validateEmail($email)) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Format email tidak valid'
        ]);
        exit;
    }
    
    // Cari user berdasarkan email
    $user = getUserByEmail($pdo, $email);
    
    if (!$user) {
        error_log("User not found: " . $email);
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Email atau password salah'
        ]);
        exit;
    }
    
    error_log("User found: " . $user['email'] . " with role: " . $user['role']);
    
    // Verify password
    if (!verifyPassword($password, $user['password'])) {
        error_log("Invalid password for: " . $email);
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Email atau password salah'
        ]);
        exit;
    }
    
    // Cek role harus admin
    if ($user['role'] !== ROLE_ADMIN) {
        error_log("Not admin role: " . $user['role']);
        http_response_code(403);
        echo json_encode([
            'success' => false,
            'message' => 'Akses ditolak. Hanya admin yang diizinkan'
        ]);
        exit;
    }
    
    // Set session
    $sessionIdBefore = session_id();
    error_log("Session ID before setUserSession: " . $sessionIdBefore);
    
    setUserSession($user);
    
    $sessionIdAfter = session_id();
    error_log("Session ID after setUserSession: " . $sessionIdAfter);
    error_log("Session data: " . print_r($_SESSION, true));
    
    // PENTING: Kirim session ID di response body
    error_log("=== ADMIN LOGIN SUCCESS ===");
    
    // Response sukses
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Login admin berhasil',
        'session_id' => session_id(), // KIRIM SESSION ID
        'data' => [
            'id' => $user['id'],
            'nama' => $user['nama'],
            'email' => $user['email'],
            'role' => $user['role']
        ]
    ]);
    
} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan pada server',
        'error' => $e->getMessage()
    ]);
}