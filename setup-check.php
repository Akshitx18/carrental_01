<?php
// Quick setup checker
header('Content-Type: text/plain');

$host = '127.0.0.1';
$port = 3307;
$user = 'root';
$pass = '';

// 1. Check DB connection
try {
    $pdo = new PDO("mysql:host=$host;port=$port", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    echo "OK: MySQL connection successful\n";
} catch (Exception $e) {
    echo "FAIL: MySQL connection - " . $e->getMessage() . "\n";
    exit;
}

// 2. Check if database exists
$result = $pdo->query("SHOW DATABASES LIKE 'car_rental'")->fetchAll();
if (count($result) > 0) {
    echo "OK: Database 'car_rental' exists\n";
    $pdo->exec("USE car_rental");
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    echo "OK: Tables (" . count($tables) . "): " . implode(', ', $tables) . "\n";
} else {
    echo "INFO: Database 'car_rental' not found - creating and importing...\n";
    $pdo->exec("CREATE DATABASE car_rental CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
    echo "OK: Database created\n";
    $pdo->exec("USE car_rental");
    
    $sqlFile = __DIR__ . '/database.sql';
    if (file_exists($sqlFile)) {
        $sql = file_get_contents($sqlFile);
        // Split by semicolons and execute each statement
        $statements = array_filter(array_map('trim', explode(';', $sql)));
        $count = 0;
        foreach ($statements as $stmt) {
            if (!empty($stmt)) {
                try {
                    $pdo->exec($stmt);
                    $count++;
                } catch (Exception $e) {
                    // Skip errors for things like DROP IF EXISTS
                }
            }
        }
        echo "OK: Executed $count SQL statements\n";
        
        $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
        echo "OK: Tables (" . count($tables) . "): " . implode(', ', $tables) . "\n";
    } else {
        echo "FAIL: database.sql not found!\n";
    }
}

echo "\n=== SETUP COMPLETE ===\n";
echo "Website: http://localhost/car-rental/\n";
echo "Admin: http://localhost/car-rental/admin/login.php\n";
