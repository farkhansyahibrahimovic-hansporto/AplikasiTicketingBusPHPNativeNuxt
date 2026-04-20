<?php
/**
 * File untuk cek konfigurasi PHP dan lokasi error log
 * Simpan di: backend/public/check-error-log.php
 * Akses via: http://localhost/bispro1/backend/public/check-error-log.php
 */

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <title>PHP Error Log Checker</title>
    <style>
        body { font-family: monospace; padding: 20px; background: #f5f5f5; }
        .info { background: white; padding: 20px; margin: 10px 0; border-radius: 8px; border-left: 4px solid #4CAF50; }
        .error { background: white; padding: 20px; margin: 10px 0; border-radius: 8px; border-left: 4px solid #f44336; }
        .warning { background: white; padding: 20px; margin: 10px 0; border-radius: 8px; border-left: 4px solid #ff9800; }
        h2 { margin-top: 0; }
        pre { background: #263238; color: #aed581; padding: 15px; border-radius: 4px; overflow-x: auto; }
        .good { color: #4CAF50; font-weight: bold; }
        .bad { color: #f44336; font-weight: bold; }
    </style>
</head>
<body>
    <h1>🔍 PHP Configuration & Error Log Checker</h1>
    
    <div class="info">
        <h2>📁 Current File Location</h2>
        <pre><?php echo __FILE__; ?></pre>
        <pre><?php echo __DIR__; ?></pre>
    </div>

    <div class="info">
        <h2>⚙️ PHP Error Logging Configuration</h2>
        <?php
        $display_errors = ini_get('display_errors');
        $log_errors = ini_get('log_errors');
        $error_log = ini_get('error_log');
        ?>
        <p><strong>display_errors:</strong> <span class="<?php echo $display_errors ? 'bad' : 'good'; ?>"><?php echo $display_errors ? 'ON (should be OFF for production)' : 'OFF'; ?></span></p>
        <p><strong>log_errors:</strong> <span class="<?php echo $log_errors ? 'good' : 'bad'; ?>"><?php echo $log_errors ? 'ON' : 'OFF'; ?></span></p>
        <p><strong>error_log location:</strong></p>
        <pre><?php echo $error_log ?: '(not set - using default)'; ?></pre>
    </div>

    <div class="info">
        <h2>📂 Upload Configuration</h2>
        <p><strong>upload_max_filesize:</strong> <?php echo ini_get('upload_max_filesize'); ?></p>
        <p><strong>post_max_size:</strong> <?php echo ini_get('post_max_size'); ?></p>
        <p><strong>max_execution_time:</strong> <?php echo ini_get('max_execution_time'); ?>s</p>
        <p><strong>file_uploads:</strong> <span class="<?php echo ini_get('file_uploads') ? 'good' : 'bad'; ?>"><?php echo ini_get('file_uploads') ? 'ON' : 'OFF'; ?></span></p>
    </div>

    <div class="info">
        <h2>📁 Upload Folder Check</h2>
        <?php
        $upload_dirs = [
            __DIR__ . '/uploads/pembayaran/',
            __DIR__ . '/../uploads/pembayaran/',
            __DIR__ . '/../../uploads/pembayaran/'
        ];
        
        foreach ($upload_dirs as $dir) {
            $exists = file_exists($dir);
            $is_dir = is_dir($dir);
            $writable = is_writable($dir);
            
            echo "<div style='margin: 10px 0; padding: 10px; background: #f9f9f9; border-radius: 4px;'>";
            echo "<strong>Path:</strong><br><code>$dir</code><br>";
            echo "<strong>Exists:</strong> <span class='" . ($exists ? 'good' : 'bad') . "'>" . ($exists ? 'YES' : 'NO') . "</span> | ";
            echo "<strong>Is Directory:</strong> <span class='" . ($is_dir ? 'good' : 'bad') . "'>" . ($is_dir ? 'YES' : 'NO') . "</span> | ";
            echo "<strong>Writable:</strong> <span class='" . ($writable ? 'good' : 'bad') . "'>" . ($writable ? 'YES' : 'NO') . "</span>";
            echo "</div>";
        }
        ?>
    </div>

    <div class="warning">
        <h2>📋 Test Write to Error Log</h2>
        <?php
        $test_message = "TEST ERROR LOG - " . date('Y-m-d H:i:s');
        error_log($test_message);
        echo "<p>✅ Test message written to error log:</p>";
        echo "<pre>$test_message</pre>";
        echo "<p>Check your error log file to confirm it was written.</p>";
        ?>
    </div>

    <div class="info">
        <h2>🔗 Path Check for API Files</h2>
        <?php
        $current_dir = __DIR__;
        $paths_to_check = [
            'database.php' => $current_dir . '/../config/database.php',
            'pembayaran.php' => $current_dir . '/../functions/pembayaran.php',
            'pesanan.php' => $current_dir . '/../functions/pesanan.php',
            'upload.php' => $current_dir . '/api/pembayaran/upload.php'
        ];
        
        foreach ($paths_to_check as $name => $path) {
            $exists = file_exists($path);
            echo "<p><strong>$name:</strong> <span class='" . ($exists ? 'good' : 'bad') . "'>" . ($exists ? 'EXISTS' : 'NOT FOUND') . "</span></p>";
            echo "<pre>$path</pre>";
        }
        ?>
    </div>

    <div class="error">
        <h2>⚠️ Create Test Upload Directory</h2>
        <?php
        $test_upload_dir = __DIR__ . '/uploads/pembayaran/';
        
        if (!file_exists($test_upload_dir)) {
            echo "<p>Attempting to create: <code>$test_upload_dir</code></p>";
            if (mkdir($test_upload_dir, 0777, true)) {
                echo "<p class='good'>✅ Directory created successfully!</p>";
                chmod($test_upload_dir, 0777);
                echo "<p class='good'>✅ Permissions set to 0777</p>";
            } else {
                echo "<p class='bad'>❌ Failed to create directory!</p>";
                echo "<p>You may need to create it manually or check server permissions.</p>";
            }
        } else {
            echo "<p class='good'>✅ Directory already exists: <code>$test_upload_dir</code></p>";
            $perms = substr(sprintf('%o', fileperms($test_upload_dir)), -4);
            echo "<p>Current permissions: <strong>$perms</strong></p>";
            
            if (!is_writable($test_upload_dir)) {
                echo "<p class='bad'>❌ Directory is NOT writable!</p>";
                echo "<p>Run this command on your server:</p>";
                echo "<pre>chmod -R 777 " . dirname($test_upload_dir) . "</pre>";
            } else {
                echo "<p class='good'>✅ Directory is writable!</p>";
            }
        }
        ?>
    </div>

    <div class="info">
        <h2>🧪 Test File Upload</h2>
        <form method="POST" enctype="multipart/form-data" style="background: #f0f0f0; padding: 20px; border-radius: 8px;">
            <p><strong>Test Upload to: </strong><code><?php echo $test_upload_dir; ?></code></p>
            <input type="file" name="test_file" accept="image/*" style="margin: 10px 0;">
            <button type="submit" name="test_upload" style="padding: 10px 20px; background: #4CAF50; color: white; border: none; border-radius: 4px; cursor: pointer;">
                Upload Test File
            </button>
        </form>
        
        <?php
        if (isset($_POST['test_upload']) && isset($_FILES['test_file'])) {
            echo "<hr style='margin: 20px 0;'>";
            echo "<h3>Upload Test Result:</h3>";
            
            $file = $_FILES['test_file'];
            echo "<pre>";
            print_r($file);
            echo "</pre>";
            
            if ($file['error'] === UPLOAD_ERR_OK) {
                $test_filename = 'test_' . time() . '_' . basename($file['name']);
                $test_filepath = $test_upload_dir . $test_filename;
                
                if (move_uploaded_file($file['tmp_name'], $test_filepath)) {
                    echo "<p class='good'>✅ SUCCESS! File uploaded to:</p>";
                    echo "<pre>$test_filepath</pre>";
                    echo "<p>File exists: " . (file_exists($test_filepath) ? 'YES' : 'NO') . "</p>";
                    echo "<p>File size: " . filesize($test_filepath) . " bytes</p>";
                } else {
                    echo "<p class='bad'>❌ FAILED to move uploaded file!</p>";
                    $last_error = error_get_last();
                    if ($last_error) {
                        echo "<pre>";
                        print_r($last_error);
                        echo "</pre>";
                    }
                }
            } else {
                echo "<p class='bad'>❌ Upload error code: " . $file['error'] . "</p>";
            }
        }
        ?>
    </div>

    <div class="warning">
        <h2>📝 Next Steps</h2>
        <ol>
            <li>Check the error log location shown above</li>
            <li>Verify upload folder exists and is writable</li>
            <li>Test upload using the form above</li>
            <li>If test upload works, the problem is in the API code</li>
            <li>If test upload fails, it's a server permission issue</li>
        </ol>
    </div>

    <div style="margin-top: 40px; padding: 20px; background: #263238; color: #aed581; border-radius: 8px;">
        <h3 style="margin-top: 0; color: #fff;">🔧 Quick Fix Commands (run on server)</h3>
        <pre style="background: #1e272e; margin: 10px 0;">
# Create upload directory
mkdir -p <?php echo dirname($test_upload_dir); ?>

# Set permissions
chmod -R 777 <?php echo dirname($test_upload_dir); ?>

# Check if directory was created
ls -la <?php echo dirname(dirname($test_upload_dir)); ?>
        </pre>
    </div>
</body>
</html>