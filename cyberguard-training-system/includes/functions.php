<?php
/**
 * Helper Functions
 */

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function e(?string $str): string
{
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array
{
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function getSetting(string $key, string $default = ''): string
{
    global $pdo;
    static $cache = [];
    if (isset($cache[$key])) return $cache[$key];
    $stmt = $pdo->prepare('SELECT setting_value FROM settings WHERE setting_key = ?');
    $stmt->execute([$key]);
    $row = $stmt->fetch();
    $cache[$key] = $row ? $row['setting_value'] : $default;
    return $cache[$key];
}

function setSetting(string $key, string $value): void
{
    global $pdo;
    $stmt = $pdo->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?, updated_at = NOW()');
    $stmt->execute([$key, $value, $value]);
}

function logAudit(?int $userId, string $action): void
{
    global $pdo;
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    $stmt = $pdo->prepare('INSERT INTO audit_logs (user_id, action, ip_address) VALUES (?, ?, ?)');
    $stmt->execute([$userId, $action, $ip]);
}

function createNotification(int $userId, string $title, string $message): void
{
    global $pdo;
    $stmt = $pdo->prepare('INSERT INTO notifications (user_id, title, message) VALUES (?, ?, ?)');
    $stmt->execute([$userId, $title, $message]);
}

function paginate(int $total, int $perPage = 10, int $page = 1): array
{
    $page = max(1, $page);
    $totalPages = max(1, (int)ceil($total / $perPage));
    $page = min($page, $totalPages);
    $offset = ($page - 1) * $perPage;
    return ['page' => $page, 'per_page' => $perPage, 'total' => $total, 'total_pages' => $totalPages, 'offset' => $offset];
}

function renderPagination(int $page, int $totalPages, string $baseUrl): string
{
    if ($totalPages <= 1) return '';
    $html = '<nav class="pagination-nav"><ul class="pagination">';
    for ($i = 1; $i <= $totalPages; $i++) {
        $active = $i === $page ? ' active' : '';
        $sep = strpos($baseUrl, '?') !== false ? '&' : '?';
        $html .= '<li><a class="page-link' . $active . '" href="' . e($baseUrl . $sep . 'page=' . $i) . '">' . $i . '</a></li>';
    }
    $html .= '</ul></nav>';
    return $html;
}

function uploadFile(array $file, string $folder, array $allowedTypes, int $maxSize): ?string
{
    if ($file['error'] !== UPLOAD_ERR_OK || empty($file['tmp_name'])) return null;
    if ($file['size'] > $maxSize) return null;

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowedExts = array_map(fn($t) => explode('/', $t)[1] ?? $t, $allowedTypes);
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'mp4', 'webm', 'pdf'])) {
        $mime = mime_content_type($file['tmp_name']);
        if (!in_array($mime, $allowedTypes)) return null;
    }

    $filename = uniqid('cg_', true) . '.' . $ext;
    $destDir = UPLOAD_PATH . $folder . '/';
    if (!is_dir($destDir)) mkdir($destDir, 0755, true);
    $dest = $destDir . $filename;
    if (move_uploaded_file($file['tmp_name'], $dest)) {
        return $folder . '/' . $filename;
    }
    return null;
}

function generateCertificateId(): string
{
    return 'CG-' . strtoupper(substr(md5(uniqid((string)mt_rand(), true)), 0, 8)) . '-' . date('Y');
}

function updateCourseProgress(int $userId, int $courseId): void
{
    global $pdo;

    $stmt = $pdo->prepare('SELECT COUNT(*) FROM lessons WHERE course_id = ?');
    $stmt->execute([$courseId]);
    $totalLessons = (int)$stmt->fetchColumn();

    $stmt = $pdo->prepare('SELECT COUNT(*) FROM lesson_progress WHERE user_id = ? AND course_id = ? AND is_completed = 1');
    $stmt->execute([$userId, $courseId]);
    $completedLessons = (int)$stmt->fetchColumn();

    $stmt = $pdo->prepare('SELECT q.id FROM quizzes q WHERE q.course_id = ? LIMIT 1');
    $stmt->execute([$courseId]);
    $quiz = $stmt->fetch();
    $quizPassed = false;
    if ($quiz) {
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM quiz_attempts WHERE user_id = ? AND quiz_id = ? AND status = "passed"');
        $stmt->execute([$userId, $quiz['id']]);
        $quizPassed = (int)$stmt->fetchColumn() > 0;
    } else {
        $quizPassed = true;
    }

    $lessonProgress = $totalLessons > 0 ? ($completedLessons / $totalLessons) * 80 : 80;
    $quizProgress = $quizPassed ? 20 : 0;
    $percentage = (int)round($lessonProgress + $quizProgress);

    $status = 'in_progress';
    $completedAt = null;
    if ($percentage >= 100 && ($totalLessons === 0 || $completedLessons >= $totalLessons) && $quizPassed) {
        $status = 'completed';
        $percentage = 100;
        $completedAt = date('Y-m-d H:i:s');
        
        $stmt = $pdo->prepare('SELECT status FROM enrollments WHERE user_id = ? AND course_id = ?');
        $stmt->execute([$userId, $courseId]);
        $wasCompleted = ($stmt->fetch()['status'] ?? '') === 'completed';
        
        issueCertificate($userId, $courseId);
        
        if (!$wasCompleted) {
            $stmt = $pdo->prepare('SELECT title FROM courses WHERE id = ?');
            $stmt->execute([$courseId]);
            $course = $stmt->fetch();
            createNotification($userId, 'Course Completed!', 'Congratulations! You completed "' . ($course['title'] ?? 'course') . '".');
        }
    }

    $stmt = $pdo->prepare('UPDATE enrollments SET progress_percentage = ?, status = ?, completed_at = COALESCE(completed_at, ?) WHERE user_id = ? AND course_id = ?');
    $stmt->execute([$percentage, $status, $completedAt, $userId, $courseId]);
}

function issueCertificate(int $userId, int $courseId): void
{
    global $pdo;
    $stmt = $pdo->prepare('SELECT id FROM certificates WHERE user_id = ? AND course_id = ?');
    $stmt->execute([$userId, $courseId]);
    if ($stmt->fetch()) return;

    $certId = generateCertificateId();
    $qrData = BASE_URL . '/certificate-verify.php?id=' . urlencode($certId);
    $stmt = $pdo->prepare('INSERT INTO certificates (user_id, course_id, certificate_id, qr_code, issued_date) VALUES (?, ?, ?, ?, NOW())');
    $stmt->execute([$userId, $courseId, $certId, $qrData]);

    $stmt = $pdo->prepare('SELECT title FROM courses WHERE id = ?');
    $stmt->execute([$courseId]);
    $course = $stmt->fetch();
    createNotification($userId, 'Certificate Ready!', 'Your certificate for "' . ($course['title'] ?? 'course') . '" is now available.');
    logAudit($userId, 'Certificate issued: ' . $certId);
}

function exportCSV(array $headers, array $rows, string $filename): void
{
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    $out = fopen('php://output', 'w');
    fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
    fputcsv($out, $headers);
    foreach ($rows as $row) fputcsv($out, $row);
    fclose($out);
    exit;
}

function exportExcel(array $headers, array $rows, string $filename, string $title = 'Report'): void
{
    header('Content-Type: application/vnd.ms-excel; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    echo '<html><head><meta charset="UTF-8"></head><body>';
    echo '<h2>' . e($title) . '</h2>';
    echo '<p>Generated: ' . date('Y-m-d H:i:s') . '</p>';
    echo '<table border="1"><tr>';
    foreach ($headers as $h) echo '<th>' . e($h) . '</th>';
    echo '</tr>';
    foreach ($rows as $row) {
        echo '<tr>';
        foreach ($row as $cell) echo '<td>' . e((string)$cell) . '</td>';
        echo '</tr>';
    }
    echo '</table></body></html>';
    exit;
}

function exportPDF(array $headers, array $rows, string $filename, string $title = 'Report'): void
{
    header('Content-Type: text/html; charset=utf-8');
    echo '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>' . e($title) . '</title>';
    echo '<link rel="stylesheet" href="' . BASE_URL . '/assets/css/print.css">';
    echo '<style>body{font-family:Arial,sans-serif;padding:20px}table{width:100%;border-collapse:collapse}th,td{border:1px solid #333;padding:8px;text-align:left}th{background:#1e293b;color:#fff}</style>';
    echo '</head><body class="print-report">';
    echo '<div class="print-header"><h1>' . e(getSetting('site_name', SITE_NAME)) . '</h1><h2>' . e($title) . '</h2><p>Generated: ' . date('Y-m-d H:i:s') . '</p></div>';
    echo '<table><tr>';
    foreach ($headers as $h) echo '<th>' . e($h) . '</th>';
    echo '</tr>';
    foreach ($rows as $row) {
        echo '<tr>';
        foreach ($row as $cell) echo '<td>' . e((string)$cell) . '</td>';
        echo '</tr>';
    }
    echo '</table>';
    echo '<script>window.onload=function(){window.print();}</script></body></html>';
    exit;
}

function timeAgo(string $datetime): string
{
    $time = strtotime($datetime);
    $diff = time() - $time;
    if ($diff < 60) return 'Just now';
    if ($diff < 3600) return floor($diff / 60) . ' min ago';
    if ($diff < 86400) return floor($diff / 3600) . ' hours ago';
    if ($diff < 604800) return floor($diff / 86400) . ' days ago';
    return date('M j, Y', $time);
}

function getUnreadNotifications(int $userId): int
{
    global $pdo;
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0');
    $stmt->execute([$userId]);
    return (int)$stmt->fetchColumn();
}
