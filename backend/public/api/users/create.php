<?php
/**
 * REST API - Create User (Pelanggan)
 * Endpoint: POST /api/users/create.php
 */

// CORS Headers
header('Access-Control-Allow-Origin: http://localhost:3000');
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With, X-Session-ID');
header('Content-Type: application/json; charset=utf-8');

// Handle preflight request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Only allow POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method not allowed'
    ]);
    exit();
}

try {
    require_once __DIR__ . '/../../../config/database.php';
    require_once __DIR__ . '/../../../functions/users.php';
    
    // Get JSON input
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);
    
    // Validation
    $errors = [];
    
    // Validate nama
    if (empty($data['nama'])) {
        $errors[] = 'Nama harus diisi';
    } else if (strlen($data['nama']) < 3) {
        $errors[] = 'Nama minimal 3 karakter';
    } else if (strlen($data['nama']) > 100) {
        $errors[] = 'Nama maksimal 100 karakter';
    }
    
    // Validate email
    if (empty($data['email'])) {
        $errors[] = 'Email harus diisi';
    } else if (!validateEmail($data['email'])) {
        $errors[] = 'Format email tidak valid';
    } else if (checkEmailExists($data['email'])) {
        $errors[] = 'Email sudah terdaftar';
    }
    
    // Validate password
    if (empty($data['password'])) {
        $errors[] = 'Password harus diisi';
    } else {
        $passwordValidation = validatePassword($data['password']);
        if (!$passwordValidation['valid']) {
            $errors[] = $passwordValidation['message'];
        }
    }
    
    // Validate password confirmation
    if (empty($data['password_confirmation'])) {
        $errors[] = 'Konfirmasi password harus diisi';
    } else if ($data['password'] !== $data['password_confirmation']) {
        $errors[] = 'Password dan konfirmasi password tidak cocok';
    }
    
    if (!empty($errors)) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Validasi gagal',
            'errors' => $errors
        ]);
        exit();
    }
    
    // Sanitize input
    $sanitizedData = [
        'nama' => sanitizeInput($data['nama']),
        'email' => strtolower(trim($data['email'])),
        'password' => $data['password']
    ];
    
    // Create user
    $user_id = createUser($sanitizedData);
    
    if ($user_id === 'DUPLICATE_EMAIL') {
        http_response_code(409);
        echo json_encode([
            'success' => false,
            'message' => 'Email sudah terdaftar'
        ]);
        exit();
    }
    
    if ($user_id) {
        // Get created user
        $user = getUserById($user_id);
        
        http_response_code(201);
        echo json_encode([
            'success' => true,
            'message' => 'User berhasil ditambahkan',
            'data' => [
                'id' => (int)$user['id'],
                'nama' => $user['nama'],
                'email' => $user['email'],
                'role' => $user['role']
            ]
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Gagal menambahkan user'
        ]);
    }
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan database',
        'error' => $e->getMessage()
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan',
        'error' => $e->getMessage()
    ]);
}
?>