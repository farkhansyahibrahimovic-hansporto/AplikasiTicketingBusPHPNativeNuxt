<?php
require_once '../../../config/database.php';
session_start();

$user = $_SESSION['user'];

$stmt = $pdo->prepare("
SELECT p.id, j.tanggal, j.jam, p.total_harga, p.status
FROM pesanan p
JOIN jadwal j ON p.jadwal_id = j.id
WHERE p.user_id=?
ORDER BY p.created_at DESC
");

$stmt->execute([$user['id']]);

echo json_encode($stmt->fetchAll());
