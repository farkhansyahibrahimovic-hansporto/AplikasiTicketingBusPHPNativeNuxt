<?php
/**
 * REST API - Update Status Pesanan
 * Endpoint: POST /api/pesanan/update-status.php
 */

// CORS Headers - HARUS DI PALING ATAS SEBELUM CODE APAPUN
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

// Only allow POST method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method not allowed. Use POST.'
    ]);
    exit();
}

try {
    require_once __DIR__ . '/../../../config/database.php';
    require_once __DIR__ . '/../../../functions/pesanan.php';
    
    // Get JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Validate required fields
    if (!isset($input['pesanan_id']) || !isset($input['status'])) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Field pesanan_id dan status wajib diisi'
        ]);
        exit();
    }
    
    $pesanan_id = (int)$input['pesanan_id'];
    $new_status = $input['status'];
    
    // Validate status value
    $allowed_status = ['pending', 'approved', 'rejected'];
    if (!in_array($new_status, $allowed_status)) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Status tidak valid. Gunakan: pending, approved, atau rejected'
        ]);
        exit();
    }
    
    // Check if pesanan exists
    $pesanan = getPesananById($pesanan_id);
    if (!$pesanan) {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'Pesanan tidak ditemukan'
        ]);
        exit();
    }
    
    // Update status
    $result = updatePesananStatus($pesanan_id, $new_status);
    
    if ($result) {
        // Get updated data
        $updated_pesanan = getPesananById($pesanan_id);
        
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => "Status pesanan berhasil diubah menjadi {$new_status}",
            'data' => [
                'id' => $updated_pesanan['id'],
                'status' => $updated_pesanan['status'],
                'updated_at' => date('Y-m-d H:i:s')
            ]
        ], JSON_PRETTY_PRINT);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Gagal mengubah status pesanan'
        ]);
    }
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan database',
        'error' => $e->getMessage()
    ], JSON_PRETTY_PRINT);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan',
        'error' => $e->getMessage()
    ], JSON_PRETTY_PRINT);
}
?>