<?php
$host = '127.0.0.1';
$db   = 'heart2heart_db';
$user = 'root';
$pass = '';
$dsn = "mysql:host=$host;dbname=$db;port=3306;charset=utf8mb4";
try {
    $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $stmt = $pdo->prepare("SELECT TABLE_SCHEMA, TABLE_NAME, TABLE_TYPE FROM information_schema.tables WHERE TABLE_NAME = 'users'");
    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if (empty($rows)) {
        echo "No 'users' table found in information_schema for any schema.\n";
    } else {
        foreach ($rows as $r) {
            echo $r['TABLE_SCHEMA'] . "." . $r['TABLE_NAME'] . " (" . $r['TABLE_TYPE'] . ")\n";
        }
    }
} catch (Exception $e) {
    echo 'ERROR: ' . $e->getMessage() . "\n";
}
