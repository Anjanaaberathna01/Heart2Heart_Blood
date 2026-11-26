<?php
$host = '127.0.0.1';
$user = 'root';
$pass = '';
$db   = $argv[1] ?? 'heart2heart_db_dev';
try {
    $pdo = new PDO("mysql:host=$host;port=3306;charset=utf8mb4", $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "Created database $db (if not existed).\n";
} catch (Exception $e) {
    echo 'ERROR: ' . $e->getMessage() . "\n";
}
