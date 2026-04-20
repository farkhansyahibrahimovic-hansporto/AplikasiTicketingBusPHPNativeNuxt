<?php
/**
 * REST API - Update Bus
 * Endpoint: PUT /api/bus/update.php
 */

// CORS Headers
header('Access-Control-Allow-Origin: http://localhost:3000');
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With, X-Session-ID');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

header('Content-Type: application/json');

try {
    require_once __DIR__ . '/../../../config/database.php';
    require_once __DIR__ . '/../../../functions/bus.php';
    
    if (!in_array($_SERVER['REQUEST_METHOD'], ['PUT', 'PATCH', 'POST'])) {
        http_response_code(405);
        echo json_encode([
            'success' => false,
            'message' => 'Method tidak diizinkan. Gunakan PUT, PATCH, atau POST request.'
        ]);
        exit;
    }
    
    // Check if this is multipart/form-data (with file upload) or JSON
    $has_file = isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE;
    
    if ($has_file || $_SERVER['REQUEST_METHOD'] === 'POST') {
        // Handle multipart/form-data or POST
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $data = [
            'nama_bus' => trim($_POST['nama_bus'] ?? ''),
            'nomor_polisi' => strtoupper(trim($_POST['nomor_polisi'] ?? '')),
            'kapasitas' => $_POST['kapasitas'] ?? 0,
            'kelas_id' => $_POST['kelas_id'] ?? 0,
            'jenis_mesin' => trim($_POST['jenis_mesin'] ?? ''),
            'deskripsi' => trim($_POST['deskripsi'] ?? '')
        ];
        $remove_foto = isset($_POST['remove_foto']) && $_POST['remove_foto'] === 'true';
    } else {
        // Handle JSON input
        $json_input = file_get_contents('php://input');
        $input = json_decode($json_input, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Format JSON tidak valid'
            ]);
            exit;
        }
        
        $id = isset($input['id']) ? (int)$input['id'] : 0;
        $data = [
            'nama_bus' => trim($input['nama_bus'] ?? ''),
            'nomor_polisi' => strtoupper(trim($input['nomor_polisi'] ?? '')),
            'kapasitas' => $input['kapasitas'] ?? 0,
            'kelas_id' => $input['kelas_id'] ?? 0,
            'jenis_mesin' => trim($input['jenis_mesin'] ?? ''),
            'deskripsi' => trim($input['deskripsi'] ?? '')
        ];
        $remove_foto = isset($input['remove_foto']) && $input['remove_foto'] === true;
    }
    
    if ($id <= 0) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'ID tidak valid'
        ]);
        exit;
    }
    
    // Check if exists and get current data
    $check_stmt = $pdo->prepare("SELECT * FROM bus WHERE id = ?");
    $check_stmt->execute([$id]);
    $current_data = $check_stmt->fetch();
    
    if (!$current_data) {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'Data bus tidak ditemukan'
        ]);
        exit;
    }
    
    // Validate
    $errors = validateBusData($data, true, $id);
    
    if (!empty($errors)) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Validasi gagal',
            'errors' => $errors
        ]);
        exit;
    }
    
    // Check if kelas exists
    $kelas_check = $pdo->prepare("SELECT id FROM bus_kelas WHERE id = ?");
    $kelas_check->execute([$data['kelas_id']]);
    if (!$kelas_check->fetch()) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Kelas bus tidak ditemukan'
        ]);
        exit;
    }
    
    // Handle foto upload/removal
    $old_foto = $current_data['foto'];
    $foto_filename = $old_foto; // Keep old foto by default
    
    // If user wants to remove foto
    if ($remove_foto) {
        $foto_filename = null;
        // Delete old foto file if exists
        if ($old_foto && file_exists(__DIR__ . '/../../uploads/bus/' . $old_foto)) {
            unlink(__DIR__ . '/../../uploads/bus/' . $old_foto);
        }
    }
    // If new foto is uploaded
    else if ($has_file && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = __DIR__ . '/../../uploads/bus/';
        
        // Create directory if not exists
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $file = $_FILES['foto'];
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        $max_size = 5 * 1024 * 1024; // 5MB
        
        // Validate file type
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime_type = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        
        if (!in_array($mime_type, $allowed_types)) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Format foto tidak valid. Gunakan JPG, PNG, GIF, atau WEBP'
            ]);
            exit;
        }
        
        // Validate file size
        if ($file['size'] > $max_size) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Ukuran foto terlalu besar. Maksimal 5MB'
            ]);
            exit;
        }
        
        // Generate unique filename
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $foto_filename = 'bus_' . time() . '_' . uniqid() . '.' . $extension;
        $upload_path = $upload_dir . $foto_filename;
        
        // Move uploaded file
        if (!move_uploaded_file($file['tmp_name'], $upload_path)) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Gagal mengupload foto'
            ]);
            exit;
        }
        
        // Delete old foto if exists
        if ($old_foto && file_exists($upload_dir . $old_foto)) {
            unlink($upload_dir . $old_foto);
        }
    }
    
    // Update
    $stmt = $pdo->prepare("
        UPDATE bus 
        SET nama_bus = ?,
            nomor_polisi = ?,
            kapasitas = ?,
            kelas_id = ?,
            jenis_mesin = ?,
            deskripsi = ?,
            foto = ?
        WHERE id = ?
    ");
    
    $stmt->execute([
        $data['nama_bus'],
        $data['nomor_polisi'],
        $data['kapasitas'],
        $data['kelas_id'],
        $data['jenis_mesin'],
        $data['deskripsi'],
        $foto_filename,
        $id
    ]);
    
    // Get updated data
    $data_stmt = $pdo->prepare("
        SELECT 
            b.*,
            bk.nama_kelas,
            bk.harga_tambahan
        FROM bus b
        LEFT JOIN bus_kelas bk ON b.kelas_id = bk.id
        WHERE b.id = ?
    ");
    $data_stmt->execute([$id]);
    $updated_data = $data_stmt->fetch();
    
    // Generate full URL for foto if exists
    $foto_url = null;
    if (!empty($updated_data['foto'])) {
        $base_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]";
        $foto_url = $base_url . '/bispro1/backend/public/uploads/bus/' . $updated_data['foto'];
    }
    
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Bus berhasil diperbarui',
        'data' => [
            'id' => (int)$updated_data['id'],
            'nama_bus' => $updated_data['nama_bus'],
            'nomor_polisi' => $updated_data['nomor_polisi'],
            'kapasitas' => (int)$updated_data['kapasitas'],
            'kelas_id' => (int)$updated_data['kelas_id'],
            'nama_kelas' => $updated_data['nama_kelas'],
            'jenis_mesin' => $updated_data['jenis_mesin'],
            'deskripsi' => $updated_data['deskripsi'],
            'foto' => $updated_data['foto'],
            'foto_url' => $foto_url
        ]
    ], JSON_PRETTY_PRINT);
    
} catch (PDOException $e) {
    // Delete uploaded foto if database update fails
    if (isset($foto_filename) && $foto_filename !== $old_foto && file_exists(__DIR__ . '/../../uploads/bus/' . $foto_filename)) {
        unlink(__DIR__ . '/../../uploads/bus/' . $foto_filename);
    }
    
    // Check for duplicate nomor_polisi
    if ($e->getCode() == '23000') {
        http_response_code(409);
        echo json_encode([
            'success' => false,
            'message' => 'Nomor polisi sudah terdaftar'
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Terjadi kesalahan pada server',
            'error' => $e->getMessage()
        ]);
    }
}