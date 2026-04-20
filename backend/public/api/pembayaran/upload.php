<?php
/**
 * REST API - Upload Bukti Pembayaran (FIXED FOR LARAGON)
 * Endpoint: POST /api/pembayaran/upload.php
 * 
 * Path: backend/public/api/pembayaran/upload.php
 */

// Error handling
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', 'C:/laragon/tmp/php_errors.log');

// CORS Headers
header('Access-Control-Allow-Origin: http://localhost:3000');
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json; charset=utf-8');

// Handle OPTIONS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Logging function
function logError($message) {
    error_log("[UPLOAD_API] " . date('Y-m-d H:i:s') . " - " . $message);
}

// JSON response function
function jsonResponse($data, $code = 200) {
    http_response_code($code);
    echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit();
}

try {
    logError("========== START UPLOAD ==========");
    logError("Request Method: " . $_SERVER['REQUEST_METHOD']);
    logError("Current File: " . __FILE__);
    logError("Current Dir: " . __DIR__);
    
    // Only allow POST
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        logError("ERROR: Method not allowed - " . $_SERVER['REQUEST_METHOD']);
        jsonResponse([
            'success' => false,
            'message' => 'Method not allowed. Use POST.'
        ], 405);
    }
    
    // Log received data
    logError("POST Data: " . json_encode($_POST));
    logError("FILES Data: " . json_encode(array_keys($_FILES)));
    
    // Validate pesanan_id
    if (!isset($_POST['pesanan_id']) || empty($_POST['pesanan_id'])) {
        logError("ERROR: pesanan_id not provided");
        jsonResponse([
            'success' => false,
            'message' => 'pesanan_id harus diisi'
        ], 400);
    }
    
    // Validate file
    if (!isset($_FILES['bukti_pembayaran'])) {
        logError("ERROR: bukti_pembayaran file not uploaded");
        jsonResponse([
            'success' => false,
            'message' => 'File bukti_pembayaran harus diupload'
        ], 400);
    }
    
    $pesanan_id = (int)$_POST['pesanan_id'];
    $file = $_FILES['bukti_pembayaran'];
    
    logError("Pesanan ID: " . $pesanan_id);
    logError("File Name: " . $file['name']);
    logError("File Size: " . $file['size'] . " bytes");
    logError("File Type: " . $file['type']);
    logError("File Error: " . $file['error']);
    logError("Temp File: " . $file['tmp_name']);
    
    // Check upload errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $upload_errors = [
            UPLOAD_ERR_INI_SIZE => 'File melebihi upload_max_filesize di php.ini',
            UPLOAD_ERR_FORM_SIZE => 'File melebihi MAX_FILE_SIZE di HTML form',
            UPLOAD_ERR_PARTIAL => 'File hanya terupload sebagian',
            UPLOAD_ERR_NO_FILE => 'Tidak ada file yang diupload',
            UPLOAD_ERR_NO_TMP_DIR => 'Folder temporary tidak ditemukan',
            UPLOAD_ERR_CANT_WRITE => 'Gagal menulis file ke disk',
            UPLOAD_ERR_EXTENSION => 'Upload dihentikan oleh PHP extension'
        ];
        
        $error_message = $upload_errors[$file['error']] ?? 'Unknown upload error: ' . $file['error'];
        logError("ERROR: Upload failed - " . $error_message);
        
        jsonResponse([
            'success' => false,
            'message' => $error_message
        ], 400);
    }
    
    // Validate MIME type
    $allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'application/pdf'];
    
    // Use finfo for accurate MIME detection
    if (function_exists('finfo_open')) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $detected_type = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        logError("Detected MIME Type: " . $detected_type);
    } else {
        $detected_type = $file['type'];
        logError("Using client MIME Type: " . $detected_type);
    }
    
    if (!in_array($detected_type, $allowed_types)) {
        logError("ERROR: Invalid file type - " . $detected_type);
        jsonResponse([
            'success' => false,
            'message' => 'Tipe file tidak diizinkan. Hanya JPG, PNG, atau PDF. Detected: ' . $detected_type
        ], 400);
    }
    
    // Validate file size (5MB max)
    $max_size = 5 * 1024 * 1024; // 5MB
    if ($file['size'] > $max_size) {
        $file_size_mb = round($file['size'] / 1024 / 1024, 2);
        logError("ERROR: File too large - " . $file_size_mb . "MB");
        jsonResponse([
            'success' => false,
            'message' => "Ukuran file terlalu besar. Maksimal 5MB. File Anda: {$file_size_mb}MB"
        ], 400);
    }
    
    // Set upload directory (based on checker result)
    // From: backend/public/api/pembayaran/upload.php
    // To:   backend/public/uploads/pembayaran/
    $upload_dir = __DIR__ . '/../../uploads/pembayaran/';
    
    logError("Upload Directory: " . $upload_dir);
    logError("Directory Exists: " . (file_exists($upload_dir) ? 'YES' : 'NO'));
    logError("Directory Writable: " . (is_writable($upload_dir) ? 'YES' : 'NO'));
    
    // Ensure directory exists
    if (!file_exists($upload_dir)) {
        logError("Creating upload directory...");
        if (!mkdir($upload_dir, 0777, true)) {
            logError("ERROR: Failed to create directory");
            jsonResponse([
                'success' => false,
                'message' => 'Gagal membuat folder upload'
            ], 500);
        }
        chmod($upload_dir, 0777);
        logError("Directory created successfully");
    }
    
    // Check if writable
    if (!is_writable($upload_dir)) {
        logError("ERROR: Directory not writable");
        jsonResponse([
            'success' => false,
            'message' => 'Folder upload tidak writable. Hubungi administrator.'
        ], 500);
    }
    
    // Generate unique filename
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (empty($extension)) {
        $mime_to_ext = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'application/pdf' => 'pdf'
        ];
        $extension = $mime_to_ext[$detected_type] ?? 'jpg';
    }
    
    $filename = 'bukti_' . $pesanan_id . '_' . time() . '.' . $extension;
    $filepath = $upload_dir . $filename;
    
    logError("Target Filename: " . $filename);
    logError("Target Filepath: " . $filepath);
    
    // Move uploaded file
    if (!move_uploaded_file($file['tmp_name'], $filepath)) {
        logError("ERROR: Failed to move uploaded file");
        $last_error = error_get_last();
        logError("Last PHP Error: " . json_encode($last_error));
        
        jsonResponse([
            'success' => false,
            'message' => 'Gagal menyimpan file. Cek permission folder.'
        ], 500);
    }
    
    logError("File moved successfully");
    logError("File exists after move: " . (file_exists($filepath) ? 'YES' : 'NO'));
    logError("File size: " . filesize($filepath) . " bytes");
    
    // Load database configuration
    logError("Loading database configuration...");
    
    // Path: backend/public/api/pembayaran/upload.php -> backend/config/database.php
    $db_config_path = __DIR__ . '/../../../config/database.php';
    logError("DB Config Path: " . $db_config_path);
    logError("DB Config Exists: " . (file_exists($db_config_path) ? 'YES' : 'NO'));
    
    if (!file_exists($db_config_path)) {
        // Cleanup uploaded file
        if (file_exists($filepath)) {
            unlink($filepath);
            logError("Uploaded file deleted (config not found)");
        }
        
        logError("ERROR: Database config not found");
        jsonResponse([
            'success' => false,
            'message' => 'Konfigurasi database tidak ditemukan. Path: ' . $db_config_path
        ], 500);
    }
    
    require_once $db_config_path;
    
    if (!isset($pdo) || !($pdo instanceof PDO)) {
        if (file_exists($filepath)) unlink($filepath);
        logError("ERROR: PDO object not available");
        jsonResponse([
            'success' => false,
            'message' => 'Koneksi database gagal'
        ], 500);
    }
    
    logError("Database loaded successfully");
    
    // Load function files
    logError("Loading function files...");
    
    $func_pembayaran_path = __DIR__ . '/../../../functions/pembayaran.php';
    $func_pesanan_path = __DIR__ . '/../../../functions/pesanan.php';
    
    logError("Pembayaran Func Path: " . $func_pembayaran_path);
    logError("Pembayaran Func Exists: " . (file_exists($func_pembayaran_path) ? 'YES' : 'NO'));
    logError("Pesanan Func Path: " . $func_pesanan_path);
    logError("Pesanan Func Exists: " . (file_exists($func_pesanan_path) ? 'YES' : 'NO'));
    
    if (!file_exists($func_pembayaran_path)) {
        if (file_exists($filepath)) unlink($filepath);
        logError("ERROR: pembayaran.php not found");
        jsonResponse([
            'success' => false,
            'message' => 'File pembayaran.php tidak ditemukan'
        ], 500);
    }
    
    if (!file_exists($func_pesanan_path)) {
        if (file_exists($filepath)) unlink($filepath);
        logError("ERROR: pesanan.php not found");
        jsonResponse([
            'success' => false,
            'message' => 'File pesanan.php tidak ditemukan'
        ], 500);
    }
    
    require_once $func_pembayaran_path;
    require_once $func_pesanan_path;
    
    logError("Functions loaded successfully");
    
    // Check if functions exist
    if (!function_exists('getPesananById')) {
        if (file_exists($filepath)) unlink($filepath);
        logError("ERROR: Function getPesananById not found");
        jsonResponse([
            'success' => false,
            'message' => 'Function getPesananById tidak ditemukan'
        ], 500);
    }
    
    if (!function_exists('createPembayaran')) {
        if (file_exists($filepath)) unlink($filepath);
        logError("ERROR: Function createPembayaran not found");
        jsonResponse([
            'success' => false,
            'message' => 'Function createPembayaran tidak ditemukan'
        ], 500);
    }
    
    // Verify pesanan exists
    logError("Checking pesanan with ID: " . $pesanan_id);
    $pesanan = getPesananById($pesanan_id);
    
    if (!$pesanan) {
        // Delete uploaded file
        if (file_exists($filepath)) {
            unlink($filepath);
            logError("Uploaded file deleted (pesanan not found)");
        }
        
        logError("ERROR: Pesanan not found");
        jsonResponse([
            'success' => false,
            'message' => 'Pesanan tidak ditemukan'
        ], 404);
    }
    
    logError("Pesanan found - Status: " . $pesanan['status']);
    
    // Check pesanan status
    if ($pesanan['status'] !== 'pending') {
        if (file_exists($filepath)) {
            unlink($filepath);
            logError("Uploaded file deleted (status not pending)");
        }
        
        logError("ERROR: Pesanan status is not pending: " . $pesanan['status']);
        jsonResponse([
            'success' => false,
            'message' => 'Hanya pesanan dengan status pending yang dapat upload bukti pembayaran. Status saat ini: ' . $pesanan['status']
        ], 400);
    }
    
    // Save to database
    logError("Saving to database...");
    
    // Relative path from public/ folder
    $relative_path = 'uploads/pembayaran/' . $filename;
    
    $pembayaran_data = [
        'pesanan_id' => $pesanan_id,
        'bukti_pembayaran' => $relative_path
    ];
    
    logError("Data to save: " . json_encode($pembayaran_data));
    
    $pembayaran_id = createPembayaran($pembayaran_data);
    
    if (!$pembayaran_id) {
        // Delete uploaded file
        if (file_exists($filepath)) {
            unlink($filepath);
            logError("Uploaded file deleted (database save failed)");
        }
        
        logError("ERROR: Failed to save to database");
        jsonResponse([
            'success' => false,
            'message' => 'Gagal menyimpan data pembayaran ke database'
        ], 500);
    }
    
    logError("Database save successful - Pembayaran ID: " . $pembayaran_id);
    logError("========== UPLOAD SUCCESS ==========");
    
    // Success response
    jsonResponse([
        'success' => true,
        'message' => 'Bukti pembayaran berhasil diupload',
        'data' => [
            'pembayaran_id' => (int)$pembayaran_id,
            'pesanan_id' => (int)$pesanan_id,
            'bukti_pembayaran' => $relative_path,
            'status' => 'menunggu',
            'created_at' => date('Y-m-d H:i:s')
        ]
    ], 201);
    
} catch (PDOException $e) {
    // Delete uploaded file if exists
    if (isset($filepath) && file_exists($filepath)) {
        unlink($filepath);
        logError("Uploaded file deleted (PDO exception)");
    }
    
    logError("PDO EXCEPTION: " . $e->getMessage());
    logError("Stack Trace: " . $e->getTraceAsString());
    
    jsonResponse([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ], 500);
    
} catch (Exception $e) {
    // Delete uploaded file if exists
    if (isset($filepath) && file_exists($filepath)) {
        unlink($filepath);
        logError("Uploaded file deleted (exception)");
    }
    
    logError("EXCEPTION: " . $e->getMessage());
    logError("Stack Trace: " . $e->getTraceAsString());
    
    jsonResponse([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ], 500);
    
} catch (Error $e) {
    // Delete uploaded file if exists
    if (isset($filepath) && file_exists($filepath)) {
        unlink($filepath);
        logError("Uploaded file deleted (fatal error)");
    }
    
    logError("FATAL ERROR: " . $e->getMessage());
    logError("Stack Trace: " . $e->getTraceAsString());
    
    jsonResponse([
        'success' => false,
        'message' => 'Fatal error: ' . $e->getMessage()
    ], 500);
}
?>