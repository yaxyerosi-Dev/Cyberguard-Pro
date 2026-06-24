<?php
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$search = trim($_GET['search'] ?? '');

if (isset($_GET['view'])) {
    $stmt = $pdo->prepare('SELECT cert.*, u.full_name, co.title as course_title FROM certificates cert JOIN users u ON cert.user_id=u.id JOIN courses co ON cert.course_id=co.id WHERE cert.id=?');
    $stmt->execute([(int)$_GET['view']]);
    $cert = $stmt->fetch();
}

$where = 'WHERE 1=1'; $params = [];
if ($search) { $where .= ' AND (cert.certificate_id LIKE ? OR u.full_name LIKE ? OR co.title LIKE ?)'; $params = ["%$search%","%$search%","%$search%"]; }

$certificates = $pdo->prepare("SELECT cert.*, u.full_name, co.title as course_title FROM certificates cert JOIN users u ON cert.user_id=u.id JOIN courses co ON cert.course_id=co.id $where ORDER BY cert.issued_date DESC");
$certificates->execute($params);
$certificates = $certificates->fetchAll();

$pageTitle = 'Certificates';
include __DIR__ . '/../includes/header.php';
?>

<div class="dashboard-layout">
<?php include __DIR__ . '/../includes/sidebar.php'; ?>
<div class="dashboard-main">
<div class="dashboard-topbar"><h2>Certificate Management</h2></div>
<div class="dashboard-content print-report">
<?php if (isset($cert) && $cert): ?>
<div class="page-header no-print"><h1>Certificate</h1>
<a href="<?= BASE_URL ?>/admin/certificates.php" class="btn btn-secondary btn-sm">Back</a>
<button onclick="window.print()" class="btn btn-primary btn-sm"><i class="fas fa-print"></i> Print</button></div>
<div class="certificate-preview">
<i class="fas fa-shield-halved" style="font-size:3rem;color:#22C55E"></i>
<h1>CyberGuard Training System</h1>
<p class="cert-title">Certificate of Completion</p>
<p class="recipient"><?= e($cert['full_name']) ?></p>
<p class="course-name"><?= e($cert['course_title']) ?></p>
<div class="cert-meta"><div><strong>ID</strong><br><?= e($cert['certificate_id']) ?></div><div><strong>Date</strong><br><?= date('F j, Y', strtotime($cert['issued_date'])) ?></div></div>
<div class="qr-code"><img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=<?= urlencode($cert['qr_code']) ?>" alt="QR"></div>
</div>
<?php else: ?>
<div class="page-header"><h1>Issued Certificates (<?= count($certificates) ?>)</h1>
<div class="page-actions no-print">
<a href="<?= BASE_URL ?>/exports/export.php?report=certificates&type=csv" class="btn btn-secondary btn-sm">Export</a>
<button onclick="window.print()" class="btn btn-secondary btn-sm"><i class="fas fa-print"></i></button>
</div></div>
<form method="GET" class="filters-bar no-print"><input name="search" class="form-control" placeholder="Search by ID, user, course..." value="<?= e($search) ?>"><button class="btn btn-primary btn-sm">Search</button></form>
<div class="card"><table class="data-table"><thead><tr><th>Certificate ID</th><th>User</th><th>Course</th><th>Issued</th><th class="no-print">Actions</th></tr></thead><tbody>
<?php foreach ($certificates as $c): ?>
<tr><td><?= e($c['certificate_id']) ?></td><td><?= e($c['full_name']) ?></td><td><?= e($c['course_title']) ?></td><td><?= date('M j, Y', strtotime($c['issued_date'])) ?></td>
<td class="no-print"><a href="?view=<?= $c['id'] ?>" class="btn btn-sm btn-primary">View</a>
<a href="<?= BASE_URL ?>/certificate-verify.php?id=<?= urlencode($c['certificate_id']) ?>" class="btn btn-sm btn-secondary" target="_blank">Verify</a></td></tr>
<?php endforeach; ?></tbody></table></div>
<?php endif; ?>
</div></div></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
