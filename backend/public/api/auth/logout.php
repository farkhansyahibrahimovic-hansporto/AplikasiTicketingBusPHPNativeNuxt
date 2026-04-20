<?php
/**
 * LOGOUT API
 * Endpoint: POST /api/auth/logout.php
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

require_once '../../../config/auth.php';

// Debug logging
error_log("=== LOGOUT.PHP START ===");
error_log("Request Method: " . $_SERVER['REQUEST_METHOD']);
error_log("Current Session ID: " . session_id());

// Hanya terima POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method tidak diizinkan'
    ]);
    exit;
}

// Cek apakah user sedang login
if (!isLoggedIn()) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Anda belum login'
    ]);
    exit;
}

// Destroy session
error_log("Destroying session for user: " . $_SESSION['email']);
destroyUserSession();

error_log("=== LOGOUT.PHP - Success ===");

// Response
http_response_code(200);
echo json_encode([
    'success' => true,
    'message' => 'Logout berhasil'
]);