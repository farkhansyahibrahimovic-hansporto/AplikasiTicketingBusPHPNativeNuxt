<?php
/**
 * REST API - Delete Bus
 * Endpoint: DELETE /api/bus/delete.php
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
    
    if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
        http_response_code(405);
        echo json_encode([
            'success' => false,
            'message' => 'Method tidak diizinkan. Gunakan DELETE request.'
        ]);
        exit;
    }
    
    // Get ID from JSON body or query parameter
    $json_input = file_get_contents('php://input');
    $input = json_decode($json_input, true);
    
    $id = 0;
    if (is_array($input) && isset($input['id'])) {
        $id = (int)$input['id'];
    } elseif (isset($_GET['id'])) {
        $id = (int)$_GET['id'];
    }
    
    if ($id <= 0) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'ID tidak valid'
        ]);
        exit;
    }
    
    // Check if exists
    $check_stmt = $pdo->prepare("SELECT * FROM bus WHERE id = ?");
    $check_stmt->execute([$id]);
    $data = $check_stmt->fetch();
    
    if (!$data) {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'Data bus tidak ditemukan'
        ]);
        exit;
    }
    
    // Check if being used in jadwal
    $usage_check = $pdo->prepare("SELECT COUNT(*) as count FROM jadwal WHERE bus_id = ?");
    $usage_check->execute([$id]);
    $usage = $usage_check->fetch();
    
    if ($usage['count'] > 0) {
        http_response_code(409);
        echo json_encode([
            'success' => false,
            'message' => "Bus tidak dapat dihapus karena sedang digunakan di {$usage['count']} jadwal"
        ]);
        exit;
    }
    
    // Delete foto file if exists
    if (!empty($data['foto'])) {
        $foto_path = __DIR__ . '/../../uploads/bus/' . $data['foto'];
        if (file_exists($foto_path)) {
            unlink($foto_path);
        }
    }
    
    // Delete from database
    $stmt = $pdo->prepare("DELETE FROM bus WHERE id = ?");
    $stmt->execute([$id]);
    
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => "Bus '{$data['nama_bus']}' berhasil dihapus",
        'deleted_data' => [
            'id' => (int)$data['id'],
            'nama_bus' => $data['nama_bus'],
            'nomor_polisi' => $data['nomor_polisi']
        ]
    ]);
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan pada server',
        'error' => $e->getMessage()
    ]);
}