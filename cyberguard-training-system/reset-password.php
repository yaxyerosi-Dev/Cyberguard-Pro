<?php
require_once __DIR__ . '/includes/auth.php';

$token = $_GET['token'] ?? '';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $token = $_POST['token'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE reset_token = ? AND reset_expires > NOW()');
        $stmt->execute([$token]);
        $user = $stmt->fetch();

        if ($user) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('UPDATE users SET password = ?, reset_token = NULL, reset_expires = NULL WHERE id = ?');
            $stmt->execute([$hash, $user['id']]);
            logAudit($user['id'], 'Password reset completed');
            $success = 'Password updated successfully. You can now login.';
        } else {
            $error = 'Invalid or expired reset token.';
        }
    }
}

$pageTitle = 'Reset Password';
include __DIR__ . '/includes/header.php';
?>

<div class="auth-page">
    <div class="auth-card">
        <div class="auth-header">
            <i class="fas fa-lock"></i>
            <h1>Reset Password</h1>
            <p>Enter your new password</p>
        </div>

        <?php if ($success): ?>
            <div style="padding:0.75rem;margin-bottom:1rem;border-radius:8px;background:rgba(34,197,94,0.15);color:var(--success)"><?= e($success) ?> <a href="<?= BASE_URL ?>/login.php">Login now</a></div>
        <?php else: ?>
            <?php if ($error): ?><div style="padding:0.75rem;margin-bottom:1rem;border-radius:8px;background:rgba(239,68,68,0.15);color:var(--danger)"><?= e($error) ?></div><?php endif; ?>
            <form method="POST" data-validate>
                <?= csrf_field() ?>
                <input type="hidden" name="token" value="<?= e($token) ?>">
                <div class="form-group">
                    <label>New Password</label>
                    <input type="password" name="password" class="form-control" required minlength="8">
                </div>
                <div class="form-group">
                    <label>Confirm Password</label>
                    <input type="password" name="confirm_password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%">Reset Password</button>
            </form>
        <?php endif; ?>
        <div class="auth-footer"><a href="<?= BASE_URL ?>/login.php">← Back to Login</a></div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
