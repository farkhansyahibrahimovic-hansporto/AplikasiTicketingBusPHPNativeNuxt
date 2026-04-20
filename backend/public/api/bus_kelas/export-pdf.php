<?php
/**
 * Bus Kelas - Export PDF API
 * File: public/api/bus_kelas/export-pdf.php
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
    $search     = isset($_GET['search']) ? trim($_GET['search']) : '';
    $harga_min  = ($_GET['harga_min'] ?? '') !== '' ? (int)$_GET['harga_min'] : null;
    $harga_max  = ($_GET['harga_max'] ?? '') !== '' ? (int)$_GET['harga_max'] : null;

    /* ================= QUERY ================= */
    $sql = "SELECT nama_kelas, harga_tambahan FROM bus_kelas WHERE 1=1";
    $params = [];

    if ($search !== '') {
        $sql .= " AND nama_kelas LIKE :search";
        $params[':search'] = "%{$search}%";
    }

    if ($harga_min !== null) {
        $sql .= " AND harga_tambahan >= :harga_min";
        $params[':harga_min'] = $harga_min;
    }

    if ($harga_max !== null) {
        $sql .= " AND harga_tambahan <= :harga_max";
        $params[':harga_max'] = $harga_max;
    }

    $sql .= " ORDER BY nama_kelas ASC";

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
            'width' => 15,
            'align' => 'C',
            'formatter' => function () use (&$no) {
                return ++$no;
            }
        ],
        [
            'header' => 'Nama Kelas Bus',
            'key' => 'nama_kelas',
            'align' => 'L'
            // width tidak diset, akan otomatis flex
        ],
        [
            'header' => 'Harga Tambahan',
            'key' => 'harga_tambahan',
            'width' => 50,
            'align' => 'R',
            'formatter' => function ($value) {
                return formatRupiahPDF($value);
            }
        ]
    ];

    /* ================= OPTIONS ================= */
    $title = 'Laporan Data Kelas Bus';
    $filename = 'Data_Kelas_Bus_' . date('Y-m-d_His');
    
    // Metadata
    $metadata = [
        'Tanggal Export: ' . date('d/m/Y H:i:s'),
        'Total Data: ' . count($data) . ' kelas bus'
    ];
    
    // Add filter info to metadata
    if ($search !== '') {
        $metadata[] = 'Filter Pencarian: ' . $search;
    }
    if ($harga_min !== null || $harga_max !== null) {
        $filterText = 'Filter Harga: ';
        if ($harga_min !== null && $harga_max !== null) {
            $filterText .= formatRupiahPDF($harga_min) . ' - ' . formatRupiahPDF($harga_max);
        } elseif ($harga_min !== null) {
            $filterText .= 'Min ' . formatRupiahPDF($harga_min);
        } else {
            $filterText .= 'Max ' . formatRupiahPDF($harga_max);
        }
        $metadata[] = $filterText;
    }
    
    // Summary
    $totalHarga = array_sum(array_column($data, 'harga_tambahan'));
    $summary = [
        'Total Harga Tambahan: ' . formatRupiahPDF($totalHarga)
    ];
    
    $options = [
        'orientation' => 'P',      // Portrait
        'paper_size' => 'A4',
        'margins' => [15, 15, 20, 15], // [top, right, bottom, left]
        'metadata' => $metadata,
        'summary' => $summary
    ];

    /* ================= EXPORT ================= */
    exportToPDF($data, $columns, $title, $filename, $options);

    exit; // hentikan output lain setelah PDF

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