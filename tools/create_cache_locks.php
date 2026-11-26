<?php
$host = '127.0.0.1';
$db   = 'heart2heart_db';
$user = 'root';
$pass = '';
$dsn = "mysql:host=$host;dbname=$db;port=3306;charset=utf8mb4";
try {
    $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $sql = "CREATE TABLE `cache_locks` (
        `key` varchar(255) not null,
        `owner` varchar(255) not null,
        `expiration` int not null,
        primary key (`key`)
    ) default character set utf8mb4 collate 'utf8mb4_unicode_ci'";
    $pdo->exec($sql);
    echo "Created cache_locks table successfully.\n";
} catch (Exception $e) {
    echo 'ERROR: ' . $e->getMessage() . "\n";
}
