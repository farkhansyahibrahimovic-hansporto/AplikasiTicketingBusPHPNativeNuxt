<?php
/**
 * REST API - Get Rute by ID
 * Endpoint: GET /api/rute/detail.php?id={id}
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
    
    // Get ID
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    
    if ($id <= 0) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'ID tidak valid'
        ]);
        exit;
    }
    
    // Get data
    $stmt = $pdo->prepare("SELECT * FROM rute WHERE id = ?");
    $stmt->execute([$id]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$data) {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'Data rute tidak ditemukan'
        ]);
        exit;
    }
    
    // Get usage count in jadwal
    $usage_stmt = $pdo->prepare("SELECT COUNT(*) as count FROM jadwal WHERE rute_id = ?");
    $usage_stmt->execute([$id]);
    $usage_result = $usage_stmt->fetch(PDO::FETCH_ASSOC);
    $usage_count = $usage_result ? (int)$usage_result['count'] : 0;
    
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Data berhasil diambil',
        'data' => [
            'id' => (int)$data['id'],
            'kota_asal' => $data['kota_asal'],
            'kota_tujuan' => $data['kota_tujuan'],
            'jarak_km' => (int)$data['jarak_km'],
            'harga_dasar' => (float)$data['harga_dasar'],
            'estimasi_waktu' => calculateEstimatedTime($data['jarak_km']),
            'harga_formatted' => formatRupiahRute($data['harga_dasar']),
            'created_at' => $data['created_at'],
            'usage_count' => $usage_count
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