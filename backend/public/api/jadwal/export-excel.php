<?php
/**
 * Jadwal - Export Excel API
 * File: public/api/jadwal/export-excel.php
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
    $tanggal_mulai = isset($_GET['tanggal_mulai']) ? trim($_GET['tanggal_mulai']) : '';
    $tanggal_akhir = isset($_GET['tanggal_akhir']) ? trim($_GET['tanggal_akhir']) : '';
    $waktu = isset($_GET['waktu']) ? trim($_GET['waktu']) : '';
    $harga_min = ($_GET['harga_min'] ?? '') !== '' ? (float)$_GET['harga_min'] : null;
    $harga_max = ($_GET['harga_max'] ?? '') !== '' ? (float)$_GET['harga_max'] : null;

    /* ================= QUERY ================= */
    $sql = "
        SELECT 
            j.id,
            j.tanggal_berangkat,
            j.jam_berangkat,
            j.harga_tiket,
            b.nama_bus,
            b.nomor_polisi,
            b.kapasitas,
            bk.nama_kelas,
            r.kota_asal,
            r.kota_tujuan,
            r.jarak_km,
            CONCAT(FLOOR(r.jarak_km / 60), ' jam ', MOD(r.jarak_km, 60), ' menit') as estimasi_waktu,
            j.created_at
        FROM jadwal j
        JOIN bus b ON j.bus_id = b.id
        JOIN bus_kelas bk ON b.kelas_id = bk.id
        JOIN rute r ON j.rute_id = r.id
        WHERE 1=1
    ";
    
    $params = [];

    // Search filter
    if ($search !== '') {
        $sql .= " AND (
            b.nama_bus LIKE :search OR 
            r.kota_asal LIKE :search OR 
            r.kota_tujuan LIKE :search
        )";
        $params[':search'] = "%{$search}%";
    }

    // Tanggal filter
    if ($tanggal_mulai !== '') {
        $sql .= " AND j.tanggal_berangkat >= :tanggal_mulai";
        $params[':tanggal_mulai'] = $tanggal_mulai;
    }

    if ($tanggal_akhir !== '') {
        $sql .= " AND j.tanggal_berangkat <= :tanggal_akhir";
        $params[':tanggal_akhir'] = $tanggal_akhir;
    }

    // Waktu filter
    if ($waktu !== '') {
        switch ($waktu) {
            case 'pagi':
                $sql .= " AND j.jam_berangkat >= '00:00:00' AND j.jam_berangkat < '12:00:00'";
                break;
            case 'siang':
                $sql .= " AND j.jam_berangkat >= '12:00:00' AND j.jam_berangkat < '18:00:00'";
                break;
            case 'malam':
                $sql .= " AND j.jam_berangkat >= '18:00:00' AND j.jam_berangkat <= '23:59:59'";
                break;
        }
    }

    // Harga filter
    if ($harga_min !== null) {
        $sql .= " AND j.harga_tiket >= :harga_min";
        $params[':harga_min'] = $harga_min;
    }

    if ($harga_max !== null) {
        $sql .= " AND j.harga_tiket <= :harga_max";
        $params[':harga_max'] = $harga_max;
    }

    $sql .= " ORDER BY j.tanggal_berangkat DESC, j.jam_berangkat ASC";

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
            'header' => 'ID Jadwal',
            'key' => 'id'
        ],
        [
            'header' => 'Tanggal Berangkat',
            'key' => 'tanggal_berangkat',
            'formatter' => function ($value) {
                return formatDateExcel($value, 'd/m/Y');
            }
        ],
        [
            'header' => 'Jam Berangkat',
            'key' => 'jam_berangkat',
            'formatter' => function ($value) {
                return date('H:i', strtotime($value));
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
            'header' => 'Kelas Bus',
            'key' => 'nama_kelas'
        ],
        [
            'header' => 'Kapasitas',
            'key' => 'kapasitas',
            'formatter' => function ($value) {
                return $value . ' Kursi';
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
            'header' => 'Jarak (km)',
            'key' => 'jarak_km'
        ],
        [
            'header' => 'Estimasi Waktu',
            'key' => 'estimasi_waktu'
        ],
        [
            'header' => 'Harga Tiket',
            'key' => 'harga_tiket',
            'formatter' => function ($value) {
                return formatRupiahExcel($value);
            }
        ]
    ];

    /* ================= EXPORT ================= */
    $filename = 'Data_Jadwal_' . date('Y-m-d_His');

    exportToExcel($data, $columns, $filename);

    exit;

} catch (PDOException $e) {
    error_log('Excel Export DB Error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error'
    ]);
} catch (Throwable $e) {
    error_log('Excel Export Error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Server error: ' . $e->getMessage()
    ]);
}