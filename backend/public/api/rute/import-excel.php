<?php
/**
 * Rute - Import Excel API
 * File: public/api/rute/import-excel.php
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

    $tempFile = $tempDir . uniqid('rute_', true) . '.' . $ext;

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
        'Kota Asal' => 'kota_asal',
        'Kota Tujuan' => 'kota_tujuan',
        'Jarak KM' => 'jarak_km',
        'Harga Dasar' => 'harga_dasar'
    ];

    /* ================= VALIDATOR ================= */
    $validator = function (array $data, int $row) use ($pdo) {
        // Required fields
        $check = validateRequired(
            $data,
            ['kota_asal', 'kota_tujuan', 'jarak_km', 'harga_dasar'],
            [
                'kota_asal' => 'Kota Asal',
                'kota_tujuan' => 'Kota Tujuan',
                'jarak_km' => 'Jarak KM',
                'harga_dasar' => 'Harga Dasar'
            ]
        );

        if ($check !== true) {
            return $check;
        }

        // Validate kota asal & tujuan tidak sama
        if (strtolower(trim($data['kota_asal'])) === strtolower(trim($data['kota_tujuan']))) {
            return 'Kota Asal dan Kota Tujuan tidak boleh sama';
        }

        // Validate jarak_km (numeric)
        $cleanJarak = cleanNumeric($data['jarak_km']);
        if (!is_numeric($cleanJarak) || $cleanJarak <= 0) {
            return 'Jarak KM harus berupa angka positif';
        }

        // Validate harga_dasar (numeric)
        $cleanHarga = cleanNumeric($data['harga_dasar']);
        if (!is_numeric($cleanHarga) || $cleanHarga <= 0) {
            return 'Harga Dasar harus berupa angka positif';
        }

        return true;
    };

    /* ================= PROCESSOR ================= */
    $processor = function (array $data, int $row) use ($pdo) {
        try {
            $pdo->beginTransaction();

            $kota_asal = trim($data['kota_asal']);
            $kota_tujuan = trim($data['kota_tujuan']);
            $jarak_km = (int) cleanNumeric($data['jarak_km']);
            $harga_dasar = (float) cleanNumeric($data['harga_dasar']);

            // Check duplicate rute
            $check = $pdo->prepare(
                "SELECT id FROM rute 
                 WHERE LOWER(kota_asal) = LOWER(:kota_asal) 
                 AND LOWER(kota_tujuan) = LOWER(:kota_tujuan)"
            );
            $check->execute([
                ':kota_asal' => $kota_asal,
                ':kota_tujuan' => $kota_tujuan
            ]);

            if ($check->fetch()) {
                $pdo->rollBack();
                return "Rute dari '{$kota_asal}' ke '{$kota_tujuan}' sudah ada di database";
            }

            // Insert data
            $stmt = $pdo->prepare(
                "INSERT INTO rute (kota_asal, kota_tujuan, jarak_km, harga_dasar)
                 VALUES (:kota_asal, :kota_tujuan, :jarak_km, :harga_dasar)"
            );

            $ok = $stmt->execute([
                ':kota_asal' => $kota_asal,
                ':kota_tujuan' => $kota_tujuan,
                ':jarak_km' => $jarak_km,
                ':harga_dasar' => $harga_dasar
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
            error_log("Import Rute row {$row}: " . $e->getMessage());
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
        ]
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

} catch (Throwable $e) {
    error_log("Import error: " . $e->getMessage() . "\n" . $e->getTraceAsString());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Server error: ' . $e->getMessage()
    ]);
}