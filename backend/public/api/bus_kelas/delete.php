<?php
/**
 * REST API - Delete Bus Kelas
 * Endpoint: DELETE /api/bus_kelas/delete.php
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
    $check_stmt = $pdo->prepare("SELECT * FROM bus_kelas WHERE id = ?");
    $check_stmt->execute([$id]);
    $data = $check_stmt->fetch();
    
    if (!$data) {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'Data kelas bus tidak ditemukan'
        ]);
        exit;
    }
    
    // Check if being used
    $usage_check = $pdo->prepare("SELECT COUNT(*) as count FROM bus WHERE kelas_id = ?");
    $usage_check->execute([$id]);
    $usage = $usage_check->fetch();
    
    if ($usage['count'] > 0) {
        http_response_code(409);
        echo json_encode([
            'success' => false,
            'message' => "Kelas bus tidak dapat dihapus karena sedang digunakan oleh {$usage['count']} bus"
        ]);
        exit;
    }
    
    // Delete
    $stmt = $pdo->prepare("DELETE FROM bus_kelas WHERE id = ?");
    $stmt->execute([$id]);
    
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => "Kelas bus '{$data['nama_kelas']}' berhasil dihapus",
        'deleted_data' => [
            'id' => (int)$data['id'],
            'nama_kelas' => $data['nama_kelas'],
            'harga_tambahan' => (float)$data['harga_tambahan']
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