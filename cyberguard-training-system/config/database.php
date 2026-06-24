<?php
/**
 * CyberGuard Training System - Database Configuration
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'cyberguard_training');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

define('BASE_URL', '/cyberguard-training-system');
define('SITE_NAME', 'CyberGuard Training System');
define('UPLOAD_PATH', __DIR__ . '/../uploads/');
define('MAX_IMAGE_SIZE', 5 * 1024 * 1024); // 5MB
define('MAX_VIDEO_SIZE', 100 * 1024 * 1024); // 100MB

try {
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    die('Database connection failed. Please check config/database.php and import database.sql');
}
