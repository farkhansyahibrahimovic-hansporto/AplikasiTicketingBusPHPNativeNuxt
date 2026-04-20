<?php
// config/database.php - VERSI SEDERHANA

$DB_HOST   = '';
$DB_PORT   = '';
$DB_NAME   = '';
$DB_USER   = '';
$DB_PASS   = '';
$DB_SCHEMA = '';

try {
    $dsn = "pgsql:host=$DB_HOST;port=$DB_PORT;dbname=$DB_NAME";
    
    $pdo = new PDO($dsn, $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false
    ]);
    
    $pdo->exec("SET search_path TO {$DB_SCHEMA}");
    
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}