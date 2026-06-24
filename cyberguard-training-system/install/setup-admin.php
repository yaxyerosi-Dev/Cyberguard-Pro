<?php
/**
 * Post-install script to set admin password
 * Run once: php install/setup-admin.php
 * Or register admin through the app
 */
require_once __DIR__ . '/../config/database.php';
$hash = password_hash('Admin@123456', PASSWORD_DEFAULT);
$stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = 'admin@cyberguard.com'");
$stmt->execute([$hash]);
echo "Admin password set to: Admin@123456\n";
