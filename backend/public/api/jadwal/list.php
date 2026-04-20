<?php
/**
 * REST API - Get All Jadwal with Filters
 * Endpoint: GET /api/jadwal/list.php
 */

// CORS Headers
header('Access-Control-Allow-Origin: http://localhost:3000');
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With, X-Session-ID');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

header('Content-Type: application/json');

try {
    require_once __DIR__ . '/../../../config/database.php';
    require_once __DIR__ . '/../../../functions/jadwal.php';
    
    // Get query parameters
    $search = $_GET['search'] ?? '';
    $sort_by = $_GET['sort_by'] ?? 'j.tanggal_berangkat';
    $sort_order = $_GET['sort_order'] ?? 'DESC';
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
    $offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
    
    // Filter parameters
    $tanggal_mulai = $_GET['tanggal_mulai'] ?? '';
    $tanggal_akhir = $_GET['tanggal_akhir'] ?? '';
    $waktu = $_GET['waktu'] ?? '';
    $harga_min = isset($_GET['harga_min']) && $_GET['harga_min'] !== '' ? (float)$_GET['harga_min'] : null;
    $harga_max = isset($_GET['harga_max']) && $_GET['harga_max'] !== '' ? (float)$_GET['harga_max'] : null;
    
    // Validate sort parameters
    $allowed_sort_fields = [
        'j.id', 'j.tanggal_berangkat', 'j.jam_berangkat', 
        'j.harga_tiket', 'b.nama_bus', 'r.kota_asal', 'r.kota_tujuan'
    ];
    $allowed_sort_orders = ['ASC', 'DESC'];
    
    if (!in_array($sort_by, $allowed_sort_fields)) {
        $sort_by = 'j.tanggal_berangkat';
    }
    
    if (!in_array(strtoupper($sort_order), $allowed_sort_orders)) {
        $sort_order = 'DESC';
    }
    
    // Build main query
    $sql = "
        SELECT 
            j.id,
            j.bus_id,
            j.rute_id,
            j.tanggal_berangkat,
            j.jam_berangkat,
            j.harga_tiket,
            j.created_at,
            b.nama_bus,
            b.nomor_polisi,
            b.kapasitas,
            bk.nama_kelas,
            r.kota_asal,
            r.kota_tujuan,
            r.jarak_km,
            CONCAT(FLOOR(r.jarak_km / 60), ' jam ', MOD(r.jarak_km, 60), ' menit') as estimasi_waktu
        FROM jadwal j
        JOIN bus b ON j.bus_id = b.id
        JOIN bus_kelas bk ON b.kelas_id = bk.id
        JOIN rute r ON j.rute_id = r.id
        WHERE 1=1
    ";
    
    $params = [];
    
    // Search filter
    if (!empty($search)) {
        $sql .= " AND (
            b.nama_bus LIKE ? OR 
            r.kota_asal LIKE ? OR 
            r.kota_tujuan LIKE ?
        )";
        $search_param = "%$search%";
        $params[] = $search_param;
        $params[] = $search_param;
        $params[] = $search_param;
    }
    
    // Tanggal filter
    if (!empty($tanggal_mulai)) {
        $sql .= " AND j.tanggal_berangkat >= ?";
        $params[] = $tanggal_mulai;
    }
    
    if (!empty($tanggal_akhir)) {
        $sql .= " AND j.tanggal_berangkat <= ?";
        $params[] = $tanggal_akhir;
    }
    
    // Waktu filter
    if (!empty($waktu)) {
        switch ($waktu) {
            case 'pagi':
                $sql .= " AND j.jam_berangkat >= '00:00:00' AND j.jam_berangkat < '12:00:00'";
                break;
            case 'siang':
                $sql .= " AND j.jam_berangkat >= '12:00:00' AND j.jam_berangkat < '18:00:00'";
                break;
            case 'malam':
                $sql .= " AND j.jam_berangkat >= '18:00:00' AND j.jam_berangkat <= '23:59:59'";
                break;
        }
    }
    
    // Harga filter
    if ($harga_min !== null) {
        $sql .= " AND j.harga_tiket >= ?";
        $params[] = $harga_min;
    }
    
    if ($harga_max !== null) {
        $sql .= " AND j.harga_tiket <= ?";
        $params[] = $harga_max;
    }
    
    $sql .= " ORDER BY $sort_by $sort_order";
    
    if ($limit) {
        $sql .= " LIMIT $limit OFFSET $offset";
    }
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $data = $stmt->fetchAll();
    
    // Get total count with same filters
    $count_sql = "
        SELECT COUNT(*) as total 
        FROM jadwal j
        JOIN bus b ON j.bus_id = b.id
        JOIN rute r ON j.rute_id = r.id
        WHERE 1=1
    ";
    
    $count_params = [];
    
    if (!empty($search)) {
        $count_sql .= " AND (
            b.nama_bus LIKE ? OR 
            r.kota_asal LIKE ? OR 
            r.kota_tujuan LIKE ?
        )";
        $count_params[] = $search_param;
        $count_params[] = $search_param;
        $count_params[] = $search_param;
    }
    
    if (!empty($tanggal_mulai)) {
        $count_sql .= " AND j.tanggal_berangkat >= ?";
        $count_params[] = $tanggal_mulai;
    }
    
    if (!empty($tanggal_akhir)) {
        $count_sql .= " AND j.tanggal_berangkat <= ?";
        $count_params[] = $tanggal_akhir;
    }
    
    if (!empty($waktu)) {
        switch ($waktu) {
            case 'pagi':
                $count_sql .= " AND j.jam_berangkat >= '00:00:00' AND j.jam_berangkat < '12:00:00'";
                break;
            case 'siang':
                $count_sql .= " AND j.jam_berangkat >= '12:00:00' AND j.jam_berangkat < '18:00:00'";
                break;
            case 'malam':
                $count_sql .= " AND j.jam_berangkat >= '18:00:00' AND j.jam_berangkat <= '23:59:59'";
                break;
        }
    }
    
    if ($harga_min !== null) {
        $count_sql .= " AND j.harga_tiket >= ?";
        $count_params[] = $harga_min;
    }
    
    if ($harga_max !== null) {
        $count_sql .= " AND j.harga_tiket <= ?";
        $count_params[] = $harga_max;
    }
    
    $total_stmt = $pdo->prepare($count_sql);
    $total_stmt->execute($count_params);
    $total = $total_stmt->fetch()['total'];
    
    // Get filter statistics with same filters
    $stats_sql = "
        SELECT 
            MIN(j.harga_tiket) as harga_min,
            MAX(j.harga_tiket) as harga_max,
            AVG(j.harga_tiket) as harga_avg,
            COUNT(*) as total_jadwal
        FROM jadwal j
        JOIN bus b ON j.bus_id = b.id
        JOIN rute r ON j.rute_id = r.id
        WHERE 1=1
    ";
    
    $stats_params = [];
    
    if (!empty($search)) {
        $stats_sql .= " AND (
            b.nama_bus LIKE ? OR 
            r.kota_asal LIKE ? OR 
            r.kota_tujuan LIKE ?
        )";
        $stats_params[] = $search_param;
        $stats_params[] = $search_param;
        $stats_params[] = $search_param;
    }
    
    if (!empty($tanggal_mulai)) {
        $stats_sql .= " AND j.tanggal_berangkat >= ?";
        $stats_params[] = $tanggal_mulai;
    }
    
    if (!empty($tanggal_akhir)) {
        $stats_sql .= " AND j.tanggal_berangkat <= ?";
        $stats_params[] = $tanggal_akhir;
    }
    
    if (!empty($waktu)) {
        switch ($waktu) {
            case 'pagi':
                $stats_sql .= " AND j.jam_berangkat >= '00:00:00' AND j.jam_berangkat < '12:00:00'";
                break;
            case 'siang':
                $stats_sql .= " AND j.jam_berangkat >= '12:00:00' AND j.jam_berangkat < '18:00:00'";
                break;
            case 'malam':
                $stats_sql .= " AND j.jam_berangkat >= '18:00:00' AND j.jam_berangkat <= '23:59:59'";
                break;
        }
    }
    
    if ($harga_min !== null) {
        $stats_sql .= " AND j.harga_tiket >= ?";
        $stats_params[] = $harga_min;
    }
    
    if ($harga_max !== null) {
        $stats_sql .= " AND j.harga_tiket <= ?";
        $stats_params[] = $harga_max;
    }
    
    $stats_stmt = $pdo->prepare($stats_sql);
    $stats_stmt->execute($stats_params);
    $filter_statistics = $stats_stmt->fetch();
    
    // Format response
    $formatted_data = [];
    foreach ($data as $row) {
        $formatted_data[] = [
            'id' => (int)$row['id'],
            'bus_id' => (int)$row['bus_id'],
            'rute_id' => (int)$row['rute_id'],
            'tanggal_berangkat' => $row['tanggal_berangkat'],
            'jam_berangkat' => $row['jam_berangkat'],
            'harga_tiket' => (float)$row['harga_tiket'],
            'nama_bus' => $row['nama_bus'],
            'nomor_polisi' => $row['nomor_polisi'],
            'kapasitas' => (int)$row['kapasitas'],
            'nama_kelas' => $row['nama_kelas'],
            'kota_asal' => $row['kota_asal'],
            'kota_tujuan' => $row['kota_tujuan'],
            'jarak_km' => (int)$row['jarak_km'],
            'estimasi_waktu' => $row['estimasi_waktu'],
            'harga_formatted' => formatRupiahJadwal($row['harga_tiket']),
            'tanggal_formatted' => formatTanggalIndo($row['tanggal_berangkat']),
            'jam_formatted' => formatJam($row['jam_berangkat']),
            'created_at' => $row['created_at']
        ];
    }
    
    // Get overall statistics (tidak terpengaruh filter)
    $overall_stats = getJadwalStatistics();
    
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Data berhasil diambil',
        'data' => $formatted_data,
        'meta' => [
            'total' => (int)$total,
            'count' => count($formatted_data),
            'limit' => $limit,
            'offset' => $offset,
            'search' => $search,
            'filters' => [
                'tanggal_mulai' => $tanggal_mulai,
                'tanggal_akhir' => $tanggal_akhir,
                'waktu' => $waktu,
                'harga_min' => $harga_min,
                'harga_max' => $harga_max
            ]
        ],
        'statistics' => $overall_stats,
        'filter_statistics' => [
            'harga_min' => (float)($filter_statistics['harga_min'] ?? 0),
            'harga_max' => (float)($filter_statistics['harga_max'] ?? 0),
            'harga_avg' => (float)($filter_statistics['harga_avg'] ?? 0),
            'total_jadwal' => (int)($filter_statistics['total_jadwal'] ?? 0)
        ]
    ], JSON_PRETTY_PRINT);
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan database',
        'error' => $e->getMessage()
    ], JSON_PRETTY_PRINT);
}
?>