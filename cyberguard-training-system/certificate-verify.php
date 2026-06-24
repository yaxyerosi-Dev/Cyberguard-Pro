<?php
require_once __DIR__ . '/includes/auth.php';

$certId = trim($_GET['id'] ?? $_POST['certificate_id'] ?? '');
$certificate = null;
$verified = false;

if ($certId) {
    $stmt = $pdo->prepare('SELECT c.*, u.full_name, co.title as course_title FROM certificates c JOIN users u ON c.user_id = u.id JOIN courses co ON c.course_id = co.id WHERE c.certificate_id = ?');
    $stmt->execute([$certId]);
    $certificate = $stmt->fetch();
    $verified = (bool)$certificate;
}

$pageTitle = 'Verify Certificate';
include __DIR__ . '/includes/header.php';
?>

<nav class="navbar">
    <div class="container">
        <a href="<?= BASE_URL ?>/" class="navbar-brand"><i class="fas fa-shield-halved"></i> CyberGuard</a>
        <div class="navbar-actions">
            <button class="theme-toggle btn-icon" id="themeToggle"><i class="fas fa-moon"></i></button>
            <a href="<?= BASE_URL ?>/" class="btn btn-secondary btn-sm">Home</a>
        </div>
    </div>
</nav>

<section style="padding-top:120px;padding-bottom:60px">
    <div class="container" style="max-width:700px">
        <div class="section-header">
            <h1><i class="fas fa-certificate" style="color:var(--accent)"></i> Certificate Verification</h1>
            <p>Enter a certificate ID or scan the QR code to verify authenticity</p>
        </div>

        <div class="card mb-3">
            <form method="GET">
                <div class="form-group">
                    <label>Certificate ID</label>
                    <input type="text" name="id" class="form-control" value="<?= e($certId) ?>" placeholder="e.g. CG-A1B2C3D4-2026" required>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Verify Certificate</button>
            </form>
        </div>

        <?php if ($certId): ?>
            <?php if ($verified): ?>
                <div class="card" style="border-color:var(--success)">
                    <div class="text-center mb-2"><i class="fas fa-check-circle" style="font-size:3rem;color:var(--success)"></i></div>
                    <h2 class="text-center" style="color:var(--success)">Certificate Verified ✓</h2>
                    <table class="data-table mt-3">
                        <tr><th>Certificate ID</th><td><?= e($certificate['certificate_id']) ?></td></tr>
                        <tr><th>Recipient</th><td><?= e($certificate['full_name']) ?></td></tr>
                        <tr><th>Course</th><td><?= e($certificate['course_title']) ?></td></tr>
                        <tr><th>Issue Date</th><td><?= date('F j, Y', strtotime($certificate['issued_date'])) ?></td></tr>
                        <tr><th>Status</th><td><span class="badge badge-success">Valid</span></td></tr>
                    </table>
                    <div class="text-center mt-3">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&data=<?= urlencode($certificate['qr_code']) ?>" alt="QR Code">
                    </div>
                </div>
            <?php else: ?>
                <div class="card" style="border-color:var(--danger)">
                    <div class="text-center"><i class="fas fa-times-circle" style="font-size:3rem;color:var(--danger)"></i></div>
                    <h2 class="text-center mt-2" style="color:var(--danger)">Certificate Not Found</h2>
                    <p class="text-center text-muted mt-2">The certificate ID "<?= e($certId) ?>" could not be verified. Please check the ID and try again.</p>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
