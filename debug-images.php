<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';

$stmt = $pdo->query("SELECT id,brand,name,image FROM cars WHERE status='active' ORDER BY id");

echo "<h2>Car Image Debug</h2>";
echo "<table border='1' cellpadding='5'><tr><th>ID</th><th>Brand</th><th>Name</th><th>DB Image</th><th>Local File Exists?</th><th>Size</th><th>Resolved URL</th><th>Preview</th></tr>";

while ($car = $stmt->fetch()) {
    $localPath = __DIR__ . '/assets/uploads/' . $car['image'];
    $exists = file_exists($localPath) ? 'YES' : 'NO';
    $size = file_exists($localPath) ? round(filesize($localPath)/1024) . 'KB' : '-';
    $resolved = getCarImageByName($car['brand'], $car['name'], $car['image']);
    
    echo "<tr>";
    echo "<td>{$car['id']}</td>";
    echo "<td>{$car['brand']}</td>";
    echo "<td>{$car['name']}</td>";
    echo "<td>{$car['image']}</td>";
    echo "<td style='color:" . ($exists === 'YES' ? 'green' : 'red') . "'>{$exists}</td>";
    echo "<td>{$size}</td>";
    echo "<td style='font-size:11px;max-width:300px;word-break:break-all'>{$resolved}</td>";
    echo "<td><img src='{$resolved}' style='width:120px;height:75px;object-fit:cover'></td>";
    echo "</tr>";
}
echo "</table>";
