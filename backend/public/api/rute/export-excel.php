<?php
/**
 * Rute - Export Excel API
 * File: public/api/rute/export-excel.php
 */

header('Access-Control-Allow-Origin: http://localhost:3000');
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Session-ID');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

try {
    require_once __DIR__ . '/../../../config/database.php';
    require_once __DIR__ . '/../../../functions/export_excel.php';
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

    // Add search condition
    if ($search !== '') {
        $sql .= " AND (LOWER(kota_asal) LIKE LOWER(:search) OR LOWER(kota_tujuan) LIKE LOWER(:search))";
        $params[':search'] = "%{$search}%";
    }

    // Add jarak min filter
    if ($jarak_min !== null) {
        $sql .= " AND jarak_km >= :jarak_min";
        $params[':jarak_min'] = $jarak_min;
    }

    // Add jarak max filter
    if ($jarak_max !== null) {
        $sql .= " AND jarak_km <= :jarak_max";
        $params[':jarak_max'] = $jarak_max;
    }

    // Add harga min filter
    if ($harga_min !== null) {
        $sql .= " AND harga_dasar >= :harga_min";
        $params[':harga_min'] = $harga_min;
    }

    // Add harga max filter
    if ($harga_max !== null) {
        $sql .= " AND harga_dasar <= :harga_max";
        $params[':harga_max'] = $harga_max;
    }

    $sql .= " ORDER BY kota_asal ASC, kota_tujuan ASC";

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
            'formatter' => function () use (&$no) {
                return ++$no;
            }
        ],
        [
            'header' => 'Kota Asal',
            'key' => 'kota_asal'
        ],
        [
            'header' => 'Kota Tujuan',
            'key' => 'kota_tujuan'
        ],
        [
            'header' => 'Jarak (KM)',
            'key' => 'jarak_km',
            'formatter' => function ($value) {
                return number_format($value, 0, ',', '.') . ' km';
            }
        ],
        [
            'header' => 'Estimasi Waktu',
            'key' => 'jarak_km',
            'formatter' => function ($value) {
                return calculateEstimatedTime($value);
            }
        ],
        [
            'header' => 'Harga Dasar',
            'key' => 'harga_dasar',
            'formatter' => function ($value) {
                return formatRupiahRute($value);
            }
        ]
    ];

    /* ================= EXPORT ================= */
    $filename = 'Data_Rute_' . date('Y-m-d_His');

    exportToExcel($data, $columns, $filename);

    exit;

} catch (PDOException $e) {
    error_log("Export Excel error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error'
    ]);
} catch (Throwable $e) {
    error_log("Export Excel error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Server error'
    ]);
}