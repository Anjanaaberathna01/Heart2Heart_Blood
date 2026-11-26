<?php
$host = '127.0.0.1';
$db   = 'heart2heart_db';
$user = 'root';
$pass = '';
$dsn = "mysql:host=$host;dbname=$db;port=3306;charset=utf8mb4";
try {
    $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $stmt = $pdo->query("SELECT TABLE_NAME FROM information_schema.tables WHERE TABLE_SCHEMA = '" . $db . "'");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    foreach ($tables as $t) {
        echo "Dropping $t...\n";
        $pdo->exec("DROP TABLE IF EXISTS `" . $t . "`");
    }
    echo "Done.\n";
} catch (Exception $e) {
    echo 'ERROR: ' . $e->getMessage() . "\n";
}
