<?php
/**
 * REST API - Get Pesanan Detail with Pembayaran & Tiket (FIXED)
 * Path: backend/public/api/pesanan/detail.php
 * Endpoint: GET /api/pesanan/detail.php?id=X
 * 
 * PERBAIKAN: Menggunakan bukti_pembayaran (BUKAN bukti_transfer)
 */

// ✅ CRITICAL: Start output buffering to catch any unwanted output
ob_start();

// ✅ Error handling
error_reporting(E_ALL);
ini_set('display_errors', 0); // Don't show to user
ini_set('log_errors', 1);
ini_set('error_log', 'C:/laragon/tmp/php_errors.log');

// ✅ Helper function for clean JSON response
function sendJSON($data, $code = 200) {
    ob_clean(); // Clear any previous output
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
    // ✅ Load dependencies with proper error handling
    $config_path = realpath(__DIR__ . '/../../../config/database.php');
    $pesanan_func = realpath(__DIR__ . '/../../../functions/pesanan.php');
    $jadwal_func = realpath(__DIR__ . '/../../../functions/jadwal.php');
    
    // Check if files exist
    if (!$config_path || !file_exists($config_path)) {
        error_log("[API] Config not found: Expected at " . __DIR__ . '/../../../config/database.php');
        sendJSON([
            'success' => false,
            'message' => 'Konfigurasi database tidak ditemukan'
        ], 500);
    }
    
    if (!$pesanan_func || !file_exists($pesanan_func)) {
        error_log("[API] pesanan.php not found: Expected at " . __DIR__ . '/../../../functions/pesanan.php');
        sendJSON([
            'success' => false,
            'message' => 'File pesanan.php tidak ditemukan'
        ], 500);
    }
    
    if (!$jadwal_func || !file_exists($jadwal_func)) {
        error_log("[API] jadwal.php not found: Expected at " . __DIR__ . '/../../../functions/jadwal.php');
        sendJSON([
            'success' => false,
            'message' => 'File jadwal.php tidak ditemukan'
        ], 500);
    }
    
    // ✅ Require files
    require_once $config_path;
    require_once $pesanan_func;
    require_once $jadwal_func;
    
    // ✅ Check PDO
    if (!isset($pdo) || !($pdo instanceof PDO)) {
        error_log("[API] PDO not available after loading config");
        sendJSON([
            'success' => false,
            'message' => 'Koneksi database gagal'
        ], 500);
    }
    
    // ✅ Get and validate ID
    $id = $_GET['id'] ?? null;
    
    if (!$id) {
        sendJSON([
            'success' => false,
            'message' => 'ID pesanan harus diisi'
        ], 400);
    }
    
    // ✅ Check if function exists
    if (!function_exists('getPesananById')) {
        error_log("[API] Function getPesananById not found");
        sendJSON([
            'success' => false,
            'message' => 'Function getPesananById tidak ditemukan'
        ], 500);
    }
    
    // ✅ Get pesanan
    $pesanan = getPesananById($id);
    
    if (!$pesanan) {
        sendJSON([
            'success' => false,
            'message' => 'Pesanan tidak ditemukan'
        ], 404);
    }
    
    // ✅ PERBAIKAN: Get pembayaran data dengan field bukti_pembayaran yang BENAR
    $pembayaran_data = [];
    try {
        $pembayaran_sql = "
            SELECT 
                id,
                pesanan_id,
                bukti_pembayaran,
                metode_pembayaran,
                jumlah,
                status,
                catatan,
                created_at,
                updated_at
            FROM pembayaran 
            WHERE pesanan_id = :pesanan_id 
            ORDER BY created_at DESC
        ";
        $pembayaran_stmt = $pdo->prepare($pembayaran_sql);
        $pembayaran_stmt->execute(['pesanan_id' => $id]);
        $pembayaran_data = $pembayaran_stmt->fetchAll(PDO::FETCH_ASSOC);
        
        error_log("[API] Found " . count($pembayaran_data) . " pembayaran records");
        
        // ✅ Debug: Log isi pembayaran
        if (count($pembayaran_data) > 0) {
            error_log("[API] First pembayaran: " . json_encode($pembayaran_data[0]));
        }
        
    } catch (PDOException $e) {
        error_log("[API] Error fetching pembayaran: " . $e->getMessage());
        // Continue even if pembayaran fetch fails
    }
    
    // ✅ Get tiket data
    $tiket_data = [];
    try {
        $tiket_sql = "
            SELECT 
                id,
                pesanan_id,
                kode_tiket,
                nama_penumpang,
                nomor_kursi,
                status,
                created_at
            FROM tiket 
            WHERE pesanan_id = :pesanan_id 
            ORDER BY id ASC
        ";
        $tiket_stmt = $pdo->prepare($tiket_sql);
        $tiket_stmt->execute(['pesanan_id' => $id]);
        $tiket_data = $tiket_stmt->fetchAll(PDO::FETCH_ASSOC);
        
        error_log("[API] Found " . count($tiket_data) . " tiket records");
        
    } catch (PDOException $e) {
        error_log("[API] Error fetching tiket: " . $e->getMessage());
        // Continue even if tiket fetch fails
    }
    
    // ✅ Check required functions
    $required_functions = ['formatRupiahPesanan', 'formatTanggalIndo', 'formatJam'];
    foreach ($required_functions as $func) {
        if (!function_exists($func)) {
            error_log("[API] Function $func not found");
            sendJSON([
                'success' => false,
                'message' => "Function $func tidak ditemukan"
            ], 500);
        }
    }
    
    // ✅ Tentukan status_pembayaran dari data pembayaran terbaru
    $status_pembayaran = null;
    if (count($pembayaran_data) > 0) {
        $status_pembayaran = $pembayaran_data[0]['status'];
        error_log("[API] Latest pembayaran status: " . $status_pembayaran);
    }
    
    // ✅ Format response safely
    $response_data = [
        'id' => (int)$pesanan['id'],
        'user_id' => (int)$pesanan['user_id'],
        'jadwal_id' => (int)$pesanan['jadwal_id'],
        'jumlah_tiket' => (int)$pesanan['jumlah_tiket'],
        'total_harga' => (float)$pesanan['total_harga'],
        'total_harga_formatted' => formatRupiahPesanan($pesanan['total_harga']),
        'status' => $pesanan['status'],
        'status_pembayaran' => $status_pembayaran, // ✅ Dari pembayaran terbaru
        'created_at' => $pesanan['created_at'],
        'created_at_formatted' => date('d M Y H:i', strtotime($pesanan['created_at'])),
        'updated_at' => $pesanan['updated_at'] ?? null,
        'pemesan' => [
            'nama' => $pesanan['nama_pemesan'] ?? 'N/A',
            'email' => $pesanan['email_pemesan'] ?? 'N/A'
        ],
        'jadwal' => [
            'tanggal_berangkat' => $pesanan['tanggal_berangkat'] ?? null,
            'tanggal_formatted' => isset($pesanan['tanggal_berangkat']) ? formatTanggalIndo($pesanan['tanggal_berangkat']) : 'N/A',
            'jam_berangkat' => $pesanan['jam_berangkat'] ?? null,
            'jam_formatted' => isset($pesanan['jam_berangkat']) ? formatJam($pesanan['jam_berangkat']) : 'N/A',
            'harga_tiket' => (float)($pesanan['harga_tiket'] ?? 0),
            'harga_tiket_formatted' => formatRupiahPesanan($pesanan['harga_tiket'] ?? 0)
        ],
        'bus' => [
            'nama' => $pesanan['nama_bus'] ?? 'N/A',
            'nomor_polisi' => $pesanan['nomor_polisi'] ?? 'N/A',
            'kapasitas' => (int)($pesanan['kapasitas'] ?? 0),
            'kelas' => $pesanan['nama_kelas'] ?? 'N/A'
        ],
        'rute' => [
            'kota_asal' => $pesanan['kota_asal'] ?? 'N/A',
            'kota_tujuan' => $pesanan['kota_tujuan'] ?? 'N/A',
            'jarak_km' => (int)($pesanan['jarak_km'] ?? 0),
            'estimasi_waktu' => $pesanan['estimasi_waktu'] ?? 'N/A'
        ],
        'tiket' => $tiket_data,
        'pembayaran' => $pembayaran_data // ✅ Array dengan field bukti_pembayaran
    ];
    
    // ✅ Send response
    sendJSON([
        'success' => true,
        'message' => 'Detail pesanan berhasil diambil',
        'data' => $response_data,
        'debug' => [
            'pembayaran_count' => count($pembayaran_data),
            'tiket_count' => count($tiket_data),
            'latest_pembayaran_status' => $status_pembayaran
        ]
    ], 200);
    
} catch (PDOException $e) {
    error_log("[API] PDO Exception: " . $e->getMessage());
    sendJSON([
        'success' => false,
        'message' => 'Terjadi kesalahan database',
        'error' => $e->getMessage()
    ], 500);
    
} catch (Exception $e) {
    error_log("[API] Exception: " . $e->getMessage());
    sendJSON([
        'success' => false,
        'message' => 'Terjadi kesalahan',
        'error' => $e->getMessage()
    ], 500);
}
?>