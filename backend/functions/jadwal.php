<?php
/**
 * Jadwal Functions
 * Helper functions untuk mengelola data jadwal
 */

/**
 * Get all jadwal with pagination and filters
 */
function getAllJadwal($params = []) {
    global $pdo;
    
    $sort_by = $params['sort_by'] ?? 'j.tanggal_berangkat';
    $sort_order = $params['sort_order'] ?? 'DESC';
    $limit = $params['limit'] ?? 10;
    $offset = $params['offset'] ?? 0;
    $search = $params['search'] ?? '';
    
    $sql = "
        SELECT 
            j.id,
            j.bus_id,
            j.rute_id,
            j.tanggal_berangkat,
            j.jam_berangkat,
            j.harga_tiket,
            j.created_at,
            b.nama_bus,
            b.nomor_polisi,
            b.kapasitas,
            bk.nama_kelas,
            r.kota_asal,
            r.kota_tujuan,
            r.jarak_km,
            CONCAT(FLOOR(r.jarak_km / 60), ' jam ', MOD(r.jarak_km, 60), ' menit') as estimasi_waktu
        FROM jadwal j
        JOIN bus b ON j.bus_id = b.id
        JOIN bus_kelas bk ON b.kelas_id = bk.id
        JOIN rute r ON j.rute_id = r.id
    ";
    
    $where_params = [];
    
    if (!empty($search)) {
        $sql .= " WHERE (
            LOWER(b.nama_bus) LIKE LOWER(?) OR 
            LOWER(r.kota_asal) LIKE LOWER(?) OR 
            LOWER(r.kota_tujuan) LIKE LOWER(?)
        )";
        $search_param = "%$search%";
        $where_params = [$search_param, $search_param, $search_param];
    }
    
    $sql .= " ORDER BY $sort_by $sort_order";
    
    if ($limit > 0) {
        $sql .= " LIMIT ? OFFSET ?";
        $where_params[] = $limit;
        $where_params[] = $offset;
    }
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($where_params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error in getAllJadwal: " . $e->getMessage());
        return [];
    }
}

/**
 * Get total count of jadwal
 */
function getTotalJadwal($search = '') {
    global $pdo;
    
    $sql = "
        SELECT COUNT(*) as total 
        FROM jadwal j
        JOIN bus b ON j.bus_id = b.id
        JOIN rute r ON j.rute_id = r.id
    ";
    
    $params = [];
    
    if (!empty($search)) {
        $sql .= " WHERE (
            LOWER(b.nama_bus) LIKE LOWER(?) OR 
            LOWER(r.kota_asal) LIKE LOWER(?) OR 
            LOWER(r.kota_tujuan) LIKE LOWER(?)
        )";
        $search_param = "%$search%";
        $params = [$search_param, $search_param, $search_param];
    }
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetch(PDO::FETCH_ASSOC)['total'];
    } catch (PDOException $e) {
        error_log("Error in getTotalJadwal: " . $e->getMessage());
        return 0;
    }
}

/**
 * Get jadwal by ID
 */
function getJadwalById($id) {
    global $pdo;
    
    $sql = "
        SELECT 
            j.*,
            b.nama_bus,
            b.nomor_polisi,
            b.kapasitas,
            bk.nama_kelas,
            r.kota_asal,
            r.kota_tujuan,
            r.jarak_km
        FROM jadwal j
        JOIN bus b ON j.bus_id = b.id
        JOIN bus_kelas bk ON b.kelas_id = bk.id
        JOIN rute r ON j.rute_id = r.id
        WHERE j.id = ?
    ";
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error in getJadwalById: " . $e->getMessage());
        return false;
    }
}

/**
 * Create new jadwal
 */
function createJadwal($data) {
    global $pdo;
    
    $sql = "
        INSERT INTO jadwal (bus_id, rute_id, tanggal_berangkat, jam_berangkat, harga_tiket)
        VALUES (?, ?, ?, ?, ?)
    ";
    
    try {
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            $data['bus_id'],
            $data['rute_id'],
            $data['tanggal_berangkat'],
            $data['jam_berangkat'],
            $data['harga_tiket']
        ]);
        
        return $result ? $pdo->lastInsertId() : false;
    } catch (PDOException $e) {
        error_log("Error in createJadwal: " . $e->getMessage());
        return false;
    }
}

/**
 * Update jadwal
 */
function updateJadwal($id, $data) {
    global $pdo;
    
    $sql = "
        UPDATE jadwal 
        SET bus_id = ?,
            rute_id = ?,
            tanggal_berangkat = ?,
            jam_berangkat = ?,
            harga_tiket = ?
        WHERE id = ?
    ";
    
    try {
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([
            $data['bus_id'],
            $data['rute_id'],
            $data['tanggal_berangkat'],
            $data['jam_berangkat'],
            $data['harga_tiket'],
            $id
        ]);
    } catch (PDOException $e) {
        error_log("Error in updateJadwal: " . $e->getMessage());
        return false;
    }
}

/**
 * Delete jadwal
 */
function deleteJadwal($id) {
    global $pdo;
    
    // Check if jadwal has any pesanan
    $checkSql = "SELECT COUNT(*) as count FROM pesanan WHERE jadwal_id = ?";
    $checkStmt = $pdo->prepare($checkSql);
    $checkStmt->execute([$id]);
    $result = $checkStmt->fetch(PDO::FETCH_ASSOC);
    
    if ($result['count'] > 0) {
        return ['success' => false, 'message' => 'Jadwal tidak dapat dihapus karena sudah ada pesanan'];
    }
    
    $sql = "DELETE FROM jadwal WHERE id = ?";
    
    try {
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([$id]);
        return ['success' => $result, 'message' => $result ? 'Jadwal berhasil dihapus' : 'Gagal menghapus jadwal'];
    } catch (PDOException $e) {
        error_log("Error in deleteJadwal: " . $e->getMessage());
        return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
    }
}

/**
 * Get jadwal statistics
 */
function getJadwalStatistics() {
    global $pdo;
    
    try {
        // Total jadwal
        $totalStmt = $pdo->query("SELECT COUNT(*) as total FROM jadwal");
        $total = $totalStmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Jadwal aktif (tanggal >= hari ini)
        $activeStmt = $pdo->query("SELECT COUNT(*) as total FROM jadwal WHERE tanggal_berangkat >= CURRENT_DATE");
        $active = $activeStmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Total rute yang digunakan
        $ruteStmt = $pdo->query("SELECT COUNT(DISTINCT rute_id) as total FROM jadwal");
        $rute = $ruteStmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Total bus yang digunakan
        $busStmt = $pdo->query("SELECT COUNT(DISTINCT bus_id) as total FROM jadwal");
        $bus = $busStmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        return [
            'total_jadwal' => (int)$total,
            'jadwal_aktif' => (int)$active,
            'total_rute' => (int)$rute,
            'total_bus' => (int)$bus
        ];
    } catch (PDOException $e) {
        error_log("Error in getJadwalStatistics: " . $e->getMessage());
        return [
            'total_jadwal' => 0,
            'jadwal_aktif' => 0,
            'total_rute' => 0,
            'total_bus' => 0
        ];
    }
}

/**
 * Get all active buses for dropdown
 */
function getActiveBuses() {
    global $pdo;
    
    $sql = "
        SELECT 
            b.id,
            b.nama_bus,
            b.nomor_polisi,
            b.kapasitas,
            bk.nama_kelas
        FROM bus b
        JOIN bus_kelas bk ON b.kelas_id = bk.id
        ORDER BY b.nama_bus ASC
    ";
    
    try {
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error in getActiveBuses: " . $e->getMessage());
        return [];
    }
}

/**
 * Get all rutes for dropdown
 */
function getAllRutesForDropdown() {
    global $pdo;
    
    $sql = "
        SELECT 
            id,
            kota_asal,
            kota_tujuan,
            jarak_km,
            harga_dasar
        FROM rute
        ORDER BY kota_asal ASC, kota_tujuan ASC
    ";
    
    try {
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error in getAllRutesForDropdown: " . $e->getMessage());
        return [];
    }
}

/**
 * Check if jadwal already exists
 */
function checkDuplicateJadwal($bus_id, $tanggal, $jam, $exclude_id = null) {
    global $pdo;
    
    $sql = "
        SELECT COUNT(*) as count 
        FROM jadwal 
        WHERE bus_id = ? 
        AND tanggal_berangkat = ? 
        AND jam_berangkat = ?
    ";
    
    if ($exclude_id) {
        $sql .= " AND id != ?";
        $params = [$bus_id, $tanggal, $jam, $exclude_id];
    } else {
        $params = [$bus_id, $tanggal, $jam];
    }
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'] > 0;
    } catch (PDOException $e) {
        error_log("Error in checkDuplicateJadwal: " . $e->getMessage());
        return false;
    }
}

/**
 * Format currency for display
 */
function formatRupiahJadwal($amount) {
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

/**
 * Format date for display (Indonesian)
 */
function formatTanggalIndo($date) {
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    
    $split = explode('-', $date);
    return $split[2] . ' ' . $bulan[(int)$split[1]] . ' ' . $split[0];
}

/**
 * Format time for display
 */
function formatJam($time) {
    return date('H:i', strtotime($time));
}

/**
 * Calculate estimated time based on distance
 */
function calculateEstimatedTime($jarak_km) {
    $jam = floor($jarak_km / 60);
    $menit = $jarak_km % 60;
    return $jam . ' jam ' . $menit . ' menit';
}
?>