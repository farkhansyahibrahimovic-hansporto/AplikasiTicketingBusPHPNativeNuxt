<?php
/**
 * REST API - Get Pembayaran List
 * Path: backend/public/api/pembayaran/list.php
 * Endpoint: GET /api/pembayaran/list.php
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
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With, X-Session-ID');

// Handle preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

try {
    // ✅ Load dependencies
    $config_path = realpath(__DIR__ . '/../../../config/database.php');
    $pembayaran_func = realpath(__DIR__ . '/../../../functions/pembayaran.php');
    $pesanan_func = realpath(__DIR__ . '/../../../functions/pesanan.php');
    
    // Check files exist
    if (!$config_path || !file_exists($config_path)) {
        error_log("[PEMBAYARAN_LIST] Config not found");
        sendJSON([
            'success' => false,
            'message' => 'Konfigurasi database tidak ditemukan'
        ], 500);
    }
    
    if (!$pembayaran_func || !file_exists($pembayaran_func)) {
        error_log("[PEMBAYARAN_LIST] pembayaran.php not found");
        sendJSON([
            'success' => false,
            'message' => 'File pembayaran.php tidak ditemukan'
        ], 500);
    }
    
    if (!$pesanan_func || !file_exists($pesanan_func)) {
        error_log("[PEMBAYARAN_LIST] pesanan.php not found");
        sendJSON([
            'success' => false,
            'message' => 'File pesanan.php tidak ditemukan'
        ], 500);
    }
    
    // Require files
    require_once $config_path;
    require_once $pembayaran_func;
    require_once $pesanan_func;
    
    // Check PDO
    if (!isset($pdo) || !($pdo instanceof PDO)) {
        error_log("[PEMBAYARAN_LIST] PDO not available");
        sendJSON([
            'success' => false,
            'message' => 'Koneksi database gagal'
        ], 500);
    }
    
    // ✅ Get query parameters with validation
    $status = $_GET['status'] ?? 'menunggu'; // menunggu, valid, tidak_valid, atau 'all'
    $sort_by = $_GET['sort_by'] ?? 'pb.created_at';
    $sort_order = strtoupper($_GET['sort_order'] ?? 'DESC');
    $limit = isset($_GET['limit']) ? max(1, min(100, (int)$_GET['limit'])) : 20;
    $offset = isset($_GET['offset']) ? max(0, (int)$_GET['offset']) : 0;
    $search = $_GET['search'] ?? '';
    
    // Validate sort_order
    if (!in_array($sort_order, ['ASC', 'DESC'])) {
        $sort_order = 'DESC';
    }
    
    // ✅ Check functions exist
    if (!function_exists('getAllPembayaran')) {
        error_log("[PEMBAYARAN_LIST] Function getAllPembayaran not found");
        sendJSON([
            'success' => false,
            'message' => 'Function getAllPembayaran tidak ditemukan'
        ], 500);
    }
    
    if (!function_exists('getTotalPembayaran')) {
        error_log("[PEMBAYARAN_LIST] Function getTotalPembayaran not found");
        sendJSON([
            'success' => false,
            'message' => 'Function getTotalPembayaran tidak ditemukan'
        ], 500);
    }
    
    // ✅ Get data
    $params = [
        'status' => $status,
        'sort_by' => $sort_by,
        'sort_order' => $sort_order,
        'limit' => $limit,
        'offset' => $offset,
        'search' => $search
    ];
    
    $pembayaran_list = getAllPembayaran($params);
    $total = getTotalPembayaran($search, $status);
    
    // ✅ Format response with proper null checks
    $formatted_data = [];
    
    if (is_array($pembayaran_list)) {
        foreach ($pembayaran_list as $row) {
            $formatted_data[] = [
                'id' => (int)$row['id'],
                'pesanan_id' => (int)$row['pesanan_id'],
                'bukti_pembayaran' => $row['bukti_pembayaran'] ?? null,
                'status' => $row['status'] ?? 'menunggu',
                'created_at' => $row['created_at'] ?? null,
                'created_at_formatted' => isset($row['created_at']) ? date('d M Y H:i', strtotime($row['created_at'])) : 'N/A',
                'pesanan' => [
                    'id' => (int)$row['pesanan_id'],
                    'total_harga' => (float)($row['total_harga'] ?? 0),
                    'total_harga_formatted' => function_exists('formatRupiahPesanan') ? formatRupiahPesanan($row['total_harga'] ?? 0) : 'Rp 0',
                    'jumlah_tiket' => (int)($row['jumlah_tiket'] ?? 0),
                    'status' => $row['status_pesanan'] ?? 'pending'
                ],
                'pemesan' => [
                    'nama' => $row['nama_pemesan'] ?? 'N/A',
                    'email' => $row['email_pemesan'] ?? 'N/A'
                ],
                'jadwal' => [
                    'tanggal_berangkat' => $row['tanggal_berangkat'] ?? null,
                    'tanggal_formatted' => (isset($row['tanggal_berangkat']) && function_exists('formatTanggalIndo')) ? formatTanggalIndo($row['tanggal_berangkat']) : 'N/A',
                    'jam_berangkat' => $row['jam_berangkat'] ?? null,
                    'jam_formatted' => (isset($row['jam_berangkat']) && function_exists('formatJam')) ? formatJam($row['jam_berangkat']) : 'N/A'
                ],
                'bus' => [
                    'nama' => $row['nama_bus'] ?? 'N/A'
                ],
                'rute' => [
                    'kota_asal' => $row['kota_asal'] ?? 'N/A',
                    'kota_tujuan' => $row['kota_tujuan'] ?? 'N/A'
                ]
            ];
        }
    }
    
    // ✅ Get statistics with error handling
    $stats = ['menunggu' => 0, 'valid' => 0, 'tidak_valid' => 0];
    if (function_exists('getPembayaranStatistics')) {
        try {
            $stats = getPembayaranStatistics();
        } catch (Exception $e) {
            error_log("[PEMBAYARAN_LIST] Stats error: " . $e->getMessage());
        }
    }
    
    // ✅ Send response
    sendJSON([
        'success' => true,
        'message' => 'Data pembayaran berhasil diambil',
        'data' => $formatted_data,
        'meta' => [
            'total' => (int)$total,
            'count' => count($formatted_data),
            'limit' => $limit,
            'offset' => $offset,
            'status_filter' => $status
        ],
        'statistics' => $stats
    ], 200);
    
} catch (PDOException $e) {
    error_log("[PEMBAYARAN_LIST] PDO Exception: " . $e->getMessage());
    sendJSON([
        'success' => false,
        'message' => 'Terjadi kesalahan database',
        'error' => $e->getMessage()
    ], 500);
    
} catch (Exception $e) {
    error_log("[PEMBAYARAN_LIST] Exception: " . $e->getMessage());
    sendJSON([
        'success' => false,
        'message' => 'Terjadi kesalahan',
        'error' => $e->getMessage()
    ], 500);
}
?>