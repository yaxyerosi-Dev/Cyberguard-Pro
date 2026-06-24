<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<aside class="admin-sidebar" id="adminSidebar">
    <div class="sidebar-header">
        <a href="<?= BASE_URL ?>/admin/dashboard.php" class="sidebar-brand">
            <i class="fas fa-shield-halved"></i>
            <span>CyberGuard</span>
        </a>
        <button class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle sidebar"><i class="fas fa-bars"></i></button>
    </div>
    <nav class="sidebar-nav">
        <a href="<?= BASE_URL ?>/admin/dashboard.php" class="nav-item <?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">
            <i class="fas fa-chart-line"></i><span>Dashboard</span>
        </a>
        <a href="<?= BASE_URL ?>/admin/users.php" class="nav-item <?= $currentPage === 'users.php' ? 'active' : '' ?>">
            <i class="fas fa-users"></i><span>Users</span>
        </a>
        <a href="<?= BASE_URL ?>/admin/courses.php" class="nav-item <?= $currentPage === 'courses.php' ? 'active' : '' ?>">
            <i class="fas fa-book"></i><span>Courses</span>
        </a>
        <a href="<?= BASE_URL ?>/admin/lessons.php" class="nav-item <?= $currentPage === 'lessons.php' ? 'active' : '' ?>">
            <i class="fas fa-play-circle"></i><span>Lessons</span>
        </a>
        <a href="<?= BASE_URL ?>/admin/quizzes.php" class="nav-item <?= in_array($currentPage, ['quizzes.php','questions.php']) ? 'active' : '' ?>">
            <i class="fas fa-question-circle"></i><span>Quizzes</span>
        </a>
        <a href="<?= BASE_URL ?>/admin/certificates.php" class="nav-item <?= $currentPage === 'certificates.php' ? 'active' : '' ?>">
            <i class="fas fa-certificate"></i><span>Certificates</span>
        </a>
        <a href="<?= BASE_URL ?>/admin/reports.php" class="nav-item <?= $currentPage === 'reports.php' ? 'active' : '' ?>">
            <i class="fas fa-file-alt"></i><span>Reports</span>
        </a>
        <a href="<?= BASE_URL ?>/admin/city-analytics.php" class="nav-item <?= $currentPage === 'city-analytics.php' ? 'active' : '' ?>">
            <i class="fas fa-map-marker-alt"></i><span>City Analytics</span>
        </a>
        <a href="<?= BASE_URL ?>/admin/audit-logs.php" class="nav-item <?= $currentPage === 'audit-logs.php' ? 'active' : '' ?>">
            <i class="fas fa-history"></i><span>Audit Logs</span>
        </a>
        <a href="<?= BASE_URL ?>/admin/settings.php" class="nav-item <?= $currentPage === 'settings.php' ? 'active' : '' ?>">
            <i class="fas fa-cog"></i><span>Settings</span>
        </a>
    </nav>
    <div class="sidebar-footer">
        <button class="theme-toggle btn-icon" id="themeToggle" title="Toggle theme"><i class="fas fa-moon"></i></button>
        <a href="<?= BASE_URL ?>/logout.php" class="nav-item logout"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a>
    </div>
</aside>
