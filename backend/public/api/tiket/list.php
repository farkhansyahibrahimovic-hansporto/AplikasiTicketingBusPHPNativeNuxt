<?php
/**
 * Tiket List API
 * Path: backend-php/public/api/tiket/list.php
 * Endpoint untuk mendapatkan list tiket dengan filter dan pagination
 */

// CORS Headers - HARUS DI PALING ATAS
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
    // Fix path - naik 3 level
    $base_path = dirname(dirname(dirname(__DIR__)));
    require_once $base_path . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'database.php';
    require_once $base_path . DIRECTORY_SEPARATOR . 'functions' . DIRECTORY_SEPARATOR . 'tiket.php';
    
    // Get parameters
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 20;
    $offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
    $search = isset($_GET['search']) ? trim($_GET['search']) : '';
    $status = isset($_GET['status']) ? trim($_GET['status']) : '';
    $pesanan_id = isset($_GET['pesanan_id']) ? (int)$_GET['pesanan_id'] : null;
    
    $params = [
        'limit' => $limit,
        'offset' => $offset,
        'search' => $search,
        'status' => $status,
        'pesanan_id' => $pesanan_id
    ];
    
    // Get tiket list
    $tiketList = getAllTiket($params);
    
    // Format data
    $formattedList = array_map(function($tiket) {
        return [
            'id' => (int)$tiket['id'],
            'pesanan_id' => (int)$tiket['pesanan_id'],
            'kode_tiket' => $tiket['kode_tiket'],
            'nama_penumpang' => $tiket['nama_penumpang'],
            'nomor_kursi' => $tiket['nomor_kursi'],
            'status' => $tiket['status'],
            'created_at' => $tiket['created_at'],
            'created_at_formatted' => date('d M Y H:i', strtotime($tiket['created_at'])),
            'pesanan' => [
                'user_id' => (int)$tiket['user_id'],
                'jumlah_tiket' => (int)$tiket['jumlah_tiket'],
                'total_harga' => (float)$tiket['total_harga'],
                'total_harga_formatted' => 'Rp ' . number_format($tiket['total_harga'], 0, ',', '.'),
                'status' => $tiket['status_pesanan']
            ],
            'jadwal' => [
                'tanggal_berangkat' => $tiket['tanggal_berangkat'],
                'tanggal_formatted' => date('d M Y', strtotime($tiket['tanggal_berangkat'])),
                'jam_berangkat' => $tiket['jam_berangkat'],
                'jam_formatted' => date('H:i', strtotime($tiket['jam_berangkat']))
            ],
            'bus' => [
                'nama' => $tiket['nama_bus'],
                'nomor_polisi' => $tiket['nomor_polisi'],
                'kelas' => $tiket['nama_kelas']
            ],
            'rute' => [
                'kota_asal' => $tiket['kota_asal'],
                'kota_tujuan' => $tiket['kota_tujuan']
            ]
        ];
    }, $tiketList);
    
    // Get statistics
    $statistics = getTiketStatistics();
    
    // Get total count for pagination
    $countSql = "SELECT COUNT(*) as total FROM tiket t";
    $whereConditions = [];
    $whereParams = [];
    
    if (!empty($search)) {
        $whereConditions[] = "(
            LOWER(t.kode_tiket) LIKE LOWER(?) OR 
            LOWER(t.nama_penumpang) LIKE LOWER(?)
        )";
        $search_param = "%$search%";
        $whereParams = array_merge($whereParams, [$search_param, $search_param]);
    }
    
    if (!empty($status)) {
        $whereConditions[] = "t.status = ?";
        $whereParams[] = $status;
    }
    
    if ($pesanan_id !== null) {
        $whereConditions[] = "t.pesanan_id = ?";
        $whereParams[] = $pesanan_id;
    }
    
    if (!empty($whereConditions)) {
        $countSql .= " WHERE " . implode(" AND ", $whereConditions);
    }
    
    $countStmt = $pdo->prepare($countSql);
    $countStmt->execute($whereParams);
    $totalCount = $countStmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Data tiket berhasil dimuat',
        'data' => $formattedList,
        'statistics' => $statistics,
        'meta' => [
            'total' => (int)$totalCount,
            'limit' => $limit,
            'offset' => $offset,
            'count' => count($formattedList)
        ]
    ], JSON_PRETTY_PRINT);
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan database',
        'error' => $e->getMessage()
    ], JSON_PRETTY_PRINT);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan: ' . $e->getMessage()
    ], JSON_PRETTY_PRINT);
}
?>