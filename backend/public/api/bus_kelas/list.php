<?php
/**
 * REST API - Get All Bus Kelas with Filter
 * Endpoint: GET /api/bus_kelas/list.php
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
    
    // Get query parameters
    $search = isset($_GET['search']) ? trim($_GET['search']) : '';
    $harga_min = isset($_GET['harga_min']) && $_GET['harga_min'] !== '' ? (int)$_GET['harga_min'] : null;
    $harga_max = isset($_GET['harga_max']) && $_GET['harga_max'] !== '' ? (int)$_GET['harga_max'] : null;
    
    // Build query with filters
    $sql = "SELECT * FROM bus_kelas WHERE 1=1";
    $params = [];
    
    // Search filter
    if (!empty($search)) {
        $sql .= " AND nama_kelas LIKE :search";
        $params[':search'] = "%$search%";
    }
    
    // Price range filter
    if ($harga_min !== null) {
        $sql .= " AND harga_tambahan >= :harga_min";
        $params[':harga_min'] = $harga_min;
    }
    
    if ($harga_max !== null) {
        $sql .= " AND harga_tambahan <= :harga_max";
        $params[':harga_max'] = $harga_max;
    }
    
    // Add sorting
    $sql .= " ORDER BY id DESC";
    
    // Execute query
    $stmt = $pdo->prepare($sql);
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    $stmt->execute();
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get total count with filters
    $countSql = "SELECT COUNT(*) as total FROM bus_kelas WHERE 1=1";
    $countParams = [];
    
    if (!empty($search)) {
        $countSql .= " AND nama_kelas LIKE :search";
        $countParams[':search'] = "%$search%";
    }
    
    if ($harga_min !== null) {
        $countSql .= " AND harga_tambahan >= :harga_min";
        $countParams[':harga_min'] = $harga_min;
    }
    
    if ($harga_max !== null) {
        $countSql .= " AND harga_tambahan <= :harga_max";
        $countParams[':harga_max'] = $harga_max;
    }
    
    $countStmt = $pdo->prepare($countSql);
    foreach ($countParams as $key => $value) {
        $countStmt->bindValue($key, $value);
    }
    $countStmt->execute();
    $total = $countStmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Format response
    $formatted_data = [];
    foreach ($data as $row) {
        $formatted_data[] = [
            'id' => (int)$row['id'],
            'nama_kelas' => $row['nama_kelas'],
            'harga_tambahan' => (int)$row['harga_tambahan'],
            'harga_tambahan_formatted' => 'Rp ' . number_format($row['harga_tambahan'], 0, ',', '.')
        ];
    }
    
    // Get statistics
    $statsStmt = $pdo->query("
        SELECT 
            COUNT(*) as total_kelas,
            COALESCE(MIN(harga_tambahan), 0) as harga_min,
            COALESCE(MAX(harga_tambahan), 0) as harga_max,
            COALESCE(AVG(harga_tambahan), 0) as harga_avg
        FROM bus_kelas
    ");
    $stats = $statsStmt->fetch(PDO::FETCH_ASSOC);
    
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Data berhasil diambil',
        'data' => $formatted_data,
        'meta' => [
            'total' => (int)$total,
            'count' => count($formatted_data),
            'filters_applied' => [
                'search' => $search,
                'harga_min' => $harga_min,
                'harga_max' => $harga_max
            ]
        ],
        'statistics' => [
            'total_kelas' => (int)$stats['total_kelas'],
            'harga_min' => (int)$stats['harga_min'],
            'harga_max' => (int)$stats['harga_max'],
            'harga_avg' => (int)round($stats['harga_avg'])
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