<?php
require_once 'includes/config.php';
$stmt = $pdo->query("SELECT id,brand,name,image FROM cars WHERE status='active' ORDER BY id");
while ($r = $stmt->fetch()) {
    $f = 'assets/uploads/' . $r['image'];
    $exists = file_exists($f) ? 'LOCAL' : 'FALLBACK';
    $sz = file_exists($f) ? round(filesize($f)/1024) . 'KB' : '-';
    echo sprintf("#%-3d %-20s %-25s %-10s %s  %s\n", $r['id'], $r['brand'], $r['name'], $exists, $sz, $r['image']);
}
