<?php
/**
 * CyberGuard Training System - One-time Installer
 * Visit: http://localhost/cyberguard-training-system/install.php
 * Delete this file after installation for security.
 */
require_once __DIR__ . '/config/database.php';

$messages = [];
$errors = [];

try {
    $hash = password_hash('Admin@123456', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = 'admin@cyberguard.com'");
    $stmt->execute([$hash]);
    if ($stmt->rowCount() > 0) {
        $messages[] = 'Admin password set to: Admin@123456';
    } else {
        $stmt = $pdo->prepare("INSERT INTO users (full_name, email, phone, city, password, role, status) VALUES (?, ?, ?, ?, ?, 'admin', 'active')");
        $stmt->execute(['System Administrator', 'admin@cyberguard.com', '+1234567890', 'New York', $hash]);
        $messages[] = 'Admin account created. Email: admin@cyberguard.com | Password: Admin@123456';
    }
    $messages[] = 'Installation complete! You can now login.';
    $messages[] = 'IMPORTANT: Delete install.php after setup for security.';
} catch (Exception $e) {
    $errors[] = 'Error: ' . $e->getMessage();
    $errors[] = 'Make sure you imported database.sql into phpMyAdmin first.';
}
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><title>CyberGuard Installer</title>
<style>body{font-family:Segoe UI,sans-serif;max-width:600px;margin:50px auto;padding:20px;background:#0F172A;color:#F8FAFC}
.card{background:#1E293B;padding:2rem;border-radius:12px;border:1px solid #334155}.success{color:#22C55E}.error{color:#EF4444}a{color:#22C55E}</style></head>
<body><div class="card"><h1>🛡️ CyberGuard Installer</h1>
<?php foreach ($messages as $m): ?><p class="success">✓ <?= htmlspecialchars($m) ?></p><?php endforeach; ?>
<?php foreach ($errors as $e): ?><p class="error">✗ <?= htmlspecialchars($e) ?></p><?php endforeach; ?>
<p><a href="<?= BASE_URL ?>/">Go to Homepage</a> | <a href="<?= BASE_URL ?>/login.php">Login</a></p>
</div></body></html>
