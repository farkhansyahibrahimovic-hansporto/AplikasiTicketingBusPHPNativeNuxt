<?php
/**
 * Bus - Export PDF API
 * File: public/api/bus/export-pdf.php
 */

header('Access-Control-Allow-Origin: http://localhost:3000');
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

try {
    require_once __DIR__ . '/../../../config/database.php';
    require_once __DIR__ . '/../../../functions/export_pdf.php';

    /* ================= FILTER ================= */
    $search = isset($_GET['search']) ? trim($_GET['search']) : '';
    $kelas_id = ($_GET['kelas_id'] ?? '') !== '' ? (int)$_GET['kelas_id'] : null;

    /* ================= QUERY ================= */
    $sql = "
        SELECT 
            b.nama_bus,
            b.nomor_polisi,
            b.kapasitas,
            bk.nama_kelas,
            b.jenis_mesin,
            b.deskripsi,
            b.foto
        FROM bus b
        LEFT JOIN bus_kelas bk ON b.kelas_id = bk.id
        WHERE 1=1
    ";
    $params = [];

    if ($search !== '') {
        $sql .= " AND (
            b.nama_bus LIKE :search OR 
            b.nomor_polisi LIKE :search OR
            b.jenis_mesin LIKE :search OR
            bk.nama_kelas LIKE :search
        )";
        $params[':search'] = "%{$search}%";
    }

    if ($kelas_id !== null) {
        $sql .= " AND b.kelas_id = :kelas_id";
        $params[':kelas_id'] = $kelas_id;
    }

    $sql .= " ORDER BY b.nama_bus ASC";

    $stmt = $pdo->prepare($sql);
    foreach ($params as $key => $val) {
        $stmt->bindValue($key, $val);
    }
    $stmt->execute();

    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!$data) {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'Tidak ada data untuk di-export'
        ]);
        exit;
    }

    /* ================= COLUMNS ================= */
    $no = 0;

    $columns = [
        [
            'header' => 'No',
            'key' => 'no',
            'width' => 12,
            'align' => 'C',
            'formatter' => function () use (&$no) {
                return ++$no;
            }
        ],
        [
            'header' => 'Nama Bus',
            'key' => 'nama_bus',
            'width' => 40,
            'align' => 'L'
        ],
        [
            'header' => 'Nopol',
            'key' => 'nomor_polisi',
            'width' => 28,
            'align' => 'C'
        ],
        [
            'header' => 'Kapasitas',
            'key' => 'kapasitas',
            'width' => 23,
            'align' => 'C',
            'formatter' => function ($value) {
                return $value . ' Kursi';
            }
        ],
        [
            'header' => 'Kelas',
            'key' => 'nama_kelas',
            'width' => 28,
            'align' => 'L'
        ],
        [
            'header' => 'Jenis Mesin',
            'key' => 'jenis_mesin',
            'width' => 32,
            'align' => 'L'
        ],
        [
            'header' => 'Foto',
            'key' => 'foto',
            'width' => 20,
            'align' => 'C',
            'formatter' => function ($value) {
                return $value ? 'Ada' : 'Tidak';
            }
        ]
    ];

    /* ================= OPTIONS ================= */
    $title = 'Laporan Data Bus';
    $filename = 'Data_Bus_' . date('Y-m-d_His');
    
    // Metadata
    $metadata = [
        'Tanggal Export: ' . date('d/m/Y H:i:s'),
        'Total Data: ' . count($data) . ' bus'
    ];
    
    // Add filter info to metadata
    if ($search !== '') {
        $metadata[] = 'Filter Pencarian: ' . $search;
    }
    if ($kelas_id !== null) {
        // Get kelas name
        $kelasStmt = $pdo->prepare("SELECT nama_kelas FROM bus_kelas WHERE id = :id");
        $kelasStmt->execute([':id' => $kelas_id]);
        $kelasName = $kelasStmt->fetchColumn();
        if ($kelasName) {
            $metadata[] = 'Filter Kelas: ' . $kelasName;
        }
    }
    
    // Summary
    $totalKapasitas = array_sum(array_column($data, 'kapasitas'));
    $totalWithFoto = count(array_filter($data, function($item) {
        return !empty($item['foto']);
    }));
    
    $summary = [
        'Total Kapasitas: ' . formatNumberPDF($totalKapasitas) . ' Kursi',
        'Bus dengan Foto: ' . $totalWithFoto . ' dari ' . count($data) . ' bus'
    ];
    
    $options = [
        'orientation' => 'L',      // Landscape karena banyak kolom
        'paper_size' => 'A4',
        'margins' => [15, 10, 20, 10], // [top, right, bottom, left]
        'metadata' => $metadata,
        'summary' => $summary
    ];

    /* ================= EXPORT ================= */
    exportToPDF($data, $columns, $title, $filename, $options);

    exit;

} catch (PDOException $e) {
    error_log('PDF Export DB Error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error'
    ]);
} catch (Throwable $e) {
    error_log('PDF Export Error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Server error: ' . $e->getMessage()
    ]);
}