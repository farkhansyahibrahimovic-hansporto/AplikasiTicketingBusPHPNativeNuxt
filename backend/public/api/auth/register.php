<?php
/**
 * REGISTER API
 * Endpoint: POST /api/auth/register.php
 */

// CORS Headers - HARUS PALING ATAS
header('Access-Control-Allow-Origin: http://localhost:3000');
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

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
    
    // Validasi required fields
    $requiredFields = ['nama', 'email', 'password'];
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
    
    // Sanitize input
    $data = sanitizeInputs($input);
    
    // Validasi email
    if (!validateEmail($data['email'])) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Format email tidak valid'
        ]);
        exit;
    }
    
    // Validasi nama
    $namaErrors = validateNama($data['nama']);
    if (!empty($namaErrors)) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Validasi nama gagal',
            'errors' => $namaErrors
        ]);
        exit;
    }
    
    // Validasi password
    $passwordErrors = validatePassword($input['password']);
    if (!empty($passwordErrors)) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Validasi password gagal',
            'errors' => $passwordErrors
        ]);
        exit;
    }
    
    // Cek email sudah terdaftar atau belum
    if (emailExists($pdo, $data['email'])) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Email sudah terdaftar'
        ]);
        exit;
    }
    
    // Hash password
    $hashedPassword = hashPassword($input['password']);
    
    // Insert user baru (role default: pelanggan)
    $userData = [
        'nama' => $data['nama'],
        'email' => $data['email'],
        'password' => $hashedPassword,
        'role' => ROLE_PELANGGAN
    ];
    
    $userId = createUser($pdo, $userData);
    
    // Response sukses
    http_response_code(201);
    echo json_encode([
        'success' => true,
        'message' => 'Registrasi berhasil',
        'data' => [
            'id' => $userId,
            'nama' => $data['nama'],
            'email' => $data['email'],
            'role' => ROLE_PELANGGAN
        ]
    ]);
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan pada server',
        'error' => $e->getMessage()
    ]);
}