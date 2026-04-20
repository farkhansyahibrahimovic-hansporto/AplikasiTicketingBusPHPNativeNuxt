<?php
/**
 * REST API - Create Jadwal with Bus Availability Validation
 * Endpoint: POST /api/jadwal/create.php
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

// Only allow POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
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
    
    // CRITICAL: Check if bus is already scheduled at the same date and time
    $busCheckSql = "
        SELECT 
            j.id,
            b.nama_bus,
            b.nomor_polisi,
            r.kota_asal,
            r.kota_tujuan
        FROM jadwal j
        JOIN bus b ON j.bus_id = b.id
        JOIN rute r ON j.rute_id = r.id
        WHERE j.bus_id = ?
        AND j.tanggal_berangkat = ?
        AND j.jam_berangkat = ?
    ";
    
    $busCheckStmt = $pdo->prepare($busCheckSql);
    $busCheckStmt->execute([
        $data['bus_id'],
        $data['tanggal_berangkat'],
        $data['jam_berangkat']
    ]);
    
    $existingSchedule = $busCheckStmt->fetch(PDO::FETCH_ASSOC);
    
    if ($existingSchedule) {
        http_response_code(409); // Conflict
        echo json_encode([
            'success' => false,
            'message' => 'Bus sudah terjadwal pada tanggal dan jam yang sama',
            'conflict' => [
                'jadwal_id' => (int)$existingSchedule['id'],
                'bus' => $existingSchedule['nama_bus'] . ' (' . $existingSchedule['nomor_polisi'] . ')',
                'rute' => $existingSchedule['kota_asal'] . ' → ' . $existingSchedule['kota_tujuan']
            ],
            'errors' => ['Bus sudah memiliki jadwal pada waktu yang sama. Silakan pilih bus lain atau ubah waktu keberangkatan.']
        ]);
        exit();
    }
    
    // Validate minimum price (optional, based on business logic)
    // Get harga_dasar from rute and harga_tambahan from bus_kelas
    $priceCheckSql = "
        SELECT 
            r.harga_dasar,
            bk.harga_tambahan
        FROM rute r
        CROSS JOIN bus b
        LEFT JOIN bus_kelas bk ON b.kelas_id = bk.id
        WHERE r.id = ? AND b.id = ?
    ";
    
    $priceCheckStmt = $pdo->prepare($priceCheckSql);
    $priceCheckStmt->execute([$data['rute_id'], $data['bus_id']]);
    $priceData = $priceCheckStmt->fetch(PDO::FETCH_ASSOC);
    
    if ($priceData) {
        $minimumPrice = $priceData['harga_dasar'] + ($priceData['harga_tambahan'] ?? 0);
        
        if ($data['harga_tiket'] < $minimumPrice) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Harga tiket tidak valid',
                'errors' => [
                    'Harga tiket minimal Rp ' . number_format($minimumPrice, 0, ',', '.') . 
                    ' (Harga Dasar: Rp ' . number_format($priceData['harga_dasar'], 0, ',', '.') . 
                    ' + Harga Tambahan Kelas: Rp ' . number_format($priceData['harga_tambahan'] ?? 0, 0, ',', '.') . ')'
                ]
            ]);
            exit();
        }
    }
    
    // Create jadwal
    $jadwal_id = createJadwal($data);
    
    if ($jadwal_id) {
        // Get created jadwal
        $jadwal = getJadwalById($jadwal_id);
        
        http_response_code(201);
        echo json_encode([
            'success' => true,
            'message' => 'Jadwal berhasil ditambahkan',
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
            'message' => 'Gagal menambahkan jadwal'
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