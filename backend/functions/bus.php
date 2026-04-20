<?php
/**
 * BUS MANAGEMENT FUNCTIONS
 * PT ANGKUTAN ABC - Updated for MySQL
 */

/**
 * Validate bus data
 */
function validateBusData($data, $is_update = false, $bus_id = null) {
    global $pdo;
    $errors = [];
    
    // Validate nama_bus
    if (empty($data['nama_bus'])) {
        $errors[] = "Nama bus harus diisi!";
    } elseif (strlen($data['nama_bus']) > 100) {
        $errors[] = "Nama bus maksimal 100 karakter!";
    }
    
    // Validate nomor_polisi
    if (empty($data['nomor_polisi'])) {
        $errors[] = "Nomor polisi harus diisi!";
    } elseif (strlen($data['nomor_polisi']) > 20) {
        $errors[] = "Nomor polisi maksimal 20 karakter!";
    } elseif (!preg_match('/^[A-Z]{1,2}\s?\d{1,4}\s?[A-Z]{1,3}$/i', $data['nomor_polisi'])) {
        $errors[] = "Format nomor polisi tidak valid! (Contoh: B 1234 ABC)";
    } else {
        // Check if nomor polisi already exists
        if ($is_update && $bus_id) {
            $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM bus WHERE nomor_polisi = ? AND id != ?");
            $stmt->execute([$data['nomor_polisi'], $bus_id]);
        } else {
            $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM bus WHERE nomor_polisi = ?");
            $stmt->execute([$data['nomor_polisi']]);
        }
        
        if ($stmt->fetch()['count'] > 0) {
            $errors[] = "Nomor polisi sudah terdaftar!";
        }
    }
    
    // Validate kapasitas
    if (empty($data['kapasitas'])) {
        $errors[] = "Kapasitas harus diisi!";
    } elseif (!is_numeric($data['kapasitas']) || $data['kapasitas'] < 1) {
        $errors[] = "Kapasitas harus berupa angka positif!";
    } elseif ($data['kapasitas'] > 100) {
        $errors[] = "Kapasitas maksimal 100 kursi!";
    }
    
    // Validate kelas_id
    if (empty($data['kelas_id'])) {
        $errors[] = "Kelas bus harus dipilih!";
    }
    
    // Validate jenis_mesin
    if (empty($data['jenis_mesin'])) {
        $errors[] = "Jenis mesin harus diisi!";
    } elseif (strlen($data['jenis_mesin']) > 50) {
        $errors[] = "Jenis mesin maksimal 50 karakter!";
    }
    
    return $errors;
}

/**
 * Get all buses with kelas information
 */
function getAllBus() {
    global $pdo;
    
    $stmt = $pdo->query("
        SELECT 
            b.*,
            bk.nama_kelas,
            bk.harga_tambahan
        FROM bus b
        LEFT JOIN bus_kelas bk ON b.kelas_id = bk.id
        ORDER BY b.id DESC
    ");
    
    return $stmt->fetchAll();
}

/**
 * Get bus by ID
 */
function getBusById($id) {
    global $pdo;
    
    $stmt = $pdo->prepare("
        SELECT 
            b.*,
            bk.nama_kelas,
            bk.harga_tambahan
        FROM bus b
        LEFT JOIN bus_kelas bk ON b.kelas_id = bk.id
        WHERE b.id = ?
    ");
    
    $stmt->execute([$id]);
    return $stmt->fetch();
}

/**
 * Create new bus
 */
function createBus($data) {
    global $pdo;
    
    $stmt = $pdo->prepare("
        INSERT INTO bus 
        (nama_bus, nomor_polisi, kapasitas, kelas_id, jenis_mesin, deskripsi)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    
    $stmt->execute([
        $data['nama_bus'],
        $data['nomor_polisi'],
        $data['kapasitas'],
        $data['kelas_id'],
        $data['jenis_mesin'],
        $data['deskripsi']
    ]);
    
    return $pdo->lastInsertId();
}

/**
 * Update bus
 */
function updateBus($id, $data) {
    global $pdo;
    
    $stmt = $pdo->prepare("
        UPDATE bus 
        SET nama_bus = ?,
            nomor_polisi = ?,
            kapasitas = ?,
            kelas_id = ?,
            jenis_mesin = ?,
            deskripsi = ?
        WHERE id = ?
    ");
    
    return $stmt->execute([
        $data['nama_bus'],
        $data['nomor_polisi'],
        $data['kapasitas'],
        $data['kelas_id'],
        $data['jenis_mesin'],
        $data['deskripsi'],
        $id
    ]);
}

/**
 * Delete bus
 */
function deleteBus($id) {
    global $pdo;
    
    // Check if being used
    $check = $pdo->prepare("SELECT COUNT(*) as count FROM jadwal WHERE bus_id = ?");
    $check->execute([$id]);
    $result = $check->fetch();
    
    if ($result['count'] > 0) {
        return "Bus tidak dapat dihapus karena sedang digunakan di {$result['count']} jadwal";
    }
    
    $stmt = $pdo->prepare("DELETE FROM bus WHERE id = ?");
    return $stmt->execute([$id]) ? true : false;
}

/**
 * Get total bus count
 */
function getTotalBus() {
    global $pdo;
    $stmt = $pdo->query("SELECT COUNT(*) FROM bus");
    return $stmt->fetchColumn();
}

/**
 * Check if nomor polisi exists
 */
function isNomorPolisiExists($nomor_polisi, $exclude_id = null) {
    global $pdo;
    
    if ($exclude_id) {
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM bus WHERE nomor_polisi = ? AND id != ?");
        $stmt->execute([$nomor_polisi, $exclude_id]);
    } else {
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM bus WHERE nomor_polisi = ?");
        $stmt->execute([$nomor_polisi]);
    }
    
    return $stmt->fetch()['count'] > 0;
}

/**
 * Get bus statistics
 */
function getBusStatistics() {
    global $pdo;
    
    $stmt = $pdo->query("
        SELECT 
            COUNT(*) as total_bus,
            SUM(kapasitas) as total_kapasitas,
            COUNT(DISTINCT kelas_id) as total_kelas
        FROM bus
    ");
    
    return $stmt->fetch();
}

/**
 * Get buses by kelas
 */
function getBusByKelas($kelas_id) {
    global $pdo;
    
    $stmt = $pdo->prepare("
        SELECT * FROM bus 
        WHERE kelas_id = ?
        ORDER BY nama_bus ASC
    ");
    
    $stmt->execute([$kelas_id]);
    return $stmt->fetchAll();
}