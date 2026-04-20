<?php
/**
 * REST API - Update Rute
 * Endpoint: PUT /api/rute/update.php
 */

// CORS Headers - HARUS DI PALING ATAS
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

try {
    require_once __DIR__ . '/../../../config/database.php';
    require_once __DIR__ . '/../../../functions/rute.php';
    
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
            'message' => 'Format JSON tidak valid: ' . json_last_error_msg()
        ]);
        exit;
    }
    
    // Get ID
    $id = isset($input['id']) ? (int)$input['id'] : 0;
    
    if ($id <= 0) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'ID tidak valid'
        ]);
        exit;
    }
    
    // Check if exists
    $check_stmt = $pdo->prepare("SELECT * FROM rute WHERE id = ?");
    $check_stmt->execute([$id]);
    if (!$check_stmt->fetch(PDO::FETCH_ASSOC)) {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'Data rute tidak ditemukan'
        ]);
        exit;
    }
    
    // Get data
    $data = [
        'kota_asal' => trim($input['kota_asal'] ?? ''),
        'kota_tujuan' => trim($input['kota_tujuan'] ?? ''),
        'jarak_km' => isset($input['jarak_km']) ? (int)$input['jarak_km'] : 0,
        'harga_dasar' => isset($input['harga_dasar']) ? (float)$input['harga_dasar'] : 0
    ];
    
    // Validate
    $errors = [];
    
    if (empty($data['kota_asal'])) {
        $errors[] = 'Kota asal harus diisi';
    }
    
    if (empty($data['kota_tujuan'])) {
        $errors[] = 'Kota tujuan harus diisi';
    }
    
    if ($data['jarak_km'] <= 0) {
        $errors[] = 'Jarak harus berupa angka positif';
    }
    
    if ($data['harga_dasar'] <= 0) {
        $errors[] = 'Harga dasar harus berupa angka positif';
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
    
    // Check for duplicate (excluding current rute)
    if (checkDuplicateRute($data['kota_asal'], $data['kota_tujuan'], $id)) {
        http_response_code(409);
        echo json_encode([
            'success' => false,
            'message' => 'Rute dari ' . $data['kota_asal'] . ' ke ' . $data['kota_tujuan'] . ' sudah ada'
        ]);
        exit;
    }
    
    // Update
    $stmt = $pdo->prepare("
        UPDATE rute 
        SET kota_asal = ?,
            kota_tujuan = ?,
            jarak_km = ?,
            harga_dasar = ?
        WHERE id = ?
    ");
    
    $stmt->execute([
        $data['kota_asal'],
        $data['kota_tujuan'],
        $data['jarak_km'],
        $data['harga_dasar'],
        $id
    ]);
    
    // Get updated data
    $data_stmt = $pdo->prepare("SELECT * FROM rute WHERE id = ?");
    $data_stmt->execute([$id]);
    $updated_data = $data_stmt->fetch(PDO::FETCH_ASSOC);
    
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Rute berhasil diperbarui',
        'data' => [
            'id' => (int)$updated_data['id'],
            'kota_asal' => $updated_data['kota_asal'],
            'kota_tujuan' => $updated_data['kota_tujuan'],
            'jarak_km' => (int)$updated_data['jarak_km'],
            'harga_dasar' => (float)$updated_data['harga_dasar'],
            'estimasi_waktu' => calculateEstimatedTime($updated_data['jarak_km']),
            'created_at' => $updated_data['created_at']
        ]
    ], JSON_PRETTY_PRINT);
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan pada server',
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