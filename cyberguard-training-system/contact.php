<?php
require_once __DIR__ . '/includes/auth.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $msg = trim($_POST['message'] ?? '');
    if ($name && $email && $msg) {
        logAudit(null, "Contact form: $name ($email) - " . substr($msg, 0, 100));
        $message = 'Thank you for your message! We will get back to you soon.';
    }
}

$pageTitle = 'Contact Us';
include __DIR__ . '/includes/header.php';
?>

<nav class="navbar">
    <div class="container">
        <a href="<?= BASE_URL ?>/" class="navbar-brand"><i class="fas fa-shield-halved"></i> CyberGuard</a>
        <ul class="navbar-nav">
            <li><a href="<?= BASE_URL ?>/">Home</a></li>
            <li><a href="<?= BASE_URL ?>/about.php">About</a></li>
            <li><a href="<?= BASE_URL ?>/contact.php" class="active">Contact</a></li>
        </ul>
        <div class="navbar-actions">
            <button class="theme-toggle btn-icon" id="themeToggle"><i class="fas fa-moon"></i></button>
            <a href="<?= BASE_URL ?>/login.php" class="btn btn-primary btn-sm">Login</a>
        </div>
    </div>
</nav>

<section style="padding-top:120px;padding-bottom:60px">
    <div class="container">
        <div class="section-header"><h1>Contact Us</h1><p>We'd love to hear from you</p></div>
        <?php if ($message): ?><div class="toast success" style="position:static;margin-bottom:1rem;padding:1rem;border-radius:8px;background:var(--success);color:#fff"><?= e($message) ?></div><?php endif; ?>
        <div class="contact-grid">
            <div class="card">
                <h3>Get in Touch</h3>
                <div class="contact-info-item mt-2"><i class="fas fa-envelope"></i><div><strong>Email</strong><p><?= e(getSetting('contact_email')) ?></p></div></div>
                <div class="contact-info-item"><i class="fas fa-phone"></i><div><strong>Phone</strong><p><?= e(getSetting('contact_phone')) ?></p></div></div>
                <div class="contact-info-item"><i class="fas fa-location-dot"></i><div><strong>Address</strong><p><?= e(getSetting('contact_address')) ?></p></div></div>
            </div>
            <div class="card">
                <form method="POST" data-validate>
                    <?= csrf_field() ?>
                    <div class="form-group"><label>Name</label><input type="text" name="name" class="form-control" required></div>
                    <div class="form-group"><label>Email</label><input type="email" name="email" class="form-control" required></div>
                    <div class="form-group"><label>Message</label><textarea name="message" class="form-control" rows="5" required></textarea></div>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Send Message</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
