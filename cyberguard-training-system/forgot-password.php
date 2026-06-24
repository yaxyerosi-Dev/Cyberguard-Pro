<?php
require_once __DIR__ . '/includes/auth.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $email = trim($_POST['email'] ?? '');

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user) {
            $token = bin2hex(random_bytes(32));
            $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
            $stmt = $pdo->prepare('UPDATE users SET reset_token = ?, reset_expires = ? WHERE id = ?');
            $stmt->execute([$token, $expires, $user['id']]);
            logAudit($user['id'], 'Password reset requested');
        }
        $message = 'If an account exists with that email, a reset link has been sent. Check: ' . BASE_URL . '/reset-password.php?token=YOUR_TOKEN (Demo: contact admin for reset)';
    }
}

$pageTitle = 'Forgot Password';
include __DIR__ . '/includes/header.php';
?>

<div class="auth-page">
    <div class="auth-card">
        <div class="auth-header">
            <i class="fas fa-key"></i>
            <h1>Forgot Password</h1>
            <p>Enter your email to reset your password</p>
        </div>

        <?php if ($message): ?><div style="padding:0.75rem;margin-bottom:1rem;border-radius:8px;background:rgba(34,197,94,0.15);color:var(--success)"><?= e($message) ?></div><?php endif; ?>
        <?php if ($error): ?><div style="padding:0.75rem;margin-bottom:1rem;border-radius:8px;background:rgba(239,68,68,0.15);color:var(--danger)"><?= e($error) ?></div><?php endif; ?>

        <form method="POST" data-validate>
            <?= csrf_field() ?>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%">Send Reset Link</button>
        </form>
        <div class="auth-footer"><a href="<?= BASE_URL ?>/login.php">← Back to Login</a></div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
