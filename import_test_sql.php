<?php

// Database configuration for test database
$host = '127.0.0.1';
$db   = 'test_456';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    echo "Connected to test database successfully.\n";

    // 1. Disable foreign key checks
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0;");

    // 2. Drop all existing tables
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);

    foreach ($tables as $table) {
        $pdo->exec("DROP TABLE `$table` ");
        echo "Dropped table: $table\n";
    }

    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");
    echo "All tables dropped successfully.\n";

    // 3. Read and execute SQL file
    $sqlFile = __DIR__ . '/456 (6).sql';
    if (!file_exists($sqlFile)) {
        die("Error: SQL file not found at $sqlFile\n");
    }

    echo "Reading SQL file...\n";
    $sql = file_get_contents($sqlFile);

    echo "Executing SQL import into test database...\n";
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0;");
    $pdo->exec($sql);
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");
    
    echo "SQL import into test database completed successfully!\n";

} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage() . "\n";
}
