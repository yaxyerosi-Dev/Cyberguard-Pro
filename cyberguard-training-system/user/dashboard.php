<?php
require_once __DIR__ . '/../includes/auth.php';
requireUser();

$userId = $_SESSION['user_id'];

$stmt = $pdo->prepare('SELECT COUNT(*) FROM enrollments WHERE user_id = ?');
$stmt->execute([$userId]);
$totalEnrolled = (int)$stmt->fetchColumn();

$stmt = $pdo->prepare('SELECT COUNT(*) FROM lesson_progress WHERE user_id = ? AND is_completed = 1');
$stmt->execute([$userId]);
$completedLessons = (int)$stmt->fetchColumn();

$stmt = $pdo->prepare('SELECT COUNT(*) FROM enrollments WHERE user_id = ? AND status = "completed"');
$stmt->execute([$userId]);
$completedCourses = (int)$stmt->fetchColumn();

$stmt = $pdo->prepare('SELECT AVG(score * 100.0 / NULLIF(total_marks, 0)) FROM quiz_attempts WHERE user_id = ?');
$stmt->execute([$userId]);
$avgQuizScore = round((float)$stmt->fetchColumn() ?: 0);

$stmt = $pdo->prepare('SELECT COUNT(*) FROM certificates WHERE user_id = ?');
$stmt->execute([$userId]);
$certCount = (int)$stmt->fetchColumn();

$stmt = $pdo->prepare('SELECT e.*, c.title, c.category FROM enrollments e JOIN courses c ON e.course_id = c.id WHERE e.user_id = ? ORDER BY e.enrolled_at DESC LIMIT 5');
$stmt->execute([$userId]);
$recentEnrollments = $stmt->fetchAll();

$stmt = $pdo->prepare('SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 5');
$stmt->execute([$userId]);
$notifications = $stmt->fetchAll();

$stmt = $pdo->prepare('SELECT al.*, u.full_name FROM audit_logs al LEFT JOIN users u ON al.user_id = u.id WHERE al.user_id = ? ORDER BY al.created_at DESC LIMIT 5');
$stmt->execute([$userId]);
$recentActivity = $stmt->fetchAll();

$pageTitle = 'Dashboard';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/user-nav.php';
?>

<div class="dashboard-content">
    <div class="page-header">
        <h1>Welcome, <?= e($_SESSION['user_name']) ?>!</h1>
    </div>

    <div class="dashboard-stats">
        <div class="card dashboard-stat"><div class="icon green"><i class="fas fa-book"></i></div><div><div class="value"><?= $totalEnrolled ?></div><div class="label">Enrolled Courses</div></div></div>
        <div class="card dashboard-stat"><div class="icon blue"><i class="fas fa-check-circle"></i></div><div><div class="value"><?= $completedLessons ?></div><div class="label">Completed Lessons</div></div></div>
        <div class="card dashboard-stat"><div class="icon orange"><i class="fas fa-graduation-cap"></i></div><div><div class="value"><?= $completedCourses ?></div><div class="label">Completed Courses</div></div></div>
        <div class="card dashboard-stat"><div class="icon green"><i class="fas fa-chart-bar"></i></div><div><div class="value"><?= $avgQuizScore ?>%</div><div class="label">Avg Quiz Score</div></div></div>
        <div class="card dashboard-stat"><div class="icon blue"><i class="fas fa-certificate"></i></div><div><div class="value"><?= $certCount ?></div><div class="label">Certificates</div></div></div>
    </div>

    <div class="grid-2">
        <div class="card">
            <h3><i class="fas fa-play-circle" style="color:var(--accent)"></i> Continue Learning</h3>
            <?php if (empty($recentEnrollments)): ?>
                <div class="empty-state"><i class="fas fa-book-open"></i><p>No courses yet. <a href="<?= BASE_URL ?>/user/courses.php">Browse courses</a></p></div>
            <?php else: ?>
                <?php foreach ($recentEnrollments as $en): ?>
                <div class="mb-2" style="padding:1rem;border:1px solid var(--border);border-radius:8px">
                    <div class="d-flex justify-between align-center">
                        <strong><?= e($en['title']) ?></strong>
                        <span class="badge badge-info"><?= $en['progress_percentage'] ?>%</span>
                    </div>
                    <div class="progress-bar mt-1"><div class="progress-fill" style="width:<?= $en['progress_percentage'] ?>%"></div></div>
                    <a href="<?= BASE_URL ?>/user/course-details.php?id=<?= $en['course_id'] ?>" class="btn btn-primary btn-sm mt-2">Continue</a>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="card">
            <h3><i class="fas fa-bell" style="color:var(--accent)"></i> Notifications</h3>
            <?php if (empty($notifications)): ?>
                <p class="text-muted">No notifications</p>
            <?php else: ?>
                <?php foreach ($notifications as $n): ?>
                <div class="mb-2" style="padding:0.75rem;border-bottom:1px solid var(--border)">
                    <strong><?= e($n['title']) ?></strong>
                    <p class="text-muted" style="font-size:0.875rem"><?= e($n['message']) ?></p>
                    <small class="text-muted"><?= timeAgo($n['created_at']) ?></small>
                </div>
                <?php endforeach; ?>
                <a href="<?= BASE_URL ?>/user/notifications.php" class="btn btn-secondary btn-sm mt-2">View All</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
