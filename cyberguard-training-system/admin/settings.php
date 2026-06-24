<?php
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $action = $_POST['action'] ?? 'settings';

    if ($action === 'settings') {
        $keys = ['site_name','site_description','contact_email','contact_phone','contact_address','footer_text','social_facebook','social_twitter','social_linkedin'];
        foreach ($keys as $key) {
            if (isset($_POST[$key])) setSetting($key, trim($_POST[$key]));
        }
        if (!empty($_FILES['site_logo']['name'])) {
            $logo = uploadFile($_FILES['site_logo'], 'profiles', ['image/jpeg','image/png','image/gif'], MAX_IMAGE_SIZE);
            if ($logo) setSetting('site_logo', $logo);
        }
        logAudit($_SESSION['user_id'], 'Settings updated');
        $success = 'Settings saved successfully.';
    }

    if ($action === 'password') {
        $user = currentUser();
        $current = $_POST['current_password'] ?? '';
        $newPass = $_POST['new_password'] ?? '';
        if (!password_verify($current, $user['password'])) {
            setFlash('danger', 'Current password incorrect.');
        } elseif (strlen($newPass) < 8) {
            setFlash('danger', 'Password must be at least 8 characters.');
        } else {
            $pdo->prepare('UPDATE users SET password=? WHERE id=?')->execute([password_hash($newPass, PASSWORD_DEFAULT), $_SESSION['user_id']]);
            logAudit($_SESSION['user_id'], 'Admin password changed');
            $success = 'Password updated.';
        }
    }
}

$pageTitle = 'Settings';
include __DIR__ . '/../includes/header.php';
?>

<div class="dashboard-layout">
<?php include __DIR__ . '/../includes/sidebar.php'; ?>
<div class="dashboard-main">
<div class="dashboard-topbar"><h2>System Settings</h2></div>
<div class="dashboard-content">
<?php if ($success): ?><div style="padding:0.75rem;margin-bottom:1rem;border-radius:8px;background:rgba(34,197,94,0.15);color:var(--success)"><?= e($success) ?></div><?php endif; ?>

<div class="grid-2">
<div class="card">
<h3>Website Settings</h3>
<form method="POST" enctype="multipart/form-data" class="mt-2"><?= csrf_field() ?><input type="hidden" name="action" value="settings">
<div class="form-group"><label>System Name</label><input name="site_name" class="form-control" value="<?= e(getSetting('site_name')) ?>"></div>
<div class="form-group"><label>Description</label><textarea name="site_description" class="form-control" rows="2"><?= e(getSetting('site_description')) ?></textarea></div>
<div class="form-group"><label>Logo</label><input type="file" name="site_logo" class="form-control" accept="image/*"></div>
<div class="form-group"><label>Contact Email</label><input name="contact_email" class="form-control" value="<?= e(getSetting('contact_email')) ?>"></div>
<div class="form-group"><label>Contact Phone</label><input name="contact_phone" class="form-control" value="<?= e(getSetting('contact_phone')) ?>"></div>
<div class="form-group"><label>Address</label><input name="contact_address" class="form-control" value="<?= e(getSetting('contact_address')) ?>"></div>
<div class="form-group"><label>Footer Text</label><input name="footer_text" class="form-control" value="<?= e(getSetting('footer_text')) ?>"></div>
<div class="form-row"><div class="form-group"><label>Facebook</label><input name="social_facebook" class="form-control" value="<?= e(getSetting('social_facebook')) ?>"></div>
<div class="form-group"><label>Twitter</label><input name="social_twitter" class="form-control" value="<?= e(getSetting('social_twitter')) ?>"></div></div>
<div class="form-group"><label>LinkedIn</label><input name="social_linkedin" class="form-control" value="<?= e(getSetting('social_linkedin')) ?>"></div>
<button type="submit" class="btn btn-primary">Save Settings</button>
</form></div>

<div class="card">
<h3>Admin Profile & Password</h3>
<p class="text-muted mt-2">Logged in as: <?= e($_SESSION['user_name']) ?> (<?= e($_SESSION['user_email']) ?>)</p>
<form method="POST" class="mt-3"><?= csrf_field() ?><input type="hidden" name="action" value="password">
<div class="form-group"><label>Current Password</label><input type="password" name="current_password" class="form-control" required></div>
<div class="form-group"><label>New Password</label><input type="password" name="new_password" class="form-control" required minlength="8"></div>
<button type="submit" class="btn btn-primary">Change Password</button>
</form></div>
</div>
</div></div></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
