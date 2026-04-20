<?php
/**
 * Bus Kelas Functions
 * PT ANGKUTAN ABC
 * Fungsi-fungsi untuk mengelola data kelas bus
 */

require_once __DIR__ . '/../config/database.php';

/**
 * Get all bus kelas
 * @return array
 */
function getAllBusKelas() {
    global $pdo;
    try {
        $stmt = $pdo->query("SELECT * FROM bus_kelas ORDER BY nama_kelas ASC");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error getting bus kelas: " . $e->getMessage());
        return [];
    }
}

/**
 * Get bus kelas by ID
 * @param int $id
 * @return array|false
 */
function getBusKelasById($id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT * FROM bus_kelas WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Error getting bus kelas by ID: " . $e->getMessage());
        return false;
    }
}

/**
 * Create new bus kelas
 * @param string $nama_kelas
 * @param float $harga_tambahan
 * @return bool|int Returns last insert ID on success, false on failure
 */
function createBusKelas($nama_kelas, $harga_tambahan) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            INSERT INTO bus_kelas (nama_kelas, harga_tambahan)
            VALUES (?, ?)
        ");
        $stmt->execute([trim($nama_kelas), $harga_tambahan]);
        return $pdo->lastInsertId();
    } catch (PDOException $e) {
        error_log("Error creating bus kelas: " . $e->getMessage());
        return false;
    }
}

/**
 * Update bus kelas
 * @param int $id
 * @param string $nama_kelas
 * @param float $harga_tambahan
 * @return bool
 */
function updateBusKelas($id, $nama_kelas, $harga_tambahan) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            UPDATE bus_kelas 
            SET nama_kelas = ?, 
                harga_tambahan = ?
            WHERE id = ?
        ");
        return $stmt->execute([trim($nama_kelas), $harga_tambahan, $id]);
    } catch (PDOException $e) {
        error_log("Error updating bus kelas: " . $e->getMessage());
        return false;
    }
}

/**
 * Delete bus kelas
 * @param int $id
 * @return bool|string Returns true on success, error message string on failure
 */
function deleteBusKelas($id) {
    global $pdo;
    
    if (!$id || $id <= 0) {
        return "ID tidak valid";
    }
    
    try {
        // Make sure no transaction is active
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        
        // Check if bus kelas is being used (only if bus table exists)
        try {
            $checkStmt = $pdo->prepare("SELECT COUNT(*) as total FROM bus WHERE id_kelas = ?");
            $checkStmt->execute([$id]);
            $result = $checkStmt->fetch(PDO::FETCH_ASSOC);
            $count = $result['total'] ?? 0;
            
            if ($count > 0) {
                return "Kelas ini masih digunakan oleh $count bus. Hapus bus tersebut terlebih dahulu.";
            }
        } catch (PDOException $e) {
            // Table bus might not exist yet, continue with delete
            error_log("Dependency check skipped (table might not exist): " . $e->getMessage());
        }
        
        // Perform delete without explicit transaction
        $deleteStmt = $pdo->prepare("DELETE FROM bus_kelas WHERE id = ?");
        $deleteStmt->execute([$id]);
        
        $rowsAffected = $deleteStmt->rowCount();
        
        if ($rowsAffected > 0) {
            return true;
        } else {
            return "Data tidak ditemukan atau sudah dihapus sebelumnya";
        }
        
    } catch (PDOException $e) {
        // Ensure clean state
        if ($pdo->inTransaction()) {
            try {
                $pdo->rollBack();
            } catch (PDOException $rollbackEx) {
                error_log("Rollback failed: " . $rollbackEx->getMessage());
            }
        }
        error_log("Error deleting bus kelas ID $id: " . $e->getMessage());
        return "Gagal menghapus data: " . $e->getMessage();
    }
}

/**
 * Check if bus kelas name exists
 * @param string $nama_kelas
 * @param int|null $exclude_id
 * @return bool
 */
function busKelasExists($nama_kelas, $exclude_id = null) {
    global $pdo;
    try {
        if ($exclude_id) {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM bus_kelas WHERE nama_kelas = ? AND id != ?");
            $stmt->execute([trim($nama_kelas), $exclude_id]);
        } else {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM bus_kelas WHERE nama_kelas = ?");
            $stmt->execute([trim($nama_kelas)]);
        }
        return $stmt->fetchColumn() > 0;
    } catch (PDOException $e) {
        error_log("Error checking bus kelas exists: " . $e->getMessage());
        return false;
    }
}

/**
 * Get total bus kelas count
 * @return int
 */
function getTotalBusKelas() {
    global $pdo;
    try {
        $stmt = $pdo->query("SELECT COUNT(*) FROM bus_kelas");
        return (int)$stmt->fetchColumn();
    } catch (PDOException $e) {
        error_log("Error getting total bus kelas: " . $e->getMessage());
        return 0;
    }
}

/**
 * Validate bus kelas data
 * @param string $nama_kelas
 * @param float $harga_tambahan
 * @return array ['valid' => bool, 'errors' => array]
 */
function validateBusKelas($nama_kelas, $harga_tambahan) {
    $errors = [];
    
    // Validate nama kelas
    if (empty(trim($nama_kelas))) {
        $errors[] = "Nama kelas tidak boleh kosong";
    } elseif (strlen(trim($nama_kelas)) > 50) {
        $errors[] = "Nama kelas maksimal 50 karakter";
    }
    
    // Validate harga tambahan
    if (!is_numeric($harga_tambahan)) {
        $errors[] = "Harga tambahan harus berupa angka";
    } elseif ($harga_tambahan < 0) {
        $errors[] = "Harga tambahan tidak boleh negatif";
    }
    
    return [
        'valid' => empty($errors),
        'errors' => $errors
    ];
}

/**
 * Format harga to rupiah
 * @param float $amount
 * @return string
 */
function formatRupiah($amount) {
    return 'Rp ' . number_format($amount, 0, ',', '.');
}