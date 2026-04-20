<?php
/**
 * REST API - Create Bus Kelas
 * Endpoint: POST /api/bus_kelas/create.php
 */

// CORS Headers
header('Access-Control-Allow-Origin: http://localhost:3000');
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With, X-Session-ID');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

header('Content-Type: application/json');

try {
    require_once __DIR__ . '/../../../config/database.php';
    require_once __DIR__ . '/../../../functions/bus_kelas.php';
    
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode([
            'success' => false,
            'message' => 'Method tidak diizinkan. Gunakan POST request.'
        ]);
        exit;
    }
    
    // Get JSON input
    $json_input = file_get_contents('php://input');
    $input = json_decode($json_input, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Format JSON tidak valid'
        ]);
        exit;
    }
    
    // Get data
    $nama_kelas = trim($input['nama_kelas'] ?? '');
    $harga_tambahan = $input['harga_tambahan'] ?? 0;
    
    // Validate
    $errors = [];
    
    if (empty($nama_kelas)) {
        $errors[] = 'Nama kelas tidak boleh kosong';
    }
    
    if (strlen($nama_kelas) > 50) {
        $errors[] = 'Nama kelas maksimal 50 karakter';
    }
    
    if (!is_numeric($harga_tambahan) || $harga_tambahan < 0) {
        $errors[] = 'Harga tambahan harus berupa angka positif';
    }
    
    if (!empty($errors)) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Validasi gagal',
            'errors' => $errors
        ]);
        exit;
    }
    
    // Check duplicate
    $check = $pdo->prepare("SELECT COUNT(*) as count FROM bus_kelas WHERE nama_kelas = ?");
    $check->execute([$nama_kelas]);
    if ($check->fetch()['count'] > 0) {
        http_response_code(409);
        echo json_encode([
            'success' => false,
            'message' => "Nama kelas '$nama_kelas' sudah ada dalam sistem"
        ]);
        exit;
    }
    
    // Insert
    $stmt = $pdo->prepare("INSERT INTO bus_kelas (nama_kelas, harga_tambahan) VALUES (?, ?)");
    $stmt->execute([$nama_kelas, $harga_tambahan]);
    $id = $pdo->lastInsertId();
    
    // Get created data
    $data_stmt = $pdo->prepare("SELECT * FROM bus_kelas WHERE id = ?");
    $data_stmt->execute([$id]);
    $data = $data_stmt->fetch();
    
    http_response_code(201);
    echo json_encode([
        'success' => true,
        'message' => 'Kelas bus berhasil ditambahkan',
        'data' => [
            'id' => (int)$data['id'],
            'nama_kelas' => $data['nama_kelas'],
            'harga_tambahan' => (float)$data['harga_tambahan'],
            'harga_tambahan_formatted' => 'Rp ' . number_format($data['harga_tambahan'], 0, ',', '.')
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