<?php
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$search = trim($_GET['search'] ?? '');
$where = "WHERE role='user'"; $params = [];
if ($search) { $where .= ' AND city LIKE ?'; $params[] = "%$search%"; }

$cityStats = $pdo->query("SELECT city, COUNT(*) as cnt FROM users WHERE role='user' GROUP BY city ORDER BY cnt DESC")->fetchAll();
$topCities = array_slice($cityStats, 0, 10);

$users = $pdo->prepare("SELECT * FROM users $where ORDER BY city, full_name");
$users->execute($params);
$users = $users->fetchAll();

$pageTitle = 'City Analytics';
include __DIR__ . '/../includes/header.php';
?>

<div class="dashboard-layout">
<?php include __DIR__ . '/../includes/sidebar.php'; ?>
<div class="dashboard-main">
<div class="dashboard-topbar"><h2>City / Location Analytics</h2></div>
<div class="dashboard-content print-report">
<div class="print-header print-only"><h1><?= e(getSetting('site_name')) ?></h1><h2>City Analytics Report</h2><p>Generated: <?= date('Y-m-d H:i:s') ?></p></div>

<div class="page-header"><h1>City Analytics</h1>
<div class="page-actions no-print">
<a href="<?= BASE_URL ?>/exports/export.php?report=city&type=csv" class="btn btn-secondary btn-sm">Export CSV</a>
<a href="<?= BASE_URL ?>/exports/export.php?report=city&type=excel" class="btn btn-secondary btn-sm">Excel</a>
<button onclick="window.print()" class="btn btn-secondary btn-sm"><i class="fas fa-print"></i></button>
</div></div>

<div class="dashboard-stats">
<?php foreach ($topCities as $i => $city): if ($i >= 4) break; ?>
<div class="card dashboard-stat"><div class="icon green"><i class="fas fa-map-marker-alt"></i></div><div><div class="value"><?= $city['cnt'] ?></div><div class="label"><?= e($city['city']) ?></div></div></div>
<?php endforeach; ?>
</div>

<div class="grid-2 mt-3">
<div class="card"><h3>Top Cities by Registration</h3>
<table class="data-table mt-2"><thead><tr><th>Rank</th><th>City</th><th>Users</th></tr></thead><tbody>
<?php foreach ($topCities as $i => $c): ?><tr><td><?= $i+1 ?></td><td><?= e($c['city']) ?></td><td><?= $c['cnt'] ?></td></tr><?php endforeach; ?>
</tbody></table></div>

<div class="card"><h3>Search by City</h3>
<form method="GET" class="filters-bar mt-2"><input name="search" class="form-control" placeholder="Enter city..." value="<?= e($search) ?>"><button class="btn btn-primary btn-sm">Search</button></form>
<table class="data-table mt-2"><thead><tr><th>Name</th><th>Email</th><th>City</th></tr></thead><tbody>
<?php foreach ($users as $u): ?><tr><td><?= e($u['full_name']) ?></td><td><?= e($u['email']) ?></td><td><?= e($u['city']) ?></td></tr><?php endforeach; ?>
</tbody></table></div>
</div>
</div></div></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
