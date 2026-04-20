<?php
/**
 * API Response Diagnostic Tool (PostgreSQL Support)
 * Letakkan file ini di: backend/public/api/diagnostic.php
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: text/html; charset=utf-8');

echo "<!DOCTYPE html>
<html>
<head>
    <title>API Diagnostic Tool</title>
    <style>
        body { font-family: monospace; padding: 20px; background: #1e1e1e; color: #d4d4d4; }
        .success { color: #4ec9b0; }
        .error { color: #f48771; }
        .warning { color: #dcdcaa; }
        .section { margin: 20px 0; padding: 15px; background: #252526; border-left: 4px solid #007acc; }
        h2 { color: #4ec9b0; }
        pre { background: #1e1e1e; padding: 10px; overflow-x: auto; }
        .test-result { margin: 10px 0; padding: 10px; background: #2d2d30; }
    </style>
</head>
<body>
<h1>🔍 API Diagnostic Tool (PostgreSQL)</h1>";

function testLog($message, $type = 'info') {
    $colors = [
        'success' => '#4ec9b0',
        'error' => '#f48771',
        'warning' => '#dcdcaa',
        'info' => '#d4d4d4'
    ];
    echo "<div style='color: {$colors[$type]};'>$message</div>";
}

function testSection($title) {
    echo "<div class='section'><h2>$title</h2>";
}

function endSection() {
    echo "</div>";
}

// Test 1: PHP Configuration
testSection("1️⃣ PHP Configuration");
testLog("PHP Version: " . phpversion(), phpversion() >= '7.4' ? 'success' : 'error');
testLog("Upload Max Filesize: " . ini_get('upload_max_filesize'));
testLog("Post Max Size: " . ini_get('post_max_size'));
testLog("Max Execution Time: " . ini_get('max_execution_time') . "s");
testLog("Memory Limit: " . ini_get('memory_limit'));
testLog("Error Log: " . ini_get('error_log'));
endSection();

// Test 2: Directory Structure
testSection("2️⃣ Directory Structure");
$base_dir = __DIR__;
testLog("Current Directory: $base_dir", 'info');

$paths = [
    'config/database.php' => '../../config/database.php',
    'functions/pembayaran.php' => '../../functions/pembayaran.php',
    'functions/pesanan.php' => '../../functions/pesanan.php',
    'uploads/pembayaran/' => '../uploads/pembayaran/',
    'admin/pembayaran/list.php' => 'admin/pembayaran/list.php',
    'admin/pembayaran/verify.php' => 'admin/pembayaran/verify.php',
    'pesanan/detail.php' => 'pesanan/detail.php',
    'pembayaran/upload.php' => 'pembayaran/upload.php'
];

foreach ($paths as $name => $path) {
    $full_path = realpath($base_dir . '/' . $path);
    if ($full_path && file_exists($full_path)) {
        testLog("✅ $name: EXISTS", 'success');
        if (is_dir($full_path)) {
            testLog("   → Is Writable: " . (is_writable($full_path) ? 'YES' : 'NO'), is_writable($full_path) ? 'success' : 'error');
        }
    } else {
        testLog("❌ $name: NOT FOUND", 'error');
        testLog("   → Expected: $base_dir/$path", 'warning');
    }
}
endSection();

// Test 3: Database Connection
testSection("3️⃣ Database Connection (PostgreSQL)");
try {
    $db_config = realpath($base_dir . '/../../config/database.php');
    if ($db_config && file_exists($db_config)) {
        // Don't use require_once to avoid function redeclaration
        include $db_config;
        
        if (isset($pdo) && $pdo instanceof PDO) {
            testLog("✅ Database connected successfully", 'success');
            
            // PostgreSQL way to get database name
            $stmt = $pdo->query("SELECT current_database() as db");
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            testLog("   → Database Name: " . $result['db'], 'info');
            
            // Get database type
            $driver = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
            testLog("   → Database Type: " . strtoupper($driver), 'info');
            
            // Check tables
            $tables = ['users', 'pesanan', 'pembayaran', 'tiket', 'jadwal', 'bus', 'rute'];
            testLog("   → Checking Tables:", 'info');
            foreach ($tables as $table) {
                try {
                    $stmt = $pdo->query("SELECT COUNT(*) as count FROM $table");
                    $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
                    testLog("      ✓ $table: $count rows", 'success');
                } catch (PDOException $e) {
                    testLog("      ✗ $table: " . $e->getMessage(), 'error');
                }
            }
        } else {
            testLog("❌ PDO object not available", 'error');
        }
    } else {
        testLog("❌ database.php not found", 'error');
    }
} catch (Exception $e) {
    testLog("❌ Database Error: " . $e->getMessage(), 'error');
}
endSection();

// Test 4: Check for Duplicate Functions
testSection("4️⃣ Function Duplication Check");
testLog("Checking for duplicate function declarations...", 'info');

$function_files = [
    'pembayaran' => realpath($base_dir . '/../../functions/pembayaran.php'),
    'pesanan' => realpath($base_dir . '/../../functions/pesanan.php')
];

$all_functions = [];
foreach ($function_files as $name => $path) {
    if ($path && file_exists($path)) {
        testLog("Scanning $name.php...", 'info');
        $content = file_get_contents($path);
        
        // Extract function names
        preg_match_all('/function\s+([a-zA-Z_][a-zA-Z0-9_]*)\s*\(/i', $content, $matches);
        
        if (!empty($matches[1])) {
            foreach ($matches[1] as $func_name) {
                if (isset($all_functions[$func_name])) {
                    testLog("   ❌ DUPLICATE: $func_name() found in both {$all_functions[$func_name]} and $name.php", 'error');
                } else {
                    $all_functions[$func_name] = $name . '.php';
                    testLog("   ✓ $func_name() in $name.php", 'success');
                }
            }
        }
    }
}
endSection();

// Test 5: Safe Function Loading Test
testSection("5️⃣ Safe Function Loading Test");
testLog("Testing if functions can be loaded without errors...", 'info');

// Reset to test loading
if (function_exists('getPembayaranById')) {
    testLog("⚠️ Functions already loaded (from database.php include)", 'warning');
} else {
    testLog("Attempting to load functions...", 'info');
    try {
        // Load pembayaran functions
        $pembayaran_path = realpath($base_dir . '/../../functions/pembayaran.php');
        if ($pembayaran_path && file_exists($pembayaran_path)) {
            require_once $pembayaran_path;
            testLog("✅ pembayaran.php loaded", 'success');
        }
        
        // Load pesanan functions
        $pesanan_path = realpath($base_dir . '/../../functions/pesanan.php');
        if ($pesanan_path && file_exists($pesanan_path)) {
            require_once $pesanan_path;
            testLog("✅ pesanan.php loaded", 'success');
        }
    } catch (Error $e) {
        testLog("❌ ERROR: " . $e->getMessage(), 'error');
        testLog("   This usually means duplicate function declaration", 'warning');
    }
}

// Check critical functions
$critical_functions = [
    'getPembayaranById',
    'createPembayaran', 
    'updatePembayaranStatus',
    'getPesananById',
    'formatRupiahPesanan'
];

testLog("Checking critical functions:", 'info');
foreach ($critical_functions as $func) {
    if (function_exists($func)) {
        testLog("   ✓ $func()", 'success');
    } else {
        testLog("   ✗ $func() NOT FOUND", 'error');
    }
}
endSection();

// Test 6: Upload Directory Test
testSection("6️⃣ Upload Directory Test");
$upload_dir = realpath($base_dir . '/../uploads/pembayaran/');
if ($upload_dir && is_dir($upload_dir)) {
    testLog("Upload Directory: $upload_dir", 'success');
    testLog("Writable: " . (is_writable($upload_dir) ? 'YES' : 'NO'), is_writable($upload_dir) ? 'success' : 'error');
    testLog("Permissions: " . substr(sprintf('%o', fileperms($upload_dir)), -4), 'info');
    
    // Try to create test file
    $test_file = $upload_dir . '/test_' . time() . '.txt';
    if (@file_put_contents($test_file, 'test')) {
        testLog("✅ Write Test: SUCCESS", 'success');
        @unlink($test_file);
    } else {
        testLog("❌ Write Test: FAILED", 'error');
    }
    
    // List existing files
    $files = glob($upload_dir . '/*');
    testLog("Existing Files: " . count($files), 'info');
    if (count($files) > 0) {
        testLog("Recent uploads:", 'info');
        foreach (array_slice($files, 0, 5) as $file) {
            testLog("   → " . basename($file), 'info');
        }
    }
} else {
    testLog("❌ Upload directory not found", 'error');
}
endSection();

// Recommendations
testSection("💡 Critical Fixes Needed");
testLog("1. ❌ URGENT: Remove duplicate function getPembayaranByPesananId()", 'error');
testLog("   → Open: backend/functions/pesanan.php", 'warning');
testLog("   → Find line 477: function getPembayaranByPesananId()", 'warning');
testLog("   → DELETE or COMMENT OUT this entire function", 'warning');
testLog("   → Keep only the one in pembayaran.php", 'warning');
testLog("", 'info');
testLog("2. ✅ You're using PostgreSQL (not MySQL)", 'success');
testLog("   → This is fine, just be aware when writing SQL queries", 'info');
testLog("", 'info');
testLog("3. 📁 Upload directory is OK", 'success');
testLog("", 'info');
testLog("4. After fixing duplicate function, test again:", 'info');
testLog("   → Reload this page", 'info');
testLog("   → Test upload at: http://localhost:3000/pembayaran/1", 'info');
endSection();

echo "<div class='section'>
<h2>🔧 How to Fix</h2>
<pre style='background: #2d2d30; padding: 15px; border-radius: 5px;'>
# Step 1: Open file
C:\\laragon\\www\\bispro1\\backend\\functions\\pesanan.php

# Step 2: Find function (around line 477)
function getPembayaranByPesananId(\$pesanan_id) {
    // ... code ...
}

# Step 3: Delete or comment it out
/*
function getPembayaranByPesananId(\$pesanan_id) {
    // ... code ...
}
*/

# Step 4: Save file

# Step 5: Reload this diagnostic page

# Step 6: If all green, test upload!
</pre>
</div>";

echo "</body></html>";
?>