<?php
require_once 'includes/db.php';
$sqlFile = 'fix-fleet-additional.sql';
if (!file_exists($sqlFile)) die("Error: $sqlFile not found.\n");
$sql = file_get_contents($sqlFile);

// Remove comments
$sql = preg_replace('/--.*$/m', '', $sql);
$sql = preg_replace('/\/\*.*?\*\//s', '', $sql);

$queries = explode(';', $sql);
$success = 0;
$errors = 0;
foreach ($queries as $query) {
    if (empty(trim($query))) continue;
    if (stripos(trim($query), 'USE ') === 0) continue;
    try {
        $pdo->exec($query);
        $success++;
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage() . "\n";
        echo "Query: " . substr(trim($query), 0, 50) . "...\n";
        $errors++;
    }
}
echo "Applied $success queries. Errors: $errors\n";
?>
