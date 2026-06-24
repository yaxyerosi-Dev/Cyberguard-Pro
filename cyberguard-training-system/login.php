<?php
require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn()) {
    redirect(isAdmin() ? BASE_URL . '/admin/dashboard.php' : BASE_URL . '/user/dashboard.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $errors[] = 'Email and password are required.';
    } else {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            if ($user['status'] !== 'active') {
                $errors[] = 'Your account has been deactivated. Contact administrator.';
            } else {
                loginUser($user);
                redirect($user['role'] === 'admin' ? BASE_URL . '/admin/dashboard.php' : BASE_URL . '/user/dashboard.php');
            }
        } else {
            $errors[] = 'Invalid email or password.';
        }
    }
}

$pageTitle = 'Login';
$bodyClass = 'auth-page-wrapper';
include __DIR__ . '/includes/header.php';
?>

<div class="auth-page">
    <div class="auth-card">
        <div class="auth-header">
            <i class="fas fa-shield-halved"></i>
            <h1>Welcome Back</h1>
            <p>Login to CyberGuard Training System</p>
        </div>

        <?php foreach ($errors as $error): ?>
            <div class="toast danger" style="position:static;margin-bottom:1rem;padding:0.75rem;border-radius:8px;background:var(--danger);color:#fff"><?= e($error) ?></div>
        <?php endforeach; ?>

        <form method="POST" data-validate>
            <?= csrf_field() ?>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" class="form-control" value="<?= e($_POST['email'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="form-group d-flex justify-between align-center">
                <label class="checkbox-group"><input type="checkbox" name="remember"> Remember me</label>
                <a href="<?= BASE_URL ?>/forgot-password.php">Forgot password?</a>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%"><i class="fas fa-sign-in-alt"></i> Login</button>
        </form>

        <div class="auth-footer">
            Don't have an account? <a href="<?= BASE_URL ?>/register.php">Register here</a><br>
            <a href="<?= BASE_URL ?>/">← Back to Home</a>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
