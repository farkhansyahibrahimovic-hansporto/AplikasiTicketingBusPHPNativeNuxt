<?php
/**
 * Pembayaran Functions
 * Helper functions untuk mengelola data pembayaran
 */

/**
 * Get all pembayaran with pagination and filters
 */
function getAllPembayaran($params = []) {
    global $pdo;
    
    $sort_by = $params['sort_by'] ?? 'pb.created_at';
    $sort_order = $params['sort_order'] ?? 'DESC';
    $limit = $params['limit'] ?? 10;
    $offset = $params['offset'] ?? 0;
    $search = $params['search'] ?? '';
    $status = $params['status'] ?? '';
    
    $sql = "
        SELECT 
            pb.id,
            pb.pesanan_id,
            pb.bukti_pembayaran,
            pb.status,
            pb.created_at,
            p.user_id,
            p.total_harga,
            p.jumlah_tiket,
            p.status as status_pesanan,
            u.nama as nama_pemesan,
            u.email as email_pemesan,
            j.tanggal_berangkat,
            j.jam_berangkat,
            b.nama_bus,
            r.kota_asal,
            r.kota_tujuan
        FROM pembayaran pb
        JOIN pesanan p ON pb.pesanan_id = p.id
        JOIN users u ON p.user_id = u.id
        JOIN jadwal j ON p.jadwal_id = j.id
        JOIN bus b ON j.bus_id = b.id
        JOIN rute r ON j.rute_id = r.id
    ";
    
    $where_conditions = [];
    $where_params = [];
    
    if (!empty($search)) {
        $where_conditions[] = "(
            LOWER(u.nama) LIKE LOWER(?) OR 
            LOWER(u.email) LIKE LOWER(?) OR 
            LOWER(b.nama_bus) LIKE LOWER(?)
        )";
        $search_param = "%$search%";
        $where_params = array_merge($where_params, [$search_param, $search_param, $search_param]);
    }
    
    if (!empty($status)) {
        $where_conditions[] = "pb.status = ?";
        $where_params[] = $status;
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
        error_log("Error in getAllPembayaran: " . $e->getMessage());
        return [];
    }
}

/**
 * Get total count of pembayaran
 */
function getTotalPembayaran($search = '', $status = '') {
    global $pdo;
    
    $sql = "
        SELECT COUNT(*) as total 
        FROM pembayaran pb
        JOIN pesanan p ON pb.pesanan_id = p.id
        JOIN users u ON p.user_id = u.id
    ";
    
    $where_conditions = [];
    $params = [];
    
    if (!empty($search)) {
        $where_conditions[] = "(
            LOWER(u.nama) LIKE LOWER(?) OR 
            LOWER(u.email) LIKE LOWER(?)
        )";
        $search_param = "%$search%";
        $params = array_merge($params, [$search_param, $search_param]);
    }
    
    if (!empty($status)) {
        $where_conditions[] = "pb.status = ?";
        $params[] = $status;
    }
    
    if (!empty($where_conditions)) {
        $sql .= " WHERE " . implode(" AND ", $where_conditions);
    }
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetch(PDO::FETCH_ASSOC)['total'];
    } catch (PDOException $e) {
        error_log("Error in getTotalPembayaran: " . $e->getMessage());
        return 0;
    }
}

/**
 * Get pembayaran by ID
 */
function getPembayaranById($id) {
    global $pdo;
    
    $sql = "
        SELECT 
            pb.*,
            p.user_id,
            p.jadwal_id,
            p.total_harga,
            p.jumlah_tiket,
            p.status as status_pesanan,
            u.nama as nama_pemesan,
            u.email as email_pemesan
        FROM pembayaran pb
        JOIN pesanan p ON pb.pesanan_id = p.id
        JOIN users u ON p.user_id = u.id
        WHERE pb.id = ?
    ";
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error in getPembayaranById: " . $e->getMessage());
        return false;
    }
}

/**
 * Get pembayaran by pesanan ID
 */
function getPembayaranByPesananId($pesanan_id) {
    global $pdo;
    
    $sql = "
        SELECT * FROM pembayaran 
        WHERE pesanan_id = ?
        ORDER BY created_at DESC
        LIMIT 1
    ";
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$pesanan_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error in getPembayaranByPesananId: " . $e->getMessage());
        return false;
    }
}

/**
 * Create new pembayaran
 */
function createPembayaran($data) {
    global $pdo;
    
    $sql = "
        INSERT INTO pembayaran (pesanan_id, bukti_pembayaran, status)
        VALUES (?, ?, 'menunggu')
    ";
    
    try {
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            $data['pesanan_id'],
            $data['bukti_pembayaran']
        ]);
        
        return $result ? $pdo->lastInsertId() : false;
    } catch (PDOException $e) {
        error_log("Error in createPembayaran: " . $e->getMessage());
        return false;
    }
}

/**
 * Update pembayaran status
 */
function updatePembayaranStatus($id, $status) {
    global $pdo;
    
    $allowed_status = ['menunggu', 'valid', 'tidak_valid'];
    if (!in_array($status, $allowed_status)) {
        return false;
    }
    
    try {
        $pdo->beginTransaction();
        
        // Update pembayaran status
        $sql = "UPDATE pembayaran SET status = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([$status, $id]);
        
        if (!$result) {
            throw new Exception("Gagal update status pembayaran");
        }
        
        // Get pesanan_id
        $pembayaran = getPembayaranById($id);
        if (!$pembayaran) {
            throw new Exception("Pembayaran tidak ditemukan");
        }
        
        $pesanan_id = $pembayaran['pesanan_id'];
        
        // Update pesanan status based on pembayaran status
        if ($status === 'valid') {
            // Approve pesanan
            $pesananSql = "UPDATE pesanan SET status = 'approved' WHERE id = ?";
            $pesananStmt = $pdo->prepare($pesananSql);
            $pesananStmt->execute([$pesanan_id]);
            
        } else if ($status === 'tidak_valid') {
            // Reject pesanan and cancel tiket
            $pesananSql = "UPDATE pesanan SET status = 'rejected' WHERE id = ?";
            $pesananStmt = $pdo->prepare($pesananSql);
            $pesananStmt->execute([$pesanan_id]);
            
            $tiketSql = "UPDATE tiket SET status = 'batal' WHERE pesanan_id = ?";
            $tiketStmt = $pdo->prepare($tiketSql);
            $tiketStmt->execute([$pesanan_id]);
        }
        
        $pdo->commit();
        return true;
        
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log("Error in updatePembayaranStatus: " . $e->getMessage());
        return false;
    }
}

/**
 * Upload bukti pembayaran file
 */
function uploadBuktiPembayaran($file, $pesanan_id) {
    $upload_dir = __DIR__ . '/../uploads/bukti_pembayaran/';
    
    // Create directory if not exists
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    
    // Validate file
    $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'application/pdf'];
    $max_size = 5 * 1024 * 1024; // 5MB
    
    if (!in_array($file['type'], $allowed_types)) {
        return ['success' => false, 'message' => 'Tipe file tidak diizinkan. Hanya JPG, PNG, atau PDF'];
    }
    
    if ($file['size'] > $max_size) {
        return ['success' => false, 'message' => 'Ukuran file terlalu besar. Maksimal 5MB'];
    }
    
    // Generate unique filename
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = 'bukti_' . $pesanan_id . '_' . time() . '.' . $extension;
    $filepath = $upload_dir . $filename;
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return [
            'success' => true, 
            'message' => 'File berhasil diupload',
            'filename' => $filename,
            'filepath' => 'uploads/bukti_pembayaran/' . $filename
        ];
    } else {
        return ['success' => false, 'message' => 'Gagal mengupload file'];
    }
}

/**
 * Get pembayaran statistics
 */
function getPembayaranStatistics() {
    global $pdo;
    
    try {
        // Total pembayaran
        $totalStmt = $pdo->query("SELECT COUNT(*) as total FROM pembayaran");
        $total = $totalStmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Pembayaran menunggu
        $menungguStmt = $pdo->query("SELECT COUNT(*) as total FROM pembayaran WHERE status = 'menunggu'");
        $menunggu = $menungguStmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Pembayaran valid
        $validStmt = $pdo->query("SELECT COUNT(*) as total FROM pembayaran WHERE status = 'valid'");
        $valid = $validStmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Pembayaran tidak valid
        $tidakValidStmt = $pdo->query("SELECT COUNT(*) as total FROM pembayaran WHERE status = 'tidak_valid'");
        $tidakValid = $tidakValidStmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        return [
            'total_pembayaran' => (int)$total,
            'menunggu' => (int)$menunggu,
            'valid' => (int)$valid,
            'tidak_valid' => (int)$tidakValid
        ];
    } catch (PDOException $e) {
        error_log("Error in getPembayaranStatistics: " . $e->getMessage());
        return [
            'total_pembayaran' => 0,
            'menunggu' => 0,
            'valid' => 0,
            'tidak_valid' => 0
        ];
    }
}

/**
 * Helper functions for formatting
 */
function formatTanggalIndo($date) {
    $bulan = [
        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
        5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
        9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
    ];
    
    $timestamp = strtotime($date);
    $d = date('d', $timestamp);
    $m = date('n', $timestamp);
    $y = date('Y', $timestamp);
    
    return $d . ' ' . $bulan[$m] . ' ' . $y;
}

function formatJam($time) {
    return date('H:i', strtotime($time));
}
?>