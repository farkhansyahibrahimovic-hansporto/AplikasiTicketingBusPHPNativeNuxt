<?php
/**
 * REST API - Get All Users (Pelanggan)
 * Endpoint: GET /api/users/list.php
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
    require_once __DIR__ . '/../../../functions/users.php';
    
    // Get query parameters
    $sort_by = $_GET['sort_by'] ?? 'id';
    $sort_order = strtoupper($_GET['sort_order'] ?? 'DESC');
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
    $offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
    $search = $_GET['search'] ?? '';
    
    // Validate sort parameters
    $allowed_sort_fields = ['id', 'nama', 'email', 'created_at'];
    $allowed_sort_orders = ['ASC', 'DESC'];
    
    if (!in_array($sort_by, $allowed_sort_fields)) {
        $sort_by = 'id';
    }
    
    if (!in_array($sort_order, $allowed_sort_orders)) {
        $sort_order = 'DESC';
    }
    
    // Get data
    $params = [
        'sort_by' => $sort_by,
        'sort_order' => $sort_order,
        'limit' => $limit,
        'offset' => $offset,
        'search' => $search
    ];
    
    $data = getAllUsers($params);
    $total = getTotalUsers($search);
    
    // Format response
    $formatted_data = [];
    foreach ($data as $row) {
        // Get order count for each user
        $orderCount = getUserOrderCount($row['id']);
        
        $formatted_data[] = [
            'id' => (int)$row['id'],
            'nama' => $row['nama'],
            'email' => $row['email'],
            'role' => $row['role'],
            'created_at' => $row['created_at'],
            'created_at_formatted' => formatTanggalUsers($row['created_at']),
            'order_count' => $orderCount
        ];
    }
    
    // Get statistics
    $stats = getUserStatistics();
    
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Data berhasil diambil',
        'data' => $formatted_data,
        'meta' => [
            'total' => $total,
            'count' => count($formatted_data),
            'limit' => $limit,
            'offset' => $offset
        ],
        'statistics' => $stats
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