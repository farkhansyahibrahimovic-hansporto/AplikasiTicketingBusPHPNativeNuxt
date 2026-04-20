<?php
/**
 * Tiket Print API
 * Path: backend-php/public/api/tiket/print.php
 * Endpoint untuk mendapatkan data tiket untuk dicetak
 */

// CORS Headers - HARUS DI PALING ATAS SEBELUM CODE APAPUN
header('Access-Control-Allow-Origin: http://localhost:3000');
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With, X-Session-ID');
header('Content-Type: application/json; charset=utf-8');

// Handle preflight request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Error handling
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// Start output buffering
ob_start();

try {
    // Fix path - naik 3 level dari /public/api/tiket/ ke /backend/
    $base_path = dirname(dirname(dirname(__DIR__)));
    $db_path = $base_path . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'database.php';
    $tiket_path = $base_path . DIRECTORY_SEPARATOR . 'functions' . DIRECTORY_SEPARATOR . 'tiket.php';
    
    if (!file_exists($db_path)) {
        throw new Exception("File database.php tidak ditemukan di: $db_path");
    }
    
    if (!file_exists($tiket_path)) {
        throw new Exception("File tiket.php tidak ditemukan di: $tiket_path");
    }
    
    require_once $db_path;
    require_once $tiket_path;
    
} catch (Exception $e) {
    ob_end_clean();
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Gagal memuat file yang diperlukan',
        'error' => $e->getMessage()
    ]);
    exit();
}

try {
    // Get pesanan_id from query parameter
    if (!isset($_GET['pesanan_id'])) {
        throw new Exception('Pesanan ID tidak ditemukan');
    }
    
    $pesanan_id = (int)$_GET['pesanan_id'];
    
    // Check if database connection exists
    if (!isset($pdo)) {
        throw new Exception('Koneksi database tidak tersedia');
    }
    
    // Get pesanan details with full information
    $stmt = $pdo->prepare("
        SELECT 
            p.*,
            u.nama as nama_pemesan,
            u.email as email_pemesan,
            j.tanggal_berangkat,
            j.jam_berangkat,
            j.harga_tiket,
            b.nama_bus,
            b.nomor_polisi,
            b.kapasitas as jumlah_kursi,
            bk.nama_kelas,
            r.kota_asal,
            r.kota_tujuan,
            r.jarak_km,
            r.harga_dasar
        FROM pesanan p
        JOIN users u ON p.user_id = u.id
        JOIN jadwal j ON p.jadwal_id = j.id
        JOIN bus b ON j.bus_id = b.id
        JOIN bus_kelas bk ON b.kelas_id = bk.id
        JOIN rute r ON j.rute_id = r.id
        WHERE p.id = ?
    ");
    
    if (!$stmt->execute([$pesanan_id])) {
        throw new Exception('Gagal mengeksekusi query: ' . implode(', ', $stmt->errorInfo()));
    }
    
    $pesanan = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$pesanan) {
        throw new Exception('Pesanan tidak ditemukan dengan ID: ' . $pesanan_id);
    }
    
    // Check if pesanan is approved
    if ($pesanan['status'] !== 'approved') {
        throw new Exception('Pesanan belum disetujui. Tiket hanya dapat dicetak setelah pesanan disetujui.');
    }
    
    // Get tiket list
    if (!function_exists('getTiketByPesananId')) {
        throw new Exception('Fungsi getTiketByPesananId tidak ditemukan');
    }
    
    $tiketList = getTiketByPesananId($pesanan_id);
    
    if (empty($tiketList)) {
        throw new Exception('Tiket tidak ditemukan untuk pesanan ini');
    }
    
    // Format tiket list
    $formattedTiket = array_map(function($tiket) {
        $statusBadge = [
            'aktif' => ['text' => 'Aktif', 'color' => 'green'],
            'digunakan' => ['text' => 'Terpakai', 'color' => 'blue'],
            'batal' => ['text' => 'Dibatalkan', 'color' => 'red']
        ];
        
        return [
            'id' => (int)$tiket['id'],
            'kode_tiket' => $tiket['kode_tiket'],
            'nama_penumpang' => $tiket['nama_penumpang'],
            'nomor_kursi' => $tiket['nomor_kursi'],
            'status' => $tiket['status'],
            'status_badge' => $statusBadge[$tiket['status']] ?? ['text' => 'Unknown', 'color' => 'gray']
        ];
    }, $tiketList);
    
    // Format response
    $response = [
        'pesanan' => [
            'id' => (int)$pesanan['id'],
            'tanggal_pesan' => $pesanan['created_at'],
            'tanggal_pesan_formatted' => date('d F Y H:i', strtotime($pesanan['created_at'])),
            'jumlah_tiket' => (int)$pesanan['jumlah_tiket'],
            'total_harga' => (float)$pesanan['total_harga'],
            'total_harga_formatted' => 'Rp ' . number_format($pesanan['total_harga'], 0, ',', '.'),
            'status' => $pesanan['status']
        ],
        'pemesan' => [
            'nama' => $pesanan['nama_pemesan'],
            'email' => $pesanan['email_pemesan']
        ],
        'jadwal' => [
            'tanggal_berangkat' => $pesanan['tanggal_berangkat'],
            'tanggal_formatted' => date('d F Y', strtotime($pesanan['tanggal_berangkat'])),
            'hari' => date('l', strtotime($pesanan['tanggal_berangkat'])),
            'hari_indonesia' => [
                'Monday' => 'Senin',
                'Tuesday' => 'Selasa',
                'Wednesday' => 'Rabu',
                'Thursday' => 'Kamis',
                'Friday' => 'Jumat',
                'Saturday' => 'Sabtu',
                'Sunday' => 'Minggu'
            ][date('l', strtotime($pesanan['tanggal_berangkat']))],
            'jam_berangkat' => $pesanan['jam_berangkat'],
            'jam_formatted' => date('H:i', strtotime($pesanan['jam_berangkat'])) . ' WIB',
            'harga_tiket' => (float)$pesanan['harga_tiket'],
            'harga_formatted' => 'Rp ' . number_format($pesanan['harga_tiket'], 0, ',', '.')
        ],
        'bus' => [
            'nama' => $pesanan['nama_bus'],
            'nomor_polisi' => $pesanan['nomor_polisi'],
            'kelas' => $pesanan['nama_kelas'],
            'fasilitas' => [],
            'jumlah_kursi' => (int)$pesanan['jumlah_kursi']
        ],
        'rute' => [
            'kota_asal' => $pesanan['kota_asal'],
            'kota_tujuan' => $pesanan['kota_tujuan'],
            'durasi' => '-',
            'jarak' => (int)$pesanan['jarak_km']
        ],
        'tiket' => $formattedTiket
    ];
    
    // Clear buffered output
    ob_end_clean();
    
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Data tiket berhasil dimuat',
        'data' => $response
    ], JSON_PRETTY_PRINT);
    
} catch (PDOException $e) {
    ob_end_clean();
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan database',
        'error' => $e->getMessage(),
        'debug' => [
            'code' => $e->getCode(),
            'file' => $e->getFile(),
            'line' => $e->getLine()
        ]
    ], JSON_PRETTY_PRINT);
} catch (Exception $e) {
    ob_end_clean();
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
        'debug' => [
            'file' => $e->getFile(),
            'line' => $e->getLine()
        ]
    ], JSON_PRETTY_PRINT);
}
?>