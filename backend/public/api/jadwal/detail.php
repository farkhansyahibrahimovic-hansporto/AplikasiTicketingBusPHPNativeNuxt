<?php
/**
 * REST API - Get Jadwal Detail
 * Endpoint: GET /api/jadwal/detail.php?id=X
 */

// CORS Headers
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

// Disable error display to prevent HTML errors in JSON response
ini_set('display_errors', 0);
error_reporting(E_ALL);

try {
    require_once __DIR__ . '/../../../config/database.php';
    require_once __DIR__ . '/../../../functions/jadwal.php';
    require_once __DIR__ . '/../../../functions/pesanan.php';
    
    $id = $_GET['id'] ?? null;
    
    if (!$id) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'ID jadwal harus diisi'
        ]);
        exit;
    }
    
    // Get jadwal detail with bus photo
    $sql = "
        SELECT 
            j.*,
            b.nama_bus,
            b.nomor_polisi,
            b.kapasitas,
            b.foto as bus_foto,
            bk.nama_kelas,
            r.kota_asal,
            r.kota_tujuan,
            r.jarak_km
        FROM jadwal j
        JOIN bus b ON j.bus_id = b.id
        JOIN bus_kelas bk ON b.kelas_id = bk.id
        JOIN rute r ON j.rute_id = r.id
        WHERE j.id = ?
    ";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    $jadwal = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$jadwal) {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'Jadwal tidak ditemukan'
        ]);
        exit;
    }
    
    // Get seat availability and booked seats
    $seat_info = checkSeatAvailability($jadwal['id'], 1);
    $booked_seats = getBookedSeats($jadwal['id']);
    
    // Generate full URL for foto if exists
    $foto_url = null;
    $foto_filename = $jadwal['bus_foto'] ?? null;
    
    if (!empty($foto_filename)) {
        $base_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]";
        $foto_url = $base_url . '/bispro1/backend/public/uploads/bus/' . $foto_filename;
    }
    
    // Format response
    $response_data = [
        'id' => (int)$jadwal['id'],
        'bus_id' => (int)$jadwal['bus_id'],
        'rute_id' => (int)$jadwal['rute_id'],
        'tanggal_berangkat' => $jadwal['tanggal_berangkat'],
        'tanggal_berangkat_formatted' => formatTanggalIndo($jadwal['tanggal_berangkat']),
        'jam_berangkat' => $jadwal['jam_berangkat'],
        'jam_berangkat_formatted' => formatJam($jadwal['jam_berangkat']),
        'harga_tiket' => (float)$jadwal['harga_tiket'],
        'harga_tiket_formatted' => formatRupiahJadwal($jadwal['harga_tiket']),
        'created_at' => $jadwal['created_at'],
        'bus' => [
            'id' => (int)$jadwal['bus_id'],
            'nama' => $jadwal['nama_bus'],
            'nomor_polisi' => $jadwal['nomor_polisi'],
            'kapasitas' => (int)$jadwal['kapasitas'],
            'kelas' => $jadwal['nama_kelas'],
            'foto' => $foto_filename,
            'foto_url' => $foto_url
        ],
        'rute' => [
            'id' => (int)$jadwal['rute_id'],
            'kota_asal' => $jadwal['kota_asal'],
            'kota_tujuan' => $jadwal['kota_tujuan'],
            'jarak_km' => (int)$jadwal['jarak_km'],
            'estimasi_waktu' => calculateEstimatedTime($jadwal['jarak_km'])
        ],
        'ketersediaan' => [
            'tersedia' => $seat_info['available'],
            'kursi_tersisa' => $seat_info['available_seats'],
            'kapasitas' => $seat_info['capacity'],
            'terpesan' => $seat_info['booked'],
            'kursi_terpesan' => $booked_seats
        ]
    ];
    
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Detail jadwal berhasil diambil',
        'data' => $response_data
    ], JSON_PRETTY_PRINT);
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan database',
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