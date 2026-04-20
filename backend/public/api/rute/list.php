<?php
/**
 * REST API - Get All Rute with Filters
 * Endpoint: GET /api/rute/list.php
 */

// CORS Headers - HARUS DI PALING ATAS SEBELUM CODE APAPUN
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
    require_once __DIR__ . '/../../../functions/rute.php';
    
    // Get query parameters
    $sort_by = $_GET['sort_by'] ?? 'id';
    $sort_order = strtoupper($_GET['sort_order'] ?? 'DESC');
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
    $offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
    $search = $_GET['search'] ?? '';
    
    // Filter parameters
    $jarak_min = isset($_GET['jarak_min']) && $_GET['jarak_min'] !== '' ? (int)$_GET['jarak_min'] : null;
    $jarak_max = isset($_GET['jarak_max']) && $_GET['jarak_max'] !== '' ? (int)$_GET['jarak_max'] : null;
    $harga_min = isset($_GET['harga_min']) && $_GET['harga_min'] !== '' ? (float)$_GET['harga_min'] : null;
    $harga_max = isset($_GET['harga_max']) && $_GET['harga_max'] !== '' ? (float)$_GET['harga_max'] : null;
    
    // Validate sort parameters
    $allowed_sort_fields = ['id', 'kota_asal', 'kota_tujuan', 'jarak_km', 'harga_dasar', 'created_at'];
    $allowed_sort_orders = ['ASC', 'DESC'];
    
    if (!in_array($sort_by, $allowed_sort_fields)) {
        $sort_by = 'id';
    }
    
    if (!in_array($sort_order, $allowed_sort_orders)) {
        $sort_order = 'DESC';
    }
    
    // Build query with filters
    $sql = "SELECT * FROM rute WHERE 1=1";
    $params = [];
    
    // Add search condition
    if (!empty($search)) {
        $sql .= " AND (LOWER(kota_asal) LIKE LOWER(?) OR LOWER(kota_tujuan) LIKE LOWER(?))";
        $search_param = "%$search%";
        $params[] = $search_param;
        $params[] = $search_param;
    }
    
    // Add jarak min filter
    if ($jarak_min !== null) {
        $sql .= " AND jarak_km >= ?";
        $params[] = $jarak_min;
    }
    
    // Add jarak max filter
    if ($jarak_max !== null) {
        $sql .= " AND jarak_km <= ?";
        $params[] = $jarak_max;
    }
    
    // Add harga min filter
    if ($harga_min !== null) {
        $sql .= " AND harga_dasar >= ?";
        $params[] = $harga_min;
    }
    
    // Add harga max filter
    if ($harga_max !== null) {
        $sql .= " AND harga_dasar <= ?";
        $params[] = $harga_max;
    }
    
    $sql .= " ORDER BY $sort_by $sort_order";
    
    if ($limit > 0) {
        $sql .= " LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
    }
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get total count with same filters
    $count_sql = "SELECT COUNT(*) as total FROM rute WHERE 1=1";
    $count_params = [];
    
    // Add search condition for count
    if (!empty($search)) {
        $count_sql .= " AND (LOWER(kota_asal) LIKE LOWER(?) OR LOWER(kota_tujuan) LIKE LOWER(?))";
        $count_params[] = $search_param;
        $count_params[] = $search_param;
    }
    
    // Add jarak filters for count
    if ($jarak_min !== null) {
        $count_sql .= " AND jarak_km >= ?";
        $count_params[] = $jarak_min;
    }
    
    if ($jarak_max !== null) {
        $count_sql .= " AND jarak_km <= ?";
        $count_params[] = $jarak_max;
    }
    
    // Add harga filters for count
    if ($harga_min !== null) {
        $count_sql .= " AND harga_dasar >= ?";
        $count_params[] = $harga_min;
    }
    
    if ($harga_max !== null) {
        $count_sql .= " AND harga_dasar <= ?";
        $count_params[] = $harga_max;
    }
    
    $total_stmt = $pdo->prepare($count_sql);
    $total_stmt->execute($count_params);
    $total = $total_stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Format response
    $formatted_data = [];
    foreach ($data as $row) {
        $formatted_data[] = [
            'id' => (int)$row['id'],
            'kota_asal' => $row['kota_asal'],
            'kota_tujuan' => $row['kota_tujuan'],
            'jarak_km' => (int)$row['jarak_km'],
            'harga_dasar' => (float)$row['harga_dasar'],
            'estimasi_waktu' => calculateEstimatedTime($row['jarak_km']),
            'harga_formatted' => formatRupiahRute($row['harga_dasar']),
            'created_at' => $row['created_at']
        ];
    }
    
    // Get statistics with same filters
    $stats_sql = "
        SELECT 
            COUNT(*) as total_rute,
            COUNT(DISTINCT kota_asal) as total_kota_asal,
            COUNT(DISTINCT kota_tujuan) as total_kota_tujuan,
            COALESCE(ROUND(AVG(jarak_km)), 0) as rata_jarak,
            COALESCE(MIN(jarak_km), 0) as jarak_min,
            COALESCE(MAX(jarak_km), 0) as jarak_max,
            COALESCE(MIN(harga_dasar), 0) as harga_min,
            COALESCE(MAX(harga_dasar), 0) as harga_max
        FROM rute WHERE 1=1
    ";
    
    $stats_params = [];
    
    // Add same filters for statistics
    if (!empty($search)) {
        $stats_sql .= " AND (LOWER(kota_asal) LIKE LOWER(?) OR LOWER(kota_tujuan) LIKE LOWER(?))";
        $stats_params[] = $search_param;
        $stats_params[] = $search_param;
    }
    
    if ($jarak_min !== null) {
        $stats_sql .= " AND jarak_km >= ?";
        $stats_params[] = $jarak_min;
    }
    
    if ($jarak_max !== null) {
        $stats_sql .= " AND jarak_km <= ?";
        $stats_params[] = $jarak_max;
    }
    
    if ($harga_min !== null) {
        $stats_sql .= " AND harga_dasar >= ?";
        $stats_params[] = $harga_min;
    }
    
    if ($harga_max !== null) {
        $stats_sql .= " AND harga_dasar <= ?";
        $stats_params[] = $harga_max;
    }
    
    $stats_stmt = $pdo->prepare($stats_sql);
    $stats_stmt->execute($stats_params);
    $stats_data = $stats_stmt->fetch(PDO::FETCH_ASSOC);
    
    $statistics = [
        'total_rute' => (int)($stats_data['total_rute'] ?? 0),
        'total_kota_asal' => (int)($stats_data['total_kota_asal'] ?? 0),
        'total_kota_tujuan' => (int)($stats_data['total_kota_tujuan'] ?? 0),
        'rata_jarak' => (int)($stats_data['rata_jarak'] ?? 0),
        'jarak_min' => (int)($stats_data['jarak_min'] ?? 0),
        'jarak_max' => (int)($stats_data['jarak_max'] ?? 0),
        'harga_min' => (float)($stats_data['harga_min'] ?? 0),
        'harga_max' => (float)($stats_data['harga_max'] ?? 0)
    ];
    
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
                'jarak_min' => $jarak_min,
                'jarak_max' => $jarak_max,
                'harga_min' => $harga_min,
                'harga_max' => $harga_max
            ]
        ],
        'statistics' => $statistics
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