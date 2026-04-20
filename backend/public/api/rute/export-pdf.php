<?php
/**
 * Rute - Export PDF API
 * File: public/api/rute/export-pdf.php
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
    require_once __DIR__ . '/../../../functions/rute.php';

    /* ================= FILTER ================= */
    $search = isset($_GET['search']) ? trim($_GET['search']) : '';
    $jarak_min = isset($_GET['jarak_min']) && $_GET['jarak_min'] !== '' ? (int)$_GET['jarak_min'] : null;
    $jarak_max = isset($_GET['jarak_max']) && $_GET['jarak_max'] !== '' ? (int)$_GET['jarak_max'] : null;
    $harga_min = isset($_GET['harga_min']) && $_GET['harga_min'] !== '' ? (float)$_GET['harga_min'] : null;
    $harga_max = isset($_GET['harga_max']) && $_GET['harga_max'] !== '' ? (float)$_GET['harga_max'] : null;

    /* ================= QUERY ================= */
    $sql = "SELECT * FROM rute WHERE 1=1";
    $params = [];

    // Search filter
    if (!empty($search)) {
        $sql .= " AND (LOWER(kota_asal) LIKE LOWER(?) OR LOWER(kota_tujuan) LIKE LOWER(?))";
        $search_param = "%$search%";
        $params[] = $search_param;
        $params[] = $search_param;
    }

    // Jarak filters
    if ($jarak_min !== null) {
        $sql .= " AND jarak_km >= ?";
        $params[] = $jarak_min;
    }

    if ($jarak_max !== null) {
        $sql .= " AND jarak_km <= ?";
        $params[] = $jarak_max;
    }

    // Harga filters
    if ($harga_min !== null) {
        $sql .= " AND harga_dasar >= ?";
        $params[] = $harga_min;
    }

    if ($harga_max !== null) {
        $sql .= " AND harga_dasar <= ?";
        $params[] = $harga_max;
    }

    $sql .= " ORDER BY kota_asal ASC, kota_tujuan ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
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
            'header' => 'Kota Asal',
            'key' => 'kota_asal',
            'width' => 45,
            'align' => 'L'
        ],
        [
            'header' => 'Kota Tujuan',
            'key' => 'kota_tujuan',
            'width' => 45,
            'align' => 'L'
        ],
        [
            'header' => 'Jarak (KM)',
            'key' => 'jarak_km',
            'width' => 25,
            'align' => 'C',
            'formatter' => function ($value) {
                return formatNumberPDF($value) . ' KM';
            }
        ],
        [
            'header' => 'Harga Dasar',
            'key' => 'harga_dasar',
            'width' => 40,
            'align' => 'R',
            'formatter' => function ($value) {
                return formatRupiahPDF($value);
            }
        ],
        [
            'header' => 'Estimasi Waktu',
            'key' => 'jarak_km',
            'width' => 35,
            'align' => 'C',
            'formatter' => function ($value) {
                return calculateEstimatedTime($value);
            }
        ]
    ];

    /* ================= OPTIONS ================= */
    $title = 'Laporan Data Rute';
    $filename = 'Data_Rute_' . date('Y-m-d_His');
    
    // Metadata
    $metadata = [
        'Tanggal Export: ' . date('d/m/Y H:i:s'),
        'Total Data: ' . count($data) . ' rute'
    ];
    
    // Add filter info to metadata
    if ($search !== '') {
        $metadata[] = 'Filter Pencarian: ' . $search;
    }
    if ($jarak_min !== null) {
        $metadata[] = 'Jarak Minimum: ' . formatNumberPDF($jarak_min) . ' KM';
    }
    if ($jarak_max !== null) {
        $metadata[] = 'Jarak Maximum: ' . formatNumberPDF($jarak_max) . ' KM';
    }
    if ($harga_min !== null) {
        $metadata[] = 'Harga Minimum: ' . formatRupiahPDF($harga_min);
    }
    if ($harga_max !== null) {
        $metadata[] = 'Harga Maximum: ' . formatRupiahPDF($harga_max);
    }
    
    // Summary
    $totalJarak = array_sum(array_column($data, 'jarak_km'));
    $rataJarak = count($data) > 0 ? round($totalJarak / count($data)) : 0;
    $totalHarga = array_sum(array_column($data, 'harga_dasar'));
    $rataHarga = count($data) > 0 ? round($totalHarga / count($data)) : 0;
    
    $summary = [
        'Total Jarak: ' . formatNumberPDF($totalJarak) . ' KM',
        'Rata-rata Jarak: ' . formatNumberPDF($rataJarak) . ' KM',
        'Rata-rata Harga: ' . formatRupiahPDF($rataHarga)
    ];
    
    $options = [
        'orientation' => 'L',      // Landscape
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