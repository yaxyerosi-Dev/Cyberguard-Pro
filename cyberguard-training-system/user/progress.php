<?php
require_once __DIR__ . '/../includes/auth.php';
requireUser();

$userId = $_SESSION['user_id'];

$stmt = $pdo->prepare('SELECT e.*, c.title, c.category, (SELECT COUNT(*) FROM lessons l WHERE l.course_id = c.id) as total_lessons, (SELECT COUNT(*) FROM lesson_progress lp WHERE lp.course_id = c.id AND lp.user_id = ? AND lp.is_completed = 1) as completed_lessons FROM enrollments e JOIN courses c ON e.course_id = c.id WHERE e.user_id = ? ORDER BY e.enrolled_at DESC');
$stmt->execute([$userId, $userId]);
$enrollments = $stmt->fetchAll();

$pageTitle = 'My Progress';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/user-nav.php';
?>

<div class="dashboard-content print-report">
    <div class="print-header print-only">
        <h1><?= e(getSetting('site_name')) ?></h1>
        <h2>Learning Progress Report</h2>
        <p>User: <?= e($_SESSION['user_name']) ?> | Generated: <?= date('Y-m-d H:i:s') ?></p>
    </div>
    <div class="page-header">
        <h1>My Progress</h1>
        <div class="page-actions no-print">
            <button onclick="window.print()" class="btn btn-secondary btn-sm"><i class="fas fa-print"></i> Print</button>
        </div>
    </div>

    <?php if (empty($enrollments)): ?>
        <div class="card empty-state"><i class="fas fa-chart-line"></i><p>No progress yet. <a href="<?= BASE_URL ?>/user/courses.php">Browse courses</a></p></div>
    <?php else: ?>
        <?php foreach ($enrollments as $en): ?>
        <div class="card mb-3">
            <div class="d-flex justify-between align-center flex-wrap gap-2">
                <div>
                    <span class="badge badge-info"><?= e($en['category']) ?></span>
                    <h3><?= e($en['title']) ?></h3>
                </div>
                <span class="badge badge-<?= $en['status'] === 'completed' ? 'success' : 'warning' ?>"><?= ucfirst($en['status']) ?></span>
            </div>
            <div class="progress-label mt-2"><span>Lessons: <?= $en['completed_lessons'] ?>/<?= $en['total_lessons'] ?></span><span><?= $en['progress_percentage'] ?>%</span></div>
            <div class="progress-bar"><div class="progress-fill" style="width:<?= $en['progress_percentage'] ?>%"></div></div>
            <div class="mt-2">
                <small class="text-muted">Enrolled: <?= date('M j, Y', strtotime($en['enrolled_at'])) ?></small>
                <?php if ($en['completed_at']): ?><small class="text-muted"> | Completed: <?= date('M j, Y', strtotime($en['completed_at'])) ?></small><?php endif; ?>
            </div>
            <a href="<?= BASE_URL ?>/user/course-details.php?id=<?= $en['course_id'] ?>" class="btn btn-primary btn-sm mt-2 no-print">Continue</a>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
