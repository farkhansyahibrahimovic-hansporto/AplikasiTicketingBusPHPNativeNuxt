<?php
/**
 * REST API - Check Bus Availability
 * Endpoint: GET /api/jadwal/check-bus-availability.php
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
    require_once __DIR__ . '/../../../config/database.php';
    
    $bus_id = $_GET['bus_id'] ?? null;
    $tanggal = $_GET['tanggal'] ?? null;
    $jam = $_GET['jam'] ?? null;
    $exclude_id = $_GET['exclude_id'] ?? null; // untuk edit, exclude jadwal yang sedang diedit
    
    if (!$bus_id || !$tanggal || !$jam) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Parameter bus_id, tanggal, dan jam harus diisi'
        ]);
        exit;
    }
    
    // Check if bus is already scheduled at the same date and time
    $sql = "
        SELECT 
            j.id,
            j.tanggal_berangkat,
            j.jam_berangkat,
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
    
    $params = [$bus_id, $tanggal, $jam];
    
    if ($exclude_id) {
        $sql .= " AND j.id != ?";
        $params[] = $exclude_id;
    }
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $conflict = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($conflict) {
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'available' => false,
            'message' => 'Bus sudah terjadwal pada tanggal dan jam yang sama',
            'conflict' => [
                'id' => (int)$conflict['id'],
                'nama_bus' => $conflict['nama_bus'],
                'nomor_polisi' => $conflict['nomor_polisi'],
                'tanggal_berangkat' => $conflict['tanggal_berangkat'],
                'jam_berangkat' => $conflict['jam_berangkat'],
                'rute' => $conflict['kota_asal'] . ' → ' . $conflict['kota_tujuan']
            ]
        ]);
    } else {
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'available' => true,
            'message' => 'Bus tersedia'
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