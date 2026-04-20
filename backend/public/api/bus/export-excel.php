<?php
/**
 * Bus - Export Excel API
 * File: public/api/bus/export-excel.php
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
            'formatter' => function () use (&$no) {
                return ++$no;
            }
        ],
        [
            'header' => 'Nama Bus',
            'key' => 'nama_bus'
        ],
        [
            'header' => 'Nomor Polisi',
            'key' => 'nomor_polisi'
        ],
        [
            'header' => 'Kapasitas',
            'key' => 'kapasitas',
            'formatter' => function ($value) {
                return $value . ' Kursi';
            }
        ],
        [
            'header' => 'Kelas Bus',
            'key' => 'nama_kelas'
        ],
        [
            'header' => 'Jenis Mesin',
            'key' => 'jenis_mesin'
        ],
        [
            'header' => 'Deskripsi',
            'key' => 'deskripsi'
        ],
        [
            'header' => 'Foto',
            'key' => 'foto',
            'formatter' => function ($value) {
                return $value ? 'Ada Foto' : 'Tidak Ada Foto';
            }
        ]
    ];

    /* ================= EXPORT ================= */
    $filename = 'Data_Bus_' . date('Y-m-d_His');

    exportToExcel($data, $columns, $filename);

    exit;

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