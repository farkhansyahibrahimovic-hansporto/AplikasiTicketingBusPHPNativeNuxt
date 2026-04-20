<?php
/**
 * REST API - Update Bus Kelas
 * Endpoint: PUT /api/bus_kelas/update.php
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
    
    if (!in_array($_SERVER['REQUEST_METHOD'], ['PUT', 'PATCH'])) {
        http_response_code(405);
        echo json_encode([
            'success' => false,
            'message' => 'Method tidak diizinkan. Gunakan PUT atau PATCH request.'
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
    $id = isset($input['id']) ? (int)$input['id'] : 0;
    $nama_kelas = trim($input['nama_kelas'] ?? '');
    $harga_tambahan = $input['harga_tambahan'] ?? 0;
    
    if ($id <= 0) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'ID tidak valid'
        ]);
        exit;
    }
    
    // Check if exists
    $check_stmt = $pdo->prepare("SELECT * FROM bus_kelas WHERE id = ?");
    $check_stmt->execute([$id]);
    if (!$check_stmt->fetch()) {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'Data kelas bus tidak ditemukan'
        ]);
        exit;
    }
    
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
    
    // Check duplicate (exclude current)
    $dup_check = $pdo->prepare("SELECT COUNT(*) as count FROM bus_kelas WHERE nama_kelas = ? AND id != ?");
    $dup_check->execute([$nama_kelas, $id]);
    if ($dup_check->fetch()['count'] > 0) {
        http_response_code(409);
        echo json_encode([
            'success' => false,
            'message' => "Nama kelas '$nama_kelas' sudah ada dalam sistem"
        ]);
        exit;
    }
    
    // Update
    $stmt = $pdo->prepare("UPDATE bus_kelas SET nama_kelas = ?, harga_tambahan = ? WHERE id = ?");
    $stmt->execute([$nama_kelas, $harga_tambahan, $id]);
    
    // Get updated data
    $data_stmt = $pdo->prepare("SELECT * FROM bus_kelas WHERE id = ?");
    $data_stmt->execute([$id]);
    $data = $data_stmt->fetch();
    
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Kelas bus berhasil diperbarui',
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