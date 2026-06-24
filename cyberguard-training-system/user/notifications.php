<?php
require_once __DIR__ . '/../includes/auth.php';
requireUser();

$userId = $_SESSION['user_id'];

if (isset($_GET['read'])) {
    $nid = (int)$_GET['read'];
    $stmt = $pdo->prepare('UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?');
    $stmt->execute([$nid, $userId]);
    redirect(BASE_URL . '/user/notifications.php');
}

if (isset($_GET['read_all'])) {
    $stmt = $pdo->prepare('UPDATE notifications SET is_read = 1 WHERE user_id = ?');
    $stmt->execute([$userId]);
    setFlash('success', 'All notifications marked as read.');
    redirect(BASE_URL . '/user/notifications.php');
}

$stmt = $pdo->prepare('SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([$userId]);
$notifications = $stmt->fetchAll();

$pageTitle = 'Notifications';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/user-nav.php';
?>

<div class="dashboard-content">
    <div class="page-header">
        <h1>Notifications</h1>
        <?php if (!empty($notifications)): ?>
        <a href="?read_all=1" class="btn btn-secondary btn-sm">Mark All Read</a>
        <?php endif; ?>
    </div>

    <?php if (empty($notifications)): ?>
        <div class="card empty-state"><i class="fas fa-bell"></i><p>No notifications</p></div>
    <?php else: ?>
        <?php foreach ($notifications as $n): ?>
        <div class="card mb-2" style="<?= !$n['is_read'] ? 'border-left:3px solid var(--accent)' : '' ?>">
            <div class="d-flex justify-between align-center">
                <strong><?= e($n['title']) ?></strong>
                <?php if (!$n['is_read']): ?><a href="?read=<?= $n['id'] ?>" class="btn btn-sm btn-secondary">Mark Read</a><?php endif; ?>
            </div>
            <p class="text-muted mt-1"><?= e($n['message']) ?></p>
            <small class="text-muted"><?= timeAgo($n['created_at']) ?></small>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
