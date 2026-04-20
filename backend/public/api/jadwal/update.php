<?php
/**
 * REST API - Update Jadwal
 * Endpoint: PUT /api/jadwal/update.php?id={id}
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

// Only allow PUT
if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method not allowed'
    ]);
    exit();
}

try {
    require_once __DIR__ . '/../../../config/database.php';
    require_once __DIR__ . '/../../../functions/jadwal.php';
    
    // Get ID from query parameter
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    
    if ($id <= 0) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'ID tidak valid'
        ]);
        exit();
    }
    
    // Check if jadwal exists
    $existing = getJadwalById($id);
    if (!$existing) {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'Jadwal tidak ditemukan'
        ]);
        exit();
    }
    
    // Get JSON input
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);
    
    // Validation
    $errors = [];
    
    if (empty($data['bus_id'])) {
        $errors[] = 'Bus harus dipilih';
    }
    
    if (empty($data['rute_id'])) {
        $errors[] = 'Rute harus dipilih';
    }
    
    if (empty($data['tanggal_berangkat'])) {
        $errors[] = 'Tanggal berangkat harus diisi';
    } else {
        // Validate date format
        $date = DateTime::createFromFormat('Y-m-d', $data['tanggal_berangkat']);
        if (!$date || $date->format('Y-m-d') !== $data['tanggal_berangkat']) {
            $errors[] = 'Format tanggal tidak valid (gunakan YYYY-MM-DD)';
        }
        
        // Check if date is not in the past
        $today = new DateTime();
        $today->setTime(0, 0, 0);
        if ($date < $today) {
            $errors[] = 'Tanggal berangkat tidak boleh di masa lalu';
        }
    }
    
    if (empty($data['jam_berangkat'])) {
        $errors[] = 'Jam berangkat harus diisi';
    } else {
        // Validate time format
        if (!preg_match('/^([0-1][0-9]|2[0-3]):[0-5][0-9](:[0-5][0-9])?$/', $data['jam_berangkat'])) {
            $errors[] = 'Format jam tidak valid (gunakan HH:MM atau HH:MM:SS)';
        }
    }
    
    if (empty($data['harga_tiket'])) {
        $errors[] = 'Harga tiket harus diisi';
    } else if (!is_numeric($data['harga_tiket']) || $data['harga_tiket'] <= 0) {
        $errors[] = 'Harga tiket harus berupa angka positif';
    }
    
    if (!empty($errors)) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Validasi gagal',
            'errors' => $errors
        ]);
        exit();
    }
    
    // Check duplicate jadwal (exclude current id)
    $isDuplicate = checkDuplicateJadwal(
        $data['bus_id'],
        $data['tanggal_berangkat'],
        $data['jam_berangkat'],
        $id
    );
    
    if ($isDuplicate) {
        http_response_code(409);
        echo json_encode([
            'success' => false,
            'message' => 'Jadwal dengan bus, tanggal, dan jam yang sama sudah ada'
        ]);
        exit();
    }
    
    // Update jadwal
    $result = updateJadwal($id, $data);
    
    if ($result) {
        // Get updated jadwal
        $jadwal = getJadwalById($id);
        
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Jadwal berhasil diperbarui',
            'data' => [
                'id' => (int)$jadwal['id'],
                'bus_id' => (int)$jadwal['bus_id'],
                'rute_id' => (int)$jadwal['rute_id'],
                'tanggal_berangkat' => $jadwal['tanggal_berangkat'],
                'jam_berangkat' => $jadwal['jam_berangkat'],
                'harga_tiket' => (float)$jadwal['harga_tiket'],
                'nama_bus' => $jadwal['nama_bus'],
                'kota_asal' => $jadwal['kota_asal'],
                'kota_tujuan' => $jadwal['kota_tujuan']
            ]
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Gagal memperbarui jadwal'
        ]);
    }
    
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