<?php
/**
 * Tiket Functions
 * Helper functions untuk mengelola data tiket
 */

/**
 * Get all tiket with pagination and filters
 */
function getAllTiket($params = []) {
    global $pdo;
    
    $sort_by = $params['sort_by'] ?? 't.created_at';
    $sort_order = $params['sort_order'] ?? 'DESC';
    $limit = $params['limit'] ?? 10;
    $offset = $params['offset'] ?? 0;
    $search = $params['search'] ?? '';
    $status = $params['status'] ?? '';
    $pesanan_id = $params['pesanan_id'] ?? null;
    
    $sql = "
        SELECT 
            t.id,
            t.pesanan_id,
            t.kode_tiket,
            t.nama_penumpang,
            t.nomor_kursi,
            t.status,
            t.created_at,
            p.user_id,
            p.jumlah_tiket,
            p.total_harga,
            p.status as status_pesanan,
            j.tanggal_berangkat,
            j.jam_berangkat,
            b.nama_bus,
            b.nomor_polisi,
            bk.nama_kelas,
            r.kota_asal,
            r.kota_tujuan
        FROM tiket t
        JOIN pesanan p ON t.pesanan_id = p.id
        JOIN jadwal j ON p.jadwal_id = j.id
        JOIN bus b ON j.bus_id = b.id
        JOIN bus_kelas bk ON b.kelas_id = bk.id
        JOIN rute r ON j.rute_id = r.id
    ";
    
    $where_conditions = [];
    $where_params = [];
    
    if (!empty($search)) {
        $where_conditions[] = "(
            LOWER(t.kode_tiket) LIKE LOWER(?) OR 
            LOWER(t.nama_penumpang) LIKE LOWER(?) OR 
            LOWER(b.nama_bus) LIKE LOWER(?)
        )";
        $search_param = "%$search%";
        $where_params = array_merge($where_params, [$search_param, $search_param, $search_param]);
    }
    
    if (!empty($status)) {
        $where_conditions[] = "t.status = ?";
        $where_params[] = $status;
    }
    
    if ($pesanan_id !== null) {
        $where_conditions[] = "t.pesanan_id = ?";
        $where_params[] = $pesanan_id;
    }
    
    if (!empty($where_conditions)) {
        $sql .= " WHERE " . implode(" AND ", $where_conditions);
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
        error_log("Error in getAllTiket: " . $e->getMessage());
        return [];
    }
}

/**
 * Get tiket by pesanan ID
 */
function getTiketByPesananId($pesanan_id) {
    global $pdo;
    
    $sql = "
        SELECT * FROM tiket 
        WHERE pesanan_id = ?
        ORDER BY id ASC
    ";
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$pesanan_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error in getTiketByPesananId: " . $e->getMessage());
        return [];
    }
}

/**
 * Get tiket by kode tiket
 */
function getTiketByKode($kode_tiket) {
    global $pdo;
    
    $sql = "
        SELECT 
            t.*,
            p.user_id,
            p.jadwal_id,
            p.status as status_pesanan,
            j.tanggal_berangkat,
            j.jam_berangkat,
            b.nama_bus,
            b.nomor_polisi,
            bk.nama_kelas,
            r.kota_asal,
            r.kota_tujuan
        FROM tiket t
        JOIN pesanan p ON t.pesanan_id = p.id
        JOIN jadwal j ON p.jadwal_id = j.id
        JOIN bus b ON j.bus_id = b.id
        JOIN bus_kelas bk ON b.kelas_id = bk.id
        JOIN rute r ON j.rute_id = r.id
        WHERE t.kode_tiket = ?
    ";
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$kode_tiket]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error in getTiketByKode: " . $e->getMessage());
        return false;
    }
}

/**
 * Update tiket status
 */
function updateTiketStatus($id, $status) {
    global $pdo;
    
    $allowed_status = ['aktif', 'digunakan', 'batal'];
    if (!in_array($status, $allowed_status)) {
        return false;
    }
    
    $sql = "UPDATE tiket SET status = ? WHERE id = ?";
    
    try {
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$status, $id]);
    } catch (PDOException $e) {
        error_log("Error in updateTiketStatus: " . $e->getMessage());
        return false;
    }
}

/**
 * Validate/Use tiket (scan tiket)
 */
function validateTiket($kode_tiket) {
    global $pdo;
    
    try {
        $tiket = getTiketByKode($kode_tiket);
        
        if (!$tiket) {
            return ['success' => false, 'message' => 'Tiket tidak ditemukan'];
        }
        
        // Check if pesanan is approved
        if ($tiket['status_pesanan'] !== 'approved') {
            return ['success' => false, 'message' => 'Pesanan belum disetujui'];
        }
        
        // Check if tiket is aktif
        if ($tiket['status'] !== 'aktif') {
            return ['success' => false, 'message' => 'Tiket sudah ' . $tiket['status']];
        }
        
        // Check if travel date is today or future
        $tanggal_berangkat = strtotime($tiket['tanggal_berangkat']);
        $today = strtotime(date('Y-m-d'));
        
        if ($tanggal_berangkat < $today) {
            return ['success' => false, 'message' => 'Tiket sudah kadaluarsa'];
        }
        
        // Update status to 'digunakan'
        $sql = "UPDATE tiket SET status = 'digunakan' WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([$tiket['id']]);
        
        if ($result) {
            return [
                'success' => true, 
                'message' => 'Tiket berhasil divalidasi',
                'data' => $tiket
            ];
        } else {
            return ['success' => false, 'message' => 'Gagal memvalidasi tiket'];
        }
        
    } catch (Exception $e) {
        error_log("Error in validateTiket: " . $e->getMessage());
        return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
    }
}

/**
 * Get tiket statistics
 */
function getTiketStatistics() {
    global $pdo;
    
    try {
        // Total tiket
        $totalStmt = $pdo->query("SELECT COUNT(*) as total FROM tiket");
        $total = $totalStmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Tiket aktif
        $aktifStmt = $pdo->query("SELECT COUNT(*) as total FROM tiket WHERE status = 'aktif'");
        $aktif = $aktifStmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Tiket digunakan
        $digunakanStmt = $pdo->query("SELECT COUNT(*) as total FROM tiket WHERE status = 'digunakan'");
        $digunakan = $digunakanStmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Tiket batal
        $batalStmt = $pdo->query("SELECT COUNT(*) as total FROM tiket WHERE status = 'batal'");
        $batal = $batalStmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        return [
            'total_tiket' => (int)$total,
            'aktif' => (int)$aktif,
            'digunakan' => (int)$digunakan,
            'batal' => (int)$batal
        ];
    } catch (PDOException $e) {
        error_log("Error in getTiketStatistics: " . $e->getMessage());
        return [
            'total_tiket' => 0,
            'aktif' => 0,
            'digunakan' => 0,
            'batal' => 0
        ];
    }
}
?>