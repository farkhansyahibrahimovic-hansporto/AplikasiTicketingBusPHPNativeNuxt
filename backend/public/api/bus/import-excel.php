<?php
/**
 * Bus - Import Excel API
 * File: public/api/bus/import-excel.php
 * 
 * CATATAN: Field 'foto' bersifat opsional dan tidak wajib ada di Excel.
 * Jika kolom 'Foto' ada di Excel, harus berisi nama file yang sudah ada di folder /uploads/bus/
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

    $tempFile = $tempDir . uniqid('bus_', true) . '.' . $ext;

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
        'Nama Bus' => 'nama_bus',
        'Nomor Polisi' => 'nomor_polisi',
        'Kapasitas' => 'kapasitas',
        'Kelas ID' => 'kelas_id',
        'Jenis Mesin' => 'jenis_mesin',
        'Deskripsi' => 'deskripsi',
        'Foto' => 'foto' // OPSIONAL - jika ada di Excel
    ];

    /* ================= VALIDATOR ================= */
    $validator = function (array $data, int $row) use ($pdo) {
        // Required fields
        $check = validateRequired(
            $data,
            ['nama_bus', 'nomor_polisi', 'kapasitas', 'kelas_id', 'jenis_mesin'],
            [
                'nama_bus' => 'Nama Bus',
                'nomor_polisi' => 'Nomor Polisi',
                'kapasitas' => 'Kapasitas',
                'kelas_id' => 'Kelas ID',
                'jenis_mesin' => 'Jenis Mesin'
            ]
        );

        if ($check !== true) {
            return $check;
        }

        // Validate kapasitas (numeric)
        $cleanKapasitas = cleanNumeric($data['kapasitas']);
        if (!is_numeric($cleanKapasitas) || $cleanKapasitas <= 0) {
            return 'Kapasitas harus berupa angka positif';
        }

        // Validate kelas_id (numeric)
        $cleanKelasId = cleanNumeric($data['kelas_id']);
        if (!is_numeric($cleanKelasId) || $cleanKelasId <= 0) {
            return 'Kelas ID harus berupa angka positif';
        }

        // Check if kelas exists
        $stmt = $pdo->prepare("SELECT id FROM bus_kelas WHERE id = :id");
        $stmt->execute([':id' => (int)$cleanKelasId]);
        if (!$stmt->fetch()) {
            return "Kelas ID {$cleanKelasId} tidak ditemukan";
        }

        // Validate nomor polisi format (basic)
        if (strlen($data['nomor_polisi']) < 5) {
            return 'Nomor Polisi terlalu pendek';
        }

        // Validate foto if exists (OPSIONAL)
        if (isset($data['foto']) && !empty($data['foto'])) {
            $foto_path = __DIR__ . '/../../uploads/bus/' . trim($data['foto']);
            if (!file_exists($foto_path)) {
                return "File foto '{$data['foto']}' tidak ditemukan di folder uploads/bus/";
            }
        }

        return true;
    };

    /* ================= PROCESSOR ================= */
    $processor = function (array $data, int $row) use ($pdo) {
        try {
            $pdo->beginTransaction();

            $nama_bus = trim($data['nama_bus']);
            $nomor_polisi = strtoupper(trim($data['nomor_polisi']));
            $kapasitas = (int) cleanNumeric($data['kapasitas']);
            $kelas_id = (int) cleanNumeric($data['kelas_id']);
            $jenis_mesin = trim($data['jenis_mesin']);
            $deskripsi = trim($data['deskripsi'] ?? '');
            $foto = isset($data['foto']) && !empty($data['foto']) ? trim($data['foto']) : null;

            // Check duplicate nomor polisi
            $check = $pdo->prepare(
                "SELECT id FROM bus WHERE nomor_polisi = :nomor_polisi"
            );
            $check->execute([':nomor_polisi' => $nomor_polisi]);

            if ($check->fetch()) {
                $pdo->rollBack();
                return "Nomor Polisi '{$nomor_polisi}' sudah ada di database";
            }

            // Insert data
            $stmt = $pdo->prepare(
                "INSERT INTO bus (nama_bus, nomor_polisi, kapasitas, kelas_id, jenis_mesin, deskripsi, foto)
                 VALUES (:nama_bus, :nomor_polisi, :kapasitas, :kelas_id, :jenis_mesin, :deskripsi, :foto)"
            );

            $ok = $stmt->execute([
                ':nama_bus' => $nama_bus,
                ':nomor_polisi' => $nomor_polisi,
                ':kapasitas' => $kapasitas,
                ':kelas_id' => $kelas_id,
                ':jenis_mesin' => $jenis_mesin,
                ':deskripsi' => $deskripsi,
                ':foto' => $foto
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
            error_log("Import Bus row {$row}: " . $e->getMessage());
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
        'note' => 'Kolom Foto bersifat opsional. Jika diisi, file foto harus sudah ada di folder /uploads/bus/'
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

} catch (Throwable $e) {
    error_log("Import error: " . $e->getMessage() . "\n" . $e->getTraceAsString());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Server error: ' . $e->getMessage()
    ]);
}