<?php
/**
 * Bus Kelas - Export Excel API
 * File: public/api/bus_kelas/export-excel.php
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
    require_once __DIR__ . '/../../../functions/export_excel.php';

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
            'formatter' => function () use (&$no) {
                return ++$no;
            }
        ],
        [
            'header' => 'Nama Kelas Bus',
            'key' => 'nama_kelas'
        ],
        [
            'header' => 'Harga Tambahan',
            'key' => 'harga_tambahan',
            'formatter' => function ($value) {
                return formatRupiahExcel($value);
            }
        ]
    ];

    /* ================= EXPORT ================= */
    $filename = 'Data_Kelas_Bus_' . date('Y-m-d_His');

    // helper hanya menerima 3 parameter
    exportToExcel($data, $columns, $filename);

    exit; // hentikan output lain setelah Excel

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error'
    ]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Server error'
    ]);
}
