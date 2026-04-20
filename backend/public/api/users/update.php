<?php
/**
 * REST API - Update User (Pelanggan)
 * Endpoint: PUT /api/users/update.php?id={id}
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

// Only allow PUT
if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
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
    
    // Get ID from query parameter
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    
    if ($id <= 0) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'ID tidak valid'
        ]);
        exit();
    }
    
    // Check if user exists
    $existing = getUserById($id);
    if (!$existing) {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'User tidak ditemukan atau bukan pelanggan'
        ]);
        exit();
    }
    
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
    } else if (checkEmailExists($data['email'], $id)) {
        $errors[] = 'Email sudah digunakan oleh user lain';
    }
    
    // Validate password (optional for update)
    if (!empty($data['password'])) {
        $passwordValidation = validatePassword($data['password']);
        if (!$passwordValidation['valid']) {
            $errors[] = $passwordValidation['message'];
        }
        
        // Validate password confirmation if password is provided
        if (empty($data['password_confirmation'])) {
            $errors[] = 'Konfirmasi password harus diisi';
        } else if ($data['password'] !== $data['password_confirmation']) {
            $errors[] = 'Password dan konfirmasi password tidak cocok';
        }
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
        'password' => !empty($data['password']) ? $data['password'] : null
    ];
    
    // Update user
    $result = updateUser($id, $sanitizedData);
    
    if ($result === 'NOT_FOUND') {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'User tidak ditemukan atau bukan pelanggan'
        ]);
        exit();
    }
    
    if ($result === 'DUPLICATE_EMAIL') {
        http_response_code(409);
        echo json_encode([
            'success' => false,
            'message' => 'Email sudah digunakan oleh user lain'
        ]);
        exit();
    }
    
    if ($result) {
        // Get updated user
        $user = getUserById($id);
        
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'User berhasil diperbarui',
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
            'message' => 'Gagal memperbarui user'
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