<?php
/**
 * Jadwal - Import Excel API
 * File: public/api/jadwal/import-excel.php
 * 
 * Format Excel yang dibutuhkan:
 * - Bus ID: ID bus yang sudah ada di database
 * - Rute ID: ID rute yang sudah ada di database
 * - Tanggal Berangkat: Format YYYY-MM-DD atau DD/MM/YYYY
 * - Jam Berangkat: Format HH:MM
 * - Harga Tiket: Angka tanpa pemisah ribuan
 */

header('Access-Control-Allow-Origin: http://localhost:3000');
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Session-ID');
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit(0);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method not allowed'
    ]);
    exit;
}

try {
    require_once __DIR__ . '/../../../config/database.php';
    require_once __DIR__ . '/../../../functions/import_excel.php';

    /* ================= FILE VALIDATION ================= */
    if (
        !isset($_FILES['file']) ||
        $_FILES['file']['error'] !== UPLOAD_ERR_OK
    ) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'File tidak ditemukan atau gagal diupload. Error code: ' . ($_FILES['file']['error'] ?? 'unknown')
        ]);
        exit;
    }

    $file = $_FILES['file'];
    $ext  = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, ['xlsx', 'xls'])) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Format file harus Excel (.xlsx atau .xls). File yang diupload: ' . $file['name']
        ]);
        exit;
    }

    /* ================= TEMP FILE ================= */
    $tempDir = __DIR__ . '/../../../temp/';
    if (!is_dir($tempDir)) {
        if (!mkdir($tempDir, 0777, true)) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Gagal membuat direktori temp'
            ]);
            exit;
        }
    }

    $tempFile = $tempDir . uniqid('jadwal_', true) . '.' . $ext;

    if (!move_uploaded_file($file['tmp_name'], $tempFile)) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Gagal menyimpan file sementara'
        ]);
        exit;
    }

    /* ================= COLUMN MAP ================= */
    $columnMapping = [
        'Bus ID' => 'bus_id',
        'Rute ID' => 'rute_id',
        'Tanggal Berangkat' => 'tanggal_berangkat',
        'Jam Berangkat' => 'jam_berangkat',
        'Harga Tiket' => 'harga_tiket'
    ];

    /* ================= VALIDATOR ================= */
    $validator = function (array $data, int $row) use ($pdo) {
        // Required fields
        $check = validateRequired(
            $data,
            ['bus_id', 'rute_id', 'tanggal_berangkat', 'jam_berangkat', 'harga_tiket'],
            [
                'bus_id' => 'Bus ID',
                'rute_id' => 'Rute ID',
                'tanggal_berangkat' => 'Tanggal Berangkat',
                'jam_berangkat' => 'Jam Berangkat',
                'harga_tiket' => 'Harga Tiket'
            ]
        );

        if ($check !== true) {
            return $check;
        }

        // Validate bus_id (numeric)
        $cleanBusId = cleanNumeric($data['bus_id']);
        if (!is_numeric($cleanBusId) || $cleanBusId <= 0) {
            return 'Bus ID harus berupa angka positif';
        }

        // Check if bus exists
        $stmt = $pdo->prepare("SELECT id FROM bus WHERE id = :id");
        $stmt->execute([':id' => (int)$cleanBusId]);
        if (!$stmt->fetch()) {
            return "Bus ID {$cleanBusId} tidak ditemukan";
        }

        // Validate rute_id (numeric)
        $cleanRuteId = cleanNumeric($data['rute_id']);
        if (!is_numeric($cleanRuteId) || $cleanRuteId <= 0) {
            return 'Rute ID harus berupa angka positif';
        }

        // Check if rute exists
        $stmt = $pdo->prepare("SELECT id FROM rute WHERE id = :id");
        $stmt->execute([':id' => (int)$cleanRuteId]);
        if (!$stmt->fetch()) {
            return "Rute ID {$cleanRuteId} tidak ditemukan";
        }

        // Validate and normalize date
        $tanggal = trim($data['tanggal_berangkat']);
        
        // Try different date formats
        $dateFormats = ['Y-m-d', 'd/m/Y', 'd-m-Y'];
        $validDate = null;
        
        foreach ($dateFormats as $format) {
            $date = DateTime::createFromFormat($format, $tanggal);
            if ($date && $date->format($format) === $tanggal) {
                $validDate = $date->format('Y-m-d');
                break;
            }
        }
        
        if (!$validDate) {
            return 'Format tanggal tidak valid (gunakan YYYY-MM-DD atau DD/MM/YYYY)';
        }
        
        // Check if date is not in the past
        $today = new DateTime();
        $today->setTime(0, 0, 0);
        $checkDate = new DateTime($validDate);
        
        if ($checkDate < $today) {
            return 'Tanggal berangkat tidak boleh di masa lalu';
        }

        // Validate time format
        $jam = trim($data['jam_berangkat']);
        if (!preg_match('/^([0-1][0-9]|2[0-3]):[0-5][0-9](:[0-5][0-9])?$/', $jam)) {
            return 'Format jam tidak valid (gunakan HH:MM)';
        }
        
        // Normalize time to HH:MM:SS
        if (strlen($jam) === 5) {
            $jam .= ':00';
        }

        // Validate harga_tiket (numeric)
        $cleanHarga = cleanNumeric($data['harga_tiket']);
        if (!is_numeric($cleanHarga) || $cleanHarga <= 0) {
            return 'Harga tiket harus berupa angka positif';
        }

        // Check for duplicate schedule (same bus, date, time)
        $stmt = $pdo->prepare("
            SELECT id FROM jadwal 
            WHERE bus_id = :bus_id 
            AND tanggal_berangkat = :tanggal 
            AND jam_berangkat = :jam
        ");
        $stmt->execute([
            ':bus_id' => (int)$cleanBusId,
            ':tanggal' => $validDate,
            ':jam' => $jam
        ]);
        
        if ($stmt->fetch()) {
            return "Bus ID {$cleanBusId} sudah terjadwal pada tanggal {$validDate} jam {$jam}";
        }

        // Validate minimum price
        $stmt = $pdo->prepare("
            SELECT 
                r.harga_dasar,
                bk.harga_tambahan
            FROM rute r
            CROSS JOIN bus b
            LEFT JOIN bus_kelas bk ON b.kelas_id = bk.id
            WHERE r.id = :rute_id AND b.id = :bus_id
        ");
        $stmt->execute([
            ':rute_id' => (int)$cleanRuteId,
            ':bus_id' => (int)$cleanBusId
        ]);
        $priceData = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($priceData) {
            $minimumPrice = $priceData['harga_dasar'] + ($priceData['harga_tambahan'] ?? 0);
            
            if ($cleanHarga < $minimumPrice) {
                return 'Harga tiket minimal Rp ' . number_format($minimumPrice, 0, ',', '.') . 
                       ' (Harga Dasar: Rp ' . number_format($priceData['harga_dasar'], 0, ',', '.') . 
                       ' + Harga Tambahan: Rp ' . number_format($priceData['harga_tambahan'] ?? 0, 0, ',', '.') . ')';
            }
        }

        return true;
    };

    /* ================= PROCESSOR ================= */
    $processor = function (array $data, int $row) use ($pdo) {
        try {
            $pdo->beginTransaction();

            $bus_id = (int) cleanNumeric($data['bus_id']);
            $rute_id = (int) cleanNumeric($data['rute_id']);
            $harga_tiket = (float) cleanNumeric($data['harga_tiket']);
            
            // Normalize date
            $tanggal = trim($data['tanggal_berangkat']);
            $dateFormats = ['Y-m-d', 'd/m/Y', 'd-m-Y'];
            $validDate = null;
            
            foreach ($dateFormats as $format) {
                $date = DateTime::createFromFormat($format, $tanggal);
                if ($date && $date->format($format) === $tanggal) {
                    $validDate = $date->format('Y-m-d');
                    break;
                }
            }
            
            // Normalize time
            $jam = trim($data['jam_berangkat']);
            if (strlen($jam) === 5) {
                $jam .= ':00';
            }

            // Insert data
            $stmt = $pdo->prepare(
                "INSERT INTO jadwal (bus_id, rute_id, tanggal_berangkat, jam_berangkat, harga_tiket)
                 VALUES (:bus_id, :rute_id, :tanggal_berangkat, :jam_berangkat, :harga_tiket)"
            );

            $ok = $stmt->execute([
                ':bus_id' => $bus_id,
                ':rute_id' => $rute_id,
                ':tanggal_berangkat' => $validDate,
                ':jam_berangkat' => $jam,
                ':harga_tiket' => $harga_tiket
            ]);

            if (!$ok) {
                $pdo->rollBack();
                return 'Gagal menyimpan data';
            }

            $pdo->commit();
            return true;

        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log("Import Jadwal row {$row}: " . $e->getMessage());
            return 'Kesalahan database: ' . $e->getMessage();
        }
    };

    /* ================= IMPORT ================= */
    $result = importFromExcel(
        $tempFile,
        $columnMapping,
        $validator,
        $processor
    );

    // cleanup temp file
    if (file_exists($tempFile)) {
        unlink($tempFile);
    }

    /* ================= RESPONSE ================= */
    http_response_code($result['success'] ? 200 : 400);
    echo json_encode([
        'success' => $result['success'],
        'message' => $result['success']
            ? "Import berhasil: {$result['imported']} data berhasil diimport" . ($result['failed'] > 0 ? ", {$result['failed']} data gagal" : "")
            : "Import gagal: {$result['failed']} data gagal, {$result['imported']} data berhasil",
        'data' => [
            'imported' => $result['imported'],
            'failed'   => $result['failed'],
            'errors'   => $result['errors']
        ],
        'note' => 'Format tanggal: YYYY-MM-DD atau DD/MM/YYYY. Format jam: HH:MM. Harga tiket minimal = Harga Dasar Rute + Harga Tambahan Kelas.'
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

} catch (Throwable $e) {
    error_log("Import error: " . $e->getMessage() . "\n" . $e->getTraceAsString());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Server error: ' . $e->getMessage()
    ]);
}