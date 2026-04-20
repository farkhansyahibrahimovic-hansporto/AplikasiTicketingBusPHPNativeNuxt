<?php
/**
 * REST API - Get Jadwal by ID
 * Endpoint: GET /api/jadwal/get.php?id={id}
 */

// CORS Headers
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
    require_once __DIR__ . '/../../../functions/jadwal.php';
    
    // Get ID from query parameter
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    
    if ($id <= 0) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'ID tidak valid'
        ]);
        exit();
    }
    
    // Get jadwal
    $jadwal = getJadwalById($id);
    
    if (!$jadwal) {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'Jadwal tidak ditemukan'
        ]);
        exit();
    }
    
    // Format response
    $formatted_data = [
        'id' => (int)$jadwal['id'],
        'bus_id' => (int)$jadwal['bus_id'],
        'rute_id' => (int)$jadwal['rute_id'],
        'tanggal_berangkat' => $jadwal['tanggal_berangkat'],
        'jam_berangkat' => $jadwal['jam_berangkat'],
        'harga_tiket' => (float)$jadwal['harga_tiket'],
        'nama_bus' => $jadwal['nama_bus'],
        'nomor_polisi' => $jadwal['nomor_polisi'],
        'kapasitas' => (int)$jadwal['kapasitas'],
        'nama_kelas' => $jadwal['nama_kelas'],
        'kota_asal' => $jadwal['kota_asal'],
        'kota_tujuan' => $jadwal['kota_tujuan'],
        'jarak_km' => (int)$jadwal['jarak_km'],
        'harga_formatted' => formatRupiahJadwal($jadwal['harga_tiket']),
        'tanggal_formatted' => formatTanggalIndo($jadwal['tanggal_berangkat']),
        'jam_formatted' => formatJam($jadwal['jam_berangkat']),
        'created_at' => $jadwal['created_at']
    ];
    
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Data berhasil diambil',
        'data' => $formatted_data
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