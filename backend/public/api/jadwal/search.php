<?php
/**
 * REST API - Search Jadwal for End User
 * Endpoint: GET /api/jadwal/search.php
 * Purpose: Search available bus schedules with filters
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

try {
    require_once __DIR__ . '/../../../config/database.php';
    require_once __DIR__ . '/../../../functions/jadwal.php';
    require_once __DIR__ . '/../../../functions/pesanan.php';
    
    // Get query parameters
    $kota_asal = $_GET['kota_asal'] ?? '';
    $kota_tujuan = $_GET['kota_tujuan'] ?? '';
    $tanggal = $_GET['tanggal'] ?? '';
    $sort_by = $_GET['sort_by'] ?? 'j.tanggal_berangkat';
    $sort_order = strtoupper($_GET['sort_order'] ?? 'ASC');
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 50;
    $offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
    
    // Build custom query for search
    $sql = "
        SELECT 
            j.id,
            j.bus_id,
            j.rute_id,
            j.tanggal_berangkat,
            j.jam_berangkat,
            j.harga_tiket,
            b.nama_bus,
            b.nomor_polisi,
            b.kapasitas,
            bk.nama_kelas,
            bk.harga_tambahan,
            r.kota_asal,
            r.kota_tujuan,
            r.jarak_km,
            r.harga_dasar
        FROM jadwal j
        JOIN bus b ON j.bus_id = b.id
        JOIN bus_kelas bk ON b.kelas_id = bk.id
        JOIN rute r ON j.rute_id = r.id
        WHERE 1=1
    ";
    
    $params = [];
    
    // Filter by kota asal
    if (!empty($kota_asal)) {
        $sql .= " AND LOWER(r.kota_asal) LIKE LOWER(?)";
        $params[] = "%$kota_asal%";
    }
    
    // Filter by kota tujuan
    if (!empty($kota_tujuan)) {
        $sql .= " AND LOWER(r.kota_tujuan) LIKE LOWER(?)";
        $params[] = "%$kota_tujuan%";
    }
    
    // Filter by tanggal (only show today or future dates)
    if (!empty($tanggal)) {
        $sql .= " AND j.tanggal_berangkat = ?";
        $params[] = $tanggal;
    } else {
        // Default: show only future schedules
        $sql .= " AND j.tanggal_berangkat >= CURRENT_DATE";
    }
    
    $sql .= " ORDER BY $sort_by $sort_order LIMIT ? OFFSET ?";
    $params[] = $limit;
    $params[] = $offset;
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $jadwal_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Enhance data with seat availability
    $formatted_data = [];
    foreach ($jadwal_list as $row) {
        $seat_info = checkSeatAvailability($row['id'], 1);
        
        $formatted_data[] = [
            'id' => (int)$row['id'],
            'bus_id' => (int)$row['bus_id'],
            'rute_id' => (int)$row['rute_id'],
            'tanggal_berangkat' => $row['tanggal_berangkat'],
            'tanggal_berangkat_formatted' => formatTanggalIndo($row['tanggal_berangkat']),
            'jam_berangkat' => $row['jam_berangkat'],
            'jam_berangkat_formatted' => formatJam($row['jam_berangkat']),
            'harga_tiket' => (float)$row['harga_tiket'],
            'harga_tiket_formatted' => formatRupiahJadwal($row['harga_tiket']),
            'bus' => [
                'nama' => $row['nama_bus'],
                'nomor_polisi' => $row['nomor_polisi'],
                'kapasitas' => (int)$row['kapasitas'],
                'kelas' => $row['nama_kelas']
            ],
            'rute' => [
                'kota_asal' => $row['kota_asal'],
                'kota_tujuan' => $row['kota_tujuan'],
                'jarak_km' => (int)$row['jarak_km'],
                'estimasi_waktu' => calculateEstimatedTime($row['jarak_km'])
            ],
            'ketersediaan' => [
                'tersedia' => $seat_info['available'],
                'kursi_tersisa' => $seat_info['available_seats'],
                'kapasitas' => $seat_info['capacity'],
                'terpesan' => $seat_info['booked']
            ]
        ];
    }
    
    // Count total for pagination
    $countSql = "
        SELECT COUNT(*) as total 
        FROM jadwal j
        JOIN rute r ON j.rute_id = r.id
        WHERE 1=1
    ";
    
    $countParams = [];
    
    if (!empty($kota_asal)) {
        $countSql .= " AND LOWER(r.kota_asal) LIKE LOWER(?)";
        $countParams[] = "%$kota_asal%";
    }
    
    if (!empty($kota_tujuan)) {
        $countSql .= " AND LOWER(r.kota_tujuan) LIKE LOWER(?)";
        $countParams[] = "%$kota_tujuan%";
    }
    
    if (!empty($tanggal)) {
        $countSql .= " AND j.tanggal_berangkat = ?";
        $countParams[] = $tanggal;
    } else {
        $countSql .= " AND j.tanggal_berangkat >= CURRENT_DATE";
    }
    
    $countStmt = $pdo->prepare($countSql);
    $countStmt->execute($countParams);
    $total = (int)$countStmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Data jadwal berhasil diambil',
        'data' => $formatted_data,
        'meta' => [
            'total' => $total,
            'count' => count($formatted_data),
            'limit' => $limit,
            'offset' => $offset
        ]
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