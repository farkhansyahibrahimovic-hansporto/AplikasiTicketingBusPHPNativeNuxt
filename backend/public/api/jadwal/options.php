<?php
/**
 * REST API - Get Dropdown Options
 * Endpoint: GET /api/jadwal/options.php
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
    
    // Get buses with harga_tambahan - Query langsung untuk memastikan data lengkap
    $bus_sql = "
        SELECT 
            b.id,
            b.nama_bus,
            b.nomor_polisi,
            b.kapasitas,
            b.kelas_id,
            bk.nama_kelas,
            bk.harga_tambahan
        FROM bus b
        LEFT JOIN bus_kelas bk ON b.kelas_id = bk.id
        ORDER BY b.nama_bus ASC
    ";
    
    $bus_stmt = $pdo->prepare($bus_sql);
    $bus_stmt->execute();
    $buses = $bus_stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $formatted_buses = [];
    foreach ($buses as $bus) {
        $formatted_buses[] = [
            'id' => (int)$bus['id'],
            'nama_bus' => $bus['nama_bus'],
            'nomor_polisi' => $bus['nomor_polisi'],
            'kapasitas' => (int)$bus['kapasitas'],
            'kelas_id' => (int)$bus['kelas_id'],
            'nama_kelas' => $bus['nama_kelas'] ?? 'Tidak ada kelas',
            'harga_tambahan' => (float)($bus['harga_tambahan'] ?? 0),
            'label' => $bus['nama_bus'] . ' - ' . $bus['nomor_polisi'] . ' (' . ($bus['nama_kelas'] ?? 'Tidak ada kelas') . ')'
        ];
    }
    
    // Get rutes
    $rute_sql = "
        SELECT 
            id,
            kota_asal,
            kota_tujuan,
            jarak_km,
            harga_dasar
        FROM rute
        ORDER BY kota_asal ASC, kota_tujuan ASC
    ";
    
    $rute_stmt = $pdo->prepare($rute_sql);
    $rute_stmt->execute();
    $rutes = $rute_stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $formatted_rutes = [];
    foreach ($rutes as $rute) {
        $formatted_rutes[] = [
            'id' => (int)$rute['id'],
            'kota_asal' => $rute['kota_asal'],
            'kota_tujuan' => $rute['kota_tujuan'],
            'jarak_km' => (int)$rute['jarak_km'],
            'harga_dasar' => (float)$rute['harga_dasar'],
            'label' => $rute['kota_asal'] . ' → ' . $rute['kota_tujuan'] . ' (' . $rute['jarak_km'] . ' km)'
        ];
    }
    
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Data berhasil diambil',
        'data' => [
            'buses' => $formatted_buses,
            'rutes' => $formatted_rutes
        ]
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan database',
        'error' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan',
        'error' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
?>