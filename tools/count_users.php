<?php
$host = '127.0.0.1';
$db   = 'heart2heart_db_dev';
$user = 'root';
$pass = '';
$dsn = "mysql:host=$host;dbname=$db;port=3306;charset=utf8mb4";
try {
    $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $stmt = $pdo->query("SELECT COUNT(*) as cnt FROM users");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "users count: " . ($row['cnt'] ?? 0) . "\n";
} catch (Exception $e) {
    echo 'ERROR: ' . $e->getMessage() . "\n";
}
