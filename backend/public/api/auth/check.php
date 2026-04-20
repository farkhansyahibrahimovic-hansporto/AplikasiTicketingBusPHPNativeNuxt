<?php
/**
 * CHECK SESSION API
 * Endpoint: GET /api/auth/check.php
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
error_log("=== CHECK.PHP START ===");
error_log("Request Method: " . $_SERVER['REQUEST_METHOD']);
error_log("Current Session ID: " . session_id());
error_log("Session data: " . print_r($_SESSION, true));

// Hanya terima GET
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method tidak diizinkan'
    ]);
    exit;
}

if (isLoggedIn()) {
    error_log("CHECK.PHP - User IS logged in: " . $_SESSION['email']);
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'User sedang login',
        'session_id' => session_id(), // Kirim session ID
        'data' => [
            'id' => $_SESSION['user_id'],
            'nama' => $_SESSION['nama'],
            'email' => $_SESSION['email'],
            'role' => $_SESSION['role']
        ]
    ]);
} else {
    error_log("CHECK.PHP - User NOT logged in");
    http_response_code(401);
    echo json_encode([
        'success' => false,
        'message' => 'User belum login'
    ]);
}

error_log("=== CHECK.PHP END ===");