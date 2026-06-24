<?php
require_once __DIR__ . '/../includes/auth.php';
requireUser();

$userId = $_SESSION['user_id'];
$user = currentUser();
$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $action = $_POST['action'] ?? 'profile';

    if ($action === 'profile') {
        $fullName = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $city = trim($_POST['city'] ?? '');

        if (empty($fullName)) $errors[] = 'Full name is required.';
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required.';
        if (empty($phone)) $errors[] = 'Phone is required.';
        if (empty($city)) $errors[] = 'City is required.';

        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? AND id != ?');
        $stmt->execute([$email, $userId]);
        if ($stmt->fetch()) $errors[] = 'Email already in use.';

        $profilePicture = $user['profile_picture'];
        if (!empty($_FILES['profile_picture']['name'])) {
            $uploaded = uploadFile($_FILES['profile_picture'], 'profiles', ['image/jpeg', 'image/png', 'image/gif'], MAX_IMAGE_SIZE);
            if ($uploaded) $profilePicture = $uploaded;
        }

        if (empty($errors)) {
            $stmt = $pdo->prepare('UPDATE users SET full_name=?, email=?, phone=?, city=?, profile_picture=? WHERE id=?');
            $stmt->execute([$fullName, $email, $phone, $city, $profilePicture, $userId]);
            $_SESSION['user_name'] = $fullName;
            $_SESSION['user_email'] = $email;
            $_SESSION['user_picture'] = $profilePicture;
            logAudit($userId, 'Profile updated');
            $success = 'Profile updated successfully.';
            $user = currentUser();
        }
    }

    if ($action === 'password') {
        $current = $_POST['current_password'] ?? '';
        $newPass = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        if (!password_verify($current, $user['password'])) $errors[] = 'Current password is incorrect.';
        if (strlen($newPass) < 8) $errors[] = 'New password must be at least 8 characters.';
        if ($newPass !== $confirm) $errors[] = 'Passwords do not match.';

        if (empty($errors)) {
            $hash = password_hash($newPass, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('UPDATE users SET password = ? WHERE id = ?');
            $stmt->execute([$hash, $userId]);
            logAudit($userId, 'Password changed');
            $success = 'Password changed successfully.';
        }
    }
}

$stmt = $pdo->prepare('SELECT cert.*, co.title FROM certificates cert JOIN courses co ON cert.course_id = co.id WHERE cert.user_id = ? ORDER BY cert.issued_date DESC');
$stmt->execute([$userId]);
$certs = $stmt->fetchAll();

$stmt = $pdo->prepare('SELECT qa.*, q.title as quiz_title FROM quiz_attempts qa JOIN quizzes q ON qa.quiz_id = q.id WHERE qa.user_id = ? ORDER BY qa.attempted_at DESC LIMIT 10');
$stmt->execute([$userId]);
$quizHistory = $stmt->fetchAll();

$pageTitle = 'My Profile';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/user-nav.php';
?>

<div class="dashboard-content print-report">
    <div class="print-header print-only">
        <h1><?= e(getSetting('site_name')) ?></h1>
        <h2>User Profile & Learning History</h2>
        <p>Generated: <?= date('Y-m-d H:i:s') ?></p>
    </div>
    <div class="page-header">
        <h1>My Profile</h1>
        <button onclick="window.print()" class="btn btn-secondary btn-sm no-print"><i class="fas fa-print"></i> Print</button>
    </div>

    <?php if ($success): ?><div class="toast success" style="position:static;padding:0.75rem;margin-bottom:1rem;border-radius:8px;background:var(--success);color:#fff"><?= e($success) ?></div><?php endif; ?>
    <?php foreach ($errors as $err): ?><div style="padding:0.75rem;margin-bottom:0.5rem;border-radius:8px;background:rgba(239,68,68,0.15);color:var(--danger)"><?= e($err) ?></div><?php endforeach; ?>

    <div class="grid-2">
        <div class="card">
            <h3>Profile Information</h3>
            <form method="POST" enctype="multipart/form-data" class="mt-2" data-validate>
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="profile">
                <div class="text-center mb-3">
                    <?php if ($user['profile_picture']): ?>
                        <img src="<?= BASE_URL ?>/uploads/<?= e($user['profile_picture']) ?>" class="user-avatar" style="width:80px;height:80px" alt="">
                    <?php else: ?>
                        <div class="user-avatar" style="width:80px;height:80px;display:inline-flex;align-items:center;justify-content:center;font-size:2rem"><?= strtoupper(substr($user['full_name'],0,1)) ?></div>
                    <?php endif; ?>
                </div>
                <div class="form-group"><label>Full Name</label><input type="text" name="full_name" class="form-control" value="<?= e($user['full_name']) ?>" required></div>
                <div class="form-group"><label>Email</label><input type="email" name="email" class="form-control" value="<?= e($user['email']) ?>" required></div>
                <div class="form-row">
                    <div class="form-group"><label>Phone</label><input type="tel" name="phone" class="form-control" value="<?= e($user['phone']) ?>" required></div>
                    <div class="form-group"><label>City</label><input type="text" name="city" class="form-control" value="<?= e($user['city']) ?>" required></div>
                </div>
                <div class="form-group"><label>Profile Picture</label><input type="file" name="profile_picture" class="form-control" accept="image/*"></div>
                <button type="submit" class="btn btn-primary no-print">Update Profile</button>
            </form>
        </div>
        <div class="card">
            <h3>Change Password</h3>
            <form method="POST" class="mt-2" data-validate>
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="password">
                <div class="form-group"><label>Current Password</label><input type="password" name="current_password" class="form-control" required></div>
                <div class="form-group"><label>New Password</label><input type="password" name="new_password" class="form-control" required minlength="8"></div>
                <div class="form-group"><label>Confirm Password</label><input type="password" name="confirm_password" class="form-control" required></div>
                <button type="submit" class="btn btn-primary no-print">Change Password</button>
            </form>
        </div>
    </div>

    <div class="card mt-3">
        <h3>Learning History</h3>
        <table class="data-table mt-2">
            <thead><tr><th>Quiz</th><th>Score</th><th>Status</th><th>Date</th></tr></thead>
            <tbody>
            <?php if (empty($quizHistory)): ?>
                <tr><td colspan="4" class="text-center text-muted">No quiz attempts yet</td></tr>
            <?php else: foreach ($quizHistory as $qh): ?>
                <tr>
                    <td><?= e($qh['quiz_title']) ?></td>
                    <td><?= $qh['score'] ?>/<?= $qh['total_marks'] ?></td>
                    <td><span class="badge badge-<?= $qh['status']==='passed'?'success':'danger' ?>"><?= ucfirst($qh['status']) ?></span></td>
                    <td><?= date('M j, Y', strtotime($qh['attempted_at'])) ?></td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>

    <div class="card mt-3">
        <h3>Earned Certificates (<?= count($certs) ?>)</h3>
        <?php if (empty($certs)): ?><p class="text-muted mt-2">No certificates yet</p>
        <?php else: foreach ($certs as $c): ?>
            <p><i class="fas fa-certificate" style="color:var(--accent)"></i> <?= e($c['title']) ?> - <?= e($c['certificate_id']) ?> (<?= date('M j, Y', strtotime($c['issued_date'])) ?>)</p>
        <?php endforeach; endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
