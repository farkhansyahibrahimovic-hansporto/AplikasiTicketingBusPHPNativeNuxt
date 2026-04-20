<?php
/**
 * REST API - Verify Payment
 * Path: backend/public/api/pembayaran/verify.php
 * Endpoint: POST /api/pembayaran/verify.php
 */

// ✅ CRITICAL: Start output buffering
ob_start();

// ✅ Error handling
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', 'C:/laragon/tmp/php_errors.log');

// ✅ Helper function
function sendJSON($data, $code = 200) {
    ob_clean();
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    ob_end_flush();
    exit;
}

// ✅ CORS Headers
header('Access-Control-Allow-Origin: http://localhost:3000');
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With, X-Session-ID');

// Handle preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Only allow POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendJSON([
        'success' => false,
        'message' => 'Method not allowed. Use POST.'
    ], 405);
}

try {
    // ✅ Load dependencies
    $config_path = realpath(__DIR__ . '/../../../config/database.php');
    $pembayaran_func = realpath(__DIR__ . '/../../../functions/pembayaran.php');
    
    // Check files exist
    if (!$config_path || !file_exists($config_path)) {
        error_log("[PEMBAYARAN_VERIFY] Config not found");
        sendJSON([
            'success' => false,
            'message' => 'Konfigurasi database tidak ditemukan'
        ], 500);
    }
    
    if (!$pembayaran_func || !file_exists($pembayaran_func)) {
        error_log("[PEMBAYARAN_VERIFY] pembayaran.php not found");
        sendJSON([
            'success' => false,
            'message' => 'File pembayaran.php tidak ditemukan'
        ], 500);
    }
    
    // Require files
    require_once $config_path;
    require_once $pembayaran_func;
    
    // Check PDO
    if (!isset($pdo) || !($pdo instanceof PDO)) {
        error_log("[PEMBAYARAN_VERIFY] PDO not available");
        sendJSON([
            'success' => false,
            'message' => 'Koneksi database gagal'
        ], 500);
    }
    
    // ✅ Get JSON input with error handling
    $raw_input = file_get_contents('php://input');
    
    if (empty($raw_input)) {
        error_log("[PEMBAYARAN_VERIFY] Empty input");
        sendJSON([
            'success' => false,
            'message' => 'Request body kosong'
        ], 400);
    }
    
    $input = json_decode($raw_input, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        error_log("[PEMBAYARAN_VERIFY] JSON decode error: " . json_last_error_msg());
        sendJSON([
            'success' => false,
            'message' => 'Invalid JSON: ' . json_last_error_msg()
        ], 400);
    }
    
    // ✅ Validate input
    if (!isset($input['pembayaran_id']) || !isset($input['status'])) {
        error_log("[PEMBAYARAN_VERIFY] Missing required fields");
        sendJSON([
            'success' => false,
            'message' => 'pembayaran_id dan status harus diisi'
        ], 400);
    }
    
    $pembayaran_id = (int)$input['pembayaran_id'];
    $status = $input['status'];
    
    // Validate status
    $allowed_status = ['valid', 'tidak_valid'];
    if (!in_array($status, $allowed_status)) {
        error_log("[PEMBAYARAN_VERIFY] Invalid status: $status");
        sendJSON([
            'success' => false,
            'message' => 'Status harus "valid" atau "tidak_valid"'
        ], 400);
    }
    
    // ✅ Check functions exist
    if (!function_exists('getPembayaranById')) {
        error_log("[PEMBAYARAN_VERIFY] Function getPembayaranById not found");
        sendJSON([
            'success' => false,
            'message' => 'Function getPembayaranById tidak ditemukan'
        ], 500);
    }
    
    if (!function_exists('updatePembayaranStatus')) {
        error_log("[PEMBAYARAN_VERIFY] Function updatePembayaranStatus not found");
        sendJSON([
            'success' => false,
            'message' => 'Function updatePembayaranStatus tidak ditemukan'
        ], 500);
    }
    
    // ✅ Check if pembayaran exists
    $pembayaran = getPembayaranById($pembayaran_id);
    
    if (!$pembayaran) {
        error_log("[PEMBAYARAN_VERIFY] Pembayaran not found: ID $pembayaran_id");
        sendJSON([
            'success' => false,
            'message' => 'Pembayaran tidak ditemukan'
        ], 404);
    }
    
    // Check if status is still 'menunggu'
    if ($pembayaran['status'] !== 'menunggu') {
        error_log("[PEMBAYARAN_VERIFY] Pembayaran already verified: ID $pembayaran_id, Status: " . $pembayaran['status']);
        sendJSON([
            'success' => false,
            'message' => 'Pembayaran sudah diverifikasi sebelumnya. Status saat ini: ' . $pembayaran['status']
        ], 400);
    }
    
    // ✅ Update status
    $result = updatePembayaranStatus($pembayaran_id, $status);
    
    if (!$result) {
        error_log("[PEMBAYARAN_VERIFY] Failed to update status: ID $pembayaran_id");
        sendJSON([
            'success' => false,
            'message' => 'Gagal memverifikasi pembayaran'
        ], 500);
    }
    
    $message = $status === 'valid' ? 'Pembayaran berhasil disetujui' : 'Pembayaran ditolak';
    $pesanan_status = $status === 'valid' ? 'approved' : 'rejected';
    
    error_log("[PEMBAYARAN_VERIFY] Success: ID $pembayaran_id, Status: $status");
    
    // ✅ Send response
    sendJSON([
        'success' => true,
        'message' => $message,
        'data' => [
            'pembayaran_id' => $pembayaran_id,
            'status_pembayaran' => $status,
            'status_pesanan' => $pesanan_status
        ]
    ], 200);
    
} catch (PDOException $e) {
    error_log("[PEMBAYARAN_VERIFY] PDO Exception: " . $e->getMessage());
    sendJSON([
        'success' => false,
        'message' => 'Terjadi kesalahan database',
        'error' => $e->getMessage()
    ], 500);
    
} catch (Exception $e) {
    error_log("[PEMBAYARAN_VERIFY] Exception: " . $e->getMessage());
    sendJSON([
        'success' => false,
        'message' => 'Terjadi kesalahan',
        'error' => $e->getMessage()
    ], 500);
}
?>