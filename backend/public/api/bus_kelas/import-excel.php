<?php
/**
 * Bus Kelas - Import Excel API
 * File: public/api/bus_kelas/import.php
 */

// ===== CRITICAL: NO OUTPUT BEFORE THIS LINE =====
// Pastikan tidak ada spasi, BOM, atau output apapun sebelum <?php

// CORS Headers - HARUS DI PALING ATAS
header('Access-Control-Allow-Origin: http://localhost:3000');
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Session-ID');
header('Content-Type: application/json; charset=utf-8');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit(0);
}

// Only allow POST method for actual import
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
            'message' => 'File tidak ditemukan atau gagal diupload. Error code: ' . ($_FILES['file']['error'] ?? 'unknown'),
            'debug' => [
                'files_received' => isset($_FILES['file']),
                'error_code' => $_FILES['file']['error'] ?? null,
                'post_data' => !empty($_POST),
                'content_type' => $_SERVER['CONTENT_TYPE'] ?? 'not set'
            ]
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

    $tempFile = $tempDir . uniqid('bus_kelas_', true) . '.' . $ext;

    if (!move_uploaded_file($file['tmp_name'], $tempFile)) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Gagal menyimpan file sementara'
        ]);
        exit;
    }

    /* ================= COLUMN MAP ================= */
    // HARUS sama dengan header Excel
    $columnMapping = [
        'Nama Kelas Bus' => 'nama_kelas',
        'Harga Tambahan' => 'harga_tambahan'
    ];

    /* ================= VALIDATOR ================= */
    $validator = function (array $data, int $row) {

        $check = validateRequired(
            $data,
            ['nama_kelas', 'harga_tambahan'],
            [
                'nama_kelas'     => 'Nama Kelas Bus',
                'harga_tambahan' => 'Harga Tambahan'
            ]
        );

        if ($check !== true) {
            return $check;
        }

        $cleanHarga = cleanNumeric($data['harga_tambahan']);
        if (!is_numeric($cleanHarga) || $cleanHarga < 0) {
            return 'Harga Tambahan harus berupa angka positif';
        }

        return true;
    };

    /* ================= PROCESSOR ================= */
    $processor = function (array $data, int $row) use ($pdo) {
        try {
            $pdo->beginTransaction();

            $nama  = trim($data['nama_kelas']);
            $harga = (int) cleanNumeric($data['harga_tambahan']);

            // Cek duplikat nama kelas
            $check = $pdo->prepare(
                "SELECT id FROM bus_kelas WHERE nama_kelas = :nama"
            );
            $check->execute([':nama' => $nama]);

            if ($check->fetch()) {
                $pdo->rollBack();
                return "Nama kelas '{$nama}' sudah ada di database";
            }

            // Insert data
            $stmt = $pdo->prepare(
                "INSERT INTO bus_kelas (nama_kelas, harga_tambahan)
                 VALUES (:nama, :harga)"
            );

            $ok = $stmt->execute([
                ':nama'  => $nama,
                ':harga' => $harga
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
            error_log("Import Bus Kelas row {$row}: " . $e->getMessage());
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
        'message' => 'Server error: ' . $e->getMessage(),
        'file' => basename($e->getFile()),
        'line' => $e->getLine()
    ]);
}