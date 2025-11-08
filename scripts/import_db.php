<?php
$host = '127.0.0.1';
$port = 3306;
$user = 'root';
$pass = '1104';
$dbname = 'whatsapp';
$sqlFile = __DIR__ . '/../database/whatsapp-server-db.sql';

try {
    $pdo = new PDO("mysql:host=$host;port=$port", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "DB created or exists\n";

    // import SQL
    if (!file_exists($sqlFile)) {
        echo "SQL file not found: $sqlFile\n";
        exit(1);
    }

    $sql = file_get_contents($sqlFile);
    if ($sql === false) {
        echo "Failed to read SQL file\n";
        exit(1);
    }

    // Use the database and execute SQL
    $pdo->exec("USE `$dbname`");
    $pdo->exec($sql);
    echo "SQL import completed\n";

} catch (PDOException $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    exit(1);
}
