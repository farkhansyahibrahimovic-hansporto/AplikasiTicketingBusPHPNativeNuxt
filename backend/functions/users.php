<?php
/**
 * Users Functions
 * Helper functions untuk mengelola data users (pelanggan)
 */

/**
 * Get all users (pelanggan only) with pagination and filters
 */
function getAllUsers($params = []) {
    global $pdo;
    
    $sort_by = $params['sort_by'] ?? 'id';
    $sort_order = $params['sort_order'] ?? 'DESC';
    $limit = $params['limit'] ?? 10;
    $offset = $params['offset'] ?? 0;
    $search = $params['search'] ?? '';
    
    $sql = "
        SELECT 
            id,
            nama,
            email,
            role,
            created_at
        FROM users
        WHERE role = 'pelanggan'
    ";
    
    $where_params = [];
    
    if (!empty($search)) {
        $sql .= " AND (
            LOWER(nama) LIKE LOWER(?) OR 
            LOWER(email) LIKE LOWER(?)
        )";
        $search_param = "%$search%";
        $where_params = [$search_param, $search_param];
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
        error_log("Error in getAllUsers: " . $e->getMessage());
        return [];
    }
}

/**
 * Get total count of users (pelanggan only)
 */
function getTotalUsers($search = '') {
    global $pdo;
    
    $sql = "SELECT COUNT(*) as total FROM users WHERE role = 'pelanggan'";
    $params = [];
    
    if (!empty($search)) {
        $sql .= " AND (
            LOWER(nama) LIKE LOWER(?) OR 
            LOWER(email) LIKE LOWER(?)
        )";
        $search_param = "%$search%";
        $params = [$search_param, $search_param];
    }
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetch(PDO::FETCH_ASSOC)['total'];
    } catch (PDOException $e) {
        error_log("Error in getTotalUsers: " . $e->getMessage());
        return 0;
    }
}

/**
 * Get user by ID (pelanggan only)
 */
function getUserById($id) {
    global $pdo;
    
    $sql = "
        SELECT 
            id,
            nama,
            email,
            role,
            created_at
        FROM users
        WHERE id = ? AND role = 'pelanggan'
    ";
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error in getUserById: " . $e->getMessage());
        return false;
    }
}

/**
 * Create new user (pelanggan)
 */
function createUser($data) {
    global $pdo;
    
    // Hash password
    $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
    
    $sql = "
        INSERT INTO users (nama, email, password, role)
        VALUES (?, ?, ?, 'pelanggan')
    ";
    
    try {
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            $data['nama'],
            $data['email'],
            $hashedPassword
        ]);
        
        return $result ? $pdo->lastInsertId() : false;
    } catch (PDOException $e) {
        error_log("Error in createUser: " . $e->getMessage());
        
        // Check for duplicate email
        if ($e->getCode() == 23505) { // PostgreSQL unique violation
            return 'DUPLICATE_EMAIL';
        }
        
        return false;
    }
}

/**
 * Update user (pelanggan only)
 */
function updateUser($id, $data) {
    global $pdo;
    
    // Check if user is pelanggan
    $user = getUserById($id);
    if (!$user) {
        return 'NOT_FOUND';
    }
    
    // Build update query
    $sql = "UPDATE users SET nama = ?, email = ?";
    $params = [$data['nama'], $data['email']];
    
    // Only update password if provided
    if (!empty($data['password'])) {
        $sql .= ", password = ?";
        $params[] = password_hash($data['password'], PASSWORD_DEFAULT);
    }
    
    $sql .= " WHERE id = ? AND role = 'pelanggan'";
    $params[] = $id;
    
    try {
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute($params);
        return $result ? true : false;
    } catch (PDOException $e) {
        error_log("Error in updateUser: " . $e->getMessage());
        
        // Check for duplicate email
        if ($e->getCode() == 23505) {
            return 'DUPLICATE_EMAIL';
        }
        
        return false;
    }
}

/**
 * Delete user (pelanggan only)
 */
function deleteUser($id) {
    global $pdo;
    
    // Check if user is pelanggan
    $user = getUserById($id);
    if (!$user) {
        return ['success' => false, 'message' => 'User tidak ditemukan atau bukan pelanggan'];
    }
    
    // Check if user has any pesanan (orders)
    $checkSql = "SELECT COUNT(*) as count FROM pesanan WHERE user_id = ?";
    $checkStmt = $pdo->prepare($checkSql);
    $checkStmt->execute([$id]);
    $result = $checkStmt->fetch(PDO::FETCH_ASSOC);
    
    if ($result['count'] > 0) {
        return ['success' => false, 'message' => 'User tidak dapat dihapus karena memiliki riwayat pesanan'];
    }
    
    $sql = "DELETE FROM users WHERE id = ? AND role = 'pelanggan'";
    
    try {
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([$id]);
        return ['success' => $result, 'message' => $result ? 'User berhasil dihapus' : 'Gagal menghapus user'];
    } catch (PDOException $e) {
        error_log("Error in deleteUser: " . $e->getMessage());
        return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
    }
}

/**
 * Get user statistics
 */
function getUserStatistics() {
    global $pdo;
    
    try {
        // Total pelanggan
        $totalStmt = $pdo->query("SELECT COUNT(*) as total FROM users WHERE role = 'pelanggan'");
        $total = $totalStmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Pelanggan baru (bulan ini)
        $newStmt = $pdo->query("
            SELECT COUNT(*) as total 
            FROM users 
            WHERE role = 'pelanggan' 
            AND DATE_TRUNC('month', created_at) = DATE_TRUNC('month', CURRENT_DATE)
        ");
        $newUsers = $newStmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Pelanggan aktif (yang pernah pesan dalam 30 hari terakhir)
        $activeStmt = $pdo->query("
            SELECT COUNT(DISTINCT user_id) as total 
            FROM pesanan 
            WHERE user_id IN (SELECT id FROM users WHERE role = 'pelanggan')
            AND created_at >= CURRENT_DATE - INTERVAL '30 days'
        ");
        $activeUsers = $activeStmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Total admin (untuk info)
        $adminStmt = $pdo->query("SELECT COUNT(*) as total FROM users WHERE role = 'admin'");
        $totalAdmin = $adminStmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        return [
            'total_pelanggan' => (int)$total,
            'pelanggan_baru' => (int)$newUsers,
            'pelanggan_aktif' => (int)$activeUsers,
            'total_admin' => (int)$totalAdmin
        ];
    } catch (PDOException $e) {
        error_log("Error in getUserStatistics: " . $e->getMessage());
        return [
            'total_pelanggan' => 0,
            'pelanggan_baru' => 0,
            'pelanggan_aktif' => 0,
            'total_admin' => 0
        ];
    }
}

/**
 * Check if email already exists
 */
function checkEmailExists($email, $exclude_id = null) {
    global $pdo;
    
    $sql = "SELECT COUNT(*) as count FROM users WHERE LOWER(email) = LOWER(?)";
    $params = [$email];
    
    if ($exclude_id) {
        $sql .= " AND id != ?";
        $params[] = $exclude_id;
    }
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'] > 0;
    } catch (PDOException $e) {
        error_log("Error in checkEmailExists: " . $e->getMessage());
        return false;
    }
}

/**
 * Validate email format
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate password strength
 */
function validatePassword($password) {
    // Minimum 8 karakter
    if (strlen($password) < 8) {
        return ['valid' => false, 'message' => 'Password minimal 8 karakter'];
    }
    
    // Harus ada huruf dan angka
    if (!preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
        return ['valid' => false, 'message' => 'Password harus mengandung huruf dan angka'];
    }
    
    return ['valid' => true, 'message' => 'Password valid'];
}

/**
 * Format tanggal untuk display Indonesia
 */
function formatTanggalUsers($date) {
    if (!$date) return '-';
    
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    
    $timestamp = strtotime($date);
    $day = date('d', $timestamp);
    $month = (int)date('m', $timestamp);
    $year = date('Y', $timestamp);
    $time = date('H:i', $timestamp);
    
    return $day . ' ' . $bulan[$month] . ' ' . $year . ' - ' . $time;
}

/**
 * Get user order count
 */
function getUserOrderCount($user_id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM pesanan WHERE user_id = ?");
        $stmt->execute([$user_id]);
        return (int)$stmt->fetch(PDO::FETCH_ASSOC)['total'];
    } catch (PDOException $e) {
        error_log("Error in getUserOrderCount: " . $e->getMessage());
        return 0;
    }
}

/**
 * Sanitize input
 */
function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}
?>