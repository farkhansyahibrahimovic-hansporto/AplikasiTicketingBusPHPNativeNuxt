<?php
/**
 * REST API - Create Pesanan
 * Endpoint: POST /api/pesanan/create.php
 */

// CORS Headers
header('Access-Control-Allow-Origin: http://localhost:3000');
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With, X-Session-ID');
header('Content-Type: application/json; charset=utf-8');

// Handle preflight request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Log untuk debugging
error_log("=== CREATE PESANAN REQUEST ===");
error_log("Method: " . $_SERVER['REQUEST_METHOD']);
error_log("Content-Type: " . ($_SERVER['CONTENT_TYPE'] ?? 'not set'));

try {
    require_once __DIR__ . '/../../../config/database.php';
    require_once __DIR__ . '/../../../functions/pesanan.php';
    
    // Get raw POST data
    $rawData = file_get_contents('php://input');
    error_log("Raw POST data: " . $rawData);
    
    // Decode JSON
    $data = json_decode($rawData, true);
    error_log("Decoded data: " . print_r($data, true));
    
    // Validasi JSON decode
    if (json_last_error() !== JSON_ERROR_NONE) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Invalid JSON: ' . json_last_error_msg()
        ]);
        exit;
    }
    
    // Ambil data dari JSON body
    $user_id = isset($data['user_id']) ? (int)$data['user_id'] : null;
    $jadwal_id = isset($data['jadwal_id']) ? (int)$data['jadwal_id'] : null;
    $jumlah_tiket = isset($data['jumlah_tiket']) ? (int)$data['jumlah_tiket'] : null;
    $penumpang = isset($data['penumpang']) ? $data['penumpang'] : null;
    
    error_log("Parsed values:");
    error_log("- user_id: " . var_export($user_id, true));
    error_log("- jadwal_id: " . var_export($jadwal_id, true));
    error_log("- jumlah_tiket: " . var_export($jumlah_tiket, true));
    error_log("- penumpang: " . print_r($penumpang, true));
    
    // Validasi input
    if (!$user_id) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'ID user harus diisi',
            'debug' => [
                'received_user_id' => $data['user_id'] ?? 'not set'
            ]
        ]);
        exit;
    }
    
    if (!$jadwal_id) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'ID jadwal harus diisi',
            'debug' => [
                'received_jadwal_id' => $data['jadwal_id'] ?? 'not set',
                'all_data' => $data
            ]
        ]);
        exit;
    }
    
    if (!$jumlah_tiket || $jumlah_tiket < 1) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Jumlah tiket tidak valid'
        ]);
        exit;
    }
    
    if (!$penumpang || !is_array($penumpang) || count($penumpang) === 0) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Data penumpang harus diisi'
        ]);
        exit;
    }
    
    // Validasi jumlah penumpang sesuai jumlah tiket
    if (count($penumpang) !== $jumlah_tiket) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Jumlah data penumpang harus sesuai dengan jumlah tiket'
        ]);
        exit;
    }
    
    // Create pesanan - FIXED: passing individual parameters
    $result = createPesanan($user_id, $jadwal_id, $jumlah_tiket, $penumpang);
    
    if ($result['success']) {
        http_response_code(201);
        echo json_encode([
            'success' => true,
            'message' => $result['message'],
            'data' => $result['data']
        ], JSON_PRETTY_PRINT);
    } else {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => $result['message']
        ]);
    }
    
} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan database',
        'error' => $e->getMessage()
    ]);
} catch (Exception $e) {
    error_log("General error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan',
        'error' => $e->getMessage()
    ]);
}
?>