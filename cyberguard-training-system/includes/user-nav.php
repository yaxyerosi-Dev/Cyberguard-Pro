<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$unread = getUnreadNotifications($_SESSION['user_id']);
?>
<nav class="user-navbar no-print">
    <a href="<?= BASE_URL ?>/user/dashboard.php" class="navbar-brand"><i class="fas fa-shield-halved"></i> CyberGuard</a>
    <ul class="user-nav-links">
        <li><a href="<?= BASE_URL ?>/user/dashboard.php" class="<?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">Dashboard</a></li>
        <li><a href="<?= BASE_URL ?>/user/courses.php" class="<?= in_array($currentPage, ['courses.php','course-details.php']) ? 'active' : '' ?>">Courses</a></li>
        <li><a href="<?= BASE_URL ?>/user/progress.php" class="<?= $currentPage === 'progress.php' ? 'active' : '' ?>">Progress</a></li>
        <li><a href="<?= BASE_URL ?>/user/certificates.php" class="<?= $currentPage === 'certificates.php' ? 'active' : '' ?>">Certificates</a></li>
    </ul>
    <div class="user-nav-actions">
        <button class="theme-toggle btn-icon" id="themeToggle"><i class="fas fa-moon"></i></button>
        <a href="<?= BASE_URL ?>/user/notifications.php" class="notification-badge">
            <i class="fas fa-bell"></i>
            <?php if ($unread > 0): ?><span class="badge"><?= $unread ?></span><?php endif; ?>
        </a>
        <a href="<?= BASE_URL ?>/user/profile.php">
            <?php if (!empty($_SESSION['user_picture'])): ?>
                <img src="<?= BASE_URL ?>/uploads/<?= e($_SESSION['user_picture']) ?>" class="user-avatar" alt="">
            <?php else: ?>
                <div class="user-avatar d-flex align-center" style="display:inline-flex;align-items:center;justify-content:center;color:#fff;font-size:0.875rem"><?= strtoupper(substr($_SESSION['user_name'], 0, 1)) ?></div>
            <?php endif; ?>
        </a>
        <a href="<?= BASE_URL ?>/logout.php" class="btn btn-secondary btn-sm no-print"><i class="fas fa-sign-out-alt"></i></a>
    </div>
</nav>
