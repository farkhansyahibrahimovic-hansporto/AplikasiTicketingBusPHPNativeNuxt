<?php
/**
 * REST API - Get Bus by ID
 * Endpoint: GET /api/bus/detail.php?id={id}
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
    
    // Get ID
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    
    if ($id <= 0) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'ID tidak valid'
        ]);
        exit;
    }
    
    // Get data
    $stmt = $pdo->prepare("
        SELECT 
            b.*,
            bk.nama_kelas,
            bk.harga_tambahan
        FROM bus b
        LEFT JOIN bus_kelas bk ON b.kelas_id = bk.id
        WHERE b.id = ?
    ");
    $stmt->execute([$id]);
    $data = $stmt->fetch();
    
    if (!$data) {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'Data bus tidak ditemukan'
        ]);
        exit;
    }
    
    // Generate full URL for foto if exists
    $foto_url = null;
    if (!empty($data['foto'])) {
        $base_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]";
        $foto_url = $base_url . '/bispro1/backend/public/uploads/bus/' . $data['foto'];
    }
    
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Data berhasil diambil',
        'data' => [
            'id' => (int)$data['id'],
            'nama_bus' => $data['nama_bus'],
            'nomor_polisi' => $data['nomor_polisi'],
            'kapasitas' => (int)$data['kapasitas'],
            'kelas_id' => (int)$data['kelas_id'],
            'nama_kelas' => $data['nama_kelas'] ?? '-',
            'jenis_mesin' => $data['jenis_mesin'],
            'deskripsi' => $data['deskripsi'],
            'foto' => $data['foto'],
            'foto_url' => $foto_url,
            'harga_tambahan' => (float)($data['harga_tambahan'] ?? 0),
            'created_at' => $data['created_at']
        ]
    ], JSON_PRETTY_PRINT);
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan pada server',
        'error' => $e->getMessage()
    ]);
}