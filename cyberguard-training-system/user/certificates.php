<?php
require_once __DIR__ . '/../includes/auth.php';
requireUser();

$userId = $_SESSION['user_id'];
$viewId = (int)($_GET['view'] ?? 0);

if ($viewId) {
    $stmt = $pdo->prepare('SELECT c.*, u.full_name, co.title as course_title FROM certificates c JOIN users u ON c.user_id = u.id JOIN courses co ON c.course_id = co.id WHERE c.id = ? AND c.user_id = ?');
    $stmt->execute([$viewId, $userId]);
    $cert = $stmt->fetch();
}

$stmt = $pdo->prepare('SELECT cert.*, co.title as course_title FROM certificates cert JOIN courses co ON cert.course_id = co.id WHERE cert.user_id = ? ORDER BY cert.issued_date DESC');
$stmt->execute([$userId]);
$certificates = $stmt->fetchAll();

$pageTitle = isset($cert) && $cert ? 'View Certificate' : 'My Certificates';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/user-nav.php';
?>

<div class="dashboard-content">
    <?php if (isset($cert) && $cert): ?>
    <div class="page-header no-print">
        <h1>Certificate</h1>
        <div class="page-actions">
            <button onclick="window.print()" class="btn btn-secondary btn-sm"><i class="fas fa-print"></i> Print</button>
            <a href="?download=<?= $cert['id'] ?>" class="btn btn-primary btn-sm"><i class="fas fa-download"></i> Download PDF</a>
            <a href="<?= BASE_URL ?>/user/certificates.php" class="btn btn-secondary btn-sm">Back</a>
        </div>
    </div>
    <div class="certificate-preview" id="certificate">
        <div class="print-header print-only"><h1><?= e(getSetting('site_name')) ?></h1></div>
        <i class="fas fa-shield-halved" style="font-size:3rem;color:#22C55E"></i>
        <h1>CyberGuard Training System</h1>
        <p class="cert-title">Certificate of Completion</p>
        <p>This is to certify that</p>
        <p class="recipient"><?= e($cert['full_name']) ?></p>
        <p>has successfully completed the course</p>
        <p class="course-name"><strong><?= e($cert['course_title']) ?></strong></p>
        <div class="cert-meta">
            <div><strong>Certificate ID</strong><br><?= e($cert['certificate_id']) ?></div>
            <div><strong>Issue Date</strong><br><?= date('F j, Y', strtotime($cert['issued_date'])) ?></div>
        </div>
        <div class="qr-code">
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=<?= urlencode($cert['qr_code']) ?>" alt="QR">
            <p style="font-size:0.75rem;color:#64748B">Scan to verify</p>
        </div>
        <div class="signature"><p>Authorized Signature</p><p><strong>CyberGuard Admin</strong></p></div>
    </div>
    <?php else: ?>
    <div class="page-header"><h1>My Certificates</h1></div>
    <?php if (empty($certificates)): ?>
        <div class="card empty-state"><i class="fas fa-certificate"></i><p>No certificates yet. Complete a course to earn one!</p></div>
    <?php else: ?>
        <div class="card-grid">
            <?php foreach ($certificates as $c): ?>
            <div class="card">
                <i class="fas fa-certificate" style="font-size:2rem;color:var(--accent)"></i>
                <h3 class="mt-2"><?= e($c['course_title']) ?></h3>
                <p class="text-muted">ID: <?= e($c['certificate_id']) ?></p>
                <p class="text-muted">Issued: <?= date('M j, Y', strtotime($c['issued_date'])) ?></p>
                <a href="?view=<?= $c['id'] ?>" class="btn btn-primary btn-sm mt-2">View Certificate</a>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
