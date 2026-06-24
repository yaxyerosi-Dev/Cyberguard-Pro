<?php
require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn()) {
    redirect(BASE_URL . '/user/dashboard.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();

    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $terms = isset($_POST['terms']);

    if (empty($fullName)) $errors[] = 'Full name is required.';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
    if (empty($phone)) $errors[] = 'Phone number is required.';
    if (empty($city)) $errors[] = 'City/Location is required.';
    if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';
    if ($password !== $confirmPassword) $errors[] = 'Passwords do not match.';
    if (!$terms) $errors[] = 'You must accept the Terms & Conditions.';

    if (empty($errors)) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'Email address is already registered.';
        }
    }

    $profilePicture = null;
    if (empty($errors) && !empty($_FILES['profile_picture']['name'])) {
        $profilePicture = uploadFile($_FILES['profile_picture'], 'profiles', ['image/jpeg', 'image/png', 'image/gif', 'image/webp'], MAX_IMAGE_SIZE);
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO users (full_name, email, phone, city, profile_picture, password, role, status) VALUES (?, ?, ?, ?, ?, ?, "user", "active")');
        $stmt->execute([$fullName, $email, $phone, $city, $profilePicture, $hash]);
        $userId = (int)$pdo->lastInsertId();
        logAudit($userId, 'User registered');
        createNotification($userId, 'Welcome!', 'Welcome to CyberGuard Training System. Start exploring our courses!');
        setFlash('success', 'Registration successful! Please login.');
        redirect(BASE_URL . '/login.php');
    }
}

$pageTitle = 'Register';
include __DIR__ . '/includes/header.php';
?>

<div class="auth-page">
    <div class="auth-card" style="max-width:560px">
        <div class="auth-header">
            <i class="fas fa-user-plus"></i>
            <h1>Create Account</h1>
            <p>Join CyberGuard Training System</p>
        </div>

        <?php foreach ($errors as $error): ?>
            <div style="padding:0.75rem;margin-bottom:1rem;border-radius:8px;background:rgba(239,68,68,0.15);color:var(--danger)"><?= e($error) ?></div>
        <?php endforeach; ?>

        <form method="POST" enctype="multipart/form-data" data-validate>
            <?= csrf_field() ?>
            <div class="form-group">
                <label>Full Name *</label>
                <input type="text" name="full_name" class="form-control" value="<?= e($_POST['full_name'] ?? '') ?>" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Email Address *</label>
                    <input type="email" name="email" class="form-control" value="<?= e($_POST['email'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Phone Number *</label>
                    <input type="tel" name="phone" class="form-control" value="<?= e($_POST['phone'] ?? '') ?>" required>
                </div>
            </div>
            <div class="form-group">
                <label>City / Location *</label>
                <input type="text" name="city" class="form-control" value="<?= e($_POST['city'] ?? '') ?>" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Password * (min 8 chars)</label>
                    <input type="password" name="password" class="form-control" required minlength="8">
                </div>
                <div class="form-group">
                    <label>Confirm Password *</label>
                    <input type="password" name="confirm_password" class="form-control" required>
                </div>
            </div>
            <div class="form-group">
                <label>Profile Picture (Optional)</label>
                <input type="file" name="profile_picture" class="form-control" accept="image/*">
            </div>
            <div class="form-group">
                <label class="checkbox-group">
                    <input type="checkbox" name="terms" required>
                    I accept the <a href="#">Terms & Conditions</a>
                </label>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%"><i class="fas fa-user-plus"></i> Register</button>
        </form>

        <div class="auth-footer">
            Already have an account? <a href="<?= BASE_URL ?>/login.php">Login here</a>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
