<?php
/**
 * Pesanan Functions
 * Helper functions untuk mengelola data pesanan
 */

/**
 * Get all pesanan with pagination and filters
 */
function getAllPesanan($params = []) {
    global $pdo;
    
    $sort_by = $params['sort_by'] ?? 'p.created_at';
    $sort_order = $params['sort_order'] ?? 'DESC';
    $limit = $params['limit'] ?? 10;
    $offset = $params['offset'] ?? 0;
    $search = $params['search'] ?? '';
    $status = $params['status'] ?? '';
    $user_id = $params['user_id'] ?? null;
    
    $sql = "
        SELECT 
            p.id,
            p.user_id,
            p.jadwal_id,
            p.jumlah_tiket,
            p.total_harga,
            p.status,
            p.created_at,
            u.nama as nama_pemesan,
            u.email as email_pemesan,
            j.tanggal_berangkat,
            j.jam_berangkat,
            j.harga_tiket,
            b.nama_bus,
            b.nomor_polisi,
            bk.nama_kelas,
            r.kota_asal,
            r.kota_tujuan,
            (SELECT COUNT(*) FROM tiket WHERE pesanan_id = p.id) as jumlah_tiket_created,
            (SELECT status FROM pembayaran WHERE pesanan_id = p.id ORDER BY created_at DESC LIMIT 1) as status_pembayaran
        FROM pesanan p
        JOIN users u ON p.user_id = u.id
        JOIN jadwal j ON p.jadwal_id = j.id
        JOIN bus b ON j.bus_id = b.id
        JOIN bus_kelas bk ON b.kelas_id = bk.id
        JOIN rute r ON j.rute_id = r.id
    ";
    
    $where_conditions = [];
    $where_params = [];
    
    if (!empty($search)) {
        $where_conditions[] = "(
            LOWER(u.nama) LIKE LOWER(?) OR 
            LOWER(u.email) LIKE LOWER(?) OR 
            LOWER(b.nama_bus) LIKE LOWER(?) OR
            LOWER(r.kota_asal) LIKE LOWER(?) OR
            LOWER(r.kota_tujuan) LIKE LOWER(?)
        )";
        $search_param = "%$search%";
        $where_params = array_merge($where_params, [$search_param, $search_param, $search_param, $search_param, $search_param]);
    }
    
    if (!empty($status)) {
        $where_conditions[] = "p.status = ?";
        $where_params[] = $status;
    }
    
    if ($user_id !== null) {
        $where_conditions[] = "p.user_id = ?";
        $where_params[] = $user_id;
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
        error_log("Error in getAllPesanan: " . $e->getMessage());
        return [];
    }
}

/**
 * Get total count of pesanan
 */
function getTotalPesanan($search = '', $status = '', $user_id = null) {
    global $pdo;
    
    $sql = "
        SELECT COUNT(*) as total 
        FROM pesanan p
        JOIN users u ON p.user_id = u.id
        JOIN jadwal j ON p.jadwal_id = j.id
        JOIN bus b ON j.bus_id = b.id
        JOIN rute r ON j.rute_id = r.id
    ";
    
    $where_conditions = [];
    $params = [];
    
    if (!empty($search)) {
        $where_conditions[] = "(
            LOWER(u.nama) LIKE LOWER(?) OR 
            LOWER(u.email) LIKE LOWER(?) OR 
            LOWER(b.nama_bus) LIKE LOWER(?) OR
            LOWER(r.kota_asal) LIKE LOWER(?) OR
            LOWER(r.kota_tujuan) LIKE LOWER(?)
        )";
        $search_param = "%$search%";
        $params = array_merge($params, [$search_param, $search_param, $search_param, $search_param, $search_param]);
    }
    
    if (!empty($status)) {
        $where_conditions[] = "p.status = ?";
        $params[] = $status;
    }
    
    if ($user_id !== null) {
        $where_conditions[] = "p.user_id = ?";
        $params[] = $user_id;
    }
    
    if (!empty($where_conditions)) {
        $sql .= " WHERE " . implode(" AND ", $where_conditions);
    }
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetch(PDO::FETCH_ASSOC)['total'];
    } catch (PDOException $e) {
        error_log("Error in getTotalPesanan: " . $e->getMessage());
        return 0;
    }
}

/**
 * Get pesanan by ID with full details
 */
function getPesananById($id) {
    global $pdo;
    
    $sql = "
        SELECT 
            p.*,
            u.nama as nama_pemesan,
            u.email as email_pemesan,
            u.role as role_pemesan,
            j.tanggal_berangkat,
            j.jam_berangkat,
            j.harga_tiket,
            b.nama_bus,
            b.nomor_polisi,
            b.kapasitas,
            bk.nama_kelas,
            bk.harga_tambahan,
            r.kota_asal,
            r.kota_tujuan,
            r.jarak_km,
            r.harga_dasar
        FROM pesanan p
        JOIN users u ON p.user_id = u.id
        JOIN jadwal j ON p.jadwal_id = j.id
        JOIN bus b ON j.bus_id = b.id
        JOIN bus_kelas bk ON b.kelas_id = bk.id
        JOIN rute r ON j.rute_id = r.id
        WHERE p.id = ?
    ";
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        $pesanan = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($pesanan) {
            // Get tiket details
            $pesanan['tiket'] = getTiketByPesananId($id);
            
            // Get ALL pembayaran records (not just latest)
            $pembayaranSql = "SELECT * FROM pembayaran WHERE pesanan_id = ? ORDER BY created_at DESC";
            $pembayaranStmt = $pdo->prepare($pembayaranSql);
            $pembayaranStmt->execute([$id]);
            $pembayaran_list = $pembayaranStmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Format pembayaran with created_at_formatted
            $formatted_pembayaran = [];
            foreach ($pembayaran_list as $pb) {
                $formatted_pembayaran[] = [
                    'id' => (int)$pb['id'],
                    'pesanan_id' => (int)$pb['pesanan_id'],
                    'bukti_pembayaran' => $pb['bukti_pembayaran'],
                    'status' => $pb['status'],
                    'created_at' => $pb['created_at'],
                    'created_at_formatted' => date('d M Y H:i', strtotime($pb['created_at']))
                ];
            }
            
            $pesanan['pembayaran'] = $formatted_pembayaran;
        }
        
        return $pesanan;
    } catch (PDOException $e) {
        error_log("Error in getPesananById: " . $e->getMessage());
        return false;
    }
}

/**
 * Create new pesanan
 */
function createPesanan($user_id, $jadwal_id, $jumlah_tiket, $penumpang) {
    global $pdo;
    
    try {
        // Validasi input
        if (!$user_id || !$jadwal_id || !$jumlah_tiket || !is_array($penumpang)) {
            error_log("createPesanan - Invalid input parameters");
            return [
                'success' => false,
                'message' => 'Parameter tidak valid'
            ];
        }
        
        // Get harga tiket from jadwal
        $jadwalSql = "SELECT harga_tiket FROM jadwal WHERE id = ?";
        $jadwalStmt = $pdo->prepare($jadwalSql);
        $jadwalStmt->execute([$jadwal_id]);
        $jadwalData = $jadwalStmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$jadwalData) {
            return [
                'success' => false,
                'message' => 'Jadwal tidak ditemukan'
            ];
        }
        
        $harga_tiket = $jadwalData['harga_tiket'];
        $total_harga = $harga_tiket * $jumlah_tiket;
        
        // Check seat availability
        $seatCheck = checkSeatAvailability($jadwal_id, $jumlah_tiket);
        if (!$seatCheck['available']) {
            return [
                'success' => false,
                'message' => $seatCheck['message']
            ];
        }
        
        $pdo->beginTransaction();
        
        // Insert pesanan
        $sql = "
            INSERT INTO pesanan (user_id, jadwal_id, jumlah_tiket, total_harga, status)
            VALUES (?, ?, ?, ?, 'pending')
        ";
        
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            $user_id,
            $jadwal_id,
            $jumlah_tiket,
            $total_harga
        ]);
        
        if (!$result) {
            throw new Exception("Gagal membuat pesanan");
        }
        
        $pesanan_id = $pdo->lastInsertId();
        
        // Create tiket for each passenger
        foreach ($penumpang as $index => $passenger) {
            // Validasi data penumpang
            if (!isset($passenger['nama']) || empty(trim($passenger['nama']))) {
                throw new Exception("Nama penumpang tidak boleh kosong");
            }
            
            $kode_tiket = generateKodeTiket($pesanan_id, $index + 1);
            
            $tiketSql = "
                INSERT INTO tiket (pesanan_id, kode_tiket, nama_penumpang, nomor_kursi, status)
                VALUES (?, ?, ?, ?, 'aktif')
            ";
            
            $tiketStmt = $pdo->prepare($tiketSql);
            $tiketStmt->execute([
                $pesanan_id,
                $kode_tiket,
                trim($passenger['nama']),
                !empty($passenger['nomor_kursi']) ? $passenger['nomor_kursi'] : null
            ]);
        }
        
        $pdo->commit();
        
        return [
            'success' => true,
            'message' => 'Pesanan berhasil dibuat',
            'data' => [
                'pesanan_id' => $pesanan_id,
                'total_harga' => $total_harga,
                'jumlah_tiket' => $jumlah_tiket
            ]
        ];
        
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log("Error in createPesanan: " . $e->getMessage());
        return [
            'success' => false,
            'message' => $e->getMessage()
        ];
    }
}

/**
 * Update pesanan status
 */
function updatePesananStatus($id, $status) {
    global $pdo;
    
    $allowed_status = ['pending', 'approved', 'rejected'];
    if (!in_array($status, $allowed_status)) {
        return false;
    }
    
    $sql = "UPDATE pesanan SET status = ? WHERE id = ?";
    
    try {
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([$status, $id]);
        
        // If rejected, update tiket status to 'batal'
        if ($result && $status === 'rejected') {
            $tiketSql = "UPDATE tiket SET status = 'batal' WHERE pesanan_id = ?";
            $tiketStmt = $pdo->prepare($tiketSql);
            $tiketStmt->execute([$id]);
        }
        
        return $result;
    } catch (PDOException $e) {
        error_log("Error in updatePesananStatus: " . $e->getMessage());
        return false;
    }
}

/**
 * Check seat availability
 */
function checkSeatAvailability($jadwal_id, $jumlah_tiket) {
    global $pdo;
    
    // Get bus capacity
    $sql = "
        SELECT b.kapasitas
        FROM jadwal j
        JOIN bus b ON j.bus_id = b.id
        WHERE j.id = ?
    ";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$jadwal_id]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$result) {
        return ['available' => false, 'message' => 'Jadwal tidak ditemukan'];
    }
    
    $kapasitas = (int)$result['kapasitas'];
    
    // Count booked seats
    $countSql = "
        SELECT COUNT(*) as booked
        FROM tiket t
        JOIN pesanan p ON t.pesanan_id = p.id
        WHERE p.jadwal_id = ? 
        AND t.status IN ('aktif', 'digunakan')
    ";
    
    $countStmt = $pdo->prepare($countSql);
    $countStmt->execute([$jadwal_id]);
    $countResult = $countStmt->fetch(PDO::FETCH_ASSOC);
    
    $booked = (int)$countResult['booked'];
    $available_seats = $kapasitas - $booked;
    
    if ($available_seats < $jumlah_tiket) {
        return [
            'available' => false, 
            'message' => "Kursi tersedia hanya $available_seats, Anda memesan $jumlah_tiket",
            'available_seats' => $available_seats,
            'capacity' => $kapasitas,
            'booked' => $booked
        ];
    }
    
    return [
        'available' => true, 
        'message' => 'Kursi tersedia',
        'available_seats' => $available_seats,
        'capacity' => $kapasitas,
        'booked' => $booked
    ];
}

/**
 * Get booked seats for a jadwal
 */
function getBookedSeats($jadwal_id) {
    global $pdo;
    
    $sql = "
        SELECT DISTINCT t.nomor_kursi
        FROM tiket t
        JOIN pesanan p ON t.pesanan_id = p.id
        WHERE p.jadwal_id = ? 
        AND t.status IN ('aktif', 'digunakan')
        AND t.nomor_kursi IS NOT NULL
        ORDER BY t.nomor_kursi
    ";
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$jadwal_id]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    } catch (PDOException $e) {
        error_log("Error in getBookedSeats: " . $e->getMessage());
        return [];
    }
}

/**
 * Generate unique ticket code
 */
function generateKodeTiket($pesanan_id, $ticket_number) {
    $date = date('Ymd');
    return "TIK-{$date}-{$pesanan_id}-{$ticket_number}";
}

/**
 * Get tiket by pesanan ID
 */
function getTiketByPesananId($pesanan_id) {
    global $pdo;
    
    $sql = "SELECT * FROM tiket WHERE pesanan_id = ? ORDER BY id";
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$pesanan_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error in getTiketByPesananId: " . $e->getMessage());
        return [];
    }
}


function getPesananStatistics() {
    global $pdo;
    
    try {
        // Total pesanan
        $totalStmt = $pdo->query("SELECT COUNT(*) as total FROM pesanan");
        $total = $totalStmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Pesanan pending
        $pendingStmt = $pdo->query("SELECT COUNT(*) as total FROM pesanan WHERE status = 'pending'");
        $pending = $pendingStmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Pesanan approved
        $approvedStmt = $pdo->query("SELECT COUNT(*) as total FROM pesanan WHERE status = 'approved'");
        $approved = $approvedStmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Pesanan rejected
        $rejectedStmt = $pdo->query("SELECT COUNT(*) as total FROM pesanan WHERE status = 'rejected'");
        $rejected = $rejectedStmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Total revenue (from approved orders)
        $revenueStmt = $pdo->query("SELECT COALESCE(SUM(total_harga), 0) as total FROM pesanan WHERE status = 'approved'");
        $revenue = $revenueStmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        return [
            'total_pesanan' => (int)$total,
            'pending' => (int)$pending,
            'approved' => (int)$approved,
            'rejected' => (int)$rejected,
            'total_revenue' => (float)$revenue
        ];
    } catch (PDOException $e) {
        error_log("Error in getPesananStatistics: " . $e->getMessage());
        return [
            'total_pesanan' => 0,
            'pending' => 0,
            'approved' => 0,
            'rejected' => 0,
            'total_revenue' => 0
        ];
    }
}

/**
 * Format currency
 */
function formatRupiahPesanan($amount) {
    return 'Rp ' . number_format($amount, 0, ',', '.');
}
?>