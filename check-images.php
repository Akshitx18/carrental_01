<?php
/**
 * LuxeDrive Image Diagnostic Tool
 * Visit: http://localhost/car-rental/check-images.php
 */
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/db.php';

$stmt = $pdo->query("SELECT id, name, brand, image FROM cars WHERE status='active' ORDER BY name");
$cars = $stmt->fetchAll();

$ok = 0; $warn = 0; $fail = 0;
?>
<!DOCTYPE html>
<html>
<head>
<title>LuxeDrive Image Check</title>
<style>
  body { font-family: Arial; background: #111; color: #eee; padding: 24px; }
  h2 { color: #d4af37; }
  table { width:100%; border-collapse:collapse; font-size:13px; }
  th { background:#2a2a2a; padding:10px; text-align:left; }
  td { padding:8px; border-bottom:1px solid #333; }
  img { width:120px; height:75px; object-fit:cover; border-radius:6px; }
  .ok   { color:#4CAF50; font-weight:bold; }
  .warn { color:#FF9800; font-weight:bold; }
  .fail { color:#f44336; font-weight:bold; }
  .summary { padding:16px; margin:20px 0; border-radius:8px; background:#1a1a1a; border-left:4px solid #d4af37; }
</style>
</head>
<body>
<h2>🚗 LuxeDrive — Image Status Report</h2>
<table>
  <tr><th>#</th><th>Preview</th><th>Car</th><th>DB Filename</th><th>Resolved URL</th><th>Status</th></tr>
  <?php foreach ($cars as $i => $car):
    $resolved = getCarImageByName($car['brand'], $car['name'], $car['image']);
    $isLocal  = str_starts_with($resolved, 'assets/');
    $absPath  = __DIR__ . '/' . $resolved;
    if ($isLocal && file_exists($absPath)) {
        $label = 'LOCAL ✓'; $cls = 'ok'; $ok++;
    } elseif (!$isLocal && str_contains($resolved, 'unsplash.com')) {
        $label = 'CDN'; $cls = 'warn'; $warn++;
    } else {
        $label = 'MISSING ✗'; $cls = 'fail'; $fail++;
    }
  ?>
  <tr>
    <td><?= $i+1 ?></td>
    <td><img src="<?= htmlspecialchars($resolved) ?>" onerror="this.style.background='#555';this.removeAttribute('src');" alt=""></td>
    <td><strong><?= htmlspecialchars($car['brand']) ?></strong><br><?= htmlspecialchars($car['name']) ?></td>
    <td style="color:#888;font-size:11px;"><?= htmlspecialchars($car['image']) ?></td>
    <td style="color:#888;font-size:10px;max-width:220px;word-break:break-all;"><?= htmlspecialchars($resolved) ?></td>
    <td class="<?= $cls ?>"><?= $label ?></td>
  </tr>
  <?php endforeach; ?>
</table>
<div class="summary">
  Total: <?= count($cars) ?> cars &nbsp;|&nbsp;
  <span class="ok">Local: <?= $ok ?></span> &nbsp;|&nbsp;
  <span class="warn">CDN Fallback: <?= $warn ?></span> &nbsp;|&nbsp;
  <span class="fail">Missing: <?= $fail ?></span>
</div>
</body>
</html>
