<?php
$host = '127.0.0.1';
$db   = 'heart2heart_db';
$user = 'root';
$pass = '';
$dsn = "mysql:host=$host;dbname=$db;port=3306;charset=utf8mb4";
try {
    $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $pdo->exec("DROP TABLE IF EXISTS `users`");
    echo "Dropped users table if it existed.\n";
} catch (Exception $e) {
    echo 'ERROR: ' . $e->getMessage() . "\n";
}
