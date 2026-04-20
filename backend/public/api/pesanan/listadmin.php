<?php
/**
 * REST API - Admin: Get All Pesanan
 * Endpoint: GET /api/admin/pesanan/list.php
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
    require_once __DIR__ . '/../../../../config/database.php';
    require_once __DIR__ . '/../../../../functions/pesanan.php';
    require_once __DIR__ . '/../../../../functions/jadwal.php';
    
    // Get query parameters
    $status = $_GET['status'] ?? '';
    $sort_by = $_GET['sort_by'] ?? 'p.created_at';
    $sort_order = strtoupper($_GET['sort_order'] ?? 'DESC');
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 20;
    $offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
    $search = $_GET['search'] ?? '';
    
    // Get data
    $params = [
        'status' => $status,
        'sort_by' => $sort_by,
        'sort_order' => $sort_order,
        'limit' => $limit,
        'offset' => $offset,
        'search' => $search
    ];
    
    $pesanan_list = getAllPesanan($params);
    $total = getTotalPesanan($search, $status);
    
    // Format response
    $formatted_data = [];
    foreach ($pesanan_list as $row) {
        $formatted_data[] = [
            'id' => (int)$row['id'],
            'user_id' => (int)$row['user_id'],
            'jadwal_id' => (int)$row['jadwal_id'],
            'jumlah_tiket' => (int)$row['jumlah_tiket'],
            'total_harga' => (float)$row['total_harga'],
            'total_harga_formatted' => formatRupiahPesanan($row['total_harga']),
            'status' => $row['status'],
            'status_pembayaran' => $row['status_pembayaran'] ?? null,
            'created_at' => $row['created_at'],
            'created_at_formatted' => date('d M Y H:i', strtotime($row['created_at'])),
            'pemesan' => [
                'nama' => $row['nama_pemesan'],
                'email' => $row['email_pemesan']
            ],
            'jadwal' => [
                'tanggal_berangkat' => $row['tanggal_berangkat'],
                'tanggal_formatted' => formatTanggalIndo($row['tanggal_berangkat']),
                'jam_berangkat' => $row['jam_berangkat'],
                'jam_formatted' => formatJam($row['jam_berangkat'])
            ],
            'bus' => [
                'nama' => $row['nama_bus'],
                'nomor_polisi' => $row['nomor_polisi'],
                'kelas' => $row['nama_kelas']
            ],
            'rute' => [
                'kota_asal' => $row['kota_asal'],
                'kota_tujuan' => $row['kota_tujuan']
            ]
        ];
    }
    
    // Get statistics
    $stats = getPesananStatistics();
    
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Data pesanan berhasil diambil',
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