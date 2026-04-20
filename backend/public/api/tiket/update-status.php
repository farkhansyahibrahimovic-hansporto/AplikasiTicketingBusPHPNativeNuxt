<?php
/**
 * Tiket Update Status API
 * Path: backend-php/public/api/tiket/update-status.php
 * Endpoint untuk update status tiket
 */

// CORS Headers - HARUS DI PALING ATAS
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

// Enable error logging
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

try {
    // Fix path - naik 3 level
    $base_path = dirname(dirname(dirname(__DIR__)));
    require_once $base_path . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'database.php';
    require_once $base_path . DIRECTORY_SEPARATOR . 'functions' . DIRECTORY_SEPARATOR . 'tiket.php';

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode([
            'success' => false,
            'message' => 'Method tidak diizinkan'
        ]);
        exit();
    }

    // Get raw input for debugging
    $raw_input = file_get_contents('php://input');
    error_log("Raw input: " . $raw_input);
    
    $input = json_decode($raw_input, true);
    
    // Log decoded input
    error_log("Decoded input: " . print_r($input, true));
    
    // Check JSON decode error
    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception('Invalid JSON: ' . json_last_error_msg());
    }
    
    // Validate input
    if (!isset($input['tiket_id'])) {
        throw new Exception('Field tiket_id tidak ditemukan');
    }
    
    if (!isset($input['status'])) {
        throw new Exception('Field status tidak ditemukan');
    }
    
    $tiket_id = (int)$input['tiket_id'];
    $status = trim($input['status']);
    
    error_log("Processing tiket_id: $tiket_id, status: $status");
    
    // Validate tiket_id
    if ($tiket_id <= 0) {
        throw new Exception('ID tiket tidak valid');
    }
    
    // Validate status
    $allowed_status = ['aktif', 'digunakan', 'batal'];
    if (!in_array($status, $allowed_status)) {
        throw new Exception('Status tidak valid. Gunakan: aktif, digunakan, atau batal');
    }
    
    // Get tiket details first
    $stmt = $pdo->prepare("
        SELECT 
            t.*,
            p.status as status_pesanan,
            p.user_id
        FROM tiket t
        JOIN pesanan p ON t.pesanan_id = p.id
        WHERE t.id = ?
    ");
    $stmt->execute([$tiket_id]);
    $tiket = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$tiket) {
        throw new Exception('Tiket dengan ID ' . $tiket_id . ' tidak ditemukan');
    }
    
    error_log("Tiket found: " . print_r($tiket, true));
    
    // Check if pesanan is approved
    if ($tiket['status_pesanan'] !== 'approved') {
        throw new Exception('Tidak dapat mengubah status tiket. Pesanan belum disetujui (Status: ' . $tiket['status_pesanan'] . ')');
    }
    
    // Check if status is already the same
    if ($tiket['status'] === $status) {
        throw new Exception('Tiket sudah dalam status ' . $status);
    }
    
    // Additional validation based on current status
    if ($tiket['status'] === 'digunakan') {
        throw new Exception('Tidak dapat mengubah status tiket yang sudah digunakan');
    }
    
    if ($tiket['status'] === 'batal') {
        throw new Exception('Tidak dapat mengubah status tiket yang sudah dibatalkan');
    }
    
    // Update status
    $result = updateTiketStatus($tiket_id, $status);
    
    if ($result) {
        error_log("Status updated successfully");
        
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Status tiket berhasil diubah',
            'data' => [
                'tiket_id' => $tiket_id,
                'kode_tiket' => $tiket['kode_tiket'],
                'old_status' => $tiket['status'],
                'new_status' => $status
            ]
        ], JSON_PRETTY_PRINT);
    } else {
        throw new Exception('Gagal mengubah status tiket. Database tidak terupdate.');
    }
    
} catch (PDOException $e) {
    error_log("PDO Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan database',
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString()
    ], JSON_PRETTY_PRINT);
} catch (Exception $e) {
    error_log("Exception: " . $e->getMessage());
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
        'received_data' => isset($input) ? $input : null
    ], JSON_PRETTY_PRINT);
}
?>