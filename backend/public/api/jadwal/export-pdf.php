<?php
/**
 * Jadwal - Export PDF API
 * File: public/api/jadwal/export-pdf.php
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
            'width' => 10,
            'align' => 'C',
            'formatter' => function () use (&$no) {
                return ++$no;
            }
        ],
        [
            'header' => 'Tanggal',
            'key' => 'tanggal_berangkat',
            'width' => 25,
            'align' => 'C',
            'formatter' => function ($value) {
                return formatDatePDF($value, 'd/m/Y');
            }
        ],
        [
            'header' => 'Jam',
            'key' => 'jam_berangkat',
            'width' => 18,
            'align' => 'C',
            'formatter' => function ($value) {
                return date('H:i', strtotime($value));
            }
        ],
        [
            'header' => 'Bus',
            'key' => 'nama_bus',
            'width' => 35,
            'align' => 'L'
        ],
        [
            'header' => 'Kelas',
            'key' => 'nama_kelas',
            'width' => 20,
            'align' => 'C'
        ],
        [
            'header' => 'Rute',
            'key' => 'rute',
            'width' => 45,
            'align' => 'L',
            'formatter' => function ($value, $row) {
                return $row['kota_asal'] . ' - ' . $row['kota_tujuan'];
            }
        ],
        [
            'header' => 'Jarak',
            'key' => 'jarak_km',
            'width' => 18,
            'align' => 'C',
            'formatter' => function ($value) {
                return $value . ' km';
            }
        ],
        [
            'header' => 'Harga',
            'key' => 'harga_tiket',
            'width' => 32,
            'align' => 'R',
            'formatter' => function ($value) {
                return formatRupiahPDF($value);
            }
        ]
    ];

    /* ================= OPTIONS ================= */
    $title = 'Laporan Data Jadwal Keberangkatan';
    $filename = 'Data_Jadwal_' . date('Y-m-d_His');
    
    // Metadata
    $metadata = [
        'Tanggal Export: ' . date('d/m/Y H:i:s'),
        'Total Data: ' . count($data) . ' jadwal'
    ];
    
    // Add filter info to metadata
    if ($search !== '') {
        $metadata[] = 'Filter Pencarian: ' . $search;
    }
    if ($tanggal_mulai !== '' || $tanggal_akhir !== '') {
        $filterTanggal = 'Filter Tanggal: ';
        if ($tanggal_mulai !== '') {
            $filterTanggal .= formatDatePDF($tanggal_mulai, 'd/m/Y');
        }
        if ($tanggal_mulai !== '' && $tanggal_akhir !== '') {
            $filterTanggal .= ' s/d ';
        }
        if ($tanggal_akhir !== '') {
            $filterTanggal .= formatDatePDF($tanggal_akhir, 'd/m/Y');
        }
        $metadata[] = $filterTanggal;
    }
    if ($waktu !== '') {
        $waktuLabel = [
            'pagi' => 'Pagi (00:00 - 11:59)',
            'siang' => 'Siang (12:00 - 17:59)',
            'malam' => 'Malam (18:00 - 23:59)'
        ];
        $metadata[] = 'Filter Waktu: ' . ($waktuLabel[$waktu] ?? $waktu);
    }
    if ($harga_min !== null || $harga_max !== null) {
        $filterHarga = 'Filter Harga: ';
        if ($harga_min !== null) {
            $filterHarga .= formatRupiahPDF($harga_min);
        }
        if ($harga_min !== null && $harga_max !== null) {
            $filterHarga .= ' s/d ';
        }
        if ($harga_max !== null) {
            $filterHarga .= formatRupiahPDF($harga_max);
        }
        $metadata[] = $filterHarga;
    }
    
    // Summary
    $totalHarga = array_sum(array_column($data, 'harga_tiket'));
    $hargaMinData = min(array_column($data, 'harga_tiket'));
    $hargaMaxData = max(array_column($data, 'harga_tiket'));
    $hargaAvg = $totalHarga / count($data);
    
    // Count unique rutes
    $uniqueRutes = [];
    foreach ($data as $row) {
        $rute = $row['kota_asal'] . ' - ' . $row['kota_tujuan'];
        $uniqueRutes[$rute] = true;
    }
    
    // Count unique buses
    $uniqueBuses = [];
    foreach ($data as $row) {
        $uniqueBuses[$row['nama_bus']] = true;
    }
    
    $summary = [
        'Total Jadwal: ' . count($data) . ' keberangkatan',
        'Total Rute Berbeda: ' . count($uniqueRutes) . ' rute',
        'Total Bus Berbeda: ' . count($uniqueBuses) . ' bus',
        'Harga Terendah: ' . formatRupiahPDF($hargaMinData),
        'Harga Tertinggi: ' . formatRupiahPDF($hargaMaxData),
        'Rata-rata Harga: ' . formatRupiahPDF($hargaAvg)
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