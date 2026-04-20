<?php
/**
 * Rute Functions
 * Helper functions untuk mengelola data rute
 */

/**
 * Get all rute
 */
function getAllRute() {
    global $pdo;
    
    $sql = "
        SELECT 
            id,
            kota_asal,
            kota_tujuan,
            jarak_km,
            harga_dasar,
            created_at
        FROM rute
        ORDER BY kota_asal ASC, kota_tujuan ASC
    ";
    
    try {
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error in getAllRute: " . $e->getMessage());
        return [];
    }
}

/**
 * Get rute by ID
 */
function getRuteById($id) {
    global $pdo;
    
    $sql = "SELECT * FROM rute WHERE id = ?";
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error in getRuteById: " . $e->getMessage());
        return false;
    }
}

/**
 * Create new rute
 */
function createRute($data) {
    global $pdo;
    
    $sql = "
        INSERT INTO rute (kota_asal, kota_tujuan, jarak_km, harga_dasar)
        VALUES (?, ?, ?, ?)
    ";
    
    try {
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            $data['kota_asal'],
            $data['kota_tujuan'],
            $data['jarak_km'],
            $data['harga_dasar']
        ]);
        
        return $result ? $pdo->lastInsertId() : false;
    } catch (PDOException $e) {
        error_log("Error in createRute: " . $e->getMessage());
        return false;
    }
}

/**
 * Update rute
 */
function updateRute($id, $data) {
    global $pdo;
    
    $sql = "
        UPDATE rute 
        SET kota_asal = ?,
            kota_tujuan = ?,
            jarak_km = ?,
            harga_dasar = ?
        WHERE id = ?
    ";
    
    try {
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([
            $data['kota_asal'],
            $data['kota_tujuan'],
            $data['jarak_km'],
            $data['harga_dasar'],
            $id
        ]);
    } catch (PDOException $e) {
        error_log("Error in updateRute: " . $e->getMessage());
        return false;
    }
}

/**
 * Delete rute
 */
function deleteRute($id) {
    global $pdo;
    
    // Check if rute is used in jadwal
    $checkSql = "SELECT COUNT(*) as count FROM jadwal WHERE rute_id = ?";
    $checkStmt = $pdo->prepare($checkSql);
    $checkStmt->execute([$id]);
    $result = $checkStmt->fetch(PDO::FETCH_ASSOC);
    
    if ($result['count'] > 0) {
        return ['success' => false, 'message' => 'Rute tidak dapat dihapus karena masih digunakan dalam jadwal'];
    }
    
    $sql = "DELETE FROM rute WHERE id = ?";
    
    try {
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([$id]);
        return ['success' => $result, 'message' => $result ? 'Rute berhasil dihapus' : 'Gagal menghapus rute'];
    } catch (PDOException $e) {
        error_log("Error in deleteRute: " . $e->getMessage());
        return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
    }
}

/**
 * Get rute statistics
 */
function getRuteStatistics() {
    global $pdo;
    
    try {
        // Total rute
        $totalStmt = $pdo->query("SELECT COUNT(*) as total FROM rute");
        $total = $totalStmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Total kota asal (unique)
        $asalStmt = $pdo->query("SELECT COUNT(DISTINCT kota_asal) as total FROM rute");
        $totalAsal = $asalStmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Total kota tujuan (unique)
        $tujuanStmt = $pdo->query("SELECT COUNT(DISTINCT kota_tujuan) as total FROM rute");
        $totalTujuan = $tujuanStmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Average jarak - PERBAIKAN DI SINI
        $jarakStmt = $pdo->query("SELECT AVG(jarak_km) as rata FROM rute");
        $rataJarak = $jarakStmt->fetch(PDO::FETCH_ASSOC)['rata'];
        
        // Jika rata-rata null (tidak ada data), set ke 0
        $rataJarak = $rataJarak !== null ? round($rataJarak, 0) : 0;
        
        return [
            'total_rute' => $total,
            'total_kota_asal' => $totalAsal,
            'total_kota_tujuan' => $totalTujuan,
            'rata_jarak' => $rataJarak
        ];
    } catch (PDOException $e) {
        error_log("Error in getRuteStatistics: " . $e->getMessage());
        return [
            'total_rute' => 0,
            'total_kota_asal' => 0,
            'total_kota_tujuan' => 0,
            'rata_jarak' => 0
        ];
    }
}

/**
 * Check if rute already exists
 */
function checkDuplicateRute($kota_asal, $kota_tujuan, $exclude_id = null) {
    global $pdo;
    
    $sql = "
        SELECT COUNT(*) as count 
        FROM rute 
        WHERE LOWER(kota_asal) = LOWER(?) 
        AND LOWER(kota_tujuan) = LOWER(?)
    ";
    
    if ($exclude_id) {
        $sql .= " AND id != ?";
        $params = [$kota_asal, $kota_tujuan, $exclude_id];
    } else {
        $params = [$kota_asal, $kota_tujuan];
    }
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'] > 0;
    } catch (PDOException $e) {
        error_log("Error in checkDuplicateRute: " . $e->getMessage());
        return false;
    }
}

/**
 * Get all unique cities (asal or tujuan)
 */
function getAllCities() {
    global $pdo;
    
    $sql = "
        SELECT DISTINCT kota_asal as kota FROM rute
        UNION
        SELECT DISTINCT kota_tujuan as kota FROM rute
        ORDER BY kota ASC
    ";
    
    try {
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    } catch (PDOException $e) {
        error_log("Error in getAllCities: " . $e->getMessage());
        return [];
    }
}

/**
 * Calculate estimated time based on distance
 * Assuming average bus speed is 60 km/h
 */
function calculateEstimatedTime($jarak_km) {
    $avgSpeed = 60; // km/h
    $hours = $jarak_km / $avgSpeed;
    
    $h = floor($hours);
    $m = round(($hours - $h) * 60);
    
    if ($h > 0 && $m > 0) {
        return $h . ' jam ' . $m . ' menit';
    } elseif ($h > 0) {
        return $h . ' jam';
    } else {
        return $m . ' menit';
    }
}

/**
 * Format currency for display
 */
function formatRupiahRute($amount) {
    return 'Rp ' . number_format($amount, 0, ',', '.');
}
?>