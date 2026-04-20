<?php
/**
 * REST API - Get All Bus with Filters
 * Endpoint: GET /api/bus/list.php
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
    require_once __DIR__ . '/../../../functions/bus.php';
    
    // Get query parameters
    $search = $_GET['search'] ?? '';
    $sort_by = $_GET['sort_by'] ?? 'id';
    $sort_order = $_GET['sort_order'] ?? 'DESC';
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : null;
    $offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
    $kelas_id = isset($_GET['kelas_id']) && $_GET['kelas_id'] !== '' ? (int)$_GET['kelas_id'] : null;
    $kapasitas_min = isset($_GET['kapasitas_min']) && $_GET['kapasitas_min'] !== '' ? (int)$_GET['kapasitas_min'] : null;
    $kapasitas_max = isset($_GET['kapasitas_max']) && $_GET['kapasitas_max'] !== '' ? (int)$_GET['kapasitas_max'] : null;
    
    // Validate sort parameters
    $allowed_sort_fields = ['id', 'nama_bus', 'nomor_polisi', 'kapasitas', 'kelas_id'];
    $allowed_sort_orders = ['ASC', 'DESC'];
    
    if (!in_array($sort_by, $allowed_sort_fields)) {
        $sort_by = 'id';
    }
    
    if (!in_array(strtoupper($sort_order), $allowed_sort_orders)) {
        $sort_order = 'DESC';
    }
    
    // Build query
    $sql = "
        SELECT 
            b.*,
            bk.nama_kelas,
            bk.harga_tambahan
        FROM bus b
        LEFT JOIN bus_kelas bk ON b.kelas_id = bk.id
        WHERE 1=1
    ";
    
    $params = [];
    
    // Add search condition
    if (!empty($search)) {
        $sql .= " AND (
            b.nama_bus LIKE ? OR 
            b.nomor_polisi LIKE ? OR
            b.jenis_mesin LIKE ? OR
            bk.nama_kelas LIKE ?
        )";
        $search_param = "%$search%";
        $params[] = $search_param;
        $params[] = $search_param;
        $params[] = $search_param;
        $params[] = $search_param;
    }
    
    // Add kelas filter
    if ($kelas_id) {
        $sql .= " AND b.kelas_id = ?";
        $params[] = $kelas_id;
    }
    
    // Add kapasitas min filter
    if ($kapasitas_min !== null) {
        $sql .= " AND b.kapasitas >= ?";
        $params[] = $kapasitas_min;
    }
    
    // Add kapasitas max filter
    if ($kapasitas_max !== null) {
        $sql .= " AND b.kapasitas <= ?";
        $params[] = $kapasitas_max;
    }
    
    $sql .= " ORDER BY b.$sort_by $sort_order";
    
    if ($limit) {
        $sql .= " LIMIT $limit OFFSET $offset";
    }
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $data = $stmt->fetchAll();
    
    // Get total count with same filters
    $count_sql = "
        SELECT COUNT(*) as total 
        FROM bus b
        LEFT JOIN bus_kelas bk ON b.kelas_id = bk.id
        WHERE 1=1
    ";
    
    $count_params = [];
    
    // Add search condition for count
    if (!empty($search)) {
        $count_sql .= " AND (
            b.nama_bus LIKE ? OR 
            b.nomor_polisi LIKE ? OR
            b.jenis_mesin LIKE ? OR
            bk.nama_kelas LIKE ?
        )";
        $count_params[] = $search_param;
        $count_params[] = $search_param;
        $count_params[] = $search_param;
        $count_params[] = $search_param;
    }
    
    // Add kelas filter for count
    if ($kelas_id) {
        $count_sql .= " AND b.kelas_id = ?";
        $count_params[] = $kelas_id;
    }
    
    // Add kapasitas filters for count
    if ($kapasitas_min !== null) {
        $count_sql .= " AND b.kapasitas >= ?";
        $count_params[] = $kapasitas_min;
    }
    
    if ($kapasitas_max !== null) {
        $count_sql .= " AND b.kapasitas <= ?";
        $count_params[] = $kapasitas_max;
    }
    
    $total_stmt = $pdo->prepare($count_sql);
    $total_stmt->execute($count_params);
    $total = $total_stmt->fetch()['total'];
    
    // Get statistics with same filters
    $stats_sql = "
        SELECT 
            COUNT(*) as total_bus,
            MIN(b.kapasitas) as kapasitas_min,
            MAX(b.kapasitas) as kapasitas_max,
            AVG(b.kapasitas) as kapasitas_avg
        FROM bus b
        LEFT JOIN bus_kelas bk ON b.kelas_id = bk.id
        WHERE 1=1
    ";
    
    $stats_params = [];
    
    // Add same filters for statistics
    if (!empty($search)) {
        $stats_sql .= " AND (
            b.nama_bus LIKE ? OR 
            b.nomor_polisi LIKE ? OR
            b.jenis_mesin LIKE ? OR
            bk.nama_kelas LIKE ?
        )";
        $stats_params[] = $search_param;
        $stats_params[] = $search_param;
        $stats_params[] = $search_param;
        $stats_params[] = $search_param;
    }
    
    if ($kelas_id) {
        $stats_sql .= " AND b.kelas_id = ?";
        $stats_params[] = $kelas_id;
    }
    
    if ($kapasitas_min !== null) {
        $stats_sql .= " AND b.kapasitas >= ?";
        $stats_params[] = $kapasitas_min;
    }
    
    if ($kapasitas_max !== null) {
        $stats_sql .= " AND b.kapasitas <= ?";
        $stats_params[] = $kapasitas_max;
    }
    
    $stats_stmt = $pdo->prepare($stats_sql);
    $stats_stmt->execute($stats_params);
    $statistics = $stats_stmt->fetch();
    
    // Format response
    $formatted_data = [];
    foreach ($data as $row) {
        // Generate full URL for foto if exists
        $foto_url = null;
        if (!empty($row['foto'])) {
            $base_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]";
            $foto_url = $base_url . '/bispro1/backend/public/uploads/bus/' . $row['foto'];
        }
        
        $formatted_data[] = [
            'id' => (int)$row['id'],
            'nama_bus' => $row['nama_bus'],
            'nomor_polisi' => $row['nomor_polisi'],
            'kapasitas' => (int)$row['kapasitas'],
            'kelas_id' => (int)$row['kelas_id'],
            'nama_kelas' => $row['nama_kelas'] ?? '-',
            'jenis_mesin' => $row['jenis_mesin'],
            'deskripsi' => $row['deskripsi'],
            'foto' => $row['foto'],
            'foto_url' => $foto_url,
            'harga_tambahan' => (float)($row['harga_tambahan'] ?? 0),
            'created_at' => $row['created_at']
        ];
    }
    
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
                'kelas_id' => $kelas_id,
                'kapasitas_min' => $kapasitas_min,
                'kapasitas_max' => $kapasitas_max
            ]
        ],
        'statistics' => [
            'total_bus' => (int)$statistics['total_bus'],
            'kapasitas_min' => (int)($statistics['kapasitas_min'] ?? 0),
            'kapasitas_max' => (int)($statistics['kapasitas_max'] ?? 0),
            'kapasitas_avg' => (float)($statistics['kapasitas_avg'] ?? 0)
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